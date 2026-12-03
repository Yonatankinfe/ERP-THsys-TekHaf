<script>
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-submit-request-url]');
    const form = document.getElementById('submit-tire-request-form');
    if (button && form) form.action = button.dataset.submitRequestUrl || '';
});
</script>
