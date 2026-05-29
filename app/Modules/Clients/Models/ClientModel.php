<?php

namespace App\Modules\Clients\Models;

use CodeIgniter\Model;
use App\Modules\Regions\Models\RegionsModel;

class ClientModel extends Model
{
    protected $table = 'clients';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Clients\Entities\Client::class; // default array
    protected $useSoftDeletes = true;

    public $regions = [];
    public $regionsKeys = [];

    protected $allowedFields = [
        'hash_id',
        'user_id',
        'region_id',
        'customer_status',
        'title',
        'tin',
        'vat',
        'gender',
        'address',
        'city',
        'sub_city',
        'place',
        'zone',
        'wereda',
        'kebele',
        'house_number',
        'web',
        'phone',
        'phone2',
        'phone3',
        'contact_person',
        'position',
        'primary_email',
        'secondary_email',
        'notes',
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

            'title' => [
                'label' => lang('Clients.labelClientNameOrPerson'),
                'rules' =>
                    'required|min_length[4]|max_length[250]|is_unique[clients.title,id,{id}]',
            ],
            'tin' => [
                'label' => lang('Clients.tin'),
                'rules' =>
                    'permit_empty|exact_length[10]|regex_match[/^[0-9]{10}$/]|is_unique[clients.tin,id,{id}]',
            ],
            'primary_email' => [
                'label' => lang('Clients.primaryEmail'),
                'rules' => 'permit_empty|valid_email',
            ],
            'region_id' => [
                'label' => 'Region',
                'rules' => 'required',
            ],
            'place' => [
                'label' => 'Place',
                'rules' => 'trim|required|min_length[3]',
            ],
            'phone' => [
                'label' => lang('Clients.phone'),
                'rules' =>
                    'required|min_length[16]|max_length[16]|is_unique[clients.phone,id,{id}]|is_unique[clients.phone2,id,{id}]|is_unique[clients.phone3,id,{id}]',
            ],
            'phone2' => [
                'label' => lang('Clients.phone2'),
                'rules' =>
                    'permit_empty|min_length[16]|max_length[16]|is_unique[clients.phone,id,{id}]|is_unique[clients.phone2,id,{id}]|is_unique[clients.phone3,id,{id}]',
            ],
            'phone3' => [
                'label' => lang('Clients.phone3'),
                'rules' =>
                    'permit_empty|min_length[16]|max_length[16]|is_unique[clients.phone,id,{id}]|is_unique[clients.phone2,id,{id}]|is_unique[clients.phone3,id,{id}]',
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

    public function getClientsBySalesRepId($salesRepId = 0)
    {
        // code...
    }

    public function checkDuplicate($column, $value, int $id = 0)
    {
        $builder = $this->db->table($this->table);
        if ($id > 0) {
            $builder->where('id !=', $id);
        }
        $builder->where($column, trim($value), 'like');
        $result = $builder->countAllResults();
        return intval($result);
    }

    // Update client
    public function updateClient($id, $data)
    {
        $customer = $this->find($id);
        if ($customer->customer_status == 'customer') {
            // Only allow updates to non-core fields
            $allowedFields = [
                'region_id',
                'tin',
                'vat',
                'gender',
                'address',
                'city',
                'sub_city',
                'place',
                'zone',
                'wereda',
                'kebele',
                'house_number',
                'web',
                'contact_person',
                'position',
                'primary_email',
                'secondary_email',
                'notes',
            ];
            $data = array_intersect_key($data, array_flip($allowedFields)); // Filter out disallowed fields
        }
        return $this->update($id, $data);
    }

    // Update lead customer
    public function updateLeadClient($id, $data)
    {
        $customer = $this->find($id);
        if ($customer->customer_status == 'lead') {
            // Only allow updates to non-core fields
            $allowedFields = [
                'region_id',
                'tin',
                'vat',
                'gender',
                'address',
                'city',
                'sub_city',
                'place',
                'zone',
                'wereda',
                'kebele',
                'house_number',
                'web',
                'contact_person',
                'position',
                'primary_email',
                'secondary_email',
                'notes',
            ];
            $data = array_intersect_key($data, array_flip($allowedFields)); // Filter out disallowed fields
        }
        return $this->update($id, $data);
    }


    /**
     * 
     *
     * @param string $searchTerm The search term.
     * @param int $limit The limit.
     * 
     * @return array An array of client records.
     */
    public function searchForAutocomplete($searchTerm, $limit = 10)
    {
        return $this->groupStart()
                    ->like('title', $searchTerm)
                    ->orLike('tin', $searchTerm)
                    ->orLike('phone', $searchTerm)
                    ->orLike('phone2', $searchTerm)
                    ->orLike('primary_email', $searchTerm)
                    ->orLike('secondary_email', $searchTerm)
                    ->orLike('contact_person', $searchTerm)
                    ->orLike('position', $searchTerm)
                    ->orLike('notes', $searchTerm)
                ->groupEnd()
                ->orderBy('title', 'ASC')
                ->findAll($limit);
    }

    /**
     * Get only customers.
     *
     * @return array
     */
    public function getCustomers()
    {
        return $this->where('customer_status', 'customer')
                    ->orderBy('title', 'ASC')
                    ->findAll();
    }


}