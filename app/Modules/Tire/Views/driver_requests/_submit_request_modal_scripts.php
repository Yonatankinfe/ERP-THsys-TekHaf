<script>
(() => {
    const form = document.getElementById('submit-tire-request-form');
    const button = form?.querySelector('button[type="submit"]');
    if (!form || !button || form.dataset.submitGuard === 'ready') return;
    form.dataset.submitGuard = 'ready';
    const modal = document.getElementById('submit-tire-request-modal');
    modal?.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;
        if (!trigger?.matches('[data-submit-request-url]')) return;

        form.action = trigger.dataset.submitRequestUrl || '';
        const details = {
            requestNumber: trigger.dataset.submitRequestNumber,
            vehicle: trigger.dataset.submitVehicle,
            tirePosition: trigger.dataset.submitTirePosition,
            priority: trigger.dataset.submitPriority,
        };
        Object.entries(details).forEach(([key, value]) => {
            const field = modal.querySelector(`[data-submit-request-detail="${key}"]`);
            if (field) field.textContent = value || '—';
        });
    });
    form.addEventListener('submit', (event) => {
        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        form.dataset.submitting = 'true';
        form.setAttribute('aria-busy', 'true');
        button.disabled = true;
        button.querySelector('i')?.classList.replace('fa-paper-plane', 'fa-spinner');
        button.querySelector('i')?.classList.add('fa-spin');
        const label = button.querySelector('[data-submit-request-label]');
        if (label) label.textContent = 'Submitting…';
    });
})();
</script>
