<?php

namespace App\Modules\Payroll\Models;

use App\Modules\Payroll\Entities\PayrollSheet;
use CodeIgniter\Model;

class PayrollSheetsModel extends Model
{
    protected $table          = 'payroll_sheets';
    protected $primaryKey     = 'id';
    protected $returnType     = PayrollSheet::class;
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'hash_id',
        'payroll_period_id',
        'employee_id',
        'basic_salary',
        'absence_days',
        'absence_deduction',
        'overtime_pay',
        'gross_pay',
        'pension_rule_code',
        'pension_employee_rate',
        'pension_employer_rate',
        'pension_employee_amount',
        'pension_employer_amount',
        'provident_fund_plan_code',
        'provident_fund_employee_share_percent',
        'provident_fund_employer_share_percent',
        'provident_fund_employee_share_amount',
        'provident_fund_employer_share_amount',
        'provident_fund_total_deposited',
        'income_tax',
        'cost_sharing',
        'life_insurance',
        'medical_excess_deduction',
        'labour_union',
        'penalty',
        'staff_loan_short_term',
        'staff_loan_long_term',
        'telephone_excess_deduction',
        'provident_fund_bank_balance_deduction',
        'other_deductions',
        'total_deductions',
        'net_pay',
        'taxable_income',
        'taxable_income_with_provident_fund',
        'income_tax_with_provident_fund',
        'status',
        'prepared_by',
        'verified_by',
        'approved_by',
        'prepared_at',
        'verified_at',
        'approved_at',
    ];

    protected $validationRules = [
        'payroll_period_id' => 'required|integer',
        'employee_id' => 'required|integer',
        'basic_salary' => 'required|decimal',
        'status' => 'required|in_list[Draft,Verified,Approved,Paid]',
        'prepared_by' => 'required|integer',
    ];

    protected $validationMessages = [
        'payroll_period_id' => [
            'required' => 'Payroll period is required',
            'integer' => 'Invalid payroll period'
        ],
        'employee_id' => [
            'required' => 'Employee is required',
            'integer' => 'Invalid employee'
        ],
        'basic_salary' => [
            'required' => 'Basic salary is required',
            'decimal' => 'Basic salary must be a valid amount'
        ],
        'status' => [
            'required' => 'Status is required',
            'in_list' => 'Status must be one of: Draft, Verified, Approved, Paid'
        ],
        'prepared_by' => [
            'required' => 'Prepared by is required',
            'integer' => 'Invalid user'
        ]
    ];

    protected $allowCallbacks = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    protected $beforeInsert = ['generateHashId', 'setPreparedAt'];
    protected $beforeUpdate = ['validateStatusTransition'];

    /**
     * Generate hash ID before insert
     */
    protected function generateHashId(array $data)
    {
        if (!isset($data['data']['hash_id'])) {
            $data['data']['hash_id'] = $this->generateUniqueHashId();
        }
        return $data;
    }

    /**
     * Set prepared_at timestamp before insert
     */
    protected function setPreparedAt(array $data)
    {
        if (!isset($data['data']['prepared_at'])) {
            $data['data']['prepared_at'] = date('Y-m-d H:i:s');
        }
        return $data;
    }

    /**
     * Generate unique hash ID
     */
    private function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(16));
        } while ($this->where('hash_id', $hashId)->first());

        return $hashId;
    }

    /**
     * Validate status transitions before update
     */
    protected function validateStatusTransition(array $data)
    {
        if (isset($data['data']['status']) && isset($data['id'])) {
            $current = $this->find($data['id'][0]);
            if ($current) {
                $currentStatus = $current->status;
                $newStatus = $data['data']['status'];
                
                $allowedTransitions = [
                    'Draft' => ['Verified'],
                    'Verified' => ['Approved', 'Draft'],
                    'Approved' => ['Paid'],
                    'Paid' => []
                ];
                
                if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [])) {
                    throw new \InvalidArgumentException("Cannot change status from {$currentStatus} to {$newStatus}");
                }

                // Set appropriate timestamp fields
                if ($newStatus === 'Verified' && !isset($data['data']['verified_at'])) {
                    $data['data']['verified_at'] = date('Y-m-d H:i:s');
                    $data['data']['verified_by'] = auth()->id();
                } elseif ($newStatus === 'Approved' && !isset($data['data']['approved_at'])) {
                    $data['data']['approved_at'] = date('Y-m-d H:i:s');
                    $data['data']['approved_by'] = auth()->id();
                }
            }
        }
        return $data;
    }

    /**
     * Find payroll sheet by hash ID
     */
    public function findByHashId(string $hashId): ?PayrollSheet
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Get payroll sheets for a specific period
     */
    public function getByPeriod(int $periodId): array
    {
        return $this->where('payroll_period_id', $periodId)
                   ->orderBy('employee_id', 'ASC')
                   ->findAll();
    }

    /**
     * Get payroll sheets for a specific employee
     */
    public function getByEmployee(int $employeeId, int $limit = 12): array
    {
        return $this->where('employee_id', $employeeId)
                   ->orderBy('created_at', 'DESC')
                   ->limit($limit)
                   ->findAll();
    }

    /**
     * Check if payroll sheet exists for employee in period
     */
    public function existsForEmployeeInPeriod(int $employeeId, int $periodId): bool
    {
        return $this->where('employee_id', $employeeId)
                   ->where('payroll_period_id', $periodId)
                   ->countAllResults() > 0;
    }

    /**
     * Get payroll sheets with employee and period details
     */
    public function getWithDetails(int $periodId): array
    {
        return $this->select('payroll_sheets.*, 
                              employees.employee_code, employees.father_name, employees.grand_father_name, 
                              users.first_name, users.last_name,
                              branches.branch_name,
                              departments.title as department_name')
                   ->join('employees', 'employees.id = payroll_sheets.employee_id')
                   ->join('users', 'users.id = employees.user_id', 'left')
                   ->join('branches', 'branches.id = employees.branch_id', 'left')
                   ->join('departments', 'departments.id = employees.department_id', 'left')
                   ->where('payroll_sheets.payroll_period_id', $periodId)
                   ->orderBy('branches.branch_name', 'ASC')
                   ->orderBy('employees.employee_code', 'ASC')
                   ->findAll();
    }

    /**
     * Get statistics for a period
     */
    public function getPeriodStatistics(int $periodId): array
    {
        $sheets = $this->where('payroll_period_id', $periodId)->findAll();
        
        $stats = [
            'total_employees' => count($sheets),
            'total_gross_pay' => 0,
            'total_deductions' => 0,
            'total_net_pay' => 0,
            'status_counts' => [
                'Draft' => 0,
                'Verified' => 0,
                'Approved' => 0,
                'Paid' => 0
            ]
        ];

        foreach ($sheets as $sheet) {
            $stats['total_gross_pay'] += $sheet->gross_pay;
            $stats['total_deductions'] += $sheet->total_deductions;
            $stats['total_net_pay'] += $sheet->net_pay;
            $stats['status_counts'][$sheet->status]++;
        }

        return $stats;
    }

    /**
     * Bulk update status for multiple sheets
     */
    public function bulkUpdateStatus(array $sheetIds, string $newStatus, int $userId): bool
    {
        $allowedStatuses = ['Draft', 'Verified', 'Approved', 'Paid'];
        
        if (!in_array($newStatus, $allowedStatuses)) {
            throw new \InvalidArgumentException("Invalid status: {$newStatus}");
        }

        $updateData = ['status' => $newStatus];
        
        // Set appropriate timestamp and user fields
        if ($newStatus === 'Verified') {
            $updateData['verified_at'] = date('Y-m-d H:i:s');
            $updateData['verified_by'] = $userId;
        } elseif ($newStatus === 'Approved') {
            $updateData['approved_at'] = date('Y-m-d H:i:s');
            $updateData['approved_by'] = $userId;
        }

        return $this->whereIn('id', $sheetIds)->set($updateData)->update();
    }

    /**
     * Delete payroll sheets for a period
     */
    public function deleteByPeriod(int $periodId): bool
    {
        return $this->where('payroll_period_id', $periodId)->delete();
    }

    /**
     * Get filtered payroll sheets with pagination
     */
    public function getFilteredSheets(array $filters = [], int $perPage = 20): array
    {
        $builder = $this->builder()
                       ->select('payroll_sheets.*, employees.employee_code, employees.father_name, employees.grand_father_name, users.first_name, users.last_name, payroll_periods.period_name')
                       ->join('employees', 'employees.id = payroll_sheets.employee_id')
                       ->join('users', 'users.id = employees.user_id', 'left')
                       ->join('payroll_periods', 'payroll_periods.id = payroll_sheets.payroll_period_id');

        if (!empty($filters['period_id'])) {
            $builder->where('payroll_sheets.payroll_period_id', $filters['period_id']);
        }

        if (!empty($filters['status'])) {
            $builder->where('payroll_sheets.status', $filters['status']);
        }

        if (!empty($filters['employee_search'])) {
            $builder->groupStart()
                   ->like('employees.employee_code', $filters['employee_search'])
                   ->orLike('employees.father_name', $filters['employee_search'])
                   ->orLike('employees.grand_father_name', $filters['employee_search'])
                   ->orLike('users.first_name', $filters['employee_search'])
                   ->orLike('users.last_name', $filters['employee_search'])
                   ->groupEnd();
        }

        $total = $builder->countAllResults(false);
        $sheets = $builder->orderBy('employees.employee_code', 'ASC')
                         ->paginate($perPage);

        return [
            'sheets' => $sheets,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $this->pager->getCurrentPage(),
            'total_pages' => $this->pager->getPageCount()
        ];
    }
}
