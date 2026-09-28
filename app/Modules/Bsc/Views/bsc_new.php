<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<link rel="icon" href="data:,">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css">

<style>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/setting/assets/css/list.css') ?>
</style>

<style>
/* =====================================================================
   New scorecard builder — presentation only (standards §4.2).
   Tree reuses the Bsc settings accordion classes (persp-/obj-/kpi-accordion)
   already styled by the settings list.css. Structure is read-only here.
   Department shares are independent per KPI (no 100% total rule).
   ===================================================================== */
.bsc-md {
    --md-primary: #0b57d0;
    --md-on-primary: #fff;
    --md-surface: #fff;
    --md-on-surface: #1f1f1f;
    --md-on-surface-variant: #5f6368;
    --md-outline-variant: #e3e6e8;
    --md-surface-container: #f0f4f9;
    --md-surface-container-low: #f8fafd;
    --md-secondary-container: #d3e3fd;
    --md-on-secondary-container: #041e49;
    --md-state: rgba(31, 31, 31, .05);

    --md-radius: 16px;
    --md-radius-sm: 10px;
    --md-radius-pill: 999px;
    --md-shadow: 0 1px 2px rgba(0, 0, 0, .03), 0 6px 20px rgba(0, 0, 0, .04);

    font-family: Roboto, system-ui, -apple-system, sans-serif;
    color: var(--md-on-surface);
    -webkit-font-smoothing: antialiased;
}
.bsc-md h2, .bsc-md h3, .bsc-md h5 { font-family: inherit; }
.min-w-0 { min-width: 0; }

/* type */
.bsc-headline    { font-size: 1.375rem; font-weight: 500; line-height: 1.75rem; letter-spacing: -.01em; }
.bsc-panel-title { font-size: 1.0625rem; font-weight: 500; line-height: 1.5rem; }
.bsc-body-md     { font-size: .875rem;   line-height: 1.25rem; }
.bsc-body-sm     { font-size: .75rem;    line-height: 1.125rem; color: var(--md-on-surface-variant); }
.bsc-label {
    font-size: .6875rem; font-weight: 500; line-height: 1rem;
    letter-spacing: .05em; text-transform: uppercase;
    color: var(--md-on-surface-variant);
}

/* buttons */
.bsc-filled-btn, .bsc-outlined-btn, .bsc-text-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
    border: 0; border-radius: var(--md-radius-pill);
    font-size: .875rem; font-weight: 500; text-decoration: none; cursor: pointer;
    transition: filter .15s ease, background .12s ease, box-shadow .15s ease;
}
.bsc-filled-btn   { height: 40px; padding: 0 22px; background: var(--md-primary); color: var(--md-on-primary); }
.bsc-filled-btn:hover   { color: var(--md-on-primary); filter: brightness(.94); box-shadow: 0 1px 3px rgba(0,0,0,.18); }
.bsc-outlined-btn { height: 38px; padding: 0 16px; border: 1px solid var(--md-outline-variant); background: transparent; color: var(--md-primary); font-size: .8125rem; }
.bsc-outlined-btn:hover { background: var(--md-state); border-color: #747775; color: var(--md-primary); }
.bsc-text-btn     { height: 38px; padding: 0 14px; background: transparent; color: var(--md-on-surface-variant); font-size: .8125rem; }
.bsc-text-btn:hover     { background: var(--md-state); color: var(--md-on-surface); }
.bsc-filled-btn:focus-visible, .bsc-outlined-btn:focus-visible, .bsc-text-btn:focus-visible,
.bsc-icon-btn:focus-visible, .mini-btn:focus-visible { outline: 2px solid var(--md-primary); outline-offset: 2px; }
.bsc-icon-btn {
    width: 30px; height: 30px; border-radius: var(--md-radius-pill); border: 0;
    background: transparent; color: var(--md-on-surface-variant);
    display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
    transition: background .12s ease, color .12s ease; cursor: pointer;
}
.bsc-icon-btn:hover { background: var(--md-state); color: var(--md-on-surface); }

/* compact action buttons (Add / Select all / Remove all) */
.mini-btn {
    display: inline-flex; align-items: center; gap: 5px;
    height: 26px; padding: 0 11px;
    border: 1px solid var(--md-outline-variant); border-radius: var(--md-radius-pill);
    background: var(--md-surface); color: var(--md-on-surface-variant);
    font: inherit; font-size: .75rem; font-weight: 500; white-space: nowrap; cursor: pointer;
    transition: background .12s ease, color .12s ease, border-color .12s ease;
}
.mini-btn i, .mini-btn svg { width: 12px; height: 12px; flex-shrink: 0; }
.mini-btn:hover { background: var(--md-surface-container); color: var(--md-on-surface); border-color: #cfd4d8; }
.mini-btn.primary { border-color: #c7dafc; color: var(--md-primary); }
.mini-btn.primary:hover { background: var(--md-secondary-container); border-color: #a8c6fa; color: #0842a0; }
.mini-btn.danger { border-color: #f3c8c8; color: #b91c1c; }
.mini-btn.danger:hover { background: #fee2e2; border-color: #eba6a6; color: #991b1b; }

/* fields */
.md-field label { display: block; margin-bottom: 6px; font-size: .6875rem; font-weight: 500; color: var(--md-on-surface-variant); letter-spacing: .05em; text-transform: uppercase; }
.md-field input, .md-field textarea {
    width: 100%; border: 1px solid var(--md-outline-variant); border-radius: var(--md-radius-sm);
    padding: 10px 14px; font-size: .875rem; color: var(--md-on-surface);
    background: var(--md-surface); outline: none; font-family: inherit;
    transition: border-color .15s ease, box-shadow .15s ease;
}
.md-field input:focus, .md-field textarea:focus { border-color: var(--md-primary); box-shadow: 0 0 0 1px var(--md-primary); }
.md-field input::placeholder, .md-field textarea::placeholder { color: #9aa0a6; }
.md-field.is-invalid input, .md-field.is-invalid textarea { border-color: #dc2626 !important; box-shadow: 0 0 0 1px #dc2626; }

/* Tom Select — dropdown renders at <body> level so cards can never clip it */
.ts-wrapper { width: 100%; }
body > .ts-dropdown {
    z-index: 2080; border-radius: 10px; border: 1px solid #e3e6e8;
    box-shadow: 0 8px 24px rgba(0, 0, 0, .14); overflow: hidden;
}
body > .ts-dropdown .active { background: #d3e3fd; }

/* validation highlight (red lines only — no message) */
.dept-row.is-invalid .ts-control,
.dept-row.is-invalid .dept-weight-wrap input { border-color: #dc2626 !important; box-shadow: 0 0 0 1px #dc2626; }

/* surfaces */
.bsc-surface {
    background: var(--md-surface); border: 1px solid var(--md-outline-variant);
    border-radius: var(--md-radius); box-shadow: var(--md-shadow);
    padding: 22px 24px 24px; margin-bottom: 20px;
}
.bsc-surface-head { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
.bsc-surface-icon {
    width: 40px; height: 40px; border-radius: var(--md-radius-pill);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}

/* upload / files / map */
.md-upload-zone {
    border: 1.5px dashed var(--md-outline-variant); border-radius: 14px;
    background: var(--md-surface-container-low); padding: 22px 16px; text-align: center;
    cursor: pointer; transition: border-color .15s ease, background .15s ease;
}
.md-upload-zone:hover, .md-upload-zone.dragover { border-color: var(--md-primary); background: var(--md-secondary-container); }
.md-upload-icon {
    width: 44px; height: 44px; border-radius: 50%;
    background: var(--md-surface-container); color: var(--md-primary);
    display: flex; align-items: center; justify-content: center; margin: 0 auto 10px;
}
.md-file-item {
    display: flex; align-items: center; gap: 12px; padding: 9px 12px;
    background: var(--md-surface); border: 1px solid var(--md-outline-variant);
    border-radius: 12px; transition: background .12s ease;
}
.md-file-item:hover { background: var(--md-surface-container-low); }
.md-map-frame { position: relative; border: 1px solid var(--md-outline-variant); border-radius: 14px; background: var(--md-surface-container-low); overflow: hidden; }
.md-map-badge {
    position: absolute; top: 12px; left: 12px; z-index: 2;
    background: rgba(255, 255, 255, .92); backdrop-filter: blur(4px);
    border: 1px solid var(--md-outline-variant); border-radius: var(--md-radius-pill);
    padding: 3px 10px; font-size: .6875rem; font-weight: 500; color: var(--md-on-surface-variant);
}
.md-map-actions { position: absolute; top: 10px; right: 10px; display: flex; gap: 6px; z-index: 2; }
.md-map-actions .bsc-icon-btn { background: rgba(255,255,255,.92); width: 30px; height: 30px; box-shadow: var(--md-shadow); }

/* search / chips / toggle */
.bsc-search {
    display: flex; align-items: center; gap: 10px;
    height: 42px; padding: 0 16px;
    background: var(--md-surface-container); border: 1px solid transparent;
    border-radius: var(--md-radius-pill);
    transition: background .15s ease, border-color .15s ease, box-shadow .15s ease;
}
.bsc-search i, .bsc-search svg { color: var(--md-on-surface-variant); transition: color .15s ease; }
.bsc-search:focus-within { background: var(--md-surface); border-color: var(--md-primary); box-shadow: 0 0 0 1px var(--md-primary); }
.bsc-search:focus-within i, .bsc-search:focus-within svg { color: var(--md-primary); }
.bsc-search input { flex: 1; min-width: 0; border: 0; background: transparent; outline: none; font: inherit; font-size: .875rem; color: var(--md-on-surface); }
.bsc-search input::placeholder { color: var(--md-on-surface-variant); }

.bsc-chip {
    display: inline-flex; align-items: center; gap: 6px;
    height: 28px; padding: 0 12px;
    border: 1px solid var(--md-outline-variant); border-radius: var(--md-radius-pill);
    background: var(--md-surface); color: var(--md-on-surface-variant);
    font-size: .75rem; font-weight: 500; white-space: nowrap; text-decoration: none;
}
.bsc-chip:hover { background: var(--md-state); color: var(--md-on-surface); }
.bsc-chip.ok   { background: #dcfce7; border-color: transparent; color: #166534; }
.bsc-chip.warn { background: #ffe9cc; border-color: transparent; color: #92400e; }
.bsc-chip-dot  { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }

.view-toggle { display: inline-flex; gap: 2px; background: var(--md-surface-container); border-radius: var(--md-radius-pill); padding: 3px; }
.view-toggle button {
    height: 34px; padding: 0 16px; border: 0; border-radius: var(--md-radius-pill);
    background: transparent; color: var(--md-on-surface-variant);
    font: inherit; font-size: .8125rem; font-weight: 500; cursor: pointer;
    display: inline-flex; align-items: center; gap: 7px;
    transition: background .15s ease, color .15s ease, box-shadow .15s ease;
}
.view-toggle button:hover { color: var(--md-on-surface); }
.view-toggle button.active { background: var(--md-surface); color: var(--md-on-surface); box-shadow: 0 1px 2px rgba(0,0,0,.12); }
.view-toggle button:focus-visible { outline: 2px solid var(--md-primary); outline-offset: 1px; }

/* reference strips */
.ref-strip { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 14px; }
.weight-pill {
    display: inline-flex; align-items: center; gap: 8px; height: 32px; padding: 0 12px;
    background: var(--md-surface-container-low); border: 1px solid var(--md-outline-variant);
    border-radius: var(--md-radius-pill); cursor: default;
}
.weight-pill .wp-dot  { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.weight-pill .wp-name { font-size: .8125rem; font-weight: 500; white-space: nowrap; }
.weight-pill .wp-val  { font-size: .8125rem; font-weight: 500; font-variant-numeric: tabular-nums; }
.weight-pill .wp-bar  { width: 44px; height: 4px; border-radius: 2px; background: var(--md-surface-container); overflow: hidden; }
.weight-pill .wp-bar > span { display: block; height: 100%; border-radius: 2px; }

/* per-KPI target grid */
.kpi-quarter-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 8px; }
.kpi-q-box { background: #f8fafd; border: 1px solid #e3e6e8; border-radius: 8px; padding: 8px 10px; }
.kpi-q-box .q-label { font-size: .625rem; font-weight: 500; color: #5f6368; letter-spacing: .05em; text-transform: uppercase; margin-bottom: 5px; display: flex; justify-content: space-between; gap: 4px; }
.kpi-q-box input { border: 1px solid #e3e6e8; border-radius: 6px; background: #fff; padding: 5px 8px; font-size: .8125rem; font-weight: 500; width: 100%; outline: none; text-align: center; font-variant-numeric: tabular-nums; }
.kpi-q-box input:focus { border-color: var(--md-primary); box-shadow: 0 0 0 1px var(--md-primary); }

/* department allocation — independent shares per department */
.dept-row { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
.dept-row select, .dept-row .ts-wrapper { flex: 1; min-width: 0; }
.dept-row select, .dept-row .ts-control {
    border: 1px solid #e3e6e8; border-radius: 8px;
    padding: 6px 12px; font-size: .8125rem; background: #fff;
    color: var(--md-on-surface); outline: none; font-family: inherit;
}
.dept-row .ts-control { min-height: 34px; display: flex; align-items: center; }
.dept-weight-wrap { width: 100px; position: relative; flex-shrink: 0; }
.dept-weight-wrap input { width: 100%; border: 1px solid #e3e6e8; border-radius: 8px; padding: 6px 26px 6px 10px; font-size: .8125rem; font-weight: 500; text-align: right; outline: none; font-variant-numeric: tabular-nums; }
.dept-weight-wrap input:focus { border-color: var(--md-primary); }
.percent-mark { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); font-size: 11px; color: #5f6368; pointer-events: none; }

/* table view */
.bsc-table-wrap { border: 1px solid #e3e6e8; border-radius: 10px; overflow: auto; background: #fff; max-height: 70vh; }
.bsc-table { width: 100%; min-width: 900px; border-collapse: separate; border-spacing: 0; margin: 0; }
.bsc-table thead th {
    font-size: .625rem; font-weight: 500; letter-spacing: .05em; text-transform: uppercase;
    color: #5f6368; background: #f8fafd;
    padding: 9px 12px; border-bottom: 1px solid #e3e6e8;
    white-space: nowrap; text-align: left; position: sticky; top: 0; z-index: 1;
}
.bsc-table thead th.text-end, .bsc-table td.text-end { text-align: right; }
.bsc-table td { padding: 8px 12px; border-bottom: 1px solid #e3e6e8; vertical-align: middle; }
.bsc-table tbody tr:last-child td { border-bottom: 0; }
.bsc-table tr.kpi-row { transition: background .12s ease; }
.bsc-table tr.kpi-row:hover td { background: #f8fafd; }
.bsc-table tr.group-row td {
    background: color-mix(in srgb, var(--pc) 7%, #fff);
    border-bottom: 1px solid color-mix(in srgb, var(--pc) 28%, transparent);
    box-shadow: inset 3px 0 0 var(--pc); cursor: pointer; padding: 9px 12px;
}
.bsc-table tr.group-row:hover td { background: color-mix(in srgb, var(--pc) 11%, #fff); }
.bsc-table tr.group-row .chevron-arrow { transition: transform .18s ease; color: var(--pc); }
.bsc-table tr.group-row.closed .chevron-arrow { transform: rotate(-90deg); }
.bsc-table .cell-input {
    width: 76px; border: 1px solid #e3e6e8; border-radius: 6px;
    background: #fff; padding: 5px 8px; font-size: .8125rem; font-weight: 500;
    text-align: center; outline: none; font-variant-numeric: tabular-nums; font-family: inherit;
}
.bsc-table .cell-input:focus { border-color: var(--md-primary); box-shadow: 0 0 0 1px var(--md-primary); }
.bsc-table .q-wrap { position: relative; display: inline-block; }
.bsc-table .q-wrap .u { position: absolute; right: 7px; top: 50%; transform: translateY(-50%); font-size: 10px; color: #5f6368; pointer-events: none; }
.bsc-table .q-wrap .cell-input { padding-right: 20px; }

/* objective + department presentation in table view */
.bsc-td-obj { display: flex; align-items: center; gap: 8px; min-width: 0; max-width: 200px; }
.bsc-td-obj .o-ic {
    width: 26px; height: 26px; border-radius: 8px; flex-shrink: 0;
    background: #f0f4f9; color: #5f6368;
    display: inline-flex; align-items: center; justify-content: center;
}
/* department cell — SINGLE LINE so rows stay short (chips capped by JS) */
.bsc-td-depts { display: flex; align-items: center; gap: 4px; max-width: 250px; overflow: hidden; }
.dept-chip {
    display: inline-flex; align-items: center; height: 22px; padding: 0 8px;
    border-radius: var(--md-radius-pill); font-size: .6875rem; font-weight: 500;
    background: #f0f4f9; color: #3c4043;
    white-space: nowrap; max-width: 120px; overflow: hidden; text-overflow: ellipsis;
    flex-shrink: 1; min-width: 0;
}
.dept-chip strong { font-weight: 600; margin-left: 2px; font-variant-numeric: tabular-nums; }
.dept-chip.more { background: #fff; border: 1px dashed #cfd4d8; color: #5f6368; flex-shrink: 0; }
.td-none { font-size: .75rem; color: #9aa0a6; white-space: nowrap; }
.cell-edit {
    width: 24px; height: 24px; border: 0; border-radius: 50%;
    background: transparent; color: #5f6368; cursor: pointer; flex-shrink: 0;
    display: inline-flex; align-items: center; justify-content: center;
    transition: background .12s ease, color .12s ease;
}
.cell-edit:hover { background: #f0f4f9; color: #1f1f1f; }
.cell-edit:focus-visible { outline: 2px solid var(--md-primary); outline-offset: 1px; }

/* bottom bar */
.bsc-bottom-bar {
    position: sticky; bottom: 12px; z-index: 100;
    background: #fff; border: 1px solid #e3e6e8;
    border-radius: 16px; box-shadow: 0 4px 16px rgba(0, 0, 0, .08);
    padding: 12px 20px;
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
}
</style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>

<div class="bsc-md">

<?php
/* ------------------------------------------------------------------
   Presentation helpers only — every value arrives from
   ScorecardService::getScorecardBuilderData().
   ------------------------------------------------------------------ */
 $statusDraft = \App\Modules\Bsc\Constants\ScorecardStatus::DRAFT;

 $isHex = static fn (string $color): bool => (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $color);
 $tint  = static fn (string $color): string => $isHex($color) ? $color . '15' : 'rgba(79, 70, 229, .09)';

 $groupedObjectives = $groupedObjectives ?? [];
 $periods           = $periods ?? [];
 $selectedYear      = $selectedYear ?? null;
 $departments       = $departments ?? [];
 $totalWeight       = (float) ($totalWeight ?? 0);
 $twOk              = abs($totalWeight - 100) < 0.05;
/* KPI + Objective + Weight + Departments (+ one column per period) */
 $tableColspan      = 4 + count($periods);

 $deptJson = json_encode(
    array_map(static fn (array $d): array => ['id' => (int) $d['id'], 'name' => (string) $d['name']], $departments),
    JSON_HEX_TAG | JSON_UNESCAPED_UNICODE
);

/* Pencil icon as inline SVG — avoids re-scanning lucide on every chip refresh. */
 $pencilSvg = '<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" '
    . 'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
    . '<path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path><path d="m15 5 4 4"></path></svg>';

/* No `required` on the native select — Tom Select hides it, so the browser
   cannot focus it for native validation; we validate on submit in JS. */
 $deptSelectHtml = static function (int $kpiId) use ($departments): string {
    $html = '<select class="dept-select" name="kpis[' . $kpiId . '][departments][][department_id]">';
    $html .= '<option value="">Select department…</option>';
    foreach ($departments as $department) {
        $html .= '<option value="' . (int) $department['id'] . '">' . esc($department['name']) . '</option>';
    }

    return $html . '</select>';
};
?>

<!-- ═══════════════ TOP BAR ═══════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="d-flex align-items-center gap-3 min-w-0">
        <a href="<?= esc($backUrl ?? $adminLink) ?>" class="bsc-icon-btn" aria-label="Back">
            <i data-lucide="arrow-left" style="width:20px;height:20px;"></i>
        </a>
        <div class="min-w-0">
            <h2 class="bsc-headline mb-0">New scorecard</h2>
            <div class="bsc-body-sm">
                <?= count($groupedObjectives) ?> perspectives · <?= (int) $objectiveCount ?> objectives ·
                <?= (int) $kpiCount ?> KPIs from BSC Settings
            </div>
        </div>
    </div>
</div>

<form id="bscCreateForm" method="post" enctype="multipart/form-data" action="<?= esc(url_to('bsc-store')) ?>">
    <?php if (function_exists('csrf_field')) echo csrf_field(); ?>
    <input type="hidden" name="scope_year" value="<?= (int) old('scope_year', (string) ($selectedYear ?? 0)) ?>">

    <!-- ═══════════════ SECTION 1 — GENERAL ═══════════════ -->
    <div class="bsc-surface">
        <div class="bsc-surface-head">
            <div class="bsc-surface-icon" style="background:var(--md-secondary-container);color:var(--md-primary);">
                <i data-lucide="info" style="width:20px;height:20px;"></i>
            </div>
            <div class="min-w-0">
                <h5 class="bsc-panel-title mb-0">General information</h5>
                <div class="bsc-body-sm">Title, description and supporting reference files</div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12">
                <div class="md-field" id="fTitleField">
                    <label for="fTitle">Scorecard title</label>
                    <input type="text" id="fTitle" name="title" maxlength="120"
                           value="<?= esc(old('title', '')) ?>"
                           placeholder="e.g. FY <?= (int) ($selectedYear ?? date('Y')) ?> Corporate Scorecard">
                </div>
            </div>

            <div class="col-12">
                <div class="md-field">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="fDesc" class="mb-0">Description</label>
                        <span class="bsc-body-sm"><span id="descCount">0</span> / 500</span>
                    </div>
                    <textarea id="fDesc" name="description" rows="3" maxlength="500"
                              placeholder="What is this scorecard for, and who reviews it?"><?= esc(old('description', '')) ?></textarea>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="bsc-label mb-2">Attachments</div>
                <div class="md-upload-zone" id="attachZone" role="button" tabindex="0" aria-label="Add attachments">
                    <div class="md-upload-icon"><i data-lucide="paperclip" style="width:20px;height:20px;"></i></div>
                    <div class="bsc-body-md fw-medium">Drop files here or <span style="color:var(--md-primary);text-decoration:underline;">browse</span></div>
                    <div class="bsc-body-sm mt-1">PDF, DOCX, XLSX · up to 10 MB each</div>
                    <input type="file" id="attachInput" name="attachments[]" class="d-none" multiple>
                </div>
                <div class="d-flex flex-column gap-2 mt-3" id="attachList"></div>
            </div>

            <div class="col-lg-5">
                <div class="bsc-label mb-2">Strategic map</div>
                <div class="md-map-frame" id="mapZone">
                    <span class="md-map-badge"><i data-lucide="map" style="width:11px;height:11px;" class="me-1"></i> Strategic map</span>
                    <div class="md-map-actions">
                        <button type="button" class="bsc-icon-btn" id="mapReplace" title="Upload"><i data-lucide="image-up" style="width:14px;height:14px;"></i></button>
                        <button type="button" class="bsc-icon-btn" id="mapRemove" title="Remove"><i data-lucide="trash-2" style="width:14px;height:14px;"></i></button>
                    </div>
                    <div id="mapPreview" style="aspect-ratio:16/10;">
                        <div class="md-upload-zone" style="height:100%;display:flex;flex-direction:column;justify-content:center;">
                            <div class="md-upload-icon"><i data-lucide="image-plus" style="width:20px;height:20px;"></i></div>
                            <div class="bsc-body-md fw-medium">Upload the strategic map</div>
                            <div class="bsc-body-sm mt-1">PNG, JPG or SVG</div>
                        </div>
                    </div>
                    <input type="file" id="mapInput" name="strategic_map" accept="image/*" class="d-none">
                </div>
                <div class="bsc-body-sm mt-1">PNG, JPG or SVG · rendered on the scorecard dashboard</div>
            </div>
        </div>
    </div>

    <!-- ═══════════════ SECTION 2 — SCORECARD ═══════════════ -->
    <div class="bsc-surface">
        <div class="bsc-surface-head">
            <div class="bsc-surface-icon" style="background:#eaddff;color:#6750a4;">
                <i data-lucide="layers" style="width:20px;height:20px;"></i>
            </div>
            <div class="min-w-0 flex-grow-1">
                <h5 class="bsc-panel-title mb-0">Scorecard &amp; KPI targets</h5>
                <div class="bsc-body-sm">Structure comes from BSC Settings — open a KPI to set targets and department accountability</div>
            </div>
        </div>

        <?php if ($groupedObjectives === []): ?>
            <div class="empty-state-box py-5">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width:80px;height:80px;">
                    <i data-lucide="layers" style="width:36px;height:36px;color:#ced4da;"></i>
                </div>
                <h4 class="fw-bold mb-2">No perspectives configured yet</h4>
                <p class="text-muted mb-4">Define perspectives, objectives and KPIs in BSC Settings first.</p>
                <div class="d-flex justify-content-center">
                    <a href="<?= esc($settingsLink) ?>" class="bsc-outlined-btn">
                        <i data-lucide="sliders-horizontal" style="width:15px;height:15px;"></i> Open BSC Settings
                    </a>
                </div>
            </div>
        <?php else: ?>

        <!-- toolbar -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <div class="bsc-search" style="flex:1 1 260px; max-width:440px;">
                <i data-lucide="search" style="width:17px;height:17px;"></i>
                <input type="search" id="bsc-search" placeholder="Search perspectives, objectives or KPIs…">
            </div>
            <div class="view-toggle ms-auto" role="group" aria-label="Scorecard view">
                <button type="button" data-view="tree" class="active">
                    <i data-lucide="git-branch" style="width:15px;height:15px;"></i> Tree
                </button>
                <button type="button" data-view="table">
                    <i data-lucide="table" style="width:15px;height:15px;"></i> Table
                </button>
            </div>
            <button type="button" class="bsc-outlined-btn" id="btnToggleAll">
                <i data-lucide="chevrons-down-up" style="width:15px;height:15px;"></i>
                <span id="btnToggleAllText">Expand all</span>
            </button>
        </div>

        <?php if ($periods === []): ?>
            <div class="ref-strip">
                <span class="bsc-chip warn">
                    <i data-lucide="calendar-x" style="width:13px;height:13px;"></i>
                    No scoring periods configured —
                    <a href="<?= esc($settingsLink) ?>" style="color:inherit;text-decoration:underline;">define periods in BSC Settings</a>
                </span>
            </div>
        <?php endif; ?>

        <!-- weights (read-only from settings) -->
        <div class="ref-strip">
            <span class="bsc-label me-1">Weights</span>
            <?php foreach ($groupedObjectives as $group): ?>
                <?php
                $perspective = $group['perspective'];
                $pColor      = (string) ($perspective->color ?: '#4f46e5');
                ?>
                <span class="weight-pill" title="<?= esc($perspective->name) ?> weight (from settings)">
                    <span class="wp-dot" style="background:<?= esc($pColor) ?>"></span>
                    <span class="wp-name"><?= esc($perspective->name) ?></span>
                    <span class="wp-val"><?= number_format((float) $perspective->weight, 1) ?>%</span>
                    <span class="wp-bar"><span style="width:<?= min(100, (float) $perspective->weight) ?>%;background:<?= esc($pColor) ?>"></span></span>
                </span>
            <?php endforeach; ?>
            <span class="bsc-chip <?= $twOk ? 'ok' : 'warn' ?> ms-auto">Total <strong><?= number_format($totalWeight, 1) ?>%</strong></span>
        </div>

        <!-- ════ TREE VIEW — Bsc settings accordion markup (structure read-only) ════ -->
        <div id="treeView">
            <div class="accordion persp-accordion" id="perspectivesAccordion">
                <?php $firstP = true; ?>
                <?php foreach ($groupedObjectives as $pid => $group): ?>
                    <?php
                    $perspective = $group['perspective'];
                    $pColor      = (string) ($perspective->color ?: '#4f46e5');
                    $pIcon       = (string) ($perspective->icon ?: 'layers');
                    $objectives  = $group['objectives'];
                    ?>
                    <div class="accordion-item perspective-item" data-id="<?= (int) $pid ?>">
                        <h2 class="accordion-header d-flex align-items-stretch m-0">
                            <button class="accordion-button <?= $firstP ? '' : 'collapsed' ?> flex-grow-1 shadow-none border-0" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#persp-collapse-<?= (int) $pid ?>">
                                <div class="rounded-3 d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width:42px;height:42px;background:<?= esc($pColor) ?>15;color:<?= esc($pColor) ?>;">
                                    <i data-lucide="<?= esc($pIcon) ?>" style="width:20px;height:20px;"></i>
                                </div>
                                <div class="d-flex flex-column flex-grow-1 min-w-0 me-3">
                                    <span class="fw-bold fs-5 text-truncate"><?= esc($perspective->name) ?></span>
                                    <span class="badge bg-light text-secondary border rounded-pill mt-1 align-self-start" style="font-size: 11px;"><?= esc($perspective->code) ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-4 flex-shrink-0 me-3">
                                    <div class="d-none d-lg-flex align-items-center gap-2" style="width: 120px;">
                                        <div class="mini-progress flex-grow-1">
                                            <div class="bar" style="width: <?= min(100, (float) $perspective->weight) ?>%; background:<?= esc($pColor) ?>;"></div>
                                        </div>
                                        <span class="fw-bold small" style="color:<?= esc($pColor) ?>; width: 45px;">
                                            <?= number_format((float) $perspective->weight, 1) ?>%
                                        </span>
                                    </div>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold">
                                        <?= count($objectives) ?> <?= lang('Bsc.tabObjectives') ?>
                                    </span>
                                </div>
                            </button>
                        </h2>
                        <div id="persp-collapse-<?= (int) $pid ?>" class="accordion-collapse collapse <?= $firstP ? 'show' : '' ?>">
                            <div class="accordion-body">
                                <?php if ($objectives === []): ?>
                                    <div class="empty-state-box py-4">
                                        <i data-lucide="target" style="width:28px;height:28px;color:#ced4da;"></i>
                                        <h6 class="fw-bold mt-2"><?= lang('Bsc.noObjectives') ?></h6>
                                        <p class="text-muted small mb-0">
                                            <?= lang('Bsc.addStrategicObjectives') ?> —
                                            <a href="<?= esc($settingsLink) ?>">BSC Settings</a>
                                        </p>
                                    </div>
                                <?php else: ?>
                                    <div class="accordion obj-accordion" id="obj-acc-<?= (int) $pid ?>">
                                        <?php foreach ($objectives as $objective): ?>
                                            <?php
                                            $objectiveData = $objective['data'];
                                            $kpis          = $objective['kpis'];
                                            $kpiWeight     = 0.0;
                                            foreach ($kpis as $kpi) {
                                                $kpiWeight += (float) $kpi->weight;
                                            }
                                            $kpiWeightOk = $kpis !== [] && abs($kpiWeight - 100) < 0.05;
                                            ?>
                                            <div class="accordion-item objective-item" data-id="<?= (int) $objectiveData->id ?>">
                                                <h2 class="accordion-header d-flex align-items-stretch m-0">
                                                    <button class="accordion-button collapsed flex-grow-1 shadow-none border-0" type="button"
                                                            data-bs-toggle="collapse" data-bs-target="#obj-collapse-<?= (int) $objectiveData->id ?>">
                                                        <i data-lucide="target" class="me-3 text-muted flex-shrink-0" style="width:18px;height:18px;"></i>
                                                        <div class="d-flex align-items-center flex-grow-1 min-w-0 me-3">
                                                            <span class="fw-semibold text-truncate"><?= esc($objectiveData->name) ?></span>
                                                            <?php if ((string) $objectiveData->code !== ''): ?>
                                                                <span class="badge bg-light text-secondary border rounded-pill ms-2 flex-shrink-0" style="font-size: 11px;"><?= esc($objectiveData->code) ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                                            <div class="d-none d-md-flex align-items-center gap-2" style="width: 100px;">
                                                                <div class="mini-progress flex-grow-1">
                                                                    <div class="bar bg-secondary" style="width: <?= min(100, (float) $objectiveData->weight) ?>%;"></div>
                                                                </div>
                                                                <span class="fw-bold small text-muted" style="width: 40px;">
                                                                    <?= number_format((float) $objectiveData->weight, 1) ?>%
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </button>
                                                </h2>
                                                <div id="obj-collapse-<?= (int) $objectiveData->id ?>" class="accordion-collapse collapse">
                                                    <div class="accordion-body">
                                                        <div class="mb-3">
                                                            <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;"><?= lang('Bsc.description') ?></small>
                                                            <p class="text-muted small mb-0"><?= esc($objectiveData->description ?: lang('Bsc.noDescription')) ?></p>
                                                        </div>

                                                        <?php if ($kpis === []): ?>
                                                            <div class="empty-state-box py-3">
                                                                <i data-lucide="trending-up" style="width:24px;height:24px;color:#ced4da;"></i>
                                                                <p class="text-muted small mt-2 mb-0"><?= lang('Bsc.noKpis') ?> — <a href="<?= esc($settingsLink) ?>">BSC Settings</a></p>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="accordion kpi-accordion" id="kpi-acc-<?= (int) $objectiveData->id ?>">
                                                                <?php foreach ($kpis as $kpi): ?>
                                                                    <?php $kId = (int) $kpi->id; ?>
                                                                    <div class="accordion-item kpi-item" data-id="<?= $kId ?>">
                                                                        <h2 class="accordion-header d-flex align-items-stretch m-0">
                                                                            <button class="accordion-button collapsed flex-grow-1 shadow-none border-0" type="button"
                                                                                    data-bs-toggle="collapse" data-bs-target="#kpi-collapse-<?= $kId ?>">
                                                                                <i data-lucide="activity" class="me-3 text-muted flex-shrink-0" style="width:16px;height:16px;"></i>
                                                                                <div class="d-flex align-items-center flex-grow-1 min-w-0 me-3">
                                                                                    <span class="fw-semibold text-truncate"><?= esc($kpi->name) ?></span>
                                                                                    <?php if ((string) $kpi->code !== ''): ?>
                                                                                        <span class="badge bg-light text-secondary border rounded-pill ms-2 flex-shrink-0" style="font-size: 10px;"><?= esc($kpi->code) ?></span>
                                                                                    <?php endif; ?>
                                                                                </div>
                                                                                <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                                                                    <?php if ($kpi->polarity === 'higher_better'): ?>
                                                                                        <span class="badge bg-success-subtle text-success-emphasis rounded-pill d-none d-sm-inline" style="font-size: 11px;">
                                                                                            <i data-lucide="trending-up" style="width:12px;height:12px;"></i> <?= lang('Bsc.higherBetter') ?>
                                                                                        </span>
                                                                                    <?php else: ?>
                                                                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill d-none d-sm-inline" style="font-size: 11px;">
                                                                                            <i data-lucide="trending-down" style="width:12px;height:12px;"></i> <?= lang('Bsc.lowerBetter') ?>
                                                                                        </span>
                                                                                    <?php endif; ?>
                                                                                    <span class="fw-bold small text-muted" style="width: 40px; text-align: right;">
                                                                                        <?= number_format((float) $kpi->weight, 1) ?>%
                                                                                    </span>
                                                                                </div>
                                                                            </button>
                                                                        </h2>
                                                                        <div id="kpi-collapse-<?= $kId ?>" class="accordion-collapse collapse">
                                                                            <div class="accordion-body">
                                                                                <div class="row g-4">
                                                                                    <div class="col-lg-4">
                                                                                        <div class="d-flex flex-wrap gap-2">
                                                                                            <span class="bsc-chip py-0" style="height:24px;"><?= esc($kpi->unit ?: '—') ?></span>
                                                                                            <span class="bsc-chip py-0" style="height:24px;"><?= number_format((float) $kpi->weight, 1) ?>% of objective</span>
                                                                                        </div>
                                                                                        <p class="text-muted small mt-3 mb-0"><?= esc($kpi->description ?: lang('Bsc.noDescription')) ?></p>
                                                                                    </div>

                                                                                    <div class="col-lg-8">
                                                                                        <?php if ($periods !== []): ?>
                                                                                            <div class="bsc-label mb-2">Quarterly targets (<?= esc($kpi->unit ?: 'value') ?>)</div>
                                                                                            <div class="kpi-quarter-grid">
                                                                                                <?php foreach ($periods as $period): ?>
                                                                                                    <div class="kpi-q-box">
                                                                                                        <div class="q-label">
                                                                                                            <span><?= esc($period['name']) ?></span>
                                                                                                            <span><?= esc($period['range']) ?></span>
                                                                                                        </div>
                                                                                                        <input type="number" step="0.01" name="kpis[<?= $kId ?>][targets][<?= (int) $period['id'] ?>]"
                                                                                                               value="<?= esc(old('kpis.' . $kId . '.targets.' . (int) $period['id'], '')) ?>"
                                                                                                               aria-label="<?= esc($period['name']) ?> target">
                                                                                                    </div>
                                                                                                <?php endforeach; ?>
                                                                                            </div>
                                                                                        <?php else: ?>
                                                                                            <div class="bsc-body-sm mb-3">No periods configured — targets disabled.</div>
                                                                                        <?php endif; ?>

                                                                                        <?php if ($departments !== []): ?>
                                                                                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 mb-1">
                                                                                                <span class="d-inline-flex align-items-center gap-2">
                                                                                                    <span class="bsc-label mb-0">Department allocation</span>
                                                                                                    <span class="bsc-chip py-0" style="height:22px;font-size:.6875rem;" id="dept-total-<?= $kId ?>">—</span>
                                                                                                </span>
                                                                                                <span class="d-inline-flex align-items-center gap-1">
                                                                                                    <button type="button" class="mini-btn primary" data-dept-add="<?= $kId ?>" title="Add one allocation row">
                                                                                                        <i data-lucide="plus" style="width:12px;height:12px;"></i> Add
                                                                                                    </button>
                                                                                                    <button type="button" class="mini-btn" data-dept-all="<?= $kId ?>" title="Add every department with an even split">
                                                                                                        <i data-lucide="list-checks" style="width:12px;height:12px;"></i> Select all
                                                                                                    </button>
                                                                                                    <button type="button" class="mini-btn danger" data-dept-none="<?= $kId ?>" title="Remove every allocation row">
                                                                                                        <i data-lucide="trash-2" style="width:12px;height:12px;"></i> Remove all
                                                                                                    </button>
                                                                                                </span>
                                                                                            </div>
                                                                                            <div class="text-muted mb-2" style="font-size:.75rem;">
                                                                                                Each department carries its own share of this KPI — shares are independent and need not total 100%.
                                                                                            </div>
                                                                                            <div class="dept-rows" data-kpi="<?= $kId ?>">
                                                                                                <div class="dept-row" data-dept-row>
                                                                                                    <?= $deptSelectHtml($kId) ?>
                                                                                                    <div class="dept-weight-wrap">
                                                                                                        <input type="number" name="kpis[<?= $kId ?>][departments][][weight]" value="" min="0" max="100" step="0.5" placeholder="0" aria-label="Department weight">
                                                                                                        <span class="percent-mark">%</span>
                                                                                                    </div>
                                                                                                    <button type="button" class="bsc-icon-btn" data-dept-remove aria-label="Remove department"><i data-lucide="x" style="width:14px;height:14px;"></i></button>
                                                                                                </div>
                                                                                            </div>
                                                                                        <?php else: ?>
                                                                                            <div class="bsc-chip warn mt-3">No departments available for allocation</div>
                                                                                        <?php endif; ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            </div>

                                                            <div class="d-flex justify-content-end align-items-center gap-2 mt-3">
                                                                <span class="text-muted small">KPI weights</span>
                                                                <span class="badge <?= $kpiWeightOk ? 'bg-success-subtle text-success-emphasis' : 'bg-warning-subtle text-warning-emphasis' ?> rounded-pill px-3 py-2 fw-semibold">
                                                                    <?= number_format($kpiWeight, 1) ?>%
                                                                </span>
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
                    <?php $firstP = false; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ════ TABLE VIEW ════ -->
        <div id="tableView" class="d-none">
            <div class="bsc-table-wrap">
                <table class="bsc-table">
                    <thead>
                        <tr>
                            <th>KPI</th>
                            <th>Objective</th>
                            <th class="text-end">Weight</th>
                            <?php foreach ($periods as $period): ?>
                                <th><?= esc($period['name']) ?></th>
                            <?php endforeach; ?>
                            <th>Departments</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($groupedObjectives as $pid => $group): ?>
                            <?php
                            $perspective = $group['perspective'];
                            $pColor      = (string) ($perspective->color ?: '#4f46e5');
                            ?>
                            <tr class="group-row" data-group="<?= (int) $pid ?>" style="--pc:<?= esc($pColor) ?>">
                                <td colspan="<?= (int) $tableColspan ?>">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <i data-lucide="chevron-down" class="chevron-arrow" style="width:16px;height:16px;"></i>
                                        <span class="bsc-chip-dot" style="background:<?= esc($pColor) ?>"></span>
                                        <span class="fw-bold"><?= esc($perspective->name) ?></span>
                                        <span class="badge bg-light text-secondary border rounded-pill" style="font-size:10px;"><?= esc($perspective->code) ?></span>
                                        <span class="text-muted small ms-2"><?= count($group['objectives']) ?> <?= lang('Bsc.tabObjectives') ?></span>
                                        <span class="d-flex align-items-center gap-2 ms-auto">
                                            <span class="mini-progress" style="width:70px;"><span class="bar" style="width:<?= min(100, (float) $perspective->weight) ?>%;background:<?= esc($pColor) ?>"></span></span>
                                            <span class="fw-bold small" style="color:<?= esc($pColor) ?>;width:40px;text-align:right;"><?= number_format((float) $perspective->weight, 1) ?>%</span>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            <?php foreach ($group['objectives'] as $objective): ?>
                                <?php foreach ($objective['kpis'] as $kpi): ?>
                                    <?php $kId = (int) $kpi->id; ?>
                                    <tr class="kpi-row" data-group="<?= (int) $pid ?>" data-kpi="<?= $kId ?>">
                                        <td>
                                            <div class="min-w-0" style="max-width:220px;">
                                                <div class="fw-semibold small text-truncate"><?= esc($kpi->name) ?></div>
                                                <div class="text-muted text-truncate" style="font-size:.75rem;"><?= esc($kpi->code) ?> · <?= esc($kpi->unit ?: '—') ?> · <?= $kpi->polarity === 'higher_better' ? '↑' : '↓' ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="bsc-td-obj">
                                                <span class="o-ic"><i data-lucide="target" style="width:13px;height:13px;"></i></span>
                                                <span class="min-w-0">
                                                    <span class="d-block small fw-medium text-truncate"><?= esc($objective['data']->name) ?></span>
                                                    <?php if ((string) $objective['data']->code !== ''): ?>
                                                        <span class="d-block text-muted" style="font-size:.6875rem;"><?= esc($objective['data']->code) ?></span>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-end"><span class="fw-bold small text-muted"><?= number_format((float) $kpi->weight, 1) ?>%</span></td>
                                        <?php foreach ($periods as $index => $period): ?>
                                            <td>
                                                <span class="q-wrap">
                                                    <input type="number" class="cell-input" step="0.01"
                                                           name="kpis[<?= $kId ?>][targets][<?= (int) $period['id'] ?>]"
                                                           value="<?= esc(old('kpis.' . $kId . '.targets.' . (int) $period['id'], '')) ?>"
                                                           aria-label="<?= esc($period['name']) ?> target">
                                                    <?php if ($index === 0): ?><span class="u"><?= esc($kpi->unit) ?></span><?php endif; ?>
                                                </span>
                                            </td>
                                        <?php endforeach; ?>
                                        <td>
                                            <div class="bsc-td-depts" data-dept-cell="<?= $kId ?>">
                                                <span class="td-none">To assign</span>
                                                <button type="button" class="cell-edit" data-edit-in-tree="<?= $kId ?>" title="Assign departments in tree view"><?= $pencilSvg ?></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="bsc-body-sm mt-2">Targets are editable inline · department chips update live from the tree view allocations</div>
        </div>
        <?php endif; ?>
    </div>

    <!-- ═══════════════ STICKY ACTION BAR — live total of entered allocations ═══════════════ -->
    <div class="bsc-bottom-bar">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="bsc-chip">
                <span class="bsc-chip-dot" style="background:var(--md-primary);"></span>
                Allocation total&nbsp;<strong id="allocTotal">Σ 0%</strong>
            </span>
            <span class="bsc-body-sm">
                <strong id="allocCount">0</strong> department rows · structure is shared with all scorecards — only targets and allocations are stored here
            </span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= esc($backUrl ?? $adminLink) ?>" class="bsc-text-btn">Cancel</a>
            <button type="submit" name="action" value="<?= esc($statusDraft) ?>" class="bsc-outlined-btn">Save as draft</button>
            <button type="submit" name="action" value="publish" class="bsc-filled-btn">
                <i data-lucide="check" style="width:17px;height:17px;"></i> Create scorecard
            </button>
        </div>
    </div>
</form>

</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
(function () {
    'use strict';

    var DEPTS = <?= $deptJson ?>;
    var PENCIL_SVG = '<?= addslashes($pencilSvg) ?>';

    function byId(id) { return document.getElementById(id); }
    function qsa(s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); }
    function esc(t) { var d = document.createElement('div'); d.textContent = String(t == null ? '' : t); return d.innerHTML; }
    function attrEsc(t) { return esc(t).replace(/"/g, '&quot;'); }
    function fmt1(n) { n = Math.round((parseFloat(n) || 0) * 10) / 10; return n % 1 ? n.toFixed(1) : String(Math.round(n)); }

    function deptName(id) {
        for (var i = 0; i < DEPTS.length; i++) {
            if (String(DEPTS[i].id) === String(id)) { return DEPTS[i].name; }
        }
        return '?';
    }

    /* ---------- Tom Select (dropdown at body level; no native required) ---------- */
    function initTom(sel) {
        if (!window.TomSelect || !sel || sel.tomSelect) return;
        try {
            new TomSelect(sel, { maxOptions: null, allowEmptyOption: true, dropdownParent: 'body' });
        } catch (e) {}
        sel.addEventListener('change', function () {
            var wrap = sel.closest('.dept-rows');
            if (wrap) { refreshDeptChip(wrap.dataset.kpi); }
        });
    }
    qsa('select.dept-select').forEach(initTom);

    /* ---------- Bootstrap collapse helpers ---------- */
    function showCollapse(el) {
        if (!el) return;
        if (window.bootstrap && window.bootstrap.Collapse) {
            window.bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).show();
        } else {
            el.classList.add('show');
        }
    }
    function hideCollapse(el) {
        if (!el) return;
        if (window.bootstrap && window.bootstrap.Collapse) {
            window.bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).hide();
        } else {
            el.classList.remove('show');
        }
    }

    /* ---------- safe reveal (no page jump) ---------- */
    function safeFocus(el) {
        if (!el) return;
        try { el.focus({ preventScroll: true }); } catch (e) { try { el.focus(); } catch (e2) {} }
    }
    function whenLaidOut(row, cb, tries) {
        tries = tries || 0;
        if (tries > 30 || !row || !row.isConnected) { cb(); return; }
        var rect = row.getBoundingClientRect();
        var animating = row.closest('.collapsing') !== null;
        if (rect.height > 0 && !animating) { cb(); return; }
        setTimeout(function () { whenLaidOut(row, cb, tries + 1); }, 60);
    }
    function focusRow(row) {
        var tsInput = row.querySelector('.ts-control input');
        if (tsInput) { safeFocus(tsInput); return; }
        safeFocus(row.querySelector('select.dept-select'));
    }
    function scrollRowIntoView(row) {
        var rect = row.getBoundingClientRect();
        var vh = window.innerHeight || document.documentElement.clientHeight;
        if (rect.top < 60 || rect.bottom > vh - 60) {
            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
    function revealRow(row) {
        if (!row) return;
        if (view !== 'tree') setView('tree');
        var kpi  = row.closest('.kpi-item');
        var obj  = row.closest('.objective-item');
        var pers = row.closest('.perspective-item');
        if (pers) showCollapse(byId('persp-collapse-' + pers.dataset.id));
        if (obj)  showCollapse(byId('obj-collapse-' + obj.dataset.id));
        if (kpi)  showCollapse(byId('kpi-collapse-' + kpi.dataset.id));
        whenLaidOut(row, function () {
            scrollRowIntoView(row);
            focusRow(row);
        });
    }

    /* ---------- description counter ---------- */
    var desc = byId('fDesc');
    if (desc) {
        var updCount = function () { byId('descCount').textContent = desc.value.length; };
        desc.addEventListener('input', updCount);
        updCount();
    }

    /* ---------- attachments ---------- */
    var zone = byId('attachZone'), input = byId('attachInput');
    if (zone && input) {
        zone.addEventListener('click', function () { input.click(); });
        zone.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); }
        });
        ['dragover', 'dragenter'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('dragover'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('dragover'); });
        });
        input.addEventListener('change', function () {
            Array.prototype.forEach.call(this.files || [], function (f) {
                var ext = (f.name.split('.').pop() || '').toLowerCase();
                var icon = 'file', bg = '#f0f4f9', fg = '#5f6368';
                if (ext === 'pdf') { icon = 'file-text'; bg = '#fee2e2'; fg = '#dc2626'; }
                else if (ext === 'xlsx' || ext === 'xls' || ext === 'csv') { icon = 'table'; bg = '#dcfce7'; fg = '#16a34a'; }
                else if (ext === 'docx' || ext === 'doc') { icon = 'file-text'; bg = '#d3e3fd'; fg = '#0b57d0'; }
                var size = f.size >= 1048576 ? (f.size / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(f.size / 1024)) + ' KB';
                var row = document.createElement('div');
                row.className = 'md-file-item';
                row.setAttribute('data-file', '');
                row.innerHTML =
                    '<div class="bsc-surface-icon" style="width:34px;height:34px;background:' + bg + ';color:' + fg + ';"><i data-lucide="' + icon + '" style="width:16px;height:16px;"></i></div>' +
                    '<div class="min-w-0 flex-grow-1"><div class="text-truncate bsc-body-md fw-medium">' + esc(f.name) + '</div><div class="bsc-body-sm">' + esc(size) + '</div></div>' +
                    '<button type="button" class="bsc-icon-btn" data-file-remove aria-label="Remove"><i data-lucide="x" style="width:16px;height:16px;"></i></button>';
                byId('attachList').appendChild(row);
                if (window.lucide) lucide.createIcons();
            });
            this.value = '';
        });
        byId('attachList').addEventListener('click', function (e) {
            var btn = e.target.closest('[data-file-remove]');
            if (btn) btn.closest('[data-file]').remove();
        });
    }

    /* ---------- strategic map (starts empty; upload replaces) ---------- */
    var mapInput = byId('mapInput');
    if (mapInput) {
        var emptyMapHtml =
            '<div class="md-upload-zone" style="height:100%;display:flex;flex-direction:column;justify-content:center;">' +
            '<div class="md-upload-icon"><i data-lucide="image-plus" style="width:20px;height:20px;"></i></div>' +
            '<div class="bsc-body-md fw-medium">Upload the strategic map</div>' +
            '<div class="bsc-body-sm mt-1">PNG, JPG or SVG</div></div>';

        byId('mapReplace').addEventListener('click', function (e) { e.stopPropagation(); mapInput.click(); });
        byId('mapZone').addEventListener('click', function (e) {
            if (!e.target.closest('.md-map-actions')) mapInput.click();
        });
        byId('mapRemove').addEventListener('click', function (e) {
            e.stopPropagation();
            mapInput.value = '';
            byId('mapPreview').innerHTML = emptyMapHtml;
            if (window.lucide) lucide.createIcons();
        });
        mapInput.addEventListener('change', function () {
            var f = this.files && this.files[0];
            if (!f) return;
            var r = new FileReader();
            r.onload = function () {
                byId('mapPreview').innerHTML = '<img src="' + r.result + '" alt="Strategic map" style="width:100%;height:100%;object-fit:cover;display:block;">';
            };
            r.readAsDataURL(f);
        });
    }

    /* ---------- view toggle (tree / table) ---------- */
    var view = 'tree';
    try { view = localStorage.getItem('bscNewView') || 'tree'; } catch (e) {}

    function setView(v) {
        view = v;
        byId('treeView').classList.toggle('d-none', v !== 'tree');
        byId('tableView').classList.toggle('d-none', v !== 'table');
        qsa('.view-toggle button').forEach(function (b) { b.classList.toggle('active', b.dataset.view === v); });
        qsa('#treeView .kpi-quarter-grid input').forEach(function (el) { el.disabled = (v !== 'tree'); });
        qsa('#tableView .cell-input').forEach(function (el) { el.disabled = (v !== 'table'); });
        try { localStorage.setItem('bscNewView', v); } catch (e) {}
    }
    qsa('.view-toggle button').forEach(function (b) {
        b.addEventListener('click', function () { setView(b.dataset.view); });
    });

    /* ---------- expand / collapse all (label set from the ACTION — no race) ---------- */
    function treeCollapses() { return qsa('#treeView .accordion-collapse'); }
    function allCollapsed() {
        if (view === 'tree') {
            return treeCollapses().every(function (c) { return !c.classList.contains('show'); });
        }
        return qsa('#tableView tr.group-row').every(function (g) { return g.classList.contains('closed'); });
    }
    byId('btnToggleAll').addEventListener('click', function () {
        var expand = allCollapsed();
        if (view === 'tree') {
            treeCollapses().forEach(function (c) { expand ? showCollapse(c) : hideCollapse(c); });
        } else {
            qsa('#tableView tr.group-row').forEach(function (g) { toggleGroup(g, expand); });
        }
        byId('btnToggleAllText').textContent = expand ? 'Collapse all' : 'Expand all';
    });

    /* ---------- table groups ---------- */
    function toggleGroup(groupRow, force) {
        var open = (typeof force === 'boolean') ? force : groupRow.classList.contains('closed');
        groupRow.classList.toggle('closed', !open);
        qsa('#tableView tr.kpi-row[data-group="' + groupRow.dataset.group + '"]').forEach(function (r) {
            r.style.display = open ? '' : 'none';
        });
    }
    qsa('#tableView tr.group-row').forEach(function (g) {
        g.addEventListener('click', function (e) {
            if (e.target.closest('.dropdown, button')) return;
            toggleGroup(g);
        });
    });

    /* ---------- search (both views) ---------- */
    byId('bsc-search').addEventListener('input', function () {
        var q = this.value.trim().toLowerCase();
        qsa('#treeView .perspective-item').forEach(function (p) {
            p.style.display = (!q || p.textContent.toLowerCase().indexOf(q) !== -1) ? '' : 'none';
        });
        qsa('#tableView tr.kpi-row').forEach(function (r) {
            r.style.display = (!q || r.textContent.toLowerCase().indexOf(q) !== -1) ? '' : 'none';
        });
        qsa('#tableView tr.group-row').forEach(function (g) {
            var any = qsa('#tableView tr.kpi-row[data-group="' + g.dataset.group + '"]')
                .some(function (k) { return k.style.display !== 'none'; });
            g.style.display = (!q || any) ? '' : 'none';
        });
    });

    /* ---------- target twins: keep tree and table inputs in sync ----------
       Only TARGET inputs are duplicated between views and their names are
       unique (kpis[id][targets][periodId]). Department rows share the name
       kpis[id][departments][][weight] on purpose (the [] makes PHP receive
       an array) — syncing those by name would overwrite sibling rows. */
    document.addEventListener('input', function (e) {
        var el = e.target;
        if (!el || !el.name || el.name.indexOf('[targets]') === -1) return;
        qsa('[name="' + el.name + '"]').forEach(function (other) {
            if (other !== el && !other.disabled) other.value = el.value;
        });
    });

    /* ================================================================
       Department allocation — independent shares per department.
       · Per-KPI chip shows that KPI's running Σ (informational).
       · Bottom bar shows the LIVE TOTAL of every entered share.
       · Table cell shows at most 2 chips + "+N" on a single line.
       ================================================================ */
    function refreshAllocationTotal() {
        var inputs = qsa('.dept-rows [data-dept-row] .dept-weight-wrap input');
        var total = 0;
        inputs.forEach(function (i) { total += parseFloat(i.value) || 0; });
        var t = byId('allocTotal');
        if (t) { t.textContent = 'Σ ' + fmt1(total) + '%'; }
        var c = byId('allocCount');
        if (c) { c.textContent = String(inputs.length); }
    }

    function refreshDeptChip(kpiId) {
        var rows = qsa('.dept-rows[data-kpi="' + kpiId + '"] [data-dept-row]');
        var total = 0;
        rows.forEach(function (r) {
            total += parseFloat(r.querySelector('.dept-weight-wrap input').value) || 0;
        });
        var chip = byId('dept-total-' + kpiId);
        if (chip) {
            chip.textContent = rows.length ? 'Σ ' + fmt1(total) + '%' : '—';
        }
        syncDeptCell(kpiId);
        refreshAllocationTotal();
    }

    function syncDeptCell(kpiId) {
        var cell = document.querySelector('[data-dept-cell="' + kpiId + '"]');
        if (!cell) return;

        var entries = [];
        qsa('.dept-rows[data-kpi="' + kpiId + '"] [data-dept-row]').forEach(function (r) {
            var sel = r.querySelector('select.dept-select');
            var val = sel && sel.tomSelect ? String(sel.tomSelect.getValue() || '') : (sel ? String(sel.value || '') : '');
            if (!val) return;
            entries.push({ name: deptName(val), w: r.querySelector('.dept-weight-wrap input').value });
        });

        if (entries.length === 0) {
            cell.innerHTML = '<span class="td-none">None</span>' +
                '<button type="button" class="cell-edit" data-edit-in-tree="' + kpiId + '" title="Assign departments in tree view">' + PENCIL_SVG + '</button>';
            return;
        }

        var max = 2;
        var html = '';
        entries.slice(0, max).forEach(function (e) {
            html += '<span class="dept-chip" title="' + attrEsc(e.name) + ' ' + attrEsc(fmt1(e.w)) + '%">' +
                    esc(e.name) + ' <strong>' + esc(fmt1(e.w)) + '%</strong></span>';
        });
        if (entries.length > max) {
            html += '<span class="dept-chip more" title="' + (entries.length - max) + ' more departments">' +
                    '+' + (entries.length - max) + '</span>';
        }
        html += '<button type="button" class="cell-edit" data-edit-in-tree="' + kpiId + '" title="Assign departments in tree view">' + PENCIL_SVG + '</button>';
        cell.innerHTML = html;
    }

    function deptOptionsHtml() {
        return DEPTS.map(function (d) {
            return '<option value="' + d.id + '">' + esc(d.name) + '</option>';
        }).join('');
    }

    function appendDeptRow(kpiId, deptId, weight) {
        var wrap = document.querySelector('.dept-rows[data-kpi="' + kpiId + '"]');
        if (!wrap) return null;
        var row = document.createElement('div');
        row.className = 'dept-row';
        row.setAttribute('data-dept-row', '');
        row.innerHTML =
            '<select class="dept-select" name="kpis[' + kpiId + '][departments][][department_id]">' +
                '<option value="">Select department…</option>' + deptOptionsHtml() +
            '</select>' +
            '<div class="dept-weight-wrap">' +
                '<input type="number" name="kpis[' + kpiId + '][departments][][weight]" value="' + (weight == null ? '' : weight) + '" min="0" max="100" step="0.5" placeholder="0" aria-label="Department weight">' +
                '<span class="percent-mark">%</span>' +
            '</div>' +
            '<button type="button" class="bsc-icon-btn" data-dept-remove aria-label="Remove department"><i data-lucide="x" style="width:14px;height:14px;"></i></button>';
        wrap.appendChild(row);
        var sel = row.querySelector('select');
        if (deptId) { sel.value = String(deptId); }
        initTom(sel);
        if (window.lucide) lucide.createIcons();
        return row;
    }

    document.addEventListener('input', function (e) {
        var wrap = e.target.closest('.dept-rows');
        if (wrap) refreshDeptChip(wrap.dataset.kpi);
    });

    document.addEventListener('click', function (e) {
        /* Add — one blank row */
        var addBtn = e.target.closest('[data-dept-add]');
        if (addBtn) {
            appendDeptRow(addBtn.dataset.deptAdd, null, null);
            refreshDeptChip(addBtn.dataset.deptAdd);
            return;
        }

        /* Select all — every department gets a row with an even split */
        var allBtn = e.target.closest('[data-dept-all]');
        if (allBtn) {
            var kpiId = allBtn.dataset.deptAll;
            var wrap = document.querySelector('.dept-rows[data-kpi="' + kpiId + '"]');
            if (!wrap) return;

            var existing = {};
            qsa('[data-dept-row]', wrap).forEach(function (r) {
                var sel = r.querySelector('select.dept-select');
                var v = sel && sel.tomSelect ? String(sel.tomSelect.getValue() || '') : (sel ? String(sel.value || '') : '');
                if (v) { existing[v] = true; }
            });

            var missing = DEPTS.filter(function (d) { return !existing[d.id]; });
            var count = qsa('[data-dept-row]', wrap).length + missing.length;
            var each = count > 0 ? Math.round(100 / count * 10) / 10 : 0;

            qsa('[data-dept-row]', wrap).forEach(function (r) {
                r.querySelector('.dept-weight-wrap input').value = each;
            });
            missing.forEach(function (d) {
                appendDeptRow(kpiId, d.id, each);
            });
            refreshDeptChip(kpiId);
            return;
        }

        /* Remove all — clear every allocation row */
        var noneBtn = e.target.closest('[data-dept-none]');
        if (noneBtn) {
            var wrap2 = document.querySelector('.dept-rows[data-kpi="' + noneBtn.dataset.deptNone + '"]');
            if (wrap2) {
                qsa('[data-dept-row]', wrap2).forEach(function (r) { r.remove(); });
                refreshDeptChip(noneBtn.dataset.deptNone);
            }
            return;
        }

        /* Remove one row */
        var remBtn = e.target.closest('[data-dept-remove]');
        if (remBtn) {
            var wrap3 = remBtn.closest('.dept-rows');
            remBtn.closest('[data-dept-row]').remove();
            if (wrap3) refreshDeptChip(wrap3.dataset.kpi);
            return;
        }

        /* Pencil in table view → reveal that KPI's allocation in tree view */
        var editBtn = e.target.closest('[data-edit-in-tree]');
        if (editBtn) {
            var kpiId2 = editBtn.dataset.editInTree;
            setView('tree');
            var card = document.querySelector('.kpi-item[data-id="' + kpiId2 + '"]');
            if (card) {
                revealRow(card.querySelector('[data-dept-row]') || card.querySelector('.dept-rows') || card);
            }
        }
    });

    qsa('.dept-rows').forEach(function (w) { refreshDeptChip(w.dataset.kpi); });

    /* ---------- submit validation ----------
       Title → red field + focus only (no message).
       Allocation rows with an empty department → red lines + safe reveal.
       Department share totals are NOT validated (independent shares).
       Drafts pass through untouched; server re-validates (§16). */
    var lastAction = 'publish';
    qsa('#bscCreateForm button[type="submit"]').forEach(function (b) {
        b.addEventListener('click', function () { lastAction = b.value || 'publish'; });
    });

    function clearInvalid() {
        qsa('.dept-row.is-invalid, .md-field.is-invalid').forEach(function (el) {
            el.classList.remove('is-invalid');
        });
    }

    var titleField = byId('fTitle');
    if (titleField) {
        titleField.addEventListener('input', function () {
            byId('fTitleField').classList.remove('is-invalid');
        });
    }

    var form = byId('bscCreateForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            var action = (e.submitter && e.submitter.value) || lastAction;
            lastAction = 'publish';

            clearInvalid();

            if (!titleField || titleField.value.trim() === '') {
                e.preventDefault();
                byId('fTitleField').classList.add('is-invalid');
                if (titleField) safeFocus(titleField);
                return;
            }

            if (action === 'draft') {
                return; // drafts may be incomplete
            }

            var invalidRows = [];
            qsa('.dept-rows[data-kpi]').forEach(function (wrap) {
                qsa('[data-dept-row]', wrap).forEach(function (row) {
                    var sel = row.querySelector('select.dept-select');
                    if (!sel) return;
                    var value = sel.tomSelect
                        ? String(sel.tomSelect.getValue() || '')
                        : String(sel.value || '');
                    row.classList.toggle('is-invalid', value === '');
                    if (value === '') invalidRows.push(row);
                });
            });

            if (invalidRows.length === 0) {
                return; // valid — submit normally
            }

            e.preventDefault();
            revealRow(invalidRows[0]); // red lines are the feedback — no message
        });
    }

    setView(view === 'table' ? 'table' : 'tree');
    if (window.lucide) lucide.createIcons();
})();
</script>

<?php $this->endSection() ?>