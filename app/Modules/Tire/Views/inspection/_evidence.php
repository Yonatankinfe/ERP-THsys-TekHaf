<?php
$request = $inspection->request;
$history = $inspection->history ?? [];
$policy = $inspection->policy ?? [];
$driver = trim((string) ($request->driver_first_name ?? '') . ' ' . (string) ($request->driver_last_name ?? '')) ?: ($request->driver_username ?? '—');
$hash = rawurlencode((string) $inspection->hash_id);
?>
<div class="row g-3 mb-3">
    <div class="col-lg-4"><div class="card h-100"><div class="card-body"><h2 class="h6 text-uppercase text-muted">Driver complaint</h2>
        <div class="mb-2"><strong><?= esc($request->request_number ?? '—') ?></strong> · <?= esc($driver) ?></div>
        <div class="mb-2"><strong><?= esc($request->vehicle_plate ?? '—') ?></strong><?php if (! empty($request->trailer_plate)): ?> / trailer <?= esc($request->trailer_plate) ?><?php endif ?></div>
        <div class="mb-2">Position <?= esc($request->position_code ?? '—') ?> · <?= esc(ucfirst((string) $inspection->asset_type)) ?></div>
        <div class="mb-2">Tyre <?= esc($inspection->snapshot_serial_no ?? $request->serial_no ?? 'Empty position') ?></div>
        <div class="small text-muted">Requested <?= esc($request->request_date ?? '—') ?> · <?= esc($request->priority ?? '—') ?> priority</div>
        <hr><p class="mb-2"><?= nl2br(esc($request->problem_description ?: $request->reason ?: 'No complaint details recorded.')) ?></p>
        <?php if (! empty($request->photo_path)): ?><a href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode((string) $request->hash_id) . '/photo')) ?>" target="_blank" rel="noopener">Open driver photo</a><?php endif ?>
        <?php if (! empty($inspection->driver_review_flag)): ?><div class="alert alert-warning py-2 mt-2 mb-0"><strong>Driver review flag</strong><div class="small"><?= (int) $inspection->false_report_count ?> NO_FAULT_FOUND findings in the last 90 days. Review with a supervisor; no automatic penalty is applied.</div></div><?php endif ?>
        <?php if (! empty($inspection->photos)): ?><div class="d-flex flex-wrap gap-2 mt-2"><?php foreach ($inspection->photos as $photo): ?><a class="badge text-bg-light border" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/photo/' . (int) $photo->id)) ?>" target="_blank" rel="noopener">Inspection photo<?= $photo->caption ? ': ' . esc($photo->caption) : '' ?></a><?php endforeach ?></div><?php endif ?>
    </div></div></div>
    <div class="col-lg-4"><div class="card h-100"><div class="card-body"><h2 class="h6 text-uppercase text-muted">Measurements and system verdict</h2>
        <div class="row g-2"><div class="col-6"><small class="text-muted">Pressure</small><div class="fw-semibold"><?= $inspection->pressure_bar === null ? 'Not recorded' : esc($inspection->pressure_bar . ' bar') ?></div></div>
        <div class="col-6"><small class="text-muted">Tread</small><div class="fw-semibold"><?= $inspection->tread_depth_mm === null ? 'Not recorded' : esc($inspection->tread_depth_mm . ' mm') ?><?= $inspection->tread_measured_at ? ' · ' . esc($inspection->tread_measured_at) : '' ?></div></div>
        <div class="col-6"><small class="text-muted">Odometer</small><div><?= $inspection->odometer === null ? 'Unknown' : esc(number_format((float) $inspection->odometer, 2) . ' km') ?></div></div>
        <div class="col-6"><small class="text-muted">Inspector finding</small><div><?= esc(str_replace('_', ' ', (string) $inspection->inspector_finding)) ?></div></div></div>
        <div class="alert <?= $inspection->safety_fail ? 'alert-danger' : 'alert-info' ?> py-2 mt-3 mb-2"><strong><?= esc(str_replace('_', ' ', (string) $inspection->system_recommendation)) ?></strong> · <?= esc($inspection->severity ?? '—') ?><div class="small"><?= esc($inspection->recommendation_reason ?? '') ?></div></div>
        <?php if ($inspection->override_reason): ?><div class="small"><strong>Override reason:</strong> <?= nl2br(esc($inspection->override_reason)) ?></div><?php endif ?>
        <div class="small text-muted mt-2">Defects: <?php $defects = []; foreach (['crack_flag'=>'Crack','wire_exposed_flag'=>'Wire','bulge_flag'=>'Bulge','sidewall_damage_flag'=>'Sidewall','puncture_flag'=>'Puncture','cut_flag'=>'Cut','uneven_wear_flag'=>'Uneven wear'] as $field=>$label) if ((int) $inspection->{$field} === 1) $defects[]=$label; echo esc($defects === [] ? 'None recorded' : implode(', ', $defects)); ?></div>
        <?php if ($inspection->technical_notes): ?><p class="small mb-0 mt-2"><?= nl2br(esc($inspection->technical_notes)) ?></p><?php endif ?>
    </div></div></div>
    <div class="col-lg-4"><div class="card h-100"><div class="card-body"><h2 class="h6 text-uppercase text-muted">Tire history</h2>
        <dl class="row small mb-2"><dt class="col-7">Brand / category</dt><dd class="col-5"><?= esc(($inspection->snapshot_brand ?? '—') . ' / ' . ($inspection->snapshot_brand_category ?? '—')) ?></dd>
        <dt class="col-7">Specification</dt><dd class="col-5"><?= esc($inspection->snapshot_specification ?? '—') ?></dd>
        <dt class="col-7">Installed</dt><dd class="col-5"><?= esc($inspection->snapshot_installed_date ?? 'Unknown') ?></dd>
        <dt class="col-7">Installed km</dt><dd class="col-5"><?= $inspection->snapshot_installed_km === null ? 'Unknown' : esc(number_format((float) $inspection->snapshot_installed_km, 0) . ' km') ?></dd>
        <dt class="col-7">Segment / total km</dt><dd class="col-5"><?= $inspection->snapshot_segment_km === null || $inspection->snapshot_total_km === null ? 'Unknown' : esc(number_format((float) $inspection->snapshot_segment_km, 0) . ' / ' . number_format((float) $inspection->snapshot_total_km, 0) . ' km') ?></dd>
        <dt class="col-7">Days in service</dt><dd class="col-5"><?= $inspection->snapshot_days_in_service === null ? 'Unknown' : esc($inspection->snapshot_days_in_service . ' days') ?></dd>
        <dt class="col-7">Repair cost</dt><dd class="col-5"><?= $inspection->snapshot_repair_cost === null ? 'Unknown' : esc(number_format((float) $inspection->snapshot_repair_cost, 2) . ' ETB') ?></dd></dl>
        <div class="small text-muted">Tyre-related maintenance cost (vehicle level)</div>
        <?php if ((int) $inspection->axle_mismatch === 1): ?><div class="alert alert-warning py-2 mt-2 mb-0"><strong>Same-axle mismatch</strong><div class="small"><?= esc($inspection->axle_mismatch_note) ?></div></div><?php elseif ($inspection->axle_mismatch_note): ?><div class="alert alert-info py-2 mt-2 mb-0">Axle warning: <?= esc($inspection->axle_mismatch_note) ?></div><?php endif ?>
        <?php if ($inspection->long_storage_restriction): ?><div class="alert <?= $inspection->long_storage_restriction === 'BLOCK_TRUCK' ? 'alert-danger' : 'alert-warning' ?> py-2 mt-2 mb-0">Long storage: <?= esc($inspection->long_storage_restriction) ?></div><?php endif ?>
    </div></div></div>
</div>
<div class="card mb-3"><div class="card-body py-2"><strong>Frozen policy snapshot</strong><div class="row small mt-2">
    <div class="col-md-3">Pressure <?= esc($inspection->policy_pressure_standard ?? '—') ?> bar · low <?= esc($inspection->policy_pressure_low ?? '—') ?> bar</div>
    <div class="col-md-3">Minimum tread <?= esc($inspection->policy_min_tread ?? '—') ?> mm</div>
    <div class="col-md-3">Truck limit <?= esc($inspection->policy_truck_limit_km ?? '—') ?> km</div>
    <div class="col-md-3">Total life <?= esc($inspection->policy_total_life_km ?? '—') ?> km · effective <?= esc($inspection->policy_effective_date ?? '—') ?></div>
</div></div></div>
