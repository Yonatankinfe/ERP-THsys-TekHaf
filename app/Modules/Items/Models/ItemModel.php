<?php

namespace App\Modules\Items\Models;

use CodeIgniter\Model;
use Config\Inventory;

class ItemModel extends Model
{
    protected $table = 'items';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Items\Entities\Item::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $itemCategories = [];
    public $categoriesKeys = [];

    public $itemCategoryTypes = [];
    public $categoriesTypesKeys = [];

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
        'current_quantity',
        'opening_balance',
        'quantity',
        'price',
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
            'spareparts' => lang('Items.labelSpareParts'),
            'tractors' => lang('Items.labelTractors'),
            'implements' => lang('Items.labelImplements'),
            'transport' => lang('Items.labelTransport'),
            'thresher' => lang('Items.labelThresher'),
            'tyre' => lang('Items.labelTyre'),
            'export' => lang('Items.labelExport'),
            'other' => lang('Items.labelOther'),
        ];

        $this->itemTypes = [
            'stock_item' => lang('Items.labelStockItem'),
            'non_stock_item' => lang('Items.labelNonStockItem'),
            'description_only' => lang('Items.labelDescriptionOnly'),
        ];

        $this->itemStockingUnitMeasurements = [
            'Each' => lang('Items.labelEach'),
            'Bag' => lang('Items.labelBag'),
            'Bottle' => lang('Items.labelBottle'),
            'Hour' => lang('Items.labelHour'),
        ];

        $this->categoriesTypesKeys = implode(
            ',',
            array_keys($this->itemCategoryTypes),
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
                'label' => lang('Items.itemPrice'),
                'rules' =>
                    'required|numeric|greater_than_equal_to[0]|less_than[10000000]',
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
    $transactionSum = $db->table('inventory_transactions')
        ->selectSum('quantity')
        ->where('item_id', $itemId)
        ->get()
        ->getRow()
        ->quantity ?? 0;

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
        throw new \Exception("Failed to update opening balance for Item ID: $itemId.");
    }

    // Recalculate and update the current quantity
    $this->recalculateCurrentQuantity($itemId);

    $db->transComplete();

    if ($db->transStatus() === false) {
        throw new \Exception("Failed to update opening balance and recalculate current quantity for Item ID: $itemId.");
    }
}



public function recalculateAllCurrentQuantities()
{
    $items = $this->select('id')->findAll();

    foreach ($items as $item) {
        try {
            $this->recalculateCurrentQuantity($item['id']);
        } catch (\Exception $e) {
            log_message('error', "Failed to recalculate current quantity for Item ID: {$item['id']}. Error: {$e->getMessage()}");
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
        throw new \Exception("Failed to reduce stock for Item ID: $itemId. Transaction error.");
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

    // Get current quantity for an item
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
}
