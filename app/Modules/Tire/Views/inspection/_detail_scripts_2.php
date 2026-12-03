<script>
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-submit-approval-url]');
    const form = document.getElementById('submit-inspection-approval-form');
    if (button && form) form.action = button.dataset.submitApprovalUrl || '';
});
</script>
