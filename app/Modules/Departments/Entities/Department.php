<?php

namespace App\Modules\Departments\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class Department extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'Departments';

    /**
     * Returns the validation rules for all Department meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
