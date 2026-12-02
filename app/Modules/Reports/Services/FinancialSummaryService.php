<?php

declare(strict_types=1);

namespace App\Modules\Reports\Services;

use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\Reports\Config\ReportConstants;
use App\Modules\Reports\ValueObjects\ReportFilter;
use DateInterval;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Service responsible for calculating financial document period totals
 * and formatting chart trend datasets.
 */
class FinancialSummaryService
{
    protected FinancialDocumentModel $financialDocumentModel;

    public function __construct(?FinancialDocumentModel $financialDocumentModel = null)
    {
        $this->financialDocumentModel = $financialDocumentModel ?? model(FinancialDocumentModel::class);
    }

    /**
     * Legacy rolling period sums (kept for backward compatibility).
     *
     * @param string|array<string> $types Document type or list of document types.
     * @return array{today: float, past7Days: float, past30Days: float, past90Days: float}
     */
    public function getPeriodSums(string|array $types): array
    {
        return [
            'today'      => (float) $this->financialDocumentModel->sumFinancialDocumentToday($types),
            'past7Days'  => (float) $this->financialDocumentModel->sumFinancialDocumentPast7Days($types),
            'past30Days' => (float) $this->financialDocumentModel->sumFinancialDocumentPast30Days($types),
            'past90Days' => (float) $this->financialDocumentModel->sumFinancialDocumentPast90Days($types),
        ];
    }

    /**
     * Calculates range-based financial KPIs: total, daily average, document count,
     * change vs previous period of identical length, and optional today's sum.
     *
     * @param string|array<string> $types
     * @return array{
     *     total: float,
     *     dailyAverage: float,
     *     docCount: int,
     *     changePct: float|null,
     *     previousTotal: float,
     *     today: float|null,
     *     rangeDays: int
     * }
     */
    public function getRangeMetrics(string|array $types, ReportFilter $filter): array
    {
        $current = $this->financialDocumentModel->getPeriodAggregate(
            $types,
            $filter->dateFrom,
            $filter->exclusiveEndDate(),
            $filter->userIds
        );

        $prevPeriod = $filter->previousPeriod();
        $previous   = $this->financialDocumentModel->getPeriodAggregate(
            $types,
            $prevPeriod['from'],
            $prevPeriod['exclusiveEnd'],
            $filter->userIds
        );

        $days         = $filter->rangeDays();
        $total        = $current['total_amount'];
        $prevTotal    = $previous['total_amount'];
        $dailyAverage = $days > 0 ? ($total / $days) : 0.0;

        $changePct = null;
        if ($previous['doc_count'] > 0 && $prevTotal > 0.0) {
            $changePct = round((($total - $prevTotal) / $prevTotal) * 100, 1);
        }

        $todaySum = null;
        if ($filter->includesToday()) {
            $tz    = new DateTimeZone(ReportConstants::TIMEZONE);
            $today = new DateTimeImmutable('today', $tz);
            $tom   = $today->add(new DateInterval('P1D'));

            $todayAgg = $this->financialDocumentModel->getPeriodAggregate(
                $types,
                $today->format('Y-m-d'),
                $tom->format('Y-m-d'),
                $filter->userIds
            );
            $todaySum = $todayAgg['total_amount'];
        }

        return [
            'total'         => $total,
            'dailyAverage'  => $dailyAverage,
            'docCount'      => $current['doc_count'],
            'changePct'     => $changePct,
            'previousTotal' => $prevTotal,
            'today'         => $todaySum,
            'rangeDays'     => $days,
        ];
    }

    /**
     * Computes "same days last month" comparison when the filter is This month.
     *
     * @param string|array<string> $types
     * @return array{total: float, docCount: int, changePct: float|null, from: string, to: string}|null
     */
    public function getSameDaysLastMonthComparison(string|array $types, ReportFilter $filter, float $currentTotal): ?array
    {
        if (!$filter->isThisMonth()) {
            return null;
        }

        $prev = $filter->sameDaysLastMonth();
        $agg  = $this->financialDocumentModel->getPeriodAggregate(
            $types,
            $prev['from'],
            $prev['exclusiveEnd'],
            $filter->userIds
        );

        $prevTotal = $agg['total_amount'];
        $changePct = ($agg['doc_count'] > 0 && $prevTotal > 0.0)
            ? round((($currentTotal - $prevTotal) / $prevTotal) * 100, 1)
            : null;

        return [
            'total'     => $prevTotal,
            'docCount'  => $agg['doc_count'],
            'changePct' => $changePct,
            'from'      => $prev['from'],
            'to'        => $prev['to'],
        ];
    }

    /**
     * Generates a 2D array formatted for Google Charts with missing buckets zero-filled.
     *
     * @param array<string>|string $types
     * @return array<int, array{0: string, 1: float|string}>
     */
    public function getFilteredChartData(
        array|string $types,
        string $amountLabel,
        ReportFilter $filter,
    ): array {
        $records   = $this->financialDocumentModel->getTrendDataFiltered($types, $filter);
        $chartData = [
            [ReportConstants::CHART_COL_DATE, $amountLabel],
        ];

        if ($records === []) {
            return $chartData;
        }

        $bucketMap = [];
        foreach ($records as $row) {
            $bucketMap[(string) $row['bucket']] = (float) ($row['total_amount'] ?? 0.0);
        }

        $tz       = new DateTimeZone(ReportConstants::TIMEZONE);
        $from     = DateTimeImmutable::createFromFormat('!Y-m-d', $filter->dateFrom, $tz);
        $to       = DateTimeImmutable::createFromFormat('!Y-m-d', $filter->dateTo, $tz);
        $grouping = $filter->grouping();

        if (!$from || !$to) {
            return $chartData;
        }

        if ($grouping === 'month') {
            $cursor = $from->modify('first day of this month');
            $end    = $to->modify('first day of this month');
            $step   = new DateInterval('P1M');
        } elseif ($grouping === 'week') {
            // Align to Monday (ISO week start, matching MySQL WEEKDAY())
            $fromDow = (int) $from->format('N') - 1;
            $toDow   = (int) $to->format('N') - 1;
            $cursor  = $from->sub(new DateInterval("P{$fromDow}D"));
            $end     = $to->sub(new DateInterval("P{$toDow}D"));
            $step    = new DateInterval('P7D');
        } else {
            $cursor = $from;
            $end    = $to;
            $step   = new DateInterval('P1D');
        }

        while ($cursor <= $end) {
            $key         = $cursor->format('Y-m-d');
            $chartData[] = [$key, $bucketMap[$key] ?? 0.0];
            $cursor      = $cursor->add($step);
        }

        return $chartData;
    }

    /**
     * Generates the JSON string representation of filtered chart data.
     *
     * @param array<string>|string $types
     */
    public function getFilteredChartDataJson(
        array|string $types,
        string $amountLabel,
        ReportFilter $filter,
    ): string {
        return json_encode(
            $this->getFilteredChartData($types, $amountLabel, $filter),
            JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT
        );
    }

    /**
     * Legacy method retained for backward compatibility.
     *
     * @param array<string>|string $types
     * @return array<int, array{0: string, 1: float|string}>
     */
    public function getChartData(array|string $types, string $amountLabel): array
    {
        return $this->getFilteredChartData($types, $amountLabel, ReportFilter::default());
    }

    /**
     * Legacy method retained for backward compatibility.
     *
     * @param array<string>|string $types
     */
    public function getChartDataJson(array|string $types, string $amountLabel): string
    {
        return $this->getFilteredChartDataJson($types, $amountLabel, ReportFilter::default());
    }
}
