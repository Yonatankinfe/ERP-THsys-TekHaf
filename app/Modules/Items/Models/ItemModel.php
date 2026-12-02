<?php
namespace App\Modules\Items\Models;

use CodeIgniter\Model;
use Config\Inventory;
use App\Modules\Items\Models\ItemCategoryModel;

class ItemModel extends Model
{
    protected $table = "items";
    protected $primaryKey = "id";
    protected $returnType = \App\Modules\Items\Entities\Item::class;
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $itemCategories = [];
    public $categoriesKeys = [];
    public $itemCategoryTypes = [];
    public $categoriesTypesKeys = [];
    public $stockItemCategoryTypes = [];
    public $stockItemCategoriesTypesKeys = [];
    public $taxRates = [];

    protected $allowedFields = [
        "hash_id",
        "account_id",
        "user_id",
        "category_id",
        "category_type",
        "brand_id",
        "vendor_id",
        "alternate_vendor_id",
        "country_id",
        "code",
        "title",
        "description",
        "opening_balance",
        "current_quantity",
        "quantity",
        "weighted_average_cost",
        "selling_price",
        "price",
        "image",
        "item_condition",
        "is_in_active",
        "default_tax_rate_id",
        "expiry_at",
        "minimum_stock",
        "reorder_quantity",
        "part_number",
        "type",
        "location",
        "stocking_unit_measurement",
        "substitution",
        "notes",
        "slug",
        "manufacturer_id",
        "manufacturer_name",
        "model_year",
        "model_number",
        "updated_by",
        "usage_count",
        "last_used_date",
        "created_at",
        "updated_at"
    ];

    public $validationRules = [];
    public array $itemTypes = [];
    public array $itemStockingUnitMeasurements = [];
    public string $stockingUnitMeasurementsKeys = '';
    public string $typesKeys = '';
    public string $taxRatesKeys = '';
    protected $useTimestamps = true;
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";
    protected $deletedField = "deleted_at";

    public function __construct()
    {
        parent::__construct();

        $categoryModel = model(ItemCategoryModel::class);
        $categories = $categoryModel->orderBy("name", "ASC")->findAll();

        $this->itemCategories = [];
        foreach ($categories as $category) {
            $this->itemCategories[$category->id] = $category->name;
        }

        $this->itemCategoryTypes = [
            "consumables" => lang("Items.labelConsumables"),
            "export" => lang("Items.labelExport"),
            "furniture" => lang("Items.labelFurniture"),
            "implements" => lang("Items.labelImplements"),
            "it_equipment" => lang("Items.labelITEquipment"),
            "maintenance" => lang("Items.labelMaintenance"),
            "office_supplies" => lang("Items.labelOfficeSupplies"),
            "other" => lang("Items.labelOther"),
            "raw_materials" => lang("Items.labelRawMaterials"),
            "spareparts" => lang("Items.labelSpareParts"),
            "thresher" => lang("Items.labelThresher"),
            "tractors" => lang("Items.labelTractors"),
            "transport" => lang("Items.labelTransport"),
            "tyre" => lang("Items.labelTyre")
        ];

        $this->stockItemCategoryTypes = [
            "spareparts" => lang("Items.labelSpareParts"),
            "tractors" => lang("Items.labelTractors"),
            "implements" => lang("Items.labelImplements"),
            "thresher" => lang("Items.labelThresher")
        ];

        $this->itemTypes = [
            "stock_item" => lang("Items.labelStockItem"),
            "non_stock_item" => lang("Items.labelNonStockItem"),
            "description_only" => lang("Items.labelDescriptionOnly")
        ];

        $this->itemStockingUnitMeasurements = [
            "PCS" => "PCS (Pieces)",
            "UNIT" => "UNIT",
            "SET" => "SET",
            "PKT" => "PKT (Packet)",
            "BOX" => "BOX",
            "BAG" => "BAG",
            "LTR" => "LTR (Liter)",
            "CAN" => "CAN",
            "DRUM" => "DRUM",
            "BOTTLE" => "BOTTLE",
            "KG" => "KG (Kilogram)",
            "METER" => "METER",
            "ROLL" => "ROLL",
            "PAIR" => "PAIR",
            "TON" => "TON",
            "REEM" => "REEM",
            "HOUR" => "HOUR"
        ];

        $this->categoriesTypesKeys = implode(
            ",",
            array_keys($this->itemCategoryTypes)
        );

        // Stock item categories
        $this->stockItemCategoriesTypesKeys = implode(
            ",",
            array_keys($this->stockItemCategoryTypes)
        );

        $this->stockingUnitMeasurementsKeys = implode(
            ",",
            array_keys($this->itemStockingUnitMeasurements)
        );
        $this->typesKeys = implode(",", array_keys($this->itemTypes));

        $this->taxRates = [
            "1" => "VAT - 0%",
            "2" => "VAT - 15%"
        ];

        $this->taxRatesKeys = implode(",", array_keys($this->taxRates));

        $this->validationRules = [
            "id" => [
                "rules" => "permit_empty|numeric"
            ],
            "code" => [
                "label" => lang("Items.itemCode"),
                "rules" =>
                    "required|min_length[4]|is_unique[items.code,id,{id}]",
                "errors" => [
                    "is_unique" =>
                        'The Code "{value}" already exists. Please use another code.',
                    "required" => "The Code is required and cannot be empty."
                ]
            ],

            "title" => [
                "label" => lang("Items.labelItemName"),
                "rules" => "required|min_length[4]|max_length[250]"
            ],
            "description" => [
                "label" => lang("Items.itemDescription"),
                "rules" => "permit_empty|min_length[4]|max_length[250]"
            ],
            "price" => [
                "label" => lang("Items.itemSellingPrice"),
                "rules" =>
                    "required|numeric|greater_than_equal_to[0]|less_than[10000000]"
            ],

            "opening_balance" => [
                "label" => lang("Items.openingBalance"),
                "rules" =>
                    "permit_empty|numeric|greater_than_equal_to[0]|less_than[10000000]"
            ],

            "minimum_stock" => [
                "label" => lang("Items.itemMinimumStock"),
                "rules" =>
                    "permit_empty|numeric|greater_than_equal_to[0]|less_than[10000000]"
            ],

            "reorder_quantity" => [
                "label" => lang("Items.itemReOrderQuantity"),
                "rules" =>
                    "permit_empty|numeric|greater_than_equal_to[0]|less_than[10000000]"
            ],

            "category_type" => [
                "label" => lang("Items.category"),
                "rules" =>
                    "required|in_list[" . $this->categoriesTypesKeys . "]"
            ],

            "type" => [
                "label" => lang("Items.itemType"),
                "rules" => "required|in_list[" . $this->typesKeys . "]"
            ],

            "stocking_unit_measurement" => [
                "label" => lang("Items.itemStockingUnitMeasurement"),
                "rules" => "required"
            ],
            "default_tax_rate_id" => [
                "label" => lang("Items.itemTaxRate"),
                "rules" => "required|in_list[" . $this->taxRatesKeys . "]"
            ]
        ];
    }

    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getItems()
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        items
        )"
        );

        return $query->getResultArray();
    }

    /**
     * Fetches items with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'order_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getItemsByFilters(array $filters = []) {

        $builder = $this->db->table("items as i");

        // Explicitly list ALL columns from items — this satisfies ONLY_FULL_GROUP_BY
        $builder->select(
            '
            i.*,
            ic.name AS category_name,
            ic.description AS category_description
        ',
            false
        );
        $builder->join("item_categories as ic", "ic.id = i.category_id", "left");            

        if (!empty($filters["category_type"])) {
            if (is_array($filters["category_type"])) {
                $builder->whereIn("ic.name", $filters["category_type"]);
            } else {
                $builder->where("ic.name", $filters["category_type"]);
            }
        }        

        if (!empty($filters["type"])) {
            $builder = $builder->where("i.type", $filters["type"]);
        }

        // Handle stock status filter
        if (!empty($filters["stock_status"])) {
            switch ($filters["stock_status"]) {
                case "in_stock":
                    $builder = $builder->where("i.current_quantity >", 10);
                    break;
                case "low_stock":
                    $builder = $builder
                        ->where("i.current_quantity <=", 10)
                        ->where("i.current_quantity >", 0);
                    break;
                case "out_of_stock":
                    $builder = $builder->where("i.current_quantity", 0);
                    break;
            }
        }

        if (!empty($filters["search"])) {
            $search = $filters["search"];
            $builder = $builder
                ->groupStart()
                ->like("i.code", $search)
                ->orLike("i.title", $search)
                ->orLike("i.description", $search)
                ->orLike("ic.name", $search)
                ->orLike("ic.description", $search)
                ->groupEnd();
        }

        $builder->orderBy("i.code", "DESC");
        return $builder->get()->getResult();
    }




    // Count code
    public function countCode(string $value, int $id = 0)
    {
        $builder = $this->db->table($this->table);

        if ($id > 0) {
            $builder->where("id !=", $id);
        }

        $builder->where("code", trim($value), "like");

        return $builder->countAllResults();
    }

    //  Check the duplicate base on give value
    public function checkDuplicate($column, $value, int $id = 0)
    {
        $builder = $this->db->table($this->table);
        if ($id > 0) {
            $builder->where("id !=", $id);
        }
        $builder->where($column, trim($value), "like");
        $result = $builder->countAllResults();
        return intval($result);
    }

    // Get sales type lable
    public function getTypeLabel($type)
    {
        switch ($type) {
            case "cash_sales_invoice":
                return "Cash sales";

            case "credit_sales_invoice":
                return "Credit sales";

            default:
                return "Undefined";
        }
    }

    public function recalculateCurrentQuantity($itemId)
    {
        $db = \Config\Database::connect();

        // Step 1: Get opening balance for the item
        $item = $this->select("opening_balance")->find($itemId);
        if (!$item) {
            throw new \Exception("Item with ID $itemId does not exist.");
        }

        $openingBalance = $item->opening_balance ?? 0;

        // Step 2: Calculate the sum of all transactions for the item
        $transactionSum =
            $db
                ->table("inventory_transactions")
                ->selectSum("quantity")
                ->where("item_id", $itemId)
                ->get()
                ->getRow()->quantity ?? 0;

        // Step 3: Calculate new current quantity
        $newCurrentQuantity = $openingBalance + $transactionSum;

        // Step 4: Update the `current_quantity` in the items table
        $this->set("current_quantity", $newCurrentQuantity)
            ->where("id", $itemId)
            ->update();

        return $newCurrentQuantity; // Return the new stock level
    }

    public function updateOpeningBalance($itemId, $openingBalance)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        // Update the opening balance
        $this->set("opening_balance", $openingBalance)
            ->where("id", $itemId)
            ->update();

        if ($this->db->affectedRows() === 0) {
            throw new \Exception(
                "Failed to update opening balance for Item ID: $itemId."
            );
        }

        // Recalculate and update the current quantity
        $this->recalculateCurrentQuantity($itemId);

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \Exception(
                "Failed to update opening balance and recalculate current quantity for Item ID: $itemId."
            );
        }
    }

    public function recalculateAllCurrentQuantities()
    {
        $items = $this->select("id")->findAll();

        foreach ($items as $item) {
            try {
                $this->recalculateCurrentQuantity($item["id"]);
            } catch (\Exception $e) {
                log_message(
                    "error",
                    "Failed to recalculate current quantity for Item ID: {$item["id"]}. Error: {$e->getMessage()}"
                );
            }
        }
    }

    // Reduce stock for an item
    public function reduceStock(
        $itemId,
        $quantity,
        $referenceId,
        $transactionDate,
        $reference,
        $remarks
    ) {
        // Start a database transaction
        $db = \Config\Database::connect();
        $db->transStart();

        $config = new Inventory();

        // Step 1: Recalculate current quantity dynamically
        $currentQuantity = $this->recalculateCurrentQuantity($itemId);

        // Step 2: Log the transaction (negative quantity for stock reduction)

        $this->logTransaction(
            $itemId,
            -$quantity,
            "sale",
            $referenceId,
            $transactionDate,
            $reference,
            $remarks
        );

        // Step 3: Recalculate and update `current_quantity`
        $newCurrentQuantity = $this->recalculateCurrentQuantity($itemId);

        // Commit the transaction
        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \Exception(
                "Failed to reduce stock for Item ID: $itemId. Transaction error."
            );
        }

        return $newCurrentQuantity; // Return the new stock level
    }

    // Increase stock for an item
    public function increaseStock(
        $itemId,
        $quantity,
        $referenceId,
        $transactionDate,
        $reference,
        $remarks
    ) {
        $db = \Config\Database::connect();
        $db->transStart();

        // Update current_quantity
        $this->set(
            "current_quantity",
            "current_quantity + " . (int) $quantity,
            false
        )
            ->where("id", $itemId)
            ->update();

        // Log the transaction
        $this->logTransaction(
            $itemId,
            $quantity,
            "return",
            $referenceId,
            $transactionDate,
            $reference,
            $remarks
        );

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \Exception(
                "Failed to increase stock for Item ID: $itemId"
            );
        }
    }

    /**
     * Retrieves the current quantity of an item based on its ID.
     *
     * @param int $itemId The ID of the item.
     * @return int The current quantity of the item if found, otherwise 0.
     */
    public function getCurrentQuantity($itemId)
    {
        $item = $this->select("current_quantity")->find($itemId);
        return $item ? $item->current_quantity : 0;
    }

    // Log inventory transactions
    public function logTransaction(
        $itemId,
        $quantity,
        $transactionType,
        $referenceId,
        $transactionDate,
        $reference,
        $remarks
    ) {
        $transactionData = [
            "item_id" => $itemId,
            "quantity" => $quantity,
            "transaction_type" => $transactionType,
            "reference_id" => $referenceId,
            "transaction_date" => $transactionDate,
            "reference" => $reference,
            "remarks" => $remarks,
            "created_at" => date("Y-m-d H:i:s")
        ];

        $db = \Config\Database::connect();
        $db->table("inventory_transactions")->insert($transactionData);
    }

    /**
     * Get item by its ID.
     *
     * @param int $id The ID of the item
     * @return object|null Returns the item object or null if not found
     */
    public function getItemById($id)
    {
        // Ensure the ID is valid and not empty
        if (empty($id)) {
            return null;
        }

        // Perform the query to retrieve the item by its ID
        return $this->where("id", $id)->first();
    }

    /**
     * Get all items.
     *
     * @return array|null Returns the items array or null if not found
     */
    public function getAllItems()
    {
        // Perform the query to retrieve all items
        return $this->findAll();
    }

    /**
     * Count items for today
     *
     * @return int
     */
    public function countItemsToday(): int
    {
        // Define date range: today
        $today = date("Y-m-d");

        $builder = $this->where("DATE(created_at) =", $today);

        $result = $builder->selectCount("id")->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Count items for the past 7 days
     *
     * @return int
     */
    public function countItemsPast7Days(): int
    {
        // Define date range: past 7 days and today
        $sevenDaysAgo = date("Y-m-d", strtotime("-7 days"));
        $today = date("Y-m-d");

        $builder = $this->where("DATE(created_at) >=", $sevenDaysAgo)->where(
            "DATE(created_at) <=",
            $today
        );

        $result = $builder->selectCount("id")->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Count items for the past 30 days
     *
     * @return int
     */
    public function countItemsPast30Days(): int
    {
        // Define date range: past 30 days and today
        $thirtyDaysAgo = date("Y-m-d", strtotime("-30 days"));
        $today = date("Y-m-d");

        $builder = $this->where("DATE(created_at) >=", $thirtyDaysAgo)->where(
            "DATE(created_at) <=",
            $today
        );

        $result = $builder->selectCount("id")->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Get item by its slug.
     *
     * @param string $slug The slug of the item
     * @return object|null Returns the item object or null if not found
     */
    public function getItemBySlug($slug)
    {
        // Ensure the slug is valid and not empty
        if (empty($slug)) {
            return null;
        }

        // Perform the query to retrieve the item by its slug
        return $this->where("slug", $slug)->first();
    }

    /**
     * Get items by category type.
     *
     * @param string $categoryType The category type of the item
     * @return array|null Returns the items array or null if not found
     */
    public function getItemsByCategoryType($categoryType)
    {
        // Ensure the category type is valid and not empty
        if (empty($categoryType)) {
            return null;
        }

        // Perform the query to retrieve the items by its category type
        return $this->where("category_type", $categoryType)->findAll();
    }

    /**
     * Get items by category id.
     *
     * @param int $categoryId The category id of the item
     * @return array|null Returns the items array or null if not found
     */
    public function getItemsByCategoryId($categoryId)
    {
        // Ensure the category id is valid and not empty
        if (empty($categoryId)) {
            return null;
        }

        // Perform the query to retrieve the items by its category id
        return $this->where("category_id", $categoryId)->findAll();
    }

    /**
     * Get items by brand id.
     *
     * @param int $brandId The brand id of the item
     * @return array|null Returns the items array or null if not found
     */
    public function getItemsByBrandId($brandId)
    {
        // Ensure the brand id is valid and not empty
        if (empty($brandId)) {
            return null;
        }

        // Perform the query to retrieve the items by its brand id
        return $this->where("brand_id", $brandId)->findAll();
    }

    /**
     * Get items by vendor id.
     *
     * @param int $vendorId The vendor id of the item
     * @return array|null Returns the items array or null if not found
     */
    public function getItemsByVendorId($vendorId)
    {
        // Ensure the vendor id is valid and not empty
        if (empty($vendorId)) {
            return null;
        }

        // Perform the query to retrieve the items by its vendor id
        return $this->where("vendor_id", $vendorId)->findAll();
    }

    /**
     * Get items by alternate vendor id.
     *
     * @param int $alternateVendorId The alternate vendor id of the item
     * @return array|null Returns the items array or null if not found
     */
    public function getItemsByAlternateVendorId($alternateVendorId)
    {
        // Ensure the alternate vendor id is valid and not empty
        if (empty($alternateVendorId)) {
            return null;
        }

        // Perform the query to retrieve the items by its alternate vendor id
        return $this->where(
            "alternate_vendor_id",
            $alternateVendorId
        )->findAll();
    }

    /**
     * Get items by country id.
     *
     * @param int $countryId The country id of the item
     * @return array|null Returns the items array or null if not found
     */
    public function getItemsByCountryId($countryId)
    {
        // Ensure the country id is valid and not empty
        if (empty($countryId)) {
            return null;
        }

        // Perform the query to retrieve the items by its country id
        return $this->where("country_id", $countryId)->findAll();
    }

    /**
     * Get items by manufacturer id.
     *
     * @param int $manufacturerId The manufacturer id of the item
     * @return array|null Returns the items array or null if not found
     */
    public function getItemsByManufacturerId($manufacturerId)
    {
        // Ensure the manufacturer id is valid and not empty
        if (empty($manufacturerId)) {
            return null;
        }

        // Perform the query to retrieve the items by its manufacturer id
        return $this->where("manufacturer_id", $manufacturerId)->findAll();
    }

    /**
     * Get items by account id.
     *
     * @param int $accountId The account id of the item
     * @return array|null Returns the items array or null if not found
     */
    public function getItemsByAccountId($accountId)
    {
        // Ensure the account id is valid and not empty
        if (empty($accountId)) {
            return null;
        }

        // Perform the query to retrieve the items by its account id
        return $this->where("account_id", $accountId)->findAll();
    }

    /**
     * Retrieves the 'code' value of an item based on its ID.
     *
     * @param int $id The ID of the item.
     * @return string|null The 'code' of the item if found, otherwise null.
     */
    public function getCodeById($id)
    {
        $item = $this->where("id", $id)->first();
        return $item ? $item->code : null;
    }

    /**
     * Retrieves the 'title' value of an item based on its ID.
     *
     * @param int $id The ID of the item.
     * @return string|null The 'title' of the item if found, otherwise null.
     */
    public function getTitleById($id)
    {
        $item = $this->where("id", $id)->first();
        return $item ? $item->title : null;
    }

    /**
     * Fetches the sales history of a specific item by joining financial documents and clients.
     *
     * Retrieves records where the item was sold, filtered by valid sales document types,
     * and returns them sorted by issue date (newest first).
     *
     * @param int $itemId The ID of the item to fetch sales history for.
     * @return array[] An array of associative arrays containing sales history data.
     *                Each array includes:
     *                - customer_name (string)
     *                - issue_date (string)
     *                - reference_number (string)
     *                - unit_sold (int/float)
     *                - unit_price (float)
     *                - sales (float)
     * @throws DatabaseException If the query fails.
     */
    public function getItemSalesHistory($itemId)
    {
        // Define valid sales document types to filter by
        $documentTypes = [
            "sales_invoice",
            "cash_sales_invoice",
            "credit_sales_invoice"
        ];

        return $this->db
            ->table("financial_document_items")
            // Select fields with explicit aliases for clarity
            ->select(
                '
                clients.title AS customer_name,
                financial_documents.issue_date,
                financial_documents.reference_number,
                financial_documents.type,
                financial_document_items.quantity AS unit_sold,
                financial_document_items.unit_price,
                (financial_document_items.quantity * financial_document_items.unit_price) AS sales
                
            '
            )
            // Join with financial_documents to get document metadata
            ->join(
                "financial_documents",
                "financial_documents.id = financial_document_items.financial_document_id"
            )
            // Join with clients to get customer information
            ->join("clients", "clients.id = financial_documents.client_id")
            // Filter by the target item ID
            ->where("financial_document_items.item_id", $itemId)
            // Include only sales-related document types
            ->whereIn("financial_documents.type", $documentTypes)
            // Sort by issue date (newest first)
            ->orderBy("financial_documents.issue_date", "DESC")
            // Execute query and return as associative array
            ->get()
            ->getResultArray();
    }

    /**
     * Fetches items that have had no outgoing movements (sales) in the last X days.
     *
     * @param int $days Number of days to check for no sales activity.
     * @return array Of objects/arrays representing slow-moving items.
     */
    public function getSlowMovingItems(int $days = 90)
    {
        // Subquery to find the last sale date for each item
        $subQuery = $this->db
            ->table("inventory_transactions")
            ->select("item_id, MAX(transaction_date) as last_sale_date")
            ->where("transaction_type", "sale") // Filter for 'sale' transaction type
            ->groupBy("item_id")
            ->getCompiledSelect();

        // Main query to get items and join with the last sale dates
        return $this->select(
            '
                items.title as item_name,
                items.code as sku_code,
                items.current_quantity,
                items.category_type as product_category,
                items.weighted_average_cost as unit_cost,
                (items.current_quantity * items.weighted_average_cost) as total_value,
                latest_sales.last_sale_date,
                DATEDIFF(CURRENT_DATE(), latest_sales.last_sale_date) as days_since_last_sale
            '
        )
            ->join(
                "({$subQuery}) as latest_sales",
                "items.id = latest_sales.item_id",
                "left"
            )
            ->where("items.type = ", "stock_item")
            ->groupStart() // Start a group for the OR condition
            // Condition 1: Item has never had a 'sale' transaction
            ->where("latest_sales.last_sale_date IS NULL")
            // Condition 2: Item's last 'sale' transaction was more than $days ago
            ->orWhere(
                "latest_sales.last_sale_date < DATE_SUB(CURRENT_DATE(), INTERVAL {$days} DAY)"
            )
            ->groupEnd()
            ->findAll();
    }

    /**
     * Returns current inventory health counts ("as of today") reusing the
     * minimum_stock and slow-moving (90d) definitions.
     *
     * @return array{below_min_stock: int, out_of_stock: int, slow_moving: int, total_active: int}
     */
    public function getInventoryHealthSummary(int $slowMovingDays = 90): array
    {
        $row = $this->db->table($this->table)
            ->select("
                COUNT(id) AS total_active,
                SUM(CASE WHEN minimum_stock > 0 AND current_quantity < minimum_stock THEN 1 ELSE 0 END) AS below_min_stock,
                SUM(CASE WHEN current_quantity <= 0 THEN 1 ELSE 0 END) AS out_of_stock
            ", false)
            ->where('type', 'stock_item')
            ->where('deleted_at IS NULL')
            ->groupStart()
                ->where('is_in_active IS NULL')
                ->orWhere('is_in_active', 0)
            ->groupEnd()
            ->get()
            ->getRowArray();

        $slowMoving = count($this->getSlowMovingItems($slowMovingDays));

        return [
            'below_min_stock' => (int) ($row['below_min_stock'] ?? 0),
            'out_of_stock'    => (int) ($row['out_of_stock'] ?? 0),
            'slow_moving'     => $slowMoving,
            'total_active'    => (int) ($row['total_active'] ?? 0),
        ];
    }

    /**
     *
     *
     * @param
     * @return
     */

    public function findSimilarItems($description, $threshold = 60)
    {
        $items = $this->select(
            "id, code as item_code, title as item_name, stocking_unit_measurement as uom, category_id, category_type"
        )->findAll(); // Returns array of Entity objects

        $similar = [];
        $descLower = strtolower(trim($description));

        foreach ($items as $item) {
            // Access entity properties correctly
            $itemNameLower = strtolower($item->item_name);

            similar_text($descLower, $itemNameLower, $percent);

            $isSubstring =
                strpos($itemNameLower, $descLower) !== false ||
                strpos($descLower, $itemNameLower) !== false;

            if ($percent > $threshold || $isSubstring) {
                // Convert Entity to array and add similarity
                $itemArray = [
                    "id" => $item->id,
                    "item_code" => $item->item_code,
                    "item_name" => $item->item_name,
                    "uom" => $item->uom,
                    "category_id" => $item->category_id,
                    "category_name" => mb_ucfirst($item->category_type) ?? "",
                    "similarity" => round($percent, 1)
                ];

                $similar[] = $itemArray;
            }
        }

        // Sort by similarity (highest first)
        usort($similar, fn($a, $b) => $b["similarity"] <=> $a["similarity"]);

        return array_slice($similar, 0, 10);
    }

    /**
     *
     *
     * @param
     * @return
     */
    public function searchForAutocomplete($searchTerm, $limit = 10)
    {
        return $this->groupStart()
            ->like("code", $searchTerm)
            ->orLike("title", $searchTerm)
            ->orLike("description", $searchTerm)
            ->orLike("stocking_unit_measurement", $searchTerm)
            ->groupEnd()
            ->orderBy("code", "ASC")
            ->findAll($limit);
    }

    /**
     *
     *
     * @param
     * @return
     */
    public function getItemByCode($code)
    {
        // Ensure the code is valid and not empty
        if (empty($code)) {
            return null;
        }

        // We use where() because the user has already selected a specific item
        return $this->where("code", $code)->orderBy("title", "ASC")->findAll();
    }


    /**
     * Retrieves the total amount of purchase orders for a specific period.
     *
     */
    public function getCategoriesForFilters()
    {
        return $this->db
            ->table("items i")
            ->distinct()
            ->select("i.category_id, ic.name as category_name")
            ->join("item_categories ic", "ic.id = i.category_id", "left")
            ->where("i.category_id >= 1")
            ->where("i.category_id IS NOT NULL")
            ->orderBy("ic.name", "ASC")
            ->get()
            ->getResult();
    }


    /**
     *
     *
     * @param
     * @return
     */
    public function updateUsageStats($itemId)
    {
        $this->set("usage_count", "usage_count + 1", false)
            ->set("last_used_date", date("Y-m-d H:i:s"))
            ->where("id", $itemId)
            ->update();
    }

    /**
     *
     *
     * @param
     * @return
     */
    public function generateItemCode()
    {
        $prefix = "ITM";
        $year = date("y");

        $lastCode = $this->select("code")
            ->like("code", $prefix . $year, "after")
            ->orderBy("id", "DESC")
            ->first();

        if ($lastCode) {
            $lastNum = intval(substr($lastCode->code, -4));
            $newNum = $lastNum + 1;
        } else {
            $newNum = 1;
        }

        return $prefix . $year . str_pad($newNum, 4, "0", STR_PAD_LEFT);
    }

    /**
     * Adds a quantity of stock to a specific location.
     * If the material/location combination doesn't exist, it creates a new balance record.
     *
     * @param int $itemId The ID of the raw material.
     * @param int $locationId The ID of the warehouse location to add stock to.
     * @param float $quantity The amount to add.
     * @return bool True on successful addition, false if update fails.
     */
    public function addStockToLocation(
        int $itemId,
        int $locationId,
        float $quantity
    ): bool {
        // Name of the balances table (where location stock is tracked)
        $locationBalanceTable = "item_location_balances";
        $db = $this->db;

        // CRITICAL: Ensure we are inside the transaction started in the controller
        if (!$db->transStatus()) {
            log_message(
                "error",
                "addStockToLocation called outside a database transaction!"
            );
            throw new \RuntimeException(
                "Stock addition must occur within a database transaction."
            );
        }

        // Check if the material/location combination already exists
        $balanceRecord = $db
            ->table($locationBalanceTable)
            ->where("item_id", $itemId)
            ->where("warehouse_location_id", $locationId)
            ->get()
            ->getRow();

        if ($balanceRecord) {
            // If it exists, update the balance by adding the quantity
            $db->table($locationBalanceTable)
                ->where("item_id", $itemId)
                ->where("warehouse_location_id", $locationId)
                ->set("current_stock", "current_stock + " . $quantity, false) // Use SQL expression
                ->update();

            return $db->affectedRows() === 1;
        } else {
            // If it doesn't exist, insert a new record
            $newRecord = [
                "item_id" => $itemId,
                "warehouse_location_id" => $locationId,
                "current_stock" => $quantity,
                "created_at" => date("Y-m-d H:i:s"),
                "updated_at" => date("Y-m-d H:i:s")
            ];

            $db->table($locationBalanceTable)->insert($newRecord);

            return $db->affectedRows() === 1;
        }
    }

    /**
     * Deducts a quantity of stock from a specific location using a transactional lock.
     * This method is critical for checking available stock and updating the location balance
     * in a safe, atomic operation within the controller's transaction.
     *
     * @param int $itemId The ID of the raw material.
     * @param int $locationId The ID of the warehouse location to deduct from.
     * @param float $quantity The amount to deduct.
     * @return bool True on successful deduction, false if stock is insufficient or update fails.
     */
    public function deductStockFromLocation(
        int $itemId,
        int $locationId,
        float $quantity
    ): bool {
        // Name of the balances table (where location stock is tracked)
        $locationBalanceTable = "item_location_balances";
        $db = $this->db;

        // CRITICAL: Ensure we are inside the transaction started in the controller
        if (!$db->transStatus()) {
            log_message(
                "error",
                "deductStockFromLocation called outside a database transaction!"
            );
            // Throwing an exception is safer than returning false if we are not in a transaction
            throw new \RuntimeException(
                "Stock deduction must occur within a database transaction."
            );
        }

        // 1. Check current stock using a FOR UPDATE lock
        // This locks the row to prevent concurrent deductions, ensuring data integrity.
        $sql = "SELECT current_stock 
                FROM {$locationBalanceTable} 
                WHERE item_id = ? AND warehouse_location_id = ? FOR UPDATE";

        // Execute query and check if it succeeded
        $result = $db->query($sql, [$itemId, $locationId]);

        // CRITICAL FIX: Check if query returned false (failed) before calling getRow()
        if ($result === false) {
            log_message(
                "error",
                "Database query failed in deductStockFromLocation. Material: {$itemId}, Location: {$locationId}"
            );
            throw new \RuntimeException(
                "Database error while checking stock current stock."
            );
        }

        $row = $result->getRow();

        if (empty($row)) {
            // Material/Location combination does not exist, or stock is zero
            log_message(
                "error",
                "No stock balance record found for Material: {$itemId}, Location: {$locationId}"
            );
            return false;
        }

        $currentBalance = (float) $row->current_stock;

        if ($currentBalance < $quantity) {
            // Insufficient stock. The controller will catch the rollback exception if we throw one.
            throw new \Exception(
                "Insufficient stock in location {$locationId}. Available: {$currentBalance}, Required: {$quantity}."
            );
        }

        // 2. Perform the deduction (update)
        $newBalance = $currentBalance - $quantity;

        $db->table($locationBalanceTable)
            ->where("item_id", $itemId)
            ->where("warehouse_location_id", $locationId)
            ->update(["current_stock" => $newBalance]);

        // Return true only if the update successfully affected exactly one row.
        return $db->affectedRows() === 1;
    }

    //
    public function locationBalanceExists(int $itemId, int $locationId): bool
    {
        $count = $this->db
            ->table("item_location_balances")
            ->where("item_id", $itemId)
            ->where("warehouse_location_id", $locationId)
            ->countAllResults();

        return $count > 0;
    }

    /**
     * Updates the overall stock field in the main items table.
     * Based on your table structure, updating the 'quantity' field.
     *
     * @param int $itemId
     * @param float $quantity The change in stock (positive for addition)
     * @return bool
     */
    public function updateTotalStock($itemId, $quantity)
    {
        log_message(
            "info",
            "ItemModel::updateTotalStock called - Item ID: {$itemId}, Quantity: {$quantity}"
        );

        // Log the current state
        log_message("debug", "ItemModel table: " . $this->table);
        log_message("debug", "ItemModel primary key: " . $this->primaryKey);

        // Check if item exists
        $item = $this->find($itemId);
        if (!$item) {
            log_message(
                "error",
                "Item {$itemId} not found in updateTotalStock"
            );
            return false;
        }

        log_message("debug", "Item found: " . json_encode($item));

        $stockField = "current_quantity";

        // Perform the update
        try {
            $currentStock = isset($itemArray[$stockField])
                ? (float) $itemArray[$stockField]
                : 0;
            $newStock = $currentStock + (float) $quantity;

            log_message(
                "info",
                "Current stock ({$stockField}): {$currentStock}, New stock: {$newStock}"
            );

            // Update using the model
            $data = [$stockField => $newStock];
            $result = $this->update($itemId, $data);

            log_message(
                "info",
                "Update result: " . ($result ? "true" : "false")
            );

            if (!$result) {
                // Log validation errors if any
                if ($this->validation && $this->validation->getErrors()) {
                    log_message(
                        "error",
                        "Validation errors: " .
                            json_encode($this->validation->getErrors())
                    );
                }

                // Log database errors
                $db = \Config\Database::connect();
                $dbError = $db->error();
                if ($dbError && $dbError["code"] != 0) {
                    log_message(
                        "error",
                        "Database error: " . json_encode($dbError)
                    );
                }
            }

            return $result;
        } catch (\Exception $e) {
            log_message(
                "error",
                "Exception in updateTotalStock: " . $e->getMessage()
            );
            log_message("error", "Exception trace: " . $e->getTraceAsString());
            return false;
        }
    }

    /**
     * Search items with fuzzy matching and similarity scoring
     * Combines database search with PHP similar_text for better results
     *
     * @param string $query Search query
     * @param int|null $deptId Department ID filter
     * @param int $limit Maximum results to return
     * @return array
     */
    public function searchItems($query, $deptId = null, $limit = 10)
    {
        $builder = $this->db->table("items");
        $escapedQuery = $this->db->escapeString($query);

        // Split query into words
        $words = preg_split("/\s+/", trim($query));
        $validWords = array_filter($words, function ($word) {
            return strlen($word) >= 2;
        });

        // Select columns
        $builder->select(
            '
            items.id,
            items.code,
            items.title,
            items.description,
            items.current_quantity,
            items.price,
            items.selling_price,
            items.default_tax_rate_id,
            items.category_type,
            items.stocking_unit_measurement,
            item_categories.name as category_name
        '
        );

        // Add relevance score with both exact and partial matching
        $builder->select(
            "(
            -- Exact matches (highest priority)
            (CASE WHEN items.title = '{$escapedQuery}' THEN 100 ELSE 0 END) +
            (CASE WHEN items.code = '{$escapedQuery}' THEN 90 ELSE 0 END) +
            
            -- Starts with (high priority)
            (CASE WHEN items.title LIKE '{$escapedQuery}%' THEN 80 ELSE 0 END) +
            (CASE WHEN items.code LIKE '{$escapedQuery}%' THEN 70 ELSE 0 END) +
            
            -- Contains query (medium priority)
            (CASE WHEN items.title LIKE '%{$escapedQuery}%' THEN 50 ELSE 0 END) +
            (CASE WHEN items.code LIKE '%{$escapedQuery}%' THEN 40 ELSE 0 END) +
            (CASE WHEN items.category_type LIKE '%{$escapedQuery}%' THEN 30 ELSE 0 END) +
            (CASE WHEN item_categories.name LIKE '%{$escapedQuery}%' THEN 30 ELSE 0 END) +
            
            -- Soundex (phonetic matching)
            (CASE WHEN SOUNDEX(items.title) = SOUNDEX('{$escapedQuery}') THEN 60 ELSE 0 END) +
            
            -- Individual word matches (for multi-word queries)
            " .
                $this->buildWordScoreSQL($validWords) .
                "
        ) as relevance_score"
        );

        $builder->join(
            "item_categories",
            "item_categories.id = items.category_id",
            "left"
        );

        // Build search conditions with OR between words
        if (!empty($validWords)) {
            $builder->groupStart();
            foreach ($validWords as $word) {
                $builder
                    ->orGroupStart()
                    ->like("items.title", $word)
                    ->orLike("items.code", $word)
                    ->orLike("items.description", $word)
                    ->orLike("items.category_type", $word)
                    ->orLike("item_categories.name", $word)
                    ->groupEnd();
            }
            $builder->groupEnd();
        } else {
            // Fallback for single character search
            $builder
                ->groupStart()
                ->like("items.title", $query)
                ->orLike("items.code", $query)
                ->orLike("items.description", $query)
                ->groupEnd();
        }

        if ($deptId) {
            $builder->where("items.department_id", $deptId);
        }

        // Get initial results from database
        $results = $builder
            ->orderBy("relevance_score", "DESC")
            ->orderBy("items.title", "ASC")
            ->limit($limit * 2) // Get more results for re-scoring
            ->get()
            ->getResult();

        // If no results or low relevance, apply PHP similar_text for fuzzy matching
        if (empty($results) || $this->isLowRelevance($results)) {
            $results = $this->applyFuzzyMatching($results, $query, $limit);
        }

        // Apply additional similarity scoring using PHP similar_text
        $results = $this->applySimilarityScoring($results, $query);

        // Limit final results
        return array_slice($results, 0, $limit);
    }

    /**
     * Build SQL for individual word scoring
     */
    private function buildWordScoreSQL($words)
    {
        if (empty($words)) {
            return "0";
        }

        $scoreParts = [];
        foreach ($words as $word) {
            $escapedWord = $this->db->escapeString($word);
            $scoreParts[] = "
            (CASE WHEN items.title LIKE '%{$escapedWord}%' THEN 15 ELSE 0 END) +
            (CASE WHEN items.code LIKE '%{$escapedWord}%' THEN 12 ELSE 0 END) +
            (CASE WHEN items.description LIKE '%{$escapedWord}%' THEN 10 ELSE 0 END)
        ";
        }

        return implode(" + ", $scoreParts);
    }

    /**
     * Check if results have low relevance
     */
    private function isLowRelevance($results)
    {
        if (empty($results)) {
            return true;
        }

        // Check if average relevance is below threshold
        $totalScore = 0;
        $count = count($results);

        foreach ($results as $result) {
            if (isset($result->relevance_score)) {
                $totalScore += $result->relevance_score;
            }
        }

        $averageScore = $totalScore / $count;

        // If average score is low, try fuzzy matching
        return $averageScore < 20;
    }

    /**
     * Apply PHP similar_text for fuzzy matching
     */
    private function applyFuzzyMatching($existingResults, $query, $limit)
    {
        // Get all items if no results, otherwise get more for comparison
        if (empty($existingResults)) {
            $allItems = $this->select(
                "
            id, 
            code, 
            title, 
            description, 
            price,
            selling_price,
            current_quantity,
            default_tax_rate_id,
            category_type, 
            stocking_unit_measurement,
            (SELECT name FROM item_categories WHERE id = items.category_id) as category_name
        "
            )->findAll();
        } else {
            // Already have some results, get additional similar items
            $existingIds = array_column($existingResults, "id");
            $allItems = $this->select(
                "
            id, 
            code, 
            title, 
            description, 
            price,
            selling_price,
            current_quantity,
            default_tax_rate_id,
            category_type, 
            stocking_unit_measurement,
            (SELECT name FROM item_categories WHERE id = items.category_id) as category_name
        "
            )
                ->whereNotIn("id", $existingIds)
                ->limit($limit * 3)
                ->findAll();
        }

        $similarItems = [];
        $queryLower = strtolower(trim($query));

        foreach ($allItems as $item) {
            $titleLower = strtolower($item->title);
            $codeLower = strtolower($item->code);
            $descLower = strtolower($item->description ?? "");

            // Calculate similarity scores
            similar_text($queryLower, $titleLower, $titleSimilarity);
            similar_text($queryLower, $codeLower, $codeSimilarity);
            similar_text($queryLower, $descLower, $descSimilarity);

            // Check if query is substring
            $isSubstring =
                strpos($titleLower, $queryLower) !== false ||
                strpos($codeLower, $queryLower) !== false ||
                strpos($descLower, $queryLower) !== false ||
                strpos($queryLower, $titleLower) !== false;

            // Check if any word matches
            $words = explode(" ", $queryLower);
            $wordMatch = false;
            foreach ($words as $word) {
                if (strlen($word) >= 2) {
                    if (
                        strpos($titleLower, $word) !== false ||
                        strpos($codeLower, $word) !== false ||
                        strpos($descLower, $word) !== false
                    ) {
                        $wordMatch = true;
                        break;
                    }
                }
            }

            $maxSimilarity = max(
                $titleSimilarity,
                $codeSimilarity,
                $descSimilarity
            );

            // Include if similarity is above threshold
            if ($maxSimilarity > 30 || $isSubstring || $wordMatch) {
                $itemArray = [
                    "id" => $item->id,
                    "code" => $item->code,
                    "title" => $item->title,
                    "description" => $item->description,
                    "price" => $item->price ?? 0,
                    "selling_price" => $item->selling_price ?? 0,
                    "default_tax_rate_id" => $item->default_tax_rate_id ?? null,
                    "current_quantity" => $item->current_quantity ?? 0,
                    "category_type" => $item->category_type,
                    "stocking_unit_measurement" =>
                        $item->stocking_unit_measurement,
                    "category_name" => $item->category_name ?? "",
                    "relevance_score" => $maxSimilarity * 1.5, // Convert to relevance score
                    "similarity" => round($maxSimilarity, 1)
                ];

                $similarItems[] = (object) $itemArray;
            }
        }

        // Merge with existing results
        $mergedResults = array_merge($existingResults, $similarItems);

        // Remove duplicates
        $uniqueResults = [];
        $seenIds = [];
        foreach ($mergedResults as $result) {
            if (!in_array($result->id, $seenIds)) {
                $seenIds[] = $result->id;
                $uniqueResults[] = $result;
            }
        }

        return $uniqueResults;
    }

    /**
     * Apply additional similarity scoring using PHP similar_text
     */
    private function applySimilarityScoring($results, $query)
    {
        if (empty($results)) {
            return $results;
        }

        $queryLower = strtolower(trim($query));

        foreach ($results as $result) {
            $titleLower = strtolower($result->title ?? "");
            $codeLower = strtolower($result->code ?? "");
            $descLower = strtolower($result->description ?? "");

            // Calculate similarity
            similar_text($queryLower, $titleLower, $titleSim);
            similar_text($queryLower, $codeLower, $codeSim);
            similar_text($queryLower, $descLower, $descSim);

            // Calculate word matches
            $wordMatchScore = 0;
            $queryWords = explode(" ", $queryLower);
            foreach ($queryWords as $word) {
                if (strlen($word) >= 2) {
                    if (stripos($titleLower, $word) !== false) {
                        $wordMatchScore += 10;
                    }
                    if (stripos($codeLower, $word) !== false) {
                        $wordMatchScore += 8;
                    }
                    if (stripos($descLower, $word) !== false) {
                        $wordMatchScore += 5;
                    }
                }
            }

            // Calculate substring bonus
            $substringBonus = 0;
            if (strpos($titleLower, $queryLower) !== false) {
                $substringBonus += 20;
            }
            if (strpos($codeLower, $queryLower) !== false) {
                $substringBonus += 15;
            }
            if (strpos($descLower, $queryLower) !== false) {
                $substringBonus += 10;
            }

            // Add to existing relevance score
            $existingScore = isset($result->relevance_score)
                ? (float) $result->relevance_score
                : 0;
            $newScore =
                $existingScore +
                max($titleSim, $codeSim, $descSim) +
                $wordMatchScore +
                $substringBonus;

            // Store both scores for debugging
            $result->relevance_score = $newScore;
            $result->similarity_score = max($titleSim, $codeSim, $descSim);
            $result->word_match_score = $wordMatchScore;
            $result->substring_bonus = $substringBonus;

            // Store individual similarities for debugging
            $result->title_similarity = round($titleSim, 1);
            $result->code_similarity = round($codeSim, 1);
            $result->desc_similarity = round($descSim, 1);
        }

        // Sort by relevance score
        usort($results, function ($a, $b) {
            return $b->relevance_score <=> $a->relevance_score;
        });

        return $results;
    }

    /**
     * Simplified version: Hybrid search using both database and PHP fuzzy matching
     * This is easier to use and maintain
     */
    public function searchItemsSimple($query, $deptId = null, $limit = 10)
    {
        // First, try database search
        $dbResults = $this->searchItemsDatabase($query, $deptId, $limit * 2);

        // If results found and relevance is good, return them
        if (!empty($dbResults) && $this->hasGoodRelevance($dbResults)) {
            return array_slice($dbResults, 0, $limit);
        }

        // Otherwise, apply fuzzy matching
        $fuzzyResults = $this->findSimilarItems($query, 30);

        // If we have fuzzy results, merge with database results
        if (!empty($fuzzyResults)) {
            return $this->mergeAndSortResults(
                $dbResults,
                $fuzzyResults,
                $limit
            );
        }

        return array_slice($dbResults, 0, $limit);
    }

    /**
     * Database search only (original method)
     */
    private function searchItemsDatabase($query, $deptId = null, $limit = 10)
    {
        $builder = $this->db->table("items");
        $escapedQuery = $this->db->escapeString($query);

        $builder->select(
            '
            items.id,
            items.code,
            items.title,
            items.description,
            items.category_type,
            items.stocking_unit_measurement,
            item_categories.name as category_name
        '
        );

        $builder->join(
            "item_categories",
            "item_categories.id = items.category_id",
            "left"
        );

        // Split query into words
        $words = preg_split("/\s+/", trim($query));
        $validWords = array_filter($words, function ($word) {
            return strlen($word) >= 2;
        });

        if (!empty($validWords)) {
            $builder->groupStart();
            foreach ($validWords as $word) {
                $builder
                    ->orGroupStart()
                    ->like("items.title", $word)
                    ->orLike("items.code", $word)
                    ->orLike("items.description", $word)
                    ->orLike("items.category_type", $word)
                    ->orLike("item_categories.name", $word)
                    ->groupEnd();
            }
            $builder->groupEnd();
        }

        if ($deptId) {
            $builder->where("items.department_id", $deptId);
        }

        return $builder
            ->orderBy("items.title", "ASC")
            ->limit($limit)
            ->get()
            ->getResult();
    }

    /**
     * Check if results have good relevance
     */
    private function hasGoodRelevance($results)
    {
        return !empty($results) && count($results) >= 3;
    }

    /**
     * Merge and sort database and fuzzy results
     */
    private function mergeAndSortResults($dbResults, $fuzzyResults, $limit)
    {
        $merged = [];
        $seenIds = [];

        // Add database results first
        foreach ($dbResults as $item) {
            if (!in_array($item->id, $seenIds)) {
                $seenIds[] = $item->id;
                $merged[] = $item;
            }
        }

        // Add fuzzy results
        foreach ($fuzzyResults as $item) {
            if (!in_array($item["id"], $seenIds)) {
                $seenIds[] = $item["id"];
                $merged[] = (object) $item;
            }
        }

        return array_slice($merged, 0, $limit);
    }

    /**
     * Generate unique hash ID
     */
    public function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(9)); // 16 characters
        } while ($this->where("hash_id", $hashId)->first());

        return $hashId;
    }
    /**
     * Custom batch insert with validation
     * This doesn't override the parent method
     */
    public function insertBatchWithValidation(array $data): bool
    {
        if (empty($data)) {
            return false;
        }

        // Start transaction
        $this->db->transStart();

        try {
            // Validate each record
            foreach ($data as $row) {
                // Check if required fields exist
                if (empty($row["code"])) {
                    throw new \Exception("Code is required for each row");
                }

                // Check for duplicate codes in the batch itself
                $codesInBatch = array_column($data, "code");
                $uniqueCodes = array_unique($codesInBatch);
                if (count($codesInBatch) !== count($uniqueCodes)) {
                    throw new \Exception(
                        "Duplicate codes found in the same batch"
                    );
                }

                // Ensure hash_id exists
                if (empty($row["hash_id"])) {
                    $row["hash_id"] = $this->generateUniqueHashId();
                    $row["slug"] = $row["hash_id"];
                }
            }

            // Use the parent's insertBatch method
            if (!$this->insertBatch($data)) {
                throw new \Exception("Failed to insert batch");
            }

            // Complete transaction
            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception("Transaction failed");
            }

            return true;
        } catch (\Exception $e) {
            // Rollback transaction on error
            $this->db->transRollback();
            log_message(
                "error",
                "insertBatchWithValidation failed: " . $e->getMessage()
            );
            throw $e;
        }
    }

    /**
     * Insert records one by one (fallback method)
     */
    public function insertIndividual(array $data): int
    {
        $inserted = 0;
        $errors = [];

        foreach ($data as $row) {
            try {
                // Ensure hash_id exists
                if (empty($row["hash_id"])) {
                    $row["hash_id"] = $this->generateUniqueHashId();
                    $row["slug"] = $row["hash_id"];
                }

                // Try to insert
                if ($this->insert($row)) {
                    $inserted++;
                } else {
                    $errors[] =
                        "Failed to insert: " . json_encode($this->errors());
                }
            } catch (\Exception $e) {
                log_message(
                    "error",
                    "Individual insert failed: " . $e->getMessage()
                );
            }
        }

        return $inserted;
    }

    /**
     * Override parent insertBatch to add custom logic
     * This matches the parent method signature
     */
    public function insertBatch(
        ?array $set = null,
        ?bool $escape = null,
        int $batchSize = 100,
        bool $testing = false
    ) {
        if ($set === null) {
            return false;
        }

        // Clean data - remove any fields not in allowedFields
        $cleanedData = [];
        foreach ($set as $row) {
            $cleanedRow = [];
            foreach ($this->allowedFields as $field) {
                if (array_key_exists($field, $row)) {
                    $cleanedRow[$field] = $row[$field];
                }
            }
            $cleanedData[] = $cleanedRow;
        }

        // Call parent insertBatch with cleaned data
        return parent::insertBatch($cleanedData, $escape, $batchSize, $testing);
    }
}
