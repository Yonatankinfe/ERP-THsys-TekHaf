<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Hr\Entities\Grievance;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Hr\Models\DocumentsModel;
use App\Modules\Departments\Models\DepartmentsModel;
use Bonfire\Users\Models\UserModel;


// use CodeIgniter\Database\Exceptions\DataException;

class GrievancesController extends AdminController
{
    protected $grievancesFilter;
    protected $grievancesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Hr\Views\\';
    protected $modelPrefix = 'App\Modules\Hr\Models\\';
    protected $userModel;
    protected $employeeModel;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
            $this->grievancesFilter = model($this->modelPrefix . 'GrievancesFilter');
            $this->grievancesModel  = model($this->modelPrefix . 'GrievancesModel');
            $this->adminLink   = site_url(ADMIN_AREA . '/hr/grievances/');
            $this->employeeModel = new EmployeesModel();
            $this->userModel = new UserModel();
            $this->documentsModel = new DocumentsModel();
            $this->documentModel = new DocumentsModel();
            $this->departmentModel = new DepartmentsModel();

    }

        public function list()
        {
            if (! auth()->user()->can('grievances.list')) {
                return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
            }

            $userId = auth()->user()->id;
            $employee = $this->employeeModel->getEmployeeByUserId($userId);
            

            if (empty($employee)) {
                // No employee record found, set defaults
                $view = $this->request->hasHeader('HX-Request')? $this->viewPrefix . '_table': $this->viewPrefix . 'list';
                $data = [
                    'totalCases' => 0,
                    'pendingCases' => 0,
                    'closedCases' => 0,
                    'appealedCases' => 0,
                    'allGrievances' => [],
                    'pendingGrievances' => [],
                    'closedGrievances' => [],
                    'appealedGrievance' => [],
                    'employee' => null,
                    'headers' => [
                        'id'         => lang('Hr.id'),
                        'title'      => lang('Hr.title'),
                        'excerpt'    => lang('Hr.excerpt'),
                        'category'   => lang('Hr.category'),
                        'updated_at' => lang('Hr.updated'),
                    ],
                    'showSelectAll' => true,
                    'adminLink'      => $this->adminLink,
                ];
                return $this->render($view , $data); 
            }

            // Fetch counts
            $totalCases = $this->grievancesModel->getTotalCount($employee->id);
            
            $pendingCases = $this->grievancesModel->getCountAllResults($employee->id,$status ='pending');
            $closedCases = $this->grievancesModel->getCountAllResults($employee->id,$status ='closed');
            $appealedCases = $this->grievancesModel->getCountAllResults($employee->id,$status ='appealed');

            // Fetch all grievances for client-side filtering/tabs (assuming small dataset for employee's own records)
            $allGrievances = $this->grievancesModel->getGrievancesByEmployeeID($employee->id);

            $pendingGrievances = $this->grievancesModel->getEmployeeGrievancesByStatus($employee->id, $status='pending');
            $closedGrievances = $this->grievancesModel->getEmployeeGrievancesByStatus($employee->id, $status='closed');
            $appealedGrievance = $this->grievancesModel->getEmployeeGrievancesByStatus($employee->id, $status='appealed');
            // Optional: Apply server-side filters if needed, but keeping client-side for tabs/search
            // $this->grievancesFilter->filter($this->request->getGet('filters'));

            $view = $this->request->hasHeader('HX-Request')
                ? $this->viewPrefix . 'grievances/_table'
                : $this->viewPrefix . 'grievances/list';
            $data = [
                'totalCases' => $totalCases,
                'pendingCases' => $pendingCases,
                'closedCases' => $closedCases,
                'allGrievances' => $allGrievances,
                'pendingGrievances' => $pendingGrievances,
                'closedGrievances' => $closedGrievances,
                'appealedGrievance' => $appealedGrievance,
                'appealedCases' => $appealedCases,
                'employee' => $employee, // For display in table if needed
                'headers' => [
                    'id'         => lang('Grievances.id'),
                    'title'      => lang('Grievances.title'),
                    'excerpt'    => lang('Grievances.excerpt'),
                    'category'   => lang('Grievances.category'),
                    'updated_at' => lang('Grievances.updated'),
                ],
                'showSelectAll' => true,
                'adminLink'      => $this->adminLink,
            ];
            return $this->render($view,$data);
        }

    /**
     * Display the "new grievance" form.
     */
    public function create()
    {
        if (! auth()->user()->can('grievances.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $userModel = $this->userModel; 
        $grievance       = $this->grievancesModel;
        // dd($grievance->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));
        $this->getHugeRTE();

        $userId = auth()->user()->id;
        $employee = $this->employeeModel->getEmployeeByUserId($userId);
        $documentName = null;
        $documentPath = null;


        helper('form');

        $data =  [
            'grievance'           => $grievance,
            'employee'        => $employee,
            'userId'  => $userId,
            'adminLink'      => $this->adminLink,
            'documentPath' => $documentPath,
            'documentName' => $documentName,
        ];

        $view = $this->viewPrefix . 'grievances/form';

        return $this->render($view,$data);
    }

    public function approvalForm($hash_id)
    {
        if (! auth()->user()->can('grievances.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $grievance = $grievancesModel->where('hash_id', $hash_id)->first();

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_approval', [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ]);
    }
    public function backToDraftForm($hash_id)
    {
        if (! auth()->user()->can('grievances.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $grievance = $grievancesModel->where('hash_id', $hash_id)->first();

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_back_to_draft', [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ]);
    }
    public function rejectedForm($hash_id)
    {
        if (! auth()->user()->can('grievances.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $grievance = $grievancesModel->where('hash_id', $hash_id)->first();

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_reject', [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ]);
    }

        public function requestForm($hash_id)
    {
        if (! auth()->user()->can('grievances.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $grievance = $grievancesModel->where('hash_id', $hash_id)->first();

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_request_approval', [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ]);
    }
   /**
     * Display the Edit form for a single grievance.
     *
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    
    {
        $documentsModel = new DocumentsModel();

        if (! auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievancesModel = model($this->modelPrefix . 'grievancesModel');

        $grievance = $grievancesModel->where('hash_id', $hashId)->first();

        $restrictedStatuses = ['approved', 'rejected', 'pending','ceo_pending', 'hr_pending'];
        // Check if the current request has a restricted status
        if (in_array($grievance->status, $restrictedStatuses)) {
            // Only allow superadmin to edit
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }

        $grievance->attachment = null;
        $documentName = null;
        $documentPath = null;

        if (!empty($grievance->attachment_id)) {
            $grievance->attachment = $documentsModel->find($grievance->attachment_id);
            if ($grievance->attachment) {
                $documentName = $grievance->attachment->document_number ?? $grievance->attachment->document_number ?? 'Unknown File';
                $documentPath = $grievance->attachment->path ?? $grievance->attachment->path ?? null;
            }
        }

        $userId = auth()->user()->id ?? null;
        $employee = $this->employeeModel->where('user_id', $userId)->first();
        $employeeId = $employee ? $employee->id : null;
        if ($grievance === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('grievances.grievance')]));
        }

        $this->getHugeRTE();

        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'documentName'   => $documentName,
            'documentPath'   => $documentPath,
            'grievance'           => $grievance,
            'adminLink'      => $this->adminLink,
        ]);
    }

    /**
     * Creates new or saves an edited a grievance.
     *
     * @return RedirectResponse|void
     *
     * @throws ReflectionException
     */
   public function save()
    {
        
        $grievanceId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($grievanceId ?: 'new');

        if (! auth()->user()->can('grievances.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->user()->id;
        $employee = $this->employeeModel->getEmployeeByUserId($userId);

        if (empty($employee)) {
            return redirect()->to($currentUrl)->with('error', 'No employee record found. Cannot create or update grievance.');
        }

        $employeeId = $employee->id;

        

        $grievance = $grievanceId !== null
            ? $this->grievancesModel->find($grievanceId)
            : new grievance();

        /**
         * if there is a grievance id (so we run an update operation)
         * but such grievance is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($grievance === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('grievances.grievance')]));
        }

        // For edits: Preserve original employee_id before fill() overwrites it
        $originalEmployeeId = null;
        $isEdit = ($grievanceId !== null);
        if ($isEdit) {
            $originalEmployeeId = $grievance->employee_id;
        }

        /** set the post values to the object */
        $grievance->fill($this->request->getPost());

        if (empty($grievance->hash_id)) {
            $grievance->employee_id = $employeeId;
            $grievance->status = 'draft';
            $grievance->hash_id = $this->generateUniqueHashId();
        } else {
            // For edits: Restore original employee_id if not explicitly provided in POST
            if ($isEdit && empty($this->request->getPost('employee_id'))) {
                $grievance->employee_id = $originalEmployeeId;
            }
        }

        $validation = Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($this->grievancesModel->validationRules, $grievance->validationRules('meta')));

        // $grievancesModel->checkRules();

        /** attempt validate */
        if (! $validation->run($grievance->toArray())) {
            // dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($grievance->hasChanged('employee_id') ||
            $grievance->hasChanged('category') ||
            $grievance->hasChanged('subject') ||
            $grievance->hasChanged('description') ||
            $grievance->hasChanged('status')) {
            $this->grievancesModel->save($grievance);
        }

        if (! isset($grievance->id) || ! is_numeric(($grievance->id))) {
            $grievance->id = $this->grievancesModel->getInsertID();
        }

        $uploadedFile = $this->request->getFile('document');
        if ($uploadedFile && $uploadedFile->isValid() && !$uploadedFile->hasMoved()) {
            $uploadPath = ROOTPATH . 'public\uploads\documents\grievance';
            if (! is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $newName = $uploadedFile->getRandomName();
            $uploadedFile->move($uploadPath, $newName);
            $filePath = "uploads//documents//grievance//$newName";

            // Use the correct employee_id (fallback to original if corrupted)
            $docEmployeeId = $grievance->employee_id ?? $originalEmployeeId ?? $employeeId;

            // Prepare document data
            $docData = [
                'hash_id' => $this->generateUniqueHashId(),
                'document_number' => 'GRV-' . date('Y') . '-' . str_pad($grievance->id, 4, '0', STR_PAD_LEFT),
                'document_type' => 'grievance',
                'employee_id' => $docEmployeeId,
                'path' => $filePath,
                'document_id' => $grievance->id,
                'uploaded_at' => date('Y-m-d H:i:s'),
                'generated_date' => date('Y-m-d'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $docId = $this->documentsModel->insert($docData);

            if ($docId) {
                $grievance->attachment_id = $docId;
                $this->grievancesModel->save($grievance);
            }
        }

        // Redirect logic (add this if missing in your original)
        if ($isEdit) {
            return redirect()->to($this->adminLink . 'edit/' . $grievance->hash_id)
                ->with('message', lang('Bonfire.successfullyUpdated', [lang('grievances.grievance')]));
        } else {
            return redirect()->to($this->adminLink)
                ->with('message', lang('Hr.successfullyCreated', [lang('grievances.grievance')]));
        }
    }


    /**
     * Display grievance request dashboard
     */
    public function request()
        {
            $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
            // Calculate statistics
            $thisMonthCases = $grievancesModel
                ->where('status','pending')
                ->where('MONTH(created_at)', date('m'))
                ->where('YEAR(created_at)', date('Y'))
                ->countAllResults();
                
            $pendingCases = $grievancesModel->where('status', 'pending')->countAllResults();
            $closedCases = $grievancesModel->where('status', 'closed')->countAllResults();
            $appealedCases = $grievancesModel->where('status', 'appealed')->countAllResults();
            
            // Fetch data for tables
            $pendingCasesList = $grievancesModel->where('status', 'pending')->findAll();
            $appealedCasesList = $grievancesModel->where('status', 'appealed')->findAll();
            $closedGrievances  = $grievancesModel->where('status', 'closed')->findAll();
            
            // Get categories from model
            $categories = $grievancesModel->grievanceCategories;

            return $this->render($this->viewPrefix . 'request', [
                'thisMonthCases' => $thisMonthCases,
                'pendingCases' => $pendingCases,
                'closedCases' => $closedCases,
                'closedGrievances' => $closedGrievances,
                'appealedCases' => $appealedCases,
                'pendingCasesList' => $pendingCasesList,
                'appealedCasesList' => $appealedCasesList,
                'categories' => $categories,
                'adminLink' => $this->adminLink,
            ]);
        }

    public function sendCase($hash_id){
       
        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $grievance = $grievancesModel->where('hash_id', $hash_id)->first();

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_request', [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function sendCaseToHr($hash_id){
        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $grievance = $grievancesModel->where('hash_id', $hash_id)->first();

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        $grievance->status = 'pending';
        $grievancesModel->save($grievance);

        return redirect()->to($this->adminLink)->with('message', lang('Grievances.grievanceSentToHr'));

    }
    /**
     * Display a single grievance.
     * @return RedirectResponse|string
     */
    public function show($hashId){
        
        if (!$hashId) {
                return redirect()->to($this->adminLink .'/')->with('error', 'Missing grievance identifier.');
            }
            
            $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hashId);

            if (!$grievance) {
                log_message('error', "No grievance found: '{$hashId}'");
                return redirect()->to($this->adminLink .'/')->with('error', 'Grievance not found.');
            }

            $employee = $this->employeeModel->getEmployeeById($grievance->employee_id);
            $department = $this->departmentModel->where('departments.id',$employee->department_id ?? 0)->first();
            //$branch = $branchModel->where('branches.id',$employee->branch_id ?? 0)->first();

            $documentName = null;
            $documentPath = null;

            if (!empty($grievance->attachment_id)) {
                $grievance->attachment = $this->documentModel->find($grievance->attachment_id);
                if ($grievance->attachment) {
                    $documentName = $grievance->attachment->document_number ?? 'Unknown File';
                    $documentPath = $grievance->attachment->path ?? null;
                }
            }

            $departmentname = $department ? $department->title : 'N/A';
            //$branchName = $branch ? $branch->branch_name : 'N/A';

            $userId  =  $employee->user_id ?? null;
            $user = $userId ? $this->userModel->where('id',$userId)->first() : null;
            $currentUser = auth()->user()->id;

            $reviewemployeeID = $grievance->reviewed_by ? $this->employeeModel->getEmployeeById($grievance->reviewed_by) : null;
            $appealedByEmployeeID = $grievance->appeal_by ? $this->employeeModel->getEmployeeById($grievance->reviewed_by) : null;
            $appealedByUserID = $appealedByEmployeeID ? $appealedByEmployeeID->user_id : null;
            $reviewUserID = $reviewemployeeID ? $reviewemployeeID->user_id : null;

            $appealedName = $appealedByUserID ? $this->userModel->where('users.id', $appealedByUserID)->select('first_name, last_name')->first() : null;
            $reviewName = $reviewUserID ? $this->userModel->where('users.id', $reviewUserID)->select('first_name, last_name')->first() : null;
            $employeeName = $userId ? $this->userModel->where('id', $userId)->select('first_name, last_name')->first() : null;

            $employeeFullName = $employeeName ? ($employeeName->first_name . ' ' . $employeeName->last_name) : 'N/A';
            $reviewFullName = $reviewName ? ($reviewName->first_name . ' ' . $reviewName->last_name) : 'N/A';
            $appealedFullName = $appealedName ? ($appealedName->first_name . ' ' . $appealedName->last_name) : 'N/A';

            $view = $this->viewPrefix . 'grievances/show';
            $data = [
                    'grievance'           => $grievance,
                    'employeeName'      => $employeeFullName,
                    'reviewName'       => $reviewFullName,
                    'appealedName'     => $appealedFullName,
                    'employee'            => $employee,
                    'currentUser'         => $currentUser,
                    'departmentname'      => $departmentname,
                    'documentName'        => $documentName,
                    'documentPath'        =>$documentPath,
                    //'branchName'          => $branchName,
                    'user'                => $user,
                    'adminLink'           => $this->adminLink,
                ];
            return $this->render($view,$data);
    }


    public function appealCase($hashId){

        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $grievance = $grievancesModel->where('hash_id', $hashId)->first();

          if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_appeal_case', [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function closeCase($hash_id){
        if (! auth()->user()->can('grievances.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $grievance = $grievancesModel->where('hash_id', $hash_id)->first();

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_closeCase', [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ]);

    }

    public function resolve($hash_id)
    {
        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $userModel = new UserModel();

        $userId = auth()->user()->id;

        $employee = $this->employeeModel->where('user_id',$userId)->first();
        $grievance = $grievancesModel->where('hash_id', $hash_id)->first();

        if (!$grievance) {
            return redirect()->back()->with('error', 'Grievance not found.');
        }

        $final_decision = $this->request->getPost('final_decision');
        $resolution_date = $this->request->getPost('resolution_date');
        $action_taken = $this->request->getPost('action_taken');
        $comment = $this->request->getPost('comment');
        $now = date('Y-m-d'); 
        
        $grievance->final_decision = $final_decision;
        $grievance->resolution_date = $resolution_date;
        $grievance->action_taken = $action_taken;
        $grievance->status = 'closed';
        $grievance->hr_comment = $comment;
        $grievance->reviewed_by = $employee->id;
        $grievancesModel->save($grievance);

        return redirect()->to($this->adminLink . 'show/' . $grievance->hash_id)->with('message', lang('Grievances.successfullyResolved', [$grievance->title]));
    }


    public function appeal($hash_id)
    {
        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $userModel = new UserModel();

        $userId = auth()->user()->id;

        $employee = $this->employeeModel->where('user_id',$userId)->first();
        $grievance = $grievancesModel->where('hash_id', $hash_id)->first();

        if (!$grievance) {
            return redirect()->back()->with('error', 'Grievance not found.');
        }

        $comment = $this->request->getPost('comment');
        $now = date('Y-m-d'); 
        
        $grievance->appeal_date = $now;
        $grievance->status = 'appealed';
        $grievance->appeal_reason = $comment;
        $grievance->appeal_by = $employee->id;
        $grievancesModel->save($grievance);

        return redirect()->to($this->adminLink . 'show/' . $grievance->hash_id)->with('message', lang('Grievances.successfullyAppealed', [$grievance->title]));
    }


    public function finalDescision($hash_id){

        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $grievance = $grievancesModel->where('hash_id', $hash_id)->first();

        if (!$grievance) {
            return redirect()->back()->with('error', 'Grievance not found.');
        }

           helper('form');

        return $this->render($this->viewPrefix . '_final_decision', [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function finalAppealDecision($hash_id){

        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $userModel = new UserModel();

        $userId = auth()->user()->id;

        $employee = $this->employeeModethis->where('user_id',$userId)->first();
        $grievance = $grievancesModel->where('hash_id', $hash_id)->first();

        if (!$grievance) {
            return redirect()->back()->with('error', 'Grievance not found.');
        }

        $final_decision = $this->request->getPost('final_decision');
        $resolution_date = $this->request->getPost('resolution_date');
        $action_taken = $this->request->getPost('action_taken');
        $comment = $this->request->getPost('comment');
        $now = date('Y-m-d'); 
        
        $grievance->final_decision = $final_decision;
        $grievance->resolution_date = $resolution_date;
        $grievance->action_taken = $action_taken;
        $grievance->status = 'closed';
        $grievance->hr_comment = $comment;
        $grievance->reviewed_by = $employee->id;
        $grievance->final_reviewed_by = $employee->id; 
        $grievancesModel->save($grievance);

        return redirect()->to($this->adminLink . 'show/' . $grievance->hash_id)->with('message', lang('Grievances.successfullyResolved', [$grievance->title]));

    }



    /**
     * Delete the specified user.
     *
     * @return RedirectResponse
     */
    public function delete(int $grievanceId)
    {
        if (! auth()->user()->can('grievances.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        /** @var User|null $user */
        $grievance = $grievancesModel->find($grievanceId);

        if ($grievance === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Grievances.grievance')]));
        }

        if (! $grievancesModel->delete($grievance->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Grievances.grievance')]));
    }

    /**
     * Deletes multiple grievances from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (! auth()->user()->can('grievances.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Grievances.grievances')]));
        }
        $ids = array_keys($ids);

        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');

        if (! $grievancesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Grievances.grievances')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $validation = Services::validation();
        $validation->setRules($grievancesModel->getValidationRules(['only' => [$fieldName, 'id']]));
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
        $script = view('\App\Modules\Hr\Views\grievances\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url'    => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
        
    }
    public function requestApproval($hashId)
    {

        $grievancesModel = model($this->modelPrefix . 'GrievancesModel');
        $grievance = $grievancesModel->where('hash_id', $hashId)->first();

        if (!$grievance) {
            return redirect()->back()->with('error', 'Grievance not found.');
        }

        $grievance->approval_status = 'pending'; // or whatever status you use
        $grievancesModel->save($grievance);

        return redirect()->to($this->adminLink . 'show/' . $grievance->hash_id)->with('message', lang('Grievances.successfullRequested', [$grievance->title]));
    }





    private function generateUniqueHashId(): string
    {
        // Generate 9 random bytes (results in 18 hex characters)
        // You can adjust the number of bytes (e.g., 16 for 32 hex chars) if needed
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        // Optional: Check for collisions (very unlikely with 9 bytes, but good practice for critical systems)
        // $grievanceModel = new GrievanceModel();
        // while ($grievanceModel->where('hash_id', $hashId)->first()) {
        //     $randomBytes = random_bytes(9);
        //     $hashId = bin2hex($randomBytes);
        // }

        return $hashId;
    }
}
