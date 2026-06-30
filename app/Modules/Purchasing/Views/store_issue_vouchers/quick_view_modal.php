<div id="quickview-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div id="quickview-modal" class="modal fade show" style="display:block;" tabindex="-1">

<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content">

<div class="modal-header border-0">
    <h5 class="modal-title">
        <i class="fas fa-dolly-flatbed text-primary me-2"></i>
        <?= lang('Purchasing.labelStoreIssueDetails') ?>: <span class="text-primary">SIV-<?= esc($voucher->reference_number) ?></span>
    </h5>
    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="<?= lang('Inventory.labelCloseModal') ?>" onclick="closeQuickView()"></button>
</div>

<div class="modal-body">
    
<div class="row mb-4">
  <div class="col-md-6">
    <!-- Check if it's Internal vs External for the recipient label -->
    <?php if ($voucher->transaction_type === 'internal'): ?>
        <h6 class="mb-1"><?= mb_strtoupper(lang('Purchasing.labelIssuedTo')) ?></h6>
        <p><?= mb_strtoupper($voucher->department_name) ?></p>        
    <?php else: ?>
        <h6 class="mb-1">ISSUED TO (EXTERNAL)</h6>
        <p class="mb-0"><?= mb_strtoupper(esc($voucher->customer_name) ?? 'External Entity') ?></p>    
        <p class="mb-0">TIN: <?= esc($voucher->customer_tin) ?? 'N/A' ?></p>
        <p class="mb-0">Phone: <?= esc($voucher->customer_mobile_phone) ?? 'N/A' ?></p>
        
        <div class="row mt-4">        
        <div class="col-md-12">
                <h6 class="border-bottom pb-2 mb-2"><?= lang('Purchasing.labelShippingAndDelivery') ?></h6>
            </div>
        </div>

        <p class="mb-0"><?= lang('Purchasing.labelDeliveryNote') ?>: <?= esc($voucher->delivery_note_number) ?? 'N/A' ?></p>
        <p class="mb-0"><?= lang('Purchasing.labelShippingAddress') ?>: <?= esc($voucher->shipping_address) ?? 'N/A' ?></p>
        <p class="mb-0"><?= lang('Purchasing.labelShippingMethod') ?>: <?= mb_strtoupper(esc($voucher->shipping_method)) ?? 'N/A' ?></p>
        <p class="mb-0"><?= lang('Purchasing.labelTrackingNumber') ?>: <?= esc($voucher->tracking_number) ?? 'N/A' ?></p>
    <?php endif; ?>
  </div>
  
  <div class="col-md-6 text-end">
    <p class="mb-0"><?= lang('Purchasing.labelReference') ?><?= lang('Purchasing.colon') ?> SIV-<?= esc($voucher->reference_number) ?></p>
    <p class="mb-0"><?= lang('Purchasing.labelDate') ?><?= lang('Purchasing.colon') ?> <?= date('d-M-Y', strtotime($voucher->issue_date)) ?></p>

    <p class="mb-0"><?= lang('Purchasing.labelIssuedBy') ?><?= lang('Purchasing.colon') ?> <?= esc($voucher->issuer_full_name) ?? 'Undefined' ?> </p>
    <p class="mb-0"><?= lang('Purchasing.labelIssuedAt') ?><?= lang('Purchasing.colon') ?> <?= esc($voucher->created_at) ?? 'N/A' ?> </p>

    <?php if (auth()->user()->can('storeissuevouchers.view') && $voucher->status === 'approved'): ?>
        <p class="mb-0 mt-2"><?= lang('Purchasing.labelApprovedBy') ?><?= lang('Purchasing.colon') ?> <?= $voucher->approver_full_name ?? 'Undefined' ?> </p>
        <p class="mb-0"><?= lang('Purchasing.labelApprovedAt') ?><?= lang('Purchasing.colon') ?> <?= $voucher->approved_at ?? 'N/A' ?> </p>
    <?php endif ?>  


    <p><?= lang('Purchasing.labelStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge(esc($voucher->status)) ?></p>   
        
    
  </div>
</div>
    

<!-- Items Table -->
<h5><?= lang('Purchasing.labelItemsToIssue') ?></h5>
<div class="table-responsive">
<?php 
use App\Modules\Inventory\Models\WarehouseLocationModel;
$wlModel = new WarehouseLocationModel();
?>
<table class="table table-bordered table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= mb_strtoupper(lang('Purchasing.labelCode')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelDescription')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUnitOfMeasurementShort2')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelQuantity')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUnitCost')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelLineTotal')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelWarehouseLocation')) ?></th>
          
        </tr>
      </thead>
      <tbody>
    <?php if (isset($items) && count($items)) : ?>
    <?php $serialNumber = 1; ?>
    <?php foreach ($items as $item) : ?>
     
    <?php

      $itemCode = esc(mb_strtoupper($item->item_code));
      $itemDescription = esc(mb_strtoupper($item->item_description));
      $unitOfMeasure = esc(mb_strtoupper($item->unit_of_measure));
      $quantity = esc($item->quantity_issued);
      $unitCost = formatDecimal(esc($item->unit_cost)) ?? '0.00';
      $totalCost = formatDecimal(esc($item->total_cost)) ?? '0.00';
      $locationName = $wlModel->getLocationName($item->warehouse_location_id);

    ?>
 

        <tr>
          <td><?= $serialNumber ?></td>
          <td><?= $itemCode ?></td>
          <td><?= $itemDescription ?></td>
          <td><?= $unitOfMeasure ?></td>
          <td><?= $quantity ?></td>
          <td><?= $unitCost ?></td>
          <td><?= $totalCost ?></td>
          <td><?= $locationName ?></td>
        </tr>
        
    <?php $serialNumber++; ?>     
    <?php endforeach ?>
    <?php endif ?>

      </tbody>

      <tfoot>
        <tr>
        <td colspan="6" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.totalQuantity')) ?></strong></td>
        <td><b><?= formatDecimal($voucher->total_quantity) ?></b></td>
        </tr>

        <tr>
        <td colspan="6" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.grandTotal')) ?></strong></td>
        <td><b><?= formatDecimal($voucher->grand_total) ?></b></td>
        </tr>        
      </tfoot>
</table>
    </div>
    
    <!-- Purpose / Remarks -->
    <?php if (!empty($voucher->purpose)): ?>
    <div class="mt-3">
        <small class="text-muted"><?= lang('Inventory.labelPurposeRemarks') ?></small>
        <p class="mb-0"><?= nl2br(esc($voucher->purpose)) ?></p>
    </div>
    <?php endif; ?>
    
</div>

<div class="modal-footer border-top-0">

    <?php if (auth()->user()->can('stocktransfer.edit') && $voucher->status === 'draft'): ?>
        <button type="button" 
                class="btn btn-success px-4 rounded-pill"
                onclick="openDispatchFromQuickView(<?= $voucher->id ?>, '<?= esc($voucher->reference_number) ?>')">
            <i class="fas fa-truck"></i> <?= lang('Purchasing.labelApprovalIssue') ?>
        </button>
    <?php endif; ?>

    <a href="<?= url_to('store-issue-voucher-show', $voucher->hash_id) ?>" class="btn btn-secondary text-decoration-none px-3 rounded-pill">
        <i class="fas fa-external-link-alt me-1"></i> <?= lang('Purchasing.labelShow') ?>
    </a>


    <!-- Edit -->
    <?php if (auth()->user()->can('storeissuevouchers.edit') && $voucher->status === 'draft'): ?>
    <a class="btn btn-secondary text-decoration-none px-4 rounded-pill" href="<?= url_to('store-issue-voucher-edit', $voucher->hash_id) ?>">
            <i class="fas fa-pencil-alt me-1"></i> <?= lang('Purchasing.edit') ?></a>
    <?php endif ?>

    <?php if (auth()->user()->can('storeissuevouchers.edit') && $voucher->status === 'approved'): ?>

    <div class="dropdown">
      <button class="btn btn-secondary rounded-pill dropdown-toggle px-4" 
              type="button" 
              data-bs-toggle="dropdown" 
              aria-expanded="false">
        <i class="fas fa-print me-1"></i> Print
      </button>
      <ul class="dropdown-menu">
        <li>
          <a class="dropdown-item" target="_new" href="<?= url_to('store-issue-voucher-print', $voucher->hash_id) ?>">
            <i class="fas fa-print me-2"></i> <?= lang('Purchasing.printSIV') ?>
          </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <a class="dropdown-item" target="_new" href="<?= url_to('store-issue-voucher-print-gate-pass', $voucher->hash_id) ?>">
            <i class="fas fa-print me-2"></i> <?= lang('Purchasing.printGatePass') ?>
          </a>
        </li>
      </ul>
    </div>        

    <?php endif ?>


    <button type="button" class="btn btn-light px-4 rounded-pill" onclick="closeQuickView()">
        <i class="fas fa-times me-1"></i> <?= lang('Purchasing.labelClose') ?>
    </button>

</div>

</div>
</div>
</div>

<style>
.info-box {
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}
#quickview-modal .modal-body {
    max-height: 70vh;
    overflow-y: auto;
}
</style>

<script>
function closeQuickView() {
    const modal = document.getElementById('quickview-modal');
    const backdrop = document.getElementById('quickview-backdrop');
    if (modal) modal.remove();
    if (backdrop) backdrop.remove();
    
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
}

function openDispatchFromQuickView(transferId, transferRef) {
    // Close quick view first
    closeQuickView();
    
    // Open dispatch modal
    htmx.ajax('GET', `<?= $adminLink ?>approval-modal/${transferId}`, {
        target: '#modals-container',
        swap: 'innerHTML'
    });
}

// Close on ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeQuickView();
    }
});

// Prevent body scroll when modal is open
document.body.classList.add('modal-open');
document.body.style.overflow = 'hidden';
document.body.style.paddingRight = '15px';
</script>