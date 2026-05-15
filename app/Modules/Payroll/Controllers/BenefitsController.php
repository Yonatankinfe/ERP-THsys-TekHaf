<?php

namespace App\Modules\Payroll\Controllers;

use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use Psr\Log\LoggerInterface;

class BenefitsController extends AdminController
{
    protected $benefitsModel;
    protected $benefitTypesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\Benefits\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    private function findBenefitByHashOrId(string $hashOrId)
    {
        if ($hashOrId !== '' && ctype_digit($hashOrId)) {
            return $this->benefitsModel->find((int) $hashOrId);
        }

        return $this->benefitsModel->findByHashId($hashOrId);
    }

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);

        $this->benefitsModel = model($this->modelPrefix . 'BenefitsModel');
        $this->benefitTypesModel = model($this->modelPrefix . 'BenefitTypesModel');
        $this->adminLink     = site_url(ADMIN_AREA . '/payroll/benefits/');
    }

    public function index()
    {
        if (! auth()->user()->can('benefits.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefits = $this->benefitsModel->findAll();

        $view = $this->viewPrefix . 'index';
        $data = [
            'benefits'  => $benefits,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function create()
    {
        if (! auth()->user()->can('benefits.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        helper('form');

        $benefit = (object) [
            'id'          => null,
            'hash_id'     => null,
            'name'        => null,
            'description' => null,
            'include_in'  => null,
            'status'      => 'Active',
        ];

        // Get all benefit types for selection
        $allBenefitTypes = $this->benefitTypesModel->orderBy('name', 'ASC')->findAll();

        $view = $this->viewPrefix . '_form_modal';

        $data = [
            'benefit'         => $benefit,
            'allBenefitTypes' => $allBenefitTypes,
            'selectedItems'   => [],
            'adminLink'       => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function edit(string $hashOrId)
    {
        if (! auth()->user()->can('benefits.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefit = $this->findBenefitByHashOrId($hashOrId);

        if ($benefit === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Benefit']));
        }

        // Get all benefit types for selection
        $allBenefitTypes = $this->benefitTypesModel->orderBy('name', 'ASC')->findAll();
        // Get currently associated benefit types
        $selectedItems = array_column($this->benefitsModel->getItems((int) $benefit->id), 'benefit_type_id');

        helper('form');

        $view = $this->viewPrefix . '_form_modal';
        $data = [
            'benefit'         => $benefit,
            'allBenefitTypes' => $allBenefitTypes,
            'selectedItems'   => $selectedItems,
            'adminLink'       => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function save()
    {
        $benefitId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($benefitId ? 'edit/' . $benefitId : 'create');

        if (! auth()->user()->can('benefits.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefit = $benefitId !== null
            ? $this->benefitsModel->find($benefitId)
            : (object) [];

        if ($benefit === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', ['Benefit']));
        }

        $payload = [
            'id'          => $benefitId,
            'hash_id'     => $this->request->getPost('hash_id'),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'include_in'  => $this->request->getPost('include_in') ? implode(',', $this->request->getPost('include_in')) : null,
            'status'      => $this->request->getPost('status'),
        ];

        $validation = Services::validation();
        $validation->setRules($this->benefitsModel->validationRules);

        if (! $validation->run($payload)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        if (! $this->benefitsModel->save($payload)) {
            return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
        }

        // Save many-to-many relationships
        $bId = $benefitId ?: $this->benefitsModel->getInsertID();
        $itemIds = $this->request->getPost('item_ids') ?: [];
        $this->benefitsModel->saveItems((int) $bId, $itemIds);

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Benefit']));
    }

    public function show(string $hashOrId)
    {
        if (! auth()->user()->can('benefits.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefit = $this->findBenefitByHashOrId($hashOrId);

        if ($benefit === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Benefit']));
        }

        $view = $this->viewPrefix . '_show_modal';

        $benefitTypes = [];
        if (! empty($benefit->id ?? null)) {
            $benefitTypes = $this->benefitTypesModel->getByBenefitId((int) $benefit->id);
        }

        $data = [
            'benefit'      => $benefit,
            'benefitTypes' => $benefitTypes,
            'adminLink'    => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function deleteModal(string $hashOrId)
    {
        if (! auth()->user()->can('benefits.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefit = $this->findBenefitByHashOrId($hashOrId);

        if ($benefit === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Benefit']));
        }

        $view = $this->viewPrefix . '_delete_modal';
        $data = [
            'benefit'   => $benefit,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function delete(string $hashOrId = null)
    {
        if (! auth()->user()->can('benefits.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefit = $this->findBenefitByHashOrId($hashOrId);

        if ($benefit === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Benefit']));
        }

        if (! $this->benefitsModel->delete($benefit->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', ['Benefit']));
    }
}
