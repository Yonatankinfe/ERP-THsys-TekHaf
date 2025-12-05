<?php

namespace App\Modules\Purchasing\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class Supplier extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'Supplier';

    /**
     * Returns the validation rules for all Page meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
