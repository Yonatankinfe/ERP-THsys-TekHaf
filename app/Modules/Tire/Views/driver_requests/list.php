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

    <section class="row g-3 tr-metrics" aria-label="Tire request totals">
        <?php foreach ([['Total Requests', 'total'], ['Open', 'open'], ['Approved', 'approved'], ['Completed', 'completed']] as [$label, $key]): ?>
            <div class="col-6 col-xl-3"><article class="tr-metric"><div class="tr-metric-label"><?= esc($label) ?></div><div class="tr-metric-value"><?= number_format((int) ($summary[$key] ?? 0)) ?></div></article></div>
        <?php endforeach; ?>
    </section>

    <?php
        $moreFiltersOpen = count(array_filter([
            trim((string) ($filters['vehicle_id'] ?? '')),
            trim((string) ($filters['date_from'] ?? '')),
            trim((string) ($filters['date_to'] ?? '')),
        ], static fn (string $value): bool => $value !== ''));
    ?>
    <section class="erp-card tr-table-card tr-request-list-card">
        <div class="tr-list-head">
            <span class="tr-list-title">Tire requests</span>
            <span class="tr-list-count"><?= number_format(count($requests)) ?> matching</span>
        </div>
        <form method="get" class="tr-toolbar" id="tire-request-filters">
            <label class="tr-search" for="tr-request-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="tr-request-search" name="search" placeholder="Search request number or tire serial" value="<?= esc($filters['search'] ?? '') ?>" autocomplete="off"></label>
            <select class="form-select tr-filter" name="status" aria-label="Request status"><option value="">All statuses</option><?php foreach ($statuses as $status): ?><option value="<?= esc($status) ?>" <?= strtoupper((string) ($filters['status'] ?? '')) === $status ? 'selected' : '' ?>><?= esc(ucwords(strtolower(str_replace('_', ' ', $status)))) ?></option><?php endforeach; ?></select>
            <select class="form-select tr-filter" name="request_type" aria-label="Request type"><option value="">All request types</option><?php foreach ($requestTypes as $value => $label): ?><option value="<?= esc($value) ?>" <?= strtoupper((string) ($filters['request_type'] ?? '')) === $value ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach; ?></select>
            <button class="erp-btn erp-btn--ghost tr-filter-submit" type="submit"><i class="fas fa-sliders-h" aria-hidden="true"></i> Filter</button>
            <details class="tr-toolbar-details" <?= $moreFiltersOpen > 0 ? 'open' : '' ?>>
                <summary><i class="fas fa-sliders-h" aria-hidden="true"></i> More filters</summary>
                <div class="tr-advanced-grid">
                    <?php if (count($vehicles) > 1): ?><label class="tr-filter-field">Vehicle<select class="form-select" name="vehicle_id"><option value="">All my vehicles</option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number) ?></option><?php endforeach; ?></select></label><?php endif; ?>
                    <label class="tr-filter-field">Date From<input class="form-control" type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>"></label>
                    <label class="tr-filter-field">Date To<input class="form-control" type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>"></label>
                </div>
                <div class="tr-toolbar-actions"><a class="btn btn-light" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests')) ?>">Clear filters</a><button class="btn btn-primary" type="submit">Apply filters</button></div>
            </details>
        </form>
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
                    <thead><tr><th>Request No</th><th>Request Date</th><th>Vehicle Plate</th><th>Position</th><th>Tire Serial</th><th>Type</th><th>Priority</th><th>Status</th><th>Last Updated</th><th class="text-end">Actions</th></tr></thead>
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
                            <td class="tr-row-actions text-end">
                                <div class="dropdown tr-action-menu">
                                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-haspopup="true" aria-expanded="false" aria-label="Actions for <?= esc($item->request_number ?: 'draft request') ?>">
                                        <i class="fas fa-ellipsis-h" aria-hidden="true"></i><span>Actions</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><button class="dropdown-item" type="button" hx-get="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash) . '/quick-view')) ?>" hx-target="#modals-container" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i class="fas fa-eye" aria-hidden="true"></i> Quick view</button></li>
                                        <li><a class="dropdown-item" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash))) ?>"><i class="fas fa-external-link-alt" aria-hidden="true"></i> Open request</a></li>
                                        <?php if ($status === 'DRAFT' && ! empty($canCreateRequest)): ?>
                                            <li><a class="dropdown-item" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash) . '/edit')) ?>"><i class="fas fa-pen" aria-hidden="true"></i> Edit draft</a></li>
                                            <li><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash) . '/submit')) ?>" onsubmit="return confirm('Submit this tire request for inspection?')"><?= csrf_field() ?><button class="dropdown-item" type="submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> Submit request</button></form></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash) . '/delete')) ?>" onsubmit="return confirm('Delete this draft? It will no longer appear in your requests.')"><?= csrf_field() ?><button class="dropdown-item text-danger" type="submit"><i class="fas fa-trash-alt" aria-hidden="true"></i> Delete draft</button></form></li>
                                        <?php endif; ?>
                                        <?php if (! in_array($status, ['COMPLETED', 'REJECTED', 'CANCELLED'], true)): ?>
                                            <li><a class="dropdown-item" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash))) ?>#activity"><i class="fas fa-stream" aria-hidden="true"></i> Activity</a></li>
                                            <li><a class="dropdown-item" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hash))) ?>#comments"><i class="fas fa-comment" aria-hidden="true"></i> Add comment</a></li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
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
        window.jQuery(table).DataTable({pageLength: 25, lengthMenu: [10, 25, 50, 100], order: [[1, 'desc']], responsive: true, searching: false, lengthChange: true, info: true});
    }
});
</script>
<?php $this->endSection() ?>
