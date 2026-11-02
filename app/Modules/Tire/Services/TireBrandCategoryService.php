<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Constants\TirePolicyBases;
use App\Modules\Tire\Entities\TireBrandCategory;
use App\Modules\Tire\Models\TireBrandCategoriesModel;
use Throwable;

/** Validation and business rules for tire brand categories. */
class TireBrandCategoryService
{
    public function __construct(
        private TireBrandCategoriesModel $model,
        private TirePolicyService $policyService
    ) {
    }

    /** @return list<TireBrandCategory> */
    public function all(): array
    {
        $categories = $this->model->getAllOrdered();

        return $this->applyEffectiveDefaults($categories);
    }

    /** @return list<TireBrandCategory> */
    public function forSelect(?string $includeHashId = null): array
    {
        return $this->applyEffectiveDefaults($this->model->getActive($includeHashId));
    }

    public function findByHashId(string $hashId): ?TireBrandCategory
    {
        $category = $this->model->findByHashId($hashId);
        if ($category === null) {
            return null;
        }

        return $this->applyEffectiveDefaults([$category])[0];
    }

    public function findById(int $id): ?TireBrandCategory
    {
        $category = $this->model->find($id);
        if (! $category instanceof TireBrandCategory) {
            return null;
        }

        return $this->applyEffectiveDefaults([$category])[0];
    }

    /** @return array{truck_limit_km: ?int, total_life_km: ?int} */
    public function policyDefaultsForBasis(string $basis): array
    {
        return $this->policyDefaults()[$basis] ?? ['truck_limit_km' => null, 'total_life_km' => null];
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function create(array $input, ?int $userId): array
    {
        return $this->save(null, $input, $userId);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function update(string $hashId, array $input, ?int $userId): array
    {
        $category = $this->model->findByHashId($hashId);
        if ($category === null) {
            return ['success' => false, 'message' => 'Tire brand category not found.'];
        }

        return $this->save((int) $category->id, $input, $userId);
    }

    /** @return array{success: bool, message?: string} */
    public function delete(string $hashId): array
    {
        $category = $this->findByHashId($hashId);
        if ($category === null) {
            return ['success' => false, 'message' => 'Tire brand category not found.'];
        }

        if ($this->model->hasBrands((int) $category->id)) {
            return ['success' => false, 'message' => 'Move or remove the brands in this category before removing it.'];
        }

        return $this->model->delete((int) $category->id)
            ? ['success' => true]
            : ['success' => false, 'message' => 'Tire brand category could not be removed.'];
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function setActive(string $hashId, int $isActive, ?int $userId): array
    {
        if (! in_array($isActive, [0, 1], true)) {
            return ['success' => false, 'errors' => ['Choose a valid active or inactive status.']];
        }

        $category = $this->model->findByHashId($hashId);
        if ($category === null) {
            return ['success' => false, 'message' => 'Tire brand category not found.'];
        }

        if ((int) $category->is_active === $isActive) {
            return ['success' => true];
        }

        return $this->model->update((int) $category->id, [
            'is_active'  => $isActive,
            'updated_by' => $userId,
        ])
            ? ['success' => true]
            : ['success' => false, 'message' => 'Tire brand category status could not be updated.'];
    }

    /** @return array{truck_limit_km: ?int, total_life_km: ?int} */
    private function policyDefaults(): array
    {
        $values = [];
        $today  = date('Y-m-d');

        foreach ($this->policyService->all() as $parameter) {
            if (! $parameter->is_active || $parameter->value_number === null
                || (string) $parameter->effective_date > $today) {
                continue;
            }

            $values[$parameter->parameter_code] = (int) round((float) $parameter->value_number);
        }

        return [
            TirePolicyBases::PREMIUM => [
                'truck_limit_km' => $values['premium_brand_truck_limit'] ?? null,
                'total_life_km'  => $values['premium_brand_total_life'] ?? null,
            ],
            TirePolicyBases::CHINA => [
                'truck_limit_km' => $values['china_brand_truck_limit'] ?? null,
                'total_life_km'  => $values['china_brand_total_life'] ?? null,
            ],
        ];
    }

    /** @param list<TireBrandCategory> $categories
     *  @return list<TireBrandCategory>
     */
    private function applyEffectiveDefaults(array $categories): array
    {
        $policyDefaults = $this->policyDefaults();
        foreach ($categories as $category) {
            $defaults = $category->policy_basis === TirePolicyBases::CUSTOM
                ? [
                    'truck_limit_km' => $category->truck_limit_km,
                    'total_life_km'  => $category->total_life_km,
                ]
                : ($policyDefaults[$category->policy_basis] ?? ['truck_limit_km' => null, 'total_life_km' => null]);

            $category->effective_truck_limit_km = $defaults['truck_limit_km'];
            $category->effective_total_life_km  = $defaults['total_life_km'];
        }

        return $categories;
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    private function save(?int $id, array $input, ?int $userId): array
    {
        $input['category_name'] = trim((string) ($input['category_name'] ?? ''));
        $input['policy_basis']  = strtolower(trim((string) ($input['policy_basis'] ?? '')));
        $input['truck_limit_km'] = trim((string) ($input['truck_limit_km'] ?? ''));
        $input['total_life_km']  = trim((string) ($input['total_life_km'] ?? ''));
        $input['remarks']        = trim((string) ($input['remarks'] ?? ''));
        $input['is_active']      = trim((string) ($input['is_active'] ?? ''));

        $validation = \Config\Services::validation();
        $validation->setRules([
            'category_name' => ['label' => 'Category name', 'rules' => 'required|min_length[2]|max_length[100]'],
            'policy_basis'  => ['label' => 'Policy basis', 'rules' => 'required|in_list[' . implode(',', TirePolicyBases::BASES) . ']'],
            'truck_limit_km' => ['label' => 'Truck limit', 'rules' => 'permit_empty|integer|greater_than[0]|max_length[10]'],
            'total_life_km'  => ['label' => 'Total life', 'rules' => 'permit_empty|integer|greater_than[0]|max_length[10]'],
            'remarks'        => ['label' => 'Remarks', 'rules' => 'permit_empty|max_length[2000]'],
            'is_active'      => ['label' => 'Status', 'rules' => 'required|in_list[0,1]'],
        ]);

        if (! $validation->run($input)) {
            return ['success' => false, 'errors' => array_values($validation->getErrors())];
        }

        if ($this->model->categoryNameExists($input['category_name'], $id)) {
            return ['success' => false, 'errors' => ['Category name must be unique.']];
        }

        if ($input['policy_basis'] === TirePolicyBases::CUSTOM
            && ($input['truck_limit_km'] === '' || $input['total_life_km'] === '')) {
            return ['success' => false, 'errors' => ['Enter both category limits for a custom policy basis.']];
        }

        if ($input['policy_basis'] === TirePolicyBases::CUSTOM && (int) $input['truck_limit_km'] > (int) $input['total_life_km']) {
            return ['success' => false, 'errors' => ['Truck limit cannot exceed total tire life.']];
        }

        $data = [
            'category_name' => $input['category_name'],
            'policy_basis'  => $input['policy_basis'],
            'truck_limit_km' => $input['policy_basis'] === TirePolicyBases::CUSTOM ? (int) $input['truck_limit_km'] : null,
            'total_life_km'  => $input['policy_basis'] === TirePolicyBases::CUSTOM ? (int) $input['total_life_km'] : null,
            'remarks'        => $input['remarks'] !== '' ? $input['remarks'] : null,
            'is_active'      => (int) $input['is_active'],
            'updated_by'     => $userId,
        ];

        if ($id === null) {
            $data['hash_id']   = $this->model->generateUniqueHashId();
            $data['created_by'] = $userId;
        }

        try {
            $saved = $this->model->save($id === null ? $data : ['id' => $id] + $data);

            return $saved
                ? ['success' => true]
                : ['success' => false, 'message' => 'Tire brand category could not be saved.'];
        } catch (Throwable $exception) {
            log_message('error', 'Tire brand category save failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'message' => 'Tire brand category could not be saved.'];
        }
    }
}
