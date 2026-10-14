<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Entities\PayrollPeriod;
use App\Modules\Payroll\Models\PayrollPeriodsModel;
use App\Modules\Payroll\Models\PayrollSheetsModel;
use App\Modules\Payroll\Models\WorkEntryBatchesModel;
use App\Modules\Payroll\Models\WorkEntriesModel;
use App\Modules\Payroll\Models\IncomeTaxRulesModel;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Branches\Models\BranchesModel;
use App\Modules\Payroll\Models\BenefitsModel;
use App\Modules\Payroll\Models\BenefitTypesModel;
use App\Modules\Payroll\Models\EmployeeDeductionModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Payroll\Services\PayrollGenerationService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Modules\Company\Models\CompanyWorkSettingsModel;

class PayrollPeriodsController extends AdminController
{
    protected PayrollPeriodsModel $payrollPeriodsModel;
    protected PayrollSheetsModel $payrollSheetsModel;
    protected WorkEntryBatchesModel $workEntryBatchesModel;
    protected EmployeesModel $employeesModel;
    protected BranchesModel $branchesModel;
    protected UserModel $usersModel;
    protected BenefitsModel $benefitsModel;
    protected BenefitTypesModel $benefitTypesModel;
    protected EmployeeDeductionModel $employeeDeductionModel;
    protected WorkEntriesModel $workEntriesModel;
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
        $this->payrollPeriodsModel = model(PayrollPeriodsModel::class);
        $this->payrollSheetsModel  = model(PayrollSheetsModel::class);
        $this->workEntryBatchesModel = model(WorkEntryBatchesModel::class);
        $this->employeesModel      = model(EmployeesModel::class);
        $this->branchesModel       = model(BranchesModel::class);
        $this->usersModel          = model(UserModel::class);
        $this->benefitsModel       = model($this->modelPrefix . 'BenefitsModel');
        $this->benefitTypesModel   = model($this->modelPrefix . 'BenefitTypesModel');
        $this->employeeDeductionModel = model($this->modelPrefix . 'EmployeeDeductionModel');
        $this->workEntriesModel    = model($this->modelPrefix . 'WorkEntriesModel');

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
        $branches = $this->branchesModel->getBranchesForDropdown();

        $view = $this->viewPrefix . 'index';
        $data = [
            'periods'  => $periods,
            'stats'    => $stats,
            'filters'  => $filters,
            'years'    => $years,
            'branches' => $branches,
            'adminLink'=> $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Show create form
     */
    public function create()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branches = $this->branchesModel->getBranchesForDropdown();
        $workEntryBatches = $this->workEntryBatchesModel->getRecentBatches(50);

        $view = $this->viewPrefix . 'form';
        $data = [
            'period'   => new PayrollPeriod(),
            'branches' => $branches,
            'workEntryBatches' => $workEntryBatches,
            'adminLink'=> $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Store new payroll period
     */
    public function store()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $data = $this->request->getPost();

        $batchId = (int) ($data['work_entry_batch_id'] ?? 0);
        if ($batchId > 0) {
            $batch = $this->workEntryBatchesModel->find($batchId);
            if (! $batch) {
                return redirect()->to($this->adminLink)
                    ->withInput()
                    ->with('error', 'Selected work entry batch not found.');
            }

            $batchStart = (string) ($batch->start_date ?? '');
            $batchEnd = (string) ($batch->end_date ?? '');
            if ($batchStart === '' || $batchEnd === '') {
                return redirect()->to($this->adminLink)
                    ->withInput()
                    ->with('error', 'Selected work entry batch has invalid dates.');
            }

            $data['start_date'] = $batchStart;
            $data['end_date'] = $batchEnd;
            $data['period_year'] = (int) date('Y', strtotime($batchStart));
            $data['period_month'] = (int) date('n', strtotime($batchStart));

            $existingPeriodId = $this->payrollPeriodsModel->getIdByBatchId($batchId);

            if ($existingPeriodId > 0) {
                return redirect()->to($this->adminLink)
                    ->withInput()
                    ->with('error', 'A payroll period already exists for the selected work entry batch.');
            }
        }

        if (isset($data['period_year'], $data['period_month'])) {
            $currentYear  = (int) date('Y');
            $currentMonth = (int) date('n');
            $periodYear   = (int) $data['period_year'];
            $periodMonth  = (int) $data['period_month'];

            if ($periodYear > $currentYear || ($periodYear === $currentYear && $periodMonth > $currentMonth)) {
                return redirect()->to($this->adminLink)
                    ->with('error', 'You cannot generate payroll periods for future months.');
            }
        }

        if (isset($data['period_year'], $data['period_month'])
            && $batchId <= 0
            && $this->payrollPeriodsModel->periodExists((int) $data['period_year'], (int) $data['period_month'])) {
            return redirect()->to($this->adminLink)
                ->with('error', 'A payroll period already exists for this year and month.');
        }

        if (isset($data['period_year'], $data['period_month'])) {
            $periodYear  = (int) $data['period_year'];
            $periodMonth = (int) $data['period_month'];
            $startDate   = date('Y-m-01', mktime(0, 0, 0, $periodMonth, 1, $periodYear));
            $endDate     = date('Y-m-t', mktime(0, 0, 0, $periodMonth, 1, $periodYear));

            $isFuturePeriod = ($periodYear > (int) date('Y'))
                || ($periodYear === (int) date('Y') && $periodMonth > (int) date('n'));

            $branchId = $this->request->getPost('branch_id');
            $branchId = $branchId ? (int) $branchId : null;

            $approvedEntriesCount = $this->workEntriesModel->countApprovedEntries(
                $batchId > 0 ? ($data['start_date'] ?? $startDate) : $startDate,
                $batchId > 0 ? ($data['end_date'] ?? $endDate) : $endDate,
                $batchId > 0 ? $batchId : null,
                $branchId
            );

            if ($approvedEntriesCount === 0) {
                $messages = [];
                if ($isFuturePeriod) {
                    $messages[] = 'This payroll period is in the future.';
                }
                $messages[] = $batchId > 0
                    ? 'No approved work entry for the selected work entry range, contact the HR.'
                    : 'No approved work entry for this month, contact the HR.';

                session()->setFlashdata('generation_details', $messages);
                return redirect()->to($this->adminLink)
                    ->with('error', implode(' ', $messages));
            }
        }

        try {
            $id = $this->payrollPeriodsModel->insert($data);

            if (! $id) {
                $errors = $this->payrollPeriodsModel->errors();

                $redirect = redirect()->to($this->adminLink);

                if (! empty($errors)) {
                    return $redirect->withInput()->with('errors', $errors);
                }

                return $redirect->withInput()->with('error', 'Failed to create payroll period.');
            }

            $period = $this->payrollPeriodsModel->find($id);

            if (! $period) {
                return redirect()->to($this->adminLink)
                    ->with('error', 'Payroll period was created but could not be loaded.');
            }

            try {
                $branchId = $this->request->getPost('branch_id');
                $branchId = $branchId ? (int) $branchId : null;

                $payrollService = new PayrollGenerationService();
                $results        = $payrollService->generatePayrollForPeriod($period, auth()->id(), $branchId);

                if (! empty($results['blocked'])) {
                    if (! empty($results['messages'])) {
                        session()->setFlashdata('generation_details', $results['messages']);
                    }

                    return redirect()
                        ->to($this->adminLink)
                        ->with('error', ! empty($results['messages']) ? implode(' ', $results['messages']) : 'Payroll generation was blocked.');
                }

                $this->payrollPeriodsModel->update($period->id, ['status' => 'Processing'], false);

                $branchMsg    = $branchId ? ' for selected branch' : '';
                $successCount = $results['success'] ?? 0;
                $errorCount   = $results['errors'] ?? 0;

                if ($successCount === 0 && $errorCount === 0) {
                    $flashKey = 'warning';
                    $message  = "Payroll period was created, but no active employees were found{$branchMsg} for payroll generation.";
                } else {
                    $flashKey = 'primary';
                    $message  = "Payroll period created and payroll generated successfully{$branchMsg}";

                    if ($errorCount > 0) {
                        $flashKey = 'primary';
                    }
                }

                if (! empty($results['messages'])) {
                    session()->setFlashdata('generation_details', $results['messages']);
                }

                return redirect()
                    ->to($this->adminLink . 'payroll-sheets/' . $period->hash_id)
                    ->with($flashKey, $message);
            } catch (\Throwable $e) {
                log_message('error', 'Payroll generation failed for period ID {id}: {error}', [
                    'id'    => $period->id ?? null,
                    'error' => $e->getMessage(),
                ]);

                return redirect()
                    ->to($this->adminLink . 'payroll-sheets/' . $period->hash_id)
                    ->with('warning', 'Payroll period was created but payroll generation failed. Please review the period and try again.');
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error creating payroll period: {error}', ['error' => $e->getMessage()]);

            return redirect()
                ->to($this->adminLink)
                ->with('error', 'An unexpected error occurred while creating the payroll period.');
        }
    }

    /**
     * Load confirmation modal for changing period status 
     */
    public function changeStatusModal(string $hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);

        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $newStatus = $this->request->getGet('status');

        if (! $newStatus || ! in_array($newStatus, $period->getNextAllowedStatuses())) {
            return redirect()->back()->with('error', 'Invalid status transition.');
        }

        return view($this->viewPrefix . '_change_status_modal', [
            'period'    => $period,
            'newStatus' => $newStatus,
            'adminLink' => $this->adminLink,
        ]);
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

        $payrollSheetsCount = $this->payrollSheetsModel->countByPeriod($period->id);

        $logsModel = new \App\Modules\Payroll\Models\PayrollGenerationLogsModel();
        $skippedCount = $logsModel->where('payroll_period_id', $period->id)->where('status', 'pending')->countAllResults();

        $view = $this->viewPrefix . 'show';
        $data = [
            'period'             => $period,
            'payrollSheetsCount' => $payrollSheetsCount,
            'skippedCount'       => $skippedCount,
            'adminLink'          => $this->adminLink,
        ];

        return $this->render($view, $data);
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

        $view = $this->viewPrefix . 'form';
        $data = [
            'period'    => $period,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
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

        $data = $this->request->getPost();
        $returnUrl = trim((string) ($data['return_url'] ?? ''));

        if (isset($data['period_year'], $data['period_month'])) {
            $currentYear  = (int) date('Y');
            $currentMonth = (int) date('n');
            $periodYear   = (int) $data['period_year'];
            $periodMonth  = (int) $data['period_month'];

            if ($periodYear > $currentYear || ($periodYear === $currentYear && $periodMonth > $currentMonth)) {
                $errorMsg = 'You cannot generate payroll periods for future months.';
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON(['success' => false, 'message' => $errorMsg]);
                }

                $redirectUrl = $returnUrl !== '' ? $returnUrl : ($this->adminLink . 'show/' . $hashId);
                return redirect()->to($redirectUrl)->with('error', $errorMsg);
            }
        }

        if ($returnUrl !== '' && (strpos($returnUrl, 'edit-period-modal') !== false || strpos($returnUrl, 'create-period-modal') !== false)) {
            $returnUrl = '';
        }

        if (isset($data['period_year'], $data['period_month'])
            && $this->payrollPeriodsModel->periodExists((int) $data['period_year'], (int) $data['period_month'], $period->id)) {
            $errorMsg = 'A payroll period already exists for this year and month.';
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => $errorMsg]);
            }

            $redirectUrl = $returnUrl !== '' ? $returnUrl : ($this->adminLink . 'show/' . $hashId);
            return redirect()->to($redirectUrl)->with('error', $errorMsg);
        }

        try {
            $success = $this->payrollPeriodsModel->update($period->id, $data);

            if ($success) {
                if ($this->request->isAJAX()) {
                    $redirectUrl = $returnUrl !== '' ? $returnUrl : ($this->adminLink . 'show/' . $hashId);
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Payroll period updated successfully.',
                        'redirect' => $redirectUrl,
                    ]);
                }

                $redirectUrl = $returnUrl !== '' ? $returnUrl : ($this->adminLink . 'show/' . $hashId);
                return redirect()->to($redirectUrl)->with('message', 'Payroll period updated successfully.');
            }

            $errors = $this->payrollPeriodsModel->errors();
            if (! empty($errors)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors'  => $errors,
                    ]);
                }

                $redirectUrl = $returnUrl !== '' ? $returnUrl : ($this->adminLink . 'show/' . $hashId);
                return redirect()->to($redirectUrl)->withInput()->with('errors', $errors);
            }

            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update payroll period.',
                ]);
            }

            $redirectUrl = $returnUrl !== '' ? $returnUrl : ($this->adminLink . 'show/' . $hashId);
            return redirect()->to($redirectUrl)->with('error', 'Failed to update payroll period.');
        } catch (\Exception $e) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage(),
                ]);
            }

            $redirectUrl = $returnUrl !== '' ? $returnUrl : ($this->adminLink . 'show/' . $hashId);
            return redirect()->to($redirectUrl)->withInput()->with('error', 'Error: ' . $e->getMessage());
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

        try {
            $db = \Config\Database::connect();

            $db->transStart();
            $this->payrollSheetsModel->deleteByPeriod((int) $period->id);
            $periodDeleted = $this->payrollPeriodsModel->delete((int) $period->id);
            $db->transComplete();

            $success = $db->transStatus() && (bool) $periodDeleted;

            if ($success) {
                return redirect()->to($this->adminLink)->with('message', 'Payroll period deleted successfully.');
            }

            return redirect()->to($this->adminLink)->with('error', 'Failed to delete payroll period.');
        } catch (\Exception $e) {
            return redirect()->to($this->adminLink)->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function deletePeriodModal(string $hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        if (! $period) {
            return $this->response->setStatusCode(404)->setBody('Payroll period not found');
        }

        $view = $this->viewPrefix . '_delete_period_modal';
        $data = [
            'period'    => $period,
            'adminLink' => $this->adminLink,
        ];

        return view($view, $data);
    }

    public function deletePeriod(string $hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
            }

            return $this->response->setJSON(['success' => false, 'message' => lang('Bonfire.notAuthorized')]);
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        if (! $period) {
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                return $this->response->setStatusCode(404)->setBody('Payroll period not found');
            }

            return $this->response->setJSON(['success' => false, 'message' => 'Payroll period not found']);
        }



        if (in_array($period->status, ['Completed', 'Locked'])) {            
            /*throw new \Exception(
                "Payroll #{$hashId} cannot be deleted. Current status is '{$period->status}'."
            );
            */
            echo alert('danger', "Cannot Delete Payroll. This payroll cannot be deleted because its status is already marked as '<b>{$period->status}</b>.'");
            exit();


        }



        try {
            $db = \Config\Database::connect();

            $db->transStart();
            $this->payrollSheetsModel->deleteByPeriod((int) $period->id);
            $periodDeleted = $this->payrollPeriodsModel->delete((int) $period->id);
            $db->transComplete();

            $success = $db->transStatus() && (bool) $periodDeleted;
            $redirectUrl = $this->adminLink;

            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                if ($success) {
                    return $this->response->setHeader('HX-Redirect', $redirectUrl)->setBody('');
                }

                return $this->response->setStatusCode(400)->setBody('Failed to delete payroll period.');
            }

            return $this->response->setJSON([
                'success' => $success,
                'message' => $success ? 'Payroll period deleted successfully.' : 'Failed to delete payroll period.',
                'redirect' => $redirectUrl,
            ]);
        } catch (\Exception $e) {
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                return $this->response->setStatusCode(500)->setBody('Error: ' . $e->getMessage());
            }

            return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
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
        file_put_contents($logFile, '[' . $timestamp . ']  PAYROLL GENERATION STARTED - HashId: ' . $hashId . PHP_EOL, FILE_APPEND | LOCK_EX);
        
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $currentYear  = (int) date('Y');
        $currentMonth = (int) date('n');
        $periodYear   = (int) ($period->period_year ?? 0);
        $periodMonth  = (int) ($period->period_month ?? 0);
        if ($periodYear > $currentYear || ($periodYear === $currentYear && $periodMonth > $currentMonth)) {
            return redirect()->to($this->adminLink)->with('error', 'You cannot generate payroll periods for future months.');
        }

        
        if ($period->status === 'Locked') {
            return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)
                          ->with('error', 'Payroll cannot be generated for a locked period.');
        }

        try {
            $branchId = $this->request->getGet('branch_id') ?? $this->request->getPost('branch_id');
            $branchId = $branchId ? (int)$branchId : null;
            
            $payrollService = new PayrollGenerationService();
            
            $results = $payrollService->generatePayrollForPeriod($period, auth()->id(), $branchId);

            if (! empty($results['blocked'])) {
                if (! empty($results['messages'])) {
                    session()->setFlashdata('generation_details', $results['messages']);
                }

                return redirect()->to($this->adminLink)->with('error', ! empty($results['messages']) ? implode(' ', $results['messages']) : 'Payroll generation was blocked.');
            }
            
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

    public function generateMissingPayroll(string $hashId)
    {
        $timestamp = date('Y-m-d H:i:s');
        
        error_log('=== MISSING PAYROLL GENERATION STARTED === HashId: ' . $hashId . ' Time: ' . $timestamp);
        
        $logFile = WRITEPATH . 'logs/log-' . date('Y-m-d') . '.log';
        file_put_contents($logFile, '[' . $timestamp . ']  MISSING PAYROLL GENERATION STARTED - HashId: ' . $hashId . PHP_EOL, FILE_APPEND | LOCK_EX);
        
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $currentYear  = (int) date('Y');
        $currentMonth = (int) date('n');
        $periodYear   = (int) ($period->period_year ?? 0);
        $periodMonth  = (int) ($period->period_month ?? 0);
        if ($periodYear > $currentYear || ($periodYear === $currentYear && $periodMonth > $currentMonth)) {
            return redirect()->to($this->adminLink)->with('error', 'You cannot generate payroll periods for future months.');
        }

        
        if ($period->status === 'Locked') {
            return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)
                          ->with('error', 'Payroll cannot be generated for a locked period.');
        }

        try {
            $branchId = $this->request->getGet('branch_id') ?? $this->request->getPost('branch_id');
            $branchId = $branchId ? (int)$branchId : null;
            
            $payrollService = new PayrollGenerationService();
            
            $results = $payrollService->generatePayrollForPeriod($period, auth()->id(), $branchId, true);

            if (! empty($results['blocked'])) {
                if (! empty($results['messages'])) {
                    session()->setFlashdata('generation_details', $results['messages']);
                }

                return redirect()->to($this->adminLink)->with('error', ! empty($results['messages']) ? implode(' ', $results['messages']) : 'Payroll generation was blocked.');
            }
            
            if ($period->status === 'Draft') {
                $updateResult = $this->payrollPeriodsModel->update($period->id, ['status' => 'Processing'], false);
            }
            
            $branchMsg = $branchId ? " for selected branch" : "";
            $message = "Missing payroll generation completed{$branchMsg}. Success: {$results['success']}";
            
            if (!empty($results['messages'])) {
                session()->setFlashdata('generation_details', $results['messages']);
            }
            
            return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)->with('message', $message);
            
        } catch (\Exception $e) {
            return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)
                          ->with('error', 'Error generating missing payroll: ' . $e->getMessage());
        }
    }

    public function generateMissingPayrollModal(string $hashId)
    {
        if (! auth()->user()->can('payroll.create')) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);
        if (! $period) {
            return $this->response->setStatusCode(404)->setBody('Payroll period not found');
        }

        $view = $this->viewPrefix . '_generate_missing_modal';
        $data = [
            'period'    => $period,
            'adminLink' => $this->adminLink,
        ];

        return view($view, $data);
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

        $sheets = $this->payrollSheetsModel->getWithDetails($period->id);
        $stats  = $this->payrollSheetsModel->getPeriodStatistics($period->id);
        $employeeIds = array_column($sheets, 'employee_id');

        $employeeBanks      = $this->payrollSheetsModel->getEmployeeBanksForEmployees($employeeIds);
        $companyPaymentBank = $this->payrollSheetsModel->getCompanyPaymentBank();

        $branches = $this->branchesModel->getBranchesForDropdown();

        $benefits     = [];
        $benefitTypes = [];
        $sheetIds = array_column($sheets, 'id');

        if (! empty($sheetIds)) {
            $snapshotBenefits = $this->payrollSheetsModel->getBenefitSnapshotsForSheets($sheetIds);
            if (! empty($snapshotBenefits)) {
                $benefits = $snapshotBenefits;
                $benefitTypes = $this->payrollSheetsModel->getBenefitTypeNamesFromSnapshots($sheetIds);
            } elseif (! empty($employeeIds)) {
                $benefitRows = $this->payrollSheetsModel
                    ->getBenefitDefaultsForEmployeesInPeriod($employeeIds, $period->start_date, $period->end_date);

                foreach ($benefitRows as $benefit) {
                    $benefit->amount = (float) ($benefit->default_amount ?? 0);
                    $benefits[]      = $benefit;
                }

                $benefitTypes = $this->payrollSheetsModel
                    ->getBenefitTypesForEmployeesInPeriod($employeeIds, $period->start_date, $period->end_date);
            }
        }

        $deductions     = [];
        $deductionTypes = [];
        if (! empty($sheetIds)) {
            $snapshotDeductions = $this->payrollSheetsModel->getDeductionSnapshotsForSheets($sheetIds);
            if (! empty($snapshotDeductions)) {
                $deductions = $snapshotDeductions;
                $deductionTypes = $this->payrollSheetsModel->getDeductionTypeNamesFromSnapshots($sheetIds);
            } elseif (! empty($employeeIds)) {
                $deductionData = $this->payrollSheetsModel
                    ->getDeductionsForEmployeesInPeriod($employeeIds, $period->start_date, $period->end_date);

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
                    $deductions[]      = $deduction;
                }

                $deductionTypes = $this->payrollSheetsModel
                    ->getDeductionTypesForEmployeesInPeriod($employeeIds, $period->start_date, $period->end_date);
            }
        }

        $benefitGroups = [];
        $benefitsByGroupSlug = [];
        if (! empty($benefits)) {

            $groupRows = $this->benefitsModel->getBenefitGroupsForPayroll();

            foreach (($groupRows ?? []) as $g) {
                $gid = (int) ($g->id ?? 0);
                if ($gid < 1) {
                    continue;
                }
                $label = (string) ($g->name ?? '');
                $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($label));
                $benefitGroups[] = [
                    'id'    => $gid,
                    'label' => $label,
                    'slug'  => $slug,
                ];
            }

            $benefitTypeNameToGroupIds = [];
            $benefitTypeRows = $this->benefitTypesModel->getNameToGroupMappings();

            foreach (($benefitTypeRows ?? []) as $bt) {
                $name = strtolower(trim((string) ($bt->name ?? '')));
                if ($name === '') {
                    continue;
                }
                $benefitTypeNameToGroupIds[$name][] = (int) ($bt->benefit_id ?? 0);
            }

            // Check if there are any ungrouped benefits before adding ungrouped tab
            $hasUngrouped = false;
            foreach ($benefits as $benefitRow) {
                $benefitName = strtolower(trim((string) ($benefitRow->benefit_name ?? '')));
                $groupIds = $benefitTypeNameToGroupIds[$benefitName] ?? [];
                if (empty($groupIds)) {
                    $hasUngrouped = true;
                    break;
                }
            }

            if ($hasUngrouped) {
                $benefitGroups[] = [
                    'id'    => 0,
                    'label' => 'Ungrouped',
                    'slug'  => 'ungrouped',
                ];
            }

            foreach ($benefitGroups as $group) {
                $benefitsByGroupSlug[(string) ($group['slug'] ?? '')] = [];
            }

            foreach ($benefits as $benefitRow) {
                $benefitName = strtolower(trim((string) ($benefitRow->benefit_name ?? '')));
                $groupIds = $benefitTypeNameToGroupIds[$benefitName] ?? [];

                if (empty($groupIds)) {
                    $benefitsByGroupSlug['ungrouped'][] = $benefitRow;
                    continue;
                }

                foreach ($groupIds as $groupId) {
                    $groupSlug = null;
                    foreach ($benefitGroups as $group) {
                        if ((int) ($group['id'] ?? -1) === $groupId) {
                            $groupSlug = (string) ($group['slug'] ?? null);
                            break;
                        }
                    }

                    if ($groupSlug && isset($benefitsByGroupSlug[$groupSlug])) {
                        $benefitsByGroupSlug[$groupSlug][] = $benefitRow;
                    }
                }
            }
        }

        $pensionSheets = array_filter($sheets, function($sheet) {
            $empAmount = (float) ($sheet->pension_employee_amount ?? $sheet->pension_employee ?? 0);
            $emprAmount = (float) ($sheet->pension_employer_amount ?? $sheet->pension_employer ?? 0);
            return !($empAmount == 0 && $emprAmount == 0);
        });

        $logsModel = new \App\Modules\Payroll\Models\PayrollGenerationLogsModel();
        $skippedCount = $logsModel->where('payroll_period_id', $period->id)->where('status', 'pending')->countAllResults();

        $view = $this->viewPrefix . 'payroll_sheets';
        $data = [
            'period'            => $period,
            'sheets'            => $sheets,
            'stats'             => $stats,
            'employeeBanks'     => $employeeBanks,
            'companyPaymentBank'=> $companyPaymentBank,
            'benefits'          => $benefits,
            'benefitTypes'      => $benefitTypes,
            'benefitGroups'     => $benefitGroups,
            'benefitsByGroupSlug' => $benefitsByGroupSlug,
            'deductions'        => $deductions,
            'deductionTypes'    => $deductionTypes,
            'branches'          => $branches,
            'adminLink'         => $this->adminLink,
            'pensionSheets'     => array_values($pensionSheets),
            'skippedCount'      => $skippedCount,
        ];

        return $this->render($view, $data);
    }

    public function exportModal(string $hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);

        if (! $period) {
            return $this->response->setStatusCode(404)->setBody('Period not found');
        }

        $sheets      = $this->payrollSheetsModel->getWithDetails($period->id);
        $employeeIds = array_column($sheets, 'employee_id');
        $sheetIds    = array_column($sheets, 'id');

        $branches = $this->branchesModel->getBranchesForDropdown();

        $benefitTypes = [];
        if (! empty($sheetIds)) {
            $snapshotBenefits = $this->payrollSheetsModel->getBenefitSnapshotsForSheets($sheetIds);
            if (! empty($snapshotBenefits)) {
                $benefitTypes = $this->payrollSheetsModel->getBenefitTypeNamesFromSnapshots($sheetIds);
            } elseif (! empty($employeeIds)) {
                $benefitTypes = $this->payrollSheetsModel
                    ->getBenefitTypesForEmployeesInPeriod($employeeIds, $period->start_date, $period->end_date);
            }
        }

        $deductionTypes = [];
        if (! empty($sheetIds)) {
            $snapshotDeductions = $this->payrollSheetsModel->getDeductionSnapshotsForSheets($sheetIds);
            if (! empty($snapshotDeductions)) {
                $deductionTypes = $this->payrollSheetsModel->getDeductionTypeNamesFromSnapshots($sheetIds);
            } elseif (! empty($employeeIds)) {
                $deductionTypes = $this->payrollSheetsModel
                    ->getDeductionTypesForEmployeesInPeriod($employeeIds, $period->start_date, $period->end_date);
            }
        }

        $benefitGroups = [];
        $groupRows = $this->benefitsModel->getBenefitGroupsForPayroll();

        foreach (($groupRows ?? []) as $g) {
            $gid = (int) ($g->id ?? 0);
            if ($gid < 1) {
                continue;
            }
            $label = (string) ($g->name ?? '');
            $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($label));
            $benefitGroups[] = [
                'id'    => $gid,
                'label' => $label,
                'slug'  => $slug,
            ];
        }

        // Check if there are any ungrouped benefits before adding ungrouped tab
        $hasUngrouped = false;
        
        // Fetch group mapping for benefit types by name
        $nameToGroupMapping = [];
        $mappings = $this->benefitTypesModel->getNameToGroupMappings();
        foreach ($mappings as $m) {
            $nameToGroupMapping[strtolower(trim($m->name))][] = $m->benefit_id;
        }

        foreach ($benefitTypes as $benefitTypeName) {
            $normalizedName = strtolower(trim($benefitTypeName));
            $groupIds = $nameToGroupMapping[$normalizedName] ?? [];
            if (empty($groupIds)) {
                $hasUngrouped = true;
                break;
            }
        }

        if ($hasUngrouped) {
            $benefitGroups[] = [
                'id'    => 0,
                'label' => 'Ungrouped',
                'slug'  => 'ungrouped',
            ];
        }

        $view = $this->viewPrefix . '_export_modal';
        $data = [
            'period'         => $period,
            'branches'       => $branches,
            'benefitTypes'   => $benefitTypes,
            'benefitGroups'  => $benefitGroups,
            'deductionTypes' => $deductionTypes,
            'adminLink'      => $this->adminLink,
        ];

        return view($view, $data);
    }

    /**
     * Load edit payroll sheet modal
     */
    public function editSheetModal(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $sheet = $this->payrollSheetsModel->findByHashId($sheetHashId);

        if (! $sheet) {
            return $this->response->setStatusCode(404)->setBody('Payroll sheet not found');
        }

        $period = $this->payrollPeriodsModel->find($sheet->payroll_period_id);

        if (! $period) {
            return $this->response->setStatusCode(404)->setBody('Payroll period not found');
        }

        if (! in_array($period->status, ['Draft', 'Processing'], true)) {
            return $this->response->setStatusCode(400)->setBody('Payroll sheet can only be edited when the period is in Draft or Processing status');
        }

        if (! $sheet->canEdit()) {
            return $this->response->setStatusCode(400)->setBody('This payroll sheet cannot be edited in its current status.');
        }

        $employee = $this->employeesModel->find($sheet->employee_id);
        $user = null;
        if ($employee && $employee->user_id) {
            $user = $this->usersModel->find($employee->user_id);
        }

        $view = $this->viewPrefix . '_edit_sheet_modal';
        $data = [
            'sheet'     => $sheet,
            'period'    => $period,
            'employee'  => $employee,
            'user'      => $user,
            'adminLink' => $this->adminLink,
        ];

        return view($view, $data);
    }

    /**
     * Update payroll sheet values from edit modal
     */
    public function updatePayrollSheet(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
            }

            return $this->response->setJSON(['success' => false, 'message' => lang('Bonfire.notAuthorized')]);
        }

        $sheet = $this->payrollSheetsModel->findByHashId($sheetHashId);
        if (! $sheet) {
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                return $this->response->setStatusCode(404)->setBody('Payroll sheet not found');
            }

            return $this->response->setJSON(['success' => false, 'message' => 'Payroll sheet not found']);
        }

        $period = $this->payrollPeriodsModel->find($sheet->payroll_period_id);
        if (! $period) {
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                return $this->response->setStatusCode(404)->setBody('Payroll period not found');
            }

            return $this->response->setJSON(['success' => false, 'message' => 'Payroll period not found']);
        }

        if (! in_array($period->status, ['Draft', 'Processing'], true)) {
            $msg = 'Payroll sheet can only be edited when the period is in Draft or Processing status';
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                return $this->response->setStatusCode(400)->setBody($msg);
            }

            return $this->response->setJSON(['success' => false, 'message' => $msg]);
        }

        if (! $sheet->canEdit()) {
            $msg = 'This payroll sheet cannot be edited in its current status.';
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                return $this->response->setStatusCode(400)->setBody($msg);
            }

            return $this->response->setJSON(['success' => false, 'message' => $msg]);
        }

        $commissionAndIncentive = (float) ($this->request->getPost('commission_and_incentive') ?? 0);
        $otherDeductions = (float) ($this->request->getPost('other_deductions') ?? 0);

        if ($commissionAndIncentive < 0) {
            $commissionAndIncentive = 0;
        }

        if ($otherDeductions < 0) {
            $otherDeductions = 0;
        }

        $basicSalary = (float) ($sheet->basic_salary ?? 0);
        $absenceDeduction = (float) ($sheet->absence_deduction ?? 0);
        $overtimePay = (float) ($sheet->overtime_pay ?? 0);

        $grossPay = (float) ($sheet->gross_pay ?? 0);
        $previousCommission = (float) ($sheet->commission_and_incentive ?? 0);
        $grossPay = $grossPay - $previousCommission + $commissionAndIncentive;

        if ($grossPay <= 0) {
            $grossPay = $basicSalary - $absenceDeduction + $overtimePay + $commissionAndIncentive;
        }
        $taxableIncome = (float) ($sheet->taxable_income ?? 0);

        $taxableIncome = $taxableIncome - $previousCommission + $commissionAndIncentive;

        $incomeTax = $this->calculateIncomeTaxAmount($taxableIncome);

        $pensionEmployee = (float) ($sheet->pension_employee_amount ?? 0);
        $pfEmployee = (float) ($sheet->provident_fund_employee_share_amount ?? 0);

        $totalDeductions = $pensionEmployee +
            $pfEmployee +
            $incomeTax +
            (float) ($sheet->cost_sharing ?? 0) +
            (float) ($sheet->life_insurance ?? 0) +
            (float) ($sheet->medical_excess_deduction ?? 0) +
            (float) ($sheet->labour_union ?? 0) +
            (float) ($sheet->penalty ?? 0) +
            (float) ($sheet->staff_loan_short_term ?? 0) +
            (float) ($sheet->staff_loan_long_term ?? 0) +
            (float) ($sheet->telephone_excess_deduction ?? 0) +
            (float) ($sheet->provident_fund_bank_balance_deduction ?? 0) +
            $otherDeductions;

        $employerPension = (float) ($sheet->pension_employer_amount ?? 0);
        $originalGrossPay = $grossPay - $employerPension;
        $netPay = $originalGrossPay - $totalDeductions;

        $updateData = [
            'commission_and_incentive' => $commissionAndIncentive,
            'other_deductions' => $otherDeductions,
            'gross_pay' => $grossPay,
            'taxable_income' => $taxableIncome,
            'income_tax' => $incomeTax,
            'total_deductions' => $totalDeductions,
            'net_pay' => $netPay,
        ];

        $success = $this->payrollSheetsModel->update($sheet->id, $updateData);
        if (! $success) {
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                return $this->response->setStatusCode(400)->setBody('Failed to update payroll sheet');
            }

            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update payroll sheet']);
        }

        $redirectUrl = $this->adminLink . 'payroll-sheets/' . $period->hash_id;

        if ($this->request->getHeaderLine('HX-Request') === 'true') {
            return $this->response->setHeader('HX-Redirect', $redirectUrl)->setBody('');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'message' => 'Payroll sheet updated', 'redirect' => $redirectUrl]);
        }

        return redirect()->to($redirectUrl)->with('message', 'Payroll sheet updated');
    }

    /**
     * View individual payroll sheet details
     */
    public function viewPayrollSheetDetails(string $hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $sheet = $this->payrollSheetsModel->findByHashId($hashId);
        
        if (! $sheet) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $period = $this->payrollPeriodsModel->find($sheet->payroll_period_id);
        
        if (! $period) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $employee = $this->employeesModel->find($sheet->employee_id);
        
        if (! $employee) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($employee->user_id) {
            $user = $this->usersModel->find($employee->user_id);
            if ($user) {
                $employee->first_name = $user->first_name;
                $employee->last_name = $user->last_name;
                $employee->email = $user->email;
            }
        }
        $benefits   = $this->payrollSheetsModel->getBenefitSnapshotsForSheets([(int) $sheet->id]);
        $deductions = $this->payrollSheetsModel->getDeductionSnapshotsForSheets([(int) $sheet->id]);

        $view = $this->viewPrefix . 'payroll_sheet_details';
        $data = [
            'sheet'      => $sheet,
            'period'     => $period,
            'employee'   => $employee,
            'benefits'   => $benefits,
            'deductions' => $deductions,
            'adminLink'  => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * HTMX endpoint to load the generate next period modal
     */
    public function generateNextModal()
    {
        if (! auth()->user()->can('payroll.create')) {
            return $this->response->setStatusCode(403)->setBody('Not authorized');
        }

        $branches = $this->branchesModel->getBranchesForDropdown();

        $view = $this->viewPrefix . '_generate_next_modal';
        $data = [
            'branches'  => $branches,
            'adminLink' => $this->adminLink,
        ];

        return view($view, $data);
    }

    /**
     * HTMX endpoint to load the create period modal
     */
    public function createModal()
    {
        if (! auth()->user()->can('payroll.create')) {
            return $this->response->setStatusCode(403)->setBody('Not authorized');
        }

        $branches = $this->branchesModel->getBranchesForDropdown();
        $workingDays = model(CompanyWorkSettingsModel::class)->getWorkingDaysArray();
        $workEntryBatches = $this->workEntryBatchesModel->getRecentBatches(50);

        $usedBatchIds = $this->payrollPeriodsModel->getUsedBatchIds();

        $workEntriesModel = model(WorkEntriesModel::class);
        $workEntryBatches = array_values(array_filter($workEntryBatches, static function ($batch) use ($usedBatchIds, $workEntriesModel) {
            $batchId = (int) ($batch->id ?? 0);
            if ($batchId <= 0) {
                return false;
            }

            if (in_array($batchId, $usedBatchIds, true)) {
                return false;
            }

            $unapprovedCount = $workEntriesModel->countUnapprovedEntries($batchId);

            return $unapprovedCount === 0;
        }));
        $returnUrl = $this->request->getHeaderLine('HX-Current-URL');

        if ($returnUrl === '') {
            $returnUrl = $this->request->getHeaderLine('Referer');
        }

        if ($returnUrl === '') {
            $returnUrl = previous_url();
        }

        if ($returnUrl !== '' && (strpos($returnUrl, 'edit-period-modal') !== false || strpos($returnUrl, 'create-period-modal') !== false)) {
            $returnUrl = '';
        }

        $view = $this->viewPrefix . '_form_modal';
        $data = [
            'period'   => new PayrollPeriod(),
            'branches' => $branches,
            'workingDays' => $workingDays,
            'workEntryBatches' => $workEntryBatches,
            'adminLink'=> $this->adminLink,
            'returnUrl'=> $returnUrl,
        ];

        return view($view, $data);
    }

    /**
     * HTMX endpoint to load the edit period modal
     */
    public function editModal(string $hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return $this->response->setStatusCode(403)->setBody('Not authorized');
        }

        $period = $this->payrollPeriodsModel->findByHashId($hashId);

        if (! $period) {
            return $this->response->setStatusCode(404)->setBody('Period not found');
        }

        if (! $period->canEdit()) {
            return $this->response->setStatusCode(400)->setBody('This payroll period cannot be edited in its current status.');
        }

        $branches = $this->branchesModel->getBranchesForDropdown();
        $workingDays = model(CompanyWorkSettingsModel::class)->getWorkingDaysArray();

        $workEntryBatches = $this->workEntryBatchesModel->getRecentBatches(50);

        $usedBatchIds = $this->payrollPeriodsModel->getUsedBatchIds();

        $currentBatchId = (int) ($period->work_entry_batch_id ?? 0);
        $workEntriesModel = model(WorkEntriesModel::class);
        $workEntryBatches = array_values(array_filter($workEntryBatches, static function ($batch) use ($usedBatchIds, $currentBatchId, $workEntriesModel) {
            $batchId = (int) ($batch->id ?? 0);
            if ($batchId <= 0) {
                return false;
            }

            if ($batchId !== $currentBatchId && in_array($batchId, $usedBatchIds, true)) {
                return false;
            }

            $unapprovedCount = $this->workEntriesModel->countUnapprovedEntries($batchId);

            return $unapprovedCount === 0 || $batchId === $currentBatchId;
        }));
        $returnUrl = $this->request->getHeaderLine('HX-Current-URL');

        if ($returnUrl === '') {
            $returnUrl = $this->request->getHeaderLine('Referer');
        }

        if ($returnUrl === '') {
            $returnUrl = previous_url();
        }

        if ($returnUrl !== '' && (strpos($returnUrl, 'edit-period-modal') !== false || strpos($returnUrl, 'create-period-modal') !== false)) {
            $returnUrl = '';
        }

        $view = $this->viewPrefix . '_form_modal';
        $data = [
            'period'    => $period,
            'branches'  => $branches,
            'workingDays' => $workingDays,
            'workEntryBatches' => $workEntryBatches,
            'adminLink' => $this->adminLink,
            'returnUrl' => $returnUrl,
        ];

        return view($view, $data);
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

        $branches = $this->branchesModel->getBranchesForDropdown();

        $view = $this->viewPrefix . '_generate_for_branch_modal';
        $data = [
            'period'   => $period,
            'branches' => $branches,
            'adminLink'=> $this->adminLink,
        ];

        return view($view, $data);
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
            $branchId = $this->request->getPost('branch_id');
            $branchId = $branchId ? (int) $branchId : null;

            $lastPeriod = $this->payrollPeriodsModel
                ->orderBy('period_year', 'DESC')
                ->orderBy('period_month', 'DESC')
                ->first();

            if (! $lastPeriod) {
                $nextYear  = (int) date('Y');
                $nextMonth = (int) date('n');
            } else {
                $nextYear  = (int) $lastPeriod->period_year;
                $nextMonth = (int) $lastPeriod->period_month + 1;
                if ($nextMonth > 12) {
                    $nextMonth = 1;
                    $nextYear++;
                }
            }

            $nextStartDate = date('Y-m-01', mktime(0, 0, 0, $nextMonth, 1, $nextYear));
            $nextEndDate   = date('Y-m-t', mktime(0, 0, 0, $nextMonth, 1, $nextYear));

            $isFuturePeriod = ($nextYear > (int) date('Y'))
                || ($nextYear === (int) date('Y') && $nextMonth > (int) date('n'));

            $approvedEntriesCount = $this->workEntriesModel->countApprovedEntriesInRange($nextStartDate, $nextEndDate, $branchId);
            if ($approvedEntriesCount === 0) {
                $messages = [];
                if ($isFuturePeriod) {
                    $messages[] = 'This payroll period is in the future.';
                }
                $messages[] = 'No approved work entry for this month, contact the HR.';

                session()->setFlashdata('generation_details', $messages);
                return redirect()->to($this->adminLink)
                    ->with('error', implode(' ', $messages));
            }

            $period = $this->payrollPeriodsModel->generateNextPeriod();
            
            if ($period) {
                try {
                    $payrollService = new PayrollGenerationService();

                    $results = $payrollService->generatePayrollForPeriod($period, auth()->id(), $branchId);

                    if (! empty($results['blocked'])) {
                        if (! empty($results['messages'])) {
                            session()->setFlashdata('generation_details', $results['messages']);
                        }

                        return redirect()->to($this->adminLink)->with('error', ! empty($results['messages']) ? implode(' ', $results['messages']) : 'Payroll generation was blocked.');
                    }
                    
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
                              ->with('error', 'Could not generate next period. It may already exist or it may be a future month.');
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

        $newStatus = $this->request->getPost('status');
        
        if (! in_array($newStatus, $period->getNextAllowedStatuses())) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid status transition.']);
            }

            return redirect()->back()->with('error', 'Invalid status transition.');
        }

        try {
            $success = $this->payrollPeriodsModel->update($period->id, ['status' => $newStatus]);
            
            if ($success) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => "Period status changed to {$newStatus} successfully.",
                    ]);
                }

                return redirect()->to($this->adminLink)->with('message', "Period status changed to {$newStatus} successfully.");
            } else {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Failed to change period status.',
                    ]);
                }

                return redirect()->back()->with('error', 'Failed to change period status.');
            }
        } catch (\Exception $e) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage(),
                ]);
            }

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
                    if (! $period) {
                        return $this->response->setJSON(['success' => false, 'message' => 'Cannot delete this period']);
                    }

                    $db = \Config\Database::connect();

                    $db->transStart();
                    $this->payrollSheetsModel->deleteByPeriod((int) $period->id);
                    $periodDeleted = $this->payrollPeriodsModel->delete((int) $period->id);
                    $db->transComplete();

                    $success = $db->transStatus() && (bool) $periodDeleted;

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

    public function deletePayrollSheetModal(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $sheet = $this->payrollSheetsModel->findByHashId($sheetHashId);
        if (! $sheet) {
            return $this->response->setStatusCode(404)->setBody('Payroll sheet not found');
        }

        $period = $this->payrollPeriodsModel->find((int) $sheet->payroll_period_id);
        if (! $period) {
            return $this->response->setStatusCode(404)->setBody('Payroll period not found');
        }

        if (! in_array($period->status, ['Draft', 'Processing'], true)) {
            return $this->response->setStatusCode(400)->setBody('Cannot delete payroll sheet for this period in its current status');
        }

        if (! $sheet->canEdit()) {
            return $this->response->setStatusCode(400)->setBody('Cannot delete this payroll sheet in its current status');
        }

        $fatherPart = trim((string) ($sheet->last_name ?? ''));
        if ($fatherPart === '') {
            $fatherPart = trim((string) ($sheet->grand_father_name ?? ''));
        }
        $employeeName = trim((string) (($sheet->first_name ?? '') . ' ' . $fatherPart));

        $view = $this->viewPrefix . '_delete_sheet_modal';
        $data = [
            'sheet'        => $sheet,
            'period'       => $period,
            'employeeName' => $employeeName,
            'adminLink'    => $this->adminLink,
        ];

        return view($view, $data);
    }

    public function deletePayrollSheet(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
            }

            return $this->response->setJSON(['success' => false, 'message' => 'Not authorized']);
        }

        if (! $this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        try {
            $sheet = $this->payrollSheetsModel->findByHashId($sheetHashId);
            if (! $sheet) {
                return $this->response->setJSON(['success' => false, 'message' => 'Payroll sheet not found']);
            }

            $period = $this->payrollPeriodsModel->find((int) $sheet->payroll_period_id);
            if (! $period) {
                return $this->response->setJSON(['success' => false, 'message' => 'Payroll period not found']);
            }

            if (! in_array($period->status, ['Draft', 'Processing'])) {
                return $this->response->setJSON(['success' => false, 'message' => 'Cannot delete payroll sheet for this period in its current status']);
            }

            if (! $sheet->canEdit()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Cannot delete this payroll sheet in its current status']);
            }

            $deleted = $this->payrollSheetsModel->delete((int) $sheet->id);

            $redirectUrl = $this->adminLink . 'payroll-sheets/' . $period->hash_id;
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                if ($deleted) {
                    return $this->response->setHeader('HX-Redirect', $redirectUrl)->setBody('');
                }

                return $this->response->setStatusCode(400)->setBody('Failed to delete payroll sheet');
            }

            return $this->response->setJSON([
                'success' => (bool) $deleted,
                'message' => $deleted ? 'Payroll sheet deleted successfully' : 'Failed to delete payroll sheet',
                'redirect' => $redirectUrl,
            ]);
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
            $deleted = $this->payrollSheetsModel->deleteByPeriod($period->id);
            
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

        $sheet = $this->payrollSheetsModel->findByHashId($sheetHashId);

        if (!$sheet) {
            return redirect()->back()->with('error', 'Payroll sheet not found');
        }

        $view = $this->viewPrefix . '_verify_sheet_modal';
        $data = [
            'sheet'     => $sheet,
            'adminLink' => $this->adminLink,
        ];

        return view($view, $data);
    }

    /**
     * Show approve sheet modal
     */
    public function approveSheetModal(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', 'Not authorized');
        }

        $sheet = $this->payrollSheetsModel->findByHashId($sheetHashId);

        if (!$sheet) {
            return redirect()->back()->with('error', 'Payroll sheet not found');
        }

        $view = $this->viewPrefix . '_approve_sheet_modal';
        $data = [
            'sheet'     => $sheet,
            'adminLink' => $this->adminLink,
        ];

        return view($view, $data);
    }

    /**
     * Show paid sheet modal
     */
    public function paidSheetModal(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', 'Not authorized');
        }

        $sheet = $this->payrollSheetsModel->findByHashId($sheetHashId);

        if (!$sheet) {
            return redirect()->back()->with('error', 'Payroll sheet not found');
        }

        $view = $this->viewPrefix . '_paid_sheet_modal';
        $data = [
            'sheet'     => $sheet,
            'adminLink' => $this->adminLink,
        ];

        return view($view, $data);
    }

    public function backToVerifySheetModal(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', 'Not authorized');
        }

        $sheet = $this->payrollSheetsModel->findByHashId($sheetHashId);

        if (! $sheet) {
            return redirect()->back()->with('error', 'Payroll sheet not found');
        }

        if (! (method_exists($sheet, 'canBackToVerify') && $sheet->canBackToVerify())) {
            return redirect()->back()->with('error', 'Invalid status transition.');
        }

        $view = $this->viewPrefix . '_back_to_verify_sheet_modal';
        $data = [
            'sheet'     => $sheet,
            'adminLink' => $this->adminLink,
        ];

        return view($view, $data);
    }

    public function returnToDraftSheetModal(string $sheetHashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', 'Not authorized');
        }

        $sheet = $this->payrollSheetsModel->findByHashId($sheetHashId);

        if (! $sheet) {
            return redirect()->back()->with('error', 'Payroll sheet not found');
        }

        if (! (method_exists($sheet, 'canReturnToDraft') && $sheet->canReturnToDraft())) {
            return redirect()->back()->with('error', 'Invalid status transition.');
        }

        $view = $this->viewPrefix . '_return_to_draft_sheet_modal';
        $data = [
            'sheet'     => $sheet,
            'adminLink' => $this->adminLink,
        ];

        return view($view, $data);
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

        if (!in_array($newStatus, ['Draft', 'Verified', 'Approved', 'Paid'], true)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid status']);
        }

        try {
            $sheet = $this->payrollSheetsModel->findByHashId($sheetHashId);

            if (!$sheet) {
                return $this->response->setJSON(['success' => false, 'message' => 'Payroll sheet not found']);
            }

            // Store original status before update
            $originalStatus = $sheet->status;

            $canUpdate = false;
            switch ($newStatus) {
                case 'Verified':
                    $canUpdate = $sheet->canVerify() || (method_exists($sheet, 'canBackToVerify') && $sheet->canBackToVerify());
                    break;
                case 'Approved':
                    $canUpdate = $sheet->canApprove();
                    break;
                case 'Paid':
                    $canUpdate = $sheet->canMarkPaid();
                    break;
                case 'Draft':
                    $canUpdate = method_exists($sheet, 'canReturnToDraft') && $sheet->canReturnToDraft();
                    break;
            }

            if (!$canUpdate) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "Cannot change payroll sheet from {$sheet->status} to {$newStatus}"
                ]);
            }

            $success = $this->payrollSheetsModel->update($sheet->id, ['status' => $newStatus]);

            if ($success) {
                $period = $this->payrollPeriodsModel->find($sheet->payroll_period_id);
                if ($period) {
                    // If returning sheet to Verified (back to verify from Approved), set period status to Processing
                    if ($newStatus === 'Verified' && $originalStatus === 'Approved') {
                        $this->payrollPeriodsModel->update($period->id, ['status' => 'Processing']);
                    } else {
                        // Check if all sheets for this period are now finalized (Approved, Onhold, or Paid)
                        $totalSheets = $this->payrollSheetsModel->countByPeriod($period->id);
                        $finalizedSheets = $this->payrollSheetsModel->countFinalizedByPeriod($period->id);

                        if ($totalSheets > 0 && $totalSheets === $finalizedSheets) {
                            $this->payrollPeriodsModel->update($period->id, ['status' => 'Completed']);
                        }
                    }

                    if ($this->request->isAJAX()) {
                        return $this->response->setJSON([
                            'success' => true,
                            'message' => "Payroll sheet status updated to {$newStatus}"
                        ]);
                    }

                    return redirect()->to($this->adminLink . 'payroll-sheets/' . $period->hash_id)
                        ->with('message', "Payroll sheet status updated to {$newStatus}");
                }
                
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => "Payroll sheet status updated to {$newStatus}"
                    ]);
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

        if (! in_array($newStatus, ['Draft', 'Verified', 'Approved', 'Paid'], true)) {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        $successCount = 0;
        $errorCount   = 0;

        try {
            $hasBackToVerify = false;

            foreach ($sheetIds as $sheetId) {
                $sheet = $this->payrollSheetsModel->find($sheetId);

                if (! $sheet) {
                    $errorCount++;
                    continue;
                }

                if (($sheet->status ?? '') === 'Onhold') {
                    continue;
                }

                $canUpdate = false;

                switch ($newStatus) {
                    case 'Verified':
                        $canUpdate = $sheet->canVerify() || (method_exists($sheet, 'canBackToVerify') && $sheet->canBackToVerify());
                        // Track if any sheet is being returned from Approved to Verified
                        if ($canUpdate && $sheet->status === 'Approved') {
                            $hasBackToVerify = true;
                        }
                        break;
                    case 'Approved':
                        $canUpdate = $sheet->canApprove();
                        break;
                    case 'Paid':
                        $canUpdate = $sheet->canMarkPaid();
                        break;
                    case 'Draft':
                        $canUpdate = method_exists($sheet, 'canReturnToDraft') && $sheet->canReturnToDraft();
                        break;
                }

                if (! $canUpdate) {
                    $errorCount++;
                    continue;
                }

                try {
                    $updated = $this->payrollSheetsModel->update($sheet->id, ['status' => $newStatus]);
                } catch (\Throwable $e) {
                    $updated = false;
                }

                if ($updated) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
            }

            if ($successCount > 0) {
                // If returning sheets to Verified (back to verify from Approved), set period status to Processing
                // This must override any automatic completion status
                if ($hasBackToVerify) {
                    $this->payrollPeriodsModel->update($period->id, ['status' => 'Processing']);
                } else {
                    // Check if all sheets for this period are now finalized (Approved, Onhold, or Paid)
                    $totalSheets = $this->payrollSheetsModel->countByPeriod($period->id);
                    $finalizedSheets = $this->payrollSheetsModel->countFinalizedByPeriod($period->id);

                    if ($totalSheets > 0 && $totalSheets === $finalizedSheets) {
                        $this->payrollPeriodsModel->update($period->id, ['status' => 'Completed']);
                    }
                }

                $message = "Successfully updated {$successCount} payroll sheet(s) to {$newStatus}.";

                if ($errorCount > 0) {
                    $message .= " {$errorCount} sheet(s) could not be updated due to invalid status or an error.";
                }

                return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)->with('message', $message);
            }

            return redirect()->to($this->adminLink . 'payroll-sheets/' . $hashId)->with('error', 'Failed to update payroll sheets.');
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

        $onholdCount = 0;
        $eligibleCount = 0;
        foreach ($sheetIds as $sheetId) {
            $sheet = $this->payrollSheetsModel->find($sheetId);
            if ($sheet && ($sheet->status ?? '') === 'Onhold') {
                $onholdCount++;
            } else {
                $eligibleCount++;
            }
        }

        $view = $this->viewPrefix . '_bulk_verify_modal';
        $data = [
            'period'        => $period,
            'sheetIds'      => $sheetIds,
            'count'         => count($sheetIds),
            'eligibleCount' => $eligibleCount,
            'onholdCount'   => $onholdCount,
            'adminLink'     => $this->adminLink,
        ];

        return view($view, $data);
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

        // Count how many selected sheets are on hold
        $onholdCount = 0;
        $eligibleCount = 0;
        foreach ($sheetIds as $sheetId) {
            $sheet = $this->payrollSheetsModel->find($sheetId);
            if ($sheet && ($sheet->status ?? '') === 'Onhold') {
                $onholdCount++;
            } else {
                $eligibleCount++;
            }
        }

        $view = $this->viewPrefix . '_bulk_approve_modal';
        $data = [
            'period'        => $period,
            'sheetIds'      => $sheetIds,
            'count'         => count($sheetIds),
            'eligibleCount' => $eligibleCount,
            'onholdCount'   => $onholdCount,
            'adminLink'     => $this->adminLink,
        ];

        return view($view, $data);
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

        $onholdCount = 0;
        $eligibleCount = 0;
        foreach ($sheetIds as $sheetId) {
            $sheet = $this->payrollSheetsModel->find($sheetId);
            if ($sheet && ($sheet->status ?? '') === 'Onhold') {
                $onholdCount++;
            } else {
                $eligibleCount++;
            }
        }

        $view = $this->viewPrefix . '_bulk_paid_modal';
        $data = [
            'period'        => $period,
            'sheetIds'      => $sheetIds,
            'count'         => count($sheetIds),
            'eligibleCount' => $eligibleCount,
            'onholdCount'   => $onholdCount,
            'adminLink'     => $this->adminLink,
        ];

        return view($view, $data);
    }

    public function bulkReturnToDraftModal(string $hashId)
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

        // Count how many selected sheets are on hold
        $onholdCount = 0;
        $eligibleCount = 0;
        foreach ($sheetIds as $sheetId) {
            $sheet = $this->payrollSheetsModel->find($sheetId);
            if ($sheet && ($sheet->status ?? '') === 'Onhold') {
                $onholdCount++;
            } else {
                $eligibleCount++;
            }
        }

        $view = $this->viewPrefix . '_bulk_return_to_draft_modal';
        $data = [
            'period'        => $period,
            'sheetIds'      => $sheetIds,
            'count'         => count($sheetIds),
            'eligibleCount' => $eligibleCount,
            'onholdCount'   => $onholdCount,
            'adminLink'     => $this->adminLink,
        ];

        return view($view, $data);
    }

    public function bulkBackToVerifyModal(string $hashId)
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

        // Count how many selected sheets are on hold
        $onholdCount = 0;
        $eligibleCount = 0;
        foreach ($sheetIds as $sheetId) {
            $sheet = $this->payrollSheetsModel->find($sheetId);
            if ($sheet && ($sheet->status ?? '') === 'Onhold') {
                $onholdCount++;
            } else {
                $eligibleCount++;
            }
        }

        $view = $this->viewPrefix . '_bulk_back_to_verify_modal';
        $data = [
            'period'        => $period,
            'sheetIds'      => $sheetIds,
            'count'         => count($sheetIds),
            'eligibleCount' => $eligibleCount,
            'onholdCount'   => $onholdCount,
            'adminLink'     => $this->adminLink,
        ];

        return view($view, $data);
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
            $sheets = $this->payrollSheetsModel->getWithDetails($period->id);

            $sheets = array_values(array_filter($sheets, static function ($sheet) {
                $status = '';
                if (is_object($sheet)) {
                    $status = (string) ($sheet->status ?? '');
                } elseif (is_array($sheet)) {
                    $status = (string) ($sheet['status'] ?? '');
                }
                return $status !== 'Onhold';
            }));
            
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
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        $filename = "payroll_{$period->period_year}_{$period->period_month}.csv";
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');
        
        $output = fopen('php://output', 'w');

        $sheetIds = array_values(array_filter(array_map(static function ($sheet) {
            if (is_object($sheet)) {
                return (int) ($sheet->id ?? 0);
            }
            if (is_array($sheet)) {
                return (int) ($sheet['id'] ?? 0);
            }
            return 0;
        }, $sheets)));

        $benefitSnapshots = $this->payrollSheetsModel->getBenefitSnapshotsForSheets($sheetIds);
        $benefitTotalsBySheetId = [];
        foreach ($benefitSnapshots as $row) {
            $sheetId = (int) ($row->payroll_sheet_id ?? 0);
            if ($sheetId < 1) {
                continue;
            }

            $name = (string) ($row->benefit_name ?? '');
            $amount = (float) ($row->amount ?? 0);
            if ($name === '') {
                continue;
            }
            $benefitTotalsBySheetId[$sheetId] = ($benefitTotalsBySheetId[$sheetId] ?? 0) + $amount;
        }

        $getSheetValue = static function ($sheet, string $key, $default = null) {
            if (is_object($sheet)) {
                return $sheet->{$key} ?? $default;
            }
            if (is_array($sheet)) {
                return $sheet[$key] ?? $default;
            }
            return $default;
        };
        
        $headers = [
            'Employee Code',
            'Employee Name',
            'Basic Salary',
            'Overtime Pay',
            'Commission & Incentive',
            'Gross Pay',
            'Benefits/Allowances',
        ];

        $headers = array_merge($headers, [
            'Pension Employee',
            'Pension Employer',
            'Provident Fund Employee',
            'Provident Fund Employer',
            'Income Tax',
            'Other Deductions',
            'Total Deductions',
            'Net Pay',
            'Status',
        ]);

        fputcsv($output, $headers);
        
        foreach ($sheets as $sheet) {
            $employeeName = strtoupper(trim(($sheet->first_name ?? '') . ' ' . ($sheet->father_name ?? '') . ' ' . ($sheet->grand_father_name ?? '')));

            $sheetId = 0;
            if (is_object($sheet)) {
                $sheetId = (int) ($sheet->id ?? 0);
            } elseif (is_array($sheet)) {
                $sheetId = (int) ($sheet['id'] ?? 0);
            }

            $benefitTotal = (float) ($benefitTotalsBySheetId[$sheetId] ?? 0);
            $row = [
                $getSheetValue($sheet, 'employee_code', ''),
                $employeeName,
                number_format((float) $getSheetValue($sheet, 'basic_salary', 0), 2),
                number_format((float) $getSheetValue($sheet, 'overtime_pay', 0), 2),
                number_format((float) $getSheetValue($sheet, 'commission_and_incentive', 0), 2),
                number_format((float) $getSheetValue($sheet, 'gross_pay', 0), 2),
                number_format($benefitTotal, 2),
            ];
            
            $row = array_merge($row, [
                number_format((float) $getSheetValue($sheet, 'pension_employee_amount', 0), 2),
                number_format((float) $getSheetValue($sheet, 'pension_employer_amount', 0), 2),
                number_format((float) $getSheetValue($sheet, 'provident_fund_employee_share_amount', 0), 2),
                number_format((float) $getSheetValue($sheet, 'provident_fund_employer_share_amount', 0), 2),
                number_format((float) $getSheetValue($sheet, 'income_tax_with_provident_fund', 0), 2),
                number_format((float) $getSheetValue($sheet, 'other_deductions', 0), 2),
                number_format((float) $getSheetValue($sheet, 'total_deductions', 0), 2),
                number_format((float) $getSheetValue($sheet, 'net_pay', 0), 2),
                $getSheetValue($sheet, 'status', ''),
            ]);

            fputcsv($output, $row);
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

        $sheet = $this->payrollSheetsModel->findByHashId($hashId);
        
        if (! $sheet) {
            return redirect()->back()->with('error', 'Payroll sheet not found');
        }

        $period = $this->payrollPeriodsModel->find($sheet->payroll_period_id);
        
        if (! $period) {
            return redirect()->back()->with('error', 'Payroll period not found');
        }

        if (!in_array($period->status, ['Draft', 'Processing'])) {
            return redirect()->back()->with('error', 'Payroll sheet can only be regenerated when the period is in Draft or Processing status');
        }

        $employee = $this->employeesModel->find($sheet->employee_id);
        
        if (! $employee) {
            return redirect()->back()->with('error', 'Employee not found');
        }

        if ($employee->user_id) {
            $user = $this->usersModel->find($employee->user_id);
            if ($user) {
                $employee->first_name = $user->first_name;
                $employee->last_name = $user->last_name;
                $employee->email = $user->email;
            }
        }

        $deductions = $this->employeeDeductionModel->getEmployeeDeductionsWithDetails((int) $employee->id);
        $benefits = $this->payrollSheetsModel->getBenefitSnapshotsForSheets([$sheet->id]);

        $view = $this->viewPrefix . '_regenerate_sheet_modal';
        $data = [
            'sheet'      => $sheet,
            'period'     => $period,
            'employee'   => $employee,
            'deductions' => $deductions,
            'benefits'   => $benefits,
            'adminLink'  => $this->adminLink,
        ];

        return view($view, $data);
    }

    /**
     * Regenerate a specific payroll sheet
     */
    public function regeneratePayrollSheet(string $hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $isAjax = $this->request->isAJAX();

        try {
            $sheet = $this->payrollSheetsModel->findByHashId($hashId);
            
            if (! $sheet) {
                if ($isHtmx) {
                    return $this->response->setStatusCode(404)->setBody('Payroll sheet not found');
                }
                if ($isAjax) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Payroll sheet not found']);
                }
                return redirect()->back()->with('error', 'Payroll sheet not found');
            }

            $period = $this->payrollPeriodsModel->find($sheet->payroll_period_id);
            
            if (! $period) {
                if ($isHtmx) {
                    return $this->response->setStatusCode(404)->setBody('Payroll period not found');
                }
                if ($isAjax) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Payroll period not found']);
                }
                return redirect()->back()->with('error', 'Payroll period not found');
            }

            if (!in_array($period->status, ['Draft', 'Processing'])) {
                if ($isHtmx) {
                    return $this->response->setStatusCode(400)->setBody('Payroll sheet can only be regenerated when the period is in Draft or Processing status');
                }
                if ($isAjax) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Payroll sheet can only be regenerated when the period is in Draft or Processing status']);
                }
                return redirect()->back()->with('error', 'Payroll sheet can only be regenerated when the period is in Draft or Processing status');
            }

            $employee = $this->employeesModel->find($sheet->employee_id);
            
            if (! $employee) {
                if ($isHtmx) {
                    return $this->response->setStatusCode(404)->setBody('Employee not found');
                }
                if ($isAjax) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Employee not found']);
                }
                return redirect()->back()->with('error', 'Employee not found');
            }

            $employeeCode = $employee->employee_code;

            $this->payrollSheetsModel->delete($sheet->id);
            $payrollService = new PayrollGenerationService();
            $newSheet = $payrollService->generatePayrollForEmployee($employee, $period, auth()->id());

            if ($newSheet) {
                $message = "Payroll sheet for employee {$employeeCode} regenerated successfully";
                $redirectUrl = $this->adminLink . 'payroll-sheets/' . $period->hash_id;

                alert('primary', $message);

                if ($isHtmx) {
                    return $this->response->setHeader('HX-Redirect', $redirectUrl)->setBody('');
                }
                if ($isAjax) {
                    return $this->response->setJSON([
                        'success'  => true,
                        'message'  => $message,
                        'redirect' => $redirectUrl,
                    ]);
                }

                return redirect()->to($redirectUrl);
            } else {
                if ($isHtmx) {
                    return $this->response->setStatusCode(400)->setBody('Failed to regenerate payroll sheet');
                }
                if ($isAjax) {
                    return $this->response->setJSON(['success' => false, 'message' => 'Failed to regenerate payroll sheet']);
                }
                return redirect()->back()->with('error', 'Failed to regenerate payroll sheet');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error regenerating payroll sheet: ' . $e->getMessage());

            if ($isHtmx) {
                return $this->response
                    ->setStatusCode(500)
                    ->setBody('An error occurred while regenerating payroll sheet: ' . $e->getMessage());
            }

            if ($isAjax) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'An error occurred while regenerating payroll sheet: ' . $e->getMessage(),
                ]);
            }

            return redirect()->back()->with('error', 'An error occurred while regenerating payroll sheet: ' . $e->getMessage());
        }
    }

    /**
     * Calculate the income tax amount
     */
    private function calculateIncomeTaxAmount(float $taxableIncome): float
    {
        $taxRuleModel = model(IncomeTaxRulesModel::class);
        $rule = $taxRuleModel->findRuleForIncome($taxableIncome);

        if (! $rule) {
            return 0.0;
        }

        $rate = (float) ($rule->tax_rate ?? 0);
        $fixedDeduction = (float) ($rule->fixed_deduction ?? 0);

        $taxBeforeDeduction = ($taxableIncome * $rate) / 100.0;
        return max(0.0, $taxBeforeDeduction - $fixedDeduction);
    }

    /**
     * Ajax modal for skipped employees
     */
    public function ajaxSkippedEmployeesModal(string $hashId)
    {
        $period = $this->payrollPeriodsModel->findByHashId($hashId);

        if (! $period) {
            return $this->response->setJSON(['error' => 'Period not found.']);
        }

        $logsModel = new \App\Modules\Payroll\Models\PayrollGenerationLogsModel();
        $skipped = $logsModel->select('payroll_generation_logs.*, users.first_name, users.last_name, employees.hash_id as employee_hash_id')
            ->join('employees', 'employees.id = payroll_generation_logs.employee_id')
            ->join('users', 'users.id = employees.user_id')
            ->where('payroll_period_id', $period->id)
            ->where('payroll_generation_logs.status', 'pending')
            ->findAll();

        $view = $this->viewPrefix . '_skipped_modal';
        return $this->response->setJSON([
            'html' => view($view, ['skipped' => $skipped])
        ]);
    }
}
