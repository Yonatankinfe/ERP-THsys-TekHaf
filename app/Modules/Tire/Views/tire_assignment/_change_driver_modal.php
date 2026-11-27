<?php
$currentDriver = trim((string) ($assignment->employee_code ?? '') . ' — ' . (string) ($assignment->employee_name ?? ''));
$assignedEmployeeIds = $assignedEmployeeIds ?? [];
?>
<div class="modal-backdrop fade show" id="modal-backdrop" aria-hidden="true"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="changeDriverTitle">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content ta-modal">
            <header class="modal-header">
                <div><span class="ta-eyebrow">Driver handover</span><h2 class="modal-title" id="changeDriverTitle">Change responsible employee</h2><p><?= esc($assignment->assignment_number ?: 'TA-' . $assignment->id) ?> · <?= esc($assignment->plate_number ?? lang('Tire.sparePosition')) ?></p></div>
                <button type="button" class="btn-close" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeTireAssignmentModal()"></button>
            </header>
            <form hx-post="<?= esc($changeDriverUrl) ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#changeDriverSubmitBtn" hx-indicator="#changeDriverSpinner">
                <div id="modal-response"></div><?= csrf_field() ?>
                <div class="modal-body">
                    <p><strong>Current driver:</strong> <?= esc($currentDriver !== ' — ' ? $currentDriver : 'Not recorded') ?></p>
                    <label class="ta-field"><span>New responsible employee <b>*</b></span><select class="form-select" name="employee_id" id="change-driver-employee" data-tom-select-placeholder="Search employees" data-search-url="<?= esc($employeeSearchUrl) ?>" data-search-department="<?= ! empty($canOverrideDriver) ? 'all' : 'transport' ?>" data-can-override="<?= ! empty($canOverrideDriver) ? '1' : '0' ?>" data-vehicle-id="<?= (int) ($assignment->vehicle_id ?? 0) ?>" data-assigned-employee-ids="<?= esc(implode(',', $assignedEmployeeIds)) ?>" required><option value="" selected></option><?php foreach ($employees as $employee): $name = trim((string) ($employee['employee_name'] ?? '')); $label = trim((string) ($employee['employee_code'] ?? '')) . ' — ' . ($name !== '' ? $name : 'Not recorded') . (! empty($employee['job_title']) ? ' (' . $employee['job_title'] . ')' : ''); ?><option value="<?= (int) ($employee['id'] ?? $employee['employee_id'] ?? 0) ?>"><?= esc($label) ?></option><?php endforeach; ?></select></label>
                    <label class="ta-field mt-3"><span>Handover reason <b>*</b></span><textarea class="form-control" name="handover_reason" id="change-driver-reason" rows="3" maxlength="1000" required placeholder="Record why responsibility is changing"></textarea><small class="text-muted" id="change-driver-reason-hint">If the employee is not assigned to this vehicle, explain the override in at least 10 characters.</small></label>
                </div>
                <footer class="modal-footer"><button type="button" class="btn btn-light rounded-pill" onclick="closeTireAssignmentModal()">Cancel</button><button type="submit" id="changeDriverSubmitBtn" class="btn btn-primary rounded-pill px-4"><span id="changeDriverSpinner" class="spinner-border spinner-border-sm me-2" style="display:none" aria-hidden="true"></span>Save handover</button></footer>
            </form>
        </div>
    </div>
</div>
<script>
(() => {
    const form = document.querySelector('#modal form');
    const employee = document.getElementById('change-driver-employee');
    const reason = document.getElementById('change-driver-reason');
    const reasonHint = document.getElementById('change-driver-reason-hint');
    const submitButton = document.getElementById('changeDriverSubmitBtn');
    const spinner = document.getElementById('changeDriverSpinner');
    const assignedEmployeeIds = new Set((employee?.dataset.assignedEmployeeIds || '').split(',').filter(Boolean));
    const canOverride = employee?.dataset.canOverride === '1';
    const isOverrideSelection = () => Boolean(canOverride && Number(employee?.dataset.vehicleId || 0) > 0 && employee?.value && !assignedEmployeeIds.has(employee.value));
    const refreshReasonRule = () => {
        const isOverride = isOverrideSelection();
        reason.minLength = isOverride ? 10 : 1;
        reasonHint?.classList.toggle('text-danger', isOverride && reason.value.trim().length > 0 && reason.value.trim().length < 10);
        if (isOverride) {
            reasonHint.textContent = 'Override selected: explain the change in at least 10 characters.';
        } else {
            reasonHint.textContent = 'If the employee is not assigned to this vehicle, explain the override in at least 10 characters.';
        }
    };
    form?.addEventListener('submit', (event) => {
        const isOverride = isOverrideSelection();
        const reasonText = reason.value.trim();
        if (reasonText === '' || (isOverride && reasonText.length < 10)) {
            event.preventDefault();
            reason.setCustomValidity(isOverride && reasonText.length > 0 ? 'Override reason must be at least 10 characters.' : 'Handover reason is required.');
            reason.reportValidity();
            reason.focus();
        }
    });
    employee?.addEventListener('change', refreshReasonRule);
    reason?.addEventListener('input', () => { reason.setCustomValidity(''); refreshReasonRule(); });
    const setSubmissionBusy = (busy) => {
        form?.querySelectorAll('input:not([type="hidden"]), textarea, select').forEach((field) => {
            field.disabled = busy;
            if (field.tagName === 'SELECT' && field.tomselect) {
                if (busy) { field.tomselect.close(); field.tomselect.disable(); }
                else field.tomselect.enable();
            }
        });
        form?.querySelectorAll('button').forEach((button) => { button.disabled = busy; });
        if (submitButton) submitButton.disabled = busy;
        if (spinner) spinner.style.display = busy ? 'inline-block' : 'none';
        submitButton?.setAttribute('aria-busy', String(busy));
    };
    const isFormRequest = (event) => event.target === form || form?.contains(event.target) || event.detail?.elt === form;
    form?.addEventListener('htmx:beforeRequest', (event) => { if (isFormRequest(event)) setSubmissionBusy(true); });
    form?.addEventListener('htmx:afterRequest', (event) => { if (isFormRequest(event)) setSubmissionBusy(false); });
    form?.addEventListener('htmx:sendError', (event) => { if (isFormRequest(event)) setSubmissionBusy(false); });
    refreshReasonRule();
})();
</script>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-selects.js') ?></script>
