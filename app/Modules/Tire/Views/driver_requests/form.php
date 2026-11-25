<?php
$actionUrl = $isEdit
    ? site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode((string) $request->hash_id) . '/edit')
    : site_url(ADMIN_AREA . '/tires/my-requests');
$selectedType = strtoupper((string) old('request_type', $request->request_type ?? ''));
$selectedPosition = (int) old('position_id', $request->position_id ?? 0);
$symptomValues = old('reported_symptoms', isset($request->reported_symptoms) ? array_map('trim', explode(',', (string) $request->reported_symptoms)) : []);
if (! is_array($symptomValues)) $symptomValues = [];
$symptomOptions = ['Low pressure', 'Worn tread', 'Cut or crack', 'Bulge', 'Puncture', 'Vibration', 'Flat', 'Other'];
?>
<?php $this->extend('master'); ?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/driver-tire-requests.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<div class="tr-page tr-wizard" id="tire-request-wizard"
     data-positions-url="<?= esc($positionsUrl) ?>"
     data-history-url="<?= esc($historyUrl) ?>"
     data-open-url="<?= esc($openUrl) ?>"
     data-exclude-hash="<?= esc($excludeHash) ?>"
     data-selected-position="<?= $selectedPosition ?>">
    <x-page-head>
        <div class="erp-page-head tr-page-head mb-0">
            <div class="erp-page-head__main">
                <h2 class="erp-page-head__title mb-0"><?= $isEdit ? 'Edit Draft Tire Request' : 'Request Tire Inspection' ?></h2>
                <p class="text-muted mb-0">Describe the issue clearly. A tire inspector will review the details and record the findings.</p>
            </div>
            <div class="erp-page-head__actions"><a class="erp-btn erp-btn--ghost" href="<?= esc($backUrl) ?>">Back to My Requests</a></div>
        </div>
    </x-page-head>

    <ol class="tr-stepper" aria-label="Request steps">
        <li class="is-current" data-step-label="1"><span>1</span> Vehicle &amp; request</li><li data-step-label="2"><span>2</span> Position</li><li data-step-label="3"><span>3</span> Details</li><li data-step-label="4"><span>4</span> Review</li>
    </ol>

    <?php if (! $isEdit): ?><div class="tr-routing-note"><span class="tr-routing-note__icon"><i class="fas fa-user-shield" aria-hidden="true"></i></span><div><strong>Sent to the tire inspection team</strong><p>Your request includes the vehicle, tire position, current reading, and any photo you attach.</p></div></div><?php endif; ?>

    <form id="tire-request-form" method="post" action="<?= esc($actionUrl) ?>" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <section class="erp-card tr-step" data-step="1">
            <div class="tr-section-heading"><div><span class="tr-eyebrow">STEP 1</span><h3>Vehicle and request</h3><p>Select the vehicle and the type of work needed.</p></div></div>
            <?php if (count($vehicles) === 1): $vehicle = $vehicles[0]; ?>
                <input type="hidden" name="vehicle_id" id="request-vehicle" value="<?= (int) $vehicle->id ?>" data-odometer="<?= esc($vehicle->current_odometer ?? '') ?>">
                <div class="tr-selected-vehicle" id="selected-vehicle-card">
                    <div><span class="tr-vehicle-plate"><?= esc($vehicle->plate_number ?? '—') ?></span><p class="mb-0"><?= esc(trim(($vehicle->brand ?? '') . ' ' . ($vehicle->model ?? ''))) ?> · <?= esc(ucwords(str_replace('_', ' ', (string) $vehicle->vehicle_type))) ?></p></div>
                    <?php if (($vehicle->status ?? '') === 'under_maintenance'): ?><span class="tr-maintenance-warning">Under maintenance</span><?php endif; ?>
                </div>
            <?php else: ?>
                <label class="tr-field tr-vehicle-select"><span>Vehicle <b>*</b></span><select class="form-select" name="vehicle_id" id="request-vehicle" required><option value="">Choose your vehicle</option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" data-plate="<?= esc($vehicle->plate_number ?? '') ?>" data-brand="<?= esc($vehicle->brand ?? '') ?>" data-model="<?= esc($vehicle->model ?? '') ?>" data-type="<?= esc($vehicle->vehicle_type ?? '') ?>" data-status="<?= esc($vehicle->status ?? '') ?>" data-odometer="<?= esc($vehicle->current_odometer ?? '') ?>" <?= (int) old('vehicle_id', $request->vehicle_id ?? $selectedVehicleId) === (int) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number ?? 'Vehicle #' . $vehicle->id) ?> · <?= esc(trim(($vehicle->brand ?? '') . ' ' . ($vehicle->model ?? ''))) ?></option><?php endforeach; ?></select></label>
                <div class="tr-selected-vehicle" id="selected-vehicle-card" hidden></div>
            <?php endif; ?>
            <?php if ($trailers !== []): ?>
                <label class="tr-check-field"><input type="checkbox" id="pulling-trailer" <?= ! empty($request->trailer_id) || old('trailer_id') ? 'checked' : '' ?>> <span>I am pulling a trailer today</span></label>
                <label class="tr-field tr-trailer-select" id="trailer-select-wrap" <?= empty($request->trailer_id) && ! old('trailer_id') ? 'hidden' : '' ?>><span>Trailer</span><select class="form-select" name="trailer_id" id="request-trailer"><option value="">Select an assigned trailer</option><?php foreach ($trailers as $trailer): ?><option value="<?= (int) $trailer->id ?>" <?= (int) old('trailer_id', $request->trailer_id ?? 0) === (int) $trailer->id ? 'selected' : '' ?>><?= esc($trailer->plate_number ?? 'Trailer #' . $trailer->id) ?> · <?= esc(trim(($trailer->brand ?? '') . ' ' . ($trailer->model ?? ''))) ?></option><?php endforeach; ?></select><small>Only active trailers linked to your assignments are listed.</small></label>
            <?php else: ?>
                <div class="tr-no-trailer-note"><i class="fas fa-trailer" aria-hidden="true"></i><span>No active trailer is linked to your assignments. Trailer rotation is unavailable until a trailer is assigned.</span></div>
            <?php endif; ?>
            <div class="tr-section-heading mt-4"><div><h3>What do you need?</h3><p>Choose the option that best describes the work requested.</p></div></div>
            <div class="tr-type-tiles">
                <?php foreach ([['CHANGE_TIRE', 'Change Tire', 'Replace the tire on a fitted position.', 'fa-sync-alt'], ['NEW_TIRE', 'New Tire', 'Fit a tire to an empty position or spare.', 'fa-plus-circle'], ['REPAIR', 'Repair', 'Report a puncture or minor tire damage.', 'fa-tools'], ['ROTATE', 'Rotate', 'Move a fitted tire from this truck to a trailer.', 'fa-random']] as [$value, $label, $hint, $icon]): $rotationUnavailable = $value === 'ROTATE' && $trailers === []; ?>
                    <label class="tr-type-tile <?= $selectedType === $value ? 'is-selected' : '' ?> <?= $rotationUnavailable ? 'is-disabled' : '' ?>"><input type="radio" name="request_type" value="<?= esc($value) ?>" <?= $selectedType === $value ? 'checked' : '' ?> <?= $rotationUnavailable ? 'disabled' : '' ?>><span class="tr-type-icon"><i class="fas <?= esc($icon) ?>"></i></span><strong><?= esc($label) ?></strong><small><?= $rotationUnavailable ? 'No assigned trailer is available for this request.' : esc($hint) ?></small></label>
                <?php endforeach; ?>
            </div>
            <div class="tr-step-actions"><span></span><button class="erp-btn erp-btn--primary tr-next" type="button">Continue</button></div>
        </section>

        <section class="erp-card tr-step" data-step="2" hidden>
            <div class="tr-section-heading"><div><span class="tr-eyebrow">STEP 2</span><h3>Which position?</h3><p id="request-position-help"><?= $selectedType === 'NEW_TIRE' ? 'Only empty positions that can receive a tire are shown.' : 'Only positions with an assigned tire are shown.' ?></p></div></div>
            <input type="hidden" name="position_id" id="request-position" value="<?= $selectedPosition ?: '' ?>">
            <div class="tr-position-grid" id="request-position-grid"><div class="tr-position-loading">Choose a request type to load the vehicle layout.</div></div>
            <div class="tr-step-actions"><button class="erp-btn erp-btn--ghost tr-back" type="button">Back</button><button class="erp-btn erp-btn--primary tr-next" type="button">Continue</button></div>
        </section>

        <section class="erp-card tr-step" data-step="3" hidden>
            <div class="tr-section-heading"><div><span class="tr-eyebrow">STEP 3</span><h3>Tell us what you noticed</h3><p>Add the current reading and a short description.</p></div></div>
            <div class="tr-form-grid">
                <label class="tr-field"><span>Current odometer <b>*</b></span><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" name="current_odometer" id="request-odometer" value="<?= esc(old('current_odometer', $request->current_odometer ?? '')) ?>" required><span class="input-group-text">km</span></div><small>Must be at least the last recorded vehicle reading.</small></label>
                <label class="tr-field"><span>Where is the vehicle now?</span><input class="form-control" type="text" name="location" maxlength="150" value="<?= esc(old('location', $request->location ?? '')) ?>" placeholder="Town, site, or road"></label>
                <label class="tr-field"><span>Tire service location</span><select class="form-select" name="service_location_id"><option value="">Choose when known</option><?php foreach ($serviceLocations as $location): ?><option value="<?= (int) $location->id ?>" <?= (int) old('service_location_id', $request->service_location_id ?? 0) === (int) $location->id ? 'selected' : '' ?>><?= esc($location->branch_name) ?> · <?= esc($location->location) ?></option><?php endforeach; ?></select></label>
                <fieldset class="tr-field tr-symptoms"><legend>What did you notice? <b>*</b></legend><div class="tr-symptom-options"><?php foreach ($symptomOptions as $symptom): ?><label><input type="checkbox" name="reported_symptoms[]" value="<?= esc($symptom) ?>" <?= in_array($symptom, $symptomValues, true) ? 'checked' : '' ?>><span><?= esc($symptom) ?></span></label><?php endforeach; ?></div></fieldset>
                <label class="tr-field tr-description"><span>Description <b>*</b></span><textarea class="form-control" name="problem_description" id="request-description" rows="4" maxlength="10000" required placeholder="Describe the tire problem in your own words."><?= esc(old('problem_description', $request->problem_description ?? $request->reason ?? '')) ?></textarea></label>
                <label class="tr-field"><span>Urgency <b>*</b></span><select class="form-select" name="priority" id="request-priority"><option value="LOW" <?= strtoupper((string) old('priority', $request->priority ?? 'MEDIUM')) === 'LOW' ? 'selected' : '' ?>>Low</option><option value="MEDIUM" <?= strtoupper((string) old('priority', $request->priority ?? 'MEDIUM')) === 'MEDIUM' ? 'selected' : '' ?>>Medium</option><option value="HIGH" <?= strtoupper((string) old('priority', $request->priority ?? 'MEDIUM')) === 'HIGH' ? 'selected' : '' ?>>High</option><option value="EMERGENCY" <?= strtoupper((string) old('priority', $request->priority ?? 'MEDIUM')) === 'EMERGENCY' ? 'selected' : '' ?>>Emergency</option></select></label>
                <label class="tr-field"><span>Photo (optional)</span><input class="form-control" type="file" name="photo" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG, or WebP, up to 5 MB.</small></label>
            </div>
            <div class="tr-step-actions"><button class="erp-btn erp-btn--ghost tr-back" type="button">Back</button><button class="erp-btn erp-btn--primary tr-next" type="button">Review request</button></div>
        </section>

        <section class="erp-card tr-step" data-step="4" hidden>
            <div class="tr-section-heading"><div><span class="tr-eyebrow">STEP 4</span><h3>Review and save draft</h3><p>Check your request details and the auto-generated tire history. You can submit it for inspection after saving.</p></div></div>
            <div class="tr-review-summary" id="request-review"></div>
            <div class="tr-history-panel" id="request-history"><h4>TIRE HISTORY <span>auto-generated</span></h4><p>Select a position to preview its history.</p></div>
            <div class="tr-draft-save-note"><i class="fas fa-info-circle" aria-hidden="true"></i><span>Saving keeps this request private to you as a draft. It will only reach the tire inspection team when you choose <strong>Submit request</strong>.</span></div>
            <div class="tr-step-actions tr-submit-actions"><button class="erp-btn erp-btn--ghost tr-back" type="button">Back</button><button class="erp-btn erp-btn--primary" type="submit" name="action" value="draft"><?= $isEdit ? 'Save Changes' : 'Save Draft' ?></button></div>
        </section>
        <div class="tr-form-error" id="request-form-error" role="alert" hidden></div>
    </form>
</div>
<script>
(function () {
    const root = document.getElementById('tire-request-wizard');
    const form = document.getElementById('tire-request-form');
    if (!root || !form) return;
    const steps = Array.from(root.querySelectorAll('.tr-step'));
    const stepLabels = Array.from(root.querySelectorAll('[data-step-label]'));
    const vehicle = document.getElementById('request-vehicle');
    const grid = document.getElementById('request-position-grid');
    const positionField = document.getElementById('request-position');
    const errorBox = document.getElementById('request-form-error');
    const labels = {CHANGE_TIRE:'Change Tire',NEW_TIRE:'New Tire',REPAIR:'Repair',ROTATE:'Rotate'};
    let stepIndex = 0;
    let currentPositions = [];

    if (vehicle.tagName === 'SELECT' && window.TomSelect && !vehicle.tomselect) {
        new TomSelect(vehicle, {create:false, allowEmptyOption:true, maxOptions:500, placeholder:'Choose your vehicle', searchField:['text']});
    }

    function esc(s) { return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
    function message(text) { errorBox.textContent = text; errorBox.hidden = !text; }
    function setStep(index) {
        stepIndex = Math.max(0, Math.min(3, index));
        steps.forEach((s, i) => { s.hidden = i !== stepIndex; });
        stepLabels.forEach((s, i) => { s.classList.toggle('is-current', i === stepIndex); s.classList.toggle('is-done', i < stepIndex); });
        message('');
        if (stepIndex === 3) updateReview();
    }
    function selectedType() { return form.querySelector('input[name="request_type"]:checked')?.value ?? ''; }
    function selectedVehicleOption() {
        if (vehicle.type === 'hidden') return vehicle.closest('.tr-step')?.querySelector('.tr-selected-vehicle');
        return vehicle.selectedOptions[0];
    }
    function updateVehicleCard() {
        const card = document.getElementById('selected-vehicle-card');
        if (!card) return;
        if (vehicle.type === 'hidden') {
            const odo = document.getElementById('request-odometer');
            if (vehicle.dataset.odometer && !odo.value) odo.value = vehicle.dataset.odometer;
            return;
        }
        const opt = selectedVehicleOption();
        if (!opt || !opt.value) { card.hidden = true; return; }
        const status = opt.dataset.status;
        card.hidden = false;
        card.innerHTML = '<div><span class="tr-vehicle-plate">' + esc(opt.dataset.plate) + '</span><p class="mb-0">' + esc((opt.dataset.brand + ' ' + opt.dataset.model).trim()) + ' · ' + esc((opt.dataset.type || '').replaceAll('_',' ')) + '</p></div>' + (status === 'under_maintenance' ? '<span class="tr-maintenance-warning">Under maintenance</span>' : '');
        if (opt.dataset.odometer && !document.getElementById('request-odometer').value) document.getElementById('request-odometer').value = opt.dataset.odometer;
    }
    function updateTypeTiles() {
        root.querySelectorAll('.tr-type-tile').forEach(tile => tile.classList.toggle('is-selected', tile.querySelector('input')?.checked ?? false));
    }
    function positionHtml(p) {
        const selected = String(positionField.value) === String(p.id);
        const requestLabel = p.open_request_number ? 'Request ' + p.open_request_number + ' already open' : '';
        const fitLabel = p.occupied ? esc(p.serial || 'Tire fitted') : 'EMPTY';
        const meta = p.occupied ? [p.brand, p.size, p.ply ? p.ply + ' PR' : '', p.pattern].filter(Boolean).map(esc).join(' · ') : 'No tire currently fitted';
        const km = p.occupied ? '<small>' + esc(Number(p.km_served || 0).toLocaleString()) + ' km on this truck</small>' : '';
        return '<button type="button" class="tr-position-tile ' + (p.occupied ? 'is-occupied' : 'is-empty') + (selected ? ' is-selected' : '') + (!p.selectable ? ' is-disabled' : '') + '" data-position-id="' + Number(p.id) + '" ' + (!p.selectable ? 'disabled' : '') + '>' +
            '<span class="tr-position-code">' + esc(p.code) + '</span><span class="tr-position-axle">' + esc(p.axle_type) + ' · ' + esc(p.side || 'spare') + '</span><strong>' + fitLabel + '</strong><span class="tr-position-meta">' + meta + '</span>' + km + (requestLabel ? '<em>' + esc(requestLabel) + '</em>' : '') + '</button>';
    }
    async function loadPositions() {
        const type = selectedType();
        const positionHelp = document.getElementById('request-position-help');
        if (positionHelp) positionHelp.textContent = type === 'NEW_TIRE' ? 'Only empty positions that can receive a tire are shown.' : 'Only positions with an assigned tire are shown.';
        if (!vehicle.value || !type) { grid.innerHTML = '<div class="tr-position-loading">Choose a vehicle and request type to load its layout.</div>'; return; }
        grid.innerHTML = '<div class="tr-position-loading">Loading the vehicle layout…</div>';
        const url = root.dataset.positionsUrl + '/' + encodeURIComponent(vehicle.value) + '/positions?type=' + encodeURIComponent(type) + (root.dataset.excludeHash ? '&exclude_hash=' + encodeURIComponent(root.dataset.excludeHash) : '');
        try {
            const response = await fetch(url, {headers:{'X-Requested-With':'XMLHttpRequest'}});
            const data = await response.json();
            const positions = Array.isArray(data.positions) ? data.positions : [];
            currentPositions = type === 'NEW_TIRE' ? positions.filter(p => !p.occupied) : positions.filter(p => p.occupied);
            if (!currentPositions.some(p => String(p.id) === String(positionField.value))) positionField.value = '';
            grid.innerHTML = currentPositions.length ? currentPositions.map(positionHtml).join('') : '<div class="tr-position-loading">No matching tire positions are available for this vehicle.</div>';
            grid.querySelectorAll('[data-position-id]').forEach(tile => tile.addEventListener('click', () => {
                positionField.value = tile.dataset.positionId;
                grid.querySelectorAll('.tr-position-tile').forEach(item => item.classList.toggle('is-selected', item === tile));
                loadHistory();
            }));
        } catch (e) { grid.innerHTML = '<div class="tr-position-loading">The vehicle layout could not be loaded. Try again.</div>'; }
    }
    async function loadHistory() {
        const id = Number(positionField.value || 0);
        const panel = document.getElementById('request-history');
        if (!id || !vehicle.value) { panel.innerHTML = '<h4>TIRE HISTORY <span>auto-generated</span></h4><p>Select a position to preview its history.</p>'; return; }
        const url = root.dataset.historyUrl + '/' + id + '/history?vehicle_id=' + encodeURIComponent(vehicle.value) + '&odometer=' + encodeURIComponent(document.getElementById('request-odometer').value || '');
        try {
            const response = await fetch(url, {headers:{'X-Requested-With':'XMLHttpRequest'}});
            const data = await response.json();
            const h = data.history || {};
            if (!h.snapshot_brand && !h.snapshot_installed_date && !h.snapshot_segment_km) {
                panel.innerHTML = '<h4>TIRE HISTORY <span>auto-generated</span></h4><p>No tire currently fitted.</p>';
                return;
            }
            const value = (v, suffix='') => v === null || v === undefined || v === '' ? '—' : esc(v) + suffix;
            let reached = '';
            if (h.snapshot_truck_limit && Number(h.snapshot_segment_km) >= Number(h.snapshot_truck_limit)) reached = '<p class="tr-history-warning">This tire has reached its truck limit. Rotation to trailer is recommended (12.3 / 12.5).</p>';
            panel.innerHTML = '<h4>TIRE HISTORY <span>auto-generated</span></h4><dl><div><dt>Brand</dt><dd>' + value(h.snapshot_brand) + ' (' + value(h.snapshot_brand_category) + ')</dd></div><div><dt>Specification</dt><dd>' + value(h.snapshot_specification) + '</dd></div><div><dt>Fitted on</dt><dd>' + value(h.snapshot_installed_date) + ' · ' + value(h.snapshot_installed_km, ' km') + '</dd></div><div><dt>KM on this truck</dt><dd>' + value(h.snapshot_segment_km, ' km') + '</dd></div><div><dt>Total tire life</dt><dd>' + value(h.snapshot_total_km, ' km') + '</dd></div><div><dt>Days in service</dt><dd>' + value(h.snapshot_days_in_service) + '</dd></div><div><dt>Repair cost so far</dt><dd>ETB ' + value(h.snapshot_repair_cost) + '</dd></div><div><dt>Truck limit</dt><dd>' + value(h.snapshot_truck_limit, ' km') + '</dd></div></dl>' + reached;
        } catch (e) { panel.innerHTML = '<h4>TIRE HISTORY <span>auto-generated</span></h4><p>History preview is unavailable.</p>'; }
    }
    function validateStep(index) {
        if (index === 0 && !vehicle.value) return 'Vehicle is required.';
        if (index === 0 && !selectedType()) return 'Request type is required.';
        if (index === 1 && !positionField.value) return 'Position is required.';
        if (index === 2) {
            if (!document.getElementById('request-odometer').value) return 'Current odometer is required.';
            if (!document.getElementById('request-description').value.trim()) return 'Please describe the problem.';
            if (!form.querySelector('input[name="reported_symptoms[]"]:checked')) return 'Select at least one symptom.';
            if (document.getElementById('request-priority').value === 'EMERGENCY' && document.getElementById('request-description').value.trim().length < 20) return 'An emergency request needs a description of at least 20 characters.';
        }
        return '';
    }
    function updateReview() {
        const option = selectedVehicleOption();
        const type = selectedType();
        const selected = currentPositions.find(p => String(p.id) === String(positionField.value));
        const symptoms = Array.from(form.querySelectorAll('input[name="reported_symptoms[]"]:checked')).map(i => i.value).join(', ');
        document.getElementById('request-review').innerHTML = '<div><span>Vehicle</span><strong>' + esc(option?.dataset?.plate || option?.textContent || 'Selected vehicle') + '</strong></div><div><span>Request type</span><strong>' + esc(labels[type] || '—') + '</strong></div><div><span>Position</span><strong>' + esc(selected?.code || '—') + '</strong></div><div><span>Priority</span><strong>' + esc(document.getElementById('request-priority').value) + '</strong></div><div><span>Symptoms</span><strong>' + esc(symptoms || '—') + '</strong></div><div><span>Odometer</span><strong>' + esc(document.getElementById('request-odometer').value) + ' km</strong></div>';
        loadHistory();
    }

    root.querySelectorAll('.tr-next').forEach(button => button.addEventListener('click', () => {
        const error = validateStep(stepIndex);
        if (error) { message(error); return; }
        if (stepIndex === 0) loadPositions();
        setStep(stepIndex + 1);
    }));
    root.querySelectorAll('.tr-back').forEach(button => button.addEventListener('click', () => setStep(stepIndex - 1)));
    root.querySelectorAll('input[name="request_type"]').forEach(input => input.addEventListener('change', () => { updateTypeTiles(); positionField.value = ''; loadPositions(); }));
    const onVehicleChange = () => { updateVehicleCard(); positionField.value = ''; loadPositions(); };
    if (vehicle.tomselect) vehicle.tomselect.on('change', onVehicleChange);
    else vehicle.addEventListener('change', onVehicleChange);
    document.getElementById('pulling-trailer')?.addEventListener('change', event => { document.getElementById('trailer-select-wrap').hidden = !event.target.checked; });
    document.getElementById('request-odometer').addEventListener('input', () => { if (positionField.value) loadHistory(); });
    form.addEventListener('submit', event => {
        for (let i = 0; i < 3; i++) { const error = validateStep(i); if (error) { event.preventDefault(); setStep(i); message(error); return; } }
    });
    updateVehicleCard();
    updateTypeTiles();
    if (selectedType()) loadPositions();
})();
</script>
<?php $this->endSection() ?>
