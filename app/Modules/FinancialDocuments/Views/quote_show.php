<?php 
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use Bonfire\Users\Models\UserModel;

$financialDocumentModel = new FinancialDocumentModel();
$userModel = new UserModel();
$userId = auth()->id();
$user = $userModel->find($userId);

$offerLabel = $financialDocumentModel->getOfferValidityLabel($financialDocument->offer_validity);
$deliveryTimeLabel = $financialDocumentModel->getDeliveryTimeLabel($financialDocument->delivery_time);
$paymentMethodLabel = $financialDocumentModel->getPaymentMethodLabel($financialDocument->payment_method);
$getWarrantyPeriodLabel = $financialDocumentModel->getWarrantyPeriodLabel($financialDocument->warranty_period);

$this->extend('master') ?>
<?php $this->section('main') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/proformas') ?>"
class="back">&larr;
<?= lang('FinancialDocuments.quoteName') ?></a>
</div>

<div class="col-auto">

<?php if ($financialDocument->approval_status === 'draft'): ?>
<button 
  class="btn btn-primary px-3 rounded-pill mb-1"
    hx-boost="true"
    hx-get="<?= url_to('quote-show-approval-request-modal', $financialDocument->hash_id) ?>" 
    hx-target='#modals-container' 
    hx-trigger="click" 
    hx-swap='innerHTML' 
    _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
    <?= lang('FinancialDocuments.labelRequestForApproval') ?>
</button>
<?php endif ?>

<?php if ($user->inGroup('superadmin', 'marketing') && auth()->user()->can('quotes.edit') && $financialDocument->approval_status === 'pending'): ?>
<a class='btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1' hx-boost="true" hx-get='<?= url_to('quote-show-return-to-draft-modal', $financialDocument->hash_id) ?>' hx-target='#modals-container' hx-trigger='click' hx-swap='innerHTML' _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
<?= lang('FinancialDocuments.labelReturnToDraft') ?>
</a>

<a class='btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-2' hx-boost="true" hx-get='<?= url_to('quote-show-modal', $financialDocument->hash_id) ?>' hx-target='#modals-container' hx-trigger='click' hx-swap='innerHTML' _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'><?= lang('FinancialDocuments.labelApprove') ?></a>
<?php endif ?>

<?php if (auth()->user()->can('quotes.edit') && $financialDocument->approval_status === 'draft'): ?>
<a class="btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-2" href="<?= url_to('quote-edit', $financialDocument->hash_id) ?>"><?= lang('FinancialDocuments.edit') ?></a>
<?php endif ?>


<?php if (auth()->user()->can('quotes.view') && $financialDocument->approval_status === 'approved'): ?>
<a class="btn btn-outline-dark text-decoration-none px-3 rounded-pill mb-1 me-2" target="_new" href="<?= url_to('quote-print', $financialDocument->hash_id) ?>"><?= lang('FinancialDocuments.print') ?></a>
<?php endif ?>

<div class="btn-group">
  <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots-new" data-bs-toggle="dropdown" aria-expanded="false" title="More actions"></button>
  <ul class="dropdown-menu">
   
    <li>
      <a href="#" class="dropdown-item" onclick="confirmCopy(event, '<?= url_to('quote-duplicate', $financialDocument->id) ?>')">
      <span class="fas fa-copy me-3"></span> <?= lang('FinancialDocuments.copy') ?>
      </a>
    </li>

    <?php if (auth()->user()->can('quotes.view') && $financialDocument->approval_status === 'approved'): ?>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" target="_new" href="<?= url_to('quote-print', $financialDocument->hash_id) ?>"><span class="fas fa-print me-3"></span> <?= lang('FinancialDocuments.print') ?></a></li>
    <?php endif ?>

  </ul>
</div>
</div>
</div>
</x-page-head>

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($financialDocument->id)): ?>
<?= renderStepper($financialDocument->approval_status, 'proformas') ?>
<?php endif ?>
</div>
</div>

<x-admin-box>
<!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2><?= lang('FinancialDocuments.quoteTitleOptional') ?></h2>
        
      </div>
      <div class="text-end">
        <h5>TEKHAF TRADING PLC</h5>
        <p>
          Kirkos Sub City Woreda 02<br>
          <?= lang('FinancialDocuments.email') ?>: info@tekhaftrading.com<br>
          <?= lang('FinancialDocuments.phone') ?>: +251 11 470 3793
        </p>
      </div>
    </div>

    <!-- Client and Invoice Info -->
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

        <?php if($financialDocument->approval_status === 'approved' &&  isset($approver)): ?>
         <p class="mb-1"><?= lang('FinancialDocuments.labelApprovedBy') ?>: <?= $approver->first_name ?> <?= $approver->last_name ?></p>
         <p class="mb-1"><?= lang('FinancialDocuments.labelApprovedAt') ?>: <?= $financialDocument->approved_at ?></p>
       <?php endif ?>

        <p><?= lang('FinancialDocuments.labelStatus') ?>: <?= getApprovalBadge($financialDocument->approval_status) ?></p>
      </div>
    </div>

</x-admin-box>
        
<x-admin-box>

<h4 class="mb-3">Items</h4>
    <!-- Invoice Table -->
    <div class="table-responsive">

        <?= view('App\Modules\FinancialDocuments\Views\_quote_items_list', ['items' => $items, 'financialDocument' => $financialDocument]) ?>
    </div>

<div class="mb-1"><?= lang('FinancialDocuments.labelOfferValidity') ?>: <?= esc($offerLabel) ?></div>
<div class="mb-1"><?= lang('FinancialDocuments.labelDeliveryTime') ?>: <?= esc($deliveryTimeLabel) ?></div>
<div class="mb-1"><?= lang('FinancialDocuments.labelPaymentMethod') ?>: <?= esc($paymentMethodLabel) ?></div>
<div class="mb-1"><?= lang('FinancialDocuments.labelWarrantyPeriod') ?>: <?= esc($getWarrantyPeriodLabel) ?></div>
<div class="mb-1"><?= lang('FinancialDocuments.labelAfterSalesService') ?>: <?= esc($financialDocument->after_sales_service_text) ?></div>
<div class="mb-1"><?= lang('FinancialDocuments.labelTraining') ?>: <?= esc($financialDocument->training_text) ?></div>

<span style="display: none;">
<div class="mb-1">
<span>PRICE CONDITION: <?= esc($financialDocument->price_condition  ?? 'DELIVERY DUTY UNPAID (DDU) PRICE OF TRACTOR AT TEKHAF ADDIS ABABA KALTIY WAREHOUSE') ?></span>
</div>
<div class="mb-1">
<span>MANUFACTURER: <u><?= esc($financialDocument->manufacturer ?? 'ITL') ?></u></span>
</div>
<div class="mb-1">
<span>COUNTRY OF ORIGIN: <u><?= esc(mb_strtoupper($financialDocument->country_of_origin) ?? 'INDIA') ?></u></span>
</div>
<div class="mb-2">
<span>YEAR OF MANUFACTURE: <?= esc($financialDocument->year_of_manufacture ?? '2024') ?></span>
</div>
</span>

</x-admin-box>

<div id="modals-container"></div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
  function confirmCopy(event, url) {
    event.preventDefault();
    Swal.fire({
      title: "<?= lang('FinancialDocuments.copyQuote') ?>",
      text: "<?= lang('FinancialDocuments.wantCopyQuote') ?>",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      // cancelButtonColor: '#d33',
      confirmButtonText: '<?= lang('FinancialDocuments.yesCopyQuote') ?>',
      cancelButtonText: '<?= lang('FinancialDocuments.cancel') ?>'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = url;
      }
    });
  }
</script>


<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });

</script>


<script>
document.addEventListener('htmx:afterRequest', function (event) {
    const xhr = event.detail.xhr;
    const response = xhr.response;
    const contentType = xhr.getResponseHeader('Content-Type');

    if (!response) {
        document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">No response received from server.</div>`;
        return;
    }

    // Check if response is JSON
    if (contentType && contentType.includes('application/json')) {
        try {
            const data = JSON.parse(response);
            if (data.status === 'success' && data.redirect) {
                // Display success message and redirect
                document.querySelector('#response-container').innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000); // Redirect after 1 second
            } else if (data.status === 'error') {
                // Display error message
                document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            }
        } catch (e) {
            // Handle JSON parsing error
            document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">Invalid JSON response from server.</div>`;
        }
    } else {
        // Handle non-JSON response (e.g., HTML or plain text)
      //  document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">Unexpected response format: ${contentType}</div>`;
    }
});

</script>



<?php $this->endSection() ?>