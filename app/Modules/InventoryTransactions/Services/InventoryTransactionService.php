<?php

namespace App\Modules\InventoryTransactions\Services;

use App\Modules\Purchasing\Models\StoreIssueModel;
use App\Modules\Purchasing\Models\StoreIssueItemModel;
use App\Modules\Items\Models\ItemModel;

class InventoryTransactionService
{
    protected $sivModel;
    protected $sivItemModel;
    protected $itemModel;
    
    public function __construct()
    {
        $this->sivModel = new StoreIssueModel();
        $this->sivItemModel = new StoreIssueItemModel();
        $this->itemModel = new ItemModel();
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
}