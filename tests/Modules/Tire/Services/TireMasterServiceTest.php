<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Models\TireStatusHistoryModel;
use App\Modules\Tire\Models\TiresModel;
use App\Modules\Tire\Services\TireAssignmentService;
use App\Modules\Tire\Services\TireMasterService;
use App\Modules\Tire\Services\TireSpecificationService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

class TireMasterServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $refresh = true;
    protected $migrate = false;
    protected $namespace = 'App';

    protected TireMasterService $service;
    protected TiresModel $tiresModelMock;
    protected TireStatusHistoryModel $historyModelMock;
    protected TireSpecificationService $specificationServiceMock;
    protected TireAssignmentService $assignmentServiceMock;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tiresModelMock = $this->createMock(TiresModel::class);
        $this->historyModelMock = $this->createMock(TireStatusHistoryModel::class);
        $this->specificationServiceMock = $this->createMock(TireSpecificationService::class);
        $this->assignmentServiceMock = $this->createMock(TireAssignmentService::class);

        $this->service = new TireMasterService(
            $this->tiresModelMock,
            $this->historyModelMock,
            $this->specificationServiceMock,
            $this->assignmentServiceMock
        );
    }

    protected function tearDown(): void
    {
        $db = \Config\Database::connect();
        while ($db->transDepth > 0) {
            $db->transRollback();
        }

        parent::tearDown();
    }

    public function testDashboardSummaryNormalizesValuesAndMissingCounts(): void
    {
        $this->tiresModelMock->method('dashboardSummary')->willReturn([
            'total' => '12',
            'in_stock' => '5',
            'installed' => 4,
            'under_repair' => null,
        ]);

        $this->assertSame([
            'total' => 12,
            'in_stock' => 5,
            'installed' => 4,
            'under_repair' => 0,
        ], $this->service->dashboardSummary());
    }

    public function testValidateSerialNumberNormalizesValueAndExcludesCurrentTire(): void
    {
        $this->tiresModelMock->expects($this->once())
            ->method('hasValue')
            ->with('serial_no', 'TM-100', 12)
            ->willReturn(false);

        $this->assertTrue($this->service->validateSerialNumber('  tm-100  ', 12));
    }

    public function testValidateBarcodeNormalizesValueAndExcludesCurrentTire(): void
    {
        $this->tiresModelMock->expects($this->exactly(2))
            ->method('hasValue')
            ->willReturnMap([
                ['barcode', 'BC-900', 12, true],
                ['barcode', 'BC-901', 12, false],
            ]);

        $this->assertFalse($this->service->validateBarcode(' bc-900 ', 12));
        $this->assertTrue($this->service->validateBarcode(' bc-901 ', 12));
    }

    public function testBlankSerialAndBarcodeAreHandledWithoutDatabaseLookup(): void
    {
        $this->tiresModelMock->expects($this->never())->method('hasValue');

        $this->assertFalse($this->service->validateSerialNumber('   '));
        $this->assertTrue($this->service->validateBarcode('  '));
    }

    public function testCalculateStorageDaysPrefersReceivedDateToPurchaseDate(): void
    {
        $tire = [
            'received_date' => date('Y-m-d', strtotime('-6 days')),
            'purchase_date' => date('Y-m-d', strtotime('-80 days')),
            'manufacture_date' => date('Y-m-d', strtotime('-120 days')),
        ];

        $this->assertSame(6, $this->service->calculateStorageDays($tire));
    }

    public function testLongStorageFlagIsSetOnlyWhenStorageExceedsLimit(): void
    {
        $tire = ['received_date' => date('Y-m-d', strtotime('-5 days'))];

        $this->assertFalse($this->service->calculateLongStorageFlag($tire, 5));
        $this->assertTrue($this->service->calculateLongStorageFlag($tire, 4));
    }

    public function testListTiresRecalculatesStorageAndDisplayLife(): void
    {
        $tire = (object) [
            'id' => 9,
            'received_date' => date('Y-m-d', strtotime('-45 days')),
            'storage_days' => 0,
            'long_storage_flag' => false,
            'active_vehicle_odometer' => 1000,
            'active_installed_odometer' => 900,
            'total_life_km' => 800,
        ];

        $this->tiresModelMock->expects($this->once())
            ->method('longStorageDays')
            ->willReturn(30);
        $this->tiresModelMock->expects($this->once())
            ->method('listForMaster')
            ->with(['condition_status' => 'AVAILABLE'], 30)
            ->willReturn(['records' => [$tire], 'total' => 1]);
        $this->tiresModelMock->expects($this->once())
            ->method('persistStorageCalculation')
            ->with(9, 45, true)
            ->willReturn(true);

        $result = $this->service->listTires(['condition_status' => 'AVAILABLE']);

        $this->assertSame(1, $result['total']);
        $this->assertSame($tire, $result['records'][0]);
        $this->assertSame(45, $tire->storage_days);
        $this->assertTrue($tire->long_storage_flag);
        $this->assertSame(900.0, $tire->display_total_life_km);
    }

    public function testFindTireByHashIdAppliesPolicyFallbacksAndStorageWarning(): void
    {
        $tire = (object) [
            'received_date' => date('Y-m-d', strtotime('-10 days')),
            'standard_pressure' => 9.0,
            'minimum_truck_tread_mm' => null,
            'minimum_trailer_tread_mm' => null,
        ];
        $this->tiresModelMock->expects($this->once())
            ->method('findMasterRecordByHashId')
            ->with('tire-hash')
            ->willReturn($tire);
        $this->tiresModelMock->expects($this->once())->method('longStorageDays')->willReturn(5);
        $this->specificationServiceMock->expects($this->once())
            ->method('policyDefaults')
            ->willReturn([
                'standard_tire_pressure' => 8.5,
                'minimum_truck_tread_depth' => 3.0,
                'minimum_trailer_tread_depth' => 1.6,
            ]);

        $result = $this->service->findTireByHashId('tire-hash');

        $this->assertSame($tire, $result);
        $this->assertSame(9.0, $result->effective_standard_pressure);
        $this->assertSame(3.0, $result->effective_minimum_truck_tread_mm);
        $this->assertSame(1.6, $result->effective_minimum_trailer_tread_mm);
        $this->assertTrue($result->long_storage_flag);
    }

    public function testTireTypesForSelectExplainsWhyInactiveTypesCannotBeSelected(): void
    {
        $available = (object) [
            'standard_pressure' => null,
            'type_is_active' => 1,
            'brand_is_active' => 1,
            'brand_deleted_at' => null,
            'item_is_active' => 1,
            'item_deleted_at' => null,
            'item_id' => 14,
            'item_code' => 'TY-14',
            'item_category_name' => 'Tire',
            'category_type' => null,
        ];
        $inactive = (object) [
            'standard_pressure' => 7.5,
            'type_is_active' => 0,
            'brand_is_active' => 1,
            'brand_deleted_at' => null,
            'item_is_active' => 1,
            'item_deleted_at' => null,
            'item_id' => 15,
            'item_code' => 'TY-15',
            'item_category_name' => 'Tire',
            'category_type' => null,
        ];
        $this->tiresModelMock->expects($this->once())
            ->method('getTypeOptionsForMaster')
            ->willReturn([$available, $inactive]);
        $this->specificationServiceMock->expects($this->once())
            ->method('policyDefaults')
            ->willReturn(['standard_tire_pressure' => 8.5]);

        $types = $this->service->tireTypesForSelect();

        $this->assertTrue($types[0]->is_selectable);
        $this->assertSame(8.5, $types[0]->effective_standard_pressure);
        $this->assertFalse($types[1]->is_selectable);
        $this->assertSame('Specification inactive', $types[1]->unavailable_reason);
    }

    public function testListTiresDoesNotPersistUnchangedStorageValues(): void
    {
        $tire = (object) [
            'id' => 21,
            'received_date' => date('Y-m-d'),
            'storage_days' => 0,
            'long_storage_flag' => false,
            'active_vehicle_odometer' => null,
            'active_installed_odometer' => null,
            'total_life_km' => 200,
        ];
        $this->tiresModelMock->method('longStorageDays')->willReturn(30);
        $this->tiresModelMock->method('listForMaster')
            ->willReturn(['records' => [$tire], 'total' => 1]);
        $this->tiresModelMock->expects($this->never())->method('persistStorageCalculation');

        $result = $this->service->listTires();

        $this->assertSame(200.0, $result['records'][0]->display_total_life_km);
        $this->assertSame(0, $result['records'][0]->storage_days);
        $this->assertFalse($result['records'][0]->long_storage_flag);
    }

    public function testCreateTireReportsRequiredFieldsBeforeCallingPersistence(): void
    {
        $this->tiresModelMock->expects($this->never())->method('save');
        $this->tiresModelMock->expects($this->never())->method('findTypeDetailsByHashId');

        $result = $this->service->createTire([], null);

        $this->assertFalse($result['success']);
        $this->assertContains('Serial number is required.', $result['errors']);
        $this->assertContains('Tire type is required.', $result['errors']);
        $this->assertContains('Condition status is required.', $result['errors']);
        $this->assertContains('Source is required.', $result['errors']);
    }

    public function testStorageDaysUsesManufactureDateAndClampsFutureDatesToZero(): void
    {
        $this->assertSame(12, $this->service->calculateStorageDays([
            'received_date' => null,
            'purchase_date' => '',
            'manufacture_date' => date('Y-m-d', strtotime('-12 days')),
        ]));
        $this->assertSame(0, $this->service->calculateStorageDays([
            'received_date' => date('Y-m-d', strtotime('+3 days')),
        ]));
        $this->assertNull($this->service->calculateStorageDays([]));
    }

    public function testEmptyHashDoesNotQueryForATire(): void
    {
        $this->tiresModelMock->expects($this->never())->method('findMasterRecordByHashId');

        $this->assertNull($this->service->findTireByHashId(''));
    }

    public function testUpdateTireReturnsNotFoundWithoutAttemptingPersistence(): void
    {
        $this->tiresModelMock->expects($this->once())
            ->method('findMasterRecordByHashId')
            ->with('missing-tire')
            ->willReturn(null);
        $this->tiresModelMock->expects($this->never())->method('save');

        $result = $this->service->updateTire('missing-tire', ['serial_no' => 'TM-404'], 7);

        $this->assertSame(['success' => false, 'message' => 'Tire record not found.'], $result);
    }

    public function testFormOptionsPassesCurrentSelectionsAndSortsPositions(): void
    {
        $brands = [(object) ['id' => 1]];
        $suppliers = [(object) ['id' => 2]];
        $locations = [(object) ['id' => 7]];
        $vehicles = [(object) ['id' => 12]];
        $positions = [
            (object) ['asset_type' => 'truck', 'position_code' => '2-L'],
            (object) ['asset_type' => 'truck', 'position_code' => '1-R'],
            (object) ['asset_type' => 'trailer', 'position_code' => '1-R'],
            (object) ['asset_type' => 'truck', 'position_code' => '1-L'],
        ];
        $tire = (object) ['warehouse_location_id' => 7, 'current_vehicle_id' => 12];
        $this->tiresModelMock->expects($this->once())->method('getBrandOptions')->with(true)->willReturn($brands);
        $this->tiresModelMock->expects($this->once())->method('getSupplierOptions')->with(true)->willReturn($suppliers);
        $this->tiresModelMock->expects($this->once())->method('getWarehouseLocationOptions')->with(true, 7)->willReturn($locations);
        $this->tiresModelMock->expects($this->once())->method('getVehicleOptions')->with(12)->willReturn($vehicles);
        $this->tiresModelMock->expects($this->once())->method('getTirePositionOptions')->willReturn($positions);
        $this->tiresModelMock->expects($this->once())->method('getTypeOptionsForMaster')->willReturn([]);
        $this->specificationServiceMock->method('policyDefaults')->willReturn([]);

        $options = $this->service->formOptions($tire);

        $this->assertSame($brands, $options['brands']);
        $this->assertSame($suppliers, $options['suppliers']);
        $this->assertSame($locations, $options['locations']);
        $this->assertSame($vehicles, $options['vehicles']);
        $this->assertSame(['1-L', '1-R', '2-L'], array_map(
            static fn (object $position): string => $position->position_code,
            array_values(array_filter($options['positions'], static fn (object $position): bool => $position->asset_type === 'truck'))
        ));
        $this->assertSame('trailer', $options['positions'][0]->asset_type);
    }

    public function testListFilterOptionsIncludesInactiveMasterLookups(): void
    {
        $brands = [(object) ['id' => 1, 'brand_name' => 'Archived brand']];
        $types = [(object) ['id' => 2, 'description' => 'Archived type']];
        $suppliers = [(object) ['id' => 3, 'name' => 'Supplier']];
        $locations = [(object) ['id' => 4, 'name' => 'Warehouse']];
        $vehicles = [(object) ['id' => 5, 'plate_number' => 'AA-005']];
        $this->tiresModelMock->expects($this->once())->method('getBrandOptions')->with(false)->willReturn($brands);
        $this->tiresModelMock->expects($this->once())->method('getSpecificationFilterOptions')->willReturn($types);
        $this->tiresModelMock->expects($this->once())->method('getSupplierOptions')->willReturn($suppliers);
        $this->tiresModelMock->expects($this->once())->method('getWarehouseLocationOptions')->with(false)->willReturn($locations);
        $this->tiresModelMock->expects($this->once())->method('getVehicleOptions')->willReturn($vehicles);

        $this->assertSame([
            'brands' => $brands,
            'tireTypes' => $types,
            'suppliers' => $suppliers,
            'locations' => $locations,
            'vehicles' => $vehicles,
        ], $this->service->listFilterOptions());
    }

    public function testLockAndHistoryMethodsDelegateToTheirModels(): void
    {
        $statusHistory = [(object) ['id' => 2, 'status' => 'AVAILABLE']];
        $activityHistory = [(object) ['id' => 3, 'action_type' => 'FIELD_EDITED']];
        $this->tiresModelMock->expects($this->once())->method('hasTransactions')->with(19)->willReturn(true);
        $this->historyModelMock->expects($this->once())->method('historyForTire')->with(19)->willReturn($statusHistory);
        $this->tiresModelMock->expects($this->once())->method('getActivityHistory')->with(19)->willReturn($activityHistory);

        $this->assertTrue($this->service->isLocked(19));
        $this->assertSame($statusHistory, $this->service->statusHistory(19));
        $this->assertSame($activityHistory, $this->service->activityHistory(19));
    }
}
