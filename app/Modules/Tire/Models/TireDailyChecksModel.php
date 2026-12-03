<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TireDailyCheck;

/** Data access for driver daily tire check headers. */
class TireDailyChecksModel extends TireDataModel
{
    protected $table          = 'tire_daily_checks';
    protected $primaryKey     = 'id';
    protected $returnType     = TireDailyCheck::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id',
        'check_number',
        'check_date',
        'vehicle_id',
        'trailer_id',
        'driver_employee_id',
        'driver_user_id',
        'odometer',
        'location',
        'checked_at',
        'overall_status',
        'positions_checked',
        'flagged_count',
        'safety_fail_count',
        'request_created',
        'status',
        'submitted_at',
        'override_duplicate',
        'override_reason',
        'remarks',
        'created_by',
        'updated_by',
    ];

    public function findByHashId(string $hashId): ?TireDailyCheck
    {
        if ($hashId === '') {
            return null;
        }

        return $this->where('hash_id', $hashId)->first();
    }

    public function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table($this->table)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }

    /** @return list<array<string, mixed>> */
    public function getPolicyValues(array $codes): array
    {
        return $this->db->table('tire_policy_parameters')->select('parameter_code, value_number')
            ->whereIn('parameter_code', $codes)->where('is_active', 1)->where('deleted_at', null)
            ->get()->getResultArray();
    }

    /** @return list<object> */
    public function getDriverOptions(): array
    {
        return $this->db->table('employees e')
            ->select('e.id, e.employee_number, e.employee_code, e.job_title, e.user_id, u.first_name, u.last_name, u.username')
            ->join('users u', 'u.id = e.user_id', 'left')->where('e.deleted_at', null)
            ->whereIn('e.employment_status', ['active', 'probation'])
            ->orderBy('u.first_name', 'ASC')->orderBy('u.last_name', 'ASC')->orderBy('e.employee_number', 'ASC')->get()->getResult();
    }

    public function findDriverForVehicle(int $vehicleId): ?object
    {
        return $this->db->table('vehicle_assignments va')
            ->select('va.employee_id, va.assigned_date, e.user_id, e.employee_number, e.job_title, u.first_name, u.last_name, u.username')
            ->join('employees e', 'e.id = va.employee_id', 'left')->join('users u', 'u.id = e.user_id', 'left')
            ->where('va.vehicle_id', $vehicleId)->where('va.status', 'Active')->where('va.deleted_at', null)
            ->orderBy('va.assigned_date', 'DESC')->orderBy('va.id', 'DESC')->get(1)->getRow();
    }

    public function findVehicle(int $vehicleId): ?object
    {
        return $this->findOne('vehicles', ['id' => $vehicleId, 'deleted_at' => null]);
    }

    public function findLockedCheckByHashId(string $hashId): ?object
    {
        return $this->db->query('SELECT * FROM `tire_daily_checks` WHERE `hash_id` = ? AND `deleted_at` IS NULL FOR UPDATE', [$hashId])->getRow();
    }

    public function findLockedVehicle(int $vehicleId): ?object
    {
        return $this->db->query('SELECT * FROM `vehicles` WHERE `id` = ? AND `deleted_at` IS NULL FOR UPDATE', [$vehicleId])->getRow();
    }

    public function findSubmittedDuplicate(int $vehicleId, string $checkDate, string $status, int $excludeId): ?object
    {
        return $this->db->query(
            'SELECT id FROM `tire_daily_checks` WHERE `vehicle_id` = ? AND `check_date` = ? AND `status` = ? AND `deleted_at` IS NULL AND `id` <> ? FOR UPDATE',
            [$vehicleId, $checkDate, $status, $excludeId]
        )->getRow();
    }

    public function updateVehicleOdometerAtLeast(int $vehicleId, float $odometer): void
    {
        $this->db->query(
            'UPDATE `vehicles` SET `current_odometer` = GREATEST(COALESCE(`current_odometer`, 0), ?) WHERE `id` = ?',
            [$odometer, $vehicleId]
        );
    }

    public function lockVehicle(int $vehicleId): void
    {
        $this->db->query('SELECT `id` FROM `vehicles` WHERE `id` = ? FOR UPDATE', [$vehicleId])->getRow();
    }

    /** @return array{records: list<object>, total: int} */
    public function getCheckList(array $filters): array
    {
        $builder = $this->db->table('tire_daily_checks c')
            ->select('c.*, v.plate_number, v.brand AS vehicle_brand, v.model AS vehicle_model, v.vehicle_type, v.hash_id AS vehicle_hash_id, e.employee_number, e.job_title, COALESCE(NULLIF(TRIM(CONCAT_WS(\' \', u.first_name, u.last_name)), \'\'), e.employee_number, CONCAT(\'Employee #\', e.id)) AS driver_name', false)
            ->join('vehicles v', 'v.id = c.vehicle_id', 'left')
            ->join('employees e', 'e.id = c.driver_employee_id', 'left')
            ->join('users u', 'u.id = COALESCE(c.driver_user_id, e.user_id)', 'left')
            ->where('c.deleted_at', null);
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') $builder->groupStart()->like('c.check_number', $search)->orLike('v.plate_number', $search)->orLike('u.first_name', $search)->orLike('u.last_name', $search)->orLike('e.employee_number', $search)->groupEnd();
        foreach (['vehicle_id' => 'c.vehicle_id', 'driver_employee_id' => 'c.driver_employee_id', 'overall_status' => 'c.overall_status', 'status' => 'c.status'] as $key => $column) {
            $value = trim((string) ($filters[$key] ?? ''));
            if ($value !== '') $builder->where($column, $value);
        }
        if (($filters['date_from'] ?? '') !== '') $builder->where('c.check_date >=', $filters['date_from']);
        if (($filters['date_to'] ?? '') !== '') $builder->where('c.check_date <=', $filters['date_to']);
        $total = (int) (clone $builder)->countAllResults(false);
        $records = $builder->orderBy('c.check_date', 'DESC')->orderBy('c.id', 'DESC')->get()->getResult();

        return ['records' => $records, 'total' => $total];
    }

    public function findCheckWithDriverAndVehicle(string $hashId): ?object
    {
        return $this->db->table('tire_daily_checks c')
            ->select('c.*, v.plate_number, v.brand AS vehicle_brand, v.model AS vehicle_model, v.vehicle_type, v.hash_id AS vehicle_hash_id, v.current_odometer AS vehicle_current_odometer, e.employee_number, e.job_title, COALESCE(NULLIF(TRIM(CONCAT_WS(\' \', u.first_name, u.last_name)), \'\'), e.employee_number, CONCAT(\'Employee #\', e.id)) AS driver_name', false)
            ->join('vehicles v', 'v.id = c.vehicle_id', 'left')->join('employees e', 'e.id = c.driver_employee_id', 'left')
            ->join('users u', 'u.id = COALESCE(c.driver_user_id, e.user_id)', 'left')
            ->where('c.hash_id', $hashId)->where('c.deleted_at', null)->get()->getRow();
    }

    /** @return list<object> */
    public function getItemsWithPositionAndTire(int $checkId): array
    {
        return $this->db->table('tire_daily_check_items i')->select('i.*, p.position_code, p.side, t.hash_id AS tire_hash_id, t.serial_no AS tire_serial_no')
            ->join('tire_positions p', 'p.id = i.position_id', 'left')->join('tires t', 't.id = i.tire_id', 'left')
            ->where('i.daily_check_id', $checkId)->orderBy('i.position_id', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getRequestsForCheck(int $checkId): array
    {
        return $this->db->table('tire_requests r')->select('r.*, p.position_code, t.serial_no')
            ->join('tire_positions p', 'p.id = r.position_id', 'left')->join('tires t', 't.id = r.tire_id', 'left')
            ->where('r.daily_check_id', $checkId)->where('r.deleted_at', null)->orderBy('r.id', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getAuditTrail(int $checkId): array
    {
        if (! $this->db->tableExists('audit_logs')) return [];
        return $this->db->table('audit_logs')->select('audit_logs.*, u.username, u.first_name, u.last_name')
            ->join('users u', 'u.id = audit_logs.user_id', 'left')->where('audit_logs.entity_type', 'TireDailyCheck')
            ->where('audit_logs.entity_id', $checkId)->orderBy('audit_logs.id', 'ASC')->get()->getResult();
    }

    public function findEmployee(int $employeeId): ?object
    {
        return $this->findOne('employees', ['id' => $employeeId]);
    }

    /** @return list<object> */
    public function getRequestSourceItems(int $checkId, bool $all, array $lineIds): array
    {
        $builder = $this->db->table('tire_daily_check_items')->where('daily_check_id', $checkId);
        if (! $all) $builder->whereIn('id', array_map('intval', $lineIds));
        return $builder->orderBy('id', 'ASC')->get()->getResult();
    }

    public function findOpenRequestForPosition(int $vehicleId, int $positionId): ?object
    {
        return $this->findOne('tire_requests', ['vehicle_id' => $vehicleId, 'position_id' => $positionId, 'deleted_at' => null], '*', [
            'where_in' => ['status' => ['DRAFT', 'SUBMITTED', 'INSPECTED', 'VERIFIED', 'PENDING_APPROVAL', 'PENDING_FINAL_APPROVAL', 'APPROVED', 'AWAITING_PROCUREMENT', 'IN_PROGRESS', 'REQUESTED']],
        ]);
    }

    public function nextNumber(string $type, string $prefix, int $year): string
    {
        $row = $this->db->query('SELECT id, last_number FROM inventory_number_tracker WHERE type = ? AND year = ? FOR UPDATE', [$type, $year])->getRow();
        if ($row === null) {
            $this->db->query('INSERT IGNORE INTO inventory_number_tracker (type, year, last_number) VALUES (?, ?, 0)', [$type, $year]);
            $row = $this->db->query('SELECT id, last_number FROM inventory_number_tracker WHERE type = ? AND year = ? FOR UPDATE', [$type, $year])->getRow();
        }
        if ($row === null) throw new \RuntimeException('The daily-check number counter could not be locked.');
        $next = (int) ($row->last_number ?? 0) + 1;
        $this->updateMatching('inventory_number_tracker', ['id' => (int) $row->id], ['last_number' => $next]);

        return sprintf('%s-%d-%05d', $prefix, $year, $next);
    }
}
