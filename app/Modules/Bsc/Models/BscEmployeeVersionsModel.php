<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

/**
 * BscEmployeeVersionsModel
 *
 * Manages the versioning and lifecycle of employee KPI assignments.
 * Maintains an auditable lineage of employee versions (v1.0, v2.0, ...).
 * When published, an employee version locks so assignments become immutable.
 * Only if changes are made can a new version be created.
 */
class BscEmployeeVersionsModel extends Model
{
    protected $table          = 'bsc_employee_versions';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'hash_id',
        'bsc_version_id',
        'dept_version_id',
        'department_id',
        'label',
        'status',
        'change_reason',
        'parent_emp_version_id',
        'lineage_root_id',
        'created_by',
        'published_at',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $beforeInsert = ['assignHashId'];

    /**
     * Resolves public 20-character hex hash_id to the stored record.
     */
    public function findByHashId(string $hashId): ?array
    {
        if (preg_match('/^[a-f0-9]{20}$/', $hashId) !== 1) {
            return null;
        }

        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Finds the latest employee version for a department version.
     */
    public function findLatestForDeptVersion(int $deptVersionId): ?array
    {
        return $this->where('dept_version_id', $deptVersionId)
            ->orderBy('id', 'DESC')
            ->first();
    }

    /**
     * Gets all versions for a department version (newest first).
     *
     * @return list<array<string, mixed>>
     */
    public function findHistory(int $deptVersionId): array
    {
        return $this->where('dept_version_id', $deptVersionId)
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * Computes the next version label (e.g. v1.0, v2.0, v3.0).
     */
    public function getNextLabel(int $deptVersionId): string
    {
        $count = $this->where('dept_version_id', $deptVersionId)->countAllResults();

        return sprintf('v%d.0', $count + 1);
    }

    /**
     * Assigns the public hash_id before insert.
     */
    protected function assignHashId(array $eventData): array
    {
        $row = $eventData['data'] ?? [];

        if (! is_array($row)) {
            return $eventData;
        }

        if (($row['hash_id'] ?? '') === '') {
            $eventData['data']['hash_id'] = bin2hex(random_bytes(10));
        }

        return $eventData;
    }
}
