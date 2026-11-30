<?php

declare(strict_types=1);

namespace App\Modules\Reports\Services;

use App\Modules\Clients\Models\ClientInterestModel;
use App\Modules\Reports\Config\ReportConstants;
use App\Modules\Reports\Models\ReportModel;

/**
 * Report service handling data orchestration, aggregation, and view payload preparation.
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
     * Gathers all datasets required for the main reports snapshot view.
     *
     * @return array<string, mixed>
     */
    public function getSnapshotData(): array
    {
        $quoteSums     = $this->financialSummaryService->getPeriodSums(ReportConstants::DOC_QUOTE);
        $canViewClient = (bool) auth()->user()?->can('clients.view');
        $rawInterests  = $this->clientInterestModel->getCustomerLeadItemInterests();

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
            'clientsByRegion'                              => $this->reportModel->getClientsByRegion(),
            'clientsBySalesAgent'                           => $this->reportModel->getClientsBySalesAgent(),
            'topItemsInterestByTractors'                    => $this->reportModel->getTopItemsByInterest(
                ReportConstants::ITEM_TRACTORS,
                ReportConstants::DEFAULT_ITEM_LIMIT
            ),
            'topItemsInterestByImplements'                  => $this->reportModel->getTopItemsByInterest(
                ReportConstants::ITEM_IMPLEMENTS,
                ReportConstants::DEFAULT_ITEM_LIMIT
            ),
            'topItemsInterestBySpareparts'                  => $this->reportModel->getTopItemsByInterest(
                ReportConstants::ITEM_SPAREPARTS,
                ReportConstants::DEFAULT_ITEM_LIMIT
            ),
            'statusFollowUpVsSalesAgentStackedColumnChart'  => $this->reportModel->getStatusFollowUpVsSalesAgentStackedColumnChart(
                ReportConstants::DEFAULT_STACKED_CHART_LIMIT
            ),
            'customerInterests'                             => $sanitizedInterests,
            'canViewClient'                                 => $canViewClient,
            'todaySum'                                      => $quoteSums['today'],
            'past7DaysSum'                                  => $quoteSums['past7Days'],
            'past30DaysSum'                                 => $quoteSums['past30Days'],
            'past90DaysSum'                                 => $quoteSums['past90Days'],
            'currency'                                      => ReportConstants::DEFAULT_CURRENCY,
            'adminLink'                                     => $this->adminLink,
        ];
    }

    /**
     * Gathers financial summary and line chart data for proforma quotes.
     *
     * @return array<string, mixed>
     */
    public function getProformaData(): array
    {
        $quoteSums      = $this->financialSummaryService->getPeriodSums(ReportConstants::DOC_QUOTE);
        $chartDataJson  = $this->financialSummaryService->getChartDataJson(
            [ReportConstants::DOC_QUOTE],
            ReportConstants::CHART_LABEL_PROFORMA
        );

        return [
            'todaySum'                       => $quoteSums['today'],
            'past7DaysSum'                   => $quoteSums['past7Days'],
            'past30DaysSum'                  => $quoteSums['past30Days'],
            'past90DaysSum'                  => $quoteSums['past90Days'],
            'financialDocumentLineChartData' => $chartDataJson,
            'currency'                       => ReportConstants::DEFAULT_CURRENCY,
            'adminLink'                      => $this->adminLink,
        ];
    }

    /**
     * Gathers financial summary and line chart data for cash and credit sales invoices.
     *
     * @return array<string, mixed>
     */
    public function getSalesData(): array
    {
        $salesSums      = $this->financialSummaryService->getPeriodSums(ReportConstants::SALES_DOC_TYPES);
        $chartDataJson  = $this->financialSummaryService->getChartDataJson(
            ReportConstants::SALES_DOC_TYPES,
            ReportConstants::CHART_LABEL_SALES
        );

        return [
            'todaySum'                       => $salesSums['today'],
            'past7DaysSum'                   => $salesSums['past7Days'],
            'past30DaysSum'                  => $salesSums['past30Days'],
            'past90DaysSum'                  => $salesSums['past90Days'],
            'financialDocumentLineChartData' => $chartDataJson,
            'currency'                       => ReportConstants::DEFAULT_CURRENCY,
            'adminLink'                      => $this->adminLink,
        ];
    }

    /**
     * Retrieves summary widget data.
     *
     * Note: ReportModel currently lacks getSummaryData(), so this handles it safely.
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
    public function getClientsByRegion(): array
    {
        return [
            'clientsByRegion' => $this->reportModel->getClientsByRegion(),
        ];
    }

    /**
     * Retrieves detailed client information with region data.
     *
     * @return array{detailedClientsByRegion: array}
     */
    public function getDetailedClientsByRegion(): array
    {
        return [
            'detailedClientsByRegion' => $this->reportModel->getDetailedClientsByRegion(),
        ];
    }
}
