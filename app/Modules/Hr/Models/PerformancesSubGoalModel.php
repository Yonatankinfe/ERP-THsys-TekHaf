<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Performance;
use CodeIgniter\Model;

class PerformancesSubGoalModel extends Model
{
    protected $table          = 'performance_sub_goal';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;


    // should match the categories rule in_list
    public $performanceCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'performance_id',
        'parent_goal',
        'task',
        'weight',
        'score',
        'status',
        'assigned_to',
        'assigned_by',
        'reason',
        'checked_at',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    

    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deleted_at     = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->performanceCategories = [
            'News'    => lang('Performances.labelNewsSingle'),
            'Article' => lang('Performances.labelArticle'),
            'Performance'    => lang('Performances.labelPerformance')];

        $this->categoriesKeys = implode(',', array_keys($this->performanceCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ]
        ];
    }

    /**
     * Get sub-goals with details by parent goal and assigned employee
     */
    public function getSubGoalsWithDetails($parentGoalId, $employeeId)
    {
        return $this->where('parent_goal', $parentGoalId)
                    ->where('assigned_to', $employeeId)
                    ->findAll();
    }

    /**
     * update performance sub-goal by hash id
     * @param string $hash_id
     * @param array $data
     */
    public function updatePerformanceSubGoalByHashId($hash_id,$data){
        return $this->where('hash_id', $hash_id)
                    ->set($data)
                    ->update();
    }

    /**
     * get performance sub-goal by hash id
     */
    public function getPerformanceSubGoalByHashId($hash_id)
    {
        return $this->where('hash_id', $hash_id)
                    ->first();
    }

    /**
     * Event-triggered method to delete performance meta info if the performance is being purged
     * from the system
     */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (! $data['purge']) {
            return $data;
        }

        $performance = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (! $performance) {
            return $data;
        }

        if (! empty($performance->allMeta())) {
            $performance->deleteResourceMeta();
        }

        return $data;
    }
    
}







