<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Models\TireSpecificationsModel;
use App\Modules\Tire\Entities\TireSpecification;
use App\Modules\Tire\Services\TireBrandService;
use App\Modules\Tire\Services\TirePolicyService;
use App\Modules\Tire\Services\TireSpecificationService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Services;

class TireSpecificationServiceTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Services::resetSingle('validation');
    }

    public function testPolicyDefaultsUseActiveCurrentValuesAndTheirUnits(): void
    {
        $model = $this->createMock(TireSpecificationsModel::class);
        $brandService = $this->createMock(TireBrandService::class);
        $policyService = $this->createMock(TirePolicyService::class);
        $policyService->method('all')->willReturn([
            (object) [
                'parameter_code' => 'standard_tire_pressure',
                'value_number' => 8.8,
                'current_unit_symbol' => 'psi',
                'unit_symbol' => 'bar',
                'is_active' => true,
                'effective_date' => date('Y-m-d'),
            ],
            (object) [
                'parameter_code' => 'minimum_truck_tread_depth',
                'value_number' => 3.2,
                'current_unit_symbol' => null,
                'unit_symbol' => 'mm',
                'is_active' => true,
                'effective_date' => date('Y-m-d'),
            ],
            (object) [
                'parameter_code' => 'minimum_trailer_tread_depth',
                'value_number' => 2.5,
                'unit_symbol' => 'mm',
                'is_active' => true,
                'effective_date' => date('Y-m-d', strtotime('+1 day')),
            ],
        ]);
        $service = new TireSpecificationService($model, $brandService, $policyService);

        $defaults = $service->policyDefaults();

        $this->assertSame(8.8, $defaults['standard_tire_pressure']);
        $this->assertSame('psi', $defaults['standard_tire_pressure_unit']);
        $this->assertSame(3.2, $defaults['minimum_truck_tread_depth']);
        $this->assertSame('mm', $defaults['minimum_truck_tread_unit']);
        $this->assertNull($defaults['minimum_trailer_tread_depth']);
    }

    public function testForSelectMergesSpecificationOverridesWithPolicyDefaults(): void
    {
        $model = $this->createMock(TireSpecificationsModel::class);
        $brandService = $this->createMock(TireBrandService::class);
        $policyService = $this->createMock(TirePolicyService::class);
        $specification = new TireSpecification([
            'standard_pressure' => null,
            'minimum_truck_tread_mm' => 2.8,
            'minimum_trailer_tread_mm' => null,
        ]);
        $model->expects($this->once())->method('getActiveForSelect')->willReturn([$specification]);
        $policyService->method('all')->willReturn([
            (object) ['parameter_code' => 'standard_tire_pressure', 'value_number' => 8.7, 'is_active' => true, 'effective_date' => date('Y-m-d'), 'unit_symbol' => 'bar'],
            (object) ['parameter_code' => 'minimum_truck_tread_depth', 'value_number' => 3.0, 'is_active' => true, 'effective_date' => date('Y-m-d'), 'unit_symbol' => 'mm'],
            (object) ['parameter_code' => 'minimum_trailer_tread_depth', 'value_number' => 1.6, 'is_active' => true, 'effective_date' => date('Y-m-d'), 'unit_symbol' => 'mm'],
        ]);
        $service = new TireSpecificationService($model, $brandService, $policyService);

        $result = $service->forSelect();

        $this->assertSame([$specification], $result);
        $this->assertSame(8.7, $specification->effective_standard_pressure);
        $this->assertSame(2.8, $specification->effective_minimum_truck_tread_mm);
        $this->assertSame(1.6, $specification->effective_minimum_trailer_tread_mm);
        $this->assertSame('bar', $specification->standard_pressure_unit);
    }

    public function testFindByHashIdReturnsNullWhenSpecificationDoesNotExist(): void
    {
        $model = $this->createMock(TireSpecificationsModel::class);
        $model->expects($this->once())->method('findByHashId')->with('missing-spec')->willReturn(null);
        $service = new TireSpecificationService(
            $model,
            $this->createMock(TireBrandService::class),
            $this->createMock(TirePolicyService::class)
        );

        $this->assertNull($service->findByHashId('missing-spec'));
    }

    public function testItemOptionsRequestsTireCategoriesFromTheModel(): void
    {
        $model = $this->createMock(TireSpecificationsModel::class);
        $items = [(object) ['id' => 9, 'title' => 'Tire inventory item']];
        $model->expects($this->once())
            ->method('getTireInventoryItemOptions')
            ->with(
                \App\Modules\Tire\Constants\TireMasterValues::TIRE_CATEGORY_NAMES,
                \App\Modules\Tire\Constants\TireMasterValues::TIRE_CATEGORY_TYPES
            )
            ->willReturn($items);
        $service = new TireSpecificationService(
            $model,
            $this->createMock(TireBrandService::class),
            $this->createMock(TirePolicyService::class)
        );

        $this->assertSame($items, $service->itemOptions());
    }

    public function testDeleteRemovesSpecificationFoundByHashId(): void
    {
        $model = $this->createMock(TireSpecificationsModel::class);
        $specification = new TireSpecification(['id' => 18, 'hash_id' => 'spec-hash']);
        $model->expects($this->once())->method('findByHashId')->with('spec-hash')->willReturn($specification);
        $model->expects($this->once())->method('delete')->with(18)->willReturn(true);
        $service = new TireSpecificationService(
            $model,
            $this->createMock(TireBrandService::class),
            $this->createMock(TirePolicyService::class)
        );

        $this->assertTrue($service->delete('spec-hash'));
    }

    public function testUpdateReturnsNotFoundWithoutCheckingBrandOrInventory(): void
    {
        $model = $this->createMock(TireSpecificationsModel::class);
        $model->expects($this->once())->method('findByHashId')->with('missing-spec')->willReturn(null);
        $model->expects($this->never())->method('findActiveTireInventoryItem');
        $brandService = $this->createMock(TireBrandService::class);
        $brandService->expects($this->never())->method('findByHashId');
        $service = new TireSpecificationService(
            $model,
            $brandService,
            $this->createMock(TirePolicyService::class)
        );

        $result = $service->update('missing-spec', [], 7);

        $this->assertSame(['success' => false, 'message' => 'Tire specification not found.'], $result);
    }
}
