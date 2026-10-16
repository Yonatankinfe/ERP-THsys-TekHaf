<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Entities\WarehouseBinEntity;
use App\Modules\Inventory\Entities\WarehouseEntity;
use App\Modules\Inventory\Models\WarehouseBinModel;
use App\Modules\Inventory\Models\WarehouseModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use InvalidArgumentException;
use RuntimeException;

/**
 * Class WarehouseService
 *
 * Domain Service orchestrating business validation, transaction boundaries,
 * and lifecycle rules for Warehouses and Warehouse Bins per TEKHAF Standards v3.0.
 */
class WarehouseService
{
    private WarehouseModel $warehouseModel;
    private WarehouseBinModel $binModel;
    private BaseConnection $db;

    public function __construct(
        ?WarehouseModel $warehouseModel = null,
        ?WarehouseBinModel $binModel = null,
        ?BaseConnection $db = null,
    ) {
        $this->warehouseModel = $warehouseModel ?? new WarehouseModel();
        $this->binModel       = $binModel ?? new WarehouseBinModel();
        $this->db             = $db ?? Database::connect();
    }

    /**
     * Retrieve paginated and filtered list of warehouses with bin counts.
     *
     * @return array{
     *     items: list<WarehouseEntity>,
     *     total: int,
     *     perPage: int,
     *     currentPage: int,
     *     totalPages: int
     * }
     */
    public function listWarehouses(
        string $search = '',
        ?int $status = null,
        int $perPage = 15,
        int $page = 1,
    ): array {
        $page    = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset  = ($page - 1) * $perPage;

        $items = $this->warehouseModel->getFilteredWarehouses($search, $status, $perPage, $offset);
        $total = $this->warehouseModel->countFilteredWarehouses($search, $status);

        // Attach computed bin counts for UI efficiency
        foreach ($items as $warehouse) {
            if ($warehouse->id !== null) {
                $warehouse->total_bins = $this->binModel->countBinsByWarehouse($warehouse->id);
                $warehouse->active_bins = $this->binModel->countBinsByWarehouse($warehouse->id, true);
            }
        }

        return [
            'items'       => $items,
            'total'       => $total,
            'perPage'     => $perPage,
            'currentPage' => $page,
            'totalPages'  => (int) ceil($total / $perPage),
        ];
    }

    /**
     * Fetch warehouses for the DataTables grid (all matching rows, capped).
     *
     * Mirrors StockTransferService::getTransfersForDatatable(): filtering and
     * paging happen client-side, so rows are returned with bin counts attached.
     *
     * @param array{search?: string, status?: int|string|null} $filters
     * @return list<WarehouseEntity>
     */
    public function getWarehousesForDatatable(array $filters = [], int $limit = 1000): array
    {
        $limit     = max(1, min(5000, $limit));
        $search    = trim((string) ($filters['search'] ?? ''));
        $statusRaw = $filters['status'] ?? null;
        $status    = ($statusRaw !== null && $statusRaw !== '') ? (int) $statusRaw : null;

        $items = $this->warehouseModel->getFilteredWarehouses($search, $status, $limit, 0);

        // Attach computed bin counts (same as listWarehouses()).
        foreach ($items as $warehouse) {
            if ($warehouse->id !== null) {
                $warehouse->total_bins = $this->binModel->countBinsByWarehouse($warehouse->id);
                $warehouse->active_bins = $this->binModel->countBinsByWarehouse($warehouse->id, true);
            }
        }

        return $items;
    }

    /**
     * Retrieve a single warehouse by ID.
     */
    public function getWarehouse(int $id): ?WarehouseEntity
    {
        /** @var WarehouseEntity|null $warehouse */
        $warehouse = $this->warehouseModel->find($id);

        if ($warehouse !== null && $warehouse->id !== null) {
            $warehouse->total_bins = $this->binModel->countBinsByWarehouse($warehouse->id);
            $warehouse->active_bins = $this->binModel->countBinsByWarehouse($warehouse->id, true);
        }

        return $warehouse;
    }

    /**
     * Create a new warehouse inside a database transaction.
     *
     * @param array<string, mixed> $data
     */
    public function createWarehouse(array $data): WarehouseEntity
    {
        $code = strtoupper(trim((string) ($data['code'] ?? '')));
        $name = trim((string) ($data['name'] ?? ''));

        if ($code === '') {
            throw new InvalidArgumentException('Warehouse code is required.');
        }

        if ($name === '') {
            throw new InvalidArgumentException('Warehouse name is required.');
        }

        // Validate code uniqueness
        if ($this->warehouseModel->findByCode($code) !== null) {
            throw new InvalidArgumentException("Warehouse code '{$code}' already exists.");
        }

        $warehouse = new WarehouseEntity([
            'code'             => $code,
            'name'             => $name,
            'location_address' => isset($data['location_address']) ? trim((string) $data['location_address']) : null,
            'is_active'        => isset($data['is_active']) ? (int) (bool) $data['is_active'] : 1,
        ]);

        $this->db->transStart();

        try {
            $insertedId = $this->warehouseModel->insert($warehouse, true);
            if (! $insertedId) {
                $errors = implode(', ', $this->warehouseModel->errors());
                throw new RuntimeException("Failed to create warehouse: {$errors}");
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaction failed while creating warehouse.');
            }

            return $this->getWarehouse((int) $insertedId) ?? $warehouse;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Update an existing warehouse inside a database transaction.
     *
     * @param array<string, mixed> $data
     */
    public function updateWarehouse(int $id, array $data): WarehouseEntity
    {
        $warehouse = $this->getWarehouse($id);
        if ($warehouse === null) {
            throw new InvalidArgumentException("Warehouse ID #{$id} not found.");
        }

        $code = isset($data['code']) ? strtoupper(trim((string) $data['code'])) : $warehouse->code;
        $name = isset($data['name']) ? trim((string) $data['name']) : $warehouse->name;

        if ($code === '') {
            throw new InvalidArgumentException('Warehouse code is required.');
        }

        if ($name === '') {
            throw new InvalidArgumentException('Warehouse name is required.');
        }

        // Check if code changed and is already taken
        if (strtoupper($warehouse->code) !== $code) {
            $existing = $this->warehouseModel->findByCode($code);
            if ($existing !== null && $existing->id !== $id) {
                throw new InvalidArgumentException("Warehouse code '{$code}' is already assigned to another warehouse.");
            }
        }

        $isActive = isset($data['is_active']) ? (int) (bool) $data['is_active'] : (int) $warehouse->is_active;

        // If deactivating, verify there are no active stock transfers pending
        if ($warehouse->isActive() && $isActive === 0) {
            $this->validateSafeDeactivation($id);
        }

        $warehouse->fill([
            'code'             => $code,
            'name'             => $name,
            'location_address' => array_key_exists('location_address', $data) ? trim((string) $data['location_address']) : $warehouse->location_address,
            'is_active'        => $isActive,
        ]);

        $this->db->transStart();

        try {
            if (! $this->warehouseModel->save($warehouse)) {
                $errors = implode(', ', $this->warehouseModel->errors());
                throw new RuntimeException("Failed to update warehouse: {$errors}");
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaction failed while updating warehouse.');
            }

            return $this->getWarehouse($id) ?? $warehouse;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Toggle active status of a warehouse.
     */
    public function toggleStatus(int $id): WarehouseEntity
    {
        $warehouse = $this->getWarehouse($id);
        if ($warehouse === null) {
            throw new InvalidArgumentException("Warehouse ID #{$id} not found.");
        }

        $newStatus = $warehouse->isActive() ? 0 : 1;

        return $this->updateWarehouse($id, ['is_active' => $newStatus]);
    }

    /**
     * Soft delete a warehouse after verifying dependencies.
     */
    public function deleteWarehouse(int $id): bool
    {
        $warehouse = $this->getWarehouse($id);
        if ($warehouse === null) {
            throw new InvalidArgumentException("Warehouse ID #{$id} not found.");
        }

        // Business Rule: Cannot delete warehouse with associated bins or stock transfers
        $binCount = $this->binModel->countBinsByWarehouse($id);
        if ($binCount > 0) {
            throw new InvalidArgumentException("Cannot delete warehouse '{$warehouse->name}'. It contains {$binCount} registered bin location(s). Delete or reassign bins first.");
        }

        // Check stock transfers if table exists
        if ($this->db->tableExists('stock_transfers')) {
            $pendingTransfers = $this->db->table('stock_transfers')
                ->where('deleted_at', null)
                ->groupStart()
                    ->where('source_warehouse_id', $id)
                    ->orWhere('target_warehouse_id', $id)
                ->groupEnd()
                ->whereIn('status', ['draft', 'requested', 'approved', 'dispatched'])
                ->countAllResults();

            if ($pendingTransfers > 0) {
                throw new InvalidArgumentException("Cannot delete warehouse '{$warehouse->name}'. There are {$pendingTransfers} active/in-flight stock transfer(s) associated with it.");
            }
        }

        $this->db->transStart();

        try {
            $deleted = (bool) $this->warehouseModel->delete($id);

            $this->db->transComplete();

            return $deleted && $this->db->transStatus() !== false;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Retrieve all active warehouses for dropdown selection.
     *
     * @return list<WarehouseEntity>
     */
    public function getActiveWarehousesList(): array
    {
        return $this->warehouseModel->getActiveWarehouses();
    }

    /**
     * Retrieve bins belonging to a warehouse.
     *
     * @return list<WarehouseBinEntity>
     */
    public function getWarehouseBins(int $warehouseId, bool $activeOnly = false): array
    {
        return $this->binModel->getBinsByWarehouse($warehouseId, $activeOnly);
    }

    /**
     * Create a storage bin for a warehouse.
     *
     * @param array<string, mixed> $data
     */
    public function createBin(int $warehouseId, array $data): WarehouseBinEntity
    {
        $warehouse = $this->getWarehouse($warehouseId);
        if ($warehouse === null) {
            throw new InvalidArgumentException("Warehouse ID #{$warehouseId} not found.");
        }

        if (! $warehouse->isActive()) {
            throw new InvalidArgumentException("Cannot add bins to inactive warehouse '{$warehouse->name}'.");
        }

        $code = strtoupper(trim((string) ($data['code'] ?? '')));
        if ($code === '') {
            throw new InvalidArgumentException('Bin code is required.');
        }

        if ($this->binModel->existsInWarehouse($warehouseId, $code)) {
            throw new InvalidArgumentException("Bin code '{$code}' already exists in warehouse '{$warehouse->name}'.");
        }

        $bin = new WarehouseBinEntity([
            'warehouse_id' => $warehouseId,
            'code'         => $code,
            'description'  => isset($data['description']) ? trim((string) $data['description']) : null,
            'is_active'    => isset($data['is_active']) ? (int) (bool) $data['is_active'] : 1,
        ]);

        $this->db->transStart();

        try {
            $insertedId = $this->binModel->insert($bin, true);
            if (! $insertedId) {
                $errors = implode(', ', $this->binModel->errors());
                throw new RuntimeException("Failed to create bin: {$errors}");
            }

            $this->db->transComplete();

            /** @var WarehouseBinEntity */
            return $this->binModel->find((int) $insertedId);
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Soft delete a bin location.
     */
    public function deleteBin(int $binId): bool
    {
        /** @var WarehouseBinEntity|null $bin */
        $bin = $this->binModel->find($binId);
        if ($bin === null) {
            throw new InvalidArgumentException("Bin ID #{$binId} not found.");
        }

        $this->db->transStart();

        try {
            $deleted = (bool) $this->binModel->delete($binId);
            $this->db->transComplete();

            return $deleted && $this->db->transStatus() !== false;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Prevent deactivating warehouse if active stock transfers are in-flight.
     */
    private function validateSafeDeactivation(int $warehouseId): void
    {
        if (! $this->db->tableExists('stock_transfers')) {
            return;
        }

        $inFlight = $this->db->table('stock_transfers')
            ->where('deleted_at', null)
            ->groupStart()
                ->where('source_warehouse_id', $warehouseId)
                ->orWhere('target_warehouse_id', $warehouseId)
            ->groupEnd()
            ->whereIn('status', ['requested', 'approved', 'dispatched'])
            ->countAllResults();

        if ($inFlight > 0) {
            throw new InvalidArgumentException("Cannot deactivate warehouse. It has {$inFlight} in-flight stock transfer(s). Complete or cancel them first.");
        }
    }
}
