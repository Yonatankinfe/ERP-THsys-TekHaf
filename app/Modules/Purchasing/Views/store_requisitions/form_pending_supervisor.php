<!-- Request for pending_supervisor -->

<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">
<div class="modal-dialog modal-xl modal-dialog-centered">
<div class="modal-content">

<div id="indicator" class="htmx-indicator text-center">
<span class="badge badge-warning"><?= lang('Purchasing.processing') ?></span>
</div>

<div id="hx_response"></div>

<div class="approval_request_form" id="approval_request_form">

<form id="myForm" hx-boost="false" method="post" autocomplete="off" hx-include="closest .approval_request_form" hx-post="<?= $adminLink . 'submitForPendingSupervisor' ?>" hx-target="#hx_response" hx-swap="innerHTML">
<?= csrf_field() ?> 


<div class="modal-header border-0">
<h5 class="modal-title"><?= lang('Purchasing.labelRequestForApproval') ?> - <?= lang('Purchasing.labelStoreRequisitionNumber') ?>: <?= $requisition->reference_number ?></h5>
<button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
</div>


<div class="modal-body">

<div class="row justify-content-end">
<div class="col-auto">
<!-- 'draft','pending_supervisor','approved_by_supervisor','pending_procurement','approved_by_procurement','rejected','issued' -->
<?php if (isset($requisition->id)): ?>
<ul class="odoo-stepper">
    <li class="step <?= ($requisition->approval_status == 'draft') ? 'active' : '' ?>">Draft</li>
    <li class="step <?= ($requisition->approval_status == 'pending_supervisor') ? 'active' : '' ?>">Pending supervisor</li>
    <li class="step <?= ($requisition->approval_status == 'pending_procurement') ? 'active' : '' ?>">Pending procurement</li>
    <li class="step <?= ($requisition->approval_status == 'approved_by_procurement') ? 'active' : '' ?>">Approved</li>
</ul>
<?php endif ?>

</div>
</div>    
    

 <?= view('App\Modules\Purchasing\Views\store_requisitions\_header_info', ['department' => $department, 'requestor' => $requestor, 'approver_supervisor' => $approver_supervisor, 'requisition' => $requisition]) ?>

<!-- Store requisitions Table -->
<div class="table-responsive">
    <?= view('App\Modules\Purchasing\Views\store_requisitions\_items_list', ['items' => $items]) ?>
</div>

</div>

<div class="modal-footer border-top-0">
<input type="hidden" name="hash_id" id="hash_id" value="<?= $requisition->hash_id ?>">
<input type="submit" class="btn btn-primary px-4 rounded-pill" id="btnApprove" name="btnApprove" value="<?= lang('Purchasing.labelSubmitForApproval') ?>">
<button type="button" class="btn btn-light px-4 rounded-pill" onclick="closeModal()"><?= lang('Purchasing.cancel') ?></button>
</div>

</form>
</div>

</div>
</div>
</div>



