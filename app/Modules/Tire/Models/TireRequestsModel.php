<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TireRequest;

/** Data access for driver and daily-check tire requests. */
class TireRequestsModel extends TireDataModel
{
    protected $table          = 'tire_requests';
    protected $primaryKey     = 'id';
    protected $returnType     = TireRequest::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id',
        'request_number',
        'request_date',
        'requested_by',
        'requested_by_user_id',
        'driver_employee_id',
        'department_id',
        'vehicle_id',
        'trailer_id',
        'position_id',
        'tire_id',
        'assignment_id',
        'request_type',
        'priority',
        'current_odometer',
        'location',
        'service_location_id',
        'reported_symptoms',
        'problem_description',
        'photo_path',
        'snapshot_installed_date',
        'snapshot_installed_km',
        'snapshot_segment_km',
        'snapshot_total_km',
        'snapshot_days_in_service',
        'snapshot_repair_cost',
        'snapshot_brand',
        'snapshot_specification',
        'snapshot_brand_category',
        'snapshot_truck_limit',
        'snapshot_total_life_limit',
        'inspected_by',
        'inspected_at',
        'inspection_result',
        'inspection_notes',
        'inspected_pressure',
        'inspected_tread',
        'verified_by',
        'verified_at',
        'approved_by',
        'approved_at',
        'decision_reason',
        'selected_source',
        'work_order_id',
        'maintenance_request_id',
        'completed_at',
        'cancelled_at',
        'cancel_reason',
        'remarks',
        'created_by',
        'updated_by',
        'reason',
        'flag_status',
        'status',
        'daily_check_id',
        'daily_check_item_id',
    ];

    /** @return array<string, int|bool|null> */
    public function getRequestScope(int $userId, bool $unrestricted, ?int $employeeId): array
    {
        return ['user_id' => $userId, 'unrestricted' => $unrestricted, 'employee_id' => $employeeId];
    }

    /** @return list<object> */
    public function getSummaryRows(array $scope): array
    {
        $query = $this->db->table('tire_requests tr')->select('tr.status, COUNT(*) AS total')->where('tr.deleted_at', null);
        $this->applyRequestScope($query, $scope, 'tr');

        return $query->groupBy('tr.status')->get()->getResult();
    }

    /** @return list<object> */
    public function getListRows(array $scope, array $filters, array $requestTypes, array $pendingStatuses, array $openStatuses, array $terminalStatuses, string $draftStatus): array
    {
        $builder = $this->requestDetailsBuilder()->where('tr.deleted_at', null);
        $this->applyRequestScope($builder, $scope, 'tr');

        $status = strtoupper((string) ($filters['status'] ?? ''));
        if ($status !== '' && in_array($status, array_merge($openStatuses, $terminalStatuses), true)) {
            if (in_array($status, ['PENDING', 'SUBMITTED'], true)) {
                $builder->groupStart()->whereIn('tr.status', $pendingStatuses)->groupEnd();
            } else {
                $builder->where('tr.status', $status);
            }
        } elseif ($status === 'ALL') {
            $builder->where('tr.status !=', $draftStatus);
        }
        if (! empty($filters['request_type']) && in_array(strtoupper((string) $filters['request_type']), $requestTypes, true)) {
            $builder->where('tr.request_type', strtoupper((string) $filters['request_type']));
        }
        if (! empty($filters['vehicle_id'])) $builder->where('tr.vehicle_id', (int) $filters['vehicle_id']);
        if (! empty($filters['date_from'])) $builder->where('tr.request_date >=', $filters['date_from']);
        if (! empty($filters['date_to'])) $builder->where('tr.request_date <=', $filters['date_to']);
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') $builder->groupStart()->like('tr.request_number', $search)->orLike('t.serial_no', $search)->groupEnd();

        return $builder->orderBy('tr.request_date', 'DESC')->orderBy('tr.id', 'DESC')->get(250)->getResult();
    }

    public function findForUser(string $hashId, array $scope): ?object
    {
        $builder = $this->requestDetailsBuilder()->where('tr.hash_id', $hashId)->where('tr.deleted_at', null);
        $this->applyRequestScope($builder, $scope, 'tr');

        return $builder->get(1)->getRow();
    }

    public function findForFinalReview(string $hashId, array $statuses): ?object
    {
        return $this->requestDetailsBuilder()
            ->where('tr.hash_id', $hashId)
            ->where('tr.deleted_at', null)
            ->whereIn('tr.status', $statuses)
            ->get(1)->getRow();
    }

    /** @return array{pending: int, urgent: int, inspected: int, total: int} */
    public function getInspectionQueueSummary(array $pendingStatuses, string $inspectedStatus, string $draftStatus): array
    {
        $base = $this->db->table('tire_requests')->where('deleted_at', null);

        return [
            'pending' => (int) (clone $base)->whereIn('status', $pendingStatuses)->countAllResults(),
            'urgent' => (int) (clone $base)->whereIn('status', $pendingStatuses)->whereIn('priority', ['HIGH', 'EMERGENCY'])->countAllResults(),
            'inspected' => (int) (clone $base)->where('status', $inspectedStatus)->countAllResults(),
            'total' => (int) (clone $base)->where('status !=', $draftStatus)->countAllResults(),
        ];
    }

    /** @return list<object> */
    public function getTimelineRows(int $requestId): array
    {
        return $this->db->table('tire_request_activity a')
            ->select("a.*, COALESCE(NULLIF(TRIM(CONCAT(u.first_name, ' ', u.last_name)), ''), u.username, 'System') AS user_name", false)
            ->join('users u', 'u.id = a.created_by', 'left')
            ->where('a.request_id', $requestId)
            ->orderBy('a.created_at', 'DESC')->orderBy('a.id', 'DESC')->get()->getResult();
    }

    /** @return list<object> */
    public function getServiceLocationOptions(): array
    {
        if (! $this->db->tableExists('tire_service_locations')) return [];
        return $this->db->table('tire_service_locations')->where('is_active', 1)->where('is_tire_service_point', 1)->where('deleted_at', null)->orderBy('branch_name')->get()->getResult();
    }

    public function findServiceLocation(int $locationId): ?object
    {
        return $this->findOne('tire_service_locations', [
            'id' => $locationId,
            'is_active' => 1,
            'is_tire_service_point' => 1,
            'deleted_at' => null,
        ]);
    }

    public function findActiveSparePosition(string $spareCode): ?object
    {
        return $this->findOne('tire_positions', ['asset_type' => 'spare', 'position_code' => $spareCode, 'is_active' => 1, 'deleted_at' => null]);
    }

    public function findActiveAssignmentAtPosition(int $positionId): ?object
    {
        return $this->findOne('tire_assignments', ['position_id' => $positionId, 'status' => 'ACTIVE', 'deleted_at' => null]);
    }

    public function findSparePositionForVehicle(int $positionId, string $spareCode): ?object
    {
        return $this->findOne('tire_positions', [
            'id' => $positionId,
            'asset_type' => 'spare',
            'position_code' => $spareCode,
            'is_active' => 1,
            'deleted_at' => null,
        ]);
    }

    public function findClosedSegmentTotal(int $tireId): ?object
    {
        return $this->db->table('tire_assignments')->selectSum('segment_km', 'total')
            ->where('tire_id', $tireId)->where('status !=', 'ACTIVE')->where('deleted_at', null)->get()->getRow();
    }

    public function findActivePolicyNumber(string $code, string $today): ?object
    {
        return $this->findOne('tire_policy_parameters', [
            'parameter_code' => $code,
            'is_active' => 1,
            'deleted_at' => null,
            'effective_date <=' => $today,
        ], 'value_number', ['order_by' => [['effective_date', 'DESC']]]);
    }

    public function findBrandPolicy(int $brandId): ?object
    {
        return $this->db->table('tire_brands b')
            ->select('c.category_name, c.policy_basis, c.truck_limit_km AS category_truck_limit, c.total_life_km AS category_total_life, b.truck_limit_km AS brand_truck_limit, b.total_life_km AS brand_total_life')
            ->join('tire_brand_categories c', 'c.id = b.category_id', 'left')
            ->where('b.id', $brandId)->get(1)->getRow();
    }

    public function findVehicleById(int $vehicleId): ?object
    {
        return $this->findOne('vehicles', ['id' => $vehicleId, 'deleted_at' => null]);
    }

    public function findEmployeeDepartment(int $employeeId): ?object
    {
        return $this->findOne('employees', ['id' => $employeeId], 'department_id');
    }

    public function updateVehicleOdometer(int $vehicleId, float $odometer): bool
    {
        return $this->updateMatching('vehicles', ['id' => $vehicleId], ['current_odometer' => $odometer]);
    }

    public function findLockedVehicle(int $vehicleId): ?object
    {
        return $this->db->query('SELECT * FROM `vehicles` WHERE `id` = ? AND `deleted_at` IS NULL FOR UPDATE', [$vehicleId])->getRow();
    }

    public function findLockedRequest(string $hashId, array $scope): ?object
    {
        $builder = $this->requestDetailsBuilder()->where('tr.hash_id', $hashId)->where('tr.deleted_at', null);
        $this->applyRequestScope($builder, $scope, 'tr');

        return $this->db->query($builder->getCompiledSelect() . ' FOR UPDATE')->getRow();
    }

    public function nextRequestNumber(int $year): string
    {
        $row = $this->db->query('SELECT id, last_number FROM `inventory_number_tracker` WHERE `type` = ? AND `year` = ? ORDER BY id ASC FOR UPDATE', ['tire_requests', $year])->getRow();
        if ($row === null) {
            $this->db->query('INSERT IGNORE INTO `inventory_number_tracker` (`type`, `year`, `last_number`) VALUES (?, ?, 0)', ['tire_requests', $year]);
            $row = $this->db->query('SELECT id, last_number FROM `inventory_number_tracker` WHERE `type` = ? AND `year` = ? ORDER BY id ASC FOR UPDATE', ['tire_requests', $year])->getRow();
        }
        if ($row === null) throw new \RuntimeException('Request number tracker is unavailable.');
        $next = (int) $row->last_number + 1;
        $this->updateMatching('inventory_number_tracker', ['id' => (int) $row->id], ['last_number' => $next]);

        $number = sprintf('TR-%d-%05d', $year, $next);
        while ($this->countMatching('tire_requests', ['request_number' => $number]) > 0) {
            $next++;
            $number = sprintf('TR-%d-%05d', $year, $next);
        }
        if ((int) $row->last_number + 1 !== $next) {
            $this->updateMatching('inventory_number_tracker', ['id' => (int) $row->id], ['last_number' => $next]);
        }

        return $number;
    }

    public function insertActivity(int $requestId, string $action, int $userId, ?string $comment, ?string $old, ?string $new, string $now): int
    {
        return $this->insertRecord('tire_request_activity', [
            'request_id' => $requestId,
            'action_type' => $action,
            'field_changed' => $old === null && $new === null ? null : 'status',
            'old_value' => $old,
            'new_value' => $new,
            'comment' => $comment,
            'created_by' => $userId,
            'created_at' => $now,
        ]);
    }

    public function findOpenRequest(int $vehicleId, int $positionId, array $openStatuses, ?int $exceptRequestId): ?object
    {
        $builder = $this->db->table('tire_requests')->where('vehicle_id', $vehicleId)->where('position_id', $positionId)
            ->whereIn('status', $openStatuses)->where('deleted_at', null);
        if ($exceptRequestId !== null) $builder->where('id !=', $exceptRequestId);

        return $builder->orderBy('id', 'ASC')->get(1)->getRow();
    }

    private function applyRequestScope(object $query, array $scope, string $alias): void
    {
        if (! empty($scope['unrestricted'])) return;

        $hasOwnerColumn = $this->db->fieldExists('requested_by_user_id', 'tire_requests');
        $hasLegacyOwner = $this->db->fieldExists('requested_by', 'tire_requests');
        $hasEmployeeColumn = $this->db->fieldExists('driver_employee_id', 'tire_requests');
        if (! $hasOwnerColumn && ! $hasLegacyOwner && ! $hasEmployeeColumn) {
            $query->where('1', '0');
            return;
        }

        $query->groupStart();
        $hasCondition = false;
        if ($hasOwnerColumn) {
            $query->where($alias . '.requested_by_user_id', (int) $scope['user_id']);
            $hasCondition = true;
        }
        if ($hasLegacyOwner) {
            if ($hasCondition) $query->orWhere($alias . '.requested_by', (int) $scope['user_id']);
            else $query->where($alias . '.requested_by', (int) $scope['user_id']);
            $hasCondition = true;
        }
        if (($scope['employee_id'] ?? null) !== null && $hasEmployeeColumn) {
            if ($hasCondition) $query->orWhere($alias . '.driver_employee_id', (int) $scope['employee_id']);
            else $query->where($alias . '.driver_employee_id', (int) $scope['employee_id']);
        }
        $query->groupEnd();
    }

    private function requestDetailsBuilder(): object
    {
        return $this->db->table('tire_requests tr')
            ->select("tr.*, v.plate_number, v.brand AS vehicle_brand, v.model AS vehicle_model, v.vehicle_type, v.status AS vehicle_status, p.position_code, p.axle_type, p.side, t.serial_no, sl.branch_name AS service_location_name, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(requester.first_name, ''), ' ', COALESCE(requester.last_name, ''))), ''), requester.username, 'Unknown driver') AS requested_by_name, TRIM(CONCAT(inspector.first_name, ' ', inspector.last_name)) AS inspected_by_name, TRIM(CONCAT(checker.first_name, ' ', checker.last_name)) AS verified_by_name, TRIM(CONCAT(approver.first_name, ' ', approver.last_name)) AS approved_by_name", false)
            ->join('vehicles v', 'v.id = tr.vehicle_id', 'left')
            ->join('tire_positions p', 'p.id = tr.position_id', 'left')
            ->join('tires t', 't.id = tr.tire_id', 'left')
            ->join('tire_service_locations sl', 'sl.id = tr.service_location_id', 'left')
            ->join('users requester', 'requester.id = COALESCE(tr.requested_by_user_id, tr.requested_by)', 'left', false)
            ->join('users inspector', 'inspector.id = tr.inspected_by', 'left')
            ->join('users checker', 'checker.id = tr.verified_by', 'left')
            ->join('users approver', 'approver.id = tr.approved_by', 'left');
    }
}
