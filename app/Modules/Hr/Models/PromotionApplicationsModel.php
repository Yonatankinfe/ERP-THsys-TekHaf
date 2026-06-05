<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class PromotionApplicationsModel extends Model
{
    protected $table = 'promotion_applications';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'job_id',
        'employee_id',
        'applied_at',
        'performance',
        'performance_notes',
        'years_in_position',
        'cover_letter',
        'status',
    ];

    protected $returnType    = \App\Modules\Hr\Entities\PromotionApplication::class;
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'applied_at';
    protected $updatedField  = ''; 
    protected $deletedField  = ''; 

    /**
     * get promotion by job Id
     * @return object
     */
    public function getPromotionApplicationsByJobId($jobId)
    {
        return $this->where('job_id', $jobId);
    }

    /**
     * get promotion by job and employee Id
     * @return object
     */
    public function getPromotionApplicationByJobAndEmployee($jobId, $employeeId)
    {
        return $this->where('job_id', $jobId)
                    ->where('employee_id', $employeeId);
    }

    public function findExistingApplication($jobId, $employeeId, $postedDate = null)
    {
        $query = $this->where('job_id', $jobId)
                      ->where('employee_id', $employeeId);

        if (! empty($postedDate)) {
            $query->where('applied_at >=', $postedDate);
        }

        return $query->first();
    }

    /**
     * get 
     * 
     */
    public function getPromotionByJobDate($postedDate){
                    return $this->where('applied_at >=', $postedDate);
                }



    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
