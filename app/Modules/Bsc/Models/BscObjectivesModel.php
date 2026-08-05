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

    public function getObjectivesWithPerspective()
    {
        return $this->select(
            'bsc_objectives.*, bsc_perspectives.name as perspective_name, 
             bsc_perspectives.code as perspective_code, bsc_perspectives.color as perspective_color, 
             bsc_perspectives.icon as perspective_icon, bsc_perspectives.sort_order as perspective_sort_order'
        )
            ->join('bsc_perspectives', 'bsc_perspectives.id = bsc_objectives.perspective_id', 'left')
            ->orderBy('bsc_perspectives.sort_order', 'ASC')
            ->orderBy('bsc_objectives.sort_order', 'ASC')
            ->findAll();
    }

    public function getObjectiveWithPerspective(int $id)
    {
        return $this->select(
            'bsc_objectives.*, bsc_perspectives.name as perspective_name, 
             bsc_perspectives.code as perspective_code, bsc_perspectives.color as perspective_color, 
             bsc_perspectives.icon as perspective_icon'
        )
            ->join('bsc_perspectives', 'bsc_perspectives.id = bsc_objectives.perspective_id', 'left')
            ->where('bsc_objectives.id', $id)
            ->first();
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

    public function gettingObjectivesWithPerspecti()
    {
        return $this->select('bsc_objectives.id, bsc_objectives.name, bsc_objectives.weight, bsc_perspectives.name as perspective_name, bsc_perspectives.id as perspective_id')
            ->join('bsc_perspectives', 'bsc_perspectives.id = bsc_objectives.perspective_id', 'left')
            ->where('bsc_objectives.is_active', 1)
            ->orderBy('bsc_perspectives.sort_order', 'ASC')
            ->orderBy('bsc_objectives.sort_order', 'ASC')
            ->findAll();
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
}