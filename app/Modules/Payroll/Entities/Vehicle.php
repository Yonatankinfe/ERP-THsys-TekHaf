<?php

namespace App\Modules\Payroll\Entities;

use CodeIgniter\Entity\Entity;

class Vehicle extends Entity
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
        'id'                => null,
        'hash_id'           => null,
        'plate_number'      => null,
        'vehicle_type'      => null,
        'model'             => null,
        'year_of_purchase'  => null,
        'purchase_cost'     => null,
        'status'            => 'Active',
        'created_at'        => null,
        'updated_at'        => null,
        'deleted_at'        => null,
    ];

    protected $casts = [
        'id'                => 'integer',
        'year_of_purchase'  => 'integer',
        'purchase_cost'     => 'float',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
        'deleted_at'        => '?datetime',
    ];


    protected function setPlateNumber(string $plateNumber): void
    {
        $this->attributes['plate_number'] = strtoupper(trim($plateNumber));
    }

    protected function setVehicleType(string $vehicleType): void
    {
        $this->attributes['vehicle_type'] = ucfirst(trim($vehicleType));
    }

    protected function setModel(?string $model): void
    {
        $this->attributes['model'] = $model ? trim($model) : null;
    }

    protected function setYearOfPurchase($year): void
    {
        $this->attributes['year_of_purchase'] = (int) $year;
    }

    protected function setPurchaseCost($cost): void
    {
        $this->attributes['purchase_cost'] = (float) $cost;
    }

    protected function setStatus(string $status): void
    {
        $this->attributes['status'] = $status;
    }


}
