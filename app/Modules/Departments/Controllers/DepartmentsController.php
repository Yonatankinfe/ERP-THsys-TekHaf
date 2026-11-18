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
use App\Modules\Hr\Models\EmployeesModel;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;

class DepartmentsController extends AdminController
{
    /**
     * Filter object for department listings
     * 
     * @var object
     */
    protected $departmentsFilter;
    
    /**
     * Department model instance
     * 
     * @var \App\Modules\Departments\Models\DepartmentsModel
     */
    protected $departmentsModel;

    /**
     * User model instance
     * 
     * @var \Bonfire\Users\Models\UserModel
     */
    protected $userModel;
    
    /**
     * Admin link for department operations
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
    protected $viewPrefix = 'App\Modules\Departments\Views\\';
    
    /**
     * Model path prefix
     * 
     * @var string
     */
    protected $modelPrefix = 'App\Modules\Departments\Models\\';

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
        
        $this->departmentsFilter = model($this->modelPrefix . 'DepartmentsFilter');
        $this->departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        $this->userModel = new UserModel();
        $this->adminLink = site_url(ADMIN_AREA . '/settings/departments/');
    }

    /**
     * Display list of all departments with filtering and pagination
     *
     * @return RedirectResponse|string
     */
    public function list()
    {
        if (!auth()->user()->can('departments.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $this->departmentsFilter->filter($this->request->getGet('filters'));
        
        // Get employees with details from UserModel
        $employeesAll = $this->userModel->getEmployeesWithDetails();
        
        // Determine view based on HTMX request
        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        $data = [
            'headers' => [
                'id' => lang('Departments.id'),
                'title' => lang('Departments.title'),
                'excerpt' => lang('Departments.excerpt'),
                'category' => lang('Departments.category'),
                'updated_at' => lang('Departments.updated'),
            ],
            'showSelectAll' => true,
            'employeesAll' => $employeesAll,
            'departments' => $this->departmentsFilter->findAll(),
            'pager' => $this->departmentsFilter->pager,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display form to create a new department
     *
     * @return RedirectResponse|string
     */
    public function create()
    {
        if (!auth()->user()->can('departments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $department = $this->departmentsModel;
        
        // Get active employees from UserModel
        $employeesAll = $this->getAllActiveEmployees();
        
        // Initialize rich text editor
        $this->getHugeRTE();
        
        helper('form');

        $data = [
            'department' => $department,
            'employeesAll' => $employeesAll,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'form';

        return $this->render($view, $data);
    }

    /**
     * Display approval form for a department
     *
     * @param string $hash_id Department hash ID
     * @return RedirectResponse|string
     */
    public function approvalForm($hash_id)
    {
        if (!auth()->user()->can('departments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $department = $this->departmentsModel->getDepartmentByHashId($hash_id);

        if (!$department) {
            return redirect()->to($this->adminLink)->with('error', lang('Departments.departmentNotFound'));
        }

        helper('form');

        $data = [
            'department' => $department,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_approval';

        return $this->render($view, $data);
    }

    /**
     * Display back to draft form for a department
     *
     * @param string $hash_id Department hash ID
     * @return RedirectResponse|string
     */
    public function backToDraftForm($hash_id)
    {
        if (!auth()->user()->can('departments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $department = $this->departmentsModel->getDepartmentByHashId($hash_id);

        if (!$department) {
            return redirect()->to($this->adminLink)->with('error', lang('Departments.departmentNotFound'));
        }

        helper('form');

        $data = [
            'department' => $department,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_back_to_draft';

        return $this->render($view, $data);
    }

    /**
     * Display rejection form for a department
     *
     * @param string $hash_id Department hash ID
     * @return RedirectResponse|string
     */
    public function rejectedForm($hash_id)
    {
        if (!auth()->user()->can('departments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $department = $this->departmentsModel->getDepartmentByHashId($hash_id);

        if (!$department) {
            return redirect()->to($this->adminLink)->with('error', lang('Departments.departmentNotFound'));
        }

        helper('form');

        $data = [
            'department' => $department,
            'adminLink' => $this->adminLink,
        ];
        $view = $this->viewPrefix . '_reject';

        return $this->render($view, $data);
    }

    /**
     * Display request approval form for a department
     *
     * @param string $hash_id Department hash ID
     * @return RedirectResponse|string
     */
    public function requestForm($hash_id)
    {
        if (!auth()->user()->can('departments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $department = $this->departmentsModel->getDepartmentByHashId($hash_id);

        if (!$department) {
            return redirect()->to($this->adminLink)->with('error', lang('Departments.departmentNotFound'));
        }

        helper('form');

        $data = [
            'department' => $department,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_request_approval';

        return $this->render($view, $data);
    }

    /**
     * Display edit form for a department
     *
     * @param string $hashId Department hash ID
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (!auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $department = $this->departmentsModel->getDepartmentByHashId($hashId);

        if ($department === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('departments.department')]));
        }

        // Restrict editing for certain statuses unless superadmin
        $restrictedStatuses = ['approved', 'rejected', 'pending', 'ceo_pending', 'hr_pending'];
        if (in_array($department->approval_status, $restrictedStatuses)) {
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }

        // Get all active employees (and current head if set)
        $employeesAll = $this->getAllActiveEmployees(!empty($department->employee_id) ? (int) $department->employee_id : null);

        $this->getHugeRTE();
        helper('form');

        $data = [
            'department' => $department,
            'employeesAll' => $employeesAll,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'form';

        return $this->render($view, $data);
    }

    /**
     * Save a new or existing department
     *
     * @return RedirectResponse
     * @throws ReflectionException
     */
    public function save()
    {
        $departmentId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($departmentId ?: 'new');

        if (!auth()->user()->can('departments.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $department = $departmentId !== null
            ? $this->departmentsModel->find($departmentId)
            : new Department();

        if ($department === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('departments.department')]));
        }

        // Fill and update department data
        $department->fill($this->request->getPost());
        $userId = auth()->user()->id ?? null;

        if (empty($department->hash_id)) {
            $department->created_by = $userId;
            $department->hash_id = $this->generateUniqueHashId();
        } else {
            $department->updated_by = $userId;
        }

        // Validate the department
        $validation = Services::validation();
        $validation->setRules(array_merge($this->departmentsModel->validationRules, $department->validationRules('meta')));

        if (!$validation->run($department->toArray())) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        // Save if any field changed
        if ($department->hasChanged('title') ||
            $department->hasChanged('employee_id') ||
            $department->hasChanged('description')
        ) {
            $this->departmentsModel->save($department);
        }

        if (!isset($department->id) || !is_numeric(($department->id))) {
            $department->id = $this->departmentsModel->getInsertID();
        }

        $department->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . 'edit/' . $department->hash_id)->with('message', lang('Hr.departmentSave'));
    }

    /**
     * Display department details
     *
     * @param string $hashId Department hash ID
     * @return RedirectResponse|string
     */
    public function show($hashId)
    {
        if (!$hashId) {
            return redirect()->to($this->adminLink . '/')->with('error', 'Missing department identifier.');
        }

        $department = $this->departmentsModel->getDepartmentByHashId($hashId);

        if (!$department) {
            log_message('error', "No department found: '{$hashId}'");
            return redirect()->to($this->adminLink)->with('error', 'Department not found.');
        }

        $employeesAll = $this->userModel->getEmployeesWithDetails();
        $bscCascade   = $this->getDepartmentBscCascade((int) $department->id);

        $data = [
            'department'   => $department,
            'employeesAll' => $employeesAll,
            'bscCascade'   => $bscCascade,
            'adminLink'    => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'show';

        return $this->render($view, $data);
    }

    /**
     * Retrieve cascaded BSC KPIs and assigned employee tasks for the department.
     *
     * @param int $departmentId
     * @return array<int, array<string, mixed>>
     */
    private function getDepartmentBscCascade(int $departmentId): array
    {
        $db = \Config\Database::connect();

        $kpis = $db->table('bsc_department_kpis dk')
            ->select('dk.*, bk.name as corporate_kpi_name, u.name as unit_name, u.symbol as unit_symbol, v.title as scorecard_title, v.scope_year, v.hash_id as scorecard_hash, dv.label as dept_version_label, dv.status as dept_version_status, dv.hash_id as dept_version_hash')
            ->join('bsc_kpis bk', 'bk.id = dk.parent_kpi_id', 'left')
            ->join('bsc_units u', 'u.id = dk.unit_id', 'left')
            ->join('bsc_versions v', 'v.id = dk.version_id', 'left')
            ->join('bsc_department_versions dv', 'dv.id = dk.dept_version_id', 'left')
            ->where('dk.department_id', $departmentId)
            ->where('dk.deleted_at', null)
            ->orderBy('dk.id', 'DESC')
            ->get()
            ->getResultArray();

        if ($kpis === []) {
            return [];
        }

        $kpiIds = array_map(static fn ($k): int => (int) $k['id'], $kpis);

        // Fetch targets
        $targets = $db->table('bsc_department_kpi_targets dkt')
            ->select('dkt.*, p.name as period_name')
            ->join('bsc_periods p', 'p.id = dkt.period_id', 'left')
            ->whereIn('dkt.department_kpi_id', $kpiIds)
            ->get()
            ->getResultArray();

        $targetsByKpi = [];
        foreach ($targets as $t) {
            $targetsByKpi[(int) $t['department_kpi_id']][] = $t;
        }

        // Fetch employee assignments
        $assignments = $db->table('bsc_employee_kpis ek')
            ->select('ek.*, e.employee_code, e.job_title, u.first_name, u.last_name, ev.label as emp_version_label, ev.status as emp_version_status, ev.hash_id as emp_version_hash')
            ->join('employees e', 'e.id = ek.employee_id', 'left')
            ->join('users u', 'u.id = e.user_id', 'left')
            ->join('bsc_employee_versions ev', 'ev.id = ek.emp_version_id', 'left')
            ->groupStart()
                ->where('ek.department_id', $departmentId)
                ->orWhereIn('ek.department_kpi_id', $kpiIds)
            ->groupEnd()
            ->where('ek.deleted_at', null)
            ->orderBy('ek.wbs_code', 'ASC')
            ->orderBy('ek.id', 'ASC')
            ->get()
            ->getResultArray();

        $assignmentsByKpi = [];
        foreach ($assignments as $a) {
            $assignmentsByKpi[(int) $a['department_kpi_id']][] = $a;
        }

        $result = [];
        foreach ($kpis as $kpi) {
            $kpiId              = (int) $kpi['id'];
            $kpi['targets']     = $targetsByKpi[$kpiId] ?? [];
            $kpi['assignments'] = $assignmentsByKpi[$kpiId] ?? [];
            $result[]           = $kpi;
        }

        return $result;
    }

    /**
     * Approve a department request
     *
     * @param string $hashId Department hash ID
     * @return RedirectResponse
     */
    public function approve($hashId)
    {
        $department = $this->departmentsModel->getDepartmentByHashId($hashId);

        if (!$department) {
            return redirect()->back()->with('error', 'Department not found.');
        }

        $comment = $this->request->getPost('comment');
        $now = date('Y-m-d');

        $this->departmentsModel->approveDepartment($department, $comment, auth()->user()->id, $now);

        return redirect()->to($this->adminLink . 'show/' . $department->hash_id)->with('message', lang('Departments.successfullApproved', [$department->title]));
    }

    /**
     * Reject a department request
     *
     * @param string $hashId Department hash ID
     * @return RedirectResponse
     */
    public function rejected($hashId)
    {
        $department = $this->departmentsModel->getDepartmentByHashId($hashId);

        if (!$department) {
            return redirect()->back()->with('error', 'Department not found.');
        }

        $comment = $this->request->getPost('comment_rejection');
        $now = date('Y-m-d');

        $this->departmentsModel->rejectDepartment($department, $comment, auth()->user()->id, $now);

        return redirect()->to($this->adminLink . 'show/' . $department->hash_id)->with('message', lang('Departments.successfullRejected', [$department->title]));
    }

    /**
     * Move a department back to draft status
     *
     * @param string $hashId Department hash ID
     * @return RedirectResponse
     */
    public function backToDraft($hashId)
    {
        $department = $this->departmentsModel->getDepartmentByHashId($hashId);

        if (!$department) {
            return redirect()->back()->with('error', 'Department not found.');
        }

        $comment = $this->request->getPost('comment_back-to-draft');
        $now = date('Y-m-d');

        $this->departmentsModel->revertToDraft($department, $comment, auth()->user()->id, $now);

        return redirect()->to($this->adminLink)->with('message', lang('Departments.successfullConvertedToDraft', [$department->title]));
    }

    /**
     * Delete a single department
     *
     * @param int $departmentId Department ID
     * @return RedirectResponse
     */
    public function delete(int $departmentId)
    {
        if (!auth()->user()->can('departments.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $department = $this->departmentsModel->find($departmentId);

        if ($department === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Departments.department')]));
        }

        if (!$this->departmentsModel->delete($department->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Departments.department')]));
    }

    /**
     * Delete multiple departments in batch
     *
     * @return RedirectResponse
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('departments.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Departments.departments')]));
        }
        $ids = array_keys($ids);

        if (!$this->departmentsModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Departments.departments')]));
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
        $validation->setRules($this->departmentsModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    /**
     * Request approval for a department
     *
     * @param string $hashId Department hash ID
     * @return RedirectResponse
     */
    public function requestApproval($hashId)
    {
        $department = $this->departmentsModel->getDepartmentByHashId($hashId);

        if (!$department) {
            return redirect()->back()->with('error', 'Department not found.');
        }

        $this->departmentsModel->requestApproval($department);

        return redirect()->to($this->adminLink . 'show/' . $department->hash_id)->with('message', lang('Departments.successfullRequested', [$department->title]));
    }

    /**
     * Get departments list for AJAX calls (JSON response)
     *
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function getDepartmentsList()
    {
        if (!auth()->user()->can('departments.list')) {
            return $this->response->setJSON(['error' => 'Not authorized']);
        }

        $departments = $this->departmentsModel->getActiveDepartmentsForDropdown();
        
        return $this->response->setJSON($departments);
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
        $script = view('\App\Modules\Departments\Views\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Generate unique hash ID for a department
     *
     * @return string Generated hash ID
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);

        // Check for collisions
        while ($this->departmentsModel->where('hash_id', $hashId)->first()) {
            $randomBytes = random_bytes(9);
            $hashId = bin2hex($randomBytes);
        }

        return $hashId;
    }


    /**
     * Get all active employees for selection
     *
     * @param int|null $currentEmployeeId Optional employee ID to ensure inclusion
     * @return array
     */
    protected function getAllActiveEmployees(?int $currentEmployeeId = null): array
    {
        $builder = $this->userModel
            ->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.employment_status')
            ->join('employees', 'employees.user_id = users.id', 'inner')
            ->where('users.deleted_at', null)
            ->where('employees.deleted_at', null);

        if ($currentEmployeeId) {
            $builder->groupStart()
                ->whereIn('employees.employment_status', ['active', 'probation'])
                ->orWhere('employees.id', $currentEmployeeId)
                ->groupEnd();
        } else {
            $builder->whereIn('employees.employment_status', ['active', 'probation']);
        }

        return $builder->orderBy('users.first_name', 'ASC')->findAll();
    }
}
