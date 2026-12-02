<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<style>
    .ti-review-table { min-width: 1420px; }
    .ti-review-table th { white-space: nowrap; }
    .ti-review-table .ti-review-actions { width: 1%; text-align: right; }
    .ti-review-table .ti-review-date { white-space: nowrap; }
    .ti-review-safety { color: #a12828; font-weight: 700; }
    .ti-review-muted { color: #6b7280; }
</style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
$inspections = $inspections ?? [];
$filters = $filters ?? [];
$vehicles = $vehicles ?? [];
$inspectors = $inspectors ?? [];
$canSubmitForApproval = (bool) ($canSubmitForApproval ?? false);
$canRejectInspected = (bool) ($canRejectInspected ?? false);
$statusFilter = strtoupper((string) ($filters['status'] ?? 'SUBMITTED'));
$safetyCount = count(array_filter($inspections, static fn ($row): bool => (int) $row->safety_fail === 1));
?>
<div class="tm-master tm-list-page">
    <div class="erp-page-head mt-3 mb-2">
        <div class="erp-page-head__main">
            <nav class="erp-breadcrumb" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/tires') ?>">Tire</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tire Inspection Review</li>
                </ol>
            </nav>
            <h1 class="erp-page-head__title mb-0">Tire Inspection Review</h1>
            <p class="erp-page-head__sub">Review submitted tire inspections and record the Garage Head decision.</p>
        </div>
        <?php if (! empty($canViewDashboard)): ?><div class="erp-page-head__actions tm-page-actions"><a class="btn btn-outline-primary px-4" href="<?= url_to('tire-dashboard') ?>"><i class="fas fa-chart-line" aria-hidden="true"></i> Dashboard</a></div><?php endif; ?>
    </div>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="tm-flash" role="status"><i class="fas fa-check-circle me-2" aria-hidden="true"></i><?= esc($message) ?></div><?php endif ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="tm-flash error" role="alert"><i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i><?= esc($error) ?></div><?php endif ?>

    <section class="row g-3 tm-metrics" aria-label="Inspection review summary">
        <div class="col-6 col-xl-3"><article class="tm-metric"><div><div class="tm-metric-label">Matching inspections</div><div class="tm-metric-value"><?= number_format(count($inspections)) ?></div></div></article></div>
        <div class="col-6 col-xl-3"><article class="tm-metric"><div><div class="tm-metric-label">Safety fails</div><div class="tm-metric-value"><?= number_format($safetyCount) ?></div></div></article></div>
        <div class="col-6 col-xl-3"><article class="tm-metric"><div><div class="tm-metric-label">Awaiting review</div><div class="tm-metric-value"><?= number_format(count(array_filter($inspections, static fn ($row): bool => $row->status === 'SUBMITTED'))) ?></div></div></article></div>
    </section>

    <div class="tm-results-grid"><section class="tm-surface" aria-labelledby="garage-inspections-title">
        <div class="tm-list-head"><span class="tm-list-title" id="garage-inspections-title">Inspection queue</span><span class="tm-list-count"><?= number_format(count($inspections)) ?> matching inspections</span></div>
        <form method="get" action="<?= esc(url_to('tire-inspection-queue')) ?>" class="tm-toolbar">
            <label class="tm-search" for="inspection-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="inspection-search" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="Search inspection, request, vehicle..." aria-label="Search inspections"></label>
            <select class="form-select tm-filter" name="status" aria-label="Inspection status">
                <?php foreach (['SUBMITTED' => 'Submitted', 'VERIFIED' => 'Awaiting approval', 'APPROVED' => 'Approved', 'REJECTED' => 'Rejected', 'RETURNED_FOR_REWORK' => 'Returned for rework', 'ALL' => 'All review statuses'] as $value => $label): ?><option value="<?= esc($value) ?>" <?= $statusFilter === $value ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach ?>
            </select>
            <select class="form-select tm-filter" name="vehicle_id" aria-label="Vehicle"><option value="">All vehicles</option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number) ?></option><?php endforeach ?></select>
            <button class="btn btn-light border d-flex align-items-center px-4 rounded-pill" type="submit"><i class="fas fa-sliders-h me-2" aria-hidden="true"></i>Filter</button>
            <details class="tm-toolbar-details" <?= (! empty($filters['date_from']) || ! empty($filters['date_to']) || ! empty($filters['safety_fail']) || ! empty($filters['inspector_id'])) ? 'open' : '' ?>>
                <summary><i class="fas fa-sliders-h" aria-hidden="true"></i> More filters</summary>
                <div class="tm-advanced-grid">
                    <label class="tm-filter-label">Submitted from<input class="form-control" type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>"></label>
                    <label class="tm-filter-label">Submitted to<input class="form-control" type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>"></label>
                    <label class="tm-filter-label">Inspector<select class="form-select" name="inspector_id"><option value="">All inspectors</option><?php foreach ($inspectors as $inspector): $name = trim((string) ($inspector->first_name ?? '') . ' ' . (string) ($inspector->last_name ?? '')) ?: ($inspector->username ?? ''); ?><option value="<?= (int) $inspector->id ?>" <?= (string) ($filters['inspector_id'] ?? '') === (string) $inspector->id ? 'selected' : '' ?>><?= esc($name) ?></option><?php endforeach ?></select></label>
                    <label class="tm-filter-label">Safety<span class="form-check mt-1"><input class="form-check-input" type="checkbox" name="safety_fail" value="1" id="safety-fail" <?= ! empty($filters['safety_fail']) ? 'checked' : '' ?>><span class="form-check-label">Safety fails only</span></span></label>
                </div>
                <div class="tm-toolbar-actions"><a class="btn btn-light me-auto" href="<?= esc(url_to('tire-inspection-queue')) ?>">Clear filters</a><button class="btn btn-primary" type="submit">Apply filters</button></div>
            </details>
        </form>

        <?php if ($inspections === []): ?>
            <div class="tm-surface-empty"><i class="fas fa-clipboard-check" aria-hidden="true"></i>No inspections match these filters.</div>
        <?php else: ?>
            <div class="tm-table-wrap"><table class="table align-middle tm-table ti-review-table" id="tire-review-table" dir="ltr">
                <thead><tr><th>Inspection No</th><th>Request No</th><th>Vehicle</th><th>Position</th><th>Tire Serial</th><th>Pressure</th><th>Tread</th><th>Finding</th><th>System recommendation</th><th>Safety fail</th><th>Inspector</th><th>Submitted at</th><th>Status</th><th>Action</th></tr></thead>
                <tbody><?php foreach ($inspections as $row):
                    $hash = rawurlencode((string) $row->hash_id);
                    $status = (string) $row->status;
                    $tone = match ($status) { 'SUBMITTED' => 'blue', 'APPROVED' => 'green', 'REJECTED' => 'red', default => 'amber' };
                    $inspectorName = trim((string) ($row->inspector_name ?? '')) ?: (string) ($row->inspector_username ?? '—');
                    $canSubmitRow = $canSubmitForApproval && $status === 'SUBMITTED';
                    $canRejectRow = $canRejectInspected && $status === 'SUBMITTED';
                ?>
                    <tr>
                        <td><a href="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash)) ?>"><strong><?= esc($row->inspection_number) ?></strong></a></td>
                        <td><?= esc($row->request_number ?? '—') ?></td>
                        <td><strong><?= esc($row->vehicle_plate ?? '—') ?></strong><?php if (! empty($row->trailer_plate)): ?><span class="tm-cell-sub">Trailer <?= esc($row->trailer_plate) ?></span><?php endif ?></td>
                        <td><?= esc($row->position_code ?? '—') ?></td>
                        <td><?= esc($row->snapshot_serial_no ?: ($row->serial_no ?? 'Empty position')) ?></td>
                        <td><?= $row->pressure_bar === null ? '—' : esc(number_format((float) $row->pressure_bar, 2) . ' bar') ?></td>
                        <td><?= $row->tread_depth_mm === null ? '—' : esc(number_format((float) $row->tread_depth_mm, 2) . ' mm') ?></td>
                        <td><?= esc(ucwords(strtolower(str_replace('_', ' ', (string) ($row->inspector_finding ?? '—'))))) ?></td>
                        <td><?= esc(ucwords(strtolower(str_replace('_', ' ', (string) ($row->system_recommendation ?? '—'))))) ?><span class="tm-cell-sub"><?= esc($row->recommendation_reason ?? '') ?></span></td>
                        <td><?= (int) $row->safety_fail === 1 ? '<span class="ti-review-safety">Yes</span>' : '<span class="ti-review-muted">No</span>' ?></td>
                        <td><?= esc($inspectorName) ?></td>
                        <td class="ti-review-date"><?= esc($row->submitted_at ?? '—') ?></td>
                        <td><span class="tm-status-badge <?= esc($tone) ?>"><?= esc(ucwords(strtolower(str_replace('_', ' ', $status)))) ?></span></td>
                        <td class="ti-review-actions"><div class="d-flex justify-content-end flex-wrap gap-1">
                            <a class="btn btn-sm btn-outline-primary" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash)) ?>">Review</a>
                            <?php if ($canSubmitRow): ?><button class="btn btn-sm btn-success" type="button" data-bs-toggle="modal" data-bs-target="#submit-inspection-approval-modal" data-submit-approval-url="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/submit-for-approval')) ?>">Submit for approval</button><?php endif ?>
                            <?php if ($canRejectRow): ?><button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#reject-review-inspection-modal" data-reject-review-url="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/reject')) ?>">Reject</button><?php endif ?>
                        </div></td>
                    </tr>
                <?php endforeach ?></tbody>
            </table></div>
        <?php endif ?>
    </section></div>
</div>
<?php if ($canSubmitForApproval): ?><?= view('App\\Modules\\Tire\\Views\\inspection\\_submit_for_approval_modal') ?><?php endif ?>
<?php if ($canRejectInspected): ?>
<div class="modal fade" id="reject-review-inspection-modal" tabindex="-1" aria-labelledby="reject-review-inspection-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <form id="reject-review-inspection-form" method="post" action="">
            <?= csrf_field() ?>
            <div class="modal-header"><h2 class="modal-title fs-5" id="reject-review-inspection-title">Reject inspection</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body"><label class="form-label" for="reject-review-inspection-reason">Reason for rejection</label><textarea class="form-control" id="reject-review-inspection-reason" name="decision_reason" rows="4" minlength="10" required></textarea><div class="form-text">Enter at least 10 characters.</div></div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger">Reject inspection</button></div>
        </form>
    </div></div>
</div>
<?php endif ?>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
(() => {
    const submitApprovalForm = document.getElementById('submit-inspection-approval-form');
    const rejectForm = document.getElementById('reject-review-inspection-form');
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-submit-approval-url]');
        if (button && submitApprovalForm) submitApprovalForm.action = button.dataset.submitApprovalUrl || '';
    });
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-reject-review-url]');
        if (button && rejectForm) rejectForm.action = button.dataset.rejectReviewUrl || '';
    });

    const table = document.getElementById('tire-review-table');
    if (table && typeof $.fn.DataTable !== 'undefined') $(table).DataTable({paging:true, searching:true, info:true, autoWidth:false, pageLength:25, order:[[11,'asc']], columnDefs:[{orderable:false,searchable:false,targets:[13]}]});
})();
</script>
<?php $this->endSection() ?>
