<?php

namespace App\Modules\Items\Models;

use CodeIgniter\Model;

class SpecificationParameterModel extends Model
{
    protected $table = 'specification_parameters';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Items\Entities\SpecificationParameter::class;
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'parameter_name',
        'measurement_unit',
        'specification_group_id',
        'item_category_id',
        'display_order',
        'is_active',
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
            'parameter_name' => [
                'label' => 'Specification Parameter Name',
                'rules' => 'required|min_length[3]|max_length[100]',
            ],
        ];
    }
}
