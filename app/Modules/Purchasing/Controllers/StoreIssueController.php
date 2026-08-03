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
use App\Modules\Purchasing\Models\StoreIssueModel;
use App\Modules\Purchasing\Models\StoreIssueItemModel;
use App\Modules\Purchasing\Models\StockLedgerModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Purchasing\Models\StoreRequisitionModel;
use App\Modules\Inventory\Models\WarehouseLocationModel;
use App\Modules\Clients\Models\ClientModel;
use App\Modules\Company\Models\CompanyModel;
use App\Modules\Vehicles\Models\VehiclesModel;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;

use Config\Services;
use App\Modules\Purchasing\Entities\StoreIssue;

/**
 * Handles the logic for Store Issue Vouchers (SIV), including approval.
 */
class StoreIssueController extends AdminController
{
    protected $sivModel;
    protected $sivItemModel;
    protected $itemModel;
    protected $departmentModel;
    protected $productionOrderModel;
    protected $wlModel;
    protected $vehicleModel;
    protected $rawMaterialLedgerModel;
    protected $clientModel;
    protected $userModel;
    protected $srModel;
    protected $companyModel;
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

        $this->sivModel = new StoreIssueModel();
        $this->sivItemModel = new StoreIssueItemModel();
        $this->itemModel = new ItemModel();

        $this->departmentModel = new DepartmentsModel();
        $this->userModel = new UserModel();
        $this->srModel = new StoreRequisitionModel();
        $this->wlModel = new WarehouseLocationModel();
        $this->vehicleModel = new VehiclesModel();
        $this->clientModel = new ClientModel();
        $this->companyModel = new CompanyModel();
        $this->now = date("Y-m-d H:i:s");
        $this->today = date("Y-m-d");

        /** user code below */
        $this->adminLink = site_url(ADMIN_AREA . "/purchasing/store-issues/");
        $this->backLink = site_url(ADMIN_AREA . "/purchasing/store-issues");

        $this->commonData = [
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink,
            "now" => Time::now()->toDateTimeString(),
            "today" => Time::now()->toDateString()
        ];        
    }

    /**
     * Display list of store issue vouchers
     */
    public function list()
    {
        // Check permission
        if (!auth()->user()->can("storeissuevouchers.list")) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    "You do not have permission to view Store Issues."
                );
        }

        // Get statistics - ALWAYS calculated from items, not from stored grand_total
        $stats = $this->getStatistics();

        // Optional: Check for inconsistencies (can be displayed as a warning)
        $validation = $this->validateStoredTotals();
        if ($validation["has_inconsistencies"]) {
            // Only show fix link if there are actual inconsistencies to fix
            $fixLink = "";
            if ($validation["count"] > 0) {
                $fixLink =
                    " <a href='" .
                    site_url(
                        ADMIN_AREA . "/purchasing/store-issues/fix-totals"
                    ) .
                    "' class='alert-link'>Click here to fix</a>";
            }
            session()->setFlashdata(
                "warning",
                "Warning: {$validation["count"]} SIV(s) have inconsistent totals." .
                    $fixLink
            );
        }

        // Get departments and customers for filters
        $departments = $this->sivModel->getDistinctDepartments();
        $customers = $this->sivModel->getDistinctCustomers();
        $issueReasons = $this->sivModel->getDistinctIssueReasons();
        $recentActivities = $this->getRecentActivities();
        $statusCounts = $this->getStatusCounts();

        $view = $this->viewPrefix . "store_issue_vouchers/list";
        $data = [
            "today" => date("Y-m-d"),
            "stats" => $stats,
            "departments" => $departments,
            "customers" => $customers,
            "issueReasons" => $issueReasons,
            "recentActivities" => $recentActivities,
            "statusCounts" => $statusCounts,
            "hasInconsistencies" => $validation["has_inconsistencies"],
            "inconsistencyCount" => $validation["count"],
            "adminLink" => $this->adminLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Get comprehensive statistics with transaction type breakdown
     * Now uses dedicated calculation methods from StoreIssueItemModel
     */
    private function getStatistics(): array
    {
        // Use the dedicated method from StoreIssueItemModel
        // This always calculates from actual items, not from stored grand_total
        return $this->sivItemModel->getCalculatedStatistics();
    }

    /**
     * Alternative: Get statistics with validation against stored grand_total
     * This can help identify data inconsistencies
     */
    private function getStatisticsWithValidation(): array
    {
        $stats = $this->sivItemModel->getCalculatedStatistics();

        // Add validation info
        $stats["validation"] = $this->validateStoredTotals();

        return $stats;
    }

    /**
     * Validate if stored grand_total matches calculated totals
     */
    private function validateStoredTotals(): array
    {
        // Get all SIVs with their stored grand_total and total_quantity
        $allSIVs = $this->sivModel
            ->select("id, reference_number, grand_total, total_quantity")
            ->where("deleted_at", null)
            ->findAll();

        $sivIds = array_column($allSIVs, "id");

        // Get calculated totals
        $calculatedTotals = $this->sivItemModel->calculateTotalAmountBySIV(
            $sivIds
        );
        $calculatedQuantities = $this->sivItemModel->getTotalQuantityForMultiple(
            $sivIds
        );

        $inconsistencies = [];
        foreach ($allSIVs as $siv) {
            $calculatedAmount = $calculatedTotals[$siv->id] ?? 0;
            $calculatedQuantity = $calculatedQuantities[$siv->id] ?? 0;

            $storedAmount =
                $siv->grand_total !== null ? (float) $siv->grand_total : 0;
            $storedQuantity =
                $siv->total_quantity !== null
                    ? (float) $siv->total_quantity
                    : 0;

            $amountMismatch = abs($calculatedAmount - $storedAmount) > 0.01;
            $quantityMismatch =
                abs($calculatedQuantity - $storedQuantity) > 0.01;

            if ($amountMismatch || $quantityMismatch) {
                $inconsistencies[] = [
                    "id" => $siv->id,
                    "reference" => $siv->reference_number,
                    "calculated" => $calculatedAmount, // Simplified key
                    "stored" => $storedAmount, // Simplified key
                    "calculated_qty" => $calculatedQuantity,
                    "stored_qty" => $storedQuantity,
                    "amount_difference" => $calculatedAmount - $storedAmount,
                    "quantity_difference" =>
                        $calculatedQuantity - $storedQuantity
                ];
            }
        }

        return [
            "has_inconsistencies" => !empty($inconsistencies),
            "count" => count($inconsistencies),
            "details" => $inconsistencies
        ];
    }

    /**
     * Fix inconsistent totals for all SIVs
     */
    public function fixInconsistentTotals()
    {
        if (!auth()->user()->can("storeissuevouchers.edit")) {
            return redirect()
                ->back()
                ->with("error", "You do not have permission to fix totals.");
        }

        $validation = $this->validateStoredTotals();

        if (!$validation["has_inconsistencies"]) {
            return redirect()
                ->back()
                ->with(
                    "success",
                    "All totals are consistent. No fixes needed."
                );
        }

        $fixed = 0;
        $failed = 0;

        foreach ($validation["details"] as $inconsistency) {
            // Skip if both calculated and stored totals are 0 (no data to update)
            if (
                $inconsistency["calculated"] == 0 &&
                $inconsistency["stored"] == 0
            ) {
                log_message(
                    "debug",
                    "Skipping SIV {$inconsistency["id"]} - no items and stored total is already 0"
                );
                continue;
            }

            if (
                $this->sivItemModel->updateSIVTotals(
                    $inconsistency["id"],
                    $this->sivModel
                )
            ) {
                $fixed++;
            } else {
                $failed++;
                log_message(
                    "error",
                    "Failed to fix totals for SIV {$inconsistency["id"]}"
                );
            }
        }

        $message = "Fixed {$fixed} out of {$validation["count"]} inconsistent SIVs.";
        if ($failed > 0) {
            $message .= " Failed to fix {$failed} SIVs.";
        }

        return redirect()->back()->with("success", $message);
    }

    /**
     * Get recent activities (last 5 SIVs)
     */
    private function getRecentActivities()
    {
        return $this->sivModel
            ->select(
                "store_issues.*, u.first_name, u.last_name, d.title as dept_name, c.title as customer_name"
            )
            ->join("users as u", "u.id = store_issues.issued_by", "left")
            ->join(
                "departments as d",
                "d.id = store_issues.department_id",
                "left"
            )
            ->join("clients as c", "c.id = store_issues.customer_id", "left")
            ->orderBy("store_issues.created_at", "DESC")
            ->limit(5)
            ->find();
    }

    /**
     * Get status counts for dashboard
     */
    private function getStatusCounts()
    {
        $statuses = ["draft", "pending", "approved", "cancelled"];
        $counts = [];

        foreach ($statuses as $status) {
            $counts[$status] = [
                "total" => $this->sivModel
                    ->where("status", $status)
                    ->countAllResults(),
                "internal" => $this->sivModel
                    ->where("status", $status)
                    ->where("transaction_type", "internal")
                    ->countAllResults(),
                "external" => $this->sivModel
                    ->where("status", $status)
                    ->where("transaction_type", "external")
                    ->countAllResults()
            ];
        }

        return $counts;
    }

    /**
     * Fetches Store Issue Vouchers data for DataTables.
     * Returns JSON data.
     */
    public function getStoreIssueVouchersTableData()
    {
        $request = service("request");

        // Collect filters from DataTables or custom form
        $filters = [
            "start_date" => $request->getGet("start_date"),
            "end_date" => $request->getGet("end_date"),
            "approval_status" => $request->getGet("approval_status"),
            "transaction_type" => $request->getGet("transaction_type"),
            "dept_name" => $request->getGet("dept_name"),
            "department_id" => $request->getGet("department_id"),
            "customer_id" => $request->getGet("customer_id"),
            "issue_reason" => $request->getGet("issue_reason"),
            "item_search" => $request->getGet("item_search"),
            "reference_number" => $request->getGet("reference_number")
        ];

        $sivRecords = $this->sivModel->getSIVsByFilters($filters);

        $dataSet = [];
        foreach ($sivRecords as $record) {
            $hashId = $record->hash_id;

            // Determine who it was issued to (Internal vs External)
            $issuedTo = "";
            if ($record->transaction_type == "internal") {
                $issuedTo = esc($record->dept_name ?: "N/A");
            } else {
                $issuedTo = esc($record->customer_name ?: "N/A");
            }

            $referenceNumber = "SIV-" . esc($record->reference_number);

            $referenceNumberLink =
                "<a href='" .
                url_to("store-issue-voucher-show", $hashId) .
                "'>" .
                $referenceNumber .
                "</a>";

            // Transaction type badge
            $typeBadge = "";
            if ($record->transaction_type == "internal") {
                $typeBadge =
                    '<span class="badge bg-primary rounded-pill">Internal</span>';
            } else {
                $typeBadge =
                    '<span class="badge bg-warning rounded-pill">External</span>';
            }

            // Issue reason badge
            $reasonBadge = $this->getIssueReasonBadge($record->issue_reason);

            // Show link
            $showLink = "";
            if (auth()->user()->can("storeissuevouchers.view")) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to("store-issue-voucher-show", $hashId) .
                    "'><i class='fas fa-eye me-2'></i>Show</a></li>";
            }

            // Edit link
            $editLink = "";
            if (
                auth()->user()->can("storeissuevouchers.edit") &&
                $record->status == "draft"
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li>
                    <li><a class='dropdown-item' href='" .
                    url_to("store-issue-voucher-edit", $hashId) .
                    "'><i class='fas fa-edit me-2'></i>" .
                    lang("Bonfire.edit") .
                    "</a></li>";
            }

            $printLink = "";
            if (auth()->user()->can("storeissuevouchers.view")) {
                $printLink =
                    "<li><hr class='dropdown-divider'></li>
                    <li><a class='dropdown-item' target='_new' href='" .
                    url_to("store-issue-voucher-print", $hashId) .
                    "'><i class='fas fa-eye me-2'></i>Print</a></li>";
            }

            $buttons = "<div class='dropdown'>
                        <button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button>
                        <ul class='dropdown-menu'>
                            {$showLink}
                            {$editLink}
                            {$printLink}
                        </ul>
                    </div>";

            $actionButtons = $this->buildCompactActionButtons($record);

            $dataSet[] = [
                $referenceNumberLink,
                esc($record->issue_date),
                $typeBadge,
                $this->buildIssueToLink($record),
                number_format($record->grand_total_amount ?? 0, 2),
                getApprovalBadge($record->status),
                $actionButtons
            ];
        }

        return $this->response->setJSON(["data" => $dataSet]);
    }

    /**
     * Build compact action buttons (dropdown style)
     */
    private function buildCompactActionButtons($record)
    {
        $hashId = $record->hash_id;
        $id = $record->id;
        $referenceNumber = esc($record->reference_number);
        $status = $record->status;

        $menuItems = [];

        // Quick View (Always show if can view)
        if (auth()->user()->can("storeissuevouchers.view")) {
            $menuItems[] =
                '
                <li>
                    <button class="dropdown-item quick-view-btn" 
                            data-voucher-id="' .
                $id .
                '"
                            data-voucher-ref="' .
                $referenceNumber .
                '">
                        <i class="fas fa-eye me-2"></i> Quick view
                    </button>
                </li>';
        }

        // Dispatch (Only for pending status)
        if (
            auth()->user()->can("storeissuevouchers.edit") &&
            in_array($status, ["pending", "draft"])
        ) {
            $menuItems[] =
                '
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <button class="dropdown-item dispatch-transfer-btn" 
                            data-voucher-id="' .
                $id .
                '"
                            data-voucher-ref="' .
                $referenceNumber .
                '">
                        <i class="fas fa-truck me-2"></i> Approval Issue
                    </button>
                </li>';
        }

        // View Full Page (Always show if can view)
        if (auth()->user()->can("storeissuevouchers.view")) {
            $menuItems[] =
                '
                <li>
                    <hr class="dropdown-divider">
                </li>                
                <li>
                    <a class="dropdown-item" href="' .
                url_to("store-issue-voucher-show", $hashId) .
                '">
                        <i class="fas fa-external-link-alt me-2"></i> Show
                    </a>
                </li>';
        }

        // Edit (Only for pending or draft status)
        if (
            auth()->user()->can("storeissuevouchers.edit") &&
            in_array($status, ["pending", "draft"])
        ) {
            $menuItems[] =
                '
                <li>
                    <hr class="dropdown-divider">
                </li>                 
                <li>
                    <a class="dropdown-item" href="' .
                url_to("store-issue-voucher-edit", $hashId) .
                '">
                        <i class="fas fa-edit me-2"></i> Edit
                    </a>
                </li>';
        }

        // Print option (Optional - for completed/dispatched transfers)
        if (
            auth()->user()->can("storeissuevouchers.view") &&
            in_array($status, ["approved"])
        ) {
            $menuItems[] =
                '
                <li>
                    <hr class="dropdown-divider">
                </li>             
                <li>
                    <button class="dropdown-item print-voucher-btn" 
                            data-hash-id="' .
                $hashId .
                '">
                        <i class="fas fa-print me-2"></i> Print SIV
                    </button>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>             
                <li>
                    <button class="dropdown-item print-gate-pass-voucher-btn" 
                            data-hash-id="' .
                $hashId .
                '">
                        <i class="fas fa-print me-2"></i> Print Gate Pass
                    </button>
                </li>



                ';
        }

        // If no menu items, return empty
        if (empty($menuItems)) {
            return '<span class="text-muted">-</span>';
        }

        // Build the dropdown button with dynamic icon based on status
        //$buttonIcon = '<i class="fas fa-ellipsis-v"></i>';
        $buttonIcon = null;
        $buttonClass = "btn btn-sm btn-default rounded-pill";

        // Add special styling for pending transfers that need action
        if ($status === "pending") {
            $buttonClass = "btn btn-sm btn-default rounded-pill";
            $buttonIcon = null;
        }

        return '
            <div class="dropdown">
                <button class="' .
            $buttonClass .
            ' dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    ' .
            $buttonIcon .
            '
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    ' .
            implode("", $menuItems) .
            '
                </ul>
            </div>';
    }

    /**
     * Helper method to get Issue to data
     */
    private function buildIssueToLink($record): string
    {
        $isInternal = ($record->transaction_type ?? '') === 'internal';
        
        if ($isInternal) {
            $issuedTo = esc(mb_strtoupper($record->dept_name ?? "N/A"));
            $phone = '';
            $tin = '';
        } else {
            $issuedTo = esc($record->customer_name ?? "N/A");
            $phone = !empty($record->customer_phone) ? "Phone: " . esc($record->customer_phone) : "";
            $tin = !empty($record->customer_tin) ? "TIN: " . esc($record->customer_tin) : "";
        }
        
        return sprintf(
            '<div class="fw-medium">%s</div><div class="small text-muted">%s%s%s</div>',
            $issuedTo,
            $phone,
            !empty($phone) && !empty($tin) ? '<br>' : '',
            $tin
        );
    }

    /**
     * Helper method to get issue reason badge
     */
    private function getIssueReasonBadge($reason)
    {
        $badges = [
            "production" =>
                '<span class="badge bg-secondary">Production</span>',
            "repair" => '<span class="badge bg-warning">Repair</span>',
            "sales" => '<span class="badge bg-success">Sales</span>',
            "sample" => '<span class="badge bg-info">Sample</span>',
            "damaged" => '<span class="badge bg-danger">Damaged</span>',
            "return_to_vendor" =>
                '<span class="badge bg-dark">Return to Vendor</span>',
            "internal_transfer" =>
                '<span class="badge bg-primary">Internal Transfer</span>'
        ];

        return $badges[$reason] ??
            '<span class="badge bg-secondary">' . ucfirst($reason) . "</span>";
    }

    /**
     * Display the form to create a new SIV.
     */
    public function create()
    {
        // For now, we will assume you have a way to select a work order.
        // We will pass an empty object for a new form.
        if (!auth()->user()->can("storeissuevouchers.create")) {
            return redirect()
                ->to($this->adminLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $userId = auth()->id();
        $voucher = new StoreIssue();

        $requestor = $this->userModel->find($userId);

        $lastReferenceNumber = $this->sivModel->getLatestReferenceNumber();

        // Extract the number part from the reference number
        $referenceNumber = $this->sivModel->generateNextReferenceNumber(
            $lastReferenceNumber
        );

        //$approvedSRs = $this->srModel->getApprovedSRs();
        $approvedSRs = [];

        $departments = $this->departmentModel->getActiveDepartments();
        $locations = $this->wlModel->getLocations();
        $vehicles = $this->vehicleModel->getAllVehicles();        
        $currentUser = $this->userModel->find($userId);

        $view = $this->viewPrefix . "store_issue_vouchers/form";
        $data = [
            "voucher" => $voucher,
            "requestor" => $requestor,
            "departments" => $departments,
            "requisitionNumber" => $referenceNumber,
            "currentUser" => $currentUser,
            "approvedSRs" => $approvedSRs,
            "locations" => $locations,
            "vehicles" => $vehicles,
            "now" => $this->now,
            "today" => $this->today,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the Edit form for a single SIV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(string $hashId)
    {
        if (!auth()->user()->can("storeissuevouchers.edit")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $userId = auth()->id();

        $voucher = $this->sivModel->getVoucherDetailsByHash($hashId);

        if ($voucher === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Purchasing.storeIssueVoucher")
                    ])
                );
        }

        $items = $this->sivItemModel->getItemsForSIV($voucher->id);

        // Assigned HashId
        if (!empty($voucher->reference_number)) {
            $referenceNumber = $voucher->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->sivModel->getLatestReferenceNumber();

            // Extract the number part from the reference number
            $referenceNumber = $this->sivModel->generateNextReferenceNumber(
                $lastReferenceNumber
            );
        }

        $departments = $this->departmentModel->getActiveDepartments();
        $locations = $this->wlModel->getLocations();
        $vehicles = $this->vehicleModel->getAllVehicles();

        $view = $this->viewPrefix . "store_issue_vouchers/form";

        $data = [
            "voucher" => $voucher,
            "requisitionNumber" => $referenceNumber,
            "items" => $items,
            "departments" => $departments,
            "locations" => $locations,
            "vehicles" => $vehicles,
            "now" => $this->now,
            "today" => $this->today,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the Show form for a single SIV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show(string $hashId)
    {
        if (!auth()->user()->can("storeissuevouchers.view")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $userId = auth()->id();

        $voucher = $this->sivModel->getVoucherDetailsByHash($hashId);

        if ($voucher === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Purchasing.storeIssueVoucher")
                    ])
                );
        }

        $items = $this->sivItemModel->getItemsForSIV($voucher->id);

        // Assigned HashId
        if (!empty($voucher->reference_number)) {
            $referenceNumber = $voucher->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->sivModel->getLatestReferenceNumber();

            // Extract the number part from the reference number
            $referenceNumber = $this->sivModel->generateNextReferenceNumber(
                $lastReferenceNumber
            );
        }

        $company = $this->companyModel->first();

        $view = $this->viewPrefix . "store_issue_vouchers/show";

        $data = [
            "voucher" => $voucher,
            "items" => $items,
            "company" => $company,
            "now" => $this->now,
            "today" => $this->today,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Quick view voucher details in modal (HTMX)
     */
    public function quickView($id)
    {
        if (!auth()->user()->can("storeissuevouchers.view")) {
            return $this->response->setBody(
                '<div class="alert alert-danger">Not authorized</div>'
            );
        }

        $voucher = $this->sivModel->getVoucherDetailsById($id);

        if (!$voucher) {
            return $this->response->setBody(
                '<div class="alert alert-danger">voucher not found</div>'
            );
        }

        // Get items
        $items = $this->sivItemModel->getItemsForSIV($voucher->id);

        $view = $this->viewPrefix . "store_issue_vouchers/quick_view_modal";
        $data = [
            "voucher" => $voucher,
            "items" => $items,
            "adminLink" => $this->adminLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Handles the HTMX request to add a new item row to the form.
     */
    public function addItemRow(): string
    {
        $index = (int) ($this->request->getPost("next_item_index") ?? 0);
        // Use the current index for this row
        $currentIndex = $index;

        // Calculate the next index
        $nextIndex = $index + 1;

        // Fetch warehouse locations for dropdown
        $locations = $this->wlModel->getLocations();
        $vehicles = $this->vehicleModel->getAllVehicles();

        $view = $this->viewPrefix . "store_issue_vouchers/_item_row";
        $data = [
            "index" => $currentIndex,
            "nextIndex" => $nextIndex,
            "locations" => $locations,
            "vehicles" => $vehicles
        ];

        // Render the item row
        $row = $this->render($view, $data);

        // Send an "out of band" swap for hidden field (updates outside target)
        $hidden =
            '<input type="hidden" id="next_item_index" name="next_item_index" value="' .
            $nextIndex .
            '" hx-swap-oob="true">';

        return $row . $hidden;
    }

    /**
     * Handles the saving of a new SIV and its items.
     */
    public function save()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $type = "store_issues";
        $validation = \Config\Services::validation();

        $voucherId = $this->request->getPost("id");
        $hashId = $this->request->getPost("hash_id");
        $referenceNumber = $this->request->getPost("reference_number");

        $currentUrl = $this->adminLink . ($hashId ?: "new");

        if (!auth()->user()->can("storeissuevouchers.edit")) {
            return redirect()
                ->to($currentUrl)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $voucher =
            $voucherId !== null
                ? $this->sivModel->find($voucherId)
                : new StoreIssue();

        /** @phpstan-ignore-next-line */
        if ($voucher === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Purchasing.storeIssueVoucher")
                    ])
                );
        }

        // Set hash_id for new records
        if (empty($voucher->hash_id) && empty($voucherId)) {
            $voucher->hash_id = $this->sivModel->generateUniqueHashId();
        }

        // Validate the incoming data first
        $validationRules = [
            "transaction_type" => [
                "label" => "Issue type",
                "rules" => "required|in_list[internal,external]"
            ],
            "department_id" => [
                "label" => "Department ID",
                "rules" => "permit_empty|integer|greater_than[0]"
            ],
            "customer_id" => [
                "label" => "Customer ID",
                "rules" => "permit_empty|integer|greater_than[0]"
            ],
            "work_order_id" => [
                "label" => "Work order ID",
                "rules" => "permit_empty|integer"
            ],
            "issue_date" => [
                "label" => "Issue date",
                "rules" => "required|valid_date"
            ],
            "reference_number" => [
                "label" => "SIV number",
                "rules" => "required"
            ],
            "sales_invoice_number" => [
                "label" => "Sales Invoice number (FS#)",
                "rules" => "permit_empty|required"
            ],
            "itemid.*" => [
                "label" => "Item ID",
                "rules" => "required|integer"
            ],
            "itemcode.*" => [
                "label" => "Item code",
                "rules" => "required|string"
            ],
            "itemdescription.*" => [
                "label" => "Item description",
                "rules" => "required|string"
            ],
            "vehicleid.*" => [
                "label" => "Vehicle",
                "rules" => "permit_empty|integer|greater_than[0]"
            ],            
            "itemunitofmeasure.*" => [
                "label" => "Unit of Measurement",
                "rules" => "required|string"
            ],
            "itemquantity.*" => [
                "label" => "Quantity",
                "rules" => "required|numeric|greater_than[0]"
            ],
            "warehouselocation.*" => [
                "label" => "Warehouse",
                "rules" => "required|integer|greater_than[0]"
            ]
        ];

        // Add conditional validation rules
        $transactionType = $this->request->getPost("transaction_type");

        if ($transactionType === "internal") {
            $validationRules["department_id"]["rules"] = "required|integer";
            // Remove customer_id requirement for internal
            $validationRules["customer_id"]["rules"] = "permit_empty|integer";
            $validationRules["sales_invoice_number"]["rules"] =
                "permit_empty|string";
        } elseif ($transactionType === "external") {
            $validationRules["customer_id"]["rules"] = "required|integer";
            $validationRules["sales_invoice_number"]["rules"] =
                "required|string";
            // Remove department_id requirement for external
            $validationRules["department_id"]["rules"] = "permit_empty|integer";
        }

        if (!$this->validate($validationRules)) {
            $db->transRollback();
            $errors = $validation->getErrors();

            foreach ($errors as $field => $message) {
                echo alert("danger", "$field: $message");
            }
            exit();
        }

        try {
            $requestData = $this->request->getPost();

            if (!empty($voucherId)) {
                // UPDATE existing voucher
                $postData = $this->request->getPost();

                $updateData = [
                    "id" => $voucherId,
                    "hash_id" => $hashId,
                    "reference_number" => $postData["reference_number"],
                    "sales_invoice_number" => $postData["sales_invoice_number"],
                    "transaction_type" => $postData["transaction_type"],
                    "issue_date" => $postData["issue_date"],

                    "store_requisition_id" => !empty(
                        $postData["store_requisition_id"]
                    )
                        ? $postData["store_requisition_id"]
                        : null,
                    "financial_document_id" => !empty(
                        $postData["financial_document_id"]
                    )
                        ? $postData["financial_document_id"]
                        : null,

                    "department_id" => !empty($postData["department_id"])
                        ? $postData["department_id"]
                        : null,
                    "work_order_id" => !empty($postData["work_order_id"])
                        ? $postData["work_order_id"]
                        : null,
                    "customer_id" => !empty($postData["customer_id"])
                        ? $postData["customer_id"]
                        : null,
                    "project_id" => !empty($postData["project_id"])
                        ? $postData["project_id"]
                        : null,
                    "cost_center_id" => !empty($postData["cost_center_id"])
                        ? $postData["cost_center_id"]
                        : null,
                    "delivery_note_number" => !empty(
                        $postData["delivery_note_number"]
                    )
                        ? $postData["delivery_note_number"]
                        : null,
                    "shipping_address" => !empty($postData["shipping_address"])
                        ? $postData["shipping_address"]
                        : null,
                    "shipping_method" => !empty($postData["shipping_method"])
                        ? $postData["shipping_method"]
                        : null,
                    "tracking_number" => !empty($postData["tracking_number"])
                        ? $postData["tracking_number"]
                        : null,
                    "notes" => !empty($postData["notes"])
                        ? $postData["notes"]
                        : null,
                    "updated_at" => date("Y-m-d H:i:s")
                ];

                if (!empty($voucher->issued_by)) {
                    $updateData["issued_by"] = $voucher->issued_by;
                } elseif (!empty($postData["issued_by"])) {
                    $updateData["issued_by"] = $postData["issued_by"];
                }

                if (!$this->sivModel->save($updateData)) {
                    $db->transRollback();
                    return Services::response()->setStatusCode(500)->setBody(
                        view(
                            $this->viewPrefix .
                                "store_issue_vouchers/_form_errors",
                            [
                                "errors" => $this->sivModel->errors()
                            ]
                        )
                    );
                }

                $voucherId = $voucher->id;
            } else {
                // CREATE new voucher
                $hashId = $this->sivModel->generateUniqueHashId();

                $lastReferenceNumber = $this->sivModel->getLatestReferenceNumber();
                $referenceNumber = $this->sivModel->generateNextReferenceNumber(
                    $lastReferenceNumber
                );

                $status = "draft";

                $voucherData = [
                    "hash_id" => $hashId,
                    "reference_number" => $referenceNumber,
                    "sales_invoice_number" => $this->request->getPost(
                        "sales_invoice_number"
                    ),
                    "transaction_type" => $this->request->getPost(
                        "transaction_type"
                    ),
                    "issue_date" => $this->request->getPost("issue_date"),
                    "issued_by" => auth()->id(),
                    "customer_id" => $this->request->getPost("customer_id"),
                    "department_id" => $this->request->getPost("department_id"),
                    "work_order_id" => $this->request->getPost("work_order_id"),
                    "delivery_note_number" => $this->request->getPost(
                        "delivery_note_number"
                    ),
                    "shipping_address" => $this->request->getPost(
                        "shipping_address"
                    ),
                    "shipping_method" => $this->request->getPost(
                        "shipping_method"
                    ),
                    "tracking_number" => $this->request->getPost(
                        "tracking_number"
                    ),
                    "financial_document_id" => null,
                    "issue_reason" => "sales",
                    "notes" => $this->request->getPost("notes"),
                    "status" => $status,
                    "created_at" => date("Y-m-d H:i:s"),
                    "updated_at" => date("Y-m-d H:i:s")
                ];

                $voucherId = $this->sivModel->insert($voucherData, true);
            }

            if (!$voucherId) {
                $db->transRollback();
                return Services::response()->setStatusCode(500)->setBody(
                    view(
                        $this->viewPrefix . "store_issue_vouchers/_form_errors",
                        [
                            "errors" => ["Failed to save main SIV record."]
                        ]
                    )
                );
            }

            // Delete existing items (this will trigger afterDelete event)
            // But we're in a transaction, so it's fine
            $this->sivItemModel->deleteItemsBySIVId($voucherId);

            // Loop through and save all the issued items
            $itemIds = $this->request->getPost("itemid");

            if (!empty($itemIds) && is_array($itemIds)) {

                $itemCode = $this->request->getPost("itemcode");
                $itemDescription = $this->request->getPost("itemdescription");
                $vehicleId = $this->request->getPost("vehicleid");
                $itemQuantity = $this->request->getPost("itemquantity");
                $itemUnitCost = $this->request->getPost("unitcost");
                $itemUnitOfMeasure = $this->request->getPost(
                    "itemunitofmeasure"
                );
                $warehouseLocation = $this->request->getPost(
                    "warehouselocation"
                );

                foreach ($itemIds as $key => $itemId) {
                    if (empty($itemId) || empty($itemQuantity[$key])) {
                        continue;
                    }

                    // Handle vehicle_id explicitly
                    $vehicleIdValue = null;
                    if (isset($vehicleId[$key]) && $vehicleId[$key] !== '' && $vehicleId[$key] !== null) {
                        $vehicleIdValue = (int)$vehicleId[$key];
                    }                    

                    $quantity = floatval($itemQuantity[$key]);
                    $unitCost = floatval($itemUnitCost[$key] ?? 0);
                    $totalCost = $quantity * $unitCost;

                    $itemData = [
                        "siv_id" => $voucherId,
                        "item_id" => $itemId,
                        "item_code" => $itemCode[$key] ?? "",
                        "item_description" => $itemDescription[$key] ?? "",
                        "vehicle_id" => $vehicleIdValue,
                        "quantity_issued" => $quantity,
                        "unit_cost" => $unitCost,
                        "unit_price" => $unitCost,
                        "total_cost" => $totalCost,
                        "unit_of_measure" => $itemUnitOfMeasure[$key] ?? "PCS",                        
                        "warehouse_location_id" =>
                            $warehouseLocation[$key] ?? null,                            
                        "created_at" => date("Y-m-d H:i:s"),
                        "updated_at" => date("Y-m-d H:i:s")
                    ];

                    if (!$this->sivItemModel->insert($itemData)) {
                        $db->transRollback();
                        return Services::response()
                            ->setStatusCode(500)
                            ->setBody(
                                view(
                                    $this->viewPrefix .
                                        "store_issue_vouchers/_form_errors",
                                    [
                                        "errors" => $this->sivItemModel->errors()
                                    ]
                                )
                            );
                    }
                }
            }

            // DO NOT manually call updateSIVTotals here
            // The afterInsert events will handle it automatically
            // Just commit the transaction
            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    "Transaction failed after committing."
                );
            }

            session()->setFlashdata(
                "primary",
                lang("Bonfire.resourceSaved", [
                    lang("Purchasing.storeIssueVoucher")
                ])
            );

            $savedVoucher = $this->sivModel->find($voucherId);
            $redirectHashId = $savedVoucher ? $savedVoucher->hash_id : $hashId;

            return $this->response
                ->setHeader(
                    "HX-Redirect",
                    $this->adminLink . "edit/" . $redirectHashId
                )
                ->setStatusCode(200);
        } catch (\Exception $e) {
            $db->transRollback();
            log_message("error", "SIV Save Error: " . $e->getMessage());
            echo alert("danger", "Error saving SIV: " . $e->getMessage());
            exit();
        }
    }

    /**
     * Display the Print form for a single SIV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function print(string $hashId)
    {
        if (!auth()->user()->can("storeissuevouchers.print")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $userId = auth()->id();

        $voucher = $this->sivModel->getVoucherDetailsByHash($hashId);

        if ($voucher === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Purchasing.storeIssueVoucher")
                    ])
                );
        }

        if ($voucher->status !== "approved") {
            return redirect()
                ->back()
                ->with(
                    "error",
                    "Error: Printing denied. The Store Issue Voucher requires approval before it can be printed."
                );
        }

        $items = $this->sivItemModel->getItemsForSIV($voucher->id);

        // Assigned HashId
        if (!empty($voucher->reference_number)) {
            $referenceNumber = $voucher->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->sivModel->getLatestReferenceNumber();

            // Extract the number part from the reference number
            $referenceNumber = $this->sivModel->generateNextReferenceNumber(
                $lastReferenceNumber
            );
        }

        $company = $this->companyModel->first();
        $view = $this->viewPrefix . "store_issue_vouchers/print";

        $data = [
            "voucher" => $voucher,
            "items" => $items,
            "company" => $company,
            "now" => $this->now,
            "today" => $this->today,
            "adminLink" => $this->adminLink
        ];

        return $this->render($view, $data);
    }


    /**
     * Display the Print form for a single SIV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function printGatePass(string $hashId)
    {
        if (!auth()->user()->can("storeissuevouchers.print")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $userId = auth()->id();

        $voucher = $this->sivModel->getVoucherDetailsByHash($hashId);

        if ($voucher === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Purchasing.storeIssueVoucher")
                    ])
                );
        }

        if ($voucher->status !== "approved") {
            return redirect()
                ->back()
                ->with(
                    "error",
                    "Error: Printing denied. The Store Issue Voucher requires approval before it can be printed."
                );
        }

        $items = $this->sivItemModel->getItemsForSIV($voucher->id);

        // Assigned HashId
        if (!empty($voucher->reference_number)) {
            $referenceNumber = $voucher->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->sivModel->getLatestReferenceNumber();

            // Extract the number part from the reference number
            $referenceNumber = $this->sivModel->generateNextReferenceNumber(
                $lastReferenceNumber
            );
        }

        $company = $this->companyModel->first();
        $view = $this->viewPrefix . "store_issue_vouchers/print_gate_pass";

        $data = [
            "voucher" => $voucher,
            "items" => $items,
            "company" => $company,
            "now" => $this->now,
            "today" => $this->today,
            "adminLink" => $this->adminLink
        ];

        return $this->render($view, $data);
    }



    /**
     * Updates the status of a Store Issue Voucher.
     */
    public function updateStatus(int $sivId): \CodeIgniter\HTTP\RedirectResponse
    {
        $postData = $this->request->getPost();
        $newStatus = $postData["status"] ?? "";
        $hashId = $postData["hash_id"] ?? "";

        // Ensure a valid status transition
        $currentStatus = $this->sivModel->find($sivId)->status;
        $isValidTransition = false;

        // Define valid transitions
        $validTransitions = [
            "draft" => ["submitted", "cancelled"],
            "submitted" => ["approved", "cancelled"],
            "approved" => ["issued", "cancelled"]
        ];

        if (
            isset($validTransitions[$currentStatus]) &&
            in_array($newStatus, $validTransitions[$currentStatus])
        ) {
            $isValidTransition = true;
        }

        if (!$isValidTransition) {
            return redirect()
                ->back()
                ->with("error", "Invalid status transition.");
        }

        $this->sivModel->update($sivId, ["status" => $newStatus]);

        /*return redirect()->to(site_url($this->adminLink . '/' . $sivId))
         ->with('message', 'Store Issue Voucher status updated successfully.');*/

        // Set a flash message for the next page
        session()->setFlashdata("primary", lang("Purchasing.statusUpdated"));

        // Tell HTMX to redirect to the list page
        return $this->response
            ->setHeader("HX-Redirect", $this->adminLink . "show/" . $hashId)
            ->setStatusCode(200);
    }

    /**
     * Get dispatch modal content
     */
    public function approvalModal($voucherId)
    {
        $view = $this->viewPrefix . "store_issue_vouchers/approval_modal";
        $voucher = $this->sivModel->getVoucherDetailsById($voucherId);

        $data = [
            "voucherId" => $voucherId,
            "voucher" => $voucher,
            "adminLink" => $this->adminLink
        ];
        return $this->render($view, $data);
    }

    /**
     * Get dispatch content (HTMX - loads after modal opens)
     */
    public function getApprovalContent($voucherId)
    {
        if (!auth()->user()->can("storeissuevouchers.edit")) {
            return $this->response->setJSON(["error" => "Not authorized"]);
        }

        // Get transfer details
        $voucher = $this->sivModel->getVoucherDetailsById($voucherId);

        if (!$voucher) {
            return $this->response->setBody(
                '<div class="alert alert-danger">Store Issue Voucher not found.</div>'
            );
        }

        // Get items with stock availability
        $items = $this->sivItemModel->getItemsForSIV($voucherId);

        // Get current stock for each item
        $inventoryService = new \App\Modules\InventoryTransactions\Services\InventoryTransactionService();
        foreach ($items as $item) {
            $item->current_stock = $inventoryService->getCurrentStock(
                $item->item_id
            );
            $item->stock_sufficient =
                $item->current_stock >= $item->quantity_issued;
        }

        $view = $this->viewPrefix . "store_issue_vouchers/_approval_content";
        $data = [
            "voucher" => $voucher,
            "items" => $items,
            "adminLink" => $this->adminLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Process the approval via HTMX
     */
    public function processApproval()
    {
        $voucherId = $this->request->getPost("voucher_id");
        $approvalRemarks = $this->request->getPost("approval_remarks");

        if (!$voucherId) {
            return $this->response->setJSON([
                "success" => false,
                "message" => "Invalid request. Voucher ID is required."
            ]);
        }

        // Fetch the current voucher record to check its status
        $voucher = $this->sivModel->find($voucherId);
        if (!$voucher) {
            return $this->response->setJSON([
                "success" => false,
                "message" => "Store Issue Voucher not found."
            ]);
        }

        // --- STEP 1: If current status is DRAFT (Store Keeper Submitting) ---
        if ($voucher->status === "draft") {
            if (!auth()->user()->can("storeissuevouchers.submit")) {
                return $this->response->setJSON([
                    "success" => false,
                    "message" =>
                        "You are not authorized to submit this SIV for approval."
                ]);
            }

            // Move status from Draft to Pending
            $this->sivModel->update($voucherId, [
                "status" => "pending",
                "notes" =>
                    ($voucher->notes ?? "") .
                    "\n\nSubmission Remarks: " .
                    $approvalRemarks
            ]);

            return view(
                $this->viewPrefix . "store_issue_vouchers/_approval_success",
                [
                    "message" =>
                        "Voucher successfully submitted and is now pending approval."
                ]
            );

            // Set flashdata for the next request
            session()->setFlashdata(
                "primary",
                "Voucher successfully submitted and is now pending approval."
            );

            return $this->response
                ->setHeader(
                    "HX-Redirect",
                    $this->adminLink . "show/" . $voucher->hash_id
                )
                ->setStatusCode(200);
        }

        // --- STEP 2: If current status is PENDING (Manager Approving) ---
        if ($voucher->status === "pending") {
            if (!auth()->user()->can("storeissuevouchers.approve")) {
                return alert(
                    "danger",
                    "You are not authorized to approve this SIV."
                );
                exit();
            }

            // Proceed with your original stock transaction deduction logic
            $inventoryService = new \App\Modules\InventoryTransactions\Services\InventoryTransactionService();
            $result = $inventoryService->processInventoryDeduction($voucherId);

            if ($result["success"]) {
                // If the deduction successfully changed status to Approved/Issued, log the remarks
                $this->sivModel->update($voucherId, [
                    "notes" =>
                        ($this->sivModel->find($voucherId)->notes ?? "") .
                        "\n\nApproval Remarks: " .
                        $approvalRemarks
                ]);

                return alert(
                    "primary",
                    "Store Issue Voucher approved successfully. Stock has been deducted."
                );
                exit();
            }
        }

        return alert("danger", "This voucher has already been processed.");
        exit();
    }

    /**
     * Approves a DRAFT SIV, deducts raw material stock from the specified locations,
     * updates the ledger, and starts the Production Order.
     * * @param int $sivId The ID of the SIV to approve.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function approveSIV(int $sivId)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // 1. Fetch SIV details
            $siv = $this->sivModel->find($sivId);

            if (!$siv) {
                throw new \Exception("SIV with ID {$sivId} not found.");
            }

            if ($siv->status !== "draft") {
                throw new \Exception(
                    "SIV #{$sivId} cannot be approved. Current status is '{$siv->status}'."
                );
            }

            // 2. Get all required raw materials for this SIV
            // ASSUMPTION: getSIVItems now includes 'warehouse_location_id'
            $sivItems = $this->sivModel->getSIVItems($sivId);

            if (empty($sivItems)) {
                throw new \Exception("SIV #{$sivId} has no items to issue.");
            }

            // 3. Loop through items, deduct stock from specific location, and create ledger entry
            foreach ($sivItems as $item) {
                $rawMaterialId = (int) $item->item_id;
                $quantityIssued = (float) $item->quantity_issued;
                $locationId = (int) $item->warehouse_location_id;

                if ($locationId <= 0) {
                    throw new \Exception(
                        "Item ID {$rawMaterialId} is missing a valid warehouse location ID."
                    );
                }

                // --- NEW DEDUCTION LOGIC ---
                // This calls the location-aware function we defined earlier.
                $success = $this->rawMaterialModel->deductStockFromLocation(
                    $rawMaterialId,
                    $locationId,
                    $quantityIssued
                );

                if (!$success) {
                    // deductStockFromLocation handles stock check and returns false on failure.
                    throw new \Exception(
                        "Failed to deduct {$quantityIssued} units of Raw Material ID {$rawMaterialId} from Location ID {$locationId}. Check inventory balances."
                    );
                }

                // 4. Update overall stock in the master table
                // This updates the total stock column in 'raw_materials' table.
                $this->rawMaterialModel->updateTotalStock(
                    $rawMaterialId,
                    -$quantityIssued
                );

                // 5. Create Ledger Entry for Audit Trail
                $ledgerEntry = [
                    "raw_material_id" => $rawMaterialId,
                    "movement_type" => "Issue",
                    "quantity" => -$quantityIssued, // Negative quantity for deduction
                    "source_document" => "SIV-" . $sivId,
                    "reference_id" => $sivId,
                    "warehouse_location_id" => $locationId
                ];

                $this->rawMaterialLedgerModel->insert($ledgerEntry);
            }

            // 6. Update SIV status to 'issued'
            $sivData = [
                "status" => "issued",
                "issued_at" => date("Y-m-d H:i:s")
            ];
            $this->sivModel->update($sivId, $sivData);

            // 7. Commit Transaction if all steps succeeded
            $db->transCommit();

            session()->setFlashdata(
                "primary",
                "SIV #{$sivId} successfully approved and stock deducted. PO #{$poId} is now IN PROGRESS."
            );

            return $this->response
                ->setHeader(
                    "HX-Redirect",
                    $this->adminLink . "show/" . $siv->hash_id
                )
                ->setStatusCode(200);
        } catch (\Exception $e) {
            // 9. Rollback transaction if any step failed
            $db->transRollback();

            $errorMessage =
                "<div style='padding-left: 15px;'>" .
                "<h5 style='margin: 0 0 10px 0;'><i class='fas fa-exclamation-triangle'></i> SIV approval failed</h5>" .
                "<p style='margin: 0 0 10px 0;'>The store issue voucher could not be processed due to inventory constraints:</p>" .
                $e->getMessage() .
                "<p style='margin: 10px 0 0 0;'>Please adjust quantities or restock materials and try again.</p>" .
                "</div>";

            //echo alert('danger', $errorMessage);

            return $this->response->setStatusCode(500)->setJSON([
                "status" => "error",
                "message" => "SIV approval failed: " . $e->getMessage()
            ]);

            exit();
        }
    }

    /**
     * Handles customer name autocomplete for AJAX requests.
     *
     * This method is used to provide dynamic customer suggestions based on a search term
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
     * @return \CodeIgniter\HTTP\ResponseInterface JSON response containing matched customer data.
     *
     * @throws \CodeIgniter\Exceptions\PageNotFoundException If the request is not an AJAX call.
     */
    public function searchCustomer()
    {
        if ($this->request->isAJAX()) {
            $searchTerm = trim($this->request->getGet("term"));

            if (empty($searchTerm) || strlen($searchTerm) < 1) {
                return $this->response->setJSON([
                    "value" => "Please enter a search term.",
                    "data" => []
                ]);
            }

            // Search clients using the new searchClients method
            $clients = $this->clientModel->searchClients($searchTerm);

            $data = [];
            if (is_array($clients) && !empty($clients)) {
                foreach ($clients as $client) {
                    if (!is_object($client) || !isset($client->id)) {
                        continue;
                    }

                    $data[] = [
                        "id" => $client->id,
                        "value" => strtoupper($client->title ?? ""),
                        "title" => strtoupper($client->title ?? "") . " " . ($client->phone ?? ""),
                        "tin" => $client->tin ?? "",
                        "phone" => $client->phone ?? "",
                        "contact_person" => $client->contact_person ?? "",
                        "primary_email" => $client->primary_email ?? ""
                    ];
                }
            }

            if (empty($data)) {
                $data[] = [
                    "value" => "No clients found matching your search criteria.",
                    "data" => []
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

            // Search items matching the input term in code, name, description, or stocking_unit_measurement
            $items = $this->itemModel->searchItems($searchTerm);

            // Prepare the response data for the frontend autocomplete
            $data = [];

            // Check if any items were found
            if (empty($items)) {
                // Return a "no results" message
                return $this->response->setJSON([
                    "value" => "No items found matching your search criteria.",
                    "data" => [] // Empty data array
                ]);
            }

            foreach ($items as $i) {
                // Construct a friendly item label (could be used for display later)
                $itemDescription = $i->code . " | " . $i->title;
                $itemValue = strtoupper(strtolower($i->title));
                $itemValueNew =
                    $i->code . " - " . strtoupper(strtolower($i->title));

                $itemUom =
                    mb_strtoupper($i->stocking_unit_measurement) ?? "PCS";

                $data[] = [
                    "id" => $i->id,
                    "value" => $itemValueNew, // Text shown in autocomplete box
                    "title" => $itemValue,
                    "code" => $i->code,
                    "unit_of_measure" => $itemUom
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
            // Check if any items were found
            if (empty($items)) {
                // Return a "no results" message
                return $this->response->setJSON([
                    "value" => "No items found matching your search criteria.",
                    "data" => [] // Empty data array
                ]);
            }

            foreach ($items as $item) {
                $value = strtoupper(strtolower($item->title));
                $itemName = $item->title;
                $itemDescription = $item->description;
                $itemUom =
                    mb_strtoupper($item->stocking_unit_measurement) ?? "PCS";

                $weightedAverageCost = $item->weighted_average_cost;

                $data[] = [
                    "id" => $item->id,
                    "value" => $value,
                    "title" => $itemName,
                    "itemid" => $item->id,
                    "itemcode" => $item->code,
                    "itemdescription" => $itemName,
                    "itemunitofmeasure" => $itemUom,
                    "weightedaveragecost" => $weightedAverageCost
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    public function closeModal()
    {
        return $this->response->setBody("");
    }
}
