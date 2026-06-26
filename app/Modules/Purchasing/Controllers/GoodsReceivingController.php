<?php
namespace App\Modules\Purchasing\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;
use Psr\Log\LoggerInterface;

use App\Modules\Purchasing\Models\GoodsReceivingModel;
use App\Modules\Purchasing\Models\GoodsReceivingItemModel;
use App\Modules\Purchasing\Models\PurchaseOrderModel;
use App\Modules\Purchasing\Models\PurchaseOrderItemModel;
use App\Modules\Purchasing\Models\SupplierModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Items\Models\ItemLedgerModel;

use App\Modules\TaxRates\Models\TaxRatesModel;
use App\Modules\Purchasing\Models\StockLedgerModel;
use App\Modules\Inventory\Models\WarehouseLocationModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Company\Models\CompanyModel;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Purchasing\Entities\GoodsReceiving;

class GoodsReceivingController extends AdminController
{
    protected $grvModel;
    protected $grvItemModel;
    protected $poModel;
    protected $poItemModel;
    protected $itemModel;
    protected $itemLedgerModel;
    protected $taxRatesModel;
    protected $stockLedgerModel;
    protected $wlModel;
    protected $supplierModel;
    protected $userModel;
    protected $companyModel;
    protected $approvalStatus;
    protected $purchasingType;
    public $now;
    public $today;
    protected $adminLink;
    protected $backLink;

    protected $theme = "Admin";
    protected $viewPrefix = "App\Modules\Purchasing\Views\\";
    protected $modelPrefix = "App\Modules\Purchasing\Models\\";

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->grvModel = new GoodsReceivingModel();
        $this->grvItemModel = new GoodsReceivingItemModel();
        $this->poModel = new PurchaseOrderModel();
        $this->poItemModel = new PurchaseOrderItemModel();
        $this->itemModel = new ItemModel();
        $this->itemLedgerModel = new ItemLedgerModel();
        $this->taxRatesModel = new TaxRatesModel();
        $this->supplierModel = new SupplierModel();
        $this->userModel = new UserModel();
        $this->stockLedgerModel = new StockLedgerModel();
        $this->wlModel = new WarehouseLocationModel();
        $this->companyModel = new CompanyModel();

        $this->purchasingType = "goods_receiving";
        $this->approvalStatus = "draft";
        $this->today = date("Y-m-d");
        $this->now = date("Y-m-d H:i:s");

        /** user code below */
        $this->adminLink = site_url(
            ADMIN_AREA . "/purchasing/goods-receiving/"
        );
        $this->backLink = site_url(ADMIN_AREA . "/purchasing/goods-receiving");
    }

    /**
     * Displays a list of all Goods Receiving Vouchers.
     */
    public function list()
    {
        $itsMe = auth()->user()->can("goodsreceiving.list") && auth()->id() > 0;
        $userId = auth()->id();
        $startDate =
            $this->request->getGet("start_date") ??
            date("Y-m-d", strtotime("-30 days"));

        $endDate = $this->request->getGet("end_date") ?? $this->today;
        $startDatePast7Days = date("Y-m-d", strtotime("-7 days"));
        $startDatePast30Days = date("Y-m-d", strtotime("-30 days"));
        $startDatePast90Days = date("Y-m-d", strtotime("-90 days"));

        $user = $this->userModel->find($userId);
        $groups = setting("AuthGroups.groups");
        asort($groups);

        if (
            !$user->inGroup(
                "admin",
                "superadmin",
                "management",
                "general_manager",
                "procurement_manager",
                "procurement_officer"
            ) &&
            !$itsMe
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $todayCount = $this->grvModel->getGRVsToday();
        $past7DaysCount = $this->grvModel->getGRVsLast7Days();
        $past30DaysCount = $this->grvModel->getGRVsLast30Days();

        $todaySum = $this->grvModel->getTotalGRVAmountByPeriod(
            $this->today,
            $endDate
        );
        $past7DaysSum = $this->grvModel->getTotalGRVAmountByPeriod(
            $startDatePast7Days,
            $endDate
        );
        $past30DaysSum = $this->grvModel->getTotalGRVAmountByPeriod(
            $startDate,
            $endDate
        );
        $suppliers = $this->grvModel->getSuppliersForFilters();

        $view = $this->viewPrefix . "goods_receiving/" . "list";
        $data = [
            "todayCount" => $todayCount,
            "past7DaysCount" => $past7DaysCount,
            "past30DaysCount" => $past30DaysCount,
            "todaySum" => $todaySum,
            "past7DaysSum" => $past7DaysSum,
            "past30DaysSum" => $past30DaysSum,
            "today" => $this->today,
            "suppliers" => $suppliers,
            "adminLink" => $this->adminLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Fetches Goods Receiving Vouchers data for DataTables.
     * Returns JSON data. getGoodsReceivingTableData
     */
    public function getGoodsReceivingTableData()
    {
        $request = service("request");

        // Collect filters from DataTables or custom form
        $filters = [
            "start_date" => $request->getGet("start_date"),
            "end_date" => $request->getGet("end_date"),
            "approval_status" => $request->getGet("approval_status"),
            "supplier_name" => $request->getGet("supplier_name"),
            "item_search" => $request->getGet("item_search")
        ];

        $grvRecords = $this->grvModel->getGRVsByFilters($filters);

        $dataSet = [];
        foreach ($grvRecords as $record) {
            $id = $record->id;

            $hashId = $record->hash_id;
            $createdById = esc($record->created_by);
            $user = $this->userModel->find($createdById);
            $totalAmount = 0;

            // Calculate the grand total
            $grandTotal = $this->grvModel->getGrandTotalAmount($id);

            if ($createdById > 0 && !empty($user)) {
                $createdByFullName = $user->first_name . " " . $user->last_name;
                $createdByFullName = standardize_name($createdByFullName);
            } else {
                $createdByFullName = "Undefined";
            }

            $ordersTotalQuantity = $this->poItemModel->getTotalQuantityByOrderId(
                $id
            );

            $supplierNameLink =
                "<a href='" .
                url_to("grv-show", $hashId) .
                "'>" .
                esc(mb_strtoupper($record->supp_name)) .
                "</a>";

            $referenceNumberLink =
                "<a href='" .
                url_to("grv-show", $hashId) .
                "'>" .
                esc($record->reference_number) .
                "</a>";

            // 'draft','received','checked','approved','cancelled'
            $statusClass = "badge rounded-pill ";
            switch ($record->status) {
                case "draft":
                    $statusClass .= "bg-secondary";
                    break;

                case "received":
                    $statusClass .= "bg-primary";
                    break;

                case "checked":
                    $statusClass .= "bg-info";
                    break;

                case "approved":
                    $statusClass .= "bg-success";
                    break;

                case "cancelled":
                    $statusClass .= "bg-danger";
                    break;

                default:
                    $statusClass .= "bg-secondary";
            }

            // Show link
            if (auth()->user()->can("goodsreceiving.view")) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to("grv-show", $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = null;
            }

            // Edit link

            if (
                (auth()->user()->can("goodsreceiving.edit") &&
                    $record->status === "draft") ||
                $record->status === "received"
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to("grv-edit", $hashId) .
                    "'>" .
                    lang("Bonfire.edit") .
                    "</a></li>";
            } else {
                $editLink = null;
            }

            $buttons =
                "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
                $showLink .
                $editLink .
                "</ul></div>";

            $approvalStatus =
                '<span class="' .
                $statusClass .
                '"> ' .
                esc(ucfirst($record->status)) .
                "</span>";

            $dataSet[] = [
                $supplierNameLink,
                esc($record->reference_number),
                esc($record->po_number),
                esc($record->receipt_date),
                esc(number_format($grandTotal, 2)),
                $createdByFullName,
                $approvalStatus,
                $buttons
            ];
        }

        return $this->response->setJSON(["data" => $dataSet]);
    }

    /**
     * Displays the form for creating a new GRV.
     */
    public function create()
    {
        if (!auth()->user()->can("goodsreceiving.create")) {
            return redirect()
                ->to($this->adminLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $userId = auth()->id();
        $grv = new GoodsReceiving();
        $grandTotal = 0;

        $approvedPOs = $this->poModel->getApprovedPOs();
        $locations = $this->wlModel->getLocations();
        $pendingPOs = $this->poModel->getPendingArrivals();

        // Get the latest order reference number (for the current year)
        $lastReferenceNumber = $this->grvModel->getLatestReferenceNumber();

        // Extract the number part from the reference number
        $referenceNumber = $this->grvModel->generateNextReferenceNumber(
            $lastReferenceNumber
        );
        // Get current user
        $currentUser = $this->userModel->find(auth()->id());

        $view = $this->viewPrefix . "goods_receiving/form";
        $data = [
            "grv" => $grv,
            "purchaseOrder" => null,
            "grandTotal" => $grandTotal,
            "approvedPOs" => $approvedPOs,
            "locations" => $locations,
            "pendingPOs" => $pendingPOs,
            "referenceNumber" => $referenceNumber,
            "currentUser" => $currentUser,
            "now" => $this->now,
            "today" => $this->today,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the Edit form for a single page.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(string $hashId)
    {
        if (!auth()->user()->can("goodsreceiving.edit")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $userId = auth()->id();

        $grv = $this->grvModel->getGRVByHashId($hashId);

        $grvId = $grv->id;

        if ($grv === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Purchasing.purchaseOrder")
                    ])
                );
        }

        // Calculate the grand total using the new method
        $grandTotal = $this->grvModel->getGrandTotalAmount($grvId);
        $approvedPOs = $this->poModel->getApprovedPOs();
        $locations = $this->wlModel->getLocations();
        $supplier = $this->supplierModel->find($grv->supplier_id);
        $purchaseOrder = $this->poModel
            ->where("id", $grv->purchase_order_id)
            ->first();

        // Get current user
        $currentUser = $this->userModel->find(auth()->id());

        $user = $this->userModel->find($userId);
        $groups = setting("AuthGroups.groups");
        asort($groups);

        $itsMe =
            auth()->user()->can("goodsreceiving.edit") &&
            intval($grv->user_id) === $userId &&
            $grv->status === "received";

        $items = $this->grvItemModel->getItemsForGRV($grv->id);

        // Assigned HashId
        if (!empty($grv->reference_number)) {
            $referenceNumber = $grv->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->grvModel->getLatestReferenceNumber();
            $referenceNumber = $this->grvModel->generateNextReferenceNumber(
                $lastReferenceNumber
            );
        }

        // Get existing GRVs for this PO (for reference)
        if (!empty($purchaseOrder->id)) {
            $existingGRVs = $this->grvModel
                ->where("purchase_order_id", $purchaseOrder->id)
                ->orderBy("created_at", "DESC")
                ->findAll();
        } else {
            $existingGRVs = [];
        }

        $view = $this->viewPrefix . "goods_receiving/" . "form";
        $data = [
            "grv" => $grv,
            "purchaseOrder" => $purchaseOrder,
            "grandTotal" => $grandTotal,
            "items" => $items,
            "approvedPOs" => $approvedPOs,
            "locations" => $locations,
            "referenceNumber" => $referenceNumber,
            "supplier" => $supplier,
            "currentUser" => $currentUser,
            "existingGRVs" => $existingGRVs,
            "now" => $this->now,
            "today" => $this->today,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink
        ];
        return $this->render($view, $data);
    }

    /**
     * Display the Show form for a single GRV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show(string $hashId)
    {
        if (!auth()->user()->can("goodsreceiving.view")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $userId = auth()->id();

        $grv = $this->grvModel->getGRVByHashId($hashId);

        $grvId = $grv->id;

        // Calculate the grand total using the new method
        $grandTotal = $this->grvModel->getGrandTotalAmount($grvId);

        $approvedPOs = $this->poModel->getApprovedPOs();

        if ($grv === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Purchasing.purchaseOrder")
                    ])
                );
        }

        // Creator
        $createdBy = $grv->created_by;
        $creator = $this->userModel->find($createdBy);

        //  Get user details
        $user = $this->userModel->find($userId);
        $groups = setting("AuthGroups.groups");
        asort($groups);

        $itsMe =
            auth()->user()->can("goodsreceiving.show") &&
            intval($grv->user_id) === $userId &&
            $grv->status === "received";

        $items = $this->grvItemModel->getItemsForGRV($grv->id);

        // Assigned HashId
        if (!empty($grv->reference_number)) {
            $referenceNumber = $grv->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->grvModel->getLatestReferenceNumber();
            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber
            );
        }

        $supplier = $this->supplierModel->find($grv->supplier_id);
        $order = $this->poModel->find($grv->purchase_order_id);
        $company = $this->companyModel->first();
        $view = $this->viewPrefix . "goods_receiving/" . "show";
        $data = [
            "grv" => $grv,
            "grandTotal" => $grandTotal,
            "items" => $items,
            "approvedPOs" => $approvedPOs,
            "referenceNumber" => $referenceNumber,
            "supplier" => $supplier,
            "order" => $order,
            "creator" => $creator,
            "user" => $user,
            "company" => $company,
            "now" => $this->now,
            "today" => $this->today,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink
        ];
        return $this->render($view, $data);
    }

    /**
     * Display the Print form for a single GRV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function print(string $hashId)
    {
        if (!auth()->user()->can("goodsreceiving.view")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $userId = auth()->id();

        $grv = $this->grvModel->getGRVByHashId($hashId);

        $grvId = $grv->id;

        // Calculate the grand total using the new method
        $grandTotal = $this->grvModel->getGrandTotalAmount($grvId);
        $approvedPOs = $this->poModel->getApprovedPOs();

        if ($grv === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Purchasing.purchaseOrder")
                    ])
                );
        }

        // Creator
        $createdBy = $grv->created_by;
        $creator = $this->userModel->find($createdBy);

        //  Get user details
        $user = $this->userModel->find($userId);
        $groups = setting("AuthGroups.groups");
        asort($groups);

        $itsMe =
            auth()->user()->can("goodsreceiving.edit") &&
            intval($grv->user_id) === $userId &&
            $grv->status === "received";

        $items = $this->grvItemModel->getItemsForGRV($grv->id);

        // Assigned HashId
        if (!empty($grv->reference_number)) {
            $referenceNumber = $grv->reference_number;
        } else {
            $lastReferenceNumber = $this->grvModel->getLatestReferenceNumber();
            $referenceNumber = $this->grvModel->generateNextReferenceNumber(
                $lastReferenceNumber
            );
        }

        $supplier = $this->supplierModel->find($grv->supplier_id);
        $order = $this->poModel->find($grv->purchase_order_id);
        $company = $this->companyModel->first();
        $view = $this->viewPrefix . "goods_receiving/" . "print";
        $data = [
            "grv" => $grv,
            "grandTotal" => $grandTotal,
            "items" => $items,
            "approvedPOs" => $approvedPOs,
            "referenceNumber" => $referenceNumber,
            "supplier" => $supplier,
            "order" => $order,
            "creator" => $creator,
            "user" => $user,
            "now" => $this->now,
            "today" => $this->today,
            "adminLink" => $this->adminLink,
            "company" => $company
        ];
        return $this->render($view, $data);
    }

    /**
     * Fetches and displays a list of Purchase Order items for HTMX.
     */
    public function getPOItems()
    {
        // Get the PO ID from the POST request body
        $poId = $this->request->getPost("purchase_order_id");

        // Check if the PO ID is valid and retrieve its items
        if ($poId) {
            $items = $this->poItemModel
                ->where("purchase_order_id", $poId)
                ->findAll();

            // Fetch product data
            $products = [];
            foreach ($items as $item) {
                $product = $this->itemModel->find($item->item_id);
                if ($product) {
                    $products[] = $product;
                }
            }

            $locations = $this->wlModel->getLocations();

            $view = $this->viewPrefix . "goods_receiving/_po_items";
            $data = [
                "poItems" => $items,
                "products" => $products,
                "locations" => $locations
            ];

            return $this->render($view, $data);
        }

        // Return empty content if no PO is selected or found
        return "";
    }

    /**
     * Handles the HTMX request to add a new item row to the form.
     */
    public function addItemRow(): string
    {
        $index = (int) ($this->request->getPost("next_item_index") ?? 0);
        $currentIndex = $index;
        $nextIndex = $index + 1;

        // Fetch warehouse locations for dropdown
        $locations = $this->wlModel->getLocations();

        $view = $this->viewPrefix . "goods_receiving/_item_row";
        $data = [
            "index" => $currentIndex,
            "nextIndex" => $nextIndex,
            "locations" => $locations
        ];

        // Render the item row
        $row = $this->render($view, $data);

        // Just return the row - no OOB
        return $row;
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
        $grvId = $this->request->getPost("id");
        $grvHashId = $this->request->getPost("hash_id");

        $currentUrl = $this->adminLink . ($grvId ?: "new");
        $currentEditUrl = $this->adminLink . ("edit/" . $grvHashId ?: "new");

        if (!auth()->user()->can("goodsreceiving.edit")) {
            return redirect()
                ->to($currentUrl)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $goodsReceivingVoucher =
            $grvId !== null
                ? $this->grvModel->find($grvId)
                : new GoodsReceiving();

        $type = "goods_receiving";

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */

        $validationRules = [
            "supplier_id" => [
                "label" => "Supplier ID",
                "rules" => "required|integer"
            ],

            "supplier_name" => [
                "label" => "Supplier name",
                "rules" => "required"
            ],

            "receipt_date" => [
                "label" => "Order date",
                "rules" => "required|valid_date"
            ],

            "reference_number" => [
                "label" => "GRV number",
                "rules" => "required"
            ],

            "purchase_order_id" => [
                "label" => "Purchase order #",
                "rules" => "permit_empty|integer"
            ],

            "itemid.*" => [
                "label" => "Item ID",
                "rules" => "required|integer"
            ],

            "itemcode.*" => [
                "label" => "Item Code",
                "rules" => "required"
            ],

            "itemdescription.*" => [
                "label" => "Item description",
                "rules" => "required"
            ],

            "itemquantity.*" => [
                "label" => "Ordered quantity",
                "rules" => "required|decimal|greater_than[0]"
            ],

            "receivedquantity.*" => [
                "label" => "Received quantity",
                "rules" => "required|decimal|greater_than_equal_to[0]"
            ],

            "itemunitprice.*" => [
                "label" => "Item unit cost",
                "rules" => "required|decimal|greater_than[0]"
            ],

            "itemlinetotal.*" => [
                "label" => "Line total",
                "rules" => "required|decimal|greater_than[0]"
            ],

            "warehouselocation.*" => [
                "label" => "Warehouse Location",
                "rules" => "required|integer"
            ]
        ];

        if (!$this->validate($validationRules)) {
            $errors = $validation->getErrors();
            $errorMessages = [];
            foreach ($errors as $field => $message) {
                $errorMessages[] = "$field: $message";
                
            }

            
            /*return $this->response
                ->setBody(alert("danger", implode("<br>", $errorMessages)))
                ->setStatusCode(422);*/

            //echo alert("danger", "$field: $message");
            echo alert("danger", implode("<br>", $errorMessages));
            exit();

        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Load request data
            $requestData = $this->request->getPost();
            $supplierId = $this->request->getPost("supplier_id");
            $orderId = $this->request->getPost("purchase_order_id");
            $receiptDate =
                $this->request->getPost("receipt_date") ?: $this->today;
            $referenceNumber = $this->request->getPost("reference_number");
            $terms = $this->request->getPost("terms");
            $memos = $this->request->getPost("memos");
            $itemType = "raw_material";
            $status = "draft";

            // Get totals from form
            $subTotalAmount = $this->request->getPost("sub_total_amount") ?? 0;
            $taxAmount = $this->request->getPost("tax_amount") ?? 0;
            $grandTotalAmount =
                $this->request->getPost("grand_total_amount") ?? 0;

            $deliveryNoteNumber = $this->request->getPost(
                "delivery_note_number"
            );
            $carrierName = $this->request->getPost("carrier_name");
            $vehicleNumber = $this->request->getPost("vehicle_number");
            $receivedBy = $this->request->getPost("received_by");
            $supplierDeliveryNoteNumber = $this->request->getPost(
                "supplier_delivery_note_number"
            );

            if (!empty($requestData["id"])) {
                // Update existing GRV
                $grvId = $requestData["id"];
                $hashId = $requestData["hash_id"];

                $updateData = [
                    "supplier_id" => $supplierId,
                    "receipt_date" => $receiptDate,
                    "terms" => $terms,
                    "memos" => $memos,
                    "sub_total_amount" => $subTotalAmount,
                    "tax_amount" => $taxAmount,
                    "grand_total_amount" => $grandTotalAmount,
                    "supplier_delivery_note_number" => $supplierDeliveryNoteNumber,
                    "delivery_note_number" => $deliveryNoteNumber,
                    "carrier_name" => $carrierName,
                    "vehicle_number" => $vehicleNumber,
                    "updated_by" => auth()->id()
                ];

                if (!empty($requestData["purchase_order_id"])) {
                    $updateData["purchase_order_id"] =
                        $requestData["purchase_order_id"];
                }

                $this->grvModel->update($grvId, $updateData);
            } else {
                // Create new GRV
                $hashId = $this->grvModel->generateUniqueHashId();
                $referenceNumber = $this->grvModel->generateReferenceNumber(
                    $this->purchasingType
                );

                // Get purchase order and find the supplier ID
                $purchaseOrderId =
                    $this->request->getPost("purchase_order_id") ?? null;

                if ($purchaseOrderId) {
                    $purchaseOrder = $this->poModel->find($purchaseOrderId);
                    if (!$purchaseOrder) {
                        $db->transRollback();
                        return $this->response
                            ->setBody(
                                alert("danger", "Purchase Order not found.")
                            )
                            ->setStatusCode(404);
                    }
                }

                // Prepare main GRV data
                $grvData = [
                    "hash_id" => $hashId,
                    "reference_number" => $referenceNumber,
                    "purchase_order_id" => $orderId ?? null,
                    "item_type" => $itemType,
                    "supplier_id" => $supplierId,
                    "receipt_date" => $receiptDate,
                    "status" => $status,
                    "received_by" => auth()->id(),
                    "terms" => $terms,
                    "memos" => $memos,
                    "sub_total_amount" => $subTotalAmount,
                    "tax_amount" => $taxAmount,
                    "grand_total_amount" => $grandTotalAmount,
                    "supplier_delivery_note_number" => $supplierDeliveryNoteNumber,
                    "delivery_note_number" => $deliveryNoteNumber,
                    "carrier_name" => $carrierName,
                    "vehicle_number" => $vehicleNumber,
                    "created_by" => auth()->id()
                ];

                // Create new GRV
                $grvId = $this->grvModel->insert($grvData, true);
            }

            // Delete existing items if updating
            if (!empty($requestData["id"])) {
                $this->grvItemModel->where("grv_id", $grvId)->delete();
            }

            // Handle item rows
            if (!empty($requestData["itemdescription"])) {
                // Get all item data arrays
                $itemIds = $this->request->getPost("itemid");
                $itemCodes = $this->request->getPost("itemcode");
                $itemDescriptions = $this->request->getPost("itemdescription");
                $itemQuantities = $this->request->getPost("itemquantity");
                $receivedQuantities = $this->request->getPost(
                    "receivedquantity"
                );
                $itemUnitPrices = $this->request->getPost("itemunitprice");
                $itemLineTotals = $this->request->getPost("itemlinetotal");
                $itemUnitOfMeasures = $this->request->getPost(
                    "itemunitofmeasure"
                );
                $itemTaxRates = $this->request->getPost("itemtaxrate");
                $lineTaxAmounts = $this->request->getPost("linetaxamount");
                $warehouseLocations = $this->request->getPost(
                    "warehouselocation"
                );
                $poItemIds = $this->request->getPost("poitemid") ?? [];

                // If arrays are not indexed sequentially, re-index them
                $itemDescriptions = array_values($itemDescriptions);
                $itemIds = array_values($itemIds);
                $itemCodes = array_values($itemCodes);
                $itemQuantities = array_values($itemQuantities);
                $receivedQuantities = array_values($receivedQuantities);
                $itemUnitPrices = array_values($itemUnitPrices);
                $itemLineTotals = array_values($itemLineTotals);
                $itemUnitOfMeasures = array_values($itemUnitOfMeasures);
                $itemTaxRates = array_values($itemTaxRates);
                $lineTaxAmounts = array_values($lineTaxAmounts);
                $warehouseLocations = array_values($warehouseLocations);
                $poItemIds = array_values($poItemIds);

                foreach ($itemDescriptions as $index => $description) {
                    $receivedQty = floatval($receivedQuantities[$index] ?? 0);

                    // Skip items with zero quantity
                    if ($receivedQty <= 0) {
                        continue;
                    }

                    $lineAmount = floatval($itemLineTotals[$index] ?? 0);
                    $unitPrice = floatval($itemUnitPrices[$index] ?? 0);
                    $orderedQty = floatval($itemQuantities[$index] ?? 0);
                    $taxRate = floatval($itemTaxRates[$index] ?? 0);
                    $lineTaxAmount = floatval($lineTaxAmounts[$index] ?? 0);

                    // For now, accepted_quantity = received_quantity (quality inspection comes later)
                    $acceptedQty = $receivedQty;
                    $rejectedQty = 0;
                    $qualityStatus = "pending";

                    // Prepare item data with sequential indexes
                    $itemData = [
                        "grv_id" => $grvId,
                        "item_type" => "finished_good",
                        "item_id" => $itemIds[$index] ?? 0,
                        "item_code" => $itemCodes[$index] ?? "",
                        "item_description" => $description,
                        "quantity_ordered" => $orderedQty,
                        "quantity_received" => $receivedQty,
                        "quantity_accepted" => $acceptedQty,
                        "quantity_rejected" => $rejectedQty,
                        "unit_price" => $unitPrice,
                        "unit_of_measure" => $itemUnitOfMeasures[$index] ?? "",
                        "line_total" => $lineAmount,
                        "tax_rate" => $taxRate,
                        "line_tax_amount" => $lineTaxAmount,
                        "warehouse_location_id" =>
                            $warehouseLocations[$index] ?? 0,
                        "quality_status" => $qualityStatus
                    ];

                    // Add po_item_id if available
                    if (
                        isset($poItemIds[$index]) &&
                        !empty($poItemIds[$index])
                    ) {
                        $itemData["po_item_id"] = $poItemIds[$index];
                    }

                    $this->grvItemModel->insert($itemData);
                }
            }

            // Commit transaction
            if ($db->transStatus() === false) {
                throw new \RuntimeException("Transaction failed.");
            }

            $db->transCommit();

            session()->setFlashdata(
                "primary",
                lang("Bonfire.resourceSaved", [
                    lang("Purchasing.goodsReceivingVoucher")
                ])
            );

            return $this->response
                ->setHeader("HX-Redirect", $this->adminLink . "edit/" . $hashId)
                ->setStatusCode(200);
        } catch (\Exception $e) {
            $db->transRollback();

            // Log the error
            log_message("error", "GRV Save Error: " . $e->getMessage());
            log_message("error", "Trace: " . $e->getTraceAsString());

            return $this->response
                ->setBody(
                    alert("danger", "Error saving GRV: " . $e->getMessage())
                )
                ->setStatusCode(500);
        }
    }

    /**
     * Prepares a Goods Receiving Voucher (GRV) from a Purchase Order (PO).
     *
     * @param int $poId The ID of the Purchase Order to convert.
     * @return \CodeIgniter\HTTP\Response
     */
    public function showGrvConvertModal($poId)
    {
        // 1. Get the PO Header
        $po = $this->poModel->find($poId);

        if (!$po || $po->approval_status !== "approved") {
            return redirect()
                ->back()
                ->with("error", "Only approved POs can be converted.");
        }

        // 2. Get the items belonging to this PO
        // We calculate (Ordered - Already Received) to show the 'Balance'
        $items = $this->poItemModel
            ->where("purchase_order_id", $poId)
            ->findAll();
        $supplier = $this->supplierModel->getSupplierById($po->supplier_id);
        $view =
            $this->viewPrefix . "goods_receiving/modals/convert_to_grv_modal";

        // Get the latest order reference number
        $lastReferenceNumber = $this->grvModel->getLatestReferenceNumber();

        // Extract the number part from the reference number
        $referenceNumber = $this->grvModel->generateNextReferenceNumber(
            $lastReferenceNumber
        );

        $data = [
            "title" => "Convert PO to GRV: " . $po->reference_number,
            "po" => $po,
            "items" => $items,
            "supplier" => $supplier,
            "referenceNumber" => $referenceNumber, // Auto-generate a temp number
            "today" => $this->today
        ];

        return $this->render($view, $data);
    }

    /**
     * Processes and approves a Goods Received Voucher (GRV), updating stock balances and ledger.
     *
     * @param int $grvId The ID of the GRN to approve.
     * @return \CodeIgniter\HTTP\Response
     */

    public function approveGRV($grnId)
    {
        $grn = $this->grnModel->find($grnId);
        $items = $this->grnItemModel->getItemsForGRN($grnId);

        $inventoryService = new \App\Modules\InventoryTransactions\Services\InventoryTransactionService();
        $result = $inventoryService->processGoodsReceipt(
            $grnId,
            $items,
            "GRV-" . $grn->reference_number
        );

        if ($result["success"]) {
            $this->grnModel->update($grnId, ["status" => "approved"]);
            return redirect()->back()->with("success", $result["message"]);
        }

        return redirect()->back()->with("error", $result["message"]);
    }

    /**
     * Processes and approves a Goods Received Voucher (GRV), updating stock balances and ledger.
     *
     * @param int $grvId The ID of the GRN to approve.
     * @return \CodeIgniter\HTTP\Response
     */
    public function approveGRVOLD(int $grvId)
    {
        // Enable detailed error reporting for debugging
        error_reporting(E_ALL);
        ini_set("display_errors", 1);

        // Log the start of the approval process
        log_message("info", "====== GRV APPROVAL PROCESS STARTED ======");
        log_message("info", "Attempting to approve GRV ID: {$grvId}");

        $db = \Config\Database::connect();
        $db->transStart(); // Start transaction

        try {
            // Log database connection status
            log_message("debug", "Database connection established");

            $grv = $this->grvModel->find($grvId);

            if (!$grv) {
                log_message("error", "GRV not found with ID: {$grvId}");
                throw new \Exception("GRV with ID {$grvId} not found.");
            }

            // Log GRV details
            log_message(
                "info",
                "GRV found - ID: {$grv->id}, Reference: {$grv->reference_number}, Status: {$grv->status}"
            );

            // Check status
            if ($grv->status !== "draft") {
                log_message(
                    "error",
                    "Invalid GRV status. Expected 'received', got '{$grv->status}'"
                );
                throw new \Exception(
                    "GRV# {$grv->reference_number} is not valid or not in 'received' status. Current status: {$grv->status}"
                );
            }

            // Get GRV items
            log_message("info", "Fetching items for GRV ID: {$grvId}");
            $grvItems = $this->grvModel->getGRVItems($grvId);

            // Log items count
            $itemCount = is_array($grvItems) ? count($grvItems) : 0;
            log_message("info", "Found {$itemCount} items in GRV");

            if (empty($grvItems)) {
                log_message("error", "No items found for GRV ID: {$grvId}");
                throw new \Exception(
                    "GRV# {$grv->reference_number} has no items."
                );
            }

            // Process each item
            foreach ($grvItems as $index => $item) {
                log_message(
                    "info",
                    "Processing item " . ($index + 1) . " of {$itemCount}"
                );

                // Log item details
                $itemId = isset($item->item_id)
                    ? $item->item_id
                    : (isset($item["item_id"])
                        ? $item["item_id"]
                        : null);
                $locationId = isset($item->warehouse_location_id)
                    ? $item->warehouse_location_id
                    : (isset($item["warehouse_location_id"])
                        ? $item["warehouse_location_id"]
                        : null);
                $quantity = isset($item->quantity_received)
                    ? (float) $item->quantity_received
                    : (isset($item["quantity_received"])
                        ? (float) $item["quantity_received"]
                        : 0);

                log_message(
                    "debug",
                    "Item details - ID: {$itemId}, Location: {$locationId}, Quantity: {$quantity}"
                );

                // Validate item data
                if (!$itemId) {
                    log_message("error", "Missing item_id in GRV item", [
                        "item" => $item
                    ]);
                    throw new \Exception("Invalid item data: missing item_id");
                }

                if (!$locationId) {
                    log_message(
                        "error",
                        "Missing warehouse_location_id in GRV item",
                        ["item" => $item]
                    );
                    throw new \Exception(
                        "Invalid item data: missing warehouse_location_id for item {$itemId}"
                    );
                }

                if ($quantity <= 0) {
                    log_message(
                        "error",
                        "Invalid quantity for item {$itemId}: {$quantity}"
                    );
                    throw new \Exception(
                        "Invalid quantity (<= 0) for item {$itemId} in GRN."
                    );
                }

                // 1. Add stock to the specific location
                log_message(
                    "info",
                    "Adding stock to location - Item: {$itemId}, Location: {$locationId}, Quantity: {$quantity}"
                );

                // Check if method exists
                if (!method_exists($this->itemModel, "addStockToLocation")) {
                    log_message(
                        "error",
                        "Method addStockToLocation not found in itemModel"
                    );
                    throw new \Exception(
                        "System error: Stock update method not available"
                    );
                }

                $stockAdded = $this->itemModel->addStockToLocation(
                    $itemId,
                    $locationId,
                    $quantity
                );

                if (!$stockAdded) {
                    log_message(
                        "error",
                        "Failed to add stock - Item: {$itemId}, Location: {$locationId}, Quantity: {$quantity}"
                    );

                    // Try to get more details about the failure
                    if (method_exists($this->itemModel, "errors")) {
                        $errors = $this->itemModel->errors();
                        log_message(
                            "error",
                            "Model errors: " . json_encode($errors)
                        );
                    }

                    throw new \Exception(
                        "Failed to update stock balance for item {$itemId} at location {$locationId}."
                    );
                }

                log_message("info", "Successfully added stock to location");

                // 2. Update the master total stock (positive delta)
                log_message("info", "====== TOTAL STOCK UPDATE DEBUG ======");
                log_message(
                    "info",
                    "Updating total stock for item {$itemId} with quantity {$quantity}"
                );

                // Check if method exists
                if (!method_exists($this->itemModel, "updateTotalStock")) {
                    log_message(
                        "error",
                        "Method updateTotalStock not found in itemModel"
                    );
                    throw new \Exception(
                        "System error: Total stock update method not available"
                    );
                }

                // Get current stock value before update
                try {
                    $currentItem = $this->itemModel->find($itemId);
                    if ($currentItem) {
                        // Check which stock field exists in the item object
                        if (property_exists($currentItem, "current_quantity")) {
                            log_message(
                                "info",
                                "Current current_quantity before update: " .
                                    $currentItem->current_quantity
                            );
                        } else {
                            log_message(
                                "warning",
                                "Could not find stock field in item object"
                            );
                            log_message(
                                "debug",
                                "Item properties: " .
                                    json_encode(
                                        array_keys((array) $currentItem)
                                    )
                            );
                        }
                    }
                } catch (\Exception $e) {
                    log_message(
                        "warning",
                        "Could not fetch current item data: " . $e->getMessage()
                    );
                }

                // Call the updated method
                $totalUpdated = $this->itemModel->updateTotalStock(
                    $itemId,
                    $quantity
                );

                if (!$totalUpdated) {
                    log_message(
                        "error",
                        "Failed to update total stock for item {$itemId}"
                    );

                    // Get model errors
                    if (method_exists($this->itemModel, "errors")) {
                        $errors = $this->itemModel->errors();
                        log_message(
                            "error",
                            "Model errors: " . json_encode($errors)
                        );
                    }

                    throw new \Exception(
                        "Failed to update total stock for item {$itemId}. Check logs for details."
                    );
                }

                // Verify the update
                try {
                    $updatedItem = $this->itemModel->find($itemId);
                    if ($updatedItem) {
                        if (property_exists($updatedItem, "current_quantity")) {
                            log_message(
                                "info",
                                "New current_quantity after update: " .
                                    $updatedItem->current_quantity
                            );
                        }
                    }
                } catch (\Exception $e) {
                    log_message(
                        "warning",
                        "Could not verify update: " . $e->getMessage()
                    );
                }

                log_message(
                    "info",
                    "Successfully updated total stock for item {$itemId}"
                );
                log_message(
                    "info",
                    "====== TOTAL STOCK UPDATE DEBUG END ======"
                );

                // 3. Create the ledger entry (Audit trail)
                log_message("info", "Creating ledger entry for item {$itemId}");

                $ledgerData = [
                    "item_id" => $itemId,
                    "warehouse_location_id" => $locationId,
                    "movement_type" => "receipt",
                    "quantity" => $quantity,
                    "source_document" => $grv->reference_number,
                    "reference_id" => $grvId,
                    "created_at" => $this->now
                ];

                // Check if ledger model exists and has insert method
                if (
                    isset($this->itemLedgerModel) &&
                    method_exists($this->itemLedgerModel, "insert")
                ) {
                    $ledgerResult = $this->itemLedgerModel->insert($ledgerData);

                    if (!$ledgerResult) {
                        log_message(
                            "warning",
                            "Failed to create ledger entry for item {$itemId}"
                        );

                        if (method_exists($this->itemLedgerModel, "errors")) {
                            $errors = $this->itemLedgerModel->errors();
                            log_message(
                                "warning",
                                "Ledger model errors: " . json_encode($errors)
                            );
                        }
                    } else {
                        log_message(
                            "info",
                            "Successfully created ledger entry"
                        );
                    }
                } else {
                    log_message(
                        "warning",
                        "Ledger model not available or insert method missing"
                    );
                }
            }

            // 4. Update the GRV header status
            log_message(
                "info",
                "Updating GRV status to 'approved' for ID: {$grvId}"
            );

            $updateResult = $this->grvModel->update($grvId, [
                "status" => "approved"
            ]);

            if (!$updateResult) {
                log_message("error", "Failed to update GRV status");

                if (method_exists($this->grvModel, "errors")) {
                    $errors = $this->grvModel->errors();
                    log_message(
                        "error",
                        "GRV Model errors: " . json_encode($errors)
                    );
                }

                throw new \Exception(
                    "Failed to update GRV status to approved."
                );
            }

            log_message("info", "Successfully updated GRV status");

            // Commit transaction
            log_message("info", "Committing database transaction");
            $db->transComplete();

            if ($db->transStatus() === false) {
                $error = $db->error();
                log_message(
                    "error",
                    "Transaction failed: " . json_encode($error)
                );
                throw new \Exception(
                    "Database transaction failed during GRV approval. Error: " .
                        ($error["message"] ?? "Unknown error")
                );
            }

            log_message(
                "info",
                "GRV approval completed successfully. GRV #: {$grv->reference_number}"
            );
            log_message(
                "info",
                "====== GRV APPROVAL PROCESS COMPLETED SUCCESSFULLY ======"
            );

            return $this->response->setStatusCode(200)->setJSON([
                "status" => "success",
                "message" => "GRV # {$grv->reference_number} successfully approved and stock updated.",
                "redirect" => "{$grv->reference_number}"
            ]);
        } catch (\Throwable $e) {
            $db->transRollback(); // Rollback on any failure

            // Log detailed error information
            log_message("error", "====== GRV APPROVAL FAILED ======");
            log_message("error", "Error Message: " . $e->getMessage());
            log_message("error", "Error Code: " . $e->getCode());
            log_message("error", "File: " . $e->getFile());
            log_message("error", "Line: " . $e->getLine());
            log_message("error", "Trace: " . $e->getTraceAsString());

            // Log any pending database errors
            if ($db->error()) {
                log_message("error", "DB Error: " . json_encode($db->error()));
            }

            log_message("error", "====== GRV APPROVAL FAILED END ======");

            return $this->response->setStatusCode(500)->setJSON([
                "status" => "error",
                "message" => "GRV Approval Failed: " . $e->getMessage()
            ]);
        }
    }

    /**
     * Save GRV
     */
    public function saveGRV()
    {
        $db = \Config\Database::connect();

        // Get data from the form
        $poId = $this->request->getPost("po_id");
        $itemsReceived = $this->request->getPost("items"); // This is an array from the view

        $db->transStart();

        // 1. Create the GRV Header
        $grvData = [
            "grv_number" => "GRV-" . time(),
            "po_id" => $poId,
            "supplier_id" => $this->request->getPost("supplier_id"),
            "date_received" => date("Y-m-d H:i:s"),
            "received_by" => session()->get("user_id")
        ];
        $this->grvModel->insert($grvData);
        $grvId = $this->grvModel->insertID();

        $isFullyReceived = true;

        // 2. Process each item
        foreach ($itemsReceived as $poItemId => $data) {
            $qtyReceived = $data["qty_received"];

            if ($qtyReceived > 0) {
                // Save GRV Item Detail
                $this->grvItemModel->insert([
                    "grv_id" => $grvId,
                    "item_id" => $data["item_id"],
                    "qty_received" => $qtyReceived,
                    "unit_price" => $data["unit_price"]
                ]);

                // 3. Update Inventory (Increase Stock)
                $this->itemModel
                    ->where("id", $data["item_id"])
                    ->set(
                        "current_stock",
                        "current_stock + $qtyReceived",
                        false
                    )
                    ->set("last_purchase_price", $data["unit_price"])
                    ->update();

                // 4. Update PO Item "Received" quantity
                $this->poItemModel
                    ->where("id", $poItemId)
                    ->set(
                        "quantity_received",
                        "quantity_received + $qtyReceived",
                        false
                    )
                    ->update();
            }

            // Check if we still owe items on this PO
            $poItem = $this->poItemModel->find($poItemId);
            if ($poItem->quantity_received < $poItem->quantity_ordered) {
                $isFullyReceived = false;
            }
        }

        // 5. Update PO Status
        $newStatus = $isFullyReceived ? "closed" : "partial";
        $this->poModel->update($poId, ["status" => $newStatus]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()
                ->back()
                ->with("error", "Something went wrong during saving.");
        }

        return redirect()
            ->to("/grv")
            ->with("success", "GRV saved and inventory updated.");
    }

    /**
     * Create GRV from PO
     * POST /goods-receiving/create-from-po
     */
    public function createFromPO()
    {
        if (!auth()->user()->can("goodsreceiving.create")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $db = \Config\Database::connect();
        try {
            $poId = $this->request->getPost("purchase_order_id");
            $data = $this->request->getPost();
            $authId = auth()->id();

            // Call Model
            $result = $this->grvModel->createGRVFromPO($poId, $data, $authId);

            session()->setFlashdata(
                "primary",
                "PO successfully converted to GRV Draft."
            );

            return $this->response
                ->setHeader(
                    "HX-Redirect",
                    url_to("grv-show", $result["hash_id"])
                )
                ->setStatusCode(200);
        } catch (\Exception $e) {
            log_message("error", "GRV creation failed: " . $e->getMessage());

            return $this->response->setJSON([
                "success" => false,
                "message" => $e->getMessage()
            ]);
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
    public function generateReferenceNumber($type = "goods_receiving")
    {
        $db = \Config\Database::connect();
        $currentYear = date("Y");
        $invoiceNumber = "";

        $db->transStart();

        // Check if an entry exists for the type and year
        $query = $db
            ->table("purchasing_number_tracker")
            ->where(["type" => $type, "year" => $currentYear])
            ->get();

        if ($query->getNumRows() > 0) {
            // Increment the last number
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;

            // Update the last number
            $db->table("purchasing_number_tracker")
                ->where(["type" => $type, "year" => $currentYear])
                ->update(["last_number" => $newNumber]);
        } else {
            // Create an entry for the new type and year
            $newNumber = 1;
            $db->table("purchasing_number_tracker")->insert([
                "type" => $type,
                "year" => $currentYear,
                "last_number" => $newNumber
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException("Failed to generate reference number.");
        }

        // Format the reference number (e.g., "PR-2024-0001" or "PO-2024-0001")
        $prefix = $type === "goods_receiving" ? "GRV" : "PO";
        $invoiceNumber = sprintf(
            "%s-%d-%04d",
            $prefix,
            $currentYear,
            $newNumber
        );

        return $invoiceNumber;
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
            $searchTerm = $this->request->getGet("term");

            // Search suppliers matching the term
            $suppliers = $this->supplierModel->searchSuppliers($searchTerm);                

            // Prepare response data
            $data = [];
            foreach ($suppliers as $supplier) {
                
                if (!is_object($supplier) || !isset($supplier->id)) {
                    continue;
                }

                $data[] = [
                    "id" => $supplier->id,
                    "value" => strtoupper(strtolower($supplier->name)),
                    "title" =>
                        strtoupper(strtolower($supplier->name)) .
                        " " .
                        $supplier->phone,
                    "tin" => $supplier->tin,
                    "phone" => $supplier->phone
                ];
            }

            // Check if any items were found (matching itemSearch format)
            if (empty($data)) {
                $data[] = [
                    //"id" => '',
                    "value" =>
                        "No suppliers found matching your search criteria.",
                    "data" => [] // Empty data array
                ];
                return $this->response->setJSON($data);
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
            $searchTerm = $this->request->getGet("term"); // Get the search term from the request

            // Search items matching the input term in code, title, description, or stocking_unit_measurement
            //$items = $this->itemModel->searchForAutocomplete($searchTerm);
            $items = $this->itemModel->searchItems($searchTerm);

            // Prepare the response data for the frontend autocomplete
            $data = [];
            foreach ($items as $i) {
                // Construct a friendly item label (could be used for display later)
                $itemValue = strtoupper(strtolower($i->title));
                $itemValueNew = $i->code . " - " . $itemValue;

                $data[] = [
                    "id" => $i->id,
                    "value" => $itemValueNew,
                    "title" => $itemValue,
                    "code" => $i->code,
                    "unit_of_measure" => $i->stocking_unit_measurement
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
            $searchTerm = $this->request->getGet("searchTerm");

            // Search suppliers matching the term
            $items = $this->itemModel->getItemByCode($searchTerm);

            // Prepare response data
            $data = [];
            foreach ($items as $item) {
                $itemCode = $item->code;
                $itemName = strtoupper($item->title);
                $unitOfMeasure = strtoupper($item->stocking_unit_measurement);

                $data[] = [
                    "id" => $item->id,
                    "value" => $itemName,
                    "title" => $itemName,
                    "itemid" => $item->id,
                    "itemcode" => $itemCode,
                    "itemdescription" => $itemName,
                    "itemunitofmeasure" => $unitOfMeasure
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
            return redirect()->back()->with("error", "Batch not found.");
        }

        // Fetch all stock ledger entries for this batch, ordered by time
        $ledgerEntries = $this->stockLedgerModel
            ->where("batch_id", $batchId)
            ->orderBy("created_at", "ASC")
            ->findAll();

        $data = [
            "batch" => $batch,
            "ledgerEntries" => $ledgerEntries
        ];

        return $this->render($this->viewPrefix . "stock_ledger_view", $data);
    }

    /**
     * Fetches Goods Receiving Vouchers data for DataTables.
     * Returns JSON data. getPurchaseOrdersTableData
     */
    public function getGoodsReceivingVouchersBySupplierIdTableData(
        int $supplierId = 0
    ) {
        $request = service("request");

        // Collect filters from DataTables or custom form
        $filters = [
            "start_date" => $request->getGet("start_date"),
            "end_date" => $request->getGet("end_date"),
            "approval_status" => $request->getGet("approval_status"),
            "supplier_name" => $request->getGet("supplier_name"),
            "item_search" => $request->getGet("item_search")
        ];

        $grvRecords = $this->grvModel->getGRVsBySupplierIdByFilters(
            $filters,
            $supplierId
        );

        $dataSet = [];
        foreach ($grvRecords as $record) {
            $id = $record->id;

            $hashId = $record->hash_id;
            $createdById = esc($record->created_by);
            $user = $this->userModel->find($createdById);
            $totalAmount = 0;

            // Calculate the grand total
            $grandTotal = $this->grvModel->getGrandTotalAmount($id);

            if ($createdById > 0) {
                $createdByFullName = $user->first_name . " " . $user->last_name;
                $createdByFullName = standardize_name($createdByFullName);
            } else {
                $createdByFullName = "Undefined";
            }

            $ordersTotalQuantity = $this->poItemModel->getTotalQuantityByOrderId(
                $id
            );

            $supplierNameLink =
                "<a href='" .
                url_to("grv-show", $hashId) .
                "'>" .
                esc(mb_strtoupper($record->supp_name)) .
                "</a>";

            $referenceNumberLink =
                "<a href='" .
                url_to("grv-show", $hashId) .
                "'>" .
                esc($record->reference_number) .
                "</a>";

            // 'draft','received','checked','approved','cancelled'
            $statusClass = "badge rounded-pill ";
            switch ($record->status) {
                case "draft":
                    $statusClass .= "bg-secondary";
                    break;

                case "received":
                    $statusClass .= "bg-primary";
                    break;

                case "checked":
                    $statusClass .= "bg-info";
                    break;

                case "approved":
                    $statusClass .= "bg-success";
                    break;

                case "cancelled":
                    $statusClass .= "bg-danger";
                    break;

                default:
                    $statusClass .= "bg-secondary";
            }

            // Show link
            if (auth()->user()->can("goodsreceiving.view")) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to("grv-show", $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = null;
            }

            // Edit link
            if (
                (auth()->user()->can("goodsreceiving.edit") &&
                    $record->status === "draft") ||
                $record->status === "received"
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to("grv-edit", $hashId) .
                    "'>" .
                    lang("Bonfire.edit") .
                    "</a></li>";
            } else {
                $editLink = null;
            }

            // Print link
            if (auth()->user()->can("goodsreceiving.view")) {
                $printLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' target='_new' href='" .
                    url_to("grv-print", $hashId) .
                    "'>" .
                    lang("Purchasing.print") .
                    "</a></li>";
            } else {
                $printLink = null;
            }

            $buttons =
                "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
                $showLink .
                $editLink .
                $printLink .
                "</ul></div>";

            $approvalStatus =
                '<span class="' .
                $statusClass .
                '"> ' .
                esc(ucfirst($record->status)) .
                "</span>";

            $dataSet[] = [
                $referenceNumberLink,
                esc($record->po_number),
                esc($record->receipt_date),
                esc(number_format($grandTotal, 2)),
                $createdByFullName,
                $approvalStatus,
                $buttons
            ];
        }

        return $this->response->setJSON(["data" => $dataSet]);
    }
}
