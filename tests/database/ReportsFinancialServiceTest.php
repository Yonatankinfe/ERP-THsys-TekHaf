<?php

declare(strict_types=1);

namespace Tests\Database;

use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\Reports\Config\ReportConstants;
use App\Modules\Reports\Services\FinancialSummaryService;
use App\Modules\Reports\ValueObjects\ReportFilter;
use Tests\Support\ReportsDatabaseTestCase;

/**
 * MySQL database tests for FinancialDocumentModel and FinancialSummaryService.
 */
final class ReportsFinancialServiceTest extends ReportsDatabaseTestCase
{
    private FinancialDocumentModel $model;
    private FinancialSummaryService $service;

    protected function setUp(): void
    {
        parent::setUp();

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
        $this->db->table('users')->insert(['id' => 10, 'username' => 'eng10', 'first_name' => 'Eng', 'last_name' => 'Ten', 'active' => 1]);
        $this->db->table('users')->insert(['id' => 20, 'username' => 'eng20', 'first_name' => 'Eng', 'last_name' => 'Twenty', 'active' => 1]);
        $this->db->table('clients')->insert(['id' => 1, 'hash_id' => 'c1', 'title' => 'Seed Client', 'user_id' => 10]);

        $rows = [
            // Exactly on dateFrom (2025-12-20) - Engineer 10
            ['hash_id' => 'h1', 'user_id' => 10, 'client_id' => 1, 'type' => 'quote', 'issue_date' => '2025-12-20', 'sub_total_amount' => 100.00, 'tax_amount' => 0, 'grand_total_amount' => 100.00, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 10, 'created_at' => '2025-12-20 10:00:00', 'deleted_at' => null],
            // Mid-range across year boundary (2026-01-05) - Engineer 20
            ['hash_id' => 'h2', 'user_id' => 20, 'client_id' => 1, 'type' => 'quote', 'issue_date' => '2026-01-05', 'sub_total_amount' => 250.50, 'tax_amount' => 0, 'grand_total_amount' => 250.50, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 20, 'created_at' => '2026-01-05 10:00:00', 'deleted_at' => null],
            // Exactly on dateTo (2026-01-10) - Engineer 10
            ['hash_id' => 'h3', 'user_id' => 10, 'client_id' => 1, 'type' => 'quote', 'issue_date' => '2026-01-10', 'sub_total_amount' => 149.50, 'tax_amount' => 0, 'grand_total_amount' => 149.50, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 10, 'created_at' => '2026-01-10 10:00:00', 'deleted_at' => null],
            // Day AFTER dateTo (2026-01-11) -> MUST be excluded for 2025-12-20..2026-01-10
            ['hash_id' => 'h4', 'user_id' => 10, 'client_id' => 1, 'type' => 'quote', 'issue_date' => '2026-01-11', 'sub_total_amount' => 999.00, 'tax_amount' => 0, 'grand_total_amount' => 999.00, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 10, 'created_at' => '2026-01-11 10:00:00', 'deleted_at' => null],
            // Soft-deleted -> MUST be excluded
            ['hash_id' => 'h5', 'user_id' => 10, 'client_id' => 1, 'type' => 'quote', 'issue_date' => '2025-12-25', 'sub_total_amount' => 500.00, 'tax_amount' => 0, 'grand_total_amount' => 500.00, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 10, 'created_at' => '2025-12-25 10:00:00', 'deleted_at' => '2026-01-01 00:00:00'],
            // Pending / rejected -> MUST be excluded
            ['hash_id' => 'h6', 'user_id' => 10, 'client_id' => 1, 'type' => 'quote', 'issue_date' => '2025-12-26', 'sub_total_amount' => 300.00, 'tax_amount' => 0, 'grand_total_amount' => 300.00, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'pending', 'created_by' => 10, 'created_at' => '2025-12-26 10:00:00', 'deleted_at' => null],
            ['hash_id' => 'h7', 'user_id' => 10, 'client_id' => 1, 'type' => 'quote', 'issue_date' => '2025-12-27', 'sub_total_amount' => 400.00, 'tax_amount' => 0, 'grand_total_amount' => 400.00, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'rejected', 'created_by' => 10, 'created_at' => '2025-12-27 10:00:00', 'deleted_at' => null],
            // Different doc types -> excluded from quotes, included in sales
            ['hash_id' => 'h8', 'user_id' => 10, 'client_id' => 1, 'type' => 'cash_sales_invoice', 'issue_date' => '2025-12-28', 'sub_total_amount' => 700.00, 'tax_amount' => 0, 'grand_total_amount' => 700.00, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 10, 'created_at' => '2025-12-28 10:00:00', 'deleted_at' => null],
            ['hash_id' => 'h9', 'user_id' => 20, 'client_id' => 1, 'type' => 'credit_sales_invoice', 'issue_date' => '2026-01-02', 'sub_total_amount' => 300.00, 'tax_amount' => 0, 'grand_total_amount' => 300.00, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 20, 'created_at' => '2026-01-02 10:00:00', 'deleted_at' => null],
            // Previous period for 2025-12-20..2026-01-10 (22 days -> 2025-11-28..2025-12-19)
            ['hash_id' => 'h10', 'user_id' => 10, 'client_id' => 1, 'type' => 'quote', 'issue_date' => '2025-11-28', 'sub_total_amount' => 200.00, 'tax_amount' => 0, 'grand_total_amount' => 200.00, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 10, 'created_at' => '2025-11-28 10:00:00', 'deleted_at' => null],
            ['hash_id' => 'h11', 'user_id' => 20, 'client_id' => 1, 'type' => 'quote', 'issue_date' => '2025-12-19', 'sub_total_amount' => 200.00, 'tax_amount' => 0, 'grand_total_amount' => 200.00, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 20, 'created_at' => '2025-12-19 10:00:00', 'deleted_at' => null],
            // Farther back for week (>120d) & month (>400d) grouping tests
            ['hash_id' => 'h12', 'user_id' => 10, 'client_id' => 1, 'type' => 'quote', 'issue_date' => '2025-02-15', 'sub_total_amount' => 120.00, 'tax_amount' => 0, 'grand_total_amount' => 120.00, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 10, 'created_at' => '2025-02-15 10:00:00', 'deleted_at' => null],
            ['hash_id' => 'h13', 'user_id' => 20, 'client_id' => 1, 'type' => 'quote', 'issue_date' => '2024-09-10', 'sub_total_amount' => 80.00, 'tax_amount' => 0, 'grand_total_amount' => 80.00, 'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 20, 'created_at' => '2024-09-10 10:00:00', 'deleted_at' => null],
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

        $this->assertEqualsWithDelta(500.00, $metrics['total'], 0.001);
        $this->assertSame(3, $metrics['docCount']);
        $this->assertSame(22, $metrics['rangeDays']);
        $this->assertEqualsWithDelta(500.00 / 22, $metrics['dailyAverage'], 0.001);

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
        $this->assertCount(1, $chart);
    }

    public function testChartSumEqualsKpiTotalForDayWeekAndMonthGrouping(): void
    {
        $ranges = [
            'day'   => new ReportFilter('2025-12-20', '2026-01-10'),
            'week'  => new ReportFilter('2025-02-01', '2026-01-10'),
            'month' => new ReportFilter('2024-09-01', '2026-01-10'),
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
