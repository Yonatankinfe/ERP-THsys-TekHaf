<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Models\MedicalExcessModel;
use App\Modules\Hr\Models\EmployeesModel;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class MedicalExcessController extends AdminController
{
    protected $medicalExcessModel;
    protected $employeesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\\Modules\\Payroll\\Views\\MedicalExcess\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->medicalExcessModel = model(MedicalExcessModel::class);
        $this->employeesModel     = model(EmployeesModel::class);
        $this->adminLink          = site_url(ADMIN_AREA . '/payroll/medical-excess/');
    }

    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        if ($this->medicalExcessModel === null) {
            $this->medicalExcessModel = model(MedicalExcessModel::class);
        }

        $medicalExcess = $this->medicalExcessModel->getMedicalExcessWithEmployeeDetails();

        $view = $this->viewPrefix . 'index';
        $data = [
            'medicalExcess' => $medicalExcess,
            'adminLink'     => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function create()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $medicalExcess = (object) [
            'id' => null,
            'employee_id' => '',
            'opening_balance' => '',
            'current_balance' => '',
            'last_deduction_date' => '',
            'last_updated' => date('Y-m-d')
        ];

        $employees = $this->medicalExcessModel->db->query("
        SELECT e.id, u.first_name, u.last_name 
        FROM employees e 
        LEFT JOIN users u ON u.id = e.user_id  
        ORDER BY u.first_name, u.last_name
    ")->getResult();

        helper('form');

        $view = $this->viewPrefix . 'form';
        $data = [
            'medicalExcess' => $medicalExcess,
            'employees'     => $employees,
            'adminLink'     => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function edit($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $medicalExcess = $this->medicalExcessModel->where('hash_id', $hashId)->first();

        if ($medicalExcess === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Medical Excess']));
        }

        $employees = $this->medicalExcessModel->db->query("
        SELECT e.id, u.first_name, u.last_name 
        FROM employees e 
        LEFT JOIN users u ON u.id = e.user_id 
        ORDER BY u.first_name, u.last_name
    ")->getResult();
        $balanceStatuses = $this->medicalExcessModel->getBalanceStatuses();

        helper('form');

        $view = $this->viewPrefix . 'form';
        $data = [
            'medicalExcess'   => (object) $medicalExcess,
            'employees'       => $employees,
            'balanceStatuses' => $balanceStatuses,
            'adminLink'       => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function save()
    {
        $medicalExcessId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($medicalExcessId ? 'edit/' . $this->request->getPost('hash_id') : 'create');

        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $data = [
            'employee_id' => $this->request->getPost('employee_id'),
            'opening_balance' => $this->request->getPost('opening_balance'),
            'current_balance' => $this->request->getPost('current_balance'),
            'last_deduction_date' => $this->request->getPost('last_deduction_date') ?: null,
            'last_updated' => date('Y-m-d')
        ];

        if (!$medicalExcessId) {
            $data['hash_id'] = bin2hex(random_bytes(16));
        }

        $validation = Services::validation();
        $validation->setRules($this->medicalExcessModel->validationRules);

        if (! $validation->run($data)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        if ($medicalExcessId) {
            if (! $this->medicalExcessModel->update($medicalExcessId, $data)) {
                return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
            }
        } else {
            if (! $this->medicalExcessModel->insert($data)) {
                return redirect()->back()->withInput()->with('error', lang('Bonfire.unknownError'));
            }
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Medical Excess']));
    }

    public function show($hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $medicalExcess = $this->medicalExcessModel->getMedicalExcessWithEmployeeDetails();
        $medicalExcess = array_filter($medicalExcess, fn ($me) => $me['hash_id'] === $hashId);
        $medicalExcess = reset($medicalExcess);

        if (! $medicalExcess) {
            return redirect()->to($this->adminLink)->with('error', 'Medical Excess record not found.');
        }
        
        $view = $this->viewPrefix . 'show';
        $data = [
            'medicalExcess' => (object) $medicalExcess,
            'adminLink'     => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function delete($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $medicalExcess = $this->medicalExcessModel->where('hash_id', $hashId)->first();

        if ($medicalExcess === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Medical Excess']));
        }

        if (! $this->medicalExcessModel->delete($medicalExcess['id'])) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', ['Medical Excess']));
    }

    /**
     * AJAX endpoint for balance calculations
     */
    public function calculateBalance()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['error' => 'Invalid request']);
        }

        $employeeId = $this->request->getPost('employee_id');
        $deductionAmount = (float) $this->request->getPost('deduction_amount');

        if (!$employeeId || $deductionAmount <= 0) {
            return $this->response->setJSON(['error' => 'Invalid parameters']);
        }

        $medicalExcess = $this->medicalExcessModel->where('employee_id', $employeeId)->first();

        if (!$medicalExcess) {
            return $this->response->setJSON(['error' => 'No medical excess record found for this employee']);
        }

        $newBalance = max(0, $medicalExcess['current_balance'] - $deductionAmount);

        return $this->response->setJSON([
            'success' => true,
            'current_balance' => number_format($medicalExcess['current_balance'], 2),
            'new_balance' => number_format($newBalance, 2),
            'deduction_amount' => number_format($deductionAmount, 2)
        ]);
    }
}
