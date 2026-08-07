<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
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
        padding: 1.5rem; 
        background: #fff; 
        border-top: 1px solid #f1f3f5; 
        border-radius: 0 0 0 8px; 
    }

    /* Custom subtle progress bar for weights */
    .mini-progress { height: 4px; border-radius: 2px; background: #e9ecef; overflow: hidden; min-width: 60px; }
    .mini-progress .bar { height: 100%; border-radius: 2px; }

    /* Document Card Hover */
    .doc-link {
        text-decoration: none;
        display: block;
        border: 1px solid #e9ecef !important;
        border-radius: 10px;
        padding: 0.75rem;
        background: #fff;
        transition: all 0.2s ease;
    }
    .doc-link:hover {
        background: #fcfcfd;
        border-color: #ced4da !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    /* Sticky Save Bar */
    .sticky-save-bar {
        position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
        background: #1e293b; color: white; border-radius: 30px;
        padding: 8px 8px 8px 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        display: flex; align-items: center; gap: 16px; z-index: 1050;
        opacity: 0; pointer-events: none; transition: all 0.3s ease;
    }

    /* ── View Toggle & Search Styles ── */
    
    /* Accordion Search Highlight */
    .persp-accordion .accordion-item.search-highlight > .accordion-button,
    .persp-accordion .accordion-item.search-highlight > .accordion-button:not(.collapsed) {
        background-color: #fff3cd !important;
    }
    .persp-accordion .accordion-item.search-highlight > .accordion-collapse > .accordion-body {
        background-color: #fffbeb !important;
    }

    /* Table View: Hierarchy Grid (Matching Reference Image) ── */
    .bsc-table-view {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }
    .bsc-table-view table.bsc-hierarchy-table {
        margin-bottom: 0;
        min-width: 1180px;
        border-collapse: separate;
        border-spacing: 0;
    }
    .bsc-table-view thead th {
        background: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #6c757d;
        font-weight: 700;
        padding: 0.85rem 1rem;
        text-align: left;
        white-space: nowrap;
    }
    .bsc-hierarchy-table td {
        padding: 0.9rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f5;
        font-size: 14px;
    }
    .bsc-hierarchy-table tbody tr:last-child td { border-bottom: none; }

    /* Column-specific cell treatment, echoing the accordion's level colors */
    .bsc-hierarchy-table .persp-cell { background: #fbfbfd; }
    .bsc-hierarchy-table .obj-cell { background: #fdfdff; }
    .bsc-hierarchy-table .kpi-cell { background: #fff; }
    .bsc-hierarchy-table tr.table-data-row:hover td { background-color: #f8fafc; }
    
    /* Table Search Highlight - Applied directly to TD to bypass rowspan issues */
    .bsc-hierarchy-table td.search-highlight { 
        background-color: #fff3cd !important; 
    }

    .persp-name-block, .obj-name-block { line-height: 1.3; }

    /* Weight badges (read display, mirrors accordion progress %) */
    .weight-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 13px;
        white-space: nowrap;
    }

    /* Editable KPI weight, styled as a compact pill input rather than a bare number field */
    .weight-input-wrap { position: relative; width: 108px; flex-shrink: 0; }
    .weight-input-wrap .weight-input {
        border-radius: 8px;
        font-weight: 600;
        text-align: right;
        padding-right: 26px;
    }
    .weight-input-wrap .weight-suffix {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
        font-weight: 600;
        pointer-events: none;
    }
    /* Field labels only make sense in the roomy accordion body; hide once moved into a table cell */
    .bsc-table-view .kpi-inputs-wrapper .field-label { display: none; }
    .bsc-table-view .kpi-inputs-wrapper { min-width: 320px; }

    /* Perspective-group collapse control inside the table */
    .row-collapse-btn {
        border: none;
        background: transparent;
        padding: 3px;
        color: #94a3b8;
        cursor: pointer;
        border-radius: 6px;
        flex-shrink: 0;
        margin-top: 2px;
        transition: background 0.15s ease;
    }
    .row-collapse-btn:hover { background: #eef0f3; color: #475569; }
    
    /* FIX: Target both <i> and <svg> to ensure rotation works after Lucide initializes */
    .row-collapse-btn i, .row-collapse-btn svg { display: block; transition: transform 0.2s ease; }
    .row-collapse-btn.collapsed i, .row-collapse-btn.collapsed svg { transform: rotate(-90deg); }

    /* Tom Select Customization */
    .ts-wrapper { min-height: 48px; }
    .ts-control { border-radius: 8px !important; border-color: #ced4da !important; min-height: 48px; }
    .ts-wrapper.focus .ts-control { border-color: #86b7fe !important; box-shadow: 0 0 0 .25rem rgba(13,110,253,.25) !important; }
    .ts-control .item { background: #eef2ff !important; color: #4f46e5 !important; border: none !important; border-radius: 30px !important; padding: 2px 10px !important; font-weight: 500; }
</style>

<!-- Tom Select CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
<?php $this->endSection() ?>

<?php $this->section('main') ?>

<?php
// Define $uniqueDepartments here so it is available in the HTML below
 $uniqueDepartments = array_unique(array_map(function($head) { return $head->department_name ?? ''; }, $departmentHeads));
sort($uniqueDepartments);
?>

<x-page-head>
    <div class="row align-items-center mb-3">
        <div class="col">
            <a href="<?= $backLink ?? site_url(ADMIN_AREA . '/performances') ?>" class="text-decoration-none text-secondary small mb-2 d-inline-block">
                <i data-lucide="arrow-left" class="me-1" style="width: 16px; height: 16px; vertical-align: text-bottom;"></i> Back
            </a>
            <h2 class="fw-bold mb-0">Set new BSC</h2>
        </div>
    </div>
</x-page-head>

<!-- ── Performance Details Card ── -->
<x-admin-box>
    <div class="p-4">
        <div class="row g-4">
            <div class="col-md-8">
                <small class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Plan Title</small>
                <div class="d-flex align-items-center">
                    <i data-lucide="file-text" class="text-primary me-2" style="width: 20px; height: 20px;"></i>
                    <span class="fs-5 fw-medium text-dark"><?= esc($performance->title ?? 'Untitled Plan') ?></span>
                </div>
            </div>
            <div class="col-md-4 border-start">
                <div class="ps-md-4">
                    <small class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Target Weight</small>
                    <div class="d-flex align-items-center">
                        <i data-lucide="scale" class="text-primary me-2" style="width: 20px; height: 20px;"></i>
                        <span class="fs-4 fw-bolder text-primary"><?= esc($performance->total_weight ?? '0') ?>%</span>
                    </div>
                </div>
            </div>
            <div class="col-12 border-top pt-3 mt-3">
                <small class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Description</small>
                <p class="text-muted mb-0 small"><?= nl2br(esc($performance->description ?? 'No description provided.')) ?></p>
            </div>

            <!-- Attached Documents Section -->
            <div class="col-12 border-top pt-3 mt-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <small class="text-muted text-uppercase fw-bold d-block mb-0" style="font-size: 11px; letter-spacing: 0.5px;">
                        <i data-lucide="paperclip" class="me-1" style="width:14px;height:14px; vertical-align: text-bottom;"></i> Attached Documents
                    </small>
                    <?php if (!empty($performanceDocument)): ?>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1"><?= count($performanceDocument) ?> Files</span>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($performanceDocument)): ?>
                    <div class="row g-3">
                        <?php foreach ($performanceDocument as $doc): ?>
                            <?php 
                                $docName = $doc->document_number ?? $doc->title ?? 'Untitled Document';
                                $docPath = $doc->path ?? '#';
                            ?>
                            <div class="col-md-6 col-xl-4">
                                <a href="<?= base_url($docPath) ?>" target="_blank" class="doc-link">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width:40px;height:40px;">
                                            <i data-lucide="file-text" class="text-primary" style="width:20px;height:20px;"></i>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <span class="d-block text-dark text-truncate fw-medium" style="font-size: 14px;"><?= esc($docName) ?></span>
                                            <small class="text-muted">Click to view</small>
                                        </div>
                                        <i data-lucide="external-link" class="text-muted ms-2 flex-shrink-0" style="width:16px;height:16px;"></i>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center text-muted small py-4 border rounded-3 bg-light">
                        <i data-lucide="inbox" class="mb-2" style="width: 24px; height: 24px;"></i>
                        <p class="mb-0">No documents attached to this performance plan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</x-admin-box>

<form action="<?= $adminLink . 'saveGoalSetting/' . $performance->hash_id ?>" method="post" id="goalSettingForm" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <!-- ── BSC Hierarchy Assignment ── -->
    <x-admin-box>
        <div class="p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Assign Goals (BSC Hierarchy)</h5>
                    <small class="text-muted">Set weights and assign departments to KPIs</small>
                </div>
                
                <!-- Toolbar for Search and View Toggle -->
                <div class="d-flex align-items-center gap-3 flex-grow-1 justify-content-end" style="min-width: 300px;">
                    <!-- Enhanced Search Bar -->
                    <div class="input-group input-group-lg border rounded-pill overflow-hidden flex-grow-1" style="max-width: 450px;">
                        <span class="input-group-text bg-white border-0 text-muted ps-3">
                            <i data-lucide="search" style="width:18px;height:18px;"></i>
                        </span>
                        <input type="text" id="bscSearchInput" class="form-control border-0 shadow-none py-2" placeholder="Search perspective, objective, KPI...">
                        <button type="button" id="clearSearchBtn" class="btn btn-light border-0 pe-3 d-none">
                            <i data-lucide="x" style="width:16px;height:16px;"></i>
                        </button>
                    </div>
                    
                    <!-- View Toggle Buttons -->
                    <div class="btn-group btn-group-lg" role="group">
                        <button type="button" class="btn btn-outline-secondary active" id="btnAccordionView" title="Accordion View">
                            <i data-lucide="list" style="width:18px;height:18px;"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="btnTableView" title="Table View">
                            <i data-lucide="table" style="width:18px;height:18px;"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- VIEW 1: ACCORDION HTML CONTAINER -->
            <!-- ========================================== -->
            <div id="view-accordion" class="bsc-view">
                <div class="accordion persp-accordion" id="perspectivesAccordion">
                    <?php $pIndex = 0; ?>
                    <?php foreach ($bscHierarchy['groupedObjectives'] as $pid => $group): ?>
                        <?php 
                            $p = $group['perspective']; 
                            // Use DB values for color and icon, fallback to defaults
                            $pColor = $p->color ?? '#4f46e5'; 
                            $pIcon = $p->icon ?? 'layers';
                            $objs = $group['objectives']; 
                            $objCount = count($objs);
                        ?>
                        <div class="accordion-item bsc-perspective" data-search-name="<?= esc($p->name) ?>">
                            <h2 class="accordion-header d-flex align-items-stretch m-0">
                                <button class="accordion-button <?= $pIndex > 0 ? 'collapsed' : '' ?> flex-grow-1 shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#persp-collapse-<?= esc($pid) ?>">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width:42px;height:42px;background:<?= esc($pColor) ?>15;color:<?= esc($pColor) ?>;">
                                        <i data-lucide="<?= esc($pIcon) ?>" style="width:20px;height:20px;"></i>
                                    </div>
                                    <div class="d-flex flex-column flex-grow-1 min-w-0 me-3">
                                        <span class="fw-bold fs-5 text-truncate text-dark"><?= esc($p->name) ?></span>
                                        <?php if($p->code): ?>
                                            <span class="badge bg-light text-secondary border rounded-pill mt-1 align-self-start" style="font-size: 11px;"><?= esc($p->code) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-4 flex-shrink-0 me-3">
                                        <div class="d-none d-lg-flex align-items-center gap-2" style="width: 120px;">
                                            <div class="mini-progress flex-grow-1">
                                                <div class="bar" style="width: <?= min(100, (float)$p->weight) ?>%; background:<?= esc($pColor) ?>;"></div>
                                            </div>
                                            <span class="fw-bold small" style="color:<?= esc($pColor) ?>; width: 45px;"><?= number_format((float)$p->weight, 1) ?>%</span>
                                        </div>
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold"><?= $objCount ?> Objectives</span>
                                    </div>
                                </button>
                            </h2>

                            <div id="persp-collapse-<?= esc($pid) ?>" class="accordion-collapse collapse <?= $pIndex === 0 ? 'show' : '' ?>" data-bs-parent="#perspectivesAccordion">
                                <div class="accordion-body">
                                    <?php if (empty($objs)): ?>
                                        <div class="text-center py-4 text-muted border rounded-3 bg-white">
                                            <i data-lucide="alert-circle" class="mb-2"></i>
                                            <p class="mb-0">No Objectives defined for this Perspective.</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="accordion obj-accordion" id="obj-acc-<?= esc($pid) ?>">
                                            <?php $oIndex = 0; ?>
                                            <?php foreach ($objs as $oid => $obj_data): ?>
                                                <?php $obj = $obj_data['data']; $kpis = $obj_data['kpis']; $oColor = '#0d6efd'; ?>
                                                <div class="accordion-item bsc-objective" data-search-name="<?= esc($obj->name) ?>">
                                                    <h2 class="accordion-header d-flex align-items-stretch m-0">
                                                        <button class="accordion-button <?= $oIndex > 0 ? 'collapsed' : '' ?> flex-grow-1 shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#obj-collapse-<?= esc($obj->id) ?>">
                                                            <i data-lucide="target" class="me-3 flex-shrink-0" style="width:18px;height:18px;color:<?= $oColor ?>;"></i>
                                                            <div class="d-flex align-items-center flex-grow-1 min-w-0 me-3">
                                                                <span class="fw-semibold text-truncate text-dark"><?= esc($obj->name) ?></span>
                                                                <?php if ($obj->code): ?>
                                                                    <span class="badge bg-light text-secondary border rounded-pill ms-2 flex-shrink-0" style="font-size: 11px;"><?= esc($obj->code) ?></span>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                                                <div class="d-none d-md-flex align-items-center gap-2" style="width: 100px;">
                                                                    <div class="mini-progress flex-grow-1">
                                                                        <div class="bar" style="width: <?= min(100, (float)$obj->weight) ?>%; background:<?= $oColor ?>;"></div>
                                                                    </div>
                                                                    <span class="fw-bold small text-muted" style="width: 40px;"><?= number_format((float)$obj->weight, 1) ?>%</span>
                                                                </div>
                                                            </div>
                                                        </button>
                                                    </h2>
                                                    <div id="obj-collapse-<?= esc($obj->id) ?>" class="accordion-collapse collapse <?= $oIndex === 0 ? 'show' : '' ?>" data-bs-parent="#obj-acc-<?= esc($pid) ?>">
                                                        <div class="accordion-body">
                                                            <?php if (empty($kpis)): ?>
                                                                <div class="text-center py-3 text-muted small">
                                                                    <i data-lucide="info" class="me-1"></i> No KPIs defined for this objective.
                                                                </div>
                                                            <?php else: ?>
                                                                <div class="accordion kpi-accordion" id="kpi-acc-<?= esc($obj->id) ?>">
                                                                    <?php foreach ($kpis as $kpi): ?>
                                                                        <?php $kColor = '#16a34a'; ?>
                                                                        <div class="accordion-item bsc-kpi" data-search-name="<?= esc($kpi->name) ?>">
                                                                            <h2 class="accordion-header d-flex align-items-stretch m-0">
                                                                                <button class="accordion-button collapsed flex-grow-1 shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#kpi-collapse-<?= esc($kpi->id) ?>">
                                                                                    <i data-lucide="activity" class="me-3 flex-shrink-0" style="width:16px;height:16px;color:<?= $kColor ?>;"></i>
                                                                                    <div class="d-flex align-items-center flex-grow-1 min-w-0 me-3">
                                                                                        <span class="fw-semibold text-truncate text-dark"><?= esc($kpi->name) ?></span>
                                                                                        <?php if ($kpi->code): ?>
                                                                                            <span class="badge bg-light text-secondary border rounded-pill ms-2 flex-shrink-0" style="font-size: 10px;"><?= esc($kpi->code) ?></span>
                                                                                        <?php endif; ?>
                                                                                    </div>
                                                                                </button>
                                                                            </h2>
                                                                            <div id="kpi-collapse-<?= esc($kpi->id) ?>" class="accordion-collapse collapse" data-bs-parent="#kpi-acc-<?= esc($obj->id) ?>">
                                                                                <div class="accordion-body">
                                                                                    <!-- KPI INPUTS WRAPPER (Moved dynamically by JS between accordion and table) -->
                                                                                    <div id="kpi-inputs-container-<?= esc($kpi->id) ?>" class="kpi-inputs-wrapper">
                                                                                        <div class="d-flex flex-column flex-lg-row gap-3 align-items-lg-center">
                                                                                            <div class="weight-input-wrap">
                                                                                                <label class="form-label small fw-bold text-muted field-label mb-1">Weight (%)</label>
                                                                                                <input type="number" name="kpis[<?= $kpi->id ?>][weight]" class="form-control weight-input" value="<?= esc($kpi->weight) ?>" min="0" max="100" required>
                                                                                                <span class="weight-suffix">%</span>
                                                                                            </div>
                                                                                            <div class="flex-grow-1 min-w-0">
                                                                                                <label class="form-label small fw-bold text-muted field-label mb-1">Assign Departments</label>
                                                                                                <!-- Tom Select Multiple Input -->
                                                                                                <select name="kpis[<?= $kpi->id ?>][departments][]" class="department-select form-control" multiple placeholder="Search and add departments...">
                                                                                                    <?php foreach ($uniqueDepartments as $dept): ?>
                                                                                                        <option value="<?= esc($dept) ?>"><?= esc($dept) ?></option>
                                                                                                    <?php endforeach; ?>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                        <input type="hidden" name="kpis[<?= $kpi->id ?>][name]" value="<?= esc($kpi->name) ?>">
                                                                                        <input type="hidden" name="kpis[<?= $kpi->id ?>][objective_id]" value="<?= esc($kpi->objective_id) ?>">
                                                                                        <input type="hidden" name="kpis[<?= $kpi->id ?>][perspective_id]" value="<?= esc($obj->perspective_id) ?>">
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
                                                <?php $oIndex++; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php $pIndex++; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- VIEW 2: TABLE HTML CONTAINER (hierarchy grid, styled after the reference report) -->
            <!-- ========================================== -->
            <?php
                // Pre-compute rowspans so Perspective / Objective cells can merge across
                // every KPI row beneath them, the way the reference table does.
                $tableData = [];
                foreach ($bscHierarchy['groupedObjectives'] as $pid => $group) {
                    $p = $group['perspective'];
                    $objs = $group['objectives'];
                    $objBlocks = [];
                    $perspRowSpan = 0;

                    if (empty($objs)) {
                        $objBlocks[] = ['obj' => null, 'kpis' => [null], 'rowspan' => 1];
                        $perspRowSpan += 1;
                    } else {
                        foreach ($objs as $oid => $obj_data) {
                            $obj = $obj_data['data'];
                            $kpis = $obj_data['kpis'];
                            $kpiList = !empty($kpis) ? array_values($kpis) : [null];
                            $rowspan = count($kpiList);
                            $objBlocks[] = ['obj' => $obj, 'kpis' => $kpiList, 'rowspan' => $rowspan];
                            $perspRowSpan += $rowspan;
                        }
                    }

                    $tableData[] = ['pid' => $pid, 'persp' => $p, 'rowspan' => $perspRowSpan, 'objectives' => $objBlocks];
                }
            ?>
            <div id="view-table" class="bsc-view d-none">
                <div class="bsc-table-view table-responsive">
                    <table class="table bsc-hierarchy-table">
                        <thead>
                            <tr>
                                <th style="width: 20%;">Perspective</th>
                                <th style="width: 7%;">%</th>
                                <th style="width: 20%;">Strategic Objective</th>
                                <th style="width: 7%;">%</th>
                                <th style="width: 20%;">KPI / Measure</th>
                                <th style="width: 26%;">Weight &amp; Assigned Departments</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tableData as $pBlock): ?>
                                <?php
                                    $p = $pBlock['persp'];
                                    $pColor = $p->color ?? '#4f46e5';
                                    $pIcon = $p->icon ?? 'layers';
                                    $firstPerspRow = true;
                                ?>
                                <?php foreach ($pBlock['objectives'] as $oBlock): ?>
                                    <?php $obj = $oBlock['obj']; $firstObjRow = true; ?>
                                    <?php foreach ($oBlock['kpis'] as $kpi): ?>
                                        <tr class="table-data-row"
                                            data-persp-group="<?= esc($pBlock['pid']) ?>"
                                            data-persp-name="<?= esc($p->name) ?>"
                                            data-obj-name="<?= esc($obj->name ?? '') ?>"
                                            data-kpi-name="<?= esc($kpi->name ?? '') ?>">

                                            <?php if ($firstPerspRow): ?>
                                                <td class="persp-cell" rowspan="<?= (int)$pBlock['rowspan'] ?>" data-full-rowspan="<?= (int)$pBlock['rowspan'] ?>" style="border-left: 4px solid <?= esc($pColor) ?>;">
                                                    <div class="d-flex align-items-start">
                                                        <button type="button" class="row-collapse-btn" data-persp-toggle="<?= esc($pBlock['pid']) ?>" title="Collapse perspective">
                                                            <i data-lucide="chevron-down" style="width:16px;height:16px;"></i>
                                                        </button>
                                                        <div class="rounded-3 d-flex align-items-center justify-content-center mx-2 flex-shrink-0" style="width:32px;height:32px;background:<?= esc($pColor) ?>15;color:<?= esc($pColor) ?>;">
                                                            <i data-lucide="<?= esc($pIcon) ?>" style="width:16px;height:16px;"></i>
                                                        </div>
                                                        <div class="persp-name-block min-w-0">
                                                            <span class="fw-bold text-dark d-block"><?= esc($p->name) ?></span>
                                                            <?php if ($p->code): ?>
                                                                <span class="badge bg-light text-secondary border rounded-pill mt-1" style="font-size:10px;"><?= esc($p->code) ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="persp-cell text-center" rowspan="<?= (int)$pBlock['rowspan'] ?>" data-full-rowspan="<?= (int)$pBlock['rowspan'] ?>">
                                                    <span class="weight-badge" style="background:<?= esc($pColor) ?>15; color:<?= esc($pColor) ?>;"><?= number_format((float)$p->weight, 1) ?>%</span>
                                                </td>
                                                <?php $firstPerspRow = false; ?>
                                            <?php endif; ?>

                                            <?php if ($firstObjRow): ?>
                                                <?php if ($obj): ?>
                                                    <td class="obj-cell" rowspan="<?= (int)$oBlock['rowspan'] ?>" data-full-rowspan="<?= (int)$oBlock['rowspan'] ?>">
                                                        <div class="d-flex align-items-center">
                                                            <i data-lucide="target" class="me-2 text-primary flex-shrink-0" style="width:15px;height:15px;"></i>
                                                            <div class="obj-name-block min-w-0">
                                                                <span class="fw-semibold text-dark d-block"><?= esc($obj->name) ?></span>
                                                                <?php if ($obj->code): ?>
                                                                    <span class="badge bg-light text-secondary border rounded-pill mt-1" style="font-size:10px;"><?= esc($obj->code) ?></span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="obj-cell text-center" rowspan="<?= (int)$oBlock['rowspan'] ?>" data-full-rowspan="<?= (int)$oBlock['rowspan'] ?>">
                                                        <span class="weight-badge" style="background:#0d6efd15; color:#0d6efd;"><?= number_format((float)$obj->weight, 1) ?>%</span>
                                                    </td>
                                                <?php else: ?>
                                                    <td colspan="2" class="obj-cell text-center text-muted small">
                                                        <i data-lucide="alert-circle" class="me-1" style="width:14px;height:14px;"></i> No objectives defined
                                                    </td>
                                                <?php endif; ?>
                                                <?php $firstObjRow = false; ?>
                                            <?php endif; ?>

                                            <?php if ($kpi): ?>
                                                <td class="kpi-cell">
                                                    <div class="d-flex align-items-center">
                                                        <i data-lucide="activity" class="me-2 text-success flex-shrink-0" style="width:14px;height:14px;"></i>
                                                        <span class="fw-medium text-dark"><?= esc($kpi->name) ?></span>
                                                        <?php if ($kpi->code): ?>
                                                            <span class="badge bg-light text-secondary border rounded-pill ms-2" style="font-size:10px;"><?= esc($kpi->code) ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td class="kpi-cell">
                                                    <!-- KPI INPUTS PLACEHOLDER (the real inputs are moved here by JS) -->
                                                    <div id="table-kpi-inputs-container-<?= esc($kpi->id) ?>"></div>
                                                </td>
                                            <?php else: ?>
                                                <td colspan="2" class="kpi-cell text-center text-muted small">
                                                    <i data-lucide="info" class="me-1" style="width:14px;height:14px;"></i> No KPIs defined
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </x-admin-box>

    <!-- Sticky Save Bar -->
    <div id="stickyFooter" class="sticky-save-bar">
        <div class="d-flex align-items-center">
            <i data-lucide="save" style="width: 20px; height: 20px;"></i>
            <span class="fw-bold ms-2">Ready to save?</span>
        </div>
        <button type="submit" class="btn btn-primary rounded-pill px-4 btn-sm fw-bold shadow-sm">
            Save Goals
        </button>
    </div>
</form>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<!-- jQuery (Required for Tom Select) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Tom Select JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<script>
    lucide.createIcons();

    document.addEventListener('DOMContentLoaded', function() {
        const footer = document.getElementById('stickyFooter');

        function hasDepartments() {
            let hasDept = false;
            document.querySelectorAll('.department-select').forEach(sel => {
                if (sel.tomselect && sel.tomselect.getValue().length > 0) hasDept = true;
            });
            return hasDept;
        }

        function updateFooterUI() {
            const hasDept = hasDepartments();
            footer.style.opacity = hasDept ? '1' : '0';
            footer.style.pointerEvents = hasDept ? 'all' : 'none';
        }

        // Initialize Tom Select on all department dropdowns
        document.querySelectorAll('.department-select').forEach(selectEl => {
            new TomSelect(selectEl, {
                maxItems: null,
                plugins: ['remove_button', 'clear_button'],
                create: false,
                onItemAdd: function() { this.setText(''); updateFooterUI(); },
                onItemRemove: function() { updateFooterUI(); },
                onClear: function() { updateFooterUI(); }
            });
        });

        // ── View Switching Logic ──
        const viewAccordion = document.getElementById('view-accordion');
        const viewTable = document.getElementById('view-table');
        const perspAccordion = document.getElementById('perspectivesAccordion');
        
        const btnAccordion = document.getElementById('btnAccordionView');
        const btnTable = document.getElementById('btnTableView');

        function setActiveBtn(activeBtn) {
            [btnAccordion, btnTable].forEach(b => b.classList.remove('active'));
            activeBtn.classList.add('active');
        }

        function switchView(viewType) {
            if (viewType === 'accordion') {
                viewAccordion.classList.remove('d-none');
                viewTable.classList.add('d-none');
                setActiveBtn(btnAccordion);

                // Move inputs back to accordion
                document.querySelectorAll('[id^="table-kpi-inputs-container-"]').forEach(emptyContainer => {
                    const kpiId = emptyContainer.id.replace('table-kpi-inputs-container-', '');
                    const inputs = document.getElementById(`kpi-inputs-container-${kpiId}`);
                    if (inputs && inputs.closest('#view-table')) {
                        document.getElementById(`kpi-collapse-${kpiId}`).querySelector('.accordion-body').appendChild(inputs);
                    }
                });

            } else if (viewType === 'table') {
                viewAccordion.classList.add('d-none');
                viewTable.classList.remove('d-none');
                setActiveBtn(btnTable);

                // Move inputs to table view
                document.querySelectorAll('.kpi-inputs-wrapper').forEach(inputs => {
                    const kpiId = inputs.id.replace('kpi-inputs-container-', '');
                    const tableContainer = document.getElementById(`table-kpi-inputs-container-${kpiId}`);
                    if (tableContainer) {
                        tableContainer.appendChild(inputs);
                    }
                });
            }
            
            // Close any open Tom Select dropdowns when switching
            document.querySelectorAll('.department-select').forEach(sel => {
                if (sel.tomselect) sel.tomselect.close();
            });
        }

        btnAccordion.addEventListener('click', () => switchView('accordion'));
        btnTable.addEventListener('click', () => switchView('table'));

        // ── Table View: Collapse/Expand per Perspective ──
        document.querySelectorAll('#view-table .row-collapse-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const pid = this.dataset.perspToggle;
                const rows = Array.from(document.querySelectorAll(`#view-table tr.table-data-row[data-persp-group="${CSS.escape(pid)}"]`));
                if (!rows.length) return;

                const collapsing = !this.classList.contains('collapsed');
                this.classList.toggle('collapsed', collapsing);

                rows.forEach((row, idx) => {
                    if (idx === 0) return;
                    row.classList.toggle('d-none', collapsing);
                });

                rows[0].querySelectorAll('td[data-full-rowspan]').forEach(td => {
                    td.rowSpan = collapsing ? 1 : parseInt(td.dataset.fullRowspan, 10);
                });
                
                // CSS handles the rotation now, no need to manually swap icons
            });
        });

        // ── Search Logic ──
        const searchInput = document.getElementById('bscSearchInput');
        const clearSearchBtn = document.getElementById('clearSearchBtn');

        function filterAccordion(term) {
            document.querySelectorAll('#view-accordion .bsc-perspective').forEach(persp => {
                let perspHasMatch = false;
                const perspName = persp.dataset.searchName.toLowerCase();

                if (term !== '' && perspName.includes(term)) perspHasMatch = true;

                persp.querySelectorAll('.bsc-objective').forEach(obj => {
                    let objHasMatch = perspHasMatch; // Inherit visibility if parent matched
                    const objName = obj.dataset.searchName.toLowerCase();

                    if (term !== '' && objName.includes(term)) objHasMatch = true;

                    obj.querySelectorAll('.bsc-kpi').forEach(kpi => {
                        const kpiName = kpi.dataset.searchName.toLowerCase();
                        let kpiMatch = term !== '' && kpiName.includes(term);
                        
                        // Show KPI if it matches, or if its parent Obj/Persp matched
                        let showKpi = term === '' || kpiMatch || objHasMatch || perspHasMatch;
                        
                        if (showKpi) {
                            kpi.style.display = '';
                            // Highlight KPI if it matches, or if parent matched
                            if (term !== '' && (kpiMatch || objHasMatch || perspHasMatch)) {
                                kpi.classList.add('search-highlight');
                                objHasMatch = true; // Ensure parent stays highlighted
                                perspHasMatch = true;
                            } else {
                                kpi.classList.remove('search-highlight');
                            }
                            
                            if (term !== '' && kpiMatch) {
                                kpi.querySelector('.accordion-collapse')?.classList.add('show');
                                kpi.querySelector('.accordion-button')?.classList.remove('collapsed');
                                obj.querySelector('.accordion-collapse')?.classList.add('show');
                                obj.querySelector('.accordion-button')?.classList.remove('collapsed');
                                persp.querySelector('.accordion-collapse')?.classList.add('show');
                                persp.querySelector('.accordion-button')?.classList.remove('collapsed');
                            }
                        } else {
                            kpi.style.display = 'none';
                            kpi.classList.remove('search-highlight');
                        }
                    });

                    obj.style.display = (objHasMatch || term === '') ? '' : 'none';
                    obj.classList.toggle('search-highlight', term !== '' && objHasMatch);
                });

                persp.style.display = (perspHasMatch || term === '') ? '' : 'none';
                persp.classList.toggle('search-highlight', term !== '' && perspHasMatch);
            });
        }

        function filterTable(term) {
            // Clear previous highlights
            document.querySelectorAll('#view-table .search-highlight').forEach(el => el.classList.remove('search-highlight'));
            
            if (term === '') return;
            
            const rows = document.querySelectorAll('#view-table tr.table-data-row');
            let firstMatch = null;
            
            rows.forEach(row => {
                const perspName = (row.dataset.perspName || '').toLowerCase();
                const objName = (row.dataset.objName || '').toLowerCase();
                const kpiName = (row.dataset.kpiName || '').toLowerCase();
                
                const match = perspName.includes(term) || objName.includes(term) || kpiName.includes(term);
                
                if (match) {
                    if (!firstMatch) firstMatch = row;
                    
                    // Highlight current row's cells
                    row.querySelectorAll('td').forEach(td => td.classList.add('search-highlight'));
                    
                    // Highlight parent Perspective cell
                    const pid = row.dataset.perspGroup;
                    const firstPerspRow = document.querySelector(`#view-table tr.table-data-row[data-persp-group="${CSS.escape(pid)}"]`);
                    if (firstPerspRow) {
                        firstPerspRow.querySelectorAll('.persp-cell').forEach(td => td.classList.add('search-highlight'));
                    }
                    
                    // Highlight parent Objective cell
                    const firstObjRow = Array.from(document.querySelectorAll(`#view-table tr.table-data-row[data-persp-group="${CSS.escape(pid)}"]`)).find(r => r.dataset.objName === row.dataset.objName);
                    if (firstObjRow) {
                        firstObjRow.querySelectorAll('.obj-cell').forEach(td => td.classList.add('search-highlight'));
                    }
                }
            });
            
            if (firstMatch) {
                firstMatch.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        searchInput.addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase().trim();
            clearSearchBtn.classList.toggle('d-none', term === '');
            filterAccordion(term);
            filterTable(term);
        });

        clearSearchBtn.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
            searchInput.focus();
        });
    });
</script>
<?php $this->endSection() ?>