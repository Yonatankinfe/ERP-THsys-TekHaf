<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Performance;
use CodeIgniter\Model;

class PerformancesModel extends Model
{
    protected $table          = 'performances';
    protected $primaryKey     = 'id';
    protected $returnType     = Performance::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $performanceCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'title',
        'description',
        'attachment',
        'start_date',
        'end_date',
        'status',
        'total_weight',
        'created_by',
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
     * Get performances by status
     * 
     * @param string $status Performance status
     */
    public function getPerformancesByStatus($status)
    {
        return $this->where('status', $status)
                    ->findAll();
    }


    /**
     * Get active performances for department heads
     */
    public function getActivePerformancesForDeptHeads(){
        return $this->where('status', 'active')
                    ->findAll();
    }
    
    /**
     * get performance by performance goal id
    */
    public function getPerformanceIdByPerformanceGoal($performanceId)
    {
        return $this->where('id', $performanceId)
                    ->first();
    }

    /**
     * save performance by hash id 
     * form draft to active
     * @param string $hashId Performance hash ID
     * @param array $data Data to update
     */
    public function updatePerformanceByHashId($hashId, $data)
    {
        return $this->where('hash_id', $hashId)->set($data)->update();
    }

    /**
     * get performance by hash id
     */
    public function getPerformancesByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)
                    ->first();
    }

     /**
     * Get all performances with approval_status = 'approved'
     *
     * @return array|Performance[]
     */
    public function getApprovedPerformances()
    {
        return $this->where('approval_status', 'approved')
                    ->findAll();
    }

    /**
     * Count performances by status
     * 
     * @param string $status Performance status
     * @return int
     */
    public function countByStatus($status)
    {
        return $this->where('status', $status)
                    ->countAllResults();
    }

    /**
     * Get the name (title) of a performance by its ID
     *
     * @param int $id
     * @return string|null
     */
    public function getPerformancesName($id)
        {
            $performance = $this->find($id);

            if ($performance === null) {
                return null;
            }

            // Handle both entity and array cases
            return is_array($performance) ? ($performance['title'] ?? null) : ($performance->title ?? null);
        }
    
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

    /**
     * Get all performances with their goals.
     *
     * @return array
     */
    public function getAllPerformancesWithGoals()
    {
        return $this->select('performances.*, performance_goals.title as goal_title, performance_goals.description as goal_description')
                    ->join('performance_goals', 'performance_goals.performance_id = performances.id', 'left')
                    ->findAll();
    }
    /**
     * Get a single performance with its goals.
     *
     * @param int $performanceId The ID of the performance.
     * @return object|null
     */
    public function getPerformanceWithGoals(int $performanceId)
    {
        return $this->select('performances.*, performance_goals.title as goal_title, performance_goals.description as goal_description, performance_goals.weight as goal_weight')
                    ->join('performance_goals', 'performance_goals.performance_id = performances.id', 'left')
                    ->where('performances.id', $performanceId)
                    ->first();
    }
    
    
}







