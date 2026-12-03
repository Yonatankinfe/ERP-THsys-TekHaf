<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Config\TireAccess as TireAccessConfig;
use App\Modules\Tire\Constants\TireRequestPermissions as P;
use App\Modules\Tire\Models\TireAccessModel;
use CodeIgniter\Database\BaseConnection;
use Closure;

/** The single access gate and query scope for the tire request portal. */
final class TireAccessService
{
    private BaseConnection $db;
    private ?Closure $permissionChecker;
    private TireAccessModel $model;

    /** @var array<int, int|null> */
    private array $employeeIds = [];

    public function __construct(?BaseConnection $db = null, ?callable $permissionChecker = null)
    {
        $this->db = $db ?? db_connect();
        $this->permissionChecker = $permissionChecker === null ? null : Closure::fromCallable($permissionChecker);
        $this->model = model(TireAccessModel::class);
        $this->model->useConnection($this->db);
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

        $user = $this->model->findUserFlags($userId);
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

        $hasVehicleAssignment = $this->db->tableExists('vehicle_assignments')
            && $this->model->hasActiveVehicleAssignment((int) $employee->id);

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
            return $this->model->getVehicles($tireVehicleIds, false, ['active', 'under_maintenance']);
        }

        if ($this->canViewAll($userId)) {
            return $this->model->getVehicles([], true, ['active']);
        }

        if ($employeeId === null) return [];

        $vehicleIds = $this->assignedVehicleIdsForEmployee($employeeId);
        if ($vehicleIds === []) return [];

        return $this->model->getVehicles($vehicleIds, false, ['active', 'under_maintenance']);
    }

    /** @return list<object> */
    public function getActiveTrailers(): array
    {
        if (! $this->db->tableExists('vehicles')) {
            return [];
        }

        return $this->model->getVehicles([], true, ['active'], true);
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
            $vehicleIds = $this->model->getVehicleAssignmentIds($employeeId);
        }

        $vehicleIds = array_values(array_unique(array_filter(
            array_merge($vehicleIds, $this->activeTireVehicleIdsForEmployee($employeeId)),
            static fn (int $id): bool => $id > 0
        )));
        if ($vehicleIds === []) return $this->canViewAll($userId) ? $this->getActiveTrailers() : [];

        return $this->model->getVehicles($vehicleIds, false, ['active'], true);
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

        $employeeId = $this->employeeIdForUser($userId);
        $unrestricted = $this->canViewAll($userId) || $this->canInspectRequests($userId);

        return $this->model->scopeRequests($query, $userId, $alias, $unrestricted, $employeeId);
    }

    /** @return array{user_id: int, unrestricted: bool, employee_id: ?int} */
    public function requestScopeData(int $userId): array
    {
        return $this->model->getRequestScope(
            $userId,
            $this->canViewAll($userId) || $this->canInspectRequests($userId),
            $this->employeeIdForUser($userId)
        );
    }

    public function openRequestCount(int $userId): int
    {
        $employeeId = $this->employeeIdForUser($userId);
        $unrestricted = $this->canViewAll($userId) || $this->canInspectRequests($userId);

        return $this->model->countOpenRequests($userId, $unrestricted, $employeeId);
    }

    public function pendingInspectionCount(): int
    {
        if (! $this->db->tableExists('tire_requests')) return 0;

        return $this->model->countPendingInspectionRequests();
    }

    private function employeeForUser(int $userId): ?object
    {
        if (! $this->db->tableExists('employees')) {
            return null;
        }

        return $this->model->findEmployeeForUser($userId);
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
            $vehicleIds = array_merge($vehicleIds, $this->model->getVehicleAssignmentIds($employeeId));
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

        return $this->model->getActiveTireVehicleIds($employeeId);
    }
}
