
<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/setting/assets/css/list.css') ?>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/new.css') ?>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/cascade.css') ?>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/dept-kpi-modals.css') ?>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/emp-assign-modals.css') ?>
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

                <div class="bsc-body-sm text-muted">
                    <?= esc(lang('Bsc.employeeAssignmentDesc') ?? 'Assign employees to each department KPI measurement and its WBS tasks.') ?>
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

<!-- toolbar -->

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
                    <span class="ea-task-count"><?= count($m['assignments']) ?> task<?= count($m['assignments']) === 1 ? '' : 's' ?> assigned</span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <span class="cas-badge info"><?= esc($fmt($m['deptWeight'])) ?>% dept weight</span>
                <?php if (! $isPublished): ?>
                    <button type="button" class="mini-btn primary"
                            hx-get="<?= esc(($taskModalBaseUrl ?? '') . '?dept_kpi_id=' . $mId) ?>"
                            hx-target="#modals-container"
                            hx-swap="innerHTML"
                            hx-indicator="#eaSpinner">
                        <i class="fas fa-plus"></i> Add WBS task
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div id="ea-tasks-<?= $mId ?>" class="p-3">
            <?= view('App\Modules\Bsc\Views\partials\_emp_tasks_list', [
                'deptKpiId'     => $mId,
                'measurement'   => $m,
                'assignments'   => (array) ($m['assignments'] ?? []),
                'periods'       => $periods,
                'isPublished'   => $isPublished,
                'modalUrl'      => ($taskModalBaseUrl ?? '') . '?dept_kpi_id=' . $mId,
                'editBaseUrl'   => ($taskEditBaseUrl ?? ''),
                'deleteBaseUrl' => ($taskDeleteBaseUrl ?? ''),
            ]) ?>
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
        <a href="<?= esc($backUrl) ?>" class="bsc-outlined-btn">Back to department KPIs</a>
        <?php if ($isPublished): ?>
            <button type="button" class="bsc-filled-btn" data-bs-toggle="modal" data-bs-target="#empVerModal">
                <i class="fas fa-code-fork fa-14"></i> Create new revision draft
            </button>
        <?php else: ?>
            <button type="button" class="bsc-filled-btn" id="btnPublish">
                <i class="fas fa-circle-check fa-14"></i> Publish &amp; lock
            </button>
        <?php endif; ?>
    </div>
</div>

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

<!-- ═══ MODALS CONTAINER (HTMX TARGET) ═══ -->
<div id="modals-container"></div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    window.EA_CSRF_NAME   = '<?= esc(csrf_token()) ?>';
    window.EA_CSRF_COOKIE = '<?= esc(config('Security')->cookieName ?: 'csrf_cookie') ?>';
</script>

<script>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/emp-assign-modals.js') ?>
</script>

<script>
(function () {
    'use strict';

    /* Expand / collapse all detail drawers */
    var expanded = false;
    var btnEx = document.getElementById('btnExpandAll');
    if (btnEx) {
        btnEx.addEventListener('click', function () {
            expanded = !expanded;
            document.querySelectorAll('.eat-details-body').forEach(function (d) {
                if (window.bootstrap && window.bootstrap.Collapse) {
                    var inst = bootstrap.Collapse.getOrCreateInstance(d, { toggle: false });
                    expanded ? inst.show() : inst.hide();
                } else {
                    d.classList.toggle('show', expanded);
                }
            });
            var txt = document.getElementById('expandAllTxt');
            if (txt) { txt.textContent = expanded ? 'Collapse details' : 'Expand details'; }
        });
    }

    /* Publish version modal / action */
    var btnPublish = document.getElementById('btnPublish');
    var btnHeader  = document.getElementById('btnHeaderPublish');

    function doPublish() {
        var pubForm = document.createElement('form');
        pubForm.method = 'post';
        pubForm.action = '<?= esc($publishVersionUrl ?? '#') ?>';
        var csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = window.EA_CSRF_NAME;
        csrf.value = '<?= csrf_hash() ?>';
        pubForm.appendChild(csrf);
        document.body.appendChild(pubForm);
        pubForm.submit();
    }

    if (btnPublish) {
        btnPublish.addEventListener('click', function () {
            if (window.Swal) {
                Swal.fire({
                    icon: 'question',
                    title: 'Publish & lock this version?',
                    text: 'All WBS task assignments will be frozen. You can fork a revision later.',
                    showCancelButton: true,
                    confirmButtonText: 'Publish & Lock',
                    cancelButtonText: 'Back',
                    confirmButtonColor: '#0b57d0'
                }).then(function (r) { if (r.isConfirmed) doPublish(); });
            } else {
                if (confirm('Publish and lock this employee version?')) { doPublish(); }
            }
        });
    }

    if (btnHeader) {
        btnHeader.addEventListener('click', function () {
            if (btnPublish) { btnPublish.click(); } else { doPublish(); }
        });
    }

    /* Initialize filter listener on page load */
    if (typeof window.eaApplyFilters === 'function') {
        window.eaApplyFilters();
    }
})();
</script>
<script>
    /* ── Tom Select for the Owner / employee field ─────────────────── */
window.eaInitEmpSelect = function (modalEl) {
    if (!modalEl) { return; }
    if (typeof TomSelect === 'undefined') { return; }
    modalEl.querySelectorAll('select[data-ea-emp-select]').forEach(function (sel) {
        if (!sel.tomselect) {
            new TomSelect(sel, { maxOptions: 500, placeholder: 'Search employee…', allowEmptyOption: false });
        }
    });
};

document.addEventListener('hidden.bs.modal', function (e) {
    var modal = e.target;
    if (!modal || !modal.classList || !modal.classList.contains('ea-modal')) { return; }
    modal.querySelectorAll('select[data-ea-emp-select]').forEach(function (s) {
        if (s.tomselect) { s.tomselect.destroy(); }
    });
});

document.body.addEventListener('htmx:beforeRequest', function (e) {
    var form = e.detail && e.detail.elt;
    if (form && form.matches && form.matches('form.ea-form')) {
        var btn = form.querySelector('[data-ea-save]');
        if (btn) { btn.disabled = true; btn.classList.add('is-busy'); }
    }
});

document.body.addEventListener('htmx:afterRequest', function (e) {
    var form = e.detail && e.detail.elt;
    if (form && form.matches && form.matches('form.ea-form')) {
        var btn = form.querySelector('[data-ea-save]');
        if (btn) { btn.disabled = false; btn.classList.remove('is-busy'); }
    }
});
</script>
<?php $this->endSection() ?>
