<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<style>
    .ti-inspection-table { min-width: 1120px; }
    .ti-inspection-table .ti-request-link { white-space: nowrap; }
    .ti-inspection-table .ti-actions-cell { width: 62px; text-align: right; white-space: nowrap; }
    .ti-inspection-table .ti-priority { font-size: .7rem; }
    .ti-inspection-table .ti-status-cell { min-width: 140px; }
    .ti-inspection-table .ti-date-cell { white-space: nowrap; }
    .ti-inspection-qv-backdrop { z-index: 1060; opacity: .48; }
    .ti-inspection-qv { z-index: 1065; overflow-y: auto; }
    .ti-inspection-qv-card { overflow: hidden; border: 1px solid #e0e7ef; border-radius: 16px; box-shadow: 0 24px 70px rgba(15,35,60,.22); font-weight: 400; }
    .ti-inspection-qv :is(h2,h3,p,span,small,button,a) { font-weight: 400; }
    .ti-inspection-qv-head { display: flex; align-items: center; flex: 0 0 auto; gap: 14px; padding: 18px 22px; border-bottom: 1px solid #e8edf2; background: linear-gradient(120deg,#f6faff,#fff); }
    .ti-inspection-qv-icon { display: grid; width: 44px; height: 44px; flex: 0 0 44px; place-items: center; border-radius: 13px; color: #155a9f; background: #e6f1fc; font-size: 1.1rem; }
    .ti-inspection-qv-heading { flex: 1; min-width: 0; }
    .ti-inspection-qv-eyebrow { display: block; margin-bottom: 3px; color: #718096; font-size: .67rem; letter-spacing: .06em; text-transform: uppercase; }
    .ti-inspection-qv-heading h2 { margin: 0; color: #1b2d42; font-size: 1.08rem; }
    .ti-inspection-qv-heading p { margin: 4px 0 0; color: #6c7b8d; font-size: .78rem; }
    .ti-inspection-qv-head-actions { display: flex; align-items: center; flex: 0 0 auto; gap: 10px; }
    .ti-inspection-qv-head-actions .btn-close { position: static; flex: 0 0 auto; width: 1rem; height: 1rem; padding: .5rem; margin: 0; box-sizing: content-box; border-radius: 50%; background-color: rgba(var(--bs-secondary-rgb),.1); }
    .ti-inspection-qv-body { display: grid; min-height: 0; gap: 14px; max-height: min(72vh,760px); padding: 18px 22px; overflow-y: auto; }
    .ti-inspection-qv-grid,.ti-inspection-qv-reading-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 10px; }
    .ti-inspection-qv-grid article,.ti-inspection-qv-reading-grid article { min-width: 0; padding: 11px 13px; border: 1px solid #e7ebef; border-radius: 10px; background: #fff; }
    .ti-inspection-qv-grid small,.ti-inspection-qv-reading-grid small { display: block; margin-bottom: 4px; color: #748193; font-size: .67rem; letter-spacing: .035em; text-transform: uppercase; }
    .ti-inspection-qv-grid article > span,.ti-inspection-qv-reading-grid article > span { display: block; color: #25384d; font-size: .82rem; overflow-wrap: anywhere; }
    .ti-inspection-qv-readings,.ti-inspection-qv-complaint { padding: 14px 16px; border: 1px solid #e5eaf0; border-radius: 11px; background: #f9fbfd; }
    .ti-inspection-qv-section-heading { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 9px; }
    .ti-inspection-qv-section-heading .ti-inspection-qv-eyebrow { margin: 0; }
    .ti-inspection-qv-readings .tm-status-badge { flex: 0 0 auto; }
    .ti-inspection-qv-empty-reading,.ti-inspection-qv-not-started p,.ti-inspection-qv-complaint p { margin: 7px 0 0; color: #566579; font-size: .82rem; line-height: 1.55; overflow-wrap: anywhere; }
    .ti-inspection-qv-not-started { border-color: #e7ebef; }
    .ti-inspection-qv-complaint h3 { margin: 2px 0 0; color: #26384b; font-size: .9rem; }
    .ti-inspection-qv-footer { display: flex; flex: 0 0 auto; justify-content: flex-end; padding: 14px 22px; border-top: 1px solid #e8edf2; background: #fff; }
    .ti-inspection-qv-show { display: inline-flex; align-items: center; justify-content: center; min-height: 38px; padding: 7px 18px; border: 1px solid #cbd5e1; border-radius: 999px; color: #31506f; background: #fff; font-size: .82rem; text-decoration: none; }
    .ti-inspection-qv-show:hover { border-color: #9fb2c7; color: #1d4166; background: #f7faff; }
    @media (max-width: 767.98px) {
        .ti-inspection-header { align-items: flex-start; }
        .ti-inspection-header p { max-width: 38rem; }
        .ti-inspection-advanced { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 480px) {
        .ti-inspection-advanced { grid-template-columns: minmax(0, 1fr); }
        .ti-inspection-qv-head { align-items: flex-start; gap: 10px; padding: 14px; }
        .ti-inspection-qv-icon { width: 38px; height: 38px; flex-basis: 38px; }
        .ti-inspection-qv-head-actions { gap: 7px; }
        .ti-inspection-qv-body { max-height: calc(100vh - 150px); padding: 14px; }
        .ti-inspection-qv-footer { padding: 12px 14px; }
        .ti-inspection-qv-grid,.ti-inspection-qv-reading-grid { grid-template-columns: 1fr; }
    }
</style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
$filters = $filters ?? [];
$requests = $requests ?? [];
$statuses = $statuses ?? [];
$vehicles = $vehicles ?? [];
$canSubmitForApproval = (bool) ($canSubmitForApproval ?? false);
$canRejectInspected = (bool) ($canRejectInspected ?? false);
$selectedStatus = strtoupper((string) ($filters['status'] ?? 'ALL'));
$formatStatus = static fn (string $status): string => ucwords(strtolower(str_replace('_', ' ', $status)));
$requestCount = count($requests);
$safetyFailCount = 0;
$inspectionDraftCount = 0;
$verificationCount = 0;
$filterKeys = ['status', 'vehicle_id', 'priority', 'date_from', 'date_to', 'safety_fail'];
$activeFilterCount = count(array_filter($filterKeys, static function (string $key) use ($filters): bool {
    $value = trim((string) ($filters[$key] ?? ''));
    return $key === 'status' ? ($value !== '' && strtoupper($value) !== 'ALL') : $value !== '';
}));
$filterPanelOpen = $activeFilterCount > 0;
foreach ($requests as $requestRow) {
    if (! empty($requestRow->safety_fail)) $safetyFailCount++;
    if (in_array((string) ($requestRow->inspection_status ?? ''), ['DRAFT', 'RETURNED_FOR_REWORK'], true)) $inspectionDraftCount++;
    if ((string) ($requestRow->inspection_status ?? '') === 'SUBMITTED') $verificationCount++;
}
?>

<div class="tm-master tm-list-page">
    <div class="erp-page-head mt-3 mb-2">
        <div class="erp-page-head__main">
            <nav class="erp-breadcrumb" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/tires') ?>">Tire</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tire Inspection</li>
                </ol>
            </nav>
            <h1 class="erp-page-head__title mb-0">Tire Inspection</h1>
            <p class="erp-page-head__sub">Review tire requests, record inspection findings and track decisions.</p>
        </div>
        <?php if (! empty($canViewDashboard)): ?><div class="erp-page-head__actions tm-page-actions"><a class="btn btn-outline-primary px-4" href="<?= url_to('tire-dashboard') ?>"><i class="fas fa-chart-line" aria-hidden="true"></i> Dashboard</a></div><?php endif; ?>
    </div>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="tm-flash" role="status"><i class="fas fa-check-circle me-2" aria-hidden="true"></i><?= esc($message) ?></div><?php endif; ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="tm-flash error" role="alert"><i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i><?= esc($error) ?></div><?php endif; ?>

    <section class="row g-3 tm-metrics" aria-label="Inspection request summary">
        <?php foreach ([
            ['Matching requests', $requestCount],
            ['Safety fails', $safetyFailCount],
            ['Draft inspections', $inspectionDraftCount],
            ['Awaiting verification', $verificationCount],
        ] as [$label, $value]): ?>
            <div class="col-6 col-xl-3"><article class="tm-metric"><div><div class="tm-metric-label"><?= esc($label) ?></div><div class="tm-metric-value"><?= number_format((int) $value) ?></div></div></article></div>
        <?php endforeach; ?>
    </section>

    <div class="tm-results-grid">
        <section class="tm-surface" aria-labelledby="inspection-list-title">
            <div class="tm-list-head">
                <span class="tm-list-title" id="inspection-list-title">Inspection requests</span>
                <span class="tm-list-count"><span id="inspection-request-count"><?= number_format($requestCount) ?></span> matching requests</span>
            </div>

            <form method="get" action="<?= url_to('tire-inspection-list') ?>" class="tm-toolbar" id="tire-inspection-filters">
                <div class="tm-toolbar-main">
                    <label class="tm-search" for="inspection-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="inspection-search" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="Search requests, vehicles, tires..." aria-label="Search tire inspection requests"></label>
                    <button class="tm-filter-toggle" id="inspection-filter-toggle" type="button" aria-expanded="<?= $filterPanelOpen ? 'true' : 'false' ?>" aria-controls="inspection-filter-panel"><i class="fas fa-sliders-h" aria-hidden="true"></i><span>Filter</span><span class="tm-filter-count" id="inspection-active-filter-count" aria-live="polite" <?= $activeFilterCount > 0 ? '' : 'hidden' ?>><?= $activeFilterCount ?></span></button>
                </div>
                <div class="tm-filter-panel" id="inspection-filter-panel" <?= $filterPanelOpen ? '' : 'hidden' ?>>
                    <div class="tm-filter-panel-head"><strong>Filter inspections</strong><span>Choose a filter to update the inspection list.</span></div>
                    <div class="tm-advanced-grid tm-advanced-grid--compact ti-inspection-advanced">
                        <label class="tm-filter-label">Status
                            <select class="form-select" name="status">
                                <option value="ALL" <?= $selectedStatus === 'ALL' ? 'selected' : '' ?>>All statuses</option>
                                <?php foreach ($statuses as $status): if (strtoupper((string) $status) === 'ALL') continue; ?>
                                    <option value="<?= esc($status) ?>" <?= $selectedStatus === strtoupper((string) $status) ? 'selected' : '' ?>><?= esc($formatStatus((string) $status)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="tm-filter-label">Vehicle
                            <select class="form-select" name="vehicle_id"><option value="">All vehicles</option>
                                <?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number) ?></option><?php endforeach; ?>
                            </select>
                        </label>
                        <label class="tm-filter-label">Priority
                            <select class="form-select" name="priority"><option value="">All priorities</option><?php foreach (['LOW', 'MEDIUM', 'HIGH', 'EMERGENCY'] as $priority): ?><option value="<?= esc($priority) ?>" <?= strtoupper((string) ($filters['priority'] ?? '')) === $priority ? 'selected' : '' ?>><?= esc(ucwords(strtolower($priority))) ?></option><?php endforeach; ?></select>
                        </label>
                        <label class="tm-filter-label">Requested from<input class="form-control" type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>"></label>
                        <label class="tm-filter-label">Requested to<input class="form-control" type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>"></label>
                        <label class="tm-filter-label ti-safety-filter"><span>Safety</span><span class="form-check"><input class="form-check-input" type="checkbox" name="safety_fail" value="1" id="safety-fail" <?= ! empty($filters['safety_fail']) ? 'checked' : '' ?>><span class="form-check-label">Safety fails only</span></span></label>
                    </div>
                    <div class="tm-toolbar-actions"><a class="btn btn-light me-auto" href="<?= url_to('tire-inspection-list') ?>" id="clear-inspection-filters">Clear filters</a></div>
                </div>
                <noscript><div class="tm-toolbar-actions"><button class="btn btn-primary" type="submit">Apply filters</button></div></noscript>
            </form>

            <?php if ($requests === []): ?>
                <div class="tm-surface-empty"><i class="fas fa-search" aria-hidden="true"></i>No inspection requests match these filters.</div>
            <?php else: ?>
                <div class="tm-table-wrap">
                    <table class="table align-middle tm-table ti-inspection-table" id="tire-inspection-table" dir="ltr">
                        <thead><tr><th>Request No</th><th>Vehicle / Trailer</th><th>Position</th><th>Tyre Serial</th><th>Type</th><th>Priority</th><th>Requested</th><th>Status</th><th>Inspector</th><th class="ti-actions-cell">Actions</th></tr></thead>
                        <tbody>
                        <?php foreach ($requests as $row):
                            $requestHash = rawurlencode((string) $row->hash_id);
                            $inspectionHash = rawurlencode((string) ($row->inspection_hash ?? ''));
                            $inspectionStatus = (string) ($row->inspection_status ?? '');
                            $requestStatus = strtoupper((string) ($row->status ?? ''));
                            $priority = strtoupper((string) ($row->priority ?? 'MEDIUM'));
                            $priorityTone = match ($priority) { 'EMERGENCY', 'HIGH' => 'red', 'MEDIUM' => 'amber', 'LOW' => 'blue', default => 'gray' };
                            $statusTone = match ($requestStatus !== '' ? $requestStatus : $inspectionStatus) {
                                'APPROVED', 'VERIFIED', 'COMPLETED' => 'green',
                                'INSPECTED', 'SUBMITTED', 'PENDING_APPROVAL' => 'blue',
                                'PENDING', 'REQUESTED', 'DRAFT', 'RETURNED_FOR_REWORK' => 'amber',
                                'REJECTED' => 'red',
                                default => 'gray',
                            };
                            $inspectorName = trim((string) ($row->inspector_name ?? '')) ?: '—';
                            $actions = [];
                            if ($inspectionHash !== '' && in_array($inspectionStatus, ['DRAFT', 'RETURNED_FOR_REWORK'], true)) {
                                $actions[] = ['Continue draft', site_url(ADMIN_AREA . '/tires/inspections/' . $inspectionHash . '/edit')];
                            } elseif (! in_array($requestStatus, ['PENDING', 'SUBMITTED', 'REQUESTED'], true)) {
                                if ($inspectionHash !== '') $actions[] = ['Show', site_url(ADMIN_AREA . '/tires/inspections/' . $inspectionHash)];
                            } else {
                                $actions[] = ['Record inspection', site_url(ADMIN_AREA . '/tires/inspections/' . $requestHash . '/create')];
                            }
                            $canSubmitRow = $canSubmitForApproval && $inspectionHash !== '' && $inspectionStatus === 'SUBMITTED';
                            $canRejectRow = $canRejectInspected && $inspectionHash !== '' && $inspectionStatus === 'SUBMITTED';
                        ?>
                            <tr>
                                <td><a class="ti-request-link" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $requestHash)) ?>"><?= esc($row->request_number ?: 'Draft') ?></a></td>
                                <td><strong><?= esc($row->vehicle_plate ?? '—') ?></strong><?php if (! empty($row->trailer_plate)): ?><span class="tm-cell-sub">Trailer <?= esc($row->trailer_plate) ?></span><?php endif; ?></td>
                                <td><?= esc($row->position_code ?? '—') ?></td>
                                <td><?= esc($row->serial_no ?? 'Empty position') ?></td>
                                <td><?= esc($formatStatus((string) ($row->request_type ?? ''))) ?></td>
                                <td><span class="tm-status-badge ti-priority <?= esc($priorityTone) ?>"><?= esc($formatStatus($priority)) ?></span></td>
                                <td class="ti-date-cell"><?= esc($row->request_date ?? '—') ?></td>
                                <td class="ti-status-cell">
                                    <?php if (! empty($row->safety_fail)): ?><span class="tm-status-badge red">Safety fail</span><?php else: ?><span class="tm-status-badge <?= esc($statusTone) ?>"><?= esc($formatStatus($requestStatus ?: 'UNKNOWN')) ?></span><?php endif; ?>
                                </td>
                                <td><?= esc($inspectorName) ?></td>
                            <td class="ti-actions-cell text-end text-nowrap align-middle">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true" title="Inspection actions" aria-label="Inspection actions: <?= esc($row->request_number ?: 'Draft') ?>"></button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><button class="dropdown-item" type="button" hx-get="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/requests/' . $requestHash . '/quick-view')) ?>" hx-target="#inspection-quick-view-modal-root" hx-swap="innerHTML">Quick view</button></li>
                                        <li><hr class="dropdown-divider mx-2"></li>
                                        <?php foreach ($actions as [$actionLabel, $actionUrl]): ?><li><a class="dropdown-item" href="<?= esc($actionUrl) ?>"><?= esc($actionLabel) ?></a></li><?php endforeach; ?>
                                        <?php if ($actions !== [] && ($canSubmitRow || $canRejectRow)): ?><li><hr class="dropdown-divider mx-2"></li><?php endif; ?>
                                        <?php if ($canSubmitRow): ?><li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#submit-inspection-approval-modal" data-submit-approval-url="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $inspectionHash . '/submit-for-approval')) ?>">Submit for approval</button></li><?php endif; ?>
                                        <?php if ($canRejectRow): ?><li><button class="dropdown-item text-danger" type="button" data-bs-toggle="modal" data-bs-target="#reject-inspection-list-modal" data-reject-url="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $inspectionHash . '/reject')) ?>">Reject</button></li><?php endif; ?>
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
<div id="inspection-quick-view-modal-root"></div>
<?php if ($canSubmitForApproval): ?><?= view('App\\Modules\\Tire\\Views\\inspection\\_submit_for_approval_modal') ?><?php endif; ?>
<?php if ($canRejectInspected): ?>
<div class="modal fade" id="reject-inspection-list-modal" tabindex="-1" aria-labelledby="reject-inspection-list-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <form id="reject-inspection-list-form" method="post" action="">
            <?= csrf_field() ?>
            <div class="modal-header"><h2 class="modal-title fs-5" id="reject-inspection-list-title">Reject inspection</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body"><label class="form-label" for="reject-inspection-list-reason">Reason for rejection</label><textarea class="form-control" id="reject-inspection-list-reason" name="decision_reason" rows="4" minlength="10" required></textarea><div class="form-text">Enter at least 10 characters.</div></div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger">Reject inspection</button></div>
        </form>
    </div></div>
</div>
<?php endif; ?>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
(() => {
    const rejectForm = document.getElementById('reject-inspection-list-form');
    const submitApprovalForm = document.getElementById('submit-inspection-approval-form');
    const quickViewRoot = document.getElementById('inspection-quick-view-modal-root');

    const closeQuickView = () => {
        const modal = quickViewRoot?.querySelector('#ti-inspection-quick-view');
        const backdrop = quickViewRoot?.querySelector('.ti-inspection-qv-backdrop');
        if (!modal) return;
        modal.classList.remove('show', 'd-block');
        modal.setAttribute('aria-hidden', 'true');
        backdrop?.classList.remove('show');
        document.body.classList.remove('modal-open');
        window.setTimeout(() => {
            if (quickViewRoot?.querySelector('#ti-inspection-quick-view') === modal) quickViewRoot.innerHTML = '';
        }, 300);
    };

    document.body.addEventListener('htmx:afterSwap', (event) => {
        if (event.detail?.target?.id !== 'inspection-quick-view-modal-root') return;
        const modal = document.querySelector('#inspection-quick-view-modal-root #ti-inspection-quick-view');
        const backdrop = document.querySelector('#inspection-quick-view-modal-root .ti-inspection-qv-backdrop');
        if (!modal) return;
        document.body.classList.add('modal-open');
        requestAnimationFrame(() => {
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            backdrop?.classList.add('show');
            modal.focus({ preventScroll: true });
        });
    });

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-ti-inspection-qv-close]')) closeQuickView();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && quickViewRoot?.querySelector('#ti-inspection-quick-view')) closeQuickView();
    });

    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-reject-url]');
        if (button && rejectForm) rejectForm.action = button.dataset.rejectUrl || '';
    });
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-submit-approval-url]');
        if (button && submitApprovalForm) submitApprovalForm.action = button.dataset.submitApprovalUrl || '';
    });

    const table = document.getElementById('tire-inspection-table');
    const search = document.getElementById('inspection-search');
    const count = document.getElementById('inspection-request-count');
    const form = document.getElementById('tire-inspection-filters');
    const filterPanel = document.getElementById('inspection-filter-panel');
    const filterToggle = document.getElementById('inspection-filter-toggle');
    const filterBadge = document.getElementById('inspection-active-filter-count');
    const filterNames = <?= json_encode($filterKeys, JSON_THROW_ON_ERROR) ?>;
    let filterTimer = null;

    const getActiveFilterCount = () => filterNames.filter((name) => {
        const field = form?.elements[name];
        if (!field) return false;
        const value = String(field.value || '').trim();
        return name === 'status' ? value !== '' && value.toUpperCase() !== 'ALL' : (field.type === 'checkbox' ? field.checked : value !== '');
    }).length;
    const updateFilterBadge = () => {
        const activeCount = getActiveFilterCount();
        if (filterBadge) {
            filterBadge.textContent = String(activeCount);
            filterBadge.hidden = activeCount === 0;
        }
    };

    filterToggle?.addEventListener('click', () => {
        if (!filterPanel) return;
        filterPanel.hidden = !filterPanel.hidden;
        filterToggle.setAttribute('aria-expanded', String(!filterPanel.hidden));
    });
    filterPanel?.querySelectorAll('select, input').forEach((field) => {
        field.addEventListener('change', () => {
            updateFilterBadge();
            window.clearTimeout(filterTimer);
            filterTimer = window.setTimeout(() => {
                const params = new URLSearchParams();
                if (form) {
                    new FormData(form).forEach((value, key) => {
                        const normalized = String(value).trim();
                        if (normalized !== '' && !(key === 'status' && normalized.toUpperCase() === 'ALL')) params.append(key, normalized);
                    });
                }
                const query = params.toString();
                window.location.assign(query ? `${form.action}?${query}` : form.action);
            }, 180);
        });
    });

    if (!table || typeof $.fn.DataTable === 'undefined') return;

    const dataTable = $(table).DataTable({
        paging: true,
        searching: true,
        info: true,
        dom: 'lrtip',
        order: [],
        autoWidth: false,
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        language: {
            lengthMenu: <?= json_encode(lang('Tire.dataTableLengthMenu'), JSON_THROW_ON_ERROR) ?>,
            info: <?= json_encode(lang('Tire.dataTableInfo'), JSON_THROW_ON_ERROR) ?>,
            infoEmpty: <?= json_encode(lang('Tire.dataTableInfoEmpty'), JSON_THROW_ON_ERROR) ?>,
            infoFiltered: <?= json_encode(lang('Tire.dataTableInfoFiltered'), JSON_THROW_ON_ERROR) ?>,
            zeroRecords: <?= json_encode(lang('Tire.dataTableZeroRecords'), JSON_THROW_ON_ERROR) ?>,
            emptyTable: <?= json_encode(lang('Tire.dataTableEmptyTable'), JSON_THROW_ON_ERROR) ?>,
            processing: <?= json_encode(lang('Tire.dataTableProcessing'), JSON_THROW_ON_ERROR) ?>,
            paginate: {
                previous: <?= json_encode(lang('Tire.dataTablePrevious'), JSON_THROW_ON_ERROR) ?>,
                next: <?= json_encode(lang('Tire.dataTableNext'), JSON_THROW_ON_ERROR) ?>,
            },
        },
        columnDefs: [{ orderable: false, searchable: false, targets: [9] }],
        drawCallback() {
            if (count) count.textContent = new Intl.NumberFormat().format(this.api().page.info().recordsDisplay);
            if (window.htmx) htmx.process(this.api().table().body());
        },
    });

    if (search) {
        dataTable.search(search.value).draw();
        $(search).on('input.tireInspection', function () {
            dataTable.search(this.value).draw();
        });
    }

    document.getElementById('clear-inspection-filters')?.addEventListener('click', (event) => {
        event.preventDefault();
        window.clearTimeout(filterTimer);
        window.location.assign(form?.action || event.currentTarget.href);
    });
})();
</script>
<?php $this->endSection() ?>
