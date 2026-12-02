<?php

declare(strict_types=1);

namespace App\Modules\Reports\Services;

use App\Modules\Reports\Config\ReportConstants;
use App\Modules\Reports\ValueObjects\ReportFilter;
use DateTimeImmutable;
use DateTimeZone;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Generates formatted, formula-safe Excel workbooks from ReportService payloads.
 */
class ReportExportService
{
    private const HEADER_FILL_HEX = 'FFF1F5F9';
    private const AMOUNT_FORMAT   = '#,##0.00';
    private const INT_FORMAT      = '#,##0';
    private const PERCENT_FORMAT  = '0.0%';
    private const DATE_FORMAT     = 'yyyy-mm-dd';

    public function __construct(
        protected ?ReportService $reportService = null,
    ) {
        $this->reportService ??= new ReportService();
    }

    /**
     * Builds the full multi-sheet management snapshot workbook.
     */
    public function buildSnapshotSpreadsheet(
        ReportFilter $filter,
        bool $canViewAll,
        ?int $currentUserId,
        string $generatedBy,
        bool $noCache = false,
    ): Spreadsheet {
        $this->ensureMemoryLimit();

        $salesEngineers  = $this->reportService->getSalesEngineers($noCache);
        $filterLabel     = $this->reportService->buildFilterSummaryLabel($filter, $salesEngineers, $canViewAll, $currentUserId);
        $headline        = $this->reportService->getHeadlineStripData($filter, $canViewAll, $currentUserId, $noCache);
        $salesMix        = $this->reportService->getSalesMixData($filter, $canViewAll, $currentUserId, $noCache);
        $topPerformers   = $this->reportService->getTopPerformersData($filter, $canViewAll, $currentUserId, $noCache);
        $trend12         = $this->reportService->get12MonthTrendData($filter, $canViewAll, $currentUserId, $noCache);
        $attentionHealth = $this->reportService->getAttentionAndHealthData($filter, $canViewAll, $currentUserId, $noCache);
        $leads           = $this->reportService->getLeadsData($filter, $canViewAll, $currentUserId, $noCache);

        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator('THSys ERP')
            ->setTitle(lang('Reports.reportTitle'));

        // 1. Summary
        $summarySheet = $spreadsheet->getActiveSheet();
        $this->populateSummarySheet($summarySheet, $filter, $filterLabel, $generatedBy, $headline);

        // 2. Sales
        $this->populateSalesSheet($this->createSheet($spreadsheet, 'Sales'), $headline);

        // 3. Sales by category
        $this->populateCategorySheet($this->createSheet($spreadsheet, 'Sales by category'), $salesMix['categories']);

        // 4. Sales items by region (full detail)
        $this->populateRegionItemsSheet($this->createSheet($spreadsheet, 'Sales items by region'), $salesMix['rawItems']);

        // 5. Revenue by region
        $this->populateRevenueByRegionSheet($this->createSheet($spreadsheet, 'Revenue by region'), $salesMix['allRegions']);

        // 6. Top customers
        $this->populateTopCustomersSheet($this->createSheet($spreadsheet, 'Top customers'), $topPerformers['topCustomers']);

        // 7. Top items
        $this->populateTopItemsSheet($this->createSheet($spreadsheet, 'Top items'), $topPerformers['topItems']);

        // 8. Engineers
        $this->populateEngineersSheet($this->createSheet($spreadsheet, 'Engineers'), $topPerformers['leaderboard']);

        // 9. Monthly trend
        $this->populateMonthlyTrendSheet($this->createSheet($spreadsheet, 'Monthly trend'), $trend12['rows']);

        // 10. Attention
        $this->populateAttentionSheet($this->createSheet($spreadsheet, 'Attention'), $attentionHealth['attention']);

        // 11. Inventory health
        $this->populateInventoryHealthSheet($this->createSheet($spreadsheet, 'Inventory health'), $attentionHealth['health'], $attentionHealth['asOf']);

        // 12. Leads (chunked)
        $this->populateLeadsSheet($this->createSheet($spreadsheet, 'Leads'), $leads['customerInterests']);

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    /**
     * Builds a single-sheet workbook for a specific widget export.
     */
    public function buildWidgetSpreadsheet(
        string $widget,
        ReportFilter $filter,
        bool $canViewAll,
        ?int $currentUserId,
        bool $noCache = false,
    ): Spreadsheet {
        $this->ensureMemoryLimit();
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        switch ($widget) {
            case 'category':
                $mix = $this->reportService->getSalesMixData($filter, $canViewAll, $currentUserId, $noCache);
                $this->populateCategorySheet($sheet, $mix['categories']);
                break;

            case 'region_items':
                $mix = $this->reportService->getSalesMixData($filter, $canViewAll, $currentUserId, $noCache);
                $this->populateRegionItemsSheet($sheet, $mix['rawItems']);
                break;

            case 'top_customers':
                $top = $this->reportService->getTopPerformersData($filter, $canViewAll, $currentUserId, $noCache);
                $this->populateTopCustomersSheet($sheet, $top['topCustomers']);
                break;

            case 'top_items':
                $top = $this->reportService->getTopPerformersData($filter, $canViewAll, $currentUserId, $noCache);
                $this->populateTopItemsSheet($sheet, $top['topItems']);
                break;

            case 'engineers':
                $top = $this->reportService->getTopPerformersData($filter, $canViewAll, $currentUserId, $noCache);
                $this->populateEngineersSheet($sheet, $top['leaderboard']);
                break;

            case 'monthly_trend':
                $trend = $this->reportService->get12MonthTrendData($filter, $canViewAll, $currentUserId, $noCache);
                $this->populateMonthlyTrendSheet($sheet, $trend['rows']);
                break;

            default:
                throw new \InvalidArgumentException('Unsupported export widget: ' . $widget);
        }

        return $spreadsheet;
    }

    /**
     * Saves a Spreadsheet to a temporary .xlsx file under writable/cache and returns its path.
     */
    public function saveToTempFile(Spreadsheet $spreadsheet): string
    {
        $cacheDir = rtrim(WRITEPATH, '\\/') . DIRECTORY_SEPARATOR . 'cache';
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0775, true);
        }

        $tmpPath = $cacheDir . DIRECTORY_SEPARATOR . 'reports_export_' . bin2hex(random_bytes(8)) . '.xlsx';
        $writer  = new Xlsx($spreadsheet);
        $writer->save($tmpPath);
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return $tmpPath;
    }

    /**
     * Streams a Spreadsheet directly to php://output.
     */
    public function streamToOutput(Spreadsheet $spreadsheet): void
    {
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);
    }

    public function buildFilename(ReportFilter $filter, ?string $widget = null): string
    {
        $prefix = $widget ? 'THSys-reports-' . preg_replace('/[^a-z0-9_-]/i', '-', $widget) : 'THSys-reports-snapshot';

        return sprintf('%s_%s_to_%s.xlsx', $prefix, $filter->dateFrom, $filter->dateTo);
    }

    private function populateSummarySheet(
        Worksheet $sheet,
        ReportFilter $filter,
        string $filterLabel,
        string $generatedBy,
        array $headline,
    ): void {
        $this->setSheetTitle($sheet, 'Summary');

        $tz          = new DateTimeZone(ReportConstants::TIMEZONE);
        $generatedAt = (new DateTimeImmutable('now', $tz))->format('Y-m-d H:i:s') . ' (' . ReportConstants::TIMEZONE . ')';

        $meta = [
            [lang('Reports.reportTitle'), ''],
            [lang('Reports.filterDateRange'), $filter->dateFrom . ' to ' . $filter->dateTo],
            [lang('Reports.filterSalesEngineer'), $filterLabel],
            [lang('Reports.generatedAt'), $generatedAt],
            [lang('Reports.generatedBy'), $generatedBy],
            [lang('Reports.currencyCode'), ReportConstants::DEFAULT_CURRENCY],
            [lang('Reports.revenueBasisNote'), lang('Reports.basisHeadlineNote') . ' / ' . lang('Reports.basisLinesNote')],
        ];

        $row = 1;
        foreach ($meta as [$k, $v]) {
            $this->writeString($sheet, 1, $row, $k);
            $this->writeString($sheet, 2, $row, $v);
            if ($row === 1) {
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
            } else {
                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
            }
            $row++;
        }

        $row++; // blank separator
        $headerRow = $row;
        $headers   = [lang('Reports.metric'), lang('Reports.amount'), lang('Reports.documentCount'), lang('Reports.revenueBasis')];
        $this->writeHeaderRow($sheet, $headerRow, $headers);

        $sales    = $headline['sales'];
        $proforma = $headline['proforma'];
        $cash     = $headline['cash'];
        $credit   = $headline['credit'];

        $kpis = [
            [lang('Reports.salesTotalHeadline'), (float) $sales['total'], (int) $sales['docCount'], lang('Reports.inclVat')],
            [lang('Reports.cashSales'), (float) $cash['amount'], (int) $cash['count'], lang('Reports.inclVat')],
            [lang('Reports.creditSales'), (float) $credit['amount'], (int) $credit['count'], lang('Reports.inclVat')],
            [lang('Reports.proformasTotal'), (float) $proforma['total'], (int) $proforma['docCount'], lang('Reports.inclVat')],
        ];

        $r = $headerRow + 1;
        foreach ($kpis as $kpi) {
            $this->writeString($sheet, 1, $r, $kpi[0]);
            $this->writeAmount($sheet, 2, $r, $kpi[1]);
            $this->writeInt($sheet, 3, $r, $kpi[2]);
            $this->writeString($sheet, 4, $r, $kpi[3]);
            $r++;
        }

        $this->finalizeTable($sheet, $headerRow, max($headerRow, $r - 1), 4, [28, 20, 16, 20]);
    }

    private function populateSalesSheet(Worksheet $sheet, array $headline): void
    {
        $this->setSheetTitle($sheet, 'Sales');
        $this->writeBasisBanner($sheet, lang('Reports.basisHeadlineNote'));

        $headerRow = 2;
        $this->writeHeaderRow($sheet, $headerRow, [
            lang('Reports.paymentType'),
            lang('Reports.documentCount'),
            lang('Reports.amount') . ' (' . lang('Reports.inclVat') . ')',
            lang('Reports.sharePct'),
        ]);

        $rows = [
            [lang('Reports.cashSales'), (int) $headline['cash']['count'], (float) $headline['cash']['amount'], (float) $headline['cash']['sharePct'] / 100],
            [lang('Reports.creditSales'), (int) $headline['credit']['count'], (float) $headline['credit']['amount'], (float) $headline['credit']['sharePct'] / 100],
        ];

        $r = 3;
        foreach ($rows as $row) {
            $this->writeString($sheet, 1, $r, $row[0]);
            $this->writeInt($sheet, 2, $r, $row[1]);
            $this->writeAmount($sheet, 3, $r, $row[2]);
            $this->writePercent($sheet, 4, $r, $row[3]);
            $r++;
        }

        $this->writeTotalsRow($sheet, $r, [
            1 => lang('Reports.total'),
            2 => ['formula' => "=SUM(B3:B" . ($r - 1) . ')', 'format' => self::INT_FORMAT],
            3 => ['formula' => "=SUM(C3:C" . ($r - 1) . ')', 'format' => self::AMOUNT_FORMAT],
            4 => ['formula' => "=SUM(D3:D" . ($r - 1) . ')', 'format' => self::PERCENT_FORMAT],
        ]);

        $this->finalizeTable($sheet, $headerRow, $r - 1, 4, [24, 16, 22, 14]);
    }

    private function populateCategorySheet(Worksheet $sheet, array $categories): void
    {
        $this->setSheetTitle($sheet, 'Sales by category');
        $this->writeBasisBanner($sheet, lang('Reports.basisLinesNote'));

        $headerRow = 2;
        $this->writeHeaderRow($sheet, $headerRow, [
            lang('Reports.category'),
            lang('Reports.units'),
            lang('Reports.revenue') . ' (' . lang('Reports.exclVat') . ')',
            lang('Reports.sharePct'),
        ]);

        $r = 3;
        foreach ($categories as $cat) {
            $this->writeString($sheet, 1, $r, (string) $cat['category_name']);
            $this->writeInt($sheet, 2, $r, (int) round((float) $cat['units']));
            $this->writeAmount($sheet, 3, $r, (float) $cat['revenue']);
            $this->writePercent($sheet, 4, $r, (float) $cat['share_pct'] / 100);
            $r++;
        }

        if ($r > 3) {
            $this->writeTotalsRow($sheet, $r, [
                1 => lang('Reports.total'),
                2 => ['formula' => "=SUM(B3:B" . ($r - 1) . ')', 'format' => self::INT_FORMAT],
                3 => ['formula' => "=SUM(C3:C" . ($r - 1) . ')', 'format' => self::AMOUNT_FORMAT],
                4 => ['formula' => "=SUM(D3:D" . ($r - 1) . ')', 'format' => self::PERCENT_FORMAT],
            ]);
        }

        $this->finalizeTable($sheet, $headerRow, max($headerRow, $r - 1), 4, [28, 14, 22, 14]);
    }

    private function populateRegionItemsSheet(Worksheet $sheet, array $rawItems): void
    {
        $this->setSheetTitle($sheet, 'Sales items by region');
        $this->writeBasisBanner($sheet, lang('Reports.basisLinesNote'));

        $headerRow = 2;
        $this->writeHeaderRow($sheet, $headerRow, [
            lang('Regions.regionTitle'),
            lang('Reports.category'),
            lang('Items.itemCode'),
            lang('Items.labelItemName'),
            lang('Reports.units'),
            lang('Reports.revenue') . ' (' . lang('Reports.exclVat') . ')',
        ]);

        $r = 3;
        foreach ($rawItems as $item) {
            $this->writeString($sheet, 1, $r, (string) ($item['region_name'] ?? 'Undefined'));
            $this->writeString($sheet, 2, $r, (string) ($item['category_name'] ?? 'Uncategorized'));
            $this->writeString($sheet, 3, $r, (string) ($item['item_code'] ?? ''));
            $this->writeString($sheet, 4, $r, (string) ($item['item_name'] ?? ''));
            $this->writeInt($sheet, 5, $r, (int) round((float) ($item['quantity'] ?? 0)));
            $this->writeAmount($sheet, 6, $r, (float) ($item['revenue'] ?? 0));
            $r++;
        }

        if ($r > 3) {
            $this->writeTotalsRow($sheet, $r, [
                1 => lang('Reports.total'),
                5 => ['formula' => "=SUM(E3:E" . ($r - 1) . ')', 'format' => self::INT_FORMAT],
                6 => ['formula' => "=SUM(F3:F" . ($r - 1) . ')', 'format' => self::AMOUNT_FORMAT],
            ]);
        }

        $this->finalizeTable($sheet, $headerRow, max($headerRow, $r - 1), 6, [22, 22, 16, 32, 14, 22]);
    }

    private function populateRevenueByRegionSheet(Worksheet $sheet, array $regions): void
    {
        $this->setSheetTitle($sheet, 'Revenue by region');
        $this->writeBasisBanner($sheet, lang('Reports.basisLinesNote'));

        $totalRev  = array_sum(array_map(static fn (array $x): float => (float) ($x['revenue'] ?? 0), $regions));
        $headerRow = 2;
        $this->writeHeaderRow($sheet, $headerRow, [
            lang('Regions.regionTitle'),
            lang('Reports.units'),
            lang('Reports.revenue') . ' (' . lang('Reports.exclVat') . ')',
            lang('Reports.sharePct'),
        ]);

        $r = 3;
        foreach ($regions as $reg) {
            $rev = (float) ($reg['revenue'] ?? 0);
            $this->writeString($sheet, 1, $r, (string) ($reg['region_name'] ?? 'Undefined'));
            $this->writeInt($sheet, 2, $r, (int) round((float) ($reg['units'] ?? 0)));
            $this->writeAmount($sheet, 3, $r, $rev);
            $this->writePercent($sheet, 4, $r, $totalRev > 0 ? ($rev / $totalRev) : 0.0);
            $r++;
        }

        if ($r > 3) {
            $this->writeTotalsRow($sheet, $r, [
                1 => lang('Reports.total'),
                2 => ['formula' => "=SUM(B3:B" . ($r - 1) . ')', 'format' => self::INT_FORMAT],
                3 => ['formula' => "=SUM(C3:C" . ($r - 1) . ')', 'format' => self::AMOUNT_FORMAT],
                4 => ['formula' => "=SUM(D3:D" . ($r - 1) . ')', 'format' => self::PERCENT_FORMAT],
            ]);
        }

        $this->finalizeTable($sheet, $headerRow, max($headerRow, $r - 1), 4, [24, 14, 22, 14]);
    }

    private function populateTopCustomersSheet(Worksheet $sheet, array $customers): void
    {
        $this->setSheetTitle($sheet, 'Top customers');
        $this->writeBasisBanner($sheet, lang('Reports.basisLinesNote'));

        $headerRow = 2;
        $this->writeHeaderRow($sheet, $headerRow, [
            lang('Clients.labelClientNameOrPerson'),
            lang('Reports.documentCount'),
            lang('Reports.revenue') . ' (' . lang('Reports.exclVat') . ')',
            lang('Reports.sharePct'),
        ]);

        $r = 3;
        foreach ($customers as $c) {
            $this->writeString($sheet, 1, $r, (string) $c['client_name']);
            $this->writeInt($sheet, 2, $r, (int) $c['doc_count']);
            $this->writeAmount($sheet, 3, $r, (float) $c['revenue']);
            $this->writePercent($sheet, 4, $r, (float) $c['share_pct'] / 100);
            $r++;
        }

        $this->finalizeTable($sheet, $headerRow, max($headerRow, $r - 1), 4, [32, 16, 22, 14]);
    }

    private function populateTopItemsSheet(Worksheet $sheet, array $items): void
    {
        $this->setSheetTitle($sheet, 'Top items');
        $this->writeBasisBanner($sheet, lang('Reports.basisLinesNote'));

        $headerRow = 2;
        $this->writeHeaderRow($sheet, $headerRow, [
            lang('Items.itemCode'),
            lang('Items.labelItemName'),
            lang('Reports.units'),
            lang('Reports.revenue') . ' (' . lang('Reports.exclVat') . ')',
            lang('Reports.sharePct'),
        ]);

        $r = 3;
        foreach ($items as $it) {
            $this->writeString($sheet, 1, $r, (string) $it['item_code']);
            $this->writeString($sheet, 2, $r, (string) $it['item_name']);
            $this->writeInt($sheet, 3, $r, (int) round((float) $it['units']));
            $this->writeAmount($sheet, 4, $r, (float) $it['revenue']);
            $this->writePercent($sheet, 5, $r, (float) $it['share_pct'] / 100);
            $r++;
        }

        $this->finalizeTable($sheet, $headerRow, max($headerRow, $r - 1), 5, [16, 32, 14, 22, 14]);
    }

    private function populateEngineersSheet(Worksheet $sheet, array $leaderboard): void
    {
        $this->setSheetTitle($sheet, 'Engineers');
        $this->writeBasisBanner($sheet, lang('Reports.basisHeadlineNote'));

        $headerRow = 2;
        $this->writeHeaderRow($sheet, $headerRow, [
            lang('Reports.filterSalesEngineer'),
            lang('Reports.proformasIssuedCount'),
            lang('Reports.proformasIssuedValue'),
            lang('Reports.salesInvoicedCount'),
            lang('Reports.salesInvoicedValue'),
        ]);

        $r = 3;
        foreach ($leaderboard as $row) {
            $this->writeString($sheet, 1, $r, (string) ($row['engineer_name'] ?? ''));
            $this->writeInt($sheet, 2, $r, (int) ($row['proforma_count'] ?? 0));
            $this->writeAmount($sheet, 3, $r, (float) ($row['proforma_value'] ?? 0));
            $this->writeInt($sheet, 4, $r, (int) ($row['sales_count'] ?? 0));
            $this->writeAmount($sheet, 5, $r, (float) ($row['sales_value'] ?? 0));
            $r++;
        }

        if ($r > 3) {
            $this->writeTotalsRow($sheet, $r, [
                1 => lang('Reports.total'),
                2 => ['formula' => "=SUM(B3:B" . ($r - 1) . ')', 'format' => self::INT_FORMAT],
                3 => ['formula' => "=SUM(C3:C" . ($r - 1) . ')', 'format' => self::AMOUNT_FORMAT],
                4 => ['formula' => "=SUM(D3:D" . ($r - 1) . ')', 'format' => self::INT_FORMAT],
                5 => ['formula' => "=SUM(E3:E" . ($r - 1) . ')', 'format' => self::AMOUNT_FORMAT],
            ]);
        }

        $this->finalizeTable($sheet, $headerRow, max($headerRow, $r - 1), 5, [28, 18, 22, 18, 22]);
    }

    private function populateMonthlyTrendSheet(Worksheet $sheet, array $rows): void
    {
        $this->setSheetTitle($sheet, 'Monthly trend');
        $this->writeBasisBanner($sheet, lang('Reports.basisHeadlineNote'));

        $headerRow = 2;
        $this->writeHeaderRow($sheet, $headerRow, [
            lang('Reports.month'),
            lang('Reports.proformasIssuedCount'),
            lang('Reports.proformasIssuedValue'),
            lang('Reports.salesInvoicedCount'),
            lang('Reports.salesInvoicedValue'),
        ]);

        $r = 3;
        foreach ($rows as $row) {
            $this->writeDate($sheet, 1, $r, (string) $row['ym'] . '-01');
            $this->writeInt($sheet, 2, $r, (int) $row['proforma_count']);
            $this->writeAmount($sheet, 3, $r, (float) $row['proforma_total']);
            $this->writeInt($sheet, 4, $r, (int) $row['sales_count']);
            $this->writeAmount($sheet, 5, $r, (float) $row['sales_total']);
            $r++;
        }

        if ($r > 3) {
            $this->writeTotalsRow($sheet, $r, [
                1 => lang('Reports.total'),
                2 => ['formula' => "=SUM(B3:B" . ($r - 1) . ')', 'format' => self::INT_FORMAT],
                3 => ['formula' => "=SUM(C3:C" . ($r - 1) . ')', 'format' => self::AMOUNT_FORMAT],
                4 => ['formula' => "=SUM(D3:D" . ($r - 1) . ')', 'format' => self::INT_FORMAT],
                5 => ['formula' => "=SUM(E3:E" . ($r - 1) . ')', 'format' => self::AMOUNT_FORMAT],
            ]);
        }

        $this->finalizeTable($sheet, $headerRow, max($headerRow, $r - 1), 5, [16, 18, 22, 18, 22]);
    }

    private function populateAttentionSheet(Worksheet $sheet, array $attention): void
    {
        $this->setSheetTitle($sheet, 'Attention');
        $this->writeBasisBanner($sheet, lang('Reports.asOfTodayNote'));

        $headerRow = 2;
        $this->writeHeaderRow($sheet, $headerRow, [lang('Reports.attentionItem'), lang('Reports.documentCount')]);

        $items = [
            [lang('Reports.expiringProformas7d'), (int) ($attention['expiring_proformas'] ?? 0)],
            [lang('Reports.pendingApprovals'), (int) ($attention['pending_approvals'] ?? 0)],
            [lang('Reports.belowMinStock'), (int) ($attention['below_min_stock'] ?? 0)],
        ];

        $r = 3;
        foreach ($items as [$label, $cnt]) {
            $this->writeString($sheet, 1, $r, $label);
            $this->writeInt($sheet, 2, $r, $cnt);
            $r++;
        }

        $this->finalizeTable($sheet, $headerRow, $r - 1, 2, [38, 16]);
    }

    private function populateInventoryHealthSheet(Worksheet $sheet, array $health, string $asOf): void
    {
        $this->setSheetTitle($sheet, 'Inventory health');
        $this->writeBasisBanner($sheet, sprintf(lang('Reports.asOfTimestamp'), $asOf));

        $headerRow = 2;
        $this->writeHeaderRow($sheet, $headerRow, [lang('Reports.metric'), lang('Reports.itemCount')]);

        $rows = [
            [lang('Reports.belowMinStock'), (int) ($health['below_min_stock'] ?? 0)],
            [lang('Reports.outOfStockItems'), (int) ($health['out_of_stock'] ?? 0)],
            [lang('Reports.slowMovingItems'), (int) ($health['slow_moving'] ?? 0)],
            [lang('Reports.totalActiveItems'), (int) ($health['total_active'] ?? 0)],
        ];

        $r = 3;
        foreach ($rows as [$label, $cnt]) {
            $this->writeString($sheet, 1, $r, $label);
            $this->writeInt($sheet, 2, $r, $cnt);
            $r++;
        }

        $this->finalizeTable($sheet, $headerRow, $r - 1, 2, [32, 16]);
    }

    private function populateLeadsSheet(Worksheet $sheet, array $customerInterests): void
    {
        $this->setSheetTitle($sheet, 'Leads');
        $headerRow = 1;
        $this->writeHeaderRow($sheet, $headerRow, [
            lang('Clients.labelClientNameOrPerson'),
            lang('Clients.phone'),
            lang('Items.labelItemName'),
            lang('Items.itemQuantity'),
            lang('Clients.labelCustomerInterestLevel'),
            lang('Regions.regionName'),
        ]);

        $r = 2;
        foreach (array_chunk($customerInterests, 250) as $chunk) {
            foreach ($chunk as $ci) {
                $this->writeString($sheet, 1, $r, (string) ($ci['client_name'] ?? ''));
                $this->writeString($sheet, 2, $r, (string) ($ci['phone'] ?? ''));
                $this->writeString($sheet, 3, $r, (string) ($ci['item_title'] ?? ''));
                $this->writeInt($sheet, 4, $r, (int) ($ci['quantity'] ?? 0));
                $this->writeString($sheet, 5, $r, (string) ($ci['interest_level_name'] ?? ''));
                $this->writeString($sheet, 6, $r, (string) ($ci['region_short_title'] ?? ''));
                $r++;
            }
        }

        $this->finalizeTable($sheet, $headerRow, max($headerRow, $r - 1), 6, [28, 18, 28, 12, 16, 18]);
    }

    private function createSheet(Spreadsheet $spreadsheet, string $title): Worksheet
    {
        $sheet = $spreadsheet->createSheet();
        $this->setSheetTitle($sheet, $title);

        return $sheet;
    }

    private function setSheetTitle(Worksheet $sheet, string $title): void
    {
        $clean = trim(str_replace(['\\', '/', '?', '*', ':', '[', ']'], '-', $title));
        if ($clean === '') {
            $clean = 'Sheet';
        }
        $base = mb_substr($clean, 0, 31);

        $parent = $sheet->getParent();
        if ($parent === null) {
            $sheet->setTitle($base);
            return;
        }

        $existing = [];
        foreach ($parent->getAllSheets() as $s) {
            if ($s !== $sheet) {
                $existing[mb_strtolower($s->getTitle())] = true;
            }
        }

        $candidate = $base;
        $counter   = 2;
        while (isset($existing[mb_strtolower($candidate)])) {
            $suffix    = ' (' . $counter . ')';
            $candidate = mb_substr($base, 0, 31 - mb_strlen($suffix)) . $suffix;
            $counter++;
        }

        $sheet->setTitle($candidate);
    }

    private function writeBasisBanner(Worksheet $sheet, string $text): void
    {
        $this->writeString($sheet, 1, 1, $text);
        $sheet->getStyle('A1')->getFont()->setItalic(true)->setSize(10);
    }

    /**
     * @param string[] $headers
     */
    private function writeHeaderRow(Worksheet $sheet, int $row, array $headers): void
    {
        foreach ($headers as $idx => $label) {
            $this->writeString($sheet, $idx + 1, $row, $label);
        }

        $lastCol = Coordinate::stringFromColumnIndex(count($headers));
        $range   = "A{$row}:{$lastCol}{$row}";
        $sheet->getStyle($range)->getFont()->setBold(true);
        $sheet->getStyle($range)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB(self::HEADER_FILL_HEX);
    }

    /**
     * @param array<int, string|array{formula: string, format: string}> $cells
     */
    private function writeTotalsRow(Worksheet $sheet, int $row, array $cells): void
    {
        $maxCol = max(array_keys($cells));
        foreach ($cells as $col => $spec) {
            $coord = Coordinate::stringFromColumnIndex($col) . $row;
            if (is_string($spec)) {
                $this->writeString($sheet, $col, $row, $spec);
            } else {
                $sheet->setCellValue($coord, $spec['formula']);
                $sheet->getStyle($coord)->getNumberFormat()->setFormatCode($spec['format']);
            }
        }
        $lastCol = Coordinate::stringFromColumnIndex($maxCol);
        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->getFont()->setBold(true);
    }

    /**
     * @param int[] $widths
     */
    private function finalizeTable(Worksheet $sheet, int $headerRow, int $lastDataRow, int $colCount, array $widths): void
    {
        $lastCol = Coordinate::stringFromColumnIndex($colCount);
        $sheet->freezePane('A' . ($headerRow + 1));

        if ($lastDataRow >= $headerRow) {
            $sheet->setAutoFilter("A{$headerRow}:{$lastCol}{$lastDataRow}");
        }

        foreach ($widths as $idx => $width) {
            $colLetter = Coordinate::stringFromColumnIndex($idx + 1);
            $sheet->getColumnDimension($colLetter)->setWidth($width);
        }
    }

    /**
     * Neutralizes Excel formula injection (=, +, -, @) while leaving normal text unescaped.
     */
    public function sanitizeCellValue(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }

        return $value;
    }

    private function writeString(Worksheet $sheet, int $col, int $row, string $value): void
    {
        $coord = Coordinate::stringFromColumnIndex($col) . $row;
        $sheet->setCellValueExplicit($coord, $this->sanitizeCellValue($value), DataType::TYPE_STRING);
    }

    private function writeAmount(Worksheet $sheet, int $col, int $row, float $value): void
    {
        $coord = Coordinate::stringFromColumnIndex($col) . $row;
        $sheet->setCellValueExplicit($coord, $value, DataType::TYPE_NUMERIC);
        $sheet->getStyle($coord)->getNumberFormat()->setFormatCode(self::AMOUNT_FORMAT);
    }

    private function writeInt(Worksheet $sheet, int $col, int $row, int $value): void
    {
        $coord = Coordinate::stringFromColumnIndex($col) . $row;
        $sheet->setCellValueExplicit($coord, $value, DataType::TYPE_NUMERIC);
        $sheet->getStyle($coord)->getNumberFormat()->setFormatCode(self::INT_FORMAT);
    }

    private function writePercent(Worksheet $sheet, int $col, int $row, float $decimalRatio): void
    {
        $coord = Coordinate::stringFromColumnIndex($col) . $row;
        $sheet->setCellValueExplicit($coord, $decimalRatio, DataType::TYPE_NUMERIC);
        $sheet->getStyle($coord)->getNumberFormat()->setFormatCode(self::PERCENT_FORMAT);
    }

    private function writeDate(Worksheet $sheet, int $col, int $row, string $ymd): void
    {
        $coord = Coordinate::stringFromColumnIndex($col) . $row;
        $dt    = DateTimeImmutable::createFromFormat('!Y-m-d', $ymd);
        if ($dt) {
            $sheet->setCellValue($coord, ExcelDate::PHPToExcel($dt));
            $sheet->getStyle($coord)->getNumberFormat()->setFormatCode(self::DATE_FORMAT);
        } else {
            $this->writeString($sheet, $col, $row, $ymd);
        }
    }

    private function ensureMemoryLimit(): void
    {
        $current = ini_get('memory_limit');
        if ($current !== false && $current !== '-1') {
            $bytes = $this->parseBytes($current);
            if ($bytes > 0 && $bytes < 512 * 1024 * 1024) {
                @ini_set('memory_limit', '512M');
            }
        }
    }

    private function parseBytes(string $val): int
    {
        $val  = trim($val);
        $unit = strtolower(substr($val, -1));
        $num  = (int) $val;

        return match ($unit) {
            'g'     => $num * 1024 * 1024 * 1024,
            'm'     => $num * 1024 * 1024,
            'k'     => $num * 1024,
            default => $num,
        };
    }
}
