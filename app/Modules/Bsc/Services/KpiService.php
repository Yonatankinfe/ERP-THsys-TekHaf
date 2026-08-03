<?php

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Models\BscKpisModel;
use App\Modules\Bsc\Models\BscObjectivesModel;

class KpiService
{
    protected BscKpisModel $model;
    protected BscObjectivesModel $objectiveModel;

    public function __construct()
    {
        $this->model           = new BscKpisModel();
        $this->objectiveModel  = new BscObjectivesModel();
    }

    public function all()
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

    /**
     * Return objectives grouped by perspective.
     * Each objective carries:
     *   - weight      : the objective's own weight (cap for KPI sum)
     *   - used_weight : sum of active KPI weights under this objective
     *                   (excluding $excludeKpiId when editing)
     */
    public function objectivesGrouped(?int $excludeKpiId = null)
    {
        $objectives = $this->objectiveModel
            ->select('bsc_objectives.id, bsc_objectives.name, bsc_objectives.weight, bsc_perspectives.name as perspective_name, bsc_perspectives.id as perspective_id')
            ->join('bsc_perspectives', 'bsc_perspectives.id = bsc_objectives.perspective_id', 'left')
            ->where('bsc_objectives.is_active', 1)
            ->orderBy('bsc_perspectives.sort_order', 'ASC')
            ->orderBy('bsc_objectives.sort_order', 'ASC')
            ->findAll();

        // Sum KPI weights per objective (optionally excluding one KPI)
        $builder = $this->model->select('objective_id, SUM(weight) as used_weight')
                               ->where('is_active', 1);
        if ($excludeKpiId) {
            $builder->where('id !=', $excludeKpiId);
        }
        $usedRows = $builder->groupBy('objective_id')->findAll();

        $usedMap = [];
        foreach ($usedRows as $row) {
            $usedMap[$row->objective_id] = (float) $row->used_weight;
        }

        $grouped = [];
        foreach ($objectives as $obj) {
            $pid = $obj->perspective_id ?? 0;
            if (!isset($grouped[$pid])) {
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

    public function store(array $post, ?int $userId = null): bool
    {
        $objectiveId = (int) ($post['objective_id'] ?? 0);

        $data = [
            'objective_id' => $objectiveId,
            'name'         => trim($post['name'] ?? ''),
            'code'         => strtoupper(trim($post['code'] ?? '')) ?: null,
            'description'  => trim($post['description'] ?? '') ?: null,
            'unit'         => trim($post['unit'] ?? '') ?: null,
            'polarity'     => $post['polarity'] ?? 'higher_better',
            'weight'       => (float) ($post['weight'] ?? 0),
            'sort_order'   => (int) ($post['sort_order'] ?? $this->model->getNextSortOrder($objectiveId)),
            'is_active'    => isset($post['is_active']) ? 1 : 0,
            'created_by'   => $userId,
            'updated_by'   => $userId,
        ];

        return $this->model->save($data);
    }

    public function update(int $id, array $post, ?int $userId = null): bool
    {
        $kpi = $this->model->find($id);
        if (!$kpi) return false;

        $data = [
            'objective_id' => (int) ($post['objective_id'] ?? $kpi->objective_id),
            'name'         => trim($post['name'] ?? ''),
            'code'         => strtoupper(trim($post['code'] ?? '')) ?: null,
            'description'  => trim($post['description'] ?? '') ?: null,
            'unit'         => trim($post['unit'] ?? '') ?: null,
            'polarity'     => $post['polarity'] ?? 'higher_better',
            'weight'       => (float) ($post['weight'] ?? 0),
            'sort_order'   => (int) ($post['sort_order'] ?? $kpi->sort_order),
            'is_active'    => isset($post['is_active']) ? 1 : 0,
            'updated_by'   => $userId,
        ];

        return $this->model->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $kpi = $this->model->find($id);
        if (!$kpi) return false;
        return $this->model->delete($id);
    }

    public function toggleActive(int $id, ?int $userId = null): bool
    {
        return $this->model->toggleActive($id, $userId);
    }
}