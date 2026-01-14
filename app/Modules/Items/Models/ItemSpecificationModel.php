<?php

namespace App\Modules\Items\Models;

use CodeIgniter\Model;

class ItemSpecificationModel extends Model
{
    protected $table = 'item_specifications';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Items\Entities\ItemSpecification::class;
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'item_id',
        'specification_parameter_id',
        'specification_value',
        'notes',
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
            'item_id' => [
                'label' => 'Item',
                'rules' => 'required|numeric',
            ],
            'specification_parameter_id' => [
                'label' => 'Specification Parameter',
                'rules' => 'required|numeric',
            ],
        ];
    }
}
