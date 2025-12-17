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
            'News' => lang('Employees.labelNewsSingle'),
            'Article' => lang('Employees.labelArticle'),
            'Employee' => lang('Employees.labelEmployee'),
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
                'label' => lang('Employees.employeeCode'),
                'rules' =>
                    'required|is_unique[employees.employee_code,id,{id}]',
            ],

            'national_id_number' => [
                'label' => lang('Employees.nationalIdNumber'),
                'rules' =>
                    'permit_empty|is_unique[employees.national_id_number,id,{id}]|min_length[10]|max_length[12]',
            ],
            'nationality' => [
                'label' => lang('Employees.nationality'),
                'rules' => 'permit_empty|max_length[50]',
            ],
            'physical_status' => [
                'label' => lang('Employees.physicalStatus'),
                'rules' => 'permit_empty|max_length[15]',
            ],
            'postal_address' => [
                'label' => lang('Employees.postalAddress'),
                'rules' => 'permit_empty|max_length[255]',
            ],
            'telephone_number' => [
                'label' => lang('Employees.telephoneNumber'),
                'rules' => 'permit_empty|min_length[9]',
            ],
            'company_id_number' => [
                'label' => lang('Employees.companyIdNumber'),
                'rules' => 'permit_empty|max_length[20]',
            ],
            'file_number' => [
                'label' => lang('Employees.fileNumber'),
                'rules' => 'permit_empty|max_length[20]',
            ],
            'tin_number' => [
                'label' => lang('Employees.tinNumber'),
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

    /**
     * Override find to join with users table.
     */

    public function find($id = null)
    {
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

    public function findAll(?int $limit = null, int $offset = 0)
    {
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
    public function generateEmployeeNumber(): string
    {
        // Get the highest existing employee number
        $result = $this->selectMax('employee_number')->first();
        $lastNumber = $result->employee_number ?? 0;

        // Simply increment by 1
        $nextNumber = (int) $lastNumber + 1;

        return (string) $nextNumber;
    }
}
