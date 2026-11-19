<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** One measured tire position inside a daily check. */
class TireDailyCheckItem extends Entity
{
    protected $casts = [
        'id'                     => 'integer',
        'daily_check_id'         => 'integer',
        'position_id'            => 'integer',
        'tire_id'                => '?integer',
        'assignment_id'          => '?integer',
        'pressure_bar'           => '?float',
        'tread_depth_mm'         => '?float',
        'crack_flag'             => 'boolean',
        'wire_exposed_flag'      => 'boolean',
        'puncture_flag'          => 'boolean',
        'bulge_flag'             => 'boolean',
        'uneven_wear_flag'       => 'boolean',
        'is_missing'             => 'boolean',
        'policy_pressure_used'   => '?float',
        'policy_low_pressure_used' => '?float',
        'policy_min_tread_used'  => '?float',
        'request_needed'         => 'boolean',
        'tire_request_id'        => '?integer',
    ];
}
