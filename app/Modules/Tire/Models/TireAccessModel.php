<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;


/** Data access for tire portal access scopes and related lookups. */
class TireAccessModel extends TireDataModel
{
    protected $table = 'tire_requests';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $useTimestamps = false;

    public function findUserFlags(int $userId): ?object
    {
        return $this->db->table('users')->select('is_employee, active')->where('id', $userId)->get(1)->getRow();
    }

    public function findEmployeeForUser(int $userId): ?object
    {
        return $this->db->table('employees')
            ->select('id, department_id, employment_status')
            ->where('user_id', $userId)
            ->where('deleted_at', null)
            ->orderBy('id', 'DESC')
            ->get(1)->getRow();
    }

    public function hasActiveVehicleAssignment(int $employeeId): bool
    {
        return $this->db->table('vehicle_assignments')
            ->where('employee_id', $employeeId)
            ->where('status', 'Active')
            ->where('return_date', null)
            ->where('deleted_at', null)
            ->countAllResults() > 0;
    }

    /** @return list<object> */
    public function getVehicles(array $vehicleIds, bool $allActive, array $statuses, bool $trailersOnly = false): array
    {
        $builder = $this->db->table('vehicles');
        if (! $allActive) $builder->whereIn('id', $vehicleIds);
        if ($trailersOnly) $builder->where('vehicle_type', 'trailer');
        if ($statuses !== []) $builder->whereIn('status', $statuses);
        $builder->where('deleted_at', null)->orderBy('plate_number', 'ASC');

        return $builder->get()->getResult();
    }

    /** @return list<int> */
    public function getVehicleAssignmentIds(int $employeeId): array
    {
        $rows = $this->db->table('vehicle_assignments')
            ->select('vehicle_id')
            ->where('employee_id', $employeeId)
            ->where('status', 'Active')
            ->where('return_date', null)
            ->where('deleted_at', null)
            ->get()->getResultArray();

        return array_map(static fn (array $row): int => (int) $row['vehicle_id'], $rows);
    }

    /** @return list<int> */
    public function getActiveTireVehicleIds(int $employeeId): array
    {
        $rows = $this->db->table('tire_assignments')
            ->select('vehicle_id')
            ->where('employee_id', $employeeId)
            ->where('vehicle_id >', 0)
            ->where('status', 'ACTIVE')
            ->where('deleted_at', null)
            ->get()->getResultArray();

        return array_values(array_unique(array_filter(
            array_map(static fn (array $row): int => (int) $row['vehicle_id'], $rows),
            static fn (int $id): bool => $id > 0
        )));
    }

    /** @return array{user_id: int, unrestricted: bool, employee_id: ?int} */
    public function getRequestScope(int $userId, bool $unrestricted, ?int $employeeId): array
    {
        return ['user_id' => $userId, 'unrestricted' => $unrestricted, 'employee_id' => $employeeId];
    }

    /** Applies the driver's owner scope to an existing request query. */
    public function scopeRequests(object $query, int $userId, string $alias, bool $unrestricted, ?int $employeeId): object
    {
        if ($unrestricted) return $query;

        $hasOwnerColumn = $this->db->fieldExists('requested_by_user_id', 'tire_requests');
        $hasLegacyOwner = $this->db->fieldExists('requested_by', 'tire_requests');
        $hasEmployeeColumn = $this->db->fieldExists('driver_employee_id', 'tire_requests');
        if (! $hasOwnerColumn && ! $hasLegacyOwner && ! $hasEmployeeColumn) return $query->where('1', '0');

        $query->groupStart();
        $hasCondition = false;
        if ($hasOwnerColumn) {
            $query->where($alias . '.requested_by_user_id', $userId);
            $hasCondition = true;
        }
        if ($hasLegacyOwner) {
            if ($hasCondition) $query->orWhere($alias . '.requested_by', $userId);
            else $query->where($alias . '.requested_by', $userId);
            $hasCondition = true;
        }
        if ($employeeId !== null && $hasEmployeeColumn) {
            if ($hasCondition) $query->orWhere($alias . '.driver_employee_id', $employeeId);
            else $query->where($alias . '.driver_employee_id', $employeeId);
        }
        $query->groupEnd();

        return $query;
    }

    public function countOpenRequests(int $userId, bool $unrestricted, ?int $employeeId): int
    {
        $query = $this->db->table('tire_requests tr')
            ->whereIn('tr.status', \App\Modules\Tire\Constants\TireRequestStatus::OPEN)
            ->where('tr.deleted_at', null);
        $this->scopeRequests($query, $userId, 'tr', $unrestricted, $employeeId);

        return (int) $query->countAllResults();
    }

    public function countPendingInspectionRequests(): int
    {
        return (int) $this->db->table('tire_requests')
            ->whereIn('status', [\App\Modules\Tire\Constants\TireRequestStatus::PENDING, \App\Modules\Tire\Constants\TireRequestStatus::SUBMITTED, 'REQUESTED'])
            ->where('deleted_at', null)
            ->countAllResults();
    }
}
