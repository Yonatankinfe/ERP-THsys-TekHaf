<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div id="modal" class="modal fade show" style="display:block;" tabindex="-1">

<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content">

<div class="modal-header border-0">
    <h5 class="modal-title">
        <i class="fas fa-truck text-primary"></i> Store Issue
    </h5>
    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="Close" onclick="closeModal()"></button>
</div>

<div id="dispatch-content" 
     hx-get="<?= url_to('store-issue-voucher-approval-content', $voucherId) ?>"
     hx-trigger="load"
     hx-target="this"
     hx-swap="innerHTML"
     hx-indicator="#dispatch-indicator">
    
    <!-- Loading indicator -->
    <div id="dispatch-indicator" class="htmx-indicator">
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading details...</p>
        </div>
    </div>
</div>

</div>
</div>
</div>


<style>
.info-box {
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}
#modal .modal-body {
    max-height: 70vh;
    overflow-y: auto;
}
</style>





<script>
// Auto-show modal after HTMX loads content
document.addEventListener('htmx:afterSwap', function(evt) {
    if (evt.detail.target.id === 'dispatch-content') {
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


// In the PARENT page script (where the main modal is rendered)
function closeModal() {
    const modal    = document.getElementById('modal');
    const backdrop = document.getElementById('modal-backdrop');
    if (modal)    modal.remove();
    if (backdrop) backdrop.remove();
    document.body.classList.remove('modal-open');
    document.body.style.overflow    = '';
    document.body.style.paddingRight = '';
}

// Listen for the child content to request a close
document.addEventListener('siv:approvalSuccess', function() {
    closeModal();
    setTimeout(() => window.location.reload(), 400);
});


</script>