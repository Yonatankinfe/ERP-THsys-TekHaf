<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;

use App\Modules\Purchasing\Models\StoreIssueItemModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Purchasing\Models\StockLedgerModel;

class StoreIssueModel extends Model
{
    protected $table = "store_issues";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $returnType = \App\Modules\Purchasing\Entities\StoreIssue::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        "hash_id",
        "transaction_type",
        "reference_number",
        "work_order_id",
        "project_id",
        "cost_center_id",
        "customer_id",
        "department_id",
        "store_requisition_id",
        "financial_document_id",
        "sales_invoice_number",
        "delivery_note_number",
        "item_type",
        "issue_date",
        "issued_by",
        "notes",
        "grand_total",
        "total_quantity",
        "shipping_address",
        "shipping_method",
        "tracking_number",
        "issue_reason",
        "status",
        "approved_by",
        "approved_at"
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = "datetime";
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";
    protected $deletedField = "deleted_at";

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    //protected $afterUpdate = ["updateStockAndLedger"];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    // Model Instances
    private StoreIssueItemModel $storeIssueVoucherItemModel;
    private ItemModel $itemModel;
    private RawMaterialBatchModel $rawMaterialBatchModel;
    private StockLedgerModel $stockLedgerModel;

    public function __construct()
    {
        parent::__construct();
        $this->storeIssueVoucherItemModel = new StoreIssueItemModel();
        $this->itemModel = new ItemModel();
        $this->rawMaterialBatchModel = new RawMaterialBatchModel();
        $this->stockLedgerModel = new StockLedgerModel();
    }

    /**
     * Fetches SIV with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'issue_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getSIVsByFilters(array $filters = [])
    {
        $builder = $this->db
            ->table("store_issues as siv")
            ->select(
                '
                siv.*,
                u.first_name,
                u.last_name,
                d.title as dept_name,
                c.title as customer_name,
                c.tin as customer_tin,
                c.phone as customer_phone,
                COUNT(DISTINCT sivi.id) as items_count,
                SUM(sivi.quantity_issued) AS siv_total,
                SUM(sivi.total_cost) AS grand_total_amount
            '
            )
            ->join("store_issue_items as sivi", "sivi.siv_id = siv.id", "left")
            ->join("users as u", "u.id = siv.issued_by", "left")
            ->join("departments as d", "d.id = siv.department_id", "left")
            ->join("clients as c", "c.id = siv.customer_id", "left");

        // Apply filters
        if (!empty($filters["start_date"])) {
            $builder->where("siv.issue_date >=", $filters["start_date"]);
        }

        if (!empty($filters["end_date"])) {
            $builder->where("siv.issue_date <=", $filters["end_date"]);
        }

        // Filter by transaction type (internal/external)
        if (!empty($filters["transaction_type"])) {
            if (is_array($filters["transaction_type"])) {
                $builder->whereIn(
                    "siv.transaction_type",
                    $filters["transaction_type"]
                );
            } else {
                $builder->where(
                    "siv.transaction_type",
                    $filters["transaction_type"]
                );
            }
        }

        // Filter by department (for internal)
        if (!empty($filters["dept_name"])) {
            if (is_array($filters["dept_name"])) {
                $builder->whereIn("d.title", $filters["dept_name"]);
            } else {
                $builder->where("d.title", $filters["dept_name"]);
            }
        }

        // Filter by department ID
        if (!empty($filters["department_id"])) {
            if (is_array($filters["department_id"])) {
                $builder->whereIn(
                    "siv.department_id",
                    $filters["department_id"]
                );
            } else {
                $builder->where("siv.department_id", $filters["department_id"]);
            }
        }

        // Filter by customer (for external)
        if (!empty($filters["customer_name"])) {
            if (is_array($filters["customer_name"])) {
                $builder->whereIn("c.title", $filters["customer_name"]);
            } else {
                $builder->where("c.title", $filters["customer_name"]);
            }
        }

        // Filter by customer ID
        if (!empty($filters["customer_id"])) {
            if (is_array($filters["customer_id"])) {
                $builder->whereIn("siv.customer_id", $filters["customer_id"]);
            } else {
                $builder->where("siv.customer_id", $filters["customer_id"]);
            }
        }

        // Filter by issue reason
        if (!empty($filters["issue_reason"])) {
            if (is_array($filters["issue_reason"])) {
                $builder->whereIn("siv.issue_reason", $filters["issue_reason"]);
            } else {
                $builder->where("siv.issue_reason", $filters["issue_reason"]);
            }
        }

        // Filter by multiple statuses
        if (!empty($filters["approval_status"])) {
            if (is_array($filters["approval_status"])) {
                $builder->whereIn("siv.status", $filters["approval_status"]);
            } else {
                $builder->where("siv.status", $filters["approval_status"]);
            }
        }

        // Filter by reference number
        if (!empty($filters["reference_number"])) {
            $builder->like(
                "siv.reference_number",
                $filters["reference_number"]
            );
        }

        // Filter by delivery note number
        if (!empty($filters["delivery_note"])) {
            $builder->like(
                "siv.delivery_note_number",
                $filters["delivery_note"]
            );
        }

        // Filter by tracking number
        if (!empty($filters["tracking_number"])) {
            $builder->like("siv.tracking_number", $filters["tracking_number"]);
        }

        // Enhanced search that works for both internal and external transactions
        if (!empty($filters["item_search"])) {
            $search = $filters["item_search"];
            $builder
                ->groupStart()
                ->like("u.first_name", $search)
                ->orLike("u.last_name", $search)
                ->orLike("d.title", $search)
                ->orLike("c.title", $search)
                ->orLike("siv.notes", $search)
                ->orLike("siv.status", $search)
                ->orLike("siv.reference_number", $search)
                ->orLike("siv.transaction_type", $search)
                ->orLike("siv.delivery_note_number", $search)
                ->orLike("siv.tracking_number", $search)
                ->orLike("siv.issue_reason", $search)
                ->orLike("sivi.item_code", $search)
                ->orLike("sivi.item_description", $search)
                ->groupEnd();
        }

        $builder->groupBy("siv.id");
        $builder->orderBy("siv.issue_date", "DESC");

        return $builder->get()->getResult();
    }

    /**
     * Get distinct issue reasons for filter
     */
    public function getDistinctIssueReasons()
    {
        return $this->db
            ->table($this->table)
            ->select("issue_reason")
            ->where("issue_reason IS NOT NULL")
            ->where("issue_reason !=", "")
            ->where("deleted_at", null)
            ->groupBy("issue_reason")
            ->orderBy("issue_reason", "ASC")
            ->get()
            ->getResult();
    }

    /**
     * Get distinct departments for filter dropdown (already exists, but ensure it's correct)
     */
    public function getDistinctDepartments()
    {
        return $this->db
            ->table($this->table . " as siv")
            ->select("d.id, d.title")
            ->join("departments as d", "d.id = siv.department_id", "left")
            ->where("siv.transaction_type", "internal")
            ->where("siv.deleted_at", null)
            ->where("d.id IS NOT NULL")
            ->groupBy("d.id")
            ->orderBy("d.title", "ASC")
            ->get()
            ->getResult();
    }

    /**
     * Get distinct customers for filter dropdown
     */
    public function getDistinctCustomers()
    {
        return $this->db
            ->table($this->table . " as siv")
            ->select("c.id, c.title")
            ->join("clients as c", "c.id = siv.customer_id", "left")
            ->where("siv.transaction_type", "external")
            ->where("siv.deleted_at", null)
            ->where("c.id IS NOT NULL")
            ->groupBy("c.id")
            ->orderBy("c.title", "ASC")
            ->get()
            ->getResult();
    }

    /**
     * Retrieve an siv by its hash ID.
     *
     * This method queries the database to find a single record
     * that matches the provided hash ID. If found, it returns
     * the siv; otherwise, it returns null.
     *
     * @param string $hashId The hash ID of the siv to retrieve.
     * @return object|null The retrieved siv object or null if not found.
     */
    public function getSIVsByHashId(string $hashId)
    {
        return $this->where("hash_id", $hashId)->first();
    }

    /**
     * Fetches a single voucher record, joining necessary tables (Clients, Production Orders)
     * and locating the record by its unique hash_id.
     *
     * @param string $hashId The unique hash identifier of the voucher.
     * @return array|null Returns the voucher details array or null if not found.
     */
    public function getVoucherDetailsById(int $id)
    {
        return $this->select(
            'store_issues.*, 
                issuer.first_name as issuer_first_name,
                issuer.last_name as issuer_last_name,
                approver.first_name as approver_first_name,
                approver.last_name as approver_last_name,
                CONCAT(issuer.first_name, " ", issuer.last_name) as issuer_full_name,
                CONCAT(approver.first_name, " ", approver.last_name) as approver_full_name, 
                department.title as department_name,
                customer.title as customer_name,
                customer.tin as customer_tin,
                customer.phone as customer_mobile_phone'
        )
            ->join(
                "users as issuer",
                "issuer.id = store_issues.issued_by",
                "left"
            )
            ->join(
                "users as approver",
                "approver.id = store_issues.approved_by",
                "left"
            )
            ->join(
                "clients as customer",
                "customer.id = store_issues.customer_id",
                "left"
            )
            ->join(
                "departments as department",
                "department.id = store_issues.department_id",
                "left"
            )
            ->where("store_issues.id", $id)
            ->first();
    }

    /**
     * Fetches a single voucher record, joining necessary tables (Clients, Production Orders)
     * and locating the record by its unique hash_id.
     *
     * @param string $hashId The unique hash identifier of the voucher.
     * @return array|null Returns the voucher details array or null if not found.
     */
    public function getVoucherDetailsByHash(string $hashId)
    {
        return $this->select(
            'store_issues.*, 
                issuer.first_name as issuer_first_name,
                issuer.last_name as issuer_last_name,
                approver.first_name as approver_first_name,
                approver.last_name as approver_last_name,
                CONCAT(issuer.first_name, " ", issuer.last_name) as issuer_full_name,
                CONCAT(approver.first_name, " ", approver.last_name) as approver_full_name, 
                department.title as department_name,
                customer.title as customer_name,
                customer.tin as customer_tin,
                customer.phone as customer_mobile_phone'
        )
            ->join(
                "users as issuer",
                "issuer.id = store_issues.issued_by",
                "left"
            )
            ->join(
                "users as approver",
                "approver.id = store_issues.approved_by",
                "left"
            )
            ->join(
                "clients as customer",
                "customer.id = store_issues.customer_id",
                "left"
            )
            ->join(
                "departments as department",
                "department.id = store_issues.department_id",
                "left"
            )
            ->where("store_issues.hash_id", $hashId)
            ->first();
    }

    /**
     * Get SIV details with contextual information based on transaction type
     *
     * @param int $sivId The SIV ID
     * @return object|null SIV details with appropriate joins
     */
    public function getSIVDetails($sivId)
    {
        $builder = $this->db
            ->table("store_issues as siv")
            ->select(
                '
                siv.*,
                u.first_name,
                u.last_name,
                u.email as issued_by_email,
                d.title as dept_name,
                c.name as customer_name,
                c.email as customer_email,
                c.phone as customer_phone,
                pr.name as project_name,
                pr.code as project_code,
                cc.cost_center_name as cost_center_name,
                app.first_name as approved_first_name,
                app.last_name as approved_last_name
            '
            )
            ->join("users as u", "u.id = siv.issued_by", "left")
            ->join("departments as d", "d.id = siv.department_id", "left")
            ->join("customers as c", "c.id = siv.customer_id", "left")
            ->join("projects as pr", "pr.id = siv.project_id", "left")
            ->join("cost_centers as cc", "cc.id = siv.cost_center_id", "left")
            ->join("users as app", "app.id = siv.approved_by", "left")
            ->where("siv.id", $sivId)
            ->where("siv.deleted_at", null);

        return $builder->get()->getRow();
    }

    /**
     * Calculates the grand total amount for a specific SIV.
     *
     * @param int $sivId The ID of the goods receiving voucher.
     * @return float The calculated grand total amount.
     */
    public function getGrandTotalQuantity(int $sivId): float
    {
        $builder = $this->db->table("store_issue_voucher_items");

        $builder->select("SUM(quantity_issued) AS grand_total");
        $builder->where("siv_id", $sivId);
        $query = $builder->get();
        $result = $query->getRow();

        // Return 0 if no results are found to avoid errors
        return (float) ($result->grand_total ?? 0);
    }

    /**
     * Callback method that triggers the stock deduction and ledger creation
     * after a SIV has been updated.
     */
    protected function updateStockAndLedger(array $data)
    {
        // Only run this logic when the status changes to 'issued'
        if (
            isset($data["data"]["status"]) &&
            $data["data"]["status"] === "issued"
        ) {
            $sivId = $data["id"][0] ?? null;

            if ($sivId) {
                // Get all items associated with this SIV
                $sivItems = $this->storeIssueVoucherItemModel
                    ->where("siv_id", $sivId)
                    ->findAll();

                foreach ($sivItems as $item) {
                    $itemId = $item->item_id;
                    $quantityToDeduct = $item->quantity_issued;

                    // Find the oldest batches with available stock for this item
                    $batches = $this->rawMaterialBatchModel
                        ->where("item_id", $itemId)
                        ->where("current_stock >", 0)
                        ->orderBy("created_at", "ASC")
                        ->findAll();

                    foreach ($batches as $batch) {
                        if ($quantityToDeduct <= 0) {
                            break;
                        }

                        // Determine how much to deduct from the current batch
                        $deductQuantity = min(
                            $quantityToDeduct,
                            $batch->current_stock
                        );
                        $newBatchStock =
                            $batch->current_stock - $deductQuantity;

                        // Update the batch's current stock
                        $this->rawMaterialBatchModel->update($batch->id, [
                            "current_stock" => $newBatchStock
                        ]);

                        // Update the RawMaterial master stock
                        $this->rawMaterialModel->deductStock(
                            $itemId,
                            $deductQuantity
                        );

                        // Create a new Stock Ledger entry
                        $this->stockLedgerModel->addEntry([
                            "batch_id" => $batch->id,
                            "transaction_type" => "issue",
                            "transaction_reference_id" => $sivId,
                            "transaction_reference_table" => "store_issues",
                            "quantity" => -$deductQuantity, // Use negative for issues
                            "balance" => $this->rawMaterialModel->find($itemId)
                                ->current_stock
                        ]);

                        $quantityToDeduct -= $deductQuantity;
                    }
                }
            }
        }
        return $data;
    }

    /**
     * Retrieves all raw material items linked to a specific SIV.
     * Joins the main SIV table to its items table.
     * @param int $sivId The ID of the SIV.
     * @return array List of SIV items as objects with raw_material_id and quantity_required properties.
     */
    public function getSIVItems(int $sivId)
    {
        // Fetch raw material ID and the required quantity from the junction table
        return $this->db
            ->table("store_issue_items")
            ->where("siv_id", $sivId)
            ->where("deleted_at", null)
            ->orderBy("id", "ASC")
            ->get()
            ->getResult();
    }

    /**
     * Get internal SIVs (department issues)
     *
     * @param array $filters Additional filters
     * @return array
     */
    public function getInternalSIVs(array $filters = [])
    {
        $filters["transaction_type"] = "internal";
        return $this->getSIVsByFilters($filters);
    }

    /**
     * Get external SIVs (customer issues)
     *
     * @param array $filters Additional filters
     * @return array
     */
    public function getExternalSIVs(array $filters = [])
    {
        $filters["transaction_type"] = "external";
        return $this->getSIVsByFilters($filters);
    }

    /**
     * Retrieves the total count of SIVs for a specific department.
     *
     * @param int $departmentId The ID of the department.
     * @return int The count of SIVs.
     */
    public function countByDepartment(int $departmentId): int
    {
        return $this->where("department_id", $departmentId)->countAllResults();
    }

    /**
     * Retrieves SIVs that are pending approval.
     *
     * @return array List of pending SIV objects.
     */
    public function getPendingSIVs()
    {
        return $this->where("status", "pending")->findAll();
    }

    /**
     * Retrieves the total count of SIVs based on their status.
     *
     * @param string $status The status to filter by (e.g., 'pending', 'issued', 'cancelled').
     * @return int The count of SIVs with the specified status.
     */
    public function countByStatus(string $status): int
    {
        return $this->where("status", $status)->countAllResults();
    }

    /**
     * Retrieves the most recent SIVs with their department and issuer details.
     *
     * @param int $limit The number of records to retrieve.
     * @return array List of recent SIV objects.
     */
    public function getRecentSIVs(int $limit = 5)
    {
        return $this->select(
            "store_issues.*, departments.title as dept_name, users.first_name, users.last_name"
        )
            ->join(
                "departments",
                "departments.id = store_issues.department_id",
                "left"
            )
            ->join("users", "users.id = store_issues.issued_by", "left")
            ->orderBy("store_issues.created_at", "DESC")
            ->findAll($limit);
    }

    /**
     * Retrieves the total quantity of items issued within a specific date range.
     *
     * @param string $startDate The start date (YYYY-MM-DD).
     * @param string $endDate The end date (YYYY-MM-DD).
     * @return float The total quantity issued.
     */
    public function getTotalIssuedQuantityByDateRange(
        string $startDate,
        string $endDate
    ): float {
        $builder = $this->db->table("store_issue_items as sivi");
        $builder->selectSum("sivi.quantity_issued");
        $builder->join("store_issues as siv", "siv.id = sivi.siv_id");
        $builder->where("siv.issue_date >=", $startDate);
        $builder->where("siv.issue_date <=", $endDate);
        $builder->where("siv.status", "issued");

        $result = $builder->get()->getRow();
        return (float) ($result->quantity_issued ?? 0);
    }

    /**
     * Retrieves the total quantity of items issued for a specific item.
     *
     * @param int $itemId The ID of the item.
     * @return float The total quantity issued for the item.
     */
    public function getTotalIssuedQuantityByItem(int $itemId): float
    {
        $builder = $this->db->table("store_issue_items as sivi");
        $builder->selectSum("sivi.quantity_issued");
        $builder->join("store_issues as siv", "siv.id = sivi.siv_id");
        $builder->where("sivi.item_id", $itemId);
        $builder->where("siv.status", "issued");

        $result = $builder->get()->getRow();
        return (float) ($result->quantity_issued ?? 0);
    }

    /**
     * Get the latest reference number
     */
    public function getLatestReferenceNumber()
    {
        return $this->select("reference_number")
            ->orderBy("id", "DESC")
            ->first();
    }

    /**
     * Generates a unique hash id.
     *
     * @return string The unique hash id.
     */
    public function generateUniqueHashId(): string
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }

    /**
     * Generates a unique and sequential reference number for financial documents (SIV, PR, PO).
     *
     * The generated reference number follows the format: PREFIX-YYYY-XXXX
     * - Uses a database transaction to ensure atomicity and consistency.
     *
     * @param string $type The document type: 'store_issues', 'purchase_requisition', or 'purchase_orders'.
     * @return string The generated reference number, e.g., "SIV-2025-0003".
     * @throws \RuntimeException If the database transaction fails.
     */
    public function generateReferenceNumber(
        string $type = "store_issues"
    ): string {
        $db = \Config\Database::connect();
        $currentYear = date("Y");
        $invoiceNumber = "";

        // Start transaction to lock the tracker table row
        $db->transStart();

        // Check if an entry exists for the type and year
        $query = $db
            ->table("purchasing_number_tracker")
            ->where(["type" => $type])
            ->get();

        if ($query->getNumRows() > 0) {
            // Increment the last number
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;

            // Update the last number
            $db->table("purchasing_number_tracker")
                ->where(["type" => $type])
                ->update(["last_number" => $newNumber]);
        } else {
            // Create an entry for the new type and year
            $newNumber = 1;
            $db->table("purchasing_number_tracker")->insert([
                "type" => $type,
                "last_number" => $newNumber
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            // If the transaction failed, throw an exception
            throw new RuntimeException(
                "Failed to generate reference number for type: " . $type
            );
        }

        // Determine the prefix based on the type
        $prefix = match ($type) {
            "store_issues" => "SIV",
            default => "SIV" // Defaults to SIV for 'store_issues'
        };

        $referenceNumber = sprintf("%07d", $newNumber);
        return $invoiceNumber;
    }

    /**
     * Generate the next sequential reference number for a Purchase Requisition (PR) for the current year.
     *
     * The reference number follows the format: PR-YYYY-XXXX
     * - PI: A fixed prefix indicating Purchase Requisition.
     * - YYYY: The current year.
     * - XXXX: A 4-digit incrementing number starting from 0001 each year.
     *
     * If a last reference number exists and is from the current year, this method increments its numeric part.
     * If no reference exists or the last reference is from a different year, numbering starts from 0001.
     *
     * @param object|null $lastReference The last reference object containing `reference_number` (e.g., "PR-2025-0032").
     * @return string The next formatted reference number (e.g., "PR-2025-0033").
     */

    public function generateNextReferenceNumber($lastReference)
    {
        // If there is no last reference, start from 1
        if (!$lastReference || !$lastReference->reference_number) {
            return sprintf("%07d", 1);
        }

        $lastReferenceNumber = $lastReference->reference_number;

        // Check if the reference number is already in the 7-digit format
        if (preg_match('/^\d{7}$/', $lastReferenceNumber)) {
            // It's already a 7-digit number, just increment it
            $lastNumber = (int) $lastReferenceNumber;
            $newNumber = $lastNumber + 1;
            return sprintf("%07d", $newNumber);
        }

        // Try to extract number from hyphen-separated format
        $lastParts = explode("-", $lastReferenceNumber);

        // If we have multiple parts, try to find the numeric part
        if (count($lastParts) > 1) {
            // Look for the numeric part (could be in different positions)
            foreach ($lastParts as $part) {
                if (is_numeric($part)) {
                    $lastNumber = (int) $part;
                    $newNumber = $lastNumber + 1;
                    return sprintf("%07d", $newNumber);
                }
            }
        } else {
            // If it's not hyphen-separated, try to extract the number directly
            if (is_numeric($lastReferenceNumber)) {
                $lastNumber = (int) $lastReferenceNumber;
                $newNumber = $lastNumber + 1;
                return sprintf("%07d", $newNumber);
            }
        }

        // Fallback: if nothing works, start from 1
        return sprintf("%07d", 1);
    }
}
