<?php
/**
 * Interactive WBS Tasks List for ONE department measurement.
 *
 * Rendered inside <div id="ea-tasks-{deptKpiId}"> and swapped out-of-band (hx-swap-oob)
 * by the controller after each create / edit / delete modal save with ZERO full page reload.
 *
 * Expected variables:
 *   $deptKpiId, $measurement, $assignments, $periods, $isPublished,
 *   $modalUrl, $editBaseUrl, $deleteBaseUrl
 */
 $deptKpiId   = (int) ($deptKpiId ?? 0);
 $m           = (array) ($measurement ?? []);
 $assignments = (array) ($assignments ?? []);
 $periods     = (array) ($periods ?? []);
 $isPublished = ! empty($isPublished);
 $modalUrl    = (string) ($modalUrl ?? '');
 $editBase    = (string) ($editBaseUrl ?? '');
 $deleteBase  = (string) ($deleteBaseUrl ?? '');

 $fmt = static function ($n): string {
    if ($n === null || $n === '' || ! is_numeric($n)) {
        return '0';
    }
    $n = (float) $n;
    return $n == floor($n) ? number_format($n) : rtrim(rtrim(number_format($n, 2), '0'), '.');
};

$levelBadgeCls = static fn (string $l): string => match ($l) {
    'Program'   => 'bg-purple-subtle text-purple',
    'Activity'  => 'bg-indigo-subtle text-indigo',
    'Week Task' => 'bg-cyan-subtle text-cyan',
    default     => 'bg-blue-subtle text-blue',
};

$statusBadgeCls = static fn (string $s): string => match ($s) {
    'Completed' => 'eat-badge-completed',
    'Behind'    => 'eat-badge-behind',
    'At Risk'   => 'eat-badge-atrisk',
    default     => 'eat-badge-ontrack',
};

$calcWeight = 0.0;
foreach ($assignments as $a) {
    $calcWeight += (float) ($a['weight'] ?? 0);
}
?>
<div class="ea-tasks-container" data-measurement-tasks="<?= $deptKpiId ?>">

    <?php if ($assignments === []): ?>
        <div class="eat-empty-state">
            <div class="eat-empty-icon">
                <i class="fas fa-folder-tree"></i>
            </div>
            <div class="eat-empty-title">No WBS tasks or employees assigned to this measurement</div>
            <p class="eat-empty-sub mb-3">Assign employee owners, work breakdown structure tasks, timeline, and quarterly commitments.</p>
            <?php if (! $isPublished): ?>
                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm"
                        hx-get="<?= esc($modalUrl) ?>"
                        hx-target="#modals-container"
                        hx-swap="innerHTML"
                        hx-indicator="#eaSpinner">
                    <i class="fas fa-plus me-1"></i> Add the first WBS task
                </button>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="eat-tasks-grid">
            <?php foreach ($assignments as $a): ?>
                <?php
                $tId        = (int) ($a['id'] ?? 0);
                $wbsCode    = (string) ($a['wbsCode'] ?? ($a['wbs_code'] ?? ''));
                $level      = (string) ($a['level'] ?? 'Month Task');
                $taskDesc   = (string) ($a['taskDescription'] ?? ($a['task_description'] ?? ''));
                $status     = (string) ($a['status'] ?? 'On Track');
                $empName    = (string) ($a['employeeName'] ?? ($a['employee_name'] ?? 'Unassigned'));
                $empCode    = (string) ($a['employeeCode'] ?? ($a['employee_code'] ?? ''));
                $role       = (string) ($a['role'] ?? '');
                $sysMod     = (string) ($a['systemModule'] ?? ($a['system_module'] ?? 'TEKHAF'));
                $month      = (string) ($a['month'] ?? 'M1');
                $week       = (string) ($a['week'] ?? 'W1');
                $workDays   = (int) ($a['workingDays'] ?? ($a['working_days'] ?? 0));
                $weight     = (float) ($a['weight'] ?? 0);
                $baseline   = (float) ($a['baselinePct'] ?? ($a['baseline_pct'] ?? 0));
                $target     = (float) ($a['targetPct'] ?? ($a['target_pct'] ?? 100));
                $actual     = (float) ($a['actualPct'] ?? ($a['actual_pct'] ?? 0));
                $progress   = (float) ($a['progressPct'] ?? ($a['progress_pct'] ?? 0));
                $variance   = (float) ($a['variancePct'] ?? ($a['variance_pct'] ?? ($actual - $target)));
                $srcMin     = (string) ($a['sourceMinutes'] ?? ($a['source_minutes'] ?? ''));
                $baseNotes  = (string) ($a['reportedBaselineNotes'] ?? ($a['reported_baseline_notes'] ?? ''));
                $targets    = (array) ($a['targets'] ?? []);
                ?>
                <div class="eat-card" data-task-id="<?= $tId ?>" data-status="<?= esc($status) ?>" data-level="<?= esc($level) ?>">
                    <!-- Card Top Header -->
                    <div class="eat-card-header">
                        <div class="d-flex align-items-center gap-2 flex-wrap min-w-0">
                            <span class="eat-wbs-code" title="WBS code"><?= esc($wbsCode !== '' ? $wbsCode : '—') ?></span>
                            <span class="eat-level-tag <?= esc($levelBadgeCls($level)) ?>"><?= esc($level) ?></span>
                            <span class="eat-status-badge <?= esc($statusBadgeCls($status)) ?>">
                                <i class="fas fa-circle fa-2xs me-1"></i><?= esc($status) ?>
                            </span>
                        </div>

                        <?php if (! $isPublished && $tId > 0): ?>
                            <div class="eat-actions">
                                <button type="button" class="btn btn-sm btn-outline-secondary eat-act-btn"
                                        title="Edit WBS task"
                                        hx-get="<?= esc($editBase . '/' . $tId) ?>"
                                        hx-target="#modals-container"
                                        hx-swap="innerHTML"
                                        hx-indicator="#eaSpinner">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger eat-act-btn is-danger"
                                        title="Delete WBS task"
                                        hx-get="<?= esc($deleteBase . '/' . $tId) ?>"
                                        hx-target="#modals-container"
                                        hx-swap="innerHTML"
                                        hx-indicator="#eaSpinner">
                                    <i class="fas fa-trash-can"></i>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Task Description -->
                    <div class="eat-desc mb-2">
                        <?= esc($taskDesc) ?>
                    </div>

                    <!-- Owner, Role, Module & Schedule -->
                    <div class="eat-meta-row mb-3">
                        <div class="eat-owner-pill">
                            <i class="fas fa-user-check text-primary"></i>
                            <span class="fw-semibold text-dark"><?= esc($empName) ?></span>
                            <?php if ($empCode !== ''): ?>
                                <span class="eat-sub-code">(<?= esc($empCode) ?>)</span>
                            <?php endif; ?>
                        </div>

                        <?php if ($role !== ''): ?>
                            <span class="eat-meta-chip"><i class="fas fa-briefcase me-1 text-muted"></i><?= esc($role) ?></span>
                        <?php endif; ?>

                        <span class="eat-meta-chip"><i class="fas fa-cube me-1 text-muted"></i><?= esc($sysMod) ?></span>
                        <span class="eat-meta-chip"><i class="fas fa-calendar me-1 text-muted"></i><?= esc($month) ?> · <?= esc($week) ?> (<?= $workDays ?>d)</span>
                    </div>

                    <!-- Metrics Performance Strip -->
                    <div class="eat-metrics-strip">
                        <div class="eat-m-item">
                            <span class="eat-m-lbl">Weight</span>
                            <span class="eat-m-val fw-bold text-dark"><?= esc($fmt($weight)) ?>%</span>
                        </div>
                        <div class="eat-m-item">
                            <span class="eat-m-lbl">Baseline</span>
                            <span class="eat-m-val"><?= esc($fmt($baseline)) ?>%</span>
                        </div>
                        <div class="eat-m-item">
                            <span class="eat-m-lbl">Target</span>
                            <span class="eat-m-val fw-semibold"><?= esc($fmt($target)) ?>%</span>
                        </div>
                        <div class="eat-m-item">
                            <span class="eat-m-lbl">Actual</span>
                            <span class="eat-m-val fw-semibold"><?= esc($fmt($actual)) ?>%</span>
                        </div>
                        <div class="eat-m-item">
                            <span class="eat-m-lbl">Progress</span>
                            <span class="eat-m-val"><?= esc($fmt($progress)) ?>%</span>
                        </div>
                        <div class="eat-m-item">
                            <span class="eat-m-lbl">Variance</span>
                            <span class="eat-var-pill <?= $variance >= 0 ? 'pos' : 'neg' ?>">
                                <?= $variance > 0 ? '+' : '' ?><?= esc($fmt($variance)) ?>%
                            </span>
                        </div>
                    </div>

                    <!-- Additional Details / Commitments (Expandable) -->
                    <?php if ($srcMin !== '' || $baseNotes !== '' || ($periods !== [] && $targets !== [])): ?>
                        <div class="eat-details-accordion mt-2">
                            <button class="eat-details-toggle" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#eat_det_<?= $tId ?>" aria-expanded="false">
                                <span><i class="fas fa-sliders me-1"></i> More details &amp; quarterly targets</span>
                                <i class="fas fa-chevron-down eat-chev"></i>
                            </button>
                            <div class="collapse eat-details-body" id="eat_det_<?= $tId ?>">
                                <?php if ($srcMin !== ''): ?>
                                    <div class="eat-det-line">
                                        <span class="eat-det-lbl"><i class="fas fa-file-lines me-1"></i> Source ref:</span>
                                        <span class="eat-det-val"><?= esc($srcMin) ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if ($baseNotes !== ''): ?>
                                    <div class="eat-det-line">
                                        <span class="eat-det-lbl"><i class="fas fa-note-sticky me-1"></i> Baseline notes:</span>
                                        <span class="eat-det-val"><?= esc($baseNotes) ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if ($periods !== [] && $targets !== []): ?>
                                    <div class="eat-q-targets mt-2">
                                        <span class="eat-det-lbl d-block mb-1"><i class="fas fa-calendar-check me-1"></i> Quarterly commitments:</span>
                                        <div class="eat-q-grid">
                                            <?php foreach ($periods as $p): ?>
                                                <?php $qv = (string) ($targets[(int) $p['id']] ?? ''); ?>
                                                <div class="eat-q-box">
                                                    <span class="eat-q-name"><?= esc((string) ($p['name'] ?? '')) ?></span>
                                                    <span class="eat-q-val"><?= $qv !== '' ? esc($qv) : '—' ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="eat-footer-bar mt-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="eat-weight-summary <?= abs($calcWeight - 100) < 0.05 ? 'ok' : 'warn' ?>">
                <i class="fas fa-scale-balanced me-1"></i> Total task weight: <strong><?= esc($fmt($calcWeight)) ?>%</strong>
                <span class="text-muted ms-1">(<?= count($assignments) ?> task<?= count($assignments) === 1 ? '' : 's' ?>)</span>
            </div>

            <?php if (! $isPublished): ?>
                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                        hx-get="<?= esc($modalUrl) ?>"
                        hx-target="#modals-container"
                        hx-swap="innerHTML"
                        hx-indicator="#eaSpinner">
                    <i class="fas fa-plus me-1"></i> Add another WBS task
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>
