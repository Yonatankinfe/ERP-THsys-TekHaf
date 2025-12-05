<?php

namespace App\Modules\FinancialDocuments\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\FinancialDocuments\Entities\FinancialDocument;

use Bonfire\Users\Models\UserModel;
use App\Modules\Regions\Models\RegionsModel;
use App\Modules\Clients\Models\ClientModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentItemModel;
use App\Modules\InventoryTransactions\Models\InventoryTransactionsModel;
use App\Modules\VehiclesIdentification\Models\VehiclesIdentificationModel;
use App\Modules\TaxRates\Models\TaxRatesModel;

class SalesInvoicesController extends AdminController
{
    protected $salesInvoiceFilter;
    protected $salesInvoiceModel;
    protected $adminLink;
    protected $salesRepFirstName;
    protected $salesRepLastName;
    protected $inventoryTransactionsModel;
    protected $vehicleModel;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\FinancialDocuments\Views\\';
    protected $modelPrefix = 'App\Modules\FinancialDocuments\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->salesInvoiceFilter = model(
            $this->modelPrefix . 'FinancialDocumentFilter',
        );
        $this->adminLink = site_url(ADMIN_AREA . '/sales-invoices/');
        $this->salesRepFirstName = 0;
        $this->salesRepLastName = 0;

        $this->inventoryTransactionsModel = new InventoryTransactionsModel();
        $this->vehicleModel = new VehiclesIdentificationModel();
    }

    // Sales invoices list
    public function list()
    {
        $itsMe = auth()->user()->can('salesinvoices.list') && auth()->id() > 0;
        $userId = auth()->id();

        $financialDocumentModel = model(
            $this->modelPrefix . 'FinancialDocumentModel',
        );

        $users = new UserModel();

        $user = $users->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $user = $users->find($userId);

        $salesRepFirstName = esc($user->first_name);
        $salesRepLastName = esc($user->last_name);

        if (!$user->inGroup('admin', 'superadmin', 'financemanager', 'finance', 'management', 'general_manager', 'marketing') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $todaySum =
            $financialDocumentModel->sumFinancialDocumentToday(
                'cash_sales_invoice',
            ) +
            $financialDocumentModel->sumFinancialDocumentToday(
                'credit_sales_invoice',
            );

        $past7DaysSum =
            $financialDocumentModel->sumFinancialDocumentPast7Days(
                'cash_sales_invoice',
            ) +
            $financialDocumentModel->sumFinancialDocumentPast7Days(
                'credit_sales_invoice',
            );

        $past30DaysSum =
            $financialDocumentModel->sumFinancialDocumentPast30Days(
                'cash_sales_invoice',
            ) +
            $financialDocumentModel->sumFinancialDocumentPast30Days(
                'credit_sales_invoice',
            );

        if ($user->inGroup('admin', 'superadmin', 'financemanager', 'finance', 'management', 'general_manager', 'marketing')) {
            //$salesInvoiceModel = model($this->modelPrefix . 'InvoiceModel');
            $salesInvoice = $financialDocumentModel
                ->where('type', 'sales_invoice')
                ->orwhere('type', 'cash_sales_invoice')
                ->orwhere('type', 'credit_sales_invoice')
                ->findAll();

            $result = $users->where('id', 1)->first();
            $salesRepFirstName = 0;
            $salesRepLastName = 0;
        } else {
            $salesInvoice = $financialDocumentModel
                ->where('type', 'sales_invoice')
                ->findAll();
            $salesRepFirstName = esc($user->first_name);
            $salesRepLastName = esc($user->last_name);
        }

        // will need to replace next with
        $this->salesInvoiceFilter->filter($this->request->getPost('filters'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'sales_invoice_list';

        return $this->render($view, [
            'salesInvoice' => $salesInvoice,
            'salesRepFirstName' => $salesRepFirstName,
            'salesRepLastName ' => $salesRepLastName,
            'groups' => $groups,
            'itsMe' => $itsMe,
            'todaySum' => $todaySum,
            'past7DaysSum' => $past7DaysSum,
            'past30DaysSum' => $past30DaysSum,
        ]);
    }

    

    /**
     * Display the Show form for a single customer.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show($hashId)
    {
        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can('salesinvoices.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $financialDocumentModel = model(
            $this->modelPrefix . 'FinancialDocumentModel',
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument = $financialDocumentModel
            ->where('hash_id', $hashId)
            ->first();

        if ($financialDocument === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('FinancialDocuments.salesInvoice'),
                    ]),
                );
        }

        $user = $userModel->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('salesinvoices.edit') &&
            intval($financialDocument->user_id) === $currentUserId;

        $salesInvoiceTypes = ['cash_sales_invoice', 'credit_sales_invoice'];

        // Check if the type is a sales invoice
        $itsSales = in_array($financialDocument->type, $salesInvoiceTypes);

        if (!$user->inGroup('admin', 'superadmin', 'financemanager', 'finance', 'management', 'general_manager', 'marketing') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // If not sales (Credit or Cash Sales Invoice)
        if (!$itsSales) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('FinancialDocuments.notSalesInvoice'));
        }

        // Assigned HashId
        if (!empty($financialDocument->hash_id)) {
            $hash_id = $financialDocument->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        // Get added by full name
        $agent = $userModel->find($financialDocument->user_id);
        //  Get client details
        $client = $clientModel->find($financialDocument->client_id);

        // Get items details
        $financialDocumentItems = $financialDocumentItemModel->getItemsByDocumentId(
            $financialDocument->id,
        );

        helper('form');

        return $this->render($this->viewPrefix . 'sales_invoice_show', [
            'hash_id' => $hash_id,
            'financialDocument' => $financialDocument,
            'client' => $client,
            'agent' => $agent,
            'items' => $financialDocumentItems,
            'adminLink' => $this->adminLink,
        ]);
    }


    /**
     * Display the "new invoice" form.
     */
    public function create()
    {
        if (!auth()->user()->can('salesinvoices.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $financialDocumentModel = model(
            $this->modelPrefix . 'FinancialDocumentModel',
        );
        $financialDocument = new FinancialDocument();

        // Get the latest quote reference number (for the current year)
        $lastReferenceNumber = $financialDocumentModel
            ->select('reference_number')
            ->where('type', 'cash_sales_invoice')
            ->orderBy('id', 'DESC') // Sort by id to get the latest
            ->first();

        $vehicles = $this->vehicleModel
            ->where('status', 'active')
            ->orderBy('chassis_number', 'asc')
            ->findAll();

        // Extract the number part from the reference number
        $referenceNumber = $this->generateNextReferenceNumber(
            $lastReferenceNumber,
        );

        $hash_id = $this->generateUniqueHashId();
        $salesTypeOptions = $financialDocumentModel->getSalesTypeOptions();

        return $this->render($this->viewPrefix . 'sales_invoice_form', [
            'financialDocument' => $financialDocument,
            'hash_id' => $hash_id,
            'reference_number' => $referenceNumber,
            'salesTypeOptions' => $salesTypeOptions,
            'vehicles' => $vehicles,
            'adminLink' => $this->adminLink,
        ]);
    }

    

    /**
     * Display the Edit form for a single item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit($hashId)
    {
        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can('salesinvoices.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $financialDocumentModel = model(
            $this->modelPrefix . 'FinancialDocumentModel',
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument = $financialDocumentModel
            ->where('hash_id', $hashId)
            ->first();

        if ($financialDocument === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('FinancialDocuments.salesInvoice'),
                    ]),
                );
        }

        $user = $userModel->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('salesinvoices.edit') &&
            intval($financialDocument->user_id) === $currentUserId;

        if (
            !$user->inGroup(
                'admin',
                'superadmin',
                'finance',
                'financemanager',
            ) &&
            !$itsMe
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Assigned HashId
        if (!empty($financialDocument->hash_id)) {
            $hash_id = $financialDocument->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        $items = $financialDocumentItemModel->getItemsByDocumentId(
            $financialDocument->id,
        );

        // Assigned HashId
        if (!empty($financialDocument->reference_number)) {
            $referenceNumber = $financialDocument->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $financialDocumentModel
                ->select('reference_number')
                ->where('type', 'quote')
                ->orderBy('id', 'DESC') // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        // Get Tractors from
        $vehicles = $this->vehicleModel
            ->orderBy('chassis_number', 'asc')
            ->findAll();

        // Get agent details
        $agent = $userModel->find($financialDocument->user_id);

        //  Get client details
        $client = $clientModel->find($financialDocument->client_id);
        $salesTypeOptions = $financialDocumentModel->getSalesTypeOptions();

        helper('form');
        return $this->render($this->viewPrefix . 'sales_invoice_form', [
            'hash_id' => $hash_id,
            'financialDocument' => $financialDocument,
            'items' => $items,
            'client' => $client,
            'salesTypeOptions' => $salesTypeOptions,
            'vehicles' => $vehicles,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Creates new or saves an edited invoice with atomicity.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $db = \Config\Database::connect(); // Get the database connection
        $db->transStart(); // Start transaction

        $itemModel = new ItemModel();

        try {
            $financialDocumentId = $this->request->getPost('id');
            $financialDocumentHashId = $this->request->getPost('hash_id');

            // Need this link to use in ->to instead of ->back
            $currentUrl = $this->adminLink . ($financialDocumentId ?: 'new');
            $currentEditUrl =
                $this->adminLink .
                ('edit/' . $financialDocumentHashId ?: 'new');

            if (!auth()->user()->can('salesinvoices.edit')) {
                return redirect()
                    ->to($currentUrl)
                    ->with('error', lang('Bonfire.notAuthorized'));
            }

            $financialDocumentModel = model(
                $this->modelPrefix . 'FinancialDocumentModel',
            );

            $financialDocumentItemModel = new FinancialDocumentItemModel();

            $financialDocument =
                $financialDocumentId !== null
                    ? $financialDocumentModel->find($financialDocumentId)
                    : new FinancialDocument();

            if ($financialDocument === null) {
                $db->transRollback(); // Rollback transaction
                return redirect()
                    ->to($currentUrl)
                    ->withInput()
                    ->with(
                        'error',
                        lang('Bonfire.resourceNotFound', [
                            lang('FinancialDocuments.salesInvoice'),
                        ]),
                    );
            }

            $financialDocument->fill($this->request->getPost());

            // Load request data
            $requestData = $this->request->getPost();

            $issueDate = $this->request->getPost('issue_date');
            $dueDate = $this->request->getPost('due_date');
            $fsNumber = $this->request->getPost('fs_number');
            $memos = $this->request->getPost('memos');
            $clientId = $this->request->getPost('client_id');
            $subTotal = $this->request->getPost('sub_total_amount');
            $taxAmount = $this->request->getPost('tax_amount');
            $grandTotal = $subTotal + $taxAmount;
            $type = $this->request->getPost('type');

            $itemIdArray = $this->request->getPost('itemid');

            $status = 'paid';
            $approvalStatus = 'approved';

            $validation = \Config\Services::validation();

            $validationRules = [
                'client_id' => [
                    'label' => lang('FinancialDocuments.labelCustomerId'),
                    'rules' => 'required|integer',
                ],
                'company_name' => [
                    'label' => lang('FinancialDocuments.labelCustomerName'),
                    'rules' => 'required',
                ],
                'issue_date' => [
                    'label' => lang('FinancialDocuments.labelSalesInvoiceDate'),
                    'rules' => 'required|valid_date[Y-m-d]',
                ],
                'reference_number' => [
                    'label' => lang('FinancialDocuments.labelSalesInvoiceReferenceNumberPlaceholder'),
                    'rules' => 'required',
                ],
                'fs_number' => [
                    'label' => lang('FinancialDocuments.labelFSNumber'),
                    'rules' => 'required|exact_length[10]',
                ],
                'type' => [
                    'label' => lang('FinancialDocuments.labelSalesType'),
                    'rules' => 'required',
                ],
                'itemid.*' => [
                    'label' => lang('FinancialDocuments.labelItemId'),
                    'rules' => 'required|integer',
                ],
                'itemdescription.*' => [
                    'label' => lang('FinancialDocuments.labelItemDescriptionOption2'),
                    'rules' => 'required',
                ],
                'itemquantity.*' => [
                    'label' => lang('FinancialDocuments.labelItemQuantity2'),
                    'rules' => 'required|integer|greater_than[0]',
                ],
                'itemprice.*' => [
                    'label' => lang('FinancialDocuments.labelItemUnitPrice2'),
                    'rules' => 'required|decimal|greater_than[0]',
                ],

                'line_total.*' => [
                'label' => lang('FinancialDocuments.labelItemLineTotal'),
                'rules' => 'required|decimal|greater_than[0]',
                ],

                'sub_total_amount' => [
                    'label' => lang('FinancialDocuments.labelInvoiceSubTotal'),
                    'rules' => 'required|decimal|greater_than[0]',
                ],
                'grand_total_amount' => [
                    'label' => lang('FinancialDocuments.labelInvoiceGrandTotal'),
                    'rules' => 'required|decimal|greater_than[0]',
                ],
            ];

            if (!$this->validate($validationRules)) {
                foreach ($validation->getErrors() as $message) {
                    echo alert('danger', "$message");
                }
                $db->transRollback(); // Rollback transaction
                exit();
            }

            // Handle create and update
            if (!empty($requestData['id'])) {
                // Update existing invoice
                $financialDocumentId = $requestData['id'];
                $hash_id = $requestData['hash_id'];
                $referenceNumber = $requestData['reference_number'];

                $financialDocument->fill($this->request->getPost());
                $financialDocument->grand_total_amount = $subTotal + $taxAmount;

                if ($financialDocument->hasChanged()) {
                    $financialDocumentModel->save($financialDocument);
                }
            } else {
                $hash_id = $this->generateUniqueHashId();
                $referenceNumber = $this->generateReferenceNumber($type);

                $invoiceData = [
                    'hash_id' => $hash_id,
                    'user_id' => auth()->id(),
                    'type' => $type,
                    'status' => $status,
                    'approval_status' => $approvalStatus,
                    'client_id' => $clientId,
                    'issue_date' => $issueDate,
                    'reference_number' => $referenceNumber,
                    'fs_number' => $fsNumber,
                    'memos' => $memos,
                    'sub_total_amount' => $subTotal,
                    'tax_amount' => $taxAmount,
                    'grand_total_amount' => $grandTotal,
                    'created_by' => auth()->id(),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];

                $financialDocumentId = $financialDocumentModel->insert(
                    $invoiceData,
                    true,
                );
            }

            // Handle item rows
            if (!empty($requestData['itemdescription'])) {
                $financialDocumentItemModel
                    ->where('financial_document_id', $financialDocumentId)
                    ->delete();

                $this->inventoryTransactionsModel
                    ->where('transaction_type', 'sale')
                    ->where('reference_id', $financialDocumentId)
                    ->delete();

                foreach (
                    $requestData['itemdescription']
                    as $index => $description
                ) {
                    $vehicleId =
                        $requestData['vehicleidentificationid'][$index];

                    $existingVehicle = $financialDocumentItemModel
                        ->where('vehicle_identification_id', $vehicleId)
                        ->where(
                            'financial_document_id !=',
                            $financialDocumentId,
                        )
                        ->first();

                    if ($existingVehicle) {
                        $vehicleId = null;
                    }

                    $itemData = [
                        'financial_document_id' => $financialDocumentId,
                        'item_id' => $requestData['itemid'][$index],
                        'item_description' => $description,
                        'unit_price' => $requestData['itemprice'][$index],
                        'quantity' => $requestData['itemquantity'][$index],
                        'line_amount' => $requestData['line_total'][$index],
                        'tax_rate_id' =>
                            $requestData['itemdefaulttaxrateid'][$index],
                        'tax_rate' =>
                            $requestData['itemdefaulttaxrateamount'][$index],
                        'line_tax_amount' =>
                            $requestData['line_tax_amount'][$index],
                        'vehicle_identification_id' => $vehicleId,
                    ];

                    $financialDocumentItemModel->insert($itemData);

                    if (!empty($vehicleId)) {
                        $this->vehicleModel->updateVehicleStatusToSold(
                            $vehicleId,
                        );
                    }



                    
                    $itemId = $requestData['itemid'][$index];
                    $itemQuantity =  $requestData['itemquantity'][$index];
                    $item = $itemModel->find($itemId);

                // Check if the item exists and is a stock item
                    if ($item && $item->type == 'stock_item') {
                        try {
                            $itemModel->reduceStock(
                                $itemId,
                                $itemQuantity,
                                $financialDocumentId,
                                $issueDate,
                                $referenceNumber,
                                "Sale via Invoice # $referenceNumber",
                            );
                        } catch (\Exception $e) {
                            echo alert('danger', $e->getMessage());
                            exit();
                        }
                    }


                }
            }

            $db->transComplete(); // Complete the transaction

            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed.');
            }

            session()->setFlashdata(
                'primary',
                lang('Bonfire.resourceSaved', [
                    lang('FinancialDocuments.salesInvoice'),
                ]),
            );

                   
            return $this->response
                ->setHeader(
                    'HX-Redirect',
                    $this->adminLink . 'edit/' . $hash_id,
                )
                ->setStatusCode(200);
        } catch (\Exception $e) {
            $db->transRollback(); // Rollback transaction on error
            log_message(
                'error',
                'Error saving financial document: ' . $e->getMessage(),
            );

            /*return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with('error', lang('Bonfire.unexpectedError'));
                */

                echo alert('danger', $e->getMessage());
                exit();
        }
    }




     /**
     * Display the Print form for a single sales invoice.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function print($hashId)
    {
        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can('salesinvoices.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $financialDocumentModel = model(
            $this->modelPrefix . 'FinancialDocumentModel',
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument = $financialDocumentModel
            ->where('hash_id', $hashId)
            ->first();

        if ($financialDocument === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('FinancialDocuments.salesInvoice'),
                    ]),
                );
        }

        $user = $userModel->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('salesinvoices.edit') &&
            intval($financialDocument->user_id) === $currentUserId;

        $salesInvoiceTypes = ['cash_sales_invoice', 'credit_sales_invoice'];

        // Check if the type is a sales invoice
        $itsSales = in_array($financialDocument->type, $salesInvoiceTypes);

        if (!$user->inGroup('admin', 'superadmin', 'financemanager', 'finance', 'management', 'general_manager', 'marketing') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // If not sales (Credit or Cash Sales Invoice)
        if (!$itsSales) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('FinancialDocuments.notSalesInvoice'));
        }

        // Assigned HashId
        if (!empty($financialDocument->hash_id)) {
            $hash_id = $financialDocument->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        // Get added by full name
        $agent = $userModel->find($financialDocument->user_id);
        //  Get client details
        $client = $clientModel->find($financialDocument->client_id);

        // Get items details
        $financialDocumentItems = $financialDocumentItemModel->getItemsByDocumentId(
            $financialDocument->id,
        );

        helper('form');

        return $this->render($this->viewPrefix . 'sales_invoice_print', [
            'hash_id' => $hash_id,
            'financialDocument' => $financialDocument,
            'client' => $client,
            'agent' => $agent,
            'items' => $financialDocumentItems,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $salesInvoiceId)
    {
        if (!auth()->user()->can('invoices.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $salesInvoiceModel = model($this->modelPrefix . 'InvoiceModel');
        /** @var User|null $user */
        $salesInvoice = $salesInvoiceModel->find($salesInvoiceId);

        if ($salesInvoice === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Invoices.item')]),
                );
        }

        if (!$salesInvoiceModel->delete($salesInvoice->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', [lang('Invoices.item')]),
            );
    }

    /**
     * Deletes multiple salesrep from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('invoices.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourcesNotSelected', [
                        lang('Invoices.salesrep'),
                    ]),
                );
        }
        $ids = array_keys($ids);

        $salesInvoiceModel = model($this->modelPrefix . 'InvoiceModel');

        if (!$salesInvoiceModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [lang('Invoices.salesrep')]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $salesInvoiceModel = model($this->modelPrefix . 'FinancialDocumentModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $salesInvoiceModel->getValidationRules([
                'only' => [$fieldName, 'id'],
            ]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with item slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $salesInvoiceModel = model($this->modelPrefix . 'InvoiceModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $salesInvoiceModel
                ->asArray()
                ->select('slug')
                ->like('slug', $slug, 'after')
                ->where('id !=', $pgId)
                ->findAll();
            $flatList = $this->flattenArray($list, 'slug');
            // TODO: rewrite with text helper increment_string('file-4') function ?
            if (in_array($slug, $flatList)) {
                $i++;
                while (in_array($slug . $sep . $i, $flatList)) {
                    $i++;
                }
            }

            return $i > 0 ? $slug . $sep . $i : $slug;
        }
        return $inputSlug;
    }

    private function flattenArray($array, $key)
    {
        $result = [];
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }

    private function getTinyMCE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' =>
                'https://cdn.tiny.cloud/1/' .
                config('Invoices')->tinymceApiKey .
                '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Invoices\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }

    // Generate reference number
    public function generateReferenceNumber($type = 'cash_sales_invoice')
    {
        $db = \Config\Database::connect();
        $currentYear = date('Y');
        $invoiceNumber = '';

        // Define the prefix based on the type
        $prefix = match ($type) {
            'cash_sales_invoice' => 'CSI',
            'credit_sales_invoice' => 'CRSI',
            default => throw new \InvalidArgumentException(
                'Invalid type provided.',
            ),
        };

        $db->transStart();

        // Check if an entry exists for the type and year
        $query = $db
            ->table('financial_document_number_tracker')
            ->where(['type' => $type, 'year' => $currentYear])
            ->get();

        if ($query->getNumRows() > 0) {
            // Increment the last number
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;

            // Update the last number
            $db->table('financial_document_number_tracker')
                ->where(['type' => $type, 'year' => $currentYear])
                ->update(['last_number' => $newNumber]);
        } else {
            // Create an entry for the new type and year
            $newNumber = 1;
            $db->table('financial_document_number_tracker')->insert([
                'type' => $type,
                'year' => $currentYear,
                'last_number' => $newNumber,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Failed to generate invoice number.');
        }

        // Format the invoice number (e.g., "CSI-2024-001" or "CRSI-2024-001")
        $invoiceNumber = sprintf(
            '%s-%d-%04d', // Format: PREFIX-YEAR-0001
            $prefix,
            $currentYear,
            $newNumber,
        );

        return $invoiceNumber;
    }

    // lastReference
    private function generateNextReferenceNumber($lastReference)
    {
        $currentYear = date('Y');
        $invoicePrefix = 'CSI'; // Prefix for Cash sales invoices (e.g., "CSI")

        // If there is a last invoice, extract its number
        if ($lastReference) {
            $lastReferenceNumber = $lastReference->reference_number;
            // Extract the numeric part after the year prefix
            $lastParts = explode('-', $lastReferenceNumber);

            // Check if last number is valid and in the same year
            if (count($lastParts) === 3 && $lastParts[1] == $currentYear) {
                $lastNumber = (int) $lastParts[2];
            } else {
                $lastNumber = 0; // If it's the first invoice of the year
            }
        } else {
            $lastNumber = 0; // No invoices yet, start from 0
        }

        // Increment the last number by 1
        $newNumber = $lastNumber + 1;

        // Generate the new invoice number
        return sprintf('%s-%d-%04d', $invoicePrefix, $currentYear, $newNumber);
    }

    /**
     *
     */
    public function clientAutocomplete()
    {
        if ($this->request->isAJAX()) {
            // $itsMe = auth()->user()->can('quotes.create') && auth()->id() > 0;
            $userId = auth()->id();

            $users = new UserModel();

            $user = $users->find($userId);

            $groups = setting('AuthGroups.groups');
            asort($groups);

            $searchTerm = $this->request->getGet('term');
            // $searchTerm = $this->request->getPost('company_name');
            $clientModel = new ClientModel();

            if (
                $user->inGroup(
                    'admin',
                    'superadmin',
                    'marketing',
                    'finance',
                    'financemanager',
                )
            ) {
                // Search clients matching the term
                $clients = $clientModel
                    ->like('title', $searchTerm)
                    ->orLike('tin', $searchTerm)
                    ->orLike('phone', $searchTerm)
                    ->orLike('primary_email', $searchTerm)
                    ->orderBy('title', 'ASC')
                    ->findAll(10); // Limit to 10 results
            } else {
                // Search clients matching the term
                $clients = $clientModel
                    ->where('user_id', $userId)
                    ->groupStart()
                    ->like('title', $searchTerm)
                    ->orLike('tin', $searchTerm)
                    ->orLike('phone', $searchTerm)
                    ->groupEnd()
                    ->orderBy('title', 'ASC')
                    ->findAll(10); // Limit to 10 results
            }

            // Prepare response data
            $data = [];
            foreach ($clients as $client) {
                $data[] = [
                    'id' => $client->id,
                    'value' => mb_strtoupper(strtolower($client->title)),
                    'title' => mb_strtoupper(strtolower($client->title)) . ' ' . $client->phone,
                    'tin' => $client->tin,
                    'phone' => $client->phone,
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    /**
     *
     */
    public function itemAutocomplete()
    {
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('term');

            $itemModel = new ItemModel();
            $taxRateModel = new TaxRatesModel();

            // Search clients matching the term
            $items = $itemModel
                ->like('code', $searchTerm)
                ->orLike('title', $searchTerm)
                ->orLike('category_type', $searchTerm)
                ->orderBy('title', 'ASC')
                ->findAll(10); // Limit to 10 results

            // Prepare response data
            $data = [];
            foreach ($items as $i) {
                $taxRate = null;
                // Retrieve the tax rate from the tax_rates table
                if (!empty($i->default_tax_rate_id)) {
                    $taxRate = $taxRateModel->find($i->default_tax_rate_id);
                }

                $itemValue = $i->code . ' | ' . strtoupper(strtolower($i->title));
                $itemValue = strtoupper(strtolower($itemValue));
                $title = strtoupper(strtolower($i->title));
                $code = $i->code;
                $sellingPrice = $i->price;
                $defaultRateId = $i->default_tax_rate_id;

                $itemValueNew =  $i->code . ' - ' . strtoupper(strtolower($i->title));

                $data[] = [
                    'id' => $i->id,
                    'value' => $itemValueNew,
                    'title' => $title,
                    'code' => $code,
                    'unit_price' => $sellingPrice,
                    'default_tax_rate_id' => $defaultRateId,
                    
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    // itemAutocompleteTwo must be used
    public function itemAutocompleteTwo()
    {
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('userid');

            $itemModel = new ItemModel();
            $taxRateModel = new TaxRatesModel();

            // Search clients matching the term
            $items = $itemModel
                ->like('code', $searchTerm)
                ->orderBy('title', 'ASC')
                ->findAll(10); // Limit to 10 results

            // Prepare response data
            $data = [];
            foreach ($items as $i) {
                $taxRate = null;
                // Retrieve the tax rate from the tax_rates table
                if (!empty($i->default_tax_rate_id)) {
                    $taxRate = $taxRateModel->find($i->default_tax_rate_id);
                }

                $itemId = esc($i->id);
                $defaultTaxRateId = esc($i->default_tax_rate_id);
                $itemTitle = strtoupper(strtolower(esc($i->title)));
                $itemPrice = esc($i->price);
                $itemQuantity = 1;
                $itemLineTotal = $itemPrice * $itemQuantity;

                if ($itemPrice === null || $itemPrice == 0.00) {
                            $itemPrice = '1.00'; // Set default price
                }

                $data[] = [
                    'id' => $i->id,
                    'value' => $itemTitle,
                    'title' => $itemTitle,
                    'itemid' => $itemId,
                    'itemdescription' => $itemTitle,
                    'itemprice' => $itemPrice,
                    'itemdefaulttaxrateid' => $defaultTaxRateId,
                    'itemdefaulttaxrateamount' => $taxRate
                        ? $taxRate->rate / 100
                        : 0, // Use tax rate or default to 0
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    //
    protected function getInvoiceItems($financialDocumentId)
    {
        // Load the FinancialDocumentModel
        $financialDocumentModel = new FinancialDocumentModel();

        // Fetch the financial document to check its type
        $financialDocument = $financialDocumentModel->find(
            $financialDocumentId,
        );

        if (!$financialDocument) {
            throw new \Exception('Invoice not found.');
        }

        // Ensure the type is a valid sales-related type
        if (
            !in_array($financialDocument->type, [
                'sales_invoice',
                'cash_sales_invoice',
                'credit_sales_invoice',
            ])
        ) {
            throw new \Exception('Invalid document type for sales invoice.');
        }

        // Load the FinancialDocumentItemModel
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        // Fetch items related to the specific invoice
        $items = $financialDocumentItemModel
            ->where('financial_document_id', $financialDocumentId)
            ->findAll();

        return $items;
    }
}
