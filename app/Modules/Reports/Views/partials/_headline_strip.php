<?php
/**
 * THSys ERP — Headline KPI Strip (Sales Total, Cash vs Credit, Proformas Total, Change vs Previous)
 *
 * @var \App\Modules\Reports\ValueObjects\ReportFilter $filter
 * @var array                                          $sales
 * @var array                                          $proforma
 * @var array                                          $cash
 * @var array                                          $credit
 * @var array|null                                     $sameDaysLastMonth
 * @var string                                         $currency
 */
$currency = $currency ?? 'ETB';
$fmtShort = static fn (float $v): string => function_exists('short_number') ? short_number($v) : number_format($v, 0);

$salesChangeDisplay = '—';
$salesChangeSub     = lang('Reports.noPreviousData');
if ($sales['changePct'] !== null) {
    $sign               = $sales['changePct'] > 0 ? '+' : '';
    $salesChangeDisplay = $sign . number_format((float) $sales['changePct'], 1) . '%';
    $salesChangeSub     = sprintf(lang('Reports.previousPeriodTotal'), $currency . ' ' . $fmtShort((float) $sales['previousTotal']));
}

$cashCreditDisplay = number_format((float) $cash['sharePct'], 0) . '% / ' . number_format((float) $credit['sharePct'], 0) . '%';
$cashCreditSub     = lang('Reports.cashSales') . ': ' . $currency . ' ' . $fmtShort((float) $cash['amount'])
    . ' (' . (int) $cash['count'] . ') • '
    . lang('Reports.creditSales') . ': ' . $currency . ' ' . $fmtShort((float) $credit['amount'])
    . ' (' . (int) $credit['count'] . ')';

$momText = '';
if (!empty($sameDaysLastMonth)) {
    $momDiff = $sameDaysLastMonth['changePct'] !== null
        ? (($sameDaysLastMonth['changePct'] > 0 ? '+' : '') . number_format((float) $sameDaysLastMonth['changePct'], 1) . '%')
        : '—';
    $momText = sprintf(lang('Reports.sameDaysLastMonth'), $sameDaysLastMonth['from'], $sameDaysLastMonth['to'])
        . ': ' . $currency . ' ' . $fmtShort((float) $sameDaysLastMonth['total'])
        . ' (' . $momDiff . ')';
}
?>
<div class="row g-3"
     data-date-from="<?= esc($filter->dateFrom) ?>"
     data-date-to="<?= esc($filter->dateTo) ?>">
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'       => lang('Reports.salesTotalHeadline') . ' (' . lang('Reports.inclVat') . ')',
            'value'       => (float) $sales['total'],
            'displayText' => null,
            'isCurrency'  => true,
            'showExact'   => true,
            'currency'    => $currency,
            'icon'        => 'fas fa-file-invoice-dollar',
            'subtitle'    => $momText !== '' ? $momText : ((int) $sales['docCount'] . ' ' . lang('Reports.documentCount') . ' • ' . $filter->rangeLabel()),
        ], ['saveData' => false]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'       => lang('Reports.cashVsCredit') . ' (' . lang('Reports.inclVat') . ')',
            'value'       => 0,
            'displayText' => $cashCreditDisplay,
            'isCurrency'  => false,
            'showExact'   => false,
            'currency'    => $currency,
            'icon'        => 'fas fa-wallet',
            'subtitle'    => $cashCreditSub,
        ], ['saveData' => false]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'       => lang('Reports.proformasTotal') . ' (' . lang('Reports.inclVat') . ')',
            'value'       => (float) $proforma['total'],
            'displayText' => null,
            'isCurrency'  => true,
            'showExact'   => true,
            'currency'    => $currency,
            'icon'        => 'far fa-file-lines',
            'subtitle'    => (int) $proforma['docCount'] . ' ' . lang('Reports.documentCount') . ' • ' . $filter->rangeLabel(),
        ], ['saveData' => false]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('App\Modules\Reports\Views\partials\_kpi_card', [
            'title'       => lang('Reports.changeVsPrevious'),
            'value'       => 0,
            'displayText' => $salesChangeDisplay,
            'isCurrency'  => false,
            'showExact'   => false,
            'currency'    => $currency,
            'icon'        => 'fas fa-arrow-trend-up',
            'subtitle'    => $salesChangeSub,
        ], ['saveData' => false]) ?>
    </div>
</div>
