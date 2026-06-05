<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Models\LoansModel;
use App\Modules\Hr\Models\EmployeesModel;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class LoansController extends AdminController
{
    protected $loansModel;
    protected $employeesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\Loans\\';
    protected $modelPrefix = 'App\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->loansModel = model($this->modelPrefix . 'LoansModel');
        $this->employeesModel = model(EmployeesModel::class);
        $this->adminLink = site_url(ADMIN_AREA . '/payroll/loans/');
    }

    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $loans = $this->loansModel->getLoansWithEmployeeDetails();
        
        $view = $this->viewPrefix . 'index';
        $data = [
            'loans'     => $loans,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function create()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $loan = (object) [
            'id' => null,
            'employee_id' => '',
            'loan_type' => '',
            'principal_amount' => '',
            'interest_rate' => '0',
            'total_installments' => '',
            'monthly_payment' => '',
            'start_date' => date('Y-m-d'),
            'status' => 'Active'
        ];

        $employees = $this->loansModel->db->query("
        SELECT e.id, u.first_name, u.last_name 
        FROM employees e 
        LEFT JOIN users u ON u.id = e.user_id  
        ORDER BY u.first_name, u.last_name
    ")->getResult();
        $loanTypes = $this->loansModel->getLoanTypes();

        helper('form');
        
        $view = $this->viewPrefix . 'form';
        $data = [
            'loan'      => $loan,
            'employees' => $employees,
            'loanTypes' => $loanTypes,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function edit($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $loan = $this->loansModel->where('hash_id', $hashId)->first();

        if ($loan === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan']));
        }

        $employees = $this->loansModel->db->query("
        SELECT e.id, u.first_name, u.last_name 
        FROM employees e 
        LEFT JOIN users u ON u.id = e.user_id 
        ORDER BY u.first_name, u.last_name
    ")->getResult();
            $loanTypes = $this->loansModel->getLoanTypes();
        $loanStatuses = $this->loansModel->getLoanStatuses();

        helper('form');
        
        $view = $this->viewPrefix . 'form';
        $data = [
            'loan'         => (object) $loan,
            'employees'    => $employees,
            'loanTypes'    => $loanTypes,
            'loanStatuses' => $loanStatuses,
            'adminLink'    => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function save()
    {
        $loanId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($loanId ? 'edit/' . $this->request->getPost('hash_id') : 'create');

        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $data = [
            'employee_id' => $this->request->getPost('employee_id'),
            'loan_type' => $this->request->getPost('loan_type'),
            'principal_amount' => $this->request->getPost('principal_amount'),
            'interest_rate' => $this->request->getPost('interest_rate') ?: 0,
            'total_installments' => $this->request->getPost('total_installments'),
            'monthly_payment' => $this->request->getPost('monthly_payment'),
            'start_date' => $this->request->getPost('start_date'),
            'status' => $this->request->getPost('status') ?: 'Active'
        ];

        if (!$loanId) {
            $data['hash_id'] = bin2hex(random_bytes(16));
        }

        $validation = Services::validation();
        $validation->setRules($this->loansModel->validationRules);

        if (! $validation->run($data)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        if ($loanId) {
            if (! $this->loansModel->update($loanId, $data)) {
                return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
            }
        } else {
            if (! $this->loansModel->insert($data)) {
                return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
            }
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Loan']));
    }
    public function show($hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }
    
        $loan = $this->loansModel->getLoansWithEmployeeDetails();
        $loan = array_filter($loan, fn ($l) => $l['hash_id'] === $hashId);
        $loan = reset($loan);
    
        if (!$loan) {
            return redirect()->to($this->adminLink)->with('error', 'Loan not found.');
        }
    
        $view = $this->viewPrefix . 'show';
        $data = [
            'loan'      => (object) $loan,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }
    public function delete($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $loan = $this->loansModel->where('hash_id', $hashId)->first();

        if ($loan === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Loan']));
        }

        if (! $this->loansModel->delete($loan['id'])) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', ['Loan']));
    }

    /**
     * View loan transactions
     */
    public function transactions(string $hashId)
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // Get loan details
        $loan = $this->loansModel->where('hash_id', $hashId)->first();
        
        if (! $loan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $employee = $this->employeesModel->find($loan['employee_id']);

        $db = \Config\Database::connect();
        $transactions = $db->table('loan_transactions')
            ->where('loan_id', $loan['id'])
            ->orderBy('transaction_date', 'DESC')
            ->orderBy('installment_number', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($transactions as &$transaction) {
            if ($transaction['payroll_period_id']) {
                $period = $db->table('payroll_periods')
                    ->select('period_name')
                    ->where('id', $transaction['payroll_period_id'])
                    ->get()
                    ->getRowArray();
                $transaction['period_name'] = $period['period_name'] ?? 'N/A';
            } else {
                $transaction['period_name'] = 'N/A';
            }
        }

        $view = $this->viewPrefix . 'transactions';
        $data = [
            'loan'         => $loan,
            'employee'     => $employee,
            'transactions' => $transactions,
            'adminLink'    => $this->adminLink,
        ];

        return $this->render($view, $data);
    }
}
