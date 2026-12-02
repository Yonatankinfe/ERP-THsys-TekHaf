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

<div class="tm-master tm-list-page">
    <div class="erp-page-head mt-3 mb-2">
        <div class="erp-page-head__main">
            <nav class="erp-breadcrumb" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/tires') ?>">Tire</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tire Requests</li>
                </ol>
            </nav>
            <h1 class="erp-page-head__title mb-0">Tire Requests</h1>
            <p class="erp-page-head__sub"><?= ! empty($isDriverPortal) ? 'Submit and track requests for inspections or tire changes for your assigned vehicle.' : 'Track tire requests from inspection through approval and completion.' ?></p>
        </div>
        <?php if (! empty($canCreateRequest) || ! empty($canViewDashboard)): ?>
            <div class="erp-page-head__actions tm-page-actions">
                <?php if (! empty($canCreateRequest)): ?><a class="btn btn-primary px-4" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/create')) ?>"><i class="fas fa-plus" aria-hidden="true"></i> Request Tire Inspection</a><?php endif; ?>
                <?php if (! empty($canViewDashboard)): ?><a class="btn btn-outline-primary px-4" href="<?= url_to('tire-dashboard') ?>"><i class="fas fa-chart-line" aria-hidden="true"></i> Dashboard</a><?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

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
                                <select class="form-select" name="vehicle_id" id="tire-request-filter-vehicle">
                                    <option value="">All my vehicles</option>
                                    <?php foreach ($vehicles as $vehicle): ?>
                                        <option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                        <?php endif; ?>
                        <label class="tm-filter-label">Date from<input class="form-control tr-request-filter-date" type="text" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>" autocomplete="off"></label>
                        <label class="tm-filter-label">Date to<input class="form-control tr-request-filter-date" type="text" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>" autocomplete="off"></label>
                    </div>
                    <div class="tm-toolbar-actions">
                        <a class="btn btn-light" href="<?= esc($requestUrl) ?>" data-tire-request-clear>Clear filters</a>
                    </div>
                </div>
            </form>

            <div id="tire-request-results">
                <div class="tm-table-skeleton" id="tire-request-table-skeleton" aria-hidden="true" hidden><?php for ($skeletonRow = 0; $skeletonRow < 6; $skeletonRow++): ?><div class="tm-skeleton-row"><?php for ($skeletonCell = 0; $skeletonCell < 7; $skeletonCell++): ?><span></span><?php endfor; ?></div><?php endfor; ?></div>
                <div id="tire-request-results-content" data-request-total="<?= count($requests) ?>" aria-live="polite">
            <?php if ($requests === []): ?>
                <div class="tm-surface-empty"><i class="fas fa-dot-circle" aria-hidden="true"></i><strong>You have no tire requests yet.</strong><div>Tell the tire team what you noticed. They will inspect the tire and update this request.</div>
                    <?php if (empty($isDriverPortal) && ! empty($canCreateRequest)): ?><a class="btn btn-primary mt-3" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/create')) ?>">Request Tire Inspection</a><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="tm-table-wrap">
                    <table class="table align-middle tm-table" id="my-tire-requests-table" dir="ltr">
                        <thead><tr><th class="text-start">Request No</th><th>Vehicle</th><th>Tire / Request Type</th><th>Priority</th><th>Status</th><th>Last Updated</th><th class="text-end">Actions</th></tr></thead>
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
                                'EMERGENCY', 'HIGH' => 'red',
                                'MEDIUM' => 'amber',
                                'LOW' => 'blue',
                                default => 'gray',
                            };
                            $requestTypeLabel = $requestTypes[strtoupper((string) $item->request_type)] ?? ucwords(strtolower(str_replace('_', ' ', (string) $item->request_type)));
                            $requestNumber = $item->request_number ?: 'Draft';
                            $detailUrl = site_url(ADMIN_AREA . '/tires/my-requests/' . $hash);
                            ?>
                            <tr>
                                <td class="text-start"><a href="<?= esc($detailUrl) ?>"><?= esc($requestNumber) ?></a><span class="tm-cell-sub"><?= esc($item->request_date ?? '—') ?></span></td>
                                <td><?= esc($item->plate_number ?? '—') ?><span class="tm-cell-sub"><?= esc($item->position_code ?? 'Position not recorded') ?></span><?php if (($item->vehicle_status ?? '') === 'under_maintenance'): ?><span class="tm-cell-sub"><span class="tm-status-badge amber">Under maintenance</span></span><?php endif; ?></td>
                                <td><?= esc($item->serial_no ?? '—') ?><span class="tm-cell-sub"><?= esc($requestTypeLabel) ?></span></td>
                                <td><span class="tm-status-badge <?= $priorityTone ?>"><?= esc(ucfirst(strtolower($priority))) ?></span></td>
                                <td><span class="tm-status-badge <?= $statusTone ?>"><?= esc(ucwords(strtolower(str_replace('_', ' ', \App\Modules\Tire\Constants\TireRequestStatus::label($status))))) ?></span></td>
                                <td><?= esc($item->updated_at ?? $item->created_at ?? '—') ?></td>
                                <td class="text-end text-nowrap align-middle">
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-haspopup="true" aria-expanded="false" title="Request actions" aria-label="Actions for <?= esc($requestNumber) ?>"></button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                            <li><button class="dropdown-item" type="button" hx-get="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/quick-view')) ?>" hx-target="#modals-container" hx-swap="innerHTML">Quick view</button></li>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item" href="<?= esc($detailUrl) ?>">Show</a></li>
                                            <?php if ($status === 'DRAFT' && ! empty($canCreateRequest)): ?>
                                                <li><hr class="dropdown-divider mx-2"></li>
                                                <li><a class="dropdown-item" href="<?= esc($detailUrl . '/edit') ?>"><i class="fas fa-pen" aria-hidden="true"></i> Edit draft</a></li>
                                                <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#submit-tire-request-modal" data-submit-request-url="<?= esc($detailUrl . '/submit') ?>"><i class="fas fa-paper-plane" aria-hidden="true"></i> Submit request</button></li>
                                                <li><hr class="dropdown-divider mx-2"></li>
                                                <li><form method="post" action="<?= esc($detailUrl . '/delete') ?>" onsubmit="return confirm('Delete this draft? It will no longer appear in your requests.')"><?= csrf_field() ?><button class="dropdown-item text-danger" type="submit"><i class="fas fa-trash-alt" aria-hidden="true"></i> Delete draft</button></form></li>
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
                </div>
            </div>
        </section>
    </div>
</div>

<?php if (! empty($canCreateRequest)): ?>
<?= view('App\\Modules\\Tire\\Views\\driver_requests\\_submit_request_modal') ?>
<script>
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-submit-request-url]');
    const form = document.getElementById('submit-tire-request-form');
    if (button && form) form.action = button.dataset.submitRequestUrl || '';
});
</script>
<?php endif ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('tire-request-filters');
    const filterToggle = document.getElementById('tire-request-filter-toggle');
    const filterPanel = document.getElementById('tire-request-filter-panel');
    const filterBadge = document.getElementById('tire-request-filter-count');
    const search = document.getElementById('tr-request-search');
    const count = document.getElementById('tire-request-record-count');
    const results = document.getElementById('tire-request-results-content');
    const skeleton = document.getElementById('tire-request-table-skeleton');
    const filterNames = <?= json_encode($filterKeys, JSON_THROW_ON_ERROR) ?>;
    let dataTable = null;
    let filterApplyTimer = null;
    let requestController = null;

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

    const makeFilterUrl = function () {
        const params = new URLSearchParams();
        new FormData(form).forEach((value, key) => {
            const normalized = String(value).trim();
            if (normalized !== '') params.append(key, normalized);
        });
        const query = params.toString();
        return query ? `${form.action}?${query}` : form.action;
    };

    const showLoading = function () {
        if (skeleton) skeleton.hidden = false;
        if (results) results.hidden = true;
    };
    const hideLoading = function () {
        if (skeleton) skeleton.hidden = true;
        if (results) results.hidden = false;
    };

    const initializeTable = function () {
        const table = document.getElementById('my-tire-requests-table');
        if (!table || !window.jQuery || !jQuery.fn.DataTable) {
            dataTable = null;
            return;
        }

        dataTable = jQuery(table).DataTable({
            paging: true,
            searching: false,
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
    };

    const loadFilteredResults = async function (updateHistory = true, url = makeFilterUrl()) {
        if (!results || !form) return;
        window.clearTimeout(filterApplyTimer);
        requestController?.abort();
        requestController = new AbortController();
        showLoading();

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html'},
                signal: requestController.signal,
            });
            if (!response.ok) throw new Error(`Tire request list failed (${response.status})`);

            const html = await response.text();
            const page = new DOMParser().parseFromString(html, 'text/html');
            const nextResults = page.getElementById('tire-request-results-content');
            if (!nextResults) throw new Error('The filtered tire request results were not found.');

            if (dataTable) {
                dataTable.destroy(false);
                dataTable = null;
            }
            results.innerHTML = nextResults.innerHTML;
            results.dataset.requestTotal = nextResults.dataset.requestTotal || '0';
            results.hidden = false;
            if (skeleton) skeleton.hidden = true;
            if (count) count.textContent = new Intl.NumberFormat().format(Number(results.dataset.requestTotal));
            if (updateHistory) history.pushState({tireRequestFilters: true}, '', url);
            if (window.htmx) htmx.process(results);
            initializeTable();
        } catch (error) {
            if (error.name !== 'AbortError') {
                hideLoading();
                console.error(error);
            }
        }
    };

    const scheduleFilterUpdate = function () {
        updateFilterBadge();
        window.clearTimeout(filterApplyTimer);
        filterApplyTimer = window.setTimeout(() => {
            const url = makeFilterUrl();
            history.replaceState({tireRequestFilters: true}, '', url);
            loadFilteredResults(false, url);
        }, 220);
    };

    if (window.flatpickr) {
        filterPanel?.querySelectorAll('.tr-request-filter-date').forEach((input) => {
            if (!input._flatpickr) flatpickr(input, {dateFormat: 'Y-m-d', disableMobile: true, allowInput: true});
        });
    }
    if (window.TomSelect) {
        const vehicleSelect = document.getElementById('tire-request-filter-vehicle');
        if (vehicleSelect && !vehicleSelect.tomselect) {
            new TomSelect(vehicleSelect, {
                create: false,
                allowEmptyOption: true,
                searchField: ['text'],
                dropdownParent: 'body',
                onChange: scheduleFilterUpdate,
            });
        }
    }
    filterPanel?.querySelectorAll('select[name], input[name]').forEach((field) => {
        field.addEventListener('input', scheduleFilterUpdate);
        field.addEventListener('change', scheduleFilterUpdate);
    });

    search?.addEventListener('input', scheduleFilterUpdate);
    form?.addEventListener('submit', function (event) {
        event.preventDefault();
        loadFilteredResults(true);
    });

    document.querySelector('[data-tire-request-clear]')?.addEventListener('click', function (event) {
        event.preventDefault();
        window.clearTimeout(filterApplyTimer);
        filterPanel?.querySelectorAll('input, select').forEach((field) => {
            if (field.tomselect) field.tomselect.clear(true);
            else if (field._flatpickr) field._flatpickr.clear(false);
            else field.value = '';
        });
        if (search) search.value = '';
        updateFilterBadge();
        if (filterPanel) filterPanel.hidden = true;
        filterToggle?.setAttribute('aria-expanded', 'false');
        loadFilteredResults(true, form.action);
    });

    window.addEventListener('popstate', function () {
        window.clearTimeout(filterApplyTimer);
        const params = new URLSearchParams(window.location.search);
        Array.from(form.elements).forEach((field) => {
            if (!field.name) return;
            const value = params.get(field.name) || '';
            if (field.tomselect) field.tomselect.setValue(value, true);
            else if (field._flatpickr) value ? field._flatpickr.setDate(value, false, 'Y-m-d') : field._flatpickr.clear(false);
            else field.value = value;
        });
        const hasFilters = filterNames.some((name) => (params.get(name) || '').trim() !== '');
        updateFilterBadge();
        if (filterPanel) filterPanel.hidden = !hasFilters;
        filterToggle?.setAttribute('aria-expanded', String(hasFilters));
        loadFilteredResults(false, window.location.pathname + window.location.search);
    });

    initializeTable();
});
</script>
<script>
document.body.addEventListener('htmx:afterSwap', (event) => {
    if (event.detail?.target?.id !== 'modals-container') return;
    const modal = document.querySelector('#modals-container #modal');
    if (!modal) return;
    requestAnimationFrame(() => {
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.querySelector('#modals-container #modal-backdrop')?.classList.add('show');
        document.body.classList.add('modal-open');
        modal.focus({preventScroll:true});
    });
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && document.querySelector('#modals-container #modal')) window.closeTireRequestModal?.();
});
</script>
<div id="modals-container"></div>
<?php $this->endSection() ?>
