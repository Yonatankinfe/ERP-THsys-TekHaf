<?php

namespace App\Modules\FinancialDocuments\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class FinancialDocument extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'FinancialDocuments';

    /**
     * Returns the validation rules for all Page meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
