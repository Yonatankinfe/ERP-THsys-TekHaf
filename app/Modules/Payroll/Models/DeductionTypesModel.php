<?php

namespace App\Modules\Payroll\Models;

use App\Modules\Payroll\Entities\DeductionType;
use CodeIgniter\Model;

class DeductionTypesModel extends Model
{
    protected $table          = 'deduction_types';
    protected $primaryKey     = 'id';
    protected $returnType     = DeductionType::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id', 'hash_id', 'name', 'calculation_method', 'rate', 'fixed_amount', 
        'status', 'created_at', 'updated_at'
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
                'rules' => 'permit_empty|is_unique[deduction_types.hash_id,id,{id}]',
            ],
            'name' => [
                'label' => 'Deduction Name',
                'rules' => 'required|max_length[255]|is_unique[deduction_types.name,id,{id}]',
            ],
            'calculation_method' => [
                'label' => 'Calculation Method',
                'rules' => 'required|in_list[Fixed,Percentage,Formula]',
            ],
            'rate' => [
                'label' => 'Percentage Rate',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'fixed_amount' => [
                'label' => 'Fixed Amount',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,Inactive]',
            ],
        ];
    }

    /**
     * Get all active deduction types
     *
     * @return array|DeductionType[]
     */
    public function getActiveDeductionTypes()
    {
        return $this->where('status', 'Active')->findAll();
    }

    /**
     * Get deduction type by name
     *
     * @param string $name
     * @return DeductionType|null
     */
    public function findByName(string $name)
    {
        return $this->where('name', $name)->first();
    }

    /**
     * Get deduction types by calculation method
     *
     * @param string $method
     * @return array|DeductionType[]
     */
    public function getDeductionTypesByMethod(string $method)
    {
        return $this->where('calculation_method', $method)->findAll();
    }

    /**
     * Get deduction types by status
     *
     * @param string $status
     * @return array|DeductionType[]
     */
    public function getDeductionTypesByStatus(string $status)
    {
        return $this->where('status', $status)->findAll();
    }

    /**
     * Get deduction types with fixed amounts
     *
     * @return array|DeductionType[]
     */
    public function getFixedAmountDeductionTypes()
    {
        return $this->where('calculation_method', 'Fixed')
                    ->where('fixed_amount >', 0)
                    ->where('status', 'Active')
                    ->findAll();
    }

    /**
     * Get deduction types with percentage calculation
     *
     * @return array|DeductionType[]
     */
    public function getPercentageDeductionTypes()
    {
        return $this->where('calculation_method', 'Percentage')
                    ->where('rate >', 0)
                    ->where('status', 'Active')
                    ->findAll();
    }

    /**
     * Get deduction type statistics
     *
     * @return array
     */
    public function getDeductionTypeStats()
    {
        return [
            'total' => $this->countAllResults(),
            'active' => $this->where('status', 'Active')->countAllResults(false),
            'inactive' => $this->where('status', 'Inactive')->countAllResults(false),
            'fixed' => $this->where('calculation_method', 'Fixed')->countAllResults(false),
            'percentage' => $this->where('calculation_method', 'Percentage')->countAllResults(false),
            'formula' => $this->where('calculation_method', 'Formula')->countAllResults(false),
        ];
    }

    /**
     * Find a deduction type by its hash_id.
     *
     * @param string $hashId
     * @return DeductionType|null
     */
    public function findByHashId(string $hashId): ?DeductionType
    {
        return $this->where('hash_id', $hashId)->first();
    }
}
