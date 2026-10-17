<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Controllers;

use App\Modules\Company\Models\CompanyModel;
use App\Modules\Inventory\Entities\StockTransferEntity;
use App\Modules\Inventory\Models\WarehouseBinModel;
use App\Modules\Inventory\Services\StockTransferService;
use App\Modules\Inventory\Services\StockTransferPermissionService;
use App\Modules\Inventory\Constants\StockTransferStatus;

use App\Modules\Inventory\Services\WarehouseService;

use App\Modules\Items\Models\ItemModel;
use Bonfire\Users\Models\UserModel;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * Class StockTransfersController
 *
 * Thin Controller handling HTTP requests, permission checks, workflow transitions,
 * and HTMX interactions for Stock Transfers per TEKHAF Standards v3.0.
 */
class StockTransfersController extends AdminController
{
    private StockTransferService $transferService;
    private StockTransferPermissionService $permissionService;

    private WarehouseService $warehouseService;
    private ItemModel $itemModel;
    private WarehouseBinModel $binModel;
    private UserModel $userModel;

    protected $adminLink;
    protected $backLink;

    protected $theme = "Admin";
    protected $viewPrefix = 'App\Modules\Inventory\Views\stock_transfers\\';
    protected $modelPrefix = "App\Modules\Inventory\Models\\";
    
    

     public function initController(
         RequestInterface $request,
         ResponseInterface $response,
         LoggerInterface $logger,
     ): void {
         parent::initController($request, $response, $logger);

         //$this->transferService  = new StockTransferService();
         $this->transferService = service("stockTransferService");
         $this->permissionService = service("stockTransferPermissionService");

         $this->warehouseService = new WarehouseService();
         $this->itemModel        = new ItemModel();
         $this->binModel         = new WarehouseBinModel();
         $this->userModel        = new UserModel();
         
         $this->adminLink        = site_url(ADMIN_AREA . '/inventory/stock-transfers/');
         $this->backLink        = site_url(ADMIN_AREA . '/inventory/stock-transfers');
     }

    /**
     * Display the transfer vouchers list page.
     *
     * The grid itself is fetched client-side by DataTables via getTableData()
     * (GR-style), so this method only provides filter lookups and stats.
     */
    public function index(): ResponseInterface|string
    {
        if (! $this->authorize('stocktransfers.view') && ! $this->authorize('stocktransfers.list')) {
            return $this->unauthorizedResponse();
        }

        $data = [
            'itemSearch'        => trim((string) ($this->request->getGet('item_search') ?? '')),
            'status'            => trim((string) ($this->request->getGet('status') ?? '')),
            'startDate'         => trim((string) ($this->request->getGet('start_date') ?? '')),
            'endDate'           => trim((string) ($this->request->getGet('end_date') ?? '')),
            'sourceWarehouseId' => (int) ($this->request->getGet('source_warehouse_id') ?? 0),
            'targetWarehouseId' => (int) ($this->request->getGet('target_warehouse_id') ?? 0),
            'warehouses'        => $this->warehouseService->getActiveWarehousesList(),
            'adminLink'         => $this->adminLink,
            'stats'             => $this->calculateTransferStats(),
        ];

        return $this->render($this->viewPrefix . 'index', $data);
    }

    /**
     * JSON endpoint: filtered transfer rows for the DataTables grid (GR-style).
     */
    public function getTableData(): ResponseInterface
    {
        if (! $this->authorize('stocktransfers.view') && ! $this->authorize('stocktransfers.list')) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Not authorized']);
        }

        $filters = [
            'search'              => trim((string) ($this->request->getGet('item_search') ?? '')),
            'status'              => trim((string) ($this->request->getGet('status') ?? '')),
            'source_warehouse_id' => (int) ($this->request->getGet('source_warehouse_id') ?? 0),
            'target_warehouse_id' => (int) ($this->request->getGet('target_warehouse_id') ?? 0),
            'date_from'           => trim((string) ($this->request->getGet('start_date') ?? '')),
            'date_to'             => trim((string) ($this->request->getGet('end_date') ?? '')),
        ];

        $transfers = $this->transferService->getTransfersForDatatable($filters);
        $dataSet   = [];

        foreach ($transfers as $transfer) {
            $dataSet[] = [
                // DT_RowId makes DataTables render id="transfer-row-{id}" on the <tr>.
                'DT_RowId' => 'transfer-row-' . (int) $transfer->id,
                0          => $this->buildTransferNumberCell($transfer),
                1          => $this->buildDateCell($transfer),
                2          => $this->buildRouteCell($transfer),                
                3          => $this->buildRequesterCell($transfer),
                4          => $this->buildQuantityCell($transfer),
                5          => $this->buildStatusCell($transfer),
                6          => $this->buildActionButtonsCell($transfer),
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }

    /**
     * Column 1 — linked transfer number.
     */
    private function buildTransferNumberCell(StockTransferEntity $transfer): string
    {
        return '<a href="' . esc($this->adminLink . 'show/' . $transfer->hash_id)
            . '" class="font-monospace fw-bold text-primary">'
            . esc($transfer->transfer_number) . '</a>';
    }

    /**
     * Column 2 — transfer date (plain text, old st-table design).
     */
    private function buildDateCell(StockTransferEntity $transfer): string
    {
        return esc(date('Y-m-d', strtotime((string) $transfer->transfer_date)));
    }

    /**
     * Column 3 — source → target route pills (old .st-route design).
     */
    private function buildRouteCell(StockTransferEntity $transfer): string
    {
        return '<div class="st-route mb-0">'
            . '<span class="st-route__node" title="' . esc($transfer->source_warehouse_name ?? '', 'attr') . '">'
            . '<i class="fas fa-warehouse" aria-hidden="true"></i>'
            . esc($transfer->source_warehouse_name ?? '') . '</span>'
            . '<i class="fas fa-arrow-right-long st-route__arrow" aria-hidden="true"></i>'
            . '<span class="st-route__node st-route__node--to" title="' . esc($transfer->target_warehouse_name ?? '', 'attr') . '">'
            . '<i class="fas fa-location-dot" aria-hidden="true"></i>'
            . esc($transfer->target_warehouse_name ?? '') . '</span>'
            . '</div>';
    }

    /**
     * Column 4 — workflow status badge.
     */
    private function buildStatusCell(StockTransferEntity $transfer): string
    {
        return $transfer->getStatusBadge();
    }

    /**
     * Column 5 — requester (old st-table design: plain text).
     */
    private function buildRequesterCell(StockTransferEntity $transfer): string
    {
        return esc($transfer->requester_name ?? '—');
    }

    /**
     * Column 6 — requested / dispatched / received quantity summary.
     */
    private function buildQuantityCell(StockTransferEntity $transfer): string
    {
        $html = '<div class="font-monospace small"><strong>Req:</strong> '
            . number_format($transfer->getTotalRequestedQty(), 2) . '</div>';

        if ($transfer->isDispatched() || $transfer->isReceived()) {
            $html .= '<div class="text-muted font-monospace small"><strong>Disp:</strong> '
                . number_format($transfer->getTotalDispatchedQty(), 2) . '</div>';
        }

        if ($transfer->isReceived()) {
            $html .= '<div class="text-success font-monospace small"><strong>Rec:</strong> '
                . number_format($transfer->getTotalReceivedQty(), 2) . '</div>';
        }

        return $html;
    }

    /**
     * Column 7 — actions dropdown (old st-table design: View / Edit).
     */
    private function buildActionButtonsCell(StockTransferEntity $transfer): string
    {
        $html = '<div class="dropdown">'
            . '<button type="button"'
            . ' class="btn btn-default btn-sm dropdown-toggle btn-3-dots"'
            . ' data-bs-toggle="dropdown"'
            . ' aria-expanded="false"'
            . ' aria-label="Actions for ' . esc($transfer->transfer_number, 'attr') . '"></button>'
            . '<ul class="dropdown-menu dropdown-menu-end">'
            . '<li><a href="' . esc($this->adminLink . 'show/' . $transfer->hash_id)
            . '" class="dropdown-item">'
            . '<i class="fas fa-eye me-2" aria-hidden="true"></i>View</a></li>';

        if (! $transfer->isDraft() && ! $transfer->isRejected()) {
            $html .= '<li><a href="' . esc(url_to('stock-transfer-print', $transfer->hash_id))
                . '" target="_blank" rel="noopener" class="dropdown-item">'
                . '<i class="fas fa-print me-2" aria-hidden="true"></i>Print</a></li>';
        }

        if ($transfer->isEditable()) {
            $html .= '<li><hr class="dropdown-divider"></li>'
                . '<li><a href="' . esc($this->adminLink . 'edit/' . $transfer->hash_id)
                . '" class="dropdown-item">'
                . '<i class="fas fa-pencil me-2" aria-hidden="true"></i>Edit</a></li>';
        }

        return $html . '</ul></div>';
    }

    /**
     * Display create requisition form with header controls and initial item row.
     */
    public function create(): ResponseInterface|string
    {
        if (! $this->authorize('stocktransfers.create')) {
            return $this->unauthorizedResponse();
        }

        $warehouses = $this->warehouseService->getActiveWarehousesList();
        $bins       = $this->binModel->where('is_active', 1)->findAll();

        return $this->render($this->viewPrefix . 'form', [
            'transfer'      => null,
            'warehouses'    => $warehouses,
            'bins'          => $bins,
            'users'         => $this->userModel->where('active', 1)->findAll(),
            'adminLink'     => $this->adminLink,
        ]);
    }

    /**
     * Display edit form for an existing stock transfer.
     */
    public function edit(string $hashId): ResponseInterface|string
    {
        if (! $this->authorize('stocktransfers.edit') && ! $this->authorize('stocktransfers.create')) {
            return $this->unauthorizedResponse();
        }

        // $transfer = $this->transferService->getTransferWithItems($id);
        $transfer = $this->transferService->getTransferByHashId($hashId);
        if ($transfer === null) {
            return redirect()->to($this->adminLink)->with('error', "Stock Transfer #{$hashId} not found.");
        }

        $warehouses = $this->warehouseService->getActiveWarehousesList();
        $bins       = $this->binModel->where('is_active', 1)->findAll();

         return $this->render($this->viewPrefix . 'form', [
             'transfer'      => $transfer,
             'warehouses'    => $warehouses,
             'bins'          => $bins,
             'users'         => $this->userModel->where('active', 1)->findAll(),
             'adminLink'     => $this->adminLink,
         ]);
    }

    /**
     * Store a newly created stock transfer requisition in DRAFT status.
     */
    public function store(): ResponseInterface
    {
        if (! $this->authorize('stocktransfers.create')) {
            return $this->unauthorizedResponse();
        }

        $userId = (int) (auth()->id() ?? 1);

        $header = [
            'source_warehouse_id' => $this->request->getPost('source_warehouse_id'),
            'target_warehouse_id' => $this->request->getPost('target_warehouse_id'),
            'transfer_date'       => $this->request->getPost('transfer_date'),
            'notes'               => $this->request->getPost('notes'),
        ];

        $items = $this->extractItemsFromRequest();

        try {
            $transfer = $this->transferService->createRequisition($header, $items, $userId);

            return redirect()->to($this->adminLink . 'show/' . $transfer->hash_id)
                ->with('message', "Stock Transfer #{$transfer->transfer_number} created successfully.");
        } catch (Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Update an existing stock transfer requisition in DRAFT status.
     */
    public function update(int $id): ResponseInterface
    {
        if (! $this->authorize('stocktransfers.edit') && ! $this->authorize('stocktransfers.create')) {
            return $this->unauthorizedResponse();
        }

        $userId = (int) (auth()->id() ?? 1);

        $id      = (int) $this->request->getPost('id');
        $hash_id = $this->request->getPost('hash_id');

        $header = [
            'source_warehouse_id' => $this->request->getPost('source_warehouse_id'),
            'target_warehouse_id' => $this->request->getPost('target_warehouse_id'),
            'transfer_date'       => $this->request->getPost('transfer_date'),
            'truck_plate'       => $this->request->getPost('truck_plate'),
            'notes'               => $this->request->getPost('notes'),
        ];

        $items = $this->extractItemsFromRequest();

        try {
            $transfer = $this->transferService->updateRequisition($id, $header, $items, $userId);

            return redirect()->to($this->adminLink . 'show/' . $transfer->hash_id)
                ->with('message', "Stock Transfer #{$transfer->transfer_number} updated successfully.");
        } catch (Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show detailed transfer voucher view.
     */
    public function show(string $hashId): ResponseInterface|string
    {
        $userId = (int) auth()->id();

        if (! $this->authorize('stocktransfers.view')) {
            return $this->unauthorizedResponse();
        }

        //$transfer = $this->transferService->getTransferWithItems($id);
        $transfer = $this->transferService->getTransferByHashId($hashId);
        if ($transfer === null || $transfer->id === null) {
            return redirect()->to($this->adminLink)->with('error', "Stock Transfer #{$hashId} not found.");
        }

        // ============================================================
        // PERMISSION CHECKS - Calculated in Controller
        // ============================================================

        $canApprove =
            $this->permissionService->canApprove($userId) &&
            $transfer->status === StockTransferStatus::REQUESTED;        

        $canReturnToDraft =
            $this->permissionService->hasPermission(
                $userId,
                "stocktransfers.approve"
            ) && $transfer->status === StockTransferStatus::REQUESTED;

        $canReject =
            $this->permissionService->hasPermission(
                $userId,
                "stocktransfers.reject"
            ) && $transfer->status === StockTransferStatus::REQUESTED;            


        return $this->render($this->viewPrefix . 'show', [
            'transfer'  => $transfer,
            'adminLink' => $this->adminLink,

            // Permission flags for the view
            "canApprove" => $canApprove,
            "canReturnToDraft" => $canReturnToDraft,
            "canReject" => $canReject,
        ]);
    }

    /**
     * Show detailed transfer voucher view resolved by public hash_id.
     */
    public function showByHash(string $hashId): ResponseInterface|string
    {
        if (! $this->authorize('stocktransfers.view')) {
            return $this->unauthorizedResponse();
        }

        $transfer = $this->transferService->getTransferByHashId($hashId);
        if ($transfer === null || $transfer->id === null) {
            return redirect()->to($this->adminLink)->with('error', 'Stock Transfer not found.');
        }

        return $this->show((int) $transfer->id);
    }

    /**
     * Display the print-friendly Stock Transfer voucher as a standalone page,
     * replicating the Store Issue Voucher print design for visual consistency.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function print(string $hashId)
    {
        if (! $this->authorize('stocktransfers.view')) {
            return $this->unauthorizedResponse();
        }

        $transfer = $this->transferService->getTransferByHashId($hashId);
        if ($transfer === null || $transfer->id === null) {
            return redirect()->to($this->adminLink)->with('error', 'Stock Transfer not found.');
        }

        // Mirror SIV behaviour: printing is only allowed once the voucher has
        // been approved (and while it remains in an active workflow state).
        if ($transfer->isDraft() || $transfer->isRejected()) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'Error: Printing denied. The Stock Transfer requires approval before it can be printed.'
                );
        }

        $companyModel = new CompanyModel();
        $company      = $companyModel->first();

        return $this->render($this->viewPrefix . 'print', [
            'transfer'        => $transfer,
            'company'         => $company,
            'adminLink'       => $this->adminLink,
            'now'             => date('Y-m-d H:i:s'),
            'today'           => date('Y-m-d'),
            'preparedByName'  => $this->resolveUserFullName($transfer->prepared_by),
            'checkedByName'   => $this->resolveUserFullName($transfer->checked_by),
            'issuedByName'    => $this->resolveUserFullName($transfer->issued_by),
            'receivedByName'  => $this->resolveUserFullName($transfer->received_by),
            'deliveredByName' => $this->resolveUserFullName($transfer->delivered_by),
        ]);
    }

    /**
     * Resolve a user ID to a displayable full name ("First Last" or username).
     */
    private function resolveUserFullName($userId): string
    {
        $userId = (int) ($userId ?? 0);
        if ($userId <= 0) {
            return '';
        }

        $user = $this->userModel->find($userId);
        if ($user === null) {
            return '';
        }

        $name = trim(((string) ($user->first_name ?? '')) . ' ' . ((string) ($user->last_name ?? '')));

        return $name !== '' ? $name : (string) ($user->username ?? '');
    }

    /**
     * HTMX endpoint: dynamically return a new line item row.
     */
    public function addItemRow(): string
    {
        $index = (int) ($this->request->getPost('next_item_index') ?? $this->request->getGet('next_item_index') ?? time());
        $bins  = $this->binModel->where('is_active', 1)->findAll();

        return view($this->viewPrefix . 'partials/item_row', [
            'index'      => $index,
            'bins'       => $bins,
            'item'       => null,
            'isEditable' => true,
        ]);
    }

    /**
     * AJAX endpoint: Autocomplete item search for dynamic form fields.
     */
    public function searchItems(): ResponseInterface
    {
        if (! $this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        $searchTerm = (string) ($this->request->getGet('term') ?? '');
        $items      = $this->itemModel->searchItems($searchTerm);

        if (empty($items)) {
            return $this->response->setJSON([
                'value' => 'No items found matching your search criteria.',
                'data'  => [],
            ]);
        }

        $data = [];
        foreach ($items as $i) {
            $itemValueNew = $i->code . ' - ' . strtoupper((string) $i->title);
            $itemUom      = mb_strtoupper((string) ($i->stocking_unit_measurement ?? 'PCS'));

            $data[] = [
                'id'              => $i->id,
                'value'           => $itemValueNew,
                'title'           => strtoupper((string) $i->title),
                'code'            => $i->code,
                'unit_of_measure' => $itemUom,
            ];
        }

        return $this->response->setJSON($data);
    }

    /**
     * AJAX endpoint: Fetch single item details by code for form population.
     */
    public function getItemDetails(): ResponseInterface
    {
        if (! $this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        $searchTerm = (string) ($this->request->getGet('searchTerm') ?? '');
        $items      = $this->itemModel->getItemByCode($searchTerm);

        if (empty($items)) {
            return $this->response->setJSON([
                'value' => 'No items found matching your search criteria.',
                'data'  => [],
            ]);
        }

        $data = [];
        foreach ($items as $item) {
            $itemName = (string) $item->title;
            $itemUom  = mb_strtoupper((string) ($item->stocking_unit_measurement ?? 'PCS'));

            $data[] = [
                'id'                  => $item->id,
                'value'               => strtoupper($itemName),
                'title'               => $itemName,
                'itemid'              => $item->id,
                'itemcode'            => $item->code,
                'itemdescription'     => $itemName,
                'itemunitofmeasure'   => $itemUom,
                'weightedaveragecost' => $item->weighted_average_cost ?? 0.00,
            ];
        }

        return $this->response->setJSON($data);
    }

     /**
      * Extract line items array from request POST.
      *
      * @return list<array<string, mixed>>
      */
     private function extractItemsFromRequest(): array
     {
         $rawItems = $this->request->getPost('items');
         if (is_array($rawItems) && ! empty($rawItems)) {
             return array_values($rawItems);
         }

         // Support array-per-column post structure fallback
         $itemIds = (array) ($this->request->getPost('itemid') ?? []);
         $qtys    = (array) ($this->request->getPost('itemquantity') ?? []);
         $binIds  = (array) ($this->request->getPost('bin_id') ?? []);
         $mfgPartNos = (array) ($this->request->getPost('mfg_part_no') ?? []);
         $serialNumbers = (array) ($this->request->getPost('serial_number') ?? []);
         $unitCosts = (array) ($this->request->getPost('unit_cost') ?? []);
         $remarks = (array) ($this->request->getPost('remark') ?? []);
         $items   = [];

         foreach ($itemIds as $k => $id) {
             $items[] = [
                 'item_id'       => (int) $id,
                 'requested_qty' => (float) ($qtys[$k] ?? 1.0),
                 'bin_id'        => ! empty($binIds[$k]) ? (int) $binIds[$k] : null,
                 'mfg_part_no'   => isset($mfgPartNos[$k]) ? trim($mfgPartNos[$k]) : null,
                 'serial_number' => isset($serialNumbers[$k]) ? trim($serialNumbers[$k]) : null,
                 'unit_cost'     => isset($unitCosts[$k]) ? (float) $unitCosts[$k] : 0.0,
                 'remark'        => isset($remarks[$k]) ? trim($remarks[$k]) : null,
             ];
         }

         return $items;
     }


    /**
     * Show approval modal
     */
    public function approvalModal(int $id): ResponseInterface|string
    {
        $userId = (int) (auth()->id() ?? 1);

        $action = trim((string) ($this->request->getGet('action') ?? 'create'));

        $permission = match ($action) {
            'create'   => 'stocktransfers.create',
            'dispatch' => 'stocktransfers.dispatch',
            'receive'  => 'stocktransfers.receive',
            default    => 'stocktransfers.view',
        };

        if (! $this->authorize($permission)) {
            return $this->unauthorizedResponse();
        }

        try {
        $transfer = $this->transferService->getTransferWithItems($id);
        if ($transfer === null) {
            return $this->response->setStatusCode(200)->setBody($this->renderOobAlert('danger', 'Transfer not found.'));
        }            

        return view($this->viewPrefix . 'partials/approval_modal', [
            'transfer'  => $transfer,
            'action'    => $action,
            'from'      => $this->getFromContext(),
            'adminLink' => $this->adminLink,
        ]);
        } catch (\Exception $e) {
            return alert('danger', $e->getMessage());
        }
    }

    /**
     * HTMX endpoint: render status modal (approvalRequest, reject, dispatch, or receive).
     */
    public function statusModal(int $id): ResponseInterface|string
    {
        $action = trim((string) ($this->request->getGet('action') ?? 'approvalRequest'));

        $permission = match ($action) {
            'approvalRequest'   => 'stocktransfers.create',
            'reject'   => 'stocktransfers.approve',
            'dispatch' => 'stocktransfers.dispatch',
            'receive'  => 'stocktransfers.receive',
            default    => 'stocktransfers.view',
        };

        if (! $this->authorize($permission)) {
            return $this->unauthorizedResponse();
        }

        $transfer = $this->transferService->getTransferWithItems($id);
        if ($transfer === null) {
            return $this->response->setStatusCode(200)->setBody($this->renderOobAlert('danger', 'Transfer not found.'));
        }

        return view($this->viewPrefix . 'partials/status_modal', [
            'transfer'  => $transfer,
            'action'    => $action,
            'from'      => $this->getFromContext(),
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * HTMX endpoint: submit draft transfer for approval.
     */
    public function submitApproval(int $id): ResponseInterface|string
    {
        if (! $this->authorize('stocktransfers.create')) {
            return $this->unauthorizedResponse();
        }

        $userId = (int) (auth()->id() ?? 1);

        try {
            $this->transferService->submitForApproval($id, $userId);
            $transfer = $this->transferService->getTransferWithItems($id);

            if ($this->getFromContext() === 'show') {
                session()->setFlashdata('message', "Transfer #{$transfer->transfer_number} submitted for managerial approval.");
                return $this->response->setHeader('HX-Redirect', $this->adminLink . 'show/' . $transfer->hash_id)->setBody('');
            }

            $alertHtml = $this->renderOobAlert('success', "Transfer #{$transfer->transfer_number} submitted for managerial approval.");
            $rowHtml   = view($this->viewPrefix . 'partials/table_row', [
                'transfer'  => $transfer,
                'adminLink' => $this->adminLink,
            ]);

            return $this->response->setBody($rowHtml . $alertHtml);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(200)->setBody($this->renderOobAlert('danger', $e->getMessage()));
        }
    }

    /**
     * HTMX endpoint: approve requested transfer.
     */
    public function approve(int $id): ResponseInterface|string
    {
        if (! $this->authorize('stocktransfers.approve')) {
            return $this->unauthorizedResponse();
        }

        $userId = (int) (auth()->id() ?? 1);

        try {
            $this->transferService->approveTransfer($id, $userId);
            $transfer = $this->transferService->getTransferWithItems($id);

            if ($this->getFromContext() === 'show') {
                session()->setFlashdata('message', "Transfer #{$transfer->transfer_number} approved successfully.");
                return $this->response->setHeader('HX-Redirect', $this->adminLink . 'show/' . $transfer->hash_id)->setBody('');
            }

            $alertHtml = $this->renderOobAlert('success', "Transfer #{$transfer->transfer_number} approved successfully.");
            $rowHtml   = view($this->viewPrefix . 'partials/table_row', [
                'transfer'  => $transfer,
                'adminLink' => $this->adminLink,
            ]);

            return $this->response->setBody($rowHtml . $alertHtml);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(200)->setBody($this->renderOobAlert('danger', $e->getMessage()));
        }
    }



    /**
     * HTMX endpoint: process rejection.
     */
    public function returnDraft(int $id)
    {
        // 1) Authorize — supervisor/superadmin only (server-side guard, not just hidden buttons)
        // 2) Fetch + guard: only 'pending' transfers can go back. Do NOT allow it once
        //    dispatched — stock is already deducted at that point.
        // 3) Set status back to 'draft'; persist reason + returned_by / returned_at for audit
        // 4) Respond in the same shape as submit-approval (JSON {success:true} or row swap)

        if (! $this->authorize('stocktransfers.reject')) {
            return $this->unauthorizedResponse();
        }

        $userId = (int) (auth()->id() ?? 1);
        $reason = trim((string) ($this->request->getPost('reason') ?? ''));

        try {
            $this->transferService->returnDraftTransfer($id, $userId, $reason);
            $transfer = $this->transferService->getTransferWithItems($id);

            if ($this->getFromContext() === 'show') {
                session()->setFlashdata('message', "Transfer #{$transfer->transfer_number} was returned to draft.");
                return $this->response->setHeader('HX-Redirect', $this->adminLink . 'show/' . $transfer->hash_id)->setBody('');
            }

            $alertHtml = $this->renderOobAlert('warning', "Transfer #{$transfer->transfer_number} was returned to draft.");
            $rowHtml   = view($this->viewPrefix . 'partials/table_row', [
                'transfer'  => $transfer,
                'adminLink' => $this->adminLink,
            ]);

            return $this->response
                ->setHeader('HX-Trigger', 'closeModal')
                ->setBody($rowHtml . $alertHtml);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(200)->setBody($this->renderOobAlert('danger', $e->getMessage()));
        }


    }


    /**
     * HTMX endpoint: process rejection.
     */
    public function reject(int $id): ResponseInterface|string
    {
        if (! $this->authorize('stocktransfers.approve')) {
            return $this->unauthorizedResponse();
        }

        $userId = (int) (auth()->id() ?? 1);
        $reason = trim((string) ($this->request->getPost('reason') ?? ''));

        try {
            $this->transferService->rejectTransfer($id, $userId, $reason);
            $transfer = $this->transferService->getTransferWithItems($id);

            if ($this->getFromContext() === 'show') {
                session()->setFlashdata('message', "Transfer #{$transfer->transfer_number} was rejected.");
                return $this->response->setHeader('HX-Redirect', $this->adminLink . 'show/' . $transfer->hash_id)->setBody('');
            }

            $alertHtml = $this->renderOobAlert('warning', "Transfer #{$transfer->transfer_number} was rejected.");
            $rowHtml   = view($this->viewPrefix . 'partials/table_row', [
                'transfer'  => $transfer,
                'adminLink' => $this->adminLink,
            ]);

            return $this->response
                ->setHeader('HX-Trigger', 'closeModal')
                ->setBody($rowHtml . $alertHtml);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(200)->setBody($this->renderOobAlert('danger', $e->getMessage()));
        }
    }

    /**
     * HTMX endpoint: process dispatch.
     */
    public function dispatch(int $id): ResponseInterface|string
    {
        if (! $this->authorize('stocktransfers.dispatch')) {
            return $this->unauthorizedResponse();
        }

        $userId          = (int) (auth()->id() ?? 1);
        $dispatchedItems = (array) ($this->request->getPost('dispatched_items') ?? []);

        try {
            $this->transferService->executeDispatch($id, $dispatchedItems, $userId);
            $transfer = $this->transferService->getTransferWithItems($id);

            if ($this->getFromContext() === 'show') {
                session()->setFlashdata('message', "Transfer #{$transfer->transfer_number} dispatched. Stock deducted from source warehouse.");
                return $this->response->setHeader('HX-Redirect', $this->adminLink . 'show/' . $transfer->hash_id)->setBody('');
            }

            $alertHtml = $this->renderOobAlert('success', "Transfer #{$transfer->transfer_number} dispatched. Stock deducted from source warehouse.");
            $rowHtml   = view($this->viewPrefix . 'partials/table_row', [
                'transfer'  => $transfer,
                'adminLink' => $this->adminLink,
            ]);

            return $this->response
                ->setHeader('HX-Trigger', 'closeModal')
                ->setBody($rowHtml . $alertHtml);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(200)->setBody($this->renderOobAlert('danger', $e->getMessage()));
        }
    }

    /**
     * HTMX endpoint: process receiving.
     */
    public function receive(int $id): ResponseInterface|string
    {
        if (! $this->authorize('stocktransfers.receive')) {
            return $this->unauthorizedResponse();
        }

        $userId        = (int) (auth()->id() ?? 1);
        $receivedItems = (array) ($this->request->getPost('received_items') ?? []);

        try {
            $this->transferService->executeReceiving($id, $receivedItems, $userId);
            $transfer = $this->transferService->getTransferWithItems($id);

            $msg = "Transfer #{$transfer->transfer_number} received into target warehouse.";
            if ($transfer->hasVariance()) {
                $msg .= ' (Variance noted and logged).';
            }

            if ($this->getFromContext() === 'show') {
                session()->setFlashdata('message', $msg);
                return $this->response->setHeader('HX-Redirect', $this->adminLink . 'show/' . $transfer->hash_id)->setBody('');
            }

            $alertHtml = $this->renderOobAlert('success', $msg);
            $rowHtml   = view($this->viewPrefix . 'partials/table_row', [
                'transfer'  => $transfer,
                'adminLink' => $this->adminLink,
            ]);

            return $this->response
                ->setHeader('HX-Trigger', 'closeModal')
                ->setBody($rowHtml . $alertHtml);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(200)->setBody($this->renderOobAlert('danger', $e->getMessage()));
        }
    }

    /**
     * HTMX endpoint: delete a draft transfer.
     */
    public function delete(int $id): ResponseInterface|string
    {
        if (! $this->authorize('stocktransfers.delete') && ! $this->authorize('stocktransfers.create')) {
            return $this->unauthorizedResponse();
        }

        $userId = (int) (auth()->id() ?? 1);

        try {
            $this->transferService->deleteRequisition($id, $userId);

            return $this->response->setBody($this->renderOobAlert('success', "Draft Transfer #{$id} deleted."));
        } catch (Throwable $e) {
            return $this->response->setStatusCode(200)->setBody($this->renderOobAlert('danger', $e->getMessage()));
        }
    }

    /**
     * Strict permission check.
     */
    private function authorize(string $permission): bool
    {
        $user = auth()->user();
        if ($user === null) {
            return false;
        }

        return $user->can($permission);
    }

    /**
     * Standard unauthorized response.
     */
    private function unauthorizedResponse(): ResponseInterface|string
    {
        $message = 'Access Denied: You do not have permission for this stock transfer action.';

        if ($this->request->hasHeader('HX-Request')) {
            return $this->response->setStatusCode(200)->setBody(
                $this->renderOobAlert('danger', $message)
            );
        }

        return redirect()->to(site_url(ADMIN_AREA))->with('error', $message);
    }

    /**
     * Out-of-band alert builder targeting #alerts-wrapper.
     */
    private function renderOobAlert(string $type, string $message): string
    {
        $bgClass = match ($type) {
            'success'         => 'alert-success',
            'danger', 'error' => 'alert-danger',
            'warning'         => 'alert-warning',
            default           => 'alert-info',
        };

        $icon = match ($type) {
            'success'         => 'fa-check-circle',
            'danger', 'error' => 'fa-exclamation-triangle',
            'warning'         => 'fa-exclamation-circle',
            default           => 'fa-info-circle',
        };

        $escapedMsg = esc($message);

        return <<<HTML
        <div id="alerts-wrapper" hx-swap-oob="innerHTML">
            <div _="on load wait 15 seconds then transition opacity to 0 then remove me">
            <div class="alert {$bgClass} alert-dismissible fade show shadow-sm mb-3 w-100" style="text-align: left; display: block;" role="alert">
                <i class="fas {$icon} me-2"></i>
                <span>{$escapedMsg}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            </div>
        </div>
        HTML;
    }

    /**
     * Calculate statistics for the stock transfer dashboard cards.
     */
    private function calculateTransferStats(): array
    {
        $db    = \Config\Database::connect();
        $table = 'stock_transfers';
        $today = date('Y-m-d');

        // ---- Card 1: Total Transfers (all non-deleted) ----
        $totalRow = $db->table($table)
            ->select('COUNT(*) as cnt')
            ->where('deleted_at', null)
            ->get()->getRowArray();
        $totalCount = (int) ($totalRow['cnt'] ?? 0);

        // ---- Card 2: Pending Approval (status = requested) ----
        $pendingRow = $db->table($table)
            ->select('COUNT(*) as cnt')
            ->where('deleted_at', null)
            ->where('status', 'requested')
            ->get()->getRowArray();
        $pendingCount = (int) ($pendingRow['cnt'] ?? 0);

        // ---- Card 3: In Transit (status = dispatched) ----
        $inTransitRow = $db->table($table)
            ->select('COUNT(*) as cnt')
            ->where('deleted_at', null)
            ->where('status', 'dispatched')
            ->get()->getRowArray();
        $inTransitCount = (int) ($inTransitRow['cnt'] ?? 0);

        // ---- Card 4: Month-over-Month Growth ----
        $firstDayOfMonth     = date('Y-m-01');
        $lastDayOfMonth      = date('Y-m-t');
        $firstDayOfLastMonth = date('Y-m-01', strtotime('-1 month'));
        $lastDayOfLastMonth  = date('Y-m-t', strtotime('-1 month'));

        $currentMonthRow = $db->table($table)
            ->select('COUNT(*) as cnt')
            ->where('deleted_at', null)
            ->where('DATE(created_at) >=', $firstDayOfMonth)
            ->where('DATE(created_at) <=', $lastDayOfMonth)
            ->get()->getRowArray();
        $currentMonthCount = (int) ($currentMonthRow['cnt'] ?? 0);

        $lastMonthRow = $db->table($table)
            ->select('COUNT(*) as cnt')
            ->where('deleted_at', null)
            ->where('DATE(created_at) >=', $firstDayOfLastMonth)
            ->where('DATE(created_at) <=', $lastDayOfLastMonth)
            ->get()->getRowArray();
        $lastMonthCount = (int) ($lastMonthRow['cnt'] ?? 0);

        $growth = $lastMonthCount > 0
            ? (($currentMonthCount - $lastMonthCount) / $lastMonthCount) * 100
            : ($currentMonthCount > 0 ? 100 : 0);

        // Average transfers per day (past 30 days)
        $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));
        $past30Row = $db->table($table)
            ->select('COUNT(*) as cnt')
            ->where('deleted_at', null)
            ->where('DATE(created_at) >=', $thirtyDaysAgo)
            ->where('DATE(created_at) <=', $today)
            ->get()->getRowArray();
        $avgPerDay = ((int) ($past30Row['cnt'] ?? 0)) / 30;

        return [
            'totalCount'    => $totalCount,
            'pendingCount'  => $pendingCount,
            'inTransitCount'=> $inTransitCount,
            'growth'        => round($growth, 1),
            'avgPerDay'     => round($avgPerDay, 1),
            'currentMonth'  => $currentMonthCount,
            'lastMonth'     => $lastMonthCount,
        ];
    }

    /**
     * Determine if request was initiated from the transfer detail/show page or table list.
     */
    private function getFromContext(): string
    {
        $from = trim((string) ($this->request->getPost('from') ?? $this->request->getGet('from') ?? ''));
        if ($from !== '') {
            return $from;
        }

        $currentUrl = (string) ($this->request->getHeaderLine('HX-Current-URL') ?: ($this->request->getHeaderLine('Referer') ?: ''));
        if (str_contains($currentUrl, '/show/')) {
            return 'show';
        }

        return 'table';
    }
}

