<script>
(function () {
    var form = document.getElementById('itemForm');
    if (!form) { return; }

    var $ = function (id) { return document.getElementById(id); };

    var summary = form.querySelector('.item-summary');
    var baseline = '', saving = false, silent = false, focusTimer = null;

    /* ---------- helpers ---------- */
    function val(id) { var e = $(id); return e ? e.value.trim() : ''; }
    function num(id) { var n = parseFloat(val(id)); return isNaN(n) ? null : n; }
    function put(id, text) { var e = $(id); if (e) { e.textContent = text !== '' ? text : '\u2014'; } }
    function fmt(n) { return n.toLocaleString(undefined, { maximumFractionDigits: 2 }); }
    function labelOf(id) {
        var l = form.querySelector('label[for="' + id + '"]');
        return l ? l.textContent.trim().replace(/\s*\*\s*$/, '') : id;
    }
    function snap() {
        var o = [];
        new FormData(form).forEach(function (v, k) { o.push([k, String(v)]); });
        return JSON.stringify(o);
    }

    /* ---------- inline validation ---------- */
    function setError(el, text) {
        var f = el.closest('.erp-field');
        if (!f) { return; }
        f.classList.add('erp-field--error');
        el.setAttribute('aria-invalid', 'true');
        var m = f.querySelector('.erp-field__error');
        if (!m) {
            m = document.createElement('p');
            m.className = 'erp-field__error';
            m.setAttribute('role', 'alert');
            f.appendChild(m);
        }
        if (m.textContent !== text) { m.textContent = text; }
    }
    function clearError(el) {
        var f = el.closest('.erp-field');
        if (!f) { return; }
        f.classList.remove('erp-field--error');
        el.removeAttribute('aria-invalid');
        var m = f.querySelector('.erp-field__error');
        if (m) { m.textContent = ''; }
    }
    function messageFor(el) {
        if (el.validity.valueMissing) { return form.dataset.msgRequired; }
        if (el.validity.rangeUnderflow) { return form.dataset.msgMin; }
        return el.validationMessage;
    }
    function validateField(el) {
        silent = true;
        var ok = el.checkValidity();
        silent = false;
        if (ok) { clearError(el); } else { setError(el, messageFor(el)); }
    }

    // Replace the browser bubble with inline messages, then jump to the first problem
    form.addEventListener('invalid', function (e) {
        e.preventDefault();
        if (silent) { return; }
        setError(e.target, messageFor(e.target));
        clearTimeout(focusTimer);
        focusTimer = setTimeout(function () {
            var first = form.querySelector('.erp-field--error .form-control, .erp-field--error .form-select');
            if (first) {
                first.scrollIntoView({ behavior: 'smooth', block: 'center' });
                first.focus({ preventScroll: true });
            }
        }, 0);
    }, true);

    form.addEventListener('focusout', function (e) {
        var el = e.target;
        if (el.matches && el.matches('input.form-control, select.form-select, textarea.form-control')) {
            if (el.willValidate && (el.required || el.value !== '')) { validateField(el); }
        }
    }, true);

    // Keep server-side validateField responses in sync with the inline error state
    function cleanValidateResponse(raw) {
        return (raw || '')
            .replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi, '')
            .replace(/<style\b[^>]*>[\s\S]*?<\/style>/gi, '')
            .trim();
    }
    form.addEventListener('htmx:beforeSwap', function (e) {
        var elt = e.detail && e.detail.elt;
        if (!elt || !elt.getAttribute) { return; }
        var post = elt.getAttribute('hx-post') || '';
        if (!post.includes('/validateField/')) { return; }
        e.detail.serverResponse = cleanValidateResponse(e.detail.serverResponse);
    });
    form.addEventListener('htmx:afterRequest', function (e) {
        var elt = e.detail.elt;
        if (!elt || !elt.getAttribute) { return; }
        var post = elt.getAttribute('hx-post') || '';
        if (!post.includes('/validateField/')) { return; }
        var resp = cleanValidateResponse(e.detail.xhr && e.detail.xhr.response);
        if (resp === '') { clearError(elt); } else { setError(elt, resp); }
    });

    /* ---------- section navigator ---------- */
    var steps = {};
    form.querySelectorAll('.item-step').forEach(function (b) {
        steps[b.dataset.step] = b;
        b.addEventListener('click', function () {
            var t = $(b.dataset.target);
            if (t) { t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        });
    });
    function setStep(name, state) {
        var b = steps[name];
        if (!b) { return; }
        b.classList.toggle('is-done', state === 'done');
        b.classList.toggle('is-skipped', state === 'skipped');
        b.querySelector('i').className = state === 'done' ? 'fas fa-circle-check' : (state === 'skipped' ? 'fas fa-minus' : 'far fa-circle');
    }
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (!en.isIntersecting) { return; }
                Object.keys(steps).forEach(function (k) {
                    steps[k].classList.toggle('is-active', steps[k].dataset.target === en.target.id);
                });
            });
        }, { rootMargin: '-25% 0px -60% 0px' });
        form.querySelectorAll('.item-card').forEach(function (c) { io.observe(c); });
    }

    /* ---------- stock gauge ---------- */
    function renderGauge(show) {
        var box = $('pvHealth');
        box.hidden = !show;
        if (!show) { return; }
        var min = num('minimum_stock'), re = num('reorder_quantity');
        var cur = num('current_quantity');
        if (cur === null) { cur = num('opening_balance'); }
        var top = (Math.max(cur || 0, min || 0, re || 0) * 1.25) || 1;
        var pct = function (v) { return Math.min(100, Math.max(0, v / top * 100)) + '%'; };
        $('gaugeFill').style.width = pct(cur || 0);
        [['gaugeMin', min], ['gaugeReorder', re]].forEach(function (m) {
            var el = $(m[0]);
            el.hidden = !(m[1] > 0);
            if (m[1] > 0) { el.style.left = pct(m[1]); }
        });
        var t = $('pvHealthText'), state = 'none';
        if (cur !== null) {
            if (min > 0 && cur <= min) { state = 'low'; }
            else if (re > 0 && cur <= re) { state = 'reorder'; }
            else { state = 'ok'; }
        }
        box.className = 'item-health ' + ({ low: 'is-danger', reorder: 'is-warning', ok: 'is-success', none: '' })[state];
        t.textContent = t.dataset[state];
    }

    /* ---------- completeness meter ---------- */
    function renderCompleteness() {
        var ids = ['title', 'stocking_unit_measurement', 'category_id', 'price', 'minimum_stock', 'reorder_quantity', 'location'];
        var missing = ids.filter(function (id) { return val(id) === ''; });
        var pct = Math.round((ids.length - missing.length) / ids.length * 100);
        $('pvPct').textContent = pct + '%';
        $('pvBar').style.width = pct + '%';
        $('pvComplete').classList.toggle('is-full', pct === 100);
        var box = $('pvTodo');
        box.textContent = '';
        if (!missing.length) {
            var p = document.createElement('p');
            p.className = 'item-complete__done';
            p.textContent = $('pvComplete').dataset.alldone;
            box.appendChild(p);
            return;
        }
        missing.slice(0, 4).forEach(function (id) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'item-todo';
            b.innerHTML = '<i class="fas fa-plus"></i>';
            b.appendChild(document.createTextNode(labelOf(id)));
            b.addEventListener('click', function () {
                var el = $(id);
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                el.focus({ preventScroll: true });
            });
            box.appendChild(b);
        });
    }

    /* ---------- searchable select (wraps a native <select>) ---------- */
    (function () {
        form.querySelectorAll('.item-combo').forEach(function (wrap) {
            var select = wrap.querySelector('.item-combo__select');
            if (!select) { return; }
            select.style.display = 'none';
            var input = document.createElement('input');
            input.type = 'text';
            input.className = 'form-control item-combo__input';
            input.role = 'combobox';
            input.autocomplete = 'off';
            input.placeholder = wrap.dataset.placeholder || '';
            input.setAttribute('aria-expanded', 'false');
            input.setAttribute('aria-controls', select.id + 'List');

            var toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'item-combo__toggle';
            toggle.tabIndex = -1;
            toggle.setAttribute('aria-label', wrap.dataset.toggleLabel || '');
            toggle.innerHTML = '<i class="fas fa-chevron-down"></i>';

            var list = document.createElement('ul');
            list.className = 'item-combo__list';
            list.setAttribute('role', 'listbox');
            list.id = select.id + 'List';
            list.hidden = true;

            wrap.appendChild(input);
            wrap.appendChild(toggle);
            wrap.appendChild(list);

            var all = [], rows = [], active = -1, isOpen = false, picking = false;
            Array.from(select.options).forEach(function (opt) {
                all.push({ value: opt.value, label: opt.label || opt.text, selected: opt.selected });
            });

            function norm(t) { return t.trim().toLowerCase(); }
            function highlight(el, text, q) {
                var i = q ? text.toLowerCase().indexOf(q) : -1;
                if (i < 0) { el.textContent = text; return; }
                el.appendChild(document.createTextNode(text.slice(0, i)));
                var m = document.createElement('mark');
                m.textContent = text.slice(i, i + q.length);
                el.appendChild(m);
                el.appendChild(document.createTextNode(text.slice(i + q.length)));
            }
            function render() {
                var q = norm(input.value);
                var res = all.filter(function (o) { return !q || norm(o.label).indexOf(q) >= 0; });
                list.textContent = '';
                rows = [];
                res.forEach(function (o, n) {
                    var li = document.createElement('li');
                    li.id = select.id + 'Opt' + n;
                    li.setAttribute('role', 'option');
                    li.className = 'item-combo__opt' + (select.value === o.value ? ' is-selected' : '');
                    li.dataset.value = o.value;
                    var t = document.createElement('span');
                    highlight(t, o.label, q);
                    li.appendChild(t);
                    if (select.value === o.value) {
                        li.insertAdjacentHTML('beforeend', '<i class="fas fa-check"></i>');
                    }
                    list.appendChild(li);
                    rows.push(li);
                });
                if (!rows.length) {
                    var e = document.createElement('li');
                    e.className = 'item-combo__empty';
                    e.textContent = wrap.dataset.empty || '';
                    list.appendChild(e);
                }
                var sel = rows.findIndex(function (r) { return r.classList.contains('is-selected'); });
                setActive(sel >= 0 ? sel : (q && rows.length ? 0 : -1), sel >= 0);
            }
            function setActive(n, scroll) {
                active = n;
                rows.forEach(function (r, i) { r.classList.toggle('is-active', i === n); });
                if (n >= 0) {
                    input.setAttribute('aria-activedescendant', rows[n].id);
                    if (scroll !== false) { rows[n].scrollIntoView({ block: 'nearest' }); }
                } else {
                    input.removeAttribute('aria-activedescendant');
                }
            }
            function openList() {
                render();
                list.hidden = false;
                isOpen = true;
                wrap.classList.add('is-open');
                input.setAttribute('aria-expanded', 'true');
            }
            function closeList() {
                list.hidden = true;
                isOpen = false;
                wrap.classList.remove('is-open');
                input.setAttribute('aria-expanded', 'false');
            }
            function pick(v) {
                picking = true;
                select.value = v;
                syncInput();
                select.dispatchEvent(new Event('change', { bubbles: true }));
                input.dispatchEvent(new Event('input', { bubbles: true }));
                picking = false;
                closeList();
            }
            function syncInput() {
                var opt = select.options[select.selectedIndex];
                input.value = opt ? opt.label : '';
            }

            input.addEventListener('focus', function () { input.select(); openList(); });
            input.addEventListener('click', function () { if (!isOpen) { openList(); } });
            input.addEventListener('input', function () { if (!picking) { openList(); } });
            input.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (!isOpen) { openList(); return; }
                    if (!rows.length) { return; }
                    var step = e.key === 'ArrowDown' ? 1 : -1;
                    setActive((active + step + rows.length) % rows.length);
                } else if (e.key === 'Enter' && isOpen) {
                    e.preventDefault();
                    if (active >= 0) { pick(rows[active].dataset.value); } else { closeList(); }
                } else if (e.key === 'Escape' && isOpen) {
                    e.preventDefault();
                    syncInput();
                    closeList();
                }
            });
            input.addEventListener('blur', function () { if (!picking) { syncInput(); closeList(); } });
            toggle.addEventListener('mousedown', function (e) {
                e.preventDefault();
                if (isOpen) { closeList(); } else { input.focus(); openList(); }
            });
            list.addEventListener('mousedown', function (e) { e.preventDefault(); });
            list.addEventListener('click', function (e) {
                var li = e.target.closest('.item-combo__opt');
                if (li) { pick(li.dataset.value); }
            });
            list.addEventListener('mousemove', function (e) {
                var li = e.target.closest('.item-combo__opt');
                if (li) { setActive(rows.indexOf(li), false); }
            });
            select.addEventListener('change', syncInput);

            syncInput();
        });
    })();

    /* ---------- events ---------- */
    form.addEventListener('input', function (e) {
        if (e.target.closest && e.target.closest('.erp-field--error')) { validateField(e.target); }
        update();
    });
    form.addEventListener('change', update);

    // Number inputs: select on focus, and never change value by accident while scrolling
    form.addEventListener('focusin', function (e) {
        if (e.target.type === 'number' && !e.target.readOnly) { e.target.select(); }
    });
    form.addEventListener('wheel', function (e) {
        if (e.target.type === 'number' && document.activeElement === e.target) { e.target.blur(); }
    }, { passive: true });

    $('itemReset').addEventListener('click', function () {
        form.reset();
        form.querySelectorAll('.erp-field--error').forEach(function (f) {
            var c = f.querySelector('.form-control, .form-select');
            if (c) { clearError(c); }
        });
        form.querySelectorAll('.item-combo__select').forEach(function (s) {
            var wrap = s.closest('.item-combo');
            var input = wrap.querySelector('.item-combo__input');
            if (input) { input.value = s.options[s.selectedIndex] ? s.options[s.selectedIndex].label : ''; }
        });
        update();
    });

    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S')) {
            e.preventDefault();
            form.requestSubmit();
        }
    });

    /* ---------- Save button state (only for the real form submit) ---------- */
    var saveBtn = $('itemSave');
    function setSaving(on) {
        if (!saveBtn) { return; }
        saveBtn.classList.toggle('htmx-request', on); // reuses your existing spinner CSS
        saveBtn.disabled = on;
    }

    form.addEventListener('htmx:beforeRequest', function (e) {
        if (e.target !== form) { return; }   // ignore field validation requests
        saving = true;
        baseline = snap();
        $('itemDirty').hidden = true;
        setSaving(true);
    });
    form.addEventListener('htmx:afterRequest', function (e) {
        if (e.target !== form) { return; }
        saving = false;
        setSaving(false);
        if (e.detail && e.detail.successful === false) { update(); }
    });
    form.addEventListener('htmx:sendError', function (e) {
        if (e.target !== form) { return; }
        saving = false;
        setSaving(false);
        update();
    });
    form.addEventListener('htmx:responseError', function (e) {
        if (e.target !== form) { return; }
        saving = false;
        setSaving(false);
        update();
        var box = $('hx_response');
        if (box && e.detail && e.detail.xhr) {
            box.innerHTML = '<div class="alert alert-danger mt-2">' + (e.detail.xhr.statusText || 'Request failed') + '</div>';
        }
    });

    /* ---------- main refresh ---------- */
    function update() {
        var title = val('title'), tEl = $('pvTitle');
        tEl.textContent = title || summary.dataset.untitled;
        tEl.classList.toggle('is-placeholder', !title);
        $('pvCode').textContent = val('code') || summary.dataset.nocode;

        var typeSel = form.querySelector('input[name="type"]:checked');
        if (typeSel) {
            $('pvType').textContent = typeSel.dataset.label;
            $('pvIcon').className = 'fas ' + typeSel.dataset.icon;
        }

        var cat = $('category_id');
        var catText = cat.value ? cat.options[cat.selectedIndex].text : '';
        $('pvCategory').textContent = catText;
        $('pvCategory').hidden = !catText;

        // tekhaf-sys: checked (1) = Active, unchecked (0) = Inactive
        var active = $('is_in_active').checked;
        var statusChip = $('pvStatus');
        statusChip.textContent = active ? statusChip.dataset.active : statusChip.dataset.inactive;
        statusChip.className = 'erp-chip ' + (active ? 'erp-chip--success' : 'erp-chip--danger');

        var uom = $('stocking_unit_measurement').value;
        var min = num('minimum_stock'), re = num('reorder_quantity');
        var cur = num('current_quantity');
        if (cur === null) { cur = num('opening_balance'); }

        put('pvUom', uom);
        put('pvOpening', val('opening_balance'));
        put('pvCurrent', val('current_quantity'));
        put('pvMin', min !== null ? val('minimum_stock') : '');
        put('pvReorder', re !== null ? val('reorder_quantity') : '');
        put('pvLocation', val('location'));

        var price = num('price');
        put('pvPrice', price !== null ? fmt(price) + (uom ? ' / ' + uom : '') : '');
        put('pvValue', cur !== null && price !== null ? fmt(cur * price) : '');

        renderGauge(cur !== null && (min > 0 || re > 0));
        renderCompleteness();

        setStep('identity', title && val('code') ? 'done' : 'pending');
        setStep('specs', 'done');
        setStep('pricing', price !== null ? 'done' : 'pending');
        setStep('stock', cur !== null ? 'done' : 'pending');
        setStep('notes', 'skipped');

        $('itemDirty').hidden = !baseline || snap() === baseline;
    }

    update();
    baseline = snap();
    update();
})();
</script>