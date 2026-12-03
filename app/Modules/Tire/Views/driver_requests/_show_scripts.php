<script>
<?php if ($canSubmit): ?>
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-submit-request-url]');
    const form = document.getElementById('submit-tire-request-form');
    if (button && form) form.action = button.dataset.submitRequestUrl || '';
});
<?php endif ?>
<?php if ($canSubmitForApproval): ?>
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-submit-approval-url]');
    const form = document.getElementById('submit-inspection-approval-form');
    if (button && form) form.action = button.dataset.submitApprovalUrl || '';
});
<?php endif ?>
</script>
