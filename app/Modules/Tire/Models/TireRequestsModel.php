<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TireRequest;
use CodeIgniter\Model;

/** Data access for tire replacement / inspection requests. */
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
        'vehicle_id',
        'position_id',
        'tire_id',
        'request_type',
        'priority',
        'current_odometer',
        'reason',
        'flag_status',
        'status',
        'daily_check_id',
        'daily_check_item_id',
    ];
}
