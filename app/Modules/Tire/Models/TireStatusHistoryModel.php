<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use CodeIgniter\Model;

/** Append-only status history storage. */
class TireStatusHistoryModel extends Model
{
    protected $table         = 'tire_status_history';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'tire_id', 'old_status', 'new_status', 'reason', 'reference_type', 'reference_id', 'changed_by', 'changed_at',
    ];
}
