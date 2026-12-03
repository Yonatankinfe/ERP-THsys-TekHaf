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
            if (!form.querySelector('input[name="reported_symptoms[]"]:checked')) return 'Select at least one symptom.';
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
