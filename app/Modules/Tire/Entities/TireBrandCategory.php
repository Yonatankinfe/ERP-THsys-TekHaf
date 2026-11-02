<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** Configurable category and its policy-derived default tire life. */
class TireBrandCategory extends Entity
{
    protected $casts = [
        'id'                     => 'integer',
        'hash_id'                => 'string',
        'truck_limit_km'         => '?integer',
        'total_life_km'          => '?integer',
        'effective_truck_limit_km' => '?integer',
        'effective_total_life_km'  => '?integer',
        'is_active'              => 'boolean',
        'created_by'             => '?integer',
        'updated_by'             => '?integer',
    ];
}
