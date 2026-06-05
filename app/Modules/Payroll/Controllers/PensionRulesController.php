<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Entities\PensionRule;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class PensionRulesController extends AdminController
{
    protected $pensionRulesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\PensionRules\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->pensionRulesModel = model($this->modelPrefix . 'PensionRulesModel');
        $this->adminLink = site_url(ADMIN_AREA . '/payroll/pension-rules/');
    }

    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $pensionRules = $this->pensionRulesModel->findAll();
        $view = $this->viewPrefix . 'index';
        $data = [
            'pensionRules' => $pensionRules,
            'adminLink'    => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the "new pension rule" form.
     */
    public function create()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $pensionRule = new PensionRule();
        helper('form');

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_form_modal'
            : $this->viewPrefix . 'form';
        $data = [
            'pensionRule' => $pensionRule,
            'adminLink'   => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the Edit form for a single pension rule.
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $pensionRule = $this->pensionRulesModel->where('hash_id', $hashId)->first();

        if ($pensionRule === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Pension Rule']));
        }

        helper('form');
        $view = $this->viewPrefix . '_form_modal';
        $data = [
            'pensionRule' => $pensionRule,
            'adminLink'   => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

       /**
     * Creates new or saves an edited pension rule.
     */
    public function save()
    {
        $pensionRuleId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($pensionRuleId ? 'edit/' . $pensionRuleId : 'create');

        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $pensionRule = $pensionRuleId !== null
            ? $this->pensionRulesModel->find($pensionRuleId)
            : new PensionRule();

        if ($pensionRule === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', ['Pension Rule']));
        }

        $pensionRule->fill($this->request->getPost());

        if (empty($pensionRule->hash_id)) {
            $pensionRule->hash_id = $this->generateUniqueHashId();
        }

        if (empty($pensionRule->rule_code) && 
            !empty($pensionRule->employee_contribution_rate) && 
            !empty($pensionRule->employer_contribution_rate)) {
            
            $totalRate = (int) round($pensionRule->employee_contribution_rate + $pensionRule->employer_contribution_rate);
            $baseCode = 'PR' . $totalRate;
            
            $ruleCode = $baseCode;
            $counter = 1;
            while ($this->pensionRulesModel->ruleCodeExists($ruleCode, $pensionRule->id)) {
                $ruleCode = $baseCode . '_' . $counter;
                $counter++;
            }
            
            $pensionRule->rule_code = $ruleCode;
        }

        $validation = Services::validation();
        $validation->setRules($this->pensionRulesModel->validationRules);

        if (! $validation->run($pensionRule->toArray())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        if (! $this->pensionRulesModel->save($pensionRule)) {
            return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Pension Rule']));
    }

    public function show($hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $pensionRule = $this->pensionRulesModel->where('hash_id', $hashId)->first();

        if (! $pensionRule) {
            return redirect()->to($this->adminLink)->with('error', 'Pension Rule not found.');
        }

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_show_modal'
            : $this->viewPrefix . 'show';
        $data = [
            'pensionRule' => $pensionRule,
            'adminLink'   => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Load delete confirmation modal for a pension rule (HTMX).
     */
    public function deleteModal($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $pensionRule = $this->pensionRulesModel->where('hash_id', $hashId)->first();

        if (! $pensionRule) {
            return redirect()->back()->with('error', 'Pension Rule not found.');
        }
        $view = $this->viewPrefix . '_delete_modal';
        $data = [
            'pensionRule' => $pensionRule,
            'adminLink'   => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Delete the specified pension rule.
     */
    public function delete($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $pensionRule = $this->pensionRulesModel->where('hash_id', $hashId)->first();

        if ($pensionRule === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Pension Rule']));
        }

        if (! $this->pensionRulesModel->delete($pensionRule->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', ['Pension Rule']));
    }

    /**
     * Generate a unique hash ID for pension rules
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
