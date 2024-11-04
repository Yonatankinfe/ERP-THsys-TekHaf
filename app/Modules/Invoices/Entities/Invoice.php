<?php

namespace App\Modules\Invoices\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class Invoice extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'Invoices';

    /**
     * Returns the validation rules for all Page meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
