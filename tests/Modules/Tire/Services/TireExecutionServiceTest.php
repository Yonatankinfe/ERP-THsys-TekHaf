<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Models\TireFinalWorkflowModel;
use App\Modules\Tire\Services\TireAssignmentService;
use App\Modules\Tire\Services\TireExecutionService;
use App\Modules\Tire\Services\TireFinalWorkflowService;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

class TireExecutionServiceTest extends CIUnitTestCase
{
    public function testServiceLocationsAreForwardedToTheWorkflow(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $assignments = $this->createMock(TireAssignmentService::class);
        $model = $this->createMock(TireFinalWorkflowModel::class);
        $locations = [(object) ['id' => 3, 'branch_name' => 'Main Garage']];
        $model->expects($this->once())->method('useConnection')->with($db);
        $model->expects($this->once())->method('getServiceLocations')->willReturn($locations);
        $workflow = new TireFinalWorkflowService($db, $assignments, $model);

        $reflection = new ReflectionClass(TireExecutionService::class);
        $service = $reflection->newInstanceWithoutConstructor();
        $reflection->getProperty('workflow')->setValue($service, $workflow);

        $this->assertSame($locations, $service->serviceLocations());
    }
}
