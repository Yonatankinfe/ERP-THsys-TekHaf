<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/setting/assets/css/list.css') ?>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/new.css') ?>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/cascade.css') ?>
</style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>

<?php
 $scorecard              = $scorecard ?? [];
 $deptVersion            = $deptVersion ?? [];
 $empVersion             = $empVersion ?? [];
 $empVersions            = $empVersions ?? [];
 $department             = $department ?? [];
 $periods                = $periods ?? [];
 $employees              = $employees ?? [];
 $measurements           = $measurements ?? [];
 $totalMeasurements      = (int) ($totalMeasurements ?? count($measurements));
 $totalAssignedEmployees = (int) ($totalAssignedEmployees ?? 0);
 $hashId                 = (string) ($scorecard['hashId'] ?? '');

 $isPublished = ((string) ($empVersion['status'] ?? 'draft')) === 'published';
 $empLabel    = (string) ($empVersion['label'] ?? 'v1.0');
 $activeHash  = (string) ($empVersion['hashId'] ?? '');
 $backUrl     = $backUrl ?? site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId);

 $fmt = static function ($n): string {
    $n = (float) $n;
    return $n == floor($n) ? number_format($n) : rtrim(rtrim(number_format($n, 2), '0'), '.');
};
 $tint = static fn (string $c): string => preg_match('/^#[0-9a-fA-F]{6}$/', $c) === 1 ? $c . '15' : 'rgba(37, 99, 235, .09)';

 $tw = 0.0;
foreach ($measurements as $m) { foreach ($m['assignments'] as $a) { $tw += (float) ($a['weight'] ?? 0); } }

 $levelCls = static fn (string $l): string => match ($l) { 'Program' => 'program', 'Activity' => 'activity', 'Week Task' => 'week', default => 'month' };
 $statCls  = static fn (string $s): string => match ($s) { 'Completed' => 'info', 'Behind' => 'warn', 'At Risk' => 'err', default => 'ok' };

/* one WBS row (editable) */
 $renderWbs = static function (int $rid, array $a, int $mId) use ($fmt, $periods, $employees): string {
    $empId  = (int) $a['employeeId'];
    $level  = (string) ($a['level'] ?? 'Month Task');
    $status = (string) ($a['status'] ?? 'On Track');
    $var    = (float) ($a['variancePct'] ?? ((float) ($a['actualPct'] ?? 0) - (float) ($a['targetPct'] ?? 100)));
    $n = 'assignments[' . $rid . ']';

    $h  = '<div class="cas-wbs" data-row data-emp="' . $empId . '" data-status="' . esc($status) . '" data-level="' . esc($level) . '">';
    $h .= '<input type="hidden" name="' . $n . '[id]" value="' . (int) $a['id'] . '">';
    $h .= '<input type="hidden" name="' . $n . '[department_kpi_id]" value="' . $mId . '">';
    $h .= '<input type="hidden" name="' . $n . '[variance_pct]" class="js-variance" value="' . esc($fmt($var)) . '">';

    $h .= '<div class="cas-wbs-top">';
    $h .= '<div class="md-field"><label>WBS code *</label>'
        . '<input type="text" name="' . $n . '[wbs_code]" value="' . esc($a['wbsCode']) . '" placeholder="1.1" required style="font-family:ui-monospace,Menlo,monospace;font-weight:700;"></div>';
    $h .= '<div class="md-field"><label>Level *</label><select name="' . $n . '[level]" class="js-level" required>';
    foreach (['Program', 'Activity', 'Month Task', 'Week Task'] as $lv) {
        $h .= '<option value="' . $lv . '"' . ($level === $lv ? ' selected' : '') . '>' . $lv . '</option>';
    }
    $h .= '</select></div>';
    $h .= '<div class="md-field"><label>Task / sub-task description *</label>'
        . '<input type="text" name="' . $n . '[task_description]" value="' . esc($a['taskDescription']) . '" placeholder="Describe the deliverable, activity or task…" required></div>';
    $h .= '<div class="md-field"><label>Status</label><select name="' . $n . '[status]" class="js-status">';
    foreach (['On Track', 'Completed', 'Behind', 'At Risk'] as $st) {
        $h .= '<option value="' . $st . '"' . ($status === $st ? ' selected' : '') . '>' . $st . '</option>';
    }
    $h .= '</select></div><div></div></div>';

    $h .= '<div class="cas-wbs-mid">';
    $h .= '<div class="md-field"><label>Owner / employee *</label><select name="' . $n . '[employee_id]" class="js-emp" required><option value="">— Select employee —</option>';
    foreach ($employees as $emp) {
        $h .= '<option value="' . (int) $emp['id'] . '"' . ($empId === (int) $emp['id'] ? ' selected' : '') . '>'
            . esc($emp['name']) . ($emp['code'] !== '' ? ' (' . esc($emp['code']) . ')' : '') . '</option>';
    }
    $h .= '</select></div>';
    $h .= '<div class="md-field"><label>Role</label><input type="text" name="' . $n . '[role]" value="' . esc($a['role']) . '" placeholder="e.g. Lead, Officer"></div>';
    $h .= '<div class="md-field"><label>System / module</label><input type="text" name="' . $n . '[system_module]" value="' . esc($a['systemModule'] ?: 'TEKHAF') . '"></div>';
    $h .= '<div class="md-field"><label>Month</label><select name="' . $n . '[month]">';
    for ($mn = 1; $mn <= 12; $mn++) { $mv = 'M' . $mn; $h .= '<option value="' . $mv . '"' . (($a['month'] ?? 'M1') === $mv ? ' selected' : '') . '>' . $mv . '</option>'; }
    $h .= '</select></div>';
    $h .= '<div class="md-field"><label>Week</label><select name="' . $n . '[week]">';
    for ($wn = 1; $wn <= 5; $wn++) { $wv = 'W' . $wn; $h .= '<option value="' . $wv . '"' . (($a['week'] ?? 'W1') === $wv ? ' selected' : '') . '>' . $wv . '</option>'; }
    $h .= '</select></div>';
    $h .= '<div class="md-field"><label>Working days</label><input type="number" name="' . $n . '[working_days]" min="0" max="365" value="' . (int) ($a['workingDays'] ?? 0) . '"></div>';
    $h .= '</div>';

    $h .= '<div class="cas-wbs-strip">';
    $h .= '<div class="cas-metric-cell"><label>Weight %</label><input type="number" step="0.01" min="0" max="100" class="js-weight" name="' . $n . '[weight]" value="' . esc($fmt($a['weight'])) . '"></div>';
    $h .= '<div class="cas-metric-cell"><label>Baseline %</label><input type="number" step="0.01" min="0" max="100" name="' . $n . '[baseline_pct]" value="' . esc($fmt($a['baselinePct'] ?? 0)) . '"></div>';
    $h .= '<div class="cas-metric-cell"><label>Target %</label><input type="number" step="0.01" min="0" max="1000" class="js-target" name="' . $n . '[target_pct]" value="' . esc($fmt($a['targetPct'] ?? 100)) . '"></div>';
    $h .= '<div class="cas-metric-cell"><label>Actual %</label><input type="number" step="0.01" min="0" max="1000" class="js-actual" name="' . $n . '[actual_pct]" value="' . esc($fmt($a['actualPct'] ?? 0)) . '"></div>';
    $h .= '<div class="cas-metric-cell"><label>Progress %</label><input type="number" step="0.01" min="0" max="100" name="' . $n . '[progress_pct]" value="' . esc($fmt($a['progressPct'] ?? 0)) . '"></div>';
    $h .= '<div class="cas-metric-cell"><label>Variance</label><span class="cas-var ' . ($var >= 0 ? 'pos' : 'neg') . ' js-var-pill" style="width:100%;">' . ($var > 0 ? '+' : '') . esc($fmt($var)) . '%</span></div>';
    $h .= '<div class="cas-metric-cell"><button type="button" class="bsc-text-btn" style="height:34px;" data-bs-toggle="collapse" data-bs-target="#dw_' . $rid . '" aria-expanded="false"><i class="fas fa-ellipsis me-1"></i> More</button></div>';
    $h .= '</div>';

    $h .= '<div class="collapse cas-drawer" id="dw_' . $rid . '">';
    $h .= '<div class="md-field"><label>Source (minutes / ref)</label><input type="text" name="' . $n . '[source_minutes]" value="' . esc($a['sourceMinutes']) . '" placeholder="e.g. MOM 2026-03-12"></div>';
    $h .= '<div class="md-field"><label>Notes / reported baseline</label><input type="text" name="' . $n . '[reported_baseline_notes]" value="' . esc($a['reportedBaselineNotes']) . '" placeholder="Baseline context or note…"></div>';
    $h .= '<div class="md-field"><label>Quarterly commitments</label><div class="cas-qgrid-sm">';
    foreach ($periods as $p) {
        $pid = (int) $p['id'];
        $h .= '<div class="cas-q"><label>' . esc($p['name']) . '</label>'
            . '<input type="text" inputmode="decimal" name="' . $n . '[targets][' . $pid . ']" value="'
            . esc((string) (($a['targets'] ?? [])[$pid] ?? '')) . '" placeholder="—"></div>';
    }
    $h .= '</div></div></div>';

    $h .= '<button type="button" class="cas-row-remove" data-remove title="Remove task"><i class="fas fa-trash-can fa-12"></i></button>';
    $h .= '</div>';
    return $h;
};
?>

<div class="bsc-md cas-root" style="font-family:Inter,'Segoe UI',sans-serif;">

<!-- ═══════════ PAGE HEAD ═══════════ -->
<x-page-head>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div class="d-flex align-items-start gap-3 min-w-0">
            <a href="<?= esc($backUrl) ?>" class="bsc-icon-btn mt-1" aria-label="<?= esc(lang('Bsc.back')) ?>">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="min-w-0">
                <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= esc(site_url(ADMIN_AREA)) ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= esc(site_url(ADMIN_AREA . '/bsc/')) ?>"><?= esc(lang('Bsc.scorecards')) ?></a></li>
                    <li class="breadcrumb-item"><a href="<?= esc(site_url(ADMIN_AREA . '/bsc/show/' . $hashId)) ?>"><?= esc($scorecard['title'] ?? '') ?></a></li>
                    <li class="breadcrumb-item"><a href="<?= esc($backUrl) ?>"><?= esc(lang('Bsc.deptKpiTitle') ?? 'Department KPI') ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Assign employees</li>
                </ol></nav>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h2 class="bsc-page-title text-truncate mb-0"><?= esc(lang('Bsc.employeeAssignmentTitle') ?? 'Assign Employees') ?></h2>
                    <?php if ($isPublished): ?>
                        <span class="cas-badge ok"><i class="fas fa-lock"></i> <?= esc($empLabel) ?> · Published</span>
                    <?php else: ?>
                        <span class="cas-badge warn"><i class="fas fa-pencil"></i> <?= esc($empLabel) ?> · Draft</span>
                    <?php endif; ?>

                    <?php if (count($empVersions) > 1): ?>
                        <div class="dropdown d-inline-block">
                            <button class="bsc-text-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-code-branch me-1"></i> Revisions
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                <li><h6 class="dropdown-header small text-uppercase">Employee versions</h6></li>
                                <?php foreach ($empVersions as $v): ?>
                                    <li><a class="cas-ver-item <?= (string) $v['hashId'] === $activeHash ? 'active' : '' ?>"
                                           href="<?= esc(($versionSwitchBaseUrl ?? '#') . $v['hashId']) ?>">
                                        <span><?= esc($v['label']) ?>
                                            <small class="text-muted ms-1"><?= $v['status'] === 'published' ? 'Published' : 'Draft' ?></small></span>
                                        <small class="text-muted"><?= esc(substr((string) $v['createdAt'], 0, 10)) ?></small>
                                    </a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>

                <p class="bsc-body-sm mt-1 mb-1">Give every measurement an owner and break it into WBS tasks — program, activity, month or week level.</p>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="bsc-title-sm"><?= esc($scorecard['title'] ?? '') ?></span><span class="text-muted">·</span>
                    <span class="cas-badge info"><i class="fas fa-building"></i> <?= esc($department['name'] ?? '') ?></span>
                    <span class="text-muted">· FY <?= (int) ($scorecard['scopeYear'] ?? date('Y')) ?></span>
                    <span class="text-muted">· Dept KPI <?= esc($deptVersion['label'] ?? 'v1.0') ?></span>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <?php if ($isPublished): ?>
                <button type="button" class="bsc-outlined-btn" data-bs-toggle="modal" data-bs-target="#empVerModal">
                    <i class="fas fa-code-fork fa-14"></i> New revision
                </button>
            <?php else: ?>
                <button type="button" class="bsc-filled-btn" id="btnHeaderPublish">
                    <i class="fas fa-circle-check fa-14"></i> Publish &amp; lock
                </button>
            <?php endif; ?>
            <a href="<?= esc($backUrl) ?>" class="bsc-outlined-btn">
                <i class="fas fa-diagram-project fa-14"></i> Department KPI
            </a>
        </div>
    </div>
</x-page-head>

<!-- ═══════════ BANNER (published) ═══════════ -->
<?php if ($isPublished): ?>
    <div class="cas-banner is-info">
        <div class="cas-banner-ic" style="color:#041e49;"><i class="fas fa-shield-halved"></i></div>
        <div class="cas-banner-txt" style="color:#0b2a66;">
            <div class="cas-banner-title">Employee version <?= esc($empLabel) ?> is published &amp; locked</div>
            <div class="cas-banner-sub">You can still adjust tasks below — a new revision is forked <strong>only when actual changes are detected</strong>.</div>
        </div>
    </div>
<?php endif; ?>

<!-- ═══════════ STAT TILES ═══════════ -->
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <div class="bsc-metric h-100 d-flex align-items-center justify-content-between gap-3">
            <div class="min-w-0"><div class="bsc-label">Measurements</div>
                <div class="bsc-metric-value"><?= $totalMeasurements ?></div></div>
            <div class="bsc-metric-icon"><i class="fas fa-layer-group"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="bsc-metric h-100 d-flex align-items-center justify-content-between gap-3">
            <div class="min-w-0"><div class="bsc-label">Department staff</div>
                <div class="bsc-metric-value"><?= count($employees) ?></div></div>
            <div class="bsc-metric-icon"><i class="fas fa-users"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="bsc-metric h-100 d-flex align-items-center justify-content-between gap-3">
            <div class="min-w-0"><div class="bsc-label">WBS tasks</div>
                <div class="bsc-metric-value" id="statTasks"><?= $totalAssignedEmployees ?></div></div>
            <div class="bsc-metric-icon" style="background:var(--cas-ok-bg);color:#166534;"><i class="fas fa-diagram-project"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="bsc-metric h-100 d-flex align-items-center justify-content-between gap-3">
            <div class="min-w-0"><div class="bsc-label">Total staff weight</div>
                <div class="bsc-metric-value" id="statWeight"><?= esc($fmt($tw)) ?>%</div></div>
            <div class="bsc-metric-icon" style="background:var(--cas-warn-bg);color:#7a4100;"><i class="fas fa-scale-balanced"></i></div>
        </div>
    </div>
</div>

<!-- ═══════════ FORM ═══════════ -->
<form method="post" action="<?= esc($saveUrl ?? '#') ?>" id="eaForm">
<?= csrf_field() ?>
<input type="hidden" name="action" id="eaAction" value="<?= $isPublished ? 'revision' : 'draft' ?>">

<!-- toolbar -->
<div class="bsc-toolbar">
    <div class="bsc-search">
        <i class="fas fa-magnifying-glass"></i>
        <input type="search" id="eaSearch" placeholder="Search measurement, task, employee or WBS code…" aria-label="Search">
    </div>
    <select class="cas-select" id="eaFilterEmp" aria-label="Filter by employee">
        <option value="">All employees</option>
        <?php foreach ($employees as $emp): ?>
            <option value="<?= (int) $emp['id'] ?>"><?= esc($emp['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <select class="cas-select" id="eaFilterStatus" aria-label="Filter by status">
        <option value="">All statuses</option>
        <option>On Track</option><option>Completed</option><option>Behind</option><option>At Risk</option>
    </select>
    <select class="cas-select" id="eaFilterLevel" aria-label="Filter by level">
        <option value="">All levels</option>
        <option>Program</option><option>Activity</option><option>Month Task</option><option>Week Task</option>
    </select>
    <button type="button" class="bsc-text-btn" id="btnExpandAll">
        <i class="fas fa-arrows-up-down me-1"></i><span id="expandAllTxt">Expand details</span>
    </button>
</div>

<?php $rid = 0; ?>
<?php if ($measurements === []): ?>
    <div class="cas-empty">
        <div class="cas-empty-ic"><i class="fas fa-inbox"></i></div>
        <div class="cas-empty-title">No department measurements to assign yet</div>
        <p>Set your department KPIs first — then come back to give each measurement an owner.</p>
        <a href="<?= esc($backUrl) ?>" class="bsc-filled-btn"><i class="fas fa-diagram-project fa-14"></i> Set department KPIs</a>
    </div>
<?php endif; ?>

<?php foreach ($measurements as $m): ?>
    <?php
    $mId   = (int) $m['id'];
    $color = (string) ($m['perspectiveColor'] ?: '#2563eb');
    ?>
    <div class="bsc-surface mb-3" data-card data-measure="<?= $mId ?>">
        <div class="bsc-surface-head">
            <div class="bsc-surface-icon" style="background:<?= esc($tint($color)) ?>;color:<?= esc($color) ?>;">
                <i class="fas fa-gauge fa-20"></i>
            </div>
            <div class="min-w-0 flex-grow-1">
                <div class="cas-trail">
                    <span class="cas-chip-dot" style="background:<?= esc($color) ?>"></span>
                    <span><?= esc($m['perspectiveName']) ?></span>
                    <i class="fas fa-chevron-right"></i>
                    <span><?= $m['objectiveCode'] !== '' ? '[' . esc($m['objectiveCode']) . '] ' : '' ?><?= esc($m['objectiveName']) ?></span>
                    <i class="fas fa-chevron-right"></i>
                    <span><?= $m['corporateKpiCode'] !== '' ? '[' . esc($m['corporateKpiCode']) . '] ' : '' ?><?= esc($m['corporateKpiName']) ?></span>
                </div>
                <h5 class="bsc-panel-title mb-0 text-truncate"><?= esc($m['name']) ?></h5>
                <div class="bsc-body-sm">
                    <?= (string) $m['description'] !== '' ? esc((string) $m['description']) . ' · ' : '' ?>
                    <?= count($m['assignments']) ?> task<?= count($m['assignments']) === 1 ? '' : 's' ?> assigned
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <span class="cas-badge info"><?= esc($fmt($m['deptWeight'])) ?>% dept weight</span>
                <button type="button" class="mini-btn primary" data-add data-measure="<?= $mId ?>">
                    <i class="fas fa-plus"></i> Add WBS task
                </button>
            </div>
        </div>

        <div style="padding:16px 20px 18px; display:flex; flex-direction:column; gap:12px;" data-rows>
            <?php if ($m['assignments'] === []): ?>
                <div class="cas-empty" style="padding:22px;" data-empty>
                    <div class="cas-empty-ic" style="width:38px;height:38px;font-size:.9rem;"><i class="fas fa-folder-tree"></i></div>
                    <p class="mb-2">No WBS tasks or employees assigned to this measurement.</p>
                    <button type="button" class="mini-btn primary" data-add data-measure="<?= $mId ?>">
                        <i class="fas fa-plus"></i> Add the first task
                    </button>
                </div>
            <?php endif; ?>

            <?php foreach ($m['assignments'] as $a): ?>
                <?= $renderWbs($rid++, $a, $mId) ?>
            <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>

<!-- ═══ DOCK ═══ -->
<div class="cas-dock">
    <div class="cas-dock-status">
        <div class="cas-dock-ic <?= $isPublished ? 'ok' : '' ?>">
            <i class="fas <?= $isPublished ? 'fa-lock' : 'fa-users-gear' ?>"></i>
        </div>
        <div class="min-w-0">
            <div class="cas-dock-txt"><?= $isPublished ? 'Version ' . esc($empLabel) . ' · Published &amp; locked' : 'Draft revision ' . esc($empLabel) ?></div>
            <div class="cas-dock-sub">
                <span id="dockTasks"><?= $totalAssignedEmployees ?></span> WBS task assignments configured<?= $isPublished ? ' · new revision forks only on change' : '' ?>
            </div>
        </div>
    </div>
    <div class="cas-dock-actions">
        <a href="<?= esc($backUrl) ?>" class="bsc-outlined-btn">Cancel</a>
        <?php if ($isPublished): ?>
            <input type="text" class="cas-reason" name="change_reason" placeholder="Revision reason (optional)">
            <button type="submit" class="bsc-filled-btn" id="btnRevise">
                <i class="fas fa-code-fork fa-14"></i> Save as new revision
            </button>
        <?php else: ?>
            <button type="submit" class="bsc-outlined-btn" id="btnDraft">
                <i class="fas fa-floppy-disk fa-14"></i> Save draft
            </button>
            <button type="button" class="bsc-filled-btn" id="btnPublish">
                <i class="fas fa-circle-check fa-14"></i> Publish &amp; lock
            </button>
        <?php endif; ?>
    </div>
</div>
</form>

<!-- ═══ NEW VERSION MODAL ═══ -->
<div class="modal fade" id="empVerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:16px;overflow:hidden;">
            <form method="post" action="<?= esc($createVersionUrl ?? '#') ?>">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title bsc-panel-title">
                        <i class="fas fa-code-fork me-2" style="color:var(--md-primary)"></i>Create new employee version
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="bsc-body-sm mb-3">Fork a new draft from <strong><?= esc($empLabel) ?></strong>. All WBS tasks and employee allocations are duplicated so you can adjust them.</p>
                    <div class="md-field">
                        <label>Revision reason / notes (optional)</label>
                        <textarea name="change_reason" rows="3" placeholder="e.g. Quarterly reallocation of tasks and updated performance metrics…"></textarea>
                    </div>
                    <div class="cas-banner is-info mt-3" style="padding:10px 14px;">
                        <div class="cas-banner-ic" style="width:30px;height:30px;font-size:.8rem;"><i class="fas fa-circle-info"></i></div>
                        <div class="cas-banner-sub" style="margin:0;">The new version starts in <strong>Draft</strong> and only replaces the published one when you publish it.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="bsc-text-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="bsc-filled-btn"><i class="fas fa-code-fork fa-14"></i> Create revision draft</button>
                </div>
            </form>
        </div>
    </div>
</div>

</div><!-- /.bsc-md -->

<!-- ═══ WBS ROW TEMPLATE ═══ -->
<template id="eaRowTpl">
    <div class="cas-wbs" data-row data-emp="" data-status="On Track" data-level="Month Task">
        <input type="hidden" name="assignments[IDX][id]" value="0">
        <input type="hidden" name="assignments[IDX][department_kpi_id]" value="0">
        <input type="hidden" name="assignments[IDX][variance_pct]" class="js-variance" value="-100">

        <div class="cas-wbs-top">
            <div class="md-field"><label>WBS code *</label>
                <input type="text" name="assignments[IDX][wbs_code]" placeholder="1.1" required style="font-family:ui-monospace,Menlo,monospace;font-weight:700;"></div>
            <div class="md-field"><label>Level *</label><select name="assignments[IDX][level]" class="js-level" required>
                <option>Program</option><option>Activity</option><option selected>Month Task</option><option>Week Task</option></select></div>
            <div class="md-field"><label>Task / sub-task description *</label>
                <input type="text" name="assignments[IDX][task_description]" placeholder="Describe the deliverable, activity or task…" required></div>
            <div class="md-field"><label>Status</label><select name="assignments[IDX][status]" class="js-status">
                <option selected>On Track</option><option>Completed</option><option>Behind</option><option>At Risk</option></select></div>
            <div></div>
        </div>

        <div class="cas-wbs-mid">
            <div class="md-field"><label>Owner / employee *</label><select name="assignments[IDX][employee_id]" class="js-emp" required>
                <option value="">— Select employee —</option>
                <?php foreach ($employees as $emp): ?>
                    <option value="<?= (int) $emp['id'] ?>"><?= esc($emp['name']) ?><?= $emp['code'] !== '' ? ' (' . esc($emp['code']) . ')' : '' ?></option>
                <?php endforeach; ?>
            </select></div>
            <div class="md-field"><label>Role</label><input type="text" name="assignments[IDX][role]" placeholder="e.g. Lead, Officer"></div>
            <div class="md-field"><label>System / module</label><input type="text" name="assignments[IDX][system_module]" value="TEKHAF"></div>
            <div class="md-field"><label>Month</label><select name="assignments[IDX][month]">
                <?php for ($mn = 1; $mn <= 12; $mn++): ?><option value="M<?= $mn ?>" <?= $mn === 1 ? 'selected' : '' ?>>M<?= $mn ?></option><?php endfor; ?></select></div>
            <div class="md-field"><label>Week</label><select name="assignments[IDX][week]">
                <?php for ($wn = 1; $wn <= 5; $wn++): ?><option value="W<?= $wn ?>" <?= $wn === 1 ? 'selected' : '' ?>>W<?= $wn ?></option><?php endfor; ?></select></div>
            <div class="md-field"><label>Working days</label><input type="number" name="assignments[IDX][working_days]" min="0" max="365" value="0"></div>
        </div>

        <div class="cas-wbs-strip">
            <div class="cas-metric-cell"><label>Weight %</label><input type="number" step="0.01" min="0" max="100" class="js-weight" name="assignments[IDX][weight]" value="0"></div>
            <div class="cas-metric-cell"><label>Baseline %</label><input type="number" step="0.01" min="0" max="100" name="assignments[IDX][baseline_pct]" value="0"></div>
            <div class="cas-metric-cell"><label>Target %</label><input type="number" step="0.01" min="0" max="1000" class="js-target" name="assignments[IDX][target_pct]" value="100"></div>
            <div class="cas-metric-cell"><label>Actual %</label><input type="number" step="0.01" min="0" max="1000" class="js-actual" name="assignments[IDX][actual_pct]" value="0"></div>
            <div class="cas-metric-cell"><label>Progress %</label><input type="number" step="0.01" min="0" max="100" name="assignments[IDX][progress_pct]" value="0"></div>
            <div class="cas-metric-cell"><label>Variance</label><span class="cas-var neg js-var-pill" style="width:100%;">-100%</span></div>
            <div class="cas-metric-cell"><button type="button" class="bsc-text-btn" style="height:34px;" data-bs-toggle="collapse" data-bs-target="#DWR" aria-expanded="false"><i class="fas fa-ellipsis me-1"></i> More</button></div>
        </div>

        <div class="collapse cas-drawer" id="DWR">
            <div class="md-field"><label>Source (minutes / ref)</label><input type="text" name="assignments[IDX][source_minutes]" placeholder="e.g. MOM 2026-03-12"></div>
            <div class="md-field"><label>Notes / reported baseline</label><input type="text" name="assignments[IDX][reported_baseline_notes]" placeholder="Baseline context or note…"></div>
            <div class="md-field"><label>Quarterly commitments</label><div class="cas-qgrid-sm">
                <?php foreach ($periods as $p): ?>
                    <div class="cas-q"><label><?= esc($p['name']) ?></label>
                        <input type="text" inputmode="decimal" name="assignments[IDX][targets][<?= (int) $p['id'] ?>]" placeholder="—"></div>
                <?php endforeach; ?>
            </div></div>
        </div>

        <button type="button" class="cas-row-remove" data-remove title="Remove task"><i class="fas fa-trash-can fa-12"></i></button>
    </div>
</template>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
(function () {
    'use strict';
    var form = document.getElementById('eaForm');
    if (!form) return;

    var tpl = document.getElementById('eaRowTpl');
    var actionInput = document.getElementById('eaAction');
    var drawerSeq = 0;

    function fmt(n) { var v = Number(n) || 0; return v % 1 === 0 ? String(v) : String(Math.round(v * 100) / 100); }

    function renumber() {
        form.querySelectorAll('[data-row]').forEach(function (row, i) {
            row.querySelectorAll('[name^="assignments["]').forEach(function (f) {
                f.name = f.name.replace(/assignments\[[^\]]*\]/, 'assignments[' + i + ']');
            });
        });
    }

    /* live variance = actual − target */
    function calcVariance(row) {
        var t = Number((row.querySelector('.js-target') || {}).value) || 0;
        var a = Number((row.querySelector('.js-actual') || {}).value) || 0;
        var v = Math.round((a - t) * 100) / 100;
        var pill = row.querySelector('.js-var-pill');
        if (pill) {
            pill.className = 'cas-var js-var-pill ' + (v >= 0 ? 'pos' : 'neg');
            pill.textContent = (v > 0 ? '+' : '') + fmt(v) + '%';
        }
        var hid = row.querySelector('.js-variance');
        if (hid) hid.value = fmt(v);
    }

    function refreshStats() {
        var rows = form.querySelectorAll('[data-row]');
        var tw = 0;
        rows.forEach(function (r) { tw += Number((r.querySelector('.js-weight') || {}).value) || 0; });
        var t1 = document.getElementById('statTasks'), t2 = document.getElementById('statWeight'), t3 = document.getElementById('dockTasks');
        if (t1) t1.textContent = rows.length;
        if (t3) t3.textContent = rows.length;
        if (t2) t2.textContent = fmt(tw) + '%';
    }

    /* add / remove */
    form.addEventListener('click', function (e) {
        var add = e.target.closest('[data-add]');
        if (add) {
            e.preventDefault();
            var card = add.closest('[data-card]');
            var holder = card.querySelector('[data-rows]');
            var empty = card.querySelector('[data-empty]');
            if (empty) empty.remove();

            var row = tpl.content.firstElementChild.cloneNode(true);
            row.querySelector('[name$="[department_kpi_id]"]').value = card.dataset.measure;

            /* unique drawer id so Bootstrap collapse targets stay valid */
            var did = 'dw_new_' + (++drawerSeq);
            var drawer = row.querySelector('.cas-drawer'); drawer.id = did;
            var tog = row.querySelector('[data-bs-toggle="collapse"]');
            tog.setAttribute('data-bs-target', '#' + did);

            holder.appendChild(row);
            renumber(); refreshStats(); applyFilters();
            var wbs = row.querySelector('input[name$="[wbs_code]"]');
            if (wbs) wbs.focus();
            return;
        }
        var rm = e.target.closest('[data-remove]');
        if (rm) {
            e.preventDefault();
            rm.closest('[data-row]').remove();
            renumber(); refreshStats(); applyFilters();
        }
    });

    form.addEventListener('input', function (e) {
        var row = e.target.closest('[data-row]');
        if (!row) return;
        if (e.target.matches('.js-target, .js-actual')) calcVariance(row);
        if (e.target.matches('.js-weight')) refreshStats();
        if (e.target.matches('.js-emp')) { row.dataset.emp = e.target.value; applyFilters(); }
    });
    form.addEventListener('change', function (e) {
        var row = e.target.closest('[data-row]');
        if (!row) return;
        if (e.target.matches('.js-status')) { row.dataset.status = e.target.value; applyFilters(); }
        if (e.target.matches('.js-level'))  { row.dataset.level = e.target.value;  applyFilters(); }
    });

    /* filters: search → cards · selects → rows */
    var search = document.getElementById('eaSearch'), timer = null;
    function applyFilters() {
        var q = search ? search.value.toLowerCase().trim() : '';
        var emp = (document.getElementById('eaFilterEmp') || {}).value || '';
        var st  = (document.getElementById('eaFilterStatus') || {}).value || '';
        var lv  = (document.getElementById('eaFilterLevel') || {}).value || '';

        document.querySelectorAll('[data-card]').forEach(function (card) {
            var cardOk = q === '' || card.textContent.toLowerCase().indexOf(q) !== -1;
            var rows = card.querySelectorAll('[data-row]');
            var visible = 0;
            rows.forEach(function (row) {
                var ok = (!emp || row.dataset.emp === emp)
                      && (!st  || row.dataset.status === st)
                      && (!lv  || row.dataset.level === lv);
                row.style.display = ok ? '' : 'none';
                if (ok) visible++;
            });
            var hasRows = rows.length > 0;
            card.style.display = (cardOk && (visible > 0 || (!hasRows && !emp && !st && !lv))) ? '' : 'none';
        });
    }
    ['eaFilterEmp', 'eaFilterStatus', 'eaFilterLevel'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('change', applyFilters);
    });
    if (search) search.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(applyFilters, 250); });

    /* expand / collapse all detail drawers */
    var expanded = false;
    var btnEx = document.getElementById('btnExpandAll');
    if (btnEx) btnEx.addEventListener('click', function () {
        expanded = !expanded;
        document.querySelectorAll('.cas-drawer').forEach(function (d) {
            var inst = bootstrap.Collapse.getOrCreateInstance(d, { toggle: false });
            expanded ? inst.show() : inst.hide();
        });
        document.getElementById('expandAllTxt').textContent = expanded ? 'Collapse details' : 'Expand details';
    });

    /* submit wiring */
    function lockBtn(btn, txt) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> ' + txt;
    }
    var btnDraft = document.getElementById('btnDraft');
    if (btnDraft) btnDraft.addEventListener('click', function () {
        actionInput.value = 'draft';
        lockBtn(btnDraft, 'Saving…');
    });
    var btnRevise = document.getElementById('btnRevise');
    if (btnRevise) btnRevise.addEventListener('click', function () {
        actionInput.value = 'revision';
        lockBtn(btnRevise, 'Saving…');
    });

    function doPublish() {
        actionInput.value = 'publish';
        var b = document.getElementById('btnPublish') || document.getElementById('btnHeaderPublish');
        if (b) lockBtn(b, 'Publishing…');
        form.submit();
    }
    var btnPublish = document.getElementById('btnPublish');
    if (btnPublish) btnPublish.addEventListener('click', function () {
        if (window.Swal) {
            Swal.fire({
                icon: 'question',
                title: 'Publish & lock this version?',
                text: 'All WBS task assignments will be frozen. You can fork a revision later.',
                showCancelButton: true, confirmButtonText: 'Publish & Lock',
                cancelButtonText: 'Back', confirmButtonColor: '#0b57d0'
            }).then(function (r) { if (r.isConfirmed) doPublish(); });
        } else { doPublish(); }
    });
    var btnHeader = document.getElementById('btnHeaderPublish');
    if (btnHeader) btnHeader.addEventListener('click', function () {
        if (btnPublish) btnPublish.click(); else doPublish();
    });

    renumber(); refreshStats();
})();
</script>
<?php $this->endSection() ?>