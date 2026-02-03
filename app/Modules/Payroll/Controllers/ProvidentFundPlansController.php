<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Entities\ProvidentFundPlan;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class ProvidentFundPlansController extends AdminController
{
    protected $providentFundPlansModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\ProvidentFundPlans\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->providentFundPlansModel = model($this->modelPrefix . 'ProvidentFundPlansModel');
        $this->adminLink = site_url(ADMIN_AREA . '/payroll/provident-fund-plans/');
    }

    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $providentFundPlans = $this->providentFundPlansModel->findAll();
        $view = $this->viewPrefix . 'index';
        $data = [
            'providentFundPlans' => $providentFundPlans,
            'adminLink'          => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the "new provident fund plan" form.
     */
    public function create()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $providentFundPlan = new ProvidentFundPlan();
        helper('form');

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_form_modal'
            : $this->viewPrefix . 'form';
        $data = [
            'providentFundPlan' => $providentFundPlan,
            'adminLink'         => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the Edit form for a single provident fund plan.
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $providentFundPlan = $this->providentFundPlansModel->where('hash_id', $hashId)->first();

        if ($providentFundPlan === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Provident Fund Plan']));
        }

        helper('form');
        $view = $this->viewPrefix . '_form_modal';
        $data = [
            'providentFundPlan' => $providentFundPlan,
            'adminLink'         => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Creates new or saves an edited provident fund plan.
     */
    public function save()
    {
        $providentFundPlanId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($providentFundPlanId ? 'edit/' . $providentFundPlanId : 'create');

        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $providentFundPlan = $providentFundPlanId !== null
            ? $this->providentFundPlansModel->find($providentFundPlanId)
            : new ProvidentFundPlan();

        if ($providentFundPlan === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', ['Provident Fund Plan']));
        }

        $providentFundPlan->fill($this->request->getPost());

        if (empty($providentFundPlan->hash_id)) {
            $providentFundPlan->hash_id = $this->generateUniqueHashId();
        }

        $validation = Services::validation();
        $validation->setRules($this->providentFundPlansModel->validationRules);

        if (! $validation->run($providentFundPlan->toArray())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        if (! $this->providentFundPlansModel->save($providentFundPlan)) {
            return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Provident Fund Plan']));
    }

    public function show($hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }
        
        $providentFundPlan = $this->providentFundPlansModel->where('hash_id', $hashId)->first();

        if (! $providentFundPlan) {
            return redirect()->to($this->adminLink)->with('error', 'Provident Fund Plan not found.');
        }

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_show_modal'
            : $this->viewPrefix . 'show';
        $data = [
            'providentFundPlan' => $providentFundPlan,
            'adminLink'         => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Load delete confirmation modal for a provident fund plan (HTMX).
     */
    public function deleteModal($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $providentFundPlan = $this->providentFundPlansModel->where('hash_id', $hashId)->first();

        if (! $providentFundPlan) {
            return redirect()->back()->with('error', 'Provident Fund Plan not found.');
        }
        $view = $this->viewPrefix . '_delete_modal';
        $data = [
            'providentFundPlan' => $providentFundPlan,
            'adminLink'         => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Delete the specified provident fund plan.
     */
    public function delete($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $providentFundPlan = $this->providentFundPlansModel->where('hash_id', $hashId)->first();

        if ($providentFundPlan === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Provident Fund Plan']));
        }

        if (! $this->providentFundPlansModel->delete($providentFundPlan->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', ['Provident Fund Plan']));
    }

    /**
     * Generate a unique hash ID for provident fund plans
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
