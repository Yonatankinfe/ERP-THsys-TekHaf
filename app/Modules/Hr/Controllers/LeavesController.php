<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Hr\Entities\Leave;
use App\Modules\Company\Models\LeaveTypeModel; 
use Bonfire\Core\AdminController;
use App\Modules\Hr\Models\LeaveBalanceModel;
use App\Modules\Hr\Models\LeavesModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Modules\Branches\Models\BranchesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Documents\Models\DocumentsModel;
use App\Modules\Hr\Models\DocumentTypeModel;
use App\Modules\Hr\Models\LeavePlanModel;
use App\Modules\Hr\Models\LeavePlanDateModel;
use Psr\Log\LoggerInterface;
use App\Modules\Hr\Models\EmployeesModel;
use CodeIgniter\I18n\Time;
use Bonfire\Users\Models\UserModel;



// use CodeIgniter\Database\Exceptions\DataException;

class LeavesController extends AdminController
{
    protected $leavesFilter;
    protected $leavesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Hr\Views\\';
    protected $modelPrefix = 'App\Modules\Hr\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->leavesFilter = model($this->modelPrefix . 'LeavesFilter');
        $this->adminLink   = site_url(ADMIN_AREA . '/hr/leaves/');
    }

    public function list()
    {
        $userModel = new UserModel();
        $employeeModel = new EmployeesModel();
    
        if (!auth()->user()->can('leaves.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }
    
        $leaveBalancemodel = new LeaveBalanceModel();
        $leaveTypeModel = new LeaveTypeModel();
        $leavemodel = new LeavesModel();
        $leavePlanModel = new LeavePlanModel();
        $leavePlanDateModel = new LeavePlanDateModel();
        
        $userId = auth()->user()->id;
    
        $employee = $employeeModel->where('user_id', $userId)->first();
        $employeeName = $userModel ->where('id', $userId)
                                  ->select('first_name, last_name')
                                  ->first();
        $approverRequest = $leavemodel->where('approver_id', $userId)
                                      ->whereIn('status', ['pending', 'approved']) // Corrected to use whereIn
                                      ->orderBy('created_at', 'desc')
                                      ->findAll();
    
        $requestName = $leavemodel->select('leaves.*, users.first_name, users.last_name, leave_types.name as leave_type_name')
                                ->join('employees', 'employees.id = leaves.employee_id', 'LEFT')
                                ->join('users', 'users.id = employees.user_id', 'LEFT')
                                ->join('leave_types', 'leave_types.id = leaves.leave_type_id', 'LEFT')
                                ->where('leaves.approver_id', $userId)
                                ->whereIn('leaves.status', ['pending'])
                                ->orderBy('leaves.created_at', 'desc')
                                ->findAll();
    
    
        $leaveBalance = $leaveBalancemodel->where('employee_id', $employee->id)
                                          ->orderBy('created_at', 'desc')
                                          ->first();
        $Allleavebalance = $leaveBalancemodel->where('employee_id', $employee->id)
                                          ->orderBy('created_at', 'desc')
                                          ->findAll();
        
        $leavePlan = $leavePlanModel->where('employee_id', $employee->id)
                                          ->orderBy('created_at', 'desc')
                                          ->first();
        if (! $leavePlan) {
            $leavePlan = null;
        }
    
        // Fetch annual leave specifics for warning
        $leaveType = null;
        $currentBalance = 0;
        $annualLeaveType = $leaveTypeModel->where('name', 'Annual Leave')->where('is_active', 1)->first(); // Adjust 'Annual Leave' to exact name if different (e.g., 'Annual', 'Vacation')
        if ($annualLeaveType && property_exists($annualLeaveType, 'renewed_date') && $annualLeaveType->renewed_date > 0) {
            $leaveType = $annualLeaveType;
            $annualBalance = $leaveBalancemodel->where('employee_id', $employee->id)
                                              ->where('leave_type_id', $annualLeaveType->id)
                                              ->orderBy('data', 'desc')
                                              ->first();
            if ($annualBalance && property_exists($annualBalance, 'current_balance')) {
                $currentBalance = (float) $annualBalance->current_balance; // Cast to float/int if needed
            }
        }
    
        $leave = $leavemodel->getByEmployee($employee->id); // Returns an array of leave records
        $leaveTypeNames = [];
    
        foreach ($leave as $leaveItem) {
            $leaveTypeItem = $leaveTypeModel->where('id', $leaveItem->leave_type_id)->first();
            $leaveTypeNames[$leaveItem->id] = $leaveTypeItem ? $leaveTypeItem->name : 'Unknown'; // Adjust 'name' to the actual field name
        }
    
        $leaveRequest = $leavemodel->where('approver_id', $userId)
                                   ->whereIn('status', ['pending', 'approved']) // Corrected to use whereIn
                                   ->orderBy('created_at', 'desc')
                                   ->findAll();
        $totalPendingRequest = $leavemodel->where('employee_id', $employee->id)
                                    ->where('status', 'pending')
                                    ->countAllResults();
    
        $totalRequest = $leavemodel->where('employee_id', $employee->id)
                                   ->whereIn('status', ['pending', 'approved'])
                                   ->countAllResults();
       
    
        // Will need to replace next with
        $this->leavesFilter->filter($this->request->getGet('filters'));
    
        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . 'leaves/_table'
            : $this->viewPrefix . 'leaves/list';
    
        return $this->render($view, [
            'headers' => [
                'id'         => lang('Hr.id'),
                'title'      => lang('Hr.title'),
                'excerpt'    => lang('Hr.excerpt'),
                'category'   => lang('Hr.category'),
                'updated_at' => lang('Hr.updated'),
            ],
            'showSelectAll' => true,
            'employee' => $employee,
            'employeeName' => $employeeName->first_name . ' ' . $employeeName->last_name,
            'leaveRequest' => $leaveRequest,
            'Allleavebalance' => $Allleavebalance,
            'leave' => $leave,
            'leavePlan' => $leavePlan,
            'requestName' => $requestName,
            'approverRequest' => $approverRequest,
            'leaveTypeNames' => $leaveTypeNames,
            'totalRequest' => $totalRequest,
            'totalPendingRequest' => $totalPendingRequest,
            'leaveBalance' => $leaveBalance,
            'currentBalance' => $currentBalance,
            'leaveType' => $leaveType,
            'pager' => $this->leavesFilter->pager,
            'adminLink' => $this->adminLink,
        ]);
    }



    /**
     * Display the "new leave" form.
     */
    public function create()
    {
        if (! auth()->user()->can('leaves.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $leavesModel = model($this->modelPrefix . 'LeavesModel');
        $leave       = new Leave();
        // dd($leave->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));
        $this->getHugeRTE();

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/form', [
            'leave'           => $leave,
            'adminLink'      => $this->adminLink,
            
        ]);
    }

 

     public function requestApprovalForm($hash_id)
    {
    
        $leavesModel = model($this->modelPrefix . 'LeavesModel');
        $leave = $leavesModel->where('hash_id', $hash_id)->first();

        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/_request_approval', [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function requestLeave($hash_id){

        $employeeModel = new EmployeesModel();
        $leaveTypeModel = new LeaveTypeModel();
        $userModel = new UserModel();
        $leaveModel = new LeavesModel();
        $leaveBalanceModel = new LeaveBalanceModel();
        $userId = auth()->user()->id;
        $employee = $employeeModel->where('employees.hash_id', $hash_id)->first();
        $user = $userModel->where('id', $userId)->first();
        $fullName = $user->first_name . ' ' . $user->last_name;
        $leaveTypes = $leaveTypeModel->findAll();

        if(!$employee){
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }
        if($employee->supervisor_id == null){
            $supervisor = 'N/B';
        }else{

            $supervisor = $employee->supervisor_id;
            $userSupervisor = $userModel->where('id', $supervisor)->first();
            $supervisorFullname = $userSupervisor->first_name . ' ' . $userSupervisor->last_name;
        }

        $leaveBalance = $leaveBalanceModel->where('employee_id', $employee->id)
                                        ->orderBy('created_at', 'desc')
                                        ->first();


         // Get Annual Leave Type
        $annualLeaveType = $leaveTypeModel->where('leave_code', 'AN')->first();
        
        // Check if renewal button should be shown
        $showRenewalButton = false;
        if ($annualLeaveType && $leaveBalance) {
            $showRenewalButton = $this->checkRenewalEligibility(
                $employee->id, 
                $leaveBalance, 
                $annualLeaveType
            );
        }
        helper('form');

        return $this->render($this->viewPrefix . 'leaves/_request_leave', [
            'employee' => $employee,
            'leaveBalance' => $leaveBalance ? $leaveBalance->current_balance : 0, // Adjust 'balance' to your actual column name
            'fullName' => $fullName,
            'leaveBalanceStatus' => $leaveBalance,
            'showRenewalButton' => $showRenewalButton,
            'annualLeaveTypeId' => $annualLeaveType ? $annualLeaveType->id : null,
            'supervisorFullname'    => $supervisorFullname ?? 'N/B',
            'leaveTypes' => $leaveTypes,
            'adminLink' => $this->adminLink,
        ]);
    }

  


    public function requestRenewal($hash_id){

        $employeeModel = new EmployeesModel();
        $leaveBalanceModel = new LeaveBalanceModel();

        $employee = $employeeModel->where('employees.hash_id', $hash_id)->first();
        
        if (!$employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }

        $leaveBalance = $leaveBalanceModel->where('employee_id', $employee->id)
                                            ->orderBy('created_at', 'desc')
                                            ->first();

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/_request_renewal', [
            'leaveBalance' => $leaveBalance,
            'employee' => $employee,
            'adminLink' => $this->adminLink
        ]);
        
    }

    public function requestRenewalBalance($hash_id)
    {
        $leaveBalanceModel = new LeaveBalanceModel();

        $leaveBalance = $leaveBalanceModel->where('hash_id', $hash_id)->first();

        if (!$leaveBalance) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveBalanceNotFound'));
        }

        // Update the status to "pending"
        $leaveBalanceModel->where('hash_id', $hash_id)->set(['status' => 'pending'])->update();

        return redirect()->to($this->adminLink)->with('success', 'Leave balance status updated to pending.');
    }

 /**
 * Check if employee is eligible for leave renewal
 */
private function checkRenewalEligibility($employeeId, $leaveBalance, $annualLeaveType)
    {
        $leaveModel = new LeavesModel();
        
        // Condition 1: Current balance must be a number and not 0
        if (!is_numeric($leaveBalance->current_balance) || $leaveBalance->current_balance == 0) {
            return false;
        }

        // Condition 2: Check if employee has NOT finished current balance within carry_forward_expiry_months
        $carryForwardExpiryMonths = (int)$annualLeaveType->carry_forward_expiry_months;
        $expiryDate = date('Y-m-d', strtotime("-{$carryForwardExpiryMonths} months"));
        
        // Get total leave days used in the expiry period
        $usedDays = $leaveModel->where('employee_id', $employeeId)
                            ->where('leave_type_id', $annualLeaveType->id)
                            ->where('start_date >=', $expiryDate)
                            ->whereIn('status', ['approved', 'pending'])
                            ->selectSum('days_needed')
                            ->first();
        
        $totalUsed = $usedDays ? (float)$usedDays->days_needed : 0;
        
        // If employee has used all their balance, they cannot renew
        if ($totalUsed >= $leaveBalance->current_balance) {
            return false;
        }

        // Condition 3: Check if renewed_date month equals current month
        if (!empty($annualLeaveType->renewed_date)) {
            $renewedMonth = date('m', strtotime($annualLeaveType->renewed_date));
            $currentMonth = date('m');
            
            if ($renewedMonth != $currentMonth) {
                return false;
            }
        }

        // Condition 4: Last entry status should not be pending
        $lastLeaveEntry = $leaveModel->where('employee_id', $employeeId)
                                    ->where('leave_type_id', $annualLeaveType->id)
                                    ->orderBy('created_at', 'DESC')
                                    ->first();
        
        if ($lastLeaveEntry && $lastLeaveEntry->status === 'pending') {
            return false;
        }

        return true;
    }

   public function requestApproval($hash_id)
    {
        $employeeModel = new EmployeesModel();
        $leaveTypeModel = new LeaveTypeModel();
        $leavesModel = new LeavesModel();
        $leaveBalanceModel = new LeaveBalanceModel();
        $userModel = new UserModel();
        $documentsModel = new DocumentsModel();

        $userId = auth()->user()->id;
        $employee = $employeeModel->where('employees.hash_id', $hash_id)->first();
        
        if (!$employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }

        $leaveBalance = $leaveBalanceModel->where('employee_id', $employee->id)
                                        ->orderBy('created_at', 'desc')
                                        ->first();
        
        $user = $userModel->where('id', $userId)->first();
        $leaveTypeId = $this->request->getPost('leave_type');
        $askedDays = $this->request->getPost('days_needed');

        // Check if the leave type is annual leave
        $leaveType = $leaveTypeModel->find($leaveTypeId);
        
        $employeeUser = $userModel->where('id', $employee->user_id)->first();
        $employeeName = $employeeUser
            ? trim(($employeeUser->first_name ?? '') . ' ' . ($employeeUser->last_name ?? ''))
            : 'N/A';

        $leaveTypeDisplayName = $leaveType->name ?? 'Leave';
        
        // Prepare leave data
        $leaveData = [
            'hash_id' => $this->generateUniqueHashId(),
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveTypeId,
            'days_needed' => $askedDays,
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'return_date' => $this->request->getPost('return_date'),
            'phone_number' => $this->request->getPost('phone_number'),
            'city' => $this->request->getPost('city'),
            'reason' => $this->request->getPost('reason'),
            'kebele_wereda' => $this->request->getPost('kebele_wereda'),
            'house_number' => $this->request->getPost('house_number'),
            'status' => 'draft',
            'approver_id' => $employee->supervisor_id,
            'updated_by' => $userId,
        ];

        if (!$leavesModel->insert($leaveData)) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveRequestFailed'));
        }

        $leaveId = $leavesModel->insertID();

        // Determine if special leave type
        $leaveTypeName = strtolower($leaveType->name);
        $specialLeaves = ['sick leave', 'court leave', 'exam leave'];
        $isSpecial = in_array($leaveTypeName, $specialLeaves);

        if ($isSpecial) {
            $files = $this->request->getFiles()['documents'] ?? [];

            if (empty($files)) {
                // Rollback leave insert if no documents
                $leavesModel->delete($leaveId);
                return redirect()->to($this->adminLink)->with('error', 'Supporting documents are required for this leave type.');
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
                        // Rollback
                        $leavesModel->delete($leaveId);
                        return redirect()->to($this->adminLink)->with('error', 'Invalid file type. Only PDF, DOC, DOCX, JPG, PNG allowed.');
                    }

                    if ($file->getSize() > $maxSize) {
                        // Rollback
                        $leavesModel->delete($leaveId);
                        return redirect()->to($this->adminLink)->with('error', 'File exceeds 5MB size limit.');
                    }

                    $newName = $file->getRandomName();
                    $originalName = $file->getClientName();

                    // Generate unique document number using UUID to avoid duplication
                    $documentNumber = $prefix . substr(str_replace('-', '', $this->generateUniqueHashId()), 0, 4);

                    $uploadPath = ROOTPATH . 'public/uploads/documents/' . $documentType;

                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }

                    if (!$file->move($uploadPath, $newName)) {
                        log_message('error', 'Failed to upload file: ' . $file->getErrorString());
                        // Rollback
                        $leavesModel->delete($leaveId);
                        return redirect()->to($this->adminLink)->with('error', 'Failed to upload document.');
                    }

                
                    $filePath = 'uploads/documents/' . $documentType . '/' . $newName;

                    $documentData = [
                        'hash_id'         => $this->generateUniqueHashId(),
                        'title'           => $employeeName . ' - ' . $leaveTypeDisplayName,
                        'description'     => $employeeName . ' - ' . $leaveTypeDisplayName,
                        'document_type'   => $documentType,      
                        'document_number' => $documentNumber,
                        'document_types'  => 'leaves',           
                        'type_id'         => $leaveId,          
                        'path'           => $filePath,
                        'document_id'    => $leaveId,
                        'uploaded_at'    => date('Y-m-d H:i:s'),
                    ];

                    if (!$documentsModel->insert($documentData)) {
                        log_message('error', 'Failed to save document details: ' . json_encode($documentsModel->errors()));
                        // Rollback
                        $leavesModel->delete($leaveId);
                        return redirect()->to($this->adminLink)->with('error', 'Failed to save document details.');
                    }
                }
            }
        }

        return redirect()->to($this->adminLink)->with('success', lang('Hr.leaveRequestSaveToDraft'));
    }




public function createPlan() {
    if (! auth()->user()->can('leaves.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $employeeModel = new EmployeesModel();
    $leavePlanModel = new LeavePlanModel();
    $leaveBalanceModel = new LeaveBalanceModel();

    $user = auth()->user();
    $userId = $user->id;

    // Fetch current employee's details with join using alias
    $builder = $employeeModel->builder();
    $builder->select('employees.*, u.first_name as user_first_name, u.last_name as user_last_name');
    $builder->join('users as u', 'u.id = employees.user_id');
    $builder->where('employees.user_id', $userId);
    $employee = $builder->get()->getRow();

    if (!$employee) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
    }

    // Attach user object
    $employee->user = (object) [
        'first_name' => $employee->user_first_name,
        'last_name' => $employee->user_last_name
    ];
    unset($employee->user_first_name, $employee->user_last_name);

    // Fetch employees under with join using alias
    $builder = $employeeModel->builder();
    $builder->select('employees.*, u.first_name as user_first_name, u.last_name as user_last_name');
    $builder->join('users as u', 'u.id = employees.user_id');
    $builder->where('employees.supervisor_id', $userId);
    $employeesUnder = $builder->get()->getResult();

    // Always start with underlings (even if empty)
    $employeesToPlan = $employeesUnder;

    // Check if current employee has a leave balance > 0 and add them if so
    $latestBalanceCurrent = $leaveBalanceModel->where('employee_id', $employee->id)
                                              ->orderBy('created_at', 'desc')
                                              ->first();
    if ($latestBalanceCurrent && (float) $latestBalanceCurrent->current_balance > 0) {
        $employeesToPlan[] = $employee;
    }

    // Fetch the latest balance for each employee in the plan list
    $allBalances = []; // Collect latest balances if needed for the view
    foreach ($employeesToPlan as $emp) {
        if (!isset($emp->user)) {
            $emp->user = (object) [
                'first_name' => $emp->user_first_name,
                'last_name' => $emp->user_last_name
            ];
            unset($emp->user_first_name, $emp->user_last_name);
        }
        $latestBalance = $leaveBalanceModel->where('employee_id', $emp->id)
                                           ->orderBy('created_at', 'desc')
                                           ->first();
        
        $allBalances[$emp->id] = $latestBalance; // Store the latest balance object per employee
        
        $emp->balance = $latestBalance ? (float) $latestBalance->current_balance : 0;
    }

    helper('form');

    return $this->render($this->viewPrefix . 'leaves/_create_plan', [
        'employeesToPlan' => $employeesToPlan,
        'balances' => $allBalances, // Now an array of latest balance objects, keyed by employee ID
        'adminLink' => $this->adminLink,
    ]);
}
    public function showLeave($hash_id){

        $leavesModel = new LeavesModel();
        $leaveTypeModel = new LeaveTypeModel();
        $employeeModel = new EmployeesModel();
        $documentsModel = new DocumentsModel();
        $userModel = new UserModel();

        $leave = $leavesModel->where('hash_id', $hash_id)->first();
        $leaveType = $leaveTypeModel->where('leave_types.id', $leave->leave_type_id)->first();
        $employee = $employeeModel->where('employees.id', $leave->employee_id)->first();
        $user = $userModel->where('id', $employee->user_id)->first();
        $documents = $documentsModel
            ->where('document_types', 'leaves')
            ->where('type_id', $leave->id)
            ->where('deleted_at', null)
            ->findAll();


        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        $employeeName = $user->first_name . ' ' . $user->last_name;

        helper('form');
        return $this->render($this->viewPrefix . 'leaves/_show_leave', [
            'leave' => $leave,
            'leaveType' => $leaveType,
            'employee' => $employee,
            'employeeName' => $employeeName,
            'documents' => $documents,
            'adminLink' => $this->adminLink,
        ]);

    }

    public function approvalForm($hash_id)
    {
        if (! auth()->user()->can('leaves.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $leavesModel = model($this->modelPrefix . 'LeavesModel');
        $leave = $leavesModel->where('hash_id', $hash_id)->first();

        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/_approval', [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
        ]);
    }
    public function backToDraftForm($hash_id)
    {
    
        $leavesModel = model($this->modelPrefix . 'LeavesModel');
        $leave = $leavesModel->where('hash_id', $hash_id)->first();

        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/_back_to_draft', [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
        ]);
    }

   public function requestApprovalLeave($hash_id){
      
        $leavesModel = new LeavesModel();
        $leave = $leavesModel->where('hash_id', $hash_id)->first();

        if (!$leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        // Update the leave status to 'pending'
        $leave->status = 'pending';
        $leave->submitted_at = date('Y-m-d H:i:s'); // Set the submission date
        $leave->updated_at = date('Y-m-d H:i:s'); // Update the updated_at field

        if ($leavesModel->save($leave)) {
            return redirect()->to($this->adminLink)->with('success', lang('Hr.leaveRequestSubmitted'));
        } else {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveRequestFailed'));
        }
    }
   

    public function showAll()
    {
        if (! auth()->user()->can('leaves.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $leaveBalanceModel = new LeaveBalanceModel();
        $leaveTypeModel = new LeaveTypeModel();
        $departmentModel = new DepartmentsModel();
        $employeeModel = new EmployeesModel();
        $planModel = new LeavePlanModel();
        $dateModel = new LeavePlanDateModel();
        $leavesModel = model($this->modelPrefix . 'LeavesModel');
        
        // Fetch all leaves for pending and approved statuses
        $leaves = $leavesModel->whereIn('status', ['approved', 'pending'])->findAll();
        
        // Fetch active leave plans and their dates
        $plan = $planModel->findAll();
        $planDates = $dateModel->findAll(); 
        
        // Fetch approved leaves for chart
        $leavesForChart = $leavesModel->whereIn('status', ['approved'])->findAll();
    
        // Fetch all leave types
        $leaveTypes = $leaveTypeModel->findAll();
        $leaveTypesMap = [];
        foreach ($leaveTypes as $type) {
            $leaveTypesMap[$type->id] = $type->name;
        }
        
        // Compute leave counts per type for pending + approved (with join)
        $leaveCounts = $leavesModel->select('leave_types.name, COUNT(leaves.id) as count')
            ->join('leave_types', 'leave_types.id = leaves.leave_type_id')
            ->whereIn('leaves.status', ['approved', 'pending'])
            ->groupBy('leave_types.id, leave_types.name')
            ->findAll();
        
        // For chart: Compute leave counts only for approved
        $chartCounts = $leavesModel->select('leave_types.name, COUNT(leaves.id) as count')
            ->join('leave_types', 'leave_types.id = leaves.leave_type_id')
            ->where('leaves.status', 'approved')
            ->groupBy('leave_types.id, leave_types.name')
            ->findAll();
        $leaveCountsForChart = [];
        foreach ($chartCounts as $count) {
            $leaveCountsForChart[$count->name] = (int)$count->count;
        }
        
        // Fetch all employees
        $employees = $employeeModel->findAll();
        $employeesMap = [];
        $departmentsMap = [];
        foreach ($employees as $employee) {
            $employeesMap[$employee->id] = $employee->first_name . ' ' . $employee->last_name;
            $departmentsMap[$employee->id] = $employee->department_id ?? null;
        }

        // Fetch all departments
        $departments = $departmentModel->findAll();
        $departmentsMapById = [];
        foreach ($departments as $department) {
            $departmentsMapById[$department->id] = $department->name;
        }

        // Map employee department IDs to department names
        foreach ($departmentsMap as $employeeId => $departmentId) {
            $departmentsMap[$employeeId] = $departmentId ? ($departmentsMapById[$departmentId] ?? 'N/A') : 'N/A';
        }

        // Compute monthly leave requests for bar chart (past 12 months)
        $monthlyCounts = $leavesModel->select("DATE_FORMAT(start_date, '%Y-%m') as month, COUNT(id) as count")
            ->whereIn('status', ['approved'])
            ->where('start_date >=', date('Y-m-d', strtotime('-12 months'))) // Past year
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->findAll();

        helper('form');
        return $this->render($this->viewPrefix . 'leaves/show', [
            'leaves' => $leaves,
            'leaveTypes' => $leaveTypesMap,
            'leavesForChart' => $leavesForChart,
            'plan' => $plan,
            'planDates' => $planDates,
            'leaveCounts' => $leaveCounts,
            'leaveCountsForChart' => $leaveCountsForChart,
            'employees' => $employeesMap,
            'departments' => $departmentsMapById, // For the department filter dropdown
            'departmentsMap' => $departmentsMap, // For mapping employee to department in the table
            'monthlyCounts' => $monthlyCounts,
            'adminLink' => $this->adminLink,
        ]);

    }

    
    public function rejectedForm($hash_id)
    {
        if (! auth()->user()->can('leaves.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $leavesModel = model($this->modelPrefix . 'LeavesModel');
        $leave = $leavesModel->where('hash_id', $hash_id)->first();

        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/_reject', [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function editLeave($hash_id)
{
    $employeeModel = new EmployeesModel();
    $leaveTypeModel = new LeaveTypeModel();
    $leavesModel = new LeavesModel();
    $userModel = new UserModel();
    $leaveBalanceModel = new LeaveBalanceModel();
    $documentsModel = new DocumentsModel(); // Add DocumentsModel

    // Fetch the leave record by hash_id
    $leave = $leavesModel->where('hash_id', $hash_id)->first();
    if (!$leave) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
    }

    // Fetch the authenticated user
    $userId = auth()->user()->id;
    $user = $userModel->where('id', $userId)->first();
    $fullName = $user->first_name . ' ' . $user->last_name;

    // Fetch the employee associated with the leave
    $employee = $employeeModel->where('employees.id', $leave->employee_id)->first();
    if (!$employee) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
    }

    // Determine supervisor's full name
    $supervisorFullname = 'N/B';
    if ($employee->supervisor_id) {
        $userSupervisor = $userModel->where('id', $employee->supervisor_id)->first();
        if ($userSupervisor) {
            $supervisorFullname = $userSupervisor->first_name . ' ' . $userSupervisor->last_name;
        }
    }

    // Fetch leave balance
    $leaveBalance = $leaveBalanceModel->where('employee_id', $employee->id)
                                     ->orderBy('created_at', 'desc')
                                     ->first();

    // Fetch all leave types
    $leaveTypes = $leaveTypeModel->findAll();

    $documents = $documentsModel
        ->where('document_types', 'leaves')
        ->where('type_id', $leave->id)
        ->where('deleted_at', null)
        ->findAll();

    // Load form helper
    helper('form');

    // Render the edit view with necessary data
    return $this->render($this->viewPrefix . 'leaves/_edit_Leave', [
        'employee' => $employee,
        'leaveBalance' => $leaveBalance ? $leaveBalance->current_balance : 0,
        'fullName' => $fullName,
        'leave' => $leave,
        'supervisorFullname' => $supervisorFullname,
        'leaveTypes' => $leaveTypes,
        'documents' => $documents, // Pass documents to the view
        'adminLink' => $this->adminLink,
    ]);
}

   public function deleteDocument($document_id)
    {
        $documentsModel = new DocumentsModel();
        $document = $documentsModel->where('id', $document_id)->first();

        if (!$document) {
            return $this->response->setJSON(['success' => false, 'message' => 'Document not found']);
        }

        // Soft delete: set a 'deleted_at' timestamp
        $updated = $documentsModel->update($document->id, [
            'deleted_at' => date('Y-m-d H:i:s'),
        ]);

        if (!$updated) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete document']);
        }

        return $this->response->setJSON(['success' => true]);
    }

   public function editRequest($hash_id)
    {

    $employeeModel = new EmployeesModel();
    $leaveTypeModel = new LeaveTypeModel();
    $leavesModel = new LeavesModel();
    $leaveBalanceModel = new LeaveBalanceModel();
    $userModel = new UserModel();
    $documentsModel = new DocumentsModel();

    $userId = auth()->user()->id;
    $leave = $leavesModel->where('hash_id', $hash_id)->first();
    if (!$leave) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
    }

        $employee = $employeeModel->where('employees.id', $leave->employee_id)->first();
    
    if (!$employee) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
    }

    $leaveBalance = $leaveBalanceModel->where('employee_id', $employee->id)
                                    ->orderBy('created_at', 'desc')
                                    ->first();
    
        $employeeUser = $userModel->where('id', $employee->user_id)->first();
        $employeeName = $employeeUser
            ? trim(($employeeUser->first_name ?? '') . ' ' . ($employeeUser->last_name ?? ''))
            : 'N/A';

    $leaveTypeId = $this->request->getPost('leave_type');
    $askedDays = $this->request->getPost('days_needed');

    $leaveType = $leaveTypeModel->find($leaveTypeId);
        $leaveTypeDisplayName = $leaveType->name ?? 'Leave';
    
    // Prepare leave data
    $leaveData = [
        'employee_id' => $employee->id,
        'leave_type_id' => $leaveTypeId,
        'days_needed' => $askedDays,
        'start_date' => $this->request->getPost('start_date'),
        'end_date' => $this->request->getPost('end_date'),
        'return_date' => $this->request->getPost('return_date'),
        'phone_number' => $this->request->getPost('phone_number'),
        'city' => $this->request->getPost('city'),
        'reason' => $this->request->getPost('reason'),
        'kebele_wereda' => $this->request->getPost('kebele_wereda'),
        'house_number' => $this->request->getPost('house_number'),
        'status' => 'draft',
        'approver_id' => $employee->supervisor_id,
        'updated_by' => $userId,
    ];

    if (!$leavesModel->update($leave->id, $leaveData)) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveRequestFailed'));
    }

    $leaveId = $leave->id;

    // Determine if special leave type
    $leaveTypeName = strtolower($leaveType->name);
    $specialLeaves = ['sick leave', 'court leave', 'exam leave'];
    $isSpecial = in_array($leaveTypeName, $specialLeaves);

    if ($isSpecial) {
        $files = $this->request->getFiles()['documents'] ?? [];

        if (empty($files)) {
            // Rollback leave update if no documents (though since it's an update, you might want to revert changes instead of delete; adjust as needed)
            $leavesModel->delete($leaveId);
            return redirect()->to($this->adminLink)->with('error', 'Supporting documents are required for this leave type.');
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
                    // Rollback
                    $leavesModel->delete($leaveId);
                    return redirect()->to($this->adminLink)->with('error', 'Invalid file type. Only PDF, DOC, DOCX, JPG, PNG allowed.');
                }

                if ($file->getSize() > $maxSize) {
                    // Rollback
                    $leavesModel->delete($leaveId);
                    return redirect()->to($this->adminLink)->with('error', 'File exceeds 5MB size limit.');
                }

                $newName = $file->getRandomName();
                $originalName = $file->getClientName();

                // Generate unique document number using UUID to avoid duplication
                $documentNumber = $prefix . substr(str_replace('-', '', $this->generateUniqueHashId()), 0, 4);

                $uploadPath = ROOTPATH . 'public/uploads/documents/' . $documentType;

                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                if (!$file->move($uploadPath, $newName)) {
                    log_message('error', 'Failed to upload file: ' . $file->getErrorString());
                    // Rollback
                    $leavesModel->delete($leaveId);
                    return redirect()->to($this->adminLink)->with('error', 'Failed to upload document.');
                }

                $filePath = "public\\uploads\\documents\\" . $documentType . "\\" . $newName;

                $documentData = [
                        'hash_id'         => $this->generateUniqueHashId(),
                        'title'           => $employeeName . ' - ' . $leaveTypeDisplayName,
                        'description'     => $employeeName . ' - ' . $leaveTypeDisplayName,
                        'document_type'   => $documentType,
                    'document_number' => $documentNumber,
                    'document_types'  => 'leaves',
                    'type_id'         => $leaveId,
                    'path'            => $filePath,
                    'document_id'     => $leaveId,
                    'uploaded_at'     => date('Y-m-d H:i:s'),
                ];

                if (!$documentsModel->insert($documentData)) {
                    log_message('error', 'Failed to save document details: ' . json_encode($documentsModel->errors()));
                    // Rollback
                    $leavesModel->delete($leaveId);
                    return redirect()->to($this->adminLink)->with('error', 'Failed to save document details.');
                }
            }
        }
    }

    return redirect()->to($this->adminLink)->with('success', lang('Hr.leaveRequestSaveToDraft'));

}

    public function requestForm($hash_id)
    {
        if (! auth()->user()->can('leaves.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $leavesModel = model($this->modelPrefix . 'LeavesModel');
        $leave = $leavesModel->where('hash_id', $hash_id)->first();

        if (! $leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/_request_approval', [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
        ]);
    }
   /**
     * Display the Edit form for a single leave.
     *
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $leavesModel = model($this->modelPrefix . 'leavesModel');

        $leave = $leavesModel->where('hash_id', $hashId)->first();

        $restrictedStatuses = ['approved', 'rejected', 'pending','ceo_pending', 'hr_pending'];
        // Check if the current request has a restricted status
        if (in_array($leave->approval_status, $restrictedStatuses)) {
            // Only allow superadmin to edit
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }
        if ($leave === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('leaves.leave')]));
        }

        $this->getHugeRTE();

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/form', [
            'leave'           => $leave,
            'adminLink'      => $this->adminLink,
        ]);
    }

    /**
     * Creates new or saves an edited a leave.
     *
     * @return RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $leaveId = $this->request->getPost('id');
        // need this link to use in ->to instead of ->back
        // (because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($leaveId ?: 'new');

        if (! auth()->user()->can('leaves.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $leavesModel = model($this->modelPrefix . 'leavesModel');

        $leave = $leaveId !== null
            ? $leavesModel->find($leaveId)
            : new leave();

        /**
         * if there is a leave id (so we run an update operation)
         * but such leave is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($leave === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('leaves.leave')]));
        }

        /** set the post values to the object */
        
        $leave->fill($this->request->getPost());
        /** storing the id to store the updated by value  */
        $userId = auth()->user()->id ?? null;

        if (empty($leave->hash_id)) {
        
            $leave->created_by = $userId;

        // If you want to store the user ID instead, use this:
            $leave->hash_id = $this->generateUniqueHashId();
    }else{
        // set updated_by for existing record
        $leave->updated_by = $userId;
    }
    

        $validation = Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($leavesModel->validationRules, $leave->validationRules('meta')));

        // $leavesModel->checkRules();

        /** attempt validate */
        if (! $validation->run($leave->toArray())) {
            // dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($leave->hasChanged('title')||$leave->hasChanged('description')) {
            $leavesModel->save($leave);
        }

        if (! isset($leave->id) || ! is_numeric(($leave->id))) {
            $leave->id = $leavesModel->getInsertID();
        }

        $leave->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink .'edit/'.  $leave->hash_id)->with('message', lang('Bonfire.resourceSaved', [lang('leaves.leave')]));
    }

   public function addNewBalance($hashId)
    {
        if (!auth()->user()->can('leaves.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $employeeModel = new EmployeesModel();
        $leaveTypeModel = new LeaveTypeModel(); 
        $leaveBalanceModel = new LeaveBalanceModel();

        $employee = $employeeModel->where('employees.hash_id', $hashId)->first();
        if (!$employee) {
            return redirect()->to($this->adminLink . 'addLeaveBalance')->with('error', lang('Hr.employeeNotFound'));
        }

        helper('form');

        // Prepare data for insert
        $postData = $this->request->getPost();
        
        // Validate and format the date
        $dataDate = $postData['data_date'] ?? null;
        if ($dataDate && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataDate)) {
            return redirect()->back()->with('error', lang('Hr.invalidDateFormat'));
        }

        $insertData = [
            'hash_id' => $this->generateUniqueHashId(),
            'employee_id' => $employee->id,
            'leave_type_id' => '2', // Annual Leave
            'current_balance' => $postData['amount'],
            'data' => $dataDate, // Use the date from the form
            'note' => $postData['reason'] ?? null,
            'created_at' => date('Y-m-d H:i:s'), // Set creation timestamp
            'updated_at' => date('Y-m-d H:i:s'), // Set update timestamp
        ];

        // Insert into leave_balances
        if ($leaveBalanceModel->insert($insertData)) {
            return redirect()->to($this->adminLink . 'addLeaveBalance')->with('success', lang('Hr.balanceAddedSuccessfully'));
        } else {
            return redirect()->back()->with('error', lang('Hr.addBalanceFailed') . ': ' . implode(', ', $leaveBalanceModel->errors()));
        }
    }
   public function addBalance($hashId){


        if (! auth()->user()->can('leaves.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $employeeModel = new EmployeesModel();
        $leaveTypeModel = new LeaveTypeModel();
        $leaveBalanceModel = new LeaveBalanceModel();

        $employee = $employeeModel->where('employees.hash_id', $hashId)->first();

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }

        $leaveTypes = $leaveTypeModel->findAll();

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/_add_balance', [
            'employee' => $employee,
            'leaveTypes' => $leaveTypes,
            'adminLink' => $this->adminLink,
        ]);

   }

   

  public function requestLeaveBalance()
{
    $leaveBalanceModel = new LeaveBalanceModel();
    $leaveTypeModel = new LeaveTypeModel();
    $employeeModel = new EmployeesModel();
    $userModel = new UserModel();  // Added for first/last name fetching

    // Fetch pending leave balance requests
    $leaveBalance = $leaveBalanceModel->whereIn('status', ['pending'])->findAll();

    // Fetch employees
    $employees = $employeeModel->findAll();
    $employeesMap = [];
    $empMap = [];

    // Fetch all users to map first/last names
    $users = $userModel->findAll();
    $userMap = [];
    foreach ($users as $u) {
        $userMap[$u->id] = $u;
    }

    // Populate employee map with first + last name from users via user_id
    foreach ($employees as $e) {
        $fullName = 'N/A';
        if (isset($userMap[$e->user_id])) {
            $user = $userMap[$e->user_id];
            $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        } elseif (!empty($e->fullname)) {
            $fullName = $e->fullname;
        } elseif (!empty($e->name)) {
            $fullName = $e->name;
        }
        $empMap[$e->id] = $fullName;
        $employeesMap[$e->id] = $e;
    }

    // Fetch leave types
    $leaveTypes = $leaveTypeModel->findAll();
    $leaveTypesObj = [];
    foreach ($leaveTypes as $lt) {
        $leaveTypesObj[$lt->id] = $lt;
    }

    // All leave balances
    $allLeaveBalances = $leaveBalanceModel->findAll();

    // Count rejected
    $rejectedCount = 0;
    foreach ($allLeaveBalances as $lb) {
        if ($lb->status === 'rejected') {
            $rejectedCount++;
        }
    }

    // Get latest leave balance record per employee
    $latest = [];
    foreach ($allLeaveBalances as $lb) {
        $eid = $lb->employee_id;
        if (!isset($latest[$eid]) || strtotime($lb->data) > strtotime($latest[$eid]->data)) {
            $latest[$eid] = $lb;
        }
    }

    // --- Find employees eligible for renewal ---
    $eligible = [];
    foreach ($latest as $lb) {
        $status = $lb->status ?? null;

        // Check if status is null or approved AND current balance is 0
        
        $isEligible = false;
            if ($status === null) {
                $isEligible = ($lb->current_balance == 0);
            } elseif ($status === 'approved') {
                $isEligible = true;  // No balance check needed for approved
            }

            if($isEligible){
            // Find first entry for this employee
            $firstEntry = $leaveBalanceModel->where('employee_id', $lb->employee_id)
                                            ->orderBy('data', 'ASC') // first recorded leave entry
                                            ->first();

            if ($firstEntry) {
                $firstDate = $firstEntry->data;
                
                $currentDateStr = date('Y-m-d');

                // Calculate how many years since the first entry
                $yearsWorked = (strtotime($currentDateStr) - strtotime($firstDate)) / (365.25 * 24 * 3600);

                $ltId = $lb->leave_type_id;
                if (isset($leaveTypesObj[$ltId])) {
                    $lt = $leaveTypesObj[$ltId];
                    $gap = $lt->incremental_gap;
                    $qty = $lt->quantity; // base quantity (default 16)

                    // --- RENEWAL BALANCE CALCULATION ---
                    if ($yearsWorked < $gap) {
                        // Case 1: Employee’s service is less than the incremental gap
                        $renewalAmount = $qty;
                    } else {
                        // Case 2: Employee’s service exceeds or meets the gap
                        $increments = floor($yearsWorked / $gap);
                        $renewalAmount = $qty + $increments;
                    }

                    $totalRenewalAmount = $renewalAmount;
                    if ($status === 'approved') {
                        $totalRenewalAmount += (float) ($lb->current_balance ?? 0);
                    }

                    $emp = $employeesMap[$lb->employee_id] ?? null;
                    $hiredDate = $emp->hire_date ?? $firstDate;

                    $eligibleItem = (object) [
                        'lb' => $lb,
                        'employee_name' => $empMap[$lb->employee_id] ?? 'N/A',
                        'hired_date' => $hiredDate,
                        'renewal_amount' => $totalRenewalAmount
                    ];

                    $eligible[] = $eligibleItem;
                }
            }
        }
    }

    // --- Find employees that meet carry forward warning conditions but have not requested ---
    $notRequested = [];
    $annualLeaveType = $leaveTypeModel->where('name', 'Annual Leave')->where('is_active', 1)->first();
    if ($annualLeaveType) {
        $carry_forward_expiry_months = isset($annualLeaveType->carry_forward_expiry_months) ? (int)$annualLeaveType->carry_forward_expiry_months : 0;
        $renewalMonth = (int)$annualLeaveType->renewed_date; // Assuming this stores month number
        $currentMonth = (int)date('n');

        if ($carry_forward_expiry_months > 0 && $renewalMonth > 0 && $currentMonth === $renewalMonth) {
            foreach ($latest as $lb) {
                if ($lb->leave_type_id != $annualLeaveType->id) continue;
                $status = $lb->status ?? null;
                // NEW: Skip if latest status is pending or approved
                if ($status === 'pending' || $status === 'approved') {
                    continue;
                }
                $hasPositiveBalance = isset($lb->current_balance) && is_numeric($lb->current_balance) && $lb->current_balance > 0;

                if ($hasPositiveBalance) {
                    // Get all balances for this employee and leave type
                    $allEmployeeBalances = $leaveBalanceModel->where('employee_id', $lb->employee_id)
                                                            ->where('leave_type_id', $annualLeaveType->id)
                                                            ->orderBy('data', 'asc')
                                                            ->findAll();

                    if (count($allEmployeeBalances) > 0) {
                        $earliestBalanceDate = strtotime($allEmployeeBalances[0]->data);
                        $currentTime = time();
                        $monthsEmployed = ($currentTime - $earliestBalanceDate) / (30.44 * 24 * 60 * 60);

                        $hasBeenEmployedLongEnough = $monthsEmployed >= $carry_forward_expiry_months;
                        $divisionResult = $monthsEmployed / $carry_forward_expiry_months;
                        $fractional = $divisionResult - floor($divisionResult);

                        // If fractional part is 0.8 or higher, round upward (treat as whole number, no decimal)
                        $isDecimalResult = ($fractional > 0 && $fractional < 0.8);

                        // Check if they have a pending carry forward request
                        $hasPendingRequest = false;
                        foreach ($leaveBalance as $pendingLb) {
                            if ($pendingLb->employee_id == $lb->employee_id && $pendingLb->leave_type_id == $annualLeaveType->id) {
                                $hasPendingRequest = true;
                                break;
                            }
                        }

                        if ($hasBeenEmployedLongEnough && !$isDecimalResult && !$hasPendingRequest) {
                            $emp = $employeesMap[$lb->employee_id] ?? null;
                            $hiredDate = $emp->hire_date ?? date('Y-m-d', $earliestBalanceDate);

                            $notRequestedItem = (object) [
                                'lb' => $lb,
                                'employee_name' => $empMap[$lb->employee_id] ?? 'N/A',
                                'hired_date' => $hiredDate,
                                'leave_amount' => (float) $lb->current_balance
                            ];

                            $notRequested[] = $notRequestedItem;
                        }
                    }
                }
            }
        }
    }

    $eligibleCount = count($eligible);
    $pendingCount = count($leaveBalance);
    $notRequestedCount = count($notRequested);

    helper('form');

    return $this->render($this->viewPrefix . 'leaves/request', [
        'leaveBalance' => $leaveBalance,
        'eligible' => $eligible,
        'notRequested' => $notRequested,
        'empMap' => $empMap,
        'pendingCount' => $pendingCount,
        'rejectedCount' => $rejectedCount,
        'eligibleCount' => $eligibleCount,
        'notRequestedCount' => $notRequestedCount,
        'adminLink' => $this->adminLink,
    ]);
}
    public function approvalRequestForm($hash_id){

         $leaveBalanceModel = new LeaveBalanceModel();

        $leaveBalance = $leaveBalanceModel->where('hash_id',$hash_id)->first();
        if (! $leaveBalance) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveRequestNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/_approval_request', [
            'leaveBalance' => $leaveBalance,
            'adminLink' => $this->adminLink,
        ]);

    }

    public function approveRenewalRequest($hash_id){

        $leaveBalanceModel = new LeaveBalanceModel();
        $leaveBalance = $leaveBalanceModel->where('hash_id', $hash_id)->first();

        if (!$leaveBalance) {
            return redirect()->back()->with('error', 'Leave request not founded');
        }
        $now = date('Y-m-d');
        $leaveBalance->status = 'approved'; 

        if($leaveBalanceModel->save($leaveBalance)){
             return redirect()->to($this->adminLink . 'requestLeaveBalance')
                ->with('message', lang('Hr.successfullApproved'));
        }else {
            return redirect()->to($this->adminLink . 'requestLeaveBalance')
                ->with('error', 'Failed to insert new leave balance record.');
        }

    }

    public function bulkRenewalSave()
{
    $leaveBalanceModel = new LeaveBalanceModel();
    $response = ['success' => false, 'message' => ''];

        $rows = $this->request->getPost('rows') ?? [];
        $inserted = 0;
        $errors = [];

        foreach ($rows as $row) {
            $employeeId = (int) ($row['employee_id'] ?? 0);
            $leaveTypeId = (int) ($row['leave_type_id'] ?? 0);
            $currentBalance = (float) ($row['current_balance'] ?? 0);

            if (!$employeeId || !$leaveTypeId || $currentBalance < 0) {
                $errors[] = "Invalid data for employee ID {$employeeId}";
                continue;
            }

            // Generate hash_id (e.g., using random_bytes or uniqid)
            $hashId = bin2hex(random_bytes(8));

            // Prepare data for insertion
            $data = [
                'hash_id' => $hashId,
                'employee_id' => $employeeId,
                'leave_type_id' => $leaveTypeId,
                'current_balance' => $currentBalance,
                'status' => 'approved',
                'data' => date('Y-m-d H:i:s'),  
                'note' => 'Bulk Renewal',  
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Insert into DB
            if ($leaveBalanceModel->insert($data)) {
                $inserted++;
            } else {
                $errors[] = $leaveBalanceModel->errors();
            }
        }

        if ($inserted > 0) {
            $response['success'] = true;
            $response['message'] = "Successfully inserted {$inserted} renewal requests.";
        } else {
            $response['message'] = 'No records inserted. ' . implode('; ', $errors);
        }
    
        $response['message'] = 'Invalid request method.';
    

    return $this->response->setJSON($response);
}

    public function rejectRequestForm($hash_id){
        
    
        $leaveBalanceModel = new LeaveBalanceModel();

        $leaveBalance = $leaveBalanceModel->where('hash_id',$hash_id)->first();
        if (! $leaveBalance) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.leaveRequestNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'leaves/_reject_request', [
            'leaveBalance' => $leaveBalance,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function rejectRenewalRequest($hash_id){

        $leaveBalanceModel = new LeaveBalanceModel();
        $leaveBalance = $leaveBalanceModel->where('hash_id', $hash_id)->first();

        if (!$leaveBalance) {
            return redirect()->back()->with('error', 'Leave request not founded');
        }
        $employee = $leaveBalance->employee_id;
        $now = date('Y-m-d');
        $leaveBalance->status = 'rejected'; 
        
        

        $leaveBalanceData = [
            'employee_id' => $employee,
            'hash_id' => $this->generateUniqueHashId(),
            'data' => $now,
            'leave_type_id' => '2',
            'current_balance' => '0',
        ];

         if ($leaveBalanceModel->insert($leaveBalanceData) && $leaveBalanceModel->save($leaveBalance)) {
            return redirect()->to($this->adminLink.'requestLeaveBalance')
                ->with('message', lang('Hr.successfullRejected'));
        } else {
            return redirect()->to($this->adminLink . 'requestLeaveBalance')
                ->with('error', 'Failed to insert new leave balance record.');
        }
            
    }
    


   public function showPlan($hash_id){

        $leavePlanModel = new LeavePlanModel();
        $leavePlanDateModel = new LeavePlanDateModel();
        $employeeModel = new EmployeesModel();
        $userModel = new UserModel();

        $employee = $employeeModel->where('employees.hash_id', $hash_id)->first();
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.employeeNotFound'));
        }
        $plan = $leavePlanModel->where('employee_id', $employee->id)->first();
        if (! $plan) {
            return redirect()->to($this->adminLink)->with('error', 'No leave plan found for this employee.');
        }
        $planDates = $leavePlanDateModel->where('plan_id', $plan->id)->findAll();
        if (!$planDates) {
            return redirect()->to($this->adminLink)->with('error', 'No leave plan dates found for this plan.');
        }
        $user = $userModel->where('id', $employee->user_id)->first();
        $employeeName = $user->first_name . ' ' . $user->last_name;
        helper('form');
        return $this->render($this->viewPrefix . 'leaves/_show_plan', [
            'plan' => $plan,
            'planDates' => $planDates,
            'employee' => $employee,
            'employeeName' => $employeeName,
            'adminLink' => $this->adminLink,
        ]);
   }

public function savePlan()
{
    if (!$this->request->is('post')) {
        return redirect()->to($this->adminLink)->with('error', 'Invalid request method.');
    }

    $planModel = new LeavePlanModel();
    $dateModel = new LeavePlanDateModel();

    $plans = $this->request->getPost('plans');

    if (empty($plans) || !is_array($plans)) {
        return redirect()->to($this->adminLink)->with('error', 'No plan data submitted.');
    }

    $successCount = 0;
    $errors = [];

    foreach ($plans as $empId => $planData) {
        $employeeId = $planData['employee_id'] ?? $empId;
        $totalDays = (int) ($planData['total_days'] ?? 0);
        $startDates = $planData['start_dates'] ?? [];
        $endDates = $planData['end_dates'] ?? [];

        if (count($startDates) !== count($endDates) || empty($startDates)) {
            $errors[] = "Invalid date ranges for employee ID {$employeeId}.";
            continue;
        }

        // ✅ Soft delete all existing plans and related dates for this employee
        $existingPlans = $planModel->where('employee_id', $employeeId)->findAll();
        if (!empty($existingPlans)) {
            foreach ($existingPlans as $oldPlan) {
                $planModel->delete($oldPlan->id); // Soft delete (requires soft deletes enabled in model)
                $dateModel->where('plan_id', $oldPlan->id)->delete(); // Soft delete related dates
            }
        }

        // ✅ Prepare new plan data
        $planInsertData = [
            'employee_id' => $employeeId,
            'hash_id' => $this->generateUniqueHashId(),
            'plan_date' => date('Y-m-d'),
            'leave_type' => 'annual',
            'status' => 'planned',
            'approver_id' => auth()->user()->id,
            'total_days' => $totalDays,
        ];

        if (!$planModel->insert($planInsertData)) {
            $errors[] = "Failed to save plan for employee ID {$employeeId}: " . implode(' ', $planModel->errors());
            continue;
        }

        $planId = $planModel->getInsertID();

        // ✅ Save each date range for the plan
        for ($i = 0; $i < count($startDates); $i++) {
            $startDate = $startDates[$i];
            $endDate = $endDates[$i];

            if (!strtotime($startDate) || !strtotime($endDate) || strtotime($endDate) < strtotime($startDate)) {
                $errors[] = "Invalid dates for employee ID {$employeeId}: {$startDate} to {$endDate}.";
                continue;
            }

            $start = new \DateTime($startDate);
            $end = new \DateTime($endDate);
            $daysTaken = $end->diff($start)->days + 1;

            $dateInsertData = [
                'plan_id' => $planId,
                'hash_id' => $this->generateUniqueHashId(),
                'start_date' => $startDate,
                'end_date' => $endDate,
                'days_taken' => $daysTaken,
                'half_day' => 0,
                'reason' => '',
            ];

            if (!$dateModel->insert($dateInsertData)) {
                $errors[] = "Failed to save date range for plan ID {$planId}: " . implode(' ', $dateModel->errors());
            }
        }

        $successCount++;
    }

    if (!empty($errors)) {
        return redirect()->to($this->adminLink)->with('error', implode('<br>', $errors));
    }

    return redirect()->to($this->adminLink)->with('success', "{$successCount} leave plans saved successfully.");
}


  public function addLeaveBalance()
    {
        $db = \Config\Database::connect(); 
        
        $leavesModel = model($this->modelPrefix . 'LeavesModel');
        $leaveBalanceModel = new LeaveBalanceModel(); 
        
        
        $builder = $db->table('employees');
        $employees = $builder->select('employees.*, u.first_name, u.last_name') // Include user names
            ->join('users u', 'employees.user_id = u.id', 'left') // JOIN users table via user_id
            ->join('leave_balances lb', 'employees.id = lb.employee_id', 'left')
            ->where('lb.employee_id IS NULL')
            ->get()
            ->getResult(); 
        
        $leave = $leavesModel->findAll();
        
        return $this->render($this->viewPrefix . 'leaves/leaveBalance', [
            'employees'      => $employees,
            'leave'          => $leave,
            'adminLink'      => $this->adminLink,
        ]);
    }

    public function approve($hashId)
    {
        $leavesModel = model($this->modelPrefix . 'LeavesModel');
        $leaveBalanceModel = new LeaveBalanceModel();
        $leaveTypeModel = new LeaveTypeModel();
        $documentsModel = new DocumentsModel();
        
        $leave = $leavesModel->where('hash_id', $hashId)->first();

        if (!$leave) {
            return redirect()->back()->with('error', 'Leave not found.');
        }

        $now = date('Y-m-d'); // if the time is needed add this H:i:s
        
        $leave->status = 'approved'; 
        $leave->approved_at = $now;
        $leave->updated_at = $now;
        
        // Attempt to save the leave
        if ($leavesModel->save($leave)) {
            $documentsModel
                ->where('document_types', 'leaves')
                ->where('type_id', $leave->id)
                ->where('deleted_at', null)
                ->set(['status' => 'approved'])
                ->update();

            // Get the leave type to check if it's annual leave
            $leaveType = $leaveTypeModel->where('id', $leave->leave_type_id)->first();
            
            // Only update balance for annual leave
            if ($leaveType && strtolower($leaveType->name) === 'annual leave') {
                // Get the latest leave balance for the employee and leave type
                $latestBalance = $leaveBalanceModel
                    ->where('employee_id', $leave->employee_id)
                    ->where('leave_type_id', $leave->leave_type_id)
                    ->orderBy('updated_at', 'DESC')
                    ->first();

                // Compute the new balance
                $previousBalance = $latestBalance ? $latestBalance->current_balance : 0;
                $newBalance = $previousBalance - $leave->days_needed;
                
                // Ensure balance doesn't go negative 
                if ($newBalance < 0) {
                    $newBalance = 0; // Or handle differently based on your requirements
                }
                
                // Always insert a new balance record (for history/audit trail)
                $inserted = $leaveBalanceModel->insert([
                    'hash_id' => $this->generateUniqueHashId(),
                    'employee_id' => $leave->employee_id,
                    'leave_type_id' => $leave->leave_type_id,
                    'current_balance' => $newBalance,
                    'created_at' => $now,
                    'updated_at' => $now,
                    //'created_by' => $leave->created_by, // Uncomment and adjust if needed
                ]);
                
                if (!$inserted) {
                    return redirect()->back()->with('error', 'Failed to update leave balance.');
                }
            }
            
            return redirect()->to($this->adminLink)->with('message', lang('Hr.successfullApproved'));
        } else {
            return redirect()->back()->with('error', 'Failed to approve leave.');
        }
    }


            public function rejected($hashId)
            {


            $leavesModel = model($this->modelPrefix . 'LeavesModel');
            $leave = $leavesModel->where('hash_id', $hashId)->first();

            if (!$leave) {
                 return redirect()->back()->with('error', 'Leave not found.');
            }


                $now = date('Y-m-d');// if the time is needed add this H:i:s
            
                $leave->status = 'rejected'; 
                $leavesModel->save($leave);

                return redirect()->to($this->adminLink)->with('message', lang('Hr.successfullRejected', [$leave->title]));
            }


             public function backToDraft($hashId)
            {
                
             $leavesModel = model($this->modelPrefix . 'LeavesModel');
             $leave = $leavesModel->where('hash_id', $hashId)->first();

            if (!$leave) {
                 return redirect()->back()->with('error', 'Leave not found.');
            }

                $comment = $this->request->getPost('comment_back-to-draft');
                $now = date('Y-m-d');// if the time is needed add this H:i:s
            
            
                $leave->status = 'draft';
                $leave->comment = $comment;
                $leave->commented_at = $now;
                
                
                $leavesModel->save($leave);

                return redirect()->to($this->adminLink)->with('message', lang('Hr.successfullConvertedToDraft', [$leave->title]));
            }


    /**
     * Delete the specified user.
     *
     * @return RedirectResponse
     */
    public function delete(int $leaveId)
    {
        if (! auth()->user()->can('leaves.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $leavesModel = model($this->modelPrefix . 'LeavesModel');
        /** @var User|null $user */
        $leave = $leavesModel->find($leaveId);

        if ($leave === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.leave')]));
        }

        if (! $leavesModel->delete($leave->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.leave')]));
    }

    /**
     * Deletes multiple leaves from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (! auth()->user()->can('leaves.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Hr.leaves')]));
        }
        $ids = array_keys($ids);

        $leavesModel = model($this->modelPrefix . 'LeavesModel');

        if (! $leavesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.leaves')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $leavesModel = model($this->modelPrefix . 'LeavesModel');
        $validation = Services::validation();
        $validation->setRules($leavesModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    private function getHugeRTE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src'            => 'https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Hr\Views\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url'    => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
        
    }
   





    private function generateUniqueHashId(): string
    {
        // Generate 9 random bytes (results in 18 hex characters)
        // You can adjust the number of bytes (e.g., 16 for 32 hex chars) if needed
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        // Optional: Check for collisions (very unlikely with 9 bytes, but good practice for critical systems)
        // $leaveModel = new LeaveModel();
        // while ($leaveModel->where('hash_id', $hashId)->first()) {
        //     $randomBytes = random_bytes(9);
        //     $hashId = bin2hex($randomBytes);
        // }

        return $hashId;
    }
}








    