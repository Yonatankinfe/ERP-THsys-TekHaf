<?php
use App\Modules\Purchasing\Constants\GoodsReceivingStatus;

$this->extend('master') ?>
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

<!-- Status-based actions using permissions -->
<?php if ($grv->status === GoodsReceivingStatus::DRAFT): ?>
    <?php if ($canApprove ?? false): ?>
        <!-- Submit for Approval -->
        <form id="grv-form" class="d-inline">
            <input type="hidden" name="hash_id" value="<?= $grv->hash_id ?>">
            <input type="hidden" name="status" value="approved">
            <button type="button"
                    onclick="approveGrv(event, '<?= $adminLink . 'approve/' . $grv->id ?>', 'approved')"
                    class="d-inline-flex align-items-center btn btn-success text-decoration-none px-4 rounded-pill me-1">
                <i class="fas fa-check-circle me-2"></i>
                <?= lang('Purchasing.submitForApproval') ?> 
            </button>
        </form>
    <?php endif; ?>
<?php endif; ?>

<!-- Edit button - only for draft/received status -->
<?php if ($canEdit ?? false): ?>
    <a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-4 rounded-pill me-1" 
       href="<?= url_to('grv-edit', $grv->hash_id) ?>">
        <i class="fas fa-edit me-2"></i><?= lang('Purchasing.edit') ?>
    </a>
<?php endif; ?>

<!-- Print button - only for printable statuses -->
<?php if (($canPrint ?? false) && GoodsReceivingStatus::isPrintable($grv->status)): ?>
    <a class="d-inline-flex align-items-center btn btn-outline-dark text-decoration-none rounded-pill me-1" 
       target="_blank" 
       href="<?= url_to('grv-print', $grv->hash_id) ?>">
        <i class="fas fa-print me-2"></i> <?= lang('Purchasing.print') ?>
    </a>
<?php endif; ?>

<!-- More Actions Dropdown -->
<div class="btn-group">
    <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots-new" data-bs-toggle="dropdown" aria-expanded="false" title="More actions"></button>
    <ul class="dropdown-menu">   
        <?php if (GoodsReceivingStatus::isPrintable($grv->status)): ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" target="_new" href="<?= url_to('grv-print', $grv->hash_id) ?>">
                <span class="fas fa-print me-3"></span> <?= lang('Purchasing.print') ?>
            </a></li>
        <?php endif; ?>
    </ul>
</div>

<!-- Response container for HTMX -->
<div id="hx_response" style="display: none;"></div>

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
        <?php if ($grv->reference_number): ?>
            <span class="badge bg-secondary rounded-pill">
                <i class="fas fa-hashtag me-1"></i> <?= esc($grv->reference_number) ?>
            </span>
        <?php endif; ?>
    </div>
    <div class="text-end">
        <h5><?= esc($company->company_name ?? '') ?></h5>
        <p>
            <?= esc($company->address ?? '') ?><br>
            Email<?= lang('Purchasing.colon') ?> <?= esc($company->email ?? '') ?>
        </p>
    </div>
</div>

<!-- Header Info Partial -->
<?= view('App\Modules\Purchasing\Views\goods_receiving\_header_info', [
    'grv' => $grv, 
    'supplier' => $supplier, 
    'purchaseOrder' => $purchaseOrder, 
    'creator' => $creator, 
    'adminLink' => $adminLink
]) ?>

</x-admin-box>    

<x-admin-box>
    <div class="row">
        <div class="col">
            <h5 class="mb-3"><?= lang('Purchasing.items') ?></h5>    
        </div>
        <div class="col-auto">
            <button onclick="copyToExcel()" class="btn btn-success btn-sm">
                <i class="fa fa-file-excel me-1"></i> <?= lang('Purchasing.copyToExcel') ?>
            </button>    
        </div>
    </div>
    
    <div class="table-responsive">
        <?= view('App\Modules\Purchasing\Views\goods_receiving\_items_list', [
            'items' => $items, 
            'grandTotal' => $grandTotal
        ]) ?>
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
    // Prevent default form submission
    event.preventDefault(); 
    const form = event.target.closest('form');

    // Define SweetAlert messages based on the status
    const messages = {
        submitted: { 
            title: 'Confirm submission?', 
            text: 'Are you sure you want to submit this draft GRV for approval?', 
            icon: 'info',
            confirmButtonText: 'Yes, Submit' 
        },
        approved: { 
            title: 'Final approval?', 
            text: 'Approving this GRV will add items to your inventory and mark the Goods Received Voucher as APPROVED. This action cannot be reversed.', 
            icon: 'warning',
            confirmButtonText: 'Yes, Approve & Receive' 
        }
    };

    const config = messages[status] || messages['approved'];

    // Show SweetAlert confirmation dialog
    Swal.fire({
        title: config.title,
        text: config.text,
        icon: config.icon,
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        confirmButtonText: config.confirmButtonText,
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show processing spinner
            Swal.fire({
                title: 'Processing...',
                text: 'Sending request to add stock and update voucher status...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Manually trigger the HTMX POST request
            htmx.ajax('POST', url, {
                source: form, 
                target: '#hx_response',
                swap: 'innerHTML'
            });
        }
    });
}

// Consolidated event listener for HTMX responses
document.addEventListener('htmx:afterRequest', function(event) {
    // Check if the current request was triggered by our form
    if (event.detail.target && event.detail.target.id === 'hx_response') {
        Swal.close(); // Dismiss the 'Processing' spinner

        const xhr = event.detail.xhr;
        const status = xhr.status;
        const contentType = xhr.getResponseHeader('Content-Type');
        
        // Handle JSON responses
        if (contentType && contentType.includes('application/json')) {
            try {
                const data = JSON.parse(xhr.responseText);
                
                if (data.success) {
                    // Show success message
                    Swal.fire({
                        title: "Transaction Complete!",
                        text: data.message || 'GRV approved successfully.',
                        icon: "success",
                        confirmButtonText: 'OK',
                        timer: 5000
                    }).then(() => {
                        // Refresh the page
                        window.location.reload();
                    });
                    
                } else {
                    // Show error message
                    Swal.fire({
                        title: "Error!",
                        text: data.message || 'An error occurred.',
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
            // Success for non-JSON responses
            Swal.fire({
                title: "Transaction Complete!",
                text: "GRV approved successfully.",
                icon: "success",
                confirmButtonText: 'OK',
                timer: 3000
            }).then(() => {
                window.location.reload();
            });
        } else {
            // Error for non-JSON responses
            let errorText = `Server error: ${status}`;
            try {
                const errorResponse = JSON.parse(xhr.responseText);
                errorText = errorResponse.message || errorText;
            } catch (e) {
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

// Copy to Excel function
function copyToExcel() {
    let table = document.querySelector('table');
    if (!table) {
        Swal.fire({
            icon: 'error',
            title: 'Table Not Found',
            text: 'No table found to copy.',
            confirmButtonColor: '#d33'
        });
        return;
    }
    
    let range = document.createRange();
    range.selectNode(table);
    window.getSelection().removeAllRanges();
    window.getSelection().addRange(range);
    
    try {
        document.execCommand('copy');
        window.getSelection().removeAllRanges();
        
        Swal.fire({
            icon: 'success',
            title: 'Copied successfully!',
            text: 'Table data copied to clipboard. You can now paste it in Excel (Ctrl+V)',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
    } catch(err) {
        Swal.fire({
            icon: 'error',
            title: 'Copy Failed',
            text: 'Unable to copy table data. Please try again.',
            confirmButtonColor: '#d33'
        });
    }
}
</script>

<?php $this->endSection() ?>