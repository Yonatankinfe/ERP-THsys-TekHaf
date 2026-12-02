<?php
/**
 * THSys ERP — Reports Customer Leads & DataTable Fragment (HTMX Swappable)
 *
 * @var array  $clientsByRegion
 * @var array  $clientsBySalesAgent
 * @var array  $topItemsInterestByTractors
 * @var array  $topItemsInterestByImplements
 * @var array  $statusFollowUpVsSalesAgentStackedColumnChart
 * @var array  $customerInterests
 * @var bool   $canViewClient
 * @var string $filterSummaryLabel
 * @var bool   $isHtmxOob
 */
$isHtmxOob = $isHtmxOob ?? false;

// Pre-render tables for the Chart/Table toggle components
ob_start(); ?>
<div class="table-responsive">
    <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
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
    <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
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
    <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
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
    <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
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

ob_start();
$followUpRows  = $statusFollowUpVsSalesAgentStackedColumnChart ?? [];
$excludedCols  = ['status_year', 'status_month', 'count_status'];
$agentColumns  = [];
if ($followUpRows !== []) {
    foreach (array_keys($followUpRows[0]) as $colKey) {
        if (!in_array($colKey, $excludedCols, true)) {
            $agentColumns[] = $colKey;
        }
    }
}
$monthNames = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
?>
<div class="table-responsive">
    <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
        <thead>
            <tr>
                <th><?= lang('Reports.date') ?></th>
                <?php foreach ($agentColumns as $colKey): ?>
                    <th class="text-end">
                        <?= esc($colKey === 'others' ? lang('Reports.other') : standardize_name($colKey)) ?>
                    </th>
                <?php endforeach; ?>
                <th class="text-end"><?= lang('Reports.totalInRange') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($followUpRows as $row): ?>
                <?php
                    $mNum  = (int) ($row['status_month'] ?? 1);
                    $yr    = (string) ($row['status_year'] ?? '');
                    $label = trim(($monthNames[$mNum] ?? (string) $mNum) . ' ' . $yr);
                ?>
                <tr>
                    <td><?= esc($label) ?></td>
                    <?php foreach ($agentColumns as $colKey): ?>
                        <td class="text-end erp-tabular-nums"><?= esc((int) ($row[$colKey] ?? 0)) ?></td>
                    <?php endforeach; ?>
                    <td class="text-end erp-tabular-nums"><?= esc((int) ($row['count_status'] ?? 0)) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php $followUpsTableHtml = ob_get_clean();
?>

<?php if ($isHtmxOob && isset($filterSummaryLabel)): ?>
    <span id="reportsFilterMetaSummary" hx-swap-oob="innerHTML"><?= esc($filterSummaryLabel) ?></span>
<?php endif; ?>

<!-- =========================================================================
     Section 2: Customer Leads & Pipeline Intelligence
     ========================================================================= -->
<div class="reports-section-mb"
     x-data="{ leadTab: 'overview' }"
     x-init="$watch('leadTab', () => $nextTick(() => window.dispatchEvent(new CustomEvent('reports:redraw'))))"
     <?php if (isset($filter) && $filter instanceof \App\Modules\Reports\ValueObjects\ReportFilter): ?>
         data-date-from="<?= esc($filter->dateFrom) ?>"
         data-date-to="<?= esc($filter->dateTo) ?>"
     <?php endif; ?>>
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <div>
            <h4 class="erp-card__title fs-6"><?= lang('Reports.customerLeadsPipeline') ?></h4>
            <div class="erp-card__subtitle">
                <?= lang('Reports.customer_lead_item_interests') ?>
                <?php if (isset($filter) && $filter instanceof \App\Modules\Reports\ValueObjects\ReportFilter): ?>
                    • <?= esc($filter->rangeLabel()) ?>
                <?php endif; ?>
            </div>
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
            <div class="col-12 col-lg-6">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_leads_by_region_overview',
                    'title'        => lang('Reports.customer_lead_by_regions'),
                    'subtitle'     => lang('Reports.customers') . ' ' . lang('Reports.byAdministrativeTerritory'),
                    'heightClass'  => 'erp-chart-h-md',
                    'hasToggle'    => true,
                    'tableContent' => $regionsTableHtml,
                    'isEmpty'      => empty($clientsByRegion),
                ], ['saveData' => false]) ?>
            </div>

            <div class="col-12 col-lg-6">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_leads_by_agent_overview',
                    'title'        => lang('Reports.customer_lead_by_sales_agent'),
                    'subtitle'     => lang('Reports.assignedLeadsPerRep'),
                    'heightClass'  => 'erp-chart-h-md',
                    'hasToggle'    => true,
                    'tableContent' => $agentsTableHtml,
                    'isEmpty'      => empty($clientsBySalesAgent),
                ], ['saveData' => false]) ?>
            </div>

            <div class="col-12 col-lg-6">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_top_tractors_overview',
                    'title'        => lang('Reports.top_customer_lead_interests_by_tractors'),
                    'subtitle'     => lang('Reports.expressedDemandTractor'),
                    'heightClass'  => 'erp-chart-h-sm',
                    'hasToggle'    => true,
                    'tableContent' => $tractorsTableHtml,
                    'isEmpty'      => empty($topItemsInterestByTractors),
                ], ['saveData' => false]) ?>
            </div>

            <div class="col-12 col-lg-6">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_top_implements_overview',
                    'title'        => lang('Reports.top_customer_lead_interests_by_implements'),
                    'subtitle'     => lang('Reports.expressedDemandImplement'),
                    'heightClass'  => 'erp-chart-h-sm',
                    'hasToggle'    => true,
                    'tableContent' => $implementsTableHtml,
                    'isEmpty'      => empty($topItemsInterestByImplements),
                ], ['saveData' => false]) ?>
            </div>

            <div class="col-12">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_agent_followups_overview',
                    'title'        => lang('Reports.customer_status_follow_up_by_sales_agent'),
                    'subtitle'     => lang('Reports.followUpSelectedRange') . ' • ' . lang('Reports.teamStatusVelocity'),
                    'heightClass'  => 'erp-chart-h-md',
                    'hasToggle'    => true,
                    'tableContent' => $followUpsTableHtml,
                    'isEmpty'      => empty($statusFollowUpVsSalesAgentStackedColumnChart),
                ], ['saveData' => false]) ?>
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
                ], ['saveData' => false]) ?>
            </div>
            <div class="col-12 col-lg-4">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_leads_by_region_donut_tab',
                    'title'        => lang('Reports.territoryShare'),
                    'subtitle'     => lang('Reports.topRegionsOtherShare'),
                    'heightClass'  => 'erp-chart-h-lg',
                    'hasToggle'    => false,
                    'tableContent' => null,
                    'isEmpty'      => empty($clientsByRegion),
                ], ['saveData' => false]) ?>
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
                ], ['saveData' => false]) ?>
            </div>
            <div class="col-12 col-lg-4">
                <?= view('App\Modules\Reports\Views\partials\_chart_card', [
                    'chartId'      => 'chart_leads_by_agent_donut_tab',
                    'title'        => lang('Reports.portfolioShare'),
                    'subtitle'     => lang('Reports.topAgentsOtherShare'),
                    'heightClass'  => 'erp-chart-h-lg',
                    'hasToggle'    => false,
                    'tableContent' => null,
                    'isEmpty'      => empty($clientsBySalesAgent),
                ], ['saveData' => false]) ?>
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
                ], ['saveData' => false]) ?>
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
                ], ['saveData' => false]) ?>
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
            <!-- Rule: keep erp-table--compact off interactive DataTables with action buttons/child rows so touch targets stay >= 32px -->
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

<script>
(function () {
    window.reportData = {
        clientsByRegion: <?= json_encode($clientsByRegion ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        clientsBySalesAgent: <?= json_encode($clientsBySalesAgent ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        topTractors: <?= json_encode($topItemsInterestByTractors ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        topImplements: <?= json_encode($topItemsInterestByImplements ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        agentFollowUps: <?= json_encode($statusFollowUpVsSalesAgentStackedColumnChart ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        customerInterests: <?= json_encode($customerInterests ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
    };

    if (window.ReportManager) {
        window.ReportManager.renderLeadsSection(window.reportData, <?= !empty($canViewClient) ? 'true' : 'false' ?>);
    }
})();
</script>
