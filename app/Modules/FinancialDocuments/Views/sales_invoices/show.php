<?php 
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\VehiclesIdentification\Models\VehiclesIdentificationModel;

$financialDocumentModel = new FinancialDocumentModel();
$userModel = new UserModel();
$vehicleModel = new VehiclesIdentificationModel();

$userId = auth()->id();
$user = $userModel->find($userId);

if (!empty($item['vehicle_identification_id'])) {
            $vehicle = $vehicleModel->getVehicleById($item['vehicle_identification_id']);
            if ($vehicle) {
                $vehicles[] = $vehicle; // Add vehicle to the list
            }
        }

$offerLabel = $financialDocumentModel->getOfferValidityLabel($financialDocument->offer_validity);
$deliveryTimeLabel = $financialDocumentModel->getDeliveryTimeLabel($financialDocument->delivery_time);
$paymentMethodLabel = $financialDocumentModel->getPaymentMethodLabel($financialDocument->payment_method);
$getWarrantyPeriodLabel = $financialDocumentModel->getWarrantyPeriodLabel($financialDocument->warranty_period);

$this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/sales-invoices') ?>"
class="back">&larr;
<?= lang('FinancialDocuments.salesInvoiceName') ?></a>

</div>

<div class="col-auto">

<?php if ($user->inGroup('superadmin', 'finance') && auth()->user()->can('salesinvoices.edit') && $financialDocument->approval_status === 'approved'): ?>
<a class="btn btn-primary text-decoration-none px-3 rounded-pill mb-1 me-1" href="<?= url_to('salesinvoice-edit', $financialDocument->hash_id) ?>"><?= lang('FinancialDocuments.edit') ?></a>
<?php endif ?>

<?php if (auth()->user()->can('salesinvoices.view') && $financialDocument->approval_status === 'approved'): ?>
<a class="btn btn-outline-dark text-decoration-none px-3 rounded-pill mb-1" target="_new" href="<?= url_to('salesinvoice-print', $financialDocument->hash_id) ?>"><?= lang('FinancialDocuments.print') ?></a>
<?php endif ?>

</div>
</div>
</x-page-head>

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($financialDocument->id)): ?>
<?= renderStepper($financialDocument->approval_status, 'sales_invoices') ?>
<?php endif ?>
</div>
</div>

<x-admin-box>

<!-- Header Section -->
  <div class="d-flex justify-content-between align-items-center mb-4">
  <div>
  <?php if ($financialDocument->type === 'credit_sales_invoice'): ?>
  <h2><?= lang('FinancialDocuments.creditSalesInvoiceAttachment') ?></h2>
  <?php elseif ($financialDocument->type === 'cash_sales_invoice'): ?>
  <h2><?= lang('FinancialDocuments.cashSalesInvoiceAttachment') ?></h2>
  <?php else: ?>
  <h2><?= lang('FinancialDocuments.unknownInvoiceType') ?></h2>
  <?php endif; ?>

  </div>
  <div class="text-end">
  <h5>TEKHAF TRADING PLC</h5>
  <p>
  <?= lang('FinancialDocuments.labelTin') ?>: 0045170315<br>
  <?= lang('FinancialDocuments.labelSubCity') ?>: KIRKOS<br>
  <?= lang('FinancialDocuments.labelPhone') ?>: +251 91 123 8101<br>
  <?= lang('FinancialDocuments.labelEmail') ?>: info@tekhaftrading.com          
  </p>
  </div>
  </div>

    <!-- Client and Invoice Info -->
    <div class="row mb-4">
      <div class="col-md-6">
        <h6><?= lang('FinancialDocuments.labelBillTo') ?>:</h6>
        <p>
          <?= mb_strtoupper($client->title) ?><br>
          <?php if (!empty($client->tin)): ?>
          <?= lang('FinancialDocuments.labelTin') ?>: <?= $client->tin ?><br>
          <?php endif ?>
          <?= lang('FinancialDocuments.labelPhone') ?>: <?= $client->phone ?><br>
          <?php if (!empty($client->primary_email)): ?>
          <?= lang('FinancialDocuments.labelEmail') ?>: <?= $client->primary_email ?>
          <?php endif ?>
        </p>
      </div>
      <div class="col-md-6 text-end">
        <p class="mb-1"><?= lang('FinancialDocuments.labelSalesInvoiceReferenceNumberPlaceholder') ?>: <?= $financialDocument->reference_number ?></p>
        <p class="mb-1"><?= lang('FinancialDocuments.labelSalesInvoiceDate') ?>: <?= date('M d, Y', strtotime($financialDocument->issue_date)) ?></p>
        <p class="mb-1"><?= lang('FinancialDocuments.labelFSNumber') ?>: <?= $financialDocument->fs_number ?></p>        
        <p class="mb-1"><?= lang('FinancialDocuments.labelPostedBy') ?>: <?= $agent->first_name ?> <?= $agent->last_name ?></p>
        <p class="mb-1"><?= lang('FinancialDocuments.labelPostedAt') ?>: 

          <?= date('H:i - d-M-y', strtotime($financialDocument->created_at)) ?> (<?= custom_humanize($financialDocument->created_at) ?>)</p>

        <?php if($financialDocument->approval_status === 'approved' &&  isset($approver)): ?>

         <p class="mb-1"><?= lang('FinancialDocuments.labelApprovedBy') ?>: <?= $approver->first_name ?> <?= $approver->last_name ?></p>
       <?php endif ?>

        <p><?= lang('FinancialDocuments.labelStatus') ?>: <?= getApprovalBadge($financialDocument->approval_status) ?></p>
      </div>
    </div>

    </x-admin-box>
        
  <x-admin-box>
  <h4 class="mb-3"><?= lang('FinancialDocuments.labelItems') ?></h4>

      <div class="table-responsive">
          <?= view('App\Modules\FinancialDocuments\Views\sales_invoices\_items_list', ['items' => $items, 'financialDocument' => $financialDocument, 'vehicleModel' => $vehicleModel]) ?>
      </div>
  </x-admin-box>

<?php $this->endSection() ?>