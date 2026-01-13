<?php

namespace App\Modules\Departments\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Departments\Entities\Department;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Bonfire\Users\Models\UserModel;
use App\Modules\Employees\Models\EmployeesModel;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;

$userModel = new UserModel();


// use CodeIgniter\Database\Exceptions\DataException;

class DepartmentsController extends AdminController
{
    protected $departmentsFilter;
    protected $departmentsModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Departments\Views\\';
    protected $modelPrefix = 'App\Modules\Departments\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->departmentsFilter = model($this->modelPrefix . 'DepartmentsFilter');
        $this->adminLink   = site_url(ADMIN_AREA . '/settings/departments/');
    }

    public function list()
    {
        if (! auth()->user()->can('departments.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // will need to replace next with
        $this->departmentsFilter->filter($this->request->getGet('filters'));
        $userModel = new UserModel();

        $employeesAll = $userModel->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.cell_phone')
                                    ->join('employees', 'employees.user_id = users.id', 'inner')
                                    ->where('users.deleted_at', null)
                                    ->where('employees.deleted_at', null)
                                    ->findAll();


        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        return $this->render($view, [
            'headers' => [
                'id'         => lang('Departments.id'),
                'title'      => lang('Departments.title'),
                'excerpt'    => lang('Departments.excerpt'),
                'category'   => lang('Departments.category'),
                'updated_at' => lang('Departments.updated'),
            ],
            'showSelectAll' => true,
            'employeesAll'   => $employeesAll,
            'departments'         => $this->departmentsFilter->findAll(),//$this->departmentsFilter->paginate(setting('Site.perdepartment')),
            'pager'         => $this->departmentsFilter->pager,
            'adminLink'      => $this->adminLink,
        ]);
    }

    /**
     * Display the "new department" form.
     */
    public function create()
    {
        if (! auth()->user()->can('departments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        $department       = new Department();

         $userModel      = model(UserModel::class);
        $employeesAll   = $userModel->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.employment_status')
                                    ->join('employees', 'employees.user_id = users.id', 'inner')
                                    ->where('users.deleted_at', null)
                                    ->whereIn('employees.employment_status',['active','probation'])
                                    ->where('employees.deleted_at', null)
                                    ->orderBy('users.first_name', 'ASC')
                                    ->limit(15)
                                    ->findAll();
        // dd($department->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));
        $this->getHugeRTE();

        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'department'           => $department,
            'employeesAll'  => $employeesAll,   // <-- now includes employee_id
            'adminLink'      => $this->adminLink,
            
        ]);
    }

    public function approvalForm($hash_id)
    {
        if (! auth()->user()->can('departments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        $department = $departmentsModel->where('hash_id', $hash_id)->first();

        if (! $department) {
            return redirect()->to($this->adminLink)->with('error', lang('Departments.departmentNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_approval', [
            'department' => $department,
            'adminLink' => $this->adminLink,
        ]);
    }
    public function backToDraftForm($hash_id)
    {
        if (! auth()->user()->can('departments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        $department = $departmentsModel->where('hash_id', $hash_id)->first();

        if (! $department) {
            return redirect()->to($this->adminLink)->with('error', lang('Departments.departmentNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_back_to_draft', [
            'department' => $department,
            'adminLink' => $this->adminLink,
        ]);
    }
    public function rejectedForm($hash_id)
    {
        if (! auth()->user()->can('departments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        $department = $departmentsModel->where('hash_id', $hash_id)->first();

        if (! $department) {
            return redirect()->to($this->adminLink)->with('error', lang('Departments.departmentNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_reject', [
            'department' => $department,
            'adminLink' => $this->adminLink,
        ]);
    }

        public function requestForm($hash_id)
    {
        if (! auth()->user()->can('departments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        $department = $departmentsModel->where('hash_id', $hash_id)->first();

        if (! $department) {
            return redirect()->to($this->adminLink)->with('error', lang('Departments.departmentNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_request_approval', [
            'department' => $department,
            'adminLink' => $this->adminLink,
        ]);
    }
   /**
     * Display the Edit form for a single department.
     *
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $departmentsModel = model($this->modelPrefix . 'departmentsModel');
        $userModel = new UserModel;
        $department = $departmentsModel->where('hash_id', $hashId)->first();

        $restrictedStatuses = ['approved', 'rejected', 'pending','ceo_pending', 'hr_pending'];
        // Check if the current request has a restricted status
        if (in_array($department->approval_status, $restrictedStatuses)) {
            // Only allow superadmin to edit
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }
        if ($department === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('departments.department')]));
        }

        $employeesAll   = $userModel->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code')
                                    ->join('employees', 'employees.user_id = users.id', 'inner')
                                    ->where('users.deleted_at', null)
                                    ->where('employees.deleted_at', null)
                                    ->whereIn('employees.employment_status',['active','probation'])
                                    ->orderBy('users.first_name', 'ASC')
                                    ->limit(15)
                                    ->findAll();

        $this->getHugeRTE();

        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'department'           => $department,
            'employeesAll'         => $employeesAll,
            'adminLink'      => $this->adminLink,
        ]);
    }

    /**
     * Creates new or saves an edited a department.
     *
     * @return RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $departmentId = $this->request->getPost('id');
        // need this link to use in ->to instead of ->back
        // (because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($departmentId ?: 'new');

        if (! auth()->user()->can('departments.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $departmentsModel = model($this->modelPrefix . 'departmentsModel');

        $department = $departmentId !== null
            ? $departmentsModel->find($departmentId)
            : new department();

        /**
         * if there is a department id (so we run an update operation)
         * but such department is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($department === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('departments.department')]));
        }

        /** set the post values to the object */
        
        $department->fill($this->request->getPost());
        /** storing the id to store the updated by value  */
        $userId = auth()->user()->id ?? null;

        if (empty($department->hash_id)) {
        
            $department->created_by = $userId;

        // If you want to store the user ID instead, use this:
            $department->hash_id = $this->generateUniqueHashId();
    }else{
        // set updated_by for existing record
        $department->updated_by = $userId;
    }
    

        $validation = Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($departmentsModel->validationRules, $department->validationRules('meta')));

        // $departmentsModel->checkRules();

        /** attempt validate */
        if (! $validation->run($department->toArray())) {
            // dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($department->hasChanged('title')||
            $department->hasChanged('employee_id')||
            $department->hasChanged('description')) {
            $departmentsModel->save($department);
        }

        if (! isset($department->id) ||
            ! is_numeric(($department->id))) {
            $department->id = $departmentsModel->getInsertID();
        }

        $department->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink .'edit/'.  $department->hash_id)->with('message', lang('Bonfire.resourceSaved', [lang('departments.department')]));
    }
   
    public function show($hashId){
            if (!$hashId) {
                return redirect()->to($this->adminLink .'/')->with('error', 'Missing department identifier.');
            }

            $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
            $userModel = new UserModel;
            $department = $departmentsModel->where('hash_id', $hashId)->first();
    
            if (!$department) {
                log_message('error', "No department founded: '{$hashId}'");
            }

            $employeesAll = $userModel->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.cell_phone')
                                        ->join('employees', 'employees.user_id = users.id', 'inner')
                                        ->where('users.deleted_at', null)
                                        ->where('employees.deleted_at', null)
                                        ->findAll();
            
            return $this->render($this->viewPrefix . 'show', [
                'department'           => $department,
                 'employeesAll' => $employeesAll,
                'adminLink'      => $this->adminLink,
                
            ]);
    }


    public function approve($hashId)
            {
            $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
            $department = $departmentsModel->where('hash_id', $hashId)->first();

            if (!$department) {
                 return redirect()->back()->with('error', 'Department not found.');
            }

                $comment = $this->request->getPost('comment');
                $now = date('Y-m-d');// if the time is needed add this H:i:s
                
            
                $department->approval_status = 'approved'; 
                $department->approval_comment = $comment;
                $department->approved_by = auth()->user()->id;
                $department->approved_at = $now;
                $departmentsModel->save($department);

                return redirect()->to($this->adminLink . 'show/' . $department->hash_id)->with('message', lang('Departments.successfullApproved', [$department->title]));
            }


            public function rejected($hashId)
            {


            $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
            $department = $departmentsModel->where('hash_id', $hashId)->first();

            if (!$department) {
                 return redirect()->back()->with('error', 'Department not found.');
            }

                $comment = $this->request->getPost('comment_rejection');
                $now = date('Y-m-d');// if the time is needed add this H:i:s
            
                $department->approval_status = 'rejected'; 
                $department->rejected_comment = $comment;
                $department->rejected_by = auth()->user()->id;
                $department->rejected_at = $now;
                $departmentsModel->save($department);

                return redirect()->to($this->adminLink . 'show/' . $department->hash_id)->with('message', lang('Departments.successfullRejected', [$department->title]));
            }


             public function backToDraft($hashId)
            {


            $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
            $department = $departmentsModel->where('hash_id', $hashId)->first();

            if (!$department) {
                 return redirect()->back()->with('error', 'Department not found.');
            }

                $comment = $this->request->getPost('comment_back-to-draft');
                $now = date('Y-m-d');// if the time is needed add this H:i:s
            
            
                $department->approval_status = 'draft';
                $department->revert_comment = $comment;
                $department->revert_by = auth()->user()->id;
                $department->revert_at = $now;
                
                
                $departmentsModel->save($department);

                return redirect()->to($this->adminLink)->with('message', lang('Departments.successfullConvertedToDraft', [$department->title]));
            }


    /**
     * Delete the specified user.
     *
     * @return RedirectResponse
     */
    public function delete(int $departmentId)
    {
        if (! auth()->user()->can('departments.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        /** @var User|null $user */
        $department = $departmentsModel->find($departmentId);

        if ($department === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Departments.department')]));
        }

        if (! $departmentsModel->delete($department->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Departments.department')]));
    }

    /**
     * Deletes multiple departments from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (! auth()->user()->can('departments.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Departments.departments')]));
        }
        $ids = array_keys($ids);

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');

        if (! $departmentsModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Departments.departments')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        $validation = Services::validation();
        $validation->setRules($departmentsModel->getValidationRules(['only' => [$fieldName, 'id']]));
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
        $script = view('\App\Modules\Departments\Views\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url'    => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
        
    }
    public function requestApproval($hashId)
    {

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        $department = $departmentsModel->where('hash_id', $hashId)->first();

        if (!$department) {
            return redirect()->back()->with('error', 'Department not found.');
        }

        $department->approval_status = 'pending'; // or whatever status you use
        $departmentsModel->save($department);

        return redirect()->to($this->adminLink . 'show/' . $department->hash_id)->with('message', lang('Departments.successfullRequested', [$department->title]));
    }



/**
 * Get departments list for AJAX calls (JSON response)
 */
public function getDepartmentsList()
{
    if (!auth()->user()->can('departments.list')) {
        return $this->response->setJSON(['error' => 'Not authorized']);
    }

    $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
    
    $departments = $departmentsModel->select('id, title')
                                   ->where('status', 'Active')
                                   ->orderBy('title', 'ASC')
                                   ->findAll();
    
    $departmentsList = [];
    foreach ($departments as $department) {
        $departmentsList[] = [
            'id' => $department->id,
            'title' => $department->title
        ];
    }
    
    return $this->response->setJSON($departmentsList);
}

    private function generateUniqueHashId(): string
    {
        // Generate 9 random bytes (results in 18 hex characters)
        // You can adjust the number of bytes (e.g., 16 for 32 hex chars) if needed
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        // Optional: Check for collisions (very unlikely with 9 bytes, but good practice for critical systems)
        // $departmentModel = new DepartmentModel();
        // while ($departmentModel->where('hash_id', $hashId)->first()) {
        //     $randomBytes = random_bytes(9);
        //     $hashId = bin2hex($randomBytes);
        // }

        return $hashId;
    }
}
