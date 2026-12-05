<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Bsc\Entities\Unit;
use App\Modules\Bsc\Services\UnitService;
use App\Modules\Tire\Models\TirePolicyParametersModel;
use App\Modules\Tire\Entities\TirePolicyParameter;
use App\Modules\Tire\Services\TirePolicyService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Config\Services;

class TirePolicyServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $refresh = true;
    protected $migrate = false;
    protected $namespace = 'App';

    protected TirePolicyService $service;
    protected TirePolicyParametersModel $modelMock;
    protected UnitService $unitServiceMock;

    protected function setUp(): void
    {
        parent::setUp();
        Services::resetSingle('validation');

        $this->modelMock = $this->createMock(TirePolicyParametersModel::class);
        $this->unitServiceMock = $this->createMock(UnitService::class);
        $this->service = new TirePolicyService($this->modelMock, $this->unitServiceMock);
    }

    protected function tearDown(): void
    {
        $db = \Config\Database::connect();
        while ($db->transDepth > 0) {
            $db->transRollback();
        }

        parent::tearDown();
    }

    public function testUnitsForSelectKeepsActiveAndSelectedInactiveUnits(): void
    {
        $active = new Unit(['id' => 1, 'name' => 'Kilometer', 'symbol' => 'km', 'is_active' => true]);
        $selectedInactive = new Unit(['id' => 2, 'name' => 'Bar', 'symbol' => 'bar', 'is_active' => false]);
        $otherInactive = new Unit(['id' => 3, 'name' => 'Old unit', 'symbol' => 'old', 'is_active' => false]);
        $this->unitServiceMock->expects($this->once())
            ->method('all')
            ->willReturn([$active, $selectedInactive, $otherInactive]);

        $this->assertSame([$active, $selectedInactive], $this->service->unitsForSelect(2));
    }

    public function testCreateRequiresNumericValueForNumberPolicy(): void
    {
        $this->modelMock->expects($this->never())->method('parameterCodeExists');

        $result = $this->service->create([
            'parameter_code' => 'truck_limit_km',
            'parameter_name' => 'Truck limit',
            'value_type' => 'number',
            'value_number' => '',
            'value_text' => '',
            'unit_id' => '',
            'effective_date' => date('Y-m-d'),
            'description' => '',
            'is_active' => '1',
        ], 7);

        $this->assertFalse($result['success']);
        $this->assertSame(['Enter a numeric value.'], $result['errors']);
    }

    public function testCreateRequiresTextValueForTextPolicy(): void
    {
        $this->modelMock->expects($this->never())->method('parameterCodeExists');

        $result = $this->service->create([
            'parameter_code' => 'allowed_service_point',
            'parameter_name' => 'Allowed service point',
            'value_type' => 'text',
            'value_number' => '',
            'value_text' => '',
            'unit_id' => '',
            'effective_date' => date('Y-m-d'),
            'description' => '',
            'is_active' => '1',
        ], 7);

        $this->assertFalse($result['success']);
        $this->assertSame(['Enter a text value.'], $result['errors']);
    }

    public function testCreateRejectsDuplicatePolicyCodeAfterValidatingItsUnit(): void
    {
        $unit = new Unit(['id' => 1, 'name' => 'Bar', 'symbol' => 'bar', 'is_active' => true]);
        $this->unitServiceMock->expects($this->once())->method('find')->with(1)->willReturn($unit);
        $this->modelMock->expects($this->once())
            ->method('parameterCodeExists')
            ->with('standard-pressure', null)
            ->willReturn(true);
        $this->modelMock->expects($this->never())->method('insert');

        $result = $this->service->create([
            'parameter_code' => ' Standard-Pressure ',
            'parameter_name' => 'Standard pressure',
            'value_type' => 'number',
            'value_number' => '8.5',
            'value_text' => '',
            'unit_id' => '1',
            'effective_date' => date('Y-m-d'),
            'description' => '',
            'is_active' => '1',
        ], 7);

        $this->assertFalse($result['success']);
        $this->assertSame(['Parameter code must be unique.'], $result['errors']);
    }

    public function testCreateRequiresAUnitForNumericPolicyValues(): void
    {
        $this->unitServiceMock->expects($this->never())->method('find');

        $result = $this->service->create([
            'parameter_code' => 'standard-pressure',
            'parameter_name' => 'Standard pressure',
            'value_type' => 'number',
            'value_number' => '8.5',
            'value_text' => '',
            'unit_id' => '',
            'effective_date' => date('Y-m-d'),
            'description' => '',
            'is_active' => '1',
        ], 7);

        $this->assertFalse($result['success']);
        $this->assertSame(['Choose a unit from BSC Units.'], $result['errors']);
    }

    public function testCreateRejectsInactiveUnitForANewNumericPolicy(): void
    {
        $unit = new Unit(['id' => 4, 'name' => 'Old unit', 'symbol' => 'old', 'is_active' => false]);
        $this->unitServiceMock->expects($this->once())->method('find')->with(4)->willReturn($unit);
        $this->modelMock->expects($this->never())->method('parameterCodeExists');

        $result = $this->service->create([
            'parameter_code' => 'truck-limit-value',
            'parameter_name' => 'Truck limit value',
            'value_type' => 'number',
            'value_number' => '70000.0',
            'value_text' => '',
            'unit_id' => '4',
            'effective_date' => date('Y-m-d'),
            'description' => '',
            'is_active' => '1',
        ], 7);

        $this->assertFalse($result['success']);
        $this->assertSame(['Choose an active unit from BSC Units.'], $result['errors']);
    }

    public function testFindByHashIdRefreshesTheUnitLabelFromBsc(): void
    {
        $parameter = new TirePolicyParameter([
            'id' => 5,
            'unit_id' => 2,
            'unit_name' => 'Old unit name',
            'unit_symbol' => 'old',
        ]);
        $currentUnit = new Unit(['id' => 2, 'name' => 'Kilometre', 'symbol' => 'km', 'is_active' => true]);
        $this->modelMock->expects($this->once())->method('findByHashId')->with('policy-hash')->willReturn($parameter);
        $this->unitServiceMock->expects($this->once())->method('find')->with(2)->willReturn($currentUnit);

        $result = $this->service->findByHashId('policy-hash');

        $this->assertSame($parameter, $result);
        $this->assertSame('Kilometre', $result->current_unit_name);
        $this->assertSame('km', $result->current_unit_symbol);
    }

    public function testCreateRejectsNumericValuesWithTooManyDecimalPlaces(): void
    {
        $unit = new Unit(['id' => 2, 'name' => 'Bar', 'symbol' => 'bar', 'is_active' => true]);
        $this->unitServiceMock->expects($this->once())->method('find')->with(2)->willReturn($unit);
        $this->modelMock->expects($this->never())->method('parameterCodeExists');
        $this->modelMock->expects($this->never())->method('insert');

        $result = $this->service->create([
            'parameter_code' => 'pressure_limit',
            'parameter_name' => 'Pressure limit',
            'value_type' => 'number',
            'value_number' => '8.12345',
            'value_text' => '',
            'unit_id' => '2',
            'effective_date' => date('Y-m-d'),
            'description' => '',
            'is_active' => '1',
        ], 7);

        $this->assertFalse($result['success']);
        $this->assertSame([
            'Numeric values can have at most 11 digits before and 4 digits after the decimal point.',
        ], $result['errors']);
    }

    public function testSetActiveRejectsInvalidStatusBeforeLookingUpPolicy(): void
    {
        $this->modelMock->expects($this->never())->method('findByHashId');

        $result = $this->service->setActive('policy-hash', 2, 7);

        $this->assertSame([
            'success' => false,
            'errors' => ['Choose a valid active or inactive status.'],
        ], $result);
    }
}
