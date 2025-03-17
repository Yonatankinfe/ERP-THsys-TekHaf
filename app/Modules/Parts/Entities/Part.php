<?php

namespace App\Modules\Parts\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class Part extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'Parts';

    /**
     * Returns the validation rules for all Part meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
