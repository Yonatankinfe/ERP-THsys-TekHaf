<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Entities\TireBrand;
use App\Modules\Tire\Models\TireBrandsModel;
use Throwable;

/** Validation and business rules for tire brands. */
class TireBrandService
{
    public function __construct(
        private TireBrandsModel $model,
        private TireBrandCategoryService $categoryService
    ) {
    }

    /** @return list<TireBrand> */
    public function all(): array
    {
        $brands     = $this->model->getAllOrdered();
        $categories = [];
        foreach ($this->categoryService->all() as $category) {
            $categories[(int) $category->id] = $category;
        }

        foreach ($brands as $brand) {
            $category = $categories[(int) $brand->category_id] ?? null;
            $brand->effective_truck_limit_km = $brand->truck_limit_km ?? $category?->effective_truck_limit_km;
            $brand->effective_total_life_km  = $brand->total_life_km ?? $category?->effective_total_life_km;
            $brand->category_policy_basis   = $category?->policy_basis;
        }

        return $brands;
    }

    /** @return list<TireBrand> Active brands plus the selected existing brand when editing. */
    public function forSelect(?string $includeHashId = null): array
    {
        return array_values(array_filter(
            $this->all(),
            static fn (TireBrand $brand): bool => $brand->is_active || ($includeHashId !== null && $brand->hash_id === $includeHashId)
        ));
    }

    public function findByHashId(string $hashId): ?TireBrand
    {
        $brand = $this->model->findByHashId($hashId);
        if ($brand === null) {
            return null;
        }

        $category = $this->categoryService->findById((int) $brand->category_id);
        if ($category !== null) {
            $brand->category_name = $category->category_name;
            $brand->category_policy_basis = $category->policy_basis;
            $brand->effective_truck_limit_km = $brand->truck_limit_km ?? $category->effective_truck_limit_km;
            $brand->effective_total_life_km = $brand->total_life_km ?? $category->effective_total_life_km;
        }

        return $brand;
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function create(array $input, ?int $userId): array
    {
        return $this->save(null, $input, $userId);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function update(string $hashId, array $input, ?int $userId): array
    {
        $brand = $this->model->findByHashId($hashId);
        if ($brand === null) {
            return ['success' => false, 'message' => 'Tire brand not found.'];
        }

        return $this->save((int) $brand->id, $input, $userId, (int) $brand->category_id);
    }

    public function delete(string $hashId): bool
    {
        $brand = $this->model->findByHashId($hashId);

        return $brand !== null && $this->model->delete((int) $brand->id);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function setActive(string $hashId, int $isActive, ?int $userId): array
    {
        if (! in_array($isActive, [0, 1], true)) {
            return ['success' => false, 'errors' => ['Choose a valid active or inactive status.']];
        }

        $brand = $this->model->findByHashId($hashId);
        if ($brand === null) {
            return ['success' => false, 'message' => 'Tire brand not found.'];
        }

        if ((int) $brand->is_active === $isActive) {
            return ['success' => true];
        }

        return $this->model->update((int) $brand->id, [
            'is_active'  => $isActive,
            'updated_by' => $userId,
        ])
            ? ['success' => true]
            : ['success' => false, 'message' => 'Tire brand status could not be updated.'];
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    private function save(?int $id, array $input, ?int $userId, ?int $existingCategoryId = null): array
    {
        $input['brand_name']      = trim((string) ($input['brand_name'] ?? ''));
        $input['description']     = trim((string) ($input['description'] ?? ''));
        $input['category_hash_id'] = trim((string) ($input['category_hash_id'] ?? ''));
        $input['truck_limit_km']  = trim((string) ($input['truck_limit_km'] ?? ''));
        $input['total_life_km']   = trim((string) ($input['total_life_km'] ?? ''));
        $input['is_active']       = trim((string) ($input['is_active'] ?? ''));

        $validation = \Config\Services::validation();
        $validation->setRules([
            'brand_name'      => ['label' => 'Brand name', 'rules' => 'required|min_length[2]|max_length[120]'],
            'description'     => ['label' => 'Description', 'rules' => 'permit_empty|max_length[2000]'],
            'category_hash_id' => ['label' => 'Brand category', 'rules' => 'required|max_length[40]'],
            'truck_limit_km'  => ['label' => 'Truck limit override', 'rules' => 'permit_empty|integer|greater_than[0]|max_length[10]'],
            'total_life_km'   => ['label' => 'Total life override', 'rules' => 'permit_empty|integer|greater_than[0]|max_length[10]'],
            'is_active'       => ['label' => 'Status', 'rules' => 'required|in_list[0,1]'],
        ]);

        if (! $validation->run($input)) {
            return ['success' => false, 'errors' => array_values($validation->getErrors())];
        }

        if ($this->model->brandNameExists($input['brand_name'], $id)) {
            return ['success' => false, 'errors' => ['Brand name must be unique.']];
        }

        $category = $this->categoryService->findByHashId($input['category_hash_id']);
        if ($category === null || (! $category->is_active && (int) $category->id !== $existingCategoryId)) {
            return ['success' => false, 'errors' => ['Choose an active tire brand category.']];
        }

        $truckLimit = $input['truck_limit_km'] !== '' ? (int) $input['truck_limit_km'] : $category->effective_truck_limit_km;
        $totalLife  = $input['total_life_km'] !== '' ? (int) $input['total_life_km'] : $category->effective_total_life_km;
        if ($truckLimit !== null && $totalLife !== null && $truckLimit > $totalLife) {
            return ['success' => false, 'errors' => ['Truck limit cannot exceed total tire life.']];
        }

        $data = [
            'brand_name'     => $input['brand_name'],
            'description'    => $input['description'] !== '' ? $input['description'] : null,
            'category_id'    => (int) $category->id,
            'truck_limit_km' => $input['truck_limit_km'] !== '' ? (int) $input['truck_limit_km'] : null,
            'total_life_km'  => $input['total_life_km'] !== '' ? (int) $input['total_life_km'] : null,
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
                : ['success' => false, 'message' => 'Tire brand could not be saved.'];
        } catch (Throwable $exception) {
            log_message('error', 'Tire brand save failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'message' => 'Tire brand could not be saved.'];
        }
    }
}
