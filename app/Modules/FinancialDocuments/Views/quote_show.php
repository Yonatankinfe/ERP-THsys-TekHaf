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
    class="btn btn-primary mb-1"
    hx-get="<?= url_to('quote-show-approval-request-modal', $financialDocument->hash_id) ?>" 
    hx-target='#modals-container' 
    hx-trigger="click" 
    hx-swap='innerHTML' 
    _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
    Request approval
</button>
<?php endif ?>


<?php if ($user->inGroup('superadmin', 'marketing') && auth()->user()->can('quotes.edit') && $financialDocument->approval_status === 'pending'): ?>
<a class='btn btn-primary text-decoration-none mb-1' hx-get='<?= url_to('quote-show-modal', $financialDocument->hash_id) ?>' hx-target='#modals-container' hx-trigger='click' hx-swap='innerHTML' _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'><?= lang('FinancialDocuments.labelApprove') ?></a>
<?php endif ?>

<?php if (auth()->user()->can('quotes.edit') && $financialDocument->approval_status === 'draft'): ?>
<a class="btn btn-primary text-decoration-none mb-1" href="<?= url_to('quote-edit', $financialDocument->hash_id) ?>"><?= lang('FinancialDocuments.editQuote') ?></a>
<?php endif ?>


<?php if (auth()->user()->can('quotes.view') && $financialDocument->approval_status === 'approved'): ?>
<a class="btn btn-secondary text-decoration-none mb-1" target="_new" href="<?= url_to('quote-print', $financialDocument->hash_id) ?>"><?= lang('FinancialDocuments.print') ?></a>
<?php endif ?>


</div>

</div>
</x-page-head>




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
          Email: info@tekhaftrading.com<br>
          Phone: +251 11 470 3793
        </p>
      </div>
    </div>

    <!-- Client and Invoice Info -->
    <div class="row mb-4">
      <div class="col-md-6">
        <h6>Bill to:</h6>
        <p>
          <?= mb_strtoupper($client->title) ?><br>
          <?php if (!empty($client->tin)): ?>
          TIN: <?= $client->tin ?><br>
          <?php endif ?>
          Phone: <?= $client->phone ?><br>
          <?php if (!empty($client->primary_email)): ?>
          Email: <?= $client->primary_email ?>
          <?php endif ?>
        </p>
      </div>
      <div class="col-md-6 text-end">
        <p class="mb-1"><strong><?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?>:</strong> <?= $financialDocument->reference_number ?></p>
        <p class="mb-1"><strong><?= lang('FinancialDocuments.labelQuoteDate') ?>:</strong> <?= date('F d, Y', strtotime($financialDocument->issue_date)) ?></p>
        <p class="mb-1"><strong><?= lang('FinancialDocuments.labelValidUntil') ?>:</strong> <?= date('F d, Y', strtotime($financialDocument->valid_until)) ?></p>        
        <p class="mb-1"><?= lang('FinancialDocuments.labelIssuedBy') ?>: <?= $agent->first_name ?> <?= $agent->last_name ?></p>

        <?php if($financialDocument->approval_status === 'approved' &&  isset($approver)): ?>

         <p class="mb-1"><?= lang('FinancialDocuments.labelApprovedBy') ?>: <?= $approver->first_name ?> <?= $approver->last_name ?></p>
       <?php endif ?>

        <p><?= lang('FinancialDocuments.labelStatus') ?>: <?= getApprovalBadge($financialDocument->approval_status) ?></p>
      </div>
    </div>

    <!-- Invoice Table -->
    <div class="table-responsive">

        <?= view('App\Modules\FinancialDocuments\Views\_items_list', ['items' => $items, 'financialDocument' => $financialDocument]) ?>
    </div>

<div class="mb-1"><strong>OFFER VALIDITY:</strong> <?= esc($offerLabel) ?></div>
<div class="mb-1"><strong>DELIVERY TIME:</strong> <?= esc($deliveryTimeLabel) ?></div>
<div class="mb-1"><strong>PAYMENT METHOD:</strong> <?= esc($paymentMethodLabel) ?></div>
<div class="mb-1"><strong>WARRANTY PERIOD:</strong> <?= esc($getWarrantyPeriodLabel) ?></div>
<div class="mb-1"><strong>AFTER SALES SERVICE:</strong> <?= esc($financialDocument->after_sales_service_text) ?></div>
<div class="mb-1"><strong>TRAINING:</strong> <?= esc($financialDocument->training_text) ?></div>
  


</x-admin-box>
<div id="modals-container"></div>

<br/>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>



<?php $this->endSection() ?>