<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<x-page-head>
<div class="row">
    <div class="col">
        <a href="<?= $backLink ?>" class="back">&larr; <?= lang('Purchasing.storeRequisitionsTitle') ?></a>
    </div>

    <div class="col-auto">
        <?php if ($requisition->approval_status === 'draft'): ?>

            <button class="btn btn-primary rounded-pill px-4 me-1" 
                hx-get="<?= url_to('show-store-requisition-form-submit-for-pending-supervisor', $requisition->hash_id) ?>" 
                hx-target='#modals-container' hx-trigger="click" hx-swap='innerHTML'
                _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
                <?= lang('Purchasing.requestForApproval') ?>
            </button>

            <?php if (auth()->user()->can('storerequisitions.edit')): ?>
                <a class="btn btn-primary text-decoration-none rounded-pill px-4 me-1" href="<?= url_to('storerequisition-edit', $requisition->hash_id) ?>">
                    <?= lang('Purchasing.edit') ?>
                </a>
            <?php endif; ?>

        <?php endif; ?>

        <?php if ($requisition->approval_status === 'pending_supervisor'): ?>
            <?php if ($user->inGroup('procurement_manager')): ?>
                <a class='btn btn-outline-secondary rounded-pill text-decoration-none px-4 me-1'
                    hx-get='<?= url_to('show-store-requisition-form-return-to-draft', $requisition->hash_id) ?>' 
                    hx-target='#modals-container' hx-swap='innerHTML'
                    _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
                    <?= lang('Purchasing.labelReturnToDraft') ?>
                </a>
            <?php endif; ?>

            <?php if ($isSupervisor || (is_array($managedDeptIds) && count($managedDeptIds) > 0)): ?>
                <button class='btn btn-primary rounded-pill px-4 me-1'
                    hx-get="<?= url_to('show-store-requisition-form-submit-for-pending-procurement', $requisition->hash_id) ?>" 
                    hx-target='#modals-container' hx-swap='innerHTML'
                    _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
                    <?= lang('Purchasing.labelForwardToProcurement') ?>
                </button>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($requisition->approval_status === 'pending_procurement'): ?>
            <?php if ($user->inGroup('procurement_manager') && auth()->user()->can('storerequisitions.approve')): ?>
                <a class='btn btn-primary rounded-pill text-decoration-none px-4 me-1' 
                    hx-get='<?= url_to('show-requisition-form-submit-for-approval', $requisition->hash_id) ?>' 
                    hx-target='#modals-container' hx-swap='innerHTML'
                    _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
                    <?= lang('Purchasing.labelVerifyAndForward') ?>
                </a>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($requisition->approval_status === 'pending_gm'): ?>
            <?php if ($user->inGroup('general_manager') && auth()->user()->can('storerequisitions.approve')): ?>
                <a class='btn btn-outline-secondary rounded-pill text-decoration-none px-4 me-1' 
                    hx-get='<?= url_to('show-store-requisition-form-return-to-draft', $requisition->hash_id) ?>' 
                    hx-target='#modals-container' hx-swap='innerHTML'
                    _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
                    <?= lang('Purchasing.labelReturnToDraft') ?>   
                </a>

                <a class='btn btn-primary rounded-pill text-decoration-none px-4 me-1' 
                    hx-get='<?= url_to('show-requisition-form-submit-for-approval', $requisition->hash_id) ?>' 
                    hx-target='#modals-container' hx-swap='innerHTML'
                    _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
                    <?= lang('Purchasing.labelFinalApprove') ?>
                </a>
            <?php endif; ?>
        <?php endif ?>


        <?php
        $approvalStatus = ['approved', 'converted_to_pr', 'converted_to_po'];

         if (in_array($requisition->approval_status, $approvalStatus)): ?>

            <?php if (auth()->user()->inGroup('store_keeper') && !$requisition->is_converted_to_pr): ?>
                <a href="<?= url_to('store-requisition-convert-pr', intval($requisition->id)) ?>" 
                   onclick="convertPR(event, this.href)"
                   class="btn btn-outline-danger rounded-pill text-decoration-none px-4 me-1">
                    <?= lang('Purchasing.convertPr') ?>
                </a>
            <?php endif; ?>

        <div class="d-flex justify-content-end mb-3 d-none">
            <?php if (auth()->user()->can('storerequisitions.print')): ?>
                <a class="btn btn-outline-dark text-decoration-none px-4 rounded-pill mb-1 me-2" target="_blank" href="<?= url_to('storerequisition-print', $requisition->hash_id) ?>">
                    <i class="fas fa-print me-2"></i> Print
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </div>
</div>


</x-page-head>

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($requisition->id)): ?>
<?= renderStepper($requisition->approval_status, 'store_requisitions') ?>
<?php endif ?>

</div>
</div>


        <?php if ($requisition->is_converted_to_pr): ?>
            <div class="alert alert-info d-flex align-items-center" role="alert">
                <i class="fas fa-exchange-alt me-3 fa-2x"></i>
                <div>
                    <h5 class="alert-heading mb-1"><?= lang('Purchasing.convertedToPurchaseRequisition') ?></h5>
                    <p class="mb-0">
                        <?= lang('Purchasing.handledByPurchasing') ?>
                        <strong>Linked PR:</strong> 
                        <a href="<?= site_url('admin/purchasing/purchase-requisitions/show/' . $purchaseRequisition->hash_id) ?>" class="alert-link">
                            <?= $purchaseRequisition->reference_number ?? 'View PR Detail' ?>
                        </a> 
                        <span class="ms-3 text-muted">| <?= lang('Purchasing.convertedBy') ?>: <?= $requisition->store_keeper_first_name ?> <?= $requisition->store_keeper_last_name ?></span>
                    </p>
                </div>
            </div>
        <?php endif; ?>   

    <x-admin-box>
    <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div>
            <h2><?= ucfirst(lang('Purchasing.storeRequisition')) ?></h2>

        <?php if ($requisition->reference_number): ?>
            <span class="badge bg-secondary rounded-pill">
                <i class="fas fa-hashtag me-1"></i> SR-<?= esc($requisition->reference_number) ?>
            </span>
        <?php endif; ?>            
            
          </div>
          <div class="text-end">
            <h5><?= $company->company_name ?? '' ?></h5>
            <p>
              <?= $company->address ?? '' ?><br>
              Email<?= lang('Purchasing.colon') ?> <?= $company->email ?? '' ?><br>
              <span class="d-none">Phone<?= lang('Purchasing.colon') ?> <?= $company->telephone_number ?? '' ?> </span>
            </p>
          </div>
        </div>

    <!-- Header Info Partial -->
    <?= view('App\Modules\Purchasing\Views\store_requisitions\_header_info', [
        'requisition' => $requisition, 
        'supervisor' => $supervisor
    ]) ?>

    </x-admin-box>

<x-admin-box>
    <h4 class="mb-3"><?= lang('Purchasing.items') ?></h4>
    <div class="table-responsive">
        <?= view('App\Modules\Purchasing\Views\store_requisitions\_items_list', ['items' => $items]) ?>
    </div>

<?php if (!empty($requisition->notes)): ?>
    <h6><?= lang('Purchasing.labelNotes') ?></h6>
        <div>
            <?= !empty($requisition->notes) ? nl2br(esc($requisition->notes)) : 'No notes have been added for this requisition.' ?>
        </div>
<?php endif; ?>        

</x-admin-box>

<div id="modals-container"></div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>
    
    /**
     * SweetAlert confirmation for converting SR to PR.
     * @param {Event} event - The click event.
     * @param {string} url - The URL to redirect to upon confirmation.
     */
    function convertPR(event, url) {
        event.preventDefault(); // Stop the link from opening immediately
        
        Swal.fire({
            title: "<?= lang('Purchasing.convertPRTitle') ?>",
            text: "<?= lang('Purchasing.convertPRText') ?>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33', // Red color to indicate an important action
            cancelButtonColor: '#6c757d',
            confirmButtonText: "<?= lang('Purchasing.confirmButtonTextConvert') ?>",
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl)
    })
})
</script>

<?php $this->endSection() ?>