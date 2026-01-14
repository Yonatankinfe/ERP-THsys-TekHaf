<?php

namespace App\Modules\Purchasing\Models;
use CodeIgniter\Model;

class PurchaseRequisitionItemModel extends Model
{
    protected $table = 'purchase_requisition_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'purchase_requisition_id',
        'item_type',
        'item_id',
        'code',
        'description',
        'quantity',
        'qty_approved',
        'qty_in_store',
        'unit_of_measure',
        'estimated_price',
        'budget_code',
        'required_date',
        'specifications',
        'notes',
        'is_matched',
        'matched_by',
        'matched_date',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $validationRules = [
        'purchase_requisition_id' => 'required|integer',
        'description' => 'required',
        'quantity' => 'required|decimal|greater_than[0]',
        'unit_of_measure' => 'required',
    ];

    protected $deletedField = 'deleted_at';

    /*
    *

    */
    public function getItemsForRequisition($requisitionId)
    {
        return $this->where(
            'purchase_requisition_id',
            $requisitionId,
        )->findAll();
    }

    /*
    *

    */
    public function getPRItemWithDetails($id)
    {
        return $this->db
            ->table('purchase_requisition_items pri')
            ->select('pri.*, pr.reference_number,')
            ->join(
                'purchase_requisitions pr',
                'pr.id = pri.purchase_requisition_id',
            )
            ->where('pri.id', $id)
            ->get()
            ->getRow();
    }

    /**
     * Calculates the total requisitions quantity for a given purchase requisition.
     *
     * This method computes the total quantity by adding `quantity`
     * for all purchase requisitions associated with a specific purchase requisition.
     *
     * @param int $requisitionId The ID of the purchase requisition.
     *
     * @return array|null Returns an associative array containing the total quantity
     *                    as ['quantity' => value] or null if no records are found.
     */
    public function getTotalQuantityByRequisitionId(int $requisitionId): int
    {
        $requisitions = $this->where(
            'purchase_requisition_id',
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

    /**
     * Deletes all items associated with a given purchase requisition.
     *
     * @param int $requisitionId The ID of the purchase requisition.
     * @return bool True if the deletion was successful, false otherwise.
     */
    public function deleteItemsByRequisitionId(int $requisitionId): bool
    {
        return $this->where(
            'purchase_requisition_id',
            $requisitionId,
        )->delete();
    }

    /**
     * Retrieves items for a given purchase requisition along with raw material details.
     *
     * @param int $requisitionId The ID of the purchase requisition.
     * @return array An array of item objects with raw material names and codes.
     */
    public function getItemsWithRawMaterialDetails(int $requisitionId): array
    {
        return $this->select(
            'purchase_requisition_items.*, raw_materials.name as raw_material_name, raw_materials.code as raw_material_code',
        )
            ->join(
                'raw_materials',
                'raw_materials.id = purchase_requisition_items.raw_material_id',
                'left',
            )
            ->where('purchase_requisition_id', $requisitionId)
            ->findAll();
    }

    /**
     * Calculates the total estimated amount for a given purchase requisition.
     *
     * This method computes the sum of (quantity * estimated_price) for all items
     * associated with a specific purchase requisition.
     *
     * @param int $requisitionId The ID of the purchase requisition.
     * @return float The total estimated amount of the purchase requisition.
     */
    public function getTotalEstimatedAmountByRequisitionId(
        int $requisitionId,
    ): float {
        $items = $this->where(
            'purchase_requisition_id',
            $requisitionId,
        )->findAll();

        $totalAmount = 0.0;
        foreach ($items as $item) {
            $totalAmount += $item->quantity * $item->estimated_price;
        }

        return (float) $totalAmount;
    }

    /**
     * Finds all purchase requisition items where item_id is NULL or 0.
     *
     * @return object
     */
    public function getItemsWithoutValidId()
    {
        // Use the 'where' method with an OR condition to check for both NULL and 0
        $result = $this->where('item_id IS NULL')
            ->orWhere('item_id', 0)
            ->orderBy('id', 'DESC')
            ->findAll();

        return $result;
    }
}
