<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Entities;

use CodeIgniter\Entity\Entity;

class Unit extends Entity
{
    protected $casts = [
        'id'         => 'integer',
        'sort_order' => 'integer',
        'is_active'  => 'boolean',
    ];

    /** e.g. "Birr (ETB)" — used in select options. */
    public function label(): string
    {
        return trim(ucfirst((string) $this->name) . ' (' . $this->symbol . ')');
    }
}