<?php
/**
 * THSys ERP — Reports Sales Invoices Sub-Snapshot (HTMX Fragment)
 */
echo view('App\Modules\Reports\Views\partials\_financial_panel', [
    'rangeMetrics'                   => $rangeMetrics ?? [],
    'grouping'                       => $grouping ?? 'day',
    'financialDocumentLineChartData' => $financialDocumentLineChartData ?? '[]',
    'currency'                       => $currency ?? 'ETB',
    'chartId'                        => 'financial_document_sales_linechart_material',
    'chartTitle'                     => lang('Reports.salesOverTime'),
    'docSubtitle'                    => lang('Reports.approvedInvoicesInRange'),
], ['saveData' => false]);
