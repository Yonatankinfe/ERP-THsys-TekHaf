<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.dhtmlx.com/gantt/10.0/dhtmlxgantt.css">
<style><?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/employee-tasks.css') ?></style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
    $tasks        = (array) ($tasks ?? []);
    $employeeName = (string) ($employeeName ?? 'Employee');
    $dataJson     = json_encode($tasks, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    $today        = date('Y-m-d');
    $nextWeek     = date('Y-m-d', strtotime('+7 days'));
?>
<main class="bsc-employee-work" data-plan-save="<?= esc($taskPlanSaveUrl ?? '') ?>"
      data-plan-use-version="<?= esc($taskPlanUseVersionUrl ?? '') ?>"
      data-plan-submit="<?= esc($taskPlanSubmitUrl ?? '') ?>">
    <section class="ew-hero">
        <div class="ew-hero-copy">
            <div class="ew-eyebrow"><span class="ew-eyebrow-dot"></span> EMPLOYEE SCORECARD <span class="ew-eyebrow-rule"></span> MY PLAN</div>
            <h1>My BSC work</h1>
            <p>Plan your assigned work, break deliverables into clear steps, and set a schedule you can follow.</p>
            <div class="ew-person">
                <span class="ew-avatar"><i class="fas fa-user" aria-hidden="true"></i></span>
                <span class="ew-person-details">
                    <strong><?= esc($employeeName) ?></strong>
                    <span class="ew-person-meta">
                        <?php if (! empty($jobTitle)): ?><span><i class="fas fa-briefcase" aria-hidden="true"></i><?= esc((string) $jobTitle) ?></span><?php endif; ?>
                        <?php if (! empty($employeeCode)): ?><span><i class="fas fa-id-badge" aria-hidden="true"></i><?= esc((string) $employeeCode) ?></span><?php endif; ?>
                    </span>
                </span>
            </div>
        </div>
        <div class="ew-hero-action">
            <a href="<?= esc($bscHomeUrl ?? site_url(ADMIN_AREA . '/bsc/')) ?>" class="ew-quiet-link"><i class="fas fa-arrow-left" aria-hidden="true"></i> BSC overview</a>
            <?php if ((int) ($supervisorSubmissionCount ?? 0) > 0): ?>
                <a href="<?= esc($supervisorInboxUrl ?? '') ?>" class="ew-hero-note"><i class="fas fa-inbox" aria-hidden="true"></i> Supervisor inbox <strong><?= (int) $supervisorSubmissionCount ?></strong></a>
            <?php endif; ?>
            <span class="ew-hero-note"><i class="fas fa-lock" aria-hidden="true"></i> Submitted plans are locked</span>
        </div>
    </section>

    <section class="ew-metrics" aria-label="My work summary">
        <article class="ew-metric"><span class="ew-metric-icon blue"><i class="fas fa-list-check" aria-hidden="true"></i></span><span><small>Assigned tasks</small><strong><?= (int) ($assignedCount ?? count($tasks)) ?></strong></span></article>
        <article class="ew-metric"><span class="ew-metric-icon cyan"><i class="fas fa-diagram-project" aria-hidden="true"></i></span><span><small>Breakdown tasks</small><strong data-breakdown-count><?= (int) ($breakdownCount ?? 0) ?></strong></span></article>
        <article class="ew-metric"><span class="ew-metric-icon green"><i class="fas fa-circle-check" aria-hidden="true"></i></span><span><small>Completed tasks</small><strong data-completed-count><?= (int) ($completedCount ?? 0) ?></strong></span></article>
    </section>

    <section class="ew-panel ew-gantt-panel" aria-labelledby="ewChartTitle">
        <div class="ew-panel-head">
            <div class="ew-panel-copy"><span class="ew-kicker">PLAN AT A GLANCE</span><h2 id="ewChartTitle">Task timeline</h2><p>See how your subtasks fit together and adjust dates while your plan is a draft.</p></div>
            <div class="ew-chart-actions">
                <button type="button" class="ew-outline-btn" data-chart-toggle aria-expanded="false" aria-controls="ewChartPanel">
                    <i class="fas fa-chart-gantt" aria-hidden="true"></i><span>Show chart</span>
                </button>
            </div>
        </div>
        <div id="ewChartPanel" class="ew-chart-panel" data-chart-panel hidden>
            <div class="ew-chart-toolbar">
                <div class="ew-chart-hint"><span class="ew-chart-hint-icon"><i class="fas fa-hand-pointer" aria-hidden="true"></i></span><span><strong>Interactive schedule</strong><small>Drag a bar to adjust dates. Double-click a task to edit its details.</small></span></div>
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
                <div id="ewGantt" class="ew-gantt" aria-label="Employee task Gantt chart"></div>
                <div class="ew-gantt-empty" data-gantt-empty>
                    <span><i class="fas fa-calendar-plus" aria-hidden="true"></i></span>
                    <strong>Your timeline starts with a plan</strong>
                    <p>Add breakdown tasks, then save a draft to build your schedule.</p>
                    <button type="button" class="ew-text-btn" data-first-task>Add your first breakdown <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                </div>
            </div>
            <div class="ew-chart-foot"><span><i class="fas fa-arrows-left-right" aria-hidden="true"></i> Drag draft tasks to reschedule</span><span><i class="fas fa-sitemap" aria-hidden="true"></i> Expand and collapse parent tasks</span></div>
        </div>
    </section>

    <section class="ew-assigned-section" aria-labelledby="ewAssignmentsTitle">
        <div class="ew-section-title"><div><span class="ew-kicker">YOUR RESPONSIBILITIES</span><h2 id="ewAssignmentsTitle">Assigned tasks</h2><p>Build a practical plan for each item assigned to you.</p></div><span class="ew-section-count"><?= count($tasks) ?> tasks</span></div>
        <div class="ew-assigned-list">
            <?php foreach ($tasks as $task): ?>
                <article class="ew-assignment" data-assignment-card="<?= (int) $task['assignmentId'] ?>">
                    <div class="ew-assignment-head">
                        <div class="ew-assignment-title">
                            <span class="ew-wbs-code"><?= esc((string) ($task['wbsCode'] ?: 'WBS')) ?></span>
                            <div class="ew-assignment-copy">
                                <h3><?= esc((string) ($task['taskDescription'] ?: 'Assigned task')) ?></h3>
                                <p><?= esc((string) ($task['measurementName'] ?? '')) ?><?= ! empty($task['corporateKpiName']) ? ' · ' . esc((string) $task['corporateKpiName']) : '' ?></p>
                            </div>
                        </div>
                        <div class="ew-card-tools">
                            <span class="ew-status-badge" data-plan-status></span>
                            <button type="button" class="ew-outline-btn" data-add-task data-assignment-id="<?= (int) $task['assignmentId'] ?>">
                                <i class="fas fa-plus" aria-hidden="true"></i> Add breakdown
                            </button>
                        </div>
                    </div>
                    <div class="ew-assignment-meta">
                        <span><i class="fas fa-building" aria-hidden="true"></i> <?= esc((string) ($task['departmentName'] ?? '')) ?></span>
                        <span><i class="fas fa-sitemap" aria-hidden="true"></i> <?= esc((string) ($task['level'] ?? '')) ?></span>
                        <span><i class="fas fa-chart-line" aria-hidden="true"></i> <?= number_format((float) ($task['progressPct'] ?? 0), 0) ?>% assigned task progress</span>
                    </div>
                    <div class="ew-plan-toolbar">
                        <div class="ew-version-controls">
                            <label class="ew-version-picker"><span>Plan version</span><select class="form-select form-select-sm" data-version-select aria-label="Choose a task plan version"></select></label>
                            <button type="button" class="ew-use-version-btn" data-use-version hidden><i class="fas fa-arrow-rotate-left" aria-hidden="true"></i> Use this version</button>
                        </div>
                        <span class="ew-dirty-state" data-dirty-state></span>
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

    <div class="modal fade ew-modal" id="ewBreakdownModal" tabindex="-1" aria-hidden="true" aria-labelledby="ewBreakdownTitle">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div><span class="ew-kicker">TASK BREAKDOWN</span><h2 id="ewBreakdownTitle">Add a breakdown task</h2><p data-modal-subtitle>Set the deliverable, plan the time, and explain your estimate.</p></div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="ewBreakdownForm" novalidate>
                    <?= csrf_field() ?>
                    <div class="modal-body">
                        <div class="ew-form-alert" data-form-alert role="alert" hidden></div>
                        <div class="ew-form-grid">
                            <label class="ew-form-field ew-full"><span>Assigned BSC task <b>*</b></span>
                                <select name="employee_kpi_id" required>
                                    <option value="">Choose an assigned task</option>
                                    <?php foreach ($tasks as $task): ?>
                                        <option value="<?= (int) $task['assignmentId'] ?>"><?= esc((string) $task['wbsCode']) ?> · <?= esc((string) $task['taskDescription']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label class="ew-form-field ew-full"><span>Parent task</span>
                                <select name="parent_id" data-parent-select><option value="">Main assigned task</option></select>
                                <small>Choose any task as the parent to keep building your breakdown at any depth.</small>
                            </label>
                            <label class="ew-form-field ew-full"><span>Task title <b>*</b></span><input name="title" maxlength="191" required placeholder="e.g. Prepare the monthly service report"></label>
                            <label class="ew-form-field ew-full"><span>What will you deliver?</span><textarea name="description" rows="3" maxlength="5000" placeholder="Describe the work and the expected result"></textarea></label>
                            <label class="ew-form-field"><span>Planned start <b>*</b></span><input type="date" name="planned_start" value="<?= esc($today) ?>" required></label>
                            <label class="ew-form-field"><span>Planned finish <b>*</b></span><input type="date" name="planned_end" value="<?= esc($nextWeek) ?>" required></label>
                            <label class="ew-form-field"><span>Planned time (hours) <b>*</b></span><input type="number" name="estimated_hours" min="0.25" max="999999" step="0.25" placeholder="e.g. 4" required></label>
                            <label class="ew-form-field"><span>Progress (%)</span><input type="number" name="progress_pct" min="0" max="100" step="1" value="0"></label>
                            <label class="ew-form-field ew-full"><span>Reason for this plan <b>*</b></span><textarea name="reason" rows="3" maxlength="5000" required placeholder="Why is this step needed, and how did you estimate the time?"></textarea></label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light ew-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary ew-primary-btn" data-save-breakdown><i class="fas fa-check" aria-hidden="true"></i> Add task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<script>window.BSC_EMPLOYEE_TASKS = <?= $dataJson ?: '[]' ?>;</script>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script src="https://cdn.dhtmlx.com/gantt/10.0/dhtmlxgantt.js"></script>
<script><?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/employee-tasks.js') ?></script>
<?php $this->endSection() ?>
