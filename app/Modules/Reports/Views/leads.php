<?php $this->extend('master'); ?>

<?php $this->section('styles'); ?>
<link rel="stylesheet" href="<?= base_url('assets/erp/css/erp-tokens.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/erp/css/erp-components.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/module/reports/css/reports.css') ?>">
<?php $this->endSection(); ?>

<?php $this->section('main'); ?>
<div class="reports-page">
    <x-page-head>
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 erp-page-header">
            <div>
                <h2 class="erp-page-header__title"><?= lang('Reports.customerLeadsPipeline') ?></h2>
                <div class="erp-page-header__meta">
                    <span id="reportsFilterMetaSummary"><?= esc($filterSummaryLabel ?? '') ?></span>
                </div>
            </div>
            <div class="erp-page-header__actions">
                <a href="<?= esc(site_url(ADMIN_AREA . '/reports/snapshot') . '?' . $filter->queryString()) ?>"
                   class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left fa-xs me-1" aria-hidden="true"></i>
                    <span><?= lang('Reports.backToSnapshot') ?></span>
                </a>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print();">
                    <i class="fas fa-print fa-xs me-1" aria-hidden="true"></i>
                    <span><?= lang('Reports.print') ?></span>
                </button>
            </div>
        </div>
    </x-page-head>

    <?= view('App\Modules\Reports\Views\partials\_filter_bar', [
        'filter'         => $filter,
        'salesEngineers' => $salesEngineers ?? [],
        'canViewAll'     => $canViewAll ?? false,
        'adminLink'      => $adminLink,
    ], ['saveData' => false]) ?>

    <div id="leadsReportSection">
        <?= view('App\Modules\Reports\Views\partials\_leads', [
            'filter'                                       => $filter,
            'clientsByRegion'                              => $clientsByRegion ?? [],
            'clientsBySalesAgent'                          => $clientsBySalesAgent ?? [],
            'topItemsInterestByTractors'                   => $topItemsInterestByTractors ?? [],
            'topItemsInterestByImplements'                 => $topItemsInterestByImplements ?? [],
            'statusFollowUpVsSalesAgentStackedColumnChart' => $statusFollowUpVsSalesAgentStackedColumnChart ?? [],
            'customerInterests'                            => $customerInterests ?? [],
            'canViewClient'                                => $canViewClient ?? false,
            'isHtmxOob'                                    => false,
        ], ['saveData' => false]) ?>
    </div>
</div>
<?php $this->endSection(); ?>

<?php $this->section('scripts'); ?>
<script src="https://www.gstatic.com/charts/loader.js"></script>
<script src="<?= base_url('assets/module/reports/js/reports.js') ?>"></script>
<script>
window.reportI18n = {
    searchCustomerPlaceholder: <?= json_encode(lang('Reports.searchCustomerPlaceholder')) ?>,
    other: <?= json_encode(lang('Reports.other')) ?>,
    date: <?= json_encode(lang('Reports.date')) ?>,
    amount: <?= json_encode(lang('Reports.amount') . ' (' . ($currency ?? 'ETB') . ')') ?>,
    noData: <?= json_encode(lang('Reports.noData')) ?>,
    noDataDescription: <?= json_encode(lang('Reports.noDataDescription')) ?>,
    clientName: <?= json_encode(lang('Clients.labelClientNameOrPerson')) ?>,
    phone: <?= json_encode(lang('Clients.phone')) ?>,
    itemTitle: <?= json_encode(lang('Items.labelItemName')) ?>,
    quantity: <?= json_encode(lang('Items.itemQuantity')) ?>,
    interestLevel: <?= json_encode(lang('Clients.labelCustomerInterestLevel')) ?>,
    region: <?= json_encode(lang('Regions.regionName')) ?>,
    action: <?= json_encode(lang('Items.labelAction')) ?>,
    view: <?= json_encode(lang('Clients.show')) ?>,
    customers: <?= json_encode(lang('Reports.customers')) ?>,
    interests: <?= json_encode(lang('Reports.interests')) ?>,
    allSalesEngineers: <?= json_encode(lang('Reports.allSalesEngineers')) ?>,
    dateRangeConjunction: <?= json_encode(lang('Reports.dateRangeConjunction')) ?>,
    retry: <?= json_encode(lang('Reports.retry')) ?>,
    requestFailed: <?= json_encode(lang('Reports.requestFailed')) ?>
};

window.reportFilterConfig = {
    dateFrom: <?= json_encode($filter->dateFrom) ?>,
    dateTo: <?= json_encode($filter->dateTo) ?>,
    userIds: <?= json_encode($filter->userIds) ?>,
    canViewAll: <?= !empty($canViewAll) ? 'true' : 'false' ?>,
    canViewClient: <?= !empty($canViewClient) ? 'true' : 'false' ?>,
    pageMode: 'leads'
};
</script>
<?php $this->endSection(); ?>
