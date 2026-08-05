<?php

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Models\BscObjectivesModel;
use App\Modules\Bsc\Models\BscPerspectivesModel;
use CodeIgniter\I18n\Time;
use Exception;

class ObjectiveService
{
    private BscObjectivesModel $model;
    private BscPerspectivesModel $perspectiveModel;

    public function __construct(
        BscObjectivesModel $model,
        BscPerspectivesModel $perspectiveModel
    ) {
        $this->model            = $model;
        $this->perspectiveModel = $perspectiveModel;
    }

    protected function validationRules(): array
    {
        return [
            'perspective_id' => ['label' => 'Perspective', 'rules' => 'required|integer'],
            'name'           => ['label' => 'Name',        'rules' => 'required|min_length[2]|max_length[200]'],
            'weight'         => ['label' => 'Weight',      'rules' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]'],
            'sort_order'     => ['label' => 'Sort order',  'rules' => 'permit_empty|integer'],
        ];
    }

    public function all(): array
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

    public function perspectives(): array
    {
        return $this->perspectiveModel->getActivePerspectives();
    }

    public function validateAndSaveBatch(array $objectives, ?int $userId = null): array
    {
        $validation = \Config\Services::validation();
        $validation->setRules($this->validationRules());

        $errors = [];
        $count  = 0;
        $userId = $userId ?? auth()->id();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            foreach ($objectives as $row) {
                if (! $validation->run($row)) {
                    $errors = array_merge($errors, $validation->getErrors());
                    continue;
                }

                $result = $this->saveOne($row, $userId);
                if (! $result['success']) {
                    $errors[] = $result['message'];
                    continue;
                }
                $count++;
            }

            if (! empty($errors)) {
                $db->transRollback();
                return ['success' => false, 'errors' => array_values(array_unique($errors))];
            }

            $db->transComplete();
            return ['success' => true, 'count' => $count];

        } catch (Exception $e) {
            $db->transRollback();
            return ['success' => false, 'errors' => [$e->getMessage()]];
        }
    }

    public function validateAndUpdate(int $id, array $post, ?int $userId = null): array
    {
        $objective = $this->model->find($id);
        if (! $objective) {
            return ['success' => false, 'message' => 'Objective not found.'];
        }

        $validation = \Config\Services::validation();
        $validation->setRules($this->validationRules());

        if (! $validation->run($post)) {
            return ['success' => false, 'errors' => $validation->getErrors()];
        }

        $userId = $userId ?? auth()->id();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $result = $this->updateOne($id, $post, $userId);

            if (! $result['success']) {
                $db->transRollback();
                return $result;
            }

            $db->transComplete();
            return ['success' => true];

        } catch (Exception $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function saveOne(array $row, int $userId): array
    {
        $data = $this->prepareData($row, null, $userId);

        if (! $this->isWeightWithinLimit($data['perspective_id'], (float) $data['weight'])) {
            $perspective = $this->perspectiveModel->find($data['perspective_id']);
            $name = $perspective ? $perspective->name : 'this perspective';
            return ['success' => false, 'message' => "Total weight for '{$name}' exceeds the available limit."];
        }

        return $this->model->insert($data)
            ? ['success' => true]
            : ['success' => false, 'message' => 'Failed to save objective.'];
    }

    private function updateOne(int $id, array $row, int $userId): array
    {
        $existing = $this->model->find($id);
        $data     = $this->prepareData($row, $existing, $userId);

        if (! $this->isWeightWithinLimit($data['perspective_id'], (float) $data['weight'], $id)) {
            $perspective = $this->perspectiveModel->find($data['perspective_id']);
            $name = $perspective ? $perspective->name : 'this perspective';
            return ['success' => false, 'message' => "Total weight for '{$name}' exceeds the available limit."];
        }

        return $this->model->update($id, $data)
            ? ['success' => true]
            : ['success' => false, 'message' => 'Failed to update objective.'];
    }

    public function delete(int $id): bool
    {
        $objective = $this->model->find($id);
        if (! $objective) return false;
        return $this->model->delete($id);
    }

    public function toggleActive(int $id, ?int $userId = null): bool
    {
        return $this->model->toggleActive($id, $userId ?? auth()->id());
    }

    public function reorder(array $orderedIds): bool
    {
        return $this->model->reorder($orderedIds);
    }

    private function isWeightWithinLimit(int $perspectiveId, float $newWeight, ?int $excludeId = null): bool
    {
        $perspective = $this->perspectiveModel->find($perspectiveId);
        if (! $perspective) return false;

        $used  = $this->model->getTotalWeightByPerspective($perspectiveId, $excludeId);
        $limit = (float) $perspective->weight;

        return ($used + $newWeight) <= $limit + 0.0001;
    }

    private function prepareData(array $post, ?object $existing, int $userId): array
    {
        $sortOrder = (int) ($post['sort_order'] ?? ($existing->sort_order ?? 0));

        $data = [
            'perspective_id' => (int) ($post['perspective_id'] ?? 0),
            'name'           => trim($post['name'] ?? ''),
            'code'           => strtoupper(trim($post['code'] ?? '')) ?: null,
            'description'    => trim($post['description'] ?? '') ?: null,
            'weight'         => (float) ($post['weight'] ?? 0),
            'sort_order'     => $sortOrder,
            'is_active'      => isset($post['is_active']) ? 1 : 0,
            'updated_by'     => $userId,
            'updated_at'     => Time::now()->toDateTimeString(),
        ];

        if (! $existing) {
            $data['created_by'] = $userId;
            $data['created_at'] = Time::now()->toDateTimeString();
        }

        return $data;
    }
}