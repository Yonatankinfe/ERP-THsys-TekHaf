<?php
use App\Modules\Items\Models\ItemModel;

$itemModel = new ItemModel();

?>

<div class="modal-body p-4 mtl-modal-body">

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($voucher->id)): ?>
<?= renderStepper($voucher->approval_status, 'proformas') ?>
<?php endif ?>
</div>
</div>

<!-- Alert container for HTMX responses -->
<div id="approval-alerts"></div>

<!-- Client and Invoice Info -->
<div class="row">
  <div class="col-md-6">
    <h6><?= lang('FinancialDocuments.billTo') ?>:</h6>
    <p>
      <?= esc(mb_strtoupper($voucher->client_with_bank)) ?><br>
      <?php if (!empty($client->tin)): ?>
          <?= lang('FinancialDocuments.tin') ?>: <?= esc($client->tin) ?><br>
      <?php endif ?>
      <?= lang('FinancialDocuments.phone') ?>: <?= esc($client->phone) ?><br>
      <?php if (!empty($client->primary_email)): ?>
          <?= lang('FinancialDocuments.email') ?>: <?= esc($client->primary_email) ?>
      <?php endif ?>
  </p>
</div>
<div class="col-md-6 text-end">
    <p class="mb-1"><?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?>: <?= esc($voucher->reference_number) ?></p>
    <p class="mb-1"><?= lang('FinancialDocuments.labelQuoteDate') ?>: <?= date('F d, Y', strtotime($voucher->issue_date)) ?></p>
    <p class="mb-1"><?= lang('FinancialDocuments.labelValidUntil') ?>: <?= date('F d, Y', strtotime($voucher->valid_until)) ?></p>        
    <p class="mb-1"><?= lang('FinancialDocuments.labelIssuedBy') ?>: <?= esc($agent->first_name) ?> <?= esc($agent->last_name) ?></p>

    <?php if ($voucher->approval_status === 'approved' &&  isset($approver)): ?>
       <p class="mb-1"><?= lang('FinancialDocuments.labelApprovedBy') ?>: <?= esc($approver->first_name) ?> <?= esc($approver->last_name) ?></p>
       <p class="mb-1"><?= lang('FinancialDocuments.labelApprovedAt') ?>: <?= esc($voucher->approved_at) ?></p>
   <?php endif ?>

   <p><?= lang('FinancialDocuments.labelStatus') ?>: <?= getApprovalBadge($voucher->approval_status) ?></p>
</div>
</div>

<h5><?= lang('FinancialDocuments.quoteItems') ?></h5>
<!-- Proforma Table -->
<div class="table-responsive mb-3">
    
    <table class="table table-hover table-sm mtl-table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col" class="text-uppercase"><?= lang('FinancialDocuments.labelCode') ?></th>
                <th scope="col" class="text-uppercase"><?= lang('FinancialDocuments.labelItemDescription') ?></th>
                <th scope="col" class="text-uppercase text-center"><?= lang('FinancialDocuments.labelItemQuantity') ?></th>
                <th scope="col" class="text-uppercase text-end"><?= lang('FinancialDocuments.labelItemUnitPrice') ?></th>
                <th scope="col" class="text-uppercase text-end"><?= lang('FinancialDocuments.labelItemLineTotal') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($items) && count($items)): ?>
            <?php $serialNumber = 1; ?>
            <?php foreach ($items as $item): ?>
                <?php
                $itemId = $item['item_id'];
                $itemCode = $itemModel->getCodeById($itemId);
                ?>  
                <tr>
                    <td><?= $serialNumber ?></td>
                    <td><?= esc($itemCode) ?></td>
                    <td><?= esc(mb_strtoupper($item['item_description'])) ?></td>
                    <td class="text-center"><?= number_format($item['quantity'], 0) ?></td>
                    <td class="text-end"><?= formatDecimal($item['unit_price']) ?></td>
                    <td class="text-end"><?= formatDecimal($item['line_amount']) ?></td>
                </tr>
                <?php $serialNumber++; ?>     
            <?php endforeach ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">No items found</td>
                </tr>
        <?php endif ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5" class="text-end text-uppercase"><strong><?= lang('FinancialDocuments.labelInvoiceSubTotal') ?></strong></td>
            <td class="text-end"><strong><?= formatDecimal($voucher->sub_total_amount) ?></strong></td>
        </tr>
        <tr>
            <td colspan="5" class="text-end"><strong><?= lang('FinancialDocuments.labelInvoiceVATPercent') ?></strong></td>
            <td class="text-end"><strong><?= formatDecimal($voucher->tax_amount) ?></strong></td>
        </tr>
        <tr>
            <td colspan="5" class="text-end text-uppercase"><strong><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?></strong></td>
            <td class="text-end"><strong><?= formatDecimal($voucher->grand_total_amount) ?></strong></td>
        </tr>
    </tfoot>
</table>

</div>

    <!-- Commercial Terms Summary -->
    <h6 class="fw-bold text-uppercase mb-2 text-dark">
        <i class="fas fa-handshake me-1 text-accent"></i> Terms & Conditions
    </h6>
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle mtl-table-labels">
                    <tbody>
                        <tr>
                            <th class="w-25 small text-uppercase">COUNTRY OF ORIGIN</th>
                            <td class="w-25 fw-medium"><?= esc(mb_strtoupper($voucher->country_of_origin) ?? 'N/A') ?></td>                                                     
                            <th class="w-25 small text-uppercase">YEAR OF MANUFACTURE</th>
                            <td class="w-25 fw-medium"><?= esc($voucher->year_of_manufacture ?? 'N/A') ?></td>
                        </tr>

                        <tr>
                            <th class="w-25 small text-uppercase">MANUFACTURER</th>
                            <td class="w-25 fw-medium"><?= esc($voucher->manufacturer ?? 'N/A') ?></td>                                                        
                            <th class="w-25 small text-uppercase">PRICE CONDITION</th>
                            <td class="w-25 fw-medium"><?= esc($voucher->price_condition  ?? 'N/A') ?></td>
                        </tr>                          
                        <tr>
                            <th class="w-25 small text-uppercase"><?= lang('FinancialDocuments.labelOfferValidity') ?></th>
                            <td class="w-25 fw-medium"><?= $offerLabel ?></td>
                            <th class="w-25 small text-uppercase"><?= lang('FinancialDocuments.labelDeliveryTime') ?></th>
                            <td class="w-25 fw-medium"><?= esc($deliveryTimeLabel) ?></td>
                        </tr>
                        <tr>
                            <th class="small text-uppercase"><?= lang('FinancialDocuments.labelPaymentMethod') ?></th>
                            <td class="fw-medium"><?= esc($paymentMethodLabel) ?></td>
                            <th class="small text-uppercase"><?= lang('FinancialDocuments.labelPaymentTerms') ?></th>
                            <td class="fw-medium"><?= esc($voucher->payment_terms) ?></td>
                        </tr>
                        <tr>
                            <th class="small text-uppercase"><?= lang('FinancialDocuments.labelWarrantyPeriod') ?></th>
                            <td class="fw-medium"><?= $warrantyPeriodLabel ?></td>
                            <th class="small text-uppercase"><?= lang('FinancialDocuments.labelAfterSalesService') ?></th>
                            <td class="fw-medium"><?= !empty($voucher->after_sales_service_text) ? esc($voucher->after_sales_service_text) : 'N/A' ?></td>
                        </tr>
                        <tr>
                            <th class="small text-uppercase"><?= lang('FinancialDocuments.labelTraining') ?></th>
                            <td colspan="3" class="fw-medium"><?= !empty($voucher->training_text) ? esc($voucher->training_text) : 'N/A' ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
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

</div>



<!-- Modal Footer Form -->
<form id="approval-form" 
    hx-post="<?= $adminLink . 'process-approval' ?>"
    hx-target="#approval-alerts"
    hx-swap="innerHTML"
    hx-indicator="#approval-submit-indicator"
    hx-on::after-request="if(event.detail.successful) { setTimeout(closeModal, 1500); }">
    <?= csrf_field() ?>

    <input type="hidden" name="voucher_id" value="<?= $voucher->id ?>">
    <input type="hidden" name="hash_id" value="<?= $voucher->hash_id ?>">
    <input type="hidden" name="action" value="<?= $voucher->approval_status === 'draft' ? 'request' : 'approve' ?>">

    <div class="modal-footer bg-light border-top">
 

        <?php if ($voucher->approval_status === 'draft'): ?>
            <button type="submit" class="btn btn-primary px-4 rounded-pill" id="approval-submit">
                <span id="approval-submit-indicator" class="spinner-border spinner-border-sm me-1 d-none" role="status"><span class="visually-hidden">Loading...</span></span>
                <i class="fas fa-paper-plane me-1"></i> <?= lang('FinancialDocuments.labelSubmitForApproval') ?>
            </button>
        <?php else: ?>
            <button type="submit" class="btn btn-success px-4 rounded-pill" id="approval-submit">
                <span id="approval-submit-indicator" class="spinner-border spinner-border-sm me-1 d-none" role="status"><span class="visually-hidden">Loading...</span></span>
                <i class="fas fa-check-circle me-1"></i> <?= lang('FinancialDocuments.labelConfirmAndSubmit') ?>
            </button>
        <?php endif; ?>

        <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" onclick="closeModal()">
            <i class="fas fa-times me-1"></i> <?= lang('FinancialDocuments.labelClose') ?>
        </button>           
    </div>
</form>

<script>
// Handle form submission button state
    document.getElementById('approval-form')?.addEventListener('htmx:configRequest', function(evt) {
    // Show loading state on button
        const submitBtn = document.getElementById('approval-submit');
        const indicator = document.getElementById('approval-submit-indicator');
        if (submitBtn && indicator) {
            submitBtn.disabled = true;
            indicator.classList.remove('d-none');
            const icon = submitBtn.querySelector('i');
            if (icon) icon.style.display = 'none';
        }
    });

// Reset button state after request
    document.getElementById('approval-form')?.addEventListener('htmx:afterRequest', function(evt) {
        const submitBtn = document.getElementById('approval-submit');
        const indicator = document.getElementById('approval-submit-indicator');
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