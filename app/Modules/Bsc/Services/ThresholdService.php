<?php

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Models\BscThresholdsModel;
use Exception;

class ThresholdService
{
    private BscThresholdsModel $model;

    public function __construct(BscThresholdsModel $model)
    {
        $this->model = $model;
    }

    protected function validationRules(): array
    {
        return [
            'operator'  => ['label' => 'Operator',   'rules' => 'required|in_list[<,<=,>,>=,=,between]'],
            'value'     => ['label' => 'Value',      'rules' => 'permit_empty|decimal'],
            'min_value' => ['label' => 'Min value',  'rules' => 'permit_empty|decimal'],
            'max_value' => ['label' => 'Max value',  'rules' => 'permit_empty|decimal'],
            'color'     => ['label' => 'Color',      'rules' => 'permit_empty|max_length[20]'],
            'label'     => ['label' => 'Label',      'rules' => 'permit_empty|max_length[50]'],
            'sort_order'=> ['label' => 'Sort order', 'rules' => 'permit_empty|integer'],
        ];
    }

    public function all(): array
    {
        return $this->model->getAllOrdered();
    }

    public function find(int $id)
    {
        return $this->model->find($id);
    }

    public function validateAndSaveBatch(array $thresholds, ?int $userId = null): array
    {
        $validation = \Config\Services::validation();
        $validation->setRules($this->validationRules());

        $errors = [];
        $count  = 0;

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            foreach ($thresholds as $row) {
                $op = $row['operator'] ?? 'between';
                if ($op === 'between') {
                    if (empty($row['min_value']) || empty($row['max_value'])) {
                        $errors[] = 'Min and Max values are required for "between" operator.';
                        continue;
                    }
                    if ((float) $row['min_value'] >= (float) $row['max_value']) {
                        $errors[] = 'Min value must be less than Max value.';
                        continue;
                    }
                } else {
                    if (empty($row['value'])) {
                        $errors[] = "A value is required for operator \"{$op}\".";
                        continue;
                    }
                }

                if (! $validation->run($row)) {
                    $errors = array_merge($errors, $validation->getErrors());
                    continue;
                }

                $ok = $this->save($row);
                if ($ok) {
                    $count++;
                } else {
                    $errors[] = 'Failed to save threshold to database.';
                }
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

    public function save(array $post): bool
    {
        $data = $this->prepareData($post, null);
        return $this->model->save($data);
    }

    public function validateAndUpdate(int $id, array $post): array
    {
        $threshold = $this->model->find($id);
        if (! $threshold) {
            return ['success' => false, 'message' => 'Threshold not found.'];
        }

        $validation = \Config\Services::validation();
        $validation->setRules($this->validationRules());

        $op = $post['operator'] ?? 'between';
        if ($op === 'between') {
            if (empty($post['min_value']) || empty($post['max_value'])) {
                return ['success' => false, 'errors' => ['Min and Max values are required for "between" operator.']];
            }
            if ((float) $post['min_value'] >= (float) $post['max_value']) {
                return ['success' => false, 'errors' => ['Min value must be less than Max value.']];
            }
        } else {
            if (empty($post['value'])) {
                return ['success' => false, 'errors' => ["A value is required for operator \"{$op}\"."]];
            }
        }

        if (! $validation->run($post)) {
            return ['success' => false, 'errors' => $validation->getErrors()];
        }

        $data = $this->prepareData($post, $threshold);

        $ok = $this->model->update($id, $data);
        return $ok
            ? ['success' => true]
            : ['success' => false, 'message' => 'Threshold could not be updated.'];
    }

    public function delete(int $id): bool
    {
        $threshold = $this->model->find($id);
        if (! $threshold) return false;
        return $this->model->delete($id);
    }

    public function reorder(array $orderedIds): bool
    {
        return $this->model->reorder($orderedIds);
    }

    private function prepareData(array $post, ?object $existing): array
    {
        $operator  = $post['operator'] ?? ($existing->operator ?? 'between');
        $sortOrder = (int) ($post['sort_order'] ?? ($existing->sort_order ?? $this->model->getNextSortOrder()));

        $minValue = null;
        $maxValue = null;

        switch ($operator) {
            case '<':
            case '<=':
                $maxValue = ! empty($post['value']) ? (float) $post['value'] : null;
                break;
            case '>':
            case '>=':
            case '=':
                $minValue = ! empty($post['value']) ? (float) $post['value'] : null;
                break;
            case 'between':
                $minValue = ! empty($post['min_value']) ? (float) $post['min_value'] : null;
                $maxValue = ! empty($post['max_value']) ? (float) $post['max_value'] : null;
                break;
        }

        $data = [
            'operator'    => $operator,
            'min_value'   => $minValue,
            'max_value'   => $maxValue,
            'color'       => $post['color'] ?? ($existing->color ?? '#6b7280'),
            'label'       => trim($post['label'] ?? '') ?: null,
            'description' => trim($post['description'] ?? '') ?: null,
            'sort_order'  => $sortOrder,
        ];

        return $data;
    }
}