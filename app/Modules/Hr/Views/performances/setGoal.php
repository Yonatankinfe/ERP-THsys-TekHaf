<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style>
    /* ── Minimalist UI/UX: Flat, Clean, Soft Hierarchy ── */
    
    /* Level 1: Perspectives */
    .persp-accordion .accordion-item { 
        border: 1px solid #e9ecef; 
        border-radius: 16px !important; 
        margin-bottom: 1.5rem; 
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }
    .persp-accordion .accordion-button { 
        font-weight: 700; 
        padding: 1.5rem; 
        background: #fff; 
        transition: all 0.2s ease;
        border-radius: 16px;
    }
    .persp-accordion .accordion-button:hover { background: #fcfcfd; }
    .persp-accordion .accordion-button:not(.collapsed) { 
        background: #fff; color: var(--bs-body-color); box-shadow: none; 
        border-radius: 16px 16px 0 0;
    }
    .persp-accordion .accordion-button:focus { box-shadow: none; }
    .persp-accordion .accordion-body { 
        padding: 1.5rem; 
        background: #f8f9fa; 
        border-radius: 0 0 16px 16px; 
    }

    /* Level 2: Objectives */
    .obj-accordion .accordion-item { 
        border: 1px solid #e9ecef; 
        border-radius: 12px !important; 
        margin-bottom: 1.25rem; 
        background: #fff;
        overflow: hidden;
    }
    .obj-accordion .accordion-button { 
        padding: 1.25rem 1.5rem; 
        background: #fff; 
        font-weight: 600; 
        font-size: 16px;
        border-radius: 12px;
    }
    .obj-accordion .accordion-button:hover { background: #fdfdff; }
    .obj-accordion .accordion-button:not(.collapsed) { 
        background: #fdfdff; color: var(--bs-body-color); 
        border-radius: 12px 12px 0 0;
    }
    .obj-accordion .accordion-body { 
        padding: 1.5rem; 
        background: #fff; 
        border-top: 1px solid #f1f3f5; 
    }

    /* Level 3: KPIs */
    .kpi-accordion .accordion-item { 
        border: 1px solid #f1f3f5;
        border-left: 3px solid #e0e6ed; 
        border-radius: 8px !important; 
        margin-bottom: 0.75rem; 
        background: #fff; 
    }
    .kpi-accordion .accordion-item:hover { border-left-color: #6366f1; }
    .kpi-accordion .accordion-button { 
        padding: 0.75rem 1.25rem; 
        background: transparent; 
        font-weight: 500; 
        font-size: 14px;
    }
    .kpi-accordion .accordion-button:not(.collapsed) { 
        background: #fff; color: var(--bs-body-color); 
    }
    .kpi-accordion .accordion-body { 
        padding: 1.25rem; 
        background: #f8f9fa; 
        border-top: 1px solid #f1f3f5; 
    }

    /* Custom subtle progress bar */
    .mini-progress { height: 6px; border-radius: 3px; background: #e9ecef; overflow: hidden; min-width: 60px; }
    .mini-progress .bar { height: 100%; border-radius: 3px; }

    /* Objective & KPI Input Wrappers */
    .obj-inputs-wrapper {
        background: #f8f9fa;
        border: 1px dashed #e0e6ed;
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
    }
    .kpi-inputs-wrapper {
        background: #fff;
        border: 1px solid #f1f3f5;
        border-radius: 8px;
        padding: 1rem;
    }

    /* Document & Strategic Map Upload */
    .strategic-map-upload {
        background: #f8f9fa;
        border: 2px dashed #ced4da;
        border-radius: 12px;
        padding: 1.5rem;
        cursor: pointer;
        transition: all 0.2s ease;
        color: #6c757d;
    }
    .strategic-map-upload:hover {
        border-color: #0d6efd;
        background: #f0f6ff;
        color: #0d6efd;
    }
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
    .persp-accordion .accordion-item.search-highlight > .accordion-button,
    .persp-accordion .accordion-item.search-highlight > .accordion-button:not(.collapsed) {
        background-color: #fff3cd !important;
    }
    .persp-accordion .accordion-item.search-highlight > .accordion-collapse > .accordion-body {
        background-color: #fffbeb !important;
    }

    /* Table View: Hierarchy Grid */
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
    .bsc-hierarchy-table .persp-cell { background: #fbfbfd; }
    .bsc-hierarchy-table .obj-cell { background: #fdfdff; }
    .bsc-hierarchy-table .kpi-cell { background: #fff; }
    .bsc-hierarchy-table tr.table-data-row:hover td { background-color: #f8fafc; }
    .bsc-hierarchy-table td.search-highlight { background-color: #fff3cd !important; }

    .persp-name-block, .obj-name-block { line-height: 1.3; }

    .weight-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 13px;
        white-space: nowrap;
    }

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
    
    /* Hide labels and styling when moved into table view to keep it compact */
    .bsc-table-view .obj-inputs-wrapper,
    .bsc-table-view .kpi-inputs-wrapper {
        background: transparent !important;
        border: none !important;
        padding: 0 !important;
        margin-bottom: 0 !important;
    }
    .bsc-table-view .field-label { display: none; }

    /* Make the table inputs fill the width and hide redundant weight inputs (since weight is shown as a badge) */
    .bsc-table-view .obj-inputs-wrapper .col-md-3,
    .bsc-table-view .kpi-inputs-wrapper .weight-input-wrap,
    .bsc-table-view .kpi-inputs-wrapper .flex-grow-1 {
        display: none !important;
    }
    .bsc-table-view .obj-inputs-wrapper .col-md-9 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    /* Hide baseline section inside the moved KPI wrapper in table view, since it's rendered as actual table columns */
    .bsc-table-view .kpi-inputs-wrapper .baseline-section { display: none !important; }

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
    .row-collapse-btn i, .row-collapse-btn svg { display: block; transition: transform 0.2s ease; }
    .row-collapse-btn.collapsed i, .row-collapse-btn.collapsed svg { transform: rotate(-90deg); }

    /* Tom Select Customization */
    .ts-wrapper { min-height: 48px; }
    .ts-control { border-radius: 8px !important; border-color: #ced4da !important; min-height: 48px; }
    .ts-wrapper.focus .ts-control { border-color: #86b7fe !important; box-shadow: 0 0 0 .25rem rgba(13,110,253,.25) !important; }
    .ts-control .item { background: #eef2ff !important; color: #4f46e5 !important; border: none !important; border-radius: 30px !important; padding: 2px 10px !important; font-weight: 500; }
    
    /* Ensure Tom Select dropdown appears above everything (like sticky footer) when attached to body */
    .ts-dropdown {
        z-index: 1055 !important; 
    }

    /* Tom Select: Select All / Remove All header */
    .ts-dropdown-header {
        display: flex;
        gap: 8px;
        padding: 8px 10px;
        border-bottom: 1px solid #e9ecef;
        background: #f8f9fa;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .ts-dropdown-header .ts-action-btn {
        flex: 1;
        border: 1px solid #ced4da;
        background: #fff;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }
    .ts-dropdown-header .ts-action-btn:hover { background: #f1f3f5; }
    .ts-dropdown-header .ts-select-all { color: #0d6efd; border-color: #b6d4fe; }
    .ts-dropdown-header .ts-select-all:hover { background: #e7f1ff; }
    .ts-dropdown-header .ts-remove-all { color: #dc3545; border-color: #f1aeb5; }
    .ts-dropdown-header .ts-remove-all:hover { background: #fde8e8; }

    /* ── Baseline Section (Accordion View) ── */
    .baseline-section {
        border-top: 1px dashed #e0e6ed;
        padding-top: 0.75rem;
        margin-top: 0.75rem;
    }
    .baseline-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }
    .baseline-header-label {
        font-size: 13px;
        font-weight: 700;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .baseline-columns-container {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .baseline-column-item {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 8px 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 300px;
        flex: 1;
        max-width: 450px;
    }
    .baseline-column-item .baseline-label-input {
        flex: 1;
        min-width: 100px;
    }
    .baseline-column-item .baseline-value-input {
        width: 90px;
        flex-shrink: 0;
    }
    .baseline-empty-state {
        font-size: 12px;
        color: #94a3b8;
        font-style: italic;
        padding: 4px 0;
    }
    .add-baseline-btn {
        font-size: 12px;
        font-weight: 600;
        padding: 4px 12px;
    }
    .remove-baseline-col {
        padding: 4px 8px;
        flex-shrink: 0;
    }

    /* ── Baseline Columns (Table View) ── */
    .bsc-hierarchy-table .baseline-th {
        background: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
        text-align: center;
        min-width: 120px;
        padding: 0.5rem;
    }
    .bsc-hierarchy-table .baseline-th .baseline-label-input {
        font-size: 11px;
        text-align: center;
        font-weight: 700;
        text-transform: uppercase;
        background: transparent;
        border: none;
        border-bottom: 1px dashed #ced4da;
        border-radius: 0;
        padding: 2px 4px;
    }
    .bsc-hierarchy-table .baseline-th .baseline-label-input:focus {
        outline: none;
        border-bottom-color: #0d6efd;
        background: #f0f6ff;
    }
    .bsc-hierarchy-table .baseline-td {
        text-align: center;
        vertical-align: middle;
        background: #fff;
    }
    .bsc-hierarchy-table .baseline-td .baseline-value-input {
        max-width: 100px;
        margin: 0 auto;
        text-align: center;
    }
</style>

<!-- Tom Select CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
<?php $this->endSection() ?>

<?php $this->section('main') ?>

<?php
 // Filter out empty values to ensure Tom Select handles items correctly
 $uniqueDepartments = array_filter(array_unique(array_map(function($head) { return $head->department_name ?? ''; }, $departmentHeads)));
 sort($uniqueDepartments);
?>

<x-page-head>
    <div class="row align-items-center mb-3">
        <div class="col">
            <a href="<?= $backLink ?? site_url(ADMIN_AREA . '/performances') ?>" class="text-decoration-none text-secondary small mb-2 d-inline-block">
                <i data-lucide="arrow-left" class="me-1" style="width: 16px; height: 16px; vertical-align: text-bottom;"></i> Back
            </a>
            <h2 class="fw-bold mb-1">Set new BSC</h2>
            <small class="text-muted">Assign departments directly to objectives and set KPI weights.</small>
        </div>
        <div class="col-auto">
            <!-- Create Child Performance Button -->
            <a href="<?= site_url(ADMIN_AREA . '/hr/performances/newChildBsc/' . esc($performance->hash_id)) ?>" class="btn btn-outline-primary rounded-pill px-4 d-flex align-items-center gap-2">
                <i data-lucide="git-branch" style="width:16px;height:16px;"></i> Create child BSC
            </a>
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
                    <i data-lucide="file-text" class="text-primary me-2" style="width: 22px; height: 22px;"></i>
                    <span class="fs-4 fw-bold text-dark"><?= esc($performance->title ?? 'Untitled Plan') ?></span>
                </div>
            </div>
            <div class="col-md-4 border-start">
                <div class="ps-md-4">
                    <small class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Target Weight</small>
                    <div class="d-flex align-items-center">
                        <i data-lucide="scale" class="text-primary me-2" style="width: 22px; height: 22px;"></i>
                        <span class="fs-3 fw-bolder text-primary"><?= esc($performance->total_weight ?? '0') ?>%</span>
                    </div>
                </div>
            </div>
            <div class="col-12 border-top pt-3 mt-3">
                <small class="text-muted text-uppercase fw-bold d-block mb-2" style="font-size: 11px; letter-spacing: 0.5px;">Description</small>
                <p class="text-muted mb-0 small"><?= nl2br(esc($performance->description ?? 'No description provided.')) ?></p>
            </div>

            <!-- Attach Strategic Map -->
            <div class="col-12 border-top pt-3 mt-3">
                <small class="text-muted text-uppercase fw-bold d-block mb-2" style="font-size: 11px; letter-spacing: 0.5px;">Strategic Map</small>
                <label class="strategic-map-upload d-flex align-items-center justify-content-center gap-2">
                    <i data-lucide="upload-cloud" style="width:20px;height:20px;"></i>
                    <span class="fw-medium">Attach Strategic Map (Image/PDF)</span>
                    <input type="file" name="strategic_map" class="d-none" accept=".pdf,.png,.jpg,.jpeg">
                </label>
            </div>

            <!-- Attached Documents Section -->
            <div class="col-12 border-top pt-3 mt-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <small class="text-muted text-uppercase fw-bold d-block mb-0" style="font-size: 11px; letter-spacing: 0.5px;">
                        <i data-lucide="paperclip" class="me-1" style="width:14px;height:14px; vertical-align: text-bottom;"></i> Reference Documents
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
                    <h5 class="fw-bold mb-0 text-dark">Assign</h5>
                    <small class="text-muted">Set weights and assign departments to Objectives</small>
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
                                                            
                                                            <!-- OBJECTIVE INPUTS WRAPPER (Moved dynamically by JS) -->
                                                            <div id="obj-inputs-container-<?= esc($obj->id) ?>" class="obj-inputs-wrapper">
                                                                <div class="row g-3 align-items-end">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label small fw-bold text-muted field-label mb-1">
                                                                            Objective Weight (%)
                                                                            <i data-lucide="lock" class="ms-1" style="width:12px;height:12px;color:#94a3b8;" title="Read only"></i>
                                                                        </label>
                                                                        <div class="input-group">
                                                                            <input type="number" name="objectives[<?= $obj->id ?>][weight]" class="form-control" value="<?= esc($obj->weight) ?>" min="0" max="100" readonly tabindex="-1" style="background-color:#f1f3f5;cursor:not-allowed;" required>
                                                                            <span class="input-group-text bg-white">%</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <label class="form-label small fw-bold text-muted field-label mb-1">Assign Departments to Objective</label>
                                                                        <!-- Tom Select Multiple Input -->
                                                                        <select name="objectives[<?= $obj->id ?>][departments][]" class="department-select form-control" multiple placeholder="Search and add departments...">
                                                                            <?php foreach ($uniqueDepartments as $dept): ?>
                                                                                <option value="<?= esc($dept) ?>"><?= esc($dept) ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="objectives[<?= $obj->id ?>][name]" value="<?= esc($obj->name) ?>">
                                                                <input type="hidden" name="objectives[<?= $obj->id ?>][perspective_id]" value="<?= esc($obj->perspective_id) ?>">
                                                            </div>

                                                            <div class="d-flex align-items-center mb-3">
                                                                <i data-lucide="list-checks" class="me-2 text-muted" style="width:18px;height:18px;"></i>
                                                                <span class="fw-bold small text-uppercase text-muted">Key Performance Indicators (KPIs)</span>
                                                            </div>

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
                                                                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 flex-shrink-0" style="font-size: 11px;"><?= esc($kpi->weight) ?>%</span>
                                                                                </button>
                                                                            </h2>
                                                                            <div id="kpi-collapse-<?= esc($kpi->id) ?>" class="accordion-collapse collapse" data-bs-parent="#kpi-acc-<?= esc($obj->id) ?>">
                                                                                <div class="accordion-body">
                                                                                    <!-- KPI INPUTS WRAPPER (Moved dynamically by JS) -->
                                                                                    <div id="kpi-inputs-container-<?= esc($kpi->id) ?>" class="kpi-inputs-wrapper">
                                                                                        <div class="d-flex align-items-center gap-3">
                                                                                            <div class="weight-input-wrap">
                                                                                                <label class="form-label small fw-bold text-muted field-label mb-1">
                                                                                                    Weight (%)
                                                                                                    <i data-lucide="lock" class="ms-1" style="width:12px;height:12px;color:#94a3b8;" title="Read only"></i>
                                                                                                </label>
                                                                                                <input type="number" name="kpis[<?= $kpi->id ?>][weight]" class="form-control weight-input" value="<?= esc($kpi->weight) ?>" min="0" max="100" readonly tabindex="-1" style="background-color:#f1f3f5;cursor:not-allowed;" required>
                                                                                                <span class="weight-suffix">%</span>
                                                                                            </div>
                                                                                            <div class="flex-grow-1 text-muted small fst-italic field-label">
                                                                                                <i data-lucide="info" class="me-1" style="width:14px;height:14px;"></i>
                                                                                                KPI inherits departments from its parent objective.
                                                                                            </div>
                                                                                        </div>
                                                                                        <input type="hidden" name="kpis[<?= $kpi->id ?>][name]" value="<?= esc($kpi->name) ?>">
                                                                                        <input type="hidden" name="kpis[<?= $kpi->id ?>][objective_id]" value="<?= esc($kpi->objective_id) ?>">
                                                                                        <input type="hidden" name="kpis[<?= $kpi->id ?>][perspective_id]" value="<?= esc($obj->perspective_id) ?>">
                                                                                        
                                                                                        <!-- ── BASELINE SECTION ── -->
                                                                                        <div class="baseline-section">
                                                                                            <div class="baseline-header">
                                                                                                <span class="baseline-header-label">
                                                                                                    <i data-lucide="bar-chart-3" style="width:14px;height:14px;"></i>
                                                                                                    Baseline
                                                                                                    <small class="text-muted fw-normal ms-1">(Columns apply to all KPIs)</small>
                                                                                                </span>
                                                                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill add-baseline-btn" data-kpi-id="<?= esc($kpi->id) ?>">
                                                                                                    <i data-lucide="plus" style="width:14px;height:14px;vertical-align:middle;"></i>
                                                                                                    Add Column
                                                                                                </button>
                                                                                            </div>
                                                                                            <div class="baseline-columns-container" id="baseline-columns-<?= esc($kpi->id) ?>" data-kpi-id="<?= esc($kpi->id) ?>">
                                                                                                <?php if (!empty($kpi->baselines)): ?>
                                                                                                    <?php $blIndex = 0; ?>
                                                                                                    <?php foreach ($kpi->baselines as $bl): ?>
                                                                                                        <div class="baseline-column-item" data-col-index="<?= $blIndex ?>">
                                                                                                            <input type="text" name="kpis[<?= esc($kpi->id) ?>][baselines][<?= $blIndex ?>][label]" data-col-index="<?= $blIndex ?>" value="<?= esc($bl->label ?? '') ?>" class="form-control form-control-sm baseline-label-input" placeholder="e.g. First Month">
                                                                                                            <input type="number" step="0.01" name="kpis[<?= esc($kpi->id) ?>][baselines][<?= $blIndex ?>][value]" data-kpi-id="<?= esc($kpi->id) ?>" data-col-index="<?= $blIndex ?>" value="<?= esc($bl->value ?? '') ?>" class="form-control form-control-sm baseline-value-input" placeholder="e.g. 3.4">
                                                                                                            <button type="button" class="btn btn-sm btn-outline-danger remove-baseline-col" data-col-index="<?= $blIndex ?>" title="Remove column">
                                                                                                                <i data-lucide="x" style="width:14px;height:14px;"></i>
                                                                                                            </button>
                                                                                                        </div>
                                                                                                        <?php $blIndex++; ?>
                                                                                                    <?php endforeach; ?>
                                                                                                <?php else: ?>
                                                                                                    <div class="baseline-empty-state">No baseline columns. Click "Add Column" to set baseline values for past months.</div>
                                                                                                <?php endif; ?>
                                                                                            </div>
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
            <!-- VIEW 2: TABLE HTML CONTAINER -->
            <!-- ========================================== -->
            <?php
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
                                <th style="width: 35%;">Strategic Objective & Departments</th>
                                <th style="width: 45%;">KPI / Measure & Weights</th>
                                <!-- Baseline THs will be injected here by JS -->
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
                                                <?php $firstPerspRow = false; ?>
                                            <?php endif; ?>

                                            <?php if ($firstObjRow): ?>
                                                <?php if ($obj): ?>
                                                    <td class="obj-cell" rowspan="<?= (int)$oBlock['rowspan'] ?>" data-full-rowspan="<?= (int)$oBlock['rowspan'] ?>">
                                                        <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                                                            <i data-lucide="target" class="text-primary flex-shrink-0" style="width:15px;height:15px;"></i>
                                                            <span class="fw-semibold text-dark"><?= esc($obj->name) ?></span>
                                                            <?php if ($obj->code): ?>
                                                                <span class="badge bg-light text-secondary border rounded-pill" style="font-size:10px;"><?= esc($obj->code) ?></span>
                                                            <?php endif; ?>
                                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill ms-auto" style="font-size: 11px;"><?= esc($obj->weight) ?>%</span>
                                                        </div>
                                                        <!-- Objective Inputs Placeholder -->
                                                        <div id="table-obj-inputs-container-<?= esc($obj->id) ?>"></div>
                                                    </td>
                                                <?php else: ?>
                                                    <td class="obj-cell text-center text-muted small">
                                                        <i data-lucide="alert-circle" class="me-1" style="width:14px;height:14px;"></i> No objectives defined
                                                    </td>
                                                <?php endif; ?>
                                                <?php $firstObjRow = false; ?>
                                            <?php endif; ?>

                                            <?php if ($kpi): ?>
                                                <td class="kpi-cell">
                                                    <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                                                        <i data-lucide="activity" class="text-success flex-shrink-0" style="width:14px;height:14px;"></i>
                                                        <span class="fw-medium text-dark"><?= esc($kpi->name) ?></span>
                                                        <?php if ($kpi->code): ?>
                                                            <span class="badge bg-light text-secondary border rounded-pill" style="font-size:10px;"><?= esc($kpi->code) ?></span>
                                                        <?php endif; ?>
                                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill ms-auto" style="font-size: 11px;"><?= esc($kpi->weight) ?>%</span>
                                                    </div>
                                                    <!-- KPI Inputs Placeholder -->
                                                    <div id="table-kpi-inputs-container-<?= esc($kpi->id) ?>"></div>
                                                </td>
                                            <?php else: ?>
                                                <td class="kpi-cell text-center text-muted small">
                                                    <i data-lucide="info" class="me-1" style="width:14px;height:14px;"></i> No KPIs defined
                                                </td>
                                            <?php endif; ?>
                                            <!-- Baseline TDs will be injected here by JS -->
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
            <i data-lucide="check-circle" style="width: 20px; height: 20px; color: #4ade80;"></i>
            <span class="fw-bold ms-2">Ready to save?</span>
        </div>
        <button type="submit" class="btn btn-primary rounded-pill px-4 btn-sm fw-bold shadow-sm">
            Save Goal Settings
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
            // Checks for assigned departments at the OBJECTIVE level now
            document.querySelectorAll('.obj-inputs-wrapper .department-select').forEach(sel => {
                if (sel.tomselect && sel.tomselect.getValue().length > 0) hasDept = true;
            });
            return hasDept;
        }

        function updateFooterUI() {
            const hasDept = hasDepartments();
            footer.style.opacity = hasDept ? '1' : '0';
            footer.style.pointerEvents = hasDept ? 'all' : 'none';
        }

        // Initialize Tom Select on all Objective department dropdowns
        document.querySelectorAll('.department-select').forEach(selectEl => {
            const ts = new TomSelect(selectEl, {
                maxItems: null,
                plugins: ['remove_button'],
                create: true,
                hideSelected: true, // Built-in feature: hides selected options from the dropdown list
                dropdownParent: 'body', // Appends dropdown to body to prevent z-index/overflow issues
                closeAfterSelect: false, // Keep open for easier multiple selections
                onItemAdd:function(){
                    this.setTextboxValue('');
                    this.refreshOptions();
                    updateFooterUI();
                },
                onItemRemove: function() { updateFooterUI(); },
                onClear: function() { updateFooterUI(); },
                render:{
                    option:function(data,escape){
                        return '<div class="d-flex"><span>' + escape(data.value) + '</span><span class="ms-auto text-muted">' + escape(data.date || '') + '</span></div>';
                    },
                    item:function(data,escape){
                        return '<div>' + escape(data.value) + '</div>';
                    }
                },
                onInitialize: function() {
                    const self = this;
                    const dropdownContent = self.dropdown_content;

                    // Build header with Select All / Remove All buttons
                    const header = document.createElement('div');
                    header.className = 'ts-dropdown-header';

                    const selectAllBtn = document.createElement('button');
                    selectAllBtn.type = 'button';
                    selectAllBtn.className = 'ts-action-btn ts-select-all';
                    selectAllBtn.innerHTML = '<i data-lucide="check-check" style="width:12px;height:12px;vertical-align:middle;margin-right:3px;"></i> Select All';

                    const removeAllBtn = document.createElement('button');
                    removeAllBtn.type = 'button';
                    removeAllBtn.className = 'ts-action-btn ts-remove-all';
                    removeAllBtn.innerHTML = '<i data-lucide="trash-2" style="width:12px;height:12px;vertical-align:middle;margin-right:3px;"></i> Remove All';

                    // Select All: pick every available option value
                    selectAllBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        // Safely pull all loaded option values from Tom Select's internal options
                        const allValues = Object.keys(self.options);
                        self.setValue(allValues);
                        updateFooterUI();
                        self.close(); // close so user sees the result
                    });

                    // Remove All: clear all selected items
                    removeAllBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        self.clear();
                        updateFooterUI();
                        self.close();
                    });

                    header.appendChild(selectAllBtn);
                    header.appendChild(removeAllBtn);

                    // Insert header above the scrollable option list
                    dropdownContent.parentNode.insertBefore(header, dropdownContent);

                    // Re-render lucide icons inside the header
                    if (window.lucide) lucide.createIcons();
                }
            });
        });

        // ── View Switching Logic ──
        const viewAccordion = document.getElementById('view-accordion');
        const viewTable = document.getElementById('view-table');
        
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

                // Move Objective inputs back to accordion
                document.querySelectorAll('[id^="table-obj-inputs-container-"]').forEach(emptyContainer => {
                    const objId = emptyContainer.id.replace('table-obj-inputs-container-', '');
                    const inputs = document.getElementById(`obj-inputs-container-${objId}`);
                    if (inputs && inputs.closest('#view-table')) {
                        const body = document.getElementById(`obj-collapse-${objId}`).querySelector('.accordion-body');
                        body.insertBefore(inputs, body.firstChild);
                    }
                });

                // Move KPI inputs back to accordion
                document.querySelectorAll('[id^="table-kpi-inputs-container-"]').forEach(emptyContainer => {
                    const kpiId = emptyContainer.id.replace('table-kpi-inputs-container-', '');
                    const inputs = document.getElementById(`kpi-inputs-container-${kpiId}`);
                    if (inputs && inputs.closest('#view-table')) {
                        document.getElementById(`kpi-collapse-${kpiId}`).querySelector('.accordion-body').appendChild(inputs);
                    }
                });

                renderBaselines(); // Render baselines for accordion view

            } else if (viewType === 'table') {
                viewAccordion.classList.add('d-none');
                viewTable.classList.remove('d-none');
                setActiveBtn(btnTable);

                // Move Objective inputs to table view
                document.querySelectorAll('.obj-inputs-wrapper').forEach(inputs => {
                    const objId = inputs.id.replace('obj-inputs-container-', '');
                    const tableContainer = document.getElementById(`table-obj-inputs-container-${objId}`);
                    if (tableContainer) {
                        tableContainer.appendChild(inputs);
                    }
                });

                // Move KPI inputs to table view
                document.querySelectorAll('.kpi-inputs-wrapper').forEach(inputs => {
                    const kpiId = inputs.id.replace('kpi-inputs-container-', '');
                    const tableContainer = document.getElementById(`table-kpi-inputs-container-${kpiId}`);
                    if (tableContainer) {
                        tableContainer.appendChild(inputs);
                    }
                });

                renderBaselines(); // Render baselines for table view (separate columns)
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
                    let objHasMatch = perspHasMatch;
                    const objName = obj.dataset.searchName.toLowerCase();

                    if (term !== '' && objName.includes(term)) objHasMatch = true;

                    obj.querySelectorAll('.bsc-kpi').forEach(kpi => {
                        const kpiName = kpi.dataset.searchName.toLowerCase();
                        let kpiMatch = term !== '' && kpiName.includes(term);
                        
                        let showKpi = term === '' || kpiMatch || objHasMatch || perspHasMatch;
                        
                        if (showKpi) {
                            kpi.style.display = '';
                            if (term !== '' && (kpiMatch || objHasMatch || perspHasMatch)) {
                                kpi.classList.add('search-highlight');
                                objHasMatch = true;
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
                    row.querySelectorAll('td').forEach(td => td.classList.add('search-highlight'));
                    
                    const pid = row.dataset.perspGroup;
                    const firstPerspRow = document.querySelector(`#view-table tr.table-data-row[data-persp-group="${CSS.escape(pid)}"]`);
                    if (firstPerspRow) {
                        firstPerspRow.querySelectorAll('.persp-cell').forEach(td => td.classList.add('search-highlight'));
                    }
                    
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

        // ── Global Baseline Column Management ──
        let globalBaselineLabels = [];
        let globalBaselineValues = {}; 

        function escapeHtml(text) {
            const map = { '"': '&quot;', '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;' };
            return String(text).replace(/["&<>'"]/g, m => map[m]);
        }

        function renderAccordionBaselines() {
            document.querySelectorAll('.baseline-columns-container').forEach(container => {
                const kpiId = container.dataset.kpiId;
                container.innerHTML = '';
                if (globalBaselineLabels.length === 0) {
                    container.innerHTML = '<div class="baseline-empty-state">No baseline columns. Click "Add Column" to set baseline values for past months.</div>';
                } else {
                    globalBaselineLabels.forEach((label, index) => {
                        const val = globalBaselineValues[kpiId]?.[index] || '';
                        container.insertAdjacentHTML('beforeend', `
                            <div class="baseline-column-item" data-col-index="${index}">
                                <input type="text" name="kpis[${kpiId}][baselines][${index}][label]" data-col-index="${index}" value="${escapeHtml(label)}" class="form-control form-control-sm baseline-label-input" placeholder="e.g. Month">
                                <input type="number" step="0.01" name="kpis[${kpiId}][baselines][${index}][value]" data-kpi-id="${kpiId}" data-col-index="${index}" value="${escapeHtml(val)}" class="form-control form-control-sm baseline-value-input" placeholder="e.g. 3.4">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-baseline-col" data-col-index="${index}" title="Remove column">
                                    <i data-lucide="x" style="width:14px;height:14px;"></i>
                                </button>
                            </div>
                        `);
                    });
                }
            });
            
            // Clear table view baselines to prevent duplicate form submissions
            clearTableBaselines();
            lucide.createIcons();
        }

        function renderTableBaselines() {
            const table = document.querySelector('#view-table table.bsc-hierarchy-table');
            
            // 1. Update Headers
            const headerRow = table.querySelector('thead tr');
            headerRow.querySelectorAll('.baseline-th').forEach(th => th.remove());
            
            globalBaselineLabels.forEach((label, index) => {
                const th = document.createElement('th');
                th.className = 'baseline-th';
                th.innerHTML = `<input type="text" data-col-index="${index}" value="${escapeHtml(label)}" class="form-control form-control-sm baseline-label-input" placeholder="e.g. Month">`;
                headerRow.appendChild(th);
            });

            // 2. Update Body Rows
            table.querySelectorAll('tbody tr').forEach(row => {
                row.querySelectorAll('.baseline-td').forEach(td => td.remove());
                
                const kpiContainer = row.querySelector('[id^="table-kpi-inputs-container-"]');
                
                if (!kpiContainer) {
                    // This row doesn't have KPI inputs (it's an empty row)
                    // Add empty TDs to fill the space
                    for(let i=0; i<globalBaselineLabels.length; i++) {
                        const td = document.createElement('td');
                        td.className = 'baseline-td kpi-cell';
                        row.appendChild(td);
                    }
                    return;
                }

                const kpiId = kpiContainer.id.replace('table-kpi-inputs-container-', '');
                globalBaselineLabels.forEach((label, index) => {
                    const val = globalBaselineValues[kpiId]?.[index] || '';
                    const td = document.createElement('td');
                    td.className = 'baseline-td kpi-cell'; 
                    td.innerHTML = `
                        <input type="hidden" data-col-index="${index}" name="kpis[${kpiId}][baselines][${index}][label]" value="${escapeHtml(label)}" class="baseline-label-hidden">
                        <input type="number" step="0.01" name="kpis[${kpiId}][baselines][${index}][value]" data-kpi-id="${kpiId}" data-col-index="${index}" value="${escapeHtml(val)}" class="form-control form-control-sm baseline-value-input" placeholder="e.g. 3.4">
                    `;
                    row.appendChild(td);
                });
            });

            // Clear accordion view baselines to prevent duplicate form submissions
            document.querySelectorAll('.baseline-columns-container').forEach(container => {
                container.innerHTML = '';
            });
            lucide.createIcons();
        }

        function clearTableBaselines() {
            const table = document.querySelector('#view-table table.bsc-hierarchy-table');
            table.querySelectorAll('thead .baseline-th').forEach(th => th.remove());
            table.querySelectorAll('tbody .baseline-td').forEach(td => td.remove());
        }

        function renderBaselines() {
            const isTable = !document.getElementById('view-table').classList.contains('d-none');
            if (isTable) {
                renderTableBaselines();
            } else {
                renderAccordionBaselines();
            }
        }

        function initGlobalBaselines() {
            const firstContainer = document.querySelector('.baseline-columns-container');
            if (firstContainer) {
                firstContainer.querySelectorAll('.baseline-column-item').forEach((item, index) => {
                    const labelInput = item.querySelector('.baseline-label-input');
                    globalBaselineLabels.push(labelInput ? labelInput.value : '');
                });
            }
            
            // Read values for all KPIs
            document.querySelectorAll('.baseline-columns-container').forEach(container => {
                const kpiId = container.dataset.kpiId;
                globalBaselineValues[kpiId] = [];
                container.querySelectorAll('.baseline-column-item').forEach((item, index) => {
                    const valInput = item.querySelector('.baseline-value-input');
                    globalBaselineValues[kpiId][index] = valInput ? valInput.value : '';
                });
            });
            
            renderBaselines(); // Render based on current view (default accordion)
        }

        // Initialize on load
        initGlobalBaselines();

        // Event delegation: Add baseline column globally
        document.addEventListener('click', function(e) {
            const addBtn = e.target.closest('.add-baseline-btn');
            if (addBtn) {
                e.preventDefault();
                const count = globalBaselineLabels.length;
                const suggestedLabel = count === 0 ? 'Past Month' : `Month ${count + 1}`;
                globalBaselineLabels.push(suggestedLabel);
                renderBaselines();
                
                // Focus the newly added label
                setTimeout(() => {
                    const isTable = !document.getElementById('view-table').classList.contains('d-none');
                    let newLabel;
                    if (isTable) {
                        newLabel = document.querySelector(`#view-table thead .baseline-th:last-child .baseline-label-input`);
                    } else {
                        const kpiId = addBtn.dataset.kpiId;
                        newLabel = document.querySelector(`#baseline-columns-${kpiId} .baseline-column-item[data-col-index="${count}"] .baseline-label-input`);
                    }
                    if (newLabel) {
                        newLabel.focus();
                        newLabel.select();
                    }
                }, 50);
            }
        });

        // Event delegation: Remove baseline column globally
        document.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-baseline-col');
            if (removeBtn) {
                e.preventDefault();
                const col = removeBtn.closest('.baseline-column-item');
                if (col) {
                    const colIndex = parseInt(col.dataset.colIndex, 10);
                    globalBaselineLabels.splice(colIndex, 1);
                    
                    // Shift values down
                    Object.keys(globalBaselineValues).forEach(kpiId => {
                        globalBaselineValues[kpiId].splice(colIndex, 1);
                    });
                    
                    renderBaselines();
                }
            }
        });

        // Event delegation: Sync label inputs globally and update values
        document.addEventListener('input', function(e) {
            const labelInput = e.target.closest('.baseline-label-input');
            if (labelInput) {
                const colIndex = parseInt(labelInput.dataset.colIndex, 10);
                globalBaselineLabels[colIndex] = labelInput.value;
                
                // Sync other visible label inputs
                document.querySelectorAll(`.baseline-label-input[data-col-index="${colIndex}"]`).forEach(input => {
                    if (input !== labelInput) input.value = labelInput.value;
                });
                
                // Update hidden inputs in table view
                document.querySelectorAll(`.baseline-label-hidden[data-col-index="${colIndex}"]`).forEach(input => {
                    input.value = labelInput.value;
                });
                return;
            }

            const valueInput = e.target.closest('.baseline-value-input');
            if (valueInput) {
                const kpiId = valueInput.dataset.kpiId;
                const colIndex = parseInt(valueInput.dataset.colIndex, 10);
                if (!globalBaselineValues[kpiId]) globalBaselineValues[kpiId] = [];
                globalBaselineValues[kpiId][colIndex] = valueInput.value;
            }
        });

    });
</script>
<?php $this->endSection() ?>