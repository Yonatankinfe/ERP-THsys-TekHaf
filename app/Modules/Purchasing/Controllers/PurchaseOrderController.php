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
use App\Modules\Purchasing\Models\PurchaseRequisitionModel;
use App\Modules\Purchasing\Models\PurchaseRequisitionItemModel;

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
    protected $supplierModel;
    protected $userModel;
    public $now;
    public $today;    
    protected $adminLink;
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
        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');

        /** user code below */
        $this->adminLink = site_url(ADMIN_AREA . '/purchasing/purchase-orders/');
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
            $createdById = esc($record->created_by);
            $user = $this->userModel->find($createdById);


            if ($createdById > 0 && !empty($user)) {
               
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

            $buttons =
                "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
                $showLink .
                $editLink .
                '</ul></div>';

            $approvalStatus =
                '<span class="' .
                $statusClass .
                '"> ' .
                esc(ucfirst($record->approval_status)) .
                '</span>';

            $dataSet[] = [
                $supplierNameLink,
                esc($record->reference_number),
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
                
        return $this->render($view, $data);        
    }


    /**
     * Create PO from PR
     * POST /purchase-orders/create-from-pr
     */
    public function createFromPR()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $type = 'purchase_orders';
        $itemType = 'consumable';
        $authId = auth()->id();
        
        try {
            $prId = $this->request->getPost('purchase_requisition_id');
            $supplierId = $this->request->getPost('supplier_id');
            $deliveryDate = $this->request->getPost('expected_delivery_date');
            $paymentTerms = $this->request->getPost('payment_terms');
            $notes = $this->request->getPost('notes');
            
            // Validate
            if (empty($prId) || empty($supplierId) || empty($deliveryDate)) {
                throw new \Exception('Please fill all required fields');
            }
            
            // Get PR
            $pr = $this->prModel->find($prId);
            if (!$pr) {
                throw new \Exception('PR not found');
            }
            
            if ($pr->approval_status !== 'approved') {
                throw new \Exception('PR must be approved');
            }
            
            if ($pr->converted_to_po_id) {
                throw new \Exception('PR already converted to PO');
            }


            // Generate Hash ID
            $hashId = $this->poModel->generateUniqueHashId();
            
            // Get the latest order reference number
            $lastReferenceNumber = $this->poModel->getLatestReferenceNumber();
            
            // Extract the number part from the reference number
            $referenceNumber =  $this->poModel->generateNextReferenceNumber($lastReferenceNumber);   
            
            
            // Create PO
            $poData = [
                'hash_id' => $hashId,
                'reference_number' => $referenceNumber,
                'purchase_requisition_id' => $prId,
                'supplier_id' => $supplierId,
                'order_date' => $this->now,
                'expected_delivery_date' => $deliveryDate,
                'payment_terms' => $paymentTerms,
                'notes' => $notes,
                'item_type' => $itemType,
                'approval_status' => 'draft',
                'user_id' => $authId,
                'created_by' => $authId,
            ];
            
            $poId = $this->poModel->insert($poData);
            
            if (!$poId) {
                throw new \Exception('Failed to create PO');
            }
            
            // Copy PR items to PO items
            $prItems = $this->prItemsModel->where('purchase_requisition_id', $prId)->findAll();
                        
            $subtotal = 0;
            foreach ($prItems as $prItem) {
                $poItemData = [
                    'item_type' => $itemType,
                    'expected_delivery_date' => $deliveryDate,
                    'purchase_order_id' => $poId,
                    'pr_item_id' => $prItem->id,
                    'item_id' => $prItem->item_id,
                    'item_code' => $prItem->code,
                    'item_description' => $prItem->description,
                    'ordered_qty' => $prItem->quantity,
                    'unit_of_measure' => $prItem->unit_of_measure,
                    'unit_price' => 0,
                    'line_total' => 0,
                    'line_total_amount' => 0,
                ];
                
                $this->poItemsModel->insert($poItemData);
                $subtotal += $poItemData['line_total'];
            }
            
            // Update PO totals
            $this->poModel->update($poId, [
                'sub_total_amount' => $subtotal,
                'total_amount' => $subtotal
            ]);
            
            // Update PR status and link to PO
            $prData = [
                'approval_status' => 'converted_to_po',
                'converted_to_po_id' => $poId,
                'is_converted_to_po' => 1,
                'converted_at' => $this->now,
                'converted_by' => $authId,
            ];


            $this->prModel->update($prId, $prData);
            
            $db->transComplete();
            
            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed');
            }

            session()->setFlashdata(
                'primary',
                'PR successfully converted to PO Draft.',
            );

            return $this->response
                ->setHeader('HX-Redirect', url_to('purchaseorder-show', $hashId))
                ->setStatusCode(200);                                  

        
        } catch (\Exception $e) {
            $db->transRollback();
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

        $order = $this->poModel->getOrdersByHashId(
            $hashId,
        );

        if ($order === null) {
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
            $order->id,
        );

        // Requisition information
        $requisition = $this->prModel->find($order->purchase_requisition_id);

        // Requested by fullname
        $requestor = $this->userModel->find($order->created_by);

        // Get approved by information
        $approver = $this->userModel->find($order->approved_by);

        //  Get supplier details
        $supplier = $this->supplierModel->find($order->supplier_id);

        //  Get user details
        $user = $this->userModel->find($currentUserId);

        return $this->render(
            $this->viewPrefix . 'purchase_orders/' . 'show',
            [
                'hashId' => $hashId,
                'order' => $order,
                'items' => $items,
                'requisition' => $requisition,
                'requestor' => $requestor,
                'approver' => $approver,
                'supplier' => $supplier,
                'user' => $user,
                'adminLink' => $this->adminLink,
            ],
        );
    }

    /**
     * Display the "new page" form.
     */
    public function create()
    {
        if (!auth()->user()->can('purchaseorders.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }
       
        $userId = auth()->id();
        $order = new PurchaseOrder();

        $requisitions = $this->prModel->getRequisitionsForSelect();
        $requestor = $this->userModel->find($userId);

        // Get the latest order reference number (for the current year)
        $lastReferenceNumber = $this->poModel
            ->select('reference_number')
            ->orderBy('id', 'DESC') // Sort by id to get the latest
            ->first();

        // Extract the number part from the reference number
        $referenceNumber = $this->generateNextReferenceNumber(
            $lastReferenceNumber,
        );

        return $this->render(
            $this->viewPrefix . 'purchase_orders/' . 'form',
            [
                'order' => $order,
                'requisitions' => $requisitions,
                'referenceNumber' => $referenceNumber,
                'requestor' => $requestor,
                'now' => $this->now,
                'today' => $this->today,
                'adminLink' => $this->adminLink,
            ],
        );
    }


    /**
     * Display the Edit form for a single page.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(string $hashId)
    {
        if (!auth()->user()->can('purchaseorders.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $order = $this->poModel->getOrdersByHashId(
                    $hashId,
                );

        $requisitions = $this->prModel->getRequisitionsForSelect();
        $requestor = $this->userModel->find($userId);

        if ($order === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Purchasing.purchaseOrder')]));
        }

        $user = $this->userModel->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('purchaseorders.edit') &&
            intval($order->user_id) === $userId &&
            $order->approval_status === 'draft';

        // Check if the status is on draft status and group level
        if (!$user->inGroup('superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }


        $items = $this->poItemsModel->getItemsForOrder(
            $order->id,
        );


         // Assigned HashId
        if (!empty($order->reference_number)) {
            $referenceNumber = $order->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->poModel
                ->select('reference_number')
                ->orderBy('id', 'DESC') // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        $supplier = $this->supplierModel->find($order->supplier_id);

        
        return $this->render(
            $this->viewPrefix . 'purchase_orders/' . 'form',
            [
                'order' => $order,
                'requisitions' => $requisitions,
                'items' => $items,
                'referenceNumber' => $referenceNumber,
                'requestor' => $requestor,
                'supplier' => $supplier,
                'now' => $this->now,
                'today' => $this->today,
                'adminLink' => $this->adminLink,
            ],
        );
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
        $deliveryDate = $this->request->getPost('delivery_date') ?: null;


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
                'label' => 'item id',
                'rules' => 'required|integer',
            ],
            'itemdescription.*' => [
                'label' => 'item description',
                'rules' => 'required',
            ],
            'itemquantity.*' => [
                'label' => 'item quantity',
                'rules' => 'required|decimal|greater_than[0]',
            ],
            'itemunitprice.*' => [
                'label' => 'item unit cost',
                'rules' => 'required|decimal|greater_than[0]',
            ],
            'itemlinetotal.*' => [
                'label' => 'line total',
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
                    $purchaseOrder->hasChanged('sub_total_amount') ||
                    $purchaseOrder->hasChanged('tax_amount') ||
                    $purchaseOrder->hasChanged('grand_total_amount') ||
                    $purchaseOrder->hasChanged('approval_status') ||
                    $purchaseOrder->hasChanged('item_type') ||
                    $purchaseOrder->hasChanged('terms') ||
                    $purchaseOrder->hasChanged('memos') ||
                    $purchaseOrder->hasChanged('notes')
                    
                ) {
                    $this->poModel->save($purchaseOrder);
                }
            } else {
                $hashId = $this->generateUniqueHashId();
                $referenceNumber = $this->generateReferenceNumber($type);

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
                $purchaseOrderId = $this->poModel->insert(
                    $orderData,
                    true,
                ); // Returns insert ID
            }

            // Handle item rows
            if (!empty($requestData['itemdescription'])) {

                /*
                $this->poItemsModel
                    ->where('purchase_order_id', $purchaseOrderId)
                    ->delete();
                    */

                $this->poItemsModel->deleteItemsByPurchaseOrderId($purchaseOrderId);

                $itemData = [];
                foreach (
                    $requestData['itemdescription']
                    as $index => $description
                ) {

                    $lineAmount = $requestData['itemunitprice'][$index] * $requestData['itemquantity'][$index];

                    $itemData = [
                        'purchase_order_id' => $purchaseOrderId,
                        'item_id' => $requestData['itemid'][$index],
                        'raw_material_id' => $requestData['itemid'][$index],
                        'item_code' => $requestData['itemcode'][$index],
                        'item_description' => $description,
                        'unit_price' => $requestData['itemunitprice'][$index],
                        'quantity' => $requestData['itemquantity'][$index],
                        'line_total_amount' => $lineAmount,
                        'unit_of_measure' => $requestData['itemunitofmeasure'][$index],                       
                        
                    ];

                    $this->poItemsModel->insert($itemData);
                   
                }
            }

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
     * Load modal for draft order to pending for approval
     */
    public function showPOFormForApproval($hashId)
    {
        $currentUserId = intval(auth()->id());

        $order = $this->poModel->getOrdersByHashId(
                    $hashId,
                );

        if ($order === null) {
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
            $order->id,
        );

        // Requisition information
        $requisition = $this->prModel->find($order->purchase_requisition_id);

        // Requested by fullname
        $requestor = $this->userModel->find($order->created_by);

        // Get approved by information
        $approver = $this->userModel->find($order->approved_by);

        //  Get supplier details
        $supplier = $this->supplierModel->find($order->supplier_id);

        return $this->render(
            $this->viewPrefix .
                'purchase_orders/' .
                'form_approval_request',
            [
                'hashId' => $hashId,
                'order' => $order,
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

        $order = $this->poModel->getOrdersByHashId(
                    $hashId,
                );

        if (!$order) {
            return redirect()
                ->back()
                ->with('error', 'Purchase order not found.');
        }

        if ($order->approval_status === 'pending') {
            return alert(
                'danger',
                'This purchase order is already requested for approval.',
            );
            exit();
        }

        $id = $order->id;
        $referenceNumber = $order->reference_number;

        $data = [
            'approval_status' => 'pending',
        ];

        if ($this->poModel->update($id, $data)) {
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

       $order = $this->poModel->getOrdersByHashId(
                    $hashId,
                );

        if ($order === null) {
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
            $order->id,
        );

        // Requisition information
        $requisition = $this->prModel->find($order->purchase_requisition_id);

        // Requestor information
        $requestor = $this->userModel->find($order->created_by);

        // Approver information
        $approver = $this->userModel->find($order->approved_by);

        // Supplier information
        $supplier = $this->supplierModel->find($order->supplier_id);

        return $this->render(
            $this->viewPrefix .
                'purchase_orders/' .
                'form_approve_order',
            [
                'hashId' => $hashId,
                'order' => $order,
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

        $order = $this->poModel->getOrdersByHashId(
            $hashId,
        );

        if ($order === null) {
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
            $order->id,
        );

        // Requisition information
        $requisition = $this->prModel->find($order->purchase_requisition_id);

        // Requestor information
        $requestor = $this->userModel->find($order->created_by);

        // Approver information
        $approver = $this->userModel->find($order->approved_by);

        // Supplier information
        $supplier = $this->supplierModel->find($order->supplier_id);

        return $this->render(
            $this->viewPrefix .
                'purchase_orders/' .
                'form_return_to_draft',
            [
                'hashId' => $hashId,
                'order' => $order,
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
     * Code to change the status to 'approved'
     */

    public function approvePO()
    {
        // Your code to change the status to 'approved'

        $hashId = $this->request->getPost('hash_id');
        $order = $this->poModel->getOrdersByHashId(
            $hashId,
        );

        if (!$order) {
            return redirect()
                ->back()
                ->with('error', 'Purchase order not found.');
        }

        if ($order->approval_status === 'approved') {
            return alert(
                'danger',
                'This purchase order is already approved.',
            );
            exit();
        }

        $id = $order->id;
        $referenceNumber = $order->reference_number;

        $data = [
            'approval_status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => $this->now,
        ];

        if ($this->poModel->update($id, $data)) {
            session()->setFlashdata(
                'primary',
                'Purchase order ' .
                    $referenceNumber .
                    ' approved successfully.',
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

        $order = $this->poModel->getOrdersByHashId(
            $hashId,
        );

        // Check if the document exists
        if (!$order) {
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
        if ($order->approval_status === 'draft') {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' =>
                    'This purchase order is already in draft status.',
                'redirect' => $this->adminLink,
            ]);
        }

        // Prepare data for update
        $id = $order->id;
        $referenceNumber = $order->reference_number;
        $data = [
            'approval_status' => 'draft',
            'updated_at' => $this->now,
        ];

        // Attempt to update the document
        try {
            if ($this->poModel->update($id, $data)) {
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

        
        return $this->render(
            $this->viewPrefix .
                'suppliers/' .
                
                'form_new_supplier',
            [
                
                'adminLink' => $this->adminLink,
            ],
        );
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
    $hashId = $this->generateUniqueHashId();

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
     * Display the Show form for a single customer.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function print($hashId)
    {

        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can('purchaseorders.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }


        $order = $this->poModel->getOrdersByHashId(
            $hashId,
        );

        if ($order === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseOrder'),
                    ]),
                );
        }

         // If not approved yet, print will not show
        if ($order->approval_status !== 'approved') {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Purchasing.notAuthorizedToPrint'),
                );

                
        }

        $items = $this->poItemsModel->getItemsForOrder(
            $order->id,
        );

        // Requisition information
        $requisition = $this->prModel->find($order->purchase_requisition_id);

        // Requested by fullname
        $requestor = $this->userModel->find($order->created_by);

        // Get approved by information
        $approver = $this->userModel->find($order->approved_by);

        //  Get supplier details
        $supplier = $this->supplierModel->find($order->supplier_id);


        
        //  Get user details
        $user = $this->userModel->find($currentUserId);

        return $this->render(
            $this->viewPrefix . 'purchase_orders/' . 'print',
            [
                'hashId' => $hashId,
                'order' => $order,
                'items' => $items,
                'requisition' => $requisition,
                'requestor' => $requestor,
                'approver' => $approver,
                'supplier' => $supplier,
                'user' => $user,
                'adminLink' => $this->adminLink,
            ],
        );
    }




    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $pageId)
    {
        if (!auth()->user()->can('pages.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $pagesModel = model($this->modelPrefix . 'PagesModel');
        /** @var User|null $user */
        $page = $pagesModel->find($pageId);

        if ($page === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Pages.page')]));
        }

        if (!$pagesModel->delete($page->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Pages.page')]));
    }


    /**
     * Deletes multiple pages from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('pages.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Pages.pages')]));
        }
        $ids = array_keys($ids);

        $pagesModel = model($this->modelPrefix . 'PagesModel');

        if (!$pagesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Pages.pages')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $pagesModel = model($this->modelPrefix . 'PagesModel');
        $validation = \Config\Services::validation();
        $validation->setRules($pagesModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }


    // deal with page slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $pagesModel = model($this->modelPrefix . 'PagesModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $pagesModel->asArray()->select('slug')->like('slug', $slug, 'after')->where('id !=', $pgId)->findAll();
            $flatList = $this->flattenArray($list, 'slug');
            // TODO: rewrite with text helper increment_string('file-4') function ?
            if (in_array($slug, $flatList)) {
                $i++;
                while (in_array($slug . $sep . $i, $flatList)) {
                    $i++;
                }
            }

            return $i > 0 ? ($slug . $sep . $i) : $slug;
        }
        return $inputSlug;
    }

    private function flattenArray($array, $key)
    {
        $result = array();
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }

    private function getTinyMCE()
    {

        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' => 'https://cdn.tiny.cloud/1/' . config('Pages')->tinymceApiKey . '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin'
        ]);
        $script = view('\App\Modules\Pages\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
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
            $items = $this->itemModel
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
     * Fetches Purchase Orders by Supplier ID data for DataTables.
     * Returns JSON data. getPurchaseOrdersBySupplierIdTableData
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
     * Generates a unique and sequential reference number for financial documents such as requisitions.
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
    public function generateReferenceNumber($type = 'purchase_orders')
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
        $prefix = $type === 'purchase_orders' ? 'PO' : 'PR';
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
        $invoicePrefix = 'PO'; // Prefix for Purchase Orders (e.g., "PO")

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

}