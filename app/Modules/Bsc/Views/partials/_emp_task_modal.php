<?php
/**
 * Batch-add WBS tasks — HTMX modal fragment for employee assignment.
 * Rows are cloned client-side and saved together in one request.
 *
 * Expected variables: $storeUrl, $deptKpiId, $measurement, $employees
 */
 $storeUrl  = (string) ($storeUrl ?? '');
 $deptKpiId = (int) ($deptKpiId ?? 0);
 $m         = (array) ($measurement ?? []);
 $employees = (array) ($employees ?? []);
?>
<div class="modal fade dkm-modal ea-modal" id="eaTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header dkm-header">
                <div class="dkm-header-left">
                    <span class="dkm-header-ic"><i class="fas fa-diagram-project"></i></span>
                    <div class="min-w-0">
                        <h5 class="modal-title">Add WBS tasks</h5>
                        <div class="dkm-header-sub">
                            <strong><?= esc((string) ($m['name'] ?? '')) ?></strong>
                            <?= ! empty($m['corporateKpiName']) ? ' · ' . esc((string) $m['corporateKpiName']) : '' ?>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form class="ea-form dkm-form" hx-post="<?= esc($storeUrl) ?>"
                  hx-target="#eaModalResponse" hx-swap="innerHTML"
                  hx-indicator="#eaSpinner">
                <?= csrf_field() ?>
                <input type="hidden" name="department_kpi_id" value="<?= $deptKpiId ?>">

                <div class="modal-body">
                    <div id="eaModalResponse" class="dkm-response"></div>
                    <div class="dkm-rows" data-ea-rows></div>
                    <button type="button" class="dkm-add-row" data-ea-add-row>
                        <i class="fas fa-plus"></i> Add another WBS task
                    </button>
                </div>

                <div class="modal-footer dkm-footer">
                    <span class="dkm-count-hint" data-ea-count></span>
                    <button type="submit" class="dkm-save-btn" data-ea-save>
                        <i class="fas fa-floppy-disk"></i><span>Save task</span>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>

            <template data-ea-row-template>
                <div class="dkm-row" data-ea-task-row>
                    <div class="dkm-row-head">
                        <span class="dkm-row-badge" data-ea-row-num>1</span>
                        <span class="dkm-row-title" data-ea-row-title>WBS task</span>
                        <button type="button" class="dkm-row-remove" data-ea-row-remove
                                aria-label="Remove this WBS task" title="Remove">
                            <i class="fas fa-xmark"></i>
                        </button>
                    </div>

                    <div class="ea-grid">
                        <div class="dkm-field">
                            <label>WBS code *</label>
                            <input type="text" name="tasks[0][wbs_code]" maxlength="50" required
                                   placeholder="e.g. 1.1 or 2.1.3" autocomplete="off">
                        </div>
                        <div class="dkm-field">
                            <label>Level *</label>
                            <select name="tasks[0][level]">
                                <option value="Program">Program</option>
                                <option value="Activity">Activity</option>
                                <option value="Month Task" selected>Month Task</option>
                                <option value="Week Task">Week Task</option>
                            </select>
                        </div>
                        <div class="dkm-field">
                            <label>Status</label>
                            <select name="tasks[0][status]">
                                <option value="On Track">On Track</option>
                                <option value="Completed">Completed</option>
                                <option value="Behind">Behind</option>
                                <option value="At Risk">At Risk</option>
                            </select>
                        </div>
                        <div class="dkm-field">
                            <label>Month</label>
                            <select name="tasks[0][month]"><?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="M<?= $i ?>"<?= $i === 1 ? ' selected' : '' ?>>M<?= $i ?></option>
                            <?php endfor; ?></select>
                        </div>
                        <div class="dkm-field">
                            <label>Week</label>
                            <select name="tasks[0][week]"><?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="W<?= $i ?>"<?= $i === 1 ? ' selected' : '' ?>>W<?= $i ?></option>
                            <?php endfor; ?></select>
                        </div>
                        <div class="dkm-field">
                            <label>Working days</label>
                            <input type="number" name="tasks[0][working_days]" min="0" max="365" value="5">
                        </div>

                        <div class="dkm-field ea-col-owner">
                            <label>Owner / employee *</label>
                            <select name="tasks[0][employee_id]" data-ea-emp-select>
                                <option value="" selected hidden></option>
                                <?php foreach ($employees as $emp): ?>
                                    <option value="<?= (int) $emp['id'] ?>"><?= esc($emp['name']) ?><?= ! empty($emp['code']) ? ' (' . esc($emp['code']) . ')' : '' ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="dkm-field ea-col-desc">
                            <label>Task / sub-task description *</label>
                            <textarea name="tasks[0][task_description]" maxlength="500" required
                                      placeholder="What exactly will be delivered?"></textarea>
                        </div>

                        <div class="dkm-field">
                            <label>Weight (%) *</label>
                            <input type="number" name="tasks[0][weight]" value="10" min="0" max="100" step="0.01" required>
                        </div>
                        <div class="dkm-field">
                            <label>Baseline %</label>
                            <input type="number" name="tasks[0][baseline_pct]" value="0" min="0" max="100" step="0.01">
                        </div>
                        <div class="dkm-field">
                            <label>Target % *</label>
                            <input type="number" name="tasks[0][target_pct]" data-ea-target value="100" min="0" max="1000" step="0.01" required>
                        </div>
                        <div class="dkm-field">
                            <label>Actual % *</label>
                            <input type="number" name="tasks[0][actual_pct]" data-ea-actual value="0" min="0" max="1000" step="0.01" required>
                        </div>
                        <div class="dkm-field">
                            <label>Progress %</label>
                            <input type="number" name="tasks[0][progress_pct]" value="0" min="0" max="100" step="0.01">
                        </div>
                        <div class="dkm-field">
                            <label>Variance</label>
                            <div class="ea-live-var-pill neg" data-ea-variance-display>-100%</div>
                            <input type="hidden" name="tasks[0][variance_pct]" data-ea-variance value="-100">
                        </div>

                        <div class="dkm-field ea-col-note">
                            <label>Summary note</label>
                            <textarea name="tasks[0][reported_baseline_notes]" maxlength="500"
                                      placeholder="Add a short summary note for this task."></textarea>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
    (function () {
        var el = document.getElementById('eaTaskModal');
        if (!el) { return; }
        window.eaOpenModal && window.eaOpenModal(el);
        window.eaInitTaskRows && window.eaInitTaskRows(el);
    })();
</script>
