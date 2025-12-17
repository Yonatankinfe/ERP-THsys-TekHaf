<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class PayrollReportsController extends AdminController
{
    protected $payrollPeriodsModel;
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

        // Default date range: last 6 months
        $defaultEndDate = date('Y-m-d');
        $defaultStartDate = date('Y-m-d', strtotime('-6 months'));

        return $this->render($this->viewPrefix . 'index', [
            'adminLink' => $this->adminLink,
            'defaultStartDate' => $defaultStartDate,
            'defaultEndDate' => $defaultEndDate,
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
        $endDate = $this->request->getGet('end_date');

        $db = \Config\Database::connect();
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
            'totalEmployees' => (int)($result->totalEmployees ?? 0),
            'totalGrossPay' => (float)($result->totalGrossPay ?? 0),
            'avgNetPay' => (float)($result->avgNetPay ?? 0),
            'totalDeductions' => (float)($result->totalDeductions ?? 0),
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
        $endDate = $this->request->getGet('end_date');

        $db = \Config\Database::connect();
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
            'labels' => array_column($results, 'label'),
            'grossPay' => array_map('floatval', array_column($results, 'grossPay')),
            'netPay' => array_map('floatval', array_column($results, 'netPay')),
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
        $endDate = $this->request->getGet('end_date');

        $db = \Config\Database::connect();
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
            'labels' => array_column($results, 'label'),
            'data' => array_map('floatval', array_column($results, 'totalPay')),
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
        $endDate = $this->request->getGet('end_date');

        $db = \Config\Database::connect();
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
            'labels' => array_column($results, 'label'),
            'data' => array_map('floatval', array_column($results, 'totalPay')),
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
        $endDate = $this->request->getGet('end_date');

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
        $benefitTotals = [];
        $employeeCounts = [];
        
        foreach ($benefits as $benefit) {
            $benefitAmount = 0;
            
            if ($benefit->calculation_method === 'Percentage') {
                $percentageRate = $benefit->percentage_rate ?? 0;
                $baseAmount = $benefit->basic_salary ?? 0;
                $benefitAmount = ($baseAmount * $percentageRate) / 100;
            } else {
                // Fixed amount
                $benefitAmount = $benefit->default_amount ?? 0;
            }
            
            // Aggregate by benefit name
            if (!isset($benefitTotals[$benefit->benefit_name])) {
                $benefitTotals[$benefit->benefit_name] = 0;
                $employeeCounts[$benefit->benefit_name] = [];
            }
            
            $benefitTotals[$benefit->benefit_name] += $benefitAmount;
            $employeeCounts[$benefit->benefit_name][$benefit->employee_id] = true;
        }
        
        arsort($benefitTotals);
        
        $labels = [];
        $data = [];
        $counts = [];
        
        foreach ($benefitTotals as $name => $total) {
            $labels[] = $name;
            $data[] = (float)$total;
            $counts[] = count($employeeCounts[$name]);
        }

        return $this->response->setJSON([
            'labels' => $labels,
            'data' => $data,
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
        $endDate = $this->request->getGet('end_date');

        $db = \Config\Database::connect();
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
            'labels' => array_column($results, 'label'),
            'incomeTax' => array_map('floatval', array_column($results, 'incomeTax')),
            'pension' => array_map('floatval', array_column($results, 'pension')),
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
        $endDate = $this->request->getGet('end_date');

        $db = \Config\Database::connect();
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
            'labels' => array_column($results, 'label'),
            'data' => array_map('floatval', array_column($results, 'totalAbsentDays')),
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
    $endDate = $this->request->getGet('end_date');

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
    
    $labels = [];
    $hours = [];
    $pay = [];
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
        
        $totalPay = floatval($payQuery->totalPay ?? 0);
        $totalHours = floatval($hoursQuery->totalHours ?? 0);
        
        // Only include periods with overtime data
        if ($totalPay > 0 || $totalHours > 0) {
            $labels[] = $period->label;
            $hours[] = $totalHours;
            $pay[] = $totalPay;
            $employeeCount[] = intval($payQuery->employeeCount ?? 0);
            
            log_message('info', "Period {$period->id} INCLUDED - Hours: {$totalHours}, Pay: {$totalPay}");
        } else {
            log_message('info', "Period {$period->id} SKIPPED - No overtime data");
        }
    }

    $response = [
        'labels' => $labels,
        'hours' => $hours,
        'pay' => $pay,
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
        $endDate = $this->request->getGet('end_date');

        $db = \Config\Database::connect();
        
        $builder = $db->table('payroll_sheets ps')
            ->select('ps.employee_id,
                      AVG(ps.gross_pay) as avgSalary')
            ->join('payroll_periods pp', 'pp.id = ps.payroll_period_id')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->groupBy('ps.employee_id');

        $results = $builder->get()->getResult();

        $ranges = [
            ['min' => 0, 'max' => 5000, 'label' => '0 - 5,000'],
            ['min' => 5000, 'max' => 10000, 'label' => '5,000 - 10,000'],
            ['min' => 10000, 'max' => 15000, 'label' => '10,000 - 15,000'],
            ['min' => 15000, 'max' => 20000, 'label' => '15,000 - 20,000'],
            ['min' => 20000, 'max' => 30000, 'label' => '20,000 - 30,000'],
            ['min' => 30000, 'max' => 40000, 'label' => '30,000 - 40,000'],
            ['min' => 40000, 'max' => 50000, 'label' => '40,000 - 50,000'],
            ['min' => 50000, 'max' => 75000, 'label' => '50,000 - 75,000'],
            ['min' => 75000, 'max' => 100000, 'label' => '75,000 - 100,000'],
            ['min' => 100000, 'max' => PHP_INT_MAX, 'label' => '100,000+']
        ];

        $distribution = [];
        foreach ($ranges as $range) {
            $distribution[] = [
                'range' => $range['label'],
                'minValue' => $range['min'],
                'maxValue' => $range['max'] === PHP_INT_MAX ? null : $range['max'],
                'count' => 0,
                'percentage' => 0,
                'totalSalary' => 0,
                'avgSalary' => 0
            ];
        }

        $totalEmployees = count($results);
        foreach ($results as $employee) {
            $salary = (float)$employee->avgSalary;
            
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
            'distribution' => $distribution,
            'totalEmployees' => $totalEmployees
        ]);
    }

 /**
 * Export payroll report to Excel with branch filtering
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
    $branchIds = $this->request->getGet('branches') ?? [];
    
    $db = \Config\Database::connect();
    $builder = $db->table('payroll_sheets ps');
    
    $builder->select('ps.*, 
        u.first_name, u.last_name as father_name, "" as grand_father_name,
        e.tin_number, e.hire_date as employment_date, e.branch_id,
        br.branch_name,
        d.title as department_name,
        prepared.first_name as prepared_by_name, prepared.last_name as prepared_by_lastname,
        verified.first_name as verified_by_name, verified.last_name as verified_by_lastname,
        approved.first_name as approved_by_name, approved.last_name as approved_by_lastname')
        ->join('employees e', 'e.id = ps.employee_id', 'left')
        ->join('users u', 'u.id = e.user_id', 'left')
        ->join('branches br', 'br.id = e.branch_id', 'left')
        ->join('departments d', 'd.id = e.department_id', 'left')
        ->join('users prepared', 'prepared.id = ps.prepared_by', 'left')
        ->join('users verified', 'verified.id = ps.verified_by', 'left')
        ->join('users approved', 'approved.id = ps.approved_by', 'left')
        ->where('ps.payroll_period_id', $period->id);
    
    if (!empty($branchIds) && !in_array('all', $branchIds)) {
        $builder->whereIn('e.branch_id', $branchIds);
    }
    
    $sheets = $builder->orderBy('br.branch_name, d.title, u.first_name')->get()->getResult();

    $employeeBanks = [];
    if ($reportType === 'bank-summary') {
        $employeeIds = array_column($sheets, 'employee_id');
        if (!empty($employeeIds)) {
            $employeeBanks = $db->table('employee_bank eb')
                ->select('eb.employee_id, eb.account_number, b.bank_name, b.id as bank_id')
                ->join('banks b', 'b.id = eb.bank_id')
                ->whereIn('eb.employee_id', $employeeIds)
                ->where('eb.deleted_at IS NULL')
                ->where('eb.status', 'Active')
                ->get()
                ->getResult();
        }
    }

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $signatureInfo = !empty($sheets) ? $sheets[0] : null;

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
            $s->net_pay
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
                $s->net_pay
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