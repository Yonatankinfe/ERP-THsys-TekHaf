<?php

namespace App\Modules\Items\Models;

use CodeIgniter\Model;

class SpecificationGroupModel extends Model
{
    protected $table = 'specification_groups';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Items\Entities\SpecificationGroup::class;
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'group_name',
        'display_order',
        'item_category_id',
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
            'group_name' => [
                'label' => 'Specification Group Name',
                'rules' => 'required|min_length[3]|max_length[50]|is_unique[specification_groups.group_name,id,{id}]',
            ],
            'item_category_id' => [
                'label' => 'Item Category',
                'rules' => 'required|numeric',
            ],
        ];
    }
}
