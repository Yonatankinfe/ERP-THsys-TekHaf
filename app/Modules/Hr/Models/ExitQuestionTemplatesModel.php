<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class ExitQuestionTemplatesModel extends Model
{
    protected $table          = 'employee_exit_question_templates';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'question_text',
        'question_type',
        'options',
        'is_required',
        'is_active',
        'priority',
    ];

    protected $useTimestamps = false;
}
