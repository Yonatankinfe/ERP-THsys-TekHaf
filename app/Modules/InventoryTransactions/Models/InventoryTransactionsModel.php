<?php

namespace App\Modules\InventoryTransactions\Models;

use CodeIgniter\Model;

class InventoryTransactionsModel extends Model
{
    protected $table = "inventory_transactions";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $returnType = "object";
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        "item_id",
        "quantity",
        "transaction_type",
        "reference_id",
        "reference",
        "transaction_date",
        "remarks"
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = "datetime";
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";

    // Relationships with the Items model
    public function getItemTransactions($itemId)
    {
        return $this->where("item_id", $itemId)->findAll();
    }

    // Calculate current stock for an item
    public function getCurrentStock($itemId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table("inventory_transactions");
        $builder->selectSum("quantity");
        $builder->where("item_id", $itemId);
        $result = $builder->get()->getRow();

        return $result->quantity ?? 0;
    }

    /**
     * Fetches inventory transaction history with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'start_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getTransactionHistory(array $filters = [])
    {
        $builder = $this->db
            ->table("inventory_transactions as it")
            ->select(
                '
                                it.id as transaction_id,
                                it.transaction_date,
                                i.title as item_name,
                                i.code as sku_code,
                                it.transaction_type,
                                it.quantity,
                                it.reference,
                                it.remarks,
                                i.current_quantity as current_item_stock,
                                IF(it.transaction_type = "sale", ABS(it.quantity), it.quantity) * i.weighted_average_cost as transaction_value
                                
                            '
            )
            ->join("items as i", "i.id = it.item_id");

        $builder->where("i.type = ", "stock_item");
        // Apply filters
        if (!empty($filters["start_date"])) {
            $builder->where("it.transaction_date >=", $filters["start_date"]);
        }
        if (!empty($filters["end_date"])) {
            $builder->where("it.transaction_date <=", $filters["end_date"]);
        }
        if (!empty($filters["transaction_type"])) {
            // Allow multiple types if passed as an array
            if (is_array($filters["transaction_type"])) {
                $builder->whereIn(
                    "it.transaction_type",
                    $filters["transaction_type"]
                );
            } else {
                $builder->where(
                    "it.transaction_type",
                    $filters["transaction_type"]
                );
            }
        }
        if (!empty($filters["item_search"])) {
            $builder
                ->groupStart()
                ->like("i.title", $filters["item_search"])
                ->orLike("i.code", $filters["item_search"])
                ->groupEnd();
        }

        // Default order
        $builder->orderBy("it.transaction_date", "DESC");

        return $builder->get()->getResult();
    }

    /**
     * Fetches distinct transaction types for filter dropdowns.
     *
     * @return array Of objects/arrays containing unique transaction types.
     */
    public function getDistinctTransactionTypes()
    {
        return $this->distinct()
            ->select("transaction_type")
            ->where("transaction_type IS NOT NULL")
            ->orderBy("transaction_type", "ASC")
            ->findAll();
    }
}
