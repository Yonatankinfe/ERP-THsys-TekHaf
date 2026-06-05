<?php

namespace App\Modules\Loans\Models;

use CodeIgniter\Model;

class LoansModel extends Model
{
    protected $table = 'loans';
    protected $primaryKey = 'id';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'hash_id',
        'employee_id',
        'loan_type',
        'principal_amount',
        'interest_rate',
        'total_installments',
        'paid_installments',
        'monthly_payment',
        'start_date',
        'status',
        'request_status',
        'requested_at',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'supporting_documents',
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
        'loan_type' => [
            'label' => 'Loan Type',
            'rules' => 'required|max_length[255]',
        ],
        'principal_amount' => [
            'label' => 'Principal Amount',
            'rules' => 'required|decimal|greater_than[0]',
        ],
        'interest_rate' => [
            'label' => 'Interest Rate',
            'rules' => 'permit_empty|decimal|greater_than_equal_to[0]',
        ],
        'total_installments' => [
            'label' => 'Total Installments',
            'rules' => 'required|integer|greater_than[0]',
        ],
        'monthly_payment' => [
            'label' => 'Monthly Payment',
            'rules' => 'required|decimal|greater_than[0]',
        ],
        'start_date' => [
            'label' => 'Start Date',
            'rules' => 'required|valid_date',
        ],
        'status' => [
            'label' => 'Status',
            'rules' => 'permit_empty|in_list[Active,Paid,Defaulted]',
        ],
        'request_status' => [
            'label' => 'Request Status',
            'rules' => 'permit_empty|in_list[draft,pending,approved,rejected]',
        ],
    ];

    protected $beforeInsert = ['generateHashId'];
    protected $beforeUpdate = ['generateHashId'];

    protected function generateHashId(array $data)
    {
        if (!isset($data['data']['hash_id']) || empty($data['data']['hash_id'])) {
            $data['data']['hash_id'] = bin2hex(random_bytes(16));
        }
        return $data;
    }

    /**
     * Get loans with employee details
     *
     * @param int|null $employeeId
     * @return array
     */
    public function getLoansWithEmployeeDetails($employeeId = null)
    {
        $sql = "SELECT l.*, u.first_name, u.last_name
                FROM loans l 
                LEFT JOIN employees e ON e.id = l.employee_id 
                LEFT JOIN users u ON u.id = e.user_id";

        if ($employeeId) {
            $sql .= " WHERE l.employee_id = ?";
            $query = $this->db->query($sql . " ORDER BY l.created_at DESC", [$employeeId]);
        } else {
            $query = $this->db->query($sql . " ORDER BY l.created_at DESC");
        }

        return $query->getResultArray();
    }


    /**
     * Get active loans for an employee
     *
     * @param int $employeeId
     * @return array
     */
    public function getActiveLoans($employeeId)
    {
        return $this->where('employee_id', $employeeId)
            ->where('status', 'Active')
            ->findAll();
    }

    /**
     * Calculate loan statistics
     *
     * @return array
     */
    public function getLoanStatistics()
    {
        $total = $this->countAll();
        $active = $this->where('status', 'Active')->countAllResults();
        $paid = $this->where('status', 'Paid')->countAllResults();
        $defaulted = $this->where('status', 'Defaulted')->countAllResults();

        return [
            'total' => $total,
            'active' => $active,
            'paid' => $paid,
            'defaulted' => $defaulted
        ];
    }

    /**
     * Get loan types for dropdown
     *
     * @return array
     */
    public function getLoanTypes()
    {
        return [
            'Short-term Loan' => 'Short-term Loan',
            'Long-term Loan' => 'Long-term Loan',
            'Emergency Advance' => 'Emergency Advance'
        ];
    }

    /**
     * Get loan statuses for dropdown
     *
     * @return array
     */
    public function getLoanStatuses()
    {
        return [
            'Active' => 'Active',
            'Paid' => 'Paid',
            'Defaulted' => 'Defaulted'
        ];
    }

    /**
     * Get loan request statuses for dropdown
     *
     * @return array
     */
    public function getRequestStatuses()
    {
        return [
            'draft' => 'Draft',
            'pending' => 'Pending Review',
            'approved' => 'Approved',
            'rejected' => 'Rejected'
        ];
    }
}
