<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Constants;

/** bsc_kpi_actuals.source (doc Phase 5.3). */
final class BscKpiActualSource
{
    public const TASK_ROLLUP  = 'task_rollup';
    public const MANUAL       = 'manual';
    public const EXCEL_IMPORT = 'excel_import';
    public const API          = 'api';
}