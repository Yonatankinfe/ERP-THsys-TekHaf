<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class EmployeeBenefitModel extends Model
{
    protected $table = 'employee_benefits';
    protected $primaryKey = 'id';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'id', 'hash_id', 'employee_id', 'benefit_type_id', 'amount', 'effective_date', 'end_date', 'status', 'created_at', 'updated_at'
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
                'rules' => 'permit_empty|is_unique[employee_benefits.hash_id,id,{id}]',
            ],
            'employee_id' => [
                'label' => 'Employee ID',
                'rules' => 'required|integer',
            ],
            'benefit_type_id' => [
                'label' => 'Benefit Type ID',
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
     * Get employee benefits with benefit type details
     *
     * @param int $employeeId
     * @return array
     */
    public function getEmployeeBenefitsWithDetails($employeeId)
    {
        return $this->select('employee_benefits.*, benefit_types.name as benefit_name, benefit_types.default_amount as benefit_type_amount, benefit_types.is_taxable, benefit_types.calculation_method')
                   ->join('benefit_types', 'benefit_types.id = employee_benefits.benefit_type_id')
                   ->where('employee_id', $employeeId)
                   ->where('employee_benefits.status', 'Active')
                   ->findAll();
    }

    /**
     * Get active employee benefits
     *
     * @param int $employeeId
     * @return array
     */
    public function getActiveEmployeeBenefits($employeeId)
    {
        return $this->where('employee_id', $employeeId)
                   ->where('status', 'Active')
                   ->where('deleted_at IS NULL')
                   ->where('effective_date <=', date('Y-m-d'))
                   ->groupStart()
                   ->where('end_date >=', date('Y-m-d'))
                   ->orWhere('end_date IS NULL')
                   ->groupEnd()
                   ->findAll();
    }

    /**
     * Get total benefit amount for employee
     *
     * @param int $employeeId
     * @return float
     */
    public function getTotalBenefitAmount($employeeId)
    {
        $result = $this->selectSum('amount')
                      ->where('employee_id', $employeeId)
                      ->where('status', 'Active')
                       ->where('deleted_at IS NULL')
                      ->where('effective_date <=', date('Y-m-d'))
                      ->groupStart()
                      ->where('end_date >=', date('Y-m-d'))
                      ->orWhere('end_date IS NULL')
                      ->groupEnd()
                      ->first();
        
        return $result ? (float)$result->amount : 0.0;
    }

    /**
     * Get benefits for multiple employees
     * 
     * @param array $employeeIds
     */
    public function getAllEmployeebenefit($employeeIds){
            
        $db = \Config\Database::connect();
        return $db->table('employee_benefits eb')
            ->select('eb.employee_id, bt.name as benefit_name, bt.default_amount')
            ->join('benefit_types bt', 'bt.id = eb.benefit_type_id')
            ->whereIn('eb.employee_id', $employeeIds)
            ->where('eb.status', 'Active')
            ->where('bt.status', 'Active')
            ->where('eb.effective_date <=', date('Y-m-d'))
            ->where('eb.deleted_at IS NULL')
            ->groupStart()
                ->where('eb.end_date >=', date('Y-m-d'))
                ->orWhere('eb.end_date IS NULL')
            ->groupEnd()
            ->orderBy('bt.name', 'ASC')
            ->get()
            ->getResult();
    }
}
