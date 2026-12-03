<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Models\TireAssignmentsModel;
use CodeIgniter\Database\BaseConnection;

/**
 * Service facade for the tire assignment workflow.
 * Assignment queries and workflow operations are implemented by the model;
 * this facade preserves the existing service API for controllers and callers.
 */
class TireAssignmentService
{
    private TireAssignmentsModel $model;

    public function __construct(?BaseConnection $db = null, ?callable $permissionChecker = null, ?callable $currentUserIdResolver = null)
    {
        $this->model = new TireAssignmentsModel($db, $permissionChecker, $currentUserIdResolver);
    }

    public function resolveDriverForVehicle(int $vehicleId): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function searchAssignableEmployees(string $q, string $scope = 'transport', ?int $vehicleId = null): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function searchReassignmentEmployees(string $q): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function activeEmployeeOptions(): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function validateEmployeeForAssignment(int $employeeId, int $vehicleId, bool $override): void { $this->forward(__FUNCTION__, func_get_args()); }
    public function buildEmployeeSnapshot(int $employeeId): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function backfillAssignmentDrivers(): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function changeAssignmentDriver(int $assignmentId, int $newEmployeeId, string $reason): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function flushPendingAudits(): void { $this->forward(__FUNCTION__, func_get_args()); }
    public function setCallerOwnsTransaction(bool $ownsTransaction): void { $this->forward(__FUNCTION__, func_get_args()); }
    public function discardPendingAudits(): void { $this->forward(__FUNCTION__, func_get_args()); }
    public function listAssignments(array $filters = []): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function vehicleOptions(): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function assignmentEmployeeOptions(): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function activePositionOptions(): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function assignmentPositionOptions(int $vehicleId): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function availableTires(string $search = '', int $limit = 0): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function positionsForVehicle(int $vehicleId): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function currentAssignment(int $tireId): ?object { return $this->forward(__FUNCTION__, func_get_args()); }
    public function tireByHashId(string $hashId): ?object { return $this->forward(__FUNCTION__, func_get_args()); }
    public function assignmentByHashId(string $hashId): ?object { return $this->forward(__FUNCTION__, func_get_args()); }
    public function vehicleByHashId(string $hashId): ?object { return $this->forward(__FUNCTION__, func_get_args()); }
    public function updateVehicleCurrentOdometer(int $vehicleId, mixed $value, ?int $userId = null): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function assignmentHistory(int $tireId): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function vehicleCard(int $vehicleId): ?array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function assignTire(array $input, ?int $userId, bool $fromTireMaster = false, ?int $knownTireId = null, bool $allowUnassignedDriver = false): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function previewAssignment(array $input): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function removeTire(string $hashId, array $input, ?int $userId): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function reassignTire(string $hashId, array $input, ?int $userId): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function validateTireAvailability(object $tire, bool $fromTireMaster = false, bool $ignoreActive = false): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function validatePositionAvailability(int $positionId, ?int $vehicleId): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function validateVehiclePositionMatch(?string $vehicleAsset, object $position): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function validateSameAxleCompatibility(object $tire, int $vehicleId, string $newPositionCode, bool $ack = false): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function validateLongStoredRule(object $tire, ?string $assetType, bool $approved = false): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function axleMismatchPositions(int $vehicleId): array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function isTreadBelowMinimum(?float $tread, string $assetType): bool { return $this->forward(__FUNCTION__, func_get_args()); }
    public function getActiveAssignmentForTire(int $tireId): ?object { return $this->forward(__FUNCTION__, func_get_args()); }
    public function getVehicleTireCard(int $vehicleId): ?array { return $this->forward(__FUNCTION__, func_get_args()); }
    public function computeActiveSegmentKm(object $assignment): float { return $this->forward(__FUNCTION__, func_get_args()); }
    public function computeDisplayedTotalKm(int $tireId): float { return $this->forward(__FUNCTION__, func_get_args()); }
    public function syncTireSnapshot(int $tireId, int $assignmentId, ?int $vehicleId, int $positionId, string $date, ?float $odometer, ?float $pressure, ?float $tread): void { $this->forward(__FUNCTION__, func_get_args()); }
    public function calculateActiveSegmentKm(object $assignment): float { return $this->forward(__FUNCTION__, func_get_args()); }
    public function calculateTotalTireLifeKm(int $tireId, ?float $activeSegment = null): float { return $this->forward(__FUNCTION__, func_get_args()); }
    public function activityLogs(array $filters = []): array { return $this->forward(__FUNCTION__, func_get_args()); }

    private function forward(string $name, array $arguments): mixed
    {
        if (! is_callable([$this->model, $name])) {
            throw new \BadMethodCallException(sprintf('Unknown tire assignment operation: %s', $name));
        }

        return $this->model->{$name}(...$arguments);
    }

    /** Pass any future service operation and its arguments through to the model. */
    public function __call(string $name, array $arguments): mixed
    {
        return $this->forward($name, $arguments);
    }
}
