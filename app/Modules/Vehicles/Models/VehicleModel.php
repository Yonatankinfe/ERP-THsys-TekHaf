<?php

namespace App\Modules\Vehicles\Models;

use CodeIgniter\Model;

class VehicleModel extends Model
{
    protected $table = 'vehicle_identification';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Vehicles\Entities\Vehicle::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $itemCategories = [];
    public $categoriesKeys = [];

    public $itemCategoryTypes = [];
    public $categoriesTypesKeys = [];

    public $taxRates = [];

    protected $allowedFields = [
        'hash_id',
        'item_id',
        'bank_id',
        'under_merchandise',
        'merchandise_amount',
        'chassis_number',
        'engine_number',
        'vehicle_type',
        'make',
        'model',
        'year_of_manufacture',
        'purchase_date',
        'registration_number',
        'color',
        'status',
        'created_at',
        'updated_at',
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
            'spareparts' => lang('Vehicles.labelSpareParts'),
            'tractors' => lang('Vehicles.labelTractors'),
            'implements' => lang('Vehicles.labelImplements'),
            'transport' => lang('Vehicles.labelTransport'),
            'thresher' => lang('Vehicles.labelThresher'),
            'tyre' => lang('Vehicles.labelTyre'),
            'export' => lang('Vehicles.labelExport'),
            'other' => lang('Vehicles.labelOther'),
        ];

        $this->itemTypes = [
            'Stock item' => lang('Vehicles.labelStockVehicle'),
            'Service' => lang('Vehicles.labelService'),
            'Non-stock item' => lang('Vehicles.labelNonStockVehicle'),
        ];

        $this->itemStockingUnitMeasurements = [
            'Each' => lang('Vehicles.labelEach'),
            'Bag' => lang('Vehicles.labelBag'),
            'Bottle' => lang('Vehicles.labelBottle'),
            'Hour' => lang('Vehicles.labelHour'),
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
                'label' => lang('Vehicles.itemCode'),
                'rules' => 'required|min_length[4]',
            ],
            'title' => [
                'label' => lang('Vehicles.labelVehicleName'),
                'rules' => 'required|min_length[4]|max_length[250]',
            ],
            'description' => [
                'label' => lang('Vehicles.itemDescription'),
                'rules' => 'permit_empty|min_length[4]|max_length[250]',
            ],
            'price' => [
                'label' => lang('Vehicles.itemPrice'),
                'rules' =>
                    'required|numeric|greater_than_equal_to[0]|less_than[10000000]',
            ],

            'category_type' => [
                'label' => lang('Vehicles.category'),
                'rules' =>
                    'required|in_list[' . $this->categoriesTypesKeys . ']',
            ],

            'type' => [
                'label' => lang('Vehicles.itemType'),
                'rules' => 'required|in_list[' . $this->typesKeys . ']',
            ],

            'stocking_unit_measurement' => [
                'label' => lang('Vehicles.itemStockingUnitMeasurement'),
                'rules' =>
                    'required|in_list[' .
                    $this->stockingUnitMeasurementsKeys .
                    ']',
            ],

            'default_tax_rate_id' => [
                'label' => lang('Vehicles.itemTaxRate'),
                'rules' => 'required|in_list[' . $this->taxRatesKeys . ']',
            ],
        ];
    }

    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getVehicles()
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        vehicle_identification
        )",
        );

        return $query->getResultArray();
    }

    public function countCode(string $value, int $id = 0)
    {
        $builder = $this->db->table($this->table);

        if ($id > 0) {
            $builder->where('id !=', $id);
        }

        $builder->where('code', trim($value), 'like');

        return $builder->countAllResults();
    }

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
}
