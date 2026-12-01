<?php $this->extend('master'); ?>

<?php $this->section('styles'); ?>
<link rel="stylesheet" href="<?= base_url('assets/erp/css/erp-tokens.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/erp/css/erp-components.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/module/reports/css/reports.css') ?>">
<?php $this->endSection(); ?>

<?php $this->section('main'); ?>

<div class="reports-page">

<!-- Page Header & Action Bar -->
<x-page-head>
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 erp-page-header">
        <div>
            <h2 class="erp-page-header__title"><?= lang('Reports.reportTitle') ?></h2>
            <div class="erp-page-header__meta">
                <span><?= lang('Reports.lastUpdated') ?>: <?= date('M j, Y H:i') ?></span>
                <span class="mx-1">•</span>
                <span id="reportsFilterMetaSummary"><?= esc($filterSummaryLabel ?? lang('Reports.periodPast90Days')) ?></span>
                <span class="mx-1">•</span>
                <span><?= esc($currency ?? 'ETB') ?></span>
            </div>
        </div>

        <div class="erp-page-header__actions">
            <button type="button"
                    id="reportsRefreshBtn"
                    class="btn btn-sm btn-outline-secondary"
                    title="<?= lang('Reports.refresh') ?>">
                <i class="fas fa-rotate-right fa-xs me-1" aria-hidden="true"></i>
                <span><?= lang('Reports.refresh') ?></span>
            </button>
            <button type="button"
                    class="btn btn-sm btn-outline-secondary"
                    onclick="window.print();"
                    title="<?= lang('Reports.print') ?>">
                <i class="fas fa-print fa-xs me-1" aria-hidden="true"></i>
                <span><?= lang('Reports.print') ?></span>
            </button>
        </div>
    </div>
</x-page-head>

<!-- Filter Bar -->
<?= view('App\Modules\Reports\Views\partials\_filter_bar', [
    'filter'         => $filter,
    'salesEngineers' => $salesEngineers ?? [],
    'canViewAll'     => $canViewAll ?? false,
    'adminLink'      => $adminLink,
]) ?>

<!-- =========================================================================
     Section 1: Executive KPI Metrics & Trend Analytics (Proformas | Sales)
     ========================================================================= -->
<div class="reports-section-mb">
    <!-- Primary Document Tabs -->
    <ul class="nav erp-tabs mb-3" id="reportTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active"
                    id="proforma-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#proforma"
                    type="button"
                    role="tab"
                    aria-controls="proforma"
                    aria-selected="true"
                    hx-get="<?= esc($adminLink) . 'proformasnapshot' ?>"
                    hx-trigger="load, reports:reloadProforma from:body"
                    hx-include="#reportsFilterForm"
                    hx-target="#proforma"
                    hx-swap="innerHTML"
                    hx-indicator="#financialTabsLoading">
                <span><?= lang('FinancialDocuments.quoteName') ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link"
                    id="sales-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#sales"
                    type="button"
                    role="tab"
                    aria-controls="sales"
                    aria-selected="false"
                    hx-get="<?= esc($adminLink) . 'salessnapshot' ?>"
                    hx-trigger="reports:loadSales from:body"
                    hx-include="#reportsFilterForm"
                    hx-target="#sales"
                    hx-swap="innerHTML"
                    hx-indicator="#financialTabsLoading">
                <span><?= lang('FinancialDocuments.salesInvoiceTitle') ?></span>
            </button>
        </li>
    </ul>

    <!-- Tab Content Wrapper with HTMX Skeletons -->
    <div class="erp-card mb-4">
        <div class="erp-card__body">
            <div id="financialTabsLoading" class="reports-htmx-indicator mb-2">
                <div class="progress" style="height: 2px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary w-100"></div>
                </div>
            </div>

            <div class="tab-content" id="reportTabsContent">
                <!-- Proformas Tab Pane -->
                <div class="tab-pane fade show active" id="proforma" role="tabpanel" aria-labelledby="proforma-tab">
                    <?= view('App\Views\components\skeletons\_kpi', ['count' => 4, 'columns' => 4]) ?>
                    <div class="mt-3">
                        <?= view('App\Views\components\skeletons\_chart', [
                            'type'      => 'line',
                            'height'    => '300px',
                            'hasHeader' => true,
                            'hasLegend' => false,
                            'label'     => lang('Reports.loading'),
                        ]) ?>
                    </div>
                </div>

                <!-- Sales Invoices Tab Pane -->
                <div class="tab-pane fade" id="sales" role="tabpanel" aria-labelledby="sales-tab">
                    <?= view('App\Views\components\skeletons\_kpi', ['count' => 4, 'columns' => 4]) ?>
                    <div class="mt-3">
                        <?= view('App\Views\components\skeletons\_chart', [
                            'type'      => 'line',
                            'height'    => '300px',
                            'hasHeader' => true,
                            'hasLegend' => false,
                            'label'     => lang('Reports.loading'),
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================================
     Section 2 & 3: Customer Leads Pipeline + DataTable (HTMX Swappable)
     ========================================================================= -->
<div id="leadsReportSection">
    <?= view('App\Modules\Reports\Views\partials\_leads', [
        'clientsByRegion'                              => $clientsByRegion ?? [],
        'clientsBySalesAgent'                          => $clientsBySalesAgent ?? [],
        'topItemsInterestByTractors'                   => $topItemsInterestByTractors ?? [],
        'topItemsInterestByImplements'                 => $topItemsInterestByImplements ?? [],
        'statusFollowUpVsSalesAgentStackedColumnChart' => $statusFollowUpVsSalesAgentStackedColumnChart ?? [],
        'customerInterests'                            => $customerInterests ?? [],
        'canViewClient'                                => $canViewClient ?? false,
        'isHtmxOob'                                    => false,
    ]) ?>
</div>

</div>

<?php $this->endSection(); ?>

<!-- =========================================================================
     Section: Scripts
     ========================================================================= -->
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
    canViewClient: <?= !empty($canViewClient) ? 'true' : 'false' ?>
};
</script>
<?php $this->endSection(); ?>
