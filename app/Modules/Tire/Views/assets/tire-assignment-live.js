/*
 * Live (pre-submit) validation for the tire assignment forms.
 * Calls the same server rules as the real save (TireAssignmentService::previewAssignment)
 * and shows blocking errors, warnings and the "confirm axle mismatch" checkbox.
 * The server stays the source of truth: nothing here gates the submit button.
 */
(function () {
    'use strict';

    if (!window.tireAssignmentToastBound) {
        window.tireAssignmentToastBound = true;
        document.body.addEventListener('htmx:beforeSwap', (event) => {
            const target = event.detail?.target;
            const xhr = event.detail?.xhr;
            if (target?.id !== 'modal-response' || Number(xhr?.status || 0) < 400) return;

            const response = new DOMParser().parseFromString(xhr.responseText || '', 'text/html');
            const message = (response.querySelector('.alert')?.textContent || response.body.textContent || '')
                .replace(/\s+/g, ' ')
                .trim();
            const toast = document.getElementById('successToast');
            const toastMessage = document.getElementById('toastMessage');
            if (!message || !toast || !toastMessage || !window.bootstrap?.Toast) return;

            toastMessage.textContent = message;
            toast.classList.remove('bg-success');
            toast.classList.add('bg-danger');
            window.bootstrap.Toast.getOrCreateInstance(toast).show();
        });
    }

    if (window.tireLiveValidate) return;

    window.tireLiveValidate = function (cfg) {
        const form = cfg.form;
        const box = cfg.feedback;
        const ackWrap = cfg.ackWrap;
        if (!form || !box || !cfg.url) return { refresh() {} };

        const labels = Object.assign({ ready: 'All checks passed.', axle: 'Same axle', checking: 'Checking…' }, cfg.labels || {});
        // names: optional {tire_id, vehicle_id, position_id, ...} remap when the host form uses other field names.
        const names = Object.assign({ tire_id: 'tire_id', vehicle_id: 'vehicle_id', position_id: 'position_id', installed_date: 'installed_date', installed_odometer: 'installed_odometer', axle_mismatch_ack: 'axle_mismatch_ack', long_storage_approved: 'long_storage_approved' }, cfg.names || {});
        const field = (name) => form.elements[names[name] || name];
        const value = (name) => {
            const el = field(name);
            if (!el) return '';
            if (el.type === 'checkbox') return el.checked ? el.value : '';
            return (el.value || '').trim();
        };

        let timer = null;
        let controller = null;

        const line = (kind, icon, text) => {
            const row = document.createElement('div');
            row.className = 'ta-live-item is-' + kind;
            const i = document.createElement('i');
            i.className = 'fas ' + icon;
            i.setAttribute('aria-hidden', 'true');
            const span = document.createElement('span');
            span.textContent = text;
            row.append(i, span);
            return row;
        };

        const render = (data) => {
            box.replaceChildren();
            const rows = [];
            (data.errors || []).forEach((m) => rows.push(line('error', 'fa-circle-xmark', m)));
            (data.warnings || []).forEach((m) => rows.push(line('warning', 'fa-triangle-exclamation', m)));
            if (data.ready && !(data.errors || []).length) {
                let ok = labels.ready;
                if (data.axle && (data.neighbours || []).length) ok += ' ' + labels.axle + ' ' + data.axle + ': ' + data.neighbours.join(', ') + '.';
                rows.unshift(line('ok', 'fa-circle-check', ok));
            }
            box.hidden = rows.length === 0;
            rows.forEach((r) => box.append(r));
            if (ackWrap) {
                const show = Boolean(data.requires_ack) || (ackWrap.dataset.keep === '1');
                ackWrap.classList.toggle('d-none', !show);
                if (show) ackWrap.dataset.keep = '1';
            }
        };

        const query = () => {
            const params = new URLSearchParams();
            ['tire_id', 'vehicle_id', 'position_id', 'installed_date', 'installed_odometer', 'axle_mismatch_ack', 'long_storage_approved'].forEach((name) => {
                const v = value(name);
                if (v !== '') params.set(name, v);
            });
            if (cfg.fixedTireId) params.set('tire_id', String(cfg.fixedTireId));
            if (cfg.reassignHash) params.set('reassign_hash', cfg.reassignHash);
            return params;
        };

        const run = async () => {
            if (cfg.gate && !cfg.gate()) {
                box.replaceChildren();
                box.hidden = true;
                return;
            }
            const params = query();
            if (!params.get('tire_id') || !params.get('position_id')) {
                box.replaceChildren();
                box.hidden = true;
                return;
            }
            if (controller) controller.abort();
            controller = new AbortController();
            try {
                const response = await fetch(cfg.url + '?' + params.toString(), { headers: { Accept: 'application/json' }, signal: controller.signal });
                if (!response.ok) return;
                render(await response.json());
            } catch (error) {
                if (error.name !== 'AbortError') console.warn('Live tire validation unavailable.', error);
            }
        };

        const refresh = () => {
            window.clearTimeout(timer);
            timer = window.setTimeout(run, 250);
        };

        ['tire_id', 'vehicle_id', 'position_id', 'installed_date', 'installed_odometer', 'axle_mismatch_ack', 'long_storage_approved'].forEach((name) => {
            const el = field(name);
            if (el) {
                el.addEventListener('change', refresh);
                if (name === 'installed_odometer') el.addEventListener('input', refresh);
            }
        });

        // Prefill the odometer from the chosen vehicle until the user types their own value.
        const vehicle = field('vehicle_id');
        const odometer = field('installed_odometer');
        if (vehicle && odometer) {
            odometer.addEventListener('input', () => { odometer.dataset.userEdited = '1'; });
            vehicle.addEventListener('change', () => {
                const km = vehicle.selectedOptions[0]?.dataset.odometer || '';
                if (km !== '' && (odometer.value === '' || odometer.dataset.userEdited !== '1')) {
                    odometer.value = km;
                    odometer.dataset.userEdited = '';
                }
            });
        }

        // A 422 from the real save can also ask for confirmation (server-side check).
        const onSwap = (event) => {
            if (!form.isConnected) {
                document.body.removeEventListener('htmx:afterSwap', onSwap);
                return;
            }
            if (event.detail?.target?.id === 'modal-response' && event.detail.target.querySelector('[data-requires-ack]') && ackWrap) {
                ackWrap.classList.remove('d-none');
                ackWrap.dataset.keep = '1';
            }
        };
        document.body.addEventListener('htmx:afterSwap', onSwap);

        refresh();

        return { refresh };
    };
})();
