<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class ExitClearancesModel extends Model
{
    protected $table          = 'employee_exit_clearances';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'employee_exit_id',
        'item_type',
        'label',
        'is_required',
        'priority',
        'status',
        'completed_by',
        'completed_at',
        'notes',
    ];

    protected $useTimestamps = false;
}
