<script>
window.closeTireRequestModal = function () {
    const container = document.getElementById('modals-container');
    const modal = container?.querySelector('#modal');
    const backdrop = container?.querySelector('#modal-backdrop');
    modal?.classList.remove('show');
    modal?.setAttribute('aria-hidden', 'true');
    backdrop?.classList.remove('show');
    document.body.classList.remove('modal-open');
    window.setTimeout(() => {
        if (container && container.querySelector('#modal') === modal) container.innerHTML = '';
    }, 300);
};
</script>
