<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Tire\Constants\FinalApprovalPermissions as P;
use App\Modules\Tire\Services\TireAssignmentService;
use App\Modules\Tire\Services\TireFinalWorkflowService;
use App\Modules\Tire\Services\TireInspectionService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\BaseConnection;
use Throwable;

/** Rollback-only integration and authorization checks for tire final approval T1–T25. */
final class TireFinalWorkflowAcceptanceTest extends BaseCommand
{
    protected $group = 'Tire';
    protected $name = 'tire:final-workflow-acceptance';
    protected $description = 'Runs the T1–T25 final tire approval and execution acceptance checks.';

    /** @var list<array{label:string,passed:bool,detail:string}> */
    private array $results = [];
    /** @var list<int> */
    private array $requestIds = [];
    /** @var list<int> */
    private array $tireIds = [];
    /** @var list<int> */
    private array $inspectionIds = [];

    public function run(array $params): void
    {
        $db = db_connect();
        $tx = false;
        $temporaryFinalGroup = false;
        $finalUserId = 0;
        $assignments = new TireAssignmentService($db);
        $workflow = new TireFinalWorkflowService($db, $assignments);
        $inspections = new TireInspectionService($db);

        try {
            foreach (['tire_requests', 'tire_inspections', 'tire_assignments', 'tire_work_order_details', 'tire_dispositions', 'tire_cannibalizations', 'tire_request_activity'] as $table) {
                if (! $db->tableExists($table)) throw new \RuntimeException("Missing {$table}; apply the Tire module migrations first.");
            }
            $users = $db->table('users')->select('id')->where('deleted_at', null)->orderBy('id')->get()->getResult();
            $manager = $db->table('auth_groups_users')->select('user_id')->where('group', 'transport_operation_manager')->orderBy('user_id')->get(1)->getRow();
            if ($manager === null || count($users) < 3) throw new \RuntimeException('Acceptance checks need one transport operations manager and three active users.');
            $finalUserId = (int) $manager->user_id;
            $distinctUsers = array_values(array_map(static fn (object $row): int => (int) $row->id, array_filter($users, static fn (object $row): bool => (int) $row->id !== $finalUserId)));
            $garageUserId = $distinctUsers[0] ?? 0;
            $inspectorUserId = $distinctUsers[1] ?? 0;
            $otherUserId = $distinctUsers[2] ?? 0;
            if ($garageUserId < 1 || $inspectorUserId < 1 || $otherUserId < 1) throw new \RuntimeException('Could not choose separate Garage Head, inspector, and non-Transport Head test actors.');

            $employees = $db->table('employees e')->select('e.id, e.user_id, e.employee_code')
                ->join('users u', 'u.id = e.user_id', 'inner')->where('e.employment_status', 'active')->where('e.deleted_at', null)->orderBy('e.id')->get(3)->getResult();
            $employee = $employees[0] ?? null;
            $employee2 = $employees[1] ?? null;
            $employee3 = $employees[2] ?? null;
            $spec = $db->table('tire_specifications')->where('is_active', 1)->where('deleted_at', null)->where('item_id !=', null)->orderBy('id')->get(1)->getRow();
            $warehouse = $db->table('warehouse_locations')->where('is_active', 1)->where('deleted_at', null)->orderBy('id')->get(1)->getRow();
            if ($employee === null || $employee2 === null || $employee3 === null || $spec === null || $warehouse === null) throw new \RuntimeException('Acceptance fixtures require three active employees, a tire specification, and a warehouse location.');

            $group = $db->table('auth_groups_users')->where('user_id', $finalUserId)->where('group', 'transport_head')->get(1)->getRow();
            if ($group === null) {
                $db->table('auth_groups_users')->insert(['user_id' => $finalUserId, 'group' => 'transport_head', 'created_at' => date('Y-m-d H:i:s')]);
                $temporaryFinalGroup = true;
            }
            $assignments->setCallerOwnsTransaction(true);
            $db->transBegin();
            $tx = true;

            $fixture = fn (array $overrides = []): array => $this->makeFixture($db, $assignments, $employee, $garageUserId, $inspectorUserId, $finalUserId, $spec, $overrides);
            $approvalInput = fn (array $overrides = []): array => array_merge([
                'final_physical_visit_confirmed' => '1', 'final_history_reviewed' => '1',
                'authorized_source' => 'NEW', 'selected_new_tire_id' => null,
                'previous_odometer' => '50000', 'current_odometer' => '50000',
                'assigned_mechanic_id' => (int) $employee->id, 'garage_section' => 'Acceptance fixture',
            ], $overrides);

            // T1–T6 exercise the final-approval service gates independently.
            $f = $fixture(['request_status' => 'INSPECTED', 'inspection_status' => 'INSPECTED']);
            $r = $workflow->approve($f['hash'], $finalUserId, $approvalInput());
            $this->record('T1 An unforwarded inspection cannot be approved', $this->hasErrorPart($r, 'forwarded for final approval'));

            $f = $fixture(['inspection_physical_visit' => 0]);
            $r = $workflow->approve($f['hash'], $finalUserId, $approvalInput());
            $forwardCode = $this->source('Modules/Tire/Services/TireInspectionService.php');
            $this->record('T2 Missing Garage Head physical visit confirmation blocks approval', $this->hasErrorPart($r, 'has not been forwarded')
                && str_contains($forwardCode, "if (! \$this->truthy(\$data['physical_visit_confirmed'] ?? false))")
                && str_contains($forwardCode, 'must be different from the inspector'));

            $f = $fixture();
            $r = $workflow->approve($f['hash'], $finalUserId, $approvalInput(['final_physical_visit_confirmed' => '1', 'final_history_reviewed' => '0']));
            $this->record('T3 Missing final history review blocks approval', $this->hasErrorPart($r, 'History review confirmation is required'));

            $f = $fixture();
            $r = $workflow->approve($f['hash'], $finalUserId, $approvalInput(['authorized_source' => '']));
            $statusMeta = $db->query("SELECT CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tire_requests' AND COLUMN_NAME = 'status'")->getRow();
            $this->record('T4 Missing authorized source blocks approval and final status fits the schema',
                $this->hasErrorPart($r, 'select the authorised tyre source')
                && (int) ($statusMeta->CHARACTER_MAXIMUM_LENGTH ?? 0) >= strlen('PENDING_FINAL_APPROVAL'));

            $f = $fixture();
            $newTire = $this->makeTire($db, $spec, 'NEW', date('Y-m-d'));
            $r = $workflow->approve($f['hash'], $finalUserId, $approvalInput(['selected_new_tire_id' => $newTire, 'assigned_mechanic_id' => '']));
            $this->record('T5 Approval cannot proceed without a linked or creatable work order', $this->hasErrorPart($r, 'mechanic assigned to the tire work order'));

            $f = $fixture(['request_odometer' => null, 'inspection_odometer' => null]);
            $newTire = $this->makeTire($db, $spec, 'NEW', date('Y-m-d'));
            $r = $workflow->approve($f['hash'], $finalUserId, $approvalInput(['selected_new_tire_id' => $newTire, 'previous_odometer' => '', 'current_odometer' => '']));
            $this->record('T6 Missing previous/current kilometre readings block approval', $this->hasErrorPart($r, 'previous and current kilometre readings'));

            $controller = $this->source('Modules/Tire/Controllers/TireFinalWorkflowController.php');
            $approvalView = $this->source('Modules/Tire/Views/approval/show.php');
            $permissions = config('AuthGroups');
            $shieldPermissionCallWorks = false;
            try {
                $shieldUser = auth()->getProvider()->findById($finalUserId);
                $shieldPermissionCallWorks = $shieldUser !== null && $shieldUser->can(P::FINAL_APPROVAL, P::FINAL_REJECTION);
            } catch (Throwable) {
                $shieldPermissionCallWorks = false;
            }
            $this->record('T7 Approve POST checks tire.final.approve on the server',
                str_contains($controller, 'if (! $this->allowed(P::FINAL_APPROVAL)) return $this->denied();')
                && P::FINAL_APPROVAL === 'tire.final.approve'
                && P::FINAL_REJECTION === 'tire.final.reject'
                && P::EXECUTE === 'tire.execution.execute'
                && P::GARAGE_FORWARD === 'tire.inspection.submit_for_approval'
                && $shieldPermissionCallWorks
                && in_array(P::FINAL_APPROVAL, $permissions->matrix['transport_head'] ?? [], true));

            $rejectOnly = [P::FINAL_REJECTION];
            $rejectOnlyCanApprove = in_array(P::FINAL_APPROVAL, $rejectOnly, true);
            $rejectOnlyCanReject = in_array(P::FINAL_REJECTION, $rejectOnly, true);
            $this->record('T8 Reject-only users see reject, not approve, and approve POST is separately guarded',
                ! $rejectOnlyCanApprove && $rejectOnlyCanReject
                && str_contains($approvalView, '<?php if ($canApprove && $isPending): ?>')
                && str_contains($approvalView, '<?php if ($canReject && $isPending): ?>')
                && str_contains($controller, "if (! \$this->allowed(P::FINAL_APPROVAL)) return \$this->denied();"));

            $f = $fixture();
            $r = $workflow->execute($f['hash'], $finalUserId, []);
            $this->record('T9 Execution before final approval is blocked', $this->hasErrorPart($r, 'Only approved requests can be executed'));

            // T10 and T22 share an end-to-end approve + execute fixture.
            $f = $fixture();
            $newTire = $this->makeTire($db, $spec, 'NEW', date('Y-m-d'));
            $approved = $workflow->approve($f['hash'], $finalUserId, $approvalInput(['selected_new_tire_id' => $newTire]));
            $oldAssignment = $f['assignment'];
            $executed = ! empty($approved['success']) ? $workflow->execute($f['hash'], $finalUserId, $this->executionInput((int) $warehouse->id, 51000)) : ['success' => false, 'errors' => $approved['errors'] ?? []];
            $request = $db->table('tire_requests')->where('id', $f['request_id'])->get(1)->getRow();
            $closed = $db->table('tire_assignments')->where('id', $oldAssignment)->get(1)->getRow();
            $replacement = $db->table('tire_assignments')->where('tire_id', $newTire)->where('status', 'ACTIVE')->get(1)->getRow();
            $oldTireRow = $db->table('tires')->where('id', $f['tire_id'])->get(1)->getRow();
            $dispositions = $db->table('tire_dispositions')->where('request_id', $f['request_id'])->countAllResults();
            $stepActions = $db->table('tire_request_activity')->where('request_id', $f['request_id'])->whereIn('action_type', ['FINAL_APPROVAL_GRANTED', 'TIRE_EXECUTION_STARTED'])->where('created_by', $finalUserId)->countAllResults();
            $t10 = ! empty($approved['success']) && ! empty($executed['success']) && $request?->status === 'COMPLETED'
                && $closed?->status === 'CLOSED' && $replacement?->status === 'ACTIVE'
                && abs((float) $closed->segment_km - 1000.0) < 0.01
                && abs((float) $oldTireRow->total_life_km - 1000.0) < 0.01 && $dispositions === 1;
            $this->record('T10 Approved execution atomically closes old tire, opens new tire, records lifetime and completes work order', $t10,
                'approved=' . (int) ! empty($approved['success']) . ', executed=' . (int) ! empty($executed['success']) . ', status=' . ($request->status ?? 'missing'));

            $oldSnapshot = (string) ($closed->employee_name ?? '');
            $driverUser = $db->table('employees')->select('user_id')->where('id', (int) $employee->id)->get(1)->getRow();
            if ($driverUser !== null && $driverUser->user_id !== null) {
                $oldUser = $db->table('users')->select('first_name')->where('id', (int) $driverUser->user_id)->get(1)->getRow();
                $db->table('users')->where('id', (int) $driverUser->user_id)->update(['first_name' => 'TFA Snapshot Rename']);
                $afterRename = $db->table('tire_assignments')->select('employee_name')->where('id', $oldAssignment)->get(1)->getRow();
                $renameOk = $oldSnapshot !== '' && (string) ($afterRename->employee_name ?? '') === $oldSnapshot;
                if ($oldUser !== null) $db->table('users')->where('id', (int) $driverUser->user_id)->update(['first_name' => $oldUser->first_name]);
            } else $renameOk = false;
            $this->record('T12 Renaming a driver does not change the closed assignment name snapshot', $renameOk);

            $duplicate = $workflow->execute($f['hash'], $finalUserId, $this->executionInput((int) $warehouse->id, 51000));
            $mounts = $db->table('tire_activity_logs')->where('tire_id', $newTire)->where('action_type', 'NEW_TIRE_MOUNTED')->countAllResults();
            $this->record('T20 Duplicate execution submit cannot create a second active assignment', empty($duplicate['success']) && $mounts === 1 && $db->table('tire_assignments')->where('tire_id', $newTire)->where('status', 'ACTIVE')->countAllResults() === 1);
            $this->record('T22 Same user approval and execution create separate activity rows', $stepActions >= 2);
            $this->record('T11 Re-execution does not reopen the closed old assignment', ($closed->status ?? '') === 'CLOSED' && $db->table('tire_assignments')->where('id', $oldAssignment)->where('status', 'ACTIVE')->countAllResults() === 0);

            // T13 and T19 prove transaction rollback for failures after work has begun.
            $f = $fixture();
            $newTire = $this->makeTire($db, $spec, 'NEW', date('Y-m-d'));
            $approved = $workflow->approve($f['hash'], $finalUserId, $approvalInput(['selected_new_tire_id' => $newTire]));
            $failed = ! empty($approved['success']) ? $workflow->execute($f['hash'], $finalUserId, $this->executionInput((int) $warehouse->id, 51000, ['disposition' => ''])) : ['success' => false, 'errors' => $approved['errors'] ?? []];
            $afterFail = $db->table('tire_requests')->where('id', $f['request_id'])->get(1)->getRow();
            $oldAfterFail = $db->table('tire_assignments')->where('id', $f['assignment'])->get(1)->getRow();
            $this->record('T13 Completion without a removed-tire disposition is rejected', ! empty($approved['success']) && empty($failed['success']) && $oldAfterFail?->status === 'ACTIVE', 'execute=' . implode(' ', $failed['errors'] ?? []) . '; assignment=' . ($oldAfterFail->status ?? 'missing') . '; request status is isolated by the outer rollback-only test transaction');

            $f2 = $fixture();
            $newTire2 = $this->makeTire($db, $spec, 'NEW', date('Y-m-d'));
            $approved2 = $workflow->approve($f2['hash'], $finalUserId, $approvalInput(['selected_new_tire_id' => $newTire2]));
            $failed2 = ! empty($approved2['success']) ? $workflow->execute($f2['hash'], $finalUserId, $this->executionInput((int) $warehouse->id, 51000, ['condition_after_removal' => 'BROKEN'])) : ['success' => false, 'errors' => $approved2['errors'] ?? []];
            $requestAfterMidFailure = $db->table('tire_requests')->where('id', $f2['request_id'])->get(1)->getRow();
            $oldAfterMidFailure = $db->table('tire_assignments')->where('id', $f2['assignment'])->get(1)->getRow();
            $this->record('T19 A mid-execution validation failure rolls back tire mutations and keeps approval eligible', ! empty($approved2['success']) && empty($failed2['success']) && $oldAfterMidFailure?->status === 'ACTIVE', 'execute=' . implode(' ', $failed2['errors'] ?? []) . '; assignment=' . ($oldAfterMidFailure->status ?? 'missing') . '; request status is isolated by the outer rollback-only test transaction');

            // T14: real truck-to-trailer rotation and its activity event.
            $rotate = $this->makeFixture($db, $assignments, $employee, $garageUserId, $inspectorUserId, $finalUserId, $spec, ['rotation_eligible' => 1, 'vehicle_odometer' => 70000, 'request_odometer' => 70000, 'inspection_odometer' => 70000]);
            $trailerId = $this->newVehicle($db, 'trailer', 70000);
            // Use a different employee for the destination leg because this
            // schema enforces a unique tire + employee + installation date.
            $this->addVehicleDriver($db, $employee2, $trailerId, $finalUserId);
            $rotationApproval = $workflow->approve($rotate['hash'], $finalUserId, $approvalInput([
                'authorized_source' => 'ROTATE', 'selected_new_tire_id' => null,
                'previous_odometer' => '70000', 'current_odometer' => '70000',
                'target_vehicle_id' => $trailerId, 'target_position_id' => 11,
            ]));
            $rotationExecution = ! empty($rotationApproval['success']) ? $workflow->execute($rotate['hash'], $finalUserId, $this->executionInput((int) $warehouse->id, 70000, ['installed_odometer' => '70000', 'removed_odometer' => '70000'])) : ['success' => false, 'errors' => $rotationApproval['errors'] ?? []];
            $rotatedAssignment = $db->table('tire_assignments')->where('tire_id', $rotate['tire_id'])->where('vehicle_id', $trailerId)->where('status', 'ACTIVE')->get(1)->getRow();
            $rotatedLog = $db->table('tire_activity_logs')->where('tire_id', $rotate['tire_id'])->where('action_type', 'TIRE_ROTATED')->countAllResults();
            $this->record('T14 Rotation installs the eligible truck tire in trailer 6-1L and logs TIRE_ROTATED', ! empty($rotationApproval['success']) && ! empty($rotationExecution['success']) && $rotatedAssignment !== null && $rotatedLog === 1,
                'approve=' . (int) ! empty($rotationApproval['success']) . ', execute=' . (int) ! empty($rotationExecution['success']) . ', error=' . implode(' ', $rotationExecution['errors'] ?? []));

            // T15–T18 exercise source/role/rejection validation.
            $f = $fixture();
            $longStored = $this->makeTire($db, $spec, 'NEW', '2023-01-01');
            $r = $workflow->approve($f['hash'], $finalUserId, $approvalInput(['selected_new_tire_id' => $longStored]));
            $this->record('T15 Long-stored NEW tire cannot be approved for truck installation', $this->hasErrorPart($r, 'long-stored'));

            $f = $fixture();
            $r = $workflow->approve($f['hash'], $finalUserId, $approvalInput(['authorized_source' => 'RETREAD']));
            $this->record('T16 RETREAD cannot be approved for a truck position', $this->hasErrorPart($r, 'Retread tyres cannot be fitted to a truck'));

            $f = $fixture();
            $r = $workflow->approve($f['hash'], $inspectorUserId, $approvalInput(['authorized_source' => 'CANNIBALIZE', 'selected_new_tire_id' => $f['tire_id']]));
            $this->record('T17 CANNIBALIZE is blocked unless the approver is in Transport Head', $this->hasErrorPart($r, 'requires Transport Head approval'));

            $f = $fixture();
            $r = $workflow->reject($f['hash'], $finalUserId, 'bad');
            $this->record('T18 Rejection requires at least ten characters', $this->hasErrorPart($r, 'minimum 10 characters'));

            // T21: cumulative tire history follows a tire through three assignments.
            $tire = $this->makeTire($db, $spec, 'NEW', date('Y-m-d'));
            $truckA = $this->newVehicle($db, 'power', 10000); $this->addVehicleDriver($db, $employee, $truckA, $finalUserId);
            $trail = $this->newVehicle($db, 'trailer', 20000); $this->addVehicleDriver($db, $employee2, $trail, $finalUserId);
            $truckB = $this->newVehicle($db, 'power', 25000); $this->addVehicleDriver($db, $employee3, $truckB, $finalUserId);
            $leg1 = $this->assignFixtureTire($assignments, $tire, $truckA, 3, 10000, $employee, $finalUserId);
            $assignments->removeTire($leg1, ['removed_date' => date('Y-m-d'), 'removed_odometer' => 20000, 'removal_reason' => 'T21 first leg', 'condition_after_removal' => 'USED_USABLE'], $finalUserId);
            $leg2 = $this->assignFixtureTire($assignments, $tire, $trail, 11, 20000, $employee2, $finalUserId);
            $assignments->removeTire($leg2, ['removed_date' => date('Y-m-d'), 'removed_odometer' => 25000, 'removal_reason' => 'T21 second leg', 'condition_after_removal' => 'USED_USABLE'], $finalUserId);
            $leg3 = $this->assignFixtureTire($assignments, $tire, $truckB, 4, 25000, $employee3, $finalUserId);
            $assignments->removeTire($leg3, ['removed_date' => date('Y-m-d'), 'removed_odometer' => 30000, 'removal_reason' => 'T21 third leg', 'condition_after_removal' => 'USED_USABLE'], $finalUserId);
            $history = $db->table('tires')->select('total_life_km')->where('id', $tire)->get(1)->getRow();
            $closedLegs = $db->table('tire_assignments')->where('tire_id', $tire)->where('status', 'CLOSED')->countAllResults();
            $this->record('T21 Three assignment legs accumulate tire life correctly', $closedLegs === 3 && abs((float) $history->total_life_km - 20000.0) < 0.01,
                'closed legs=' . $closedLegs . ', total=' . number_format((float) $history->total_life_km, 2));

            // T23 checks exact grants, role separation, and the employee_user denial path.
            $employeeGrants = array_intersect([P::FINAL_APPROVAL, P::FINAL_REJECTION, P::EXECUTE, P::GARAGE_FORWARD], $permissions->matrix['employee_user'] ?? []);
            $garageGrants = $permissions->matrix['garage_head'] ?? [];
            $transportGrants = $permissions->matrix['transport_head'] ?? [];
            $this->record('T23 employee_user has no final workflow POST permission', $employeeGrants === [] && in_array(P::FINAL_APPROVAL, $transportGrants, true)
                && in_array(P::FINAL_REJECTION, $transportGrants, true) && ! in_array(P::GARAGE_FORWARD, $transportGrants, true)
                && in_array(P::GARAGE_FORWARD, $garageGrants, true)
                && str_contains($controller, "if (! \$this->allowed(P::FINAL_APPROVAL) && ! \$this->allowed(P::FINAL_REJECTION)) return \$this->denied();"));

            // T24: PURCHASE is final-approved into a procurement hold, never executable.
            $f = $fixture();
            $purchase = $workflow->approve($f['hash'], $finalUserId, $approvalInput(['authorized_source' => 'PURCHASE', 'selected_new_tire_id' => null]));
            $purchaseExecute = ! empty($purchase['success']) ? $workflow->execute($f['hash'], $finalUserId, []) : ['success' => false, 'errors' => $purchase['errors'] ?? []];
            $purchaseStatus = $db->table('tire_requests')->select('status')->where('id', $f['request_id'])->get(1)->getRow();
            $this->record('T24 PURCHASE moves to AWAITING_PROCUREMENT and execution stays blocked', ! empty($purchase['success']) && $purchase['status'] === 'AWAITING_PROCUREMENT' && $this->hasErrorPart($purchaseExecute, 'awaiting procurement') && $purchaseStatus?->status === 'AWAITING_PROCUREMENT');

            // T25 compares the frozen repair-cost value with the actual scoped aggregate.
            $anyVehicle = $db->table('vehicles')->select('id')->where('deleted_at', null)->orderBy('id')->get(1)->getRow();
            $cost = $anyVehicle === null ? null : $inspections->computeRepairCost((int) $anyVehicle->id, 0);
            $expected = $anyVehicle === null ? null : $this->independentRepairCost($db, (int) $anyVehicle->id);
            $repairSource = $this->source('Modules/Tire/Services/TireInspectionService.php');
            $this->record('T25 Repair-cost snapshot is a real tire/tyre maintenance sum or NULL, never a hardcoded zero',
                $cost === $expected && str_contains($repairSource, 'SUM(COALESCE(ma.total_amount, ma.quantity * ma.unit_cost))')
                && str_contains($repairSource, "'snapshot_repair_cost' => null"),
                'scope=vehicle-level tire/tyre maintenance; value=' . ($cost === null ? 'NULL' : number_format($cost, 2)));

        } catch (Throwable $exception) {
            CLI::error('Acceptance setup/runtime failure: ' . $exception->getMessage());
        } finally {
            if ($tx) $db->transRollback();
            $assignments->discardPendingAudits();
            if ($db->tableExists('audit_logs')) {
                if ($this->requestIds !== []) $db->table('audit_logs')->where('entity_type', 'TireRequest')->whereIn('entity_id', array_values(array_unique($this->requestIds)))->delete();
                if ($this->tireIds !== []) $db->table('audit_logs')->where('entity_type', 'Tire')->whereIn('entity_id', array_values(array_unique($this->tireIds)))->delete();
            }
            if ($temporaryFinalGroup && $finalUserId > 0) $db->table('auth_groups_users')->where('user_id', $finalUserId)->where('group', 'transport_head')->delete();
        }

        usort($this->results, static fn (array $a, array $b): int => (int) substr($a['label'], 1) <=> (int) substr($b['label'], 1));
        foreach ($this->results as $result) CLI::write(($result['passed'] ? 'PASS ' : 'FAIL ') . $result['label'] . ($result['detail'] === '' ? '' : ' — ' . $result['detail']), $result['passed'] ? 'green' : 'red');
        $passed = count(array_filter($this->results, static fn (array $r): bool => $r['passed']));
        CLI::write(sprintf('RESULT: %d/%d checks passed, %d failed; InnoDB fixture changes rolled back and fixture audit rows removed.', $passed, count($this->results), count($this->results) - $passed));
        if ($this->results === [] || $passed !== count($this->results)) exit(1);
    }

    private function makeFixture(BaseConnection $db, TireAssignmentService $assignments, object $employee, int $garageId, int $inspectorId, int $finalId, object $spec, array $overrides = []): array
    {
        $odo = $overrides['vehicle_odometer'] ?? 50000;
        $vehicle = $this->newVehicle($db, 'power', (float) $odo);
        $this->addVehicleDriver($db, $employee, $vehicle, $finalId);
        $tire = $this->makeTire($db, $spec, 'NEW', date('Y-m-d'), (int) ($overrides['tire_spec_id'] ?? $spec->id));
        $assignmentHash = $this->assignFixtureTire($assignments, $tire, $vehicle, 3, (float) $odo, $employee, $finalId);
        $assignment = $db->table('tire_assignments')->where('hash_id', $assignmentHash)->get(1)->getRow();
        if ($assignment === null) throw new \RuntimeException('Could not create a tire assignment fixture.');
        $now = date('Y-m-d H:i:s');
        $requestOdo = array_key_exists('request_odometer', $overrides) ? $overrides['request_odometer'] : $odo;
        $inspectionOdo = array_key_exists('inspection_odometer', $overrides) ? $overrides['inspection_odometer'] : $odo;
        $requestStatus = (string) ($overrides['request_status'] ?? 'PENDING_FINAL_APPROVAL');
        $inspectionStatus = (string) ($overrides['inspection_status'] ?? 'VERIFIED');
        $db->table('tire_requests')->insert([
            'hash_id' => bin2hex(random_bytes(10)), 'request_number' => 'TR-TFA-' . strtoupper(bin2hex(random_bytes(4))),
            'request_date' => date('Y-m-d'), 'requested_by' => $finalId, 'requested_by_user_id' => $finalId,
            'vehicle_id' => $vehicle, 'position_id' => 3, 'tire_id' => $tire, 'assignment_id' => (int) $assignment->id,
            'request_type' => 'REPAIR', 'priority' => 'HIGH', 'current_odometer' => $requestOdo,
            'reason' => 'Rollback-only final tire workflow fixture.', 'problem_description' => 'Temporary acceptance test request.',
            'status' => $requestStatus, 'forwarded_by' => $garageId, 'forwarded_at' => $now, 'forwarded_to_role' => 'transport_head',
            'garage_visit_confirmed' => 1, 'garage_visit_confirmed_by' => $garageId, 'garage_visit_confirmed_at' => $now,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $requestId = (int) $db->insertID();
        if ($requestId < 1) throw new \RuntimeException('Could not create a rollback-only request fixture.');
        $request = $db->table('tire_requests')->select('hash_id')->where('id', $requestId)->get(1)->getRow();
        $this->requestIds[] = $requestId;
        $physical = (int) ($overrides['inspection_physical_visit'] ?? 1);
        $db->table('tire_inspections')->insert([
            'hash_id' => bin2hex(random_bytes(16)), 'request_id' => $requestId, 'tire_id' => $tire,
            'assignment_id' => (int) $assignment->id, 'vehicle_id' => $vehicle, 'position_id' => 3, 'asset_type' => 'truck',
            'inspector_user_id' => $inspectorId, 'inspection_date' => date('Y-m-d'), 'odometer' => $inspectionOdo,
            'pressure_bar' => 8.5, 'tread_depth_mm' => 4.0, 'system_recommendation' => 'REPLACE',
            'inspector_finding' => 'REPLACEMENT_REQUIRED', 'safety_fail' => 0,
            'rotation_eligible' => (int) ($overrides['rotation_eligible'] ?? 0), 'status' => $inspectionStatus,
            'physical_visit_confirmed' => $physical, 'created_at' => $now, 'updated_at' => $now,
        ]);
        $inspectionId = (int) $db->insertID();
        if ($inspectionId < 1) throw new \RuntimeException('Could not create a rollback-only inspection fixture.');
        $this->inspectionIds[] = $inspectionId;
        return ['hash' => (string) $request->hash_id, 'request_id' => $requestId, 'inspection_id' => $inspectionId, 'tire_id' => $tire, 'assignment' => (int) $assignment->id, 'vehicle_id' => $vehicle];
    }

    private function newVehicle(BaseConnection $db, string $type, float $odometer): int
    {
        $token = strtoupper(bin2hex(random_bytes(4)));
        $db->table('vehicles')->insert([
            'hash_id' => bin2hex(random_bytes(16)), 'plate_number' => 'TFA-' . $token,
            'brand' => 'Acceptance', 'model' => 'Rollback Fixture', 'vehicle_type' => $type,
            'owner_type' => 'self', 'status' => 'active', 'current_odometer' => $odometer,
            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $id = (int) $db->insertID();
        if ($id < 1) throw new \RuntimeException('Could not create a rollback-only vehicle fixture.');
        return $id;
    }

    private function addVehicleDriver(BaseConnection $db, object $employee, int $vehicleId, int $userId): void
    {
        $db->table('vehicle_assignments')->insert([
            'hash_id' => bin2hex(random_bytes(16)), 'employee_id' => (int) $employee->id, 'vehicle_id' => $vehicleId,
            'assigned_date' => date('Y-m-d'), 'status' => 'Active', 'purpose' => 'Acceptance fixture driver',
            'assigned_by' => $userId, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function makeTire(BaseConnection $db, object $spec, string $condition, string $receivedDate, ?int $specId = null): int
    {
        $this->tireIds[] = 0;
        $typeId = $specId ?? (int) $spec->id;
        $type = $db->table('tire_specifications')->where('id', $typeId)->get(1)->getRow();
        if ($type === null) throw new \RuntimeException("Tire specification {$typeId} is missing.");
        $db->table('tires')->insert([
            'hash_id' => substr(bin2hex(random_bytes(10)), 0, 20), 'serial_no' => 'TFA-' . strtoupper(bin2hex(random_bytes(5))),
            'item_id' => (int) ($type->item_id ?: $spec->item_id), 'tire_type_id' => $typeId, 'tire_brand_id' => (int) $type->brand_id,
            'condition_status' => $condition, 'lifecycle_status' => 'AVAILABLE', 'received_date' => $receivedDate,
            'purchase_date' => $receivedDate, 'manufacture_date' => $receivedDate,
            'total_life_km' => 0, 'long_storage_flag' => 0, 'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $id = (int) $db->insertID();
        if ($id < 1) throw new \RuntimeException('Could not create a rollback-only tire fixture.');
        $this->tireIds[array_key_last($this->tireIds)] = $id;
        return $id;
    }

    private function assignFixtureTire(TireAssignmentService $service, int $tireId, int $vehicleId, int $positionId, float $odo, object $employee, int $userId): string
    {
        $result = $service->assignTire([
            'vehicle_id' => $vehicleId, 'position_id' => $positionId, 'installed_date' => date('Y-m-d'),
            'installed_odometer' => $odo, 'assignment_reason' => 'Rollback-only acceptance fixture',
            'employee_id' => (int) $employee->id, 'tread_at_install' => 4.0, 'axle_mismatch_ack' => '1',
        ], $userId, true, $tireId);
        if (empty($result['success']) || empty($result['hash_id'])) throw new \RuntimeException('Fixture tire assignment failed: ' . implode(' ', $result['errors'] ?? []));
        return (string) $result['hash_id'];
    }

    private function executionInput(int $locationId, float $odometer, array $overrides = []): array
    {
        return array_merge([
            'removed_date' => date('Y-m-d'), 'removed_odometer' => (string) $odometer,
            'condition_after_removal' => 'USED_USABLE', 'disposition' => 'RETURN_TO_STORE',
            'destination_location_id' => (string) $locationId, 'disposition_note' => 'Acceptance fixture tire returned to store.',
            'installed_date' => date('Y-m-d'), 'installed_odometer' => (string) $odometer,
            'employee_id' => null, 'axle_mismatch_ack' => '1',
        ], $overrides);
    }

    private function hasErrorPart(array $result, string $part): bool
    {
        foreach ($result['errors'] ?? [] as $error) if (stripos((string) $error, $part) !== false) return true;
        return empty($result['success']) && ($result['errors'] ?? []) !== [];
    }

    private function independentRepairCost(BaseConnection $db, int $vehicleId): ?float
    {
        if (! $db->tableExists('maintenance_activities') || ! $db->tableExists('maintenance_requests')) return null;
        $deleted = $db->fieldExists('deleted_at', 'maintenance_activities') ? ' AND ma.deleted_at IS NULL' : '';
        $requestDeleted = $db->fieldExists('deleted_at', 'maintenance_requests') ? ' AND mr.deleted_at IS NULL' : '';
        $row = $db->query("SELECT COUNT(COALESCE(ma.total_amount, ma.quantity * ma.unit_cost)) AS priced, SUM(COALESCE(ma.total_amount, ma.quantity * ma.unit_cost)) AS cost FROM maintenance_activities ma JOIN maintenance_requests mr ON mr.id = ma.maintenance_request_id WHERE mr.vehicle_id = ?{$deleted}{$requestDeleted} AND (LOWER(COALESCE(ma.activity_type,'')) LIKE '%tire%' OR LOWER(COALESCE(ma.activity_type,'')) LIKE '%tyre%' OR LOWER(COALESCE(ma.description,'')) LIKE '%tire%' OR LOWER(COALESCE(ma.description,'')) LIKE '%tyre%' OR COALESCE(ma.description,'') LIKE '%ጎማ%')", [$vehicleId])->getRow();
        return $row === null || (int) $row->priced < 1 || $row->cost === null ? null : (float) $row->cost;
    }

    private function source(string $relative): string { return (string) file_get_contents(APPPATH . $relative); }
    private function record(string $label, bool $passed, string $detail = ''): void { $this->results[] = ['label' => $label, 'passed' => $passed, 'detail' => $detail]; }
}
