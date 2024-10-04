<?php

namespace App\Modules\Qpmmetrics\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class Qpmmetric extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'Qpmmetrics';

    /**
     * Returns the validation rules for all Qpmmetric meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
