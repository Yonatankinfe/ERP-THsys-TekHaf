<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use CodeIgniter\Database\BaseConnection;

/** Final-authority review operations for forwarded tire inspections. */
final class TireFinalApprovalService
{
    private TireFinalWorkflowService $workflow;

    public function __construct(?BaseConnection $db = null, ?TireAssignmentService $assignments = null)
    {
        $this->workflow = new TireFinalWorkflowService($db, $assignments);
    }

    public function finalQueue(array $filters = []): array { return $this->workflow->finalQueue($filters); }
    public function context(string $hashId): ?object { return $this->workflow->context($hashId); }
    public function availableTires(): array { return $this->workflow->availableTires(); }
    public function cannibalizableTires(): array { return $this->workflow->cannibalizableTires(); }
    public function trailerOptions(): array { return $this->workflow->trailerOptions(); }
    public function activeTrailerPositions(): array { return $this->workflow->activeTrailerPositions(); }
    public function activeMechanics(): array { return $this->workflow->activeMechanics(); }
    public function vehicleType(int $vehicleId): ?object { return $this->workflow->vehicleType($vehicleId); }
    public function freePositions(int $vehicleId, string $assetType): array { return $this->workflow->freePositions($vehicleId, $assetType); }
    public function requestHashById(int $requestId): ?object { return $this->workflow->requestHashById($requestId); }
    public function workOrderOptions(int $vehicleId): array { return $this->workflow->workOrderOptions($vehicleId); }
    public function approve(string $hashId, int $userId, array $input): array { return $this->workflow->approve($hashId, $userId, $input); }
    public function reject(string $hashId, int $userId, string $reason): array { return $this->workflow->reject($hashId, $userId, $reason); }
}
