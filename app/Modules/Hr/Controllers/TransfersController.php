<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Hr\Entities\Transfer;
use Bonfire\Users\Models\UserModel;
use App\Modules\Branches\Models\BranchesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Hr\Models\EmployeesModel;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;

class TransfersController extends AdminController
{
    /**
     * Filter object for transfer listings
     * 
     * @var object
     */
    protected $transfersFilter;
    
    /**
     * Transfer model instance
     * 
     * @var \App\Modules\Hr\Models\TransfersModel
     */
    protected $transfersModel;
    
    /**
     * Admin link for transfer operations
     * 
     * @var string
     */
    protected $adminLink;
    
    /**
     * Theme for rendering views
     * 
     * @var string
     */
    protected $theme = 'Admin';
    
    /**
     * View path prefix
     * 
     * @var string
     */
    protected $viewPrefix = 'App\Modules\Hr\Views\\';
    
    /**
     * Model path prefix
     * 
     * @var string
     */
    protected $modelPrefix = 'App\Modules\Hr\Models\\';

    /**
     * User model instance
     * 
     * @var \Bonfire\Users\Models\UserModel
     */
    protected  $userModel;

    /**
     * Employees model instance
     * 
     * @var \App\Modules\Hr\Models\EmployeesModel
     */
    protected $employeesModel;

    /**
     * Branches model instance
     * 
     * @var \App\Modules\Branches\Models\BranchesModel
     */
    protected  $branchesModel;

    /**
     * 
     * Departments model instance
     * 
     * @var \App\Modules\Departments\Models\DepartmentsModel
     */
    protected  $departmentsModel;


    /**
     * Initialize the controller
     *
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @param LoggerInterface $logger
     */
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
            $this->transfersFilter = model($this->modelPrefix . 'TransfersFilter');
            $this->transfersModel = model($this->modelPrefix . 'TransfersModel');
            $this->adminLink = site_url(ADMIN_AREA . '/hr/transfers/');
            $this->userModel = new UserModel();
            $this->employeesModel = new EmployeesModel();
            $this->branchesModel = new BranchesModel();
            $this->departmentsModel = new DepartmentsModel();
    }

    /**
     * Display list of all transfers with filtering and statistics
     *
     * @return RedirectResponse|string
     */
    public function list()
    {
        $user = auth()->user();
        $employee = $this->employeesModel->getEmployeeByUserId($user->id);
        $employeeName = $this->userModel->getUserByUserId($employee->user_id);
        $employeeFullName = $employeeName->first_name . ' ' . $employeeName->last_name;
        
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }
        
        $allBranches = $this->branchesModel->findAll();
        
        // Pre-calculate stats
        $totalTransfers = $this->transfersModel->getCountAllResultsByEmployeeId($employee->id);
        $pendingTransfers = $this->transfersModel->getCountPendingResultsByEmployeeId($employee->id);
        $rejectedTransfers = $this->transfersModel->getCountRejectedResultsByEmployeeId($employee->id);

        // Fetch staff transfers with joins for employee details
        $staffTransfers = $this->transfersModel->getTransferStatsByEmployeeId($user->id);

        // Add branch names and set full name properties
        foreach ($staffTransfers as $transfer) {
            $transfer->from_branch_name = $this->branchesModel->getBranchsNames($transfer->from_branch_id) ?? 'N/A';
            $transfer->to_branch_name = $this->branchesModel->getBranchsNames($transfer->to_branch_id) ?? 'N/A';

            $empFirst = trim($transfer->first_name ?? '');
            $empLast = trim($transfer->last_name ?? '');
            if (!$empFirst && !$empLast) {
                $transfer->employee_full_name = 'N/B';
            } elseif ($empFirst && $empLast) {
                $transfer->employee_full_name = $empFirst . ' ' . $empLast;
            } else {
                $transfer->employee_full_name = $empFirst ?: $empLast;
            }

            $transfer->employee_name = (object)[
                'first_name' => $empFirst,
                'last_name' => $empLast
            ];

            $transfer->employee = (object)[
                'cell_phone' => $transfer->cell_phone ?? '',
                'email' => $transfer->email ?? '',
                'employee_code' => $transfer->employee_code ?? '',
                'job_title' => $transfer->job_title ?? ''
            ];
        }
        
        // Preload for table
        $branchesById = [];
        foreach ($allBranches as $branch) {
            $branchesById[$branch->id] = $branch;
        }
        $uniqueBranches = array_unique(array_column($allBranches, 'name'));
        sort($uniqueBranches);

        $allTransfers = $this->transfersModel->getTransfersByEmployeeId($employee->id);
        
        // Add branch names to transfers
        foreach ($allTransfers as $transfer) {
            $transfer->from_branch_name = $this->branchesModel->getBranchsNames($transfer->from_branch_id) ?? 'N/A';
            $transfer->to_branch_name = $this->branchesModel->getBranchsNames($transfer->to_branch_id) ?? 'N/A';
        }
        
        // Employee full name logic (existing)
        $empFirst = trim($employeeName->first_name ?? '');
        $empLast  = trim($employeeName->last_name ?? '');
        if (!$empFirst && !$empLast) {
            $employeeFullName = 'N/B';
        } elseif ($empFirst && $empLast) {
            $employeeFullName = $empFirst . ' ' . $empLast;
        } else {
            $employeeFullName = $empFirst ?: $empLast;
        }

        // Supervisor full name (existing)
        $supervisorFullNameStr = 'N/B'; // Default
        if (!empty($employee->supervisor_id)) {
            $supervisor = $this->userModel->getSupervisorById($employee->supervisor_id);
            if ($supervisor) {
                $supFirst = trim($supervisor->first_name ?? '');
                $supLast  = trim($supervisor->last_name ?? '');
                if (!$supFirst && !$supLast) {
                    $supervisorFullNameStr = 'N/B';
                } elseif ($supFirst && $supLast) {
                    $supervisorFullNameStr = $supFirst . ' ' . $supLast;
                } else {
                    $supervisorFullNameStr = $supFirst ?: $supLast;
                }
            }
        }

        $allBranchesFilter = $this->branchesModel->getApprovedBranches();
        $employeeBranch = $this->branchesModel->getEmployeeBranch($employee->branch_id);

        if (! auth()->user()->can('transfers.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // Apply filters if needed (existing, but for now using allTransfers for view)
        $this->transfersFilter->filter($this->request->getGet('filters'));

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'transfers/list';

        $data = [
            'headers' => [
                'id'         => lang('Transfers.id'),
                'title'      => lang('Transfers.title'),
                'excerpt'    => lang('Transfers.excerpt'),
                'category'   => lang('Transfers.category'),
                'updated_at' => lang('Transfers.updated'),
            ],
            'showSelectAll' => true,
            'employeeFullName'   => $employeeFullName,
            'employee'           => $employee,
            'branchesModel'     => $this->branchesModel,
            'employeeName'       => $employeeName,
            'allBranchesFilter' => $allBranchesFilter,
            'supervisor' => $supervisor ?? null,
            'supervisorFullNameStr' => $supervisorFullNameStr,
            'allBranches'        => $allBranches,
            'staffTransfers'    => $staffTransfers,
            'employeeBranch'     => $employeeBranch,
            'transfers'         => $allTransfers,
            'totalTransfers'    => $totalTransfers,
            'pendingTransfers'  => $pendingTransfers,
            'rejectedTransfers' => $rejectedTransfers,
            'uniqueBranches'    => $uniqueBranches,
            'adminLink'      => $this->adminLink,
        ];
        return $this->render($view,$data);
    }

    /**
     * Display form to create a new transfer
     *
     * @return RedirectResponse|string
     */
    public function create()
    {
        if (!auth()->user()->can('transfers.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $user = auth()->user();
        $employee = $this->employeesModel->getEmployeeByUserId($user->id);
        
        if (!$employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }
        
        $employeeName = $this->userModel->getEmployeeNameByUserId($employee->user_id);
        $employeeFullName = $this->formatFullName($employeeName->first_name ?? '', $employeeName->last_name ?? '');
        
        $allBranches = $this->branchesModel->getApprovedBranches();
        
        // Supervisor information
        $supervisor = null;
        $supervisorFullNameStr = 'N/B';
        if (!empty($employee->supervisor_id)) {
            $supervisor = $this->userModel->find($employee->supervisor_id);
            $supervisorFullNameStr = $this->formatFullName($supervisor->first_name ?? '', $supervisor->last_name ?? '');
        }
        
        $employeeBranch = $this->branchesModel->getEmployeeBranch($employee->branch_id);

        $transfer = $this->transfersModel;
        
        $this->getHugeRTE();
        helper('form');

        $data = [
            'employeeFullName' => $employeeFullName,
            'supervisor' => $supervisor,
            'supervisorFullNameStr' => $supervisorFullNameStr,
            'allBranches' => $allBranches,
            'employee' => $employee,
            'employeeBranch' => $employeeBranch,
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/form';

        return $this->render($view,$data);
    }

    /**
     * Display request supervisor form for a transfer
     *
     * @param string $hash_id Transfer hash ID
     * @return RedirectResponse|string
     */
    public function requestSupervisorForm($hash_id)
    {
        if (!auth()->user()->can('transfers.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $transfer = $this->transfersModel->getTransferByHashId($hash_id);

        if (!$transfer) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.transferNotFound'));
        }

        helper('form');

        $data = [
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/_request_supervisor';

        return $this->render($view, $data);
    }

    /**
     * Display HR requests with monthly statistics
     *
     * @return string
     */
    public function requestes()
    {

        // Get monthly statistics
        $monthlyStats = $this->transfersModel->getMonthlyTransferStats();
        
        // Get all HR transfers with details
        $allTransfers = $this->transfersModel->getHRTransfersWithDetails();
        
        // Add branch names to transfers
        foreach ($allTransfers as $transfer) {
            $transfer->from_branch_name = $this->branchesModel->getBranchsNames($transfer->from_branch_id) ?? 'N/A';
            $transfer->to_branch_name = $this->branchesModel->getBranchsNames($transfer->to_branch_id) ?? 'N/A';
            $transfer->status_display = $this->transfersModel->getStatusDisplay($transfer->status);
        }
        
        $allBranches = $this->branchesModel->findAll();
        $allBranchesFilter = $this->branchesModel->getApprovedBranches();
        $uniqueBranches = array_unique(array_column($allBranches, 'branch_name'));
        sort($uniqueBranches);

        // Define rejected list
        $employeeRejectedList = array_filter($allTransfers, fn($t) => $t->status === 'hr_rejected');

        $data = [
            'allTransfers' => $allTransfers,
            'hrPendingThisMonth' => $monthlyStats['hrPendingThisMonth'],
            'hrApprovedThisMonth' => $monthlyStats['hrApprovedThisMonth'],
            'hrRejectedThisMonth' => $monthlyStats['hrRejectedThisMonth'],
            'uniqueBranches' => $uniqueBranches,
            'allBranchesFilter' => $allBranchesFilter,
            'branchesModel' => $this->branchesModel,
            'adminLink' => $this->adminLink,
            'employeeRejectedList' => $employeeRejectedList,
        ];

        $view = $this->viewPrefix . 'transfers/request';

        return $this->render($view, $data);
    }

    /**
     * Display back to draft supervisor form
     *
     * @param string $hash_id Transfer hash ID
     * @return RedirectResponse|string
     */
    public function backToDraftSupervisorForm($hash_id)
    {
        if (!auth()->user()->can('transfers.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $transfer = $this->transfersModel->getTransferByHashId($hash_id);

        if (!$transfer) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.transferNotFound'));
        }

        helper('form');

        $data = [
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/_back_to_draft_supervisor';

        return $this->render($view, $data);
    }

    /**
     * Display reject form for HR
     *
     * @param string $hash_id Transfer hash ID
     * @return RedirectResponse|string
     */
    public function rejectForm($hash_id)
    {
        if (!auth()->user()->can('transfers.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $transfer = $this->transfersModel->getTransferByHashId($hash_id);

        if (!$transfer) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.transferNotFound'));
        }

        helper('form');

        $data = [
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/_reject';
        return $this->render($view, $data);
    }

    /**
     * Reject a transfer (HR action)
     *
     * @param string $hash_id Transfer hash ID
     * @return RedirectResponse
     */
    public function rejected($hash_id)
    {
        $transfer = $this->transfersModel->getTransferByHashId($hash_id);

        if (!$transfer) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.transferNotFound'));
        }

        $this->transfersModel->rejectTransfer($transfer);

        return redirect()->to($this->adminLink . 'requestes')->with('success', 'Transfer request rejected successfully.');
    }

    /**
     * Display approve supervisor form
     *
     * @param string $hash_id Transfer hash ID
     * @return RedirectResponse|string
     */
    public function approveSupervisorForm($hash_id)
    {
        if (!auth()->user()->can('transfers.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $transfer = $this->transfersModel->getTransferByHashId($hash_id);

        if (!$transfer) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.transferNotFound'));
        }

        helper('form');

        $data = [
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/_approval_supervisor';

        return $this->render($view, $data);
    }

    /**
     * Display back to draft form for employee
     *
     * @param string $hash_id Transfer hash ID
     * @return RedirectResponse|string
     */
    public function backToDraftForm($hash_id)
    {
        if (!auth()->user()->can('transfers.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $transfer = $this->transfersModel->getTransferByHashId($hash_id);

        if (!$transfer) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.transferNotFound'));
        }

        helper('form');

        $data = [
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/_back_to_draft';

        return $this->render($view, $data);
    }

    /**
     * Display reject supervisor form
     *
     * @param string $hash_id Transfer hash ID
     * @return RedirectResponse|string
     */
    public function rejectSupervisorForm($hash_id)
    {
        $transfer = $this->transfersModel->getTransferByHashId($hash_id);

        if (!$transfer) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.transferNotFound'));
        }

        helper('form');

        $data = [
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/_reject_supervisor';

        return $this->render($view, $data);
    }

    /**
     * Display rejected form for supervisor
     *
     * @param string $hash_id Transfer hash ID
     * @return RedirectResponse|string
     */
    public function rejectedForm($hash_id)
    {
        if (!auth()->user()->can('transfers.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $transfer = $this->transfersModel->getTransferByHashId($hash_id);

        if (!$transfer) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.transferNotFound'));
        }

        helper('form');

        $data = [
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/_reject';

        return $this->render($view, $data);
    }

    /**
     * Display request form for employee
     *
     * @param string $hash_id Transfer hash ID
     * @return RedirectResponse|string
     */
    public function requestForm($hash_id)
    {
        if (!auth()->user()->can('transfers.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $transfer = $this->transfersModel->getTransferByHashId($hash_id);

        if (!$transfer) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.transferNotFound'));
        }

        helper('form');

        $data = [
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/_request_approval';

        return $this->render($view, $data);
    }

    /**
     * Display edit form for a transfer
     *
     * @param string $hashId Transfer hash ID
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (!auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $transfer = $this->transfersModel->getTransferByHashId($hashId);

        if ($transfer === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('transfers.transfer')]));
        }

        // Restrict editing for certain statuses unless superadmin
        $restrictedStatuses = ['approved', 'rejected', 'pending', 'hr_pending'];
        if (in_array($transfer->approval_status, $restrictedStatuses)) {
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }


        $user = auth()->user();
        $employee = $this->employeesModel->getEmployeeByUserId($user->id);
        
        if (!$employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }
        
        $employeeName = $this->userModel->getEmployeeNameByUserId($employee->user_id);
        $employeeFullName = $this->formatFullName($employeeName->first_name ?? '', $employeeName->last_name ?? '');
        
        $allBranches = $this->branchesModel->getApprovedBranches();
        
        // Supervisor information
        $supervisor = null;
        $supervisorFullNameStr = 'N/B';
        if (!empty($employee->supervisor_id)) {
            $supervisor = $this->userModel->find($employee->supervisor_id);
            $supervisorFullNameStr = $this->formatFullName($supervisor->first_name ?? '', $supervisor->last_name ?? '');
        }
        
        $employeeBranch = $this->branchesModel->getEmployeeBranch($employee->branch_id);

        $this->getHugeRTE();
        helper('form');

        $data = [
            'employeeFullName' => $employeeFullName,
            'supervisor' => $supervisor,
            'supervisorFullNameStr' => $supervisorFullNameStr,
            'allBranches' => $allBranches,
            'employee' => $employee,
            'employeeBranch' => $employeeBranch,
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/form';

        return $this->render($view, $data);
    }

    /**
     * Save a new or existing transfer
     *
     * @return RedirectResponse
     * @throws ReflectionException
     */
    public function save()
    {
        $transferId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($transferId ?: 'new');

        if (!auth()->user()->can('transfers.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $transfer = $transferId !== null
            ? $this->transfersModel->find($transferId)
            : new Transfer();

        if ($transfer === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('transfers.transfer')]));
        }

        // Fill and update transfer data
        $transfer->fill($this->request->getPost());

        if (empty($transfer->supervisor_id) || $transfer->supervisor_id === 'N/B') {
            $transfer->supervisor_id = null;
        }
        
        $userId = auth()->user()->id ?? null;

        if (empty($transfer->hash_id)) {
            $transfer->created_by = $userId;
            $transfer->hash_id = $this->generateUniqueHashId();
        } else {
            $transfer->updated_by = $userId;
        }

        // Validate the transfer
        $validation = Services::validation();
        $validation->setRules(array_merge($this->transfersModel->validationRules, $transfer->validationRules('meta')));

        if (!$validation->run($transfer->toArray())) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        // Save if any field changed
        if ($transfer->hasChanged('supervisor_id') ||
            $transfer->hasChanged('employee_id') ||
            $transfer->hasChanged('from_branch_id') ||
            $transfer->hasChanged('to_branch_id') ||
            $transfer->hasChanged('requested_by') ||
            $transfer->hasChanged('reason')
        ) {
            $this->transfersModel->save($transfer);
        }

        if (!isset($transfer->id) || !is_numeric(($transfer->id))) {
            $transfer->id = $this->transfersModel->getInsertID();
        }

        $transfer->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . 'edit/' . $transfer->hash_id)->with('message', lang('Bonfire.resourceSaved', [lang('Hr.transfer')]));
    }

    /**
     * Display transfer details
     *
     * @param string $hashId Transfer hash ID
     * @return RedirectResponse|string
     */
    public function show($hashId)
    {
        if (!$hashId) {
            return redirect()->to($this->adminLink . '/')->with('error', 'Missing transfer identifier.');
        }

        $transfer = $this->transfersModel->getTransferByHashId($hashId);

        if (!$transfer) {
            log_message('error', "No transfer found: '{$hashId}'");
            return redirect()->to($this->adminLink)->with('error', 'Transfer not found.');
        }

        $data = [
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/show';

        return $this->render($view, $data);
    }

    /**
     * Approve a transfer (HR action)
     *
     * @param string $hash_id Transfer hash ID
     * @return RedirectResponse
     */
    public function approve($hash_id)
    {
        $transfer = $this->transfersModel->getTransferByHashId($hash_id);

        if (!$transfer) {
            return redirect()->back()->with('error', 'Transfer not found.');
        }

        $comment = $this->request->getPost('comment');
        $now = date('Y-m-d');

        if ($this->transfersModel->approveTransfer($transfer, $comment, auth()->user()->id, $now)) {
            return redirect()->to($this->adminLink . '/requestes')->with('message', lang('Hr.successfullApproved'));
        } else {
            return redirect()->to($this->adminLink . '/requestes')->with('error', lang('Bonfire.unknownError'));
        }
    }

    /**
     * Display approve form for HR
     *
     * @param string $hash_id Transfer hash ID
     * @return RedirectResponse|string
     */
    public function approveForm($hash_id)
    {
        if (!auth()->user()->can('transfers.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $transfer = $this->transfersModel->getTransferByHashId($hash_id);

        if (!$transfer) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.transferNotFound'));
        }

        helper('form');

        $data = [
            'transfer' => $transfer,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/_approval';

        return $this->render($view, $data);
    }

    /**
     * Supervisor approve a transfer
     *
     * @param string $hashId Transfer hash ID
     * @return RedirectResponse
     */
    public function supervisorApprove($hashId)
    {
        $transfer = $this->transfersModel->getTransferByHashId($hashId);

        if (!$transfer) {
            return redirect()->back()->with('error', 'Transfer not found.');
        }

        $comment = $this->request->getPost('comment');
        $now = date('Y-m-d');

        $this->transfersModel->supervisorApproveTransfer($transfer, $comment, auth()->user()->id, $now);

        return redirect()->to($this->adminLink)->with('message', lang('Hr.successfullApproved'));
    }

    /**
     * Request supervisor approval for a transfer
     *
     * @param string $hashId Transfer hash ID
     * @return RedirectResponse
     */
    public function requestSupervisor($hashId)
    {
        $transfer = $this->transfersModel->getTransferByHashId($hashId);

        if (!$transfer) {
            return redirect()->back()->with('error', 'Transfer not found.');
        }

        $this->transfersModel->requestSupervisorApproval($transfer);

        return redirect()->to($this->adminLink)->with('message', lang('Hr.successfullrequested'));
    }

    /**
     * Supervisor reject a transfer
     *
     * @param string $hashId Transfer hash ID
     * @return RedirectResponse
     */
    public function rejectedSupervisor($hashId)
    {
        $transfer = $this->transfersModel->getTransferByHashId($hashId);

        if (!$transfer) {
            return redirect()->back()->with('error', 'Transfer not found.');
        }

        $comment = $this->request->getPost('comment_rejection');

        $this->transfersModel->supervisorRejectTransfer($transfer, $comment);

        return redirect()->to($this->adminLink)->with('message', lang('Hr.successfullRejected'));
    }

    /**
     * Move transfer back to draft (supervisor action)
     *
     * @param string $hashId Transfer hash ID
     * @return RedirectResponse
     */
    public function backToDraftSupervisor($hashId)
    {
        $transfer = $this->transfersModel->getTransferByHashId($hashId);

        if (!$transfer) {
            return redirect()->back()->with('error', 'Transfer not found.');
        }

        $comment = $this->request->getPost('comment_back-to-draft');

        $this->transfersModel->revertToDraft($transfer, $comment);

        return redirect()->to($this->adminLink)->with('message', lang('Hr.successfullConvertedToDraft', [$transfer->title]));
    }

    /**
     * Delete a single transfer
     *
     * @param int $transferId Transfer ID
     * @return RedirectResponse
     */
    public function delete(int $transferId)
    {
        if (!auth()->user()->can('transfers.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $transfer = $this->transfersModel->find($transferId);

        if ($transfer === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.transfer')]));
        }

        if (!$this->transfersModel->delete($transfer->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.transfer')]));
    }

    /**
     * Delete multiple transfers in batch
     *
     * @return RedirectResponse
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('transfers.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Hr.transfers')]));
        }
        $ids = array_keys($ids);

        if (!$this->transfersModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.transfers')]));
    }

    /**
     * Validate a specific field
     *
     * @param string $fieldName Field name to validate
     * @return string Validation error message
     */
    public function validateField(string $fieldName): string
    {
        $validation = Services::validation();
        $validation->setRules($this->transfersModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    /**
     * Display transfer details form
     *
     * @param string $hashId Transfer hash ID
     * @return RedirectResponse|string
     */
    public function showForm($hashId)
    {
        $branchModel = new BranchesModel();
        $employeeModel = new EmployeesModel();
        $userModel = new UserModel();

        $transfer = $this->transfersModel->getTransferByHashId($hashId);

        if (!$transfer) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.transferNotFound'));
        }

        $employee = $employeeModel->getEmployeeById($transfer->employee_id);
        
        if (!$employee) {
            return redirect()->to($this->adminLink)->with('error', 'Employee not found.');
        }

        $supervisor = null;
        $supervisorFullNameStr = 'N/B';
        if (!empty($employee->supervisor_id)) {
            $supervisor = $userModel->find($employee->supervisor_id);
            $supervisorFullNameStr = $this->formatFullName($supervisor->first_name ?? '', $supervisor->last_name ?? '');
        }

        $user = $this->userModel->find($employee->user_id);
        $employeeFullName = $this->formatFullName($user->first_name ?? '', $user->last_name ?? '');

        $branchFrom = $branchModel->find($transfer->from_branch_id);
        $branchTo = $branchModel->find($transfer->to_branch_id);

        $branchFromName = $branchFrom ? $branchFrom->branch_name : 'N/A';
        $branchToName = $branchTo ? $branchTo->branch_name : 'N/A';

        helper('form');

        $data = [
            'transfer' => $transfer,
            'employee' => $employee,
            'employeeFullName' => $employeeFullName,
            'branchFromName' => $branchFromName,
            'branchToName' => $branchToName,
            'supervisor' => $supervisor,
            'supervisorFullNameStr' => $supervisorFullNameStr,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'transfers/_show';

        return $this->render($view, $data);
    }

    /**
     * Request approval for a transfer
     *
     * @param string $hashId Transfer hash ID
     * @return RedirectResponse
     */
    public function requestApproval($hashId)
    {
        $transfer = $this->transfersModel->getTransferByHashId($hashId);

        if (!$transfer) {
            return redirect()->back()->with('error', 'Transfer not found.');
        }

        $this->transfersModel->requestApproval($transfer);

        return redirect()->to($this->adminLink . 'show/' . $transfer->hash_id)->with('message', lang('Hr.successfullRequested', [$transfer->title]));
    }

    /**
     * Initialize rich text editor for the view
     */
    private function getHugeRTE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' => 'https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Hr\Views\transfers\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Generate unique hash ID for a transfer
     *
     * @return string Generated hash ID
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }

    /**
     * Format full name from first and last name
     *
     * @param string $firstName First name
     * @param string $lastName Last name
     * @return string Formatted full name
     */
    private function formatFullName(string $firstName, string $lastName): string
    {
        $firstName = trim($firstName);
        $lastName = trim($lastName);
        
        if (!$firstName && !$lastName) {
            return 'N/B';
        } elseif ($firstName && $lastName) {
            return $firstName . ' ' . $lastName;
        } else {
            return $firstName ?: $lastName;
        }
    }
}