<?php

namespace App\Modules\Payroll\Models;

use App\Modules\Payroll\Entities\PensionRule;
use CodeIgniter\Model;

class PensionRulesModel extends Model
{
    protected $table          = 'pension_rules';
    protected $primaryKey     = 'id';
    protected $returnType     = PensionRule::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id', 'hash_id', 'rule_code', 'rule_name', 'employee_contribution_rate', 
        'employer_contribution_rate', 'status', 'created_at', 'updated_at'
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
                'rules' => 'permit_empty|is_unique[pension_rules.hash_id,id,{id}]',
            ],
            'rule_code' => [
                'label' => 'Rule code',
                'rules' => 'permit_empty|is_unique[pension_rules.rule_code,id,{id}]|max_length[20]',
            ],
            'rule_name' => [
                'label' => 'Rule name',
                'rules' => 'required|max_length[255]',
            ],
            'employee_contribution_rate' => [
                'label' => 'Employee contribution rate',
                'rules' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'employer_contribution_rate' => [
                'label' => 'Employer contribution rate',
                'rules' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,Inactive]',
            ],
        ];
    }

    /**
     * Get all active pension rules
     *
     * @return array|PensionRule[]
     */
    public function getActivePensionRules()
    {
        return $this->where('status', 'Active')->findAll();
    }

    /**
     * Get pension rule by rule code
     *
     * @param string $ruleCode
     * @return PensionRule|null
     */
    public function findByRuleCode(string $ruleCode)
    {
        return $this->where('rule_code', strtoupper($ruleCode))->first();
    }

    /**
     * Get pension rules by status
     *
     * @param string $status
     * @return array|PensionRule[]
     */
    public function getPensionRulesByStatus(string $status)
    {
        return $this->where('status', $status)->findAll();
    }

    /**
     * Get pension rules with contribution rate range
     *
     * @param float $minRate
     * @param float $maxRate
     * @param string $rateType 'employee' or 'employer'
     * @return array|PensionRule[]
     */
    public function getPensionRulesByRateRange(float $minRate, float $maxRate, string $rateType = 'employee')
    {
        $field = $rateType === 'employer' ? 'employer_contribution_rate' : 'employee_contribution_rate';
        return $this->where($field . ' >=', $minRate)
                    ->where($field . ' <=', $maxRate)
                    ->findAll();
    }

    /**
     * Get total contribution rate for a pension rule
     *
     * @param int $pensionRuleId
     * @return float
     */
    public function getTotalContributionRate(int $pensionRuleId)
    {
        $pensionRule = $this->find($pensionRuleId);
        if ($pensionRule) {
            return $pensionRule->employee_contribution_rate + $pensionRule->employer_contribution_rate;
        }
        return 0.0;
    }

    /**
     * Get pension rule statistics
     *
     * @return array
     */
    public function getPensionRuleStats()
    {
        return [
            'total' => $this->countAllResults(),
            'active' => $this->where('status', 'Active')->countAllResults(false),
            'inactive' => $this->where('status', 'Inactive')->countAllResults(false),
            'avg_employee_rate' => $this->selectAvg('employee_contribution_rate')->first()->employee_contribution_rate ?? 0,
            'avg_employer_rate' => $this->selectAvg('employer_contribution_rate')->first()->employer_contribution_rate ?? 0,
        ];
    }

    /**
     * Check if rule code already exists
     *
     * @param string $ruleCode
     * @param int|null $excludeId
     * @return bool
     */
    public function ruleCodeExists(string $ruleCode, ?int $excludeId = null): bool
    {
        $query = $this->where('rule_code', strtoupper($ruleCode));
        
        if ($excludeId !== null) {
            $query->where('id !=', $excludeId);
        }
        
        return $query->countAllResults() > 0;
    }

    /**
     * Generate next available rule code
     *
     * @return string
     */
    public function generateNextRuleCode(): string
    {
        $lastRule = $this->orderBy('id', 'DESC')->first();
        $nextNumber = $lastRule ? ($lastRule->id + 1) : 1;
        
        do {
            $ruleCode = 'PR' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while ($this->ruleCodeExists($ruleCode));
        
        return $ruleCode;
    }
}
