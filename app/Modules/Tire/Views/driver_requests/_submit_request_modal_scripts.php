<script>
(() => {
    const form = document.getElementById('submit-tire-request-form');
    const button = form?.querySelector('button[type="submit"]');
    if (!form || !button || form.dataset.submitGuard === 'ready') return;
    form.dataset.submitGuard = 'ready';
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
