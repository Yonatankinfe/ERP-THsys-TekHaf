<?php

namespace App\Modules\Parts\Models;

use CodeIgniter\Model;

class PartsModel extends Model
{
    protected $table = 'parts';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Parts\Entities\Part::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $partCategories = [];
    public $categoriesKeys = [];

    protected $allowedFields = [
        'hash_id',
        'slug',
        'part_number',
        'part_name',
        'description',
        'unit_price',
        'selling_price',
        'category_id',
        'category',
        'supplier_id',
        'manufacturer',
        'brand',
        'unit_of_measure',
        'stock_quantity',
        'reorder_level',
        'status',
        'location',
        'notes',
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

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'part_number' => [
                'label' => lang('Parts.partNumber'),
                'rules' =>
                    'required|is_unique[parts.part_number,id,{id}]|min_length[3]|max_length[250]',
            ],
            'part_name' => [
                'label' => lang('Parts.partName'),
                'rules' => 'required|min_length[3]',
            ],
            'description' => [
                'label' => lang('Parts.description'),
                'rules' => 'required|min_length[3]',
            ],
            'unit_price' => [
                'label' => lang('Parts.unitPrice'),
                'rules' => 'permit_empty|decimal',
            ],
            'slug' => [
                'label' => lang('Parts.urlSlug'),
                'rules' =>
                    'permit_empty|valid_url|is_unique[parts.slug,id,{id}]|min_length[3]|max_length[250]',
            ],
        ];
    }
}
