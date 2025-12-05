<?php

namespace App\Modules\RawMaterials\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class WarehouseLocation extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'WarehouseLocation';

    /**
     * Returns the validation rules for all Page meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
