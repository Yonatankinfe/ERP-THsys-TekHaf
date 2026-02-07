<?php

namespace App\Modules\Purchasing\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Users\Models\UserModel;
use App\Modules\Purchasing\Models\PurchaseOrderModel;
use App\Modules\Purchasing\Models\PurchaseOrderItemModel;
use App\Modules\Purchasing\Models\SupplierModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\TaxRates\Models\TaxRatesModel;
use App\Modules\Purchasing\Models\PurchaseRequisitionModel;
use App\Modules\Purchasing\Models\PurchaseRequisitionItemModel;
use App\Modules\Company\Models\CompanyModel;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Purchasing\Entities\PurchaseOrder;

class PurchaseOrderController extends AdminController
{

    protected $poModel;
    protected $poItemsModel;
    protected $prModel;
    protected $prItemsModel;    
    protected $itemModel;
    protected $taxRateModel;
    protected $supplierModel;
    protected $userModel;
    protected $companyModel;
    public $now;
    public $today;    
    protected $adminLink;
    protected $backLink;
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Purchasing\Views\\';
    protected $modelPrefix = 'App\Modules\Purchasing\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->poModel = new PurchaseOrderModel();
        $this->poItemsModel = new PurchaseOrderItemModel();
        $this->itemModel = new ItemModel();
        $this->supplierModel = new SupplierModel();
        $this->userModel = new UserModel();
        $this->prModel = new PurchaseRequisitionModel();
        $this->prItemsModel = new PurchaseRequisitionItemModel();
        $this->taxRateModel = new TaxRatesModel();
        $this->companyModel = new CompanyModel();
        
        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');

        /** user code below */
        $this->adminLink = site_url(ADMIN_AREA . '/purchasing/purchase-orders/');
        $this->backLink = site_url(ADMIN_AREA . '/purchasing/purchase-orders');
    }
     /**
     * Displays the main page for all purchase orders.
     * This will load the initial HTML, and an HTMX request will then populate the list.
     */
    public function list()
    {

        $itsMe = auth()->user()->can('purchaseorders.list') && auth()->id() > 0;
        $userId = auth()->id();

        $startDate =
            $this->request->getGet('start_date') ??
            date('Y-m-d', strtotime('-30 days'));

        $endDate = $this->request->getGet('end_date') ?? $this->today;
        $startDatePast7Days = date('Y-m-d', strtotime('-7 days'));
        $startDatePast30Days = date('Y-m-d', strtotime('-30 days'));
        $startDatePast90Days = date('Y-m-d', strtotime('-90 days'));

        $todayCount    = $this->poModel->getOrdersToday();
        $past7DaysCount    = $this->poModel->getOrdersLast7Days();
        $past30DaysCount   = $this->poModel->getOrdersLast30Days();

        $todaySum = $this->poModel->getTotalPurchaseOrderAmountByPeriod($this->today, $endDate);
        $past7DaysSum = $this->poModel->getTotalPurchaseOrderAmountByPeriod($startDatePast7Days, $endDate);
        $past30DaysSum = $this->poModel->getTotalPurchaseOrderAmountByPeriod($startDate, $endDate);
        $suppliers = $this->poModel->getSuppliersForFilters();           

        $user = $this->userModel->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        if (
            !$user->inGroup(
                'admin',
                'superadmin',
                'management',
                'general_manager',
                'procurement_manager',
                'procurement_officer'
                
            ) &&
            !$itsMe
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $view = $this->viewPrefix . 'purchase_orders/' . 'list';

        $data = [                
                'todayCount'    => $todayCount,
                'past7DaysCount'    => $past7DaysCount,
                'past30DaysCount'   => $past30DaysCount,
                'todaySum'    => $todaySum,
                'past7DaysSum'    => $past7DaysSum,
                'past30DaysSum'   => $past30DaysSum,
                'today'   => $this->today,
                'suppliers'   => $suppliers,
                'adminLink' => $this->adminLink,
            ];
        
        return $this->render($view, $data);
    }


    /**
     * Fetches Purchase Requisitions data for DataTables.
     * Returns JSON data. getPurchaseOrdersTableData
     */
    public function getPurchaseOrdersTableData()
    {
        $request = service('request');

        // Collect filters from DataTables or custom form
        $filters = [
            'start_date' => $request->getGet('start_date'),
            'end_date' => $request->getGet('end_date'),
            'approval_status' => $request->getGet('approval_status'),
            'supplier_name' => $request->getGet('supplier_name'),
            'item_search' => $request->getGet('item_search'),
        ];

        $orderRecords = $this->poModel->getOrdersByFilters(
            $filters,
        );

        $dataSet = [];
        foreach ($orderRecords as $record) {
            $id = $record->id;
            $hashId = $record->hash_id;
            
            // Use pre-fetched fullname or fallback
            $createdByFullName = $record->created_by_fullname ?? 'Undefined';
            if ($record->created_by > 0 && empty($createdByFullName)) {
                 $createdByFullName = 'Undefined';
            }

            // Use pre-fetched quantity
            $ordersTotalQuantity = $record->total_quantity;

            $supplierNameLink =
    "<a href='" . url_to('purchaseorder-show', $hashId) . "'>" . esc(mb_strtoupper($record->supp_name)) . '</a>';

     $referenceNumberLink =
    "<a href='" . url_to('purchaseorder-show', $hashId) . "'>" . esc($record->reference_number) . '</a>';


            // Show link
            if (auth()->user()->can('purchaseorders.view')) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('purchaseorder-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = NULL;
            }

            // Edit link            
            if (
                auth()->user()->can('purchaseorders.edit') && $record->approval_status === 'draft'
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to('purchaseorder-edit', $hashId) .
                    "'>" .
                    lang('Bonfire.edit') .
                    '</a></li>';
            } else {
                $editLink = NULL;
            }

            $buttons =
                "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
                $showLink .
                $editLink .
                '</ul></div>';


            $dataSet[] = [
                $supplierNameLink,
                esc($record->reference_number),
                esc($record->order_date),
                esc(number_format($record->purchase_order_total, 2)),
                $createdByFullName,
                getApprovalBadge(esc($record->approval_status)),
                $buttons,
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }


    /**
     * Show conversion modal
     * GET /purchase-orders/convert-modal/{pr_id}
     */
    public function showConvertModal($prId)
    {
        $pr = $this->prModel->find($prId);
        $requestor = $this->userModel->find($pr->requested_by);
        
        if (!$pr) {
            return $this->response->setBody('<div class="alert alert-danger">PR not found</div>');
        }
        
        // Check if PR is approved
        if ($pr->approval_status !== 'approved') {
            return $this->response->setBody('<div class="alert alert-warning">PR must be approved before converting to PO</div>');
        }
        
        // Check if already converted
        if ($pr->converted_to_po_id) {
            return $this->response->setBody('<div class="alert alert-info">PR already converted to PO</div>');
        }
        
        // Get PR items
        $prItems = $this->prItemsModel->where('purchase_requisition_id', $prId)->findAll();
        
        // Get active suppliers
        $suppliers = $this->supplierModel->getActiveSuppliers();

        $view = $this->viewPrefix . 'purchase_orders/modals/convert_to_po_modal';

        $data = [
            'pr' => $pr,
            'pr_items' => $prItems,
            'suppliers' => $suppliers,
            'requestor' => $requestor,
            ];
                
        return view($view, $data);        
    }


    /**
     * Create PO from PR
     * POST /purchase-orders/create-from-pr
     */
    public function createFromPR()
    {
        $db = \Config\Database::connect();
        try {
            $prId = $this->request->getPost('purchase_requisition_id');
            $data = $this->request->getPost();
            $authId = auth()->id();
            
            // Call Model
            $result = $this->poModel->createPOFromPR($prId, $data, $authId);
            
            session()->setFlashdata(
                'primary',
                'PR successfully converted to PO Draft.',
            );

            return $this->response
                ->setHeader('HX-Redirect', url_to('purchaseorder-show', $result['hash_id']))
                ->setStatusCode(200);   

        } catch (\Exception $e) {
            log_message('error', 'PO creation failed: ' . $e->getMessage());
            
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Display the Show form for a single customer.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show($hashId)
    {
        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can('purchaseorders.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $record = $this->poModel->getOrdersByHashId(
            $hashId,
        );

        if ($record === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseOrder'),
                    ]),
                );
        }

        $items = $this->poItemsModel->getItemsForOrder(
            $record->id,
        );

        // Requisition information
        $requisition = $this->prModel->find($record->purchase_requisition_id);

        // Requested by fullname
        $requestor = $this->userModel->find($record->created_by);

        // Get approved by information
        $approver = $this->userModel->find($record->approved_by);

        //  Get supplier details
        $supplier = $this->supplierModel->find($record->supplier_id);

        //  Get user details
        $user = $this->userModel->find($currentUserId);

        // Get company information details
        $company = $this->companyModel->first();
        $view = $this->viewPrefix . 'purchase_orders/' . 'show';
        $data = [
            'hashId' => $hashId,
            'record' => $record,
            'items' => $items,
            'requisition' => $requisition,
            'requestor' => $requestor,
            'approver' => $approver,
            'supplier' => $supplier,
            'user' => $user,
            'company' => $company,
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the "new PO" form.
     */
    public function create()
    {
        if (!auth()->user()->can('purchaseorders.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }
       
        $userId = auth()->id();
        $record = new PurchaseOrder();

        $requisitions = $this->prModel->getRequisitionsForSelect();
        $requestor = $this->userModel->find($userId);

        // Get the latest order reference number
        $lastReferenceNumber = $this->poModel->getLatestReferenceNumber();
        
        // Extract the number part from the reference number
        $referenceNumber =  $this->poModel->generateNextReferenceNumber($lastReferenceNumber);

        $view = $this->viewPrefix . 'purchase_orders/' . 'form';
        $data = [
                'record' => $record,
                'requisitions' => $requisitions,
                'referenceNumber' => $referenceNumber,
                'requestor' => $requestor,
                'now' => $this->now,
                'today' => $this->today,
                'adminLink' => $this->adminLink,
                'backLink' => $this->backLink,
            ];

        return $this->render($view, $data);
    }


    /**
     * Display the Edit form for a single PO.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(string $hashId)
    {
        if (!auth()->user()->can('purchaseorders.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $record = $this->poModel->getOrdersByHashId(
                    $hashId,
                );

        $requisitions = $this->prModel->getRequisitionsForSelect();
        $requestor = $this->userModel->find($userId);

        if ($record === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Purchasing.purchaseOrder')]));
        }

        $user = $this->userModel->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('purchaseorders.edit') &&
            intval($record->user_id) === $userId &&
            $record->approval_status === 'draft';

        // Check if the status is on draft status and group level
        if (!$user->inGroup('superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }


        $items = $this->poItemsModel->getItemsForOrder(
            $record->id,
        );


         // Assigned HashId
        if (!empty($record->reference_number)) {

            $referenceNumber = $record->reference_number;

        } else {

            // Get the latest order reference number
            $lastReferenceNumber = $this->poModel->getLatestReferenceNumber();
            
            // Extract the number part from the reference number
            $referenceNumber =  $this->poModel->generateNextReferenceNumber($lastReferenceNumber);

        }

        $supplier = $this->supplierModel->find($record->supplier_id);
        $view = $this->viewPrefix . 'purchase_orders/' . 'form';

        $data = [
                'record' => $record,
                'requisitions' => $requisitions,
                'items' => $items,
                'referenceNumber' => $referenceNumber,
                'requestor' => $requestor,
                'supplier' => $supplier,
                'now' => $this->now,
                'today' => $this->today,
                'adminLink' => $this->adminLink,
                'backLink' => $this->backLink,
            ];

        return $this->render($view, $data);        
    }

    

    /**
     * Creates new or saves an edited a page.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        // Gather order data
        $purchaseOrderId = $this->request->getPost('id');
        $purchaseOrderHashId = $this->request->getPost('hash_id');
    
    if ($purchaseOrderId !== null) {
        $existingOrder = $this->poModel->find($purchaseOrderId);
        
        // Prevent item changes if not in draft status
        if ($existingOrder && $existingOrder->approval_status !== 'draft') {
            echo alert('danger', lang('Purchasing.cannotEditNonDraftOrder'));
            exit();
        }

    }

        $currentUrl = $this->adminLink . ($purchaseOrderId ?: 'new');
        $currentEditUrl =
            $this->adminLink . ('edit/' . $purchaseOrderHashId ?: 'new');

        if (!auth()->user()->can('purchaseorders.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $purchaseOrder =
            $purchaseOrderId !== null
                ? $this->poModel->find($purchaseOrderId)
                : new PurchaseOrder();

        // Load request data
        $requestData = $this->request->getPost();
        $supplierId = $this->request->getPost('supplier_id');
        $purchaseRequisitionId = $this->request->getPost('purchase_requisition_id');
        $orderDate = $this->request->getPost('order_date') ?: $this->today;
        $deliveryDate = $this->request->getPost('expected_delivery_date') ?: null;
        $referenceNumber = $this->request->getPost('reference_number');
        $approvalStatus = $this->request->getPost('approval_status');
        $itemType = $this->request->getPost('item_type');
        $terms = $this->request->getPost('terms');
        $subTotal = $this->request->getPost('sub_total_amount');
        $taxAmount = $this->request->getPost('tax_amount');
        $grandTotal = $this->request->getPost('grand_total_amount');
        $approvalStatus = 'draft';
        $itemIdArray = $this->request->getPost('itemid');

        $type = 'purchase_orders';
        
        // Validation is now handled by the Model during save/insert
        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validationRules = [
            'supplier_id' => [
                'label' => 'supplier id',
                'rules' => 'required|integer',
            ],
            'supplier_name' => [
                'label' => 'supplier name',
                'rules' => 'required',
            ],

            'order_date' => [
                'label' => 'order date',
                'rules' => 'required',
            ],
            'reference_number' => [
                'label' => 'purchase order number',
                'rules' => 'required',
            ],

            'purchase_requisition_id' => [
                'label' => 'Purchase requisition #',
                'rules' => 'required|integer',
            ],

            'itemid.*' => [
                'label' => 'Item id',
                'rules' => 'required|integer',
            ],
            'itemdescription.*' => [
                'label' => 'Item description',
                'rules' => 'required',
            ],
            'itemunitofmeasure.*' => [
                'label' => 'Unit of measure',
                'rules' => 'required',
            ],
            'itemquantity.*' => [
                'label' => 'Item quantity',
                'rules' => 'required|decimal|greater_than[0]',
            ],            
            'itemprice.*' => [
                'label' => 'Item unit price',
                'rules' => 'required|decimal|greater_than[0]',
            ],
            'line_total.*' => [
                'label' => 'Item line total',
                'rules' => 'required|decimal|greater_than[0]',                               
            ],
        
            'sub_total_amount' => [
                'label' => 'sub total',
                'rules' => 'required|decimal',
            ],
            'grand_total_amount' => [
                'label' => 'grand total amount',
                'rules' => 'required|decimal',
            ],
        ];

        if (!$this->validate($validationRules)) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }

            exit();
        }        

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Existing code remains the same until the database operations start

            // Handle create and update
            if (!empty($requestData['id'])) {
                // Update existing invoice
                $purchaseOrderId = $requestData['id'];
                $hashId = $requestData['hash_id'];
                $purchaseOrder->fill($this->request->getPost());
                $purchaseOrder->grand_total_amount = $subTotal + $taxAmount;
                
                if (
                    $purchaseOrder->hasChanged('reference_number') ||
                    $purchaseOrder->hasChanged('supplier_id') ||
                    $purchaseOrder->hasChanged('purchase_requisition_id') ||
                    $purchaseOrder->hasChanged('order_date') ||
                    $purchaseOrder->hasChanged('delivery_date') ||
                    $purchaseOrder->hasChanged('expected_delivery_date') ||
                    $purchaseOrder->hasChanged('sub_total_amount') ||
                    $purchaseOrder->hasChanged('grand_total_amount') ||
                    $purchaseOrder->hasChanged('approval_status') ||
                    $purchaseOrder->hasChanged('item_type') ||
                    $purchaseOrder->hasChanged('terms') ||
                    $purchaseOrder->hasChanged('memos') ||
                    $purchaseOrder->hasChanged('notes')
                    
                ) {
                   if (!$this->poModel->save($purchaseOrder)) {
                        foreach ($this->poModel->errors() as $error) {
                            echo alert('danger', $error);
                        }
                        exit();
                   }
                }
            } else {
                $hashId = $this->poModel->generateUniqueHashId();
                $referenceNumber = $this->poModel->generateReferenceNumber($type);

                // Extract main invoice data
                $orderData = [
                    'hash_id' => $hashId,
                    'user_id' => auth()->id(),
                    'approval_status' => $approvalStatus,
                    'supplier_id' => $supplierId,
                    'purchase_requisition_id' => $purchaseRequisitionId,
                    'item_type' => $itemType,
                    'order_date' => $orderDate,
                    'delivery_date' => $deliveryDate,
                    'expected_delivery_date' => $deliveryDate,
                    'reference_number' => $referenceNumber,
                    'sub_total_amount' => $subTotal,
                    'tax_amount' => $taxAmount,
                    'grand_total_amount' => $grandTotal,
                    'terms' => $terms,
                    'created_by' => auth()->id(),
                    'created_at' => $this->now,
                    'updated_at' => $this->now,
                ];
                // Create new invoice
                $purchaseOrderId = $this->poModel->protect(false)->insert(
                    $orderData,
                    true,
                ); // Returns insert ID
                
                if (!$purchaseOrderId) {
                    foreach ($this->poModel->errors() as $error) {
                         echo alert('danger', $error);
                    }
                    exit();
                }
            }

            // Handle item rows
            if (!empty($requestData['itemdescription'])) {

                $this->poItemsModel->deleteItemsByPurchaseOrderId($purchaseOrderId);

                $itemData = [];
                foreach (
                    $requestData['itemdescription']
                    as $index => $description
                ) {

                // Validate that all required array keys exist for this index
                $requiredKeys = ['itemid', 'itemcode', 'itemprice', 'itemquantity', 'itemunitofmeasure'];
                
                foreach ($requiredKeys as $key) {
                    if (!isset($requestData[$key][$index])) {
                        throw new \Exception("Missing required field: {$key}[{$index}]");
                    }
                }


                    
                    $itemId = $requestData['itemid'][$index];
                    // Get item with null check
                    $itemRows = $this->itemModel->getItemById($itemId);
                    $itemTaxRateId = $itemRows->default_tax_rate_id ?? null;
                    $itemTaxRate = '0.15'; // Default

                    if ($itemTaxRateId) {
                        $taxRateResult = $this->taxRateModel->getTaxRateValueById($itemTaxRateId);
                        if ($taxRateResult !== null) {
                            $itemTaxRate = $taxRateResult;
                        }
                    }                    

                    
                    $unitPrice = (float) $requestData['itemprice'][$index];
                    $quantity = (float) $requestData['itemquantity'][$index];
                    
                    $lineTaxAmount = $unitPrice * $quantity * (float) $itemTaxRate;
                    $lineTotalAmount = $unitPrice * $quantity;

                    // Handle pr_item_id - it might be 0 or not exist
                    $prItemId = null;
                    if (isset($requestData['pritemid'][$index]) && 
                        !empty($requestData['pritemid'][$index]) && 
                        $requestData['pritemid'][$index] > 0) {
                        $prItemId = (int) $requestData['pritemid'][$index];
                    }     

                    $itemData = [
                        'purchase_order_id' => $purchaseOrderId,
                        'pr_item_id' => $prItemId,
                        'item_type' => $itemType,
                        'item_id' => $itemId,
                        'item_code' => $requestData['itemcode'][$index],
                        'item_description' => $description,
                        'unit_price' => $unitPrice,
                        'tax_rate' => $itemTaxRate,
                        'quantity' => $quantity,
                        'ordered_qty' => $quantity,
                        'line_tax_amount' => $lineTaxAmount,
                        'line_total_amount' => $lineTotalAmount,
                        'unit_of_measure' => $requestData['itemunitofmeasure'][$index],                        
                    ];

                    $this->poItemsModel->insert($itemData);
                   
                }
            }

            $subTotalAmount = $this->poItemsModel->getTotalAmountByOrderId($purchaseOrderId);
            $totalTaxAmount = $this->poItemsModel->getTotalTaxAmountByOrderId($purchaseOrderId);

            $updateData = [
                'sub_total_amount' => $subTotalAmount,
                'tax_amount' => $totalTaxAmount,
            ];

            $this->poModel->protect(false)->update($purchaseOrderId, $updateData);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed.');
            }

            session()->setFlashdata(
                'primary',
                lang('Bonfire.resourceSaved', [
                    lang('Purchasing.purchaseOrder'),
                ]),
            );

            return $this->response
                ->setHeader(
                    'HX-Redirect',
                    $this->adminLink . 'edit/' . $hashId,
                )
                ->setStatusCode(200);
        } catch (\Exception $e) {
            $db->transRollback();
            
            echo alert('danger', $e->getMessage());
            exit();
        }
    }




    /**
     * Load modal for draft requisition to pending for approval
     */
    public function showPOFormSubmitForApproval($hashId)
    {
        $currentUserId = intval(auth()->id());

        $record = $this->poModel->getOrdersByHashId(
                    $hashId,
                );

        if ($record === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseOrder'),
                    ]),
                );
        }

        $items = $this->poItemsModel->getItemsForOrder(
            $record->id,
        );

        // Requested by fullname
        $requestor = $this->userModel->find($record->submitted_by);

        // Get approved by information
        $approver = $this->userModel->find($record->approved_by);

        //  Get department details
        //$department = $this->departmentModel->find($record->department_id);

        //  Get supplier details
        $supplier = $this->supplierModel->find($record->supplier_id);        

        return $this->render(
            $this->viewPrefix .
                'purchase_orders/' .
                'form_approval_request',
            [
                'hashId' => $hashId,
                'record' => $record,
                'items' => $items,
                'requestor' => $requestor,
                'approver' => $approver,
                //'department' => $department,
                'supplier' => $supplier,
                'adminLink' => $this->adminLink,
            ],
        );
    }






    /**
     * Load modal for draft order to pending for approval
     */
    public function showPOFormForApproval($hashId)
    {
        $currentUserId = intval(auth()->id());

        $record = $this->poModel->getOrdersByHashId(
                    $hashId,
                );

        if ($record === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseOrder'),
                    ]),
                );
        }

        $items = $this->poItemsModel->getItemsForOrder(
            $record->id,
        );

        // Requisition information
        $requisition = $this->prModel->find($record->purchase_requisition_id);

        // Requested by fullname
        $requestor = $this->userModel->find($record->created_by);

        // Get approved by information
        $approver = $this->userModel->find($record->approved_by);

        //  Get supplier details
        $supplier = $this->supplierModel->find($record->supplier_id);

        return $this->render(
            $this->viewPrefix .
                'purchase_orders/' .
                'form_approval_request',
            [
                'hashId' => $hashId,
                'record' => $record,
                'items' => $items,
                'requisition' => $requisition,
                'requestor' => $requestor,
                'approver' => $approver,
                'supplier' => $supplier,
                'adminLink' => $this->adminLink,
            ],
        );
    }


    /**
     * From Draft to Pending
     * This method handles the initial request for approval.
     * Method Name: submitForApproval
     * Purpose: Changes the order's status from 'draft' to 'pending'. This name clearly shows what the user is doing.
     */

    public function submitForApproval()
    {
        // Your code to change the status to 'pending'

        $hashId = $this->request->getPost('hash_id');

        $record = $this->poModel->getOrdersByHashId(
                    $hashId,
                );

        if (!$record) {
            return redirect()
                ->back()
                ->with('error', 'Purchase order not found.');
        }

        if ($record->approval_status === 'pending') {
            return alert(
                'danger',
                'This purchase order is already requested for approval.',
            );
            exit();
        }

        $id = $record->id;
        $referenceNumber = $record->reference_number;

        $data = [
            'approval_status' => 'pending',
        ];

        if ($this->poModel->protect(false)->update($id, $data)) {
            session()->setFlashdata(
                'primary',
                'Purchase order ' .
                    $referenceNumber .
                    ' requested for approval successfully.',
            );

            return $this->response
                ->setHeader('HX-Redirect', $this->adminLink)
                ->setStatusCode(200);
        }

        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink)
            ->setStatusCode(200);
    }


    /**
     * Load modal for pending to approve for approval
     */
    public function showPOFormForApprovePO($hashId)
    {
        $currentUserId = intval(auth()->id());

       $record = $this->poModel->getOrdersByHashId(
                    $hashId,
                );

        if ($record === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseOrder'),
                    ]),
                );
        }

        $items = $this->poItemsModel->getItemsForOrder(
            $record->id,
        );

        // Requisition information
        $requisition = $this->prModel->find($record->purchase_requisition_id);

        // Requestor information
        $requestor = $this->userModel->find($record->created_by);

        // Approver information
        $approver = $this->userModel->find($record->approved_by);

        // Supplier information
        $supplier = $this->supplierModel->find($record->supplier_id);

        return $this->render(
            $this->viewPrefix .
                'purchase_orders/' .
                'form_approve_order',
            [
                'hashId' => $hashId,
                'record' => $record,
                'items' => $items,
                'requisition' => $requisition,
                'requestor' => $requestor,
                'approver' => $approver,
                'supplier' => $supplier,
                'adminLink' => $this->adminLink,
            ],
        );
    }


    /**
     * Load modal for pending to approve for approval
     */
    public function showReturnToDraftForm($hashId)
    {
        $currentUserId = intval(auth()->id());

        $record = $this->poModel->getOrdersByHashId(
            $hashId,
        );

        if ($record === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseRequisition'),
                    ]),
                );
        }

        $items = $this->poItemsModel->getItemsForOrder(
            $record->id,
        );

        // Requisition information
        $requisition = $this->prModel->find($record->purchase_requisition_id);

        // Requestor information
        $requestor = $this->userModel->find($record->created_by);

        // Approver information
        $approver = $this->userModel->find($record->approved_by);

        // Supplier information
        $supplier = $this->supplierModel->find($record->supplier_id);

        return $this->render(
            $this->viewPrefix .
                'purchase_orders/' .
                'form_return_to_draft',
            [
                'hashId' => $hashId,
                'record' => $record,
                'items' => $items,
                'requisition' => $requisition,
                'requestor' => $requestor,                
                'approver' => $approver,
                'supplier' => $supplier,
                'adminLink' => $this->adminLink,
            ],
        );
    }

   
        /*

        */
        public function approve()
        {
            // Possible PO States: 'draft', 'pending_procurement', 'pending_gm', 'approved', 'rejected'
            // 'draft','pending_approval','approved','issued','partially_received','received','closed','cancelled'

            // 'draft','pending_procurement','pending_gm','approved','issued','partially_received','received','closed','rejected'
            
            $hashId = $this->request->getPost('hash_id');

            if (!$hashId) {
                return alert('danger', 'Invalid Security Token.');
            }

            // Load from PO Model instead of PR
            $po = $this->poModel->getOrdersByHashId($hashId);

            if (!$po) {
                return alert('danger', 'Purchase Order not found.');
            }        

            $id            = $po->id;
            $currentStatus = $po->approval_status; // Using 'status' or 'approval_status'
            $newStatus     = $currentStatus; 
            $userId        = auth()->id();
            $now           = $this->now;

            $updateData = [
                'updated_at' => $now // Crucial for our "Days in Stage" calculation!
            ];

            switch ($currentStatus) {
                case 'draft':
                    // Step 1: Purchaser finishes the draft and submits for review
                    if (auth()->user()->inGroup('procurement_officer', 'admin')) {
                        $newStatus = 'pending_procurement';
                        $updateData['submitted_at'] = $now;
                    } else {
                        return alert('danger', 'Only the Procurement Officer can submit this PO.');
                    }
                    break;

                case 'pending_procurement':
                    // Step 2: Procurement Manager / Finance checks the pricing
                    if (auth()->user()->inGroup('procurement_manager', 'admin')) {
                        $newStatus = 'pending_gm';
                        $updateData['verified_by'] = $userId;
                        $updateData['verified_at'] = $now;
                    } else {
                        return alert('danger', 'Only the Procurement Manager can verify pricing.');
                    }
                    break;

                case 'pending_gm':
                    // Step 3: General Manager final signature
                    if (auth()->user()->inGroup('general_manager', 'admin')) {
                        $newStatus = 'approved';
                        $updateData['approved_by'] = $userId;
                        $updateData['approved_at'] = $now;
                    } else {
                        return alert('danger', 'Only the General Manager can give final approval.');
                    }
                    break;

                default:
                    return alert('warning', 'This PO is already processed or in a final state.');
            }

            $updateData['approval_status'] = $newStatus;

            if ($this->poModel->protect(false)->update($id, $updateData)) {
                
                // Audit Log Entry (Recommended for TEKHAF compliance)
                // $this->auditModel->log('PO', $id, "Status changed to $newStatus", $userId);

                session()->setFlashdata('primary', 'PO successfully moved to: ' . str_replace('_', ' ', $newStatus));

                // Using HTMX Redirect to refresh the list view
                return $this->response
                    ->setHeader('HX-Redirect', $this->adminLink)
                    ->setStatusCode(200);
            }

            return alert('danger', 'Database error: Could not update PO status.');
        }


    /**
     * Change pending purchase order to draft
     */
    public function returnToDraft(): ResponseInterface
    {
        // Get the hash_id from POST
        $hashId = $this->request->getPost('hash_id');

        // Validate input
        if (empty($hashId)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Invalid or missing hash_id.',
            ]);
        }

        $record = $this->poModel->getOrdersByHashId(
            $hashId,
        );

        // Check if the document exists
        if (!$record) {
            log_message(
                'error',
                'Purchase order not found for hash_id: ' . $hashId,
            );
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Purchase order not found.',
            ]);
        }

        // Check if already in draft status
        if ($record->approval_status === 'draft') {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' =>
                    'This purchase order is already in draft status.',
                'redirect' => $this->adminLink,
            ]);
        }

        // Prepare data for update
        $id = $record->id;
        $referenceNumber = $record->reference_number;
        $data = [
            'approval_status' => 'draft',
            'updated_at' => $this->now,
        ];

        // Attempt to update the document
        try {
            if ($this->poModel->protect(false)->update($id, $data)) {
                // Set success flashdata
                session()->setFlashdata(
                    'primary',
                    "Purchase order {$referenceNumber} returned to draft successfully.",
                );

                // Return HTMX-compatible response
                return $this->response->setStatusCode(200)->setJSON([
                    'status' => 'success',
                    'message' => "Purchase order number {$referenceNumber} returned to draft successfully.",
                    'redirect' => $this->adminLink,
                ]);
            } else {
                log_message(
                    'error',
                    'Failed to update purchase order ID: ' . $id,
                );
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to update purchase order.',
                ]);
            }
        } catch (\Exception $e) {
            log_message(
                'error',
                'Exception updating purchase order ID: ' .
                    $id .
                    ' - ' .
                    $e->getMessage(),
            );
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' =>
                    'An error occurred while updating the purchase order.',
            ]);
        }
    }

     /**
     * Load modal for draft order to pending for approval
     */
    public function newSupplier()
    {
        $authId = intval(auth()->id());
        $view =  $this->viewPrefix . 'suppliers/' . 'form_new_supplier';
        $data = 
            [
                'adminLink' => $this->adminLink,
            ];

        return $this->render($view, $data);
    }

     /**
     * Creates save supplier.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function saveSupplier()
    {
    $validation = \Config\Services::validation();
    
    $rules = [
        'name' => [
            'label' => 'Supplier name',
            'rules' => 'trim|required|min_length[4]|max_length[250]|is_unique[suppliers.name,id,{id}]',
        ],
        'phone' => [
            'label' => 'Phone',
            'rules' => 'required|min_length[10]|max_length[16]',
        ],
        'notes' => [
            'label' => 'Notes',
            'rules' => 'permit_empty|min_length[3]',
        ],
    ];

    if (!$validation->setRules($rules)->run($this->request->getPost())) {
        foreach ($validation->getErrors() as $message) {
            echo alert('danger', "$message");
        }
        exit();
    }

    $userId = auth()->id();
    $hashId = $this->poModel->generateUniqueHashId();

    $supplierData = [
        'hash_id' => $hashId,
        'user_id' => $userId,
        'name' => $this->request->getPost('name'),
        'tin' => $this->request->getPost('tin'),
        'city' => $this->request->getPost('city'),
        'place' => $this->request->getPost('place'),
        'address' => $this->request->getPost('address'),
        'position' => $this->request->getPost('position'),
        'contact_person' => $this->request->getPost('contact_person'),
        'phone' => $this->request->getPost('phone'),
        'phone_secondary' => $this->request->getPost('phone_secondary'),
        'primary_email' => $this->request->getPost('primary_email'),
        'notes' => $this->request->getPost('notes'),
        'created_at' => $this->now,
        'updated_at' => $this->now,
    ];

    try {
        $supplierId = $this->supplierModel->insert($supplierData);
        
        if (!$supplierId) {
            $error = $this->supplierModel->errors();
            echo alert('danger', 'Insert failed: ' . print_r($error, true));
            exit();
        }
       

    echo '
    <input hx-swap-oob="true" type="tel" name="tin" id="tin" class="form-control" minlength="10" maxlength="10" placeholder="" autocomplete="off" value="">
    <input hx-swap-oob="true" type="text" class="form-control" id="city" name="city" placeholder="" value="">
    <input hx-swap-oob="true" type="text" class="form-control" id="place" name="place" placeholder="" value="">
    <input hx-swap-oob="true" type="text" class="form-control" id="address" name="address" placeholder="" value="">
    <input hx-swap-oob="true" type="text" class="form-control" id="position" name="position" placeholder="" autocomplete="off" value="">
    <input hx-swap-oob="true" type="text" id="contact_person" name="contact_person" class="form-control" placeholder="" autocomplete="off" 
    value="">
    <input hx-swap-oob="true" type="tel" id="phone_secondary" name="phone_secondary" class="form-control" placeholder="" autocomplete="off" value="">
    <input hx-swap-oob="true" type="email" id="primary_email" name="primary_email" class="form-control" placeholder="" autocomplete="off" value="">
   ';
        echo alert('primary', lang('Bonfire.resourceSaved', [lang('Purchasing.supplier')]));

    } catch (\Exception $e) {
        echo alert('danger', 'Error: ' . $e->getMessage());
        log_message('error', 'Supplier insert error: ' . $e->getMessage());
    }

    exit();
}

  /**
 * Prepares and displays the print view for a specific Purchase Order.
 * * This function checks for user permissions, ensures the order is approved,
 * gathers all related data (items, supplier, users), and sends it to the print view.
 *
 * @param string $hashId The unique hashed ID of the purchase order.
 * @return \CodeIgniter\HTTP\RedirectResponse|string
 */
public function print($hashId)
{
    // 1. Identify the current logged-in user
    $currentUserId = intval(auth()->id());

    // 2. Security Check: Does the user have permission to view purchase orders?
    if (!auth()->user()->can('purchaseorders.view')) {
        return redirect()
            ->back()
            ->with('error', lang('Bonfire.notAuthorized'));
    }

    // 3. Fetch the specific Purchase Order using its Hash ID
    $record = $this->poModel->getOrdersByHashId($hashId);

    // 4. Validation: If the record doesn't exist, go back with an error
    if ($record === null) {
        return redirect()
            ->back()
            ->with(
                'error',
                lang('Bonfire.resourceNotFound', [
                    lang('Purchasing.purchaseOrder'),
                ]),
            );
    }

    // 5. Logic Check: Only 'approved' orders can be printed
    if ($record->approval_status !== 'approved') {
        return redirect()
            ->back()
            ->with(
                'error',
                lang('Purchasing.notAuthorizedToPrint'),
            );                
    }

    // 6. Data Gathering: Collect all related information for the print layout
    
    // Get all line items belonging to this order
    $items = $this->poItemsModel->getItemsForOrder($record->id);

    // Get the original Requisition details
    $requisition = $this->prModel->find($record->purchase_requisition_id);

    // Get the name/details of the person who created the order
    $requestor = $this->userModel->find($record->created_by);

    // Get the name/details of the person who approved the order
    $approver = $this->userModel->find($record->approved_by);

    // Get the Supplier/Vendor details
    $supplier = $this->supplierModel->find($record->supplier_id);

    // Get details of the person currently performing the print action
    $user = $this->userModel->find($currentUserId);

    // Get company information details
    $company = $this->companyModel->first();

    // 7. Render the View: Send all collected data to the 'print' template
    return $this->render(
        $this->viewPrefix . 'purchase_orders/' . 'print',
        [
            'hashId'      => $hashId,
            'record'      => $record,
            'items'       => $items,
            'requisition' => $requisition,
            'requestor'   => $requestor,
            'approver'    => $approver,
            'supplier'    => $supplier,
            'user'        => $user,
            'company'     => $company,
            'adminLink'   => $this->adminLink,
        ],
    );
}

    /**
     * Delete the specified Purchase Order.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(string $hashId)
    {
        if (!auth()->user()->can('purchaseorders.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $record = $this->poModel->getOrdersByHashId($hashId);

        if ($record === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Purchasing.purchaseOrder')]));
        }

        if (!$this->poModel->delete($record->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', [lang('Purchasing.purchaseOrder')]));
    }



    /**
     * Handles supplier name autocomplete for AJAX requests.
     *
     * This method is used to provide dynamic supplier suggestions based on a search term
     * entered by the user. It checks the user's role and limits the results accordingly:
     *
     * - Admin, Superadmin, and Procurement users can search all suppliers.
     * - Other users can only search suppliers associated with their own user ID.
     *
     * The search term is matched against the `name`, `tin`, and `phone` fields.
     * Results are limited to 10 and sorted alphabetically by name.
     *
     * The response is returned in JSON format, suitable for autocomplete inputs.
     *
     * Expected GET parameter:
     * - term: the search string input by the user.
     *
     * @return \CodeIgniter\HTTP\ResponseInterface JSON response containing matched supplier data.
     *
     * @throws \CodeIgniter\Exceptions\PageNotFoundException If the request is not an AJAX call.
     */
    public function searchSupplier()
    {
        if ($this->request->isAJAX()) {
           
            $searchTerm = $this->request->getGet('term');
            
            // Search suppliers matching the term
                $suppliers = $this->supplierModel
                    ->groupStart()
                    ->like('name', $searchTerm)
                    ->orLike('tin', $searchTerm)
                    ->orLike('contact_person', $searchTerm)
                    ->orLike('phone', $searchTerm)
                    ->orLike('phone_secondary', $searchTerm)
                    ->orLike('primary_email', $searchTerm)
                    ->orLike('secondary_email', $searchTerm)
                    ->groupEnd()
                    ->orderBy('name', 'ASC')
                    ->findAll(10); // Limit to 10 results

            // Prepare response data
            $data = [];
            foreach ($suppliers as $supplier) {
                $data[] = [
                    'id' => $supplier->id,
                    'value' => strtoupper(strtolower($supplier->name)),
                    'title' => strtoupper(strtolower($supplier->name)) . ' ' . $supplier->phone,
                    'tin' => $supplier->tin,
                    'phone' => $supplier->phone,
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    /**
     * Autocomplete item search for use in dynamic form fields.
     *
     * This method is triggered via an AJAX request. It searches the item database
     * based on the user's input term (partial match across several fields).
     *
     * It returns a JSON response with a list of up to 10 matching items,
     * including basic item info like ID, title, code, unit price, and tax rate.
     *
     * Intended for frontend autocomplete dropdowns in Purchase requisitions, Purchase orders, or Goods Receiving Voucher forms.
     */
    public function searchItems()
    {
        // Ensure the request is an AJAX call
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('term'); // Get the search term from the request

            // Search items matching the input term in code, name, description, or unit_of_measure
            $items = $this->itemModel
                ->like('code', $searchTerm)
                ->orLike('title', $searchTerm)
                ->orLike('description', $searchTerm)
                ->orLike('stocking_unit_measurement', $searchTerm)
                ->orderBy('code', 'ASC')
                ->findAll(10); // Limit to 10 results for performance and relevance

            // Prepare the response data for the frontend autocomplete
            $data = [];
            foreach ($items as $i) {
                // Construct a friendly item label (could be used for display later)
                $itemDescription = $i->code . ' | ' . $i->title;
                $itemValue = strtoupper(strtolower($i->title));
                $itemValueNew =
                    $i->code . ' - ' . strtoupper(strtolower($i->title));

                $data[] = [
                    'id' => $i->id,
                    'value' => $itemValueNew, // Text shown in autocomplete box
                    'title' => $itemValue,
                    'code' => $i->code,
                    'unit_of_measure' => $i->unit_of_measure,
                ];
            }

            // Return the JSON-formatted response
            return $this->response->setJSON($data);
        }

        // If the request is not AJAX, show 404 error
        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    /**
     * Autocomplete item search for use in dynamic form fields.
     *
     * This method is triggered via an AJAX request. It searches the item database
     * based on the user's input term (partial match across several fields).
     *
     * It returns a JSON response with a list of up to 10 matching items,
     * including basic item info like ID, title, code, unit price, and tax rate.
     *
     * Intended for frontend autocomplete dropdowns in requisition, or order forms.
     */
    public function getItemDetails()
    {
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('searchTerm');

            // Search suppliers matching the term
            $items = $this->itemModel
                ->where('code', $searchTerm)
                ->orderBy('title', 'ASC')
                ->findAll(10); // Limit to 10 results

            // Prepare response data
            $data = [];
            foreach ($items as $item) {
                $value = strtoupper(strtolower($item->title));
                $itemName = $item->title;
                $itemDescription = $item->description;
                $unitOfMeasure = mb_strtoupper($item->stocking_unit_measurement);
                $taxRateId = $item->default_tax_rate_id ?? '0.15';

                $data[] = [
                    'id' => $item->id,
                    'value' => $value,
                    'title' => $itemName,
                    'itemid' => $item->id,
                    'itemcode' => $item->code,
                    'itemdescription' => $itemName,
                    'itemunitofmeasure' => $unitOfMeasure,
                    'itemdefaulttaxrateid' => $taxRateId,
                    'itemdefaulttaxrateamount' => $this->taxRateModel->getTaxRateValueById($taxRateId),
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    
    /**
     * Fetches Purchase Orders by Supplier ID data for DataTables.
     * Returns JSON data.
     * GET /purchase-orders/get-purchase-orders-by-supplier-id-table-data/{supplierId}  
     * 
     * @param int $supplierId
    
     */
    public function getPurchaseOrdersBySupplierIdTableData(int $supplierId = 0)
    {
        $request = service('request');

        // Collect filters from DataTables or custom form
        $filters = [
            'start_date' => $request->getGet('start_date'),
            'end_date' => $request->getGet('end_date'),
            'approval_status' => $request->getGet('approval_status'),
            'item_search' => $request->getGet('item_search'),
        ];

        $orderRecords = $this->poModel->getOrdersBySupplierIdByFilters($filters, $supplierId);

        $dataSet = [];
        foreach ($orderRecords as $record) {
            $id = $record->id;
            $hashId = $record->hash_id;
            $createdById = esc($record->created_by);
            $user = $this->userModel->find($createdById);

            if ($createdById > 0) {
               
                $createdByFullName = $user->first_name . ' ' . $user->last_name;
                $createdByFullName = standardize_name($createdByFullName);

            } else {
                
                $createdByFullName = 'Undefined';
            }

            $ordersTotalQuantity = $this->poItemsModel->getTotalQuantityByOrderId(
                $id,
            );

            $supplierNameLink =
    "<a href='" . url_to('purchaseorder-show', $hashId) . "'>" . esc(mb_strtoupper($record->supp_name)) . '</a>';

     $referenceNumberLink =
    "<a href='" . url_to('purchaseorder-show', $hashId) . "'>" . esc($record->reference_number) . '</a>';


            $statusClass = 'badge rounded-pill ';
            switch ($record->approval_status) {
                case 'pending':
                    $statusClass .= 'bg-warning text-dark';
                    break;
                case 'approved':
                    $statusClass .= 'bg-success';
                    break;
                case 'rejected':
                    $statusClass .= 'bg-danger';
                    break;
                default:
                    $statusClass .= 'bg-secondary';
            }

            // Show link
            if (auth()->user()->can('purchaseorders.view')) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('purchaseorder-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = NULL;
            }

            // Edit link            
            if (
                auth()->user()->can('purchaseorders.edit') && $record->approval_status === 'draft'
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to('purchaseorder-edit', $hashId) .
                    "'>" .
                    lang('Bonfire.edit') .
                    '</a></li>';
            } else {
                $editLink = NULL;
            }

            // Print link            
            if (
                auth()->user()->can('purchaseorders.view') && $record->approval_status === 'approved'
            ) {
                $printLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' target='_new' href='" .
                    url_to('purchaseorder-print', $hashId) .
                    "'>" .
                    lang('Purchasing.print') .
                    '</a></li>';
            } else {
                $printLink = NULL;
            }

            $buttons =
                "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
                $showLink .
                $editLink .
                $printLink .
                '</ul></div>';

            $approvalStatus =
                '<span class="' .
                $statusClass .
                '"> ' .
                esc(ucfirst($record->approval_status)) .
                '</span>';

            $dataSet[] = [
                $referenceNumberLink,
                esc($record->order_date),
                esc(number_format($record->purchase_order_total, 2)),
                $createdByFullName,
                $approvalStatus,
                $buttons,
            ];
        }
        return $this->response->setJSON(['data' => $dataSet]);
    }

    /**
     * Validation for any field
     * POST /purchase-orders/validate-supplier-field/{fieldName}
     * 
     * @param string $fieldName
     * @return string   
     */
    public function validateSupplierField(string $fieldName): string
    {

        $validation = \Config\Services::validation();
        $validation->setRules(
            $this->supplierModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    public function sendToVendor(string $hashId)
    {
        // ... code ...

        // Update order status
        $this->poModel->update($order->id, [
            'approval_status' => 'sent_to_vendor',
            'sent_to_vendor_at' => date('Y-m-d H:i:s'),
            'sent_by' => auth()->id(),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Initialize receiving status
        $receivingStatusModel = new POReceivingStatusModel();
        $receivingStatusModel->initializeForPurchaseOrder($order->id);

        return redirect()
            ->to($this->adminLink . 'show/' . $hashId)
            ->with('success', lang('Purchasing.orderSentToVendor'));
    }


}