<?php $this->extend('master') ?>
<?php $this->section('styles') ?><style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/daily-check.css') ?></style><?php $this->endSection() ?>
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
?>
<div class="tdc-page tdc-form">
    <x-page-head>
        <div class="tdc-head">
            <div>
                <a class="tdc-back" href="<?= url_to('tire-daily-check-list') ?>"><i class="fas fa-arrow-left-long"></i> Driver Daily Check</a>
                <h2 class="bsc-headline mb-0"><?= $editing ? 'Edit Daily Check' : 'New Daily Check' ?></h2>
                <p><?= $editing ? esc($form['check_number'] ?? '') : 'Select the vehicle, then record pressure, tread and damage for every position.' ?></p>
            </div>
            <?php if ($editing && ! empty($form['hash_id'])): ?>
                <a class="btn btn-light rounded-pill" href="<?= url_to('tire-daily-check-show', $form['hash_id']) ?>">Cancel</a>
            <?php endif; ?>
        </div>
    </x-page-head>

    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="tdc-error"><ul class="mb-0"><?php foreach ((array) $errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <?php if (! empty($grid['error'])): ?><div class="tdc-error"><?= esc($grid['error']) ?></div><?php endif; ?>

    <form method="post" action="<?= $actionUrl ?>" id="tdc-form">
        <?= csrf_field() ?>

        <section class="tdc-card">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="tdc-vehicle">Vehicle <span class="text-danger">*</span></label>
                    <select class="form-select" id="tdc-vehicle" name="vehicle_id" required>
                        <option value="">Choose a vehicle</option>
                        <?php foreach ($vehicles as $vehicle): ?>
                            <option value="<?= (int) $vehicle->id ?>" <?= (string) ($form['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number . ' / ' . ucfirst((string) $vehicle->vehicle_type) . ' / ' . trim(($vehicle->brand ?? '') . ' ' . ($vehicle->model ?? ''))) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="tdc-help">Supported: power units, long-base trucks and trailers.</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="tdc-trailer">Trailer (optional)</label>
                    <select class="form-select" id="tdc-trailer" name="trailer_id">
                        <option value="">No trailer</option>
                        <?php foreach ($trailers as $trailer): ?>
                            <option value="<?= (int) $trailer->id ?>" <?= (string) ($form['trailer_id'] ?? '') === (string) $trailer->id ? 'selected' : '' ?>><?= esc($trailer->plate_number) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="tdc-driver">Driver</label>
                    <select class="form-select" id="tdc-driver" name="driver_employee_id">
                        <option value="">Select driver</option>
                        <?php foreach ($drivers as $driver): $driverLabel = trim((string) (($driver->first_name ?? '') . ' ' . ($driver->last_name ?? ''))) ?: ($driver->employee_number ?? ('Employee #' . $driver->id)); ?>
                            <option value="<?= (int) $driver->id ?>" <?= (string) ($form['driver_employee_id'] ?? '') === (string) $driver->id ? 'selected' : '' ?>><?= esc($driverLabel) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="tdc-help" id="tdc-driver-hint">Auto-filled from the active vehicle assignment.</div>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="tdc-date">Check Date <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" id="tdc-date" name="check_date" value="<?= esc((string) ($form['check_date'] ?? date('Y-m-d'))) ?>" required autocomplete="off">
                </div>

                <div class="col-md-3">
                    <label class="form-label" for="tdc-odometer">Odometer (km)</label>
                    <input class="form-control" type="number" min="0" step="0.01" inputmode="decimal" id="tdc-odometer" name="odometer" value="<?= $form['odometer'] === null || $form['odometer'] === '' ? '' : esc((string) $form['odometer']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="tdc-location">Location</label>
                    <input class="form-control" type="text" id="tdc-location" name="location" value="<?= esc((string) ($form['location'] ?? '')) ?>" maxlength="150" placeholder="e.g. Addis Ababa Kality">
                </div>
                <div class="col-md-5">
                    <label class="form-label" for="tdc-remarks">Remarks</label>
                    <input class="form-control" type="text" id="tdc-remarks" name="remarks" value="<?= esc((string) ($form['remarks'] ?? '')) ?>" maxlength="2000" placeholder="Optional header note">
                </div>

                <div class="col-12">
                    <div class="tdc-override-box">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="override_duplicate" value="1" id="tdc-override-duplicate" <?= old('override_duplicate', ! empty($form['override_duplicate'])) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="tdc-override-duplicate">Override an existing submitted check for this vehicle and date</label>
                        </div>
                        <input class="form-control form-control-sm mt-2" type="text" name="override_reason" id="tdc-override-reason" maxlength="255" value="<?= esc((string) old('override_reason', $form['override_reason'] ?? '')) ?>" placeholder="Reason for the duplicate override (required when overriding)">
                        <div class="tdc-help">A vehicle may normally have only one submitted check per day. Overrides are recorded in the audit trail.</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="tdc-card">
            <div class="tdc-grid-head">
                <div>
                    <h3 class="h6 mb-0">Tire positions</h3>
                    <div class="tdc-help">Pressure and tread are required for positions that carry a tire. Empty positions need no measurement.</div>
                </div>
                <a class="btn btn-sm btn-light rounded-pill" href="#" id="tdc-reload-grid"><i class="fas fa-rotate me-1"></i>Reload grid</a>
            </div>
            <div id="tdc-grid-container">
                <?= view(\App\Modules\Tire\Constants\TireViews::TIRE_DAILY_CHECK_GRID_PARTIAL, ['grid' => $grid]) ?>
            </div>
        </section>

        <div class="tdc-footer">
            <div class="tdc-rollup">
                <div><small>Overall</small><span class="tdc-badge ok" id="tdc-overall-badge">OK</span></div>
                <div><small>Positions checked</small><strong id="tdc-checked-count">0</strong></div>
                <div><small>Flagged</small><strong id="tdc-flagged-count">0</strong></div>
                <div><small>Safety fails</small><strong id="tdc-fail-count">0</strong></div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-light rounded-pill px-3" type="submit" name="action" value="draft"><i class="fas fa-floppy-disk me-1"></i>Save Draft</button>
                <?php if ($canSubmit): ?>
                    <button class="btn btn-primary rounded-pill px-4" type="submit" name="action" value="submit" id="tdc-submit-button"><i class="fas fa-paper-plane me-1"></i>Submit</button>
                <?php endif; ?>
            </div>
        </div>
    </form>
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

    var state = window.TDC_INITIAL || {policy: {}, lines: [], asset_type: null, driver: null, vehicle: null};
    var policy = state.policy || {};
    var currentAssetType = state.asset_type || 'truck';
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

    function evaluate(line) {
        var min = currentAssetType === 'trailer'
            ? Number(policy.minimum_trailer_tread_depth || 1.6)
            : Number(policy.minimum_truck_tread_depth || 3.0);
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

    function rowHtml(line, index) {
        var id = Number(line.position_id);
        var missing = !!line.is_missing;
        var hasTire = !!line.tire_id;
        var status = line.flag_status || 'OK';
        var rowClass = status === 'SAFETY_FAIL' ? 'has-fail' : (status === 'WARNING' ? 'has-warning' : ((!hasTire && !missing) ? 'is-empty' : ''));
        var serial = hasTire ? (line.serial_no || '-') : 'EMPTY';
        var check = function (field, label) {
            return '<td><div class="form-check"><input class="form-check-input tdc-damage" type="checkbox" value="1" name="lines[' + id + '][' + field + ']" id="tdc-' + id + '-' + field + '" ' + (line[field] ? 'checked' : '') + '></div></td>';
        };
        var axle = line.axle_number === null || line.axle_number === undefined ? 'Spare / other' : ('Axle ' + line.axle_number);
        var group = '';
        if (index === 0 || String(line.axle_number) !== String(state.lines[index - 1] ? state.lines[index - 1].axle_number : '__none__')) {
            group = '<tr class="tdc-axle-group"><td colspan="14" style="background:#f4f6fa;font-weight:700;font-size:.72rem;letter-spacing:.05em;text-transform:uppercase;color:#667085">' + escapeHtml(axle) + '</td></tr>';
        }
        return group +
            '<tr data-position-id="' + id + '" data-tire-id="' + (line.tire_id || '') + '" data-code="' + escapeHtml(line.position_code) + '" class="' + rowClass + '">' +
            '<td class="tdc-pos">' + escapeHtml(line.position_code) + '</td>' +
            '<td>' + escapeHtml(line.axle_type ? line.axle_type.charAt(0).toUpperCase() + line.axle_type.slice(1) : '') + '</td>' +
            '<td>' + escapeHtml(line.side ? line.side.charAt(0).toUpperCase() + line.side.slice(1) : '-') + '</td>' +
            '<td><span class="tdc-serial ' + (hasTire ? '' : 'is-empty') + '">' + escapeHtml(serial) + '</span></td>' +
            '<td><input type="number" min="0" step="0.01" inputmode="decimal" class="tdc-input" name="lines[' + id + '][pressure_bar]" value="' + escapeHtml(inputValue(line.pressure_bar)) + '"></td>' +
            '<td><input type="number" min="0" step="0.01" inputmode="decimal" class="tdc-input" name="lines[' + id + '][tread_depth_mm]" value="' + escapeHtml(inputValue(line.tread_depth_mm)) + '"></td>' +
            check('crack_flag') + check('wire_exposed_flag') + check('puncture_flag') + check('bulge_flag') + check('uneven_wear_flag') +
            '<td class="missing-cell"><div class="form-check"><input class="form-check-input tdc-missing" type="checkbox" value="1" name="lines[' + id + '][is_missing]" id="tdc-' + id + '-missing" ' + (missing ? 'checked' : '') + '></div></td>' +
            '<td class="tdc-flag"><span class="tdc-flag-badge ' + escapeHtml(status) + '" data-flag-badge>' + escapeHtml(status.replace(/_/g, ' ')) + '</span><span class="tdc-flag-reason" data-flag-reason>' + escapeHtml(line.flag_reason || '') + '</span></td>' +
            '<td><input type="text" class="tdc-remark tdc-input" name="lines[' + id + '][remarks]" value="' + escapeHtml(line.remarks || '') + '" maxlength="255"></td>' +
            '</tr>';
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

    function recalcRow(row) {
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
        var checked = 0, flagged = 0, fails = 0;
        gridContainer.querySelectorAll('#tdc-grid tbody tr[data-position-id]').forEach(function (row) {
            var status = recalcRow(row);
            var tire = row.dataset.tireId;
            var missing = row.querySelector('.tdc-missing')?.checked;
            if (tire || missing) checked++;
            if (status !== 'OK') flagged++;
            if (status === 'SAFETY_FAIL') fails++;
        });
        var overall = fails > 0 ? 'SAFETY_FAIL' : (flagged > 0 ? 'WARNING' : 'OK');
        var badge = document.getElementById('tdc-overall-badge');
        if (badge) {
            badge.className = 'tdc-badge ' + (overall === 'SAFETY_FAIL' ? 'fail' : (overall === 'WARNING' ? 'warning' : 'ok'));
            badge.textContent = overall.replace(/_/g, ' ');
        }
        var set = function (id, value) { var el = document.getElementById(id); if (el) el.textContent = String(value); };
        set('tdc-checked-count', checked);
        set('tdc-flagged-count', flagged);
        set('tdc-fail-count', fails);
    }

    function renderGrid(data) {
        if (data.error) {
            gridContainer.innerHTML = '<div class="tdc-error">' + escapeHtml(data.error) + '</div>';
            return;
        }
        state = data;
        currentAssetType = data.asset_type || 'truck';
        policy = data.policy || policy;
        var lines = data.lines || [];
        if (!lines.length) {
            gridContainer.innerHTML = '<div class="tdc-empty px-3 py-5 text-center text-muted"><strong>No active positions for this vehicle type.</strong></div>';
            return;
        }
        var html = '<div class="tdc-grid-scroll"><table class="tdc-grid" id="tdc-grid"><thead><tr>' +
            '<th>Position</th><th>Axle</th><th>Side</th><th>Serial</th><th>Pressure (bar)</th><th>Tread (mm)</th>' +
            '<th>Crack</th><th>Wire</th><th>Punct.</th><th>Bulge</th><th>Uneven</th><th>Missing</th><th>Flag</th><th>Remarks</th>' +
            '</tr></thead><tbody>';
        lines.forEach(function (line, index) { html += rowHtml(line, index); });
        html += '</tbody></table></div>' +
            '<div class="tdc-grid-legend"><span><strong>Policy used:</strong> ' + escapeHtml(policy.standard_tire_pressure || '8.50') + ' bar standard, ' + escapeHtml(policy.low_pressure_value || '7.65') + ' bar low pressure</span>' +
            '<span>Minimum tread: ' + escapeHtml(policy.minimum_truck_tread_depth || '3.00') + ' mm truck / ' + escapeHtml(policy.minimum_trailer_tread_depth || '1.60') + ' mm trailer</span></div>';
        gridContainer.innerHTML = html;
        recalcSummary();
    }

    function setDriver(driver) {
        if (!driverSelect || !driver) return;
        var id = String(driver.employee_id || '');
        if (!id) return;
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
            state = {policy: policy, lines: [], asset_type: null};
            gridContainer.innerHTML = '<div class="tdc-empty px-3 py-5 text-center text-muted"><i class="fas fa-truck-moving fa-2x mb-2 d-block"></i><strong>Select a vehicle to load its tire positions.</strong></div>';
            recalcSummary();
            return;
        }
        gridContainer.innerHTML = '<div class="tdc-empty px-3 py-5 text-center text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Loading tire positions...</div>';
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
            gridContainer.innerHTML = '<div class="tdc-error">' + escapeHtml(error.message || 'The grid could not be loaded.') + '</div>';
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
    document.getElementById('tdc-reload-grid')?.addEventListener('click', function (event) {
        event.preventDefault();
        loadGrid(vehicleSelect ? vehicleSelect.value : '', true);
    });

    gridContainer.addEventListener('input', function (event) {
        if (event.target.closest('#tdc-grid')) recalcSummary();
    });
    gridContainer.addEventListener('change', function (event) {
        if (event.target.closest('#tdc-grid')) recalcSummary();
    });
    gridContainer.addEventListener('click', function (event) {
        if (event.target.closest('.tdc-missing')) recalcSummary();
    });

    form?.addEventListener('submit', function (event) {
        var actionButton = event.submitter;
        if (actionButton && actionButton.value === 'submit') {
            var fails = Number(document.getElementById('tdc-fail-count')?.textContent || 0);
            if (fails > 0 && !window.confirm(fails + ' safety failure(s) will be recorded. Submit this check?')) {
                event.preventDefault();
                return;
            }
        }
        // Client flag_status is never posted; the server recomputes every line.
    });

    if (window.flatpickr) {
        var dateInput = document.getElementById('tdc-date');
        if (dateInput) flatpickr(dateInput, {dateFormat: 'Y-m-d', maxDate: 'today', allowInput: true, disableMobile: true});
    }
    if (window.TomSelect) {
        [vehicleSelect, document.getElementById('tdc-trailer'), driverSelect].forEach(function (select) {
            if (select && !select.tomselect) new TomSelect(select, {create: false, allowEmptyOption: true, maxOptions: 500});
        });
    }

    recalcSummary();
})();
</script>
<?php $this->endSection() ?>
