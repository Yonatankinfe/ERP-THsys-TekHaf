<?php

namespace App\Modules\Loans\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Loans\Models\LoansModel;
use App\Modules\Loans\Models\LoanPoliciesModel;
use App\Modules\Loans\Models\LoanGuarantorsModel;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Loans\Services\LoanPolicyService;
use App\Modules\Loans\Services\LoanApprovalService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class LoansController extends AdminController
{
    protected $loansModel;
    protected $employeesModel;
    protected $departmentsModel;
    protected $loanPoliciesModel;
    protected $loanGuarantorsModel;
    protected $loanApprovalService;
    protected $adminLink;
    protected $loanPolicyService;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\\Modules\\Loans\\Views\\loans\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->loansModel          = new LoansModel();
        $this->employeesModel      = new EmployeesModel();
        $this->departmentsModel    = new DepartmentsModel();
        $this->loanPoliciesModel   = new LoanPoliciesModel();
        $this->loanGuarantorsModel = new LoanGuarantorsModel();
        $this->loanApprovalService = new LoanApprovalService();
        $this->adminLink           = site_url(ADMIN_AREA . '/loans/');
        $this->loanPolicyService   = new LoanPolicyService();
    }

    public function index()
    {
        if (! auth()->user()->can('loans.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $loans = $this->loansModel->getLoansWithEmployeeDetails();

        $currentUser = auth()->user();

        
        $currentEmployeeId = null;
        if ($currentUser) {
            $employee = $this->employeesModel
                ->where('user_id', (int) $currentUser->id)
                ->first();

            if ($employee) {
                $currentEmployeeId = (int) $employee->id;
            }
        }

        if (! empty($loans) && $currentUser) {
            foreach ($loans as &$loan) {
                $loan['can_approve']           = false;
                $loan['current_approval_level'] = null;

                $requestStatus = $loan['request_status'] ?? 'draft';
                if ($requestStatus !== 'pending') {
                    continue;
                }

                $nextPending = $this->loanApprovalService->getNextPendingApproval((int) $loan['id']);

                if (empty($nextPending) || empty($nextPending['approval_level'])) {
                    continue;
                }

                $level = $nextPending['approval_level'];
                $loan['current_approval_level'] = $level;

                if ($this->userIsEligibleApproverForLevel($loan, $level, (int) $currentUser->id)) {
                    $loan['can_approve'] = true;
                }
            }

            unset($loan);
        }

        return $this->render($this->viewPrefix . 'index', [
            'loans'             => $loans,
            'adminLink'         => $this->adminLink,
            'currentEmployeeId' => $currentEmployeeId,
        ]);
    }

    public function create()
    {
        if (! auth()->user()->can('loans.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $currentUserId = auth()->user()->id;
        $currentEmployee = $this->employeesModel->where('user_id', $currentUserId)->first();

        if (!$currentEmployee) {
            return redirect()->to($this->adminLink)->with('error', 'You must be registered as an employee to apply for a loan.');
        }

        $loan = (object) [
            'id'                => null,
            'employee_id'       => $currentEmployee->id,
            'loan_type'         => '',
            'principal_amount'  => '',
            'interest_rate'     => '0',
            'total_installments'=> '',
            'monthly_payment'   => '',
            'start_date'        => date('Y-m-d'),
            'status'            => 'Active',
        ];

        $policies = $this->loanPoliciesModel->findAll();
        
        $loanTypes = [];
        $loanPolicies = [];
        
        foreach ($policies as $policy) {
            $loanTypes[$policy['loan_type']] = $policy['loan_type'];
            $loanPolicies[$policy['loan_type']] = $policy;
        }

        $employeeDetails = $this->loansModel->db->query('
            SELECT e.*, u.first_name, u.last_name, d.title AS department
            FROM employees e
            LEFT JOIN users u ON u.id = e.user_id
            LEFT JOIN departments d ON d.id = e.department_id
            WHERE e.id = ?
        ', [$currentEmployee->id])->getRowArray();

        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'loan'            => $loan,
            'currentEmployee' => $employeeDetails,
            'loanTypes'       => $loanTypes,
            'loanPolicies'    => $loanPolicies,
            'guarantors'      => [],
            'adminLink'       => $this->adminLink,
        ]);
    }

    public function edit($hashId)
    {
        if (! auth()->user()->can('loans.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $loan = $this->loansModel->where('hash_id', $hashId)->first();

        if ($loan === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan']));
        }

        if (($loan['request_status'] ?? 'draft') === 'approved') {
            return redirect()->back()->with('error', 'Approved loans cannot be edited.');
        }

        $employees = $this->loansModel->db->query('
        SELECT e.id,
               u.first_name,
               u.last_name,
               e.employee_number AS employee_id,
               d.title AS department,
               e.job_title AS position
        FROM employees e
        LEFT JOIN users u ON u.id = e.user_id
        LEFT JOIN departments d ON d.id = e.department_id
        ORDER BY u.first_name, u.last_name
    ')->getResult();

        $policies = $this->loanPoliciesModel->findAll();

        $loanTypes    = [];
        $loanPolicies = [];

        foreach ($policies as $policy) {
            $loanTypes[$policy['loan_type']]     = $policy['loan_type'];
            $loanPolicies[$policy['loan_type']]  = $policy;
        }

        $loanStatuses = $this->loansModel->getLoanStatuses();

        $employeeDetails = $this->loansModel->db->query('
            SELECT e.*, u.first_name, u.last_name, d.title AS department
            FROM employees e
            LEFT JOIN users u ON u.id = e.user_id
            LEFT JOIN departments d ON d.id = e.department_id
            WHERE e.id = ?
        ', [$loan['employee_id']])->getRowArray();

        $guarantors = $this->loanGuarantorsModel->getGuarantorsByLoan((int) $loan['id']);

        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'loan'            => (object) $loan,
            'employees'       => $employees,
            'currentEmployee' => $employeeDetails,
            'loanTypes'       => $loanTypes,
            'loanPolicies'    => $loanPolicies,
            'loanStatuses'    => $loanStatuses,
            'guarantors'      => $guarantors,
            'adminLink'       => $this->adminLink,
        ]);
    }

    public function save()
    {
        $loanId    = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($loanId ? 'edit/' . $this->request->getPost('hash_id') : 'create');

        if (! auth()->user()->can('loans.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $loanType = $this->request->getPost('loan_type');
        $principalAmount = $this->request->getPost('principal_amount');
        
        $policy = $this->loanPoliciesModel->where('loan_type', $loanType)->first();
        
        if (!$policy) {
            return redirect()->back()->withInput()->with('error', 'Invalid loan type selected.');
        }
        
        $interestRate = floatval($policy['interest_rate'] ?? 0);
        $totalInstallments = (int) $this->request->getPost('total_installments');
        if ($totalInstallments <= 0) {
            $totalInstallments = intval($policy['max_repayment_months'] ?? 12);
        }

        $monthlyPayment = $this->calculateMonthlyPayment($principalAmount, $interestRate, $totalInstallments);

        $data = [
            'employee_id'       => $this->request->getPost('employee_id'),
            'loan_type'         => $loanType,
            'principal_amount'  => $principalAmount,
            'interest_rate'     => $interestRate,
            'total_installments'=> $totalInstallments,
            'monthly_payment'   => $monthlyPayment,
            'start_date'        => $this->request->getPost('start_date'),
            'status'            => $this->request->getPost('status') ?: 'Active',
            'request_status'    => $loanId ? $this->request->getPost('request_status') : 'draft',
        ];

        $eligibility = $this->loanPolicyService->checkInitialEligibility($loanId ? (int) $loanId : null, $data);
        if (! ($eligibility['isEligible'] ?? false)) {
            $errors = $eligibility['errors'] ?? [];
            $message = ! empty($errors) ? implode("\n", $errors) : 'Loan is not eligible based on policy.';
            return redirect()->back()->withInput()->with('error', $message);
        }

        if (! $loanId) {
            $data['hash_id'] = bin2hex(random_bytes(16));
        }

        $validation = Services::validation();
        $validation->setRules($this->loansModel->validationRules);

        if (! $validation->run($data)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $eligibility = $this->loanPolicyService->checkInitialEligibility($loanId ? (int) $loanId : null, $data);

        if (! $eligibility['isEligible']) {
            return redirect()->back()->withInput()->with('errors', $eligibility['errors']);
        }

       
        $guarantorNames    = $this->request->getPost('guarantor_name');
        $requiresGuarantor = (int) ($policy['requires_guarantor'] ?? 0);
        $minGuarantors     = (int) ($policy['min_guarantors'] ?? 0);
        $maxGuarantors     = (int) ($policy['max_guarantors'] ?? 0);

        if ($requiresGuarantor && $minGuarantors < 1) {
            $minGuarantors = 1;
        }

        $guarantorsToSave = [];

        if (is_array($guarantorNames)) {
            $relationships = $this->request->getPost('guarantor_relationship') ?? [];
            $phones        = $this->request->getPost('guarantor_phone') ?? [];
            $emails        = $this->request->getPost('guarantor_email') ?? [];
            $addresses     = $this->request->getPost('guarantor_address') ?? [];
            $idNumbers     = $this->request->getPost('guarantor_id_number') ?? [];
            $employers     = $this->request->getPost('guarantor_employer') ?? [];

            foreach ($guarantorNames as $index => $name) {
                $name = trim((string) $name);

                if ($name === '') {
                    continue;
                }

                $guarantorsToSave[] = [
                    'guarantor_name' => $name,
                    'relationship'   => trim((string) ($relationships[$index] ?? '')),
                    'phone_number'   => trim((string) ($phones[$index] ?? '')),
                    'email'          => trim((string) ($emails[$index] ?? '')),
                    'address'        => trim((string) ($addresses[$index] ?? '')),
                    'id_number'      => trim((string) ($idNumbers[$index] ?? '')),
                    'employer'       => trim((string) ($employers[$index] ?? '')),
                ];
            }
        }

        if ($requiresGuarantor && count($guarantorsToSave) < $minGuarantors) {
            $message = $minGuarantors > 1
                ? 'This loan type requires at least ' . $minGuarantors . ' guarantors.'
                : 'This loan type requires at least one guarantor.';

            return redirect()->back()->withInput()->with('error', $message);
        }

        if (! empty($guarantorsToSave)) {
            if ($maxGuarantors > 0 && count($guarantorsToSave) > $maxGuarantors) {
                return redirect()->back()->withInput()->with('error', 'You have provided more guarantors than allowed for this loan type.');
            }
        }

        if ($loanId) {
            if (! $this->loansModel->update($loanId, $data)) {
                return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
            }
        } else {
            if (! $this->loansModel->insert($data)) {
                return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
            }

            $loanId = (int) $this->loansModel->getInsertID();
        }

        if ($loanId) {
            $this->loanGuarantorsModel->deleteByLoan($loanId);

            foreach ($guarantorsToSave as $guarantorData) {
                $guarantorData['loan_id'] = $loanId;

                if (! $this->loanGuarantorsModel->insert($guarantorData)) {
                    $guarantorErrors = $this->loanGuarantorsModel->errors();

                    $message = 'Error saving guarantor information.';
                    if (! empty($guarantorErrors)) {
                        $message .= ' ' . implode(' ', $guarantorErrors);
                    }

                    return redirect()->back()
                        ->withInput()
                        ->with('error', $message);
                }
            }

            $uploadedFiles = [];
            $files         = $this->request->getFiles();

            $maxTotalUploadSize = 10 * 1024 * 1024; 
            $totalUploadSize    = 0;

            if (isset($files['supporting_documents'])) {
                foreach ($files['supporting_documents'] as $file) {
                    if (! $file->isValid()) {
                        continue;
                    }

                    $totalUploadSize += (int) $file->getSize();

                    if ($totalUploadSize > $maxTotalUploadSize) {
                        return redirect()->back()
                            ->withInput()
                            ->with('error', 'The total size of supporting documents exceeds the allowed limit of 10 MB. Please upload smaller files or fewer documents.');
                    }
                }
            }

            if (isset($files['supporting_documents'])) {
                foreach ($files['supporting_documents'] as $file) {
                    if ($file->isValid() && ! $file->hasMoved()) {
                        $newName = $file->getRandomName();
                        $file->move(WRITEPATH . 'uploads/loans/' . $loanId, $newName);
                        $uploadedFiles[] = $newName;
                    }
                }
            }

            if (! empty($uploadedFiles)) {
                $this->loansModel->update($loanId, [
                    'supporting_documents' => json_encode($uploadedFiles),
                ]);
            }
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Loan']));
    }

    /**
     * Display confirmation modal for requesting loan approval
     */
    public function requestConfirm($loanId)
    {
        if (!auth()->user()->can('loans.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $loan = $this->loansModel->find($loanId);

        if (!$loan) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan']));
        }

        if ($loan['request_status'] !== 'draft') {
            return redirect()->back()->with('error', 'Only draft loans can be requested.');
        }

        $employee = $this->loansModel->db->query('
            SELECT e.*, u.first_name, u.last_name
            FROM employees e
            LEFT JOIN users u ON u.id = e.user_id
            WHERE e.id = ?
        ', [$loan['employee_id']])->getRowArray();

        $policy = $this->loanPoliciesModel
            ->where('loan_type', $loan['loan_type'])
            ->first();

        $guarantors = $this->loanGuarantorsModel->getGuarantorsByLoan((int) $loanId);

        return view($this->viewPrefix . '_request_confirm', [
            'loan'       => $loan,
            'employee'   => $employee,
            'policy'     => $policy,
            'guarantors' => $guarantors,
            'adminLink'  => $this->adminLink,
        ]);
    }

    /**
     * Submit loan for approval (change status from draft to pending)
     */
    public function requestLoan($loanId)
    {
        if (!auth()->user()->can('loans.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $loan = $this->loansModel->find($loanId);

        if (!$loan) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan']));
        }

        if ($loan['request_status'] !== 'draft') {
            return redirect()->back()->with('error', 'Only draft loans can be requested.');
        }

        $updateData = [
            'request_status' => 'pending',
            'requested_at'   => date('Y-m-d H:i:s'),
        ];

        if (!$this->loansModel->update($loanId, $updateData)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        $approvalChainCreated = $this->loanApprovalService->createApprovalChain(
            $loanId,
            $loan['loan_type'],
            $loan['principal_amount']
        );

        if (!$approvalChainCreated) {
            log_message('error', "Failed to create approval chain for loan ID: {$loanId}");
            return redirect()->back()->with('error', 'Failed to create approval workflow. Please contact administrator.');
        }

        return redirect()->to($this->adminLink)->with('message', 'Loan request submitted successfully and sent for approval.');
    }

    public function show($hashId)
    {
        $currentUser = auth()->user();

        $loan = $this->loansModel->getLoansWithEmployeeDetails();
        $loan = array_filter($loan, fn ($l) => $l['hash_id'] === $hashId);
        $loan = reset($loan);

        if (! $loan) {
            return redirect()->to($this->adminLink)->with('error', 'Loan not found.');
        }

        $isOwner = false;
        if ($currentUser) {
            $employee = $this->employeesModel
                ->where('user_id', (int) $currentUser->id)
                ->first();

            if ($employee) {
                $isOwner = ((int) ($loan['employee_id'] ?? 0) === (int) $employee->id);
            }
        }

        
        if (! $isOwner && (! $currentUser || ! $currentUser->can('loans.view'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $approvalHistory = $this->loanApprovalService->getApprovalHistory($loan['id']);

        if (! empty($approvalHistory)) {
            foreach ($approvalHistory as &$approval) {
                $level = $approval['approval_level'] ?? null;

                if ($level !== null) {
                    $approval['approval_level_label'] = LoanApprovalService::getApprovalLevelLabel($level);
                } else {
                    $approval['approval_level_label'] = null;
                }
            }
            unset($approval);
        }

        $canApprove        = false;
        $userApprovalLevel = null;

        $requestStatus = $loan['request_status'] ?? 'draft';

        if ($requestStatus === 'pending' && $currentUser && $currentUser->can('loans.approve')) {
            $nextPending = $this->loanApprovalService->getNextPendingApproval($loan['id']);

            if (! empty($nextPending) && ! empty($nextPending['approval_level'])) {
                $level = $nextPending['approval_level'];

                if ($this->userIsEligibleApproverForLevel($loan, $level, (int) $currentUser->id)) {
                    $canApprove        = true;
                    $userApprovalLevel = $level;
                }
            }
        }

        return $this->render($this->viewPrefix . 'show', [
            'loan'              => (object) $loan,
            'adminLink'         => $this->adminLink,
            'approvalHistory'   => $approvalHistory,
            'canApprove'        => $canApprove,
            'userApprovalLevel' => $userApprovalLevel,
        ]);
    }

    public function delete($hashId)
    {
        if (! auth()->user()->can('loans.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $loan = $this->loansModel->where('hash_id', $hashId)->first();

        if ($loan === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan']));
        }

        if (($loan['request_status'] ?? 'draft') !== 'draft') {
            return redirect()->back()->with('error', 'Only draft loans can be deleted.');
        }

        if (! $this->loansModel->delete($loan['id'])) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', ['Loan']));
    }

    /**
     * View loan transactions
     */
    /**
     * Review and approve/reject loan request
     */
    public function review($loanId)
    {
        if (!auth()->user()->can('loans.approve')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $loan = $this->loansModel->find($loanId);

        if (!$loan) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan']));
        }

        $employee = $this->loansModel->db->query('
            SELECT e.*, u.first_name, u.last_name
            FROM employees e
            LEFT JOIN users u ON u.id = e.user_id
            WHERE e.id = ?
        ', [$loan['employee_id']])->getRowArray();

        $policy = $this->loanPoliciesModel->where('loan_type', $loan['loan_type'])->first();

        $guarantors = $this->loanGuarantorsModel->getGuarantorsByLoan((int) $loanId);

        return view($this->viewPrefix . '_review', [
            'loan'      => $loan,
            'employee'  => $employee,
            'policy'    => $policy,
            'guarantors'=> $guarantors,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Process loan review (approve or reject)
     */
    public function processReview()
    {
        if (!auth()->user()->can('loans.approve')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $loanId = $this->request->getPost('loan_id');
        $action = $this->request->getPost('action');
        $notes  = $this->request->getPost('review_notes');

        if (!$loanId || !is_numeric($loanId)) {
            return redirect()->back()->with('error', 'Invalid loan ID.');
        }

        $loanId = (int) $loanId;
        $loan = $this->loansModel->find($loanId);

        if (!$loan) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan']));
        }

        if ($loan['request_status'] !== 'pending') {
            return redirect()->back()->with('error', 'Only pending loans can be reviewed.');
        }

        $uploadedFiles = [];
        $files = $this->request->getFiles();
        if (isset($files['supporting_documents'])) {
            foreach ($files['supporting_documents'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(WRITEPATH . 'uploads/loans/' . $loanId, $newName);
                    $uploadedFiles[] = $newName;
                }
            }
        }

        $updateData = [
            'request_status' => $action === 'approve' ? 'approved' : 'rejected',
            'reviewed_by'    => auth()->user()->id,
            'reviewed_at'    => date('Y-m-d H:i:s'),
            'review_notes'   => $notes,
        ];

        if (!empty($uploadedFiles)) {
            $updateData['supporting_documents'] = json_encode($uploadedFiles);
        }

        if ($action === 'approve') {
            $updateData['status'] = 'Active';
        }

        if (!$this->loansModel->update($loanId, $updateData)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        $message = $action === 'approve' ? 'Loan approved successfully.' : 'Loan rejected.';
        return redirect()->to($this->adminLink)->with('message', $message);
    }

    /**
     * Show approval interface for specific approval level
     */
    public function approve(int $loanId, string $approvalLevel)
    {
        $loan = $this->loansModel->find($loanId);

        if (!$loan) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan']));
        }

        $employee = $this->loansModel->db->query('
            SELECT e.*, u.first_name, u.last_name, d.title as department
            FROM employees e
            LEFT JOIN users u ON u.id = e.user_id
            LEFT JOIN departments d ON d.id = e.department_id
            WHERE e.id = ?
        ', [$loan['employee_id']])->getRowArray();

        $approvalHistory = $this->loanApprovalService->getApprovalHistory($loanId);

        $guarantors = $this->loanGuarantorsModel->where('loan_id', $loanId)->findAll();

        $eligibility = $this->loanPolicyService->checkInitialEligibility($loanId, [
            'employee_id'       => $loan['employee_id'],
            'loan_type'         => $loan['loan_type'],
            'principal_amount'  => $loan['principal_amount'],
            'total_installments'=> $loan['total_installments'],
            'monthly_payment'   => $loan['monthly_payment'],
            'start_date'        => $loan['start_date'],
        ]);

        $eligibilityCheck = [
            'eligible' => $eligibility['isEligible'] ?? false,
            'reasons'  => $eligibility['errors']     ?? [],
        ];

        $approvalLevelLabel = LoanApprovalService::getApprovalLevelLabel($approvalLevel);

        return view($this->viewPrefix . '_approve', [
            'loan'                => $loan,
            'employee'            => $employee,
            'approvalLevel'       => $approvalLevel,
            'approvalLevelLabel'  => $approvalLevelLabel,
            'approvalHistory'     => $approvalHistory,
            'guarantors'          => $guarantors,
            'eligibilityCheck'    => $eligibilityCheck,
            'adminLink'           => $this->adminLink,
        ]);
    }

    /**
     * used when clicking Review/Approve directly from the loans list.
     */
    public function approveNext(int $loanId)
    {
        if (! auth()->user()->can('loans.approve')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $loan = $this->loansModel->find($loanId);

        if (! $loan) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan']));
        }

        if (($loan['request_status'] ?? 'draft') !== 'pending') {
            return redirect()->back()->with('error', 'Only pending loans can be reviewed.');
        }

        $nextPending = $this->loanApprovalService->getNextPendingApproval($loanId);

        if (empty($nextPending) || empty($nextPending['approval_level'])) {
            return redirect()->back()->with('error', 'No pending approval step found for this loan.');
        }

        $approvalLevel = $nextPending['approval_level'];

        // Ensure the current user is actually the intended approver for this level
        if (! $this->userIsEligibleApproverForLevel($loan, $approvalLevel, (int) auth()->user()->id)) {
            return redirect()->back()->with('error', 'You are not the designated approver for this step.');
        }

        return $this->approve($loanId, $approvalLevel);
    }

    /**
     * Process multi-level approval
     */
    public function processApproval()
    {
        $loanId = $this->request->getPost('loan_id');
        $approvalLevel = $this->request->getPost('approval_level');
        $action = $this->request->getPost('action');
        $notes = $this->request->getPost('approval_notes');

        if (!$loanId || !$approvalLevel || !$action) {
            return redirect()->back()->with('error', 'Invalid approval request.');
        }

        $loan = $this->loansModel->find($loanId);

        if (!$loan) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan']));
        }

        $approverId = auth()->user()->id;

        // Double-check that this user is allowed to approve/reject at this level
        if (! $this->userIsEligibleApproverForLevel($loan, (string) $approvalLevel, (int) $approverId)) {
            return redirect()->back()->with('error', 'You are not allowed to approve this loan at the current step.');
        }

        // Process approval or rejection
        if ($action === 'approve') {
            $success = $this->loanApprovalService->approveLoan($loanId, $approvalLevel, $approverId, $notes);
            
            if (!$success) {
                return redirect()->back()->with('error', 'Failed to process approval.');
            }

            // Check if all approvals are completed
            if ($this->loanApprovalService->areAllApprovalsCompleted($loanId)) {
                // All approvals done - finalize loan
                $this->loansModel->update($loanId, [
                    'request_status' => 'approved',
                    'status' => 'Active',
                    'reviewed_by' => $approverId,
                    'reviewed_at' => date('Y-m-d H:i:s'),
                ]);
                $message = 'Loan fully approved and activated successfully.';
            } else {
                $message = 'Approval recorded. Loan sent to next approval level.';
            }
        } else {
            // Rejection
            $success = $this->loanApprovalService->rejectLoan($loanId, $approvalLevel, $approverId, $notes);
            
            if (!$success) {
                return redirect()->back()->with('error', 'Failed to process rejection.');
            }

            // Update loan status to rejected
            $this->loansModel->update($loanId, [
                'request_status' => 'rejected',
                'reviewed_by' => $approverId,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'review_notes' => $notes,
            ]);
            
            $message = 'Loan rejected successfully.';
        }

        return redirect()->to($this->adminLink)->with('message', $message);
    }

    /**
     * View loan transactions
     */
    public function transactions(string $hashId)
    {
        if (! auth()->user()->can('loans.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $loan = $this->loansModel->where('hash_id', $hashId)->first();

        if (! $loan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $employee = $this->employeesModel->find($loan['employee_id']);

        $db = \Config\Database::connect();
        $transactions = $db->table('loan_transactions')
            ->where('loan_id', $loan['id'])
            ->orderBy('transaction_date', 'DESC')
            ->orderBy('installment_number', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($transactions as &$transaction) {
            if ($transaction['payroll_period_id']) {
                $period = $db->table('payroll_periods')
                    ->select('period_name')
                    ->where('id', $transaction['payroll_period_id'])
                    ->get()
                    ->getRowArray();
                $transaction['period_name'] = $period['period_name'] ?? 'N/A';
            } else {
                $transaction['period_name'] = 'N/A';
            }
        }

        return $this->render($this->viewPrefix . 'transactions', [
            'loan'         => $loan,
            'employee'     => $employee,
            'transactions' => $transactions,
            'adminLink'    => $this->adminLink,
        ]);
    }

    /**
     * Calculate monthly payment based on principal, interest rate, and term
     * 
     * @param float $principal Principal loan amount
     * @param float $annualInterestRate Annual interest rate (0-100)
     * @param int $months Number of monthly installments
     * @return float Monthly payment amount
     */
    private function calculateMonthlyPayment(float $principal, float $annualInterestRate, int $months): float
    {
        if ($principal <= 0 || $months <= 0) {
            return 0;
        }

        $monthlyInterestRate = ($annualInterestRate / 100) / 12;

        if ($monthlyInterestRate > 0) {
            $monthlyPayment = $principal * ($monthlyInterestRate * pow(1 + $monthlyInterestRate, $months)) /
                (pow(1 + $monthlyInterestRate, $months) - 1);
        } else {
            $monthlyPayment = $principal / $months;
        }

        return round($monthlyPayment, 2);
    }

    /**
     *  - supervisor:      employee.supervisor_id (points to users.id)
     *  - department_head: departments.employee_id -> employees.user_id
     *  - hr:              any user in hr_manager group (or admin/superadmin)
     *  - management:      any user in ceo group (or superadmin)
     *  - finance:         any user with loans.approve permission
     */
    private function userIsEligibleApproverForLevel(array $loan, string $level, int $userId): bool
    {
        $currentUser = auth()->user();

        if (! $currentUser || (int) $currentUser->id !== $userId) {
            return false;
        }

        $level = strtolower($level);

        $employeeId = (int) ($loan['employee_id'] ?? 0);
        $employee   = $employeeId > 0 ? $this->employeesModel->find($employeeId) : null;

        switch ($level) {
            case 'supervisor':
                if (! $employee || empty($employee->supervisor_id)) {
                    return false;
                }

                return (int) $employee->supervisor_id === $userId;

            case 'department_head':
                if (! $employee || empty($employee->department_id)) {
                    return false;
                }

                $department = $this->departmentsModel->find((int) $employee->department_id);
                if (! $department || empty($department->employee_id)) {
                    return false;
                }

                $headEmployee = $this->employeesModel->find((int) $department->employee_id);
                if (! $headEmployee || empty($headEmployee->user_id)) {
                    return false;
                }

                return (int) $headEmployee->user_id === $userId;

            case 'hr':
                return $currentUser->inGroup('hr_manager')
                    || $currentUser->inGroup('admin')
                    || $currentUser->inGroup('superadmin');

            case 'management':
                return $currentUser->inGroup('ceo')
                    || $currentUser->inGroup('superadmin');

            case 'finance':
                return $currentUser->can('loans.approve');

            default:
                return $currentUser->can('loans.approve');
        }
    }
}
