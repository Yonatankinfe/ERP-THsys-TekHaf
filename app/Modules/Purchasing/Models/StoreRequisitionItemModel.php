<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

use App\Modules\Purchasing\Models\StoreIssueModel;

class StoreRequisitionItemModel extends Model
{
    protected $table = "store_requisition_items";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $returnType = "object";
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        "store_requisition_id",
        "item_id",
        "item_type",
        "code",
        "description",
        "vehicle_id",
        "quantity",
        "unit_of_measure"
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = "datetime";
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";
    protected $deletedField = "deleted_at";

    protected $validationRules = [
        "store_requisition_id" => "required|integer",
        "description" => "required",
        "quantity" => "required|decimal|greater_than[0]",
        "unit_of_measure" => "required"
    ];

    /**
     * Get items for store requisition.
     *
     * @param int $srId The ID of the store requisition.
     * @return array|null Returns an array of store requisition items or null if no records are found.
     */
    public function getItemsForSR(int $srId)
    {
        return $this->where("store_requisition_id", $srId)->findAll();
    }

    /**
     * Get items for store requisition with relations.
     *
     * @param int $srId The ID of the store requisition.
     * @return array|null Returns an array of store requisition items with relations or null if no records are found.
     */
    public function getItemsForSRWithRelations(int $srId)
    {
        return $this->select(
            'store_requisition_items.*, 
                              vehicles.plate_number,
                              items.code as item_code'
        )
            ->join(
                "items",
                "items.id = store_requisition_items.item_id",
                "left"
            )
            ->join(
                "vehicles",
                "vehicles.id = store_requisition_items.vehicle_id",
                "left"
            )
            ->where("store_requisition_items.store_requisition_id", $srId)
            ->findAll();
    }

    /**
     * Deletes all items associated with a given store requisition.
     *
     * @param int $srId The ID of the store requisition.
     * @return bool True if the deletion was successful, false otherwise.
     */
    public function deleteItemsBySRId(int $srId): bool
    {
        return $this->where("store_requisition_id", $srId)->delete();
    }

    /**
     * Calculates the total requisitions quantity for a given store requisition.
     *
     * This method computes the total quantity by adding `quantity`
     * for all store requisitions associated with a specific store requisition.
     *
     * @param int $srId The ID of the store requisition.
     *
     * @return array|null Returns an associative array containing the total quantity
     *                    as ['quantity' => value] or null if no records are found.
     */
    public function getTotalQuantityByRequisitionId(int $srId): int
    {
        $requisitions = $this->where("store_requisition_id", $srId)->findAll();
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
