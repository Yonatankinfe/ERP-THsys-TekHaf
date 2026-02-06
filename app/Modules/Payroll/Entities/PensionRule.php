<?php

namespace App\Modules\Payroll\Entities;

use CodeIgniter\Entity\Entity;

class PensionRule extends Entity
{
    public function __construct(?array $data = null)
    {
        parent::__construct($data);
        if (empty($this->created_at)) {
            $this->created_at = date('Y-m-d H:i:s');
        }
        $this->updated_at = date('Y-m-d H:i:s');
    }

    protected $attributes = [
        'id'                        => null,
        'hash_id'                   => null,
        'rule_code'                 => null,
        'rule_name'                 => null,
        'employee_contribution_rate' => null,
        'employer_contribution_rate' => null,
        'status'                    => 'Active',
        'created_at'                => null,
        'updated_at'                => null,
        'deleted_at'                => null,
    ];

    protected $casts = [
        'id'                        => 'integer',
        'employee_contribution_rate' => 'float',
        'employer_contribution_rate' => 'float',
        'created_at'                => 'datetime',
        'updated_at'                => 'datetime',
        'deleted_at'                => '?datetime',
    ];

    protected function setRuleCode(?string $ruleCode): void
    {
        $this->attributes['rule_code'] = $ruleCode ? strtoupper(trim($ruleCode)) : null;
    }

    protected function setRuleName(string $ruleName): void
    {
        $this->attributes['rule_name'] = trim($ruleName);
    }

    protected function setEmployeeContributionRate($rate): void
    {
        $this->attributes['employee_contribution_rate'] = (float) $rate;
    }

    protected function setEmployerContributionRate($rate): void
    {
        $this->attributes['employer_contribution_rate'] = (float) $rate;
    }

    protected function setStatus(string $status): void
    {
        $this->attributes['status'] = $status;
    }

    /**
     * Get total contribution rate (employee + employer)
     *
     * @return float
     */
    public function getTotalContributionRate(): float
    {
        return $this->employee_contribution_rate + $this->employer_contribution_rate;
    }

    /**
     * Generate rule code based on contribution rates
     * Format: PR + total percentage (e.g., PR18 for 7% employee + 11% employer = 18% total)
     *
     * @return void
     */
    public function generateRuleCode(): void
    {
        if (empty($this->rule_code) && !empty($this->employee_contribution_rate) && !empty($this->employer_contribution_rate)) {
            $totalRate = (int) round($this->getTotalContributionRate());
            $this->rule_code = 'PR' . $totalRate;
        }
    }

    /**
     * Get formatted employee contribution rate with percentage sign
     *
     * @return string
     */
    public function getFormattedEmployeeRate(): string
    {
        return number_format($this->employee_contribution_rate, 2) . '%';
    }

    /**
     * Get formatted employer contribution rate with percentage sign
     *
     * @return string
     */
    public function getFormattedEmployerRate(): string
    {
        return number_format($this->employer_contribution_rate, 2) . '%';
    }

    /**
     * Get formatted total contribution rate with percentage sign
     *
     * @return string
     */
    public function getFormattedTotalRate(): string
    {
        return number_format($this->getTotalContributionRate(), 2) . '%';
    }

    /**
     * Check if the pension rule is active
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === 'Active';
    }

    /**
     * Get status badge class for display
     *
     * @return string
     */
    public function getStatusBadgeClass(): string
    {
        return $this->status === 'Active' ? 'badge-success' : 'badge-secondary';
    }
}
