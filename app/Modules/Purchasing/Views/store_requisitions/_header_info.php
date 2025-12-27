<div class="row mb-4">
  <div class="col-md-6">
    <h6><?= mb_strtoupper(lang('Purchasing.labelRequestedBy')) ?></h6>
    <p>
    <?= $department->title ?><br>
    <?= $requestor->first_name ?> <?= $requestor->last_name ?><br>
    <?= $requestor->email ?><br>
    </p>


  </div>
  <div class="col-md-6 text-end">
    <p class="mb-1"><?= lang('Purchasing.labelSRNumber') ?><?= lang('Purchasing.colon') ?> <?= $requisition->reference_number ?></p>
    <p class="mb-1"><?= lang('Purchasing.labelDate') ?><?= lang('Purchasing.colon') ?> <?= date('F d, Y', strtotime($requisition->request_date)) ?></p>
    <p class="mb-1"><?= lang('Purchasing.labelRequestedBy') ?><?= lang('Purchasing.colon') ?> <?= $requestor->first_name ?> <?= $requestor->last_name ?></p>
    <p class="mb-1"><?= lang('Purchasing.labelRequestedAt') ?><?= lang('Purchasing.colon') ?> <?= format_timestamp(esc($requisition->created_at)) ?></p>
    <p class="mb-1 d-none"><?= lang('Purchasing.labelSupervisorName') ?><?= lang('Purchasing.colon') ?> xxx</p>    

    <?php if($requisition->approval_status === 'approved' &&  isset($approver)): ?>

     <p class="mb-1"><?= lang('Purchasing.labelApprovedBy') ?><?= lang('Purchasing.colon') ?> <?= $approver->first_name ?> <?= $approver->last_name ?></p>
     <p class="mb-1"><?= lang('Purchasing.labelApprovedAt') ?><?= lang('Purchasing.colon') ?> <?= $requisition->approved_at ?></p>
     
   <?php endif ?>

   <p><?= lang('Purchasing.labelStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge($requisition->approval_status) ?></p>
  </div>
</div>