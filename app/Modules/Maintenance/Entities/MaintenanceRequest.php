<?php

namespace App\Modules\Maintenance\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class MaintenanceRequest extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'MaintenanceRequest';

    /**
     * Returns the validation rules for all Page meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
