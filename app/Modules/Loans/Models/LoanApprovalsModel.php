<?php

namespace App\Modules\Loans\Models;

use CodeIgniter\Model;

class LoanApprovalsModel extends Model
{
    protected $table          = 'loan_approvals';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'loan_id',
        'approval_level',
        'approver_id',
        'status',
        'approval_order',
        'notes',
        'approved_at',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'loan_id' => [
            'label' => 'Loan ID',
            'rules' => 'required|integer',
        ],
        'approval_level' => [
            'label' => 'Approval level',
            'rules' => 'required|in_list[supervisor,department_head,hr,finance,management]',
        ],
        'status' => [
            'label' => 'Status',
            'rules' => 'required|in_list[pending,approved,rejected]',
        ],
        'approval_order' => [
            'label' => 'Approval order',
            'rules' => 'required|integer',
        ],
    ];

    /**
     * Get all approvals for a loan with approver details
     */
    public function getApprovalsByLoan(int $loanId): array
    {
        // Note: users table in this project does not have an email column, so we only select name fields
        return $this->select('loan_approvals.*, users.first_name, users.last_name')
            ->join('users', 'users.id = loan_approvals.approver_id', 'left')
            ->where('loan_approvals.loan_id', $loanId)
            ->orderBy('loan_approvals.approval_order', 'ASC')
            ->findAll();
    }

    /**
     * Get pending approval for a specific level
     */
    public function getPendingApprovalForLevel(int $loanId, string $level): ?array
    {
        return $this->where([
            'loan_id' => $loanId,
            'approval_level' => $level,
            'status' => 'pending'
        ])->first();
    }

    /**
     * Get next pending approval in the chain
     */
    public function getNextPendingApproval(int $loanId): ?array
    {
        return $this->where([
            'loan_id' => $loanId,
            'status' => 'pending'
        ])
        ->orderBy('approval_order', 'ASC')
        ->first();
    }

    /**
     * Check if all approvals are completed
     */
    public function areAllApprovalsCompleted(int $loanId): bool
    {
        $pendingCount = $this->where([
            'loan_id' => $loanId,
            'status' => 'pending'
        ])->countAllResults();

        return $pendingCount === 0;
    }

    /**
     * Check if any approval was rejected
     */
    public function hasRejectedApproval(int $loanId): bool
    {
        $rejectedCount = $this->where([
            'loan_id' => $loanId,
            'status' => 'rejected'
        ])->countAllResults();

        return $rejectedCount > 0;
    }

    /**
     * Approve a specific approval step
     */
    public function approveStep(int $approvalId, int $approverId, ?string $notes = null): bool
    {
        return $this->update($approvalId, [
            'status' => 'approved',
            'approver_id' => $approverId,
            'notes' => $notes,
            'approved_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Reject a specific approval step
     */
    public function rejectStep(int $approvalId, int $approverId, ?string $notes = null): bool
    {
        return $this->update($approvalId, [
            'status' => 'rejected',
            'approver_id' => $approverId,
            'notes' => $notes,
            'approved_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Get loans pending approval for a specific user based on their role
     */
    public function getLoansForApprover(int $userId, string $approvalLevel): array
    {
        return $this->select('loan_approvals.*, loans.*, 
                             employees.id as employee_id,
                             users.first_name, users.last_name')
            ->join('loans', 'loans.id = loan_approvals.loan_id')
            ->join('employees', 'employees.id = loans.employee_id')
            ->join('users', 'users.id = employees.user_id')
            ->where([
                'loan_approvals.approval_level' => $approvalLevel,
                'loan_approvals.status' => 'pending'
            ])
            ->findAll();
    }

    /**
     * Delete all approvals for a loan
     */
    public function deleteByLoan(int $loanId): bool
    {
        return $this->where('loan_id', $loanId)->delete();
    }
}
