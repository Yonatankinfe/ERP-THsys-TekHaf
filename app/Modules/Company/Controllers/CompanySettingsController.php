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
use App\Modules\JobSettings\Models\PositionsModel;
use App\Modules\Company\Models\SuccessionRulesModel;
use App\Modules\Payroll\Models\BanksModel;
use App\Modules\Company\Models\JobSettingsModel;


class CompanySettingsController extends AdminController
{
    protected $theme      = 'Admin';
    protected $adminLink;
    protected $viewPrefix = 'App\Modules\Company\Views\\';
    protected $companyModel;
    protected $leaveModel;
    protected $workSettingsModel;
    protected $banksModel;
    protected $documentTypeModel;
    protected $documentsService;
    protected $documentsModel;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink         = site_url(ADMIN_AREA . '/settings/company/');
        $this->companyModel      = new CompanyModel();
        $this->leaveModel        = new LeaveTypeModel();
        $this->workSettingsModel = new CompanyWorkSettingsModel();
        $this->banksModel        = new BanksModel();
        //$this->documentTypeModel = new DocumentTypeModel();
        $this->documentsService  = new DocumentsService();
        $this->documentsModel    = new DocumentsModel();
    }

    /**
     * Display the Company settings page.
     */
    public function index()
    {
        $JobSettingsModel = new JobSettingsModel();
        $SuccessionRulesModel = new SuccessionRulesModel();
        $WorkSettingsModel = new CompanyWorkSettingsModel();


        $successionRulesLink = site_url(ADMIN_AREA . '/settings/company/succession-rules/');
        $jobSettingsLink     = site_url(ADMIN_AREA . '/settings/company/job-settings/');
        $adminLink        = $this->adminLink;
        $workSettingsLink = site_url(ADMIN_AREA . '/settings/company/work-settings/');

        // Try to load the first (and only) row from `company`
        $company      = $this->companyModel->first();
        $leave        = $this->leaveModel->findall();
        $workSettings = $this->workSettingsModel->findall();
        $banks        = $this->banksModel->findAll();
        //$documenTypes = $this->documentTypeModel->findall();
        $workSettings = $WorkSettingsModel->findall();
        $successionRules = $SuccessionRulesModel->getActiveRulesWithPositions();
        $jobSettings     = $JobSettingsModel->getSettings();

        $companyDocuments = [];
        if ($company) {
            $companyDocuments = $this->documentsModel
                ->where('document_types', 'company_informations')
                ->where('type_id', $company->id)
                ->orderBy('uploaded_at', 'DESC')
                ->findAll();
        }

        return $this->render($this->viewPrefix . 'company_settings', [
            'config'            => config('Company'),
            'activeTab'         => setting('Company.protocol') ?? 'smtp',
            'leave'             => $leave,
            'workSettings'      => $workSettings,
            'successionRules'   => $successionRules,
            'jobSettings'        => $jobSettings,
            'banks'             => $banks,
            //'documenTypes'      => $documenTypes,
            'companyDocuments'  => $companyDocuments,
            'adminLink'         => $this->adminLink,
            'successionRulesLink' => $successionRulesLink,
            'workSettingsLink'  => $workSettingsLink,
            'company'           => $company, 
            'jobSettingsLink'   => $jobSettingsLink,

        ]);
    }

    /**
     * HTMX endpoint: show modal to add a new company document.
     */
    public function addCompanyDocumentModal()
    {
        $company = $this->companyModel->first();

        if (! $company) {
            return redirect()->back()->with('error', 'Company record not found. Save company settings first.');
        }

        $documenTypes = $this->documentTypeModel->findAll();

        helper('form');

        return $this->render($this->viewPrefix . '_add_company_document', [
            'documenTypes' => $documenTypes,
            'adminLink'    => $this->adminLink,
        ]);
    }

    /**
     * Handle upload of a company-related document via the shared Documents module.
     */
    public function addCompanyDocument()
    {
        $company = $this->companyModel->first();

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

        return redirect()->to($this->adminLink)->with('success', 'Company document uploaded successfully.');
    }

    /**
     * HTMX endpoint: show modal to edit an existing company document.
     */
    public function editCompanyDocumentModal(string $hashId)
    {
        $document = $this->documentsModel->where('hash_id', $hashId)->where('deleted_at', null)->first();

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Company document not found.');
        }

        $documenTypes = $this->documentTypeModel->findAll();

        helper('form');

        return $this->render($this->viewPrefix . '_edit_company_document', [
            'document'     => $document,
            'documenTypes' => $documenTypes,
            'adminLink'    => $this->adminLink,
        ]);
    }

    /**
     * Handle update of an existing company document (metadata and optional file).
     */
    public function editCompanyDocument(string $hashId)
    {
        $document = $this->documentsModel->where('hash_id', $hashId)->where('deleted_at', null)->first();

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

        return redirect()->to($this->adminLink)->with('success', 'Company document updated successfully.');
    }

    /**
     * HTMX endpoint: confirmation modal for deleting a company document.
     */
    public function deleteCompanyDocument(string $hashId)
    {
        $document = $this->documentsModel->where('hash_id', $hashId)->where('deleted_at', null)->first();

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Company document not found.');
        }

        helper('form');

        return $this->render($this->viewPrefix . '_remove_company_document', [
            'document'  => $document,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Actually remove the company document (soft delete).
     */
    public function removeCompanyDocument(string $hashId)
    {
        $document = $this->documentsModel->where('hash_id', $hashId)->where('deleted_at', null)->first();

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Company document not found.');
        }

        if (! $this->documentsModel->delete($document->id)) {
            return redirect()->back()->withInput()->with('error', 'Company document could not be removed.');
        }

        return redirect()->to($this->adminLink)->with('success', 'Company document removed successfully.');
    }

    /**
     * Saves the company settings into the `company` table.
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
        $country = $this->request->getPost('country');
        $city = $this->request->getPost('city');
        $region = $this->request->getPost('region');
        $houseNumber = $this->request->getPost('house_number');
        $TIN = $this->request->getPost('tin');
        $VAT = $this->request->getPost('vat');
        $fax = $this->request->getPost('fax');
        $website = $this->request->getPost('website');
        // $paymentBankId = $this->request->getPost('payment_bank_id');
        // 3) Check if a row already exists
        $existing = $this->companyModel->first();

        if ($existing) {
            // Only update the name; keep existing hash_id
            $data = [
                'hash_id' => $existing->hash_id, // Keep the existing hash_id
                'company_name' => $companyName,
                'company_trade_name' => $companyTradeName,
                'field_of_business' => $fieldOfBusiness,
                'telephone_number' => $telephoneNumber,
                'email' => $email,
                'general_manager_name' => $generalManagerName,
                'postal_code' => $postalCode,
                'address' => $address,
                'country' => $country,
                'city' => $city,
                'region' => $region,
                'house_number' => $houseNumber,
                'website' => $website,
                'tin' => $TIN,
                'vat' => $VAT,
                'fax' => $fax,
                // 'payment_bank_id' => $paymentBankId,
            ];
            $this->companyModel->update($existing->id, $data);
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
                'country' => $country,
                'city' => $city,
                'region' => $region,
                'house_number' => $houseNumber,
                'website' => $website,
                'TIN' => $TIN,
                'VAT' => $VAT,
                'fax' => $fax,
                // 'payment_bank_id' => $paymentBankId,
            ];
            $this->companyModel->insert($data);
        }

        if ($isHtmx) {
            return $this->response->setBody(alert('primary', 'The Company have been saved.'));
        }

        return redirect()->to($this->adminLink)->with('success', 'The Company have been saved.');
    }

    public function addLeaveType()
    {
        // Try to load the first (and only) row from `company`
        $leave = $this->leaveModel->findall();

        helper('form');
        return $this->render($this->viewPrefix . '_add_leave_type', [
            'leave' => $leave,
            'adminLink' => $this->adminLink,
        ]);
    }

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
            return redirect()->to($adminLink)->with('message', lang('Bonfire.resourceSaved', [lang('LeaveTypes.leaveType')]));
        } else {
            // Failure: Redirect back with error message
            return redirect()->back()->withInput()->with('errors', [lang('Bonfire.resourceNotSaved', [lang('LeaveTypes.leaveType')])]);
        }


        // If not a POST request, load the leave types view
        $leave = $this->leaveModel->findAll();
        return $this->render($this->viewPrefix . 'company_settings', [
            'config' => config('Company'),
            'activeTab' => setting('Company.protocol') ?? 'smtp',
            'leave' => $leave,
        ]);
    }

    public function show($hashId)
    {
        $leave = $this->leaveModel->where('hash_id', $hashId)->first();
        if (!$leave) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }

        helper('form');
        return $this->render($this->viewPrefix . '_show_leave_type', [
            'leave' => $leave,
        ]);
    }
   
   public function edit($hashId){
        $leave = $this->leaveModel->where('hash_id', $hashId)->first();
        if (!$leave) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }

        helper('form');
        return $this->render($this->viewPrefix . '_edit_leave_type', [
            'leave' => $leave,
            'adminLink' => $this->adminLink
        ]);

   }
   public function editLeaveType($hashId)
    {
        $adminLink = $this->adminLink;

        // Find the leave type by hash_id
        $leave = $this->leaveModel->where('hash_id', $hashId)->first();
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
            return redirect()->to($adminLink)->with('success', 'Leave type updated successfully');;
        } else {
            // Failure: Redirect back with error message
            return redirect()->back()->withInput()->with('error', 'Leave type updated unsuccessfully');
        }


        // If not a POST request, load the edit form with existing data
        $leave = $this->leaveModel->findAll();
        return $this->render($this->viewPrefix . 'company_settings', [
            'config' => config('Company'),
            'activeTab' => setting('Company.protocol') ?? 'smtp',
            'leave' => $leave,
            'leaveType' => $leave, // Pass the specific leave type to the view
        ]);
    }
    public function delete($hashId)
    {

        $leave = $this->leaveModel->where('hash_id', $hashId)->first();
        if (!$leave) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }

        helper('form');
        return $this->render($this->viewPrefix . '_remove_leave_type', [
            'leave' => $leave,
            'adminLink' => $this->adminLink
        ]);
    }

    public function removeLeaveType($hashId){
        $adminLink = $this->adminLink;
        $leave = $this->leaveModel->where('hash_id', $hashId)->first();
        if (!$leave) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }

        $data = [
            'deleted_at' => date('Y-m-d H:i:s'),
        ];

        // Update the specific record using the primary key
        if ($this->leaveModel->update($leave->id, $data)) {
            // Success: Redirect to the leave types page with success message
            return redirect()->to($adminLink)->with('success', 'Leave type removed successfully');
        } else {
            // Failure: Redirect back with error message
            return redirect()->back()->withInput()->with('error', 'leave type removed unsuccessfully');;
        }


        // If not a POST request, load the edit form with existing data
        $leave = $this->leaveModel->findAll();
        return $this->render($this->viewPrefix . 'company_settings', [
            'config' => config('Company'),
            'activeTab' => setting('Company.protocol') ?? 'smtp',
            'leave' => $leave,
            'leaveType' => $leave, // Pass the specific leave type to the view
        ]);
    }

    // Work Settings Methods
    public function addWorkSettings()
    {
        $workSettingsLink = site_url(ADMIN_AREA . '/settings/company/work-settings/');
        $workSettings = $this->workSettingsModel->findall();

        helper('form');
        return $this->render($this->viewPrefix . '_add_work_settings', [
            'workSettings' => $workSettings,
            'workSettingsLink' => $workSettingsLink,
        ]);
    }

    public function AddNewWorkSettings()
    {
        $workSettingsLink = site_url(ADMIN_AREA . '/settings/company/');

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
            return redirect()->to($workSettingsLink)->with('message', 'Work settings saved successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', ['Work settings could not be saved']);
        }
    }

    public function showWorkSettings($id)
    {
        $workSettings = $this->workSettingsModel->find($id);
        if (!$workSettings) {
            return redirect()->back()->with('error', 'Work settings not found');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_show_work_settings', [
            'workSettings' => $workSettings,
        ]);
    }

    public function editWorkSettings($id)
    {
        $workSettingsLink = site_url(ADMIN_AREA . '/settings/company/');
        $WorkSettingsModel = new CompanyWorkSettingsModel();
        $workSettings = $WorkSettingsModel->find($id);
        if (!$workSettings) {
            return redirect()->back()->with('error', 'Work settings not found');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_edit_work_settings', [
            'workSettings' => $workSettings,
            'workSettingsLink' => $workSettingsLink
        ]);
    }

    public function EditWorkSetting($id)
    {
        $workSettingsLink = site_url(ADMIN_AREA . '/settings/company/');

        $workSettings = $this->workSettingsModel->find($id);
        if (!$workSettings) {
            return redirect()->to($workSettingsLink)->with('error', 'Work settings not found');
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
            return redirect()->to($workSettingsLink)->with('success', 'Work settings updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Work settings could not be updated');
        }
    }

    public function deleteWorkSettings($id)
    {
        $workSettingsLink = site_url(ADMIN_AREA . '/settings/company/');
        $workSettings = $this->workSettingsModel->find($id);
        if (!$workSettings) {
            return redirect()->back()->with('error', 'Work settings not found');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_remove_work_settings', [
            'workSettings' => $workSettings,
            'workSettingsLink' => $workSettingsLink
        ]);
    }

    public function RemoveWorkSettings($id)
    {
        $workSettingsLink = site_url(ADMIN_AREA . '/settings/company/');
        $workSettings = $this->workSettingsModel->find($id);
        if (!$workSettings) {
            return redirect()->back()->with('error', 'Work settings not found');
        }

        if ($this->workSettingsModel->delete($workSettings->id)) {
            return redirect()->to($workSettingsLink)->with('success', 'Work settings removed successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Work settings could not be removed');
        }
    }

    public function jobSettingsAdd()
{
    $jobSettingsModel = new JobSettingsModel();
    $jobSettings      = $jobSettingsModel->getSettings();
    $jobSettingsLink  = site_url(ADMIN_AREA . '/settings/company/job-settings/');

    helper('form');

    return $this->render($this->viewPrefix . '_add_job_setting', [
        'jobSettings'     => $jobSettings,
        'jobSettingsLink' => $jobSettingsLink,
    ]);
}

public function jobSettingsStore()
{
    $jobSettingsModel = new JobSettingsModel();
    $adminLink        = site_url(ADMIN_AREA . '/settings/company/');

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
        return redirect()->to($adminLink)->with('errors', $errors);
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

    $jobSettingsModel->saveSettings($data);

    return redirect()->to($adminLink)->with('success', 'Job settings have been saved.');
}

public function addSuccessionRule()
    {
        $PositionsModel = new PositionsModel();
        $successionRulesLink = site_url(ADMIN_AREA . '/settings/company/');
        
        $positions = $PositionsModel->getActivePositions();
        
        helper('form');
        return $this->render($this->viewPrefix . '_add_succession_rule', [
            'positions' => $positions,
            'successionRulesLink' => $successionRulesLink,
        ]);
    }

    public function storeSuccessionRule()
    {
        $SuccessionRulesModel = new SuccessionRulesModel();
        $successionRulesLink = site_url(ADMIN_AREA . '/settings/company/');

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
        
        if ($SuccessionRulesModel->ruleExists($fromPositionId, $toPositionId)) {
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

        if ($SuccessionRulesModel->insert($data)) {
            return redirect()->to($successionRulesLink)->with('success', 'Succession rule added successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Succession rule could not be added');
        }
    }


    public function showSuccessionRule($hashId)
    {
        $SuccessionRulesModel = new SuccessionRulesModel();
        
        $successionRule = $SuccessionRulesModel->getByHashIdWithPositions($hashId);
        if (!$successionRule) {
            return redirect()->back()->with('error', 'Succession rule not found');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_show_succession_rule', [
            'successionRule' => $successionRule,
        ]);
    }

    public function editSuccessionRule($hashId)
    {
        $SuccessionRulesModel = new SuccessionRulesModel();
        $PositionsModel = new PositionsModel();
        $successionRulesLink = site_url(ADMIN_AREA . '/settings/company/');
        
        $successionRule = $SuccessionRulesModel->getByHashId($hashId);
        if (!$successionRule) {
            return redirect()->back()->with('error', 'Succession rule not found');
        }
        
        $positions = $PositionsModel->getActivePositions();

        helper('form');
        return $this->render($this->viewPrefix . '_edit_succession_rule', [
            'successionRule' => $successionRule,
            'positions' => $positions,
            'successionRulesLink' => $successionRulesLink
        ]);
    }

    public function updateSuccessionRule($hashId)
    {
        $SuccessionRulesModel = new SuccessionRulesModel();
        $successionRulesLink = site_url(ADMIN_AREA . '/settings/company/');

        $successionRule = $SuccessionRulesModel->getByHashId($hashId);
        if (!$successionRule) {
            return redirect()->to($successionRulesLink)->with('error', 'Succession rule not found');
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
        
        if ($SuccessionRulesModel->ruleExists($fromPositionId, $toPositionId, $successionRule->id)) {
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

        if ($SuccessionRulesModel->update($successionRule->id, $data)) {
            return redirect()->to($successionRulesLink)->with('success', 'Succession rule updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Succession rule could not be updated');
        }
    }

    public function deleteSuccessionRule($hashId)
    {
        $SuccessionRulesModel = new SuccessionRulesModel();
        $successionRulesLink = site_url(ADMIN_AREA . '/settings/company/');
        
        $successionRule = $SuccessionRulesModel->getByHashIdWithPositions($hashId);
        if (!$successionRule) {
            return redirect()->back()->with('error', 'Succession rule not found');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_remove_succession_rule', [
            'successionRule' => $successionRule,
            'successionRulesLink' => $successionRulesLink
        ]);
    }

    public function removeSuccessionRule($hashId)
    {
        $SuccessionRulesModel = new SuccessionRulesModel();
        $successionRulesLink = site_url(ADMIN_AREA . '/settings/company/');
        
        $successionRule = $SuccessionRulesModel->getByHashId($hashId);
        if (!$successionRule) {
            return redirect()->back()->with('error', 'Succession rule not found');
        }

        if ($SuccessionRulesModel->delete($successionRule->id)) {
            return redirect()->to($successionRulesLink)->with('success', 'Succession rule removed successfully');
        } else {
            return redirect()->back()->with('error', 'Succession rule could not be removed');
        }
    }

    private function generateUniqueHashId(): string
    {
        // Generate 9 random bytes (results in 18 hex characters)
        // You can adjust the number of bytes (e.g., 16 for 32 hex chars) if needed
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        // Optional: Check for collisions (very unlikely with 9 bytes, but good practice for critical systems)
        // $branchModel = new BranchModel();
        // while ($branchModel->where('hash_id', $hashId)->first()) {
        //     $randomBytes = random_bytes(9);
        //     $hashId = bin2hex($randomBytes);
        // }

        return $hashId;
    }
}
