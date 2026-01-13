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
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Hr\Views\\';
    protected $modelPrefix = 'App\Modules\Hr\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->personnelsFilter = model($this->modelPrefix . 'PersonnelsFilter');
        $this->adminLink   = site_url(ADMIN_AREA . '/hr/personnels/');
    }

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

        // Instantiate the PersonnelsModel
        $personnelRequestsModel = model($this->modelPrefix . 'PersonnelsModel');

        // Get filtered personnel requests for the current user
        $personnelRequests = $personnelRequestsModel->filterByUser($userId, $this->personnelsFilter);

        // Log the number of requests retrieved
        log_message('debug', 'List: Personnel Requests Count: ' . count($personnelRequests));

        // Instantiate the DepartmentsModel
        $departmentsModel = new DepartmentsModel();

        // Get unique department IDs from personnel requests
        $departmentIds = array_unique(array_filter(array_column($personnelRequests, 'department_id')));

        // Fetch departments for the IDs
        $departments = $departmentIds ? $departmentsModel->whereIn('id', $departmentIds)->findAll() : [];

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

        return $this->render($view, [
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
        ]);
    }

    public function create()
    {
        if (! auth()->user()->can('personnels.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $employeesModel = new EmployeesModel();
        $departmentModel = new DepartmentsModel();
        $personnel = new Personnel();
        $positionsModel = new PositionsModel();
        $positions = $positionsModel->getActivePositions();

        // Fetch department and requester details
        $userId = auth()->user()->id ?? null;
        log_message('debug', 'Create: User ID: ' . ($userId ?? 'null'));

        $departmentName = 'N/A';
        $requesterName = 'Unknown';

        if ($userId) {
            $employee = $employeesModel->where('user_id', $userId)->first();
            log_message('debug', 'Create: Employee: ' . print_r($employee, true));

            if ($employee && $employee->department_id) {
                $department = $departmentModel->find($employee->department_id);
                log_message('debug', 'Create: Department: ' . print_r($department, true));
                $departmentName = $department->title ?? 'N/A';
                $requesterName = ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '');
            } else {
                // Fallback to users table
                $userModel = new UserModel();
                $user = $userModel->find($userId);
                log_message('debug', 'Create: User: ' . print_r($user, true));
                if ($user) {
                    $requesterName = ($user->first_name ?? '') . ' ' . ($user->last_name ?? '');
                }
            }
        }

        $this->getHugeRTE();
        helper('form');

        return $this->render($this->viewPrefix . 'personnels/form', [
            'personnel' => $personnel,
            'adminLink'        => $this->adminLink,
            'departmentName'   => $departmentName,
            'requesterName'    => $requesterName,
            'positions'        => $positions,
        ]);
    }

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

        


        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $employeesModel = new EmployeesModel();
        $departmentModel = new DepartmentsModel();
        $positionsModel = new PositionsModel();
        $positions = $positionsModel->getActivePositions();

        $personnel = $personnelsModel->where('hash_id', $hashId)->first();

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
            $employee = $employeesModel->where('user_id', $userId)->first();
            log_message('debug', 'Edit: Employee: ' . print_r($employee, true));

            if ($employee && $employee->department_id) {
                $department = $departmentModel->find($employee->department_id);
                log_message('debug', 'Edit: Department: ' . print_r($department, true));
                $departmentName = $department->title ?? 'N/A';
                $requesterName = ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '');
            } else {
                // Fallback to users table
                $userModel = new UserModel();
                $user = $userModel->find($userId);
                log_message('debug', 'Edit: User: ' . print_r($user, true));
                if ($user) {
                    $requesterName = ($user->first_name ?? '') . ' ' . ($user->last_name ?? '');
                }
            }
        }

        $this->getHugeRTE();
        helper('form');

        return $this->render($this->viewPrefix . 'personnels/form', [
            'positions' => $positions,
            'personnel' => $personnel,
            'adminLink'        => $this->adminLink,
            'departmentName'   => $departmentName,
            'requesterName'    => $requesterName,
        ]);
    }

  

public function save()
    {
        $personnelId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($personnelId ?: 'new');

        if (! auth()->user()->can('personnels.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $employeesModel = new EmployeesModel();
        $departmentModel = new DepartmentsModel();

        $personnel = $personnelId !== null
            ? $personnelsModel->find($personnelId)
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
            $employee = $employeesModel->where('user_id', $userId)->first();
            log_message('debug', 'Save: Employee: ' . print_r($employee, true));

            if ($employee && $employee->department_id) {
                $department = $departmentModel->find($employee->department_id);
                log_message('debug', 'Save: Department: ' . print_r($department, true));
                $departmentId = $employee->department_id;
                $departmentName = $department->title ?? 'N/A';
                $requesterName = ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '');
            } else {
                $userModel = new UserModel();
                $user = $userModel->find($userId);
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
        $validation->setRules(array_merge($personnelsModel->validationRules, $personnel->validationRules('meta')));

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
                $personnelsModel->save($personnel);
            }
         // Generate request_number for new requests
            if (empty($personnelId)) {
                $insertedId = $personnelsModel->getInsertID();
                $currentYear = date('Y');
                $randomNumber = random_int(500, 999); // Random number between 500 and 999
                $requestNumber = sprintf('PR-%s-%03d', $currentYear, $randomNumber + $insertedId);
                
                // Ensure uniqueness by checking existing request_number
                $existing = $personnelsModel->where('request_number', $requestNumber)->first();
                $attempts = 0;
                $maxAttempts = 10;
                while ($existing && $attempts < $maxAttempts) {
                    $randomNumber = random_int(500, 999);
                    $requestNumber = sprintf('PR-%s-%03d', $currentYear, $randomNumber + $insertedId);
                    $existing = $personnelsModel->where('request_number', $requestNumber)->first();
                    $attempts++;
                }

                if ($existing) {
                    log_message('error', 'Failed to generate unique request_number after ' . $maxAttempts . ' attempts.');
                    $personnelsModel->db->transRollback();
                    return redirect()->to($currentUrl)->withInput()->with('error', 'Failed to generate unique request number.');
                }

                // Update the record with the request_number
                $personnelsModel->update($insertedId, ['request_number' => $requestNumber]);
                $personnel->id = $insertedId;
                $personnel->request_number = $requestNumber;
            }

            $personnelsModel->db->transComplete();

            if ($personnelsModel->db->transStatus() === false) {
                log_message('error', 'Transaction failed for personnel request save.');
                return redirect()->to($currentUrl)->withInput()->with('error', 'Failed to save personnel request.');
            }

            $personnel->syncMeta($this->request->getPost('meta') ?? []);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            log_message('error', 'Database Error: ' . $e->getMessage());
            log_message('error', 'Failed Query: ' . $personnelsModel->db->getLastQuery());
            return redirect()->to($currentUrl)->withInput()->with('error', 'Database error occurred while saving: ' . $e->getMessage());
        }

        return redirect()->to($this->adminLink . 'edit/' . $personnel->hash_id)->with('message', lang('Bonfire.resourceSaved', [lang('Hr.personnel')]));
    }



public function show($hashId)
{
    if (! $hashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing personnel identifier.');
    }

    $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
    $personnel = $personnelsModel->where('hash_id', $hashId)->first();

    if (! $personnel) {
        log_message('error', "No personnel found: '{$hashId}'");
        return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
    }

    // Instantiate the DepartmentsModel
    $departmentsModel = new DepartmentsModel();

    // Fetch the department for the specific personnel request
    $department = $personnel->department_id 
        ? $departmentsModel->find($personnel->department_id)
        : null;

    // Add department name to the personnel request
    $personnel->department_name = $department ? $department->title : 'N/B';

    return $this->render($this->viewPrefix . 'personnels/show', [
        'personnel' => $personnel,
        'adminLink'        => $this->adminLink,
    ]);
}

public function approve($hashId)
{
    $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
    $personnel = $personnelsModel->where('hash_id', $hashId)->first();

    if (! $personnel) {
        return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
    }

    $comment = $this->request->getPost('ceo_comments');
    $now = date('Y-m-d');
    
    // Update personnel request status
    $personnelsModel->update($personnel->id, [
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

    public function rejected($hashId)
    {
        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $personnel = $personnelsModel->where('hash_id', $hashId)->first();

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
        $personnelsModel->save($personnel);

        return redirect()->to($this->adminLink . 'show/' . $personnel->hash_id)->with('message', lang('Hr.successfullRejected', [$personnel->title]));
    }

    public function backToDraft($hashId)
    {
        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $personnel = $personnelsModel->where('hash_id', $hashId)->first();

        if (! $personnel) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $comment = $this->request->getPost('hr_comments');
        $now = date('Y-m-d');

        $personnel->request_status = 'draft';
        $personnel->hr_comments = $comment;
        $personnel->action_by = auth()->user()->id;
        $personnel->hr_reviewed_at = $now;
        $personnelsModel->save($personnel);

        return redirect()->to($this->adminLink)->with('message', lang('Hr.successfullConvertedToDraft', [$personnel->title]));
    }

     public function rejectedCeoForm($hash_id)
    {
        if (! auth()->user()->can('personnels.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $personnels = $personnelsModel->where('hash_id', $hash_id)->first();

        if (! $personnels) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'personnels/_reject', [
            'personnel' => $personnels,
            'adminLink' => $this->adminLink,
        ]);
    }
    /* public function rejectedby($hashId)
    {
        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $personnel = $personnelsModel->where('hash_id', $hashId)->first();

        if (! $personnel) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $comment = $this->request->getPost('hr_comments');
        $now = date('Y-m-d');

        $personnel->request_status = 'hr_rejected';
        $personnel->hr_comments = $comment;
        //$personnel->rejected_by = auth()->user()->id;
        $personnel->hr_reviewed_at = $now;
        $personnelsModel->save($personnel);

        return redirect()->to($this->adminLink . 'show/' . $personnel->hash_id)->with('message', lang('Hr.successfullRejected'));
    }*/
    

    public function delete(int $personnelId)
    {
        if (! auth()->user()->can('personnels.delete')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $personnel = $personnelsModel->find($personnelId);

        if ($personnel === null) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.personnel')]));
        }

        if (! $personnelsModel->delete($personnel->id)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.personnel')]));
    }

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

        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');

        if (! $personnelsModel->delete($ids)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.personnels')]));
    }

    public function validateField(string $fieldName): string
    {
        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $validation = Services::validation();
        $validation->setRules($personnelsModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    public function requestApproval($hashId)
    {
        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $personnel = $personnelsModel->where('hash_id', $hashId)->first();

        if (! $personnel) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $personnel->request_status = 'hr_pending';
        $personnel->action_by = auth()->user()->id;
        $personnelsModel->save($personnel);

        return redirect()->to($this->adminLink . 'show/' . $personnel->hash_id)->with('message', lang('Hr.successfullRequested'));
    }
        public function requestCeoApproval($hashId)
    {
        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $personnel = $personnelsModel->where('hash_id', $hashId)->first();

        if (! $personnel) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $personnel->request_status = 'ceo_pending';
        $personnel->action_by = auth()->user()->id;

        $personnelsModel->save($personnel);

        return redirect()->to($this->adminLink . 'show/' . $personnel->hash_id)->with('message', lang('Hr.successfullRequested'));
    }
     public function requestForm($hash_id)
{
    if (! auth()->user()->can('personnels.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
    $personnels = $personnelsModel->where('hash_id', $hash_id)->first();

    if (! $personnels) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
    }

    helper('form');

    return $this->render($this->viewPrefix . 'personnels/_request_approval', [
        'personnel' => $personnels,
        'adminLink' => $this->adminLink,
    ]);
}
     public function requestCeoForm($hash_id)
{
    if (! auth()->user()->can('personnels.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
    $personnels = $personnelsModel->where('hash_id', $hash_id)->first();

    if (! $personnels) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
    }

    helper('form');

    return $this->render($this->viewPrefix . 'personnels/_request_approval_ceo', [
        'personnel' => $personnels,
        'adminLink' => $this->adminLink,
    ]);
}
     public function rejectedHrForm($hash_id)
{
    if (! auth()->user()->can('personnels.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
    $personnels = $personnelsModel->where('hash_id', $hash_id)->first();

    if (! $personnels) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
    }

    helper('form');

    return $this->render($this->viewPrefix . 'personnels/_reject_hr', [
        'personnel' => $personnels,
        'adminLink' => $this->adminLink,
    ]);
}
     public function backToDraftForm($hash_id)
{
    if (! auth()->user()->can('personnels.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
    $personnels = $personnelsModel->where('hash_id', $hash_id)->first();

    if (! $personnels) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
    }

    helper('form');

    return $this->render($this->viewPrefix . 'personnels/_back_to_draft', [
        'personnel' => $personnels,
        'adminLink' => $this->adminLink,
    ]);
}
     public function approvalFormCeo($hash_id)
{
    if (! auth()->user()->can('personnels.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
    $personnels = $personnelsModel->where('hash_id', $hash_id)->first();

    if (! $personnels) {
        return redirect()->to($this->adminLink)->with('error', lang('Hr.requestNotFound'));
    }

    helper('form');

    return $this->render($this->viewPrefix . 'personnels/_approval', [
        'personnel' => $personnels,
        'adminLink' => $this->adminLink,
    ]);
}

 public function rejectedByHR($hashId)
    {
        $personnelsModel = model($this->modelPrefix . 'PersonnelsModel');
        $personnel = $personnelsModel->where('hash_id', $hashId)->first();

        if (! $personnel) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $comment = $this->request->getPost('hr_comments');
        $now = date('Y-m-d');

        $personnel->request_status = 'hr_rejected';
        $personnel->hr_comments = $comment;
        $personnel->action_by = auth()->user()->id;
        $personnel->hr_reviewed_at = $now;
        $personnelsModel->save($personnel);

        return redirect()->to($this->adminLink . 'show/' . $personnel->hash_id)->with('message', lang('Hr.successfullRejected'));
    }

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

    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);
        return $hashId;
    }
}