<?php

namespace App\Modules\Bsc\Models;

use App\Modules\Bsc\Entities\Objective;
use CodeIgniter\Model;

class BscObjectivesModel extends Model
{
    protected $table          = 'bsc_objectives';
    protected $primaryKey     = 'id';
    protected $returnType     = Objective::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'perspective_id', 'name', 'code', 'description', 'weight', 
        'sort_order', 'is_active', 'created_by', 'updated_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public $validationRules   = [];
    protected $allowCallbacks = true;

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'perspective_id' => ['rules' => 'required|integer|greater_than[0]'],
            'name'           => ['rules' => 'required|max_length[150]'],
            'code'           => ['rules' => 'permit_empty|max_length[30]'],
            'weight'         => ['rules' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]'],
            'sort_order'     => ['rules' => 'permit_empty|integer'],
            'is_active'      => ['rules' => 'permit_empty|in_list[0,1]'],
        ];
    }

    public function getObjectivesWithPerspective()
    {
        return $this->select(
            'bsc_objectives.*, ' .
            'bsc_perspectives.name as perspective_name, ' .
            'bsc_perspectives.code as perspective_code, ' .
            'bsc_perspectives.color as perspective_color, ' .
            'bsc_perspectives.icon as perspective_icon, ' .
            'bsc_perspectives.sort_order as perspective_sort_order'
        )
            ->join('bsc_perspectives', 'bsc_perspectives.id = bsc_objectives.perspective_id', 'left')
            ->orderBy('bsc_perspectives.sort_order', 'ASC')
            ->orderBy('bsc_objectives.sort_order', 'ASC')
            ->findAll();
    }

    public function getObjectiveWithPerspective(int $id)
    {
        return $this->select(
            'bsc_objectives.*, ' .
            'bsc_perspectives.name as perspective_name, ' .
            'bsc_perspectives.code as perspective_code, ' .
            'bsc_perspectives.color as perspective_color, ' .
            'bsc_perspectives.icon as perspective_icon'
        )
            ->join('bsc_perspectives', 'bsc_perspectives.id = bsc_objectives.perspective_id', 'left')
            ->where('bsc_objectives.id', $id)
            ->first();
    }

    public function getActiveObjectives()
    {
        return $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
    }

    public function getTotalWeightByPerspective(int $perspectiveId, ?int $excludeId = null): float
    {
        $builder = $this->selectSum('weight')
            ->where('perspective_id', $perspectiveId)
            ->where('is_active', 1);

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        $result = $builder->first();
        return (float) ($result->weight ?? 0);
    }

    public function getNextSortOrder(?int $perspectiveId = null): int
    {
        $builder = $this->selectMax('sort_order');
        if ($perspectiveId) {
            $builder->where('perspective_id', $perspectiveId);
        }
        $max = $builder->first();
        return ($max && isset($max->sort_order)) ? (int) $max->sort_order + 1 : 1;
    }

    public function toggleActive($id, $userId = null)
    {
        $objective = $this->find($id);
        if (!$objective) return false;
        $objective->is_active = $objective->is_active ? 0 : 1;
        if ($userId !== null) $objective->updated_by = $userId;
        return $this->save($objective);
    }

    public function reorder(array $orderedIds)
    {
        $this->db->transStart();
        foreach ($orderedIds as $index => $id) {
            $this->update($id, ['sort_order' => $index]);
        }
        $this->db->transComplete();
        return $this->db->transStatus();
    }

    /**
     * Handles batch creation with weight validation.
     */
    public function saveBatchWithWeightCheck(array $objectives, ?int $userId = null): array
    {
        $errors = [];
        $count  = 0;
        $perspectiveModel = new BscPerspectivesModel();

        $newWeightsByPerspective = [];
        foreach ($objectives as $obj) {
            $pid = $obj['perspective_id'] ?? 0;
            if (!isset($newWeightsByPerspective[$pid])) $newWeightsByPerspective[$pid] = 0;
            if (isset($obj['is_active'])) {
                $newWeightsByPerspective[$pid] += (float)($obj['weight'] ?? 0);
            }
        }

        foreach ($newWeightsByPerspective as $pid => $newWeightSum) {
            $perspective = $perspectiveModel->find($pid);
            if ($perspective) {
                $usedWeight = $this->getTotalWeightByPerspective($pid);
                $perspWeight = (float)$perspective->weight;
                
                if (($usedWeight + $newWeightSum) > $perspWeight) {
                    $available = $perspWeight - $usedWeight;
                    $errors[] = "Total weight for '{$perspective->name}' exceeds the available limit. Available: {$available}%. Attempted to add: {$newWeightSum}%.";
                }
            }
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors, 'count' => 0];
        }

        foreach ($objectives as $obj) {
            $perspectiveId = (int) ($obj['perspective_id'] ?? 0);
            $data = [
                'perspective_id' => $perspectiveId,
                'name'           => trim($obj['name'] ?? ''),
                'code'           => strtoupper(trim($obj['code'] ?? '')) ?: null,
                'description'    => trim($obj['description'] ?? '') ?: null,
                'weight'         => (float) ($obj['weight'] ?? 0),
                'sort_order'     => (int) ($obj['sort_order'] ?? $this->getNextSortOrder($perspectiveId)),
                'is_active'      => isset($obj['is_active']) ? 1 : 0,
                'created_by'     => $userId,
                'updated_by'     => $userId,
            ];
            if ($this->save($data)) $count++;
        }

        return ['success' => true, 'errors' => [], 'count' => $count];
    }

    /**
     * Handles single update with weight validation.
     */
    public function updateWithWeightCheck(int $id, array $post, ?int $userId = null): array
    {
        $objective = $this->find($id);
        if (!$objective) return ['success' => false, 'error' => 'Objective not found.'];

        $perspectiveId = (int) ($post['perspective_id'] ?? $objective->perspective_id);
        $newWeight = (float) ($post['weight'] ?? 0);
        $isActive = isset($post['is_active']) ? 1 : 0;

        $perspectiveModel = new BscPerspectivesModel();
        $perspective = $perspectiveModel->find($perspectiveId);
        
        if ($perspective) {
            $usedWeight = $this->getTotalWeightByPerspective($perspectiveId, $id);
            $futureTotalWeight = $usedWeight + ($isActive ? $newWeight : 0);
            
            if ($futureTotalWeight > (float)$perspective->weight) {
                $available = (float)$perspective->weight - $usedWeight;
                return ['success' => false, 'error' => "Weight for '{$perspective->name}' exceeds the available limit. Available: {$available}%. You tried to set: {$newWeight}%."];
            }
        }

        $data = [
            'perspective_id' => $perspectiveId,
            'name'           => trim($post['name'] ?? ''),
            'code'           => strtoupper(trim($post['code'] ?? '')) ?: null,
            'description'    => trim($post['description'] ?? '') ?: null,
            'weight'         => $newWeight,
            'sort_order'     => (int) ($post['sort_order'] ?? $objective->sort_order),
            'is_active'      => $isActive,
            'updated_by'     => $userId,
        ];

        if ($this->update($id, $data)) {
            return ['success' => true, 'error' => null];
        }
        return ['success' => false, 'error' => 'Failed to update objective.'];
    }


    public function gettingObjectivesWithPerspecti()
    {
        return $this->select('bsc_objectives.id, bsc_objectives.name, bsc_objectives.weight, bsc_perspectives.name as perspective_name, bsc_perspectives.id as perspective_id')
            ->join('bsc_perspectives', 'bsc_perspectives.id = bsc_objectives.perspective_id', 'left')
            ->where('bsc_objectives.is_active', 1)
            ->orderBy('bsc_perspectives.sort_order', 'ASC')
            ->orderBy('bsc_objectives.sort_order', 'ASC')
            ->findAll();
    }
}