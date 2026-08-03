<div class="row mb-4">
  <div class="col-md-6">
    <h6><?= mb_strtoupper(lang('Purchasing.labelRequestedBy')) ?></h6>
    <p>
    <?= $requisition->department_name ?><br>
    <?= $requisition->requestor_first_name ?> <?= $requisition->requestor_last_name ?><br>
    </p> 


  </div>
  <div class="col-md-6 text-end">
    <p class="mb-1"><strong><?= lang('Purchasing.labelSRNumber') ?><?= lang('Purchasing.colon') ?></strong> SR-<?= $requisition->reference_number ?></p>
    <p class="mb-1"><strong><?= lang('Purchasing.labelDate') ?><?= lang('Purchasing.colon') ?></strong> <?= date('F d, Y', strtotime($requisition->request_date)) ?></p>
    <p class="mb-1"><strong><?= lang('Purchasing.labelRequestedBy') ?><?= lang('Purchasing.colon') ?></strong> <?= $requisition->requestor_first_name ?> <?= $requisition->requestor_last_name ?></p>
    <p class="mb-1"><strong><?= lang('Purchasing.labelRequestedAt') ?><?= lang('Purchasing.colon') ?></strong> <?= format_timestamp(esc($requisition->created_at)) ?></p>
    <p class="mb-1"><strong><?= lang('Purchasing.labelSupervisorName') ?><?= lang('Purchasing.colon') ?></strong> <?= $supervisor->first_name ?? '' ?> <?= $supervisor->last_name ?? '' ?></p>   

    <?php 
      //print_r($supervisor)
    ?> 

    <?php if($requisition->approval_status === 'approved'): ?>

     <p class="mb-1"><?= lang('Purchasing.labelApprovedBy') ?><?= lang('Purchasing.colon') ?> <?= $requisition->approver_first_name ?> <?= $requisition->approver_last_name ?></p>
     <p class="mb-1"><?= lang('Purchasing.labelApprovedAt') ?><?= lang('Purchasing.colon') ?> <?= $requisition->approved_at ?></p>
     
   <?php endif ?>

   <p><?= lang('Purchasing.labelStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge($requisition->approval_status) ?></p>
  </div>
</div>