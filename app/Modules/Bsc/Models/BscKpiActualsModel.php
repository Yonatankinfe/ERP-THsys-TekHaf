<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

class BscKpiActualsModel extends Model
{
    protected $table          = 'bsc_kpi_actuals';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'kpi_id', 'period_id', 'actual', 'source',
        'evidence_file', 'status', 'entered_by',
    ];
    protected $useTimestamps = true;
    protected $deletedField  = 'deleted_at';

    /** @param list<int> $kpiIds */
    public function findForKpis(array $kpiIds): array
    {
        return $kpiIds === [] ? [] : $this->whereIn('kpi_id', $kpiIds)->findAll();
    }
}