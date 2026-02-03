<?php

namespace App\Modules\Loans\Controllers;

use App\Modules\Loans\Models\LoanPoliciesModel;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use Psr\Log\LoggerInterface;

class LoanPoliciesController extends AdminController
{
    protected $loanPoliciesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\\Modules\\Loans\\Views\\loan_policies\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);

        $this->loanPoliciesModel = new LoanPoliciesModel();
        $this->adminLink         = site_url(ADMIN_AREA . '/loans/policies/');
    }

    public function index()
    {
        if (! auth()->user()->can('loans.settings')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $policies = $this->loanPoliciesModel->orderBy('loan_type', 'ASC')->findAll();

        return $this->render($this->viewPrefix . 'index', [
            'policies'  => $policies,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function create()
    {
        if (! auth()->user()->can('loans.settings')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $policy = [
            'id'                                   => null,
            'loan_type'                            => '',
            'description'                          => '',
            'interest_rate'                        => 0,
            'min_service_months'                   => 0,
            'max_principal_salary_multiplier'      => null,
            'max_principal_amount'                 => null,
            'min_principal_amount'                 => null,
            'max_repayment_months'                 => null,
            'max_active_loans'                     => null,
            'max_monthly_deduction_percent_of_salary' => null,
            'allow_renewal'                        => 0,
            'min_paid_percent_for_renewal'         => null,
            'requires_guarantor'                   => 0,
            'min_guarantors'                       => 0,
            'max_guarantors'                       => null,
        ];

        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'policy'    => (object) $policy,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function edit(int $id)
    {
        if (! auth()->user()->can('loans.settings')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $policy = $this->loanPoliciesModel->find($id);

        if ($policy === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan policy']));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'policy'    => (object) $policy,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function save()
    {
        $id         = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($id ? 'edit/' . $id : 'create');

        if (! auth()->user()->can('loans.settings')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $data = [
            'id'                                   => $id ?: null,
            'loan_type'                            => trim((string) $this->request->getPost('loan_type')),
            'description'                          => (string) $this->request->getPost('description'),
            'interest_rate'                        => $this->request->getPost('interest_rate') !== '' ? (float) $this->request->getPost('interest_rate') : null,
            'min_service_months'                   => $this->request->getPost('min_service_months') !== '' ? (int) $this->request->getPost('min_service_months') : null,
            'max_principal_salary_multiplier'      => $this->request->getPost('max_principal_salary_multiplier') !== '' ? (float) $this->request->getPost('max_principal_salary_multiplier') : null,
            'max_principal_amount'                 => $this->request->getPost('max_principal_amount') !== '' ? (float) $this->request->getPost('max_principal_amount') : null,
            'min_principal_amount'                 => $this->request->getPost('min_principal_amount') !== '' ? (float) $this->request->getPost('min_principal_amount') : null,
            'max_repayment_months'                 => $this->request->getPost('max_repayment_months') !== '' ? (int) $this->request->getPost('max_repayment_months') : null,
            'max_active_loans'                     => $this->request->getPost('max_active_loans') !== '' ? (int) $this->request->getPost('max_active_loans') : null,
            'max_monthly_deduction_percent_of_salary' => $this->request->getPost('max_monthly_deduction_percent_of_salary') !== '' ? (float) $this->request->getPost('max_monthly_deduction_percent_of_salary') : null,
            'allow_renewal'                        => $this->request->getPost('allow_renewal') ? 1 : 0,
            'min_paid_percent_for_renewal'         => $this->request->getPost('min_paid_percent_for_renewal') !== '' ? (float) $this->request->getPost('min_paid_percent_for_renewal') : null,
            'requires_guarantor'                   => $this->request->getPost('requires_guarantor') ? 1 : 0,
            'min_guarantors'                       => $this->request->getPost('min_guarantors') !== '' ? (int) $this->request->getPost('min_guarantors') : null,
            'max_guarantors'                       => $this->request->getPost('max_guarantors') !== '' ? (int) $this->request->getPost('max_guarantors') : null,
            'requires_supervisor_approval'         => $this->request->getPost('requires_supervisor_approval') ? 1 : 0,
            'requires_dept_head_approval'          => $this->request->getPost('requires_dept_head_approval') ? 1 : 0,
            'requires_hr_approval'                 => $this->request->getPost('requires_hr_approval') ? 1 : 0,
            'requires_finance_approval'            => $this->request->getPost('requires_finance_approval') ? 1 : 0,
            'requires_management_approval'         => $this->request->getPost('requires_management_approval') ? 1 : 0,
            'amount_threshold_for_dept_head'       => $this->request->getPost('amount_threshold_for_dept_head') !== '' ? (float) $this->request->getPost('amount_threshold_for_dept_head') : null,
            'amount_threshold_for_management'      => $this->request->getPost('amount_threshold_for_management') !== '' ? (float) $this->request->getPost('amount_threshold_for_management') : null,
        ];

        $validation = Services::validation();
        $validation->setRules($this->loanPoliciesModel->validationRules);

        if (! $validation->run($data)) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        if ($id) {
            if (! $this->loanPoliciesModel->update($id, $data)) {
                return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.unknownError'));
            }
        } else {
            if (! $this->loanPoliciesModel->insert($data)) {
                return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.unknownError'));
            }
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Loan policy']));
    }

    public function delete(int $id)
    {
        if (! auth()->user()->can('loans.settings')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $policy = $this->loanPoliciesModel->find($id);

        if ($policy === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan policy']));
        }

        if (! $this->loanPoliciesModel->delete($id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', ['Loan policy']));
    }
}
