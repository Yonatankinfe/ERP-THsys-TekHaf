<?php $this->extend('master') ?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/daily-check.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/daily-check-workspace.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php
$form = $form ?? [];
$grid = $grid ?? ['lines' => [], 'policy' => [], 'driver' => null, 'vehicle' => null, 'asset_type' => null, 'error' => null];
$editing = (bool) ($editing ?? false);
$canSubmit = (bool) ($canSubmit ?? false);
$actionUrl = $editing
    ? url_to('tire-daily-check-update', $form['hash_id'])
    : url_to('tire-daily-check-store');
$gridJson = json_encode([
    'asset_type' => $grid['asset_type'] ?? null,
    'policy'     => $grid['policy'] ?? [],
    'lines'      => $grid['lines'] ?? [],
    'driver'     => $grid['driver'] ?? null,
    'vehicle'    => isset($grid['vehicle']) ? [
        'current_odometer' => $grid['vehicle']->current_odometer,
        'plate_number'     => $grid['vehicle']->plate_number,
    ] : null,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

$vehicleIdValue = (string) ($form['vehicle_id'] ?? '');
$selectedVehicle = null;
foreach ($vehicles as $vehicle) {
    if ((string) $vehicle->id === $vehicleIdValue) {
        $selectedVehicle = $vehicle;
        break;
    }
}
$checkDate = (string) ($form['check_date'] ?? date('Y-m-d'));
$checkTimestamp = strtotime($checkDate);
$checkDateLabel = $checkTimestamp === false ? $checkDate : date('d M Y', $checkTimestamp);
$checkNumber = $editing
    ? (trim((string) ($form['check_number'] ?? '')) !== '' ? (string) $form['check_number'] : 'Draft')
    : 'Unsaved draft';
$initialPolicy = $grid['policy'] ?? [];
$initialAsset = (string) ($grid['asset_type'] ?? 'truck');
$initialMinTread = $initialAsset === 'trailer'
    ? ($initialPolicy['minimum_trailer_tread_depth'] ?? '1.60')
    : ($initialPolicy['minimum_truck_tread_depth'] ?? '3.00');
$initialLines = $grid['lines'] ?? [];
$initialTotal = count($initialLines);
$initialChecked = 0;
$initialFlagged = 0;
$initialFails = 0;
foreach ($initialLines as $initialLine) {
    $lineMissing = ! empty($initialLine['is_missing']);
    if ($lineMissing || (($initialLine['pressure_bar'] ?? null) !== null && ($initialLine['tread_depth_mm'] ?? null) !== null)) {
        $initialChecked++;
    }
    if (($initialLine['flag_status'] ?? 'OK') !== 'OK') {
        $initialFlagged++;
    }
    if (($initialLine['flag_status'] ?? '') === 'SAFETY_FAIL') {
        $initialFails++;
    }
}
$initialOverall = $initialFails > 0 ? 'SAFETY_FAIL' : ($initialFlagged > 0 ? 'WARNING' : 'OK');
$initialTone = $initialFails > 0 ? 'fail' : ($initialFlagged > 0 ? 'warning' : 'ok');
$initialPct = $initialTotal > 0 ? (int) round(($initialChecked / $initialTotal) * 100) : 0;
$initialActionStatus = $initialFails > 0
    ? $initialFails . ' safety failure' . ($initialFails === 1 ? '' : 's') . ' need review'
    : ($initialFlagged > 0
        ? $initialFlagged . ' position' . ($initialFlagged === 1 ? '' : 's') . ' flagged'
        : ($initialChecked > 0 ? 'All measured positions are within policy' : 'Ready when you start measuring'));
$overrideChecked = (bool) old('override_duplicate', ! empty($form['override_duplicate']));
?>
<div class="tdc-page tdc-form tdcw-page">
    <x-page-head>
        <header class="tdcw-head">
            <div class="tdcw-head-main">
                <a class="tdcw-back" href="<?= url_to('tire-daily-check-list') ?>"><i class="fas fa-arrow-left-long" aria-hidden="true"></i> Driver Daily Check</a>
                <div class="tdcw-title-line">
                    <h1 class="tdcw-title"><?= $editing ? 'Continue daily check' : 'Record daily check' ?></h1>
                    <span class="tdcw-status <?= $editing ? 'is-progress' : 'is-draft' ?>"><?= $editing ? 'Editing draft' : 'New check' ?></span>
                </div>
                <div class="tdcw-subline">
                    <span><i class="fas fa-hashtag" aria-hidden="true"></i><strong><?= esc($checkNumber) ?></strong></span>
                    <span class="tdcw-dot" aria-hidden="true"></span>
                    <span><i class="fas fa-truck" aria-hidden="true"></i><?= esc($selectedVehicle->plate_number ?? 'Select a vehicle') ?></span>
                    <span class="tdcw-dot" aria-hidden="true"></span>
                    <span><i class="fas fa-calendar-day" aria-hidden="true"></i><?= esc($checkDateLabel) ?></span>
                    <span class="tdcw-dot" aria-hidden="true"></span>
                    <span><i class="fas fa-clipboard-list" aria-hidden="true"></i><?= (int) $initialTotal ?> position<?= $initialTotal === 1 ? '' : 's' ?></span>
                </div>
            </div>
            <div class="tdcw-head-actions">
                <span class="tdcw-overall-pill is-<?= esc($initialTone) ?>" id="tdcw-head-overall" role="status" aria-live="polite">Overall <?= esc(str_replace('_', ' ', $initialOverall)) ?></span>
            </div>
        </header>
    </x-page-head>

    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="tdcw-error" role="alert"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><ul class="mb-0"><?php foreach ((array) $errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <?php if (! empty($grid['error'])): ?>
        <div class="tdcw-error" role="alert"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><span><?= esc($grid['error']) ?></span></div>
    <?php endif; ?>

    <div class="tdcw-layout">
        <form method="post" action="<?= $actionUrl ?>" id="tdc-form" class="tdcw-main">
            <?= csrf_field() ?>

            <section class="tdcw-card" aria-labelledby="tdcw-setup-title">
                <div class="tdcw-card-head">
                    <span class="tdcw-card-icon" aria-hidden="true"><i class="fas fa-truck-fast"></i></span>
                    <div>
                        <h2 id="tdcw-setup-title">Check setup</h2>
                        <p>Choose the vehicle and driver. Tire positions load automatically.</p>
                    </div>
                    <span class="tdcw-card-note">Step 1</span>
                </div>
                <div class="tdcw-card-body">
                    <div class="tdcw-setup-grid">
                        <div class="tdcw-field tdcw-field--vehicle">
                            <label class="tdcw-label" for="tdc-vehicle">Vehicle <span class="tdcw-req" aria-hidden="true">*</span></label>
                            <div class="tdcw-input-wrap">
                                <select class="form-select" id="tdc-vehicle" name="vehicle_id" required>
                                    <option value="">Choose a vehicle</option>
                                    <?php foreach ($vehicles as $vehicle): ?>
                                        <option value="<?= (int) $vehicle->id ?>" <?= $vehicleIdValue === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number . ' / ' . ucfirst((string) $vehicle->vehicle_type) . ' / ' . trim(($vehicle->brand ?? '') . ' ' . ($vehicle->model ?? ''))) ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                            <p class="tdcw-hint"><i class="fas fa-circle-info" aria-hidden="true"></i> Only positions with an assigned tire are shown.</p>
                        </div>
                        <div class="tdcw-field tdcw-field--driver">
                            <label class="tdcw-label" for="tdc-driver">Driver</label>
                            <div class="tdcw-input-wrap">
                                <select class="form-select" id="tdc-driver" name="driver_employee_id">
                                    <option value="">Select driver</option>
                                    <?php foreach ($drivers as $driver): $driverLabel = trim((string) (($driver->first_name ?? '') . ' ' . ($driver->last_name ?? ''))) ?: ($driver->employee_number ?? ('Employee #' . $driver->id)); ?>
                                        <option value="<?= (int) $driver->id ?>" <?= (string) ($form['driver_employee_id'] ?? '') === (string) $driver->id ? 'selected' : '' ?>><?= esc($driverLabel) ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                            <p class="tdcw-hint" id="tdc-driver-hint"><i class="fas fa-user-check" aria-hidden="true"></i> Auto-filled from the active vehicle assignment.</p>
                        </div>
                        <div class="tdcw-field tdcw-field--date">
                            <label class="tdcw-label" for="tdc-date">Check date <span class="tdcw-req" aria-hidden="true">*</span></label>
                            <div class="tdcw-input-wrap">
                                <input class="form-control" type="text" id="tdc-date" name="check_date" value="<?= esc($checkDate) ?>" required autocomplete="off">
                            </div>
                            <p class="tdcw-hint"><i class="fas fa-calendar-day" aria-hidden="true"></i> Cannot be a future date.</p>
                        </div>
                        <div class="tdcw-field tdcw-field--odometer">
                            <label class="tdcw-label" for="tdc-odometer">Odometer</label>
                            <div class="tdcw-input-wrap">
                                <input class="form-control" type="number" min="0" step="0.01" inputmode="decimal" id="tdc-odometer" name="odometer" value="<?= ($form['odometer'] ?? null) === null || ($form['odometer'] ?? '') === '' ? '' : esc((string) $form['odometer']) ?>">
                                <span class="tdcw-unit">km</span>
                            </div>
                            <p class="tdcw-hint"><i class="fas fa-gauge-high" aria-hidden="true"></i> Prefilled from the vehicle record.</p>
                        </div>
                        <div class="tdcw-field tdcw-field--location">
                            <label class="tdcw-label" for="tdc-location">Location</label>
                            <div class="tdcw-input-wrap">
                                <input class="form-control" type="text" id="tdc-location" name="location" value="<?= esc((string) ($form['location'] ?? '')) ?>" maxlength="150" placeholder="e.g. Addis Ababa Kality">
                            </div>
                            <p class="tdcw-hint"><i class="fas fa-location-dot" aria-hidden="true"></i> Yard or checkpoint where the check was done.</p>
                        </div>
                        <div class="tdcw-field tdcw-field--wide">
                            <label class="tdcw-label" for="tdc-remarks">Header remarks</label>
                            <div class="tdcw-input-wrap">
                                <input class="form-control" type="text" id="tdc-remarks" name="remarks" value="<?= esc((string) ($form['remarks'] ?? '')) ?>" maxlength="2000" placeholder="Optional note that applies to the whole check">
                            </div>
                        </div>
                    </div>

                    <div class="tdcw-override">
                        <label class="tdcw-override-check" for="tdc-override-duplicate">
                            <input class="form-check-input" type="checkbox" name="override_duplicate" value="1" id="tdc-override-duplicate" <?= $overrideChecked ? 'checked' : '' ?>>
                            <span>
                                <strong>Override duplicate check</strong>
                                <small>A vehicle normally has one submitted check per day. Overrides are recorded in the audit trail.</small>
                            </span>
                        </label>
                        <div class="tdcw-override-reason" id="tdcw-override-reason-wrap" <?= $overrideChecked ? '' : 'hidden' ?>>
                            <label class="tdcw-label" for="tdc-override-reason">Override reason</label>
                            <input class="form-control" type="text" name="override_reason" id="tdc-override-reason" maxlength="255" value="<?= esc((string) old('override_reason', $form['override_reason'] ?? '')) ?>" placeholder="Reason for the duplicate override (required when overriding)">
                        </div>
                    </div>
                </div>
            </section>

            <section class="tdcw-card" aria-labelledby="tdcw-positions-title">
                <div class="tdcw-card-head">
                    <span class="tdcw-card-icon" aria-hidden="true"><i class="fas fa-clipboard-list"></i></span>
                    <div>
                        <h2 id="tdcw-positions-title">Tire positions</h2>
                        <p>Enter pressure and tread, then flag any damage you can see.</p>
                    </div>
                    <div class="tdcw-card-tools">
                        <span class="tdcw-card-note" id="tdcw-pos-count"><?= (int) $initialTotal ?> position<?= $initialTotal === 1 ? '' : 's' ?></span>
                        <button class="tdcw-btn tdcw-btn--sm tdcw-btn--outline" type="button" id="tdc-reload-grid" title="Reload positions from the vehicle record"><i class="fas fa-rotate" aria-hidden="true"></i> Reload</button>
                    </div>
                </div>
                <div class="tdcw-card-body">
                    <div id="tdc-grid-container">
                        <?= view(\App\Modules\Tire\Constants\TireViews::TIRE_DAILY_CHECK_GRID_PARTIAL, ['grid' => $grid]) ?>
                    </div>
                </div>
            </section>

            <div class="tdcw-actionbar">
                <div class="tdcw-action-note">
                    <i class="fas fa-shield-halved" aria-hidden="true"></i>
                    <span>
                        <strong id="tdcw-action-status"><?= esc($initialActionStatus) ?></strong>
                        <small>Flags are recalculated on the server when you save.</small>
                    </span>
                </div>
                <div class="tdcw-actions">
                    <a class="tdcw-btn tdcw-btn--ghost" href="<?= url_to('tire-daily-check-list') ?>">Cancel</a>
                    <button class="tdcw-btn tdcw-btn--outline" type="submit" name="action" value="draft"><i class="fas fa-floppy-disk tdcw-btn-icon" aria-hidden="true"></i> Save draft</button>
                    <?php if ($canSubmit): ?>
                        <button class="tdcw-btn tdcw-btn--primary" type="submit" name="action" value="submit" id="tdc-submit-button"><i class="fas fa-paper-plane tdcw-btn-icon" aria-hidden="true"></i><span class="spinner-border spinner-border-sm tdcw-spinner" aria-hidden="true"></span> Submit check</button>
                    <?php endif ?>
                </div>
            </div>
        </form>

        <aside class="tdcw-aside" aria-label="Daily check summary">
            <section class="tdcw-card tdcw-summary-card" aria-labelledby="tdcw-summary-title">
                <div class="tdcw-card-body" aria-live="polite">
                    <div class="tdcw-summary-head">
                        <span class="tdcw-eyebrow" id="tdcw-summary-title">Live summary</span>
                        <span class="tdcw-live">Updates as you type</span>
                    </div>
                    <div class="tdcw-overall-row">
                        <div>
                            <span class="tdcw-overall-label">Overall result</span>
                            <span class="tdc-badge <?= esc($initialTone) ?>" id="tdc-overall-badge"><?= esc(str_replace('_', ' ', $initialOverall)) ?></span>
                        </div>
                    </div>
                    <div class="tdcw-meter<?= $initialTone === 'fail' ? ' is-fail' : ($initialTone === 'warning' ? ' is-warning' : '') ?>" id="tdcw-meter" aria-hidden="true">
                        <span id="tdcw-meter-fill" style="width: <?= (int) $initialPct ?>%"></span>
                    </div>
                    <div class="tdcw-meter-meta">
                        <span id="tdcw-progress-label"><?= (int) $initialChecked ?> of <?= (int) $initialTotal ?> position<?= $initialTotal === 1 ? '' : 's' ?> measured</span>
                        <span id="tdcw-progress-pct"><?= (int) $initialPct ?>%</span>
                    </div>
                    <div class="tdcw-counts">
                        <div class="tdcw-count">
                            <small>Measured</small>
                            <strong id="tdc-checked-count"><?= (int) $initialChecked ?></strong>
                        </div>
                        <div class="tdcw-count<?= $initialFlagged > 0 ? ' is-warn' : '' ?>" id="tdcw-count-flagged">
                            <small>Flagged</small>
                            <strong id="tdc-flagged-count"><?= (int) $initialFlagged ?></strong>
                        </div>
                        <div class="tdcw-count<?= $initialFails > 0 ? ' is-danger' : '' ?>" id="tdcw-count-fails">
                            <small>Safety fails</small>
                            <strong id="tdc-fail-count"><?= (int) $initialFails ?></strong>
                        </div>
                    </div>
                </div>
            </section>

            <section class="tdcw-card" aria-labelledby="tdcw-policy-title">
                <div class="tdcw-card-head">
                    <span class="tdcw-card-icon" aria-hidden="true"><i class="fas fa-shield-halved"></i></span>
                    <div>
                        <h2 id="tdcw-policy-title">Policy in force</h2>
                        <p>The thresholds used to flag each position.</p>
                    </div>
                </div>
                <div class="tdcw-card-body">
                    <dl class="tdcw-mini-list">
                        <div class="tdcw-mini-row"><dt>Standard pressure</dt><dd id="tdcw-policy-standard"><?= esc(number_format((float) ($initialPolicy['standard_tire_pressure'] ?? 8.5), 2)) ?> bar</dd></div>
                        <div class="tdcw-mini-row"><dt>Low pressure</dt><dd id="tdcw-policy-low"><?= esc(number_format((float) ($initialPolicy['low_pressure_value'] ?? 7.65), 2)) ?> bar</dd></div>
                        <div class="tdcw-mini-row"><dt>Minimum tread</dt><dd id="tdcw-policy-tread"><?= esc(number_format((float) $initialMinTread, 2)) ?> mm</dd></div>
                        <div class="tdcw-mini-row"><dt>Asset type</dt><dd id="tdcw-policy-asset"><?= esc(ucfirst($initialAsset)) ?></dd></div>
                    </dl>
                    <p class="tdcw-policy-note">Values come from the tire policy in force today. They are recalculated on the server when you save or submit.</p>
                </div>
            </section>

            <section class="tdcw-card" aria-labelledby="tdcw-guide-title">
                <div class="tdcw-card-head">
                    <span class="tdcw-card-icon" aria-hidden="true"><i class="fas fa-lightbulb"></i></span>
                    <div>
                        <h2 id="tdcw-guide-title">Quick guide</h2>
                        <p>Three steps to a clean check.</p>
                    </div>
                </div>
                <div class="tdcw-card-body">
                    <ol class="tdcw-guide">
                        <li><span>1</span><div><strong>Select the vehicle</strong><small>Positions with fitted tires load automatically.</small></div></li>
                        <li><span>2</span><div><strong>Measure every position</strong><small>Record pressure and tread, then flag visible damage.</small></div></li>
                        <li><span>3</span><div><strong>Review the live result</strong><small>Submit once the overall result looks correct.</small></div></li>
                    </ol>
                </div>
            </section>
        </aside>
    </div>
</div>
<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<script>
window.TDC_INITIAL = <?= $gridJson ?>;
window.TDC_GRID_URL = <?= json_encode(site_url(ADMIN_AREA . '/api/vehicles')) ?>;
</script>
<script>
(function () {
    'use strict';

    var initial = window.TDC_INITIAL || {policy: {}, asset_type: null};
    var policy = initial.policy || {};
    var currentAssetType = initial.asset_type || 'truck';
    var gridContainer = document.getElementById('tdc-grid-container');
    var vehicleSelect = document.getElementById('tdc-vehicle');
    var driverSelect = document.getElementById('tdc-driver');
    var odometerInput = document.getElementById('tdc-odometer');
    var form = document.getElementById('tdc-form');

    function num(value) {
        if (value === null || value === undefined || String(value).trim() === '') return null;
        var n = Number(value);
        return isNaN(n) ? null : n;
    }
    function fmt(n) { return Number(n).toFixed(2); }
    function setText(id, value) { var el = document.getElementById(id); if (el) el.textContent = String(value); }

    function minTread() {
        return currentAssetType === 'trailer'
            ? Number(policy.minimum_trailer_tread_depth || 1.6)
            : Number(policy.minimum_truck_tread_depth || 3.0);
    }

    function evaluate(line) {
        var min = minTread();
        if (line.is_missing) return {status: 'SAFETY_FAIL', reason: 'Tire missing at position ' + line.position_code};
        if (!line.tire_id) return {status: 'OK', reason: ''};
        if (line.wire_exposed_flag || line.bulge_flag) return {status: 'SAFETY_FAIL', reason: 'Wire exposed / bulge - unsafe'};
        var tread = num(line.tread_depth_mm);
        if (tread !== null && tread < min) return {status: 'SAFETY_FAIL', reason: 'Tread ' + fmt(tread) + ' mm below ' + fmt(min) + ' mm'};
        var low = Number(policy.low_pressure_value || 7.65);
        var pressure = num(line.pressure_bar);
        if (pressure !== null && pressure < low) return {status: 'WARNING', reason: 'Pressure ' + fmt(pressure) + ' bar below ' + fmt(low) + ' bar'};
        var damage = [];
        if (line.crack_flag) damage.push('Crack');
        if (line.puncture_flag) damage.push('Puncture');
        if (line.uneven_wear_flag) damage.push('Uneven wear');
        if (damage.length) return {status: 'WARNING', reason: 'Damage reported: ' + damage.join(', ')};
        return {status: 'OK', reason: ''};
    }

    function escapeHtml(value) {
        return String(value === null || value === undefined ? '' : value)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    function inputValue(value) { return value === null || value === undefined ? '' : String(value); }

    var defects = [
        ['crack_flag', 'Crack', 'fa-bolt'],
        ['wire_exposed_flag', 'Wire exposed', 'fa-plug'],
        ['puncture_flag', 'Puncture', 'fa-circle-dot'],
        ['bulge_flag', 'Bulge', 'fa-circle-exclamation'],
        ['uneven_wear_flag', 'Uneven wear', 'fa-arrows-left-right']
    ];

    function measureHtml(field, label, unit, value, hint, attrs, id, code) {
        return '<label class="tdcw-measure">' +
            '<span class="tdcw-measure-label">' + label + '</span>' +
            '<span class="tdcw-input"><input class="form-control tdc-input" type="number" min="0" step="0.01" inputmode="decimal" name="lines[' + id + '][' + field + ']" value="' + escapeHtml(inputValue(value)) + '" placeholder="0.00" aria-label="' + label + ' for ' + escapeHtml(code) + '"' + attrs + '><span class="tdcw-unit">' + unit + '</span></span>' +
            '<small class="tdcw-measure-hint">' + escapeHtml(hint) + '</small>' +
            '</label>';
    }

    function cardHtml(line) {
        var id = Number(line.position_id);
        var missing = !!line.is_missing;
        var hasTire = !!line.tire_id && !missing;
        var status = line.flag_status || 'OK';
        var cardClass = status === 'SAFETY_FAIL' ? 'has-fail' : (status === 'WARNING' ? 'has-warning' : '');
        if (missing) cardClass += (cardClass ? ' ' : '') + 'is-missing';
        var disabled = missing ? ' disabled' : '';
        var serial = hasTire ? (line.serial_no || '—') : 'No tire fitted';
        var standard = (line.standard_pressure !== null && line.standard_pressure !== undefined && line.standard_pressure !== '')
            ? Number(line.standard_pressure)
            : Number(policy.standard_tire_pressure || 8.5);
        var lineMin = (line.min_tread !== null && line.min_tread !== undefined && line.min_tread !== '')
            ? Number(line.min_tread)
            : minTread();
        var defectHtml = defects.map(function (defect) {
            return '<label class="tdcw-defect">' +
                '<input class="tdc-damage" type="checkbox" value="1" name="lines[' + id + '][' + defect[0] + ']" id="tdc-' + id + '-' + defect[0] + '"' + (line[defect[0]] ? ' checked' : '') + disabled + '>' +
                '<span class="tdcw-defect-icon"><i class="fas ' + defect[2] + '" aria-hidden="true"></i></span>' +
                '<span>' + defect[1] + '</span>' +
                '</label>';
        }).join('');
        return '<article class="tdcw-pos ' + cardClass + '" data-position-id="' + id + '" data-tire-id="' + (line.tire_id || '') + '" data-code="' + escapeHtml(line.position_code) + '">' +
            '<header class="tdcw-pos-head">' +
                '<span class="tdcw-pos-code">' + escapeHtml(line.position_code) + '</span>' +
                '<span class="tdcw-pos-side">' + escapeHtml(line.side ? line.side.charAt(0).toUpperCase() + line.side.slice(1) : '—') + '</span>' +
                '<span class="tdc-flag-badge ' + escapeHtml(status) + '" data-flag-badge>' + escapeHtml(status.replace(/_/g, ' ')) + '</span>' +
            '</header>' +
            '<div class="tdcw-pos-body">' +
                '<div class="tdcw-pos-serial"><i class="fas fa-circle-dot" aria-hidden="true"></i><span class="' + (hasTire ? '' : 'is-empty') + '">' + escapeHtml(serial) + '</span></div>' +
                '<div class="tdcw-measures">' +
                    measureHtml('pressure_bar', 'Pressure', 'bar', line.pressure_bar, fmt(standard) + ' bar target', missing ? ' disabled' : ' required', id, line.position_code) +
                    measureHtml('tread_depth_mm', 'Tread', 'mm', line.tread_depth_mm, fmt(lineMin) + ' mm minimum', missing ? ' disabled' : ' required', id, line.position_code) +
                '</div>' +
                '<div class="tdcw-defects"><span class="tdcw-defects-label">Damage found</span><div class="tdcw-defect-grid">' + defectHtml + '</div></div>' +
            '</div>' +
            '<div class="tdcw-pos-foot">' +
                '<label class="tdcw-missing"><input class="tdc-missing" type="checkbox" value="1" name="lines[' + id + '][is_missing]" id="tdc-' + id + '-missing"' + (missing ? ' checked' : '') + '><span><i class="fas fa-circle-xmark" aria-hidden="true"></i>Tire missing at this position</span></label>' +
                '<input type="text" class="form-control tdcw-remark tdc-remark" name="lines[' + id + '][remarks]" value="' + escapeHtml(line.remarks || '') + '" maxlength="255" placeholder="Position remark (optional)" aria-label="Remarks for ' + escapeHtml(line.position_code) + '">' +
            '</div>' +
            '<p class="tdcw-flag-reason" data-flag-reason>' + escapeHtml(line.flag_reason || '') + '</p>' +
            '</article>';
    }

    function readLineFromRow(row) {
        var get = function (field) {
            var input = row.querySelector('[name="lines[' + row.dataset.positionId + '][' + field + ']"]');
            if (!input) return null;
            return input.type === 'checkbox' ? input.checked : input.value;
        };
        return {
            position_id: Number(row.dataset.positionId),
            position_code: row.dataset.code,
            tire_id: row.dataset.tireId ? Number(row.dataset.tireId) : null,
            pressure_bar: get('pressure_bar'),
            tread_depth_mm: get('tread_depth_mm'),
            crack_flag: get('crack_flag'),
            wire_exposed_flag: get('wire_exposed_flag'),
            puncture_flag: get('puncture_flag'),
            bulge_flag: get('bulge_flag'),
            uneven_wear_flag: get('uneven_wear_flag'),
            is_missing: get('is_missing')
        };
    }

    function syncMissing(row) {
        var missingInput = row.querySelector('.tdc-missing');
        var missing = !!(missingInput && missingInput.checked);
        row.classList.toggle('is-missing', missing);
        row.querySelectorAll('.tdcw-measures input').forEach(function (input) {
            input.disabled = missing;
            input.required = !missing;
        });
        row.querySelectorAll('.tdcw-defect input').forEach(function (input) {
            input.disabled = missing;
        });
    }

    function recalcRow(row) {
        syncMissing(row);
        var evaluation = evaluate(readLineFromRow(row));
        var badge = row.querySelector('[data-flag-badge]');
        var reason = row.querySelector('[data-flag-reason]');
        if (badge) {
            badge.className = 'tdc-flag-badge ' + evaluation.status;
            badge.textContent = evaluation.status.replace(/_/g, ' ');
        }
        if (reason) reason.textContent = evaluation.reason;
        row.classList.remove('has-fail', 'has-warning');
        if (evaluation.status === 'SAFETY_FAIL') row.classList.add('has-fail');
        if (evaluation.status === 'WARNING') row.classList.add('has-warning');
        return evaluation.status;
    }

    function recalcSummary() {
        var rows = gridContainer ? gridContainer.querySelectorAll('#tdc-grid [data-position-id]') : [];
        var checked = 0, flagged = 0, fails = 0;
        rows.forEach(function (row) {
            var status = recalcRow(row);
            var missing = !!(row.querySelector('.tdc-missing') && row.querySelector('.tdc-missing').checked);
            var pressure = row.querySelector('input[name$="[pressure_bar]"]');
            var tread = row.querySelector('input[name$="[tread_depth_mm]"]');
            var hasBoth = pressure && tread && pressure.value.trim() !== '' && tread.value.trim() !== '';
            if (missing || hasBoth) checked++;
            if (status !== 'OK') flagged++;
            if (status === 'SAFETY_FAIL') fails++;
        });

        var total = rows.length;
        var overall = fails > 0 ? 'SAFETY_FAIL' : (flagged > 0 ? 'WARNING' : 'OK');
        var tone = overall === 'SAFETY_FAIL' ? 'fail' : (overall === 'WARNING' ? 'warning' : 'ok');
        var pct = total > 0 ? Math.round((checked / total) * 100) : 0;

        var badge = document.getElementById('tdc-overall-badge');
        if (badge) {
            badge.className = 'tdc-badge ' + tone;
            badge.textContent = overall.replace(/_/g, ' ');
        }
        var headBadge = document.getElementById('tdcw-head-overall');
        if (headBadge) {
            headBadge.className = 'tdcw-overall-pill is-' + tone;
            headBadge.textContent = 'Overall ' + overall.replace(/_/g, ' ');
        }
        var meter = document.getElementById('tdcw-meter');
        var fill = document.getElementById('tdcw-meter-fill');
        if (fill) fill.style.width = pct + '%';
        if (meter) meter.className = 'tdcw-meter' + (tone === 'fail' ? ' is-fail' : (tone === 'warning' ? ' is-warning' : ''));

        setText('tdc-checked-count', checked);
        setText('tdc-flagged-count', flagged);
        setText('tdc-fail-count', fails);
        setText('tdcw-pos-count', total + ' position' + (total === 1 ? '' : 's'));
        setText('tdcw-progress-label', checked + ' of ' + total + ' position' + (total === 1 ? '' : 's') + ' measured');
        setText('tdcw-progress-pct', pct + '%');
        setText('tdcw-action-status', fails > 0
            ? fails + ' safety failure' + (fails === 1 ? '' : 's') + ' need review'
            : (flagged > 0
                ? flagged + ' position' + (flagged === 1 ? '' : 's') + ' flagged'
                : (checked > 0 ? 'All measured positions are within policy' : 'Ready when you start measuring')));

        var flaggedCount = document.getElementById('tdcw-count-flagged');
        if (flaggedCount) flaggedCount.classList.toggle('is-warn', flagged > 0);
        var failCount = document.getElementById('tdcw-count-fails');
        if (failCount) failCount.classList.toggle('is-danger', fails > 0);
    }

    function syncPolicy() {
        setText('tdcw-policy-standard', fmt(policy.standard_tire_pressure || 8.5) + ' bar');
        setText('tdcw-policy-low', fmt(policy.low_pressure_value || 7.65) + ' bar');
        setText('tdcw-policy-tread', fmt(minTread()) + ' mm');
        setText('tdcw-policy-asset', currentAssetType ? currentAssetType.charAt(0).toUpperCase() + currentAssetType.slice(1) : '—');
    }

    function emptyHtml(title, note) {
        return '<div class="tdcw-empty">' +
            '<span class="tdcw-empty-icon"><i class="fas fa-truck-moving" aria-hidden="true"></i></span>' +
            '<strong>' + escapeHtml(title) + '</strong>' +
            '<span>' + escapeHtml(note) + '</span>' +
            '</div>';
    }

    function renderGrid(data) {
        if (data.error) {
            gridContainer.innerHTML = '<div class="tdcw-error"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><span>' + escapeHtml(data.error) + '</span></div>';
            recalcSummary();
            return;
        }
        currentAssetType = data.asset_type || 'truck';
        policy = data.policy || policy;
        syncPolicy();
        var lines = data.lines || [];
        if (!lines.length) {
            gridContainer.innerHTML = emptyHtml('No tires are assigned to this vehicle', 'Assign tires to this vehicle before recording a daily check.');
            recalcSummary();
            return;
        }
        var html = '<div class="tdcw-pos-grid" id="tdc-grid">' + lines.map(cardHtml).join('') + '</div>' +
            '<div class="tdcw-grid-legend">' +
                '<span><strong>Policy used:</strong> ' + escapeHtml(fmt(policy.standard_tire_pressure || 8.5)) + ' bar standard, ' + escapeHtml(fmt(policy.low_pressure_value || 7.65)) + ' bar low pressure</span>' +
                '<span><strong>Minimum tread:</strong> ' + escapeHtml(fmt(minTread())) + ' mm</span>' +
            '</div>';
        gridContainer.innerHTML = html;
        recalcSummary();
    }

    function setDriver(driver) {
        if (!driverSelect) return;
        var id = String(driver && driver.employee_id || '');
        if (!id) {
            if (driverSelect.tomselect) driverSelect.tomselect.clear(true);
            else driverSelect.value = '';
            return;
        }
        var exists = Array.prototype.some.call(driverSelect.options, function (option) { return option.value === id; });
        if (!exists) {
            var option = new Option(driver.name || ('Employee #' + id), id, true, true);
            driverSelect.add(option);
        }
        driverSelect.value = id;
        if (driverSelect.tomselect) driverSelect.tomselect.setValue(id, true);
    }

    function loadGrid(vehicleId, keepDriver) {
        if (!vehicleId) {
            currentAssetType = 'truck';
            gridContainer.innerHTML = emptyHtml('Select a vehicle to begin', 'Its assigned tire positions will load here automatically.');
            if (!keepDriver) setDriver(null);
            syncPolicy();
            recalcSummary();
            return;
        }
        gridContainer.innerHTML = '<div class="tdcw-loading"><span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Loading tire positions...</div>';
        fetch(window.TDC_GRID_URL + '/' + encodeURIComponent(vehicleId) + '/daily-check-grid', {
            headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}
        }).then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok) throw new Error(data.error || 'The grid could not be loaded.');
                return data;
            });
        }).then(function (data) {
            renderGrid(data);
            if (!keepDriver) setDriver(data.driver);
            if (odometerInput && data.vehicle && (odometerInput.value === '' || !odometerInput.dataset.userEdited)) {
                odometerInput.value = data.vehicle.current_odometer === null ? '' : data.vehicle.current_odometer;
            }
        }).catch(function (error) {
            gridContainer.innerHTML = '<div class="tdcw-error"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><span>' + escapeHtml(error.message || 'The grid could not be loaded.') + '</span></div>';
            recalcSummary();
        });
    }

    if (vehicleSelect) {
        if (vehicleSelect.tomselect) {
            vehicleSelect.tomselect.on('change', function (value) { loadGrid(value, false); });
        } else {
            vehicleSelect.addEventListener('change', function () { loadGrid(vehicleSelect.value, false); });
        }
    }
    if (odometerInput) odometerInput.addEventListener('input', function () { odometerInput.dataset.userEdited = '1'; });

    document.getElementById('tdc-reload-grid')?.addEventListener('click', function () {
        loadGrid(vehicleSelect ? vehicleSelect.value : '', true);
    });

    gridContainer.addEventListener('input', function (event) {
        if (event.target.closest('#tdc-grid')) recalcSummary();
    });
    gridContainer.addEventListener('change', function (event) {
        if (event.target.closest('#tdc-grid')) recalcSummary();
    });

    var overrideCheckbox = document.getElementById('tdc-override-duplicate');
    var overrideWrap = document.getElementById('tdcw-override-reason-wrap');
    function syncOverride() {
        if (overrideWrap) overrideWrap.hidden = !(overrideCheckbox && overrideCheckbox.checked);
    }
    overrideCheckbox?.addEventListener('change', syncOverride);
    syncOverride();

    form?.addEventListener('submit', function (event) {
        var actionButton = event.submitter;
        if (actionButton && actionButton.value === 'submit') {
            var fails = Number(document.getElementById('tdc-fail-count')?.textContent || 0);
            if (fails > 0 && !window.confirm(fails + ' safety failure(s) will be recorded. Submit this check?')) {
                event.preventDefault();
                return;
            }
            actionButton.classList.add('is-loading');
        }
        // Client flag_status is never posted; the server recomputes every line.
    });

    if (window.flatpickr) {
        var dateInput = document.getElementById('tdc-date');
        if (dateInput) flatpickr(dateInput, {dateFormat: 'Y-m-d', maxDate: 'today', allowInput: true, disableMobile: true});
    }
    if (window.TomSelect) {
        [vehicleSelect, driverSelect].forEach(function (select) {
            if (select && !select.tomselect) new TomSelect(select, {create: false, allowEmptyOption: true, maxOptions: 500});
        });
    }

    syncPolicy();
    recalcSummary();
})();
</script>
<?php $this->endSection() ?>
