<?php

namespace App\Modules\JobSettings\Models;

use CodeIgniter\Model;

class GradeModel extends Model
{
    protected $table          = 'grades';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'hash_id',
        'code',
        'name',
        'description',
        'base_salary',
        'ceiling_salary',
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

        $data['data']['code'] = strtoupper($data['data']['code'] ?? '');

        return $data;
    }

    public function findByHash(string $hashId): ?object
    {
        return $this->where('hash_id', $hashId)->first();
    }

    public function withLevelCounts(): array
    {
        return $this->select('grades.*, COUNT(levels.id) as level_count')
            ->join('levels', 'levels.grade_id = grades.id AND levels.deleted_at IS NULL', 'left')
            ->groupBy('grades.id')
            ->orderBy('code', 'ASC')
            ->findAll();
    }
}

