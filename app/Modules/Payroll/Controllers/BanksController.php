<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Entities\Bank;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class BanksController extends AdminController
{
    protected $banksModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\Banks\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->banksModel = model($this->modelPrefix . 'BanksModel');
        $this->adminLink  = site_url(ADMIN_AREA . '/payroll/banks/');
    }

    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $banks = $this->banksModel->findAll();
        
        $view = $this->viewPrefix . 'index';
        $data = [
            'banks'     => $banks,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the "new bank" form.
     */
    public function create()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $bank = new Bank();
        helper('form');

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_form_modal'
            : $this->viewPrefix . 'form';
        
        $data = [
            'bank'      => $bank,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Load delete confirmation modal for a bank (HTMX).
     */
    public function deleteModal($hash_id)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $bank = $this->banksModel->findByHashId($hash_id);

        if (! $bank) {
            return redirect()->back()->with('error', 'Bank not found.');
        }

        $view = $this->viewPrefix . '_delete_modal';
        $data = [
            'bank'      => $bank,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the Edit form for a single bank.
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $bank = $this->banksModel->findByHashId($hashId);

        if ($bank === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Bank']));
        }

        helper('form');

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_form_modal'
            : $this->viewPrefix . 'form';
        
        $data = [
            'bank'      => $bank,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Creates new or saves an edited bank.
     */
    public function save()
    {
        $bankId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($bankId ? 'edit/' . $bankId : 'create');

        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $bank = $bankId !== null
            ? $this->banksModel->find($bankId)
            : new Bank();

        if ($bank === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', ['Bank']));
        }

        $bank->fill($this->request->getPost());

        if (empty($bank->hash_id)) {
            $bank->hash_id = $this->generateUniqueHashId();
        }

        $validation = Services::validation();
        $validation->setRules($this->banksModel->validationRules);

        if (! $validation->run($bank->toArray())) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        if ($bank->hasChanged('bank_name') || $bank->hasChanged('status') || empty($bank->id)) {
            $this->banksModel->save($bank);
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceSaved', ['Bank']));
    }

    public function show($hash_id)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $bank = $this->banksModel->where('hash_id', $hash_id)->first();

        if (! $bank) {
            return redirect()->to($this->adminLink)->with('error', 'Bank not found.');
        }

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_show_modal'
            : $this->viewPrefix . 'show';
        
        $data = [
            'bank'      => $bank,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Delete the specified bank.
     */
    public function delete($hash_id)
    {
        if (! auth()->user()->can('payroll.delete')) {
            
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $bank = $this->banksModel->where('hash_id', $hash_id)->first();

        if ($bank === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', ['Bank']));
        }

        if (! $this->banksModel->delete($bank->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', ['Bank']));
    }

    /**
     * Debug method - remove after fixing the issue
     */
    public function debug()
    {
        $banks = $this->banksModel->findAll();
        echo "<h3>All Banks with Hash IDs:</h3>";
        foreach ($banks as $bank) {
            echo "ID: {$bank->id} | Hash ID: " . ($bank->hash_id ?? 'NULL') . " | Name: {$bank->bank_name}<br>";
        }
        die();
    }

    /**
     * Generate a unique hash ID for banks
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
