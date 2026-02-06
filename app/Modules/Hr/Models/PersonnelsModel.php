<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Personnel;
use CodeIgniter\Model;

class PersonnelsModel extends Model
{
    protected $table          = 'personnel_requests';
    protected $primaryKey     = 'id';
    protected $returnType     = Personnel::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $personnelCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'department_id',
        'position_title',
        'request_number',
        'position_type',
        'number_of_positions',
        'requested_by',
        'action_by',
        'category',
        'request_description',
        'summary',
        'notes',
        'required_skills',
        'expected_start_date',
        'reason',
        'priority_level',
        'submission_deadline',//may be removed
        'request_status',
        'hr_comments',
        'ceo_comments',
        'budget_allocation_status',//not added it could be removed
        'budget_amount',
        'request_type',
        'submitted_at',
        'hr_reviewed_at',
        'ceo_reviewed_at',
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

        $this->personnelCategories = [
            'News'    => lang('Personnels.labelNewsSingle'),
            'Article' => lang('Personnels.labelArticle'),
            'Personnel'    => lang('Personnels.labelPersonnel')];

        $this->categoriesKeys = implode(',', array_keys($this->personnelCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            
            'position_title' => [
                'rules' => 'required',
            ],
            'number_of_positions' => [
                'rules' => 'required|integer|greater_than[0]',
            ],
            'request_type' => [
                'rules' => 'required',
            ],
            /*'expected_start_date' => [
                'rules' => 'required',
            ],*/
            'budget_amount' => [
                'rules' => 'required',
            ]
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
                      ->where('request_status !=', 'draft')
                      ->orGroupStart()
                          ->where('request_status', 'draft')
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
     * Get employee by person hash ID
     * @param string $personHashId
     * @return object|null
     */
    public function getEmployeeByPersonHashId($personHashId)
    {
        return $this->where('hash_id', $personHashId)->first();
    }

    /**
     * get personnel by request number
     * 
     * @param $requestNumber|int
     * @return int
     * 
     */
    public function getPersonnelsByRequestNumber($requestNumber)
    {
        return $this->where('request_number', $requestNumber)->first();
    }

    /**
     * get personnal by $hash_id
     * 
     * @param $hash_id | string
     * 
     */
    public function getPersonnalByhashId($hash_id)
    {
        return $this->where('hash_id',$hash_id)->first();
    }


    /**
     * get personnel request by request number
     * @param string $requestNumber The request number
     * @return Personnel|null The personnel request entity or null if not found
     */
    public function getRequestByRequestNumber(string $requestNumber)
    {
        return $this->where('request_number', $requestNumber)->first();
    }

    /**
     * Get request numbers by department ID, including those where the department ID is part of a comma-separated list.
     *
     * @param int $departmentId The ID of the department
     * @return array Array of request numbers
     */
    public function getRequestNumbersByDepartment(int $departmentId): array
    {
        // Instantiate the PersonnelsModel
        $personnelRequestsModel = new PersonnelsModel;

        // Build the query
        $query = $personnelRequestsModel->select('request_number')
                                       ->where("department = " . $this->db->escape($departmentId))
                                       ->orWhere("FIND_IN_SET(" . $this->db->escape($departmentId) . ", department)");

        // Debug: Log the query
        log_message('debug', 'getRequestNumbersByDepartment Query: ' . ($personnelRequestsModel->getLastQuery() ? $personnelRequestsModel->getLastQuery()->getQuery() : 'No query executed'));

        // Execute the query
        $results = $query->findAll();

        // Extract request numbers
        $requestNumbers = array_column($results, 'request_number');

        // Debug: Log the results count
        log_message('debug', 'getRequestNumbersByDepartment Results Count: ' . count($requestNumbers));

        return $requestNumbers;
    }

        /**
     * Filter personnel requests by user ID, returning only approved requests.
     *
     * @param int $

     * @return array Array of approved personnel requests
     */
    public function filterByUserjob(int $userId): array
    {
        $query = $this->builder()
                      ->where('request_status', 'approved')
                      ->where('requested_by', $userId);

        // Log the query for debugging
        log_message('debug', 'filterByUser Query: ' . $this->db->getLastQuery());

        $results = $query->get()->getResult($this->returnType);

        // Log the number of results
        log_message('debug', 'filterByUser Results Count: ' . count($results));

        return $results;
    }
    


    /**
     * Event-triggered method to delete personnel meta info if the personnel is being purged
     * from the system
     */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (! $data['purge']) {
            return $data;
        }

        $personnel = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (! $personnel) {
            return $data;
        }

        if (! empty($personnel->allMeta())) {
            $personnel->deleteResourceMeta();
        }

        return $data;
    }
    
}






