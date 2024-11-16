<?php

namespace App\Modules\StatusTracker\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class StatusTracker extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'StatusTracker';

    /**
     * Returns the validation rules for all StatusTracker meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
