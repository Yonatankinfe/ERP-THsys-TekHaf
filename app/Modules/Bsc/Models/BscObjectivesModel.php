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
        'perspective_id',
        'name',
        'code',
        'description',
        'weight',
        'sort_order',
        'is_active',
        'created_by',
        'updated_by',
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
            'perspective_id' => [
                'rules'  => 'required|integer|greater_than[0]',
                'errors' => [
                    'required'      => 'Please select a perspective.',
                    'greater_than'  => 'Please select a valid perspective.',
                ],
            ],
            'name' => [
                'rules' => 'required|max_length[150]',
            ],
            'code' => [
                'rules' => 'permit_empty|max_length[30]',
            ],
            'weight' => [
                'rules' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'sort_order' => [
                'rules' => 'permit_empty|integer',
            ],
            'is_active' => [
                'rules' => 'permit_empty|in_list[0,1]',
            ],
        ];
    }

    /**
     * All objectives joined with perspective info.
     */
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

    /**
     * Single objective with perspective info.
     */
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
        return $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();
    }

    public function getByPerspective(int $perspectiveId)
    {
        return $this->where('perspective_id', $perspectiveId)
            ->orderBy('sort_order', 'ASC')
            ->findAll();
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
}