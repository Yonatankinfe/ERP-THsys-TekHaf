<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

class BscKpiTargetsModel extends Model
{
    protected $table         = 'bsc_kpi_targets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'version_id', 'kpi_id', 'period_id', 'target',
        'is_revised', 'revised_reason', 'approved_by',
    ];
    protected $useTimestamps = true;

    /** @param list<int> $versionIds */
    public function findForVersions(array $versionIds): array
    {
        return $versionIds === [] ? [] : $this->whereIn('version_id', $versionIds)->findAll();
    }
}