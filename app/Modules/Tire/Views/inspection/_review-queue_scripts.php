<script>
(() => {
    const submitApprovalForm = document.getElementById('submit-inspection-approval-form');
    const rejectForm = document.getElementById('reject-review-inspection-form');
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-submit-approval-url]');
        if (button && submitApprovalForm) submitApprovalForm.action = button.dataset.submitApprovalUrl || '';
    });
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-reject-review-url]');
        if (button && rejectForm) rejectForm.action = button.dataset.rejectReviewUrl || '';
    });

    const table = document.getElementById('tire-review-table');
    if (table && typeof $.fn.DataTable !== 'undefined') $(table).DataTable({paging:true, searching:true, info:true, autoWidth:false, pageLength:25, order:[[11,'asc']], columnDefs:[{orderable:false,searchable:false,targets:[13]}]});
})();
</script>
