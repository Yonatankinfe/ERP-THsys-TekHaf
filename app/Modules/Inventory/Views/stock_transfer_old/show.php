<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>"
class="back">&larr;
<?= lang('Inventory.stockTransferVoucherTitle') ?></a>

</div>

<div class="col-auto">

<!-- 'draft','pending_approval','approved','rejected' -->
<?php if (auth()->user()->can('stocktransfer.edit') && $voucher->status === 'draft'): ?>

    <a href="#" class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill me-2"
   hx-get="<?= url_to('stocktransfer-review', $voucher->hash_id); ?>"
   hx-target="#modals-container"
   hx-trigger="click"
   hx-swap="innerHTML"
   _="on htmx:afterOnLoad wait 10ms then add .show to #modal then add .show to #modal-backdrop">
    <?= lang('Inventory.approveTransfer') ?>
</a> 

<a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill me-1" href="<?= url_to('stocktransfer-edit', $voucher->hash_id) ?>"><?= lang('Bonfire.edit') ?></a>
<?php endif ?>

</div>

</div>
</x-page-head>



<x-admin-box>

<!-- Header Section -->
  <div class="d-flex justify-content-between align-items-center mb-4">
  <div>
  <h2><?= ucwords(lang('Inventory.stockTransferVoucherTitle')) ?></h2>
  </div>
  <div class="text-end">
  <h5>ZELAKI MANUFACTURING PLC</h5>
  <p>
  TIN: 0045170315<br>
  Sub city: Mekelle Adi Haki<br>
  Tel: +251 91 120 0000<br>
  Email: info@tekhafaluminium.com          
  </p>
  </div>
  </div>

    <!-- Client and Invoice Info -->
    <div class="row">
      <div class="col-md-6">
        <h5>Department details:</h5>
        <p>
          <?= mb_strtoupper($sourceEntity->name) ?><br>
          <?php if (!empty($sourceEntity->tin)): ?>
          TIN: <?= $sourceEntity->tin ?><br>
          <?php endif ?>
          
          <?php if (!empty($sourceEntity->primary_email)): ?>
          Email: <?= $sourceEntity->primary_email ?>
          <?php endif ?>
        </p>
      </div>
      <div class="col-md-6 text-end">
        <p class="mb-1"><?= lang('RawMaterials.labelRMRVNumber') ?>: <?= $voucher->reference_number ?></p>
        <p class="mb-1"><?= lang('RawMaterials.labelDocumentDate') ?>: <?= date('d-M-Y', strtotime($voucher->transfer_date)) ?></p>
        <p class="mb-1"><?= lang('RawMaterials.labelPostedBy') ?>: <?= $transferer->first_name ?> <?= $transferer->last_name ?></p>
        <p class="mb-1"><?= lang('RawMaterials.labelPostedAt') ?>: <?= date('H:i - d-M-Y', strtotime($voucher->created_at)) ?></p>

        <?php if($voucher->status === 'approved' &&  isset($approver)): ?>

         <p class="mb-1"><?= lang('RawMaterials.labelApprovedBy') ?>: <?= $approver->first_name ?> <?= $approver->last_name ?></p>
       <?php endif ?>

        <p><?= lang('RawMaterials.labelStatus') ?>: <?= getApprovalBadge($voucher->status) ?></p>
      </div>
    </div>

</x-admin-box>


<!-- Stock Transfer Table -->

  <x-admin-box>
        <h5 class="mb-3"><?= lang('Inventory.labelTransferItems') ?></h5>
        <div class="table-responsive">          

        </div>  

<?php if (!empty($voucher->memos)): ?>
  <div class="mb-1 mt-4"><strong><?= lang('RawMaterials.labelMemos') ?><?= lang('RawMaterials.colon') ?></strong> <?= esc($voucher->memos) ?></div>
<?php endif ?>

<?php if (!empty($voucher->truck_license_plate)): ?>
  <div class="mb-1"><strong><?= lang('RawMaterials.labelPlateNumber') ?><?= lang('RawMaterials.colon') ?></strong> <?= esc($voucher->truck_license_plate) ?></div>
<?php endif ?>

<?php if (!empty($voucher->driver_name)): ?>
<div class="mb-1"><strong><?= lang('RawMaterials.labelDriverName') ?><?= lang('RawMaterials.colon') ?></strong> <?= esc($voucher->driver_name) ?></div>
<?php endif ?>

  </x-admin-box>


<?php $this->endSection() ?>