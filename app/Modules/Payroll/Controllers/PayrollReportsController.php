<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Modules\Company\Models\CompanyModel;
use App\Modules\Payroll\Models\PayrollSheetsModel;
use Psr\Log\LoggerInterface;

class PayrollReportsController extends AdminController
{
    protected $payrollPeriodsModel;
    protected $payrollSheetsModel;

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

        $db      = \Config\Database::connect();
        $builder = $db->table('payroll_sheets ps')
            ->select('COUNT(DISTINCT ps.employee_id) as totalEmployees,
                      SUM(ps.gross_pay) as totalGrossPay,
                      AVG(ps.net_pay) as avgNetPay,
                      SUM(ps.total_deductions) as totalDeductions')
            ->join('payroll_periods pp', 'pp.id = ps.payroll_period_id')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate);

        $result = $builder->get()->getRow();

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

        $db      = \Config\Database::connect();
        $builder = $db->table('payroll_periods pp')
            ->select('pp.period_name as label,
                      SUM(ps.gross_pay) as grossPay,
                      SUM(ps.net_pay) as netPay')
            ->join('payroll_sheets ps', 'ps.payroll_period_id = pp.id', 'left')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->groupBy('pp.id, pp.period_name, pp.start_date')
            ->orderBy('pp.start_date', 'ASC');

        $results = $builder->get()->getResult();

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

        $db      = \Config\Database::connect();
        $builder = $db->table('payroll_sheets ps')
            ->select('b.branch_name as label,
                      SUM(ps.gross_pay) as totalPay,
                      COUNT(DISTINCT ps.employee_id) as employeeCount')
            ->join('payroll_periods pp', 'pp.id = ps.payroll_period_id')
            ->join('employees e', 'e.id = ps.employee_id')
            ->join('branches b', 'b.id = e.branch_id')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->groupBy('b.id, b.branch_name')
            ->orderBy('totalPay', 'DESC');

        $results = $builder->get()->getResult();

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

        $db      = \Config\Database::connect();
        $builder = $db->table('payroll_sheets ps')
            ->select('d.title as label,
                      SUM(ps.gross_pay) as totalPay,
                      COUNT(DISTINCT ps.employee_id) as employeeCount')
            ->join('payroll_periods pp', 'pp.id = ps.payroll_period_id')
            ->join('employees e', 'e.id = ps.employee_id')
            ->join('departments d', 'd.id = e.department_id')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->groupBy('d.id, d.title')
            ->orderBy('totalPay', 'DESC');

        $results = $builder->get()->getResult();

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

    /**
     * Export payroll report (XLSX if PhpSpreadsheet is installed, otherwise CSV)
     */
    public function export(string $hashId)
    {
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);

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

            if (str_starts_with((string) $reportType, 'benefit-') || str_starts_with((string) $reportType, 'deduction-')) {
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
                            trim($s->first_name . ' ' . $s->father_name),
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
                    $headers = ['#', 'Employee Name', 'TIN', 'Branch', 'Taxable Income', 'Income Tax'];
                    $rows = [];
                    foreach ($sheets as $index => $s) {
                        $rows[] = [
                            $index + 1,
                            trim($s->first_name . ' ' . $s->father_name),
                            $s->tin_number ?? '',
                            $s->branch_name ?? '',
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
                            trim($s->first_name . ' ' . $s->father_name),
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
                            trim($s->first_name . ' ' . $s->father_name),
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
                                'Overtime Pay', 'Gross Pay', 'Pension Employee', 'Pension Employer',
                                'Taxable Income', 'Income Tax', 'Total Deductions', 'Net Pay'];
                    $rows = [];
                    foreach ($sheets as $index => $s) {
                        $rows[] = [
                            $index + 1,
                            trim($s->first_name . ' ' . $s->father_name),
                            $s->tin_number ?? '',
                            $s->branch_name ?? '',
                            $s->department_name ?? '',
                            $s->basic_salary,
                            $s->overtime_pay,
                            $s->gross_pay,
                            $s->pension_employee_amount,
                            $s->pension_employer_amount,
                            $s->taxable_income,
                            $s->income_tax,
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
                $this->exportBankSummary($sheet, $sheets, $period, $employeeBanks);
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
                $this->exportPayrollSheet($sheet, $sheets, $period);
                break;
        }

        if ($signatureInfo) {
            $this->addSignatureSection($sheet, $signatureInfo);
        }

        $filename = $reportType . '_' . $period->period_name . '_' . date('Y-m-d') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    private function outputCsv(string $filename, array $headers, array $rows): void
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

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
        $sheet->setTitle('Payroll Sheet');

        $headers = ['#', 'Employee Name', 'TIN', 'Branch', 'Department', 'Basic Salary',
                    'Overtime Pay', 'Gross Pay', 'Pension Employee', 'Pension Employer',
                    'Taxable Income', 'Income Tax', 'Total Deductions', 'Net Pay'];
        $sheet->fromArray($headers, null, 'A1');

        $sheet->getStyle('A1:N1')->getFont()->setBold(true);
        $sheet->getStyle('A1:N1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setARGB('FFE0E0E0');

        $row = 2;
        foreach ($sheets as $index => $s) {
            $sheet->fromArray([
                $index + 1,
                trim($s->first_name . ' ' . $s->father_name),
                $s->tin_number ?? '',
                $s->branch_name ?? '',
                $s->department_name ?? '',
                $s->basic_salary,
                $s->overtime_pay,
                $s->gross_pay,
                $s->pension_employee_amount,
                $s->pension_employer_amount,
                $s->taxable_income,
                $s->income_tax,
                $s->total_deductions,
                $s->net_pay,
            ], null, 'A' . $row);
            $row++;
        }

        foreach (range('A', 'N') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    private function exportBankSummary($sheet, $sheets, $period, $employeeBanks)
    {
        $sheet->setTitle('Bank Summary');

        $bankMap = [];
        foreach ($employeeBanks as $empBank) {
            $bankMap[$empBank->employee_id] = $empBank;
        }

        $headers = ['#', 'Employee Name', 'Bank Name', 'Account Number', 'Net Pay'];
        $sheet->fromArray($headers, null, 'A1');

        $sheet->getStyle('A1:E1')->getFont()->setBold(true);
        $sheet->getStyle('A1:E1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
              ->getStartColor()->setARGB('FFE0E0E0');

        $row = 2;
        $total = 0;
        foreach ($sheets as $index => $s) {
            if (isset($bankMap[$s->employee_id])) {
                $empBank = $bankMap[$s->employee_id];
                $sheet->fromArray([
                    $index + 1,
                    trim($s->first_name . ' ' . $s->father_name),
                    $empBank->bank_name,
                    $empBank->account_number,
                    $s->net_pay,
                ], null, 'A' . $row);
                $total += $s->net_pay;
                $row++;
            }
        }

        $sheet->fromArray(['', '', '', 'Total:', $total], null, 'A' . $row);
        $sheet->getStyle('A' . $row . ':E' . $row)->getFont()->setBold(true);

        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    private function exportBranchSummary($sheet, $sheets, $period)
    {
        $sheet->setTitle('Branch Summary');
    
    $branchGroups = [];
    foreach ($sheets as $s) {
        $branch = $s->branch_name ?? 'Unknown';
        if (!isset($branchGroups[$branch])) {
            $branchGroups[$branch] = ['count' => 0, 'total' => 0];
        }
        $branchGroups[$branch]['count']++;
        $branchGroups[$branch]['total'] += $s->net_pay;
    }
    
    $headers = ['Branch Name', 'Employee Count', 'Total Net Pay'];
    $sheet->fromArray($headers, null, 'A1');
    
    $sheet->getStyle('A1:C1')->getFont()->setBold(true);
    $sheet->getStyle('A1:C1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFE0E0E0');
    
    $row = 2;
    $grandTotal = 0;
    foreach ($branchGroups as $branch => $data) {
        $sheet->fromArray([$branch, $data['count'], $data['total']], null, 'A' . $row);
        $grandTotal += $data['total'];
        $row++;
    }
    
    $sheet->fromArray(['Grand Total', '', $grandTotal], null, 'A' . $row);
    $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true);
    
    foreach (range('A', 'C') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
}

private function exportIncomeTax($sheet, $sheets, $period)
{
    $sheet->setTitle('Income Tax');
    
    
    $headers = ['#', 'Employee Name', 'TIN', 'Taxable Income', 'Income Tax'];
    $sheet->fromArray($headers, null, 'A1');
    
    $sheet->getStyle('A1:E1')->getFont()->setBold(true);
    $sheet->getStyle('A1:E1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFE0E0E0');
    
    $row = 2;
    $totalTax = 0;
    foreach ($sheets as $index => $s) {
        $sheet->fromArray([
            $index + 1,
            trim($s->first_name . ' ' . $s->father_name),
            $s->tin_number ?? '',
            $s->taxable_income,
            $s->income_tax
        ], null, 'A' . $row);
        $totalTax += $s->income_tax;
        $row++;
    }
    
    $sheet->fromArray(['', '', 'Total:', '', $totalTax], null, 'A' . $row);
    $sheet->getStyle('A' . $row . ':E' . $row)->getFont()->setBold(true);
    
    foreach (range('A', 'E') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
}

private function exportPension($sheet, $sheets, $period)
{
    $sheet->setTitle('Pension');
    
    $headers = ['#', 'Employee Name', 'TIN', 'Basic Salary', 'Employee Pension (7%)', 'Employer Pension (11%)'];
    $sheet->fromArray($headers, null, 'A1');
    
    $sheet->getStyle('A1:F1')->getFont()->setBold(true);
    $sheet->getStyle('A1:F1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFE0E0E0');
    
    $row = 2;
    $totalEmployee = 0;
    $totalEmployer = 0;
    foreach ($sheets as $index => $s) {
        $sheet->fromArray([
            $index + 1,
            trim($s->first_name . ' ' . $s->father_name),
            $s->tin_number ?? '',
            $s->basic_salary,
            $s->pension_employee,
            $s->pension_employer
        ], null, 'A' . $row);
        $totalEmployee += $s->pension_employee;
        $totalEmployer += $s->pension_employer;
        $row++;
    }
    
    $sheet->fromArray(['', '', 'Total:', '', $totalEmployee, $totalEmployer], null, 'A' . $row);
    $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
    
    foreach (range('A', 'F') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
}

private function exportProvidentFund($sheet, $sheets, $period)
{
    $sheet->setTitle('Provident Fund');
    
    $headers = ['#', 'Employee Name', 'TIN', 'Basic Salary', 'Employee Contribution', 'Employer Contribution'];
    $sheet->fromArray($headers, null, 'A1');
    
    $sheet->getStyle('A1:F1')->getFont()->setBold(true);
    $sheet->getStyle('A1:F1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFE0E0E0');
    
    $row = 2;
    $totalEmployee = 0;
    $totalEmployer = 0;
    foreach ($sheets as $index => $s) {
      $empContribution = $s->provident_fund_employee ?? 0;
$empContribution = $s->provident_fund_employer ?? 0;  
        $sheet->fromArray([
            $index + 1,
            trim($s->first_name . ' ' . $s->father_name),
            $s->tin_number ?? '',
            $s->basic_salary,
            $empContribution,
            $empContribution
        ], null, 'A' . $row);
        $totalEmployee += $empContribution;
        $totalEmployer += $empContribution;
        $row++;
    }
    
    $sheet->fromArray(['', '', 'Total:', '', $totalEmployee, $totalEmployer], null, 'A' . $row);
    $sheet->getStyle('A' . $row . ':F' . $row)->getFont()->setBold(true);
    
    foreach (range('A', 'F') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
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
}