<?php
/**
 * THSys ERP — Shared Financial Panel (Proformas / Sales Invoices HTMX Fragment)
 *
 * @var array  $rangeMetrics                   ['total', 'dailyAverage', 'docCount', 'changePct', 'previousTotal', 'today', 'rangeDays']
 * @var string $grouping                       'day' | 'week' | 'month'
 * @var string $financialDocumentLineChartData JSON-encoded array for Google Charts
 * @var string $currency                       Currency code
 * @var string $chartId                        DOM ID for the line chart
 * @var string $chartTitle                     Chart aria-label / title
 * @var string $docSubtitle                    Subtitle for document count card
 */
$currency     = $currency ?? 'ETB';
$metrics      = $rangeMetrics ?? [
    'total'         => 0.0,
    'dailyAverage'  => 0.0,
    'docCount'      => 0,
    'changePct'     => null,
    'previousTotal' => 0.0,
    'today'         => null,
    'rangeDays'     => 90,
];
$grouping     = $grouping ?? 'day';
$groupingText = match ($grouping) {
    'month' => lang('Reports.groupedMonthly'),
    'week'  => lang('Reports.groupedWeekly'),
    default => lang('Reports.groupedDaily'),
};

$totalSubtitle = $metrics['today'] !== null
    ? sprintf(
        lang('Reports.todayIncluded'),
        $currency . ' ' . (function_exists('short_number') ? short_number((float) $metrics['today']) : number_format((float) $metrics['today'], 2))
    )
    : sprintf(lang('Reports.overDaysCount'), (int) $metrics['rangeDays']);

$changePct     = $metrics['changePct'];
$changeDisplay = '—';
$changeSub     = lang('Reports.noPreviousData');
if ($changePct !== null) {
    $sign          = $changePct > 0 ? '+' : '';
    $changeDisplay = $sign . number_format((float) $changePct, 1) . '%';
    $prevFmt       = $currency . ' ' . (function_exists('short_number') ? short_number((float) $metrics['previousTotal']) : number_format((float) $metrics['previousTotal'], 2));
    $changeSub     = sprintf(lang('Reports.previousPeriodTotal'), $prevFmt);
}
?>

<!-- Range-Based KPI Metric Cards Row -->
<?php if (isset($filter) && $filter instanceof \App\Modules\Reports\ValueObjects\ReportFilter): ?>
    <div class="d-flex align-items-center justify-content-between mb-2"
         data-date-from="<?= esc($filter->dateFrom) ?>"
         data-date-to="<?= esc($filter->dateTo) ?>">
        <span class="erp-card__subtitle"><?= esc($filter->rangeLabel()) ?></span>
    </div>
<?php endif; ?>
<div class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'       => lang('Reports.totalInRange'),
            'value'       => (float) $metrics['total'],
            'displayText' => null,
            'isCurrency'  => true,
            'showExact'   => true,
            'currency'    => $currency,
            'icon'        => 'far fa-calendar',
            'subtitle'    => $totalSubtitle,
        ], ['saveData' => false]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'       => lang('Reports.dailyAverage'),
            'value'       => (float) $metrics['dailyAverage'],
            'displayText' => null,
            'isCurrency'  => true,
            'showExact'   => true,
            'currency'    => $currency,
            'icon'        => 'fas fa-chart-line',
            'subtitle'    => sprintf(lang('Reports.overDaysCount'), (int) $metrics['rangeDays']),
        ], ['saveData' => false]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'       => lang('Reports.documentCount'),
            'value'       => (int) $metrics['docCount'],
            'displayText' => null,
            'isCurrency'  => false,
            'showExact'   => false,
            'currency'    => $currency,
            'icon'        => 'far fa-file-lines',
            'subtitle'    => $docSubtitle ?? lang('Reports.kpiAudited'),
        ], ['saveData' => false]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'       => lang('Reports.changeVsPrevious'),
            'value'       => 0,
            'displayText' => $changeDisplay,
            'isCurrency'  => false,
            'showExact'   => false,
            'currency'    => $currency,
            'icon'        => 'fas fa-arrow-trend-up',
            'subtitle'    => $changeSub,
        ], ['saveData' => false]) ?>
    </div>
</div>

<!-- Trend Line Chart -->
<div class="d-flex align-items-center justify-content-between mb-2">
    <span class="erp-card__subtitle"><?= esc($chartTitle) ?> • <?= esc($groupingText) ?></span>
</div>
<div class="erp-chart-viewport">
    <div id="<?= esc($chartId) ?>"
         class="w-100 erp-chart-h-lg"
         role="img"
         aria-label="<?= esc($chartTitle) ?>">
    </div>
</div>

<script>
(function() {
    if (window.ReportManager) {
        window.ReportManager.renderLineTrendChart(
            <?= json_encode($chartId) ?>,
            <?= $financialDocumentLineChartData ?>,
            <?= json_encode($chartTitle) ?>,
            <?= json_encode($groupingText) ?>
        );
    }
})();
</script>
