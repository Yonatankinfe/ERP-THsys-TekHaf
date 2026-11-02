<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** A branch approved for tire service operations. */
class TireServiceLocation extends Entity
{
    protected $casts = [
        'id'                     => 'integer',
        'hash_id'                => 'string',
        'is_tire_service_point'  => 'boolean',
        'is_active'              => 'boolean',
        'created_by'             => '?integer',
        'updated_by'             => '?integer',
    ];
}
