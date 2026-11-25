<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Constants\TireInspectionStatus as InspectionStatus;
use App\Modules\Tire\Constants\TireMasterValues;
use App\Modules\Tire\Constants\TireRequestStatus as RequestStatus;
use CodeIgniter\Database\BaseConnection;
use DateTimeImmutable;
use RuntimeException;
use Throwable;

/** Transaction-backed tire inspection draft, submit, and Garage Head decision workflow. */
final class TireInspectionService
{
    private BaseConnection $db;
    private TirePolicyEngine $engine;

    private const FINDINGS = ['SAFE_TO_RUN', 'MONITOR', 'REPAIR_REQUIRED', 'REPLACEMENT_REQUIRED', 'NO_FAULT_FOUND'];
    private const SOURCES = ['NEW', 'RETREAD', 'INVENTORY', 'ROTATE', 'CANNIBALIZE', 'REPAIR', 'PURCHASE'];
    private const MEASURED_AT = ['inner', 'centre', 'outer', 'lowest'];

    public function __construct(?BaseConnection $db = null, ?TirePolicyEngine $engine = null)
    {
        $this->db = $db ?? db_connect();
        $this->engine = $engine ?? new TirePolicyEngine();
    }

    /** Create or return the single open inspection for a request. */
    public function startInspection(int $requestId, int $userId): object
    {
        if ($requestId < 1 || $userId < 1) throw new RuntimeException('A valid request and inspector are required.');
        $this->db->transBegin();
        try {
            $request = $this->db->query('SELECT * FROM tire_requests WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [$requestId])->getRow();
            if ($request === null) throw new RuntimeException('Tire request was not found.');

            $open = $this->db->query(
                'SELECT ti.*, u.first_name, u.last_name, u.username FROM tire_inspections ti LEFT JOIN users u ON u.id = ti.inspector_user_id WHERE ti.request_id = ? AND ti.deleted_at IS NULL AND ti.status IN (?, ?, ?, ?) ORDER BY ti.id DESC LIMIT 1 FOR UPDATE',
                [$requestId, InspectionStatus::DRAFT, InspectionStatus::SUBMITTED, InspectionStatus::VERIFIED, InspectionStatus::RETURNED]
            )->getRow();
            if ($open !== null) {
                if (in_array((string) $open->status, [InspectionStatus::DRAFT, InspectionStatus::RETURNED], true) && (int) $open->inspector_user_id === $userId) {
                    $this->db->transCommit();
                    return $this->findById((int) $open->id) ?? $open;
                }
                $holder = trim((string) ($open->first_name ?? '') . ' ' . (string) ($open->last_name ?? ''));
                if ($holder === '') $holder = (string) ($open->username ?? 'another inspector');
                throw new RuntimeException('An inspection is already in progress for this request by ' . $holder . '.');
            }

            if (! in_array(strtoupper((string) $request->status), [RequestStatus::PENDING, RequestStatus::SUBMITTED, 'REQUESTED'], true)) {
                throw new RuntimeException('Only pending tire requests can be inspected.');
            }
            if (empty($request->position_id)) throw new RuntimeException('The tire request has no tire position.');

            $position = $this->db->table('tire_positions')->where('id', (int) $request->position_id)->where('deleted_at', null)->get(1)->getRow();
            if ($position === null) throw new RuntimeException('The requested tire position is not available.');
            $assetType = strtolower((string) $position->asset_type);
            $tire = ! empty($request->tire_id) ? $this->tireById((int) $request->tire_id) : null;
            if (! empty($request->tire_id) && $tire === null) throw new RuntimeException('The requested tire was not found.');
            if ($tire !== null && (in_array(strtoupper((string) $tire->condition_status), ['SCRAP', 'SCRAPPED'], true)
                || in_array(strtoupper((string) $tire->lifecycle_status), ['SCRAP', 'SCRAPPED', 'DEACTIVATED'], true)
                || (int) $tire->is_active !== 1)) {
                throw new RuntimeException('This tyre is scrapped and cannot be inspected.');
            }
            $assignment = $tire === null ? null : $this->activeAssignment((int) $tire->id, (int) ($request->assignment_id ?? 0));
            $employee = $this->db->table('employees')->select('id')->where('user_id', $userId)->where('employment_status', 'active')->get(1)->getRow();
            $number = $this->nextInspectionNumber();
            $now = date('Y-m-d H:i:s');
            $data = [
                'hash_id' => bin2hex(random_bytes(16)),
                'inspection_number' => $number,
                'request_id' => $requestId,
                'tire_id' => $tire === null ? null : (int) $tire->id,
                'assignment_id' => $assignment === null ? null : (int) $assignment->id,
                'vehicle_id' => (int) $request->vehicle_id,
                'trailer_id' => $request->trailer_id === null ? null : (int) $request->trailer_id,
                'position_id' => (int) $position->id,
                'asset_type' => $assetType,
                'inspector_employee_id' => $employee === null ? null : (int) $employee->id,
                'inspector_user_id' => $userId,
                'inspection_date' => date('Y-m-d'),
                'status' => InspectionStatus::DRAFT,
                'created_by' => $userId,
                'updated_by' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $this->db->table('tire_inspections')->insert($data);
            $inspectionId = (int) $this->db->insertID();
            $this->writeActivity($tire === null ? null : (int) $tire->id, (int) ($assignment->id ?? 0), 'INSPECTION_STARTED', null, null, $number, 'Draft inspection started.', $userId);
            $this->db->transCommit();
            $this->writeAudit($inspectionId, 'created', [], $data, $userId);

            return $this->findById($inspectionId) ?? (object) ['id' => $inspectionId] + $data;
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    /** Save draft inputs and a recalculated preview; operational tire/request state stays untouched. */
    public function saveDraft(string $hashId, int $userId, array $data): array
    {
        $inspection = $this->findByHash($hashId);
        if ($inspection === null) return $this->failure('Inspection was not found.');
        if (! in_array((string) $inspection->status, [InspectionStatus::DRAFT, InspectionStatus::RETURNED], true)) return $this->failure('Only draft or returned inspections can be edited.');
        if ((int) $inspection->inspector_user_id !== $userId) return $this->failure('Only the assigned inspector can edit this inspection.');

        $values = $this->inputValues($inspection, $data);
        $errors = array_merge($this->validateMeasurementInput($data), $this->validateDraftMeasurements($values));
        if ($errors !== []) return $this->failure(...$errors);

        $context = $this->inspectionContext((int) $inspection->id);
        $policy = $this->buildPolicySnapshot((string) $inspection->asset_type, (string) ($context['history']['snapshot_brand_category'] ?? 'Custom'), (string) $values['inspection_date']);
        $history = $this->buildTireHistorySnapshot(
            $inspection->tire_id === null ? null : (int) $inspection->tire_id,
            $inspection->assignment_id === null ? null : (int) $inspection->assignment_id,
            $values['odometer'] === null ? null : (float) $values['odometer'],
            (int) $inspection->vehicle_id,
            (string) $values['inspection_date']
        );
        $historyScope = (string) ($history['repair_cost_scope'] ?? 'Tyre-related maintenance cost (vehicle level)');
        unset($history['repair_cost_scope']);
        $previewInput = array_merge($values, $history, ['asset_type' => (string) $inspection->asset_type, 'tire_id' => $inspection->tire_id]);
        $verdict = $this->engine->evaluate($previewInput, $context['tire'], $context['assignment'], $this->enginePolicy($policy));
        $photos = $this->normalizePhotoInputs($data['_uploaded_photos'] ?? []);

        $this->db->transBegin();
        try {
            $locked = $this->lockInspection((int) $inspection->id);
            if (! in_array((string) $locked->status, [InspectionStatus::DRAFT, InspectionStatus::RETURNED], true) || (int) $locked->inspector_user_id !== $userId) {
                throw new RuntimeException('Only draft or returned inspections can be edited.');
            }
            $draftSnapshot = (string) $locked->status === InspectionStatus::DRAFT
                ? array_merge($history, $this->policyFields($policy))
                : [];
            $update = array_merge($values, $draftSnapshot, $verdict, [
                'updated_by' => $userId,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            unset($update['driver_negligence_candidate']);
            $this->db->table('tire_inspections')->where('id', (int) $locked->id)->update($update);
            $this->insertPhotos((int) $locked->id, $photos, $userId);
            $this->writeActivity($locked->tire_id === null ? null : (int) $locked->tire_id, (int) ($locked->assignment_id ?? 0), 'MEASUREMENT_RECORDED', null, null, 'Draft preview', 'Draft measurement values saved.', $userId);
            $this->db->transCommit();
            $this->writeAudit((int) $locked->id, 'draft_saved', [], $update, $userId);
            return $this->success($this->findById((int) $locked->id), ['preview' => $verdict, 'history_scope' => $historyScope]);
        } catch (Throwable $exception) {
            $this->db->transRollback();
            $this->removeUploadedFiles($photos);
            return $this->failure($exception->getMessage());
        }
    }

    /** Submit measured finding with a new frozen policy and history snapshot. */
    public function submitInspection(string $hashId, int $userId, array $data): array
    {
        $initial = $this->findByHash($hashId);
        if ($initial === null) return $this->failure('Inspection was not found.');
        $photos = $this->normalizePhotoInputs($data['_uploaded_photos'] ?? []);
        $this->db->transBegin();
        try {
            $request = $this->db->query('SELECT * FROM tire_requests WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [(int) $initial->request_id])->getRow();
            if ($request === null) throw new RuntimeException('Tire request was not found.');
            $inspection = $this->lockInspection((int) $initial->id);
            if (! in_array((string) $inspection->status, [InspectionStatus::DRAFT, InspectionStatus::RETURNED], true)) {
                throw new RuntimeException('Only draft or returned inspections can be submitted.');
            }
            if ((int) $inspection->inspector_user_id !== $userId) throw new RuntimeException('Only the assigned inspector can submit this inspection.');

            $others = $this->db->table('tire_inspections')->where('request_id', (int) $request->id)->where('id !=', (int) $inspection->id)->whereIn('status', InspectionStatus::OPEN)->where('deleted_at', null)->countAllResults();
            if ($others > 0) throw new RuntimeException('An inspection is already in progress for this request by another inspector.');
            if (! in_array(strtoupper((string) $request->status), [RequestStatus::PENDING, RequestStatus::SUBMITTED, 'REQUESTED'], true)) {
                throw new RuntimeException('The tire request is no longer pending inspection.');
            }
            $values = $this->inputValues($inspection, $data);
            $measurementErrors = $this->validateMeasurementInput($data);
            if ($measurementErrors !== []) throw new RuntimeException(implode(' ', $measurementErrors));
            $context = $this->inspectionContext((int) $inspection->id);
            $this->validateSubmission($values, $inspection, $request, $context);

            $policy = $this->buildPolicySnapshot((string) $inspection->asset_type, (string) ($context['history']['snapshot_brand_category'] ?? 'Custom'), (string) $values['inspection_date']);
            $history = $this->buildTireHistorySnapshot(
                $inspection->tire_id === null ? null : (int) $inspection->tire_id,
                $inspection->assignment_id === null ? null : (int) $inspection->assignment_id,
                $values['odometer'] === null ? null : (float) $values['odometer'],
                (int) $inspection->vehicle_id,
                (string) $values['inspection_date']
            );
            $historyScope = (string) ($history['repair_cost_scope'] ?? 'Tyre-related maintenance cost (vehicle level)');
            unset($history['repair_cost_scope']);
            $computed = array_merge($values, $history, ['asset_type' => $inspection->asset_type, 'tire_id' => $inspection->tire_id]);
            $verdict = $this->engine->evaluate($computed, $context['tire'], $context['assignment'], $this->enginePolicy($policy));
            $this->validateFindingAndOverrides($values, $verdict, $userId);
            $this->validateNegligence($values, $verdict, $data);
            if (! $verdict['driver_negligence_candidate']) $values['driver_negligence_flag'] = 0;

            $axle = $this->checkSameAxle((int) $inspection->vehicle_id, (int) $inspection->position_id, $inspection->tire_id === null ? null : (int) $inspection->tire_id);
            $storage = $context['tire'] === null ? null : $this->checkLongStorage($context['tire'], (string) $inspection->asset_type, (string) $values['inspection_date'], (int) ($policy['policy_long_storage_days'] ?? 0));
            $verdict['rotation_eligible'] = (bool) $verdict['rotation_eligible'];
            $verdict['axle_mismatch'] = (bool) $axle['axle_mismatch'];
            $verdict['axle_mismatch_note'] = $axle['note'];
            $verdict['long_storage_restriction'] = $storage;
            $verdict['severity'] = $this->higherSeverity((string) $verdict['severity'], (string) $axle['severity']);
            $now = date('Y-m-d H:i:s');
            $update = array_merge($values, $history, $this->policyFields($policy), $verdict, [
                'status' => InspectionStatus::SUBMITTED,
                'inspected_at' => $now,
                'submitted_at' => $now,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
            unset($update['driver_negligence_candidate']);
            $this->db->table('tire_inspections')->where('id', (int) $inspection->id)->update($update);
            $this->insertPhotos((int) $inspection->id, $photos, $userId);
            $this->db->table('tire_requests')->where('id', (int) $request->id)->update([
                'status' => RequestStatus::INSPECTED,
                'inspected_by' => $userId,
                'inspected_at' => $now,
                'inspection_result' => $values['inspector_finding'],
                'inspection_notes' => $values['technical_notes'],
                'inspected_pressure' => $values['pressure_bar'],
                'inspected_tread' => $values['tread_depth_mm'],
                'snapshot_installed_date' => $history['snapshot_installed_date'],
                'snapshot_installed_km' => $history['snapshot_installed_km'],
                'snapshot_segment_km' => $history['snapshot_segment_km'],
                'snapshot_total_km' => $history['snapshot_total_km'],
                'snapshot_days_in_service' => $history['snapshot_days_in_service'],
                'snapshot_repair_cost' => $history['snapshot_repair_cost'],
                'snapshot_brand' => $history['snapshot_brand'],
                'snapshot_specification' => $history['snapshot_specification'],
                'snapshot_brand_category' => $history['snapshot_brand_category'],
                'snapshot_truck_limit' => $policy['policy_truck_limit_km'],
                'snapshot_total_life_limit' => $policy['policy_total_life_km'],
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
            if ($values['tire_id'] !== null) {
                $this->db->table('tires')->where('id', (int) $values['tire_id'])->update([
                    'latest_tread_depth' => $values['tread_depth_mm'],
                    'latest_pressure_bar' => $values['pressure_bar'],
                    'latest_measurement_date' => $values['inspection_date'],
                    'updated_by' => $userId,
                    'updated_at' => $now,
                ]);
            }
            if ($values['odometer'] !== null) {
                $this->db->query('UPDATE vehicles SET current_odometer = CASE WHEN current_odometer IS NULL OR current_odometer < ? THEN ? ELSE current_odometer END WHERE id = ?', [(float) $values['odometer'], (float) $values['odometer'], (int) $inspection->vehicle_id]);
            }

            $this->writeActivity($inspection->tire_id === null ? null : (int) $inspection->tire_id, (int) ($inspection->assignment_id ?? 0), 'INSPECTION_SUBMITTED', null, (string) $inspection->status, InspectionStatus::SUBMITTED, $verdict['recommendation_reason'], $userId);
            if ((string) $inspection->status === InspectionStatus::RETURNED) {
                $oldPolicy = [
                    'pressure_standard' => $inspection->policy_pressure_standard,
                    'pressure_low' => $inspection->policy_pressure_low,
                    'low_warning_percent' => $inspection->policy_low_warning_percent,
                    'minimum_tread' => $inspection->policy_min_tread,
                    'trailer_minimum_tread' => $inspection->policy_min_trailer_tread,
                    'truck_limit_km' => $inspection->policy_truck_limit_km,
                    'total_life_km' => $inspection->policy_total_life_km,
                    'long_storage_days' => $inspection->policy_long_storage_days,
                    'effective_date' => $inspection->policy_effective_date,
                    'parameter_ids' => $inspection->policy_parameter_ids,
                ];
                $newPolicy = [
                    'pressure_standard' => $policy['policy_pressure_standard'],
                    'pressure_low' => $policy['policy_pressure_low'],
                    'low_warning_percent' => $policy['policy_low_warning_percent'],
                    'minimum_tread' => $policy['policy_min_tread'],
                    'trailer_minimum_tread' => $policy['policy_min_trailer_tread'],
                    'truck_limit_km' => $policy['policy_truck_limit_km'],
                    'total_life_km' => $policy['policy_total_life_km'],
                    'long_storage_days' => $policy['policy_long_storage_days'],
                    'effective_date' => $policy['policy_effective_date'],
                    'parameter_ids' => $policy['policy_parameter_ids'],
                ];
                $this->writeActivity($inspection->tire_id === null ? null : (int) $inspection->tire_id, (int) ($inspection->assignment_id ?? 0), 'MEASUREMENT_RECORDED', 'policy_snapshot', json_encode($oldPolicy, JSON_UNESCAPED_UNICODE), json_encode($newPolicy, JSON_UNESCAPED_UNICODE), 'Policy snapshot refreshed when returned inspection was resubmitted.', $userId);
            }
            if ($verdict['safety_fail']) $this->writeActivity((int) $inspection->tire_id, (int) ($inspection->assignment_id ?? 0), 'SAFETY_FAIL_FLAGGED', 'safety_fail', '0', '1', $verdict['recommendation_reason'], $userId);
            if ($values['inspector_finding'] !== null && $this->findingDiffers($values['inspector_finding'], (string) $verdict['system_recommendation'])) {
                $this->writeActivity($inspection->tire_id === null ? null : (int) $inspection->tire_id, (int) ($inspection->assignment_id ?? 0), 'VERDICT_OVERRIDDEN', 'inspector_finding', (string) $verdict['system_recommendation'], (string) $values['inspector_finding'], (string) $values['override_reason'], $userId);
            }
            if ($verdict['axle_mismatch']) $this->writeActivity((int) ($inspection->tire_id ?? 0), (int) ($inspection->assignment_id ?? 0), 'AXLE_MISMATCH_DETECTED', 'axle_mismatch', '0', '1', $axle['note'], $userId);
            if ($storage !== null) $this->writeActivity($inspection->tire_id === null ? null : (int) $inspection->tire_id, (int) ($inspection->assignment_id ?? 0), 'LONG_STORAGE_RESTRICTED', null, null, $storage, 'Long-storage overlay applied.', $userId);
            if (! empty($values['driver_negligence_flag'])) {
                $driverId = $this->resolveResponsibleDriver($inspection->assignment_id === null ? null : (int) $inspection->assignment_id, (int) $inspection->vehicle_id);
                $this->writeActivity($inspection->tire_id === null ? null : (int) $inspection->tire_id, (int) ($inspection->assignment_id ?? 0), 'DRIVER_NEGLIGENCE_FLAGGED', 'employee_id', null, $driverId === null ? null : (string) $driverId, (string) $values['negligence_note'], $userId);
            }

            $this->db->transCommit();
            $this->writeAudit((int) $inspection->id, 'SUBMIT', [], $update, $userId);
            return $this->success($this->findById((int) $inspection->id), ['verdict' => $verdict, 'history_scope' => $historyScope]);
        } catch (Throwable $exception) {
            $this->db->transRollback();
            if (isset($photos)) $this->removeUploadedFiles($photos);
            return $this->failure($exception->getMessage());
        }
    }

    public function verifyInspection(string $hashId, int $userId, string $note = ''): array
    {
        return $this->advanceStatus($hashId, $userId, InspectionStatus::SUBMITTED, InspectionStatus::VERIFIED, 'INSPECTION_VERIFIED', function (object $inspection, object $request, string $now) use ($userId, $note): void {
            if ((int) $inspection->inspector_user_id === $userId) throw new RuntimeException('You cannot verify your own inspection.');
            $this->db->table('tire_inspections')->where('id', (int) $inspection->id)->update(['status' => InspectionStatus::VERIFIED, 'verified_by' => $userId, 'verified_at' => $now, 'verification_note' => trim($note) ?: null, 'updated_by' => $userId, 'updated_at' => $now]);
            $noActionClose = (string) $inspection->inspector_finding === 'NO_FAULT_FOUND' && (string) $inspection->system_recommendation === 'SAFE_TO_RUN';
            $requestUpdate = [
                'status' => $noActionClose ? RequestStatus::COMPLETED : RequestStatus::VERIFIED,
                'verified_by' => $userId,
                'verified_at' => $now,
                'updated_by' => $userId,
                'updated_at' => $now,
            ];
            if ($noActionClose) {
                $requestUpdate['completed_at'] = $now;
                $requestUpdate['decision_reason'] = 'Closed after supervisor verification: no fault found; no tire change or work order required.';
                $this->db->table('tire_inspections')->where('id', (int) $inspection->id)->update([
                    'decision_reason' => $requestUpdate['decision_reason'],
                    'updated_by' => $userId,
                    'updated_at' => $now,
                ]);
            }
            $this->db->table('tire_requests')->where('id', (int) $request->id)->update($requestUpdate);
        });
    }

    public function returnForRework(string $hashId, int $userId, string $note): array
    {
        if (trim($note) === '') return $this->failure('A rework note is required.');
        return $this->advanceStatus($hashId, $userId, InspectionStatus::SUBMITTED, InspectionStatus::RETURNED, 'INSPECTION_RETURNED', function (object $inspection, object $request, string $now) use ($userId, $note): void {
            $this->db->table('tire_inspections')->where('id', (int) $inspection->id)->update(['status' => InspectionStatus::RETURNED, 'rework_note' => trim($note), 'updated_by' => $userId, 'updated_at' => $now]);
            // Clear the request's display cache so the decision panel stays hidden while it is pending again.
            $this->db->table('tire_requests')->where('id', (int) $request->id)->update([
                'status' => RequestStatus::PENDING,
                'inspected_by' => null,
                'inspected_at' => null,
                'inspection_result' => null,
                'inspection_notes' => null,
                'inspected_pressure' => null,
                'inspected_tread' => null,
                'verified_by' => null,
                'verified_at' => null,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
        }, trim($note));
    }

    public function rejectInspection(string $hashId, int $userId, string $reason): array
    {
        $reason = trim($reason);
        if (mb_strlen($reason) < 10) return $this->failure('A rejection reason is required (minimum 10 characters).');
        $initial = $this->findByHash($hashId);
        if ($initial === null) return $this->failure('Inspection was not found.');
        $this->db->transBegin();
        try {
            $request = $this->db->query('SELECT * FROM tire_requests WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [(int) $initial->request_id])->getRow();
            $inspection = $this->lockInspection((int) $initial->id);
            if ($request === null || (string) $inspection->status !== InspectionStatus::SUBMITTED) throw new RuntimeException('Only submitted inspections can be approved or rejected.');
            $now = date('Y-m-d H:i:s');
            $this->db->table('tire_inspections')->where('id', (int) $inspection->id)->update([
                'status' => InspectionStatus::REJECTED,
                'rejected_by' => $userId,
                'rejected_at' => $now,
                'decision_reason' => $reason,
                'decision_note' => $reason,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
            $this->db->table('tire_requests')->where('id', (int) $request->id)->update(['status' => RequestStatus::REJECTED, 'decision_reason' => $reason, 'updated_by' => $userId, 'updated_at' => $now]);
            $this->writeActivity($inspection->tire_id === null ? null : (int) $inspection->tire_id, (int) ($inspection->assignment_id ?? 0), 'INSPECTION_REJECTED', 'decision_reason', null, $reason, $reason, $userId);
            $this->db->transCommit();
            $this->writeAudit((int) $inspection->id, 'REJECT', [], ['reason' => $reason], $userId);
            return $this->success($this->findById((int) $inspection->id));
        } catch (Throwable $exception) {
            $this->db->transRollback();
            return $this->failure($exception->getMessage());
        }
    }

    /** Approve a submitted inspection after physical review and a selected source. */
    public function approveInspection(string $hashId, int $userId, array $data): array
    {
        $initial = $this->findByHash($hashId);
        if ($initial === null) return $this->failure('Inspection was not found.');
        $this->db->transBegin();
        try {
            $request = $this->db->query('SELECT * FROM tire_requests WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [(int) $initial->request_id])->getRow();
            $inspection = $this->lockInspection((int) $initial->id);
            if ($request === null || (string) $inspection->status !== InspectionStatus::SUBMITTED) throw new RuntimeException('Only submitted inspections can be approved or rejected.');
            if (! $this->truthy($data['physical_visit_confirmed'] ?? false)) throw new RuntimeException('Physical visit confirmation is required before approval.');
            $source = strtoupper(trim((string) ($data['authorized_source'] ?? '')));
            if (! in_array($source, self::SOURCES, true)) throw new RuntimeException('Please select the authorised tyre source.');
            if ($source === 'RETREAD' && (string) $inspection->asset_type !== 'trailer') throw new RuntimeException('Retread tires may only be fitted on a trailer.');
            if ($source === 'ROTATE' && (int) $inspection->rotation_eligible !== 1) throw new RuntimeException('This inspection is not eligible for tire rotation.');
            if ($source === 'ROTATE') $this->validateRotationTarget($data, (int) $inspection->vehicle_id);
            $selectedTireId = isset($data['selected_tire_id']) && ctype_digit((string) $data['selected_tire_id']) ? (int) $data['selected_tire_id'] : null;
            if ($source === 'NEW' && $selectedTireId !== null) {
                $selectedTire = $this->availableTire($selectedTireId, 'NEW');
                if ($selectedTire === null) throw new RuntimeException('The selected new tire is not available.');
                if ($this->checkLongStorage($selectedTire, (string) $inspection->asset_type, (string) $inspection->inspection_date, (int) ($inspection->policy_long_storage_days ?? TireMasterValues::DEFAULT_LONG_STORAGE_DAYS)) === 'BLOCK_TRUCK') {
                    throw new RuntimeException('This long-stored new tire cannot be fitted on a truck.');
                }
            }
            $decisionNote = trim((string) ($data['decision_note'] ?? $data['decision_reason'] ?? '')) ?: null;
            $requiresTransportHead = $source === 'CANNIBALIZE' ? 1 : 0;
            $now = date('Y-m-d H:i:s');
            $update = [
                'status' => InspectionStatus::APPROVED,
                'approved_by' => $userId,
                'approved_at' => $now,
                'reviewed_by' => $userId,
                'reviewed_at' => $now,
                'physical_visit_confirmed' => 1,
                'physical_visit_at' => $now,
                'authorized_source' => $source,
                'selected_tire_id' => $selectedTireId,
                'decision_reason' => $decisionNote,
                'decision_note' => $decisionNote,
                'requires_transport_head' => $requiresTransportHead,
                'updated_by' => $userId,
                'updated_at' => $now,
            ];
            $this->db->table('tire_inspections')->where('id', (int) $inspection->id)->update($update);
            $this->db->table('tire_requests')->where('id', (int) $request->id)->update([
                'status' => RequestStatus::APPROVED,
                'approved_by' => $userId,
                'approved_at' => $now,
                'selected_source' => $source,
                'decision_reason' => $decisionNote,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
            $this->writeActivity($inspection->tire_id === null ? null : (int) $inspection->tire_id, (int) ($inspection->assignment_id ?? 0), 'INSPECTION_APPROVED', 'authorized_source', null, $source, $decisionNote, $userId);
            $this->db->transCommit();
            $this->writeAudit((int) $inspection->id, 'APPROVE', [], $update, $userId);
            return $this->success($this->findById((int) $inspection->id));
        } catch (Throwable $exception) {
            $this->db->transRollback();
            return $this->failure($exception->getMessage());
        }
    }

    /** Read active policy values, using category values first and a logged Premium baseline for custom categories. */
    public function buildPolicySnapshot(string $assetType, string $brandCategory, string $date): array
    {
        $codes = ['standard_tire_pressure', 'low_pressure_warning_percent', 'low_pressure_value', 'minimum_truck_tread_depth', 'minimum_trailer_tread_depth', 'premium_brand_truck_limit', 'premium_brand_total_life', 'china_brand_truck_limit', 'china_brand_total_life', 'long_storage_days', 'default_truck_limit_km', 'default_total_life_km'];
        $rows = $this->db->table('tire_policy_parameters')->whereIn('parameter_code', $codes)->where('is_active', 1)->where('deleted_at', null)->where('effective_date <=', $date)->orderBy('effective_date', 'DESC')->get()->getResult();
        $parameters = [];
        foreach ($rows as $row) {
            if (! isset($parameters[$row->parameter_code])) $parameters[$row->parameter_code] = $row;
        }
        $value = static fn (array $map, string $code): ?float => isset($map[$code]) && $map[$code]->value_number !== null ? (float) $map[$code]->value_number : null;

        $basis = strtolower(trim($brandCategory));
        $category = $this->db->table('tire_brand_categories')->groupStart()->where('category_name', $brandCategory)->orWhere('policy_basis', $basis)->groupEnd()->where('is_active', 1)->where('deleted_at', null)->get(1)->getRow();
        if ($category !== null) $basis = strtolower((string) $category->policy_basis);
        if (str_contains(strtolower($brandCategory), 'premium')) $basis = 'premium';
        if (str_contains(strtolower($brandCategory), 'china')) $basis = 'china';

        $truckCode = match ($basis) {
            'premium' => 'premium_brand_truck_limit',
            'china' => 'china_brand_truck_limit',
            default => 'default_truck_limit_km',
        };
        $lifeCode = match ($basis) {
            'premium' => 'premium_brand_total_life',
            'china' => 'china_brand_total_life',
            default => 'default_total_life_km',
        };
        $usedCodes = ['standard_tire_pressure', 'low_pressure_warning_percent', 'low_pressure_value', $assetType === 'trailer' ? 'minimum_trailer_tread_depth' : 'minimum_truck_tread_depth', 'minimum_trailer_tread_depth', 'long_storage_days'];
        $truck = $value($parameters, $truckCode);
        $truckCodeUsed = $truck === null ? null : $truckCode;
        $life = $value($parameters, $lifeCode);
        $lifeCodeUsed = $life === null ? null : $lifeCode;
        if ($basis === 'custom') log_message('warning', 'Custom tire brand category fell back to configured policy defaults.');
        if ($truck === null || $basis === 'custom') {
            foreach (['default_truck_limit_km', 'premium_brand_truck_limit'] as $fallbackCode) {
                if ($value($parameters, $fallbackCode) !== null) { $truck = $value($parameters, $fallbackCode); $truckCodeUsed = $fallbackCode; break; }
            }
        }
        if ($life === null || $basis === 'custom') {
            foreach (['default_total_life_km', 'premium_brand_total_life'] as $fallbackCode) {
                if ($value($parameters, $fallbackCode) !== null) { $life = $value($parameters, $fallbackCode); $lifeCodeUsed = $fallbackCode; break; }
            }
        }
        if ($truckCodeUsed !== null) $usedCodes[] = $truckCodeUsed;
        if ($lifeCodeUsed !== null) $usedCodes[] = $lifeCodeUsed;
        $usedCodes = array_values(array_unique($usedCodes));
        $usedParameters = array_values(array_filter(array_map(static fn (string $code): ?object => $parameters[$code] ?? null, $usedCodes)));
        $effectiveDates = array_map(static fn (object $row): string => (string) $row->effective_date, $usedParameters);
        $effectiveDate = $effectiveDates === [] ? null : max($effectiveDates);

        return [
            'policy_pressure_standard' => $value($parameters, 'standard_tire_pressure'),
            'policy_pressure_low' => $value($parameters, 'low_pressure_value'),
            'policy_low_warning_percent' => $value($parameters, 'low_pressure_warning_percent'),
            'policy_min_tread' => $assetType === 'trailer' ? $value($parameters, 'minimum_trailer_tread_depth') : $value($parameters, 'minimum_truck_tread_depth'),
            'policy_min_trailer_tread' => $value($parameters, 'minimum_trailer_tread_depth'),
            'policy_truck_limit_km' => $truck,
            'policy_total_life_km' => $life,
            'policy_long_storage_days' => $value($parameters, 'long_storage_days') === null ? TireMasterValues::DEFAULT_LONG_STORAGE_DAYS : (int) $value($parameters, 'long_storage_days'),
            'policy_effective_date' => $effectiveDate,
            'policy_parameter_ids' => json_encode(array_map(static fn (object $row): int => (int) $row->id, $usedParameters), JSON_THROW_ON_ERROR),
            'minimum_trailer_tread_mm' => $value($parameters, 'minimum_trailer_tread_depth'),
        ];
    }

    /** Current tire and assignment history for the inspection snapshot. */
    public function buildTireHistorySnapshot(?int $tireId, ?int $assignmentId, ?float $odometer, int $vehicleId = 0, ?string $inspectionDate = null): array
    {
        $empty = [
            'snapshot_serial_no' => null, 'snapshot_brand' => null, 'snapshot_brand_category' => null,
            'snapshot_specification' => null, 'snapshot_installed_date' => null, 'snapshot_installed_km' => null,
            'snapshot_segment_km' => null, 'snapshot_total_km' => null, 'snapshot_days_in_service' => null,
            'snapshot_repair_cost' => null, 'repair_cost_scope' => 'Tyre-related maintenance cost (vehicle level)',
        ];
        if ($tireId === null) return $empty;
        $tire = $this->tireById($tireId);
        if ($tire === null) return $empty;
        $assignment = $this->activeAssignment($tireId, $assignmentId ?? 0);
        $brand = $this->db->table('tire_brands b')->select('b.brand_name, c.category_name, c.policy_basis, b.truck_limit_km, b.total_life_km')
            ->join('tire_brand_categories c', 'c.id = b.category_id', 'left')->where('b.id', (int) $tire->tire_brand_id)->get(1)->getRow();
        $spec = $this->db->table('tire_specifications')->where('id', (int) $tire->tire_type_id)->get(1)->getRow();
        $vehicleId = $vehicleId > 0 ? $vehicleId : (int) ($assignment->vehicle_id ?? 0);
        $installedKm = $assignment === null || $assignment->installed_odometer === null ? null : (float) $assignment->installed_odometer;
        $segment = $odometer === null || $installedKm === null ? null : max(0.0, $odometer - $installedKm);
        $closed = $this->db->table('tire_assignments')->selectSum('segment_km', 'closed_km')->where('tire_id', $tireId)->where('status !=', 'ACTIVE')->where('removed_date IS NOT NULL', null, false)->where('deleted_at', null)->get()->getRow();
        $closedKm = (float) ($closed->closed_km ?? 0.0);
        $installedDate = $assignment === null ? null : (string) $assignment->installed_date;
        $date = $inspectionDate ?: date('Y-m-d');
        $days = $installedDate !== null && $installedDate !== '' ? max(0, (int) (new DateTimeImmutable($installedDate))->diff(new DateTimeImmutable($date))->format('%r%a')) : null;
        $specification = $spec === null ? null : trim((string) $spec->tire_size . ' · ' . $spec->ply_rating . ' PR · ' . $spec->pattern, ' ·');

        return [
            'snapshot_serial_no' => (string) $tire->serial_no,
            'snapshot_brand' => $brand === null ? null : (string) $brand->brand_name,
            'snapshot_brand_category' => $brand === null ? 'Custom' : ((string) $brand->category_name ?: 'Custom'),
            'snapshot_specification' => $specification,
            'snapshot_installed_date' => $installedDate ?: null,
            'snapshot_installed_km' => $installedKm,
            'snapshot_segment_km' => $segment,
            'snapshot_total_km' => $segment === null ? (float) $closedKm : (float) ($closedKm + $segment),
            'snapshot_days_in_service' => $days,
            'snapshot_repair_cost' => $this->computeRepairCost($vehicleId, $tireId),
            'repair_cost_scope' => 'Tyre-related maintenance cost (vehicle level)',
        ];
    }

    /** Real sum of recorded vehicle-level tire/tyre maintenance costs; unavailable amounts remain NULL. */
    public function computeRepairCost(int $vehicleId, int $tireId): ?float
    {
        if ($vehicleId < 1 || ! $this->db->tableExists('maintenance_activities') || ! $this->db->tableExists('maintenance_requests')) return null;
        $optionalDeletedFilter = $this->db->fieldExists('deleted_at', 'maintenance_activities') ? ' AND ma.deleted_at IS NULL' : '';
        $optionalRequestDeletedFilter = $this->db->fieldExists('deleted_at', 'maintenance_requests') ? ' AND mr.deleted_at IS NULL' : '';
        $row = $this->db->query(
            "SELECT COUNT(COALESCE(ma.total_amount, ma.quantity * ma.unit_cost)) AS priced_rows, SUM(COALESCE(ma.total_amount, ma.quantity * ma.unit_cost)) AS total_cost FROM maintenance_activities ma JOIN maintenance_requests mr ON mr.id = ma.maintenance_request_id WHERE mr.vehicle_id = ?{$optionalDeletedFilter}{$optionalRequestDeletedFilter} AND (LOWER(COALESCE(ma.activity_type,'')) LIKE '%tire%' OR LOWER(COALESCE(ma.activity_type,'')) LIKE '%tyre%' OR LOWER(COALESCE(ma.description,'')) LIKE '%tire%' OR LOWER(COALESCE(ma.description,'')) LIKE '%tyre%' OR COALESCE(ma.description,'') LIKE '%ጎማ%')",
            [$vehicleId]
        )->getRow();
        if ($row === null || (int) $row->priced_rows < 1 || $row->total_cost === null) return null;
        return (float) $row->total_cost;
    }

    /** Find axle neighbors and report size/ply mismatch plus pattern/brand warnings. */
    public function checkSameAxle(int $vehicleId, int $positionId, ?int $tireId): array
    {
        $result = ['axle_mismatch' => false, 'severity' => 'LOW', 'note' => null];
        $position = $this->db->table('tire_positions')->where('id', $positionId)->get(1)->getRow();
        if ($position === null || ! preg_match('/^(\d+)-/', (string) $position->position_code, $match)) return $result;
        $axle = (int) $match[1];
        $candidate = $tireId === null ? null : $this->tireById($tireId);
        if ($candidate === null) return $result;
        $candidateSpec = $this->db->table('tire_specifications')->where('id', (int) $candidate->tire_type_id)->get(1)->getRow();
        $candidateBrand = $this->db->table('tire_brands')->where('id', (int) $candidate->tire_brand_id)->get(1)->getRow();
        $others = $this->db->table('tire_assignments ta')->select('tp.position_code, t.serial_no, ts.tire_size, ts.ply_rating, ts.pattern, tb.brand_name')
            ->join('tire_positions tp', 'tp.id = ta.position_id', 'inner')
            ->join('tires t', 't.id = ta.tire_id', 'inner')
            ->join('tire_specifications ts', 'ts.id = t.tire_type_id', 'left')
            ->join('tire_brands tb', 'tb.id = t.tire_brand_id', 'left')
            ->where('ta.vehicle_id', $vehicleId)->where('ta.status', 'ACTIVE')->where('ta.deleted_at', null)
            ->where('ta.tire_id !=', $tireId)->get()->getResult();
        $notes = [];
        $severity = 'LOW';
        $hardMismatch = false;
        foreach ($others as $other) {
            if (! preg_match('/^(\d+)-/', (string) $other->position_code, $otherMatch) || (int) $otherMatch[1] !== $axle) continue;
            $differentSize = ! $this->sameValue($other->tire_size, $candidateSpec->tire_size ?? null);
            $differentPly = ! $this->sameValue($other->ply_rating, $candidateSpec->ply_rating ?? null);
            $differentPattern = ! $this->sameValue($other->pattern, $candidateSpec->pattern ?? null);
            $differentBrand = ! $this->sameValue($other->brand_name, $candidateBrand->brand_name ?? null);
            if (! $differentSize && ! $differentPly && ! $differentPattern && ! $differentBrand) continue;
            $parts = [];
            if ($differentSize) $parts[] = 'size differs';
            if ($differentPly) $parts[] = 'ply rating differs';
            if ($differentPattern) $parts[] = 'pattern differs';
            if ($differentBrand) $parts[] = 'brand differs';
            $notes[] = (string) $other->serial_no . ': ' . implode(', ', $parts);
            if ($differentSize || $differentPly) { $hardMismatch = true; $severity = 'HIGH'; }
            elseif ($differentPattern && $severity !== 'HIGH') $severity = 'MEDIUM';
        }
        $result['axle_mismatch'] = $hardMismatch;
        $result['severity'] = $severity;
        $result['note'] = $notes === [] ? null : 'Axle ' . $axle . ': ' . implode('; ', $notes);
        return $result;
    }

    public function checkLongStorage(object|array $tire, string $targetAssetType, ?string $inspectionDate = null, int $daysLimit = TireMasterValues::DEFAULT_LONG_STORAGE_DAYS): ?string
    {
        $condition = strtoupper((string) $this->field($tire, 'condition_status', ''));
        if ($condition !== 'NEW') return null;
        $storageDate = $this->field($tire, 'received_date') ?: $this->field($tire, 'purchase_date') ?: $this->field($tire, 'manufacture_date');
        if (! $storageDate) return null;
        try { $days = (int) (new DateTimeImmutable((string) $storageDate))->diff(new DateTimeImmutable($inspectionDate ?: date('Y-m-d')))->format('%r%a'); }
        catch (Throwable) { return null; }
        if ($days <= $daysLimit) return null;
        return strtolower($targetAssetType) === 'truck' ? 'BLOCK_TRUCK' : (strtolower($targetAssetType) === 'trailer' ? 'WARN_TRAILER' : null);
    }

    public function resolveResponsibleDriver(?int $assignmentId, int $vehicleId): ?int
    {
        if ($assignmentId !== null && $assignmentId > 0) {
            $assignment = $this->db->table('tire_assignments')->select('employee_id')->where('id', $assignmentId)->where('status', 'ACTIVE')->where('deleted_at', null)->get(1)->getRow();
            if ($assignment !== null && $assignment->employee_id !== null) return (int) $assignment->employee_id;
        }
        if (! $this->db->tableExists('vehicle_assignments')) return null;
        $assignment = $this->db->table('vehicle_assignments')->select('employee_id')->where('vehicle_id', $vehicleId)->where('status', 'Active')->where('return_date', null)->where('deleted_at', null)->orderBy('assigned_date', 'DESC')->get(1)->getRow();
        return $assignment === null ? null : (int) $assignment->employee_id;
    }

    /** Queue data for the inspection screens. */
    public function queue(array $filters = [], ?int $inspectorUserId = null): array
    {
        $builder = $this->requestDetailsBuilder()->whereIn('tr.status', [RequestStatus::PENDING, RequestStatus::SUBMITTED, 'REQUESTED', RequestStatus::INSPECTED, RequestStatus::VERIFIED, RequestStatus::APPROVED, RequestStatus::REJECTED, RequestStatus::COMPLETED])->where('tr.deleted_at', null);
        if (! empty($filters['status']) && strtoupper((string) $filters['status']) !== 'ALL') {
            $status = strtoupper((string) $filters['status']);
            if (in_array($status, InspectionStatus::OPEN, true) || $status === InspectionStatus::APPROVED || $status === InspectionStatus::REJECTED) $builder->where('ti.status', $status);
            else $builder->where('tr.status', $status);
        }
        if (! empty($filters['vehicle_id']) && ctype_digit((string) $filters['vehicle_id'])) $builder->where('tr.vehicle_id', (int) $filters['vehicle_id']);
        if (! empty($filters['priority']) && in_array(strtoupper((string) $filters['priority']), ['LOW', 'MEDIUM', 'HIGH', 'EMERGENCY'], true)) $builder->where('tr.priority', strtoupper((string) $filters['priority']));
        $from = $this->validDate((string) ($filters['date_from'] ?? ''));
        $to = $this->validDate((string) ($filters['date_to'] ?? ''));
        if ($from !== null) $builder->where('tr.request_date >=', $from);
        if ($to !== null) $builder->where('tr.request_date <=', $to);
        if (! empty($filters['safety_fail'])) $builder->where('ti.safety_fail', 1);
        $inspectionJoin = 'ti.request_id = tr.id AND ti.deleted_at IS NULL';
        if ($inspectorUserId !== null && $inspectorUserId > 0) $inspectionJoin .= ' AND ti.inspector_user_id = ' . $inspectorUserId;
        $builder->join('tire_inspections ti', $inspectionJoin, 'left')
            ->join('users inspector_user', 'inspector_user.id = ti.inspector_user_id', 'left');
        $builder->select("TRIM(CONCAT(COALESCE(inspector_user.first_name, ''), ' ', COALESCE(inspector_user.last_name, ''))) AS inspector_name", false);
        return $builder->select('ti.hash_id AS inspection_hash, ti.status AS inspection_status, ti.inspector_user_id, ti.safety_fail, ti.system_recommendation, ti.inspection_number')->orderBy('tr.request_date', 'DESC')->orderBy('tr.id', 'DESC')->get(500)->getResult();
    }

    /** Garage Head review queue. Drafts are intentionally excluded from the result. */
    public function reviewQueue(array $filters = []): array
    {
        $builder = $this->db->table('tire_inspections ti')
            ->select("ti.*, tr.request_number, tr.priority, v.plate_number AS vehicle_plate, trailer.plate_number AS trailer_plate, tp.position_code, t.serial_no, TRIM(CONCAT(COALESCE(iu.first_name,''),' ',COALESCE(iu.last_name,''))) AS inspector_name, iu.username AS inspector_username", false)
            ->join('tire_requests tr', 'tr.id = ti.request_id', 'inner')
            ->join('vehicles v', 'v.id = ti.vehicle_id', 'left')
            ->join('vehicles trailer', 'trailer.id = ti.trailer_id', 'left')
            ->join('tire_positions tp', 'tp.id = ti.position_id', 'left')
            ->join('tires t', 't.id = ti.tire_id', 'left')
            ->join('users iu', 'iu.id = ti.inspector_user_id', 'left')
            ->whereIn('ti.status', [InspectionStatus::SUBMITTED, InspectionStatus::APPROVED, InspectionStatus::REJECTED, InspectionStatus::RETURNED])
            ->where('ti.deleted_at', null)
            ->where('tr.deleted_at', null);

        $status = strtoupper((string) ($filters['status'] ?? InspectionStatus::SUBMITTED));
        if ($status !== 'ALL' && in_array($status, [InspectionStatus::SUBMITTED, InspectionStatus::APPROVED, InspectionStatus::REJECTED, InspectionStatus::RETURNED], true)) {
            $builder->where('ti.status', $status);
        }
        if (! empty($filters['vehicle_id']) && ctype_digit((string) $filters['vehicle_id'])) $builder->where('ti.vehicle_id', (int) $filters['vehicle_id']);
        if (! empty($filters['safety_fail'])) $builder->where('ti.safety_fail', 1);
        $from = $this->validDate((string) ($filters['date_from'] ?? ''));
        $to = $this->validDate((string) ($filters['date_to'] ?? ''));
        if ($from !== null) $builder->where('ti.submitted_at >=', $from . ' 00:00:00');
        if ($to !== null) $builder->where('ti.submitted_at <=', $to . ' 23:59:59');
        if (! empty($filters['inspector_id']) && ctype_digit((string) $filters['inspector_id'])) $builder->where('ti.inspector_user_id', (int) $filters['inspector_id']);
        if (trim((string) ($filters['search'] ?? '')) !== '') {
            $term = trim((string) $filters['search']);
            $builder->groupStart()->like('ti.inspection_number', $term)->orLike('tr.request_number', $term)->orLike('v.plate_number', $term)->orLike('tp.position_code', $term)->orLike('t.serial_no', $term)->groupEnd();
        }

        return $builder->orderBy('ti.safety_fail', 'DESC')->orderBy('ti.submitted_at', 'ASC')->orderBy('ti.id', 'ASC')->get(500)->getResult();
    }

    public function findByHash(string $hashId): ?object
    {
        if ($hashId === '') return null;
        $inspection = $this->db->table('tire_inspections')->where('hash_id', $hashId)->where('deleted_at', null)->get(1)->getRow();
        return $inspection === null ? null : $this->attachContext($inspection);
    }

    public function findById(int $id): ?object
    {
        $inspection = $this->db->table('tire_inspections')->where('id', $id)->where('deleted_at', null)->get(1)->getRow();
        return $inspection === null ? null : $this->attachContext($inspection);
    }

    public function findForRequest(int $requestId): ?object
    {
        $row = $this->db->table('tire_inspections')->where('request_id', $requestId)->where('deleted_at', null)->whereNotIn('status', [InspectionStatus::DRAFT, InspectionStatus::RETURNED])->orderBy('id', 'DESC')->get(1)->getRow();
        return $row === null ? null : $this->attachContext($row);
    }

    public function findRequestByHash(string $hashId): ?object
    {
        return $this->requestDetailsBuilder()->where('tr.hash_id', $hashId)->where('tr.deleted_at', null)->get(1)->getRow();
    }

    public function requestContext(int $requestId): array
    {
        $request = $this->findRequestById($requestId);
        if ($request === null) return [];
        $tireId = $request->tire_id === null ? null : (int) $request->tire_id;
        $assignment = $tireId === null ? null : $this->activeAssignment($tireId, (int) ($request->assignment_id ?? 0));
        $history = $this->buildTireHistorySnapshot($tireId, $assignment === null ? null : (int) $assignment->id, $request->current_odometer === null ? null : (float) $request->current_odometer, (int) $request->vehicle_id, date('Y-m-d'));
        return [
            'request' => $request,
            'history' => $history,
            'policy' => $this->buildPolicySnapshot((string) ($request->asset_type ?? 'truck'), (string) ($history['snapshot_brand_category'] ?? 'Custom'), date('Y-m-d')),
        ];
    }

    public function approvalOptions(): array
    {
        $mechanics = $this->db->table('employees e')->select('e.id, e.employee_code, u.first_name, u.last_name, u.username')
            ->join('users u', 'u.id = e.user_id', 'left')->where('e.employment_status', 'active')
            ->where('u.active', 1)->orderBy('u.first_name', 'ASC')->get()->getResult();
        $trailers = $this->db->table('vehicles')->select('id, plate_number, current_odometer')->where('vehicle_type', 'trailer')->where('status', 'active')->where('deleted_at', null)->orderBy('plate_number', 'ASC')->get()->getResult();
        $positions = $this->db->table('tire_positions')->select('id, position_code')->where('asset_type', 'trailer')->where('is_active', 1)->where('deleted_at', null)->orderBy('position_code', 'ASC')->get()->getResult();
        return ['mechanics' => $mechanics, 'trailers' => $trailers, 'trailer_positions' => $positions];
    }

    public function photos(int $inspectionId): array
    {
        return $this->db->table('tire_inspection_photos')->where('inspection_id', $inspectionId)->orderBy('id', 'ASC')->get()->getResult();
    }

    public function preview(string $hashId, array $inputs): array
    {
        $inspection = $this->findByHash($hashId);
        if ($inspection === null) return $this->failure('Inspection was not found.');
        if (! in_array((string) $inspection->status, [InspectionStatus::DRAFT, InspectionStatus::RETURNED], true)) return $this->failure('Submitted inspection verdicts are frozen and cannot be previewed again.');
        $context = $this->inspectionContext((int) $inspection->id);
        $values = $this->inputValues($inspection, $inputs);
        $policy = $this->buildPolicySnapshot((string) $inspection->asset_type, (string) ($context['history']['snapshot_brand_category'] ?? 'Custom'), (string) $values['inspection_date']);
        $history = $this->buildTireHistorySnapshot($inspection->tire_id === null ? null : (int) $inspection->tire_id, $inspection->assignment_id === null ? null : (int) $inspection->assignment_id, $values['odometer'] === null ? null : (float) $values['odometer'], (int) $inspection->vehicle_id, (string) $values['inspection_date']);
        $computed = array_merge($values, $history, ['asset_type' => $inspection->asset_type, 'tire_id' => $inspection->tire_id]);
        $verdict = $this->engine->evaluate($computed, $context['tire'], $context['assignment'], $this->enginePolicy($policy));
        $standard = (float) ($policy['policy_pressure_standard'] ?? 0.0);
        $verdict['pressure_deviation_percent'] = $values['pressure_bar'] === null || $standard <= 0 ? 0.0 : $this->engine->pressureDeviationPercent((float) $values['pressure_bar'], $standard);
        return $this->success($inspection, ['verdict' => $verdict, 'policy' => $policy, 'history' => $history]);
    }

    public function availableForSource(string $source, string $assetType): array
    {
        if (! in_array(strtoupper($source), ['INVENTORY', 'NEW', 'ROTATE'], true)) return [];
        $builder = $this->db->table('tires t')->select('t.id, t.serial_no, t.condition_status, t.lifecycle_status, t.received_date, t.purchase_date, t.manufacture_date, ts.tire_size, ts.ply_rating, tb.brand_name')
            ->join('tire_specifications ts', 'ts.id = t.tire_type_id', 'left')
            ->join('tire_brands tb', 'tb.id = t.tire_brand_id', 'left')
            ->whereIn('t.lifecycle_status', TireMasterValues::ASSIGNABLE_STATUSES)
            ->where('t.is_active', 1)->where('t.deleted_at', null)->whereNotIn('t.condition_status', ['SCRAP', 'SCRAPPED'])
            ->whereNotIn('t.id', $this->db->table('tire_assignments')->select('tire_id')->where('status', 'ACTIVE')->where('deleted_at', null));
        if (strtoupper($source) === 'NEW') $builder->where('t.condition_status', 'NEW');
        $tires = $builder->orderBy('t.serial_no', 'ASC')->get(300)->getResult();
        foreach ($tires as $tire) $tire->long_storage_restriction = $this->checkLongStorage($tire, $assetType, date('Y-m-d'), (int) ( $this->activePolicyNumber('long_storage_days') ?? TireMasterValues::DEFAULT_LONG_STORAGE_DAYS ));
        return $tires;
    }

    /** @param callable(object,object,string):void $mutator */
    private function advanceStatus(string $hashId, int $userId, string $from, string $to, string $activity, callable $mutator, string $note = ''): array
    {
        $initial = $this->findByHash($hashId);
        if ($initial === null) return $this->failure('Inspection was not found.');
        $this->db->transBegin();
        try {
            $request = $this->db->query('SELECT * FROM tire_requests WHERE id = ? FOR UPDATE', [(int) $initial->request_id])->getRow();
            $inspection = $this->lockInspection((int) $initial->id);
            if ($request === null || (string) $inspection->status !== $from) throw new RuntimeException('This inspection cannot move to the requested stage.');
            $now = date('Y-m-d H:i:s');
            $mutator($inspection, $request, $now);
            $this->writeActivity($inspection->tire_id === null ? null : (int) $inspection->tire_id, (int) ($inspection->assignment_id ?? 0), $activity, 'status', $from, $to, $note ?: null, $userId);
            $this->db->transCommit();
            $this->writeAudit((int) $inspection->id, strtolower($to), ['status' => $from], ['status' => $to, 'note' => $note], $userId);
            return $this->success($this->findById((int) $inspection->id));
        } catch (Throwable $exception) {
            $this->db->transRollback();
            return $this->failure($exception->getMessage());
        }
    }

    private function validateSubmission(array $values, object $inspection, object $request, array $context): void
    {
        $empty = $inspection->tire_id === null;
        if (! $empty) {
            if ($values['pressure_bar'] === null) throw new RuntimeException('Measured pressure is required.');
            if ($values['tread_depth_mm'] === null) throw new RuntimeException('Measured tread depth is required.');
        }
        if ($values['pressure_bar'] !== null && ($values['pressure_bar'] < 0 || $values['pressure_bar'] > 20)) throw new RuntimeException('Pressure must be between 0 and 20 bar.');
        if ($values['tread_depth_mm'] !== null && ($values['tread_depth_mm'] < 0 || $values['tread_depth_mm'] > 40)) throw new RuntimeException('Tread depth must be between 0 and 40 mm.');
        $vehicle = $this->db->table('vehicles')->select('current_odometer')->where('id', (int) $inspection->vehicle_id)->get(1)->getRow();
        if ($vehicle !== null && $vehicle->current_odometer !== null && $values['odometer'] !== null && $values['odometer'] < (float) $vehicle->current_odometer) {
            throw new RuntimeException(sprintf("Odometer cannot be less than the vehicle's current odometer (%.2f km).", (float) $vehicle->current_odometer));
        }
        $today = date('Y-m-d');
        if ($this->validDate((string) $values['inspection_date']) === null) throw new RuntimeException('Inspection date must be a valid date.');
        if ($values['inspection_date'] > $today) throw new RuntimeException('Inspection date cannot be in the future.');
        if ($values['inspection_date'] < substr((string) $request->request_date, 0, 10)) throw new RuntimeException('Inspection date cannot be before the request date.');
        if (strtolower((string) $inspection->asset_type) === 'trailer' && empty($request->trailer_id)) throw new RuntimeException('A trailer plate is required for a trailer tire inspection.');
        if (! $empty && $context['tire'] !== null) {
            if (in_array(strtoupper((string) $context['tire']->condition_status), ['SCRAP', 'SCRAPPED'], true) || in_array(strtoupper((string) $context['tire']->lifecycle_status), ['SCRAP', 'SCRAPPED', 'DEACTIVATED'], true) || (int) $context['tire']->is_active !== 1) {
                throw new RuntimeException('This tyre is scrapped and cannot be inspected.');
            }
        }
        if (! in_array($values['inspector_finding'], self::FINDINGS, true)) throw new RuntimeException('Inspector finding is required.');
        if ($empty) {
            if (strtoupper((string) $request->request_type) !== 'NEW_TIRE') throw new RuntimeException('An empty tire position is only valid for a NEW_TIRE request.');
            if (! in_array($values['inspector_finding'], ['NO_FAULT_FOUND', 'REPLACEMENT_REQUIRED'], true)) throw new RuntimeException('An empty position must be marked NO_FAULT_FOUND or REPLACEMENT_REQUIRED.');
            if (trim((string) ($values['technical_notes'] ?? '')) === '') throw new RuntimeException('Add a note for this empty-position finding.');
        }
    }

    private function validateFindingAndOverrides(array $values, array $verdict, int $userId): void
    {
        $finding = (string) $values['inspector_finding'];
        $safetyConflict = $verdict['safety_fail'] && $finding === 'SAFE_TO_RUN';
        $replacementConflict = $verdict['system_recommendation'] === 'REPLACE' && $finding === 'NO_FAULT_FOUND';
        $hasOverride = $this->userCanOverride($userId) && trim((string) $values['override_reason']) !== '';
        if ($safetyConflict && ! $hasOverride) throw new RuntimeException('A safety-fail tyre cannot be marked safe to run.');
        if ($replacementConflict && ! $hasOverride) throw new RuntimeException('A replacement finding cannot be marked NO_FAULT_FOUND without an authorised override.');
        if ($this->findingDiffers($finding, (string) $verdict['system_recommendation']) && mb_strlen(trim((string) $values['override_reason'])) < 20) {
            throw new RuntimeException('An override reason is required (minimum 20 characters).');
        }
    }

    private function validateNegligence(array $values, array $verdict, array $input): void
    {
        if (! $verdict['driver_negligence_candidate']) return;
        if (! array_key_exists('driver_negligence_flag', $input) || ! in_array((string) $input['driver_negligence_flag'], ['0', '1'], true)) throw new RuntimeException('Confirm whether driver negligence applies.');
        if ((string) $values['driver_negligence_flag'] === '1' && trim((string) $values['negligence_note']) === '') throw new RuntimeException('Add a note for the driver negligence finding.');
    }

    private function validateDraftMeasurements(array $values): array
    {
        $errors = [];
        foreach (['pressure_bar', 'tread_depth_mm', 'odometer'] as $key) {
            if ($values[$key] !== null && (! is_numeric($values[$key]) || (float) $values[$key] < 0)) $errors[] = 'Measurement values must be numeric and non-negative.';
        }
        if ($values['pressure_bar'] !== null && ($values['pressure_bar'] < 0 || $values['pressure_bar'] > 20)) $errors[] = 'Pressure must be between 0 and 20 bar.';
        if ($values['tread_depth_mm'] !== null && ($values['tread_depth_mm'] < 0 || $values['tread_depth_mm'] > 40)) $errors[] = 'Tread depth must be between 0 and 40 mm.';
        if ($this->validDate((string) $values['inspection_date']) === null) $errors[] = 'Inspection date must be a valid date.';
        elseif ($values['inspection_date'] > date('Y-m-d')) $errors[] = 'Inspection date cannot be in the future.';
        return array_values(array_unique($errors));
    }

    private function validateMeasurementInput(array $data): array
    {
        $errors = [];
        foreach (['pressure_bar' => 'Measured pressure', 'tread_depth_mm' => 'Measured tread depth', 'odometer' => 'Odometer'] as $key => $label) {
            if (! array_key_exists($key, $data) || $data[$key] === '') continue;
            if (! is_numeric($data[$key]) || (float) $data[$key] < 0) $errors[] = $label . ' must be numeric and non-negative.';
        }
        return $errors;
    }

    private function inputValues(object $inspection, array $data): array
    {
        $get = static fn (string $key, mixed $fallback = null): mixed => array_key_exists($key, $data) ? $data[$key] : ($inspection->{$key} ?? $fallback);
        $date = trim((string) $get('inspection_date', date('Y-m-d')));
        if ($date === '') $date = date('Y-m-d');
        $date = $this->validDate($date) ?? $date;
        $numeric = static function (mixed $value): ?float { return $value === null || $value === '' || ! is_numeric($value) ? null : (float) $value; };
        $values = [
            'inspection_date' => $date,
            'odometer' => $numeric($get('odometer')),
            'pressure_bar' => $numeric($get('pressure_bar')),
            'tread_depth_mm' => $numeric($get('tread_depth_mm')),
            'tread_measured_at' => in_array((string) $get('tread_measured_at', ''), self::MEASURED_AT, true) ? (string) $get('tread_measured_at') : null,
            'crack_flag' => $this->truthy($get('crack_flag', false)) ? 1 : 0,
            'wire_exposed_flag' => $this->truthy($get('wire_exposed_flag', false)) ? 1 : 0,
            'bulge_flag' => $this->truthy($get('bulge_flag', false)) ? 1 : 0,
            'sidewall_damage_flag' => $this->truthy($get('sidewall_damage_flag', false)) ? 1 : 0,
            'puncture_flag' => $this->truthy($get('puncture_flag', false)) ? 1 : 0,
            'cut_flag' => $this->truthy($get('cut_flag', false)) ? 1 : 0,
            'uneven_wear_flag' => $this->truthy($get('uneven_wear_flag', false)) ? 1 : 0,
            'inspector_finding' => $get('inspector_finding') === null ? null : strtoupper(trim((string) $get('inspector_finding'))),
            'override_reason' => trim((string) $get('override_reason', '')) ?: null,
            'technical_notes' => trim((string) $get('technical_notes', '')) ?: null,
            'driver_negligence_flag' => array_key_exists('driver_negligence_flag', $data) ? (int) $this->truthy($data['driver_negligence_flag']) : (int) ($inspection->driver_negligence_flag ?? 0),
            'negligence_note' => trim((string) $get('negligence_note', '')) ?: null,
            'tire_id' => $inspection->tire_id === null ? null : (int) $inspection->tire_id,
        ];
        return $values;
    }

    private function inspectionContext(int $inspectionId): array
    {
        $inspection = $this->db->table('tire_inspections')->where('id', $inspectionId)->get(1)->getRow();
        if ($inspection === null) return ['request' => null, 'tire' => null, 'assignment' => null, 'position' => null, 'history' => [], 'policy' => []];
        $request = $this->findRequestById((int) $inspection->request_id);
        $tire = $inspection->tire_id === null ? null : $this->tireById((int) $inspection->tire_id);
        $assignment = $inspection->assignment_id === null ? null : $this->activeAssignment((int) ($inspection->tire_id ?? 0), (int) $inspection->assignment_id);
        $frozen = in_array((string) $inspection->status, [InspectionStatus::SUBMITTED, InspectionStatus::VERIFIED, InspectionStatus::APPROVED, InspectionStatus::REJECTED], true);
        $history = $frozen
            ? $this->historyFromInspection($inspection)
            : $this->buildTireHistorySnapshot($inspection->tire_id === null ? null : (int) $inspection->tire_id, $inspection->assignment_id === null ? null : (int) $inspection->assignment_id, $inspection->odometer === null ? null : (float) $inspection->odometer, (int) $inspection->vehicle_id, (string) $inspection->inspection_date);
        $policy = $frozen
            ? $this->frozenPolicyFromInspection($inspection)
            : $this->buildPolicySnapshot((string) $inspection->asset_type, (string) ($history['snapshot_brand_category'] ?? 'Custom'), (string) $inspection->inspection_date);
        return ['request' => $request, 'tire' => $tire, 'assignment' => $assignment, 'position' => null, 'history' => $history, 'policy' => $policy];
    }

    private function historyFromInspection(object $inspection): array
    {
        return [
            'snapshot_serial_no' => $inspection->snapshot_serial_no,
            'snapshot_brand' => $inspection->snapshot_brand,
            'snapshot_brand_category' => $inspection->snapshot_brand_category,
            'snapshot_specification' => $inspection->snapshot_specification,
            'snapshot_installed_date' => $inspection->snapshot_installed_date,
            'snapshot_installed_km' => $inspection->snapshot_installed_km === null ? null : (float) $inspection->snapshot_installed_km,
            'snapshot_segment_km' => $inspection->snapshot_segment_km === null ? null : (float) $inspection->snapshot_segment_km,
            'snapshot_total_km' => $inspection->snapshot_total_km === null ? null : (float) $inspection->snapshot_total_km,
            'snapshot_days_in_service' => $inspection->snapshot_days_in_service === null ? null : (int) $inspection->snapshot_days_in_service,
            'snapshot_repair_cost' => $inspection->snapshot_repair_cost === null ? null : (float) $inspection->snapshot_repair_cost,
            'repair_cost_scope' => 'Tyre-related maintenance cost (vehicle level)',
        ];
    }

    private function frozenPolicyFromInspection(object $inspection): array
    {
        return [
            'policy_pressure_standard' => $inspection->policy_pressure_standard === null ? null : (float) $inspection->policy_pressure_standard,
            'policy_pressure_low' => $inspection->policy_pressure_low === null ? null : (float) $inspection->policy_pressure_low,
            'policy_low_warning_percent' => $inspection->policy_low_warning_percent === null ? null : (float) $inspection->policy_low_warning_percent,
            'policy_min_tread' => $inspection->policy_min_tread === null ? null : (float) $inspection->policy_min_tread,
            'policy_min_trailer_tread' => $inspection->policy_min_trailer_tread === null ? null : (float) $inspection->policy_min_trailer_tread,
            'policy_truck_limit_km' => $inspection->policy_truck_limit_km === null ? null : (float) $inspection->policy_truck_limit_km,
            'policy_total_life_km' => $inspection->policy_total_life_km === null ? null : (float) $inspection->policy_total_life_km,
            'policy_long_storage_days' => $inspection->policy_long_storage_days === null ? TireMasterValues::DEFAULT_LONG_STORAGE_DAYS : (int) $inspection->policy_long_storage_days,
            'policy_effective_date' => $inspection->policy_effective_date,
            'policy_parameter_ids' => $inspection->policy_parameter_ids,
        ];
    }

    private function attachContext(object $inspection): object
    {
        $context = $this->inspectionContext((int) $inspection->id);
        $inspection->request = $context['request'];
        $inspection->tire = $context['tire'];
        $inspection->assignment = $context['assignment'];
        $inspection->history = $context['history'];
        $inspection->policy = $context['policy'];
        $inspection->photos = $this->photos((int) $inspection->id);
        $inspection->timeline = $this->inspectionTimeline($inspection);
        if ($inspection->request !== null) {
            $inspection->vehicle_plate = $inspection->request->vehicle_plate ?? null;
            $inspection->trailer_plate = $inspection->request->trailer_plate ?? null;
            $inspection->position_code = $inspection->request->position_code ?? null;
            $inspection->request_number = $inspection->request->request_number ?? null;
            $inspection->driver_name = $inspection->request->driver_name ?? null;
            $inspection->false_report_count = $this->falseReportCount((int) ($inspection->request->driver_employee_id ?? 0));
            $inspection->driver_review_flag = $inspection->false_report_count >= 3;
        }
        return $inspection;
    }

    private function findRequestById(int $id): ?object
    {
        return $this->requestDetailsBuilder()->where('tr.id', $id)->where('tr.deleted_at', null)->get(1)->getRow();
    }

    private function requestDetailsBuilder(): object
    {
        return $this->db->table('tire_requests tr')
            ->select('tr.*, v.plate_number AS vehicle_plate, v.vehicle_type, v.current_odometer, trailer.plate_number AS trailer_plate, tp.position_code, tp.asset_type, tp.axle_type, tp.side, t.serial_no, t.condition_status, t.lifecycle_status, t.total_life_km, t.tire_type_id, t.tire_brand_id, t.received_date, t.purchase_date, t.manufacture_date, ts.tire_size, ts.ply_rating, ts.pattern, tb.brand_name, cat.category_name AS brand_category, driver.employee_code, u.first_name AS driver_first_name, u.last_name AS driver_last_name, u.username AS driver_username', false)
            ->join('vehicles v', 'v.id = tr.vehicle_id', 'left')
            ->join('vehicles trailer', 'trailer.id = tr.trailer_id', 'left')
            ->join('tire_positions tp', 'tp.id = tr.position_id', 'left')
            ->join('tires t', 't.id = tr.tire_id', 'left')
            ->join('tire_specifications ts', 'ts.id = t.tire_type_id', 'left')
            ->join('tire_brands tb', 'tb.id = t.tire_brand_id', 'left')
            ->join('tire_brand_categories cat', 'cat.id = tb.category_id', 'left')
            ->join('employees driver', 'driver.id = tr.driver_employee_id', 'left')
            ->join('users u', 'u.id = driver.user_id', 'left');
    }

    private function tireById(int $id): ?object
    {
        return $this->db->table('tires')->where('id', $id)->where('deleted_at', null)->get(1)->getRow();
    }

    private function activeAssignment(int $tireId, int $preferredId = 0): ?object
    {
        if ($preferredId > 0) {
            $preferred = $this->db->table('tire_assignments')->where('id', $preferredId)->where('tire_id', $tireId)->where('status', 'ACTIVE')->where('deleted_at', null)->get(1)->getRow();
            if ($preferred !== null) return $preferred;
        }
        return $this->db->table('tire_assignments')->where('tire_id', $tireId)->where('status', 'ACTIVE')->where('deleted_at', null)->orderBy('installed_date', 'DESC')->get(1)->getRow();
    }

    private function enginePolicy(array $snapshot): array
    {
        return [
            'pressure_standard_bar' => $snapshot['policy_pressure_standard'] ?? null,
            'pressure_low_bar' => $snapshot['policy_pressure_low'] ?? null,
            'low_pressure_warning_percent' => $snapshot['policy_low_warning_percent'] ?? null,
            'minimum_tread_mm' => $snapshot['policy_min_tread'] ?? null,
            'minimum_trailer_tread_mm' => $snapshot['policy_min_trailer_tread'] ?? $snapshot['minimum_trailer_tread_mm'] ?? $this->activePolicyNumber('minimum_trailer_tread_depth'),
            'truck_limit_km' => $snapshot['policy_truck_limit_km'] ?? null,
            'total_life_km' => $snapshot['policy_total_life_km'] ?? null,
        ];
    }

    private function policyFields(array $snapshot): array
    {
        return [
            'policy_pressure_standard' => $snapshot['policy_pressure_standard'],
            'policy_pressure_low' => $snapshot['policy_pressure_low'],
            'policy_low_warning_percent' => $snapshot['policy_low_warning_percent'],
            'policy_min_tread' => $snapshot['policy_min_tread'],
            'policy_min_trailer_tread' => $snapshot['policy_min_trailer_tread'],
            'policy_truck_limit_km' => $snapshot['policy_truck_limit_km'],
            'policy_total_life_km' => $snapshot['policy_total_life_km'],
            'policy_long_storage_days' => $snapshot['policy_long_storage_days'],
            'policy_effective_date' => $snapshot['policy_effective_date'],
            'policy_parameter_ids' => $snapshot['policy_parameter_ids'],
        ];
    }

    private function activePolicyNumber(string $code): ?float
    {
        $row = $this->db->table('tire_policy_parameters')->select('value_number')->where('parameter_code', $code)->where('is_active', 1)->where('deleted_at', null)->where('effective_date <=', date('Y-m-d'))->orderBy('effective_date', 'DESC')->get(1)->getRow();
        return $row === null || $row->value_number === null ? null : (float) $row->value_number;
    }

    private function findingDiffers(string $finding, string $recommendation): bool
    {
        $expected = match ($recommendation) {
            'SAFE_TO_RUN' => ['SAFE_TO_RUN', 'NO_FAULT_FOUND'],
            'MONITOR' => ['MONITOR'],
            'REPAIR' => ['REPAIR_REQUIRED'],
            'ROTATE_TO_TRAILER', 'REPLACE' => ['REPLACEMENT_REQUIRED'],
            default => [],
        };
        return ! in_array($finding, $expected, true);
    }

    private function userCanOverride(int $userId): bool
    {
        try { $user = auth()->user(); return $user !== null && (int) $user->id === $userId && $user->can('tire.inspection.override'); }
        catch (Throwable) { return false; }
    }

    private function isTransportHead(int $userId): bool
    {
        try {
            $user = auth()->user();
            return $user !== null && (int) $user->id === $userId && ($user->inGroup('transport_operation_manager') || $user->inGroup('superadmin'));
        } catch (Throwable) { return false; }
    }

    private function validateRotationTarget(array $data, int $vehicleId): void
    {
        $targetVehicleId = (int) ($data['target_vehicle_id'] ?? 0);
        $targetPositionId = (int) ($data['target_position_id'] ?? 0);
        if ($targetVehicleId < 1 || $targetPositionId < 1) throw new RuntimeException('Select a trailer vehicle and position for rotation.');
        $position = $this->db->table('tire_positions')->where('id', $targetPositionId)->where('asset_type', 'trailer')->where('deleted_at', null)->get(1)->getRow();
        $vehicle = $this->db->table('vehicles')->where('id', $targetVehicleId)->where('vehicle_type', 'trailer')->where('deleted_at', null)->get(1)->getRow();
        if ($position === null || $vehicle === null) throw new RuntimeException('Rotation target must be a valid trailer position.');
    }

    private function validateCannibalizeDetails(array $data): void
    {
        foreach (['source_plate', 'target_plate'] as $key) if (trim((string) ($data[$key] ?? '')) === '') throw new RuntimeException('Cannibalisation requires source and target vehicle plates.');
        foreach (['source_km', 'target_km'] as $key) if (! isset($data[$key]) || ! is_numeric($data[$key]) || (float) $data[$key] < 0) throw new RuntimeException('Cannibalisation requires source and target odometer readings.');
    }

    private function createWorkOrder(object $inspection, object $request, int $userId, string $source, array $data): array
    {
        if (! $this->db->tableExists('maintenance_requests') || ! $this->db->tableExists('work_orders')) throw new RuntimeException('Maintenance work-order tables are unavailable.');
        $mechanicId = (int) ($data['assigned_mechanic_id'] ?? 0);
        $garage = trim((string) ($data['garage_section'] ?? ''));
        if ($mechanicId < 1 || $garage === '') throw new RuntimeException('Select an assigned mechanic and garage section for the work order.');
        $now = date('Y-m-d H:i:s');
        $orderNumber = 'TIRE-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $description = sprintf('Tire inspection %s: %s. Tire %s, position %s, odometer %s km.', $inspection->inspection_number, $source, $inspection->snapshot_serial_no ?: 'position empty', $inspection->position_code ?? '', $inspection->odometer ?? 'unknown');
        $this->db->table('maintenance_requests')->insert([
            'hash_id' => bin2hex(random_bytes(10)),
            'order_number' => $orderNumber,
            'vehicle_id' => (int) $inspection->vehicle_id,
            'reported_by' => $userId,
            'requested_date' => $now,
            'type' => 'corrective',
            'severity' => match (strtoupper((string) ($inspection->severity ?? 'MEDIUM'))) { 'CRITICAL', 'HIGH' => 'heavy', 'LOW' => 'light', default => 'medium' },
            'problem_description' => $description,
            'status' => 'requested',
            'assigned_mechanic' => $mechanicId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $maintenanceRequestId = (int) $this->db->insertID();
        $this->db->table('work_orders')->insert([
            'hash_id' => bin2hex(random_bytes(20)),
            'maintenance_request_id' => $maintenanceRequestId,
            'assigned_mechanic_id' => $mechanicId,
            'garage_section' => $garage,
            'status' => 'assigned',
            'remarks' => $description,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        return [$maintenanceRequestId, (int) $this->db->insertID()];
    }

    private function availableTire(int $tireId, string $source = 'INVENTORY'): ?object
    {
        $builder = $this->db->table('tires')->where('id', $tireId)->where('is_active', 1)->where('deleted_at', null)->whereIn('lifecycle_status', TireMasterValues::ASSIGNABLE_STATUSES)->whereNotIn('condition_status', ['SCRAP', 'SCRAPPED']);
        if (strtoupper($source) === 'NEW') $builder->where('condition_status', 'NEW');
        $tire = $builder->get(1)->getRow();
        if ($tire === null) return null;
        $assigned = $this->db->table('tire_assignments')->where('tire_id', $tireId)->where('status', 'ACTIVE')->where('deleted_at', null)->countAllResults();
        return $assigned > 0 ? null : $tire;
    }

    private function lockInspection(int $id): object
    {
        $inspection = $this->db->query('SELECT * FROM tire_inspections WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [$id])->getRow();
        if ($inspection === null) throw new RuntimeException('Inspection was not found.');
        return $inspection;
    }

    private function nextInspectionNumber(): string
    {
        $year = (int) date('Y');
        $row = $this->db->query('SELECT id, last_number FROM inventory_number_tracker WHERE type = ? AND year = ? ORDER BY id ASC FOR UPDATE', ['tire_inspections', $year])->getRow();
        if ($row === null) {
            $this->db->query('INSERT IGNORE INTO inventory_number_tracker (type, year, last_number) VALUES (?, ?, 0)', ['tire_inspections', $year]);
            $row = $this->db->query('SELECT id, last_number FROM inventory_number_tracker WHERE type = ? AND year = ? ORDER BY id ASC FOR UPDATE', ['tire_inspections', $year])->getRow();
        }
        if ($row === null) throw new RuntimeException('Inspection number tracker is unavailable.');
        $next = (int) $row->last_number + 1;
        $this->db->table('inventory_number_tracker')->where('id', (int) $row->id)->update(['last_number' => $next]);
        $number = sprintf('TI-%d-%05d', $year, $next);
        while ($this->db->table('tire_inspections')->where('inspection_number', $number)->countAllResults() > 0) $number = sprintf('TI-%d-%05d', $year, ++$next);
        if ($next !== (int) $row->last_number + 1) $this->db->table('inventory_number_tracker')->where('id', (int) $row->id)->update(['last_number' => $next]);
        return $number;
    }

    private function writeActivity(?int $tireId, int $assignmentId, string $action, ?string $field, ?string $old, ?string $new, ?string $comment, int $userId): void
    {
        if ($tireId === null || $tireId < 1) return; // Empty-position inspections have no tire_id FK target.
        $this->db->table('tire_activity_logs')->insert([
            'tire_id' => $tireId,
            'assignment_id' => $assignmentId > 0 ? $assignmentId : null,
            'action_type' => $action,
            'field_changed' => $field,
            'old_value' => $old,
            'new_value' => $new,
            'comment' => $comment,
            'changed_by' => $userId,
            'changed_at' => date('Y-m-d H:i:s'),
            'created_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function writeAudit(int $inspectionId, string $action, array $old, array $new, int $userId): void
    {
        try {
            if (! $this->db->tableExists('audit_logs')) return;
            $request = service('request');
            $this->db->table('audit_logs')->insert([
                'entity_type' => 'TireInspection',
                'entity_id' => $inspectionId,
                'action' => $action,
                'old_values' => json_encode($old, JSON_UNESCAPED_UNICODE),
                'new_values' => json_encode($new, JSON_UNESCAPED_UNICODE),
                'user_id' => $userId,
                'ip_address' => $request?->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (Throwable $exception) {
            log_message('error', 'Tire inspection audit write failed after commit: {message}', ['message' => $exception->getMessage()]);
        }
    }

    private function insertPhotos(int $inspectionId, array $photos, int $userId): void
    {
        foreach ($photos as $photo) {
            $this->db->table('tire_inspection_photos')->insert([
                'inspection_id' => $inspectionId,
                'file_path' => $photo['path'],
                'caption' => $photo['caption'] ?? null,
                'uploaded_by' => $userId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    private function normalizePhotoInputs(mixed $photos): array
    {
        if (! is_array($photos)) return [];
        $result = [];
        foreach ($photos as $photo) {
            if (! is_array($photo) || empty($photo['path'])) continue;
            $result[] = ['path' => (string) $photo['path'], 'caption' => trim((string) ($photo['caption'] ?? '')) ?: null, 'full_path' => $photo['full_path'] ?? null];
        }
        return $result;
    }

    private function removeUploadedFiles(array $photos): void
    {
        foreach ($photos as $photo) {
            if (is_array($photo) && ! empty($photo['full_path']) && is_file($photo['full_path'])) @unlink($photo['full_path']);
        }
    }

    private function inspectionTimeline(object $inspection): array
    {
        if ($inspection->tire_id === null) return [];
        return $this->db->table('tire_activity_logs l')->select('l.action_type, l.field_changed, l.old_value, l.new_value, l.comment, l.changed_at, u.username, u.first_name, u.last_name')
            ->join('users u', 'u.id = l.changed_by', 'left')->where('l.tire_id', (int) $inspection->tire_id)
            ->where('l.changed_at >=', $inspection->created_at)->orderBy('l.id', 'ASC')->get()->getResult();
    }

    private function falseReportCount(int $driverEmployeeId): int
    {
        if ($driverEmployeeId < 1) return 0;
        return (int) $this->db->table('tire_inspections ti')->join('tire_requests tr', 'tr.id = ti.request_id', 'inner')
            ->where('tr.driver_employee_id', $driverEmployeeId)->where('ti.inspector_finding', 'NO_FAULT_FOUND')
            ->whereIn('ti.status', [InspectionStatus::SUBMITTED, InspectionStatus::VERIFIED, InspectionStatus::APPROVED, InspectionStatus::REJECTED])
            ->where('ti.inspected_at >=', date('Y-m-d H:i:s', strtotime('-90 days')))->where('ti.deleted_at', null)
            ->countAllResults();
    }

    private function higherSeverity(string $left, string $right): string
    {
        $rank = ['LOW' => 1, 'MEDIUM' => 2, 'HIGH' => 3, 'CRITICAL' => 4];
        return ($rank[$right] ?? 1) > ($rank[$left] ?? 1) ? $right : $left;
    }

    private function sameValue(mixed $left, mixed $right): bool
    {
        if ($left === null || $right === null) return $left === $right;
        return mb_strtolower(trim((string) $left)) === mb_strtolower(trim((string) $right));
    }

    private function field(array|object $source, string $key, mixed $default = null): mixed
    {
        return is_array($source) ? ($source[$key] ?? $default) : ($source->{$key} ?? $default);
    }

    private function truthy(mixed $value): bool
    {
        return in_array($value, [true, 1, '1', 'yes', 'true', 'on'], true);
    }

    private function validDate(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') return null;
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value ? $value : null;
    }

    private function success(?object $inspection, array $extra = []): array
    {
        return ['success' => true, 'inspection' => $inspection, 'errors' => [], 'warnings' => []] + $extra;
    }

    private function failure(string ...$errors): array
    {
        return ['success' => false, 'inspection' => null, 'errors' => array_values(array_filter($errors)), 'warnings' => []];
    }
}
