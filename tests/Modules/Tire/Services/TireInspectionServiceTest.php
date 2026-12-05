<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Services\TireInspectionService;
use App\Modules\Tire\Models\TireInspectionsModel;
use App\Modules\Tire\Constants\TireInspectionStatus;
use App\Modules\Tire\Constants\TireRequestStatus;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

class TireInspectionServiceTest extends CIUnitTestCase
{
    private TireInspectionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = (new ReflectionClass(TireInspectionService::class))->newInstanceWithoutConstructor();
    }

    public function testLongStoredNewTiresAreBlockedForTruckAndWarnedForTrailer(): void
    {
        $tire = [
            'condition_status' => 'new',
            'received_date' => '2026-11-01',
        ];

        $this->assertSame('BLOCK_TRUCK', $this->service->checkLongStorage($tire, 'truck', '2026-12-02', 30));
        $this->assertSame('WARN_TRAILER', $this->service->checkLongStorage($tire, 'trailer', '2026-12-02', 30));
    }

    public function testLongStorageRuleIgnoresUsedTiresAndTiresAtTheLimit(): void
    {
        $usedTire = ['condition_status' => 'USED', 'received_date' => '2026-11-01'];
        $newTireAtLimit = ['condition_status' => 'NEW', 'received_date' => '2026-11-02'];

        $this->assertNull($this->service->checkLongStorage($usedTire, 'truck', '2026-12-02', 30));
        $this->assertNull($this->service->checkLongStorage($newTireAtLimit, 'truck', '2026-12-02', 30));
    }

    public function testBuildPolicySnapshotUsesBrandBasisAndAssetSpecificTreadLimit(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $model = $this->createMock(TireInspectionsModel::class);
        $rows = [
            (object) ['id' => 1, 'parameter_code' => 'standard_tire_pressure', 'value_number' => 8.5, 'effective_date' => '2026-01-01'],
            (object) ['id' => 2, 'parameter_code' => 'low_pressure_warning_percent', 'value_number' => 10, 'effective_date' => '2026-01-01'],
            (object) ['id' => 3, 'parameter_code' => 'low_pressure_value', 'value_number' => 7.6, 'effective_date' => '2026-01-01'],
            (object) ['id' => 4, 'parameter_code' => 'minimum_truck_tread_depth', 'value_number' => 3.0, 'effective_date' => '2026-01-01'],
            (object) ['id' => 5, 'parameter_code' => 'minimum_trailer_tread_depth', 'value_number' => 1.6, 'effective_date' => '2026-01-01'],
            (object) ['id' => 6, 'parameter_code' => 'premium_brand_truck_limit', 'value_number' => 70000, 'effective_date' => '2026-02-01'],
            (object) ['id' => 7, 'parameter_code' => 'premium_brand_total_life', 'value_number' => 100000, 'effective_date' => '2026-03-01'],
            (object) ['id' => 8, 'parameter_code' => 'long_storage_days', 'value_number' => 30, 'effective_date' => '2026-01-01'],
        ];
        $model->expects($this->once())->method('useConnection')->with($db);
        $model->expects($this->once())
            ->method('getPolicySnapshotRows')
            ->with($this->isType('array'), '2026-12-02')
            ->willReturn($rows);
        $model->expects($this->once())->method('findPolicyCategory')->with('Premium', 'premium')->willReturn(null);
        $service = new TireInspectionService($db, null, $model);

        $snapshot = $service->buildPolicySnapshot('truck', 'Premium', '2026-12-02');

        $this->assertSame(3.0, $snapshot['policy_min_tread']);
        $this->assertSame(1.6, $snapshot['policy_min_trailer_tread']);
        $this->assertSame(70000.0, $snapshot['policy_truck_limit_km']);
        $this->assertSame(100000.0, $snapshot['policy_total_life_km']);
        $this->assertSame(30, $snapshot['policy_long_storage_days']);
        $this->assertSame('2026-03-01', $snapshot['policy_effective_date']);
        $this->assertNotSame('[]', $snapshot['policy_parameter_ids']);
    }

    public function testBuildTireHistorySnapshotReturnsEmptySnapshotWithoutTireId(): void
    {
        $snapshot = $this->service->buildTireHistorySnapshot(null, null, null);

        $this->assertNull($snapshot['snapshot_serial_no']);
        $this->assertNull($snapshot['snapshot_total_km']);
        $this->assertSame('Tyre-related maintenance cost (vehicle level)', $snapshot['repair_cost_scope']);
    }

    public function testResponsibleDriverPrefersTheActiveTireAssignment(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $model = $this->createMock(TireInspectionsModel::class);
        $model->expects($this->once())
            ->method('useConnection')
            ->with($db);
        $model->expects($this->once())
            ->method('findOne')
            ->with('tire_assignments', ['id' => 17, 'status' => 'ACTIVE', 'deleted_at' => null], 'employee_id')
            ->willReturn((object) ['employee_id' => 42]);
        $db->expects($this->never())->method('tableExists');
        $service = new TireInspectionService($db, null, $model);

        $this->assertSame(42, $service->resolveResponsibleDriver(17, 8));
    }

    public function testLongStorageRuleIgnoresInvalidDatesAndUnsupportedAssets(): void
    {
        $invalidDate = ['condition_status' => 'NEW', 'received_date' => 'not-a-date'];
        $oldTire = ['condition_status' => 'NEW', 'received_date' => '2026-11-01'];

        $this->assertNull($this->service->checkLongStorage($invalidDate, 'truck', '2026-12-02', 30));
        $this->assertNull($this->service->checkLongStorage($oldTire, 'spare', '2026-12-02', 30));
    }

    public function testInspectionQueueForwardsSupportedRequestAndInspectionStatuses(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $model = $this->createMock(TireInspectionsModel::class);
        $filters = ['status' => 'PENDING', 'vehicle_id' => 7];
        $rows = [(object) ['id' => 10]];
        $model->expects($this->once())->method('useConnection')->with($db);
        $model->expects($this->once())
            ->method('getInspectionQueue')
            ->with(
                $filters,
                41,
                [TireRequestStatus::PENDING, TireRequestStatus::SUBMITTED, 'REQUESTED', TireRequestStatus::INSPECTED, TireRequestStatus::VERIFIED, TireRequestStatus::PENDING_APPROVAL, TireRequestStatus::APPROVED, TireRequestStatus::REJECTED, TireRequestStatus::COMPLETED],
                TireInspectionStatus::OPEN,
                [TireInspectionStatus::APPROVED, TireInspectionStatus::REJECTED]
            )
            ->willReturn($rows);
        $service = new TireInspectionService($db, null, $model);

        $this->assertSame($rows, $service->queue($filters, 41));
    }

    public function testReviewQueueExcludesInspectionDrafts(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $model = $this->createMock(TireInspectionsModel::class);
        $filters = ['inspector_id' => 9];
        $rows = [(object) ['id' => 6]];
        $model->expects($this->once())->method('useConnection')->with($db);
        $model->expects($this->once())
            ->method('getReviewQueue')
            ->with($filters, [TireInspectionStatus::SUBMITTED, TireInspectionStatus::VERIFIED, TireInspectionStatus::APPROVED, TireInspectionStatus::REJECTED, TireInspectionStatus::RETURNED])
            ->willReturn($rows);
        $service = new TireInspectionService($db, null, $model);

        $this->assertSame($rows, $service->reviewQueue($filters));
    }
}
