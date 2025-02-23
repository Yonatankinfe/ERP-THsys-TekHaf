<?php

namespace App\Modules\Vehicles\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class Vehicle extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'Vehicles';

    /**
     * Returns the validation rules for all Vehicle meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
