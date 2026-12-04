(function () {
    'use strict';

    const container = document.getElementById('modals-container');
    if (!container) return;

    document.body.addEventListener('htmx:afterSwap', (event) => {
        if (event.detail?.target?.id !== 'modals-container') return;

        const modal = container.querySelector('#modal');
        if (!modal) return;

        requestAnimationFrame(() => {
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            container.querySelector('#modal-backdrop')?.classList.add('show');
        });
    });

    document.body.addEventListener('htmx:beforeSwap', (event) => {
        if (event.detail?.xhr?.status === 422 && event.detail?.target?.id === 'modal-response') {
            event.detail.shouldSwap = true;
        }
    });

    document.body.addEventListener('htmx:afterRequest', (event) => {
        const token = event.detail?.xhr?.getResponseHeader('X-CSRF-TOKEN');
        const tokenName = container.dataset.csrfTokenName;
        if (!token || !tokenName) return;

        document.querySelectorAll('input[type="hidden"]').forEach((input) => {
            if (input.name === tokenName) input.value = token;
        });
    });

    window.closeTireAssignmentModal = function () {
        container.querySelector('#modal')?.classList.remove('show');
        container.querySelector('#modal-backdrop')?.classList.remove('show');
        window.setTimeout(() => {
            container.innerHTML = '';
        }, 150);
    };
})();
