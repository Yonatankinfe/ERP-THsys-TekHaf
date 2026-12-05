<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Constants\TirePolicyBases;
use App\Modules\Tire\Entities\TireBrandCategory;
use App\Modules\Tire\Models\TireBrandCategoriesModel;
use App\Modules\Tire\Services\TireBrandCategoryService;
use App\Modules\Tire\Services\TirePolicyService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Config\Services;

class TireBrandCategoryServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $refresh = true;
    protected $migrate = false;
    protected $namespace = 'App';

    protected TireBrandCategoryService $service;
    protected TireBrandCategoriesModel $modelMock;
    protected TirePolicyService $policyServiceMock;

    protected function setUp(): void
    {
        parent::setUp();
        Services::resetSingle('validation');

        $this->modelMock = $this->createMock(TireBrandCategoriesModel::class);
        $this->policyServiceMock = $this->createMock(TirePolicyService::class);
        $this->service = new TireBrandCategoryService($this->modelMock, $this->policyServiceMock);
    }

    protected function tearDown(): void
    {
        $db = \Config\Database::connect();
        while ($db->transDepth > 0) {
            $db->transRollback();
        }

        parent::tearDown();
    }

    public function testPolicyDefaultsForBasisUsesCurrentActiveValues(): void
    {
        $this->policyServiceMock->method('all')->willReturn([
            (object) [
                'parameter_code' => 'premium_brand_truck_limit',
                'value_number' => 70000.4,
                'is_active' => true,
                'effective_date' => date('Y-m-d'),
            ],
            (object) [
                'parameter_code' => 'premium_brand_total_life',
                'value_number' => 100000.6,
                'is_active' => true,
                'effective_date' => date('Y-m-d'),
            ],
            (object) [
                'parameter_code' => 'china_brand_truck_limit',
                'value_number' => 60000,
                'is_active' => true,
                'effective_date' => date('Y-m-d'),
            ],
            (object) [
                'parameter_code' => 'china_brand_total_life',
                'value_number' => 80000,
                'is_active' => true,
                'effective_date' => date('Y-m-d'),
            ],
            (object) [
                'parameter_code' => 'premium_brand_truck_limit',
                'value_number' => 999999,
                'is_active' => true,
                'effective_date' => date('Y-m-d', strtotime('+1 day')),
            ],
        ]);

        $this->assertSame(
            ['truck_limit_km' => 70000, 'total_life_km' => 100001],
            $this->service->policyDefaultsForBasis(TirePolicyBases::PREMIUM)
        );
        $this->assertSame(
            ['truck_limit_km' => 60000, 'total_life_km' => 80000],
            $this->service->policyDefaultsForBasis(TirePolicyBases::CHINA)
        );
        $this->assertSame(
            ['truck_limit_km' => null, 'total_life_km' => null],
            $this->service->policyDefaultsForBasis(TirePolicyBases::CUSTOM)
        );
    }

    public function testCreateCustomCategoryRequiresBothLimits(): void
    {
        $this->modelMock->expects($this->once())
            ->method('categoryNameExists')
            ->with('Custom', null)
            ->willReturn(false);

        $result = $this->service->create([
            'category_name' => 'Custom',
            'policy_basis' => TirePolicyBases::CUSTOM,
            'truck_limit_km' => '',
            'total_life_km' => '',
            'remarks' => '',
            'is_active' => '1',
        ], 7);

        $this->assertFalse($result['success']);
        $this->assertSame(['Enter both category limits for a custom policy basis.'], $result['errors']);
    }

    public function testDeleteIsRejectedWhileCategoryHasBrands(): void
    {
        $category = new TireBrandCategory([
            'id' => 4,
            'policy_basis' => TirePolicyBases::PREMIUM,
            'truck_limit_km' => null,
            'total_life_km' => null,
        ]);
        $this->modelMock->method('findByHashId')->with('category-hash')->willReturn($category);
        $this->policyServiceMock->method('all')->willReturn([]);
        $this->modelMock->expects($this->once())->method('hasBrands')->with(4)->willReturn(true);
        $this->modelMock->expects($this->never())->method('delete');

        $result = $this->service->delete('category-hash');

        $this->assertFalse($result['success']);
        $this->assertSame('Move or remove the brands in this category before removing it.', $result['message']);
    }

    public function testCreateRejectsCustomLimitsWhenTruckLimitExceedsTotalLife(): void
    {
        $this->modelMock->expects($this->once())
            ->method('categoryNameExists')
            ->with('Custom', null)
            ->willReturn(false);

        $result = $this->service->create([
            'category_name' => 'Custom',
            'policy_basis' => TirePolicyBases::CUSTOM,
            'truck_limit_km' => '120000',
            'total_life_km' => '100000',
            'remarks' => '',
            'is_active' => '1',
        ], 7);

        $this->assertFalse($result['success']);
        $this->assertSame(['Truck limit cannot exceed total tire life.'], $result['errors']);
    }

    public function testDeleteSucceedsWhenCategoryHasNoBrands(): void
    {
        $category = new TireBrandCategory([
            'id' => 8,
            'policy_basis' => TirePolicyBases::CUSTOM,
            'truck_limit_km' => 70000,
            'total_life_km' => 100000,
        ]);
        $this->modelMock->expects($this->once())->method('findByHashId')->with('empty-category')->willReturn($category);
        $this->policyServiceMock->expects($this->once())->method('all')->willReturn([]);
        $this->modelMock->expects($this->once())->method('hasBrands')->with(8)->willReturn(false);
        $this->modelMock->expects($this->once())->method('delete')->with(8)->willReturn(true);

        $this->assertSame(['success' => true], $this->service->delete('empty-category'));
    }

    public function testCreateSavesPolicyBasedCategoryWithoutCustomOverrides(): void
    {
        $this->modelMock->expects($this->once())->method('categoryNameExists')->with('Premium', null)->willReturn(false);
        $this->modelMock->expects($this->once())->method('generateUniqueHashId')->willReturn('premium-category-hash');
        $this->modelMock->expects($this->once())->method('save')->with($this->callback(
            static fn (array $data): bool => $data['category_name'] === 'Premium'
                && $data['policy_basis'] === TirePolicyBases::PREMIUM
                && $data['truck_limit_km'] === null
                && $data['total_life_km'] === null
                && $data['remarks'] === null
                && $data['is_active'] === 1
                && $data['updated_by'] === 8
                && $data['hash_id'] === 'premium-category-hash'
                && $data['created_by'] === 8
        ))->willReturn(true);

        $result = $this->service->create([
            'category_name' => ' Premium ',
            'policy_basis' => TirePolicyBases::PREMIUM,
            'truck_limit_km' => '',
            'total_life_km' => '',
            'remarks' => ' ',
            'is_active' => '1',
        ], 8);

        $this->assertSame(['success' => true], $result);
    }

    public function testForSelectAppliesPolicyDefaultsAndKeepsCustomCategoryLimits(): void
    {
        $premium = new TireBrandCategory([
            'id' => 1,
            'policy_basis' => TirePolicyBases::PREMIUM,
            'truck_limit_km' => null,
            'total_life_km' => null,
        ]);
        $custom = new TireBrandCategory([
            'id' => 2,
            'policy_basis' => TirePolicyBases::CUSTOM,
            'truck_limit_km' => 50000,
            'total_life_km' => 90000,
        ]);
        $this->modelMock->expects($this->once())->method('getActive')->with('custom-hash')->willReturn([$premium, $custom]);
        $this->policyServiceMock->method('all')->willReturn([
            (object) ['parameter_code' => 'premium_brand_truck_limit', 'value_number' => 70000, 'is_active' => true, 'effective_date' => date('Y-m-d')],
            (object) ['parameter_code' => 'premium_brand_total_life', 'value_number' => 100000, 'is_active' => true, 'effective_date' => date('Y-m-d')],
        ]);

        $result = $this->service->forSelect('custom-hash');

        $this->assertSame([$premium, $custom], $result);
        $this->assertSame(70000, $premium->effective_truck_limit_km);
        $this->assertSame(100000, $premium->effective_total_life_km);
        $this->assertSame(50000, $custom->effective_truck_limit_km);
        $this->assertSame(90000, $custom->effective_total_life_km);
    }
}
