<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>"
class="back">&larr;
<?= lang('Purchasing.goodsReceivingVouchersTitle') ?></a>
</div>

<div class="col-auto">

        <!-- This is where server messages (success/error) from HTMX response will appear -->
        <div id="hx_response" style="display: none;"></div>
        

        <form id="grv-form-1234">
                        
            <!-- Hidden inputs are still needed to send data to the backend -->
            <input type="hidden" name="hash_id" value="<?= $grv->hash_id ?>">
            
            <?php if ($grv->status === 'draft'): ?>
                <input type="hidden" name="status" value="received">
                

            <?php elseif ($grv->status === 'received'): ?>
                <input type="hidden" name="status" value="approved">
                <button type="button"
                        onclick="approveGrv(event, '<?= $adminLink . 'approve/' . $grv->id ?>', 'approved')"
                        class="btn btn-success d-inline-flex align-items-center text-decoration-none px-3 rounded-pill me-1">
                    <?= lang('Purchasing.approveAddStock') ?>
                </button>
           
            <?php endif; ?>


            <!-- 'draft','pending_inspection','inspected','posted','received','checked','approved','rejected' -->

        <?php if ($grv->approval_status === 'draft'): ?>

            <?php if ($user->inGroup('store_keeper')): ?>
                <input type="hidden" name="status" value="received">
                <!-- Button received -->

            <?php endif; ?>
           
           
        <?php endif; ?>

        <!-- Received -->
        <?php if ($grv->approval_status === 'received'): ?>
             <?php if ($user->inGroup('procurement_manager')): ?>
                <input type="hidden" name="status" value="approved">
                <a onclick="approveGrv(event, '<?= $adminLink . 'approve/' . $grv->id ?>', 'approved')"
                        class="btn btn-info d-inline-flex align-items-center text-decoration-none px-3 rounded-pill me-1">
                    <?= lang('Purchasing.submitForApproval') ?></a>                

            <?php endif; ?>

        <?php endif; ?>


        


<?php if (auth()->user()->can('goodsreceiving.edit') && $grv->status !== 'approved'): ?>
<a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill me-1" href="<?= url_to('grv-edit', $grv->hash_id) ?>"><?= lang('Purchasing.edit') ?></a>
<?php endif ?>

<?php if (auth()->user()->can('goodsreceiving.view') && $grv->status === 'approved'): ?>
<a class="d-inline-flex align-items-center btn btn-outline-dark text-decoration-none rounded-pill me-1" target="_blank" href="<?= url_to('grv-print', $grv->hash_id) ?>"><?= lang('Purchasing.print') ?></a>
<?php endif ?>


<div class="btn-group">
  <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots-new" data-bs-toggle="dropdown" aria-expanded="false" title="More actions"></button>
  <ul class="dropdown-menu">   
    <?php if (auth()->user()->can('goodsreceiving.view')): ?>
    <li class="d-none"><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" target="_new" href="<?= url_to('grv-print', $grv->hash_id) ?>"><span class="fas fa-print me-3"></span> <?= lang('Purchasing.print') ?></a></li>
    <?php endif ?>
  </ul>
</div>

</form>
</div>

</div>
</x-page-head>

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($grv->id)): ?>
<?= renderStepper($grv->status, 'goods_receiving') ?>
<?php endif ?>
</div>
</div>

<x-admin-box>

<!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <h2><?= lang('Purchasing.labelGoodsReceivingVoucher') ?></h2>
        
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

    <?= view('App\Modules\Purchasing\Views\goods_receiving\_header_info', ['grv' => $grv, 'supplier' => $supplier, 'order' => $order, 'creator' => $creator, 'adminLink' => $adminLink]) ?>

</x-admin-box>    

<x-admin-box>
<h5 class="mb-3"><?= lang('Purchasing.items') ?></h5>
<div class="table-responsive">
    <?= view('App\Modules\Purchasing\Views\goods_receiving\_items_list', ['items' => $items, 'grandTotal' => $grandTotal]) ?>
</div>
<?= view('App\Modules\Purchasing\Views\goods_receiving\_footer_info', ['grv' => $grv]) ?>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>
    /**
     * Custom handler to intercept the click, show SweetAlert, and then trigger HTMX POST.
     * @param {Event} event - The click event.
     * @param {string} url - The final target URL for the HTMX POST.
     * @param {string} status - The current status which dictates the confirmation message.
     */
    function approveGrv(event, url, status) {
        // 1. Prevent the default form submission/HTMX trigger
        event.preventDefault(); 
        const form = event.target.closest('form');

        // 2. Define SweetAlert messages based on the status
        const messages = {
            submitted: { 
                title: 'Confirm submission?', 
                text: 'Are you sure you want to submit this draft GRV for approval?', 
                icon: 'info',
                confirmButtonText: 'Yes, Submit' 
            },
            approved: { 
                title: 'Final approval?', 
                text: 'Approving this GRN will add items to your inventory and mark the Goods Received Voucher as APPROVED. This action cannot be reversed.', 
                icon: 'warning',
                confirmButtonText: 'Yes, Approve & Receive' 
            }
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
                    text: 'Sending request to add stock and update voucher status...',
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
                            title: "Error!",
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
                    text: "GRV approved, and stock added successfully.",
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
</script>

<?php $this->endSection() ?>