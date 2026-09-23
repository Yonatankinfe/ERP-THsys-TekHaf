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
    <p class="mb-0"><?= lang('Purchasing.labelSIVNumber') ?><?= lang('Purchasing.colon') ?> SIV-<?= $voucher->reference_number ?></p>
    <p class="mb-0"><?= lang('Purchasing.labelDate') ?><?= lang('Purchasing.colon') ?> <?= date('d-M-Y', strtotime($voucher->issue_date)) ?></p>
    <p class="mb-0"><?= lang('Purchasing.labelSalesInvoiceNumber') ?><?= lang('Purchasing.colon') ?> <?= $voucher->sales_invoice_number ?></p>
    
    <!-- Only show Work Order Number for Internal Vouchers -->
    <?php if ($voucher->transaction_type === 'internal'): ?>
        <p class="mb-0"><?= lang('Purchasing.labelWorkOrderNumber') ?><?= lang('Purchasing.colon') ?> <?= $voucher->work_order_id ?></p>
    <?php endif; ?>
    
    <p class="mb-0"><?= lang('Purchasing.labelPostedBy') ?><?= lang('Purchasing.colon') ?> <?= $voucher->issuer_full_name ?? 'Undefined' ?> </p>
    <p class="mb-0"><?= lang('Purchasing.labelPostedAt') ?><?= lang('Purchasing.colon') ?> <?= $voucher->created_at ?? 'N/A' ?> </p>


    <?php if (auth()->user()->can('storeissuevouchers.view') && $voucher->status === 'approved'): ?>
        <p class="mb-0 mt-2"><?= lang('Purchasing.labelApprovedBy') ?><?= lang('Purchasing.colon') ?> <?= $voucher->approver_full_name ?? 'Undefined' ?> </p>
        <p class="mb-0"><?= lang('Purchasing.labelApprovedAt') ?><?= lang('Purchasing.colon') ?> <?= $voucher->approved_at ?? 'N/A' ?> </p>
    <?php endif ?>    

    <p><?= lang('Purchasing.labelStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge($voucher->status) ?></p>

  </div>
</div>