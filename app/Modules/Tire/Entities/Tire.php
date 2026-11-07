<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** One serialized, physical tire. */
class Tire extends Entity
{
    protected $casts = [
        'id'                    => 'integer',
        'item_id'               => 'integer',
        'tire_type_id'          => 'integer',
        'tire_brand_id'         => 'integer',
        'supplier_id'           => '?integer',
        'warehouse_location_id' => '?integer',
        'purchase_cost'         => '?float',
        'initial_tread_depth'   => '?float',
        'latest_tread_depth'    => '?float',
        'latest_pressure_bar'   => '?float',
        'total_life_km'         => 'float',
        'long_storage_flag'     => 'boolean',
        'storage_days'          => '?integer',
        'is_active'             => 'boolean',
    ];
}
