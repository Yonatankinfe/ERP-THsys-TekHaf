<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

use App\Modules\Purchasing\Models\StoreIssueModel;

class StoreIssueItemModel extends Model
{
    protected $table = "store_issue_items";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $returnType = "object";
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        "siv_id",
        "item_id",
        "item_code",
        "item_description",
        "vehicle_id",
        "quantity_issued",
        "unit_of_measure",
        "unit_price",
        "unit_cost",
        "total_cost",
        "batch_id",
        "warehouse_location_id"
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = "datetime";
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";
    protected $deletedField = "deleted_at";

    protected $afterInsert = ["recalculateSIVTotals"];
    protected $afterUpdate = ["recalculateSIVTotals"];
    protected $afterDelete = ["recalculateSIVTotals"];

    /**
     *
     */
    public function getItemsForSIV($sivId)
    {
        return $this->where("siv_id", $sivId)->findAll();
    }

    /**
     * Deletes all items associated with a given goods receiving voucher.
     *
     * @param int $grvId The ID of the goods receiving voucher.
     * @return bool True if the deletion was successful, false otherwise.
     */
    public function deleteItemsBySIVId(int $sivId): bool
    {
        return $this->where("siv_id", $sivId)->delete();
    }

    /**
     * Calculate grand total amount for a specific SIV
     * Sum of (quantity_issued * unit_cost) for all items
     *
     * @param int $sivId The Store Issue Voucher ID
     * @return float Grand total amount
     */
    public function getGrandTotalAmount($sivId)
    {
        $result = $this->db
            ->table($this->table)
            ->select("SUM(quantity_issued * unit_cost) as grand_total")
            ->where("siv_id", $sivId)
            ->where("deleted_at", null)
            ->get()
            ->getRow();

        return $result->grand_total ?? 0.0;
    }

    /**
     * Calculate grand total amount for multiple SIVs
     *
     * @param array $sivIds Array of Store Issue Voucher IDs
     * @return array Array with siv_id as key and grand total as value
     */
    public function getGrandTotalAmountForMultiple(array $sivIds)
    {
        if (empty($sivIds)) {
            return [];
        }

        $results = $this->db
            ->table($this->table)
            ->select("siv_id, SUM(quantity_issued * unit_cost) as grand_total")
            ->whereIn("siv_id", $sivIds)
            ->where("deleted_at", null)
            ->groupBy("siv_id")
            ->get()
            ->getResult();

        $totals = [];
        foreach ($results as $row) {
            $totals[$row->siv_id] = (float) $row->grand_total;
        }

        return $totals;
    }

    /**
     * Calculate total quantity for a specific SIV
     * Sum of quantity_issued for all items
     *
     * @param int $sivId The Store Issue Voucher ID
     * @return float Total quantity
     */
    public function getTotalQuantity($sivId)
    {
        $result = $this->db
            ->table($this->table)
            ->select("SUM(quantity_issued) as total_quantity")
            ->where("siv_id", $sivId)
            ->where("deleted_at", null)
            ->get()
            ->getRow();

        return $result->total_quantity ?? 0.0;
    }

    /**
     * Calculate total quantity for multiple SIVs
     *
     * @param array $sivIds Array of Store Issue Voucher IDs
     * @return array Array with siv_id as key and total quantity as value
     */
    public function getTotalQuantityForMultiple(array $sivIds)
    {
        if (empty($sivIds)) {
            return [];
        }

        $results = $this->db
            ->table($this->table)
            ->select("siv_id, SUM(quantity_issued) as total_quantity")
            ->whereIn("siv_id", $sivIds)
            ->where("deleted_at", null)
            ->groupBy("siv_id")
            ->get()
            ->getResult();

        $quantities = [];
        foreach ($results as $row) {
            $quantities[$row->siv_id] = (float) $row->total_quantity;
        }

        return $quantities;
    }

    /**
     * Get both grand total and total quantity for a specific SIV
     *
     * @param int $sivId The Store Issue Voucher ID
     * @return object Object with grand_total and total_quantity properties
     */
    public function getSIVTotals($sivId)
    {
        $result = $this->db
            ->table($this->table)
            ->select(
                '
                SUM(quantity_issued * unit_cost) as grand_total,
                SUM(quantity_issued) as total_quantity,
                COUNT(*) as item_count
            '
            )
            ->where("siv_id", $sivId)
            ->where("deleted_at", null)
            ->get()
            ->getRow();

        if (!$result) {
            return (object) [
                "grand_total" => 0.0,
                "total_quantity" => 0.0,
                "item_count" => 0
            ];
        }

        return (object) [
            "grand_total" => (float) ($result->grand_total ?? 0),
            "total_quantity" => (float) ($result->total_quantity ?? 0),
            "item_count" => (int) ($result->item_count ?? 0)
        ];
    }

    /**
     * Get detailed breakdown of totals including average unit cost
     *
     * @param int $sivId The Store Issue Voucher ID
     * @return object Detailed totals object
     */
    public function getDetailedTotals($sivId)
    {
        $result = $this->db
            ->table($this->table)
            ->select(
                '
                SUM(quantity_issued * unit_cost) as grand_total,
                SUM(quantity_issued) as total_quantity,
                COUNT(*) as item_count,
                SUM(unit_cost) as total_unit_cost,
                AVG(unit_cost) as avg_unit_cost,
                MIN(unit_cost) as min_unit_cost,
                MAX(unit_cost) as max_unit_cost
            '
            )
            ->where("siv_id", $sivId)
            ->where("deleted_at", null)
            ->get()
            ->getRow();

        if (!$result) {
            return (object) [
                "grand_total" => 0.0,
                "total_quantity" => 0.0,
                "item_count" => 0,
                "total_unit_cost" => 0.0,
                "avg_unit_cost" => 0.0,
                "min_unit_cost" => 0.0,
                "max_unit_cost" => 0.0
            ];
        }

        return (object) [
            "grand_total" => (float) ($result->grand_total ?? 0),
            "total_quantity" => (float) ($result->total_quantity ?? 0),
            "item_count" => (int) ($result->item_count ?? 0),
            "total_unit_cost" => (float) ($result->total_unit_cost ?? 0),
            "avg_unit_cost" => (float) ($result->avg_unit_cost ?? 0),
            "min_unit_cost" => (float) ($result->min_unit_cost ?? 0),
            "max_unit_cost" => (float) ($result->max_unit_cost ?? 0)
        ];
    }

    /**
     * Update the store_issues table with calculated totals
     * This ensures consistency between tables
     *
     * @param int $sivId The Store Issue Voucher ID
     * @param object $storeIssuesModel Instance of StoreIssuesModel
     * @return bool True on success, false on failure
     */
    public function updateSIVTotals($sivId, $storeIssuesModel)
    {
        $totals = $this->getSIVTotals($sivId);

        // Check if the SIV exists first
        $existingSIV = $storeIssuesModel->find($sivId);
        if (!$existingSIV) {
            log_message(
                "error",
                "SIV with ID {$sivId} not found for totals update"
            );
            return false;
        }

        // Get current values (handle NULL values)
        $currentGrandTotal =
            $existingSIV->grand_total !== null
                ? (float) $existingSIV->grand_total
                : 0;
        $currentTotalQuantity =
            $existingSIV->total_quantity !== null
                ? (float) $existingSIV->total_quantity
                : 0;

        // Build update data only for fields that actually changed
        $updateData = [];

        if (abs($currentGrandTotal - $totals->grand_total) >= 0.01) {
            $updateData["grand_total"] = $totals->grand_total;
        }

        if (abs($currentTotalQuantity - $totals->total_quantity) >= 0.01) {
            $updateData["total_quantity"] = $totals->total_quantity;
        }

        // Nothing changed — skip the update entirely
        if (empty($updateData)) {
            log_message(
                "debug",
                "SIV {$sivId} totals are already correct. No update needed."
            );
            return true;
        }

        log_message(
            "debug",
            "Updating SIV {$sivId} totals: " . json_encode($updateData)
        );

        return $storeIssuesModel->update($sivId, $updateData);
    }

    /**
     * Validate if totals in store_issues match calculated totals
     *
     * @param int $sivId The Store Issue Voucher ID
     * @param int $storeIssuesModel Instance of StoreIssuesModel
     * @return array Validation result with status and details
     */
    public function validateSIVTotals($sivId, $storeIssuesModel)
    {
        $calculatedTotals = $this->getSIVTotals($sivId);

        $storeIssue = $storeIssuesModel->find($sivId);

        if (!$storeIssue) {
            return [
                "valid" => false,
                "message" => "SIV not found",
                "calculated" => $calculatedTotals,
                "stored" => null
            ];
        }

        $grandTotalMatch =
            abs(
                $calculatedTotals->grand_total -
                    (float) $storeIssue->grand_total
            ) < 0.01;
        $quantityMatch =
            abs(
                $calculatedTotals->total_quantity -
                    (float) $storeIssue->total_quantity
            ) < 0.01;

        return [
            "valid" => $grandTotalMatch && $quantityMatch,
            "grand_total_match" => $grandTotalMatch,
            "quantity_match" => $quantityMatch,
            "calculated" => $calculatedTotals,
            "stored" => [
                "grand_total" => (float) $storeIssue->grand_total,
                "total_quantity" => (float) $storeIssue->total_quantity
            ]
        ];
    }

    /**
     * Recalculate SIV totals after item changes
     */
    protected function recalculateSIVTotals(array $data)
    {
        // Get the SIV ID from different possible locations in the data array
        $sivId = null;

        if (isset($data["data"]["siv_id"])) {
            $sivId = $data["data"]["siv_id"];
        } elseif (isset($data["id"])) {
            // This is for afterDelete where we need to fetch the record first
            $record = $this->find($data["id"]);
            if ($record && isset($record->siv_id)) {
                $sivId = $record->siv_id;
            }
        }

        if ($sivId) {
            try {
                $storeIssueModel = new \App\Modules\Purchasing\Models\StoreIssueModel();
                $this->updateSIVTotals($sivId, $storeIssueModel);
            } catch (\Exception $e) {
                log_message(
                    "error",
                    "Failed to recalculate SIV totals: " . $e->getMessage()
                );
            }
        }

        return $data;
    }

    /**
     * Calculate total amount from items for a specific SIV or multiple SIVs
     * This is the source of truth for all amount calculations
     *
     * @param int|array|null $sivId Single SIV ID, array of IDs, or null for all
     * @param array $filters Additional filters (date range, transaction type, etc.)
     * @return float|array Returns single amount or array of amounts keyed by SIV ID
     */
    public function calculateTotalAmount($sivId = null, array $filters = [])
    {
        $builder = $this->db
            ->table($this->table . " as sivi")
            ->select(
                "SUM(sivi.quantity_issued * sivi.unit_cost) as total_amount"
            );

        // Apply SIV ID filter
        if ($sivId !== null) {
            if (is_array($sivId)) {
                $builder->whereIn("sivi.siv_id", $sivId);
            } else {
                $builder->where("sivi.siv_id", $sivId);
            }
        }

        // Apply date filters by joining with store_issues
        if (!empty($filters["start_date"])) {
            $builder
                ->join("store_issues as siv", "siv.id = sivi.siv_id")
                ->where("siv.issue_date >=", $filters["start_date"]);
        }

        if (!empty($filters["end_date"])) {
            if (!isset($filters["start_date"])) {
                $builder->join("store_issues as siv", "siv.id = sivi.siv_id");
            }
            $builder->where("siv.issue_date <=", $filters["end_date"]);
        }

        // Apply transaction type filter
        if (!empty($filters["transaction_type"])) {
            if (
                !isset($filters["start_date"]) &&
                !isset($filters["end_date"])
            ) {
                $builder->join("store_issues as siv", "siv.id = sivi.siv_id");
            }
            $builder->where(
                "siv.transaction_type",
                $filters["transaction_type"]
            );
        }

        $result = $builder->get()->getRow();
        return (float) ($result->total_amount ?? 0);
    }

    /**
     * Calculate total amount grouped by SIV
     *
     * @param array $sivIds Array of SIV IDs
     * @return array Array with SIV ID as key and total amount as value
     */
    public function calculateTotalAmountBySIV(array $sivIds)
    {
        if (empty($sivIds)) {
            return [];
        }

        $results = $this->db
            ->table($this->table)
            ->select("siv_id, SUM(quantity_issued * unit_cost) as total_amount")
            ->whereIn("siv_id", $sivIds)
            ->where("deleted_at", null)
            ->groupBy("siv_id")
            ->get()
            ->getResult();

        $amounts = [];
        foreach ($results as $row) {
            $amounts[$row->siv_id] = (float) $row->total_amount;
        }

        // Fill in missing SIV IDs with 0
        foreach ($sivIds as $id) {
            if (!isset($amounts[$id])) {
                $amounts[$id] = 0;
            }
        }

        return $amounts;
    }

    /**
     * Calculate total quantity from items for a specific SIV or multiple SIVs
     *
     * @param int|array|null $sivId Single SIV ID, array of IDs, or null for all
     * @param array $filters Additional filters
     * @return float|array
     */
    public function calculateTotalQuantity($sivId = null, array $filters = [])
    {
        $builder = $this->db
            ->table($this->table . " as sivi")
            ->select("SUM(sivi.quantity_issued) as total_quantity");

        if ($sivId !== null) {
            if (is_array($sivId)) {
                $builder->whereIn("sivi.siv_id", $sivId);
            } else {
                $builder->where("sivi.siv_id", $sivId);
            }
        }

        if (!empty($filters["start_date"])) {
            $builder
                ->join("store_issues as siv", "siv.id = sivi.siv_id")
                ->where("siv.issue_date >=", $filters["start_date"]);
        }

        if (!empty($filters["end_date"])) {
            if (!isset($filters["start_date"])) {
                $builder->join("store_issues as siv", "siv.id = sivi.siv_id");
            }
            $builder->where("siv.issue_date <=", $filters["end_date"]);
        }

        $result = $builder->get()->getRow();
        return (float) ($result->total_quantity ?? 0);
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

        // Helper function to get counts from store_issues model
        $getCount = function ($filters) {
            $builder = db_connect()->table("store_issues");
            if (!empty($filters["start_date"])) {
                $builder->where("issue_date >=", $filters["start_date"]);
            }
            if (!empty($filters["end_date"])) {
                $builder->where("issue_date <=", $filters["end_date"]);
            }
            if (!empty($filters["transaction_type"])) {
                $builder->where(
                    "transaction_type",
                    $filters["transaction_type"]
                );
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
            ]),
            "internal_count" => $getCount([
                "start_date" => $today,
                "end_date" => $today,
                "transaction_type" => "internal"
            ]),
            "external_count" => $getCount([
                "start_date" => $today,
                "end_date" => $today,
                "transaction_type" => "external"
            ]),
            "internal_amount" => $this->calculateTotalAmount(null, [
                "start_date" => $today,
                "end_date" => $today,
                "transaction_type" => "internal"
            ]),
            "external_amount" => $this->calculateTotalAmount(null, [
                "start_date" => $today,
                "end_date" => $today,
                "transaction_type" => "external"
            ])
        ];

        // Last 7 days statistics
        $stats["past7Days"] = [
            "total_count" => $getCount(["start_date" => $past7Days]),
            "total_amount" => $this->calculateTotalAmount(null, [
                "start_date" => $past7Days
            ]),
            "internal_count" => $getCount([
                "start_date" => $past7Days,
                "transaction_type" => "internal"
            ]),
            "external_count" => $getCount([
                "start_date" => $past7Days,
                "transaction_type" => "external"
            ]),
            "internal_amount" => $this->calculateTotalAmount(null, [
                "start_date" => $past7Days,
                "transaction_type" => "internal"
            ]),
            "external_amount" => $this->calculateTotalAmount(null, [
                "start_date" => $past7Days,
                "transaction_type" => "external"
            ])
        ];

        // Last 30 days statistics
        $stats["past30Days"] = [
            "total_count" => $getCount(["start_date" => $past30Days]),
            "total_amount" => $this->calculateTotalAmount(null, [
                "start_date" => $past30Days
            ]),
            "internal_count" => $getCount([
                "start_date" => $past30Days,
                "transaction_type" => "internal"
            ]),
            "external_count" => $getCount([
                "start_date" => $past30Days,
                "transaction_type" => "external"
            ]),
            "internal_amount" => $this->calculateTotalAmount(null, [
                "start_date" => $past30Days,
                "transaction_type" => "internal"
            ]),
            "external_amount" => $this->calculateTotalAmount(null, [
                "start_date" => $past30Days,
                "transaction_type" => "external"
            ])
        ];

        // Current month statistics
        $stats["currentMonth"] = [
            "total_count" => $getCount(["start_date" => $currentMonth]),
            "total_amount" => $this->calculateTotalAmount(null, [
                "start_date" => $currentMonth
            ]),
            "internal_count" => $getCount([
                "start_date" => $currentMonth,
                "transaction_type" => "internal"
            ]),
            "external_count" => $getCount([
                "start_date" => $currentMonth,
                "transaction_type" => "external"
            ])
        ];

        // Month-over-month growth
        $currentMonthTotal = $stats["currentMonth"]["total_amount"];
        $previousMonthTotal = $this->calculateTotalAmount(null, [
            "start_date" => $previousMonth,
            "end_date" => date("Y-m-d", strtotime($currentMonth . " -1 day"))
        ]);

        $stats["monthOverMonthGrowth"] =
            $previousMonthTotal > 0
                ? (($currentMonthTotal - $previousMonthTotal) /
                        $previousMonthTotal) *
                    100
                : ($currentMonthTotal > 0
                    ? 100
                    : 0);

        // Average per day (last 30 days)
        $stats["avgPerDay"] =
            $stats["past30Days"]["total_count"] > 0
                ? $stats["past30Days"]["total_amount"] / 30
                : 0;

        return $stats;
    }
}
