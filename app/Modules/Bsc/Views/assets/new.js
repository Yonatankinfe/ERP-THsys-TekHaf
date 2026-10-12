/* =====================================================================
   BSC scorecard builder — shared by create and edit.
   Requires: Tom Select 2.x loaded BEFORE this file, Bootstrap bundle.
   Expects:  window.BSC_DEPARTMENTS, window.BSC_LANG (echoed by the view).

   View split:
   • TREE view  — the full editing experience (targets + departments).
   • TABLE view — quick target grid; departments are a READ-ONLY summary
     with an "Edit in tree" shortcut.
   Only the period-target inputs exist in BOTH views, so only those are
   disabled in the hidden view (no double submission) and kept in sync
   by name. Department inputs live only in the tree view and are NEVER
   disabled by view switching — that's what the table view submits from.
   ===================================================================== */
(function () {
    'use strict';

    function byId(id) { return document.getElementById(id); }

    var LANG = Object.assign({
        selectDepartment: 'Select department',
        deptWeight: 'Weight',
        remove: 'Remove',
        expandAll: 'Expand all',
        collapseAll: 'Collapse all',
        uploadStrategicMap: 'Upload strategic map',
        editInTree: 'Edit in tree',
        editInTreeShort: 'Edit in tree',
        toAssign: 'to assign',
        moreDepartments: 'More departments',
        noDepartmentsYet: 'No departments yet',
        noKpis: 'No KPIs'
    }, window.BSC_LANG || {});

    /* Full department list. Prefer the JSON the view echoes; fall back to
       reading PHP's rendered options from the first select on the page. */
    var DEPARTMENTS = (function () {
        if (Array.isArray(window.BSC_DEPARTMENTS) && window.BSC_DEPARTMENTS.length) {
            return window.BSC_DEPARTMENTS.map(function (d, i) {
                return { value: String(d.id), text: String(d.name), $order: i + 1 };
            });
        }
        var first = document.querySelector('select.dept-select');
        var list = [];
        if (first) {
            Array.prototype.forEach.call(first.options, function (o, i) {
                if (o.value !== '') {
                    list.push({ value: o.value, text: o.textContent.trim(), $order: i + 1 });
                }
            });
        }
        return list;
    })();

    function escHtml(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    /* Attribute selectors are quoted, so only quotes/backslash need escaping. */
    function cssEscape(s) {
        return String(s).replace(/["\\]/g, '\\$&');
    }

    /* ═══════════════════════════════════════════════════════════════════
       1 · DEPARTMENT ALLOCATION (tree view) — duplicate-free selects
       • "Select department" is never a list choice (placeholder only).
       • A department chosen in one row disappears from every other row's
         dropdown within the same KPI block.
       • All departments chosen → dropdowns are empty and Add row /
         Select all disable themselves.
       ═══════════════════════════════════════════════════════════════════ */

    function initDeptSelect(sel) {
        if (sel.tomselect) { return sel.tomselect; }

        return new TomSelect(sel, {
            allowEmptyOption: false,          // blank option never lists
            hideSelected: true,               // own choice is not re-offered
            maxOptions: 1000,
            placeholder: LANG.selectDepartment,
            sortField: [{ field: '$order' }],
            onChange: function () {
                var block = sel.closest('[data-dept-block]');
                if (block) { syncDeptBlock(block); }
            }
        });
    }

    function deptValue(sel) {
        return sel.tomselect ? String(sel.tomselect.getValue() || '') : String(sel.value || '');
    }

    function syncDeptBlock(block) {
        var selects = Array.prototype.slice.call(block.querySelectorAll('select.dept-select'));
        var chosen = selects.map(deptValue).filter(Boolean);

        selects.forEach(function (sel) {
            var ts = sel.tomselect;
            if (!ts) { return; }
            var own = String(ts.getValue() || '');

            DEPARTMENTS.forEach(function (d) {
                if (d.value === own) { return; }                    // never touch own option
                if (chosen.indexOf(d.value) !== -1) {
                    ts.removeOption(d.value);                       // taken by another row
                } else {
                    ts.addOption({ value: d.value, text: d.text, $order: d.$order });
                }
            });
            ts.refreshOptions(false);
        });

        /* every department taken → nothing left to add */
        var distinct = chosen.filter(function (v, i, a) { return a.indexOf(v) === i; });
        var exhausted = DEPARTMENTS.length > 0 && distinct.length >= DEPARTMENTS.length;

        Array.prototype.forEach.call(
            block.querySelectorAll('[data-dept-add], [data-dept-all]'),
            function (btn) { btn.disabled = exhausted; }
        );
    }

    function updateDeptTotal(block) {
        var chip = block.querySelector('[data-dept-total]');
        if (!chip) { return; }
        var sum = 0, any = false;
        Array.prototype.forEach.call(
            block.querySelectorAll('.dept-weight-wrap input[type="number"]'),
            function (input) {
                var v = parseFloat(input.value);
                if (!isNaN(v)) { sum += v; any = true; }
            }
        );
        chip.textContent = any ? (Math.round(sum * 100) / 100) + '%' : '—';
    }

    function buildDeptRow(kpiId, selectedValue) {
        var row = document.createElement('div');
        row.className = 'dept-row';
        row.setAttribute('data-dept-row', '');

        var options = '<option value="" selected hidden></option>';
        DEPARTMENTS.forEach(function (d) {
            var isSel = selectedValue != null && String(selectedValue) === d.value;
            options += '<option value="' + escHtml(d.value) + '"' + (isSel ? ' selected' : '') + '>'
                + escHtml(d.text) + '</option>';
        });

        row.innerHTML =
            '<select class="dept-select" name="kpis[' + kpiId + '][departments][][department_id]">' + options + '</select>' +
            '<div class="dept-weight-wrap">' +
            '<input type="number" name="kpis[' + kpiId + '][departments][][weight]" value="" min="0" max="100" step="0.01" placeholder="" aria-label="' + escHtml(LANG.deptWeight) + '">' +
            '<span class="percent-mark">%</span>' +
            '</div>' +
            '<button type="button" class="bsc-icon-btn" data-dept-remove aria-label="' + escHtml(LANG.remove) + '">' +
            '<i class="fas fa-xmark fa-12"></i>' +
            '</button>';

        return row;
    }

    function appendDeptRow(block, kpiId, selectedValue) {
        var holder = block.querySelector('.dept-rows');
        if (!holder) { return; }
        var row = buildDeptRow(kpiId, selectedValue);
        holder.appendChild(row);
        initDeptSelect(row.querySelector('select.dept-select'));
    }

    function destroyDeptRow(row) {
        var s = row.querySelector('select.dept-select');
        if (s && s.tomselect) { s.tomselect.destroy(); }
        row.remove();
    }

    /* ═══════════════════════════════════════════════════════════════════
       2 · TABLE VIEW — read-only department summary cells
       Rebuilt from the tree view's rows whenever the table is shown, so
       edits made in the tree are always reflected here.
       ═══════════════════════════════════════════════════════════════════ */

    var treeView = byId('treeView');
    var tableView = byId('tableView');

    function renderDeptCell(cell, entries) {
        var kId = cell.getAttribute('data-dept-cell');
        var html = '';

        if (entries.length === 0) {
            html += '<div class="bsc-body-sm mb-1">' + escHtml(LANG.noDepartmentsYet) + '</div>';
        } else {
            html += '<div class="d-flex flex-wrap gap-1 align-items-center mb-1">';
            entries.slice(0, 3).forEach(function (en) {
                html += '<span class="bsc-chip py-0" style="height:22px;font-size:.6875rem;">'
                    + escHtml(en.name)
                    + (en.weight !== '' ? ' <strong>' + escHtml(en.weight) + '%</strong>' : '')
                    + '</span>';
            });
            if (entries.length > 3) {
                html += '<span class="bsc-chip py-0" style="height:22px;font-size:.6875rem;" title="'
                    + escHtml(LANG.moreDepartments) + '">+' + (entries.length - 3) + '</span>';
            }
            var remaining = DEPARTMENTS.length - entries.length;
            if (remaining > 0) {
                html += '<span class="bsc-body-sm">+' + remaining + ' ' + escHtml(LANG.toAssign) + '</span>';
            }
            html += '</div>';
        }

        html += '<button type="button" class="mini-btn" data-edit-in-tree="' + escHtml(kId)
            + '" title="' + escHtml(LANG.editInTree) + '">'
            + '<i class="fas fa-sitemap fa-12"></i> ' + escHtml(LANG.editInTreeShort) + '</button>';

        cell.innerHTML = html;
    }

    function refreshDeptCells() {
        if (!tableView || !treeView) { return; }

        Array.prototype.forEach.call(tableView.querySelectorAll('[data-dept-cell]'), function (cell) {
            var kId = cell.getAttribute('data-dept-cell');
            var block = treeView.querySelector('.dept-block[data-dept-block="' + cssEscape(kId) + '"]');
            if (!block) { return; }

            var entries = [];
            Array.prototype.forEach.call(block.querySelectorAll('[data-dept-row]'), function (row) {
                var sel = row.querySelector('select.dept-select');
                var w = row.querySelector('.dept-weight-wrap input[type="number"]');
                var v = sel ? deptValue(sel) : '';
                if (!v) { return; }
                var d = null;
                for (var i = 0; i < DEPARTMENTS.length; i++) {
                    if (DEPARTMENTS[i].value === v) { d = DEPARTMENTS[i]; break; }
                }
                entries.push({
                    name: d ? d.text : v,
                    weight: w ? String(w.value || '').trim() : ''
                });
            });

            renderDeptCell(cell, entries);
        });
    }

    /* ═══════════════════════════════════════════════════════════════════
       3 · VIEW TOGGLE (tree ⇄ table)
       Only period-target inputs are duplicated across the two views:
       the hidden copy is disabled (so it never double-submits) and kept
       in sync by name. Department controls exist ONLY in the tree view
       and stay enabled in both views — the table view's summary submits
       from them.
       ═══════════════════════════════════════════════════════════════════ */

    function setTargetsEnabled(root, enabled) {
        if (!root) { return; }
        Array.prototype.forEach.call(
            root.querySelectorAll('input[name*="[targets]"]'),
            function (el) { el.disabled = !enabled; }
        );
    }

    function setView(name) {
        var isTree = name === 'tree';

        if (treeView) { treeView.classList.toggle('d-none', !isTree); }
        if (tableView) { tableView.classList.toggle('d-none', isTree); }

        Array.prototype.forEach.call(document.querySelectorAll('.view-toggle button'), function (b) {
            b.classList.toggle('active', b.getAttribute('data-view') === name);
        });

        setTargetsEnabled(treeView, isTree);
        setTargetsEnabled(tableView, !isTree);

        if (!isTree) { refreshDeptCells(); }

        /* refresh dept dropdown state in the visible view */
        Array.prototype.forEach.call(document.querySelectorAll('[data-dept-block]'), syncDeptBlock);
    }

    Array.prototype.forEach.call(document.querySelectorAll('.view-toggle button'), function (btn) {
        btn.addEventListener('click', function () { setView(btn.getAttribute('data-view')); });
    });

    /* Keep the two copies of every period input in sync. */
    document.addEventListener('input', function (e) {
        var el = e.target;
        if (!el.matches || !el.name || el.name.indexOf('[targets]') === -1) { return; }

        var siblings = document.querySelectorAll('input[name="' + cssEscape(el.name) + '"]');
        Array.prototype.forEach.call(siblings, function (other) {
            if (other !== el) { other.value = el.value; }
        });
    });

    /* ═══════════════════════════════════════════════════════════════════
       4 · DELEGATED CLICKS — dept rows, edit-in-tree, file removals
       ═══════════════════════════════════════════════════════════════════ */

    function showCollapse(id) {
        var el = document.getElementById(id);
        if (el && window.bootstrap) {
            bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).show();
        }
    }

    document.addEventListener('click', function (e) {
        if (!e.target || !e.target.closest) { return; }

        /* ---- "Edit in tree": jump to the KPI in the tree view ---- */
        var editBtn = e.target.closest('[data-edit-in-tree]');
        if (editBtn) {
            var kId = editBtn.getAttribute('data-edit-in-tree');
            setView('tree');

            var item = treeView ? treeView.querySelector('.kpi-item[data-id="' + cssEscape(kId) + '"]') : null;
            if (item) {
                var obj = item.closest('.objective-item');
                var persp = item.closest('.perspective-item');
                if (persp) { showCollapse('persp-collapse-' + persp.getAttribute('data-id')); }
                if (obj) { showCollapse('obj-collapse-' + obj.getAttribute('data-id')); }
                showCollapse('kpi-collapse-' + kId);

                setTimeout(function () {
                    item.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    item.classList.add('is-flash');
                    setTimeout(function () { item.classList.remove('is-flash'); }, 1700);
                }, 120);
            }
            return;
        }

        /* ---- dept: add one row ---- */
        var addBtn = e.target.closest('[data-dept-add]');
        if (addBtn) {
            var addBlock = addBtn.closest('[data-dept-block]');
            if (addBlock && !addBtn.disabled) {
                appendDeptRow(addBlock, addBtn.getAttribute('data-dept-add'), null);
                syncDeptBlock(addBlock);
                updateDeptTotal(addBlock);
            }
            return;
        }

        /* ---- dept: select all ---- */
        var allBtn = e.target.closest('[data-dept-all]');
        if (allBtn) {
            var allBlock = allBtn.closest('[data-dept-block]');
            if (!allBlock || allBtn.disabled) { return; }
            var kpi = allBtn.getAttribute('data-dept-all');
            var taken = {};
            Array.prototype.forEach.call(allBlock.querySelectorAll('select.dept-select'), function (s) {
                var v = deptValue(s);
                if (v) { taken[v] = true; }
            });
            /* drop blank rows first so they don't fight the new ones */
            Array.prototype.slice.call(allBlock.querySelectorAll('[data-dept-row]')).forEach(function (r) {
                var s = r.querySelector('select.dept-select');
                if (!s || !deptValue(s)) { destroyDeptRow(r); }
            });
            DEPARTMENTS.forEach(function (d) {
                if (!taken[d.value]) { appendDeptRow(allBlock, kpi, d.value); }
            });
            syncDeptBlock(allBlock);
            updateDeptTotal(allBlock);
            return;
        }

        /* ---- dept: remove all ---- */
        var noneBtn = e.target.closest('[data-dept-none]');
        if (noneBtn) {
            var noneBlock = noneBtn.closest('[data-dept-block]');
            if (!noneBlock) { return; }
            Array.prototype.slice.call(noneBlock.querySelectorAll('[data-dept-row]')).forEach(destroyDeptRow);
            appendDeptRow(noneBlock, noneBtn.getAttribute('data-dept-none'), null);
            syncDeptBlock(noneBlock);
            updateDeptTotal(noneBlock);
            return;
        }

        /* ---- dept: remove one row ---- */
        var rmBtn = e.target.closest('[data-dept-remove]');
        if (rmBtn) {
            var row = rmBtn.closest('[data-dept-row]');
            var block = rmBtn.closest('[data-dept-block]');
            if (row) { destroyDeptRow(row); }
            if (block) {
                if (!block.querySelector('[data-dept-row]')) {
                    appendDeptRow(block, block.getAttribute('data-dept-block'), null);
                }
                syncDeptBlock(block);
                updateDeptTotal(block);
            }
            return;
        }

        /* ---- freshly picked file (create mode) — remove from the list ---- */
        var pickBtn = e.target.closest('[data-pick-remove]');
        if (pickBtn) {
            pickedFiles.splice(parseInt(pickBtn.getAttribute('data-pick-remove'), 10), 1);
            renderPickedFiles();
            return;
        }

        /* ---- stored attachment (edit mode) — mark for removal ---- */
        var attachBtn = e.target.closest('[data-attach-remove]');
        if (attachBtn) {
            var li = attachBtn.closest('[data-attach-row]');
            if (!li) { return; }
            var holder = byId('attachRemoved');
            if (holder) {
                var marker = document.createElement('input');
                marker.type = 'hidden';
                marker.name = 'remove_attachments[]';
                marker.value = li.getAttribute('data-attach-row');
                holder.appendChild(marker);
            }
            li.remove();
        }
    });

    /* dept weight inputs → live total chip */
    document.addEventListener('input', function (e) {
        if (e.target.matches && e.target.matches('.dept-weight-wrap input[type="number"]')) {
            var block = e.target.closest('[data-dept-block]');
            if (block) { updateDeptTotal(block); }
        }
    });

    /* ═══════════════════════════════════════════════════════════════════
       5 · SEARCH
       ═══════════════════════════════════════════════════════════════════ */

    function filterTree(q) {
        if (!treeView) { return; }
        var visibleByObj = {}, visibleByPersp = {};

        Array.prototype.forEach.call(treeView.querySelectorAll('.kpi-item'), function (item) {
            var match = !q || item.textContent.toLowerCase().indexOf(q) !== -1;
            item.classList.toggle('d-none', !match);

            if (match) {
                var obj = item.closest('.objective-item');
                var persp = item.closest('.perspective-item');
                if (obj) { visibleByObj[obj.getAttribute('data-id')] = true; }
                if (persp) { visibleByPersp[persp.getAttribute('data-id')] = true; }
                if (q) {
                    showCollapse('kpi-collapse-' + item.getAttribute('data-id'));
                    if (obj) { showCollapse('obj-collapse-' + obj.getAttribute('data-id')); }
                    if (persp) { showCollapse('persp-collapse-' + persp.getAttribute('data-id')); }
                }
            }
        });

        Array.prototype.forEach.call(treeView.querySelectorAll('.objective-item'), function (o) {
            o.classList.toggle('d-none', q !== '' && !visibleByObj[o.getAttribute('data-id')]);
        });
        Array.prototype.forEach.call(treeView.querySelectorAll('.perspective-item'), function (p) {
            p.classList.toggle('d-none', q !== '' && !visibleByPersp[p.getAttribute('data-id')]);
        });
    }

    function filterTable(q) {
        if (!tableView) { return; }
        Array.prototype.forEach.call(tableView.querySelectorAll('[data-flat-row]'), function (tr) {
            tr.classList.toggle('d-none', !!q && tr.textContent.toLowerCase().indexOf(q) === -1);
        });
    }

    var searchInput = byId('bsc-search');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            var q = this.value.trim().toLowerCase();
            filterTree(q);
            filterTable(q);
        });
    }

    /* ═══════════════════════════════════════════════════════════════════
       6 · EXPAND / COLLAPSE ALL (tree view)
       ═══════════════════════════════════════════════════════════════════ */

    var btnToggleAll = byId('btnToggleAll');
    if (btnToggleAll) {
        btnToggleAll.addEventListener('click', function () {
            var collapses = document.querySelectorAll('#treeView .accordion-collapse');
            var anyClosed = Array.prototype.some.call(collapses, function (el) {
                return !el.classList.contains('show');
            });
            Array.prototype.forEach.call(collapses, function (el) {
                if (!window.bootstrap) { return; }
                var inst = bootstrap.Collapse.getOrCreateInstance(el, { toggle: false });
                if (anyClosed) { inst.show(); } else { inst.hide(); }
            });
            var label = byId('btnToggleAllText');
            if (label) { label.textContent = anyClosed ? LANG.collapseAll : LANG.expandAll; }
        });
    }

    /* ═══════════════════════════════════════════════════════════════════
       7 · DESCRIPTION COUNTER
       ═══════════════════════════════════════════════════════════════════ */

    var desc = byId('fDesc'), descCount = byId('descCount');
    if (desc && descCount) {
        var syncCount = function () { descCount.textContent = String(desc.value.length); };
        desc.addEventListener('input', syncCount);
        syncCount();
    }

    /* ═══════════════════════════════════════════════════════════════════
       8 · UPLOADS — CREATE MODE (attachments + strategic map)
       ═══════════════════════════════════════════════════════════════════ */

    function fmtSize(bytes) {
        if (bytes < 1024) { return bytes + ' B'; }
        if (bytes < 1048576) { return (bytes / 1024).toFixed(1) + ' KB'; }
        return (bytes / 1048576).toFixed(1) + ' MB';
    }

    var attachZone = byId('attachZone');
    var attachInput = byId('attachInput');
    var attachList = byId('attachList');
    var pickedFiles = [];

    function syncAttachInput() {
        if (!attachInput || !window.DataTransfer) { return; }
        var dt = new DataTransfer();
        pickedFiles.forEach(function (f) { dt.items.add(f); });
        attachInput.files = dt.files;
    }

    function renderPickedFiles() {
        if (!attachList) { return; }
        attachList.innerHTML = '';
        pickedFiles.forEach(function (file, i) {
            var item = document.createElement('div');
            item.className = 'bsc-doc-item';
            item.innerHTML =
                '<span class="bsc-doc-ic"><i class="fas fa-paperclip fa-16"></i></span>' +
                '<span class="min-w-0 flex-grow-1">' +
                '<span class="d-block small fw-medium text-truncate">' + escHtml(file.name) + '</span>' +
                '<span class="bsc-body-sm">' + fmtSize(file.size) + '</span>' +
                '</span>' +
                '<button type="button" class="bsc-icon-btn" data-pick-remove="' + i + '" aria-label="' + escHtml(LANG.remove) + '">' +
                '<i class="fas fa-xmark fa-12"></i>' +
                '</button>';
            attachList.appendChild(item);
        });
        syncAttachInput();
    }

    function addPickedFiles(fileList) {
        Array.prototype.forEach.call(fileList || [], function (f) { pickedFiles.push(f); });
        renderPickedFiles();
    }

    if (attachZone && attachInput) {
        attachZone.addEventListener('click', function () { attachInput.click(); });
        attachZone.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); attachInput.click(); }
        });
        ['dragover', 'dragenter'].forEach(function (ev) {
            attachZone.addEventListener(ev, function (e) {
                e.preventDefault();
                attachZone.classList.add('is-drag');
            });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            attachZone.addEventListener(ev, function (e) {
                e.preventDefault();
                attachZone.classList.remove('is-drag');
            });
        });
        attachZone.addEventListener('drop', function (e) {
            addPickedFiles(e.dataTransfer.files);
        });
        attachInput.addEventListener('change', function () { addPickedFiles(this.files); });
    }

    var mapZone = byId('mapZone');
    var mapInput = byId('mapInput');
    var mapPreview = byId('mapPreview');
    var mapReplace = byId('mapReplace');
    var mapExpand = byId('mapExpand');
    var mapRemove = byId('mapRemove');
    var mapEmptyHtml = mapPreview ? mapPreview.innerHTML : '';
    var mapUrl = null;

    function setMapPreview(src) {
        if (!mapPreview) { return; }
        if (src) {
            mapPreview.innerHTML = '<img src="' + src + '" alt="map" style="width:100%;height:100%;object-fit:contain;">';
            if (mapExpand) { mapExpand.disabled = false; }
            if (mapRemove) { mapRemove.disabled = false; }
        } else {
            mapPreview.innerHTML = mapEmptyHtml;
            if (mapExpand) { mapExpand.disabled = true; }
            if (mapRemove) { mapRemove.disabled = true; }
        }
    }

    if (mapReplace && mapInput) {
        mapReplace.addEventListener('click', function () { mapInput.click(); });
    }
    if (mapInput) {
        mapInput.addEventListener('change', function () {
            var f = this.files && this.files[0];
            if (!f) { return; }
            if (mapUrl) { URL.revokeObjectURL(mapUrl); }
            mapUrl = URL.createObjectURL(f);
            setMapPreview(mapUrl);
        });
    }
    if (mapRemove) {
        mapRemove.addEventListener('click', function () {
            mapInput.value = '';
            if (mapUrl) { URL.revokeObjectURL(mapUrl); mapUrl = null; }
            setMapPreview(null);
        });
    }
    if (mapExpand) {
        mapExpand.addEventListener('click', function () { if (mapUrl) { window.open(mapUrl, '_blank'); } });
    }
    if (mapZone && mapInput) {
        mapZone.addEventListener('dragover', function (e) { e.preventDefault(); });
        mapZone.addEventListener('drop', function (e) {
            e.preventDefault();
            var f = e.dataTransfer.files && e.dataTransfer.files[0];
            if (!f || !window.DataTransfer) { return; }
            var dt = new DataTransfer();
            dt.items.add(f);
            mapInput.files = dt.files;
            if (mapUrl) { URL.revokeObjectURL(mapUrl); }
            mapUrl = URL.createObjectURL(f);
            setMapPreview(mapUrl);
        });
    }

    /* ═══════════════════════════════════════════════════════════════════
       9 · UPLOADS — EDIT MODE (map replace/remove, attachment markers)
       ═══════════════════════════════════════════════════════════════════ */

    var mapPickEdit = byId('mapPickEdit');
    var mapReplaceEdit = byId('mapReplaceEdit');
    var mapRemoveEditChk = byId('mapRemoveEdit');
    var mapDropEdit = byId('mapDropEdit');
    var editMapPreview = byId('editMapPreview');
    var editMapImg = byId('editMapImg');
    var editMapUrl = null;

    function ensureEditMapEmpty() {
        if (byId('editMapEmpty') || !editMapPreview || !editMapPreview.parentNode) { return; }
        var div = document.createElement('div');
        div.className = 'bsc-map-thumb is-empty';
        div.id = 'editMapEmpty';
        div.setAttribute('role', 'button');
        div.setAttribute('tabindex', '0');
        div.innerHTML = '<i class="fas fa-image fa-20"></i>' +
            '<span class="bsc-body-sm">' + escHtml(LANG.uploadStrategicMap) + '</span>';
        div.addEventListener('click', function () { if (mapPickEdit) { mapPickEdit.click(); } });
        editMapPreview.parentNode.insertBefore(div, editMapPreview.nextSibling);
    }

    if (mapPickEdit && mapReplaceEdit) {
        mapPickEdit.addEventListener('click', function () { mapReplaceEdit.click(); });
    }
    if (mapReplaceEdit) {
        mapReplaceEdit.addEventListener('change', function () {
            var f = this.files && this.files[0];
            if (!f) { return; }
            if (editMapUrl) { URL.revokeObjectURL(editMapUrl); }
            editMapUrl = URL.createObjectURL(f);
            if (editMapImg) { editMapImg.src = editMapUrl; }
            if (editMapPreview) { editMapPreview.hidden = false; }
            if (mapDropEdit) { mapDropEdit.hidden = false; }
            if (mapRemoveEditChk) { mapRemoveEditChk.checked = false; }
            var empty = byId('editMapEmpty');
            if (empty) { empty.hidden = true; }
        });
    }
    if (mapDropEdit) {
        mapDropEdit.addEventListener('click', function () {
            if (mapRemoveEditChk) { mapRemoveEditChk.checked = true; }
            if (editMapPreview) { editMapPreview.hidden = true; }
            mapDropEdit.hidden = true;
            ensureEditMapEmpty();
        });
    }
    if (editMapPreview) {
        editMapPreview.addEventListener('click', function () {
            var src = editMapImg && editMapImg.getAttribute('src');
            if (src) { window.open(src, '_blank'); }
        });
    }

    var attachInputEdit = byId('attachInputEdit');
    if (attachInputEdit) {
        attachInputEdit.addEventListener('change', function () {
            var list = byId('attachList');
            if (!list) { return; }
            list.innerHTML = '';
            Array.prototype.forEach.call(this.files || [], function (f) {
                var item = document.createElement('div');
                item.className = 'bsc-doc-item';
                item.innerHTML =
                    '<span class="bsc-doc-ic"><i class="fas fa-paperclip fa-16"></i></span>' +
                    '<span class="min-w-0 flex-grow-1">' +
                    '<span class="d-block small fw-medium text-truncate">' + escHtml(f.name) + '</span>' +
                    '<span class="bsc-body-sm">' + fmtSize(f.size) + '</span>' +
                    '</span>';
                list.appendChild(item);
            });
        });
    }

    /* ═══════════════════════════════════════════════════════════════════
       10 · SUBMIT VALIDATION
       ═══════════════════════════════════════════════════════════════════ */

    var form = byId('bscCreateForm') || byId('bscEditForm');
    if (form && form.id === 'bscCreateForm') {
        form.addEventListener('submit', function (e) {
            var title = byId('fTitle');
            if (title && !title.value.trim()) {
                e.preventDefault();
                title.focus();
                title.setCustomValidity('Please enter a scorecard title.');
                title.reportValidity();
                title.setCustomValidity('');
            }
        });
    }

    /* ═══════════════════════════════════════════════════════════════════
       BOOT
       ═══════════════════════════════════════════════════════════════════ */

    function boot() {
        Array.prototype.forEach.call(document.querySelectorAll('select.dept-select'), initDeptSelect);
        Array.prototype.forEach.call(document.querySelectorAll('[data-dept-block]'), function (b) {
            syncDeptBlock(b);
            updateDeptTotal(b);
        });
        setView('tree');        // also disables the hidden table view's target inputs
        refreshDeptCells();     // table summary matches stored state from the start
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();