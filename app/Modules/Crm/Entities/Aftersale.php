<?php

namespace App\Modules\Crm\Entities;

use App\Modules\Crm\Models\AftersalesModel;
use Bonfire\Core\Traits\HasMeta;
use CodeIgniter\Entity\Entity;

class Aftersale extends Entity
{
    use HasMeta;

    protected string $configClass = 'Aftersales';

    public function validationRules(?string $prefix = null): array
    {
        return $this->metaValidationRules($prefix);
    }

    protected function setTitle(string $title): void
    {
        $this->attributes['title'] = $title;
        // (no more slug handling here)
    }

    protected function setContent(string $content): void
    {
        $this->attributes['content'] = $content;
        // excerpt logic as before…
    }

    // Remove setSlug() and generateSlug()
    // Remove slug logic from fill()
}
