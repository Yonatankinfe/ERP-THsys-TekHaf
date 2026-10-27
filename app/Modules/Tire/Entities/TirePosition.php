<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** A configured tire position for a truck, trailer, or spare. */
class TirePosition extends Entity
{
    protected $casts = [
        'id'         => 'integer',
        'hash_id'    => 'string',
        'is_active'  => 'boolean',
        'created_by' => '?integer',
        'updated_by' => '?integer',
    ];
}
