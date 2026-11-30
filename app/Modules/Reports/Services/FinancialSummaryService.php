<?php

declare(strict_types=1);

namespace App\Modules\Reports\Services;

use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\Reports\Config\ReportConstants;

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
     * Calculates financial sums for Today, Past 7 Days, Past 30 Days, and Past 90 Days.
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
     * Generates a 2D array formatted for Google Line Charts from financial document records.
     *
     * Format: [['Date', $amountLabel], ['2026-01-01', 1234.50], ...]
     *
     * @param array<string>|string $types
     * @param string               $amountLabel Column header for the amount axis.
     * @return array<int, array{0: string, 1: float|string}>
     */
    public function getChartData(array|string $types, string $amountLabel): array
    {
        $documentTypes = (array) $types;
        $records       = $this->financialDocumentModel->getChartDataByType($documentTypes);

        $chartData = [
            [ReportConstants::CHART_COL_DATE, $amountLabel],
        ];

        foreach ($records as $record) {
            $chartData[] = [
                (string) $record->date,
                (float) ($record->grand_total_amount ?? 0.0),
            ];
        }

        return $chartData;
    }

    /**
     * Generates the JSON string representation of chart data ready for view injection.
     *
     * @param array<string>|string $types
     * @param string               $amountLabel Column header for the amount axis.
     * @return string JSON-encoded chart data array.
     */
    public function getChartDataJson(array|string $types, string $amountLabel): string
    {
        return json_encode($this->getChartData($types, $amountLabel), JSON_THROW_ON_ERROR);
    }
}
