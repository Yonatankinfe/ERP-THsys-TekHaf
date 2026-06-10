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
        'expected_working_days',
        'actual_working_days',
        'overtime_pay',
        'commission_and_incentive',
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
        'status' => 'required|in_list[Draft,Onhold,Verified,Approved,Paid]',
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
            'in_list' => 'Status must be one of: Draft, Onhold, Verified, Approved, Paid'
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
                    'Draft' => ['Verified', 'Onhold'],
                    'Onhold' => ['Draft', 'Verified'],
                    'Verified' => ['Approved', 'Draft'],
                    'Approved' => ['Paid', 'Verified'],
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
                } elseif ($currentStatus === 'Approved' && $newStatus === 'Verified') {
                    $data['data']['approved_at'] = null;
                    $data['data']['approved_by'] = null;
                } elseif ($currentStatus === 'Verified' && $newStatus === 'Draft') {
                    $data['data']['verified_at'] = null;
                    $data['data']['verified_by'] = null;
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

    public function getEmployeeHistoryWithPeriod(int $employeeId, int $limit = 24): array
    {
        return $this->db->table('payroll_sheets ps')
            ->select('ps.id, ps.hash_id, ps.basic_salary, ps.overtime_pay, ps.commission_and_incentive, ps.gross_pay, ps.taxable_income, ps.income_tax, ps.pension_employee_amount, ps.other_deductions, ps.total_deductions, ps.net_pay, ps.status, ps.created_at, pp.period_name, pp.start_date, pp.end_date')
            ->join('payroll_periods pp', 'pp.id = ps.payroll_period_id')
            ->where('ps.employee_id', $employeeId)
            ->orderBy('pp.start_date', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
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
    public function getWithDetails(int $periodId, ?int $branchId = null): array
    {
        $builder = $this->select('payroll_sheets.*, 
                              employees.hash_id as employee_hash_id,
                              employees.employee_code, employees.tin_number, employees.hire_date as employment_date, employees.grand_father_name, 
                              employees.branch_id,
                              employees.place_of_assignment,
                              users.first_name, users.last_name,
                              COALESCE(branches.branch_name, employees.place_of_assignment) as branch_name,
                              departments.title as department_name')
                   ->join('employees', 'employees.id = payroll_sheets.employee_id')
                   ->join('users', 'users.id = employees.user_id', 'left')
                   ->join('branches', 'branches.id = employees.branch_id', 'left')
                   ->join('departments', 'departments.id = employees.department_id', 'left')
                   ->where('payroll_sheets.payroll_period_id', $periodId)
                   ->orderBy('branches.branch_name', 'ASC')
                   ->orderBy('employees.employee_code', 'ASC');

        if ($branchId !== null && $branchId > 0) {
            $builder->where('employees.branch_id', $branchId);
        }

        return $builder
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
                'Onhold' => 0,
                'Verified' => 0,
                'Approved' => 0,
                'Paid' => 0
            ]
        ];

        foreach ($sheets as $sheet) {
            $stats['total_gross_pay'] += $sheet->gross_pay;
            $stats['total_deductions'] += $sheet->total_deductions;
            $stats['total_net_pay'] += $sheet->net_pay;

            $status = trim((string) ($sheet->status ?? ''));
            if ($status === '') {
                $status = 'Draft';
            }
            if (! array_key_exists($status, $stats['status_counts'])) {
                $stats['status_counts'][$status] = 0;
            }
            $stats['status_counts'][$status]++;
        }

        return $stats;
    }

    /**
     * Bulk update status for multiple sheets
     */
    public function bulkUpdateStatus(array $sheetIds, string $newStatus, int $userId): bool
    {
        $allowedStatuses = ['Draft', 'Onhold', 'Verified', 'Approved', 'Paid'];
        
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
     * Get detailed payroll sheets for export/print with employee, branch, department and signature info.
     */
    public function getSheetsForExport(int $periodId, array $branchIds = []): array
    {
        $builder = $this->db->table('payroll_sheets ps');

        $builder->select('ps.*, 
            u.first_name, u.last_name as father_name, e.grand_father_name,
            e.tin_number, e.hire_date as employment_date, e.terminated_date, e.pension_id_number, e.branch_id,
            br.branch_name,
            d.title as department_name,
            p.title as position_name,
            prepared.first_name as prepared_by_name, prepared.last_name as prepared_by_lastname,
            verified.first_name as verified_by_name, verified.last_name as verified_by_lastname,
            approved.first_name as approved_by_name, approved.last_name as approved_by_lastname')
            ->join('employees e', 'e.id = ps.employee_id', 'left')
            ->join('users u', 'u.id = e.user_id', 'left')
            ->join('branches br', 'br.id = e.branch_id', 'left')
            ->join('departments d', 'd.id = e.department_id', 'left')
            ->join('(SELECT employee_id, MAX(id) AS latest_ep_id FROM employee_positions GROUP BY employee_id) AS lep', 'lep.employee_id = e.id', 'left', false)
            ->join('employee_positions ep', 'ep.id = lep.latest_ep_id', 'left', false)
            ->join('positions p', 'p.id = ep.position_id', 'left', false)
            ->join('users prepared', 'prepared.id = ps.prepared_by', 'left')
            ->join('users verified', 'verified.id = ps.verified_by', 'left')
            ->join('users approved', 'approved.id = ps.approved_by', 'left')
            ->where('ps.payroll_period_id', $periodId)
            ->where('ps.status !=', 'Onhold');

        if (! empty($branchIds) && ! in_array('all', $branchIds, true)) {
            $builder->whereIn('e.branch_id', $branchIds);
        }

        return $builder->orderBy('br.branch_name, d.title, u.first_name')->get()->getResult();
    }

    /**
     * Get active bank accounts for a set of employees.
     */
    public function getEmployeeBanksForEmployees(array $employeeIds): array
    {
        if (empty($employeeIds)) {
            return [];
        }

        // Prefer primary accounts; if an employee has no primary account, fall back to the most recent active one.
        $primaryRows = $this->db->table('employee_bank eb')
            ->select('eb.employee_id, eb.account_number, eb.is_primary, COALESCE(b.name, b.bank_name) as bank_name, COALESCE(b.name, b.bank_name) as name, b.id as bank_id')
            ->join('banks b', 'b.id = eb.bank_id')
            ->whereIn('eb.employee_id', $employeeIds)
            ->where('eb.deleted_at IS NULL')
            ->where('eb.status', 'Active')
            ->where('eb.is_primary', 1)
            ->get()
            ->getResult();

        $preferred = [];
        foreach ($primaryRows as $row) {
            $preferred[(int) $row->employee_id] = $row;
        }

        $missingIds = [];
        foreach ($employeeIds as $employeeId) {
            $employeeId = (int) $employeeId;
            if (! isset($preferred[$employeeId])) {
                $missingIds[] = $employeeId;
            }
        }

        if (! empty($missingIds)) {
            $fallbackRows = $this->db->table('employee_bank eb')
                ->select('eb.employee_id, eb.account_number, eb.is_primary, COALESCE(b.name, b.bank_name) as bank_name, COALESCE(b.name, b.bank_name) as name, b.id as bank_id')
                ->join('banks b', 'b.id = eb.bank_id')
                ->whereIn('eb.employee_id', $missingIds)
                ->where('eb.deleted_at IS NULL')
                ->where('eb.status', 'Active')
                ->orderBy('eb.employee_id', 'ASC')
                ->orderBy('eb.id', 'DESC')
                ->get()
                ->getResult();

            foreach ($fallbackRows as $row) {
                $employeeId = (int) $row->employee_id;
                if (! isset($preferred[$employeeId])) {
                    $preferred[$employeeId] = $row;
                }
            }
        }

        // Return rows as a list (exporter will map by employee_id).
        return array_values($preferred);
    }

    /**
     * Get the company payment bank configuration.
     */
    public function getCompanyPaymentBank()
    {
        return $this->db->table('company_informations c')
            ->select("c.payment_bank_id, COALESCE(b.name, b.bank_name) as payment_bank_name")
            ->join('banks b', 'b.id = c.payment_bank_id', 'left')
            ->get()
            ->getRow();
    }

    public function getBenefitSnapshotsForSheets(array $sheetIds): array
    {
        if (empty($sheetIds)) {
            return [];
        }

        return $this->db->table('payroll_sheet_benefits psb')
            ->select('psb.payroll_sheet_id, psb.employee_id, psb.benefit_name, psb.amount, psb.is_taxable')
            ->whereIn('psb.payroll_sheet_id', $sheetIds)
            ->orderBy('psb.benefit_name', 'ASC')
            ->get()
            ->getResult();
    }

    public function getBenefitTypeNamesFromSnapshots(array $sheetIds): array
    {
        if (empty($sheetIds)) {
            return [];
        }

        $rows = $this->db->table('payroll_sheet_benefits psb')
            ->select('psb.benefit_name')
            ->whereIn('psb.payroll_sheet_id', $sheetIds)
            ->groupBy('psb.benefit_name')
            ->orderBy('psb.benefit_name', 'ASC')
            ->get()
            ->getResultArray();

        return array_column($rows, 'benefit_name');
    }

    public function getDeductionSnapshotsForSheets(array $sheetIds): array
    {
        if (empty($sheetIds)) {
            return [];
        }

        return $this->db->table('payroll_sheet_deductions psd')
            ->select('psd.payroll_sheet_id, psd.employee_id, psd.deduction_name, psd.amount')
            ->whereIn('psd.payroll_sheet_id', $sheetIds)
            ->orderBy('psd.deduction_name', 'ASC')
            ->get()
            ->getResult();
    }

    public function getDeductionTypeNamesFromSnapshots(array $sheetIds): array
    {
        if (empty($sheetIds)) {
            return [];
        }

        $rows = $this->db->table('payroll_sheet_deductions psd')
            ->select('psd.deduction_name')
            ->whereIn('psd.payroll_sheet_id', $sheetIds)
            ->groupBy('psd.deduction_name')
            ->orderBy('psd.deduction_name', 'ASC')
            ->get()
            ->getResultArray();

        return array_column($rows, 'deduction_name');
    }

    /**
     * Get active benefits for employees within a period range.
     */
    public function getBenefitsForEmployeesInPeriod(array $employeeIds, string $startDate, string $endDate, ?string $reportType = null): array
    {
        if (empty($employeeIds)) {
            return [];
        }

        $builder = $this->db->table('employee_benefits eb')
            ->select(
                "eb.employee_id,
                bt.name as benefit_name,
                CASE
                    WHEN LOWER(TRIM(COALESCE(bt.calculation_method, ''))) = 'percentage' THEN
                        CASE
                            WHEN LOWER(TRIM(COALESCE(NULLIF(bt.percentage_base, ''), 'basic_salary'))) IN ('basic_salary', 'n/a', 'na') THEN
                                (COALESCE(e.basic_salary, 0) * COALESCE(bt.percentage_rate, 0)) / 100
                            ELSE 0
                        END
                    ELSE COALESCE(NULLIF(eb.amount, 0), bt.default_amount)
                END as amount,
                bt.is_taxable,
                bt.calculation_method,
                bt.percentage_rate,
                bt.percentage_base,
                bt.default_amount"
            )
            ->join('benefit_types bt', 'bt.id = eb.benefit_type_id')
            ->join('employees e', 'e.id = eb.employee_id', 'left')
            ->whereIn('eb.employee_id', $employeeIds)
            ->where('eb.status', 'Active')
            ->where('eb.deleted_at IS NULL')
            ->where('eb.effective_date <=', $endDate)
            ->groupStart()
                ->where('eb.end_date >=', $startDate)
                ->orWhere('eb.end_date IS NULL')
            ->groupEnd();

        if ($reportType !== null) {
            $builder->where("EXISTS (
                SELECT 1 FROM benefit_group_items bgi 
                JOIN benefits b ON b.id = bgi.benefit_id 
                WHERE bgi.benefit_type_id = bt.id 
                AND FIND_IN_SET('{$reportType}', b.include_in) > 0
            )");
        }

        return $builder->get()->getResult();
    }

    /**
     * Get active deductions for employees within a period range.
     */
    public function getDeductionsForEmployeesInPeriod(array $employeeIds, string $startDate, string $endDate): array
    {
        if (empty($employeeIds)) {
            return [];
        }

        return $this->db->table('employee_deductions ed')
            ->select('ed.employee_id, dt.name as deduction_name, dt.calculation_method, dt.rate, dt.fixed_amount')
            ->join('deduction_types dt', 'dt.id = ed.deduction_type_id')
            ->whereIn('ed.employee_id', $employeeIds)
            ->where('ed.status', 'Active')
            ->where('ed.deleted_at IS NULL')
            ->where('ed.effective_date <=', $endDate)
            ->groupStart()
                ->where('ed.end_date >=', $startDate)
                ->orWhere('ed.end_date IS NULL')
            ->groupEnd()
            ->get()
            ->getResult();
    }

    public function getBenefitDefaultsForEmployeesInPeriod(array $employeeIds, string $startDate, string $endDate): array
    {
        if (empty($employeeIds)) {
            return [];
        }

        return $this->db->table('employee_benefits eb')
            ->select('eb.employee_id, bt.name as benefit_name, bt.default_amount, bt.is_taxable')
            ->join('benefit_types bt', 'bt.id = eb.benefit_type_id')
            ->whereIn('eb.employee_id', $employeeIds)
            ->where('eb.status', 'Active')
             ->where('deleted_at IS NULL')
            ->where('eb.effective_date <=', $endDate)
            ->groupStart()
                ->where('eb.end_date >=', $startDate)
                ->orWhere('eb.end_date IS NULL')
            ->groupEnd()
            ->get()
            ->getResult();
    }

    public function getBenefitTypesForEmployeesInPeriod(array $employeeIds, string $startDate, string $endDate, ?string $reportType = null): array
    {
        if (empty($employeeIds)) {
            return [];
        }

        $builder = $this->db->table('employee_benefits eb')
            ->select('bt.name as benefit_name')
            ->join('benefit_types bt', 'bt.id = eb.benefit_type_id')
            ->whereIn('eb.employee_id', $employeeIds)
            ->where('eb.status', 'Active')
             ->where('eb.deleted_at IS NULL')
            ->where('eb.effective_date <=', $endDate)
            ->groupStart()
                ->where('eb.end_date >=', $startDate)
                ->orWhere('eb.end_date IS NULL')
            ->groupEnd();

        if ($reportType !== null) {
            $builder->where("EXISTS (
                SELECT 1 FROM benefit_group_items bgi 
                JOIN benefits b ON b.id = bgi.benefit_id 
                WHERE bgi.benefit_type_id = bt.id 
                AND FIND_IN_SET('{$reportType}', b.include_in) > 0
            )");
        }

        $rows = $builder->groupBy('bt.name')
            ->get()
            ->getResultArray();

        return array_column($rows, 'benefit_name');
    }

    public function getDeductionTypesForEmployeesInPeriod(array $employeeIds, string $startDate, string $endDate): array
    {
        if (empty($employeeIds)) {
            return [];
        }

        $rows = $this->db->table('employee_deductions ed')
            ->select('dt.name as deduction_name')
            ->join('deduction_types dt', 'dt.id = ed.deduction_type_id')
            ->whereIn('ed.employee_id', $employeeIds)
            ->where('ed.status', 'Active')
            ->where('ed.deleted_at IS NULL')
            ->where('ed.effective_date <=', $endDate)
            ->groupStart()
                ->where('ed.end_date >=', $startDate)
                ->orWhere('ed.end_date IS NULL')
            ->groupEnd()
            ->groupBy('dt.name')
            ->get()
            ->getResultArray();

        return array_column($rows, 'deduction_name');
    }

    /**
     * Get filtered payroll sheets with pagination
     */
    public function getFilteredSheets(array $filters = [], int $perPage = 20): array
    {
        $builder = $this
            ->select('payroll_sheets.*, employees.employee_code, employees.grand_father_name, users.first_name, users.last_name, payroll_periods.period_name')
            ->join('employees', 'employees.id = payroll_sheets.employee_id')
            ->join('users', 'users.id = employees.user_id', 'left')
            ->join('payroll_periods', 'payroll_periods.id = payroll_sheets.payroll_period_id');

        if (! empty($filters['period_id'])) {
            $builder->where('payroll_sheets.payroll_period_id', $filters['period_id']);
        }

        if (! empty($filters['status'])) {
            $builder->where('payroll_sheets.status', $filters['status']);
        }

        if (! empty($filters['employee_search'])) {
            $builder->groupStart()
                ->like('employees.employee_code', $filters['employee_search'])
                ->orLike('employees.grand_father_name', $filters['employee_search'])
                ->orLike('users.first_name', $filters['employee_search'])
                ->orLike('users.last_name', $filters['employee_search'])
                ->groupEnd();
        }

        $total  = $builder->countAllResults(false);
        $sheets = $builder->orderBy('employees.employee_code', 'ASC')->paginate($perPage);

        return [
            'sheets' => $sheets,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $this->pager->getCurrentPage(),
            'total_pages' => $this->pager->getPageCount()
        ];
    }

    public function getSheetWithPeriodForEmployeeCoveringDate(int $employeeId, string $date): ?array
    {
        return $this->db->table('payroll_sheets')
            ->select('payroll_sheets.*, payroll_periods.period_name, payroll_periods.start_date, payroll_periods.end_date')
            ->join('payroll_periods', 'payroll_periods.id = payroll_sheets.payroll_period_id')
            ->where('payroll_sheets.employee_id', $employeeId)
            ->where('payroll_periods.start_date <=', $date)
            ->where('payroll_periods.end_date >=', $date)
            ->orderBy('payroll_periods.end_date', 'DESC')
            ->orderBy('payroll_sheets.created_at', 'DESC')
            ->get()
            ->getRowArray();
    }

    public function getLatestSheetWithPeriodForEmployeeEndingBeforeOrOnDate(int $employeeId, string $date): ?array
    {
        return $this->db->table('payroll_sheets')
            ->select('payroll_sheets.*, payroll_periods.period_name, payroll_periods.start_date, payroll_periods.end_date')
            ->join('payroll_periods', 'payroll_periods.id = payroll_sheets.payroll_period_id')
            ->where('payroll_sheets.employee_id', $employeeId)
            ->where('payroll_periods.end_date <=', $date)
            ->orderBy('payroll_periods.end_date', 'DESC')
            ->orderBy('payroll_sheets.created_at', 'DESC')
            ->get()
            ->getRowArray();
    }

    public function getLatestSheetWithPeriodForEmployee(int $employeeId): ?array
    {
        return $this->db->table('payroll_sheets')
            ->select('payroll_sheets.*, payroll_periods.period_name, payroll_periods.start_date, payroll_periods.end_date')
            ->join('payroll_periods', 'payroll_periods.id = payroll_sheets.payroll_period_id')
            ->where('payroll_sheets.employee_id', $employeeId)
            ->orderBy('payroll_sheets.created_at', 'DESC')
            ->get()
            ->getRowArray();
    }

    public function getPaidSheetsWithPeriodForEmployee(int $employeeId): array
    {
        return $this->db->table('payroll_sheets')
            ->select('payroll_sheets.*, payroll_periods.period_name, payroll_periods.start_date, payroll_periods.end_date')
            ->join('payroll_periods', 'payroll_periods.id = payroll_sheets.payroll_period_id')
            ->where('payroll_sheets.employee_id', $employeeId)
            ->where('payroll_sheets.status', 'Paid')
            ->orderBy('payroll_periods.end_date', 'DESC')
            ->orderBy('payroll_sheets.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Count payroll sheets for a specific period
     */
    public function countByPeriod(int $periodId): int
    {
        return (int) $this->where('payroll_period_id', $periodId)->countAllResults();
    }

    /**
     * Count finalized (Approved, Onhold, or Paid) payroll sheets for a period
     */
    public function countFinalizedByPeriod(int $periodId): int
    {
        return (int) $this->where('payroll_period_id', $periodId)
                        ->whereIn('status', ['Approved', 'Onhold', 'Paid'])
                        ->countAllResults();
    }

    /**
     * Get summary analytics for a date range
     */
    public function getAnalyticsSummary(string $startDate, string $endDate): object
    {
        return $this->db->table($this->table . ' ps')
            ->select('COUNT(DISTINCT ps.employee_id) as totalEmployees,
                      SUM(ps.gross_pay) as totalGrossPay,
                      AVG(ps.net_pay) as avgNetPay,
                      SUM(ps.total_deductions) as totalDeductions')
            ->join('payroll_periods pp', 'pp.id = ps.payroll_period_id')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->get()
            ->getRow();
    }

    /**
     * Get branch-wise payroll analytics for a date range
     */
    public function getBranchAnalysis(string $startDate, string $endDate): array
    {
        return $this->db->table($this->table . ' ps')
            ->select('b.branch_name as label,
                      SUM(ps.gross_pay) as totalPay,
                      COUNT(DISTINCT ps.employee_id) as employeeCount')
            ->join('payroll_periods pp', 'pp.id = ps.payroll_period_id')
            ->join('employees e', 'e.id = ps.employee_id')
            ->join('branches b', 'b.id = e.branch_id')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->groupBy('b.id, b.branch_name')
            ->orderBy('totalPay', 'DESC')
            ->get()
            ->getResult();
    }

    /**
     * Get department-wise payroll analytics for a date range
     */
    public function getDepartmentAnalysis(string $startDate, string $endDate): array
    {
        return $this->db->table($this->table . ' ps')
            ->select('d.title as label,
                      SUM(ps.gross_pay) as totalPay,
                      COUNT(DISTINCT ps.employee_id) as employeeCount')
            ->join('payroll_periods pp', 'pp.id = ps.payroll_period_id')
            ->join('employees e', 'e.id = ps.employee_id')
            ->join('departments d', 'd.id = e.department_id')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->groupBy('d.id, d.title')
            ->orderBy('totalPay', 'DESC')
            ->get()
            ->getResult();
    }
}
