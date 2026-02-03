<?php

namespace App\Modules\Loans\Services;

use Config\Database;

class LoanPolicyService
{
    /**
     * Check initial eligibility for creating or updating a loan.
     *
     * @param int|null $loanId Existing loan ID when editing, null when creating
     * @param array    $data   Loan form data
     *
     * @return array{isEligible: bool, errors: array<int,string>}
     */
    public function checkInitialEligibility(?int $loanId, array $data): array
    {
        $errors = [];

        $employeeId     = (int) ($data['employee_id'] ?? 0);
        $loanType       = $data['loan_type'] ?? null;
        $principal      = (float) ($data['principal_amount'] ?? 0);
        $installments   = (int) ($data['total_installments'] ?? 0);
        $monthlyPayment = (float) ($data['monthly_payment'] ?? 0);
        $startDate      = $data['start_date'] ?? date('Y-m-d');

        if ($employeeId <= 0) {
            $errors[] = 'Employee is required.';
        }

        if (! $loanType) {
            $errors[] = 'Loan type is required.';
        }

        if ($principal <= 0) {
            $errors[] = 'Principal amount must be greater than zero.';
        }

        if ($installments <= 0) {
            $errors[] = 'Total installments must be greater than zero.';
        }

        if (! empty($errors)) {
            return [
                'isEligible' => false,
                'errors'     => $errors,
            ];
        }

        $db = Database::connect();

        // Load loan policy for this type
        $policy = $db->table('loan_policies')
            ->where('loan_type', $loanType)
            ->get()
            ->getRowArray();

        if (! $policy) {
            $errors[] = 'Loan policy is not configured for this loan type.';

            return [
                'isEligible' => false,
                'errors'     => $errors,
            ];
        }

        // Load employee data
        $employee = $db->table('employees')
            ->where('id', $employeeId)
            ->get()
            ->getRowArray();

        if (! $employee) {
            $errors[] = 'Employee record not found.';

            return [
                'isEligible' => false,
                'errors'     => $errors,
            ];
        }

        $basicSalary = (float) ($employee['basic_salary'] ?? 0);
        $hireDate    = $employee['hire_date'] ?? null;

        // Service months check
        if (! empty($policy['min_service_months'])) {
            $monthsOfService = 0;

            if ($hireDate) {
                try {
                    $start = new \DateTime($hireDate);
                    $end   = new \DateTime($startDate);
                    $diff  = $start->diff($end);
                    $monthsOfService = ($diff->y * 12) + $diff->m;

                    // Count partial month as full month
                    if ($diff->d > 0) {
                        $monthsOfService++;
                    }
                } catch (\Exception $e) {
                    $monthsOfService = 0;
                }
            }

            if ($monthsOfService < (int) $policy['min_service_months']) {
                $errors[] = 'Employee does not meet the minimum service months requirement for this loan type.';
            }
        }

        // Principal amount checks
        if (! empty($policy['min_principal_amount']) && $principal < (float) $policy['min_principal_amount']) {
            $errors[] = 'Requested principal amount is below the minimum allowed for this loan type.';
        }

        if (! empty($policy['max_principal_amount']) && $principal > (float) $policy['max_principal_amount']) {
            $errors[] = 'Requested principal amount exceeds the maximum allowed for this loan type.';
        }

        if (! empty($policy['max_principal_salary_multiplier']) && $basicSalary > 0) {
            $maxBySalary = $basicSalary * (float) $policy['max_principal_salary_multiplier'];
            if ($principal > $maxBySalary) {
                $errors[] = 'Requested principal amount exceeds the allowed multiple of basic salary for this loan type.';
            }
        }

        // Repayment period check
        if (! empty($policy['max_repayment_months']) && $installments > (int) $policy['max_repayment_months']) {
            $errors[] = 'Repayment period exceeds the maximum allowed number of months for this loan type.';
        }

        // Monthly deduction check (new loan portion only)
        if (! empty($policy['max_monthly_deduction_percent_of_salary']) && $basicSalary > 0 && $monthlyPayment > 0) {
            $maxDeduction = $basicSalary * ((float) $policy['max_monthly_deduction_percent_of_salary'] / 100.0);
            if ($monthlyPayment > $maxDeduction) {
                $errors[] = 'Monthly payment exceeds the allowed percentage of basic salary for this loan type.';
            }
        }

        // Active loans count check
        if (! empty($policy['max_active_loans'])) {
            $builder = $db->table('loans')
                ->where('employee_id', $employeeId)
                ->where('loan_type', $loanType)
                ->where('status', 'Active');

            if ($loanId) {
                $builder->where('id <>', $loanId);
            }

            $activeCount = $builder->countAllResults();

            if ($activeCount >= (int) $policy['max_active_loans']) {
                $errors[] = 'Employee already has the maximum number of active loans for this loan type.';
            }
        }

        return [
            'isEligible' => empty($errors),
            'errors'     => $errors,
        ];
    }
}
