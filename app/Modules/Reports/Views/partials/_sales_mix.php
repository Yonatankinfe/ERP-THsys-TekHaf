<?php
/**
 * THSys ERP — Sales Mix Fragment (Category, Items by Region Matrix, Revenue by Region)
 * Line-total basis (quantity * unit_price, excl. VAT).
 *
 * @var \App\Modules\Reports\ValueObjects\ReportFilter $filter
 * @var array                                          $categories
 * @var array                                          $revenueByRegion
 * @var array                                          $matrixRegions
 * @var array                                          $matrixCats
 * @var array                                          $matrix
 * @var array                                          $itemsByRegion
 * @var string                                         $currency
 * @var bool                                           $canExport
 */
$currency      = $currency ?? 'ETB';
$canExport     = $canExport ?? false;
$queryStr      = $filter->queryString();
$categories    = $categories ?? [];
$revenueByRegion = $revenueByRegion ?? [];
$matrixRegions = $matrixRegions ?? [];
$matrixCats    = $matrixCats ?? [];
$matrix        = $matrix ?? [];
$itemsByRegion = $itemsByRegion ?? [];

ob_start(); ?>
<div class="table-responsive">
    <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
        <thead>
            <tr>
                <th><?= lang('Reports.category') ?></th>
                <th class="text-end"><?= lang('Reports.units') ?></th>
                <th class="text-end"><?= lang('Reports.revenue') ?> (<?= esc($currency) ?>)</th>
                <th class="text-end"><?= lang('Reports.sharePct') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= esc($cat['category_name']) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $cat['units'], 0)) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $cat['revenue'], 2)) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $cat['share_pct'], 1)) ?>%</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php $catTableHtml = ob_get_clean();

ob_start(); ?>
<div class="table-responsive">
    <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
        <thead>
            <tr>
                <th><?= lang('Regions.regionTitle') ?></th>
                <th class="text-end"><?= lang('Reports.units') ?></th>
                <th class="text-end"><?= lang('Reports.revenue') ?> (<?= esc($currency) ?>)</th>
                <th class="text-end"><?= lang('Reports.sharePct') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($revenueByRegion as $reg): ?>
                <tr>
                    <td><?= esc($reg['region_name']) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $reg['units'], 0)) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $reg['revenue'], 2)) ?></td>
                    <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $reg['share_pct'], 1)) ?>%</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php $regTableHtml = ob_get_clean();

$catExportBtn = $canExport
    ? '<a href="' . esc(site_url(ADMIN_AREA . '/reports/export/widget/category') . '?' . $queryStr) . '" hx-boost="false" class="btn btn-sm btn-outline-secondary" title="' . esc(lang('Reports.exportWidget')) . '"><i class="fas fa-file-excel fa-xs"></i></a>'
    : '';
$regItemsExportUrl = site_url(ADMIN_AREA . '/reports/export/widget/region_items') . '?' . $queryStr;
?>
<div class="row g-3"
     data-date-from="<?= esc($filter->dateFrom) ?>"
     data-date-to="<?= esc($filter->dateTo) ?>">
    <!-- Sales by Category -->
    <div class="col-12 col-lg-6">
        <?= view('App\Modules\Reports\Views\partials\_chart_card', [
            'chartId'      => 'chart_sales_by_category',
            'title'        => lang('Reports.salesByCategory') . ' (' . lang('Reports.exclVat') . ')',
            'subtitle'     => $filter->rangeLabel() . ' • ' . lang('Reports.basisLinesNote'),
            'heightClass'  => 'erp-chart-h-md',
            'hasToggle'    => true,
            'tableContent' => $catTableHtml,
            'actions'      => $catExportBtn,
            'isEmpty'      => empty($categories),
        ], ['saveData' => false]) ?>
    </div>

    <!-- Revenue by Region (Top 5 + Other) -->
    <div class="col-12 col-lg-6">
        <?= view('App\Modules\Reports\Views\partials\_chart_card', [
            'chartId'      => 'chart_revenue_by_region',
            'title'        => lang('Reports.revenueByRegion') . ' (' . lang('Reports.exclVat') . ')',
            'subtitle'     => $filter->rangeLabel() . ' • ' . lang('Reports.topRegionsOtherShare'),
            'heightClass'  => 'erp-chart-h-md',
            'hasToggle'    => true,
            'tableContent' => $regTableHtml,
            'actions'      => '',
            'isEmpty'      => empty($revenueByRegion),
        ], ['saveData' => false]) ?>
    </div>

    <!-- Sales Items by Region (Full Width Matrix + Single Drill-down Table) -->
    <div class="col-12">
        <div class="erp-card"
             x-data="{ metricMode: 'rev', activeRegion: '' }"
             data-all-label="<?= esc(lang('Reports.allRegions'), 'attr') ?>"
             data-currency="<?= esc($currency, 'attr') ?>"
             data-units-label="<?= esc(lang('Reports.units'), 'attr') ?>">
            <div class="erp-card__header">
                <div>
                    <h6 class="erp-card__title"><?= lang('Reports.salesItemsByRegion') ?> (<?= lang('Reports.exclVat') ?>)</h6>
                    <div class="erp-card__subtitle mt-1"><?= esc($filter->rangeLabel()) ?> • <?= lang('Reports.basisLinesNote') ?></div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-sm"
                                :class="metricMode === 'rev' ? 'btn-secondary text-white' : 'btn-outline-secondary'"
                                @click="metricMode = 'rev'"><?= lang('Reports.byRevenue') ?></button>
                        <button type="button" class="btn btn-sm"
                                :class="metricMode === 'qty' ? 'btn-secondary text-white' : 'btn-outline-secondary'"
                                @click="metricMode = 'qty'"><?= lang('Reports.byQuantity') ?></button>
                    </div>
                    <?php if ($canExport): ?>
                        <a href="<?= esc($regItemsExportUrl) ?>" hx-boost="false" class="btn btn-sm btn-outline-secondary" title="<?= esc(lang('Reports.exportWidget')) ?>">
                            <i class="fas fa-file-excel fa-xs" aria-hidden="true"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="erp-card__body">
                <?php if (empty($matrixRegions)): ?>
                    <?= view('App\Modules\Reports\Views\partials\_empty_state', [
                        'title'   => lang('Reports.noChartData'),
                        'message' => lang('Reports.noChartDataDescription'),
                    ], ['saveData' => false]) ?>
                <?php else: ?>
                    <?php
                        $colTotalsRev = array_fill_keys($matrixCats, 0.0);
                        $colTotalsQty = array_fill_keys($matrixCats, 0.0);
                        $grandRev     = 0.0;
                        $grandQty     = 0.0;
                    ?>
                    <div class="table-responsive mb-3">
                        <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>
                                        <?= lang('Regions.regionTitle') ?>
                                        <span class="text-body-secondary fw-normal small" x-text="'(' + (metricMode === 'rev' ? $el.closest('[data-currency]').dataset.currency : $el.closest('[data-units-label]').dataset.unitsLabel) + ')'"></span>
                                    </th>
                                    <?php foreach ($matrixCats as $catName): ?>
                                        <th class="text-end"><?= esc($catName) ?></th>
                                    <?php endforeach; ?>
                                    <th class="text-end"><?= lang('Reports.total') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($matrixRegions as $regName): ?>
                                    <?php
                                        $rowRev = 0.0;
                                        $rowQty = 0.0;
                                    ?>
                                    <tr style="cursor: pointer;"
                                        data-region="<?= esc($regName, 'attr') ?>"
                                        :class="activeRegion === $el.dataset.region ? 'table-active' : ''"
                                        @click="activeRegion = (activeRegion === $el.dataset.region ? '' : $el.dataset.region)">
                                        <td><?= esc($regName) ?></td>
                                        <?php foreach ($matrixCats as $catName): ?>
                                            <?php
                                                $cell   = $matrix[$regName][$catName] ?? ['qty' => 0.0, 'rev' => 0.0];
                                                $cRev   = (float) $cell['rev'];
                                                $cQty   = (float) $cell['qty'];
                                                $rowRev += $cRev;
                                                $rowQty += $cQty;
                                                $colTotalsRev[$catName] += $cRev;
                                                $colTotalsQty[$catName] += $cQty;
                                            ?>
                                            <td class="text-end erp-tabular-nums">
                                                <span x-show="metricMode === 'rev'"><?= esc(number_format($cRev, 2)) ?></span>
                                                <span x-show="metricMode === 'qty'" x-cloak><?= esc(number_format($cQty, 0)) ?></span>
                                            </td>
                                        <?php endforeach; ?>
                                        <?php
                                            $grandRev += $rowRev;
                                            $grandQty += $rowQty;
                                        ?>
                                        <td class="text-end erp-tabular-nums">
                                            <span x-show="metricMode === 'rev'"><?= esc(number_format($rowRev, 2)) ?></span>
                                            <span x-show="metricMode === 'qty'" x-cloak><?= esc(number_format($rowQty, 0)) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-light">
                                    <td><?= lang('Reports.total') ?></td>
                                    <?php foreach ($matrixCats as $catName): ?>
                                        <td class="text-end erp-tabular-nums">
                                            <span x-show="metricMode === 'rev'"><?= esc(number_format($colTotalsRev[$catName], 2)) ?></span>
                                            <span x-show="metricMode === 'qty'" x-cloak><?= esc(number_format($colTotalsQty[$catName], 0)) ?></span>
                                        </td>
                                    <?php endforeach; ?>
                                    <td class="text-end erp-tabular-nums">
                                        <span x-show="metricMode === 'rev'"><?= esc(number_format($grandRev, 2)) ?></span>
                                        <span x-show="metricMode === 'qty'" x-cloak><?= esc(number_format($grandQty, 0)) ?></span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Single Per-region Item Drill-down Table (Top 20 per region) -->
                    <div class="border-top pt-2">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="erp-card__subtitle">
                                <?= lang('Reports.regionItemDrilldown') ?>:
                                <strong class="fw-normal text-body" x-text="activeRegion || $el.closest('[data-all-label]').dataset.allLabel"></strong>
                            </span>
                            <button type="button"
                                    class="btn btn-link btn-sm p-0 text-decoration-none"
                                    x-show="activeRegion !== ''"
                                    x-cloak
                                    @click="activeRegion = ''">
                                <?= lang('Reports.allRegions') ?>
                            </button>
                        </div>
                        <div class="table-responsive table-responsive table-responsive--scroll-y">
                            <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th><?= lang('Regions.regionTitle') ?></th>
                                        <th><?= lang('Items.itemCode') ?></th>
                                        <th><?= lang('Items.labelItemName') ?></th>
                                        <th><?= lang('Reports.category') ?></th>
                                        <th class="text-end"><?= lang('Reports.units') ?></th>
                                        <th class="text-end"><?= lang('Reports.revenue') ?> (<?= esc($currency) ?>)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($itemsByRegion as $regName => $regItems): ?>
                                        <?php foreach ($regItems as $ri): ?>
                                            <tr data-region="<?= esc($regName, 'attr') ?>"
                                                x-show="activeRegion === '' || activeRegion === $el.dataset.region">
                                                <td><?= esc($regName) ?></td>
                                                <td><?= esc($ri['item_code']) ?></td>
                                                <td><?= esc($ri['item_name']) ?></td>
                                                <td><?= esc($ri['category_name']) ?></td>
                                                <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $ri['quantity'], 0)) ?></td>
                                                <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $ri['revenue'], 2)) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const categories = <?= json_encode($categories, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const regions    = <?= json_encode($revenueByRegion, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    if (window.ReportManager) {
        window.ReportManager.renderHorizontalBar('chart_sales_by_category', categories, 'category_name', 'revenue', <?= json_encode(lang('Reports.revenue')) ?>, 0);
        window.ReportManager.renderDonutChart('chart_revenue_by_region', regions, 'region_name', 'revenue', 5);
    }
})();
</script>
