<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Modules\Company\Models\CompanyModel;
use App\Modules\Company\Models\CompanyBankModel;
use App\Modules\Payroll\Models\PayrollSheetsModel;
use Psr\Log\LoggerInterface;

class PayrollReportsController extends AdminController
{
    protected $payrollPeriodsModel;
    protected $payrollSheetsModel;
    protected $companyBankModel;
    protected $benefitsModel;
    protected $benefitTypesModel;

    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\PayrollReports\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->payrollPeriodsModel = model($this->modelPrefix . 'PayrollPeriodsModel');
        $this->payrollSheetsModel  = model(PayrollSheetsModel::class);
        $this->companyBankModel    = model(CompanyBankModel::class);
        $this->benefitsModel       = model($this->modelPrefix . 'BenefitsModel');
        $this->benefitTypesModel   = model($this->modelPrefix . 'BenefitTypesModel');
        $this->adminLink  = site_url(ADMIN_AREA . '/payroll/reports/');
    }

    /**
     * Display analytics dashboard
     */
    public function index()
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $defaultEndDate   = date('Y-m-d');
        $defaultStartDate = date('Y-m-d', strtotime('-6 months'));

        return $this->render($this->viewPrefix . 'index', [
            'adminLink'        => $this->adminLink,
            'defaultStartDate' => $defaultStartDate,
            'defaultEndDate'   => $defaultEndDate,
        ]);
    }

    /**
     * Get summary statistics
     */
    public function analyticsSummary()
    {
        if (! auth()->user()->can('payroll.view')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $result = $this->payrollSheetsModel->getAnalyticsSummary($startDate, $endDate);

        return $this->response->setJSON([
            'totalEmployees'   => (int) ($result->totalEmployees ?? 0),
            'totalGrossPay'    => (float) ($result->totalGrossPay ?? 0),
            'avgNetPay'        => (float) ($result->avgNetPay ?? 0),
            'totalDeductions'  => (float) ($result->totalDeductions ?? 0),
        ]);
    }

    /**
     * Get gross pay trend data
     */
    public function analyticsGrossPayTrend()
    {
        if (! auth()->user()->can('payroll.view')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $results = $this->payrollPeriodsModel->getPayTrend($startDate, $endDate);

        return $this->response->setJSON([
            'labels'   => array_column($results, 'label'),
            'grossPay' => array_map('floatval', array_column($results, 'grossPay')),
            'netPay'   => array_map('floatval', array_column($results, 'netPay')),
        ]);
    }

    /**
     * Get branch analysis data
     */
    public function analyticsBranchAnalysis()
    {
        if (! auth()->user()->can('payroll.view')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $results = $this->payrollSheetsModel->getBranchAnalysis($startDate, $endDate);

        return $this->response->setJSON([
            'labels'        => array_column($results, 'label'),
            'data'          => array_map('floatval', array_column($results, 'totalPay')),
            'employeeCount' => array_map('intval', array_column($results, 'employeeCount')),
        ]);
    }

    /**
     * Get department analysis data
     */
    public function analyticsDepartmentAnalysis()
    {
        if (! auth()->user()->can('payroll.view')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $results = $this->payrollSheetsModel->getDepartmentAnalysis($startDate, $endDate);

        return $this->response->setJSON([
            'labels'        => array_column($results, 'label'),
            'data'          => array_map('floatval', array_column($results, 'totalPay')),
            'employeeCount' => array_map('intval', array_column($results, 'employeeCount')),
        ]);
    }

    /**
     * Get benefits analysis data
     */
    public function analyticsBenefitsAnalysis()
    {
        if (! auth()->user()->can('payroll.view')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $db = \Config\Database::connect();

        // Get all active employee benefits with their types
        $benefits = $db->table('employee_benefits eb')
            ->select('eb.employee_id, eb.benefit_type_id, bt.name as benefit_name,
                      bt.calculation_method, bt.percentage_rate, bt.percentage_base, bt.default_amount,
                      e.basic_salary')
            ->join('benefit_types bt', 'bt.id = eb.benefit_type_id')
            ->join('employees e', 'e.id = eb.employee_id')
            ->where('eb.effective_date <=', $endDate)
            ->where('(eb.end_date IS NULL OR eb.end_date >=', $startDate . ')', false)
            ->where('eb.is_active', 1)
            ->where('eb.deleted_at IS NULL')
            ->get()
            ->getResult();

        // Calculate actual benefit amounts
        $benefitTotals  = [];
        $employeeCounts = [];

        foreach ($benefits as $benefit) {
            $benefitAmount = 0;

            if ($benefit->calculation_method === 'Percentage') {
                $percentageRate = $benefit->percentage_rate ?? 0;
                $baseAmount     = $benefit->basic_salary ?? 0;
                $benefitAmount  = ($baseAmount * $percentageRate) / 100;
            } else {
                // Fixed amount
                $benefitAmount = $benefit->default_amount ?? 0;
            }

            if (! isset($benefitTotals[$benefit->benefit_name])) {
                $benefitTotals[$benefit->benefit_name]  = 0;
                $employeeCounts[$benefit->benefit_name] = [];
            }

            $benefitTotals[$benefit->benefit_name] += $benefitAmount;
            $employeeCounts[$benefit->benefit_name][$benefit->employee_id] = true;
        }

        arsort($benefitTotals);

        $labels = [];
        $data   = [];
        $counts = [];

        foreach ($benefitTotals as $name => $total) {
            $labels[] = $name;
            $data[]   = (float) $total;
            $counts[] = count($employeeCounts[$name]);
        }

        return $this->response->setJSON([
            'labels'        => $labels,
            'data'          => $data,
            'employeeCount' => $counts,
        ]);
    }

    /**
     * Get tax analysis data
     */
    public function analyticsTaxAnalysis()
    {
        if (! auth()->user()->can('payroll.view')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $db      = \Config\Database::connect();
        $builder = $db->table('payroll_periods pp')
            ->select('pp.period_name as label,
                      SUM(ps.income_tax) as incomeTax,
                      SUM(ps.pension_employee_amount) as pension')
            ->join('payroll_sheets ps', 'ps.payroll_period_id = pp.id', 'left')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->groupBy('pp.id, pp.period_name, pp.start_date')
            ->orderBy('pp.start_date', 'ASC');

        $results = $builder->get()->getResult();

        return $this->response->setJSON([
            'labels'   => array_column($results, 'label'),
            'incomeTax'=> array_map('floatval', array_column($results, 'incomeTax')),
            'pension'  => array_map('floatval', array_column($results, 'pension')),
        ]);
    }

    /**
     * Get absenteeism analysis data
     */
    public function analyticsAbsenteeismAnalysis()
    {
        if (! auth()->user()->can('payroll.view')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $db      = \Config\Database::connect();
        $builder = $db->table('work_entries we')
            ->select('b.branch_name as label,
                      SUM(we.absent) as totalAbsentDays,
                      COUNT(DISTINCT we.employee_id) as employeeCount')
            ->join('employees e', 'e.id = we.employee_id')
            ->join('branches b', 'b.id = e.branch_id')
            ->where('we.date >=', $startDate)
            ->where('we.date <=', $endDate)
            ->groupBy('b.id, b.branch_name')
            ->orderBy('totalAbsentDays', 'DESC');

        $results = $builder->get()->getResult();

        return $this->response->setJSON([
            'labels'        => array_column($results, 'label'),
            'data'          => array_map('floatval', array_column($results, 'totalAbsentDays')),
            'employeeCount' => array_map('intval', array_column($results, 'employeeCount')),
        ]);
    }

    /**
     * Get overtime analysis data
     */
    public function analyticsOvertimeAnalysis()
    {
        if (! auth()->user()->can('payroll.view')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        log_message('info', "Overtime Analysis - Start Date: {$startDate}, End Date: {$endDate}");

        $db = \Config\Database::connect();

        // Get all payroll periods in the date range
        $periodsQuery = $db->table('payroll_periods pp')
            ->select('pp.id, pp.period_name,
                      DATE_FORMAT(pp.start_date, "%Y-%m") as period,
                      DATE_FORMAT(pp.start_date, "%M %Y") as label,
                      pp.start_date,
                      pp.end_date')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->orderBy('pp.start_date', 'ASC')
            ->get()
            ->getResult();

        log_message('info', "Overtime Analysis - Found " . count($periodsQuery) . " periods");

        $labels        = [];
        $hours         = [];
        $pay           = [];
        $employeeCount = [];

        foreach ($periodsQuery as $period) {
            log_message('info', "Processing Period ID: {$period->id}, Name: {$period->period_name}");

            // Get overtime pay for this period from payroll_sheets
            $payQuery = $db->table('payroll_sheets ps')
                ->select('SUM(ps.overtime_pay) as totalPay,
                          COUNT(DISTINCT CASE WHEN ps.overtime_pay > 0 THEN ps.employee_id END) as employeeCount')
                ->where('ps.payroll_period_id', $period->id)
                ->get()
                ->getRow();

            log_message('info', "Period {$period->id} - Overtime Pay: " . ($payQuery->totalPay ?? 0) . ", Employee Count: " . ($payQuery->employeeCount ?? 0));

            // Get overtime hours for this period from work_entries
            $hoursQuery = $db->table('work_entries we')
                ->select('SUM(COALESCE(we.normal_days_overtime, 0) +
                          COALESCE(we.night_overtime, 0) +
                          COALESCE(we.weekend_overtime, 0) +
                          COALESCE(we.holiday_overtime, 0)) as totalHours')
                ->where('we.date >=', $period->start_date)
                ->where('we.date <=', $period->end_date)
                ->where('we.status', 'Approved')
                ->get()
                ->getRow();

            log_message('info', "Period {$period->id} - Overtime Hours: " . ($hoursQuery->totalHours ?? 0));

            $totalPay   = floatval($payQuery->totalPay ?? 0);
            $totalHours = floatval($hoursQuery->totalHours ?? 0);

            // Only include periods with overtime data
            if ($totalPay > 0 || $totalHours > 0) {
                $labels[]        = $period->label;
                $hours[]         = $totalHours;
                $pay[]           = $totalPay;
                $employeeCount[] = intval($payQuery->employeeCount ?? 0);

                log_message('info', "Period {$period->id} INCLUDED - Hours: {$totalHours}, Pay: {$totalPay}");
            } else {
                log_message('info', "Period {$period->id} SKIPPED - No overtime data");
            }
        }

        $response = [
            'labels'        => $labels,
            'hours'         => $hours,
            'pay'           => $pay,
            'employeeCount' => $employeeCount,
        ];

        log_message('info', "Overtime Analysis - Final Response: " . json_encode($response));

        return $this->response->setJSON($response);
    }

    /**
     * Get salary distribution by ranges (privacy-friendly)
     */
    public function analyticsSalaryDistribution()
    {
        if (! auth()->user()->can('payroll.view')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $db      = \Config\Database::connect();
        $builder = $db->table('payroll_sheets ps')
            ->select('ps.employee_id,
                      AVG(ps.gross_pay) as avgSalary')
            ->join('payroll_periods pp', 'pp.id = ps.payroll_period_id')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->groupBy('ps.employee_id');

        $results = $builder->get()->getResult();

        $ranges = [
            ['min' => 0,      'max' => 5000,      'label' => '0 - 5,000'],
            ['min' => 5000,   'max' => 10000,     'label' => '5,000 - 10,000'],
            ['min' => 10000,  'max' => 15000,     'label' => '10,000 - 15,000'],
            ['min' => 15000,  'max' => 20000,     'label' => '15,000 - 20,000'],
            ['min' => 20000,  'max' => 30000,     'label' => '20,000 - 30,000'],
            ['min' => 30000,  'max' => 40000,     'label' => '30,000 - 40,000'],
            ['min' => 40000,  'max' => 50000,     'label' => '40,000 - 50,000'],
            ['min' => 50000,  'max' => 75000,     'label' => '50,000 - 75,000'],
            ['min' => 75000,  'max' => 100000,    'label' => '75,000 - 100,000'],
            ['min' => 100000, 'max' => PHP_INT_MAX, 'label' => '100,000+'],
        ];

        $distribution = [];
        foreach ($ranges as $range) {
            $distribution[] = [
                'range'       => $range['label'],
                'minValue'    => $range['min'],
                'maxValue'    => $range['max'] === PHP_INT_MAX ? null : $range['max'],
                'count'       => 0,
                'percentage'  => 0,
                'totalSalary' => 0,
                'avgSalary'   => 0,
            ];
        }

        $totalEmployees = count($results);
        foreach ($results as $employee) {
            $salary = (float) $employee->avgSalary;

            foreach ($ranges as $index => $range) {
                if ($salary >= $range['min'] && $salary < $range['max']) {
                    $distribution[$index]['count']++;
                    $distribution[$index]['totalSalary'] += $salary;
                    break;
                }
            }
        }

        foreach ($distribution as &$item) {
            if ($totalEmployees > 0) {
                $item['percentage'] = round(($item['count'] / $totalEmployees) * 100, 1);
            }
            if ($item['count'] > 0) {
                $item['avgSalary'] = round($item['totalSalary'] / $item['count'], 2);
            }
        }

        return $this->response->setJSON([
            'distribution'    => $distribution,
            'totalEmployees'  => $totalEmployees,
        ]);
    }

    /**
     * Print payroll report as a dedicated, print-friendly page (no admin sidebar/header).
     */
    public function print(string $hashId, string $type)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $type = strtolower(trim($type));
        $allowed = [
            'payroll-sheet',
            'bank-summary',
            'branch-summary',
            'income-tax',
            'pension',
            'provident-fund',
            'reconciliation',
        ];

        $isDynamic = str_starts_with($type, 'benefit-') || str_starts_with($type, 'deduction-');
        if (! in_array($type, $allowed, true) && ! $isDynamic) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $sheets = $this->payrollSheetsModel->getWithDetails($period->id);

        $employeeIds = array_column($sheets, 'employee_id');

        $employeeBanks = [];
        if ($type === 'bank-summary' && ! empty($employeeIds)) {
            $employeeBanks = $this->payrollSheetsModel->getEmployeeBanksForEmployees($employeeIds);
        }

        $companyPaymentBank = $this->payrollSheetsModel->getCompanyPaymentBank();

        $benefits = [];
        $deductions = [];

        if ($isDynamic && ! empty($employeeIds)) {
            if (str_starts_with($type, 'benefit-')) {
                $benefits = $this->payrollSheetsModel->getBenefitsForEmployeesInPeriod(
                    $employeeIds,
                    $period->start_date,
                    $period->end_date
                );

                foreach ($benefits as $benefit) {
                    $rawAmount = (float) ($benefit->amount ?? 0);
                    if ($rawAmount > 0) {
                        continue;
                    }

                    $basicSalary = 0.0;
                    foreach ($sheets as $sheet) {
                        if ($sheet->employee_id == $benefit->employee_id) {
                            $basicSalary = (float) ($sheet->basic_salary ?? 0);
                            break;
                        }
                    }

                    $method = strtolower(trim((string) ($benefit->calculation_method ?? '')));
                    if ($method === 'percentage') {
                        $rate = (float) ($benefit->percentage_rate ?? 0);
                        $benefit->amount = ($basicSalary * $rate) / 100;
                    } else {
                        $benefit->amount = (float) ($benefit->default_amount ?? 0);
                    }
                }
            }

            if (str_starts_with($type, 'deduction-')) {
                $deductionData = $this->payrollSheetsModel->getDeductionsForEmployeesInPeriod(
                    $employeeIds,
                    $period->start_date,
                    $period->end_date
                );

                foreach ($deductionData as $deduction) {
                    $amount = 0;
                    foreach ($sheets as $sheet) {
                        if ($sheet->employee_id == $deduction->employee_id) {
                            $method = strtolower(trim($deduction->calculation_method));
                            if ($method === 'percentage') {
                                $amount = ($sheet->basic_salary * $deduction->rate) / 100;
                            } elseif ($method === 'fixed') {
                                $amount = $deduction->fixed_amount ?? 0;
                            }
                            break;
                        }
                    }
                    $deduction->amount = $amount;
                    $deductions[] = $deduction;
                }
            }
        }

        $title = match (true) {
            $type === 'payroll-sheet' => 'Payroll Sheet',
            $type === 'bank-summary' => 'Bank Summary',
            $type === 'branch-summary' => 'Branch Summary',
            $type === 'income-tax' => 'Income Tax',
            $type === 'pension' => 'Pension',
            $type === 'provident-fund' => 'Provident Fund',
            $type === 'reconciliation' => 'Reconciliation',
            str_starts_with($type, 'benefit-') => 'Benefit Summary',
            str_starts_with($type, 'deduction-') => 'Deduction Summary',
            default => 'Payroll Report',
        };

        $content = '';

        if ($type === 'bank-summary') {
            $content = view($this->viewPrefix . 'Tabs\\_bank_summary', [
                'sheets' => $sheets,
                'employeeBanks' => $employeeBanks,
                'companyPaymentBank' => $companyPaymentBank,
                'printUrl' => '',
                'isPrint' => true,
            ]);
        } elseif ($type === 'branch-summary') {
            $content = view($this->viewPrefix . 'Tabs\\_branch_summary', ['sheets' => $sheets, 'printUrl' => '', 'isPrint' => true]);
        } elseif ($type === 'income-tax') {
            $content = view($this->viewPrefix . 'Tabs\\_income_tax', ['sheets' => $sheets, 'printUrl' => '', 'isPrint' => true]);
        } elseif ($type === 'pension') {
            $content = view($this->viewPrefix . 'Tabs\\_pension', ['sheets' => $sheets, 'printUrl' => '', 'isPrint' => true]);
        } elseif ($type === 'provident-fund') {
            $content = view($this->viewPrefix . 'Tabs\\_provident_fund', ['sheets' => $sheets, 'printUrl' => '', 'isPrint' => true]);
        } elseif ($type === 'reconciliation') {
            $content = view($this->viewPrefix . 'Tabs\\_reconciliation', ['sheets' => $sheets, 'printUrl' => '', 'isPrint' => true]);
        } elseif (str_starts_with($type, 'benefit-')) {
            $benefitSlug = substr($type, strlen('benefit-'));
            $toSlug = static fn(string $name): string => preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($name)));
            $filteredBenefits = array_filter($benefits ?? [], fn($b) => $toSlug($b->benefit_name ?? '') === $benefitSlug);
            $benefitName = ucwords(str_replace('-', ' ', $benefitSlug));
            $content = view($this->viewPrefix . 'Tabs\\_dynamic_benefit', [
                'benefitName' => $benefitName,
                'benefits' => $filteredBenefits,
                'sheets' => $sheets,
                'printUrl' => '',
                'isPrint' => true,
            ]);
            $title = $benefitName . ' Summary';
        } elseif (str_starts_with($type, 'deduction-')) {
            $deductionSlug = substr($type, strlen('deduction-'));
            $toSlug = static fn(string $name): string => preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($name)));
            $filteredDeductions = array_filter($deductions ?? [], fn($d) => $toSlug($d->deduction_name ?? '') === $deductionSlug);
            $deductionName = ucwords(str_replace('-', ' ', $deductionSlug));
            $content = view($this->viewPrefix . 'Tabs\\_dynamic_deduction', [
                'deductionName' => $deductionName,
                'deductions' => $filteredDeductions,
                'sheets' => $sheets,
                'printUrl' => '',
                'isPrint' => true,
            ]);
            $title = $deductionName . ' Summary';
        } else {
            $content = view($this->viewPrefix . 'Tabs\\_payroll_sheet', ['sheets' => $sheets, 'printUrl' => '', 'isPrint' => true]);
        }

        return view($this->viewPrefix . 'print', [
            'title' => $title,
            'company' => (new CompanyModel())->first(),
            'period' => $period,
            'content' => $content,
            'isPrint' => true,
            'autoPrint' => true,
        ]);
    }

    public function printBankLetter(string $hashId, int $bankId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $sheets = $this->payrollSheetsModel->getWithDetails($period->id);
        $employeeIds = array_column($sheets, 'employee_id');

        $employeeBanks = [];
        if (! empty($employeeIds)) {
            $employeeBanks = $this->payrollSheetsModel->getEmployeeBanksForEmployees($employeeIds);
        }

        $bankMap = [];
        foreach ($employeeBanks as $row) {
            $bankMap[(int) $row->employee_id] = $row;
        }

        $bankId = (int) $bankId;
        $bankName = '';
        $amount = 0.0;

        foreach ($sheets as $sheet) {
            if (((string) ($sheet->status ?? '')) === 'Onhold') {
                continue;
            }
            $empBank = $bankMap[(int) $sheet->employee_id] ?? null;
            if (! $empBank) {
                continue;
            }
            if ((int) ($empBank->bank_id ?? 0) !== $bankId) {
                continue;
            }
            if ($bankName === '') {
                $bankName = (string) ($empBank->name ?? $empBank->bank_name ?? '');
            }
            $amount += (float) ($sheet->net_pay ?? 0);
        }

        $company = (new CompanyModel())->orderBy('id', 'DESC')->first();

        $companyBank = null;
        if ($company && ! empty($company->id)) {
            $companyBank = (new CompanyBankModel())
                ->where('company_id', (int) $company->id)
                ->where('bank_id', (int) $bankId)
                ->first();
        }

        if (! $companyBank) {
            $companyBank = (new CompanyBankModel())
                ->where('bank_id', (int) $bankId)
                ->first();
        }

        $companyAccountNumber = (string) ($companyBank->account_number ?? '');
        $companyBankBranch = (string) ($companyBank->branch_name ?? '');

        $periodMonth = strtoupper(date('M Y', strtotime((string) ($period->start_date ?? 'now'))));
        $amountFormatted = number_format($amount, 2, '.', ',');
        $amountWords = $this->amountToWords($amount);

        $content = view($this->viewPrefix . 'Tabs\\_bank_letter', [
            'company' => $company,
            'period' => $period,
            'periodMonth' => $periodMonth,
            'bankName' => $bankName,
            'bankBranch' => $companyBankBranch,
            'companyAccountNumber' => $companyAccountNumber,
            'amount' => $amount,
            'amountFormatted' => $amountFormatted,
            'amountWords' => $amountWords,
            'letterDate' => date('d/m/Y'),
        ]);

        return view($this->viewPrefix . 'print', [
            'title' => 'Bank Letter - ' . ($bankName !== '' ? $bankName : 'Bank'),
            'company' => $company,
            'period' => $period,
            'content' => $content,
            'isPrint' => true,
            'autoPrint' => true,
        ]);
    }

    public function printBankLetters(string $hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $sheets = $this->payrollSheetsModel->getWithDetails($period->id);
        $employeeIds = array_column($sheets, 'employee_id');

        $employeeBanks = [];
        if (! empty($employeeIds)) {
            $employeeBanks = $this->payrollSheetsModel->getEmployeeBanksForEmployees($employeeIds);
        }

        $bankMap = [];
        foreach ($employeeBanks as $row) {
            $bankMap[(int) $row->employee_id] = $row;
        }

        $bankTotals = [];
        $bankNames = [];

        foreach ($sheets as $sheet) {
            if (((string) ($sheet->status ?? '')) === 'Onhold') {
                continue;
            }
            $empBank = $bankMap[(int) $sheet->employee_id] ?? null;
            if (! $empBank) {
                continue;
            }
            $bId = (int) ($empBank->bank_id ?? 0);
            if (! isset($bankTotals[$bId])) {
                $bankTotals[$bId] = 0.0;
                $bankNames[$bId] = (string) ($empBank->name ?? $empBank->bank_name ?? '');
            }
            $bankTotals[$bId] += (float) ($sheet->net_pay ?? 0);
        }

        ksort($bankTotals);

        $company = (new CompanyModel())->orderBy('id', 'DESC')->first();
        $periodMonth = strtoupper(date('M Y', strtotime((string) ($period->start_date ?? 'now'))));

        $letters = [];
        foreach ($bankTotals as $bId => $amount) {
            $companyBank = null;
            if ($company && ! empty($company->id)) {
                $companyBank = (new CompanyBankModel())
                    ->where('company_id', (int) $company->id)
                    ->where('bank_id', (int) $bId)
                    ->first();
            }

            if (! $companyBank) {
                $companyBank = (new CompanyBankModel())
                    ->where('bank_id', (int) $bId)
                    ->first();
            }

            $letters[] = [
                'bank_id' => (int) $bId,
                'bankName' => (string) ($bankNames[$bId] ?? ''),
                'bankBranch' => (string) ($companyBank->branch_name ?? ''),
                'companyAccountNumber' => (string) ($companyBank->account_number ?? ''),
                'amount' => (float) $amount,
                'amountFormatted' => number_format((float) $amount, 2, '.', ','),
                'amountWords' => $this->amountToWords((float) $amount),
            ];
        }

        $content = view($this->viewPrefix . 'Tabs\\_bank_letters', [
            'company' => $company,
            'period' => $period,
            'periodMonth' => $periodMonth,
            'letters' => $letters,
            'letterDate' => date('d/m/Y'),
        ]);

        return view($this->viewPrefix . 'print', [
            'title' => 'Bank Letters',
            'company' => $company,
            'period' => $period,
            'content' => $content,
            'isPrint' => true,
            'autoPrint' => true,
        ]);
    }

    private function amountToWords(float $number): string
    {
        $number = abs($number);
        $intPart = (int) floor($number);
        $decPart = (int) round(($number - $intPart) * 100);

        $intWords = $this->integerToWords($intPart);
        $intWords = ucwords($intWords);

        return $intWords . ' and ' . str_pad((string) $decPart, 2, '0', STR_PAD_LEFT) . '/100';
    }

    private function integerToWords(int $number): string
    {
        $dictionary = [
            0 => 'zero',
            1 => 'one',
            2 => 'two',
            3 => 'three',
            4 => 'four',
            5 => 'five',
            6 => 'six',
            7 => 'seven',
            8 => 'eight',
            9 => 'nine',
            10 => 'ten',
            11 => 'eleven',
            12 => 'twelve',
            13 => 'thirteen',
            14 => 'fourteen',
            15 => 'fifteen',
            16 => 'sixteen',
            17 => 'seventeen',
            18 => 'eighteen',
            19 => 'nineteen',
            20 => 'twenty',
            30 => 'thirty',
            40 => 'forty',
            50 => 'fifty',
            60 => 'sixty',
            70 => 'seventy',
            80 => 'eighty',
            90 => 'ninety',
        ];

        if ($number < 0) {
            return 'zero';
        }

        if ($number < 21) {
            return $dictionary[$number] ?? 'zero';
        }

        if ($number < 100) {
            $tens = (int) (floor($number / 10) * 10);
            $remainder = $number % 10;
            return ($dictionary[$tens] ?? '') . ($remainder ? '-' . ($dictionary[$remainder] ?? '') : '');
        }

        if ($number < 1000) {
            $hundreds = (int) floor($number / 100);
            $remainder = $number % 100;
            $result = ($dictionary[$hundreds] ?? '') . ' hundred';
            if ($remainder) {
                $result .= ' ' . $this->integerToWords($remainder);
            }
            return trim($result);
        }

        if ($number < 1000000) {
            $thousands = (int) floor($number / 1000);
            $remainder = $number % 1000;
            $result = $this->integerToWords($thousands) . ' thousand';
            if ($remainder) {
                $result .= ' ' . $this->integerToWords($remainder);
            }
            return trim($result);
        }

        if ($number < 1000000000) {
            $millions = (int) floor($number / 1000000);
            $remainder = $number % 1000000;
            $result = $this->integerToWords($millions) . ' million';
            if ($remainder) {
                $result .= ' ' . $this->integerToWords($remainder);
            }
            return trim($result);
        }

        return 'zero';
    }

    /**
     * Export payroll report (XLSX if PhpSpreadsheet is installed, otherwise CSV)
     */
    public function export(string $hashId)
    {
        ini_set('display_errors', '0');
        ini_set('display_startup_errors', '0');

        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $reportType = $this->request->getGet('type') ?? 'payroll-sheet';
        $branchIds  = $this->request->getGet('branches') ?? [];

        $sheets = $this->payrollSheetsModel->getSheetsForExport($period->id, (array) $branchIds);

        $isDynamic = str_starts_with((string) $reportType, 'benefit-')
            || str_starts_with((string) $reportType, 'benefit-group-')
            || str_starts_with((string) $reportType, 'deduction-');

        $benefits = [];
        $deductions = [];
        if ($isDynamic) {
            $employeeIds = array_column($sheets, 'employee_id');
            if (! empty($employeeIds)) {
                if (str_starts_with((string) $reportType, 'benefit-') || str_starts_with((string) $reportType, 'benefit-group-')) {
                    $benefits = $this->payrollSheetsModel->getBenefitsForEmployeesInPeriod(
                        $employeeIds,
                        $period->start_date,
                        $period->end_date
                    );
                }

                if (str_starts_with((string) $reportType, 'deduction-')) {
                    $deductions = $this->payrollSheetsModel->getDeductionsForEmployeesInPeriod(
                        $employeeIds,
                        $period->start_date,
                        $period->end_date
                    );
                }
            }
        }

        $employeeBanks = [];
        if ($reportType === 'bank-summary') {
            $employeeIds = array_column($sheets, 'employee_id');
            if (! empty($employeeIds)) {
                $employeeBanks = $this->payrollSheetsModel->getEmployeeBanksForEmployees($employeeIds);
            }
        }

        if (! class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
            $safePeriodName = preg_replace('/[^a-zA-Z0-9_-]+/', '_', (string) $period->period_name);
            $filename = $reportType . '_' . $safePeriodName . '_' . date('Y-m-d') . '.csv';

            if (str_starts_with((string) $reportType, 'benefit-')
                || str_starts_with((string) $reportType, 'benefit-group-')
                || str_starts_with((string) $reportType, 'deduction-')) {
                $reportType = 'payroll-sheet';
            }

            switch ($reportType) {
                case 'bank-summary':
                    $bankMap = [];
                    foreach ($employeeBanks as $empBank) {
                        $bankMap[$empBank->employee_id] = $empBank;
                    }

                    $headers = ['#', 'Employee Name', 'Bank Name', 'Account Number', 'Net Pay'];
                    $rows = [];
                    $total = 0;
                    foreach ($sheets as $index => $s) {
                        if (! isset($bankMap[$s->employee_id])) {
                            continue;
                        }
                        $empBank = $bankMap[$s->employee_id];
                        $rows[] = [
                            $index + 1,
                            strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? ''))),
                            $empBank->bank_name ?? '',
                            $empBank->account_number ?? '',
                            $s->net_pay,
                        ];
                        $total += (float) ($s->net_pay ?? 0);
                    }
                    $rows[] = ['', '', '', 'Total:', $total];

                    $this->outputCsv($filename, $headers, $rows);
                    return;

                case 'branch-summary':
                    $branchGroups = [];
                    foreach ($sheets as $s) {
                        $branch = $s->branch_name ?? 'Unknown';
                        if (! isset($branchGroups[$branch])) {
                            $branchGroups[$branch] = ['count' => 0, 'total' => 0];
                        }
                        $branchGroups[$branch]['count']++;
                        $branchGroups[$branch]['total'] += (float) ($s->net_pay ?? 0);
                    }
                    $headers = ['Branch Name', 'Employee Count', 'Total Net Pay'];
                    $rows = [];
                    foreach ($branchGroups as $branch => $data) {
                        $rows[] = [$branch, $data['count'], $data['total']];
                    }
                    $this->outputCsv($filename, $headers, $rows);
                    return;

                case 'income-tax':
                    $headers = ['#', 'TIN', 'Employee Name', 'Taxable Income', 'Income Tax'];
                    $rows = [];
                    foreach ($sheets as $index => $s) {
                        $rows[] = [
                            $index + 1,
                            $s->tin_number ?? '',
                            strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? ''))),
                            $s->taxable_income,
                            $s->income_tax,
                        ];
                    }
                    $this->outputCsv($filename, $headers, $rows);
                    return;

                case 'pension':
                    $headers = ['#', 'Employee Name', 'Branch', 'Basic Salary', 'Pension Employee', 'Pension Employer'];
                    $rows = [];
                    foreach ($sheets as $index => $s) {
                        $rows[] = [
                            $index + 1,
                            strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? ''))),
                            $s->branch_name ?? '',
                            $s->basic_salary,
                            $s->pension_employee_amount,
                            $s->pension_employer_amount,
                        ];
                    }
                    $this->outputCsv($filename, $headers, $rows);
                    return;

                case 'provident-fund':
                    $headers = ['#', 'Employee Name', 'Branch', 'Basic Salary', 'Provident Fund Employee', 'Provident Fund Employer'];
                    $rows = [];
                    foreach ($sheets as $index => $s) {
                        $rows[] = [
                            $index + 1,
                            strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? ''))),
                            $s->branch_name ?? '',
                            $s->basic_salary,
                            $s->provident_fund_employee_amount ?? '',
                            $s->provident_fund_employer_amount ?? '',
                        ];
                    }
                    $this->outputCsv($filename, $headers, $rows);
                    return;

                default:
                    $headers = ['#', 'Employee Name', 'TIN', 'Branch', 'Department', 'Basic Salary',
                                'Overtime Pay', 'Commission & Incentive', 'Gross Pay', 'Pension Employee', 'Pension Employer',
                                'Taxable Income', 'Income Tax', 'Other Deductions','Total Deductions', 'Net Pay'];
                    $rows = [];
                    foreach ($sheets as $index => $s) {
                        $rows[] = [
                            $index + 1,
                            strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? ''))),
                            $s->tin_number ?? '',
                            $s->branch_name ?? '',
                            $s->department_name ?? '',
                            $s->basic_salary,
                            $s->overtime_pay,
                            $s->commission_and_incentive,
                            $s->gross_pay,
                            $s->pension_employee_amount,
                            $s->pension_employer_amount,
                            $s->taxable_income,
                            $s->income_tax,
                            $s->other_deductions ?? 0,
                            $s->total_deductions,
                            $s->net_pay,
                        ];
                    }
                    $this->outputCsv($filename, $headers, $rows);
                    return;
            }
        }

        $spreadsheet   = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet         = $spreadsheet->getActiveSheet();
        $signatureInfo = ! empty($sheets) ? $sheets[0] : null;

        switch ($reportType) {
            case 'bank-summary':
                $this->exportBankSummaryAppendices($spreadsheet, $sheets, $period, $employeeBanks, $signatureInfo);
                break;
            case 'branch-summary':
                $this->exportBranchSummary($sheet, $sheets, $period);
                break;
            case 'income-tax':
                $this->exportIncomeTax($sheet, $sheets, $period);
                break;
            case 'pension':
                $this->exportPension($sheet, $sheets, $period);
                break;
            case 'provident-fund':
                $this->exportProvidentFund($sheet, $sheets, $period);
                break;
            default:
                if (str_starts_with((string) $reportType, 'benefit-group-')) {
                    $groupSlug = substr((string) $reportType, strlen('benefit-group-'));
                    $this->exportDynamicBenefitGroup($sheet, $sheets, $period, $benefits, $groupSlug);
                    break;
                }

                if (str_starts_with((string) $reportType, 'benefit-')) {
                    $benefitSlug = substr((string) $reportType, strlen('benefit-'));
                    $this->exportDynamicBenefit($sheet, $sheets, $period, $benefits, $benefitSlug);
                    break;
                }

                if (str_starts_with((string) $reportType, 'deduction-')) {
                    $deductionSlug = substr((string) $reportType, strlen('deduction-'));
                    $this->exportDynamicDeduction($sheet, $sheets, $period, $deductions, $deductionSlug);
                    break;
                }

                $this->exportPayrollSheet($sheet, $sheets, $period);
                break;
        }

        if ($reportType !== 'bank-summary' && $signatureInfo) {
            $this->addSignatureSection($sheet, $signatureInfo);
        }

        // Clean all active output buffers so no whitespace/BOM/HTML corrupts the Excel binary
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        ini_set('display_errors', '0');

        $safePeriodName = preg_replace('/[^a-zA-Z0-9_-]+/', '_', (string) ($period->period_name ?? 'period'));
        $filename = $reportType . '_' . $safePeriodName . '_' . date('Y-m-d') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    private function exportBankSummaryAppendices($spreadsheet, $sheets, $period, $employeeBanks, $signatureInfo): void
    {
        $bankMap = [];
        foreach ($employeeBanks as $empBank) {
            $bankMap[$empBank->employee_id] = $empBank;
        }

        $banks = [];
        foreach ($sheets as $s) {
            if (! isset($bankMap[$s->employee_id])) {
                continue;
            }
            $bankName = trim((string) ($bankMap[$s->employee_id]->bank_name ?? ''));
            $bankLabel = $bankName !== '' ? strtoupper($bankName) : 'NO BANK';
            $banks[$bankLabel] = $bankName;
        }

        $bankLabels = array_keys($banks);
        sort($bankLabels, SORT_NATURAL | SORT_FLAG_CASE);

        if (empty($bankLabels)) {
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Bank Summary - NO BANK');
            $this->exportBankSummary($sheet, $sheets, $period, $employeeBanks);
            if ($signatureInfo) {
                $this->addSignatureSection($sheet, $signatureInfo);
            }
            return;
        }

        $activeSheetReused = false;

        foreach ($bankLabels as $index => $bankLabel) {
            $rawBankName = (string) ($banks[$bankLabel] ?? '');
            $bankTitle = trim($rawBankName) !== '' ? $rawBankName : 'NO BANK';
            $prefix = 'Bank Summary - ';
            $maxBankLen = 31 - strlen($prefix);
            if ($maxBankLen < 1) {
                $maxBankLen = 1;
            }
            $bankTitle = function_exists('mb_substr') ? mb_substr($bankTitle, 0, $maxBankLen) : substr($bankTitle, 0, $maxBankLen);
            $title = $prefix . $bankTitle;

            $bankEmployeeBanks = [];
            foreach ($bankMap as $employeeId => $empBank) {
                $empBankName = trim((string) ($empBank->bank_name ?? ''));
                $empBankLabel = $empBankName !== '' ? strtoupper($empBankName) : 'NO BANK';
                if ($empBankLabel === $bankLabel) {
                    $bankEmployeeBanks[] = $empBank;
                }
            }

            if (! $activeSheetReused) {
                $sheet = $spreadsheet->getActiveSheet();
                $activeSheetReused = true;
            } else {
                $sheet = $spreadsheet->createSheet();
            }

            $sheet->setTitle($title);
            $this->exportBankSummary($sheet, $sheets, $period, $bankEmployeeBanks);
            if ($signatureInfo) {
                $this->addSignatureSection($sheet, $signatureInfo);
            }
        }

        $spreadsheet->setActiveSheetIndex(0);
    }

    private function outputCsv(string $filename, array $headers, array $rows): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);
        foreach ($rows as $row) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit;
    }

private function exportPayrollSheet($sheet, $sheets, $period)
{
    $db = \Config\Database::connect();

    $benefitGroups = $db->table('benefits b')
        ->select('b.id, b.name, bso.sort_order')
        ->join('benefit_sort_orders bso', "bso.benefit_id = b.id AND bso.report_type = 'payroll-sheet'", 'left')
        ->where('b.deleted_at', null)
        ->where("FIND_IN_SET('payroll-sheet', b.include_in) >", 0)
        ->orderBy('bso.sort_order IS NULL', 'ASC', false)
        ->orderBy('bso.sort_order', 'ASC')
        ->orderBy('b.name', 'ASC')
        ->get()
        ->getResult();

    $benefitGroupCols = [];
    foreach (($benefitGroups ?? []) as $g) {
        $gid = (int) ($g->id ?? 0);
        if ($gid > 0) {
            $benefitGroupCols[] = [
                'id'    => $gid,
                'label' => (string) ($g->name ?? ''),
            ];
        }
    }

    $benefitGroupTotalsTemplate = [];
    foreach ($benefitGroupCols as $groupCol) {
        $benefitGroupTotalsTemplate[(int) $groupCol['id']] = 0.0;
    }

   
    $pensionStartIndex  = 9;
    $benefitStartIndex  = 14;

    $headers = [
        '#',
        'Name',
        'Job Title',
        'Basic Salary',
        'Expected Working',
        'Pay per Day',
        'Actual Worked Day',
        'Actual Working In Birr',
        '7%',       
        '11%',  
        '18%',
        'OVER TIME',
        'SALES COMMISSION AND INCENTIVE',
    ];

    foreach ($benefitGroupCols as $groupCol) {
        $headers[] = $groupCol['label'];
    }

    $headers = array_merge($headers, [
        'Gross Pay',
        'Taxable Gross',
        'Income Tax',
        'Advance, Loan, Tele. & Others',
        'Total Deduction',
        'Net Pay',
    ]);

    $startRow = $this->applyExportTemplate($sheet, 'Payroll Sheet', $period, count($headers));

    $headerRow = $this->writeGroupedTwoRowHeaders($sheet, $headers, [
        [
            'label'      => 'Pension',
            'startIndex' => $pensionStartIndex,
            'endIndex'   => $pensionStartIndex + 2, // spans cols 9, 10, 11
            'subLabels'  => ['7%', '11%', '18%'],
        ],
    ], $startRow);

    if (is_array($sheets)) {
        usort($sheets, static function ($a, $b) {
            $deptA = strtolower(trim((string) ($a->department_name ?? '')));
            $deptB = strtolower(trim((string) ($b->department_name ?? '')));
            if ($deptA !== $deptB) {
                return $deptA <=> $deptB;
            }

            $branchA = strtolower(trim((string) ($a->branch_name ?? '')));
            $branchB = strtolower(trim((string) ($b->branch_name ?? '')));
            if ($branchA !== $branchB) {
                return $branchA <=> $branchB;
            }

            $nameA = strtolower(trim((string) (($a->first_name ?? '') . ' ' . ($a->father_name ?? '') . ' ' . ($a->grand_father_name ?? ''))));
            $nameB = strtolower(trim((string) (($b->first_name ?? '') . ' ' . ($b->father_name ?? '') . ' ' . ($b->grand_father_name ?? ''))));
            return $nameA <=> $nameB;
        });
    }

    $sheetIds = [];
    foreach (($sheets ?? []) as $s) {
        $sid = (int) ($s->id ?? 0);
        if ($sid > 0) {
            $sheetIds[$sid] = true;
        }
    }
    $sheetIds = array_keys($sheetIds);

    $benefitGroupTotalsBySheetId = [];
    foreach ($sheetIds as $sid) {
        $benefitGroupTotalsBySheetId[$sid] = $benefitGroupTotalsTemplate;
    }

    if (! empty($sheetIds)) {
        $benefitTypes = $db->table('benefit_types')
            ->select('benefit_types.name, benefit_group_items.benefit_id')
            ->join('benefit_group_items', 'benefit_group_items.benefit_type_id = benefit_types.id')
            ->where('benefit_types.deleted_at', null)
            ->get()
            ->getResult();

        $benefitTypeNameToGroupIds = [];
        foreach (($benefitTypes ?? []) as $bt) {
            $name = strtolower(trim((string) ($bt->name ?? '')));
            if ($name === '') {
                continue;
            }
            $benefitId = (int) ($bt->benefit_id ?? 0);
            if ($benefitId > 0) {
                $benefitTypeNameToGroupIds[$name][] = $benefitId;
            }
        }

        $snapshots = $this->payrollSheetsModel->getBenefitSnapshotsForSheets($sheetIds);
        foreach (($snapshots ?? []) as $snapshot) {
            $sid = (int) ($snapshot->payroll_sheet_id ?? 0);
            if ($sid < 1 || ! isset($benefitGroupTotalsBySheetId[$sid])) {
                continue;
            }

            $benefitName = strtolower(trim((string) ($snapshot->benefit_name ?? '')));
            $groupIds = $benefitTypeNameToGroupIds[$benefitName] ?? [];
            
            foreach ($groupIds as $groupId) {
                if (array_key_exists($groupId, $benefitGroupTotalsBySheetId[$sid])) {
                    $benefitGroupTotalsBySheetId[$sid][$groupId] += (float) ($snapshot->amount ?? 0);
                }
            }
        }
    }

    ksort($benefitGroupTotalsBySheetId);

    $makeTotalsRow = static function (array $totals, array $benefitGroupCols, int $colCount): array {
        $rowData = array_fill(0, $colCount, '');

        $rowData[3]  = (float) ($totals['basic_salary'] ?? 0);
        $rowData[5]  = (float) ($totals['pay_per_day'] ?? 0);
        $rowData[7]  = (float) ($totals['actual_working_birr'] ?? 0);
        $rowData[8]  = (float) ($totals['pension_employee'] ?? 0);
        $rowData[9]  = (float) ($totals['pension_employer'] ?? 0);
        $rowData[10] = (float) ($totals['pension_employee'] ?? 0) + (float) ($totals['pension_employer'] ?? 0);
        $rowData[11] = (float) ($totals['overtime_pay'] ?? 0);
        $rowData[12] = (float) ($totals['commission_and_incentive'] ?? 0);
        $col = 13;
        foreach ($benefitGroupCols as $groupCol) {
            $gid = (int) ($groupCol['id'] ?? 0);
            $rowData[$col] = (float) (($totals['benefits_groups'] ?? [])[$gid] ?? 0);
            $col++;
        }
        
        $grossPayIndex           = 13 + count($benefitGroupCols);
        $taxableGrossIndex       = $grossPayIndex + 1;
        $incomeTaxIndex          = $taxableGrossIndex + 1;
        $otherDeductionsIndex    = $incomeTaxIndex + 1;
        $totalDeductionsIndex    = $otherDeductionsIndex + 1;
        $netPayIndex             = $totalDeductionsIndex + 1;

        $rowData[$grossPayIndex]        = (float) ($totals['gross_pay'] ?? 0);
        $rowData[$taxableGrossIndex]    = (float) ($totals['taxable_income'] ?? 0);
        $rowData[$incomeTaxIndex]       = (float) ($totals['income_tax'] ?? 0);
        $rowData[$otherDeductionsIndex] = (float) ($totals['other_deductions'] ?? 0);
        $rowData[$totalDeductionsIndex] = (float) ($totals['total_deductions'] ?? 0);
        $rowData[$netPayIndex]          = (float) ($totals['net_pay'] ?? 0);

        return $rowData;
    };

    $row = $headerRow + 1;
    $sn = 1;

    $currentDepartment = null;
    $departmentTotals = null;
    $grandTotals = [
        'basic_salary'             => 0.0,
        'pay_per_day'              => 0.0,
        'actual_working_birr'      => 0.0,
        'overtime_pay'             => 0.0,
        'commission_and_incentive' => 0.0,
        'gross_pay'                => 0.0,
        'benefits_groups'          => $benefitGroupTotalsTemplate,
        'pension_employee'         => 0.0,
        'pension_employer'         => 0.0,
        'taxable_income'           => 0.0,
        'income_tax'               => 0.0,
        'other_deductions'         => 0.0,
        'total_deductions'         => 0.0,
        'net_pay'                  => 0.0,
    ];

    foreach (($sheets ?? []) as $s) {
        $departmentName = trim((string) ($s->department_name ?? ''));
        $departmentLabel = $departmentName !== '' ? strtoupper($departmentName) : 'NO DEPARTMENT';

        if ($departmentLabel !== $currentDepartment) {
            if ($currentDepartment !== null && is_array($departmentTotals)) {
                $lastCol = $this->columnLetterFromIndex(count($headers));

                $subRowData = $makeTotalsRow($departmentTotals, $benefitGroupCols, count($headers));

                $sheet->mergeCells('A' . $row . ':C' . $row);
                $sheet->setCellValue('A' . $row, 'SUBTOTAL');
                $sheet->fromArray($subRowData, null, 'A' . $row);

                $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
                $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
                $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $row++;
            }

            $this->writeGroupRow($sheet, $row, count($headers), $departmentLabel);
            $currentDepartment = $departmentLabel;
            $departmentTotals = [
                'basic_salary'             => 0.0,
                'pay_per_day'              => 0.0,
                'actual_working_birr'      => 0.0,
                'overtime_pay'             => 0.0,
                'commission_and_incentive' => 0.0,
                'gross_pay'                => 0.0,
                'benefits_groups'          => $benefitGroupTotalsTemplate,
                'pension_employee'         => 0.0,
                'pension_employer'         => 0.0,
                'taxable_income'           => 0.0,
                'income_tax'               => 0.0,
                'other_deductions'         => 0.0,
                'total_deductions'         => 0.0,
                'net_pay'                  => 0.0,
            ];
            $row++;
        }

        $employeeName = strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? '')));
        $jobTitle = (string) ($s->position_name ?? '');

        $basicSalary = (float) ($s->basic_salary ?? 0);
        $expectedWorking = (float) ($s->expected_working_days ?? $s->expected_working ?? 0);
        $payPerDay = $expectedWorking > 0 ? $basicSalary / $expectedWorking : 0.0;
        $actualWorkedDay = (float) ($s->actual_working_days ?? 0);
        $absenceDeduction = (float) ($s->absence_deduction ?? 0);
        $actualWorkingBirr = $basicSalary - $absenceDeduction;
        $overtimePay = (float) ($s->overtime_pay ?? 0);
        $commissionAndIncentive = (float) ($s->commission_and_incentive ?? 0);
        $grossPay = (float) ($s->gross_pay ?? 0);

        $pensionEmployee = (float) ($s->pension_employee_amount ?? $s->pension_employee ?? 0);
        $pensionEmployer = (float) ($s->pension_employer_amount ?? $s->pension_employer ?? 0);
        $pension18 = $pensionEmployee + $pensionEmployer; // 18% = 7% + 11%
        $taxableIncome = (float) ($s->taxable_income ?? 0);
        $incomeTax = (float) ($s->income_tax ?? 0);
        $otherDeductions = (float) ($s->other_deductions ?? 0);
        $totalDeductions = $pensionEmployee + $pensionEmployer + $incomeTax + $otherDeductions;
        
        $netPay = (float) ($s->net_pay ?? 0);

        $sid = (int) ($s->id ?? 0);
        $benefitGroupsForSheet = $benefitGroupTotalsBySheetId[$sid] ?? $benefitGroupTotalsTemplate;

        $rowData = [
            $sn,
            $employeeName,
            $jobTitle,
            $basicSalary,
            $expectedWorking,
            $payPerDay,
            $actualWorkedDay,
            $actualWorkingBirr,
            $pensionEmployee,
            $pensionEmployer,
            $pension18,
            $overtimePay,
            $commissionAndIncentive,
        ];

        foreach ($benefitGroupCols as $groupCol) {
            $gid = (int) ($groupCol['id'] ?? 0);
            $rowData[] = (float) ($benefitGroupsForSheet[$gid] ?? 0);
        }

        $rowData = array_merge($rowData, [
            $grossPay,
            $taxableIncome,
            $incomeTax,
            $otherDeductions,
            $totalDeductions,
            $netPay,
        ]);

        $sheet->fromArray($rowData, null, 'A' . $row);

        $n = count($benefitGroupCols);

        $sheet->setCellValue('F' . $row, "=IF(E{$row}>0,D{$row}/E{$row},0)");

        $sheet->setCellValue('K' . $row, "=I{$row}+J{$row}");

        $grossPayCol        = $this->columnLetterFromIndex(14 + $n);
        $incomeTaxCol       = $this->columnLetterFromIndex(16 + $n);
        $otherDeductCol     = $this->columnLetterFromIndex(17 + $n);
        $totalDeductionCol  = $this->columnLetterFromIndex(18 + $n);
        $netPayCol          = $this->columnLetterFromIndex(19 + $n);

        $benefitParts = [];
        for ($i = 0; $i < $n; $i++) {
            $benefitParts[] = $this->columnLetterFromIndex(14 + $i) . $row;
        }
        $benefitSum = ! empty($benefitParts) ? '+' . implode('+', $benefitParts) : '';

        $sheet->setCellValue($grossPayCol . $row,
            "=H{$row}+L{$row}+M{$row}+J{$row}{$benefitSum}"
        );

        $sheet->setCellValue($totalDeductionCol . $row,
            "=I{$row}+J{$row}+{$incomeTaxCol}{$row}+{$otherDeductCol}{$row}"
        );

        $sheet->setCellValue($netPayCol . $row, $netPay);
        // ─────────────────────────────────────────────────────────────────────

        if (is_array($departmentTotals)) {
            $departmentTotals['basic_salary'] += $basicSalary;
            $departmentTotals['pay_per_day'] += $payPerDay;
            $departmentTotals['actual_working_birr'] += $actualWorkingBirr;
            $departmentTotals['overtime_pay'] += $overtimePay;
            $departmentTotals['commission_and_incentive'] += $commissionAndIncentive;
            $departmentTotals['gross_pay'] += $grossPay;
            $departmentTotals['pension_employee'] += $pensionEmployee;
            $departmentTotals['pension_employer'] += $pensionEmployer;
            $departmentTotals['taxable_income'] += $taxableIncome;
            $departmentTotals['income_tax'] += $incomeTax;
            $departmentTotals['other_deductions'] += $otherDeductions;
            $departmentTotals['total_deductions'] += $totalDeductions;
            $departmentTotals['net_pay'] += $netPay;

            foreach ($benefitGroupCols as $groupCol) {
                $gid = (int) ($groupCol['id'] ?? 0);
                $departmentTotals['benefits_groups'][$gid] = (float) ($departmentTotals['benefits_groups'][$gid] ?? 0)
                    + (float) ($benefitGroupsForSheet[$gid] ?? 0);
            }
        }

        $grandTotals['basic_salary'] += $basicSalary;
        $grandTotals['pay_per_day'] += $payPerDay;
        $grandTotals['actual_working_birr'] += $actualWorkingBirr;
        $grandTotals['overtime_pay'] += $overtimePay;
        $grandTotals['commission_and_incentive'] += $commissionAndIncentive;
        $grandTotals['gross_pay'] += $grossPay;
        $grandTotals['pension_employee'] += $pensionEmployee;
        $grandTotals['pension_employer'] += $pensionEmployer;
        $grandTotals['taxable_income'] += $taxableIncome;
        $grandTotals['income_tax'] += $incomeTax;
        $grandTotals['other_deductions'] += $otherDeductions;
        $grandTotals['total_deductions'] += $totalDeductions;
        $grandTotals['net_pay'] += $netPay;

        foreach ($benefitGroupCols as $groupCol) {
            $gid = (int) ($groupCol['id'] ?? 0);
            $grandTotals['benefits_groups'][$gid] = (float) ($grandTotals['benefits_groups'][$gid] ?? 0)
                + (float) ($benefitGroupsForSheet[$gid] ?? 0);
        }

        $row++;
        $sn++;
    }

    if ($currentDepartment !== null && is_array($departmentTotals)) {
        $lastCol = $this->columnLetterFromIndex(count($headers));

        $subRowData = $makeTotalsRow($departmentTotals, $benefitGroupCols, count($headers));

        $sheet->mergeCells('A' . $row . ':C' . $row);
        $sheet->setCellValue('A' . $row, 'SUBTOTAL');
        $sheet->fromArray($subRowData, null, 'A' . $row);

        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $row++;
    }

    $lastCol = $this->columnLetterFromIndex(count($headers));
    $grandRowData = $makeTotalsRow($grandTotals, $benefitGroupCols, count($headers));

    $sheet->mergeCells('A' . $row . ':C' . $row);
    $sheet->setCellValue('A' . $row, 'GRAND TOTAL');
    $sheet->fromArray($grandRowData, null, 'A' . $row);

    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFE8F5E9');
    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
    $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    $endRow = $row;
    $n = count($benefitGroupCols);
    $moneyColIndexes = [4, 6, 8, 9, 10, 11, 12, 13];
    for ($i = 0; $i < $n; $i++) {
        $moneyColIndexes[] = 14 + $i;
    }
    $moneyColIndexes = array_merge($moneyColIndexes, [
        14 + $n,        
        15 + $n,       
        16 + $n,        
        17 + $n,        
        18 + $n,        
        19 + $n,        
    ]);

    $moneyCols = [];
    foreach ($moneyColIndexes as $idx) {
        $moneyCols[] = $this->columnLetterFromIndex((int) $idx);
    }

    $this->applyMoneyNumberFormats($sheet, $headerRow + 1, $endRow, $moneyCols);
    // Col C is Job Title (text)
    $sheet->getStyle('C' . ($headerRow + 1) . ':C' . $endRow)
        ->getNumberFormat()
        ->setFormatCode('@');
    $this->applyTableGrid($sheet, $startRow, $endRow, 1, count($headers));

   
    $totalColumns = count($headers);

    $sheet->getPageSetup()
        ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
        ->setFitToWidth(1)
        ->setFitToHeight(0);

    $sheet->getPageMargins()
        ->setTop(0.5)
        ->setBottom(0.5)
        ->setLeft(0.25)
        ->setRight(0.25);

    $availableWidth = 270;
    $optimalWidth = max(8, floor($availableWidth / $totalColumns));

    for ($col = 1; $col <= $totalColumns; $col++) {
        $colLetter = $this->columnLetterFromIndex($col);
        $sheet->getColumnDimension($colLetter)->setWidth($optimalWidth);
    }

    $customWidths = [
        'A' => 5,   
        'B' => 20,  
        'C' => 16,  
        'D' => 12,  
        'E' => 8,   
        'F' => 8,   
        'G' => 8,   
        'H' => 10,  
        'I' => 8,   
        'J' => 8,   
        'K' => 8,   
        'L' => 10,  
        'M' => 14, 
    ];

   
    for ($i = 0; $i < $n; $i++) {
        $colLetter = $this->columnLetterFromIndex(14 + $i);
        $customWidths[$colLetter] = 14;
    }

    $customWidths[$this->columnLetterFromIndex(14 + $n)] = 14; // Gross Pay
    $customWidths[$this->columnLetterFromIndex(15 + $n)] = 14; // Taxable Gross
    $customWidths[$this->columnLetterFromIndex(16 + $n)] = 12; // Income Tax
    $customWidths[$this->columnLetterFromIndex(17 + $n)] = 16; // Advance, Loan, Tele. & Others
    $customWidths[$this->columnLetterFromIndex(18 + $n)] = 14; // Total Deduction
    $customWidths[$this->columnLetterFromIndex(19 + $n)] = 14; // Net Pay

    foreach ($customWidths as $column => $width) {
        $sheet->getColumnDimension($column)->setWidth($width);
    }
    
    $sheet->getStyle('A' . $startRow . ':' . $lastCol . $endRow)
        ->getAlignment()
        ->setWrapText(true);
    
    $sheet->getStyle('A' . $startRow . ':' . $lastCol . $endRow)
        ->getFont()
        ->setSize(9);
    
    $sheet->getStyle($startRow . ':' . ($startRow + 1))
        ->getFont()
        ->setSize(10);
}

    private function exportBankSummary($sheet, $sheets, $period, $employeeBanks)
    {
        $db = \Config\Database::connect();

        $benefitGroups = $db->table('benefits b')
            ->select('b.id, b.name, bso.sort_order')
            ->join('benefit_sort_orders bso', "bso.benefit_id = b.id AND bso.report_type = 'bank-summary'", 'left')
            ->where('b.deleted_at', null)
            ->where("FIND_IN_SET('bank-summary', b.include_in) >", 0)
            ->orderBy('bso.sort_order IS NULL', 'ASC', false)
            ->orderBy('bso.sort_order', 'ASC')
            ->orderBy('b.name', 'ASC')
            ->get()
            ->getResult();

        $benefitGroupCols = [];
        foreach (($benefitGroups ?? []) as $g) {
            $gid = (int) ($g->id ?? 0);
            if ($gid > 0) {
                $benefitGroupCols[] = [
                    'id'    => $gid,
                    'label' => (string) ($g->name ?? ''),
                ];
            }
        }

        $benefitGroupTotalsTemplate = [];
        foreach ($benefitGroupCols as $groupCol) {
            $benefitGroupTotalsTemplate[(int) $groupCol['id']] = 0.0;
        }

        $headers = ['#', 'Employee Name', 'Account Number'];
        foreach ($benefitGroupCols as $groupCol) {
            $headers[] = $groupCol['label'];
        }
        $headers[] = 'Net Pay';

        $startRow = $this->applyExportTemplate($sheet, 'Bank Summary', $period, count($headers));
        $this->writeTableHeaders($sheet, $headers, $startRow);

        $bankMap = [];
        foreach ($employeeBanks as $empBank) {
            $bankMap[$empBank->employee_id] = $empBank;
        }

        $sheetIds = [];
        $validSheets = [];
        foreach ($sheets as $s) {
            if (! isset($bankMap[$s->employee_id])) {
                continue;
            }
            $validSheets[] = $s;
            $sid = (int) ($s->id ?? 0);
            if ($sid > 0) {
                $sheetIds[$sid] = true;
            }
        }
        $sheetIds = array_keys($sheetIds);

        $benefitGroupTotalsBySheetId = [];
        foreach ($sheetIds as $sid) {
            $benefitGroupTotalsBySheetId[$sid] = $benefitGroupTotalsTemplate;
        }

        if (! empty($sheetIds)) {
            $benefitTypes = $db->table('benefit_types')
                ->select('benefit_types.name, benefit_group_items.benefit_id')
                ->join('benefit_group_items', 'benefit_group_items.benefit_type_id = benefit_types.id')
                ->where('benefit_types.deleted_at', null)
                ->get()
                ->getResult();

            $benefitTypeNameToGroupIds = [];
            foreach (($benefitTypes ?? []) as $bt) {
                $name = strtolower(trim((string) ($bt->name ?? '')));
                if ($name === '') continue;
                $benefitId = (int) ($bt->benefit_id ?? 0);
                if ($benefitId > 0) {
                    $benefitTypeNameToGroupIds[$name][] = $benefitId;
                }
            }

            $snapshots = $this->payrollSheetsModel->getBenefitSnapshotsForSheets($sheetIds);
            foreach (($snapshots ?? []) as $snapshot) {
                $sid = (int) ($snapshot->payroll_sheet_id ?? 0);
                if ($sid < 1 || ! isset($benefitGroupTotalsBySheetId[$sid])) continue;

                $benefitName = strtolower(trim((string) ($snapshot->benefit_name ?? '')));
                $groupIds = $benefitTypeNameToGroupIds[$benefitName] ?? [];
                
                foreach ($groupIds as $groupId) {
                    if (array_key_exists($groupId, $benefitGroupTotalsBySheetId[$sid])) {
                        $benefitGroupTotalsBySheetId[$sid][$groupId] += (float) ($snapshot->amount ?? 0);
                    }
                }
            }
        }

        $rows = [];
        foreach ($validSheets as $s) {
            $empBank = $bankMap[$s->employee_id];
            $employeeName = strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? '')));
            
            $sid = (int) ($s->id ?? 0);
            $benefitGroupsForSheet = $benefitGroupTotalsBySheetId[$sid] ?? $benefitGroupTotalsTemplate;

            $rows[] = [
                'employee_name'  => $employeeName,
                'bank_name'      => (string) ($empBank->bank_name ?? ''),
                'account'        => (string) ($empBank->account_number ?? ''),
                'net_pay'        => (float) ($s->net_pay ?? 0),
                'benefits_groups' => $benefitGroupsForSheet,
            ];
        }

        usort($rows, static function (array $a, array $b) {
            $bankA = strtolower(trim((string) ($a['bank_name'] ?? '')));
            $bankB = strtolower(trim((string) ($b['bank_name'] ?? '')));
            if ($bankA !== $bankB) return $bankA <=> $bankB;

            $nameA = strtolower(trim((string) ($a['employee_name'] ?? '')));
            $nameB = strtolower(trim((string) ($b['employee_name'] ?? '')));
            return $nameA <=> $nameB;
        });

        $row = $startRow + 1;
        $sn = 1;
        $currentBank = null;
        $bankTotals = [
            'net_pay' => 0.0,
            'benefits_groups' => $benefitGroupTotalsTemplate,
        ];
        $grandTotals = [
            'net_pay' => 0.0,
            'benefits_groups' => $benefitGroupTotalsTemplate,
        ];

        foreach ($rows as $r) {
            $bankName = trim((string) ($r['bank_name'] ?? ''));
            $bankLabel = $bankName !== '' ? strtoupper($bankName) : 'NO BANK';

            if ($bankLabel !== $currentBank) {
                if ($currentBank !== null) {
                    $lastCol = $this->columnLetterFromIndex(count($headers));
                    $sheet->mergeCells('A' . $row . ':C' . $row);
                    $sheet->setCellValue('A' . $row, 'SUBTOTAL');
                    
                    $colIdx = 4;
                    foreach ($benefitGroupCols as $groupCol) {
                        $gid = (int) ($groupCol['id'] ?? 0);
                        $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $bankTotals['benefits_groups'][$gid]);
                        $colIdx++;
                    }
                    $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $bankTotals['net_pay']);

                    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
                    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
                    $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $row++;
                }

                $this->writeGroupRow($sheet, $row, count($headers), $bankLabel);
                $currentBank = $bankLabel;
                $bankTotals = [
                    'net_pay' => 0.0,
                    'benefits_groups' => $benefitGroupTotalsTemplate,
                ];
                $row++;
            }

            $netPay = (float) ($r['net_pay'] ?? 0);
            $benefitGroupsForSheet = $r['benefits_groups'];

            $rowData = [
                $sn,
                $r['employee_name'] ?? '',
                $r['account'] ?? '',
            ];

            foreach ($benefitGroupCols as $groupCol) {
                $gid = (int) ($groupCol['id'] ?? 0);
                $rowData[] = (float) ($benefitGroupsForSheet[$gid] ?? 0);
                $bankTotals['benefits_groups'][$gid] += (float) ($benefitGroupsForSheet[$gid] ?? 0);
                $grandTotals['benefits_groups'][$gid] += (float) ($benefitGroupsForSheet[$gid] ?? 0);
            }

            $rowData[] = $netPay;
            $bankTotals['net_pay'] += $netPay;
            $grandTotals['net_pay'] += $netPay;

            $sheet->fromArray($rowData, null, 'A' . $row);

            $sheet->setCellValueExplicit(
                'C' . $row,
                (string) ($r['account'] ?? ''),
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $row++;
            $sn++;
        }

        if ($currentBank !== null) {
            $lastCol = $this->columnLetterFromIndex(count($headers));
            $sheet->mergeCells('A' . $row . ':C' . $row);
            $sheet->setCellValue('A' . $row, 'SUBTOTAL');
            
            $colIdx = 4;
            foreach ($benefitGroupCols as $groupCol) {
                $gid = (int) ($groupCol['id'] ?? 0);
                $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $bankTotals['benefits_groups'][$gid]);
                $colIdx++;
            }
            $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $bankTotals['net_pay']);

            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $row++;
        }

        $lastCol = $this->columnLetterFromIndex(count($headers));
        $sheet->mergeCells('A' . $row . ':C' . $row);
        $sheet->setCellValue('A' . $row, 'GRAND TOTAL');
        
        $colIdx = 4;
        foreach ($benefitGroupCols as $groupCol) {
            $gid = (int) ($groupCol['id'] ?? 0);
            $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $grandTotals['benefits_groups'][$gid]);
            $colIdx++;
        }
        $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $grandTotals['net_pay']);
        
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);

        $endRow = $row;
        $sheet->getStyle('C' . ($startRow + 1) . ':C' . $endRow)
            ->getNumberFormat()
            ->setFormatCode('@');

        $moneyCols = [];
        $colIdx = 4;
        foreach ($benefitGroupCols as $groupCol) {
            $moneyCols[] = $this->columnLetterFromIndex($colIdx);
            $colIdx++;
        }
        $moneyCols[] = $this->columnLetterFromIndex($colIdx);

        $this->applyMoneyNumberFormats($sheet, $startRow + 1, $endRow, $moneyCols);
        $this->applyTableGrid($sheet, $startRow, $endRow, 1, count($headers));
        $this->autoSizeColumns($sheet, 1, count($headers));
    }

    private function exportBranchSummary($sheet, $sheets, $period)
    {
        $headers = ['#', 'Employee Name', 'Department', 'Net Pay'];

        $startRow = $this->applyExportTemplate($sheet, 'Branch Summary', $period, count($headers));

        $this->writeTableHeaders($sheet, $headers, $startRow);

        if (is_array($sheets)) {
            usort($sheets, static function ($a, $b) {
                $branchA = strtolower(trim((string) ($a->branch_name ?? '')));
                $branchB = strtolower(trim((string) ($b->branch_name ?? '')));
                if ($branchA !== $branchB) {
                    return $branchA <=> $branchB;
                }

                $deptA = strtolower(trim((string) ($a->department_name ?? '')));
                $deptB = strtolower(trim((string) ($b->department_name ?? '')));
                if ($deptA !== $deptB) {
                    return $deptA <=> $deptB;
                }

                $nameA = strtolower(trim((string) (($a->first_name ?? '') . ' ' . ($a->father_name ?? '') . ' ' . ($a->grand_father_name ?? ''))));
                $nameB = strtolower(trim((string) (($b->first_name ?? '') . ' ' . ($b->father_name ?? '') . ' ' . ($b->grand_father_name ?? ''))));
                return $nameA <=> $nameB;
            });
        }

        $row = $startRow + 1;
        $sn = 1;
        $currentBranch = null;
        $branchTotal = 0;
        $grandTotal = 0;

        foreach ($sheets as $s) {
            $branchName = trim((string) ($s->branch_name ?? ''));
            $branchLabel = $branchName !== '' ? strtoupper($branchName) : 'NO BRANCH';

            if ($branchLabel !== $currentBranch) {
                if ($currentBranch !== null) {
                    $sheet->mergeCells('A' . $row . ':C' . $row);
                    $sheet->setCellValue('A' . $row, 'SUBTOTAL');
                    $sheet->setCellValue('D' . $row, $branchTotal);
                    $sheet->getStyle('A' . $row . ':D' . $row)->getFont()->setBold(true);
                    $sheet->getStyle('A' . $row . ':D' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
                    $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $row++;
                }

                $this->writeGroupRow($sheet, $row, count($headers), $branchLabel);
                $currentBranch = $branchLabel;
                $branchTotal = 0;
                $row++;
            }

            $netPay = (float) ($s->net_pay ?? 0);

            $sheet->fromArray([
                $sn,
                strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? ''))),
                $s->department_name ?? '',
                $netPay,
            ], null, 'A' . $row);

            $branchTotal += $netPay;
            $grandTotal += $netPay;
            $row++;
            $sn++;
        }

        if ($currentBranch !== null) {
            $sheet->mergeCells('A' . $row . ':C' . $row);
            $sheet->setCellValue('A' . $row, 'SUBTOTAL');
            $sheet->setCellValue('D' . $row, $branchTotal);
            $sheet->getStyle('A' . $row . ':D' . $row)->getFont()->setBold(true);
            $sheet->getStyle('A' . $row . ':D' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $row++;
        }

        $sheet->mergeCells('A' . $row . ':C' . $row);
        $sheet->setCellValue('A' . $row, 'GRAND TOTAL');
        $sheet->setCellValue('D' . $row, $grandTotal);
        $sheet->getStyle('A' . $row . ':D' . $row)->getFont()->setBold(true);

        $endRow = $row;
        $this->applyMoneyNumberFormats($sheet, $startRow + 1, $endRow, ['D']);
        $this->applyTableGrid($sheet, $startRow, $endRow, 1, count($headers));
        $this->autoSizeColumns($sheet, 1, count($headers));
    }

    private function exportIncomeTax($sheet, $sheets, $period)
    {
        // Fetch benefit groups marked for income-tax (Reverse order as requested)
        $benefitGroups = $this->benefitsModel->getGroupsByIncludeIn('income-tax', 'DESC');
 
        $benefitGroupCols = [];
        foreach (($benefitGroups ?? []) as $g) {
            $gid = (int) ($g->id ?? 0);
            if ($gid > 0) {
                $benefitGroupCols[] = [
                    'id'    => $gid,
                    'label' => (string) ($g->name ?? ''),
                ];
            }
        }

        $benefitGroupTotalsTemplate = [];
        foreach ($benefitGroupCols as $groupCol) {
            $benefitGroupTotalsTemplate[(int) $groupCol['id']] = 0.0;
        }

        $headers = ['#', 'Employee TIN', 'Employee Full Name', 'Start Date', 'End Date', 'Basic Salary', 'Overtime'];
        
        foreach ($benefitGroupCols as $groupCol) {
            $headers[] = $groupCol['label'];
        }

        $headers[] = 'Taxable Income';
        $headers[] = 'Income Tax';
        $headers[] = 'Other Deductions';
        $headers[] = 'Net Pay';

        $startRow = $this->applyExportTemplate($sheet, 'Income Tax', $period, count($headers));
        $this->writeTableHeaders($sheet, $headers, $startRow);

        if (is_array($sheets)) {
            usort($sheets, static function ($a, $b) {
                $branchA = strtolower(trim((string) ($a->branch_name ?? '')));
                $branchB = strtolower(trim((string) ($b->branch_name ?? '')));
                if ($branchA !== $branchB) {
                    return $branchA <=> $branchB;
                }

                $nameA = strtolower(trim((string) (($a->first_name ?? '') . ' ' . ($a->father_name ?? '') . ' ' . ($a->grand_father_name ?? ''))));
                $nameB = strtolower(trim((string) (($b->first_name ?? '') . ' ' . ($b->father_name ?? '') . ' ' . ($b->grand_father_name ?? ''))));
                return $nameA <=> $nameB;
            });
        }

        $sheetIds = [];
        foreach (($sheets ?? []) as $s) {
            $sid = (int) ($s->id ?? 0);
            if ($sid > 0) {
                $sheetIds[$sid] = true;
            }
        }
        $sheetIds = array_keys($sheetIds);

        $benefitGroupTotalsBySheetId = [];
        foreach ($sheetIds as $sid) {
            $benefitGroupTotalsBySheetId[$sid] = $benefitGroupTotalsTemplate;
        }

        if (! empty($sheetIds)) {
            $benefitTypes = $this->benefitTypesModel->getNameToGroupMappings();

            $benefitTypeNameToGroupIds = [];
            foreach (($benefitTypes ?? []) as $bt) {
                $name = strtolower(trim((string) ($bt->name ?? '')));
                if ($name === '') {
                    continue;
                }
                $benefitId = (int) ($bt->benefit_id ?? 0);
                if ($benefitId > 0) {
                    $benefitTypeNameToGroupIds[$name][] = $benefitId;
                }
            }

            $snapshots = $this->payrollSheetsModel->getBenefitSnapshotsForSheets($sheetIds);
            foreach (($snapshots ?? []) as $snapshot) {
                $sid = (int) ($snapshot->payroll_sheet_id ?? 0);
                if ($sid < 1 || ! isset($benefitGroupTotalsBySheetId[$sid])) {
                    continue;
                }

                $benefitName = strtolower(trim((string) ($snapshot->benefit_name ?? '')));
                $groupIds = $benefitTypeNameToGroupIds[$benefitName] ?? [];
                
                foreach ($groupIds as $groupId) {
                    if (array_key_exists($groupId, $benefitGroupTotalsBySheetId[$sid])) {
                        $benefitGroupTotalsBySheetId[$sid][$groupId] += (float) ($snapshot->amount ?? 0);
                    }
                }
            }
        }

        $row = $startRow + 1;
        $sn = 1;
        $currentBranch = null;
        $branchTotals = null;
        $grandTotals = [
            'taxable_income' => 0.0,
            'income_tax'     => 0.0,
            'other_deductions'=> 0.0,
            'net_pay'        => 0.0,
            'benefits_groups' => $benefitGroupTotalsTemplate,
        ];

        foreach ($sheets as $s) {
            $branchName = trim((string) ($s->branch_name ?? ''));
            $branchLabel = $branchName !== '' ? strtoupper($branchName) : 'NO BRANCH';

            if ($branchLabel !== $currentBranch) {
                if ($currentBranch !== null && is_array($branchTotals)) {
                    $lastCol = $this->columnLetterFromIndex(count($headers));
                    $sheet->mergeCells('A' . $row . ':C' . $row);
                    $sheet->setCellValue('A' . $row, 'SUBTOTAL');
                    
                    $colIdx = 8;
                    foreach ($benefitGroupCols as $groupCol) {
                        $gid = (int) ($groupCol['id'] ?? 0);
                        $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $branchTotals['benefits_groups'][$gid]);
                        $colIdx++;
                    }
                    $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $branchTotals['taxable_income']);
                    $sheet->setCellValue($this->columnLetterFromIndex($colIdx + 1) . $row, $branchTotals['income_tax']);
                    $sheet->setCellValue($this->columnLetterFromIndex($colIdx + 2) . $row, $branchTotals['other_deductions']);
                    $sheet->setCellValue($this->columnLetterFromIndex($colIdx + 3) . $row, $branchTotals['net_pay']);

                    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
                    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
                    $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $row++;
                }

                $this->writeGroupRow($sheet, $row, count($headers), $branchLabel);
                $currentBranch = $branchLabel;
                $branchTotals = [
                    'taxable_income' => 0.0,
                    'income_tax'     => 0.0,
                    'other_deductions'=> 0.0,
                    'net_pay'        => 0.0,
                    'benefits_groups' => $benefitGroupTotalsTemplate,
                ];
                $row++;
            }

            $taxableIncome = (float) ($s->taxable_income ?? 0);
            $incomeTax = (float) ($s->income_tax ?? 0);
            $otherDeductions = (float) ($s->other_deductions ?? 0);
            $netPay = (float) ($s->net_pay ?? 0);
            
            $hireDate = !empty($s->employment_date) ? date('d/m/Y', strtotime($s->employment_date)) : '';
            $terminationDate = !empty($s->terminated_date) ? date('d/m/Y', strtotime($s->terminated_date)) : '';
            $basicSalary = (float) ($s->basic_salary ?? 0);
            $overtimePay = (float) ($s->overtime_pay ?? 0);

            $sid = (int) ($s->id ?? 0);
            $benefitGroupsForSheet = $benefitGroupTotalsBySheetId[$sid] ?? $benefitGroupTotalsTemplate;

            if (is_array($branchTotals)) {
                $branchTotals['taxable_income'] += $taxableIncome;
                $branchTotals['income_tax'] += $incomeTax;
                $branchTotals['other_deductions'] += $otherDeductions;
                $branchTotals['net_pay'] += $netPay;
                foreach ($benefitGroupCols as $groupCol) {
                    $gid = (int) ($groupCol['id'] ?? 0);
                    $branchTotals['benefits_groups'][$gid] += (float) ($benefitGroupsForSheet[$gid] ?? 0);
                }
            }

            $grandTotals['taxable_income'] += $taxableIncome;
            $grandTotals['income_tax'] += $incomeTax;
            $grandTotals['other_deductions'] += $otherDeductions;
            $grandTotals['net_pay'] += $netPay;
            foreach ($benefitGroupCols as $groupCol) {
                $gid = (int) ($groupCol['id'] ?? 0);
                $grandTotals['benefits_groups'][$gid] += (float) ($benefitGroupsForSheet[$gid] ?? 0);
            }

            $rowData = [
                $sn,
                $s->tin_number ?? '',
                strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? ''))),
                $hireDate,
                $terminationDate,
                $basicSalary,
                $overtimePay,
            ];

            foreach ($benefitGroupCols as $groupCol) {
                $gid = (int) ($groupCol['id'] ?? 0);
                $rowData[] = (float) ($benefitGroupsForSheet[$gid] ?? 0);
            }

            $rowData[] = $taxableIncome;
            $rowData[] = $incomeTax;
            $rowData[] = $otherDeductions;
            $rowData[] = $netPay;

            $sheet->fromArray($rowData, null, 'A' . $row);

            $sheet->setCellValueExplicit(
                'B' . $row,
                (string) ($s->tin_number ?? ''),
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $row++;
            $sn++;
        }

        if ($currentBranch !== null && is_array($branchTotals)) {
            $lastCol = $this->columnLetterFromIndex(count($headers));
            $sheet->mergeCells('A' . $row . ':C' . $row);
            $sheet->setCellValue('A' . $row, 'SUBTOTAL');
            
            $colIdx = 8;
            foreach ($benefitGroupCols as $groupCol) {
                $gid = (int) ($groupCol['id'] ?? 0);
                $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $branchTotals['benefits_groups'][$gid]);
                $colIdx++;
            }
            $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $branchTotals['taxable_income']);
            $sheet->setCellValue($this->columnLetterFromIndex($colIdx + 1) . $row, $branchTotals['income_tax']);
            $sheet->setCellValue($this->columnLetterFromIndex($colIdx + 2) . $row, $branchTotals['other_deductions']);
            $sheet->setCellValue($this->columnLetterFromIndex($colIdx + 3) . $row, $branchTotals['net_pay']);

            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $row++;
        }

        $lastCol = $this->columnLetterFromIndex(count($headers));
        $sheet->mergeCells('A' . $row . ':C' . $row);
        $sheet->setCellValue('A' . $row, 'GRAND TOTAL');
        
        $colIdx = 8;
        foreach ($benefitGroupCols as $groupCol) {
            $gid = (int) ($groupCol['id'] ?? 0);
            $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $grandTotals['benefits_groups'][$gid]);
            $colIdx++;
        }
        $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $grandTotals['taxable_income']);
        $sheet->setCellValue($this->columnLetterFromIndex($colIdx + 1) . $row, $grandTotals['income_tax']);
        $sheet->setCellValue($this->columnLetterFromIndex($colIdx + 2) . $row, $grandTotals['other_deductions']);
        $sheet->setCellValue($this->columnLetterFromIndex($colIdx + 3) . $row, $grandTotals['net_pay']);
        
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);

        $endRow = $row;
        $sheet->getStyle('B' . ($startRow + 1) . ':B' . $endRow)
            ->getNumberFormat()
            ->setFormatCode('@');

        $moneyCols = ['F', 'G'];
        $colIdx = 8;
        foreach ($benefitGroupCols as $groupCol) {
            $moneyCols[] = $this->columnLetterFromIndex($colIdx);
            $colIdx++;
        }
        $moneyCols[] = $this->columnLetterFromIndex($colIdx);
        $moneyCols[] = $this->columnLetterFromIndex($colIdx + 1);
        $moneyCols[] = $this->columnLetterFromIndex($colIdx + 2);
        $moneyCols[] = $this->columnLetterFromIndex($colIdx + 3);

        $this->applyMoneyNumberFormats($sheet, $startRow + 1, $endRow, $moneyCols);
        $this->applyTableGrid($sheet, $startRow, $endRow, 1, count($headers));
        $this->autoSizeColumns($sheet, 1, count($headers));
    }

private function exportPension($sheet, $sheets, $period)
{
    // Fetch benefit groups marked for pension 
    $benefitGroups = $this->benefitsModel->getGroupsByIncludeIn('pension', 'DESC');

    $benefitGroupCols = [];
    foreach (($benefitGroups ?? []) as $g) {
        $gid = (int) ($g->id ?? 0);
        if ($gid > 0) {
            $benefitGroupCols[] = [
                'id'    => $gid,
                'label' => (string) ($g->name ?? ''),
            ];
        }
    }

    $benefitGroupTotalsTemplate = [];
    foreach ($benefitGroupCols as $groupCol) {
        $benefitGroupTotalsTemplate[(int) $groupCol['id']] = 0.0;
    }

    $headers = ['#', 'Employee TIN', 'Employee Full Name', 'PID', 'Start Date', 'End Date', 'Basic Salary', 'Employee Amount', 'Employer Amount', 'Total Amount'];
    
    foreach ($benefitGroupCols as $groupCol) {
        $headers[] = $groupCol['label'];
    }

    $startRow = $this->applyExportTemplate($sheet, 'Pension', $period, count($headers));
    $this->writeTableHeaders($sheet, $headers, $startRow);

    if (is_array($sheets)) {
        usort($sheets, static function ($a, $b) {
            $branchA = strtolower(trim((string) ($a->branch_name ?? '')));
            $branchB = strtolower(trim((string) ($b->branch_name ?? '')));
            if ($branchA !== $branchB) {
                return $branchA <=> $branchB;
            }

            $nameA = strtolower(trim((string) (($a->first_name ?? '') . ' ' . ($a->father_name ?? '') . ' ' . ($a->grand_father_name ?? ''))));
            $nameB = strtolower(trim((string) (($b->first_name ?? '') . ' ' . ($b->father_name ?? '') . ' ' . ($b->grand_father_name ?? ''))));
            return $nameA <=> $nameB;
        });
    }

    $sheetIds = [];
    foreach (($sheets ?? []) as $s) {
        $sid = (int) ($s->id ?? 0);
        if ($sid > 0) {
            $sheetIds[$sid] = true;
        }
    }
    $sheetIds = array_keys($sheetIds);

    $benefitGroupTotalsBySheetId = [];
    foreach ($sheetIds as $sid) {
        $benefitGroupTotalsBySheetId[$sid] = $benefitGroupTotalsTemplate;
    }

    if (! empty($sheetIds)) {
        $benefitTypes = $this->benefitTypesModel->getNameToGroupMappings();

        $benefitTypeNameToGroupIds = [];
        foreach (($benefitTypes ?? []) as $bt) {
            $name = strtolower(trim((string) ($bt->name ?? '')));
            if ($name === '') continue;
            $benefitId = (int) ($bt->benefit_id ?? 0);
            if ($benefitId > 0) {
                $benefitTypeNameToGroupIds[$name][] = $benefitId;
            }
        }

        $snapshots = $this->payrollSheetsModel->getBenefitSnapshotsForSheets($sheetIds);
        foreach (($snapshots ?? []) as $snapshot) {
            $sid = (int) ($snapshot->payroll_sheet_id ?? 0);
            if ($sid < 1 || ! isset($benefitGroupTotalsBySheetId[$sid])) continue;

            $benefitName = strtolower(trim((string) ($snapshot->benefit_name ?? '')));
            $groupIds = $benefitTypeNameToGroupIds[$benefitName] ?? [];
            
            foreach ($groupIds as $groupId) {
                if (array_key_exists($groupId, $benefitGroupTotalsBySheetId[$sid])) {
                    $benefitGroupTotalsBySheetId[$sid][$groupId] += (float) ($snapshot->amount ?? 0);
                }
            }
        }
    }

    $row = $startRow + 1;
    $sn = 1;
    $currentBranch = null;
    $branchTotals = null;
    $grandTotals = [
        'basic_salary' => 0.0,
        'employee_amount' => 0.0,
        'employer_amount' => 0.0,
        'total_amount' => 0.0,
        'benefits_groups' => $benefitGroupTotalsTemplate,
    ];

    foreach ($sheets as $s) {
        $branchName = trim((string) ($s->branch_name ?? ''));
        $branchLabel = $branchName !== '' ? strtoupper($branchName) : 'NO BRANCH';

        if ($branchLabel !== $currentBranch) {
            if ($currentBranch !== null && is_array($branchTotals)) {
                $lastCol = $this->columnLetterFromIndex(count($headers));
                $sheet->mergeCells('A' . $row . ':B' . $row);
                $sheet->setCellValue('A' . $row, 'SUBTOTAL');
                $sheet->setCellValue('G' . $row, $branchTotals['basic_salary']);
                $sheet->setCellValue('H' . $row, $branchTotals['employee_amount']);
                $sheet->setCellValue('I' . $row, $branchTotals['employer_amount']);
                $sheet->setCellValue('J' . $row, $branchTotals['total_amount']);
                
                $colIdx = 11;
                foreach ($benefitGroupCols as $groupCol) {
                    $gid = (int) ($groupCol['id'] ?? 0);
                    $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $branchTotals['benefits_groups'][$gid]);
                    $colIdx++;
                }

                $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
                $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $row++;
            }

            $this->writeGroupRow($sheet, $row, count($headers), $branchLabel);
            $currentBranch = $branchLabel;
            $branchTotals = [
                'basic_salary' => 0.0,
                'employee_amount' => 0.0,
                'employer_amount' => 0.0,
                'total_amount' => 0.0,
                'benefits_groups' => $benefitGroupTotalsTemplate,
            ];
            $row++;
        }

        $empAmount = (float) ($s->pension_employee_amount ?? $s->pension_employee ?? 0);
        $emprAmount = (float) ($s->pension_employer_amount ?? $s->pension_employer ?? 0);
        
        if ($empAmount == 0 && $emprAmount == 0) {
            continue;
        }

        $basicSalary = (float) ($s->basic_salary ?? 0);
        
        $hireDate = !empty($s->employment_date) ? date('d/m/Y', strtotime($s->employment_date)) : '';
        $terminationDate = !empty($s->terminated_date) ? date('d/m/Y', strtotime($s->terminated_date)) : '';
        
        $sid = (int) ($s->id ?? 0);
        $benefitGroupsForSheet = $benefitGroupTotalsBySheetId[$sid] ?? $benefitGroupTotalsTemplate;

        if (is_array($branchTotals)) {
            $branchTotals['basic_salary'] += $basicSalary;
            $branchTotals['employee_amount'] += $empAmount;
            $branchTotals['employer_amount'] += $emprAmount;
            $branchTotals['total_amount'] += ($empAmount + $emprAmount);
            foreach ($benefitGroupCols as $groupCol) {
                $gid = (int) ($groupCol['id'] ?? 0);
                $branchTotals['benefits_groups'][$gid] += (float) ($benefitGroupsForSheet[$gid] ?? 0);
            }
        }

        $grandTotals['basic_salary'] += $basicSalary;
        $grandTotals['employee_amount'] += $empAmount;
        $grandTotals['employer_amount'] += $emprAmount;
        $grandTotals['total_amount'] += ($empAmount + $emprAmount);
        foreach ($benefitGroupCols as $groupCol) {
            $gid = (int) ($groupCol['id'] ?? 0);
            $grandTotals['benefits_groups'][$gid] += (float) ($benefitGroupsForSheet[$gid] ?? 0);
        }

        $rowData = [
            $sn,
            $s->tin_number ?? '',
            strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? ''))),
            $s->pension_id_number ?? '', // PID
            $hireDate,
            $terminationDate,
            $basicSalary,
            $empAmount,
            $emprAmount,
            $empAmount + $emprAmount,
        ];

        foreach ($benefitGroupCols as $groupCol) {
            $gid = (int) ($groupCol['id'] ?? 0);
            $rowData[] = (float) ($benefitGroupsForSheet[$gid] ?? 0);
        }

        $sheet->fromArray($rowData, null, 'A' . $row);

        $sheet->setCellValueExplicit(
            'B' . $row,
            (string) ($s->tin_number ?? ''),
            \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
        );

        $row++;
        $sn++;
    }

    if ($currentBranch !== null && is_array($branchTotals)) {
        $lastCol = $this->columnLetterFromIndex(count($headers));
        $sheet->mergeCells('A' . $row . ':B' . $row);
        $sheet->setCellValue('A' . $row, 'SUBTOTAL');
        $sheet->setCellValue('G' . $row, $branchTotals['basic_salary']);
        $sheet->setCellValue('H' . $row, $branchTotals['employee_amount']);
        $sheet->setCellValue('I' . $row, $branchTotals['employer_amount']);
        $sheet->setCellValue('J' . $row, $branchTotals['total_amount']);
        
        $colIdx = 11;
        foreach ($benefitGroupCols as $groupCol) {
            $gid = (int) ($groupCol['id'] ?? 0);
            $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $branchTotals['benefits_groups'][$gid]);
            $colIdx++;
        }

        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $row++;
    }

    $lastCol = $this->columnLetterFromIndex(count($headers));
    $sheet->mergeCells('A' . $row . ':B' . $row);
    $sheet->setCellValue('A' . $row, 'GRAND TOTAL');
    $sheet->setCellValue('G' . $row, $grandTotals['basic_salary']);
    $sheet->setCellValue('H' . $row, $grandTotals['employee_amount']);
    $sheet->setCellValue('I' . $row, $grandTotals['employer_amount']);
    $sheet->setCellValue('J' . $row, $grandTotals['total_amount']);
    
    $colIdx = 11;
    foreach ($benefitGroupCols as $groupCol) {
        $gid = (int) ($groupCol['id'] ?? 0);
        $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $grandTotals['benefits_groups'][$gid]);
        $colIdx++;
    }

    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);

    $endRow = $row;
    $sheet->getStyle('B' . ($startRow + 1) . ':B' . $endRow)
        ->getNumberFormat()
        ->setFormatCode('@');

    $moneyCols = ['G', 'H', 'I', 'J'];
    $colIdx = 11;
    foreach ($benefitGroupCols as $groupCol) {
        $moneyCols[] = $this->columnLetterFromIndex($colIdx);
        $colIdx++;
    }

    $this->applyMoneyNumberFormats($sheet, $startRow + 1, $endRow, $moneyCols);
    $this->applyTableGrid($sheet, $startRow, $endRow, 1, count($headers));
    $this->autoSizeColumns($sheet, 1, count($headers));
}
    private function exportProvidentFund($sheet, $sheets, $period)
    {
        // Fetch benefit groups marked for provident-fund (Reverse order as requested)
        $benefitGroups = $this->benefitsModel->getGroupsByIncludeIn('provident-fund', 'DESC');

        $benefitGroupCols = [];
        foreach (($benefitGroups ?? []) as $g) {
            $gid = (int) ($g->id ?? 0);
            if ($gid > 0) {
                $benefitGroupCols[] = [
                    'id'    => $gid,
                    'label' => (string) ($g->name ?? ''),
                ];
            }
        }

        $benefitGroupTotalsTemplate = [];
        foreach ($benefitGroupCols as $groupCol) {
            $benefitGroupTotalsTemplate[(int) $groupCol['id']] = 0.0;
        }

        $headers = ['#', 'Employee TIN', 'Employee Full Name', 'Start Date', 'End Date', 'Basic Salary', 'Employee Contribution', 'Employer Contribution'];
        foreach ($benefitGroupCols as $groupCol) {
            $headers[] = $groupCol['label'];
        }

        $startRow = $this->applyExportTemplate($sheet, 'Provident Fund', $period, count($headers));
        $this->writeTableHeaders($sheet, $headers, $startRow);

        if (is_array($sheets)) {
            usort($sheets, static function ($a, $b) {
                $branchA = strtolower(trim((string) ($a->branch_name ?? '')));
                $branchB = strtolower(trim((string) ($b->branch_name ?? '')));
                if ($branchA !== $branchB) {
                    return $branchA <=> $branchB;
                }

                $nameA = strtolower(trim((string) (($a->first_name ?? '') . ' ' . ($a->father_name ?? '') . ' ' . ($a->grand_father_name ?? ''))));
                $nameB = strtolower(trim((string) (($b->first_name ?? '') . ' ' . ($b->father_name ?? '') . ' ' . ($b->grand_father_name ?? ''))));
                return $nameA <=> $nameB;
            });
        }

        $sheetIds = [];
        foreach (($sheets ?? []) as $s) {
            $sid = (int) ($s->id ?? 0);
            if ($sid > 0) {
                $sheetIds[$sid] = true;
            }
        }
        $sheetIds = array_keys($sheetIds);

        $benefitGroupTotalsBySheetId = [];
        foreach ($sheetIds as $sid) {
            $benefitGroupTotalsBySheetId[$sid] = $benefitGroupTotalsTemplate;
        }

        if (! empty($sheetIds)) {
            $benefitTypes = $this->benefitTypesModel->getNameToGroupMappings();

            $benefitTypeNameToGroupIds = [];
            foreach (($benefitTypes ?? []) as $bt) {
                $name = strtolower(trim((string) ($bt->name ?? '')));
                if ($name === '') continue;
                $benefitId = (int) ($bt->benefit_id ?? 0);
                if ($benefitId > 0) {
                    $benefitTypeNameToGroupIds[$name][] = $benefitId;
                }
            }

            $snapshots = $this->payrollSheetsModel->getBenefitSnapshotsForSheets($sheetIds);
            foreach (($snapshots ?? []) as $snapshot) {
                $sid = (int) ($snapshot->payroll_sheet_id ?? 0);
                if ($sid < 1 || ! isset($benefitGroupTotalsBySheetId[$sid])) continue;

                $benefitName = strtolower(trim((string) ($snapshot->benefit_name ?? '')));
                $groupIds = $benefitTypeNameToGroupIds[$benefitName] ?? [];
                
                foreach ($groupIds as $groupId) {
                    if (array_key_exists($groupId, $benefitGroupTotalsBySheetId[$sid])) {
                        $benefitGroupTotalsBySheetId[$sid][$groupId] += (float) ($snapshot->amount ?? 0);
                    }
                }
            }
        }

        $row = $startRow + 1;
        $sn = 1;
        $currentBranch = null;
        $branchTotals = null;
        $grandTotals = [
            'basic_salary' => 0.0,
            'employee'     => 0.0,
            'employer'     => 0.0,
            'benefits_groups' => $benefitGroupTotalsTemplate,
        ];

        foreach ($sheets as $s) {
            $branchName = trim((string) ($s->branch_name ?? ''));
            $branchLabel = $branchName !== '' ? strtoupper($branchName) : 'NO BRANCH';

            if ($branchLabel !== $currentBranch) {
                if ($currentBranch !== null && is_array($branchTotals)) {
                    $lastCol = $this->columnLetterFromIndex(count($headers));
                    $sheet->mergeCells('A' . $row . ':C' . $row);
                    $sheet->setCellValue('A' . $row, 'SUBTOTAL');
                    $sheet->setCellValue('F' . $row, $branchTotals['basic_salary'] ?? 0);
                    $sheet->setCellValue('G' . $row, $branchTotals['employee'] ?? 0);
                    $sheet->setCellValue('H' . $row, $branchTotals['employer'] ?? 0);
                    
                    $colIdx = 9;
                    foreach ($benefitGroupCols as $groupCol) {
                        $gid = (int) ($groupCol['id'] ?? 0);
                        $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $branchTotals['benefits_groups'][$gid]);
                        $colIdx++;
                    }

                    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
                    $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
                    $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $row++;
                }

                $this->writeGroupRow($sheet, $row, count($headers), $branchLabel);
                $currentBranch = $branchLabel;
                $branchTotals = [
                    'basic_salary' => 0.0,
                    'employee'     => 0.0,
                    'employer'     => 0.0,
                    'benefits_groups' => $benefitGroupTotalsTemplate,
                ];
                $row++;
            }

            $basicSalary = (float) ($s->basic_salary ?? 0);
            $hireDate = !empty($s->employment_date) ? date('d/m/Y', strtotime($s->employment_date)) : '';
            $terminationDate = !empty($s->terminated_date) ? date('d/m/Y', strtotime($s->terminated_date)) : '';
            $empContribution  = $s->provident_fund_employee_share_amount ?? $s->provident_fund_employee_amount ?? $s->provident_fund_employee ?? 0;
            $emprContribution = $s->provident_fund_employer_share_amount ?? $s->provident_fund_employer_amount ?? $s->provident_fund_employer ?? 0;
            $empContribution = (float) $empContribution;
            $emprContribution = (float) $emprContribution;

            $sid = (int) ($s->id ?? 0);
            $benefitGroupsForSheet = $benefitGroupTotalsBySheetId[$sid] ?? $benefitGroupTotalsTemplate;

            if (is_array($branchTotals)) {
                $branchTotals['basic_salary'] += $basicSalary;
                $branchTotals['employee'] += $empContribution;
                $branchTotals['employer'] += $emprContribution;
                foreach ($benefitGroupCols as $groupCol) {
                    $gid = (int) ($groupCol['id'] ?? 0);
                    $branchTotals['benefits_groups'][$gid] += (float) ($benefitGroupsForSheet[$gid] ?? 0);
                }
            }

            $grandTotals['basic_salary'] += $basicSalary;
            $grandTotals['employee'] += $empContribution;
            $grandTotals['employer'] += $emprContribution;
            foreach ($benefitGroupCols as $groupCol) {
                $gid = (int) ($groupCol['id'] ?? 0);
                $grandTotals['benefits_groups'][$gid] += (float) ($benefitGroupsForSheet[$gid] ?? 0);
            }

            $rowData = [
                $sn,
                $s->tin_number ?? '',
                strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? ''))),
                $hireDate,
                $terminationDate,
                $basicSalary,
                $empContribution,
                $emprContribution,
            ];

            foreach ($benefitGroupCols as $groupCol) {
                $gid = (int) ($groupCol['id'] ?? 0);
                $rowData[] = (float) ($benefitGroupsForSheet[$gid] ?? 0);
            }

            $sheet->fromArray($rowData, null, 'A' . $row);

            $sheet->setCellValueExplicit(
                'B' . $row,
                (string) ($s->tin_number ?? ''),
                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
            );

            $row++;
            $sn++;
        }

        if ($currentBranch !== null && is_array($branchTotals)) {
            $lastCol = $this->columnLetterFromIndex(count($headers));
            $sheet->mergeCells('A' . $row . ':C' . $row);
            $sheet->setCellValue('A' . $row, 'SUBTOTAL');
            $sheet->setCellValue('F' . $row, $branchTotals['basic_salary'] ?? 0);
            $sheet->setCellValue('G' . $row, $branchTotals['employee'] ?? 0);
            $sheet->setCellValue('H' . $row, $branchTotals['employer'] ?? 0);
            
            $colIdx = 9;
            foreach ($benefitGroupCols as $groupCol) {
                $gid = (int) ($groupCol['id'] ?? 0);
                $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $branchTotals['benefits_groups'][$gid]);
                $colIdx++;
            }

            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFF2F2F2');
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $row++;
        }

        $lastCol = $this->columnLetterFromIndex(count($headers));
        $sheet->mergeCells('A' . $row . ':C' . $row);
        $sheet->setCellValue('A' . $row, 'GRAND TOTAL');
        $sheet->setCellValue('F' . $row, $grandTotals['basic_salary']);
        $sheet->setCellValue('G' . $row, $grandTotals['employee']);
        $sheet->setCellValue('H' . $row, $grandTotals['employer']);
        
        $colIdx = 9;
        foreach ($benefitGroupCols as $groupCol) {
            $gid = (int) ($groupCol['id'] ?? 0);
            $sheet->setCellValue($this->columnLetterFromIndex($colIdx) . $row, $grandTotals['benefits_groups'][$gid]);
            $colIdx++;
        }

        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);

        $endRow = $row;
        $sheet->getStyle('B' . ($startRow + 1) . ':B' . $endRow)
            ->getNumberFormat()
            ->setFormatCode('@');

        $moneyCols = ['F', 'G', 'H'];
        $colIdx = 9;
        foreach ($benefitGroupCols as $groupCol) {
            $moneyCols[] = $this->columnLetterFromIndex($colIdx);
            $colIdx++;
        }

        $this->applyMoneyNumberFormats($sheet, $startRow + 1, $endRow, $moneyCols);
        $this->applyTableGrid($sheet, $startRow, $endRow, 1, count($headers));
        $this->autoSizeColumns($sheet, 1, count($headers));
    }

    private function exportDynamicBenefit($sheet, array $sheets, $period, array $benefits, string $benefitSlug)
    {
        $headers = ['#', 'Employee Name', 'Branch', 'Department', 'Amount', 'Taxable'];

        $benefitTitle = ucwords(str_replace('-', ' ', $benefitSlug)) . ' Summary';
        $startRow = $this->applyExportTemplate($sheet, $benefitTitle, $period, count($headers));
        $this->writeTableHeaders($sheet, $headers, $startRow);

        $toSlug = static fn(string $name): string => preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($name)));

        $sheetByEmployee = [];
        foreach ($sheets as $s) {
            $sheetByEmployee[$s->employee_id] = $s;
        }

        $filtered = array_values(array_filter($benefits, static fn($b) => $toSlug((string) ($b->benefit_name ?? '')) === $benefitSlug));

        $row = $startRow + 1;
        $total = 0;
        $sn = 1;
        foreach ($filtered as $b) {
            $s = $sheetByEmployee[$b->employee_id] ?? null;

            $employeeName = $s
                ? strtoupper(trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? '')))
                : 'N/A';

            $branchName = $s->branch_name ?? 'N/A';
            $deptName   = $s->department_name ?? 'N/A';
            $amount     = (float) ($b->amount ?? ($b->default_amount ?? 0));
            $taxable    = ! empty($b->is_taxable) ? 'Yes' : 'No';

            $sheet->fromArray([
                $sn,
                $employeeName,
                $branchName,
                $deptName,
                $amount,
                $taxable,
            ], null, 'A' . $row);

            $total += $amount;
            $row++;
            $sn++;
        }

        $sheet->fromArray(['', '', '', '', 'Total:', $total, ''], null, 'A' . $row);
        $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':F' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFF2F2F2');

        $endRow = $row;
        $this->applyMoneyNumberFormats($sheet, $startRow + 1, $endRow, ['E']);
        $this->applyTableGrid($sheet, $startRow, $endRow, 1, count($headers));
        $this->autoSizeColumns($sheet, 1, count($headers));
    }

private function exportDynamicBenefitGroup($sheet, array $sheets, $period, array $benefits, string $groupSlug)
{
    $headers = ['#', 'Employee Full Name', 'Amount'];

    $benefitTypeRows = $this->benefitTypesModel->getNameToGroupMappings();

    $benefitTypeNameToGroupIds = [];
    foreach (($benefitTypeRows ?? []) as $bt) {
        $name = strtolower(trim((string) ($bt->name ?? '')));
        if ($name === '') {
            continue;
        }
        $benefitId = (int) ($bt->benefit_id ?? 0);
        if ($benefitId > 0) {
            $benefitTypeNameToGroupIds[$name][] = $benefitId;
        }
    }

    $groupRows = $this->benefitsModel->getBenefitGroupsForPayroll();

    $groupIdToSlug = [];
    $groupIdToLabel = [];
    foreach (($groupRows ?? []) as $g) {
        $gid = (int) ($g->id ?? 0);
        if ($gid < 1) {
            continue;
        }
        $label = (string) ($g->name ?? '');
        $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($label)));
        $groupIdToSlug[$gid] = $slug;
        $groupIdToLabel[$gid] = $label;
    }

    $targetGroupId = null;
    foreach ($groupIdToSlug as $gid => $slug) {
        if ($slug === $groupSlug) {
            $targetGroupId = (int) $gid;
            break;
        }
    }

    if ($targetGroupId === null) {
        $reportTitle = ucwords(str_replace('-', ' ', $groupSlug)) . ' Summary';
        $startRow = $this->applyExportTemplate($sheet, $reportTitle, $period, count($headers));
        $this->writeTableHeaders($sheet, $headers, $startRow);
        $row = $startRow + 1;
        $sheet->fromArray(['No data found for this benefit group'], null, 'A' . $row);
        $this->autoSizeColumns($sheet, 1, count($headers));
        return;
    }

    $titleLabel = (string) ($groupIdToLabel[$targetGroupId] ?? '');
    $reportTitle = $titleLabel . ' Summary';

    $startRow = $this->applyExportTemplate($sheet, $reportTitle, $period, count($headers));
    $this->writeTableHeaders($sheet, $headers, $startRow);

    $totalsByEmployee = [];
    foreach (($benefits ?? []) as $b) {
        $employeeId = (int) ($b->employee_id ?? 0);
        if ($employeeId < 1) {
            continue;
        }

        $benefitName = strtolower(trim((string) ($b->benefit_name ?? '')));
        
        $groupIds = $benefitTypeNameToGroupIds[$benefitName] ?? [];
        
        if (! in_array($targetGroupId, $groupIds)) {
            continue;
        }

        if (! isset($totalsByEmployee[$employeeId])) {
            $totalsByEmployee[$employeeId] = 0.0;
        }

        $totalsByEmployee[$employeeId] += (float) ($b->amount ?? ($b->default_amount ?? 0));
    }

    foreach ($sheets as $s) {
        $employeeId = (int) ($s->employee_id ?? 0);
        $s->benefit_amount = $totalsByEmployee[$employeeId] ?? 0.0;
    }

    if (is_array($sheets)) {
        usort($sheets, static function ($a, $b) {
            $branchA = strtolower(trim((string) ($a->branch_name ?? '')));
            $branchB = strtolower(trim((string) ($b->branch_name ?? '')));
            if ($branchA !== $branchB) {
                return $branchA <=> $branchB;
            }

            $nameA = strtolower(trim((string) (($a->first_name ?? '') . ' ' . ($a->father_name ?? '') . ' ' . ($a->grand_father_name ?? ''))));
            $nameB = strtolower(trim((string) (($b->first_name ?? '') . ' ' . ($b->father_name ?? '') . ' ' . ($b->grand_father_name ?? ''))));
            return $nameA <=> $nameB;
        });
    }

    $row = $startRow + 1;
    $sn = 1;
    $currentBranch = null;
    $branchTotal = null;
    $grandTotal = 0;

    foreach ($sheets as $s) {
        $branchName = trim((string) ($s->branch_name ?? ''));
        $branchLabel = $branchName !== '' ? strtoupper($branchName) : 'NO BRANCH';
        $amount = (float) ($s->benefit_amount ?? 0);

        if ($branchLabel !== $currentBranch) {
            if ($currentBranch !== null && $branchTotal !== null) {
                // Write branch subtotal
                $sheet->mergeCells('A' . $row . ':A' . $row);
                $sheet->setCellValue('A' . $row, 'SUBTOTAL');
                $sheet->setCellValue('C' . $row, $branchTotal);
                $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true);
                $sheet->getStyle('A' . $row . ':C' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFF2F2F2');
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $row++;
            }

            // Write branch header
            $this->writeGroupRow($sheet, $row, count($headers), $branchLabel);
            $currentBranch = $branchLabel;
            $branchTotal = 0;
            $row++;
        }

        $employeeName = strtoupper(trim(
            (string) ($s->first_name ?? '') . ' ' . 
            (string) ($s->father_name ?? '') . ' ' . 
            (string) ($s->grand_father_name ?? '')
        ));

        $sheet->fromArray([
            $sn,
            $employeeName,
            $amount,
        ], null, 'A' . $row);

        $branchTotal += $amount;
        $grandTotal += $amount;
        $row++;
        $sn++;
    }

    // Write final branch subtotal
    if ($currentBranch !== null && $branchTotal !== null) {
        $sheet->mergeCells('A' . $row . ':A' . $row);
        $sheet->setCellValue('A' . $row, 'SUBTOTAL');
        $sheet->setCellValue('C' . $row, $branchTotal);
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':C' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFF2F2F2');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $row++;
    }

    // Write grand total
    if ($sn > 1) {
        $sheet->mergeCells('A' . $row . ':A' . $row);
        $sheet->setCellValue('A' . $row, 'GRAND TOTAL');
        $sheet->setCellValue('C' . $row, $grandTotal);
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true);
        $endRow = $row;
    } else {
        $endRow = $startRow;
    }

    // Apply formatting
    if ($sn > 1) {
        $this->applyMoneyNumberFormats($sheet, $startRow + 1, $endRow, ['C']);
        $this->applyTableGrid($sheet, $startRow, $endRow, 1, count($headers));
    }
    $this->autoSizeColumns($sheet, 1, count($headers));
}
    private function exportDynamicDeduction($sheet, array $sheets, $period, array $deductions, string $deductionSlug)
    {
        $headers = ['#', 'Employee Name', 'Branch', 'Department', 'Amount'];

        $deductionTitle = ucwords(str_replace('-', ' ', $deductionSlug)) . ' Summary';
        $startRow = $this->applyExportTemplate($sheet, $deductionTitle, $period, count($headers));
        $this->writeTableHeaders($sheet, $headers, $startRow);

        $toSlug = static fn(string $name): string => preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($name)));

        $sheetByEmployee = [];
        foreach ($sheets as $s) {
            $sheetByEmployee[$s->employee_id] = $s;
        }

        $filtered = array_values(array_filter($deductions, static fn($d) => $toSlug((string) ($d->deduction_name ?? '')) === $deductionSlug));

        $row = $startRow + 1;
        $total = 0;
        $sn = 1;
        foreach ($filtered as $d) {
            $s = $sheetByEmployee[$d->employee_id] ?? null;

            $employeeName = $s
                ? trim((string) ($s->first_name ?? '') . ' ' . (string) ($s->father_name ?? '') . ' ' . (string) ($s->grand_father_name ?? ''))
                : 'N/A';

            $employeeName = strtoupper($employeeName);

            $branchName = $s->branch_name ?? 'N/A';
            $deptName   = $s->department_name ?? 'N/A';
            $amount     = (float) ($d->amount ?? 0);

            $sheet->fromArray([
                $sn,
                $employeeName,
                $branchName,
                $deptName,
                $amount,
            ], null, 'A' . $row);

            $total += $amount;
            $row++;
            $sn++;
        }

        $sheet->fromArray(['', '', '', 'Total:', $total], null, 'A' . $row);
        $sheet->getStyle('A' . $row . ':E' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':E' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFF2F2F2');

        $endRow = $row;
        $this->applyMoneyNumberFormats($sheet, $startRow + 1, $endRow, ['E']);
        $this->applyTableGrid($sheet, $startRow, $endRow, 1, count($headers));
        $this->autoSizeColumns($sheet, 1, count($headers));
    }

    private function addSignatureSection($sheet, $signatureInfo)
    {
        $lastRow = $sheet->getHighestRow();
        $startRow = $lastRow + 3;

        $preparedBy = trim(($signatureInfo->prepared_by_name ?? '') . ' ' . ($signatureInfo->prepared_by_lastname ?? ''));
        $preparedAt = $signatureInfo->prepared_at ?? '';

        $verifiedBy = trim(($signatureInfo->verified_by_name ?? '') . ' ' . ($signatureInfo->verified_by_lastname ?? ''));
        $verifiedAt = $signatureInfo->verified_at ?? '';

        $approvedBy = trim(($signatureInfo->approved_by_name ?? '') . ' ' . ($signatureInfo->approved_by_lastname ?? ''));
        $approvedAt = $signatureInfo->approved_at ?? '';

        $sheet->setCellValue('A' . $startRow, 'Prepared By:');
        $sheet->setCellValue('B' . $startRow, $preparedBy ?: 'N/A');
        if ($preparedAt) {
            $sheet->setCellValue('C' . $startRow, 'Date: ' . date('Y-m-d H:i', strtotime($preparedAt)));
        }

        if ($verifiedBy) {
            $sheet->setCellValue('A' . ($startRow + 1), 'Verified By:');
            $sheet->setCellValue('B' . ($startRow + 1), $verifiedBy);
            if ($verifiedAt) {
                $sheet->setCellValue('C' . ($startRow + 1), 'Date: ' . date('Y-m-d H:i', strtotime($verifiedAt)));
            }
        }

        if ($approvedBy) {
            $sheet->setCellValue('A' . ($startRow + 2), 'Approved By:');
            $sheet->setCellValue('B' . ($startRow + 2), $approvedBy);
            if ($approvedAt) {
                $sheet->setCellValue('C' . ($startRow + 2), 'Date: ' . date('Y-m-d H:i', strtotime($approvedAt)));
            }
        }

        $sheet->getStyle('A' . $startRow . ':A' . ($startRow + 2))->getFont()->setBold(true);
        $sheet->getStyle('A' . $startRow . ':C' . ($startRow + 2))->getFont()->setItalic(true);
    }

    private function applyExportTemplate($sheet, string $reportTitle, $period, int $columns): int
    {
        $sheet->setTitle(substr($reportTitle, 0, 31));

        $lastCol = $this->columnLetterFromIndex($columns);

        $sheet->getParent()->getDefaultStyle()->getFont()->setName('Calibri')->setSize(10);
        $sheet->getPageSetup()
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
            ->setFitToWidth(1)
            ->setFitToHeight(0);
        $sheet->getPageMargins()
            ->setTop(0.3)
            ->setBottom(0.3)
            ->setLeft(0.2)
            ->setRight(0.2);

        $sheet->mergeCells('A1:' . $lastCol . '1');
        $sheet->setCellValue('A1', strtoupper((string) $reportTitle));

        $sheet->mergeCells('A2:' . $lastCol . '2');
        $periodName = $period->period_name ?? '';
        $sheet->setCellValue('A2', strtoupper((string) $reportTitle) . ' - ' . $periodName);

        $sheet->getRowDimension(1)->setRowHeight(20);
        $sheet->getRowDimension(2)->setRowHeight(18);

        $sheet->getStyle('A1:' . $lastCol . '2')->getFont()->setBold(true);
        $sheet->getStyle('A1:' . $lastCol . '2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:' . $lastCol . '2')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $sheet->getStyle('A1:' . $lastCol . '2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFF2F2F2');

        return 4;
    }

    private function writeTableHeaders($sheet, array $headers, int $row): void
    {
        $sheet->fromArray($headers, null, 'A' . $row);
        $lastCol = $this->columnLetterFromIndex(count($headers));

        $sheet->getRowDimension($row)->setRowHeight(30);

        $range = 'A' . $row . ':' . $lastCol . $row;
        $sheet->getStyle($range)->getFont()->setBold(true);
        $sheet->getStyle($range)->getAlignment()->setWrapText(true);
        $sheet->getStyle($range)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($range)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle($range)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD9D9D9');

        $sheet->freezePane('A' . ($row + 1));
    }

    private function writeGroupedTwoRowHeaders($sheet, array $headers, array $groups, int $row): int
    {
        $colCount = count($headers);
        $lastCol  = $this->columnLetterFromIndex($colCount);

        $groupMap = [];
        foreach ($groups as $group) {
            $startIndex = (int) ($group['startIndex'] ?? 0);
            $endIndex   = (int) ($group['endIndex'] ?? 0);
            if ($startIndex < 1 || $endIndex < $startIndex) {
                continue;
            }
            for ($i = $startIndex; $i <= $endIndex; $i++) {
                $groupMap[$i] = $group;
            }
        }

        $sheet->getRowDimension($row)->setRowHeight(22);
        $sheet->getRowDimension($row + 1)->setRowHeight(28);

        $range = 'A' . $row . ':' . $lastCol . ($row + 1);
        $sheet->getStyle($range)->getFont()->setBold(true);
        $sheet->getStyle($range)->getAlignment()->setWrapText(true);
        $sheet->getStyle($range)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($range)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle($range)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD9D9D9');

        $writtenGroups = [];

        for ($i = 1; $i <= $colCount; $i++) {
            $col = $this->columnLetterFromIndex($i);

            if (! isset($groupMap[$i])) {
                $sheet->mergeCells($col . $row . ':' . $col . ($row + 1));
                $sheet->setCellValue($col . $row, $headers[$i - 1]);
                continue;
            }

            $group      = $groupMap[$i];
            $startIndex = (int) $group['startIndex'];
            $endIndex   = (int) $group['endIndex'];
            $groupKey   = $startIndex . '-' . $endIndex;

            if (! isset($writtenGroups[$groupKey])) {
                $startCol = $this->columnLetterFromIndex($startIndex);
                $endCol   = $this->columnLetterFromIndex($endIndex);
                $sheet->mergeCells($startCol . $row . ':' . $endCol . $row);
                $sheet->setCellValue($startCol . $row, (string) ($group['label'] ?? ''));
                $writtenGroups[$groupKey] = true;
            }

            $subIndex  = $i - $startIndex;
            $subLabels = (array) ($group['subLabels'] ?? []);
            $sheet->setCellValue($col . ($row + 1), $subLabels[$subIndex] ?? $headers[$i - 1]);
        }

        $sheet->freezePane('A' . ($row + 2));

        return $row + 1;
    }

    private function writeGroupRow($sheet, int $row, int $columns, string $label): void
    {
        $lastCol = $this->columnLetterFromIndex($columns);

        $sheet->mergeCells('A' . $row . ':' . $lastCol . $row);
        $sheet->setCellValue('A' . $row, $label);

        $sheet->getRowDimension($row)->setRowHeight(16);
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFFFFF00');
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
    }

    private function applyTableGrid($sheet, int $startRow, int $endRow, int $startColIndex, int $endColIndex): void
    {
        if ($endRow < $startRow) {
            return;
        }

        $startCol = $this->columnLetterFromIndex($startColIndex);
        $endCol   = $this->columnLetterFromIndex($endColIndex);
        $range    = $startCol . $startRow . ':' . $endCol . $endRow;

        $sheet->getStyle($range)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->getStyle($range)->getBorders()->getAllBorders()->getColor()->setARGB('FF000000');
    }

    private function applyMoneyNumberFormats($sheet, int $startRow, int $endRow, array $columns): void
    {
        if ($endRow < $startRow) {
            return;
        }

        foreach ($columns as $col) {
            $sheet->getStyle($col . $startRow . ':' . $col . $endRow)
                ->getNumberFormat()
                ->setFormatCode('#,##0.00');
        }
    }

    private function autoSizeColumns($sheet, int $startColIndex, int $endColIndex): void
    {
        for ($i = $startColIndex; $i <= $endColIndex; $i++) {
            $col = $this->columnLetterFromIndex($i);

            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    private function columnLetterFromIndex(int $index): string
    {
        $index = max(1, $index);
        $letters = '';
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $letters = chr(65 + $mod) . $letters;
            $index = intdiv($index - 1, 26);
        }
        return $letters;
    }
}