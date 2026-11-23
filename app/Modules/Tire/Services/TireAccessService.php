<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Config\TireAccess as TireAccessConfig;
use App\Modules\Tire\Constants\TireRequestPermissions as P;
use CodeIgniter\Database\BaseConnection;
use Closure;

/** The single access gate and query scope for the tire request portal. */
final class TireAccessService
{
    private BaseConnection $db;
    private ?Closure $permissionChecker;

    /** @var array<int, int|null> */
    private array $employeeIds = [];

    public function __construct(?BaseConnection $db = null, ?callable $permissionChecker = null)
    {
        $this->db = $db ?? db_connect();
        $this->permissionChecker = $permissionChecker === null ? null : Closure::fromCallable($permissionChecker);
    }

    public function canAccessTireModule(int $userId): bool
    {
        if ($userId < 1 || ! $this->db->tableExists('users') || ! $this->db->tableExists('employees')) {
            return false;
        }

        if ($this->hasPermission($userId, P::VIEW_ALL)) {
            return true;
        }
        if ($this->hasPermission($userId, P::INSPECT)) {
            return true;
        }
        if (! $this->hasPermission($userId, P::VIEW)) {
            return false;
        }

        $user = $this->db->table('users')->select('is_employee, active')->where('id', $userId)->get(1)->getRow();
        if ($user === null || (int) $user->active !== 1) {
            return false;
        }

        $employee = $this->employeeForUser($userId);
        if ($employee === null || $employee->employment_status !== 'active') {
            return false;
        }

        // Tire responsibility is assigned directly on tire assignment rows.
        // That assignment should grant portal access independent of department.
        if ($this->hasActiveTireAssignmentForEmployee((int) $employee->id)) {
            return true;
        }

        if ($user->is_employee !== 'yes') {
            return false;
        }

        if (! in_array((int) $employee->department_id, TireAccessConfig::transportDepartmentIds($this->db), true)) {
            return false;
        }

        $hasVehicleAssignment = $this->db->tableExists('vehicle_assignments') && $this->db->table('vehicle_assignments')
            ->where('employee_id', (int) $employee->id)
            ->where('status', 'Active')
            ->where('return_date', null)
            ->where('deleted_at', null)
            ->countAllResults() > 0;

        return $hasVehicleAssignment;
    }

    public function hasPermission(int $userId, string $permission): bool
    {
        if ($this->permissionChecker !== null) {
            return (bool) ($this->permissionChecker)($permission, $userId);
        }

        $user = auth()->user();
        return $user !== null && (int) ($user->id ?? 0) === $userId && $user->can($permission);
    }

    public function canViewAll(int $userId): bool
    {
        return $this->hasPermission($userId, P::VIEW_ALL);
    }

    public function canInspectRequests(int $userId): bool
    {
        return $this->hasPermission($userId, P::INSPECT);
    }

    public function employeeIdForUser(int $userId): ?int
    {
        if (! array_key_exists($userId, $this->employeeIds)) {
            $employee = $this->employeeForUser($userId);
            $this->employeeIds[$userId] = $employee === null ? null : (int) $employee->id;
        }

        return $this->employeeIds[$userId];
    }

    public function hasActiveTireAssignmentForUser(int $userId): bool
    {
        $employeeId = $this->employeeIdForUser($userId);
        return $employeeId !== null && $this->hasActiveTireAssignmentForEmployee($employeeId);
    }

    /** @return list<object> */
    public function getMyVehicles(int $userId): array
    {
        if (! $this->db->tableExists('vehicles')) {
            return [];
        }

        $employeeId = $this->employeeIdForUser($userId);
        $tireVehicleIds = $employeeId === null ? [] : $this->activeTireVehicleIdsForEmployee($employeeId);

        // If the logged-in employee is explicitly responsible for tires, use
        // the vehicles where those tires are installed, even if their account
        // also has view-all rights or another active vehicle assignment.
        if ($tireVehicleIds !== []) {
            return $this->db->table('vehicles')
                ->whereIn('id', $tireVehicleIds)
                ->where('deleted_at', null)
                ->whereIn('status', ['active', 'under_maintenance'])
                ->orderBy('plate_number', 'ASC')
                ->get()->getResult();
        }

        if ($this->canViewAll($userId)) {
            return $this->db->table('vehicles')
                ->where('status', 'active')
                ->where('deleted_at', null)
                ->orderBy('plate_number', 'ASC')
                ->get()->getResult();
        }

        if ($employeeId === null) return [];

        $vehicleIds = $this->assignedVehicleIdsForEmployee($employeeId);
        if ($vehicleIds === []) return [];

        return $this->db->table('vehicles')
            ->whereIn('id', $vehicleIds)
            ->where('deleted_at', null)
            ->whereIn('status', ['active', 'under_maintenance'])
            ->orderBy('plate_number', 'ASC')
            ->get()->getResult();
    }

    /** @return list<object> */
    public function getActiveTrailers(): array
    {
        if (! $this->db->tableExists('vehicles')) {
            return [];
        }

        return $this->db->table('vehicles')
            ->where('vehicle_type', 'trailer')
            ->where('status', 'active')
            ->where('deleted_at', null)
            ->orderBy('plate_number', 'ASC')
            ->get()->getResult();
    }

    /** Returns only active trailers linked to the current employee's assignments. @return list<object> */
    public function getMyTrailers(int $userId): array
    {
        if (! $this->db->tableExists('vehicles')) return [];

        $employeeId = $this->employeeIdForUser($userId);
        if ($employeeId === null) {
            return $this->canViewAll($userId) ? $this->getActiveTrailers() : [];
        }

        $vehicleIds = [];
        if ($this->db->tableExists('vehicle_assignments')) {
            $rows = $this->db->table('vehicle_assignments')
                ->select('vehicle_id')
                ->where('employee_id', $employeeId)
                ->where('status', 'Active')
                ->where('return_date', null)
                ->where('deleted_at', null)
                ->get()->getResultArray();
            $vehicleIds = array_map(static fn (array $row): int => (int) $row['vehicle_id'], $rows);
        }

        $vehicleIds = array_values(array_unique(array_filter(
            array_merge($vehicleIds, $this->activeTireVehicleIdsForEmployee($employeeId)),
            static fn (int $id): bool => $id > 0
        )));
        if ($vehicleIds === []) return $this->canViewAll($userId) ? $this->getActiveTrailers() : [];

        return $this->db->table('vehicles')
            ->whereIn('id', $vehicleIds)
            ->where('vehicle_type', 'trailer')
            ->where('status', 'active')
            ->where('deleted_at', null)
            ->orderBy('plate_number', 'ASC')
            ->get()->getResult();
    }

    public function canSelectTrailer(int $userId, int $trailerId): bool
    {
        foreach ($this->getMyTrailers($userId) as $trailer) {
            if ((int) $trailer->id === $trailerId) return true;
        }

        return false;
    }

    public function canSelectVehicle(int $userId, int $vehicleId): bool
    {
        foreach ($this->getMyVehicles($userId) as $vehicle) {
            if ((int) $vehicle->id === $vehicleId) {
                return true;
            }
        }

        return false;
    }

    /**
     * Restricts an aliased tire_requests builder to the current user's records.
     * The legacy requested_by column is included so pre-portal daily-check rows
     * remain visible to their creator after the table is expanded.
     */
    public function scopeRequests(object $query, int $userId, string $alias = 'tr'): object
    {
        if ($this->canViewAll($userId) || $this->canInspectRequests($userId)) {
            return $query;
        }

        $hasOwnerColumn = $this->db->fieldExists('requested_by_user_id', 'tire_requests');
        $hasLegacyOwner = $this->db->fieldExists('requested_by', 'tire_requests');
        $hasEmployeeColumn = $this->db->fieldExists('driver_employee_id', 'tire_requests');
        if (! $hasOwnerColumn && ! $hasLegacyOwner && ! $hasEmployeeColumn) return $query->where('1', '0');

        $query->groupStart();
        $hasCondition = false;
        if ($hasOwnerColumn) { $query->where($alias . '.requested_by_user_id', $userId); $hasCondition = true; }
        if ($hasLegacyOwner) {
            if ($hasCondition) $query->orWhere($alias . '.requested_by', $userId);
            else $query->where($alias . '.requested_by', $userId);
            $hasCondition = true;
        }
        $employeeId = $this->employeeIdForUser($userId);
        if ($employeeId !== null && $hasEmployeeColumn) {
            if ($hasCondition) $query->orWhere($alias . '.driver_employee_id', $employeeId);
            else $query->where($alias . '.driver_employee_id', $employeeId);
        }
        $query->groupEnd();

        return $query;
    }

    public function openRequestCount(int $userId): int
    {
        $builder = $this->db->table('tire_requests tr')
            ->whereIn('tr.status', \App\Modules\Tire\Constants\TireRequestStatus::OPEN)
            ->where('tr.deleted_at', null);
        $this->scopeRequests($builder, $userId);

        return (int) $builder->countAllResults();
    }

    public function pendingInspectionCount(): int
    {
        if (! $this->db->tableExists('tire_requests')) return 0;

        return (int) $this->db->table('tire_requests')
            ->whereIn('status', [\App\Modules\Tire\Constants\TireRequestStatus::PENDING, \App\Modules\Tire\Constants\TireRequestStatus::SUBMITTED, 'REQUESTED'])
            ->where('deleted_at', null)
            ->countAllResults();
    }

    private function employeeForUser(int $userId): ?object
    {
        if (! $this->db->tableExists('employees')) {
            return null;
        }

        return $this->db->table('employees')
            ->select('id, department_id, employment_status')
            ->where('user_id', $userId)
            ->where('deleted_at', null)
            ->orderBy('id', 'DESC')
            ->get(1)->getRow();
    }

    private function hasActiveTireAssignmentForEmployee(int $employeeId): bool
    {
        return $this->activeTireVehicleIdsForEmployee($employeeId) !== [];
    }

    /** @return list<int> */
    private function assignedVehicleIdsForEmployee(int $employeeId): array
    {
        if ($employeeId < 1) return [];

        $vehicleIds = [];
        if ($this->db->tableExists('vehicle_assignments')) {
            $rows = $this->db->table('vehicle_assignments')
                ->select('vehicle_id')
                ->where('employee_id', $employeeId)
                ->where('status', 'Active')
                ->where('return_date', null)
                ->where('deleted_at', null)
                ->get()->getResultArray();
            $vehicleIds = array_merge($vehicleIds, array_map(static fn (array $row): int => (int) $row['vehicle_id'], $rows));
        }

        return array_values(array_unique(array_filter($vehicleIds, static fn (int $id): bool => $id > 0)));
    }

    /** @return list<int> */
    private function activeTireVehicleIdsForEmployee(int $employeeId): array
    {
        if ($employeeId < 1 || ! $this->db->tableExists('tire_assignments')
            || ! $this->db->fieldExists('employee_id', 'tire_assignments')
            || ! $this->db->fieldExists('vehicle_id', 'tire_assignments')
            || ! $this->db->fieldExists('status', 'tire_assignments')
            || ! $this->db->fieldExists('deleted_at', 'tire_assignments')) {
            return [];
        }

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
}
