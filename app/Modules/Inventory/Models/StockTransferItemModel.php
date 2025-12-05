<?php

namespace App\Modules\Inventory\Models;

use CodeIgniter\Model;

class StockTransferItemModel extends Model
{
    protected $table = 'stock_transfer_items';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'stv_id',
        'item_type',
        'item_id',
        'item_code',
        'item_description',
        'quantity',
        'unit_cost',
        'total_cost',
        'unit_of_measure',
        'source_location_id',
        'destination_location_id',
        'remarks',
    ];


    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';


    /*
    *

    */

    public function getItemsForSTV($stvId)
    {
        return $this->where('stv_id', $stvId)->findAll();
    }    



    /**
     * Calculates the total stock transfer quantity for a stock transfer.
     *
     * This method computes the total quantity by adding `quantity`
     * for all stock transfer associated with a specific stock transfer.
     *
     * @param int $stv The ID of the stock transfer.
     *
     * @return array|null Returns an associative array containing the total quantity
     *                    as ['quantity' => value] or null if no records are found.
     */
    public function getTotalQuantityByTransferId(int $stvId): int
    {
        $transfers = $this->where('stv_id', $stvId)->findAll();

        $totalTransfersQuantity = 0;

        foreach ($transfers as $transfer) {
            if (isset($transfer->quantity)) {
                $quantity = $transfer->quantity;
                $totalTransfersQuantity += $quantity;
            }
        }

        return (int) $totalTransfersQuantity;
    }
    


    /**
     * Deletes all items associated with a given goods receiving voucher.
     *
     * @param int $grvId The ID of the goods receiving voucher.
     * @return bool True if the deletion was successful, false otherwise.
     */
    public function deleteItemsBySTVId(int $stvId): bool
    {
        return $this->where('stv_id', $stvId)->delete();
    }


}