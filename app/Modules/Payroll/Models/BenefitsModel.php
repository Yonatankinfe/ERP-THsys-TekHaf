<?php

namespace App\Modules\Payroll\Models;

use CodeIgniter\Model;

class BenefitsModel extends Model
{
    protected $table          = 'benefits';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id',
        'hash_id',
        'name',
        'description',
        'include_in',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $beforeInsert = ['generateHashId'];

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'hash_id' => [
                'label' => 'Hash ID',
                'rules' => 'permit_empty|is_unique[benefits.hash_id,id,{id}]',
            ],
            'name' => [
                'label' => 'Benefit',
                'rules' => 'required|max_length[255]|is_unique[benefits.name,id,{id}]',
            ],
            'description' => [
                'label' => 'Description',
                'rules' => 'permit_empty',
            ],
            'include_in' => [
                'label' => 'Include In',
                'rules' => 'permit_empty',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,Inactive]',
            ],
        ];
    }

    protected function generateHashId(array $data)
    {
        if (empty($data['data']['hash_id'])) {
            $data['data']['hash_id'] = bin2hex(random_bytes(16));
        }

        return $data;
    }

    public function findByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    public function getActiveBenefits()
    {
        return $this->where('status', 'Active')->findAll();
    }

    /**
     * Get associated benefit types for a benefit group
     */
    public function getItems(int $benefitId)
    {
        return $this->db->table('benefit_group_items')
            ->select('benefit_type_id')
            ->where('benefit_id', $benefitId)
            ->get()
            ->getResultArray();
    }

    /**
     * Save associated benefit types for a benefit group
     */
    public function saveItems(int $benefitId, array $itemIds)
    {
        $this->db->table('benefit_group_items')->where('benefit_id', $benefitId)->delete();

        if (empty($itemIds)) {
            return true;
        }

        $data = [];
        foreach ($itemIds as $itemId) {
            $data[] = [
                'benefit_id'      => $benefitId,
                'benefit_type_id' => $itemId,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ];
        }

        return $this->db->table('benefit_group_items')->insertBatch($data);
    }

    /**
     * Get benefit groups for payroll display
     * 
     * @return array
     */
    public function getBenefitGroupsForPayroll()
    {
        return $this->select('id, name')
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    /**
     * Get benefit groups filtered by inclusion tag (e.g., 'income-tax', 'pension')
     */
    public function getGroupsByIncludeIn(string $tag, string $order = 'ASC'): array
    {
        return $this->where("FIND_IN_SET('$tag', include_in) >", 0)
                    ->orderBy('name', $order)
                    ->findAll();
    }
}
