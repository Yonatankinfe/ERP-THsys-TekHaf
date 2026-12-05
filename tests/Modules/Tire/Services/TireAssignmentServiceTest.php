<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Models\TireAssignmentsModel;
use App\Modules\Tire\Services\TireAssignmentService;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

class TireAssignmentServiceTest extends CIUnitTestCase
{
    public function testAvailableTiresPassesSearchAndLimitToTheModel(): void
    {
        $model = $this->createMock(TireAssignmentsModel::class);
        $rows = [(object) ['id' => 8, 'serial_no' => 'TM-008']];
        $model->expects($this->once())
            ->method('availableTires')
            ->with('TM-00', 5)
            ->willReturn($rows);

        $reflection = new ReflectionClass(TireAssignmentService::class);
        $service = $reflection->newInstanceWithoutConstructor();
        $reflection->getProperty('model')->setValue($service, $model);

        $this->assertSame($rows, $service->availableTires('TM-00', 5));
    }

    public function testUnknownForwardedOperationThrowsBadMethodCallException(): void
    {
        $model = $this->createMock(TireAssignmentsModel::class);
        $reflection = new ReflectionClass(TireAssignmentService::class);
        $service = $reflection->newInstanceWithoutConstructor();
        $reflection->getProperty('model')->setValue($service, $model);

        $this->expectException(\BadMethodCallException::class);
        $service->notAnAssignmentOperation();
    }

    public function testTreadMinimumCheckIsForwardedToTheAssignmentModel(): void
    {
        $model = $this->createMock(TireAssignmentsModel::class);
        $model->expects($this->once())
            ->method('isTreadBelowMinimum')
            ->with(2.5, 'truck')
            ->willReturn(true);
        $reflection = new ReflectionClass(TireAssignmentService::class);
        $service = $reflection->newInstanceWithoutConstructor();
        $reflection->getProperty('model')->setValue($service, $model);

        $this->assertTrue($service->isTreadBelowMinimum(2.5, 'truck'));
    }
}
