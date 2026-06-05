<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class ExitClearancesModel extends Model
{
    protected $table          = 'employee_exit_clearances';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'employee_exit_id',
        'item_type',
        'label',
        'is_required',
        'priority',
        'status',
        'completed_by',
        'completed_at',
        'notes',
    ];

    protected $useTimestamps = false;

    public function getClearancesForExitOrdered(int $exitId): array
    {
        return $this->where('employee_exit_id', $exitId)
            ->orderBy('priority', 'ASC')
            ->orderBy('item_type', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function countPendingRequired(int $exitId): int
    {
        return (int) $this
            ->where('employee_exit_id', $exitId)
            ->where('is_required', 1)
            ->where('status', 'pending')
            ->countAllResults();
    }

    public function countForExit(int $exitId): int
    {
        return (int) $this->where('employee_exit_id', $exitId)->countAllResults();
    }

    public function hasBlockingPriorRequiredClearances(int $exitId, int $currentPriority): bool
    {
        return $this
            ->where('employee_exit_id', $exitId)
            ->where('is_required', 1)
            ->where('priority <', $currentPriority)
            ->whereNotIn('status', ['completed', 'waived'])
            ->countAllResults() > 0;
    }

    public function getBlockingPriorClearances(int $exitId, int $currentPriority): array
    {
        return $this
            ->where('employee_exit_id', $exitId)
            ->where('is_required', 1)
            ->where('priority <', $currentPriority)
            ->whereNotIn('status', ['completed', 'waived'])
            ->orderBy('priority', 'ASC')
            ->orderBy('item_type', 'ASC')
            ->findAll();
    }
}
