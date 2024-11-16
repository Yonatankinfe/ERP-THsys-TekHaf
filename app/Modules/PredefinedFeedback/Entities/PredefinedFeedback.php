<?php

namespace App\Modules\PredefinedFeedback\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class PredefinedFeedback extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'PredefinedFeedback';

    /**
     * Returns the validation rules for all Page meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
