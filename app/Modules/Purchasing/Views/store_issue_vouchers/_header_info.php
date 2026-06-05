<div class="row mb-4">
  <div class="col-md-6">
    <!-- Check if it's Internal vs External for the recipient label -->
    <?php if ($voucher->transaction_type === 'internal'): ?>
        <h6 class="mb-1"><?= mb_strtoupper(lang('Purchasing.labelIssuedTo')) ?></h6>
        <p><?= mb_strtoupper($voucher->department_name) ?></p>        
    <?php else: ?>
        <h6 class="mb-1">ISSUED TO (EXTERNAL)</h6>
        <p class="mb-0"><?= mb_strtoupper($voucher->customer_name ?? 'External Entity') ?></p>    
        <p class="mb-0">TIN: <?= $voucher->customer_tin ?? 'N/A' ?></p>
        <p class="mb-0">Phone: <?= $voucher->customer_mobile_phone ?? 'N/A' ?></p>
        
        <div class="row mt-4">        
        <div class="col-md-12">
                <h6 class="border-bottom pb-2 mb-2"><?= lang('Purchasing.labelShippingAndDelivery') ?></h6>
            </div>
        </div>

        <p class="mb-0"><?= lang('Purchasing.labelDeliveryNote') ?>: <?= $voucher->delivery_note_number ?? 'N/A' ?></p>
        <p class="mb-0"><?= lang('Purchasing.labelShippingAddress') ?>: <?= $voucher->shipping_address ?? 'N/A' ?></p>
        <p class="mb-0"><?= lang('Purchasing.labelShippingMethod') ?>: <?= $voucher->shipping_method ?? 'N/A' ?></p>
        <p class="mb-0"><?= lang('Purchasing.labelTrackingNumber') ?>: <?= $voucher->tracking_number ?? 'N/A' ?></p>
    <?php endif; ?>
  </div>
  
  <div class="col-md-6 text-end">
    <p class="mb-0"><?= lang('Purchasing.labelSIVNumber') ?><?= lang('Purchasing.colon') ?> <?= $voucher->reference_number ?></p>
    <p class="mb-0"><?= lang('Purchasing.labelDate') ?><?= lang('Purchasing.colon') ?> <?= date('d-M-Y', strtotime($voucher->issue_date)) ?></p>
    
    <!-- Only show Work Order Number for Internal Vouchers -->
    <?php if ($voucher->transaction_type === 'internal'): ?>
        <p class="mb-0"><?= lang('Purchasing.labelWorkOrderNumber') ?><?= lang('Purchasing.colon') ?> <?= $voucher->work_order_id ?></p>
    <?php endif; ?>
    
    <p class="mb-0"><?= lang('Purchasing.labelIssuedBy') ?><?= lang('Purchasing.colon') ?> <?= $voucher->issuer_full_name ?? 'Undefined' ?> </p>
    <p class="mb-0"><?= lang('Purchasing.labelIssuedAt') ?><?= lang('Purchasing.colon') ?> <?= $voucher->created_at ?? 'N/A' ?> </p>
    
    <p><?= lang('Purchasing.labelStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge($voucher->status) ?></p>
    
    <?php if ($voucher->status === 'draft' || $voucher->status === 'submitted' || $voucher->status === 'approved'): ?>
        <div class="mt-1">
            <h6 class="mb-2"><?= lang('Purchasing.updateStatus') ?></h6>
            <div id="hx_response"></div>
            <form id="siv-form-1234">
                <input type="hidden" name="hash_id" value="<?= $voucher->hash_id ?>">
                
                <?php if ($voucher->status === 'draft'): ?>
                    <input type="hidden" name="status" value="submitted">
                    <button type="button" onclick="approveSiv(event, '<?= $adminLink . 'approve/' . $voucher->id ?>', 'submitted')" class="btn btn-info btn-sm px-3 rounded-pill">
                        <?= lang('Purchasing.submitForApproval') ?>
                    </button>
                <?php elseif ($voucher->status === 'submitted'): ?>
                    <input type="hidden" name="status" value="approved">
                    <button type="button" onclick="approveSiv(event, '<?= $adminLink . 'approve/' . $voucher->id ?>', 'approved')" class="btn btn-success btn-sm px-3 rounded-pill">
                        <?= lang('Purchasing.approve') ?>
                    </button>
                <?php elseif ($voucher->status === 'approved'): ?>
                    <input type="hidden" name="status" value="issued">
                    <button type="button" onclick="approveSiv(event, '<?= $adminLink . 'approve/' . $voucher->id ?>', 'issued')" class="btn btn-primary btn-sm px-3 rounded-pill">
                        Issue (Deduct Stock)
                    </button>
                <?php endif; ?>
            </form>
        </div>
    <?php endif; ?>
  </div>
</div>