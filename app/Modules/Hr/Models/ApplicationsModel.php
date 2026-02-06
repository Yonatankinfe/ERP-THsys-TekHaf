<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class ApplicationsModel extends Model
{
    protected $table          = 'applications';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object'; // Changed to object if needed Signup::class
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id',
        'hash_id',
        'applicant_id',
        'job_id',
        'application_letter',
        'status',
        'score',
        'applied_at',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        
        

    ];

   
    /**
     * get application by job id
     * @return object
     */
    public function getJobApplications($jobId){
         return $this->where('job_id', $jobId)->findAll();
    }

    /**
     * Get application for job
     * @param int $applicantId
     * @param int $jobId
     * @return object|null
     */
    public function getApplicationForJob($applicantId, $jobId)
    {
        return $this->where('applicant_id', $applicantId)
                    ->where('job_id', $jobId)
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     *
     * Get application by hash id
     * @param string $hashId
     * 
     */
    public function getApplicantByHashID($hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Get applications and job details for a specific applicant.
     * @param int $applicantId
     */
    public function getApplicationsAndJob($applicantId)
    {
        return $this->select('applications.*, jobs.hash_id as job_hash_id')
                ->join('jobs', 'jobs.id = applications.job_id', 'left')
                ->where('applications.applicant_id', $applicantId)
                ->where('applications.deleted_at', null)
                ->findAll();
    }

      
    /**
     * Get application by hash id
     * @param string $hashId
     * @return array
     */    
    public function getApplicantApplicationByJobId($applicantId, $jobId)
    {
        return $this->where('applicant_id', $applicantId)
                    ->where('job_id', $jobId)
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * Get applicant applications with job hash IDs.
     * @param int $applicantId
     */
    public function getApplicantApplicationsWithJobHash($applicantId)
    {
        return $this->select('applications.*, jobs.hash_id as job_hash_id')
                ->join('jobs', 'jobs.id = applications.job_id', 'left')
                ->where('applications.applicant_id', $applicantId)
                ->where('applications.deleted_at', null)
                ->findAll();
    }

    protected $validationMessages = [];

    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];

    public function __construct()
    {
        parent::__construct();
    }

  
}