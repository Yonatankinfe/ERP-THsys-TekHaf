<script>
(() => {
    const root = document.querySelector('.ti-page[data-preview-url]');
    const form = document.getElementById('inspection-form');
    if (!root || !form) return;

    const fields = ['pressure_bar', 'tread_depth_mm', 'odometer', 'inspection_date', 'tread_measured_at', 'inspector_finding'];
    const defectNames = ['crack_flag', 'wire_exposed_flag', 'bulge_flag', 'sidewall_damage_flag', 'puncture_flag', 'cut_flag', 'uneven_wear_flag'];
    const badge = document.getElementById('verdict-badge');
    const panelBadge = document.getElementById('verdict-badge-panel');
    const reasonEl = document.getElementById('verdict-reason');
    const severityEl = document.getElementById('verdict-severity');
    const severityLabel = document.getElementById('verdict-severity-label');
    const overrideWrap = document.getElementById('override-wrap');
    const overrideReason = document.getElementById('override_reason');
    const negligenceWrap = document.getElementById('negligence-wrap');
    const negligenceSelect = document.getElementById('driver_negligence_flag');
    const negligenceNote = document.getElementById('negligence_note');
    const findingSelect = document.getElementById('inspector_finding');
    const submitButton = document.getElementById('submit-finding');
    const confirmButton = document.getElementById('confirm-submit-inspection');
    const modalElement = document.getElementById('submit-inspection-modal');
    const modal = modalElement && window.bootstrap?.Modal ? bootstrap.Modal.getOrCreateInstance(modalElement) : null;
    const defectCount = document.getElementById('defect-count');
    const photoInput = document.getElementById('photos');
    const fileList = document.getElementById('ti-file-list');
    const dropZone = document.getElementById('ti-drop');
    let timer;
    let currentVerdict = null;

    const severityFor = (verdict) => {
        if (verdict.safety_fail) return {tone: 'is-danger', meter: 'danger', level: 4, label: 'Critical'};
        switch (String(verdict.system_recommendation || '').toUpperCase()) {
            case 'SAFE_TO_RUN': return {tone: 'is-safe', meter: 'safe', level: 1, label: 'Low'};
            case 'MONITOR': return {tone: 'is-monitor', meter: 'monitor', level: 2, label: 'Medium'};
            case 'REPAIR': return {tone: 'is-repair', meter: 'repair', level: 3, label: 'High'};
            case 'REPLACE': return {tone: 'is-replace', meter: 'replace', level: 4, label: 'Critical'};
            case 'ROTATE_TO_TRAILER': return {tone: 'is-info', meter: 'monitor', level: 2, label: 'Medium'};
            default: return {tone: 'is-pending', meter: 'safe', level: 0, label: 'Waiting for data'};
        }
    };

    const setVerdict = (verdict) => {
        const label = String(verdict.system_recommendation || 'Preview pending').replaceAll('_', ' ');
        const meta = severityFor(verdict);
        [badge, panelBadge].forEach((element) => {
            if (!element) return;
            element.textContent = label;
            element.className = 'ti-verdict-pill ' + meta.tone;
        });
        if (reasonEl) reasonEl.textContent = verdict.recommendation_reason || 'Enter measurements and defects to preview the policy verdict.';
        if (severityLabel) severityLabel.textContent = meta.label;
        if (severityEl) {
            severityEl.dataset.tone = meta.meter;
            severityEl.querySelectorAll('span').forEach((segment, index) => {
                segment.classList.toggle('is-on', index < meta.level);
            });
        }
    };

    const update = async () => {
        const params = new URLSearchParams({hash: root.dataset.inspectionHash, asset_type: <?= json_encode((string) $inspection->asset_type) ?>});
        fields.forEach((name) => { const field = document.getElementById(name); if (field && field.value !== '') params.set(name, field.value); });
        defectNames.forEach((name) => { const field = form.querySelector(`[name="${name}"]`); params.set(name, field?.checked ? '1' : '0'); });
        try {
            const response = await fetch(root.dataset.previewUrl + '?' + params.toString(), {headers: {'Accept': 'application/json'}});
            const result = await response.json();
            if (!result.success || !result.verdict) {
                currentVerdict = null;
                setVerdict({safety_fail: false, system_recommendation: 'PREVIEW UNAVAILABLE', recommendation_reason: 'The verdict preview is unavailable right now. You can still save or submit the inspection.', severity: 'LOW'});
                return;
            }
            const verdict = result.verdict;
            currentVerdict = verdict;
            setVerdict(verdict);
            const finding = findingSelect.value;
            const expected = verdict.system_recommendation === 'SAFE_TO_RUN' ? ['SAFE_TO_RUN', 'NO_FAULT_FOUND']
                : verdict.system_recommendation === 'MONITOR' ? ['MONITOR']
                : verdict.system_recommendation === 'REPAIR' ? ['REPAIR_REQUIRED']
                : ['ROTATE_TO_TRAILER', 'REPLACE'].includes(verdict.system_recommendation) ? ['REPLACEMENT_REQUIRED'] : [];
            const needsOverride = finding !== '' && !expected.includes(finding);
            overrideWrap.hidden = !needsOverride;
            overrideReason.required = needsOverride;
            negligenceWrap.hidden = !verdict.driver_negligence_candidate;
            negligenceSelect.required = !!verdict.driver_negligence_candidate;
            negligenceNote.required = !!verdict.driver_negligence_candidate && negligenceSelect.value === '1';
            if (verdict.driver_negligence_candidate) {
                document.getElementById('negligence-message').textContent = `Pressure is ${Number(verdict.pressure_deviation_percent || 0).toFixed(1)}% below standard. Per 12.10 this can increase fuel consumption by about 2%. Confirm whether driver negligence applies.`;
            }
        } catch (_) {
            currentVerdict = null;
            setVerdict({safety_fail: false, system_recommendation: 'PREVIEW UNAVAILABLE', recommendation_reason: 'The verdict preview could not be reached. You can still save or submit the inspection.', severity: 'LOW'});
        }
    };

    const syncDefects = () => {
        let count = 0;
        form.querySelectorAll('.defect-input').forEach((input) => {
            const tile = input.closest('.ti-defect');
            if (tile) tile.classList.toggle('is-checked', input.checked);
            if (input.checked) count++;
        });
        if (defectCount) {
            defectCount.textContent = count === 0 ? 'No defects selected' : `${count} defect${count === 1 ? '' : 's'} selected`;
            defectCount.classList.toggle('is-active', count > 0);
        }
    };

    const formatSize = (bytes) => bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB';
    const renderFiles = () => {
        if (!fileList || !photoInput) return;
        fileList.innerHTML = '';
        Array.from(photoInput.files || []).forEach((file) => {
            const chip = document.createElement('span');
            chip.className = 'ti-file-chip';
            chip.innerHTML = '<i class="fas fa-image" aria-hidden="true"></i><span></span><small></small>';
            chip.querySelector('span').textContent = file.name;
            chip.querySelector('small').textContent = formatSize(file.size);
            fileList.appendChild(chip);
        });
    };

    photoInput?.addEventListener('change', renderFiles);
    if (dropZone && photoInput) {
        ['dragenter', 'dragover'].forEach((eventName) => dropZone.addEventListener(eventName, (event) => {
            event.preventDefault();
            dropZone.classList.add('is-dragging');
        }));
        ['dragleave', 'drop'].forEach((eventName) => dropZone.addEventListener(eventName, (event) => {
            event.preventDefault();
            dropZone.classList.remove('is-dragging');
        }));
        dropZone.addEventListener('drop', (event) => {
            if (!event.dataTransfer?.files?.length) return;
            photoInput.files = event.dataTransfer.files;
            renderFiles();
        });
    }

    form.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(update, 250); });
    form.addEventListener('change', () => { clearTimeout(timer); timer = setTimeout(update, 60); });
    form.querySelectorAll('.defect-input').forEach((input) => input.addEventListener('change', syncDefects));
    negligenceSelect?.addEventListener('change', () => { negligenceNote.required = negligenceSelect.required && negligenceSelect.value === '1'; });

    submitButton?.addEventListener('click', (event) => {
        // Without Bootstrap's modal script, let the real submit button post
        // directly to the submit endpoint instead of leaving it inert.
        if (!modal) return;
        event.preventDefault();
        if (!form.reportValidity()) return;
        const pressure = document.getElementById('pressure_bar').value;
        const tread = document.getElementById('tread_depth_mm').value;
        document.getElementById('submit-summary-pressure').textContent = pressure ? `${pressure} bar` : 'Unknown';
        document.getElementById('submit-summary-tread').textContent = tread ? `${tread} mm` : 'Unknown';
        document.getElementById('submit-summary-finding').textContent = findingSelect.selectedOptions[0]?.textContent?.trim() || 'Unknown';
        document.getElementById('submit-summary-verdict').textContent = currentVerdict?.system_recommendation
            ? `${String(currentVerdict.system_recommendation).replaceAll('_', ' ')} · ${currentVerdict.recommendation_reason || ''}`
            : 'Preview unavailable; the server will calculate the verdict on submit.';
        modal.show();
    });

    confirmButton?.addEventListener('click', () => {
        confirmButton.disabled = true;
        confirmButton.querySelector('.spinner-border')?.classList.remove('d-none');
        submitButton.disabled = true;
        submitButton.classList.add('is-loading');
        form.action = root.dataset.submitUrl;
        form.method = 'post';
        HTMLFormElement.prototype.submit.call(form);
    });

    syncDefects();
    renderFiles();
    update();
})();
</script>
