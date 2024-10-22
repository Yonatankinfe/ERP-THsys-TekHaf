<?php

namespace App\Modules\Clients\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $table      = 'clients';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Clients\Entities\Client::class; // default array
    protected $useSoftDeletes = true;

   

    protected $allowedFields = [
        'title',
        'tin',
        'primary_email',
        'work_phone',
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
            
            'title'  => [
                'label' => lang('Clients.title'),
                'rules' => 'required|min_length[4]|max_length[250]'
            ],
            'tin'    => [
                'label' => lang('Clients.tin'),
                'rules' => 'required|min_length[10]|max_length[10]'
            ],
            'email' => [
                'label' => lang('Clients.primaryEmail'),
                'rules' => 'permit_empty|valid_email'
                
            ],
            'work_phone' => [
                'label' => lang('Clients.workPhone'),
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
        clients
        )",
        );

        return $query->getResultArray();
    }
}
