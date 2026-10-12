<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

/**
 * The measurements a department maintains under the corporate KPIs it has been
 * allocated — the second level of the cascade written by "Set department KPI".
 */
class BscDepartmentKpisModel extends Model
{
    protected $table          = 'bsc_department_kpis';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'version_id', 'dept_version_id', 'department_id', 'parent_kpi_id', 'kpi_link_id',
        'name', 'description', 'unit_id', 'unit_label',
        'cascaded_weight', 'weight', 'polarity', 'frequency',
        'sort_order', 'is_active', 'status', 'created_by', 'updated_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Department KPIs of one scorecard version, optionally narrowed to the
     * departments the caller is allowed to write and/or a specific department version.
     *
     * @param  list<int> $departmentIds empty = every department
     * @param  int|null  $deptVersionId optional filter by department version
     * @return list<array<string, mixed>>
     */
    public function findForVersion(int $versionId, array $departmentIds = [], ?int $deptVersionId = null): array
    {
        $builder = $this->where('version_id', $versionId);

        if ($deptVersionId !== null && $deptVersionId > 0) {
            $builder->where('dept_version_id', $deptVersionId);
        }

        if ($departmentIds !== []) {
            $builder->whereIn('department_id', $departmentIds);
        }

        return $builder->orderBy('parent_kpi_id', 'ASC')
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    /**
     * Matches on the full natural key, ignoring the row being edited so
     * re-saving a KPI without renaming it is not reported as a duplicate.
     */
    public function findSibling(
        int $versionId,
        int $departmentId,
        int $parentKpiId,
        string $name,
        ?int $excludeId = null
    ): ?array {
        $builder = $this->where('version_id', $versionId)
            ->where('department_id', $departmentId)
            ->where('parent_kpi_id', $parentKpiId)
            ->where('name', $name);

        if ($excludeId !== null && $excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->first();
    }

    /** Σ weight of the department's KPIs under one corporate KPI. */
    public function sumWeightForParent(int $versionId, int $departmentId, int $parentKpiId, ?int $excludeId = null): float
    {
        $builder = $this->selectSum('weight')
            ->where('version_id', $versionId)
            ->where('department_id', $departmentId)
            ->where('parent_kpi_id', $parentKpiId)
            ->where('is_active', 1);

        if ($excludeId !== null && $excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }

        $row = $builder->first();

        return (float) ($row['weight'] ?? $row->total ?? 0);
    }

    public function getNextSortOrder(int $versionId, int $departmentId, int $parentKpiId): int
    {
        $max = $this->selectMax('sort_order')
            ->where('version_id', $versionId)
            ->where('department_id', $departmentId)
            ->where('parent_kpi_id', $parentKpiId)
            ->first();

        return ($max !== null && isset($max['sort_order'])) ? (int) $max['sort_order'] + 1 : 1;
    }
}