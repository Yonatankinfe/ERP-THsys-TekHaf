<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<style>
    /* ── Minimalist UI/UX: Flat, Clean, Soft Hierarchy ── */
    
    /* Level 1: Perspectives */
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

    /* Level 2: Objectives */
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

    /* Level 3: KPIs */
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

    /* Drag handles */
    .drag-handle { color: #dee2e6; cursor: grab; width: 32px; text-align: center; transition: color 0.2s; }
    .drag-handle:hover { color: #adb5bd; }
    .drag-handle:active { cursor: grabbing; }
    .sort-ghost { opacity: 0.4; background: #f8f9fa !important; border-radius: 8px; }

    /* Custom subtle progress bar for weights */
    .mini-progress { height: 4px; border-radius: 2px; background: #e9ecef; overflow: hidden; min-width: 60px; }
    .mini-progress .bar { height: 100%; border-radius: 2px; }

    /* Empty State Styling */
    .empty-state-box { 
        border: 2px dashed #e9ecef; 
        border-radius: 12px; 
        padding: 2rem 1rem; 
        text-align: center; 
        background: #fafbfc; 
    }

    /* Ensure dropdowns sit above everything else */
    .dropdown-menu { z-index: 1050; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e9ecef; }
</style>

<x-page-head>
    <x-module-title><h2><?= lang('Bsc.title') ?></h2></x-module-title>
</x-page-head>

<div id="bscFormAlerts"></div>

<x-admin-box>
    <!-- ── Toolbar ─────────────────────────────────────────── -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center gap-3" style="flex:1 1 300px;">
            <div class="input-group input-group-lg">
                <span class="input-group-text bg-white border-end-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input type="search" id="bsc-search" class="form-control border-start-0 bg-white" placeholder="Search perspectives, objectives & KPIs...">
            </div>
        </div>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <?php if (isset($totalWeight)): ?>
                <div class="text-end d-none d-md-block">
                    <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 10px; letter-spacing: 0.5px;">Total Weight</small>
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
                <span>Add Perspective</span>
            </button>
        </div>
    </div>

    <?php if (empty($groupedObjectives)): ?>
        <!-- ── Empty: No perspectives ─────────────────────── -->
        <div class="empty-state-box py-5">
            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width:80px;height:80px;">
                <i data-lucide="layers" style="width:36px;height:36px;color:#ced4da;"></i>
            </div>
            <h4 class="fw-bold mb-2"><?= lang('Bsc.noPerspectives') ?></h4>
            <p class="text-muted mb-4">Start by creating your first BSC perspective to build your strategy map.</p>
            <button class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"
                hx-get="<?= url_to('bsc-perspective-add') ?>"
                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                <i data-lucide="plus" class="icon-sm me-2"></i> <?= lang('Bsc.add') ?> Perspective
            </button>
        </div>
    <?php else: ?>

    <!-- ════════════════════════════════════════════════════════ -->
    <!-- PERSPECTIVES ACCORDION                                    -->
    <!-- ════════════════════════════════════════════════════════ -->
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
                    <!-- Toggle Button -->
                    <button class="accordion-button <?= !$first ? 'collapsed' : '' ?> flex-grow-1 shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#persp-collapse-<?= esc($pid) ?>">
                        <i class="fas fa-grip-vertical drag-handle me-4 flex-shrink-0" onclick="event.stopPropagation();"></i>
                        <div class="rounded-3 d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width:42px;height:42px;background:<?= esc($pColor) ?>15;color:<?= esc($pColor) ?>;">
                            <i data-lucide="<?= esc($pIcon) ?>" style="width:20px;height:20px;"></i>
                        </div>
                        
                        <!-- Fixed structure for consistent spacing -->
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
                                <?= $objCount ?> Objectives
                            </span>
                        </div>
                    </button>
                    <!-- Actions -->
                    <div class="dropdown me-4 flex-shrink-0 d-flex align-items-center" onclick="event.stopPropagation();">
                        <button class="btn btn-light btn-sm rounded-circle border-0 d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" style="width: 32px; height: 32px;">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-perspective-show', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i data-lucide="eye" class="icon-sm me-2"></i><?= lang('Bsc.show') ?></a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-perspective-edit', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i data-lucide="pencil" class="icon-sm me-2"></i><?= lang('Bsc.edit') ?></a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-perspective-delete', $p->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i data-lucide="trash-2" class="icon-sm me-2"></i><?= lang('Bsc.delete') ?></a></li>
                        </ul>
                    </div>
                </h2>

                <div id="persp-collapse-<?= esc($pid) ?>" class="accordion-collapse collapse <?= $first ? 'show' : '' ?>" data-bs-parent="#perspectivesAccordion">
                    <div class="accordion-body">
                        
                        <?php if (empty($objs)): ?>
                            <div class="empty-state-box py-4">
                                <i data-lucide="target" style="width:28px;height:28px;color:#ced4da;"></i>
                                <h6 class="fw-bold mt-2">No objectives yet</h6>
                                <p class="text-muted small mb-3">Add strategic objectives to this perspective.</p>
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" 
                                    hx-get="<?= url_to('bsc-objective-add') ?>?perspective_id=<?= esc($pid) ?>" 
                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" 
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <i data-lucide="plus" class="icon-sm me-1"></i> Add Objective
                                </button>
                            </div>
                        <?php else: ?>
                            <!-- Add Objective Button -->
                            <div class="d-flex justify-content-end mb-3">
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" 
                                    hx-get="<?= url_to('bsc-objective-add') ?>?perspective_id=<?= esc($pid) ?>" 
                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" 
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <i data-lucide="plus" class="icon-sm me-1"></i> Add Objective
                                </button>
                            </div>

                            <!-- ════════════════════════════════════════════════════════ -->
                            <!-- NESTED OBJECTIVES ACCORDION                              -->
                            <!-- ════════════════════════════════════════════════════════ -->
                            <div class="accordion obj-accordion" id="obj-acc-<?= esc($pid) ?>">
                                <?php foreach ($objs as $oid => $obj_data): ?>
                                    <?php $obj = $obj_data['data']; ?>
                                    <?php $kpis = $obj_data['kpis']; ?>
                                    <div class="accordion-item objective-item" data-id="<?= esc($obj->id) ?>">
                                        <h2 class="accordion-header d-flex align-items-stretch m-0">
                                            <button class="accordion-button collapsed flex-grow-1 shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#obj-collapse-<?= esc($obj->id) ?>">
                                                <i class="fas fa-grip-vertical drag-handle me-3 flex-shrink-0" onclick="event.stopPropagation();"></i>
                                                <i data-lucide="target" class="me-3 text-muted flex-shrink-0" style="width:18px;height:18px;"></i>
                                                
                                                <!-- Fixed structure for consistent spacing -->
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
                                                        <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-2 py-1 d-none d-md-inline" style="font-size: 11px;"><?= lang('Bsc.active') ?></span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-2 py-1 d-none d-md-inline" style="font-size: 11px;"><?= lang('Bsc.inactive') ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </button>
                                            <div class="dropdown me-3 flex-shrink-0 d-flex align-items-center" onclick="event.stopPropagation();">
                                                <button class="btn btn-light btn-sm rounded-circle border-0 d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" style="width: 28px; height: 28px;">
                                                    <i class="fas fa-ellipsis-v" style="font-size: 12px;"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                    <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-objective-show', $obj->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i data-lucide="eye" class="icon-sm me-2"></i><?= lang('Bsc.show') ?></a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-objective-edit', $obj->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i data-lucide="pencil" class="icon-sm me-2"></i><?= lang('Bsc.edit') ?></a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-objective-delete', $obj->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i data-lucide="trash-2" class="icon-sm me-2"></i><?= lang('Bsc.delete') ?></a></li>
                                                </ul>
                                            </div>
                                        </h2>
                                        <div id="obj-collapse-<?= esc($obj->id) ?>" class="accordion-collapse collapse" data-bs-parent="#obj-acc-<?= esc($pid) ?>">
                                            <div class="accordion-body">
                                                <div class="row mb-4">
                                                    <div class="col-md-8">
                                                        <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Description</small>
                                                        <p class="text-muted small mb-0"><?= esc($obj->description ?: 'No description provided.') ?></p>
                                                    </div>
                                                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" 
                                                            hx-get="<?= url_to('bsc-kpi-add') ?>?objective_id=<?= esc($obj->id) ?>" 
                                                            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" 
                                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                            <i data-lucide="plus" class="icon-sm me-1"></i> Add KPI
                                                        </button>
                                                    </div>
                                                </div>

                                                <?php if (empty($kpis)): ?>
                                                    <div class="empty-state-box py-3">
                                                        <i data-lucide="trending-up" style="width:24px;height:24px;color:#ced4da;"></i>
                                                        <p class="text-muted small mt-2 mb-0">No KPIs defined for this objective yet.</p>
                                                    </div>
                                                <?php else: ?>
                                                    <!-- ════════════════════════════════════════════════════════ -->
                                                    <!-- NESTED KPI ACCORDION                                    -->
                                                    <!-- ════════════════════════════════════════════════════════ -->
                                                    <div class="accordion kpi-accordion" id="kpi-acc-<?= esc($obj->id) ?>">
                                                        <?php foreach ($kpis as $kpi): ?>
                                                            <div class="accordion-item kpi-item" data-id="<?= esc($kpi->id) ?>">
                                                                <h2 class="accordion-header d-flex align-items-stretch m-0">
                                                                    <button class="accordion-button collapsed flex-grow-1 shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#kpi-collapse-<?= esc($kpi->id) ?>">
                                                                        <i class="fas fa-grip-vertical drag-handle me-3 flex-shrink-0" onclick="event.stopPropagation();"></i>
                                                                        <i data-lucide="activity" class="me-3 text-muted flex-shrink-0" style="width:16px;height:16px;"></i>
                                                                        
                                                                        <!-- Fixed structure for consistent spacing -->
                                                                        <div class="d-flex align-items-center flex-grow-1 min-w-0 me-3">
                                                                            <span class="fw-semibold text-truncate"><?= esc($kpi->name) ?></span>
                                                                            <?php if ($kpi->code): ?>
                                                                                <span class="badge bg-light text-secondary border rounded-pill ms-2 flex-shrink-0" style="font-size: 10px;"><?= esc($kpi->code) ?></span>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                        
                                                                        <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                                                            <?php if ($kpi->polarity == 'higher_better'): ?>
                                                                                <span class="badge bg-success-subtle text-success-emphasis rounded-pill d-none d-sm-inline" style="font-size: 11px;">
                                                                                    <i data-lucide="trending-up" style="width:12px;height:12px;"></i> Higher
                                                                                </span>
                                                                            <?php else: ?>
                                                                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill d-none d-sm-inline" style="font-size: 11px;">
                                                                                    <i data-lucide="trending-down" style="width:12px;height:12px;"></i> Lower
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
                                                                            <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-kpi-show', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i data-lucide="eye" class="icon-sm me-2"></i><?= lang('Bsc.show') ?></a></li>
                                                                            <li><hr class="dropdown-divider"></li>
                                                                            <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-kpi-edit', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i data-lucide="pencil" class="icon-sm me-2"></i><?= lang('Bsc.edit') ?></a></li>
                                                                            <li><hr class="dropdown-divider"></li>
                                                                            <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-kpi-delete', $kpi->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i data-lucide="trash-2" class="icon-sm me-2"></i><?= lang('Bsc.delete') ?></a></li>
                                                                        </ul>
                                                                    </div>
                                                                </h2>
                                                                <div id="kpi-collapse-<?= esc($kpi->id) ?>" class="accordion-collapse collapse" data-bs-parent="#kpi-acc-<?= esc($obj->id) ?>">
                                                                    <div class="accordion-body">
                                                                        <div class="row g-4 align-items-center">
                                                                            <div class="col-md-4">
                                                                                <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Unit of Measure</small>
                                                                                <span class="fw-semibold"><?= esc($kpi->unit ?: '—') ?></span>
                                                                            </div>
                                                                            <div class="col-md-8">
                                                                                <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Description</small>
                                                                                <p class="text-muted mb-0 small"><?= esc($kpi->description ?: 'No description provided.') ?></p>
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
</x-admin-box>

<div id="modals-container"></div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    lucide.createIcons();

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

                // Auto expand objective if search matches inside it
                if (term !== '' && (hasKpiMatch || objMatch)) {
                    var objCollapse = obj.querySelector('.accordion-collapse');
                    if (objCollapse && !objCollapse.classList.contains('show')) {
                        bootstrap.Collapse.getOrCreateInstance(objCollapse).show();
                    }
                }
            });

            var perspShouldShow = perspMatch || hasObjMatch || term === '';
            persp.style.display = perspShouldShow ? '' : 'none';

            // Auto expand perspective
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
</script>
<?php $this->endSection() ?>