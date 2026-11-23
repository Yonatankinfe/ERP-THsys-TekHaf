<?php

declare(strict_types=1);

namespace App\Modules\Tire\Entities;

use CodeIgniter\Entity\Entity;

/** A driver tire request or request raised from a daily check. */
class TireRequest extends Entity
{
    protected $casts = [
        'id'                  => 'integer',
        'requested_by'        => '?integer',
        'requested_by_user_id'=> '?integer',
        'driver_employee_id'  => '?integer',
        'department_id'       => '?integer',
        'vehicle_id'          => 'integer',
        'trailer_id'          => '?integer',
        'position_id'         => '?integer',
        'tire_id'             => '?integer',
        'assignment_id'       => '?integer',
        'current_odometer'    => '?float',
        'service_location_id' => '?integer',
        'snapshot_installed_km' => '?float',
        'snapshot_segment_km' => '?float',
        'snapshot_total_km' => '?float',
        'snapshot_repair_cost' => '?float',
        'snapshot_truck_limit' => '?float',
        'snapshot_total_life_limit' => '?float',
        'snapshot_days_in_service' => '?integer',
        'inspected_by'        => '?integer',
        'inspected_pressure'  => '?float',
        'inspected_tread'     => '?float',
        'verified_by'         => '?integer',
        'approved_by'         => '?integer',
        'work_order_id'       => '?integer',
        'maintenance_request_id' => '?integer',
        'daily_check_id'      => '?integer',
        'daily_check_item_id' => '?integer',
    ];
}
