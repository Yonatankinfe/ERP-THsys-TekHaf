<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Hr\Entities\Discipline;
use Bonfire\Core\AdminController;
use App\Modules\Hr\Models\EmployeesModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use Bonfire\Users\Models\UserModel;

class DisciplinesController extends AdminController
{
    /**
     * Filter object for discipline listings
     * 
     * @var object
     */
    protected $disciplinesFilter;

    /**
     * Discipline model instance
     * 
     * @var \App\Modules\Hr\Models\DisciplinesModel
     */
    protected $disciplinesModel;

    /**
     * Admin link for discipline operations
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
     * 
     * 
     */
    protected $userModel;


    /**
     * View path prefix
     * 
     * @var string
     */
    protected $viewPrefix = 'App\Modules\Hr\Views\\';

    /**
     * Model path prefix
     * 
     * @var string
     */
    protected $modelPrefix = 'App\Modules\Hr\Models\\';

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

        $this->disciplinesFilter = model($this->modelPrefix . 'DisciplinesFilter');
        $this->disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
        $this->adminLink = site_url(ADMIN_AREA . '/hr/disciplines/');
        $this->userModel = new UserModel();

    }

    /**
     * Display list of all discipline cases with statistics
     *
     * @return RedirectResponse|string
     */
    public function list()
    {
        if (!auth()->user()->can('disciplines.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        
        // Get employees with details
        $employeesAll = $this->userModel->getEmployeeDetailsFromUser();

        // Get discipline statistics
        $disciplineStats = $this->disciplinesModel->getDisciplineStatistics();

        // Apply filters
        $this->disciplinesFilter->filter($this->request->getGet('filters'));

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . 'disciplines/_table'
            : $this->viewPrefix . 'disciplines/list';

        $data = [
            'disciplines' => $this->disciplinesFilter->findAll(),
            'employeesAll' => $employeesAll,
            'pendingCases' => $disciplineStats['pendingCases'],
            'thisMonthCases' => $disciplineStats['thisMonthCases'],
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display form to create a new discipline case
     *
     * @return RedirectResponse|string
     */
    public function create()
    {
        if (!auth()->user()->can('disciplines.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $discipline = new Discipline();

        // Get active employees
        $employeesAll = $this->userModel->getActiveEmployeesWithContactInfo();

        $this->getHugeRTE();
        helper('form');

        $data = [
            'discipline' => $discipline,
            'employeesAll' => $employeesAll,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'disciplines/form';
        return $this->render($view, $data);
    }

    /**
     * Search for employees (AJAX endpoint)
     *
     * @return ResponseInterface
     */
    public function search(): ResponseInterface
    {
        $searchQuery = trim($this->request->getPost('employee_search') ?? '');

        $employees = $this->userModel->searchEmployees($searchQuery);

        // Render the list
        $html = '';
        if (empty($employees)) {
            $html .= '<li class="dropdown-item text-center text-muted py-2">No employees found</li>';
        } else {
            foreach ($employees as $e) {
                $fullName = trim(($e->first_name ?? '') . ' ' . ($e->last_name ?? ''));
                $code = $e->employee_code ?? 'N/A';

                $html .= <<<LI
                <li>
                    <a class="dropdown-item select-employee" href="#"
                    data-value="{$e->id}" data-text="{$fullName}">
                        <div class="fw-bold">{$fullName}</div>
                        <small class="text-muted d-block">{$code}</small>
                    </a>
                </li>
                LI;
            }
        }

        return $this->response
            ->setHeader('Content-Type', 'text/html')
            ->setBody($html);
    }

    /**
     * Display approval form for a discipline case
     *
     * @param string $hash_id Discipline hash ID
     * @return RedirectResponse|string
     */
    public function approvalForm($hash_id)
    {
        if (!auth()->user()->can('disciplines.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $discipline = $this->disciplinesModel->getDisciplineByHashId($hash_id);

        if (!$discipline) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.disciplineNotFound'));
        }

        helper('form');

        $data = [
            'discipline' => $discipline,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'disciplines/_approval';

        return $this->render($view, $data);
    }

    /**
     * Display back to draft form for a discipline case
     *
     * @param string $hash_id Discipline hash ID
     * @return RedirectResponse|string
     */
    public function backToDraftForm($hash_id)
    {
        if (!auth()->user()->can('disciplines.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $discipline = $this->disciplinesModel->getDisciplineByHashId($hash_id);

        if (!$discipline) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.disciplineNotFound'));
        }

        helper('form');

        $data = [
            'discipline' => $discipline,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'disciplines/_back_to_draft';

        return $this->render($view, $data);
    }

    /**
     * Display rejection form for a discipline case
     *
     * @param string $hash_id Discipline hash ID
     * @return RedirectResponse|string
     */
    public function rejectedForm($hash_id)
    {
        if (!auth()->user()->can('disciplines.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $discipline = $this->disciplinesModel->getDisciplineByHashId($hash_id);

        if (!$discipline) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.disciplineNotFound'));
        }

        helper('form');

        $data = [
            'discipline' => $discipline,
            'adminLink' => $this->adminLink,
        ];
         
        $view = $this->viewPrefix . 'disciplines/_reject';

        return $this->render($view, $data);
    }

    /**
     * Display show form for a discipline case
     *
     * @param string $hash_id Discipline hash ID
     * @return RedirectResponse|string
     */
    public function showForm($hash_id)
    {
        if (!auth()->user()->can('disciplines.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $discipline = $this->disciplinesModel->getDisciplineByHashId($hash_id);

        if (!$discipline) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.disciplineNotFound'));
        }

        $employeesAll = $this->userModel->getEmployeesWithDetails();

        helper('form');

        $data = [
            'discipline' => $discipline,
            'employeesAll' => $employeesAll,
            'adminLink' => $this->adminLink,
        ];
        $view = $this->viewPrefix . 'disciplines/_show';
        return $this->render($view, $data);
    }

    /**
     * Display request form for a discipline case
     *
     * @param string $hash_id Discipline hash ID
     * @return RedirectResponse|string
     */
    public function requestForm($hash_id)
    {
        if (!auth()->user()->can('disciplines.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $discipline = $this->disciplinesModel->getDisciplineByHashId($hash_id);

        if (!$discipline) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.disciplineNotFound'));
        }

        helper('form');

        $data = [
            'discipline' => $discipline,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'disciplines/_request_approval';

        return $this->render($view, $data);
    }

    /**
     * Display edit form for a discipline case
     *
     * @param string $hashId Discipline hash ID
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (!auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $discipline = $this->disciplinesModel->getDisciplineByHashId($hashId);

        if ($discipline === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('disciplines.discipline')]));
        }

        // Restrict editing for certain statuses unless superadmin
        $restrictedStatuses = ['approved', 'rejected', 'pending', 'ceo_pending', 'hr_pending'];
        if (in_array($discipline->approval_status, $restrictedStatuses)) {
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }

        $employeesAll = $this->userModel->getEmployeesWithDetails();

        $this->getHugeRTE();
        helper('form');

        $data = [
            'discipline' => $discipline,
            'employeesAll' => $employeesAll,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'disciplines/form';

        return $this->render($view, $data);
    }

    /**
     * Save a new or existing discipline case
     *
     * @return RedirectResponse
     * @throws ReflectionException
     */
    public function save()
    {
        $disciplineId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($disciplineId ?: 'new');

        if (!auth()->user()->can('disciplines.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $discipline = $disciplineId !== null
            ? $this->disciplinesModel->find($disciplineId)
            : new Discipline();

        if ($discipline === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('disciplines.discipline')]));
        }

        // Fill and update discipline data
        $discipline->fill($this->request->getPost());
        $userId = auth()->user()->id ?? null;

        if (empty($discipline->hash_id)) {
            $discipline->created_by = $userId;
            $discipline->hash_id = $this->generateUniqueHashId();
        } else {
            $discipline->updated_by = $userId;
        }

        // Validate the discipline
        $validation = Services::validation();
        $validation->setRules(array_merge($this->disciplinesModel->validationRules, $discipline->validationRules('meta')));

        if (!$validation->run($discipline->toArray())) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        // Save if any field changed
        if (
            $discipline->hasChanged('employee_id') ||
            $discipline->hasChanged('offence_type') ||
            $discipline->hasChanged('date_of_incident') ||
            $discipline->hasChanged('date_reported') ||
            $discipline->hasChanged('offence_type') ||
            $discipline->hasChanged('description_hidden') ||
            $discipline->hasChanged('status') ||
            $discipline->hasChanged('policy_violated') ||
            $discipline->hasChanged('findings_summary') ||
            $discipline->hasChanged('action_details') ||
            $discipline->hasChanged('severity')
        ) {
            $this->disciplinesModel->save($discipline);
        }

        if (!isset($discipline->id) || !is_numeric(($discipline->id))) {
            $discipline->id = $this->disciplinesModel->getInsertID();
        }

        $discipline->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . 'edit/' . $discipline->hash_id)->with('message', lang('Bonfire.resourceSaved'));
    }

    /**
     * Display discipline case details
     *
     * @param string $hashId Discipline hash ID
     * @return RedirectResponse|string
     */
    public function show($hashId)
    {
        if (!$hashId) {
            return redirect()->to($this->adminLink . '/')->with('error', 'Missing discipline identifier.');
        }

        $discipline = $this->disciplinesModel->getDisciplineByHashId($hashId);

        if (!$discipline) {
            log_message('error', "No discipline found: '{$hashId}'");
            return redirect()->to($this->adminLink)->with('error', 'Discipline not found.');
        }

        $data = [
            'discipline' => $discipline,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'disciplines/show';

        return $this->render($view, $data);
    }

    /**
     * Approve a discipline case
     *
     * @param string $hashId Discipline hash ID
     * @return RedirectResponse
     */
    public function approve($hashId)
    {
        $discipline = $this->disciplinesModel->getDisciplineByHashId($hashId);

        if (!$discipline) {
            return redirect()->back()->with('error', 'Discipline not found.');
        }

        $comment = $this->request->getPost('comment');
        $now = date('Y-m-d');

        $this->disciplinesModel->approveDiscipline($discipline, $comment, auth()->user()->id, $now);

        return redirect()->to($this->adminLink . 'show/' . $discipline->hash_id)->with('message', lang('Hr.successfullApproved', [$discipline->title]));
    }

    /**
     * Reject a discipline case
     *
     * @param string $hashId Discipline hash ID
     * @return RedirectResponse
     */
    public function rejected($hashId)
    {
        $discipline = $this->disciplinesModel->getDisciplineByHashId($hashId);

        if (!$discipline) {
            return redirect()->back()->with('error', 'Discipline not found.');
        }

        $comment = $this->request->getPost('comment_rejection');
        $now = date('Y-m-d');

        $this->disciplinesModel->rejectDiscipline($discipline, $comment, auth()->user()->id, $now);

        return redirect()->to($this->adminLink . 'show/' . $discipline->hash_id)->with('message', lang('Hr.successfullRejected', [$discipline->title]));
    }

    /**
     * Move a discipline case back to draft
     *
     * @param string $hashId Discipline hash ID
     * @return RedirectResponse
     */
    public function backToDraft($hashId)
    {
        $discipline = $this->disciplinesModel->getDisciplineByHashId($hashId);

        if (!$discipline) {
            return redirect()->back()->with('error', 'Discipline not found.');
        }

        $comment = $this->request->getPost('comment_back-to-draft');
        $now = date('Y-m-d');

        $this->disciplinesModel->revertToDraft($discipline, $comment, auth()->user()->id, $now);

        return redirect()->to($this->adminLink)->with('message', lang('Hr.successfullConvertedToDraft', [$discipline->title]));
    }

    /**
     * Delete a single discipline case
     *
     * @param int $disciplineId Discipline ID
     * @return RedirectResponse
     */
    public function delete(int $disciplineId)
    {
        if (!auth()->user()->can('disciplines.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $discipline = $this->disciplinesModel->find($disciplineId);

        if ($discipline === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.discipline')]));
        }

        if (!$this->disciplinesModel->delete($discipline->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.discipline')]));
    }

    /**
     * Delete multiple discipline cases in batch
     *
     * @return RedirectResponse
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('disciplines.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Hr.disciplines')]));
        }
        $ids = array_keys($ids);

        if (!$this->disciplinesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.disciplines')]));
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
        $validation->setRules($this->disciplinesModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    /**
     * Request approval for a discipline case
     *
     * @param string $hashId Discipline hash ID
     * @return RedirectResponse
     */
    public function requestApproval($hashId)
    {
        $discipline = $this->disciplinesModel->getDisciplineByHashId($hashId);

        if (!$discipline) {
            return redirect()->back()->with('error', 'Discipline not found.');
        }

        $this->disciplinesModel->requestApproval($discipline);

        return redirect()->to($this->adminLink . 'show/' . $discipline->hash_id)->with('message', lang('Hr.successfullRequested', [$discipline->title]));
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
        $script = view('\App\Modules\Hr\Views\disciplines\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Generate unique hash ID for a discipline case
     *
     * @return string Generated hash ID
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);
        return $hashId;
    }
}