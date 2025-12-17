<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Job;
use CodeIgniter\Model;

class JobsModel extends Model
{
    protected $table          = 'jobs';
    protected $primaryKey     = 'id';
    protected $returnType     = Job::class; // default array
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
    
}






