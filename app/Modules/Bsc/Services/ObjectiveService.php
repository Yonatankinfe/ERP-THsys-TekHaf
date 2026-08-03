<?php

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Models\BscObjectivesModel;
use App\Modules\Bsc\Models\BscPerspectivesModel;

class ObjectiveService
{
    protected BscObjectivesModel $model;
    protected BscPerspectivesModel $perspectiveModel;

    public function __construct()
    {
        $this->model             = new BscObjectivesModel();
        $this->perspectiveModel  = new BscPerspectivesModel();
    }

    public function all()
    {
        return $this->model->getObjectivesWithPerspective();
    }

    public function find(int $id)
    {
        return $this->model->find($id);
    }

    public function findWithPerspective(int $id)
    {
        return $this->model->getObjectiveWithPerspective($id);
    }

    public function perspectives()
    {
        return $this->perspectiveModel->getActivePerspectives();
    }

    public function store(array $post, ?int $userId = null): bool
    {
        $perspectiveId = (int) ($post['perspective_id'] ?? 0);

        $data = [
            'perspective_id' => $perspectiveId,
            'name'           => trim($post['name'] ?? ''),
            'code'           => strtoupper(trim($post['code'] ?? '')) ?: null,
            'description'    => trim($post['description'] ?? '') ?: null,
            'weight'         => (float) ($post['weight'] ?? 0),
            'sort_order'     => (int) ($post['sort_order'] ?? $this->model->getNextSortOrder($perspectiveId)),
            'is_active'      => isset($post['is_active']) ? 1 : 0,
            'created_by'     => $userId,
            'updated_by'     => $userId,
        ];

        return $this->model->save($data);
    }

    public function update(int $id, array $post, ?int $userId = null): bool
    {
        $objective = $this->model->find($id);
        if (!$objective) return false;

        $data = [
            'perspective_id' => (int) ($post['perspective_id'] ?? $objective->perspective_id),
            'name'           => trim($post['name'] ?? ''),
            'code'           => strtoupper(trim($post['code'] ?? '')) ?: null,
            'description'    => trim($post['description'] ?? '') ?: null,
            'weight'         => (float) ($post['weight'] ?? 0),
            'sort_order'     => (int) ($post['sort_order'] ?? $objective->sort_order),
            'is_active'      => isset($post['is_active']) ? 1 : 0,
            'updated_by'     => $userId,
        ];

        return $this->model->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $objective = $this->model->find($id);
        if (!$objective) return false;
        return $this->model->delete($id);
    }

    public function toggleActive(int $id, ?int $userId = null): bool
    {
        return $this->model->toggleActive($id, $userId);
    }
}