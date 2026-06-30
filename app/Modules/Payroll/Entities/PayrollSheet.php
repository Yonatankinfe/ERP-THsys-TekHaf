<?php

namespace App\Modules\Payroll\Entities;

use CodeIgniter\Entity\Entity;

class PayrollSheet extends Entity
{
    protected $attributes = [
        'id'                                        => null,
        'hash_id'                                   => null,
        'payroll_period_id'                         => null,
        'employee_id'                               => null,
        'basic_salary'                              => 0.00,
        'absence_days'                              => 0,
        'absence_deduction'                         => 0.00,
        'expected_working_days'                     => 0,
        'actual_working_days'                       => 0,
        'overtime_pay'                              => 0.00,
        'commission_and_incentive'                  => 0.00,
        'gross_pay'                                 => 0.00,
        'pension_rule_code'                         => null,
        'pension_employee_rate'                     => 0.00,
        'pension_employer_rate'                     => 0.00,
        'pension_employee_amount'                   => 0.00,
        'pension_employer_amount'                   => 0.00,
        'provident_fund_plan_code'                  => null,
        'provident_fund_employee_share_percent'     => 0.00,
        'provident_fund_employer_share_percent'     => 0.00,
        'provident_fund_employee_share_amount'      => 0.00,
        'provident_fund_employer_share_amount'      => 0.00,
        'provident_fund_total_deposited'            => 0.00,
        'income_tax'                                => 0.00,
        'cost_sharing'                              => 0.00,
        'life_insurance'                            => 0.00,
        'medical_excess_deduction'                  => 0.00,
        'labour_union'                              => 0.00,
        'penalty'                                   => 0.00,
        'staff_loan_short_term'                     => 0.00,
        'staff_loan_long_term'                      => 0.00,
        'telephone_excess_deduction'                => 0.00,
        'provident_fund_bank_balance_deduction'     => 0.00,
        'other_deductions'                          => 0.00,
        'total_deductions'                          => 0.00,
        'net_pay'                                   => 0.00,
        'taxable_income'                            => 0.00,
        'taxable_income_with_provident_fund'        => 0.00,
        'income_tax_with_provident_fund'            => 0.00,
        'status'                                    => 'Draft',
        'prepared_by'                               => null,
        'verified_by'                               => null,
        'approved_by'                               => null,
        'prepared_at'                               => null,
        'verified_at'                               => null,
        'approved_at'                               => null,
        'created_at'                                => null,
        'updated_at'                                => null,
    ];

    protected $datamap = [];

    protected $dates = [
        'prepared_at',
        'verified_at',
        'approved_at',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'id'                                        => 'integer',
        'payroll_period_id'                         => 'integer',
        'employee_id'                               => 'integer',
        'basic_salary'                              => 'float',
        'absence_days'                              => 'integer',
        'absence_deduction'                         => 'float',
        'expected_working_days'                     => 'integer',
        'actual_working_days'                       => 'integer',
        'overtime_pay'                              => 'float',
        'commission_and_incentive'                  => 'float',
        'gross_pay'                                 => 'float',
        'pension_employee_rate'                     => 'float',
        'pension_employer_rate'                     => 'float',
        'pension_employee_amount'                   => 'float',
        'pension_employer_amount'                   => 'float',
        'provident_fund_employee_share_percent'     => 'float',
        'provident_fund_employer_share_percent'     => 'float',
        'provident_fund_employee_share_amount'      => 'float',
        'provident_fund_employer_share_amount'      => 'float',
        'provident_fund_total_deposited'            => 'float',
        'income_tax'                                => 'float',
        'cost_sharing'                              => 'float',
        'life_insurance'                            => 'float',
        'medical_excess_deduction'                  => 'float',
        'labour_union'                              => 'float',
        'penalty'                                   => 'float',
        'staff_loan_short_term'                     => 'float',
        'staff_loan_long_term'                      => 'float',
        'telephone_excess_deduction'                => 'float',
        'provident_fund_bank_balance_deduction'     => 'float',
        'other_deductions'                          => 'float',
        'total_deductions'                          => 'float',
        'net_pay'                                   => 'float',
        'taxable_income'                            => 'float',
        'taxable_income_with_provident_fund'        => 'float',
        'income_tax_with_provident_fund'            => 'float',
        'prepared_by'                               => 'integer',
        'verified_by'                               => 'integer',
        'approved_by'                               => 'integer',
        'prepared_at'                               => 'datetime',
        'verified_at'                               => 'datetime',
        'approved_at'                               => 'datetime',
        'created_at'                                => 'datetime',
        'updated_at'                                => 'datetime',
    ];

    /**
     * Get status badge class for UI
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'Draft' => 'bg-secondary',
            'Verified' => 'bg-info',
            'Approved' => 'bg-success',
            'Paid' => 'bg-primary',
            default => 'bg-secondary'
        };
    }

    /**
     * Get status color for UI elements
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'Draft' => 'secondary',
            'Verified' => 'info',
            'Approved' => 'success',
            'Paid' => 'primary',
            default => 'secondary'
        };
    }

    /**
     * Check if payroll sheet can be edited
     */
    public function canEdit(): bool
    {
        return in_array($this->status, ['Draft']);
    }

    /**
     * Check if payroll sheet can be verified
     */
    public function canVerify(): bool
    {
        return $this->status === 'Draft';
    }

    /**
     * Check if payroll sheet can be approved
     */
    public function canApprove(): bool
    {
        return $this->status === 'Verified';
    }

    /**
     * Check if payroll sheet can be marked as paid
     */
    public function canMarkPaid(): bool
    {
        return $this->status === 'Approved';
    }

    public function canReturnToDraft(): bool
    {
        return $this->status === 'Verified';
    }

    public function canBackToVerify(): bool
    {
        return in_array($this->status, ['Approved', 'Onhold'], true);
    }

    /**
     * Get formatted gross pay
     */
    public function getFormattedGrossPay(): string
    {
        return number_format($this->gross_pay, 2);
    }

    /**
     * Get formatted net pay
     */
    public function getFormattedNetPay(): string
    {
        return number_format($this->net_pay, 2);
    }

    /**
     * Get formatted total deductions
     */
    public function getFormattedTotalDeductions(): string
    {
        return number_format($this->total_deductions, 2);
    }

    /**
     * Calculate total benefits (non-taxable allowances)
     */
    public function getTotalBenefits(): float
    {
        // This would be calculated from employee_benefits table
        // For now, return 0 as placeholder
        return 0.00;
    }

    /**
     * Get next allowed statuses
     */
    public function getNextAllowedStatuses(): array
    {
        return match($this->status) {
            'Draft' => ['Verified'],
            'Verified' => ['Approved', 'Draft'],
            'Approved' => ['Paid', 'Verified'],
            'Paid' => [],
            default => []
        };
    }

    /**
     * Get status description
     */
    public function getStatusDescription(): string
    {
        return match($this->status) {
            'Draft' => 'Payroll sheet is being prepared and can be edited',
            'Verified' => 'Payroll sheet has been verified by HR',
            'Approved' => 'Payroll sheet has been approved and ready for payment',
            'Paid' => 'Employee has been paid for this period',
            default => 'Unknown status'
        };
    }

    /**
     * Calculate overtime pay based on work entries
     */
    public function calculateOvertimePay(float $hourlyRate, array $workEntries): float
    {
        $totalOvertimeHours = 0;
        
        foreach ($workEntries as $entry) {
            $totalOvertimeHours += $entry['calculated_overtime_hours'] ?? 0;
        }
        
        return $totalOvertimeHours * $hourlyRate;
    }

    /**
     * Calculate pension contributions
     */
    public function calculatePensionContributions(float $basicSalary, array $pensionRule): array
    {
        $employeeRate = $pensionRule['employee_contribution_rate'] ?? 7.00;
        $employerRate = $pensionRule['employer_contribution_rate'] ?? 11.00;
        
        $employeeAmount = ($basicSalary * $employeeRate) / 100;
        $employerAmount = ($basicSalary * $employerRate) / 100;
        
        return [
            'employee_rate' => $employeeRate,
            'employer_rate' => $employerRate,
            'employee_amount' => $employeeAmount,
            'employer_amount' => $employerAmount,
        ];
    }

    /**
     * Calculate provident fund contributions
     */
    public function calculateProvidentFundContributions(float $basicSalary, array $providentFundPlan): array
    {
        $employeeSharePercent = $providentFundPlan['employee_share_percent'] ?? 7.00;
        $employerSharePercent = $providentFundPlan['employer_share_percent'] ?? 7.00;
        
        $employeeAmount = ($basicSalary * $employeeSharePercent) / 100;
        $employerAmount = ($basicSalary * $employerSharePercent) / 100;
        $totalDeposited = $employeeAmount + $employerAmount;
        
        return [
            'employee_share_percent' => $employeeSharePercent,
            'employer_share_percent' => $employerSharePercent,
            'employee_share_amount' => $employeeAmount,
            'employer_share_amount' => $employerAmount,
            'total_deposited' => $totalDeposited,
        ];
    }
}
