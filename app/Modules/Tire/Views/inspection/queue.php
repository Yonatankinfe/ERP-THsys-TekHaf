<?php $this->extend('master'); ?>
<?php $this->section('main') ?>
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><h1 class="h3 mb-1">Tire inspection queue</h1><p class="text-muted mb-0">Record measured findings, then review and authorize them through separate stages.</p></div>
    </div>
    <form method="get" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-2"><label class="form-label">Status</label><select class="form-select" name="status"><option value="ALL">All</option><?php foreach ($statuses as $status): ?><option value="<?= esc($status) ?>" <?= strtoupper((string) ($filters['status'] ?? 'PENDING')) === $status ? 'selected' : '' ?>><?= esc(ucwords(strtolower(str_replace('_', ' ', $status)))) ?></option><?php endforeach ?></select></div>
            <div class="col-md-3"><label class="form-label">Vehicle</label><select class="form-select" name="vehicle_id"><option value="">All vehicles</option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number) ?></option><?php endforeach ?></select></div>
            <div class="col-md-2"><label class="form-label">Priority</label><select class="form-select" name="priority"><option value="">All</option><?php foreach (['LOW','MEDIUM','HIGH','EMERGENCY'] as $priority): ?><option value="<?= $priority ?>" <?= strtoupper((string) ($filters['priority'] ?? '')) === $priority ? 'selected' : '' ?>><?= esc($priority) ?></option><?php endforeach ?></select></div>
            <div class="col-md-2"><label class="form-label">From</label><input class="form-control" type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>"></div>
            <div class="col-md-2"><label class="form-label">To</label><input class="form-control" type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>"></div>
            <div class="col-md-1 form-check ms-2"><input class="form-check-input" type="checkbox" name="safety_fail" value="1" id="safety-fail" <?= ! empty($filters['safety_fail']) ? 'checked' : '' ?>><label class="form-check-label" for="safety-fail">Safety fail</label></div>
            <div class="col-12 d-flex gap-2"><button class="btn btn-primary">Filter</button><a class="btn btn-outline-secondary" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections')) ?>">Clear</a></div>
        </div>
    </form>
    <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Request No</th><th>Vehicle / Trailer</th><th>Position</th><th>Tyre Serial</th><th>Type</th><th>Priority</th><th>Requested</th><th>Status</th><th>Inspector</th><th>Action</th></tr></thead>
        <tbody>
        <?php if ($requests === []): ?><tr><td colspan="10" class="text-center py-4 text-muted">No tire requests match these filters.</td></tr><?php endif ?>
        <?php foreach ($requests as $row):
            $requestHash = rawurlencode((string) $row->hash_id);
            $inspectionHash = rawurlencode((string) ($row->inspection_hash ?? ''));
            $inspectionStatus = (string) ($row->inspection_status ?? '');
            $priority = strtoupper((string) ($row->priority ?? 'MEDIUM'));
            $inspectorName = trim((string) ($row->inspector_name ?? '')) ?: '—';
        ?>
            <tr>
                <td><a href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $requestHash)) ?>"><?= esc($row->request_number ?: 'Draft') ?></a></td>
                <td><strong><?= esc($row->vehicle_plate ?? '—') ?></strong><?php if (! empty($row->trailer_plate)): ?><div class="small text-muted">Trailer <?= esc($row->trailer_plate) ?></div><?php endif ?></td>
                <td><?= esc($row->position_code ?? '—') ?></td>
                <td><?= esc($row->serial_no ?? 'Empty position') ?></td>
                <td><?= esc(ucwords(strtolower(str_replace('_', ' ', (string) $row->request_type)))) ?></td>
                <td><span class="badge text-bg-<?= $priority === 'EMERGENCY' ? 'danger' : ($priority === 'HIGH' ? 'warning' : 'secondary') ?>"><?= esc($priority) ?></span></td>
                <td><?= esc($row->request_date) ?></td>
                <td><?php if (! empty($row->safety_fail)): ?><span class="badge text-bg-danger">SAFETY FAIL</span><?php else: ?><span class="badge text-bg-light text-dark"><?= esc($row->status) ?></span><?php endif ?><div class="small text-muted"><?= esc($inspectionStatus ?: 'Not inspected') ?></div></td>
                <td><?= esc($inspectorName) ?></td>
                <td class="text-nowrap">
                    <?php if ($inspectionHash !== '' && in_array($inspectionStatus, ['DRAFT','RETURNED_FOR_REWORK'], true)): ?>
                        <a class="btn btn-sm btn-primary" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $inspectionHash . '/edit')) ?>">Continue Draft</a>
                    <?php elseif (! in_array(strtoupper((string) $row->status), ['PENDING','SUBMITTED','REQUESTED'], true)): ?>
                        <?php if ($inspectionHash !== ''): ?><a class="btn btn-sm btn-outline-primary" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $inspectionHash)) ?>">View</a><?php endif ?>
                    <?php else: ?>
                        <a class="btn btn-sm btn-primary" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $requestHash . '/create')) ?>">Record Inspection</a>
                    <?php endif ?>
                    <?php if ($inspectionHash !== '' && $inspectionStatus === 'SUBMITTED'): ?><a class="btn btn-sm btn-outline-success" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $inspectionHash . '/verify')) ?>">Verify</a><?php endif ?>
                    <?php if ($inspectionHash !== '' && $inspectionStatus === 'VERIFIED' && strtoupper((string) $row->status) !== 'COMPLETED'): ?><a class="btn btn-sm btn-outline-success" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $inspectionHash . '/approve')) ?>">Approve</a><?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div></div>
</div>
<?php $this->endSection() ?>
