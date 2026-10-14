/* ═════════════════════════════════════════════════════════════════════
   TEKHAF BSC — Employee Assignment & WBS Task Modals (htmx, zero reload)
   Interactive modal CRUD for Work Breakdown Structure performance tasks.
   ═════════════════════════════════════════════════════════════════════ */
(function () {
    'use strict';

    /* ── Global Spinner Indicator (created on demand) ─────────────── */
    if (!document.getElementById('eaSpinner')) {
        var sp = document.createElement('div');
        sp.id = 'eaSpinner';
        sp.className = 'htmx-indicator ea-spinner';
        sp.innerHTML = '<div class="ea-spinner-card"><i class="fas fa-circle-notch fa-spin"></i><span>Saving WBS task…</span></div>';
        document.body.appendChild(sp);
    }

    /* ── Modals Container Guarantee ────────────────────────────────── */
    if (!document.getElementById('modals-container')) {
        var mc = document.createElement('div');
        mc.id = 'modals-container';
        document.body.appendChild(mc);
    }

    /* ── Toast Notifications ───────────────────────────────────────── */
    window.eaToast = function (message, kind) {
        var wrap = document.getElementById('eaToastWrap');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.id = 'eaToastWrap';
            wrap.className = 'ea-toast-wrap';
            document.body.appendChild(wrap);
        }
        var t = document.createElement('div');
        t.className = 'ea-toast' + (kind === 'error' ? ' is-error' : ' is-success');
        var i = document.createElement('i');
        i.className = 'fas ' + (kind === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check');
        var s = document.createElement('span');
        s.textContent = message || 'Saved successfully';
        t.appendChild(i);
        t.appendChild(s);
        wrap.appendChild(t);
        setTimeout(function () { t.classList.add('is-leaving'); }, 3000);
        setTimeout(function () { t.remove(); }, 3500);
    };

    /* ── Modal Show / Clean-up ─────────────────────────────────────── */
    window.eaOpenModal = function (el) {
        if (!el) { return; }
        el.addEventListener('hidden.bs.modal', function () {
            if (window.bootstrap && window.bootstrap.Modal) {
                var api = window.bootstrap.Modal.getInstance(el);
                if (api) { api.dispose(); }
            }
            el.remove();
        });
        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(el).show();
        } else {
            el.classList.add('show');
            el.style.display = 'block';
        }
        setTimeout(function () {
            var f = el.querySelector('input[name="wbs_code"], input[name$="[wbs_code]"]') || el.querySelector('textarea') || el.querySelector('input[type="text"]');
            if (f) { f.focus(); }
        }, 250);
    };

    window.eaCloseModal = function () {
        var openModals = document.querySelectorAll('.ea-modal.show, #eaTaskModal, #eaTaskEditModal, #eaTaskDeleteModal');
        openModals.forEach(function (m) {
            if (window.bootstrap && window.bootstrap.Modal) {
                var inst = window.bootstrap.Modal.getInstance(m);
                if (inst) { inst.hide(); }
            } else {
                m.classList.remove('show');
                m.style.display = 'none';
                m.remove();
            }
        });
    };

    /* ── Live Variance Calculator ──────────────────────────────────── */
    window.eaInitVarianceCalc = function (modalEl) {
        if (!modalEl) { return; }
        var rows = modalEl.querySelectorAll('[data-ea-task-row]');
        if (!rows.length) { rows = [modalEl]; }

        rows.forEach(function (row) {
            var targetInput = row.querySelector('[data-ea-target], #ea_target_pct');
            var actualInput = row.querySelector('[data-ea-actual], #ea_actual_pct');
            var hiddenVar = row.querySelector('[data-ea-variance], #ea_variance_pct');
            var displayPill = row.querySelector('[data-ea-variance-display], #ea_var_display');
            if (!targetInput || !actualInput || targetInput.dataset.eaVarianceReady) { return; }

            function recalc() {
                var target = parseFloat(targetInput.value) || 0;
                var actual = parseFloat(actualInput.value) || 0;
                var rounded = Math.round((actual - target) * 100) / 100;
                var text = (rounded > 0 ? '+' : '') + rounded + '%';
                if (hiddenVar) { hiddenVar.value = rounded; }
                if (displayPill) {
                    displayPill.textContent = text;
                    displayPill.classList.toggle('pos', rounded >= 0);
                    displayPill.classList.toggle('neg', rounded < 0);
                }
            }

            targetInput.dataset.eaVarianceReady = '1';
            targetInput.addEventListener('input', recalc);
            actualInput.addEventListener('input', recalc);
            recalc();
        });
    };

    window.eaInitTaskRows = function (modalEl) {
        if (!modalEl) { return; }
        var rows = modalEl.querySelector('[data-ea-rows]');
        var template = modalEl.querySelector('template[data-ea-row-template]');
        if (!rows || !template) { return; }

        function sync() {
            var taskRows = rows.querySelectorAll('[data-ea-task-row]');
            taskRows.forEach(function (row, index) {
                var badge = row.querySelector('[data-ea-row-num]');
                var title = row.querySelector('[data-ea-row-title]');
                if (badge) { badge.textContent = String(index + 1); }
                if (title) { title.textContent = 'WBS task ' + (index + 1); }
                row.querySelectorAll('[name]').forEach(function (input) {
                    input.name = input.name.replace(/^tasks\[\d+\]/, 'tasks[' + index + ']');
                });
                var remove = row.querySelector('[data-ea-row-remove]');
                if (remove) { remove.classList.toggle('d-none', taskRows.length < 2); }
            });

            var count = taskRows.length;
            var hint = modalEl.querySelector('[data-ea-count]');
            var saveLabel = modalEl.querySelector('[data-ea-save] span');
            if (hint) { hint.textContent = count + (count === 1 ? ' task ready' : ' tasks ready'); }
            if (saveLabel) { saveLabel.textContent = 'Save ' + count + (count === 1 ? ' task' : ' tasks'); }
        }

        function addRow() {
            rows.appendChild(template.content.cloneNode(true));
            sync();
            window.eaInitVarianceCalc && window.eaInitVarianceCalc(modalEl);
            window.eaInitEmpSelect && window.eaInitEmpSelect(modalEl);
            var last = rows.lastElementChild;
            var code = last && last.querySelector('input[name$="[wbs_code]"]');
            if (code) { code.focus(); }
        }

        if (!modalEl.dataset.eaRowsReady) {
            modalEl.dataset.eaRowsReady = '1';
            modalEl.addEventListener('click', function (event) {
                if (event.target.closest('[data-ea-add-row]')) {
                    addRow();
                    return;
                }
                var remove = event.target.closest('[data-ea-row-remove]');
                if (remove) {
                    remove.closest('[data-ea-task-row]').remove();
                    if (!rows.querySelector('[data-ea-task-row]')) { addRow(); }
                    else { sync(); }
                }
            });
            modalEl.addEventListener('input', function (event) {
                if (!event.target.matches('input[name$="[wbs_code]"]')) { return; }
                var row = event.target.closest('[data-ea-task-row]');
                var title = row && row.querySelector('[data-ea-row-title]');
                if (title) { title.textContent = event.target.value.trim() || 'WBS task'; }
            });
        }

        if (!rows.querySelector('[data-ea-task-row]')) { addRow(); }
        else { sync(); }
    };

    /* ── Hook called by controller script after mutation ──────────── */
    window.eaAfterSave = function (message, totalTasks, totalStaffWeight) {
        window.eaCloseModal();
        window.eaToast(message || 'WBS task saved successfully.', 'success');

        // Dynamically update counter widgets on assignment page if present
        if (typeof totalTasks !== 'undefined') {
            var statTasksEl = document.getElementById('statTasks');
            if (statTasksEl) { statTasksEl.textContent = String(totalTasks); }
            var dockTasksEl = document.getElementById('dockTasks');
            if (dockTasksEl) { dockTasksEl.textContent = String(totalTasks); }
        }
        if (typeof totalStaffWeight !== 'undefined') {
            var statWeightEl = document.getElementById('statWeight');
            if (statWeightEl) {
                var w = Math.round(totalStaffWeight * 100) / 100;
                statWeightEl.textContent = w + '%';
            }
        }

        // Re-run client side filters if active
        if (typeof window.eaApplyFilters === 'function') {
            window.eaApplyFilters();
        }
    };

    /* ── CSRF Token Injection for HTMX ─────────────────────────────── */
    document.addEventListener('htmx:configRequest', function (evt) {
        var csrfName   = window.EA_CSRF_NAME || 'csrf_test_name';
        var csrfCookie = window.EA_CSRF_COOKIE || 'csrf_cookie_name';
        var token = '';

        var m = document.cookie.match(new RegExp('(?:^|; )' + csrfCookie.replace(/[-.\/]/g, '\\$&') + '=([^;]*)'));
        if (m) {
            token = decodeURIComponent(m[1]);
        }
        if (!token) {
            var hidden = document.querySelector('input[name="' + csrfName + '"]');
            if (hidden) { token = hidden.value; }
        }
        if (token) {
            evt.detail.headers['X-CSRF-TOKEN'] = token;
            if (evt.detail.parameters) {
                evt.detail.parameters[csrfName] = token;
            }
        }
    });

    /* ── Client Search & Filter for WBS Task Cards ─────────────────── */
    window.eaApplyFilters = function () {
        var searchInput = document.getElementById('eaSearch');
        var filterEmp   = document.getElementById('eaFilterEmp');
        var filterStat  = document.getElementById('eaFilterStatus');
        var filterLevel = document.getElementById('eaFilterLevel');

        var q      = ((searchInput && searchInput.value) || '').toLowerCase().trim();
        var empVal = ((filterEmp && filterEmp.value) || '').trim();
        var statVal = ((filterStat && filterStat.value) || '').trim();
        var lvlVal  = ((filterLevel && filterLevel.value) || '').trim();

        document.querySelectorAll('.eat-card').forEach(function (card) {
            var text = card.textContent.toLowerCase();
            var okText = !q || text.indexOf(q) !== -1;
            var okStat = !statVal || card.getAttribute('data-status') === statVal;
            var okLvl  = !lvlVal || card.getAttribute('data-level') === lvlVal;
            var okEmp  = !empVal || card.getAttribute('data-emp-id') === empVal;

            card.classList.toggle('d-none', !(okText && okStat && okLvl && okEmp));
        });
    };

    document.addEventListener('input', function (e) {
        if (e.target && e.target.id === 'eaSearch') {
            window.eaApplyFilters();
        }
    });

    document.addEventListener('change', function (e) {
        if (e.target && (e.target.id === 'eaFilterEmp' || e.target.id === 'eaFilterStatus' || e.target.id === 'eaFilterLevel')) {
            window.eaApplyFilters();
        }
    });

})();
