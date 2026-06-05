<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;
use App\Modules\Hr\Entities\Job;

class JobsModel extends Model
{
    protected $table          = 'jobs';
    protected $primaryKey     = 'id';
    protected $returnType     = Job::class;
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $personnel_requestCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'request_number',
        'title',
        'job_code',
        'job_summary',
        'department',
        'number_of_positions',
        'minimum_qualifications',
        'preferred_qualifications',
        'responsibilities',
        'salary_min',
        'salary_max',
        'salary_benefits_visible',
        'benefits',
        'position_type',
        'job_type',
        'internal_performance_requirement',
        'internal_years_at_position',
        'required_skills',
        'posted_date',
        'closing_date',
        'registration_place',
        'status',
        'requested_by',
        'category',
        'experience_level',
        'education_level',
        'field_of_study',
        'cgpa',
        'required_work_experience',
        'hr_comment',
        'action_by',
        'hr_reviewed_at',
        'private_remark',
        'public_remark',
        'internal_performance_requirement',
        'internal_years_at_position',
        'use_external_interview',
        'use_external_written_exam',
        'use_external_technical_exam',
        'use_internal_written_exam',
        'use_internal_interview',
        'use_internal_technical_exam',
        'use_internal_performance',
        'use_internal_tenure',
        'is_active',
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

        $this->personnel_requestCategories = [
            'News'    => lang('Jobs.labelNewsSingle'),
            'Article' => lang('Jobs.labelArticle'),
            'Job'    => lang('Jobs.labelJob')];

        $this->categoriesKeys = implode(',', array_keys($this->personnel_requestCategories));
        

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'title' => [
                'rules' => 'required|string|max_length[255]',
                'errors' => [
                    'required' => 'The job title is required.',
                    'max_length' => 'The job title cannot exceed 255 characters.'
                ]
            ],
            'job_summary' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The Job summary is required.'
                ]
            ],
            'request_number' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'The Request number is required.'
                ]
            ],
            'experience_level' => [
                'rules' => 'permit_empty|in_list[entry,mid,senior,executive]',
                'errors' => [
                    'in_list' => 'The experience level must be one of: entry, mid, senior, executive.'
                ]
            ],
            'minimum_qualifications' => [
                'rules' => 'permit_empty|string'
            ],
            'posted_date' => [
                'rules' => 'required|string',
                'errors' => [
                    'required' => 'The Posted date is required.'
                ]
            ],
            'closing_date' => [
                'rules' => 'permit_empty|string',
                'errors' => [
                    'required' => 'The Closing date is required.'
                ]
            ],
            'job_type' => [
                'rules' => 'permit_empty|in_list[internal,external]',
            ],
            'internal_performance_requirement' => [
                'rules' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'internal_years_at_position' => [
                'rules' => 'permit_empty|integer|greater_than_equal_to[0]',
            ],
        ];
    }

    /**
     * Filter personnel requests by user ID, returning non-draft requests or draft requests created by the user.
     *
     * @param int $userId The ID of the authenticated user
     * @return array Array of filtered personnel requests
     */
    public function filterByUser(int $userId): array
    {
        $query = $this->builder()
                      ->where('status !=', 'draft')
                      ->orGroupStart()
                          ->where('status', 'draft')
                          ->where('requested_by', $userId)
                      ->groupEnd();

        // Log the query for debugging
        log_message('debug', 'filterByUser Query: ' . $this->db->getLastQuery());

        
        $results = $query->get()->getResult($this->returnType);

        // Log the number of results
        log_message('debug', 'filterByUser Results Count: ' . count($results));

        return $results;
    }

    /**
     * get by hash id
     * @param string $hashId
     *  @return Job|null The job entity or null if not found
     */
    public function getByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    public function getInternalOpenJobsBuilder($category = null, $department = null, $search = null)
    {
        $freshModel = new self();

        $query = $freshModel->where('job_type', 'internal')
            ->where('status', 'open')
            ->where('deleted_at', null);

        if ($category) {
            $query = $query->where('category', $category);
        }

        if ($department) {
            $query = $query->where('department', $department);
        }

        if ($search) {
            $query = $query->groupStart()
                ->like('title', $search)
                ->orLike('job_summary', $search)
                ->groupEnd();
        }

        return $query;
    }

    public function getInternalOpenJobCategories()
    {
        $freshModel = new self();

        return $freshModel->select('category AS title')
            ->distinct()
            ->where('job_type', 'internal')
            ->where('status', 'open')
            ->where('deleted_at', null)
            ->findAll();
    }


    /**
     * get open internal jobs
     * @return array<Job> Array of open internal jobs
     */
    public function getJobInternalOpen()
    {
        return $this->where('status', 'open')
                    ->where('job_type', 'internal')
                    ->where('deleted_at', null)
                    ->findAll();
    }

    /**
     * get job by applicant and job id
     * @return object|null
     */
    public function getByApplicantAndJob($applicantId, $jobId)
    {
        return $this->where('applicant_id', $applicantId)
                    ->where('job_id', $jobId)
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * get open jobs
     * @return array
     */
    public function getOpenStatus()
    {
        return $this->where('status', 'open')
                    ->where('job_type', 'internal')
                    ->where('deleted_at', null)
                    ->findAll();
    }

    /**
     * Get jobs with applied filters
     *
     * @param array       $filters   Associative array of filters
     * @param string|null $context   'internal' or null/other
     * @param int|null    $userId    Authenticated user ID (for draft visibility)
     * @return array
     */
    public function getFilteredJobs(array $filters, ?string $context = null, ?int $userId = null): array
    {
        $query = $this;

        // Base context filters
        if ($context === 'internal') {
            $query = $query->where('status', 'open')
                           ->where('job_type', 'internal')
                           ->where('deleted_at', null);
        } else {
            if ($userId) {
                $query = $query->groupStart()
                               ->where('status !=', 'draft')
                               ->orGroupStart()
                                   ->where('status', 'draft')
                                   ->where('requested_by', $userId)
                               ->groupEnd()
                               ->groupEnd();
            } else {
                $query = $query->where('status !=', 'draft');
            }
        }

        // Individual filters
        if (!empty($filters['searchQuery'])) {
            $query = $query->like('title', $filters['searchQuery'], 'both', true);
        }

        if (!empty($filters['statuses'])) {
            $query = $query->whereIn('status', $filters['statuses']);
        }

        if (!empty($filters['location'])) {
            $query = $query->like('registration_place', $filters['location'], 'both', true);
        }

        if (!empty($filters['education'])) {
            $query = $query->like('education_level', $filters['education'], 'both', true);
        }

        if (!empty($filters['experienceLevels'])) {
            $query = $query->whereIn('experience_level', $filters['experienceLevels']);
        }

        if (!empty($filters['positionTypes'])) {
            $query = $query->whereIn('position_type', $filters['positionTypes']);
        }

        if (!empty($filters['jobTypes'])) {
            $query = $query->whereIn('job_type', $filters['jobTypes']);
        }

        if ($filters['workExperience'] !== null && $filters['workExperience'] !== '') {
            $query = $query->where('required_work_experience >=', (int) $filters['workExperience']);
        }

        // Multi-value LIKE filters (changed to OR logic – this is likely the intended behavior)
        if (!empty($filters['categories'])) {
            $validCategories = array_filter(array_map('trim', $filters['categories']));
            if (!empty($validCategories)) {
                $query = $query->groupStart();
                $first = true;
                foreach ($validCategories as $category) {
                    if ($first) {
                        $query = $query->like('category', $category, 'both', true);
                        $first = false;
                    } else {
                        $query = $query->orLike('category', $category, 'both', true);
                    }
                }
                $query = $query->groupEnd();
            }
        }

        if (!empty($filters['departments'])) {
            $validDepartments = array_filter(array_map('trim', $filters['departments']));
            if (!empty($validDepartments)) {
                $query = $query->groupStart();
                $first = true;
                foreach ($validDepartments as $department) {
                    if ($first) {
                        $query = $query->like('department', $department, 'both', true);
                        $first = false;
                    } else {
                        $query = $query->orLike('department', $department, 'both', true);
                    }
                }
                $query = $query->groupEnd();
            }
        }

        return $query->findAll();
    }

    /**
     * Retrieves the job title by job ID.
     *
     * @param int $id The job ID
     * @return string|null The job title or null if not found
     */
    public function getJobTitleById(int $id): ?string
    {
        $job = $this->find($id);
        return $job ? $job->title : null;
    }

    /**
     * get job by hash id
     * @return Job|null The job entity or null if not found
     */
    public function getJobByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }


    /**
     * Counts the number of jobs with 'open' status.
     *
     * @return int The number of open jobs
     */
    public function countOpenJobs()
    {

         return $this->where('status', 'open')
                        ->where('deleted_at IS NULL')
                        ->countAllResults();
    }

      /**
     * Counts the number of jobs with 'open' status.
     *
     * @return int The number of open jobs
     */
    public function filterOpenJobs(): array
    {
        $query = $this->builder()
                        ->where('status', 'open')
                        ->where('deleted_at IS NULL');

        $results = $query->get()->getResult($this->returnType);

           return $results;            
    }


    
      
    public function filterOpenAndClosedJobs(): array
    {
        $query = $this->builder()
                      ->groupStart()
                          ->where('status', 'open')
                          ->orWhere('status', 'closed')
                      ->groupEnd()
                      ->where('deleted_at IS NULL');

        $results = $query->get()->getResult($this->returnType);

        return $results;
    }

    /**
     * Event-triggered method to delete personnel_request meta info if the personnel_request is being purged
     * from the system
     */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (! $data['purge']) {
            return $data;
        }

        $personnel_request = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (! $personnel_request) {
            return $data;
        }

        if (! empty($personnel_request->allMeta())) {
            $personnel_request->deleteResourceMeta();
        }

        return $data;
    }
    public function countOpenExternalJobs(): int
{
    return $this->where('status', 'open')
                ->where('job_type', 'external')
                ->where('deleted_at IS NULL')
                ->countAllResults();
}

/**
 * Returns only open jobs that are external.
 */
public function filterOpenExternalJobs(): array
{
    $query = $this->builder()
                  ->where('status', 'open')
                  ->where('job_type', 'external')
                  ->where('deleted_at IS NULL');

    return $query->get()->getResult($this->returnType);
}
}






