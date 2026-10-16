<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Controllers;

use App\Modules\Inventory\Entities\WarehouseEntity;
use App\Modules\Inventory\Services\WarehouseService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * Class WarehousesController
 *
 * Thin Controller handling HTTP requests, authorization, and HTMX/UI responses
 * for the Warehouses management sub-module per TEKHAF Standards v3.0.
 */
class WarehousesController extends AdminController
{
    protected $viewPrefix = 'App\Modules\Inventory\Views\warehouses\\';
    protected $adminLink;
    protected $backLink;

    private WarehouseService $warehouseService;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ): void {
        parent::initController($request, $response, $logger);

        $this->warehouseService = new WarehouseService();
        $this->adminLink        = site_url(ADMIN_AREA . '/inventory/warehouses/');
        $this->backLink        = site_url(ADMIN_AREA . '/inventory/warehouses');        
    }

    /**
     * Display the warehouse list page (rows are loaded client-side by DataTables
     * through the get-table-data JSON endpoint).
     */
    public function index(): ResponseInterface|string
    {
        if (! $this->authorize('warehouses.view')) {
            return $this->unauthorizedResponse();
        }

        $data = [
            'adminLink' => $this->adminLink,
            'backLink'  => $this->backLink,
        ];

        return $this->render($this->viewPrefix . 'index', $data);
    }

    /**
     * JSON endpoint: warehouse rows for the DataTables grid (st-table design).
     *
     * Filtering, sorting and paging happen client-side (serverSide: false),
     * mirroring StockTransfersController::getTableData().
     */
    public function getTableData(): ResponseInterface
    {
        if (! $this->authorize('warehouses.view')) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Not authorized']);
        }

        $statusParam = $this->request->getGet('status');
        $filters     = [
            'search' => trim((string) ($this->request->getGet('search') ?? '')),
            'status' => ($statusParam !== null && $statusParam !== '') ? (int) $statusParam : null,
        ];

        $warehouses = $this->warehouseService->getWarehousesForDatatable($filters);
        $dataSet    = [];

        foreach ($warehouses as $warehouse) {
            $dataSet[] = [
                // DT_RowId makes DataTables render id="warehouse-row-{id}" on the <tr>.
                'DT_RowId' => 'warehouse-row-' . (int) $warehouse->id,
                0          => $this->buildCodeCell($warehouse),
                1          => $this->buildNameCell($warehouse),
                2          => $this->buildLocationCell($warehouse),
                3          => $this->buildBinsCell($warehouse),
                4          => $this->buildStatusCell($warehouse),
                5          => $this->buildActionCell($warehouse),
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }

    /**
     * Column 1 — warehouse code badge.
     */
    private function buildCodeCell(WarehouseEntity $warehouse): string
    {
        return '<span class="badge bg-light text-dark border font-monospace px-2 py-1">'
            . esc($warehouse->code) . '</span>';
    }

    /**
     * Column 2 — warehouse name.
     */
    private function buildNameCell(WarehouseEntity $warehouse): string
    {
        return '<span class="fw-semibold">' . esc($warehouse->name) . '</span>';
    }

    /**
     * Column 3 — location / address (em dash when empty).
     */
    private function buildLocationCell(WarehouseEntity $warehouse): string
    {
        return '<span class="text-muted small">' . esc($warehouse->location_address ?? '—') . '</span>';
    }

    /**
     * Column 4 — storage bin count (right-aligned numeric).
     */
    private function buildBinsCell(WarehouseEntity $warehouse): string
    {
        return '<span class="badge bg-secondary-subtle text-dark border">'
            . '<i class="fas fa-boxes-stacked me-1 text-primary"></i>'
            . (int) ($warehouse->total_bins ?? 0) . '</span>';
    }

    /**
     * Column 5 — active/inactive status badge.
     */
    private function buildStatusCell(WarehouseEntity $warehouse): string
    {
        return $warehouse->getStatusBadge();
    }

    /**
     * Column 6 — actions 3-dot dropdown (btn-3-dots), permission gated.
     */
    private function buildActionCell(WarehouseEntity $warehouse): string
    {
        $id     = (int) $warehouse->id;
        $name   = esc($warehouse->name);
        $active = $warehouse->isActive();

        $html = '<div class="dropdown">'
            . '<button type="button"'
            . ' class="btn btn-default btn-sm dropdown-toggle btn-3-dots"'
            . ' data-bs-toggle="dropdown"'
            . ' aria-expanded="false"'
            . ' aria-label="Actions for ' . esc($warehouse->code, 'attr') . '"></button>'
            . '<ul class="dropdown-menu dropdown-menu-end">';

        if ($this->authorize('warehouses.edit')) {
            $html .= '<li><a href="#" class="dropdown-item"'
                . ' hx-get="' . esc($this->adminLink . 'edit/' . $id) . '"'
                . ' hx-target="#modals-container" hx-swap="innerHTML">'
                . '<i class="fas fa-pencil me-2" aria-hidden="true"></i>Edit</a></li>';

            $html .= '<li><a href="#" class="dropdown-item"'
                . ' hx-post="' . esc($this->adminLink . 'toggle-status/' . $id) . '"'
                . ' hx-target="#warehouse-row-' . $id . '" hx-swap="outerHTML"'
                . ' hx-confirm="Are you sure you want to ' . ($active ? 'deactivate' : 'activate')
                . ' \'' . $name . '\'?"'
                . '><i class="fas ' . ($active ? 'fa-ban' : 'fa-check') . ' me-2" aria-hidden="true"></i>'
                . ($active ? 'Deactivate' : 'Activate') . '</a></li>';
        }

        if ($this->authorize('warehouses.delete')) {
            $html .= '<li><hr class="dropdown-divider"></li>'
                . '<li><a href="#" class="dropdown-item text-danger"'
                . ' hx-delete="' . esc($this->adminLink . 'delete/' . $id) . '"'
                . ' hx-target="#warehouse-row-' . $id . '" hx-swap="outerHTML swap:400ms"'
                . ' hx-confirm="WARNING: Are you sure you want to delete \'' . $name
                . '\'? This action cannot be undone."'
                . '><i class="fas fa-trash-alt me-2" aria-hidden="true"></i>Delete</a></li>';
        }

        return $html . '</ul></div>';
    }

    /**
     * Render the Quick Create Warehouse modal form via HTMX.
     */
    public function new(): ResponseInterface|string
    {
        if (! $this->authorize('warehouses.create')) {
            return $this->unauthorizedResponse();
        }

        $warehouse = new WarehouseEntity([
            'is_active' => 1,
        ]);

        return view($this->viewPrefix . 'partials/_modal_form', [
            'warehouse' => $warehouse,
            'adminLink' => $this->adminLink,
            'isNew'     => true,
            'errors'    => [],
        ]);
    }

    /**
     * Render the Edit Warehouse modal form via HTMX.
     */
    public function edit(int $id): ResponseInterface|string
    {
        if (! $this->authorize('warehouses.edit')) {
            return $this->unauthorizedResponse();
        }

        $warehouse = $this->warehouseService->getWarehouse($id);
        if ($warehouse === null) {
            return $this->response->setStatusCode(404)->setBody(
                $this->renderOobAlert('danger', "Warehouse #{$id} not found.")
            );
        }

        return view($this->viewPrefix . 'partials/_modal_form', [
            'warehouse' => $warehouse,
            'adminLink' => $this->adminLink,
            'isNew'     => false,
            'errors'    => [],
        ]);
    }

    /**
     * Process creation or update of a warehouse via HTMX POST.
     */
    public function save(): ResponseInterface|string
    {
        $idRaw = $this->request->getPost('id');
        $id    = ($idRaw !== null && $idRaw !== '') ? (int) $idRaw : null;
        $isNew = ($id === null || $id === 0);

        $permission = $isNew ? 'warehouses.create' : 'warehouses.edit';
        if (! $this->authorize($permission)) {
            return $this->unauthorizedResponse();
        }

        $data = [
            'code'             => $this->request->getPost('code'),
            'name'             => $this->request->getPost('name'),
            'location_address' => $this->request->getPost('location_address'),
            'is_active'        => $this->request->getPost('is_active') !== null ? 1 : 0,
        ];

        try {
            if ($isNew) {
                $warehouse = $this->warehouseService->createWarehouse($data);
                $message   = "Warehouse '{$warehouse->name}' created successfully.";
            } else {
                $warehouse = $this->warehouseService->updateWarehouse((int) $id, $data);
                $message   = "Warehouse '{$warehouse->name}' updated successfully.";
            }

            // OOB alert only — the DataTable grid reloads via htmx:afterRequest.
            $alertHtml = $this->renderOobAlert('success', $message);

            return $this->response
                ->setHeader('HX-Trigger', 'closeModal')
                ->setBody($alertHtml);
        } catch (Throwable $e) {
            // Re-render form with validation error alert
            $warehouse = new WarehouseEntity($data);
            if (! $isNew) {
                $warehouse->id = $id;
            }

            return $this->response->setStatusCode(422)->setBody(
                view($this->viewPrefix . 'partials/_modal_form', [
                    'warehouse' => $warehouse,
                    'adminLink' => $this->adminLink,
                    'isNew'     => $isNew,
                    'errors'    => [$e->getMessage()],
                ])
            );
        }
    }

    /**
     * Toggle active/inactive status of a warehouse in-place.
     */
    public function toggleStatus(int $id): ResponseInterface|string
    {
        if (! $this->authorize('warehouses.edit')) {
            return $this->unauthorizedResponse();
        }

        try {
            $warehouse = $this->warehouseService->toggleStatus($id);
            $statusLabel = $warehouse->isActive() ? 'activated' : 'deactivated';
            $message     = "Warehouse '{$warehouse->name}' has been {$statusLabel}.";

            // OOB alert only — the DataTable grid reloads via htmx:afterRequest.
            $alertHtml = $this->renderOobAlert('success', $message);

            return $this->response->setBody($alertHtml);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(400)->setBody(
                $this->renderOobAlert('danger', $e->getMessage())
            );
        }
    }

    /**
     * Soft delete a warehouse via HTMX DELETE.
     */
    public function delete(int $id): ResponseInterface|string
    {
        if (! $this->authorize('warehouses.delete')) {
            return $this->unauthorizedResponse();
        }

        try {
            $warehouse = $this->warehouseService->getWarehouse($id);
            $warehouseName = $warehouse !== null ? $warehouse->name : "#{$id}";

            $this->warehouseService->deleteWarehouse($id);

            $alertHtml = $this->renderOobAlert('success', "Warehouse '{$warehouseName}' was successfully deleted.");

            // Empty body with status 200 tells HTMX to remove the target element with swap
            return $this->response->setBody($alertHtml);
        } catch (Throwable $e) {
            return $this->response->setStatusCode(400)->setBody(
                $this->renderOobAlert('danger', $e->getMessage())
            );
        }
    }

    /**
     * Enforce strict permission check.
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
     * Build standard unauthorized response for both HTMX and browser requests.
     */
    private function unauthorizedResponse(): ResponseInterface|string
    {
        $message = 'Access Denied: You do not possess the required permission for this action.';

        if ($this->request->hasHeader('HX-Request')) {
            return $this->response->setStatusCode(403)->setBody(
                $this->renderOobAlert('danger', $message)
            );
        }

        return redirect()->to(site_url(ADMIN_AREA))->with('error', $message);
    }

    /**
     * Build out-of-band alert container compatible with THSys master template.
     */
    private function renderOobAlert(string $type, string $message): string
    {
        $bgClass = match ($type) {
            'success'        => 'alert-success',
            'danger', 'error'=> 'alert-danger',
            'warning'        => 'alert-warning',
            default          => 'alert-info',
        };

        $icon = match ($type) {
            'success'        => 'fa-check-circle',
            'danger', 'error'=> 'fa-exclamation-triangle',
            'warning'        => 'fa-exclamation-circle',
            default          => 'fa-info-circle',
        };

        $escapedMsg = esc($message);

        return <<<HTML
        <div id="alerts-wrapper" hx-swap-oob="innerHTML">
            <div class="alert {$bgClass} alert-dismissible fade show shadow-sm mb-3" role="alert">
                <i class="fas {$icon} me-2"></i>
                <span>{$escapedMsg}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        HTML;
    }
}
