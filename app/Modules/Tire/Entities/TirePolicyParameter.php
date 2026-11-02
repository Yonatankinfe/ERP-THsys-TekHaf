<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** A configurable Tire Management System policy value. */
class TirePolicyParameter extends Entity
{
    protected $casts = [
        'id'         => 'integer',
        'hash_id'    => 'string',
        'unit_id'    => '?integer',
        'is_active'  => 'boolean',
        'created_by' => '?integer',
        'updated_by' => '?integer',
    ];
}
