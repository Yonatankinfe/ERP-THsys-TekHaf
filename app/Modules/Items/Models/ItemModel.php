<?php

namespace App\Modules\Items\Models;

use CodeIgniter\Model;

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
            '1'    => 'VAT - 0%',
            '2'    => 'VAT - 15%'];

        $this->taxRatesKeys = implode(',', array_keys($this->taxRates));



        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],

            'code' => [
                'label' => lang('Items.itemCode'),
                'rules' => 'required|min_length[4]|is_unique[items.code,id,{id}]',
                'errors' => [
                'is_unique' => 'The Code "{value}" already exists. Please use another code.',
                'required' => 'The Code is required and cannot be empty.'
            ]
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
                'rules' => 'required|in_list[' . $this->taxRatesKeys . ']'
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
            case "cash_sales_invoice":
                return "Cash sales";

            case "credit_sales_invoice":
                return "Credit sales";    

            default:
                return "Undefined";
        }
    }
}
