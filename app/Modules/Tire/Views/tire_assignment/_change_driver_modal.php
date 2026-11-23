<?php
$currentDriver = trim((string) ($assignment->employee_code ?? '') . ' — ' . (string) ($assignment->employee_name ?? ''));
$assignedEmployeeIds = array_values(array_map(
    static fn (array $employee): int => (int) ($employee['id'] ?? $employee['employee_id'] ?? 0),
    $employees
));
?>
<div class="modal-backdrop fade show" id="modal-backdrop" aria-hidden="true"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="changeDriverTitle">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content ta-modal">
            <header class="modal-header">
                <div><span class="ta-eyebrow">Driver handover</span><h2 class="modal-title" id="changeDriverTitle">Change responsible employee</h2><p><?= esc($assignment->assignment_number ?: 'TA-' . $assignment->id) ?> · <?= esc($assignment->plate_number ?? lang('Tire.sparePosition')) ?></p></div>
                <button type="button" class="btn-close" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeTireAssignmentModal()"></button>
            </header>
            <form hx-post="<?= esc($changeDriverUrl) ?>" hx-target="#modal-response" hx-swap="innerHTML">
                <div id="modal-response"></div><?= csrf_field() ?>
                <div class="modal-body">
                    <p><strong>Current driver:</strong> <?= esc($currentDriver !== ' — ' ? $currentDriver : 'Not recorded') ?></p>
                    <label class="ta-field"><span>New responsible employee <b>*</b></span><select class="form-select" name="employee_id" id="change-driver-employee" data-tom-select-placeholder="Search employees" data-search-url="<?= esc($employeeSearchUrl) ?>" data-vehicle-id="<?= (int) ($assignment->vehicle_id ?? 0) ?>" data-assigned-employee-ids="<?= esc(implode(',', $assignedEmployeeIds)) ?>" required><option value="" selected></option><?php foreach ($employees as $employee): $name = trim((string) ($employee['employee_name'] ?? '')); $label = trim((string) ($employee['employee_code'] ?? '')) . ' — ' . ($name !== '' ? $name : 'Not recorded') . (! empty($employee['job_title']) ? ' (' . $employee['job_title'] . ')' : ''); ?><option value="<?= (int) ($employee['id'] ?? $employee['employee_id'] ?? 0) ?>"><?= esc($label) ?></option><?php endforeach; ?></select></label>
                    <?php if ($canOverrideDriver): ?><div class="form-check mt-3"><input class="form-check-input" type="checkbox" id="change-driver-show-all"><label class="form-check-label" for="change-driver-show-all">Show all active employees</label></div><?php endif; ?>
                    <label class="ta-field mt-3"><span>Handover reason <b>*</b></span><textarea class="form-control" name="handover_reason" id="change-driver-reason" rows="3" maxlength="1000" required placeholder="Record why responsibility is changing"></textarea><small class="text-muted" id="change-driver-reason-hint">If the employee is not assigned to this vehicle, explain the override in at least 10 characters.</small></label>
                </div>
                <footer class="modal-footer"><button type="button" class="btn btn-light rounded-pill" onclick="closeTireAssignmentModal()">Cancel</button><button type="submit" class="btn btn-primary rounded-pill px-4">Save handover</button></footer>
            </form>
        </div>
    </div>
</div>
<script>
(() => {
    const form = document.querySelector('#modal form');
    const employee = document.getElementById('change-driver-employee');
    const showAll = document.getElementById('change-driver-show-all');
    const reason = document.getElementById('change-driver-reason');
    const reasonHint = document.getElementById('change-driver-reason-hint');
    const assignedEmployeeIds = new Set((employee?.dataset.assignedEmployeeIds || '').split(',').filter(Boolean));
    const refreshReasonRule = () => {
        const isOverride = Boolean(showAll && showAll.checked && employee?.value && !assignedEmployeeIds.has(employee.value));
        reason.minLength = isOverride ? 10 : 1;
        reasonHint?.classList.toggle('text-danger', isOverride && reason.value.trim().length > 0 && reason.value.trim().length < 10);
        if (isOverride) {
            reasonHint.textContent = 'Override selected: explain the change in at least 10 characters.';
        } else {
            reasonHint.textContent = 'If the employee is not assigned to this vehicle, explain the override in at least 10 characters.';
        }
    };
    form?.addEventListener('submit', (event) => {
        const isOverride = Boolean(showAll && showAll.checked && employee?.value && !assignedEmployeeIds.has(employee.value));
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
    showAll?.addEventListener('change', () => {
        const control = employee.tomselect;
        if (!control) return;
        control.clear(true);
        control.clearOptions();
        control.load(control.control_input.value || '');
        refreshReasonRule();
    });
    refreshReasonRule();
})();
</script>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-selects.js') ?></script>
