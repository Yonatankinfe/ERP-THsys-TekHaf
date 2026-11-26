<?php
$this->extend('master');
$hash = rawurlencode((string) $inspection->hash_id);
$request = $inspection->request;
$timeline = $inspection->timeline ?? [];
$history = $inspection->history ?? [];
$policy = $inspection->policy ?? [];
$backUrl = ($canSubmitForApproval || $canApprove || $canReject || ! $canEdit) ? site_url(ADMIN_AREA . '/tires/inspection-requests') : site_url(ADMIN_AREA . '/tires/inspections');
$trailerVehicles = $reviewOptions['trailers'] ?? [];
$trailerPositions = $reviewOptions['trailer_positions'] ?? [];
?>
<?php $this->section('main') ?>
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
        <div>
            <a class="small text-decoration-none" href="<?= esc($backUrl) ?>">← Inspection queue</a>
            <h1 class="h3 mt-2 mb-1">Inspection <?= esc($inspection->inspection_number) ?></h1>
            <div class="text-muted"><?= esc($request->request_number ?? '—') ?> · <?= esc($inspection->inspection_date) ?> · <?= esc($inspection->status) ?></div>
        </div>
        <?php if ($canEdit || $canSubmitForApproval || $canApprove || $canReject || $canReturnForRework): ?>
            <div class="d-flex flex-wrap gap-2">
                <?php if ($canEdit): ?><a class="btn btn-outline-primary" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/edit')) ?>">Edit draft</a><?php endif ?>
                <?php if ($canSubmitForApproval): ?>
                    <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/submit-for-approval')) ?>" onsubmit="return confirm('Submit this inspected tire for approval?')">
                        <?= csrf_field() ?><button class="btn btn-primary" type="submit">Submit for approval</button>
                    </form>
                <?php endif ?>
                <?php if ($canApprove): ?><button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#approve-inspection-modal">Approve</button><?php endif ?>
                <?php if ($canReject): ?><button class="btn btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#reject-inspection-modal">Reject</button><?php endif ?>
                <?php if ($canReturnForRework): ?><button class="btn btn-outline-warning" type="button" data-bs-toggle="modal" data-bs-target="#rework-inspection-modal">Return for rework</button><?php endif ?>
            </div>
        <?php endif ?>
    </div>

    <?= view('App\\Modules\\Tire\\Views\\inspection\\_evidence', ['inspection' => $inspection]) ?>

    <div class="card mb-3"><div class="card-body">
        <h2 class="h6 text-uppercase text-muted">Inspection record</h2>
        <div class="row g-3">
            <div class="col-md-3"><small class="text-muted">Inspector</small><div><?= esc($inspection->inspector_name ?? ('User #' . $inspection->inspector_user_id)) ?></div></div>
            <div class="col-md-3"><small class="text-muted">Submitted</small><div><?= esc($inspection->submitted_at ?? $inspection->inspected_at ?? 'Not submitted') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Reviewed by / at</small><div><?= esc($inspection->reviewed_by ? 'User #' . $inspection->reviewed_by : '—') ?> · <?= esc($inspection->reviewed_at ?? '—') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Approved by / at</small><div><?= esc($inspection->approver_name ?? ($inspection->approved_by ? 'User #' . $inspection->approved_by : '—')) ?> · <?= esc($inspection->approved_at ?? '—') ?></div></div>
            <?php if ($inspection->rejected_by): ?><div class="col-md-3"><small class="text-muted">Rejected by / at</small><div>User #<?= esc($inspection->rejected_by) ?> · <?= esc($inspection->rejected_at ?? '—') ?></div></div><?php endif ?>
            <?php if ($inspection->rework_note): ?><div class="col-md-6"><small class="text-muted">Rework note</small><div><?= nl2br(esc($inspection->rework_note)) ?></div></div><?php endif ?>
            <?php if ($inspection->decision_note || $inspection->decision_reason): ?><div class="col-md-6"><small class="text-muted">Decision note</small><div><?= nl2br(esc($inspection->decision_note ?: $inspection->decision_reason)) ?></div></div><?php endif ?>
            <?php if ($inspection->authorized_source): ?><div class="col-md-3"><small class="text-muted">Authorized source</small><div><?= esc($inspection->authorized_source) ?></div></div><?php endif ?>
            <?php if ((int) $inspection->physical_visit_confirmed === 1): ?><div class="col-md-3"><small class="text-muted">Physical visit</small><div>Confirmed · <?= esc($inspection->physical_visit_at ?? '—') ?></div></div><?php endif ?>
            <?php if ((int) $inspection->requires_transport_head === 1): ?><div class="col-md-6"><small class="text-warning">Further approval required</small><div>Cannibalization requires Transport Head approval before any cross-vehicle move.</div></div><?php endif ?>
        </div>
    </div></div>

    <div class="card mb-3"><div class="card-body">
        <h2 class="h6 text-uppercase text-muted">Frozen policy snapshot</h2>
        <div class="row g-3 small">
            <div class="col-md-3">Standard / low pressure: <strong><?= esc($inspection->policy_pressure_standard ?? '—') ?> / <?= esc($inspection->policy_pressure_low ?? '—') ?> bar</strong></div>
            <div class="col-md-3">Low pressure warning: <strong><?= esc($inspection->policy_low_warning_percent ?? '—') ?>%</strong></div>
            <div class="col-md-3">Minimum tread: <strong><?= esc($inspection->policy_min_tread ?? '—') ?> mm</strong></div>
            <div class="col-md-3">Trailer minimum: <strong><?= esc($inspection->policy_min_trailer_tread ?? '—') ?> mm</strong></div>
            <div class="col-md-3">Truck limit / total life: <strong><?= esc($inspection->policy_truck_limit_km ?? '—') ?> / <?= esc($inspection->policy_total_life_km ?? '—') ?> km</strong></div>
            <div class="col-md-3">Long storage: <strong><?= esc($inspection->policy_long_storage_days ?? '—') ?> days</strong></div>
            <div class="col-md-3">Effective date: <strong><?= esc($inspection->policy_effective_date ?? '—') ?></strong></div>
            <div class="col-md-3">Parameter IDs: <code><?= esc($inspection->policy_parameter_ids ?? '—') ?></code></div>
        </div>
    </div></div>

    <div class="card"><div class="card-body">
        <h2 class="h6 text-uppercase text-muted">Inspection timeline</h2>
        <?php if ($timeline === []): ?>
            <p class="text-muted mb-0">No tire activity entries are available for this inspection.</p>
        <?php else: ?>
            <div class="table-responsive"><table class="table table-sm align-middle mb-0">
                <thead><tr><th>Time</th><th>Action</th><th>Change</th><th>Details</th><th>By</th></tr></thead>
                <tbody><?php foreach ($timeline as $event): ?>
                    <tr><td class="text-nowrap"><?= esc($event->changed_at ?? '—') ?></td><td><?= esc(str_replace('_', ' ', (string) $event->action_type)) ?></td><td><?= esc($event->field_changed ?? '—') ?><?= $event->old_value !== null || $event->new_value !== null ? ': ' . esc((string) $event->old_value . ' → ' . (string) $event->new_value) : '' ?></td><td><?= esc($event->comment ?? '—') ?></td><td><?= esc(trim((string) ($event->first_name ?? '') . ' ' . (string) ($event->last_name ?? '')) ?: ($event->username ?? '—')) ?></td></tr>
                <?php endforeach ?></tbody>
            </table></div>
        <?php endif ?>
    </div></div>
</div>
<?php if ($canApprove): ?>
<div class="modal fade" id="approve-inspection-modal" tabindex="-1" aria-labelledby="approve-inspection-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/approve')) ?>">
            <?= csrf_field() ?>
            <div class="modal-header"><h2 class="modal-title fs-5" id="approve-inspection-title">Approve inspection</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="physical_visit_confirmed" value="1" id="physical-visit-confirmed" required><label class="form-check-label" for="physical-visit-confirmed">I physically visited the vehicle and confirmed the condition</label></div>
                <label class="form-label" for="authorized-source">Authorised source</label>
                <select class="form-select mb-3" name="authorized_source" id="authorized-source" required>
                    <option value="">Select source</option>
                    <?php foreach (['NEW', 'RETREAD', 'INVENTORY', 'ROTATE', 'CANNIBALIZE', 'REPAIR', 'PURCHASE'] as $source): ?>
                        <?php if ($source === 'RETREAD' && strtolower((string) $inspection->asset_type) !== 'trailer') continue; ?>
                        <?php if ($source === 'ROTATE' && (int) $inspection->rotation_eligible !== 1) continue; ?>
                        <option value="<?= esc($source) ?>"><?= esc($source) ?></option>
                    <?php endforeach ?>
                </select>
                <div class="row g-3 mb-3" id="rotation-target" hidden>
                    <div class="col-md-6"><label class="form-label" for="target-vehicle">Trailer</label><select class="form-select" name="target_vehicle_id" id="target-vehicle"><option value="">Select trailer</option><?php foreach ($trailerVehicles as $trailer): ?><option value="<?= (int) $trailer->id ?>"><?= esc($trailer->plate_number) ?></option><?php endforeach ?></select></div>
                    <div class="col-md-6"><label class="form-label" for="target-position">Trailer position</label><select class="form-select" name="target_position_id" id="target-position"><option value="">Select position</option><?php foreach ($trailerPositions as $position): ?><option value="<?= (int) $position->id ?>"><?= esc($position->position_code) ?></option><?php endforeach ?></select></div>
                </div>
                <div class="alert alert-warning py-2" id="transport-head-note" hidden>Cannibalization requires Transport Head approval before any cross-vehicle tire move.</div>
                <label class="form-label" for="decision-note">Decision note <span class="text-muted">(optional)</span></label>
                <textarea class="form-control" id="decision-note" name="decision_note" rows="3" placeholder="Add a short decision note"><?= esc(old('decision_note', '')) ?></textarea>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-success">Approve inspection</button></div>
        </form>
    </div></div>
</div>
<script>
(() => {
    const source = document.getElementById('authorized-source');
    const target = document.getElementById('rotation-target');
    const vehicle = document.getElementById('target-vehicle');
    const position = document.getElementById('target-position');
    const note = document.getElementById('transport-head-note');
    if (!source) return;
    const sync = () => {
        const rotate = source.value === 'ROTATE';
        target.hidden = !rotate;
        vehicle.required = rotate;
        position.required = rotate;
        note.hidden = source.value !== 'CANNIBALIZE';
    };
    source.addEventListener('change', sync);
    sync();
})();
</script>
<?php endif ?>
<?php if ($canReject): ?>
<div class="modal fade" id="reject-inspection-modal" tabindex="-1" aria-labelledby="reject-inspection-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/reject')) ?>">
        <?= csrf_field() ?><div class="modal-header"><h2 class="modal-title fs-5" id="reject-inspection-title">Reject inspection</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body"><label class="form-label" for="decision-reason">Reason for rejection</label><textarea class="form-control" id="decision-reason" name="decision_reason" rows="4" minlength="10" required><?= esc(old('decision_reason', '')) ?></textarea><div class="form-text">Enter at least 10 characters.</div></div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger">Reject inspection</button></div>
    </form></div></div>
</div>
<?php endif ?>
<?php if ($canReturnForRework): ?>
<div class="modal fade" id="rework-inspection-modal" tabindex="-1" aria-labelledby="rework-inspection-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/return')) ?>">
        <?= csrf_field() ?><div class="modal-header"><h2 class="modal-title fs-5" id="rework-inspection-title">Return for rework</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body"><label class="form-label" for="rework-note">What needs to be corrected?</label><textarea class="form-control" id="rework-note" name="rework_note" rows="4" required><?= esc(old('rework_note', '')) ?></textarea></div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-warning">Return for rework</button></div>
    </form></div></div>
</div>
<?php endif ?>
<?php $this->endSection() ?>
