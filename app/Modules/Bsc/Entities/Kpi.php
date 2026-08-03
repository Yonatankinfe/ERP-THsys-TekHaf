<?php

namespace App\Modules\Bsc\Entities;

use CodeIgniter\Entity\Entity;

class Kpi extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'objective_id' => 'integer',
        'weight'       => 'float',
        'sort_order'   => 'integer',
        'is_active'    => 'boolean',
    ];
}