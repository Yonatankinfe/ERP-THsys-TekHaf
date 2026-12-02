<?php
/**
 * THSys ERP — Reports Proforma Sub-Snapshot (HTMX Fragment)
 */
echo view('App\Modules\Reports\Views\partials\_financial_panel', [
    'rangeMetrics'                   => $rangeMetrics ?? [],
    'grouping'                       => $grouping ?? 'day',
    'financialDocumentLineChartData' => $financialDocumentLineChartData ?? '[]',
    'currency'                       => $currency ?? 'ETB',
    'chartId'                        => 'financial_document_linechart_material',
    'chartTitle'                     => lang('Reports.proformasOverTime'),
    'docSubtitle'                    => lang('Reports.approvedQuotesInRange'),
], ['saveData' => false]);
