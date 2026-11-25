<?php
$this->extend('master');
$request = $inspection->request;
$history = $inspection->history ?? [];
$policy = $inspection->policy ?? [];
$hash = rawurlencode((string) $inspection->hash_id);
$requestHash = rawurlencode((string) ($request->hash_id ?? ''));
$isEmpty = $inspection->tire_id === null;
$draftUrl = $editing ? site_url(ADMIN_AREA . '/tires/inspections/' . $hash) : site_url(ADMIN_AREA . '/tires/inspections');
$submitUrl = site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/submit');
$initialFinding = old('inspector_finding', $inspection->inspector_finding ?? '');
$currentOdometer = $request->current_odometer === null ? '' : (string) $request->current_odometer;
$controls = [
    'crack_flag' => 'Crack', 'wire_exposed_flag' => 'Wire exposed', 'bulge_flag' => 'Bulge',
    'sidewall_damage_flag' => 'Sidewall damage', 'puncture_flag' => 'Puncture', 'cut_flag' => 'Cut', 'uneven_wear_flag' => 'Uneven wear',
];
?>
<?php $this->section('main') ?>
<div class="container-fluid py-3" data-preview-url="<?= esc($previewUrl) ?>" data-inspection-hash="<?= esc($inspection->hash_id) ?>" data-submit-url="<?= esc($submitUrl) ?>" data-empty="<?= $isEmpty ? '1' : '0' ?>" data-condition-status="<?= esc($request->condition_status ?? '') ?>">
    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
        <div><a class="small text-decoration-none" href="<?= esc($queueUrl) ?>">← Inspection queue</a><h1 class="h3 mt-2 mb-1">Record tire inspection</h1><div class="text-muted">Inspection <?= esc($inspection->inspection_number) ?> · <?= esc($inspection->status) ?></div></div>
        <span id="verdict-badge" class="badge text-bg-secondary fs-6">Preview pending</span>
    </div>
    <div class="card mb-3"><div class="card-body">
        <h2 class="h6 text-uppercase text-muted">Request and vehicle</h2>
        <div class="row g-3">
            <div class="col-md-3"><small class="text-muted">Request</small><div class="fw-semibold"><?= esc($request->request_number ?? '—') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Vehicle</small><div class="fw-semibold"><?= esc($request->vehicle_plate ?? '—') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Trailer</small><div class="fw-semibold"><?= esc($request->trailer_plate ?? '—') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Position</small><div class="fw-semibold"><?= esc($request->position_code ?? '—') ?> · <?= esc($inspection->asset_type) ?></div></div>
            <div class="col-md-3"><small class="text-muted">Tire</small><div class="fw-semibold"><?= esc($request->serial_no ?? 'Empty position') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Brand</small><div><?= esc($request->brand_name ?? '—') ?><?= ! empty($request->brand_category) ? ' · ' . esc($request->brand_category) : '' ?></div></div>
            <div class="col-md-3"><small class="text-muted">Specification</small><div><?= esc(trim((string) ($request->tire_size ?? '') . ' · ' . ($request->ply_rating ?? '') . ' PR · ' . ($request->pattern ?? ''), ' ·')) ?: '—' ?></div></div>
            <div class="col-md-3"><small class="text-muted">Driver complaint</small><div><?= esc($request->problem_description ?: $request->reason ?: '—') ?></div></div>
        </div>
        <?php if (! empty($request->photo_path)): ?><a class="btn btn-sm btn-outline-secondary mt-3" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $requestHash . '/photo')) ?>" target="_blank" rel="noopener">View complaint photo</a><?php endif ?>
    </div></div>

    <div class="card mb-3 border-info"><div class="card-body">
        <h2 class="h6 text-uppercase text-muted">Tire history · snapshot at submit</h2>
        <div class="row g-3">
            <div class="col-md-3"><small class="text-muted">Installed</small><div><?= esc($history['snapshot_installed_date'] ?? 'Unknown') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Installed odometer</small><div><?= $history['snapshot_installed_km'] === null ? 'Unknown' : esc(number_format((float) $history['snapshot_installed_km'], 2) . ' km') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Current segment</small><div><?= $history['snapshot_segment_km'] === null ? 'Unknown' : esc(number_format((float) $history['snapshot_segment_km'], 2) . ' km') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Total tire life</small><div><?= $history['snapshot_total_km'] === null ? 'Unknown' : esc(number_format((float) $history['snapshot_total_km'], 2) . ' km') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Time in service</small><div><?= $history['snapshot_days_in_service'] === null ? 'Unknown' : esc($history['snapshot_days_in_service'] . ' days') ?></div></div>
            <div class="col-md-3"><small class="text-muted">Repair cost</small><div><?= $history['snapshot_repair_cost'] === null ? 'Unknown' : esc(number_format((float) $history['snapshot_repair_cost'], 2) . ' ETB') ?></div><small class="text-muted">Tyre-related maintenance cost (vehicle level)</small></div>
        </div>
        <hr><div class="small">Current policy preview: <?= esc($policy['policy_min_tread'] ?? '—') ?> mm minimum tread · <?= esc($policy['policy_pressure_standard'] ?? '—') ?> bar standard pressure · <?= esc($policy['policy_truck_limit_km'] ?? '—') ?> km truck limit · <?= esc($policy['policy_total_life_km'] ?? '—') ?> km total life. Values freeze when you submit.</div>
    </div></div>

    <form id="inspection-form" method="post" enctype="multipart/form-data" action="<?= esc($draftUrl) ?>">
        <?= csrf_field() ?>
        <?php if ($editing): ?><input type="hidden" name="_method" value="PUT"><?php else: ?><input type="hidden" name="request_hash" value="<?= esc($request->hash_id) ?>"><?php endif ?>
        <div class="card mb-3"><div class="card-body">
            <h2 class="h6 text-uppercase text-muted">Measurements</h2>
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label" for="pressure_bar">Measured pressure</label><div class="input-group"><input class="form-control measurement-input" id="pressure_bar" name="pressure_bar" type="number" min="0" max="20" step="0.01" value="<?= esc(old('pressure_bar', $inspection->pressure_bar ?? '')) ?>" <?= $isEmpty ? '' : 'required' ?>><span class="input-group-text">bar</span></div></div>
                <div class="col-md-3"><label class="form-label" for="tread_depth_mm">Measured tread depth</label><div class="input-group"><input class="form-control measurement-input" id="tread_depth_mm" name="tread_depth_mm" type="number" min="0" max="40" step="0.01" value="<?= esc(old('tread_depth_mm', $inspection->tread_depth_mm ?? '')) ?>" <?= $isEmpty ? '' : 'required' ?>><span class="input-group-text">mm</span></div></div>
                <div class="col-md-3"><label class="form-label" for="tread_measured_at">Tread measured at</label><select class="form-select" id="tread_measured_at" name="tread_measured_at"><option value="">Select location</option><?php foreach (['inner','centre','outer','lowest'] as $location): ?><option value="<?= $location ?>" <?= old('tread_measured_at', $inspection->tread_measured_at ?? '') === $location ? 'selected' : '' ?>><?= esc(ucfirst($location)) ?></option><?php endforeach ?></select></div>
                <div class="col-md-3"><label class="form-label" for="odometer">Odometer</label><div class="input-group"><input class="form-control measurement-input" id="odometer" name="odometer" type="number" min="0" step="0.01" value="<?= esc(old('odometer', $inspection->odometer ?? $currentOdometer)) ?>"><span class="input-group-text">km</span></div><small class="text-muted">Current record: <?= $currentOdometer === '' ? 'Unknown' : esc(number_format((float) $currentOdometer, 2) . ' km') ?></small></div>
                <div class="col-md-3"><label class="form-label" for="inspection_date">Inspection date</label><input class="form-control" id="inspection_date" name="inspection_date" type="date" max="<?= date('Y-m-d') ?>" value="<?= esc(old('inspection_date', $inspection->inspection_date ?? date('Y-m-d'))) ?>" required></div>
                <div class="col-md-9"><label class="form-label" for="technical_notes">Technical notes</label><textarea class="form-control" id="technical_notes" name="technical_notes" rows="2"><?= esc(old('technical_notes', $inspection->technical_notes ?? '')) ?></textarea></div>
            </div>
            <div class="row g-2 mt-2"><div class="col-12"><strong>Defects found</strong></div>
                <?php foreach ($controls as $key => $label): ?><div class="col-sm-6 col-md-3"><label class="form-check"><input class="form-check-input defect-input" type="checkbox" name="<?= esc($key) ?>" value="1" <?= old($key, $inspection->{$key} ?? 0) ? 'checked' : '' ?>><span class="form-check-label"><?= esc($label) ?></span></label></div><?php endforeach ?>
            </div>
            <div class="mt-3"><label class="form-label" for="photos">Inspection photos</label><input class="form-control" type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple><input type="text" class="form-control mt-2" name="photo_caption" placeholder="Optional caption for uploaded photos"><small class="text-muted">JPG, PNG, or WEBP; maximum 8 MB per photo.</small></div>
            <?php if (! empty($inspection->photos)): ?><div class="d-flex flex-wrap gap-2 mt-3"><?php foreach ($inspection->photos as $photo): ?><a href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/photo/' . (int) $photo->id)) ?>" target="_blank" rel="noopener" class="badge text-bg-light border">Photo <?= (int) $photo->id ?><?= $photo->caption ? ' · ' . esc($photo->caption) : '' ?></a><?php endforeach ?></div><?php endif ?>
        </div></div>

        <div class="card mb-3"><div class="card-body">
            <h2 class="h6 text-uppercase text-muted">Inspector finding</h2>
            <div class="row g-3 align-items-start">
                <div class="col-md-4"><label class="form-label" for="inspector_finding">Finding</label><select class="form-select" name="inspector_finding" id="inspector_finding"><option value="">Select finding</option><?php foreach (['SAFE_TO_RUN'=>'Safe to run','MONITOR'=>'Monitor','REPAIR_REQUIRED'=>'Repair required','REPLACEMENT_REQUIRED'=>'Replacement required','NO_FAULT_FOUND'=>'No fault found'] as $key => $label): ?><option value="<?= $key ?>" <?= $initialFinding === $key ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach ?></select></div>
                <div class="col-md-8" id="override-wrap" hidden><label class="form-label" for="override_reason">Override reason <small class="text-muted">(at least 20 characters when finding differs)</small></label><textarea class="form-control" name="override_reason" id="override_reason" rows="2"><?= esc(old('override_reason', $inspection->override_reason ?? '')) ?></textarea></div>
            </div>
            <div id="negligence-wrap" class="alert alert-warning mt-3 mb-0" hidden>
                <div id="negligence-message"></div>
                <div class="row g-2 mt-2"><div class="col-md-4"><label class="form-label" for="driver_negligence_flag">Does driver negligence apply?</label><select class="form-select" name="driver_negligence_flag" id="driver_negligence_flag"><option value="">Select yes or no</option><option value="1" <?= old('driver_negligence_flag', (string) ($inspection->driver_negligence_flag ?? '')) === '1' ? 'selected' : '' ?>>Yes</option><option value="0" <?= old('driver_negligence_flag', (string) ($inspection->driver_negligence_flag ?? '')) === '0' ? 'selected' : '' ?>>No</option></select></div><div class="col-md-8"><label class="form-label" for="negligence_note">Reason / review note</label><textarea class="form-control" name="negligence_note" id="negligence_note" rows="2"><?= esc(old('negligence_note', $inspection->negligence_note ?? '')) ?></textarea></div></div>
            </div>
        </div></div>

        <div class="d-flex flex-wrap gap-2 mb-4"><button class="btn btn-outline-primary" type="submit">Save Draft</button><button class="btn btn-primary" type="button" id="submit-finding">Submit Finding</button><a class="btn btn-outline-secondary" href="<?= esc($queueUrl) ?>">Cancel</a></div>
    </form>
</div>
<script>
(() => {
    const root = document.querySelector('[data-preview-url]');
    const form = document.getElementById('inspection-form');
    if (!root || !form) return;
    const fields = ['pressure_bar', 'tread_depth_mm', 'odometer', 'inspection_date', 'tread_measured_at', 'inspector_finding'];
    const defects = ['crack_flag','wire_exposed_flag','bulge_flag','sidewall_damage_flag','puncture_flag','cut_flag','uneven_wear_flag'];
    const badge = document.getElementById('verdict-badge');
    const overrideWrap = document.getElementById('override-wrap');
    const negligenceWrap = document.getElementById('negligence-wrap');
    let timer;
    const evaluateMirror = (inputs, flags, result) => {
        const policy = result.policy || {};
        const history = result.history || {};
        const asset = <?= json_encode(strtolower((string) $inspection->asset_type)) ?>;
        const pressure = inputs.pressure_bar === '' ? null : Number(inputs.pressure_bar);
        const tread = inputs.tread_depth_mm === '' ? null : Number(inputs.tread_depth_mm);
        const segment = Number(history.snapshot_segment_km || 0);
        const total = Number(history.snapshot_total_km || 0);
        const truckLimit = Number(policy.policy_truck_limit_km || 0);
        const totalLife = Number(policy.policy_total_life_km || 0);
        const minimumTread = Number(policy.policy_min_tread || 0);
        const trailerMinimum = Number(policy.policy_min_trailer_tread || 0);
        const standard = Number(policy.policy_pressure_standard || 0);
        const lowPressure = Number(policy.policy_pressure_low || 0);
        const deviation = pressure === null || standard <= 0 ? 0 : ((standard - pressure) / standard) * 100;
        const candidate = deviation >= Number(policy.policy_low_warning_percent || 0);
        const empty = root.dataset.empty === '1';
        if (empty) {
            const replace = ['REPLACEMENT_REQUIRED','REPLACE'].includes((inputs.inspector_finding || '').toUpperCase());
            return {safety_fail:false, system_recommendation:replace ? 'REPLACE':'SAFE_TO_RUN', recommendation_reason:replace ? 'Inspector requires a replacement for the empty position':'No fault found at the empty position', severity:'LOW', rotation_eligible:false, driver_negligence_candidate:false, pressure_deviation_percent:deviation};
        }
        const condition = (root.dataset.conditionStatus || '').toUpperCase();
        const hardSafety = flags.wire_exposed_flag || flags.bulge_flag || flags.sidewall_damage_flag;
        if (hardSafety) return {safety_fail:true,system_recommendation:'REPLACE',recommendation_reason:'Wire exposed / bulge / sidewall damage — unsafe to run',severity:'CRITICAL',rotation_eligible:false,driver_negligence_candidate:candidate,pressure_deviation_percent:deviation};
        if (tread !== null && tread < minimumTread) return {safety_fail:false,system_recommendation:'REPLACE',recommendation_reason:`Tread ${tread.toFixed(2)} mm below ${minimumTread.toFixed(2)} mm limit`,severity:'HIGH',rotation_eligible:false,driver_negligence_candidate:candidate,pressure_deviation_percent:deviation};
        if (totalLife > 0 && total >= totalLife) return {safety_fail:false,system_recommendation:'REPLACE',recommendation_reason:`Total life ${total.toFixed(0)} km reached ${totalLife.toFixed(0)} km`,severity:'HIGH',rotation_eligible:false,driver_negligence_candidate:candidate,pressure_deviation_percent:deviation};
        const canRotate = asset === 'truck' && segment >= truckLimit && truckLimit > 0 && total < totalLife && totalLife > 0 && tread !== null && tread >= trailerMinimum && !['REPAIRABLE','SCRAP','SCRAPPED'].includes(condition);
        if (canRotate) return {safety_fail:false,system_recommendation:'ROTATE_TO_TRAILER',recommendation_reason:`${history.snapshot_brand_category || 'Custom'} truck limit ${truckLimit.toFixed(0)} km reached; ${Math.max(0,totalLife-total).toFixed(0)} km trailer life remaining`,severity:'MEDIUM',rotation_eligible:true,driver_negligence_candidate:candidate,pressure_deviation_percent:deviation};
        if (flags.puncture_flag || flags.cut_flag || flags.crack_flag) return {safety_fail:false,system_recommendation:'REPAIR',recommendation_reason:'Repairable puncture, cut, or crack found',severity:'MEDIUM',rotation_eligible:false,driver_negligence_candidate:candidate,pressure_deviation_percent:deviation};
        if (pressure !== null && pressure < lowPressure) return {safety_fail:false,system_recommendation:'MONITOR',recommendation_reason:`Pressure ${pressure.toFixed(2)} bar below ${lowPressure.toFixed(2)} bar (${Math.max(0,deviation).toFixed(1)}% under standard)`,severity:'MEDIUM',rotation_eligible:false,driver_negligence_candidate:candidate,pressure_deviation_percent:deviation};
        if (flags.uneven_wear_flag) return {safety_fail:false,system_recommendation:'MONITOR',recommendation_reason:'Uneven wear — check alignment and pressure habit',severity:'MEDIUM',rotation_eligible:false,driver_negligence_candidate:candidate,pressure_deviation_percent:deviation};
        if (asset === 'truck' && truckLimit > 0 && segment >= truckLimit * 0.9) return {safety_fail:false,system_recommendation:'MONITOR',recommendation_reason:`Approaching truck limit (${segment.toFixed(0)}/${truckLimit.toFixed(0)} km)`,severity:'LOW',rotation_eligible:false,driver_negligence_candidate:candidate,pressure_deviation_percent:deviation};
        return {safety_fail:false,system_recommendation:'SAFE_TO_RUN',recommendation_reason:'Measurements and condition are within policy limits',severity:'LOW',rotation_eligible:false,driver_negligence_candidate:candidate,pressure_deviation_percent:deviation};
    };
    const update = async () => {
        const params = new URLSearchParams({hash: root.dataset.inspectionHash, asset_type: <?= json_encode((string) $inspection->asset_type) ?>});
        fields.forEach(name => { const field = document.getElementById(name); if (field && field.value !== '') params.set(name, field.value); });
        const inputs = {};
        fields.forEach(name => { const field = document.getElementById(name); inputs[name] = field?.value ?? ''; });
        const flags = {};
        defects.forEach(name => { const field = form.querySelector(`[name="${name}"]`); flags[name] = !!field?.checked; params.set(name, flags[name] ? '1' : '0'); });
        try {
            const response = await fetch(root.dataset.previewUrl + '?' + params.toString(), {headers: {'Accept':'application/json'}});
            const result = await response.json();
            if (!result.success) return;
            const verdict = evaluateMirror(inputs, flags, result);
            badge.textContent = verdict.system_recommendation.replaceAll('_',' ') + (verdict.severity ? ' · ' + verdict.severity : '');
            badge.className = 'badge fs-6 ' + (verdict.safety_fail ? 'text-bg-danger' : verdict.system_recommendation === 'SAFE_TO_RUN' ? 'text-bg-success' : verdict.system_recommendation === 'REPLACE' ? 'text-bg-danger' : 'text-bg-warning');
            badge.title = verdict.recommendation_reason;
            const finding = document.getElementById('inspector_finding').value;
            const matching = verdict.system_recommendation === 'SAFE_TO_RUN' ? ['SAFE_TO_RUN','NO_FAULT_FOUND'].includes(finding) : verdict.system_recommendation === 'MONITOR' ? finding === 'MONITOR' : verdict.system_recommendation === 'REPAIR' ? finding === 'REPAIR_REQUIRED' : ['ROTATE_TO_TRAILER','REPLACE'].includes(verdict.system_recommendation) ? finding === 'REPLACEMENT_REQUIRED' : true;
            overrideWrap.hidden = !finding || matching;
            negligenceWrap.hidden = !verdict.driver_negligence_candidate;
            if (verdict.driver_negligence_candidate) document.getElementById('negligence-message').textContent = `Pressure is ${Number(verdict.pressure_deviation_percent || 0).toFixed(1)}% below standard. Per 12.10 this can increase fuel consumption by about 2%. Confirm whether driver negligence applies.`;
        } catch (_) { badge.textContent = 'Preview unavailable'; }
    };
    form.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(update, 250); });
    form.addEventListener('change', () => { clearTimeout(timer); timer = setTimeout(update, 50); });
    document.getElementById('submit-finding').addEventListener('click', () => {
        if (!form.reportValidity()) return;
        const methodOverride = form.querySelector('input[name="_method"]');
        if (methodOverride) methodOverride.remove();
        form.action = root.dataset.submitUrl;
        form.method = 'post';
        form.submit();
    });
    update();
})();
</script>
<?php $this->endSection() ?>
