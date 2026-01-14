<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Performance;
use CodeIgniter\Model;

class PerformancesAssignmentModel extends Model
{
    protected $table          = 'performance_assignment';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object'; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $performanceCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'performance_id',
        'employee_id',
        'supervisor_id',
        'assigned_by',
        'status',
        'total_score',
        'performance_rating',
        'evaluated_by',
        'evaluated_at',
        'reviewed_by',
        'reviewed_at',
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
     * count Department head assined 
    */
     public function countByStatus($status,$employeeId)
    {
        return $this->where('employee_id', $employeeId)
                    ->where('status', $status)
                    ->countAllResults();
    }

    /**
     * Get performance assignment details with related employee, supervisor, and department info
     * 
     * @param int $performanceId The performance ID to filter assignments
     * @param array $additionalConditions Additional WHERE conditions
     * @param string $orderBy Order by column
     * @param string $orderDirection ASC or DESC
     * @return array
     */
    public function getPerformanceAssignmentDetails($performanceId, $additionalConditions = [], $orderBy = 'employee_users.first_name', $orderDirection = 'ASC')
    {
        $builder = $this->builder();
        
        $builder->select('
            performance_assignment.*,
            employee_users.first_name AS employee_first_name,
            employee_users.last_name AS employee_last_name,
            employees.employee_code,
            departments.title AS department_name,
            departments.hash_id AS department_hash_id,
            supervisor_users.first_name AS supervisor_first_name,
            supervisor_users.last_name AS supervisor_last_name
        ');
        
        // Join with employees table
        $builder->join('employees', 'employees.id = performance_assignment.employee_id', 'left');
        
        // Join with users table for employee details (aliased as employee_users)
        $builder->join('users AS employee_users', 'employee_users.id = employees.user_id', 'left');
        
        // Join with departments table
        $builder->join('departments', 'departments.id = employees.department_id', 'left');
        
        // Join with users table for supervisor details (aliased as supervisor_users)
        $builder->join('users AS supervisor_users', 'supervisor_users.id = performance_assignment.supervisor_id', 'left');
        
        // Apply main condition
        $builder->where('performance_assignment.performance_id', $performanceId);
        
        // Apply additional conditions if provided
        if (!empty($additionalConditions)) {
            foreach ($additionalConditions as $condition) {
                if (is_array($condition) && count($condition) === 3) {
                    // Handle array conditions like ['column', 'value', 'escape']
                    $builder->where($condition[0], $condition[1], $condition[2] ?? true);
                } elseif (is_string($condition) && strpos($condition, '=') !== false) {
                    // Handle string conditions like "column = value"
                    $builder->where($condition);
                }
            }
        }
        
        // Apply ordering
        $builder->orderBy($orderBy, $orderDirection);
        
        return $builder->get()->getResult();
    }

    /**
     * get performance assignment by hash id
     */
    public function getPerformancesAssignmentByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)
                    ->first();
    }

    /**
     * get performance assignment by performance id
     */
    public function getPerformancesAssignmentByPerformanceId($performanceId)
    {
        return $this->where('performance_id', $performanceId);
    }

    /**
     * upate performance assignment by hash id
     */
    public function updatePerformanceAssignmentByHashId($hashId, $data)
    {
        return $this->where('hash_id', $hashId)->set($data)->update();
    }

    /**
     * Event-triggered method to delete performance assignment meta info if the assignment is being purged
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







