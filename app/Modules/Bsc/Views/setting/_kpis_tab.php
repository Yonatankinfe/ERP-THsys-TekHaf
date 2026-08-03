<?php
/** @var array $kpis */
/** @var array $groupedKpis */
/** @var array $activeObjectives */
/** @var string $kpisLink */

 $hasObjectives = !empty($activeObjectives);
 $hasKpis       = !empty($kpis);
?>

<!-- ── Toolbar ─────────────────────────────────────────── -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div class="d-flex align-items-center gap-3" style="flex:1 1 260px;">
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0">
                <i class="fas fa-search text-muted"></i>
            </span>
            <input type="search" id="kpis-search" class="form-control border-start-0"
                   placeholder="<?= lang('Bsc.searchKpis') ?>">
        </div>
    </div>
    <div class="d-flex align-items-center gap-2 ms-auto">
        <div class="as-view-toggle">
            <button type="button" class="as-view-btn active" id="kpi-view-table-btn"
                    data-mode="table" title="<?= lang('Bsc.tableView') ?>">
                <i data-lucide="list" style="width:16px;"></i>
            </button>
            <button type="button" class="as-view-btn" id="kpi-view-accordion-btn"
                    data-mode="accordion" title="<?= lang('Bsc.accordionView') ?>">
                <i data-lucide="chevrons-down-up" style="width:16px;"></i>
            </button>
        </div>
        <button class="btn btn-outline-primary rounded-pill d-flex align-items-center px-3 gap-2"
            hx-get="<?= url_to('bsc-kpi-add') ?>"
            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
            <?= !$hasObjectives ? 'disabled' : '' ?>>
            <i data-lucide="plus" class="icon-sm"></i>
            <span><?= lang('Bsc.add') ?></span>
        </button>
    </div>
</div>

<?php if (!$hasObjectives): ?>
    <!-- ── Empty: No objectives ─────────────────────── -->
    <div class="text-center py-5">
        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
             style="width:64px;height:64px;">
            <i data-lucide="alert-circle" style="width:32px;height:32px;color:#6c757d;"></i>
        </div>
        <h5 class="fw-bold mb-2"><?= lang('Bsc.noObjectivesForKpis') ?></h5>
        <p class="text-muted mb-3"><?= lang('Bsc.noObjectivesForKpisDesc') ?></p>
        <button class="btn btn-primary rounded-pill px-4"
                onclick="document.getElementById('objective-tab').click()">
            <i data-lucide="target" class="icon-sm me-1"></i>
            <?= lang('Bsc.goToObjectives') ?>
        </button>
    </div>

<?php elseif (!$hasKpis): ?>
    <!-- ── Empty: No KPIs ───────────────────────────── -->
    <div class="text-center py-5">
        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
             style="width:64px;height:64px;">
            <i data-lucide="trending-up" style="width:32px;height:32px;color:#6c757d;"></i>
        </div>
        <h5 class="fw-bold mb-2"><?= lang('Bsc.noKpis') ?></h5>
        <p class="text-muted mb-3"><?= lang('Bsc.startFirstKpi') ?></p>
        <button class="btn btn-primary rounded-pill px-4"
            hx-get="<?= url_to('bsc-kpi-add') ?>"
            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
            <i data-lucide="plus" class="icon-sm me-1"></i>
            <?= lang('Bsc.createFirstKpi') ?>
        </button>
    </div>

<?php else: ?>

<!-- ════════════════════════════════════════════════════════ -->
<!-- TABLE VIEW                                                 -->
<!-- ════════════════════════════════════════════════════════ -->
<div class="as-view-panel kpi-view-panel" data-mode="table" id="kpi-table-panel">
    <div class="as-table-card">
        <div class="table-responsive">
            <table class="table as-table align-middle" id="bsc-kpis-table" style="width:100%">
                <thead>
                    <tr>
                        <th style="width:40px;"></th>
                        <th><?= lang('Bsc.kpiName') ?></th>
                        <th><?= lang('Bsc.objective') ?></th>
                        <th><?= lang('Bsc.code') ?></th>
                        <th><?= lang('Bsc.unit') ?></th>
                        <th><?= lang('Bsc.polarity') ?></th>
                        <th style="min-width:150px;"><?= lang('Bsc.weight') ?></th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kpis as $kpi): ?>
                        <?php $pColor = $kpi->perspective_color ?: '#4f46e5'; ?>
                        <tr data-id="<?= esc($kpi->id) ?>" data-objective="<?= esc($kpi->objective_id) ?>">
                            <td class="text-center">
                                <i class="fas fa-grip-vertical text-muted drag-handle"></i>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= esc($kpi->name) ?></div>
                                <div class="small text-muted">
                                    <?= esc(mb_strimwidth($kpi->description ?? '', 0, 50, '...')) ?>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-bold"><?= esc($kpi->objective_name ?? 'Unknown') ?></div>
                                <div class="small text-muted"><?= esc($kpi->perspective_name ?? '') ?></div>
                            </td>
                            <td>
                                <?php if ($kpi->code): ?>
                                    <span class="badge bg-light border text-dark rounded-pill"><?= esc($kpi->code) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($kpi->unit ?? '—') ?></td>
                            <td>
                                <?php if ($kpi->polarity == 'higher_better'): ?>
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill">
                                        <i data-lucide="arrow-up" style="width:12px;height:12px;"></i> <?= lang('Bsc.higherBetter') ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger-emphasis rounded-pill">
                                        <i data-lucide="arrow-down" style="width:12px;height:12px;"></i> <?= lang('Bsc.lowerBetter') ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:6px;">
                                        <div class="progress-bar" style="width:<?= min(100, (float)$kpi->weight) ?>%;background:<?= esc($pColor) ?>;"></div>
                                    </div>
                                    <span class="fw-bold small"><?= number_format((float)$kpi->weight, 1) ?>%</span>
                                </div>
                            </td>
                            <td>
                                <?php if ($kpi->is_active): ?>
                                    <span class="badge bg-success rounded-pill px-3 py-2"><?= lang('Bsc.active') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary rounded-pill px-3 py-2"><?= lang('Bsc.inactive') ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown"></button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-kpi-show', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Bsc.show') ?>
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-kpi-edit', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Bsc.edit') ?>
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-kpi-delete', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Bsc.delete') ?>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════════════ -->
<!-- ACCORDION VIEW (grouped by Objective)                     -->
<!-- ════════════════════════════════════════════════════════ -->
<div class="as-view-panel kpi-view-panel d-none" data-mode="accordion" id="kpi-accordion-panel">
    <div class="accordion" id="kpisAccordion">
        <?php $first = true; ?>
        <?php foreach ($groupedKpis as $oid => $group): ?>
            <?php
            $o          = $group['objective'];
            $pColor     = $o->perspective_color ?: '#4f46e5';
            $pIcon      = $o->perspective_icon  ?: 'layers';
            $kpiCount   = count($group['kpis']);
            $totalWt    = array_sum(array_map(fn($k) => (float)$k->weight, $group['kpis']));
            ?>
            <div class="accordion-item border-0 shadow-sm rounded-4 mb-3 overflow-hidden objective-group" data-objective-id="<?= esc($oid) ?>">
                <h2 class="accordion-header">
                    <button class="accordion-button <?= !$first ? 'collapsed' : '' ?> bg-white fw-bold px-4 py-3 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#kpi-collapse-<?= esc($oid) ?>">
                        <div class="d-flex align-items-center gap-3 w-100">
                            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:<?= esc($pColor) ?>20;color:<?= esc($pColor) ?>;">
                                <i data-lucide="<?= esc($pIcon) ?>" style="width:20px;height:20px;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <span class="fw-bold"><?= esc($o->name) ?></span>
                                <span class="badge bg-light text-secondary border rounded-pill ms-2"><?= esc($o->code) ?></span>
                                <div class="small text-muted"><?= esc($o->perspective_name) ?></div>
                            </div>
                            <div class="d-flex align-items-center gap-3 me-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                                    <?= $kpiCount ?> KPI<?= $kpiCount != 1 ? 's' : '' ?>
                                </span>
                                <span class="text-muted small fw-semibold"><?= number_format($totalWt, 1) ?>% total</span>
                            </div>
                        </div>
                    </button>
                </h2>
                <div id="kpi-collapse-<?= esc($oid) ?>" class="accordion-collapse collapse <?= $first ? 'show' : '' ?>" data-bs-parent="#kpisAccordion">
                    <div class="accordion-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th style="width:40px;"></th>
                                        <th><?= lang('Bsc.kpiName') ?></th>
                                        <th><?= lang('Bsc.unit') ?></th>
                                        <th><?= lang('Bsc.polarity') ?></th>
                                        <th style="min-width:120px;"><?= lang('Bsc.weight') ?></th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="kpi-tbody" data-objective-id="<?= esc($oid) ?>">
                                    <?php foreach ($group['kpis'] as $kpi): ?>
                                        <tr data-id="<?= esc($kpi->id) ?>" data-objective="<?= esc($kpi->objective_id) ?>">
                                            <td class="text-center"><i class="fas fa-grip-vertical text-muted drag-handle"></i></td>
                                            <td>
                                                <div class="fw-semibold"><?= esc($kpi->name) ?></div>
                                                <div class="small text-muted"><?= esc(mb_strimwidth($kpi->description ?? '', 0, 60, '...')) ?></div>
                                            </td>
                                            <td><?= esc($kpi->unit ?? '—') ?></td>
                                            <td>
                                                <?php if ($kpi->polarity == 'higher_better'): ?>
                                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill"><?= lang('Bsc.higherBetter') ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger-subtle text-danger-emphasis rounded-pill"><?= lang('Bsc.lowerBetter') ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="progress flex-grow-1" style="height:6px;">
                                                        <div class="progress-bar" style="width:<?= min(100, (float)$kpi->weight) ?>%;background:<?= esc($pColor) ?>;"></div>
                                                    </div>
                                                    <span class="fw-bold small"><?= number_format((float)$kpi->weight, 1) ?>%</span>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($kpi->is_active): ?>
                                                    <span class="badge bg-success rounded-pill px-3 py-2"><?= lang('Bsc.active') ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary rounded-pill px-3 py-2"><?= lang('Bsc.inactive') ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown"></button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-kpi-show', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.show') ?></a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-kpi-edit', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.edit') ?></a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-kpi-delete', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.delete') ?></a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php $first = false; ?>
        <?php endforeach; ?>
    </div>
</div>

<?php endif; ?>

<!-- ── KPIs JavaScript ──────────────────────────────────── -->
<script>
(function () {
    var kpiCurrentMode = localStorage.getItem('bsc_kpi_view_mode') || 'table';
    var kpiTable       = null;

    function applyKpiViewMode(mode) {
        document.querySelectorAll('.kpi-view-panel').forEach(function (el) { el.classList.toggle('d-none', el.dataset.mode !== mode); });
        document.getElementById('kpi-view-table-btn')?.classList.toggle('active', mode === 'table');
        document.getElementById('kpi-view-accordion-btn')?.classList.toggle('active', mode === 'accordion');
        kpiCurrentMode = mode;
    }

    document.getElementById('kpi-view-table-btn')?.addEventListener('click', function () { localStorage.setItem('bsc_kpi_view_mode', 'table'); applyKpiViewMode('table'); });
    document.getElementById('kpi-view-accordion-btn')?.addEventListener('click', function () { localStorage.setItem('bsc_kpi_view_mode', 'accordion'); applyKpiViewMode('accordion'); });

    $(document).ready(function () {
        if ($('#bsc-kpis-table').length) {
            kpiTable = $('#bsc-kpis-table').DataTable({ searching: true, dom: 'lrtip', autoWidth: false, pageLength: 10, responsive: false, lengthChange: false, order: [], columnDefs: [{ orderable: false, targets: [0, 8] }] });
        }

        $('#kpis-search').on('keyup', function () {
            var term = this.value;
            if (kpiCurrentMode === 'table' && kpiTable) {
                kpiTable.search(term).draw();
            } else {
                var termLower = term.toLowerCase().trim();
                document.querySelectorAll('#kpi-accordion-panel .objective-group').forEach(function (group) {
                    var hasMatch = false;
                    group.querySelectorAll('tbody tr').forEach(function (row) {
                        var match = row.textContent.toLowerCase().includes(termLower);
                        row.style.display = match ? '' : 'none';
                        if (match) hasMatch = true;
                    });
                    group.style.display = (hasMatch || termLower === '') ? '' : 'none';
                    if (termLower !== '' && hasMatch) {
                        var collapseEl = group.querySelector('.accordion-collapse');
                        if (collapseEl && !collapseEl.classList.contains('show')) bootstrap.Collapse.getOrCreateInstance(collapseEl).show();
                    }
                });
            }
        });

        var kpiTbody = document.querySelector('#bsc-kpis-table tbody');
        if (kpiTbody) { Sortable.create(kpiTbody, { handle: '.drag-handle', animation: 150, ghostClass: 'sort-ghost', onEnd: saveKpiOrder }); }

        document.querySelectorAll('.kpi-tbody').forEach(function (tb) { Sortable.create(tb, { handle: '.drag-handle', animation: 150, ghostClass: 'sort-ghost', onEnd: saveKpiOrder }); });

        applyKpiViewMode(kpiCurrentMode);
    });

    function getGlobalKpiOrder() {
        var ids = [];
        if (kpiCurrentMode === 'table') {
            document.querySelectorAll('#bsc-kpis-table tbody tr[data-id]').forEach(function (tr) { ids.push(tr.getAttribute('data-id')); });
        } else {
            document.querySelectorAll('#kpi-accordion-panel .kpi-tbody').forEach(function (tb) {
                tb.querySelectorAll('tr[data-id]').forEach(function (tr) { ids.push(tr.getAttribute('data-id')); });
            });
        }
        return ids;
    }

    function syncKpiViews(ids) {
        var objMap = {};
        document.querySelectorAll('tr[data-id]').forEach(function(tr) { objMap[tr.getAttribute('data-id')] = tr.getAttribute('data-objective'); });

        // Sync Accordion
        document.querySelectorAll('.kpi-tbody').forEach(function(tb) {
            var oid = tb.getAttribute('data-objective-id');
            var filteredIds = ids.filter(function(id) { return objMap[id] == oid; });
            var rowMap = {};
            tb.querySelectorAll('tr[data-id]').forEach(function(tr) { rowMap[tr.getAttribute('data-id')] = tr; });
            tb.innerHTML = '';
            filteredIds.forEach(function(id) { if (rowMap[id]) tb.appendChild(rowMap[id]); });
        });

        // Sync Table
        if (kpiTable) {
            var nodes = kpiTable.rows().nodes().to$();
            var tableRowMap = {};
            nodes.each(function() { var id = $(this).data('id'); if (id) { tableRowMap[id.toString()] = $(this); } });
            kpiTable.clear();
            ids.forEach(function(id) { var rowId = id.toString(); if (tableRowMap[rowId]) { kpiTable.row.add(tableRowMap[rowId]); } });
            kpiTable.draw(false);
        }
    }

    function saveKpiOrder() {
        var ids = getGlobalKpiOrder();
        syncKpiViews(ids);

        fetch('<?= url_to("bsc-kpi-reorder") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', '<?= csrf_token() ?>': '<?= csrf_hash() ?>' },
            body: JSON.stringify({ ids: ids })
        })
        .then(function (r) { return r.json(); })
        .then(function (data) { /* success */ })
        .catch(function (err) { console.error('Reorder failed:', err); });
    }
})();
</script>