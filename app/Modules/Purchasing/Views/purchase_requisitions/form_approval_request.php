<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">
<div class="modal-dialog modal-xl modal-dialog-centered">
<div class="modal-content">

<div id="indicator" class="htmx-indicator text-center">
<span class="badge badge-warning"><?= lang('Purchasing.processing') ?></span>
</div>

<div id="hx_response"></div>

<div class="approval_request_form" id="approval_request_form">

<form id="myForm" hx-boost="false" method="post" autocomplete="off" hx-include="closest .approval_request_form" hx-post="<?= $adminLink . 'approve' ?>" hx-target="#hx_response" hx-swap="innerHTML">
<?= csrf_field() ?> 

<?php
// Set the Title based on current status
$modalTitle = lang('Purchasing.titleReviewDraft'); // Default for 'draft'

if ($requisition->approval_status === 'pending_procurement') {
    $modalTitle = lang('Purchasing.titleProcurementReview');
} elseif ($requisition->approval_status === 'pending_gm') {
    $modalTitle = lang('Purchasing.titleGMApproval');
}
?>

<div class="modal-header border-0">
<h5 class="modal-title">
    <?= $modalTitle ?> - <?= lang('Purchasing.labelRequisitionNumber') ?>: <?= $requisition->reference_number ?>
</h5>

<button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
</div>


<div class="modal-body">

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($requisition->id)): ?>
<?= renderStepper($requisition->approval_status, 'purchase_requisitions') ?>
<?php endif ?>
</div>
</div>    

 <?= view('App\Modules\Purchasing\Views\purchase_requisitions\_header_info', ['department' => $department, 'requestor' => $requestor, 'approver' => $approver, 'requisition' => $requisition]) ?>

<!-- Purchase requisitions Table -->
<div class="table-responsive">
    <?= view('App\Modules\Purchasing\Views\purchase_requisitions\_items_list', ['items' => $items]) ?>
</div>


 <?= view('App\Modules\Purchasing\Views\purchase_requisitions\_footer_info', ['requisition' => $requisition]) ?>

</div>


<div class="modal-footer border-top-0">
<?php
// Set the button text based on the current status
$buttonValue = lang('Purchasing.btnSubmitForReview'); // Default for 'draft'

if ($requisition->approval_status === 'pending_procurement') {
    $buttonValue = lang('Purchasing.btnVerifyForward');
} elseif ($requisition->approval_status === 'pending_gm') {
    $buttonValue = lang('Purchasing.btnFinalApprove');
}
?>


<input type="hidden" name="hash_id" id="hash_id" value="<?= $requisition->hash_id ?>">

<input type="submit" 
       class="btn btn-primary px-4 rounded-pill" 
       id="btnApprove" 
       name="btnApprove" 
       value="<?= $buttonValue ?>">

<button type="button" class="btn btn-light px-4 rounded-pill" onclick="closeModal()"><?= lang('Purchasing.cancel') ?></button>
</div>

</form>
</div>

</div>
</div>
</div>



