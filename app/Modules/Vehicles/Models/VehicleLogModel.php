<?php

namespace App\Modules\Vehicles\Models;

use CodeIgniter\Model;

class VehicleLogModel extends Model
{
    protected $table = 'vehicle_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['vehicle_id', 'log_type', 'log_time', 'notes'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}