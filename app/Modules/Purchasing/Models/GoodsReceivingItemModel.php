<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

use App\Modules\RawMaterials\Models\RawMaterialModel;
use App\Modules\Purchasing\Models\RawMaterialBatchModel;
use App\Modules\Purchasing\Models\GoodsReceivingVoucherModel;

class GoodsReceivingVoucherItemModel extends Model
{
    protected $table = 'goods_receiving_voucher_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'grv_id',
        'item_type',
        'item_id',
        'item_code',
        'item_description',
        'quantity_ordered',
        'quantity_received',
        'unit_price',
        'unit_of_measure',
        'line_total',
        'batch_id',
        'batch_number',
        'warehouse_location_id',
        'notes',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Callbacks
    protected $afterInsert = ['createRawMaterialBatchAndLink'];
    protected $afterDelete = ['deleteRawMaterialBatch'];

    /**
     * Creates a new Raw Material Batch and links it back to this item.
     * This method fetches the supplier ID from the parent GRV record.
     */
    protected function createRawMaterialBatchAndLink(array $data)
    {
        if (empty($data['id'])) {
            return $data;
        }

        // Initialize both models
        $batchModel = new RawMaterialBatchModel();
        $grvModel = new GoodsReceivingVoucherModel();
        $rawMaterialModel = new RawMaterialModel(); // Instantiate the RawMaterialModel

        // Fetch the main GRV record to get the supplier_id
        $grvId = $data['data']['grv_id'];
        $grvRecord = $grvModel->find($grvId);

        // Prepare the data for the new batch
        $quantityReceived = $data['data']['quantity_received'];

        $batchData = [
            'item_id' => $data['data']['item_id'],
            'goods_receiving_voucher_item_id' => $data['id'],
            'supplier_id' => $grvRecord->supplier_id, // Fetch supplier_id from the GRV record
            'quantity_received' => $quantityReceived,
            'current_stock' => $quantityReceived, // Set current_stock to received quantity
            'status' => 'on_hold',
        ];

        $newBatchId = $batchModel->insert($batchData);

        if ($newBatchId) {
            $newBatch = $batchModel->find($newBatchId);

            $this->update($data['id'], [
                'batch_id' => $newBatchId,
                'batch_number' => $newBatch->batch_number,
            ]);

            // ADD STOCK TO THE MASTER RAW MATERIALS TABLE**
            $rawMaterialModel->addStock($data['data']['item_id'], $quantityReceived);

        }

        return $data;
    }

    /**
     * Deletes the associated Raw Material Batch when a GRV item is deleted.
     */
    protected function deleteRawMaterialBatch(array $data)
    {
        $batchModel = new RawMaterialBatchModel();

        if (isset($data['id'])) {
            // Find the batch ID for the deleted item(s)
            $existingItems = $this->whereIn('id', $data['id'])->findAll();
            $batchIdsToDelete = array_column($existingItems, 'batch_id');

            // Delete the associated batches
            if (!empty($batchIdsToDelete)) {
                $batchModel->delete($batchIdsToDelete);
            }
        }

        return $data;
    }

    /**

    */
    public function getItemsForGRV($grvId)
    {
        return $this->where('grv_id', $grvId)->findAll();
    }

    /**
     * Deletes all items associated with a given goods receiving voucher.
     *
     * @param int $grvId The ID of the goods receiving voucher.
     * @return bool True if the deletion was successful, false otherwise.
     */
    public function deleteItemsByGRVId(int $grvId): bool
    {
        return $this->where('grv_id', $grvId)->delete();
    }
}
