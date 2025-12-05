<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;
use App\Modules\Purchasing\Models\StockLedgerModel;
use App\Modules\Purchasing\Models\GoodsReceivingVoucherItemModel;

class RawMaterialBatchModel extends Model
{
    protected $table            = 'raw_material_batches';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'item_id',
        'batch_number',
        'goods_receiving_voucher_item_id',
        'supplier_id',
        'quantity_received',
        'purchase_price',
        'currency',
        'current_stock',
        'status',
        'certificate_of_analysis',
        'country_of_origin',
        'location_id'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

        // Callbacks
    protected $beforeInsert = ['generateBatchNumber'];
    protected $afterInsert = ['createInitialLedgerEntry'];
    protected $afterDelete = ['deleteLedgerEntries'];

    /**
     * Automatically generates a unique batch number before a new record is inserted.
     * Format: BATCH-YYMMDD-0001
     */
    protected function generateBatchNumber(array $data)
    {
        $date = date('ymd');
        $prefix = 'BATCH-' . $date . '-';

        // Find the last batch number for today to increment
        $lastBatch = $this->select('batch_number')
                        ->like('batch_number', $prefix, 'after')
                        ->orderBy('id', 'DESC')
                        ->first();

        $number = 1;
        if ($lastBatch) {
            $lastNumber = explode('-', $lastBatch->batch_number);
            $number = intval(end($lastNumber)) + 1;
        }

        $data['data']['batch_number'] = $prefix . sprintf('%04d', $number);
        
        return $data;
    }

        /**
     * Creates the initial stock ledger entry for a new batch.
     */
    protected function createInitialLedgerEntry(array $data)
    {
        if (empty($data['id'])) {
            return $data;
        }

        $stockLedgerModel = new StockLedgerModel();
        
        $ledgerData = [
            'batch_id' => $data['id'],
            'transaction_type' => 'in',
            'transaction_reference_id' => $data['data']['goods_receiving_voucher_item_id'],
            'transaction_reference_table' => 'goods_receiving_voucher_items',
            'quantity' => $data['data']['quantity_received'],
            'balance' => $data['data']['quantity_received'],
        ];

        $stockLedgerModel->insert($ledgerData);

        return $data;
    }
    
    /**
     * Manually deletes all stock ledger entries for the deleted batch.
     */
    protected function deleteLedgerEntries(array $data)
    {
        $stockLedgerModel = new StockLedgerModel();
        
        if (isset($data['id'])) {
            $stockLedgerModel->whereIn('batch_id', $data['id'])->delete();
        }

        return $data;
    }


    /**
     * Deletes batches associated with a specific GRV ID.
     * This method correctly triggers the `afterDelete` callback on the Batch Model.
     */
    public function deleteBatchesByGrvId(int $grvId)
    {
        // Get the list of items for the GRV
        $grvItemModel = new GoodsReceivingVoucherItemModel();
        $items = $grvItemModel->where('grv_id', $grvId)->findAll();
        
        if (!empty($items)) {
            // Delete the batches one by one to trigger the `afterDelete` callback
            foreach ($items as $item) {
                if ($item->batch_id) {
                    $this->delete($item->batch_id);
                }
            }
        }
    }

    /**
     * Calculates the total current available stock for a given raw material item 
     * by summing the 'current_stock' across all active batches.
     *
     * @param int $itemId The ID of the raw material.
     * @return float The total available stock quantity.
     */
    public function getAvailableStockByItemId(int $itemId): float
    {
        // We use $this->db->table() directly for aggregation
        $builder = $this->db->table($this->table);
        $builder->selectSum('current_stock', 'total_stock');
        $builder->where('item_id', $itemId);
        // Ensure soft-deleted batches are not counted
        $builder->where($this->deletedField, null); 

        $result = $builder->get()->getRow();

        return (float) ($result->total_stock ?? 0.0);
    }

}
