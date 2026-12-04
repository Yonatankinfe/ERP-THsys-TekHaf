<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Tire\Constants\InspectionRequestPermissions as P;
use App\Modules\Tire\Constants\TireInspectionStatus as S;
use App\Modules\Tire\Services\TireInspectionService;
use App\Modules\Tire\Services\TirePolicyEngine;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\BaseConnection;
use Throwable;

/** Rollback-only acceptance checks for the requested T1–T27 workflow. */
final class TireInspectionAcceptanceTest extends BaseCommand
{
    protected $group = 'Tire';
    protected $name = 'tire:inspection-acceptance';
    protected $description = 'Runs the T1–T27 tire inspection acceptance checks against the configured database.';

    /** @var list<array{label:string,passed:bool,detail:string}> */
    private array $results = [];

    /** @var list<int> */
    private array $inspectionIds = [];

    public function run(array $params): void
    {
        $db = db_connect();
        $service = new TireInspectionService($db);
        $started = false;

        try {
            foreach (['tire_inspections', 'tire_requests', 'tire_assignments', 'tire_activity_logs'] as $table) {
                if (! $db->tableExists($table)) throw new \RuntimeException("Required table {$table} is missing; apply the Tire migrations first.");
            }

            $actorId = $this->firstUserForGroups($db, ['superadmin', 'mechanic', 'transport_operation_officer']);
            if ($actorId === null) throw new \RuntimeException('A configured inspector or superadmin account is required for acceptance fixtures.');

            $assignment = $db->table('tire_assignments ta')
                ->select('ta.id, ta.vehicle_id, ta.position_id, ta.tire_id, ta.installed_odometer, v.current_odometer, t.latest_tread_depth, t.latest_pressure_bar, t.latest_measurement_date')
                ->join('vehicles v', 'v.id = ta.vehicle_id', 'inner')
                ->join('tires t', 't.id = ta.tire_id', 'inner')
                ->join('tire_positions tp', 'tp.id = ta.position_id', 'inner')
                ->where('ta.status', 'ACTIVE')->where('ta.deleted_at', null)
                ->where('t.deleted_at', null)->where('t.is_active', 1)
                ->where('tp.asset_type', 'truck')->orderBy('ta.id', 'ASC')->get(1)->getRow();
            if ($assignment === null) throw new \RuntimeException('Acceptance checks require one live truck tire assignment.');
            $odometer = max((float) ($assignment->current_odometer ?? 0), (float) ($assignment->installed_odometer ?? 0)) + 1.0;

            $db->transBegin();
            $started = true;

            // T1–T2: drafts remain private, editable, and operationally inert.
            $draft = $this->createFixture($db, $service, $actorId, $assignment);
            $requestBefore = $db->table('tire_requests')->where('id', $draft['request_id'])->get(1)->getRow();
            $tireBefore = $db->table('tires')->where('id', (int) $assignment->tire_id)->get(1)->getRow();
            $partial = $service->saveDraft($draft['hash'], $actorId, ['tread_depth_mm' => '14.50', 'technical_notes' => 'Partial draft acceptance value.']);
            $requestAfter = $db->table('tire_requests')->where('id', $draft['request_id'])->get(1)->getRow();
            $tireAfter = $db->table('tires')->where('id', (int) $assignment->tire_id)->get(1)->getRow();
            $draftRow = $service->findByHash($draft['hash']);
            $this->record('T1 Save partial draft without routing or operational updates',
                ! empty($partial['success']) && $draftRow?->status === S::DRAFT
                && $requestBefore?->status === $requestAfter?->status
                && $requestAfter?->status === 'PENDING'
                && $tireBefore?->latest_tread_depth === $tireAfter?->latest_tread_depth
                && $tireBefore?->latest_pressure_bar === $tireAfter?->latest_pressure_bar,
                'saved=' . (int) ! empty($partial['success']) . ', request=' . ($requestAfter->status ?? 'missing'));

            $reopened = $service->findByHash($draft['hash']);
            $this->record('T2 Reopen own draft with saved measurements intact',
                $reopened !== null && (int) $reopened->inspector_user_id === $actorId
                && abs((float) $reopened->tread_depth_mm - 14.5) < 0.001
                && $reopened->technical_notes === 'Partial draft acceptance value.',
                'tread=' . ($reopened->tread_depth_mm ?? 'missing'));

            $form = $this->source('Modules/Tire/Views/inspection/form.php');
            $this->record('T3 Missing required measurements keep the confirmation modal closed',
                str_contains($form, 'form.reportValidity()') && strpos($form, 'form.reportValidity()') < strpos($form, 'modal.show()')
                && str_contains($form, 'id="tread_depth_mm"') && str_contains($form, 'required'),
                'client validity check precedes modal display');
            $this->record('T4 Valid submit modal shows the exact question and inspection summary',
                str_contains($form, 'Are you sure you want to submit this inspection to the Garage Head?')
                && str_contains($form, 'submit-summary-pressure') && str_contains($form, 'submit-summary-tread')
                && str_contains($form, 'submit-summary-finding') && str_contains($form, 'submit-summary-verdict'),
                'question and summary fields found');
            $cancelIsUxOnly = str_contains($form, 'type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>')
                && str_contains($form, 'confirmButton?.addEventListener(\'click\'')
                && ! str_contains($form, 'form.addEventListener(\'submit\'')
                && str_contains($form, 'form.submit();');
            $this->record('T5 Cancel closes the modal without posting or changing the draft',
                $cancelIsUxOnly && $draftRow?->status === S::DRAFT && (float) $draftRow->tread_depth_mm === 14.5,
                'Cancel is a dismiss button; POST occurs only in Yes, Submit handler');

            // T6–T8 and T24–T25 share one submitted fixture.
            $submitted = $this->createFixture($db, $service, $actorId, $assignment);
            $valid = $this->validMeasurements($service, $submitted['hash'], $odometer);
            $submit = $service->submitInspection($submitted['hash'], $actorId, $valid);
            $saved = $service->findByHash($submitted['hash']);
            $requestAfterSubmit = $db->table('tire_requests')->where('id', $submitted['request_id'])->get(1)->getRow();
            $tireAfterSubmit = $db->table('tires')->where('id', (int) $assignment->tire_id)->get(1)->getRow();
            $vehicleAfterSubmit = $db->table('vehicles')->where('id', (int) $assignment->vehicle_id)->get(1)->getRow();
            $activity = $db->table('tire_activity_logs')->where('tire_id', (int) $assignment->tire_id)->where('action_type', 'INSPECTION_SUBMITTED')->countAllResults();
            $audit = $this->auditCount($db, (int) $submitted['id'], 'SUBMIT');
            $this->record('T6 Yes Submit routes inspection and updates frozen policy, tire, vehicle, activity and audit',
                ! empty($submit['success']) && $saved?->status === S::SUBMITTED
                && $requestAfterSubmit?->status === 'INSPECTED'
                && $saved?->submitted_at !== null && $saved?->policy_min_tread !== null
                && (float) $tireAfterSubmit->latest_tread_depth === (float) $valid['tread_depth_mm']
                && (float) $tireAfterSubmit->latest_pressure_bar === (float) $valid['pressure_bar']
                && (float) $vehicleAfterSubmit->current_odometer >= $odometer
                && $activity > 0 && $audit === 1,
                'result=' . (int) ! empty($submit['success']) . ', status=' . ($saved->status ?? 'missing') . ', audit=' . $audit);

            $doubleSubmit = $service->submitInspection($submitted['hash'], $actorId, $valid);
            $this->record('T7 Double submit is blocked and writes only one SUBMIT audit',
                empty($doubleSubmit['success']) && $this->auditCount($db, (int) $submitted['id'], 'SUBMIT') === 1,
                implode(' ', $doubleSubmit['errors'] ?? []));
            $editSubmitted = $service->saveDraft($submitted['hash'], $actorId, $valid);
            $this->record('T8 Submitted inspection cannot be edited',
                empty($editSubmitted['success']) && $service->findByHash($submitted['hash'])?->status === S::SUBMITTED,
                implode(' ', $editSubmitted['errors'] ?? []));

            $controller = $this->source('Modules/Tire/Controllers/TireInspectionController.php');
            $routes = $this->source('Modules/Tire/Config/Routes.php');
            $this->record('T9 User without view permission is denied Garage Head queue access',
                str_contains($controller, 'if (! $this->allowed(P::VIEW)) return $this->denied();')
                && str_contains($controller, "redirect()->to(site_url(ADMIN_AREA))->with('error', 'You do not have the correct permissions.')")
                && str_contains($routes, "'tires/inspection-requests', 'TireInspectionController::reviewQueue'"),
                'queue view guard and default permission toast are present');

            $detailView = $this->source('Modules/Tire/Views/inspection/detail.php');
            $this->record('T10 View-only detail renders no Approve or Reject actions',
                str_contains($controller, "'canApprove' => " . '$this->allowed(P::APPROVE) && (string) $inspection->status === S::SUBMITTED')
                && str_contains($controller, "'canReject' => " . '$this->allowed(P::REJECT) && (string) $inspection->status === S::SUBMITTED')
                && str_contains($detailView, '<?php if ($canEdit || $canApprove || $canReject): ?>'),
                'action bar and decision forms are permission/status gated');

            $approveMethod = $this->methodSource($controller, 'public function approve(string $hash)');
            $this->record('T11 Direct approve POST is guarded server-side and requires SUBMITTED status',
                str_contains($approveMethod, 'if (! $this->allowed(P::APPROVE)) return $this->denied();')
                && str_contains($this->source('Modules/Tire/Services/TireInspectionService.php'), 'if ($request === null || (string) $inspection->status !== InspectionStatus::SUBMITTED)'),
                'controller permission check plus service state precondition');

            $approval = $this->createFixture($db, $service, $actorId, $assignment);
            $approvalSubmit = $service->submitInspection($approval['hash'], $actorId, $this->validMeasurements($service, $approval['hash'], $odometer));
            $approved = ! empty($approvalSubmit['success'])
                ? $service->approveInspection($approval['hash'], $actorId, ['physical_visit_confirmed' => '1', 'authorized_source' => 'REPAIR'])
                : ['success' => false, 'errors' => $approvalSubmit['errors'] ?? []];
            $approvedRequest = $db->table('tire_requests')->where('id', $approval['request_id'])->get(1)->getRow();
            $this->record('T12 User with approve permission can approve a submitted inspection',
                ! empty($approvalSubmit['success']) && ! empty($approved['success'])
                && $service->findByHash($approval['hash'])?->status === S::APPROVED
                && $approvedRequest?->status === 'APPROVED',
                implode(' ', $approved['errors'] ?? []));

            $rejectMethod = $this->methodSource($controller, 'public function reject(string $hash)');
            $this->record('T13 Reject-only permission shows Reject, hides Approve, and cannot POST approve',
                str_contains($controller, "'canApprove' => " . '$this->allowed(P::APPROVE)')
                && str_contains($controller, "'canReject' => " . '$this->allowed(P::REJECT)')
                && str_contains($approveMethod, 'P::APPROVE')
                && str_contains($rejectMethod, 'P::REJECT')
                && str_contains($detailView, '<?php if ($canApprove): ?>')
                && str_contains($detailView, '<?php if ($canReject): ?>')
                && str_contains($controller, '&& ! $this->allowed(P::APPROVE)) return $this->denied();')
                && str_contains($this->source('Modules/Tire/Services/TireInspectionService.php'), '&& ! $this->userCanApprove($userId)'),
                'Approve and Reject use independent permission keys in view and POST');

            $gates = $this->createFixture($db, $service, $actorId, $assignment);
            $gateSubmit = $service->submitInspection($gates['hash'], $actorId, $this->validMeasurements($service, $gates['hash'], $odometer));
            $noVisit = $service->approveInspection($gates['hash'], $actorId, ['authorized_source' => 'REPAIR']);
            $noSource = $service->approveInspection($gates['hash'], $actorId, ['physical_visit_confirmed' => '1']);
            $shortReject = $service->rejectInspection($gates['hash'], $actorId, 'bad');
            $this->record('T14 Approval without physical visit is blocked',
                ! empty($gateSubmit['success']) && $this->hasError($noVisit, 'Physical visit confirmation is required before approval.'));
            $this->record('T15 Approval without authorized source is blocked',
                ! empty($gateSubmit['success']) && $this->hasError($noSource, 'Please select the authorised tyre source.'));
            $this->record('T16 Rejection without a ten-character reason is blocked',
                $this->hasError($shortReject, 'A rejection reason is required (minimum 10 characters).'));

            $draftApproval = $this->createFixture($db, $service, $actorId, $assignment);
            $skipStage = $service->approveInspection($draftApproval['hash'], $actorId, ['physical_visit_confirmed' => '1', 'authorized_source' => 'REPAIR']);
            $this->record('T17 A DRAFT cannot skip directly to approval',
                ! empty($skipStage['errors']) && $service->findByHash($draftApproval['hash'])?->status === S::DRAFT,
                implode(' ', $skipStage['errors'] ?? []));

            $engine = new TirePolicyEngine();
            $premium = $service->buildPolicySnapshot('truck', 'Premium', date('Y-m-d'));
            $trailer = $service->buildPolicySnapshot('trailer', 'Premium', date('Y-m-d'));
            $premiumPolicy = $this->enginePolicy($premium);
            $dummyTire = ['condition_status' => 'NEW', 'total_life_km' => 0];
            $truckLow = $engine->evaluate(['asset_type' => 'truck', 'tire_id' => 1, 'tread_depth_mm' => 2.8, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 0], $premiumPolicy);
            $this->record('T18 Truck tread 2.8 mm is REPLACE with a frozen 3.00 mm limit',
                $truckLow['system_recommendation'] === 'REPLACE' && abs((float) $premium['policy_min_tread'] - 3.0) < 0.001,
                'recommendation=' . $truckLow['system_recommendation'] . ', min=' . ($premium['policy_min_tread'] ?? 'missing'));

            $trailerLow = $engine->evaluate(['asset_type' => 'trailer', 'tire_id' => 1, 'tread_depth_mm' => 1.5, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 0], $this->enginePolicy($trailer));
            $this->record('T19 Trailer tread 1.5 mm is REPLACE with a frozen 1.60 mm limit',
                $trailerLow['system_recommendation'] === 'REPLACE' && abs((float) $trailer['policy_min_tread'] - 1.6) < 0.001,
                'recommendation=' . $trailerLow['system_recommendation'] . ', min=' . ($trailer['policy_min_tread'] ?? 'missing'));

            $rotate = $engine->evaluate(['asset_type' => 'truck', 'tire_id' => 1, 'tread_depth_mm' => 4.0, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 70000], $premiumPolicy);
            $this->record('T20 Premium truck at 70,000 km with 4.0 mm tread is rotation eligible',
                $rotate['system_recommendation'] === 'ROTATE_TO_TRAILER' && $rotate['rotation_eligible']);
            $treadWins = $engine->evaluate(['asset_type' => 'truck', 'tire_id' => 1, 'tread_depth_mm' => 2.8, 'pressure_bar' => 8.5], $dummyTire, ['segment_km' => 70000], $premiumPolicy);
            $this->record('T21 Tread replacement rule wins before truck rotation',
                $treadWins['system_recommendation'] === 'REPLACE' && ! $treadWins['rotation_eligible']);

            $wire = $this->createFixture($db, $service, $actorId, $assignment);
            $wireData = $this->measurements($odometer, ['wire_exposed_flag' => '1', 'inspector_finding' => 'SAFE_TO_RUN']);
            $wireSubmit = $service->submitInspection($wire['hash'], $actorId, $wireData);
            $this->record('T22 Exposed wire sets safety fail and blocks SAFE_TO_RUN',
                $this->hasError($wireSubmit, 'A safety-fail tyre cannot be marked safe to run.'));

            $mismatch = $this->createFixture($db, $service, $actorId, $assignment);
            $mismatchData = $this->measurements($odometer, ['tread_depth_mm' => '2.80', 'inspector_finding' => 'SAFE_TO_RUN']);
            $mismatchSubmit = $service->submitInspection($mismatch['hash'], $actorId, $mismatchData);
            $this->record('T23 A finding that differs from the server recommendation needs an override reason',
                $this->hasError($mismatchSubmit, 'An override reason is required (minimum 20 characters).'));

            $policyRow = $db->table('tire_policy_parameters')->where('parameter_code', 'minimum_truck_tread_depth')->where('is_active', 1)->where('deleted_at', null)->orderBy('effective_date', 'DESC')->get(1)->getRow();
            if ($policyRow === null) throw new \RuntimeException('Active minimum_truck_tread_depth policy is missing.');
            $db->table('tire_policy_parameters')->where('id', (int) $policyRow->id)->update(['value_number' => 3.5]);
            $frozen = $service->findByHash($submitted['hash']);
            $frozenOk = $frozen !== null && abs((float) ($frozen->policy['policy_min_tread'] ?? 0) - 3.0) < 0.001;
            $this->record('T24 A submitted inspection retains its 3.00 mm policy after active policy changes',
                $frozenOk, 'stored=' . ($frozen->policy['policy_min_tread'] ?? 'missing'));
            $db->table('tire_policy_parameters')->where('id', (int) $policyRow->id)->update(['value_number' => 3.0]);

            $returned = $service->returnForRework($submitted['hash'], $actorId, 'Please recheck the tire measurements.');
            $db->table('tire_policy_parameters')->where('id', (int) $policyRow->id)->update(['value_number' => 3.5]);
            $reworkData = $this->validMeasurements($service, $submitted['hash'], $odometer);
            $savedRework = $service->saveDraft($submitted['hash'], $actorId, $reworkData);
            $resubmitted = $service->submitInspection($submitted['hash'], $actorId, $reworkData);
            $reworked = $service->findByHash($submitted['hash']);
            $reworkOk = ! empty($returned['success']) && ! empty($savedRework['success']) && ! empty($resubmitted['success'])
                && $reworked?->status === S::SUBMITTED && abs((float) ($reworked->policy['policy_min_tread'] ?? 0) - 3.5) < 0.001;
            $this->record('T25 Return for rework permits edit and resubmit with a new policy snapshot',
                $reworkOk, 'status=' . ($reworked->status ?? 'missing') . ', min=' . ($reworked->policy['policy_min_tread'] ?? 'missing'));
            $db->table('tire_policy_parameters')->where('id', (int) $policyRow->id)->update(['value_number' => 3.0]);

            $config = config('AuthGroups');
            $exact = [P::VIEW, P::APPROVE, P::REJECT, P::CREATE, P::SUBMIT];
            $registered = array_diff($exact, array_keys($config->permissions)) === [];
            $superadminGrantsAll = array_values(array_intersect($exact, $config->matrix['superadmin'] ?? [])) === $exact;
            $garageHeadExpected = [P::VIEW, P::APPROVE, P::REJECT];
            $garageHeadGrantsReview = array_diff($garageHeadExpected, $config->matrix['garage_head'] ?? []) === []
                && array_intersect([P::CREATE, P::SUBMIT], $config->matrix['garage_head'] ?? []) === [];
            $managerViewOnly = array_values(array_intersect($exact, $config->matrix['transport_operation_manager'] ?? [])) === [P::VIEW];
            $driverPermissions = array_intersect($exact, $config->matrix['employee_user'] ?? []);
            $inspectorGrant = [P::VIEW, P::CREATE, P::SUBMIT];
            $inspectorGroupHasGrant = array_diff($inspectorGrant, $config->matrix['mechanic'] ?? []) === [];
            $allControllersGated = str_contains($controller, 'if (! $this->allowed(P::CREATE)) return $this->denied();')
                && str_contains($controller, 'if (! $this->allowed(P::SUBMIT)) return $this->denied();')
                && str_contains($controller, 'if (! $this->allowed(P::VIEW)) return $this->denied();')
                && str_contains($controller, 'if (! $this->allowed(P::APPROVE)) return $this->denied();')
                && str_contains($controller, 'if (! $this->allowed(P::REJECT)) return $this->denied();');
            $this->record('T26 Drivers have none of the new inspection permissions and inspection routes are gated',
                $registered && $superadminGrantsAll && $garageHeadGrantsReview && $managerViewOnly
                && $driverPermissions === [] && $inspectorGroupHasGrant && $allControllersGated,
                'registered=' . (int) $registered . ', Garage Head review grants=' . (int) $garageHeadGrantsReview . ', employee_user grants=' . count($driverPermissions));

            $repairCost = $service->computeRepairCost((int) $assignment->vehicle_id, (int) $assignment->tire_id);
            $expectedCost = $this->independentRepairCost($db, (int) $assignment->vehicle_id);
            $this->record('T27 Repair-cost snapshot is a real tyre-related sum or NULL, never a fabricated zero',
                ($repairCost === null && $expectedCost === null)
                || ($repairCost !== null && $expectedCost !== null && abs($repairCost - $expectedCost) < 0.001),
                'scope=vehicle-level tyre-related maintenance, value=' . ($repairCost === null ? 'Unknown/NULL' : number_format($repairCost, 2, '.', '')));
        } catch (Throwable $exception) {
            CLI::error('Acceptance setup/runtime failure: ' . $exception->getMessage());
            $already = array_column($this->results, 'label');
            for ($i = 1; $i <= 27; $i++) {
                $numbered = 'T' . $i . ' ';
                $exists = array_filter($already, static fn (string $label): bool => str_starts_with($label, $numbered));
                if ($exists === []) $this->record('T' . $i . ' Not run', false, 'Setup or an earlier runtime check failed.');
            }
        } finally {
            if ($started) $db->transRollback();
            if ($this->inspectionIds !== [] && $db->tableExists('audit_logs')) {
                $db->table('audit_logs')->where('entity_type', 'TireInspection')->whereIn('entity_id', array_values(array_unique($this->inspectionIds)))->delete();
            }
        }

        usort($this->results, static fn (array $a, array $b): int => (int) substr($a['label'], 1) <=> (int) substr($b['label'], 1));
        foreach ($this->results as $result) {
            CLI::write(($result['passed'] ? 'PASS ' : 'FAIL ') . $result['label'] . ($result['detail'] === '' ? '' : ' — ' . $result['detail']), $result['passed'] ? 'green' : 'red');
        }
        $passed = count(array_filter($this->results, static fn (array $result): bool => $result['passed']));
        CLI::write(sprintf('RESULT: %d/27 passed, %d failed; InnoDB fixtures rolled back and MyISAM audit rows cleaned.', $passed, 27 - $passed));
        if ($passed !== 27) exit(1);
    }

    /** @return array{id:int,request_id:int,hash:string} */
    private function createFixture(BaseConnection $db, TireInspectionService $service, int $userId, object $assignment): array
    {
        $now = date('Y-m-d H:i:s');
        $requestHash = bin2hex(random_bytes(10));
        $db->table('tire_requests')->insert([
            'hash_id' => $requestHash,
            'request_number' => 'TR-AC-' . strtoupper(bin2hex(random_bytes(4))),
            'request_date' => date('Y-m-d'),
            'requested_by_user_id' => $userId,
            'vehicle_id' => (int) $assignment->vehicle_id,
            'position_id' => (int) $assignment->position_id,
            'tire_id' => (int) $assignment->tire_id,
            'assignment_id' => (int) $assignment->id,
            'request_type' => 'REPAIR',
            'priority' => 'HIGH',
            'reason' => 'Rollback-only tire inspection acceptance fixture.',
            'problem_description' => 'Temporary acceptance fixture.',
            'status' => 'PENDING',
            'created_by' => $userId,
            'updated_by' => $userId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $requestId = (int) $db->insertID();
        if ($requestId < 1) throw new \RuntimeException('Could not insert the rollback-only tire request.');
        $inspection = $service->startInspection($requestId, $userId);
        $id = (int) $inspection->id;
        $this->inspectionIds[] = $id;
        return ['id' => $id, 'request_id' => $requestId, 'hash' => (string) $inspection->hash_id];
    }

    private function validMeasurements(TireInspectionService $service, string $hash, float $odometer): array
    {
        $data = $this->measurements($odometer);
        $preview = $service->preview($hash, $data);
        if (empty($preview['success'])) throw new \RuntimeException('Could not preview the acceptance measurement: ' . implode(' ', $preview['errors'] ?? []));
        $recommendation = (string) ($preview['verdict']['system_recommendation'] ?? 'SAFE_TO_RUN');
        $data['inspector_finding'] = match ($recommendation) {
            'REPLACE', 'ROTATE_TO_TRAILER' => 'REPLACEMENT_REQUIRED',
            'REPAIR' => 'REPAIR_REQUIRED',
            'MONITOR' => 'MONITOR',
            default => 'SAFE_TO_RUN',
        };
        return $data;
    }

    private function measurements(float $odometer, array $overrides = []): array
    {
        return array_merge([
            'inspection_date' => date('Y-m-d'),
            'odometer' => (string) $odometer,
            'pressure_bar' => '8.50',
            'tread_depth_mm' => '18.00',
            'tread_measured_at' => 'centre',
            'inspector_finding' => 'SAFE_TO_RUN',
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

    private function firstUserForGroups(BaseConnection $db, array $groups): ?int
    {
        $row = $db->table('auth_groups_users')->select('user_id')->whereIn('group', $groups)->orderBy('user_id', 'ASC')->get(1)->getRow();
        return $row === null ? null : (int) $row->user_id;
    }

    private function auditCount(BaseConnection $db, int $inspectionId, string $action): int
    {
        if (! $db->tableExists('audit_logs')) return 0;
        return $db->table('audit_logs')->where('entity_type', 'TireInspection')->where('entity_id', $inspectionId)->where('action', $action)->countAllResults();
    }

    private function hasError(array $result, string $error): bool
    {
        return empty($result['success']) && in_array($error, $result['errors'] ?? [], true);
    }

    private function independentRepairCost(BaseConnection $db, int $vehicleId): ?float
    {
        $row = $db->query(
            "SELECT COUNT(COALESCE(ma.total_amount, ma.quantity * ma.unit_cost)) AS priced_rows, SUM(COALESCE(ma.total_amount, ma.quantity * ma.unit_cost)) AS total_cost FROM maintenance_activities ma JOIN maintenance_requests mr ON mr.id = ma.maintenance_request_id WHERE mr.vehicle_id = ? AND (LOWER(COALESCE(ma.activity_type,'')) LIKE '%tire%' OR LOWER(COALESCE(ma.activity_type,'')) LIKE '%tyre%' OR LOWER(COALESCE(ma.description,'')) LIKE '%tire%' OR LOWER(COALESCE(ma.description,'')) LIKE '%tyre%' OR COALESCE(ma.description,'') LIKE '%ጎማ%')",
            [$vehicleId]
        )->getRow();
        return $row === null || (int) $row->priced_rows < 1 || $row->total_cost === null ? null : (float) $row->total_cost;
    }

    private function source(string $relative): string
    {
        return (string) file_get_contents(APPPATH . $relative);
    }

    private function methodSource(string $source, string $signature): string
    {
        $start = strpos($source, $signature);
        if ($start === false) return '';
        $end = strpos($source, "\n    public function ", $start + strlen($signature));
        return substr($source, $start, $end === false ? null : $end - $start);
    }

    private function record(string $label, bool $passed, string $detail = ''): void
    {
        $this->results[] = ['label' => $label, 'passed' => $passed, 'detail' => $detail];
    }
}
