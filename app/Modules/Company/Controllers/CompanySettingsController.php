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
use App\Modules\Leaves\Models\DocumentTypeModel;
use App\Modules\Company\Models\CompanyModel;
use App\Modules\Company\Models\LeaveTypeModel;
use App\Modules\Company\Models\CompanyWorkSettingsModel;
use App\Modules\Payroll\Models\BanksModel;


class CompanySettingsController extends AdminController
{
    protected $theme      = 'Admin';
    protected $adminLink;
    protected $viewPrefix = 'App\Modules\Company\Views\\';

    /**
     * Display the Company settings page.
     */
    public function index()
    {
        $model = new CompanyModel();
        $LeaveModel = new LeaveTypeModel();
        $WorkSettingsModel = new CompanyWorkSettingsModel();
        $BanksModel = new BanksModel();

        $documenType = new DocumentTypeModel();

        $adminLink = site_url(ADMIN_AREA . '/settings/company/');
        $workSettingsLink = site_url(ADMIN_AREA . '/settings/company/work-settings/');

        // Try to load the first (and only) row from `company`
        $company = $model->first();
        $leave = $LeaveModel->findall();
        $workSettings = $WorkSettingsModel->findall();
        $banks = $BanksModel->getActiveBanks();

        $documenTypes = $documenType->findall();

        return $this->render($this->viewPrefix . 'company_settings', [
            'config'    => config('Company'),
            'activeTab' => setting('Company.protocol') ?? 'smtp',
            'leave' => $leave,
            'workSettings' => $workSettings,
            'banks' => $banks,

            'documenTypes' => $documenTypes,
            'adminLink' => $adminLink,
            'workSettingsLink' => $workSettingsLink,
            'company'   => $company, // so that $company->company_name is available in the view
        ]);
    }

    /**
     * Saves the company settings into the `company` table.
     */
    public function save()
    {
        $model = new CompanyModel();
        $adminLink = site_url(ADMIN_AREA . '/settings/company/');

        // 1) Validation rules
        $rules = [

            'company_name' => [
                'label' => 'Company name',
                'rules' => 'required|string|min_length[2]',
            ],
            'TIN' => 'required|string|min_length[2]',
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

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        /*if (! $this->validate($rules)) {
                foreach ($this->validator->getErrors() as $message) {
                    echo alert('danger', "$message");
                }
                 exit();
            }*/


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
        $TIN = $this->request->getPost('TIN');
        $VAT = $this->request->getPost('VAT');
        $fax = $this->request->getPost('fax');
        $website = $this->request->getPost('website');
        $paymentBankId = $this->request->getPost('payment_bank_id');
        // 3) Check if a row already exists
        $existing = $model->first();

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
                'TIN' => $TIN,
                'VAT' => $VAT,
                'fax' => $fax,
                'payment_bank_id' => $paymentBankId,

            ];
            $model->update($existing->id, $data);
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
                'payment_bank_id' => $paymentBankId,
            ];



            $model->insert($data);
        }
        return redirect()->to($adminLink)->with('success', 'The Company have been saved.');
    }

    public function addLeaveType()
    {
        $LeaveModel = new LeaveTypeModel();
        $adminLink = site_url(ADMIN_AREA . '/settings/company/');
        // Try to load the first (and only) row from `company`
        $leave = $LeaveModel->findall();

        helper('form');
        return $this->render($this->viewPrefix . '_add_leave_type', [
            'leave' => $leave,
            'adminLink' => $adminLink,
        ]);
    }

    public function addNewLeaveType()
    {
        $LeaveModel = new LeaveTypeModel();
        $adminLink = site_url(ADMIN_AREA . '/settings/company/');

        // Check if the request is a POST

        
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
        if ($LeaveModel->insert($data)) {
            // Success: Redirect to the leave types page with success message
            return redirect()->to($adminLink)->with('message', lang('Bonfire.resourceSaved', [lang('LeaveTypes.leaveType')]));
        } else {
            // Failure: Redirect back with error message
            return redirect()->back()->withInput()->with('errors', [lang('Bonfire.resourceNotSaved', [lang('LeaveTypes.leaveType')])]);
        }


        // If not a POST request, load the leave types view
        $leave = $LeaveModel->findAll();
        return $this->render($this->viewPrefix . 'company_settings', [
            'config' => config('Company'),
            'activeTab' => setting('Company.protocol') ?? 'smtp',
            'leave' => $leave,
        ]);
    }

    public function show($hashId)
    {
        $LeaveModel = new LeaveTypeModel();


        $leave = $LeaveModel->where('hash_id', $hashId)->first();
        if (!$leave) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }

        helper('form');
        return $this->render($this->viewPrefix . '_show_leave_type', [
            'leave' => $leave,
        ]);
    }
   public function documentTypeShow($hashId){

        $DocumentTypeModel = new DocumentTypeModel();

        $document = $DocumentTypeModel->where('hash_id',$hashId)->first();
        if(!$document){
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('DocumentType.documentType')]));
        }

        helper('form');
        return $this->render($this->viewPrefix . '_show_document',[
            'document' => $document
        ]);
    }
    public function documentTypesAdd(){
        $adminLink = site_url(ADMIN_AREA . '/settings/company/');
        $DocumentTypeModel = new DocumentTypeModel();

        helper('form');
        return $this->render($this->viewPrefix . '_add_document_type', [
            'DocumentTypeModel' => $DocumentTypeModel,
            'adminLink' => $adminLink
        ]);

    }
    public function documentTypeStore()
    {
        $adminLink = site_url(ADMIN_AREA . '/settings/company/');
        $DocumentTypeModel = new DocumentTypeModel();

        $data = [
            'hash_id' => $this->generateUniqueHashId(),
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ];

        if ($DocumentTypeModel->insert($data)) {
            return redirect()->to($adminLink)->with('success', lang('DocumentType.createdSuccessfully'));
        }

        return redirect()->to($adminLink)->with('error', lang('DocumentType.createFailed'));
    }
    public function documentTypesEdit($hashId){

        $adminLink = site_url(ADMIN_AREA . '/settings/company/');
        $DocumentTypeModel = new DocumentTypeModel();
        $DocumentType = $DocumentTypeModel->where('hash_id', $hashId)->first();
        if (!$DocumentType) {
            return redirect()->to($adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }
        
        helper('form');
        return $this->render($this->viewPrefix . '_edit_document_type', [
            'DocumentType' => $DocumentType,
            'adminLink' =>$adminLink
        ]);
    }

    public function documentTypeUpdate($hashId): RedirectResponse
    {
        $adminLink = site_url(ADMIN_AREA . '/settings/company/');

        $DocumentTypeModel = new DocumentTypeModel();
        $document = $DocumentTypeModel->where('hash_id', $hashId)->first();
        if (!$document) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('DocumentType.documentType')]));
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ];

        if ($DocumentTypeModel->update($document->id, $data)) {
            return redirect()->to($adminLink)->with('success', lang('DocumentType.updatedSuccessfully'));
        }

        return redirect()->to($adminLink)->with('error', lang('DocumentType.updateFailed'));
    }



  
   public function edit($hashId){
        $adminLink = site_url(ADMIN_AREA . '/settings/company/');
        $LeaveModel = new LeaveTypeModel();
        $leave = $LeaveModel->where('hash_id', $hashId)->first();
        if (!$leave) {

        return redirect()->to($adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));

        }

        helper('form');
        return $this->render($this->viewPrefix . '_edit_leave_type', [
            'leave' => $leave,
            'adminLink' => $adminLink
        ]);

   }
   public function editLeaveType($hashId)
    {
        $LeaveModel = new LeaveTypeModel();
        $adminLink = site_url(ADMIN_AREA . '/settings/company/');

        // Find the leave type by hash_id
        $leave = $LeaveModel->where('hash_id', $hashId)->first();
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
        if ($LeaveModel->update($leave->id, $data)) {
            // Success: Redirect to the leave types page with success message
            return redirect()->to($adminLink)->with('success', 'Leave type updated successfully');;
        } else {
            // Failure: Redirect back with error message
            return redirect()->back()->withInput()->with('error', 'Leave type updated unsuccessfully');
        }


        // If not a POST request, load the edit form with existing data
        $leave = $LeaveModel->findAll();
        return $this->render($this->viewPrefix . 'company_settings', [
            'config' => config('Company'),
            'activeTab' => setting('Company.protocol') ?? 'smtp',
            'leave' => $leave,
            'leaveType' => $leave, // Pass the specific leave type to the view
        ]);
    }
    public function delete($hashId)
    {

        $adminLink = site_url(ADMIN_AREA . '/settings/company/');
        $LeaveModel = new LeaveTypeModel();
        $leave = $LeaveModel->where('hash_id', $hashId)->first();
        if (!$leave) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }

        helper('form');
        return $this->render($this->viewPrefix . '_remove_leave_type', [
            'leave' => $leave,
            'adminLink' => $adminLink
        ]);
    }

    public function removeLeaveType($hashId){
        $adminLink = site_url(ADMIN_AREA . '/settings/company/');
        $LeaveModel = new LeaveTypeModel();
        $leave = $LeaveModel->where('hash_id', $hashId)->first();
        if (!$leave) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Leave.leaveType')]));
        }

        $data = [
            'deleted_at' => date('Y-m-d H:i:s'),
        ];

        // Update the specific record using the primary key
        if ($LeaveModel->update($leave->id, $data)) {
            // Success: Redirect to the leave types page with success message
            return redirect()->to($adminLink)->with('success', 'Leave type removed successfully');
        } else {
            // Failure: Redirect back with error message
            return redirect()->back()->withInput()->with('error', 'leave type removed unsuccessfully');;
        }


        // If not a POST request, load the edit form with existing data
        $leave = $LeaveModel->findAll();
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
        $WorkSettingsModel = new CompanyWorkSettingsModel();
        $workSettingsLink = site_url(ADMIN_AREA . '/settings/company/work-settings/');
        $workSettings = $WorkSettingsModel->findall();

        helper('form');
        return $this->render($this->viewPrefix . '_add_work_settings', [
            'workSettings' => $workSettings,
            'workSettingsLink' => $workSettingsLink,
        ]);
    }

    public function AddNewWorkSettings()
    {
        $WorkSettingsModel = new CompanyWorkSettingsModel();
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
        if ($WorkSettingsModel->insert($data)) {
            return redirect()->to($workSettingsLink)->with('message', 'Work settings saved successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', ['Work settings could not be saved']);
        }
    }

    public function showWorkSettings($id)
    {
        $WorkSettingsModel = new CompanyWorkSettingsModel();
        $workSettings = $WorkSettingsModel->find($id);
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
        $WorkSettingsModel = new CompanyWorkSettingsModel();
        $workSettingsLink = site_url(ADMIN_AREA . '/settings/company/');

        $workSettings = $WorkSettingsModel->find($id);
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

        if ($WorkSettingsModel->update($workSettings->id, $data)) {
            return redirect()->to($workSettingsLink)->with('success', 'Work settings updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Work settings could not be updated');
        }
    }

    public function deleteWorkSettings($id)
    {
        $workSettingsLink = site_url(ADMIN_AREA . '/settings/company/');
        $WorkSettingsModel = new CompanyWorkSettingsModel();
        $workSettings = $WorkSettingsModel->find($id);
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
        $WorkSettingsModel = new CompanyWorkSettingsModel();
        $workSettings = $WorkSettingsModel->find($id);
        if (!$workSettings) {
            return redirect()->back()->with('error', 'Work settings not found');
        }

        if ($WorkSettingsModel->delete($workSettings->id)) {
            return redirect()->to($workSettingsLink)->with('success', 'Work settings removed successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Work settings could not be removed');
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
