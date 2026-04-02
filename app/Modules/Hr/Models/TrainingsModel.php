<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Training;
use CodeIgniter\Model;

class TrainingsModel extends Model
{
    protected $table = 'training';
    protected $primaryKey = 'id';
    protected $returnType = Training::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $branchCategories = [];
    public $categoriesKeys = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'employee_id',
        'name',
        'start_date',
        'end_date',
        'learning_strategy',
        'plan',
        'type',
        'entity_id',
        'attendee',
        'mode',
        'training_hall',
        'trainer_name',
        'training_provider',
        'estimated_cost',
        'request_date',
        'justification',
        'status',
        'training_type',
        'attachment'
    ];

    public $validationRules = [];
    protected $allowCallbacks = true;
    protected $beforeDelete = ['deleteMeta'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deleted_at = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->branchCategories = [
            'News' => lang('Trainings.labelNewsSingle'),
            'Article' => lang('Trainings.labelArticle'),
            'Training' => lang('Trainings.labelTraining')
        ];

        $this->categoriesKeys = implode(',', array_keys($this->branchCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ]
        ];
    }

    /**
     * Get all branch with approval_status = 'approved'
     *
     * @return array|Training[]
     */
    public function getApprovedTrainings()
    {
        return $this->where('approval_status', 'approved')
            ->findAll();
    }

    /**
     * get training by hash id
     * @param string $hashId
     * @return object|null
     */
    public function getTrainingByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)
            ->first();
    }

    /**
     * Summary of getTrainingsByStatus
     * @param mixed $status
     */
    public function getTrainingsByStatus($status)
    {
        return $this->where('status', $status)
            ->findAll();
    }

    /**
     * get count of trainings by status
     * @param mixed $status
     * @return int
     */
    public function getTrainingsCountByStatus($status){

        return $this->where('status', $status)
            ->countAllResults();
    }

    /**
     * get count of trainings by status by weekly
     * 
     * @param mixed $status
     * @return int
     */
    public function getTrainingsCountByStatusByWeekly($status = 'scheduled')
    {
        $startOfWeek = date('Y-m-d 00:00:00', strtotime('monday this week'));
        $endOfWeek = date('Y-m-d 23:59:59', strtotime('sunday this week'));

        return $this->where('status', $status)
            ->where('start_date >=', $startOfWeek)
            ->where('start_date <=', $endOfWeek)
            ->countAllResults();
    }

    /**
     * Get the name (branch_name) of a branch by its ID
     *
     * @param int $id
     * @return string|null
     */
    public function getTrainingsNames($id)
    {
        $branch = $this->find($id);

        if ($branch === null) {
            return null;
        }

        return is_array($branch) ? ($branch['branch_name'] ?? null) : ($branch->branch_name ?? null);
    }

    /**
     * get count of trainings by status and user
     * @param mixed $status
     * @param mixed $userId
     * @return int
     */
    public function getTrainingsCountByStatusAndUser($status, $userId){
        return $this->where('status', $status)
            ->where('type', 'user')
            ->where('entity_id', $userId)
            ->countAllResults();
        }
    /**
     * get trainings by user id
     * @param int $userId
     * @return array|Training[]
     */
    public function getTraningByUserId($userId){
        return $this->select('training.*')
            ->join('employees', 'employees.id = training.employee_id', 'left')
            ->whereIn('training.status', ['draft', 'pending','scheduled','completed'])
            ->where('training.type', 'user')
            ->where('training.entity_id', $userId)
            ->orderBy('training.request_date', 'DESC')
            ->findAll();
    }

    /**
     * get training departments
     * @param string $select
     */
    public function getTraningDepartments($select){
        return $this->select($select)            
            ->join('branches', 'branches.id = training.entity_id AND training.type = "branch"', 'left')
            ->join('departments', 'departments.id = training.entity_id AND training.type = "department"', 'left')
            ->join('employees requester_emp', 'requester_emp.id = training.employee_id', 'left')
            ->join('users requester', 'requester.id = requester_emp.user_id', 'left')
            ->join('users employee', 'employee.id = requester_emp.user_id', 'left')
            ->where('training.type', 'department')
            ->whereNotIn('training.status', ['draft'])
            ->orderBy('training.created_at', 'DESC')
            ->findAll();
    }

    /**
     * get training individuals
     * @param string $select
     * @return array|Training[]
     */
    public function getTraningIndividuals($select){
        return $this->select($select)            
            ->select('requester_emp.job_title AS requester_job_title, requester_emp.grade AS requester_job_grade')
            ->join('branches', 'branches.id = training.entity_id AND training.type = "branch"', 'left')
            ->join('departments', 'departments.id = training.entity_id AND training.type = "department"', 'left')
            ->join('employees requester_emp', 'requester_emp.id = training.employee_id', 'left')
            ->join('users requester', 'requester.id = requester_emp.user_id', 'left')
            ->join('employees target_emp', 'target_emp.id = training.entity_id AND training.type = "user"', 'left')
            ->join('users employee', 'employee.id = target_emp.user_id', 'left')
            ->whereIn('training.status',['pending','scheduled','completed','rejected'])
            ->where('training.type', 'user')
            ->orderBy('training.created_at', 'DESC')
            ->findAll();
    }

    /**
     * get training requests for department
     * @param int $departmentId
     * @return array|Training[]
     */
    public function getTrainingRequestsForDepartment($departmentId){

        return $this->select('training.*, employees.employee_code, users.first_name, users.last_name')
            ->join('employees', 'employees.id = training.employee_id')
            ->join('users', 'users.id = employees.user_id')
            ->where('(training.type = "department" OR training.type IS NULL)')
            ->where('training.entity_id', $departmentId)
            ->whereIn('training.status', ['draft', 'pending','scheduled','ceo_pending','completed','rejected'])
            ->orderBy('training.request_date', 'DESC')
            ->findAll();

    }

    /**
     * get department trainings
     * @param int $departmentId
     * @return array|Training[]
     */
    public function getDepartmentTrainings($departmentId){
        return $this->where('type', 'department')           
            ->where('entity_id', $departmentId)    
            ->findAll();
    }

    /**
     * get selected employees for trainings
     * @param string $startDate
     * @param string $endDate
     * @param int $limit
     */
    public function getSelectedEmployees($startDate, $endDate, $limit = 1500)
    {
        return $this->select('CONCAT(users.first_name, " ", users.last_name) as name, COUNT(*) as total', false)
            ->join('employees', 'employees.id = training.employee_id')
            ->join('users', 'users.id = employees.user_id')
            ->where('training.created_at >=', $startDate)
            ->where('training.created_at <=', $endDate)
            ->groupBy('users.id')
            ->orderBy('total', 'DESC')
            ->findAll($limit);
            
    }

    /**
     * get transfer by employee id
     * @param int $employeeId
     * @return array|Training[]
     */
    public function getTransferByEmployeeId($employeeId){
        return $this->where('employee_id', $employeeId)
            ->findAll();
    }

    /**
     * get selected departments for trainings
     * @param string $startDate
     * @param string $endDate
     */
    public function getSelectedDepartments($startDate, $endDate){
        return $this->select('departments.title as dept, COUNT(*) as total')
            ->join('employees', 'employees.id = training.employee_id')
            ->join('departments', 'departments.id = employees.department_id', 'left')
            ->where('training.created_at >=', $startDate)
            ->where('training.created_at <=', $endDate)
            ->groupBy('departments.id')
            ->orderBy('total', 'DESC')
            ->findAll();
    }

    /**
     * get selected employees and departments for trainings
     * @return array|Training[]
     */
    public function getSelectedEmployeesAndDepartments(){
        return $this->select('
            training.*,
            employees.employee_code,
            users.first_name,
            users.last_name,
            departments.title AS department_name
        ')
        ->join('employees', 'employees.id = training.employee_id')
        ->join('users', 'users.id = employees.user_id')
        ->join('departments', 'departments.id = employees.department_id', 'left')
        ->whereNotIn('training.status', ['draft'])
        ->orderBy('training.created_at', 'DESC')
        ->findAll();
    }

    /**
     * get training employee status
     * @return array|Training[]
     */
    public function getTrainingEmployeeStatus(){
        return $this->select('
            training.*,
            employees.employee_code,
            users.first_name,
            users.last_name
        ')
        ->join('employees', 'employees.id = training.employee_id')
        ->join('users', 'users.id = employees.user_id')
        ->whereIn('training.status', ['scheduled', 'completed','pending'])
        ->orderBy('training.created_at', 'DESC')
        ->findAll();
    }

    /**
     * get trainings completed this month
     * @return int
     */
    public function getTraningThisMonth(){
        return $this->where('status', 'completed')
            ->where('created_at >=', date('Y-m-01 00:00:00'))
            ->where('created_at <=', date('Y-m-t 23:59:59'))
            ->countAllResults();
    }

    /**
     * get training requests this month
     * @return int
     */
    public function getRequestsThisMonth(){
        return $this->where('created_at >=', date('Y-m-01 00:00:00'))
                    ->where('created_at <=', date('Y-m-t 23:59:59'))
                    ->countAllResults();
    }

    /**
     * get training by status
     * @param string $status
     * 
     */
    public function getTraningByStatus($status='ceo_pending')
    {
        return $this->where('status', $status)
            ->findAll();
        
    }

    /**
     * get training by id
     * @param int $traniningID
     * @return object|null
     */
    public function getTraningById($traniningID){
        return $this->where('id', $traniningID)->first();
    }

    /**
     * get trainings scheduled this month
     * @return int
     */
    public function getTraningScheduledThisMonth(){
        return $this->where('status', 'scheduled')
                    ->where('start_date >=', date('Y-m-01'))
                    ->where('start_date <=', date('Y-m-t'))
                    ->countAllResults();
    }

    /**
     * get external pending trainings
     * @return int
     */
    public function getTraningExternalPending(){
        return $this->where('training_type', 'external')
                    ->where('status', 'pending')
                    ->countAllResults();
    }

    /**
     * get selected status for trainings
     * @param string $startDate
     * @param string $endDate
     */
    public function getSelectedStatus($startDate, $endDate){
        return $this->select('status, COUNT(*) as count')
            ->where('created_at >=', $startDate)
            ->where('created_at <=', $endDate)
            ->groupBy('status')
            ->findAll();
    }

    /**
     * get training by hash id
     * @param string $hashId
     */
    public function getTraningByHashId($hashId){

        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Event-triggered method to delete branch meta info if the branch is being purged
     * from the system
     */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (!$data['purge']) {
            return $data;
        }

        $branch = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (!$branch) {
            return $data;
        }

        if (!empty($branch->allMeta())) {
            $branch->deleteResourceMeta();
        }

        return $data;
    }

}






