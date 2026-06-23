<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>" class="back">&larr;
<?= lang('Purchasing.storeIssueVouchersTitle') ?></a>
</div>

<div class="col-auto">

<?php 
$isDraft   = (auth()->user()->can('storeissuevouchers.submit') && $voucher->status === 'draft');
$isPending = (auth()->user()->can('storeissuevouchers.approve') && $voucher->status === 'pending');

if ($isDraft || $isPending): 
    // Determine button colors and icons dynamically
    $btnClass  = $isDraft ? 'btn-primary' : 'btn-success'; 
    $iconClass = $isDraft ? 'fa-paper-plane' : 'fa-check';
?>
    <a href="#" class="d-inline-flex align-items-center btn <?= $btnClass ?> text-decoration-none px-4 rounded-pill me-1"
       hx-get="<?= $adminLink ?>approval-modal/<?= $voucher->id ?>"
       hx-target="#modals-container"
       hx-trigger="click"
       hx-swap="innerHTML">
         <i class="fas <?= $iconClass ?> me-2"></i>
         <?= $isDraft ? lang('Purchasing.labelSubmitApproval') : lang('Purchasing.labelApproveVoucher') ?>
    </a> 
<?php endif ?>

<!-- Edit -->
<?php if (auth()->user()->can('storeissuevouchers.edit') && $voucher->status === 'draft'): ?>
<a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-4 rounded-pill me-1" href="<?= url_to('store-issue-voucher-edit', $voucher->hash_id) ?>"><i class="fas fa-pencil-alt me-2"></i><?= lang('Purchasing.edit') ?></a>
<?php endif ?>


<!-- Print -->
<?php if (auth()->user()->can('storeissuevouchers.view') && $voucher->status === 'approved'): ?>

<a class="btn btn-outline-dark text-decoration-none px-4 rounded-pill mb-1 me-2" target="_new" href="<?= url_to('store-issue-voucher-print', $voucher->hash_id) ?>"><i class="fas fa-print me-1"></i> <?= lang('Purchasing.print') ?></a>

<?php endif ?>

<div class="btn-group">
  <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots-new" data-bs-toggle="dropdown" aria-expanded="false" title="More actions"></button>
  <ul class="dropdown-menu">
   
    <li style="display: none;">
      <a href="#" class="dropdown-item" onclick="confirmCopy(event, '<?= url_to('store-issue-voucher-duplicate', $voucher->id) ?>')">
      <span class="fas fa-copy me-3"></span> <?= lang('Purchasing.copy') ?>
      </a>
    </li>

    <?php if (auth()->user()->can('storeissuevouchers.view') && $voucher->status === 'approved'): ?>
        <li style="display: none;"><hr class="dropdown-divider"></li>

        <li><a class="dropdown-item" target="_new" href="<?= url_to('store-issue-voucher-print', $voucher->hash_id) ?>"><span class="fas fa-print me-3"></span> <?= lang('Purchasing.print') ?></a></li>
    
    <?php endif ?>


  </ul>
</div>
</div>
</div>
</x-page-head>

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($voucher->id)): ?>
<?= renderStepper($voucher->status, 'store_issues') ?>
<?php endif ?>
</div>
</div>

<x-admin-box>
<!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2><?= ucfirst(lang('Purchasing.storeIssueVouchersTitle')) ?></h2>
        
      </div>
      <div class="text-end">
        <h5><?= $company->company_name ?? '' ?></h5>
        <p>
          <?= $company->address ?? '' ?><br>
          Email<?= lang('Purchasing.colon') ?> <?= $company->email ?? '' ?>
        </p>
      </div>
    </div>

<?= view('App\Modules\Purchasing\Views\store_issue_vouchers\_header_info', ['voucher' => $voucher, 'adminLink' => $adminLink]) ?>

</x-admin-box>


<x-admin-box>
<h5 class="mb-3"><?= lang('Purchasing.items') ?></h5>    

    <!-- Store Issue Voucher items Table -->
    <div class="table-responsive">
        <?= view('App\Modules\Purchasing\Views\store_issue_vouchers\_items_list', ['items' => $items, 'voucher' => $voucher]) ?>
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
      text: "Do you want to create a copy of this Store Issue Voucher?",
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
    /**
     * Custom handler to intercept the click, show SweetAlert, and then trigger HTMX POST.
     * @param {Event} event - The click event.
     * @param {string} url - The final target URL for the HTMX POST.
     * @param {string} status - The current status which dictates the confirmation message.
     */
    function approveSiv(event, url, status) {
        // 1. Prevent the default form submission/HTMX trigger
        event.preventDefault(); 
        const form = event.target.closest('form');

        // 2. Define SweetAlert messages based on the status
            const messages = {
                submitted: { 
                    title: 'Confirm submission?', 
                    text: 'Are you sure you want to submit this draft SIV for approval?', 
                    icon: 'info',
                    confirmButtonText: 'Yes, Submit' 
                },
                approved: { 
                    title: 'Final approval?', 
                    text: 'Approving this SIV will deduct raw materials from stock and mark the Production Order as IN-PROGRESS. This cannot be undone.', 
                    icon: 'warning',
                    confirmButtonText: 'Yes, Approve & Issue' 
                },
                issued: { 
                    title: 'Issue Materials?', 
                    text: 'Confirming issuance will immediately deduct required materials from inventory. This action is irreversible.', 
                    icon: 'warning',
                    confirmButtonText: 'Yes, Issue Stock' 
                },
            };

        const config = messages[status] || messages['approved'];

        // 3. Show SweetAlert confirmation dialog
        Swal.fire({
            title: config.title,
            text: config.text,
            icon: config.icon,
            showCancelButton: true,
            confirmButtonColor: '#10B981', // green-500
            //cancelButtonColor: '#EF4444', // red-500
            confirmButtonText: config.confirmButtonText
        }).then((result) => {
            if (result.isConfirmed) {
                // 4. If confirmed, show a processing spinner and trigger HTMX
                Swal.fire({
                    title: 'Processing...',
                    text: 'Sending request to deduct stock and update voucher status...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // 5. Manually trigger the HTMX POST request
                // The 'source' option tells HTMX to include the inputs from this form
                htmx.ajax('POST', url, {
                    source: form, 
                    target: '#hx_response', // Target div to display potential response fragments
                    swap: 'innerHTML' // Swap the content of the target
                });
            }
        });
    }

    // 6. Single consolidated event listener for HTMX responses
    document.addEventListener('htmx:afterRequest', function(event) {
        // Check if the current request was triggered by our form
        if (event.detail.target && event.detail.target.id === 'hx_response') {
            Swal.close(); // Dismiss the 'Processing' spinner

            const xhr = event.detail.xhr;
            const status = xhr.status;
            const contentType = xhr.getResponseHeader('Content-Type');
            
            // Handle JSON responses (like your CodeIgniter JSON response)
            if (contentType && contentType.includes('application/json')) {
                try {
                    const data = JSON.parse(xhr.responseText);
                    
                    if (data.status === 'success') {
                        // Show success message
                        Swal.fire({
                            title: "Transaction Complete!",
                            text: data.message,
                            icon: "success",
                            confirmButtonText: 'OK',
                            timer: 5000
                        }).then((result) => {
                            // Refresh the page after user clicks OK or timer expires
                            window.location.reload();
                        });
                        
                    } else if (data.status === 'error') {
                        // Show error message
                        Swal.fire({
                            title: "Approval failed",
                            text: data.message,
                            icon: "error",
                            confirmButtonText: 'OK'
                        });
                    }
                    
                } catch (e) {
                    // JSON parsing error
                    Swal.fire({
                        title: "Error!",
                        text: "Invalid response from server",
                        icon: "error",
                        confirmButtonText: 'OK'
                    });
                }
            } 
            // Handle non-JSON responses (fallback)
            else if (status >= 200 && status < 300) {
                // Success for non-JSON responses - refresh page
                Swal.fire({
                    title: "Transaction Complete!",
                    text: "SIV approved, mark the Production Order as IN-PROGRESS, and stock deduct successfully.",
                    icon: "success",
                    confirmButtonText: 'OK',
                    timer: 3000
                }).then((result) => {
                    window.location.reload();
                });
            } else {
                // Error for non-JSON responses
                let errorText = `Server error: ${status}`;
                try {
                    const errorResponse = JSON.parse(xhr.responseText);
                    errorText = errorResponse.message || errorText;
                } catch (e) {
                    // Not JSON, use status text
                    errorText = xhr.statusText || errorText;
                }
                
                Swal.fire({
                    title: "Error!",
                    text: errorText,
                    icon: "error",
                    confirmButtonText: 'OK'
                });
            }
        }
    });


// Handle Dispatch button clicks
$(document).on('click', '.dispatch-transfer-btn', function(e) {
    e.preventDefault();
    e.stopPropagation();
    
    const transferId = $(this).data('voucher-id');
    const transferRef = $(this).data('voucher-ref');
    
    if (typeof htmx !== 'undefined') {
            htmx.ajax('GET', `<?= $adminLink ?>approval-modal/${transferId}`, {
                target: '#modals-container',
                swap: 'innerHTML'
            });
        }
    
});

</script>

<?php $this->endSection() ?>