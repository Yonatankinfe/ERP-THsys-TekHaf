<?php

namespace App\Modules\Payroll\Entities;

use CodeIgniter\Entity\Entity;

class BenefitType extends Entity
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
        'id'                => null,
        'benefit_id'        => null,
        'hash_id'           => null,
        'name'              => null,
        'is_taxable'        => true,
        'calculation_method' => 'Fixed',
        'percentage_rate'   => null,
        'percentage_base'   => null,
        'default_amount'    => null,
        'status'            => 'Active',
        'created_at'        => null,
        'updated_at'        => null,
        'deleted_at'        => null,
    ];

    protected $casts = [
        'id'                => 'integer',
        'benefit_id'        => '?integer',
        'is_taxable'        => 'boolean',
        'percentage_rate'   => '?float',
        'default_amount'    => '?float',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
        'deleted_at'        => '?datetime',
    ];

    protected function setName(string $name): void
    {
        $this->attributes['name'] = trim($name);
    }

    protected function setIsTaxable($isTaxable): void
    {
        // Handle various input formats
        if (is_string($isTaxable)) {
            $isTaxable = strtolower(trim($isTaxable));
            if (in_array($isTaxable, ['1', 'true', 'yes', 'on'])) {
                $this->attributes['is_taxable'] = true;
            } else {
                $this->attributes['is_taxable'] = false;
            }
        } else {
            $this->attributes['is_taxable'] = (bool) $isTaxable;
        }
    }

    protected function setCalculationMethod(string $method): void
    {
        $allowedMethods = ['Fixed', 'Percentage', 'Formula'];
        $method = ucfirst(strtolower(trim($method)));
        
        if (in_array($method, $allowedMethods)) {
            $this->attributes['calculation_method'] = $method;
        } else {
            $this->attributes['calculation_method'] = 'Fixed';
        }
    }

    protected function setPercentageRate($rate): void
    {
        if ($rate !== null && $rate !== '') {
            $rate = (float) $rate;
            if ($rate >= 0 && $rate <= 100) {
                $this->attributes['percentage_rate'] = $rate;
            } else {
                $this->attributes['percentage_rate'] = null;
            }
        } else {
            $this->attributes['percentage_rate'] = null;
        }
    }

    protected function setPercentageBase(?string $base): void
    {
        $this->attributes['percentage_base'] = $base ? trim($base) : null;
    }

    protected function setDefaultAmount($amount): void
    {
        if ($amount !== null && $amount !== '') {
            $amount = (float) $amount;
            $this->attributes['default_amount'] = $amount >= 0 ? $amount : null;
        } else {
            $this->attributes['default_amount'] = null;
        }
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
     * Get formatted percentage rate for display
     *
     * @return string
     */
    public function getFormattedPercentageRate(): string
    {
        if ($this->percentage_rate !== null) {
            return number_format($this->percentage_rate, 2) . '%';
        }
        return 'N/A';
    }

    /**
     * Get formatted default amount for display
     *
     * @return string
     */
    public function getFormattedDefaultAmount(): string
    {
        if ($this->default_amount !== null) {
            return number_format($this->default_amount, 2);
        }
        return 'N/A';
    }

    /**
     * Get taxable status as text
     *
     * @return string
     */
    public function getTaxableStatusText(): string
    {
        return $this->is_taxable ? 'Yes' : 'No';
    }

    /**
     * Check if this benefit type uses percentage calculation
     *
     * @return bool
     */
    public function isPercentageBased(): bool
    {
        return $this->calculation_method === 'Percentage';
    }

    /**
     * Check if this benefit type uses fixed amount calculation
     *
     * @return bool
     */
    public function isFixedAmount(): bool
    {
        return $this->calculation_method === 'Fixed';
    }

    /**
     * Check if this benefit type uses formula calculation
     *
     * @return bool
     */
    public function isFormulaBased(): bool
    {
        return $this->calculation_method === 'Formula';
    }

    /**
     * Check if this benefit type is active
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === 'Active';
    }
}
