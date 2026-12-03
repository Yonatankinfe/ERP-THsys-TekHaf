<script>
document.body.addEventListener('htmx:afterSwap', (event) => {
    if (event.detail?.target?.id !== 'modals-container') return;
    const modal = document.querySelector('#modals-container #modal');
    if (!modal) return;
    requestAnimationFrame(() => {
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.querySelector('#modals-container #modal-backdrop')?.classList.add('show');
        document.body.classList.add('modal-open');
        modal.focus({preventScroll:true});
    });
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && document.querySelector('#modals-container #modal')) window.closeTireRequestModal?.();
});
</script>
