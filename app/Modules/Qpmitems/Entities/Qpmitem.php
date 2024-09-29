<?php

namespace App\Modules\Qpmitems\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class Qpmitem extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'Qpmitems';

    /**
     * Returns the validation rules for all Qpmitem meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
