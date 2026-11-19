<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TireDailyCheckItem;
use CodeIgniter\Model;

/** Data access for daily check position lines. */
class TireDailyCheckItemsModel extends Model
{
    protected $table          = 'tire_daily_check_items';
    protected $primaryKey     = 'id';
    protected $returnType     = TireDailyCheckItem::class;
    protected $useSoftDeletes = false;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $allowedFields  = [
        'daily_check_id',
        'asset_type',
        'position_id',
        'tire_id',
        'assignment_id',
        'serial_no',
        'pressure_bar',
        'tread_depth_mm',
        'crack_flag',
        'wire_exposed_flag',
        'puncture_flag',
        'bulge_flag',
        'uneven_wear_flag',
        'is_missing',
        'flag_status',
        'flag_reason',
        'policy_pressure_used',
        'policy_low_pressure_used',
        'policy_min_tread_used',
        'request_needed',
        'tire_request_id',
        'remarks',
    ];
}
