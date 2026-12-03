<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Constants\TireRequestPermissions as P;
use App\Modules\Tire\Constants\TireRequestStatus as S;
use App\Modules\Tire\Models\TireRequestsModel;
use CodeIgniter\Database\BaseConnection;
use DateTimeImmutable;
use Throwable;

/** Driver-facing request workflow; all writes are committed before audit_logs are touched. */
final class TireRequestService
{
    private BaseConnection $db;
    private TireAccessService $access;
    private TireAssignmentService $assignments;
    private TireRequestsModel $model;

    private const REQUEST_TYPES = ['CHANGE_TIRE', 'NEW_TIRE', 'REPAIR', 'ROTATE'];
    private const PRIORITIES = ['LOW', 'MEDIUM', 'HIGH', 'EMERGENCY'];
    private const SYMPTOMS = ['Low pressure', 'Worn tread', 'Cut or crack', 'Bulge', 'Puncture', 'Vibration', 'Flat', 'Other'];

    public function __construct(?BaseConnection $db = null, ?TireAccessService $access = null, ?TireAssignmentService $assignments = null, ?TireRequestsModel $model = null)
    {
        $this->db = $db ?? db_connect();
        $this->access = $access ?? new TireAccessService($this->db);
        $this->assignments = $assignments ?? new TireAssignmentService();
        $this->model = $model ?? model(TireRequestsModel::class);
        $this->model->useConnection($this->db);
    }

    /** @return array{total: int, open: int, approved: int, completed: int, rejected: int} */
    public function summary(int $userId): array
    {
        $rows = $this->model->getSummaryRows($this->access->requestScopeData($userId));
        $counts = ['total' => 0, 'open' => 0, 'approved' => 0, 'completed' => 0, 'rejected' => 0];
        foreach ($rows as $row) {
            $status = strtoupper((string) $row->status);
            $count = (int) $row->total;
            $counts['total'] += $count;
            if (in_array($status, S::SUMMARY_OPEN, true)) $counts['open'] += $count;
            if ($status === S::APPROVED) $counts['approved'] += $count;
            if ($status === S::COMPLETED) $counts['completed'] += $count;
            if (in_array($status, [S::REJECTED, S::CANCELLED], true)) $counts['rejected'] += $count;
        }

        return $counts;
    }

    /** @return list<object> */
    public function listForUser(int $userId, array $filters = []): array
    {
        $queryFilters = $filters;
        if (ctype_digit((string) ($filters['vehicle_id'] ?? '')) && $this->access->canSelectVehicle($userId, (int) $filters['vehicle_id'])) {
            $queryFilters['vehicle_id'] = (int) $filters['vehicle_id'];
        } else {
            unset($queryFilters['vehicle_id']);
        }
        $queryFilters['date_from'] = $this->validDate((string) ($filters['date_from'] ?? ''));
        $queryFilters['date_to'] = $this->validDate((string) ($filters['date_to'] ?? ''));

        return $this->model->getListRows(
            $this->access->requestScopeData($userId),
            $queryFilters,
            self::REQUEST_TYPES,
            [S::PENDING, S::SUBMITTED, 'REQUESTED'],
            S::OPEN,
            S::TERMINAL,
            S::DRAFT
        );
    }

    /** @return list<object> Requests visible to tire inspectors, pending first by default. */
    public function inspectionQueue(int $userId, array $filters = []): array
    {
        if (! $this->access->canInspectRequests($userId)) return [];

        $status = strtoupper(trim((string) ($filters['status'] ?? S::PENDING)));
        if (! in_array($status, array_merge(S::OPEN, S::TERMINAL, ['REQUESTED', 'ALL']), true)) {
            $status = S::PENDING;
        }
        if ($status === 'ALL') {
            $filters['status'] = 'ALL';
        } elseif ($status === S::DRAFT) {
            return [];
        } else {
            $filters['status'] = in_array($status, [S::SUBMITTED, 'REQUESTED'], true) ? S::PENDING : ($status === '' ? S::PENDING : $status);
        }

        return $this->listForUser($userId, $filters);
    }

    /** @return array{pending: int, urgent: int, inspected: int, total: int} */
    public function inspectionQueueSummary(): array
    {
        $pendingStatuses = [S::PENDING, S::SUBMITTED, 'REQUESTED'];
        return $this->model->getInspectionQueueSummary($pendingStatuses, S::INSPECTED, S::DRAFT);
    }

    public function findForUser(string $hashId, int $userId): ?object
    {
        return $this->model->findForUser($hashId, $this->access->requestScopeData($userId));
    }

    /** Request detail for a caller already authorised to review final tire decisions. */
    public function findForFinalReview(string $hashId): ?object
    {
        return $this->model->findForFinalReview($hashId, [S::PENDING_FINAL_APPROVAL, S::AWAITING_PROCUREMENT, S::APPROVED, S::IN_PROGRESS, S::COMPLETED, S::REJECTED]);
    }

    /** A page view uses the same vehicle-card service query as Tire Assignment. */
    public function vehicleCard(int $vehicleId, int $userId): ?array
    {
        if (! $this->access->canSelectVehicle($userId, $vehicleId)) return null;

        return $this->assignments->vehicleCard($vehicleId);
    }

    /** @return list<array<string, mixed>> */
    public function positionsForVehicle(int $vehicleId, string $requestType, int $userId, ?int $exceptRequestId = null): array
    {
        $requestType = strtoupper($requestType);
        if (! in_array($requestType, self::REQUEST_TYPES, true) || ! $this->access->canSelectVehicle($userId, $vehicleId)) return [];

        $card = $this->assignments->vehicleCard($vehicleId);
        if ($card === null) return [];

        $positions = [];
        foreach ($card['positions'] as $position) {
            $payload = $this->positionPayload($position, $requestType, $vehicleId, $exceptRequestId);
            if ($requestType === 'NEW_TIRE' ? ! $payload['occupied'] : $payload['occupied']) {
                $positions[] = $payload;
            }
        }

        if ($requestType === 'NEW_TIRE') {
            $vehicle = $card['vehicle'];
            $spareCode = in_array((string) $vehicle->vehicle_type, ['power', 'longbase_truck'], true) ? 'SPARE-TRUCK' : 'SPARE-TRAILER';
            $spare = $this->model->findActiveSparePosition($spareCode);
            if ($spare !== null) {
                $assignment = $this->model->findActiveAssignmentAtPosition((int) $spare->id);
                $position = (object) [
                    'id' => (int) $spare->id,
                    'position_code' => (string) $spare->position_code,
                    'asset_type' => 'spare',
                    'axle_type' => 'spare',
                    'side' => null,
                    'is_occupied' => $assignment !== null,
                    'tire_id' => $assignment === null ? null : (int) $assignment->tire_id,
                    'assignment_id' => $assignment === null ? null : (int) $assignment->id,
                    'assignment' => $assignment === null ? null : $this->assignments->currentAssignment((int) $assignment->tire_id),
                    'segment_km' => 0,
                    'total_life_km' => 0,
                ];
                $payload = $this->positionPayload($position, $requestType, $vehicleId, $exceptRequestId);
                if (! $payload['occupied']) {
                    $positions[] = $payload;
                }
            }
        }

        return $positions;
    }

    /** @return array<string, mixed>|null */
    public function historyPreview(int $vehicleId, int $positionId, mixed $odometer, int $userId): ?array
    {
        $position = $this->positionForVehicle($vehicleId, $positionId, $userId);
        if ($position === null) return null;

        $vehicle = $this->vehicleById($vehicleId);
        if ($vehicle === null) return null;
        $odo = is_numeric($odometer) ? (float) $odometer : (float) ($vehicle->current_odometer ?? 0);

        return $this->buildSnapshot($position, $odo);
    }

    /** Internal integration hook for requests created from an already-authorized daily check. */
    public function snapshotFromVehiclePosition(int $vehicleId, int $positionId, float $odometer): ?array
    {
        $card = $this->assignments->vehicleCard($vehicleId);
        if ($card === null) return null;
        foreach ($card['positions'] as $position) {
            if ((int) $position->id === $positionId) return $this->buildSnapshot($position, $odometer);
        }
        return null;
    }

    /** @return array{open: bool, request_number: ?string, message: ?string} */
    public function checkOpenRequest(int $vehicleId, int $positionId, int $userId, ?int $exceptRequestId = null): array
    {
        $position = $this->positionForVehicle($vehicleId, $positionId, $userId);
        if ($position === null) return ['open' => false, 'request_number' => null, 'message' => 'Selected position does not belong to this vehicle type.'];
        $request = $this->openRequestFor($vehicleId, $positionId, $exceptRequestId);
        return [
            'open' => $request !== null,
            'request_number' => $request === null ? null : (string) ($request->request_number ?: 'Draft'),
            'message' => $request === null ? null : $this->openMessage($request, $position),
        ];
    }

    /** @return array{success: bool, hash_id?: string, request_number?: ?string, errors?: list<string>} */
    public function create(array $input, int $userId, ?string $photoPath = null): array
    {
        if (! $this->access->canAccessTireModule($userId) || ! $this->access->hasPermission($userId, P::CREATE)) {
            return ['success' => false, 'errors' => ['You are not authorized to create tire requests.']];
        }

        $validated = $this->validateForm($input, $userId);
        if ($validated['errors'] !== []) return ['success' => false, 'errors' => $validated['errors']];

        $this->db->transBegin();
        try {
            $vehicle = $this->lockedVehicle((int) $validated['data']['vehicle_id']);
            if ($vehicle === null) return $this->rollback(['This vehicle is not assigned to you.']);
            $odometerError = $this->lockedOdometerError($vehicle, (float) $validated['data']['current_odometer']);
            if ($odometerError !== null) return $this->rollback([$odometerError]);
            $position = $this->positionForVehicle((int) $vehicle->id, (int) $validated['data']['position_id'], $userId);
            if ($position === null) return $this->rollback(['Selected position does not belong to this vehicle type.']);
            $open = $this->openRequestFor((int) $vehicle->id, (int) $position->id);
            if ($open !== null) return $this->rollback([$this->openMessage($open, $position)]);

            $requestNumber = null;
            $status = S::DRAFT;
            $employeeId = $this->access->employeeIdForUser($userId);
            $now = date('Y-m-d H:i:s');
            $row = [
                'hash_id' => bin2hex(random_bytes(10)),
                'request_number' => $requestNumber,
                'request_date' => date('Y-m-d'),
                'requested_by' => $userId,
                'requested_by_user_id' => $userId,
                'driver_employee_id' => $employeeId,
                'department_id' => $employeeId === null ? null : $this->employeeDepartment($employeeId),
                'vehicle_id' => (int) $vehicle->id,
                'trailer_id' => $validated['data']['trailer_id'],
                'position_id' => (int) $position->id,
                'tire_id' => $position->tire_id === null ? null : (int) $position->tire_id,
                'assignment_id' => $position->assignment_id === null ? null : (int) $position->assignment_id,
                'request_type' => $validated['data']['request_type'],
                'priority' => $validated['data']['priority'],
                'current_odometer' => $validated['data']['current_odometer'],
                'location' => $validated['data']['location'],
                'service_location_id' => $validated['data']['service_location_id'],
                'reported_symptoms' => $validated['data']['reported_symptoms'],
                'problem_description' => $validated['data']['problem_description'],
                'photo_path' => $photoPath,
                'reason' => mb_substr($validated['data']['problem_description'], 0, 255),
                'status' => $status,
                'created_by' => $userId,
                'updated_by' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $requestId = $this->model->insertRecord('tire_requests', $row);
            if ($requestId < 1) return $this->rollback(['The tire request could not be saved.']);
            $this->insertActivity($requestId, 'REQUEST_CREATED', $userId, 'Draft saved. Submit it when you are ready for inspection.');
            if (! $this->db->transStatus() || ! $this->db->transCommit()) return $this->rollback(['The tire request could not be saved.']);

            $this->writeAudit($requestId, 'CREATE', null, ['status' => $status, 'request_number' => $requestNumber], $userId);

            return ['success' => true, 'hash_id' => $row['hash_id'], 'request_number' => $requestNumber];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Tire request creation failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The tire request could not be saved.']];
        }
    }

    /** Save an editable draft and optionally submit it. */
    public function updateDraft(string $hashId, array $input, int $userId, ?string $photoPath = null): array
    {
        if (! $this->access->canAccessTireModule($userId) || ! $this->access->hasPermission($userId, P::CREATE)) {
            return ['success' => false, 'errors' => ['You are not authorized to edit this tire request.']];
        }
        $validated = $this->validateForm($input, $userId);
        if ($validated['errors'] !== []) return ['success' => false, 'errors' => $validated['errors']];
        $this->db->transBegin();
        try {
            $request = $this->lockedRequest($hashId, $userId);
            if ($request === null) return $this->rollback(['Tire request not found.']);
            if (strtoupper((string) $request->status) !== S::DRAFT) return $this->rollback(['Only draft requests can be edited.']);
            $vehicle = $this->lockedVehicle((int) $validated['data']['vehicle_id']);
            if ($vehicle === null) return $this->rollback(['This vehicle is not assigned to you.']);
            $odometerError = $this->lockedOdometerError($vehicle, (float) $validated['data']['current_odometer']);
            if ($odometerError !== null) return $this->rollback([$odometerError]);
            $position = $this->positionForVehicle((int) $vehicle->id, (int) $validated['data']['position_id'], $userId);
            if ($position === null) return $this->rollback(['Selected position does not belong to this vehicle type.']);
            $open = $this->openRequestFor((int) $vehicle->id, (int) $position->id, (int) $request->id);
            if ($open !== null) return $this->rollback([$this->openMessage($open, $position)]);

            $now = date('Y-m-d H:i:s');
            $changes = [
                'vehicle_id' => (int) $vehicle->id,
                'trailer_id' => $validated['data']['trailer_id'],
                'position_id' => (int) $position->id,
                'tire_id' => $position->tire_id === null ? null : (int) $position->tire_id,
                'assignment_id' => $position->assignment_id === null ? null : (int) $position->assignment_id,
                'request_type' => $validated['data']['request_type'],
                'priority' => $validated['data']['priority'],
                'current_odometer' => $validated['data']['current_odometer'],
                'location' => $validated['data']['location'],
                'service_location_id' => $validated['data']['service_location_id'],
                'reported_symptoms' => $validated['data']['reported_symptoms'],
                'problem_description' => $validated['data']['problem_description'],
                'reason' => mb_substr($validated['data']['problem_description'], 0, 255),
                'updated_by' => $userId,
                'updated_at' => $now,
            ];
            if ($photoPath !== null) $changes['photo_path'] = $photoPath;
            $this->model->updateMatching('tire_requests', ['id' => (int) $request->id], $changes);
            $this->insertActivity((int) $request->id, 'DRAFT_UPDATED', $userId, 'Draft details saved.');
            if (! $this->db->transStatus() || ! $this->db->transCommit()) return $this->rollback(['The tire request could not be saved.']);
            $this->writeAudit((int) $request->id, 'UPDATE_DRAFT', null, ['status' => S::DRAFT], $userId);

            return ['success' => true, 'hash_id' => $hashId, 'request_number' => $request->request_number];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Tire draft update failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The tire request could not be saved.']];
        }
    }

    /** Moves an owned draft into the inspection queue after rechecking its saved data. */
    public function submitDraft(string $hashId, int $userId): array
    {
        if (! $this->access->canAccessTireModule($userId) || ! $this->access->hasPermission($userId, P::CREATE)) {
            return ['success' => false, 'errors' => ['You are not authorized to submit this tire request.']];
        }

        $this->db->transBegin();
        try {
            $request = $this->lockedRequest($hashId, $userId);
            if ($request === null) return $this->rollback(['Tire request not found.']);
            if (strtoupper((string) $request->status) !== S::DRAFT) return $this->rollback(['Only draft requests can be submitted.']);

            $validated = $this->validateForm([
                'vehicle_id' => $request->vehicle_id,
                'trailer_id' => $request->trailer_id,
                'position_id' => $request->position_id,
                'request_type' => $request->request_type,
                'priority' => $request->priority,
                'current_odometer' => $request->current_odometer,
                'location' => $request->location,
                'service_location_id' => $request->service_location_id,
                'reported_symptoms' => array_filter(array_map('trim', explode(',', (string) $request->reported_symptoms))),
                'problem_description' => $request->problem_description,
            ], $userId);
            if ($validated['errors'] !== []) return $this->rollback($validated['errors']);

            $vehicle = $this->lockedVehicle((int) $validated['data']['vehicle_id']);
            if ($vehicle === null) return $this->rollback(['This vehicle is no longer assigned to you.']);
            $odometerError = $this->lockedOdometerError($vehicle, (float) $validated['data']['current_odometer']);
            if ($odometerError !== null) return $this->rollback([$odometerError]);
            $position = $this->positionForVehicle((int) $vehicle->id, (int) $validated['data']['position_id'], $userId);
            if ($position === null) return $this->rollback(['Selected position does not belong to this vehicle type.']);
            $open = $this->openRequestFor((int) $vehicle->id, (int) $position->id, (int) $request->id);
            if ($open !== null) return $this->rollback([$this->openMessage($open, $position)]);

            $number = $this->nextRequestNumber();
            $snapshot = $this->buildSnapshot($position, (float) $validated['data']['current_odometer']);
            $now = date('Y-m-d H:i:s');
            $this->model->updateMatching('tire_requests', ['id' => (int) $request->id], array_merge($snapshot, [
                'request_number' => $number,
                'status' => S::PENDING,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]));
            $this->updateOdometer((int) $vehicle->id, (float) $validated['data']['current_odometer']);
            $this->insertActivity((int) $request->id, 'REQUEST_SUBMITTED', $userId, 'Request sent to the tire inspection team.', S::DRAFT, S::PENDING);
            if (! $this->db->transStatus() || ! $this->db->transCommit()) return $this->rollback(['The tire request could not be submitted.']);

            $this->writeAudit((int) $request->id, 'STATUS_CHANGE', ['status' => S::DRAFT], ['status' => S::PENDING, 'request_number' => $number], $userId);

            return ['success' => true, 'hash_id' => $hashId, 'request_number' => $number];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Tire draft submission failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The tire request could not be submitted. Please try again.']];
        }
    }

    /** Soft-deletes an owned draft while retaining its activity and audit history. */
    public function deleteDraft(string $hashId, int $userId): array
    {
        if (! $this->access->canAccessTireModule($userId) || ! $this->access->hasPermission($userId, P::CREATE)) {
            return ['success' => false, 'errors' => ['You are not authorized to delete this tire draft.']];
        }

        $this->db->transBegin();
        try {
            $request = $this->lockedRequest($hashId, $userId);
            if ($request === null) return $this->rollback(['Tire draft not found.']);
            if (strtoupper((string) $request->status) !== S::DRAFT) return $this->rollback(['Only draft requests can be deleted.']);

            $now = date('Y-m-d H:i:s');
            $this->insertActivity((int) $request->id, 'DRAFT_DELETED', $userId, 'Draft deleted by its owner.', S::DRAFT, 'DELETED');
            $this->model->updateMatching('tire_requests', ['id' => (int) $request->id], [
                'deleted_at' => $now,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
            if (! $this->db->transStatus() || ! $this->db->transCommit()) return $this->rollback(['The tire draft could not be deleted.']);
            $this->writeAudit((int) $request->id, 'DELETE_DRAFT', ['status' => S::DRAFT], ['deleted_at' => $now], $userId);

            return ['success' => true];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Tire draft deletion failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The tire draft could not be deleted. Please try again.']];
        }
    }

    public function cancel(string $hashId, int $userId, string $reason): array
    {
        if (! $this->access->canAccessTireModule($userId) || (! $this->access->hasPermission($userId, P::CANCEL) && ! $this->access->canViewAll($userId))) {
            return ['success' => false, 'errors' => ['You are not authorized to cancel this tire request.']];
        }
        $reason = trim($reason);
        if ($reason === '') return ['success' => false, 'errors' => ['A cancellation reason is required.']];

        $this->db->transBegin();
        try {
            $request = $this->lockedRequest($hashId, $userId);
            if ($request === null) return $this->rollback(['Tire request not found.']);
            $old = strtoupper((string) $request->status);
            if (! in_array($old, [...S::DRIVER_CANCELLABLE, 'REQUESTED'], true)) return $this->rollback(['Only draft or submitted requests can be cancelled.']);
            $now = date('Y-m-d H:i:s');
            $this->model->updateMatching('tire_requests', ['id' => (int) $request->id], [
                'status' => S::CANCELLED,
                'cancelled_at' => $now,
                'cancel_reason' => $reason,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
            $this->insertActivity((int) $request->id, 'REQUEST_CANCELLED', $userId, $reason, $old, S::CANCELLED);
            if (! $this->db->transStatus() || ! $this->db->transCommit()) return $this->rollback(['The tire request could not be cancelled.']);
            $this->writeAudit((int) $request->id, 'CANCEL', ['status' => $old], ['status' => S::CANCELLED, 'reason' => $reason], $userId);

            return ['success' => true];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Tire request cancellation failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The tire request could not be cancelled.']];
        }
    }

    public function addComment(string $hashId, int $userId, string $comment): array
    {
        if (! $this->access->canAccessTireModule($userId) || (! $this->access->hasPermission($userId, P::COMMENT) && ! $this->access->canViewAll($userId))) {
            return ['success' => false, 'errors' => ['You are not authorized to comment on this tire request.']];
        }
        $comment = trim($comment);
        if ($comment === '' || mb_strlen($comment) > 2000) return ['success' => false, 'errors' => ['Enter a comment of up to 2,000 characters.']];

        $this->db->transBegin();
        try {
            $request = $this->lockedRequest($hashId, $userId);
            if ($request === null) return $this->rollback(['Tire request not found.']);
            if (in_array(strtoupper((string) $request->status), S::TERMINAL, true)) return $this->rollback(['Comments are closed for this request.']);
            $this->insertActivity((int) $request->id, 'COMMENT_ADDED', $userId, $comment);
            $this->model->updateMatching('tire_requests', ['id' => (int) $request->id], ['updated_by' => $userId, 'updated_at' => date('Y-m-d H:i:s')]);
            if (! $this->db->transStatus() || ! $this->db->transCommit()) return $this->rollback(['The comment could not be saved.']);
            $this->writeAudit((int) $request->id, 'COMMENT', null, ['comment' => $comment], $userId);

            return ['success' => true];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Tire request comment failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The comment could not be saved.']];
        }
    }

    /** Advances administrative review stages after the inspector records findings. */
    public function advanceStatus(string $hashId, int $userId, string $target, string $reason = ''): array
    {
        if (! $this->access->canAccessTireModule($userId) || ! $this->access->canViewAll($userId)) {
            return ['success' => false, 'errors' => ['You are not authorized to advance tire request status.']];
        }
        $target = strtoupper(trim($target));
        $reason = trim($reason);
        if (in_array($target, [S::APPROVED, S::REJECTED, S::IN_PROGRESS, S::COMPLETED], true)) {
            return ['success' => false, 'errors' => ['Approval, rejection, execution, and completion must use the dedicated final tire workflow.']];
        }
        $this->db->transBegin();
        try {
            $request = $this->lockedRequest($hashId, $userId);
            if ($request === null) return $this->rollback(['Tire request not found.']);
            $storedFrom = strtoupper((string) $request->status);
            $from = $storedFrom === 'REQUESTED' ? S::PENDING : $storedFrom;
            if ($target === S::INSPECTED) return $this->rollback(['Use the tire inspection form to record inspection findings.']);
            $allowed = [
                S::PENDING => [],
                S::SUBMITTED => [],
                S::INSPECTED => [S::VERIFIED, S::REJECTED],
                S::VERIFIED => [S::PENDING_APPROVAL, S::APPROVED, S::REJECTED, S::SUBMITTED],
                S::PENDING_APPROVAL => [S::APPROVED, S::REJECTED, S::SUBMITTED],
                S::APPROVED => [S::IN_PROGRESS],
                S::IN_PROGRESS => [S::COMPLETED],
            ];
            $canReject = $target === S::REJECTED && ! in_array($from, S::TERMINAL, true);
            if (! $canReject && ! in_array($target, $allowed[$from] ?? [], true)) return $this->rollback(['That status transition is not allowed.']);
            if ($target === S::REJECTED && $reason === '') return $this->rollback(['A rejection reason is required.']);

            $now = date('Y-m-d H:i:s');
            $changes = ['status' => $target, 'updated_by' => $userId, 'updated_at' => $now];
            if ($target === S::INSPECTED) { $changes['inspected_by'] = $userId; $changes['inspected_at'] = $now; }
            if ($target === S::VERIFIED) { $changes['verified_by'] = $userId; $changes['verified_at'] = $now; }
            if ($target === S::APPROVED) { $changes['approved_by'] = $userId; $changes['approved_at'] = $now; }
            if ($target === S::REJECTED) $changes['decision_reason'] = $reason;
            if ($target === S::COMPLETED) $changes['completed_at'] = $now;
            if ($reason !== '' && $target !== S::REJECTED) $changes['decision_reason'] = $reason;
            $this->model->updateMatching('tire_requests', ['id' => (int) $request->id], $changes);
            $activity = match ($target) {
                S::INSPECTED => 'INSPECTED',
                S::VERIFIED => 'VERIFIED',
                S::APPROVED => 'APPROVED',
                S::REJECTED => 'REJECTED',
                S::COMPLETED => 'COMPLETED',
                S::IN_PROGRESS => 'EXECUTED',
                default => 'STATUS_CHANGED',
            };
            $this->insertActivity((int) $request->id, $activity, $userId, $reason !== '' ? $reason : null, $storedFrom, $target);
            if (! $this->db->transStatus() || ! $this->db->transCommit()) return $this->rollback(['The status could not be advanced.']);
            $this->writeAudit((int) $request->id, 'STATUS_CHANGE', ['status' => $storedFrom], ['status' => $target, 'reason' => $reason], $userId);

            return ['success' => true];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Tire request status transition failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The status could not be advanced.']];
        }
    }

    /** Records a physical inspection and routes the request to the next review stage. */
    public function inspectRequest(string $hashId, int $userId, array $input): array
    {
        if (! $this->access->canInspectRequests($userId)) {
            return ['success' => false, 'errors' => ['You are not authorized to inspect tire requests.']];
        }

        $result = strtoupper(trim((string) ($input['inspection_result'] ?? '')));
        $resultLabels = [
            'SAFE_TO_RUN' => 'Safe to run',
            'REPAIR_REQUIRED' => 'Repair required',
            'REPLACEMENT_REQUIRED' => 'Replacement required',
            'NO_FAULT_FOUND' => 'No fault found',
            'MONITOR' => 'Monitor condition',
        ];
        if (! isset($resultLabels[$result])) {
            return ['success' => false, 'errors' => ['Choose an inspection finding.']];
        }

        $notes = trim((string) ($input['inspection_notes'] ?? ''));
        if (mb_strlen($notes) < 5) {
            return ['success' => false, 'errors' => ['Add at least five characters describing the inspection findings.']];
        }

        $errors = [];
        $pressure = $this->inspectionMeasurement($input['inspected_pressure'] ?? null, 'pressure', $errors);
        $tread = $this->inspectionMeasurement($input['inspected_tread'] ?? null, 'tread depth', $errors);
        if ($errors !== []) return ['success' => false, 'errors' => $errors];

        $this->db->transBegin();
        try {
            $request = $this->lockedRequest($hashId, $userId);
            if ($request === null) return $this->rollback(['Tire request not found.']);
            $oldStatus = strtoupper((string) $request->status);
            if (! in_array($oldStatus, [S::PENDING, S::SUBMITTED, 'REQUESTED'], true)) {
                return $this->rollback(['This request has already been inspected or is no longer awaiting inspection.']);
            }

            $now = date('Y-m-d H:i:s');
            $this->model->updateMatching('tire_requests', ['id' => (int) $request->id], [
                'status' => S::INSPECTED,
                'inspected_by' => $userId,
                'inspected_at' => $now,
                'inspection_result' => $result,
                'inspection_notes' => $notes,
                'inspected_pressure' => $pressure,
                'inspected_tread' => $tread,
                'decision_reason' => $notes,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
            $activityComment = $resultLabels[$result] . ': ' . $notes;
            $this->insertActivity((int) $request->id, 'INSPECTION_COMPLETED', $userId, $activityComment, $oldStatus, S::INSPECTED);
            if (! $this->db->transStatus() || ! $this->db->transCommit()) {
                return $this->rollback(['The inspection could not be saved.']);
            }

            $this->writeAudit((int) $request->id, 'INSPECT', ['status' => $oldStatus], [
                'status' => S::INSPECTED,
                'inspection_result' => $result,
                'inspection_notes' => $notes,
                'inspected_pressure' => $pressure,
                'inspected_tread' => $tread,
            ], $userId);

            return ['success' => true];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Tire request inspection failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The inspection could not be saved.']];
        }
    }

    /** @return list<object> */
    public function timeline(int $requestId): array
    {
        return $this->model->getTimelineRows($requestId);
    }

    /** @return list<object> */
    public function serviceLocations(): array
    {
        return $this->model->getServiceLocationOptions();
    }

    /** @return list<object> */
    public function activeTrailers(int $userId): array
    {
        return $this->access->getMyTrailers($userId);
    }

    private function validateForm(array $input, int $userId): array
    {
        $errors = [];
        $vehicleId = filter_var($input['vehicle_id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
        if ($vehicleId < 1) $errors[] = 'Vehicle is required.';
        elseif (! $this->access->canSelectVehicle($userId, $vehicleId)) $errors[] = 'This vehicle is not assigned to you.';

        $requestType = strtoupper(trim((string) ($input['request_type'] ?? '')));
        if (! in_array($requestType, self::REQUEST_TYPES, true)) $errors[] = 'Request type is required.';

        $positionId = filter_var($input['position_id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
        if ($positionId < 1) $errors[] = 'Position is required.';

        $current = trim((string) ($input['current_odometer'] ?? ''));
        if ($current === '' || ! is_numeric($current) || (float) $current < 0) $errors[] = 'Current odometer is required.';
        $vehicle = $vehicleId > 0 && $this->access->canSelectVehicle($userId, $vehicleId) ? $this->vehicleById($vehicleId) : null;
        if ($vehicle !== null && $current !== '' && is_numeric($current) && $vehicle->current_odometer !== null && (float) $current < (float) $vehicle->current_odometer) {
            $errors[] = 'Odometer cannot be less than the last recorded reading (' . number_format((float) $vehicle->current_odometer, 2) . ' km).';
        }

        $description = trim((string) ($input['problem_description'] ?? ''));
        $priority = strtoupper(trim((string) ($input['priority'] ?? 'MEDIUM')));
        if (! in_array($priority, self::PRIORITIES, true)) $priority = 'MEDIUM';

        $trailerId = filter_var($input['trailer_id'] ?? null, FILTER_VALIDATE_INT) ?: null;
        if ($trailerId !== null && ! $this->access->canSelectTrailer($userId, $trailerId)) $errors[] = 'Select a trailer assigned to your vehicle or tire responsibility.';
        if ($requestType === 'ROTATE' && ($trailerId === null || ! in_array((string) ($vehicle->vehicle_type ?? ''), ['power', 'longbase_truck'], true))) {
            $errors[] = 'Select a truck and an active trailer to request a rotation.';
        }

        $locationId = filter_var($input['service_location_id'] ?? null, FILTER_VALIDATE_INT) ?: null;
        if ($locationId !== null) {
            $location = $this->model->findServiceLocation($locationId);
            if ($location === null) $errors[] = 'Select a valid tire service location.';
        }
        $symptoms = $input['reported_symptoms'] ?? [];
        if (! is_array($symptoms)) $symptoms = [];
        $symptoms = array_values(array_intersect(self::SYMPTOMS, array_map('strval', $symptoms)));
        if ($symptoms === []) $errors[] = 'Select at least one symptom.';

        $position = $vehicleId > 0 && $positionId > 0 ? $this->positionForVehicle($vehicleId, $positionId, $userId) : null;
        if ($position !== null) {
            $occupied = (bool) $position->is_occupied;
            if (in_array($requestType, ['CHANGE_TIRE', 'REPAIR', 'ROTATE'], true) && ! $occupied) $errors[] = 'This position has no tire fitted. Use New Tire instead.';
            if ($requestType === 'NEW_TIRE' && $occupied) $errors[] = 'This position already has a tire. Use Change Tire instead.';
        } elseif ($vehicleId > 0 && $positionId > 0 && ! in_array('Selected position does not belong to this vehicle type.', $errors, true)) {
            $errors[] = 'Selected position does not belong to this vehicle type.';
        }

        return [
            'errors' => array_values(array_unique($errors)),
            'data' => [
                'vehicle_id' => $vehicleId,
                'trailer_id' => $trailerId,
                'position_id' => $positionId,
                'request_type' => $requestType,
                'priority' => $priority,
                'current_odometer' => is_numeric($current) ? (float) $current : null,
                'location' => trim((string) ($input['location'] ?? '')) ?: null,
                'service_location_id' => $locationId,
                'reported_symptoms' => implode(', ', $symptoms),
                'problem_description' => mb_substr($description, 0, 10000),
            ],
        ];
    }

    private function positionPayload(object $position, string $requestType, int $vehicleId, ?int $exceptRequestId = null): array
    {
        $occupied = (bool) ($position->is_occupied ?? false);
        $open = $this->openRequestFor($vehicleId, (int) $position->id, $exceptRequestId);
        $canSelect = $requestType === 'NEW_TIRE' ? ! $occupied : $occupied;
        $assignment = $position->assignment ?? null;

        return [
            'id' => (int) $position->id,
            'code' => (string) $position->position_code,
            'asset_type' => (string) $position->asset_type,
            'axle_type' => (string) $position->axle_type,
            'side' => (string) ($position->side ?? ''),
            'occupied' => $occupied,
            'selectable' => $canSelect && $open === null,
            'open_request_number' => $open === null ? null : (string) ($open->request_number ?: 'Draft'),
            'tire_id' => $position->tire_id === null ? null : (int) $position->tire_id,
            'assignment_id' => $position->assignment_id === null ? null : (int) $position->assignment_id,
            'serial' => (string) ($position->tire_serial_no ?? $assignment->serial_no ?? ''),
            'brand' => (string) ($assignment->brand_name ?? ''),
            'size' => (string) ($assignment->tire_size ?? ''),
            'ply' => (string) ($assignment->ply_rating ?? ''),
            'pattern' => (string) ($assignment->pattern ?? ''),
            'km_served' => (float) ($position->segment_km ?? $assignment->active_segment_km ?? 0),
            'total_life_km' => (float) ($position->total_life_km ?? $assignment->display_total_life_km ?? 0),
        ];
    }

    private function positionForVehicle(int $vehicleId, int $positionId, int $userId): ?object
    {
        if (! $this->access->canSelectVehicle($userId, $vehicleId)) return null;
        $card = $this->assignments->vehicleCard($vehicleId);
        if ($card === null) return null;
        foreach ($card['positions'] as $position) {
            if ((int) $position->id === $positionId) return $position;
        }

        $vehicleType = (string) ($card['vehicle']->vehicle_type ?? '');
        $spareCode = in_array($vehicleType, ['power', 'longbase_truck'], true) ? 'SPARE-TRUCK' : 'SPARE-TRAILER';
        $spare = $this->model->findSparePositionForVehicle($positionId, $spareCode);
        if ($spare === null) return null;
        $assignment = $this->model->findActiveAssignmentAtPosition($positionId);
        $occupiedAssignment = $assignment === null ? null : $this->assignments->currentAssignment((int) $assignment->tire_id);

        return (object) [
            'id' => (int) $spare->id,
            'position_code' => (string) $spare->position_code,
            'asset_type' => 'spare',
            'axle_type' => 'spare',
            'side' => null,
            'is_occupied' => $assignment !== null,
            'tire_id' => $assignment === null ? null : (int) $assignment->tire_id,
            'assignment_id' => $assignment === null ? null : (int) $assignment->id,
            'tire_serial_no' => $occupiedAssignment->serial_no ?? null,
            'assignment' => $occupiedAssignment,
            'segment_km' => 0,
            'total_life_km' => 0,
        ];
    }

    private function buildSnapshot(object $position, float $odometer): array
    {
        $tireId = (int) ($position->tire_id ?? 0);
        if ($tireId < 1) {
            return [
                'snapshot_installed_date' => null, 'snapshot_installed_km' => null, 'snapshot_segment_km' => null,
                'snapshot_total_km' => null, 'snapshot_days_in_service' => null, 'snapshot_repair_cost' => 0,
                'snapshot_brand' => null, 'snapshot_specification' => null, 'snapshot_brand_category' => null,
                'snapshot_truck_limit' => null, 'snapshot_total_life_limit' => null,
            ];
        }

        $assignment = $this->assignments->currentAssignment($tireId);
        if ($assignment === null) {
            return [
                'snapshot_installed_date' => null, 'snapshot_installed_km' => null, 'snapshot_segment_km' => null,
                'snapshot_total_km' => null, 'snapshot_days_in_service' => null, 'snapshot_repair_cost' => 0,
                'snapshot_brand' => null, 'snapshot_specification' => null, 'snapshot_brand_category' => null,
                'snapshot_truck_limit' => null, 'snapshot_total_life_limit' => null,
            ];
        }

        $installedKm = $assignment->installed_odometer === null ? null : (float) $assignment->installed_odometer;
        $segment = $installedKm === null ? 0.0 : max(0.0, $odometer - $installedKm);
        $closed = $this->model->findClosedSegmentTotal($tireId);
        $closedKm = (float) ($closed->total ?? 0);
        $installedDate = (string) ($assignment->installed_date ?? '');
        $days = null;
        if ($installedDate !== '') {
            try { $days = max(0, (new DateTimeImmutable($installedDate))->diff(new DateTimeImmutable('today'))->days); } catch (Throwable) { $days = null; }
        }

        $brandPolicy = $this->brandPolicy((int) ($assignment->tire_brand_id ?? 0));
        $basis = $brandPolicy['basis'];
        $truckCode = $basis === 'china' ? 'china_brand_truck_limit' : 'premium_brand_truck_limit';
        $lifeCode = $basis === 'china' ? 'china_brand_total_life' : 'premium_brand_total_life';
        $truckLimit = $brandPolicy['brand_truck_limit'] ?? ($basis === 'custom' ? $brandPolicy['category_truck_limit'] : $this->activePolicyNumber($truckCode));
        $lifeLimit = $brandPolicy['brand_total_life'] ?? ($basis === 'custom' ? $brandPolicy['category_total_life'] : $this->activePolicyNumber($lifeCode));

        return [
            'snapshot_installed_date' => $installedDate !== '' ? $installedDate : null,
            'snapshot_installed_km' => $installedKm,
            'snapshot_segment_km' => $segment,
            'snapshot_total_km' => $closedKm + $segment,
            'snapshot_days_in_service' => $days,
            // No tire repair/roadside cost ledger exists in the current schema; zero is the sum of recorded costs.
            'snapshot_repair_cost' => 0,
            'snapshot_brand' => (string) ($assignment->brand_name ?? ''),
            'snapshot_specification' => trim((string) ($assignment->tire_size ?? '') . ' · ' . ($assignment->ply_rating ?? '') . ' PR · ' . ($assignment->pattern ?? ''), ' ·'),
            'snapshot_brand_category' => $brandPolicy['category_name'],
            'snapshot_truck_limit' => $truckLimit,
            'snapshot_total_life_limit' => $lifeLimit,
        ];
    }

    private function activePolicyNumber(string $code): ?float
    {
        if (! $this->db->tableExists('tire_policy_parameters')) return null;
        $row = $this->model->findActivePolicyNumber($code, date('Y-m-d'));
        return $row === null || $row->value_number === null ? null : (float) $row->value_number;
    }

    /** @return array{category_name: string, basis: string, brand_truck_limit: ?float, brand_total_life: ?float, category_truck_limit: ?float, category_total_life: ?float} */
    private function brandPolicy(int $brandId): array
    {
        $empty = ['category_name' => 'Custom', 'basis' => 'custom', 'brand_truck_limit' => null, 'brand_total_life' => null, 'category_truck_limit' => null, 'category_total_life' => null];
        if ($brandId < 1 || ! $this->db->tableExists('tire_brand_categories')) return $empty;
        $row = $this->model->findBrandPolicy($brandId);
        if ($row === null) return $empty;
        return [
            'category_name' => trim((string) ($row->category_name ?? '')) ?: 'Custom',
            'basis' => strtolower((string) ($row->policy_basis ?? 'custom')),
            'brand_truck_limit' => $row->brand_truck_limit === null ? null : (float) $row->brand_truck_limit,
            'brand_total_life' => $row->brand_total_life === null ? null : (float) $row->brand_total_life,
            'category_truck_limit' => $row->category_truck_limit === null ? null : (float) $row->category_truck_limit,
            'category_total_life' => $row->category_total_life === null ? null : (float) $row->category_total_life,
        ];
    }

    private function openRequestFor(int $vehicleId, int $positionId, ?int $exceptRequestId = null): ?object
    {
        return $this->model->findOpenRequest($vehicleId, $positionId, S::OPEN, $exceptRequestId);
    }

    private function openMessage(object $request, object $position): string
    {
        return sprintf('Request %s is already open for position %s.', $request->request_number ?: 'Draft', $position->position_code ?? '');
    }

    private function nextRequestNumber(): string
    {
        return $this->model->nextRequestNumber((int) date('Y'));
    }

    private function insertActivity(int $requestId, string $action, int $userId, ?string $comment = null, ?string $old = null, ?string $new = null): void
    {
        $this->model->insertActivity($requestId, $action, $userId, $comment, $old, $new, date('Y-m-d H:i:s'));
    }

    /** @param list<string> $errors */
    private function inspectionMeasurement(mixed $value, string $label, array &$errors): ?float
    {
        $raw = trim((string) $value);
        if ($raw === '') return null;
        if (! is_numeric($raw) || (float) $raw < 0 || (float) $raw > 9999.99) {
            $errors[] = 'Inspection ' . $label . ' must be between 0 and 9999.99.';
            return null;
        }

        return round((float) $raw, 2);
    }

    private function writeAudit(int $requestId, string $action, ?array $old, ?array $new, int $userId): void
    {
        if (! $this->db->tableExists('audit_logs')) return;
        try {
            $ip = null;
            try { $ip = service('request')->getIPAddress(); } catch (Throwable) { }
            $this->model->insertRecord('audit_logs', [
                'entity_type' => 'TireRequest',
                'entity_id' => $requestId,
                'action' => mb_substr($action, 0, 20),
                'old_values' => $old === null ? null : json_encode($old, JSON_UNESCAPED_SLASHES),
                'new_values' => $new === null ? null : json_encode($new, JSON_UNESCAPED_SLASHES),
                'user_id' => $userId,
                'ip_address' => $ip,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (Throwable $exception) {
            log_message('error', 'Tire request audit log failed after commit: {message}', ['message' => $exception->getMessage()]);
        }
    }

    private function lockedRequest(string $hashId, int $userId): ?object
    {
        return $this->model->findLockedRequest($hashId, $this->access->requestScopeData($userId));
    }

    private function lockedVehicle(int $vehicleId): ?object
    {
        return $this->model->findLockedVehicle($vehicleId);
    }

    private function vehicleById(int $vehicleId): ?object
    {
        return $this->model->findVehicleById($vehicleId);
    }

    private function employeeDepartment(int $employeeId): ?int
    {
        $row = $this->model->findEmployeeDepartment($employeeId);
        return $row === null || $row->department_id === null ? null : (int) $row->department_id;
    }

    private function updateOdometer(int $vehicleId, float $submitted): void
    {
        $row = $this->lockedVehicle($vehicleId);
        if ($row === null) throw new \RuntimeException('Vehicle could not be locked.');
        $current = $row->current_odometer === null ? null : (float) $row->current_odometer;
        if ($current === null || $submitted > $current) {
            $this->model->updateVehicleOdometer($vehicleId, $submitted);
        }
    }

    private function lockedOdometerError(object $vehicle, float $submitted): ?string
    {
        if ($vehicle->current_odometer !== null && $submitted < (float) $vehicle->current_odometer) {
            return 'Odometer cannot be less than the last recorded reading (' . number_format((float) $vehicle->current_odometer, 2) . ' km).';
        }
        return null;
    }

    private function rollback(array $errors): array
    {
        $this->db->transRollback();
        return ['success' => false, 'errors' => $errors];
    }

    private function validDate(string $value): ?string
    {
        if ($value === '') return null;
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value ? $value : null;
    }
}
