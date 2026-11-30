<?php
/**
 * THSys ERP — Reports Sales Invoices Sub-Snapshot (HTMX Fragment)
 *
 * @var float  $todaySum                       Grand total sum for today's sales invoices
 * @var float  $past7DaysSum                   Grand total sum for past 7 days
 * @var float  $past30DaysSum                  Grand total sum for past 30 days
 * @var float  $past90DaysSum                  Grand total sum for past 90 days
 * @var string $financialDocumentLineChartData JSON-encoded array for Google Charts
 * @var string $currency                       Currency symbol / code
 * @var string $adminLink                      Admin base URL
 */
$currency = $currency ?? 'ETB';
?>

<!-- KPI Metric Cards Row -->
<div class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'    => lang('Reports.today'),
            'value'    => $todaySum ?? 0.0,
            'currency' => $currency,
            'icon'     => 'far fa-calendar',
            'subtitle' => lang('Reports.todaySalesInvoices'),
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'    => lang('FinancialDocuments.labelPast7Days'),
            'value'    => $past7DaysSum ?? 0.0,
            'currency' => $currency,
            'icon'     => 'far fa-calendar-check',
            'subtitle' => lang('Reports.last7DaysRolling'),
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'    => lang('FinancialDocuments.labelPast30Days'),
            'value'    => $past30DaysSum ?? 0.0,
            'currency' => $currency,
            'icon'     => 'far fa-calendar-days',
            'subtitle' => lang('Reports.last30DaysRolling'),
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'    => lang('FinancialDocuments.labelPast90Days'),
            'value'    => $past90DaysSum ?? 0.0,
            'currency' => $currency,
            'icon'     => 'far fa-clock',
            'subtitle' => lang('Reports.quarterlyPerformance'),
        ]) ?>
    </div>
</div>

<!-- Trend Line Chart -->
<div class="erp-chart-viewport">
    <div id="financial_document_sales_linechart_material"
         class="w-100 erp-chart-h-lg"
         role="img"
         aria-label="<?= lang('Reports.salesOverTime') ?>">
    </div>
</div>

<script>
(function() {
    if (window.ReportManager) {
        window.ReportManager.renderLineTrendChart(
            'financial_document_sales_linechart_material',
            <?= $financialDocumentLineChartData ?>,
            <?= json_encode(lang('Reports.salesOverTime')) ?>,
            <?= json_encode(lang('Reports.totalAmountByDate')) ?>
        );
    }
})();
</script>
