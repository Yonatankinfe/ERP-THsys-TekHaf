<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class ExitClearanceTemplatesModel extends Model
{
    protected $table          = 'employee_exit_clearance_templates';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'item_type',
        'label',
        'is_required',
        'priority',
        'is_active',
    ];

    protected $useTimestamps = false;
}
