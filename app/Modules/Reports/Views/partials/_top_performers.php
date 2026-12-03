<?php
/**
 * THSys ERP — Top 5 Customers, Top 5 Items (excl. VAT), and Sales Engineer Leaderboard (incl. VAT)
 *
 * @var \App\Modules\Reports\ValueObjects\ReportFilter $filter
 * @var array                                          $topCustomers
 * @var array                                          $topItems
 * @var bool                                           $customerConcentration
 * @var bool                                           $itemConcentration
 * @var array                                          $leaderboard
 * @var string                                         $currency
 * @var bool                                           $canExport
 */
$currency              = $currency ?? 'ETB';
$canExport             = $canExport ?? false;
$queryStr              = $filter->queryString();
$topCustomers          = $topCustomers ?? [];
$topItems              = $topItems ?? [];
$customerConcentration = $customerConcentration ?? false;
$itemConcentration     = $itemConcentration ?? false;
$leaderboard           = $leaderboard ?? [];
?>
<div class="row g-3"
     data-date-from="<?= esc($filter->dateFrom) ?>"
     data-date-to="<?= esc($filter->dateTo) ?>">
    <!-- Top 5 Customers -->
    <div class="col-12 col-lg-4">
        <div class="erp-card h-100">
            <div class="erp-card__header">
                <div>
                    <h6 class="erp-card__title"><?= lang('Reports.topCustomers') ?> (<?= lang('Reports.exclVat') ?>)</h6>
                    <div class="erp-card__subtitle mt-1"><?= esc($filter->rangeLabel()) ?></div>
                </div>
                <?php if ($canExport): ?>
                    <a href="<?= esc(site_url(ADMIN_AREA . '/reports/export/widget/top_customers') . '?' . $queryStr) ?>"
                       hx-boost="false"
                       class="btn btn-sm btn-outline-secondary" title="<?= esc(lang('Reports.exportWidget')) ?>">
                        <i class="fas fa-file-excel fa-xs" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </div>
            <div class="erp-card__body">
                <?php if ($customerConcentration): ?>
                    <div class="text-warning-emphasis bg-warning-subtle rounded px-2 py-1 small mb-2">
                        <i class="fas fa-triangle-exclamation me-1" aria-hidden="true"></i><?= lang('Reports.concentrationWarning') ?>
                    </div>
                <?php endif; ?>
                <?php if (empty($topCustomers)): ?>
                    <?= view('App\Modules\Reports\Views\partials\_empty_state', [
                        'title'   => lang('Reports.noChartData'),
                        'message' => lang('Reports.noChartDataDescription'),
                    ], ['saveData' => false]) ?>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?= lang('Clients.labelClientNameOrPerson') ?></th>
                                    <th class="text-end"><?= lang('Reports.revenue') ?></th>
                                    <th class="text-end"><?= lang('Reports.sharePct') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topCustomers as $c): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($c['view_url'])): ?>
                                                <a href="<?= esc($c['view_url']) ?>" class="text-decoration-none"><?= esc($c['client_name']) ?></a>
                                            <?php else: ?>
                                                <?= esc($c['client_name']) ?>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $c['revenue'], 2)) ?></td>
                                        <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $c['share_pct'], 1)) ?>%</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Top 5 Items -->
    <div class="col-12 col-lg-4">
        <div class="erp-card h-100">
            <div class="erp-card__header">
                <div>
                    <h6 class="erp-card__title"><?= lang('Reports.topItems') ?> (<?= lang('Reports.exclVat') ?>)</h6>
                    <div class="erp-card__subtitle mt-1"><?= esc($filter->rangeLabel()) ?></div>
                </div>
                <?php if ($canExport): ?>
                    <a href="<?= esc(site_url(ADMIN_AREA . '/reports/export/widget/top_items') . '?' . $queryStr) ?>"
                       hx-boost="false"
                       class="btn btn-sm btn-outline-secondary" title="<?= esc(lang('Reports.exportWidget')) ?>">
                        <i class="fas fa-file-excel fa-xs" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </div>
            <div class="erp-card__body">
                <?php if ($itemConcentration): ?>
                    <div class="text-warning-emphasis bg-warning-subtle rounded px-2 py-1 small mb-2">
                        <i class="fas fa-triangle-exclamation me-1" aria-hidden="true"></i><?= lang('Reports.concentrationWarning') ?>
                    </div>
                <?php endif; ?>
                <?php if (empty($topItems)): ?>
                    <?= view('App\Modules\Reports\Views\partials\_empty_state', [
                        'title'   => lang('Reports.noChartData'),
                        'message' => lang('Reports.noChartDataDescription'),
                    ], ['saveData' => false]) ?>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?= lang('Items.labelItemName') ?></th>
                                    <th class="text-end"><?= lang('Reports.revenue') ?></th>
                                    <th class="text-end"><?= lang('Reports.sharePct') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topItems as $it): ?>
                                    <tr>
                                        <td><?= esc($it['item_name']) ?></td>
                                        <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $it['revenue'], 2)) ?></td>
                                        <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $it['share_pct'], 1)) ?>%</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sales Engineer Leaderboard -->
    <div class="col-12 col-lg-4">
        <div class="erp-card h-100">
            <div class="erp-card__header">
                <div>
                    <h6 class="erp-card__title"><?= lang('Reports.engineerLeaderboard') ?> (<?= lang('Reports.inclVat') ?>)</h6>
                    <div class="erp-card__subtitle mt-1"><?= esc($filter->rangeLabel()) ?></div>
                </div>
                <?php if ($canExport): ?>
                    <a href="<?= esc(site_url(ADMIN_AREA . '/reports/export/widget/engineers') . '?' . $queryStr) ?>"
                       hx-boost="false"
                       class="btn btn-sm btn-outline-secondary" title="<?= esc(lang('Reports.exportWidget')) ?>">
                        <i class="fas fa-file-excel fa-xs" aria-hidden="true"></i>
                    </a>
                <?php endif; ?>
            </div>
            <div class="erp-card__body" style="max-height: 400px; overflow-y: auto; scrollbar-gutter: stable;">
                <?php if (empty($leaderboard)): ?>
                    <?= view('App\Modules\Reports\Views\partials\_empty_state', [
                        'title'   => lang('Reports.noChartData'),
                        'message' => lang('Reports.noChartDataDescription'),
                    ], ['saveData' => false]) ?>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?= lang('Reports.filterSalesEngineer') ?></th>
                                    <th class="text-end"><?= lang('Reports.proformasIssuedCount') ?></th>
                                    <th class="text-end"><?= lang('Reports.proformasIssuedValue') ?></th>
                                    <th class="text-end"><?= lang('Reports.salesInvoicedValue') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($leaderboard as $eng): ?>
                                    <tr>
                                        <td><?= esc($eng['engineer_name']) ?></td>
                                        <td class="text-end erp-tabular-nums"><?= esc((int) $eng['proforma_count']) ?></td>
                                        <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $eng['proforma_value'], 2)) ?></td>
                                        <td class="text-end erp-tabular-nums"><?= esc(number_format((float) $eng['sales_value'], 2)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
