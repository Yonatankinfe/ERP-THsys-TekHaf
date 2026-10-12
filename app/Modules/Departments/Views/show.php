<?php 
use Bonfire\Users\Models\UserModel;
$userModel  = new UserModel();
$bscCascade = $bscCascade ?? [];

$statusBadge = static function (string $status): array {
    return match (strtolower($status)) {
        'published', 'approved', 'active', 'completed' => ['badge bg-success bg-opacity-10 text-success border border-success border-opacity-25', ucfirst($status)],
        'draft'     => ['badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25', 'Draft'],
        'pending'   => ['badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25', 'Pending'],
        'rejected'  => ['badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25', 'Rejected'],
        'behind'    => ['badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25', 'Behind'],
        'at risk'   => ['badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25', 'At Risk'],
        'on track'  => ['badge bg-success bg-opacity-10 text-success border border-success border-opacity-25', 'On Track'],
        default     => ['badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25', $status !== '' ? ucfirst($status) : '—'],
    };
};

$levelBadge = static function (string $level): string {
    return match ($level) {
        'Program'   => 'background:#f3e8ff;color:#6b21a8;border:1px solid #e9d5ff;',
        'Activity'  => 'background:#e0f2fe;color:#0369a1;border:1px solid #bae6fd;',
        'Week Task' => 'background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;',
        default     => 'background:#ccfbf1;color:#0f766e;border:1px solid #99f6e4;', // Month Task
    };
};

$initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $chars = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $chars .= mb_strtoupper(mb_substr($part, 0, 1));
    }
    return $chars !== '' ? $chars : '—';
};

$fmt = static fn (float|int|string $val): string => rtrim(rtrim(number_format((float) $val, 2, '.', ''), '0'), '.');

$user         = $userModel->find($department->created_by);
$userupdated  = $userModel->find($department->updated_by);
$userapproved = $userModel->find($department->approved_by);
$userreverted = $userModel->find($department->revert_by);
$userrejected = $userModel->find($department->rejected_by);

$fullNameCreatedBy  = $user ? ($user->first_name . ' ' . $user->last_name) : 'N/A';
$fullNameApprovedBy = ($department->approved_by && $userapproved) ? ($userapproved->first_name . ' ' . $userapproved->last_name) : 'N/A';
$fullNameRevertedBy = ($department->revert_by && $userreverted) ? ($userreverted->first_name . ' ' . $userreverted->last_name) : 'N/A';
$fullNameRejectedBy = ($department->rejected_by && $userrejected) ? ($userrejected->first_name . ' ' . $userrejected->last_name) : 'N/A';
$fullNameUpdatedBy  = ($department->updated_by && $userupdated) ? ($userupdated->first_name . ' ' . $userupdated->last_name) : 'N/A';

$employeeHead = null;
if (!empty($employeesAll)) {
    foreach ($employeesAll as $e) {
        if ($e->employee_id == $department->employee_id) {
            $employeeHead = $e;
            break;
        }
    }
}
$headFullName = $employeeHead ? trim($employeeHead->first_name . ' ' . $employeeHead->last_name) : 'Not Assigned';

// Calculate summary stats
$totalKpis        = count($bscCascade);
$totalStaffTasks  = 0;
$distinctStaffIds = [];
foreach ($bscCascade as $kpiItem) {
    foreach (($kpiItem['assignments'] ?? []) as $assign) {
        $totalStaffTasks++;
        if (!empty($assign['employee_id'])) {
            $distinctStaffIds[$assign['employee_id']] = true;
        }
    }
}
$distinctStaffCount = count($distinctStaffIds);
$deptStatusBadge    = $statusBadge((string) $department->approval_status);
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
.dept-show-wrap {
    font-family: Inter, "Segoe UI", sans-serif;
    color: #1e293b;
}
.dept-show-wrap .card {
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.dept-show-wrap .card-header {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
}
.dept-metric-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.dept-metric-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.06);
}
.dept-metric-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}
.dept-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    font-weight: 500;
}
.dept-breadcrumb a:hover {
    color: #0b57d0;
}
.dept-breadcrumb .separator {
    margin: 0 8px;
    color: #94a3b8;
}
.dept-page-title {
    font-size: 28px;
    font-weight: 600;
    color: #0f172a;
    letter-spacing: -0.02em;
    line-height: 1.25;
}
.border-slate-200 { border-color: #e2e8f0 !important; }
.border-slate-100 { border-color: #f1f5f9 !important; }
</style>

<div class="dept-show-wrap container-fluid px-3 px-md-4 py-3">

    <!-- Breadcrumbs -->
    <nav class="dept-breadcrumb mb-2" aria-label="breadcrumb">
        <ol class="list-unstyled d-flex align-items-center mb-1 small">
            <li><a href="<?= site_url(ADMIN_AREA) ?>"><i class="fas fa-home me-1"></i><?= lang('Bonfire.dashboard') ?? 'Dashboard' ?></a></li>
            <li class="separator">/</li>
            <li><a href="<?= site_url(ADMIN_AREA . '/settings/departments') ?>"><?= lang('Departments.departmentTitle') ?></a></li>
            <li class="separator">/</li>
            <li class="text-dark fw-semibold text-truncate" style="max-width: 280px;" aria-current="page"><?= esc($department->title) ?></li>
        </ol>
    </nav>

    <!-- Page Header & Action Bar -->
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2.5 py-1 fw-semibold small">
                    <i class="fas fa-building me-1"></i> Department
                </span>
                <span class="<?= esc($deptStatusBadge[0]) ?> rounded-pill px-2.5 py-1 fw-semibold small">
                    <?= esc($deptStatusBadge[1]) ?>
                </span>
            </div>
            <h1 class="dept-page-title mb-0"><?= esc($department->title) ?></h1>
        </div>

        <?php if (auth()->user()->can('departments.create')): ?>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <?php if ($department->approval_status === 'draft'): ?>
                    <a href="<?= $adminLink . 'edit/' . esc($department->hash_id) ?>"
                       class="btn btn-outline-primary px-3 py-2 rounded-pill fw-medium d-inline-flex align-items-center gap-2">
                        <i class="fas fa-pen-to-square"></i> <?= lang('Departments.edit') ?>
                    </a>
                    <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo')): ?>
                        <button class="btn btn-success px-3 py-2 rounded-pill fw-medium d-inline-flex align-items-center gap-2"
                            hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/approvalform/' . esc($department->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <i class="fas fa-circle-check"></i> <?= lang('Departments.approve') ?>
                        </button>
                        <button class="btn btn-outline-danger px-3 py-2 rounded-pill fw-medium d-inline-flex align-items-center gap-2"
                            hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/rejectedform/' . esc($department->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <i class="fas fa-circle-xmark"></i> <?= lang('Departments.rejected') ?>
                        </button>
                    <?php else: ?>
                        <button class="btn btn-primary px-3 py-2 rounded-pill fw-medium d-inline-flex align-items-center gap-2"
                            hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/requestform/' . esc($department->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <i class="fas fa-paper-plane"></i> <?= lang('Departments.requestApproval') ?>
                        </button>
                    <?php endif; ?>
                <?php elseif ($department->approval_status === 'pending' && (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo'))): ?>
                    <button class="btn btn-success px-3 py-2 rounded-pill fw-medium d-inline-flex align-items-center gap-2"
                        hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/approvalform/' . esc($department->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-circle-check"></i> <?= lang('Departments.approve') ?>
                    </button>
                    <button class="btn btn-outline-secondary px-3 py-2 rounded-pill fw-medium d-inline-flex align-items-center gap-2"
                        hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/backtodraftform/' . esc($department->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-rotate-left"></i> <?= lang('Departments.backToDraft') ?>
                    </button>
                    <button class="btn btn-outline-danger px-3 py-2 rounded-pill fw-medium d-inline-flex align-items-center gap-2"
                        hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/rejectedform/' . esc($department->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-circle-xmark"></i> <?= lang('Departments.rejected') ?>
                    </button>
                <?php elseif (in_array($department->approval_status, ['approved', 'rejected']) && auth()->user()->inGroup('superadmin')): ?>
                    <button class="btn btn-outline-secondary px-3 py-2 rounded-pill fw-medium d-inline-flex align-items-center gap-2"
                        hx-get="<?= site_url(ADMIN_AREA . '/settings/departments/backtodraftform/' . esc($department->hash_id)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-rotate-left"></i> <?= lang('Departments.backToDraft') ?>
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Summary Metrics Grid -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dept-metric-card">
                <div class="dept-metric-icon" style="background:#e0e7ff;color:#4338ca;">
                    <i class="fas fa-bullseye"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-semibold text-uppercase" style="font-size:0.7rem;letter-spacing:0.04em;">BSC Department KPIs</div>
                    <div class="fs-4 fw-bold text-dark lh-sm"><?= (int) $totalKpis ?></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dept-metric-card">
                <div class="dept-metric-icon" style="background:#dcfce7;color:#15803d;">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-semibold text-uppercase" style="font-size:0.7rem;letter-spacing:0.04em;">Assigned Staff</div>
                    <div class="fs-4 fw-bold text-dark lh-sm"><?= (int) $distinctStaffCount ?> Staff</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dept-metric-card">
                <div class="dept-metric-icon" style="background:#fef3c7;color:#b45309;">
                    <i class="fas fa-list-check"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-semibold text-uppercase" style="font-size:0.7rem;letter-spacing:0.04em;">Total WBS Tasks</div>
                    <div class="fs-4 fw-bold text-dark lh-sm"><?= (int) $totalStaffTasks ?> Tasks</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dept-metric-card">
                <div class="dept-metric-icon" style="background:#f1f5f9;color:#334155;">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-secondary small fw-semibold text-uppercase" style="font-size:0.7rem;letter-spacing:0.04em;">Department Head</div>
                    <div class="fs-6 fw-bold text-dark text-truncate lh-sm"><?= esc($headFullName) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- CORE PRESENTATION: Balanced Scorecard KPIs & Employee Accountability Section -->
    <div class="card mb-4 overflow-hidden border-slate-200">
        <div class="card-header p-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-3 d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary flex-shrink-0" style="width:36px;height:36px;">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size:1.1rem;">
                        Balanced Scorecard KPIs & Staff Accountability
                    </h5>
                    <div class="text-muted small">Cascaded organizational goals, department measurements, and assigned employee tasks</div>
                </div>
            </div>
            <?php if (!empty($bscCascade)): ?>
                <?php $firstSc = reset($bscCascade); ?>
                <?php if (!empty($firstSc['scorecard_hash'])): ?>
                    <a href="<?= site_url(ADMIN_AREA . '/bsc/department-kpi/' . esc($firstSc['scorecard_hash'])) ?>"
                       class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-medium d-inline-flex align-items-center gap-1.5">
                        <i class="fas fa-sliders"></i> Manage BSC Targets
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="card-body p-3 px-md-4">
            <?php if (empty($bscCascade)): ?>
                <!-- Empty State -->
                <div class="text-center py-5 text-muted">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-light text-secondary mb-3" style="width:64px;height:64px;">
                        <i class="fas fa-sitemap fa-2x opacity-50"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">No BSC KPIs Cascaded Yet</h5>
                    <p class="text-muted small mb-3" style="max-width: 480px; margin: 0 auto;">
                        This department has not yet been assigned any corporate KPIs or measurements in the active Balanced Scorecards.
                    </p>
                    <a href="<?= site_url(ADMIN_AREA . '/bsc') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="fas fa-arrow-up-right-from-square me-1"></i> View Corporate Scorecards
                    </a>
                </div>
            <?php else: ?>
                <!-- List of Cascaded Department KPIs -->
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($bscCascade as $kpi): ?>
                        <?php
                        $deptVerStatus = (string) ($kpi['dept_version_status'] ?? '');
                        $deptVerBadge  = $statusBadge($deptVerStatus);
                        $deptVerLabel  = (string) ($kpi['dept_version_label'] ?? 'v1.0');
                        $kpiWeight     = (float) ($kpi['weight'] ?? 0);
                        $staffTasks    = (array) ($kpi['assignments'] ?? []);
                        $targets       = (array) ($kpi['targets'] ?? []);
                        ?>
                        <article class="card border border-slate-200 rounded-4 shadow-none overflow-hidden" style="background:#fcfdfd;">
                            <!-- Header Bar -->
                            <div class="card-header bg-white border-bottom border-slate-100 p-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="min-w-0">
                                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                        <h6 class="fw-bold mb-0 text-dark" style="font-size:1.02rem;">
                                            <?= esc($kpi['name']) ?>
                                        </h6>
                                        <span class="<?= esc($deptVerBadge[0]) ?> rounded-pill px-2.5 py-0.5 fw-semibold" style="font-size:0.7rem;">
                                            <?= esc($deptVerLabel) ?> · <?= esc($deptVerBadge[1]) ?>
                                        </span>
                                        <?php if (!empty($kpi['scorecard_title'])): ?>
                                            <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-0.5" style="font-size:0.7rem;">
                                                <i class="fas fa-book me-1"></i><?= esc($kpi['scorecard_title']) ?> (<?= esc((string) $kpi['scope_year']) ?>)
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($kpi['corporate_kpi_name'])): ?>
                                        <div class="text-muted small" style="font-size:0.78rem;">
                                            <i class="fas fa-turn-up text-primary me-1 fa-rotate-90"></i>
                                            Corporate Parent: <span class="fw-medium text-dark"><?= esc($kpi['corporate_kpi_name']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-1.5 fw-bold" style="font-size:0.8rem;">
                                        Weight: <?= esc($fmt($kpiWeight)) ?>%
                                    </span>
                                </div>
                            </div>

                            <div class="card-body p-3 px-md-4">
                                <!-- Attributes Badges -->
                                <div class="d-flex align-items-center gap-1.5 flex-wrap mb-3">
                                    <?php if (!empty($kpi['unit_label']) || !empty($kpi['unit_name'])): ?>
                                        <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1" style="font-size:0.72rem;">
                                            <i class="fas fa-ruler me-1"></i><?= esc($kpi['unit_label'] ?: $kpi['unit_name']) ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1" style="font-size:0.72rem;">
                                        <?= ((string) ($kpi['polarity'] ?? '') === 'lower_better') ? '↓ Lower is better' : '↑ Higher is better' ?>
                                    </span>
                                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1" style="font-size:0.72rem;">
                                        <?= ((string) ($kpi['frequency'] ?? '') === 'monthly') ? '<i class="fas fa-calendar-day me-1"></i>Monthly' : '<i class="fas fa-calendar-week me-1"></i>Quarterly' ?>
                                    </span>
                                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1" style="font-size:0.72rem;">
                                        <i class="fas fa-users-gear me-1"></i><?= count($staffTasks) ?> Assigned Tasks
                                    </span>
                                </div>

                                <!-- Quarterly Targets Commitment Grid -->
                                <?php if (!empty($targets)): ?>
                                    <div class="row g-2 mb-3">
                                        <?php foreach ($targets as $target): ?>
                                            <div class="col-6 col-sm-3 col-md-2">
                                                <div class="p-2 text-center rounded-2 border border-slate-200" style="background:#f8fafc;">
                                                    <span class="d-block text-secondary text-uppercase fw-bold" style="font-size:0.65rem;">
                                                        <?= esc($target['period_name'] ?? 'Period') ?>
                                                    </span>
                                                    <strong class="d-block text-dark fw-bold" style="font-size:0.85rem;">
                                                        <?= $target['target'] !== null && $target['target'] !== '' ? esc((string) $target['target']) : '—' ?>
                                                    </strong>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Assigned Staff WBS Tasks Table -->
                                <?php if (empty($staffTasks)): ?>
                                    <div class="p-2.5 px-3 rounded-2 text-muted bg-light border border-dashed border-slate-200 small d-flex align-items-center gap-2">
                                        <i class="fas fa-user-plus text-secondary"></i>
                                        <span>No staff members assigned to this KPI yet.</span>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive rounded-3 border border-slate-200 bg-white">
                                        <table class="table table-hover table-sm align-middle mb-0" style="font-size:0.82rem;">
                                            <thead class="table-light text-secondary border-bottom border-slate-200">
                                                <tr>
                                                    <th class="ps-3 py-2 fw-semibold" style="width:26%;">Staff Member</th>
                                                    <th class="py-2 fw-semibold" style="width:16%;">WBS & Level</th>
                                                    <th class="py-2 fw-semibold" style="width:28%;">Task Description</th>
                                                    <th class="text-center py-2 fw-semibold" style="width:10%;">Status</th>
                                                    <th class="text-end py-2 fw-semibold" style="width:8%;">Weight</th>
                                                    <th class="text-end pe-3 py-2 fw-semibold" style="width:12%;">Progress</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($staffTasks as $person): ?>
                                                    <?php
                                                    $firstName   = trim((string) ($person['first_name'] ?? ''));
                                                    $lastName    = trim((string) ($person['last_name'] ?? ''));
                                                    $empFullName = trim($firstName . ' ' . $lastName) ?: ($person['employee_code'] ?? 'Employee');
                                                    $personBadge = $statusBadge((string) ($person['status'] ?? ''));
                                                    $lvl         = (string) ($person['level'] ?? 'Month Task');
                                                    $lvlStyle    = $levelBadge($lvl);
                                                    $act         = (float) ($person['actual_pct'] ?? 0);
                                                    $tgt         = (float) ($person['target_pct'] ?? 100);
                                                    $prg         = (float) ($person['progress_pct'] ?? 0);
                                                    $var         = round($act - $tgt, 2);
                                                    ?>
                                                    <tr class="border-bottom border-slate-100">
                                                        <!-- Staff Member -->
                                                        <td class="ps-3 py-2">
                                                            <div class="d-flex align-items-center gap-2.5">
                                                                <div class="rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold flex-shrink-0"
                                                                     style="width:32px;height:32px;background:#e0e7ff;font-size:0.75rem;">
                                                                    <?= esc($initials($empFullName)) ?>
                                                                </div>
                                                                <div class="min-w-0">
                                                                    <div class="fw-bold text-dark text-truncate lh-sm"><?= esc($empFullName) ?></div>
                                                                    <div class="text-muted" style="font-size:0.72rem;">
                                                                        <span class="badge bg-light text-secondary border px-1.5 py-0 rounded"><?= esc((string) ($person['employee_code'] ?? '')) ?></span>
                                                                        <?php if (!empty($person['role'])): ?>
                                                                            · <span class="fw-medium text-secondary"><?= esc((string) $person['role']) ?></span>
                                                                        <?php elseif (!empty($person['job_title'])): ?>
                                                                            · <span><?= esc((string) $person['job_title']) ?></span>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <!-- WBS Code & Level -->
                                                        <td class="py-2">
                                                            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                                                <code class="px-1.5 py-0.5 rounded bg-light border text-dark fw-bold" style="font-size:0.75rem;">
                                                                    <?= esc((string) ($person['wbs_code'] ?: '—')) ?>
                                                                </code>
                                                                <span class="badge rounded-pill px-2 py-0.5 fw-semibold" style="<?= $lvlStyle ?>;font-size:0.68rem;">
                                                                    <?= esc($lvl) ?>
                                                                </span>
                                                            </div>
                                                            <?php if (!empty($person['month']) || !empty($person['week'])): ?>
                                                                <div class="text-muted mt-0.5" style="font-size:0.7rem;">
                                                                    <i class="far fa-clock me-1"></i><?= esc($person['month'] ?? '') ?><?= !empty($person['week']) ? ' · ' . esc($person['week']) : '' ?>
                                                                    <?php if (!empty($person['working_days'])): ?>
                                                                        (<?= (int) $person['working_days'] ?>d)
                                                                    <?php endif; ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </td>

                                                        <!-- Task Description -->
                                                        <td class="py-2">
                                                            <div class="text-dark lh-sm" style="font-size:0.82rem;">
                                                                <?= esc((string) ($person['task_description'] ?: '—')) ?>
                                                            </div>
                                                            <?php if (!empty($person['source_minutes'])): ?>
                                                                <div class="text-muted mt-0.5" style="font-size:0.7rem;">
                                                                    <i class="fas fa-file-lines me-1 text-secondary"></i>Ref: <?= esc($person['source_minutes']) ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </td>

                                                        <!-- Status Badge -->
                                                        <td class="text-center py-2">
                                                            <span class="<?= esc($personBadge[0]) ?> rounded-pill px-2 py-0.5 fw-semibold" style="font-size:0.72rem;">
                                                                <?= esc($personBadge[1]) ?>
                                                            </span>
                                                        </td>

                                                        <!-- Weight % -->
                                                        <td class="text-end py-2">
                                                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1 fw-bold" style="font-size:0.78rem;">
                                                                <?= esc($fmt($person['weight'])) ?>%
                                                            </span>
                                                        </td>

                                                        <!-- Progress & Variance -->
                                                        <td class="text-end pe-3 py-2">
                                                            <div class="d-flex flex-column align-items-end">
                                                                <div class="d-flex align-items-center gap-1.5">
                                                                    <span class="fw-bold text-dark" style="font-size:0.85rem;"><?= esc($fmt($prg)) ?>%</span>
                                                                    <span class="badge rounded-pill px-1.5 py-0.5 fw-bold <?= $var >= 0 ? 'bg-success text-white' : 'bg-danger text-white' ?>" style="font-size:0.65rem;">
                                                                        <?= ($var > 0 ? '+' : '') . esc($fmt($var)) ?>%
                                                                    </span>
                                                                </div>
                                                                <div class="progress mt-1" style="height:4px;width:70px;background:#e2e8f0;border-radius:99px;">
                                                                    <div class="progress-bar <?= $prg >= 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width:<?= max(0, min(100, $prg)) ?>%;"></div>
                                                                </div>
                                                                <div class="text-muted mt-0.5" style="font-size:0.68rem;">
                                                                    <?= esc($fmt($act)) ?>% / <?= esc($fmt($tgt)) ?>%
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Department Profile & About Grid -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card h-100 border-slate-200">
                <div class="card-header p-3 px-md-4">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size:1.05rem;">
                        <i class="fas fa-circle-info text-primary me-2"></i><?= lang('Departments.about') ?>
                    </h5>
                </div>
                <div class="card-body p-3 px-md-4">
                    <div class="text-secondary" style="line-height:1.7;font-size:0.95rem;">
                        <?= !empty($department->description) ? nl2br(esc($department->description)) : '<span class="text-muted fst-italic">No detailed description provided.</span>' ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100 border-slate-200">
                <div class="card-header p-3 px-md-4">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size:1.05rem;">
                        <i class="fas fa-id-badge text-primary me-2"></i>Administration Details
                    </h5>
                </div>
                <div class="card-body p-3 px-md-4">
                    <!-- Department Head -->
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border border-slate-100 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold" style="width:40px;height:40px;background:#e0e7ff;">
                            <?= esc($initials($headFullName)) ?>
                        </div>
                        <div class="min-w-0">
                            <div class="text-secondary small fw-semibold text-uppercase" style="font-size:0.68rem;letter-spacing:0.04em;"><?= lang('Departments.departmentHead') ?></div>
                            <div class="fw-bold text-dark text-truncate"><?= esc($headFullName) ?></div>
                            <?php if ($employeeHead && !empty($employeeHead->job_title)): ?>
                                <div class="text-muted small" style="font-size:0.75rem;"><?= esc($employeeHead->job_title) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Meta list -->
                    <dl class="row mb-0 small" style="font-size:0.83rem;">
                        <dt class="col-5 text-secondary fw-semibold py-1.5"><?= lang('Departments.createdBy') ?>:</dt>
                        <dd class="col-7 text-dark fw-medium py-1.5 mb-0 text-truncate"><?= esc($fullNameCreatedBy) ?></dd>

                        <dt class="col-5 text-secondary fw-semibold py-1.5"><?= lang('Departments.createdAt') ?>:</dt>
                        <dd class="col-7 text-dark fw-medium py-1.5 mb-0"><?= esc($department->created_at ? date('M j, Y H:i', strtotime($department->created_at)) : 'N/A') ?></dd>

                        <dt class="col-5 text-secondary fw-semibold py-1.5"><?= lang('Departments.updatedBy') ?>:</dt>
                        <dd class="col-7 text-dark fw-medium py-1.5 mb-0 text-truncate"><?= esc($fullNameUpdatedBy) ?></dd>

                        <dt class="col-5 text-secondary fw-semibold py-1.5">Updated At:</dt>
                        <dd class="col-7 text-dark fw-medium py-1.5 mb-0"><?= esc($department->updated_at ? date('M j, Y H:i', strtotime($department->updated_at)) : 'N/A') ?></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval & Audit History Table -->
    <div class="card border-slate-200">
        <div class="card-header p-3 px-md-4">
            <h5 class="fw-bold mb-0 text-dark" style="font-size:1.05rem;">
                <i class="fas fa-clock-rotate-left text-primary me-2"></i>Approval & Governance History
            </h5>
        </div>
        <div class="card-body p-3 px-md-4">
            <div class="table-responsive">
                <table id="departmentsApprovalHistory" class="table table-hover align-middle mb-0" style="width:100%;font-size:0.85rem;">
                    <thead class="table-light text-secondary border-bottom border-slate-200">
                        <tr>
                            <th class="ps-3 py-2 fw-semibold" style="width:40%;"><?= lang('Departments.comment') ?></th>
                            <th class="py-2 fw-semibold" style="width:25%;"><?= lang('Departments.actionBy') ?></th>
                            <th class="py-2 fw-semibold" style="width:15%;"><?= lang('Departments.actionAt') ?></th>
                            <th class="text-center pe-3 py-2 fw-semibold" style="width:20%;"><?= lang('Departments.approvalStatus') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-3 py-3">
                                <?php
                                if (!empty($department->approval_comment)) {
                                    echo htmlspecialchars($department->approval_comment);
                                } elseif (!empty($department->rejected_comment)) {
                                    echo htmlspecialchars($department->rejected_comment);
                                } elseif (!empty($department->revert_comment)) {
                                    echo htmlspecialchars($department->revert_comment);
                                } else {
                                    echo '<span class="text-muted">No comments recorded</span>';
                                }
                                ?>
                            </td>
                            <td class="py-3">
                                <?php
                                if (!empty($department->approval_comment) && !empty($fullNameApprovedBy)) {
                                    echo esc($fullNameApprovedBy);
                                } elseif (!empty($department->rejected_comment) && !empty($fullNameRejectedBy)) {
                                    echo esc($fullNameRejectedBy);
                                } elseif (!empty($department->revert_comment) && !empty($fullNameRevertedBy)) {
                                    echo esc($fullNameRevertedBy);
                                } else {
                                    echo '<span class="text-muted">N/A</span>';
                                }
                                ?>
                            </td>
                            <td class="py-3">
                                <?php
                                $dates = array_filter([
                                    !empty($department->approved_at) ? strtotime($department->approved_at) : null,
                                    !empty($department->rejected_at) ? strtotime($department->rejected_at) : null,
                                    !empty($department->revert_at) ? strtotime($department->revert_at) : null,
                                ]);
                                echo !empty($dates) ? esc(date('d/m/Y H:i', max($dates))) : '<span class="text-muted">N/A</span>';
                                ?>
                            </td>
                            <td class="text-center pe-3 py-3">
                                <span class="<?= esc($deptStatusBadge[0]) ?> rounded-pill px-3 py-1 fw-semibold">
                                    <?= esc($deptStatusBadge[1]) ?>
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
$(document).ready(function() {
    if ($.fn.DataTable && $('#departmentsApprovalHistory').length) {
        $('#departmentsApprovalHistory').DataTable({
            paging: false,
            searching: false,
            info: false
        });
    }
});
</script>

<?php $this->endSection() ?>