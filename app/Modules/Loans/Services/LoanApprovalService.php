<?php

namespace App\Modules\Loans\Services;

use App\Modules\Loans\Models\LoanApprovalsModel;
use App\Modules\Loans\Models\LoanPoliciesModel;

class LoanApprovalService
{
    protected $loanApprovalsModel;
    protected $loanPoliciesModel;

    public function __construct()
    {
        $this->loanApprovalsModel = new LoanApprovalsModel();
        $this->loanPoliciesModel = new LoanPoliciesModel();
    }

    /**
     * Create approval chain for a loan based on policy configuration
     * 
     * @param int $loanId
     * @param string $loanType
     * @param float $principalAmount
     * @return bool
     */
    public function createApprovalChain(int $loanId, string $loanType, float $principalAmount): bool
    {
        $policy = $this->loanPoliciesModel->where('loan_type', $loanType)->first();
        
        if (!$policy) {
            log_message('error', "No policy found for loan type: {$loanType}");
            return false;
        }

        $this->loanApprovalsModel->deleteByLoan($loanId);

        $approvalChain = $this->buildApprovalChain($policy, $principalAmount);

        $order = 1;
        foreach ($approvalChain as $level) {
            $approvalData = [
                'loan_id' => $loanId,
                'approval_level' => $level,
                'status' => 'pending',
                'approval_order' => $order,
                'created_at' => date('Y-m-d H:i:s'),
            ];

            if (!$this->loanApprovalsModel->insert($approvalData)) {
                log_message('error', "Failed to create approval for level: {$level}");
                return false;
            }

            $order++;
        }

        return true;
    }

    /**
     * Build approval chain array based on policy and amount
     * 
     * @param array $policy
     * @param float $principalAmount
     * @return array
     */
    protected function buildApprovalChain(array $policy, float $principalAmount): array
    {
        $chain = [];

        if ($policy['requires_supervisor_approval']) {
            $chain[] = 'supervisor';
        }

        if ($policy['requires_dept_head_approval']) {
            $threshold = $policy['amount_threshold_for_dept_head'];
            if ($threshold === null || $principalAmount >= $threshold) {
                $chain[] = 'department_head';
            }
        }

        if ($policy['requires_hr_approval']) {
            $chain[] = 'hr';
        }

        if ($policy['requires_finance_approval']) {
            $chain[] = 'finance';
        }

        if ($policy['requires_management_approval']) {
            $threshold = $policy['amount_threshold_for_management'];
            if ($threshold === null || $principalAmount >= $threshold) {
                $chain[] = 'management';
            }
        }

        return $chain;
    }

    /**
     * Get next pending approval for a loan
     * 
     * @param int $loanId
     * @return array|null
     */
    public function getNextPendingApproval(int $loanId): ?array
    {
        return $this->loanApprovalsModel->getNextPendingApproval($loanId);
    }

    /**
     * Check if all approvals are completed
     * 
     * @param int $loanId
     * @return bool
     */
    public function areAllApprovalsCompleted(int $loanId): bool
    {
        return $this->loanApprovalsModel->areAllApprovalsCompleted($loanId);
    }

    /**
     * Check if any approval was rejected
     * 
     * @param int $loanId
     * @return bool
     */
    public function hasRejectedApproval(int $loanId): bool
    {
        return $this->loanApprovalsModel->hasRejectedApproval($loanId);
    }

    /**
     * Approve a loan at a specific level
     * 
     * @param int $loanId
     * @param string $approvalLevel
     * @param int $approverId
     * @param string|null $notes
     * @return bool
     */
    public function approveLoan(int $loanId, string $approvalLevel, int $approverId, ?string $notes = null): bool
    {
        $approval = $this->loanApprovalsModel->getPendingApprovalForLevel($loanId, $approvalLevel);
        
        if (!$approval) {
            log_message('error', "No pending approval found for loan {$loanId} at level {$approvalLevel}");
            return false;
        }

        return $this->loanApprovalsModel->approveStep($approval['id'], $approverId, $notes);
    }

    /**
     * Reject a loan at a specific level
     * 
     * @param int $loanId
     * @param string $approvalLevel
     * @param int $approverId
     * @param string|null $notes
     * @return bool
     */
    public function rejectLoan(int $loanId, string $approvalLevel, int $approverId, ?string $notes = null): bool
    {
        $approval = $this->loanApprovalsModel->getPendingApprovalForLevel($loanId, $approvalLevel);
        
        if (!$approval) {
            log_message('error', "No pending approval found for loan {$loanId} at level {$approvalLevel}");
            return false;
        }

        return $this->loanApprovalsModel->rejectStep($approval['id'], $approverId, $notes);
    }

    /**
     * Get all approvals for a loan with details
     * 
     * @param int $loanId
     * @return array
     */
    public function getApprovalHistory(int $loanId): array
    {
        return $this->loanApprovalsModel->getApprovalsByLoan($loanId);
    }

    /**
     * Get approval level label for display
     * 
     * @param string $level
     * @return string
     */
    public static function getApprovalLevelLabel(string $level): string
    {
        return match($level) {
            'supervisor' => 'Supervisor',
            'department_head' => 'Department Head',
            'hr' => 'HR Department',
            'finance' => 'Finance Department',
            'management' => 'Management/Committee',
            default => ucfirst($level),
        };
    }

    /**
     * Get status badge class for display
     * 
     * @param string $status
     * @return string
     */
    public static function getStatusBadgeClass(string $status): string
    {
        return match($status) {
            'pending' => 'bg-warning bg-opacity-10 text-warning border border-warning',
            'approved' => 'bg-success bg-opacity-10 text-success border border-success',
            'rejected' => 'bg-danger bg-opacity-10 text-danger border border-danger',
            default => 'bg-secondary bg-opacity-10 text-secondary border border-secondary',
        };
    }
}
