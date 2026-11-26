<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<style>
    .ti-inspection-table { min-width: 1120px; }
    .ti-inspection-table .ti-request-link { white-space: nowrap; }
    .ti-inspection-table .ti-actions-cell { width: 1%; text-align: right; }
    .ti-inspection-table .ti-priority { font-size: .7rem; }
    .ti-inspection-table .ti-status-cell { min-width: 140px; }
    .ti-inspection-table .ti-date-cell { white-space: nowrap; }
    @media (max-width: 767.98px) {
        .ti-inspection-header { align-items: flex-start; }
        .ti-inspection-header p { max-width: 38rem; }
        .ti-inspection-advanced { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 480px) {
        .ti-inspection-advanced { grid-template-columns: minmax(0, 1fr); }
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
foreach ($requests as $requestRow) {
    if (! empty($requestRow->safety_fail)) $safetyFailCount++;
    if (in_array((string) ($requestRow->inspection_status ?? ''), ['DRAFT', 'RETURNED_FOR_REWORK'], true)) $inspectionDraftCount++;
    if ((string) ($requestRow->inspection_status ?? '') === 'SUBMITTED') $verificationCount++;
}
?>

<div class="tm-master">
    <x-page-head>
        <div class="tm-page-header ti-inspection-header">
            <div>
                <h2>Tire Inspection</h2>
                <p>Review tire inspection requests, record findings, and follow each inspection through verification and approval.</p>
            </div>
        </div>
    </x-page-head>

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
                <label class="tm-search" for="inspection-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="inspection-search" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="Search requests, vehicles, tires..." aria-label="Search tire inspection requests"></label>
                <select class="form-select tm-filter" name="status" aria-label="Inspection status">
                    <option value="ALL" <?= $selectedStatus === 'ALL' ? 'selected' : '' ?>>All statuses</option>
                    <?php foreach ($statuses as $status): if (strtoupper((string) $status) === 'ALL') continue; ?>
                        <option value="<?= esc($status) ?>" <?= $selectedStatus === strtoupper((string) $status) ? 'selected' : '' ?>><?= esc($formatStatus((string) $status)) ?></option>
                    <?php endforeach; ?>
                </select>
                <select class="form-select tm-filter" name="vehicle_id" aria-label="Vehicle">
                    <option value="">All vehicles</option>
                    <?php foreach ($vehicles as $vehicle): ?>
                        <option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-light border d-flex align-items-center px-4 rounded-pill" type="submit"><i class="fas fa-sliders-h me-2" aria-hidden="true"></i>Filter</button>

                <details class="tm-toolbar-details ti-inspection-details" <?= (! empty($filters['priority']) || ! empty($filters['date_from']) || ! empty($filters['date_to']) || ! empty($filters['safety_fail'])) ? 'open' : '' ?>>
                    <summary><i class="fas fa-sliders-h" aria-hidden="true"></i> More filters</summary>
                    <div class="tm-advanced-grid ti-inspection-advanced">
                        <label class="tm-filter-label">Priority
                            <select class="form-select" name="priority"><option value="">All priorities</option><?php foreach (['LOW', 'MEDIUM', 'HIGH', 'EMERGENCY'] as $priority): ?><option value="<?= esc($priority) ?>" <?= strtoupper((string) ($filters['priority'] ?? '')) === $priority ? 'selected' : '' ?>><?= esc(ucwords(strtolower($priority))) ?></option><?php endforeach; ?></select>
                        </label>
                        <label class="tm-filter-label">Requested from<input class="form-control" type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>"></label>
                        <label class="tm-filter-label">Requested to<input class="form-control" type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>"></label>
                        <label class="tm-filter-label ti-safety-filter"><span>Safety</span><span class="form-check"><input class="form-check-input" type="checkbox" name="safety_fail" value="1" id="safety-fail" <?= ! empty($filters['safety_fail']) ? 'checked' : '' ?>><label class="form-check-label" for="safety-fail">Safety fails only</label></span></label>
                    </div>
                    <div class="tm-toolbar-actions">
                        <a class="btn btn-light me-auto" href="<?= url_to('tire-inspection-list') ?>" id="clear-inspection-filters">Clear filters</a>
                        <button class="btn btn-primary" type="submit">Apply filters</button>
                    </div>
                </details>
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
                            $inspectionLabel = $inspectionStatus !== '' ? $formatStatus($inspectionStatus) : 'Not inspected';
                            $actions = [];
                            if ($inspectionHash !== '' && in_array($inspectionStatus, ['DRAFT', 'RETURNED_FOR_REWORK'], true)) {
                                $actions[] = ['Continue draft', site_url(ADMIN_AREA . '/tires/inspections/' . $inspectionHash . '/edit')];
                            } elseif (! in_array($requestStatus, ['PENDING', 'SUBMITTED', 'REQUESTED'], true)) {
                                if ($inspectionHash !== '') $actions[] = ['View inspection', site_url(ADMIN_AREA . '/tires/inspections/' . $inspectionHash)];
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
                                    <span class="tm-cell-sub"><?= esc($inspectionLabel) ?></span>
                                </td>
                                <td><?= esc($inspectorName) ?></td>
                                <td class="ti-actions-cell text-nowrap">
                                    <div class="d-flex justify-content-end align-items-center flex-wrap gap-1">
                                        <?php if ($actions !== []): ?>
                                            <div class="dropdown">
                                            <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true" title="Inspection actions" aria-label="Inspection actions: <?= esc($row->request_number ?: 'Draft') ?>"><i class="fas fa-ellipsis-v" aria-hidden="true"></i></button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                <?php foreach ($actions as [$actionLabel, $actionUrl]): ?><li><a class="dropdown-item" href="<?= esc($actionUrl) ?>"><?= esc($actionLabel) ?></a></li><?php endforeach; ?>
                                            </ul>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($canSubmitRow): ?><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $inspectionHash . '/submit-for-approval')) ?>" onsubmit="return confirm('Submit this inspected tire for approval?')"><?= csrf_field() ?><button class="btn btn-sm btn-success" type="submit">Submit for approval</button></form><?php endif; ?>
                                        <?php if ($canRejectRow): ?><button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#reject-inspection-list-modal" data-reject-url="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $inspectionHash . '/reject')) ?>">Reject</button><?php endif; ?>
                                        <?php if ($actions === [] && ! $canSubmitRow && ! $canRejectRow): ?><span class="text-muted">—</span><?php endif; ?>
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
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-reject-url]');
        if (button && rejectForm) rejectForm.action = button.dataset.rejectUrl || '';
    });

    const table = document.getElementById('tire-inspection-table');
    const search = document.getElementById('inspection-search');
    const count = document.getElementById('inspection-request-count');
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
        },
    });

    if (search) {
        dataTable.search(search.value).draw();
        $(search).on('input.tireInspection', function () {
            dataTable.search(this.value).draw();
        });
    }
})();
</script>
<?php $this->endSection() ?>
