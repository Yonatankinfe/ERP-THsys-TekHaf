<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Constants\TireRequestStatus;
use App\Modules\Tire\Models\TireFinalWorkflowModel;
use App\Modules\Tire\Services\TireAssignmentService;
use App\Modules\Tire\Services\TireFinalWorkflowService;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;

class TireFinalWorkflowServiceTest extends CIUnitTestCase
{
    public function testFinalQueueExpandsAllStatusFilter(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $assignments = $this->createMock(TireAssignmentService::class);
        $model = $this->createMock(TireFinalWorkflowModel::class);
        $filters = ['status' => ' all ', 'vehicle_id' => 9];
        $rows = [(object) ['id' => 4]];

        $model->expects($this->once())->method('useConnection')->with($db);
        $model->expects($this->once())
            ->method('getQueue')
            ->with([
                TireRequestStatus::PENDING_FINAL_APPROVAL,
                TireRequestStatus::AWAITING_PROCUREMENT,
                TireRequestStatus::APPROVED,
                TireRequestStatus::REJECTED,
            ], $filters)
            ->willReturn($rows);
        $service = new TireFinalWorkflowService($db, $assignments, $model);

        $this->assertSame($rows, $service->finalQueue($filters));
    }

    public function testExecutionQueueIncludesApprovedAndInProgressRequests(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $assignments = $this->createMock(TireAssignmentService::class);
        $model = $this->createMock(TireFinalWorkflowModel::class);
        $filters = ['vehicle_id' => 18];
        $rows = [(object) ['id' => 5]];
        $model->expects($this->once())->method('useConnection')->with($db);
        $model->expects($this->once())
            ->method('getQueue')
            ->with([TireRequestStatus::APPROVED, TireRequestStatus::IN_PROGRESS], $filters, true)
            ->willReturn($rows);
        $service = new TireFinalWorkflowService($db, $assignments, $model);

        $this->assertSame($rows, $service->executionQueue($filters));
    }
}
