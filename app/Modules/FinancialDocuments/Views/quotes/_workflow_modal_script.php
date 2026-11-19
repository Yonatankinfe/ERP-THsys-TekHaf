<script>
// Smooth modal open/close — matches the erp-modal design system.
// Shipping "fade show" in the server HTML makes the dialog pop/flicker;
// instead we add .show two animation frames after insertion.
(function () {
    var modal    = document.getElementById('modal');
    var backdrop = document.getElementById('modal-backdrop');

    function closeModal() {
        if (!modal) { return; }
        modal.classList.remove('show');
        if (backdrop) { backdrop.classList.remove('show'); }
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        setTimeout(function () {
            document.removeEventListener('keydown', onKeydown);
            if (modal && modal.parentNode) { modal.remove(); }
            if (backdrop && backdrop.parentNode) { backdrop.remove(); }
        }, 300);
    }

    function onKeydown(e) { if (e.key === 'Escape') { closeModal(); } }

    window.closeModal = closeModal;
    document.addEventListener('keydown', onKeydown);

    requestAnimationFrame(function () {
        requestAnimationFrame(function () {
            if (modal) { modal.classList.add('show'); }
            if (backdrop) { backdrop.classList.add('show'); }
            document.body.classList.add('modal-open');
            document.body.style.overflow = 'hidden';
            document.body.style.paddingRight = '15px';
        });
    });
})();

// HTMX cleanup: if the host container swaps to empty, close the modal (bound once per page).
if (!window.__wfModalBound) {
    window.__wfModalBound = true;
    document.addEventListener('htmx:beforeSwap', function(evt) {
        if (evt.detail.target.id === 'modals-container' && evt.detail.xhr.responseText === '' && typeof window.closeModal === 'function') {
            window.closeModal();
        }
    });
}
</script>
