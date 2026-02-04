<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Hr\Entities\Personnel;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Hr\Models\JobsModel;
use App\Modules\Hr\Models\PositionsModel;

class PersonnelController extends AdminController
{
    protected $personnelsFilter;
    protected $personnelsModel;
    protected $adminLink;
    protected $positionsModel;
    protected $personnel;
    protected $userModel;
    protected $employeesModel;
    protected $departmentsModel;
    protected $departmentModel;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Hr\Views\\';
    protected $modelPrefix = 'App\Modules\Hr\Models\\';

    /**
     * Initialize the controller
     * Sets up models and dependencies
     * 
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @param LoggerInterface $logger
     * @return void
     */
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        $this->personnelRequestsModel = model($this->modelPrefix . 'PersonnelsModel');
        $this->personnelsFilter = model($this->modelPrefix . 'PersonnelsFilter');
        $this->adminLink   = site_url(ADMIN_AREA . '/hr/personnels/');
        $this->departmentsModel = new DepartmentsModel();
        $this->personnel = new Personnel();
        $this->userModel = new UserModel();
        $this->personnelsModel =  model($this->modelPrefix . 'PersonnelsModel'); 
        $this->departmentModel = new DepartmentsModel();
        $this->positionsModel = new PositionsModel();
        $this->employeesModel  =  new EmployeesModel();

    }

    /**
     * Display a list of personnel requests
     * Filters requests for the current user and adds department names
     * 
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function list()
    {
        if (! auth()->user()->can('personnels.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // Log the current user ID for debugging
        $userId = auth()->id();
        log_message('debug', 'List: Current User ID: ' . ($userId ?? 'null'));

        // Apply any additional filters from GET parameters
        $this->personnelsFilter->filter($this->request->getGet('filters'));

        // Get filtered personnel requests for the current user
        $personnelRequests = $this->personnelRequestsModel->filterByUser($userId, $this->personnelsFilter);

        // Log the number of requests retrieved
        log_message('debug', 'List: Personnel Requests Count: ' . count($personnelRequests));

        // Get unique department IDs from personnel requests
        $departmentIds = array_unique(array_filter(array_column($personnelRequests, 'department_id')));

        // Fetch departments for the IDs
        $departments = $departmentIds ? $this->departmentsModel->getDepartmentByIdFindAll($departmentIds) : [];
        // Create a map of department ID to title
        $departmentsById = [];
        foreach ($departments as $department) {
            $departmentsById[$department->id] = $department->title ?? 'N/B';
        }

        // Add department names to each personnel request
        foreach ($personnelRequests as &$request) {
            $request->department_name = $departmentsById[$request->department_id] ?? 'N/B';
        }

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . 'personnels/_table'
            : $this->viewPrefix . 'personnels/list';

        $data = [
            'headers' => [
                'id' => lang('Hr.id'),
                'title' => lang('Hr.title'),
                'excerpt' => lang('Hr.excerpt'),
                'category' => lang('Hr.category'),
                'updated_at' => lang('Hr.updated'),
            ],
            'showSelectAll' => true,
            'personnels' => $personnelRequests,
            'pager' => $this->personnelsFilter->pager,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view,$data);
    }

    /**
     * Display form to create a new personnel request
     * Fetches department and requester details for pre-population
     * 
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function create()
    {
        if (! auth()->user()->can('personnels.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $positions = $this->positionsModel->getActivePositions();

        // Fetch department and requester details
        $userId = auth()->user()->id ?? null;
        log_message('debug', 'Create: User ID: ' . ($userId ?? 'null'));

        $departmentName = 'N/A';
        $requesterName = 'Unknown';

        if ($userId) {
            $employee = $this->employeesModel->getEmployeeByUserId($userId);
            
            log_message('debug', 'Create: Employee: ' . print_r($employee, true));

            if ($employee && $employee->department_id) {
                $department = $this->departmentModel->find($employee->department_id);
                log_message('debug', 'Create: Department: ' . print_r($department, true));
                $departmentName = $department->title ?? 'N/A';
                $requesterName = ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '');
            } else {
                // Fallback to users table
                $user = $this->userModel->find($userId);
                log_message('debug', 'Create: User: ' . print_r($user, true));
                if ($user) {
                    $requesterName = ($user->first_name ?? '') . ' ' . ($user->last_name ?? '');
                }
            }
        }

        $this->getHugeRTE();
        helper('form');

        $view = $this->viewPrefix . 'personnels/form';
        $data = [
            'personnel' => $personnel,
            'adminLink'        => $this->adminLink,
            'departmentName'   => $departmentName,
            'requesterName'    => $requesterName,
            'positions'        => $positions,
        ];

        return $this->render($view,$data);
    }

    /**
     * Display form to edit an existing personnel request
     * Checks authorization and restricts editing based on request status
     * 
     * @param string $hashId The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit($hashId)
    {

        /** check if it's the current user
        *$itsMe = (auth()->user()->can('me.edit') || auth()->user()->can('me.security')) && auth()->id() === $userId;
        * check if the user should be granted access
        * if (! auth()->user()->can('users.edit') && ! $itsMe) {
        *   return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        *}
        **/

        if (! auth()->user()->can('personnels.edit')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $positions = $this->positionsModel->getActivePositions();

        $personnel = $this->personnelsModel->getPersonnalByhashId($hashId);

        $restrictedStatuses = ['approved', 'rejected', 'ceo_pending', 'hr_pending'];
        // Check if the current request has a restricted status
        if (in_array($personnel->request_status, $restrictedStatuses)) {
            // Only allow superadmin to edit
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }

        if ($personnel === null) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.personnel')]));
        }

    

        // Fetch department and requester details
        $userId = auth()->user()->id ?? null;
        log_message('debug', 'Edit: User ID: ' . ($userId ?? 'null'));

        // Prioritize stored values if they exist
        $departmentName = $personnel->department_name ?? 'N/A';
        $requesterName = $personnel->requester_name ?? 'Unknown';

        if ($userId && ($personnel->department_name === null || $personnel->requester_name === null)) {
            $employee = $this->employeesModel->getEmployeeByUserId($userId);
            log_message('debug', 'Edit: Employee: ' . print_r($employee, true));

            if ($employee && $employee->department_id) {
                $department = $this->departmentModel->find($employee->department_id);
                log_message('debug', 'Edit: Department: ' . print_r($department, true));
                $departmentName = $department->title ?? 'N/A';
                $requesterName = ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '');
            } else {
                // Fallback to users table
                $user = $this->userModel->find($userId);
                log_message('debug', 'Edit: User: ' . print_r($user, true));
                if ($user) {
                    $requesterName = ($user->first_name ?? '') . ' ' . ($user->last_name ?? '');
                }
            }
        }

        $this->getHugeRTE();
        helper('form');
        $view =  $this->viewPrefix . 'personnels/form';
        $data = [
            'positions' => $positions,
            'personnel' => $personnel,
            'adminLink'        => $this->adminLink,
            'departmentName'   => $departmentName,
            'requesterName'    => $requesterName,
        ];
        
        return $this->render($view,$data);
    }

    /**
     * Save a personnel request (create or update)
     * Handles validation, data processing, and generates request number
     * 
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function save()
    {
        $personnelId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($personnelId ?: 'new');

        if (! auth()->user()->can('personnels.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }


        $personnel = $personnelId !== null
            ? $this->personnelsModel->find($personnelId)
            : new Personnel();

        if ($personnel === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.personnel')]));
        }

        // Fetch employee and department details
        $userId = auth()->user()->id ?? null;
        log_message('debug', 'Save: User ID: ' . ($userId ?? 'null'));

        $departmentId = null;
        $departmentName = 'N/A';
        $requesterName = 'Unknown';

        if ($userId) {
            $employee = $this->employeesModel->getEmployeeByUserId($userId);
            log_message('debug', 'Save: Employee: ' . print_r($employee, true));

            if ($employee && $employee->department_id) {
                $department = $this->departmentModel->find($employee->department_id);
                log_message('debug', 'Save: Department: ' . print_r($department, true));
                $departmentId = $employee->department_id;
                $departmentName = $department->title ?? 'N/A';
                $requesterName = ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '');
            } else {
                $user = $this->userModel->find($userId);
                log_message('debug', 'Save: User: ' . print_r($user, true));
                if ($user) {
                    $requesterName = ($user->first_name ?? '') . ' ' . ($user->last_name ?? '');
                }
            }
        }

        // Prepare post data
        $postData = $this->request->getPost();
        log_message('debug', 'Post Data: ' . print_r($postData, true));

        // Handle required_skills
        if (isset($postData['required_skills']) && is_array($postData['required_skills'])) {
            $skills = array_filter($postData['required_skills'], fn($skill) => trim($skill) !== '');
            $postData['required_skills'] = implode(',', $skills); // Serialize to string
        } else {
            $postData['required_skills'] = '';
        }

        // Handle categories
        if (isset($postData['categories']) && is_array($postData['categories'])) {
            $categories = array_filter($postData['categories'], fn($category) => trim($category) !== '');
            $postData['category'] = implode(',', $categories); // Serialize to string for the 'category' column
        } else {
            $postData['category'] = '';
        }

        // Set the post values and additional fields
        $personnel->fill($postData);
        $personnel->department_id = $departmentId;
        $personnel->department_name = $departmentName;
        $personnel->requester_name = $requesterName;
        $personnel->requested_by = $userId;

        if (empty($personnel->hash_id)) {
            $personnel->created_by = $userId;
            $personnel->hash_id = $this->generateUniqueHashId();
        } else {
            $personnel->updated_by = $userId;
        }

        // Log data before saving
        log_message('debug', 'Data to Save: ' . print_r($personnel->toArray(), true));

        // Validation
        $validation = Services::validation();
        $validation->setRules(array_merge($this->personnelsModel->validationRules, $personnel->validationRules('meta')));

        if (!$validation->run($personnel->toArray())) {
            log_message('error', 'Validation Errors: ' . print_r($validation->getErrors(), true));
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        // Save with error handling
        try {
            if ($personnel->hasChanged('department_id') ||
                $personnel->hasChanged('request_description') ||
                $personnel->hasChanged('position_title') ||
                $personnel->hasChanged('number_of_positions') ||
                $personnel->hasChanged('request_type') ||
                $personnel->hasChanged('expected_start_date') ||
                $personnel->hasChanged('budget_amount') ||
                $personnel->hasChanged('position_type') ||
                $personnel->hasChanged('priority_level') ||
                $personnel->hasChanged('required_skills') ||
                $personnel->hasChanged('category') ||
                $personnel->hasChanged('requested_by') ||
                $personnel->hasChanged('reason') ||
                $personnel->hasChanged('notes') ||
                $personnel->hasChanged('summary') ||
                $personnel->hasChanged('requester_name')
            ) {
                $this->personnelsModel->save($personnel);
            }
         // Generate request_number for new requests
            if (empty($personnelId)) {
                $insertedId = $this->personnelsModel->getInsertID();
                $currentYear = date('Y');
                $randomNumber = random_int(500, 999); // Random number between 500 and 999
                $requestNumber = sprintf('PR-%s-%03d', $currentYear, $randomNumber + $insertedId);
                
                // Ensure uniqueness by checking existing request_number
                $existing = $this->personnelsModel->getPersonnelsByRequestNumber($requestNumber);
                $attempts = 0;
                $maxAttempts = 10;
                while ($existing && $attempts < $maxAttempts) {
                    $randomNumber = random_int(500, 999);
                    $requestNumber = sprintf('PR-%s-%03d', $currentYear, $randomNumber + $insertedId);
                    $existing = $this->personnelsModel->getPersonnelsByRequestNumber($requestNumber);
                    $attempts++;
                }

                if ($existing) {
                    log_message('error', 'Failed to generate unique request_number after ' . $maxAttempts . ' attempts.');
                    $this->personnelsModel->db->transRollback();
                    return redirect()->to($currentUrl)->withInput()->with('error', 'Failed to generate unique request number.');
                }

                // Update the record with the request_number
                $this->personnelsModel->update($insertedId, ['request_number' => $requestNumber]);
                $personnel->id = $insertedId;
                $personnel->request_number = $requestNumber;
            }

            $this->personnelsModel->db->transComplete();

            if ($this->personnelsModel->db->transStatus() === false) {
                log_message('error', 'Transaction failed for personnel request save.');
                return redirect()->to($currentUrl)->withInput()->with('error', 'Failed to save personnel request.');
            }

            $personnel->syncMeta($this->request->getPost('meta') ?? []);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            log_message('error', 'Database Error: ' . $e->getMessage());
            log_message('error', 'Failed Query: ' . $this->personnelsModel->db->getLastQuery());
            return redirect()->to($currentUrl)->withInput()->with('error', 'Database error occurred while saving: ' . $e->getMessage());
        }

        return redirect()->to($this->adminLink . 'edit/' . $personnel->hash_id)->with('message', lang('Bonfire.resourceSaved', [lang('Hr.personnel')]));
    }

    /**
     * Display details of a specific personnel request
     * 
     * @param string $hashId The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show($hashId)
    {
        if (! $hashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing personnel identifier.');
        }

        $personnel = $this->personnelsModel->getPersonnalByhashId($hashId);

        if (! $personnel) {
            log_message('error', "No personnel found: '{$hashId}'");
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }


        // Fetch the department for the specific personnel request
        $department = $personnel->department_id 
            ? $this->departmentsModel->find($personnel->department_id)
            : null;

        // Add department name to the personnel request
        $personnel->department_name = $department ? $department->title : 'N/B';

        $view = $this->viewPrefix . 'personnels/show';

        $data = [
            'personnel' => $personnel,
            'adminLink'        => $this->adminLink,
        ];

        return $this->render($view,$data);
    }

    /**
     * Approve a personnel request by CEO
     * Updates status and can create job entries
     * 
     * @param string $hashId The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function approve($hashId)
    {
        $personnel = $this->personnelsModel->getPersonnalByhashId($hashId);

        if (! $personnel) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $comment = $this->request->getPost('ceo_comments');
        $now = date('Y-m-d');
        
        // Update personnel request status
        $this->personnelsModel->update($personnel->id, [
            'request_status' => 'approved',
            'ceo_comments' => $comment,
            'action_by' => auth()->user()->id,
            'ceo_reviewed_at' => $now
        ]);

        // Create new job entry
        /* $jobModel = new JobsModel();
            $hash_id = $this->generateUniqueHashId();
            $userRequested = $personnel->requested_by;
            $jobData = [
                'hash_id' => $hash_id,
                'title' => $personnel->position_title,
                'position_type' => $personnel->position_type,
                'number_of_positions' => $personnel->number_of_positions,
                'required_skills' => $personnel->required_skills,
                'status' => 'draft',
                'requested_by' => $userRequested,
                'is_active' => 1
            ];

            try {
                $jobModel->insert($jobData);
            } catch (\Exception $e) {
                return redirect()->to($this->adminLink)->with('error', 'Failed to create job: ' . $e->getMessage());
            }*/

        return redirect()->to($this->adminLink . 'show/' . $personnel->hash_id)
            ->with('message', lang('Hr.successfullApproved'));
    }

    /**
     * Reject a personnel request by CEO
     * 
     * @param string $hashId The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function rejected($hashId)
    {
        $personnel = $this->personnelsModel->getPersonnalByhashId($hashId);

        if (! $personnel) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        function getauthid(){

        }

        $comment = $this->request->getPost('ceo_comments');
        $now = date('Y-m-d');

        $personnel->request_status = 'rejected';
        $personnel->ceo_comments = $comment;
        $personnel->action_by = auth()->user()->id;
        $personnel->ceo_reviewed_at = $now;
        $this->personnelsModel->save($personnel);

        return redirect()->to($this->adminLink . 'show/' . $personnel->hash_id)->with('message', lang('Hr.successfullRejected', [$personnel->title]));
    }

    /**
     * Return a personnel request back to draft status
     * 
     * @param string $hashId The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function backToDraft($hashId)
    {
        $personnel = $this->personnelsModel->getPersonnalByhashId($hashId);

        if (! $personnel) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $comment = $this->request->getPost('hr_comments');
        $now = date('Y-m-d');

        $personnel->request_status = 'draft';
        $personnel->hr_comments = $comment;
        $personnel->action_by = auth()->user()->id;
        $personnel->hr_reviewed_at = $now;
        $this->personnelsModel->save($personnel);

        return redirect()->to($this->adminLink)->with('message', lang('Hr.successfullConvertedToDraft', [$personnel->title]));
    }

    /**
     * Display form for CEO to reject a personnel request
     * 
     * @param string $hash_id The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
     public function rejectedCeoForm($hash_id)
    {
        if (! auth()->user()->can('personnels.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $personnels = $this->personnelsModel->getPersonnalByhashId($hash_id);

        if (! $personnels) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
        }

        helper('form');

        $view = $this->viewPrefix . 'personnels/_reject';

        $data = [
            'personnel' => $personnels,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view,$data);
    }
    
    /**
     * Delete a single personnel request
     * 
     * @param int $personnelId The ID of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $personnelId)
    {
        if (! auth()->user()->can('personnels.delete')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $personnel = $this->personnelsModel->find($personnelId);

        if ($personnel === null) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.personnel')]));
        }

        if (! $this->personnelsModel->delete($personnel->id)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.personnel')]));
    }

    /**
     * Delete multiple personnel requests in batch
     * 
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function deleteBatch()
    {
        if (! auth()->user()->can('personnels.delete')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourcesNotSelected', [lang('Hr.personnels')]));
        }
        $ids = array_keys($ids);


        if (! $this->personnelsModel->delete($ids)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.personnels')]));
    }

    /**
     * Validate a specific field
     * Used for AJAX validation
     * 
     * @param string $fieldName The name of the field to validate
     * @return string Validation error message (empty string if valid)
     */
    public function validateField(string $fieldName): string
    {
        $validation = Services::validation();
        $validation->setRules($this->personnelsModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    /**
     * Request HR approval for a personnel request
     * 
     * @param string $hashId The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function requestApproval($hashId)
    {
        $personnel = $this->personnelsModel->getPersonnalByhashId($hashId);

        if (! $personnel) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $personnel->request_status = 'hr_pending';
        $personnel->action_by = auth()->user()->id;
        $this->personnelsModel->save($personnel);

        return redirect()->to($this->adminLink . 'show/' . $personnel->hash_id)->with('message', lang('Hr.successfullRequested'));
    }

    /**
     * Request CEO approval for a personnel request
     * 
     * @param string $hashId The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function requestCeoApproval($hashId)
    {
        $personnel = $this->personnelsModel->getPersonnalByhashId($hashId);

        if (! $personnel) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $personnel->request_status = 'ceo_pending';
        $personnel->action_by = auth()->user()->id;

        $this->personnelsModel->save($personnel);

        return redirect()->to($this->adminLink . 'show/' . $personnel->hash_id)->with('message', lang('Hr.successfullRequested'));
    }

    /**
     * Display form to request HR approval
     * 
     * @param string $hash_id The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
     public function requestForm($hash_id)
    {
        if (! auth()->user()->can('personnels.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $personnels = $this->personnelsModel->getPersonnalByhashId($hash_id);

        if (! $personnels) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
        }

        helper('form');

        $view = $this->viewPrefix . 'personnels/_request_approval';

        $data = [
            'personnel' => $personnels,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view,$data);
    }

    /**
     * Display form to request CEO approval
     * 
     * @param string $hash_id The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
     public function requestCeoForm($hash_id)
    {
        if (! auth()->user()->can('personnels.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $personnels = $this->personnelsModel->getPersonnalByhashId($hash_id);

        if (! $personnels) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
        }

        helper('form');

        $view = $this->viewPrefix . 'personnels/_request_approval_ceo';
        $data =  [
            'personnel' => $personnels,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view,$data);
    }

    /**
     * Display form for HR to reject a personnel request
     * 
     * @param string $hash_id The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
     public function rejectedHrForm($hash_id)
    {
        if (! auth()->user()->can('personnels.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $personnels = $this->personnelsModel->getPersonnalByhashId($hash_id);

        if (! $personnels) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
        }

        helper('form');

        $view = $this->viewPrefix . 'personnels/_reject_hr';
        $data = [
            'personnel' => $personnels,
            'adminLink' => $this->adminLink
        ];

        return $this->render($view,$data);
    }

    /**
     * Display form to return a request back to draft
     * 
     * @param string $hash_id The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
     public function backToDraftForm($hash_id)
    {
        if (! auth()->user()->can('personnels.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }
        $personnels = $this->personnelsModel->getPersonnalByhashId($hash_id);

        if (! $personnels) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
        }

        helper('form');

        $view = $this->viewPrefix . 'personnels/_back_to_draft';
        $data = [
            'personnel' => $personnels,
            'adminLink' => $this->adminLink
        ];
        return $this->render($view,$data);
    }

    /**
     * Display form for CEO to approve a personnel request
     * 
     * @param string $hash_id The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
     public function approvalFormCeo($hash_id)
    {
        if (! auth()->user()->can('personnels.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $personnels = $this->personnelsModel->getPersonnalByhashId($hash_id);

        if (! $personnels) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
        }

        helper('form');

        $view = $this->viewPrefix . 'personnels/_approval';

        $data = [
            'personnel' => $personnels,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view,$data);
    }

    /**
     * Reject a personnel request by HR
     * Note: There's a typo in the parameter name ($hashId should be $hashId)
     * 
     * @param string $hashId The hash identifier of the personnel request
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function rejectedByHR($hashId)
    {
        $personnel = $this->personnelsModel->getPersonnalByhashId($hash_id);

        if (! $personnel) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $comment = $this->request->getPost('hr_comments');
        $now = date('Y-m-d');

        $personnel->request_status = 'hr_rejected';
        $personnel->hr_comments = $comment;
        $personnel->action_by = auth()->user()->id;
        $personnel->hr_reviewed_at = $now;
        $this->personnelsModel->save($personnel);

        return redirect()->to($this->adminLink . 'show/' . $personnel->hash_id)->with('message', lang('Hr.successfullRejected'));
    }

    /**
     * Load the Huge Rich Text Editor (RTE) resources
     * Adds necessary scripts for the rich text editor
     * 
     * @return void
     */
    private function getHugeRTE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src'            => 'https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Hr\Views\personnels\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url'    => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Generate a unique hash ID for personnel requests
     * 
     * @return string Unique hash identifier
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);
        return $hashId;
    }
}
