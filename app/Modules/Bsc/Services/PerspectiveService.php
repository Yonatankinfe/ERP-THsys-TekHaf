<?php

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Models\BscPerspectivesModel;

class PerspectiveService
{
    protected BscPerspectivesModel $model;

    public function __construct()
    {
        $this->model = new BscPerspectivesModel();
    }

    /**
     * All perspectives ordered by sort_order.
     */
    public function all()
    {
        return $this->model->getAllOrdered();
    }

    /**
     * Only active perspectives.
     */
    public function active()
    {
        return $this->model->getActivePerspectives();
    }

    /**
     * Find one by id.
     */
    public function find(int $id)
    {
        return $this->model->find($id);
    }

    /**
     * Store a new perspective.
     */
    public function store(array $post, ?int $userId = null): bool
    {
        $data = [
            'name'        => trim($post['name'] ?? ''),
            'code'        => strtoupper(trim($post['code'] ?? '')),
            'description' => trim($post['description'] ?? '') ?: null,
            'weight'      => (float) ($post['weight'] ?? 0),
            'sort_order'  => (int) ($post['sort_order'] ?? $this->model->getNextSortOrder()),
            'color'       => $post['color'] ?? '#4f46e5',
            'icon'        => $post['icon'] ?? 'target',
            'is_active'   => isset($post['is_active']) ? 1 : 0,
            'created_by'  => $userId,
            'updated_by'  => $userId,
        ];

        if (! $this->model->save($data)) {
            return false;
        }

        return true;
    }

    /**
     * Update an existing perspective.
     */
    public function update(int $id, array $post, ?int $userId = null): bool
    {
        $perspective = $this->model->find($id);
        if (! $perspective) {
            return false;
        }

        $data = [
            'name'        => trim($post['name'] ?? ''),
            'code'        => strtoupper(trim($post['code'] ?? '')),
            'description' => trim($post['description'] ?? '') ?: null,
            'weight'      => (float) ($post['weight'] ?? 0),
            'sort_order'  => (int) ($post['sort_order'] ?? $perspective->sort_order),
            'color'       => $post['color'] ?? $perspective->color,
            'icon'        => $post['icon'] ?? $perspective->icon,
            'is_active'   => isset($post['is_active']) ? 1 : 0,
            'updated_by'  => $userId,
        ];

        return $this->model->update($id, $data);
    }

    /**
     * Soft-delete a perspective.
     */
    public function delete(int $id): bool
    {
        $perspective = $this->model->find($id);
        if (! $perspective) {
            return false;
        }
        return $this->model->delete($id);
    }

    /**
     * Toggle active state.
     */
    public function toggleActive(int $id, ?int $userId = null): bool
    {
        return $this->model->toggleActive($id, $userId);
    }

    /**
     * Sum of active weights — should ideally equal 100.
     */
    public function totalActiveWeight(): float
    {
        return $this->model->getTotalActiveWeight();
    }
}