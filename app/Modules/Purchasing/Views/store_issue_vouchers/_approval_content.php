<div class="modal-body">

<!-- Alert container for HTMX responses -->
<div id="approval-alerts"></div>


<div class="row mb-4">
  <div class="col-md-6">
    <!-- Check if it's Internal vs External for the recipient label -->
    <?php if ($voucher->transaction_type === 'internal'): ?>
        <h6 class="mb-1"><?= mb_strtoupper(lang('Purchasing.labelIssuedTo')) ?> <span class="badge bg-<?= $voucher->transaction_type == 'internal' ? 'primary' : 'warning' ?> rounded-pill"><?= mb_strtoupper($voucher->transaction_type) ?></span></h6>
        <p><?= mb_strtoupper($voucher->department_name) ?></p>        
    <?php else: ?>
        <h6 class="mb-1">ISSUED TO <span class="badge bg-<?= $voucher->transaction_type == 'internal' ? 'primary' : 'warning' ?> rounded-pill"><?= mb_strtoupper($voucher->transaction_type) ?></span></h6>
        <p class="mb-0"><?= mb_strtoupper(esc($voucher->customer_name) ?? 'External Entity') ?></p>    
        <p class="mb-0">TIN: <?= esc($voucher->customer_tin) ?? 'N/A' ?></p>
        <p class="mb-0">Phone: <?= esc($voucher->customer_mobile_phone) ?? 'N/A' ?></p>
        
        <div class="row mt-4">        
        <div class="col-md-12">
                <h6 class="border-bottom pb-2 mb-2"><?= lang('Purchasing.labelShippingAndDelivery') ?></h6>
            </div>
        </div>

        <p class="mb-0"><?= lang('Purchasing.labelDeliveryNote') ?>: <?= esc($voucher->delivery_note_number) ?? 'N/A' ?></p>
        <p class="mb-0"><?= lang('Purchasing.labelShippingAddress') ?>: <?= esc($voucher->shipping_address) ?? 'N/A' ?></p>
        <p class="mb-0"><?= lang('Purchasing.labelShippingMethod') ?>: <?= mb_strtoupper(esc($voucher->shipping_method)) ?? 'N/A' ?></p>
        <p class="mb-0"><?= lang('Purchasing.labelTrackingNumber') ?>: <?= esc($voucher->tracking_number) ?? 'N/A' ?></p>
    <?php endif; ?>
  </div>
  
  <div class="col-md-6 text-end">
    <p class="mb-0"><?= lang('Purchasing.labelReference') ?><?= lang('Purchasing.colon') ?> SIV-<?= esc($voucher->reference_number) ?></p>
    <p class="mb-0"><?= lang('Purchasing.labelDate') ?><?= lang('Purchasing.colon') ?> <?= date('d-M-Y', strtotime($voucher->issue_date)) ?></p>

    <p class="mb-0"><?= lang('Purchasing.labelIssuedBy') ?><?= lang('Purchasing.colon') ?> <?= esc($voucher->issuer_full_name) ?? 'Undefined' ?> </p>
    <p class="mb-0"><?= lang('Purchasing.labelIssuedAt') ?><?= lang('Purchasing.colon') ?> <?= esc($voucher->created_at) ?? 'N/A' ?> </p>
    <p><?= lang('Purchasing.labelCurrentStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge(esc($voucher->status)) ?></p>   
        
    
  </div>
</div>

    <?php if (!empty($voucher->notes)): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="info-box p-3 rounded">
                <small class="text-muted">Notes</small>
                <p class="mb-0"><?= nl2br(esc($voucher->notes)) ?></p>
            </div>
        </div>
    </div>
    <?php endif; ?>




<!-- Items Table -->
<h5><?= lang('Purchasing.labelItemsToIssue') ?></h5>
<div class="table-responsive">
    <table class="table table-bordered table-sm table-hover">
        <thead>
            <tr>
                <th><?= lang('Purchasing.labelItemCode') ?></th>
                <th><?= lang('Purchasing.labelDescription') ?></th>
                <th><?= lang('Purchasing.labelQuantity') ?></th>
                <th><?= lang('Purchasing.labelUnitCost') ?></th>
                <th><?= lang('Purchasing.labelTotalCost') ?></th>
                <th><?= lang('Purchasing.labelCurrentStock') ?></th>
                <th><?= lang('Purchasing.labelStatus') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php $totalAmount = 0; $canApprove = true; ?>
            <?php foreach ($items as $index => $item): ?>
                <?php 
                $totalCost = $item->quantity_issued * $item->unit_cost;
                $totalAmount += $totalCost;
                $hasStock = isset($item->stock_sufficient) ? $item->stock_sufficient : ($item->current_stock >= $item->quantity_issued);
                if (!$hasStock) $canApprove = false;
                ?>
                <tr>
                    <td><?= esc($item->item_code) ?></td>
                    <td><?= mb_strtoupper(esc($item->item_description)) ?? 'N/A' ?></td>
                    <td class="fw-bold"><?= number_format($item->quantity_issued, 2) ?> <?= esc($item->unit_of_measure) ?></td>
                    <td><?= number_format($item->unit_cost, 2) ?></td>
                    <td><?= number_format($totalCost, 2) ?></td>
                    <td>
                        <span class="<?= $hasStock ? 'text-success' : 'text-danger' ?>">
                            <?= number_format($item->current_stock ?? 0, 2) ?>
                            <?php if ($hasStock): ?>
                                <i class="fas fa-check-circle"></i>
                            <?php else: ?>
                                <i class="fas fa-exclamation-triangle"></i>
                            <?php endif; ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($hasStock): ?>
                            <span class="badge bg-success rounded-pill px-3"><?= lang('Purchasing.labelAvailable') ?></span>
                        <?php else: ?>
                            <span class="badge bg-danger rounded-pill px-3"><?= lang('Purchasing.labelInsufficientStock') ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot class="table-light">
            <tr>
                <th colspan="4" class="text-end"><?= lang('Purchasing.labelGrandTotal') ?>:</th>
                <th colspan="3"><?= number_format($totalAmount, 2) ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<?php if (!$canApprove): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i> 
        <?= lang('Purchasing.labelSomeItemsInsufficientStock') ?>
    </div>
<?php endif; ?>

<!-- Approval Form -->
<form id="approval-form" 
      hx-post="<?= url_to('store-issue-voucher-process-approval') ?>"
      hx-target="#approval-alerts"
      hx-swap="innerHTML"
      hx-indicator="#approval-submit-indicator">
    
    <input type="hidden" name="voucher_id" value="<?= $voucher->id ?>">
    
    
    <div class="modal-footer border-top-0">
        <button type="submit" 
                class="btn btn-success px-4 rounded-pill"
                <?= !$canApprove ? 'disabled' : '' ?>
                id="approval-submit">
            <span id="approval-submit-indicator" class="spinner-border spinner-border-sm d-none" role="status"></span>
            <i class="fas fa-check-circle"></i> <?= lang('Purchasing.labelConfirmApproval') ?>
        </button>
        <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" onclick="closeModal()">
            <i class="fas fa-times"></i> <?= lang('Purchasing.labelCancel') ?>
        </button>        
    </div>




</form>

</div>

<script>
document.getElementById('approval-form')?.addEventListener('htmx:configRequest', function(evt) {
    const submitBtn = document.getElementById('approval-submit');
    const indicator = document.getElementById('approval-submit-indicator');
    if (submitBtn && indicator) {
        submitBtn.disabled = true;
        indicator.classList.remove('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'none';
    }
});

document.getElementById('approval-form')?.addEventListener('htmx:afterRequest', function(evt) {
    // Re-enable button
    const submitBtn = document.getElementById('approval-submit');
    const indicator = document.getElementById('approval-submit-indicator');
    if (submitBtn && indicator) {
        submitBtn.disabled = false;
        indicator.classList.add('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'inline-block';
    }

    if (!evt.detail.successful || !evt.detail.xhr) return;

    try {
        const response = JSON.parse(evt.detail.xhr.response);

        if (response.success) {
            // Show success alert with countdown
            const CLOSE_AFTER_MS = 3000;
            const alertContainer = document.getElementById('approval-alerts');
            let secondsLeft = Math.round(CLOSE_AFTER_MS / 1000);

            if (alertContainer) {
                alertContainer.innerHTML = `
                    <div class="alert alert-success d-flex align-items-start gap-3 mb-0" role="alert">
                        <i class="fas fa-check-circle fa-lg mt-1 flex-shrink-0"></i>
                        <div>
                            <strong>Approval successful!</strong><br>
                            <span>${escapeHtml(response.message)}</span>
                            <div class="mt-1 text-muted" style="font-size:.82rem;">
                                Closing in <span id="siv-countdown">${secondsLeft}</span>s…
                            </div>
                        </div>
                    </div>`;
            }

            // Disable all buttons
            document.querySelectorAll('#approval-form button')
                .forEach(b => b.setAttribute('disabled', true));

            // Countdown tick
            const ticker = setInterval(() => {
                secondsLeft--;
                const el = document.getElementById('siv-countdown');
                if (el) el.textContent = secondsLeft;
                if (secondsLeft <= 0) clearInterval(ticker);
            }, 1000);

            // After countdown: fire HTMX to return empty → triggers your
            // existing htmx:beforeSwap → closeModal() flow
            setTimeout(() => {
                clearInterval(ticker);
                htmx.ajax('GET', 
                    '<?= site_url(ADMIN_AREA . "/purchasing/store-issues/close-modal") ?>', 
                    {
                        target: '#modals-container',
                        swap: 'innerHTML'
                    }
                );
                // Also reload the list after modal is gone
                setTimeout(() => window.location.reload(), 500);
            }, CLOSE_AFTER_MS);

        } else if (response.message) {
            const alertContainer = document.getElementById('approval-alerts');
            if (alertContainer) {
                const stockDetails = response.insufficient_stock
                    ? '<ul class="mb-0 mt-2">' +
                        response.insufficient_stock.map(item =>
                            `<li>${escapeHtml(item.item_code)}: requested ${item.requested}, available ${item.available}</li>`
                        ).join('') + '</ul>'
                    : '';
                alertContainer.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        ${escapeHtml(response.message)}
                        ${stockDetails}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`;
            }
        }

    } catch(e) {
        console.error('Error parsing approval response:', e);
    }
});

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

<style>
.info-box {
    padding: 12px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 3px solid #0d6efd;
}    
.modal-body {
    max-height: 70vh;
    overflow-y: auto;
}
.table th, .table td {
    vertical-align: middle;
}
#approval-alerts {
    margin-bottom: 1rem;
}
</style>