<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** A tire brand with optional life-limit overrides. */
class TireBrand extends Entity
{
    protected $casts = [
        'id'                     => 'integer',
        'hash_id'                => 'string',
        'category_id'            => 'integer',
        'truck_limit_km'         => '?integer',
        'total_life_km'          => '?integer',
        'effective_truck_limit_km' => '?integer',
        'effective_total_life_km'  => '?integer',
        'is_active'              => 'boolean',
        'created_by'             => '?integer',
        'updated_by'             => '?integer',
    ];
}
