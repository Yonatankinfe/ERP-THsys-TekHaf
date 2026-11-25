<?php
$this->extend('master');
$hash = rawurlencode((string) $inspection->hash_id);
$request = $inspection->request;
$timeline = $inspection->timeline ?? [];
$history = $inspection->history ?? [];
$policy = $inspection->policy ?? [];
?>
<?php $this->section('main') ?>
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
        <div>
            <a class="small text-decoration-none" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections')) ?>">← Inspection queue</a>
            <h1 class="h3 mt-2 mb-1">Inspection <?= esc($inspection->inspection_number) ?></h1>
            <div class="text-muted"><?= esc($request->request_number ?? '—') ?> · <?= esc($inspection->inspection_date) ?> · <?= esc($inspection->status) ?></div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <?php if ($canEdit): ?><a class="btn btn-outline-primary" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/edit')) ?>">Edit draft</a><?php endif ?>
            <?php if ($canVerify): ?><a class="btn btn-success" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/verify')) ?>">Verify finding</a><?php endif ?>
            <?php if ($canApprove): ?><a class="btn btn-success" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/approve')) ?>">Management approval</a><?php endif ?>
        </div>
    </div>

    <?= view('App\\Modules\\Tire\\Views\\inspection\\_evidence', ['inspection' => $inspection]) ?>

    <div class="card mb-3"><div class="card-body">
        <h2 class="h6 text-uppercase text-muted">Inspection record</h2>
        <div class="row g-3">
            <div class="col-md-3"><small class="text-muted">Inspector</small><div><?= esc($inspection->inspector_name ?? ('User #' . $inspection->inspector_user_id)) ?></div></div>
            <div class="col-md-3"><small class="text-muted">Submitted</small><div><?= esc($inspection->inspected_at ?? 'Not submitted') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Verified by / at</small><div><?= esc($inspection->verifier_name ?? ($inspection->verified_by ? 'User #' . $inspection->verified_by : '—')) ?> · <?= esc($inspection->verified_at ?? '—') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Approved by / at</small><div><?= esc($inspection->approver_name ?? ($inspection->approved_by ? 'User #' . $inspection->approved_by : '—')) ?> · <?= esc($inspection->approved_at ?? '—') ?></div></div>
            <?php if ($inspection->verification_note): ?><div class="col-md-6"><small class="text-muted">Verification note</small><div><?= nl2br(esc($inspection->verification_note)) ?></div></div><?php endif ?>
            <?php if ($inspection->decision_reason): ?><div class="col-md-6"><small class="text-muted">Decision record</small><div><?= nl2br(esc($inspection->decision_reason)) ?></div></div><?php endif ?>
            <?php if ($inspection->authorized_source): ?><div class="col-md-3"><small class="text-muted">Authorized source</small><div><?= esc($inspection->authorized_source) ?></div></div><?php endif ?>
            <?php if ($inspection->work_order_id): ?><div class="col-md-3"><small class="text-muted">Work order</small><div>#<?= esc($inspection->work_order_id) ?><?= $inspection->maintenance_request_id ? ' · maintenance request #' . esc($inspection->maintenance_request_id) : '' ?></div></div><?php endif ?>
            <?php if ((int) $inspection->physical_visit_confirmed === 1): ?><div class="col-md-3"><small class="text-muted">Physical visit</small><div>Confirmed · <?= esc($inspection->physical_visit_at ?? '—') ?></div></div><?php endif ?>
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
<?php $this->endSection() ?>
