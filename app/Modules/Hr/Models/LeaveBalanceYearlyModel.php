<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class LeaveBalanceYearlyModel extends Model
{
    protected $table          = 'leave_balance_yearly';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'leave_balance_id',
        'year',
        'balance',
        'note',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public $validationRules = [
       /* 'leave_balance_id' => [
            'rules' => 'required|numeric'
        ],
        'year' => [
            'rules' => 'required|numeric'
        ],
        'balance' => [
            'rules' => 'permit_empty|decimal'
        ] **/
    ];

    /**
     * Get yearly balance for a leave balance
     */
    public function getYearlyBalance($leaveBalanceId, $year)
    {
        return $this->where('leave_balance_id', $leaveBalanceId)
                    ->where('year', $year)
                    ->first();
    }

    /**
     * Get all yearly balances for a leave balance
     */
    public function getAllYearlyBalances($leaveBalanceId)
    {
        return $this->where('leave_balance_id', $leaveBalanceId)
                    ->orderBy('year', 'DESC')
                    ->findAll();
    }

   /**
     * Create a new yearly balance record
     */
    public function createYearlyBalance(int $leaveBalanceId, int $year, float $balance, ?string $note = null): bool
    {
        return $this->insert([
            'leave_balance_id' => $leaveBalanceId,
            'year'             => $year,
            'balance'          => $balance,
            'note'             => $note,
        ]);
    }

    /**
     * Copy all yearly records from one leave_balance_id to another
     */
    public function copyYearlyBreakdown(int $fromLeaveBalanceId, int $toLeaveBalanceId): void
    {
        $records = $this->where('leave_balance_id', $fromLeaveBalanceId)->findAll();
        foreach ($records as $r) {
            $this->createYearlyBalance(
                $toLeaveBalanceId,
                $r->year,
                (float)$r->balance,
                $r->note ?? null
            );
        }
    }

    /**
     * Update yearly balance
     */
    public function updateYearlyBalance($leaveBalanceId, $year, $balance)
    {
        return $this->where('leave_balance_id', $leaveBalanceId)
                    ->where('year', $year)
                    ->set('balance', $balance)
                    ->update();
    }

    /**
     * Add or subtract balance (used when leave is taken)
     */
    public function adjustBalance($leaveBalanceId, $year, $amount)
    {
        $record = $this->getYearlyBalance($leaveBalanceId, $year);

        if (!$record) {
            return false;
        }

        $newBalance = $record->balance + $amount;

        return $this->update($record->id, [
            'balance' => $newBalance
        ]);
    }
}


