<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

class BscEmployeeTaskPlanVersionsModel extends Model
{
    protected $table            = 'bsc_employee_task_plan_versions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'employee_kpi_id', 'employee_id', 'supervisor_id', 'version_major', 'version_minor',
        'status', 'created_by', 'submitted_by', 'submitted_at',
    ];
}
