<?php
/**
 * THSys ERP — Attention Strip & Inventory Health ("As of Today", ignores date range)
 *
 * @var array  $attention
 * @var array  $health
 * @var string $asOf
 */
$attention = $attention ?? ['expiring_proformas' => 0, 'pending_approvals' => 0, 'below_min_stock' => 0, 'total_attention' => 0];
$health    = $health ?? ['below_min_stock' => 0, 'out_of_stock' => 0, 'slow_moving' => 0, 'total_active' => 0];
$asOf      = $asOf ?? '';

$proformasUrl = route_to('quote-list') ?: site_url(ADMIN_AREA . '/proformas');
$invoicesUrl  = route_to('salesinvoices-list') ?: site_url(ADMIN_AREA . '/sales-invoices');
$lowStockUrl  = route_to('low-stock-report-list') ?: site_url(ADMIN_AREA . '/reports/inventory/low-stock-items');
$slowMoveUrl  = route_to('slow-moving-report-list') ?: site_url(ADMIN_AREA . '/reports/inventory/slow-moving-items');
$invReportUrl = route_to('inventoryreport-list') ?: site_url(ADMIN_AREA . '/reports/inventory');
?>
<div class="row g-3">
    <!-- Attention Strip -->
    <div class="col-12 col-lg-5">
        <div class="erp-card h-100">
            <div class="erp-card__header">
                <div>
                    <h6 class="erp-card__title"><?= lang('Reports.attentionStripTitle') ?></h6>
                    <div class="erp-card__subtitle mt-1"><?= lang('Reports.asOfTodayNote') ?></div>
                </div>
            </div>
            <div class="erp-card__body">
                <?php if ((int) ($attention['total_attention'] ?? 0) === 0): ?>
                    <div class="text-body-secondary small py-2">
                        <i class="far fa-circle-check me-1 text-success" aria-hidden="true"></i>
                        <?= lang('Reports.nothingNeedsAttention') ?>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php if ((int) $attention['expiring_proformas'] > 0): ?>
                            <a href="<?= esc($proformasUrl) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                <span class="small"><?= lang('Reports.expiringProformas7d') ?></span>
                                <span class="badge bg-warning-subtle text-warning-emphasis erp-tabular-nums"><?= (int) $attention['expiring_proformas'] ?></span>
                            </a>
                        <?php endif; ?>
                        <?php if ((int) $attention['pending_approvals'] > 0): ?>
                            <a href="<?= esc($proformasUrl) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                <span class="small"><?= lang('Reports.pendingApprovals') ?></span>
                                <span class="badge bg-secondary-subtle text-secondary-emphasis erp-tabular-nums"><?= (int) $attention['pending_approvals'] ?></span>
                            </a>
                        <?php endif; ?>
                        <?php if ((int) $attention['below_min_stock'] > 0): ?>
                            <a href="<?= esc($lowStockUrl) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                <span class="small"><?= lang('Reports.belowMinStock') ?></span>
                                <span class="badge bg-danger-subtle text-danger-emphasis erp-tabular-nums"><?= (int) $attention['below_min_stock'] ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Inventory Health -->
    <div class="col-12 col-lg-7">
        <div class="erp-card h-100">
            <div class="erp-card__header">
                <div>
                    <h6 class="erp-card__title"><?= lang('Reports.inventoryHealthTitle') ?></h6>
                    <div class="erp-card__subtitle mt-1"><?= esc(sprintf(lang('Reports.asOfTimestamp'), $asOf)) ?> • <?= lang('Reports.ignoresDateRange') ?></div>
                </div>
            </div>
            <div class="erp-card__body">
                <div class="row g-2">
                    <div class="col-6 col-sm-3">
                        <a href="<?= esc($lowStockUrl) ?>" class="text-decoration-none d-block p-2 rounded border">
                            <div class="erp-card__subtitle"><?= lang('Reports.belowMinStock') ?></div>
                            <div class="fs-5 erp-tabular-nums text-body mt-1"><?= (int) $health['below_min_stock'] ?></div>
                        </a>
                    </div>
                    <div class="col-6 col-sm-3">
                        <a href="<?= esc($invReportUrl) ?>" class="text-decoration-none d-block p-2 rounded border">
                            <div class="erp-card__subtitle"><?= lang('Reports.outOfStockItems') ?></div>
                            <div class="fs-5 erp-tabular-nums text-body mt-1"><?= (int) $health['out_of_stock'] ?></div>
                        </a>
                    </div>
                    <div class="col-6 col-sm-3">
                        <a href="<?= esc($slowMoveUrl) ?>" class="text-decoration-none d-block p-2 rounded border">
                            <div class="erp-card__subtitle"><?= lang('Reports.slowMovingItems') ?></div>
                            <div class="fs-5 erp-tabular-nums text-body mt-1"><?= (int) $health['slow_moving'] ?></div>
                        </a>
                    </div>
                    <div class="col-6 col-sm-3">
                        <a href="<?= esc($invReportUrl) ?>" class="text-decoration-none d-block p-2 rounded border">
                            <div class="erp-card__subtitle"><?= lang('Reports.totalActiveItems') ?></div>
                            <div class="fs-5 erp-tabular-nums text-body mt-1"><?= (int) $health['total_active'] ?></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
