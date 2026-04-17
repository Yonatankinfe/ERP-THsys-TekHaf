<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

use App\Modules\Purchasing\Models\StoreIssueVoucherModel;

class StoreRequisitionItemModel extends Model
{
    protected $table = 'store_requisition_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'store_requisition_id',
        'item_id',
        'item_type',
        'code',
        'description',
        'vehicle_id',
        'quantity',
        'unit_of_measure',
        ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    protected $validationRules = [
        'store_requisition_id' => 'required|integer',
        'description' => 'required',
        'quantity' => 'required|decimal|greater_than[0]',
        'unit_of_measure' => 'required',
    ];



    /**
     * 
     */
    public function getItemsForSR($srId)
    {
        return $this->where('store_requisition_id', $srId)->findAll();
    }

    /**
     * 
     */    
    public function getItemsForSRWithRelations($srId)
    {
        return $this->select('store_requisition_items.*, 
                              vehicles.plate_number,
                              items.code as item_code')
                    ->join('items', 'items.id = store_requisition_items.item_id', 'left')
                    ->join('vehicles', 'vehicles.id = store_requisition_items.vehicle_id', 'left')
                    ->where('store_requisition_items.store_requisition_id', $srId)
                    ->findAll();
    }




    /**
     * Deletes all items associated with a given goods receiving voucher.
     *
     * @param int $grvId The ID of the goods receiving voucher.
     * @return bool True if the deletion was successful, false otherwise.
     */
    public function deleteItemsBySRId(int $srId): bool
    {
        return $this->where('store_requisition_id', $srId)->delete();
    }

    /**
     * Calculates the total requisitions quantity for a given store requisition.
     *
     * This method computes the total quantity by adding `quantity`
     * for all store requisitions associated with a specific store requisition.
     *
     * @param int $requisitionId The ID of the store requisition.
     *
     * @return array|null Returns an associative array containing the total quantity
     *                    as ['quantity' => value] or null if no records are found.
     */
    public function getTotalQuantityByRequisitionId(int $requisitionId): int
    {
        
        $requisitions = $this->where(
            'store_requisition_id',
            $requisitionId,
        )->findAll();

        $totalRequisitionsQuantity = 0;

        foreach ($requisitions as $requisition) {
            if (isset($requisition->quantity)) {
                $quantity = $requisition->quantity;
                $totalRequisitionsQuantity += $quantity;
            }
        }

        return (int) $totalRequisitionsQuantity;
    }
    
}
