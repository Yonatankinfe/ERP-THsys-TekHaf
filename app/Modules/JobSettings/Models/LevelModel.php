<?php

namespace App\Modules\JobSettings\Models;

use CodeIgniter\Model;

class LevelModel extends Model
{
    protected $table          = 'levels';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'hash_id',
        'grade_id',
        'level_number',
        'salary',
        'description',
        'created_by',
        'updated_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $beforeInsert = ['ensureHash'];

    protected function ensureHash(array $data)
    {
        if (! isset($data['data']['hash_id']) || empty($data['data']['hash_id'])) {
            $data['data']['hash_id'] = bin2hex(random_bytes(10));
        }

        return $data;
    }

    public function findByHash(string $hashId): ?object
    {
        return $this->where('hash_id', $hashId)->first();
    }

    public function withGrades(): array
    {
        return $this->select('levels.*, grades.hash_id as grade_hash_id, grades.code as grade_code, grades.name as grade_name, grades.base_salary as grade_base_salary, grades.ceiling_salary as grade_ceiling_salary')
            ->join('grades', 'grades.id = levels.grade_id', 'left')
            ->orderBy('grades.code', 'ASC')
            ->orderBy('levels.level_number', 'ASC')
            ->findAll();
    }
}

