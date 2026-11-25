<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Tire\Constants\TireInspectionPermissions as P;
use App\Modules\Tire\Constants\TireInspectionStatus as S;
use App\Modules\Tire\Services\TireAccessService;
use App\Modules\Tire\Services\TireInspectionService;
use App\Modules\Tire\Services\TirePolicyEngine;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\BaseConnection;
use Throwable;

/** Rollback-only acceptance checks for the tire inspection workflow. */
final class TireInspectionAcceptanceTest extends BaseCommand
{
    protected $group = 'Tire';
    protected $name = 'tire:inspection-acceptance';
    protected $description = 'Runs the T1–T25 tire inspection acceptance checks against the configured database.';

    /** @var list<array{label: string, passed: bool}> */
    private array $results = [];

    /** @var list<int> */
    private array $auditInspectionIds = [];

    public function run(array $params): void
    {
        $db = db_connect();
        $outerTransactionStarted = false;
        $service = null;

        try {
            foreach (['tire_inspections', 'tire_inspection_photos', 'tire_requests', 'tire_assignments'] as $table) {
                if (! $db->tableExists($table)) throw new \RuntimeException('Run the Tire inspection migration before this acceptance command.');
            }

            $inspectorId = $this->firstUserForGroups($db, ['mechanic', 'transport_operation_officer', 'superadmin']);
            $managerId = $this->firstUserForGroups($db, ['transport_operation_manager', 'superadmin']);
            $employeeUserId = $this->firstUserForGroups($db, ['employee_user']);
            if ($inspectorId === null || $managerId === null || $employeeUserId === null) {
                throw new \RuntimeException('Acceptance fixtures require an inspector, manager, and employee_user account.');
            }

            $assignment = $db->table('tire_assignments')->select('id, vehicle_id, position_id, tire_id, installed_odometer')
                ->where('asset_type', 'truck')->where('status', 'ACTIVE')->where('deleted_at', null)->orderBy('id', 'ASC')->get(1)->getRow();
            if ($assignment === null) throw new \RuntimeException('A live active truck tire assignment is required for T5, T12, T18, T20, T21, and T23.');
            $vehicle = $db->table('vehicles')->where('id', (int) $assignment->vehicle_id)->where('deleted_at', null)->get(1)->getRow();
            $position = $db->table('tire_positions')->where('id', (int) $assignment->position_id)->where('deleted_at', null)->get(1)->getRow();
            $tire = $db->table('tires')->where('id', (int) $assignment->tire_id)->where('deleted_at', null)->get(1)->getRow();
            if ($vehicle === null || $position === null || $tire === null || (int) $tire->is_active !== 1) {
                throw new \RuntimeException('The active truck assignment does not have valid tire, vehicle, and position rows.');
            }

            $vehicleId = (int) $vehicle->id;
            $positionId = (int) $position->id;
            $tireId = (int) $tire->id;
            $assignmentId = (int) $assignment->id;
            $odometer = max((float) ($vehicle->current_odometer ?? 0), (float) ($assignment->installed_odometer ?? 0));
            $service = new TireInspectionService($db);
            $engine = new TirePolicyEngine();

            $premiumSnapshot = $service->buildPolicySnapshot('truck', 'Premium', date('Y-m-d'));
            $trailerSnapshot = $service->buildPolicySnapshot('trailer', 'Premium', date('Y-m-d'));
            $chinaSnapshot = $service->buildPolicySnapshot('truck', 'China', date('Y-m-d'));
            $premiumPolicy = $this->enginePolicy($premiumSnapshot);
            $trailerPolicy = $this->enginePolicy($trailerSnapshot);
            $chinaPolicy = $this->enginePolicy($chinaSnapshot);
            $dummyTire = ['condition_status' => 'NEW', 'total_life_km' => 0];

            $t1 = $engine->evaluate(['asset_type' => 'truck', 'tire_id' => 1, 'tread_depth_mm' => 2.8, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 0], $premiumPolicy);
            $this->record('T1 truck tread 2.8 mm replaces and cites 3.0 mm', $t1['system_recommendation'] === 'REPLACE' && str_contains($t1['recommendation_reason'], '3.00 mm'));

            $t2 = $engine->evaluate(['asset_type' => 'trailer', 'tire_id' => 1, 'tread_depth_mm' => 1.5, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 0], $trailerPolicy);
            $this->record('T2 trailer tread 1.5 mm replaces with a 1.60 mm snapshot', $t2['system_recommendation'] === 'REPLACE' && abs((float) ($trailerSnapshot['policy_min_tread'] ?? 0) - 1.6) < 0.001);

            $t3 = $engine->evaluate(['asset_type' => 'trailer', 'tire_id' => 1, 'tread_depth_mm' => 2.0, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 0], $trailerPolicy);
            $this->record('T3 trailer tread 2.0 mm is safe to run', $t3['system_recommendation'] === 'SAFE_TO_RUN');

            $t4 = $engine->evaluate(['asset_type' => 'truck', 'tire_id' => 1, 'tread_depth_mm' => 18, 'pressure_bar' => 8.5, 'wire_exposed_flag' => 1], $dummyTire, ['segment_km' => 0], $premiumPolicy);
            $this->record('T4 exposed wire forces critical safety replacement', $t4['system_recommendation'] === 'REPLACE' && $t4['safety_fail'] && $t4['severity'] === 'CRITICAL');

            $t6 = $engine->evaluate(['asset_type' => 'truck', 'tire_id' => 1, 'tread_depth_mm' => 4.0, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 70000], $premiumPolicy);
            $this->record('T6 Premium tire at 70,000 km rotates to trailer', $t6['system_recommendation'] === 'ROTATE_TO_TRAILER' && $t6['rotation_eligible']);

            $t7 = $engine->evaluate(['asset_type' => 'truck', 'tire_id' => 1, 'tread_depth_mm' => 2.8, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 70000], $premiumPolicy);
            $this->record('T7 low tread replacement takes precedence over rotation', $t7['system_recommendation'] === 'REPLACE' && ! $t7['rotation_eligible']);

            $t8 = $engine->evaluate(['asset_type' => 'truck', 'tire_id' => 1, 'tread_depth_mm' => 4.0, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 60000], $chinaPolicy);
            $this->record('T8 China tire at 60,000 km rotates to trailer', $t8['system_recommendation'] === 'ROTATE_TO_TRAILER' && $t8['rotation_eligible']);

            $t9 = $engine->evaluate(['asset_type' => 'truck', 'tire_id' => 1, 'tread_depth_mm' => 4.0, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 60000], $premiumPolicy);
            $this->record('T9 Premium tire below its 70,000 km limit stays safe', $t9['system_recommendation'] === 'SAFE_TO_RUN');

            $t10 = $engine->evaluate(['asset_type' => 'truck', 'tire_id' => 1, 'snapshot_total_km' => 100000, 'tread_depth_mm' => 4.0, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 0], $premiumPolicy);
            $this->record('T10 exhausted 100,000 km total life requires replacement', $t10['system_recommendation'] === 'REPLACE');

            $t11 = $engine->evaluate(['asset_type' => 'truck', 'tire_id' => 1, 'tread_depth_mm' => 4.0, 'pressure_bar' => 7.4], $dummyTire, ['segment_km' => 0], $premiumPolicy);
            $this->record('T11 low pressure monitors and flags negligence candidate', $t11['system_recommendation'] === 'MONITOR' && $t11['driver_negligence_candidate']);

            $db->transBegin();
            $outerTransactionStarted = true;

            $gateFixture = $this->createFixture($db, $inspectorId, $vehicleId, $positionId, $tireId, $assignmentId, 'REPAIR');
            $t5 = $service->submitInspection($gateFixture['inspection_hash'], $inspectorId, $this->measurements($odometer, 'SAFE_TO_RUN', ['wire_exposed_flag' => '1']));
            $this->record('T5 safety-fail tire cannot be marked safe by an inspector', $this->failedWith($t5, 'A safety-fail tyre cannot be marked safe to run.'));

            $draft = $service->findByHash($gateFixture['inspection_hash']);
            $draftInput = $this->measurements($odometer, 'MONITOR');
            $preview = $service->preview($gateFixture['inspection_hash'], $draftInput);
            $recommended = (string) ($preview['verdict']['system_recommendation'] ?? 'SAFE_TO_RUN');
            $mismatch = in_array($recommended, ['REPLACE', 'ROTATE_TO_TRAILER'], true) ? 'SAFE_TO_RUN' : 'REPLACEMENT_REQUIRED';
            $t12 = $service->submitInspection($gateFixture['inspection_hash'], $inspectorId, $this->measurements($odometer, $mismatch));
            $this->record('T12 mismatched inspector finding requires an override reason', $this->failedWith($t12, 'An override reason is required (minimum 20 characters).'));

            $submitFixture = $this->createFixture($db, $inspectorId, $vehicleId, $positionId, $tireId, $assignmentId, 'REPAIR');
            $t23 = $service->submitInspection($submitFixture['inspection_hash'], $inspectorId, $this->measurements($odometer, 'REPLACEMENT_REQUIRED', [
                'tread_depth_mm' => '2.80', 'system_recommendation' => 'SAFE_TO_RUN',
            ]));
            $submitted = $service->findByHash($submitFixture['inspection_hash']);
            $dbSubmitted = $db->table('tire_inspections')->where('id', $submitFixture['inspection_id'])->get(1)->getRow();
            $this->record('T23 server verdict overrides a client SAFE_TO_RUN value', ! empty($t23['success']) && $submitted !== null && $submitted->system_recommendation === 'REPLACE', $this->resultSummary($t23) . '; stored=' . ($submitted->system_recommendation ?? 'missing') . '; db_status=' . ($dbSubmitted->status ?? 'missing'));

            $t20 = $service->verifyInspection($submitFixture['inspection_hash'], $inspectorId, 'Acceptance self-verification check');
            $this->record('T20 inspector cannot verify their own inspection', $this->failedWith($t20, 'You cannot verify your own inspection.'), $this->resultSummary($t20));

            $policyRow = $db->table('tire_policy_parameters')->where('parameter_code', 'minimum_truck_tread_depth')->where('is_active', 1)->where('deleted_at', null)->get(1)->getRow();
            if ($policyRow === null) throw new \RuntimeException('The active minimum_truck_tread_depth policy is required for T18 and T21.');
            $db->table('tire_policy_parameters')->where('id', (int) $policyRow->id)->update(['value_number' => 3.5]);
            $frozen = $service->findByHash($submitFixture['inspection_hash']);
            $this->record('T18 submitted inspection keeps its 3.00 mm policy snapshot', $frozen !== null && abs((float) ($frozen->policy['policy_min_tread'] ?? 0) - 3.0) < 0.001, 'stored=' . ($frozen->policy['policy_min_tread'] ?? 'missing'));

            $t19 = $this->testDriverGate($db, $employeeUserId);
            $this->record('T19 employee_user is denied inspection queue and denial redirects to admin with an error', $t19['passed'], $t19['detail']);

            $t13Data = [];
            $this->setInspectionState($db, $submitFixture['inspection_id'], $submitFixture['request_id'], S::VERIFIED, 'VERIFIED');
            $t13 = $service->approveInspection($submitFixture['inspection_hash'], $managerId, $t13Data);
            $this->record('T13 approval without physical visit is blocked', $this->failedWith($t13, 'Physical visit confirmation is required before approval.'));

            $this->setInspectionState($db, $submitFixture['inspection_id'], $submitFixture['request_id'], S::VERIFIED, 'VERIFIED');
            $t14 = $service->approveInspection($submitFixture['inspection_hash'], $managerId, ['physical_visit_confirmed' => '1']);
            $this->record('T14 approval without authorized source is blocked', $this->failedWith($t14, 'Please select the authorised tyre source.'));

            $this->setInspectionState($db, $submitFixture['inspection_id'], $submitFixture['request_id'], S::VERIFIED, 'VERIFIED');
            $t15 = $service->approveInspection($submitFixture['inspection_hash'], $managerId, ['physical_visit_confirmed' => '1', 'authorized_source' => 'REPAIR']);
            $this->record('T15 approval without a linked work order is blocked', $this->failedWith($t15, 'A work order must be linked before approval.'));

            $this->setInspectionState($db, $submitFixture['inspection_id'], $submitFixture['request_id'], S::VERIFIED, 'VERIFIED');
            $t16 = $service->approveInspection($submitFixture['inspection_hash'], $managerId, ['physical_visit_confirmed' => '1', 'authorized_source' => 'CANNIBALIZE']);
            $this->record('T16 cannibalisation without Transport Head approval is blocked', ! ($t16['success'] ?? false));

            $this->setInspectionState($db, $submitFixture['inspection_id'], $submitFixture['request_id'], 'PENDING', 'PENDING');
            $t17 = $service->approveInspection($submitFixture['inspection_hash'], $managerId, []);
            $this->record('T17 pending inspection cannot skip directly to approval', $this->failedWith($t17, 'Only verified inspections can be approved.'));

            $rework = $this->createFixture($db, $inspectorId, $vehicleId, $positionId, $tireId, $assignmentId, 'REPAIR');
            $firstSubmit = $service->submitInspection($rework['inspection_hash'], $inspectorId, $this->measurements($odometer, 'REPLACEMENT_REQUIRED', ['tread_depth_mm' => '2.80']));
            $firstSnapshot = $db->table('tire_inspections')->where('id', $rework['inspection_id'])->get(1)->getRow();
            $returned = $service->returnForRework($rework['inspection_hash'], $managerId, 'Please remeasure tread depth.');
            $db->table('tire_policy_parameters')->where('id', (int) $policyRow->id)->update(['value_number' => 3.7]);
            $draftSaved = $service->saveDraft($rework['inspection_hash'], $inspectorId, $this->measurements($odometer + 1, 'SAFE_TO_RUN', [
                'tread_depth_mm' => '4.00', 'technical_notes' => 'Remeasured after supervisor rework.',
            ]));
            $resubmitted = $service->submitInspection($rework['inspection_hash'], $inspectorId, $this->measurements($odometer + 1, 'SAFE_TO_RUN', [
                'tread_depth_mm' => '4.00', 'technical_notes' => 'Remeasured after supervisor rework.',
            ]));
            $reworkRow = $service->findByHash($rework['inspection_hash']);
            $queueHasRequest = $this->queueContains($service->queue(), $rework['request_hash']);
            $t21Passed = ! empty($firstSubmit['success']) && ! empty($returned['success']) && ! empty($draftSaved['success']) && ! empty($resubmitted['success']) && $firstSnapshot !== null && abs((float) ($firstSnapshot->policy_min_tread ?? 0) - 3.5) < 0.001 && $reworkRow !== null && $reworkRow->status === S::SUBMITTED && abs((float) ($reworkRow->policy['policy_min_tread'] ?? 0) - 3.7) < 0.001 && $queueHasRequest;
            $t21Detail = 'submit=' . $this->resultSummary($firstSubmit) . ', return=' . $this->resultSummary($returned) . ', draft=' . $this->resultSummary($draftSaved) . ', resubmit=' . $this->resultSummary($resubmitted) . ', first_snapshot=' . ($firstSnapshot->policy_min_tread ?? 'missing') . ', latest=' . ($reworkRow->policy['policy_min_tread'] ?? 'missing') . ', status=' . ($reworkRow->status ?? 'missing') . ', queued=' . (int) $queueHasRequest;
            $this->record('T21 rework resubmission refreshes snapshot and returns request to queue', $t21Passed, $t21Detail);

            $emptyRequest = $this->createFixture($db, $inspectorId, $vehicleId, $positionId, null, null, 'NEW_TIRE');
            $emptyInspection = $service->startInspection($emptyRequest['request_id'], $inspectorId);
            $this->auditInspectionIds[] = (int) $emptyInspection->id;
            $t22 = $service->submitInspection((string) $emptyInspection->hash_id, $inspectorId, [
                'inspection_date' => date('Y-m-d'),
                'inspector_finding' => 'REPLACEMENT_REQUIRED',
                'technical_notes' => 'No tire is installed in this position.',
            ]);
            $emptySaved = $service->findByHash((string) $emptyInspection->hash_id);
            $this->record('T22 empty position submits without measurements', ! empty($t22['success']) && $emptySaved !== null && $emptySaved->tire_id === null && $emptySaved->system_recommendation === 'REPLACE', $this->resultSummary($t22) . '; stored=' . ($emptySaved->system_recommendation ?? 'missing'));

            $maintenance = $this->createMaintenanceCostFixture($db, $inspectorId, $vehicleId);
            $baseCost = $service->computeRepairCost($vehicleId, $tireId);
            $db->table('maintenance_activities')->insert([
                'maintenance_request_id' => $maintenance,
                'activity_type' => 'Tire repair acceptance fixture',
                'activity_date' => date('Y-m-d'),
                'description' => 'Tire replacement test activity.',
                'quantity' => 1,
                'unit_cost' => 123.45,
                'total_amount' => 123.45,
                'status' => 'completed',
                'notes' => 'Rollback-only acceptance fixture.',
            ]);
            $history = $service->buildTireHistorySnapshot($tireId, $assignmentId, $odometer, $vehicleId, date('Y-m-d'));
            $expectedCost = ($baseCost ?? 0.0) + 123.45;
            $this->record('T24 repair cost snapshot is the recorded sum, not a hardcoded zero', $history['snapshot_repair_cost'] !== null && abs((float) $history['snapshot_repair_cost'] - $expectedCost) < 0.001);

            $t25 = $this->testAxleMismatch($db, $service, $inspectorId, $vehicle, $position, $tire, $assignment, $odometer);
            $this->record('T25 same-axle size mismatch names the conflicting tire serial', $t25);
        } catch (Throwable $exception) {
            CLI::error('Acceptance setup/runtime failure: ' . $exception->getMessage());
            $this->record('Acceptance setup/runtime', false);
        } finally {
            if ($outerTransactionStarted) $db->transRollback();
            if ($this->auditInspectionIds !== [] && $db->tableExists('audit_logs')) {
                $db->table('audit_logs')->where('entity_type', 'tire_inspections')->whereIn('entity_id', array_values(array_unique($this->auditInspectionIds)))->delete();
            }
        }

        foreach ($this->results as $result) {
            $line = ($result['passed'] ? 'PASS ' : 'FAIL ') . $result['label'];
            if (($result['detail'] ?? '') !== '') $line .= ' — ' . $result['detail'];
            CLI::write($line, $result['passed'] ? 'green' : 'red');
        }
        $passed = count(array_filter($this->results, static fn (array $result): bool => $result['passed']));
        CLI::write(sprintf('RESULT: %d/%d passed, %d failed; transactional fixtures rolled back.', $passed, count($this->results), count($this->results) - $passed));
        if ($this->results === [] || $passed !== count($this->results)) exit(1);
    }

    private function firstUserForGroups(BaseConnection $db, array $groups): ?int
    {
        $row = $db->table('auth_groups_users')->select('user_id')->whereIn('group', $groups)->orderBy('user_id', 'ASC')->get(1)->getRow();
        return $row === null ? null : (int) $row->user_id;
    }

    /** @return array{request_id:int,request_hash:string,inspection_id:int,inspection_hash:string} */
    private function createFixture(BaseConnection $db, int $userId, int $vehicleId, int $positionId, ?int $tireId, ?int $assignmentId, string $requestType): array
    {
        $now = date('Y-m-d H:i:s');
        $requestHash = bin2hex(random_bytes(10));
        $inspectionHash = bin2hex(random_bytes(16));
        $db->table('tire_requests')->insert([
            'hash_id' => $requestHash,
            'request_number' => 'TRQ-AC-' . strtoupper(bin2hex(random_bytes(3))),
            'request_date' => date('Y-m-d'),
            'requested_by' => $userId,
            'requested_by_user_id' => $userId,
            'vehicle_id' => $vehicleId,
            'position_id' => $positionId,
            'tire_id' => $tireId,
            'assignment_id' => $assignmentId,
            'request_type' => $requestType,
            'priority' => 'HIGH',
            'current_odometer' => null,
            'reason' => 'Rollback-only tire inspection acceptance fixture.',
            'problem_description' => 'Temporary acceptance fixture; transaction rollback only.',
            'status' => 'PENDING',
            'created_by' => $userId,
            'updated_by' => $userId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $requestId = (int) $db->insertID();
        if ($requestId < 1) throw new \RuntimeException('Could not create the rollback-only request fixture.');

        $position = $db->table('tire_positions')->select('asset_type')->where('id', $positionId)->get(1)->getRow();
        if ($position === null) throw new \RuntimeException('The acceptance fixture tire position disappeared.');
        $db->table('tire_inspections')->insert([
            'hash_id' => $inspectionHash,
            'request_id' => $requestId,
            'tire_id' => $tireId,
            'assignment_id' => $assignmentId,
            'vehicle_id' => $vehicleId,
            'position_id' => $positionId,
            'asset_type' => strtolower((string) $position->asset_type),
            'inspector_user_id' => $userId,
            'inspection_date' => date('Y-m-d'),
            'status' => S::DRAFT,
            'created_by' => $userId,
            'updated_by' => $userId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $inspectionId = (int) $db->insertID();
        if ($inspectionId < 1) throw new \RuntimeException('Could not create the rollback-only inspection fixture.');
        $this->auditInspectionIds[] = $inspectionId;

        return ['request_id' => $requestId, 'request_hash' => $requestHash, 'inspection_id' => $inspectionId, 'inspection_hash' => $inspectionHash];
    }

    private function measurements(float $odometer, string $finding, array $overrides = []): array
    {
        return array_merge([
            'inspection_date' => date('Y-m-d'),
            'odometer' => (string) $odometer,
            'pressure_bar' => '8.50',
            'tread_depth_mm' => '18.00',
            'inspector_finding' => $finding,
            'technical_notes' => 'Rollback-only acceptance measurement.',
            'driver_negligence_flag' => '0',
        ], $overrides);
    }

    private function enginePolicy(array $snapshot): array
    {
        return [
            'pressure_standard_bar' => $snapshot['policy_pressure_standard'] ?? 0,
            'pressure_low_bar' => $snapshot['policy_pressure_low'] ?? 0,
            'low_pressure_warning_percent' => $snapshot['policy_low_warning_percent'] ?? 0,
            'minimum_tread_mm' => $snapshot['policy_min_tread'] ?? 0,
            'minimum_trailer_tread_mm' => $snapshot['policy_min_trailer_tread'] ?? 0,
            'truck_limit_km' => $snapshot['policy_truck_limit_km'] ?? 0,
            'total_life_km' => $snapshot['policy_total_life_km'] ?? 0,
        ];
    }

    private function failedWith(array $result, string $message): bool
    {
        return ! ($result['success'] ?? false) && in_array($message, $result['errors'] ?? [], true);
    }

    private function resultSummary(array $result): string
    {
        $inspection = $result['inspection'] ?? null;
        return 'success=' . (int) ($result['success'] ?? false)
            . ', errors=' . implode('|', $result['errors'] ?? [])
            . ', message=' . (string) ($result['message'] ?? '')
            . ', status=' . (string) ($inspection->status ?? 'missing');
    }

    private function setInspectionState(BaseConnection $db, int $inspectionId, int $requestId, string $inspectionStatus, string $requestStatus): void
    {
        $db->table('tire_inspections')->where('id', $inspectionId)->update(['status' => $inspectionStatus]);
        $db->table('tire_requests')->where('id', $requestId)->update(['status' => $requestStatus]);
    }

    /** @return array{passed:bool,detail:string} */
    private function testDriverGate(BaseConnection $db, int $employeeUserId): array
    {
        $matrix = config('AuthGroups')->matrix ?? [];
        $groups = array_values(array_map('strval', array_column(
            $db->table('auth_groups_users')->select('group')->where('user_id', $employeeUserId)->get()->getResultArray(),
            'group'
        )));
        $permissionChecker = static function (string $permission, int $userId) use ($matrix, $employeeUserId, $groups): bool {
            if ($userId !== $employeeUserId) return false;
            foreach ($groups as $group) if (in_array($permission, $matrix[$group] ?? [], true)) return true;
            return false;
        };
        $access = new TireAccessService($db, $permissionChecker);
        $controller = file_get_contents(APPPATH . 'Modules/Tire/Controllers/TireInspectionController.php') ?: '';
        $routes = file_get_contents(APPPATH . 'Modules/Tire/Config/Routes.php') ?: '';
        $denied = ! $access->hasPermission($employeeUserId, P::VIEW);
        $gated = str_contains($controller, 'if (! $this->allowed(P::VIEW)) return $this->denied();');
        $redirects = str_contains($controller, "redirect()->to(site_url(ADMIN_AREA))->with('error'");
        $routed = str_contains($routes, "'tires/inspections'");
        return ['passed' => $denied && $gated && $redirects && $routed, 'detail' => 'denied=' . (int) $denied . ', gated=' . (int) $gated . ', redirect=' . (int) $redirects . ', route=' . (int) $routed];
    }

    private function queueContains(array $queue, string $requestHash): bool
    {
        foreach ($queue as $request) if ((string) ($request->hash_id ?? '') === $requestHash) return true;
        return false;
    }

    private function createMaintenanceCostFixture(BaseConnection $db, int $reportedBy, int $vehicleId): int
    {
        $db->table('maintenance_requests')->insert([
            'hash_id' => bin2hex(random_bytes(20)),
            'order_number' => 'AC-' . strtoupper(bin2hex(random_bytes(6))),
            'vehicle_id' => $vehicleId,
            'reported_by' => $reportedBy,
            'requested_date' => date('Y-m-d H:i:s'),
            'type' => 'corrective',
            'severity' => 'light',
            'problem_description' => 'Rollback-only tire cost acceptance fixture.',
            'status' => 'requested',
        ]);
        $id = (int) $db->insertID();
        if ($id < 1) throw new \RuntimeException('Could not create the rollback-only maintenance cost fixture.');
        return $id;
    }

    private function testAxleMismatch(BaseConnection $db, TireInspectionService $service, int $userId, object $vehicle, object $position, object $tire, object $assignment, float $odometer): bool
    {
        $prefix = explode('-', (string) $position->position_code, 2)[0];
        $neighbor = $db->table('tire_positions')->where('asset_type', 'truck')->where('deleted_at', null)->where('position_code LIKE', $prefix . '-%')->where('id !=', (int) $position->id)->orderBy('position_code', 'ASC')->get()->getResult();
        $targetPosition = null;
        foreach ($neighbor as $candidate) {
            if ($db->table('tire_assignments')->where('vehicle_id', (int) $vehicle->id)->where('position_id', (int) $candidate->id)->where('status', 'ACTIVE')->where('deleted_at', null)->countAllResults() === 0) {
                $targetPosition = $candidate;
                break;
            }
        }
        if ($targetPosition === null) return false;

        $testSize = 'AC-' . strtoupper(bin2hex(random_bytes(5)));
        $db->table('tire_specifications')->insert([
            'hash_id' => bin2hex(random_bytes(10)),
            'brand_id' => (int) $tire->tire_brand_id,
            'tire_size' => $testSize,
            'ply_rating' => 10,
            'pattern' => 'ACCEPTANCE-TEST',
            'suitable_axle_types' => 'drive',
            'tube_type' => 'TUBELESS',
            'expected_distance_km' => 100000,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $specificationId = (int) $db->insertID();
        if ($specificationId < 1) return false;

        $serial = 'AC-' . strtoupper(bin2hex(random_bytes(5)));
        $db->table('tires')->insert([
            'hash_id' => bin2hex(random_bytes(10)),
            'serial_no' => $serial,
            'item_id' => (int) $tire->item_id,
            'tire_type_id' => $specificationId,
            'tire_brand_id' => (int) $tire->tire_brand_id,
            'condition_status' => 'NEW',
            'lifecycle_status' => 'IN_STOCK',
            'is_active' => 1,
            'created_by' => $userId,
            'updated_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $candidateTireId = (int) $db->insertID();
        if ($candidateTireId < 1) return false;

        $db->table('tire_assignments')->insert([
            'hash_id' => bin2hex(random_bytes(20)),
            'tire_id' => $candidateTireId,
            'vehicle_id' => (int) $vehicle->id,
            'position_id' => (int) $targetPosition->id,
            'asset_type' => 'truck',
            'status' => 'ACTIVE',
            'installed_date' => date('Y-m-d'),
            'installed_odometer' => $odometer,
            'assigned_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        if ((int) $db->insertID() < 1) return false;

        $mismatch = $service->checkSameAxle((int) $vehicle->id, (int) $position->id, (int) $tire->id);
        return ! empty($mismatch['axle_mismatch'])
            && str_contains((string) $mismatch['note'], $serial)
            && str_contains((string) $mismatch['note'], 'size differs');
    }

    private function record(string $label, bool $passed, string $detail = ''): void
    {
        $this->results[] = ['label' => $label, 'passed' => $passed, 'detail' => $detail];
    }
}
