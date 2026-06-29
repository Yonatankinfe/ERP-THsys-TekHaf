<?php

namespace App\Modules\Crm\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Crm\Entities\Aftersale;
use App\Modules\Company\Models\LeaveTypeModel;
use Bonfire\Core\AdminController;
use App\Modules\Crm\Models\LeaveBalanceModel;
use App\Modules\Crm\Models\AftersalesModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Modules\Branches\Models\BranchesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Documents\Models\DocumentsModel;
use App\Modules\Hr\Models\DocumentTypeModel;
use App\Modules\Hr\Models\LeavePlanModel;
use App\Modules\Clients\Models\ClientModel;
use App\Modules\Hr\Models\LeaveBalanceYearlyModel;
use App\Modules\Hr\Models\LeavePlanDateModel;
use App\Modules\Hr\Models\PositionsModel;
use App\Modules\Vehicles\Models\VehiclesModel;
use Psr\Log\LoggerInterface;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use App\Modules\Company\Models\HolidaysModel;
use App\Modules\Company\Models\CompanyWorkSettingsModel;
use App\Modules\Hr\Models\EmployeesModel;
use CodeIgniter\I18n\Time;
use Bonfire\Users\Models\UserModel;


class AftersalesController extends AdminController
{   
    /**
     * Client model instance
     * 
     * @var ClientModel
     */
    protected $clientModel;
    
    /**
     * Vehicles model instance
     * 
     * @var VehiclesModel
     */
    protected $VehiclesModel;
    
    /**
     * back link for aftersales
     */
    protected $backLink;
    
    /**
     * Filter object for leave listings
     * 
     * @var object
     */
    protected $AftersalesFilter;
    
    /**
     * Aftersales model instance
     * 
     * @var AftersalesModel
     */
    protected $AftersalesModel;
    
    /**
     * Leave balance model instance
     * 
     * @var LeaveBalanceModel
     */
    protected $leaveBalanceModel;
    
    /**
     * Leave type model instance
     * 
     * @var LeaveTypeModel
     */
    protected $leaveTypeModel;
    
    /**
     * Positions model instance 
     * 
     * @var PositionsModel
     */
    protected $positionsModel;

    /**
     * Employees model instance
     * 
     * @var EmployeesModel
     */
    protected $employeesModel;
    
    /**
     * User model instance
     * 
     * @var UserModel
     */
    protected $userModel;
    
    /**
     * Departments model instance
     * 
     * @var DepartmentsModel
     */
    protected $departmentsModel;
    
    /**
     * Documents model instance
     * 
     * @var DocumentsModel
     */
    protected $documentsModel;

    /**
     * Holidays model instance
     * 
     * @var HolidaysModel
     */
    protected $holidaysModel;
    
    /**
     * Leave plan model instance
     * 
     * @var LeavePlanModel
     */
    protected $leavePlanModel;
    
    /**
     * Leave plan date model instance
     * 
     * @var LeavePlanDateModel
     */
    protected $leavePlanDateModel;

    /**
     * leave balance yearly modal
     * 
     * @var string
     */
    protected $leaveBalanceYearlyModel;

    /**
     * Company work settings model instance
     * 
     * @var CompanyWorkSettingsModel
     */
    protected $workSettingsModel;

    /**
     * Admin link for leave operations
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
    protected $viewPrefix = 'App\Modules\Crm\Views\\';
    
    /**
     * Model path prefix
     * 
     * @var string
     */
    protected $modelPrefix = 'App\Modules\Crm\Models\\';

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
        
        // Initialize models
        $this->AftersalesFilter = model($this->modelPrefix . 'AftersalesFilter');
        $this->AftersalesModel = model($this->modelPrefix . 'AftersalesModel');
        $this->clientModel = new ClientModel();
        $this->VehiclesModel = new VehiclesModel();
        $this->adminLink = site_url(ADMIN_AREA . '/crm/aftersales/');
        $this->backLink = site_url(ADMIN_AREA . '/crm/aftersales');
    }

    /**
     * Displays a list of aftersales request with filtering and pagination.
     *
     * @return RedirectResponse|string Returns a redirect if unauthorized, or renders the employee list view.
     */
    public function list()
    {
        if (!auth()->user()->can("aftersales.list")) {
            return redirect()->to(ADMIN_AREA)->with("error", lang("Bonfire.notAuthorized"));
        }

        // Keep only what we need for stats & dropdowns (very fast)
        $aftersales = $this->AftersalesModel->findAll();

        $data = [
            "aftersales"               => $aftersales,
            "adminLink"                => $this->adminLink,
        ];

        $view = $this->request->hasHeader("HX-Request")
            ? $this->viewPrefix . "aftersales/_table"
            : $this->viewPrefix . "aftersales/list";

        return $this->render($view, $data);
    }

    /**
     * Displays the form for creating a new case.
     *
     * @return string Renders the from creation new case.
     */
    public function create()
    {
        if (!auth()->user()->can("aftersales.create")) {
            return redirect()
                ->to($this->adminLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        // Get all vehicles
        $vehicles = $this->VehiclesModel->getAllVehicles();

        // Get active staff members for dropdown
        $userModel = model(\Bonfire\Users\Models\UserModel::class);
        $staffMembers = $userModel
            ->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.job_title')
            ->join('employees', 'employees.user_id = users.id', 'inner')
            ->where('users.deleted_at', null)
            ->where('employees.deleted_at', null)
            ->whereIn('employees.employment_status', ['active', 'probation'])
            ->orderBy('users.first_name', 'ASC')
            ->findAll();

        $this->getHugeRTE();
        
        helper("form");

        $view = $this->viewPrefix . "aftersales/form";

        $data = [
            "adminLink"     => $this->adminLink,
            "backLink"      => $this->backLink,
            "vehicles"      => $vehicles,
            "staffMembers"  => $staffMembers,
        ];

        return $this->render($view, $data);
    }

    /**
 * Handles AJAX requests for staff autocomplete functionality.
 * 
 * @return \CodeIgniter\HTTP\Response JSON response containing matching staff members
 */
public function staffAutocomplete()
{
    // Log that the method was called
    log_message('debug', 'staffAutocomplete method called');
    
    if ($this->request->isAJAX()) {
        $searchTerm = $this->request->getGet('term');
        log_message('debug', 'Search term: ' . $searchTerm);
        
        // Check if search term is empty
        if (empty($searchTerm) || strlen($searchTerm) < 2) {
            return $this->response->setJSON([]);
        }
        
        // Get UserModel instance
        $userModel = model(\Bonfire\Users\Models\UserModel::class);
        
        // Search users with employee details
        $users = $userModel
            ->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.job_title, employees.employment_status')
            ->join('employees', 'employees.user_id = users.id', 'inner')
            ->where('users.deleted_at', null)
            ->where('employees.deleted_at', null)
            ->whereIn('employees.employment_status', ['active', 'probation'])
            ->groupStart()
                ->like('users.first_name', $searchTerm, 'both', true)
                ->orLike('users.last_name', $searchTerm, 'both', true)
                ->orLike('CONCAT(users.first_name, " ", users.last_name)', $searchTerm, 'both', true)
                ->orLike('employees.employee_code', $searchTerm, 'both', true)
            ->groupEnd()
            ->limit(20)
            ->findAll();
        
        log_message('debug', 'Found ' . count($users) . ' staff members');
        
        $data = [];
        foreach ($users as $user) {
            $fullName = trim($user->first_name . ' ' . $user->last_name);
            $data[] = [
                'id'              => $user->id,
                'user_id'         => $user->id,
                'employee_id'     => $user->employee_id ?? null,
                'value'           => $fullName,
                'label'           => $fullName,
                'title'           => $fullName,
                'first_name'      => $user->first_name,
                'last_name'       => $user->last_name,
                'employee_code'   => $user->employee_code ?? '',
                'job_title'       => $user->job_title ?? '',
                'employment_status' => $user->employment_status ?? '',
                'display_name'    => $fullName . ($user->employee_code ? ' (' . $user->employee_code . ')' : ''),
                'initials'        => strtoupper(substr($user->first_name ?? '', 0, 1) . substr($user->last_name ?? '', 0, 1)),
            ];
        }

        log_message('debug', 'Response data: ' . json_encode($data));
        
        return $this->response->setJSON($data);
    }

    log_message('error', 'staffAutocomplete called without AJAX');
    throw new \CodeIgniter\Exceptions\PageNotFoundException();
}

    /**
     * Handles AJAX requests for client autocomplete functionality.
     * 
     * @return \CodeIgniter\HTTP\Response JSON response containing matching clients or throws a PageNotFoundException for non-AJAX requests.
     */
    public function clientAutocomplete()
    {
        // Log that the method was called
        log_message('debug', 'clientAutocomplete method called');
        
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('term');
            log_message('debug', 'Search term: ' . $searchTerm);
            
            // Check if search term is empty
            if (empty($searchTerm) || strlen($searchTerm) < 2) {
                return $this->response->setJSON([]);
            }
            
            // Get clients from model
            $clients = $this->clientModel->searchClients($searchTerm);
            log_message('debug', 'Found ' . count($clients) . ' clients');
            
            $data = [];
            foreach ($clients as $client) {
                $data[] = [
                    'id'             => $client->id,
                    'value'          => mb_strtoupper(strtolower($client->title)),
                    'title'          => mb_strtoupper(strtolower($client->title)) . ' ' . $client->phone,
                    'tin'            => $client->tin,
                    'phone'          => $client->phone,
                    'place'          => $client->place ?? '—',
                    'contact_person' => $client->contact_person ?? '—',
                ];
            }

            // Log the response data
            log_message('debug', 'Response data: ' . json_encode($data));
            
            return $this->response->setJSON($data);
        }

        // If not AJAX, return empty response or throw exception
        log_message('error', 'clientAutocomplete called without AJAX');
        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    /**
     * Create new or save an edited Aftersales
     *
     * @return RedirectResponse
     * @throws \ReflectionException
     */
    public function save()
    {
        $AftersalesId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($AftersalesId ?: 'new');

        // Check authorization
        if (!auth()->user()->can('Aftersaless.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $result = $this->saveLeave($leaveId, $currentUrl);

        if (!$result['success']) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $result['errors']);
        }

        return redirect()->to($this->adminLink . 'edit/' . $result['leave']->hash_id)
            ->with('message', lang('Bonfire.resourceSaved', [lang('Aftersales.leave')]));
    }

    /**
     * display import modal
     * 
     * @return \CodeIgniter\HTTP\Response
     */
    public function request()
    {
        helper('form');

        $view = $this->viewPrefix . 'aftersales/_new_case';

        $data = [
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Delete a single leave request
     *
     * @param int $leaveId Leave ID
     * @return RedirectResponse
     */
    public function delete(int $leaveId)
    {
        // Check authorization
        if (!auth()->user()->can('Aftersales.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        // Get leave request
        $leave = $this->AftersalesModel->find($leaveId);

        if ($leave === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.leave')]));
        }

        // Delete leave
        if (!$this->AftersalesModel->delete($leave->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.leave')]));
    }

    /**
     * Delete multiple leave requests in batch
     *
     * @return RedirectResponse
     */
    public function deleteBatch()
    {
        // Check authorization
        if (!auth()->user()->can('Aftersales.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Hr.Aftersales')]));
        }

        $ids = array_keys($ids);

        // Delete Aftersales
        if (!$this->AftersalesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.Aftersales')]));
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
        $validation->setRules($this->AftersalesModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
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
        
        $script = view('\App\Modules\Crm\Views\aftersales\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        
        $viewMeta->addRawScript($script);
    }

    /**
     * Generate unique hash ID for leave-related records
     *
     * @return string Generated hash ID
     */
    private function generateUniqueHashId(): string
    {
        // Check for collisions
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }
}