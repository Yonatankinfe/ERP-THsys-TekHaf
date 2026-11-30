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
                <span><?= lang('Reports.periodPast90Days') ?></span>
                <span class="mx-1">•</span>
                <span><?= esc($currency ?? 'ETB') ?></span>
            </div>
        </div>

        <div class="erp-page-header__actions">
            <button type="button"
                    class="btn btn-sm btn-outline-secondary"
                    onclick="window.location.reload();"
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
                    hx-trigger="load"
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
                    hx-trigger="click once"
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
     Section 2: Customer Leads & Pipeline Intelligence
     ========================================================================= -->
<?php
// Pre-render tables for the Chart/Table toggle components
ob_start(); ?>
<div class="table-responsive">
    <table class="table erp-table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th><?= lang('Regions.regionTitle') ?></th>
                <th class="text-end"><?= lang('Reports.number_of_customers') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clientsByRegion as $r): ?>
                <tr>
                    <td><?= esc(standardize_name($r['region_name'] ?? '')) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc($r['client_count'] ?? 0) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php $regionsTableHtml = ob_get_clean();

ob_start(); ?>
<div class="table-responsive">
    <table class="table erp-table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th><?= lang('Reports.sales_agent') ?></th>
                <th class="text-end"><?= lang('Reports.number_of_customers') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clientsBySalesAgent as $agent): ?>
                <tr>
                    <td><?= esc(standardize_name($agent['agent_full_name'] ?? '')) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc($agent['client_count'] ?? 0) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php $agentsTableHtml = ob_get_clean();

ob_start(); ?>
<div class="table-responsive">
    <table class="table erp-table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th><?= lang('Items.labelItemName') ?></th>
                <th class="text-end"><?= lang('Reports.interests') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($topItemsInterestByTractors as $item): ?>
                <tr>
                    <td><?= esc(standardize_name($item['item_name'] ?? '')) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc($item['count_interest'] ?? 0) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php $tractorsTableHtml = ob_get_clean();

ob_start(); ?>
<div class="table-responsive">
    <table class="table erp-table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th><?= lang('Items.labelItemName') ?></th>
                <th class="text-end"><?= lang('Reports.interests') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($topItemsInterestByImplements as $item): ?>
                <tr>
                    <td><?= esc(standardize_name($item['item_name'] ?? '')) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc($item['count_interest'] ?? 0) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php $implementsTableHtml = ob_get_clean();
?>

<div class="reports-section-mb" x-data="{ leadTab: 'overview' }" x-init="$watch('leadTab', () => $nextTick(() => window.dispatchEvent(new CustomEvent('reports:redraw'))))">
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <div>
            <h4 class="erp-card__title fs-6"><?= lang('Reports.customerLeadsPipeline') ?></h4>
            <div class="erp-card__subtitle"><?= lang('Reports.customer_lead_item_interests') ?></div>
        </div>

        <!-- Segmented Section Pills -->
        <nav class="erp-segmented" role="tablist" aria-label="<?= lang('Reports.customerLeadsPipeline') ?>">
            <button type="button"
                    class="nav-link"
                    :class="leadTab === 'overview' ? 'active' : ''"
                    @click="leadTab = 'overview'"
                    role="tab">
                <?= lang('Reports.overview') ?>
            </button>
            <button type="button"
                    class="nav-link"
                    :class="leadTab === 'by_region' ? 'active' : ''"
                    @click="leadTab = 'by_region'"
                    role="tab">
                <?= lang('Reports.byRegion') ?>
            </button>
            <button type="button"
                    class="nav-link"
                    :class="leadTab === 'by_agent' ? 'active' : ''"
                    @click="leadTab = 'by_agent'"
                    role="tab">
                <?= lang('Reports.bySalesAgent') ?>
            </button>
            <button type="button"
                    class="nav-link"
                    :class="leadTab === 'interests' ? 'active' : ''"
                    @click="leadTab = 'interests'"
                    role="tab">
                <?= lang('Reports.equipmentInterests') ?>
            </button>
        </nav>
    </div>

    <!-- Overview View Grid -->
    <div x-show="leadTab === 'overview'">
        <div class="row g-3">
            <!-- Region Distribution (Horizontal Bar with Table Toggle) -->
            <div class="col-12 col-lg-6">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_leads_by_region_overview',
                    'title'        => lang('Reports.customer_lead_by_regions'),
                    'subtitle'     => lang('Reports.customers') . ' ' . lang('Reports.byAdministrativeTerritory'),
                    'heightClass'  => 'erp-chart-h-md',
                    'hasToggle'    => true,
                    'tableContent' => $regionsTableHtml,
                    'isEmpty'      => empty($clientsByRegion),
                ]) ?>
            </div>

            <!-- Sales Agent Distribution (Horizontal Bar with Table Toggle) -->
            <div class="col-12 col-lg-6">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_leads_by_agent_overview',
                    'title'        => lang('Reports.customer_lead_by_sales_agent'),
                    'subtitle'     => lang('Reports.assignedLeadsPerRep'),
                    'heightClass'  => 'erp-chart-h-md',
                    'hasToggle'    => true,
                    'tableContent' => $agentsTableHtml,
                    'isEmpty'      => empty($clientsBySalesAgent),
                ]) ?>
            </div>

            <!-- Top Tractors Interests -->
            <div class="col-12 col-lg-6">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_top_tractors_overview',
                    'title'        => lang('Reports.top_customer_lead_interests_by_tractors'),
                    'subtitle'     => lang('Reports.expressedDemandTractor'),
                    'heightClass'  => 'erp-chart-h-sm',
                    'hasToggle'    => true,
                    'tableContent' => $tractorsTableHtml,
                    'isEmpty'      => empty($topItemsInterestByTractors),
                ]) ?>
            </div>

            <!-- Top Implements Interests -->
            <div class="col-12 col-lg-6">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_top_implements_overview',
                    'title'        => lang('Reports.top_customer_lead_interests_by_implements'),
                    'subtitle'     => lang('Reports.expressedDemandImplement'),
                    'heightClass'  => 'erp-chart-h-sm',
                    'hasToggle'    => true,
                    'tableContent' => $implementsTableHtml,
                    'isEmpty'      => empty($topItemsInterestByImplements),
                ]) ?>
            </div>

            <!-- Monthly Follow-up Stacked Activity -->
            <div class="col-12">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'     => 'chart_agent_followups_overview',
                    'title'       => lang('Reports.customer_status_follow_up_by_sales_agent'),
                    'subtitle'    => lang('Reports.labelPast3Months') . ' • ' . lang('Reports.teamStatusVelocity'),
                    'heightClass' => 'erp-chart-h-md',
                    'isEmpty'     => empty($statusFollowUpVsSalesAgentStackedColumnChart),
                ]) ?>
            </div>
        </div>
    </div>

    <!-- By Region View -->
    <div x-show="leadTab === 'by_region'" x-cloak>
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_leads_by_region_bar_tab',
                    'title'        => lang('Reports.customer_lead_by_regions') . ' ' . lang('Reports.ranking'),
                    'subtitle'     => lang('Reports.descendingClientCountTerritory'),
                    'heightClass'  => 'erp-chart-h-lg',
                    'hasToggle'    => true,
                    'tableContent' => $regionsTableHtml,
                    'isEmpty'      => empty($clientsByRegion),
                ]) ?>
            </div>
            <div class="col-12 col-lg-4">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'     => 'chart_leads_by_region_donut_tab',
                    'title'       => lang('Reports.territoryShare'),
                    'subtitle'    => lang('Reports.topRegionsOtherShare'),
                    'heightClass' => 'erp-chart-h-lg',
                    'isEmpty'     => empty($clientsByRegion),
                ]) ?>
            </div>
        </div>
    </div>

    <!-- By Sales Agent View -->
    <div x-show="leadTab === 'by_agent'" x-cloak>
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_leads_by_agent_bar_tab',
                    'title'        => lang('Reports.customer_lead_by_sales_agent') . ' ' . lang('Reports.clientVolume'),
                    'subtitle'     => lang('Reports.activeAccountsPerMember'),
                    'heightClass'  => 'erp-chart-h-lg',
                    'hasToggle'    => true,
                    'tableContent' => $agentsTableHtml,
                    'isEmpty'      => empty($clientsBySalesAgent),
                ]) ?>
            </div>
            <div class="col-12 col-lg-4">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'     => 'chart_leads_by_agent_donut_tab',
                    'title'       => lang('Reports.portfolioShare'),
                    'subtitle'    => lang('Reports.topAgentsOtherShare'),
                    'heightClass' => 'erp-chart-h-lg',
                    'isEmpty'     => empty($clientsBySalesAgent),
                ]) ?>
            </div>
        </div>
    </div>

    <!-- Equipment Interests View -->
    <div x-show="leadTab === 'interests'" x-cloak>
        <div class="row g-3">
            <div class="col-12 col-lg-6">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_top_tractors_tab',
                    'title'        => lang('Reports.top_customer_lead_interests_by_tractors'),
                    'subtitle'     => lang('Reports.tractorModelsDemand'),
                    'heightClass'  => 'erp-chart-h-lg',
                    'hasToggle'    => true,
                    'tableContent' => $tractorsTableHtml,
                    'isEmpty'      => empty($topItemsInterestByTractors),
                ]) ?>
            </div>
            <div class="col-12 col-lg-6">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_top_implements_tab',
                    'title'        => lang('Reports.top_customer_lead_interests_by_implements'),
                    'subtitle'     => lang('Reports.implementCategoriesDemand'),
                    'heightClass'  => 'erp-chart-h-lg',
                    'hasToggle'    => true,
                    'tableContent' => $implementsTableHtml,
                    'isEmpty'      => empty($topItemsInterestByImplements),
                ]) ?>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================================
     Section 3: Detailed Customer Lead Item Interests (DataTables 2)
     ========================================================================= -->
<div class="erp-card mb-4">
    <div class="erp-card__header">
        <div>
            <h5 class="erp-card__title"><?= lang('Reports.customer_lead_item_interests') ?></h5>
            <div class="erp-card__subtitle"><?= lang('Reports.registrySubtitle') ?></div>
        </div>
    </div>
    <div class="erp-card__body">
        <div class="table-responsive">
            <table id="customerInterestsDatatable" class="table erp-table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th><?= lang('Clients.labelClientNameOrPerson') ?></th>
                        <th><?= lang('Clients.phone') ?></th>
                        <th><?= lang('Items.labelItemName') ?></th>
                        <th class="text-end"><?= lang('Items.itemQuantity') ?></th>
                        <th><?= lang('Clients.labelCustomerInterestLevel') ?></th>
                        <th><?= lang('Regions.regionName') ?></th>
                        <th class="text-center"><?= lang('Items.labelAction') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Populated dynamically via DataTables 2 client-side array -->
                </tbody>
            </table>
        </div>
    </div>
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
    view: <?= json_encode(lang('Clients.show')) ?>
};

window.reportData = {
    clientsByRegion: <?= json_encode($clientsByRegion ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    clientsBySalesAgent: <?= json_encode($clientsBySalesAgent ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    topTractors: <?= json_encode($topItemsInterestByTractors ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    topImplements: <?= json_encode($topItemsInterestByImplements ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    agentFollowUps: <?= json_encode($statusFollowUpVsSalesAgentStackedColumnChart ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    customerInterests: <?= json_encode($customerInterests ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
};

document.addEventListener('DOMContentLoaded', function () {
    // 1. Overview Charts (Lazy registered)
    ReportManager.renderHorizontalBar(
        'chart_leads_by_region_overview',
        window.reportData.clientsByRegion,
        'region_name',
        'client_count',
        <?= json_encode(lang('Reports.customers')) ?>,
        0
    );

    ReportManager.renderHorizontalBar(
        'chart_leads_by_agent_overview',
        window.reportData.clientsBySalesAgent,
        'agent_full_name',
        'client_count',
        <?= json_encode(lang('Reports.customers')) ?>,
        1
    );

    ReportManager.renderHorizontalBar(
        'chart_top_tractors_overview',
        window.reportData.topTractors,
        'item_name',
        'count_interest',
        <?= json_encode(lang('Reports.interests')) ?>,
        2
    );

    ReportManager.renderHorizontalBar(
        'chart_top_implements_overview',
        window.reportData.topImplements,
        'item_name',
        'count_interest',
        <?= json_encode(lang('Reports.interests')) ?>,
        3
    );

    ReportManager.renderStackedColumnChart(
        'chart_agent_followups_overview',
        window.reportData.agentFollowUps
    );

    // 2. Sub-tab Charts (Registered lazily, drawn on tab activation)
    ReportManager.renderHorizontalBar(
        'chart_leads_by_region_bar_tab',
        window.reportData.clientsByRegion,
        'region_name',
        'client_count',
        <?= json_encode(lang('Reports.customers')) ?>,
        0
    );

    ReportManager.renderDonutChart(
        'chart_leads_by_region_donut_tab',
        window.reportData.clientsByRegion,
        'region_name',
        'client_count',
        7
    );

    ReportManager.renderHorizontalBar(
        'chart_leads_by_agent_bar_tab',
        window.reportData.clientsBySalesAgent,
        'agent_full_name',
        'client_count',
        <?= json_encode(lang('Reports.customers')) ?>,
        1
    );

    ReportManager.renderDonutChart(
        'chart_leads_by_agent_donut_tab',
        window.reportData.clientsBySalesAgent,
        'agent_full_name',
        'client_count',
        7
    );

    ReportManager.renderHorizontalBar(
        'chart_top_tractors_tab',
        window.reportData.topTractors,
        'item_name',
        'count_interest',
        <?= json_encode(lang('Reports.interests')) ?>,
        2
    );

    ReportManager.renderHorizontalBar(
        'chart_top_implements_tab',
        window.reportData.topImplements,
        'item_name',
        'count_interest',
        <?= json_encode(lang('Reports.interests')) ?>,
        3
    );

    // 3. DataTable 2 Initializer
    ReportManager.initCustomerInterestsTable(
        '#customerInterestsDatatable',
        window.reportData.customerInterests,
        <?= !empty($canViewClient) ? 'true' : 'false' ?>
    );
});
</script>
<?php $this->endSection(); ?>