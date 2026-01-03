<?php

namespace App\Modules\Items\Models;

use CodeIgniter\Model;
use Config\Inventory;

class ItemModel extends Model
{
    protected $table = 'items';
    protected $primaryKey = 'id';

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
        'account_id',
        'user_id',
        'category_id',
        'category_type',
        'brand_id',
        'vendor_id',
        'alternate_vendor_id',
        'country_id',
        'code',
        'title',
        'description',
        'opening_balance',
        'current_quantity',
        'quantity',
        'weighted_average_cost',
        'price',
        'selling_price',
        'image',
        'item_condition',
        'color',
        'horse_power',
        'is_in_active',
        'default_tax_rate_id',
        'expiry_at',
        'minimum_stock',
        'reorder_quantity',
        'part_number',
        'type',
        'location',
        'stocking_unit_measurement',
        'substitution',
        'notes',
        'slug',
        'manufacturer_id',
        'manufacturer_name',
        'model_year',
        'model_number',
        'engine_number',
        'chassis_number',
        'engine_type',
        'engine_size',
        'engine_hp_category',
        'engine_number_of_cylinder',
        'engine_aspiration',
        'engine_bore_stroke_mm',
        'engine_displacement_cc',
        'engine_torgue_mm',
        'engine_compresison_ratio',
        'engine_rate_prm_mm',
        'engine_air_cleaner',
        'fuel_efficiency',
        'fuel_type',
        'transmission_drive',
        'transmission_clutch',
        'transmission_gear_box',
        'transmission_details',
        'speed_maximum',
        'speed_minimum',
        'brake_description',
        'brake_type_of_actuation',
        'brake_parking_brake',
        'brake_type',
        'power_take_off_rpm',
        'power_take_off_actuation',
        'power_take_off',
        'electrical_battery',
        'electrical_alternator',
        'electrical_trailer_socket',
        'electrical_starter_motor',
        'steering_type',
        'hydraulic_lifting_capacity',
        'hydraulic_three_point_linkage',
        'hydraulic_draft_control',
        'hydraulic_auxiliary_circuit',
        'hydraulic_number_of_spool_valve',
        'neutral_safety_switch',
        'pto_safety_switch',
        'clutch_safety_switch',
        'capacity_fuel_tank_liter',
        'capacity_engine_oil',
        'capacity_hydraulic_transmission',
        'turning_circle_without_brake',
        'turning_circle_with_brake',
        'tyre_front',
        'tyre_rear',
        'gross_weight_kg',
        'dimension_wheel_base_mm',
        'dimension_total_length_mm',
        'dimension_total_width_mm',
        'dimension_ground_clear_mm',
        'number_of_disk',
        'disc_diameter',
        'working_width',
        'working_depth',
        'frame',
        'bearing_in_disc_and_furrow_roller',
        'disc_adjustment',
        'furrow_wheel',
        'blade_type',
        'scrapers',
        'hitching_type',
        'power_requirement',
        'disc_distance',
        'updated_by',
        'deleted_at',
        'usage_count',
        'last_used_date',
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deleted_at = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->itemCategoryTypes = [
            'consumables' => lang('Items.labelConsumables'),
            'export' => lang('Items.labelExport'),
            'furniture' => lang('Items.labelFurniture'),
            'implements' => lang('Items.labelImplements'),
            'it_equipment' => lang('Items.labelITEquipment'),
            'maintenance' => lang('Items.labelMaintenance'),
            'office_supplies' => lang('Items.labelOfficeSupplies'),
            'other' => lang('Items.labelOther'),
            'raw_materials' => lang('Items.labelRawMaterials'),
            'spareparts' => lang('Items.labelSpareParts'),
            'thresher' => lang('Items.labelThresher'),
            'tractors' => lang('Items.labelTractors'),
            'transport' => lang('Items.labelTransport'),
            'tyre' => lang('Items.labelTyre'),
        ];


         $this->stockItemCategoryTypes = [
            'spareparts' => lang('Items.labelSpareParts'),
            'tractors' => lang('Items.labelTractors'),
            'implements' => lang('Items.labelImplements'),
            'thresher' => lang('Items.labelThresher'),
            
        ];

        $this->itemTypes = [
            'stock_item' => lang('Items.labelStockItem'),
            'non_stock_item' => lang('Items.labelNonStockItem'),
            'description_only' => lang('Items.labelDescriptionOnly'),
        ];


        $this->itemStockingUnitMeasurements = [
            'Pcs' => lang('Items.labelPcs'),
            'Box' => lang('Items.labelBox'),
            'Set' => lang('Items.labelSet'),
            'Mtr' => lang('Items.labelMtr'),
            'Kg' => lang('Items.labelKg'),
            'Ltr' => lang('Items.labelLtr'),
            'Pkt' => lang('Items.labelPkt'),
            'Each' => lang('Items.labelEach'),
            'Bag' => lang('Items.labelBag'),
            'Bottle' => lang('Items.labelBottle'),
            'Hour' => lang('Items.labelHour'),
        ];


        $this->categoriesTypesKeys = implode(
            ',',
            array_keys($this->itemCategoryTypes),
        );

        // Stock item categories
        $this->stockItemCategoriesTypesKeys = implode(
            ',',
            array_keys($this->stockItemCategoryTypes),
        );

        $this->stockingUnitMeasurementsKeys = implode(
            ',',
            array_keys($this->itemStockingUnitMeasurements),
        );
        $this->typesKeys = implode(',', array_keys($this->itemTypes));

        $this->taxRates = [
            '1' => 'VAT - 0%',
            '2' => 'VAT - 15%',
        ];

        $this->taxRatesKeys = implode(',', array_keys($this->taxRates));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],

            'code' => [
                'label' => lang('Items.itemCode'),
                'rules' =>
                    'required|min_length[4]|is_unique[items.code,id,{id}]',
                'errors' => [
                    'is_unique' =>
                        'The Code "{value}" already exists. Please use another code.',
                    'required' => 'The Code is required and cannot be empty.',
                ],
            ],
            'title' => [
                'label' => lang('Items.labelItemName'),
                'rules' => 'required|min_length[4]|max_length[250]',
            ],
            'description' => [
                'label' => lang('Items.itemDescription'),
                'rules' => 'permit_empty|min_length[4]|max_length[250]',
            ],
            'price' => [
                'label' => lang('Items.itemSellingPrice'),
                'rules' =>
                    'required|numeric|greater_than_equal_to[0]|less_than[10000000]',
            ],

            'opening_balance' => [
                'label' => lang('Items.openingBalance'),
                'rules' =>
                    'permit_empty|numeric|greater_than_equal_to[0]|less_than[10000000]',
            ],

            'minimum_stock' => [
                'label' => lang('Items.itemMinimumStock'),
                'rules' =>
                    'permit_empty|numeric|greater_than_equal_to[0]|less_than[10000000]',
            ],            

            'reorder_quantity' => [
                'label' => lang('Items.itemReOrderQuantity'),
                'rules' =>
                    'permit_empty|numeric|greater_than_equal_to[0]|less_than[10000000]',
            ],  

            'category_type' => [
                'label' => lang('Items.category'),
                'rules' =>
                    'required|in_list[' . $this->categoriesTypesKeys . ']',
            ],

            'type' => [
                'label' => lang('Items.itemType'),
                'rules' => 'required|in_list[' . $this->typesKeys . ']',
            ],

            'stocking_unit_measurement' => [
                'label' => lang('Items.itemStockingUnitMeasurement'),
                'rules' =>
                    'required|in_list[' .
                    $this->stockingUnitMeasurementsKeys .
                    ']',
            ],

            'default_tax_rate_id' => [
                'label' => lang('Items.itemTaxRate'),
                'rules' => 'required|in_list[' . $this->taxRatesKeys . ']',
            ],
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
        )",
        );

        return $query->getResultArray();
    }

    // Count code
    public function countCode(string $value, int $id = 0)
    {
        $builder = $this->db->table($this->table);

        if ($id > 0) {
            $builder->where('id !=', $id);
        }

        $builder->where('code', trim($value), 'like');

        return $builder->countAllResults();
    }

    //  Check the duplicate base on give value
    public function checkDuplicate($column, $value, int $id = 0)
    {
        $builder = $this->db->table($this->table);
        if ($id > 0) {
            $builder->where('id !=', $id);
        }
        $builder->where($column, trim($value), 'like');
        $result = $builder->countAllResults();
        return intval($result);
    }

    // Get sales type lable
    public function getTypeLabel($type)
    {
        switch ($type) {
            case 'cash_sales_invoice':
                return 'Cash sales';

            case 'credit_sales_invoice':
                return 'Credit sales';

            default:
                return 'Undefined';
        }
    }

    public function recalculateCurrentQuantity($itemId)
    {
        $db = \Config\Database::connect();

        // Step 1: Get opening balance for the item
        $item = $this->select('opening_balance')->find($itemId);
        if (!$item) {
            throw new \Exception("Item with ID $itemId does not exist.");
        }

        $openingBalance = $item->opening_balance ?? 0;

        // Step 2: Calculate the sum of all transactions for the item
        $transactionSum =
            $db
                ->table('inventory_transactions')
                ->selectSum('quantity')
                ->where('item_id', $itemId)
                ->get()
                ->getRow()->quantity ?? 0;

        // Step 3: Calculate new current quantity
        $newCurrentQuantity = $openingBalance + $transactionSum;

        // Step 4: Update the `current_quantity` in the items table
        $this->set('current_quantity', $newCurrentQuantity)
            ->where('id', $itemId)
            ->update();

        return $newCurrentQuantity; // Return the new stock level
    }

    public function updateOpeningBalance($itemId, $openingBalance)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        // Update the opening balance
        $this->set('opening_balance', $openingBalance)
            ->where('id', $itemId)
            ->update();

        if ($this->db->affectedRows() === 0) {
            throw new \Exception(
                "Failed to update opening balance for Item ID: $itemId.",
            );
        }

        // Recalculate and update the current quantity
        $this->recalculateCurrentQuantity($itemId);

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \Exception(
                "Failed to update opening balance and recalculate current quantity for Item ID: $itemId.",
            );
        }
    }

    public function recalculateAllCurrentQuantities()
    {
        $items = $this->select('id')->findAll();

        foreach ($items as $item) {
            try {
                $this->recalculateCurrentQuantity($item['id']);
            } catch (\Exception $e) {
                log_message(
                    'error',
                    "Failed to recalculate current quantity for Item ID: {$item['id']}. Error: {$e->getMessage()}",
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
        $remarks,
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
            'sale',
            $referenceId,
            $transactionDate,
            $reference,
            $remarks,
        );

        // Step 3: Recalculate and update `current_quantity`
        $newCurrentQuantity = $this->recalculateCurrentQuantity($itemId);

        // Commit the transaction
        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \Exception(
                "Failed to reduce stock for Item ID: $itemId. Transaction error.",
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
        $remarks,
    ) {
        $db = \Config\Database::connect();
        $db->transStart();

        // Update current_quantity
        $this->set(
            'current_quantity',
            'current_quantity + ' . (int) $quantity,
            false,
        )
            ->where('id', $itemId)
            ->update();

        // Log the transaction
        $this->logTransaction(
            $itemId,
            $quantity,
            'return',
            $referenceId,
            $transactionDate,
            $reference,
            $remarks,
        );

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \Exception(
                "Failed to increase stock for Item ID: $itemId",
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
        $item = $this->select('current_quantity')->find($itemId);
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
        $remarks,
    ) {
        $transactionData = [
            'item_id' => $itemId,
            'quantity' => $quantity,
            'transaction_type' => $transactionType,
            'reference_id' => $referenceId,
            'transaction_date' => $transactionDate,
            'reference' => $reference,
            'remarks' => $remarks,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $db = \Config\Database::connect();
        $db->table('inventory_transactions')->insert($transactionData);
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
        return $this->where('id', $id)->first();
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
        $today = date('Y-m-d');

        $builder = $this->where('DATE(created_at) =', $today);

        $result = $builder->selectCount('id')->get()->getRow();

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
        $sevenDaysAgo = date('Y-m-d', strtotime('-7 days'));
        $today = date('Y-m-d');

        $builder = $this->where('DATE(created_at) >=', $sevenDaysAgo)->where(
            'DATE(created_at) <=',
            $today,
        );

        $result = $builder->selectCount('id')->get()->getRow();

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
        $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));
        $today = date('Y-m-d');

        $builder = $this->where('DATE(created_at) >=', $thirtyDaysAgo)->where(
            'DATE(created_at) <=',
            $today,
        );

        $result = $builder->selectCount('id')->get()->getRow();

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
        return $this->where('slug', $slug)->first();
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
        return $this->where('category_type', $categoryType)->findAll();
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
        return $this->where('category_id', $categoryId)->findAll();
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
        return $this->where('brand_id', $brandId)->findAll();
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
        return $this->where('vendor_id', $vendorId)->findAll();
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
            'alternate_vendor_id',
            $alternateVendorId,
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
        return $this->where('country_id', $countryId)->findAll();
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
        return $this->where('manufacturer_id', $manufacturerId)->findAll();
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
        return $this->where('account_id', $accountId)->findAll();
    }

    /**
     * Retrieves the 'code' value of an item based on its ID.
     *
     * @param int $id The ID of the item.
     * @return string|null The 'code' of the item if found, otherwise null.
     */
    public function getCodeById($id)
    {
        $item = $this->where('id', $id)->first();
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
        $item = $this->where('id', $id)->first();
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
        $documentTypes = ['sales_invoice', 'cash_sales_invoice', 'credit_sales_invoice'];
        
        return $this->db->table('financial_document_items')
            // Select fields with explicit aliases for clarity
            ->select('
                clients.title AS customer_name,
                financial_documents.issue_date,
                financial_documents.reference_number,
                financial_documents.type,
                financial_document_items.quantity AS unit_sold,
                financial_document_items.unit_price,
                (financial_document_items.quantity * financial_document_items.unit_price) AS sales
                
            ')
            // Join with financial_documents to get document metadata
            ->join(
                'financial_documents', 
                'financial_documents.id = financial_document_items.financial_document_id'
            )
            // Join with clients to get customer information
            ->join(
                'clients', 
                'clients.id = financial_documents.client_id'
            )
            // Filter by the target item ID
            ->where('financial_document_items.item_id', $itemId)
            // Include only sales-related document types
            ->whereIn('financial_documents.type', $documentTypes)
            // Sort by issue date (newest first)
            ->orderBy('financial_documents.issue_date', 'DESC')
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
        $subQuery = $this->db->table('inventory_transactions')
                             ->select('item_id, MAX(transaction_date) as last_sale_date')
                             ->where('transaction_type', 'sale') // Filter for 'sale' transaction type
                             ->groupBy('item_id')
                             ->getCompiledSelect();

        // Main query to get items and join with the last sale dates
        return $this->select('
                items.title as item_name,
                items.code as sku_code,
                items.current_quantity,
                items.category_type as product_category,
                items.weighted_average_cost as unit_cost,
                (items.current_quantity * items.weighted_average_cost) as total_value,
                latest_sales.last_sale_date,
                DATEDIFF(CURRENT_DATE(), latest_sales.last_sale_date) as days_since_last_sale
            ')
            ->join("({$subQuery}) as latest_sales", 'items.id = latest_sales.item_id', 'left')
            ->where('items.type = ', 'stock_item')
            ->groupStart() // Start a group for the OR condition
                // Condition 1: Item has never had a 'sale' transaction
                ->where('latest_sales.last_sale_date IS NULL')
                // Condition 2: Item's last 'sale' transaction was more than $days ago
                ->orWhere("latest_sales.last_sale_date < DATE_SUB(CURRENT_DATE(), INTERVAL {$days} DAY)")
            ->groupEnd()
            ->findAll();
    }


    /**
     * 
     *
     * @param 
     * @return 
     */

    public function findSimilarItems($description, $threshold = 60)
    {
        $items = $this->select('id, code as item_code, title as item_name, stocking_unit_measurement as uom, category_id, category_type')
            ->findAll(); // Returns array of Entity objects

        $similar = [];
        $descLower = strtolower(trim($description));

        foreach ($items as $item) {
            // Access entity properties correctly
            $itemNameLower = strtolower($item->item_name);
            
            similar_text($descLower, $itemNameLower, $percent);
            
            $isSubstring = (
                strpos($itemNameLower, $descLower) !== false ||
                strpos($descLower, $itemNameLower) !== false
            );

            if ($percent > $threshold || $isSubstring) {
                // Convert Entity to array and add similarity
                $itemArray = [
                    'id' => $item->id,
                    'item_code' => $item->item_code,
                    'item_name' => $item->item_name,
                    'uom' => $item->uom,
                    'category_id' => $item->category_id,
                    'category_name' => mb_ucfirst($item->category_type) ?? '',
                    'similarity' => round($percent, 1)
                ];
                
                $similar[] = $itemArray;
            }
        }

        // Sort by similarity (highest first)
        usort($similar, fn($a, $b) => $b['similarity'] <=> $a['similarity']);

        return array_slice($similar, 0, 10);
        }

    /**
     * 
     *
     * @param 
     * @return 
     */   

    public function searchItems($query, $deptId = null, $limit = 15)
    {
        $builder = $this->select('
                items.id,
                items.code,
                items.title,
                items.category_type,
                items.stocking_unit_measurement as uom,
                item_categories.name as category_name
            ')
            ->join('item_categories', 'item_categories.id = items.category_id', 'left');
            

        $builder->groupStart()
            ->like('items.title', $query)
            ->orLike('items.code', $query)
            ->orLike('items.category_type', $query)
            ->groupEnd();

        return $builder->orderBy('items.title', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * 
     *
     * @param 
     * @return 
     */    

    public function updateUsageStats($itemId)
    {
        $this->set('usage_count', 'usage_count + 1', false)
            ->set('last_used_date', date('Y-m-d H:i:s'))
            ->where('id', $itemId)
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
        $prefix = 'ITM';
        $year = date('y');
        
        $lastCode = $this->select('code')
            ->like('code', $prefix . $year, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        if ($lastCode) {
            $lastNum = intval(substr($lastCode->code, -4));
            $newNum = $lastNum + 1;
        } else {
            $newNum = 1;
        }

        return $prefix . $year . str_pad($newNum, 4, '0', STR_PAD_LEFT);
    }



}
