<?php

namespace App\Modules\Hr\Controllers;

use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Hr\Models\DocumentsModel;
use App\Modules\Hr\Models\ExitsModel;
use App\Modules\Hr\Models\ExitClearancesModel;
use App\Modules\Hr\Models\ExitClearanceTemplatesModel;
use App\Modules\Hr\Models\ExitQuestionAnswersModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Hr\Models\LeaveBalanceModel;
use App\Modules\Hr\Models\LeavesModel;
use App\Modules\Payroll\Models\VehiclesModel;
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

    protected function findExitByHashOrRedirect(string $hashId)
    {
        $hashId = trim($hashId);

        if ($hashId === '') {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $exit = $this->exitsModel->where('hash_id', $hashId)->first();

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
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

        $canReviewAll = $user && $user->can('exits.approve');

        if ($canReviewAll) {
            $selfEmployee = $employeesModel->where('employees.user_id', $user->id)->first();

            $builder = $this->exitsModel
                ->select("employee_exits.*, CONCAT(COALESCE(users.first_name, ''), ' ', COALESCE(users.last_name, '')) AS employee_name")
                ->join('employees', 'employees.id = employee_exits.employee_id')
                ->join('users', 'users.id = employees.user_id', 'left');

            if ($selfEmployee) {
                $builder = $builder
                    ->groupStart()
                        ->where('employee_exits.status !=', 'draft')
                        ->orWhere('employee_exits.employee_id', $selfEmployee->id)
                    ->groupEnd();
            } else {
                $builder = $builder->where('employee_exits.status !=', 'draft');
            }

            $exits = $builder
                ->orderBy('employee_exits.requested_at', 'DESC')
                ->findAll();

            return $this->render($this->viewPrefix . 'list', [
                'employee'          => $selfEmployee,
                'employeeFullName'  => null,
                'exits'             => $exits,
                'adminLink'         => $this->adminLink,
                'canReviewAll'      => true,
                'currentEmployeeId' => $selfEmployee->id ?? null,
            ]);
        }

        $employee = $employeesModel->where('employees.user_id', $user->id)->first();

        if (! $employee) {
            return redirect()->to(ADMIN_AREA)->with('error', 'No employee record found for current user.');
        }

        $employeeUser = $userModel->where('id', $employee->user_id)->first();
        $firstName    = trim($employeeUser->first_name ?? '');
        $lastName     = trim($employeeUser->last_name ?? '');
        $employeeFullName = trim($firstName . ' ' . $lastName);

        if ($employeeFullName === '') {
            $employeeFullName = 'N/B';
        }

        $exits = $this->exitsModel
            ->where('employee_id', $employee->id)
            ->orderBy('requested_at', 'DESC')
            ->findAll();

        return $this->render($this->viewPrefix . 'list', [
            'employee'          => $employee,
            'employeeFullName'  => $employeeFullName,
            'exits'             => $exits,
            'adminLink'         => $this->adminLink,
            'canReviewAll'      => false,
            'currentEmployeeId' => $employee->id ?? null,
        ]);
    }

    public function requestExit(string $hashId)
    {
        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $employee = $employeesModel->where('employees.hash_id', $hashId)->first();

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Employee not found.');
        }

        $user = $userModel->where('id', $employee->user_id)->first();

        $firstName = trim($user->first_name ?? '');
        $lastName  = trim($user->last_name ?? '');
        $fullName  = trim($firstName . ' ' . $lastName);

        helper('form');

        return $this->render($this->viewPrefix . '_request_exit', [
            'employee'  => $employee,
            'fullName'  => $fullName,
            'adminLink' => $this->adminLink,
            'action'    => $this->adminLink . 'request-approval/' . $employee->hash_id,
        ]);
    }

    public function requestApproval(string $hashId)
    {
        $employeesModel = $this->employeesModel;

        $employee = $employeesModel->where('employees.hash_id', $hashId)->first();

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Employee not found.');
        }

        $userId = auth()->user()->id;

        $letterPath = null;
        $letterFile = $this->request->getFile('letter_file');

        if ($letterFile && $letterFile->isValid() && ! $letterFile->hasMoved()) {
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
        }

        $data = [
            'employee_id'       => $employee->id,
            'exit_type'         => $this->request->getPost('exit_type') ?: 'resignation',
            'requested_at'      => date('Y-m-d H:i:s'),
            'last_working_date' => $this->request->getPost('last_working_date'),
            'reason_text'       => $this->request->getPost('reason_text'),
            'letter_file'       => $letterPath,
            'status'            => 'draft',
            'created_by'        => $userId,
            'updated_by'        => $userId,
        ];

        if (! $this->exitsModel->insert($data)) {
            return redirect()->to($this->adminLink)->with('error', 'Failed to save exit request.');
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request saved as draft.');
    }

    public function edit(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $employee = $employeesModel->where('employees.user_id', $user->id)->first();

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $this->exitsModel
            ->where('id', $id)
            ->where('employee_id', $employee->id)
            ->first();

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $employeeUser = $userModel->where('id', $employee->user_id)->first();
        $firstName    = trim($employeeUser->first_name ?? '');
        $lastName     = trim($employeeUser->last_name ?? '');
        $fullName     = trim($firstName . ' ' . $lastName);

        if ($fullName === '') {
            $fullName = 'N/B';
        }

        helper('form');

        return $this->render($this->viewPrefix . '_request_exit', [
            'employee'  => $employee,
            'fullName'  => $fullName,
            'adminLink' => $this->adminLink,
            'exit'      => $exit,
            'action'    => $this->adminLink . 'update/' . $exit['id'],
        ]);
    }

    public function update(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;

        $employee = $employeesModel->where('employees.user_id', $user->id)->first();

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $this->exitsModel
            ->where('id', $id)
            ->where('employee_id', $employee->id)
            ->first();

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $updateData = [
            'exit_type'         => $this->request->getPost('exit_type') ?: $exit['exit_type'],
            'last_working_date' => $this->request->getPost('last_working_date'),
            'reason_text'       => $this->request->getPost('reason_text'),
            'updated_by'        => $user->id,
        ];

        $letterFile = $this->request->getFile('letter_file');

        if ($letterFile && $letterFile->isValid() && ! $letterFile->hasMoved()) {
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

        $employee = $employeesModel->where('employees.user_id', $user->id)->first();

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $this->exitsModel
            ->where('id', $id)
            ->where('employee_id', $employee->id)
            ->first();

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        if (($exit['status'] ?? '') !== 'draft') {
            return redirect()->to($this->adminLink)->with('error', 'Only draft exit requests can be submitted.');
        }

        $employeeUser = $userModel->where('id', $employee->user_id)->first();
        $firstName    = trim($employeeUser->first_name ?? '');
        $lastName     = trim($employeeUser->last_name ?? '');
        $fullName     = trim($firstName . ' ' . $lastName);

        if ($fullName === '') {
            $fullName = 'N/B';
        }

        return $this->render($this->viewPrefix . '_request_exit_confirm', [
            'employee'  => $employee,
            'fullName'  => $fullName,
            'adminLink' => $this->adminLink,
            'exit'      => $exit,
        ]);
    }

    public function submitRequest(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;

        $employee = $employeesModel->where('employees.user_id', $user->id)->first();

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $this->exitsModel
            ->where('id', $id)
            ->where('employee_id', $employee->id)
            ->first();

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        if (($exit['status'] ?? '') !== 'draft') {
            return redirect()->to($this->adminLink)->with('error', 'Only draft exit requests can be submitted.');
        }

        $updateData = [
            'status'       => 'submitted',
            'requested_at' => date('Y-m-d H:i:s'),
            'updated_by'   => $user->id,
        ];

        if (! $this->exitsModel->update($id, $updateData)) {
            return redirect()->to($this->adminLink)->with('error', 'Failed to submit exit request.');
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request submitted.');
    }

    public function backToDraft(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;

        $employee = $employeesModel->where('employees.user_id', $user->id)->first();

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $this->exitsModel
            ->where('id', $id)
            ->where('employee_id', $employee->id)
            ->first();

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        if (($exit['status'] ?? '') !== 'submitted') {
            return redirect()->to($this->adminLink)->with('error', 'Only submitted exit requests can be moved back to draft.');
        }

        $updateData = [
            'status'     => 'draft',
            'updated_by' => $user->id,
        ];

        if (! $this->exitsModel->update($id, $updateData)) {
            return redirect()->to($this->adminLink)->with('error', 'Failed to move exit request back to draft.');
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request moved back to draft.');
    }

    public function review(int $id)
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to review exit requests.');
        }

        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $exit = $this->exitsModel->find($id);

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $canReviewAll = $user->can('exits.approve');
        $ownsExit     = false;

        if (! $canReviewAll) {
            $currentEmployee = $employeesModel->where('employees.user_id', $user->id)->first();

            if ($currentEmployee && (int) $currentEmployee->id === (int) $exit['employee_id']) {
                $ownsExit = true;
            }
        }

        if (! $canReviewAll && ! $ownsExit) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to review this exit request.');
        }

        $employee = $employeesModel->find($exit['employee_id']);

        $employeeName = 'N/B';
        if ($employee) {
            $employeeUser = $userModel->where('id', $employee->user_id)->first();
            if ($employeeUser) {
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $employeeName = trim($firstName . ' ' . $lastName) ?: 'N/B';
            }
        }

        $this->ensureDefaultClearances((int) $id);

        $clearances = $this->exitClearancesModel
            ->where('employee_exit_id', $id)
            ->orderBy('priority', 'ASC')
            ->orderBy('item_type', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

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
            $approverUser = $userModel->where('id', $approvedById)->first();

            if ($approverUser) {
                $firstName = trim($approverUser->first_name ?? '');
                $lastName  = trim($approverUser->last_name ?? '');
                $approvedByName = trim($firstName . ' ' . $lastName) ?: 'N/B';
            }
        }

        return $this->render($this->viewPrefix . '_review_exit', [
            'adminLink'    => $this->adminLink,
            'exit'         => $exit,
            'employeeName' => $employeeName,
            'clearances'   => $clearances,
            'approvedByName' => $approvedByName,
            'canApprove'     => $user->can('exits.approve'),
        ]);
    }

    public function clearanceCertificate(string $hashId)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('exits.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to view clearance certificates.');
        }

        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $exit = $this->findExitByHashOrRedirect($hashId);
        if (! is_array($exit)) {
            return $exit;
        }

        $id = (int) ($exit['id'] ?? 0);

        $employee = $employeesModel->find($exit['employee_id']);

        $employeeName = 'N/B';
        if ($employee) {
            $employeeUser = $userModel->where('id', $employee->user_id)->first();
            if ($employeeUser) {
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $employeeName = trim($firstName . ' ' . $lastName) ?: 'N/B';
            }
        }

        $this->ensureDefaultClearances((int) $id);

        $clearances = $this->exitClearancesModel
            ->where('employee_exit_id', $id)
            ->orderBy('priority', 'ASC')
            ->orderBy('item_type', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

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

        $pendingRequired = $this->exitClearancesModel
            ->where('employee_exit_id', $id)
            ->where('is_required', 1)
            ->where('status', 'pending')
            ->countAllResults();

        $allRequiredCompleted = $pendingRequired === 0;

        return $this->render($this->viewPrefix . 'clearance_certificate', [
            'adminLink'            => $this->adminLink,
            'exit'                 => $exit,
            'employee'             => $employee,
            'employeeName'         => $employeeName,
            'clearances'           => $clearances,
            'allRequiredCompleted' => $allRequiredCompleted,
        ]);
    }

    public function clearanceCertificateModal(string $hashId)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('exits.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to view clearance certificates.');
        }

        $employeesModel = new EmployeesModel();
        $userModel      = new UserModel();

        $exit = $this->findExitByHashOrRedirect($hashId);

        if (! is_array($exit)) {
            return $exit;
        }

        $id = (int) ($exit['id'] ?? 0);

        $employee = $employeesModel->find($exit['employee_id']);

        $employeeName = 'N/B';
        if ($employee) {
            $employeeUser = $userModel->where('id', $employee->user_id)->first();
            if ($employeeUser) {
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $employeeName = trim($firstName . ' ' . $lastName) ?: 'N/B';
            }
        }

        $this->ensureDefaultClearances((int) $id);

        $clearances = $this->exitClearancesModel
            ->where('employee_exit_id', $id)
            ->orderBy('priority', 'ASC')
            ->orderBy('item_type', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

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

        $pendingRequired = $this->exitClearancesModel
            ->where('employee_exit_id', $id)
            ->where('is_required', 1)
            ->where('status', 'pending')
            ->countAllResults();

        $allRequiredCompleted = $pendingRequired === 0;

        return $this->render($this->viewPrefix . '_clearance_certificate_modal', [
            'adminLink'            => $this->adminLink,
            'exit'                 => $exit,
            'employee'             => $employee,
            'employeeName'         => $employeeName,
            'clearances'           => $clearances,
            'allRequiredCompleted' => $allRequiredCompleted,
        ]);
    }

    public function clearance(string $hashId)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('exits.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage exit clearances.');
        }

        $exit = $this->findExitByHashOrRedirect($hashId);

        if (! is_array($exit)) {
            return $exit;
        }

        $exitId = (int) ($exit['id'] ?? 0);

        $this->ensureDefaultClearances($exitId);

        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

        $employeeName = 'N/B';
        $employee     = $employeesModel->find($exit['employee_id']);

        if ($employee) {
            $employeeUser = $userModel->where('id', $employee->user_id)->first();
            if ($employeeUser) {
                $firstName    = trim($employeeUser->first_name ?? '');
                $lastName     = trim($employeeUser->last_name ?? '');
                $employeeName = trim($firstName . ' ' . $lastName) ?: 'N/B';
            }
        }

        $clearances = $this->exitClearancesModel
            ->where('employee_exit_id', $exitId)
            ->orderBy('priority', 'ASC')
            ->orderBy('item_type', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $headDeptTitles = [];
        $canUpdateAll   = false;
        $isSuperAdmin   = $user && method_exists($user, 'inGroup') ? $user->inGroup('superadmin') : false;

        $currentEmployee = $employeesModel->where('employees.user_id', $user->id)->first();

        if ($currentEmployee) {
            $departmentsModel = new DepartmentsModel();
            $headDepartments  = $departmentsModel->where('employee_id', $currentEmployee->id)->findAll();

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
        } elseif (! empty($headDeptTitles)) {
            $clearances = array_values(array_filter($clearances, static function ($item) use ($headDeptTitles) {
                $itemTypeUpper = mb_strtoupper((string) ($item['item_type'] ?? ''));
                return in_array($itemTypeUpper, $headDeptTitles, true);
            }));
        }

        $pendingRequired = $this->exitClearancesModel
            ->where('employee_exit_id', $exitId)
            ->where('is_required', 1)
            ->where('status', 'pending')
            ->countAllResults();

        $allRequiredCompleted = $pendingRequired === 0;

        return $this->render($this->viewPrefix . 'clearance', [
            'adminLink'            => $this->adminLink,
            'exit'                 => $exit,
            'employeeName'         => $employeeName,
            'clearances'           => $clearances,
            'headDeptTitles'       => $headDeptTitles,
            'canUpdateAll'         => $canUpdateAll,
            'allRequiredCompleted' => $allRequiredCompleted,
        ]);
    }

    public function approve(int $id)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('exits.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to approve exit requests.');
        }

        $exit = $this->exitsModel->find($id);

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
        }

        $this->ensureDefaultClearances((int) $id);

        $pendingRequired = $this->exitClearancesModel
            ->where('employee_exit_id', $id)
            ->where('is_required', 1)
            ->where('status', 'pending')
            ->countAllResults();

        if ($pendingRequired > 0) {
            return redirect()->to($this->adminLink)->with('error', 'You cannot approve this exit while required clearance items are still pending.');
        }

        $comment = (string) $this->request->getPost('approval_comment');

        $update = [
            'status'           => 'approved',
            'approved_by'      => $user->id,
            'approved_at'      => date('Y-m-d H:i:s'),
            'approval_comment' => $comment !== '' ? $comment : $exit['approval_comment'],
            'updated_by'       => $user->id,
        ];

        if (! $this->exitsModel->update($id, $update)) {
            return redirect()->to($this->adminLink)->with('error', 'Failed to approve exit request.');
        }

        $employeesModel = $this->employeesModel;
        $userModel      = $this->userModel;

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
                $parts[] = 'Approval comment: ' . $update['approval_comment'];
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

        return redirect()->to($this->adminLink)->with('primary', 'Exit request approved.');
    }

    public function reject(int $id)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('exits.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to reject exit requests.');
        }

        $exit = $this->exitsModel->find($id);

        if (! $exit) {
            return redirect()->to($this->adminLink)->with('error', 'Exit request not found.');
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
            return redirect()->to($this->adminLink)->with('error', 'Failed to reject exit request.');
        }

        return redirect()->to($this->adminLink)->with('primary', 'Exit request rejected.');
    }

    public function delete(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;

        $employee = $employeesModel->where('employees.user_id', $user->id)->first();

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $this->exitsModel
            ->where('id', $id)
            ->where('employee_id', $employee->id)
            ->first();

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

        return redirect()->to($this->adminLink)->with('primary', 'Exit request deleted.');
    }

  
    public function updateClearance(int $id)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('exits.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage exit clearances.');
        }

        $item = $this->exitClearancesModel->find($id);

        if (! $item) {
            return redirect()->to($this->adminLink)->with('error', 'Clearance item not found.');
        }

        $exitId = (int) $item['employee_exit_id'];
        $exit   = $this->exitsModel->find($exitId);

        $redirectHash = $exit['hash_id'] ?? null;
        if ($redirectHash === null || $redirectHash === '') {
            $redirectHash = (string) $exitId;
        }

        $employeesModel  = $this->employeesModel;
        $currentEmployee = $employeesModel->where('employees.user_id', $user->id)->first();

        if ($currentEmployee) {
            $departmentsModel = new DepartmentsModel();
            $headDepartments  = $departmentsModel->where('employee_id', $currentEmployee->id)->findAll();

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
                        return redirect()->to($this->adminLink . 'clearance/' . $redirectHash)
                            ->with('error', 'You are not allowed to update this clearance item.');
                    }
                }
            }
        }

        $status = (string) $this->request->getPost('status');
        $notes  = (string) $this->request->getPost('notes');

        if (! in_array($status, ['pending', 'completed', 'waived'], true)) {
            return redirect()->to($this->adminLink . 'clearance/' . $redirectHash)->with('error', 'Invalid clearance status.');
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

                return redirect()->to($this->adminLink . 'clearance/' . $redirectHash)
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
            return redirect()->to($this->adminLink . 'clearance/' . $redirectHash)->with('error', 'Failed to update clearance item.');
        }

        $this->updateExitStatusBasedOnClearance($exitId);

        return redirect()->to($this->adminLink . 'clearance/' . $redirectHash)->with('primary', 'Clearance item updated.');
    }

    public function confirmDelete(int $id)
    {
        $user           = auth()->user();
        $employeesModel = $this->employeesModel;

        $employee = $employeesModel->where('employees.user_id', $user->id)->first();

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'No employee record found for current user.');
        }

        $exit = $this->exitsModel
            ->where('id', $id)
            ->where('employee_id', $employee->id)
            ->first();

        return $exit ? $exit->toArray() : null;
    }

    public function exitProfile(string $hashId)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('exits.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to view exit profiles.');
        }

        $exit = $this->findExitByHashOrRedirect($hashId);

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

        $employeeLeaves = $leavesModel->where('employee_id', $employee->id)->orderBy('submitted_at', 'DESC')->findAll();

        $activeLoans = $loansModel->getActiveLoans($employee->id);

        $activeVehicleAssignments = $vehicleAssignModel->getActiveVehicleAssignments($employee->id);

        $payrollSummary = null;
        $paidPayrolls   = [];
        try {
            $db       = \Config\Database::connect();
            $lastDate = $exit['last_working_date'] ?? null;

            $sheet = null;

            if (! empty($lastDate)) {
                $sheet = $db->table('payroll_sheets')
                    ->select('payroll_sheets.*, payroll_periods.period_name, payroll_periods.start_date, payroll_periods.end_date')
                    ->join('payroll_periods', 'payroll_periods.id = payroll_sheets.payroll_period_id')
                    ->where('payroll_sheets.employee_id', $employee->id)
                    ->where('payroll_periods.start_date <=', $lastDate)
                    ->where('payroll_periods.end_date >=', $lastDate)
                    ->orderBy('payroll_periods.end_date', 'DESC')
                    ->orderBy('payroll_sheets.created_at', 'DESC')
                    ->get()
                    ->getRowArray();

                if (! $sheet) {
                    $sheet = $db->table('payroll_sheets')
                        ->select('payroll_sheets.*, payroll_periods.period_name, payroll_periods.start_date, payroll_periods.end_date')
                        ->join('payroll_periods', 'payroll_periods.id = payroll_sheets.payroll_period_id')
                        ->where('payroll_sheets.employee_id', $employee->id)
                        ->where('payroll_periods.end_date <=', $lastDate)
                        ->orderBy('payroll_periods.end_date', 'DESC')
                        ->orderBy('payroll_sheets.created_at', 'DESC')
                        ->get()
                        ->getRowArray();
                }
            }

            if (! $sheet) {
                $sheet = $db->table('payroll_sheets')
                    ->select('payroll_sheets.*, payroll_periods.period_name, payroll_periods.start_date, payroll_periods.end_date')
                    ->join('payroll_periods', 'payroll_periods.id = payroll_sheets.payroll_period_id')
                    ->where('payroll_sheets.employee_id', $employee->id)
                    ->orderBy('payroll_sheets.created_at', 'DESC')
                    ->get()
                    ->getRowArray();
            }

            if ($sheet) {
                $payrollSummary = [
                    'basic_salary'      => $sheet['basic_salary'] ?? null,
                    'gross_pay'         => $sheet['gross_pay'] ?? null,
                    'total_deductions'  => $sheet['total_deductions'] ?? null,
                    'net_pay'           => $sheet['net_pay'] ?? null,
                    'status'            => $sheet['status'] ?? null,
                    'period_id'         => $sheet['payroll_period_id'] ?? null,
                    'period_name'       => $sheet['period_name'] ?? null,
                    'period_start_date' => $sheet['start_date'] ?? null,
                    'period_end_date'   => $sheet['end_date'] ?? null,
                ];
            }

            $paidPayrolls = $db->table('payroll_sheets')
                ->select('payroll_sheets.*, payroll_periods.period_name, payroll_periods.start_date, payroll_periods.end_date')
                ->join('payroll_periods', 'payroll_periods.id = payroll_sheets.payroll_period_id')
                ->where('payroll_sheets.employee_id', $employee->id)
                ->where('payroll_sheets.status', 'Paid')
                ->orderBy('payroll_periods.end_date', 'DESC')
                ->orderBy('payroll_sheets.created_at', 'DESC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            $payrollSummary = null;
            $paidPayrolls   = [];
        }

        $documentsModel = new DocumentsModel();
        $personalGuarantorDocument = $documentsModel
            ->where('document_types', 'employees')
            ->where('type_id', $employee->id)
            ->where('document_type', 'personal_guarantor')
            ->where('deleted_at', null)
            ->first();

        $questionnaire = $this->exitQuestionAnswersModel
            ->where('employee_exit_id', $exitId)
            ->first();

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

        return $this->render($this->viewPrefix . 'exit_profile', [
            'adminLink'                  => $this->adminLink,
            'exit'                       => $exit,
            'employee'                   => $employee,
            'employeeName'               => $employeeName,
            'latestLeaveBalance'         => $latestLeaveBalance,
            'employeeLeaves'             => $employeeLeaves,
            'activeLoans'                => $activeLoans,
            'activeVehicleAssignments'   => $activeVehicleAssignments,
            'payrollSummary'             => $payrollSummary,
            'paidPayrolls'               => $paidPayrolls,
            'personalGuarantorDocument'    => $personalGuarantorDocument,
            'questionnaire'                => $questionnaire,
            'questionnaireAnsweredByName'  => $questionnaireAnsweredByName,
            'questionnaireConductedByName' => $questionnaireConductedByName,
        ]);
    }

    public function exitQuestionnaire(string $hashId)
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to view exit questionnaires.');
        }

        $exit = $this->findExitByHashOrRedirect($hashId);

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

        $canReviewAll = $user->can('exits.approve');

        if (! $canReviewAll) {
            $currentEmployee = $employeesModel->where('employees.user_id', $user->id)->first();

            if (! $currentEmployee || (int) $currentEmployee->id !== (int) $exit['employee_id']) {
                return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to fill this exit questionnaire.');
            }
        }

        $questionnaire = $this->exitQuestionAnswersModel
            ->where('employee_exit_id', $exitId)
            ->first();

        helper('form');

        return $this->render($this->viewPrefix . '_exit_questionnaire_modal', [
            'adminLink'      => $this->adminLink,
            'exit'           => $exit,
            'employee'       => $employee,
            'employeeName'   => $employeeName,
            'questionnaire'  => $questionnaire,
        ]);
    }

    public function clearanceTemplates()
    {
        $user = auth()->user();

        if (! $user || ! $user->can('exits.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage clearance templates.');
        }

        $templates = $this->exitClearanceTemplatesModel
            ->orderBy('priority', 'ASC')
            ->orderBy('item_type', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $departmentsModel = new DepartmentsModel();
        $departments      = $departmentsModel->getApprovedDepartments();

        return $this->render($this->viewPrefix . 'clearance_templates', [
            'adminLink'   => $this->adminLink,
            'templates'   => $templates,
            'departments' => $departments,
        ]);
    }

    public function saveClearanceTemplate()
    {
        $user = auth()->user();

        if (! $user || ! $user->can('exits.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage clearance templates.');
        }

        $id         = (int) ($this->request->getPost('id') ?? 0);
        $itemType   = trim((string) $this->request->getPost('item_type'));
        $label      = trim((string) $this->request->getPost('label'));
        $priority   = (int) ($this->request->getPost('priority') ?? 1);
        $isRequired = $this->request->getPost('is_required') ? 1 : 0;
        $isActive   = $this->request->getPost('is_active') ? 1 : 0;

        if ($itemType === '' || $label === '' || $priority < 1) {
            return redirect()->to($this->adminLink . 'clearance-templates')->with('error', 'Item type, label and priority are required.');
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

        return redirect()->to($this->adminLink . 'clearance-templates')->with('primary', 'Clearance template saved.');
    }

    public function deleteClearanceTemplate(int $id)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('exits.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage clearance templates.');
        }

        if ($id > 0) {
            $this->exitClearanceTemplatesModel->delete($id);
        }

        return redirect()->to($this->adminLink . 'clearance-templates')->with('primary', 'Clearance template deleted.');
    }

    public function confirmDeleteClearanceTemplate(int $id)
    {
        $user = auth()->user();

        if (! $user || ! $user->can('exits.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to manage clearance templates.');
        }

        $template = $this->exitClearanceTemplatesModel->find($id);

        if (! $template) {
            return redirect()->to($this->adminLink . 'clearance-templates')->with('error', 'Clearance template not found.');
        }

        return $this->render($this->viewPrefix . '_delete_clearance_template_modal', [
            'adminLink' => $this->adminLink,
            'template'  => $template,
        ]);
    }

    protected function ensureDefaultClearances(int $exitId): void
    {
        $existingCount = $this->exitClearancesModel
            ->where('employee_exit_id', $exitId)
            ->countAllResults();

        if ($existingCount > 0) {
            return;
        }

        $templates = $this->exitClearanceTemplatesModel
            ->where('is_active', 1)
            ->orderBy('priority', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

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

        return $this->exitClearancesModel
            ->where('employee_exit_id', $item['employee_exit_id'])
            ->where('is_required', 1)
            ->where('priority <', $currentPriority)
            ->whereNotIn('status', ['completed', 'waived'])
            ->countAllResults() > 0;
    }

    protected function getBlockingPriorClearances(array $item): array
    {
        $currentPriority = (int) ($item['priority'] ?? 1);

        if ($currentPriority <= 1) {
            return [];
        }

        return $this->exitClearancesModel
            ->where('employee_exit_id', $item['employee_exit_id'])
            ->where('is_required', 1)
            ->where('priority <', $currentPriority)
            ->whereNotIn('status', ['completed', 'waived'])
            ->orderBy('priority', 'ASC')
            ->orderBy('item_type', 'ASC')
            ->findAll();
    }


    protected function updateExitStatusBasedOnClearance(int $exitId): void
    {
        $exit = $this->exitsModel->find($exitId);

        if (! $exit) {
            return;
        }

        if (in_array($exit['status'], ['approved', 'rejected'], true)) {
            return;
        }

        $pendingRequired = $this->exitClearancesModel
            ->where('employee_exit_id', $exitId)
            ->where('is_required', 1)
            ->where('status', 'pending')
            ->countAllResults();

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

        $exit = $this->findExitByHashOrRedirect($hashId);

        if (! is_array($exit)) {
            return $exit;
        }

        $exitId = (int) ($exit['id'] ?? 0);

        $employeesModel = $this->employeesModel;

        $canReviewAll = $user->can('exits.approve');

        if (! $canReviewAll) {
            $currentEmployee = $employeesModel->where('employees.user_id', $user->id)->first();

            if (! $currentEmployee || (int) $currentEmployee->id !== (int) $exit['employee_id']) {
                return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized') ?? 'Not authorized to submit this exit questionnaire.');
            }
        }

        $content = (string) $this->request->getPost('answer_text');

        $existing = $this->exitQuestionAnswersModel
            ->where('employee_exit_id', $exitId)
            ->first();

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

        $redirectHash = (string) ($exit['hash_id'] ?? '');
        if ($redirectHash === '') {
            $redirectHash = (string) $exitId;
        }

        return redirect()->to($this->adminLink . 'exit-profile/' . $redirectHash)->with('primary', 'Exit questionnaire saved.');
    }
}
