<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use CodeIgniter\Database\BaseConnection;

/** Atomic workshop execution operations for approved tire requests. */
final class TireExecutionService
{
    private TireFinalWorkflowService $workflow;

    public function __construct(?BaseConnection $db = null, ?TireAssignmentService $assignments = null)
    {
        $this->workflow = new TireFinalWorkflowService($db, $assignments);
    }

    public function executionQueue(array $filters = []): array { return $this->workflow->executionQueue($filters); }
    public function context(string $hashId): ?object { return $this->workflow->context($hashId); }
    public function driversForVehicle(int $vehicleId): array { return $this->workflow->driversForVehicle($vehicleId); }
    public function serviceLocations(): array { return $this->workflow->serviceLocations(); }
    public function execute(string $hashId, int $userId, array $input): array { return $this->workflow->execute($hashId, $userId, $input); }
}
