<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Employee;
use CodeIgniter\Model;

class EmployeesModel extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'id';
    protected $returnType = Employee::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $employeeCategories = [];
    public $categoriesKeys = [];
    

    protected $allowedFields = [
        'hash_id',
        'user_id',
        'employee_code',
        'employee_number',
        'grand_father_name',
        'branch_id',
        'department_id',
        'gender',
        'date_of_birth',
        'place_of_assignment',
        'marital_status',
        'nationality',
        'national_id_number',
        'physical_status',
        'postal_address',
        'telephone_number',
        'company_id_number',
        'pension_id_number',
        'file_number',
        'tin_number',
        'cell_phone',
        'notes',
        'about',
        'photo',
        'supervisor',
        'language',
        'secondary_email',
        'taxable_allowance',
        'supervisor_id',
        'orientation',
        'induction',
        'employment_status',
        'other_taxable_benefits',
        'non_taxable_allowance',
        'incident_ref_first_name',
        'incident_ref_middle_name',
        'incident_ref_last_name',
        'incident_ref_city',
        'incident_ref_woreda_kebele',
        'incident_ref_home_number',
        'incident_ref_pobox',
        'incident_ref_telephone_number',
        'spouse_first_name',
        'spouse_middle_name',
        'spouse_last_name',
        'spouse_city',
        'spouse_woreda_kebele',
        'spouse_home_number',
        'spouse_pobox',
        'spouse_telephone_number',
        'is_under_pension',
        'job_title',
        'hire_date',
        'probation_end_date',
        'terminated_date',
        'terminated_reason',
        'grade',
        'basic_salary',
        'labour_union_member',
        'provident_fund_plan_code',
        'pension_rule_code',
        'provident_fund_bank_account',
        'job_code',
        'contract_working_days',
        'place_of_birth_region',
        'place_of_birth_city',
        'residual_city',
        'residual_woreda_kebele',
        'residual_home_number',
        'residual_region',
        'place_of_birth_woreda_kebele',
        'deleted_at',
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

        $this->employeeCategories = [
            'News' => lang('Hr.labelNewsSingle'),
            'Article' => lang('Hr.labelArticle'),
            'Employee' => lang('Hr.labelEmployee'),
        ];

        $this->categoriesKeys = implode(
            ',',
            array_keys($this->employeeCategories),
        );

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],

            'employee_code ' => [
                'label' => lang('Hr.employeeCode'),
                'rules' =>
                    'required|is_unique[employees.employee_code,id,{id}]',
            ],

            'national_id_number' => [
                'label' => lang('Hr.nationalIdNumber'),
                'rules' =>
                    'permit_empty|is_unique[employees.national_id_number,id,{id}]',
            ],
            'nationality' => [
                'label' =>lang('Hr.nationality'),
                'rules' => 'permit_empty|max_length[50]',
            ],
            'physical_status' => [
                'label' => lang('Hr.physicalStatus'),
                'rules' => 'permit_empty|max_length[15]',
            ],
            'postal_address' => [
                'label' => lang('Hr.postalAddress'),
                'rules' => 'permit_empty|max_length[255]',
            ],
            'telephone_number' => [
                'label' => lang('Hr.telephoneNumber'),
                'rules' => 'permit_empty|min_length[9]',
            ],
            'company_id_number' => [
                'label' => lang('Hr.companyIdNumber'),
                'rules' => 'permit_empty|max_length[20]',
            ],
            'file_number' => [
                'label' => lang('Hr.fileNumber'),
                'rules' => 'permit_empty|max_length[20]',
            ],
            'tin_number' => [
                'label' => lang('Hr.tinNumber'),
                'rules' => 'permit_empty|max_length[10]',
            ],
        ];
    }

    // for getting the employee status counter
    public function getEmploymentStatusCounts()
    {
        return [
            'active_or_probation' => $this->whereIn('employment_status', [
                'active',
                'probation',
            ])->countAllResults(),
            'terminated' => $this->where(
                'employment_status',
                'terminated',
            )->countAllResults(true), // true resets builder
            'active' => $this->where(
                'employment_status',
                'active',
            )->countAllResults(true),
            'suspended' => $this->where(
                'employment_status',
                'suspended',
            )->countAllResults(true),
            'probation' => $this->where(
                'employment_status',
                'probation',
            )->countAllResults(true),
        ];
    }

    public function findAllWithLatestPosition(): array
    {
        return $this->select(
            'employees.*, ' .
            'ep.position_id as current_position_id, ' .
            'p.title as position_title, ' .
            'd.title as position_department_title'
        )
            ->join(
                '(SELECT employee_id, MAX(id) AS latest_employee_position_id FROM employee_positions GROUP BY employee_id) AS lep',
                'lep.employee_id = employees.id',
                'left',
                false
            )
            ->join('employee_positions ep', 'ep.id = lep.latest_employee_position_id', 'left', false)
            ->join('positions p', 'p.id = ep.position_id', 'left', false)
            ->join('departments d', 'd.id = p.department', 'left', false)
            ->findAll();
    }

    /**
     * for displaying the count of employees  
     * underpension 
     * 'active','pending','probation','terminated','suspended'
     */
    public function underPensionCount()
    {
        return $this->where("pension_rule_code IS NOT NULL AND TRIM(pension_rule_code) != ''")
                    ->whereIn('employment_status', ['active', 'probation'])
                    ->countAllResults();
    }
    
    /**
     * Backend search + filter for DataTables (server-filtered).
     * Searches EVERY field shown on the Employee Show page + training details.
     */
    public function getFilteredEmployeesForDatatable(
        string $tab = 'all',
        string $search = '',
        ?string $jobTitle = null,
        ?string $gender = null,
        ?string $status = null,
        ?string $pension = null,
        ?string $hireFrom = null,
        ?string $hireTo = null,
        ?string $birthFrom = null,
        ?string $birthTo = null,
        string $salaryOp = '=',
        float $salaryAmt = 0,
        ?string $isSupervisor = null,
        $department = null,
        $branch = null
    ): array
    {
        $builder = $this->builder();

        // === SELECT + ALL JOINS ===
        $builder->select('
            employees.*, 
            ep.position_id as current_position_id,
            p.title as position_title, 
            d.title as position_department_title,
            supervisor.first_name as supervisor_first_name,
            supervisor.last_name as supervisor_last_name,
            dept.title as department_name,
            u.first_name as user_first_name,
            u.last_name as user_last_name,
            b.branch_name as branch_name
        ');

        // Latest position subquery
        $builder->join(
            '(SELECT employee_id, MAX(id) AS latest_employee_position_id 
            FROM employee_positions 
            GROUP BY employee_id) AS lep',
            'lep.employee_id = employees.id',
            'left'
        );
        $builder->join('employee_positions ep', 'ep.id = lep.latest_employee_position_id', 'left');
        $builder->join('positions p', 'p.id = ep.position_id', 'left');
        $builder->join('departments d', 'd.id = p.department', 'left');
        $builder->join('branches b', 'b.id = employees.branch_id', 'left');

        // Employee's own department
        $builder->join('departments dept', 'dept.id = employees.department_id', 'left');

        // Supervisor
        $builder->join('users supervisor', 'supervisor.id = employees.supervisor_id', 'left');

        // Employee name from users table
        $builder->join('users u', 'u.id = employees.user_id', 'left');
        $builder->where('employees.deleted_at', null);

        // === DEFAULT SORT: ASCENDING BY EMPLOYEE NAME ===
        $builder->orderBy('u.first_name ASC, u.last_name ASC, employees.grand_father_name ASC');
        
        // Tab filter
        if ($tab === 'probation') {
            $builder->where('employees.employment_status', 'probation');
        }

        // Simple filters
        if (!empty($jobTitle)) {
            if ($jobTitle === 'unassigned') {
                $builder->where('ep.position_id IS NULL');
            } else {
                $builder->where('ep.position_id', (int)$jobTitle);
            }
        }        
        if (!empty($branch)) {
            if ($branch === 'unassigned') {
                $builder->where('employees.branch_id IS NULL OR employees.branch_id = 0');
            } else {
                $builder->where('employees.branch_id', (int)$branch);
            }
        }
        if ($gender)       $builder->where('employees.gender', $gender);
        if ($status)       $builder->where('employees.employment_status', $status);
        if ($pension) {
                if ($pension === 'Yes') {
                    $builder->where("employees.pension_rule_code IS NOT NULL AND TRIM(employees.pension_rule_code) != ''");
                } elseif ($pension === 'No') {
                    $builder->where("employees.pension_rule_code IS NULL OR TRIM(employees.pension_rule_code) = ''");
                }
            }        
        if ($isSupervisor) $builder->where('employees.supervisor', $isSupervisor);

        // Date ranges
        if ($hireFrom)  $builder->where('employees.hire_date >=', $hireFrom);
        if ($hireTo)    $builder->where('employees.hire_date <=', $hireTo);
        if ($birthFrom) $builder->where('employees.date_of_birth >=', $birthFrom);
        if ($birthTo)   $builder->where('employees.date_of_birth <=', $birthTo);


        // Department filter fix
        if (!empty($department)) {
            if ($department === 'unassigned') {
                $builder->where('employees.department_id IS NULL');
            } elseif (is_array($department)) {
                $builder->whereIn('employees.department_id', $department);
            } else {
                $builder->where('employees.department_id', $department);
            }
        }
        
        // Salary
        if ($salaryAmt > 0) {
            switch ($salaryOp) {
                case '>':  $builder->where('employees.basic_salary >', $salaryAmt); break;
                case '>=': $builder->where('employees.basic_salary >=', $salaryAmt); break;
                case '<':  $builder->where('employees.basic_salary <', $salaryAmt); break;
                case '<=': $builder->where('employees.basic_salary <=', $salaryAmt); break;
                default:   $builder->where('employees.basic_salary', $salaryAmt);
            }
        }

        // === GLOBAL SEARCH ===
        if ($search !== '') {
            $like = '%' . $this->db->escapeLikeString($search) . '%';
            $builder->groupStart();

            $builder->orLike('u.first_name', $search)
                    ->orLike('u.last_name', $search)
                    ->orLike('employees.grand_father_name', $search)
                    ->orLike('CONCAT(u.first_name, " ", u.last_name)', $search)
                    ->orLike('CONCAT(u.first_name, " ", u.last_name," ",employees.grand_father_name)', $search)
                    ->orLike('CONCAT(u.first_name," ",employees.grand_father_name)', $search)
                    ->orLike('employees.employee_code', $search)
                    ->orLike('employees.gender', $search)
                    ->orLike('employees.date_of_birth', $search)
                    ->orLike('employees.telephone_number', $search)
                    ->orLike('employees.tin_number', $search)
                    ->orLike('employees.notes', $search)
                    ->orLike('employees.supervisor', $search)
                    ->orLike('employees.language', $search)
                    ->orLike('employees.secondary_email', $search)
                    ->orLike('employees.taxable_allowance', $search)
                    ->orLike('employees.orientation', $search)
                    ->orLike('employees.induction', $search)
                    ->orLike('employees.hash_id', $search)
                    ->orLike('employees.cell_phone', $search)
                    ->orLike('employees.national_id_number', $search)
                    ->orLike('employees.company_id_number', $search)
                    ->orLike('employees.file_number', $search)
                    ->orLike('employees.place_of_assignment', $search)
                    ->orLike('employees.nationality', $search)
                    ->orLike('employees.marital_status', $search)
                    ->orLike('employees.physical_status', $search)
                    ->orLike('employees.postal_address', $search)
                    ->orLike('employees.spouse_first_name', $search)
                    ->orLike('employees.spouse_middle_name', $search)
                    ->orLike('employees.spouse_last_name', $search)
                    ->orLike('employees.spouse_city', $search)
                    ->orLike('employees.spouse_woreda_kebele', $search)
                    ->orLike('employees.spouse_home_number', $search)
                    ->orLike('employees.spouse_pobox', $search)
                    ->orLike('employees.spouse_telephone_number', $search)
                    ->orLike('employees.pension_rule_code', $search)
                    ->orLike('employees.terminated_date', $search)
                    ->orLike('employees.terminated_reason', $search)
                    ->orLike('employees.place_of_birth_region', $search)
                    ->orLike('employees.contract_working_days', $search)
                    ->orLike('employees.place_of_birth_city', $search)
                    ->orLike('employees.residual_city', $search)
                    ->orLike('employees.residual_woreda_kebele',$search)
                    ->orLike('employees.residual_home_number',$search)
                    ->orLike('employees.residual_region',$search)
                    ->orLike('employees.place_of_birth_woreda_kebele',$search)
                    ->orLike('employees.incident_ref_first_name', $search)
                    ->orLike('employees.incident_ref_middle_name', $search)
                    ->orLike('employees.incident_ref_last_name', $search)
                    ->orLike('employees.incident_ref_city', $search)
                    ->orLike('employees.incident_ref_woreda_kebele', $search)
                    ->orLike('employees.incident_ref_home_number', $search)
                    ->orLike('employees.incident_ref_pobox', $search)
                    ->orLike('employees.incident_ref_telephone_number', $search)


                    // TRAINING DETAILS
                    ->orWhere("EXISTS (
                        SELECT 1 
                        FROM training_attendees ta 
                        JOIN training t ON t.id = ta.training_id 
                        WHERE ta.employee_user_id = employees.user_id 
                        AND t.name LIKE {$this->db->escape($like)}
                    )");

            $builder->groupEnd();
        }

        $rows = $builder->get()->getResultObject();

        // Format data for frontend
        foreach ($rows as $row) {
            $tenureString = 'N/A';
            if (!empty($row->hire_date) && $row->hire_date !== '0000-00-00') {
                $hireDate = new \DateTime($row->hire_date);
                $diff = $hireDate->diff(new \DateTime('today'));
                $tenureString = trim(
                    ($diff->y ? $diff->y . ' year' . ($diff->y > 1 ? 's' : '') : '') . ' ' .
                    ($diff->m ? $diff->m . ' month' . ($diff->m > 1 ? 's' : '') : '')
                );
                if (!$tenureString) $tenureString = 'Less than a month';
            }

            $row->full_name          = trim(($row->user_first_name ?? '') . ' ' . ($row->user_last_name ?? ''). ' ' . ($row->grand_father_name ?? ''));
            $row->initials           = !empty($row->user_first_name) 
                ? strtoupper(substr($row->user_first_name, 0, 1) . substr($row->user_last_name ?? '', 0, 0)) 
                : 'N/A';

            $row->supervisor_name    = trim(($row->supervisor_first_name ?? '') . ' ' . ($row->supervisor_last_name ?? ''));
            $row->job_title_display  = $row->position_title ?? $row->job_title ?? '';
            $row->branch_name = $row->branch_name ?? 'N/A';
            $row->department_display = $row->position_department_title ?? $row->department_name ?? '';
            $row->tenure             = $tenureString;
            $row->hire_date_formatted = !empty($row->hire_date) 
                ? date('d-M-Y', strtotime($row->hire_date)) 
                : 'N/A';
        }

        return $rows;
    }

    /**
     * leave active count 
     * 
     * @return Int
     */
    public function countActiveEmployee()
    {
         return $this->whereIn('employment_status', ['active','probation'])->countAllResults();
    }

    /**
     * get employee user id by using the employee id 
     * 
     * @param String $employeeId
     * @return Array
     */
    public function getEmployeeUserIdByEmployeeId($employeeId)
    {
            return $this->where('employees.id',$employeeId)->first()->user_id;
    }
     


    /**
     * Override find to join with users table.
     */
    public function find($id = null)
    {
        $this->builder()->resetQuery();
        $this->select(
            'employees.*, users.first_name, users.last_name, departments.title as department_name',
        );
        $this->join('users', 'users.id = employees.user_id', 'left');
        $this->join(
            'departments',
            'departments.id = employees.department_id',
            'left',
        );
        return parent::find($id);
    }

    /**
     * getting employee by department and employment status
     * active and probation only
    */
    public function getEmployeeByDepartmentAndEmploymentStatus($departmentId)
    {
        return $this->builder()
                    ->select('employees.*, users.first_name, users.last_name')
                    ->join('users', 'users.id = employees.user_id')
                    ->where('employees.department_id', $departmentId) 
                    ->whereIn('employees.employment_status', ['active', 'probation'])
                    ->get()
                    ->getResult();
    }

    /**
     * get current user id 
     * 
     */
    public function getUserIDEmployee($currentUserId){
        return $this->where('user_id', $currentUserId)->first();
    }

    public function getEmployeeRowWithUserName(int $employeeId): ?array
    {
        $row = $this->db->table($this->table)
            ->select('employees.id, employees.employee_code, employees.employee_number, users.first_name, users.last_name')
            ->join('users', 'users.id = employees.user_id', 'left')
            ->where('employees.id', $employeeId)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function findAll(?int $limit = null, int $offset = 0)
    {
        $this->builder()->resetQuery();
        $this->select(
            'employees.*, users.first_name, users.last_name, departments.title as department_name',
        );
        $this->join('users', 'users.id = employees.user_id', 'left');
        $this->join(
            'departments',
            'departments.id = employees.department_id',
            'left',
        );
        return parent::findAll($limit, $offset);
    }

    public function where(...$params)
    {
        $this->builder()->resetQuery();
        $this->select(
            'employees.*, users.first_name, users.last_name, departments.title as department_name',
        );
        $this->join('users', 'users.id = employees.user_id', 'left');
        $this->join(
            'departments',
            'departments.id = employees.department_id',
            'left',
        );
        return parent::where(...$params);
    }

    /**
     * Event-triggered method to delete employee meta info if the employee is being purged
     * from the system
     */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (!$data['purge']) {
            return $data;
        }

        $employee = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (!$employee) {
            return $data;
        }

        if (!empty($employee->allMeta())) {
            $employee->deleteResourceMeta();
        }

        return $data;
    }

    /**
     * Generate next employee number (simple incremental: 1, 2, 3, etc.)
     */
    
    public function generateEmployeeNumber($maxAttempts = 5)
    {
        $attempts = 0;
        
        while ($attempts < $maxAttempts) {
            // Get current max number
            $query = $this->db->query("
                SELECT MAX(CAST(employee_number AS UNSIGNED)) as max_number 
                FROM employees 
                FOR UPDATE
            ");
            
            $result = $query->getRow();
            $nextNumber = ($result->max_number ?: 0) + 1;
            
            // Check if this number already exists (to handle race conditions)
            $checkQuery = $this->db->query("
                SELECT COUNT(*) as count 
                FROM employees 
                WHERE employee_number = ?
            ", [$nextNumber]);
            
            $checkResult = $checkQuery->getRow();
            
            if ($checkResult->count == 0) {
                return (string)$nextNumber;
            }
            
            $attempts++;
            usleep(100000); // Wait 100ms before retry
        }
        
        throw new \Exception('Failed to generate unique employee number after ' . $maxAttempts . ' attempts');
    }
        
    // New

    public function getEmployeeFullName(int $employeeId): ?string
    {
        $employee = $this->select('users.first_name, users.last_name')
                         ->join('users', 'users.id = employees.user_id')
                         ->find($employeeId);

        if ($employee) {
            return $employee->first_name . ' ' . $employee->last_name;
        }

        return null;
    }

    public function getUserFullNamesByIds(array $userIds): array
    {
        $userIds = array_values(array_unique(array_filter($userIds, static function ($value) {
            return $value !== null && $value !== '' && is_numeric($value);
        })));

        if (empty($userIds)) {
            return [];
        }

        $rows = $this->db->table('users')
            ->select('id, first_name, last_name, username')
            ->whereIn('id', $userIds)
            ->get()
            ->getResultObject();

        $result = [];
        foreach ($rows as $row) {
            $name = trim((string) (($row->first_name ?? '') . ' ' . ($row->last_name ?? '')));
            if ($name === '') {
                $name = (string) ($row->username ?? $row->id);
            }
            $result[(int) $row->id] = $name;
        }

        return $result;
    }

    /**
     * get employee by user id
     * @return object|null
     */
    public function getEmployeeByUserId(int $userId): ?object
    {
        return $this->db->table($this->table)
            ->where('user_id', $userId)
            ->get()
            ->getFirstRow();
    }

/**
 * Find employee by name (supports multiple name formats)
 * 
 * @param string $name Employee name (could be "First Last", "First Father Last", etc.)
 * @param string $acNo Optional employee number/code
 * @return object|null Employee record
 */
public function findEmployeeByNameOrAcNo(string $name = '', string $acNo = '')
{
    if (!empty($acNo)) {
        $employee = $this->where('employee_number', $acNo)
                        ->orWhere('employee_code', $acNo)
                        ->first();
        
        if (empty($name)) {
            return null;
        }
        
        $name = trim(preg_replace('/\s+/', ' ', $name));
        
        $nameParts = explode(' ', $name);
        $firstName = $nameParts[0] ?? '';
        $lastName = count($nameParts) > 1 ? end($nameParts) : $firstName;
        
        $freshModel = new self();
        $db = db_connect();
        
        return $freshModel->select('employees.*')
            ->join('users', 'users.id = employees.user_id', 'left')
            ->groupStart()
            ->where('CONCAT(users.first_name, " ", users.last_name)', $name)
            ->orGroupStart()
                ->where('users.first_name', $firstName)
                ->where('users.last_name', $lastName)
            ->groupEnd()
            ->orLike('CONCAT(users.first_name, " ", users.last_name)', $name)
            ->groupEnd()
            ->first();
    }

}

    /**
     * get employee by employee id
     * @return object|null
     */
    public function getEmployeeById($employeeId) {
        
        return $this->where('employees.id',$employeeId)
                    ->first();
    }


    /**
     * Simple method to find employee by AC number
     */
    public function findByAcNoSimple(string $acNo): ?object
    {
        $db = db_connect();
        $builder = $db->table('employees');
        
        $result = $builder->where('employee_number', $acNo)
                        ->orWhere('employee_code', $acNo)
                        ->get()
                        ->getRow();
        
        return $result;
    }

    /**
     * Simple method to find employee by name with join
     */
    public function findByNameSimple(string $name): ?object
    {
        $db = db_connect();
        $builder = $db->table('employees');
        
        $name = trim(preg_replace('/\s+/', ' ', $name));
        $nameParts = explode(' ', $name);
        $firstName = $nameParts[0] ?? '';
        $lastName = count($nameParts) > 1 ? end($nameParts) : $firstName;
        
        $result = $builder->select('employees.*')
            ->join('users', 'users.id = employees.user_id')
            ->groupStart()
            ->where('CONCAT(users.first_name, " ", users.last_name)', $name)
            ->orGroupStart()
                ->where('users.first_name', $firstName)
                ->where('users.last_name', $lastName)
            ->groupEnd()
            ->orLike('CONCAT(users.first_name, " ", users.last_name)', $name)
            ->groupEnd()
            ->get()
            ->getRow();
        
        return $result;
    }

    /**
     * get employee by person hash id
     * @param string $personHashId
     * @return object|null
     */
    public function getEmployeeByPersonHashID($personHashId)
    {
        return $this->where('employees.hash_id', $personHashId)->first();
    }

    /**
     * get employees by department id
     * @return array|Employee[]
     */
    public function getEmployeesByDepartmentId($departmentid)
    {
        return $this->builder()
                ->select('employees.*, users.first_name, users.last_name')
                    ->join('users', 'users.id = employees.user_id')
                    ->where('employees.department_id', $departmentid) 
                    ->whereIn('employees.employment_status', ['active', 'probation'])
                    ->get()
                    ->getResult();
    }

    /**
     * Get employee with user details
     *
     * @param int $userId User ID
     * @return object|null Employee object with user details or null
     */
    public function getEmployeeWithUserDetails(int $userId): ?object
    {
        $builder = $this->builder();
        $builder->select('employees.*, u.first_name as user_first_name, u.last_name as user_last_name');
        $builder->join('users as u', 'u.id = employees.user_id');
        $builder->where('employees.user_id', $userId);
        return $builder->get()->getRow();
    }

    /**
     * Get employees under a supervisor
     *
     * @param int $supervisorId Supervisor user ID
     * @return array Array of employees
     */
    public function getEmployeesUnderSupervision(int $supervisorId): array
    {
        $builder = $this->builder();
        $builder->select('employees.*, u.first_name as user_first_name, u.last_name as user_last_name');
        $builder->join('users as u', 'u.id = employees.user_id');
        $builder->where('employees.supervisor_id', $supervisorId);
        $builder->whereIN('employees.employment_status', ['active','probation']);
        return $builder->get()->getResult();
    }

    /**
     * Alternative: Get a specific employee's latest position title (as previously suggested).
     *
     * @param int $employeeId The ID of the employee.
     * @return string|null The position title, or null if no assignment found.
     */
    public function getLatestPositionTitle(int $employeeId): ?string
    {
        $db = \Config\Database::connect();
        
        $result = $db->table('employee_positions ep')
            ->select('p.title as position_title')
            ->join('positions p', 'ep.position_id = p.id', 'left')
            ->where('ep.employee_id', $employeeId)
            ->where('ep.end_date IS NULL OR ep.end_date >= CURDATE()') // Active positions only
            ->orderBy('ep.start_date', 'DESC')
            ->orderBy('ep.id', 'DESC')
            ->limit(1)
            ->get()
            ->getRow();

        return $result ? $result->position_title : null;
    }
    
    /**
     * get employee id by user id
     * @return string|null
     */
    public function getEmployeeIdByUserId(int $userId): ?string
    {
        $employee = $this->where('user_id', $userId)->first();
        return $employee ? $employee->id : null;
    }
    

    public function getEmployeeDetails(int $employeeId): ?object
    {
        return $this->select('employees.*, users.first_name, users.last_name, users.email, users.phone_number, departments.title as department_name, branches.branch_name')
                    ->join('users', 'users.id = employees.user_id', 'left')
                    ->join('departments', 'departments.id = employees.department_id', 'left')
                    ->join('branches', 'branches.id = employees.branch_id', 'left')
                    ->find($employeeId);
    }
    
    public function getEmployeeIdByHashId(string $hashId): ?int
    {
        $employee = $this->select('id')->where('hash_id', $hashId)->first();
        return $employee ? $employee->id : null;
    }    

    public function getEmployeeHashId(int $employeeId): ?string
    {
        $employee = $this->select('hash_id')->find($employeeId);
        return $employee ? $employee->hash_id : null;
    }
    /**
     * Find employee record by user ID
     *
     * @param int $userId
     * @return object|null
     */
    public function findByUserId($userId)
    {
        return $this->where('user_id', $userId)->first();
    }

    public function getEmployeeByHashID( $hashId)
    {
        
        return $this->where('employees.hash_id',$hashId)->first();
    }

    public function getEmployeeByEmployeeCode(string $employeeCode): ?object
    {
        return $this->where('employee_code', $employeeCode)->first();
    }

    public function getEmployeeByEmployeeNumber(string $employeeNumber): ?object
    {
        return $this->where('employee_number', $employeeNumber)->first();
    }
    
    public function getEmployeeByNationalIdNumber(string $nationalIdNumber): ?object
    {
        return $this->where('national_id_number', $nationalIdNumber)->first();
    }

    public function getEmployeeByTinNumber(string $tinNumber): ?object
    {
        return $this->where('tin_number', $tinNumber)->first();
    }
    

    public function getEmployeesByDepartment(int $departmentId): array
    {
        return $this->db->table($this->table)
            ->where('department_id', $departmentId)
            ->get()
            ->getResult();
    }

    public function getEmployeesByBranch(int $branchId): array
    {
        return $this->where('branch_id', $branchId)->findAll();
    }

    public function getEmployeesByEmploymentStatus(string $status): array
    {
        return $this->where('employment_status', $status)->findAll();
    }

    public function getSupervisors(): array
    {
        return $this->where('is_supervisor', 1)->findAll();
    }

    public function getDirectReports(int $supervisorId): array
    {
        return $this->db->table($this->table)
            ->where('supervisor_id', $supervisorId)
            ->get()
            ->getResult();
    }

    public function getEmployeesWithUpcomingBirthdays(int $days = 30): array
    {
        $currentDate = date('Y-m-d');
        $futureDate = date('Y-m-d', strtotime("+{$days} days"));

        return $this->where("DATE_FORMAT(date_of_birth, '%m-%d') >= DATE_FORMAT('{$currentDate}', '%m-%d')", null, false)
                    ->where("DATE_FORMAT(date_of_birth, '%m-%d') <= DATE_FORMAT('{$futureDate}', '%m-%d')", null, false)
                    ->findAll();
    }

    public function getEmployeesByJobTitle(string $jobTitle): array
    {
        return $this->where('job_title', $jobTitle)->findAll();
    }

    public function getEmployeesByGrade(string $grade): array
    {
        return $this->where('grade', $grade)->findAll();
    }

    public function getEmployeesByGender(string $gender): array
    {
        return $this->where('gender', $gender)->findAll();
    }

    public function getEmployeesByMaritalStatus(string $maritalStatus): array
    {
        return $this->where('marital_status', $maritalStatus)->findAll();
    }

    public function getEmployeesByHireDateRange(string $startDate, string $endDate): array
    {
        return $this->whereBetween('hire_date', $startDate, $endDate)->findAll();
    }

    /**
     * Get the supervisor details for a specific staff member
     * * @param int $userId The user_id from the financial_documents or employees table
     * @return object|null
     */
    public function getSupervisorByStaffId($userId)
    {
        // 1. Get the employee's supervisor_id
        $staff = $this->where('user_id', $userId)->first();

        if (!$staff || empty($staff->supervisor_id)) {
            return null;
        }

        // 2. Get the supervisor's information
        // We look for the employee whose ID matches the staff's supervisor_id
        //return $this->where('id', $staff->supervisor_id)->first();
        //return $this->where($this->table . '.id', $staff->supervisor_id)->first();
        return $this->find($staff->supervisor_id);
    } 


    /**
     * Get the supervisor details including user information
     * 
     * @param int $userId The user_id from the employees table
     * @return object|null Returns supervisor with user details
     */
    public function getSupervisorWithUserDetails($userId)
    {
        // Get employee with supervisor information
        $staff = $this->select('employees.*, supervisor_employee.id as supervisor_employee_id, supervisor_employee.user_id as supervisor_user_id')
            ->join('employees as supervisor_employee', 'supervisor_employee.id = employees.supervisor_id', 'left')
            ->where('employees.user_id', $userId)
            ->first();
        
        if (!$staff || empty($staff->supervisor_id)) {
            return null;
        }
        
        // Get supervisor's employee record with user details
        $supervisor = $this->db->table('employees')
            ->select('employees.*, users.id as user_id, users.first_name , users.last_name')
            ->join('users', 'users.id = employees.user_id', 'left')
            ->where('employees.user_id', $staff->supervisor_id)
            ->get()
            ->getFirstRow();
        
        return $supervisor;
    }    
    
    /**
     * Checks if a specific user is the supervisor of another user.
     *
     * @param int $staffUserId The user_id of the staff (e.g., from financial_documents)
     * @param int $currentUserId The user_id of the person currently logged in
     * @return object|null Returns the employee record if a relationship exists, else null
     */
    public function checkIsSupervisor($staffUserId, $currentUserId)
    {
        // Create a unique cache key based on the parameters
        $cacheKey = "supervisor_check_{$staffUserId}_{$currentUserId}";
        
        // Try to get data from cache
        $cachedResult = cache()->get($cacheKey);
        
        if ($cachedResult !== null) {
            return $cachedResult;
        }
        
        // If not in cache, query the database
        $result = $this->builder()
            ->where('user_id', $staffUserId)
            ->where('supervisor_id', $currentUserId)
            ->get()
            ->getRow();
        
        // Cache for 1 hour (3600 seconds)
        cache()->save($cacheKey, $result, 3600);
        
        return $result;
    }   


}