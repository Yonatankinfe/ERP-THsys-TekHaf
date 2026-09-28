<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use CodeIgniter\Model;

class BscKpiLinksModel extends Model
{
    protected $table         = 'bsc_kpi_links';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'version_id', 'parent_kpi_id', 'kpi_id', 'level',
        'department_id', 'employee_id', 'cascaded_weight',
    ];
    protected $useTimestamps = true;

    public function findForVersion(int $versionId): array
    {
        return $this->where('version_id', $versionId)->findAll();
    }
}