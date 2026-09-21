<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div id="modal" class="modal fade show" style="display:block;" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="approvalModalLabel">

<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content">

<div class="modal-header border-0">
    <h5 class="modal-title pe-5" id="approvalModalLabel">
        <i class="fas <?= $voucher->approval_status === 'draft' ? 'fa-paper-plane text-primary' : 'fa-check-circle text-success' ?> me-2"></i>  
        <?= $voucher->approval_status === 'draft' ? 'Submit proforma invoice for approval' : 'Approve proforma invoice' ?> - <span class="text-primary"><?= esc($voucher->reference_number) ?></span>   
    </h5>
    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="Close" onclick="closeModal()"></button>
</div>

<div id="approval-content" 
     hx-get="<?= url_to('quote-approval-content', $voucherId) ?>"
     hx-trigger="load"
     hx-target="this"
     hx-swap="innerHTML"
     hx-indicator="#approval-indicator">
    
    <!-- Loading indicator -->
    <div id="approval-indicator" class="htmx-indicator">
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden"><?= lang('FinancialDocuments.loading') ?></span>
            </div>
            <p class="mt-2"><?= lang('FinancialDocuments.loadingDetails') ?></p>
        </div>
    </div>
</div>

</div>
</div>
</div>

<style>
.table th, .table td {
    vertical-align: middle;
}
#approval-alerts {
    margin-bottom: 1rem;
}
</style>

<script>
// Auto-show modal after HTMX loads content
document.addEventListener('htmx:afterSwap', function(evt) {
    if (evt.detail.target.id === 'approval-content') {
        // Modal is already visible, just ensure body has correct classes
        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
        document.body.style.paddingRight = '15px';
    }
});

// Handle modal cleanup on close
document.addEventListener('htmx:beforeSwap', function(evt) {
    if (evt.detail.target.id === 'modals-container' && evt.detail.xhr.responseText === '') {
        closeModal();
    }
});
</script>