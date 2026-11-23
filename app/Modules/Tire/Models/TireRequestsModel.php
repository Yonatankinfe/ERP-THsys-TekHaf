<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TireRequest;
use CodeIgniter\Model;

/** Data access for driver and daily-check tire requests. */
class TireRequestsModel extends Model
{
    protected $table          = 'tire_requests';
    protected $primaryKey     = 'id';
    protected $returnType     = TireRequest::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id',
        'request_number',
        'request_date',
        'requested_by',
        'requested_by_user_id',
        'driver_employee_id',
        'department_id',
        'vehicle_id',
        'trailer_id',
        'position_id',
        'tire_id',
        'assignment_id',
        'request_type',
        'priority',
        'current_odometer',
        'location',
        'service_location_id',
        'reported_symptoms',
        'problem_description',
        'photo_path',
        'snapshot_installed_date',
        'snapshot_installed_km',
        'snapshot_segment_km',
        'snapshot_total_km',
        'snapshot_days_in_service',
        'snapshot_repair_cost',
        'snapshot_brand',
        'snapshot_specification',
        'snapshot_brand_category',
        'snapshot_truck_limit',
        'snapshot_total_life_limit',
        'inspected_by',
        'inspected_at',
        'inspection_result',
        'inspection_notes',
        'inspected_pressure',
        'inspected_tread',
        'verified_by',
        'verified_at',
        'approved_by',
        'approved_at',
        'decision_reason',
        'selected_source',
        'work_order_id',
        'maintenance_request_id',
        'completed_at',
        'cancelled_at',
        'cancel_reason',
        'remarks',
        'created_by',
        'updated_by',
        'reason',
        'flag_status',
        'status',
        'daily_check_id',
        'daily_check_item_id',
    ];
}
