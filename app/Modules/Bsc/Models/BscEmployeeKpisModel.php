<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

/**
 * BscEmployeeKpisModel
 *
 * Data access for employee KPI assignments cascaded from locked department KPIs.
 * Records the employee, WBS hierarchy, performance fields, assigned weights,
 * and maintains full traceability to the department and corporate scorecard.
 *
 * Standards:
 * - 7.3 Model: focused on data access, queries and CRUD
 * - 11.2 Timestamps: created_at, updated_at, deleted_at
 * - 11.3 Soft deletes enabled
 */
class BscEmployeeKpisModel extends Model
{
    protected $table            = 'bsc_employee_kpis';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields = [
        'version_id',
        'dept_version_id',
        'emp_version_id',
        'department_id',
        'parent_kpi_id',
        'department_kpi_id',
        'employee_id',
        'wbs_code',
        'level',
        'role',
        'system_module',
        'task_description',
        'month',
        'week',
        'working_days',
        'weight',
        'baseline_pct',
        'target_pct',
        'actual_pct',
        'progress_pct',
        'variance_pct',
        'notes',
        'status',
        'source_minutes',
        'reported_baseline_notes',
        'assigned_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Loads assignments for a specific department version (and optional employee version)
     * with joined employee code, job title, and user names.
     *
     * @param int      $deptVersionId
     * @param int|null $empVersionId
     * @return list<array<string, mixed>>
     */
    public function findForDeptVersion(int $deptVersionId, ?int $empVersionId = null): array
    {
        $builder = $this->db->table($this->table . ' ek')
            ->select(
                'ek.*, '
                . 'e.employee_code, e.job_title, e.department_id AS emp_department_id, '
                . 'u.first_name, u.last_name'
            )
            ->join('employees e', 'e.id = ek.employee_id', 'left')
            ->join('users u', 'u.id = e.user_id', 'left')
            ->where('ek.dept_version_id', $deptVersionId)
            ->where('ek.deleted_at', null);

        if ($empVersionId !== null && $empVersionId > 0) {
            $builder->where('ek.emp_version_id', $empVersionId);
        }

        return $builder
            ->orderBy('ek.department_kpi_id', 'ASC')
            ->orderBy('ek.wbs_code', 'ASC')
            ->orderBy('ek.id', 'ASC')
            ->get()
            ->getResultArray();
    }
}
