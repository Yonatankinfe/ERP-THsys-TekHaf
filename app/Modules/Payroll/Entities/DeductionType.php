<?php

namespace App\Modules\Payroll\Entities;

use CodeIgniter\Entity\Entity;

class DeductionType extends Entity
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
        'hash_id'           => null,
        'name'              => null,
        'calculation_method' => 'Fixed',
        'rate'              => null,
        'fixed_amount'      => null,
        'status'            => 'Active',
        'created_at'        => null,
        'updated_at'        => null,
        'deleted_at'        => null,
    ];

    protected $casts = [
        'id'            => 'integer',
        'rate'          => '?float',
        'fixed_amount'  => '?float',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
        'deleted_at'    => '?datetime',
    ];

    protected function setName(string $name): void
    {
        $this->attributes['name'] = trim($name);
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

    protected function setRate($rate): void
    {
        if ($rate !== null && $rate !== '') {
            $rate = (float) $rate;
            if ($rate >= 0 && $rate <= 100) {
                $this->attributes['rate'] = $rate;
            } else {
                $this->attributes['rate'] = null;
            }
        } else {
            $this->attributes['rate'] = null;
        }
    }

    protected function setFixedAmount($amount): void
    {
        if ($amount !== null && $amount !== '') {
            $amount = (float) $amount;
            $this->attributes['fixed_amount'] = $amount >= 0 ? $amount : null;
        } else {
            $this->attributes['fixed_amount'] = null;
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
    public function getFormattedRate(): string
    {
        if ($this->rate !== null) {
            return number_format($this->rate, 2) . '%';
        }
        return 'N/A';
    }

    /**
     * Get formatted fixed amount for display
     *
     * @return string
     */
    public function getFormattedFixedAmount(): string
    {
        if ($this->fixed_amount !== null) {
            return number_format($this->fixed_amount, 2);
        }
        return 'N/A';
    }

    /**
     * Check if this deduction type uses percentage calculation
     *
     * @return bool
     */
    public function isPercentageBased(): bool
    {
        return $this->calculation_method === 'Percentage';
    }

    /**
     * Check if this deduction type uses fixed amount calculation
     *
     * @return bool
     */
    public function isFixedAmount(): bool
    {
        return $this->calculation_method === 'Fixed';
    }

    /**
     * Check if this deduction type uses formula calculation
     *
     * @return bool
     */
    public function isFormulaBased(): bool
    {
        return $this->calculation_method === 'Formula';
    }

    /**
     * Check if this deduction type is active
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === 'Active';
    }
}
