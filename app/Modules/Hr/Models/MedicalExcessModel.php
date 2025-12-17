<?php

namespace App\Models;

use CodeIgniter\Model;

class MedicalExcessModel extends Model
{
    protected $table = 'medical_excess';
    protected $primaryKey = 'id';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'hash_id',
        'employee_id',
        'opening_balance',
        'current_balance',
        'last_deduction_date',
        'last_updated',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'employee_id' => [
            'label' => 'Employee',
            'rules' => 'required|integer',
        ],
        'opening_balance' => [
            'label' => 'Opening Balance',
            'rules' => 'required|decimal|greater_than_equal_to[0]',
        ],
        'current_balance' => [
            'label' => 'Current Balance',
            'rules' => 'required|decimal|greater_than_equal_to[0]',
        ],
        'last_deduction_date' => [
            'label' => 'Last Deduction Date',
            'rules' => 'permit_empty|valid_date',
        ],
        'last_updated' => [
            'label' => 'Last Updated',
            'rules' => 'required|valid_date',
        ],
    ];

    protected $beforeInsert = ['generateHashId', 'setLastUpdated'];
    protected $beforeUpdate = ['generateHashId', 'setLastUpdated'];

    protected function generateHashId(array $data)
    {
        if (!isset($data['data']['hash_id']) || empty($data['data']['hash_id'])) {
            $data['data']['hash_id'] = bin2hex(random_bytes(16));
        }
        return $data;
    }

    protected function setLastUpdated(array $data)
    {
        $data['data']['last_updated'] = date('Y-m-d');
        return $data;
    }

    /**
     * Get medical excess records with employee details
     *
     * @param int|null $employeeId
     * @return array
     */
    public function getMedicalExcessWithEmployeeDetails($employeeId = null)
    {
        $sql = "SELECT me.*, u.first_name, u.last_name
                FROM medical_excess me 
                LEFT JOIN employees e ON e.id = me.employee_id 
                LEFT JOIN users u ON u.id = e.user_id";

        if ($employeeId) {
            $sql .= " WHERE me.employee_id = ?";
            $query = $this->db->query($sql . " ORDER BY me.created_at DESC", [$employeeId]);
        } else {
            $query = $this->db->query($sql . " ORDER BY me.created_at DESC");
        }

        return $query->getResultArray();
    }

    /**
     * Get active medical excess records for an employee
     *
     * @param int $employeeId
     * @return array
     */
    public function getActiveMedicalExcess($employeeId)
    {
        return $this->where('employee_id', $employeeId)
            ->where('current_balance >', 0)
            ->findAll();
    }

    /**
     * Calculate medical excess statistics
     *
     * @return array
     */
    public function getMedicalExcessStatistics()
    {
        $total = $this->countAll();
        $active = $this->where('current_balance >', 0)->countAllResults();
        $depleted = $this->where('current_balance', 0)->countAllResults();

        // Calculate total balances
        $totalOpeningBalance = $this->selectSum('opening_balance')->get()->getRow()->opening_balance ?? 0;
        $totalCurrentBalance = $this->selectSum('current_balance')->get()->getRow()->current_balance ?? 0;

        return [
            'total' => $total,
            'active' => $active,
            'depleted' => $depleted,
            'total_opening_balance' => $totalOpeningBalance,
            'total_current_balance' => $totalCurrentBalance
        ];
    }

    /**
     * Update medical excess balance after deduction
     *
     * @param int $employeeId
     * @param float $deductionAmount
     * @return bool
     */
    public function deductFromBalance($employeeId, $deductionAmount)
    {
        $medicalExcess = $this->where('employee_id', $employeeId)->first();

        if (!$medicalExcess) {
            return false;
        }

        $newBalance = max(0, $medicalExcess['current_balance'] - $deductionAmount);

        return $this->update($medicalExcess['id'], [
            'current_balance' => $newBalance,
            'last_deduction_date' => date('Y-m-d'),
            'last_updated' => date('Y-m-d')
        ]);
    }

    /**
     * Add to medical excess balance
     *
     * @param int $employeeId
     * @param float $additionAmount
     * @return bool
     */
    public function addToBalance($employeeId, $additionAmount)
    {
        $medicalExcess = $this->where('employee_id', $employeeId)->first();

        if (!$medicalExcess) {
            return false;
        }

        $newBalance = $medicalExcess['current_balance'] + $additionAmount;

        return $this->update($medicalExcess['id'], [
            'current_balance' => $newBalance,
            'last_updated' => date('Y-m-d')
        ]);
    }

    /**
     * Get balance status options for dropdown
     *
     * @return array
     */
    public function getBalanceStatuses()
    {
        return [
            'active' => 'Active (Balance > 0)',
            'depleted' => 'Depleted (Balance = 0)',
            'all' => 'All Records'
        ];
    }
}
