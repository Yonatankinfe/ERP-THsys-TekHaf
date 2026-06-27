<div class="row mb-4">
  <div class="col-md-6">
    <h6><?= mb_strtoupper(lang('Purchasing.labelRequestedBy')) ?></h6>
    <p>
    <?= $voucher->department_name ?><br>
    <?= $voucher->requestor_first_name ?> <?= $voucher->requestor_last_name ?><br>
    </p> 

  </div>
  <div class="col-md-6 text-end">
    <p class="mb-1"><?= lang('Purchasing.labelSRNumber') ?><?= lang('Purchasing.colon') ?> <?= $voucher->reference_number ?></p>
    <p class="mb-1"><?= lang('Purchasing.labelDate') ?><?= lang('Purchasing.colon') ?> <?= date('F d, Y', strtotime($voucher->request_date)) ?></p>
    <p class="mb-1"><?= lang('Purchasing.labelRequestedBy') ?><?= lang('Purchasing.colon') ?> <?= $voucher->requestor_first_name ?> <?= $voucher->requestor_last_name ?></p>
    <p class="mb-1"><?= lang('Purchasing.labelRequestedAt') ?><?= lang('Purchasing.colon') ?> <?= format_timestamp(esc($voucher->created_at)) ?></p>
    <p class="mb-1"><?= lang('Purchasing.labelSupervisorName') ?><?= lang('Purchasing.colon') ?> <?= $supervisor->first_name ?? '' ?> <?= $supervisor->last_name ?? '' ?></p>   

    <?php if($voucher->approval_status === 'approved'): ?>

     <p class="mb-1"><?= lang('Purchasing.labelApprovedBy') ?><?= lang('Purchasing.colon') ?> <?= $voucher->approver_first_name ?> <?= $voucher->approver_last_name ?></p>
     <p class="mb-1"><?= lang('Purchasing.labelApprovedAt') ?><?= lang('Purchasing.colon') ?> <?= $voucher->approved_at ?></p>
     
   <?php endif ?>

   <p><?= lang('Purchasing.labelStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge($voucher->approval_status) ?></p>
  </div>
</div>