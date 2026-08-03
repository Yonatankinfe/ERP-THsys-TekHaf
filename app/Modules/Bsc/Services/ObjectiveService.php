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

    public function storeBatch(array $objectives, ?int $userId = null): array
    {
        return $this->model->saveBatchWithWeightCheck($objectives, $userId);
    }

    public function update(int $id, array $post, ?int $userId = null): array
    {
        return $this->model->updateWithWeightCheck($id, $post, $userId);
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