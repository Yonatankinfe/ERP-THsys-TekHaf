<?php

namespace App\Modules\Payroll\Entities;

use CodeIgniter\Entity\Entity;

class ProvidentFundPlan extends Entity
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
        'id'                      => null,
        'hash_id'                 => null,
        'plan_code'               => null,
        'plan_name'               => null,
        'employee_share_percent'  => null,
        'employer_share_percent'  => null,
        'status'                  => 'Active',
        'created_at'              => null,
        'updated_at'              => null,
        'deleted_at'              => null,
    ];

    protected $casts = [
        'id'                     => 'integer',
        'employee_share_percent' => 'float',
        'employer_share_percent' => 'float',
        'created_at'             => 'datetime',
        'updated_at'             => 'datetime',
        'deleted_at'             => '?datetime',
    ];

    protected function setPlanCode(string $planCode): void
    {
        $this->attributes['plan_code'] = strtoupper(trim($planCode));
    }

    protected function setPlanName(string $planName): void
    {
        $this->attributes['plan_name'] = trim($planName);
    }

    protected function setEmployeeSharePercent($percent): void
    {
        if ($percent !== null && $percent !== '') {
            $percent = (float) $percent;
            if ($percent >= 0 && $percent <= 100) {
                $this->attributes['employee_share_percent'] = $percent;
            } else {
                $this->attributes['employee_share_percent'] = 0;
            }
        } else {
            $this->attributes['employee_share_percent'] = 0;
        }
        
        $this->generatePlanCode();
    }

    protected function setEmployerSharePercent($percent): void
    {
        if ($percent !== null && $percent !== '') {
            $percent = (float) $percent;
            if ($percent >= 0 && $percent <= 100) {
                $this->attributes['employer_share_percent'] = $percent;
            } else {
                $this->attributes['employer_share_percent'] = 0;
            }
        } else {
            $this->attributes['employer_share_percent'] = 0;
        }
        
        // Auto-generate plan_code when percentage changes
        $this->generatePlanCode();
    }
    protected function setStatus(string $status): void
    {
        $allowedStatuses = ['Active', 'Inactive'];
        $status = ucfirst(strtolower(trim($status)));
        
        if (in_array($status, $allowedStatuses)) {
            $this->attributes['status'] = $status;
        } else {
            $this->attributes['status'] = 'Active';
        }
    }
    /**
     * Auto-generate plan code based on total contribution percentage
     * Format: PF + total percentage (e.g., PF18 for 7% + 11% = 18%)
     *
     * @return void
     */
    protected function generatePlanCode(): void
    {
        $employeePercent = $this->attributes['employee_share_percent'] ?? 0;
        $employerPercent = $this->attributes['employer_share_percent'] ?? 0;
        $totalPercent = (int) round($employeePercent + $employerPercent);
        
        $this->attributes['plan_code'] = 'PF' . $totalPercent;
    }
    /**
     * Get formatted employee share percentage for display
     *
     * @return string
     */
    public function getFormattedEmployeeShare(): string
    {
        return number_format($this->employee_share_percent, 2) . '%';
    }

    /**
     * Get formatted employer share percentage for display
     *
     * @return string
     */
    public function getFormattedEmployerShare(): string
    {
        return number_format($this->employer_share_percent, 2) . '%';
    }

    /**
     * Get total contribution percentage
     *
     * @return float
     */
    public function getTotalContributionPercent(): float
    {
        return $this->employee_share_percent + $this->employer_share_percent;
    }

    /**
     * Get formatted total contribution percentage for display
     *
     * @return string
     */
    public function getFormattedTotalContribution(): string
    {
        return number_format($this->getTotalContributionPercent(), 2) . '%';
    }

    /**
     * Get plan display name (code - name)
     *
     * @return string
     */
    public function getDisplayName(): string
    {
        return $this->plan_code . ' - ' . $this->plan_name;
    }

    /**
     * Check if this plan is active
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === 'Active';
    }

    /**
     * Calculate employee contribution amount based on salary
     *
     * @param float $salary
     * @return float
     */
    public function calculateEmployeeContribution(float $salary): float
    {
        return ($salary * $this->employee_share_percent) / 100;
    }

    /**
     * Calculate employer contribution amount based on salary
     *
     * @param float $salary
     * @return float
     */
    public function calculateEmployerContribution(float $salary): float
    {
        return ($salary * $this->employer_share_percent) / 100;
    }

    /**
     * Calculate total contribution amount based on salary
     *
     * @param float $salary
     * @return float
     */
    public function calculateTotalContribution(float $salary): float
    {
        return $this->calculateEmployeeContribution($salary) + $this->calculateEmployerContribution($salary);
    }
}
