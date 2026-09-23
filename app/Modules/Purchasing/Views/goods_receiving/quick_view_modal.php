<?php
use App\Modules\Purchasing\Constants\GoodsReceivingStatus; 
use App\Modules\Vehicles\Models\VehiclesModel;
use App\Modules\Inventory\Models\WarehouseLocationModel;

$vehiclesModel = new VehiclesModel();
$warehouseLocationModel = new WarehouseLocationModel();
?>

<div id="quickview-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div id="quickview-modal" class="modal fade show" style="display:block;" tabindex="-1">

<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content">

<div class="modal-header border-0">
    <h5 class="modal-title">
        <i class="fas fa-truck-arrow-right text-primary me-2"></i>
        <?= lang('Purchasing.labelGoodReceivingDetails') ?>: <span class="text-primary">GRV-<?= esc($grv->reference_number) ?></span>
    </h5>
    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="<?= lang('Inventory.labelCloseModal') ?>" onclick="closeQuickView()"></button>
</div>

<div class="modal-body">
    
<!-- Client and GRV Info -->
<div class="row mb-4">
    <div class="col-md-6">
        <h6><?= lang('Purchasing.labelSupplier') ?>:</h6>
        <p>
            <?= mb_strtoupper($supplier->name ?? '') ?><br>
            <?php if (!empty($supplier->tin ?? '')): ?>
                TIN: <?= esc($supplier->tin) ?><br>
            <?php endif ?>
            Tel: <?= esc($supplier->phone ?? '') ?><br>
            <?php if (!empty($supplier->email ?? '')): ?>
                Email: <?= esc($supplier->email) ?>
            <?php endif ?>
        </p>
        <?php if ($purchaseOrder): ?>
            <div class="mt-2">
                <span class="badge bg-info">
                    <i class="fas fa-file-contract me-1"></i>
                    PO: <?= esc($purchaseOrder->reference_number ?? 'N/A') ?>
                </span>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-md-6 text-end">
        <p class="mb-1"><?= lang('Purchasing.labelReference') ?>: GRV-<?= esc($grv->reference_number) ?></p>
        <p class="mb-1"><?= lang('Purchasing.labelDate') ?>: <?= date('F d, Y', strtotime($grv->receipt_date)) ?></p>
        <?php if (!empty($grv->supplier_delivery_note_number)): ?>
            <p class="mb-1">Supplier DN: <?= esc($grv->supplier_delivery_note_number) ?></p>
        <?php endif; ?>
        <?php if (!empty($grv->delivery_note_number)): ?>
            <p class="mb-1">Delivery Note: <?= esc($grv->delivery_note_number) ?></p>
        <?php endif; ?>
        <p class="mb-1"><?= lang('Purchasing.labelReceivedBy') ?>: <?= esc($creator->first_name ?? '') ?> <?= esc($creator->last_name ?? '') ?></p>
        <p class="mb-1"><?= lang('Purchasing.labelReceivedAt') ?>: 
            <?= date('H:i - d-M-y', strtotime($grv->created_at)) ?>
        </p>
        <?php if($grv->status === GoodsReceivingStatus::APPROVED && !empty($grv->approved_by)): ?>
            <p class="mb-1 mt-2"><?= lang('Purchasing.labelApprovedBy') ?>: 
                <?php 
                $approver = model('Bonfire\Users\Models\UserModel')->find($grv->approved_by);
                echo esc($approver->first_name ?? '') . ' ' . esc($approver->last_name ?? '');
                ?>
            </p>
            <p class="mb-1"><?= lang('Purchasing.labelApprovedAt') ?>: 
                <?= date('H:i - d-M-y', strtotime($grv->approved_at)) ?>
            </p>
        <?php endif; ?>
        <p><?= lang('Purchasing.labelStatus') ?>: <?= getApprovalBadge($grv->status) ?></p>
    </div>
</div>
    

<!-- Items Table -->
<div class="table-responsive">
<table class="table table-bordered table-hover table-sm align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= mb_strtoupper(lang('Purchasing.labelCode')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelDescription')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelPlateNumber')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUom')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelReceivedQty')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUnitPrice')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelLineTotal')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelWarehouse')) ?></th>
          
        </tr>
      </thead>
      <tbody>
    <?php if (isset($items) && count($items)) : ?>
    <?php $serialNumber = 1; ?>
    <?php foreach ($items as $item) : ?>

      <?php
        $vehicle = $vehiclesModel->find($item->vehicle_id);
        $location = $warehouseLocationModel->find($item->warehouse_location_id);

      // Plate number
        if (!empty($vehicle)) {
            // Handle both array and object responses
            if (is_array($vehicle)) {
                $plateNumber = isset($vehicle['plate_number']) ? esc($vehicle['plate_number']) : '';
            } else {
                $plateNumber = esc($vehicle->plate_number);
            }
        } else {
            $plateNumber = '';
        }

        // Location
        if (!empty($location)) {
            // Handle both array and object responses
            if (is_array($location)) {
                $locationName = isset($location['name']) ? esc($location['name']) : 'N/A';
            } else {
                $locationName = esc($location->name);
            }
        } else {
            $locationName = 'N/A';
        }
      ?>      
       
        <?php
          $itemCode = esc(mb_strtoupper($item->item_code));
          $itemDescription = esc(mb_strtoupper($item->item_description));
          $unitOfMeasure = esc(mb_strtoupper($item->unit_of_measure));
          $quantityOrdered = esc(number_format($item->quantity_ordered, 0));
          $quantity = esc(number_format($item->quantity_received, 0));
          $unitPrice = esc(number_format($item->unit_price, 2));
          $lineTotal = $item->quantity_received * $item->unit_price;
          $lineTotal = formatDecimal($lineTotal);
        ?>

        <tr>
          <td><?= $serialNumber ?></td>
          <td><?= $itemCode ?></td>
          <td><?= $itemDescription ?></td>
          <td><?= $plateNumber ?></td>
          <td><?= $unitOfMeasure ?></td>
          <td><?= $quantity ?></td>
          <td><?= $unitPrice ?></td>
          <td><?= $lineTotal ?></td>
          <td><?= $locationName ?></td>
          
        </tr>
    <?php $serialNumber++; ?>     
    <?php endforeach ?>
    <?php endif ?>

      </tbody>


      <tfoot>
        <tr>
          <td colspan="7" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.subTotal')) ?></strong></td>
          <td><?= formatDecimal($grv->sub_total_amount) ?></td>
        </tr>
        <tr>
          <td colspan="7" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.vatPercent')) ?></strong></td>
          <td><?= formatDecimal($grv->tax_amount) ?></td>
        </tr>
        <tr>
          <td colspan="7" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.grandTotal')) ?></strong></td>
          <td><b><?= formatDecimal($grv->grand_total_amount) ?></b></td>
        </tr>
      </tfoot>
      
</table>
    </div>
    
</div>

<div class="modal-footer border-top-0">


    <a href="<?= url_to('grv-show', $grv->hash_id) ?>" class="btn btn-secondary text-decoration-none px-3 rounded-pill">
        <i class="fas fa-external-link-alt me-1"></i> <?= lang('Purchasing.labelShow') ?>
    </a>


    <!-- Edit -->
   <?php if ($grv->status === GoodsReceivingStatus::DRAFT): ?>
    <?php if ($canEdit ?? false): ?>
    <a class="btn btn-secondary text-decoration-none px-4 rounded-pill" href="<?= url_to('grv-edit', $grv->hash_id) ?>">
            <i class="fas fa-pencil-alt me-1"></i> <?= lang('Purchasing.edit') ?></a>
    <?php endif; ?>
    <?php endif; ?>

    <?php if (($canPrint ?? false) && GoodsReceivingStatus::isPrintable($grv->status)): ?>

    <a class="btn btn-secondary text-decoration-none px-4 rounded-pill" href="<?= url_to('grv-print', $grv->hash_id) ?>">
            <i class="fas fa-print me-2"></i> <?= lang('Purchasing.print') ?></a>      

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