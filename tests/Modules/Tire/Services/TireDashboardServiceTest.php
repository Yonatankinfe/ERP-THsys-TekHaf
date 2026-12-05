<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Models\TireDashboardModel;
use App\Modules\Tire\Services\TireDashboardService;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

class TireDashboardServiceTest extends CIUnitTestCase
{
    public function testInvalidCalendarDateReturnsEmptyDetails(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $model = (new ReflectionClass(TireDashboardModel::class))->newInstanceWithoutConstructor();
        $service = new TireDashboardService($db, $model);

        $this->assertSame(
            ['date' => 'not-a-date', 'checks' => [], 'requests' => [], 'inspections' => []],
            $service->calendarDayDetails('not-a-date', [])
        );
    }

    public function testUnknownChartReturnsNormalizedDateRangeAndNoChartData(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $db->method('tableExists')->with('tires')->willReturn(false);
        $model = (new ReflectionClass(TireDashboardModel::class))->newInstanceWithoutConstructor();
        $service = new TireDashboardService($db, $model);
        $from = date('Y-m-d', strtotime('-1 day'));
        $to = date('Y-m-d', strtotime('-2 days'));

        $this->assertSame([
            'chart' => 'unknown',
            'filters' => ['date_from' => $to, 'date_to' => $from],
            'data' => [],
        ], $service->chartData('unknown', ['date_from' => $from, 'date_to' => $to]));
    }

    public function testLeaderPageReturnsEmptyPageWhenTireTableIsUnavailable(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $db->method('tableExists')->willReturn(false);
        $model = (new ReflectionClass(TireDashboardModel::class))->newInstanceWithoutConstructor();
        $service = new TireDashboardService($db, $model);

        $this->assertSame([
            'items' => [],
            'total' => 0,
            'page' => 1,
            'perPage' => 10,
            'hasMore' => false,
        ], $service->leaderPage(['page' => 0, 'per_page' => 3]));
    }
}
