<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<style>
    .as-view-toggle { display: inline-flex; border: 1px solid var(--bs-border-color); border-radius: .6rem; overflow: hidden; }
    .as-view-btn { border: 0; background: var(--bs-body-bg); padding: .5rem .75rem; color: var(--bs-secondary-color); display: flex; align-items: center; }
    .as-view-btn + .as-view-btn { border-left: 1px solid var(--bs-border-color); }
    .as-view-btn.active { background: var(--bs-primary-bg-subtle); color: var(--bs-primary); }
    .as-view-panel.d-none { display: none !important; }
    .as-table-card { border: 1px solid var(--bs-border-color); border-radius: var(--bs-border-radius); overflow: hidden; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
    table.as-table thead th { font-size: .68rem; text-transform: uppercase; letter-spacing: .05em; color: var(--bs-secondary-color); background: var(--bs-tertiary-bg); border-bottom: 1px solid var(--bs-border-color); white-space: nowrap; padding: .85rem 1rem; font-weight: 700; }
    table.as-table tbody td { padding: .85rem 1rem; vertical-align: middle; border-color: var(--bs-border-color-translucent, var(--bs-border-color)); font-size: 14px; }
    table.as-table tbody tr:hover { background: var(--bs-tertiary-bg); }
    .drag-handle { cursor: grab; }
    .drag-handle:active { cursor: grabbing; }
    .sort-ghost { opacity: 0.4; background: #e9ecef !important; }
</style>

<x-page-head>
    <x-module-title><h2><?= lang('Bsc.title') ?></h2></x-module-title>
    
</x-page-head>

<div id="bscFormAlerts"></div>


<x-admin-box>
    <ul class="nav nav-underline mb-4" id="bscTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button  class="nav-link text-dark active" aria-current="page" id="perspective-tab" data-bs-toggle="tab" data-bs-target="#perspective-pane" type="button" role="tab">
                <i data-lucide="layers" class="me-2 icon-sm"></i> <?= lang('Bsc.tabPerspectives') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="objective-tab" data-bs-toggle="tab" data-bs-target="#objective-pane" type="button" role="tab">
                <i data-lucide="target" class="me-2 icon-sm"></i> <?= lang('Bsc.tabObjectives') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="kpi-tab" data-bs-toggle="tab" data-bs-target="#kpi-pane" type="button" role="tab">
                <i data-lucide="trending-up" class="me-2 icon-sm"></i> <?= lang('Bsc.tabKpis') ?>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="bscTabsContent">
        <div class="tab-pane fade show active" id="perspective-pane" role="tabpanel" tabindex="0">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div class="d-flex align-items-center gap-3" style="flex: 1 1 260px;">
                    <div class="position-relative w-100">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="search" id="perspectives-search" class="form-control border-start-0" placeholder="<?= lang('Bsc.searchPerspectives') ?>">
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <div class="as-view-toggle">
                        <button type="button" class="as-view-btn active" id="bsc-view-table-btn" data-mode="table" title="<?= lang('Bsc.tableView') ?>">
                            <i data-lucide="list" style="width:16px;"></i>
                        </button>
                        <button type="button" class="as-view-btn" id="bsc-view-card-btn" data-mode="card" title="<?= lang('Bsc.cardView') ?>">
                            <i data-lucide="layout-grid" style="width:16px;"></i>
                        </button>
                    </div>
                    <button class="btn btn-outline-primary rounded-pill d-flex align-items-center px-3 gap-2"
                        hx-get="<?= url_to('bsc-perspective-add') ?>"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i data-lucide="plus" class="icon-sm"></i>
                        <span><?= lang('Bsc.add') ?></span>
                    </button>
                </div>
            </div>

            <!-- TABLE VIEW -->
            <div class="as-view-panel" data-mode="table" id="bsc-table-panel">
                <div class="as-table-card">
                    <div class="table-responsive">
                        <table class="table as-table align-middle" id="bsc-perspectives-table" style="width:100%">
                            <thead>
                                <tr>
                                    <th style="width: 40px;"></th>
                                    <th><?= lang('Bsc.perspectiveName') ?></th>
                                    <th><?= lang('Bsc.code') ?></th>
                                    <th style="min-width:180px;"><?= lang('Bsc.weight') ?></th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (! empty($perspectives)): ?>
                                    <?php foreach ($perspectives as $p): ?>
                                        <?php $color = $p->color ?: '#4f46e5'; $icon = $p->icon ?: 'layers'; ?>
                                        <tr data-id="<?= esc($p->id) ?>">
                                            <td class="text-center"><i class="fas fa-grip-vertical text-muted drag-handle"></i></td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                                                        <i data-lucide="<?= esc($icon) ?>" style="width:20px;height:20px;"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold"><?= esc($p->name) ?></div>
                                                        <div class="small text-muted"><?= esc(mb_strimwidth($p->description ?? '', 0, 50, '...')) ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-light border text-dark rounded-pill"><?= esc($p->code) ?></span></td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="progress flex-grow-1" style="height: 6px;">
                                                        <div class="progress-bar" style="width: <?= min(100, (float)$p->weight) ?>%; background:<?= esc($color) ?>;"></div>
                                                    </div>
                                                    <span class="fw-bold small"><?= number_format((float)$p->weight, 1) ?>%</span>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($p->is_active): ?>
                                                    <span class="badge bg-success text-white rounded-pill px-3 py-2"><?= lang('Bsc.active') ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary text-white rounded-pill px-3 py-2"><?= lang('Bsc.inactive') ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown"></button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-perspective-show', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.show') ?></a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-perspective-edit', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.edit') ?></a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-perspective-delete', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.delete') ?></a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            <i data-lucide="layers" style="width:30px;height:30px;"></i>
                                            <p class="mt-2"><?= lang('Bsc.noPerspectives') ?></p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- CARD VIEW -->
            <div class="as-view-panel d-none" data-mode="card" id="bsc-card-panel">
                <?php if (! empty($perspectives)): ?>
                    <div class="row g-3" id="perspectives-grid">
                        <?php foreach ($perspectives as $p): ?>
                            <?php $color = $p->color ?: '#4f46e5'; $icon = $p->icon ?: 'layers'; $active = (int)$p->is_active === 1; ?>
                            <div class="col-md-6 col-xl-4 perspective-card" data-id="<?= esc($p->id) ?>" data-name="<?= esc(strtolower($p->name)) ?>" data-code="<?= esc(strtolower($p->code)) ?>">
                                <div class="card border-1 h-100 rounded-4 overflow-hidden position-relative">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:52px;height:52px;background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                                                    <i data-lucide="<?= esc($icon) ?>" style="width:26px;height:26px;"></i>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0 fw-bold"><?= esc($p->name) ?></h5>
                                                    <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 mt-1"><?= esc($p->code) ?></span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="drag-handle me-2 text-muted" style="cursor: grab;"><i class="fas fa-grip-vertical"></i></span>
                                                <div class="dropdown">
                                                    <button class="btn btn-light btn-sm rounded-pill" type="button" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-h"></i></button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                        <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-perspective-show', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.show') ?></a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-perspective-edit', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.edit') ?></a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-perspective-delete', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.delete') ?></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="text-muted small mb-3" style="min-height: 38px;"><?= esc($p->description ?: lang('Bsc.noDescription')) ?></p>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted small fw-semibold"><?= lang('Bsc.weight') ?></span>
                                            <span class="fw-bold" style="color:<?= esc($color) ?>;"><?= number_format((float) $p->weight, 1) ?>%</span>
                                        </div>
                                        <div class="progress mb-3" style="height: 6px;">
                                            <div class="progress-bar" style="width: <?= min(100, (float) $p->weight) ?>%; background:<?= esc($color) ?>;"></div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge bg-light text-muted border rounded-pill px-3 py-2 order-badge"><?= lang('Bsc.sortOrder') ?> #<?= esc($p->sort_order) ?></span>
                                            <?php if ($active): ?>
                                                <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-3 py-2"><?= lang('Bsc.active') ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3 py-2"><?= lang('Bsc.inactive') ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted"><i data-lucide="layers" style="width:30px;height:30px;"></i><p class="mt-2"><?= lang('Bsc.noPerspectives') ?></p></div>
                <?php endif; ?>
            </div>
        </div>

       <div class="tab-pane fade" id="objective-pane" role="tabpanel" tabindex="0">
            <?= $this->include('App\Modules\Bsc\Views\setting\_objectives_tab') ?>
        </div>
        <div class="tab-pane fade" id="kpi-pane" role="tabpanel" tabindex="0">
            <div class="text-center py-5"><i data-lucide="trending-up" style="width:34px;height:34px;color:#6c757d;"></i><h5 class="fw-bold mt-2"><?= lang('Bsc.tabKpis') ?> — <?= lang('Bsc.comingSoon') ?></h5></div>
        </div>
    </div>
</x-admin-box>

<div id="modals-container"></div>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    lucide.createIcons();
    var currentMode = localStorage.getItem('bsc_view_mode') || 'table';
    var currentOrderIds = [];

    function applyViewMode(mode) {
        document.querySelectorAll('.as-view-panel').forEach(function (el) { el.classList.toggle('d-none', el.dataset.mode !== mode); });
        document.querySelectorAll('.as-view-btn').forEach(function (btn) { btn.classList.toggle('active', btn.dataset.mode === mode); });
        currentMode = mode;
        if (mode === 'table' && currentOrderIds.length > 0) { syncTableView(currentOrderIds); } 
        else if (mode === 'card' && currentOrderIds.length > 0) { syncCardView(currentOrderIds); }
        $('#perspectives-search').trigger('keyup');
    }

    document.getElementById('bsc-view-table-btn').addEventListener('click', function () { localStorage.setItem('bsc_view_mode', 'table'); applyViewMode('table'); });
    document.getElementById('bsc-view-card-btn').addEventListener('click', function () { localStorage.setItem('bsc_view_mode', 'card'); applyViewMode('card'); });

    $(document).ready(function() {
        var initialCards = document.querySelectorAll('#perspectives-grid .perspective-card');
        initialCards.forEach(function(card) { currentOrderIds.push(card.getAttribute('data-id')); });

       $('#bsc-perspectives-table').DataTable({
        "searching": true,
        "dom": 'lrtip', 
        "autoWidth": false,
        "pageLength": 10,
        "responsive": false,
        "lengthChange": false,
        "order": [],
        "columnDefs": [
            { "orderable": false, "targets": [0, 5] } 
        ],
        
    });

        $('#perspectives-search').on('keyup', function() {
            var term = this.value;
            if (currentMode === 'table') {
                $('#bsc-perspectives-table').DataTable().search(term).draw();
            } else {
                var termLower = term.toLowerCase().trim();
                document.querySelectorAll('.perspective-card').forEach(function(card) {
                    var match = card.dataset.name.includes(termLower) || card.dataset.code.includes(termLower);
                    card.style.display = match ? '' : 'none';
                });
            }
        });

        applyViewMode(currentMode);

        var tbody = document.querySelector('#bsc-perspectives-table tbody');
        if (tbody) { Sortable.create(tbody, { handle: '.drag-handle', animation: 150, ghostClass: 'sort-ghost', onEnd: function (evt) { saveOrder(); } }); }
        var grid = document.getElementById('perspectives-grid');
        if (grid) { Sortable.create(grid, { handle: '.drag-handle', animation: 150, ghostClass: 'sort-ghost', onEnd: function (evt) { saveOrder(); } }); }
    });

    function saveOrder() {
        var containerSelector = currentMode === 'table' ? '#bsc-perspectives-table tbody tr[data-id]' : '#perspectives-grid .perspective-card[data-id]';
        var items = document.querySelectorAll(containerSelector);
        var ids = [];
        items.forEach(function(item) { ids.push(item.getAttribute('data-id')); });
        currentOrderIds = ids;

        fetch('<?= url_to("bsc-perspective-reorder") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', '<?= csrf_token() ?>': '<?= csrf_hash() ?>' },
            body: JSON.stringify({ ids: ids })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                if (currentMode === 'table') { syncCardView(currentOrderIds); } else { syncTableView(currentOrderIds); }
            }
        });
    }

    function syncCardView(ids) {
        var grid = document.getElementById('perspectives-grid');
        if (!grid) return;
        var elements = {};
        grid.querySelectorAll('.perspective-card').forEach(function(el) { elements[el.getAttribute('data-id')] = el; });
        ids.forEach(function(id, index) {
            if (elements[id]) {
                grid.appendChild(elements[id]);
                var badge = elements[id].querySelector('.order-badge');
                if (badge) { badge.textContent = '<?= lang("Bsc.sortOrder") ?> #' + (index + 1); }
            }
        });
    }

    function syncTableView(ids) {
        var dt = $('#bsc-perspectives-table').DataTable();
        var nodes = dt.rows().nodes().to$(); 
        var rowMap = {};
        nodes.each(function() { var id = $(this).data('id'); if (id) { rowMap[id.toString()] = $(this); } });
        dt.clear();
        ids.forEach(function(id) { var rowId = id.toString(); if (rowMap[rowId]) { dt.row.add(rowMap[rowId]); } });
        dt.draw(false);
    }
</script>
<!-- ── Objectives JavaScript ─────────────────────────────── -->
<script>
(function () {
    var objCurrentMode = localStorage.getItem('bsc_obj_view_mode') || 'table';
    var objTable       = null;

    function applyObjViewMode(mode) {
        document.querySelectorAll('.obj-view-panel').forEach(function (el) {
            el.classList.toggle('d-none', el.dataset.mode !== mode);
        });
        var tableBtn = document.getElementById('obj-view-table-btn');
        var accBtn   = document.getElementById('obj-view-accordion-btn');
        if (tableBtn) tableBtn.classList.toggle('active', mode === 'table');
        if (accBtn)   accBtn.classList.toggle('active', mode === 'accordion');
        objCurrentMode = mode;
    }

    // View toggle listeners
    var tblBtn = document.getElementById('obj-view-table-btn');
    var accBtn = document.getElementById('obj-view-accordion-btn');
    if (tblBtn) {
        tblBtn.addEventListener('click', function () {
            localStorage.setItem('bsc_obj_view_mode', 'table');
            applyObjViewMode('table');
        });
    }
    if (accBtn) {
        accBtn.addEventListener('click', function () {
            localStorage.setItem('bsc_obj_view_mode', 'accordion');
            applyObjViewMode('accordion');
        });
    }

    $(document).ready(function () {
        // ── DataTable for objectives table view ─────
        if ($('#bsc-objectives-table').length) {
            objTable = $('#bsc-objectives-table').DataTable({
                searching: true,
                dom: 'lrtip',
                autoWidth: false,
                pageLength: 10,
                responsive: false,
                lengthChange: false,
                order: [],
                columnDefs: [
                    { orderable: false, targets: [0, 6] }
                ],
            });
        }

        // ── Search ──────────────────────────────────
        $('#objectives-search').on('keyup', function () {
            var term = this.value;
            if (objCurrentMode === 'table' && objTable) {
                objTable.search(term).draw();
            } else {
                var termLower = term.toLowerCase().trim();
                document.querySelectorAll('#obj-accordion-panel .perspective-group').forEach(function (group) {
                    var hasMatch = false;
                    group.querySelectorAll('tbody tr').forEach(function (row) {
                        var text  = row.textContent.toLowerCase();
                        var match = text.includes(termLower);
                        row.style.display = match ? '' : 'none';
                        if (match) hasMatch = true;
                    });
                    group.style.display = (hasMatch || termLower === '') ? '' : 'none';
                    if (termLower !== '' && hasMatch) {
                        var collapseEl = group.querySelector('.accordion-collapse');
                        if (collapseEl && !collapseEl.classList.contains('show')) {
                            bootstrap.Collapse.getOrCreateInstance(collapseEl).show();
                        }
                    }
                });
            }
        });

        // ── Drag & drop: table view ─────────────────
        var objTbody = document.querySelector('#bsc-objectives-table tbody');
        if (objTbody) {
            Sortable.create(objTbody, {
                handle: '.drag-handle',
                animation: 150,
                ghostClass: 'sort-ghost',
                onEnd: function () { saveObjOrder(); }
            });
        }

        // ── Drag & drop: accordion view ─────────────
        document.querySelectorAll('.obj-tbody').forEach(function (tb) {
            Sortable.create(tb, {
                handle: '.drag-handle',
                animation: 150,
                ghostClass: 'sort-ghost',
                onEnd: function () { saveObjOrder(); }
            });
        });

        applyObjViewMode(objCurrentMode);
    });

    function saveObjOrder() {
        var ids = [];
        if (objCurrentMode === 'table') {
            document.querySelectorAll('#bsc-objectives-table tbody tr[data-id]').forEach(function (tr) {
                ids.push(tr.getAttribute('data-id'));
            });
        } else {
            document.querySelectorAll('#obj-accordion-panel tbody tr[data-id]').forEach(function (tr) {
                ids.push(tr.getAttribute('data-id'));
            });
        }

        fetch('<?= url_to("bsc-objective-reorder") ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            body: JSON.stringify({ ids: ids })
        })
        .then(function (r) { return r.json(); })
        .then(function (data) { /* success */ })
        .catch(function (err) { console.error('Reorder failed:', err); });
    }
})();
</script>
<?php $this->endSection() ?>