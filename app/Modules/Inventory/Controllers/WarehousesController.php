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
     * Display the main warehouse listing or filtered table rows via HTMX.
     */
    public function index(): ResponseInterface|string
    {
        if (! $this->authorize('warehouses.view')) {
            return $this->unauthorizedResponse();
        }

        $search  = trim((string) ($this->request->getGet('search') ?? ''));
        $statusParam = $this->request->getGet('status');
        $status  = ($statusParam !== null && $statusParam !== '') ? (int) $statusParam : null;
        $page    = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 15;

        $result = $this->warehouseService->listWarehouses($search, $status, $perPage, $page);

        $data = [
            'warehouses'  => $result['items'],
            'total'       => $result['total'],
            'perPage'     => $result['perPage'],
            'currentPage' => $result['currentPage'],
            'totalPages'  => $result['totalPages'],
            'search'      => $search,
            'status'      => $status,
            'adminLink'   => $this->adminLink,
            'backLink'   => $this->backLink,
        ];

        // If requested via HTMX search or pagination, return partial table/rows
        if ($this->request->hasHeader('HX-Request') && $this->request->getGet('target') === 'table') {
            return view($this->viewPrefix . 'partials/table', $data);
        }

        return $this->render($this->viewPrefix . 'index', $data);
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

        return view($this->viewPrefix . 'partials/modal_form', [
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

        return view($this->viewPrefix . 'partials/modal_form', [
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

            // Return table row HTML + OOB alert + trigger modal close
            $rowHtml = view($this->viewPrefix . 'partials/table_row', [
                'warehouse' => $warehouse,
                'adminLink' => $this->adminLink,
            ]);

            $alertHtml = $this->renderOobAlert('success', $message);

            return $this->response
                ->setHeader('HX-Trigger', 'closeModal')
                ->setBody($rowHtml . $alertHtml);
        } catch (Throwable $e) {
            // Re-render form with validation error alert
            $warehouse = new WarehouseEntity($data);
            if (! $isNew) {
                $warehouse->id = $id;
            }

            return $this->response->setStatusCode(422)->setBody(
                view($this->viewPrefix . 'partials/modal_form', [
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

            $rowHtml = view($this->viewPrefix . 'partials/table_row', [
                'warehouse' => $warehouse,
                'adminLink' => $this->adminLink,
            ]);

            $alertHtml = $this->renderOobAlert('success', $message);

            return $this->response->setBody($rowHtml . $alertHtml);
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
