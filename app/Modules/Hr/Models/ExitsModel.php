<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class ExitsModel extends Model
{
    protected $table          = 'employee_exits';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'hash_id',
        'employee_id',
        'exit_type',
        'requested_at',
        'last_working_date',
        'reason_text',
        'letter_file',
        'status',
        'approved_by',
        'approved_at',
        'approval_comment',
        'created_by',
        'updated_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
