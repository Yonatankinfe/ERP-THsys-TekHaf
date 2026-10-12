<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

/**
 * BscDepartmentVersionsModel
 *
 * Manages the versioning and lifecycle of department KPI cascades.
 * Each department has its own version lineage (v1.0, v2.0, ...) under a corporate scorecard.
 * When published, a department version locks so its measurements and targets become immutable.
 */
class BscDepartmentVersionsModel extends Model
{
    protected $table          = 'bsc_department_versions';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'hash_id', 'bsc_version_id', 'department_id', 'label', 'status',
        'change_reason', 'parent_dept_version_id', 'lineage_root_id',
        'created_by', 'published_at',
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
     * Finds the latest department version for a department under a scorecard version.
     */
    public function findLatestForDepartment(int $bscVersionId, int $departmentId): ?array
    {
        return $this->where('bsc_version_id', $bscVersionId)
            ->where('department_id', $departmentId)
            ->orderBy('id', 'DESC')
            ->first();
    }

    /**
     * Latest version per department for one scorecard, keyed by department_id.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findLatestByScorecard(int $bscVersionId): array
    {
        $rows = $this->where('bsc_version_id', $bscVersionId)
            ->orderBy('id', 'DESC')
            ->findAll();

        $latest = [];

        foreach ($rows as $row) {
            $departmentId = (int) ($row['department_id'] ?? 0);

            if ($departmentId > 0 && ! isset($latest[$departmentId])) {
                $latest[$departmentId] = $row;
            }
        }

        return $latest;
    }

    /**
     * Gets all versions for a department under a scorecard version (newest first).
     */
    public function findHistory(int $bscVersionId, int $departmentId): array
    {
        return $this->where('bsc_version_id', $bscVersionId)
            ->where('department_id', $departmentId)
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * Computes the next version label (e.g. v1.0, v2.0, v3.0).
     */
    public function getNextLabel(int $bscVersionId, int $departmentId): string
    {
        $count = $this->where('bsc_version_id', $bscVersionId)
            ->where('department_id', $departmentId)
            ->countAllResults();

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
