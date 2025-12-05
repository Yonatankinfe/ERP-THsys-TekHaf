<?php

namespace App\Modules\CompanyInformation\Controllers;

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

use App\Modules\CompanyInformation\Models\CompanyInformationModel;

class CompanyInformationController extends AdminController
{
    protected $theme = 'Admin';
    protected $adminLink;
    protected $viewPrefix = 'App\Modules\CompanyInformation\Views\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */

        $this->companyInformationModel = new CompanyInformationModel();
        
        $this->now = Time::now()->toDateTimeString();
        $this->today = date('Y-m-d');

        $this->adminLink = site_url(ADMIN_AREA . '/settings/company-information/');
        
    }


    /**
     * Display the Company settings page.
     */
    public function list()
    {
        // Try to load the first (and only) row from `company`
        $company = $this->companyInformationModel->first();

        $view = $this->viewPrefix . 'form';

        $data = [
            'config' => config('Company'),
            'activeTab' => setting('Company.protocol') ?? 'smtp',
            'company' => $company,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Saves the company settings into the `company_informations` table.
     */
    public function save()
    {
        // 1) Validation rules
        $validationRules = [
            'company_name' => [
                'label' => lang('CompanyInformation.tin'),
                'rules' => 'required|string|min_length[2]|max_length[250]',
            ],
            'tin' => [
                'label' => lang('CompanyInformation.tin'),
                'rules' =>
                    'required|exact_length[10]|regex_match[/^[0-9]{10}$/]',
                'errors' => [
                    'is_unique' =>
                        'The TIN "{value}" already exists. Please use another TIN.',
                    'required' => 'The TIN is required and cannot be empty.',
                ],
            ],
            'company_trade_name' => [
                'label' => lang('CompanyInformation.companyTradeName'),
                'rules' => 'required|string|min_length[2]',
            ],
            'general_manager_name' => [
                'label' => lang('CompanyInformation.generalManagerName'),
                'rules' => 'required|string|min_length[2]',
            ],
            'field_of_business' => [
                'label' => lang('CompanyInformation.fieldOfBusiness'),
                'rules' => 'required|string|min_length[2]',
            ],
            'phone_primary' => [
                'label' => lang('CompanyInformation.phonePrimary'),
                'rules' =>
                    'trim|required|exact_length[16]',
            ],            
        ];

        $validation = \Config\Services::validation();

        if (!$this->validate($validationRules)) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }


        // 2) Gather data from POST
        $companyName = $this->request->getPost('company_name');
        $companyTradeName = $this->request->getPost('company_trade_name');
        $fieldOfBusiness = $this->request->getPost('field_of_business');
        $phonePrimary = $this->request->getPost('phone_primary');
        $phoneMarketing = $this->request->getPost('phone_marketing');
        $phoneWork = $this->request->getPost('telephone_number');
        $email = $this->request->getPost('email');
        $generalManagerName = $this->request->getPost('general_manager_name');
        $postalCode = $this->request->getPost('postal_code');
        $address = $this->request->getPost('address');
        $country = $this->request->getPost('country');
        $city = $this->request->getPost('city');
        $region = $this->request->getPost('region');
        $houseNumber = $this->request->getPost('house_number');
        $tin = $this->request->getPost('tin');
        $vat = $this->request->getPost('vat');
        $fax = $this->request->getPost('fax');
        $website = $this->request->getPost('website');
        
        $existing = $this->companyInformationModel->first();

        if ($existing) {

            // Only update the name; keep existing hash_id
            $data = [
                'hash_id' => $existing->hash_id, // Keep the existing hash_id
                'company_name' => $companyName,
                'company_trade_name' => $companyTradeName,
                'field_of_business' => $fieldOfBusiness,
                'phone_primary' => $phonePrimary,
                'phone_marketing' => $phoneMarketing,
                'telephone_number' => $phoneWork,
                'email' => $email,
                'general_manager_name' => $generalManagerName,
                'postal_code' => $postalCode,
                'address' => $address,
                'country' => $country,
                'city' => $city,
                'region' => $region,
                'house_number' => $houseNumber,
                'website' => $website,
                'tin' => $tin,
                'vat' => $vat,
                'fax' => $fax,
            ];

            $this->companyInformationModel->update($existing->id, $data);

        } else {

            // Generate hash_id and insert new row
            $data = [
                'hash_id' => $this->generateUniqueHashId(),
                'company_name' => $companyName,
                'company_trade_name' => $companyTradeName,
                'field_of_business' => $fieldOfBusiness,
                'phone_primary' => $phonePrimary,
                'phone_marketing' => $phoneMarketing,
                'telephone_number' => $phoneWork,
                'email' => $email,
                'general_manager_name' => $generalManagerName,
                'postal_code' => $postalCode,
                'address' => $address,
                'country' => $country,
                'city' => $city,
                'region' => $region,
                'house_number' => $houseNumber,
                'website' => $website,
                'tin' => $tin,
                'vat' => $vat,
                'fax' => $fax,
            ];

            $this->companyInformationModel->insert($data);
        }


            $message = 'The Company information have been saved.';
            echo alert('primary', "$message");
            exit();

    }

    private function generateUniqueHashId(): string
    {
        // Generate 9 random bytes (results in 18 hex characters)
        // You can adjust the number of bytes (e.g., 16 for 32 hex chars) if needed
        $randomBytes = random_bytes(9);

        $hashId = bin2hex($randomBytes);

        return $hashId;
    }
}
