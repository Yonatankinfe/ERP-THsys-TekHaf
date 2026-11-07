<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** Append-only lifecycle history for one serialized tire. */
class TireStatusHistory extends Entity
{
    protected $casts = [
        'id'         => 'integer',
        'tire_id'    => 'integer',
        'reference_id' => '?integer',
        'changed_by' => '?integer',
    ];
}
