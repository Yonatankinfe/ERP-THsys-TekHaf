<?php

declare(strict_types=1);

namespace Tests\Database;

use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\Reports\Config\ReportConstants;
use App\Modules\Reports\Services\FinancialSummaryService;
use App\Modules\Reports\ValueObjects\ReportFilter;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

/**
 * Database tests for FinancialDocumentModel and FinancialSummaryService.
 */
final class ReportsFinancialServiceTest extends CIUnitTestCase
{
    protected $db;
    private FinancialDocumentModel $model;
    private FinancialSummaryService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->db = Database::connect('tests');
        $prefix   = $this->db->getPrefix();

        $this->db->query("DROP TABLE IF EXISTS `{$prefix}financial_documents`");
        $this->db->query("
            CREATE TABLE `{$prefix}financial_documents` (
                `id` INTEGER PRIMARY KEY AUTOINCREMENT,
                `hash_id` TEXT NOT NULL DEFAULT '',
                `user_id` INTEGER NOT NULL,
                `type` TEXT NOT NULL,
                `issue_date` TEXT NOT NULL,
                `grand_total_amount` REAL NOT NULL DEFAULT 0,
                `approval_status` TEXT NOT NULL DEFAULT 'approved',
                `created_by` INTEGER NOT NULL DEFAULT 1,
                `created_at` TEXT NULL,
                `updated_at` TEXT NULL,
                `deleted_at` TEXT NULL
            )
        ");

        $this->model = new class ($this->db) extends FinancialDocumentModel {
            public function __construct($db)
            {
                $this->DBGroup = 'tests';
                parent::__construct();
                $this->db = $db;
            }
        };
        $this->service = new FinancialSummaryService($this->model);

        $this->seedFixtures();
    }

    private function seedFixtures(): void
    {
        $rows = [
            // Exactly on dateFrom (2025-12-20) - Engineer 10
            ['user_id' => 10, 'type' => 'quote', 'issue_date' => '2025-12-20', 'grand_total_amount' => 100.00, 'approval_status' => 'approved', 'deleted_at' => null],
            // Mid-range across year boundary (2026-01-05) - Engineer 20
            ['user_id' => 20, 'type' => 'quote', 'issue_date' => '2026-01-05', 'grand_total_amount' => 250.50, 'approval_status' => 'approved', 'deleted_at' => null],
            // Exactly on dateTo (2026-01-10) - Engineer 10
            ['user_id' => 10, 'type' => 'quote', 'issue_date' => '2026-01-10', 'grand_total_amount' => 149.50, 'approval_status' => 'approved', 'deleted_at' => null],
            // Day AFTER dateTo (2026-01-11) -> MUST be excluded for 2025-12-20..2026-01-10
            ['user_id' => 10, 'type' => 'quote', 'issue_date' => '2026-01-11', 'grand_total_amount' => 999.00, 'approval_status' => 'approved', 'deleted_at' => null],
            // Soft-deleted -> MUST be excluded
            ['user_id' => 10, 'type' => 'quote', 'issue_date' => '2025-12-25', 'grand_total_amount' => 500.00, 'approval_status' => 'approved', 'deleted_at' => '2026-01-01 00:00:00'],
            // Pending / rejected -> MUST be excluded
            ['user_id' => 10, 'type' => 'quote', 'issue_date' => '2025-12-26', 'grand_total_amount' => 300.00, 'approval_status' => 'pending', 'deleted_at' => null],
            ['user_id' => 10, 'type' => 'quote', 'issue_date' => '2025-12-27', 'grand_total_amount' => 400.00, 'approval_status' => 'rejected', 'deleted_at' => null],
            // Different doc type (cash_sales_invoice) -> excluded from quotes, included in sales
            ['user_id' => 10, 'type' => 'cash_sales_invoice', 'issue_date' => '2025-12-28', 'grand_total_amount' => 700.00, 'approval_status' => 'approved', 'deleted_at' => null],
            ['user_id' => 20, 'type' => 'credit_sales_invoice', 'issue_date' => '2026-01-02', 'grand_total_amount' => 300.00, 'approval_status' => 'approved', 'deleted_at' => null],
            // Previous period for 2025-12-20..2026-01-10 (22 days -> 2025-11-28..2025-12-19)
            ['user_id' => 10, 'type' => 'quote', 'issue_date' => '2025-11-28', 'grand_total_amount' => 200.00, 'approval_status' => 'approved', 'deleted_at' => null],
            ['user_id' => 20, 'type' => 'quote', 'issue_date' => '2025-12-19', 'grand_total_amount' => 200.00, 'approval_status' => 'approved', 'deleted_at' => null],
            // Farther back for week (>120d) & month (>400d) grouping tests
            ['user_id' => 10, 'type' => 'quote', 'issue_date' => '2025-02-15', 'grand_total_amount' => 120.00, 'approval_status' => 'approved', 'deleted_at' => null],
            ['user_id' => 20, 'type' => 'quote', 'issue_date' => '2024-09-10', 'grand_total_amount' => 80.00, 'approval_status' => 'approved', 'deleted_at' => null],
        ];

        $builder = $this->db->table('financial_documents');
        foreach ($rows as $row) {
            $builder->insert($row);
        }
    }

    public function testInclusiveBoundsExcludeNextDaySoftDeletedPendingAndOtherTypes(): void
    {
        $filter  = new ReportFilter('2025-12-20', '2026-01-10');
        $metrics = $this->service->getRangeMetrics(ReportConstants::DOC_QUOTE, $filter);

        // 100.00 + 250.50 + 149.50 = 500.00 across 3 docs
        $this->assertEqualsWithDelta(500.00, $metrics['total'], 0.001);
        $this->assertSame(3, $metrics['docCount']);
        $this->assertSame(22, $metrics['rangeDays']);
        $this->assertEqualsWithDelta(500.00 / 22, $metrics['dailyAverage'], 0.001);

        // Previous period (2025-11-28..2025-12-19): 200 + 200 = 400 -> +25.0%
        $this->assertEqualsWithDelta(400.00, $metrics['previousTotal'], 0.001);
        $this->assertEqualsWithDelta(25.0, $metrics['changePct'], 0.01);
    }

    public function testUserFilterRestrictsToSelectedEngineers(): void
    {
        $filter10 = new ReportFilter('2025-12-20', '2026-01-10', [10]);
        $m10      = $this->service->getRangeMetrics(ReportConstants::DOC_QUOTE, $filter10);
        $this->assertEqualsWithDelta(249.50, $m10['total'], 0.001);
        $this->assertSame(2, $m10['docCount']);

        $filter20 = new ReportFilter('2025-12-20', '2026-01-10', [20]);
        $m20      = $this->service->getRangeMetrics(ReportConstants::DOC_QUOTE, $filter20);
        $this->assertEqualsWithDelta(250.50, $m20['total'], 0.001);
        $this->assertSame(1, $m20['docCount']);
    }

    public function testSingleDayRangeAndSalesTypes(): void
    {
        $filter  = new ReportFilter('2025-12-28', '2025-12-28');
        $metrics = $this->service->getRangeMetrics(ReportConstants::SALES_DOC_TYPES, $filter);

        $this->assertSame(1, $metrics['rangeDays']);
        $this->assertEqualsWithDelta(700.00, $metrics['total'], 0.001);
        $this->assertEqualsWithDelta(700.00, $metrics['dailyAverage'], 0.001);
        $this->assertSame(1, $metrics['docCount']);
    }

    public function testEmptyRangeReturnsZeroAndNullChangePct(): void
    {
        $filter  = new ReportFilter('2023-01-01', '2023-01-31');
        $metrics = $this->service->getRangeMetrics(ReportConstants::DOC_QUOTE, $filter);

        $this->assertEqualsWithDelta(0.0, $metrics['total'], 0.001);
        $this->assertSame(0, $metrics['docCount']);
        $this->assertNull($metrics['changePct']);

        $chart = $this->service->getFilteredChartData([ReportConstants::DOC_QUOTE], 'Proforma', $filter);
        $this->assertCount(1, $chart); // Header only -> triggers empty state
    }

    public function testChartSumEqualsKpiTotalForDayWeekAndMonthGrouping(): void
    {
        $ranges = [
            'day'   => new ReportFilter('2025-12-20', '2026-01-10'), // 22 days
            'week'  => new ReportFilter('2025-02-01', '2026-01-10'), // 344 days (>120)
            'month' => new ReportFilter('2024-09-01', '2026-01-10'), // 497 days (>400)
        ];

        foreach ($ranges as $expectedGrouping => $filter) {
            $this->assertSame($expectedGrouping, $filter->grouping());
            $metrics = $this->service->getRangeMetrics(ReportConstants::DOC_QUOTE, $filter);
            $chart   = $this->service->getFilteredChartData([ReportConstants::DOC_QUOTE], 'Proforma', $filter);

            $chartSum = array_sum(array_map(
                static fn (array $row): float => (float) $row[1],
                array_slice($chart, 1)
            ));

            $this->assertEqualsWithDelta(
                $metrics['total'],
                $chartSum,
                0.001,
                "Chart sum mismatch for grouping={$expectedGrouping}"
            );
        }
    }
}
