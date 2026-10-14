<?php
/**
 * Edit ONE WBS task — htmx modal fragment (Employee assignment).
 *
 * Expected variables: $updateUrl, $task, $deptKpiId, $measurement, $employees
 */
 $updateUrl = (string) ($updateUrl ?? '');
 $task      = (array) ($task ?? []);
 $deptKpiId = (int) ($deptKpiId ?? 0);
 $m         = (array) ($measurement ?? []);
 $employees = (array) ($employees ?? []);

 $wbsCode  = (string) ($task['wbs_code'] ?? ($task['wbsCode'] ?? ''));
 $level    = (string) ($task['level'] ?? 'Month Task');
 $status   = (string) ($task['status'] ?? 'On Track');
 $taskDesc = (string) ($task['task_description'] ?? ($task['taskDescription'] ?? ''));
 $empId    = (int) ($task['employee_id'] ?? ($task['employeeId'] ?? 0));
 $role     = (string) ($task['role'] ?? '');
 $sysMod   = (string) ($task['system_module'] ?? ($task['systemModule'] ?? ''));
 $month    = (string) ($task['month'] ?? 'M1');
 $week     = (string) ($task['week'] ?? 'W1');
 $workDays = (int) ($task['working_days'] ?? ($task['workingDays'] ?? 5));

 $num = static function ($v): string {
    $v = (float) $v;
    return $v == floor($v) ? number_format($v) : rtrim(rtrim(number_format($v, 2), '0'), '.');
};
 $weight   = $num($task['weight'] ?? 0);
 $baseline = $num($task['baseline_pct'] ?? 0);
 $target   = $num($task['target_pct'] ?? 100);
 $actual   = $num($task['actual_pct'] ?? 0);
 $progress = $num($task['progress_pct'] ?? 0);
 $variance = (float) ($task['variance_pct'] ?? ($task['variancePct'] ?? 0));

 $srcMin  = (string) ($task['source_minutes'] ?? ($task['sourceMinutes'] ?? ''));
 $note    = (string) ($task['reported_baseline_notes'] ?? ($task['reportedBaselineNotes'] ?? ''));
?>
<div class="modal fade dkm-modal ea-modal" id="eaTaskEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header dkm-header">
                <div class="dkm-header-left">
                    <span class="dkm-header-ic"><i class="fas fa-pen-to-square"></i></span>
                    <div class="min-w-0">
                        <h5 class="modal-title">Edit WBS task</h5>
                        <div class="dkm-header-sub">
                            <strong>WBS <?= esc($wbsCode) ?></strong> · <?= esc((string) ($m['name'] ?? '')) ?>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form class="ea-form dkm-form" hx-post="<?= esc($updateUrl) ?>"
                  hx-target="#eaModalResponse" hx-swap="innerHTML"
                  hx-indicator="#eaSpinner">
                <?= csrf_field() ?>
                <input type="hidden" name="task_id" value="<?= (int) ($task['id'] ?? $task['taskId'] ?? 0) ?>">
                <input type="hidden" name="variance_pct" id="ea_variance_pct" value="<?= esc($num($variance)) ?>">

                <!-- Removed from the UI, but kept in the POST so the server's
                     defaults don't wipe existing values on update. -->
                <input type="hidden" name="role" value="<?= esc($role) ?>">
                <input type="hidden" name="system_module" value="<?= esc($sysMod !== '' ? $sysMod : 'TEKHAF') ?>">
                <input type="hidden" name="source_minutes" value="<?= esc($srcMin) ?>">

                <div class="modal-body">
                    <div id="eaModalResponse" class="dkm-response"></div>

                    <div class="dkm-rows">
                        <div class="dkm-row">
                            <div class="dkm-row-head">
                                <span class="dkm-row-badge"><i class="fas fa-diagram-project"></i></span>
                                <span class="dkm-row-title"><?= esc($taskDesc) ?></span>
                            </div>

                            <div class="ea-grid">
                                <div class="dkm-field">
                                    <label>WBS code *</label>
                                    <input type="text" name="wbs_code" maxlength="50" required
                                           value="<?= esc($wbsCode) ?>" autocomplete="off">
                                </div>
                                <div class="dkm-field">
                                    <label>Level *</label>
                                    <select name="level">
                                        <?php foreach (['Program', 'Activity', 'Month Task', 'Week Task'] as $lv): ?>
                                            <option value="<?= $lv ?>"<?= $level === $lv ? ' selected' : '' ?>><?= $lv ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="dkm-field">
                                    <label>Status</label>
                                    <select name="status">
                                        <?php foreach (['On Track', 'Completed', 'Behind', 'At Risk'] as $st): ?>
                                            <option value="<?= $st ?>"<?= $status === $st ? ' selected' : '' ?>><?= $st ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="dkm-field">
                                    <label>Month</label>
                                    <select name="month">
                                        <?php for ($i = 1; $i <= 12; $i++): ?>
                                            <option value="M<?= $i ?>"<?= $month === 'M' . $i ? ' selected' : '' ?>>M<?= $i ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="dkm-field">
                                    <label>Week</label>
                                    <select name="week">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <option value="W<?= $i ?>"<?= $week === 'W' . $i ? ' selected' : '' ?>>W<?= $i ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="dkm-field">
                                    <label>Working days</label>
                                    <input type="number" name="working_days" min="0" max="365" value="<?= $workDays ?>">
                                </div>

                                <div class="dkm-field ea-col-owner">
                                    <label>Owner / employee *</label>
                                    <select name="employee_id" data-ea-emp-select>
                                        <option value="" hidden></option>
                                        <?php foreach ($employees as $emp): ?>
                                            <option value="<?= (int) $emp['id'] ?>"<?= $empId === (int) $emp['id'] ? ' selected' : '' ?>>
                                                <?= esc($emp['name']) ?><?= ! empty($emp['code']) ? ' (' . esc($emp['code']) . ')' : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="dkm-field ea-col-desc">
                                    <label>Task / sub-task description *</label>
                                    <textarea name="task_description" maxlength="500" required><?= esc($taskDesc) ?></textarea>
                                </div>

                                <div class="dkm-field">
                                    <label>Weight (%) *</label>
                                    <input type="number" name="weight" value="<?= esc($weight) ?>" min="0" max="100" step="0.01" required>
                                </div>
                                <div class="dkm-field">
                                    <label>Baseline %</label>
                                    <input type="number" name="baseline_pct" value="<?= esc($baseline) ?>" min="0" max="100" step="0.01">
                                </div>
                                <div class="dkm-field">
                                    <label>Target % *</label>
                                    <input type="number" name="target_pct" id="ea_target_pct" value="<?= esc($target) ?>" min="0" max="1000" step="0.01" required>
                                </div>
                                <div class="dkm-field">
                                    <label>Actual % *</label>
                                    <input type="number" name="actual_pct" id="ea_actual_pct" value="<?= esc($actual) ?>" min="0" max="1000" step="0.01" required>
                                </div>
                                <div class="dkm-field">
                                    <label>Progress %</label>
                                    <input type="number" name="progress_pct" value="<?= esc($progress) ?>" min="0" max="100" step="0.01">
                                </div>
                                <div class="dkm-field">
                                    <label>Variance</label>
                                    <div class="ea-live-var-pill <?= $variance >= 0 ? 'pos' : 'neg' ?>" id="ea_var_display">
                                        <?= $variance > 0 ? '+' : '' ?><?= esc($num($variance)) ?>%
                                    </div>
                                </div>

                                <div class="dkm-field ea-col-note">
                                    <label>Summary note</label>
                                    <textarea name="reported_baseline_notes" maxlength="500"
                                              placeholder="Add a short summary note for this task."><?= esc($note) ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer dkm-footer">
                    <button type="submit" class="dkm-save-btn" data-ea-save>
                        <i class="fas fa-floppy-disk"></i><span>Save changes</span>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        var el = document.getElementById('eaTaskEditModal');
        if (!el) { return; }
        window.eaOpenModal && window.eaOpenModal(el);
        window.eaInitVarianceCalc && window.eaInitVarianceCalc(el);   // ← the missing call
        window.eaInitEmpSelect && window.eaInitEmpSelect(el);
    })();
</script>
