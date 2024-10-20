<?php

namespace App\Modules\SalesRepresentatives\Models;

use CodeIgniter\Model;

class SalesRepresentativeModel extends Model
{
    protected $table      = 'sales_representatives';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\SalesRepresentatives\Entities\SalesRepresentative::class; // default array
    protected $useSoftDeletes = true;

   

    protected $allowedFields = [
        'first_name',
        'last_name',
        'email',
        'phone',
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
            
            'first_name'  => [
                'label' => lang('SalesRepresentatives.firstName'),
                'rules' => 'required|min_length[4]|max_length[250]'
            ],
            'last_name'    => [
                'label' => lang('SalesRepresentatives.lastName'),
                'rules' => 'required|min_length[4]|max_length[250]'
            ],
            'email' => [
                'label' => lang('SalesRepresentatives.email'),
                'rules' => 'permit_empty|valid_email'
                
            ],
            'phone' => [
                'label' => lang('SalesRepresentatives.phone'),
                'rules' => 'permit_empty|min_length[10]|max_length[250]'
            ],
           

            

        ];
    }


    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getSalesRepresentatives()
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        sales_representatives
        )",
        );

        return $query->getResultArray();
    }
}
