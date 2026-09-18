<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<style>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/setting/assets/css/list.css') ?>
</style>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/setting/assets/css/list.css') ?>

    .flatpickr-calendar { z-index: 2000 !important; }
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
         <li class="nav-item" role="presentation">
            <button class="nav-link fw-medium text-dark" id="periods-tab"
                data-bs-toggle="tab" data-bs-target="#periods-panel"
                type="button" role="tab" aria-controls="periods-panel" aria-selected="false">
                <i data-lucide="calendar-days" class="me-2 icon-sm text-dark"></i>
                <?= lang('Bsc.tabPeriods') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-medium text-dark" id="units-formulas-tab"
                data-bs-toggle="tab" data-bs-target="#units-formulas-panel"
                type="button" role="tab" aria-controls="units-formulas-panel" aria-selected="false">
                <i class="fas fa-calculator me-2 text-dark"></i>
                <?= lang('Bsc.tabUnitsFormulas') ?>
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
                                    <th style="width: 35%;"><?= lang('Bsc.label') ?: 'Label' ?></th>
                                    <th><?= lang('Bsc.condition') ?: 'Condition' ?></th>
                                    <th><?= lang('Bsc.color') ?: 'Color' ?></th>
                                    <th style="width: 70px; text-align: center;"><?= lang('Bsc.sortOrder') ?: 'Order' ?></th>
                                    <th style="width: 90px; text-align: right;"><?= lang('Bsc.action') ?: 'Action' ?></th>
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
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:<?= esc($color) ?>;"></span>
                                                    <span class="fw-bold fs-6 text-truncate"><?= esc($lbl) ?></span>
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
                                            <td class="text-center">
                                                <span class="order-badge"><?= esc((int)$threshold->sort_order + 1) ?></span>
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

        <!-- ════════════════════════════════════════════════════════ -->
        <!-- TAB 3: PERIODS                                          -->
        <!-- ════════════════════════════════════════════════════════ -->
        <div class="tab-pane fade" id="periods-panel" role="tabpanel" aria-labelledby="periods-tab" tabindex="0">

            <!-- Toolbar -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div class="d-flex align-items-center gap-3" style="flex:1 1 300px;">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="search" id="period-search" class="form-control border-start-0 bg-white" placeholder="<?= lang('Bsc.searchPeriods') ?: 'Search periods...' ?>">
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <!-- View Toggle -->
                    <div class="btn-group" role="group" aria-label="View Toggle">
                        <button type="button" class="btn btn-outline-secondary active" id="periodViewTableBtn" title="Table View">
                            <i class="fas fa-table" style="font-size:14px;"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="periodViewCardBtn" title="Card View">
                            <i class="fas fa-th-large" style="font-size:14px;"></i>
                        </button>
                    </div>
                    <button class="btn btn-primary rounded-pill d-flex align-items-center px-4 py-2 fw-semibold"
                        hx-get="<?= url_to('bsc-period-add') ?>"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-plus me-2"></i>
                        <span><?= lang('Bsc.addPeriod') ?></span>
                    </button>
                </div>
            </div>

            <?php if (empty($periods)): ?>
                <div class="empty-state-box py-5">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width:80px;height:80px;">
                        <i class="fas fa-calendar-times" style="font-size:36px;color:#ced4da;"></i>
                    </div>
                    <h4 class="fw-bold mb-2"><?= lang('Bsc.noPeriods') ?></h4>
                    <p class="text-muted mb-4"><?= lang('Bsc.startFirstPeriod') ?: 'Define the quarterly scoring periods to get started.' ?></p>
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"
                        hx-get="<?= url_to('bsc-period-add') ?>"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-plus me-2"></i> <?= lang('Bsc.addPeriod') ?>
                    </button>
                </div>
            <?php else: ?>

                <!-- Table View (Default) -->
                <div id="periodsTableView">
                    <div class="threshold-table-wrap">
                        <div class="table-responsive">
                            <table class="table align-middle" id="periodsTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="width: 52px;"></th>
                                        <th style="width: 70px; text-align: center;"><?= lang('Bsc.sortOrder') ?: 'Order' ?></th>
                                        <th><?= lang('Bsc.period') ?></th>
                                        <th style="width: 19%;"><?= lang('Bsc.startDate') ?></th>
                                        <th style="width: 19%;"><?= lang('Bsc.endDate') ?></th>
                                        <th style="width: 80px;"><?= lang('Bsc.duration') ?></th>
                                        <th style="width: 120px;"><?= lang('Bsc.status') ?></th>
                                        <th style="width: 90px; text-align: right;"><?= lang('Bsc.action') ?: 'Action' ?></th>
                                    </tr>
                                </thead>
                                <tbody id="periodsTableBody">
                                    <?php foreach ($periods as $period): ?>
                                        <tr class="period-item" data-id="<?= esc($period->id) ?>"
                                            data-search="<?= esc(mb_strtolower($period->name . ' ' . $period->yearLabel() . ' ' . ($period->description ?? ''))) ?>">
                                            <td class="td-drag">
                                                <i class="fas fa-grip-vertical drag-handle"></i>
                                            </td>
                                            <td class="text-center">
                                                <span class="order-badge"><?= (int) $period->sort_order + 1 ?></span>
                                            </td>
                                            <td style="max-width:240px;">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="fw-bold text-truncate"><?= esc($period->name) ?></span>
                                                    <?php if ($period->isCurrent()): ?>
                                                        <span class="badge bg-primary-subtle text-primary rounded-pill" style="font-size: 11px;"><?= lang('Bsc.currentPeriod') ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if ($period->description): ?>
                                                    <div class="text-muted small text-truncate"><?= esc($period->description) ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <!-- Gregorian + Ethiopian (andegna/calendar, rendered on the server) -->
                                            <td>
                                                <div class="small"><?= esc($period->start_date->format('M d, Y')) ?></div>
                                                <div class="text-muted" style="font-size:12px;"><?= esc($period->ethiopianStart()) ?></div>
                                            </td>
                                            <td>
                                                <div class="small"><?= esc($period->end_date->format('M d, Y')) ?></div>
                                                <div class="text-muted" style="font-size:12px;"><?= esc($period->ethiopianEnd()) ?></div>
                                            </td>
                                            <td class="small"><?= (int) $period->durationDays() ?></td>
                                            <td>
                                                <form class="d-inline" hx-post="<?= url_to('bsc-period-toggle', $period->id) ?>" hx-swap="innerHTML">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm rounded-pill fw-semibold px-3 <?= $period->is_active ? 'btn-success' : 'btn-outline-secondary' ?>">
                                                        <?= $period->is_active ? lang('Bsc.active') : lang('Bsc.inactive') ?>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button type="button"
                                                            class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                                                            data-bs-toggle="dropdown"
                                                            data-bs-strategy="fixed"
                                                            aria-expanded="false" aria-haspopup="true"
                                                            title="<?= lang('Bsc.actions') ?: 'Actions' ?>"
                                                            aria-label="<?= lang('Bsc.actions') ?: 'Actions' ?>"></button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                        <li>
                                                            <a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-period-show', $period->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                 <?= lang('Bsc.show') ?>
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider mx-2"></li>
                                                        <li>
                                                            <a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-period-edit', $period->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                <?= lang('Bsc.edit') ?>
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider mx-2"></li>
                                                        <li>
                                                            <a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-period-delete', $period->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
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
                <div id="periodsCardView" class="d-none">
                    <div class="row g-3" id="periodsGrid">
                        <?php foreach ($periods as $period): ?>
                            <div class="col-md-6 col-xl-4 period-item" data-id="<?= esc($period->id) ?>"
                                 data-search="<?= esc(mb_strtolower($period->name . ' ' . $period->yearLabel() . ' ' . ($period->description ?? ''))) ?>">
                                <div class="threshold-card h-100">
                                    <div class="threshold-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="d-flex align-items-start gap-3">
                                                <i class="fas fa-grip-vertical drag-handle mt-2"></i>
                                                <div>
                                                    <div class="d-flex align-items-center gap-2 mb-1">
                                                        <i class="fas fa-calendar-alt text-muted" style="font-size:14px;"></i>
                                                        <span class="fw-bold fs-5 text-truncate"><?= esc($period->name) ?></span>
                                                        <?php if ($period->isCurrent()): ?>
                                                            <span class="badge bg-primary-subtle text-primary rounded-pill" style="font-size:11px;"><?= lang('Bsc.currentPeriod') ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if ($period->yearLabel()): ?>
                                                        <span class="badge bg-light text-secondary border rounded-pill" style="font-size:11px;"><?= esc($period->yearLabel()) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="dropdown flex-shrink-0">
                                                <button type="button"
                                                        class="btn btn-light btn-sm rounded-circle border-0 d-flex align-items-center justify-content-center"
                                                        data-bs-toggle="dropdown"
                                                        data-bs-strategy="fixed"
                                                        aria-expanded="false" aria-haspopup="true"
                                                        title="<?= lang('Bsc.actions') ?: 'Actions' ?>"
                                                        aria-label="<?= lang('Bsc.actions') ?: 'Actions' ?>"
                                                        style="width:30px;height:30px;">
                                                    <i class="fas fa-ellipsis-v" style="font-size:12px;"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                    <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-period-show', $period->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Bsc.show') ?></a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-period-edit', $period->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"> <?= lang('Bsc.edit') ?></a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-period-delete', $period->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"> <?= lang('Bsc.delete') ?></a></li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="row g-2 mt-3 pt-3" style="border-top:1px solid #f1f3f5;">
                                            <div class="col-6">
                                                <small class="text-uppercase text-muted fw-bold d-block" style="font-size:10px;letter-spacing:0.5px;"><?= lang('Bsc.startDate') ?></small>
                                                <span class="fw-semibold small"><?= esc($period->start_date->format('M d, Y')) ?></span>
                                                <div class="text-muted" style="font-size:12px;"><?= esc($period->ethiopianStart()) ?></div>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-uppercase text-muted fw-bold d-block" style="font-size:10px;letter-spacing:0.5px;"><?= lang('Bsc.endDate') ?></small>
                                                <span class="fw-semibold small"><?= esc($period->end_date->format('M d, Y')) ?></span>
                                                <div class="text-muted" style="font-size:12px;"><?= esc($period->ethiopianEnd()) ?></div>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between mt-3 pt-3" style="border-top:1px solid #f1f3f5;">
                                            <div>
                                                <small class="text-uppercase text-muted fw-bold d-block" style="font-size:10px;letter-spacing:0.5px;"><?= lang('Bsc.duration') ?></small>
                                                <span class="fw-bold"><?= (int) $period->durationDays() ?> <?= lang('Bsc.days') ?></span>
                                            </div>
                                            <div class="text-end">
                                                <form class="d-inline" hx-post="<?= url_to('bsc-period-toggle', $period->id) ?>" hx-swap="innerHTML">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm rounded-pill fw-semibold px-3 <?= $period->is_active ? 'btn-success' : 'btn-outline-secondary' ?>">
                                                        <?= $period->is_active ? lang('Bsc.active') : lang('Bsc.inactive') ?>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <?php if ($period->description): ?>
                                            <p class="text-muted small mt-3 mb-0"><?= esc($period->description) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

                <!-- ════════════════════════════════════════════════════════ -->
        <!-- TAB 4: UNITS & FORMULAS                                 -->
        <!-- ════════════════════════════════════════════════════════ -->
        <div class="tab-pane fade" id="units-formulas-panel" role="tabpanel" aria-labelledby="units-formulas-tab" tabindex="0">

            <ul class="nav nav-pills mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#uf-units-pane" type="button" role="tab">
                        <i class="fas fa-ruler-combined me-1" style="font-size:12px;"></i> <?= lang('Bsc.units') ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#uf-formulas-pane" type="button" role="tab">
                        <i class="fas fa-square-root-alt me-1" style="font-size:12px;"></i> <?= lang('Bsc.formulas') ?>
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                <!-- ── UNITS ─────────────────────────────────── -->
                <div class="tab-pane fade show active" id="uf-units-pane" role="tabpanel" tabindex="0">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                        <div class="d-flex align-items-center gap-3" style="flex:1 1 260px;">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="unit-search" class="form-control border-start-0 bg-white" placeholder="<?= lang('Bsc.searchUnits') ?: 'Search units...' ?>">
                            </div>
                        </div>
                        <button class="btn btn-primary rounded-pill d-flex align-items-center px-4 py-2 fw-semibold ms-auto"
                            hx-get="<?= url_to('bsc-unit-add') ?>"
                            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <i class="fas fa-plus me-2"></i><span><?= lang('Bsc.addUnit') ?></span>
                        </button>
                    </div>

                    <?php if (empty($units)): ?>
                        <div class="empty-state-box py-5">
                            <i class="fas fa-ruler-combined" style="font-size:36px;color:#ced4da;"></i>
                            <h4 class="fw-bold mb-2 mt-2"><?= lang('Bsc.noUnits') ?></h4>
                            <p class="text-muted mb-4"><?= lang('Bsc.startFirstUnit') ?: 'Define the units of measure used by your KPIs.' ?></p>
                        </div>
                    <?php else: ?>
                        <div id="unitsTableView">
                            <div class="threshold-table-wrap">
                                <div class="table-responsive">
                                    <table class="table align-middle" id="unitsTable" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th style="width: 52px;"></th>
                                                <th style="width: 70px; text-align: center;"><?= lang('Bsc.sortOrder') ?: 'Order' ?></th>
                                                <th><?= lang('Bsc.unitName') ?></th>
                                                <th style="width: 100px;"><?= lang('Bsc.unitSymbol') ?></th>
                                                <th><?= lang('Bsc.description') ?></th>
                                                <th style="width: 120px;"><?= lang('Bsc.status') ?></th>
                                                <th style="width: 90px; text-align: right;"><?= lang('Bsc.action') ?: 'Action' ?></th>
                                            </tr>
                                        </thead>
                                        <tbody id="unitsTableBody">
                                            <?php foreach ($units as $unit): ?>
                                                <tr class="unit-item" data-id="<?= esc($unit->id) ?>"
                                                    data-search="<?= esc(mb_strtolower($unit->name . ' ' . $unit->symbol . ' ' . ($unit->description ?? ''))) ?>">
                                                    <td class="td-drag"><i class="fas fa-grip-vertical drag-handle"></i></td>
                                                    <td class="text-center"><span class="order-badge"><?= (int) $unit->sort_order + 1 ?></span></td>
                                                    <td><span class="fw-bold"><?= esc(ucfirst($unit->name)) ?></span></td>
                                                    <td><span class="badge bg-light text-secondary border rounded-pill"><?= esc($unit->symbol) ?></span></td>
                                                    <td class="small text-muted text-truncate" style="max-width:260px;"><?= esc($unit->description ?? '—') ?></td>
                                                    <td>
                                                        <form class="d-inline" hx-post="<?= url_to('bsc-unit-toggle', $unit->id) ?>" hx-swap="innerHTML">
                                                            <?= csrf_field() ?>
                                                            <button type="submit" class="btn btn-sm rounded-pill fw-semibold px-3 <?= $unit->is_active ? 'btn-success' : 'btn-outline-secondary' ?>">
                                                                <?= $unit->is_active ? lang('Bsc.active') : lang('Bsc.inactive') ?>
                                                            </button>
                                                        </form>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                                                                    data-bs-toggle="dropdown" data-bs-strategy="fixed"
                                                                    aria-expanded="false" aria-haspopup="true"
                                                                    title="<?= lang('Bsc.actions') ?: 'Actions' ?>"
                                                                    aria-label="<?= lang('Bsc.actions') ?: 'Actions' ?>"></button>
                                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                                <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-unit-show', $unit->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i class="fas fa-eye me-2 text-secondary" style="font-size:13px;"></i> <?= lang('Bsc.show') ?></a></li>
                                                                <li><hr class="dropdown-divider mx-2"></li>
                                                                <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-unit-edit', $unit->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i class="fas fa-pen me-2 text-primary" style="font-size:13px;"></i> <?= lang('Bsc.edit') ?></a></li>
                                                                <li><hr class="dropdown-divider mx-2"></li>
                                                                <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-unit-delete', $unit->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i class="fas fa-trash-alt me-2" style="font-size:13px;"></i> <?= lang('Bsc.delete') ?></a></li>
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
                    <?php endif; ?>
                </div>

                <!-- ── FORMULAS ───────────────────────────────── -->
                <div class="tab-pane fade" id="uf-formulas-pane" role="tabpanel" tabindex="0">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                        <div class="d-flex align-items-center gap-3" style="flex:1 1 260px;">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="formula-search" class="form-control border-start-0 bg-white" placeholder="<?= lang('Bsc.searchFormulas') ?: 'Search formulas...' ?>">
                            </div>
                        </div>
                        <button class="btn btn-primary rounded-pill d-flex align-items-center px-4 py-2 fw-semibold ms-auto"
                            hx-get="<?= url_to('bsc-formula-add') ?>"
                            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <i class="fas fa-plus me-2"></i><span><?= lang('Bsc.addFormula') ?></span>
                        </button>
                    </div>

                    <?php if (empty($formulas)): ?>
                        <div class="empty-state-box py-5">
                            <i class="fas fa-square-root-alt" style="font-size:36px;color:#ced4da;"></i>
                            <h4 class="fw-bold mb-2 mt-2"><?= lang('Bsc.noFormulas') ?></h4>
                            <p class="text-muted mb-4"><?= lang('Bsc.startFirstFormula') ?: 'Define the calculation formulas used by your KPIs.' ?></p>
                        </div>
                    <?php else: ?>
                        <div id="formulasTableView">
                            <div class="threshold-table-wrap">
                                <div class="table-responsive">
                                    <table class="table align-middle" id="formulasTable" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th style="width: 52px;"></th>
                                                <th style="width: 70px; text-align: center;"><?= lang('Bsc.sortOrder') ?: 'Order' ?></th>
                                                <th><?= lang('Bsc.formulaName') ?></th>
                                                <th><?= lang('Bsc.expression') ?></th>
                                                <th><?= lang('Bsc.variables') ?></th>
                                                <th style="width: 120px;"><?= lang('Bsc.status') ?></th>
                                                <th style="width: 90px; text-align: right;"><?= lang('Bsc.action') ?: 'Action' ?></th>
                                            </tr>
                                        </thead>
                                        <tbody id="formulasTableBody">
                                            <?php foreach ($formulas as $formula): ?>
                                                <tr class="formula-item" data-id="<?= esc($formula->id) ?>"
                                                    data-search="<?= esc(mb_strtolower($formula->name . ' ' . $formula->expression . ' ' . ($formula->description ?? ''))) ?>">
                                                    <td class="td-drag"><i class="fas fa-grip-vertical drag-handle"></i></td>
                                                    <td class="text-center"><span class="order-badge"><?= (int) $formula->sort_order + 1 ?></span></td>
                                                    <td><span class="fw-bold"><?= esc($formula->name) ?></span></td>
                                                    <td><code class="threshold-code"><?= esc($formula->expression) ?></code></td>
                                                    <td>
                                                        <?php foreach ($formula->variables() as $var): ?>
                                                            <span class="badge bg-primary-subtle text-primary rounded-pill me-1" style="font-size:11px;">{<?= esc($var) ?>}</span>
                                                        <?php endforeach; ?>
                                                    </td>
                                                    <td>
                                                        <form class="d-inline" hx-post="<?= url_to('bsc-formula-toggle', $formula->id) ?>" hx-swap="innerHTML">
                                                            <?= csrf_field() ?>
                                                            <button type="submit" class="btn btn-sm rounded-pill fw-semibold px-3 <?= $formula->is_active ? 'btn-success' : 'btn-outline-secondary' ?>">
                                                                <?= $formula->is_active ? lang('Bsc.active') : lang('Bsc.inactive') ?>
                                                            </button>
                                                        </form>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                                                                    data-bs-toggle="dropdown" data-bs-strategy="fixed"
                                                                    aria-expanded="false" aria-haspopup="true"
                                                                    title="<?= lang('Bsc.actions') ?: 'Actions' ?>"
                                                                    aria-label="<?= lang('Bsc.actions') ?: 'Actions' ?>"></button>
                                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                                <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-formula-show', $formula->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i class="fas fa-eye me-2 text-secondary" style="font-size:13px;"></i> <?= lang('Bsc.show') ?></a></li>
                                                                <li><hr class="dropdown-divider mx-2"></li>
                                                                <li><a class="dropdown-item" href="#" hx-get="<?= url_to('bsc-formula-edit', $formula->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i class="fas fa-pen me-2 text-primary" style="font-size:13px;"></i> <?= lang('Bsc.edit') ?></a></li>
                                                                <li><hr class="dropdown-divider mx-2"></li>
                                                                <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('bsc-formula-delete', $formula->id) ?>" hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><i class="fas fa-trash-alt me-2" style="font-size:13px;"></i> <?= lang('Bsc.delete') ?></a></li>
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
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<div id="modals-container"></div>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>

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
    var thrTable = null;
    if (typeof $.fn.DataTable !== 'undefined' && $('#thresholdsTable').length) {
        thrTable = $('#thresholdsTable').DataTable({
            paging: true,
            searching: true,
            info: true,
            dom: 'lrtip',
            order: [],
            autoWidth: false,               // ← stop DataTables from overriding your widths
            columnDefs: [
                { orderable: false, targets: [0, 5] },
                { width: '52px',  targets: 0 },
                { width: '70px',  targets: 4 },
                { width: '90px',  targets: 5 }
            ],
            drawCallback: function () {
                initThresholdTableDrag();
            }
        });

        $('#thr-search').on('keyup', function () {
            thrTable.search(this.value).draw();
        });
    }

    // ── Re-calculate widths when the Thresholds tab becomes visible ──
    var thresholdsTabBtn = document.getElementById('thresholds-tab');
    if (thresholdsTabBtn) {
        thresholdsTabBtn.addEventListener('shown.bs.tab', function () {
            if (thrTable) {
                thrTable.columns.adjust().draw();
            }
        });
    }

    // ── Search: filter perspectives, objectives & KPIs ──────
    $('#bsc-search').on('keyup', function () {
        var term = this.value.toLowerCase().trim();

        document.querySelectorAll('.perspective-item').forEach(function (persp) {
            var perspNameEl = persp.querySelector('.accordion-button .fw-bold');
            var perspName   = perspNameEl ? perspNameEl.textContent.toLowerCase() : '';
            var perspMatch  = perspName.includes(term);

            var hasObjMatch = false;
            persp.querySelectorAll('.objective-item').forEach(function (obj) {
                var objNameEl = obj.querySelector('.accordion-button .fw-semibold');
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
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sort-ghost',
            draggable: '.perspective-item',
            onEnd: function () { savePerspectiveOrder(); }
        });
    }

    // ── Drag & drop: reorder Objectives ─
    document.querySelectorAll('.obj-accordion').forEach(function (acc) {
        Sortable.create(acc, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sort-ghost',
            draggable: '.objective-item',
            onEnd: function () { saveObjectiveOrder(); }
        });
    });

    // ── Drag & drop: reorder KPIs ─
    document.querySelectorAll('.kpi-accordion').forEach(function (acc) {
        Sortable.create(acc, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sort-ghost',
            draggable: '.kpi-item',
            onEnd: function () { saveKpiOrder(); }
        });
    });

    // ── Drag & drop: reorder Thresholds (Table) ──
    // Wrapped in a function so it can be re-called after DataTables redraws
    var thresholdTableSortable = null;

    function initThresholdTableDrag() {
        var thresholdsTableBody = document.getElementById('thresholdsTableBody');
        if (!thresholdsTableBody) return;

        // Destroy previous instance if exists
        if (thresholdTableSortable) {
            thresholdTableSortable.destroy();
        }

        thresholdTableSortable = Sortable.create(thresholdsTableBody, {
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

    // Initialize on page load
    initThresholdTableDrag();

    // ── Drag & drop: reorder Thresholds (Cards) ─
    var thresholdsGrid = document.getElementById('thresholdsGrid');
    if (thresholdsGrid) {
        Sortable.create(thresholdsGrid, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sort-ghost',
            draggable: '.col-md-6',  // ← FIXED: match the actual card wrapper class
            onEnd: function () {
                syncViewOrder('thresholdsGrid', 'thresholdsTableBody');
                saveThresholdOrder();
            }
        });
    }

    // ── Helper to sync view order between Table and Card views ──
    function syncViewOrder(sourceContainerId, targetContainerId) {
        var sourceItems = document.querySelectorAll('#' + sourceContainerId + ' .threshold-item');
        var targetContainer = document.getElementById(targetContainerId);
        if (!targetContainer) return;
        sourceItems.forEach(function(item) {
            var id = item.getAttribute('data-id');
            var targetItem = document.querySelector('#' + targetContainerId + ' .threshold-item[data-id="' + id + '"]');
            if (targetItem) {
                targetContainer.appendChild(targetItem);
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

        // ── Search: filter periods ──────────────────────────────
    $('#period-search').on('keyup', function () {
        var term = this.value.toLowerCase().trim();
        document.querySelectorAll('#periodsTableBody tr').forEach(function (row) {
            var haystack = row.getAttribute('data-search') || row.textContent.toLowerCase();
            row.style.display = (term === '' || haystack.includes(term)) ? '' : 'none';
        });
    });


        /* ── Units & Formulas: search + drag ordering ── */
    function saveUfOrder(url, ids) {
        $.ajax({
            url: url, type: 'POST', contentType: 'application/json', dataType: 'json',
            data: JSON.stringify({ ids: ids }),
            headers: { 'X-CSRF-TOKEN': '<?= csrf_hash() ?>' }
        });
    }

    function initUfTableDrag(tbodyId, url) {
        var tbody = document.getElementById(tbodyId);
        if (!tbody || tbody.dataset.sortableInit === '1') return;
        tbody.dataset.sortableInit = '1';

        Sortable.create(tbody, {
            handle: '.drag-handle', animation: 150, ghostClass: 'sort-ghost',
            onEnd: function () {
                saveUfOrder(url, Array.from(tbody.querySelectorAll('tr')).map(function (r) {
                    return r.getAttribute('data-id');
                }));
            }
        });
    }

    if (typeof Sortable !== 'undefined') {
        initUfTableDrag('unitsTableBody', '<?= url_to('bsc-unit-reorder') ?>');
        initUfTableDrag('formulasTableBody', '<?= url_to('bsc-formula-reorder') ?>');
    }

    $('#unit-search').on('keyup', function () {
        var term = this.value.toLowerCase().trim();
        document.querySelectorAll('#unitsTableBody tr').forEach(function (row) {
            var haystack = row.getAttribute('data-search') || row.textContent.toLowerCase();
            row.style.display = (term === '' || haystack.includes(term)) ? '' : 'none';
        });
    });

    $('#formula-search').on('keyup', function () {
        var term = this.value.toLowerCase().trim();
        document.querySelectorAll('#formulasTableBody tr').forEach(function (row) {
            var haystack = row.getAttribute('data-search') || row.textContent.toLowerCase();
            row.style.display = (term === '' || haystack.includes(term)) ? '' : 'none';
        });
    });
</script>
<!-- Flatpickr (period date pickers) -->

<script>
    // ════════════════════════════════════════════════════════════
    // PERIODS — tab persistence, flatpickr, view toggle,
    //          drag & drop ordering, search
    // ════════════════════════════════════════════════════════════

    /* ── Remember the active settings tab across refreshes ── */
    (function () {
        var KEY = 'bscSettingsActiveTab';

        document.querySelectorAll('#bscSettingsTab button[data-bs-toggle="tab"]').forEach(function (btn) {
            btn.addEventListener('shown.bs.tab', function () {
                try { localStorage.setItem(KEY, btn.getAttribute('data-bs-target')); } catch (e) {}
            });
        });

        var target = null;
        try { target = localStorage.getItem(KEY); } catch (e) {}

        if (target) {
            var btn = document.querySelector('#bscSettingsTab button[data-bs-target="' + target + '"]');
            if (btn && !btn.classList.contains('active')) {
                bootstrap.Tab.getOrCreateInstance(btn).show();
            }
        }
    })();

    /* ── Period date pickers (flatpickr) ──
       Called by _add_period.php / _edit_period.php after HTMX loads them.
       The input keeps the Y-m-d value sent to the server; the user
       picks/sees "M j, Y" in the alt input. */
    function initPeriodDatePickers() {
        if (typeof flatpickr === 'undefined') { return; }

        var config = {
            dateFormat: 'Y-m-d',   // value submitted to the server
            altInput:   true,      // show a nicely formatted input
            altFormat:  'M j, Y',
            allowInput: true
        };

        if (document.getElementById('start_date')) { flatpickr('#start_date', Object.assign({}, config)); }
        if (document.getElementById('end_date'))   { flatpickr('#end_date',   Object.assign({}, config)); }
    }

    /* ── Periods: view toggle ── */
    var periodViewTableBtn = document.getElementById('periodViewTableBtn');
    var periodViewCardBtn  = document.getElementById('periodViewCardBtn');
    var periodTableView    = document.getElementById('periodsTableView');
    var periodCardView     = document.getElementById('periodsCardView');

    if (periodViewTableBtn && periodViewCardBtn) {
        periodViewTableBtn.addEventListener('click', function () {
            periodTableView.classList.remove('d-none');
            periodCardView.classList.add('d-none');
            periodViewTableBtn.classList.add('active');
            periodViewCardBtn.classList.remove('active');
        });

        periodViewCardBtn.addEventListener('click', function () {
            periodTableView.classList.add('d-none');
            periodCardView.classList.remove('d-none');
            periodViewTableBtn.classList.remove('active');
            periodViewCardBtn.classList.add('active');
        });
    }

    /* ── Periods: drag & drop ordering ── */
    function savePeriodOrder(ids) {
        $.ajax({
            url: '<?= url_to('bsc-period-reorder') ?>',
            type: 'POST',
            contentType: 'application/json',
            dataType: 'json',
            data: JSON.stringify({ ids: ids }),
            headers: { 'X-CSRF-TOKEN': '<?= csrf_hash() ?>' }
        });
    }

    function initPeriodTableDrag() {
        var tbody = document.getElementById('periodsTableBody');
        if (!tbody || tbody.dataset.sortableInit === '1') return;
        tbody.dataset.sortableInit = '1';

        Sortable.create(tbody, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sort-ghost',
            onEnd: function () {
                savePeriodOrder(
                    Array.from(tbody.querySelectorAll('tr.period-item')).map(function (r) {
                        return r.getAttribute('data-id');
                    })
                );
            }
        });
    }

    function initPeriodCardDrag() {
        var grid = document.getElementById('periodsGrid');
        if (!grid || grid.dataset.sortableInit === '1') return;
        grid.dataset.sortableInit = '1';

        Sortable.create(grid, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sort-ghost',
            onEnd: function () {
                savePeriodOrder(
                    Array.from(grid.querySelectorAll('.period-item')).map(function (c) {
                        return c.getAttribute('data-id');
                    })
                );
            }
        });
    }

    if (typeof Sortable !== 'undefined') {
        initPeriodTableDrag();
        initPeriodCardDrag();
    }

    /* ── Search: filter periods (rows + cards) ── */
    $('#period-search').on('keyup', function () {
        var term = this.value.toLowerCase().trim();

        document.querySelectorAll('#periodsTableBody tr, #periodsGrid .period-item').forEach(function (el) {
            var haystack = el.getAttribute('data-search') || el.textContent.toLowerCase();
            el.style.display = (term === '' || haystack.includes(term)) ? '' : 'none';
        });
    });
</script>
<?php $this->endSection() ?>