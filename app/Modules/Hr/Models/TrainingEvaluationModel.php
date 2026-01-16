<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class TrainingEvaluationModel extends Model
{
    protected $table          = 'training_evaluations';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'hash_id',
        'training_id',
        'employee_id',
        'evaluation_level',
        'question',
        'answer'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        //'training_id'       => 'required|is_natural_no_zero',
       // 'employee_user_id'  => 'required|is_natural_no_zero',
        //'evaluation_level'  => 'required|in_list[level_1,level_2,level_3,level_4,level_5]',
       // 'question'          => 'required|min_length[5]',
       // 'answer'            => 'required|min_length[2]'
    ];

    /**
     * get all evaluations for a specific training and employee
     * @param int $trainingId
     * @param int $employeeId
     */
    public function getTrainingEmployeeEvaluations(int $trainingId, int $employeeId)
    {
        return $this->where('training_id', $trainingId)
                    ->where('employee_id', $employeeId)
                    ->findAll();
    }

    /**
     * get all evaluations for a specific training
     * @param int $trainingId
     */
    public function getTrainingEvaluationsByTrainingId($trainingId){
        return $this->where('training_id', $trainingId)
                    ->findAll();
    }

    // Save multiple evaluations at once
    public function saveBulk(array $evaluations): bool
    {
        if (empty($evaluations)) return true;

        return $this->insertBatch($evaluations);
    }
}