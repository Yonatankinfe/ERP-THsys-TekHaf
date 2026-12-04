<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Models\TireDashboardModel;
use CodeIgniter\Database\BaseConnection;

/** Dashboard service delegates report queries and returned data to its model. */
final class TireDashboardService
{
    private TireDashboardModel $model;

    public function __construct(?BaseConnection $db = null, ?TireDashboardModel $model = null)
    {
        $this->model = $model ?? model(TireDashboardModel::class);
        $this->model->useConnection($db ?? db_connect());
    }

    public function dashboard(array $input): array { return $this->model->dashboard($input); }
    public function chartData(string $chart, array $input): array { return $this->model->chartData($chart, $input); }
    public function leaderPage(array $input): array { return $this->model->leaderPage($input); }
    public function ledgerPage(array $input): array { return $this->model->ledgerPage($input); }
    public function calendarDayDetails(string $day, array $input): array { return $this->model->calendarDayDetails($day, $input); }
}