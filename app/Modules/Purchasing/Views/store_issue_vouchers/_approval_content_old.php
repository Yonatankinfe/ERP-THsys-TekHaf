<div class="modal-body">

<?= view('App\Modules\Purchasing\Views\store_issue_vouchers\_approval_messages') ?>

<div id="dispatch-alerts"></div>

<!-- Transfer Details -->
<div class="alert alert-info">
    <strong><?= lang('Inventory.labelReference') ?>:</strong> <?= esc($voucher->reference_number) ?><br>
    <strong><?= lang('Inventory.labelFrom') ?>:</strong> <?= esc($voucher->source_location_name) ?><br>
    <strong><?= lang('Inventory.labelTo') ?>:</strong> <?= esc($voucher->destination_location_name) ?><br>
    <strong><?= lang('Inventory.labelTransferDate') ?>:</strong> <?= esc($voucher->transfer_date) ?>
</div>

<!-- Items Table -->
<h6><?= lang('Inventory.labelItemsToDispatch') ?></h6>
<div class="table-responsive">
    <table class="table table-sm table-hover">
        <thead>
            <tr>
                <th><?= lang('Inventory.labelItemCode') ?></th>
                <th><?= lang('Inventory.labelDescription') ?></th>
                <th><?= lang('Inventory.labelQuantity') ?></th>
                <th><?= lang('Inventory.labelFromLocation') ?></th>
                <th><?= lang('Inventory.labelAvailableStock') ?></th>
                <th><?= lang('Inventory.labelStatus') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php $canDispatch = true; ?>
            <?php foreach ($items as $item): ?>
                <?php 
                $hasStock = ($item->available_stock >= $item->quantity);
                if (!$hasStock) $canDispatch = false;
                ?>
                <tr>
                    <td><?= esc($item->item_code) ?></td>
                    <td><?= mb_strtoupper(esc($item->item_description)) ?? 'N/A' ?></td>
                    <td class="fw-bold"><?= esc($item->quantity) ?></td>
                    <td><?= esc($item->source_location_name ?? 'N/A') ?></td>
                    <td>
                        <span class="<?= $hasStock ? 'text-success' : 'text-danger' ?>">
                            <?= esc($item->available_stock) ?>
                            <?php if ($hasStock): ?>
                                <i class="fas fa-check-circle"></i>
                            <?php else: ?>
                                <i class="fas fa-exclamation-triangle"></i>
                            <?php endif; ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($hasStock): ?>
                            <span class="badge bg-success rounded-pill px-3"><?= lang('Inventory.labelOK') ?></span>
                        <?php else: ?>
                            <span class="badge bg-danger rounded-pill px-3"><?= lang('Inventory.labelInsufficientStock') ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (!$canDispatch): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i> 
        <?= lang('Inventory.labelSomeItemsInsufficientStock') ?>
    </div>
<?php endif; ?>

<form id="dispatch-form" 
      hx-post="<?= url_to('stocktransfer-dispatch-execute', $voucher->id) ?>"
      hx-target="#dispatch-alerts"
      hx-swap="innerHTML"
      hx-indicator="#dispatch-submit-indicator"
      hx-on::after-request="if(event.detail.successful) { setTimeout(closeModal, 1500); }">
    
    <!-- Dispatch Date -->
    <div class="mb-3 mt-3">
        <label for="dispatch_date" class="form-label"><?= lang('Inventory.labelDispatchDate') ?> <span class="text-danger">*</span></label>
        <input type="datetime-local" 
               id="dispatch_date"
               name="dispatch_date" 
               value="<?= date('Y-m-d\TH:i', strtotime('now')) ?>"
               class="form-control"
               required>
    </div>
    
    <!-- Remarks -->
    <div class="mb-3">
        <label for="remarks" class="form-label"><?= lang('Inventory.labelRemarks') ?> (<?= lang('Inventory.labelOptional') ?>)</label>
        <textarea id="remarks"
                  name="remarks" 
                  class="form-control" 
                  rows="2"
                  placeholder="<?= lang('Inventory.labelAdditionalNotes') ?>"></textarea>
    </div>
    
    <div class="modal-footer border-top-0">
        <button type="submit" 
                class="btn btn-primary px-3 rounded-pill"
                <?= !$canDispatch ? 'disabled' : '' ?>
                id="dispatch-submit">
            <span id="dispatch-submit-indicator" class="spinner-border spinner-border-sm d-none" role="status"></span>
            <i class="fas fa-truck"></i> <?= lang('Inventory.labelConfirmDispatch') ?>
        </button>
        <button type="button" class="btn btn-light px-3 rounded-pill" onclick="closeModal()">
            <i class="fas fa-times"></i> <?= lang('Inventory.labelClose') ?>
        </button>        
    </div>
</form>

</div>

<script>
// Handle form submission button state
document.getElementById('dispatch-form')?.addEventListener('htmx:configRequest', function(evt) {
    // Show loading state on button
    const submitBtn = document.getElementById('dispatch-submit');
    const indicator = document.getElementById('dispatch-submit-indicator');
    if (submitBtn && indicator) {
        submitBtn.disabled = true;
        indicator.classList.remove('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'none';
    }
});

// Reset button state after request
document.getElementById('dispatch-form')?.addEventListener('htmx:afterRequest', function(evt) {
    const submitBtn = document.getElementById('dispatch-submit');
    const indicator = document.getElementById('dispatch-submit-indicator');
    if (submitBtn && indicator) {
        submitBtn.disabled = false;
        indicator.classList.add('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'inline-block';
    }
    
    // Close modal on success
    if (evt.detail.successful && evt.detail.xhr.response.includes('success')) {
        setTimeout(closeModal, 1500);
        
        // Refresh parent page content if needed
        if (typeof refreshTransferList === 'function') {
            setTimeout(refreshTransferList, 2000);
        } else {
            // Reload page to show updated status
            setTimeout(() => window.location.reload(), 2000);
        }
    }
});
</script>