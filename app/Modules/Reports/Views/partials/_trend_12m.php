<?php
/**
 * THSys ERP — 12-Month (+ Current Month) Trend Widget
 * Ignores date range, respects Sales Engineer filter.
 *
 * @var array                                          $rows
 * @var string                                         $currency
 * @var string                                         $adminLink
 * @var \App\Modules\Reports\ValueObjects\ReportFilter $filter
 * @var bool                                           $canExport
 */
$rows      = $rows ?? [];
$currency  = $currency ?? 'ETB';
$canExport = $canExport ?? false;
$queryStr  = isset($filter) ? $filter->queryString() : '';

ob_start(); ?>
<div class="table-responsive">
    <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
        <thead>
            <tr>
                <th><?= lang('Reports.month') ?></th>
                <th class="text-end"><?= lang('Reports.proformasIssuedCount') ?></th>
                <th class="text-end"><?= lang('Reports.proformasIssuedValue') ?></th>
                <th class="text-end"><?= lang('Reports.salesInvoicedCount') ?></th>
                <th class="text-end"><?= lang('Reports.salesInvoicedValue') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= esc($row['label']) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc((int) $row['proforma_count']) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $row['proforma_total'], 2)) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc((int) $row['sales_count']) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $row['sales_total'], 2)) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php $trend12TableHtml = ob_get_clean();

$exportAction = '';
if ($canExport) {
    $exportUrl    = site_url(ADMIN_AREA . '/reports/export/widget/monthly_trend') . ($queryStr !== '' ? '?' . $queryStr : '');
    $exportAction = '<a href="' . esc($exportUrl) . '" hx-boost="false" class="btn btn-sm btn-outline-secondary" title="' . esc(lang('Reports.exportWidget')) . '">'
        . '<i class="fas fa-file-excel fa-xs" aria-hidden="true"></i></a>';
}
?>
<?= view('App\Modules\Reports\Views\partials\_chart_card', [
    'chartId'      => 'chart_trend_12m',
    'title'        => lang('Reports.trend12Months'),
    'subtitle'     => lang('Reports.ignoresDateRange') . ' • ' . lang('Reports.basisHeadlineNote'),
    'heightClass'  => 'erp-chart-h-lg',
    'hasToggle'    => true,
    'tableContent' => $trend12TableHtml,
    'actions'      => $exportAction,
    'isEmpty'      => empty($rows),
], ['saveData' => false]) ?>

<script>
(function () {
    const rows = <?= json_encode($rows, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    if (window.ReportManager) {
        window.ReportManager.render12MonthTrend('chart_trend_12m', rows);
    }
})();
</script>
