<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** One driver daily tire check header. */
class TireDailyCheck extends Entity
{
    protected $casts = [
        'id'                 => 'integer',
        'vehicle_id'         => 'integer',
        'trailer_id'         => '?integer',
        'driver_employee_id' => '?integer',
        'driver_user_id'     => '?integer',
        'odometer'           => '?float',
        'positions_checked'  => 'integer',
        'flagged_count'      => 'integer',
        'safety_fail_count'  => 'integer',
        'request_created'    => 'boolean',
        'override_duplicate' => 'boolean',
        'created_by'         => '?integer',
        'updated_by'         => '?integer',
    ];
}
