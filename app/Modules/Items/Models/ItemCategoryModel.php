<?php

namespace App\Modules\Items\Models;

use CodeIgniter\Model;

class ItemCategoryModel extends Model
{
    protected $table = 'item_categories';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Items\Entities\ItemCategory::class;
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'name',
        'description',
        'created_at',
        'updated_at',
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'name' => [
                'label' => 'Category Name',
                'rules' => 'required|min_length[3]|max_length[100]|is_unique[item_categories.name,id,{id}]',
            ],
        ];
    }
}
