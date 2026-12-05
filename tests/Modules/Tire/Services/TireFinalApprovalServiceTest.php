<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Models\TireFinalWorkflowModel;
use App\Modules\Tire\Services\TireAssignmentService;
use App\Modules\Tire\Services\TireFinalApprovalService;
use App\Modules\Tire\Services\TireFinalWorkflowService;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

class TireFinalApprovalServiceTest extends CIUnitTestCase
{
    public function testActiveMechanicsAreForwardedToTheWorkflow(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $assignments = $this->createMock(TireAssignmentService::class);
        $model = $this->createMock(TireFinalWorkflowModel::class);
        $mechanics = [(object) ['id' => 12, 'name' => 'Mechanic']];
        $model->expects($this->once())->method('useConnection')->with($db);
        $model->expects($this->once())->method('getActiveMechanics')->willReturn($mechanics);
        $workflow = new TireFinalWorkflowService($db, $assignments, $model);

        $reflection = new ReflectionClass(TireFinalApprovalService::class);
        $service = $reflection->newInstanceWithoutConstructor();
        $reflection->getProperty('workflow')->setValue($service, $workflow);

        $this->assertSame($mechanics, $service->activeMechanics());
    }
}
