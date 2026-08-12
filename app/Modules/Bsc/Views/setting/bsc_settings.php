<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<style>
    @import url('https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css');

    /* ── Minimalist UI/UX: Flat, Clean, Soft Hierarchy ── */

    .persp-accordion .accordion-item {
        border: 1px solid #e9ecef;
        border-radius: 12px !important;
        margin-bottom: 1.25rem;
        background: #fff;
    }
    .persp-accordion .accordion-button {
        font-weight: 600;
        padding: 1.25rem 1.5rem;
        background: #fff;
        transition: background 0.2s ease;
        border-radius: 12px;
    }
    .persp-accordion .accordion-button:hover { background: #fcfcfd; }
    .persp-accordion .accordion-button:not(.collapsed) {
        background: #fff; color: var(--bs-body-color); box-shadow: none;
        border-radius: 12px 12px 0 0;
    }
    .persp-accordion .accordion-button:focus { box-shadow: none; }
    .persp-accordion .accordion-body {
        padding: 1.5rem;
        background: #fafbfc;
        border-radius: 0 0 12px 12px;
    }

    .obj-accordion .accordion-item {
        border: 1px solid #f1f3f5;
        border-radius: 10px !important;
        margin-bottom: 1rem;
        background: #fff;
    }
    .obj-accordion .accordion-button {
        padding: 1rem 1.25rem;
        background: #fff;
        font-weight: 600;
        font-size: 15px;
        border-radius: 10px;
    }
    .obj-accordion .accordion-button:hover { background: #fcfcfd; }
    .obj-accordion .accordion-button:not(.collapsed) {
        background: #fdfdff; color: var(--bs-body-color);
        border-radius: 10px 10px 0 0;
    }
    .obj-accordion .accordion-body {
        padding: 1.25rem;
        background: #fff;
        border-top: 1px solid #f1f3f5;
        border-radius: 0 0 10px 10px;
    }

    .kpi-accordion .accordion-item {
        border: 1px solid #f1f3f5;
        border-left: 3px solid #e0e6ed;
        border-radius: 0 8px 8px 0 !important;
        margin-bottom: 0.75rem;
        background: #fdfdff;
    }
    .kpi-accordion .accordion-item:hover { border-left-color: #adb5bd; }
    .kpi-accordion .accordion-button {
        padding: 0.75rem 1.25rem;
        background: transparent;
        font-weight: 500;
        font-size: 14px;
        border-radius: 0 8px 0 0;
    }
    .kpi-accordion .accordion-button:not(.collapsed) {
        background: #fff; color: var(--bs-body-color);
    }
    .kpi-accordion .accordion-body {
        padding: 1.25rem;
        background: #fff;
        border-top: 1px solid #f1f3f5;
        border-radius: 0 0 0 8px;
    }

    .drag-handle { color: #dee2e6; cursor: grab; width: 32px; text-align: center; transition: color 0.2s; }
    .drag-handle:hover { color: #adb5bd; }
    .drag-handle:active { cursor: grabbing; }
    .sort-ghost { opacity: 0.4; background: #f8f9fa !important; border-radius: 8px; }

    .mini-progress { height: 4px; border-radius: 2px; background: #e9ecef; overflow: hidden; min-width: 60px; }
    .mini-progress .bar { height: 100%; border-radius: 2px; }

    .empty-state-box {
        border: 2px dashed #e9ecef;
        border-radius: 12px;
        padding: 2rem 1rem;
        text-align: center;
        background: #fafbfc;
    }

    .dropdown-menu { z-index: 1050; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e9ecef; }

    /* ── Threshold cards ── */
    .threshold-card {
        border: 1px solid #e9ecef;
        border-radius: 14px;
        background: #fff;
        overflow: hidden;
        position: relative;
    }
    .threshold-card:hover {
        transform: translateY(-2px);
       
    }
    .threshold-card .threshold-bar {
        height: 6px;
        width: 100%;
    }
    .threshold-card .threshold-body {
        padding: 1.25rem 1.5rem;
    }

    /* ── DataTables custom tweaks ── */
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 0.375rem 0.75rem;
        font-size: 14px;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.15);
    }
    
    /* ── Threshold Table (refined) ── */
    .threshold-table-wrap {
        overflow: hidden;
        background: #fff;
    }

    #thresholdsTable {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    #thresholdsTable thead th {
        background: #fafbfc;
        border-bottom: 1px solid #e9ecef;
        padding: 0.95rem 1.25rem;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #6c757d;
        white-space: nowrap;
    }

    #thresholdsTable tbody td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f3f5;
        vertical-align: middle;
    }

    #thresholdsTable tbody tr:last-child td {
        border-bottom: none;
    }

    #thresholdsTable tbody tr {
        transition: background 0.15s ease, box-shadow 0.15s ease;
        position: relative;
    }

    #thresholdsTable tbody tr:hover {
        background: #fcfcfd;
    }

    #thresholdsTable tbody tr:hover .drag-handle {
        color: #adb5bd;
    }

    .td-drag {
        border-left: 3px solid transparent;
        transition: border-color 0.15s ease;
    }

    #thresholdsTable tbody tr:hover .td-drag {
        border-left-color: var(--thr-color, #adb5bd);
    }

    .td-drag .drag-handle {
        color: #dee2e6;
        cursor: grab;
        transition: color 0.2s;
        font-size: 13px;
    }

    .td-drag .drag-handle:active { cursor: grabbing; }

    .color-dot {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        flex-shrink: 0;
        box-shadow: 0 0 0 3px rgba(255,255,255,0.6), 0 0 0 4px rgba(0,0,0,0.06);
    }

    .threshold-code {
        background: #f8f9fa;
        color: #495057;
        padding: 0.3rem 0.65rem;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 500;
        border: 1px solid #e9ecef;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
    }

    .operator-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 44px;
        padding: 0.3rem 0.85rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13px;
        background: var(--thr-bg, rgba(107,114,128,0.12));
        color: var(--thr-color, #6b7280);
        border: 1px solid var(--thr-border, rgba(107,114,128,0.25));
    }

    .color-swatch {
        width: 24px;
        height: 24px;
        border-radius: 7px;
        border: 1px solid rgba(0,0,0,0.08);
        flex-shrink: 0;
        box-shadow: inset 0 0 0 2px rgba(255,255,255,0.5);
    }

    .color-hex {
        font-size: 12px;
        color: #6c757d;
        font-weight: 500;
        text-transform: lowercase;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
    }

    .order-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #f8f9fa;
        color: #495057;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #e9ecef;
    }

    .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: transparent;
        color: #6c757d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
        cursor: pointer;
    }

    .btn-icon:hover {
        background: #f1f3f5;
        color: #495057;
    }

    .thr-dropdown .dropdown-item {
        font-size: 13.5px;
        padding: 0.55rem 1rem;
        display: flex;
        align-items: center;
        border-radius: 6px;
        margin: 0 0.35rem;
        transition: background 0.12s;
    }

    .thr-dropdown .dropdown-item i[data-lucide] {
        margin-right: 0.6rem;
        flex-shrink: 0;
    }
</style>

<x-page-head>
    <x-module-title><h2><?= lang('Bsc.title') ?></h2></x-module-title>
</x-page-head>

<div id="bscFormAlerts"></div>

<x-admin-box>
    <!-- ════════════════════════════════════════════════════════ -->
    <!-- TAB NAVIGATION                                            -->
    <!-- ════════════════════════════════════════════════════════ -->
    <ul class="nav nav-underline mb-4" id="bscSettingsTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-medium text-dark" id="scorecard-tab"
                    data-bs-toggle="tab" data-bs-target="#scorecard-panel"
                    type="button" role="tab"
                    aria-controls="scorecard-panel" aria-selected="true">
                <i data-lucide="layers" class="me-2 icon-sm text-dark"></i>
                <?= lang('Bsc.tabScorecard') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-medium text-dark" id="thresholds-tab"
                data-bs-toggle="tab" data-bs-target="#thresholds-panel"
                type="button" role="tab" aria-controls="thresholds-panel" aria-selected="false">
                <i data-lucide="sliders-horizontal" class="me-2 icon-sm text-dark"></i>
                <?= lang('Bsc.tabThresholds') ?>
                
            </button>
        </li>
    </ul>

    <div class="tab-content pt-2">

        <!-- ════════════════════════════════════════════════════════ -->
        <!-- TAB 1: SCORECARD (Perspectives / Objectives / KPIs)      -->
        <!-- ════════════════════════════════════════════════════════ -->
        <div class="tab-pane fade show active" id="scorecard-panel" role="tabpanel" aria-labelledby="scorecard-tab" tabindex="0">

            <!-- Toolbar -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div class="d-flex align-items-center gap-3" style="flex:1 1 300px;">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="search" id="bsc-search" class="form-control border-start-0 bg-white" placeholder="<?= lang('Bsc.searchBsc') ?>">
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 ms-auto">
                    <?php if (isset($totalWeight)): ?>
                        <div class="text-end d-none d-md-block">
                            <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 10px; letter-spacing: 0.5px;"><?= lang('Bsc.totalWeight') ?></small>
                            <span class="badge <?= $totalWeight >= 100 ? 'bg-success-subtle text-success-emphasis' : 'bg-warning-subtle text-warning-emphasis' ?> rounded-pill px-3 py-2 fw-bold fs-6">
                                <?= number_format($totalWeight, 1) ?>%
                            </span>
                        </div>
                    <?php endif; ?>
                    <button class="btn btn-primary rounded-pill d-flex align-items-center px-4 py-2 fw-semibold"
                        hx-get="<?= url_to('bsc-perspective-add') ?>"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i data-lucide="plus" class="icon-sm me-2"></i>
                        <span><?= lang('Bsc.addPerspective') ?></span>
                    </button>
                </div>
            </div>

            <?php if (empty($groupedObjectives)): ?>
                <div class="empty-state-box py-5">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width:80px;height:80px;">
                        <i data-lucide="layers" style="width:36px;height:36px;color:#ced4da;"></i>
                    </div>
                    <h4 class="fw-bold mb-2"><?= lang('Bsc.noPerspectives') ?></h4>
                    <p class="text-muted mb-4"><?= lang('Bsc.startFirstPerspective') ?></p>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"
                        hx-get="<?= url_to('bsc-perspective-add') ?>"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i data-lucide="plus" class="icon-sm me-2"></i> <?= lang('Bsc.addPerspective') ?>
                    </button>
                </div>
            <?php else: ?>

            <div class="accordion persp-accordion" id="perspectivesAccordion">
                <?php $first = true; ?>
                <?php foreach ($groupedObjectives as $pid => $group): ?>
                    <?php
                    $p        = $group['perspective'];
                    $pColor   = $p->color ?: '#4f46e5';
                    $pIcon    = $p->icon  ?: 'layers';
                    $objs     = $group['objectives'];
                    $objCount = count($objs);
                    ?>
                    <div class="accordion-item perspective-item" data-id="<?= esc($pid) ?>">
                        <h2 class="accordion-header d-flex align-items-stretch m-0">
                            <button class="accordion-button <?= !$first ? 'collapsed' : '' ?> flex-grow-1 shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#persp-collapse-<?= esc($pid) ?>">
                                <i class="fas fa-grip-vertical drag-handle me-4 flex-shrink-0" onclick="event.stopPropagation();"></i>
                                <div class="rounded-3 d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width:42px;height:42px;background:<?= esc($pColor) ?>15;color:<?= esc($pColor) ?>;">
                                    <i data-lucide="<?= esc($pIcon) ?>" style="width:20px;height:20px;"></i>
                                </div>
                                <div class="d-flex flex-column flex-grow-1 min-w-0 me-3">
                                    <span class="fw-bold fs-5 text-truncate"><?= esc($p->name) ?></span>
                                    <span class="badge bg-light text-secondary border rounded-pill mt-1 align-self-start" style="font-size: 11px;"><?= esc($p->code) ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-4 flex-shrink-0 me-3">
                                    <div class="d-none d-lg-flex align-items-center gap-2" style="width: 120px;">
                                        <div class="mini-progress flex-grow-1">
                                            <div class="bar" style="width: <?= min(100, (float)$p->weight) ?>%; background:<?= esc($pColor) ?>;"></div>
                                        </div>
                                        <span class="fw-bold small" style="color:<?= esc($pColor) ?>; width: 45px;">
                                            <?= number_format((float)$p->weight, 1) ?>%
                                        </span>
                                    </div>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold">
                                        <?= $objCount ?> <?= lang('Bsc.tabObjectives') ?>
                                    </span>
                                </div>
                            </button>
                            <div class="dropdown me-4 flex-shrink-0 d-flex align-items-center" onclick="event.stopPropagation();">
                                <button class="btn btn-light btn-sm rounded-circle border-0 d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" style="width: 32px; height: 32px;">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                    <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-perspective-show', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.show') ?></a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-perspective-edit', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.edit') ?></a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-perspective-delete', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.delete') ?></a></li>
                                </ul>
                            </div>
                        </h2>
                        <div id="persp-collapse-<?= esc($pid) ?>" class="accordion-collapse collapse <?= $first ? 'show' : '' ?>" data-bs-parent="#perspectivesAccordion">
                            <div class="accordion-body">
                                <?php if (empty($objs)): ?>
                                    <div class="empty-state-box py-4">
                                        <i data-lucide="target" style="width:28px;height:28px;color:#ced4da;"></i>
                                        <h6 class="fw-bold mt-2"><?= lang('Bsc.noObjectives') ?></h6>
                                        <p class="text-muted small mb-3"><?= lang('Bsc.addStrategicObjectives') ?></p>
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold"
                                            hx-get="<?= url_to('bsc-objective-add') ?>?perspective_id=<?= esc($pid) ?>"
                                            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                            <i data-lucide="plus" class="icon-sm me-1"></i> <?= lang('Bsc.addObjective') ?>
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <div class="d-flex justify-content-end mb-3">
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold"
                                            hx-get="<?= url_to('bsc-objective-add') ?>?perspective_id=<?= esc($pid) ?>"
                                            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                            <i data-lucide="plus" class="icon-sm me-1"></i> <?= lang('Bsc.addObjective') ?>
                                        </button>
                                    </div>
                                    <div class="accordion obj-accordion" id="obj-acc-<?= esc($pid) ?>">
                                        <?php foreach ($objs as $oid => $obj_data): ?>
                                            <?php $obj = $obj_data['data']; ?>
                                            <?php $kpis = $obj_data['kpis']; ?>
                                            <div class="accordion-item objective-item" data-id="<?= esc($obj->id) ?>">
                                                <h2 class="accordion-header d-flex align-items-stretch m-0">
                                                    <button class="accordion-button collapsed flex-grow-1 shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#obj-collapse-<?= esc($obj->id) ?>">
                                                        <i class="fas fa-grip-vertical drag-handle me-3 flex-shrink-0" onclick="event.stopPropagation();"></i>
                                                        <i data-lucide="target" class="me-3 text-muted flex-shrink-0" style="width:18px;height:18px;"></i>
                                                        <div class="d-flex align-items-center flex-grow-1 min-w-0 me-3">
                                                            <span class="fw-semibold text-truncate"><?= esc($obj->name) ?></span>
                                                            <?php if ($obj->code): ?>
                                                                <span class="badge bg-light text-secondary border rounded-pill ms-2 flex-shrink-0" style="font-size: 11px;"><?= esc($obj->code) ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                                            <div class="d-none d-md-flex align-items-center gap-2" style="width: 100px;">
                                                                <div class="mini-progress flex-grow-1">
                                                                    <div class="bar bg-secondary" style="width: <?= min(100, (float)$obj->weight) ?>%;"></div>
                                                                </div>
                                                                <span class="fw-bold small text-muted" style="width: 40px;">
                                                                    <?= number_format((float)$obj->weight, 1) ?>%
                                                                </span>
                                                            </div>
                                                            <?php if ($obj->is_active): ?>
                                                                <span class="badge bg-success rounded-pill px-2 py-1 d-none d-md-inline" style="font-size: 11px;"><?= lang('Bsc.active') ?></span>
                                                            <?php else: ?>
                                                                <span class="badge bg-secondary rounded-pill px-2 py-1 d-none d-md-inline" style="font-size: 11px;"><?= lang('Bsc.inactive') ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </button>
                                                    <div class="dropdown me-3 flex-shrink-0 d-flex align-items-center" onclick="event.stopPropagation();">
                                                        <button class="btn btn-light btn-sm rounded-circle border-0 d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" style="width: 28px; height: 28px;">
                                                            <i class="fas fa-ellipsis-v" style="font-size: 12px;"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                            <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-objective-show', $obj->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.show') ?></a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-objective-edit', $obj->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.edit') ?></a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-objective-delete', $obj->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.delete') ?></a></li>
                                                        </ul>
                                                    </div>
                                                </h2>
                                                <div id="obj-collapse-<?= esc($obj->id) ?>" class="accordion-collapse collapse" data-bs-parent="#obj-acc-<?= esc($pid) ?>">
                                                    <div class="accordion-body">
                                                        <div class="row mb-4">
                                                            <div class="col-md-8">
                                                                <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;"><?= lang('Bsc.description') ?></small>
                                                                <p class="text-muted small mb-0"><?= esc($obj->description ?: lang('Bsc.noDescription')) ?></p>
                                                            </div>
                                                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold"
                                                                    hx-get="<?= url_to('bsc-kpi-add') ?>?objective_id=<?= esc($obj->id) ?>"
                                                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                    <i data-lucide="plus" class="icon-sm me-1"></i> <?= lang('Bsc.addKpi') ?>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <?php if (empty($kpis)): ?>
                                                            <div class="empty-state-box py-3">
                                                                <i data-lucide="trending-up" style="width:24px;height:24px;color:#ced4da;"></i>
                                                                <p class="text-muted small mt-2 mb-0"><?= lang('Bsc.noKpis') ?></p>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="accordion kpi-accordion" id="kpi-acc-<?= esc($obj->id) ?>">
                                                                <?php foreach ($kpis as $kpi): ?>
                                                                    <div class="accordion-item kpi-item" data-id="<?= esc($kpi->id) ?>">
                                                                        <h2 class="accordion-header d-flex align-items-stretch m-0">
                                                                            <button class="accordion-button collapsed flex-grow-1 shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#kpi-collapse-<?= esc($kpi->id) ?>">
                                                                                <i class="fas fa-grip-vertical drag-handle me-3 flex-shrink-0" onclick="event.stopPropagation();"></i>
                                                                                <i data-lucide="activity" class="me-3 text-muted flex-shrink-0" style="width:16px;height:16px;"></i>
                                                                                <div class="d-flex align-items-center flex-grow-1 min-w-0 me-3">
                                                                                    <span class="fw-semibold text-truncate"><?= esc($kpi->name) ?></span>
                                                                                    <?php if ($kpi->code): ?>
                                                                                        <span class="badge bg-light text-secondary border rounded-pill ms-2 flex-shrink-0" style="font-size: 10px;"><?= esc($kpi->code) ?></span>
                                                                                    <?php endif; ?>
                                                                                </div>
                                                                                <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                                                                    <?php if ($kpi->polarity == 'higher_better'): ?>
                                                                                        <span class="badge bg-success-subtle text-success-emphasis rounded-pill d-none d-sm-inline" style="font-size: 11px;">
                                                                                            <i data-lucide="trending-up" style="width:12px;height:12px;"></i> <?= lang('Bsc.higherBetter') ?>
                                                                                        </span>
                                                                                    <?php else: ?>
                                                                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill d-none d-sm-inline" style="font-size: 11px;">
                                                                                            <i data-lucide="trending-down" style="width:12px;height:12px;"></i> <?= lang('Bsc.lowerBetter') ?>
                                                                                        </span>
                                                                                    <?php endif; ?>
                                                                                    <span class="fw-bold small text-muted" style="width: 40px; text-align: right;">
                                                                                        <?= number_format((float)$kpi->weight, 1) ?>%
                                                                                    </span>
                                                                                </div>
                                                                            </button>
                                                                            <div class="dropdown me-3 flex-shrink-0 d-flex align-items-center" onclick="event.stopPropagation();">
                                                                                <button class="btn btn-light btn-sm rounded-circle border-0 d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" style="width: 26px; height: 26px;">
                                                                                    <i class="fas fa-ellipsis-v" style="font-size: 11px;"></i>
                                                                                </button>
                                                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                                                    <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-kpi-show', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.show') ?></a></li>
                                                                                    <li><hr class="dropdown-divider"></li>
                                                                                    <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-kpi-edit', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.edit') ?></a></li>
                                                                                    <li><hr class="dropdown-divider"></li>
                                                                                    <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-kpi-delete', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.delete') ?></a></li>
                                                                                </ul>
                                                                            </div>
                                                                        </h2>
                                                                        <div id="kpi-collapse-<?= esc($kpi->id) ?>" class="accordion-collapse collapse" data-bs-parent="#kpi-acc-<?= esc($obj->id) ?>">
                                                                            <div class="accordion-body">
                                                                                <div class="row g-4 align-items-center">
                                                                                    <div class="col-md-4">
                                                                                        <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;"><?= lang('Bsc.unitOfMeasure') ?></small>
                                                                                        <span class="fw-semibold"><?= esc($kpi->unit ?: '—') ?></span>
                                                                                    </div>
                                                                                    <div class="col-md-8">
                                                                                        <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;"><?= lang('Bsc.description') ?></small>
                                                                                        <p class="text-muted mb-0 small"><?= esc($kpi->description ?: lang('Bsc.noDescription')) ?></p>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php $first = false; ?>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div><!-- /#scorecard-panel -->

        <!-- ════════════════════════════════════════════════════════ -->
        <!-- TAB 2: THRESHOLDS                                         -->
        <!-- ════════════════════════════════════════════════════════ -->
        <div class="tab-pane fade" id="thresholds-panel" role="tabpanel" aria-labelledby="thresholds-tab" tabindex="0">

            <!-- Toolbar -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div class="d-flex align-items-center gap-3" style="flex:1 1 300px;">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="search" id="thr-search" class="form-control border-start-0 bg-white" placeholder="Search thresholds...">
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <!-- View Toggle -->
                    <div class="btn-group" role="group" aria-label="View Toggle">
                        <button type="button" class="btn btn-outline-secondary active" id="viewTableBtn" title="Table View">
                            <i data-lucide="table" style="width:18px;height:18px;"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="viewCardBtn" title="Card View">
                            <i data-lucide="layout-grid" style="width:18px;height:18px;"></i>
                        </button>
                    </div>
                    <button class="btn btn-primary rounded-pill d-flex align-items-center px-4 py-2 fw-semibold"
                        hx-get="<?= url_to('bsc-threshold-add') ?>"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i data-lucide="plus" class="icon-sm me-2"></i>
                        <span><?= lang('Bsc.addThreshold') ?></span>
                    </button>
                </div>
            </div>

            <?php if (empty($thresholds)): ?>
                <div class="empty-state-box py-5">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width:80px;height:80px;">
                        <i data-lucide="sliders-horizontal" style="width:36px;height:36px;color:#ced4da;"></i>
                    </div>
                    <h4 class="fw-bold mb-2"><?= lang('Bsc.noThresholds') ?></h4>
                    <p class="text-muted mb-4"><?= lang('Bsc.startFirstThreshold') ?></p>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"
                        hx-get="<?= url_to('bsc-threshold-add') ?>"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i data-lucide="plus" class="icon-sm me-2"></i> <?= lang('Bsc.addThreshold') ?>
                    </button>
                </div>
            <?php else: ?>


                       
                
                <!-- Table View (Default) -->
                <div id="thresholdsTableView">
                    <div class="threshold-table-wrap">
                        <div class="table-responsive">
                            <table class="table align-middle" id="thresholdsTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="width: 52px;"></th>
                                        <th><?= lang('Bsc.label') ?: 'Label' ?></th>
                                        <th><?= lang('Bsc.condition') ?: 'Condition' ?></th>
                                        <th><?= lang('Bsc.color') ?: 'Color' ?></th>
                                        <th><?= lang('Bsc.sortOrder') ?></th>
                                        <th style="width: 80px; text-align: right;"><?= lang('Bsc.action') ?: 'Action' ?></th>
                                    </tr>
                                </thead>
                                <tbody id="thresholdsTableBody">
                                    <?php foreach ($thresholds as $threshold): ?>
                                        <?php
                                            $color = $threshold->color ?: '#6b7280';
                                            $cond  = $threshold->conditionText();
                                            $lbl   = $threshold->label ?: $cond;
                                        ?>
                                        <tr class="threshold-item" data-id="<?= esc($threshold->id) ?>"
                                            style="--thr-color: <?= esc($color) ?>; --thr-bg: <?= esc($color) ?>1f; --thr-border: <?= esc($color) ?>40;">
                                            <td class="td-drag">
                                                <i class="fas fa-grip-vertical drag-handle"></i>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="color-dot" style="background:<?= esc($color) ?>;"></span>
                                                    <span class="fw-semibold" style="font-size:14.5px;"><?= esc($lbl) ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <code class="threshold-code"><?= esc($cond) ?></code>
                                            </td>
                                          
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="color-swatch" style="background:<?= esc($color) ?>;"></span>
                                                    <code class="color-hex"><?= esc($color) ?></code>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="order-badge"><?= esc(($threshold->sort_order)+1) ?></span>
                                            </td>
                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown"></button>
                                                   <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-threshold-show', $threshold->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                               <?= lang('Bsc.show') ?>
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider mx-2"></li>
                                                        <li>
                                                            <a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-threshold-edit', $threshold->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                <?= lang('Bsc.edit') ?>
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider mx-2"></li>
                                                        <li>
                                                            <a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-threshold-delete', $threshold->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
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

                <!-- Card View (Alternative) -->
                <div id="thresholdsCardView" class="d-none">
                    <div class="row g-3" id="thresholdsGrid">
                        <?php foreach ($thresholds as $threshold): ?>
                            <?php
                                $color   = $threshold->color ?: '#6b7280';
                                $cond    = $threshold->conditionText();
                                $lbl     = $threshold->label ?: $cond;
                                $compVal = $threshold->comparisonValue();
                            ?>
                            <div class="col-md-6 col-xl-4 threshold-item" data-id="<?= esc($threshold->id) ?>">
                                <div class="threshold-card h-100">
                                    <div class="threshold-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div class="d-flex align-items-start gap-3">
                                                <i class="fas fa-grip-vertical drag-handle mt-2"></i>
                                                <div>
                                                    <div class="d-flex align-items-center gap-2 mb-1">
                                                        <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:<?= esc($color) ?>;"></span>
                                                        <span class="fw-bold fs-5"><?= esc($lbl) ?></span>
                                                    </div>
                                                    <code class="text-muted" style="font-size:13px;"><?= esc($cond) ?></code>
                                                </div>
                                            </div>
                                            <div class="dropdown flex-shrink-0">
                                                <button class="btn btn-light btn-sm rounded-circle border-0 d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" style="width: 30px; height: 30px;">
                                                    <i class="fas fa-ellipsis-v" style="font-size:12px;"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                    <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-threshold-show', $threshold->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.show') ?></a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-threshold-edit', $threshold->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.edit') ?></a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-threshold-delete', $threshold->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.delete') ?></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-3 pt-3" style="border-top:1px solid #f1f3f5;">
                                            <div>
                                                <small class="text-uppercase text-muted fw-bold d-block" style="font-size:10px;letter-spacing:0.5px;"><?= lang('Bsc.operator') ?></small>
                                                <span class="fw-bold" style="color:<?= esc($color) ?>;"><?= esc($threshold->operator) ?></span>
                                            </div>
                                            <div class="text-end">
                                                <small class="text-uppercase text-muted fw-bold d-block" style="font-size:10px;letter-spacing:0.5px;"><?= lang('Bsc.sortOrder') ?></small>
                                                <span class="badge bg-light text-secondary border rounded-pill">#<?= esc(($threshold->sort_order)+1) ?></span>
                                            </div>
                                        </div>
                                        <?php if ($threshold->description): ?>
                                            <p class="text-muted small mt-3 mb-0"><?= esc($threshold->description) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>

    </div>
</x-admin-box>

<div id="modals-container"></div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>
    lucide.createIcons();

    // ── View Toggle Logic ──
    const viewTableBtn = document.getElementById('viewTableBtn');
    const viewCardBtn = document.getElementById('viewCardBtn');
    const tableView = document.getElementById('thresholdsTableView');
    const cardView = document.getElementById('thresholdsCardView');

    if (viewTableBtn && viewCardBtn) {
        viewTableBtn.addEventListener('click', function() {
            tableView.classList.remove('d-none');
            cardView.classList.add('d-none');
            viewTableBtn.classList.add('active');
            viewCardBtn.classList.remove('active');
            lucide.createIcons();
        });

        viewCardBtn.addEventListener('click', function() {
            tableView.classList.add('d-none');
            cardView.classList.remove('d-none');
            viewTableBtn.classList.remove('active');
            viewCardBtn.classList.add('active');
            lucide.createIcons();
        });
    }

    // ── Initialize DataTable ──
    if (typeof $.fn.DataTable !== 'undefined' && $('#thresholdsTable').length) {
        var thrTable = $('#thresholdsTable').DataTable({
            paging: true,
            searching: true,
            info: true,
            dom: 'lrtip', // Hides the default DataTables search box
            order: [], // Keep custom sort order
            columnDefs: [
                { orderable: false} // Disable sorting on drag handle and actions
            ]
        });

        // Link the custom scorecard-style search bar to the DataTable
        $('#thr-search').on('keyup', function () {
            thrTable.search(this.value).draw();
        });
    }

    // ── Search: filter perspectives, objectives & KPIs ──────
    $('#bsc-search').on('keyup', function () {
        var term = this.value.toLowerCase().trim();

        document.querySelectorAll('.perspective-item').forEach(function (persp) {
            var perspNameEl = persp.querySelector('.persp-accordion .accordion-button .fw-bold');
            var perspName   = perspNameEl ? perspNameEl.textContent.toLowerCase() : '';
            var perspMatch  = perspName.includes(term);

            var hasObjMatch = false;
            persp.querySelectorAll('.objective-item').forEach(function (obj) {
                var objNameEl = obj.querySelector('.obj-accordion .accordion-button .fw-semibold');
                var objName   = objNameEl ? objNameEl.textContent.toLowerCase() : '';
                var objMatch  = objName.includes(term);

                var hasKpiMatch = false;
                obj.querySelectorAll('.kpi-item').forEach(function (kpi) {
                    var kpiText = kpi.textContent.toLowerCase();
                    var kpiMatch = kpiText.includes(term);
                    kpi.style.display = kpiMatch ? '' : 'none';
                    if (kpiMatch) hasKpiMatch = true;
                });

                var objShouldShow = objMatch || hasKpiMatch || term === '';
                obj.style.display = objShouldShow ? '' : 'none';
                if (objShouldShow) hasObjMatch = true;

                if (term !== '' && (hasKpiMatch || objMatch)) {
                    var objCollapse = obj.querySelector('.accordion-collapse');
                    if (objCollapse && !objCollapse.classList.contains('show')) {
                        bootstrap.Collapse.getOrCreateInstance(objCollapse).show();
                    }
                }
            });

            var perspShouldShow = perspMatch || hasObjMatch || term === '';
            persp.style.display = perspShouldShow ? '' : 'none';

            if (term !== '' && perspShouldShow) {
                var perspCollapse = persp.querySelector('.accordion-collapse');
                if (perspCollapse && !perspCollapse.classList.contains('show')) {
                    bootstrap.Collapse.getOrCreateInstance(perspCollapse).show();
                }
            }
        });
    });

    // ── Drag & drop: reorder Perspectives ─
    var mainAccordion = document.getElementById('perspectivesAccordion');
    if (mainAccordion) {
        Sortable.create(mainAccordion, {
            handle: '.perspective-item .drag-handle',
            animation: 150,
            ghostClass: 'sort-ghost',
            draggable: '.perspective-item',
            onEnd: function () { savePerspectiveOrder(); }
        });
    }

    // ── Drag & drop: reorder Objectives ─
    document.querySelectorAll('.obj-accordion').forEach(function (acc) {
        Sortable.create(acc, {
            handle: '.objective-item .drag-handle',
            animation: 150,
            ghostClass: 'sort-ghost',
            draggable: '.objective-item',
            onEnd: function () { saveObjectiveOrder(); }
        });
    });

    // ── Drag & drop: reorder KPIs ─
    document.querySelectorAll('.kpi-accordion').forEach(function (acc) {
        Sortable.create(acc, {
            handle: '.kpi-item .drag-handle',
            animation: 150,
            ghostClass: 'sort-ghost',
            draggable: '.kpi-item',
            onEnd: function () { saveKpiOrder(); }
        });
    });

    // ── Helper to sync view order between Table and Card views ──
    function syncViewOrder(sourceContainerId, targetContainerId) {
        var sourceItems = document.querySelectorAll(`#${sourceContainerId} .threshold-item`);
        var targetContainer = document.getElementById(targetContainerId);
        if (!targetContainer) return;
        sourceItems.forEach(function(item) {
            var id = item.getAttribute('data-id');
            var targetItem = document.querySelector(`#${targetContainerId} .threshold-item[data-id="${id}"]`);
            if (targetItem) {
                targetContainer.appendChild(targetItem);
            }
        });
    }

    // ── Drag & drop: reorder Thresholds (Table) ─
    var thresholdsTableBody = document.getElementById('thresholdsTableBody');
    if (thresholdsTableBody) {
        Sortable.create(thresholdsTableBody, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sort-ghost',
            draggable: 'tr',
            onEnd: function () { 
                syncViewOrder('thresholdsTableBody', 'thresholdsGrid');
                saveThresholdOrder(); 
            }
        });
    }

    // ── Drag & drop: reorder Thresholds (Cards) ─
    var thresholdsGrid = document.getElementById('thresholdsGrid');
    if (thresholdsGrid) {
        Sortable.create(thresholdsGrid, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sort-ghost',
            draggable: '.threshold-item',
            onEnd: function () { 
                syncViewOrder('thresholdsGrid', 'thresholdsTableBody');
                saveThresholdOrder(); 
            }
        });
    }

    function savePerspectiveOrder() {
        var ids = [];
        document.querySelectorAll('#perspectivesAccordion .perspective-item[data-id]').forEach(function (item) {
            ids.push(item.getAttribute('data-id'));
        });
        fetch('<?= url_to("bsc-perspective-reorder") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', '<?= csrf_token() ?>': '<?= csrf_hash() ?>' },
            body: JSON.stringify({ ids: ids })
        }).catch(function (err) { console.error('Perspective reorder failed:', err); });
    }

    function saveObjectiveOrder() {
        var ids = [];
        document.querySelectorAll('.obj-accordion .objective-item[data-id]').forEach(function (item) {
            ids.push(item.getAttribute('data-id'));
        });
        fetch('<?= url_to("bsc-objective-reorder") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', '<?= csrf_token() ?>': '<?= csrf_hash() ?>' },
            body: JSON.stringify({ ids: ids })
        }).catch(function (err) { console.error('Objective reorder failed:', err); });
    }

    function saveKpiOrder() {
        var ids = [];
        document.querySelectorAll('.kpi-accordion .kpi-item[data-id]').forEach(function (item) {
            ids.push(item.getAttribute('data-id'));
        });
        fetch('<?= url_to("bsc-kpi-reorder") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', '<?= csrf_token() ?>': '<?= csrf_hash() ?>' },
            body: JSON.stringify({ ids: ids })
        }).catch(function (err) { console.error('KPI reorder failed:', err); });
    }

    function saveThresholdOrder() {
        var ids = [];
        var isTableView = !document.getElementById('thresholdsTableView').classList.contains('d-none');
        var selector = isTableView ? '#thresholdsTableBody .threshold-item' : '#thresholdsGrid .threshold-item';
        document.querySelectorAll(selector).forEach(function (item) {
            ids.push(item.getAttribute('data-id'));
        });
        fetch('<?= url_to("bsc-threshold-reorder") ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', '<?= csrf_token() ?>': '<?= csrf_hash() ?>' },
            body: JSON.stringify({ ids: ids })
        }).catch(function (err) { console.error('Threshold reorder failed:', err); });
    }
</script>
<?php $this->endSection() ?>