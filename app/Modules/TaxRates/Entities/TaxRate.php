<?php

namespace App\Modules\TaxRates\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class TaxRate extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'TaxRates';

    /**
     * Returns the validation rules for all Page meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
