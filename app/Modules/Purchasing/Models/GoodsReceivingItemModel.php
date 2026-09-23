<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

use App\Modules\RawMaterials\Models\RawMaterialModel;
use App\Modules\Purchasing\Models\GoodsReceivingModel;

class GoodsReceivingItemModel extends Model
{
    protected $table = "goods_receiving_items";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $returnType = "object";
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        "grv_id",
        "po_item_id",
        "item_type",
        "item_id",
        "item_code",
        "item_description",
        "vehicle_id",
        "unit_of_measure",
        "quantity_ordered",
        "quantity_received",
        "quantity_accepted",
        "quantity_rejected",
        "unit_price",
        "line_total",
        "tax_rate",
        "line_tax_amount",
        "quality_status",
        "rejection_reason",
        "batch_id",
        "batch_number",
        "lot_number",
        "warehouse_location_id",
        "warehouse_location",
        "bin_location",
        "manufacturing_date",
        "expiry_date",
        "notes"
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = "datetime";
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";

    // Callbacks
    //protected $afterInsert = ['createRawMaterialBatchAndLink'];
    //protected $afterDelete = ['deleteRawMaterialBatch'];

    //protected $beforeInsert = ["calculateTax"];
    //protected $beforeUpdate = ["calculateTax"];

    protected function calculateTax(array $data)
    {
        if (
            isset($data["data"]["unit_price"]) &&
            isset($data["data"]["quantity_received"])
        ) {
            $unitPrice = $data["data"]["unit_price"] ?? 0;
            $quantity = $data["data"]["quantity_received"] ?? 0;
            $taxRate = $data["data"]["tax_rate"] ?? 0;

            // Calculate line total before tax
            $lineTotalBeforeTax = $unitPrice * $quantity;

            // Calculate tax amount
            $taxAmount = ($lineTotalBeforeTax * $taxRate);

            // Update data
            $data["data"]["line_tax_amount"] = $taxAmount;

            // If line_total exists, update it to include tax
            if (isset($data["data"]["line_total"])) {
                $data["data"]["line_total"] = $lineTotalBeforeTax + $taxAmount;
            }
        }

        return $data;
    }

    /**
     * Calculate all tax-related fields
     */
    public function calculateTaxFields($unitPrice, $quantity, $taxRate)
    {
        $lineTotalBeforeTax = $unitPrice * $quantity;
        $taxAmount = ($lineTotalBeforeTax * $taxRate) / 100;
        $lineTotal = $lineTotalBeforeTax + $taxAmount;

        return [
            "line_tax_amount" => $taxAmount,
            "line_total" => $lineTotal
        ];
    }

    /**
     * Creates a new Raw Material Batch and links it back to this item.
     * This method fetches the supplier ID from the parent GRV record.
     */
    protected function createRawMaterialBatchAndLink(array $data)
    {
        if (empty($data["id"])) {
            return $data;
        }

        // Initialize both models
        $batchModel = new RawMaterialBatchModel();
        $grvModel = new GoodsReceivingModel();
        $rawMaterialModel = new RawMaterialModel(); // Instantiate the RawMaterialModel

        // Fetch the main GRV record to get the supplier_id
        $grvId = $data["data"]["grv_id"];
        $grvRecord = $grvModel->find($grvId);

        // Prepare the data for the new batch
        $quantityReceived = $data["data"]["quantity_received"];

        $batchData = [
            "item_id" => $data["data"]["item_id"],
            "goods_receiving_voucher_item_id" => $data["id"],
            "supplier_id" => $grvRecord->supplier_id, // Fetch supplier_id from the GRV record
            "quantity_received" => $quantityReceived,
            "current_stock" => $quantityReceived, // Set current_stock to received quantity
            "status" => "on_hold"
        ];

        $newBatchId = $batchModel->insert($batchData);

        if ($newBatchId) {
            $newBatch = $batchModel->find($newBatchId);

            $this->update($data["id"], [
                "batch_id" => $newBatchId,
                "batch_number" => $newBatch->batch_number
            ]);

            // ADD STOCK TO THE MASTER RAW MATERIALS TABLE**
            $rawMaterialModel->addStock(
                $data["data"]["item_id"],
                $quantityReceived
            );
        }

        return $data;
    }

    /**
     * Deletes the associated Raw Material Batch when a GRV item is deleted.
     */
    protected function deleteRawMaterialBatch(array $data)
    {
        $batchModel = new RawMaterialBatchModel();

        if (isset($data["id"])) {
            // Find the batch ID for the deleted item(s)
            $existingItems = $this->whereIn("id", $data["id"])->findAll();
            $batchIdsToDelete = array_column($existingItems, "batch_id");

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
        return $this->where("grv_id", $grvId)->findAll();
    }

    /**
     * Deletes all items associated with a given goods receiving voucher.
     *
     * @param int $grvId The ID of the goods receiving voucher.
     * @return bool True if the deletion was successful, false otherwise.
     */
    public function deleteItemsByGRVId(int $grvId): bool
    {
        return $this->where("grv_id", $grvId)->delete();
    }

/**
 * Get complete statistics with calculations from items
 *
 * @param array $dateRange Date range filters
 * @return array Comprehensive statistics
 */
public function getCalculatedStatistics(array $dateRange = [])
{
    $stats = [];

    // Define date periods
    $today = date("Y-m-d");
    $past7Days = date("Y-m-d", strtotime("-7 days"));
    $past30Days = date("Y-m-d", strtotime("-30 days"));
    $currentMonth = date("Y-m-01");
    $previousMonth = date("Y-m-01", strtotime("-1 month"));
    $currentDate = date("Y-m-d");

    // Helper function to get counts from goods_receiving model
    $getCount = function ($filters) {
        $builder = db_connect()->table("goods_receiving");
        if (!empty($filters["start_date"])) {
            $builder->where("receipt_date >=", $filters["start_date"]);
        }
        if (!empty($filters["end_date"])) {
            $builder->where("receipt_date <=", $filters["end_date"]);
        }
        $builder->where("deleted_at", null);
        return $builder->countAllResults();
    };

    // Today's statistics
    $stats["today"] = [
        "total_count" => $getCount([
            "start_date" => $today,
            "end_date" => $today
        ]),
        "total_amount" => $this->calculateTotalAmount(null, [
            "start_date" => $today,
            "end_date" => $today
        ])
    ];

    // Last 7 days statistics
    $stats["past7Days"] = [
        "total_count" => $getCount([
            "start_date" => $past7Days,
            "end_date" => $currentDate
        ]),
        "total_amount" => $this->calculateTotalAmount(null, [
            "start_date" => $past7Days,
            "end_date" => $currentDate
        ])
    ];

    // Last 30 days statistics
    $stats["past30Days"] = [
        "total_count" => $getCount([
            "start_date" => $past30Days,
            "end_date" => $currentDate
        ]),
        "total_amount" => $this->calculateTotalAmount(null, [
            "start_date" => $past30Days,
            "end_date" => $currentDate
        ])
    ];

    // Current month statistics
    $stats["currentMonth"] = [
        "total_count" => $getCount([
            "start_date" => $currentMonth,
            "end_date" => $currentDate
        ]),
        "total_amount" => $this->calculateTotalAmount(null, [
            "start_date" => $currentMonth,
            "end_date" => $currentDate
        ])
    ];

    // Month-over-month growth
    $currentMonthTotal = $stats["currentMonth"]["total_amount"];
    $previousMonthTotal = $this->calculateTotalAmount(null, [
        "start_date" => $previousMonth,
        "end_date" => date("Y-m-t", strtotime($previousMonth))
    ]);

    $stats["monthOverMonthGrowth"] = 
        $previousMonthTotal > 0 
            ? (($currentMonthTotal - $previousMonthTotal) / $previousMonthTotal) * 100
            : ($currentMonthTotal > 0 ? 100 : 0);

    // FIXED: Average count per day (last 30 days)
    $stats["avgPerDay"] = 
        $stats["past30Days"]["total_count"] > 0 
            ? round($stats["past30Days"]["total_count"] / 30, 1)  // Changed to total_count
            : 0;

    // ADDED: Average amount per day (for display if needed)
    $stats["avgAmountPerDay"] = 
        $stats["past30Days"]["total_amount"] > 0 
            ? $stats["past30Days"]["total_amount"] / 30 
            : 0;

    // ADDED: Total items in last 30 days (for debugging)
    $stats["totalItemsLast30Days"] = $stats["past30Days"]["total_count"];

    return $stats;
}

/**
 * Calculate total amount from items for a specific GRV or multiple GRVs
 * This is the source of truth for all amount calculations
 *
 * @param int|array|null $grvId Single GRV ID, array of IDs, or null for all
 * @param array $filters Additional filters (date range, transaction type, etc.)
 * @return float|array Returns single amount or array of amounts keyed by GRV ID
 */
public function calculateTotalAmount($grvId = null, array $filters = [])
{
    $builder = $this->db
        ->table($this->table . " as grvi")
        ->select(
            "SUM(grvi.quantity_received * grvi.unit_price) as total_amount"
        );

    // Apply GRV ID filter
    if ($grvId !== null) {
        if (is_array($grvId)) {
            $builder->whereIn("grvi.grv_id", $grvId);
        } else {
            $builder->where("grvi.grv_id", $grvId);
        }
    }

    // Always join with goods_receiving to filter by date and deleted_at
    $builder->join("goods_receiving as grv", "grv.id = grvi.grv_id");
    
    // Apply date filters
    if (!empty($filters["start_date"])) {
        $builder->where("grv.receipt_date >=", $filters["start_date"]);
    }
    if (!empty($filters["end_date"])) {
        $builder->where("grv.receipt_date <=", $filters["end_date"]);
    }

    $result = $builder->get()->getRow();
    return (float) ($result->total_amount ?? 0);
}

}