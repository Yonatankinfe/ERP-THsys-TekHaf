<?php
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;

$financialDocumentModel = new FinancialDocumentModel();
$offerLabel = $financialDocumentModel->getOfferValidityLabel($financialDocument->offer_validity);
$deliveryTimeLabel = $financialDocumentModel->getDeliveryTimeLabel($financialDocument->delivery_time);
$paymentMethodLabel = $financialDocumentModel->getPaymentMethodLabel($financialDocument->payment_method);
$getWarrantyPeriodLabel = $financialDocumentModel->getWarrantyPeriodLabel($financialDocument->warranty_period);
?>

<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">
<div class="modal-dialog modal-xl modal-dialog-centered">
<div class="modal-content">

<div id="indicator" class="htmx-indicator text-center">
<span class="badge badge-warning"><?= lang('FinancialDocuments.processing') ?></span>
</div>

<div id="hx_response"></div>

<div class="quote_approval_request_form" id="quote_approval_request_form">

<form id="myForm" hx-boost="false" method="post" autocomplete="off" hx-include="closest .quote_approval_request_form" hx-post="<?= $adminLink . 'approvalRequestQuote' ?>" hx-target="#hx_response" hx-swap="innerHTML">
<?= csrf_field() ?> 

<div class="modal-header border-0">
<h5 class="modal-title">Request for approval - Proforma number: <span class="text-primary"><?= $financialDocument->reference_number ?></span></h5>
<button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
</div>

<div class="modal-body">

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($financialDocument->id)): ?>
<?= renderStepper($financialDocument->approval_status, 'proformas') ?>
<?php endif ?>
</div>
</div>

<div class="row mb-4">
  <div class="col-md-6">
    <h6><?= lang('FinancialDocuments.billTo') ?>:</h6>
    <p>
      <?= mb_strtoupper($financialDocument->client_with_bank) ?><br>
      <?php if (!empty($client->tin)): ?>
      <?= lang('FinancialDocuments.tin') ?>: <?= $client->tin ?><br>
      <?php endif ?>
      <?= lang('FinancialDocuments.phone') ?>: <?= $client->phone ?><br>
      <?php if (!empty($client->primary_email)): ?>
      <?= lang('FinancialDocuments.email') ?>: <?= $client->primary_email ?>
      <?php endif ?>
    </p>
  </div>
  <div class="col-md-6 text-end">
    <p class="mb-1"><?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?>: <?= $financialDocument->reference_number ?></p>
    <p class="mb-1"><?= lang('FinancialDocuments.labelQuoteDate') ?>: <?= date('F d, Y', strtotime($financialDocument->issue_date)) ?></p>
    <p class="mb-1"><?= lang('FinancialDocuments.labelValidUntil') ?>: <?= date('F d, Y', strtotime($financialDocument->valid_until)) ?></p>        
    <p class="mb-1"><?= lang('FinancialDocuments.labelIssuedBy') ?>: <?= $agent->first_name ?> <?= $agent->last_name ?></p>
    <p><?= lang('FinancialDocuments.labelStatus') ?>: <?= getApprovalBadge($financialDocument->approval_status) ?></p>
  </div>
</div>

<!-- Quote Table -->
<div class="table-responsive">
    <?= view('App\Modules\FinancialDocuments\Views\quotes\_items_list', ['items' => $items, 'financialDocument' => $financialDocument]) ?>
</div>

<div class="mb-1"><?= lang('FinancialDocuments.labelOfferValidity') ?>: <?= esc($offerLabel) ?></div>
<div class="mb-1"><?= lang('FinancialDocuments.labelDeliveryTime') ?>: <?= esc($deliveryTimeLabel) ?></div>
<div class="mb-1"><?= lang('FinancialDocuments.labelPaymentMethod') ?>: <?= esc($paymentMethodLabel) ?></div>
<div class="mb-1"><?= lang('FinancialDocuments.labelPaymentTerms') ?>: <?= esc($financialDocument->payment_terms) ?></div>
<div class="mb-1"><?= lang('FinancialDocuments.labelWarrantyPeriod') ?>: <?= esc($getWarrantyPeriodLabel) ?></div>
<div class="mb-1"><?= lang('FinancialDocuments.labelAfterSalesService') ?>: <?= esc($financialDocument->after_sales_service_text) ?></div>
<div class="mb-1"><?= lang('FinancialDocuments.labelTraining') ?>: <?= esc($financialDocument->training_text) ?></div>

</div>

 <div class="modal-footer border-top-0">
  <input type="hidden" name="hash_id" id="hash_id" value="<?= $financialDocument->hash_id ?>">
<input type="submit" class="btn btn-primary px-4 rounded-pill" id="btnApprove" name="btnApprove" value="<?= lang('FinancialDocuments.labelSubmitForApproval') ?>">
<button type="button" class="btn btn-light px-4 rounded-pill" onclick="closeModal()"><?= lang('FinancialDocuments.cancel') ?></button>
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