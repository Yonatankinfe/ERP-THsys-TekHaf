<?php

namespace App\Modules\Purchasing\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RedirectResponse;
use Psr\Log\LoggerInterface;

use Bonfire\Users\Models\UserModel;
use App\Modules\Purchasing\Models\GoodsReceivingVoucherModel;
use App\Modules\Purchasing\Models\GoodsReceivingVoucherItemModel;
use App\Modules\Purchasing\Models\PurchaseOrderModel;
use App\Modules\Purchasing\Models\PurchaseOrderItemModel;
use App\Modules\Purchasing\Models\SupplierModel;
use App\Modules\RawMaterials\Models\RawMaterialModel;
use App\Modules\Purchasing\Models\RawMaterialBatchModel;
use App\Modules\Purchasing\Models\StockLedgerModel;

use App\Modules\RawMaterials\Models\WarehouseLocationModel;
use App\Modules\RawMaterials\Models\RawMaterialLedgerModel;


use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Purchasing\Entities\GoodsReceivingVoucher;


class GoodsReceivingVouchersController extends AdminController
{
    protected $goodsReceivingVoucherModel;
    protected $goodsReceivingVoucherItemModel;
    protected $purchaseOrderModel;
    protected $purchaseOrderItemModel;
    protected $rawMaterialModel;
    protected $rawMaterialBatchModel;
    protected $stockLedgerModel;
    protected $warehouseLocationModel;
    protected $rawMaterialLedgerModel;

    public $now;
    public $today;
    protected $adminLink;
    protected $backLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Purchasing\Views\\';
    protected $modelPrefix = 'App\Modules\Purchasing\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->goodsReceivingVoucherModel = new GoodsReceivingVoucherModel();
        $this->goodsReceivingVoucherItemModel = new GoodsReceivingVoucherItemModel();
        $this->purchaseOrderModel = new PurchaseOrderModel();
        $this->purchaseOrderItemModel = new PurchaseOrderItemModel();
        $this->rawMaterialModel = new RawMaterialModel();
        $this->supplierModel = new SupplierModel();
        $this->userModel = new UserModel();
        $this->rawMaterialBatchModel = new RawMaterialBatchModel();
        $this->stockLedgerModel = new StockLedgerModel();
        $this->warehouseLocationModel = new WarehouseLocationModel();
        $this->rawMaterialLedgerModel = new RawMaterialLedgerModel();        

        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');

        /** user code below */
        $this->adminLink = site_url(ADMIN_AREA . '/purchasing/goods-receiving/');
        $this->backLink = site_url(ADMIN_AREA . '/purchasing/goods-receiving');
        
    }



    /**
     * Displays a list of all Goods Receiving Vouchers.
     */
    public function list()
    {

    	$itsMe = auth()->user()->can('goodsreceivingvouchers.list') && auth()->id() > 0;
        $userId = auth()->id();

        $startDate =
            $this->request->getGet('start_date') ??
            date('Y-m-d', strtotime('-30 days'));

        $endDate = $this->request->getGet('end_date') ?? $this->today;

        $startDatePast7Days = date('Y-m-d', strtotime('-7 days'));
        $startDatePast30Days = date('Y-m-d', strtotime('-30 days'));
        $startDatePast90Days = date('Y-m-d', strtotime('-90 days'));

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

        
        $todayCount    = $this->goodsReceivingVoucherModel->getGRVsToday();
        $past7DaysCount    = $this->goodsReceivingVoucherModel->getGRVsLast7Days();
        $past30DaysCount   = $this->goodsReceivingVoucherModel->getGRVsLast30Days();

        $todaySum = $this->goodsReceivingVoucherModel->getTotalGRVAmountByPeriod($this->today, $endDate);
        $past7DaysSum = $this->goodsReceivingVoucherModel->getTotalGRVAmountByPeriod($startDatePast7Days, $endDate);
        $past30DaysSum = $this->goodsReceivingVoucherModel->getTotalGRVAmountByPeriod($startDate, $endDate);
        $suppliers = $this->goodsReceivingVoucherModel->getSuppliersForFilters();



       return $this->render(
            $this->viewPrefix . 'goods_receiving_vouchers/' . 'list',
            [
                
                'todayCount'    => $todayCount,
                'past7DaysCount'    => $past7DaysCount,
                'past30DaysCount'   => $past30DaysCount,

                'todaySum'    => $todaySum,
                'past7DaysSum'    => $past7DaysSum,
                'past30DaysSum'   => $past30DaysSum,
                'today'   => $this->today,
                'suppliers'   => $suppliers,
                'adminLink' => $this->adminLink,
            ],
        );

    }



	/**
     * Fetches Goods Receiving Vouchers data for DataTables.
     * Returns JSON data. getGoodsReceivingVouchersTableData
     */
    public function getGoodsReceivingVouchersTableData()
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

        $grvRecords = $this->goodsReceivingVoucherModel->getGRVsByFilters(
            $filters,
        );

        $dataSet = [];
        foreach ($grvRecords as $record) {
            $id = $record->id;

            $hashId = $record->hash_id;
            $createdById = esc($record->created_by);
            $user = $this->userModel->find($createdById);
            $totalAmount = 0;
            
            // Calculate the grand total
            $grandTotal = $this->goodsReceivingVoucherModel->getGrandTotalAmount($id);


            if ($createdById > 0 && !empty($user)) {
               
                $createdByFullName = $user->first_name . ' ' . $user->last_name;
                $createdByFullName = standardize_name($createdByFullName);

            } else {
                
                $createdByFullName = 'Undefined';
            }


            $ordersTotalQuantity = $this->purchaseOrderItemModel->getTotalQuantityByOrderId(
                $id,
            );

            $supplierNameLink =
    "<a href='" . url_to('grv-show', $hashId) . "'>" . esc(mb_strtoupper($record->supp_name)) . '</a>';

     $referenceNumberLink =
    "<a href='" . url_to('grv-show', $hashId) . "'>" . esc($record->reference_number) . '</a>';

            // 'draft','received','checked','approved','cancelled'
            $statusClass = 'badge rounded-pill ';
            switch ($record->status) {
                case 'draft':
                    $statusClass .= 'bg-secondary';
                    break;

                case 'received':
                    $statusClass .= 'bg-primary';
                    break;

                case 'checked':
                    $statusClass .= 'bg-info';
                    break;

                case 'approved':
                    $statusClass .= 'bg-success';
                    break;

                case 'cancelled':
                    $statusClass .= 'bg-danger';
                    break;

                default:
                    $statusClass .= 'bg-secondary';
            }

            // Show link
            if (auth()->user()->can('goodsreceivingvouchers.view')) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('grv-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = NULL;
            }

            // Edit link
            
            if (
                auth()->user()->can('goodsreceivingvouchers.edit') && $record->status === 'draft' || $record->status === 'received'
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to('grv-edit', $hashId) .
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

            $approvalStatus =
                '<span class="' .
                $statusClass .
                '"> ' .
                esc(ucfirst($record->status)) .
                '</span>';

            $dataSet[] = [
                $supplierNameLink,
                esc($record->reference_number),
                esc($record->po_number),
                esc($record->receipt_date),
                esc(number_format($grandTotal, 2)),
                $createdByFullName,
                $approvalStatus,
                $buttons,
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }




    /**
     * Displays the form for creating a new GRV.
     */
    public function create()
    {

        if (!auth()->user()->can('goodsreceivingvouchers.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();
        $grv = new GoodsReceivingVoucher();
        $grandTotal = 0;


        $approvedPOs = $this->purchaseOrderModel
            ->select('id, reference_number')
            ->where('approval_status', 'approved')
            ->orderBy('reference_number', 'DESC')
            ->findAll();

        $locations = $this->warehouseLocationModel->getLocations();

             // Get the latest order reference number (for the current year)
        $lastReferenceNumber = $this->goodsReceivingVoucherModel
            ->select('reference_number')
            ->orderBy('id', 'DESC') // Sort by id to get the latest
            ->first();

        // Extract the number part from the reference number
        $referenceNumber = $this->generateNextReferenceNumber(
            $lastReferenceNumber,
        );


        return $this->render(
            $this->viewPrefix . 'goods_receiving_vouchers/' . 'form',
            [
            'grv' => $grv,
            'grandTotal' => $grandTotal,
            'approvedPOs' => $approvedPOs,
            'locations' => $locations,
            'referenceNumber' => $referenceNumber,
            'now' => $this->now,
            'today' => $this->today,
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
        ]);
    }




     /**
     * Display the Edit form for a single page.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(string $hashId)
    {
        if (!auth()->user()->can('goodsreceivingvouchers.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $grv = $this->goodsReceivingVoucherModel->getGRVByHashId(
                    $hashId,
                );

        $grvId = $grv->id;

        // Calculate the grand total using the new method
        $grandTotal = $this->goodsReceivingVoucherModel->getGrandTotalAmount($grvId);


         $approvedPOs = $this->purchaseOrderModel
            ->select('id, reference_number')
            ->where('approval_status', 'approved')
            ->orderBy('reference_number', 'DESC')
            ->findAll();
        
        $locations = $this->warehouseLocationModel->getLocations();            

        //$requestor = $this->userModel->find($userId);

        if ($grv === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Purchasing.purchaseOrder')]));
        }

        $user = $this->userModel->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('goodsreceivingvouchers.edit') &&
            intval($grv->user_id) === $userId &&
            $grv->status === 'received';

        // Check if the status is on draft status and group level
       

       /* if (!$user->inGroup('superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }
        */


        $items = $this->goodsReceivingVoucherItemModel->getItemsForGRV(
            $grv->id,
        );


         // Assigned HashId
        if (!empty($grv->reference_number)) {
            $referenceNumber = $grv->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->goodsReceivingVoucherModel
                ->select('reference_number')
                ->orderBy('id', 'DESC') // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        $supplier = $this->supplierModel->find($grv->supplier_id);

        
        return $this->render(
            $this->viewPrefix . 'goods_receiving_vouchers/' . 'form',
            [
                'grv' => $grv,
                'grandTotal' => $grandTotal,
                'items' => $items,
                'approvedPOs' => $approvedPOs,
                'locations' => $locations,
                'referenceNumber' => $referenceNumber,
                'supplier' => $supplier,
                'now' => $this->now,
                'today' => $this->today,
                'adminLink' => $this->adminLink,
                'backLink' => $this->backLink,
            ],
        );
    }


     /**
     * Display the Show form for a single GRV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show(string $hashId)
    {
        if (!auth()->user()->can('goodsreceivingvouchers.view')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $grv = $this->goodsReceivingVoucherModel->getGRVByHashId(
                    $hashId,
                );

        $grvId = $grv->id;

        // Calculate the grand total using the new method
        $grandTotal = $this->goodsReceivingVoucherModel->getGrandTotalAmount($grvId);


         $approvedPOs = $this->purchaseOrderModel
            ->select('id, reference_number')
            ->where('approval_status', 'approved')
            ->orderBy('reference_number', 'DESC')
            ->findAll();

        //$requestor = $this->userModel->find($userId);

        if ($grv === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Purchasing.purchaseOrder')]));
        }


        // Creator
        $createdBy = $grv->created_by;
        $creator = $this->userModel->find($createdBy);


         //  Get user details
        $user = $this->userModel->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('goodsreceivingvouchers.show') &&
            intval($grv->user_id) === $userId &&
            $grv->status === 'received';


        $items = $this->goodsReceivingVoucherItemModel->getItemsForGRV(
            $grv->id,
        );


         // Assigned HashId
        if (!empty($grv->reference_number)) {
            $referenceNumber = $grv->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->goodsReceivingVoucherModel
                ->select('reference_number')
                ->orderBy('id', 'DESC') // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        $supplier = $this->supplierModel->find($grv->supplier_id);
        $order = $this->purchaseOrderModel->find($grv->purchase_order_id);

        
        return $this->render(
            $this->viewPrefix . 'goods_receiving_vouchers/' . 'show',
            [
                'grv' => $grv,
                'grandTotal' => $grandTotal,
                'items' => $items,
                'approvedPOs' => $approvedPOs,
                'referenceNumber' => $referenceNumber,
                'supplier' => $supplier,
                'order' => $order,
                'creator' => $creator,
                'user' => $user,
                'now' => $this->now,
                'today' => $this->today,
                'adminLink' => $this->adminLink,
                'backLink' => $this->backLink,
            ],
        );
    }


    /**
     * Display the Print form for a single GRV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function print(string $hashId)
    {
        if (!auth()->user()->can('goodsreceivingvouchers.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $grv = $this->goodsReceivingVoucherModel->getGRVByHashId(
                    $hashId,
                );

        $grvId = $grv->id;

        // Calculate the grand total using the new method
        $grandTotal = $this->goodsReceivingVoucherModel->getGrandTotalAmount($grvId);


         $approvedPOs = $this->purchaseOrderModel
            ->select('id, reference_number')
            ->where('approval_status', 'approved')
            ->orderBy('reference_number', 'DESC')
            ->findAll();

        //$requestor = $this->userModel->find($userId);

        if ($grv === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Purchasing.purchaseOrder')]));
        }


        // Creator
        $createdBy = $grv->created_by;
        $creator = $this->userModel->find($createdBy);


         //  Get user details
        $user = $this->userModel->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('goodsreceivingvouchers.edit') &&
            intval($grv->user_id) === $userId &&
            $grv->status === 'received';

        // Check if the status is on draft status and group level
        

        /*if (!$user->inGroup('superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        */


        $items = $this->goodsReceivingVoucherItemModel->getItemsForGRV(
            $grv->id,
        );


         // Assigned HashId
        if (!empty($grv->reference_number)) {
            $referenceNumber = $grv->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->goodsReceivingVoucherModel
                ->select('reference_number')
                ->orderBy('id', 'DESC') // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        $supplier = $this->supplierModel->find($grv->supplier_id);
        $order = $this->purchaseOrderModel->find($grv->purchase_order_id);

        
        return $this->render(
            $this->viewPrefix . 'goods_receiving_vouchers/' . 'print',
            [
                'grv' => $grv,
                'grandTotal' => $grandTotal,
                'items' => $items,
                'approvedPOs' => $approvedPOs,
                'referenceNumber' => $referenceNumber,
                'supplier' => $supplier,
                'order' => $order,
                'creator' => $creator,
                'user' => $user,
                'now' => $this->now,
                'today' => $this->today,
                'adminLink' => $this->adminLink,
            ],
        );
    }    



    /**
     * Fetches and displays a list of Purchase Order items for HTMX.
    */
    public function getPOItems()
    {
        // Get the PO ID from the POST request body
        $poId = $this->request->getPost('purchase_order_id');
        
        // Check if the PO ID is valid and retrieve its items
        if ($poId) {
            $items = $this->purchaseOrderItemModel
                          ->where('purchase_order_id', $poId)
                          ->findAll();
                          
            // Fetch product data
            $products = [];
            foreach ($items as $item) {
                $product = $this->rawMaterialModel->find($item->item_id);
                if ($product) {
                    $products[] = $product;
                }
            }

            $locations = $this->warehouseLocationModel->getLocations();

            $view = $this->viewPrefix . 'goods_receiving_vouchers/_po_items';
            $data = [
                        'poItems' => $items,
                        'products' => $products,
                        'locations' => $locations,
                    ];

            return $this->render($view, $data);
        }

        // Return empty content if no PO is selected or found
        return '';
    }



    /**
     * Creates new or saves an edited a GRV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */

    public function save()
    {
        $grvId = $this->request->getPost('id');
        $grvHashId = $this->request->getPost('hash_id');

        $currentUrl = $this->adminLink . ($grvId ?: 'new');

        $currentEditUrl = $this->adminLink . ('edit/' . $grvHashId ?: 'new');

        if (!auth()->user()->can('goodsreceivingvouchers.edit')) {
            return redirect()
                ->to($currentUrl)

                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $goodsReceivingVoucher =
            $grvId !== null
                ? $this->goodsReceivingVoucherModel->find($grvId)
                : new GoodsReceivingVoucher();

        // Load request data

        $requestData = $this->request->getPost();
        $supplierId = $this->request->getPost('supplier_id');
        $orderId = $this->request->getPost('purchase_order_id');
        $receiptDate = $this->request->getPost('receipt_date') ?: $this->today;
        $referenceNumber = $this->request->getPost('reference_number');
        $terms = $this->request->getPost('terms');
        $memos = $this->request->getPost('memos');
        $itemType = 'raw_material';
        $status = 'received';
        $itemIdArray = $this->request->getPost('itemid');
        $type = 'goods_receiving_vouchers';

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */

        $validationRules = [
            'supplier_id' => [
                'label' => 'Supplier ID',
                'rules' => 'required|integer',
            ],

            'supplier_name' => [
                'label' => 'Supplier name',
                'rules' => 'required',
            ],

            'receipt_date' => [
                'label' => 'Order date',
                'rules' => 'required',
            ],

            'reference_number' => [
                'label' => 'GRV number',
                'rules' => 'required',
            ],

            'purchase_order_id' => [
                'label' => 'Purchase order #',
                'rules' => 'required|integer',
            ],

            'itemid.*' => [
                'label' => 'Item ID',
                'rules' => 'required|integer',
            ],

            'itemdescription.*' => [
                'label' => 'Item description',
                'rules' => 'required',
            ],

            'itemquantity.*' => [
                'label' => 'Ordered quantity',
                'rules' => 'required|decimal|greater_than[0]',
            ],

            'receivedquantity.*' => [
                'label' => 'Received quantity',
                'rules' => 'required|decimal|greater_than[0]',
            ],

            'itemunitprice.*' => [
                'label' => 'Item unit cost',
                'rules' => 'required|decimal|greater_than[0]',
            ],

            'itemlinetotal.*' => [
                'label' => 'Line total',
                'rules' => 'required|decimal|greater_than[0]',
            ],

            'warehouselocation.*' => [
                'label' => 'Warehouse Location',
                'rules' => 'required|integer|greater_than[0]',
            ],
        ];


        if (!$this->validate($validationRules)) {
            $errors = $validation->getErrors();
            foreach ($errors as $field => $message) {
            echo alert('danger', "$field: $message");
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

                $grvId = $requestData['id'];
                $hashId = $requestData['hash_id'];
                $goodsReceivingVoucher->fill($this->request->getPost());
                //$grv->grand_total_amount = $subTotal + $taxAmount;

                if (
                    $goodsReceivingVoucher->hasChanged('reference_number') ||
                    $goodsReceivingVoucher->hasChanged('supplier_id') ||
                    $goodsReceivingVoucher->hasChanged('purchase_order_id') ||
                    $goodsReceivingVoucher->hasChanged('receipt_date') ||
                    $goodsReceivingVoucher->hasChanged('status') ||
                    $goodsReceivingVoucher->hasChanged('terms') ||
                    $goodsReceivingVoucher->hasChanged('memos') ||
                    $goodsReceivingVoucher->hasChanged('supplier_delivery_note_number')
                ) {
                    $this->goodsReceivingVoucherModel->save(
                        $goodsReceivingVoucher,
                    );
                }
            } else {
                $hashId = $this->generateUniqueHashId();
                $referenceNumber = $this->generateReferenceNumber($type);

            // Get purchase order and find the supplier ID
            $purchaseOrderId = $this->request->getPost('purchase_order_id');
            $purchaseOrder = $this->purchaseOrderModel->find($purchaseOrderId);

            if (!$purchaseOrder) {
                $db->transRollback();
                return Services::response()
                    ->setStatusCode(404)
                    ->setBody(view($this->viewPrefix . 'goods_receiving_vouchers/_form_errors', [
                        'errors' => ['Purchase Order not found.']
                    ]));
            }

                // Prepare main GRV data
                $grvData = [
                    'hash_id' => $hashId,
                    'reference_number' => $referenceNumber,
                    'purchase_order_id' => $orderId,
                    'item_type' => $itemType,
                    'supplier_id' => $supplierId,
                    'receipt_date' => $receiptDate,
                    'status' => $status,
                    'received_by' => auth()->id(),
                    'terms' => $terms,
                    'memos' => $memos,
                    'created_by' => auth()->id(),
                    'supplier_delivery_note_number' => $this->request->getPost('supplier_delivery_note_number') ?? null,
                ];

                // Create new invoice
                $grvId = $this->goodsReceivingVoucherModel->insert(
                    $grvData,
                    true,
                ); // Returns insert ID
            }


            // **THE CRITICAL CHANGE:** Manually delete the batches first
            // This is the most reliable way to prevent orphaned batches.
            if ($grvId) {
                $this->rawMaterialBatchModel->deleteBatchesByGrvId($grvId);
                // Now delete the GRV items, which no longer need to trigger a batch delete callback
                $this->goodsReceivingVoucherItemModel->deleteItemsByGRVId($grvId);
            }


            // Handle item rows            
            if (!empty($requestData['itemdescription'])) {
                            
                // $this->goodsReceivingVoucherItemModel->deleteItemsByGRVId($grvId);

                $itemData = [];

                foreach (
                    $requestData['itemdescription']
                    as $index => $description
                ) {
                    $lineAmount = $requestData['itemunitprice'][$index] * $requestData['receivedquantity'][$index];
                        $itemType = 'raw_material';

                    $itemData = [
                        'grv_id' => $grvId,
                        'item_type' => $itemType,
                        'item_id' => $requestData['itemid'][$index],
                        'item_code' => $requestData['itemcode'][$index],
                        'item_description' => $description,                        
                        'quantity_ordered' => $requestData['itemquantity'][$index],
                        'quantity_received' => $requestData['receivedquantity'][$index],
                        'unit_price' => $requestData['itemunitprice'][$index],
                        'unit_of_measure' => $requestData['itemunitofmeasure'][$index],
                        'line_total' => $lineAmount,                        
                        'warehouse_location_id' => $requestData['warehouselocation'][$index],
                                               
                    ];

                    $this->goodsReceivingVoucherItemModel->insert($itemData);
                }
            }

            // Replace your transaction check with this:
            $db->transComplete();

            if ($db->transStatus() === false) {
                         
               throw new \RuntimeException('Transaction failed after committing.');
            }

            session()->setFlashdata(
                'primary',

                lang('Bonfire.resourceSaved', [
                    lang('Purchasing.goodsReceivingVoucher'),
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
     * Processes and approves a Goods Received Voucher (GRV), updating stock balances and ledger.
     *
     * @param int $grvId The ID of the GRN to approve.
     * @return \CodeIgniter\HTTP\Response
     */
    public function approveGRV(int $grvId)
    {
        $db = \Config\Database::connect();
        $db->transStart(); // Start transaction

        try {
            $grv = $this->goodsReceivingVoucherModel->find($grvId);

            if (!$grv || $grv->status !== 'received') {
                throw new \Exception("GRV# {$grv->reference_number} is not valid or not in 'Draft' status.");
            }

            $grvItems = $this->goodsReceivingVoucherModel->getGRVItems($grvId);

            if (empty($grvItems)) {
                throw new \Exception("GRV# {$grv->reference_number} has no items.");
            }

            foreach ($grvItems as $item) {
                $materialId = $item->item_id;
                $locationId = $item->warehouse_location_id;
                $quantity = (float) $item->quantity_received;

                if ($quantity <= 0) {
                    throw new \Exception("Invalid quantity (<= 0) for material {$materialId} in GRN.");
                }

                // 1. Add stock to the specific location
                $stockAdded = $this->rawMaterialModel->addStockToLocation($materialId, $locationId, $quantity);

                if (!$stockAdded) {
                    throw new \Exception("Failed to update stock balance for material {$materialId} at location {$locationId}.");
                }

                // 2. Update the master total stock (positive delta)
                $totalUpdated = $this->rawMaterialModel->updateTotalStock($materialId, $quantity);

                if (!$totalUpdated) {
                    throw new \Exception("Failed to update total stock for material {$materialId}.");
                }

                // 3. Create the ledger entry (Audit trail)
                $ledgerData = [
                    'raw_material_id'       => $materialId,
                    'warehouse_location_id' => $locationId,
                    'movement_type'         => 'Receipt',
                    'quantity'              => $quantity, // Positive for receipt
                    'source_document'       => $grv->reference_number,
                    'reference_id'          => $grvId,
                ];
                $this->rawMaterialLedgerModel->insert($ledgerData);
            }

            // 4. Update the GRV header status
            $this->goodsReceivingVoucherModel->update($grvId, ['status' => 'approved']);

            $db->transComplete(); // Complete transaction

            if ($db->transStatus() === false) {
                throw new \Exception("Database transaction failed during GRV approval.");
            }

            /*  return $this->response->setStatusCode(200)
                                ->setJSON(['status' => 'success', 'message' => "GRV # {$grv->reference_number} successfully approved and stock updated."]); */

            return $this->response->setStatusCode(200)
                ->setJSON([
                    'status' => 'success', 
                    'message' => "GRV # {$grv->reference_number} successfully approved and stock updated.",
                    'redirect' => "{$grv->reference_number}" // or specific URL
                ]); 


            

        } catch (\Throwable $e) {
            $db->transRollback(); // Rollback on any failure
            log_message('error', 'GRV Approval Failed: ' . $e->getMessage());
            
            return $this->response->setStatusCode(500)
                                  ->setJSON(['status' => 'error', 'message' => "GRV Approval Failed: " . $e->getMessage()]);
        }
    } 




    /**
     * Generate unique hash id
     */
    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }


    /**
     * Generates a unique and sequential reference number for purchasing documents such as goods receiving vouchers.
     *
     * The generated reference number follows the format: PREFIX-YYYY-XXXX
     * - PREFIX: "PR" for Purchase requisitions (Purchase Orders), "PR".
     * - YYYY: The current year.
     * - XXXX: A 4-digit incrementing number that resets every year per document type.
     *
     * The method:
     * - Checks if there is already a number tracker entry for the given type and year.
     * - If found, it increments the last used number and updates the tracker.
     * - If not found, it initializes a new entry starting with 0001.
     * - Uses a database transaction to ensure atomicity and consistency.
     *
     * @param string $type The document type, either 'purchase_requisition' or 'purchase_orders'. Defaults to 'purchase_requisition'.
     * @return string The generated reference number, e.g., "PR-2025-0003" or "PO-2025-0001".
     * @throws \RuntimeException If the database transaction fails.
     */
    public function generateReferenceNumber($type = 'goods_receiving_vouchers')
    {
        $db = \Config\Database::connect();
        $currentYear = date('Y');
        $invoiceNumber = '';

        $db->transStart();

        // Check if an entry exists for the type and year
        $query = $db
            ->table('purchasing_number_tracker')
            ->where(['type' => $type, 'year' => $currentYear])
            ->get();

        if ($query->getNumRows() > 0) {
            // Increment the last number
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;

            // Update the last number
            $db->table('purchasing_number_tracker')
                ->where(['type' => $type, 'year' => $currentYear])
                ->update(['last_number' => $newNumber]);
        } else {
            // Create an entry for the new type and year
            $newNumber = 1;
            $db->table('purchasing_number_tracker')->insert([
                'type' => $type,
                'year' => $currentYear,
                'last_number' => $newNumber,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Failed to generate reference number.');
        }

        // Format the reference number (e.g., "PR-2024-0001" or "PO-2024-0001")
        $prefix = $type === 'goods_receiving_vouchers' ? 'GRV' : 'PO';
        $invoiceNumber = sprintf(
            '%s-%d-%04d',
            $prefix,
            $currentYear,
            $newNumber,
        );

        return $invoiceNumber;
    }


 /**
     * Generate the next sequential reference number for a Purchase Requisition (PR) for the current year.
     *
     * The reference number follows the format: PR-YYYY-XXXX
     * - PI: A fixed prefix indicating Purchase Requisition.
     * - YYYY: The current year.
     * - XXXX: A 4-digit incrementing number starting from 0001 each year.
     *
     * If a last reference number exists and is from the current year, this method increments its numeric part.
     * If no reference exists or the last reference is from a different year, numbering starts from 0001.
     *
     * @param object|null $lastReference The last reference object containing `reference_number` (e.g., "PR-2025-0032").
     * @return string The next formatted reference number (e.g., "PR-2025-0033").
     */

    private function generateNextReferenceNumber($lastReference)
    {
        $currentYear = date('Y');
        $invoicePrefix = 'GRV'; // Prefix for Purchase Orders (e.g., "GRV")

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
            $items = $this->rawMaterialModel
                ->like('code', $searchTerm)
                ->orLike('name', $searchTerm)
                ->orLike('description', $searchTerm)
                ->orLike('unit_of_measure', $searchTerm)
                ->orderBy('code', 'ASC')
                ->findAll(10); // Limit to 10 results for performance and relevance

            // Prepare the response data for the frontend autocomplete
            $data = [];
            foreach ($items as $i) {
                // Construct a friendly item label (could be used for display later)
                $itemDescription = $i->code . ' | ' . $i->name;
                $itemValue = strtoupper(strtolower($i->name));
                $itemValueNew =
                    $i->code . ' - ' . strtoupper(strtolower($i->name));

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
            $items = $this->rawMaterialModel
                ->where('code', $searchTerm)
                ->orderBy('name', 'ASC')
                ->findAll(10); // Limit to 10 results

            // Prepare response data
            $data = [];
            foreach ($items as $item) {
                $value = strtoupper(strtolower($item->name));
                $unitOfMeasure = mb_strtoupper($item->unit_of_measure);
                $itemName = $item->name;
                $itemDescription = $item->description;

                $data[] = [
                    'id' => $item->id,
                    'value' => $value,
                    'title' => $itemName,
                    'itemid' => $item->id,
                    'itemcode' => $item->code,
                    'itemdescription' => $itemName,
                    'itemunitofmeasure' => $unitOfMeasure,
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }    


    /**
     * Displays the stock ledger for a specific batch.
     */
    public function showLedger(int $batchId): string
    {
        // Fetch the specific batch record
        $batch = $this->rawMaterialBatchModel->find($batchId);
        if (!$batch) {
            // Handle case where batch does not exist, for example, redirect with an error message
            return redirect()->back()->with('error', 'Batch not found.');
        }

        // Fetch all stock ledger entries for this batch, ordered by time
        $ledgerEntries = $this->stockLedgerModel
                             ->where('batch_id', $batchId)
                             ->orderBy('created_at', 'ASC')
                             ->findAll();
        
        $data = [
            'batch' => $batch,
            'ledgerEntries' => $ledgerEntries,
        ];

        return $this->render($this->viewPrefix . 'stock_ledger_view', $data);
    }

    /**
     * Fetches Goods Receiving Vouchers data for DataTables.
     * Returns JSON data. getPurchaseOrdersTableData
     */
    public function getGoodsReceivingVouchersBySupplierIdTableData(int $supplierId = 0)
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

        $grvRecords = $this->goodsReceivingVoucherModel->getGRVsBySupplierIdByFilters(
            $filters,
            $supplierId,
        );

        $dataSet = [];
        foreach ($grvRecords as $record) {
            $id = $record->id;

            $hashId = $record->hash_id;
            $createdById = esc($record->created_by);
            $user = $this->userModel->find($createdById);
            $totalAmount = 0;
            
            // Calculate the grand total
            $grandTotal = $this->goodsReceivingVoucherModel->getGrandTotalAmount($id);


            if ($createdById > 0) {
               
                $createdByFullName = $user->first_name . ' ' . $user->last_name;
                $createdByFullName = standardize_name($createdByFullName);

            } else {
                
                $createdByFullName = 'Undefined';
            }


            $ordersTotalQuantity = $this->purchaseOrderItemModel->getTotalQuantityByOrderId(
                $id,
            );

            $supplierNameLink =
    "<a href='" . url_to('grv-show', $hashId) . "'>" . esc(mb_strtoupper($record->supp_name)) . '</a>';

     $referenceNumberLink =
    "<a href='" . url_to('grv-show', $hashId) . "'>" . esc($record->reference_number) . '</a>';

            // 'draft','received','checked','approved','cancelled'
            $statusClass = 'badge rounded-pill ';
            switch ($record->status) {
                case 'draft':
                    $statusClass .= 'bg-secondary';
                    break;

                case 'received':
                    $statusClass .= 'bg-primary';
                    break;

                case 'checked':
                    $statusClass .= 'bg-info';
                    break;

                case 'approved':
                    $statusClass .= 'bg-success';
                    break;

                case 'cancelled':
                    $statusClass .= 'bg-danger';
                    break;

                default:
                    $statusClass .= 'bg-secondary';
            }

            // Show link
            if (auth()->user()->can('goodsreceivingvouchers.view')) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('grv-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = NULL;
            }

            // Edit link            
            if (
                auth()->user()->can('goodsreceivingvouchers.edit') && $record->status === 'draft' || $record->status === 'received'
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to('grv-edit', $hashId) .
                    "'>" .
                    lang('Bonfire.edit') .
                    '</a></li>';
            } else {
                $editLink = NULL;
            }

            // Print link            
            if (
                auth()->user()->can('goodsreceivingvouchers.view')
            ) {
                $printLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' target='_new' href='" .
                    url_to('grv-print', $hashId) .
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
                esc(ucfirst($record->status)) .
                '</span>';

            $dataSet[] = [
                $referenceNumberLink,
                esc($record->po_number),
                esc($record->receipt_date),
                esc(number_format($grandTotal, 2)),
                $createdByFullName,
                $approvalStatus,
                $buttons,
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }


}