<script>
document.body.addEventListener('htmx:afterSwap', (event) => {
    if (event.detail?.target?.id !== 'modals-container') return;
    const modal = document.querySelector('#modals-container #modal');
    if (!modal) return;
    requestAnimationFrame(() => { modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); document.querySelector('#modal-backdrop')?.classList.add('show'); });
});
function closeTireAssignmentModal() { document.querySelector('#modals-container #modal')?.classList.remove('show'); document.querySelector('#modal-backdrop')?.classList.remove('show'); setTimeout(() => { const target = document.getElementById('modals-container'); if (target) target.innerHTML = ''; }, 150); }
</script>
