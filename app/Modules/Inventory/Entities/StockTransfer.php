<?php

namespace App\Modules\Inventory\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class StockTransfer extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'StockTransfer';

    /**
     * Returns the validation rules for all Page meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
