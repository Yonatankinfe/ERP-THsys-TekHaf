<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>"
class="back">&larr;
<?= lang('Purchasing.storeRequisitionsTitle') ?></a>

</div>


<div class="col-auto">

<?php if ($requisition->approval_status === 'draft'): ?>
    <!-- Request for approval -->
<button 
  class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill me-1"
    hx-get="<?= url_to('show-store-requisition-form-submit-for-pending-supervisor', $requisition->hash_id) ?>" 
    hx-target='#modals-container' 
    hx-trigger="click" 
    hx-swap='innerHTML' 
    _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
    <?= lang('Purchasing.requestForApproval') ?>
</button>
<?php endif ?>



<?php if ($requisition->approval_status === 'pending_supervisor'): ?>

    <?php if ($user->inGroup('superadmin')): ?>

        <a  class='btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1'
        hx-get='<?= url_to('show-store-requisition-form-return-to-draft', $requisition->hash_id) ?>' 
        hx-target='#modals-container' 
        hx-trigger='click' 
        hx-swap='innerHTML' _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
        <?= lang('Purchasing.labelReturnToDraft') ?>
        </a>

        <button type="submit" name="status" value="approved" class='btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1'>
            Directly approve
        </button>

    <?php elseif ($isSupervisor): ?>
        <button type="submit" name="status" value="pending_procurement" class='btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1'>
            Forward to Procurement
        </button>
        
    <?php endif; ?>

<?php else: ?>
    <p>This requisition is currently: <?= $requisition->approval_status ?></p>
    
<?php endif; ?>


<?php if ($user->inGroup('superadmin') && auth()->user()->can('storerequisitions.approve') && $requisition->approval_status === 'pending_supervisor'): ?>



<a class='d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1' hx-get='<?= url_to('show-store-requisition-form-submit-for-pending-procurement', $requisition->hash_id) ?>' hx-target='#modals-container' hx-trigger='click' hx-swap='innerHTML' _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'><?= lang('Purchasing.labelApprove') ?></a>

<?php endif ?>


<!-- Change from pending_supervisor to pending_procurement -->
<?php if (
    auth()->user()->can('storerequisitions.approve') && 
    $requisition->approval_status === 'pending_supervisor' && $isSupervisor
): ?>

<button 
  class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1"
    hx-get="<?= url_to('show-store-requisition-form-submit-for-pending-supervisor', $requisition->hash_id) ?>" 
    hx-target='#modals-container' 
    hx-trigger="click" 
    hx-swap='innerHTML' 
    _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
    <?= lang('Purchasing.labelRequestProcurement') ?>
</button>

<?php endif ?>


<!-- class="btn btn-primary text-decoration-none mb-1 me-1" -->
<?php if (auth()->user()->can('storerequisitions.edit') && $requisition->approval_status === 'draft'): ?>
<a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill me-1" href="<?= url_to('storerequisition-edit', $requisition->hash_id) ?>"><?= lang('Purchasing.edit') ?></a>
<?php endif ?>


<?php if (auth()->user()->can('storerequisitions.print') && $requisition->approval_status === 'approved'): ?>
<a class="d-inline-flex align-items-center btn btn-dark text-decoration-none rounded-pill me-1 d-none" target="_blank" href="<?= url_to('purchaserequisition-print', $requisition->hash_id) ?>"><span class="fas fa-print"></span></a>
<?php endif ?>


<div class="btn-group">
  <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots-new" data-bs-toggle="dropdown" aria-expanded="false" title="More actions"></button>
  <ul class="dropdown-menu">
   
    <li>
      <a href="#" class="dropdown-item" onclick="confirmCopy(event, '<?= url_to('purchaserequisition-duplicate', $requisition->id) ?>')">
      <span class="fas fa-copy me-3"></span> <?= lang('Purchasing.copy') ?>
      </a>
    </li>

    <?php if (auth()->user()->can('storerequisitions.view') && $requisition->approval_status === 'approved'): ?>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item d-none" target="_blank" href="<?= url_to('purchaserequisition-print', $requisition->hash_id) ?>"><span class="fas fa-print me-3"></span> <?= lang('Purchasing.print') ?></a></li>
    <?php endif ?>

  </ul>
</div>


</div>

</div>
</x-page-head>

<div class="row justify-content-end">
<div class="col-auto">
<!-- 'draft','pending_supervisor','approved_by_supervisor','pending_procurement','approved_by_procurement','rejected','issued' -->
<?php if (isset($requisition->id)): ?>
<ul class="odoo-stepper">
    <li class="step <?= ($requisition->approval_status == 'draft') ? 'active' : '' ?>">Draft</li>
    <li class="step <?= ($requisition->approval_status == 'pending_supervisor') ? 'active' : '' ?>">Pending supervisor</li>
    <li class="step <?= ($requisition->approval_status == 'pending_procurement') ? 'active' : '' ?>">Pending procurement</li>
    <li class="step <?= ($requisition->approval_status == 'approved_by_procurement') ? 'active' : '' ?>">Approved</li>
</ul>
<?php endif ?>

</div>
</div>


<x-admin-box>

<!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2><?= ucfirst(lang('Purchasing.storeRequisition')) ?></h2>
        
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


    <?= view('App\Modules\Purchasing\Views\store_requisitions\_header_info', ['department' => $department, 'requestor' => $requestor, 'approver' => $approver, 'requisition' => $requisition]) ?>

</x-admin-box>

<x-admin-box>
    <h4 class="mb-3"><?= lang('Purchasing.items') ?></h4>
    <!-- Invoice Table -->
    <div class="table-responsive">
        <?= view('App\Modules\Purchasing\Views\store_requisitions\_items_list', ['items' => $items]) ?>
    </div>

</x-admin-box>

<div id="modals-container"></div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
  function confirmCopy(event, url) {
    event.preventDefault();
    Swal.fire({
      title: 'Copy request?',
      text: "Do you want to create a copy of this store requisition?",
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