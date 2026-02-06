<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Entities\IncomeTaxRule;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class IncomeTaxRulesController extends AdminController
{
    protected $incomeTaxRulesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\IncomeTaxRules\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->incomeTaxRulesModel = model($this->modelPrefix . 'IncomeTaxRulesModel');
        $this->adminLink           = site_url(ADMIN_AREA . '/payroll/income-tax-rules/');
    }

    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $incomeTaxRules = $this->incomeTaxRulesModel->orderBy('min_amount', 'ASC')->findAll();
        
        $view = $this->viewPrefix . 'index';
        $data = [
            'incomeTaxRules' => $incomeTaxRules,
            'adminLink'      => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the "new income tax rule" form.
     */
    public function create()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $incomeTaxRule = new IncomeTaxRule();
        helper('form');

        $view = $this->viewPrefix . '_form_modal';
        $data = [
            'incomeTaxRule' => $incomeTaxRule,
            'adminLink'     => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the Edit form for a single income tax rule.
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $incomeTaxRule = $this->incomeTaxRulesModel->where('hash_id', $hashId)->first();

        if ($incomeTaxRule === null) {
            return redirect()->back()->with('error', lang('IncomeTaxRules.incomeTaxRuleNotFound'));
        }

        helper('form');

        $view = $this->viewPrefix . '_form_modal';
        $data = [
            'incomeTaxRule' => $incomeTaxRule,
            'adminLink'     => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Creates new or saves an edited income tax rule.
     */
    public function save()
    {
        $incomeTaxRuleId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($incomeTaxRuleId ? 'edit/' . $incomeTaxRuleId : 'create');

        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $incomeTaxRule = $incomeTaxRuleId !== null
            ? $this->incomeTaxRulesModel->find($incomeTaxRuleId)
            : new IncomeTaxRule();

        if ($incomeTaxRule === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('IncomeTaxRules.incomeTaxRuleNotFound'));
        }

        $postData = $this->request->getPost();
        
        if (empty($postData['max_amount'])) {
            $postData['max_amount'] = null;
        }

        $minAmount = (float) $postData['min_amount'];
        $maxAmount = !empty($postData['max_amount']) ? (float) $postData['max_amount'] : null;
        
        if ($maxAmount !== null && $maxAmount <= $minAmount) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('IncomeTaxRules.maxAmountMustBeGreater'));
        }

        $incomeTaxRule->fill($postData);

        if (empty($incomeTaxRule->hash_id)) {
            $incomeTaxRule->hash_id = $this->generateUniqueHashId();
        }

        if ($this->incomeTaxRulesModel->hasOverlappingRanges($minAmount, $maxAmount, $incomeTaxRuleId)) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('IncomeTaxRules.overlappingRanges'));
        }

        $validation = Services::validation();
        $validation->setRules($this->incomeTaxRulesModel->validationRules);

        if (! $validation->run($postData)) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        if (! $this->incomeTaxRulesModel->save($incomeTaxRule)) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('IncomeTaxRules.saveFailed'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('IncomeTaxRules.incomeTaxRuleCreated'));
    }

    /**
     * Generate a unique hash ID for income tax rules
     *
     * @return string A unique hexadecimal hash ID.
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);
        return $hashId;
    }

    public function show($hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $incomeTaxRule = $this->incomeTaxRulesModel->where('hash_id', $hashId)->first();

        if (! $incomeTaxRule) {
            return redirect()->to($this->adminLink)->with('error', lang('IncomeTaxRules.incomeTaxRuleNotFound'));
        }

        $view = $this->viewPrefix . '_show_modal';
        $data = [
            'incomeTaxRule' => $incomeTaxRule,
            'adminLink'     => $this->adminLink,
        ];

        return $this->render($view, $data);
    }
 public function deleteModal($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $incomeTaxRule = $this->incomeTaxRulesModel->where('hash_id', $hashId)->first();

        if (! $incomeTaxRule) {
            return redirect()->back()->with('error', 'Tax rule not found.');
        }

        $view = $this->viewPrefix . '_delete_modal';
        $data = [
            'incomeTaxRule' => $incomeTaxRule,
            'adminLink'     => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Delete the specified income tax rule.
     */
    public function delete($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $incomeTaxRule = $this->incomeTaxRulesModel->where('hash_id', $hashId)->first();

        if ($incomeTaxRule === null) {
            return redirect()->back()->with('error', lang('IncomeTaxRules.incomeTaxRuleNotFound'));
        }

        if (! $this->incomeTaxRulesModel->delete($incomeTaxRule->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('IncomeTaxRules.incomeTaxRuleDeleted'));
    }
}
