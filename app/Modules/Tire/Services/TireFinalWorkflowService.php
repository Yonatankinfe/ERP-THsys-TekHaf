<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Constants\TireMasterValues;
use App\Modules\Tire\Constants\TireRequestStatus as RequestStatus;
use CodeIgniter\Database\BaseConnection;
use RuntimeException;
use Throwable;

/** Final approval and atomic execution for tire change requests. */
final class TireFinalWorkflowService
{
    private BaseConnection $db;
    private TireAssignmentService $assignments;

    private const SOURCES = ['NEW', 'RETREAD', 'INVENTORY', 'ROTATE', 'CANNIBALIZE', 'REPAIR', 'PURCHASE'];
    private const DISPOSITIONS = ['STORE', 'REPAIR', 'SCRAP', 'RETURN_TO_VENDOR', 'ROTATED', 'CANNIBALIZED', 'DISCARDED'];

    public function __construct(?BaseConnection $db = null, ?TireAssignmentService $assignments = null)
    {
        $this->db = $db ?? db_connect();
        $this->assignments = $assignments ?? new TireAssignmentService($this->db);
    }

    /** @return list<object> */
    public function finalQueue(array $filters = []): array
    {
        $builder = $this->queueBuilder()
            ->whereIn('tr.status', [RequestStatus::PENDING_FINAL_APPROVAL, RequestStatus::PENDING_APPROVAL]);
        $this->applyQueueFilters($builder, $filters);
        return $builder->orderBy('COALESCE(ti.safety_fail, 0)', 'DESC', false)
            ->orderBy('tr.forwarded_at', 'ASC')->orderBy('tr.id', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function executionQueue(array $filters = []): array
    {
        $builder = $this->queueBuilder()->whereIn('tr.status', [RequestStatus::APPROVED, RequestStatus::IN_PROGRESS]);
        $this->applyQueueFilters($builder, $filters);
        return $builder->orderBy('tr.approved_at', 'ASC')->orderBy('tr.id', 'ASC')->get()->getResult();
    }

    public function context(string $hashId): ?object
    {
        $request = $this->queueBuilder()->where('tr.hash_id', $hashId)->where('tr.deleted_at', null)->get(1)->getRow();
        if ($request === null) return null;

        $request->active_assignment = null;
        if (! empty($request->tire_id)) {
            $request->active_assignment = $this->db->table('tire_assignments')
                ->where('tire_id', (int) $request->tire_id)->where('status', 'ACTIVE')->where('deleted_at', null)
                ->orderBy('id', 'DESC')->get(1)->getRow();
        }
        $request->work_order_detail = $this->db->table('tire_work_order_details')->where('request_id', (int) $request->id)->get(1)->getRow();
        $request->selected_new_tire = ! empty($request->selected_new_tire_id)
            ? $this->db->table('tires')->select('id, serial_no, condition_status, lifecycle_status')->where('id', (int) $request->selected_new_tire_id)->get(1)->getRow()
            : null;
        $request->cannibalization = $this->db->table('tire_cannibalizations tc')
            ->select('tc.*, v.plate_number AS source_plate, p.position_code AS source_position_code')
            ->join('vehicles v', 'v.id = tc.source_vehicle_id', 'left')
            ->join('tire_positions p', 'p.id = tc.source_position_id', 'left')
            ->where('tc.request_id', (int) $request->id)->get(1)->getRow();
        return $request;
    }

    /** @return list<object> */
    public function availableTires(): array
    {
        return $this->db->table('tires t')
            ->select('t.id, t.serial_no, t.condition_status, t.lifecycle_status')
            ->whereIn('t.lifecycle_status', TireMasterValues::ASSIGNABLE_STATUSES)
            ->where('t.is_active', 1)->where('t.deleted_at', null)
            ->whereNotIn('t.condition_status', ['SCRAP', 'REPAIRABLE'])
            ->where('NOT EXISTS (SELECT 1 FROM tire_assignments ta WHERE ta.tire_id = t.id AND ta.status = \'ACTIVE\' AND ta.deleted_at IS NULL)', null, false)
            ->orderBy('t.serial_no', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function cannibalizableTires(): array
    {
        return $this->db->table('tires t')
            ->select('t.id, t.serial_no, t.condition_status, ta.vehicle_id, ta.position_id, v.plate_number, p.position_code')
            ->join('tire_assignments ta', "ta.tire_id = t.id AND ta.status = 'ACTIVE' AND ta.deleted_at IS NULL", 'inner', false)
            ->join('vehicles v', 'v.id = ta.vehicle_id', 'left')
            ->join('tire_positions p', 'p.id = ta.position_id', 'left')
            ->where('t.is_active', 1)->where('t.deleted_at', null)
            ->where('t.lifecycle_status', TireMasterValues::MOUNTED_STATUS)
            ->whereIn('t.condition_status', ['USED_USABLE', 'NEW'])
            ->orderBy('v.plate_number', 'ASC')->orderBy('p.position_code', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function trailerOptions(): array
    {
        return $this->db->table('vehicles')
            ->select('id, plate_number, brand, model')
            ->where('vehicle_type', 'trailer')->where('deleted_at', null)
            ->orderBy('plate_number', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function activeTrailerPositions(): array
    {
        return $this->db->table('tire_positions')
            ->select('id, position_code, axle_type, side')->where('asset_type', 'trailer')
            ->where('is_active', 1)->where('deleted_at', null)->orderBy('position_code', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function activeMechanics(): array
    {
        return $this->db->table('employees e')
            ->select("e.id, e.employee_code, e.job_title, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, ''))), ''), u.username, e.employee_code) AS employee_name", false)
            ->join('users u', 'u.id = e.user_id', 'left')
            ->where('e.deleted_at', null)->where('e.employment_status', 'active')
            ->orderBy('u.first_name', 'ASC')->orderBy('u.last_name', 'ASC')->orderBy('e.employee_code', 'ASC')->get()->getResult();
    }

    /** @return array{source: string, selected: ?array, employees: list<array>} */
    public function driversForVehicle(int $vehicleId): array
    {
        return $this->assignments->resolveDriverForVehicle($vehicleId);
    }

    /** @return list<object> */
    public function serviceLocations(): array
    {
        if (! $this->db->tableExists('tire_service_locations')) return [];
        return $this->db->table('tire_service_locations')->where('is_active', 1)->where('deleted_at', null)->orderBy('branch_name', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function workOrderOptions(int $vehicleId): array
    {
        return $this->db->table('work_orders wo')
            ->select('wo.id, wo.hash_id, wo.garage_section, wo.status, mr.order_number, mr.vehicle_id')
            ->join('maintenance_requests mr', 'mr.id = wo.maintenance_request_id', 'inner')
            ->where('mr.vehicle_id', $vehicleId)->where('mr.deleted_at', null)
            ->whereIn('wo.status', ['assigned', 'ongoing'])->orderBy('wo.id', 'DESC')->get()->getResult();
    }

    /** Final authority must confirm both review gates and link a work order before approval. */
    public function approve(string $hashId, int $userId, array $input): array
    {
        $this->db->transBegin();
        try {
            $request = $this->lockedRequest($hashId);
            if ($request === null) throw new RuntimeException('Tire request was not found.');
            if (! in_array(strtoupper((string) $request->status), [RequestStatus::PENDING_FINAL_APPROVAL, RequestStatus::PENDING_APPROVAL], true)) {
                throw new RuntimeException('Only a request forwarded by the Garage Head can receive a final decision.');
            }
            $inspection = $this->lockedInspection((int) $request->id);
            if ($inspection === null || strtoupper((string) $inspection->status) !== 'VERIFIED') {
                throw new RuntimeException('The verified inspection is missing or has changed.');
            }
            if (empty($request->garage_visit_confirmed) || empty($request->forwarded_at)) {
                throw new RuntimeException('Garage Head physical verification and forwarding are required first.');
            }
            if (! $this->truthy($input['final_visit_confirmed'] ?? false)) throw new RuntimeException('Confirm the physical visit before approving.');
            if (! $this->truthy($input['final_history_reviewed'] ?? false)) throw new RuntimeException('Confirm the tire history review before approving.');

            $source = strtoupper(trim((string) ($input['authorized_source'] ?? '')));
            if (! in_array($source, self::SOURCES, true)) throw new RuntimeException('Select an authorised tire source.');
            if ($source === 'CANNIBALIZE' && ! $this->userInGroup($userId, 'transport_head')) {
                throw new RuntimeException('Cannibalization approval is restricted to the Transport Head.');
            }

            $targetVehicleId = $this->positiveInt($input['target_vehicle_id'] ?? null) ?? (int) $request->vehicle_id;
            $targetPositionId = $this->positiveInt($input['target_position_id'] ?? null) ?? (int) ($request->position_id ?? 0);
            $assetType = $this->validateTarget($targetVehicleId, $targetPositionId, $this->positiveInt($request->tire_id ?? null));
            if ($source === 'RETREAD' && $assetType !== 'trailer') throw new RuntimeException('Retread tires may only be fitted to a trailer.');
            if ($source === 'ROTATE') {
                if ((int) ($inspection->rotation_eligible ?? 0) !== 1) throw new RuntimeException('This inspection is not eligible for rotation.');
                if ($assetType !== 'trailer' || $targetVehicleId === (int) $request->vehicle_id) throw new RuntimeException('Rotation requires an empty position on a different trailer.');
                if (empty($request->tire_id)) throw new RuntimeException('There is no fitted tire available to rotate.');
            }

            $selectedTireId = $this->positiveInt($input['selected_new_tire_id'] ?? $input['selected_tire_id'] ?? null);
            if (in_array($source, ['NEW', 'RETREAD', 'INVENTORY'], true)) {
                if ($selectedTireId === null) throw new RuntimeException('Select an available tire from inventory.');
                $this->validateAvailableTire($selectedTireId, $source, $assetType);
            } elseif ($source === 'ROTATE') {
                $selectedTireId = (int) $request->tire_id;
            } elseif ($source === 'CANNIBALIZE') {
                if ($selectedTireId === null || $selectedTireId === (int) ($request->tire_id ?? 0)) throw new RuntimeException('Select an eligible tire from another vehicle.');
                if (trim((string) ($input['cannibalization_reason'] ?? '')) === '') throw new RuntimeException('Record why the tire is being cannibalized.');
                $sourceOdometer = $this->number($input['source_odometer'] ?? null);
                if ($sourceOdometer === null) throw new RuntimeException('Enter the donor vehicle odometer for the cannibalization record.');
                $donor = $this->activeAssignmentForTire($selectedTireId, true);
                if ($donor === null) throw new RuntimeException('The selected cannibalized tire is not currently assigned.');
                if ((int) $donor->vehicle_id === $targetVehicleId && (int) $donor->position_id === $targetPositionId) throw new RuntimeException('The donor and target positions must be different.');
                $this->db->table('tire_cannibalizations')->insert([
                    'request_id' => (int) $request->id,
                    'tire_id' => $selectedTireId,
                    'source_vehicle_id' => (int) $donor->vehicle_id,
                    'source_position_id' => (int) $donor->position_id,
                    'source_assignment_id' => (int) $donor->id,
                    'target_vehicle_id' => $targetVehicleId,
                    'target_position_id' => $targetPositionId,
                    'source_odometer' => $sourceOdometer,
                    'target_odometer' => $this->number($input['current_odometer'] ?? $inspection->odometer ?? null),
                    'reason' => trim((string) ($input['cannibalization_reason'] ?? '')) ?: 'Approved tire cannibalization',
                    'recorded_by' => $userId,
                    'recorded_at' => date('Y-m-d H:i:s'),
                ]);
            }

            $currentOdometer = $this->number($input['current_odometer'] ?? $inspection->odometer ?? null);
            $previousOdometer = $this->number($input['previous_odometer'] ?? $request->current_odometer ?? null);
            if ($currentOdometer === null || $previousOdometer === null) throw new RuntimeException('Previous and current odometer readings are required for the work order.');
            if ($currentOdometer < $previousOdometer) throw new RuntimeException('Current odometer cannot be less than previous odometer.');
            $workOrder = $this->linkWorkOrder($request, $userId, $input, $previousOdometer, $currentOdometer);

            $now = date('Y-m-d H:i:s');
            $nextStatus = $source === 'PURCHASE' ? RequestStatus::AWAITING_PROCUREMENT : RequestStatus::APPROVED;
            $note = trim((string) ($input['decision_note'] ?? '')) ?: null;
            $this->db->table('tire_requests')->where('id', (int) $request->id)->update([
                'status' => $nextStatus,
                'selected_source' => $source,
                'authorized_source' => $source,
                'selected_new_tire_id' => $selectedTireId,
                'target_vehicle_id' => $targetVehicleId,
                'target_position_id' => $targetPositionId,
                'work_order_id' => $workOrder['work_order_id'],
                'maintenance_request_id' => $workOrder['maintenance_request_id'],
                'final_visit_confirmed' => 1,
                'final_visit_confirmed_by' => $userId,
                'final_visit_confirmed_at' => $now,
                'final_history_reviewed' => 1,
                'final_history_reviewed_by' => $userId,
                'final_history_reviewed_at' => $now,
                'final_decision' => 'APPROVED',
                'final_decision_by' => $userId,
                'final_decision_at' => $now,
                'final_decision_reason' => $note,
                'approved_by' => $userId,
                'approved_at' => $now,
                'decision_reason' => $note,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
            $this->db->table('tire_inspections')->where('id', (int) $inspection->id)->update([
                'status' => 'APPROVED',
                'approved_by' => $userId,
                'approved_at' => $now,
                'physical_visit_confirmed' => 1,
                'physical_visit_at' => $now,
                'authorized_source' => $source,
                'selected_tire_id' => $selectedTireId,
                'decision_reason' => $note,
                'decision_note' => $note,
                'requires_transport_head' => $source === 'CANNIBALIZE' ? 1 : 0,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
            $this->insertRequestActivity((int) $request->id, 'FINAL_APPROVED', $userId, $note ?? 'Approved source: ' . $source, (string) $request->status, $nextStatus);
            $this->db->transCommit();
            $this->writeAudit((int) $request->id, 'FINAL_APPROVE', ['status' => $request->status], ['status' => $nextStatus, 'source' => $source, 'work_order_id' => $workOrder['work_order_id']], $userId);
            return ['success' => true, 'status' => $nextStatus];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Tire final approval failed: {message}', ['message' => $exception->getMessage()]);
            return ['success' => false, 'errors' => [$exception->getMessage()]];
        }
    }

    public function reject(string $hashId, int $userId, string $reason): array
    {
        $reason = trim($reason);
        if (mb_strlen($reason) < 10) return ['success' => false, 'errors' => ['A rejection reason is required (minimum 10 characters).']];
        $this->db->transBegin();
        try {
            $request = $this->lockedRequest($hashId);
            if ($request === null) throw new RuntimeException('Tire request was not found.');
            if (! in_array(strtoupper((string) $request->status), [RequestStatus::PENDING_FINAL_APPROVAL, RequestStatus::PENDING_APPROVAL], true)) throw new RuntimeException('Only a forwarded request can be rejected here.');
            $inspection = $this->lockedInspection((int) $request->id);
            if ($inspection === null || strtoupper((string) $inspection->status) !== 'VERIFIED') throw new RuntimeException('The verified inspection is missing or has changed.');
            $now = date('Y-m-d H:i:s');
            $this->db->table('tire_requests')->where('id', (int) $request->id)->update([
                'status' => RequestStatus::REJECTED,
                'final_decision' => 'REJECTED',
                'final_decision_by' => $userId,
                'final_decision_at' => $now,
                'final_decision_reason' => $reason,
                'decision_reason' => $reason,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
            $this->db->table('tire_inspections')->where('id', (int) $inspection->id)->update([
                'status' => 'REJECTED', 'rejected_by' => $userId, 'rejected_at' => $now,
                'decision_reason' => $reason, 'decision_note' => $reason, 'updated_by' => $userId, 'updated_at' => $now,
            ]);
            $this->insertRequestActivity((int) $request->id, 'FINAL_REJECTED', $userId, $reason, (string) $request->status, RequestStatus::REJECTED);
            $this->db->transCommit();
            $this->writeAudit((int) $request->id, 'FINAL_REJECT', ['status' => $request->status], ['status' => RequestStatus::REJECTED, 'reason' => $reason], $userId);
            return ['success' => true];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            return ['success' => false, 'errors' => [$exception->getMessage()]];
        }
    }

    /** Execute an approved source and its disposition in one InnoDB transaction. */
    public function execute(string $hashId, int $userId, array $input): array
    {
        $this->assignments->setCallerOwnsTransaction(true);
        $this->db->transBegin();
        try {
            $request = $this->lockedRequest($hashId);
            if ($request === null) throw new RuntimeException('Tire request was not found.');
            if (strtoupper((string) $request->status) !== RequestStatus::APPROVED) throw new RuntimeException('Only a finally approved tire request can be executed.');
            if (strtoupper((string) $request->authorized_source) === 'PURCHASE') throw new RuntimeException('This request is awaiting procurement and cannot be executed yet.');
            $inspection = $this->lockedInspection((int) $request->id);
            if ($inspection === null || strtoupper((string) $inspection->status) !== 'APPROVED') throw new RuntimeException('The approved inspection is missing or has changed.');

            $source = strtoupper((string) $request->authorized_source);
            $this->lockExecutionRows($request, $source);
            $now = date('Y-m-d H:i:s');
            $this->db->table('tire_requests')->where('id', (int) $request->id)->update([
                'status' => RequestStatus::IN_PROGRESS, 'execution_started_by' => $userId,
                'execution_started_at' => $now, 'updated_by' => $userId, 'updated_at' => $now,
            ]);
            $this->setWorkOrderState((int) $request->work_order_id, (int) $request->maintenance_request_id, 'ongoing');

            if ($source !== 'REPAIR') {
                $removedDate = $this->validDate($input['removed_date'] ?? null);
                $installedDate = $this->validDate($input['installed_date'] ?? null);
                if ($removedDate === null || $installedDate === null) throw new RuntimeException('Removal and installation dates are required.');
                $removedOdometer = $this->number($input['removed_odometer'] ?? null);
                $installedOdometer = $this->number($input['installed_odometer'] ?? null);
                if ($installedOdometer === null) throw new RuntimeException('Installed odometer is required.');

                $targetVehicleId = (int) ($request->target_vehicle_id ?: $request->vehicle_id);
                $targetPositionId = (int) ($request->target_position_id ?: $request->position_id);
                $oldAssignment = ! empty($request->tire_id) ? $this->activeAssignmentForTire((int) $request->tire_id, true) : null;
                if (! empty($request->tire_id) && $oldAssignment === null) throw new RuntimeException('The tire recorded on the request is no longer actively assigned. Reconcile the tire assignment before execution.');
                $dispositionId = null;
                if ($oldAssignment !== null && $source !== 'ROTATE') {
                    $condition = strtoupper(trim((string) ($input['condition_after_removal'] ?? '')));
                    $destination = strtoupper(trim((string) ($input['disposition'] ?? '')));
                    $dispositionId = $this->removeAndRecordDisposition($request, $oldAssignment, $userId, $removedDate, $removedOdometer, $condition, $destination, $input);
                } elseif ($oldAssignment !== null && $source === 'ROTATE') {
                    $dispositionId = $this->removeAndRecordDisposition($request, $oldAssignment, $userId, $removedDate, $removedOdometer, 'USED_USABLE', 'ROTATED', $input);
                }

                $newTireId = (int) ($request->selected_new_tire_id ?? 0);
                if ($source === 'CANNIBALIZE') {
                    $newTireId = (int) ($request->selected_new_tire_id ?? 0);
                    $donorAssignment = $this->activeAssignmentForTire($newTireId, true);
                    if ($donorAssignment === null) throw new RuntimeException('The cannibalized tire is no longer assigned to its recorded source position.');
                    $sourceOdometer = $this->number($input['source_odometer'] ?? null);
                    if ($sourceOdometer === null) throw new RuntimeException('Source vehicle odometer is required for cannibalization.');
                    $donorRemoval = $this->assignments->removeTire((string) $donorAssignment->hash_id, [
                        'removed_date' => $removedDate,
                        'removed_odometer' => $sourceOdometer,
                        'removal_reason' => 'Tire cannibalized for request ' . $request->request_number,
                        'condition_after_removal' => 'USED_USABLE',
                        'remarks' => trim((string) ($input['cannibalization_reason'] ?? '')),
                    ], $userId);
                    if (! $donorRemoval['success']) throw new RuntimeException(implode(' ', $donorRemoval['errors'] ?? ['Cannibalized tire could not be removed.']));
                    $this->db->table('tire_assignments')->where('id', (int) $donorAssignment->id)->update(['request_id' => (int) $request->id]);
                    $this->insertDisposition((int) $request->id, $newTireId, (int) $donorAssignment->id, 'USED_USABLE', 'CANNIBALIZED', null, $input, $userId);
                } elseif ($source === 'ROTATE') {
                    $newTireId = (int) ($request->tire_id ?? 0);
                }

                if ($newTireId < 1) throw new RuntimeException('The approved source does not identify a tire to install.');
                if ($this->db->table('tires')->where('id', $newTireId)->where('is_active', 1)->where('deleted_at', null)->countAllResults() !== 1) {
                    throw new RuntimeException('The selected tire is no longer active.');
                }
                $driverId = $this->positiveInt($input['employee_id'] ?? $input['driver_employee_id'] ?? null);
                if ($driverId === null) {
                    $resolved = $this->assignments->resolveDriverForVehicle($targetVehicleId);
                    $driverId = isset($resolved['selected']['employee_id']) ? (int) $resolved['selected']['employee_id'] : null;
                }
                $assigned = $this->assignments->assignTire([
                    'vehicle_id' => $targetVehicleId,
                    'position_id' => $targetPositionId,
                    'installed_date' => $installedDate,
                    'installed_odometer' => $installedOdometer,
                    'assignment_reason' => 'Executed approved tire request ' . $request->request_number,
                    'employee_id' => $driverId,
                    'pressure_at_install' => $input['pressure_at_install'] ?? null,
                    'tread_at_install' => $input['tread_at_install'] ?? null,
                    'axle_mismatch_ack' => $input['axle_mismatch_ack'] ?? '0',
                    'request_id' => (int) $request->id,
                    'work_order_id' => (int) $request->work_order_id,
                    'remarks' => trim((string) ($input['execution_note'] ?? '')),
                ], $userId, false, $newTireId);
                if (! $assigned['success']) throw new RuntimeException(implode(' ', $assigned['errors'] ?? ['The new tire could not be assigned.']));
                if (! empty($assigned['requires_ack']) && empty($input['axle_mismatch_ack'])) throw new RuntimeException('Confirm the tire and axle suitability acknowledgement before execution.');

                if ($dispositionId !== null) $this->db->table('tire_requests')->where('id', (int) $request->id)->update(['disposition_id' => $dispositionId]);
            }

            $this->setWorkOrderState((int) $request->work_order_id, (int) $request->maintenance_request_id, 'completed');
            $this->db->table('tire_work_order_details')->where('request_id', (int) $request->id)->update([
                'status' => 'COMPLETED', 'current_odometer' => $this->number($input['installed_odometer'] ?? $input['current_odometer'] ?? null),
                'updated_by' => $userId, 'updated_at' => $now,
            ]);
            $this->db->table('tire_requests')->where('id', (int) $request->id)->update([
                'status' => RequestStatus::COMPLETED, 'executed_by' => $userId, 'executed_at' => $now,
                'completed_at' => $now, 'completed_by' => $userId, 'updated_by' => $userId, 'updated_at' => $now,
            ]);
            $this->insertRequestActivity((int) $request->id, 'TIRE_CHANGE_EXECUTED', $userId, trim((string) ($input['execution_note'] ?? 'Tire change executed.')), RequestStatus::IN_PROGRESS, RequestStatus::COMPLETED);
            if (! $this->db->transStatus() || ! $this->db->transCommit()) throw new RuntimeException('Tire execution could not be committed.');
            $this->assignments->setCallerOwnsTransaction(false);
            $this->assignments->flushPendingAudits();
            $this->writeAudit((int) $request->id, 'EXECUTE', ['status' => RequestStatus::APPROVED], ['status' => RequestStatus::COMPLETED, 'source' => $source], $userId);
            return ['success' => true];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            $this->assignments->discardPendingAudits();
            $this->assignments->setCallerOwnsTransaction(false);
            log_message('error', 'Tire request execution failed: {message}', ['message' => $exception->getMessage()]);
            return ['success' => false, 'errors' => [$exception->getMessage()]];
        }
    }

    private function queueBuilder(): object
    {
        return $this->db->table('tire_requests tr')
            ->select("tr.*, v.plate_number, v.vehicle_type, p.position_code, t.serial_no, ti.status AS inspection_status, ti.safety_fail, ti.system_recommendation, ti.inspector_finding, ti.inspection_date, ti.odometer AS inspection_odometer, ti.rotation_eligible, ti.asset_type, target_vehicle.plate_number AS target_plate, target_position.position_code AS target_position_code, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, ''))), ''), u.username, 'Unknown') AS inspector_name, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(fw.first_name, ''), ' ', COALESCE(fw.last_name, ''))), ''), fw.username, 'Garage Head') AS forwarded_by_name, wo.status AS work_order_status", false)
            ->join('vehicles v', 'v.id = tr.vehicle_id', 'left')
            ->join('tire_positions p', 'p.id = tr.position_id', 'left')
            ->join('vehicles target_vehicle', 'target_vehicle.id = tr.target_vehicle_id', 'left')
            ->join('tire_positions target_position', 'target_position.id = tr.target_position_id', 'left')
            ->join('tires t', 't.id = tr.tire_id', 'left')
            ->join('tire_inspections ti', 'ti.id = (SELECT MAX(ti_latest.id) FROM tire_inspections ti_latest WHERE ti_latest.request_id = tr.id AND ti_latest.deleted_at IS NULL)', 'left', false)
            ->join('users u', 'u.id = ti.inspector_user_id', 'left')
            ->join('users fw', 'fw.id = tr.forwarded_by', 'left')
            ->join('work_orders wo', 'wo.id = tr.work_order_id', 'left');
    }

    private function applyQueueFilters(object $builder, array $filters): void
    {
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $builder->groupStart()->like('tr.request_number', $search)->orLike('v.plate_number', $search)->orLike('t.serial_no', $search)->orLike('p.position_code', $search)->groupEnd();
        }
        if (! empty($filters['safety_fail']) && $filters['safety_fail'] === '1') $builder->where('ti.safety_fail', 1);
    }

    private function lockedRequest(string $hashId): ?object
    {
        return $this->db->query('SELECT * FROM tire_requests WHERE hash_id = ? AND deleted_at IS NULL FOR UPDATE', [$hashId])->getRow();
    }

    private function lockedInspection(int $requestId): ?object
    {
        return $this->db->query('SELECT * FROM tire_inspections WHERE request_id = ? AND deleted_at IS NULL ORDER BY id DESC LIMIT 1 FOR UPDATE', [$requestId])->getRow();
    }

    private function validateTarget(int $vehicleId, int $positionId, ?int $allowedOccupiedTireId = null): string
    {
        $vehicle = $this->db->query('SELECT * FROM vehicles WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [$vehicleId])->getRow();
        $position = $this->db->query('SELECT * FROM tire_positions WHERE id = ? AND is_active = 1 AND deleted_at IS NULL FOR UPDATE', [$positionId])->getRow();
        if ($vehicle === null || $position === null) throw new RuntimeException('Select an active vehicle and tire position.');
        $assetType = TireMasterValues::VEHICLE_ASSET_TYPES[(string) $vehicle->vehicle_type] ?? null;
        if ($assetType === null || strtolower((string) $position->asset_type) !== $assetType) throw new RuntimeException('The selected position does not belong to the selected vehicle type.');
        $occupied = $this->db->table('tire_assignments')->select('tire_id')->where('vehicle_id', $vehicleId)->where('position_id', $positionId)->where('status', 'ACTIVE')->where('deleted_at', null)->get(1)->getRow();
        if ($occupied !== null && ($allowedOccupiedTireId === null || (int) $occupied->tire_id !== $allowedOccupiedTireId)) throw new RuntimeException('The target tire position is already occupied.');
        return $assetType;
    }

    private function validateAvailableTire(int $tireId, string $source, string $assetType): void
    {
        $tire = $this->db->query('SELECT * FROM tires WHERE id = ? AND is_active = 1 AND deleted_at IS NULL FOR UPDATE', [$tireId])->getRow();
        if ($tire === null || ! in_array(strtoupper((string) $tire->lifecycle_status), TireMasterValues::ASSIGNABLE_STATUSES, true) || in_array(strtoupper((string) $tire->condition_status), ['SCRAP', 'REPAIRABLE'], true)) {
            throw new RuntimeException('The selected tire is not available for assignment.');
        }
        if ($this->activeAssignmentForTire($tireId, true) !== null) throw new RuntimeException('The selected tire is already assigned to a vehicle.');
        if ($source === 'NEW' && strtoupper((string) $tire->condition_status) !== 'NEW') throw new RuntimeException('Choose a new tire for the NEW source.');
        if ($assetType === 'truck') {
            $longStorage = $this->assignments->validateLongStoredRule($tire, 'truck');
            if (! empty($longStorage['errors'])) throw new RuntimeException(implode(' ', $longStorage['errors']));
        }
    }

    private function activeAssignmentForTire(int $tireId, bool $forUpdate): ?object
    {
        $sql = 'SELECT * FROM tire_assignments WHERE tire_id = ? AND status = \'ACTIVE\' AND deleted_at IS NULL ORDER BY id DESC LIMIT 1';
        if ($forUpdate) $sql .= ' FOR UPDATE';
        return $this->db->query($sql, [$tireId])->getRow();
    }

    /** Acquire all execution locks in tire -> vehicle -> position order. */
    private function lockExecutionRows(object $request, string $source): void
    {
        $tireIds = array_values(array_unique(array_filter([
            $this->positiveInt($request->tire_id ?? null),
            $this->positiveInt($request->selected_new_tire_id ?? null),
        ])));
        sort($tireIds, SORT_NUMERIC);
        $activeAssignments = [];
        if ($tireIds !== []) {
            $activeAssignments = $this->db->table('tire_assignments')->whereIn('tire_id', $tireIds)->where('status', 'ACTIVE')->where('deleted_at', null)->get()->getResult();
            $this->db->query('SELECT id FROM tires WHERE id IN (' . implode(',', $tireIds) . ') ORDER BY id FOR UPDATE');
        }
        $vehicleIds = array_values(array_unique(array_filter([
            $this->positiveInt($request->vehicle_id ?? null),
            $this->positiveInt($request->target_vehicle_id ?? null),
            ...array_map(static fn (object $row): ?int => isset($row->vehicle_id) ? (int) $row->vehicle_id : null, $activeAssignments),
        ])));
        sort($vehicleIds, SORT_NUMERIC);
        if ($vehicleIds !== []) $this->db->query('SELECT id FROM vehicles WHERE id IN (' . implode(',', $vehicleIds) . ') ORDER BY id FOR UPDATE');
        $positionIds = array_values(array_unique(array_filter([
            $this->positiveInt($request->position_id ?? null),
            $this->positiveInt($request->target_position_id ?? null),
            ...array_map(static fn (object $row): ?int => isset($row->position_id) ? (int) $row->position_id : null, $activeAssignments),
        ])));
        sort($positionIds, SORT_NUMERIC);
        if ($positionIds !== []) $this->db->query('SELECT id FROM tire_positions WHERE id IN (' . implode(',', $positionIds) . ') ORDER BY id FOR UPDATE');
    }

    private function linkWorkOrder(object $request, int $userId, array $input, float $previous, float $current): array
    {
        $existingId = $this->positiveInt($input['work_order_id'] ?? null);
        $now = date('Y-m-d H:i:s');
        if ($existingId !== null) {
            $workOrder = $this->db->query('SELECT wo.*, mr.vehicle_id, mr.id AS linked_maintenance_request_id FROM work_orders wo JOIN maintenance_requests mr ON mr.id = wo.maintenance_request_id WHERE wo.id = ? FOR UPDATE', [$existingId])->getRow();
            if ($workOrder === null || (int) $workOrder->vehicle_id !== (int) $request->vehicle_id || ! in_array((string) $workOrder->status, ['assigned', 'ongoing'], true)) {
                throw new RuntimeException('Choose an active work order linked to this request vehicle, or create a new one.');
            }
            $workOrderId = (int) $workOrder->id;
            $maintenanceId = (int) $workOrder->linked_maintenance_request_id;
            $mechanicId = (int) $workOrder->assigned_mechanic_id;
            $garageSection = (string) $workOrder->garage_section;
        } else {
            $mechanicId = $this->positiveInt($input['assigned_mechanic_id'] ?? null);
            $garageSection = trim((string) ($input['garage_section'] ?? ''));
            if ($mechanicId === null) throw new RuntimeException('Choose the mechanic assigned to the tire work order.');
            if ($garageSection === '') throw new RuntimeException('Garage section is required for the work order.');
            if ($this->db->table('employees')->where('id', $mechanicId)->where('employment_status', 'active')->where('deleted_at', null)->countAllResults() !== 1) throw new RuntimeException('The selected mechanic is not an active employee.');
            $year = date('Y');
            $orderNumber = $this->nextNumber('tire_work_orders', 'TWO', $year);
            $maintenanceId = $this->insertRow('maintenance_requests', [
                'hash_id' => bin2hex(random_bytes(24)),
                'order_number' => $orderNumber,
                'vehicle_id' => (int) $request->vehicle_id,
                'reported_by' => $userId,
                'requested_date' => $now,
                'type' => 'Tire change',
                'severity' => strtoupper((string) ($request->priority ?? 'normal')),
                'problem_description' => 'Work order linked to tire request ' . (string) $request->request_number,
                'status' => 'requested',
                'assigned_mechanic' => $mechanicId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $workOrderId = $this->insertRow('work_orders', [
                'hash_id' => bin2hex(random_bytes(24)),
                'maintenance_request_id' => $maintenanceId,
                'assigned_mechanic_id' => $mechanicId,
                'garage_section' => $garageSection,
                'status' => 'assigned',
                'remarks' => 'Tire request ' . (string) $request->request_number,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $details = [
            'request_id' => (int) $request->id,
            'work_order_id' => $workOrderId,
            'maintenance_request_id' => $maintenanceId,
            'work_order_number' => (string) ($this->db->table('maintenance_requests')->select('order_number')->where('id', $maintenanceId)->get(1)->getRow()->order_number ?? ''),
            'garage_section' => $garageSection,
            'assigned_mechanic_id' => $mechanicId,
            'previous_odometer' => $previous,
            'current_odometer' => $current,
            'status' => 'LINKED',
            'notes' => trim((string) ($input['work_order_notes'] ?? '')) ?: null,
            'updated_by' => $userId,
            'updated_at' => $now,
        ];
        $exists = $this->db->table('tire_work_order_details')->where('request_id', (int) $request->id)->get(1)->getRow();
        if ($exists === null) {
            $details['created_by'] = $userId;
            $details['created_at'] = $now;
            $this->db->table('tire_work_order_details')->insert($details);
        } else {
            $this->db->table('tire_work_order_details')->where('id', (int) $exists->id)->update($details);
        }
        return ['work_order_id' => $workOrderId, 'maintenance_request_id' => $maintenanceId];
    }

    private function removeAndRecordDisposition(object $request, object $assignment, int $userId, string $removedDate, ?float $removedOdometer, string $condition, string $destination, array $input): int
    {
        if (! in_array($condition, TireMasterValues::CONDITION_STATUSES, true)) throw new RuntimeException('Select the condition of the removed tire.');
        if (! in_array($destination, self::DISPOSITIONS, true)) throw new RuntimeException('Select where the removed tire will go.');
        if (in_array($destination, ['STORE', 'REPAIR'], true) && $this->positiveInt($input['service_location_id'] ?? null) === null) throw new RuntimeException('Choose the service or storage location for this disposition.');
        if ($destination === 'DISCARDED' && trim((string) ($input['disposition_notes'] ?? '')) === '') throw new RuntimeException('Add a note for the discarded tire disposition.');
        if ($assignment->vehicle_id !== null && $removedOdometer === null) throw new RuntimeException('Removed odometer is required for the mounted tire.');

        $result = $this->assignments->removeTire((string) $assignment->hash_id, [
            'removed_date' => $removedDate,
            'removed_odometer' => $removedOdometer,
            'removal_reason' => trim((string) ($input['removal_reason'] ?? '')) ?: 'Approved tire change request ' . (string) $request->request_number,
            'condition_after_removal' => $condition,
            'pressure_at_removal' => $input['pressure_at_removal'] ?? null,
            'tread_at_removal' => $input['tread_at_removal'] ?? null,
            'remarks' => trim((string) ($input['disposition_notes'] ?? '')),
        ], $userId);
        if (! $result['success']) throw new RuntimeException(implode(' ', $result['errors'] ?? ['The current tire could not be removed.']));
        $this->db->table('tire_assignments')->where('id', (int) $assignment->id)->update(['request_id' => (int) $request->id]);
        return $this->insertDisposition((int) $request->id, (int) $assignment->tire_id, (int) $assignment->id, $condition, $destination, $this->positiveInt($input['service_location_id'] ?? null), $input, $userId);
    }

    private function insertDisposition(int $requestId, int $tireId, ?int $assignmentId, string $condition, string $destination, ?int $locationId, array $input, int $userId): int
    {
        $this->db->table('tire_dispositions')->insert([
            'request_id' => $requestId,
            'tire_id' => $tireId,
            'assignment_id' => $assignmentId,
            'condition_after_removal' => $condition,
            'destination' => $destination,
            'service_location_id' => $locationId,
            'reference_number' => trim((string) ($input['disposition_reference'] ?? '')) ?: null,
            'notes' => trim((string) ($input['disposition_notes'] ?? '')) ?: null,
            'recorded_by' => $userId,
            'recorded_at' => date('Y-m-d H:i:s'),
        ]);
        return (int) $this->db->insertID();
    }

    private function setWorkOrderState(int $workOrderId, int $maintenanceId, string $status): void
    {
        $now = date('Y-m-d H:i:s');
        if ($workOrderId > 0) {
            $changes = ['status' => $status, 'updated_at' => $now];
            if ($status === 'completed') $changes['actual_completion_date'] = $now;
            $this->db->table('work_orders')->where('id', $workOrderId)->update($changes);
        }
        if ($maintenanceId > 0) {
            $changes = ['status' => $status === 'ongoing' ? 'in_progress' : $status, 'updated_at' => $now];
            if ($status === 'completed') $changes['end_date'] = $now;
            $this->db->table('maintenance_requests')->where('id', $maintenanceId)->update($changes);
        }
    }

    private function nextNumber(string $type, string $prefix, string $year): string
    {
        $row = $this->db->query('SELECT id, last_number FROM inventory_number_tracker WHERE type = ? AND year = ? FOR UPDATE', [$type, $year])->getRow();
        if ($row === null) {
            $this->db->query('INSERT IGNORE INTO inventory_number_tracker (type, year, last_number) VALUES (?, ?, 0)', [$type, $year]);
            $row = $this->db->query('SELECT id, last_number FROM inventory_number_tracker WHERE type = ? AND year = ? FOR UPDATE', [$type, $year])->getRow();
        }
        if ($row === null) throw new RuntimeException('The work-order number counter could not be locked.');
        $next = (int) $row->last_number + 1;
        $number = sprintf('%s-%s-%05d', $prefix, $year, $next);
        $this->db->table('inventory_number_tracker')->where('id', (int) $row->id)->update(['last_number' => $next]);
        return $number;
    }

    private function insertRow(string $table, array $values): int
    {
        $this->db->table($table)->insert($values);
        $id = (int) $this->db->insertID();
        if ($id < 1) throw new RuntimeException('The linked work order could not be created.');
        return $id;
    }

    private function insertRequestActivity(int $requestId, string $action, int $userId, string $comment, ?string $old = null, ?string $new = null): void
    {
        $this->db->table('tire_request_activity')->insert([
            'request_id' => $requestId, 'action_type' => $action,
            'field_changed' => $old === null && $new === null ? null : 'status',
            'old_value' => $old, 'new_value' => $new, 'comment' => $comment,
            'created_by' => $userId, 'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function writeAudit(int $requestId, string $action, array $old, array $new, int $userId): void
    {
        if (! $this->db->tableExists('audit_logs')) return;
        try {
            $ip = null;
            try { $ip = service('request')->getIPAddress(); } catch (Throwable) { }
            $this->db->table('audit_logs')->insert([
                'entity_type' => 'TireRequest', 'entity_id' => $requestId,
                'action' => mb_substr($action, 0, 20),
                'old_values' => json_encode($old, JSON_UNESCAPED_SLASHES),
                'new_values' => json_encode($new, JSON_UNESCAPED_SLASHES),
                'user_id' => $userId, 'ip_address' => $ip, 'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (Throwable $exception) {
            log_message('error', 'Tire workflow audit failed after commit: {message}', ['message' => $exception->getMessage()]);
        }
    }

    private function userInGroup(int $userId, string $group): bool
    {
        if (! $this->db->tableExists('auth_groups_users')) return false;
        return $this->db->table('auth_groups_users')->where('user_id', $userId)->where('group', $group)->countAllResults() > 0;
    }

    private function positiveInt(mixed $value): ?int
    {
        return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
    }

    private function number(mixed $value): ?float
    {
        $raw = trim((string) ($value ?? ''));
        return $raw !== '' && is_numeric($raw) && (float) $raw >= 0 ? round((float) $raw, 2) : null;
    }

    private function validDate(mixed $value): ?string
    {
        $raw = trim((string) ($value ?? ''));
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $raw);
        if (! $date || $date->format('Y-m-d') !== $raw || $raw > date('Y-m-d')) return null;
        return $raw;
    }

    private function truthy(mixed $value): bool
    {
        return in_array($value, [true, 1, '1', 'on', 'yes'], true);
    }
}
