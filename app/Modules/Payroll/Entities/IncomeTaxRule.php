<?php

namespace App\Modules\Payroll\Entities;

use CodeIgniter\Entity\Entity;
use Bonfire\Core\Traits\HasMeta;

class IncomeTaxRule extends Entity
{
    use HasMeta;

    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'effective_date'];
    protected $casts   = [
        'id'              => 'integer',
        'hash_id'         => 'string',
        'min_amount'      => 'float',
        'max_amount'      => '?float',
        'tax_rate'        => 'float',
        'fixed_deduction' => 'float',
        'effective_date'  => 'datetime',
        'status'          => 'string',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    /**
     * Get the formatted minimum amount with currency
     */
    public function getFormattedMinAmount(): string
    {
        return number_format($this->min_amount, 2) . ' ETB';
    }

    /**
     * Get the formatted maximum amount with currency
     */
    public function getFormattedMaxAmount(): string
    {
        if ($this->max_amount === null) {
            return lang('IncomeTaxRules.noUpperLimit');
        }
        return number_format($this->max_amount, 2) . ' ETB';
    }

    /**
     * Get the formatted tax rate with percentage
     */
    public function getFormattedTaxRate(): string
    {
        return number_format($this->tax_rate, 2) . '%';
    }

    /**
     * Get the formatted fixed deduction with currency
     */
    public function getFormattedFixedDeduction(): string
    {
        return number_format($this->fixed_deduction, 2) . ' ETB';
    }

    /**
     * Get the income range as a formatted string
     */
    public function getIncomeRange(): string
    {
        $min = number_format($this->min_amount, 2);
        if ($this->max_amount === null) {
            return $min . '+ ETB';
        }
        $max = number_format($this->max_amount, 2);
        return $min . ' - ' . $max . ' ETB';
    }

    /**
     * Check if this rule is currently active
     */
    public function isActive(): bool
    {
        return $this->status === 'Active' && 
               $this->effective_date <= date('Y-m-d');
    }

    /**
     * Check if this rule is effective for a given date
     */
    public function isEffectiveOn(string $date): bool
    {
        return $this->effective_date <= $date;
    }

    /**
     * Calculate tax for a given income amount
     */
    public function calculateTax(float $income): float
    {
        // Check if income falls within this bracket
        if ($income < $this->min_amount) {
            return 0;
        }

        if ($this->max_amount !== null && $income > $this->max_amount) {
            // Income exceeds this bracket, calculate for the bracket portion only
            $taxableAmount = $this->max_amount - $this->min_amount;
        } else {
            // Income falls within this bracket
            $taxableAmount = $income - $this->min_amount;
        }

        $tax = ($taxableAmount * $this->tax_rate / 100) - $this->fixed_deduction;
        
        return max(0, $tax); // Ensure tax is not negative
    }

    /**
     * Get status badge class for UI
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'Active' => 'bg-success',
            'Inactive' => 'bg-secondary',
            'Draft' => 'bg-warning',
            'Pending' => 'bg-info',
            'Approved' => 'bg-success',
            'Rejected' => 'bg-danger',
            default => 'bg-secondary'
        };
    }

    /**
     * Get human readable status
     */
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'Active' => lang('IncomeTaxRules.active'),
            'Inactive' => lang('IncomeTaxRules.inactive'),
            'Draft' => lang('IncomeTaxRules.draft'),
            'Pending' => lang('IncomeTaxRules.pending'),
            'Approved' => lang('IncomeTaxRules.approved'),
            'Rejected' => lang('IncomeTaxRules.rejected'),
            default => $this->status
        };
    }
}
