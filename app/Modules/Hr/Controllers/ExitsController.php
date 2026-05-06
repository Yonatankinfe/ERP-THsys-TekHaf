<?php

namespace App\Modules\Hr\Controllers;

use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Hr\Models\DocumentsModel;
use App\Modules\Documents\Models\DocumentsModel as SystemDocumentsModel;
use App\Modules\Hr\Models\ExitsModel;
use App\Modules\Hr\Models\ExitClearancesModel;
use App\Modules\Hr\Models\ExitClearanceTemplatesModel;
use App\Modules\Hr\Models\ExitInterviewsModel;
use App\Modules\Hr\Models\ExitQuestionAnswersModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Hr\Models\LeaveBalanceModel;
use App\Modules\Hr\Models\LeavesModel;
use App\Modules\Payroll\Models\VehiclesModel;
use App\Modules\Payroll\Models\PayrollSheetsModel;
use App\Modules\Hr\Models\VehicleAssignmentModel;
use App\Modules\Loans\Models\LoansModel;
use Bonfire\Core\AdminController;
use Bonfire\Users\Models\UserModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class ExitsController extends AdminController
{
    protected $exitsModel;
    protected $exitClearancesModel;
    protected $exitClearanceTemplatesModel;
    protected $exitQuestionAnswersModel;
    protected $employeesModel;
    protected $userModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\\Modules\\Hr\\Views\\exits\\';
    protected $modelPrefix = 'App\\Modules\\Hr\\Models\\';

    protected function findExitByHashOrRedirect(string $hashId, string $caller = '')
    {
        $hashId = trim($hashId);
        $caller = trim($caller);
        $callerSuffix = $caller !== '' ? (' Caller: ' . $caller) : '';

        if ($hashId === '') {
            log_message('critical', 'Exits.findExitByHashOrRedirect missing hash', [
                'caller' => $caller,
            ]);
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.' . $callerSuffix);
        }

        $exit = $this->exitsModel->findByHashId($hashId);

        if (! $exit && ctype_digit($hashId)) {
            $exit = $this->exitsModel->find((int) $hashId);
        }

        if (! $exit) {
            log_message('critical', 'Exits.findExitByHashOrRedirect exit not found', [
                'hashId'  => $hashId,
                'caller'  => $caller,
                'numeric' => ctype_digit($hashId),
            ]);
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.' . $callerSuffix);
        }

        return $exit;
    }

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->exitsModel                  = new ExitsModel();
        $this->exitClearancesModel         = new ExitClearancesModel();
        $this->exitClearanceTemplatesModel = new ExitClearanceTemplatesModel();
        $this->exitQuestionAnswersModel    = new ExitQuestionAnswersModel();
        $this->employeesModel              = new EmployeesModel();
        $this->userModel                   = new UserModel();
        $this->adminLink                   = site_url(ADMIN_AREA . '/hr/exits/');
    }

    public function list()
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        if (! $user) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        if (! $user->can('exits.list') && ! $user->can('exits.view') && ! $user->inGroup('superadmin')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $employee = $employeesModel->getEmployeeByUserId((int) $user->id);

        if (! $employee) {
            return redirect()->to(ADMIN_AREA)->with('error', 'No employee record found for current user.');
        }

        $selfEmployeeId = (int) ($employee->id ?? 0);
        $canAllAccess = $user->can('exits.all_access') || $user->inGroup('superadmin');

        // Visibility list of employees whose exit requests are visible to the current user.
        $visibleEmployeeIds = [$selfEmployeeId];

        // Supervisors can see exits for direct reports.
        $directReports = $employeesModel->getDirectReports($selfEmployeeId);
        foreach ($directReports as $dr) {
            $drId = (int) ($dr->id ?? 0);
            if ($drId > 0) {
                $visibleEmployeeIds[] = $drId;
            }
        }

        // Department heads can see exits for employees in their department(s).
        $departmentsModel = new DepartmentsModel();
        $headedDepartments = $departmentsModel->getDepartmentsByHeadEmployeeId($selfEmployeeId);
        foreach ($headedDepartments as $dept) {
            $departmentId = (int) ($dept->id ?? 0);
            if ($departmentId < 1) {
                continue;
            }

            $deptEmployees = $employeesModel->getEmployeesByDepartment($departmentId);
            foreach ($deptEmployees as $de) {
                $deId = (int) ($de->id ?? 0);
                if ($deId > 0) {
                    $visibleEmployeeIds[] = $deId;
                }
            }
        }

        $visibleEmployeeIds = array_values(array_unique(array_filter(array_map('intval', $visibleEmployeeIds), static fn(int $id) => $id > 0)));

        // canReviewAll only controls UI (showing employee name column); it should be true when you are seeing other employees.
        $canReviewAll = $canAllAccess || count($visibleEmployeeIds) > 1;

        $employeeUser = $userModel->find($employee->user_id);
        $firstName    = trim($employeeUser->first_name ?? '');
        $lastName     = trim($employeeUser->last_name ?? '');
        $employeeFullName = trim($firstName . ' ' . $lastName);

        if ($employeeFullName === '') {
            $employeeFullName = 'N/B';
        }

        if ($canAllAccess) {
            $exits = $this->exitsModel->getExitsForReview($selfEmployeeId, false);
        } else {
            $exits = $this->exitsModel->getExitsForEmployees($visibleEmployeeIds, $selfEmployeeId, false);
        }

        $view = $this->viewPrefix . 'list';
        $data = [
            'employee'          => $employee,
            'employeeFullName'  => $employeeFullName,
            'exits'             => $exits,
            'adminLink'         => $this->adminLink,
            'canReviewAll'      => $canReviewAll,
            'currentEmployeeId' => $selfEmployeeId,
        ];

        return $this->render($view, $data);
    }

    public function confirmApprove(int $id)
    {
        $user = auth()->user();

        $employeesModel = $this->employeesModel;

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        if (! $user) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized'));
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized');
        }

        $exit = $this->exitsModel->find($id);

        if (! $exit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response->setBody(alert('danger', 'Exit request not found.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $employee = $employeesModel->find($exit['employee_id']);
        $isSupervisor = false;
        if ($employee && ! empty($employee->supervisor_id)) {
            $isSupervisor = (int) $employee->supervisor_id === (int) $user->id;
        }

        $canApproveAll = $user->can('exits.approve') || $user->inGroup('superadmin');

        if (! $canApproveAll && ! $isSupervisor) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized'));
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized');
        }

        if (($exit['status'] ?? '') !== 'pending_approval') {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response->setBody(alert('danger', 'Only exit requests pending approval can be approved.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Only exit requests pending approval can be approved.');
        }

        $view = $this->viewPrefix . '_approve_confirm_modal';
        $data = [
            'adminLink' => $this->adminLink,
            'exit'      => $exit,
        ];

        return $this->render($view, $data);
    }

    public function requestExit(string $hashId)
    {
        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $currentUser = auth()->user();
        $canSelectEmployee = $currentUser
            && $currentUser->can('exits.terminate_employee');

        $targetEmployeeHashId = $hashId;
        if ($canSelectEmployee && ($targetEmployeeHashId === '' || $targetEmployeeHashId === '0')) {
            $selfEmployee = $employeesModel->getEmployeeByUserId((int) $currentUser->id);
            if ($selfEmployee && ! empty($selfEmployee->hash_id)) {
                $targetEmployeeHashId = (string) $selfEmployee->hash_id;
            }
        }
        $postedEmployeeHashId = trim((string) $this->request->getPost('employee_hash_id'));
        if ($canSelectEmployee && $postedEmployeeHashId !== '') {
            $targetEmployeeHashId = $postedEmployeeHashId;
        }

        $employee = $employeesModel->getEmployeeByHashID($targetEmployeeHashId);

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Employee not found.');
        }

        $user = $userModel->find($employee->user_id);

        $firstName = trim($user->first_name ?? '');
        $lastName  = trim($user->last_name ?? '');
        $fullName  = trim($firstName . ' ' . $lastName);

        helper('form');

        $view = $this->viewPrefix . '_request_exit';
        $data = [
            'employee'  => $employee,
            'fullName'  => $fullName,
            'adminLink' => $this->adminLink,
            'action'    => $this->adminLink . 'request-approval/' . $employee->hash_id,
        ];

        if ($canSelectEmployee) {
            $db = db_connect();
            $employees = $db->table('employees')
                ->select('employees.id, employees.hash_id, employees.employee_code, users.first_name, users.last_name')
                ->join('users', 'users.id = employees.user_id', 'left')
                ->whereIn('employees.employment_status', ['active', 'probation'])
                ->orderBy('users.first_name', 'ASC')
                ->get()
                ->getResult();

            $data['canSelectEmployee'] = true;
            $data['employees']         = $employees;
            $data['selectedEmployeeHashId'] = $targetEmployeeHashId;
        }

        return $this->render($view, $data);
    }

    public function requestApproval(string $hashId)
    {
        $employeesModel = $this->employeesModel;

        $user        = auth()->user();
        $canReviewAll = $user && ($user->can('exits.all_access') ||  $user->inGroup('superadmin'));

        $canSelectEmployee = $user && $user->can('exits.terminate_employee');

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        $targetEmployeeHashId = $hashId;
        $postedEmployeeHashId = trim((string) $this->request->getPost('employee_hash_id'));
        if ($canSelectEmployee && $postedEmployeeHashId !== '') {
            $targetEmployeeHashId = $postedEmployeeHashId;
        }

        $employee = $employeesModel->getEmployeeByHashID($targetEmployeeHashId);

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Employee not found.');
        }

        $userId = $user->id;

        $letterPath = null;
        $letterFile = $this->request->getFile('letter_file');

        if ($letterFile && $letterFile->isValid() && ! $letterFile->hasMoved()) {
            $letterMimeType = (string) ($letterFile->getClientMimeType() ?: $letterFile->getMimeType());
            $letterFileSize = (int) $letterFile->getSize();

            $allowedMimes = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'image/jpeg',
                'image/png',
            ];
            $maxSize = 5 * 1024 * 1024; // 5MB

            if (! in_array($letterFile->getMimeType(), $allowedMimes, true)) {
                return redirect()->to($this->adminLink)->with('error', 'Invalid file type. Only PDF, DOC, DOCX, JPG, PNG allowed.');
            }

            if ($letterFile->getSize() > $maxSize) {
                return redirect()->to($this->adminLink)->with('error', 'File exceeds 5MB size limit.');
            }

            $newName    = $letterFile->getRandomName();
           
            $uploadPath = FCPATH . 'uploads/documents/employee_exits';

            if (! is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if (! $letterFile->move($uploadPath, $newName)) {
                log_message('error', 'Failed to upload exit letter file: {error}', [
                    'error' => $letterFile->getErrorString(),
                ]);

                return redirect()->to($this->adminLink)->with('error', 'Failed to upload resignation letter.');
            }

            $letterPath = 'uploads/documents/employee_exits/' . $newName;

            try {
                $employeeUser = $this->userModel->find($employee->user_id);
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $employeeFullName = trim($firstName . ' ' . $lastName);
                $documentTitle = $employeeFullName !== '' ? ('Exit Letter - ' . $employeeFullName) : 'Exit Letter';

                $systemDocumentsModel = new SystemDocumentsModel();
                $insertData = [
                    'hash_id'         => bin2hex(random_bytes(16)),
                    'title'           => $documentTitle,
                    'description'     => null,
                    'document_type'   => 'exit_letter',
                    'document_types'  => 'employees',
                    'type_id'         => (int) $employee->id,
                    'path'            => $letterPath,
                    'file_extension'  => strtolower(pathinfo($newName, PATHINFO_EXTENSION)),
                    'mime_type'       => $letterMimeType,
                    'file_size'       => $letterFileSize,
                    'status'          => 'pending',
                    'uploaded_by'     => (int) $userId,
                    'updated_by'      => (int) $userId,
                    'uploaded_at'     => date('Y-m-d H:i:s'),
                ];

                $insertResult = $systemDocumentsModel->insert($insertData);
                if ($insertResult === false) {
                    log_message('error', 'Exit letter document insert failed (requestApproval): {errors}', [
                        'errors' => json_encode($systemDocumentsModel->errors()),
                        'path'   => $letterPath,
                    ]);
                }
            } catch (\Throwable $e) {
                log_message('error', 'Failed to insert exit letter into documents table: {message}', [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        $lastWorkingDate = trim((string) $this->request->getPost('last_working_date'));
        if ($lastWorkingDate === '') {
            $message = lang('Hr.lastWorkingDate') . ' ' . 'is required.';
            if ($this->request->isAJAX() || $isHtmx) {
                $employeeUser = $this->userModel->find($employee->user_id);
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $fullName     = trim($firstName . ' ' . $lastName);
                if ($fullName === '') {
                    $fullName = 'N/B';
                }

                $employees = [];
                if ($canSelectEmployee) {
                    $db = db_connect();
                    $employees = $db->table('employees')
                        ->select('employees.id, employees.hash_id, employees.employee_code, users.first_name, users.last_name')
                        ->join('users', 'users.id = employees.user_id', 'left')
                        ->whereIn('employees.employment_status', ['active', 'probation'])
                        ->orderBy('users.first_name', 'ASC')
                        ->get()
                        ->getResult();
                }

                helper('form');
                $view = $this->viewPrefix . '_request_exit';
                $data = [
                    'employee'  => $employee,
                    'fullName'  => $fullName,
                    'adminLink' => $this->adminLink,
                    'formError' => $message,
                    'action'    => $this->adminLink . 'request-approval/' . $targetEmployeeHashId,
                    'canSelectEmployee' => $canSelectEmployee,
                    'employees'         => $employees,
                    'selectedEmployeeHashId' => $targetEmployeeHashId,
                    'exit'      => [
                        'exit_type'         => $this->request->getPost('exit_type') ?: 'resignation',
                        'last_working_date' => '',
                        'reason_text'       => $this->request->getPost('reason_text'),
                    ],
                ];

                return $this->response->setBody((string) view($view, $data));
            }

            return redirect()->back()->withInput()->with('error', $message);
        }

        $data = [
            'employee_id'       => $employee->id,
            'exit_type'         => $this->request->getPost('exit_type') ?: 'resignation',
            'requested_at'      => date('Y-m-d H:i:s'),
            'last_working_date' => $lastWorkingDate,
            'reason_text'       => $this->request->getPost('reason_text'),
            'letter_file'       => $letterPath,
            'status'            => 'draft',
            'created_by'        => $userId,
            'updated_by'        => $userId,
        ];

        if (! $this->exitsModel->insert($data)) {
            return redirect()->to($this->adminLink)->with('error', 'Failed to save exit request.');
        }

        if ($this->request->isAJAX() || $isHtmx) {
            $currentEmployeeId = $employee ? (int) $employee->id : null;
            $employeeFullName  = null;

            if (! $canReviewAll) {
                $employeeUser = $this->userModel->find($employee->user_id);
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $employeeFullName = trim($firstName . ' ' . $lastName);

                if ($employeeFullName === '') {
                    $employeeFullName = 'N/B';
                }
            }

            $exits = $canReviewAll
                ? $this->exitsModel->getExitsForReview($currentEmployeeId, $user->inGroup('superadmin'))
                : $this->exitsModel->getExitsForEmployee((int) $employee->id);

            $view = $this->viewPrefix . '_list_tbody_oob';
            $data = [
                'employee'          => $employee,
                'employeeFullName'  => $employeeFullName,
                'exits'             => $exits,
                'adminLink'         => $this->adminLink,
                'canReviewAll'      => $canReviewAll,
                'currentEmployeeId' => $currentEmployeeId,
            ];

            $body = (string) view($view, $data);

            if (stripos($body, 'id="modals-container"') === false) {
                $body .= '<div id="modals-container" hx-swap-oob="innerHTML"></div>';
            }

            helper('alert');
            $body .= alert('primary', 'Exit request submitted.');

            return $this->response->setBody($body);
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request saved as draft.');
    }

    public function edit(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $canReviewAll = $user && ($user->can('exits.all_access') || $user->inGroup('superadmin'));

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        $employee = $employeesModel->getEmployeeByUserId((int) $user->id);

        if (! $employee) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(400)
                    ->setBody(alert('danger', 'No employee record found for current user.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $this->exitsModel->findExitForEmployee($id, (int) $employee->id);

        if (! $exit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(404)
                    ->setBody(alert('danger', 'Exit request not found.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $exitEmployee = $employee;
        if ($canReviewAll && ! empty($exit['employee_id'] ?? null)) {
            $exitEmployee = $employeesModel->getEmployeeById((int) $exit['employee_id']);
        }

        $employeeUser = $userModel->find($exitEmployee->user_id);
        $firstName    = trim($employeeUser->first_name ?? '');
        $lastName     = trim($employeeUser->last_name ?? '');
        $fullName     = trim($firstName . ' ' . $lastName);

        if ($fullName === '') {
            $fullName = 'N/B';
        }

        helper('form');

        $view = $this->viewPrefix . '_request_exit';
        $data = [
            'employee'  => $exitEmployee,
            'fullName'  => $fullName,
            'adminLink' => $this->adminLink,
            'exit'      => $exit,
            'action'    => $this->adminLink . 'update/' . $exit['id'],
        ];

        return $this->render($view, $data);
    }

    public function update(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        $employee = $employeesModel->getEmployeeByUserId((int) $user->id);

        if (! $employee) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(400)
                    ->setBody(alert('danger', 'No employee record found for current user.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $this->exitsModel->findExitForEmployee($id, (int) $employee->id);

        if (! $exit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(404)
                    ->setBody(alert('danger', 'Exit request not found.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $lastWorkingDate = trim((string) $this->request->getPost('last_working_date'));
        if ($lastWorkingDate === '') {
            $message = lang('Hr.lastWorkingDate') . ' ' .  'is required.';

            if ($this->request->isAJAX() || $isHtmx) {
                $employeeUser = $userModel->find($employee->user_id);
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $fullName     = trim($firstName . ' ' . $lastName);

                if ($fullName === '') {
                    $fullName = 'N/B';
                }

                helper('form');
                $view = $this->viewPrefix . '_request_exit';
                $data = [
                    'employee'  => $employee,
                    'fullName'  => $fullName,
                    'adminLink' => $this->adminLink,
                    'formError' => $message,
                    'exit'      => array_merge($exit, [
                        'exit_type'         => $this->request->getPost('exit_type') ?: ($exit['exit_type'] ?? 'resignation'),
                        'last_working_date' => '',
                        'reason_text'       => $this->request->getPost('reason_text'),
                    ]),
                    'action'    => $this->adminLink . 'update/' . $exit['id'],
                ];

                return $this->response->setBody((string) view($view, $data));
            }

            return redirect()->back()->withInput()->with('error', $message);
        }

        $updateData = [
            'exit_type'         => $this->request->getPost('exit_type') ?: $exit['exit_type'],
            'last_working_date' => $lastWorkingDate,
            'reason_text'       => $this->request->getPost('reason_text'),
            'updated_by'        => $user->id,
        ];

        $letterFile = $this->request->getFile('letter_file');

        if ($letterFile && $letterFile->isValid() && ! $letterFile->hasMoved()) {
            $letterMimeType = (string) ($letterFile->getClientMimeType() ?: $letterFile->getMimeType());
            $letterFileSize = (int) $letterFile->getSize();

            $allowedMimes = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'image/jpeg',
                'image/png',
            ];
            $maxSize = 5 * 1024 * 1024;

            if (! in_array($letterFile->getMimeType(), $allowedMimes, true)) {
                return redirect()->to($this->adminLink)->with('error', 'Invalid file type. Only PDF, DOC, DOCX, JPG, PNG allowed.');
            }

            if ($letterFile->getSize() > $maxSize) {
                return redirect()->to($this->adminLink)->with('error', 'File exceeds 5MB size limit.');
            }

            $newName    = $letterFile->getRandomName();
            $uploadPath = FCPATH . 'uploads/documents/employee_exits';

            if (! is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if (! $letterFile->move($uploadPath, $newName)) {
                log_message('error', 'Failed to upload exit letter file (update): {error}', [
                    'error' => $letterFile->getErrorString(),
                ]);

                return redirect()->to($this->adminLink)->with('error', 'Failed to upload resignation letter.');
            }

            if (! empty($exit['letter_file'])) {
                $normalizedOld = str_replace('\\', '/', trim($exit['letter_file'], '\\/'));
                if (strpos($normalizedOld, 'public/') === 0) {
                    $normalizedOld = substr($normalizedOld, strlen('public/'));
                }
                $oldPath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $normalizedOld);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $updateData['letter_file'] = 'uploads/documents/employee_exits/' . $newName;

            try {
                $employeeUser = $this->userModel->find($employee->user_id);
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $employeeFullName = trim($firstName . ' ' . $lastName);
                $documentTitle = $employeeFullName !== '' ? ('Exit Letter - ' . $employeeFullName) : 'Exit Letter';

                $systemDocumentsModel = new SystemDocumentsModel();
                $insertData = [
                    'hash_id'         => bin2hex(random_bytes(16)),
                    'title'           => $documentTitle,
                    'description'     => null,
                    'document_type'   => 'exit_letter',
                    'document_types'  => 'employees',
                    'type_id'         => (int) $employee->id,
                    'path'            => $updateData['letter_file'],
                    'file_extension'  => strtolower(pathinfo($newName, PATHINFO_EXTENSION)),
                    'mime_type'       => $letterMimeType,
                    'file_size'       => $letterFileSize,
                    'status'          => 'active',
                    'uploaded_by'     => (int) $user->id,
                    'updated_by'      => (int) $user->id,
                    'uploaded_at'     => date('Y-m-d H:i:s'),
                ];

                $insertResult = $systemDocumentsModel->insert($insertData);
                if ($insertResult === false) {
                    log_message('error', 'Exit letter document insert failed (update): {errors}', [
                        'errors' => json_encode($systemDocumentsModel->errors()),
                        'path'   => $updateData['letter_file'],
                    ]);
                }
            } catch (\Throwable $e) {
                log_message('error', 'Failed to insert updated exit letter into documents table: {message}', [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        if (! $this->exitsModel->update($id, $updateData)) {
            return redirect()->to($this->adminLink)->with('error', 'Failed to update exit request.');
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request updated.');
    }
    public function confirmRequest(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $canReviewAll = $user && ($user->can('exits.all_access') || $user->inGroup('superadmin'));

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        $employee = $employeesModel->getEmployeeByUserId((int) $user->id);

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $canReviewAll
            ? $this->exitsModel->find($id)
            : $this->exitsModel->findExitForEmployee($id, (int) $employee->id);

        if (! $exit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(404)
                    ->setBody(alert('danger', 'Exit request not found.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        if (($exit['status'] ?? '') !== 'draft') {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(400)
                    ->setBody(alert('danger', 'Only draft exit requests can be submitted.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Only draft exit requests can be submitted.');
        }

        $exitEmployee = $employee;
        if ($canReviewAll && ! empty($exit['employee_id'] ?? null)) {
            $exitEmployee = $employeesModel->getEmployeeById((int) $exit['employee_id']);
        }

        $employeeUser = $userModel->find($exitEmployee->user_id);
        $firstName    = trim($employeeUser->first_name ?? '');
        $lastName     = trim($employeeUser->last_name ?? '');
        $fullName     = trim($firstName . ' ' . $lastName);

        if ($fullName === '') {
            $fullName = 'N/B';
        }

        $view = $this->viewPrefix . '_request_exit_confirm';
        $data = [
            'employee'  => $exitEmployee,
            'fullName'  => $fullName,
            'adminLink' => $this->adminLink,
            'exit'      => $exit,
        ];

        return $this->render($view, $data);
    }

    public function submitRequest(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;

		$canReviewAll = $user && ($user->can('exits.all_access') || $user->can('exits.review') || $user->inGroup('superadmin'));

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        $employee = $employeesModel->getEmployeeByUserId((int) $user->id);

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $canReviewAll
            ? $this->exitsModel->find($id)
            : $this->exitsModel->findExitForEmployee($id, (int) $employee->id);

        if (! $exit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(404)
                    ->setBody(alert('danger', 'Exit request not found.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        if (($exit['status'] ?? '') !== 'draft') {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(400)
                    ->setBody(alert('danger', 'Only draft exit requests can be submitted.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Only draft exit requests can be submitted.');
        }

        $updateData = [
            'status'       => 'pending_approval',
            'requested_at' => date('Y-m-d H:i:s'),
            'updated_by'   => $user->id,
        ];

        if (! $this->exitsModel->update($id, $updateData)) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(500)
                    ->setBody(alert('danger', 'Failed to submit exit request.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Failed to submit exit request.');
        }

        if ($this->request->isAJAX() || $isHtmx) {
            $exitEmployee = $employee;
            if ($canReviewAll && ! empty($exit['employee_id'] ?? null)) {
                $exitEmployee = $employeesModel->getEmployeeById((int) $exit['employee_id']);
            }

            $employeeUser = $this->userModel->find($exitEmployee->user_id);
            $firstName    = trim($employeeUser->first_name ?? '');
            $lastName     = trim($employeeUser->last_name ?? '');
            $employeeFullName = trim($firstName . ' ' . $lastName);

            if ($employeeFullName === '') {
                $employeeFullName = 'N/B';
            }

            $currentEmployeeId = $employee ? (int) $employee->id : null;

            $exits = $canReviewAll
                ? $this->exitsModel->getExitsForReview($currentEmployeeId, $user->inGroup('superadmin'))
                : $this->exitsModel->getExitsForEmployee((int) $employee->id);

            $view = $this->viewPrefix . '_list_tbody_oob';
            $data = [
                'employee'          => $employee,
                'employeeFullName'  => $employeeFullName,
                'exits'             => $exits,
                'adminLink'         => $this->adminLink,
                'canReviewAll'      => $canReviewAll,
                'currentEmployeeId' => $currentEmployeeId,
            ];

            $body = (string) view($view, $data);

            if (stripos($body, 'id="modals-container"') === false) {
                $body .= '<div id="modals-container" hx-swap-oob="innerHTML"></div>';
            }

            helper('alert');
            $body .= alert('primary', 'Exit request submitted.');

            return $this->response->setBody($body);
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request submitted.');
    }

    public function confirmBackToDraft(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;

        $canReviewAll = $user && ($user->can('exits.all_access') || $user->inGroup('superadmin'));

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        $employee = $employeesModel->getEmployeeByUserId((int) $user->id);

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $this->exitsModel->find($id);

        if (! $exit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(404)
                    ->setBody(alert('danger', 'Exit request not found.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $exitEmployee = $employeesModel->getEmployeeById((int) ($exit['employee_id'] ?? 0));
        $isSupervisor = $exitEmployee
            && ! empty($exitEmployee->supervisor_id)
            && (
                (int) $exitEmployee->supervisor_id === (int) $user->id
                || (int) $exitEmployee->supervisor_id === (int) $employee->id
            );
        $isSuperAdmin = $user->inGroup('superadmin');
        $ownsExit     = $exitEmployee && (int) $exitEmployee->id === (int) $employee->id;

        if (! in_array(($exit['status'] ?? ''), ['pending_approval', 'interview_pending'], true)) {
            return redirect()->to($this->adminLink)->with('error', 'Only exit requests pending approval or pending interview can be moved back to draft.');
        }

        if ($ownsExit && ! $canReviewAll && ! $isSuperAdmin) {
            if (($exit['status'] ?? '') !== 'pending_approval') {
                if ($this->request->isAJAX() || $isHtmx) {
                    helper('alert');
                    return $this->response
                        ->setStatusCode(403)
                        ->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized'));
                }
                return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized');
            }
        }

        if (! $canReviewAll && ! $isSuperAdmin && ! $isSupervisor && ! $ownsExit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(403)
                    ->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized'));
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized');
        }

        $view = $this->viewPrefix . '_back_to_draft_confirm_modal';
        $data = [
            'adminLink' => $this->adminLink,
            'exit'      => $exit,
        ];

        return $this->render($view, $data);
    }

    public function backToDraft(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;

        $canReviewAll = $user && ($user->can('exits.all_access') || $user->inGroup('superadmin'));

        $employee = $employeesModel->getEmployeeByUserId((int) $user->id);

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        $exit = $this->exitsModel->find($id);

        if (! $exit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(404)
                    ->setBody(alert('danger', 'Exit request not found.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $exitEmployee = $employeesModel->getEmployeeById((int) ($exit['employee_id'] ?? 0));
        $isSupervisor = $exitEmployee
            && ! empty($exitEmployee->supervisor_id)
            && (
                (int) $exitEmployee->supervisor_id === (int) $user->id
                || (int) $exitEmployee->supervisor_id === (int) $employee->id
            );
        $isSuperAdmin = $user->inGroup('superadmin');
        $ownsExit     = $exitEmployee && (int) $exitEmployee->id === (int) $employee->id;

        if (! in_array(($exit['status'] ?? ''), ['pending_approval', 'interview_pending'], true)) {
            return redirect()->to($this->adminLink)->with('error', 'Only exit requests pending approval or pending interview can be moved back to draft.');
        }

        if ($ownsExit && ! $canReviewAll && ! $isSuperAdmin) {
            if (($exit['status'] ?? '') !== 'pending_approval') {
                if ($this->request->isAJAX() || $isHtmx) {
                    helper('alert');
                    return $this->response
                        ->setStatusCode(403)
                        ->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized'));
                }
                return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized');
            }
        }

        if (! $canReviewAll && ! $isSuperAdmin && ! $isSupervisor && ! $ownsExit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(403)
                    ->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized'));
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized');
        }

        $updateData = [
            'status'     => 'draft',
            'updated_by' => $user->id,
        ];

        if (! $this->exitsModel->update($id, $updateData)) {
            return redirect()->to($this->adminLink)->with('error', 'Failed to move exit request back to draft.');
        }

        if ($this->request->isAJAX() || $isHtmx) {
            $employeeUser = $this->userModel->find($employee->user_id);
            $firstName    = trim($employeeUser->first_name ?? '');
            $lastName     = trim($employeeUser->last_name ?? '');
            $employeeFullName = trim($firstName . ' ' . $lastName);

            if ($employeeFullName === '') {
                $employeeFullName = 'N/B';
            }

            $currentEmployeeId = $employee ? (int) $employee->id : null;

            $exits = $canReviewAll
                ? $this->exitsModel->getExitsForReview($currentEmployeeId)
                : $this->exitsModel->getExitsForEmployee((int) $employee->id);

            $view = $this->viewPrefix . '_list_tbody_oob';
            $data = [
                'employee'          => $employee,
                'employeeFullName'  => $employeeFullName,
                'exits'             => $exits,
                'adminLink'         => $this->adminLink,
                'canReviewAll'      => $canReviewAll,
                'currentEmployeeId' => $currentEmployeeId,
            ];

            $body = (string) view($view, $data);

            if (stripos($body, 'id="modals-container"') === false) {
                $body .= '<div id="modals-container" hx-swap-oob="innerHTML"></div>';
            }

            helper('alert');
            $body .= alert('primary', lang('Hr.successfullConvertedToDraft') ?? 'Exit request moved back to draft.');

            return $this->response->setBody($body);
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request moved back to draft.');
    }

    public function review(int $id)
    {
        $user = auth()->user();

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        if (! $user) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to review exit requests.');
        }

        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $exit = $this->exitsModel->find($id);

        if (! $exit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(404)
                    ->setBody(alert('danger', 'Exit request not found.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $canReviewAll = $user->can('exits.all_access') || $user->inGroup('superadmin');
        $ownsExit     = false;
        $isSupervisor = false;

        if (! $canReviewAll) {
            $currentEmployee = $employeesModel->getEmployeeByUserId((int) $user->id);

            if ($currentEmployee && (int) $currentEmployee->id === (int) $exit['employee_id']) {
                $ownsExit = true;
            }
        }

        $employee = $employeesModel->find($exit['employee_id']);
        if ($employee && ! empty($employee->supervisor_id)) {
            $isSupervisor = (int) $employee->supervisor_id === (int) $user->id;
        }

        if (! $canReviewAll && ! $ownsExit && ! $isSupervisor) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to review this exit request.');
        }

        $employeeName = 'N/B';
        if ($employee) {
            $employeeUser = $userModel->find($employee->user_id);
            if ($employeeUser) {
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $employeeName = trim($firstName . ' ' . $lastName) ?: 'N/B';
            }
        }

        $this->ensureDefaultClearances((int) $id);

        $clearances = $this->exitClearancesModel->getClearancesForExitOrdered((int) $id);

        if (! empty($clearances)) {
            $userIds = array_unique(array_filter(array_column($clearances, 'completed_by')));
            $userNamesById = [];

            if (! empty($userIds)) {
                $users = $userModel
                    ->select('id, first_name, last_name')
                    ->whereIn('id', $userIds)
                    ->findAll();

                foreach ($users as $u) {
                    $fullName = trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? ''));
                    $userNamesById[$u->id] = $fullName !== '' ? $fullName : 'N/B';
                }
            }

            foreach ($clearances as &$item) {
                $completedBy = $item['completed_by'] ?? null;
                $item['completed_by_name'] = $completedBy && isset($userNamesById[$completedBy])
                    ? $userNamesById[$completedBy]
                    : null;
            }
            unset($item);
        }

        helper('form');

        $approvedByName = null;
        $approvedById   = (int) ($exit['approved_by'] ?? 0);

        if ($approvedById > 0) {
            $approverUser = $userModel->find($approvedById);

            if ($approverUser) {
                $firstName = trim($approverUser->first_name ?? '');
                $lastName  = trim($approverUser->last_name ?? '');
                $approvedByName = trim($firstName . ' ' . $lastName) ?: 'N/B';
            }
        }

        $exitInterviewConductedByName = null;
        $exitInterviewConductedAt     = null;
        try {
            $exitInterviewsModel = new ExitInterviewsModel();
            $latestInterview = $exitInterviewsModel
                ->where('employee_exit_id', (int) $id)
                ->orderBy('id', 'DESC')
                ->first();

            if ($latestInterview) {
                $exitInterviewConductedAt = $latestInterview['conducted_at'] ?? null;

                $conductedById = (int) ($latestInterview['conducted_by'] ?? 0);
                if ($conductedById > 0) {
                    $conductedByUser = $userModel->find($conductedById);
                    if ($conductedByUser) {
                        $firstName = trim($conductedByUser->first_name ?? '');
                        $lastName  = trim($conductedByUser->last_name ?? '');
                        $fullName  = trim($firstName . ' ' . $lastName);
                        $exitInterviewConductedByName = $fullName !== '' ? $fullName : 'N/B';
                    }
                }
            }
        } catch (\Throwable $e) {
            $exitInterviewConductedByName = null;
            $exitInterviewConductedAt     = null;
        }

        $view = $this->viewPrefix . '_review_exit';
        $data = [
            'adminLink'      => $this->adminLink,
            'exit'           => $exit,
            'employeeName'   => $employeeName,
            'clearances'     => $clearances,
            'approvedByName' => $approvedByName,
            'exitInterviewConductedByName' => $exitInterviewConductedByName,
            'exitInterviewConductedAt'     => $exitInterviewConductedAt,
            'canApproveExit'     => $user->can('exits.approve') || $user->inGroup('superadmin') || $isSupervisor,
            'canTerminateExit'   => $user->can('exits.terminate_employee') || $user->inGroup('superadmin'),
        ];

        return $this->render($view, $data);
    }

    public function clearanceCertificate(string $hashId)
    {
        $user = auth()->user();

        if (! $user || (! $user->can('exits.clearance') && ! $user->inGroup('superadmin'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to view clearance certificates.');
        }

        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $exit = $this->findExitByHashOrRedirect($hashId, __FUNCTION__);
        if (! is_array($exit)) {
            return $exit;
        }

        $id = (int) ($exit['id'] ?? 0);

        $employee = $employeesModel->find($exit['employee_id']);

        $employeeName = 'N/B';
        if ($employee) {
            $employeeUser = $userModel->find($employee->user_id);
            if ($employeeUser) {
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $employeeName = trim($firstName . ' ' . $lastName) ?: 'N/B';
            }
        }

        $this->ensureDefaultClearances((int) $id);

        $clearances = $this->exitClearancesModel->getClearancesForExitOrdered((int) $id);

        $completedByNames = [];

        if (! empty($clearances)) {
            $userIds = array_unique(array_filter(array_column($clearances, 'completed_by')));

            if (! empty($userIds)) {
                $users = $userModel
                    ->select('id, first_name, last_name')
                    ->whereIn('id', $userIds)
                    ->findAll();

                foreach ($users as $u) {
                    $fullName = trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? ''));
                    $completedByNames[$u->id] = $fullName !== '' ? $fullName : 'N/B';
                }
            }

            foreach ($clearances as &$item) {
                $completedBy = $item['completed_by'] ?? null;
                $item['completed_by_name'] = $completedBy && isset($completedByNames[$completedBy])
                    ? $completedByNames[$completedBy]
                    : null;
            }
            unset($item);
        }

        $pendingRequired = $this->exitClearancesModel->countPendingRequired((int) $id);

        $allRequiredCompleted = $pendingRequired === 0;

        $view = $this->viewPrefix . 'clearance_certificate';
        $data = [
            'adminLink'            => $this->adminLink,
            'exit'                 => $exit,
            'employee'             => $employee,
            'employeeName'         => $employeeName,
            'clearances'           => $clearances,
            'allRequiredCompleted' => $allRequiredCompleted,
        ];

        return $this->render($view, $data);
    }

    public function clearanceCertificateModal(string $hashId)
    {
        $user = auth()->user();

        if (! $user || (! $user->can('exits.clearance') && ! $user->inGroup('superadmin'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to view clearance certificates.');
        }

        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $exit = $this->findExitByHashOrRedirect($hashId, __FUNCTION__);

        if (! is_array($exit)) {
            return $exit;
        }

        $id = (int) ($exit['id'] ?? 0);

        $employee = $employeesModel->find($exit['employee_id']);

        $employeeName = 'N/B';
        if ($employee) {
            $employeeUser = $userModel->find($employee->user_id);
            if ($employeeUser) {
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $employeeName = trim($firstName . ' ' . $lastName) ?: 'N/B';
            }
        }

        $this->ensureDefaultClearances((int) $id);

        $clearances = $this->exitClearancesModel->getClearancesForExitOrdered((int) $id);

        $completedByNames = [];

        if (! empty($clearances)) {
            $userIds = array_unique(array_filter(array_column($clearances, 'completed_by')));

            if (! empty($userIds)) {
                $users = $userModel
                    ->select('id, first_name, last_name')
                    ->whereIn('id', $userIds)
                    ->findAll();

                foreach ($users as $u) {
                    $fullName = trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? ''));
                    $completedByNames[$u->id] = $fullName !== '' ? $fullName : 'N/B';
                }
            }

            foreach ($clearances as &$item) {
                $completedBy = $item['completed_by'] ?? null;
                $item['completed_by_name'] = $completedBy && isset($completedByNames[$completedBy])
                    ? $completedByNames[$completedBy]
                    : null;
            }
            unset($item);
        }

        $pendingRequired = $this->exitClearancesModel->countPendingRequired((int) $id);

        $allRequiredCompleted = $pendingRequired === 0;

        $view = $this->viewPrefix . '_clearance_certificate_modal';
        $data = [
            'adminLink'            => $this->adminLink,
            'exit'                 => $exit,
            'employee'             => $employee,
            'employeeName'         => $employeeName,
            'clearances'           => $clearances,
            'allRequiredCompleted' => $allRequiredCompleted,
        ];

        return $this->render($view, $data);
    }

    public function clearanceList(string $hashId)
    {
        $user = auth()->user();

        if (! $user || (! $user->can('exits.clearance') && ! $user->inGroup('superadmin'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage exit clearances.');
        }

        $exit = $this->findExitByHashOrRedirect($hashId, __FUNCTION__);

        if (! is_array($exit)) {
            return $exit;
        }

        $exitId = (int) ($exit['id'] ?? 0);

        if (in_array(($exit['status'] ?? ''), ['pending_approval', 'interview_pending'], true)) {
            return redirect()->to($this->adminLink)->with('error', 'Exit interview must be completed before clearance.');
        }

        $this->ensureDefaultClearances($exitId);

        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $employeeName = 'N/B';
        $employee     = $employeesModel->find($exit['employee_id']);

        if ($employee) {
            $employeeUser = $userModel->find($employee->user_id);
            if ($employeeUser) {
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $employeeName = trim($firstName . ' ' . $lastName) ?: 'N/B';
            }
        }

        $clearances = $this->exitClearancesModel->getClearancesForExitOrdered((int) $exitId);

        $headDeptTitles = [];
        $canUpdateAll   = false;
        $isSuperAdmin   = $user && method_exists($user, 'inGroup') ? $user->inGroup('superadmin') : false;

        $currentEmployee = $employeesModel->getEmployeeByUserId((int) $user->id);

        if ($currentEmployee) {
            $departmentsModel = new DepartmentsModel();
            $headDepartments  = $departmentsModel->getDepartmentsByHeadEmployeeId((int) $currentEmployee->id);

            if (! empty($headDepartments)) {
                foreach ($headDepartments as $dept) {
                    $title = is_array($dept) ? ($dept['title'] ?? '') : ($dept->title ?? '');

                    if ($title !== '') {
                        $headDeptTitles[] = mb_strtoupper($title);
                    }
                }
            }
        }

        if ($isSuperAdmin) {
            $canUpdateAll = true;
            $headDeptTitles = [];
        }

        $pendingRequired = $this->exitClearancesModel->countPendingRequired((int) $exitId);

        $allRequiredCompleted = $pendingRequired === 0;

        $view = $this->viewPrefix . 'clearance';
        $data = [
            'adminLink'            => $this->adminLink,
            'exit'                 => $exit,
            'employeeName'         => $employeeName,
            'clearances'           => $clearances,
            'headDeptTitles'       => $headDeptTitles,
            'canUpdateAll'         => $canUpdateAll,
            'allRequiredCompleted' => $allRequiredCompleted,
        ];

        return $this->render($view, $data);
    }

    public function approve(int $id)
    {
        $user = auth()->user();

        $employeesModel = $this->employeesModel;
        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        if (! $user) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(403)
                    ->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized to approve exit requests.'));
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to approve exit requests.');
        }

        $exit = $this->exitsModel->find($id);

        if (! $exit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(404)
                    ->setBody(alert('danger', 'Exit request not found.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $isSupervisor = false;
        $employeeForExitId = (int) ($exit['employee_id'] ?? 0);
        if ($employeeForExitId > 0) {
            $employeeForExit = $employeesModel->find($employeeForExitId);
            if ($employeeForExit && ! empty($employeeForExit->supervisor_id)) {
                $isSupervisor = (int) $employeeForExit->supervisor_id === (int) $user->id;
            }
        }

        $canApproveAll = $user->inGroup('superadmin');

        if (! $canApproveAll && ! $isSupervisor) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(403)
                    ->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized to approve exit requests.'));
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to approve exit requests.');
        }

        if (($exit['status'] ?? '') !== 'pending_approval') {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(400)
                    ->setBody(alert('danger', 'Only exit requests pending approval can be approved.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Only exit requests pending approval can be approved.');
        }

        $comment = (string) $this->request->getPost('approval_comment');

        $update = [
            'status'           => 'clearing',
            'approved_by'      => $user->id,
            'approved_at'      => date('Y-m-d H:i:s'),
            'approval_comment' => $comment !== '' ? $comment : $exit['approval_comment'],
            'updated_by'       => $user->id,
        ];

        if (! $this->exitsModel->update($id, $update)) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(500)
                    ->setBody(alert('danger', 'Failed to approve exit request.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Failed to approve exit request.');
        }

        try {
            $employeeIdForDoc = (int) ($exit['employee_id'] ?? 0);
            $letterPathForDoc = trim((string) ($exit['letter_file'] ?? ''));

            if ($employeeIdForDoc > 0) {
                $documentsModel = new SystemDocumentsModel();
                $builder = $documentsModel
                    ->where('document_types', 'employees')
                    ->where('type_id', $employeeIdForDoc)
                    ->where('document_type', 'exit_letter');

                if ($letterPathForDoc !== '') {
                    $builder = $builder->where('path', $letterPathForDoc);
                }

                $builder->set([
                    'status'     => 'approved',
                    'updated_by' => (int) $user->id,
                    'updated_at' => date('Y-m-d H:i:s'),
                ])->update();
            }
        } catch (\Throwable $e) {
            log_message('error', 'Failed to update exit letter document status on approve: {message}', [
                'message' => $e->getMessage(),
            ]);
        }

        if ($this->request->isAJAX() || $isHtmx) {
            $selfEmployee   = $employeesModel->getEmployeeByUserId((int) $user->id);
            $selfEmployeeId = $selfEmployee ? (int) $selfEmployee->id : null;
            $exits          = $this->exitsModel->getExitsForReview($selfEmployeeId, $user->inGroup('superadmin'));

            $canReviewAll = $user->can('exits.all_access') || $user->inGroup('superadmin');

            $view = $this->viewPrefix . '_list_tbody_oob';
            $data = [
                'employee'          => $selfEmployee,
                'employeeFullName'  => null,
                'exits'             => $exits,
                'adminLink'         => $this->adminLink,
                'canReviewAll'      => $canReviewAll,
                'currentEmployeeId' => $selfEmployeeId,
            ];

            $body = (string) view($view, $data);

            if (stripos($body, 'id="modals-container"') === false) {
                $body .= '<div id="modals-container" hx-swap-oob="innerHTML"></div>';
            }

            helper('alert');
            $body .= alert('primary', 'Exit request approved.');

            return $this->response->setBody($body);
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request approved.');
    }

    public function terminate(int $id)
    {
        $user = auth()->user();

        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        if (! $user || (! $user->can('exits.terminate_employee') && ! $user->inGroup('superadmin'))) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(403)
                    ->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized to terminate exit requests.'));
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to terminate exit requests.');
        }

        $exit = $this->exitsModel->find($id);

        if (! $exit) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(404)
                    ->setBody(alert('danger', 'Exit request not found.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        if (($exit['status'] ?? '') !== 'completed') {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(400)
                    ->setBody(alert('danger', 'Only completed exits can be terminated.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Only completed exits can be terminated.');
        }

        $this->ensureDefaultClearances((int) $id);
        $pendingRequired = $this->exitClearancesModel->countPendingRequired((int) $id);
        if ($pendingRequired > 0) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(400)
                    ->setBody(alert('danger', 'You cannot terminate this exit while required clearance items are still pending.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'You cannot terminate this exit while required clearance items are still pending.');
        }

        $comment = (string) $this->request->getPost('approval_comment');

        $update = [
            'status'           => 'terminated',
            'approved_by'      => $user->id,
            'approved_at'      => date('Y-m-d H:i:s'),
            'approval_comment' => $comment !== '' ? $comment : $exit['approval_comment'],
            'updated_by'       => $user->id,
        ];

        if (! $this->exitsModel->update($id, $update)) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(500)
                    ->setBody(alert('danger', 'Failed to terminate exit request.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Failed to terminate exit request.');
        }

        $employeeId = (int) ($exit['employee_id'] ?? 0);

        if ($employeeId > 0) {
            $terminatedDate = $exit['last_working_date'] ?? date('Y-m-d');

            $parts = [];

            if (! empty($exit['exit_type'])) {
                $parts[] = 'Exit type: ' . $exit['exit_type'];
            }

            if (! empty($exit['reason_text'])) {
                $parts[] = 'Reason: ' . $exit['reason_text'];
            }

            if (! empty($update['approval_comment'])) {
                $parts[] = 'Comment: ' . $update['approval_comment'];
            }

            $terminatedReason = trim(implode(' | ', $parts));

            $employee = $employeesModel->find($employeeId);

            $employeesModel->update($employeeId, [
                'employment_status' => 'terminated',
                'terminated_date'   => $terminatedDate,
                'terminated_reason' => $terminatedReason !== '' ? $terminatedReason : null,
            ]);

            if ($employee && ! empty($employee->user_id)) {
                $userId = (int) $employee->user_id;

                $userModel->update($userId, [
                    'active'         => false,
                    'status_message' => 'Employment terminated on ' . $terminatedDate,
                ]);

                $userEntity = $userModel->find($userId);

                if ($userEntity) {
                    $userEntity->syncGroups('beta');
                }
            }
        }

        if ($this->request->isAJAX() || $isHtmx) {
            $selfEmployee   = $employeesModel->getEmployeeByUserId((int) $user->id);
            $selfEmployeeId = $selfEmployee ? (int) $selfEmployee->id : null;
            $exits          = $this->exitsModel->getExitsForReview($selfEmployeeId, $user->inGroup('superadmin'));

            $canReviewAll = $user->can('exits.all_access') || $user->inGroup('superadmin');

            $view = $this->viewPrefix . '_list_tbody_oob';
            $data = [
                'employee'          => $selfEmployee,
                'employeeFullName'  => null,
                'exits'             => $exits,
                'adminLink'         => $this->adminLink,
                'canReviewAll'      => $canReviewAll,
                'currentEmployeeId' => $selfEmployeeId,
            ];

            $body = (string) view($view, $data);

            if (stripos($body, 'id="modals-container"') === false) {
                $body .= '<div id="modals-container" hx-swap-oob="innerHTML"></div>';
            }

            helper('alert');
            $body .= alert('primary', 'Exit request terminated.');

            return $this->response->setBody($body);
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request terminated.');
    }

    public function reject(int $id)
    {
        $user = auth()->user();

        $employeesModel = $this->employeesModel;
        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        if (! $user) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized to reject exit requests.'));
            }
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to reject exit requests.');
        }

        $exit = $this->exitsModel->find($id);

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $canApproveAll = $user->can('exits.approve') || $user->inGroup('superadmin');

        $isSupervisor = false;
        $employeeForExitId = (int) ($exit['employee_id'] ?? 0);
        if ($employeeForExitId > 0) {
            $employeeForExit = $employeesModel->find($employeeForExitId);
            if ($employeeForExit && ! empty($employeeForExit->supervisor_id)) {
                $isSupervisor = (int) $employeeForExit->supervisor_id === (int) $user->id;
            }
        }

        $status = (string) ($exit['status'] ?? '');

        if ($status === 'completed') {
            if (! $canApproveAll) {
                if ($this->request->isAJAX() || $isHtmx) {
                    helper('alert');
                    return $this->response
                        ->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized to reject exit requests.'));
                }
                return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to reject exit requests.');
            }
        } else {
            if (! $canApproveAll && ! $isSupervisor) {
                if ($this->request->isAJAX() || $isHtmx) {
                    helper('alert');
                    return $this->response
                        ->setBody(alert('danger', lang('Bonfire.notAuthorized') ?? 'Not authorized to reject exit requests.'));
                }
                return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to reject exit requests.');
            }
        }

        if (! in_array($status, ['pending_approval', 'completed'], true)) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setBody(alert('danger', 'Only exit requests pending approval or completed can be rejected.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Only exit requests pending approval or completed can be rejected.');
        }

        $comment = (string) $this->request->getPost('approval_comment');

        $update = [
            'status'           => 'rejected',
            'approved_by'      => $user->id,
            'approved_at'      => date('Y-m-d H:i:s'),
            'approval_comment' => $comment !== '' ? $comment : $exit['approval_comment'],
            'updated_by'       => $user->id,
        ];

        if (! $this->exitsModel->update($id, $update)) {
            if ($this->request->isAJAX() || $isHtmx) {
                helper('alert');
                return $this->response
                    ->setStatusCode(500)
                    ->setBody(alert('danger', 'Failed to reject exit request.'));
            }
            return redirect()->to($this->adminLink)->with('error', 'Failed to reject exit request.');
        }

        if ($this->request->isAJAX() || $isHtmx) {
            $selfEmployee   = $employeesModel->getEmployeeByUserId((int) $user->id);
            $selfEmployeeId = $selfEmployee ? (int) $selfEmployee->id : null;
            $exits          = $this->exitsModel->getExitsForReview($selfEmployeeId, $user->inGroup('superadmin'));

            $canReviewAll = $user->can('exits.all_access') || $user->inGroup('superadmin');

            $view = $this->viewPrefix . '_list_tbody_oob';
            $data = [
                'employee'          => $selfEmployee,
                'employeeFullName'  => null,
                'exits'             => $exits,
                'adminLink'         => $this->adminLink,
                'canReviewAll'      => $canReviewAll,
                'currentEmployeeId' => $selfEmployeeId,
            ];

            $body = (string) view($view, $data);

            if (stripos($body, 'id="modals-container"') === false) {
                $body .= '<div id="modals-container" hx-swap-oob="innerHTML"></div>';
            }

            helper('alert');
            $body .= alert('primary', 'Exit request rejected.');

            return $this->response->setBody($body);
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request rejected.');
    }

    public function delete(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $canReviewAll = $user->can('exits.all_access') || $user->inGroup('superadmin');

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        $employee = $employeesModel->getEmployeeByUserId((int) $user->id);

        if (! $canReviewAll && ! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $canReviewAll
            ? $this->exitsModel->find($id)
            : $this->exitsModel->findExitForEmployee($id, (int) $employee->id);

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        if (! empty($exit['letter_file'])) {
            $normalizedPath = str_replace('\\', '/', trim($exit['letter_file'], '\\/'));
            if (strpos($normalizedPath, 'public/') === 0) {
                $normalizedPath = substr($normalizedPath, strlen('public/'));
            }
            $filePath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $normalizedPath);
            if (is_file($filePath)) {
                @unlink($filePath);
            }
        }

        if (! $this->exitsModel->delete($id)) {
            return redirect()->to($this->adminLink)->with('error', 'Failed to delete exit request.');
        }

        if ($this->request->isAJAX() || $isHtmx) {
            if ($canReviewAll) {
                $selfEmployee   = $employeesModel->getEmployeeByUserId((int) $user->id);
                $selfEmployeeId = $selfEmployee ? (int) $selfEmployee->id : null;
                $exits          = $this->exitsModel->getExitsForReview($selfEmployeeId, $user->inGroup('superadmin'));

                $view = $this->viewPrefix . '_list_tbody_oob';
                $data = [
                    'employee'          => $selfEmployee,
                    'employeeFullName'  => null,
                    'exits'             => $exits,
                    'adminLink'         => $this->adminLink,
                    'canReviewAll'      => true,
                    'currentEmployeeId' => $selfEmployeeId,
                ];

                $body = (string) view($view, $data);

                if (stripos($body, 'id="modals-container"') === false) {
                    $body .= '<div id="modals-container" hx-swap-oob="innerHTML"></div>';
                }

                helper('alert');
                $body .= alert('primary', 'Exit request deleted.');

                return $this->response->setBody($body);
            }

            $employeeUser     = $userModel->find($employee->user_id);
            $firstName        = trim($employeeUser->first_name ?? '');
            $lastName         = trim($employeeUser->last_name ?? '');
            $employeeFullName = trim($firstName . ' ' . $lastName);

            if ($employeeFullName === '') {
                $employeeFullName = 'N/B';
            }

            $exits = $this->exitsModel->getExitsForEmployee((int) $employee->id);

            $view = $this->viewPrefix . '_list_tbody_oob';
            $data = [
                'employee'          => $employee,
                'employeeFullName'  => $employeeFullName,
                'exits'             => $exits,
                'adminLink'         => $this->adminLink,
                'canReviewAll'      => false,
                'currentEmployeeId' => $employee->id ?? null,
            ];

            $body = (string) view($view, $data);

            if (stripos($body, 'id="modals-container"') === false) {
                $body .= '<div id="modals-container" hx-swap-oob="innerHTML"></div>';
            }

            helper('alert');
            $body .= alert('primary', 'Exit request deleted.');

            return $this->response->setBody($body);
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request deleted.');
    }

  
    public function updateClearance(int $id)
    {
        $user = auth()->user();

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        if (! $user || (! $user->can('exits.clearance') && ! $user->inGroup('superadmin'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage exit clearances.');
        }

        $item = $this->exitClearancesModel->find($id);

        if (! $item) {
            if ($isHtmx || $this->request->isAJAX()) {
                return $this->response
                    ->setStatusCode(404)
                    ->setBody('<div class="alert alert-danger mb-0">Clearance item not found.</div>');
            }
            return redirect()->to($this->adminLink)->with('error', 'Clearance item not found.');
        }

        $exitId = (int) $item['employee_exit_id'];
        $exit   = $this->exitsModel->find($exitId);

        $redirectHash = $exit['hash_id'] ?? null;
        if ($redirectHash === null || $redirectHash === '') {
            $redirectHash = (string) $exitId;
        }

        $employeesModel  = $this->employeesModel;
        $currentEmployee = $employeesModel->getEmployeeByUserId((int) $user->id);

        if ($currentEmployee) {
            $departmentsModel = new DepartmentsModel();
            $headDepartments  = $departmentsModel->getDepartmentsByHeadEmployeeId((int) $currentEmployee->id);

            if (! empty($headDepartments)) {
                $headDeptTitles = [];

                foreach ($headDepartments as $dept) {
                    $title = is_array($dept) ? ($dept['title'] ?? '') : ($dept->title ?? '');

                    if ($title !== '') {
                        $headDeptTitles[] = mb_strtoupper($title);
                    }
                }

                if (! empty($headDeptTitles)) {
                    $itemType = mb_strtoupper((string) ($item['item_type'] ?? ''));

                    if (! in_array($itemType, $headDeptTitles, true)) {
                        return redirect()->to($this->adminLink . 'clearance/list/' . $redirectHash)
                            ->with('error', 'You are not allowed to update this clearance item.');
                    }
                }
            }
        }

        $status = (string) $this->request->getPost('status');
        $notes  = (string) $this->request->getPost('notes');

        if (! in_array($status, ['pending', 'completed', 'waived'], true)) {
            return redirect()->to($this->adminLink . 'clearance/list/' . $redirectHash)->with('error', 'Invalid clearance status.');
        }

        if ($status === 'completed') {
            $blockingItems = $this->getBlockingPriorClearances($item);

            if (! empty($blockingItems)) {
                $labels = [];

                foreach ($blockingItems as $blocking) {
                    $dept  = trim((string) ($blocking['item_type'] ?? ''));
                    $label = trim((string) ($blocking['label'] ?? ''));

                    $parts = [];

                    if ($dept !== '') {
                        $parts[] = mb_strtoupper($dept);
                    }

                    if ($label !== '') {
                        $parts[] = $label;
                    }

                    if (! empty($parts)) {
                        $labels[] = implode(' - ', $parts);
                    }
                }

                $labels = array_unique($labels);

                $detail = '';
                if (! empty($labels)) {
                    $detail = ' Blocking items: ' . implode(', ', $labels) . '.';
                }

                return redirect()->to($this->adminLink . 'clearance/list/' . $redirectHash)
                    ->with('error', 'You cannot complete this clearance item before all higher-priority items are completed or waived.' . $detail);
            }
        }

        $updateData = [
            'status' => $status,
            'notes'  => $notes,
        ];

        if ($status === 'completed') {
            $updateData['completed_by'] = $user->id;
            $updateData['completed_at'] = date('Y-m-d H:i:s');
        } else {
            $updateData['completed_by'] = null;
            $updateData['completed_at'] = null;
        }

        if (! $this->exitClearancesModel->update($id, $updateData)) {
            return redirect()->to($this->adminLink . 'clearance/list/' . $redirectHash)->with('error', 'Failed to update clearance item.');
        }

        $this->updateExitStatusBasedOnClearance($exitId);

        if ($isHtmx || $this->request->isAJAX()) {
            $updatedItem = $this->exitClearancesModel->find($id);
            $newStatus   = (string) ($updatedItem['status'] ?? $status);
            $newNotes    = (string) ($updatedItem['notes'] ?? $notes);

            $statusKey = strtolower(trim($newStatus));
            $badgeClass = match ($statusKey) {
                'completed' => 'bg-success',
                'waived'    => 'bg-warning text-dark',
                'pending'   => 'bg-secondary',
                default     => 'bg-secondary',
            };

            $body = '';

            $body .= '<span id="clearance-status-' . (int) $id . '" hx-swap-oob="outerHTML" class="badge ' . esc($badgeClass) . '">' . esc($newStatus) . '</span>';
            $body .= '<td id="clearance-notes-' . (int) $id . '" hx-swap-oob="outerHTML">' . esc($newNotes) . '</td>';
            $body .= '<div id="modals-container" hx-swap-oob="innerHTML"></div>';

            helper('alert');
            $body .= alert('primary', 'Clearance item updated.');

            return $this->response->setBody($body);
        }

        return redirect()->to($this->adminLink . 'clearance/list/' . $redirectHash)->with('primary', 'Clearance item updated.');
    }

    public function confirmUpdateClearanceByHash(string $hashId)
    {
        $user = auth()->user();

        

        $hashId = trim((string) $hashId);
      

        $exit = $this->exitsModel->findByHashId($hashId);
     
        $itemIdRaw = trim((string) $this->request->getGetPost('item_id'));
   

        $itemId = (int) $itemIdRaw;
        $item   = $this->exitClearancesModel->find($itemId);
    

   

        $status = (string) $this->request->getGetPost('status');
        $notes  = (string) $this->request->getGetPost('notes');

        $view = $this->viewPrefix . '_clearance_update_confirm';
        $data = [
            'adminLink' => $this->adminLink,
            'item'      => $item,
            'status'    => $status,
            'notes'     => $notes,
            'exit_hash' => (string) ($exit['hash_id'] ?? $hashId),
        ];

        return $this->render($view, $data);
    }

    public function confirmDelete(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;

        $canReviewAll = $user->can('exits.all_access') || $user->inGroup('superadmin');

        $employee = $employeesModel->getEmployeeByUserId((int) $user->id);

        if (! $canReviewAll && ! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $canReviewAll
            ? $this->exitsModel->find($id)
            : $this->exitsModel->findExitForEmployee($id, (int) $employee->id);

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $view = $this->viewPrefix . '_delete_confirm';
        $data = [
            'adminLink' => $this->adminLink,
            'exit'      => $exit,
        ];

        return $this->render($view, $data);
    }

    public function exitProfile(string $hashId)
    {
        $user = auth()->user();

        if (! $user || (! $user->can('exits.exit_profile') && ! $user->inGroup('superadmin'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to view exit profiles.');
        }

        $exit = $this->findExitByHashOrRedirect($hashId, __FUNCTION__);

        if (! is_array($exit)) {
            return $exit;
        }

        $exitId = (int) ($exit['id'] ?? 0);

        $employeesModel       = $this->employeesModel;
        $leaveBalanceModel    = new LeaveBalanceModel();
        $leavesModel          = new LeavesModel();
        $loansModel           = new LoansModel();
        $vehicleAssignModel   = new VehicleAssignmentModel();
        $vehiclesModel        = new VehiclesModel();
        $userModel            = $this->userModel;

        $employee = $employeesModel->find($exit['employee_id']);

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Employee record not found for this exit.');
        }

        $employeeUser = $userModel->find($employee->user_id ?? null);
        $employeeName = 'N/B';
        if ($employeeUser) {
            $firstName    = trim($employeeUser->first_name ?? '');
            $lastName     = trim($employeeUser->last_name ?? '');
            $employeeName = trim($firstName . ' ' . $lastName) ?: 'N/B';
        }

        $latestLeaveBalance = $leaveBalanceModel
            ->where('employee_id', $employee->id)
            ->orderBy('created_at', 'DESC')
            ->first();

        $employeeLeaves = $leavesModel
            ->select('leaves.*, leave_types.name as leave_type_name')
            ->join('leave_types', 'leave_types.id = leaves.leave_type_id', 'left')
            ->where('leaves.employee_id', $employee->id)
            ->where('leaves.status', 'approved')
            ->orderBy('leaves.submitted_at', 'DESC')
            ->findAll();

        $activeLoans = $loansModel->getActiveLoans($employee->id);

        $activeVehicleAssignments = $vehicleAssignModel->getActiveVehicleAssignments($employee->id);

        $payrollSummary = null;
        $paidPayrolls   = [];
        try {
            $lastDate = $exit['last_working_date'] ?? null;

            $payrollSheetsModel = new PayrollSheetsModel();

            $sheet = null;

            if (! empty($lastDate)) {
                $sheet = $payrollSheetsModel->getSheetWithPeriodForEmployeeCoveringDate((int) $employee->id, (string) $lastDate);

                if (! $sheet) {
                    $sheet = $payrollSheetsModel->getLatestSheetWithPeriodForEmployeeEndingBeforeOrOnDate((int) $employee->id, (string) $lastDate);
                }
            }

            if (! $sheet) {
                $sheet = $payrollSheetsModel->getLatestSheetWithPeriodForEmployee((int) $employee->id);
            }

            if ($sheet) {
                $payrollSummary = [
                    'basic_salary'      => $sheet['basic_salary'] ?? null,
                    'overtime_pay'      => $sheet['overtime_pay'] ?? null,
                    'commission'        => $sheet['commission_and_incentive'] ?? null,
                    'pension_employee'  => $sheet['pension_employee_amount'] ?? null,
                    'pension_employer'  => $sheet['pension_employer_amount'] ?? null,
                    'provident_total'   => $sheet['provident_fund_total_deposited'] ?? null,
                    'gross_pay'         => $sheet['gross_pay'] ?? null,
                    'absence_deduction' => $sheet['absence_deduction'] ?? null,
                    'income_tax'        => $sheet['income_tax'] ?? null,
                    'cost_sharing'      => $sheet['cost_sharing'] ?? null,
                    'life_insurance'    => $sheet['life_insurance'] ?? null,
                    'labour_union'      => $sheet['labour_union'] ?? null,
                    'penalty'           => $sheet['penalty'] ?? null,
                    'other_deductions'  => $sheet['other_deductions'] ?? null,
                    'total_deductions'  => $sheet['total_deductions'] ?? null,
                    'net_pay'           => $sheet['net_pay'] ?? null,
                    'status'            => $sheet['status'] ?? null,
                    'period_id'         => $sheet['payroll_period_id'] ?? null,
                    'period_name'       => $sheet['period_name'] ?? null,
                    'period_start_date' => $sheet['start_date'] ?? null,
                    'period_end_date'   => $sheet['end_date'] ?? null,
                ];
            }

            $paidPayrolls = $payrollSheetsModel->getPaidSheetsWithPeriodForEmployee((int) $employee->id);
        } catch (\Throwable $e) {
            $payrollSummary = null;
            $paidPayrolls   = [];
        }

        $documentsModel = new DocumentsModel();
        $personalGuarantorDocument = $documentsModel->getEmployeePersonalGuarantorDocument((int) $employee->id);

        $questionnaire = $this->exitQuestionAnswersModel->getByExitId((int) $exitId);

        $questionnaireAnsweredByName  = null;
        $questionnaireConductedByName = null;

        $userModel = $this->userModel;

        if ($questionnaire && ! empty($questionnaire['answered_by_user_id'])) {
            $aUserId = (int) $questionnaire['answered_by_user_id'];

            if ($aUserId > 0) {
                $aUser = $userModel->find($aUserId);

                if ($aUser) {
                    $firstName = trim($aUser->first_name ?? '');
                    $lastName  = trim($aUser->last_name ?? '');
                    $fullName  = trim($firstName . ' ' . $lastName);

                    $questionnaireAnsweredByName = $fullName !== '' ? $fullName : null;
                }
            }
        }

        if ($questionnaire && ! empty($questionnaire['conducted_by_user_id'])) {
            $cUserId = (int) $questionnaire['conducted_by_user_id'];

            if ($cUserId > 0) {
                $cUser = $userModel->find($cUserId);

                if ($cUser) {
                    $firstName = trim($cUser->first_name ?? '');
                    $lastName  = trim($cUser->last_name ?? '');
                    $fullName  = trim($firstName . ' ' . $lastName);

                    $questionnaireConductedByName = $fullName !== '' ? $fullName : null;
                }
            }
        }

        $view = $this->viewPrefix . 'exit_profile';
        $data = [
            'adminLink'                    => $this->adminLink,
            'exit'                         => $exit,
            'employee'                     => $employee,
            'employeeName'                 => $employeeName,
            'latestLeaveBalance'           => $latestLeaveBalance,
            'employeeLeaves'               => $employeeLeaves,
            'activeLoans'                  => $activeLoans,
            'activeVehicleAssignments'     => $activeVehicleAssignments,
            'payrollSummary'               => $payrollSummary,
            'paidPayrolls'                 => $paidPayrolls,
            'personalGuarantorDocument'    => $personalGuarantorDocument,
            'questionnaire'                => $questionnaire,
            'questionnaireAnsweredByName'  => $questionnaireAnsweredByName,
            'questionnaireConductedByName' => $questionnaireConductedByName,
        ];

        return $this->render($view, $data);
    }

    public function exitQuestionnaire(string $hashId)
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to view exit questionnaires.');
        }

        $exit = $this->findExitByHashOrRedirect($hashId, __FUNCTION__);

        if (! is_array($exit)) {
            return $exit;
        }

        $exitId = (int) ($exit['id'] ?? 0);

        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $employee = $employeesModel->find($exit['employee_id']);

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Employee record not found for this exit.');
        }

        $employeeUser = $userModel->find($employee->user_id ?? null);
        $employeeName = 'N/B';
        if ($employeeUser) {
            $firstName    = trim($employeeUser->first_name ?? '');
            $lastName     = trim($employeeUser->last_name ?? '');
            $employeeName = trim($firstName . ' ' . $lastName) ?: 'N/B';
        }

        $canReviewAll = $user->can('exits.all_access') || $user->inGroup('superadmin');

        if (! $canReviewAll) {
            $currentEmployee = $employeesModel->getEmployeeByUserId((int) $user->id);

            if (! $currentEmployee || (int) $currentEmployee->id !== (int) $exit['employee_id']) {
                return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to fill this exit questionnaire.');
            }
        }

        $questionnaire = $this->exitQuestionAnswersModel->getByExitId((int) $exitId);

        helper('form');

        $view = $this->viewPrefix . '_exit_questionnaire_modal';
        $data = [
            'adminLink'     => $this->adminLink,
            'exit'          => $exit,
            'employee'      => $employee,
            'employeeName'  => $employeeName,
            'questionnaire' => $questionnaire,
        ];

        return $this->render($view, $data);
    }

    public function clearanceTemplates()
    {
        $user = auth()->user();

        if (! $user || (! $user->can('exits.clearance_templates') && ! $user->inGroup('superadmin'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage clearance templates.');
        }

        $templates = $this->exitClearanceTemplatesModel->getTemplatesOrdered();

        $departmentsModel = new DepartmentsModel();
        $departments      = $departmentsModel->getApprovedDepartments();

        $view = $this->viewPrefix . 'clearance_templates';
        $data = [
            'adminLink'   => $this->adminLink,
            'templates'   => $templates,
            'departments' => $departments,
        ];

        return $this->render($view, $data);
    }

    public function saveClearanceTemplate()
    {
        $user = auth()->user();

        if (! $user || (! $user->can('exits.clearance_templates') && ! $user->inGroup('superadmin'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage clearance templates.');
        }

        $id         = (int) ($this->request->getPost('id') ?? 0);
        $itemType   = trim((string) $this->request->getPost('item_type'));
        $label      = trim((string) $this->request->getPost('label'));
        $priority   = (int) ($this->request->getPost('priority') ?? 1);
        $isRequired = $this->request->getPost('is_required') ? 1 : 0;
        $isActive   = $this->request->getPost('is_active') ? 1 : 0;

        if ($itemType === '' || $label === '' || $priority < 1) {
            return redirect()->to($this->adminLink . 'clearance/templates')->with('error', 'Item type, label and priority are required.');
        }

        $data = [
            'item_type'   => $itemType,
            'label'       => $label,
            'priority'    => $priority,
            'is_required' => $isRequired,
            'is_active'   => $isActive,
        ];

        if ($id > 0) {
            $this->exitClearanceTemplatesModel->update($id, $data);
        } else {
            $this->exitClearanceTemplatesModel->insert($data);
        }

        $isHtmx = strtolower($this->request->getHeaderLine('HX-Request')) === 'true';

        if ($this->request->isAJAX() || $isHtmx) {
            $templates = $this->exitClearanceTemplatesModel->getTemplatesOrdered();

            $view = $this->viewPrefix . '_clearance_templates_tbody_oob';
            $data = [
                'adminLink'  => $this->adminLink,
                'templates'  => $templates,
                'departments' => [],
            ];

            $body = (string) view($view, $data);

            helper('alert');
            $body .= alert('primary', 'Clearance template saved.');

            return $this->response->setBody($body);
        }

        return redirect()->to($this->adminLink . 'clearance/templates')->with('primary', 'Clearance template saved.');
    }

    public function deleteClearanceTemplate(int $id)
    {
        $user = auth()->user();

        if (! $user || (! $user->can('exits.clearance_templates') && ! $user->inGroup('superadmin'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage clearance templates.');
        }

        if ($id > 0) {
            $this->exitClearanceTemplatesModel->delete($id);
        }

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        if ($this->request->isAJAX() || $isHtmx) {
            $templates = $this->exitClearanceTemplatesModel->getTemplatesOrdered();

            $view = $this->viewPrefix . '_clearance_templates_tbody_oob';
            $data = [
                'adminLink'   => $this->adminLink,
                'templates'   => $templates,
                'departments' => [],
            ];

            $body = (string) view($view, $data);
            if (stripos($body, 'id="modals-container"') === false) {
                $body .= '<div id="modals-container" hx-swap-oob="innerHTML"></div>';
            }

            helper('alert');
            $body .= alert('primary', 'Clearance template deleted.');

            return $this->response->setBody($body);
        }

        return redirect()->to($this->adminLink . 'clearance/templates')->with('primary', 'Clearance template deleted.');
    }

    public function confirmDeleteClearanceTemplate(int $id)
    {
        $user = auth()->user();

        if (! $user || (! $user->can('exits.clearance_templates') && ! $user->inGroup('superadmin'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage clearance templates.');
        }

        $template = $this->exitClearanceTemplatesModel->find($id);

        if (! $template) {
            return redirect()->to($this->adminLink . 'clearance/templates')->with('error', 'Clearance template not found.');
        }

        $view = $this->viewPrefix . '_delete_clearance_template_modal';
        $data = [
            'adminLink' => $this->adminLink,
            'template'  => $template,
        ];

        return $this->render($view, $data);
    }

    protected function ensureDefaultClearances(int $exitId): void
    {
        $existingCount = $this->exitClearancesModel->countForExit($exitId);

        if ($existingCount > 0) {
            return;
        }

        $templates = $this->exitClearanceTemplatesModel->getActiveTemplatesOrdered();

        if (empty($templates)) {
            return;
        }

        foreach ($templates as $template) {
            $this->exitClearancesModel->insert([
                'employee_exit_id' => $exitId,
                'item_type'        => $template['item_type'],
                'label'            => $template['label'],
                'is_required'      => (int) ($template['is_required'] ?? 1),
                'priority'         => (int) ($template['priority'] ?? 1),
                'status'           => 'pending',
            ]);
        }
    }


    protected function hasBlockingPriorClearances(array $item): bool
    {
        $currentPriority = (int) ($item['priority'] ?? 1);

        if ($currentPriority <= 1) {
            return false;
        }

        return $this->exitClearancesModel->hasBlockingPriorRequiredClearances((int) $item['employee_exit_id'], $currentPriority);
    }

    protected function getBlockingPriorClearances(array $item): array
    {
        $currentPriority = (int) ($item['priority'] ?? 1);

        if ($currentPriority <= 1) {
            return [];
        }

        return $this->exitClearancesModel->getBlockingPriorClearances((int) $item['employee_exit_id'], $currentPriority);
    }


    protected function updateExitStatusBasedOnClearance(int $exitId): void
    {
        $exit = $this->exitsModel->find($exitId);

        if (! $exit) {
            return;
        }

        if (in_array($exit['status'], ['terminated', 'rejected', 'pending_approval', 'interview_pending'], true)) {
            return;
        }

        $pendingRequired = $this->exitClearancesModel->countPendingRequired($exitId);

        $newStatus = $pendingRequired > 0 ? 'clearing' : 'completed';

        if ($exit['status'] !== $newStatus) {
            $this->exitsModel->update($exitId, [
                'status' => $newStatus,
            ]);
        }
    }

    public function saveExitQuestionnaire(string $hashId)
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to submit exit questionnaires.');
        }

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        $exit = $this->findExitByHashOrRedirect($hashId, __FUNCTION__);

        if (! is_array($exit)) {
            return $exit;
        }

        $exitId = (int) ($exit['id'] ?? 0);

        $employeesModel = $this->employeesModel;

        $canReviewAll = $user->can('exits.all_access') ||  $user->inGroup('superadmin');

        if (! $canReviewAll) {
            $currentEmployee = $employeesModel->getEmployeeByUserId((int) $user->id);

            if (! $currentEmployee || (int) $currentEmployee->id !== (int) $exit['employee_id']) {
                return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to submit this exit questionnaire.');
            }
        }

        $content = (string) $this->request->getPost('answer_text');

        $existing = $this->exitQuestionAnswersModel->getByExitId((int) $exitId);

        $employee       = $employeesModel->find($exit['employee_id'] ?? null);
        $employeeUserId = $employee ? (int) ($employee->user_id ?? 0) : null;

        $data = [
            'employee_exit_id'    => $exitId,
            'answer_text'         => $content !== '' ? $content : null,
            'answered_by_user_id' => $employeeUserId,
            'answered_at'         => $existing['answered_at'] ?? date('Y-m-d H:i:s'),
        ];

        if ($canReviewAll) {
            $data['conducted_by_user_id'] = $user->id;
            $data['conducted_at']         = date('Y-m-d H:i:s');
        } elseif ($existing) {
            if (array_key_exists('conducted_by_user_id', $existing)) {
                $data['conducted_by_user_id'] = $existing['conducted_by_user_id'];
            }
            if (array_key_exists('conducted_at', $existing)) {
                $data['conducted_at'] = $existing['conducted_at'];
            }
        }

        if ($existing) {
            $this->exitQuestionAnswersModel->update((int) $existing['id'], $data);
        } else {
            $this->exitQuestionAnswersModel->insert($data);
        }

        if ($this->request->isAJAX() || $isHtmx) {
            return $this->response
                ->setHeader('HX-Redirect', (string) $this->adminLink)
                ->setBody('');
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit questionnaire saved.');
    }

    public function exitInterview(string $hashId)
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to view exit interviews.');
        }

        $exit = $this->findExitByHashOrRedirect($hashId, __FUNCTION__);

        if (! is_array($exit)) {
            return $exit;
        }

        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $employee = $employeesModel->find($exit['employee_id'] ?? null);

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Employee record not found for this exit.');
        }

        if (! ($user->can('exits.exit_interview') || $user->inGroup('superadmin'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to fill this exit interview.');
        }

        $employeeUser = $userModel->find($employee->user_id ?? null);
        $employeeName = 'N/B';
        if ($employeeUser) {
            $firstName    = trim($employeeUser->first_name ?? '');
            $lastName     = trim($employeeUser->last_name ?? '');
            $employeeName = trim($firstName . ' ' . $lastName) ?: 'N/B';
        }

        $interviewsModel = new ExitInterviewsModel();
        $interview = $interviewsModel
            ->where('employee_exit_id', (int) ($exit['id'] ?? 0))
            ->orderBy('id', 'DESC')
            ->first();

        helper('form');

        $view = $this->viewPrefix . '_exit_interview_modal';
        $data = [
            'adminLink'     => $this->adminLink,
            'exit'          => $exit,
            'employee'      => $employee,
            'employeeName'  => $employeeName,
            'interview'     => $interview,
        ];

        return $this->render($view, $data);
    }

    public function saveExitInterview(int $id)
    {
        $user = auth()->user();

        if (! $user || (! $user->can('exits.exit_interview') && ! $user->inGroup('superadmin'))) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to submit exit interviews.');
        }

        $hxHeader = $this->request->getHeaderLine('HX-Request');
        if ($hxHeader === '') {
            $hxHeader = $this->request->getHeaderLine('Hx-Request');
        }
        $isHtmx = ($hxHeader !== '' && strtolower($hxHeader) !== 'false')
            || $this->request->hasHeader('HX-Request')
            || $this->request->hasHeader('Hx-Request')
            || (isset($_SERVER['HTTP_HX_REQUEST']) && strtolower((string) $_SERVER['HTTP_HX_REQUEST']) === 'true');

        $exit = $this->exitsModel->find($id);

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $exitId = (int) ($exit['id'] ?? 0);

        $interviewsModel = new ExitInterviewsModel();
        $existing        = $interviewsModel
            ->where('employee_exit_id', $exitId)
            ->orderBy('id', 'DESC')
            ->first();

        $attachmentPath = $existing['attachment_path'] ?? null;
        $attachmentFile = $this->request->getFile('attachment_file');

        if ($attachmentFile && $attachmentFile->isValid() && ! $attachmentFile->hasMoved()) {
            $newName    = $attachmentFile->getRandomName();
            $uploadPath = FCPATH . 'uploads/documents/exit_interviews';

            if (! is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if ($attachmentFile->move($uploadPath, $newName)) {
                $attachmentPath = 'uploads/documents/exit_interviews/' . $newName;
            }
        }

        $data = [
            'employee_exit_id'    => $exitId,
            'conducted_by'        => (int) $user->id,
            'conducted_at'        => date('Y-m-d H:i:s'),
            'reason_for_leaving'  => (string) $this->request->getPost('reason_for_leaving'),
            'feedback'            => (string) $this->request->getPost('feedback'),
            'issues_faced'        => (string) $this->request->getPost('issues_faced'),
            'suggestions'         => (string) $this->request->getPost('suggestions'),
            'satisfaction_rating' => (int) ($this->request->getPost('satisfaction_rating') ?? 0),
            'attachment_path'     => $attachmentPath,
        ];

        if ($existing) {
            $interviewsModel->update((int) $existing['id'], $data);
        } else {
            $interviewsModel->insert($data);
        }

        $this->exitsModel->update($exitId, [
            'status'     => 'completed',
            'updated_by' => (int) $user->id,
        ]);

        if ($this->request->isAJAX() || $isHtmx) {
            $employeesModel = $this->employeesModel;
            $selfEmployee   = $employeesModel->getEmployeeByUserId((int) $user->id);
            $selfEmployeeId = $selfEmployee ? (int) $selfEmployee->id : null;

            $canReviewAll = $user->can('exits.all_access') || $user->inGroup('superadmin');

            $exits = $canReviewAll
                ? $this->exitsModel->getExitsForReview($selfEmployeeId, $user->inGroup('superadmin'))
                : ($selfEmployeeId ? $this->exitsModel->getExitsForEmployee((int) $selfEmployeeId) : []);

            $view = $this->viewPrefix . '_list_tbody_oob';
            $data = [
                'employee'          => $selfEmployee,
                'employeeFullName'  => null,
                'exits'             => $exits,
                'adminLink'         => $this->adminLink,
                'canReviewAll'      => $canReviewAll,
                'currentEmployeeId' => $selfEmployeeId,
            ];

            $body = (string) view($view, $data);

            if (stripos($body, 'id="modals-container"') === false) {
                $body .= '<div id="modals-container" hx-swap-oob="innerHTML"></div>';
            }

            helper('alert');
            $body .= alert('primary', 'Exit interview saved.');

            return $this->response->setBody($body);
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit interview saved.');
    }
}
