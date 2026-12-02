<?php

declare(strict_types=1);

namespace App\Modules\Reports\Services;

use App\Modules\Clients\Models\ClientInterestModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Reports\Config\ReportConstants;
use App\Modules\Reports\Models\ReportModel;
use App\Modules\Reports\ValueObjects\ReportFilter;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Report service handling data orchestration, aggregation, caching, and view payload preparation.
 */
class ReportService
{
    protected ReportModel $reportModel;
    protected ClientInterestModel $clientInterestModel;
    protected FinancialSummaryService $financialSummaryService;
    protected FinancialDocumentModel $financialDocumentModel;
    protected ItemModel $itemModel;
    protected string $adminLink;

    public function __construct(
        ?ReportModel $reportModel = null,
        ?ClientInterestModel $clientInterestModel = null,
        ?FinancialSummaryService $financialSummaryService = null,
        ?string $adminLink = null,
        ?FinancialDocumentModel $financialDocumentModel = null,
        ?ItemModel $itemModel = null,
    ) {
        $this->reportModel             = $reportModel ?? model(ReportModel::class);
        $this->clientInterestModel     = $clientInterestModel ?? model(ClientInterestModel::class);
        $this->financialDocumentModel  = $financialDocumentModel ?? model(FinancialDocumentModel::class);
        $this->financialSummaryService = $financialSummaryService ?? new FinancialSummaryService($this->financialDocumentModel);
        $this->itemModel               = $itemModel ?? model(ItemModel::class);
        $this->adminLink               = $adminLink ?? site_url(ADMIN_AREA . '/reports/');
    }

    /**
     * Executes a resolver with 5-minute caching unless dev-only $noCache is enabled.
     *
     * @template T
     * @param callable(): T $resolver
     * @return T
     */
    protected function rememberScoped(string $cacheKey, bool $noCache, callable $resolver): mixed
    {
        if ($noCache && ENVIRONMENT !== 'production') {
            return $resolver();
        }

        return cache()->remember($cacheKey, ReportConstants::CACHE_TTL_SECONDS, $resolver);
    }

    /**
     * Returns active Sales Engineers (group: salesrepresentative).
     *
     * @return array<int, array{id: int, full_name: string}>
     */
    public function getSalesEngineers(bool $noCache = false): array
    {
        return $this->rememberScoped(
            'reports_sales_engineers_list',
            $noCache,
            fn (): array => $this->reportModel->getSalesEngineers()
        );
    }

    /**
     * Returns valid Sales Engineer user IDs for request whitelist validation.
     *
     * @return int[]
     */
    public function getAllowedSalesEngineerIds(): array
    {
        return array_map(
            static fn (array $row): int => (int) $row['id'],
            $this->getSalesEngineers()
        );
    }

    /**
     * Gathers initial shell data for the main reports snapshot view.
     * Heavy Phase 1 sections (5-7) are lazy-loaded via HTMX fragments.
     *
     * @return array<string, mixed>
     */
    public function getSnapshotData(
        ?ReportFilter $filter = null,
        bool $canViewAll = true,
        ?int $currentUserId = null,
        bool $noCache = false,
    ): array {
        $filter        ??= ReportFilter::default($canViewAll, $currentUserId);
        $salesEngineers  = $this->getSalesEngineers();
        $headline        = $this->getHeadlineStripData($filter, $canViewAll, $currentUserId, $noCache);
        $attentionHealth = $this->getAttentionAndHealthData($filter, $canViewAll, $currentUserId, $noCache);
        $trend12         = $this->get12MonthTrendData($filter, $canViewAll, $currentUserId, $noCache);

        return [
            'filter'             => $filter,
            'canViewAll'         => $canViewAll,
            'canExport'          => function_exists('auth') && (bool) auth()->user()?->can(ReportConstants::PERMISSION_EXPORT),
            'currentUserId'      => $currentUserId,
            'salesEngineers'     => $salesEngineers,
            'filterSummaryLabel' => $this->buildFilterSummaryLabel($filter, $salesEngineers, $canViewAll, $currentUserId),
            'headline'           => $headline,
            'attentionHealth'    => $attentionHealth,
            'trend12'            => $trend12,
            // Legacy variable names preserved for compatibility
            'rangeMetrics'       => $headline['proforma'],
            'todaySum'           => $headline['proforma']['today'] ?? 0.0,
            'past7DaysSum'       => 0.0,
            'past30DaysSum'      => 0.0,
            'past90DaysSum'      => $headline['proforma']['total'],
            'currency'           => ReportConstants::DEFAULT_CURRENCY,
            'adminLink'          => $this->adminLink,
        ];
    }

    /**
     * Headline KPI strip: Sales total (incl. VAT), Cash/Credit split, Proformas total, and MoM comparison.
     *
     * @return array<string, mixed>
     */
    public function getHeadlineStripData(
        ReportFilter $filter,
        bool $canViewAll = true,
        ?int $currentUserId = null,
        bool $noCache = false,
    ): array {
        $cacheKey = $filter->cacheKey(
            'headline',
            $canViewAll,
            $currentUserId,
            array_merge([ReportConstants::DOC_QUOTE], ReportConstants::SALES_DOC_TYPES),
            ReportConstants::REVENUE_BASIS_HEADLINE
        );

        return $this->rememberScoped($cacheKey, $noCache, function () use ($filter): array {
            $salesMetrics    = $this->financialSummaryService->getRangeMetrics(ReportConstants::SALES_DOC_TYPES, $filter);
            $proformaMetrics = $this->financialSummaryService->getRangeMetrics(ReportConstants::DOC_QUOTE, $filter);
            $split           = $this->financialDocumentModel->getCashCreditSplit($filter);

            $salesTotal = $salesMetrics['total'];
            $cash       = $split[ReportConstants::DOC_CASH_SALES_INVOICE];
            $credit     = $split[ReportConstants::DOC_CREDIT_SALES_INVOICE];

            $cash['sharePct']   = $salesTotal > 0 ? round(($cash['amount'] / $salesTotal) * 100, 1) : 0.0;
            $credit['sharePct'] = $salesTotal > 0 ? round(($credit['amount'] / $salesTotal) * 100, 1) : 0.0;

            $sameDaysLastMonth = $this->financialSummaryService->getSameDaysLastMonthComparison(
                ReportConstants::SALES_DOC_TYPES,
                $filter,
                $salesTotal
            );

            return [
                'filter'            => $filter,
                'sales'             => $salesMetrics,
                'proforma'          => $proformaMetrics,
                'cash'              => $cash,
                'credit'            => $credit,
                'sameDaysLastMonth' => $sameDaysLastMonth,
                'basis'             => ReportConstants::REVENUE_BASIS_HEADLINE,
                'currency'          => ReportConstants::DEFAULT_CURRENCY,
            ];
        });
    }

    /**
     * 12-month (+ current month) trend widget. Ignores date range, respects Sales Engineer filter.
     *
     * @return array<string, mixed>
     */
    public function get12MonthTrendData(
        ReportFilter $filter,
        bool $canViewAll = true,
        ?int $currentUserId = null,
        bool $noCache = false,
    ): array {
        $scopeUsers = $filter->userIds;
        sort($scopeUsers, SORT_NUMERIC);
        $scope    = $canViewAll ? 'all' : 'u' . (int) $currentUserId;
        $cacheKey = 'reports_trend12_' . $scope . '_' . md5(implode(',', $scopeUsers) . '|' . ReportConstants::REVENUE_BASIS_HEADLINE);

        return $this->rememberScoped($cacheKey, $noCache, function () use ($filter): array {
            $rows = $this->financialDocumentModel->get12MonthTrend($filter->userIds);

            return [
                'rows'     => $rows,
                'basis'    => ReportConstants::REVENUE_BASIS_HEADLINE,
                'currency' => ReportConstants::DEFAULT_CURRENCY,
            ];
        });
    }

    /**
     * Attention strip & Inventory health ("as of today", ignores date range).
     *
     * @return array<string, mixed>
     */
    public function getAttentionAndHealthData(
        ReportFilter $filter,
        bool $canViewAll = true,
        ?int $currentUserId = null,
        bool $noCache = false,
    ): array {
        $scopeUsers = $filter->userIds;
        sort($scopeUsers, SORT_NUMERIC);
        $scope    = $canViewAll ? 'all' : 'u' . (int) $currentUserId;
        $cacheKey = 'reports_attention_health_' . $scope . '_' . md5(implode(',', $scopeUsers));

        return $this->rememberScoped($cacheKey, $noCache, function () use ($filter): array {
            $attention = $this->financialDocumentModel->getAttentionCounts($filter->userIds);
            $health    = $this->itemModel->getInventoryHealthSummary(90);
            $tz        = new DateTimeZone(ReportConstants::TIMEZONE);
            $asOf      = (new DateTimeImmutable('now', $tz))->format('M j, Y H:i');

            return [
                'attention' => [
                    'expiring_proformas' => $attention['expiring_proformas'],
                    'pending_approvals'  => $attention['pending_approvals'],
                    'below_min_stock'    => $health['below_min_stock'],
                    'total_attention'    => $attention['expiring_proformas'] + $attention['pending_approvals'] + $health['below_min_stock'],
                ],
                'health'    => $health,
                'asOf'      => $asOf,
            ];
        });
    }

    /**
     * Sales mix widgets (line-total basis, excl. VAT): by category, items-by-region matrix, revenue by region.
     *
     * @return array<string, mixed>
     */
    public function getSalesMixData(
        ReportFilter $filter,
        bool $canViewAll = true,
        ?int $currentUserId = null,
        bool $noCache = false,
    ): array {
        $cacheKey = $filter->cacheKey(
            'sales_mix',
            $canViewAll,
            $currentUserId,
            ReportConstants::SALES_DOC_TYPES,
            ReportConstants::REVENUE_BASIS_LINES
        );

        return $this->rememberScoped($cacheKey, $noCache, function () use ($filter): array {
            $rawCats    = $this->financialDocumentModel->getSalesByCategoryFiltered($filter);
            $rawRegions = $this->financialDocumentModel->getRevenueByRegion($filter);
            $rawItems   = $this->financialDocumentModel->getSalesItemsByRegion($filter);

            $totalLineRev = array_sum(array_map(static fn (array $r): float => (float) $r['revenue'], $rawCats));
            $categories   = [];
            foreach ($rawCats as $c) {
                $rev          = (float) ($c['revenue'] ?? 0.0);
                $categories[] = [
                    'category_name' => (string) ($c['category_name'] ?? 'Uncategorized'),
                    'units'         => (float) ($c['units'] ?? 0),
                    'revenue'       => $rev,
                    'share_pct'     => $totalLineRev > 0 ? round(($rev / $totalLineRev) * 100, 1) : 0.0,
                ];
            }

            // Revenue by region: Top 5 + Other
            $regionTotalRev = array_sum(array_map(static fn (array $r): float => (float) $r['revenue'], $rawRegions));
            $topRegions     = [];
            $otherRev       = 0.0;
            $otherUnits     = 0.0;
            foreach ($rawRegions as $idx => $reg) {
                $rev   = (float) ($reg['revenue'] ?? 0.0);
                $units = (float) ($reg['units'] ?? 0.0);
                if ($idx < 5) {
                    $topRegions[] = [
                        'region_name' => (string) ($reg['region_name'] ?? 'Undefined'),
                        'units'       => $units,
                        'revenue'     => $rev,
                        'share_pct'   => $regionTotalRev > 0 ? round(($rev / $regionTotalRev) * 100, 1) : 0.0,
                    ];
                } else {
                    $otherRev   += $rev;
                    $otherUnits += $units;
                }
            }
            if ($otherRev > 0 || $otherUnits > 0) {
                $topRegions[] = [
                    'region_name' => lang('Reports.other'),
                    'units'       => $otherUnits,
                    'revenue'     => $otherRev,
                    'share_pct'   => $regionTotalRev > 0 ? round(($otherRev / $regionTotalRev) * 100, 1) : 0.0,
                ];
            }

            // Build Region x Category matrix + per-region top 20 items
            $matrixRegions = [];
            $matrixCats    = [];
            $matrix        = [];
            $itemsByRegion = [];

            foreach ($rawItems as $item) {
                $regName = (string) ($item['region_name'] ?? 'Undefined');
                $catName = (string) ($item['category_name'] ?? 'Uncategorized');
                $qty     = (float) ($item['quantity'] ?? 0);
                $rev     = (float) ($item['revenue'] ?? 0.0);

                $matrixRegions[$regName] = ($matrixRegions[$regName] ?? 0.0) + $rev;
                $matrixCats[$catName]    = ($matrixCats[$catName] ?? 0.0) + $rev;

                if (!isset($matrix[$regName][$catName])) {
                    $matrix[$regName][$catName] = ['qty' => 0.0, 'rev' => 0.0];
                }
                $matrix[$regName][$catName]['qty'] += $qty;
                $matrix[$regName][$catName]['rev'] += $rev;

                if (!isset($itemsByRegion[$regName])) {
                    $itemsByRegion[$regName] = [];
                }
                if (count($itemsByRegion[$regName]) < 20) {
                    $itemsByRegion[$regName][] = [
                        'category_name' => $catName,
                        'item_code'     => (string) ($item['item_code'] ?? ''),
                        'item_name'     => (string) ($item['item_name'] ?? ''),
                        'quantity'      => $qty,
                        'revenue'       => $rev,
                    ];
                }
            }

            arsort($matrixRegions);
            arsort($matrixCats);

            return [
                'filter'         => $filter,
                'categories'     => $categories,
                'totalLineRev'   => $totalLineRev,
                'revenueByRegion'=> $topRegions,
                'allRegions'     => $rawRegions,
                'matrixRegions'  => array_keys($matrixRegions),
                'matrixCats'     => array_keys($matrixCats),
                'matrix'         => $matrix,
                'itemsByRegion'  => $itemsByRegion,
                'rawItems'       => $rawItems,
                'basis'          => ReportConstants::REVENUE_BASIS_LINES,
                'currency'       => ReportConstants::DEFAULT_CURRENCY,
                'adminLink'      => $this->adminLink,
                'canExport'      => function_exists('auth') && (bool) auth()->user()?->can(ReportConstants::PERMISSION_EXPORT),
            ];
        });
    }

    /**
     * Top 5 customers, Top 5 items (line-total basis, excl. VAT), and Sales Engineer leaderboard (incl. VAT).
     *
     * @return array<string, mixed>
     */
    public function getTopPerformersData(
        ReportFilter $filter,
        bool $canViewAll = true,
        ?int $currentUserId = null,
        bool $noCache = false,
    ): array {
        $canViewClient = function_exists('auth') && (bool) auth()->user()?->can('clients.view');
        $cacheKey      = $filter->cacheKey(
            'top_performers_' . ($canViewClient ? 'vc1' : 'vc0'),
            $canViewAll,
            $currentUserId,
            array_merge([ReportConstants::DOC_QUOTE], ReportConstants::SALES_DOC_TYPES),
            ReportConstants::REVENUE_BASIS_LINES
        );

        return $this->rememberScoped($cacheKey, $noCache, function () use ($filter, $canViewClient): array {
            $basisTotals  = $this->financialDocumentModel->getSalesBasisReconciliation($filter);
            $totalLineRev = $basisTotals['line_total'];

            $rawCustomers = $this->financialDocumentModel->getTopCustomersByRevenue($filter, 5);
            $topCustomers = [];
            foreach ($rawCustomers as $c) {
                $rev            = (float) ($c['revenue'] ?? 0.0);
                $hashId         = (string) ($c['client_hash_id'] ?? '');
                $topCustomers[] = [
                    'client_name' => function_exists('standardize_name') ? standardize_name($c['client_name'] ?? '') : ($c['client_name'] ?? ''),
                    'doc_count'   => (int) ($c['doc_count'] ?? 0),
                    'revenue'     => $rev,
                    'share_pct'   => $totalLineRev > 0 ? round(($rev / $totalLineRev) * 100, 1) : 0.0,
                    'view_url'    => ($canViewClient && $hashId !== '') ? url_to('customer-show', $hashId) : null,
                ];
            }

            $rawItems = $this->financialDocumentModel->getTopItemsByRevenue($filter, 5);
            $topItems = [];
            foreach ($rawItems as $it) {
                $rev        = (float) ($it['revenue'] ?? 0.0);
                $topItems[] = [
                    'item_code' => (string) ($it['item_code'] ?? ''),
                    'item_name' => (string) ($it['item_name'] ?? ''),
                    'units'     => (float) ($it['units'] ?? 0),
                    'revenue'   => $rev,
                    'share_pct' => $totalLineRev > 0 ? round(($rev / $totalLineRev) * 100, 1) : 0.0,
                ];
            }

            $customerConcentration = isset($topCustomers[0]) && $topCustomers[0]['share_pct'] > 30.0;
            $itemConcentration     = isset($topItems[0]) && $topItems[0]['share_pct'] > 30.0;
            $leaderboard           = $this->financialDocumentModel->getEngineerLeaderboard($filter);

            return [
                'filter'                => $filter,
                'topCustomers'          => $topCustomers,
                'topItems'              => $topItems,
                'customerConcentration' => $customerConcentration,
                'itemConcentration'     => $itemConcentration,
                'leaderboard'           => $leaderboard,
                'totalLineRev'          => $totalLineRev,
                'currency'              => ReportConstants::DEFAULT_CURRENCY,
                'adminLink'             => $this->adminLink,
                'canExport'             => function_exists('auth') && (bool) auth()->user()?->can(ReportConstants::PERMISSION_EXPORT),
            ];
        });
    }

    /**
     * Compact leads summary for the snapshot page (links to full /admin/reports/leads).
     *
     * @return array<string, mixed>
     */
    public function getCompactLeadsData(
        ReportFilter $filter,
        bool $canViewAll = true,
        ?int $currentUserId = null,
        bool $noCache = false,
    ): array {
        $cacheKey = $filter->cacheKey('compact_leads', $canViewAll, $currentUserId);

        return $this->rememberScoped($cacheKey, $noCache, function () use ($filter): array {
            $regions   = $this->reportModel->getClientsByRegion($filter);
            $tractors  = $this->reportModel->getTopItemsByInterest(ReportConstants::ITEM_TRACTORS, 5, $filter);
            $implements = $this->reportModel->getTopItemsByInterest(ReportConstants::ITEM_IMPLEMENTS, 5, $filter);

            $newLeadsCount = array_sum(array_map(static fn (array $r): int => (int) ($r['client_count'] ?? 0), $regions));

            $combinedInterests = array_merge($tractors, $implements);
            usort($combinedInterests, static fn (array $a, array $b): int => ((int) ($b['count_interest'] ?? 0)) <=> ((int) ($a['count_interest'] ?? 0)));

            return [
                'filter'        => $filter,
                'newLeadsCount' => $newLeadsCount,
                'topRegions'    => array_slice($regions, 0, 5),
                'topInterests'  => array_slice($combinedInterests, 0, 5),
                'leadsUrl'      => site_url(ADMIN_AREA . '/reports/leads') . '?' . $filter->queryString(),
            ];
        });
    }

    /**
     * Gathers filtered datasets for the full CRM Leads page (/admin/reports/leads) & Excel Leads sheet.
     *
     * @return array<string, mixed>
     */
    public function getLeadsData(
        ReportFilter $filter,
        bool $canViewAll = true,
        ?int $currentUserId = null,
        bool $noCache = false,
    ): array {
        $canViewClient = function_exists('auth') && (bool) auth()->user()?->can('clients.view');
        $cacheKey      = $filter->cacheKey('leads_' . ($canViewClient ? 'vc1' : 'vc0'), $canViewAll, $currentUserId);

        return $this->rememberScoped($cacheKey, $noCache, function () use ($filter, $canViewClient): array {
            $rawInterests       = $this->clientInterestModel->getCustomerLeadItemInterests($filter);
            $sanitizedInterests = [];

            foreach ($rawInterests as $ci) {
                $clientHashId = $ci['client_hash_id'] ?? '';
                $viewUrl      = ($canViewClient && !empty($clientHashId)) ? url_to('customer-show', $clientHashId) : null;
                $levelRaw     = $ci['interest_level'] ?? '';
                $levelName    = function_exists('getInterestLevelName') ? getInterestLevelName($levelRaw) : ucfirst((string) $levelRaw);

                $sanitizedInterests[] = [
                    'client_name'         => function_exists('standardize_name') ? standardize_name($ci['client_name'] ?? '') : ($ci['client_name'] ?? ''),
                    'phone'               => $ci['phone'] ?? '',
                    'item_title'          => $ci['item_title'] ?? '',
                    'quantity'            => (int) ($ci['quantity'] ?? 0),
                    'interest_level'      => $levelRaw,
                    'interest_level_name' => $levelName,
                    'region_short_title'  => $ci['region_short_title'] ?? '',
                    'view_url'            => $viewUrl,
                ];
            }

            return [
                'filter'                                       => $filter,
                'clientsByRegion'                              => $this->reportModel->getClientsByRegion($filter),
                'clientsBySalesAgent'                          => $this->reportModel->getClientsBySalesAgent($filter),
                'topItemsInterestByTractors'                   => $this->reportModel->getTopItemsByInterest(
                    ReportConstants::ITEM_TRACTORS,
                    ReportConstants::DEFAULT_ITEM_LIMIT,
                    $filter
                ),
                'topItemsInterestByImplements'                 => $this->reportModel->getTopItemsByInterest(
                    ReportConstants::ITEM_IMPLEMENTS,
                    ReportConstants::DEFAULT_ITEM_LIMIT,
                    $filter
                ),
                'topItemsInterestBySpareparts'                 => $this->reportModel->getTopItemsByInterest(
                    ReportConstants::ITEM_SPAREPARTS,
                    ReportConstants::DEFAULT_ITEM_LIMIT,
                    $filter
                ),
                'statusFollowUpVsSalesAgentStackedColumnChart' => $this->reportModel->getStatusFollowUpVsSalesAgentStackedColumnChart(
                    ReportConstants::DEFAULT_STACKED_CHART_LIMIT,
                    $filter
                ),
                'customerInterests'                            => $sanitizedInterests,
                'canViewClient'                                => $canViewClient,
                'currency'                                     => ReportConstants::DEFAULT_CURRENCY,
                'adminLink'                                    => $this->adminLink,
            ];
        });
    }

    /**
     * Gathers financial summary and line chart data for proforma quotes.
     *
     * @return array<string, mixed>
     */
    public function getProformaData(
        ?ReportFilter $filter = null,
        bool $canViewAll = true,
        ?int $currentUserId = null,
        bool $noCache = false,
    ): array {
        $filter  ??= ReportFilter::default($canViewAll, $currentUserId);
        $cacheKey  = $filter->cacheKey('proforma', $canViewAll, $currentUserId, [ReportConstants::DOC_QUOTE], ReportConstants::REVENUE_BASIS_HEADLINE);

        return $this->rememberScoped($cacheKey, $noCache, function () use ($filter): array {
            $metrics       = $this->financialSummaryService->getRangeMetrics(ReportConstants::DOC_QUOTE, $filter);
            $chartDataJson = $this->financialSummaryService->getFilteredChartDataJson(
                [ReportConstants::DOC_QUOTE],
                ReportConstants::CHART_LABEL_PROFORMA,
                $filter
            );

            return [
                'filter'                         => $filter,
                'rangeMetrics'                   => $metrics,
                'grouping'                       => $filter->grouping(),
                'todaySum'                       => $metrics['today'] ?? 0.0,
                'past7DaysSum'                   => 0.0,
                'past30DaysSum'                  => 0.0,
                'past90DaysSum'                  => $metrics['total'],
                'financialDocumentLineChartData' => $chartDataJson,
                'currency'                       => ReportConstants::DEFAULT_CURRENCY,
                'adminLink'                      => $this->adminLink,
            ];
        });
    }

    /**
     * Gathers financial summary and line chart data for cash and credit sales invoices.
     *
     * @return array<string, mixed>
     */
    public function getSalesData(
        ?ReportFilter $filter = null,
        bool $canViewAll = true,
        ?int $currentUserId = null,
        bool $noCache = false,
    ): array {
        $filter  ??= ReportFilter::default($canViewAll, $currentUserId);
        $cacheKey  = $filter->cacheKey('sales', $canViewAll, $currentUserId, ReportConstants::SALES_DOC_TYPES, ReportConstants::REVENUE_BASIS_HEADLINE);

        return $this->rememberScoped($cacheKey, $noCache, function () use ($filter): array {
            $metrics       = $this->financialSummaryService->getRangeMetrics(ReportConstants::SALES_DOC_TYPES, $filter);
            $chartDataJson = $this->financialSummaryService->getFilteredChartDataJson(
                ReportConstants::SALES_DOC_TYPES,
                ReportConstants::CHART_LABEL_SALES,
                $filter
            );

            return [
                'filter'                         => $filter,
                'rangeMetrics'                   => $metrics,
                'grouping'                       => $filter->grouping(),
                'todaySum'                       => $metrics['today'] ?? 0.0,
                'past7DaysSum'                   => 0.0,
                'past30DaysSum'                  => 0.0,
                'past90DaysSum'                  => $metrics['total'],
                'financialDocumentLineChartData' => $chartDataJson,
                'currency'                       => ReportConstants::DEFAULT_CURRENCY,
                'adminLink'                      => $this->adminLink,
            ];
        });
    }

    /**
     * Dev-only reconciliation payload comparing KPI totals, chart point sums, line vs headline basis, and SQL.
     *
     * @return array<string, mixed>
     */
    public function getDebugTotals(
        ReportFilter $filter,
        bool $canViewAll,
        ?int $currentUserId,
    ): array {
        $db = \Config\Database::connect();

        $proformaMetrics  = $this->financialSummaryService->getRangeMetrics(ReportConstants::DOC_QUOTE, $filter);
        $proformaSql      = (string) $db->getLastQuery()?->getQuery();
        $proformaChart    = $this->financialSummaryService->getFilteredChartData([ReportConstants::DOC_QUOTE], ReportConstants::CHART_LABEL_PROFORMA, $filter);
        $proformaChartSql = (string) $db->getLastQuery()?->getQuery();
        $proformaChartSum = array_sum(array_map(static fn (array $r): float => (float) $r[1], array_slice($proformaChart, 1)));
        $legacyProforma90 = $this->financialSummaryService->getPeriodSums(ReportConstants::DOC_QUOTE);

        $salesMetrics  = $this->financialSummaryService->getRangeMetrics(ReportConstants::SALES_DOC_TYPES, $filter);
        $salesSql      = (string) $db->getLastQuery()?->getQuery();
        $salesChart    = $this->financialSummaryService->getFilteredChartData(ReportConstants::SALES_DOC_TYPES, ReportConstants::CHART_LABEL_SALES, $filter);
        $salesChartSql = (string) $db->getLastQuery()?->getQuery();
        $salesChartSum = array_sum(array_map(static fn (array $r): float => (float) $r[1], array_slice($salesChart, 1)));
        $legacySales90 = $this->financialSummaryService->getPeriodSums(ReportConstants::SALES_DOC_TYPES);

        $basisDiff = $this->financialDocumentModel->getSalesBasisReconciliation($filter);
        $salesMix  = $this->getSalesMixData($filter, $canViewAll, $currentUserId, true);
        $catTotal  = array_sum(array_map(static fn (array $r): float => (float) $r['revenue'], $salesMix['categories']));
        $regTotal  = array_sum(array_map(static fn (array $r): float => (float) $r['revenue'], $salesMix['allRegions']));

        return [
            'effectiveFilter' => [
                'dateFrom'     => $filter->dateFrom,
                'dateTo'       => $filter->dateTo,
                'exclusiveEnd' => $filter->exclusiveEndDate(),
                'rangeDays'    => $filter->rangeDays(),
                'grouping'     => $filter->grouping(),
                'userIds'      => $filter->userIds,
                'canViewAll'   => $canViewAll,
            ],
            'cacheKeys' => [
                'proforma' => $filter->cacheKey('proforma', $canViewAll, $currentUserId, [ReportConstants::DOC_QUOTE], ReportConstants::REVENUE_BASIS_HEADLINE),
                'sales'    => $filter->cacheKey('sales', $canViewAll, $currentUserId, ReportConstants::SALES_DOC_TYPES, ReportConstants::REVENUE_BASIS_HEADLINE),
                'salesMix' => $filter->cacheKey('sales_mix', $canViewAll, $currentUserId, ReportConstants::SALES_DOC_TYPES, ReportConstants::REVENUE_BASIS_LINES),
            ],
            'basisReconciliation' => [
                'headlineGrandTotal' => $basisDiff['grand_total'],
                'lineSubTotal'       => $basisDiff['line_total'],
                'taxAmount'          => $basisDiff['tax_total'],
                'difference'         => round($basisDiff['grand_total'] - $basisDiff['line_total'], 2),
                'categorySum'        => $catTotal,
                'regionSum'          => $regTotal,
            ],
            'sections' => [
                'proforma' => [
                    'kpiTotal'     => $proformaMetrics['total'],
                    'docCount'     => $proformaMetrics['docCount'],
                    'dailyAvg'     => $proformaMetrics['dailyAverage'],
                    'changePct'    => $proformaMetrics['changePct'],
                    'chartSum'     => $proformaChartSum,
                    'chartPoints'  => max(0, count($proformaChart) - 1),
                    'legacy90d'    => $legacyProforma90,
                    'sqlAggregate' => $proformaSql,
                    'sqlChart'     => $proformaChartSql,
                ],
                'sales' => [
                    'kpiTotal'     => $salesMetrics['total'],
                    'docCount'     => $salesMetrics['docCount'],
                    'dailyAvg'     => $salesMetrics['dailyAverage'],
                    'changePct'    => $salesMetrics['changePct'],
                    'chartSum'     => $salesChartSum,
                    'chartPoints'  => max(0, count($salesChart) - 1),
                    'legacy90d'    => $legacySales90,
                    'sqlAggregate' => $salesSql,
                    'sqlChart'     => $salesChartSql,
                ],
            ],
        ];
    }

    public function getWidgetData(): array
    {
        $summaryData = method_exists($this->reportModel, 'getSummaryData')
            ? $this->reportModel->getSummaryData()
            : [];

        return ['reports' => $summaryData];
    }

    public function getClientsByRegion(?ReportFilter $filter = null): array
    {
        return ['clientsByRegion' => $this->reportModel->getClientsByRegion($filter)];
    }

    public function getDetailedClientsByRegion(?ReportFilter $filter = null): array
    {
        return ['detailedClientsByRegion' => $this->reportModel->getDetailedClientsByRegion($filter)];
    }

    /**
     * Formats a concise human-readable summary of the active date range and engineers.
     *
     * @param array<int, array{id: int, full_name: string}> $salesEngineers
     */
    public function buildFilterSummaryLabel(
        ReportFilter $filter,
        array $salesEngineers,
        bool $canViewAll,
        ?int $currentUserId = null,
    ): string {
        $tz   = new DateTimeZone(ReportConstants::TIMEZONE);
        $from = DateTimeImmutable::createFromFormat('!Y-m-d', $filter->dateFrom, $tz);
        $to   = DateTimeImmutable::createFromFormat('!Y-m-d', $filter->dateTo, $tz);

        $rangeLabel = ($from && $to)
            ? $from->format('M j, Y') . ' – ' . $to->format('M j, Y')
            : $filter->dateFrom . ' – ' . $filter->dateTo;

        if (!$canViewAll) {
            $userLabel = lang('Reports.myDataOnly');
            foreach ($salesEngineers as $eng) {
                if ((int) $eng['id'] === (int) $currentUserId) {
                    $userLabel = $eng['full_name'];
                    break;
                }
            }

            return $rangeLabel . ' • ' . $userLabel;
        }

        if ($filter->userIds === []) {
            return $rangeLabel . ' • ' . lang('Reports.allSalesEngineers');
        }

        $nameMap = [];
        foreach ($salesEngineers as $eng) {
            $nameMap[(int) $eng['id']] = $eng['full_name'];
        }

        $selectedNames = [];
        foreach ($filter->userIds as $uid) {
            if (isset($nameMap[$uid])) {
                $selectedNames[] = $nameMap[$uid];
            }
        }

        if ($selectedNames === []) {
            return $rangeLabel . ' • ' . lang('Reports.allSalesEngineers');
        }

        $count      = count($selectedNames);
        $usersLabel = $count <= 2
            ? implode(', ', $selectedNames)
            : sprintf(lang('Reports.selectedEngineersCount'), $count);

        return $rangeLabel . ' • ' . $usersLabel;
    }
}
