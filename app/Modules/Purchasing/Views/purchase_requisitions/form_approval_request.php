<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">
<div class="modal-dialog modal-xl modal-dialog-centered">
<div class="modal-content">

<div id="indicator" class="htmx-indicator text-center">
<span class="badge badge-warning"><?= lang('Purchasing.processing') ?></span>
</div>

<div id="hx_response"></div>

<div class="approval_request_form" id="approval_request_form">

<form id="myForm" hx-boost="false" method="post" autocomplete="off" hx-include="closest .approval_request_form" hx-post="<?= $adminLink . 'submitForApproval' ?>" hx-target="#hx_response" hx-swap="innerHTML">
<?= csrf_field() ?> 


<div class="modal-header border-0">
<h5 class="modal-title"><?= lang('Purchasing.labelRequestForApproval') ?> - <?= lang('Purchasing.labelRequisitionNumber') ?>: <?= $requisition->reference_number ?></h5>
<button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
</div>


<div class="modal-body">

 <?= view('App\Modules\Purchasing\Views\purchase_requisitions\_header_info', ['department' => $department, 'requestor' => $requestor, 'approver' => $approver, 'requisition' => $requisition]) ?>

<!-- Purchase requisitions Table -->
<div class="table-responsive">
    <?= view('App\Modules\Purchasing\Views\purchase_requisitions\_items_list', ['items' => $items]) ?>
</div>


 <?= view('App\Modules\Purchasing\Views\purchase_requisitions\_footer_info', ['requisition' => $requisition]) ?>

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


<?php $this->section('scripts') ?>

<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, button").forEach(el => el.disabled = true);
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, button").forEach(el => el.disabled = false);
            
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>

<?php $this->endSection() ?>