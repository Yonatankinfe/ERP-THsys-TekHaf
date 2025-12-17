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
        $this->adminLink = site_url(ADMIN_AREA . '/payroll/benefit-types/');
    }

    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefitTypes = $this->benefitTypesModel->findAll();

        return $this->render($this->viewPrefix . 'index', [
            'benefitTypes' => $benefitTypes,
            'adminLink'    => $this->adminLink,
        ]);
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
        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'benefitType' => $benefitType,
            'adminLink'   => $this->adminLink,
        ]);
    }

    /**
     * Display the Edit form for a single benefit type.
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefitType = $this->benefitTypesModel->where('hash_id', $hashId)->first();

        if ($benefitType === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Benefit Type']));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'benefitType' => $benefitType,
            'adminLink'   => $this->adminLink,
        ]);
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

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Benefit Type']));
    }

    public function show($hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }
        
        $benefitType = $this->benefitTypesModel->where('hash_id', $hashId)->first();

        if (!$benefitType) {
            return redirect()->to($this->adminLink)->with('error', 'Benefit Type not found.');
        }

        return $this->render($this->viewPrefix . 'show', [
            'benefitType' => $benefitType,
            'adminLink'   => $this->adminLink,
        ]);
    }

    /**
     * Delete the specified benefit type.
     */
    public function delete($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $benefitType = $this->benefitTypesModel->where('hash_id', $hashId)->first();

        if ($benefitType === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Benefit Type']));
        }

        if (! $this->benefitTypesModel->delete($benefitType->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', ['Benefit Type']));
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
