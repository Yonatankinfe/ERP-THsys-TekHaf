<?php

namespace App\Modules\Bsc\Entities;

use CodeIgniter\Entity\Entity;

class Perspective extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id'         => 'integer',
        'weight'     => 'float',
        'sort_order' => 'integer',
        'is_active'  => 'boolean',
    ];

    /**
     * Returns initials from the perspective name (max 2 chars).
     */
    public function initials(): string
    {
        $words = explode(' ', trim($this->name ?? ''));
        $init  = '';
        foreach ($words as $w) {
            if ($w === '') continue;
            $init .= strtoupper(mb_substr($w, 0, 1));
            if (mb_strlen($init) >= 2) break;
        }
        return $init ?: 'P';
    }
}