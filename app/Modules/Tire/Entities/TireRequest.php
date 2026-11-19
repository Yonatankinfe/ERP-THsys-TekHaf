<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** A tire replacement / inspection request raised from a daily check. */
class TireRequest extends Entity
{
    protected $casts = [
        'id'                  => 'integer',
        'requested_by'        => '?integer',
        'vehicle_id'          => 'integer',
        'position_id'         => '?integer',
        'tire_id'             => '?integer',
        'current_odometer'    => '?float',
        'daily_check_id'      => '?integer',
        'daily_check_item_id' => '?integer',
    ];
}
