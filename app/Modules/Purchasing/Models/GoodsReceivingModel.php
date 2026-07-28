<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class GoodsReceivingModel extends Model
{
    protected $table = "goods_receiving";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $returnType = \App\Modules\Purchasing\Entities\GoodsReceiving::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        "hash_id",
        "reference_number",
        "purchase_order_id",
        "item_type",
        "supplier_id",
        "receipt_date",
        "sub_total_amount",
        "tax_amount",
        "discount_amount",
        "total_amount",
        "grand_total_amount",
        "status",
        "received_by",
        "supplier_delivery_note_number",
        "terms",
        "memos",
        "delivery_note_number",
        "carrier_name",
        "vehicle_number",
        "received_at",
        "inspected_by",
        "inspected_at",
        "posted_by",
        "posted_at",
        "notes",
        "inspection_notes",
        "rejection_reason",
        "approved_at",
        "approved_by",        
        "updated_by",
        "created_by",
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = "datetime";
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";
    protected $deletedField = "deleted_at";

    // Callback to generate the GRV number
    //protected $beforeInsert = ['generateGRVNumber'];

    //protected $beforeInsert = ["calculateTotals"];
    //protected $beforeUpdate = ["calculateTotals"];

    /**
     * Calculate financial totals for the goods receiving document
     */
    protected function calculateTotals(array $data)
    {
        if (isset($data["data"]["id"]) || isset($data["id"])) {
            $receivingId = $data["data"]["id"] ?? $data["id"];

            // Get all items for this goods receiving
            $itemModel = new GoodsReceivingItemModel();
            $items = $itemModel->where("grv_id", $receivingId)->findAll();

            $subTotal = 0;
            $taxTotal = 0;
            $total = 0;

            foreach ($items as $item) {
                $lineTotal = $item->unit_price * $item->quantity_received;
                $subTotal += $lineTotal;
                $taxTotal += $item->line_tax_amount;
            }

            $data["data"]["sub_total_amount"] = $subTotal;
            $data["data"]["tax_amount"] = $taxTotal;

            // Calculate total before discount
            $totalBeforeDiscount = $subTotal + $taxTotal;

            // Apply discount (can be percentage or fixed amount)
            $discountAmount = $data["data"]["discount_amount"] ?? 0;

            // If discount is stored as percentage, calculate the amount
            if (
                isset($data["data"]["discount_percentage"]) &&
                $data["data"]["discount_percentage"] > 0
            ) {
                $discountPercentage = $data["data"]["discount_percentage"];
                $discountAmount =
                    ($totalBeforeDiscount * $discountPercentage) / 100;
            }

            $data["data"]["discount_amount"] = $discountAmount;
            $data["data"]["total_amount"] =
                $totalBeforeDiscount - $discountAmount;

            // Grand total (could include shipping, handling, etc.)
            $additionalCharges = $data["data"]["additional_charges"] ?? 0;
            $data["data"]["grand_total_amount"] =
                $data["data"]["total_amount"] + $additionalCharges;
        }

        return $data;
    }

    /**
     * Recalculate totals for a specific goods receiving document
     */
    public function recalculateTotals($receivingId)
    {
        $itemModel = new GoodsReceivingItemModel();
        $items = $itemModel->where("grv_id", $receivingId)->findAll();

        $subTotal = 0;
        $taxTotal = 0;

        foreach ($items as $item) {
            $lineTotal = $item->unit_price * $item->quantity_received;
            $subTotal += $lineTotal;
            $taxTotal += $item->line_tax_amount;
        }

        $totalBeforeDiscount = $subTotal + $taxTotal;

        // Get current discount amount from the document
        $document = $this->find($receivingId);
        $discountAmount = $document->discount_amount ?? 0;
        $additionalCharges = $document->additional_charges ?? 0;

        $totalAmount = $totalBeforeDiscount - $discountAmount;
        $grandTotal = $totalAmount + $additionalCharges;

        // Update the document
        $this->update($receivingId, [
            "sub_total_amount" => $subTotal,
            "tax_amount" => $taxTotal,
            "total_amount" => $totalAmount,
            "grand_total_amount" => $grandTotal
        ]);

        return [
            "sub_total_amount" => $subTotal,
            "tax_amount" => $taxTotal,
            "total_amount" => $totalAmount,
            "grand_total_amount" => $grandTotal
        ];
    }

    /**
     * Apply discount to goods receiving document
     */
    public function applyDiscount(
        $receivingId,
        $discountAmount,
        $discountType = "fixed"
    ) {
        $document = $this->find($receivingId);

        if (!$document) {
            return false;
        }

        if ($discountType === "percentage") {
            // Calculate discount amount from percentage
            $totalBeforeDiscount =
                $document["sub_total_amount"] + $document["tax_amount"];
            $discountAmount = ($totalBeforeDiscount * $discountAmount) / 100;
        }

        $this->update($receivingId, [
            "discount_amount" => $discountAmount
        ]);

        // Recalculate totals
        return $this->recalculateTotals($receivingId);
    }

    protected function generateGRVNumber(array $data)
    {
        $year = date("Y");
        $prefix = "GRV-" . $year . "-";

        $lastGRV = $this->select("reference_number")
            ->like("reference_number", $prefix, "after")
            ->orderBy("id", "DESC")
            ->first();

        $number = 1;
        if ($lastGRV) {
            $lastNumber = explode("-", $lastGRV->reference_number);
            $number = intval(end($lastNumber)) + 1;
        }

        $data["data"]["reference_number"] = $prefix . sprintf("%04d", $number);
        $data["data"]["received_by"] = auth()->id();

        return $data;
    }

    /**
     * Retrieve an requisition by its hash ID.
     *
     * This method queries the database to find a single record
     * that matches the provided hash ID. If found, it returns
     * the requisition; otherwise, it returns null.
     *
     * @param string $hashId The hash ID of the requisition to retrieve.
     * @return object|null The retrieved requisition object or null if not found.
     */
    public function getGRVByHashId(string $hashId)
    {
        return $this->where("hash_id", $hashId)->first();
    }

    /**
     * Fetches inventory transaction history with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'order_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getGRVsByFilters(array $filters = [])
    {
        $builder = $this->db->table("goods_receiving as grv");

        // Explicitly list ALL columns from grv — this satisfies ONLY_FULL_GROUP_BY
        $builder->select(
            '
            grv.*,
            u.first_name,
            u.last_name,
            po.reference_number AS po_number,
            s.name AS supp_name,
            s.phone AS supp_phone,
            s.tin AS supp_tin,
            COUNT(DISTINCT grvi.id) as items_count,
            SUM(grv.grand_total_amount) AS grand_total_amount,
            COALESCE(SUM(grvi.quantity_received * grvi.unit_price), 0) AS grv_total
        ',
            false
        );

        $builder->join(
            "goods_receiving_items as grvi",
            "grvi.grv_id = grv.id",
            "left"
        );
        $builder->join(
            "purchase_orders as po",
            "po.id = grv.purchase_order_id",
            "left"
        );
        $builder->join("users as u", "u.id = grv.received_by", "left");
        $builder->join("suppliers as s", "s.id = grv.supplier_id", "left");
        $builder->join("vehicles as v", "v.id = grvi.vehicle_id", "left");

        // Filters
        if (!empty($filters["start_date"])) {
            $builder->where("grv.receipt_date >=", $filters["start_date"]);
        }
        if (!empty($filters["end_date"])) {
            $builder->where("grv.receipt_date <=", $filters["end_date"]);
        }

        if (!empty($filters["supplier_name"])) {
            if (is_array($filters["supplier_name"])) {
                $builder->whereIn("s.name", $filters["supplier_name"]);
            } else {
                $builder->where("s.name", $filters["supplier_name"]);
            }
        }

        if (!empty($filters["vehicle_id"])) {
            if (is_array($filters["vehicle_id"])) {
                $builder->whereIn("v.id", $filters["vehicle_id"]);
            } else {
                $builder->where("v.id", $filters["vehicle_id"]);
            }
        }   

        if (!empty($filters["approval_status"])) {
            if (is_array($filters["approval_status"])) {
                $builder->whereIn("grv.status", $filters["approval_status"]);
            } else {
                $builder->where("grv.status", $filters["approval_status"]);
            }
        }             


        // Filter by reference number
        if (!empty($filters["reference_number"])) {
            $builder->like(
                "grv.reference_number",
                $filters["reference_number"]
            );
        }        

        if (!empty($filters["item_search"])) {
            $search = $filters["item_search"];
            $builder
                ->groupStart()
                ->like("u.first_name", $search)
                ->orLike("u.last_name", $search)
                ->orLike("s.name", $search)
                ->orLike("s.tin", $search)
                ->orLike("s.phone", $search)
                ->orLike("v.plate_number", $search)
                ->orLike("grv.reference_number", $search)
                ->orLike("grv.supplier_delivery_note_number", $search)
                ->orLike("grv.terms", $search)
                ->orLike("grv.memos", $search)
                ->orLike("grv.status", $search)
                ->orLike("grvi.item_code", $search)
                ->orLike("grvi.item_description", $search)                
                ->groupEnd();
        }

        $builder->groupBy("grv.id");
        $builder->orderBy("grv.receipt_date", "DESC");

        return $builder->get()->getResult();
    }

    /**
     * Fetches inventory transaction history with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'order_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getGRVsBySupplierIdByFilters(
        array $filters = [],
        int $supplierId = 0
    ) {
        $builder = $this->db->table("goods_receiving as grv");

        $builder->select(
            '
            grv.*,
            po.reference_number AS po_number,
            s.name AS supp_name,
            u.first_name,
            u.last_name,
            COALESCE(SUM(grvi.quantity_received * grvi.unit_price), 0) AS grv_total
        ',
            false
        ); // false = don't escape this select (important!)

        $builder->join(
            "goods_receiving_items as grvi",
            "grvi.grv_id = grv.id",
            "left"
        );
        $builder->join(
            "purchase_orders as po",
            "po.id = grv.purchase_order_id",
            "left"
        );
        $builder->join("suppliers as s", "s.id = grv.supplier_id", "left");
        $builder->join("users as u", "u.id = grv.received_by", "left");

        // Filters
        $builder->where("grv.supplier_id", $supplierId);

        if (!empty($filters["start_date"])) {
            $builder->where("grv.receipt_date >=", $filters["start_date"]);
        }
        if (!empty($filters["end_date"])) {
            $builder->where("grv.receipt_date <=", $filters["end_date"]);
        }
        if (!empty($filters["supplier_name"])) {
            if (is_array($filters["supplier_name"])) {
                $builder->whereIn("s.name", $filters["supplier_name"]);
            } else {
                $builder->where("s.name", $filters["supplier_name"]);
            }
        }
        if (!empty($filters["approval_status"])) {
            if (is_array($filters["approval_status"])) {
                $builder->whereIn("grv.status", $filters["approval_status"]);
            } else {
                $builder->where("grv.status", $filters["approval_status"]);
            }
        }
        if (!empty($filters["item_search"])) {
            $builder->groupStart();
            $search = $filters["item_search"];
            $builder
                ->like("u.first_name", $search)
                ->orLike("u.last_name", $search)
                ->orLike("grv.reference_number", $search)
                ->orLike("grv.supplier_delivery_note_number", $search)
                ->orLike("grv.terms", $search)
                ->orLike("grv.memos", $search)
                ->orLike("grv.notes", $search)
                ->orLike("grv.inspection_notes", $search)
                ->orLike("s.name", $search)
                ->orLike("s.phone", $search);
            $builder->groupEnd();
        }

        // Critical fixes:
        $builder->groupBy("grv.id"); // Group by the main GRV record, not the items
        $builder->orderBy("grv.receipt_date", "DESC");

        return $builder->get()->getResult();
    }

    /**
     * Calculates the grand total amount for a specific GRV including tax.
     *
     * @param int $grvId The ID of the goods receiving voucher.
     * @return float The calculated grand total amount including tax.
     */
    public function getGrandTotalAmount(int $grvId): float
    {
        $builder = $this->db->table("goods_receiving_items");

        $builder->select("
            SUM(
                (quantity_received * unit_price) + 
                ((quantity_received * unit_price) * COALESCE(tax_rate, 0))
            ) AS grand_total
        ");
        $builder->where("grv_id", $grvId);
        $query = $builder->get();
        $result = $query->getRow();

        // Return 0 if no results are found to avoid errors
        return (float) ($result->grand_total ?? 0);
    }

    /**
     * Gets the count of orders created today.
     */
    public function getGRVsToday(): int
    {
        $today = Time::today()->toDateString();

        return $this->where("DATE(receipt_date)", $today)->countAllResults();
    }

    /**
     * Gets the count of orders created in the last 7 days.
     */
    public function getGRVsLast7Days(): int
    {
        $sevenDaysAgo = Time::now()->subDays(7)->toDateString();

        return $this->where(
            "DATE(receipt_date) >=",
            $sevenDaysAgo
        )->countAllResults();
    }

    /**
     * Gets the count of orders created in the last 30 days.
     */
    public function getGRVsLast30Days(): int
    {
        $thirtyDaysAgo = Time::now()->subDays(30)->toDateString();

        return $this->where(
            "DATE(receipt_date) >=",
            $thirtyDaysAgo
        )->countAllResults();
    }

    /**
     * Retrieves the total amount of purchase orders for a specific period.
     *
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total amount of purchase orders within the specified period.
     */
    public function getTotalGRVAmountByPeriod(
        string $startDate,
        string $endDate
    ): float {
        $builder = $this->db->table("goods_receiving_items as grvi");
        $builder->select(
            "SUM(grvi.quantity_received * grvi.unit_price) as grand_total"
        );
        $builder->join("goods_receiving as grv", "grv.id = grvi.grv_id");
        $builder->where("grv.receipt_date >=", $startDate);
        $builder->where("grv.receipt_date <=", $endDate);

        $query = $builder->get();
        $result = $query->getRow();

        // Return 0 if no results are found to avoid errors
        return (float) ($result->grand_total ?? 0.0);
    }

    /**
     * Retrieves the total amount of purchase orders for a specific period.
     *
     */
    public function getSuppliersForFilters()
    {
        return $this->db
            ->table("goods_receiving grv")
            ->distinct()
            ->select("grv.supplier_id, s.name as supp_name")
            ->join("suppliers s", "s.id = grv.supplier_id", "left")
            ->where("grv.supplier_id IS NOT NULL")
            ->orderBy("s.name", "ASC")
            ->get()
            ->getResult();
    }

    /**
     * Get Vehicles For Filters
     */
    public function getVehiclesForFilters()
    {
        return $this->db
            ->table("goods_receiving_items grvi")
            ->distinct()
            ->select("grvi.vehicle_id, v.plate_number")
            ->join("vehicles v", "v.id = grvi.vehicle_id", "left")
            ->where("grvi.vehicle_id > ", 0)
            ->orderBy("v.plate_number", "ASC")
            ->get()
            ->getResult();
    }


    /**
     * Sums the total amount of GRVs based on their type and the associated supplier ID.
     *
     * This method calculates the total sum of GRVs from the `goods_receiving` table
     * that match the specified type(s) and supplier ID.
     *
     * @param array $type An array of document types to filter by (e.g., ['quote', 'sales_invoice']).
     * @param int $supplierId The ID of the supplier whose financial document sum needs to be calculated.
     * @return float Returns the total sum of financial documents if found, or 0 if no matching records exist.
     */
    public function sumGRVsBySupplierId(int $supplierId = 0)
    {
        if (empty($supplierId)) {
            return 0; // Ensure a valid supplier ID is provided
        }

        $builder = $this->db->table("goods_receiving_items as grvi");

        $builder->select(
            "SUM(grvi.quantity_received * grvi.unit_price) as grand_total"
        );
        $builder->join("goods_receiving as grv", "grv.id = grvi.grv_id");

        $builder->where("grv.supplier_id", $supplierId);
        $query = $builder->get();
        $result = $query->getRow();

        // Return 0 if no results are found to avoid errors
        return (float) ($result->grand_total ?? 0);
    }

    /**
     * Retrieves all line items for a specific GRV.
     * This method is crucial for the approval process.
     * * IMPORTANT: This assumes 'goods_receiving_items' table exists.
     * It must include fields: id, grv_id, item_id, quantity_received, warehouse_location_id.
     *
     * @param int $grvId
     * @return array
     */
    public function getGRVItems(int $grvId)
    {
        return $this->db
            ->table("goods_receiving_items")
            ->select("item_id, quantity_received, warehouse_location_id")
            ->where("grv_id", $grvId)
            ->get()
            ->getResult();
    }

    /**
     * Creates a new Goods Receiving Voucher from an approved Purchase Order.
     * Handles validation, ID generation, item copying, and status updates.
     *
     * @param int $prId
     * @param array $data Input data (supplier_id, expected_delivery_date, etc.)
     * @param int $userId ID of the user creating the GRV
     * @return array Result ['success' => bool, 'hash_id' => string|null, 'message' => string]
     * @throws \Exception
     */
    public function createGRVFromPO(int $poId, array $data, int $userId): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $purchasingType = "goods_receiving";

        try {
            $poModel = new PurchaseOrderModel();
            $poItemsModel = new PurchaseOrderItemModel();

            $grvModel = new GoodsReceivingModel();
            $grvItemsModel = new GoodsReceivingItemModel();

            // Validate PR
            $po = $poModel->find($poId);
            if (!$po) {
                throw new \Exception("PO not found");
            }
            if ($po->approval_status !== "approved") {
                throw new \Exception("PO must be approved");
            }
            if ($po->converted_to_po_id) {
                throw new \Exception("PO already converted to GRV");
            }

            // Generate IDs
            $hashId = $this->generateUniqueHashId();
            //$lastReferenceNumber = $this->getLatestReferenceNumber();
            $referenceNumber = $this->generateReferenceNumber($purchasingType);

            // Prepare PO Data
            $grvData = [
                "hash_id" => $hashId,
                "reference_number" => $referenceNumber,
                "purchase_order_id" => $poId,
                "supplier_id" => $data["supplier_id"],
                "receipt_date" => date("Y-m-d"),
                //'sub_total_amount' => $data['sub_total_amount'],
                //'tax_amount' => $data['tax_amount'],
                //'grand_total_amount' => $data['grand_total_amount'],
                "memos" => $data["notes"] ?? null,
                "item_type" => "equipment",
                "status" => "draft",
                "received_by" => $userId,
                "created_by" => $userId,
                "received_at" => date("Y-m-d H:i:s")
            ];

            // Insert GRV
            $grvId = $this->protect(false)->insert($grvData);
            if (!$grvId) {
                throw new \Exception("Failed to create GRV");
            }

            // Copy Items
            $poItems = $poItemsModel->getItemsForOrder($poId);
            $subtotal = 0;

            foreach ($poItems as $poItem) {
                $receivedQty = floatval($poItem->ordered_qty ?? 0);

                // Skip items with zero quantity
                if ($receivedQty <= 0) {
                    continue;
                }

                $orderedQty = floatval($poItem->ordered_qty);
                $unitPrice = floatval($poItem->unit_price);

                // For now, accepted_quantity = received_quantity (quality inspection comes later)
                $acceptedQty = $receivedQty;
                $rejectedQty = 0;
                $qualityStatus = "pending"; // Will be updated during inspection

                $grvItemData = [
                    "grv_id" => $grvId,
                    "po_item_id" => $poId,
                    "item_type" => "equipment",
                    "item_id" => $poItem->item_id,
                    "item_code" => $poItem->item_code,
                    "item_description" => $poItem->item_description,
                    "quantity_ordered" => $poItem->ordered_qty,
                    "quantity_received" => $poItem->ordered_qty,
                    "quantity_accepted" => $acceptedQty,
                    "quantity_rejected" => $rejectedQty,
                    "unit_price" => $poItem->unit_price,
                    "line_total" => $poItem->line_total_amount,
                    "unit_of_measure" => $poItem->unit_of_measure,
                    "tax_rate" => $poItem->tax_rate,
                    "line_tax_amount" => $poItem->line_tax_amount
                ];
                $grvItemsModel->insert($grvItemData);

                // Update PO Receiving Status
                //$this->updatePOReceivingStatus($poItem->purchase_order_item_id, $acceptedQty);
            }

            $totals = $grvModel->recalculateTotals($grvId);

            // Update PO Totals (if needed, currently 0)
            /* $this->protect(false)->update($grvId, [
                'sub_total_amount' => 0,
                'total_amount' => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            */
            // Update Purchase Order status if needed
            $this->updatePurchaseOrderStatus($poId);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception("Transaction failed");
            }

            return ["success" => true, "hash_id" => $hashId];
        } catch (\Exception $e) {
            $db->transRollback();
            // Re-throw or return error
            throw $e;
        }
    }

    /**
     * Update PO item receiving status
     */
    public function updatePOReceivingStatus(int $poItemId, float $receivedQty)
    {
        $receivingStatusModel = new POReceivingStatusModel();
        $poModel = new PurchaseOrderModel();
        $poItemModel = new PurchaseOrderItemModel();

        // Get current receiving status
        $status = $receivingStatusModel
            ->where("purchase_order_item_id", $poItemId)
            ->first();

        if ($status) {
            // Update existing status
            $newReceivedQty = $status->received_quantity + $receivedQty;

            $receivingStatusModel->update($status->id, [
                "received_quantity" => $newReceivedQty,
                "last_received_at" => date("Y-m-d H:i:s")
            ]);
        } else {
            // Create new status record
            $poItem = $poItemModel->find($poItemId);

            $receivingStatusModel->insert([
                "purchase_order_id" => $poItem->purchase_order_id,
                "purchase_order_item_id" => $poItemId,
                "ordered_quantity" => $poItem->quantity,
                "received_quantity" => $receivedQty,
                "last_received_at" => date("Y-m-d H:i:s")
            ]);
        }
    }

    /**
     * Update Purchase Order approval status based on receiving progress
     */
    public function updatePurchaseOrderStatus(int $purchaseOrderId)
    {
        $receivingStatusModel = new POReceivingStatusModel();
        $poModel = new PurchaseOrderModel();
        $poItemModel = new PurchaseOrderItemModel();

        // Check if all items are fully received
        $receivingStatus = $receivingStatusModel
            ->select(
                'SUM(ordered_quantity) as total_ordered, 
                      SUM(received_quantity) as total_received'
            )
            ->where("purchase_order_id", $purchaseOrderId)
            ->first();

        $po = $poModel->find($purchaseOrderId);

        if (!$po) {
            return;
        }

        // Calculate total ordered from PO items (in case receiving status is not yet initialized)
        $poItems = $poItemModel
            ->selectSum("quantity", "total_ordered")
            ->where("purchase_order_id", $purchaseOrderId)
            ->first();

        $totalOrdered = $poItems->total_ordered ?? 0;
        $totalReceived = $receivingStatus->total_received ?? 0;

        // Determine new status
        if ($totalReceived >= $totalOrdered) {
            // Fully received
            $newStatus = "fully_received";
        } elseif ($totalReceived > 0 && $totalReceived < $totalOrdered) {
            // Partially received
            $newStatus = "partially_received";
        } else {
            // No change - keep current status
            return;
        }

        // Update PO status if changed
        if ($po->approval_status !== $newStatus) {
            $poModel->update($purchaseOrderId, [
                "approval_status" => $newStatus,
                "updated_at" => date("Y-m-d H:i:s")
            ]);
        }
    }

    /**
     * Generate unique hash id
     */
    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }

    /**
     * Get the latest reference number from the database.
     *
     * @return string|null The latest reference number or null if none exists.
     */
    public function getLatestReferenceNumber()
    {
        return $this->select("reference_number")
            ->orderBy("id", "DESC")
            ->first();
    }

    /**
     * Generate the next sequential reference number for a Purchase Requisition (SR) for the current year.
     *
     * The reference number follows the format: XXXXXXX
     * - PI: A fixed prefix indicating Purchase Requisition.
     * - YYYY: The current year.
     * - XXXXXXX: A 7-digit incrementing number starting from 0001 each year.
     *
     * If a last reference number exists and is from the current year, this method increments its numeric part.
     * If no reference exists or the last reference is from a different year, numbering starts from 0001.
     *
     * @param object|null $lastReference The last reference object containing `reference_number` (e.g., "PR-0005051").
     * @return string The next formatted reference number (e.g., "PR-0005051").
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

    /**
     * Generate the next sequential reference number for a Goods Receiving Voucher (GRV) for the current year.
     *
     * The reference number follows the format: GRV-YYYY-XXXX
     * - GRV: A fixed prefix indicating Goods Receiving Voucher.
     * - YYYY: The current year.
     * - XXXX: A 7-digit incrementing number starting from 0000001 each year.
     *
     * If a last reference number exists and is from the current year, this method increments its numeric part.
     * If no reference exists or the last reference is from a different year, numbering starts from 0000001.
     *
     * @param object|null $lastReference The last reference object containing `reference_number` (e.g., "GRV-2025-0000001").
     * @return string The next formatted reference number (e.g., "GRV-2025-0000002").
     */

    public function generateReferenceNumber(
        string $type = "goods_receiving"
    ): string {
        $db = \Config\Database::connect();
        $referenceNumber = "";

        // Start transaction to lock the tracker table row
        $db->transStart();

        // Check if an entry exists for the type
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
            "goods_receiving" => "GR",
            default => "GR" // Defaults to GR for 'goods_receiving'
        };

        // Format the reference number (e.g., "0000001")
        $referenceNumber = sprintf("%07d", $newNumber);

        return $referenceNumber;
    }
}
