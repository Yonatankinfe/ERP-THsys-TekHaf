<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Services;

use App\Modules\Inventory\Constants\StockTransferStatus;
use App\Modules\Inventory\Entities\StockTransferEntity;
use App\Modules\Inventory\Entities\StockTransferItemEntity;
use App\Modules\Inventory\Models\StockTransferItemModel;
use App\Modules\Inventory\Models\StockTransferModel;
use App\Modules\Inventory\Models\WarehouseModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

/**
 * Class StockTransferService
 *
 * Domain Service orchestrating the Stock Transfer lifecycle state machine,
 * multi-item transaction boundaries, variance tracking, and stock ledger updates.
 *
 * State Workflow:
 * DRAFT -> REQUESTED -> APPROVED -> DISPATCHED -> RECEIVED (or REJECTED)
 */
class StockTransferService
{
    private StockTransferModel $transferModel;
    private StockTransferItemModel $itemModel;
    private WarehouseModel $warehouseModel;
    private BaseConnection $db;

    public function __construct(
        ?StockTransferModel $transferModel = null,
        ?StockTransferItemModel $itemModel = null,
        ?WarehouseModel $warehouseModel = null,
        ?BaseConnection $db = null,
    ) {
        $this->transferModel  = $transferModel ?? new StockTransferModel();
        $this->itemModel      = $itemModel ?? new StockTransferItemModel();
        $this->warehouseModel = $warehouseModel ?? new WarehouseModel();
        $this->db             = $db ?? Database::connect();
    }

    /**
     * List paginated transfers with relation details.
     *
     * @param array<string, mixed> $filters
     * @return array{
     *     items: list<StockTransferEntity>,
     *     total: int,
     *     perPage: int,
     *     currentPage: int,
     *     totalPages: int
     * }
     */
    public function listTransfers(array $filters = [], int $perPage = 15, int $page = 1): array
    {
        $page    = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset  = ($page - 1) * $perPage;

        $items = $this->transferModel->getFilteredTransfers($filters, $perPage, $offset);
        $total = $this->transferModel->countFilteredTransfers($filters);

        // Load items for each transfer for line stats
        foreach ($items as $transfer) {
            if ($transfer->id !== null) {
                $transfer->items = $this->itemModel->getItemsByTransfer($transfer->id);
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
     * Fetch transfers (with line items) for the DataTables JSON endpoint.
     *
     * Same query/eager-loading as listTransfers() but without pagination math,
     * so the grid can receive the full filtered set in one request.
     *
     * @param array<string, mixed> $filters
     * @return list<StockTransferEntity>
     */
    public function getTransfersForDatatable(array $filters = [], int $limit = 1000): array
    {
        $limit = max(1, min(5000, $limit));
        $items = $this->transferModel->getFilteredTransfers($filters, $limit, 0);

        foreach ($items as $transfer) {
            if ($transfer->id !== null) {
                $transfer->items = $this->itemModel->getItemsByTransfer($transfer->id);
            }
        }

        return $items;
    }

    /**
     * Retrieve transfer with all associated lines and relational entities.
     */
    public function getTransferWithItems(int $id): ?StockTransferEntity
    {
        $transfer = $this->transferModel->findWithDetails($id);
        if ($transfer === null) {
            return null;
        }

        $transfer->items = $this->itemModel->getItemsByTransfer($id);

        return $transfer;
    }

    /**
     * Retrieve a transfer (with all associated lines) by its public hash_id.
     */
    public function getTransferByHashId(string $hashId): ?StockTransferEntity
    {
        $transfer = $this->transferModel->findByHashId($hashId);
        if ($transfer === null || $transfer->id === null) {
            return null;
        }

        return $this->getTransferWithItems((int) $transfer->id);
    }

    /**
     * Create a new stock transfer requisition in DRAFT status inside a DB transaction.
     *
     * @param array<string, mixed> $header
     * @param list<array<string, mixed>> $items
     */
    public function createRequisition(array $header, array $items, int $userId): StockTransferEntity
    {
        $sourceWarehouseId = (int) ($header['source_warehouse_id'] ?? 0);
        $targetWarehouseId = (int) ($header['target_warehouse_id'] ?? 0);
        $transferDate      = trim((string) ($header['transfer_date'] ?? date('Y-m-d H:i:s')));
        $notes             = isset($header['notes']) ? trim((string) $header['notes']) : null;

        if ($sourceWarehouseId <= 0 || $targetWarehouseId <= 0) {
            throw new InvalidArgumentException('Both source and target warehouses must be selected.');
        }

        if ($sourceWarehouseId === $targetWarehouseId) {
            throw new InvalidArgumentException('Source and Target warehouse cannot be the same location.');
        }

        // Validate warehouses are active
        $sourceWh = $this->warehouseModel->find($sourceWarehouseId);
        $targetWh = $this->warehouseModel->find($targetWarehouseId);

        if ($sourceWh === null || ! $sourceWh->isActive()) {
            throw new InvalidArgumentException('Source warehouse is either invalid or inactive.');
        }

        if ($targetWh === null || ! $targetWh->isActive()) {
            throw new InvalidArgumentException('Target warehouse is either invalid or inactive.');
        }

        if (empty($items)) {
            throw new InvalidArgumentException('A stock transfer must contain at least one item line.');
        }

        $transferNumber = $this->transferModel->generateTransferNumber();

        $this->db->transStart();

        try {
         $transfer = new StockTransferEntity([
             'hash_id'             => $this->generateHashId(),
             'transfer_number'     => $transferNumber,
             'source_warehouse_id' => $sourceWarehouseId,
             'target_warehouse_id' => $targetWarehouseId,
             'status'              => StockTransferStatus::DRAFT,
             'requested_by'        => $userId,
             'transfer_date'       => $transferDate,
             'notes'               => $notes,
             'truck_plate'         => isset($header['truck_plate']) ? trim((string) $header['truck_plate']) : null,
             'delivered_by'        => isset($header['delivered_by']) ? (int) ($header['delivered_by'] ?? 0) : null,
             'sr_number'           => isset($header['sr_number']) ? trim((string) $header['sr_number']) : null,
             'prepared_by'         => isset($header['prepared_by']) ? (int) ($header['prepared_by'] ?? 0) : null,
             'checked_by'          => isset($header['checked_by']) ? (int) ($header['checked_by'] ?? 0) : null,
             'issued_by'           => isset($header['issued_by']) ? (int) ($header['issued_by'] ?? 0) : null,
             'received_by'         => isset($header['received_by']) ? (int) ($header['received_by'] ?? 0) : null,
         ]);

            $insertedId = $this->transferModel->insert($transfer, true);
            if (! $insertedId) {
                $errors = implode(', ', $this->transferModel->errors());
                throw new RuntimeException("Failed to create transfer voucher: {$errors}");
            }

            $transferId = (int) $insertedId;

            // Insert line items
            $validItemsCount = 0;
            foreach ($items as $itemData) {
                $itemId       = (int) ($itemData['item_id'] ?? 0);
                $requestedQty = (float) ($itemData['requested_qty'] ?? 0.0);
                $binId        = ! empty($itemData['bin_id']) ? (int) $itemData['bin_id'] : null;

                if ($itemId <= 0 || $requestedQty <= 0.0) {
                    continue; // Skip blank or invalid rows
                }

             $line = new StockTransferItemEntity([
                 'stock_transfer_id' => $transferId,
                 'item_id'           => $itemId,
                 'requested_qty'     => $requestedQty,
                 'dispatched_qty'    => 0.00,
                 'received_qty'      => 0.00,
                 'bin_id'            => $binId,
                 'mfg_part_no'       => isset($itemData['mfg_part_no']) ? trim((string) $itemData['mfg_part_no']) : null,
                 'serial_number'     => isset($itemData['serial_number']) ? trim((string) $itemData['serial_number']) : null,
                 'unit_cost'         => isset($itemData['unit_cost']) ? (float) ($itemData['unit_cost'] ?? 0.0) : 0.0,
                 'total_cost'        => (isset($itemData['unit_cost']) ? (float) ($itemData['unit_cost'] ?? 0.0) : 0.0) * $requestedQty,
                 'remark'            => isset($itemData['remark']) ? trim((string) $itemData['remark']) : null,
             ]);

                if (! $this->itemModel->insert($line)) {
                    $errors = implode(', ', $this->itemModel->errors());
                    throw new RuntimeException("Failed to add transfer line item: {$errors}");
                }

                $validItemsCount++;
            }

            if ($validItemsCount === 0) {
                throw new InvalidArgumentException('At least one item with a valid positive requested quantity is required.');
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaction failed while saving stock requisition.');
            }

            return $this->getTransferWithItems($transferId) ?? $transfer;
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Update an existing stock transfer requisition in DRAFT status.
     *
     * @param int                  $id
     * @param array<string, mixed> $header
     * @param list<array<string, mixed>> $items
     * @param int                  $userId
     *
     * @throws InvalidArgumentException|RuntimeException|Throwable
     */
    public function updateRequisition(int $id, array $header, array $items, int $userId): StockTransferEntity
    {
        $transfer = $this->transferModel->find($id);
        if ($transfer === null) {
            throw new InvalidArgumentException("Stock Transfer #{$id} not found.");
        }

        if (! $transfer->isDraft()) {
            throw new InvalidArgumentException("Cannot edit transfer in '{$transfer->status}' status. Only draft transfers can be modified.");
        }

        $sourceWarehouseId = (int) ($header['source_warehouse_id'] ?? 0);
        $targetWarehouseId = (int) ($header['target_warehouse_id'] ?? 0);
        $transferDate      = (string) ($header['transfer_date'] ?? date('Y-m-d'));
        $truckPlate             = isset($header['truck_plate']) ? trim((string) $header['truck_plate']) : null;
        $notes             = isset($header['notes']) ? trim((string) $header['notes']) : null;

        if ($sourceWarehouseId <= 0 || $targetWarehouseId <= 0) {
            throw new InvalidArgumentException('Both source and target warehouses are required.');
        }

        if ($sourceWarehouseId === $targetWarehouseId) {
            throw new InvalidArgumentException('Source and destination warehouse cannot be identical.');
        }

        $sourceWh = $this->warehouseModel->find($sourceWarehouseId);
        $targetWh = $this->warehouseModel->find($targetWarehouseId);

        if ($sourceWh === null || ! $sourceWh->isActive()) {
            throw new InvalidArgumentException('Source warehouse is either invalid or inactive.');
        }

        if ($targetWh === null || ! $targetWh->isActive()) {
            throw new InvalidArgumentException('Target warehouse is either invalid or inactive.');
        }

        if (empty($items)) {
            throw new InvalidArgumentException('A stock transfer must contain at least one item line.');
        }

        $this->db->transStart();

        try {
             $transfer->fill([
                 'source_warehouse_id' => $sourceWarehouseId,
                 'target_warehouse_id' => $targetWarehouseId,
                 'transfer_date'       => $transferDate,
                 'notes'               => $notes,
                 'truck_plate'         => isset($header['truck_plate']) ? trim((string) $header['truck_plate']) : null,
                 'delivered_by'        => isset($header['delivered_by']) ? (int) ($header['delivered_by'] ?? 0) : null,
                 'sr_number'           => isset($header['sr_number']) ? trim((string) $header['sr_number']) : null,
                 'prepared_by'         => isset($header['prepared_by']) ? (int) ($header['prepared_by'] ?? 0) : null,
                 'checked_by'          => isset($header['checked_by']) ? (int) ($header['checked_by'] ?? 0) : null,
                 'issued_by'           => isset($header['issued_by']) ? (int) ($header['issued_by'] ?? 0) : null,
                 'received_by'         => isset($header['received_by']) ? (int) ($header['received_by'] ?? 0) : null,
             ]);

            if (! $this->transferModel->save($transfer)) {
                $errors = implode(', ', $this->transferModel->errors());
                throw new RuntimeException("Failed to update transfer voucher: {$errors}");
            }

            // Remove existing items and recreate
            $this->itemModel->deleteByTransfer($id);

            $validItemsCount = 0;
            foreach ($items as $itemData) {
                $itemId       = (int) ($itemData['item_id'] ?? 0);
                $requestedQty = (float) ($itemData['requested_qty'] ?? 0.0);
                $binId        = ! empty($itemData['bin_id']) ? (int) $itemData['bin_id'] : null;

                if ($itemId <= 0 || $requestedQty <= 0.0) {
                    continue;
                }

                 $line = new StockTransferItemEntity([
                     'stock_transfer_id' => $id,
                     'item_id'           => $itemId,
                     'requested_qty'     => $requestedQty,
                     'dispatched_qty'    => 0.00,
                     'received_qty'      => 0.00,
                     'bin_id'            => $binId,
                     'mfg_part_no'       => isset($itemData['mfg_part_no']) ? trim((string) $itemData['mfg_part_no']) : null,
                     'serial_number'     => isset($itemData['serial_number']) ? trim((string) $itemData['serial_number']) : null,
                     'unit_cost'         => isset($itemData['unit_cost']) ? (float) ($itemData['unit_cost'] ?? 0.0) : 0.0,
                     'total_cost'        => (isset($itemData['unit_cost']) ? (float) ($itemData['unit_cost'] ?? 0.0) : 0.0) * $requestedQty,
                     'remark'            => isset($itemData['remark']) ? trim((string) $itemData['remark']) : null,
                 ]);

                if (! $this->itemModel->insert($line)) {
                    $errors = implode(', ', $this->itemModel->errors());
                    throw new RuntimeException("Failed to add transfer line item: {$errors}");
                }

                $validItemsCount++;
            }

            if ($validItemsCount === 0) {
                throw new InvalidArgumentException('At least one item with a valid positive requested quantity is required.');
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaction failed while updating stock requisition.');
            }

            return $this->getTransferWithItems($id) ?? $transfer;
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Submit a Draft transfer requisition for Managerial Approval.
     * Transition: DRAFT -> REQUESTED
     */
    public function submitForApproval(int $id, int $userId): bool
    {
        $transfer = $this->transferModel->find($id);
        if ($transfer === null) {
            throw new InvalidArgumentException("Stock Transfer #{$id} not found.");
        }

        if (! StockTransferStatus::canTransition($transfer->status, StockTransferStatus::REQUESTED)) {
            throw new InvalidArgumentException("Cannot submit transfer for approval from '{$transfer->status}' status.");
        }

        $items = $this->itemModel->getItemsByTransfer($id);
        if (empty($items)) {
            throw new InvalidArgumentException('Cannot submit a stock transfer with no line items.');
        }

        $this->db->transStart();

        try {
            $this->transferModel->update($id, [
                'status' => StockTransferStatus::REQUESTED,
            ]);

            $this->db->transComplete();

            return $this->db->transStatus() !== false;
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Approve a Requested transfer.
     * Transition: REQUESTED -> APPROVED
     */
    public function approveTransfer(int $id, int $userId): bool
    {
        $transfer = $this->transferModel->find($id);
        if ($transfer === null) {
            throw new InvalidArgumentException("Stock Transfer #{$id} not found.");
        }

        if (! StockTransferStatus::canTransition($transfer->status, StockTransferStatus::APPROVED)) {
            throw new InvalidArgumentException("Cannot approve transfer from current status '{$transfer->status}'.");
        }

        $this->db->transStart();

        try {
            $this->transferModel->update($id, [
                'status'      => StockTransferStatus::APPROVED,
                'approved_by' => $userId,
            ]);

            $this->db->transComplete();

            return $this->db->transStatus() !== false;
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }


    /**
     * Return to Draft a Requested transfer with reason logging.
     * Transition: REQUESTED -> DRAFT
     */
    public function returnDraftTransfer(int $id, int $userId, string $reason): bool
    {
        $reason = trim($reason);
        if ($reason === '') {
            throw new InvalidArgumentException('A valid return to draft reason must be provided.');
        }

        $transfer = $this->transferModel->find($id);
        if ($transfer === null) {
            throw new InvalidArgumentException("Stock Transfer #{$id} not found.");
        }

        if (! StockTransferStatus::canTransition($transfer->status, StockTransferStatus::DRAFT)) {
            throw new InvalidArgumentException("Cannot return to draft transfer from current status '{$transfer->status}'.");
        }

        $timestamp   = date('Y-m-d H:i:s');
        $appendApprovalRemarks = trim((string) ($transfer->approval_remarks ?? ''));
        $appendApprovalRemarks .= "\n[RETURNED by User #{$userId} on {$timestamp}]: {$reason}";

        $this->db->transStart();

        try {
            $this->transferModel->update($id, [
                'status'      => StockTransferStatus::DRAFT,
                'approved_by' => $userId,
                'approval_remarks'       => trim($appendApprovalRemarks),
            ]);

            $this->db->transComplete();

            return $this->db->transStatus() !== false;
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }


    /**
     * Reject a Requested transfer with reason logging.
     * Transition: REQUESTED -> REJECTED
     */
    public function rejectTransfer(int $id, int $userId, string $reason): bool
    {
        $reason = trim($reason);
        if ($reason === '') {
            throw new InvalidArgumentException('A valid rejection reason must be provided.');
        }

        $transfer = $this->transferModel->find($id);
        if ($transfer === null) {
            throw new InvalidArgumentException("Stock Transfer #{$id} not found.");
        }

        if (! StockTransferStatus::canTransition($transfer->status, StockTransferStatus::REJECTED)) {
            throw new InvalidArgumentException("Cannot reject transfer from current status '{$transfer->status}'.");
        }

        $timestamp   = date('Y-m-d H:i:s');
        $appendApprovalRemarks = trim((string) ($transfer->approval_remarks ?? ''));
        $appendApprovalRemarks .= "\n[REJECTED by User #{$userId} on {$timestamp}]: {$reason}";

        $this->db->transStart();

        try {
            $this->transferModel->update($id, [
                'status'      => StockTransferStatus::REJECTED,
                'approved_by' => $userId,
                'approval_remarks'       => trim($appendApprovalRemarks),
            ]);

            $this->db->transComplete();

            return $this->db->transStatus() !== false;
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Execute Dispatch of items from the source warehouse.
     * Transition: APPROVED -> DISPATCHED
     * Updates dispatched quantities and deducts inventory from source warehouse.
     *
     * @param list<array{item_line_id: int, dispatched_qty: float}> $dispatchedItems
     */
    public function executeDispatch(int $id, array $dispatchedItems, int $userId): bool
    {
        $transfer = $this->transferModel->find($id);
        if ($transfer === null) {
            throw new InvalidArgumentException("Stock Transfer #{$id} not found.");
        }

        if (! StockTransferStatus::canTransition($transfer->status, StockTransferStatus::DISPATCHED)) {
            throw new InvalidArgumentException("Cannot dispatch transfer from current status '{$transfer->status}'.");
        }

        $this->db->transStart();

        try {
            $existingLines = $this->itemModel->getItemsByTransfer($id);
            $linesMap      = [];
            foreach ($existingLines as $line) {
                if ($line->id !== null) {
                    $linesMap[$line->id] = $line;
                }
            }

            foreach ($dispatchedItems as $disp) {
                $lineId = (int) ($disp['item_line_id'] ?? 0);
                $qty    = (float) ($disp['dispatched_qty'] ?? 0.0);

                if (! isset($linesMap[$lineId])) {
                    continue;
                }

                $line = $linesMap[$lineId];
                if ($qty < 0.0) {
                    throw new InvalidArgumentException("Dispatched quantity for line #{$lineId} cannot be negative.");
                }

                // Update line dispatched quantity
                $this->itemModel->update($lineId, [
                    'dispatched_qty' => $qty,
                ]);

                // Deduct stock balance from source warehouse
                $this->adjustStockBalance(
                    itemId: $line->item_id,
                    warehouseId: $transfer->source_warehouse_id,
                    quantityChange: -$qty,
                    binId: $line->bin_id,
                );
            }

            // Mark transfer as DISPATCHED
            $this->transferModel->update($id, [
                'status' => StockTransferStatus::DISPATCHED,
            ]);

            $this->db->transComplete();

            return $this->db->transStatus() !== false;
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Execute Receiving of items into the target warehouse.
     * Transition: DISPATCHED -> RECEIVED
     * Includes variance tracking against dispatched quantities and updates destination stock.
     *
     * @param list<array{item_line_id: int, received_qty: float, bin_id?: int|null}> $receivedItems
     */
    public function executeReceiving(int $id, array $receivedItems, int $userId): bool
    {
        $transfer = $this->transferModel->find($id);
        if ($transfer === null) {
            throw new InvalidArgumentException("Stock Transfer #{$id} not found.");
        }

        if (! StockTransferStatus::canTransition($transfer->status, StockTransferStatus::RECEIVED)) {
            throw new InvalidArgumentException("Cannot receive transfer from current status '{$transfer->status}'.");
        }

        $this->db->transStart();

        try {
            $existingLines = $this->itemModel->getItemsByTransfer($id);
            $linesMap      = [];
            foreach ($existingLines as $line) {
                if ($line->id !== null) {
                    $linesMap[$line->id] = $line;
                }
            }

            $variancesLogged = [];

            foreach ($receivedItems as $rec) {
                $lineId = (int) ($rec['item_line_id'] ?? 0);
                $qty    = (float) ($rec['received_qty'] ?? 0.0);
                $binId  = isset($rec['bin_id']) && $rec['bin_id'] !== '' ? (int) $rec['bin_id'] : null;

                if (! isset($linesMap[$lineId])) {
                    continue;
                }

                $line = $linesMap[$lineId];
                if ($qty < 0.0) {
                    throw new InvalidArgumentException("Received quantity for line #{$lineId} cannot be negative.");
                }

                // Check variance against dispatched quantity
                $variance = round((float) $line->dispatched_qty - $qty, 2);
                if (abs($variance) > 0.0001) {
                    $variancesLogged[] = "Item #{$line->item_id}: Dispatched {$line->dispatched_qty}, Received {$qty} (Variance: {$variance})";
                }

                // Update line received quantity & target bin
                $updateData = ['received_qty' => $qty];
                if ($binId !== null) {
                    $updateData['bin_id'] = $binId;
                }

                $this->itemModel->update($lineId, $updateData);

                // Add stock balance to target warehouse
                $this->adjustStockBalance(
                    itemId: $line->item_id,
                    warehouseId: $transfer->target_warehouse_id,
                    quantityChange: +$qty,
                    binId: $binId,
                );
            }

            // Append variance approval_remarks if discrepancies detected
            $approvalRemarks = trim((string) ($transfer->approval_remarks ?? ''));
            if (! empty($variancesLogged)) {
                $approvalRemarks .= "\n[RECEIVING VARIANCE LOG]: " . implode('; ', $variancesLogged);
            }

            $this->transferModel->update($id, [
                'status' => StockTransferStatus::RECEIVED,
                'approval_remarks'  => trim($approvalRemarks),
            ]);

            $this->db->transComplete();

            return $this->db->transStatus() !== false;
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Delete a requisition (Allowed only in DRAFT status).
     */
    public function deleteRequisition(int $id, int $userId): bool
    {
        $transfer = $this->transferModel->find($id);
        if ($transfer === null) {
            throw new InvalidArgumentException("Stock Transfer #{$id} not found.");
        }

        if (! $transfer->isDraft()) {
            throw new InvalidArgumentException("Only Draft vouchers can be deleted. Current status is '{$transfer->status}'.");
        }

        $this->db->transStart();

        try {
            $this->itemModel->deleteByTransfer($id);
            $deleted = (bool) $this->transferModel->delete($id);

            $this->db->transComplete();

            return $deleted && $this->db->transStatus() !== false;
        } catch (Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Fetch list of inventory items for line addition dropdowns.
     *
     * @return list<array{id: int, code: string, title: string, current_quantity: float}>
     */
    public function getAvailableItems(): array
    {
        if (! $this->db->tableExists('items')) {
            return [];
        }

        return $this->db->table('items')
            ->select('id, code, title, COALESCE(current_quantity, 0) AS current_quantity')
            ->where('deleted_at', null)
            ->orderBy('title', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Adjust stock balance in item_location_balances table safely.
     */
    private function adjustStockBalance(int $itemId, int $warehouseId, float $quantityChange, ?int $binId = null): void
    {
        if (! $this->db->tableExists('item_location_balances')) {
            return;
        }

        $builder = $this->db->table('item_location_balances');
        $existing = $builder
            ->where('item_id', $itemId)
            ->where('warehouse_location_id', $warehouseId)
            ->get()
            ->getRow();

        if ($existing !== null) {
            $this->db->table('item_location_balances')
                ->where('item_id', $itemId)
                ->where('warehouse_location_id', $warehouseId)
                ->set('current_stock', 'current_stock + ' . $quantityChange, false)
                ->set('updated_at', date('Y-m-d H:i:s'))
                ->update();
        } else {
            $this->db->table('item_location_balances')->insert([
                'item_id'               => $itemId,
                'warehouse_location_id' => $warehouseId,
                'current_stock'         => max(0.0, $quantityChange),
                'created_at'            => date('Y-m-d H:i:s'),
                'updated_at'            => date('Y-m-d H:i:s'),
            ]);
        }
    }

    /**
     * Generate unique hash ID
     */
    public function generateHashId(): string
    {
        return bin2hex(random_bytes(9));
    }


}
