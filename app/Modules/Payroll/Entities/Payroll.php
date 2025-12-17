<?php

namespace App\Modules\Payroll\Entities;

use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class Payroll extends Entity
{
    use HasMeta;

    protected string $configClass = 'Payroll';

    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }

    protected function setTitle(string $title): void
    {
        $this->attributes['title'] = $title;
    }

    protected function setContent(string $content): void
    {
        $this->attributes['content'] = $content;
    }
}
