<?php

namespace App\Modules\Bsc\Models;

use App\Modules\Bsc\Entities\Kpi;
use CodeIgniter\Model;

class BscKpisModel extends Model
{
    protected $table          = 'bsc_kpis';
    protected $primaryKey     = 'id';
    protected $returnType     = Kpi::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'objective_id', 'name', 'code', 'description', 'unit', 
        'polarity', 'weight', 'sort_order', 'is_active', 'created_by', 'updated_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public $validationRules = [];
    protected $allowCallbacks = true;

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'objective_id' => ['rules' => 'required|integer|greater_than[0]'],
            'name'         => ['rules' => 'required|max_length[150]'],
            'code'         => ['rules' => 'permit_empty|max_length[30]'],
            'unit'         => ['rules' => 'permit_empty|max_length[30]'],
            'polarity'     => ['rules' => 'required|in_list[higher_better,lower_better]'],
            'weight'       => ['rules' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]'],
            'sort_order'   => ['rules' => 'permit_empty|integer'],
            'is_active'    => ['rules' => 'permit_empty|in_list[0,1]'],
        ];
    }

    public function getKpisWithDetails()
    {
        return $this->select('bsc_kpis.*, bsc_objectives.name as objective_name, bsc_perspectives.name as perspective_name, bsc_perspectives.color as perspective_color')
            ->join('bsc_objectives', 'bsc_objectives.id = bsc_kpis.objective_id', 'left')
            ->join('bsc_perspectives', 'bsc_perspectives.id = bsc_objectives.perspective_id', 'left')
            ->orderBy('bsc_perspectives.sort_order', 'ASC')
            ->orderBy('bsc_objectives.sort_order', 'ASC')
            ->orderBy('bsc_kpis.sort_order', 'ASC')
            ->findAll();
    }

    public function getKpiWithDetails(int $id)
    {
        return $this->select('bsc_kpis.*, bsc_objectives.name as objective_name, bsc_perspectives.name as perspective_name, bsc_perspectives.color as perspective_color')
            ->join('bsc_objectives', 'bsc_objectives.id = bsc_kpis.objective_id', 'left')
            ->join('bsc_perspectives', 'bsc_perspectives.id = bsc_objectives.perspective_id', 'left')
            ->where('bsc_kpis.id', $id)
            ->first();
    }

    /**
     * Get the total active weight for a specific objective.
     * Optionally exclude a KPI ID (useful for updates).
     */
    public function getTotalWeightByObjective(int $objectiveId, ?int $excludeId = null): float
    {
        $builder = $this->selectSum('weight')
            ->where('objective_id', $objectiveId)
            ->where('is_active', 1);

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        $result = $builder->first();
        return (float) ($result->weight ?? 0);
    }

    public function getNextSortOrder(?int $objectiveId = null): int
    {
        $builder = $this->selectMax('sort_order');
        if ($objectiveId) {
            $builder->where('objective_id', $objectiveId);
        }
        $max = $builder->first();
        return ($max && isset($max->sort_order)) ? (int) $max->sort_order + 1 : 1;
    }

    public function toggleActive($id, $userId = null)
    {
        $kpi = $this->find($id);
        if (!$kpi) return false;
        $kpi->is_active = $kpi->is_active ? 0 : 1;
        if ($userId !== null) $kpi->updated_by = $userId;
        return $this->save($kpi);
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