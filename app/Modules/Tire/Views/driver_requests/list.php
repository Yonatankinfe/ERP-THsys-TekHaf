<?php $this->extend('master'); ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/driver-tire-requests.css') ?></style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
$filters = $filters ?? [];
$filterKeys = ['status', 'request_type', 'vehicle_id', 'date_from', 'date_to'];
$activeFilterCount = count(array_filter($filterKeys, static fn (string $key): bool => trim((string) ($filters[$key] ?? '')) !== ''));
$filterPanelOpen = $activeFilterCount > 0;
$requestUrl = url_to('tire-my-requests');
?>

<div class="tm-master">
    <x-page-head>
        <div class="tm-page-header">
            <div>
                <h2><?= ! empty($isDriverPortal) ? 'Tires' : 'Tire Requests' ?></h2>
                <p><?= ! empty($isDriverPortal) ? 'View your tire requests and request inspections for your assigned vehicle.' : 'Report a tire issue and follow it from inspection through the next review step.' ?></p>
            </div>
            <?php if (! empty($canCreateRequest)): ?>
                <div class="tm-page-actions">
                    <a class="btn btn-primary px-4" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/create')) ?>"><i class="fas fa-plus" aria-hidden="true"></i> Request Tire Inspection</a>
                </div>
            <?php endif; ?>
        </div>
    </x-page-head>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="tm-flash" role="status"><i class="fas fa-check-circle me-2" aria-hidden="true"></i><?= esc($message) ?></div><?php endif; ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="tm-flash error" role="alert"><i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i><?= esc($error) ?></div><?php endif; ?>

    <section class="row g-3 tm-metrics" aria-label="Tire request totals">
        <?php foreach ([['Total Requests', 'total'], ['Open', 'open'], ['Approved', 'approved'], ['Completed', 'completed']] as [$label, $key]): ?>
            <div class="col-6 col-xl-3"><article class="tm-metric"><div><div class="tm-metric-label"><?= esc($label) ?></div><div class="tm-metric-value"><?= number_format((int) ($summary[$key] ?? 0)) ?></div></div></article></div>
        <?php endforeach; ?>
    </section>

    <div class="tm-results-grid">
        <section class="tm-surface" aria-labelledby="tire-request-list-title">
            <div class="tm-list-head">
                <span class="tm-list-title" id="tire-request-list-title">Tire requests</span>
                <span class="tm-list-count"><span id="tire-request-record-count"><?= number_format(count($requests)) ?></span> matching requests</span>
            </div>

            <form method="get" action="<?= esc($requestUrl) ?>" class="tm-toolbar" id="tire-request-filters">
                <div class="tm-toolbar-main">
                    <label class="tm-search" for="tr-request-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="tr-request-search" name="search" placeholder="Search request number or tire serial" value="<?= esc($filters['search'] ?? '') ?>" autocomplete="off" aria-label="Search tire requests"></label>
                    <button class="tm-filter-toggle" id="tire-request-filter-toggle" type="button" aria-expanded="<?= $filterPanelOpen ? 'true' : 'false' ?>" aria-controls="tire-request-filter-panel"><i class="fas fa-sliders-h" aria-hidden="true"></i><span>Filter</span><span class="tm-filter-count" id="tire-request-filter-count" aria-live="polite" <?= $activeFilterCount > 0 ? '' : 'hidden' ?>><?= $activeFilterCount ?></span></button>
                </div>
                <div class="tm-filter-panel" id="tire-request-filter-panel" <?= $filterPanelOpen ? '' : 'hidden' ?>>
                    <div class="tm-filter-panel-head"><strong>Filter tire requests</strong><span>Choose a status, request type, vehicle or date range.</span></div>
                    <div class="tm-advanced-grid tm-advanced-grid--compact">
                        <label class="tm-filter-label">Status
                            <select class="form-select" name="status" aria-label="Request status">
                                <option value="">All statuses</option>
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?= esc($status) ?>" <?= strtoupper((string) ($filters['status'] ?? '')) === $status ? 'selected' : '' ?>><?= esc(ucwords(strtolower(str_replace('_', ' ', $status)))) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="tm-filter-label">Request type
                            <select class="form-select" name="request_type" aria-label="Request type">
                                <option value="">All request types</option>
                                <?php foreach ($requestTypes as $value => $label): ?>
                                    <option value="<?= esc($value) ?>" <?= strtoupper((string) ($filters['request_type'] ?? '')) === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <?php if (count($vehicles) > 1): ?>
                            <label class="tm-filter-label">Vehicle
                                <select class="form-select" name="vehicle_id">
                                    <option value="">All my vehicles</option>
                                    <?php foreach ($vehicles as $vehicle): ?>
                                        <option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                        <?php endif; ?>
                        <label class="tm-filter-label">Date from<input class="form-control" type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>"></label>
                        <label class="tm-filter-label">Date to<input class="form-control" type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>"></label>
                    </div>
                    <div class="tm-toolbar-actions">
                        <a class="btn btn-light" href="<?= esc($requestUrl) ?>">Clear filters</a>
                        <button class="btn btn-primary" type="submit">Apply filters</button>
                    </div>
                </div>
            </form>

            <?php if ($requests === []): ?>
                <div class="tm-surface-empty"><i class="fas fa-dot-circle" aria-hidden="true"></i><strong>You have no tire requests yet.</strong><div>Tell the tire team what you noticed. They will inspect the tire and update this request.</div>
                    <?php if (empty($isDriverPortal) && ! empty($canCreateRequest)): ?><a class="btn btn-primary mt-3" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/create')) ?>">Request Tire Inspection</a><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="tm-table-wrap">
                    <table class="table align-middle tm-table" id="my-tire-requests-table">
                        <thead><tr><th>Request No</th><th>Vehicle</th><th>Tire / Request Type</th><th>Priority</th><th>Status</th><th>Last Updated</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                        <?php foreach ($requests as $item): ?>
                            <?php
                            $status = strtoupper((string) ($item->status ?? 'DRAFT'));
                            $priority = strtoupper((string) ($item->priority ?? 'MEDIUM'));
                            $hash = rawurlencode((string) $item->hash_id);
                            $statusTone = match ($status) {
                                'PENDING', 'SUBMITTED', 'REQUESTED', 'IN_PROGRESS' => 'blue',
                                'INSPECTED', 'VERIFIED', 'PENDING_APPROVAL', 'PENDING_FINAL_APPROVAL', 'AWAITING_PROCUREMENT' => 'amber',
                                'APPROVED', 'COMPLETED' => 'green',
                                'REJECTED' => 'red',
                                default => 'gray',
                            };
                            $priorityTone = match ($priority) {
                                'EMERGENCY' => 'red',
                                'HIGH' => 'amber',
                                'MEDIUM' => 'blue',
                                default => 'gray',
                            };
                            $requestTypeLabel = $requestTypes[strtoupper((string) $item->request_type)] ?? ucwords(strtolower(str_replace('_', ' ', (string) $item->request_type)));
                            $requestNumber = $item->request_number ?: 'Draft';
                            $detailUrl = site_url(ADMIN_AREA . '/tires/my-requests/' . $hash);
                            ?>
                            <tr>
                                <td data-order="<?= esc($item->request_date ?? '') ?>"><a href="<?= esc($detailUrl) ?>"><?= esc($requestNumber) ?></a><span class="tm-cell-sub"><?= esc($item->request_date ?? '—') ?></span></td>
                                <td><strong><?= esc($item->plate_number ?? '—') ?></strong><span class="tm-cell-sub"><?= esc($item->position_code ?? 'Position not recorded') ?></span><?php if (($item->vehicle_status ?? '') === 'under_maintenance'): ?><span class="tm-cell-sub"><span class="tm-status-badge amber">Under maintenance</span></span><?php endif; ?></td>
                                <td><strong><?= esc($item->serial_no ?? '—') ?></strong><span class="tm-cell-sub"><?= esc($requestTypeLabel) ?></span></td>
                                <td><span class="tm-status-badge <?= $priorityTone ?>"><?= esc(ucfirst(strtolower($priority))) ?></span></td>
                                <td><span class="tm-status-badge <?= $statusTone ?>"><?= esc(ucwords(strtolower(str_replace('_', ' ', \App\Modules\Tire\Constants\TireRequestStatus::label($status))))) ?></span></td>
                                <td><?= esc($item->updated_at ?? $item->created_at ?? '—') ?></td>
                                <td class="text-end text-nowrap align-middle">
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-haspopup="true" aria-expanded="false" title="Request actions" aria-label="Actions for <?= esc($requestNumber) ?>"></button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                            <li><button class="dropdown-item" type="button" hx-get="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/quick-view')) ?>" hx-target="#modals-container" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i class="fas fa-eye" aria-hidden="true"></i> Quick view</button></li>
                                            <li><a class="dropdown-item" href="<?= esc($detailUrl) ?>"><i class="fas fa-external-link-alt" aria-hidden="true"></i> Open request</a></li>
                                            <?php if ($status === 'DRAFT' && ! empty($canCreateRequest)): ?>
                                                <li><a class="dropdown-item" href="<?= esc($detailUrl . '/edit') ?>"><i class="fas fa-pen" aria-hidden="true"></i> Edit draft</a></li>
                                                <li><form method="post" action="<?= esc($detailUrl . '/submit') ?>" onsubmit="return confirm('Submit this tire request for inspection?')"><?= csrf_field() ?><button class="dropdown-item" type="submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> Submit request</button></form></li>
                                                <li><hr class="dropdown-divider mx-2"></li>
                                                <li><form method="post" action="<?= esc($detailUrl . '/delete') ?>" onsubmit="return confirm('Delete this draft? It will no longer appear in your requests.')"><?= csrf_field() ?><button class="dropdown-item text-danger" type="submit"><i class="fas fa-trash-alt" aria-hidden="true"></i> Delete draft</button></form></li>
                                            <?php endif; ?>
                                            <?php if (! in_array($status, ['COMPLETED', 'REJECTED', 'CANCELLED'], true)): ?>
                                                <li><a class="dropdown-item" href="<?= esc($detailUrl . '#activity') ?>"><i class="fas fa-stream" aria-hidden="true"></i> Activity</a></li>
                                                <li><a class="dropdown-item" href="<?= esc($detailUrl . '#comments') ?>"><i class="fas fa-comment" aria-hidden="true"></i> Add comment</a></li>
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
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('tire-request-filters');
    const filterToggle = document.getElementById('tire-request-filter-toggle');
    const filterPanel = document.getElementById('tire-request-filter-panel');
    const filterBadge = document.getElementById('tire-request-filter-count');
    const search = document.getElementById('tr-request-search');
    const count = document.getElementById('tire-request-record-count');
    const filterNames = <?= json_encode($filterKeys, JSON_THROW_ON_ERROR) ?>;

    filterToggle?.addEventListener('click', function () {
        if (!filterPanel) return;
        filterPanel.hidden = !filterPanel.hidden;
        filterToggle.setAttribute('aria-expanded', String(!filterPanel.hidden));
    });

    const updateFilterBadge = function () {
        if (!form || !filterBadge) return;
        const activeCount = filterNames.filter((name) => String(form.elements[name]?.value || '').trim() !== '').length;
        filterBadge.textContent = String(activeCount);
        filterBadge.hidden = activeCount === 0;
    };
    filterPanel?.querySelectorAll('select, input').forEach((field) => {
        field.addEventListener('input', updateFilterBadge);
        field.addEventListener('change', updateFilterBadge);
    });

    const table = document.getElementById('my-tire-requests-table');
    if (!table || !window.jQuery || !jQuery.fn.DataTable) return;
    const dataTable = jQuery(table).DataTable({
        paging: true,
        searching: true,
        info: true,
        dom: 'lrtip',
        order: [[0, 'desc']],
        autoWidth: false,
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        language: {
            lengthMenu: <?= json_encode(lang('Tire.dataTableLengthMenu'), JSON_THROW_ON_ERROR) ?>,
            info: 'Showing _START_ to _END_ of _TOTAL_ requests',
            infoEmpty: 'Showing 0 to 0 of 0 requests',
            infoFiltered: ' (filtered from _MAX_ total requests)',
            zeroRecords: 'No matching requests found',
            emptyTable: 'No requests available',
            processing: <?= json_encode(lang('Tire.dataTableProcessing'), JSON_THROW_ON_ERROR) ?>,
            paginate: {
                previous: <?= json_encode(lang('Tire.dataTablePrevious'), JSON_THROW_ON_ERROR) ?>,
                next: <?= json_encode(lang('Tire.dataTableNext'), JSON_THROW_ON_ERROR) ?>,
            },
        },
        columnDefs: [{ orderable: false, searchable: false, targets: [-1] }],
        drawCallback: function () {
            const page = this.api().page.info();
            if (count) count.textContent = new Intl.NumberFormat().format(page.recordsDisplay);
        },
    });
    if (search) {
        if (search.value) dataTable.search(search.value).draw();
        jQuery(search).on('input.tireRequestList', function () {
            dataTable.search(this.value).draw();
        });
    }
});
</script>
<script>
document.body.addEventListener('htmx:afterSwap', (event) => {
    if (event.detail?.target?.id !== 'modals-container') return;
    const modal = document.querySelector('#modals-container #modal');
    if (!modal) return;
    requestAnimationFrame(() => { modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); document.querySelector('#modal-backdrop')?.classList.add('show'); });
});
function closeTireAssignmentModal() { document.querySelector('#modals-container #modal')?.classList.remove('show'); document.querySelector('#modal-backdrop')?.classList.remove('show'); setTimeout(() => { const target = document.getElementById('modals-container'); if (target) target.innerHTML = ''; }, 150); }
</script>
<div id="modals-container"></div>
<?php $this->endSection() ?>
