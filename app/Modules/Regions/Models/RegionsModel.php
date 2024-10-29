<?php

namespace App\Modules\Regions\Models;

use CodeIgniter\Model;

class RegionsModel extends Model
{
    protected $table      = 'regions';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Regions\Entities\Region::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list


    protected $allowedFields = [
        'title',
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
                'label' => lang('Regions.title'),
                'rules' => 'required|min_length[6]|max_length[250]'
            ],
          
            
                       
        ];
    }


     /**
     *
     * @return array|null
     */
    public function getRegions()
    {
        $query = $this->db->query('(SELECT * FROM ' . $this->table . ') ');

        
        return $query->getResultArray();
    }
}
