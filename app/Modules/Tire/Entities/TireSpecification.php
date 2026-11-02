<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** Technical specification for a tire model, not an individual serialized tire. */
class TireSpecification extends Entity
{
    protected $casts = [
        'id'                         => 'integer',
        'hash_id'                    => 'string',
        'brand_id'                   => 'integer',
        'item_id'                    => '?integer',
        'ply_rating'                 => 'integer',
        'standard_pressure'          => '?float',
        'effective_standard_pressure' => '?float',
        'expected_distance_km'       => 'float',
        'minimum_truck_tread_mm'     => '?float',
        'minimum_trailer_tread_mm'   => '?float',
        'effective_minimum_truck_tread_mm'   => '?float',
        'effective_minimum_trailer_tread_mm' => '?float',
        'is_active'                  => 'boolean',
        'brand_is_active'            => 'boolean',
        'created_by'                 => '?integer',
        'updated_by'                 => '?integer',
    ];
}
