<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Constants\TireRequestPermissions;
use App\Modules\Tire\Models\TireAccessModel;
use App\Modules\Tire\Services\TireAccessService;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use Closure;
use ReflectionClass;

class TireAccessServiceTest extends CIUnitTestCase
{
    public function testPermissionHelpersUseTheConfiguredPermissionChecker(): void
    {
        $calls = [];
        $reflection = new ReflectionClass(TireAccessService::class);
        $service = $reflection->newInstanceWithoutConstructor();
        $checker = $reflection->getProperty('permissionChecker');
        $checker->setValue($service, Closure::fromCallable(
            static function (string $permission, int $userId) use (&$calls): bool {
                $calls[] = [$permission, $userId];

                return $permission === TireRequestPermissions::VIEW_ALL;
            }
        ));

        $this->assertTrue($service->canViewAll(17));
        $this->assertFalse($service->canInspectRequests(17));
        $this->assertSame([
            [TireRequestPermissions::VIEW_ALL, 17],
            [TireRequestPermissions::INSPECT, 17],
        ], $calls);
    }

    public function testRequestScopeDataMarksViewAllUsersAsUnrestricted(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $db->method('tableExists')->with('employees')->willReturn(false);
        $model = $this->createMock(TireAccessModel::class);
        $scope = ['user_id' => 22, 'unrestricted' => true, 'employee_id' => null];
        $model->expects($this->once())->method('getRequestScope')->with(22, true, null)->willReturn($scope);

        $reflection = new ReflectionClass(TireAccessService::class);
        $service = $reflection->newInstanceWithoutConstructor();
        $reflection->getProperty('db')->setValue($service, $db);
        $reflection->getProperty('model')->setValue($service, $model);
        $reflection->getProperty('permissionChecker')->setValue($service, Closure::fromCallable(
            static fn (string $permission, int $userId): bool => $permission === TireRequestPermissions::VIEW_ALL && $userId === 22
        ));

        $this->assertSame($scope, $service->requestScopeData(22));
    }

    public function testInvalidUserCannotAccessTireModule(): void
    {
        $service = (new ReflectionClass(TireAccessService::class))->newInstanceWithoutConstructor();

        $this->assertFalse($service->canAccessTireModule(0));
    }

    public function testViewAllPermissionGrantsAccessBeforeEmployeeLookup(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $db->expects($this->exactly(2))->method('tableExists')->willReturn(true);
        $reflection = new ReflectionClass(TireAccessService::class);
        $service = $reflection->newInstanceWithoutConstructor();
        $reflection->getProperty('db')->setValue($service, $db);
        $reflection->getProperty('permissionChecker')->setValue($service, Closure::fromCallable(
            static fn (string $permission, int $userId): bool => $permission === TireRequestPermissions::VIEW_ALL && $userId === 33
        ));

        $this->assertTrue($service->canAccessTireModule(33));
    }

    public function testViewAllScopeReturnsAllActiveVehicles(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $db->method('tableExists')->willReturnCallback(static fn (string $table): bool => $table === 'vehicles');
        $model = $this->createMock(TireAccessModel::class);
        $vehicles = [(object) ['id' => 14, 'plate_number' => 'AA-014']];
        $model->expects($this->once())
            ->method('getVehicles')
            ->with([], true, ['active'])
            ->willReturn($vehicles);
        $reflection = new ReflectionClass(TireAccessService::class);
        $service = $reflection->newInstanceWithoutConstructor();
        $reflection->getProperty('db')->setValue($service, $db);
        $reflection->getProperty('model')->setValue($service, $model);
        $reflection->getProperty('permissionChecker')->setValue($service, Closure::fromCallable(
            static fn (string $permission, int $userId): bool => $permission === TireRequestPermissions::VIEW_ALL && $userId === 34
        ));

        $this->assertSame($vehicles, $service->getMyVehicles(34));
    }
}
