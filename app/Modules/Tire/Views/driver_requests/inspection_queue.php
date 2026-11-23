<?php $this->extend('master'); ?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/driver-tire-requests.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<div class="tr-page tr-inspection-page">
    <x-page-head>
        <div class="erp-page-head tr-page-head mb-0">
            <div class="erp-page-head__main">
                <span class="tr-eyebrow"><i class="fas fa-circle tr-live-dot" aria-hidden="true"></i> INSPECTION DESK</span>
                <h2 class="erp-page-head__title mb-0">Tire Inspection Queue</h2>
                <p class="text-muted mb-0">Review driver reports, inspect the tire, and record clear findings for the next step.</p>
            </div>
            <div class="erp-page-head__actions"><span class="tr-queue-pill"><i class="fas fa-inbox" aria-hidden="true"></i> <?= number_format((int) ($summary['pending'] ?? 0)) ?> awaiting inspection</span></div>
        </div>
    </x-page-head>

    <section class="tr-inspection-metrics" aria-label="Inspection queue summary">
        <?php foreach ([['Awaiting inspection', 'pending', 'fa-inbox', 'blue'], ['Urgent', 'urgent', 'fa-triangle-exclamation', 'red'], ['Inspected', 'inspected', 'fa-clipboard-check', 'green'], ['All requests', 'total', 'fa-layer-group', 'slate']] as [$label, $key, $icon, $tone]): ?>
            <article class="tr-inspection-metric tr-inspection-metric--<?= esc($tone) ?>"><span class="tr-inspection-metric__icon"><i class="fas <?= esc($icon) ?>" aria-hidden="true"></i></span><div><small><?= esc($label) ?></small><strong><?= number_format((int) ($summary[$key] ?? 0)) ?></strong></div></article>
        <?php endforeach; ?>
    </section>

    <section class="erp-card tr-filter-card tr-inspection-filter-card">
        <form method="get" class="tr-filters">
            <label><span>Queue</span><select name="status" class="form-select form-select-sm"><?php foreach ($statuses as $status): ?><option value="<?= esc($status) ?>" <?= strtoupper((string) ($filters['status'] ?? 'PENDING')) === $status ? 'selected' : '' ?>><?= $status === 'ALL' ? 'All submitted requests' : esc(\App\Modules\Tire\Constants\TireRequestStatus::label($status)) ?></option><?php endforeach; ?></select></label>
            <label><span>Request type</span><select name="request_type" class="form-select form-select-sm"><option value="">All types</option><?php foreach ($requestTypes as $value => $label): ?><option value="<?= esc($value) ?>" <?= strtoupper((string) ($filters['request_type'] ?? '')) === $value ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach; ?></select></label>
            <label class="tr-filter-search"><span>Search request or tire</span><input class="form-control form-control-sm" type="search" name="search" placeholder="Request number or tire serial" value="<?= esc($filters['search'] ?? '') ?>"></label>
            <div class="tr-filter-actions"><button class="erp-btn erp-btn--primary erp-btn--sm" type="submit"><i class="fas fa-search" aria-hidden="true"></i> Filter</button><a class="erp-btn erp-btn--ghost erp-btn--sm" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests')) ?>">Reset</a></div>
        </form>
    </section>

    <section class="erp-card tr-inspection-table-card">
        <div class="tr-section-heading"><div><h3>Requests for inspection</h3><p><?= number_format(count($requests)) ?> request<?= count($requests) === 1 ? '' : 's' ?> in this view</p></div><span class="tr-inspection-table-hint"><i class="fas fa-shield-alt" aria-hidden="true"></i> Driver-submitted reports</span></div>
        <?php if ($requests === []): ?>
            <div class="tr-empty-state tr-inspection-empty"><span class="tr-empty-icon"><i class="fas fa-check-double" aria-hidden="true"></i></span><h3>Queue is clear</h3><p>No requests need inspection in this view. New driver reports will appear here.</p></div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle tr-request-table tr-inspection-table">
                    <thead><tr><th>Request</th><th>Driver</th><th>Vehicle / Position</th><th>Reported issue</th><th>Priority</th><th>Status</th><th>Received</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($requests as $item): $status = strtoupper((string) ($item->status ?? 'PENDING')); $hash = rawurlencode((string) $item->hash_id); $pending = in_array($status, ['PENDING', 'SUBMITTED', 'REQUESTED'], true); ?>
                        <tr>
                            <td><a class="tr-request-number" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash)) ?>"><?= esc($item->request_number ?: 'Draft') ?></a><small class="tr-table-subline"><?= esc($requestTypes[strtoupper((string) $item->request_type)] ?? ucwords(strtolower(str_replace('_', ' ', (string) $item->request_type)))) ?></small></td>
                            <td><strong><?= esc($item->requested_by_name ?? 'Unknown driver') ?></strong><small class="tr-table-subline">Driver report</small></td>
                            <td><strong><?= esc($item->plate_number ?? '—') ?></strong><small class="tr-table-subline"><?= esc($item->position_code ?? 'Position not recorded') ?><?= $item->serial_no ? ' · ' . esc($item->serial_no) : '' ?></small></td>
                            <td><span class="tr-issue-preview"><?= esc($item->reported_symptoms ?: ($item->flag_status ?? 'Tire issue reported')) ?></span></td>
                            <td><span class="tr-priority tr-priority--<?= esc(strtolower((string) ($item->priority ?? 'medium'))) ?>"><?= esc(strtoupper((string) ($item->priority ?? 'MEDIUM'))) ?></span></td>
                            <td><span class="<?= esc(\App\Modules\Tire\Constants\TireRequestStatus::badgeClass($status)) ?>"><?= esc(\App\Modules\Tire\Constants\TireRequestStatus::label($status)) ?></span></td>
                            <td><?= esc($item->request_date ?? '—') ?></td>
                            <td class="tr-inspection-action-cell"><a class="erp-btn <?= $pending ? 'erp-btn--primary' : 'erp-btn--ghost' ?> erp-btn--sm" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash)) ?>"><?= $pending ? '<i class="fas fa-search-plus" aria-hidden="true"></i> Inspect' : 'View' ?></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php $this->endSection() ?>
