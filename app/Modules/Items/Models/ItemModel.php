<?php

namespace App\Modules\Items\Models;

use CodeIgniter\Model;

class ItemModel extends Model
{
    protected $table      = 'items';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Items\Entities\Item::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $itemCategories = [];
    public $categoriesKeys = [];

    protected $allowedFields = [
        'code',
        'title',
        'description',
        'quantity',
        'price',
        'category_id',
        'part_number',
        'type',
        'stocking_unit_measurement',
        'minimum_stock',
        'reorder_quantity',
        'location',
        'notes',
        'deleted_at'
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deleted_at    = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->itemCategories = [
            'News'    => lang('Items.labelNewsSingle'),
            'Article' => lang('Items.labelArticle'),
            'Page'    => lang('Items.labelPage')];


             $this->itemTypes = [
            'Stock item'    => lang('Items.labelStockItem'),
            'Service' => lang('Items.labelService'),
            'Non-stock item'    => lang('Items.labelNonStockItem')];


            $this->itemStockingUnitMeasurements = [
            'Each'    => lang('Items.labelEach'),
            'Bag' => lang('Items.labelBag'),
            'Bottle'    => lang('Items.labelBottle'),
            'Hour'    => lang('Items.labelHour')];

        $this->categoriesKeys = implode(',', array_keys($this->itemCategories));
        $this->stockingUnitMeasurementsKeys = implode(',', array_keys($this->itemStockingUnitMeasurements));
        $this->typesKeys = implode(',', array_keys($this->itemTypes));

        $this->validationRules = [
            'id'    => [
                'rules' => 'permit_empty|numeric'
            ],
            
            'code'  => [
                'label' => lang('Items.itemCode'),
                'rules' => 'required|min_length[4]'
            ],
            'title'    => [
                'label' => lang('Items.title'),
                'rules' => 'required|min_length[10]|max_length[250]'
            ],
            'description' => [
                'label' => lang('Items.itemDescription'),
                'rules' => 'permit_empty|min_length[10]|max_length[250]'
            ],
            'price' => [
                'label' => lang('Items.itemPrice'),
                'rules' => 'required|min_length[1]'
            ],
           /* 'slug'     => [
                'label' => lang('Items.urlSlug'),
                'rules' => 'permit_empty|valid_url|is_unique[items.slug,id,{id}]|min_length[3]|max_length[250]'
            ],*/
            'type' => [
                'label' => lang('Items.itemType'),
                'rules' => 'required|in_list[' . $this->typesKeys . ']'
            ],

            'stocking_unit_measurement' => [
                'label' => lang('Items.itemStockingUnitMeasurement'),
                'rules' => 'required|in_list[' . $this->stockingUnitMeasurementsKeys . ']'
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
}
