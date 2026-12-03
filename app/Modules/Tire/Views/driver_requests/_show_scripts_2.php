<script>
document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('successToast');
    const toastMessage = document.getElementById('toastMessage');
    const message = <?= json_encode($successMessage, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    if (!toast || !toastMessage || !window.bootstrap?.Toast) return;
    toast.classList.remove('bg-danger');
    toast.classList.add('bg-success');
    toastMessage.textContent = message;
    window.bootstrap.Toast.getOrCreateInstance(toast).show();
});
</script>
