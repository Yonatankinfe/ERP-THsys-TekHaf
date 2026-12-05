<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Entities\TireServiceLocation;
use App\Modules\Tire\Models\TireServiceLocationsModel;
use App\Modules\Tire\Services\TireServiceLocationService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Services;

class TireServiceLocationServiceTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Services::resetSingle('validation');
    }

    public function testSelectableCheckReflectsTheModelLookup(): void
    {
        $model = $this->createMock(TireServiceLocationsModel::class);
        $model->expects($this->exactly(2))
            ->method('findSelectableServicePoint')
            ->with('location-hash')
            ->willReturnOnConsecutiveCalls(
                new TireServiceLocation(['id' => 2, 'is_active' => true, 'is_tire_service_point' => true]),
                null
            );
        $service = new TireServiceLocationService($model);

        $this->assertTrue($service->isSelectableForTireService('location-hash'));
        $this->assertFalse($service->isSelectableForTireService('location-hash'));
    }

    public function testCreateRequiresBranchNameAndLocation(): void
    {
        $model = $this->createMock(TireServiceLocationsModel::class);
        $model->expects($this->never())->method('branchNameExists');
        $service = new TireServiceLocationService($model);

        $result = $service->create([], 7);

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey(0, $result['errors']);
        $this->assertArrayHasKey(1, $result['errors']);
    }

    public function testUpdateReturnsNotFoundForUnknownLocation(): void
    {
        $model = $this->createMock(TireServiceLocationsModel::class);
        $model->expects($this->once())->method('findByHashId')->with('missing')->willReturn(null);
        $model->expects($this->never())->method('save');
        $service = new TireServiceLocationService($model);

        $this->assertSame(
            ['success' => false, 'message' => 'Tire service location not found.'],
            $service->update('missing', [], 7)
        );
    }

    public function testCreateSavesApprovedServiceLocationFields(): void
    {
        $model = $this->createMock(TireServiceLocationsModel::class);
        $model->expects($this->once())->method('branchNameExists')->with('Central Garage', null)->willReturn(false);
        $model->expects($this->once())->method('generateUniqueHashId')->willReturn('location-hash');
        $model->expects($this->once())->method('save')->with($this->callback(
            static fn (array $data): bool => $data['branch_name'] === 'Central Garage'
                && $data['location'] === 'Industrial Area'
                && $data['is_tire_service_point'] === 1
                && $data['is_active'] === 1
                && $data['remarks'] === null
                && $data['updated_by'] === 21
                && $data['hash_id'] === 'location-hash'
                && $data['created_by'] === 21
        ))->willReturn(true);
        $service = new TireServiceLocationService($model);

        $result = $service->create([
            'branch_name' => ' Central Garage ',
            'location' => ' Industrial Area ',
            'is_tire_service_point' => '1',
            'is_active' => '1',
            'remarks' => ' ',
        ], 21);

        $this->assertSame(['success' => true], $result);
    }

    public function testSelectorUsesOnlyModelApprovedServicePoints(): void
    {
        $model = $this->createMock(TireServiceLocationsModel::class);
        $locations = [new TireServiceLocation(['id' => 5, 'branch_name' => 'Approved point'])];
        $model->expects($this->once())->method('getSelectableServicePoints')->willReturn($locations);
        $service = new TireServiceLocationService($model);

        $this->assertSame($locations, $service->forTireServiceSelect());
    }
}
