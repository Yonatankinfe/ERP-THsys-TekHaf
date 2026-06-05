<?php

namespace App\Modules\Payroll\Models;

use App\Modules\Payroll\Entities\BenefitType;
use CodeIgniter\Model;

class BenefitTypesModel extends Model
{
    protected $table          = 'benefit_types';
    protected $primaryKey     = 'id';
    protected $returnType     = BenefitType::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id', 'hash_id', 'name', 'is_taxable', 'calculation_method', 
        'percentage_rate', 'percentage_base', 'default_amount', 'status', 
        'created_at', 'updated_at'
    ];

    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'hash_id' => [
                'label' => 'Hash ID',
                'rules' => 'permit_empty|is_unique[benefit_types.hash_id,id,{id}]',
            ],
            'name' => [
                'label' => 'Benefit Name',
                'rules' => 'required|max_length[255]|is_unique[benefit_types.name,id,{id}]',
            ],
            'is_taxable' => [
                'label' => 'Is Taxable',
                'rules' => 'permit_empty',
            ],
            'calculation_method' => [
                'label' => 'Calculation Method',
                'rules' => 'required|in_list[Fixed,Percentage,Formula]',
            ],
            'percentage_rate' => [
                'label' => 'Percentage Rate',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'percentage_base' => [
                'label' => 'Percentage Base',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'default_amount' => [
                'label' => 'Default Amount',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,Inactive]',
            ],
        ];
    }

    /**
     * Get all active benefit types
     *
     * @return array|BenefitType[]
     */
    public function getActiveBenefitTypes()
    {
        return $this->where('status', 'Active')->findAll();
    }

    /**
     * Get benefit type by name
     *
     * @param string $name
     * @return BenefitType|null
     */
    public function findByName(string $name)
    {
        return $this->where('name', $name)->first();
    }

    /**
     * Get benefit types by calculation method
     *
     * @param string $method
     * @return array|BenefitType[]
     */
    public function getBenefitTypesByMethod(string $method)
    {
        return $this->where('calculation_method', $method)->findAll();
    }

    /**
     * Get taxable benefit types
     *
     * @return array|BenefitType[]
     */
    public function getTaxableBenefitTypes()
    {
        return $this->where('is_taxable', 1)->where('status', 'Active')->findAll();
    }

    /**
     * Get non-taxable benefit types
     *
     * @return array|BenefitType[]
     */
    public function getNonTaxableBenefitTypes()
    {
        return $this->where('is_taxable', 0)->where('status', 'Active')->findAll();
    }

    
    /**
     * Get all benefit types 
     * 
     * @return array|BenefitType[]
     */
    public function getAllBenefitType()
    {
        return $this->where('status', 'Active')
                    ->orderBy('name', 'ASC')
                    ->findAll();

    }

    /**
     * Get benefit types by status
     *
     * @param string $status
     * @return array|BenefitType[]
     */
    public function getBenefitTypesByStatus(string $status)
    {
        return $this->where('status', $status)->findAll();
    }

    /**
     * Get benefit types with fixed amounts
     *
     * @return array|BenefitType[]
     */
    public function getFixedAmountBenefitTypes()
    {
        return $this->where('calculation_method', 'Fixed')
                    ->where('default_amount >', 0)
                    ->where('status', 'Active')
                    ->findAll();
    }

    /**
     * Get benefit types with percentage calculation
     *
     * @return array|BenefitType[]
     */
    public function getPercentageBenefitTypes()
    {
        return $this->where('calculation_method', 'Percentage')
                    ->where('percentage_rate >', 0)
                    ->where('status', 'Active')
                    ->findAll();
    }

    /**
     * Get benefit type statistics
     *
     * @return array
     */
    public function getBenefitTypeStats()
    {
        return [
            'total' => $this->countAllResults(),
            'active' => $this->where('status', 'Active')->countAllResults(false),
            'inactive' => $this->where('status', 'Inactive')->countAllResults(false),
            'taxable' => $this->where('is_taxable', 1)->countAllResults(false),
            'non_taxable' => $this->where('is_taxable', 0)->countAllResults(false),
            'fixed' => $this->where('calculation_method', 'Fixed')->countAllResults(false),
            'percentage' => $this->where('calculation_method', 'Percentage')->countAllResults(false),
            'formula' => $this->where('calculation_method', 'Formula')->countAllResults(false),
        ];
    }

    /**
     * Find a benefit type by its hash_id.
     *
     * @param string $hashId
     * @return BenefitType|null
     */
    public function findByHashId(string $hashId): ?BenefitType
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Get associated benefit groups for a benefit type
     */
    public function getGroups(int $benefitTypeId)
    {
        return $this->db->table('benefit_group_items')
            ->select('benefit_id')
            ->where('benefit_type_id', $benefitTypeId)
            ->get()
            ->getResultArray();
    }

    /**
     * Save associated benefit groups for a benefit type
     */
    public function saveGroups(int $benefitTypeId, array $groupIds)
    {
        $this->db->table('benefit_group_items')->where('benefit_type_id', $benefitTypeId)->delete();

        if (empty($groupIds)) {
            return true;
        }

        $data = [];
        foreach ($groupIds as $groupId) {
            $data[] = [
                'benefit_id'      => $groupId,
                'benefit_type_id' => $benefitTypeId,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ];
        }

        return $this->db->table('benefit_group_items')->insertBatch($data);
    }

    /**
     * Get mapping of benefit type names to benefit group IDs
     *
     * @return array
     */
    public function getNameToGroupMappings()
    {
        return $this->db->table($this->table)
            ->select($this->table . '.name, benefit_group_items.benefit_id')
            ->join('benefit_group_items', 'benefit_group_items.benefit_type_id = ' . $this->table . '.id')
            ->where($this->table . '.deleted_at', null)
            ->get()
            ->getResult();
    }

    /**
     * Get benefit types associated with a specific benefit group (benefit_id)
     */
    public function getByBenefitId(int $benefitId): array
    {
        return $this->select('benefit_types.*')
                   ->join('benefit_group_items', 'benefit_group_items.benefit_type_id = benefit_types.id')
                   ->where('benefit_group_items.benefit_id', $benefitId)
                   ->orderBy('benefit_types.name', 'ASC')
                   ->findAll();
    }
}
