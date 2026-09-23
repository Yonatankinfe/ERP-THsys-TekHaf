<?php
namespace App\Modules\Purchasing\Controllers;

use Bonfire\Core\AdminController;
use App\Modules\Purchasing\Services\GoodsReceivingService;
use App\Modules\Purchasing\Services\GoodsReceivingPermissionService;
use App\Modules\Purchasing\Constants\GoodsReceivingStatus;
use App\Modules\Purchasing\Models\GoodsReceivingModel;
use App\Modules\Purchasing\Models\GoodsReceivingItemModel;
use App\Modules\Purchasing\Models\PurchaseOrderModel;
use App\Modules\Purchasing\Models\SupplierModel;
use App\Modules\Company\Models\CompanyModel;
use App\Modules\TaxRates\Models\TaxRatesModel;
use App\Modules\Vehicles\Models\VehiclesModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Inventory\Models\WarehouseLocationModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\I18n\Time;

class GoodsReceivingController extends AdminController
{
    private GoodsReceivingService $grvService;
    private GoodsReceivingPermissionService $permissionService;

    protected $adminLink;
    protected $backLink;
    protected $theme = "Admin";
    protected $viewPrefix = "App\Modules\Purchasing\Views\\";

    // Models for direct access (legacy support)
    private $grvModel;
    private $grvItemModel;
    private $poModel;
    private $supplierModel;
    private $userModel;
    private $companyModel;
    private $wlModel;
    private $vehicleModel;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->grvService = service("goodsReceivingService");
        $this->permissionService = service("goodsReceivingPermissionService");

        $this->adminLink = site_url(
            ADMIN_AREA . "/purchasing/goods-receiving/"
        );
        $this->backLink = site_url(ADMIN_AREA . "/purchasing/goods-receiving");

        // Load models for direct access (legacy)
        $this->grvModel = new GoodsReceivingModel();
        $this->grvItemModel = new GoodsReceivingItemModel();
        $this->poModel = new PurchaseOrderModel();
        $this->supplierModel = new SupplierModel();
        $this->userModel = new UserModel();
        $this->companyModel = new CompanyModel();
        $this->wlModel = new WarehouseLocationModel();
        $this->vehicleModel = new VehiclesModel();

        $this->commonData = [
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink,
            "now" => Time::now()->toDateTimeString(),
            "today" => Time::now()->toDateString()
        ];
    }

    /**
     * List all Goods Receiving Vouchers
     */
    public function list()
    {
        $userId = auth()->id();

        if (!$this->permissionService->canList($userId)) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $canViewAll = $this->permissionService->hasPermission(
            $userId,
            "goodsreceiving.view_all"
        );
        $statistics = $this->grvService->getGRVStatistics($userId, $canViewAll);
        $suppliers = $this->grvModel->getSuppliersForFilters();
        $vehicles = $this->grvModel->getVehiclesForFilters();

        $stats = $this->getStatistics();
        $statusCounts = $this->getStatusCounts();

        return $this->render(
            $this->viewPrefix . "goods_receiving/list",
            array_merge($this->commonData, [
                "stats" => $stats,
                "statusCounts" => $statusCounts,
                "totalCount" => $statistics["total"],
                "draftCount" => $statistics["draft"],
                "receivedCount" => $statistics["received"],
                "approvedCount" => $statistics["approved"],
                "cancelledCount" => $statistics["cancelled"],
                "suppliers" => $suppliers,
                "vehicles" => $vehicles,
                "canCreate" => $this->permissionService->canCreate($userId),
                "canEdit" => $this->permissionService->hasPermission(
                    $userId,
                    "goodsreceiving.edit"
                ),
                "canDelete" => $this->permissionService->hasPermission(
                    $userId,
                    "goodsreceiving.delete"
                ),
                "canApprove" => $this->permissionService->canApprove($userId),
                "canPrint" => $this->permissionService->canPrint($userId)
            ])
        );
    }

    /**
     * Get comprehensive statistics with transaction type breakdown
     * Now uses dedicated calculation methods from StoreIssueItemModel
     */
    private function getStatistics(): array
    {
        // Use the dedicated method from StoreIssueItemModel
        // This always calculates from actual items, not from stored grand_total
        return $this->grvItemModel->getCalculatedStatistics();
    }

    /**
     * Get status counts for dashboard
     */
    private function getStatusCounts()
    {
        $statuses = ["draft", "pending_inspection", "approved", "rejected"];
        $counts = [];

        foreach ($statuses as $status) {
            $counts[$status] = [
                "total" => $this->grvModel
                    ->where("status", $status)
                    ->countAllResults(),
                "internal" => $this->grvModel
                    ->where("status", $status)
                    ->countAllResults(),
                "external" => $this->grvModel
                    ->where("status", $status)
                    ->countAllResults()
            ];
        }

        return $counts;
    }

    

    /**
     * Get GRV table data for DataTables
     */
    public function getTableData(): ResponseInterface
    {
        $userId = auth()->id();

        if (!$this->permissionService->canList($userId)) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON(["error" => "Not authorized"]);
        }

        $filters = $this->request->getGet([
            "start_date",
            "end_date",
            "approval_status",
            "supplier_name",
            "vehicle_id",
            "reference_number",
            "item_search"
        ]);

        $records = $this->grvService->getFilteredGRVs($filters);
        $dataSet = [];

        foreach ($records as $record) {
            $grandTotal = $this->grvModel->getGrandTotalAmount($record->id);

            $user = $this->userModel->find($record->created_by);
            $creator = $user
                ? $user->first_name . " " . $user->last_name
                : "Undefined";

            $dataSet[] = [
                $this->buildReferenceLink($record),
                esc($record->receipt_date),
                $this->buildSupplierLink($record),
                esc($record->po_number ?? "N/A"),
                esc(number_format($grandTotal, 2)),
                esc($creator),
                $this->getStatusBadge($record->status),
                $this->buildActionButtons($record)
            ];
        }

        return $this->response->setJSON(["data" => $dataSet]);
    }

    /**
     * Quick view voucher details in modal (HTMX)
     */
    public function quickView(string $hashId)
    {
        $userId = auth()->id();

        if (!$this->permissionService->canView($userId, 0)) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $details = $this->grvService->getGRVDetails($hashId);
        $grv = $details["grv"];

        if (!$grv) {
            return redirect()->back()->with("error", "GRV not found.");
        }

        if (
            !$this->permissionService->canView($userId, (int) $grv->created_by)
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        return $this->render(
            $this->viewPrefix . "goods_receiving/quick_view_modal",
            array_merge($this->commonData, [
                "grv" => $grv,
                "items" => $details["items"],
                "supplier" => $details["supplier"],
                "purchaseOrder" => $details["purchaseOrder"],
                "creator" => $details["creator"],
                "grandTotal" => $details["grandTotal"],
                "canEdit" => $this->permissionService->canEdit($userId, $grv),
                "canDelete" => $this->permissionService->canDelete(
                    $userId,
                    $grv
                ),
                "canApprove" => $this->permissionService->canApprove($userId),
                "canPrint" => $this->permissionService->canPrint($userId)
            ])
        );
    }

    /**
     * Show GRV details
     */
    public function show(string $hashId)
    {
        $userId = auth()->id();

       if (!$this->permissionService->canView($userId, 0)) {

            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));                
        }

        $details = $this->grvService->getGRVDetails($hashId);
        $grv = $details["grv"];

        if (!$grv) {
            return redirect()->back()->with("error", "GRV not found.");
        }

        if (
            !$this->permissionService->canView($userId, (int) $grv->created_by)
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $company = $this->companyModel->first();

        return $this->render(
            $this->viewPrefix . "goods_receiving/show",
            array_merge($this->commonData, [
                "grv" => $grv,
                "items" => $details["items"],
                "supplier" => $details["supplier"],
                "purchaseOrder" => $details["purchaseOrder"],
                "creator" => $details["creator"],
                "grandTotal" => $details["grandTotal"],
                "company" => $company,
                "canEdit" => $this->permissionService->canEdit($userId, $grv),
                "canDelete" => $this->permissionService->canDelete(
                    $userId,
                    $grv
                ),
                "canApprove" => $this->permissionService->canApprove($userId),
                "canPrint" => $this->permissionService->canPrint($userId)
            ])
        );
    }

    /**
     * Create new GRV
     */
    public function create()
    {
        $userId = auth()->id();

        if (!$this->permissionService->canCreate($userId)) {
            return redirect()
                ->to($this->adminLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $approvedPOs = $this->poModel->getApprovedPOs();
        $locations = $this->wlModel->getLocations();
        $vehicles = $this->vehicleModel->getAllVehicles();
        $referenceNumber = $this->grvService->generateReferenceNumber(
            "goods_receiving"
        );

        return $this->renderForm(
            null,
            $approvedPOs,
            $locations,
            $vehicles,
            $referenceNumber
        );
    }

    /**
     * Edit GRV
     */
    public function edit(string $hashId)
    {
        $userId = auth()->id();

        if (
            !$this->permissionService->canEdit(
                $userId,
                (object) ["created_by" => 0, "status" => ""]
            )
        ) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $grv = $this->grvService->getGRVByHash($hashId);
        if (!$grv) {
            return redirect()->back()->with("error", "GRV not found.");
        }

        if (!$this->permissionService->canEdit($userId, $grv)) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", "Not authorized to edit this GRV.");
        }

        $details = $this->grvService->getGRVDetails($hashId);
        $approvedPOs = $this->poModel->getApprovedPOs();
        $locations = $this->wlModel->getLocations();
        $vehicles = $this->vehicleModel->getAllVehicles();

        return $this->renderForm(
            $grv,
            $approvedPOs,
            $locations,
            $vehicles,
            $grv->reference_number,
            $details["items"]
        );
    }

    /**
     * Render GRV form
     */
    private function renderForm(
        $grv,
        $approvedPOs,
        $locations,
        $vehicles,
        $referenceNumber,
        $items = []
    ) {
        $purchaseOrder = null;
        $supplier = null;
        $currentUser = $this->userModel->find(auth()->id());

        // Only fetch supplier if GRV exists and has a supplier_id
        if ($grv && $grv->id && !empty($grv->supplier_id)) {
            $supplier = $this->supplierModel->find($grv->supplier_id);

            // If supplier not found, set to null to avoid errors
            if (!$supplier) {
                $supplier = null;
            }
        }

        // Only fetch purchase order if GRV exists and has a purchase_order_id
        if ($grv && $grv->id && !empty($grv->purchase_order_id)) {
            $purchaseOrder = $this->poModel->find($grv->purchase_order_id);

            if (!$purchaseOrder) {
                $purchaseOrder = null;
            }
        }

        return $this->render(
            $this->viewPrefix . "goods_receiving/form",
            array_merge($this->commonData, [
                "grv" =>
                    $grv ??
                    new \App\Modules\Purchasing\Entities\GoodsReceiving(),
                "items" => $items,
                "approvedPOs" => $approvedPOs,
                "locations" => $locations,
                "vehicles" => $vehicles,
                "referenceNumber" => $referenceNumber,
                "purchaseOrder" => $purchaseOrder,
                "supplier" => $supplier,
                "currentUser" => $currentUser,
                "statusOptions" => GoodsReceivingStatus::getAll()
            ])
        );
    }

    /**
     * Save GRV
     */
    public function save()
    {
        $grvId = $this->request->getPost("id");
        $hashId = $this->request->getPost("hash_id");
        $currentUrl = $this->adminLink . ($hashId ? "edit/" . $hashId : "new");

        if (!auth()->user()->can("goodsreceiving.edit")) {
            return redirect()
                ->to($currentUrl)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $result = $this->grvService->validateAndSave(
            $this->request->getPost(),
            $grvId ? (int) $grvId : null
        );

        if (!$result["success"]) {
            if (!empty($result["errors"])) {
                $errorHtml = "";
                foreach ($result["errors"] as $error) {
                    $errorHtml .= alert("danger", $error);
                }
                return $this->response->setStatusCode(200)->setBody($errorHtml);
            }

            return $this->response
                ->setStatusCode(200)
                ->setBody(alert("danger", $result["message"]));
        }

        session()->setFlashdata(
            "primary",
            lang("Purchasing.labelGrvSaveSuccessfully")
        );

        return $this->response
            ->setHeader(
                "HX-Redirect",
                $this->adminLink . "edit/" . $result["hash_id"]
            )
            ->setJSON(["success" => true]);
    }

    /**
     * Approve GRV
     */
    public function approve(int $grvId): ResponseInterface
    {
        $userId = auth()->id();

        if (!$this->permissionService->canApprove($userId)) {
            return $this->response
                ->setJSON([
                    "success" => false,
                    "message" => "Not authorized to approve GRVs."
                ])
                ->setStatusCode(403);
        }

        $result = $this->grvService->approveGRV($grvId, $userId);

        if (!$result["success"]) {
            return $this->response
                ->setJSON([
                    "success" => false,
                    "message" => $result["message"]
                ])
                ->setStatusCode(400);
        }

        return $this->response
            ->setHeader("HX-Redirect", $this->adminLink)
            ->setJSON(["success" => true, "message" => $result["message"]]);
    }

    /**
     * Print GRV
     */
    public function print(string $hashId)
    {
        $userId = auth()->id();

        if (!$this->permissionService->canPrint($userId)) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $details = $this->grvService->getGRVDetails($hashId);
        $grv = $details["grv"];

        if (!$grv) {
            return redirect()->back()->with("error", "GRV not found.");
        }

        if (!GoodsReceivingStatus::isPrintable($grv->status)) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    "Only approved or received GRVs can be printed."
                );
        }

        $company = $this->companyModel->first();

        return $this->render(
            $this->viewPrefix . "goods_receiving/print",
            array_merge($this->commonData, [
                "grv" => $grv,
                "items" => $details["items"],
                "supplier" => $details["supplier"],
                "purchaseOrder" => $details["purchaseOrder"],
                "creator" => $details["creator"],
                "grandTotal" => $details["grandTotal"],
                "company" => $company
            ])
        );
    }

    /**
     * Get PO items for HTMX
     */
    public function getPOItems(): string
    {
        $poId = $this->request->getPost("purchase_order_id");

        if (!$poId) {
            return "";
        }

        $items = $this->poItemModel
            ->where("purchase_order_id", $poId)
            ->findAll();

        $locations = $this->wlModel->getLocations();

        return $this->render($this->viewPrefix . "goods_receiving/_po_items", [
            "poItems" => $items,
            "locations" => $locations
        ]);
    }

    /**
     * Add item row via HTMX
     */
    public function addItemRow(): string
    {
        $index = (int) ($this->request->getPost("next_item_index") ?? 0);
        $locations = $this->wlModel->getLocations();
        $vehicles = $this->vehicleModel->getAllVehicles();

        return $this->render($this->viewPrefix . "goods_receiving/_item_row", [
            "index" => $index,
            "locations" => $locations,
            "vehicles" => $vehicles
        ]);
    }

    /**
     * Show GRV conversion modal
     */
    public function showConvertModal(int $poId)
    {
        $po = $this->poModel->find($poId);

        if (!$po || $po->approval_status !== "approved") {
            return alert("danger", "Only approved POs can be converted.");
        }

        $items = $this->poItemModel
            ->where("purchase_order_id", $poId)
            ->findAll();

        $supplier = $this->supplierModel->find($po->supplier_id);
        $referenceNumber = $this->grvService->generateReferenceNumber(
            "goods_receiving"
        );

        return $this->render(
            $this->viewPrefix . "goods_receiving/modals/convert_to_grv_modal",
            [
                "po" => $po,
                "items" => $items,
                "supplier" => $supplier,
                "referenceNumber" => $referenceNumber,
                "today" => Time::now()->toDateString()
            ]
        );
    }

    /**
     * Create GRV from PO
     */
    public function createFromPO(): ResponseInterface
    {
        if (!auth()->user()->can("goodsreceiving.create")) {
            return $this->response
                ->setJSON([
                    "success" => false,
                    "message" => "Not authorized."
                ])
                ->setStatusCode(403);
        }

        $poId = $this->request->getPost("purchase_order_id");
        $data = $this->request->getPost();

        try {
            $result = $this->grvModel->createGRVFromPO(
                $poId,
                $data,
                auth()->id()
            );

            if ($result["success"]) {
                session()->setFlashdata(
                    "primary",
                    "PO successfully converted to GRV Draft."
                );
                return $this->response
                    ->setHeader(
                        "HX-Redirect",
                        url_to("grv-show", $result["hash_id"])
                    )
                    ->setJSON(["success" => true]);
            }
        } catch (\Exception $e) {
            log_message("error", "GRV creation failed: " . $e->getMessage());
            return $this->response->setJSON([
                "success" => false,
                "message" => $e->getMessage()
            ]);
        }
    }

    /**
     * Search supplier autocomplete
     */
    public function searchSupplier(): ResponseInterface
    {
        if (!$this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        $searchTerm = $this->request->getGet("term");
        $suppliers = $this->grvService->searchSuppliers($searchTerm);

        $data = [];
        foreach ($suppliers as $supplier) {
            $data[] = [
                "id" => $supplier->id,
                "value" => strtoupper($supplier->name),
                "title" =>
                    strtoupper($supplier->name) .
                    " " .
                    ($supplier->phone ?? ""),
                "tin" => $supplier->tin ?? "",
                "phone" => $supplier->phone ?? ""
            ];
        }

        return $this->response->setJSON($data);
    }

    /**
     * Search items autocomplete
     */
    public function searchItems(): ResponseInterface
    {
        if (!$this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        $searchTerm = $this->request->getGet("term");
        $items = $this->grvService->searchItems($searchTerm);

        $data = [];
        foreach ($items as $item) {
            $data[] = [
                "id" => $item->id,
                "value" => $item->code . " - " . $item->title,
                "code" => $item->code,
                "title" => $item->title,
                "unit_of_measure" => $item->stocking_unit_measurement ?? ""
            ];
        }

        return $this->response->setJSON($data);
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
        if (!$this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        $searchTerm = $this->request->getGet("searchTerm");
        $items = $this->grvService->getItemDetails($searchTerm);

        // Prepare response data
        $data = [];
        // Check if any items were found
        if (empty($items)) {
            // Return a "no results" message
            return $this->response->setJSON([
                "value" => "No items found matching your search criteria.",
                "data" => [] // Empty data array
            ]);
        }

        $taxRateModel = new TaxRatesModel();

        foreach ($items as $item) {
            $value = strtoupper(strtolower($item->title));
            $itemName = $item->title;
            $itemDescription = $item->description;
            $itemUom = mb_strtoupper($item->stocking_unit_measurement) ?? "PCS";

            $weightedAverageCost = $item->weighted_average_cost;

            $taxRate = null;
            $taxRateAmount = 0;

            // Retrieve the tax rate from the tax_rates table
            if (!empty($item->default_tax_rate_id)) {
                $taxRate = $taxRateModel->find($item->default_tax_rate_id);
                
            }

            if($taxRate->rate > 0) {

                $taxRateAmount = $taxRate->rate / 100;
            } else {
                $taxRateAmount = 0;
            }

            //$defaultTaxRateId = esc($item->default_tax_rate_id);

            $data[] = [
                "id" => $item->id,
                "value" => $value,
                "title" => $itemName,
                "itemid" => $item->id,
                "itemcode" => $item->code,
                "itemdescription" => $itemName,
                "itemunitofmeasure" => $itemUom,
                "weightedaveragecost" => $weightedAverageCost,
                "itemtaxrateamount" => $taxRate ? $taxRateAmount : 0
            ];
        }

        return $this->response->setJSON($data);
    }

    /**
     * Delete GRV
     */
    public function delete(int $grvId): ResponseInterface
    {
        if (!auth()->user()->can("goodsreceiving.delete")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $result = $this->grvService->deleteGRV($grvId);

        if (!$result) {
            return redirect()->back()->with("error", "Failed to delete GRV.");
        }

        return redirect()->back()->with("message", "GRV deleted successfully.");
    }

    // ==================== Helper Methods ====================

    private function buildReferenceLink($record): string
    {
        return sprintf(
            '<a href="%s" class="fw-medium text-primary">%s</a>',
            url_to("grv-show", $record->hash_id),
            "GRV-" . esc(mb_strtoupper($record->reference_number ?? "N/A"))
        );
    }

    private function buildSupplierLink($record): string
    {
        $supplierName = esc(mb_strtoupper($record->supp_name ?? "N/A"));
        $supplierName = shorten_title($supplierName, 30);
        $phone = !empty($record->supp_phone) ? esc($record->supp_phone) : "N/A";
        $tin = !empty($record->supp_tin) ? esc($record->supp_tin) : "N/A";

        return sprintf(
            '<div class="fw-medium">%s</div><div class="small text-muted">Phone: %s<br>TIN: %s</div>',
            $supplierName,
            $phone,
            $tin
        );
    }

    private function getTotalAmounts($record): string
    {
        $grandTotalAmount = esc(
            number_format($record->grand_total_amount, 2) ?? "0"
        );
        $itemCount = !empty($record->items_count)
            ? esc($record->items_count)
            : "N/A";

        return sprintf(
            '<div class="fw-medium">%s</div><div class="small text-muted">%s item</div>',
            $grandTotalAmount,
            $itemCount
        );
    }

    private function getStatusBadge(string $status): string
    {
        $badgeClass = GoodsReceivingStatus::getBadgeClass($status);
        $label = GoodsReceivingStatus::getLabel($status);

        return sprintf(
            '<span class="%s rounded-pill px-3">%s</span>',
            $badgeClass,
            esc(mb_strtoupper($label))
        );
    }

    private function buildActionButtons($record): string
    {
        $id = $record->id;
        $hashId = $record->hash_id;
        $status = $record->status;
        $referenceNumber = esc($record->reference_number);

        $userId = auth()->id();

        $actions = [];
        $canView = $this->permissionService->canView(
            $userId,
            (int) $record->created_by
        );
        $canEdit =
            $this->permissionService->canEdit($userId, $record) &&
            GoodsReceivingStatus::isEditable($status);
        $canApprove =
            $this->permissionService->canApprove($userId) &&
            GoodsReceivingStatus::canApprove($status);
        $canPrint =
            $this->permissionService->canPrint($userId) &&
            GoodsReceivingStatus::isPrintable($status);

        // Quick View (Always show if can view)
        if ($canView) {
            $actions[] =
                sprintf('<li><button class="dropdown-item quick-view-btn" data-voucher-id="%s" data-voucher-ref="%s"><i class="fas fa-eye me-2"></i> Quick view</button></li>',$hashId, $referenceNumber);
        }            

        if ($canView) {
            $actions[] = sprintf(
                '<li><hr class="dropdown-divider"></li><li><a class="dropdown-item" href="%s"><i class="fas fa-external-link-alt me-2"></i>Show</a></li>',
                url_to("grv-show", $hashId)
            );
        }

        if ($canEdit) {
            $actions[] = sprintf(
                '<li><hr class="dropdown-divider"></li><li><a class="dropdown-item" href="%s"><i class="fas fa-edit me-2"></i>Edit</a></li>',
                url_to("grv-edit", $hashId)
            );
        }


        if ($canPrint) {
            $actions[] = sprintf(
                '<li><hr class="dropdown-divider"></li><li><a class="dropdown-item" target="_blank" href="%s"><i class="fas fa-print me-2"></i>Print</a></li>',
                url_to("grv-print", $hashId)
            );
        }

        if (empty($actions)) {
            return '<span class="text-muted">-</span>';
        }

        return sprintf(
            '<div class="dropdown"><button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown"></button><ul class="dropdown-menu dropdown-menu-end">%s</ul></div>',
            implode("", $actions)
        );
    }
}
