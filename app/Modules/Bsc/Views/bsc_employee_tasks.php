<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.dhtmlx.com/gantt/10.0/dhtmlxgantt.css">
<link rel="stylesheet" href="https://unpkg.com/cal-heatmap/dist/cal-heatmap.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style><?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/employee-tasks.css') ?></style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
    $tasks        = (array) ($tasks ?? []);
    $employeeName = (string) ($employeeName ?? 'Employee');
    $dataJson     = json_encode($tasks, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    $activityJson = json_encode((array) ($activity ?? []), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    $today        = date('Y-m-d');
    $nextWeek     = date('Y-m-d', strtotime('+7 days'));
?>

<x-page-head class="pt-2">
    <div class="row align-items-center  ew-employee-header">
        <div class="col min-w-0">
            <h2 class="bsc-headline mb-0"><?= lang('Bsc.balancedScorecards') ?></h2>
            <p>Plan your assigned work, break deliverables into clear steps, and set a schedule you can follow.</p>
        </div>
    </div>
</x-page-head>

<main class="bsc-employee-work" data-plan-save="<?= esc($taskPlanSaveUrl ?? '') ?>"
      data-plan-use-version="<?= esc($taskPlanUseVersionUrl ?? '') ?>"
      data-plan-submit="<?= esc($taskPlanSubmitUrl ?? '') ?>">

    <section class="ew-metrics" aria-label="My work summary">
        <article class="ew-metric"><span class="ew-metric-icon blue"><i class="fas fa-list-check" aria-hidden="true"></i></span><span><small>Assigned tasks</small><strong><?= (int) ($assignedCount ?? count($tasks)) ?></strong></span></article>
        <article class="ew-metric"><span class="ew-metric-icon cyan"><i class="fas fa-diagram-project" aria-hidden="true"></i></span><span><small>Breakdown tasks</small><strong data-breakdown-count><?= (int) ($breakdownCount ?? 0) ?></strong></span></article>
        <article class="ew-metric"><span class="ew-metric-icon green"><i class="fas fa-circle-check" aria-hidden="true"></i></span><span><small>Completed tasks</small><strong data-completed-count><?= (int) ($completedCount ?? 0) ?></strong></span></article>
    </section>

    <section class="ew-assigned-section" aria-labelledby="ewAssignmentsTitle">
        <div class="ew-section-title"><div><span class="ew-kicker">YOUR RESPONSIBILITIES</span><h2 id="ewAssignmentsTitle">Assigned tasks</h2><p>Build a practical plan for each item assigned to you.</p></div><div class="ew-assignment-section-tools"><span class="ew-section-count"><?= count($tasks) ?> tasks</span><button type="button" class="ew-outline-btn" data-overall-report><i class="fas fa-chart-line" aria-hidden="true"></i> Overall report</button></div></div>
        <div class="ew-assigned-list">
            <?php foreach ($tasks as $task): ?>
                <article class="ew-assignment" data-assignment-card="<?= (int) $task['assignmentId'] ?>">
                    <div class="ew-assignment-head">
                        <div class="ew-assignment-title">
                            <span class="ew-wbs-code"><?= esc((string) ($task['wbsCode'] ?: 'WBS')) ?></span>
                            <div class="ew-assignment-copy">
                                <h3><button type="button" class="ew-assignment-task-name" data-open-assignment><?= esc((string) ($task['taskDescription'] ?: 'Assigned task')) ?></button></h3>
                                <p><?= esc((string) ($task['measurementName'] ?? '')) ?><?= ! empty($task['corporateKpiName']) ? ' · ' . esc((string) $task['corporateKpiName']) : '' ?></p>
                            </div>
                        </div>
                        <div class="ew-card-tools">
                            <span class="ew-status-badge" data-plan-status></span>
                            <button type="button" class="ew-outline-btn" data-add-task data-assignment-id="<?= (int) $task['assignmentId'] ?>">
                                <i class="fas fa-plus" aria-hidden="true"></i> Add breakdown
                            </button>
                            <button type="button" class="ew-outline-btn" data-assignment-report data-assignment-id="<?= (int) $task['assignmentId'] ?>">
                                <i class="fas fa-chart-column" aria-hidden="true"></i> Show report
                            </button>
                        </div>
                    </div>
                    <div class="ew-assignment-meta">
                        <span><i class="fas fa-building" aria-hidden="true"></i> <?= esc((string) ($task['departmentName'] ?? '')) ?></span>
                        <span><i class="fas fa-sitemap" aria-hidden="true"></i> <?= esc((string) ($task['level'] ?? '')) ?></span>
                    </div>
                    <?php $initialProgress = max(0, min(100, (float) ($task['progressPct'] ?? 0))); ?>
                    <div class="ew-assignment-progress">
                        <div class="ew-assignment-progress-label"><span>Assigned task progress</span><strong data-assigned-progress><?= number_format($initialProgress, 0) ?>%</strong></div>
                        <div class="ew-assignment-progress-track" role="progressbar" aria-label="Assigned task progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= (int) round($initialProgress) ?>" data-assigned-progress-track><span data-assigned-progress-fill style="width: <?= $initialProgress ?>%"></span></div>
                    </div>
                    <div class="ew-plan-toolbar">
                        <div class="ew-version-controls">
                            <label class="ew-version-picker"><span>Plan version</span><select class="form-select form-select-sm" data-version-select aria-label="Choose a task plan version"></select></label>
                            <button type="button" class="ew-use-version-btn" data-use-version hidden><i class="fas fa-arrow-rotate-left" aria-hidden="true"></i> Use this version</button>
                        </div>
                        <span class="ew-dirty-state" data-dirty-state></span>
                    </div>
                    <div class="ew-tree-controls" data-tree-controls>
                        <span><i class="fas fa-sitemap" aria-hidden="true"></i> Breakdown tasks</span>
                        <div>
                            <button type="button" data-tree-toggle-all aria-expanded="true">Collapse all</button>
                        </div>
                    </div>
                    <div class="ew-subtask-list" data-task-list></div>
                    <div class="ew-plan-footer">
                        <div class="ew-plan-note" data-plan-note></div>
                        <div class="ew-plan-actions">
                            <button type="button" class="btn btn-light ew-save-btn" data-save-draft><i class="fas fa-floppy-disk" aria-hidden="true"></i> Save draft</button>
                            <button type="button" class="btn btn-primary ew-submit-btn" data-submit-plan><i class="fas fa-paper-plane" aria-hidden="true"></i> <?= ! empty($task['hasSupervisor']) ? 'Submit to supervisor' : 'Submit' ?></button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="ew-alerts" id="alerts-wrapper" aria-live="polite" aria-atomic="false"></div>
    <div class="d-none" data-alert-template><?= inline_alert('danger', '<span data-alert-message></span>') ?></div>

    <div class="ew-task-detail-backdrop" data-detail-backdrop hidden></div>
    <aside class="ew-task-detail" data-task-detail aria-labelledby="ewTaskDetailTitle" aria-hidden="true" hidden>
        <header class="ew-task-detail-head">
            <div><span class="ew-kicker" data-detail-kicker>TASK DETAILS</span><span class="ew-task-detail-version" data-detail-version></span></div>
            <button type="button" class="ew-icon-btn" data-detail-close aria-label="Close task details"><i class="fas fa-xmark" aria-hidden="true"></i></button>
        </header>
        <nav class="ew-detail-tabs" role="tablist" aria-label="Task panel">
            <button type="button" role="tab" id="ewDetailsTab" aria-controls="ewDetailsPane" aria-selected="true" data-detail-tab="details">Details</button>
            <button type="button" role="tab" id="ewReportTab" aria-controls="ewReportPane" aria-selected="false" data-detail-tab="report" disabled>Report</button>
        </nav>
        <div class="ew-task-detail-scroll" id="ewDetailsPane" data-detail-body role="tabpanel" aria-labelledby="ewDetailsTab"></div>
        <section class="ew-report-pane" id="ewReportPane" data-report-pane role="tabpanel" aria-labelledby="ewReportTab" hidden>
            <div class="ew-report-heading">
                <span class="ew-kicker">TASK REPORT</span>
                <h2 id="ewTaskReportTitle" data-report-task-title></h2>
                <div class="ew-report-meta"><span data-report-task-state></span><span data-report-task-schedule></span></div>
            </div>
            <div class="ew-report-controls" role="group" aria-label="Report view">
                <button type="button" class="ew-outline-btn is-active" data-report-view="chart" aria-pressed="true"><i class="fas fa-chart-gantt" aria-hidden="true"></i> Show chart</button>
                <button type="button" class="ew-outline-btn" data-report-view="heatmap" aria-pressed="false"><i class="fas fa-calendar-days" aria-hidden="true"></i> Show calendar heat map</button>
            </div>
            <div class="ew-report-chart" data-report-chart-view>
                <div class="ew-chart-toolbar">
                    <div class="ew-chart-hint"><span class="ew-chart-hint-icon"><i class="fas fa-hand-pointer" aria-hidden="true"></i></span><span><strong>Task schedule</strong><small>View this task and its breakdown. Drag bars while your draft is open.</small></span></div>
                    <div class="ew-gantt-controls">
                        <div class="ew-segmented" role="group" aria-label="Timeline scale">
                            <button type="button" data-gantt-scale="day">Day</button>
                            <button type="button" data-gantt-scale="week" class="is-active">Week</button>
                            <button type="button" data-gantt-scale="month">Month</button>
                        </div>
                        <button type="button" class="ew-icon-btn" data-gantt-today title="Show today's date" aria-label="Show today's date"><i class="fas fa-crosshairs" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div class="ew-gantt-frame">
                    <div id="ewGantt" class="ew-gantt" aria-label="Selected task Gantt chart"></div>
                    <div class="ew-gantt-empty" data-gantt-empty hidden><span><i class="fas fa-calendar-plus" aria-hidden="true"></i></span><strong>No scheduled task details</strong><p>Add breakdown tasks to build this timeline.</p></div>
                </div>
                <div class="ew-chart-foot"><span><i class="fas fa-arrows-left-right" aria-hidden="true"></i> Drag draft tasks to reschedule</span><span><i class="fas fa-sitemap" aria-hidden="true"></i> Includes child tasks</span></div>
            </div>
            <div class="ew-report-heatmap" data-report-heatmap-view hidden>
                <div class="ew-heatmap-heading"><div><strong>Task activity</strong><span>Progress, status, and task changes saved over the last 12 months</span></div><div class="ew-activity-legend" aria-label="Activity legend"><span>Less</span><i data-level="0"></i><i data-level="1"></i><i data-level="2"></i><i data-level="3"></i><i data-level="4"></i><span>More</span></div></div>
                <div class="ew-activity-scroll"><div id="ewTaskActivityHeatmap" class="ew-activity-heatmap" aria-label="Selected task activity calendar"></div></div>
                <div class="ew-task-activity-details" data-task-activity-details aria-live="polite"></div>
            </div>
        </section>
        <footer class="ew-task-detail-footer">
            <button type="button" class="ew-outline-btn" data-detail-add-subtask><i class="fas fa-plus" aria-hidden="true"></i> Add subtask</button>
        </footer>
    </aside>

    <?= $this->include('App\Modules\Bsc\Views\partials\_employee_task_breakdown_modal', ['tasks' => $tasks, 'today' => $today, 'nextWeek' => $nextWeek]) ?>

    <div class="modal fade ew-report-modal" id="ewAssignmentReportsModal" tabindex="-1" aria-hidden="true" aria-labelledby="ewAssignmentReportsTitle">
        <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-lg-down">
            <div class="modal-content">
                <div class="modal-header">
                    <div><span class="ew-kicker">WORK REPORTS</span><h2 id="ewAssignmentReportsTitle" data-dashboard-report-title>Overall report</h2><p data-dashboard-report-copy>Review scheduled work and saved changes across your assignments.</p></div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close reports"></button>
                </div>
                <div class="modal-body ew-report-modal-body">
                    <div class="ew-report-overall-heatmap" data-overall-report-heatmap hidden>
                        <div class="ew-dashboard-report-heading"><div><span class="ew-kicker">ACTIVITY</span><h3>Calendar heatmap</h3><p>Progress, status, and task changes saved across all assigned measurements.</p></div><div class="ew-activity-legend" aria-label="Activity legend"><span>Less</span><i data-level="0"></i><i data-level="1"></i><i data-level="2"></i><i data-level="3"></i><i data-level="4"></i><span>More</span></div></div>
                        <div class="ew-activity-scroll"><div id="ewOverallReportHeatmap" class="ew-activity-heatmap" aria-label="Overall task activity calendar"></div></div>
                        <div class="ew-task-activity-details" data-dashboard-activity-details="overall"></div>
                    </div>
                    <div class="ew-dashboard-report-list" data-dashboard-report-list></div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>window.BSC_EMPLOYEE_TASKS = <?= $dataJson ?: '[]' ?>; window.BSC_TASK_ACTIVITY = <?= $activityJson ?: '[]' ?>;</script>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script src="https://cdn.dhtmlx.com/gantt/10.0/dhtmlxgantt.js"></script>
<script src="https://unpkg.com/cal-heatmap"></script>
<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://unpkg.com/cal-heatmap/dist/plugins/Tooltip.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script><?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/employee-tasks.js') ?></script>
<?php $this->endSection() ?>
