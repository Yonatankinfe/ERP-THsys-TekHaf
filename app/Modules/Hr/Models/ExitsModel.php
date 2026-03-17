<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class ExitsModel extends Model
{
    protected $table          = 'employee_exits';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $beforeInsert = ['generateHashId'];

    protected $allowedFields = [
        'hash_id',
        'employee_id',
        'exit_type',
        'requested_at',
        'last_working_date',
        'reason_text',
        'letter_file',
        'status',
        'approved_by',
        'approved_at',
        'approval_comment',
        'created_by',
        'updated_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected function generateHashId(array $data): array
    {
        if (! array_key_exists('data', $data) || ! is_array($data['data'])) {
            return $data;
        }

        $hashId = isset($data['data']['hash_id']) ? trim((string) $data['data']['hash_id']) : '';

        if ($hashId !== '') {
            return $data;
        }

        do {
            $hashId = bin2hex(random_bytes(16));
        } while ($this->where('hash_id', $hashId)->countAllResults() > 0);

        $data['data']['hash_id'] = $hashId;

        return $data;
    }

    public function findByHashId(string $hashId): ?array
    {
        $hashId = trim($hashId);

        if ($hashId === '') {
            return null;
        }

        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Exits list used by approvers/reviewers.
     *
     * - Always excludes draft exits, except when it's the current user's own exit.
     */
    public function getExitsForReview(?int $selfEmployeeId = null, bool $includeDrafts = false): array
    {
        $builder = $this
            ->select("employee_exits.*, employees.supervisor_id as supervisor_id, CONCAT(COALESCE(users.first_name, ''), ' ', COALESCE(users.last_name, '')) AS employee_name")
            ->join('employees', 'employees.id = employee_exits.employee_id')
            ->join('users', 'users.id = employees.user_id', 'left');

        if ($includeDrafts) {
            // no filtering
        } elseif (! empty($selfEmployeeId)) {
            $builder = $builder
                ->groupStart()
                    ->where('employee_exits.status !=', 'draft')
                    ->orWhere('employee_exits.employee_id', $selfEmployeeId)
                ->groupEnd();
        } else {
            $builder = $builder->where('employee_exits.status !=', 'draft');
        }

        return $builder
            ->orderBy('employee_exits.requested_at', 'DESC')
            ->findAll();
    }

    public function getExitsForEmployee(int $employeeId): array
    {
        return $this->where('employee_id', $employeeId)
            ->orderBy('requested_at', 'DESC')
            ->findAll();
    }

    public function findExitForEmployee(int $exitId, int $employeeId): ?array
    {
        return $this->where('id', $exitId)
            ->where('employee_id', $employeeId)
            ->first();
    }
}
