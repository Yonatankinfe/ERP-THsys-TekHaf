<?php

namespace App\Modules\Payroll\Entities;

use CodeIgniter\Entity\Entity;

class Bank extends Entity
{
    public function __construct(?array $data = null)
    {
        parent::__construct($data);
        if (empty($this->created_at)) {
            $this->created_at = date('Y-m-d H:i:s');
        }
        $this->updated_at = date('Y-m-d H:i:s');
    }
    protected $attributes = [
        'id'         => null,
        'bank_name'  => null,
        'status'     => 'Active',
        'created_at' => null,
        'updated_at' => null,
        'deleted_at' => null,
    ];

    protected $casts = [
        'id'         => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => '?datetime',
    ];

    protected function setBankName(string $bankName): void
    {
        $this->attributes['bank_name'] = $bankName;
    }

    protected function setStatus(string $status): void
    {
        $this->attributes['status'] = $status;
    }
    protected $dates   = ['created_at', 'updated_at'];

 
}
