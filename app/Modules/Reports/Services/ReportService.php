<?php

declare(strict_types=1);

namespace App\Modules\Reports\Services;

use App\Modules\Clients\Models\ClientInterestModel;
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
    protected string $adminLink;

    public function __construct(
        ?ReportModel $reportModel = null,
        ?ClientInterestModel $clientInterestModel = null,
        ?FinancialSummaryService $financialSummaryService = null,
        ?string $adminLink = null,
    ) {
        $this->reportModel             = $reportModel ?? model(ReportModel::class);
        $this->clientInterestModel     = $clientInterestModel ?? model(ClientInterestModel::class);
        $this->financialSummaryService = $financialSummaryService ?? new FinancialSummaryService();
        $this->adminLink               = $adminLink ?? site_url(ADMIN_AREA . '/reports/');
    }

    /**
     * Returns active Sales Engineers (group: salesrepresentative).
     *
     * @return array<int, array{id: int, full_name: string}>
     */
    public function getSalesEngineers(): array
    {
        return cache()->remember(
            'reports_sales_engineers_list',
            ReportConstants::CACHE_TTL_SECONDS,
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
     * Gathers all datasets required for the main reports snapshot view.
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
        $leadsData       = $this->getLeadsData($filter, $canViewAll, $currentUserId, $noCache);
        $quoteMetrics    = $this->financialSummaryService->getRangeMetrics(ReportConstants::DOC_QUOTE, $filter);

        return array_merge($leadsData, [
            'filter'             => $filter,
            'canViewAll'         => $canViewAll,
            'currentUserId'      => $currentUserId,
            'salesEngineers'     => $salesEngineers,
            'filterSummaryLabel' => $this->buildFilterSummaryLabel($filter, $salesEngineers, $canViewAll, $currentUserId),
            'rangeMetrics'       => $quoteMetrics,
            'todaySum'           => $quoteMetrics['today'] ?? 0.0,
            'past7DaysSum'       => 0.0,
            'past30DaysSum'      => 0.0,
            'past90DaysSum'      => $quoteMetrics['total'],
            'currency'           => ReportConstants::DEFAULT_CURRENCY,
            'adminLink'          => $this->adminLink,
        ]);
    }

    /**
     * Gathers filtered datasets for Section 2 (Customer Leads & Pipeline) and Section 3 (DataTable).
     *
     * @return array<string, mixed>
     */
    public function getLeadsData(
        ReportFilter $filter,
        bool $canViewAll = true,
        ?int $currentUserId = null,
        bool $noCache = false,
    ): array {
        $canViewClient = (bool) auth()->user()?->can('clients.view');
        $cacheKey      = $filter->cacheKey('leads_' . ($canViewClient ? 'vc1' : 'vc0'), $canViewAll, $currentUserId);

        $resolver = function () use ($filter, $canViewClient): array {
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
        };

        if ($noCache && ENVIRONMENT !== 'production') {
            return $resolver();
        }

        return cache()->remember($cacheKey, ReportConstants::CACHE_TTL_SECONDS, $resolver);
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
        $filter ??= ReportFilter::default($canViewAll, $currentUserId);
        $cacheKey = $filter->cacheKey('proforma', $canViewAll, $currentUserId);

        $resolver = function () use ($filter): array {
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
        };

        if ($noCache && ENVIRONMENT !== 'production') {
            return $resolver();
        }

        return cache()->remember($cacheKey, ReportConstants::CACHE_TTL_SECONDS, $resolver);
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
        $filter ??= ReportFilter::default($canViewAll, $currentUserId);
        $cacheKey = $filter->cacheKey('sales', $canViewAll, $currentUserId);

        $resolver = function () use ($filter): array {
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
        };

        if ($noCache && ENVIRONMENT !== 'production') {
            return $resolver();
        }

        return cache()->remember($cacheKey, ReportConstants::CACHE_TTL_SECONDS, $resolver);
    }

    /**
     * Dev-only reconciliation payload comparing KPI totals, chart point sums, SQL, and legacy sums.
     *
     * @return array<string, mixed>
     */
    public function getDebugTotals(
        ReportFilter $filter,
        bool $canViewAll,
        ?int $currentUserId,
    ): array {
        $db = \Config\Database::connect();

        $proformaMetrics = $this->financialSummaryService->getRangeMetrics(ReportConstants::DOC_QUOTE, $filter);
        $proformaSql     = (string) $db->getLastQuery()?->getQuery();
        $proformaChart   = $this->financialSummaryService->getFilteredChartData([ReportConstants::DOC_QUOTE], ReportConstants::CHART_LABEL_PROFORMA, $filter);
        $proformaChartSql = (string) $db->getLastQuery()?->getQuery();
        $proformaChartSum = array_sum(array_map(static fn (array $r): float => (float) $r[1], array_slice($proformaChart, 1)));
        $legacyProforma90 = $this->financialSummaryService->getPeriodSums(ReportConstants::DOC_QUOTE);

        $salesMetrics  = $this->financialSummaryService->getRangeMetrics(ReportConstants::SALES_DOC_TYPES, $filter);
        $salesSql      = (string) $db->getLastQuery()?->getQuery();
        $salesChart    = $this->financialSummaryService->getFilteredChartData(ReportConstants::SALES_DOC_TYPES, ReportConstants::CHART_LABEL_SALES, $filter);
        $salesChartSql = (string) $db->getLastQuery()?->getQuery();
        $salesChartSum = array_sum(array_map(static fn (array $r): float => (float) $r[1], array_slice($salesChart, 1)));
        $legacySales90 = $this->financialSummaryService->getPeriodSums(ReportConstants::SALES_DOC_TYPES);

        $regions = $this->reportModel->getClientsByRegion($filter);
        $regionsSql = (string) $db->getLastQuery()?->getQuery();
        $agents = $this->reportModel->getClientsBySalesAgent($filter);
        $agentsSql = (string) $db->getLastQuery()?->getQuery();
        $tractors = $this->reportModel->getTopItemsByInterest(ReportConstants::ITEM_TRACTORS, ReportConstants::DEFAULT_ITEM_LIMIT, $filter);
        $tractorsSql = (string) $db->getLastQuery()?->getQuery();
        $implements = $this->reportModel->getTopItemsByInterest(ReportConstants::ITEM_IMPLEMENTS, ReportConstants::DEFAULT_ITEM_LIMIT, $filter);
        $followUps = $this->reportModel->getStatusFollowUpVsSalesAgentStackedColumnChart(ReportConstants::DEFAULT_STACKED_CHART_LIMIT, $filter);
        $followUpsSql = (string) $db->getLastQuery()?->getQuery();
        $interests = $this->clientInterestModel->getCustomerLeadItemInterests($filter);
        $interestsSql = (string) $db->getLastQuery()?->getQuery();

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
                'proforma' => $filter->cacheKey('proforma', $canViewAll, $currentUserId),
                'sales'    => $filter->cacheKey('sales', $canViewAll, $currentUserId),
                'leads'    => $filter->cacheKey('leads_vc1', $canViewAll, $currentUserId),
            ],
            'sections' => [
                'proforma' => [
                    'kpiTotal'    => $proformaMetrics['total'],
                    'docCount'    => $proformaMetrics['docCount'],
                    'dailyAvg'    => $proformaMetrics['dailyAverage'],
                    'changePct'   => $proformaMetrics['changePct'],
                    'chartSum'    => $proformaChartSum,
                    'chartPoints' => max(0, count($proformaChart) - 1),
                    'legacy90d'   => $legacyProforma90,
                    'sqlAggregate'=> $proformaSql,
                    'sqlChart'    => $proformaChartSql,
                ],
                'sales' => [
                    'kpiTotal'    => $salesMetrics['total'],
                    'docCount'    => $salesMetrics['docCount'],
                    'dailyAvg'    => $salesMetrics['dailyAverage'],
                    'changePct'   => $salesMetrics['changePct'],
                    'chartSum'    => $salesChartSum,
                    'chartPoints' => max(0, count($salesChart) - 1),
                    'legacy90d'   => $legacySales90,
                    'sqlAggregate'=> $salesSql,
                    'sqlChart'    => $salesChartSql,
                ],
                'clientsByRegion' => [
                    'rowCount' => count($regions),
                    'total'    => array_sum(array_map(static fn (array $r): int => (int) ($r['client_count'] ?? 0), $regions)),
                    'sql'      => $regionsSql,
                ],
                'clientsBySalesAgent' => [
                    'rowCount' => count($agents),
                    'total'    => array_sum(array_map(static fn (array $r): int => (int) ($r['client_count'] ?? 0), $agents)),
                    'sql'      => $agentsSql,
                ],
                'topTractors' => [
                    'rowCount' => count($tractors),
                    'total'    => array_sum(array_map(static fn (array $r): int => (int) ($r['count_interest'] ?? 0), $tractors)),
                    'sql'      => $tractorsSql,
                ],
                'topImplements' => [
                    'rowCount' => count($implements),
                    'total'    => array_sum(array_map(static fn (array $r): int => (int) ($r['count_interest'] ?? 0), $implements)),
                ],
                'statusFollowUp' => [
                    'rowCount' => count($followUps),
                    'total'    => array_sum(array_map(static fn (array $r): int => (int) ($r['count_status'] ?? 0), $followUps)),
                    'sql'      => $followUpsSql,
                ],
                'customerInterests' => [
                    'rowCount' => count($interests),
                    'sql'      => $interestsSql,
                ],
            ],
        ];
    }

    /**
     * Retrieves summary widget data.
     *
     * @return array{reports: mixed}
     */
    public function getWidgetData(): array
    {
        $summaryData = method_exists($this->reportModel, 'getSummaryData')
            ? $this->reportModel->getSummaryData()
            : [];

        return [
            'reports' => $summaryData,
        ];
    }

    /**
     * Retrieves client count grouped by region.
     *
     * @return array{clientsByRegion: array}
     */
    public function getClientsByRegion(?ReportFilter $filter = null): array
    {
        return [
            'clientsByRegion' => $this->reportModel->getClientsByRegion($filter),
        ];
    }

    /**
     * Retrieves detailed client information with region data.
     *
     * @return array{detailedClientsByRegion: array}
     */
    public function getDetailedClientsByRegion(?ReportFilter $filter = null): array
    {
        return [
            'detailedClientsByRegion' => $this->reportModel->getDetailedClientsByRegion($filter),
        ];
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

        $count = count($selectedNames);
        $usersLabel = $count <= 2
            ? implode(', ', $selectedNames)
            : sprintf(lang('Reports.selectedEngineersCount'), $count);

        return $rangeLabel . ' • ' . $usersLabel;
    }
}
