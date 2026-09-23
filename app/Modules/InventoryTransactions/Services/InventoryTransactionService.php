<?php

namespace App\Modules\InventoryTransactions\Services;

use App\Modules\Purchasing\Models\StoreIssueModel;
use App\Modules\Purchasing\Models\StoreIssueItemModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Items\Models\ItemLedgerModel;
use App\Modules\InventoryTransactions\Models\InventoryTransactionsModel;

class InventoryTransactionService
{
    protected $sivModel;
    protected $sivItemModel;
    protected $itemModel;
    protected $itemLedgerModel;  
    protected $inventoryTransactionModel;  

    // Transaction type constants
    const TYPE_PURCHASE = 'purchase';
    const TYPE_SALE = 'sale';
    const TYPE_ADJUSTMENT = 'adjustment';
    const TYPE_TRANSFER = 'transfer';
    const TYPE_RETURN = 'return';
    const TYPE_RECEIPT = 'receipt';
    const TYPE_ISSUE = 'issue';
    
    public function __construct()
    {
        $this->sivModel = new StoreIssueModel();
        $this->sivItemModel = new StoreIssueItemModel();
        $this->itemModel = new ItemModel();
        $this->inventoryTransactionModel = new InventoryTransactionsModel();
        $this->itemLedgerModel = new ItemLedgerModel();        
    }

       
    /**
     * Process Goods Receiving Note (GRN) - Stock IN
     */
    public function processGoodsReceipt($grnId, $items, $referenceNumber)
    {
        try {
            // Debug: Log the items to see what's being passed
            log_message('debug', 'GRV Items: ' . print_r($items, true));
            
            foreach ($items as $item) {
                // Ensure we have the quantity field
                $quantity = is_object($item) ? $item->quantity_received : ($item['quantity_received'] ?? 0);
                
                if ($quantity <= 0) {
                    continue; // Skip zero quantity items
                }
                
                // Get item ID - handle both object and array
                $itemId = is_object($item) ? $item->item_id : ($item['item_id'] ?? 0);
                
                // Get warehouse location - with fallback
                $warehouseLocationId = is_object($item) ? 
                    ($item->warehouse_location_id ?? 1) : 
                    ($item['warehouse_location_id'] ?? 1);
                
                // Increase stock
                $stockUpdated = $this->updateItemStock($itemId, $quantity, 'add');
                
                if (!$stockUpdated) {
                    throw new \Exception("Failed to update stock for item ID: {$itemId}");
                }
                
                // Create inventory transaction
                $transactionData = [
                    'item_id' => $itemId,
                    'quantity' => $quantity, // Positive for stock in
                    'transaction_type' => self::TYPE_PURCHASE,
                    'reference_id' => $grnId,
                    'reference' => $referenceNumber,
                    'transaction_date' => date('Y-m-d H:i:s'),
                    'remarks' => "Goods Receipt Voucher #{$referenceNumber}"
                    //'warehouse_location_id' => $warehouseLocationId
                ];
                
                $transactionCreated = $this->createTransaction($transactionData);
                
                if (!$transactionCreated) {
                    throw new \Exception("Failed to create transaction for item ID: {$itemId}");
                }
                
                // Create ledger entry
                $ledgerData = [
                    'item_id' => $itemId,
                    'warehouse_location_id' => $warehouseLocationId,
                    'movement_type' => 'Receipt',
                    'quantity' => $quantity,
                    'source_document' => $referenceNumber,
                    'reference_id' => $grnId
                ];
                
                $ledgerCreated = $this->createLedgerEntry($ledgerData);
                
                if (!$ledgerCreated) {
                    throw new \Exception("Failed to create ledger entry for item ID: {$itemId}");
                }
            }
            
            return ['success' => true, 'message' => 'Goods received successfully'];
        } catch (\Exception $e) {
            // Log the error properly
            log_message('error', 'GRV Processing Error: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Process Stock Transfer (Between Warehouses)
     */
    public function processStockTransfer($transferId, $items, $referenceNumber, $sourceLocationId, $destinationLocationId)
    {
        try {
            foreach ($items as $item) {
                // Check sufficient stock at source
                $currentStock = $this->getCurrentStock($item->item_id, $sourceLocationId);
                if ($currentStock < $item->quantity) {
                    return [
                        'success' => false,
                        'message' => "Insufficient stock for item {$item->item_code} at source location"
                    ];
                }
                
                // Deduct from source location
                $this->updateLocationStock($item->item_id, $sourceLocationId, -$item->quantity);
                
                // Add to destination location
                $this->updateLocationStock($item->item_id, $destinationLocationId, $item->quantity);
                
                // Update global item stock (if tracking total across locations)
                $this->updateItemStock($item->item_id, 0, 'no_change'); // Total stock remains same
                
                // Create transfer transaction
                $this->createTransaction([
                    'item_id' => $item->item_id,
                    'quantity' => -$item->quantity, // Negative for outgoing
                    'transaction_type' => self::TYPE_TRANSFER,
                    'reference_id' => $transferId,
                    'reference' => $referenceNumber,
                    'transaction_date' => date('Y-m-d'),
                    'remarks' => "Transfer from location {$sourceLocationId} to {$destinationLocationId}"
                ]);
                
                // Create ledger entries for both locations
                // Outgoing ledger
                $this->createLedgerEntry([
                    'item_id' => $item->item_id,
                    'warehouse_location_id' => $sourceLocationId,
                    'movement_type' => 'Transfer Out',
                    'quantity' => -$item->quantity,
                    'source_document' => $referenceNumber,
                    'reference_id' => $transferId
                ]);
                
                // Incoming ledger
                $this->createLedgerEntry([
                    'item_id' => $item->item_id,
                    'warehouse_location_id' => $destinationLocationId,
                    'movement_type' => 'Transfer In',
                    'quantity' => $item->quantity,
                    'source_document' => $referenceNumber,
                    'reference_id' => $transferId
                ]);
            }
            
            return ['success' => true, 'message' => 'Stock transfer completed successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Process Stock Adjustment (Add or Remove)
     */
    public function processStockAdjustment($adjustmentId, $items, $referenceNumber, $adjustmentType = 'manual')
    {
        try {
            foreach ($items as $item) {
                $quantityChange = $item->new_quantity - $item->old_quantity;
                
                if ($quantityChange != 0) {
                    // Update stock
                    $operation = $quantityChange > 0 ? 'add' : 'subtract';
                    $this->updateItemStock($item->item_id, abs($quantityChange), $operation);
                    
                    // Create adjustment transaction
                    $this->createTransaction([
                        'item_id' => $item->item_id,
                        'quantity' => $quantityChange,
                        'transaction_type' => self::TYPE_ADJUSTMENT,
                        'reference_id' => $adjustmentId,
                        'reference' => $referenceNumber,
                        'transaction_date' => date('Y-m-d'),
                        'remarks' => "Stock adjustment: {$item->reason} (Old: {$item->old_quantity}, New: {$item->new_quantity})"
                    ]);
                    
                    // Create ledger entry
                    $this->createLedgerEntry([
                        'item_id' => $item->item_id,
                        'warehouse_location_id' => $item->warehouse_location_id ?? 1,
                        'movement_type' => 'Adjustment',
                        'quantity' => $quantityChange,
                        'source_document' => $referenceNumber,
                        'reference_id' => $adjustmentId
                    ]);
                }
            }
            
            return ['success' => true, 'message' => 'Stock adjustment completed successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Process Sales Invoice (Stock OUT)
     */
    public function processSalesInvoice($invoiceId, $items, $referenceNumber, $customerId = null)
    {
        try {
            // Check stock availability first
            foreach ($items as $item) {
                $currentStock = $this->getCurrentStock($item->item_id);
                if ($currentStock < $item->quantity) {
                    return [
                        'success' => false,
                        'message' => "Insufficient stock for item {$item->item_code}. Available: {$currentStock}, Requested: {$item->quantity}"
                    ];
                }
            }
            
            // Process all items
            foreach ($items as $item) {
                // Deduct stock
                $this->updateItemStock($item->item_id, $item->quantity, 'subtract');
                
                // Create sales transaction
                $this->createTransaction([
                    'item_id' => $item->item_id,
                    'quantity' => -$item->quantity, // Negative for sale
                    'transaction_type' => self::TYPE_SALE,
                    'reference_id' => $invoiceId,
                    'reference' => $referenceNumber,
                    'transaction_date' => date('Y-m-d'),
                    'remarks' => "Sale to customer #{$customerId} via Invoice {$referenceNumber}"
                ]);
                
                // Create ledger entry
                $this->createLedgerEntry([
                    'item_id' => $item->item_id,
                    'warehouse_location_id' => $item->warehouse_location_id ?? 1,
                    'movement_type' => 'Sale',
                    'quantity' => -$item->quantity,
                    'source_document' => $referenceNumber,
                    'reference_id' => $invoiceId
                ]);
            }
            
            return ['success' => true, 'message' => 'Sales invoice processed successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Process Purchase Return (Stock IN - negative sale)
     */
    public function processPurchaseReturn($returnId, $items, $referenceNumber)
    {
        try {
            foreach ($items as $item) {
                // Add back to stock
                $this->updateItemStock($item->item_id, $item->quantity, 'add');
                
                // Create return transaction
                $this->createTransaction([
                    'item_id' => $item->item_id,
                    'quantity' => $item->quantity, // Positive for return
                    'transaction_type' => self::TYPE_RETURN,
                    'reference_id' => $returnId,
                    'reference' => $referenceNumber,
                    'transaction_date' => date('Y-m-d'),
                    'remarks' => "Purchase return #{$referenceNumber}"
                ]);
                
                // Create ledger entry
                $this->createLedgerEntry([
                    'item_id' => $item->item_id,
                    'warehouse_location_id' => $item->warehouse_location_id ?? 1,
                    'movement_type' => 'Return',
                    'quantity' => $item->quantity,
                    'source_document' => $referenceNumber,
                    'reference_id' => $returnId
                ]);
            }
            
            return ['success' => true, 'message' => 'Purchase return processed successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Helper: Update item stock (global)
     */
    protected function updateItemStock($itemId, $quantity, $operation)
    {
        try {
            $item = $this->itemModel->find($itemId);
            
            if (!$item) {
                log_message('error', "Item not found for ID: {$itemId}");
                return false;
            }
            
            $currentStock = $item->current_quantity ?? 0;
            
            if ($operation == 'add') {
                $newStock = $currentStock + $quantity;
            } elseif ($operation == 'subtract') {
                $newStock = max(0, $currentStock - $quantity);
            } else {
                return true;
            }
            
            // Debug: Log stock changes
            log_message('debug', "Updating stock: Item {$itemId}, Current: {$currentStock}, New: {$newStock}, Operation: {$operation}, Quantity: {$quantity}");
            
            $result = $this->itemModel->update($itemId, [
                'current_quantity' => $newStock,
                'quantity' => $newStock
            ]);
            
            if (!$result) {
                log_message('error', "Failed to update item stock: " . print_r($this->itemModel->errors(), true));
            }
            
            return $result;
            
        } catch (\Exception $e) {
            log_message('error', 'updateItemStock error: ' . $e->getMessage());
            return false;
        }
    }


    /**
     * Helper: Update location-specific stock (for multi-warehouse)
     */
    protected function updateLocationStock($itemId, $locationId, $quantity)
    {
        // This would update a warehouse_stock table if you have one
        // For now, update global stock if no location tracking
        if ($quantity > 0) {
            $this->updateItemStock($itemId, $quantity, 'add');
        } elseif ($quantity < 0) {
            $this->updateItemStock($itemId, abs($quantity), 'subtract');
        }
        
        return true;
    }    


    
    /**
     * Process inventory deduction for approved SIV
     * 
     * @param int $sivId The SIV ID
     * @return array Result with status and message
     */
    public function processInventoryDeduction($sivId)
    {
        try {
            // Get SIV details
            $siv = $this->sivModel->find($sivId);
            
            if (!$siv) {
                return [
                    'success' => false,
                    'message' => 'Store Issue Voucher not found.'
                ];
            }
            
            // Check if already approved
            if ($siv->status === 'approved') {
                return [
                    'success' => false,
                    'message' => 'This SIV has already been approved.'
                ];
            }
            
            // Get all items
            $items = $this->sivItemModel->getItemsForSIV($sivId);
            
            if (empty($items)) {
                return [
                    'success' => false,
                    'message' => 'No items found in this Store Issue Voucher.'
                ];
            }
            
            // Check stock availability for all items first
            $insufficientStock = [];
            foreach ($items as $item) {
                $currentStock = $this->getCurrentStock($item->item_id);
                
                if ($currentStock < $item->quantity_issued) {
                    $insufficientStock[] = [
                        'item_code' => $item->item_code,
                        'item_description' => $item->item_description,
                        'requested' => $item->quantity_issued,
                        'available' => $currentStock
                    ];
                }
            }
            
            if (!empty($insufficientStock)) {
                return [
                    'success' => false,
                    'message' => 'Insufficient stock for some items.',
                    'insufficient_stock' => $insufficientStock
                ];
            }
            
            // Process each item - deduct stock and create inventory transactions
            foreach ($items as $item) {
                // Deduct from item current quantity
                $this->deductItemStock($item->item_id, $item->quantity_issued);
                
                // Create inventory transaction record
                $this->createInventoryTransaction($item, $siv);
            }
            
            // Update SIV status to approved
            $this->sivModel->update($sivId, [
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => date('Y-m-d H:i:s')
            ]);
            
            return [
                'success' => true,
                'message' => 'Store Issue Voucher approved successfully. Stock has been deducted.'
            ];
            
        } catch (\Exception $e) {
            log_message('error', 'SIV Approval Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while processing the approval: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get current stock for an item
     */
    public function getCurrentStock($itemId)
    {
        $item = $this->itemModel->find($itemId);
        return $item ? (float) ($item->current_quantity ?? 0) : 0;
    }
    
    /**
     * Deduct stock from item
     */
    protected function deductItemStock($itemId, $quantity)
    {
        $item = $this->itemModel->find($itemId);
        
        if ($item) {
            $newQuantity = max(0, ($item->current_quantity ?? 0) - $quantity);
            $this->itemModel->update($itemId, [
                'current_quantity' => $newQuantity,
                'quantity' => $newQuantity
            ]);
        }
    }
    
    /**
     * Create inventory transaction record
     */
    protected function createInventoryTransaction($item, $siv)
    {
        $db = \Config\Database::connect();
        
        $referenceNumber = 'SIV-' . $siv->reference_number;
        
        $transactionData = [
            'item_id' => $item->item_id,
            'quantity' => -$item->quantity_issued, // Negative for issue
            'transaction_type' => 'sale', // or 'issue' depending on your enum
            'reference_id' => $siv->id,
            'reference' => $referenceNumber,
            'transaction_date' => $siv->issue_date,
            'remarks' => "Store Issue Voucher #{$referenceNumber} issued to " . 
                         ($siv->transaction_type == 'internal' ? 'Department' : 'Customer')
        ];
        
        // Insert into inventory_transactions table if it exists
        if ($db->tableExists('inventory_transactions')) {
            $db->table('inventory_transactions')->insert($transactionData);
        }
        
        // Also create item_ledger entry if it exists
        if ($db->tableExists('item_ledger')) {
            $warehouseLocationId = $item->warehouse_location_id ?? 1;
            
            $ledgerData = [
                'item_id' => $item->item_id,
                'warehouse_location_id' => $warehouseLocationId,
                'movement_type' => 'Issue',
                'quantity' => -$item->quantity_issued,
                'source_document' => $referenceNumber,
                'reference_id' => $siv->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $db->table('item_ledger')->insert($ledgerData);
        }
    }

    /**
     * Helper: Create inventory transaction record
     */
    protected function createTransaction($data)
    {
        if ($this->inventoryTransactionModel) {
            return $this->inventoryTransactionModel->insert($data);
        }
        return true;
    }
    
    /**
     * Helper: Create ledger entry
     */
    protected function createLedgerEntry($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        if ($this->itemLedgerModel) {
            return $this->itemLedgerModel->insert($data);
        }
        return true;
    }

}