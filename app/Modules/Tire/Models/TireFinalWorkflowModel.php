<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;


/** Data access for final tire approval and execution lookups. */
class TireFinalWorkflowModel extends TireDataModel
{
    protected $table = 'tire_requests';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $useTimestamps = false;

    /** @return list<object> */
    public function getQueue(array $statuses, array $filters, bool $execution = false): array
    {
        $builder = $this->queueBuilder()->whereIn('tr.status', $statuses);
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $builder->groupStart()
                ->like('tr.request_number', $search)
                ->orLike('v.plate_number', $search)
                ->orLike('t.serial_no', $search)
                ->orLike('p.position_code', $search)
                ->groupEnd();
        }
        if (($filters['safety_fail'] ?? '') === '1') $builder->where('ti.safety_fail', 1);

        return $execution
            ? $builder->orderBy('tr.approved_at', 'ASC')->orderBy('tr.id', 'ASC')->get()->getResult()
            : $builder->orderBy('COALESCE(ti.safety_fail, 0)', 'DESC', false)->orderBy('tr.forwarded_at', 'ASC')->orderBy('tr.id', 'ASC')->get()->getResult();
    }

    public function findQueueContext(string $hashId): ?object
    {
        $request = $this->queueBuilder()->where('tr.hash_id', $hashId)->where('tr.deleted_at', null)->get(1)->getRow();
        if ($request === null) return null;

        $request->active_assignment = ! empty($request->tire_id)
            ? $this->db->table('tire_assignments')->where('tire_id', (int) $request->tire_id)->where('status', 'ACTIVE')->where('deleted_at', null)->orderBy('id', 'DESC')->get(1)->getRow()
            : null;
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
    public function getAvailableTires(array $assignableStatuses): array
    {
        return $this->db->table('tires t')
            ->select('t.id, t.serial_no, t.condition_status, t.lifecycle_status')
            ->whereIn('t.lifecycle_status', $assignableStatuses)
            ->where('t.is_active', 1)->where('t.deleted_at', null)
            ->whereNotIn('t.condition_status', ['SCRAP', 'REPAIRABLE'])
            ->where('NOT EXISTS (SELECT 1 FROM tire_assignments ta WHERE ta.tire_id = t.id AND ta.status = \'ACTIVE\' AND ta.deleted_at IS NULL)', null, false)
            ->orderBy('t.serial_no', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getCannibalizableTires(string $mountedStatus): array
    {
        return $this->db->table('tires t')
            ->select('t.id, t.serial_no, t.condition_status, ta.vehicle_id, ta.position_id, v.plate_number, p.position_code')
            ->join('tire_assignments ta', "ta.tire_id = t.id AND ta.status = 'ACTIVE' AND ta.deleted_at IS NULL", 'inner', false)
            ->join('vehicles v', 'v.id = ta.vehicle_id', 'left')
            ->join('tire_positions p', 'p.id = ta.position_id', 'left')
            ->where('t.is_active', 1)->where('t.deleted_at', null)
            ->where('t.lifecycle_status', $mountedStatus)
            ->whereIn('t.condition_status', ['USED_USABLE', 'NEW'])
            ->orderBy('v.plate_number', 'ASC')->orderBy('p.position_code', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getTrailerOptions(): array
    {
        return $this->db->table('vehicles')->select('id, plate_number, brand, model')
            ->where('vehicle_type', 'trailer')->where('deleted_at', null)
            ->orderBy('plate_number', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getActiveTrailerPositions(): array
    {
        return $this->db->table('tire_positions')->select('id, position_code, axle_type, side')
            ->where('asset_type', 'trailer')->where('is_active', 1)->where('deleted_at', null)
            ->orderBy('position_code', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getActiveMechanics(): array
    {
        return $this->db->table('employees e')
            ->select("e.id, e.employee_code, e.job_title, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, ''))), ''), u.username, e.employee_code) AS employee_name", false)
            ->join('users u', 'u.id = e.user_id', 'left')
            ->where('e.deleted_at', null)
            ->where("LOWER(TRIM(e.employment_status)) IN ('active', 'probation')", null, false)
            ->orderBy('u.first_name', 'ASC')->orderBy('u.last_name', 'ASC')->orderBy('e.employee_code', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getServiceLocations(): array
    {
        if (! $this->db->tableExists('warehouse_locations')) return [];
        return $this->db->table('warehouse_locations')->where('is_active', 1)->orderBy('name', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getWorkOrderOptions(int $vehicleId): array
    {
        return $this->db->table('work_orders wo')
            ->select('wo.id, wo.hash_id, wo.garage_section, wo.status, mr.order_number, mr.vehicle_id')
            ->join('maintenance_requests mr', 'mr.id = wo.maintenance_request_id', 'inner')
            ->where('mr.vehicle_id', $vehicleId)->where('mr.deleted_at', null)
            ->whereIn('wo.status', ['assigned', 'ongoing'])->orderBy('wo.id', 'DESC')->get()->getResult();
    }

    public function findVehicleType(int $vehicleId): ?object
    {
        return $this->db->table('vehicles')
            ->select('vehicle_type')
            ->where('id', $vehicleId)
            ->where('deleted_at', null)
            ->get(1)->getRow();
    }

    /** @return list<object> */
    public function getFreePositionsForVehicle(int $vehicleId, string $assetType): array
    {
        return $this->db->table('tire_positions p')
            ->select('p.id, p.position_code, p.axle_type, p.side')
            ->where('p.asset_type', $assetType)
            ->where('p.is_active', 1)
            ->where('p.deleted_at', null)
            ->where(
                'NOT EXISTS (SELECT 1 FROM tire_assignments ta WHERE ta.vehicle_id = ' . $vehicleId . ' AND ta.position_id = p.id AND ta.status = \'ACTIVE\' AND ta.deleted_at IS NULL)',
                null,
                false
            )
            ->orderBy('p.position_code', 'ASC')
            ->get()->getResult();
    }

    public function findRequestHashById(int $requestId): ?object
    {
        return $this->db->table('tire_requests')
            ->select('hash_id')
            ->where('id', $requestId)
            ->where('deleted_at', null)
            ->get(1)->getRow();
    }

    public function updateVehicleOdometerMaximum(int $vehicleId, float $odometer): void
    {
        $this->db->query(
            'UPDATE vehicles SET current_odometer = CASE WHEN current_odometer IS NULL OR current_odometer < ? THEN ? ELSE current_odometer END WHERE id = ?',
            [$odometer, $odometer, $vehicleId]
        );
    }

    public function findLockedRequestByHash(string $hashId): ?object
    {
        return $this->db->query('SELECT * FROM tire_requests WHERE hash_id = ? AND deleted_at IS NULL FOR UPDATE', [$hashId])->getRow();
    }

    public function findLatestLockedInspection(int $requestId): ?object
    {
        return $this->db->query('SELECT * FROM tire_inspections WHERE request_id = ? AND deleted_at IS NULL ORDER BY id DESC LIMIT 1 FOR UPDATE', [$requestId])->getRow();
    }

    public function findLockedVehicle(int $vehicleId): ?object
    {
        return $this->db->query('SELECT * FROM vehicles WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [$vehicleId])->getRow();
    }

    public function findLockedActivePosition(int $positionId): ?object
    {
        return $this->db->query('SELECT * FROM tire_positions WHERE id = ? AND is_active = 1 AND deleted_at IS NULL FOR UPDATE', [$positionId])->getRow();
    }

    public function findLockedAvailableTire(int $tireId): ?object
    {
        return $this->db->query('SELECT * FROM tires WHERE id = ? AND is_active = 1 AND deleted_at IS NULL FOR UPDATE', [$tireId])->getRow();
    }

    public function findActiveAssignmentForTire(int $tireId, bool $forUpdate = false): ?object
    {
        $sql = 'SELECT * FROM tire_assignments WHERE tire_id = ? AND status = \'ACTIVE\' AND deleted_at IS NULL ORDER BY id DESC LIMIT 1';
        if ($forUpdate) $sql .= ' FOR UPDATE';

        return $this->db->query($sql, [$tireId])->getRow();
    }

    /** @param list<int> $ids */
    public function lockExecutionRows(string $table, array $ids): void
    {
        if ($ids === []) return;
        $safeTable = match ($table) {
            'tires' => 'tires',
            'vehicles' => 'vehicles',
            'tire_positions' => 'tire_positions',
            default => throw new \InvalidArgumentException('Unsupported tire execution lock table.'),
        };
        $ids = array_values(array_map('intval', $ids));
        $placeholders = implode(', ', array_fill(0, count($ids), '?'));
        $this->db->query('SELECT id FROM ' . $safeTable . ' WHERE id IN (' . $placeholders . ') ORDER BY id FOR UPDATE', $ids);
    }

    public function findLockedWorkOrder(int $workOrderId): ?object
    {
        return $this->db->query(
            'SELECT wo.*, mr.vehicle_id, mr.id AS linked_maintenance_request_id FROM work_orders wo JOIN maintenance_requests mr ON mr.id = wo.maintenance_request_id WHERE wo.id = ? FOR UPDATE',
            [$workOrderId]
        )->getRow();
    }

    public function findLockedNumberTracker(string $type, string $year): ?object
    {
        return $this->db->query('SELECT id, last_number FROM inventory_number_tracker WHERE type = ? AND year = ? FOR UPDATE', [$type, $year])->getRow();
    }

    public function createNumberTracker(string $type, string $year): void
    {
        $this->db->query('INSERT IGNORE INTO inventory_number_tracker (type, year, last_number) VALUES (?, ?, 0)', [$type, $year]);
    }

    public function findTireTypeSnapshot(int $tireId): ?object
    {
        return $this->db->query(
            'SELECT ts.tire_size, ts.ply_rating, ts.pattern FROM tires t LEFT JOIN tire_specifications ts ON ts.id = t.tire_type_id WHERE t.id = ? LIMIT 1',
            [$tireId]
        )->getRow();
    }

    private function queueBuilder(): object
    {
        return $this->db->table('tire_requests tr')
            ->select("tr.*, v.plate_number, v.vehicle_type, p.position_code, t.serial_no, ti.status AS inspection_status, ti.safety_fail, ti.system_recommendation, ti.inspector_finding, ti.inspection_date, ti.odometer AS inspection_odometer, ti.rotation_eligible, ti.asset_type, ti.pressure_bar, ti.tread_depth_mm, ti.technical_notes, ti.override_reason, ti.snapshot_serial_no, ti.snapshot_brand, ti.snapshot_brand_category, ti.snapshot_specification, ti.snapshot_installed_date, ti.snapshot_installed_km, ti.snapshot_segment_km AS snapshot_tire_segment_km, ti.snapshot_total_km, ti.snapshot_days_in_service, ti.snapshot_repair_cost, ti.policy_pressure_standard, ti.policy_min_tread, ti.policy_total_life_km, ti.policy_effective_date, target_vehicle.plate_number AS target_plate, target_position.position_code AS target_position_code, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, ''))), ''), u.username, 'Unknown') AS inspector_name, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(fw.first_name, ''), ' ', COALESCE(fw.last_name, ''))), ''), fw.username, 'Garage Head') AS forwarded_by_name, wo.status AS work_order_status", false)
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
}
