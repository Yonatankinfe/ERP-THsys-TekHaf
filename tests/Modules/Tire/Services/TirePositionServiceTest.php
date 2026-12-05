<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Models\TirePositionsModel;
use App\Modules\Tire\Entities\TirePosition;
use App\Modules\Tire\Services\TirePositionService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Services;

class TirePositionServiceTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Services::resetSingle('validation');
    }

    public function testForAssetSelectNormalizesValidTypeAndRejectsUnknownType(): void
    {
        $model = $this->createMock(TirePositionsModel::class);
        $positions = [(object) ['id' => 3, 'position_code' => '1-L']];
        $model->expects($this->once())
            ->method('getActiveForAsset')
            ->with('truck')
            ->willReturn($positions);
        $service = new TirePositionService($model);

        $this->assertSame([], $service->forAssetSelect('car'));
        $this->assertSame($positions, $service->forAssetSelect(' TRUCK '));
    }

    public function testCreateRejectsDuplicatePositionCodeAfterNormalization(): void
    {
        $model = $this->createMock(TirePositionsModel::class);
        $model->expects($this->once())
            ->method('positionCodeExists')
            ->with('truck', '1-L', null)
            ->willReturn(true);
        $service = new TirePositionService($model);

        $result = $service->create([
            'asset_type' => ' TRUCK ',
            'position_code' => ' 1-l ',
            'axle_type' => ' STEERING ',
            'side' => ' LEFT ',
            'description' => '',
            'is_active' => '1',
        ], 7);

        $this->assertFalse($result['success']);
        $this->assertSame(['Position code must be unique for this asset type.'], $result['errors']);
    }

    public function testSetActiveUpdatesPositionWhenStateChanges(): void
    {
        $model = $this->createMock(TirePositionsModel::class);
        $model->method('findByHashId')->with('position-hash')->willReturn(new TirePosition(['id' => 6, 'is_active' => true]));
        $model->expects($this->once())
            ->method('update')
            ->with(6, ['is_active' => 0, 'updated_by' => 12])
            ->willReturn(true);
        $service = new TirePositionService($model);

        $this->assertSame(['success' => true], $service->setActive('position-hash', 0, 12));
    }

    public function testCreateStoresNormalizedPositionFields(): void
    {
        $model = $this->createMock(TirePositionsModel::class);
        $model->expects($this->once())->method('positionCodeExists')->with('truck', '1-L', null)->willReturn(false);
        $model->expects($this->once())->method('generateUniqueHashId')->willReturn('position-hash');
        $model->expects($this->once())->method('save')->with($this->callback(
            static fn (array $data): bool => $data['asset_type'] === 'truck'
                && $data['position_code'] === '1-L'
                && $data['axle_type'] === 'steering'
                && $data['side'] === 'left'
                && $data['description'] === null
                && $data['is_active'] === 1
                && $data['updated_by'] === 15
                && $data['hash_id'] === 'position-hash'
                && $data['created_by'] === 15
        ))->willReturn(true);
        $service = new TirePositionService($model);

        $result = $service->create([
            'asset_type' => ' Truck ',
            'position_code' => ' 1-l ',
            'axle_type' => ' Steering ',
            'side' => ' LEFT ',
            'description' => ' ',
            'is_active' => '1',
        ], 15);

        $this->assertSame(['success' => true], $result);
    }

    public function testCreateRejectsUnsupportedAssetTypeBeforeCheckingUniqueness(): void
    {
        $model = $this->createMock(TirePositionsModel::class);
        $model->expects($this->never())->method('positionCodeExists');
        $service = new TirePositionService($model);

        $result = $service->create([
            'asset_type' => 'car',
            'position_code' => '1-L',
            'axle_type' => 'steering',
            'side' => 'left',
            'is_active' => '1',
        ], 7);

        $this->assertFalse($result['success']);
        $this->assertNotEmpty($result['errors']);
    }

    public function testDeleteRemovesPositionFoundByHash(): void
    {
        $model = $this->createMock(TirePositionsModel::class);
        $position = new TirePosition(['id' => 13, 'hash_id' => 'position-hash']);
        $model->expects($this->once())->method('findByHashId')->with('position-hash')->willReturn($position);
        $model->expects($this->once())->method('delete')->with(13)->willReturn(true);
        $service = new TirePositionService($model);

        $this->assertTrue($service->delete('position-hash'));
    }
}
