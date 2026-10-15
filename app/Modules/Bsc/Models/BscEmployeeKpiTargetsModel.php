<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

/**
 * BscEmployeeKpiTargetsModel
 *
 * Data access for quarterly targets committed by employees on assigned KPIs.
 *
 * Standards:
 * - 7.3 Model: focused on data access and query construction
 * - 11.2 Timestamps: created_at, updated_at
 */
class BscEmployeeKpiTargetsModel extends Model
{
    protected $table            = 'bsc_employee_kpi_targets';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'employee_kpi_id',
        'period_id',
        'target',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Finds targets for a set of employee KPI assignment IDs.
     *
     * @param list<int> $employeeKpiIds
     * @return list<array<string, mixed>>
     */
    public function findForEmployeeKpis(array $employeeKpiIds): array
    {
        $employeeKpiIds = array_values(array_unique(array_filter(array_map('intval', $employeeKpiIds))));

        if ($employeeKpiIds === []) {
            return [];
        }

        return $this->whereIn('employee_kpi_id', $employeeKpiIds)
            ->orderBy('period_id', 'ASC')
            ->findAll();
    }
}
