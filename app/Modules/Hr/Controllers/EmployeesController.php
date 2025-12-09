<?php

namespace App\Modules\Employees\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Employees\Entities\Employee;
use Bonfire\Core\AdminController;
use App\Modules\Company\Models\CompanyModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Modules\Employees\Models\EmployeesWorkExperienceModel;
use App\Modules\Employees\Models\DocumentsModel;
use App\Modules\Employees\Models\EmployeesEducationHistoryModel;
use App\Modules\Company\Models\LeaveTypeModel;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use DateTime;
use DateInterval;
use TCPDF;
use App\Modules\Leaves\Models\LeaveBalanceModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Branches\Models\BranchesModel;
use App\Modules\Departments\Models\DepartmentsModel;

/**
 * Class EmployeesController
 *
 * Handles administrative tasks for managing employees, including listing, creating, editing,
 * saving, and deleting employee records.
 */
class EmployeesController extends AdminController
{
    /**
     * @var EmployeesFilter|null The filter model for employees.
     */
    protected $employeesFilter;

    /**
     * @var EmployeesModel|null The model for employee data operations.
     */
    protected $employeesModel;

    /**
     * @var string The base URL for admin employee routes.
     */
    protected $adminLink;

    /**
     * @var string The theme used for rendering views.
     */
    protected $theme = 'Admin';

    /**
     * @var string The prefix for view paths.
     */
    protected $viewPrefix = 'App\Modules\Employees\Views\\';

    /**
     * @var string The prefix for model paths.
     */
    protected $modelPrefix = 'App\Modules\Employees\Models\\';

    /**
     * Initializes the controller, setting up request, response, logger, and employee filter.
     *
     * @param RequestInterface $request The HTTP request object.
     * @param ResponseInterface $response The HTTP response object.
     * @param LoggerInterface $logger The logger instance.
     */
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        $this->employeesFilter = model($this->modelPrefix . 'EmployeesFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/employees/');
    }

    /**
     * Displays a list of employees with filtering and pagination.
     *
     * @return RedirectResponse|string Returns a redirect if unauthorized, or renders the employee list view.
     */
    public function list()
    {
        if (!auth()->user()->can('employees.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        //$this->employeesFilter->filter($this->request->getGet('filters'));
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = new Employee();
        $employees = $employeesModel->findAll();

        // Fetch users for all employees
        $usersModel = new UserModel();
        $userIds = array_filter(array_column($employees, 'user_id'));
        $users = $usersModel->whereIn('id', $userIds)->findAll();

        // Index users by id for easy lookup
        $usersById = [];
        foreach ($users as $user) {
            $usersById[$user->id ?? $user['id']] = $user;
        }

        $employeeStatusCounts = $employeesModel->whereIn('employment_status',['active','probation'])->countAllResults();
        $terminatedEmployeeCount = $employeesModel->where('employment_status', 'terminated')->countAllResults();
        $activeEmployeeCount = $employeesModel->where('employment_status', 'active')->countAllResults();
        $suspendedEmployeeCount = $employeesModel->where('employment_status', 'suspended')->countAllResults();
        $probationEmployeeCount = $employeesModel->where('employment_status', 'probation')->countAllResults();

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        return $this->render($view, [
            'headers' => [
                'id' => lang('Employees.id'),
                'title' => lang('Employees.title'),
                'excerpt' => lang('Employees.excerpt'),
                'category' => lang('Employees.category'),
                'updated_at' => lang('Employees.updated'),
            ],
            'showSelectAll' => true,
            'employeeStatusCounts' => $employeeStatusCounts,
            'terminatedEmployeeCount' => $terminatedEmployeeCount,
            'activeEmployeeCount' => $activeEmployeeCount,
            'probationEmployeeCount' => $probationEmployeeCount,
            'suspendedEmployeeCount' => $suspendedEmployeeCount,
            'employees' => $employees,
            'users' => $usersById,
            'pager' => $this->employeesFilter->pager,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Displays the form for creating a new employee.
     *
     * @return string Renders the employee creation form.
     */
    public function create()
    {
        if (!auth()->user()->can('employees.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = new Employee();
        $users = new UserModel();
        $branchesModel = new BranchesModel();
        $departmentsModel = new DepartmentsModel();

        $this->getHugeRTE();
        helper('form');

        $userId = $employee->user_id ?? null;
        $user = $users->find($userId);

        return $this->render($this->viewPrefix . 'form', [
            'employee' => $employee,
            'user' => $user,
            'branches' => $branchesModel->getApprovedBranchs(),
            'departments' => $departmentsModel->getApprovedDepartments(),
            'adminLink' => $this->adminLink,
        ] + $this->loadPayrollData());
    }

    /**
     * Displays the form for editing an existing employee.
     *
     * @param string $hashId The unique hash ID of the employee.
     * @return RedirectResponse|string Returns a redirect if unauthorized or employee not found, or renders the edit form.
     */
   public function edit($hashId)
    {
        
        
        if (!auth()->user()->can('employees.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $branchesModel = new BranchesModel();
        $departmentsModel = new DepartmentsModel();
        $documentsModel = new DocumentsModel();
        $users = new UserModel();
        $userModel = new UserModel();
        
        $employee = $employeesModel->where('employees.hash_id', $hashId)->first();
        $hash_id = $employee->hash_id;
        if ($employee === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }

        $this->getHugeRTE();
        helper('form');

        $userId = $employee->user_id ?? null;
        $user = $users->find($userId);

        $workExperienceEmployeeModel = new EmployeesWorkExperienceModel();
        $educationEmployeeModel = new EmployeesEducationHistoryModel();
        $policeDocument = $documentsModel->where('employee_id', $employee->id)
                                            ->where('document_type', 'police_certificate')
                                            ->where('deleted_at', null)
                                            ->first();

        $medicalDocument = $documentsModel->where('employee_id', $employee->id)
                                        ->where('document_type', 'medical_certificate')
                                        ->where('deleted_at', null)
                                        ->first();
        $personalGuarantorDocument = $documentsModel->where('employee_id', $employee->id)
                                                    ->where('document_type', 'personal_guarantor')
                                                    ->where('deleted_at', null)
                                                    ->first();

        $experienceDocuments = $documentsModel->where('employee_id', $employee->id)
                                                    ->where('document_type', 'experience_letter')
                                                    ->where('deleted_at', null)
                                                    ->findAll();
        
        $workExperiences = $workExperienceEmployeeModel->getByEmployeeID($employee->id);
        $educationHistory = $educationEmployeeModel->getByEmployeeID($employee->id);
        
        $employees = $userModel->select('users.id, users.first_name, users.last_name, employees.employee_code')
                            ->join('employees', 'employees.user_id = users.id', 'left')
                            ->findAll();
        if($employee->supervisor_id == null ||
             $employee->supervisor_id == 0 || 
             $employee->supervisor_id == $user->id){
                 $supervisor = 'N/A';
        }else{
            $supervisorNumber = $employee->supervisor_id;
            $supervisorID = $userModel->where('users.id', $supervisorNumber)->first();
            $supervisor = $supervisorID->first_name . ' ' . $supervisorID->last_name;
        }


// Load payroll data
$payrollData = $this->loadPayrollData();
$payrollData = array_merge($payrollData, $this->loadEmployeePayrollData($employee->id));
$providentFundModel = new \App\Modules\Payroll\Models\ProvidentFundPlansModel();
$providentFundPlans = $providentFundModel->where('status', 'Active')->findAll();

$pensionRulesModel = new \App\Modules\Payroll\Models\PensionRulesModel();
$pensionRules = $pensionRulesModel->getActivePensionRules();

return $this->render($this->viewPrefix . 'form', [
    'employees' => $employees,
    'employee' => $employee,
    'user' => $user,
    'hash_id' => $hash_id,
    'supervisor' => $supervisor,
    'workExperiences' => $workExperiences,
    'policeDocument' => $policeDocument,
    'personalGuarantorDocument' => $personalGuarantorDocument,
    'medicalDocument' => $medicalDocument,
    'educationHistory' => $educationHistory,
    'experienceDocuments' => $experienceDocuments,
    'branches' => $branchesModel->getApprovedBranchs(),
    'departments' => $departmentsModel->getApprovedDepartments(),
    'providentFundPlans' => $providentFundPlans,
    'pensionRules' => $pensionRules, 
    'adminLink' => $this->adminLink,
] + $payrollData);}
       public function addWorkExperienceEmployee($hashId){

        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hashId)->first();

        if ($employee === null) {
        return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }

        // Load the add work experience view
        helper('form');
        return $this->render($this->viewPrefix . '_add_work_experience_employee', [
            'employee' => $employee,
            'adminLink' => $this->adminLink,
        ]);
}

public function addWorkExperanceEmployee($hashId)
{
    $employeesModel = model($this->modelPrefix . 'EmployeesModel');
    $employee = $employeesModel->where('employees.hash_id', $hashId)->first();

    if (!$employee) {
        return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
    }

    $employeeID = $employee->id;
    $WorkExperienceModel = new EmployeesWorkExperienceModel();

    // Handle POST request for saving work experience
    $roles = $this->request->getPost('role');
    $institutions = $this->request->getPost('institution');
    $startDates = $this->request->getPost('start_date');
    $endDates = $this->request->getPost('end_date');

    // Validate that arrays are not empty and have the same length
    if (empty($roles) || count($roles) !== count($institutions) || count($roles) !== count($startDates) || count($roles) !== count($endDates)) {
        return redirect()
            ->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('error', lang('Bonfire.invalidFormData', [lang('Employees.workExperience')]));
    }

    $success = true;
    $errors = [];

    // Loop through the arrays to save each work experience entry
    for ($i = 0; $i < count($roles); $i++) {
        $data = [
            'hash_id' => $this->generateUniqueHashId(),
            'employee_id' => $employeeID,
            'job_title' => $roles[$i],
            'company' => $institutions[$i],
            'start_date' => !empty($startDates[$i]) ? $startDates[$i] : null,
            'end_date' => !empty($endDates[$i]) ? $endDates[$i] : null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Try to insert
        if (!$WorkExperienceModel->insert($data)) {
            $success = false;
            $errors[] = lang('Bonfire.resourceNotSaved', [lang('Employees.workExperience')]) . ' (Entry ' . ($i + 1) . ')';
        }
    }

    // Redirect based on the overall result
    if ($success) {
        return redirect()
            ->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('message', lang('Bonfire.resourceSaved', [lang('Employees.workExperience')]));
    } else {
        return redirect()
            ->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('error', implode('; ', $errors));
    }
}
      public function addEducationEmployee($hashId){

        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hashId)->first();

        if ($employee === null) {
        return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }



        // Load the add work experience view
        helper('form');
        return $this->render($this->viewPrefix . '_add_education_history_employee', [
            'employee' => $employee,
            'adminLink' => $this->adminLink,
        ]);
}

public function addEmployeeEducation($hashId)
{
    $employeesModel = model($this->modelPrefix . 'EmployeesModel');
    $employee = $employeesModel->where('employees.hash_id', $hashId)->first();

    if (!$employee) {
        return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
    }

    $employeeID = $employee->id;
    $educationHistory = new EmployeesEducationHistoryModel();

    // Get form data as arrays
    $degrees = $this->request->getPost('degree_name');
    $fieldsOfStudy = $this->request->getPost('field_of_study');
    $institutions = $this->request->getPost('institution');
    $startDates = $this->request->getPost('start_date');
    $endDates = $this->request->getPost('end_date');
    $cgpas = $this->request->getPost('cgpa');

    // Validate that arrays are not empty and have the same length
    if (empty($degrees) || count($degrees) !== count($fieldsOfStudy) || count($degrees) !== count($institutions) || count($degrees) !== count($startDates) || count($degrees) !== count($endDates) || count($degrees) !== count($cgpas)) {
        return redirect()
            ->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('error', lang('Bonfire.invalidFormData', [lang('Employees.education')]));
    }

    $success = true;
    $errors = [];

    // Loop through the arrays to save each education entry
    for ($i = 0; $i < count($degrees); $i++) {
        $data = [
            'hash_id' => $this->generateUniqueHashId(),
            'employee_id' => $employeeID, // Corrected from applicant_id
            'degree_name' => $degrees[$i],
            'field_of_study' => $fieldsOfStudy[$i],
            'institution' => $institutions[$i],
            'start_date' => !empty($startDates[$i]) ? $startDates[$i] : null,
            'end_date' => !empty($endDates[$i]) ? $endDates[$i] : null,
            'cgpa' => !empty($cgpas[$i]) ? $cgpas[$i] : null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Try to insert
        if (!$educationHistory->insert($data)) {
            $success = false;
            $errors[] = lang('Bonfire.resourceNotSaved', [lang('Employees.education')]) . ' (Entry ' . ($i + 1) . ')';
        }
    }

    // Redirect based on the overall result
    if ($success) {
        return redirect()
            ->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('message', lang('Bonfire.resourceSaved', [lang('Employees.education')]));
    } else {
        return redirect()
            ->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('error', implode('; ', $errors));
    }
}
    /**
     * Saves a new or existing employee record, including associated user data.
     *
     * @return RedirectResponse|void Redirects with success or error messages.
     * @throws ReflectionException If there is an issue with model operations.
     */
    public function save()
    {
        $employeeId = $this->request->getPost('id');
        $hashId = $this->request->getPost('hash_id');
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $usersModel = new UserModel();
        $documentsModel = new DocumentsModel();
        $documentTypes = ['offer_letter', 'permanent_letter', 'police_certificate', 'medical_certificate', 'personal_guarantor', 'experience_certificate'];

        $currentUrl = $employeeId && $hashId
            ? $this->adminLink . 'edit/' . $hashId
            : $this->adminLink . 'new';

        if (!auth()->user()->can('employees.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $employee = $employeeId !== null
            ? $employeesModel->find($employeeId)
            : new Employee();

        if ($employee === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }


         

        $postData = $this->request->getPost();
        $userData = [
            'first_name' => $postData['first_name'] ?? '',
            'last_name' => $postData['last_name'] ?? '',
            'email' => $postData['email'] ?? '',
            'is_employee' => 'yes',
            'active' => 1,
        ];

        $userRules = [
            'first_name' => 'required|min_length[2]|max_length[255]',
        ];

        if ($employeeId === null) {
            $userData['username'] = $this->generateUniqueUsername($userData['first_name'], $userData['last_name']);
            $password = bin2hex(random_bytes(8));
            $userData['password'] = $password;

            if (!$this->validate($userRules)) {
                return redirect()->to($currentUrl)->withInput()->with('errors', $this->validator->getErrors());
            }

            $userId = $usersModel->insert($userData);
            if ($userId === false) {
                return redirect()->to($currentUrl)->withInput()->with('errors', $usersModel->errors());
            }

            $user = $usersModel->find($userId);
            $postData['user_id'] = $userId;

            $identity = $user->getEmailIdentity();
            if ($identity === null) {
                helper('text');
                $user->createEmailIdentity([
                    'email' => $postData['email'],
                    'password' => $password,
                ]);
            }
        } else {
            $user = $usersModel->find($employee->user_id);
            if ($user) {
                //$userRules['email'] = "|is_unique[users.email,id,{$user->id}]";

                if (!$this->validate($userRules)) {
                    return redirect()->to($currentUrl)->withInput()->with('errors', $this->validator->getErrors());
                }

                $usersModel->update($user->id, $userData);

                $identity = $user->getEmailIdentity();
                if ($identity) {
                    $validationemail = $postData['email'];
                    if($validationemail)
                    $identity->secret = $postData['email'];
                    if ($identity->hasChanged()) {
                        model(UserIdentityModel::class)->save($identity);
                    }
                }
            }
        }

        if (auth()->user()->can('users.edit')) {
            $groups = $postData['groups'] ?? $user->getGroups();

              if (!auth()->user()->can('users.manage-admins')) {

                foreach ($groups as $key => $group) {
                    if (!$user->inGroup($group) && in_array($group, ['admin', 'superadmin'], true)) {
                        unset($groups[$key]);
                    }
                }
                foreach ($user->getGroups() as $group) {
                    if (in_array($group, ['admin', 'superadmin'], true) && !in_array($group, $groups, true)) {
                        $groups[] = $group;
                    }
                }
            }
            $user->syncGroups(...$groups);
        }

        $user->syncMeta($postData['meta'] ?? []);
        $languages = [];
        if (!empty($postData['languages']['name']) && !empty($postData['languages']['level'])) {
            $languageNames = $postData['languages']['name'];
            $languageLevels = $postData['languages']['level'];
            foreach ($languageNames as $index => $name) {
                if (!empty($name) && !empty($languageLevels[$index])) {
                    $languages[] = "{$name}:{$languageLevels[$index]}";
                }
            }
        }
        $postData['language'] = implode(',', $languages);

        // Handle supervisor_id to prevent resetting to 0
        if (isset($postData['supervisor_id']) && (!is_numeric($postData['supervisor_id']) || $postData['supervisor_id'] == 0)) {
            unset($postData['supervisor_id']); // Remove invalid supervisor_id to preserve existing value
        } elseif (isset($postData['supervisor_id']) && $postData['supervisor_id'] > 0) {
            // Validate supervisor_id exists in users table
            $supervisor = $usersModel->find($postData['supervisor_id']);
            if (!$supervisor) {
                return redirect()->to($currentUrl)->withInput()->with('error', 'Invalid supervisor ID selected.');
            }
        }
        $employee->fill($postData);
        if (empty($employee->date_of_birth) || $employee->date_of_birth === '0000-00-00') {
            $employee->date_of_birth = null;  // DB-friendly
        }
        if (empty($employee->hash_id)) {
            $employee->hash_id = $this->generateUniqueHashId();
        }
        // Generate employee number for new employees
        if (empty($employee->employee_number) ) {
            $employee->employee_number = $employeesModel->generateEmployeeNumber();
        }

        $validation = Services::validation();
        // $validation->setRules(array_merge($employeesModel->validationRules, $employee->validationRules('meta'), [
        //     'branch_id' => 'required|is_natural_no_zero',
        //     'department_id' => 'required|is_natural_no_zero',
        // ]));

        if (!$validation->run($employee->toArray())) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        if ($employee->hasChanged('first_name') ||
            $employee->hasChanged('middle_name') ||
            $employee->hasChanged('branch_id') ||
            $employee->hasChanged('department_id') ||
            $employee->hasChanged('last_name') ||
            $employee->hasChanged('gender') ||
            $employee->hasChanged('date_of_birth') ||
            $employee->hasChanged('nationality') ||
            $employee->hasChanged('physical_status') ||
            $employee->hasChanged('postal_address') ||
            $employee->hasChanged('telephone_number') ||
            $employee->hasChanged('company_id_number') ||
            $employee->hasChanged('file_number') ||
            $employee->hasChanged('incident_ref_first_name') ||
            $employee->hasChanged('incident_ref_middle_name') ||
            $employee->hasChanged('incident_ref_last_name') ||
            $employee->hasChanged('incident_ref_city') ||
            $employee->hasChanged('incident_ref_woreda_kebele') ||
            $employee->hasChanged('incident_ref_home_number') ||
            $employee->hasChanged('incident_ref_pobox') ||
            $employee->hasChanged('incident_ref_telephone_number') ||
            $employee->hasChanged('spouse_first_name') ||
            $employee->hasChanged('spouse_middle_name') ||
            $employee->hasChanged('spouse_last_name') ||
            $employee->hasChanged('spouse_city') ||
            $employee->hasChanged('spouse_woreda_kebele') ||
            $employee->hasChanged('spouse_home_number') ||
            $employee->hasChanged('spouse_pobox') ||
            $employee->hasChanged('spouse_telephone_number') ||
            $employee->hasChanged('is_under_pension') ||
            $employee->hasChanged('job_title') ||
            $employee->hasChanged('start_date') ||
            $employee->hasChanged('place_of_birth_region') ||
            $employee->hasChanged('place_of_birth_city') ||
            $employee->hasChanged('residual_city') ||
            $employee->hasChanged('residual_woreda_kebele') ||
            $employee->hasChanged('residual_home_number') ||
            $employee->hasChanged('residual_region') ||
            $employee->hasChanged('language') ||
            $employee->hasChanged('place_of_birth_woreda_kebele') ||
            $employee->hasChanged('employee_code') ||
            $employee->hasChanged('marital_status') ||
            $employee->hasChanged('hire_date') ||
            $employee->hasChanged('supervisor_id') ||
            $employee->hasChanged('contract_working_days') ||
            $employee->hasChanged('terminated_date') ||
            $employee->hasChanged('terminated_reason') ||
            $employee->hasChanged('grade') ||
            $employee->hasChanged('basic_salary') ||
            $employee->hasChanged('job_code') ||
            $employee->hasChanged('tin_number') ||
            $employee->hasChanged('cell_phone') ||
            $employee->hasChanged('notes') ||
            $employee->hasChanged('orientation') ||
            $employee->hasChanged('induction') ||
            $employee->hasChanged('about') ||
            $employee->hasChanged('photo') ||
            $employee->hasChanged('secondary_email') ||
            $employee->hasChanged('taxable_allowance') ||
            $employee->hasChanged('supervisor') ||
            $employee->hasChanged('employment_status') ||
            $employee->hasChanged('other_taxable_benefits') ||
            $employee->hasChanged('non_taxable_allowance') ||
            $employee->hasChanged('place_of_assignment') ||
            $employee->hasChanged('national_id_number')) {
            $employeesModel->save($employee);
            
        }

        if (!isset($employee->id) || !is_numeric($employee->id)) {
            $employee->id = $employeesModel->getInsertID();
        }

        


        return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('message', lang('Bonfire.resourceSaved', [lang('Employees.employee')]));
    }

    /**
     * Displays the details of a specific employee.
     *
     * @param string $hashId The unique hash ID of the employee.
     * @return RedirectResponse|string Redirects if employee not found, or renders the employee details view.
     */
    public function show($hashId)
    {
        if (!$hashId) {
            return redirect()->to($this->adminLink . '/')->with('error', 'Missing employee identifier.');
        }

        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hashId)->first();

        $users = new UserModel();
        $userId = $employee->user_id ?? null;
        $user = $users->find($userId);

        $departmentsModel = new DepartmentsModel();
        $branchesModel = new BranchesModel();

        $departmentId = $employee->department_id ?? null;
        $branchId = $employee->branch_id ?? null;

        $departments = $departmentsModel->getDepartmentsName($departmentId);
        $branches = $branchesModel->getBranchsNames($branchId);
        $leaveBalanceModel = new LeaveBalanceModel();
        $leaveTypeModel = new LeaveTypeModel();


        $workExperienceEmployeeModel = new EmployeesWorkExperienceModel();
        $educationEmployeeModel = new EmployeesEducationHistoryModel();
         
        $workExperiencesEmployee = $workExperienceEmployeeModel->getByEmployeeID($employee->id);
        $educationHistory = $educationEmployeeModel->getByEmployeeID($employee->id);

        $status = $employee->employment_status ?? '-';
        $badgeClass = 'bg-success text-dark';
        $probationMessage = '';

        // Set badge class based on status
        switch ($status) {
            case 'active':
                $badgeClass = 'bg-success-subtle text-success-emphasis';
                break;
            case 'pending':
                $badgeClass = 'bg-warning-subtle text-warning-emphasis';
                break;
            case 'probation':
                $badgeClass = 'bg-info-subtle text-info-emphasis';
                break;
            case 'terminated':
                $badgeClass = 'bg-danger-subtle text-danger-emphasis';
                break;
            case 'suspended':
                $badgeClass = 'bg-dark-subtle text-dark-emphasis';
                break;
        }

        // Process probation and leave calculation
        $leaveResult = $this->processEmployeeStatusAndLeave(
            $employee,
            $employeesModel,
            $leaveBalanceModel,
            $leaveTypeModel
        );

        $status = $leaveResult['status'];
        $badgeClass = $leaveResult['badgeClass'];
        $probationMessage = $leaveResult['probationMessage'];

        // Handle recent status update notification
        if ($status === 'active' && !empty($employee->status_updated_at)) {
            try {
                $statusUpdatedAt = new DateTime($employee->status_updated_at);
                $currentDate = new DateTime();
                $interval = $currentDate->diff($statusUpdatedAt);
                $daysSinceUpdate = $interval->days;

                if ($interval->invert && $daysSinceUpdate <= 5) {
                    $probationMessage = "<div class='alert alert-success mt-3' role='alert'>
                        <i data-lucide='check-circle' class='me-2' style='width:16px;'></i>
                        Probation period has ended. Employee status updated to Active.
                    </div>";
                }
            } catch (Exception $e) {
                log_message('error', "Invalid status update date format for employee ID {$employee->id}: " . $e->getMessage());
                $probationMessage = "<div class='alert alert-danger mt-3' role='alert'>
                    <i data-lucide='alert-circle' class='me-2' style='width:16px;'></i>
                    Error: Invalid status update date format.
                </div>";
            }
        }

        // Check if PDF generation is requested
        if ($this->request->getGet('generate_pdf') == 1) {
            $companyModel = new CompanyModel();
            $company = $companyModel->first();

            if (!$company) {
                log_message('error', 'No company data found.');
                return redirect()->to($this->adminLink . '/show/' . $hashId)
                    ->with('error', 'Company information not found.');
            }

            // Prepare data for PDF
            $employeeName = htmlspecialchars(trim(($user->first_name ?? '') . ' ' . ($employee->father_name ?? '') . ' ' . ($employee->grand_father_name ?? '')));
            $jobTitle = htmlspecialchars($employee->job_title ?? 'Employee');
            $salary = number_format($employee->basic_salary ?? 0, 2);
            $hireDate = date('Y-m-d', strtotime($employee->hire_date ?? 'today'));
            $placeOfAssignment = htmlspecialchars($employee->place_of_assignment ?? 'Not Specified');
            $companyName = htmlspecialchars($company->company_name ?? 'Company Name');
            $companyAddress = htmlspecialchars(trim(($company->address ?? '') . ', ' . ($company->city ?? '') . ', ' . ($company->region ?? '') . ', ' . ($company->country ?? '')));
            $companyTelephone = '+251 '. htmlspecialchars($company->telephone_number ?? 'Not Provided');
            $companyEmail = htmlspecialchars($company->email ?? 'Not Provided');
            $generalManager = htmlspecialchars($company->general_manager_name ?? 'General Manager');
            $companyLogo = FCPATH . 'assets/img/Africa-Insurance-Company-AIC-Logo.jpg';

            // Verify logo file exists
            if (!file_exists($companyLogo)) {
                log_message('error', "Logo file not found: '{$companyLogo}'");
            }

            $hash_id = $this->generateUniqueHashId();
            // Check if document already exists for this employee
            $db = \Config\Database::connect();
            $document = $db->table('documents')
                ->where('employee_id', $employee->id)
                ->where('document_type', 'offer_letter')
                ->get()
                ->getRow();

            $generatedDate = date('Y-m-d'); // Default to today
            if ($document) {
                // Use existing document number and date
                $documentNumber = $document->document_number;
                $generatedDate = $document->generated_date;
            } else {
                // Generate new document number
                $lastDocument = $db->table('documents')
                    ->where('document_type', 'offer_letter')
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRow();

                $nextNumber = $lastDocument 
                    ? (int)preg_replace('/^OF\/AI\//', '', $lastDocument->document_number) + 1 
                    : 1;

                $documentNumber = "OF/AI/" . sprintf("%03d", $nextNumber);

                // Insert new document record
                $db->table('documents')->insert([
                    'document_number' => $documentNumber,
                    'document_type' => 'offer_letter',
                    'employee_id' => $employee->id,
                    'hash_id' => $hash_id,
                    'generated_date' => $generatedDate
                ]);

                if ($db->affectedRows() === 0) {
                    log_message('error', "Failed to insert document for employee ID: {$employee->id}");
                    return redirect()->to($this->adminLink . '/show/' . $hashId)
                        ->with('error', 'Failed to generate document number.');
                }
            }

            // Generate PDF with TCPDF
            $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor($companyName);
            $pdf->SetTitle('Offer Letter');
            $pdf->SetHeaderData('', 20, $companyName, "$companyAddress\n$companyTelephone | $companyEmail");
            $pdf->setHeaderFont([PDF_FONT_NAME_MAIN, '', 10]);
            $pdf->setFooterFont([PDF_FONT_NAME_DATA, '', 8]);
            $pdf->SetMargins(20, 30, 20);
            $pdf->SetHeaderMargin(20);
            $pdf->SetFooterMargin(10);
            $pdf->SetAutoPageBreak(true, 15);
            $pdf->AddPage();

            // Add logo using TCPDF Image method
            if (file_exists($companyLogo)) {
                $pdf->Image($companyLogo, 10, 10, 20, 20, 'JPG', '', 'T', false, 300, 'L', false, false, 0, false, false, false);
            }

            // Add date and document number in top-right corner using writeHTMLCell
            $dateHtml = "
                <p style='text-align: right; font-size: 10pt;'>
                    Date: <u>" . $generatedDate . "</u><br/>
                    Document number: <u>$documentNumber</u>
                </p>";
            $pdf->writeHTMLCell(60, 20, 140, 60, $dateHtml, 0, 1, false, true, 'R', false);

            $leftHtml = "
                <p><strong>Dear $employeeName,</strong>
                <u><strong>$placeOfAssignment</strong></u>
                </p>";
            $pdf->writeHTMLCell(60, 20, 20, 80, $leftHtml, 0, 1, false, true, 'L', false);

            // Add centered title using writeHTMLCell
            $titleHtml = "<h4>Subject: <u>Employment Offer</u></h4>";
            $pdf->writeHTMLCell(170, 5, 20, 100, $titleHtml, 0, 1, false, true, 'C', false);

            $html = "
            <p>           
                As per our company's advertisement for the post of <strong>$jobTitle</strong>,     
                you have been selected as the best among the competing applicants.       
                We are pleased to offer you the position of <strong>$jobTitle</strong>          
                with <strong>$companyName</strong>. You will be employed as a <strong>$jobTitle</strong>,                  
                based at <strong>$placeOfAssignment</strong>, under the company's $departments project.                  
                Your basic salary will be <strong>$salary</strong> per month,                  
                payable in accordance with the company's standard payroll procedures.                  
                Kindly confirm your acceptance of this offer at your earliest convenience.            
            </p>
            <p>Sincerely,<br>$generalManager<br>General Manager</p>";

            $pdf->writeHTML($html, true, false, true, false, '');
            $pdfContent = $pdf->Output('', 'S');

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'inline; filename="offerletter.pdf"')
                ->setBody($pdfContent);
        }

        // Check if permanent letter generation is requested
        if ($this->request->getGet('generate_permanent') == 1) {
            if ($status !== 'active') {
                return redirect()->to($this->adminLink . '/show/' . $hashId)
                    ->with('error', 'Employee must be active to generate permanent employment letter.');
            }

            $companyModel = new CompanyModel();
            $company = $companyModel->first();

            if (!$company) {
                log_message('error', 'No company data found.');
                return redirect()->to($this->adminLink . '/show/' . $hashId)
                    ->with('error', 'Company information not found.');
            }

            // Prepare data for PDF
            $employeeName = htmlspecialchars(trim(($user->first_name ?? '') . ' ' . ($employee->father_name ?? '') . ' ' . ($employee->grand_father_name ?? '')));
            $jobTitle = htmlspecialchars($employee->job_title ?? 'Employee');
            $salary = number_format($employee->basic_salary ?? 0, 2);
            $hireDate = date('Y-m-d', strtotime($employee->hire_date ?? 'today'));
            $effectiveDate = !empty($employee->status_updated_at) ? date('Y-m-d', strtotime($employee->status_updated_at)) : $hireDate;
            $placeOfAssignment = htmlspecialchars($employee->place_of_assignment ?? 'Not Specified');
            $companyName = htmlspecialchars($company->company_name ?? 'Company Name');
            $companyAddress = htmlspecialchars(trim(($company->address ?? '') . ', ' . ($company->city ?? '') . ', ' . ($company->region ?? '') . ', ' . ($company->country ?? '')));
            $companyTelephone = '+251 '. htmlspecialchars($company->telephone_number ?? 'Not Provided');
            $companyEmail = htmlspecialchars($company->email ?? 'Not Provided');
            $generalManager = htmlspecialchars($company->general_manager_name ?? 'General Manager');
            $companyLogo = FCPATH . 'assets/img/Africa-Insurance-Company-AIC-Logo.jpg';

            // Verify logo file exists
            if (!file_exists($companyLogo)) {
                log_message('error', "Logo file not found: '{$companyLogo}'");
            }

            $hash_id = $this->generateUniqueHashId();
            // Check if document already exists for this employee
            $db = \Config\Database::connect();
            $document = $db->table('documents')
                ->where('employee_id', $employee->id)
                ->where('document_type', 'permanent_letter')
                ->get()
                ->getRow();

            $generatedDate = date('Y-m-d'); // Default to today
            if ($document) {
                // Use existing document number and date
                $documentNumber = $document->document_number;
                $generatedDate = $document->generated_date;
            } else {
                // Generate new document number
                $lastDocument = $db->table('documents')
                    ->where('document_type', 'permanent_letter')
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRow();

                $nextNumber = $lastDocument 
                    ? (int)preg_replace('/^PL\/AI\//', '', $lastDocument->document_number) + 1 
                    : 1;

                $documentNumber = "PL/AI/" . sprintf("%03d", $nextNumber);

                // Insert new document record
                $db->table('documents')->insert([
                    'document_number' => $documentNumber,
                    'document_type' => 'permanent_letter',
                    'employee_id' => $employee->id,
                    'hash_id' => $hash_id,
                    'generated_date' => $generatedDate
                ]);

                if ($db->affectedRows() === 0) {
                    log_message('error', "Failed to insert document for employee ID: {$employee->id}");
                    return redirect()->to($this->adminLink . '/show/' . $hashId)
                        ->with('error', 'Failed to generate document number.');
                }
            }

            // Generate PDF with TCPDF
            $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor($companyName);
            $pdf->SetTitle('Permanent Employment Letter');
            $pdf->SetHeaderData('', 20, $companyName, "$companyAddress\n$companyTelephone | $companyEmail");
            $pdf->setHeaderFont([PDF_FONT_NAME_MAIN, '', 10]);
            $pdf->setFooterFont([PDF_FONT_NAME_DATA, '', 8]);
            $pdf->SetMargins(20, 30, 20);
            $pdf->SetHeaderMargin(20);
            $pdf->SetFooterMargin(10);
            $pdf->SetAutoPageBreak(true, 15);
            $pdf->AddPage();

            // Add logo using TCPDF Image method
            if (file_exists($companyLogo)) {
                $pdf->Image($companyLogo, 10, 10, 20, 20, 'JPG', '', 'T', false, 300, 'L', false, false, 0, false, false, false);
            }

            // Add date and document number in top-right corner using writeHTMLCell
            $dateHtml = "
                <p style='text-align: right; font-size: 10pt;'>
                    Date: <u>" . $generatedDate . "</u><br/>
                    Document number: <u>$documentNumber</u>
                </p>";
            $pdf->writeHTMLCell(60, 20, 140, 60, $dateHtml, 0, 1, false, true, 'R', false);

            $leftHtml = "
                <p><strong>Dear $employeeName,</strong>
                <u><strong>$placeOfAssignment</strong></u>
                </p>";
            $pdf->writeHTMLCell(60, 20, 20, 80, $leftHtml, 0, 1, false, true, 'L', false);

            // Add centered title using writeHTMLCell
            $titleHtml = "<h4>Subject: <u>Permanent Employment Confirmation</u></h4>";
            $pdf->writeHTMLCell(170, 5, 20, 100, $titleHtml, 0, 1, false, true, 'C', false);

            $html = "
            <p>           
                We are pleased to confirm your permanent employment with <strong>$companyName</strong>          
                as <strong>$jobTitle</strong>, effective from <strong>$generatedDate</strong>.       
                Following the successful completion of your probation period, you are now a permanent employee.                  
                You will continue to be based at <strong>$placeOfAssignment</strong>, under the company's $departments project.                  
                Your basic salary remains <strong>$salary</strong> per month,                  
                payable in accordance with the company's standard payroll procedures.                  
                We look forward to your continued contributions to the company.            
            </p>
            <p>Sincerely,<br>$generalManager<br>General Manager</p>";

            $pdf->writeHTML($html, true, false, true, false, '');
            $pdfContent = $pdf->Output('', 'S');

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'inline; filename="permanentletter.pdf"')
                ->setBody($pdfContent);
        }

        $documentsModel = new DocumentsModel();
        $policeDocument = $documentsModel->where('employee_id', $employee->id)
                                         ->where('document_type', 'police_certificate')
                                         ->where('deleted_at', null)
                                         ->first();

        $medicalDocument = $documentsModel->where('employee_id', $employee->id)
                                        ->where('document_type', 'medical_certificate')
                                        ->where('deleted_at', null)
                                        ->first();
        $personalGuarantorDocument = $documentsModel->where('employee_id', $employee->id)
                                                    ->where('document_type', 'personal_guarantor')
                                                    ->where('deleted_at', null)
                                                    ->first();

        $experienceDocuments = $documentsModel->where('employee_id', $employee->id)
                                              ->where('document_type', 'experience_letter')
                                              ->where('deleted_at', null)
                                              ->findAll();

        $supervisorNumber = $employee->supervisor_id;

        if ($supervisorNumber !== null && $supervisorNumber != 0) {
            $supervisorID = $users->where('users.id', $supervisorNumber)->first();
            $supervisor   = $supervisorID->first_name . ' ' . $supervisorID->last_name;
        } else {
            $supervisor = 'N/B';
        }
        return $this->render($this->viewPrefix . 'show', [
            'policeDocument' => $policeDocument,
            'supervisor' => $supervisor,
            'medicalDocument' => $medicalDocument,
            'personalGuarantorDocument' => $personalGuarantorDocument,
            'experienceDocuments' => $experienceDocuments,
            'employee' => $employee,
            'user' => $user,
            'educationHistory' => $educationHistory,
            'workExperiencesEmployee' => $workExperiencesEmployee,
            'departments' => $departments,
            'branches' => $branches,
            'adminLink' => $this->adminLink,
            'status' => $status,
            'badgeClass' => $badgeClass,
            'probationMessage' => $probationMessage
        ]);
    }

     private function processEmployeeStatusAndLeave($employee, $employeesModel, $leaveBalanceModel, $leaveTypeModel) {
        $status = $employee->employment_status ?? 'probation';
        $badgeClass = 'bg-success-subtle text-success-emphasis';
        $probationMessage = '';

        if ($status !== 'probation' || empty($employee->hire_date)) {
            return [
                'status' => $status,
                'badgeClass' => $badgeClass,
                'probationMessage' => $probationMessage
            ];
        }

        try {
            $startDate = new DateTime($employee->hire_date);
            $currentDate = new DateTime();

            $isSupervisor = isset($employee->supervisor) && strcasecmp($employee->supervisor, 'yes') === 0;
            $probationDays = $isSupervisor ? 90 : 60;
            $endDate = clone $startDate;
            $endDate->add(new DateInterval("P{$probationDays}D"));

            $interval = $currentDate->diff($endDate);
            $daysRemaining = $interval->invert ? -$interval->days : $interval->days;

            log_message('debug', sprintf(
                'Employee ID %d: hire_date=%s, startDate=%s, endDate=%s, daysRemaining=%d',
                $employee->id,
                $employee->hire_date,
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d'),
                $daysRemaining
            ));

            if ($daysRemaining > 10) {
                return [
                    'status' => $status,
                    'badgeClass' => $badgeClass,
                    'probationMessage' => $probationMessage
                ];
            }

            if ($daysRemaining <= 10 && $daysRemaining > 0) {
                return [
                    'status' => $status,
                    'badgeClass' => 'bg-warning-subtle text-warning-emphasis',
                    'probationMessage' => "<div class='alert alert-warning mt-3' role='alert'>
                        <i data-lucide='alert-triangle' class='me-2' style='width:16px;'></i>
                        Warning: Only {$daysRemaining} days remaining in probation period. Please schedule performance evaluation.
                    </div>"
                ];
            }

            $currentDateTime = $currentDate->format('Y-m-d H:i:s');
            $data = [
                'id' => $employee->id,
                'employment_status' => 'active',
                'status_updated_at' => $currentDateTime
            ];

            if (!$employeesModel->save($data)) {
                throw new Exception('Failed to update employee status: ' . json_encode($employeesModel->errors()));
            }

            $status = 'active';
            $badgeClass = 'bg-success-subtle text-success-emphasis';
            $probationMessage = "<div class='alert alert-success mt-3' role='alert'>
                <i data-lucide='check-circle' class='me-2' style='width:16px;'></i>
                Probation period has ended. Employee status updated to Active.
            </div>";

            return [
                'status' => $status,
                'badgeClass' => $badgeClass,
                'probationMessage' => $probationMessage
            ];

        } catch (Exception $e) {
            $errorMessage = "Error processing employee ID {$employee->id}: " . $e->getMessage();
            log_message('error', $errorMessage);
            return [
                'status' => $status,
                'badgeClass' => 'bg-danger-subtle text-danger-emphasis',
                'probationMessage' => "<div class='alert alert-danger mt-3' role='alert'>
                    <i data-lucide='alert-circle' class='me-2' style='width:16px;'></i>
                    {$errorMessage}
                </div>"
            ];
        }
    }

   public function addDocument($hash_id){

    $employeesModel = model($this->modelPrefix . 'EmployeesModel');
    $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();

    if (!$employee) {
        return redirect()->back()->with('error', 'Invalid employee ID.');
    }

        helper('form');
        return $this->render($this->viewPrefix . '_add_attachment', [
            'employee' => $employee,
            'adminLink' => $this->adminLink,
        ]);
    }



    public function addMedicalDocument($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_add_medical_attachment', [
            'employee' => $employee,
            'adminLink' => $this->adminLink,
        ]);
    }

   public function search(): ResponseInterface
    {
         $this->userModel = new UserModel();
        $searchQuery = trim($this->request->getPost('employee_search') ?? '');

        // Build the base query for employees only
        $builder = $this->userModel->select('users.id, users.first_name, users.last_name, employees.employee_code')
                                   ->join('employees', 'employees.user_id = users.id', 'left');

        if (!empty($searchQuery)) {
            $builder->groupStart()
                    ->like('users.first_name', $searchQuery, 'both', true)
                    ->orLike('users.last_name', $searchQuery, 'both', true)
                    ->orLike('employees.employee_code', $searchQuery, 'both', true)
                    ->groupEnd();
        }

        // Limit results for performance (e.g., top 50 matches)
        $employees = $builder->limit(50)->findAll();

        // Render the employee list as HTML fragment
        $output = '';
        if (empty($employees)) {
            $output .= '<li class="dropdown-item text-center text-muted py-2">No employees found</li>';
        } else {
            foreach ($employees as $employee) {
                $fullName = trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? ''));
                $output .= '
                <li>
                    <a class="dropdown-item select-employee" href="#" data-value="' . esc($employee->id) . '" data-text="' . esc($fullName) . '">
                        <div class="fw-bold">' . esc($fullName) . '</div>
                        <small class="text-muted d-block">' . esc($employee->employee_code ?? 'N/A') . '</small>
                    </a>
                </li>';
            }
        }

        return $this->response->setBody($output);
    }

    public function medicalAttachment($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();
        $documentsModel = new DocumentsModel();

        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }

        $file = $this->request->getFile('medical_certificate');

        if ($file && $file->isValid()) {
            if ($file->getMimeType() !== 'application/pdf') {
                return redirect()->back()->withInput()->with('error', 'Only PDF files are allowed for medical certificate.');
            }

            $newName = $file->getRandomName();

            $lastDocument = $documentsModel->where('document_type', 'medical_certificate')
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()
                ->getRow();

            $nextNumber = $lastDocument 
                ? (int)preg_replace('/^MC\/AI\//', '', $lastDocument->document_number) + 1 
                : 1;

            $documentNumber = "MC/AI/" . sprintf("%03d", $nextNumber);

            $uploadPath = ROOTPATH . 'public/uploads/documents/medical_certificate';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if (!$file->move($uploadPath, $newName)) {
                log_message('error', 'Failed to upload file for medical certificate: ' . $file->getErrorString());
                return redirect()->back()->withInput()->with('error', 'Failed to upload medical certificate.');
            }
            $type = 'medical_certificate';
            $filePath = "public\\uploads\\documents\\$type\\$newName";

            $documentData = [
                'hash_id' => $this->generateUniqueHashId(),
                'document_type' => 'medical_certificate',
                'document_number' => $documentNumber,
                'employee_id' => $employee->id,
                'uploaded_at' => date('Y-m-d H:i:s'),
                'path' => $filePath,

                //'generated_date' => date('Y-m-d H:i:s'),
                //'file_name' => $newName,
            ];

            if (!$documentsModel->insert($documentData)) {
                log_message('error', 'Failed to save document details for medical certificate: ' . json_encode($documentsModel->errors()));
                return redirect()->back()->withInput()->with('error', 'Failed to save document details for medical certificate.');
            }
        }

        return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('message', lang('Bonfire.resourceSaved', [lang('Employees.employee')]));
    }
   public function addPersonalGuarantorDocument($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_add_personal_guarantor_attachment', [
            'employee' => $employee,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function personalGuarantorAttachment($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();
        $documentsModel = new DocumentsModel();

        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }

        $file = $this->request->getFile('personal_guarantor');

        if ($file && $file->isValid()) {
            if ($file->getMimeType() !== 'application/pdf') {
                return redirect()->back()->withInput()->with('error', 'Only PDF files are allowed for personal guarantor document.');
            }

            $newName = $file->getRandomName();

            $lastDocument = $documentsModel->where('document_type', 'personal_guarantor')
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()
                ->getRow();

            $nextNumber = $lastDocument 
                ? (int)preg_replace('/^PG\/AI\//', '', $lastDocument->document_number) + 1 
                : 1;

            $documentNumber = "PG/AI/" . sprintf("%03d", $nextNumber);

            $uploadPath = ROOTPATH . 'public/uploads/documents/personal_guarantor';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if (!$file->move($uploadPath, $newName)) {
                log_message('error', 'Failed to upload file for personal guarantor: ' . $file->getErrorString());
                return redirect()->back()->withInput()->with('error', 'Failed to upload personal guarantor document.');
            }

            $filePath = "public\\uploads\\documents\\personal_guarantor\\$newName";

            $documentData = [
                'hash_id' => $this->generateUniqueHashId(),
                'document_type' => 'personal_guarantor',
                'document_number' => $documentNumber,
                'employee_id' => $employee->id,
                'uploaded_at' => date('Y-m-d H:i:s'),
                'path' => $filePath,
                // 'generated_date' => date('Y-m-d H:i:s'),
                // 'file_name' => $newName,
            ];

            if (!$documentsModel->insert($documentData)) {
                log_message('error', 'Failed to save document details for personal guarantor: ' . json_encode($documentsModel->errors()));
                return redirect()->back()->withInput()->with('error', 'Failed to save document details for personal guarantor document.');
            }
        }

        return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('message', lang('Bonfire.resourceSaved', [lang('Employees.employee')]));
    }


    public function addExperienceDocument($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_add_experience_attachment', [
            'employee' => $employee,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function experienceAttachment($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();
        $documentsModel = new DocumentsModel();

        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }

        $file = $this->request->getFile('experience_letter');

        if ($file && $file->isValid()) {
            if ($file->getMimeType() !== 'application/pdf') {
                return redirect()->back()->withInput()->with('error', 'Only PDF files are allowed for experience letter.');
            }

            $newName = $file->getRandomName();

            $lastDocument = $documentsModel->where('document_type', 'experience_letter')
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()
                ->getRow();

            $nextNumber = $lastDocument 
                ? (int)preg_replace('/^EL\/AI\//', '', $lastDocument->document_number) + 1 
                : 1;

            $documentNumber = "EL/AI/" . sprintf("%03d", $nextNumber);

            $uploadPath = ROOTPATH . 'public/uploads/documents/experience_letter';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if (!$file->move($uploadPath, $newName)) {
                log_message('error', 'Failed to upload file for experience letter: ' . $file->getErrorString());
                return redirect()->back()->withInput()->with('error', 'Failed to upload experience letter.');
            }

            $filePath = "public\\uploads\\documents\\experience_letter\\$newName";

            $documentData = [
                'hash_id' => $this->generateUniqueHashId(),
                'document_type' => 'experience_letter',
                'document_number' => $documentNumber,
                'employee_id' => $employee->id,
                'uploaded_at' => date('Y-m-d H:i:s'),
                'path' => $filePath,
                // 'generated_date' => date('Y-m-d H:i:s'),
                // 'file_name' => $newName,
            ];

            if (!$documentsModel->insert($documentData)) {
                log_message('error', 'Failed to save document details for experience letter: ' . json_encode($documentsModel->errors()));
                return redirect()->back()->withInput()->with('error', 'Failed to save document details for experience letter.');
            }
        }

        return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('message', lang('Bonfire.resourceSaved', [lang('Employees.employee')]));
    }

   public function attachment($hash_id)
    {
        // Load Employee model
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();
        $documentsModel = new DocumentsModel();

        // Fetch employee by hash_id
        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }

        $documentTypes = ['police_certificate'];

        foreach ($documentTypes as $type) {
            $file = $this->request->getFile($type);

            if ($file) {
                // Validate PDF only
                if ($file->getMimeType() !== 'application/pdf') {
                    return redirect()->back()->withInput()->with('error', 'Only PDF files are allowed for ' . str_replace('_', ' ', $type) . '.');
                }

                // Generate unique filename
                $newName = $file->getRandomName();

                $lastDocument = $documentsModel->where('document_type', $type)
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRow();

                $nextNumber = $lastDocument 
                        ? (int)preg_replace('/^PC\/AI\//', '', $lastDocument->document_number) + 1 
                        : 1;

                $documentNumber = "PC/AI/" . sprintf("%03d", $nextNumber);

                // Define upload path
                $uploadPath = ROOTPATH . 'public/uploads/documents/' . $type;

                // Create directory if it doesn't exist
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Move file
                if (!$file->move($uploadPath, $newName)) {
                    log_message('error', 'Failed to upload file for ' . $type . ': ' . $file->getErrorString());
                    return redirect()->back()->withInput()->with('error', 'Failed to upload ' . str_replace('_', ' ', $type) . '.');
                }
                $filePath = "public\\uploads\\documents\\$type\\$newName";
                // Prepare document data
                $documentData = [
                    'hash_id' => $this->generateUniqueHashId(), // Ensure this method exists
                    'document_type' => $type,
                    'document_number' => $documentNumber,
                    'employee_id' => $employee->id,
                    'uploaded_at' => date('Y-m-d H:i:s'),
                    'path' => $filePath,
                    //'generated_date' => date('Y-m-d H:i:s'),
                    //'file_name' => $newName,
                ];

                // Insert into documents table
                if (!$documentsModel->insert($documentData)) {
                    log_message('error', 'Failed to save document details for ' . $type . ': ' . json_encode($documentsModel->errors()));
                    return redirect()->back()->withInput()->with('error', 'Failed to save document details for ' . str_replace('_', ' ', $type) . '.');
                }
            }
        }

        return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('message', lang('Bonfire.resourceSaved', [lang('Employees.employee')]));
    }



    public function removePersonalGuarantorDocument($hash_id){

        $documentsModel = new DocumentsModel();
        $document = $documentsModel->where('hash_id', $hash_id)->first();

        if (!$document) {
            return redirect()->back()->with('error', 'Document not found.');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_remove_personal_guarantor_attachment', [
            'document' => $document,
            'adminLink' => $this->adminLink,
        ]);

    }
    
   public function removePersonalGuarantor($hash_id)
    {
        $documentsModel = new DocumentsModel();
        $document = $documentsModel->where('hash_id', $hash_id)->where('document_type', 'personal_guarantor')->first();
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');

        if ($document === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.document')]));
        }

        $employee = $employeesModel->find($document->employee_id);
        if ($employee === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }

        // Set current timestamp for soft delete
        $now = date('Y-m-d H:i:s');

        // Update the deleted_at column instead of deleting
        $updated = $documentsModel
            ->where('id', $document->id)
            ->set(['deleted_at' => $now])
            ->update();

        if ($updated) {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('message', 'Personal guarantor document deleted successfully');
        } else {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('error', 'Personal guarantor document deletion failed');
        }
    }


    public function removeExperienceDocument($hash_id)
    {
        $documentsModel = new DocumentsModel();
        $document = $documentsModel->where('hash_id', $hash_id)->first();

        if (!$document) {
            return redirect()->back()->with('error', 'Document not found.');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_remove_experience_attachment', [
            'document' => $document,
            'adminLink' => $this->adminLink,
        ]);
}

    public function removeExperience($hash_id)
    {
        $documentsModel = new DocumentsModel();
        $document = $documentsModel->where('hash_id', $hash_id)->where('document_type', 'experience_letter')->first();
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');

        if ($document === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.document')]));
        }

        $employee = $employeesModel->find($document->employee_id);
        if ($employee === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }

        // Set current timestamp for soft delete
        $now = date('Y-m-d H:i:s');

        // Update the deleted_at column instead of deleting
        $updated = $documentsModel
            ->where('id', $document->id)
            ->set(['deleted_at' => $now])
            ->update();

        if ($updated) {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('message', 'Experience letter deleted successfully');
        } else {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('error', 'Experience letter deletion failed');
        }
    }


    public function removeMedicalDocument($hash_id)
    {
        $documentsModel = new DocumentsModel();
        $document = $documentsModel->where('hash_id', $hash_id)->first();

        if (!$document) {
            return redirect()->back()->with('error', 'Document not found.');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_remove_medical_attachment', [
            'document' => $document,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function removeMedical($hash_id)
    {
        $documentsModel = new DocumentsModel();
        $document = $documentsModel->where('hash_id', $hash_id)->where('document_type', 'medical_certificate')->first();
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');

        if ($document === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.document')]));
        }

        $employee = $employeesModel->find($document->employee_id);
        if ($employee === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }

        // Set current timestamp for soft delete
        $now = date('Y-m-d H:i:s');

        // Update the deleted_at column instead of deleting
        $updated = $documentsModel
            ->where('id', $document->id)
            ->set(['deleted_at' => $now])
            ->update();

        if ($updated) {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('message', 'Medical certificate deleted successfully');
        } else {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('error', 'Medical certificate deletion failed');
        }
    }

    public function removePoliceDocument($hash_id)
    {
        $documentsModel = new DocumentsModel();
        $document = $documentsModel->where('hash_id', $hash_id)->first();

        if (!$document) {
            return redirect()->back()->with('error', 'Document not found.');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_remove_police_attachment', [
            'document' => $document,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function removePolice($hash_id)
    {
        $documentsModel = new DocumentsModel();
        $document = $documentsModel->where('hash_id', $hash_id)->where('document_type', 'police_certificate')->first();
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');

        if ($document === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.document')]));
        }

        $employee = $employeesModel->find($document->employee_id);
        if ($employee === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }

        // Set current timestamp for soft delete
        $now = date('Y-m-d H:i:s');

        // Update the deleted_at column instead of deleting
        $updated = $documentsModel
            ->where('id', $document->id)
            ->set(['deleted_at' => $now])
            ->update();

        if ($updated) {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('message', 'Police certificate deleted successfully');
        } else {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('error', 'Police certificate deletion failed');
        }
    }
    
      public function editEmployeeWorkExperience($hash_id)
    {
        $workExperanceModel = new EmployeesWorkExperienceModel();
        $workExperience = $workExperanceModel->where('hash_id', $hash_id)->first();
        if (!$workExperience) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        helper('form');
         return $this->render($this->viewPrefix . '_edit_employee_workexperance', [
            'workExperience' => $workExperience,
            'adminLink' => $this->adminLink,
        ]);
    }
    public function editEmployeeEducation($hash_id)
        {
            $educationHistoryModel = new EmployeesEducationHistoryModel();
            $educationHistory = $educationHistoryModel->where('hash_id', $hash_id)->first();
            if (!$educationHistory) {
                return redirect()->back()->with('error', lang('Bonfire.unknownError'));
            }
    
            helper('form');
            return $this->render($this->viewPrefix . '_edit_employee_education_history', [
                'educationHistory' => $educationHistory,
                'adminLink' => $this->adminLink,
            ]);
        }
         public function editEducationForApplicant($hash_id){
            $educationHistoryModel = new EmployeesEducationHistoryModel();
            $educationHistory = $educationHistoryModel->where('hash_id', $hash_id)->first();
            $employeesModel = model($this->modelPrefix . 'EmployeesModel');
            $employee = $educationHistory->employee_id;
            $employee = $employeesModel->find($employee);
                if ($educationHistory === null) {
                    return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
            }
            // Prepare data for update
            $data = [
                'id' => $educationHistory->id, // Include the primary key
                'degree_name' => $this->request->getPost('degree_name'),
                'field_of_study' => $this->request->getPost('field_of_study'),
                'institution' => $this->request->getPost('institution'),
                'start_date' => $this->request->getPost('start_date'),
                'cgpa' => $this->request->getPost('cgpa'),
                'end_date' => $this->request->getPost('end_date'),
            ];  
            if ($educationHistoryModel->save($data)) {
                return redirect()->to($this->adminLink.'edit/'.$employee->hash_id)->with('success', 'Education history updated successfully');
            } else {
                $errors = $educationHistoryModel->errors();
                return redirect()->to($this->adminLink.'edit/'.$employee->hash_id)->with('error', 'Education history updated unsuccessfully');
    
            }
        }
            

  

        public function editWorkExperanceEmployee($hash_id){

        $workExperanceModel = new EmployeesWorkExperienceModel();
        $workExperience = $workExperanceModel->where('hash_id', $hash_id)->first();
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $workExperience->employee_id;
        $employee = $employeesModel->find($employee);


         if ($workExperience === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }
        // Prepare data for update
        $data = [
            'id' => $workExperience->id, // Include the primary key
            'job_title' => $this->request->getPost('role'),
            'company' => $this->request->getPost('institution'),
            'start_date' => $this->request->getPost('start_date'),
            'cgpa' => $this->request->getPost('cgpa'),
            'end_date' => $this->request->getPost('end_date'),
        ];

        if ($workExperanceModel->save($data)) {
            return redirect()->to($this->adminLink.'edit/'.$employee->hash_id)->with('success', 'Work experience updated successfully');
        } else {
            $errors = $workExperanceModel->errors();
            return redirect()->to($this->adminLink.'edit/'.$employee->hash_id)->with('error', 'Work experience updated unsuccessfully');

        }
    }

     public function removeWorkExperanceEmployee($hash_id)
    {
        $workExperanceModel = new EmployeesWorkExperienceModel();
        $workExperience = $workExperanceModel->where('hash_id', $hash_id)->first();
        if (!$workExperience) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        helper('form');
         return $this->render($this->viewPrefix . '_remove_employee_workexperance', [
            'workExperience' => $workExperience,
            'adminLink' => $this->adminLink,
        ]);
    }

public function removeEmployeeWorkExperience($hash_id)
{
    $workExperienceModel = new EmployeesWorkExperienceModel();
    $workExperience = $workExperienceModel->where('hash_id', $hash_id)->first();
    $employeesModel = model($this->modelPrefix . 'EmployeesModel');

    $employee = $workExperience->employee_id;
    $employee = $employeesModel->find($employee);
    if ($workExperience === null) {
        return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
    }

    // Set current timestamp for soft delete
    $now = date('Y-m-d H:i:s');

    // Update the deleted_at column instead of deleting
    $updated = $workExperienceModel
        ->where('id', $workExperience->id)
        ->set(['deleted_at' => $now])
        ->update();

    if ($updated) {
        return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('message', 'work experience deleted successfully');
      } else {
        return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                    ->with('message', 'work experience deletion failed');
    }
}

        public function removeEducationEmployee($hash_id)
        {
            $educationHistoryModel = new EmployeesEducationHistoryModel();
            $educationHistory = $educationHistoryModel->where('hash_id', $hash_id)->first();
            if (!$educationHistory) {
                return redirect()->back()->with('error', lang('Bonfire.unknownError'));
            }
    
            helper('form');
            return $this->render($this->viewPrefix . '_remove_employee_education_history', [
                'educationHistory' => $educationHistory,
                'adminLink' => $this->adminLink,
            ]);
        }
       
    public function removeEmployeeEducationHistory($hash_id)
    {
        $educationHistoryModel = new EmployeesEducationHistoryModel();
        $educationHistory = $educationHistoryModel->where('hash_id', $hash_id)->first();
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');

        $employee = $educationHistory->employee_id;
        $employee = $employeesModel->find($employee);
        if ($educationHistory === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }

        // Set current timestamp for soft delete
        $now = date('Y-m-d H:i:s');

        // Update the deleted_at column instead of deleting
        $updated = $educationHistoryModel
            ->where('id', $educationHistory->id)
            ->set(['deleted_at' => $now])
            ->update();

        if ($updated) {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                    ->with('message', 'Education history deleted successfully');
        } else {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                        ->with('message', 'Education history deletion failed');
        }
    }
        


    /**
     * Deletes a specific employee from the database.
     *
     * @param int $employeeId The ID of the employee to delete.
     * @return RedirectResponse Redirects with success or error messages.
     */
    public function delete(int $employeeId)
    {
        if (!auth()->user()->can('employees.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->find($employeeId);

        if ($employee === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }

        if (!$employeesModel->delete($employee->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Employees.employee')]));
    }

    /**
     * Deletes multiple employees based on selected IDs.
     *
     * @return RedirectResponse Redirects with success or error messages.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('employees.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Employees.employees')]));
        }

        $ids = array_keys($ids);
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');

        if (!$employeesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Employees.employees')]));
    }

    /**
     * Validates a specific field for an employee.
     *
     * @param string $fieldName The name of the field to validate.
     * @return string The validation error message, if any.
     */
    public function validateField(string $fieldName): string
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $validation = Services::validation();
        $validation->setRules($employeesModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    /**
     * Adds the HugeRTE (TinyMCE) script to the view metadata for rich text editing.
     */
    private function getHugeRTE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' => 'https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Employees\Views\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Generates a unique hash ID for an employee.
     *
     * @return string A unique hexadecimal hash ID.
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);
        return $hashId;
    }

    /**
     * Generates a unique username based on first and last names.
     *
     * @param string $firstName The employee's first name.
     * @param string $lastName The employee's last name.
     * @return string A unique username.
     */
    private function generateUniqueUsername(string $firstName, string $lastName): string
    {
        $baseUsername = strtolower(trim($firstName) . '.' . trim($lastName));
        $baseUsername = preg_replace('/[^a-z0-9.]/', '', $baseUsername);
        $username = $baseUsername;
        $usersModel = new UserModel();
        $counter = 1;

        while ($usersModel->where('username', $username)->first()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        $randomBytes = random_bytes(9);
        $encryptedUsername = substr(bin2hex($randomBytes), 0, 10);

        return $encryptedUsername;
    }

    // PAYROLL METHODS
    

    /**
     * Load payroll-related data for form
     */
    private function loadPayrollData()
    {
        return [
            'banks' => $this->getBanks(),
            'benefitTypes' => $this->getBenefitTypes(),
            'availableVehicles' => $this->getAvailableVehicles(),
            'pensionRules' => $this->getPensionRules(),
            'providentFundPlans' => $this->getProvidentFundPlans()
        ];
    }

    /**
     * Load employee payroll assignments
     */
    private function loadEmployeePayrollData($employeeId)
    {
        return [
            'employeeBanks' => $this->getEmployeeBanks($employeeId),
            'employeeBenefits' => $this->getEmployeeBenefits($employeeId),
            'employeeVehicles' => $this->getEmployeeVehicles($employeeId)
        ];
    }

    private function getBanks()
    {
        $bankModel = new \App\Modules\Payroll\Models\BanksModel();
        return $bankModel->getActiveBanks();
    }

    private function getBenefitTypes()
    {
        $benefitTypeModel = new \App\Modules\Payroll\Models\BenefitTypesModel();
        return $benefitTypeModel->getActiveBenefitTypes();
    }

    private function getPensionRules()
    {
        $pensionRuleModel = new \App\Modules\Payroll\Models\PensionRulesModel();
        return $pensionRuleModel->where('status', 'Active')->findAll();
    }

    private function getProvidentFundPlans()
    {
        $providentFundModel = new \App\Modules\Payroll\Models\ProvidentFundPlansModel();
        return $providentFundModel->where('status', 'Active')->findAll();
    }

    private function getAvailableVehicles()
    {
        $vehicleAssignmentModel = new \App\Models\VehicleAssignmentModel();
        return $vehicleAssignmentModel->getAvailableVehicles();
    }

    private function getEmployeeBanks($employeeId)
    {
        $employeeBankModel = new \App\Models\EmployeeBankModel();
        return $employeeBankModel->getEmployeeBanksWithDetails($employeeId);
    }

    private function getEmployeeBenefits($employeeId)
    {
        $employeeBenefitModel = new \App\Models\EmployeeBenefitModel();
        return $employeeBenefitModel->getEmployeeBenefitsWithDetails($employeeId);
    }

    private function getEmployeeVehicles($employeeId)
    {
        $vehicleAssignmentModel = new \App\Models\VehicleAssignmentModel();
        return $vehicleAssignmentModel->getEmployeeVehiclesWithDetails($employeeId);
    }

    public function addBankAccount($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }

        $banks = $this->getBanks();

        helper('form');
        return $this->render($this->viewPrefix . '_add_bank_account', [
            'employee' => $employee,
            'adminLink' => $this->adminLink,
            'banks' => $banks,
        ]);
    }

    public function saveBankAccount($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();
    
        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }
    
        $employeeBankModel = new \App\Models\EmployeeBankModel();
        $bankId = $this->request->getPost('bank_id');
        $accountNumber = $this->request->getPost('account_number');
        $isPrimary = $this->request->getPost('is_primary') ? 1 : 0;
    
        $existingAccount = $employeeBankModel->where('employee_id', $employee->id)
                                            ->where('bank_id', $bankId)
                                            ->first();
    
        $data = [
            'employee_id' => $employee->id,
            'bank_id' => $bankId,
            'account_number' => $accountNumber,
            'is_primary' => $isPrimary,
            'status' => 'Active'
        ];
    
        if ($existingAccount) {
            if ($employeeBankModel->update($existingAccount['id'], $data)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Bank account updated successfully'
                    ]);
                }
                return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                    ->with('message', 'Bank account updated successfully');
            } else {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => false,
                        'error' => 'Failed to update bank account: ' . implode(', ', $employeeBankModel->errors())
                    ]);
                }
                return redirect()->back()->with('error', 'Failed to update bank account: ' . implode(', ', $employeeBankModel->errors()));
            }
        } else {
            if ($employeeBankModel->insert($data)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Bank account added successfully'
                    ]);
                }
                return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                    ->with('message', 'Bank account added successfully');
            } else {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => false,
                        'error' => 'Failed to add bank account: ' . implode(', ', $employeeBankModel->errors())
                    ]);
                }
                return redirect()->back()->with('error', 'Failed to add bank account: ' . implode(', ', $employeeBankModel->errors()));
            }
        }
    }
    public function addBenefit($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }

        $benefitTypes = $this->getBenefitTypes();

        helper('form');
        return $this->render($this->viewPrefix . '_add_benefit', [
            'employee' => $employee,
            'adminLink' => $this->adminLink,
            'benefitTypes' => $benefitTypes,
        ]);
    }

    public function saveBenefit($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();
    
        if (!$employee) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'error' => 'Invalid employee ID.']);
            }
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }
    
        $employeeBenefitModel = new \App\Models\EmployeeBenefitModel();
    
        $data = [
            'employee_id' => $employee->id,
            'benefit_type_id' => $this->request->getPost('benefit_type_id'),
            'effective_date' => $this->request->getPost('effective_date'),
            'end_date' => $this->request->getPost('end_date') ?: null,
            'status' => 'Active'
        ];
    
        if ($employeeBenefitModel->insert($data)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Benefit added successfully']);
            }
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('message', 'Benefit added successfully');
        }
    
        $errorMessage = 'Failed to add benefit: ' . implode(', ', $employeeBenefitModel->errors());
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'error' => $errorMessage]);
        }
        return redirect()->back()->with('error', $errorMessage);
    }

    public function assignVehicle($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }

        $availableVehicles = $this->getAvailableVehicles();

        helper('form');
        return $this->render($this->viewPrefix . '_assign_vehicle', [
            'employee' => $employee,
            'adminLink' => $this->adminLink,
            'availableVehicles' => $availableVehicles,
        ]);
    }

    public function saveVehicleAssignment($hash_id)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();
    
        if (!$employee) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'error' => 'Invalid employee ID.']);
            }
            return redirect()->back()->with('error', 'Invalid employee ID.');
        }
    
        $vehicleAssignmentModel = new \App\Models\VehicleAssignmentModel();
    
        $data = [
            'hash_id' => bin2hex(random_bytes(16)),
            'employee_id' => $employee->id,
            'vehicle_id' => $this->request->getPost('vehicle_id'),
            'assigned_date' => $this->request->getPost('assigned_date'),
            'status' => 'Active'
        ];
        
    
        try {
            if ($vehicleAssignmentModel->insert($data)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON(['success' => true, 'message' => 'Vehicle assigned successfully']);
                }
                return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                    ->with('message', 'Vehicle assigned successfully');
            } else {
                $errors = $vehicleAssignmentModel->errors();
                $errorMessage = !empty($errors) ? implode(', ', $errors) : 'Failed to assign vehicle';
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON(['success' => false, 'error' => $errorMessage]);
                }
                return redirect()->back()->with('error', $errorMessage);
            }
        } catch (\Exception $e) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'error' => $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function getBankAccounts($hashId)
    {
        log_message('info', '[GET_BANK_ACCOUNTS] Received request for hash ID: ' . $hashId);
        
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hashId)->first();
        
        if (!$employee) {
            log_message('error', '[GET_BANK_ACCOUNTS] Employee not found for hash ID: ' . $hashId);
            return $this->response->setJSON(['success' => false, 'message' => 'Employee not found']);
        }
        
        log_message('info', '[GET_BANK_ACCOUNTS] Found employee - ID: ' . $employee->id);
    
    
        $employeeBankModel = new \App\Models\EmployeeBankModel();
        
        $rawAccounts = $employeeBankModel->where('employee_id', $employee->id)->findAll();
        
        $bankAccounts = $employeeBankModel->getEmployeeBanksWithDetails($employee->id);
    
        return $this->response->setJSON($bankAccounts);
    }
    public function getBenefits($hashId)
    {
        log_message('info', '[GET_BENEFITS] Received request for hash ID: ' . $hashId);
        
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hashId)->first();
        
        if (!$employee) {
            log_message('error', '[GET_BENEFITS] Employee not found for hash ID: ' . $hashId);
            return $this->response->setJSON(['success' => false, 'message' => 'Employee not found']);
        }
        
        log_message('info', '[GET_BENEFITS] Found employee - ID: ' . $employee->id);
    
        $employeeBenefitModel = new \App\Models\EmployeeBenefitModel();
        $benefits = $employeeBenefitModel->getEmployeeBenefitsWithDetails($employee->id);
    
        return $this->response->setJSON($benefits);
    }

    public function getVehicleAssignments($hashId)
    {
        log_message('info', '[GET_VEHICLE_ASSIGNMENTS] Received request for hash ID: ' . $hashId);
        
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hashId)->first();
        
        if (!$employee) {
            log_message('error', '[GET_VEHICLE_ASSIGNMENTS] Employee not found for hash ID: ' . $hashId);
            return $this->response->setJSON(['success' => false, 'message' => 'Employee not found']);
        }
        
        log_message('info', '[GET_VEHICLE_ASSIGNMENTS] Found employee - ID: ' . $employee->id);
    
        $vehicleAssignmentModel = new \App\Models\VehicleAssignmentModel();
        $vehicles = $vehicleAssignmentModel->getEmployeeVehiclesWithDetails($employee->id);
    
        return $this->response->setJSON($vehicles);
    }


public function savePayrollSettings()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
    }

    $employeesModel = model($this->modelPrefix . 'EmployeesModel');
    $employeeId = $this->request->getPost('employee_id');
    
    if (!$employeeId) {
        return $this->response->setJSON(['success' => false, 'message' => 'Employee ID is required']);
    }

    $employee = $employeesModel->where('user_id', $employeeId)->first();    if (!$employee) {
        return $this->response->setJSON(['success' => false, 'message' => 'Employee not found']);
    }

    $data = [
        'basic_salary' => $this->request->getPost('basic_salary'),
        'labour_union_member' => $this->request->getPost('labour_union_member'),
        'provident_fund_plan_code' => $this->request->getPost('provident_fund_plan_code'),
        'pension_rule_code' => $this->request->getPost('pension_rule_code'),
        'provident_fund_bank_account' => $this->request->getPost('provident_fund_bank_account'),
    ];

    if ($employeesModel->update($employee->id, $data)) {
        return $this->response->setJSON(['success' => true, 'message' => 'Payroll settings saved successfully']);
    }

    return $this->response->setJSON(['success' => false, 'message' => 'Failed to save payroll settings', 'errors' => $employeesModel->errors()]);
}

public function removeBankAccount($accountId)
{
    $employeeBankModel = new \App\Models\EmployeeBankModel();
    $employeesModel = model($this->modelPrefix . 'EmployeesModel');
    
    $account = $employeeBankModel->find($accountId);
    
    if (!$account) {
        return redirect()->back()->with('error', 'Bank account not found');
    }
    
    $employee = $employeesModel->find($account['employee_id']);
    if ($employee === null) {
        return redirect()->back()->with('error', 'Employee not found');
    }
    
    try {
        if ($employeeBankModel->delete($accountId)) {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('message', 'Bank account removed successfully');
        } else {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('error', 'Failed to remove bank account');
        }
    } catch (\Exception $e) {
        return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('error', 'Error: ' . $e->getMessage());
    }
}

public function loadRemoveBenefitModal($benefitHashId)
{
    $employeeBenefitModel = new \App\Models\EmployeeBenefitModel();
    $benefit = $employeeBenefitModel->where('hash_id', $benefitHashId)->first();

    if (!$benefit) {
        return redirect()->back()->with('error', 'Benefit not found.');
    }

    helper('form');
    return $this->render($this->viewPrefix . '_remove_benefit_confirmation', [
        'benefitHashId' => $benefitHashId,
        'benefit' => $benefit,
        'adminLink' => $this->adminLink,
    ]);
}

public function removeBenefit($benefitHashId)
{
    $employeeBenefitModel = new \App\Models\EmployeeBenefitModel();
    $employeesModel = model($this->modelPrefix . 'EmployeesModel');
    
    $benefit = $employeeBenefitModel->where('hash_id', $benefitHashId)->first();
    
    if (!$benefit) {
        return redirect()->back()->with('error', 'Benefit not found');
    }
    
    $employee = $employeesModel->find($benefit['employee_id']);
    if ($employee === null) {
        return redirect()->back()->with('error', 'Employee not found');
    }
    
    try {
        if ($employeeBenefitModel->where('hash_id', $benefitHashId)->delete()) {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('message', 'Benefit removed successfully');
        } else {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('error', 'Failed to remove benefit');
        }
    } catch (\Exception $e) {
        return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('error', 'Error: ' . $e->getMessage());
    }
}
public function loadRemoveDeductionModal($deductionHashId)
{
    $employeeDeductionModel = new \App\Models\EmployeeDeductionModel();
    $deduction = $employeeDeductionModel->where('hash_id', $deductionHashId)->first();

    if (!$deduction) {
        return redirect()->back()->with('error', 'Deduction not found.');
    }

    helper('form');
    return $this->render($this->viewPrefix . '_remove_deduction_confirmation', [
        'deductionHashId' => $deductionHashId,
        'deduction' => $deduction,
        'adminLink' => $this->adminLink,
    ]);
}

public function removeDeduction($deductionHashId)
{
    $employeeDeductionModel = new \App\Models\EmployeeDeductionModel();
    $employeesModel = model($this->modelPrefix . 'EmployeesModel');
    
    $deduction = $employeeDeductionModel->where('hash_id', $deductionHashId)->first();
    
    if (!$deduction) {
        return redirect()->back()->with('error', 'Deduction not found');
    }
    
    $employee = $employeesModel->find($deduction['employee_id']);
    if ($employee === null) {
        return redirect()->back()->with('error', 'Employee not found');
    }
    
    try {
        if ($employeeDeductionModel->where('hash_id', $deductionHashId)->delete()) {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('message', 'Deduction removed successfully');
        } else {
            return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('error', 'Failed to remove deduction');
        }
    } catch (\Exception $e) {
        return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('error', 'Error: ' . $e->getMessage());
    }
}
public function returnVehicle($assignmentHashId)
{


    $vehicleAssignmentModel = new \App\Models\VehicleAssignmentModel();
    $input = json_decode($this->request->getBody(), true);
    
    $data = [
        'return_date' => $input['return_date'] ?? date('Y-m-d'),
        'status' => 'Returned'
    ];

    if ($vehicleAssignmentModel->where('hash_id', $assignmentHashId)->set($data)->update()) {
        return $this->response->setJSON(['success' => true, 'message' => 'Vehicle returned successfully']);
    }

    return $this->response->setJSON(['success' => false, 'message' => 'Failed to return vehicle']);
}

public function addDeduction($hash_id)
{
    $employeesModel = model($this->modelPrefix . 'EmployeesModel');
    $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();

    if (!$employee) {
        return redirect()->back()->with('error', 'Invalid employee ID.');
    }

    $deductionTypes = $this->getDeductionTypes();

    helper('form');
    return $this->render($this->viewPrefix . '_add_deduction', [
        'employee' => $employee,
        'adminLink' => $this->adminLink,
        'deductionTypes' => $deductionTypes,
    ]);
}

private function getDeductionTypes()
{
    $deductionTypesModel = model('App\Modules\Payroll\Models\DeductionTypesModel');
    return $deductionTypesModel->where('status', 'Active')->findAll();
}

public function saveDeduction($hash_id)
{
    $employeesModel = model($this->modelPrefix . 'EmployeesModel');
    $employee = $employeesModel->where('employees.hash_id', $hash_id)->first();

    if (!$employee) {
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'error' => 'Invalid employee ID.']);
        }
        return redirect()->back()->with('error', 'Invalid employee ID.');
    }

    $employeeDeductionModel = new \App\Models\EmployeeDeductionModel();

    $data = [
        'employee_id' => $employee->id,
        'deduction_type_id' => $this->request->getPost('deduction_type_id'),
        'amount' => $this->request->getPost('amount'),
        'effective_date' => $this->request->getPost('effective_date'),
        'end_date' => $this->request->getPost('end_date') ?: null,
        'status' => 'Active'
    ];

    if ($employeeDeductionModel->insert($data)) {
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'message' => 'Deduction added successfully']);
        }
        return redirect()->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('message', 'Deduction added successfully');
    }

    $errorMessage = 'Failed to add deduction: ' . implode(', ', $employeeDeductionModel->errors());
    if ($this->request->isAJAX()) {
        return $this->response->setJSON(['success' => false, 'error' => $errorMessage]);
    }
    return redirect()->back()->with('error', $errorMessage);
}



public function getDeductions($hashId)
{
    log_message('info', '[GET_DEDUCTIONS] Received request for hash ID: ' . $hashId);
    
    try {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee = $employeesModel->where('employees.hash_id', $hashId)->first();
        
        if (!$employee) {
            log_message('error', '[GET_DEDUCTIONS] Employee not found for hash ID: ' . $hashId);
            return $this->response->setJSON(['success' => false, 'message' => 'Employee not found']);
        }
        
        log_message('info', '[GET_DEDUCTIONS] Found employee - ID: ' . $employee->id);

        $employeeDeductionModel = new \App\Models\EmployeeDeductionModel();
        $deductions = $employeeDeductionModel->getEmployeeDeductionsWithDetails($employee->id);
        
        log_message('info', '[GET_DEDUCTIONS] Retrieved ' . count($deductions) . ' deductions');
        
        return $this->response->setJSON($deductions);
    } catch (\Exception $e) {
        log_message('error', '[GET_DEDUCTIONS] Exception: ' . $e->getMessage());
        log_message('error', '[GET_DEDUCTIONS] Stack trace: ' . $e->getTraceAsString());
        return $this->response->setJSON(['success' => false, 'message' => 'Error loading deductions: ' . $e->getMessage()]);
    }
}
public function loadRemoveBankAccountModal($accountId)
{    
    
    log_message('debug', 'Deduction found: ' . ($accountId ? 'yes' : 'no'));

    return $this->render($this->viewPrefix . '_remove_bank_account_confirmation', [
        'accountId' => $accountId,
        'adminLink' => $this->adminLink,
    ]);
}

/**
 * Get payroll settings for an employee
 */
public function getPayrollSettings($hashId)
{
    // Prevent caching
    $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    $this->response->setHeader('Pragma', 'no-cache');
    
    // Log the received hash ID
    log_message('info', '[PAYROLL_SETTINGS] Received request for hash ID: ' . $hashId);
    
    try {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        // Use where() to find by hash_id instead of find() which expects numeric ID
        $employee = $employeesModel->where('employees.hash_id', $hashId)->first();
        
        if (!$employee) {
            log_message('error', '[PAYROLL_SETTINGS] Employee not found for hash ID: ' . $hashId);
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Employee not found'
            ]);
        }

        log_message('info', '[PAYROLL_SETTINGS] Found employee - ID: ' . $employee->id . ', Hash: ' . $employee->hash_id);

        // Get employee payroll settings
        $payrollSettings = [
            'basic_salary' => $employee->basic_salary,
            'labour_union_member' => $employee->labour_union_member,
            'provident_fund_plan_code' => $employee->provident_fund_plan_code,
            'pension_rule_code' => $employee->pension_rule_code,
            'provident_fund_bank_account' => $employee->provident_fund_bank_account
        ];
        
        return $this->response->setJSON([
            'success' => true,
            'employee' => $payrollSettings
        ]);
        
    } catch (\Exception $e) {
        log_message('error', '[PAYROLL_SETTINGS] Error loading payroll settings: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error loading payroll settings: ' . $e->getMessage()
        ]);
    }
}

/**
 * Get employee data by hash ID for AJAX requests
 */
public function getEmployeeByHashId($hashId)
{
    log_message('info', '[GET_EMPLOYEE_BY_HASH] Received request for hash ID: ' . $hashId);
    
    $employeesModel = model($this->modelPrefix . 'EmployeesModel');
    $employee = $employeesModel->where('employees.hash_id', $hashId)->first();
    
    if (!$employee) {
        log_message('error', '[GET_EMPLOYEE_BY_HASH] Employee not found for hash ID: ' . $hashId);
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Employee not found'
        ]);
    }
    
    log_message('info', '[GET_EMPLOYEE_BY_HASH] Found employee - ID: ' . $employee->id . ', Name: ' . ($employee->first_name ?? 'N/A') . ' ' . ($employee->father_name ?? 'N/A'));
    
    return $this->response->setJSON([
        'success' => true,
        'employee' => [
            'id' => $employee->id,
            'hash_id' => $employee->hash_id,
            'first_name' => $employee->first_name,
            'father_name' => $employee->father_name,
            'employee_code' => $employee->employee_code
        ]
    ]);
}

}
