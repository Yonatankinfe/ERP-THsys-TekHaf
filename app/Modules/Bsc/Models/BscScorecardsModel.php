<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

class BscScorecardsModel extends Model
{
    protected $table          = 'bsc_scorecards';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'title', 'description', 'department_id', 'scope_year', 'status',
        'strategic_map', 'created_by', 'updated_by',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function findNewestFirst(): array
    {
        return $this->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll();
    }
}