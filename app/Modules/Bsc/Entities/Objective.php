<?php

namespace App\Modules\Bsc\Entities;

use CodeIgniter\Entity\Entity;

class Objective extends Entity
{
    protected $dates = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'id'             => 'integer',
        'perspective_id' => 'integer',
        'weight'         => 'float',
        'sort_order'     => 'integer',
        'is_active'      => 'boolean',
    ];
}