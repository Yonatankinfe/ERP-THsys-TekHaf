<?php

namespace App\Modules\SalesRepresentatives\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class SalesRepresentative extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'SalesRepresentatives';

    /**
     * Returns the validation rules for all Page meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
