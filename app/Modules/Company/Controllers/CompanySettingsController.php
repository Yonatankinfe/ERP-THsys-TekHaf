<?php

namespace App\Modules\Company\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use App\Modules\Documents\Models\DocumentTypeModel;
use App\Modules\Documents\Models\DocumentsModel;
use App\Modules\Documents\Services\DocumentsService;
use App\Modules\Company\Models\CompanyModel;
use App\Modules\Company\Models\LeaveTypeModel;
use App\Modules\Company\Models\CompanyWorkSettingsModel;
use App\Modules\Company\Models\PositionsModel;
use App\Modules\Company\Models\SuccessionRulesModel;
use App\Modules\Payroll\Models\BanksModel;
use App\Modules\Company\Models\JobSettingsModel;
use App\Modules\Company\Models\HolidaysModel;
use App\Modules\Company\Models\CompanyBankModel;


class CompanySettingsController extends AdminController
{
    protected $theme      = 'Admin';
    protected $adminLink;
    protected $viewPrefix = 'App\Modules\Company\Views\\';
    protected $successionRulesLink;
    protected $companyModel;
    protected $leaveModel;
    protected $workSettingsModel;
    protected $banksModel;
    protected $documentTypeModel;
    protected $documentsService;
    protected $documentsModel;
    protected $JobSettingsModel;
    protected $SuccessionRulesModel;
    protected $WorkSettingsModel;
    protected $holidaysModel;
    protected $workSettingsLink;
    protected $jobSettingsModel;
    protected $jobSettingsLink;
    protected $PositionsModel;
    protected $companyBankModel;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink         = site_url(ADMIN_AREA . '/settings/company/');
        $this->workSettingsLink = site_url(ADMIN_AREA . '/settings/company/work-settings/');
        $this->jobSettingsLink     = site_url(ADMIN_AREA . '/settings/company/job-settings/');
        $this->successionRulesLink = site_url(ADMIN_AREA . '/settings/company/');
        $this->companyModel      = new CompanyModel();
        $this->leaveModel        = new LeaveTypeModel();
        $this->workSettingsModel = new CompanyWorkSettingsModel();
        $this->banksModel        = new BanksModel();
        $this->documentTypeModel = new DocumentTypeModel();
        $this->documentsService  = new DocumentsService();
        $this->documentsModel    = new DocumentsModel();
        $this->JobSettingsModel = new JobSettingsModel();
        $this->SuccessionRulesModel = new SuccessionRulesModel();
        $this->WorkSettingsModel = new CompanyWorkSettingsModel();
        $this->jobSettingsModel = new JobSettingsModel();
        $this->PositionsModel = new PositionsModel();
        $this->holidaysModel = new HolidaysModel();
        $this->companyBankModel = new CompanyBankModel();

    }

    /**
     * Display the Company settings page.
     * 
     * @return string
     */
    public function index()
    {
        
        $adminLink        = $this->adminLink;

        // Try to load the first (and only) row from `company`
        $company      = $this->companyModel->orderBy('id', 'DESC')->first();
        $leave        = $this->leaveModel->findall();
        $workSettings = $this->workSettingsModel->findall();
        $banks        = $this->banksModel->findAll();
        //$documenTypes = $this->documentTypeModel->findall();
        $holidaysModel = $this->holidaysModel->findAll();
        $workSettings = $this->WorkSettingsModel->findall();
        $successionRulesLink = site_url(ADMIN_AREA . '/settings/company/succession-rules/');
        $successionRules = $this->SuccessionRulesModel->getActiveRulesWithPositions();
        $jobSettings     = $this->JobSettingsModel->getSettings();

        $companyDocuments = [];
        if ($company) {

            $companyDocuments = $this->documentsModel->getCompanyDocuments($company->id);
        }

        $companyBanks = [];
        if ($company) {
            $companyBanks = $this->companyBankModel->getCompanyBanksWithDetails((int) $company->id);
        }

        $data = [
            'config'            => config('Company'),
            'activeTab'         => setting('Company.protocol') ?? 'smtp',
            'leave'             => $leave,
            'workSettings'      => $workSettings,
            'successionRules'   => $successionRules,
            'jobSettings'        => $jobSettings,
            'banks'             => $banks,
            'holidaysModel'     => $holidaysModel,
            //'documenTypes'      => $documenTypes,
            'companyDocuments'  => $companyDocuments,
            'companyBanks'      => $companyBanks,
            'adminLink'         => $this->adminLink,
            'successionRulesLink' =>$successionRulesLink,
            'workSettingsLink'  => $this->workSettingsLink,
            'company'           => $company, 
            'jobSettingsLink'   => $this->jobSettingsLink,

        ];

        $view = $this->viewPrefix . 'company_settings';

        return $this->render($view,$data);
    }

    public function addCompanyBankModal()
    {
        $company = $this->companyModel->orderBy('id', 'DESC')->first();

        if (! $company) {
            return redirect()->back()->with('error', 'Company record not found. Save company settings first.');
        }

        $banks = $this->banksModel->findAll();

        helper('form');

        $data = [
            'banks'     => $banks,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_add_company_bank';

        return $this->render($view, $data);
    }

    public function addCompanyBank()
    {
        $company = $this->companyModel->orderBy('id', 'DESC')->first();

        if (! $company) {
            return redirect()->back()->with('error', 'Company record not found. Save company settings first.');
        }

        $rules = [
            'bank_id'         => 'required|integer',
            'account_number'  => 'required|string|min_length[5]|max_length[50]',
            'branch_name'     => 'permit_empty|string|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'hash_id'         => $this->generateUniqueHashId(),
            'company_id'      => (int) $company->id,
            'bank_id'         => (int) $this->request->getPost('bank_id'),
            'account_number'  => (string) $this->request->getPost('account_number'),
            'branch_name'     => (string) $this->request->getPost('branch_name') ?: null,
        ];

        if (! $this->companyBankModel->insert($data)) {
            return redirect()->back()->withInput()->with('error', 'Company bank could not be saved.');
        }

        return redirect()->to($this->adminLink)->with('message', 'Company bank saved successfully.');
    }

    public function editCompanyBankModal(string $hashId)
    {
        $bankAccount = $this->companyBankModel->findByHashId($hashId);

        if (! $bankAccount) {
            return redirect()->to($this->adminLink)->with('error', 'Company bank not found.');
        }

        $banks = $this->banksModel->findAll();

        helper('form');

        $view = $this->viewPrefix . '_edit_company_bank';

        $data = [
            'bankAccount' => $bankAccount,
            'banks'       => $banks,
            'adminLink'   => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function editCompanyBank(string $hashId)
    {
        $bankAccount = $this->companyBankModel->findByHashId($hashId);

        if (! $bankAccount) {
            return redirect()->to($this->adminLink)->with('error', 'Company bank not found.');
        }

        $rules = [
            'bank_id'         => 'required|integer',
            'account_number'  => 'required|string|min_length[5]|max_length[50]',
            'branch_name'     => 'permit_empty|string|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'bank_id'         => (int) $this->request->getPost('bank_id'),
            'account_number'  => (string) $this->request->getPost('account_number'),
            'branch_name'     => (string) $this->request->getPost('branch_name') ?: null,
        ];

        if (! $this->companyBankModel->update((int) ($bankAccount->id ?? 0), $data)) {
            return redirect()->back()->withInput()->with('error', 'Company bank could not be updated.');
        }

        return redirect()->to($this->adminLink)->with('message', 'Company bank updated successfully.');
    }

    public function deleteCompanyBank(string $hashId)
    {
        $bankAccount = $this->companyBankModel->findByHashId($hashId);

        if (! $bankAccount) {
            return redirect()->to($this->adminLink)->with('error', 'Company bank not found.');
        }

        $bankName = null;
        try {
            $bank = $this->banksModel->find((int) ($bankAccount->bank_id ?? 0));
            if ($bank) {
                $bankName = is_array($bank) ? ($bank['name'] ?? $bank['bank_name'] ?? null) : ($bank->name ?? $bank->bank_name ?? null);
            }
        } catch (\Throwable $e) {
        }

        helper('form');

        $view = $this->viewPrefix . '_remove_company_bank';

        $data = [
            'bankAccount' => $bankAccount,
            'bankName'    => $bankName,
            'adminLink'   => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function removeCompanyBank(string $hashId)
    {
        $bankAccount = $this->companyBankModel->findByHashId($hashId);

        if (! $bankAccount) {
            return redirect()->to($this->adminLink)->with('error', 'Company bank not found.');
        }

        if (! $this->companyBankModel->delete((int) ($bankAccount->id ?? 0))) {
            return redirect()->back()->withInput()->with('error', 'Company bank could not be removed.');
        }

        return redirect()->to($this->adminLink)->with('message', 'Company bank removed successfully.');
    }

    /**
     * HTMX endpoint: show modal to add a new company document.
     * 
     * @return string
     * 
     */
    public function addCompanyDocumentModal()
    {
        $company = $this->companyModel->orderBy('id', 'DESC')->first();

        if (! $company) {
            return redirect()->back()->with('error', 'Company record not found. Save company settings first.');
        }

        $documenTypes = $this->documentTypeModel->findAll();

        helper('form');

        $data = [
            'documenTypes' => $documenTypes,
            'adminLink'    => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_add_company_document';
        return $this->render($view,$data);
    }

    /**
     * Handle upload of a company-related document via the shared Documents module.
     * 
     * @return RedirectResponse
     * 
     */
    public function addCompanyDocument()
    {
        $company = $this->companyModel->orderBy('id', 'DESC')->first();

        if (! $company) {
            return redirect()->back()->with('error', 'Company record not found. Save company settings first.');
        }

        $rules = [
            'title'            => 'required|string|min_length[2]',
            'document_type_id' => 'required|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('document_file');

        try {
            $this->documentsService->upload(
                'company_informations',
                $company->id,
                (int) $this->request->getPost('document_type_id'),
                $file,
                [
                    'title' => $this->request->getPost('title'),
                ]
            );
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Company document upload failed.');
        }

        return redirect()->to($this->adminLink)->with('message', 'Company document uploaded successfully.');
    }

    /**
     * HTMX endpoint: show modal to edit an existing company document.
     * 
     * @param string $hashId
     * @return string
     */
    public function editCompanyDocumentModal(string $hashId)
    {
        $document = $this->documentsModel->getDocumentByHashId($hashId);

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Company document not found.');
        }

        $documenTypes = $this->documentTypeModel->findAll();

        helper('form');

        $view = $this->viewPrefix . '_edit_company_document';

        $data = [
            'document'     => $document,
            'documenTypes' => $documenTypes,
            'adminLink'    => $this->adminLink,
        ];

        return $this->render($view,$data);
    }

    /**
     * Handle update of an existing company document (metadata and optional file)
     * 
     * @param string $hashId
     * @return RedirectResponse
     */
    public function editCompanyDocument(string $hashId)
    {
        $document = $this->documentsModel->getDocumentByHashId($hashId);

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Company document not found.');
        }

        $rules = [
            'title'            => 'required|string|min_length[2]',
            'document_type_id' => 'required|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $documentTypeId = (int) $this->request->getPost('document_type_id');
        $docType        = $this->documentTypeModel->find($documentTypeId);

        $data = [
            'title'            => $this->request->getPost('title'),
            'document_type_id' => $documentTypeId,
            'document_type'    => $docType->name ?? $document->document_type,
        ];

        $file = $this->request->getFile('document_file');

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/documents';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);

            $relativePath = 'uploads/documents/' . $newName;
            $data['path'] = $relativePath;
        }

        if (! $this->documentsModel->update($document->id, $data)) {
            return redirect()->back()->withInput()->with('error', 'Company document could not be updated.');
        }

        return redirect()->to($this->adminLink)->with('message', 'Company document updated successfully.');
    }

    /**
     * HTMX endpoint: confirmation modal for deleting a company document
     * 
     * @param string $hashId
     * @return string
     */
    public function deleteCompanyDocument(string $hashId)
    {
        $document = $this->documentsModel->getDocumentByHashId($hashId);

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Company document not found.');
        }

        helper('form');

        $veiw = $this->viewPrefix . '_remove_company_document';

        $data = [
            'document'  => $document,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($veiw,$data);
    }

    /**
     * Actually remove the company document (soft delete)
     * 
     * @param string $hashId
     * @return RedirectResponse
     */
    public function removeCompanyDocument(string $hashId)
    {
        $document = $this->documentsModel->getDocumentByHashId($hashId);

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Company document not found.');
        }

        if (! $this->documentsModel->delete($document->id)) {
            return redirect()->back()->withInput()->with('error', 'Company document could not be removed.');
        }

        return redirect()->to($this->adminLink)->with('message', 'Company document removed successfully.');
    }

    /**
     * Saves the company settings into the `company` table.
     * 
     * @return RedirectResponse|string
     * @throws \ReflectionException
     * 
     */
    public function save()
    {
        // 1) Validation rules
        $rules = [

            'company_name' => [
                'label' => 'Company name',
                'rules' => 'required|string|min_length[2]',
            ],
            'tin' => 'required|string|min_length[2]',
            'payment_bank_id' => 'permit_empty|integer',
            'company_trade_name' => [
                'label' => 'Company trade name',
                'rules' => 'required|string|min_length[2]'
            ],
            'general_manager_name' => [
                'label' => 'General Manager Name',
                'rules' => 'required|string|min_length[2]',
            ],
            'field_of_business' => [
                'label' => 'Field of business',
                'rules' => 'required|string|min_length[2]',
            ],
        ];

        // if (! $this->validate($rules)) {
        //     return redirect()->back()
        //         ->withInput()
        //         ->with('errors', $this->validator->getErrors());
        // }

        $isHtmx = $this->request->hasHeader('HX-Request');

        if (! $this->validate($rules)) {
            $errors = $this->validator->getErrors();

            if ($isHtmx) {
                $html = '';
                foreach ($errors as $message) {
                    $html .= alert('danger', $message);
                }

                return $this->response->setBody($html);
            }

            return redirect()->back()
                ->withInput()
                ->with('errors', $errors);
        }

        // 2) Gather data from POST
        $companyName = $this->request->getPost('company_name');
        $companyTradeName = $this->request->getPost('company_trade_name');
        $fieldOfBusiness = $this->request->getPost('field_of_business');
        $telephoneNumber = $this->request->getPost('telephone_number');
        $email = $this->request->getPost('email');
        $generalManagerName = $this->request->getPost('general_manager_name');
        $postalCode = $this->request->getPost('postal_code');
        $address = $this->request->getPost('address');
        $woreda = $this->request->getPost('woreda');
        $subcity = $this->request->getPost('subcity');
        $country = $this->request->getPost('country');
        $city = $this->request->getPost('city');
        $region = $this->request->getPost('region');
        $houseNumber = $this->request->getPost('house_number');
        $TIN = $this->request->getPost('tin');
        $VAT = $this->request->getPost('vat');
        $fax = $this->request->getPost('fax');
        $website = $this->request->getPost('website');
        $paymentBankId = $this->request->getPost('payment_bank_id');
        // 3) Check if a row already exists
        $existing = $this->companyModel->orderBy('id', 'DESC')->first();

        if ($existing) {
            // Only update the name; keep existing hash_id
            $this->companyModel->update($existing->id, [
                'hash_id' => $existing->hash_id, // Keep the existing hash_id
                'company_name' => $companyName,
                'company_trade_name' => $companyTradeName,
                'field_of_business' => $fieldOfBusiness,
                'telephone_number' => $telephoneNumber,
                'email' => $email,
                'general_manager_name' => $generalManagerName,
                'postal_code' => $postalCode,
                'address' => $address,
                'woreda' => $woreda,
                'subcity' => $subcity,
                'country' => $country,
                'city' => $city,
                'region' => $region,
                'house_number' => $houseNumber,
                'website' => $website,
                'tin' => $TIN,
                'vat' => $VAT,
                'fax' => $fax,
                'payment_bank_id' => $paymentBankId,
            ]);
        } else {
            // Generate hash_id and insert new row
            $data = [
                'hash_id' => $this->generateUniqueHashId(),
                'company_name' => $companyName,
                'company_trade_name' => $companyTradeName,
                'field_of_business' => $fieldOfBusiness,
                'telephone_number' => $telephoneNumber,
                'email' => $email,
                'general_manager_name' => $generalManagerName,
                'postal_code' => $postalCode,
                'address' => $address,
                'woreda' => $woreda,
                'subcity' => $subcity,
                'country' => $country,
                'city' => $city,
                'region' => $region,
                'house_number' => $houseNumber,
                'website' => $website,
                'TIN' => $TIN,
                'VAT' => $VAT,
                'fax' => $fax,
                'payment_bank_id' => $paymentBankId,
            ];
            $this->companyModel->insert($data);
        }

        if ($isHtmx) {
            return $this->response->setBody(alert('primary', 'The Company have been saved.'));
        }

        return redirect()->to($this->adminLink)->with('message', 'The Company have been saved.');
    }

    /**
     * HTMX - Leave Types
     * 
     * @return string
     */
    public function addLeaveType()
    {
        // Try to load the first (and only) row from `company`
        $leave = $this->leaveModel->findall();

        helper('form');

        $data = [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . '_add_leave_type';

        return $this->render($view,$data);
    }

    /**
     * Handle adding a new leave type
     * @return RedirectResponse
     * @throws \ReflectionException
     */
    public function addNewLeaveType()
    {
        $adminLink = $this->adminLink;

            $data = [
                'hash_id' => $this->generateUniqueHashId(),
                'name' => $this->request->getPost('name'),
                'leave_code' => $this->request->getPost('leave_code'),
                'description' => $this->request->getPost('description'),
                'is_paid' => $this->request->getPost('is_paid') ?? 0,
                'max_days_per_year' => $this->request->getPost('max_days_per_year'),
                'carry_forward' => $this->request->getPost('carry_forward') ?? 0,
                'max_carry_forward_days' => $this->request->getPost('max_carry_forward_days') ?? null,
                'max_accumulation_days' => $this->request->getPost('max_accumulation_days') ?? null,
                'carry_forward_expiry_months' => $this->request->getPost('carry_forward_expiry_months') ?? null,
                'applicable_gender' => $this->request->getPost('applicable_gender') ?? 'Both',
                'minimum_notice_days' => $this->request->getPost('minimum_notice_days') ?? null,
                'renewed_date' => $this->request->getPost('renewed_date') ?? null,
                'probation_period_eligible' => $this->request->getPost('probation_period_eligible') ? 1 : 0,
                'allow_half_day' => $this->request->getPost('allow_half_day') ? 1 : 0,
                'document_required' => $this->request->getPost('document_required') ? 1 : 0,
                'is_encashable' => $this->request->getPost('is_encashable') ? 1 : 0,
                'is_active' => $this->request->getPost('is_active') ? 1 : 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

        // Get form data
        $data = [
            'hash_id' => $this->generateUniqueHashId(),
            'name' => $this->request->getPost('name'),
            'leave_code' => $this->request->getPost('leave_code'),
            'description' => $this->request->getPost('description'),
            'is_paid' => $this->request->getPost('is_paid') ?? 0,
            'max_days_per_year' => $this->request->getPost('max_days_per_year'),
            'carry_forward' => $this->request->getPost('carry_forward') ?? 0,
            'max_carry_forward_days' => $this->request->getPost('max_carry_forward_days') ?? null,
            'max_accumulation_days' => $this->request->getPost('max_accumulation_days') ?? null,
            'carry_forward_expiry_months' => $this->request->getPost('carry_forward_expiry_months') ?? null,
            'applicable_gender' => $this->request->getPost('applicable_gender') ?? 'Both',
            'minimum_notice_days' => $this->request->getPost('minimum_notice_days') ?? null,
            'probation_period_eligible' => $this->request->getPost('probation_period_eligible') ? 1 : 0,
            'allow_half_day' => $this->request->getPost('allow_half_day') ? 1 : 0,
            'document_required' => $this->request->getPost('document_required') ? 1 : 0,
            'is_encashable' => $this->request->getPost('is_encashable') ? 1 : 0,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Validate required fields
        $rules = [
            'name' => 'required|min_length[3]|max_length[255]',
            'leave_code' => 'required|min_length[2]|max_length[50]',
            'max_days_per_year' => 'required|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            // If validation fails, redirect back with errors
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Try to insert
        if ($this->leaveModel->insert($data)) {
            // Success: Redirect to the leave types page with success message
            return redirect()->to($adminLink)->with('message', lang('Bonfire.resourceSaved'));
        } else {
            // Failure: Redirect back with error message
            return redirect()->back()->withInput()->with('errors', [lang('Bonfire.resourceNotSaved')]);
        }


        // If not a POST request, load the leave types view
        $leave = $this->leaveModel->findAll();

        $data =  [
            'config' => config('Company'),
            'activeTab' => setting('Company.protocol') ?? 'smtp',
            'leave' => $leave,
        ];

        $view = $this->viewPrefix . 'company_settings';

        return $this->render($view,$data);
    }

    /**
     * HTMX - Show Leave Type Details Modal
     * @param string $hashId
     * @return string
     */
    public function show($hashId)
    {
        $leave = $this->leaveModel->getLeaveTypeByHashId($hashId);
        if (!$leave) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }

        helper('form');

        $data =[
            'leave' => $leave,
        ];

        $view = $this->viewPrefix . '_show_leave_type';

        return $this->render($view,$data);
    }
   
    /**
     * HTMX - Edit Leave Type Modal
     * 
     * @param string $hashId
     * @return string
     */
    public function edit($hashId){
        $leave = $this->leaveModel->getLeaveTypeByHashId($hashId);
        if (!$leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }

        helper('form');
        $data = [
            'leave' => $leave,
            'adminLink' => $this->adminLink
        ];

        $view = $this->viewPrefix . '_edit_leave_type';
        return $this->render($view ,$data);
   }

   /**
    * Handle editing an existing leave type
    *
    * @param string $hashId
    * @return RedirectResponse|string
    */
   public function editLeaveType($hashId)
    {
        $adminLink = $this->adminLink;

        // Find the leave type by hash_id
        $leave = $this->leaveModel->getLeaveTypeByHashId($hashId);
        if (!$leave) {
            return redirect()->to($adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('LeaveTypes.leaveType')]));
        }

        // Check if the request is a POST
        $data = [
                'name' => $this->request->getPost('name'),
                'leave_code' => $this->request->getPost('leave_code'),
                'description' => $this->request->getPost('description'),
                'is_paid' => $this->request->getPost('is_paid') ?? 0,
                'max_days_per_year' => $this->request->getPost('max_days_per_year'),
                'carry_forward' => $this->request->getPost('carry_forward') ?? 0,
                'max_carry_forward_days' => $this->request->getPost('max_carry_forward_days') ?? null,
                'max_accumulation_days' => $this->request->getPost('max_accumulation_days') ?? null,
                'carry_forward_expiry_months' => $this->request->getPost('carry_forward_expiry_months') ?? null,
                'applicable_gender' => $this->request->getPost('applicable_gender') ?? 'Both',
                'minimum_notice_days' => $this->request->getPost('minimum_notice_days') ?? null,
                'renewed_date' => $this->request->getPost('renewed_date') ?? null,
                'probation_period_eligible' => $this->request->getPost('probation_period_eligible') ? 1 : 0,
                'allow_half_day' => $this->request->getPost('allow_half_day') ? 1 : 0,
                'document_required' => $this->request->getPost('document_required') ? 1 : 0,
                'is_encashable' => $this->request->getPost('is_encashable') ? 1 : 0,
                'is_active' => $this->request->getPost('is_active') ? 1 : 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        // Validate required fields
        $rules = [
            'name' => 'required|min_length[3]|max_length[255]',
            'leave_code' => 'required|min_length[2]|max_length[50]',
            'max_days_per_year' => 'required|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            // If validation fails, redirect back with errors
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update the specific record using the primary key
        if ($this->leaveModel->update($leave->id, $data)) {
            // Success: Redirect to the leave types page with success message
            return redirect()->to($adminLink)->with('message', 'Leave type updated successfully');;
        } else {
            // Failure: Redirect back with error message
            return redirect()->back()->withInput()->with('error', 'Leave type updated unsuccessfully');
        }


        // If not a POST request, load the edit form with existing data
        $leave = $this->leaveModel->findAll();

        $data = [
            'config' => config('Company'),
            'activeTab' => setting('Company.protocol') ?? 'smtp',
            'leave' => $leave,
            'leaveType' => $leave, // Pass the specific leave type to the view
        ];

        $view = $this->viewPrefix . 'company_settings';

        return $this->render($view,$data);
    }

    /**
     * HTMX - Delete Leave Type Modal
     * 
     * @param string $hashId
     * @return string
     */
    public function delete($hashId)
    {

        $leave = $this->leaveModel->getLeaveTypeByHashId($hashId);
        if (!$leave) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }

        helper('form');

        $data = [
            'leave' => $leave,
            'adminLink' => $this->adminLink
        ];

        $view = $this->viewPrefix . '_remove_leave_type';

        return $this->render($view,$data);
    }

    /**
     * Handle removing an existing leave type
     *
     * @param string $hashId
     * @return RedirectResponse|string
     */
    public function removeLeaveType($hashId){
        $adminLink = $this->adminLink;
        $leave = $this->leaveModel->getLeaveTypeByHashId($hashId);
        if (!$leave) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }

        $data = [
            'deleted_at' => date('Y-m-d H:i:s'),
        ];

        // Update the specific record using the primary key
        if ($this->leaveModel->update($leave->id, $data)) {
            // Success: Redirect to the leave types page with success message
            return redirect()->to($adminLink)->with('message', 'Leave type removed successfully');
        } else {
            // Failure: Redirect back with error message
            return redirect()->back()->withInput()->with('error', 'leave type removed unsuccessfully');;
        }

        // If not a POST request, load the edit form with existing data
        $leave = $this->leaveModel->findAll();

        $data = [
            'config' => config('Company'),
            'activeTab' => setting('Company.protocol') ?? 'smtp',
            'leave' => $leave,
            'leaveType' => $leave, // Pass the specific leave type to the view
        ];

        $view = $this->viewPrefix . 'company_settings';

        return $this->render($view,$data);
    }

    /**
     * HTMX - Add Work Settings Modal
     * 
     * @return string
     */
    public function addWorkSettings()
    {
        $workSettings = $this->workSettingsModel->findall();

        helper('form');

        $data =  [
            'workSettings' => $workSettings,
            'workSettingsLink' => $this->workSettingsLink,
        ];

        $view = $this->viewPrefix . '_add_work_settings';

        return $this->render($view,$data);
    }

    /**
     * Handle adding new work settings
     * 
     * @return RedirectResponse
     */
    public function AddNewWorkSettings()
    {
        // Get form data
        $workingDays = $this->request->getPost('working_days');
        if (is_array($workingDays)) {
            $workingDays = implode(',', $workingDays);
        }

        // Process half-day settings
        $halfDaySettings = [];
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        
        foreach ($days as $day) {
            $isHalfDay = $this->request->getPost("half_day_{$day}");
            if ($isHalfDay) {
                $halfDaySettings[$day] = [
                    'is_half_day' => true,
                    'start_time' => $this->request->getPost("half_day_start_{$day}") ?: '08:00',
                    'end_time' => $this->request->getPost("half_day_end_{$day}") ?: '12:00',
                    'break_start_time' => $this->request->getPost("half_day_break_start_{$day}") ?: null,
                    'break_end_time' => $this->request->getPost("half_day_break_end_{$day}") ?: null,
                ];
            }
        }

        $data = [
            'working_days' => $workingDays,
            'work_start_time' => $this->request->getPost('work_start_time'),
            'work_end_time' => $this->request->getPost('work_end_time'),
            'break_start_time' => $this->request->getPost('break_start_time'),
            'break_end_time' => $this->request->getPost('break_end_time'),
            'half_day_settings' => !empty($halfDaySettings) ? json_encode($halfDaySettings) : null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Validate required fields
        $rules = [
            'working_days' => 'required',
            'work_start_time' => 'required',
            'work_end_time' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Try to insert
        if ($this->workSettingsModel->insert($data)) {
            return redirect()->to($this->adminLink)->with('message', 'Work settings saved successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', ['Work settings could not be saved']);
        }
    }

    /**
     * Display work settings for a specific ID
     * 
     * @param int $id Work settings ID
     * @return \CodeIgniter\HTTP\RedirectResponse|string Redirect if not found, or rendered view
     */
    public function showWorkSettings($id)
    {
        $workSettings = $this->workSettingsModel->find($id);
        if (!$workSettings) {
            return redirect()->back()->with('error', 'Work settings not found');
        }

        helper('form');

        $data = [
            'workSettings' => $workSettings,
        ];

        $view = $this->viewPrefix . '_show_work_settings';

        return $this->render($view,$data);
    }

    /**
     * Display form to edit work settings
     * 
     * @param int $id Work settings ID
     * @return \CodeIgniter\HTTP\RedirectResponse|string Redirect if not found, or rendered edit form
     */
    public function editWorkSettings($id)
    {
        $workSettings = $this->WorkSettingsModel->find($id);
        if (!$workSettings) {
            return redirect()->back()->with('error', 'Work settings not found');
        }

        helper('form');

        $data = [
            'workSettings' => $workSettings,
            'workSettingsLink' => $this->workSettingsLink
        ];

        $view = $this->viewPrefix . '_edit_work_settings';

        return $this->render($view,$data);
    }

    /**
     * Update work settings
     * 
     * @param int $id Work settings ID
     * @return \CodeIgniter\HTTP\RedirectResponse Redirect with success or error message
     */
    public function EditWorkSetting($id)
    {
        $workSettings = $this->workSettingsModel->find($id);
        if (!$workSettings)
        {
            return redirect()->to($this->workSettingsLink)->with('error', 'Work settings not found');
        }

        // Get form data
        $workingDays = $this->request->getPost('working_days');
        if (is_array($workingDays)) {
            $workingDays = implode(',', $workingDays);
        }

        // Process half-day settings
        $halfDaySettings = [];
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        
        foreach ($days as $day) {
            $isHalfDay = $this->request->getPost("half_day_{$day}");
            if ($isHalfDay) {
                $halfDaySettings[$day] = [
                    'is_half_day' => true,
                    'start_time' => $this->request->getPost("half_day_start_{$day}") ?: '08:00',
                    'end_time' => $this->request->getPost("half_day_end_{$day}") ?: '12:00',
                    'break_start_time' => $this->request->getPost("half_day_break_start_{$day}") ?: null,
                    'break_end_time' => $this->request->getPost("half_day_break_end_{$day}") ?: null,
                ];
            }
        }

        $data = [
            'working_days' => $workingDays,
            'work_start_time' => $this->request->getPost('work_start_time'),
            'work_end_time' => $this->request->getPost('work_end_time'),
            'break_start_time' => $this->request->getPost('break_start_time'),
            'break_end_time' => $this->request->getPost('break_end_time'),
            'half_day_settings' => !empty($halfDaySettings) ? json_encode($halfDaySettings) : null,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Validate required fields
        $rules = [
            'working_days' => 'required',
            'work_start_time' => 'required',
            'work_end_time' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ($this->workSettingsModel->update($workSettings->id, $data)) {
            return redirect()->to($this->adminLink)->with('message', 'Work settings updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Work settings could not be updated');
        }
    }

    /**
     * Display confirmation form for deleting work settings
     * 
     * @param int $id Work settings ID
     * @return \CodeIgniter\HTTP\RedirectResponse|string Redirect if not found, or rendered confirmation view
     */
    public function deleteWorkSettings($id)
    {
        $workSettings = $this->workSettingsModel->find($id);
        if (!$workSettings) {
            return redirect()->back()->with('error', 'Work settings not found');
        }

        helper('form');

        $data = [
            'workSettings' => $workSettings,
            'workSettingsLink' => $this->workSettingsLink
        ];

        $view = $this->viewPrefix . '_remove_work_settings';

        return $this->render($view,$data);
    }

    /**
     * Delete work settings
     * 
     * @param int $id Work settings ID
     * @return \CodeIgniter\HTTP\RedirectResponse Redirect with success or error message
     */
    public function RemoveWorkSettings($id)
    {
        $workSettings = $this->workSettingsModel->find($id);
        if (!$workSettings) {
            return redirect()->back()->with('error', 'Work settings not found');
        }

        if ($this->workSettingsModel->delete($workSettings->id)) {
            return redirect()->to($this->workSettingsLink)->with('message', 'Work settings removed successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Work settings could not be removed');
        }
    }

    /**
     * Display form to add job settings
     * 
     * @return string Rendered add job settings form
     */
    public function jobSettingsAdd()
    {
        $jobSettings      = $this->jobSettingsModel->getSettings();

        helper('form');

        return $this->render($this->viewPrefix . '_add_job_setting', [
            'jobSettings'     => $jobSettings,
            'jobSettingsLink' => $this->jobSettingsLink,
        ]);
    }

    /**
     * Store new job settings
     * 
     * Validates and saves job evaluation weight settings for internal and external candidates.
     * Ensures total weights sum to 100% for each evaluation type.
     * 
     * @return \CodeIgniter\HTTP\RedirectResponse Redirect with success or error messages
     */
    public function jobSettingsStore()
    {
        $rules = [
            'external_interview_weight'       => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'external_written_exam_weight'    => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'external_technical_exam_weight'  => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'internal_exam_weight'            => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]', // written exam
            'internal_technical_exam_weight'  => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'internal_interview_weight'       => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'internal_performance_weight'     => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'internal_personnel_file_weight'  => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'internal_tenure_weight'          => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $externalInterview = (float) ($this->request->getPost('external_interview_weight') ?? 0);
        $externalWritten   = (float) ($this->request->getPost('external_written_exam_weight') ?? 0);
        $externalTechnical = (float) ($this->request->getPost('external_technical_exam_weight') ?? 0);

        // Internal: treat internal_exam_weight as written exam weight, and add separate weights
        $internalWritten     = (float) ($this->request->getPost('internal_exam_weight') ?? 0);
        $internalTechnical   = (float) ($this->request->getPost('internal_technical_exam_weight') ?? 0);
        $internalInterview   = (float) ($this->request->getPost('internal_interview_weight') ?? 0);
        $internalPerformance = (float) ($this->request->getPost('internal_performance_weight') ?? 0);
        $internalPersonnel   = (float) ($this->request->getPost('internal_personnel_file_weight') ?? 0);
        $internalTenure      = (float) ($this->request->getPost('internal_tenure_weight') ?? 0);

        $externalTotal = $externalInterview + $externalWritten + $externalTechnical;
        $internalTotal = $internalWritten
            + $internalTechnical
            + $internalInterview
            + $internalPerformance
            + $internalTenure
            + $internalPersonnel;

        $errors = [];

        if ($externalTotal > 0 && abs($externalTotal - 100) > 0.01) {
            $errors['external_total'] = 'External job evaluation weights must add up to 100%.';
        }

        if ($internalTotal > 0 && abs($internalTotal - 100) > 0.01) {
            $errors['internal_total'] = 'Internal job evaluation weights must add up to 100%.';
        }

        if (! empty($errors)) {
            return redirect()->to($this->adminLink)->with('errors', $errors);
        }

        $data = [
            'external_interview_weight'       => $externalInterview,
            'external_written_exam_weight'    => $externalWritten,
            'external_technical_exam_weight'  => $externalTechnical,
            'internal_exam_weight'            => $internalWritten,
            'internal_technical_exam_weight'  => $internalTechnical,
            'internal_interview_weight'       => $internalInterview,
            'internal_performance_weight'     => $internalPerformance,
            'internal_tenure_weight'          => $internalTenure,
            'internal_personnel_file_weight'  => $internalPersonnel,
        ];

        $this->jobSettingsModel->saveSettings($data);

        return redirect()->to($this->adminLink)->with('message', 'Job settings have been saved.');
    }

    /**
     * Display form to add succession rule
     * 
     * @return string Rendered add succession rule form with positions list
     */
    public function addSuccessionRule()
    {        
        $positions = $this->PositionsModel->getActivePositions();
        
        helper('form');

        $data = [
            'positions' => $positions,
            'successionRulesLink' => $this->successionRulesLink,
        ];

        $view = $this->viewPrefix . '_add_succession_rule';

        return $this->render($view,$data);
    }

    /**
     * Store new succession rule
     * 
     * Validates and saves a new succession rule between positions.
     * Checks for duplicate rules before saving.
     * 
     * @return \CodeIgniter\HTTP\RedirectResponse Redirect with success or error messages
     */
    public function storeSuccessionRule()
    {

        // Validation rules
        $rules = [
            'from_position_id' => 'required|integer',
            'to_position_id' => 'required|integer',
            'rule_name' => 'required|string|min_length[2]|max_length[255]',
            'minimum_years_in_position' => 'permit_empty|integer|greater_than_equal_to[0]',
            'minimum_performance_rating' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Check if rule already exists between these positions
        $fromPositionId = $this->request->getPost('from_position_id');
        $toPositionId = $this->request->getPost('to_position_id');
        
        if ($this->SuccessionRulesModel->ruleExists($fromPositionId, $toPositionId)) {
            return redirect()->back()->withInput()->with('error', 'A succession rule already exists between these positions');
        }

        $data = [
            'from_position_id' => $fromPositionId,
            'to_position_id' => $toPositionId,
            'rule_name' => $this->request->getPost('rule_name'),
            'minimum_years_in_position' => $this->request->getPost('minimum_years_in_position') ?: null,
            'minimum_performance_rating' => $this->request->getPost('minimum_performance_rating') ?: null,
            'description' => $this->request->getPost('description'),
            'is_active' => 1,
            'created_by' => auth()->id()
        ];

        if ($this->SuccessionRulesModel->insert($data)) {
            return redirect()->to($this->successionRulesLink)->with('message', 'Succession rule added successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Succession rule could not be added');
        }
    }

    /**
     * Display succession rule details
     * 
     * @param string $hashId Hashed succession rule ID
     * @return \CodeIgniter\HTTP\RedirectResponse|string Redirect if not found, or rendered view
     */
    public function showSuccessionRule($hashId)
    {        
        $successionRule = $this->SuccessionRulesModel->getByHashIdWithPositions($hashId);
        if (!$successionRule) {
            return redirect()->back()->with('error', 'Succession rule not found');
        }

        helper('form');

        $data = [
            'successionRule' => $successionRule,
        ];

        $view = $this->viewPrefix . '_show_succession_rule';

        return $this->render($view,$data);
    }

    /**
     * Display form to edit succession rule
     * 
     * @param string $hashId Hashed succession rule ID
     * @return \CodeIgniter\HTTP\RedirectResponse|string Redirect if not found, or rendered edit form
     */
    public function editSuccessionRule($hashId)
    {
        
        
        $successionRule = $this->SuccessionRulesModel->getByHashId($hashId);
        if (!$successionRule) {
            return redirect()->back()->with('error', 'Succession rule not found');
        }
        
        $positions = $this->PositionsModel->getActivePositions();

        helper('form');

        $data = [
            'successionRule' => $successionRule,
            'positions' => $positions,
            'successionRulesLink' => $this->successionRulesLink
        ]; 
        $view = $this->viewPrefix . '_edit_succession_rule';

        return $this->render($view, $data);
    }

    /**
     * Update succession rule
     * 
     * @param string $hashId Hashed succession rule ID
     * @return \CodeIgniter\HTTP\RedirectResponse Redirect with success or error messages
     */
    public function updateSuccessionRule($hashId)
    {
        $successionRule = $this->SuccessionRulesModel->getByHashId($hashId);
        if (!$successionRule) {
            return redirect()->to($this->successionRulesLink)->with('error', 'Succession rule not found');
        }

        // Validation rules
        $rules = [
            'from_position_id' => 'required|integer',
            'to_position_id' => 'required|integer',
            'rule_name' => 'required|string|min_length[2]|max_length[255]',
            'minimum_years_in_position' => 'permit_empty|integer|greater_than_equal_to[0]',
            'minimum_performance_rating' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Check if rule already exists between these positions (excluding current rule)
        $fromPositionId = $this->request->getPost('from_position_id');
        $toPositionId = $this->request->getPost('to_position_id');
        
        if ($this->SuccessionRulesModel->ruleExists($fromPositionId, $toPositionId, $successionRule->id)) {
            return redirect()->back()->withInput()->with('error', 'A succession rule already exists between these positions');
        }

        $data = [
            'from_position_id' => $fromPositionId,
            'to_position_id' => $toPositionId,
            'rule_name' => $this->request->getPost('rule_name'),
            'minimum_years_in_position' => $this->request->getPost('minimum_years_in_position') ?: null,
            'minimum_performance_rating' => $this->request->getPost('minimum_performance_rating') ?: null,
            'description' => $this->request->getPost('description')
        ];

        if ($this->SuccessionRulesModel->update($successionRule->id, $data)) {
            return redirect()->to($this->successionRulesLink)->with('message', 'Succession rule updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Succession rule could not be updated');
        }
    }

    /**
     * Display confirmation form for deleting succession rule
     * 
     * @param string $hashId Hashed succession rule ID
     * @return \CodeIgniter\HTTP\RedirectResponse|string Redirect if not found, or rendered confirmation view
     */
    public function deleteSuccessionRule($hashId)
    {        
        $successionRule = $this->SuccessionRulesModel->getByHashIdWithPositions($hashId);
        if (!$successionRule) {
            return redirect()->back()->with('error', 'Succession rule not found');
        }

        helper('form');

        $data = [
            'successionRule' => $successionRule,
            'successionRulesLink' => $this->successionRulesLink
        ];

        $view = $this->viewPrefix . '_remove_succession_rule';

        return $this->render($view,$data);
    }

    /**
     * Handle removing a succession rule
     * 
     * @param string $hashId
     * @return RedirectResponse
     */
    public function removeSuccessionRule($hashId)
    {
        
        $successionRule = $this->SuccessionRulesModel->getByHashId($hashId);
        if (!$successionRule) {
            return redirect()->back()->with('error', 'Succession rule not found');
        }

        if ($this->SuccessionRulesModel->delete($successionRule->id)) {
            return redirect()->to($this->successionRulesLink)->with('message', 'Succession rule removed successfully');
        } else {
            return redirect()->back()->with('error', 'Succession rule could not be removed');
        }
    }

    /**
     * Show form to add holiday
     * 
     * @return string Rendered add holiday form
     */
    public function addHoliday()
    {
        helper('form');
        $data = [
            'adminLink' => $this->adminLink
        ];
        $view = $this->viewPrefix . '_add_holiday';

        return $this->render($view, $data);

    }

    /**
     * Handle saving new holidays
     * 
     * @param array $holidays Array of holiday data from the form
     * @return \CodeIgniter\HTTP\RedirectResponse|string Redirect with success or error
     */
    public function saveHoliday()
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $holidays = $this->request->getPost('holidays');

        if (empty($holidays)) {
            if ($isHtmx) {
                echo alert('danger', 'Please add at least one holiday.');
                exit();
            }
            return redirect()->back()->with('errors', ['holidays' => 'Please add at least one holiday']);
        }

        $errors = [];
        foreach ($holidays as $holiday) {
            $rules = [
                'name' => 'required|min_length[2]|max_length[255]',
                'date' => 'required|valid_date',
                'type' => 'required|in_list[religion,national,cultural,public,other]',
            ];

            if (!$this->validateData($holiday, $rules)) {
                $errors = array_merge($errors, $this->validator->getErrors());
            } else {
                $data = [
                    'hash_id'       => $this->generateUniqueHashId(),
                    'name'          => trim($holiday['name']),
                    'date'          => $holiday['date'],
                    'type'          => $holiday['type'],
                    'description'   => trim($holiday['description'] ?? ''),
                    'country_name'  => session('company_country') ?? 'Default',
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s'),
                ];

                $this->holidaysModel->insert($data);
            }
        }

        if (!empty($errors)) {
            if ($isHtmx) {
                echo alert('danger', implode('<br>', $errors));
                exit();
            }
            return redirect()->back()->with('errors', $errors);
        }

        // Success
        if ($isHtmx) {
            echo alert('primary', 'Holidays saved successfully!');
            echo '<script>setTimeout(() => { window.location.reload(); }, 1200);</script>';
            exit();
        }

        return redirect()->to($this->adminLink)->with('message', 'Holidays saved successfully');
    }

    /**
     * Show form to edit holiday
     * 
     * @param string $hashId Hashed holiday ID
     * @return \CodeIgniter\HTTP\RedirectResponse|string Redirect if not found, or rendered edit form
     */
    public function editHoliday($hashId)
    {
        $holiday = $this->holidaysModel->getHolidayByHashId($hashId);
        if (!$holiday) {
            return redirect()->back()->with('error', 'Holiday not found');
        }

        helper('form');

        $data = [
            'holiday' => $holiday,
            'adminLink' => $this->adminLink
        ];

        $view = $this->viewPrefix . '_edit_holiday';

        return $this->render($view,$data);
    }


    /**
     * Show form to remove holiday
     * 
     * @param string $hashId Hashed holiday ID
     * @return \CodeIgniter\HTTP\RedirectResponse|string Redirect if not found, or rendered edit form
     */
    public function deleteHoliday($hashId)
    {
        $holiday = $this->holidaysModel->getHolidayByHashId($hashId);
        if (!$holiday) {
            return redirect()->back()->with('error', 'Holiday not found');
        }

        helper('form');

        $data = [
            'holiday' => $holiday,
            'adminLink' => $this->adminLink
        ];

        $view = $this->viewPrefix . '_remove_holiday';

        return $this->render($view,$data);
    }

    /**
     * Handle updating an existing holiday
     * 
     * @param string $hashId Hashed holiday ID
     * @return \CodeIgniter\HTTP\RedirectResponse|string Redirect with success or error
     */
    public function updateHoliday($hashId)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $holiday = $this->holidaysModel->getHolidayByHashId($hashId);
        if (!$holiday) {
            if ($isHtmx) {
                echo alert('danger', 'Holiday not found.');
                exit();
            }
            return redirect()->back()->with('error', 'Holiday not found');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[255]',
            'date' => 'required|valid_date',
            'type' => 'in_list[religion,national,cultural,public,other]',
        ];

        $data = [
            'name'        => trim($this->request->getPost('holiday_name')),
            'date'        => $this->request->getPost('holiday_date'),
            'type'        => $this->request->getPost('holiday_type'),
            'description' => trim($this->request->getPost('holiday_description') ?? ''),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        if (!$this->validateData($data, $rules)) {
            if ($isHtmx) {
                echo alert('danger', implode('<br>', $this->validator->getErrors()));
                exit();
            }
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ($this->holidaysModel->update($holiday->id, $data)) {
            if ($isHtmx) {
                echo alert('message', 'Holiday updated successfully!');
                echo '<script>
                    setTimeout(() => {
                        window.location.reload();
                    }, 1200);
                </script>';
                exit();
            }
            return redirect()->to($this->adminLink)->with('message', 'Holiday updated successfully');
        } else {
            if ($isHtmx) {
                echo alert('danger', 'Holiday could not be updated.');
                exit();
            }
            return redirect()->back()->withInput()->with('error', 'Holiday could not be updated');
        }
    }

    /**
     * Handle removing a holiday
     * 
     * @param string $hash_id Hashed holiday ID
     * @return \CodeIgniter\HTTP\RedirectResponse|string Redirect with success or error message, or HTMX response
     */
   public function removeHoliday($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $holiday = $this->holidaysModel->getHolidayByHashId($hash_id);

        if (!$holiday) {
            if ($isHtmx) {
                echo alert('danger', 'Holiday not found.');
                exit();
            }
            return redirect()->back()->with('error', 'Holiday not found');
        }

        // HARD DELETE (permanent removal)
        $deleted = $this->holidaysModel
            ->where('id', $holiday->id)
            ->delete();

        if ($deleted) {
            if ($isHtmx) {
                echo alert('primary', 'Holiday deleted successfully.');
                echo '<script>
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                </script>';
                exit();
            }

            return redirect()->back()->with('message', 'Holiday deleted successfully');
        } else {
            if ($isHtmx) {
                echo alert('danger', 'Holiday deletion failed.');
                exit();
            }

            return redirect()->back()->with('error', 'Holiday deletion failed');
        }
    }


    /**
     * Generate a unique hash ID.
     * @return string
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);
        return $hashId;
    }
}
