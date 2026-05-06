<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class EmployeeDeductionModel extends Model
{
    protected $table = 'employee_deductions';
    protected $primaryKey = 'id';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'id', 'hash_id', 'employee_id', 'deduction_type_id', 'amount', 'effective_date', 'end_date', 'status', 'created_at', 'updated_at'
    ];

    public $validationRules = [];
    protected $allowCallbacks = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'hash_id' => [
                'label' => 'Hash ID',
                'rules' => 'permit_empty|is_unique[employee_deductions.hash_id,id,{id}]',
            ],
            'employee_id' => [
                'label' => 'Employee ID',
                'rules' => 'required|integer',
            ],
            'deduction_type_id' => [
                'label' => 'Deduction Type ID',
                'rules' => 'required|integer',
            ],
        
            'effective_date' => [
                'label' => 'Effective Date',
                'rules' => 'required|valid_date',
            ],
            'end_date' => [
                'label' => 'End Date',
                'rules' => 'permit_empty|valid_date',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,Inactive]',
            ],
        ];
    }

    protected $beforeInsert = ['generateHashId'];

    protected function generateHashId(array $data)
    {
        $data['data']['hash_id'] = bin2hex(random_bytes(16));
        return $data;
    }

    /**
     * Get employee deductions with deduction type details
     *
     * @param int $employeeId
     * @return array
     */
    public function getEmployeeDeductionsWithDetails($employeeId)
    {
        return $this->select('employee_deductions.*, deduction_types.name as deduction_name, deduction_types.calculation_method')
                   ->join('deduction_types', 'deduction_types.id = employee_deductions.deduction_type_id')
                   ->where('employee_id', $employeeId)
                   ->where('employee_deductions.status', 'Active')
                   ->findAll();
    }
    /**
     * Get active employee deductions
     *
     * @param int $employeeId
     * @return array
     */
    public function getActiveEmployeeDeductions($employeeId)
    {
        return $this->where('employee_id', $employeeId)
                   ->where('status', 'Active')
                   ->where('effective_date <=', date('Y-m-d'))
                   ->groupStart()
                   ->where('end_date >=', date('Y-m-d'))
                   ->orWhere('end_date IS NULL')
                   ->groupEnd()
                   ->findAll();
    }

    /**
     * Get total deduction amount for employee
     *
     * @param int $employeeId
     * @return float
     */
    public function getTotalDeductionAmount($employeeId)
    {
        $result = $this->selectSum('amount')
                      ->where('employee_id', $employeeId)
                      ->where('status', 'Active')
                      ->where('effective_date <=', date('Y-m-d'))
                      ->groupStart()
                      ->where('end_date >=', date('Y-m-d'))
                      ->orWhere('end_date IS NULL')
                      ->groupEnd()
                      ->first();
        
        return $result ? (float)$result->amount : 0.0;
    }
}