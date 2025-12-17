<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Entities\PayrollPeriod;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class PayrollPeriodsController extends AdminController
{
    protected $payrollPeriodsModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\PayrollPeriods\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->payrollPeriodsModel = model($this->modelPrefix . 'PayrollPeriodsModel');
        $this->adminLink = site_url(ADMIN_AREA . '/payroll/periods/');
    }

     /**
     * Display list of payroll periods
     */
    
    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $filters = [
            'year' => $this->request->getGet('year'),
            'status' => $this->request->getGet('status'),
            'search' => $this->request->getGet('search')
        ];

        $periods = $this->payrollPeriodsModel->getFilteredPeriods($filters);
        
        $stats = $this->payrollPeriodsModel->getStatistics();
        
        $years = [];
        $currentYear = (int) date('Y');
        for ($i = $currentYear - 5; $i <= $currentYear + 2; $i++) {
            $years[] = $i;
        }

        // Get all branches for the modal
        $db = \Config\Database::connect();
        $branches = $db->table('branches')
            ->select('id, branch_name')
            ->where('deleted_at IS NULL')
            ->orderBy('branch_name', 'ASC')
            ->get()
            ->getResult();

        return $this->render($this->viewPrefix . 'index', [
            'periods' => $periods,
            'stats' => $stats,
            'filters' => $filters,
            'years' => $years,
            'branches' => $branches,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Show create form
     */
    public function create()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // Get all branches for the dropdown
        $db = \Config\Database::connect();
        $branches = $db->table('branches')
            ->select('id, branch_name')
            ->where('deleted_at IS NULL')
            ->orderBy('branch_name', 'ASC')
            ->get()
            ->getResult();

        return $this->render($this->viewPrefix . 'form', [
            'period' => new PayrollPeriod(),
            'branches' => $branches,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Store new payroll period
     */
    public function store()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $rules = [
            'period_name' => 'required|max_length[255]',
            'period_year' => 'required|integer|greater_than[2020]|less_than_equal_to[2050]',
            'period_month' => 'required|integer|greater_than[0]|less_than[13]',
            'start_date' => 'required|valid_date',
            'end_date' => 'required|valid_date',
            'status' => 'required|in_list[Draft,Processing,Completed,Locked]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        
        if ($this->payrollPeriodsModel->periodExists($data['period_year'], $data['period_month'])) {
            return redirect()->back()->withInput()->with('error', 'A payroll period already exists for this year and month.');
        }

        try {
            $id = $this->payrollPeriodsModel->insert($data);
            
            if ($id) {
                $period = $this->payrollPeriodsModel->find($id);
                
                try {
                    // Get branch_id from POST data (optional)
                    $branchId = $this->request->getPost('branch_id');
                    $branchId = $branchId ? (int)$branchId : null;
                    
                    $payrollService = new \App\Modules\Payroll\Services\PayrollGenerationService();
                    $results = $payrollService->generatePayrollForPeriod($period, auth()->id(), $branchId);
                    
                    $this->payrollPeriodsModel->update($period->id, ['status' => 'Processing'], false);
                    
                    $branchMsg = $branchId ? " for selected branch" : "";
                    $message = "Payroll period created and payroll generated successfully{$branchMsg}. Success: {$results['success']}";
                    
                    if (!empty($results['messages'])) {
                        session()->setFlashdata('generation_details', $results['messages']);
                    }
                    
                    return redirect()->to($this->adminLink . 'payroll-sheets/' . $period->hash_id)->with('message', $message);
                } catch (\Exception $e) {
                    return redirect()->to($this->adminLink . 'payroll-sheets/' . $period->hash_id)
                        ->with('warning', 'Payroll period created but generation failed: ' . $e->getMessage());
                }
            } else {
                return redirect()->back()->withInput()->with('error', 'Failed to create payroll period.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Show specific payroll period
     */
    public function show(string $hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
        $payrollSheetsCount = $payrollSheetsModel->where('payroll_period_id', $period->id)->countAllResults();
        
        return $this->render($this->viewPrefix . 'show', [
            'period' => $period,
            'payrollSheetsCount' => $payrollSheetsCount,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Show edit form
     */
    public function edit(string $hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (! $period->canEdit()) {
            return redirect()->to($this->adminLink)->with('error', 'This payroll period cannot be edited in its current status.');
        }

        return $this->render($this->viewPrefix . 'form', [
            'period' => $period,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Update payroll period
     */
    public function update(string $hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => lang('Bonfire.notAuthorized')]);
            }
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Period not found']);
            }
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

       
        $rules = [
            'period_name' => 'required|max_length[255]',
            'period_year' => 'required|integer|greater_than[2020]|less_than_equal_to[2050]',
            'period_month' => 'required|integer|greater_than[0]|less_than[13]',
            'start_date' => 'required|valid_date',
            'end_date' => 'required|valid_date',
            'status' => 'required|in_list[Draft,Processing,Completed,Locked]'
        ];

        if (! $this->validate($rules)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $this->validator->getErrors()
                ]);
            }
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        
        if ($this->payrollPeriodsModel->periodExists($data['period_year'], $data['period_month'], $period->id)) {
            $errorMsg = 'A payroll period already exists for this year and month.';
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => $errorMsg]);
            }
            return redirect()->to($this->adminLink . 'show/' . $hashId)->with('error', $errorMsg);
        }

        try {
            $success = $this->payrollPeriodsModel->update($period->id, $data);
            
            if ($success) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Payroll period updated successfully.',
                        'redirect' => $this->adminLink . 'show/' . $hashId
                    ]);
                }
                return redirect()->to($this->adminLink . 'show/' . $hashId)->with('message', 'Payroll period updated successfully.');
            } else {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Failed to update payroll period.']);
                }
                return redirect()->to($this->adminLink . 'show/' . $hashId)->with('error', 'Failed to update payroll period.');
            }
        } catch (\Exception $e) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            }
            return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Delete payroll period
     */
    public function delete(string $hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (! $period->canDelete()) {
            return redirect()->to($this->adminLink)->with('error', 'This payroll period cannot be deleted in its current status.');
        }

        try {
            $success = $this->payrollPeriodsModel->delete($period->id);
            
            if ($success) {
                return redirect()->to($this->adminLink)->with('message', 'Payroll period deleted successfully.');
            } else {
                return redirect()->to($this->adminLink)->with('error', 'Failed to delete payroll period.');
            }
        } catch (\Exception $e) {
            return redirect()->to($this->adminLink)->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Generate payroll for a specific period
     */
    public function generatePayroll(string $hashId)
    {
        $timestamp = date('Y-m-d H:i:s');
        
        error_log('=== PAYROLL GENERATION STARTED === HashId: ' . $hashId . ' Time: ' . $timestamp);
        
        $logFile = WRITEPATH . 'logs/log-' . date('Y-m-d') . '.log';
        file_put_contents($logFile, '[' . $timestamp . '] 🚀 PAYROLL GENERATION STARTED - HashId: ' . $hashId . PHP_EOL, FILE_APPEND | LOCK_EX);
        
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Allow generation for additional branches even if period is already Processing/Completed
        // Only block if period is Locked
        if ($period->status === 'Locked') {
            return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)
                          ->with('error', 'Payroll cannot be generated for a locked period.');
        }

        try {
            // Get branch_id from GET/POST parameters (optional)
            $branchId = $this->request->getGet('branch_id') ?? $this->request->getPost('branch_id');
            $branchId = $branchId ? (int)$branchId : null;
            
            $payrollService = new \App\Modules\Payroll\Services\PayrollGenerationService();
            
            $results = $payrollService->generatePayrollForPeriod($period, auth()->id(), $branchId);
            
            // Only update status to Processing if it's currently Draft
            if ($period->status === 'Draft') {
                $updateResult = $this->payrollPeriodsModel->update($period->id, ['status' => 'Processing'], false);
            }
            
            $branchMsg = $branchId ? " for selected branch" : "";
            $message = "Payroll generation completed{$branchMsg}. Success: {$results['success']}";
            
            if (!empty($results['messages'])) {
                session()->setFlashdata('generation_details', $results['messages']);
            }
            
            return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)->with('message', $message);
            
        } catch (\Exception $e) {
            return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)
                          ->with('error', 'Error generating payroll: ' . $e->getMessage());
        }
    }

    /**
     * View payroll sheets for a period
     */
    public function viewPayrollSheets(string $hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
        $sheets = $payrollSheetsModel->getWithDetails($period->id);
        
        $stats = $payrollSheetsModel->getPeriodStatistics($period->id);
        
        $employeeIds = array_column($sheets, 'employee_id');
        
        $db = \Config\Database::connect();
        
        // Get employee bank accounts (primary accounts)
        $employeeBanks = [];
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
        
        // Get company payment bank
        $companyPaymentBank = $db->table('company c')
            ->select('c.payment_bank_id, b.bank_name as payment_bank_name')
            ->join('banks b', 'b.id = c.payment_bank_id', 'left')
            ->get()
            ->getRow();
        
        // Get all branches for export filter dropdown
        $branches = $db->table('branches')
            ->select('id, branch_name')
            ->where('deleted_at IS NULL')
            ->orderBy('branch_name', 'ASC')
            ->get()
            ->getResult();
        
        // Get dynamic benefits for employees in this period
        $benefits = [];
        $benefitTypes = [];
        if (!empty($employeeIds)) {
            $benefits = $db->table('employee_benefits eb')
                ->select('eb.employee_id, bt.name as benefit_name, eb.amount, bt.is_taxable')
                ->join('benefit_types bt', 'bt.id = eb.benefit_type_id')
                ->whereIn('eb.employee_id', $employeeIds)
                ->where('eb.status', 'Active')
                ->where('eb.effective_date <=', $period->end_date)
                ->groupStart()
                    ->where('eb.end_date >=', $period->start_date)
                    ->orWhere('eb.end_date IS NULL')
                ->groupEnd()
                ->get()
                ->getResult();
            
            // Get unique benefit types for this period
            $benefitTypes = $db->table('employee_benefits eb')
                ->select('bt.name as benefit_name')
                ->join('benefit_types bt', 'bt.id = eb.benefit_type_id')
                ->whereIn('eb.employee_id', $employeeIds)
                ->where('eb.status', 'Active')
                ->where('eb.effective_date <=', $period->end_date)
                ->groupStart()
                    ->where('eb.end_date >=', $period->start_date)
                    ->orWhere('eb.end_date IS NULL')
                ->groupEnd()
                ->groupBy('bt.name')
                ->get()
                ->getResultArray();
            $benefitTypes = array_column($benefitTypes, 'benefit_name');
        }
        
        // Get dynamic deductions for employees in this period
        $deductions = [];
        $deductionTypes = [];
        if (!empty($employeeIds)) {
            // Get deductions with calculation details from deduction_types
            $deductionData = $db->table('employee_deductions ed')
                ->select('ed.employee_id, dt.name as deduction_name, dt.calculation_method, dt.rate, dt.fixed_amount')
                ->join('deduction_types dt', 'dt.id = ed.deduction_type_id')
                ->whereIn('ed.employee_id', $employeeIds)
                ->where('ed.status', 'Active')
                ->where('ed.deleted_at IS NULL')
                ->where('ed.effective_date <=', $period->end_date)
                ->groupStart()
                    ->where('ed.end_date >=', $period->start_date)
                    ->orWhere('ed.end_date IS NULL')
                ->groupEnd()
                ->get()
                ->getResult();
            
            // Calculate amounts based on deduction type
            foreach ($deductionData as $deduction) {
                $amount = 0;
                // Find employee's basic salary from sheets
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
            
            // Get unique deduction types for this period
            $deductionTypes = $db->table('employee_deductions ed')
                ->select('dt.name as deduction_name')
                ->join('deduction_types dt', 'dt.id = ed.deduction_type_id')
                ->whereIn('ed.employee_id', $employeeIds)
                ->where('ed.status', 'Active')
                ->where('ed.deleted_at IS NULL')
                ->where('ed.effective_date <=', $period->end_date)
                ->groupStart()
                    ->where('ed.end_date >=', $period->start_date)
                    ->orWhere('ed.end_date IS NULL')
                ->groupEnd()
                ->groupBy('dt.name')
                ->get()
                ->getResultArray();
            $deductionTypes = array_column($deductionTypes, 'deduction_name');
        }
        
        return $this->render($this->viewPrefix . 'payroll_sheets', [
            'period' => $period,
            'sheets' => $sheets,
            'stats' => $stats,
            'employeeBanks' => $employeeBanks,
            'companyPaymentBank' => $companyPaymentBank,
            'benefits' => $benefits,
            'benefitTypes' => $benefitTypes,
            'deductions' => $deductions,
            'deductionTypes' => $deductionTypes,
            'branches' => $branches,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * View individual payroll sheet details
     */
    public function viewPayrollSheetDetails(string $hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
        $sheet = $payrollSheetsModel->findByHashId($hashId);
        
        if (! $sheet) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Get the period information
        $period = $this->payrollPeriodsModel->find($sheet->payroll_period_id);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Get employee details
        $employeesModel = model('App\Modules\Employees\Models\EmployeesModel');
        $employee = $employeesModel->find($sheet->employee_id);
        
        if (! $employee) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($employee->user_id) {
            $usersModel = model('Bonfire\Users\Models\UserModel');
            $user = $usersModel->find($employee->user_id);
            if ($user) {
                $employee->first_name = $user->first_name;
                $employee->last_name = $user->last_name;
                $employee->email = $user->email;
            }
        }
        $benefits = [];
        $deductions = [];

        return $this->render($this->viewPrefix . 'payroll_sheet_details', [
            'sheet' => $sheet,
            'period' => $period,
            'employee' => $employee,
            'benefits' => $benefits,
            'deductions' => $deductions,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * HTMX endpoint to load the generate next period modal
     */
    public function generateNextModal()
    {
        if (! auth()->user()->can('payroll.create')) {
            return $this->response->setStatusCode(403)->setBody('Not authorized');
        }

        // Get all branches for the dropdown
        $db = \Config\Database::connect();
        $branches = $db->table('branches')
            ->select('id, branch_name')
            ->where('deleted_at IS NULL')
            ->orderBy('branch_name', 'ASC')
            ->get()
            ->getResult();

        return view($this->viewPrefix . '_generate_next_modal', [
            'branches' => $branches,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * HTMX endpoint to load the generate for branch modal
     */
    public function generateForBranchModal(string $hashId)
    {
        if (! auth()->user()->can('payroll.create')) {
            return $this->response->setStatusCode(403)->setBody('Not authorized');
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            return $this->response->setStatusCode(404)->setBody('Period not found');
        }

        // Get all branches for the dropdown
        $db = \Config\Database::connect();
        $branches = $db->table('branches')
            ->select('id, branch_name')
            ->where('deleted_at IS NULL')
            ->orderBy('branch_name', 'ASC')
            ->get()
            ->getResult();

        return view($this->viewPrefix . '_generate_for_branch_modal', [
            'period' => $period,
            'branches' => $branches,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Generate next period automatically
     */
    public function generateNext()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        try {
            $period = $this->payrollPeriodsModel->generateNextPeriod();
            
            if ($period) {
                try {
                    // Get branch_id from POST data (optional)
                    $branchId = $this->request->getPost('branch_id');
                    $branchId = $branchId ? (int)$branchId : null;
                    
                    $payrollService = new \App\Modules\Payroll\Services\PayrollGenerationService();
                    $results = $payrollService->generatePayrollForPeriod($period, auth()->id(), $branchId);
                    
                    $this->payrollPeriodsModel->update($period->id, ['status' => 'Processing'], false);
                    
                    $branchMsg = $branchId ? " for selected branch" : "";
                    $message = "Next payroll period created and payroll generated successfully{$branchMsg}. Success: {$results['success']}";
                    
                    if (!empty($results['messages'])) {
                        session()->setFlashdata('generation_details', $results['messages']);
                    }
                    
                    return redirect()->to($this->adminLink . 'payroll-sheets/' . $period->hash_id)->with('message', $message);
                } catch (\Exception $e) {
                    return redirect()->to($this->adminLink . 'payroll-sheets/' . $period->hash_id)
                        ->with('warning', 'Next period created but payroll generation failed: ' . $e->getMessage());
                }
            } else {
                return redirect()->to($this->adminLink)
                              ->with('error', 'Could not generate next period. It may already exist.');
            }
        } catch (\Exception $e) {
            return redirect()->to($this->adminLink)->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Change period status
     */
    public function changeStatus(string $hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $newStatus = $this->request->getPost('status');
        
        if (! in_array($newStatus, $period->getNextAllowedStatuses())) {
            return redirect()->back()->with('error', 'Invalid status transition.');
        }

        try {
            $success = $this->payrollPeriodsModel->update($period->id, ['status' => $newStatus]);
            
            if ($success) {
                return redirect()->back()->with('message', "Period status changed to {$newStatus} successfully.");
            } else {
                return redirect()->back()->with('error', 'Failed to change period status.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * AJAX endpoint for quick actions
     */
    public function ajaxAction()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $action = $this->request->getPost('action');
        $hashId = $this->request->getPost('hash_id');

        try {
            switch ($action) {
                case 'delete':
                    if (! auth()->user()->can('payroll.delete')) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Not authorized']);
                    }
                    
                    $period = $this->payrollPeriodsModel->findByHashId($hashId);
                    if (! $period || ! $period->canDelete()) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Cannot delete this period']);
                    }
                    
                    $success = $this->payrollPeriodsModel->delete($period->id);
                    return $this->response->setJSON([
                        'success' => $success,
                        'message' => $success ? 'Period deleted successfully' : 'Failed to delete period'
                    ]);

                case 'change_status':
                    if (! auth()->user()->can('payroll.edit')) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Not authorized']);
                    }
                    
                    $newStatus = $this->request->getPost('status');
                    $period = $this->payrollPeriodsModel->findByHashId($hashId);
                    
                    if (! $period || ! in_array($newStatus, $period->getNextAllowedStatuses())) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Invalid status transition']);
                    }
                    
                    $success = $this->payrollPeriodsModel->update($period->id, ['status' => $newStatus]);
                    return $this->response->setJSON([
                        'success' => $success,
                        'message' => $success ? "Status changed to {$newStatus}" : 'Failed to change status'
                    ]);

                default:
                    return $this->response->setJSON(['success' => false, 'message' => 'Unknown action']);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete all payroll sheets for a period
     */
    public function deletePayrollSheets(string $hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (! in_array($period->status, ['Draft', 'Processing'])) {
            return redirect()->to($this->adminLink . 'show/' . $hashId)
                          ->with('error', 'Cannot delete payroll sheets for this period in its current status.');
        }

        try {
            $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
            $deleted = $payrollSheetsModel->deleteByPeriod($period->id);
            
            if ($deleted) {
                return redirect()->to($this->adminLink . 'show/' . $hashId)
                              ->with('message', 'All payroll sheets deleted successfully.');
            } else {
                return redirect()->to($this->adminLink . 'show/' . $hashId)
                              ->with('error', 'No payroll sheets found to delete.');
            }
        } catch (\Exception $e) {
            return redirect()->to($this->adminLink . 'show/' . $hashId)
                          ->with('error', 'Error deleting payroll sheets: ' . $e->getMessage());
        }
    }

    /**
     * Bulk change status for multiple periods
     */
    public function bulkChangeStatus()
    {
        if (! auth()->user()->can('payroll.edit')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not authorized']);
        }

        $periodIds = $this->request->getPost('period_ids');
        $newStatus = $this->request->getPost('status');
        
        if (empty($periodIds) || empty($newStatus)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please select periods and status']);
        }

        if (!in_array($newStatus, ['Processing', 'Completed', 'Locked'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid status']);
        }

        try {
            $successCount = 0;
            $errorCount = 0;
            $errors = [];

            foreach ($periodIds as $hashId) {
                $period = $this->payrollPeriodsModel->findByHashId($hashId);
                
                if (!$period) {
                    $errorCount++;
                    $errors[] = "Period {$hashId} not found";
                    continue;
                }

                if (!in_array($newStatus, $period->getNextAllowedStatuses())) {
                    $errorCount++;
                    $errors[] = "Cannot change {$period->period_name} from {$period->status} to {$newStatus}";
                    continue;
                }

                $success = $this->payrollPeriodsModel->update($period->id, ['status' => $newStatus]);
                
                if ($success) {
                    $successCount++;
                } else {
                    $errorCount++;
                    $errors[] = "Failed to update {$period->period_name}";
                }
            }

            $message = "Successfully updated {$successCount} period(s)";
            if ($errorCount > 0) {
                $message .= ". {$errorCount} failed";
            }

            return $this->response->setJSON([
                'success' => $successCount > 0,
                'message' => $message,
                'details' => [
                    'success' => $successCount,
                    'errors' => $errorCount,
                    'error_messages' => $errors
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Show verify sheet modal
     */
    public function verifySheetModal(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', 'Not authorized');
        }

        $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
        $sheet = $payrollSheetsModel->findByHashId($sheetHashId);

        if (!$sheet) {
            return redirect()->back()->with('error', 'Payroll sheet not found');
        }

        return view('App\Modules\Payroll\Views\PayrollPeriods\_verify_sheet_modal', [
            'sheet' => $sheet,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Show approve sheet modal
     */
    public function approveSheetModal(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', 'Not authorized');
        }

        $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
        $sheet = $payrollSheetsModel->findByHashId($sheetHashId);

        if (!$sheet) {
            return redirect()->back()->with('error', 'Payroll sheet not found');
        }

        return view('App\Modules\Payroll\Views\PayrollPeriods\_approve_sheet_modal', [
            'sheet' => $sheet,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Show paid sheet modal
     */
    public function paidSheetModal(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', 'Not authorized');
        }

        $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
        $sheet = $payrollSheetsModel->findByHashId($sheetHashId);

        if (!$sheet) {
            return redirect()->back()->with('error', 'Payroll sheet not found');
        }

        return view('App\Modules\Payroll\Views\PayrollPeriods\_paid_sheet_modal', [
            'sheet' => $sheet,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Update status for a single payroll sheet
     */
    public function updateSheetStatus(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not authorized']);
        }

        $newStatus = $this->request->getPost('status');
        
        if (empty($newStatus)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please provide a status']);
        }

        if (!in_array($newStatus, ['Verified', 'Approved', 'Paid'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid status']);
        }

        try {
            $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
            $sheet = $payrollSheetsModel->findByHashId($sheetHashId);
            
            if (!$sheet) {
                return $this->response->setJSON(['success' => false, 'message' => 'Payroll sheet not found']);
            }

            $canUpdate = false;
            switch ($newStatus) {
                case 'Verified':
                    $canUpdate = $sheet->canVerify();
                    break;
                case 'Approved':
                    $canUpdate = $sheet->canApprove();
                    break;
                case 'Paid':
                    $canUpdate = $sheet->canMarkPaid();
                    break;
            }

            if (!$canUpdate) {
                return $this->response->setJSON([
                    'success' => false, 
                    'message' => "Cannot change payroll sheet from {$sheet->status} to {$newStatus}"
                ]);
            }

            $success = $payrollSheetsModel->update($sheet->id, ['status' => $newStatus]);
            
            if ($success) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => "Payroll sheet status updated to {$newStatus}"
                    ]);
                }
                $period = $this->payrollPeriodsModel->find($sheet->payroll_period_id);
                if ($period) {
                    return redirect()->to($this->adminLink . 'payroll-sheets/' . $period->hash_id)
                        ->with('message', "Payroll sheet status updated to {$newStatus}");
                }
                return redirect()->back()->with('message', "Payroll sheet status updated to {$newStatus}");
            } else {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Failed to update payroll sheet status'
                    ]);
                }
                return redirect()->back()->with('error', 'Failed to update payroll sheet status');
            }
        } catch (\Exception $e) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            }
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Bulk update status for multiple payroll sheets
     */
    public function bulkUpdateStatus(string $hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $sheetIds = $this->request->getPost('sheet_ids');
        $newStatus = $this->request->getPost('status');
        
        if (empty($sheetIds) || empty($newStatus)) {
            return redirect()->back()->with('error', 'Please select sheets and status.');
        }

        try {
            $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
            $success = $payrollSheetsModel->bulkUpdateStatus($sheetIds, $newStatus, auth()->id());
            
            if ($success) {
                $count = count($sheetIds);
                return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)->with('message', "Successfully updated {$count} payroll sheets to {$newStatus}.");
            } else {
                return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)->with('error', 'Failed to update payroll sheets.');
            }
        } catch (\Exception $e) {
            return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)->with('error', 'Error updating payroll sheets: ' . $e->getMessage());
        }
    }

    /**
     * Show bulk verify modal
     */
    public function bulkVerifyModal(string $hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return $this->response->setStatusCode(403)->setBody('Not authorized');
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            return $this->response->setStatusCode(404)->setBody('Period not found');
        }

        $sheetIds = $this->request->getPost('sheet_ids');
        if (empty($sheetIds)) {
            $sheetIds = $this->request->getGet('sheet_ids');
        }
        if (empty($sheetIds)) {
            $sheetIds = $this->request->getVar('sheet_ids');
        }
        
        if (empty($sheetIds)) {
            return $this->response->setStatusCode(400)->setBody('No sheets selected');
        }

        return view('App\Modules\Payroll\Views\PayrollPeriods\_bulk_verify_modal', [
            'period' => $period,
            'sheetIds' => $sheetIds,
            'count' => count($sheetIds),
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Show bulk approve modal
     */
    public function bulkApproveModal(string $hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return $this->response->setStatusCode(403)->setBody('Not authorized');
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            return $this->response->setStatusCode(404)->setBody('Period not found');
        }

        $sheetIds = $this->request->getPost('sheet_ids');
        if (empty($sheetIds)) {
            $sheetIds = $this->request->getGet('sheet_ids');
        }
        if (empty($sheetIds)) {
            $sheetIds = $this->request->getVar('sheet_ids');
        }
        
        if (empty($sheetIds)) {
            return $this->response->setStatusCode(400)->setBody('No sheets selected');
        }

        return view('App\Modules\Payroll\Views\PayrollPeriods\_bulk_approve_modal', [
            'period' => $period,
            'sheetIds' => $sheetIds,
            'count' => count($sheetIds),
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Show bulk paid modal
     */
    public function bulkPaidModal(string $hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return $this->response->setStatusCode(403)->setBody('Not authorized');
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            return $this->response->setStatusCode(404)->setBody('Period not found');
        }

        $sheetIds = $this->request->getPost('sheet_ids');
        if (empty($sheetIds)) {
            $sheetIds = $this->request->getGet('sheet_ids');
        }
        if (empty($sheetIds)) {
            $sheetIds = $this->request->getVar('sheet_ids');
        }
        
        if (empty($sheetIds)) {
            return $this->response->setStatusCode(400)->setBody('No sheets selected');
        }

        return view('App\Modules\Payroll\Views\PayrollPeriods\_bulk_paid_modal', [
            'period' => $period,
            'sheetIds' => $sheetIds,
            'count' => count($sheetIds),
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Export payroll data for a period
     */
    public function exportPayroll(string $hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $format = $this->request->getGet('format') ?? 'excel';
        
        try {
            $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
            $sheets = $payrollSheetsModel->getWithDetails($period->id);
            
            if (empty($sheets)) {
                return redirect()->to($this->adminLink . 'show/' . $hashId)
                              ->with('error', 'No payroll sheets found to export.');
            }

            if ($format === 'excel' || $format === 'csv') {
                return $this->exportToCSV($sheets, $period);
            } elseif ($format === 'pdf') {
                return redirect()->back()->with('error', 'PDF export not yet implemented.');
            } else {
                return redirect()->back()->with('error', 'Invalid export format.');
            }
        } catch (\Exception $e) {
            return redirect()->to($this->adminLink . 'show/' . $hashId)
                          ->with('error', 'Error exporting payroll: ' . $e->getMessage());
        }
    }

    /**
     * Export payroll sheets to CSV
     */
    private function exportToCSV(array $sheets, $period)
    {
        $filename = "payroll_{$period->period_year}_{$period->period_month}.csv";
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        fputcsv($output, [
            'Employee Code', 'Employee Name', 'Basic Salary', 'Overtime Pay', 'Gross Pay',
            'Pension Employee', 'Pension Employer', 'Provident Fund Employee', 'Provident Fund Employer',
            'Income Tax', 'Total Deductions', 'Net Pay', 'Status'
        ]);
        
        foreach ($sheets as $sheet) {
            $employeeName = trim(($sheet->first_name ?? '') . ' ' . ($sheet->father_name ?? '') . ' ' . ($sheet->grand_father_name ?? ''));
            
            fputcsv($output, [
                $sheet->employee_code ?? '',
                $employeeName,
                number_format($sheet->basic_salary, 2),
                number_format($sheet->overtime_pay, 2),
                number_format($sheet->gross_pay, 2),
                number_format($sheet->pension_employee_amount, 2),
                number_format($sheet->pension_employer_amount, 2),
                number_format($sheet->provident_fund_employee_share_amount, 2),
                number_format($sheet->provident_fund_employer_share_amount, 2),
                number_format($sheet->income_tax_with_provident_fund, 2),
                number_format($sheet->total_deductions, 2),
                number_format($sheet->net_pay, 2),
                $sheet->status
            ]);
        }
        
        fclose($output);
        exit;
    }

    /**
     * Load regenerate sheet modal
     */
    public function regenerateSheetModal(string $hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
        $sheet = $payrollSheetsModel->findByHashId($hashId);
        
        if (! $sheet) {
            return redirect()->back()->with('error', 'Payroll sheet not found');
        }

        // Get the period information
        $period = $this->payrollPeriodsModel->find($sheet->payroll_period_id);
        
        if (! $period) {
            return redirect()->back()->with('error', 'Payroll period not found');
        }

        // Check if period is in Draft or Processing status
        if (!in_array($period->status, ['Draft', 'Processing'])) {
            return redirect()->back()->with('error', 'Payroll sheet can only be regenerated when the period is in Draft or Processing status');
        }

        // Get employee details
        $employeesModel = model('App\Modules\Employees\Models\EmployeesModel');
        $employee = $employeesModel->find($sheet->employee_id);
        
        if (! $employee) {
            return redirect()->back()->with('error', 'Employee not found');
        }

        // Get user details if available
        if ($employee->user_id) {
            $usersModel = model('Bonfire\Users\Models\UserModel');
            $user = $usersModel->find($employee->user_id);
            if ($user) {
                $employee->first_name = $user->first_name;
                $employee->last_name = $user->last_name;
                $employee->email = $user->email;
            }
        }

        // Get custom deductions
        $db = \Config\Database::connect();
        $deductions = $db->table('employee_deductions ed')
            ->select('ed.*, dt.name as deduction_name')
            ->join('deduction_types dt', 'dt.id = ed.deduction_type_id')
            ->where('ed.employee_id', $employee->id)
            ->where('ed.deleted_at IS NULL')
            ->get()
            ->getResult();

        return view($this->viewPrefix . '_regenerate_sheet_modal', [
            'sheet' => $sheet,
            'period' => $period,
            'employee' => $employee,
            'deductions' => $deductions,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Regenerate a specific payroll sheet
     */
    public function regeneratePayrollSheet(string $hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        try {
            $payrollSheetsModel = model('App\Modules\Payroll\Models\PayrollSheetsModel');
            $sheet = $payrollSheetsModel->findByHashId($hashId);
            
            if (! $sheet) {
                return redirect()->back()->with('error', 'Payroll sheet not found');
            }

            // Get the period
            $period = $this->payrollPeriodsModel->find($sheet->payroll_period_id);
            
            if (! $period) {
                return redirect()->back()->with('error', 'Payroll period not found');
            }

            // Check if period is in Draft or Processing status
            if (!in_array($period->status, ['Draft', 'Processing'])) {
                return redirect()->back()->with('error', 'Payroll sheet can only be regenerated when the period is in Draft or Processing status');
            }

            // Get employee
            $employeesModel = model('App\Modules\Employees\Models\EmployeesModel');
            $employee = $employeesModel->find($sheet->employee_id);
            
            if (! $employee) {
                return redirect()->back()->with('error', 'Employee not found');
            }

            // Store employee code for success message
            $employeeCode = $employee->employee_code;

            // Delete the existing payroll sheet
            $payrollSheetsModel->delete($sheet->id);

            // Regenerate the payroll sheet using the PayrollGenerationService
            $payrollService = new \App\Modules\Payroll\Services\PayrollGenerationService();
            $newSheet = $payrollService->generatePayrollForEmployee($employee, $period, auth()->id());

            if ($newSheet) {
                return redirect()->to($this->adminLink . 'payroll-sheets/' . $period->hash_id)
                    ->with('message', "Payroll sheet for employee {$employeeCode} regenerated successfully");
            } else {
                return redirect()->back()->with('error', 'Failed to regenerate payroll sheet');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error regenerating payroll sheet: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while regenerating payroll sheet: ' . $e->getMessage());
        }
    }
}
