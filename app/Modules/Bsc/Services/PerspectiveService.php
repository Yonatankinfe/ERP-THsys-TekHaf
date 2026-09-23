<?php

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Models\BscPerspectivesModel;
use App\Modules\Bsc\Models\BscObjectivesModel;
use App\Modules\Bsc\Models\BscKpisModel;
use CodeIgniter\I18n\Time;
use Exception;

class PerspectiveService
{
    private BscPerspectivesModel $model;
    private BscObjectivesModel $objectiveModel;
    private BscKpisModel $kpiModel;

    public function __construct(
        BscPerspectivesModel $model,
        BscObjectivesModel $objectiveModel,
        BscKpisModel $kpiModel
    ) {
        $this->model          = $model;
        $this->objectiveModel = $objectiveModel;
        $this->kpiModel       = $kpiModel;
    }

    protected function validationRules(): array
    {
        return [
            'name'       => ['label' => 'Name',       'rules' => 'required|min_length[2]|max_length[120]'],
            'code'       => ['label' => 'Code',       'rules' => 'required|min_length[1]|max_length[30]'],
            'weight'     => ['label' => 'Weight',     'rules' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]'],
            'sort_order' => ['label' => 'Sort order', 'rules' => 'permit_empty|integer'],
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

    public function totalActiveWeight(): float
    {
        return (float) $this->model->getTotalActiveWeight();
    }

    public function nextSortOrder(): int
    {
        return (int) $this->model->getNextSortOrder();
    }

    public function validateAndSaveBatch(array $perspectives, ?int $userId = null): array
    {
        $validation = \Config\Services::validation();
        $validation->setRules($this->validationRules());

        $errors = [];
        $count  = 0;
        $userId = $userId ?? auth()->id();

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            foreach ($perspectives as $row) {
                if (! $validation->run($row)) {
                    $errors = array_merge($errors, $validation->getErrors());
                    continue;
                }

                $ok = $this->save($row, $userId);
                if ($ok) $count++;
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

    public function save(array $post, ?int $userId = null): bool
    {
        $data = $this->prepareData($post, null, $userId);
        return $this->model->save($data);
    }

    public function validateAndUpdate(int $id, array $post, ?int $userId = null): array
    {
        $perspective = $this->model->find($id);
        if (! $perspective) {
            return ['success' => false, 'message' => 'Perspective not found.'];
        }

        $validation = \Config\Services::validation();
        $validation->setRules($this->validationRules());

        if (! $validation->run($post)) {
            return ['success' => false, 'errors' => $validation->getErrors()];
        }

        $userId = $userId ?? auth()->id();
        $data   = $this->prepareData($post, $perspective, $userId);

        $ok = $this->model->update($id, $data);
        return $ok
            ? ['success' => true]
            : ['success' => false, 'message' => 'Perspective could not be updated.'];
    }

    public function delete(int $id): bool
    {
        $perspective = $this->model->find($id);
        if (! $perspective) return false;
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

    /**
     * Build grouped data for the main dashboard view.
     */
    public function getBscHierarchy(): array
    {
        $perspectives       = $this->model->getAllOrdered();
        $activePerspectives = $this->model->getActivePerspectives();
        $totalWeight        = $this->model->getTotalActiveWeight();
        $objectives         = $this->objectiveModel->getObjectivesWithPerspective();
        $kpis               = $this->kpiModel->getKpisWithDetails();

        $groupedObjectives = [];
        foreach ($perspectives as $p) {
            $groupedObjectives[$p->id] = [
                'perspective' => $p,
                'objectives'  => [],
            ];
        }

        foreach ($objectives as $obj) {
            $pid = $obj->perspective_id;
            if (isset($groupedObjectives[$pid])) {
                $groupedObjectives[$pid]['objectives'][$obj->id] = [
                    'data' => $obj,
                    'kpis' => [],
                ];
            }
        }

        foreach ($kpis as $kpi) {
            $oid = $kpi->objective_id;
            foreach ($groupedObjectives as &$group) {
                if (isset($group['objectives'][$oid])) {
                    $group['objectives'][$oid]['kpis'][] = $kpi;
                    break;
                }
            }
        }

        return [
            'perspectives'       => $perspectives,
            'totalWeight'        => $totalWeight,
            'objectives'         => $objectives,
            'groupedObjectives'  => $groupedObjectives,
            'activePerspectives' => $activePerspectives,
        ];
    }

    private function prepareData(array $post, ?object $existing, ?int $userId): array
    {
        $sortOrder = (int) ($post['sort_order'] ?? ($existing->sort_order ?? $this->model->getNextSortOrder()));

        $data = [
            'name'        => trim($post['name'] ?? ''),
            'code'        => strtoupper(trim($post['code'] ?? '')),
            'description' => trim($post['description'] ?? '') ?: null,
            'weight'      => (float) ($post['weight'] ?? 0),
            'sort_order'  => $sortOrder,
            'color'       => $post['color'] ?? ($existing->color ?? '#4f46e5'),
            'icon'        => $post['icon']  ?? ($existing->icon  ?? 'target'),
            'is_active'   => isset($post['is_active']) ? 1 : 0,
            'updated_by'  => $userId,
            'updated_at'  => Time::now()->toDateTimeString(),
        ];

        if (! $existing) {
            $data['created_by'] = $userId;
            $data['created_at'] = Time::now()->toDateTimeString();
        }

        return $data;
    }
}