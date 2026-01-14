<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;

class PurchaseOrderItemModel extends Model
{
    protected $table = 'purchase_order_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'purchase_order_id',
        'pr_item_id',
        'item_type',
        'item_id',
        'item_code',
        'item_description',
        'specifications',
        'quantity',
        'ordered_qty',
        'received_qty',
        'pending_qty',
        'unit_of_measure',
        'unit_price',
        'tax_rate',
        'discount_percent',
        'line_total',
        'line_tax_amount',
        'line_total_amount',
        'expected_delivery_date',

    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $validationRules = [
        'purchase_order_id' => 'required|integer',
        'item_description' => 'required',
        'quantity' => 'required|decimal|greater_than[0]',
        'unit_price' => 'required|decimal|greater_than[0]',
        'line_total_amount' => 'required|decimal|greater_than[0]',
        'unit_of_measure' => 'required',
    ];

    protected $deletedField = 'deleted_at';

    public function getItemsForOrder($orderId)
    {
        return $this->where('purchase_order_id', $orderId)->findAll();
    }

    /**
     * Calculates the total orders quantity for a given purchase order.
     *
     * This method computes the total quantity by adding `quantity`
     * for all purchase orders associated with a specific purchase order.
     *
     * @param int $requisitionId The ID of the purchase order.
     *
     * @return array|null Returns an associative array containing the total quantity
     *                    as ['quantity' => value] or null if no records are found.
     */
    public function getTotalQuantityByOrderId(int $orderId): int
    {
        $orders = $this->where('purchase_order_id', $orderId)->findAll();

        $totalOrdersQuantity = 0;

        foreach ($orders as $order) {
            if (isset($order->quantity)) {
                $quantity = $order->quantity;
                $totalOrdersQuantity += $quantity;
            }
        }

        return (int) $totalOrdersQuantity;
    }

    /**
     * Calculates the total amount for a given purchase order.
     *
     * This method computes the sum of `line_total_amount` for all items
     * associated with a specific purchase order.
     *
     * @param int $orderId The ID of the purchase order.
     * @return float The total amount of the purchase order.
     */
    public function getTotalAmountByOrderId(int $orderId): float
    {
        $result = $this->selectSum('line_total_amount')
            ->where('purchase_order_id', $orderId)
            ->first();

        return (float) ($result->line_total_amount ?? 0.0);
    }


    /**
     * Calculates the total tax amount for a given purchase order.
     *
     * This method computes the sum of `line_tax_amount` for all items
     * associated with a specific purchase order.
     *
     * @param int $orderId The ID of the purchase order.
     * @return float The total amount of the purchase order.
     */
    public function getTotalTaxAmountByOrderId(int $orderId): float
    {
        $result = $this->selectSum('line_tax_amount')
            ->where('purchase_order_id', $orderId)
            ->first();

        return (float) ($result->line_tax_amount ?? 0.0);
    }




    /**
     * Deletes all items associated with a given purchase order.
     *
     * @param int $purchaseOrderId The ID of the purchase order.
     * @return bool True if the deletion was successful, false otherwise.
     */
    public function deleteItemsByPurchaseOrderId(int $purchaseOrderId): bool
    {
        return $this->where('purchase_order_id', $purchaseOrderId)->delete();
    }

    /**
     * Retrieves items for a given purchase order along with raw material details.
     *
     * @param int $orderId The ID of the purchase order.
     * @return array An array of item objects with raw material names and codes.
     */
    public function getItemsWithRawMaterialDetails(int $orderId): array
    {
        return $this->select(
            'purchase_order_items.*, raw_materials.name as raw_material_name, raw_materials.code as raw_material_code',
        )
            ->join(
                'raw_materials',
                'raw_materials.id = purchase_order_items.raw_material_id',
                'left',
            )
            ->where('purchase_order_id', $orderId)
            ->findAll();
    }

    /**
     * Retrieves the total quantity of a specific raw material across all purchase orders.
     *
     * @param int $rawMaterialId The ID of the raw material.
     * @return float The total quantity of the specified raw material.
     */
    public function getTotalQuantityByRawMaterial(int $rawMaterialId): float
    {
        return $this->selectSum('quantity')
            ->where('raw_material_id', $rawMaterialId)
            ->first()->quantity ?? 0.0;
    }

    /**
     * Retrieves the total quantity of a specific item type across all purchase orders.
     *
     * @param string $itemType The type of item (e.g., 'raw_material', 'finished_goods', 'consumable', 'equipment').
     * @return float The total quantity of the specified item type.
     */
    public function getTotalQuantityByItemType(string $itemType): float
    {
        return $this->selectSum('quantity')
            ->where('item_type', $itemType)
            ->first()->quantity ?? 0.0;
    }

    /**
     * Retrieves the total quantity of a specific item (raw material or other) for a given purchase order.
     *
     * @param int $orderId The ID of the purchase order.
     * @param int $itemId The ID of the item (raw material).
     * @return float The total quantity of the specified item in the order.
     */
    public function getItemQuantityInOrder(int $orderId, int $itemId): float
    {
        return $this->selectSum('quantity')
            ->where('purchase_order_id', $orderId)
            ->where('raw_material_id', $itemId) // Assuming item_id refers to raw_material_id for simplicity
            ->first()->quantity ?? 0.0;
    }

    /**
     * Retrieves the total quantity of all items across all purchase orders.
     *
     * @return float The total quantity of all items.
     */
    public function getTotalAllItemsQuantity(): float
    {
        return $this->selectSum('quantity')->first()->quantity ?? 0.0;
    }

    /**
     * Retrieves the total quantity of items for a specific purchase order within a date range.
     *
     * @param int $orderId The ID of the purchase order.
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total quantity of items in the specified order within the date range.
     */
    public function getTotalQuantityByOrderIdAndDateRange(
        int $orderId,
        string $startDate,
        string $endDate,
    ): float {
        return $this->selectSum('purchase_order_items.quantity')
            ->join(
                'purchase_orders',
                'purchase_orders.id = purchase_order_items.purchase_order_id',
            )
            ->where('purchase_order_items.purchase_order_id', $orderId)
            ->where('purchase_orders.order_date >=', $startDate)
            ->where('purchase_orders.order_date <=', $endDate)
            ->first()->quantity ?? 0.0;
    }

    /**
     * Retrieves the total quantity of a specific raw material within a date range across all purchase orders.
     *
     * @param int $rawMaterialId The ID of the raw material.
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total quantity of the specified raw material within the date range.
     */
    public function getTotalQuantityByRawMaterialAndDateRange(
        int $rawMaterialId,
        string $startDate,
        string $endDate,
    ): float {
        return $this->selectSum('purchase_order_items.quantity')
            ->join(
                'purchase_orders',
                'purchase_orders.id = purchase_order_items.purchase_order_id',
            )
            ->where('purchase_order_items.raw_material_id', $rawMaterialId)
            ->where('purchase_orders.order_date >=', $startDate)
            ->where('purchase_orders.order_date <=', $endDate)
            ->first()->quantity ?? 0.0;
    }

    /**
     * Retrieves the total quantity of a specific item type within a date range across all purchase orders.
     *
     * @param string $itemType The type of item (e.g., 'raw_material', 'finished_goods', 'consumable', 'equipment').
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total quantity of the specified item type within the date range.
     */
    public function getTotalQuantityByItemTypeAndDateRange(
        string $itemType,
        string $startDate,
        string $endDate,
    ): float {
        return $this->selectSum('purchase_order_items.quantity')
            ->join(
                'purchase_orders',
                'purchase_orders.id = purchase_order_items.purchase_order_id',
            )
            ->where('purchase_order_items.item_type', $itemType)
            ->where('purchase_orders.order_date >=', $startDate)
            ->where('purchase_orders.order_date <=', $endDate)
            ->first()->quantity ?? 0.0;
    }
}
