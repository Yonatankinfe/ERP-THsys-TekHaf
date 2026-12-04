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
<?php include __DIR__ . '/_form_scripts.php'; ?>
<?php include __DIR__ . '/_form_scripts_2.php'; ?>
<?php $this->endSection() ?>
