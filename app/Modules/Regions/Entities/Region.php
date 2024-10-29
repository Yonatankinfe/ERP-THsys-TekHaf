<?php

namespace App\Modules\Regions\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class Region extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'Regions';

    /**
     * Returns the validation rules for all Region meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
