<?php $this->extend('master'); ?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/driver-tire-requests.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<div class="tr-page">
    <x-page-head>
        <div class="erp-page-head tr-page-head mb-0">
            <div class="erp-page-head__main">
                <h2 class="erp-page-head__title mb-0"><?= ! empty($isDriverPortal) ? 'Tires' : 'Tire Requests' ?></h2>
                <p class="text-muted mb-0"><?= ! empty($isDriverPortal) ? 'View your tire requests and request inspections for your assigned vehicle.' : 'Report a tire issue and follow it from inspection through the next review step.' ?></p>
            </div>
            <?php if (! empty($canCreateRequest)): ?><div class="erp-page-head__actions">
                <a class="erp-btn erp-btn--primary tr-request-cta" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/create')) ?>">Request Tire Inspection</a>
            </div><?php endif; ?>
        </div>
    </x-page-head>

    <section class="row g-2 tr-metrics" aria-label="Tire request totals">
        <?php foreach ([['Total Requests', 'total', 'total'], ['Open', 'open', 'open'], ['Approved', 'approved', 'approved'], ['Completed', 'completed', 'completed']] as [$label, $key, $variant]): ?>
            <div class="col-6 col-xl-3 tr-metric-col">
                <article class="erp-kpi tr-metric tr-metric--<?= esc($variant) ?>">
                    <div class="tr-metric__copy"><div class="erp-kpi__label"><?= esc($label) ?></div><div class="erp-kpi__value"><?= number_format((int) ($summary[$key] ?? 0)) ?></div></div>
                </article>
            </div>
        <?php endforeach; ?>
    </section>

    <?php
        $activeFilterCount = count(array_filter([
            trim((string) ($filters['status'] ?? '')),
            trim((string) ($filters['request_type'] ?? '')),
            trim((string) ($filters['vehicle_id'] ?? '')),
            trim((string) ($filters['date_from'] ?? '')),
            trim((string) ($filters['date_to'] ?? '')),
        ], static fn (string $value): bool => $value !== ''));
    ?>
    <section class="erp-card tr-filter-card">
        <form method="get" class="tr-filter-form">
            <div class="tr-toolbar" x-data="{ open: <?= $activeFilterCount > 0 ? 'true' : 'false' ?> }">
                <div class="tr-toolbar-controls">
                    <label class="tr-search" for="tr-request-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="tr-request-search" name="search" placeholder="Search request number or tire serial" value="<?= esc($filters['search'] ?? '') ?>" autocomplete="off"></label>
                    <button type="button" class="erp-btn erp-btn--ghost tr-filter-toggle" @click="open = !open" :aria-expanded="open" aria-controls="tr-request-filter-panel"><i class="fas fa-sliders-h" aria-hidden="true"></i><span>Filters</span><?php if ($activeFilterCount > 0): ?><span class="tr-filter-count"><?= $activeFilterCount ?></span><?php endif; ?></button>
                </div>
                <div class="tr-filter-panel" id="tr-request-filter-panel" x-show="open" x-cloak>
                    <div class="tr-filter-panel-card">
                        <h3>Filter tire requests</h3>
                        <div class="tr-filter-grid">
                            <label class="tr-filter-field"><span>Status</span><select name="status" class="form-select"><option value="">All statuses</option><?php foreach ($statuses as $status): ?><option value="<?= esc($status) ?>" <?= strtoupper((string) ($filters['status'] ?? '')) === $status ? 'selected' : '' ?>><?= esc(ucwords(strtolower(str_replace('_', ' ', $status)))) ?></option><?php endforeach; ?></select></label>
                            <label class="tr-filter-field"><span>Request Type</span><select name="request_type" class="form-select"><option value="">All types</option><?php foreach ($requestTypes as $value => $label): ?><option value="<?= esc($value) ?>" <?= strtoupper((string) ($filters['request_type'] ?? '')) === $value ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach; ?></select></label>
                            <?php if (count($vehicles) > 1): ?><label class="tr-filter-field"><span>Vehicle</span><select name="vehicle_id" class="form-select"><option value="">All my vehicles</option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number) ?></option><?php endforeach; ?></select></label><?php endif; ?>
                            <label class="tr-filter-field"><span>Date From</span><input class="form-control" type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>"></label>
                            <label class="tr-filter-field"><span>Date To</span><input class="form-control" type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>"></label>
                        </div>
                        <div class="tr-filter-actions"><a class="erp-btn erp-btn--ghost tr-filter-clear" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests')) ?>">Clear filters</a><button class="erp-btn erp-btn--primary tr-filter-apply" type="submit">Apply filters</button></div>
                    </div>
                </div>
            </div>
        </form>
    </section>

    <section class="erp-card tr-table-card">
        <div class="tr-section-heading"><div><h3>Tire requests</h3><p><?= number_format(count($requests)) ?> request<?= count($requests) === 1 ? '' : 's' ?> shown</p></div></div>
        <?php if ($requests === []): ?>
            <div class="tr-empty-state">
                <span class="tr-empty-icon" aria-hidden="true"><i class="fas fa-dot-circle"></i></span>
                <h3>You have no tire requests yet.</h3>
                <p>Tell the tire team what you noticed. They will inspect the tire and update this request.</p>
                <?php if (empty($isDriverPortal)): ?><a class="erp-btn erp-btn--primary tr-request-cta" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/create')) ?>">Request Tire Inspection</a><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle tr-request-table" id="my-tire-requests-table">
                    <thead><tr><th>Request No</th><th>Request Date</th><th>Vehicle Plate</th><th>Position</th><th>Tire Serial</th><th>Type</th><th>Priority</th><th>Status</th><th>Last Updated</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($requests as $item): $status = strtoupper((string) ($item->status ?? 'DRAFT')); $hash = (string) $item->hash_id; ?>
                        <tr>
                            <td><a class="tr-request-number" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash))) ?>"><?= esc($item->request_number ?: 'Draft') ?></a></td>
                            <td><?= esc($item->request_date ?? '—') ?></td>
                            <td><strong><?= esc($item->plate_number ?? '—') ?></strong><?php if (($item->vehicle_status ?? '') === 'under_maintenance'): ?><span class="tr-maintenance-warning">Under maintenance</span><?php endif; ?></td>
                            <td><?= esc($item->position_code ?? '—') ?></td>
                            <td><?= esc($item->serial_no ?? '—') ?></td>
                            <td><?= esc($requestTypes[strtoupper((string) $item->request_type)] ?? ucwords(strtolower(str_replace('_', ' ', (string) $item->request_type)))) ?></td>
                            <td><span class="tr-priority tr-priority--<?= esc(strtolower((string) ($item->priority ?? 'medium'))) ?>"><?= esc(strtoupper((string) ($item->priority ?? 'MEDIUM'))) ?></span></td>
                            <td><span class="<?= esc(\App\Modules\Tire\Constants\TireRequestStatus::badgeClass($status)) ?>"><?= esc(\App\Modules\Tire\Constants\TireRequestStatus::label($status)) ?></span></td>
                            <td><?= esc($item->updated_at ?? $item->created_at ?? '—') ?></td>
                            <td class="tr-row-actions">
                                <a class="erp-btn erp-btn--ghost erp-btn--sm" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash))) ?>">View</a>
                                <?php if ($status === 'DRAFT'): ?><a class="erp-btn erp-btn--ghost erp-btn--sm" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash) . '/edit')) ?>">Edit</a><?php endif; ?>
                                <?php if (in_array($status, ['DRAFT', 'SUBMITTED'], true)): ?>
                                    <details class="tr-inline-action"><summary>Cancel</summary><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash) . '/cancel')) ?>"><?= csrf_field() ?><label><span>Reason required</span><input class="form-control form-control-sm" type="text" name="cancel_reason" maxlength="1000" required></label><button class="erp-btn erp-btn--danger erp-btn--sm" type="submit">Confirm cancel</button></form></details>
                                <?php endif; ?>
                                <?php if (! in_array($status, ['COMPLETED', 'REJECTED', 'CANCELLED'], true)): ?><a class="erp-btn erp-btn--ghost erp-btn--sm" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash))) ?>#comments">Add Comment</a><?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('my-tire-requests-table');
    if (table && window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable) {
        window.jQuery(table).DataTable({pageLength: 10, order: [[1, 'desc']], responsive: true, searching: false, lengthChange: false, info: false});
    }
});
</script>
<?php $this->endSection() ?>
