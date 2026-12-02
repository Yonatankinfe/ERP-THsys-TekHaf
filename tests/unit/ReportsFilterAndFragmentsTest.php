<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Modules\Reports\Config\ReportConstants;
use App\Modules\Reports\Controllers\ReportsController;
use App\Modules\Reports\Services\ReportService;
use App\Modules\Reports\ValueObjects\ReportFilter;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\ControllerTestTrait;
use Config\Services;

/**
 * Unit & feature tests for ReportFilter and ReportsController fragment range fidelity.
 */
final class ReportsFilterAndFragmentsTest extends CIUnitTestCase
{
    use ControllerTestTrait;

    public function testFromRequestNormalizesReversedFutureAndInvalidDates(): void
    {
        $req = Services::incomingrequest(null, false);
        $req->setGlobal('get', [
            'date_from' => '2026-09-30',
            'date_to'   => '2026-06-01',
            'users'     => ['6', '999', 'invalid'],
        ]);

        $filter = ReportFilter::fromRequest($req, true, 1, [6, 11]);
        $this->assertSame('2026-06-01', $filter->dateFrom);
        $this->assertSame('2026-09-30', $filter->dateTo);
        $this->assertSame([6], $filter->userIds);

        // Invalid dates fall back to default "This month" range
        $badReq = Services::incomingrequest(null, false);
        $badReq->setGlobal('get', ['date_from' => 'abc', 'date_to' => '2026-99-99']);
        $fallback = ReportFilter::fromRequest($badReq, true, 1);
        $this->assertTrue($fallback->isThisMonth());

        // User without reports.viewAll is locked to own ID even if URL specifies another user
        $restricted = ReportFilter::fromRequest($req, false, 14, [6, 11, 14]);
        $this->assertSame([14], $restricted->userIds);
    }

    public function testProformaAndSalesFragmentsRenderRequestedRangeAndDefaultRange(): void
    {
        $mockService = $this->createMock(ReportService::class);
        $mockService->method('getAllowedSalesEngineerIds')->willReturn([1, 6]);
        $mockService->method('getProformaData')->willReturnCallback(
            static fn (ReportFilter $f): array => [
                'filter'                         => $f,
                'rangeMetrics'                   => [
                    'total' => 1000.0, 'dailyAverage' => 10.0, 'docCount' => 1,
                    'changePct' => null, 'previousTotal' => 0.0, 'today' => null, 'rangeDays' => $f->rangeDays(),
                ],
                'grouping'                       => $f->grouping(),
                'financialDocumentLineChartData' => '[["Date","Amount"]]',
                'currency'                       => 'ETB',
                'adminLink'                      => 'http://example.com/admin/reports/',
            ]
        );
        $mockService->method('getSalesData')->willReturnCallback(
            static fn (ReportFilter $f): array => [
                'filter'                         => $f,
                'rangeMetrics'                   => [
                    'total' => 2000.0, 'dailyAverage' => 20.0, 'docCount' => 2,
                    'changePct' => null, 'previousTotal' => 0.0, 'today' => null, 'rangeDays' => $f->rangeDays(),
                ],
                'grouping'                       => $f->grouping(),
                'financialDocumentLineChartData' => '[["Date","Amount"]]',
                'currency'                       => 'ETB',
                'adminLink'                      => 'http://example.com/admin/reports/',
            ]
        );

        $controller = new class ($mockService) extends ReportsController {
            protected function authorize(): ?\CodeIgniter\HTTP\ResponseInterface
            {
                return null;
            }
            protected function resolveFilterScope(): array
            {
                $filter = ReportFilter::fromRequest($this->request, true, 1, [1, 6]);
                return [$filter, true, 1];
            }
            protected function render(string $view, array $data = [], ?array $options = null): string
            {
                return view($view, $data, $options ?? []);
            }
        };

        // 1. With explicit range Jun 1 – Sep 30, 2026
        $req = Services::incomingrequest(null, false);
        $req->setGlobal('get', ['date_from' => '2026-06-01', 'date_to' => '2026-09-30']);

        $extractBody = static fn ($res): string => $res instanceof \CodeIgniter\HTTP\ResponseInterface
            ? (string) $res->getBody()
            : (string) $res;

        $controller->initController($req, Services::response(), Services::logger());
        $proformaHtml = $extractBody($controller->proformaReport());
        $this->assertStringContainsString('data-date-from="2026-06-01"', $proformaHtml);
        $this->assertStringContainsString('data-date-to="2026-09-30"', $proformaHtml);

        $salesHtml = $extractBody($controller->salesSnapshot());
        $this->assertStringContainsString('data-date-from="2026-06-01"', $salesHtml);
        $this->assertStringContainsString('data-date-to="2026-09-30"', $salesHtml);

        // 2. Without parameters -> falls back to default 90-day range
        $emptyReq = Services::incomingrequest(null, false);
        $emptyReq->setGlobal('get', []);
        $controller->initController($emptyReq, Services::response(), Services::logger());
        $defaultFilter = ReportFilter::default();
        $defaultHtml   = $extractBody($controller->proformaReport());
        $this->assertStringContainsString('data-date-from="' . $defaultFilter->dateFrom . '"', $defaultHtml);
        $this->assertStringContainsString('data-date-to="' . $defaultFilter->dateTo . '"', $defaultHtml);
    }

    public function testSnapshotUsesIntersectOnceAndFilterFormPrecedesLazySections(): void
    {
        $snapshotPath = APPPATH . 'Modules/Reports/Views/snapshot.php';
        $html         = (string) file_get_contents($snapshotPath);

        $this->assertStringNotContainsString('hx-trigger="revealed', $html);
        $this->assertStringContainsString('hx-trigger="intersect once, reports:reloadSalesMix from:body"', $html);
        $this->assertStringContainsString('hx-trigger="intersect once, reports:reloadTopPerformers from:body"', $html);
        $this->assertStringContainsString('hx-trigger="intersect once, reports:reloadCompactLeads from:body"', $html);

        $filterBarPos = strpos($html, '_filter_bar');
        $salesMixPos  = strpos($html, 'id="salesMixSection"');
        $this->assertNotFalse($filterBarPos);
        $this->assertNotFalse($salesMixPos);
        $this->assertLessThan($salesMixPos, $filterBarPos);
    }

    public function testSalesMixFragmentHasBalancedAlpineAttributesWithTrickyRegionNames(): void
    {
        $trickyRegion = 'O\'Brien "North" / አዲስ አበባ';
        $html         = view('App\Modules\Reports\Views\partials\_sales_mix', [
            'filter'          => new ReportFilter('2026-01-01', '2026-12-02'),
            'categories'      => [['category_name' => 'Tractors', 'units' => 3, 'revenue' => 27494811.0, 'share_pct' => 100.0]],
            'revenueByRegion' => [['region_name' => $trickyRegion, 'units' => 3, 'revenue' => 27494811.0, 'share_pct' => 100.0]],
            'matrixRegions'   => [$trickyRegion],
            'matrixCats'      => ['Tractors'],
            'matrix'          => [$trickyRegion => ['Tractors' => ['qty' => 3.0, 'rev' => 27494811.0]]],
            'itemsByRegion'   => [$trickyRegion => [['category_name' => 'Tractors', 'item_code' => 'TR-1', 'item_name' => 'Tractor', 'quantity' => 3.0, 'revenue' => 27494811.0]]],
            'currency'        => 'ETB',
            'canExport'       => false,
        ]);

        $dom = new \DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        $errors = libxml_get_errors();
        libxml_clear_errors();

        // Find the card with x-data
        $xpath = new \DOMXPath($dom);
        $cards = $xpath->query('//*[@x-data]');
        $this->assertGreaterThanOrEqual(1, $cards->length);

        $foundMatrixCard = false;
        foreach ($cards as $card) {
            $xData = $card->getAttribute('x-data');
            if ($xData === "{ metricMode: 'rev', activeRegion: '' }") {
                $foundMatrixCard = true;
            }
        }
        $this->assertTrue($foundMatrixCard, 'Constant x-data attribute was broken or missing.');

        $rows = $xpath->query('//tr[@data-region]');
        $this->assertGreaterThanOrEqual(2, $rows->length); // 1 matrix row + 1 drill-down row
        $this->assertSame($trickyRegion, $rows->item(0)->getAttribute('data-region'));
        $this->assertSame("activeRegion === \$el.dataset.region ? 'table-active' : ''", $rows->item(0)->getAttribute(':class'));
    }
}
