<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Tire\Config\TireAccess;
use App\Modules\Tire\Constants\TireAssignmentPermissions as P;
use App\Modules\Tire\Services\TireAssignmentService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

/** Runs T1-T20 against the migrated ERP schema, rolling back all test data. */
final class TireDriverAcceptanceTest extends BaseCommand
{
    protected $group = 'Tire';
    protected $name = 'tire:driver-acceptance';
    protected $description = 'Runs responsible-driver acceptance scenarios T1-T20 in a rolled-back transaction.';

    /** @var array<int, array{label: string, passed: bool, detail: string}> */
    private array $results = [];

    /** @var list<int> */
    private array $tireIds = [];

    /** @var list<int> */
    private array $assignmentIds = [];

    public function run(array $params): void
    {
        $db = db_connect();
        $transactionStarted = false;
        $auditIds = [];

        try {
            if (! $db->tableExists('tire_assignments') || ! $db->fieldExists('employee_id', 'tire_assignments')) {
                throw new \RuntimeException('Run the responsible-driver migration before this test command.');
            }
            if (! $db->fieldExists('driver_employee_id', 'tire_requests')) {
                throw new \RuntimeException('tire_requests.driver_employee_id is missing.');
            }

            $adminId = $this->userForGroup($db, 'superadmin', true);
            $operatorId = $this->userForGroup($db, 'transport_operation_officer', false);
            $employeeUserId = $this->userForGroup($db, 'employee_user', false);
            if ($adminId === null || $operatorId === null || $employeeUserId === null) {
                throw new \RuntimeException('A superadmin, transport officer, and employee_user test account are required.');
            }
            $permissionMatrix = $this->storedPermissionMatrix($db);
            $groupsByUser = [
                $adminId => $this->groupsForUser($db, $adminId),
                $operatorId => $this->groupsForUser($db, $operatorId),
                $employeeUserId => $this->groupsForUser($db, $employeeUserId),
            ];
            $permissionGranted = static function (string $permission, int $userId) use ($groupsByUser, $permissionMatrix): bool {
                foreach ($groupsByUser[$userId] ?? [] as $group) {
                    if (in_array($permission, $permissionMatrix[$group] ?? [], true)) return true;
                }
                return false;
            };
            $managerGrants = $permissionMatrix['transport_operation_manager'] ?? [];
            if (! $permissionGranted(P::OVERRIDE_DRIVER, $adminId) || ! $permissionGranted(P::CHANGE_DRIVER, $adminId)
                || ! in_array(P::OVERRIDE_DRIVER, $managerGrants, true) || ! in_array(P::CHANGE_DRIVER, $managerGrants, true)) {
                throw new \RuntimeException('The migrated Shield matrix is missing required superadmin or transport manager grants.');
            }

            $employees = $db->table('employees e')
                ->select('e.id, e.user_id, e.employee_code, u.first_name, u.last_name, u.username')
                ->join('users u', 'u.id = e.user_id', 'inner')
                ->where('e.employment_status', 'active')->where('e.deleted_at', null)->where('u.active', 1)
                ->whereIn('e.department_id', TireAccess::transportDepartmentIds($db))
                ->orderBy('e.id', 'ASC')->get()->getResult();
            if (count($employees) < 3) throw new \RuntimeException('Three active Transportation employees linked to active users are required.');
            $employeeIds = array_values(array_map(static fn (object $employee): int => (int) $employee->id, $employees));
            $employeeIds = array_values(array_filter($employeeIds, static fn (int $id): bool => $id !== $adminId));
            if (count($employeeIds) < 3) throw new \RuntimeException('Three distinct active employees are required for driver scenarios.');
            $driverOne = $employeeIds[0];
            $driverTwo = $employeeIds[1];
            $driverThree = $employeeIds[2];
            $terminated = $db->table('employees')->where('employment_status', 'terminated')->where('deleted_at', null)->where('user_id !=', null)->get(1)->getRow();
            if ($terminated === null) throw new \RuntimeException('A terminated employee is required to test rejection and history display.');

            $currentActorId = $adminId;
            $service = new TireAssignmentService(
                $db,
                $permissionGranted,
                static function () use (&$currentActorId): int { return $currentActorId; }
            );
            $vehicles = $this->emptyActiveVehicles($db, $service);
            if (count($vehicles) < 3) throw new \RuntimeException('Three active vehicles with at least one free tire position are required.');
            [$vehicleA, $vehicleB, $vehicleC] = $vehicles;
            $this->assertFixtureTire($db);

            $db->transBegin();
            $transactionStarted = true;
            $db->table('tire_specifications')->whereIn('id', [1, 2, 4])->update([
                'suitable_axle_types' => 'steering,drive,trailer',
                'item_id' => 1618,
            ]);

            $this->insertVehicleAssignment($db, (int) $vehicleA->id, $driverOne, $adminId);
            $this->insertVehicleAssignment($db, (int) $vehicleB->id, $driverThree, $adminId);
            $date = date('Y-m-d');

            // T1: one active vehicle driver is auto-resolved and snapshotted.
            $tireOne = $this->createTestTire($db);
            $positionA1 = $this->freePosition($service, (int) $vehicleA->id);
            $odoA1 = $this->nextOdometer($db, (int) $vehicleA->id);
            $r1 = $service->assignTire($this->assignmentInput($tireOne, $vehicleA, $positionA1, $date, $odoA1), $adminId);
            $a1 = $r1['success'] ? $this->assignmentForHash($db, (string) $r1['hash_id']) : null;
            $snap1 = $service->buildEmployeeSnapshot($driverOne);
            $this->record(1, 'One active driver auto-fills and persists a snapshot', $a1 !== null && (int) $a1->employee_id === $driverOne && $a1->employee_source === 'AUTO' && $a1->employee_code === $snap1['employee_code'] && $a1->employee_name === $snap1['employee_name'], $this->errorText($r1));
            if ($a1 !== null) $this->assignmentIds[] = (int) $a1->id;

            // T2: two active drivers return only those candidates and require a manual choice.
            $this->insertVehicleAssignment($db, (int) $vehicleA->id, $driverTwo, $adminId);
            $resolutionA = $service->resolveDriverForVehicle((int) $vehicleA->id);
            $candidateIds = array_map(static fn (array $row): int => (int) $row['id'], $resolutionA['employees']);
            $this->record(2, 'Two active drivers are returned as the vehicle picker candidates', count($candidateIds) === 2 && $resolutionA['selected'] === null && in_array($driverOne, $candidateIds, true) && in_array($driverTwo, $candidateIds, true));

            // T3: no driver leaves the field empty and server validation blocks an empty selection.
            $tireC = $this->createTestTire($db);
            $positionC1 = $this->freePosition($service, (int) $vehicleC->id);
            $previewC = $service->previewAssignment($this->assignmentInput($tireC, $vehicleC, $positionC1, $date, $this->nextOdometer($db, (int) $vehicleC->id)));
            $resolutionC = $service->resolveDriverForVehicle((int) $vehicleC->id);
            $this->record(3, 'No driver leaves selection empty and rejects saving without one', $resolutionC['selected'] === null && $resolutionC['employees'] === [] && in_array('Responsible employee is required.', $previewC['errors'], true));

            // T4: a role that can work in Tire but lacks override cannot assign an unassigned employee.
            $currentActorId = $operatorId;
            $operatorCanOverride = $permissionGranted(P::OVERRIDE_DRIVER, $operatorId);
            $r4 = $service->assignTire($this->assignmentInput($tireC, $vehicleC, $positionC1, $date, $this->nextOdometer($db, (int) $vehicleC->id), [
                'employee_id' => $driverThree,
                'employee_source' => 'MANUAL',
            ]), $operatorId);
            $vehicleLabelC = (string) ($vehicleC->plate_number ?? $vehicleC->id);
            $this->record(4, 'Unassigned employee is blocked without override permission', ! $operatorCanOverride && ! $r4['success'] && $this->containsError($r4, 'This employee is not currently assigned to vehicle ' . $vehicleLabelC . '.'));

            // T5/T6: authorized override succeeds and requires a reason of at least ten characters.
            $currentActorId = $adminId;
            $r5 = $service->assignTire($this->assignmentInput($tireC, $vehicleC, $positionC1, $date, $this->nextOdometer($db, (int) $vehicleC->id), [
                'employee_id' => $driverThree,
                'employee_source' => 'OVERRIDE',
                'employee_override_reason' => 'Temporary vehicle crew change',
            ]), $adminId);
            $a5 = $r5['success'] ? $this->assignmentForHash($db, (string) $r5['hash_id']) : null;
            $overrideActivity = $a5 === null ? null : $db->table('tire_activity_logs')->where('assignment_id', (int) $a5->id)->where('action_type', 'DRIVER_OVERRIDE')->get(1)->getRow();
            $this->record(5, 'Authorized override stores source, reason, and activity', $a5 !== null && $a5->employee_source === 'OVERRIDE' && $a5->employee_override_reason === 'Temporary vehicle crew change' && $overrideActivity !== null, $this->errorText($r5));
            if ($a5 !== null) $this->assignmentIds[] = (int) $a5->id;
            $tireC6 = $this->createTestTire($db);
            $positionC2 = $this->freePosition($service, (int) $vehicleC->id);
            $r6 = $service->assignTire($this->assignmentInput($tireC6, $vehicleC, $positionC2, $date, $this->nextOdometer($db, (int) $vehicleC->id), [
                'employee_id' => $driverThree,
                'employee_source' => 'OVERRIDE',
            ]), $adminId);
            $this->record(6, 'Override without a reason is blocked', ! $r6['success'] && $this->containsError($r6, 'An override reason is required (minimum 10 characters).'), $this->errorText($r6));

            // T7: terminated staff are rejected even when the user has override permission.
            $r7 = $service->assignTire($this->assignmentInput($tireC6, $vehicleC, $positionC2, $date, $this->nextOdometer($db, (int) $vehicleC->id), [
                'employee_id' => (int) $terminated->id,
                'employee_source' => 'OVERRIDE',
                'employee_override_reason' => 'Test terminated employee rejection',
            ]), $adminId);
            $this->record(7, 'Terminated employee cannot be assigned', ! $r7['success'] && $this->containsError($r7, 'Selected employee has been terminated and cannot be assigned.'), $this->errorText($r7));

            // T8: changing from B to C causes a fresh resolution; the UI uses this API on vehicle change.
            $resolutionB = $service->resolveDriverForVehicle((int) $vehicleB->id);
            $modalJs = (string) file_get_contents(APPPATH . 'Modules/Tire/Views/tire_assignment/_assign_modal.php');
            $routeConfig = (string) file_get_contents(APPPATH . 'Modules/Tire/Config/Routes.php');
            $this->record(8, 'Changing vehicle re-resolves the driver through the assigned-driver endpoint', $resolutionB['selected'] !== null && (int) $resolutionB['selected']['id'] === $driverThree && $resolutionC['selected'] === null && str_contains($modalJs, "vehicle?.addEventListener('change', () => { loadPositions(); resolveDriver(); })") && str_contains($routeConfig, 'api/vehicles/(:num)/assigned-driver'));

            // T9/T10: accountable driver remains separate from operator ids and survives removal.
            $assignedByCorrect = $a1 !== null && (int) $a1->assigned_by === $adminId && (int) $a1->employee_id === $driverOne && $a1->removed_by === null;
            $this->record(9, 'assigned_by stays the logged-in technician, removed_by is still unset', $assignedByCorrect && $adminId !== $driverOne);
            $removeOne = $a1 === null ? ['success' => false, 'errors' => ['T1 assignment was not created.']] : $service->removeTire((string) $a1->hash_id, [
                'removed_date' => $date,
                'removed_odometer' => (float) $a1->installed_odometer + 20,
                'removal_reason' => 'Driver acceptance test removal',
                'condition_after_removal' => 'USED_USABLE',
            ], $adminId);
            $closedOne = $a1 === null ? null : $this->assignmentForHash($db, (string) $a1->hash_id);
            $this->record(10, 'Removal closes the leg while preserving driver id and snapshot', $removeOne['success'] && $closedOne !== null && $closedOne->status === 'CLOSED' && (int) $closedOne->employee_id === $driverOne && $closedOne->employee_code === $snap1['employee_code'] && $closedOne->employee_name === $snap1['employee_name'] && (int) $closedOne->assigned_by === $adminId && (int) $closedOne->removed_by === $adminId, $this->errorText($removeOne));

            // T11: reassignment preserves the old snapshot and resolves the new vehicle's driver.
            $tireReassign = $this->createTestTire($db);
            $positionA2 = $this->freePosition($service, (int) $vehicleA->id);
            $r11a = $service->assignTire($this->assignmentInput($tireReassign, $vehicleA, $positionA2, $date, $this->nextOdometer($db, (int) $vehicleA->id), ['employee_id' => $driverOne]), $adminId);
            $oldReassign = $r11a['success'] ? $this->assignmentForHash($db, (string) $r11a['hash_id']) : null;
            if ($oldReassign !== null) $this->assignmentIds[] = (int) $oldReassign->id;
            $positionB1 = $this->freePosition($service, (int) $vehicleB->id);
            $r11b = $oldReassign === null ? ['success' => false, 'errors' => ['Initial assignment failed.']] : $service->reassignTire((string) $oldReassign->hash_id, [
                'removed_date' => $date,
                'removed_odometer' => (float) $oldReassign->installed_odometer + 20,
                'removal_reason' => 'Reassignment acceptance test',
                'condition_after_removal' => 'USED_USABLE',
                'vehicle_id' => (int) $vehicleB->id,
                'position_id' => $positionB1,
                'installed_date' => $date,
                'installed_odometer' => $this->nextOdometer($db, (int) $vehicleB->id),
                'assignment_reason' => 'Reassignment acceptance test',
            ], $adminId);
            $newReassign = $r11b['success'] ? $this->assignmentForHash($db, (string) $r11b['hash_id']) : null;
            if ($newReassign !== null) $this->assignmentIds[] = (int) $newReassign->id;
            $oldAfter = $oldReassign === null ? null : $this->assignmentForHash($db, (string) $oldReassign->hash_id);
            $this->record(11, 'Reassignment keeps the closed snapshot and resolves the new vehicle driver', $oldAfter !== null && $oldAfter->status === 'CLOSED' && (int) $oldAfter->employee_id === $driverOne && $newReassign !== null && $newReassign->status === 'ACTIVE' && (int) $newReassign->employee_id === $driverThree && $newReassign->employee_source === 'AUTO', $this->errorText($r11b));

            // T12/T13: handover modifies only driver fields and writes activity in one transaction.
            $tireHandover = $this->createTestTire($db);
            $positionA3 = $this->freePosition($service, (int) $vehicleA->id);
            $r12a = $service->assignTire($this->assignmentInput($tireHandover, $vehicleA, $positionA3, $date, $this->nextOdometer($db, (int) $vehicleA->id), ['employee_id' => $driverOne]), $adminId);
            $handoverRow = $r12a['success'] ? $this->assignmentForHash($db, (string) $r12a['hash_id']) : null;
            if ($handoverRow !== null) $this->assignmentIds[] = (int) $handoverRow->id;
            $emptyReason = $handoverRow === null ? ['success' => false, 'errors' => ['Assignment missing.']] : $service->changeAssignmentDriver((int) $handoverRow->id, $driverTwo, '');
            $this->record(13, 'Handover without a reason is blocked', ! $emptyReason['success'] && $this->containsError($emptyReason, 'Handover reason is required.'));
            $beforeHandover = $handoverRow === null ? null : $this->assignmentForHash($db, (string) $handoverRow->hash_id);
            $oldHandoverSnapshot = $service->buildEmployeeSnapshot($driverOne);
            $handover = $handoverRow === null ? ['success' => false, 'errors' => ['Assignment missing.']] : $service->changeAssignmentDriver((int) $handoverRow->id, $driverTwo, 'Vehicle custody transferred to new driver');
            $afterHandover = $handoverRow === null ? null : $this->assignmentForHash($db, (string) $handoverRow->hash_id);
            $driverTwoSnapshot = $service->buildEmployeeSnapshot($driverTwo);
            $handoverActivity = $handoverRow === null ? null : $db->table('tire_activity_logs')->where('assignment_id', (int) $handoverRow->id)->where('action_type', 'DRIVER_CHANGED')->where('field_changed', 'employee_id')->get(1)->getRow();
            $unchanged = $beforeHandover !== null && $afterHandover !== null
                && $beforeHandover->installed_date === $afterHandover->installed_date
                && (string) $beforeHandover->installed_odometer === (string) $afterHandover->installed_odometer
                && (string) $beforeHandover->segment_km === (string) $afterHandover->segment_km
                && (int) $beforeHandover->vehicle_id === (int) $afterHandover->vehicle_id
                && (int) $beforeHandover->position_id === (int) $afterHandover->position_id;
            $activityOk = $handoverActivity !== null && str_contains((string) $handoverActivity->old_value, $oldHandoverSnapshot['employee_code']) && str_contains((string) $handoverActivity->new_value, $driverTwoSnapshot['employee_code']) && $handoverActivity->comment === 'Vehicle custody transferred to new driver';
            $this->record(12, 'Active driver change preserves odometer/segment and logs old-to-new activity', $handover['success'] && $afterHandover !== null && (int) $afterHandover->employee_id === $driverTwo && $afterHandover->employee_source === 'MANUAL' && $unchanged && $activityOk, $this->errorText($handover));

            // T14/T15: closed rows use snapshots after rename and termination; active row uses live name.
            $oldDriverTwoName = $driverTwoSnapshot['employee_name'];
            $renamed = 'DriverTestRenamed ' . random_int(1000, 9999);
            $driverTwoUser = $db->table('employees')->select('user_id')->where('id', $driverTwo)->get()->getRow();
            $db->table('users')->where('id', (int) ($driverTwoUser->user_id ?? 0))->update([
                'first_name' => $renamed,
                'last_name' => 'Acceptance',
            ]);
            $liveAfterRename = $handoverRow === null ? null : $service->assignmentByHashId((string) $handoverRow->hash_id);
            $renameLiveOk = $liveAfterRename !== null && $liveAfterRename->responsible_employee_name === $renamed . ' Acceptance';
            $removedHandover = $handoverRow === null ? ['success' => false] : $service->removeTire((string) $handoverRow->hash_id, [
                'removed_date' => $date,
                'removed_odometer' => (float) $handoverRow->installed_odometer + 25,
                'removal_reason' => 'Close for history snapshot test',
                'condition_after_removal' => 'USED_USABLE',
            ], $adminId);
            $closedHandover = $handoverRow === null ? null : $service->assignmentByHashId((string) $handoverRow->hash_id);
            $closedSnapshotOk = $closedHandover !== null && $closedHandover->status === 'CLOSED' && $closedHandover->responsible_employee_name === $oldDriverTwoName;
            $this->record(14, 'Rename changes the active live name but closed rows keep their original snapshot', $renameLiveOk && $removedHandover['success'] && $closedSnapshotOk);
            $db->table('employees')->where('id', $driverTwo)->update(['employment_status' => 'terminated']);
            $afterTermination = $handoverRow === null ? null : $service->assignmentByHashId((string) $handoverRow->hash_id);
            $this->record(15, 'Terminating a driver does not hide or replace historical snapshot data', $afterTermination !== null && $afterTermination->responsible_employee_name === $oldDriverTwoName && $afterTermination->responsible_employee_code === $driverTwoSnapshot['employee_code']);

            // T16/T17: employee filter and tire history return the snapshot row.
            $filtered = $service->listAssignments(['employee_id' => $driverTwo]);
            $filterFound = array_filter($filtered['records'], static fn (object $row): bool => $handoverRow !== null && (int) $row->id === (int) $handoverRow->id) !== [];
            $this->record(16, 'Assignment list employee filter returns the selected driver history row', $filterFound);
            $history = $service->assignmentHistory($tireHandover);
            $historyFound = array_filter($history, static fn (object $row): bool => $handoverRow !== null && (int) $row->id === (int) $handoverRow->id && $row->responsible_employee_name === $oldDriverTwoName) !== [];
            $tireView = (string) file_get_contents(APPPATH . 'Modules/Tire/Views/tire_master/show.php');
            $this->record(17, 'Tire Master history shows the driver snapshot for each leg', $historyFound && str_contains($tireView, '<th>Driver</th>'));

            // T18: the existing request driver field is accepted directly by assignment input.
            $tireRequestShape = $this->createTestTire($db);
            $positionB2 = $this->freePosition($service, (int) $vehicleB->id);
            $r18 = $service->assignTire($this->assignmentInput($tireRequestShape, $vehicleB, $positionB2, $date, $this->nextOdometer($db, (int) $vehicleB->id), [
                'driver_employee_id' => $driverThree,
            ]), $adminId);
            $a18 = $r18['success'] ? $this->assignmentForHash($db, (string) $r18['hash_id']) : null;
            if ($a18 !== null) $this->assignmentIds[] = (int) $a18->id;
            $requestService = (string) file_get_contents(APPPATH . 'Modules/Tire/Services/TireRequestService.php');
            $this->record(18, 'Request driver_employee_id input carries through into the assignment employee_id', $a18 !== null && (int) $a18->employee_id === $driverThree && str_contains($requestService, 'driver_employee_id'));

            // T19: turn this row into a legacy NULL row, run the backfill twice, and compare stable reports.
            if ($a18 !== null) {
                $db->table('tire_assignments')->where('id', (int) $a18->id)->update([
                    'employee_id' => null,
                    'employee_code' => null,
                    'employee_name' => null,
                    'employee_source' => null,
                    'employee_override_reason' => null,
                ]);
            }
            $reportOne = $service->backfillAssignmentDrivers();
            $reportTwo = $service->backfillAssignmentDrivers();
            $backfilled = $a18 === null ? null : $this->assignmentForHash($db, (string) $a18->hash_id);
            $this->record(19, 'Backfill rerun is idempotent with the same report and no overwrite', $a18 !== null && $reportOne === $reportTwo && (int) $backfilled->employee_id === $driverThree && $backfilled->employee_source === 'AUTO');

            // T20: employee_user has neither the permission nor the server-side override path.
            $currentActorId = $employeeUserId;
            $employeeCanOverride = $permissionGranted(P::OVERRIDE_DRIVER, $employeeUserId);
            $overrideDenied = false;
            try {
                $service->validateEmployeeForAssignment($driverThree, (int) $vehicleC->id, true);
            } catch (\DomainException $exception) {
                $overrideDenied = str_contains($exception->getMessage(), 'This employee is not currently assigned to vehicle ' . $vehicleLabelC . '.');
            }
            $this->record(20, 'employee_user cannot access override permission or use it server-side', ! $employeeCanOverride && $overrideDenied);
        } catch (Throwable $exception) {
            $this->record(1, 'Acceptance scenarios completed without an uncaught exception', false, $exception->getMessage());
        } finally {
            if ($db->tableExists('audit_logs') && ($this->tireIds !== [] || $this->assignmentIds !== [])) {
                $auditBuilder = $db->table('audit_logs')->select('id')
                    ->groupStart()
                        ->groupStart()->where('entity_type', 'Tire')->whereIn('entity_id', $this->tireIds)->groupEnd()
                        ->orGroupStart()->where('entity_type', 'TireAssignment')->whereIn('entity_id', $this->assignmentIds)->groupEnd()
                    ->groupEnd();
                $auditIds = array_map(static fn (array $row): int => (int) $row['id'], $auditBuilder->get()->getResultArray());
            }
            if ($transactionStarted) $db->transRollback();
            if ($auditIds !== []) $db->table('audit_logs')->whereIn('id', $auditIds)->delete();
            $this->reportResults();
        }
    }

    private function userForGroup($db, string $group, bool $allowPrivileged): ?int
    {
        $sql = 'SELECT agu.user_id FROM auth_groups_users agu JOIN users u ON u.id=agu.user_id WHERE agu.`group`=? AND u.active=1';
        if (! $allowPrivileged) {
            $sql .= " AND NOT EXISTS (SELECT 1 FROM auth_groups_users x WHERE x.user_id=agu.user_id AND x.`group` IN ('superadmin','transport_operation_manager'))";
        }
        $row = $db->query($sql . ' ORDER BY agu.user_id LIMIT 1', [$group])->getRow();
        return $row === null ? null : (int) $row->user_id;
    }

    /** @return list<object> */
    private function emptyActiveVehicles($db, TireAssignmentService $service): array
    {
        $rows = $db->query("SELECT v.* FROM vehicles v WHERE v.status='active' AND v.deleted_at IS NULL AND v.vehicle_type IN ('power','trailer') AND NOT EXISTS (SELECT 1 FROM vehicle_assignments va WHERE va.vehicle_id=v.id AND va.status='Active' AND va.return_date IS NULL AND va.deleted_at IS NULL) ORDER BY v.id")->getResult();
        $vehicles = [];
        foreach ($rows as $vehicle) {
            if ($this->freePosition($service, (int) $vehicle->id, false) === null) continue;
            $vehicles[] = $vehicle;
            if (count($vehicles) === 3) break;
        }
        return $vehicles;
    }

    private function assertFixtureTire($db): void
    {
        if ($db->table('tires')->where('id', 5)->countAllResults() === 0 || $db->table('tire_specifications')->where('id', 1)->countAllResults() === 0) {
            throw new \RuntimeException('The existing tire/specification fixture rows 5 and 1 are required by this self-test.');
        }
    }

    private function insertVehicleAssignment($db, int $vehicleId, int $employeeId, int $userId): void
    {
        $db->table('vehicle_assignments')->insert([
            'hash_id' => bin2hex(random_bytes(16)),
            'employee_id' => $employeeId,
            'vehicle_id' => $vehicleId,
            'assigned_date' => date('Y-m-d'),
            'return_date' => null,
            'status' => 'Active',
            'assigned_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'deleted_at' => null,
        ]);
    }

    private function createTestTire($db): int
    {
        $row = $db->table('tires')->where('id', 5)->get()->getRowArray();
        unset($row['id']);
        $serial = 'DRIVERTEST-' . strtoupper(bin2hex(random_bytes(5)));
        $brandId = (int) $db->table('tire_specifications')->where('id', 1)->get()->getRow()->brand_id;
        $row = [...$row,
            'hash_id' => substr(bin2hex(random_bytes(10)), 0, 20),
            'serial_no' => $serial,
            'barcode' => null,
            'qr_code' => null,
            'qr_code_image' => null,
            'tire_type_id' => 1,
            'tire_specification_id' => 1,
            'tire_brand_id' => $brandId,
            'lifecycle_status' => 'AVAILABLE',
            'condition_status' => 'NEW',
            'is_active' => 1,
            'total_life_km' => 0,
            'long_storage_flag' => 0,
            'received_date' => date('Y-m-d'),
            'current_assignment_id' => null,
            'current_vehicle_id' => null,
            'current_position_id' => null,
            'current_installed_date' => null,
            'current_installed_odometer' => null,
            'installed_date' => null,
            'installed_odometer_km' => null,
            'deleted_at' => null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $db->table('tires')->insert($row);
        $id = (int) $db->insertID();
        $this->tireIds[] = $id;
        return $id;
    }

    private function freePosition(TireAssignmentService $service, int $vehicleId, bool $throw = true): ?int
    {
        foreach ($service->positionsForVehicle($vehicleId) as $position) {
            if (! $position->is_occupied) return (int) $position->id;
        }
        if ($throw) throw new \RuntimeException('No free tire position on test vehicle ' . $vehicleId . '.');
        return null;
    }

    private function nextOdometer($db, int $vehicleId): float
    {
        $vehicle = $db->table('vehicles')->select('current_odometer')->where('id', $vehicleId)->get()->getRow();
        return max(1000.0, (float) ($vehicle->current_odometer ?? 0)) + 10.0;
    }

    private function assignmentInput(int $tireId, object $vehicle, int $positionId, string $date, float $odometer, array $extra = []): array
    {
        return [...[
            'tire_id' => $tireId,
            'vehicle_id' => (int) $vehicle->id,
            'position_id' => $positionId,
            'installed_date' => $date,
            'installed_odometer' => $odometer,
            'assignment_reason' => 'Responsible driver acceptance test',
        ], ...$extra];
    }

    private function assignmentForHash($db, string $hashId): ?object
    {
        return $db->table('tire_assignments')->where('hash_id', $hashId)->get(1)->getRow();
    }

    /** @return list<string> */
    private function groupsForUser($db, int $userId): array
    {
        return array_map(static fn (object $row): string => (string) $row->group, $db->table('auth_groups_users')->select('group')->where('user_id', $userId)->get()->getResult());
    }

    /** @return array<string, list<string>> */
    private function storedPermissionMatrix($db): array
    {
        $builder = $db->table('settings')->where('class', get_class(config('AuthGroups')))->where('key', 'matrix');
        if ($db->fieldExists('context', 'settings')) $builder->where('context', null);
        $row = $builder->get()->getRow();
        $matrix = $row === null ? null : @unserialize((string) $row->value, ['allowed_classes' => false]);
        if (is_array($matrix)) return $matrix;
        $configured = config('AuthGroups')->matrix ?? [];
        return is_array($configured) ? $configured : [];
    }

    private function containsError(array $result, string $text): bool
    {
        foreach ((array) ($result['errors'] ?? []) as $error) if (str_contains((string) $error, $text)) return true;
        return false;
    }

    private function errorText(array $result): string
    {
        return implode(' ', (array) ($result['errors'] ?? []));
    }

    private function record(int $case, string $label, bool $passed, string $detail = ''): void
    {
        $this->results[$case] = ['label' => $label, 'passed' => $passed, 'detail' => $detail];
    }

    private function reportResults(): void
    {
        $passed = 0;
        for ($case = 1; $case <= 20; $case++) {
            $result = $this->results[$case] ?? ['label' => 'scenario did not run', 'passed' => false, 'detail' => 'Earlier prerequisite or fixture setup failed.'];
            if ($result['passed']) $passed++;
            CLI::write(sprintf('%s T%d %s%s', $result['passed'] ? 'PASS' : 'FAIL', $case, $result['label'], $result['detail'] !== '' ? ' — ' . $result['detail'] : ''), $result['passed'] ? 'green' : 'red');
        }
        CLI::write(sprintf('RESULT: %d/20 passed, %d failed', $passed, 20 - $passed), $passed === 20 ? 'green' : 'red');
        if ($passed !== 20) exit(1);
    }
}
