<?php

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Models\BscKpisModel;
use App\Modules\Bsc\Models\BscObjectivesModel;
use CodeIgniter\I18n\Time;
use Exception;

class KpiService
{
    private BscKpisModel $model;
    private BscObjectivesModel $objectiveModel;

    public function __construct(
        BscKpisModel $model,
        BscObjectivesModel $objectiveModel
    ) {
        $this->model          = $model;
        $this->objectiveModel = $objectiveModel;
    }

    protected function validationRules(): array
    {
        return [
            'objective_id'      => ['label' => 'Objective',    'rules' => 'required|integer'],
            'name'              => ['label' => 'KPI name',     'rules' => 'required|min_length[2]|max_length[200]'],
            'unit'              => ['label' => 'Unit',         'rules' => 'permit_empty|max_length[30]'],
            'polarity'          => ['label' => 'Polarity',     'rules' => 'required|in_list[higher_better,lower_better]'],
            'frequency'         => ['label' => 'Frequency',    'rules' => 'required|in_list[daily,weekly,monthly,quarterly,yearly]'],
            'weight'            => ['label' => 'Weight',       'rules' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]'],
            'sort_order'        => ['label' => 'Sort order',   'rules' => 'permit_empty|integer'],
        ];
    }

    public function all(): array
    {
        return $this->model->getKpisWithDetails();
    }

    public function find(int $id)
    {
        return $this->model->find($id);
    }

    public function findWithDetails(int $id)
    {
        return $this->model->getKpiWithDetails($id);
    }

    public function objectivesGrouped(?int $excludeKpiId = null): array
    {
        $objectives = $this->objectiveModel->gettingObjectivesWithPerspecti();
        $usedMap    = $this->model->getUsedWeightsMap($excludeKpiId);

        $grouped = [];
        foreach ($objectives as $obj) {
            $pid = $obj->perspective_id ?? 0;
            if (! isset($grouped[$pid])) {
                $grouped[$pid] = [
                    'perspective_name' => $obj->perspective_name ?? 'Unassigned',
                    'objectives'       => [],
                ];
            }
            $obj->used_weight = $usedMap[$obj->id] ?? 0;
            $grouped[$pid]['objectives'][] = $obj;
        }

        return $grouped;
    }

    public function validateAndSaveBatch(array $kpis, ?int $userId = null): array
    {
        $validation = \Config\Services::validation();
        $validation->setRules($this->validationRules());

        $errors = [];
        $count  = 0;
        $userId = $userId ?? auth()->id();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            foreach ($kpis as $row) {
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
        $kpi = $this->model->find($id);
        if (! $kpi) {
            return ['success' => false, 'message' => 'KPI not found.'];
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

        if (! $this->isWeightWithinLimit($data['objective_id'], (float) $data['weight'])) {
            return ['success' => false, 'message' => 'Total KPI weight for this objective exceeds 100%.'];
        }

        $insertId = $this->model->insert($data);
        
        if (! $insertId) {
            // 1. Get the actual database error
            $dbError = \Config\Database::connect()->error();
            $errorMsg = $dbError['message'] ?? 'Unknown database error';
            
            // 2. Check for model-level validation errors
            $modelErrors = $this->model->errors();
            if (!empty($modelErrors)) {
                $errorMsg .= ' | Validation: ' . implode(', ', $modelErrors);
            }

            // 3. Return the REAL error to your screen
            return ['success' => false, 'message' => 'DB ERROR: ' . $errorMsg];
        }

        return ['success' => true];
    }

    private function updateOne(int $id, array $row, int $userId): array
    {
        $existing = $this->model->find($id);
        $data     = $this->prepareData($row, $existing, $userId);

        if (! $this->isWeightWithinLimit($data['objective_id'], (float) $data['weight'], $id)) {
            return ['success' => false, 'message' => 'Total KPI weight for this objective exceeds 100%.'];
        }

        return $this->model->update($id, $data)
            ? ['success' => true]
            : ['success' => false, 'message' => 'Failed to update KPI.'];
    }

    public function delete(int $id): bool
    {
        $kpi = $this->model->find($id);
        if (! $kpi) return false;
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

    private function isWeightWithinLimit(int $objectiveId, float $newWeight, ?int $excludeId = null): bool
    {
        $used = $this->model->getTotalWeightByObjective($objectiveId, $excludeId);
        return ($used + $newWeight) <= 100.0001;
    }

    private function prepareData(array $post, ?object $existing, int $userId): array
    {
        $sortOrder = (int) ($post['sort_order'] ?? ($existing->sort_order ?? 0));

        $data = [
            'objective_id' => (int) ($post['objective_id'] ?? 0),
            'name'         => trim($post['name'] ?? ''),
            'code'         => strtoupper(trim($post['code'] ?? '')) ?: null,
            'description'  => trim($post['description'] ?? '') ?: null,
            'unit'         => trim($post['unit'] ?? '') ?: null,
            'formula_id'   => !empty($post['formula_id']) ? (int) $post['formula_id'] : null,
            'polarity'     => $post['polarity'] ?? ($existing->polarity ?? 'higher_better'),
            'frequency'    => $post['frequency'] ?? ($existing->frequency ?? 'monthly'),
            'weight'       => (float) ($post['weight'] ?? 0),
            'sort_order'   => $sortOrder,
            'is_active'    => isset($post['is_active']) ? 1 : 0,
            'updated_by'   => $userId,
        ];

        if (! $existing) {
            $data['created_by'] = $userId;
        }

        return $data;
    }
}