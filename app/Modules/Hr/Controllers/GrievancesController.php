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

    /**
     * Display a list of grievances.
     * @return RedirectResponse|string
     */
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
     * @return RedirectResponse|string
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

    /**
     * Display the approval form for a grievance.
     * @return RedirectResponse|string
     */
    public function approvalForm($hash_id)
    {
        if (! auth()->user()->can('grievances.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hash_id);

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        $data = [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_approval_request';

        return $this->render($view,$data );
    }

    /**
     * Display the back to draft form for a grievance.
     * @return RedirectResponse|string
     */
    public function backToDraftForm($hash_id)
    {
        if (! auth()->user()->can('grievances.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

         $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hash_id);

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        $data = [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_back_to_draft';


        return $this->render($view,$data );
    }

    /**
     * reject form for a grievance.
     * @return RedirectResponse|string
     */
    public function rejectedForm($hash_id)
    {
        if (! auth()->user()->can('grievances.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hash_id);

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        $data = [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_reject';

        return $this->render($view,$data);
    }

    /**
     * Display the request form for a grievance.
     * @return RedirectResponse|string
     */
    public function requestForm($hash_id)
    {
        if (! auth()->user()->can('grievances.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hash_id);

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        $data = [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_request_approval';

        return $this->render($view,$data );
    }

    /**
     * Display the Edit form for a single grievance.
     * @return RedirectResponse|string
     */
    public function edit($hashId)

    {
        if (! auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hashId);

        $restrictedStatuses = ['approved', 'rejected', 'pending','ceo_pending', 'hr_pending'];

        if (in_array($grievance->status, $restrictedStatuses)) {
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }

        $grievance->attachment = null;
        $documentName = null;
        $documentPath = null;

        if (!empty($grievance->attachment_id)) {
            $grievance->attachment = $this->documentsModel->find($grievance->attachment_id);
            if ($grievance->attachment) {
                $documentName = $grievance->attachment->document_number ?? $grievance->attachment->document_number ?? 'Unknown File';
                $documentPath = $grievance->attachment->path ?? $grievance->attachment->path ?? null;
            }
        }

        $userId = auth()->user()->id ?? null;
        $employee = $this->employeeModel->getEmployeeByUserId($userId);
        $employeeId = $employee ? $employee->id : null;
        if ($grievance === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.grievance')]));
        }

        $this->getHugeRTE();

        helper('form');

        $data = [
            'grievance'    => $grievance,
            'employee'     => $employee,
            'employeeId'   => $employeeId,
            'userId'       => $userId,
            'documentName' => $documentName,
            'documentPath' => $documentPath,
            'adminLink'    => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'grievances/form';


        return $this->render($view,$data);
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

        if ($grievance === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.grievance')]));
        }

        $originalEmployeeId = null;
        $isEdit = ($grievanceId !== null);
        if ($isEdit) {
            $originalEmployeeId = $grievance->employee_id;
        }

        $grievance->fill($this->request->getPost());

        if (empty($grievance->hash_id)) {
            $grievance->employee_id = $employeeId;
            $grievance->status = 'draft';
            $grievance->hash_id = $this->generateUniqueHashId();
        } else {
            if ($isEdit && empty($this->request->getPost('employee_id'))) {
                $grievance->employee_id = $originalEmployeeId;
            }
        }

        $validation = Services::validation();
        $validation->setRules(array_merge($this->grievancesModel->validationRules, $grievance->validationRules('meta')));

        if (! $validation->run($grievance->toArray())) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        if ($grievance->hasChanged('employee_id') ||
            $grievance->hasChanged('category') ||
            $grievance->hasChanged('subject') ||
            $grievance->hasChanged('description') ||
            $grievance->hasChanged('status')) {
            $this->grievancesModel->save($grievance);
        }

        if (! isset($grievance->id) || ! is_numeric($grievance->id)) {
            $grievance->id = $this->grievancesModel->getInsertID();
        }

        // === Document handling starts here ===
        $uploadedFile = $this->request->getFile('document');
        $postedPath   = trim($this->request->getPost('document_path') ?? '');

        $oldAttachmentId = $grievance->attachment_id ?? null;
        $oldAttachment   = $oldAttachmentId ? $this->documentsModel->find($oldAttachmentId) : null;
        $oldPath         = $oldAttachment?->path;

        $isRemoval = ($oldPath !== null && $postedPath === '');

        if ($uploadedFile && $uploadedFile->isValid() && !$uploadedFile->hasMoved()) {
            $uploadDir = ROOTPATH . 'public/uploads/documents/grievance';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newName  = $uploadedFile->getRandomName();
            $uploadedFile->move($uploadDir, $newName);

            $filePath = 'uploads/documents/grievance/' . $newName; // Fixed slashes

            if ($oldAttachmentId) {
                // Replace existing document (update path, keep same document_number)
                $fullOldPath = ROOTPATH . 'public/' . $oldPath;
                if (is_file($fullOldPath)) {
                    @unlink($fullOldPath);
                }

                $this->documentsModel->update($oldAttachmentId, [
                    'path'        => $filePath,
                    'updated_at'  => date('Y-m-d H:i:s'),
                    'uploaded_at' => date('Y-m-d H:i:s'), // Optional: refresh upload timestamp
                ]);
            } else {
                // New document
                $docData = [
                    'hash_id'         => $this->generateUniqueHashId(),
                    'document_number' => 'GRV-' . date('Y') . '-' . str_pad($grievance->id, 4, '0', STR_PAD_LEFT),
                    'document_type'   => 'grievance',
                    'employee_id'     => $grievance->employee_id,
                    'path'            => $filePath,
                    'document_id'     => $grievance->id,
                    'uploaded_at'     => date('Y-m-d H:i:s'),
                    'generated_date'  => date('Y-m-d'),
                    'created_at'      => date('Y-m-d H:i:s'),
                    'updated_at'      => date('Y-m-d H:i:s')
                ];

                $docId = $this->documentsModel->insert($docData);
                $this->grievancesModel->update($grievance->id, ['attachment_id' => $docId]);
            }
        } elseif ($isRemoval) {
            // Remove document only (no new upload)
            $fullOldPath = ROOTPATH . 'public/' . $oldPath;
            if (is_file($fullOldPath)) {
                @unlink($fullOldPath);
            }

            $this->documentsModel->delete($oldAttachmentId);
            $this->grievancesModel->update($grievance->id, ['attachment_id' => null]);
        }
        // === Document handling ends here ===

        if ($isEdit) {
            return redirect()->to($this->adminLink . 'edit/' . $grievance->hash_id)
                ->with('message', lang('Hr.successfullyUpdated', [lang('Hr.grievance')]));
        }

        return redirect()->to($this->adminLink)
            ->with('message', lang('Hr.successfullyCreated', [lang('Hr.grievance')]));
    }

    /**
     * Display grievance request dashboard
     * @return RedirectResponse|string
     */
    public function request()
    {
        $thisMonthCases = $this->grievancesModel->getCountThisMonth($status='pending');
            
        $pendingCases = $this->grievancesModel->getCountByStatus($status='pending');
        $closedCases = $this->grievancesModel->getCountByStatus($status='closed');
        $appealedCases = $this->grievancesModel->getCountByStatus($status='appealed');
        
        $pendingCasesList = $this->grievancesModel->getStatusWithGrievances($status='pending');
        $appealedCasesList = $this->grievancesModel->getStatusWithGrievances($status='appealed');
        $closedGrievances  = $this->grievancesModel->getStatusWithGrievances($status='closed');
        
        // Get categories from model
        $categories = $this->grievancesModel->grievanceCategories;

        $data = [
            'thisMonthCases'    => $thisMonthCases,
            'pendingCases'      => $pendingCases,
            'closedCases'       => $closedCases,
            'appealedCases'     => $appealedCases,
            'pendingCasesList'  => $pendingCasesList,
            'appealedCasesList' => $appealedCasesList,
            'closedGrievances'  => $closedGrievances,
            'categories'        => $categories,
            'adminLink'         => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'grievances/request';

        return $this->render($view,$data);
    }

    /**
     * Display the send to HR form for a grievance.
     * @return RedirectResponse|string
     */
    public function sendCase($hash_id)
    {
        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hash_id);

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Grievances.grievanceNotFound'));
        }

        helper('form');

        $data = [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'grievances/_request';

        return $this->render($view,$data);
    }

    /**
     * Send case to HR
     * @return RedirectResponse
     */
    public function sendCaseToHr($hash_id){
        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hash_id);

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.grievanceNotFound'));
        }

        $grievance->status = 'pending';
        $this->grievancesModel->save($grievance);

        return redirect()->to($this->adminLink)->with('message', lang('Hr.grievanceSentToHr'));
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
            $department = $this->departmentModel->getDepartmentById($employee->department_id ?? 0);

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
            $user = $userId ? $this->userModel->find($userId) : null;
            $currentUser = auth()->user()->id;

            $reviewemployeeID = $grievance->reviewed_by ? $this->employeeModel->getEmployeeById($grievance->reviewed_by) : null;
            $appealedByEmployeeID = $grievance->appeal_by ? $this->employeeModel->getEmployeeById($grievance->reviewed_by) : null;
            $appealedByUserID = $appealedByEmployeeID ? $appealedByEmployeeID->user_id : null;
            $reviewUserID = $reviewemployeeID ? $reviewemployeeID->user_id : null;

            $appealedName = $appealedByUserID ? $this->userModel->getEmployeeNameByUserId($appealedByUserID) : null;
            $reviewName = $reviewUserID ? $this->userModel->getEmployeeNameByUserId($reviewUserID) : null;
            $employeeName = $userId ? $this->userModel->getEmployeeNameByUserId($userId) : null;

            $employeeFullName = $employeeName ? ($employeeName->first_name . ' ' . $employeeName->last_name) : 'N/A';
            $reviewFullName = $reviewName ? ($reviewName->first_name . ' ' . $reviewName->last_name) : 'N/A';
            $appealedFullName = $appealedName ? ($appealedName->first_name . ' ' . $appealedName->last_name) : 'N/A';
            $appealedFullNameFilled = $appealedName ? ($appealedName->first_name . ' ' . $appealedName->last_name) : 'N/A';

            $view = $this->viewPrefix . 'grievances/show';
            $data = [
                    'grievance'           => $grievance,
                    'employeeName'      => $employeeFullName,
                    'reviewName'       => $reviewFullName,
                    'appealedFullNameFilled' => $appealedFullNameFilled,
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

    /**
     * Display appeal form for a grievance.
     * @return RedirectResponse|string
     */
    public function appealCase($hashId){

        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hashId);

          if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.grievanceNotFound'));
        }

        helper('form');

        $data = [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'grievances/_appeal_case';

        return $this->render($view,$data);
    }

    /**
     * Close a grievance.
     * @return RedirectResponse
     */
    public function closeCase($hash_id){

        if (! auth()->user()->can('grievances.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hash_id);

        if (! $grievance) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.grievanceNotFound'));
        }

        helper('form');

        $data = [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'grievances/_closeCase';

        return $this->render($view,$data);

    }
    /**
     * Resolve a grievance.
     * @return RedirectResponse
     */
    public function resolve($hash_id)
    {

        $userId = auth()->user()->id;

        $employee = $this->employeeModel->getEmployeeByUserId($userId);
        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hash_id);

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
        $this->grievancesModel->save($grievance);

        return redirect()->to($this->adminLink . 'show/' . $grievance->hash_id)->with('message', lang('Hr.successfullyResolved', [$grievance->title]));
    }

    /**
     * Appeal a grievance.
     * @return RedirectResponse
     */
    public function appeal($hash_id)
    {
        $userId = auth()->user()->id;

        $employee = $this->employeeModel->getEmployeeByUserId($userId);
        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hash_id);

        if (!$grievance) {
            return redirect()->back()->with('error', 'Grievance not found.');
        }

        $comment = $this->request->getPost('comment_back-to-draft');
        $now = date('Y-m-d'); 
        
        $grievance->appeal_date = $now;
        $grievance->status = 'appealed';
        $grievance->appeal_reason = $comment;
        $grievance->appeal_by = $employee->id;
        $this->grievancesModel->save($grievance);

        return redirect()->to($this->adminLink . 'show/' . $grievance->hash_id)->with('message', lang('Hr.successfullyAppealed', [$grievance->title]));
    }

    /**
     * Display final decision form for a grievance.
     * @return RedirectResponse|string
     */
    public function finalDescision($hash_id){

        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hash_id);

        if (!$grievance) {
            return redirect()->back()->with('error', 'Grievance not found.');
        }

           helper('form');

        $data = [
            'grievance' => $grievance,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'grievances/_final_decision';

        return $this->render($view,$data);
    }

    /**
     * Final appeal decision for a grievance.
     * @return RedirectResponse
     */
    public function finalAppealDecision($hash_id){

        $userId = auth()->user()->id;
        $employee = $this->employeeModel->getEmployeeByUserId($userId);
        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hash_id);;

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
        $this->grievancesModel->save($grievance);

        $view = $this->adminLink . 'show/' . $grievance->hash_id;

        return redirect()->to($view)->with('message', lang('Hr.successfullyResolved', [$grievance->title]));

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

        $grievance = $this->grievancesModel->find($grievanceId);

        if ($grievance === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.grievance')]));
        }

        if (! $this->grievancesModel->delete($grievance->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.grievance')]));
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
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Hr.grievances')]));
        }
        $ids = array_keys($ids);

        if (! $this->grievancesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.grievances')]));
    }

    /**
     * Validation for any field
     * @return string|null
     */
    public function validateField(string $fieldName): string
    {
        $validation = Services::validation();
        $validation->setRules($this->grievancesModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    /**
     * Load HugeRTE rich text editor
     * @return void
     */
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

    /**
     * Request approval for a grievance.
     * @return RedirectResponse
     */
    public function requestApproval($hashId)
    {
        $grievance = $this->grievancesModel->getGrievanceDetailsByHashId($hashId);

        if (!$grievance) {
            return redirect()->back()->with('error', 'Grievance not found.');
        }

        $grievance->approval_status = 'pending'; // or whatever status you use
        $this->grievancesModel->save($grievance);

        return redirect()->to($this->adminLink . 'grievances/show/' . $grievance->hash_id)->with('message', lang('Hr.successfullRequested', [$grievance->title]));
    }

    /**
     * Generate a unique hash ID for grievances.
     * @return string
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);

        $hashId = bin2hex($randomBytes);

        return $hashId;
    }
}
