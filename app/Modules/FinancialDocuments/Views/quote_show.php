<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/proformas') ?>"
class="back">&larr;
<?= lang('FinancialDocuments.quoteName') ?></a>

</div>
<?php if (auth()->user()->can('quotes.edit')): ?>
<div class="col-auto">
<a href="<?= url_to('quote-edit', $financialDocument->hash_id) ?>" class="btn btn-primary"><?= lang('FinancialDocuments.editQuote') ?></a>
</div>
<?php endif ?>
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
        <p><?= lang('FinancialDocuments.labelStatus') ?>: <?= getApprovalBadge($financialDocument->approval_status) ?></p>
      </div>
    </div>

    <!-- Invoice Table -->
    <div class="table-responsive">

        <?= view('App\Modules\FinancialDocuments\Views\_items_list', ['items' => $items, 'financialDocument' => $financialDocument]) ?>
    </div>

    <!-- Footer Section -->
    <p class="text-center mt-5">
      <em>This is a Proforma invoice and not a tax invoice. Payment details will be provided upon acceptance.</em>
    </p>
  


</x-admin-box>


<br/>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>



<?php $this->endSection() ?>