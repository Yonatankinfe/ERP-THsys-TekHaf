<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class ExitQuestionAnswersModel extends Model
{
    protected $table          = 'employee_exit_question_answers';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'employee_exit_id',
        'answer_text',
        'answered_by_user_id',
        'answered_at',
        'conducted_by_user_id',
        'conducted_at',
    ];

    protected $useTimestamps = false;

    public function getByExitId(int $exitId): ?array
    {
        return $this->where('employee_exit_id', $exitId)->first();
    }
}
