<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

class BscEmployeeTaskBreakdownsModel extends Model
{
    protected $table            = 'bsc_employee_task_breakdowns';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    protected $allowedFields = [
        'employee_kpi_id', 'employee_id', 'plan_version_id', 'parent_id', 'sort_order',
        'task_key', 'title', 'description', 'reason',
        'planned_start', 'planned_end', 'task_type', 'schedule_details', 'estimated_hours', 'actual_hours',
        'progress_pct', 'status',
    ];
}
