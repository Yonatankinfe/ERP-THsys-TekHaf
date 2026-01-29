<?php

namespace App\Modules\Company\Models;

use CodeIgniter\Model;

class PositionsModel extends Model
{
    protected $table          = 'positions';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'hash_id', 'title', 'description', 'is_active', 'created_by'
    ];

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'title' => 'required|string|min_length[2]|max_length[255]',
        'description' => 'permit_empty|string|max_length[1000]'
    ];

    protected $validationMessages = [
        'title' => [
            'required' => 'Position title is required',
            'min_length' => 'Position title must be at least 2 characters long'
        ]
    ];

    protected $beforeInsert = ['generateHashId'];

    protected function generateHashId(array $data)
    {
        if (!isset($data['data']['hash_id'])) {
            $data['data']['hash_id'] = bin2hex(random_bytes(9));
        }
        return $data;
    }

    public function getActivePositions()
    {
        return $this->where('is_active', 1)->orderBy('title', 'ASC')->findAll();
    }

    public function getByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }
}