<?php

declare(strict_types=1);

namespace Tests\Database;

use App\Modules\Clients\Models\ClientInterestModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Reports\Config\ReportConstants;
use App\Modules\Reports\Controllers\ReportsController;
use App\Modules\Reports\Models\ReportModel;
use App\Modules\Reports\Services\FinancialSummaryService;
use App\Modules\Reports\Services\ReportExportService;
use App\Modules\Reports\Services\ReportService;
use App\Modules\Reports\ValueObjects\ReportFilter;
use CodeIgniter\HTTP\DownloadResponse;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Support\ReportsDatabaseTestCase;

/**
 * MySQL database & Excel download response tests for Phase 1 widgets and export.
 */
final class ReportsPhase1WidgetsAndExportTest extends ReportsDatabaseTestCase
{
    private FinancialDocumentModel $fdModel;
    private ReportService $reportService;
    private ReportExportService $exportService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedData();

        $db = $this->db;

        $this->fdModel = new class ($db) extends FinancialDocumentModel {
            public function __construct($db)
            {
                $this->DBGroup = 'tests';
                parent::__construct();
                $this->db = $db;
            }
        };

        $reportModel = new class ($db) extends ReportModel {
            public function __construct($db)
            {
                $this->DBGroup = 'tests';
                parent::__construct();
                $this->db = $db;
            }
        };

        $ciModel = new class ($db) extends ClientInterestModel {
            public function __construct($db)
            {
                $this->DBGroup = 'tests';
                parent::__construct();
                $this->db = $db;
            }
        };

        $itemModel = new class ($db) extends ItemModel {
            public function __construct($db)
            {
                $this->DBGroup = 'tests';
                parent::__construct();
                $this->db = $db;
            }
        };

        $finService          = new FinancialSummaryService($this->fdModel);
        $this->reportService = new ReportService(
            $reportModel,
            $ciModel,
            $finService,
            'http://example.com/admin/reports/',
            $this->fdModel,
            $itemModel
        );
        $this->exportService = new ReportExportService($this->reportService);
    }

    private function seedData(): void
    {
        $this->db->table('users')->insert(['id' => 6, 'username' => 'eng6', 'first_name' => 'Feven', 'last_name' => 'M', 'active' => 1]);
        $this->db->table('users')->insert(['id' => 7, 'username' => 'eng7', 'first_name' => '=CMD()', 'last_name' => 'Test', 'active' => 1]);
        $this->db->table('auth_groups_users')->insert(['user_id' => 6, 'group' => 'salesrepresentative']);
        $this->db->table('auth_groups_users')->insert(['user_id' => 7, 'group' => 'salesrepresentative']);

        $this->db->table('regions')->insert(['id' => 1, 'title' => 'Addis Ababa', 'short_title' => 'AA']);
        $this->db->table('clients')->insert(['id' => 1, 'hash_id' => 'c1', 'title' => 'Client One', 'region_id' => 1, 'user_id' => 6, 'created_at' => '2026-11-01 10:00:00']);
        $this->db->table('clients')->insert(['id' => 2, 'hash_id' => 'c2', 'title' => 'Client NoRegion', 'region_id' => null, 'user_id' => 7, 'created_at' => '2026-11-05 10:00:00']);
        $this->db->table('clients')->insert(['id' => 3, 'hash_id' => 'c3', 'title' => '=1+1', 'region_id' => 1, 'user_id' => 6, 'created_at' => '2026-11-10 10:00:00']);

        $this->db->table('item_categories')->insert(['id' => 10, 'name' => 'Tractors']);
        $this->db->table('items')->insert(['id' => 100, 'code' => 'TR-1', 'title' => 'Tractor 90HP', 'category_id' => 10, 'type' => 'stock_item', 'created_at' => '2026-01-01 00:00:00']);
        $this->db->table('items')->insert(['id' => 101, 'code' => 'SP-1', 'title' => 'Uncat Part', 'category_id' => null, 'type' => 'stock_item', 'created_at' => '2026-01-01 00:00:00']);

        $this->db->table('client_item_interests')->insert([
            'user_id' => 6, 'client_id' => 3, 'item_id' => 100, 'quantity' => 1, 'interest_level' => 3, 'created_at' => '2026-11-12 09:00:00',
        ]);

        // Cash sales invoice (eng 6, client 1): line 1000, tax 150, grand 1150
        $this->db->table('financial_documents')->insert([
            'id' => 1, 'hash_id' => 'fd1', 'user_id' => 6, 'client_id' => 1, 'type' => 'cash_sales_invoice',
            'issue_date' => '2026-11-10', 'sub_total_amount' => 1000.0, 'tax_amount' => 150.0, 'grand_total_amount' => 1150.0,
            'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 6, 'created_at' => '2026-11-10 10:00:00', 'deleted_at' => null,
        ]);
        $this->db->table('financial_document_items')->insert([
            'id' => 1, 'financial_document_id' => 1, 'item_id' => 100, 'item_description' => 'Tractor 90HP', 'quantity' => 1, 'unit_price' => 1000.0, 'line_amount' => 1000.0, 'tax_rate_id' => 1, 'tax_amount' => 150.0,
        ]);

        // Credit sales invoice (eng 7, client 2 - Undefined region, item 101 - Uncategorized): line 500, tax 0, grand 500
        $this->db->table('financial_documents')->insert([
            'id' => 2, 'hash_id' => 'fd2', 'user_id' => 7, 'client_id' => 2, 'type' => 'credit_sales_invoice',
            'issue_date' => '2026-11-15', 'sub_total_amount' => 500.0, 'tax_amount' => 0.0, 'grand_total_amount' => 500.0,
            'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 7, 'created_at' => '2026-11-15 10:00:00', 'deleted_at' => null,
        ]);
        $this->db->table('financial_document_items')->insert([
            'id' => 2, 'financial_document_id' => 2, 'item_id' => 101, 'item_description' => 'Uncat Part', 'quantity' => 2, 'unit_price' => 250.0, 'line_amount' => 500.0, 'tax_rate_id' => 1, 'tax_amount' => 0.0,
        ]);

        // Formula-injection client invoice (eng 6, client 3): line 200, tax 30, grand 230
        $this->db->table('financial_documents')->insert([
            'id' => 3, 'hash_id' => 'fd3', 'user_id' => 6, 'client_id' => 3, 'type' => 'cash_sales_invoice',
            'issue_date' => '2026-11-20', 'sub_total_amount' => 200.0, 'tax_amount' => 30.0, 'grand_total_amount' => 230.0,
            'status' => 'draft', 'payment_method' => 'cash', 'approval_status' => 'approved', 'created_by' => 6, 'created_at' => '2026-11-20 10:00:00', 'deleted_at' => null,
        ]);
        $this->db->table('financial_document_items')->insert([
            'id' => 3, 'financial_document_id' => 3, 'item_id' => 100, 'item_description' => 'Tractor 90HP', 'quantity' => 1, 'unit_price' => 200.0, 'line_amount' => 200.0, 'tax_rate_id' => 1, 'tax_amount' => 30.0,
        ]);
    }

    public function testCategoryAndRegionIncludeUncategorizedAndUndefined(): void
    {
        $filter = new ReportFilter('2026-11-01', '2026-11-30');

        $cats   = $this->fdModel->getSalesByCategoryFiltered($filter);
        $catMap = [];
        foreach ($cats as $c) {
            $catMap[$c['category_name']] = (float) $c['revenue'];
        }
        $this->assertEqualsWithDelta(1200.0, $catMap['Tractors'] ?? 0.0, 0.01);
        $this->assertEqualsWithDelta(500.0, $catMap['Uncategorized'] ?? 0.0, 0.01);

        $regs   = $this->fdModel->getRevenueByRegion($filter);
        $regMap = [];
        foreach ($regs as $r) {
            $regMap[$r['region_name']] = (float) $r['revenue'];
        }
        $this->assertEqualsWithDelta(1200.0, $regMap['AA'] ?? 0.0, 0.01);
        $this->assertEqualsWithDelta(500.0, $regMap['Undefined'] ?? 0.0, 0.01);

        $recon = $this->fdModel->getSalesBasisReconciliation($filter);
        $this->assertEqualsWithDelta(1880.0, $recon['grand_total'], 0.01);
        $this->assertEqualsWithDelta(1700.0, $recon['line_total'], 0.01);
        $this->assertEqualsWithDelta(180.0, $recon['tax_total'], 0.01);
    }

    public function testCashCreditSplitAndOwnerScoping(): void
    {
        $allFilter = new ReportFilter('2026-11-01', '2026-11-30');
        $splitAll  = $this->fdModel->getCashCreditSplit($allFilter);

        $this->assertEqualsWithDelta(1380.0, $splitAll[ReportConstants::DOC_CASH_SALES_INVOICE]['amount'], 0.01);
        $this->assertSame(2, $splitAll[ReportConstants::DOC_CASH_SALES_INVOICE]['count']);
        $this->assertEqualsWithDelta(500.0, $splitAll[ReportConstants::DOC_CREDIT_SALES_INVOICE]['amount'], 0.01);
        $this->assertSame(1, $splitAll[ReportConstants::DOC_CREDIT_SALES_INVOICE]['count']);

        $u6Filter = new ReportFilter('2026-11-01', '2026-11-30', [6]);
        $splitU6  = $this->fdModel->getCashCreditSplit($u6Filter);
        $this->assertEqualsWithDelta(1380.0, $splitU6[ReportConstants::DOC_CASH_SALES_INVOICE]['amount'], 0.01);
        $this->assertEqualsWithDelta(0.0, $splitU6[ReportConstants::DOC_CREDIT_SALES_INVOICE]['amount'], 0.01);
    }

    public function testExportControllerDownloadResponseAcrossFiltersAndMidExportFailure(): void
    {
        $makeController = function (bool $canViewAll, int $uid, ?ReportExportService $customExport = null): ReportsController {
            return new class ($this->reportService, $customExport ?? $this->exportService, $canViewAll, $uid) extends ReportsController {
                public function __construct(
                    ReportService $rs,
                    ReportExportService $es,
                    private bool $testCanViewAll,
                    private int $testUid,
                ) {
                    parent::__construct($rs, $es);
                }

                protected function authorize(): ?ResponseInterface
                {
                    return null;
                }

                protected function authorizeExport(): ?ResponseInterface
                {
                    return null;
                }

                protected function resolveFilterScope(): array
                {
                    $filter = ReportFilter::fromRequest($this->request, $this->testCanViewAll, $this->testUid, [6, 7]);
                    return [$filter, $this->testCanViewAll, $this->testUid];
                }
            };
        };

        $cases = [
            'default_filter' => ['get' => [], 'viewAll' => true, 'uid' => 1, 'expectedSales' => 0.0],
            'this_year_all'  => ['get' => ['date_from' => '2026-01-01', 'date_to' => '2026-12-02'], 'viewAll' => true, 'uid' => 1, 'expectedSales' => 1880.0],
            'empty_range'    => ['get' => ['date_from' => '2023-01-01', 'date_to' => '2023-01-31'], 'viewAll' => true, 'uid' => 1, 'expectedSales' => 0.0],
            'one_engineer'   => ['get' => ['date_from' => '2026-01-01', 'date_to' => '2026-12-02', 'users' => ['6']], 'viewAll' => true, 'uid' => 1, 'expectedSales' => 1380.0],
            'restricted_u6'  => ['get' => ['date_from' => '2026-01-01', 'date_to' => '2026-12-02', 'users' => ['7']], 'viewAll' => false, 'uid' => 6, 'expectedSales' => 1380.0],
        ];

        foreach ($cases as $name => $case) {
            $req = Services::incomingrequest(null, false);
            $req->setGlobal('get', $case['get']);
            $req->setMethod('get');

            $controller = $makeController($case['viewAll'], $case['uid']);
            $controller->initController($req, Services::response(), Services::logger());

            $res = $controller->exportSnapshot();
            $this->assertInstanceOf(DownloadResponse::class, $res, "Case {$name} did not return DownloadResponse");
            $this->assertSame(200, $res->getStatusCode());
            $this->assertSame(
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                $res->getHeaderLine('Content-Type')
            );

            $res->buildHeaders();
            ob_start();
            $res->sendBody();
            $binary = (string) ob_get_clean();

            $this->assertStringStartsWith("PK\x03\x04", $binary, "Case {$name} missing PK zip signature");
            $this->assertSame((string) strlen($binary), $res->getHeaderLine('Content-Length'));

            $tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . "verify_{$name}.xlsx";
            file_put_contents($tmp, $binary);
            $wb = IOFactory::load($tmp);

            $this->assertSame([
                'Summary', 'Sales', 'Sales by category', 'Sales items by region',
                'Revenue by region', 'Top customers', 'Top items', 'Engineers',
                'Monthly trend', 'Attention', 'Inventory health', 'Leads',
            ], $wb->getSheetNames());

            $summary = $wb->getSheetByName('Summary');
            $this->assertSame(DataType::TYPE_NUMERIC, $summary->getCell('B10')->getDataType());
            $this->assertEqualsWithDelta($case['expectedSales'], (float) $summary->getCell('B10')->getValue(), 0.01, "Case {$name} sales mismatch");

            if ($case['expectedSales'] > 0) {
                $topCust = $wb->getSheetByName('Top customers');
                $foundFormulaEscaped = false;
                for ($r = 3; $r <= 5; $r++) {
                    if ($topCust->getCell("A{$r}")->getValue() === "'=1+1") {
                        $foundFormulaEscaped = true;
                    }
                }
                $this->assertTrue($foundFormulaEscaped, "Formula-injection guard failed in {$name}");
            }

            @unlink($tmp);
        }

        // Forced mid-export exception must NOT return a file download
        $failingExport = $this->createMock(ReportExportService::class);
        $failingExport->method('buildSnapshotSpreadsheet')->willThrowException(new \RuntimeException('Simulated failure'));

        $req = Services::incomingrequest(null, false);
        $req->setHeader('X-Requested-With', 'XMLHttpRequest');
        $controller = $makeController(true, 1, $failingExport);
        $controller->initController($req, Services::response(), Services::logger());

        $errRes = $controller->exportSnapshot();
        $this->assertNotInstanceOf(DownloadResponse::class, $errRes);
        $this->assertSame(500, $errRes->getStatusCode());
        $this->assertSame('', $errRes->getHeaderLine('Content-Disposition'));
    }
}
