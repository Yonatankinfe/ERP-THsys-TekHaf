<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Hr\Entities\Leave;
use App\Modules\Hr\Constants\LeaveConstants;
use App\Modules\Company\Models\LeaveTypeModel;
use Bonfire\Core\AdminController;
use App\Modules\Hr\Models\LeaveBalanceModel;
use App\Modules\Hr\Models\LeavesModel;
use App\Modules\Hr\Models\LeaveActivitiesModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Modules\Branches\Models\BranchesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Documents\Models\DocumentsModel;
use App\Modules\Hr\Models\DocumentTypeModel;
use App\Modules\Hr\Models\LeavePlanModel;
use App\Modules\Hr\Models\LeaveBalanceYearlyModel;
use App\Modules\Hr\Services\LeaveService;
use App\Modules\Hr\Services\LeaveBalanceService;
use App\Modules\Hr\Models\LeavePlanDateModel;
use App\Modules\Hr\Models\PositionsModel;
use Psr\Log\LoggerInterface;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use App\Modules\Company\Models\HolidaysModel;
use App\Modules\Company\Models\CompanyWorkSettingsModel;
use App\Modules\Hr\Models\EmployeesModel;
use CodeIgniter\I18n\Time;
use Bonfire\Users\Models\UserModel;
//

class LeavesController extends AdminController
{
    /**
     * Filter object for leave listings
     * 
     * @var object
     */
    protected $leavesFilter;
    
    /**
     * Leaves model instance
     * 
     * @var LeavesModel

     */
    protected $leavesModel;
    
    /**
     * Leave activity (audit trail) model instance
     * 
     * @var LeaveActivitiesModel
     */
    protected $leaveActivitiesModel;

    /** @var LeaveService */
    protected $leaveService;

    /** @var LeaveBalanceService */
    protected $leaveBalanceService;
    
    /**
     * Leave balance model instance
     * 
     * @var LeaveBalanceModel
     */
    protected $leaveBalanceModel;
    
    /**
     * Leave type model instance
     * 
     * @var LeaveTypeModel
     */
    protected $leaveTypeModel;
    
    /**
     * Positions model instance 
     * 
     * @var PositionsModel
     */
    protected $positionsModel;

    /**
     * Employees model instance
     * 
     * @var EmployeesModel
     */
    protected $employeesModel;
    
    /**
     * User model instance
     * 
     * @var UserModel
     */
    protected $userModel;
    
    /**
     * Departments model instance
     * 
     * @var DepartmentsModel
     */
    protected $departmentsModel;
    
    /**
     * Documents model instance
     * 
     * @var DocumentsModel
     */
    protected $documentsModel;

    /**
     * Holidays model instance
     * 
     * @var HolidaysModel
     */
    protected $holidaysModel;
    
    /**
     * Leave plan model instance
     * 
     * @var LeavePlanModel
     */
    protected $leavePlanModel;
    
    /**
     * Leave plan date model instance
     * 
     * @var LeavePlanDateModel
     */
    protected $leavePlanDateModel;

    /**
     * leave balance yearly modal
     * 
     * @var string
     */
    protected $leaveBalanceYearlyModel;

    /**
     * Company work settings model instance
     * 
     * @var CompanyWorkSettingsModel
     */
    protected $workSettingsModel;

    /**
     * Admin link for leave operations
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
        
        // Initialize models
        $this->leavesFilter = model($this->modelPrefix . 'LeavesFilter');
        $this->leavesModel = model($this->modelPrefix . 'LeavesModel');
        $this->leaveActivitiesModel = new LeaveActivitiesModel();
        $this->leaveBalanceModel = new LeaveBalanceModel();
        $this->employeesModel = new EmployeesModel();
        $this->userModel = new UserModel();
        $this->departmentsModel = new DepartmentsModel();
        $this->documentsModel = new DocumentsModel();
        $this->leavePlanModel = new LeavePlanModel();
        $this->leaveBalanceYearlyModel = new LeaveBalanceYearlyModel;
        $this->leavePlanDateModel = new LeavePlanDateModel();
        $this->leaveTypeModel = new LeaveTypeModel();
        $this->positionsModel = new PositionsModel();
        $this->holidaysModel = new HolidaysModel();
        $this->workSettingsModel = new CompanyWorkSettingsModel();
        $this->leaveService = new LeaveService(
            $this->leavesModel,
            $this->leaveBalanceModel,
            $this->leaveBalanceYearlyModel,
            $this->leaveTypeModel,
            $this->documentsModel,
            $this->leaveActivitiesModel,
            $this->userModel
        );
        $this->leaveBalanceService = new LeaveBalanceService(
            $this->leaveBalanceModel,
            $this->leaveBalanceYearlyModel,
            $this->leaveTypeModel,
            $this->employeesModel
        );
        $this->adminLink = site_url(ADMIN_AREA . '/hr/leaves/');
    }

    /**
     * Record an entry in the leave activity audit trail.
     *
     * Logging is best-effort: a failure to write the trail must never
     * break the actual status transition that is being recorded.
     *
     * @param object|int $leave      Leave object (or its id)
     * @param string     $action     created|edited|submitted|approved|rejected|back_to_draft
     * @param string|null $fromStatus
     * @param string|null $toStatus
     * @param string|null $comment
     * @return void
     */
    private function recordLeaveActivity(
        $leave,
        string $action,
        ?string $fromStatus = null,
        ?string $toStatus = null,
        ?string $comment = null
    ): void {
        $userId = auth()->user()->id ?? null;
        $this->leaveService->recordActivity(
            $leave,
            $action,
            $fromStatus,
            $toStatus,
            $comment,
            $userId !== null ? (int) $userId : null
        );
    }

    /**
     * Resolve where to send the user after a leave action succeeds.
     *
     * Action modals may include a `return_to = show` field; when it is
     * present the user is returned to the leave show page instead of the
     * leave list, keeping the context they were working in.
     *
     * @param string $hashId Leave hash ID
     * @return string URL
     */
    private function showRedirectUrl(string $hashId): string
    {
        if ($this->request->getPost('return_to') === 'show') {
            return url_to('leave-show', $hashId);
        }

        return $this->adminLink;
    }

    /** @var array<int>|null Memoized department IDs headed by current viewer */
    private ?array $viewerHeadedDeptIds = null;

    /**
     * Get IDs of departments headed by the current viewer (as employee or user ID).
     *
     * @return array<int>
     */
    private function getViewerHeadedDepartmentIds(int $employeeId, int $userId): array
    {
        if ($this->viewerHeadedDeptIds !== null) {
            return $this->viewerHeadedDeptIds;
        }

        $ids = [];
        if ($employeeId > 0 || $userId > 0) {
            $builder = $this->departmentsModel
                ->select('id')
                ->where('deleted_at', null)
                ->groupStart();

            if ($employeeId > 0) {
                $builder->where('employee_id', $employeeId);
            }
            if ($userId > 0) {
                if ($employeeId > 0) {
                    $builder->orWhere('employee_id', $userId);
                } else {
                    $builder->where('employee_id', $userId);
                }
            }

            $builder->groupEnd();
            $rows = $builder->findAll();
            $ids = array_map('intval', array_column($rows, 'id'));
        }

        $this->viewerHeadedDeptIds = $ids;
        return $this->viewerHeadedDeptIds;
    }

    /**
     * Resolve actions available to the current viewer for a leave request.
     * Keep the list, quick view and full page on the same permission rules.
     */
    private function getLeaveViewerContext(object $leave): array
    {
        $viewerUser = auth()->user();
        $currentUserId = (int) ($viewerUser->id ?? 0);
        $viewerEmployee = $currentUserId > 0
            ? $this->employeesModel->getEmployeeByUserId($currentUserId)
            : null;
        $currentEmployeeId = (int) ($viewerEmployee->id ?? 0);
        $status = strtolower((string) ($leave->status ?? LeaveConstants::STATUS_DRAFT));

        $leaveEmployeeId = (int) ($leave->employee_id ?? 0);
        $isOwn = $leaveEmployeeId > 0 && $leaveEmployeeId === $currentEmployeeId;
        $isDesignatedApprover = $currentUserId > 0
            && (int) ($leave->approver_id ?? 0) === $currentUserId;

        $isGeneralManager = $viewerUser && $viewerUser->inGroup(LeaveConstants::GROUP_GENERAL_MANAGER);
        $isSuperAdmin = $viewerUser && $viewerUser->inGroup(LeaveConstants::GROUP_SUPERADMIN);
        $isAdmin = $viewerUser && $viewerUser->inGroup(LeaveConstants::GROUP_ADMIN);
        $isCeo = $viewerUser && $viewerUser->inGroup(LeaveConstants::GROUP_CEO);
        $isHrManager = $viewerUser && $viewerUser->inGroup(LeaveConstants::GROUP_HR_MANAGER);
        $hasAllAccess = $viewerUser && $viewerUser->can(LeaveConstants::PERMISSION_ALL_ACCESS);
        $fullControlGroup = $isSuperAdmin || $isAdmin || $isCeo || $isHrManager || $isGeneralManager;

        // Resolve leave employee's department_id and supervisor_id
        $empDepartmentId = isset($leave->department_id) && $leave->department_id !== '' && $leave->department_id !== null
            ? (int) $leave->department_id
            : null;
        $empSupervisorId = isset($leave->supervisor_id) && $leave->supervisor_id !== '' && $leave->supervisor_id !== null
            ? (int) $leave->supervisor_id
            : null;

        if (($empDepartmentId === null || $empSupervisorId === null) && $leaveEmployeeId > 0 && ! $isOwn) {
            $leaveEmp = $this->employeesModel->find($leaveEmployeeId);
            if ($leaveEmp) {
                if ($empDepartmentId === null) {
                    $empDepartmentId = ! empty($leaveEmp->department_id) ? (int) $leaveEmp->department_id : 0;
                }
                if ($empSupervisorId === null) {
                    $empSupervisorId = ! empty($leaveEmp->supervisor_id) ? (int) $leaveEmp->supervisor_id : 0;
                }
            }
        }

        // Is current viewer the employee's supervisor?
        $isEmployeeSupervisor = false;
        if (! $isOwn && $empSupervisorId !== null && $empSupervisorId > 0) {
            $isEmployeeSupervisor = ($currentUserId > 0 && $empSupervisorId === $currentUserId)
                || ($currentEmployeeId > 0 && $empSupervisorId === $currentEmployeeId);
        }

        // Is current viewer the employee's department head?
        $isEmployeeDepartmentHead = false;
        if (! $isOwn && $empDepartmentId !== null && $empDepartmentId > 0) {
            $headedDepts = $this->getViewerHeadedDepartmentIds($currentEmployeeId, $currentUserId);
            $isEmployeeDepartmentHead = in_array($empDepartmentId, $headedDepts, true);
        }

        $canActorApproveReject = ! $isOwn && (
            $fullControlGroup
            || $hasAllAccess
            || $isEmployeeDepartmentHead
            || $isEmployeeSupervisor
            || $isDesignatedApprover
        );

        return [
            'status' => $status,
            'isOwn' => $isOwn,
            'isApprover' => $isDesignatedApprover,
            'isDepartmentHead' => $isEmployeeDepartmentHead,
            'isSupervisor' => $isEmployeeSupervisor,
            'canApproveReject' => $status === LeaveConstants::STATUS_PENDING && $canActorApproveReject,
            'canBackToDraft' => ($status === LeaveConstants::STATUS_PENDING && $canActorApproveReject)
                || (in_array($status, [LeaveConstants::STATUS_APPROVED, LeaveConstants::STATUS_REJECTED], true) && $isSuperAdmin),
            'canRequest' => ($isOwn || $fullControlGroup) && $status === LeaveConstants::STATUS_DRAFT,
            'canEdit' => ($isOwn || $fullControlGroup) && $status === LeaveConstants::STATUS_DRAFT,
        ];
    }

    /**
     * Display a listing of leave requests with comprehensive data
     * 
     * This method retrieves and displays all leave-related information for the authenticated user,
     * including their personal details, leave balance, pending requests, supervisor information,
     * and leave plans. It serves as the main dashboard for leave management.
     *
     * @return \CodeIgniter\HTTP\Response
     */
    public function list()
    {
        if (!auth()->user()->can(LeaveConstants::PERMISSION_LIST)) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->user()->id;

        // Get employee data using model methods
        $employee = $this->employeesModel->getEmployeeByUserId($userId);
        $employeeName = $this->userModel->getEmployeeNameByUserId($userId);

        if (!$employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }

        // Get leave-related data using model methods
        $isHtmxRequest = $this->request->hasHeader('HX-Request');
        $leaveData = $this->getEmployeeLeaveData($employee, $userId, $isHtmxRequest);
        $annualLeaveData = $this->getAnnualLeaveData($employee);
        $leaveTypes = $this->leaveTypeModel->findAll();
        
        // Get leave records and their type names
        $leave = $isHtmxRequest ? $this->leavesModel->getByEmployee($employee->id) : [];
        $leaveTypeNames = $isHtmxRequest ? $this->getLeaveTypeNames($leave) : [];
        
        // Get request counts
        $requestCounts = $this->getRequestCounts($employee->id);

        // Apply filters
        $this->leavesFilter->filter($this->request->getGet('filters'));

        $view = $isHtmxRequest
            ? $this->viewPrefix . 'leaves/_table'
            : $this->viewPrefix . 'leaves/list';

        $data = [
            'headers' => [
                'id'         => lang('Hr.id'),
                'title'      => lang('Hr.title'),
                'excerpt'    => lang('Hr.excerpt'),
                'category'   => lang('Hr.category'),
                'updated_at' => lang('Hr.updated'),
            ],
            'showSelectAll' => true,
            'employee' => $employee,
            'employeeName' => $employeeName ? $employeeName->first_name . ' ' . $employeeName->last_name : '',
            'leave' => $leave,
            'leaveTypeNames' => $leaveTypeNames,
            'leaveTypes' => $leaveTypes,
            'currentEmployeeId' => $employee->id,
            'pager' => $this->leavesFilter->pager,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, array_merge($data, $leaveData, $annualLeaveData, $requestCounts));
    }

    /**
     * Return the leave requests visible to the current employee for the list table.
     * Filters are applied on the server before the rows are sent to DataTables.
     */
    public function getLeaveRequestsData()
    {
        if (! auth()->user()->can(LeaveConstants::PERMISSION_LIST)) {
            return $this->response->setJSON(['data' => []])->setStatusCode(403);
        }

        $user = auth()->user();
        $employee = $this->employeesModel->getEmployeeByUserId($user->id);
        if (! $employee) {
            return $this->response->setJSON(['data' => []])->setStatusCode(404);
        }

        $ownLeaves = $this->leavesModel->getByEmployee($employee->id);
        $leaveTypeNames = [];
        foreach ($this->leaveTypeModel->withDeleted()->findAll() as $lt) {
            $ltId = (int) ($lt->id ?? 0);
            if ($ltId > 0 && ! empty($lt->name)) {
                $leaveTypeNames[$ltId] = (string) $lt->name;
            }
        }
        $isFullControl = $user->inGroup(LeaveConstants::GROUP_SUPERADMIN)
            || $user->inGroup(LeaveConstants::GROUP_ADMIN)
            || $user->inGroup(LeaveConstants::GROUP_CEO)
            || $user->inGroup(LeaveConstants::GROUP_HR_MANAGER)
            || $user->inGroup(LeaveConstants::GROUP_GENERAL_MANAGER);
        $hasAllAccess = $user->can(LeaveConstants::PERMISSION_ALL_ACCESS);

        if ($isFullControl || $hasAllAccess) {
            $requestName = $this->leavesModel->getAllLeavesForPrivilegedUser($employee->id);
        } else {
            $requestName = $this->leavesModel->getPendingRequestsWithDetails($user->id, $employee->id);
        }
        $ownNameRecord = $this->userModel->getEmployeeNameByUserId($user->id);
        $ownDisplayName = $ownNameRecord
            ? trim(($ownNameRecord->first_name ?? '') . ' ' . ($ownNameRecord->last_name ?? ''))
            : '';
        $allRows = [];

        foreach ($ownLeaves as $item) {
            $hash = (string) ($item->hash_id ?? '');
            if ($hash === '' || isset($allRows[$hash])) {
                continue;
            }

            $item->_is_own = true;
            $item->_display_name = $ownDisplayName;
            $item->_display_phone = $employee->cell_phone ?? '';
            $allRows[$hash] = $item;
        }

        foreach ($requestName as $item) {
            $hash = (string) ($item->hash_id ?? '');
            if ($hash === '' || isset($allRows[$hash])) {
                continue;
            }

            $item->_is_own = (int) ($item->employee_id ?? 0) === (int) $employee->id;
            $item->_display_name = trim(($item->first_name ?? '') . ' ' . ($item->last_name ?? ''));
            if ($item->_display_name === '') {
                $item->_display_name = ! empty($item->employee_id) ? 'Employee ID: ' . $item->employee_id : 'N/A';
            }
            $item->_display_phone = $item->cell_phone ?? '';
            $allRows[$hash] = $item;
        }

        // Rows loaded from getByEmployee() come without the leave_types join,
        // so resolve any missing type label by leave_type_id before rendering.
        $missingTypeIds = [];
        foreach ($allRows as $leaveItem) {
            if (trim((string) ($leaveItem->leave_type_name ?? '')) === '') {
                $missingTypeIds[] = (int) ($leaveItem->leave_type_id ?? 0);
            }
        }
        $missingTypeIds = array_values(array_unique(array_filter($missingTypeIds)));
        if ($missingTypeIds !== []) {
            foreach ($this->leaveTypeModel->whereIn('id', $missingTypeIds)->findAll() as $leaveType) {
                $leaveTypeNames[(int) $leaveType->id] = $leaveType->name;
            }
        }

        $rows = [];

        foreach ($allRows as $leaveItem) {
            $ctx = $this->getLeaveViewerContext($leaveItem);
            $status = $ctx['status'];
            $canEditDraft = $ctx['canEdit'];
            $canApproveReject = $ctx['canApproveReject'];
            $canBackToDraft = $ctx['canBackToDraft'];
            $hash = (string) $leaveItem->hash_id;

            $typeId = (int) ($leaveItem->leave_type_id ?? $leaveItem->leave_type ?? 0);
            $leaveTypeLabel = trim((string) ($leaveItem->leave_type_name ?? ''));
            if ($leaveTypeLabel === '' && $typeId > 0 && isset($leaveTypeNames[$typeId])) {
                $leaveTypeLabel = $leaveTypeNames[$typeId];
            }

            $rows[] = [
                'hashId' => $hash,
                'employeeName' => $leaveItem->_display_name ?: 'N/A',
                'phone' => trim((string) $leaveItem->_display_phone) !== '' ? '+251 ' . $leaveItem->_display_phone : '',
                'leaveType' => $leaveTypeLabel !== '' ? $leaveTypeLabel : 'N/A',
                'leaveTypeId' => $typeId,
                'requestedAt' => $leaveItem->submitted_at ?? '',
                'startDate' => $leaveItem->start_date ?? '',
                'endDate' => $leaveItem->end_date ?? '',
                'returnDate' => $leaveItem->return_date ?? '',
                'daysNeeded' => $leaveItem->days_needed ?? '',
                'status' => $status,
                'canEditDraft' => $canEditDraft,
                'canApproveReject' => $canApproveReject,
                'canBackToDraft' => $canBackToDraft,
                'urls' => [
                    'quickView' => $this->adminLink . 'showLeave/' . rawurlencode($hash),
                    'show' => url_to('leave-show', $hash),
                    'request' => $this->adminLink . 'request-approvalfrom/' . rawurlencode($hash),
                    'edit' => $this->adminLink . 'editLeave/' . rawurlencode($hash),
                    'approve' => $this->adminLink . 'approvalform/' . rawurlencode($hash),
                    'backToDraft' => $this->adminLink . 'backtodraftform/' . rawurlencode($hash),
                    'reject' => url_to('leave-rejectedform', $hash),
                ],
            ];
        }

        $search = strtolower(trim((string) $this->request->getGet('search')));
        $statusFilter = strtolower(trim((string) $this->request->getGet('status')));
        $leaveTypeFilter = filter_var($this->request->getGet('leave_type'), FILTER_VALIDATE_INT) ?: 0;
        $startDateFilter = trim((string) $this->request->getGet('start_date'));
        $endDateFilter = trim((string) $this->request->getGet('end_date'));
        $requestedDateFilter = trim((string) $this->request->getGet('requested_date'));
        $validDate = static function (string $value): string {
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
            return $date && $date->format('Y-m-d') === $value ? $value : '';
        };
        $startDateFilter = $validDate($startDateFilter);
        $endDateFilter = $validDate($endDateFilter);
        $requestedDateFilter = $validDate($requestedDateFilter);
        $validStatuses = [
            LeaveConstants::STATUS_DRAFT,
            LeaveConstants::STATUS_PENDING,
            LeaveConstants::STATUS_APPROVED,
            LeaveConstants::STATUS_REJECTED,
        ];
        if (! in_array($statusFilter, $validStatuses, true)) {
            $statusFilter = '';
        }

        $rows = array_values(array_filter($rows, static function (array $row) use (
            $search,
            $statusFilter,
            $leaveTypeFilter,
            $startDateFilter,
            $endDateFilter,
            $requestedDateFilter
        ): bool {
            if ($statusFilter !== '' && $row['status'] !== $statusFilter) {
                return false;
            }
            if ($leaveTypeFilter > 0 && $row['leaveTypeId'] !== $leaveTypeFilter) {
                return false;
            }
            if ($startDateFilter !== '' && substr((string) $row['startDate'], 0, 10) !== $startDateFilter) {
                return false;
            }
            if ($endDateFilter !== '' && substr((string) $row['endDate'], 0, 10) !== $endDateFilter) {
                return false;
            }
            if ($requestedDateFilter !== '' && substr((string) $row['requestedAt'], 0, 10) !== $requestedDateFilter) {
                return false;
            }
            if ($search === '') {
                return true;
            }

            $haystack = strtolower(implode(' ', [
                $row['employeeName'], $row['phone'], $row['leaveType'], $row['requestedAt'],
                $row['startDate'], $row['endDate'], $row['returnDate'], $row['daysNeeded'], $row['status'],
            ]));
            return str_contains($haystack, $search);
        }));

        return $this->response->setJSON(['data' => $rows]);
    }

    /**
     * Get leave balances, plan and optional rows for the legacy HTMX table.
     *
     * @param object $employee Employee object
     * @param int $userId User ID
     * @param bool $includeRequestRows Whether to fetch request rows for the HTMX partial
     * @return array Leave-related data
     */
    protected function getEmployeeLeaveData($employee, $userId, bool $includeRequestRows = true): array
    {
        $leaveBalance    = $this->leaveBalanceModel->getLatestBalanceForEmployee($employee->id);
        $Allleavebalance = $this->leaveBalanceModel->getAllBalancesForEmployee($employee->id);
    
        $leavePlan = $this->leavePlanModel->getLatestPlanForEmployee($employee->id);
        if (!$leavePlan) {
            $leavePlan = null;
        }
    
        $isDepartmentHead = false;
        if (! $includeRequestRows) {
            $approverRequest = [];
            $leaveRequest = [];
            $requestName = [];
        } else {
            $isGeneralManager = auth()->user()->inGroup(LeaveConstants::GROUP_GENERAL_MANAGER);
            $haveAllAccess = auth()->user()->can(LeaveConstants::PERMISSION_ALL_ACCESS);
            $isDepartmentHead = ! empty($this->departmentsModel->getEmployeeDepartment($employee->id));

            if ($isGeneralManager || $haveAllAccess) {
                $allLeaves = $this->leavesModel->getAllLeavesForPrivilegedUser($employee->id);
                $approverRequest = $allLeaves;
                $leaveRequest = $allLeaves;
                $requestName = $allLeaves;
            } else {
                // Regular employees and supervisors see their own requests plus requests assigned to them.
                $approverRequest = $this->leavesModel->getRequestsForApprover(
                    $userId,
                    [LeaveConstants::STATUS_PENDING, LeaveConstants::STATUS_APPROVED]
                );
                $requestName = $this->leavesModel->getPendingRequestsWithDetails($userId, $employee->id);
                $leaveRequest = $this->leavesModel->getRequestsForApprover(
                    $userId,
                    [LeaveConstants::STATUS_PENDING, LeaveConstants::STATUS_APPROVED]
                );
            }
        }
    
        return [
            'leaveBalance'    => $leaveBalance,
            'Allleavebalance' => $Allleavebalance,
            'leavePlan'       => $leavePlan,
            'approverRequest' => $approverRequest,
            'requestName'     => $requestName,
            'leaveRequest'    => $leaveRequest,
            'isDepartmentHead' => $isDepartmentHead,
        ];
    }



    /**
     * display import modal
     * 
     * @return \CodeIgniter\HTTP\Response
     */
    public function importLeaveShow()
    {

        $employees = $this->leaveBalanceModel->getEmployeesWithoutBalance();

        helper('form');

        $view = $this->viewPrefix . 'leaves/_import';

        $data = [
            'adminLink' => $this->adminLink,
            'employees' => $employees,
        ];

        return $this->render($view,$data);

    }

 

       /**
     * Save imported leave data from Excel/CSV file (HTMX + regular form fallback)
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function importLeave()
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        // Authorization
        if (!auth()->user()->can('employees.edit')) {
            if ($isHtmx) {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $file = $this->request->getFile('upload_file');

        if (!$file || !$file->isValid()) {
            if ($isHtmx) {
                echo alert('danger', 'No valid file uploaded.');
                exit();
            }
            return redirect()
                ->to($this->adminLink . 'addLeaveBalance')
                ->with('error', 'No valid file uploaded.');
        }

        $extension = strtolower($file->getExtension());

        if (!in_array($extension, ['csv', 'xlsx'])) {
            if ($isHtmx) {
                echo alert('danger', 'Unsupported file format. Only CSV or XLSX files are allowed.');
                exit();
            }
            return redirect()
                ->to($this->adminLink . 'addLeaveBalance')
                ->with('error', 'Unsupported file format. Only CSV or XLSX files are allowed.');
        }

        try {
            $filePath = $file->getTempName();
            $rows = [];

            //  CSV PARSING 
            if ($extension === 'csv') {
                $handle = fopen($filePath, 'r');
                if ($handle === false) {
                    throw new \Exception('Failed to open CSV file.');
                }
                $tempRows = [];
                while (($row = fgetcsv($handle)) !== false) {
                    $tempRows[] = $row;
                }
                fclose($handle);

                $header = array_shift($tempRows);
                foreach ($header as &$h) {
                    $h = preg_replace('/\s*\(.*?\)\s*/', '', $h);
                    $h = strtolower(preg_replace('/\s+/', '_', trim($h)));
                }
                unset($h);

                foreach ($tempRows as $row) {
                    $row = array_pad($row, count($header), '');
                    $rows[] = array_combine($header, $row);
                }
            }
            //  XLSX PARSING 
            elseif ($extension === 'xlsx') {
                // (Your existing XLSX parsing code – unchanged)
                $zip = new \ZipArchive();
                if ($zip->open($filePath) !== true) {
                    throw new \Exception('Failed to open XLSX file.');
                }

                $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
                $stringArr = [];
                if ($sharedStringsXml !== false) {
                    $strings = simplexml_load_string($sharedStringsXml);
                    if ($strings !== false) {
                        foreach ($strings->si as $si) {
                            $text = '';
                            foreach ($si->r as $r) {
                                $text .= (string) $r->t;
                            }
                            if (empty($text)) {
                                $text = (string) $si->t;
                            }
                            $stringArr[] = $text;
                        }
                    }
                }

                $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
                if ($sheetXml === false) {
                    throw new \Exception('Invalid XLSX file: missing sheet1.xml.');
                }

                $sheet = simplexml_load_string($sheetXml);
                if ($sheet === false) {
                    throw new \Exception('Failed to parse sheet1.xml.');
                }

                $tempRows = [];
                foreach ($sheet->sheetData->row as $xmlRow) {
                    $rowData = [];
                    foreach ($xmlRow->c as $c) {
                        $attr = $c->attributes();
                        $ref = (string) $attr['r'];
                        preg_match('/([A-Z]+)(\d+)/', $ref, $matches);
                        $colLetter = $matches[1];
                        $colIndex = 0;
                        for ($i = 0; $i < strlen($colLetter); $i++) {
                            $colIndex = $colIndex * 26 + (ord(strtoupper($colLetter[$i])) - ord('A') + 1);
                        }
                        $colIndex--;

                        if (isset($attr['t']) && $attr['t'] == 's') {
                            $index = (int) $c->v;
                            $value = $stringArr[$index] ?? '';
                        } else {
                            $value = (string) $c->v;
                        }
                        $rowData[$colIndex] = $value;
                    }
                    $tempRows[] = $rowData;
                }
                $zip->close();

                $maxCols = 0;
                foreach ($tempRows as $r) {
                    if (!empty($r)) {
                        $maxCols = max($maxCols, max(array_keys($r)) + 1);
                    }
                }
                for ($i = 0; $i < count($tempRows); $i++) {
                    $full = array_fill(0, $maxCols, '');
                    foreach ($tempRows[$i] as $k => $v) {
                        $full[$k] = trim($v);
                    }
                    $tempRows[$i] = $full;
                }

                $header = array_shift($tempRows);
                foreach ($header as &$h) {
                    $h = preg_replace('/\s*\(.*?\)\s*/', '', $h);
                    $h = strtolower(preg_replace('/\s+/', '_', trim($h)));
                }
                unset($h);

                foreach ($tempRows as $row) {
                    $rows[] = array_combine($header, $row);
                }
            }

            //  PROCESS ROWS 
            $successCount  = 0;
            $skippedCount  = 0;
            $errorMessages = [];
            $rowIndex      = 2;

            $leaveBalanceModel = $this->leaveBalanceModel;   
            $today             = date('Y-m-d');

            foreach ($rows as $data) {
                if (empty(trim(implode('', array_values($data))))) {
                    $rowIndex++;
                    continue;
                }

                $employeeCode   = trim($data['employee_code'] ?? '');
                $currentBalance = trim($data['current_balance'] ?? '');
                $hireDate       = trim($data['hire_date'] ?? '');

                $hireDate = $this->excelDateToPhp($hireDate);

                if (empty($employeeCode)) {
                    $errorMessages[] = "Row {$rowIndex}: Employee code is missing.";
                    $rowIndex++;
                    continue;
                }

                if ($currentBalance === '' || $currentBalance === null) {
                    $skippedCount++;
                    $rowIndex++;
                    continue;
                }

                if (!is_numeric($currentBalance)) {
                    $errorMessages[] = "Row {$rowIndex}: Current balance '{$currentBalance}' is not a valid number.";
                    $rowIndex++;
                    continue;
                }

                $employeeRecord = $this->employeesModel
                    ->where('employee_code', $employeeCode)
                    ->first();

                if (!$employeeRecord) {
                    $errorMessages[] = "Row {$rowIndex}: No employee found with code '{$employeeCode}'.";
                    $rowIndex++;
                    continue;
                }

                $employeeId = $employeeRecord->id ?? $employeeRecord['id'];

                if (empty($hireDate) || $hireDate === '0000-00-00' || strtotime($hireDate) === false) {
                    $hireDate = $today;
                }

                $annualLeaveType = $this->leaveTypeModel->getAnnualLeaveType();
                $leaveTypeId     = $annualLeaveType->id ?? '2';

                $leaveBalanceData = [
                    'hash_id'         => $this->generateUniqueHashId(),
                    'employee_id'     => $employeeId,
                    'leave_type_id'   => $leaveTypeId,
                    'current_balance' => (float) $currentBalance,
                    'data'            => $hireDate,
                    'note'            => 'Mass import',
                ];

                $existing = $leaveBalanceModel
                    ->where('employee_id', $employeeId)
                    ->where('leave_type_id', $leaveTypeId)
                    ->first();

                if ($existing) {
                    $existingId = $existing->id ?? $existing['id'];
                    $saved = $leaveBalanceModel->update($existingId, $leaveBalanceData);
                } else {
                    $saved = $leaveBalanceModel->insert($leaveBalanceData);
                }

                if ($saved === false) {
                    $errorMessages[] = "Row {$rowIndex}: Failed to save leave balance. "
                        . implode(', ', $leaveBalanceModel->errors());
                    $rowIndex++;
                    continue;
                }

                $successCount++;
                $rowIndex++;
            }

            // ================== FINAL MESSAGE ==================
            $message = "Imported {$successCount} leave balance record(s) successfully.";
            if ($skippedCount > 0) {
                $message .= " Skipped {$skippedCount} row(s) with empty balance.";
            }
            if (!empty($errorMessages)) {
                $message .= " Errors: " . implode('; ', $errorMessages);
                $alertType = 'warning';
            } else {
                $alertType = 'primary';
            }

            $redirectUrl = $this->adminLink . 'addLeaveBalance';

            if ($isHtmx) {
                echo alert($alertType, $message);

                // Refresh the page (standard pattern used in your other HTMX modals)
                echo '<script>
                    setTimeout(() => {
                        window.location.href = "' . $redirectUrl . '";
                    }, 1100);
                </script>';

                exit();
            }

            // Non-HTMX fallback
            return redirect()
                ->to($redirectUrl)
                ->with($alertType === 'warning' ? 'error' : 'message', $message);

        } catch (\Exception $e) {
            $message = 'Import failed: ' . $e->getMessage();

            if ($isHtmx) {
                echo alert('danger', $message);
                exit();
            }

            return redirect()
                ->to($this->adminLink . 'addLeaveBalance')
                ->with('error', $message);
        }
    }

    //  Convert Excel serial date if needed 
    public function excelDateToPhp($value) {
        if (is_numeric($value) && (int)$value > 0) {
            // Excel epoch starts 1899-12-30
            $unixTimestamp = ((int)$value - 25569) * 86400;
            return date('Y-m-d', $unixTimestamp);
        }
        return $value;
    }


    /**
     * Download Excel template for employees WITHOUT leave balance
     * Columns: Full name | Employee code | Hire date | Current balance (blank)
     *
     * @return void
     */
    public function downloadLeaveImportFormat()
    {
        if (!auth()->user()->can('employees.edit')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // 1. Get employees that currently have NO leave balance record
        $employeesWithoutBalance = $this->leaveBalanceModel->getEmployeesWithoutBalance();

        // 2. Prepare data
        $rows = [];
        foreach ($employeesWithoutBalance as $emp) {
            $employeeId = is_object($emp) ? $emp->id : ($emp['id'] ?? null);
            if (!$employeeId) {
                continue;
            }

            $employee = $this->employeesModel->find($employeeId);
            if (!$employee) {
                continue;
            }

            // Full name
            $user = $this->userModel->find($employee->user_id ?? null);
            $fullName = $user
                ? trim((mb_strtoupper($user->first_name) ?? '') . ' ' . (mb_strtoupper($user->last_name) ?? ''))
                : 'N/A';

            // Hire date
            $hireDate = $employee->hire_date ?? '';

            $rows[] = [
                'Full name'       => $fullName,
                'Employee code'   => $employee->employee_code ?? '',
                'Hire date'       => $hireDate,
                'Current balance' => '',          // user will fill this
            ];
        }

        // 3. Create Excel file
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Leave Balance Import');

        // Headers (without Position)
        $headers = ['Full name', 'Employee code', 'Hire date', 'Current balance'];
        $col     = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        // Style header row
        $headerStyle = $sheet->getStyle('A1:D1');
        $headerStyle->getFont()->setBold(true);
        $headerStyle->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $headerStyle->getFill()->setFillType(Fill::FILL_SOLID);
        $headerStyle->getFill()->getStartColor()->setARGB('FF4F81BD');
        $headerStyle->getFont()->getColor()->setARGB('FFFFFFFF');

        // Fill data rows
        $rowNum = 2;
        foreach ($rows as $rowData) {
            $sheet->setCellValue('A' . $rowNum, $rowData['Full name']);
            $sheet->setCellValue('B' . $rowNum, $rowData['Employee code']);
            $sheet->setCellValue('C' . $rowNum, $rowData['Hire date']);
            $sheet->setCellValue('D' . $rowNum, $rowData['Current balance']);
            $rowNum++;
        }

        // Auto-size columns
        foreach (range('A', 'D') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Freeze header
        $sheet->freezePane('A2');

        // Download
        $fileName = 'leave_balance_import_' . date('Y-m-d_H-i-s') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }


    /**
     * Get annual leave specific data for an employee
     *
     * @param object $employee Employee object
     * @return array Annual leave data
     */
    protected function getAnnualLeaveData($employee): array
    {
        $leaveType = null;
        $currentBalance = 0;
        
        // Fetch annual leave specifics for warning
        $annualLeaveType = $this->leaveTypeModel->getAnnualLeaveType();
        if ($annualLeaveType && property_exists($annualLeaveType, 'renewed_date') && $annualLeaveType->renewed_date > 0) {
            $leaveType = $annualLeaveType;
            $annualBalance = $this->leaveBalanceModel->getLatestAnnualBalanceForEmployee($employee->id, $annualLeaveType->id);
            if ($annualBalance && property_exists($annualBalance, 'current_balance')) {
                $currentBalance = (float) $annualBalance->current_balance;
            }
        }

        return [
            'leaveType' => $leaveType,
            'currentBalance' => $currentBalance,
        ];
    }

    /**
     * Get leave type names for a collection of leaves
     *
     * @param array $leave Array of leave records
     * @return array Leave type names indexed by leave ID
     */
    protected function getLeaveTypeNames($leave): array
    {
        $leaveTypeNames = [];
    
        foreach ($leave as $leaveItem) {
            $leaveTypeItem = $this->leaveTypeModel->find($leaveItem->leave_type_id);
            $leaveTypeNames[$leaveItem->id] = $leaveTypeItem ? $leaveTypeItem->name : 'Unknown';
        }
    
        return $leaveTypeNames;
    }


    /**
     * Get request counts for an employee
     *
     * @param int $employeeId Employee ID
     * @return array Request count data
     */
    protected function getRequestCounts($employeeId): array
    {
        $totalPendingRequest = $this->leavesModel->countPendingRequestsForEmployee($employeeId);
        $totalRequest = $this->leavesModel->countRequestsForEmployee(
            $employeeId,
            [LeaveConstants::STATUS_PENDING, LeaveConstants::STATUS_APPROVED]
        );
        
        return [
            'totalPendingRequest' => $totalPendingRequest,
            'totalRequest' => $totalRequest,
        ];
    }

    /**
     * Display the "new leave" form
     * 
     * This method presents the form for creating a new leave request.
     * It initializes a new Leave entity and loads the necessary
     * form helpers and Rich Text Editor for detailed leave descriptions.
     *
     * @return \CodeIgniter\HTTP\Response
     */
    public function create()
    {
        if (! auth()->user()->can(LeaveConstants::PERMISSION_CREATE)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $leave = new Leave();
        $this->getHugeRTE();
        helper('form');

        $view = $this->viewPrefix . 'leaves/form';
        $data = [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
        ];
        return $this->render($view,$data);
    }

    /**
     * Display the leave approval request form
     * 
     * This method shows a form for requesting approval for a specific leave.
     * It retrieves the leave by its hash ID and prepares the form with
     * existing leave data for review and submission.
     *
     * @param string $hash_id The hash ID of the leave
     * @return \CodeIgniter\HTTP\Response
     */
    public function requestApprovalForm($hash_id)
    {
        $leave = $this->leavesModel->getLeaveByHashId($hash_id);

        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        helper('form');

        $view = $this->viewPrefix . 'leaves/_request_approval';

        $data = [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
            'returnTo' => $this->request->getGet('return'),
        ];
        return $this->render($view,$data);
    }


    /**
     * Display the leave request form for an employee
     * 
     * This method presents the form for an employee to request leave.
     * It retrieves and displays employee details, current leave balance,
     * supervisor information, and available leave types for selection.
     *
     * @param string $hash_id The hash ID of the employee
     * @return \CodeIgniter\HTTP\Response
     */
    public function requestLeave($hash_id)
    {
    $userId = auth()->user()->id;
    $employee = $this->employeesModel->getEmployeeByPersonHashID($hash_id);

    if (!$employee) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
    }

    $user = $this->userModel->find($userId);
    $fullName = $user ? trim($user->first_name . ' ' . $user->last_name) : '';

    $leaveTypes = $this->leaveTypeModel->findAll();

    $departmentsModel = new DepartmentsModel();

    $departmentHeadFullname = 'N/B';
    $departmentHeadEmployeeIdNumber = '';   

    // Check if this employee IS a department head
    $ownDepartment = $departmentsModel->getDepartmentByHeadEmployeeId($employee->id);

    if ($ownDepartment) {
        // Employee is a department head → approver = their supervisor
        $supervisorInfo = $this->getSupervisorInfo($employee);
        
        $departmentHeadFullname = $supervisorInfo['fullname'] ?? 'N/B';
        $departmentHeadEmployeeIdNumber = $supervisorInfo['employee_id_number'] ?? ''; // Make sure this is returned

    } else {
        // Regular employee → approver = department head
        if ($employee->department_id) {
            $department = $departmentsModel->getDepartmentById($employee->department_id);

            if ($department && $department->employee_id) {
                $headEmployee = $this->employeesModel->getEmployeeById($department->employee_id);

                if ($headEmployee && $headEmployee->user_id) {
                    $headUser = $this->userModel->find($headEmployee->user_id);

                    if ($headUser) {
                        $departmentHeadFullname = trim($headUser->first_name . ' ' . $headUser->last_name);
                        $departmentHeadEmployeeIdNumber = $headEmployee->user_id ?? '';

                        // Set supervisor_id for the form (approver)
                        $employee->supervisor_id = $headEmployee->id;
                    }
                }
            }
        }

        // Fallback: use direct supervisor if no department head
        if ($departmentHeadFullname === 'N/B') {
            $supervisorInfo = $this->getSupervisorInfo($employee);
            $departmentHeadFullname = $supervisorInfo['fullname'] ?? 'N/B';
            $departmentHeadEmployeeIdNumber = $supervisorInfo['employee_id_number'] ?? '';
        }
    }

        $morningLeave   = $this->leaveTypeModel->getAnnualLeaveTypeByCode(LeaveConstants::TYPE_CODE_MORNING);
        $marriageLeave  = $this->leaveTypeModel->getAnnualLeaveTypeByCode(LeaveConstants::TYPE_CODE_MARRIAGE);
        $leaveBalance   = $this->leaveBalanceModel->getLatestBalanceForEmployee($employee->id);

        $annualLeaveType   = $this->leaveTypeModel->getAnnualLeaveTypeByCode(LeaveConstants::TYPE_CODE_ANNUAL);
        $showRenewalButton = false;
        if ($annualLeaveType && $leaveBalance) {
            $showRenewalButton = $this->leavesModel->checkRenewalEligibility(
                $employee->id,
                $leaveBalance,
                $annualLeaveType
            );
        }
        $holidays     = $this->holidaysModel->findAll();
        $holidayDates = array_map(fn($h) => $h->date, $holidays);
        $workSettings     = $this->workSettingsModel->getWorkSettings();
        $workingDays  = $this->workSettingsModel->getWorkingDaysArray();
        $halfDaySettings  = $workSettings && $workSettings->half_day_settings
                    ? json_decode($workSettings->half_day_settings, true)
                    : [];

        helper('form');

        $data = [
            'employee'               => $employee,
            'leaveBalance'           => $leaveBalance ? $leaveBalance->current_balance : 0,
            'fullName'               => $fullName,
            'leaveBalanceStatus'     => $leaveBalance,
            'showRenewalButton'      => $showRenewalButton,
            'annualLeaveTypeId'      => $annualLeaveType ? $annualLeaveType->id : null,
            'morningLeave'           => $morningLeave,
            'marriageLeave'          => $marriageLeave,
            'workingDays'            => $workingDays,
            'holidayDates'           => $holidayDates,
            'halfDaySettings'        => $halfDaySettings,
            'departmentHeadFullname' => $departmentHeadFullname,
            'departmentHeadFullnameEmployeeIdNumber' => $departmentHeadEmployeeIdNumber,
            'leaveTypes'             => $leaveTypes,
            'adminLink'              => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'leaves/_request_leave';

        return $this->render($view, $data);
    }

    /**
     * Get supervisor information for an employee
     *
     * @param object $employee Employee object
     * @return array Supervisor information
     */
    protected function getSupervisorInfo($employee): array
    {
        if($employee->supervisor_id == null) {
            return ['fullname' => 'N/B'];
        }

        $userSupervisor = $this->userModel->getSupervisorById($employee->supervisor_id);
        return [
            'fullname' => $userSupervisor ? $userSupervisor->first_name . ' ' . $userSupervisor->last_name : 'N/B',
            'employee_id_number' => $userSupervisor->id ?? ''
        ];
    }

    /**
     * Display the leave renewal request form
     * 
     * This method shows a form for requesting leave balance renewal.
     * It retrieves the employee's current leave balance for display
     * and provides options for submitting a renewal request.
     *
     * @param string $hash_id The hash ID of the employee
     * @return \CodeIgniter\HTTP\Response
     */
    public function requestRenewal($hash_id)
    {
        $employee = $this->employeesModel->getEmployeeByPersonHashID($hash_id);
        
        if (!$employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }

        $leaveBalance = $this->leaveBalanceModel->getLatestBalanceForEmployee($employee->id);

        helper('form');

        $data = [
            'adminLink' => $this->adminLink,
            'leaveBalance' => $leaveBalance,
            'employee' => $employee,
        ];

        $view = $this->viewPrefix . 'leaves/_request_renewal';

        return $this->render($view,$data);
    }

    /**
     * Process leave balance renewal request submission
     * 
     * This method handles the submission of a leave balance renewal request.
     * It updates the status of the specified leave balance to pending.
     * and triggers the approval workflow for the renewal.
     *
     * @param string $hash_id The hash ID of the leave balance
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function requestRenewalBalance($hash_id)
    {
        $leaveBalance = $this->leaveBalanceModel->getBalanceByHashId($hash_id);

        if (!$leaveBalance) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveBalanceNotFound'));
        }

        $this->leaveBalanceService->submitBalanceRenewal($hash_id);

        return redirect()->to($this->adminLink)->with('message', 'Leave balance status updated to pending.');
    }

    /**
     * Check if employee is eligible for leave renewal
     * 
     * This method determines if an employee meets all criteria for
     * leave renewal eligibility. It evaluates current balance,
     * usage history, renewal month, and pending requests status.
     * Note: This logic is now moved to the LeavesModel.
     *
     * @param int $employeeId Employee ID
     * @param object $leaveBalance Leave balance object
     * @param object $annualLeaveType Annual leave type object
     * @return bool True if eligible, false otherwise
     * @deprecated This method is now handled in LeavesModel::checkRenewalEligibility()
     */
    private function checkRenewalEligibility($employeeId, $leaveBalance, $annualLeaveType)
    {
        // Method moved to LeavesModel - kept for backward compatibility
        return $this->leavesModel->checkRenewalEligibility($employeeId, $leaveBalance, $annualLeaveType);
    }

    /**
     * Process leave request submission (HTMX + regular form fallback)
     *
     * @param string $hash_id The hash ID of the employee requesting leave
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function requestApproval($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $userId = auth()->user()->id;
        $employee = $this->employeesModel->getEmployeeByPersonHashID($hash_id);

        if (!$employee) {
            if ($isHtmx) {
                echo alert('danger', lang('Hr.employeeNotFound'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }

        $leaveBalance = $this->leaveBalanceModel->getLatestBalanceForEmployee($employee->id);
        $user = $this->userModel->find($userId);
        $leaveTypeId = $this->request->getPost('leave_type');
        $askedDays = $this->request->getPost('days_needed');

        $leaveType = $this->leaveTypeModel->find($leaveTypeId);

        $employeeUser = $this->userModel->find($employee->user_id);
        $employeeName = $employeeUser
            ? trim(($employeeUser->first_name ?? '') . ' ' . ($employeeUser->last_name ?? ''))
            : 'N/A';

        $leaveTypeDisplayName = $leaveType->name ?? 'Leave';

        // Prepare leave data
        $leaveData = [
            'hash_id'          => $this->leavesModel->generateUniqueHashId(),
            'employee_id'      => $employee->id,
            'leave_type_id'    => $leaveTypeId,
            'days_needed'      => $askedDays,
            'start_date'       => $this->request->getPost('start_date'),
            'end_date'         => $this->request->getPost('end_date'),
            'return_date'      => $this->request->getPost('return_date'),
            'phone_number'     => $this->request->getPost('phone_number'),
            'city'             => $this->request->getPost('city'),
            'reason'           => $this->request->getPost('reason'),
            'kebele_wereda'    => $this->request->getPost('kebele_wereda'),
            'house_number'     => $this->request->getPost('house_number'),
            'status'           => LeaveConstants::STATUS_DRAFT,
            'approver_id'      => $this->request->getPost('approver_employee_number'),
            'updated_by'       => $userId,
        ];

        if (!$this->leavesModel->insertLeave($leaveData)) {
            if ($isHtmx) {
                echo alert('danger', lang('Hr.leaveRequestFailed'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveRequestFailed'));
        }

        $leaveId = $this->leavesModel->getInsertID();

        // Determine if special leave type
        $leaveTypeName = strtolower($leaveType->name ?? '');
        //$specialLeaves = ['sick leave', 'court leave', 'exam leave'];
       // $isSpecial = in_array($leaveTypeName, $specialLeaves);

        /**  if ($isSpecial) {
         *      $result = $this->handleSpecialLeaveDocuments($leaveId, $leaveTypeName, $employeeName, $leaveTypeDisplayName);

         *    if (!$result['success']) {
         *       // Rollback
         *         $this->leavesModel->delete($leaveId);

         *          if ($isHtmx) {
         *              echo alert('danger', $result['message']);
         *              exit();
         *          }
         *          return redirect()->to($this->adminLink)->with('error', $result['message']);
         *      }
         *  } 
        */

        // SUCCESS
        if ($isHtmx) {
            echo alert('primary', lang('Hr.leaveRequestSaveToDraft'));

            $this->recordLeaveActivity($leaveId, LeaveConstants::ACTIVITY_CREATED, null, LeaveConstants::STATUS_DRAFT);

            echo '<script>
                setTimeout(() => {
                    window.location.href = "' . $this->adminLink . '";
                }, 1100);
            </script>';

            exit(); // Important – stop output here for HTMX
        }

        $this->recordLeaveActivity($leaveId, LeaveConstants::ACTIVITY_CREATED, null, LeaveConstants::STATUS_DRAFT);

        // Regular (non-HTMX) fallback
        return redirect()->to($this->adminLink)->with('message', lang('Hr.leaveRequestSaveToDraft'));
    }


    /**
     * Display the leave plan creation form
     * 
     * This method shows the form for creating leave plans for employees
     * under the current user's supervision. It includes employees with
     * positive leave balances and their current balance information.
     *
     * @return \CodeIgniter\HTTP\Response
     */
    public function createPlan() {
        if (! auth()->user()->can(LeaveConstants::PERMISSION_CREATE)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $user = auth()->user();
        $userId = $user->id;

        // Fetch current employee's details
        $employee = $this->employeesModel->getEmployeeWithUserDetails($userId);

        if (!$employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }

        // Fetch employees under supervision
        $employeesUnder = $this->employeesModel->getEmployeesUnderSupervision($userId);

        // Always start with underlings (even if empty)
        $employeesToPlan = $employeesUnder;

        // Check if current employee has a leave balance > 0 and add them if so
        $latestBalanceCurrent = $this->leaveBalanceModel->getLatestBalanceForEmployee($employee->id);
        if ($latestBalanceCurrent && (float) $latestBalanceCurrent->current_balance > 0) {
            $employeesToPlan[] = $employee;
        }

        // Fetch the latest balance for each employee in the plan list
        $allBalances = [];
        foreach ($employeesToPlan as $emp) {
            if (!isset($emp->user)) {
                $emp->user = (object) [
                    'first_name' => $emp->user_first_name,
                    'last_name' => $emp->user_last_name
                ];
                unset($emp->user_first_name, $emp->user_last_name);
            }
            $latestBalance = $this->leaveBalanceModel->getLatestBalanceForEmployee($emp->id);
            
            $allBalances[$emp->id] = $latestBalance;
            
            $emp->balance = $latestBalance ? (float) $latestBalance->current_balance : 0;
        }

        helper('form');

        $data = [
            'employeesToPlan' => $employeesToPlan,
            'balances' => $allBalances,
            'adminLink' => $this->adminLink,
        ];

        $view =  $this->viewPrefix . 'leaves/_create_plan';

        return $this->render($view,$data);
    }

    /**
     * Display detailed information about a specific leave
     * 
     * This method shows a leave request summary and the actions available
     * to the current viewer in the quick-view modal.
     *
     * @param string $hash_id The hash ID of the leave
     * @return \CodeIgniter\HTTP\Response
     */
    public function showLeave($hash_id)
    {
        $leave = $this->leavesModel->getLeaveByHashId($hash_id);
        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        $leaveType = $this->leaveTypeModel->find($leave->leave_type_id);
        $employee = $this->employeesModel->getEmployeeById($leave->employee_id);

        // Legacy rows can reference a deleted employee. Keep the quick view
        // usable instead of redirecting (which breaks the modal request).
        $user = $employee ? $this->userModel->find($employee->user_id) : null;

        $employeeName = $user ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) : '';
        $approver = $this->userModel->getUserFullName($leave->approver_id);
        $viewerContext = $this->getLeaveViewerContext($leave);

        $departmentHeadName = null;
        if ($employee && ! empty($employee->department_id)) {
            $deptRecord = $this->departmentsModel->getDepartmentById($employee->department_id);
            if ($deptRecord && ! empty($deptRecord->employee_id)) {
                $headEmp = $this->employeesModel->getEmployeeById($deptRecord->employee_id);
                if ($headEmp && ! empty($headEmp->user_id)) {
                    $headUser = $this->userModel->find($headEmp->user_id);
                    if ($headUser) {
                        $departmentHeadName = trim(($headUser->first_name ?? '') . ' ' . ($headUser->last_name ?? ''));
                    }
                }
            }
        }

        $supervisorName = null;
        if ($employee && ! empty($employee->supervisor_id)) {
            $supUser = $this->userModel->find($employee->supervisor_id);
            if ($supUser) {
                $supervisorName = trim(($supUser->first_name ?? '') . ' ' . ($supUser->last_name ?? ''));
            }
        }

        $activities = $this->leaveActivitiesModel->getForLeave((int) $leave->id);

        helper('form');

        $view =  $this->viewPrefix . 'leaves/_show_leave';

        $data = [
            'leave' => $leave,
            'leaveType' => $leaveType,
            'employee' => $employee,
            'employeeName' => $employeeName,
            'departmentHeadName' => $departmentHeadName,
            'supervisorName' => $supervisorName,
            'approver' => $approver,
            'activities' => $activities,
            'adminLink' => $this->adminLink,
        ] + $viewerContext;
        return $this->render($view,$data);
    }

    /**
     * Display the full show page for a single leave request
     *
     * A standalone page (as opposed to the quick-view modal) that presents
     * the complete request: identity header, progress stepper, details,
     * people involved, past requests and the activity audit trail. Contextual
     * action buttons are rendered based on the viewer's relationship to
     * the request (own draft, designated approver, privileged roles).
     *
     * @param string $hash_id The hash ID of the leave
     * @return \CodeIgniter\HTTP\Response
     */
    public function viewLeave($hash_id)
    {
        $leave = $this->leavesModel->getLeaveByHashId($hash_id);
        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        $leaveType = $this->leaveTypeModel->find($leave->leave_type_id);
        $employee  = $this->employeesModel->getEmployeeById($leave->employee_id);

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }

        $user        = $this->userModel->find($employee->user_id);
        $employeeName = $user ? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) : 'N/A';
        $approver    = $this->userModel->getUserFullName($leave->approver_id);

        $department   = $employee->department_id
            ? $this->departmentsModel->getDepartmentById($employee->department_id)
            : null;
        $leaveBalance = $this->leaveBalanceModel->getLatestBalanceForEmployeeAndType(
            $employee->id,
            $leave->leave_type_id
        );

        $departmentHeadName = null;
        if (! empty($employee->department_id)) {
            $deptRecord = $this->departmentsModel->getDepartmentById($employee->department_id);
            if ($deptRecord && ! empty($deptRecord->employee_id)) {
                $headEmp = $this->employeesModel->getEmployeeById($deptRecord->employee_id);
                if ($headEmp && ! empty($headEmp->user_id)) {
                    $headUser = $this->userModel->find($headEmp->user_id);
                    if ($headUser) {
                        $departmentHeadName = trim(($headUser->first_name ?? '') . ' ' . ($headUser->last_name ?? ''));
                    }
                }
            }
        }

        $supervisorName = null;
        if (! empty($employee->supervisor_id)) {
            $supUser = $this->userModel->find($employee->supervisor_id);
            if ($supUser) {
                $supervisorName = trim(($supUser->first_name ?? '') . ' ' . ($supUser->last_name ?? ''));
            }
        }

        $viewerContext = $this->getLeaveViewerContext($leave);

        // Activity audit trail
        $activities = $this->leaveActivitiesModel->getForLeave((int) $leave->id);
        $pastRequests = $this->leavesModel->getPastRequestsForEmployee(
            (int) $employee->id,
            (int) $leave->id,
            $leave->created_at ?? null
        );

        helper('form');

        $view = $this->viewPrefix . 'leaves/leave_show';

        $data = [
            'leave'          => $leave,
            'leaveType'      => $leaveType,
            'employee'       => $employee,
            'employeeName'   => $employeeName,
            'department'     => $department,
            'departmentHeadName' => $departmentHeadName,
            'supervisorName' => $supervisorName,
            'approver'       => $approver,
            'leaveBalance'   => $leaveBalance,
            'activities'     => $activities,
            'pastRequests'   => $pastRequests,
            'adminLink'      => $this->adminLink,
        ] + $viewerContext;

        return $this->render($view, $data);
    }

    /**
     * Display the leave approval form
     * 
     * This method shows a form for approving or rejecting a leave request.
     * It's typically accessed by supervisors or HR managers who have
     * the authority to approve leave requests.
     *
     * @param string $hash_id The hash ID of the leave
     * @return \CodeIgniter\HTTP\Response
     */
    public function approvalForm($hash_id)
    {
        $leave = $this->leavesModel->getLeaveByHashId($hash_id);

        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        $viewerContext = $this->getLeaveViewerContext($leave);
        if (! $viewerContext['canApproveReject']) {
            if ($this->request->hasHeader('HX-Request')) {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        helper('form');

        $data = [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
            'returnTo' => $this->request->getGet('return'),
        ];

        $view = $this->viewPrefix . 'leaves/_approval';

        return $this->render($view,$data);
    }

    /**
     * Display the "back to draft" form for a leave
     * 
     * This method shows a form for reverting a leave request back to
     * draft status. This is useful when a leave request needs corrections
     * before being submitted for approval.
     *
     * @param string $hash_id The hash ID of the leave
     * @return \CodeIgniter\HTTP\Response
     */
    public function backToDraftForm($hash_id)
    {
        $leave = $this->leavesModel->getLeaveByHashId($hash_id);

        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        $viewerContext = $this->getLeaveViewerContext($leave);
        if (! $viewerContext['canBackToDraft']) {
            if ($this->request->hasHeader('HX-Request')) {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        helper('form');

        $data = [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
            'returnTo' => $this->request->getGet('return'),
        ];

        $view = $this->viewPrefix . 'leaves/_back_to_draft';

        return $this->render($view,$data);
    }

    /**
     * Submit a leave request for approval
     * 
     * This method changes the status of a leave from draft to pending,
     * indicating that it's ready for supervisor approval. It updates
     * the submission timestamp and triggers the approval workflow.
     *
     * @param string $hash_id The hash ID of the leave
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function requestApprovalLeave($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $leave = $this->leavesModel->getLeaveByHashId($hash_id);

        if (!$leave) {
            if ($isHtmx) {
                echo alert('danger', lang('Hr.leaveNotFound'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        // Submit the leave request through the workflow service.
        $updated = $this->leaveService->submit($leave, (int) auth()->user()->id);

        if ($updated) {
            $redirectUrl = $this->showRedirectUrl($hash_id);

            if ($isHtmx) {
                echo alert('primary', lang('Hr.leaveRequestSubmitted'));

                echo '<script>
                    setTimeout(() => {
                        window.location.href = "' . $redirectUrl . '";
                    }, 1100);
                </script>';

                exit(); // Important – stop output here for HTMX
            }
            return redirect()->to($redirectUrl)->with('message', lang('Hr.leaveRequestSubmitted'));
        } else {
            if ($isHtmx) {
                echo alert('danger', lang('Hr.leaveRequestFailed'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveRequestFailed'));
        }
    }

    /**
     * Display all leaves with comprehensive analytics
     * 
     * This method shows a dashboard view of all leave requests with
     * filtering options, charts, and statistics. It includes data
     * visualization for leave types, monthly trends, and departmental
     * analysis.
     *
     * @return \CodeIgniter\HTTP\Response
     */
    public function showAll()
    {
        if (! auth()->user()->can(LeaveConstants::PERMISSION_CREATE)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        // Fetch all leaves for pending and approved statuses
        $leaves = $this->leavesModel->getLeavesByStatuses([
            LeaveConstants::STATUS_APPROVED,
            LeaveConstants::STATUS_PENDING,
        ]);
        
        // Fetch active leave plans and their dates
        $plan = $this->leavePlanModel->findAll();
        $planDates = $this->leavePlanDateModel->findAll(); 
        
        // Fetch approved leaves for chart
        $leavesForChart = $this->leavesModel->getApprovedLeaves();
    
        // Fetch all leave types
        $leaveTypes = $this->leaveTypeModel->findAll();
        $leaveTypesMap = [];
        foreach ($leaveTypes as $type) {
            $leaveTypesMap[$type->id] = $type->name;
        }
        
        // Compute leave counts per type for pending + approved (with join)
        $leaveCounts = $this->leavesModel->getLeaveCountsByType([
            LeaveConstants::STATUS_APPROVED,
            LeaveConstants::STATUS_PENDING,
        ]);
        
        // For chart: Compute leave counts only for approved
        $chartCounts = $this->leavesModel->getLeaveCountsByType([LeaveConstants::STATUS_APPROVED]);
        $leaveCountsForChart = [];
        foreach ($chartCounts as $count) {
            $leaveCountsForChart[$count->name] = (int)$count->count;
        }
        
        // Fetch all employees
        $employees = $this->employeesModel->findAll();
        $employeesMap = [];
        $departmentsMap = [];
        foreach ($employees as $employee) {
            $employeesMap[$employee->id] = $employee->first_name . ' ' . $employee->last_name;
            $departmentsMap[$employee->id] = $employee->department_id ?? null;
        }

        // Fetch all departments
        $departments = $this->departmentsModel->findAll();
        $departmentsMapById = [];
        foreach ($departments as $department) {
            $departmentsMapById[$department->id] = $department->name;
        }

        // Map employee department IDs to department names
        foreach ($departmentsMap as $employeeId => $departmentId) {
            $departmentsMap[$employeeId] = $departmentId ? ($departmentsMapById[$departmentId] ?? 'N/A') : 'N/A';
        }

        // Compute monthly leave requests for bar chart (past 12 months)
        $monthlyCounts = $this->leavesModel->getMonthlyLeaveCounts();

        helper('form');

        $view =  $this->viewPrefix . 'leaves/show';

        $data =  [
            'leaves' => $leaves,
            'leaveTypes' => $leaveTypesMap,
            'leavesForChart' => $leavesForChart,
            'plan' => $plan,
            'planDates' => $planDates,
            'leaveCounts' => $leaveCounts,
            'leaveCountsForChart' => $leaveCountsForChart,
            'employees' => $employeesMap,
            'departments' => $departmentsMapById,
            'departmentsMap' => $departmentsMap,
            'monthlyCounts' => $monthlyCounts,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view,$data);
    }

    /**
     * Display the leave rejection form
     * 
     * This method shows a form for rejecting a leave request with
     * an optional comment field to provide reasons for rejection.
     * It's used by approvers to decline leave requests.
     *
     * @param string $hash_id The hash ID of the leave
     * @return \CodeIgniter\HTTP\Response
     */
    public function rejectedForm($hash_id)
    {
        $leave = $this->leavesModel->getLeaveByHashId($hash_id);

        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        $viewerContext = $this->getLeaveViewerContext($leave);
        if (! $viewerContext['canApproveReject']) {
            if ($this->request->hasHeader('HX-Request')) {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        helper('form');

        $view =  $this->viewPrefix . 'leaves/_reject';

        $data = [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
            'returnTo' => $this->request->getGet('return'),
        ];

        return $this->render($view,$data);
    }

    /**
     * Display the leave editing form
     *
     * This method shows a form for editing an existing leave request.
     * It pre-fills the form with current leave data and includes
     * employee information, department head / supervisor details, and attached documents.
     *
     * @param string $hash_id The hash ID of the leave
     * @return \CodeIgniter\HTTP\Response
     */
    public function editLeave($hash_id)
    {
        // Fetch the leave record by hash_id
        $leave = $this->leavesModel->getLeaveByHashId($hash_id);
        if (!$leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }
    
        // Fetch the authenticated user
        $userId   = auth()->user()->id;
        $user     = $this->userModel->find($userId);
        $fullName = $user->first_name . ' ' . $user->last_name;
    
        // Fetch the employee associated with the leave
        $employee = $this->employeesModel->getEmployeeById($leave->employee_id);
        if (!$employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }
    
        // ── Determine approver (mirrors requestLeave logic) ──────────────────────
        $departmentsModel = new DepartmentsModel();
        $departmentHeadFullname = 'N/B';
        $departmentHeadEmployeeIdNumber = ''; 
    
        // Check if this employee IS a department head
        $ownDepartment = $departmentsModel->getDepartmentByHeadEmployeeId($employee->id);
    
        if ($ownDepartment) {
            // Employee is a department head — their approver is their supervisor
            $supervisorInfo         = $this->getSupervisorInfo($employee);
            $departmentHeadFullname = $supervisorInfo['fullname'] ?? 'N/B';
            $departmentHeadEmployeeIdNumber = $supervisorInfo['employee_id_number'] ?? ''; // Make sure this is returned

    
            // supervisor_id is already set on the employee object; no change needed
        } else {
            // Regular employee — use their department head as approver
            if ($employee->department_id) {
                $department = $departmentsModel->getDepartmentById($employee->department_id);
    
                if ($department && $department->employee_id) {
                    $headEmployee = $this->employeesModel->getEmployeeById($department->employee_id);
                    if ($headEmployee && $headEmployee->user_id) {
                        $headUser = $this->userModel->find($headEmployee->user_id);
                        if ($headUser) {
                            $departmentHeadFullname = trim($headUser->first_name . ' ' . $headUser->last_name);
                            $departmentHeadEmployeeIdNumber = $headEmployee->user_id ?? '';

                            // Point the approver to the dept head's employee ID
                            $employee->supervisor_id = $headEmployee->id;
                        }
                    }
                }
            }
    
            // Fallback to direct supervisor if no department head found
            if ($departmentHeadFullname === 'N/B') {
                $supervisorInfo         = $this->getSupervisorInfo($employee);
                $departmentHeadFullname = $supervisorInfo['fullname'] ?? 'N/B';
                $departmentHeadEmployeeIdNumber = $supervisorInfo['employee_id_number'] ?? '';

            }
        }
        // ─────────────────────────────────────────────────────────────────────────
    
        // Fetch leave balance
        $leaveBalance = $this->leaveBalanceModel->getLatestBalanceForEmployee($employee->id);
    
        // Fetch all leave types
        $leaveTypes = $this->leaveTypeModel->findAll();
    
        $documents = $this->documentsModel->getDocumentsForLeave($leave->id);
    
        $holidays     = $this->holidaysModel->findAll();
        $holidayDates = array_map(fn($h) => $h->date, $holidays);
        $workingDays  = $this->workSettingsModel->getWorkingDaysArray();
        $workSettings = $this->workSettingsModel->getWorkSettings();
        $halfDaySettings = $workSettings && $workSettings->half_day_settings
            ? json_decode($workSettings->half_day_settings, true)
            : [];
    
        helper('form');
    
        $view = $this->viewPrefix . 'leaves/_edit_Leave';
    
        $data = [
            'employee'               => $employee,
            'leaveBalance'           => $leaveBalance ? $leaveBalance->current_balance : 0,
            'fullName'               => $fullName,
            'leave'                  => $leave,
            'workingDays'            => $workingDays,
            'holidayDates'           => $holidayDates,
            'halfDaySettings'        => $halfDaySettings,
            'departmentHeadFullname' => $departmentHeadFullname, 
            'departmentHeadFullnameEmployeeIdNumber' => $departmentHeadEmployeeIdNumber,
            'leaveTypes'             => $leaveTypes,
            'documents'              => $documents,
            'adminLink'              => $this->adminLink,
            'returnTo'               => $this->request->getGet('return'),
        ];
    
        return $this->render($view, $data);
    }

    /**
     * Delete a document associated with a leave
     * 
     * This method handles the soft deletion of a document attached to
     * a leave request. It marks the document as deleted without
     * permanently removing it from the database.
     *
     * @param int $document_id The ID of the document to delete
     * @return \CodeIgniter\HTTP\Response JSON response
     */
    public function deleteDocument($document_id)
    {
        $document = $this->documentsModel->find($document_id);

        if (!$document) {
            return $this->response->setJSON(['success' => false, 'message' => 'Document not found']);
        }

        // Soft delete: set a 'deleted_at' timestamp
        $updated = $this->documentsModel->softDeleteDocument($document_id);

        if (!$updated) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete document']);
        }

        return $this->response->setJSON(['success' => true]);
    }

    /**
     * Process leave request editing submission
     * 
     * This method handles the submission of edited leave request data.
     * It updates the leave record without any document requirements.
     *
     * @param string $hash_id The hash ID of the leave
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function editRequest($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $userId = auth()->user()->id;

        $leave = $this->leavesModel->getLeaveByHashId($hash_id);
        if (!$leave) {
            if ($isHtmx) {
                echo alert('danger', lang('Hr.leaveNotFound'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        $employee = $this->employeesModel->getEmployeeById($leave->employee_id);
        if (!$employee) {
            if ($isHtmx) {
                echo alert('danger', lang('Hr.employeeNotFound'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }

        $leaveTypeId          = $this->request->getPost('leave_type');
        $askedDays            = $this->request->getPost('days_needed');
        $leaveType            = $this->leaveTypeModel->find($leaveTypeId);
        $leaveTypeDisplayName = $leaveType->name ?? 'Leave';

        $employeeUser = $this->userModel->find($employee->user_id);
        $employeeName = $employeeUser
            ? trim(($employeeUser->first_name ?? '') . ' ' . ($employeeUser->last_name ?? ''))
            : 'N/A';

        $leaveData = [
            'employee_id'   => $employee->id,
            'leave_type_id' => $leaveTypeId,
            'days_needed'   => $askedDays,
            'start_date'    => $this->request->getPost('start_date'),
            'end_date'      => $this->request->getPost('end_date'),
            'return_date'   => $this->request->getPost('return_date'),
            'phone_number'  => $this->request->getPost('phone_number'),
            'city'          => $this->request->getPost('city'),
            'reason'        => $this->request->getPost('reason'),
            'kebele_wereda' => $this->request->getPost('kebele_wereda'),
            'house_number'  => $this->request->getPost('house_number'),
            'status'        => LeaveConstants::STATUS_DRAFT,
            'approver_id'   => $this->request->getPost('approver_employee_number'),
            'updated_by'    => $userId,
        ];

        if (!$this->leavesModel->update($leave->id, $leaveData)) {
            if ($isHtmx) {
                echo alert('danger', lang('Hr.leaveRequestFailed'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveRequestFailed'));
        }

        $this->recordLeaveActivity(
            $leave,
            LeaveConstants::ACTIVITY_EDITED,
            LeaveConstants::STATUS_DRAFT,
            LeaveConstants::STATUS_DRAFT
        );

        // SUCCESS
        $redirectUrl = $this->showRedirectUrl($hash_id);

        if ($isHtmx) {
            echo alert('primary', lang('Hr.leaveRequestSaveToDraft'));

            echo '<script>
                setTimeout(() => {
                    closeModal();
                    window.location.href = "' . $redirectUrl . '";
                }, 1100);
            </script>';

            exit();
        }

        return redirect()->to($redirectUrl)->with('message', lang('Hr.leaveRequestSaveToDraft'));
    }

    /**
     * Handle special leave document upload and processing
     * 
     * This helper method manages document uploads for special leave types
     * like sick leave, court leave, and exam leave. It validates files,
     * generates document numbers, and saves document records.
     *
     * @param int $leaveId Leave ID
     * @param string $leaveTypeName Lowercase leave type name
     * @param string $employeeName Employee's full name
     * @param string $leaveTypeDisplayName Display name of leave type
     * @param array $files Uploaded files array
     * @return array Result with success status and message
     */
    private function handleSpecialLeaveDocuments($leaveId, $leaveTypeName, $employeeName, $leaveTypeDisplayName,$files = null)
    {
        if ($files === null) {
            $files = $this->request->getFiles()['documents'] ?? [];
        }

        if (empty($files)) {
            return [
                'success' => false,
                'message' => 'Supporting documents are required for this leave type.'
            ];
        }

        $allowedMimes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'image/jpeg',
            'image/png'
        ];
        $maxSize = 5 * 1024 * 1024; // 5MB

        $documentTypeMap = [
            'sick leave' => 'sick_leave',
            'court leave' => 'court_leave',
            'exam leave' => 'exam_leave',
        ];
        $prefixMap = [
            'sick leave' => 'SL/AI/',
            'court leave' => 'CL/AI/',
            'exam leave' => 'EXL/AI/',
        ];
        $documentType = $documentTypeMap[$leaveTypeName] ?? str_replace(' ', '_', $leaveTypeName);
        $prefix = $prefixMap[$leaveTypeName];

        foreach ($files as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                if (!in_array($file->getMimeType(), $allowedMimes)) {
                    return [
                        'success' => false,
                        'message' => 'Invalid file type. Only PDF, DOC, DOCX, JPG, PNG allowed.'
                    ];
                }

                if ($file->getSize() > $maxSize) {
                    return [
                        'success' => false,
                        'message' => 'File exceeds 5MB size limit.'
                    ];
                }

                $uploadResult = $this->documentsModel->uploadDocument($file, $documentType);
                
                if (!$uploadResult['success']) {
                    log_message('error', 'Failed to upload file: ' . $uploadResult['error']);
                    return [
                        'success' => false,
                        'message' => 'Failed to upload document.'
                    ];
                }

                // Generate unique document number using UUID to avoid duplication
                $documentNumber = $prefix . substr(str_replace('-', '', $this->leavesModel->generateUniqueHashId()), 0, 4);

                $documentData = [
                    'hash_id'         => $this->leavesModel->generateUniqueHashId(),
                    'title'           => $employeeName . ' - ' . $leaveTypeDisplayName,
                    'description'     => $employeeName . ' - ' . $leaveTypeDisplayName,
                    'document_type'   => $documentType,
                    'document_number' => $documentNumber,
                    'document_types'  => 'leaves',
                    'type_id'         => $leaveId,
                    'path'            => $uploadResult['path'],
                    'document_id'     => $leaveId,
                    'uploaded_at'     => date('Y-m-d H:i:s'),
                ];

                if (!$this->documentsModel->insert($documentData)) {
                    log_message('error', 'Failed to save document details: ' . json_encode($this->documentsModel->errors()));
                    return [
                        'success' => false,
                        'message' => 'Failed to save document details.'
                    ];
                }
            }
        }

        return ['success' => true, 'message' => ''];
    }

    /**
     * Display request approval form for a leave
     *
     * @param string $hash_id Leave hash ID
     * @return RedirectResponse|string
     */
    public function requestForm($hash_id)
    {
        // Check authorization
        if (!auth()->user()->can(LeaveConstants::PERMISSION_CREATE)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        // Get leave request
        $leave = $this->leavesModel->getLeaveByHashId($hash_id);

        if (!$leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        helper('form');

        $view =  $this->viewPrefix . 'leaves/_request_approval';

        $data = [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
            'returnTo' => $this->request->getGet('return'),
        ];

        return $this->render($view,$data);
    }

    /**
     * Display the Edit form for a single leave
     *
     * @param string $hashId Leave hash ID
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    {
        // Check authorization
        if (!auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        // Get leave request
        $leave = $this->leavesModel->getLeaveByHashId($hashId);

        if ($leave === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('leaves.leave')]));
        }

        // Check editing restrictions
        if (!$this->canEditLeave($leave)) {
            return redirect()->back()->with('error', 'You are not authorized to edit this request.');
        }

        $this->getHugeRTE();
        helper('form');

        $data = [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'leaves/form';
        return $this->render($view,$data);
    }

    /**
     * Create new or save an edited leave
     *
     * @return RedirectResponse
     * @throws \ReflectionException
     */
    public function save()
    {
        $leaveId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($leaveId ?: 'new');

        // Check authorization
        if (!auth()->user()->can(LeaveConstants::PERMISSION_EDIT)) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        // Process leave save
        $result = $this->saveLeave($leaveId, $currentUrl);

        if (!$result['success']) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $result['errors']);
        }

        return redirect()->to($this->adminLink . 'edit/' . $result['leave']->hash_id)
            ->with('message', lang('Bonfire.resourceSaved', [lang('leaves.leave')]));
    }

 
    /**
     * Add new leave balance for an employee (HTMX + regular form fallback)
     *
     * @param string $hashId Employee hash ID
     */
    public function addNewBalance($hashId)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        // Check authorization
        if (!auth()->user()->can(LeaveConstants::PERMISSION_CREATE)) {
            if ($isHtmx) {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Get employee
        $employee = $this->employeesModel->getEmployeeByPersonHashID($hashId);

        if (!$employee) {
            if ($isHtmx) {
                echo alert('danger', lang('Hr.employeeNotFound'));
                exit();
            }
            return redirect()
                ->back()
                ->with('error', lang('Hr.employeeNotFound'));
        }

        // Add new balance through model
        $result = $this->leaveBalanceService->addOpeningBalance(
            $employee,
            $this->request->getPost(),
            (int) auth()->user()->id
        );

        $editUrl = $this->adminLink . 'addLeaveBalance';

        if ($result['success']) {
            if ($isHtmx) {
                // HTMX response – matches your work experience / medical attachment pattern
                echo alert('primary', $result['message']);

                // Full page refresh (standard pattern in your other modals)
                echo '<script>
                    setTimeout(() => {
                        window.location.href = "' . $editUrl . '";
                    }, 1100);
                </script>';

                exit(); // Stop here so HTMX only receives alert + redirect script
            }

            // Non-HTMX fallback
            return redirect()
                ->to($editUrl)
                ->with('message', $result['message'] ?? lang('Bonfire.resourceSaved'));
        }

        // Failure case
        if ($isHtmx) {
            echo alert('danger', $result['message'] ?? lang('Hr.somethingWentWrong'));
            exit();
        }

        return redirect()
            ->back()
            ->withInput()
            ->with('error', $result['message'] ?? lang('Hr.somethingWentWrong'));
    }

    /**
     * Display form to add balance for an employee
     *
     * @param string $hashId Employee hash ID
     * @return RedirectResponse|string
     */
    public function addBalance($hashId)
    {
        // Check authorization
        if (!auth()->user()->can(LeaveConstants::PERMISSION_CREATE)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        // Get employee
        $employee = $this->employeesModel->getEmployeeByPersonHashID($hashId);

        if (!$employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }

        // Get leave types
        $leaveTypes = $this->leaveTypeModel->findAll();

        helper('form');

        $data = [
            'employee' => $employee,
            'leaveTypes' => $leaveTypes,
            'adminLink' => $this->adminLink,
        ];

        $view =  $this->viewPrefix . 'leaves/_add_balance';

        return $this->render($view,$data);
    }

    /**
     * Display leave balance request management page
     *
     * @return string
     */
    public function requestLeaveBalance()
    {
        $users = $this->userModel->findAll();
        $data = $this->leaveBalanceService->getBalanceDashboardData($users);

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/request', $data);
    }

    /**
     * Display approval request form for leave balance
     *
     * @param string $hash_id Leave balance hash ID
     * @return RedirectResponse|string
     */
    public function approvalRequestForm($hash_id)
    {
        // Check authorization
        if (!auth()->user()->can(LeaveConstants::PERMISSION_CREATE)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        // Get leave balance
        $leaveBalance = $this->leaveBalanceModel->getBalanceByHashId($hash_id);

        if (!$leaveBalance) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveRequestNotFound'));
        }

        helper('form');

        $data = [
            'leaveBalance' => $leaveBalance,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'leaves/_approval_request';
        return $this->render($view,$data);
    }

    /**
     * Approve a renewal request
     *
     * @param string $hash_id Leave balance hash ID
     * @return RedirectResponse
     */
    public function approveRenewalRequest($hash_id)
    {
        // Get leave balance
        $leaveBalance = $this->leaveBalanceModel->getBalanceByHashId($hash_id);

        if (!$leaveBalance) {
            return redirect()->back()->with('error', 'Leave request not found.');
        }

        if ($this->leaveBalanceService->approveRenewal($leaveBalance)) {
            return redirect()->to($this->adminLink . 'requestLeaveBalance')
                ->with('message', lang('Hr.successfullApproved'));
        }

        return redirect()->to($this->adminLink . 'requestLeaveBalance')
            ->with('error', 'Failed to approve leave balance record.');
    }

    /**
     * Save bulk renewal requests
     *
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function bulkRenewalSave()
    {
        // Validate request method
        if (!$this->request->is('post')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request method.'
            ]);
        }

        $result = $this->leaveBalanceService->processBulkRenewal(
            $this->request->getPost('rows') ?? []
        );

        return $this->response->setJSON($result);
    }

    /**
     * Display rejection request form for leave balance
     *
     * @param string $hash_id Leave balance hash ID
     * @return RedirectResponse|string
     */
    public function rejectRequestForm($hash_id)
    {
        // Check authorization
        if (!auth()->user()->can(LeaveConstants::PERMISSION_CREATE)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        // Get leave balance
        $leaveBalance = $this->leaveBalanceModel->getBalanceByHashId($hash_id);

        if (!$leaveBalance) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveRequestNotFound'));
        }

        helper('form');

        $view =  $this->viewPrefix . 'leaves/_reject_request';

        $data = [
            'leaveBalance' => $leaveBalance,
            'adminLink' => $this->adminLink,
        ];
        return $this->render($view, $data);
    }

    // ==============================================
    // PRIVATE HELPER METHODS
    // ==============================================

    /**
     * Check if user can edit leave request
     *
     * @param object $leave Leave object
     * @return bool True if can edit, false otherwise
     */
    private function canEditLeave(object $leave): bool
    {
        $restrictedStatuses = [
            LeaveConstants::STATUS_APPROVED,
            LeaveConstants::STATUS_REJECTED,
            LeaveConstants::STATUS_PENDING,
            LeaveConstants::STATUS_CEO_PENDING,
            LeaveConstants::STATUS_HR_PENDING,
        ];
        
        if (in_array($leave->approval_status ?? $leave->status, $restrictedStatuses)) {
            return auth()->user()->inGroup(LeaveConstants::GROUP_SUPERADMIN);
        }
        
        return true;
    }

    /**
     * Save leave request
     *
     * @param string|null $leaveId Leave ID
     * @param string $currentUrl Current URL for redirection
     * @return array Result with success status, leave object, and errors
     */
    private function saveLeave(?string $leaveId, string $currentUrl): array
    {
        // Get or create leave entity
        $leave = $leaveId !== null
            ? $this->leavesModel->find($leaveId)
            : new Leave();

        // Check if leave exists
        if ($leave === null) {
            return [
                'success' => false,
                'errors' => [lang('Bonfire.resourceNotFound', [lang('leaves.leave')])]
            ];
        }

        // Fill leave with post data
        $leave->fill($this->request->getPost());
        $userId = auth()->user()->id ?? null;

        // Set created/updated information
        if (empty($leave->hash_id)) {
            $leave->created_by = $userId;
            $leave->hash_id = $this->generateUniqueHashId();
        } else {
            $leave->updated_by = $userId;
        }

        // Validate leave data
        $validation = Services::validation();
        $validation->setRules(array_merge(
            $this->leavesModel->validationRules,
            $this->leavesModel->getValidationRules('meta')
        ));

        if (!$validation->run($leave->toArray())) {
            return [
                'success' => false,
                'errors' => $validation->getErrors()
            ];
        }

        // Save if data has changed
        if ($leave->hasChanged('title') || $leave->hasChanged('description')) {
            $this->leavesModel->save($leave);
        }

        // Ensure leave has ID
        if (!isset($leave->id) || !is_numeric($leave->id)) {
            $leave->id = $this->leavesModel->getInsertID();
        }

        // Sync meta data
        $leave->syncMeta($this->request->getPost('meta') ?? []);

        return [
            'success' => true,
            'leave' => $leave,
            'errors' => []
        ];
    }
    
    /**
     * Reject a leave balance renewal request
     *
     * @param string $hash_id Leave balance hash ID
     * @return RedirectResponse
     */
    public function rejectRenewalRequest($hash_id)
    {
        // Get leave balance record
        $leaveBalance = $this->leaveBalanceModel->getBalanceByHashId($hash_id);

        if (!$leaveBalance) {
            return redirect()->back()->with('error', 'Leave request not found.');
        }

        if ($this->leaveBalanceService->rejectRenewal($leaveBalance)) {
            return redirect()->to($this->adminLink . 'requestLeaveBalance')
                ->with('message', lang('Hr.successfullRejected'));
        }

        return redirect()->back()->with('error', 'Failed to reject renewal request.');
    }

    /**
     * Display leave plan details for an employee
     *
     * @param string $hash_id Employee hash ID
     * @return RedirectResponse|string
     */
    public function showPlan($hash_id)
    {
        // Get employee by hash ID
        $employee = $this->employeesModel->getEmployeeByPersonHashID($hash_id);

        if (!$employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }

        // Get leave plan for employee
        $plan = $this->leavePlanModel->getPlanForEmployee($employee->id);

        if (!$plan) {
            return redirect()->to($this->adminLink)->with('error', 'No leave plan found for this employee.');
        }

        // Get plan dates
        $planDates = $this->leavePlanDateModel->getAllPlanById($plan->id);

        if (!$planDates) {
            return redirect()->to($this->adminLink)->with('error', 'No leave plan dates found for this plan.');
        }

        // Get employee name
        $employeeName = $this->userModel->getUserFullName($employee->user_id);

        helper('form');

        // Prepare data for view
        $data = $this->preparePlanViewData($plan, $planDates, $employee, $employeeName);

        return $this->render($this->viewPrefix . 'leaves/_show_plan', $data);
    }

    /**
     * Save multiple leave plans
     *
     * @return RedirectResponse
     */
    public function savePlan()
    {
        // Validate request method
        if (!$this->request->is('post')) {
            return redirect()->to($this->adminLink)->with('error', 'Invalid request method.');
        }

        // Get plan data from POST
        $plans = $this->request->getPost('plans');

        if (empty($plans) || !is_array($plans)) {
            return redirect()->to($this->adminLink)->with('error', 'No plan data submitted.');
        }

        // Save plans through model
        $result = $this->leavePlanModel->saveMultiplePlans($plans, auth()->user()->id);

        if ($result['success']) {
            return redirect()->to($this->adminLink)->with('message', $result['message']);
        }

        return redirect()->to($this->adminLink)->with('error', $result['message']);
    }

    /**
     * Display form to add leave balance for employees
     *
     * @return string
     */
    public function addLeaveBalance()
    {
        // Get employees without leave balance
        $employees = $this->leaveBalanceModel->getEmployeesWithoutBalance();

        $listOfPosition = $this->positionsModel->getAllPosition();
        
        // Get all leave types
        $leaveTypes = $this->leavesModel->findAll();

        $existingBalances = $this->leaveBalanceModel->getEmployeesWithBalance();

        // Prepare data for view
        $data = $this->prepareLeaveBalanceViewData($employees, $leaveTypes,$listOfPosition);
        $data['existingBalances'] = $existingBalances;
        
        $view = $this->viewPrefix . 'leaves/leaveBalance';

        return $this->render($view, $data);
    }

    /**
     * display form to edit leave balance for employees
     * 
     * This method shows a form for editing leave balances for employees who currently do not have a balance record. It allows administrators to add new leave balances for these employees.
     * @param string $hash_id Employee hash ID
     * @return RedirectResponse|string
     */
    public function editBalanceFrom($hash_id)
    {
        $getEmployeeIdByLeaveBalance = $this->leaveBalanceModel->getBalanceByHashId($hash_id);
        $employeeId = $getEmployeeIdByLeaveBalance->employee_id;
        $userID = $this->employeesModel->getEmployeeUserIdByEmployeeId($employeeId);
        $employeeName = $this->userModel->getUserFullName($userID);
        $employeeNote = $getEmployeeIdByLeaveBalance->note;
        $employeeCurrentBalance = $getEmployeeIdByLeaveBalance->current_balance;
        
        // ← NEW: Fetch yearly breakdown
        $yearlyBreakdown = $this->leaveBalanceModel->getYearlyBreakdown($getEmployeeIdByLeaveBalance->id);

        helper('form');

        $view = $this->viewPrefix . 'leaves/_edit_balance';

        $data = [
            'adminLink' => $this->adminLink,
            'employeeName' => $employeeName,
            'employeeCurrentBalance' => $employeeCurrentBalance,
            'employeeNote' => $employeeNote,
            'getEmployeeIdByLeaveBalance' => $getEmployeeIdByLeaveBalance,
            'yearlyBreakdown' => $yearlyBreakdown,  
        ];

        return $this->render($view, $data);
    }

    /**
     * Update leave balance for an employee (HTMX + regular form fallback)
     *
     * @param string $hash_id Leave balance record hash ID
     */
    public function updateLeaveBalance($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        // Check authorization (matches the pattern used in addNewBalance)
        if (!auth()->user()->can(LeaveConstants::PERMISSION_EDIT)) {
            if ($isHtmx) {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // 1. Verify the record exists
        $leaveBalance = $this->leaveBalanceModel->getBalanceByHashId($hash_id);
        
        if (!$leaveBalance) {
            if ($isHtmx) {
                echo alert('danger', lang('Hr.employeeNotFound')); // or "Leave balance record not found."
                exit();
            }
            return redirect()
                ->back()
                ->with('error', "Leave balance record not found.");
        }

        // Get employee for redirect URL (standard in all your other modals)
        $employee = $this->employeesModel->find($leaveBalance->employee_id ?? null);
        if (!$employee) {
            if ($isHtmx) {
                echo alert('danger', lang('Hr.employeeNotFound'));
                exit();
            }
            return redirect()
                ->back()
                ->with('error', lang('Hr.employeeNotFound'));
        }

        $editUrl = $this->adminLink . 'addLeaveBalance';

        helper('form');

        // 2. Validation (main fields only - yearly breakdown is optional)
        $rules = [
            'currentBalance' => 'required|numeric|greater_than_equal_to[0]',
            'updateNote'     => 'permit_empty|max_length[500]'
        ];

        if (!$this->validate($rules)) {
            $errorMsg = implode('<br>', array_values($this->validator->getErrors()));

            if ($isHtmx) {
                echo alert('danger', $errorMsg);
                exit();
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $errorMsg);
        }

        $result = $this->leaveBalanceService->updateBalance(
            $leaveBalance,
            $this->request->getPost(),
            (int) auth()->user()->id
        );

        if (! $result['success']) {
            if ($isHtmx) {
                echo alert('danger', $result['message']);
                exit();
            }

            return redirect()->back()->withInput()->with('error', $result['message']);
        }

        // SUCCESS
        if ($isHtmx) {
            // Matches your work experience / medical attachment / addNewBalance pattern exactly
            echo alert('primary', $result['message']);

            echo '<script>
                setTimeout(() => {
                    window.location.href = "' . $editUrl . '";
                }, 1100);
            </script>';

            exit(); // Stop here – HTMX only receives alert + redirect script
        }

        // Non-HTMX fallback
        return redirect()
            ->to($editUrl)
            ->with('message', $result['message']);
    }

   /**
     * Approve a leave request
     *
     * @param string $hashId Leave hash ID
     * @return RedirectResponse
     */
    public function approve($hashId)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        // Get leave request
        $leave = $this->leavesModel->getLeaveByHashId($hashId);

        if (!$leave) {
            if ($isHtmx) {
                echo alert('danger', 'Leave not found.');
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', 'Leave not found.');
        }

        $viewerContext = $this->getLeaveViewerContext($leave);
        if (! $viewerContext['canApproveReject']) {
            if ($isHtmx) {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $result = $this->leaveService->approve($leave, (int) auth()->user()->id);

        if ($result['success']) {
            $redirectUrl = $this->showRedirectUrl($hashId);

            if ($isHtmx) {
                echo alert('primary', lang('Hr.successfullApproved'));

                echo '<script>
                    setTimeout(() => {
                        window.location.href = "' . $redirectUrl . '";
                    }, 1100);
                </script>';

                exit(); // Important – stop output here for HTMX
            }
            return redirect()->to($redirectUrl)->with('message', lang('Hr.successfullApproved'));
        }

        // Failed to approve
        if ($isHtmx) {
            echo alert('danger', $result['message']);
            exit();
        }
        return redirect()->to($this->adminLink)->with('error', $result['message']);
    }

    /**
     * Reject a leave request
     *
     * @param string $hashId Leave hash ID
     * @return RedirectResponse
     */
    public function rejected($hashId)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        // Get leave request
        $leave = $this->leavesModel->getLeaveByHashId($hashId);

        if (!$leave) {
            if ($isHtmx) {
                echo alert('danger', 'Leave not found.');
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', 'Leave not found.');
        }

        $viewerContext = $this->getLeaveViewerContext($leave);
        if (! $viewerContext['canApproveReject']) {
            if ($isHtmx) {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        if ($this->leaveService->reject($leave, (int) auth()->user()->id)) {
            $redirectUrl = $this->showRedirectUrl($hashId);

            if ($isHtmx) {
                echo alert('primary', lang('Hr.successfullRejected', [$leave->title]));

                echo '<script>
                    setTimeout(() => {
                        window.location.href = "' . $redirectUrl . '";
                    }, 1100);
                </script>';

                exit(); // Important – stop output here for HTMX
            }
            return redirect()->to($redirectUrl)->with('message', lang('Hr.successfullRejected', [$leave->title]));
        }

        // Failed to reject
        if ($isHtmx) {
            echo alert('danger', 'Failed to reject leave.');
            exit();
        }
        return redirect()->to($this->adminLink)->with('error', 'Failed to reject leave.');
    }

    /**
     * Move a leave request back to draft status
     *
     * @param string $hashId Leave hash ID
     * @return RedirectResponse
     */
    public function backToDraft($hashId)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        // Get leave request
        $leave = $this->leavesModel->getLeaveByHashId($hashId);

        if (!$leave) {
            if ($isHtmx) {
                echo alert('danger', 'Leave not found.');
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', 'Leave not found.');
        }

        $viewerContext = $this->getLeaveViewerContext($leave);
        if (! $viewerContext['canBackToDraft']) {
            if ($isHtmx) {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $comment = $this->request->getPost('comment_back-to-draft');

        if ($this->leaveService->returnToDraft(
            $leave,
            $comment !== null ? (string) $comment : null,
            (int) auth()->user()->id
        )) {
            $redirectUrl = $this->showRedirectUrl($hashId);

            if ($isHtmx) {
                echo alert('primary', lang('Hr.successfullConvertedToDraft', [$leave->title]));

                echo '<script>
                    setTimeout(() => {
                        window.location.href = "' . $redirectUrl . '";
                    }, 1100);
                </script>';

                exit(); // Important – stop output here for HTMX
            }
            return redirect()->to($redirectUrl)->with('message', lang('Hr.successfullConvertedToDraft', [$leave->title]));
        }

        // Failed to revert
        if ($isHtmx) {
            echo alert('danger', 'Failed to revert leave to draft.');
            exit();
        }
        return redirect()->to($this->adminLink)->with('error', 'Failed to revert leave to draft.');
    }

    /**
     * Delete a single leave request
     *
     * @param int $leaveId Leave ID
     * @return RedirectResponse
     */
    public function delete(int $leaveId)
    {
        // Check authorization
        if (!auth()->user()->can(LeaveConstants::PERMISSION_DELETE)) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        // Get leave request
        $leave = $this->leavesModel->find($leaveId);

        if ($leave === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.leave')]));
        }

        // Delete leave
        if (!$this->leavesModel->delete($leave->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.leave')]));
    }

    /**
     * Delete multiple leave requests in batch
     *
     * @return RedirectResponse
     */
    public function deleteBatch()
    {
        // Check authorization
        if (!auth()->user()->can(LeaveConstants::PERMISSION_DELETE)) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Hr.leaves')]));
        }

        $ids = array_keys($ids);

        // Delete leaves
        if (!$this->leavesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.leaves')]));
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
        $validation->setRules($this->leavesModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // ==============================================
    // PRIVATE HELPER METHODS
    // ==============================================

    /**
     * Prepare data for plan view
     *
     * @param object $plan Leave plan object
     * @param array $planDates Array of plan dates
     * @param object $employee Employee object
     * @param string $employeeName Employee full name
     * @return array Prepared data
     */
    private function preparePlanViewData(object $plan, array $planDates, object $employee, string $employeeName): array
    {
        return [
            'plan' => $plan,
            'planDates' => $planDates,
            'employee' => $employee,
            'employeeName' => $employeeName,
            'adminLink' => $this->adminLink,
        ];
    }

    /**
     * Prepare data for leave balance view
     *
     * @param array $employees Array of employees
     * @param array $leaveTypes Array of leave types
     * @return array Prepared data
     */
    private function prepareLeaveBalanceViewData(array $employees, array $leaveTypes, array $listOfPosition): array
    {
        return [
            'employees' => $employees,
            'leave' => $leaveTypes,
            'listOfPosition' => $listOfPosition,
            'adminLink' => $this->adminLink,
        ];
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
        
        $script = view('\App\Modules\Hr\Views\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        
        $viewMeta->addRawScript($script);
    }

    /**
     * Generate unique hash ID for leave-related records
     *
     * @return string Generated hash ID
     */
    private function generateUniqueHashId(): string
    {

        // Check for collisions
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }
}
