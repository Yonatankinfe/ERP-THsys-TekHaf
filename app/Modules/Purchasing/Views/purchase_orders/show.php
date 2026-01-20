<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/purchasing/purchase-orders') ?>"
class="back">&larr;
<?= lang('Purchasing.purchaseOrdersTitle') ?></a>

</div>

<div class="col-auto">

<!-- Request Approval -->
<?php if ($record->approval_status === 'draft'): ?>
<button 
  class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill me-1"
    hx-get="<?= url_to('show-po-form-submit-for-approval', $record->hash_id) ?>" 
    hx-target='#modals-container' 
    hx-trigger="click" 
    hx-swap="innerHTML"
    hx-boost="true" 
    _='on htmx:afterOnLoad wait 10ms then add .show to #modal then add .show to #modal-backdrop'>
    <?= lang('Purchasing.requestApproval') ?>
</button>
<?php endif ?>

<!--  -->
<?php if ($user->inGroup('superadmin', 'procurement_manager', 'procurement_officer') && auth()->user()->can('purchaserequisitions.approve') && $record->approval_status === 'pending_procurement'): ?>

<!-- Return to Draft -->
<a class='btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1' 
hx-get='<?= url_to('show-po-form-return-to-draft', $record->hash_id) ?>' 
hx-target='#modals-container' 
hx-trigger='click' 
hx-swap='innerHTML' _='on htmx:afterOnLoad wait 10ms then add .show to #modal then add .show to #modal-backdrop'>
<?= lang('Purchasing.labelReturnToDraft') ?>
</a>

<!-- Verify and Forward -->
<a class='d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1' hx-get='<?= url_to('show-po-form-submit-for-approval', $record->hash_id) ?>' hx-target='#modals-container' hx-trigger='click' hx-swap='innerHTML' _='on htmx:afterOnLoad wait 10ms then add .show to #modal then add .show to #modal-backdrop'><?= lang('Purchasing.labelVerifyAndForward') ?></a>
<?php endif ?>


<!-- GM Final Approve -->
<?php if ($user->inGroup('superadmin', 'general_manager') && auth()->user()->can('purchaserequisitions.approve') && $record->approval_status === 'pending_gm'): ?>

<a class='btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1' 
hx-get='<?= url_to('show-po-form-return-to-draft', $record->hash_id) ?>' 
hx-target='#modals-container' 
hx-trigger='click' 
hx-swap='innerHTML' _='on htmx:afterOnLoad wait 10ms then add .show to #modal then add .show to #modal-backdrop'>
<?= lang('Purchasing.labelReturnToDraft') ?>    
</a>

<a class='d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1' hx-get='<?= url_to('show-po-form-submit-for-approval', $record->hash_id) ?>' hx-target='#modals-container' hx-trigger='click' hx-swap='innerHTML' _='on htmx:afterOnLoad wait 10ms then add .show to #modal then add .show to #modal-backdrop'><?= lang('Purchasing.labelFinalApprove') ?></a>

<?php endif ?>


<!-- Click "Convert to PO" button -->
<?php if ($record->approval_status === 'approved'): ?>
  <button 
    hx-get="<?= url_to('grv-convert-modal', $record->id) ?>"
    hx-target="#modals-container"
    hx-trigger="click"
    hx-swap="innerHTML"
    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
    class="d-inline-flex align-items-center btn btn-outline-danger text-decoration-none px-3 rounded-pill me-1">
    <i class="bi bi-file-earmark-arrow-right"></i> <?= lang('Purchasing.poConvertBtn') ?>
  </button>
<?php endif; ?>



<!-- class="btn btn-primary text-decoration-none mb-1 me-1" -->
<?php if (auth()->user()->can('purchaseorders.edit') && $record->approval_status === 'draft'): ?>
<a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill me-1" href="<?= url_to('purchaseorder-edit', $record->hash_id) ?>"><?= lang('Purchasing.edit') ?></a>
<?php endif ?>

<?php if (auth()->user()->can('purchaseorders.view') && $record->approval_status === 'approved'): ?>
<a class="d-inline-flex align-items-center btn btn-dark text-decoration-none rounded-pill me-1" target="_new" href="<?= url_to('purchaseorder-print', $record->hash_id) ?>"><span class="fas fa-print"></span></a>
<?php endif ?>

<div class="btn-group">
  <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots-new" data-bs-toggle="dropdown" aria-expanded="false" title="More actions"></button>
  <ul class="dropdown-menu">
   
    <li class="d-none">
      <a href="#" class="dropdown-item" onclick="confirmCopy(event, '<?= url_to('purchaseorder-duplicate', $record->id) ?>')">
      <span class="fas fa-copy me-3"></span> <?= lang('Purchasing.copy') ?>
      </a>
    </li>

    <?php if (auth()->user()->can('purchaseorders.view') && $record->approval_status === 'approved'): ?>
    <li class="d-none"><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" target="_new" href="<?= url_to('purchaseorder-print', $record->hash_id) ?>"><span class="fas fa-print me-3"></span> <?= lang('Purchasing.print') ?></a></li>
    <?php endif ?>

  </ul>
</div>


</div>

</div>
</x-page-head>

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($record->id)): ?>
<?= renderStepper($record->approval_status, 'purchase_orders') ?>
<?php endif ?>
</div>
</div>

<x-admin-box>

<!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <h2><?= ucfirst(lang('Purchasing.purchaseOrder')) ?></h2>
        
      </div>
      <div class="text-end">
        <h5><?= $company->company_name ?? '' ?></h5>
        <p>
          <?= $company->address ?? '' ?><br>
          Email<?= lang('Purchasing.colon') ?> <?= $company->email ?? '' ?><br>
          Phone<?= lang('Purchasing.colon') ?> <?= $company->phone_primary ?? '' ?>
        </p>
      </div>
    </div>

    <?= view('App\Modules\Purchasing\Views\purchase_orders\_header_info', ['supplier' => $supplier, 'record' => $record, 'requestor' => $requestor, 'approver' => $approver, 'record' => $record]) ?>

</x-admin-box>

<x-admin-box>
    <h4 class="mb-3"><?= lang('Purchasing.items') ?></h4>
    <div class="table-responsive">
        <?= view('App\Modules\Purchasing\Views\purchase_orders\_items_list', ['items' => $items]) ?>
    </div>
    <?= view('App\Modules\Purchasing\Views\purchase_orders\_footer_info', ['record' => $record]) ?>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
  function confirmCopy(event, url) {
    event.preventDefault();
    Swal.fire({
      title: 'Copy request?',
      text: "Do you want to create a copy of this proforma invoice?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      // cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, copy it!',
      cancelButtonText: 'Cancel'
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