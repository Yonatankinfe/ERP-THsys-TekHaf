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
