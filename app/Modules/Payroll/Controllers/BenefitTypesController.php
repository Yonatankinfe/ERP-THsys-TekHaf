<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Entities\BenefitType;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class BenefitTypesController extends AdminController
{
    protected $benefitTypesModel;
    protected $benefitsModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\BenefitTypes\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->benefitTypesModel = model($this->modelPrefix . 'BenefitTypesModel');
        $this->benefitsModel = model($this->modelPrefix . 'BenefitsModel');
        $this->adminLink = site_url(ADMIN_AREA . '/payroll/benefit-types/');
    }

    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefitTypes = $this->benefitTypesModel->findAll();
        
        // Fetch many-to-many associations for groups
        $db = \Config\Database::connect();
        $associations = $db->table('benefit_group_items')
            ->select('benefit_group_items.benefit_type_id, benefits.name as group_name')
            ->join('benefits', 'benefits.id = benefit_group_items.benefit_id')
            ->get()
            ->getResult();

        $groupsByType = [];
        foreach ($associations as $assoc) {
            $groupsByType[$assoc->benefit_type_id][] = $assoc->group_name;
        }

        $view = $this->viewPrefix . 'index';
        $data = [
            'benefitTypes' => $benefitTypes,
            'groupsByType' => $groupsByType,
            'adminLink'    => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the "new benefit type" form.
     */
    public function create()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefitType = new BenefitType();
        $benefits = $this->benefitsModel->orderBy('name', 'ASC')->findAll();
        helper('form');

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_form_modal'
            : $this->viewPrefix . 'form';
        
        $data = [
            'benefitType' => $benefitType,
            'benefits'    => $benefits,
            'adminLink'   => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the Edit form for a single benefit type.
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefitType = $this->benefitTypesModel->findByHashId($hashId);
        $benefits = $this->benefitsModel->orderBy('name', 'ASC')->findAll();

        if ($benefitType === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Benefit Type']));
        }

        // Get currently associated benefit groups
        $selectedBenefits = array_column($this->benefitTypesModel->getGroups($benefitType->id), 'benefit_id');

        helper('form');
        
        $view = $this->viewPrefix . '_form_modal';
        $data = [
            'benefitType'      => $benefitType,
            'benefits'         => $benefits,
            'selectedBenefits' => $selectedBenefits,
            'adminLink'        => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Creates new or saves an edited benefit type.
     */
    public function save()
    {
        $benefitTypeId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($benefitTypeId ? 'edit/' . $benefitTypeId : 'create');

        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefitType = $benefitTypeId !== null
            ? $this->benefitTypesModel->find($benefitTypeId)
            : new BenefitType();

        if ($benefitType === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', ['Benefit Type']));
        }

        $benefitType->fill($this->request->getPost());

        if (empty($benefitType->hash_id)) {
            $benefitType->hash_id = $this->generateUniqueHashId();
        }

        $validation = Services::validation();
        $validation->setRules($this->benefitTypesModel->validationRules);

        if (! $validation->run($benefitType->toArray())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        if (! $this->benefitTypesModel->save($benefitType)) {
            return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
        }

        // Save many-to-many relationships
        $btId = $benefitType->id ?: $this->benefitTypesModel->getInsertID();
        $benefitIds = $this->request->getPost('benefit_ids') ?: [];
        $this->benefitTypesModel->saveGroups((int) $btId, $benefitIds);

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Benefit Type']));
    }

    public function show($hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }
        
        $benefitType = $this->benefitTypesModel->findByHashId($hashId);

        if (! $benefitType) {
            return redirect()->to($this->adminLink)->with('error', 'Benefit Type not found.');
        }

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_show_modal'
            : $this->viewPrefix . 'show';
        
        $data = [
            'benefitType' => $benefitType,
            'adminLink'   => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Load delete confirmation modal for a benefit type (HTMX).
     */
    public function deleteModal($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefitType = $this->benefitTypesModel->findByHashId($hashId);

        if (! $benefitType) {
            return redirect()->back()->with('error', 'Benefit Type not found.');
        }

        $view = $this->viewPrefix . '_delete_modal';
        $data = [
            'benefitType' => $benefitType,
            'adminLink'   => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Delete the specified benefit type.
     */
    public function delete($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefitType = $this->benefitTypesModel->findByHashId($hashId);

        if ($benefitType === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Benefit Type']));
        }

        if (! $this->benefitTypesModel->delete($benefitType->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', ['Benefit Type']));
    }

    /**
     * Generate a unique hash ID for benefit types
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
