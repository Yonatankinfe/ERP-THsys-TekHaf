<?php

namespace App\Modules\Qpmitems\Models;

use CodeIgniter\Model;

class QpmitemsModel extends Model
{
    protected $table      = 'qpm_items';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Qpmitems\Entities\Qpmitem::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $qpmitemCategories = [];
    public $categoriesKeys = [];

    protected $allowedFields = [
        'title',
        'description',
        'target_value',
        'measurement_unit',
        'measurement_frequency',
        'is_active',
        'slug',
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


        $this->validationRules = [
            'id'    => [
                'rules' => 'permit_empty|numeric'
            ],
            'title'    => [
                'label' => lang('Qpmitems.title'),
                'rules' => 'required|min_length[6]|max_length[250]'
            ],
            'description'  => [
                'label' => lang('Qpmitems.description'),
                'rules' => 'required|min_length[10]'
            ],
            'target_value' => [
                'label' => lang('Qpmitems.targetValue'),
                'rules' => 'required|numeric|greater_than[1]|less_than[100]'
            ],

            'measurement_unit' => [
                'label' => lang('Qpmitems.measurementUnit'),
                'rules' => 'required'
            ],
             'measurement_frequency' => [
                'label' => lang('Qpmitems.measurementFrequency'),
                'rules' => 'required|min_length[6]|max_length[45]'
            ],
            
          
        ];
    }


    /**
     *
     * @return array|null
     */
    public function getQpmItems()
    {
        
        $query = $this->db->query('(SELECT * FROM ' . $this->table . ') ');

        return $query->getResultArray();
    }
}
