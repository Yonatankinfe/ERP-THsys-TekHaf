<?php

namespace App\Modules\Payroll\Models;

use CodeIgniter\Model;
use App\Modules\Payroll\Entities\IncomeTaxRule;

class IncomeTaxRulesModel extends Model
{
    protected $table            = 'income_tax_rules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = IncomeTaxRule::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'hash_id',
        'min_amount',
        'max_amount',
        'tax_rate',
        'fixed_deduction',
        'effective_date',
        'status',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'min_amount'      => 'required|numeric|greater_than_equal_to[0]',
        'max_amount'      => 'permit_empty|numeric',
        'tax_rate'        => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'fixed_deduction' => 'required|numeric|greater_than_equal_to[0]',
        'effective_date'  => 'required|valid_date',
        'status'          => 'required|in_list[Active,Inactive,Draft]',
    ];

    protected $validationMessages = [
        'min_amount' => [
            'required'                => 'Minimum amount is required',
            'numeric'                 => 'Minimum amount must be a valid number',
            'greater_than_equal_to'   => 'Minimum amount must be greater than or equal to 0',
        ],
        'max_amount' => [
            'numeric'                 => 'Maximum amount must be a valid number',
        ],
        'tax_rate' => [
            'required'                => 'Tax rate is required',
            'numeric'                 => 'Tax rate must be a valid number',
            'greater_than_equal_to'   => 'Tax rate must be greater than or equal to 0',
            'less_than_equal_to'      => 'Tax rate must be less than or equal to 100',
        ],
        'fixed_deduction' => [
            'required'                => 'Fixed deduction is required',
            'numeric'                 => 'Fixed deduction must be a valid number',
            'greater_than_equal_to'   => 'Fixed deduction must be greater than or equal to 0',
        ],
        'effective_date' => [
            'required'                => 'Effective date is required',
            'valid_date'              => 'Effective date must be a valid date',
        ],
        'status' => [
            'required'                => 'Status is required',
            'in_list'                 => 'Status must be Active, Inactive, or Draft',
        ],
    ];

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $beforeUpdate   = [];
    protected $afterInsert    = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Get active income tax rules ordered by minimum amount
     */
    public function getActiveRules(): array
    {
        return $this->where('status', 'Active')
                    ->where('effective_date <=', date('Y-m-d'))
                    ->orderBy('min_amount', 'ASC')
                    ->findAll();
    }

    /**
     * Get income tax rules effective on a specific date
     */
    public function getRulesForDate(string $date): array
    {
        return $this->where('status', 'Active')
                    ->where('effective_date <=', $date)
                    ->orderBy('min_amount', 'ASC')
                    ->findAll();
    }

    /**
     * Find the applicable tax rule for a given income amount
     */
    public function findRuleForIncome(float $income, string $date = null): ?IncomeTaxRule
    {
        $date = $date ?? date('Y-m-d');
        
        $builder = $this->where('status', 'Active')
                        ->where('effective_date <=', $date)
                        ->where('min_amount <=', $income);
        
        // Add condition for max_amount
        $builder->groupStart()
                ->where('max_amount >=', $income)
                ->orWhere('max_amount IS NULL')
                ->groupEnd();
        
        return $builder->orderBy('min_amount', 'DESC')
                       ->first();
    }

    /**
     * Check if income ranges overlap with existing rules
     */
    public function hasOverlappingRanges(float $minAmount, ?float $maxAmount = null, int $excludeId = null): bool
    {
        $builder = $this->where('status !=', 'Inactive');
        
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }
        
        // Check for overlapping ranges
        $builder->groupStart();
        
        if ($maxAmount === null) {
            // New rule has no upper limit, check if it overlaps with any existing rule
            $builder->where('max_amount >=', $minAmount)
                    ->orWhere('max_amount IS NULL');
        } else {
            // New rule has upper limit, check for overlaps
            $builder->groupStart()
                    ->where('min_amount <=', $maxAmount)
                    ->where('max_amount >=', $minAmount)
                    ->groupEnd()
                    ->orGroupStart()
                    ->where('min_amount <=', $maxAmount)
                    ->where('max_amount IS NULL')
                    ->groupEnd();
        }
        
        $builder->groupEnd();
        
        return $builder->countAllResults() > 0;
    }

    /**
     * Get rules with pagination and filtering
     */
    public function getFilteredRules(array $filters = [], int $perPage = 20): array
    {
        $builder = $this;
        
        // Apply filters
        if (!empty($filters['status'])) {
            $builder = $builder->where('status', $filters['status']);
        }
        
        if (!empty($filters['effective_date_from'])) {
            $builder = $builder->where('effective_date >=', $filters['effective_date_from']);
        }
        
        if (!empty($filters['effective_date_to'])) {
            $builder = $builder->where('effective_date <=', $filters['effective_date_to']);
        }
        
        if (!empty($filters['min_amount_from'])) {
            $builder = $builder->where('min_amount >=', $filters['min_amount_from']);
        }
        
        if (!empty($filters['min_amount_to'])) {
            $builder = $builder->where('min_amount <=', $filters['min_amount_to']);
        }
        
        return $builder->orderBy('min_amount', 'ASC')
                       ->paginate($perPage);
    }

    /**
     * Get summary statistics
     */
    public function getSummaryStats(): array
    {
        return [
            'total_rules' => $this->countAllResults(),
            'active_rules' => $this->where('status', 'Active')->countAllResults(),
            'inactive_rules' => $this->where('status', 'Inactive')->countAllResults(),
            'draft_rules' => $this->where('status', 'Draft')->countAllResults(),
        ];
    }
}
