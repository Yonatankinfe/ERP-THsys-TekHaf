<?php

namespace App\Modules\Banks\Models;

use CodeIgniter\Model;

class BanksModel extends Model
{
    protected $table = 'banks';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Banks\Entities\Bank::class; // default array
    protected $useSoftDeletes = true;

    


    protected $allowedFields = [
        'name',
        'branch_name',
        'swift_code',
        'head_office_address',
        'contact_number',
        'website',
        'established_year',
        'country',
        'excerpt',
        'slug',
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
            'name' => [
                'label' => lang('Banks.name'),
                'rules' => 'required|min_length[5]|max_length[250]',
            ],
           
        ];
    }


     /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getBanks()
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        banks
        ORDER by name ASC
        )",
        );

        return $query->getResultArray();
    }


}
