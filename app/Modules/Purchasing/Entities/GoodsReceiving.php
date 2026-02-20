<?php

namespace App\Modules\Purchasing\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class GoodsReceiving extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'GoodsReceiving';


protected $attributes = [
        'sub_total_amount' => 0.00,
        'tax_amount' => 0.00,
        'discount_amount' => 0.00,
        'total_amount' => 0.00,
        'grand_total_amount' => 0.00
    ];
    
    protected $casts = [
        'sub_total_amount' => 'float',
        'tax_amount' => 'float',
        'discount_amount' => 'float',
        'total_amount' => 'float',
        'grand_total_amount' => 'float'
    ];
    
    /**
     * Get formatted amounts
     */
    public function getFormattedSubTotal()
    {
        return number_format($this->sub_total_amount, 2);
    }
    
    public function getFormattedTaxAmount()
    {
        return number_format($this->tax_amount, 2);
    }
    
    public function getFormattedDiscountAmount()
    {
        return number_format($this->discount_amount, 2);
    }
    
    public function getFormattedTotalAmount()
    {
        return number_format($this->total_amount, 2);
    }
    
    public function getFormattedGrandTotal()
    {
        return number_format($this->grand_total_amount, 2);
    }
    
    /**
     * Calculate discount percentage if any
     */
    public function getDiscountPercentage()
    {
        if ($this->sub_total_amount > 0 && $this->discount_amount > 0) {
            $totalBeforeDiscount = $this->sub_total_amount + $this->tax_amount;
            return ($this->discount_amount / $totalBeforeDiscount) * 100;
        }
        return 0;
    }
    

    /**
     * Returns the validation rules for all Page meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
