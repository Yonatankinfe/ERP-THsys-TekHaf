<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Recruitment;
use CodeIgniter\Model;

class RecruitmentsModel extends Model
{
    protected $table          = 'recruitment';
    protected $primaryKey     = 'id';
    protected $returnType     = Recruitment::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $recruitmentCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'applicant_id',
        'employee_id',
        'job_id',
        'application_type',
        'expected_salary',
        'status',
        'type',
        'result',
        'interviewer',
        'remarks',
        'date',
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

        $this->recruitmentCategories = [
            'News'    => lang('Recruitments.labelNewsSingle'),
            'Article' => lang('Recruitments.labelArticle'),
            'Recruitment'    => lang('Recruitments.labelRecruitment')];

        $this->categoriesKeys = implode(',', array_keys($this->recruitmentCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
       
        ];
    }

  


    /**
     * Event-triggered method to delete recruitment meta info if the recruitment is being purged
     * from the system
     */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (! $data['purge']) {
            return $data;
        }

        $recruitment = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (! $recruitment) {
            return $data;
        }

        if (! empty($recruitment->allMeta())) {
            $recruitment->deleteResourceMeta();
        }

        return $data;
    }

    /**
     * Get exam for employee
     * @param int $employeeId
     * @param int $jobId
     * @return object|null
     */
    public function getExamForEmployee($employeeId, $jobId)
    {
        return $this->where('employee_id', $employeeId)
                    ->where('job_id', $jobId)
                    ->where('type', 'exam')
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * Get exam for applicant
     * @param int $applicant
     * @param int $application
     * 
     */
    public function getApplicantExam($applicant, $applicationJobId)
    {
        return $this->select('result, interviewer, expected_salary, remarks, created_at')
                    ->where('applicant_id', $applicant)
                    ->where('job_id', $applicationJobId)
                    ->where('type', 'exam')
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * get job interview by job id
     * @param int $jobId
     * 
     */
   public function  getJobInterviewByJobId($jobId)
    {
        return $this->where('job_id', $jobId)
                    ->where('type', 'interview')
                    ->where('deleted_at', null);
    }


    /**
     * Get applicant recruitment by job and applicant
     * @param int $applicantId
     *  @param int $jobId
     */
    public function getApplicantRecruitmentByJobAndApplicant($applicantId, $jobId)
    {
        return $this->where('applicant_id', $applicantId)
                    ->where('job_id', $jobId)
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * Get applicant application by job id
     * @param int $applicantId
     * @param int $jobId
     * @return object|null
     */   
    public function getApplicantApplicationByJobId($applicantId, $jobId)
    {
        return $this->where('applicant_id', $applicantId)
                    ->where('job_id', $jobId)
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * get interview by job id
     * @param int $jobId
     */
    public function getInterviewByJobId($jobId){

        return $this->where('job_id', $jobId)
                    ->where('type', 'interview')
                    ->where('deleted_at', null);
    }

    public function getExamByJobId($jobId)
    {
        return $this->where('job_id', $jobId)
                    ->where('type', 'exam')
                    ->where('deleted_at', null);
    }


    /**
     * 
     * Get interview for applicant
     * @param int $applicant
     * @param
     */
    public function getApplicantInterview($applicant, $applicationJobId)
    {
        return $this->select('result, interviewer, expected_salary, remarks, created_at')
                    ->where('applicant_id', $applicant)
                    ->where('job_id', $applicationJobId)
                    ->where('type', 'interview')
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * get technical exam for applicant
     * @param int $applicant
     * @param int $job
     * 
     */
    public function getApplicantTechnicalExam($applicant, $job)
    {
        $applicantId = is_array($applicant) ? ($applicant['id'] ?? null) : $applicant;
        $jobId       = is_object($job) ? ($job->id ?? null) : $job;

        if ($applicantId === null || $jobId === null) {
            return null;
        }

        return $this->where('applicant_id', $applicantId)
                    ->where('job_id', $jobId)
                    ->where('type', 'technical_exam')
                    ->where('deleted_at', null)
                    ->first();
    }

    public function getEmployeeExam($jobId)
    {
        return $this->where('job_id', $jobId)
                    ->where('type', 'exam')
                    ->where('deleted_at', null)
                    ->first();
    }

    public function getEmployeeTechnicalExam($jobId)
    {
        return $this->where('job_id', $jobId)
                    ->where('type', 'technical_exam')
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * get technical exam by job id
     * @param int $jobId
     */
    public function getTechnicalExamByJobId($jobId){

        return $this->where('job_id', $jobId)
                    ->where('type', 'technical_exam')
                    ->where('deleted_at', null);
    }

    /**
     * get employee by id
     * @param int $employeeId
     *  @return array
     */
    public function getEmployeeById($employeeId)
    {
        return $this->where('employee_id', $employeeId);

    }

    /**
     * get applicant by id
     * @param int $applicantId
     * @return array
     */
    public function getApplicantById($applicantId)
    {
        return $this->where('applicant_id', $applicantId);
    }

    /**
     * Get interview for employee
     * @param int $employeeId
     * @param int $jobId
     * @return object|null
     */
    public function getInterviewForEmployee($employeeId, $jobId)
    {
        return $this->where('employee_id', $employeeId)
                    ->where('job_id', $jobId)
                    ->where('type', 'interview')
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * Get technical exam for employee
     * @param int $employeeId
     * @param int $jobId
     * @return object|null
     */
    public function getTechnicalExamForEmployee($employeeId, $jobId)
    {
        return $this->where('employee_id', $employeeId)
                    ->where('job_id', $jobId)
                    ->where('type', 'technical_exam')
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * Get exam for applicant
     * @param int $applicantId
     * @param int $jobId
     * @return object|null
     */
    public function getExamForApplicant($applicantId, $jobId)
    {
        return $this->where('applicant_id', $applicantId)
                    ->where('job_id', $jobId)
                    ->where('type', 'exam')
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * Get interview for applicant
     * @param int $applicantId
     * @param int $jobId
     * @return object|null
     */
    public function getInterviewForApplicant($applicantId, $jobId)
    {
        return $this->where('applicant_id', $applicantId)
                    ->where('job_id', $jobId)
                    ->where('type', 'interview')
                    ->where('deleted_at', null)
                    ->first();
    }
    
}






