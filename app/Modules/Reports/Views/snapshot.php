<?php $this->extend('master'); ?>

<?php $this->section('styles'); ?>
<link rel="stylesheet" href="<?= base_url('assets/erp/css/erp-tokens.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/erp/css/erp-components.css') ?>">
<?= load_module_css('Reports', 'reports') ?>

<?php $this->endSection(); ?>

<?php $this->section('main'); ?>

<div class="reports-page">

<!-- 1. Page Header, Actions & Filter Bar -->
<x-page-head>
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 erp-page-header">
        <div>
            <h2 class="erp-page-header__title"><?= lang('Reports.reportTitle') ?></h2>
            <div class="erp-page-header__meta">
                <span><?= lang('Reports.lastUpdated') ?>: <?= date('M j, Y H:i') ?></span>
                <span class="mx-1">•</span>
                <span id="reportsFilterMetaSummary"><?= esc($filterSummaryLabel ?? '') ?></span>
                <span class="mx-1">•</span>
                <span><?= esc($currency ?? 'ETB') ?></span>
                <span class="mx-1">•</span>
                <span><?= lang('Reports.basisHeadlineNote') ?> / <?= lang('Reports.basisLinesNote') ?></span>
            </div>
        </div>

        <div class="erp-page-header__actions">
            <?php if (!empty($canExport)): ?>
                <a href="<?= esc(site_url(ADMIN_AREA . '/reports/export/snapshot') . '?' . $filter->queryString()) ?>"
                   id="reportsExportBtn"
                   hx-boost="false"
                   data-base-url="<?= esc(site_url(ADMIN_AREA . '/reports/export/snapshot')) ?>"
                   class="btn btn-sm btn-outline-secondary"
                   title="<?= lang('Reports.exportExcel') ?>">
                    <i class="fas fa-file-excel fa-xs me-1" aria-hidden="true"></i>
                    <span><?= lang('Reports.exportExcel') ?></span>
                </a>
            <?php endif; ?>
            <button type="button"
                    id="reportsRefreshBtn"
                    class="btn btn-sm btn-outline-secondary"
                    title="<?= lang('Reports.refresh') ?>">
                <i class="fas fa-rotate-right fa-xs me-1" aria-hidden="true"></i>
                <span><?= lang('Reports.refresh') ?></span>
            </button>
            <button type="button"
                    class="btn btn-sm btn-outline-secondary d-none"
                    onclick="window.print();"
                    title="<?= lang('Reports.print') ?>">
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

<!-- 2. Headline KPI Strip -->
<div id="headlineStripSection"
     class="reports-section-mb"
     hx-get="<?= esc($adminLink) . 'headline' ?>"
     hx-trigger="reports:reloadHeadline from:body"
     hx-include="#reportsFilterForm"
     hx-swap="innerHTML">
    <?= view('App\Modules\Reports\Views\partials\_headline_strip', $headline, ['saveData' => false]) ?>
</div>

<!-- 3. Trend Chart (Proformas | Sales) next to 12-Month Trend -->
<div class="row g-3 reports-section-mb">
    <div class="col-12 col-xl-12">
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

        <div class="erp-card">
            <div class="erp-card__body">
                <div id="financialTabsLoading" class="reports-htmx-indicator mb-2">
                    <div class="progress" style="height: 2px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary w-100"></div>
                    </div>
                </div>

                <div class="tab-content" id="reportTabsContent">
                    <div class="tab-pane fade show active" id="proforma" role="tabpanel" aria-labelledby="proforma-tab">
                        <?= view('App\Views\components\skeletons\_kpi', ['count' => 4, 'columns' => 4], ['saveData' => false]) ?>
                        <div class="mt-3">
                            <?= view('App\Views\components\skeletons\_chart', [
                                'type'      => 'line',
                                'height'    => '300px',
                                'hasHeader' => true,
                                'hasLegend' => false,
                                'label'     => lang('Reports.loading'),
                            ], ['saveData' => false]) ?>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="sales" role="tabpanel" aria-labelledby="sales-tab">
                        <?= view('App\Views\components\skeletons\_kpi', ['count' => 4, 'columns' => 4], ['saveData' => false]) ?>
                        <div class="mt-3">
                            <?= view('App\Views\components\skeletons\_chart', [
                                'type'      => 'line',
                                'height'    => '300px',
                                'hasHeader' => true,
                                'hasLegend' => false,
                                'label'     => lang('Reports.loading'),
                            ], ['saveData' => false]) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 12-month trend -->
    <div class="col-12 col-xl-12"
     id="trend12Section"
     hx-get="<?= esc($adminLink) . 'trend12' ?>"
     hx-trigger="load, reports:reloadTrend12 from:body"
     hx-include="#reportsFilterForm"
     hx-swap="innerHTML">
    <?= view('App\Views\components\skeletons\_chart', [
        'type'      => 'bar',
        'height'    => '320px',
        'hasHeader' => true,
        'hasLegend' => true,
        'label'     => lang('Reports.loading'),
    ], ['saveData' => false]) ?>
</div>


</div>

<!-- 4. Attention Strip & Inventory Health -->
<div id="attentionHealthSection"
     class="reports-section-mb"
     hx-get="<?= esc($adminLink) . 'attention-health' ?>"
     hx-trigger="reports:reloadAttention from:body"
     hx-include="#reportsFilterForm"
     hx-swap="innerHTML">
    <?= view('App\Modules\Reports\Views\partials\_attention_health', $attentionHealth, ['saveData' => false]) ?>
</div>

<!-- 5. Sales Mix (Lazy-loaded: Category, Items by Region Matrix, Revenue by Region) -->
<div id="salesMixSection"
     class="reports-section-mb"
     hx-get="<?= esc($adminLink) . 'sales-mix' ?>"
     hx-trigger="intersect once, reports:reloadSalesMix from:body"
     hx-include="#reportsFilterForm"
     hx-swap="innerHTML">
    <?= view('App\Views\components\skeletons\_chart', [
        'type'      => 'bar',
        'height'    => '260px',
        'hasHeader' => true,
        'hasLegend' => false,
        'label'     => lang('Reports.loading'),
    ], ['saveData' => false]) ?>
</div>

<!-- 6. Top Performers (Lazy-loaded: Top Customers, Top Items, Engineer Leaderboard) -->
<div id="topPerformersSection"
     class="reports-section-mb"
     hx-get="<?= esc($adminLink) . 'top-performers' ?>"
     hx-trigger="intersect once, reports:reloadTopPerformers from:body"
     hx-include="#reportsFilterForm"
     hx-swap="innerHTML">
    <?= view('App\Views\components\skeletons\_kpi', ['count' => 3, 'columns' => 3], ['saveData' => false]) ?>
</div>

<!-- 7. Compact Leads Block (Lazy-loaded, links to full /admin/reports/leads) -->
<div id="compactLeadsSection"
     class="reports-section-mb"
     hx-get="<?= esc($adminLink) . 'compact-leads' ?>"
     hx-trigger="intersect once, reports:reloadCompactLeads from:body"
     hx-include="#reportsFilterForm"
     hx-swap="innerHTML">
    <?= view('App\Views\components\skeletons\_kpi', ['count' => 2, 'columns' => 2], ['saveData' => false]) ?>
</div>

</div>




<?php $this->endSection(); ?>

<?php $this->section('scripts'); ?>
<script src="https://www.gstatic.com/charts/loader.js"></script>

<?= load_module_js('Reports', 'reports') ?>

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
    proformas: <?= json_encode(lang('Reports.proformasIssuedValue')) ?>,
    sales: <?= json_encode(lang('Reports.salesInvoicedValue')) ?>,
    allSalesEngineers: <?= json_encode(lang('Reports.allSalesEngineers')) ?>,
    dateRangeConjunction: <?= json_encode(lang('Reports.dateRangeConjunction')) ?>,
    retry: <?= json_encode(lang('Reports.retry')) ?>,
    requestFailed: <?= json_encode(lang('Reports.requestFailed')) ?>,
    exportExcel: <?= json_encode(lang('Reports.exportExcel')) ?>,
    exporting: <?= json_encode(lang('Reports.exporting')) ?>
};

window.reportFilterConfig = {
    dateFrom: <?= json_encode($filter->dateFrom) ?>,
    dateTo: <?= json_encode($filter->dateTo) ?>,
    userIds: <?= json_encode($filter->userIds) ?>,
    canViewAll: <?= !empty($canViewAll) ? 'true' : 'false' ?>,
    canViewClient: <?= !empty($canViewClient) ? 'true' : 'false' ?>,
    pageMode: 'snapshot',
    snapshotUrl: <?= json_encode(site_url(ADMIN_AREA . '/reports/snapshot')) ?>
};
</script>
<?php $this->endSection(); ?>
