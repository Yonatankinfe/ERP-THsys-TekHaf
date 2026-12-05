<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Entities\TireBrand;
use App\Modules\Tire\Entities\TireBrandCategory;
use App\Modules\Tire\Models\TireBrandsModel;
use App\Modules\Tire\Services\TireBrandCategoryService;
use App\Modules\Tire\Services\TireBrandService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Config\Services;

class TireBrandServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $refresh = true;
    protected $migrate = false;
    protected $namespace = 'App';

    protected TireBrandService $service;
    protected TireBrandsModel $modelMock;
    protected TireBrandCategoryService $categoryServiceMock;

    protected function setUp(): void
    {
        parent::setUp();
        Services::resetSingle('validation');

        $this->modelMock = $this->createMock(TireBrandsModel::class);
        $this->categoryServiceMock = $this->createMock(TireBrandCategoryService::class);
        $this->service = new TireBrandService($this->modelMock, $this->categoryServiceMock);
    }

    protected function tearDown(): void
    {
        $db = \Config\Database::connect();
        while ($db->transDepth > 0) {
            $db->transRollback();
        }

        parent::tearDown();
    }

    public function testAllAppliesCategoryDefaultsAndBrandOverrides(): void
    {
        $brand = new TireBrand([
            'id' => 5,
            'category_id' => 2,
            'truck_limit_km' => 60000,
            'total_life_km' => null,
        ]);
        $category = new TireBrandCategory([
            'id' => 2,
            'policy_basis' => 'premium',
            'effective_truck_limit_km' => 70000,
            'effective_total_life_km' => 100000,
        ]);

        $this->modelMock->method('getAllOrdered')->willReturn([$brand]);
        $this->categoryServiceMock->method('all')->willReturn([$category]);

        $result = $this->service->all();

        $this->assertSame([$brand], $result);
        $this->assertSame(60000, $brand->effective_truck_limit_km);
        $this->assertSame(100000, $brand->effective_total_life_km);
        $this->assertSame('premium', $brand->category_policy_basis);
    }

    public function testForSelectIncludesActiveBrandsAndTheSelectedInactiveBrand(): void
    {
        $active = new TireBrand(['hash_id' => 'active-brand', 'is_active' => true]);
        $inactive = new TireBrand(['hash_id' => 'inactive-brand', 'is_active' => false]);
        $this->modelMock->method('getAllOrdered')->willReturn([$active, $inactive]);
        $this->categoryServiceMock->method('all')->willReturn([]);

        $this->assertSame([$active], $this->service->forSelect());
        $this->assertSame([$active, $inactive], $this->service->forSelect('inactive-brand'));
    }

    public function testSetActiveRejectsInvalidStatusBeforeLookingUpBrand(): void
    {
        $this->modelMock->expects($this->never())->method('findByHashId');

        $result = $this->service->setActive('brand-hash', 2, 7);

        $this->assertFalse($result['success']);
        $this->assertSame(['Choose a valid active or inactive status.'], $result['errors']);
    }

    public function testCreateRejectsDuplicateBrandName(): void
    {
        $this->modelMock->expects($this->once())
            ->method('brandNameExists')
            ->with('Premium Brand', null)
            ->willReturn(true);
        $this->categoryServiceMock->expects($this->never())->method('findByHashId');

        $result = $this->service->create([
            'brand_name' => '  Premium Brand  ',
            'description' => '',
            'category_hash_id' => 'category-hash',
            'truck_limit_km' => '',
            'total_life_km' => '',
            'is_active' => '1',
        ], 7);

        $this->assertFalse($result['success']);
        $this->assertSame(['Brand name must be unique.'], $result['errors']);
    }

    public function testSetActiveUpdatesBrandStatusAndAuditUser(): void
    {
        $brand = new TireBrand(['id' => 9, 'is_active' => true]);
        $this->modelMock->expects($this->once())->method('findByHashId')->with('brand-hash')->willReturn($brand);
        $this->modelMock->expects($this->once())
            ->method('update')
            ->with(9, ['is_active' => 0, 'updated_by' => 31])
            ->willReturn(true);

        $this->assertSame(['success' => true], $this->service->setActive('brand-hash', 0, 31));
    }

    public function testCreateSavesNormalizedBrandAndCategoryLink(): void
    {
        $category = new TireBrandCategory([
            'id' => 2,
            'is_active' => true,
            'effective_truck_limit_km' => 70000,
            'effective_total_life_km' => 100000,
        ]);
        $this->modelMock->expects($this->once())->method('brandNameExists')->with('Premium Brand', null)->willReturn(false);
        $this->modelMock->expects($this->once())->method('generateUniqueHashId')->willReturn('brand-hash');
        $this->categoryServiceMock->expects($this->once())->method('findByHashId')->with('category-hash')->willReturn($category);
        $this->modelMock->expects($this->once())->method('save')->with($this->callback(
            static fn (array $data): bool => $data['brand_name'] === 'Premium Brand'
                && $data['description'] === null
                && $data['category_id'] === 2
                && $data['truck_limit_km'] === null
                && $data['total_life_km'] === null
                && $data['is_active'] === 1
                && $data['updated_by'] === 7
                && $data['hash_id'] === 'brand-hash'
                && $data['created_by'] === 7
        ))->willReturn(true);

        $result = $this->service->create([
            'brand_name' => ' Premium Brand ',
            'description' => '  ',
            'category_hash_id' => 'category-hash',
            'truck_limit_km' => '',
            'total_life_km' => '',
            'is_active' => '1',
        ], 7);

        $this->assertSame(['success' => true], $result);
    }

    public function testFindByHashIdAddsCategoryPolicyDetails(): void
    {
        $brand = new TireBrand([
            'id' => 11,
            'category_id' => 3,
            'truck_limit_km' => null,
            'total_life_km' => 95000,
        ]);
        $category = new TireBrandCategory([
            'id' => 3,
            'category_name' => 'Premium',
            'policy_basis' => 'premium',
            'effective_truck_limit_km' => 70000,
            'effective_total_life_km' => 100000,
        ]);
        $this->modelMock->expects($this->once())->method('findByHashId')->with('premium-brand')->willReturn($brand);
        $this->categoryServiceMock->expects($this->once())->method('findById')->with(3)->willReturn($category);

        $result = $this->service->findByHashId('premium-brand');

        $this->assertSame($brand, $result);
        $this->assertSame('Premium', $brand->category_name);
        $this->assertSame('premium', $brand->category_policy_basis);
        $this->assertSame(70000, $brand->effective_truck_limit_km);
        $this->assertSame(95000, $brand->effective_total_life_km);
    }
}
