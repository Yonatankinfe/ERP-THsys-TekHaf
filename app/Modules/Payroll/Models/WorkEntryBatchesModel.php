<?php

namespace App\Modules\Payroll\Models;

use CodeIgniter\Model;

class WorkEntryBatchesModel extends Model
{
    protected $table          = 'work_entry_batches';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'hash_id',
        'start_date',
        'end_date',
        'department_id',
        'generated_by',
        'generated_at',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    public function getRecentBatches(int $limit = 50): array
    {
        return $this->orderBy('id', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function hasOverlappingBatch(string $startDate, string $endDate, ?int $departmentId = null): bool
    {
        $builder = $this->builder();

        $builder->where('start_date <=', $endDate)
            ->where('end_date >=', $startDate);

        if ($departmentId !== null) {
            $builder->where('department_id', $departmentId);
        }

        return ((int) $builder->countAllResults()) > 0;
    }

    public function getOverlappingBatches(string $startDate, string $endDate, ?int $departmentId = null): array
    {
        $builder = $this->builder();

        $builder->where('start_date <=', $endDate)
            ->where('end_date >=', $startDate);

        if ($departmentId !== null) {
            $builder->where('department_id', $departmentId);
        }

        return $builder->orderBy('id', 'DESC')->get()->getResultObject();
    }
}
