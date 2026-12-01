<?php

namespace App\Modules\Clients\Models;

use CodeIgniter\Model;

class ClientInterestModel extends Model
{
    protected $table = 'client_item_interests';
    protected $primaryKey = 'id';

    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'client_id',
        'user_id',
        'item_id',
        'quantity',
        'interest_level',
        'notes',
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    //protected $createdField = 'created_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],

            'item_id' => [
                'label' => 'Item code',
                'rules' => 'required',
            ],
            'quantity' => [
                'label' => 'Interest quantity',
                'rules' => 'required',
            ],
            'interest_level' => [
                'label' => 'Interest level',
                'rules' => 'required',
            ],
        ];
    }

    // Method to check duplicate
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

    // Method to count interests for a specific client, item, and user
    public function countInterestsForUser($userId, $clientId, $itemId)
    {
        return $this->where('user_id', $userId)
            ->where('client_id', $clientId)
            ->where('item_id', $itemId)
            ->countAllResults();
    }

    // Method to get item interests by customer ID
    public function getInterestsByClientId($clientId)
    {
        return $this->where('client_id', $clientId)
            ->join('items', 'items.id = client_item_interests.item_id', 'left')
            ->join('users', 'users.id = client_item_interests.user_id', 'left')
            ->select(
                'client_item_interests.*, items.title AS item_title, items.code AS item_code, users.first_name AS user_first_name, users.last_name AS user_last_name',
            )
            ->findAll();
    }

    /**
     * Get customer lead item interests with region details.
     *
     * @param \App\Modules\Reports\ValueObjects\ReportFilter|null $filter
     * @return array
     */
    public function getCustomerLeadItemInterests(?\App\Modules\Reports\ValueObjects\ReportFilter $filter = null)
    {
        $builder = $this->db->table($this->table)
            ->select([
                'clients.id AS client_id',
                'clients.hash_id AS client_hash_id',
                'clients.title AS client_name',
                'clients.tin',
                'clients.phone',
                'clients.contact_person',
                'clients.position',
                'clients.primary_email',
                'client_item_interests.item_id',
                'items.title AS item_title',
                'client_item_interests.quantity',
                'client_item_interests.interest_level',
                'regions.title AS region_title',
                'regions.short_title AS region_short_title',
            ])
            ->join('clients', 'client_item_interests.client_id = clients.id')
            ->join('regions', 'clients.region_id = regions.id')
            ->join('items', 'client_item_interests.item_id = items.id')
            ->where('client_item_interests.deleted_at IS NULL')
            ->where('clients.deleted_at IS NULL');

        if ($filter !== null) {
            $builder->where('client_item_interests.created_at >=', $filter->dateFrom . ' 00:00:00')
                ->where('client_item_interests.created_at <', $filter->exclusiveEndDate() . ' 00:00:00');

            if ($filter->userIds !== []) {
                $builder->whereIn('client_item_interests.user_id', $filter->userIds);
            }
        }

        return $builder->get()->getResultArray();
    }
}
