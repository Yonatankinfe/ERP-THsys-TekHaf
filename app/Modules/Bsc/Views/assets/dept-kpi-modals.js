/* ═════════════════════════════════════════════════════════════════════
   TEKHAF BSC — Department KPI measurement modals (htmx, zero refresh)
   Loaded once on the department KPI board. Every handler is delegated,
   so nothing needs re-binding after htmx swaps content.
   ═════════════════════════════════════════════════════════════════════ */
(function () {
    'use strict';

    /* ── global spinner (htmx-indicator) — created on demand ────────── */
    if (!document.getElementById('dkSpinner')) {
        var sp = document.createElement('div');
        sp.id = 'dkSpinner';
        sp.className = 'htmx-indicator dk-spinner';
        sp.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i><span>Working…</span>';
        document.body.appendChild(sp);
    }

    /* ── toast ──────────────────────────────────────────────────────── */
    window.dkToast = function (message, kind) {
        var wrap = document.getElementById('dkToastWrap');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.id = 'dkToastWrap';
            document.body.appendChild(wrap);
        }
        var t = document.createElement('div');
        t.className = 'dk-toast' + (kind === 'error' ? ' is-error' : '');
        var i = document.createElement('i');
        i.className = 'fas ' + (kind === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check');
        var s = document.createElement('span');
        s.textContent = message || 'Saved';
        t.appendChild(i);
        t.appendChild(s);
        wrap.appendChild(t);
        setTimeout(function () { t.classList.add('is-leaving'); }, 2800);
        setTimeout(function () { t.remove(); }, 3300);
    };

    /* ── open/close modals (Bootstrap 5) ────────────────────────────── */
    window.dkOpenModal = function (el) {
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
            var f = el.querySelector('.dkm-row input[type="text"]');
            if (f) { f.focus(); }
        }, 300);
    };

    window.dkCloseModal = function () {
        var el = document.querySelector('#modals-container .modal.show, .modal.dkm-modal.show');
        if (!el) {
            if (typeof window.closeModal === 'function') { window.closeModal(); }
            return;
        }
        if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(el).hide();
        } else {
            el.remove();
        }
    };

    /* ── called by the server after a successful save ───────────────── */
    window.dkAfterSave = function (message) {
        window.dkToast && window.dkToast(message || 'Saved', 'success');
        window.dkCloseModal && window.dkCloseModal();
    };

    /* ── repeatable-row engine (create modal) ───────────────────────── */
    var Rows = {
        add: function (modal) {
            var wrap = modal.querySelector('[data-dk-rows]');
            var tpl = modal.querySelector('template[data-dk-row-template]');
            if (!wrap || !tpl) { return; }
            wrap.appendChild(tpl.content.cloneNode(true));
            this.sync(modal);
            var last = wrap.lastElementChild;
            var nameInput = last && last.querySelector('input[name$="[name]"]');
            if (nameInput) { nameInput.focus(); }
        },

        remove: function (row) {
            if (!row) { return; }
            var modal = row.closest('.modal');
            row.remove();
            if (!modal) { return; }
            if (!modal.querySelector('[data-dk-rows] [data-dk-row]')) {
                this.add(modal);
            } else {
                this.sync(modal);
            }
        },

        sync: function (modal) {
            var rows = modal.querySelectorAll('[data-dk-rows] [data-dk-row]');
            var weightSum = 0;

            rows.forEach(function (row, i) {
                var num = row.querySelector('[data-dk-row-num]');
                if (num) { num.textContent = String(i + 1); }

                row.querySelectorAll('[name]').forEach(function (el) {
                    if (el.name) {
                        el.name = el.name.replace(/^measurements\[\d+\]/, 'measurements[' + i + ']');
                    }
                });

                var rm = row.querySelector('[data-dk-row-remove]');
                if (rm) { rm.classList.toggle('d-none', rows.length < 2); }

                var w = row.querySelector('input[name$="[weight]"]');
                if (w && w.value !== '' && isFinite(+w.value)) { weightSum += +w.value; }
            });

            var hint = modal.querySelector('[data-dk-count]');
            if (hint) {
                hint.textContent = rows.length + (rows.length === 1 ? ' measurement' : ' measurements') + ' ready';
            }

            var save = modal.querySelector('[data-dk-save] span');
            if (save) {
                save.textContent = 'Save ' + rows.length + (rows.length === 1 ? ' measurement' : ' measurements');
            }
        }
    };

    window.dkModalInit = function (modal) {
        if (!modal.querySelector('[data-dk-rows] [data-dk-row]')) {
            Rows.add(modal);
        } else {
            Rows.sync(modal);
        }
    };

    /* ── delegated events (survive every swap) ──────────────────────── */
    document.addEventListener('click', function (e) {
        var addBtn = e.target.closest ? e.target.closest('[data-dk-add-row]') : null;
        if (addBtn) {
            Rows.add(addBtn.closest('.modal'));
            return;
        }
        var remBtn = e.target.closest ? e.target.closest('[data-dk-row-remove]') : null;
        if (remBtn) {
            Rows.remove(remBtn.closest('[data-dk-row]'));
        }
    });

    document.addEventListener('change', function (e) {
        if (!e.target.matches || !e.target.matches('select[data-dk-frequency]')) { return; }
        var row = e.target.closest('[data-dk-row]');
        var targets = row && row.querySelector('[data-dk-targets]');
        if (targets) { targets.classList.toggle('d-none', e.target.value !== 'quarterly'); }
    });

    document.addEventListener('input', function (e) {
        if (e.target.matches && e.target.matches('.dkm-row input[name$="[name]"]')) {
            var row = e.target.closest('[data-dk-row]');
            var title = row && row.querySelector('[data-dk-row-title]');
            if (title) { title.textContent = e.target.value.trim() || 'Measurement'; }
        } else if (e.target.matches && e.target.matches('.dkm-row input[name$="[weight]"]')) {
            var modal = e.target.closest('.modal');
            if (modal && modal.querySelector('[data-dk-rows]')) { Rows.sync(modal); }
        }
    });

    /* ── busy state on modal save buttons ───────────────────────────── */
    document.body.addEventListener('htmx:beforeRequest', function (e) {
        var form = e.detail && e.detail.elt;
        if (form && form.matches && form.matches('form.dkm-form')) {
            var btn = form.querySelector('[data-dk-save]');
            if (btn) { btn.disabled = true; btn.classList.add('is-busy'); }
        }
    });

    document.body.addEventListener('htmx:afterRequest', function (e) {
        var form = e.detail && e.detail.elt;
        if (form && form.matches && form.matches('form.dkm-form')) {
            var btn = form.querySelector('[data-dk-save]');
            if (btn) { btn.disabled = false; btn.classList.remove('is-busy'); }
        }
        dkSyncCsrf();
    });

    /* ── keep CSRF hidden inputs fresh (CI4 token regeneration) ─────── */
    function dkSyncCsrf() {
        if (!window.DK_CSRF_NAME) { return; }
        var cookieName = window.DK_CSRF_COOKIE || 'csrf_cookie';
        var m = document.cookie.match(new RegExp('(^|;\\s*)' + cookieName + '=([^;]*)'));
        if (!m) { return; }
        var val = decodeURIComponent(m[2]);
        document.querySelectorAll('input[name="' + window.DK_CSRF_NAME + '"]').forEach(function (i) {
            i.value = val;
        });
    }
})();