<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<x-page-head>
<div class="row">

<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/purchasing/purchase-requisitions') ?>"
class="back">&larr;
<?= lang('Purchasing.purchaseRequisitionsTitle') ?></a>
</div>

<div class="col-auto">

<?php if ($requisition->is_converted_to_po): ?>
    <div class="alert alert-info d-flex align-items-center" role="alert">
        <i class="fas fa-exchange-alt me-3 fa-2x"></i>
        <div>
            <h5 class="alert-heading mb-1"><?= lang('Purchasing.convertedToPurchaseOrder') ?></h5>
            <p class="mb-0">
                <?= lang('Purchasing.handledByPurchasing') ?>
                <strong>Linked PO:</strong> 
                <a href="<?= url_to('purchaseorder-show', $purchaseOrder->hash_id) ?>" class="alert-link">
                    <?= $purchaseOrder->reference_number ?? lang('Purchasing.viewPoDetail') ?>
                </a> 
                <span class="ms-3 text-muted">| <?= lang('Purchasing.convertedBy') ?>: <?= $converter->first_name ?> <?= $converter->last_name ?></span>
            </p>
        </div>
    </div>
<?php endif; ?>

<!-- Click "Convert to Purchase Order (PO)" button -->
<?php if (auth()->user()->inGroup('procurement', 'procurement_manager', 'procurement_officer') && $requisition->approval_status === 'approved' && !$requisition->is_converted_to_po): ?>
    <a href="<?= url_to('purchase-requisition-convert-po', intval($requisition->id)) ?>" 
       onclick="convertPO(event, this.href)"
       class="d-inline-flex align-items-center btn btn-outline-danger text-decoration-none px-3 rounded-pill me-1">
        <?= lang('Purchasing.prConvertBtn') ?>
    </a>
<?php endif; ?>

<!-- Delete PR -->
<?php if (auth()->user()->can('purchaserequisitions.delete') && $requisition->approval_status === 'draft'): ?>

    <a data-bs-toggle="tooltip" 
       data-bs-placement="bottom" 
       data-bs-title="Permanently delete this Purchase Requisition" 
       class="d-inline-flex align-items-center btn btn-outline-danger text-decoration-none px-3 rounded-pill me-1 d-none"
       onclick="deletePR(event, '<?= url_to('purchaserequisition-delete', $requisition->hash_id) ?>')">
        <?= lang('Purchasing.deletePr') ?>
    </a>
    
<?php endif; ?>

<?php if ($requisition->approval_status === 'draft'): ?>
<button 
  class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill me-1"
  hx-boost="true" 
    hx-get="<?= url_to('show-requisition-form-submit-for-approval', $requisition->hash_id) ?>" 
    hx-target='#modals-container' 
    hx-trigger="click" 
    hx-swap='innerHTML' 
    _='on htmx:afterOnLoad wait 10ms then add .show to #modal then add .show to #modal-backdrop'>
    <?= lang('Purchasing.requestApproval') ?>
</button>
<?php endif ?>


<?php if ($user->inGroup('superadmin', 'procurement_manager') && auth()->user()->can('purchaserequisitions.approve') && $requisition->approval_status === 'pending_procurement'): ?>

<a class='btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1' 
hx-get='<?= url_to('show-requisition-form-return-to-draft', $requisition->hash_id) ?>' 
hx-target='#modals-container' 
hx-trigger='click' 
hx-swap='innerHTML' _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
<?= lang('Purchasing.labelReturnToDraft') ?>
</a>

<a class='d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1' 
hx-boost="true" 
hx-get='<?= url_to('show-requisition-form-submit-for-approval', $requisition->hash_id) ?>' 
hx-target='#modals-container' 
hx-trigger='click' 
hx-swap='innerHTML' 
hx-indicator='#loading-spinner'
_='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'><?= lang('Purchasing.labelVerifyAndForward') ?>
</a>

<div id="loading-spinner" class="htmx-indicator">
    Loading...
</div>

<?php endif ?>

<?php if ($user->inGroup('superadmin', 'general_manager') && auth()->user()->can('purchaserequisitions.approve') && $requisition->approval_status === 'pending_gm'): ?>

<a class='btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1' 
hx-get='<?= url_to('show-requisition-form-return-to-draft', $requisition->hash_id) ?>' 
hx-target='#modals-container' 
hx-trigger='click' 
hx-swap='innerHTML' _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
<?= lang('Purchasing.labelReturnToDraft') ?>    
</a>

<a class='d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1' hx-get='<?= url_to('show-requisition-form-submit-for-approval', $requisition->hash_id) ?>' hx-target='#modals-container' hx-trigger='click' hx-swap='innerHTML' _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'><?= lang('Purchasing.labelFinalApprove') ?></a>

<?php endif ?>

<?php if (auth()->user()->can('purchaserequisitions.edit') && $requisition->approval_status === 'draft'): ?>
<a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill me-1" href="<?= url_to('purchaserequisition-edit', $requisition->hash_id) ?>"><?= lang('Purchasing.edit') ?></a>
<?php endif ?>


<?php if (auth()->user()->can('purchaserequisitions.view') && $requisition->approval_status === 'approved'): ?>
<a class="d-inline-flex align-items-center btn btn-dark text-decoration-none rounded-pill me-1 d-none" target="_blank" href="<?= url_to('purchaserequisition-print', $requisition->hash_id) ?>"><span class="fas fa-print"></span></a>
<?php endif ?>

</div>
</div>
</x-page-head>

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($requisition->id)): ?>
<?= renderStepper($requisition->approval_status, 'purchase_requisitions') ?>
<?php endif ?>
</div>
</div>

<x-admin-box>

<!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2><?= ucfirst(lang('Purchasing.purchaseRequisition')) ?></h2>
        
      </div>
      <div class="text-end">
        <h5>TEKHAF TRADING PLC</h5>
        <p>
          Kirkos Sub City Woreda 02<br>
          Email<?= lang('Purchasing.colon') ?> info@tekhaftrading.com<br>
          Phone<?= lang('Purchasing.colon') ?> +251 11 470 3793
        </p>
      </div>
    </div>

<?= view('App\Modules\Purchasing\Views\purchase_requisitions\_header_info', ['requisition' => $requisition]) ?>

</x-admin-box>

<x-admin-box>
    <h4 class="mb-3"><?= lang('Purchasing.items') ?></h4>
    
    <!-- Requisition Table -->
    <div class="table-responsive">
        <?= view('App\Modules\Purchasing\Views\purchase_requisitions\partials\pr_items_list', ['items' => $items]) ?>
    </div>

    <?= view('App\Modules\Purchasing\Views\purchase_requisitions\_footer_info', ['requisition' => $requisition]) ?>

</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>    
    /**
     * SweetAlert confirmation for converting PR to PO.
     * @param {Event} event - The click event.
     * @param {string} url - The URL to redirect to upon confirmation.
     */
    function convertPO(event, url) {
        event.preventDefault(); // Stop the link from opening immediately
        
        Swal.fire({
            title: "<?= lang('Purchasing.prConvertTitle') ?>",
            text: "<?= lang('Purchasing.prConvertText') ?>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33', // Red color to indicate an important action
            cancelButtonColor: '#6c757d',
            confirmButtonText: "<?= lang('Purchasing.confirmButtonTextConvertPO') ?>",
            cancelButtonText: "<?= lang('Purchasing.cancel') ?>",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show a loading state if you like
                Swal.fire({
                    title: 'Processing...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                // Redirect to your controller method
                window.location.href = url;
            }
        });
    }
</script>

<script>
/**
 * SweetAlert confirmation for deleting the PR
 */
function deletePR(event, url) {
    event.preventDefault();
    Swal.fire({
        title: "<?= lang('Purchasing.deletePR') ?>",
        text: "<?= lang('Purchasing.deletePRText') ?>",
        icon: 'warning', // Added warning icon for better UX
        showCancelButton: true,
        confirmButtonColor: '#d33', // Usually red for delete actions
        cancelButtonColor: '#6c757d',
        confirmButtonText: "<?= lang('Purchasing.confirmDelete') ?>",
        cancelButtonText: "<?= lang('Purchasing.cancel') ?>"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>

<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });

</script>

<script>
document.addEventListener('htmx:afterRequest', function (event) {
    const xhr = event.detail.xhr;
    const response = xhr.response;
    const contentType = xhr.getResponseHeader('Content-Type');

    if (!response) {
        document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">No response received from server.</div>`;
        return;
    }

    // Check if response is JSON
    if (contentType && contentType.includes('application/json')) {
        try {
            const data = JSON.parse(response);
            if (data.status === 'success' && data.redirect) {
                // Display success message and redirect
                document.querySelector('#response-container').innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000); // Redirect after 1 second
            } else if (data.status === 'error') {
                // Display error message
                document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            }
        } catch (e) {
            // Handle JSON parsing error
            document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">Invalid JSON response from server.</div>`;
        }
    } else {
        // Handle non-JSON response (e.g., HTML or plain text)
      //  document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">Unexpected response format: ${contentType}</div>`;
    }
});

</script>

<?php $this->endSection() ?>