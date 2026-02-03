<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Entities\DeductionType;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class DeductionTypesController extends AdminController
{
    protected $deductionTypesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\DeductionTypes\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->deductionTypesModel = model($this->modelPrefix . 'DeductionTypesModel');
        $this->adminLink = site_url(ADMIN_AREA . '/payroll/deduction-types/');
    }

    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $deductionTypes = $this->deductionTypesModel->findAll();
        
        $view = $this->viewPrefix . 'index';
        $data = [
            'deductionTypes' => $deductionTypes,
            'adminLink'      => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the "new deduction type" form.
     */
    public function create()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $deductionType = new DeductionType();
        helper('form');

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_form_modal'
            : $this->viewPrefix . 'form';
        
        $data = [
            'deductionType' => $deductionType,
            'adminLink'     => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the Edit form for a single deduction type.
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $deductionType = $this->deductionTypesModel->findByHashId($hashId);

        if ($deductionType === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Deduction Type']));
        }

        helper('form');
        
        $view = $this->viewPrefix . '_form_modal';
        $data = [
            'deductionType' => $deductionType,
            'adminLink'     => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Creates new or saves an edited deduction type.
     */
    public function save()
    {
        $deductionTypeId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($deductionTypeId ? 'edit/' . $deductionTypeId : 'create');

        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $deductionType = $deductionTypeId !== null
            ? $this->deductionTypesModel->find($deductionTypeId)
            : new DeductionType();

        if ($deductionType === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', ['Deduction Type']));
        }

        $deductionType->fill($this->request->getPost());

        // Generate hash_id for new records
        if (empty($deductionType->hash_id)) {
            $deductionType->hash_id = $this->generateUniqueHashId();
        }

        $validation = Services::validation();
        $validation->setRules($this->deductionTypesModel->validationRules);

        if (! $validation->run($deductionType->toArray())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        if (! $this->deductionTypesModel->save($deductionType)) {
            return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Deduction Type']));
    }

    public function show($hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }
        
        $deductionType = $this->deductionTypesModel->where('hash_id', $hashId)->first();

        if (! $deductionType) {
            return redirect()->to($this->adminLink)->with('error', 'Deduction Type not found.');
        }

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_show_modal'
            : $this->viewPrefix . 'show';
        
        $data = [
            'deductionType' => $deductionType,
            'adminLink'     => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Load delete confirmation modal for a deduction type (HTMX).
     */
    public function deleteModal($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $deductionType = $this->deductionTypesModel->where('hash_id', $hashId)->first();

        if (! $deductionType) {
            return redirect()->back()->with('error', 'Deduction Type not found.');
        }

        $view = $this->viewPrefix . '_delete_modal';
        $data = [
            'deductionType' => $deductionType,
            'adminLink'     => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Delete the specified deduction type.
     */
    public function delete($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $deductionType = $this->deductionTypesModel->where('hash_id', $hashId)->first();

        if ($deductionType === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Deduction Type']));
        }

        if (! $this->deductionTypesModel->delete($deductionType->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', ['Deduction Type']));
    }

    /**
     * Generate a unique hash ID for deduction types
     *
     * @return string A unique hexadecimal hash ID.
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);
        return $hashId;
    }
}
