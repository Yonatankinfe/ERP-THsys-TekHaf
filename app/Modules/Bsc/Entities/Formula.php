<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Entities;

use CodeIgniter\Entity\Entity;

class Formula extends Entity
{
    protected $casts = [
        'id'         => 'integer',
        'sort_order' => 'integer',
        'is_active'  => 'boolean',
    ];

    /** Unique variable placeholders in the expression, e.g. ['actual', 'target']. */
    public function variables(): array
    {
        preg_match_all('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', (string) $this->expression, $m);

        return array_values(array_unique($m[1] ?? []));
    }
}