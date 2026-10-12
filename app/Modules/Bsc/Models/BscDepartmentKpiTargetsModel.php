<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

/**
 * Quarterly promises the department sets for its own KPIs.
 *
 * Separate from bsc_kpi_targets because the corporate table is keyed without a
 * department: two departments accountable for the same KPI would otherwise
 * overwrite each other's numbers.
 */
class BscDepartmentKpiTargetsModel extends Model
{
    protected $table         = 'bsc_department_kpi_targets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'department_kpi_id', 'period_id', 'target',
        'is_revised', 'revised_reason', 'approved_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * @param  list<int> $departmentKpiIds
     * @return list<array<string, mixed>>
     */
    public function findForKpis(array $departmentKpiIds): array
    {
        return $departmentKpiIds === []
            ? []
            : $this->whereIn('department_kpi_id', $departmentKpiIds)->findAll();
    }
}