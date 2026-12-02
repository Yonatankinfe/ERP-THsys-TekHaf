<?php
/**
 * THSys ERP — Compact Leads Summary Block (Snapshot Section 7)
 *
 * @var \App\Modules\Reports\ValueObjects\ReportFilter $filter
 * @var int                                            $newLeadsCount
 * @var array                                          $topRegions
 * @var array                                          $topInterests
 * @var string                                         $leadsUrl
 */
$newLeadsCount = $newLeadsCount ?? 0;
$topRegions    = $topRegions ?? [];
$topInterests  = $topInterests ?? [];
$leadsUrl      = $leadsUrl ?? site_url(ADMIN_AREA . '/reports/leads');
?>
<div class="erp-card"
     data-date-from="<?= esc($filter->dateFrom) ?>"
     data-date-to="<?= esc($filter->dateTo) ?>">
    <div class="erp-card__header">
        <div>
            <h6 class="erp-card__title"><?= lang('Reports.customerLeadsPipeline') ?></h6>
            <div class="erp-card__subtitle mt-1"><?= esc($filter->rangeLabel()) ?> • <?= lang('Reports.newLeadsInRange') ?>: <span class="erp-tabular-nums"><?= (int) $newLeadsCount ?></span></div>
        </div>
        <a href="<?= esc($leadsUrl) ?>" class="btn btn-sm btn-outline-secondary">
            <span><?= lang('Reports.viewAllLeads') ?></span>
            <i class="fas fa-arrow-right fa-xs ms-1" aria-hidden="true"></i>
        </a>
    </div>
    <div class="erp-card__body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="erp-card__subtitle mb-2"><?= lang('Reports.customer_lead_by_regions') ?></div>
                <?php if (empty($topRegions)): ?>
                    <div class="text-body-secondary small"><?= lang('Reports.noChartData') ?></div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?= lang('Regions.regionTitle') ?></th>
                                    <th class="text-end"><?= lang('Reports.number_of_customers') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topRegions as $r): ?>
                                    <tr>
                                        <td><?= esc(standardize_name($r['region_name'] ?? '')) ?></td>
                                        <td class="text-end erp-tabular-nums"><?= esc((int) ($r['client_count'] ?? 0)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-12 col-md-6">
                <div class="erp-card__subtitle mb-2"><?= lang('Reports.equipmentInterests') ?></div>
                <?php if (empty($topInterests)): ?>
                    <div class="text-body-secondary small"><?= lang('Reports.noChartData') ?></div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table erp-table erp-table--compact table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?= lang('Items.labelItemName') ?></th>
                                    <th class="text-end"><?= lang('Reports.interests') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topInterests as $it): ?>
                                    <tr>
                                        <td><?= esc(standardize_name($it['item_name'] ?? '')) ?></td>
                                        <td class="text-end erp-tabular-nums"><?= esc((int) ($it['count_interest'] ?? 0)) ?></td>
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
