<?php
namespace App\Modules\Purchasing\Services;

use App\Modules\Purchasing\Models\GoodsReceivingModel;
use App\Modules\Purchasing\Models\GoodsReceivingItemModel;
use App\Modules\Purchasing\Models\PurchaseOrderModel;
use App\Modules\Purchasing\Models\PurchaseOrderItemModel;
use App\Modules\Purchasing\Constants\GoodsReceivingStatus;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Items\Models\ItemLedgerModel;
use App\Modules\Inventory\Models\WarehouseLocationModel;
use App\Modules\Purchasing\Models\SupplierModel;
use Bonfire\Users\Models\UserModel;
use CodeIgniter\I18n\Time;
use Exception;

class GoodsReceivingService
{
    private GoodsReceivingModel $grvModel;
    private GoodsReceivingItemModel $grvItemModel;
    private PurchaseOrderModel $poModel;
    private PurchaseOrderItemModel $poItemModel;
    private ItemModel $itemModel;
    private ItemLedgerModel $itemLedgerModel;
    private WarehouseLocationModel $warehouseLocationModel;
    private SupplierModel $supplierModel;
    private UserModel $userModel;

    public function __construct(
        GoodsReceivingModel $grvModel,
        GoodsReceivingItemModel $grvItemModel,
        PurchaseOrderModel $poModel,
        PurchaseOrderItemModel $poItemModel,
        ItemModel $itemModel,
        ItemLedgerModel $itemLedgerModel,
        WarehouseLocationModel $warehouseLocationModel,
        SupplierModel $supplierModel,
        UserModel $userModel
    ) {
        $this->grvModel = $grvModel;
        $this->grvItemModel = $grvItemModel;
        $this->poModel = $poModel;
        $this->poItemModel = $poItemModel;
        $this->itemModel = $itemModel;
        $this->itemLedgerModel = $itemLedgerModel;
        $this->warehouseLocationModel = $warehouseLocationModel;
        $this->supplierModel = $supplierModel;
        $this->userModel = $userModel;
    }

    /**
     * Get GRVs with user-based filtering
     */
    public function getGRVsByUser(int $userId, bool $canViewAll = false): array
    {
        if ($canViewAll) {
            return $this->grvModel
                ->orderBy('created_at', 'DESC')
                ->findAll();
        }

        return $this->grvModel
            ->where('created_by', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Get GRV statistics
     */
    public function getGRVStatistics(int $userId, bool $canViewAll = false): array
    {
        $builder = $this->grvModel;
        
        if (!$canViewAll) {
            $builder = $builder->where('created_by', $userId);
        }

        return [
            'total' => $builder->countAllResults(),
            'draft' => $builder->where('status', GoodsReceivingStatus::DRAFT)->countAllResults(),
            'received' => $builder->where('status', GoodsReceivingStatus::RECEIVED)->countAllResults(),
            'approved' => $builder->where('status', GoodsReceivingStatus::APPROVED)->countAllResults(),
            'cancelled' => $builder->where('status', GoodsReceivingStatus::CANCELLED)->countAllResults(),
        ];
    }

    /**
     * Get single GRV by hash ID with all related data
     */
    public function getGRVByHash(string $hashId): ?object
    {
        return $this->grvModel->getGRVByHashId($hashId);
    }

    /**
     * Get GRV with all details for display
     */
    public function getGRVDetails(string $hashId): array
    {
        $grv = $this->getGRVByHash($hashId);
        if (!$grv) {
            return [
                'grv' => null,
                'items' => [],
                'supplier' => null,
                'purchaseOrder' => null,
                'creator' => null,
            ];
        }

        return [
            'grv' => $grv,
            'items' => $this->grvItemModel->getItemsForGRV($grv->id),
            'supplier' => $this->supplierModel->find($grv->supplier_id),
            'purchaseOrder' => $this->poModel->find($grv->purchase_order_id),
            'creator' => $this->userModel->find($grv->created_by),
            'grandTotal' => $this->grvModel->getGrandTotalAmount($grv->id),
        ];
    }

    /**
     * Get GRV items
     */
    public function getGRVItems(int $grvId): array
    {
        return $this->grvItemModel->getItemsForGRV($grvId);
    }

    /**
     * Validation rules for GRV
     */
    protected function validationRules(): array
    {
        return [
            'supplier_id' => ['label' => 'Supplier', 'rules' => 'required|integer'],
            'receipt_date' => ['label' => 'Receipt date', 'rules' => 'required|valid_date'],
            'reference_number' => ['label' => 'GRV number', 'rules' => 'required'],
            'itemid.*' => ['label' => 'Item', 'rules' => 'required|integer'],
            'receivedquantity.*' => ['label' => 'Received quantity', 'rules' => 'required|numeric|greater_than[0]'],
            'itemunitprice.*' => ['label' => 'Unit price', 'rules' => 'required|numeric|greater_than[0]'],
            'warehouselocation.*' => ['label' => 'Warehouse', 'rules' => 'required|integer'],
        ];
    }

    /**
     * Validate and save GRV
     */
    public function validateAndSave(array $postData, ?int $grvId = null): array
    {
        $validation = \Config\Services::validation();
        $validation->setRules($this->validationRules());

        if (!$validation->withRequest(service('request'))->run()) {
            return [
                'success' => false,
                'errors' => $validation->getErrors()
            ];
        }

        // Process items
        $items = [];
        $itemIds = $postData['itemid'] ?? [];
        $descriptions = $postData['itemdescription'] ?? [];
        $vehicleId = $postData['vehicleid'] ?? [];
        $quantities = $postData['receivedquantity'] ?? [];
        $unitPrices = $postData['itemunitprice'] ?? [];
        $taxRate = $postData['itemtaxrateamount'] ?? [];
        $taxAmount = $postData['itemlinetaxamount'] ?? [];        
        $warehouseLocations = $postData['warehouselocation'] ?? [];
        $uoms = $postData['itemunitofmeasure'] ?? [];

        foreach ($itemIds as $index => $itemId) {
            if (empty($itemId)) continue;
            
            $quantity = (float) ($quantities[$index] ?? 0);
            if ($quantity <= 0) continue;

            $vehicleIdValue = null;
            if (isset($vehicleId[$index]) && $vehicleId[$index] !== '' && $vehicleId[$index] !== null) {
                $vehicleIdValue = (int)$vehicleId[$index];
            }              

            $items[] = [
                'item_id' => $itemId,
                'item_description' => $descriptions[$index] ?? '',
                'po_item_id' => null,
                'vehicle_id' => $vehicleIdValue,
                'quantity_ordered' => $quantity,
                'quantity_received' => $quantity,
                'unit_price' => (float) ($unitPrices[$index] ?? 0),
                'tax_rate' => (float) ($taxRate[$index] ?? 0),
                'line_tax_amount' => (float) ($taxAmount[$index] ?? 0),
                'warehouse_location_id' => $warehouseLocations[$index] ?? null,
                'unit_of_measure' => $uoms[$index] ?? 'PCS',
                'item_code' => $postData['itemcode'][$index] ?? '',
            ];
        }

        if (empty($items)) {
            return ['success' => false, 'message' => 'Please add at least one item with quantity.'];
        }

        $grvData = [
            'supplier_id' => $postData['supplier_id'],
            'receipt_date' => $postData['receipt_date'],
            'purchase_order_id' => $postData['purchase_order_id'] ?? null,
            'terms' => $postData['terms'] ?? null,
            'memos' => $postData['memos'] ?? null,
            'items' => $items,
            'status' => $postData['status'] ?? GoodsReceivingStatus::DRAFT,
        ];

        return $this->saveGRV($grvData, $grvId);
    }

    /**
     * Create or update GRV
     */
    public function saveGRV(array $data, ?int $grvId = null): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Validate if editable
            if ($grvId) {
                $existing = $this->grvModel->find($grvId);
                if ($existing && !GoodsReceivingStatus::isEditable($existing->status)) {
                    throw new Exception('GRV cannot be modified. Current status: ' . $existing->status);
                }
            }

            // Calculate totals
            $totals = $this->calculateTotals($data['items'] ?? []);

            // Prepare GRV data
            $grvData = $this->prepareGRVData($data, $totals);

            // For new GRVs, generate hash_id and reference_number
            $isNew = empty($grvId);
            $newHashId = null;

            if ($isNew) {
                $newHashId = $this->generateHashId();
                $newReferenceNumber = $this->generateReferenceNumber('goods_receiving');

                $grvData['hash_id'] = $newHashId;
                $grvData['reference_number'] = $newReferenceNumber;
                $grvData['created_by'] = auth()->id();
                $grvData['created_at'] = Time::now()->toDateTimeString();

                $documentId = $this->grvModel->insert($grvData, true);
            } else {
                // For updates
                $this->grvModel->update($grvId, $grvData);
                $documentId = $grvId;

                $existing = $this->grvModel->find($grvId);
                $newHashId = $existing->hash_id ?? null;
            }

            // Save items
            if (isset($data['items']) && is_array($data['items'])) {
                $this->saveGRVItems($documentId, $data['items']);
            }

            // Recalculate totals after items saved
            $this->grvModel->recalculateTotals($documentId);

            if ($db->transStatus() === false) {
                $db->transRollback();
                return ['success' => false, 'message' => 'Database transaction failed'];
            }

            $db->transComplete();

            return [
                'success' => true,
                'grv_id' => $documentId,
                'hash_id' => $newHashId,
            ];

        } catch (Exception $e) {
            $db->transRollback();
            log_message('error', 'GRV save failed: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Calculate totals from items
     */
    private function calculateTotals(array $items): array
    {
        $subTotal = 0;
        $taxAmount = 0;

        foreach ($items as $item) {
            $quantity = (float) ($item['quantity_received'] ?? 0);
            $unitPrice = (float) ($item['unit_price'] ?? 0);
            $taxRate = (float) ($item['tax_rate'] ?? 0);

            $lineTotal = $unitPrice * $quantity;
            $lineTax = $lineTotal * $taxRate;

            $subTotal += $lineTotal;
            $taxAmount += $lineTax;
        }

        return [
            'sub_total' => $subTotal,
            'tax_amount' => $taxAmount,
            'grand_total' => $subTotal + $taxAmount,
        ];
    }

    /**
     * Prepare GRV data for saving
     */
    private function prepareGRVData(array $data, array $totals): array
    {
        return [
            'supplier_id' => $data['supplier_id'] ?? null,
            'purchase_order_id' => $data['purchase_order_id'] ?? null,
            'receipt_date' => $data['receipt_date'] ?? Time::now()->toDateString(),
            'sub_total_amount' => $totals['sub_total'],
            'tax_amount' => $totals['tax_amount'],
            'grand_total_amount' => $totals['grand_total'],
            'status' => $data['status'] ?? GoodsReceivingStatus::DRAFT,
            'terms' => $data['terms'] ?? null,
            'memos' => $data['memos'] ?? null,
            'updated_at' => Time::now()->toDateTimeString(),
            'updated_by' => auth()->id(),
        ];
    }

    /**
     * Save GRV items
     */
    private function saveGRVItems(int $documentId, array $items): void
    {
        // Delete existing items
        $this->grvItemModel->where('grv_id', $documentId)->delete();

        foreach ($items as $item) {
            if (empty($item['item_id'])) {
                continue;
            }

            $quantity = (float) ($item['quantity_received'] ?? 0);
            $unitPrice = (float) ($item['unit_price'] ?? 0);
            $taxRate = (float) ($item['tax_rate'] ?? 0);

            $lineTotal = $unitPrice * $quantity;
            $lineTax = $lineTotal * $taxRate;

            $itemData = [
                'grv_id' => $documentId,
                'po_item_id' => null,
                'item_id' => $item['item_id'],
                'item_code' => $item['item_code'] ?? '',
                'item_description' => $item['item_description'] ?? '',
                'vehicle_id' => $item['vehicle_id'] ?? null,
                'quantity_ordered' => $item['quantity_ordered'] ?? 0,
                'quantity_received' => $quantity,
                'quantity_accepted' => $quantity, // Default: all accepted
                'quantity_rejected' => 0,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'tax_rate' => $taxRate,
                'line_tax_amount' => $lineTax,
                'unit_of_measure' => $item['unit_of_measure'] ?? '',
                'warehouse_location_id' => $item['warehouse_location_id'] ?? null,
                'quality_status' => 'pending',
            ];

            $this->grvItemModel->insert($itemData);
        }
    }

    /**
     * Process GRV approval (update inventory)
     */
    public function approveGRV(int $grvId, int $userId): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $grv = $this->grvModel->find($grvId);
            if (!$grv) {
                throw new Exception('GRV not found');
            }

            if ($grv->status === GoodsReceivingStatus::APPROVED) {
                throw new Exception('GRV is already approved');
            }

            if (!GoodsReceivingStatus::canApprove($grv->status)) {
                throw new Exception('GRV cannot be approved. Current status: ' . $grv->status);
            }

            // Get items
            $items = $this->grvItemModel->getItemsForGRV($grvId);
            if (empty($items)) {
                throw new Exception('No items found in this GRV');
            }

            // Process the goods receipt
            $inventoryService = new \App\Modules\InventoryTransactions\Services\InventoryTransactionService();
            $result = $inventoryService->processGoodsReceipt(
                $grvId,
                $items,
                "GRV-" . $grv->reference_number
            );            

            // Process inventory updates
            //$this->processInventory($grvId, $items);

            // Update GRV status
            $this->grvModel->update($grvId, [
                'status' => GoodsReceivingStatus::APPROVED,
                'approved_by' => $userId,
                'approved_at' => Time::now()->toDateTimeString(),
                'updated_at' => Time::now()->toDateTimeString(),
            ]);

            // Update PO status ( NO NEED for now)
           /* if ($grv->purchase_order_id) {
                $this->updatePurchaseOrderStatus($grv->purchase_order_id);
            }*/

            if ($db->transStatus() === false) {
                $db->transRollback();
                return ['success' => false, 'message' => 'Database transaction failed'];
            }

            $db->transComplete();

            return ['success' => true, 'message' => 'GRV approved successfully'];

        } catch (Exception $e) {
            $db->transRollback();
            log_message('error', 'GRV approval failed: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Process inventory updates
     */
    private function processInventory(int $grvId, array $items): void
    {

        foreach ($items as $item) {
            // Add to inventory
            $this->itemModel->addStock(
                $item->item_id,
                $item->quantity_received,
                $item->warehouse_location_id ?? null
            );

            // Add to ledger
            $this->itemLedgerModel->insert([
                'item_id' => $item->item_id,
                'transaction_type' => 'goods_receiving',
                'reference_id' => $grvId,
                'reference_type' => 'goods_receiving',
                'quantity' => $item->quantity_received,
                'unit_price' => $item->unit_price,
                'total_amount' => $item->quantity_received * $item->unit_price,
                'warehouse_location_id' => $item->warehouse_location_id ?? null,
                'created_by' => auth()->id(),
                'created_at' => Time::now()->toDateTimeString(),
            ]);
        }

        
    }

    /**
     * Update purchase order status
     */
    private function updatePurchaseOrderStatus(int $poId): void
    {
        $po = $this->poModel->find($poId);
        if (!$po) return;

        $poItems = $this->poItemModel->where('purchase_order_id', $poId)->findAll();
        $totalItems = count($poItems);
        $receivedItems = 0;

        foreach ($poItems as $item) {
            // Check if all quantity is received
            $grvItems = $this->grvItemModel
                ->where('po_item_id', $item->id)
                ->where('grv_id', $poId)
                ->findAll();
            
            $totalReceived = 0;
            foreach ($grvItems as $grvItem) {
                $totalReceived += $grvItem->quantity_received;
            }

            if ($totalReceived >= $item->quantity_ordered) {
                $receivedItems++;
            }
        }

        $newStatus = $receivedItems === $totalItems 
            ? GoodsReceivingStatus::FULLY_RECEIVED 
            : GoodsReceivingStatus::PARTIALLY_RECEIVED;

        $this->poModel->update($poId, [
            'approval_status' => $newStatus,
            'updated_at' => Time::now()->toDateTimeString(),
        ]);
    }

    /**
     * Generate unique hash ID
     */
    public function generateHashId(): string
    {
        return bin2hex(random_bytes(9));
    }

    /**
     * Generate reference number
     */
    public function generateReferenceNumber(string $type = 'goods_receiving'): string
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $query = $db->table('purchasing_number_tracker')
            ->where(['type' => $type])
            ->get();

        if ($query->getNumRows() > 0) {
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;
            $db->table('purchasing_number_tracker')
                ->where(['type' => $type])
                ->update(['last_number' => $newNumber]);
        } else {
            $newNumber = 1;
            $db->table('purchasing_number_tracker')->insert([
                'type' => $type,
                'last_number' => $newNumber,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Failed to generate reference number');
        }

        return sprintf('%07d', $newNumber);
    }

    /**
     * Get filtered GRVs for DataTables
     */
    public function getFilteredGRVs(array $filters): array
    {
        return $this->grvModel->getGRVsByFilters($filters);
    }

    /**
     * Delete GRV
     */
    public function deleteGRV(int $grvId): bool
    {
        $grv = $this->grvModel->find($grvId);
        if (!$grv || $grv->status === GoodsReceivingStatus::APPROVED) {
            return false;
        }

        $this->grvItemModel->where('grv_id', $grvId)->delete();
        return $this->grvModel->delete($grvId);
    }

    /**
     * Search suppliers for autocomplete
     */
    public function searchSuppliers(string $searchTerm)
    {
        return $this->supplierModel->searchSuppliers($searchTerm);
    }

    /**
     * Search items for autocomplete
     */
    public function searchItems(string $searchTerm)
    {
        return $this->itemModel->searchItems($searchTerm);
    }

    /**
     * Search items for autocomplete
     */
    public function getItemDetails(string $searchTerm)
    {
        return $this->itemModel->getItemByCode($searchTerm);
    }

}