<?php

namespace App\Modules\Branches\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Branches\Entities\Branch;
use Bonfire\Core\AdminController;
use App\Modules\Hr\Models\EmployeesModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use Bonfire\Users\Models\UserModel;

class BranchesController extends AdminController
{
    /**
     * Filter object for branch listings
     * 
     * @var object
     */
    protected $branchesFilter;
    
    /**
     * Branch model instance
     * 
     * @var \App\Modules\Branches\Models\BranchesModel
     */
    protected $branchesModel;

    /**
     * user model instance
     * @var \Bonfire\Users\Models\UserModel
     */
    protected $userModel;
    
    /**
     * Admin link for branch operations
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
    protected $viewPrefix = 'App\Modules\Branches\Views\\';
    
    /**
     * Model path prefix
     * 
     * @var string
     */
    protected $modelPrefix = 'App\Modules\Branches\Models\\';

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
        
        $this->branchesFilter = model($this->modelPrefix . 'BranchesFilter');
        $this->branchesModel = model($this->modelPrefix . 'BranchesModel');
        $this->userModel = new UserModel();
        $this->adminLink = site_url(ADMIN_AREA . '/settings/branches/');
    }

    /**
     * Display list of all branches with filtering and pagination
     *
     * @return RedirectResponse|string
     */
    public function list()
    {
        if (!auth()->user()->can('branches.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $this->branchesFilter->filter($this->request->getGet('filters'));
        
        // Get employees with details from UserModel
        $employeesAll = $this->userModel->getEmployeesWithDetails();
        
        // Determine view based on HTMX request
        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        $data = [
            'headers' => [
                'id' => lang('Branches.id'),
                'title' => lang('Branches.title'),
                'excerpt' => lang('Branches.excerpt'),
                'category' => lang('Branches.category'),
                'updated_at' => lang('Branches.updated'),
            ],
            'showSelectAll' => true,
            'employeesAll' => $employeesAll,
            'branches' => $this->branchesFilter->findAll(),
            'pager' => $this->branchesFilter->pager,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display form to create a new branch
     *
     * @return RedirectResponse|string
     */
    public function create()
    {
        if (!auth()->user()->can('branches.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branch = new Branch();
        
        // Get employees with details from UserModel
        $employeesAll = $this->userModel->getEmployeesWithDetails();
        
        // Initialize rich text editor
        $this->getHugeRTE();
        
        helper('form');

        $data = [
            'branch' => $branch,
            'employeesAll' => $employeesAll,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'form';

        return $this->render($view, $data);
    }

    /**
     * Display approval form for a branch
     *
     * @param string $hash_id Branch hash ID
     * @return RedirectResponse|string
     */
    public function approvalForm($hash_id)
    {
        if (!auth()->user()->can('branches.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branch = $this->branchesModel->getBranchByHashId($hash_id);

        if (!$branch) {
            return redirect()->to($this->adminLink)->with('error', lang('Branches.branchNotFound'));
        }

        helper('form');

        $data = [
            'branch' => $branch,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_approval';

        return $this->render($view, $data);
    }

    /**
     * Display back to draft form for a branch
     *
     * @param string $hash_id Branch hash ID
     * @return RedirectResponse|string
     */
    public function backToDraftForm($hash_id)
    {
        if (!auth()->user()->can('branches.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branch = $this->branchesModel->getBranchByHashId($hash_id);

        if (!$branch) {
            return redirect()->to($this->adminLink)->with('error', lang('Branches.branchNotFound'));
        }

        helper('form');

        $data = [
            'branch' => $branch,
            'adminLink' => $this->adminLink,
        ];
        $view =  $this->viewPrefix . '_back_to_draft';

        return $this->render($view, $data);
    }

    /**
     * Display rejection form for a branch
     *
     * @param string $hash_id Branch hash ID
     * @return RedirectResponse|string
     */
    public function rejectedForm($hash_id)
    {
        if (!auth()->user()->can('branches.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branch = $this->branchesModel->getBranchByHashId($hash_id);

        if (!$branch) {
            return redirect()->to($this->adminLink)->with('error', lang('Branches.branchNotFound'));
        }

        helper('form');

        $data = [
            'branch' => $branch,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_reject';

        return $this->render($view, $data);
    }

    /**
     * Display edit form for a branch
     *
     * @param string $hashId Branch hash ID
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (!auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $branch = $this->branchesModel->getBranchByHashId($hashId);

        if ($branch === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('branches.branch')]));
        }

        // Restrict editing for certain statuses unless superadmin
        $restrictedStatuses = ['approved', 'rejected', 'ceo_pending', 'hr_pending'];
        if (in_array($branch->approval_status, $restrictedStatuses)) {
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }

        // Get employees with details
        $employeesAll = $this->userModel->getEmployeesWithDetails();

        $this->getHugeRTE();
        helper('form');

        $data = [
            'branch' => $branch,
            'employeesAll' => $employeesAll,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'form';

        return $this->render($view, $data);
    }

    /**
     * Save a new or existing branch
     *
     * @return RedirectResponse
     * @throws ReflectionException
     */
    public function save()
    {
        $branchId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($branchId ?: 'new');

        if (!auth()->user()->can('branches.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branch = $branchId !== null
            ? $this->branchesModel->find($branchId)
            : new Branch();

        if ($branch === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('branches.branch')]));
        }

        // Fill and update branch data
        $branch->fill($this->request->getPost());
        $userId = auth()->user()->id ?? null;

        if (empty($branch->hash_id)) {
            $branch->created_by = $userId;
            $branch->hash_id = $this->generateUniqueHashId();
        } else {
            $branch->updated_by = $userId;
        }

        // Validate the branch
        $validation = Services::validation();
        $validation->setRules(array_merge($this->branchesModel->validationRules, $branch->validationRules('meta')));

        if (!$validation->run($branch->toArray())) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        // Save if any field changed
        if ($branch->hasChanged('branch_name') ||
            $branch->hasChanged('employee_id') ||
            $branch->hasChanged('description') ||
            $branch->hasChanged('status') ||
            $branch->hasChanged('country') ||
            $branch->hasChanged('phone_number') ||
            $branch->hasChanged('email') ||
            $branch->hasChanged('address') ||
            $branch->hasChanged('city') ||
            $branch->hasChanged('postal_code') ||
            $branch->hasChanged('opening_date')
        ) {
            $this->branchesModel->save($branch);
        }

        if (!isset($branch->id) || !is_numeric(($branch->id))) {
            $branch->id = $this->branchesModel->getInsertID();
        }

        $branch->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . 'edit/' . $branch->hash_id)->with('message', lang('Bonfire.resourceSaved', [lang('branches.branch')]));
    }

    /**
     * Display request approval form for a branch
     *
     * @param string $hash_id Branch hash ID
     * @return RedirectResponse|string
     */
    public function requestForm($hash_id)
    {
        if (! auth()->user()->can('branches.create'))
        {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branch = $this->branchesModel->getBranchByHashId($hash_id);

        if (! $branch) {
            return redirect()->to($this->adminLink)->with('error', lang('Branches.branchNotFound'));
        }

        helper('form');

        $data = [
            'branch' => $branch,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_request_form';

        return $this->render($view,$data);
    }

    /**
     * Display branch details
     *
     * @param string $hashId Branch hash ID
     * @return RedirectResponse|string
     */
    public function show($hashId)
    {
        if (!$hashId) {
            return redirect()->to($this->adminLink . '/')->with('error', 'Missing branch identifier.');
        }

        $branch = $this->branchesModel->getBranchByHashId($hashId);

        if (!$branch) {
            log_message('error', "No branch found: '{$hashId}'");
            return redirect()->to($this->adminLink)->with('error', 'Branch not found.');
        }

        $employeesAll = $this->userModel->getEmployeesWithDetails();

        $data = [
            'branch' => $branch,
            'employeesAll' => $employeesAll,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'show';

        return $this->render($view, $data);
    }

    /**
     * Handle request approval for a branch
     *
     * @param string $hashId Branch hash ID
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function requestApprovalShow($hashId)
    {

        $branch = $this->branchesModel->getBranchByHashId($hashId);

        if (!$branch) {
            return redirect()->back()->with('error', 'Branch not found.');
        }

        $branch->approval_status = 'pending'; 
        $this->branchesModel->save($branch);

        return redirect()->to($this->adminLink.'show/'.$hashId)->with('message', lang('Branches.successfullRequested'));

    }

    /**
     * Approve a branch request
     *
     * @param string $hashId Branch hash ID
     * @return RedirectResponse
     */
    public function approve($hashId)
    {
        $branch = $this->branchesModel->getBranchByHashId($hashId);

        if (!$branch) {
            return redirect()->back()->with('error', 'Branch not found.');
        }

        $comment = $this->request->getPost('comment');
        $now = date('Y-m-d');

        $this->branchesModel->approveBranch($branch, $comment, auth()->user()->id, $now);

        return redirect()->to($this->adminLink . 'show/' . $branch->hash_id)->with('message', lang('Branches.successfullApproved', [$branch->title]));
    }

    /**
     * Reject a branch request
     *
     * @param string $hashId Branch hash ID
     * @return RedirectResponse
     */
    public function rejected($hashId)
    {
        $branch = $this->branchesModel->getBranchByHashId($hashId);

        if (!$branch) {
            return redirect()->back()->with('error', 'Branch not found.');
        }

        $comment = $this->request->getPost('comment_rejection');
        $now = date('Y-m-d');

        $this->branchesModel->rejectBranch($branch, $comment, auth()->user()->id, $now);

        return redirect()->to($this->adminLink . 'show/' . $branch->hash_id)->with('message', lang('Branches.successfullRejected', [$branch->title]));
    }

    /**
     * Move a branch back to draft status
     *
     * @param string $hashId Branch hash ID
     * @return RedirectResponse
     */
    public function backToDraft($hashId)
    {
        $branch = $this->branchesModel->getBranchByHashId($hashId);

        if (!$branch) {
            return redirect()->back()->with('error', 'Branch not found.');
        }

        $comment = $this->request->getPost('comment_back-to-draft');
        $now = date('Y-m-d');

        $this->branchesModel->revertToDraft($branch, $comment, auth()->user()->id, $now);

        return redirect()->to($this->adminLink)->with('message', lang('Branches.successfullConvertedToDraft', [$branch->title]));
    }

    /**
     * Delete a single branch
     *
     * @param int $branchId Branch ID
     * @return RedirectResponse
     */
    public function delete(int $branchId)
    {
        if (!auth()->user()->can('branches.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $branch = $this->branchesModel->find($branchId);

        if ($branch === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Branches.branch')]));
        }

        if (!$this->branchesModel->delete($branch->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Branches.branch')]));
    }

    /**
     * Delete multiple branches in batch
     *
     * @return RedirectResponse
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('branches.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Branches.branches')]));
        }
        $ids = array_keys($ids);

        if (!$this->branchesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Branches.branches')]));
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
        $validation->setRules($this->branchesModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    /**
     * Request approval for a branch
     *
     * @param string $hashId Branch hash ID
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function requestApproval($hashId)
    {
        $branch = $this->branchesModel->getBranchByHashId($hashId);

        if (!$branch) {
            return redirect()->back()->with('error', 'Branch not found.');
        }

        $this->branchesModel->requestApproval($branch);

        return $this->response->setJSON(['status' => 'success']);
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
        $script = view('\App\Modules\Branches\Views\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Generate unique hash ID for a branch
     *
     * @return string Generated hash ID
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);

        // Check for collisions
        while ($this->branchesModel->where('hash_id', $hashId)->first()) {
            $randomBytes = random_bytes(9);
            $hashId = bin2hex($randomBytes);
        }

        return $hashId;
    }
}