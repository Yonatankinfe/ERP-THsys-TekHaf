<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Performance;
use CodeIgniter\Model;

class PerformancesGoalsModel extends Model
{
    protected $table          = 'performance_goals';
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
        'parent_goal_id',
        'title',
        'description',
        'weight',
        'assigned_to',
        'assigned_by',
        'status',
        'score',
        'reason',
        'is_checked',
        'checked_at',
        'checked_by',
        'requires_approval',
        'approval_status',
        'approved_by',
        'approved_at',
        'rejected_by',
        'rejected_at',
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
     * Get performance goals by performance ID
     */
    public function getPerformanceGoalsByPerformanceAndEmployee($performanceId, $employeeId){
        return $this->where('performance_id', $performanceId)
                    ->where('assigned_to', $employeeId)
                    ->findAll();
    }
    /**
     * update performance goal by hash id
     * data array
     * @param string $hashId Performance goal hash ID
     */
    public function updatePerformanceGoalByHashId($hash_id,$data){
        return $this->where('hash_id', $hash_id)
                    ->set($data)
                    ->update();
    }

    /**
     * get performance goal by hash id
     */
    public function getPerformanceGoalByHashId($hashId){
        return $this->where('hash_id', $hashId)
                    ->first();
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
    
}







