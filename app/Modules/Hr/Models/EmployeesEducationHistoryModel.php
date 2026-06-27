<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Employee;
use CodeIgniter\Model;



class EmployeesEducationHistoryModel extends Model
{
    protected $table          = 'education_history_employees';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object'; // default array
    protected $useSoftDeletes = false;

    // should match the categories rule in_list
    public $employeeCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'hash_id',
        'document_hash',
        'employee_id',
        'degree_name',
        'field_of_study', 
        'institution',
        'start_date',
        'end_date',
        'cgpa',
        'status',
        'deleted_at',
        'created_at',
        'updated_at'
    ];


    

    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deleted_at     = 'deleted_at';

    public function getByEmployeeID($employeeId)
    {
        return $this->where('employee_id', $employeeId)
                    ->where('deleted_at', null)
                    ->findAll();
    }

    /**
     * Get education history records for a specific employee by their ID, excluding deleted records, and order them by start date in descending order.
     * 
     * @param int $employeeId The ID of the employee whose education history records are to be retrieved.
     * @return array An array of education history records for the specified employee, ordered by start date in descending order.
     */
    public function getEducationHistoryByEmployeeId($employeeId)
    {
        return $this->where('employee_id', $employeeId)
                    ->where('deleted_at', null)
                    ->orderBy('start_date', 'DESC')
                    ->findAll();
    }
 

    /**
     * Get a single education history record by its hash ID.
     * 
     * @param string $hashId The hash ID of the education history record to retrieve.
     *  @return object|null The education history record if found, or null if not found.
     */
    public function getByHashId($hashId)
    {
        return $this->where("hash_id", $hashId)->first();
    }

    /**
     * Get all education history records for a specific employee by their ID, excluding deleted records, and order them by start date in descending order.
     * 
     * @param int $employeeId The ID of the employee whose education history records are to be retrieved.
     * @return array An array of education history records for the specified employee, ordered by start date in descending order.
     */
    public function removeById($employeeId){
        return $this->where("employee_id", $employeeId)
                    ->where("deleted_at", null)
                    ->orderBy("start_date", "DESC")
                    ->findAll();
    }

    

    public function __construct()
    {
        parent::__construct();

        $this->employeeCategories = [
            'News'    => lang('Employees.labelNewsSingle'),
            'Article' => lang('Employees.labelArticle'),
            'Employee'    => lang('Employees.labelEmployee')];

        $this->categoriesKeys = implode(',', array_keys($this->employeeCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],

        ];
    }

       public function getByEmployeeID($employeeId)
        {
            return $this->where('employee_id', $employeeId)->findAll();
        }    

    

    /**
     * Event-triggered method to delete employee meta info if the employee is being purged
     * from the system
     */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (! $data['purge']) {
            return $data;
        }

        $employee = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (! $employee) {
            return $data;
        }

        if (! empty($employee->allMeta())) {
            $employee->deleteResourceMeta();
        }

        return $data;
    }
}
