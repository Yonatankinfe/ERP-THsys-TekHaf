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
