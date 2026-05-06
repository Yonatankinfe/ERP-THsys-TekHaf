<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class EmployeeBankModel extends Model
{
    protected $table = 'employee_bank';
    protected $primaryKey = 'id';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'id', 'employee_id', 'bank_id', 'account_number', 'is_primary', 'status', 'created_at', 'updated_at'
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
            'employee_id' => [
                'label' => 'Employee ID',
                'rules' => 'required|integer',
            ],
            'bank_id' => [
                'label' => 'Bank ID',
                'rules' => 'required|integer',
            ],
            'account_number' => [
                'label' => 'Account Number',
                'rules' => 'required|min_length[5]|max_length[50]',
            ],
            'is_primary' => [
                'label' => 'Is Primary',
                'rules' => 'permit_empty|in_list[0,1]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,Inactive]',
            ],
        ];
    }

    protected $beforeInsert = ['ensureSinglePrimary'];
    protected $beforeUpdate = ['ensureSinglePrimary'];

    protected function ensureSinglePrimary(array $data)
    {
        if (isset($data['data']['is_primary']) && $data['data']['is_primary'] == 1) {
            // Set all other accounts for this employee as non-primary
            $this->where('employee_id', $data['data']['employee_id'])
                 ->set(['is_primary' => 0])
                 ->update();
        }
        return $data;
    }

    /**
     * Get employee bank accounts with bank details
     *
     * @param int $employeeId
     * @return array
     */
    public function getEmployeeBanksWithDetails($employeeId)
    {
        return $this->select('employee_bank.*, banks.name')
                   ->join('banks', 'banks.id = employee_bank.bank_id')
                   ->where('employee_id', $employeeId)
                   ->where('employee_bank.status', 'Active')
                   ->findAll();
    }

    /**
     * Get primary bank account for employee
     *
     * @param int $employeeId
     * @return array|null
     */
    public function getPrimaryBankAccount($employeeId)
    {
        return $this->select('employee_bank.*, banks.name')
                   ->join('banks', 'banks.id = employee_bank.bank_id')
                   ->where('employee_id', $employeeId)
                   ->where('is_primary', 1)
                   ->where('employee_bank.status', 'Active')
                   ->first();
    }

    /**
     * Get bank accounts for multiple employees
     * 
     * @param array $employeeIds
     * @return array
     */
    public function getEmployeeBankAccount($employeeIds)
    {
        $db = \Config\Database::connect();
        return $db->table('employee_bank eb')
            ->select('eb.employee_id, eb.account_number, b.name as bank_name')
            ->join('banks b', 'b.id = eb.bank_id')
            ->whereIn('eb.employee_id', $employeeIds)
            ->where('eb.is_primary', 1)
            ->where('eb.status', 'Active')
            ->get()
            ->getResult();

    }
}
