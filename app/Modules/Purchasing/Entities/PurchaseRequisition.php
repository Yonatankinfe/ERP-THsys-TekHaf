<?php

namespace App\Modules\Purchasing\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class PurchaseRequisition extends Entity
{
    use HasMeta;
    
    protected string $configClass = 'PurchaseRequisitions';

    /**
     * Returns the validation rules for all Page meta fields, if any.
     */
    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }
}
