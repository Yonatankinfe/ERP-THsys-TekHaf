<?php
    $tasks = (array) ($tasks ?? []);
    $today = (string) ($today ?? date('Y-m-d'));
    $nextWeek = (string) ($nextWeek ?? date('Y-m-d', strtotime('+7 days')));
?>
<div class="modal fade ew-modal" id="ewBreakdownModal" tabindex="-1" aria-hidden="true" aria-labelledby="ewBreakdownTitle">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="ew-modal-heading">
                    <span class="ew-modal-icon" aria-hidden="true"><i class="fas fa-diagram-project"></i></span>
                    <div><span class="ew-kicker">TASK BREAKDOWN</span><h2 id="ewBreakdownTitle">Add a breakdown task</h2><p data-modal-subtitle>Choose a cadence, schedule its dates, and explain your plan.</p></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="ewBreakdownForm" novalidate>
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="ew-form-alert" data-form-alert role="alert" hidden></div>
                    <div class="ew-form-grid ew-form-card">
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
                        <label class="ew-form-field"><span>Task schedule <b>*</b></span><select name="task_type" data-task-type required><option value="daily">Daily</option><option value="weekly">Weekly</option><option value="monthly">Monthly</option><option value="quarterly">Quarterly</option></select></label>
                        <div class="ew-period-control ew-full" data-plan-dates>
                            <div class="ew-period-pair ew-plan-date-pair">
                                <label class="ew-form-field"><span>Planned start <b>*</b></span><input type="text" name="planned_start" class="ew-date-input" data-plan-date="start" value="<?= esc($today) ?>" placeholder="Select a date" required></label>
                                <label class="ew-form-field"><span>Planned finish <b>*</b></span><input type="text" name="planned_end" class="ew-date-input" data-plan-date="end" value="<?= esc($nextWeek) ?>" placeholder="Select a date" required></label>
                            </div>
                            <small class="ew-date-range-note">The selected schedule type does not restrict the dates you choose.</small>
                        </div>
                        <label class="ew-form-field" data-daily-hours><span>Planned time (hours) <b>*</b></span><input type="number" name="estimated_hours" min="0.25" max="999999" step="0.25" placeholder="e.g. 4"></label>
                        <label class="ew-form-field"><span>Progress (%)</span><input type="number" name="progress_pct" min="0" max="100" step="1" value="0"></label>
                        <label class="ew-form-field ew-full"><span>Reason for this plan <b>*</b></span><textarea name="reason" rows="3" maxlength="5000" required placeholder="Why is this step needed, and how will you complete it on this schedule?"></textarea></label>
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
