<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class ExitInterviewsModel extends Model
{
    protected $table          = 'employee_exit_interviews';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'employee_exit_id',
        'conducted_by',
        'conducted_at',
        'reason_for_leaving',
        'feedback',
        'issues_faced',
        'suggestions',
        'satisfaction_rating',
        'attachment_path',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
