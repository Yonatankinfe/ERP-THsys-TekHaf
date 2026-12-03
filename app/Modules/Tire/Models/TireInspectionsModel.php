<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;


/** Data access for tire inspection records and their lookup data. */
class TireInspectionsModel extends TireDataModel
{
    protected $table = 'tire_inspections';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $useTimestamps = false;

    /** @return list<object> */
    public function getVehicleOptions(): array
    {
        return $this->db->table('vehicles')
            ->select('id, plate_number')
            ->where('deleted_at', null)
            ->orderBy('plate_number', 'ASC')
            ->get()->getResult();
    }

    /** @return list<object> */
    public function getSubmittedInspectorOptions(): array
    {
        return $this->db->table('tire_inspections ti')
            ->distinct()
            ->select('ti.inspector_user_id AS id, u.first_name, u.last_name, u.username')
            ->join('users u', 'u.id = ti.inspector_user_id', 'left')
            ->where('ti.submitted_at IS NOT NULL', null, false)
            ->where('ti.deleted_at', null)
            ->orderBy('u.first_name', 'ASC')
            ->get()->getResult();
    }

    public function findPhotoById(int $photoId): ?object
    {
        return $this->db->table('tire_inspection_photos')
            ->where('id', $photoId)
            ->get(1)->getRow();
    }

    /** @return list<object> */
    public function getPolicySnapshotRows(array $codes, string $date): array
    {
        return $this->findMany('tire_policy_parameters', [
            'is_active' => 1,
            'deleted_at' => null,
            'effective_date <=' => $date,
        ], '*', ['where_in' => ['parameter_code' => $codes], 'order_by' => [['effective_date', 'DESC']]]);
    }

    public function findPolicyCategory(string $categoryName, string $basis): ?object
    {
        return $this->db->table('tire_brand_categories')
            ->groupStart()->where('category_name', $categoryName)->orWhere('policy_basis', $basis)->groupEnd()
            ->where('is_active', 1)->where('deleted_at', null)->get(1)->getRow();
    }

    public function findBrandSnapshot(int $brandId): ?object
    {
        return $this->db->table('tire_brands b')
            ->select('b.brand_name, c.category_name, c.policy_basis, b.truck_limit_km, b.total_life_km')
            ->join('tire_brand_categories c', 'c.id = b.category_id', 'left')
            ->where('b.id', $brandId)->get(1)->getRow();
    }

    public function findClosedAssignmentDistance(int $tireId): ?object
    {
        return $this->db->table('tire_assignments')->selectSum('segment_km', 'closed_km')
            ->where('tire_id', $tireId)->where('status !=', 'ACTIVE')
            ->where('removed_date IS NOT NULL', null, false)->where('deleted_at', null)->get()->getRow();
    }

    /** @return list<object> */
    public function getAxleNeighborTires(int $vehicleId, int $tireId): array
    {
        return $this->db->table('tire_assignments ta')
            ->select('tp.position_code, t.serial_no, ts.tire_size, ts.ply_rating, ts.pattern, tb.brand_name')
            ->join('tire_positions tp', 'tp.id = ta.position_id', 'inner')
            ->join('tires t', 't.id = ta.tire_id', 'inner')
            ->join('tire_specifications ts', 'ts.id = t.tire_type_id', 'left')
            ->join('tire_brands tb', 'tb.id = t.tire_brand_id', 'left')
            ->where('ta.vehicle_id', $vehicleId)->where('ta.status', 'ACTIVE')->where('ta.deleted_at', null)
            ->where('ta.tire_id !=', $tireId)->get()->getResult();
    }

    /** @return list<object> */
    public function getInspectionQueue(array $filters, ?int $inspectorUserId, array $requestStatuses, array $openInspectionStatuses, array $closedInspectionStatuses): array
    {
        $builder = $this->requestDetailsBuilder()
            ->whereIn('tr.status', $requestStatuses)->where('tr.deleted_at', null);
        if (! empty($filters['status']) && strtoupper((string) $filters['status']) !== 'ALL') {
            $status = strtoupper((string) $filters['status']);
            if (in_array($status, $openInspectionStatuses, true) || in_array($status, $closedInspectionStatuses, true)) $builder->where('ti.status', $status);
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
        $builder->join('tire_inspections ti', $inspectionJoin, 'left')->join('users inspector_user', 'inspector_user.id = ti.inspector_user_id', 'left');
        $builder->select("TRIM(CONCAT(COALESCE(inspector_user.first_name, ''), ' ', COALESCE(inspector_user.last_name, ''))) AS inspector_name", false);

        return $builder->select('ti.hash_id AS inspection_hash, ti.status AS inspection_status, ti.inspector_user_id, ti.safety_fail, ti.system_recommendation, ti.inspection_number')
            ->orderBy('tr.request_date', 'DESC')->orderBy('tr.id', 'DESC')->get(500)->getResult();
    }

    /** @return list<object> */
    public function getReviewQueue(array $filters, array $statuses): array
    {
        $builder = $this->db->table('tire_inspections ti')
            ->select("ti.*, tr.request_number, tr.priority, v.plate_number AS vehicle_plate, trailer.plate_number AS trailer_plate, tp.position_code, t.serial_no, TRIM(CONCAT(COALESCE(iu.first_name,''),' ',COALESCE(iu.last_name,''))) AS inspector_name, iu.username AS inspector_username", false)
            ->join('tire_requests tr', 'tr.id = ti.request_id', 'inner')
            ->join('vehicles v', 'v.id = ti.vehicle_id', 'left')->join('vehicles trailer', 'trailer.id = ti.trailer_id', 'left')
            ->join('tire_positions tp', 'tp.id = ti.position_id', 'left')->join('tires t', 't.id = ti.tire_id', 'left')
            ->join('users iu', 'iu.id = ti.inspector_user_id', 'left')
            ->whereIn('ti.status', $statuses)->where('ti.deleted_at', null)->where('tr.deleted_at', null);
        $status = strtoupper((string) ($filters['status'] ?? 'SUBMITTED'));
        if ($status !== 'ALL' && in_array($status, $statuses, true)) $builder->where('ti.status', $status);
        if (! empty($filters['vehicle_id']) && ctype_digit((string) $filters['vehicle_id'])) $builder->where('ti.vehicle_id', (int) $filters['vehicle_id']);
        if (! empty($filters['safety_fail'])) $builder->where('ti.safety_fail', 1);
        $from = $this->validDate((string) ($filters['date_from'] ?? ''));
        $to = $this->validDate((string) ($filters['date_to'] ?? ''));
        if ($from !== null) $builder->where('ti.submitted_at >=', $from . ' 00:00:00');
        if ($to !== null) $builder->where('ti.submitted_at <=', $to . ' 23:59:59');
        if (! empty($filters['inspector_id']) && ctype_digit((string) $filters['inspector_id'])) $builder->where('ti.inspector_user_id', (int) $filters['inspector_id']);
        $term = trim((string) ($filters['search'] ?? ''));
        if ($term !== '') $builder->groupStart()->like('ti.inspection_number', $term)->orLike('tr.request_number', $term)->orLike('v.plate_number', $term)->orLike('tp.position_code', $term)->orLike('t.serial_no', $term)->groupEnd();

        return $builder->orderBy('ti.safety_fail', 'DESC')->orderBy('ti.submitted_at', 'ASC')->orderBy('ti.id', 'ASC')->get(500)->getResult();
    }

    public function findRequestDetailsById(int $requestId): ?object
    {
        return $this->requestDetailsBuilder()->where('tr.id', $requestId)->where('tr.deleted_at', null)->get(1)->getRow();
    }

    public function findRequestDetailsByHash(string $hashId): ?object
    {
        return $this->requestDetailsBuilder()->where('tr.hash_id', $hashId)->where('tr.deleted_at', null)->get(1)->getRow();
    }

    /** @return list<object> */
    public function getRotationTargetTrailers(): array
    {
        return $this->findMany('vehicles', ['vehicle_type' => 'trailer', 'status' => 'active', 'deleted_at' => null], 'id, plate_number, current_odometer', ['order_by' => [['plate_number', 'ASC']]]);
    }

    /** @return list<object> */
    public function getRotationTargetPositions(): array
    {
        return $this->findMany('tire_positions', ['asset_type' => 'trailer', 'is_active' => 1, 'deleted_at' => null], 'id, position_code', ['order_by' => [['position_code', 'ASC']]]);
    }

    /** @return list<object> */
    public function getPhotosForInspection(int $inspectionId): array
    {
        return $this->findMany('tire_inspection_photos', ['inspection_id' => $inspectionId], '*', ['order_by' => [['id', 'ASC']]]);
    }

    public function findActivePolicyNumber(string $code, string $date): ?object
    {
        return $this->findOne('tire_policy_parameters', ['parameter_code' => $code, 'is_active' => 1, 'deleted_at' => null, 'effective_date <=' => $date], 'value_number', ['order_by' => [['effective_date', 'DESC']]]);
    }

    /** @return list<object> */
    public function getInspectionTimeline(int $tireId, string $createdAt): array
    {
        return $this->db->table('tire_activity_logs l')
            ->select('l.action_type, l.field_changed, l.old_value, l.new_value, l.comment, l.changed_at, u.username, u.first_name, u.last_name')
            ->join('users u', 'u.id = l.changed_by', 'left')->where('l.tire_id', $tireId)
            ->where('l.changed_at >=', $createdAt)->orderBy('l.id', 'ASC')->get()->getResult();
    }

    public function countFalseReports(int $driverEmployeeId, array $statuses, string $since): int
    {
        $builder = $this->db->table('tire_inspections ti')->join('tire_requests tr', 'tr.id = ti.request_id', 'inner')
            ->where('tr.driver_employee_id', $driverEmployeeId)->where('ti.inspector_finding', 'NO_FAULT_FOUND')
            ->whereIn('ti.status', $statuses)->where('ti.inspected_at >=', $since)->where('ti.deleted_at', null);

        return (int) $builder->countAllResults();
    }

    public function findLockedInspection(int $inspectionId): ?object
    {
        return $this->db->query('SELECT * FROM tire_inspections WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [$inspectionId])->getRow();
    }

    public function findLockedRequest(int $requestId, bool $excludeDeleted = true): ?object
    {
        $sql = 'SELECT * FROM tire_requests WHERE id = ?';
        if ($excludeDeleted) $sql .= ' AND deleted_at IS NULL';

        return $this->db->query($sql . ' FOR UPDATE', [$requestId])->getRow();
    }

    /** Find the newest open inspection and lock it while the request is locked. */
    public function findOpenInspectionForUpdate(int $requestId, array $statuses): ?object
    {
        $placeholders = implode(', ', array_fill(0, count($statuses), '?'));
        $sql = 'SELECT ti.*, u.first_name, u.last_name, u.username FROM tire_inspections ti LEFT JOIN users u ON u.id = ti.inspector_user_id WHERE ti.request_id = ? AND ti.deleted_at IS NULL AND ti.status IN (' . $placeholders . ') ORDER BY ti.id DESC LIMIT 1 FOR UPDATE';

        return $this->db->query($sql, [$requestId, ...$statuses])->getRow();
    }

    public function updateVehicleOdometerMaximum(int $vehicleId, float $odometer): void
    {
        $this->db->query(
            'UPDATE vehicles SET current_odometer = CASE WHEN current_odometer IS NULL OR current_odometer < ? THEN ? ELSE current_odometer END WHERE id = ?',
            [$odometer, $odometer, $vehicleId]
        );
    }

    public function getTireMaintenanceCostSummary(int $vehicleId): ?object
    {
        $activityDeleted = $this->db->fieldExists('deleted_at', 'maintenance_activities') ? ' AND ma.deleted_at IS NULL' : '';
        $requestDeleted = $this->db->fieldExists('deleted_at', 'maintenance_requests') ? ' AND mr.deleted_at IS NULL' : '';

        return $this->db->query(
            "SELECT COUNT(COALESCE(ma.total_amount, ma.quantity * ma.unit_cost)) AS priced_rows, SUM(COALESCE(ma.total_amount, ma.quantity * ma.unit_cost)) AS total_cost FROM maintenance_activities ma JOIN maintenance_requests mr ON mr.id = ma.maintenance_request_id WHERE mr.vehicle_id = ?{$activityDeleted}{$requestDeleted} AND (LOWER(COALESCE(ma.activity_type,'')) LIKE '%tire%' OR LOWER(COALESCE(ma.activity_type,'')) LIKE '%tyre%' OR LOWER(COALESCE(ma.description,'')) LIKE '%tire%' OR LOWER(COALESCE(ma.description,'')) LIKE '%tyre%' OR COALESCE(ma.description,'') LIKE '%ጎማ%')",
            [$vehicleId]
        )->getRow();
    }

    public function nextInspectionNumber(int $year): string
    {
        $row = $this->db->query('SELECT id, last_number FROM inventory_number_tracker WHERE type = ? AND year = ? ORDER BY id ASC FOR UPDATE', ['tire_inspections', $year])->getRow();
        if ($row === null) {
            $this->db->query('INSERT IGNORE INTO inventory_number_tracker (type, year, last_number) VALUES (?, ?, 0)', ['tire_inspections', $year]);
            $row = $this->db->query('SELECT id, last_number FROM inventory_number_tracker WHERE type = ? AND year = ? ORDER BY id ASC FOR UPDATE', ['tire_inspections', $year])->getRow();
        }
        if ($row === null) throw new \RuntimeException('Inspection number tracker is unavailable.');
        $next = (int) $row->last_number + 1;
        $this->updateMatching('inventory_number_tracker', ['id' => (int) $row->id], ['last_number' => $next]);
        $number = sprintf('TI-%d-%05d', $year, $next);
        while ($this->countMatching('tire_inspections', ['inspection_number' => $number]) > 0) $number = sprintf('TI-%d-%05d', $year, ++$next);
        if ($next !== (int) $row->last_number + 1) $this->updateMatching('inventory_number_tracker', ['id' => (int) $row->id], ['last_number' => $next]);

        return $number;
    }

    private function requestDetailsBuilder(): object
    {
        return $this->db->table('tire_requests tr')
            ->select('tr.*, v.plate_number AS vehicle_plate, v.vehicle_type, v.current_odometer, trailer.plate_number AS trailer_plate, tp.position_code, tp.asset_type, tp.axle_type, tp.side, t.serial_no, t.condition_status, t.lifecycle_status, t.total_life_km, t.tire_type_id, t.tire_brand_id, t.received_date, t.purchase_date, t.manufacture_date, ts.tire_size, ts.ply_rating, ts.pattern, tb.brand_name, cat.category_name AS brand_category, driver.employee_code, u.first_name AS driver_first_name, u.last_name AS driver_last_name, u.username AS driver_username', false)
            ->join('vehicles v', 'v.id = tr.vehicle_id', 'left')->join('vehicles trailer', 'trailer.id = tr.trailer_id', 'left')
            ->join('tire_positions tp', 'tp.id = tr.position_id', 'left')->join('tires t', 't.id = tr.tire_id', 'left')
            ->join('tire_specifications ts', 'ts.id = t.tire_type_id', 'left')->join('tire_brands tb', 'tb.id = t.tire_brand_id', 'left')
            ->join('tire_brand_categories cat', 'cat.id = tb.category_id', 'left')->join('employees driver', 'driver.id = tr.driver_employee_id', 'left')
            ->join('users u', 'u.id = driver.user_id', 'left');
    }

    private function validDate(string $value): ?string
    {
        if ($value === '') return null;
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value ? $value : null;
    }
}
