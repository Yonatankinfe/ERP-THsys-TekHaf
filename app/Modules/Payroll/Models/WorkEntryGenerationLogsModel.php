<?php

namespace App\Modules\Payroll\Models;

use CodeIgniter\Model;

class WorkEntryGenerationLogsModel extends Model
{
    protected $table            = 'work_entry_generation_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'work_entry_batch_id',
        'employee_id',
        'reason',
        'status',
        'created_at',
        'updated_at',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
