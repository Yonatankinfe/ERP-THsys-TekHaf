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

    public function objectivesGrouped(?int $excludeKpiId = null)
    {
       

        $objectives = $this->objectiveModel->gettingObjectivesWithPerspecti();
         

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

    public function storeBatch(array $kpis, ?int $userId = null): array
    {
        return $this->model->saveBatchWithWeightCheck($kpis, $userId);
    }

    public function update(int $id, array $post, ?int $userId = null): array
    {
        return $this->model->updateWithWeightCheck($id, $post, $userId);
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