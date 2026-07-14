<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php
// Set the isEditable flag based on whether the $siv variable is set and the status is 'draft'
$isEditable = !isset($grv) || (isset($grv) && $grv->status !== 'approved');
?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>"
class="back">&larr;
<?= lang('Purchasing.goodsReceivingVouchersTitle') ?></a>
<h2><?= ! is_null($grv->id) ? lang('Purchasing.editGoodsReceivingVoucherPage') : lang('Purchasing.newGoodsReceivingVoucherPage') ?></h2>
</div>

<div class="col-auto">
<?php if (isset($grv->id)): ?>
<?= renderStepper($grv->status, 'goods_receiving') ?>

<?php else: ?>
<?= renderStepper('draft', 'goods_receiving') ?>  
<?php endif ?>
</div>

<div class="col-auto">
<?php if (isset($purchaseOrder)): ?>    
    <a href="<?= url_to('purchaseorder-show', $purchaseOrder->hash_id) ?>" 
       class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 me-1 rounded-pill">
        <?= lang('Purchasing.viewPO') ?>
    </a>
<?php endif; ?>

<?php if (! is_null($grv->id)) : ?>
<a href="<?= url_to('grv-show', $grv->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 me-1 rounded-pill"><?= lang('Purchasing.show') ?></a>
<?php endif ?>

</div>


</div>
</x-page-head>

<div id="hx_response"></div>

<form id="grvForm" method="POST" autocomplete="off" 
      hx-post="<?= $adminLink . 'save' ?>" 
      hx-target="#hx_response" 
      hx-swap="innerHTML" novalidate>

<?= csrf_field() ?>

<?php if (!is_null($grv)): ?>
    <input type="hidden" name="id" id="id" value="<?= $grv->id ?>">
    <input type="hidden" name="hash_id" id="hash_id" value="<?= $grv->hash_id ?>">
<?php endif; ?>

<!-- PO Reference -->
<?php if (!is_null($purchaseOrder)): ?>
    <input type="hidden" name="purchase_order_id" value="<?= $purchaseOrder->id ?>">
<?php endif; ?>




<?php 
    // Determine if this is a NEW record or an EXISTING one
    $isNew = !isset($grv) || empty($grv->id);
    
    // The form is editable if it's NEW OR if the status is DRAFT
    $isEditable = $isNew || (in_array($grv->status, ['draft','pending_inspection']));
?>


<?php if (!$isEditable): ?>
    <div class="alert alert-warning border-left-warning shadow-sm" role="alert">
        <div class="d-flex align-items-start">
            <!-- Large icon for immediate visual impact -->
            <i class="fas fa-lock mr-3 mt-1 fa-2x text-warning me-3"></i>
            <div>
                <h4 class="alert-heading font-weight-bold">Restricted Access: Record Finalized</h4>
                <p class="mb-2">
                    This <strong>Good Receiving Voucher</strong> has been processed and is currently in 
                    <strong><?= strtoupper($grv->status) ?></strong> status.
                </p>
                <p>
                    To maintain the integrity of the audit trail, modifications to finalized records are strictly prohibited. 
                    The form is now in <strong>Read-Only</strong> mode.
                </p>
                <hr>
                <p class="mb-0 small">
                    <strong>Note:</strong> If an urgent correction is required, please contact the <strong>ICT Department</strong> or a System Administrator for an authorized override.
                </p>
            </div>
        </div>
    </div>
<?php endif; ?>




<x-admin-box>
<h5 class="mb-3"><?= lang('Purchasing.grvInformation') ?></h5>    

<div class="row">               
<div class="col-md-6">

    <!-- Supplier Info (Read-only from PO) -->
    <div class="mb-3 row">
        <label for="supplier_name" class="col-md-4 form-label"><?= lang('Purchasing.labelSupplier') ?></label>
        <div class="col-md-8">
       
        <input type="text" class="form-control" id="supplier_name" name="supplier_name" value="<?= !is_null($grv->supplier_id) ? mb_strtoupper($supplier->name) : '' ?>" required autocomplete="off" placeholder="<?= lang('Purchasing.placeholderSearchCompany') ?>">     
        <input type="hidden" class="form-control" id="supplier_id" name="supplier_id" value="<?= old('supplier_id', $grv->supplier_id ?? '') ?>" readonly>         
        </div>
    </div>

    <div class="mb-2 row">
        <label for="supplier_tin" class="col-md-4 form-label"><?= lang('Purchasing.labelTin') ?></label>
        <div class="col-md-8">
        <input type="text" class="form-control" id="supplier_tin" name="supplier_tin" value="<?= !is_null($grv->supplier_id) ? $supplier->tin : '' ?>" readonly>
        </div>
    </div>
    
    <div class="mb-3 row">
        <label for="supplier_phone" class="col-md-4 form-label"><?= lang('Purchasing.labelMobilePhone') ?></label>
        <div class="col-md-8">
        <input type="text" class="form-control" id="supplier_phone" name="supplier_phone" value="<?= !is_null($grv->supplier_id) ? $supplier->phone : '' ?>" readonly>
        </div>
    </div>
</div>

<div class="col-md-3">

<div class="form-floating mb-3">
<input type="date" class="form-control" id="receipt_date" name="receipt_date" placeholder="<?= lang('Purchasing.labelDate') ?>" value="<?= old('receipt_date', $grv->receipt_date ?? $today) ?>" readonly>
<label for="receipt_date"><?= lang('Purchasing.labelDate') ?></label>
</div>

<div class="form-floating mb-3">
    <input type="text" class="form-control" readonly 
           value="<?= $currentUser->first_name . ' ' . $currentUser->last_name ?>">
    <input type="hidden" name="received_by" value="<?= auth()->id() ?>">
    <label><?= lang('Purchasing.labelReceivedBy') ?></label>
</div>
</div>   

<div class="col-md-3">

<div class="form-floating mb-3">
<input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="<?= lang('Purchasing.labelGRVNumber') ?>" value="<?= old('reference_number', $grv->reference_number ?? $referenceNumber) ?>" readonly>
<label for="reference_number"><?= lang('Purchasing.labelGRVNumber') ?></label>
</div>

    <!-- PO Reference Number (Read-only) -->
    <div class="form-floating mb-3 d-none">
    <input type="text" class="form-control" id="PONumber" name="PONumber" placeholder="<?= lang('Purchasing.labelPONumber') ?>" value="<?= old('reference_number', $purchaseOrder->reference_number ?? '') ?>" readonly>
    <label for="PONumber"><?= lang('Purchasing.labelPONumber') ?></label>
    </div>

    <!-- Memo -->
    <div class="form-floating mb-3 d-none">
    <input type="text" class="form-control" id="memos" name="memos" placeholder="<?= lang('Purchasing.labelMemo') ?>" value="<?= old('memos', $grv->memos ?? '') ?>">
    <label for="memos"><?= lang('Purchasing.labelMemo') ?></label>
    </div>

    <!-- Status (Hidden for new, shown for edit) -->
    <?php if (!is_null($grv)): ?>
    <div class="form-floating mb-3">
        <select class="form-select" id="status" name="status" disabled>
            <option value="draft" <?= ($grv->status ?? 'draft') === 'draft' ? 'selected' : '' ?>>
                <?= lang('Purchasing.statusDraft') ?>
            </option>
            <option value="pending_inspection" <?= ($grv->status ?? '') === 'pending_inspection' ? 'selected' : '' ?>>
                <?= lang('Purchasing.statusPendingInspection') ?>
            </option>
            <option value="posted" <?= ($grv->status ?? '') === 'posted' ? 'selected' : '' ?>>
                <?= lang('Purchasing.statusPosted') ?>
            </option>
        </select>
        <label for="status"><?= lang('Purchasing.labelStatus') ?></label>
    </div>
    <?php else: ?>
    <input type="hidden" name="status" value="draft">
    <?php endif; ?>    

</div> 
</div>

</x-admin-box>

<div class="row mt-3 mb-3">

    <div class="col-sm-3">
    <div class="form-group">
        <label for="po_selector" class="form-label"><?= lang('Purchasing.labelSelectPurchaseOrder') ?></label>
        <select id="po_selector" name="purchase_order_id" class="form-control" 
            hx-post="<?= $adminLink . 'get-po-items' ?>"
            hx-target="#po-items-container"
            hx-swap="innerHTML"
            hx-trigger="change">
            <option value="">-- Select a PO --</option>
            <?php foreach ($approvedPOs as $po): ?>
                <option value="<?= $po->id ?>" <?= isset($grv->purchase_order_id) && $grv->purchase_order_id == esc($po->id) ? 'selected' : '' ?>><?= esc($po->reference_number) ?></option>
            <?php endforeach; ?>
        </select>

    </div>
    </div>

    <div class="col-sm-3">
    <div class="form-group">
    <label for="terms" class="form-label"><?= lang('Purchasing.labelSupplierDeliveryNoteNumber') ?></label>
    <input type="text" class="form-control" id="supplier_delivery_note_number" name="supplier_delivery_note_number" placeholder="<?= lang('Purchasing.labelSupplierDeliveryNoteNumber') ?>" value="<?= old('supplier_delivery_note_number', $grv->supplier_delivery_note_number ?? '') ?>">
    </div>
    </div>

    <!-- Delivery Note Number -->
    <div class="col-sm-3">
    <div class="form-group">
    <label for="terms" class="form-label"><?= lang('Purchasing.labelDeliveryNoteNumber') ?></label>
    <input type="text" class="form-control" id="delivery_note_number" 
                   name="delivery_note_number" 
                   value="<?= old('delivery_note_number', $grv->delivery_note_number ?? '') ?>"
                   placeholder="<?= lang('Purchasing.enterDeliveryNote') ?>">
    </div>
    </div>

    <!-- Carrier Name -->
    <div class="col-sm-3">
    <div class="form-group">
    <label for="terms" class="form-label"><?= lang('Purchasing.labelCarrierName') ?></label>
    <input type="text" class="form-control" id="carrier_name" 
                               name="carrier_name" 
                               value="<?= old('carrier_name', $grv->carrier_name ?? '') ?>"
                               placeholder="<?= lang('Purchasing.enterCarrierName') ?>">
    </div>
    </div>

<!-- Vehicle Number -->
<div class="col-sm-3">
<div class="form-group">
<label for="vehicle_number" class="form-label"><?= lang('Purchasing.labelVehicleNumber') ?></label>
<input type="text" class="form-control" id="vehicle_number" 
               name="vehicle_number" 
               value="<?= old('vehicle_number', $grv->vehicle_number ?? '') ?>"
               placeholder="<?= lang('Purchasing.enterVehicleNumber') ?>">
</div>
</div>


<div class="col-sm-3">
<div class="form-group">
<label for="terms" class="form-label"><?= lang('Purchasing.labelTerms') ?></label>
<input type="text" class="form-control" id="terms" name="terms" placeholder="<?= lang('Purchasing.labelTerms') ?>" value="<?= old('terms', $grv->terms ?? '') ?>">
</div>
</div>
</div>

        <!-- Previous GRVs Alert (if any) -->
        <?php if (!empty($existingGRVs)): ?>
        <div class="alert alert-info mt-3">
            <i class="fas fa-info-circle"></i> 
            <strong><?= lang('Purchasing.previousGRVs') ?>:</strong>
            <?php foreach ($existingGRVs as $existingGRV): ?>
                <a href="<?= url_to('grv-show', $existingGRV->hash_id) ?>" target="_blank" class="badge bg-primary">
                    <?= esc($existingGRV->reference_number) ?> 
                    (<?= date('M d, Y', strtotime($existingGRV->receipt_date)) ?>)
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

<x-admin-box class="mt-3">
<h5 class="mb-3"><?= lang('Purchasing.receivedItems') ?></h5>

<div class="row pb-2 mb-2 border-bottom">
<div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.labelCode') ?></label></div>        
<div class="col-md-3"><label class="form-label text-uppercase"><?= lang('Purchasing.labelDescription') ?></label></div>     
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelUnitOfMeasurementShort2') ?></label></div>            
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelOrderedQty') ?></label></div>
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelReceived') ?></label></div>
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelUnitPrice') ?></label></div>
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelLineTotal') ?></label></div>
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelWarehouse') ?></label></div>
</div>

<div id="voucher_items">    
<div id="po-items-container">    

    <?php if (!empty($items)): ?>
        <?php foreach ($items as $index => $item): ?>
            
            <span id="row<?= $index + 1 ?>">

            <div class="row tr_input align-items-center border-bbottom">
                
                <div class="col-md-2 mb-2">
                    <input type="hidden" class="itemid" name="itemid[<?= $index + 1 ?>]" id="itemid_<?= $index + 1 ?>" value="<?= esc($item->item_id ?? '') ?>" placeholder="Item ID" readonly>

                    <input type="hidden" name="poitemid[]" id="poitemid_<?= $index + 1 ?>" value="<?= esc($item->po_item_id ?? '') ?>">

                    <input type="text" class="form-control itemcode" name="itemcode[<?= $index + 1 ?>]" id="itemcode_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.searchCode') ?>" value="<?= esc($item->item_code ?? '') ?>" required>
                </div>

                <div class="col-md-3 mb-2">                    
                <input type="text" class="form-control itemdescription" name="itemdescription[<?= $index + 1 ?>]" id="itemdescription_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialDescription') ?>" value="<?= esc($item->item_description ?? '') ?>" required>               
                </div>
                <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemunitofmeasure" name="itemunitofmeasure[<?= $index + 1 ?>]" id="itemunitofmeasure_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelUnitOfMeasurementShort2') ?>" value="<?= esc($item->unit_of_measure ?? '') ?>">
                </div>
                <div class="col-md-1 mb-2">
                <input type="number" readonly class="form-control itemquantity" name="itemquantity[<?= $index + 1 ?>]" id="itemquantity_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelOrderedQty') ?>" value="<?= esc(intval($item->quantity_ordered) ?? '1') ?>">
                </div>

                <div class="col-md-1 mb-2">
                <input type="number" class="form-control receivedquantity" name="receivedquantity[<?= $index + 1 ?>]" id="receivedquantity_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelReceived') ?>" value="<?= esc(intval($item->quantity_received) ?? '1') ?>" min="1" max="<?= $item->quantity_ordered ?>" required>
                </div>

                <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemunitprice" name="itemunitprice[<?= $index + 1 ?>]" id="itemunitprice_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelUnitPrice') ?>" value="<?= esc($item->unit_price) ?? '1.00' ?>" min="1" required>
                </div>  

                <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemlinetotal" name="itemlinetotal[<?= $index + 1 ?>]" id="itemlinetotal_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelLineTotal') ?>" value="<?= esc($item->line_total) ?? '0.00' ?>" readonly>

                <input readonly type="hidden" class="form-control itemtaxrate" name="itemtaxrate[<?= $index + 1 ?>]" id="itemtaxrate_<?= $index + 1 ?>" placeholder="Tax rate id" value="<?= esc($item->tax_rate ?? '0.15') ?>">

                <input readonly type="hidden" class="form-control linetaxamount" name="linetaxamount[<?= $index + 1 ?>]" id="linetaxamount_<?= $index + 1 ?>" placeholder="Line tax amount" value="<?= esc($item->line_tax_amount ?? '') ?>">

                <input readonly type="hidden" class="form-control itemdefaulttaxrateamount" name="itemdefaulttaxrateamount[<?= $index + 1 ?>]" id="itemdefaulttaxrateamount_<?= $index + 1 ?>" value="<?= esc($item->tax_rate ?? '0.15') ?>" placeholder="Tax rate amount">

                </div>

                <div class="col-md-1 mb-2">
               
                    <select class="form-control warehouselocation" name="warehouselocation[<?= $index + 1 ?>]" id="warehouselocation_<?= $index + 1 ?>">
                        <option value="">Warehouse</option>
                        <?php if (!empty($locations)): ?>
                            <?php foreach ($locations as $location): ?>
                                <?php
                                    // Check if this location should be pre-selected (for existing vouchers)
                                    $selected = (isset($item->warehouse_location_id) && $item->warehouse_location_id == $location->id) ? 'selected' : '';
                                ?>
                                <option value="<?= esc($location->id) ?>" <?= $selected ?>>
                                    <?= esc($location->name) ?> - <?= esc($location->location_type) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>  

                </div>
                <div class="col-md-1 mb-2">
                <button type="button" class="btn btn-sm btn-danger remove-row" onclick="removeRow(this)">
                <span class="fas fa-trash-alt"></span>
            </button>                
                </div>
                </div>

            </span>

        <?php endforeach; ?>
        <?php else: ?>

        <?php $rowIndex = 1; ?>
    <span id="row<?= $rowIndex ?>">

        <div class="row tr_input mb-2 align-items-center" data-row-id="<?= $rowIndex ?>">
                
            <div class="col-md-2 mb-2">
                <input type="hidden" class="itemid" name="itemid[]" id="itemid_1" value="" placeholder="Item ID" readonly>
                <input type="text" class="form-control itemcode" name="itemcode[]" id="itemcode_1" placeholder="<?= lang('Purchasing.searchCode') ?>" value="" required>
            </div>

                <div class="col-md-3 mb-2">                    
                <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_1" placeholder="<?= lang('Purchasing.labelDescription') ?>" value="" required>               
                </div>
                <div class="col-md-1 mb-2">
                <?= getUomSelectOptions(null, $rowIndex) ?>
                </div>
                <div class="col-md-1 mb-2">
                    <!-- I will replace by quantityordered for itemquantity later -->
                <input type="text" class="form-control itemquantity" name="itemquantity[]" id="itemquantity_1" placeholder="<?= lang('Purchasing.labelOrderedQty') ?>" value="1" min="1">
                </div>

                <div class="col-md-1 mb-2">
                <input type="text" class="form-control receivedquantity" name="receivedquantity[]" id="receivedquantity_1" placeholder="<?= lang('Purchasing.labelReceived') ?>" value="1" min="1" required>
                </div>

                <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemunitprice" name="itemunitprice[]" id="itemunitprice_1" placeholder="<?= lang('Purchasing.labelUnitPrice') ?>" value="1.00" min="1" required>
                </div>  

                <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemlinetotal" name="itemlinetotal[]" id="itemlinetotal_1" placeholder="<?= lang('Purchasing.labelLineTotal') ?>" value="1.00" readonly>

                <input readonly type="hidden" class="form-control itemtaxrate" name="itemtaxrate[]" id="itemtaxrate_1" placeholder="Tax rate id" value="0.15">

                <input readonly type="hidden" class="form-control linetaxamount" name="linetaxamount[]" id="linetaxamount_1" placeholder="Line tax amount" value="0.00">

                <input readonly type="hidden" class="form-control itemdefaulttaxrateamount" name="itemdefaulttaxrateamount[]" id="itemdefaulttaxrateamount_1" value="0.15" placeholder="Tax rate amount">

                </div>

                <div class="col-md-1 mb-2">
               
                    <select class="form-control warehouselocation" name="warehouselocation[]" id="warehouselocation_1">
                        <option value="">Warehouse</option>
                        <?php if (!empty($locations)): ?>
                            <?php foreach ($locations as $location): ?>
                                <?php
                                    // Check if this location should be pre-selected (for existing vouchers)
                                    $selected = (isset($item->warehouse_location_id) && $item->warehouse_location_id == $location->id) ? 'selected' : '';
                                ?>
                                <option value="<?= esc($location->id) ?>" <?= $selected ?>>
                                    <?= esc($location->name) ?> - <?= esc($location->location_type) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>  

                </div> 


                <div class="col-md-1 mb-2">
                
                </div>
                </div>
        </span>   
                
    <?php endif; ?>  
    
</div>
</div>


<input type="hidden" name="next_item_index" id="next_item_index" value="<?= !empty($items) ? count($items) + 1 : 2 ?>">

<?php if ($isEditable): ?>
<!-- Add new item button -->
<div class="mt-3 text-center">
    <button type="button" class="btn btn-light rounded-pill px-4"
        hx-post="<?= $adminLink . 'add-item-row' ?>"
        hx-target="#voucher_items"
        hx-swap="beforeend"
        hx-trigger="click"
        hx-include="#next_item_index">
        <span class="fas fa-plus me-2"></span><?= lang('Purchasing.labelAddItem') ?>
    </button>
</div>  
<?php else: ?> 

<div class="mt-3 text-center">
        <button type="button" class="btn btn-secondary rounded-pill px-4" disabled>
            <span class="fas fa-plus me-2"></span><?= lang('Purchasing.labelAddItem') ?> <?= lang('Purchasing.labelLocked') ?>
        </button>
</div>    

<?php endif; ?>

<!-- Subtotal and Grand total -->

<div class="row mt-3 mb-3">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span>Total Quantity</span></div>
    <div class="col-md-2">
    <input type="text" id="total_quantity" name="total_quantity" value="0" class="form-control" placeholder="Total Quantity" readonly>
    </div>
</div>

<div class="row mt-3 mb-3">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('Purchasing.subTotal')) ?></span></div>
    <div class="col-md-2">
    <input type="text" id="sub_total_amount" name="sub_total_amount" value="<?= old('sub_total_amount', $grv->sub_total_amount ?? '0.00') ?>" class="form-control" placeholder="<?= mb_strtoupper(lang('Purchasing.subTotal')) ?>" readonly>
    </div>
</div>
<div class="row mb-3 d-none"> 
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('Purchasing.vatPercent')) ?></span></div>
    <div class="col-md-2">
    <input type="text" class="form-control"  id="tax_amount" name="tax_amount" value="<?= old('tax_amount', $grv->tax_amount ?? '0.00') ?>" placeholder="<?= mb_strtoupper(lang('Purchasing.vatPercent')) ?>"></div>
    <div class="col-md-4"></div>
    </div>

<div class="row mt-2 d-none">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('Purchasing.grandTotal')) ?></span></div>
    <div class="col-md-2">
    <input type="text" id="grand_total_amount" name="grand_total_amount" value="<?= old('grand_total_amount', $grv->grand_total_amount ?? '0.00') ?>" class="form-control" placeholder="<?= mb_strtoupper(lang('Purchasing.grandTotal')) ?>" readonly>
    </div>
</div>  

<x-button-container>

    <?php if ($isEditable): ?>
        <x-button><?= lang('Purchasing.save') ?></x-button>
    <?php else: ?>

        <button type="button" class="btn btn-secondary btn-lg px-4 rounded-pill me-2" disabled title="Editing is disabled for finalized records">
            <i class="fas fa-lock"></i> <?= lang('Inventory.save') ?> <?= lang('Purchasing.labelLocked') ?>
        </button>         

    <?php endif; ?>

    <a href="<?= $backLink ?>" 
        class="btn btn-light btn-lg text-decoration-none px-4 rounded-pill">
        <?= lang('Purchasing.cancel') ?>
        </a>

</x-button-container>
</x-admin-box>    
</form>        

<div id="modals-container"></div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<?= asset_link('admin/jqueryui/jquery-ui.min.css', 'css') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.js', 'js') ?>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<script>
// Define variables globally
let sortableInstance = null;

// Define functions globally so HTMX can access them
window.initSortable = function() {
    const container = document.getElementById('voucher_items');
    
    if (!container) {
        console.error('voucher_items container not found');
        return;
    }

    // Destroy existing instance
    if (sortableInstance) {
        sortableInstance.destroy();
        sortableInstance = null;
    }

    // Get all row spans
    const allRows = container.querySelectorAll('span[id^="row"]');
    
    if (allRows.length === 0) {
        console.log('No sortable rows found');
        return;
    }

    // Initialize Sortable on the container
    sortableInstance = new Sortable(container, {
        handle: '.cursor-move',
        animation: 200,
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',
        dragClass: 'sortable-drag',
        draggable: 'span[id^="row"]',
        onEnd: function() {
            console.log('Item reordered');
            if (typeof updateTotals === 'function') {
                updateTotals();
            }
        }
    });
    
    console.log('Sortable initialized with', allRows.length, 'rows');
};

// Remove row function
window.removeRow = function(button) {
    const row = $(button).closest('.tr_input');
    const span = row.closest('span[id^="row"]');
    if (span.length) {
        span.remove();
    } else {
        row.remove();
    }
    if (typeof updateTotals === 'function') {
        updateTotals();
    }
    
    // Reinitialize Sortable after removal
    setTimeout(function() {
        if (typeof initSortable === 'function') {
            initSortable();
        }
    }, 100);
};

// Calculate row total
window.updateRowTotal = function($row) {
    var qty = parseFloat($row.find('.receivedquantity').val()) || 0;
    var unitCost = parseFloat($row.find('.itemunitprice').val()) || 0;
    var total = qty * unitCost;
    $row.find('.itemlinetotal').val(total.toFixed(2));
    if (typeof updateTotals === 'function') {
        updateTotals();
    }
};

// Update grand totals
window.updateTotals = function() {
    var totalQty = 0;
    var grandTotal = 0;
    
    $('.tr_input').each(function() {
        var qty = parseFloat($(this).find('.receivedquantity').val()) || 0;
        var total = parseFloat($(this).find('.itemlinetotal').val()) || 0;
        totalQty += qty;
        grandTotal += total;
    });
    
    var vat = grandTotal * 0;
    var finalTotal = grandTotal + vat;
    
    $('#total_quantity_display').text(totalQty.toFixed(2));
    $('#sub_total_amount').text(grandTotal.toFixed(2));
    $('#vat_display').text(vat.toFixed(2));
    $('#final_total_display').text(finalTotal.toFixed(2));
    
    $('#total_quantity').val(totalQty.toFixed(2));
    $('#sub_total_amount').val(finalTotal.toFixed(2));
};

$(document).ready(function() {
    
    // ========== AUTOCOMPLETE FOR SUPPLIER NAME ==========
  $("#supplier_name").autocomplete({
    source: function (request, response) {
      $.ajax({
        url: "<?= $adminLink . 'searchSupplier/' ?>",
        type: "GET",
        dataType: "json",
        data: {
          term: request.term, // Send the search term
        },
        success: function (data) {
          response(
            $.map(data, function (item) {
              return {
                label: item.title, // Display name
                value: item.value, // Input value
                id: item.id, // Supplier ID
                tin: item.tin,
                phone: item.phone,
              };
            }),
          );
        },
      });
    },
    minLength: 2, // Minimum characters to start search
    select: function (event, ui) {
      $("#supplier_name").val(ui.item.value); // Set selected value
      $("#supplier_id").val(ui.item.id); // Set hidden supplier ID
      $("#supplier_tin").val(ui.item.tin);
      $("#supplier_phone").val(ui.item.phone);
    },
  }); 

    // ========== AUTOCOMPLETE FOR ITEM CODE ==========
    $(document).on("focus", ".itemcode", function() {
        var $input = $(this);
        var $row = $input.closest('.tr_input');
        
        $input.autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= $adminLink . 'searchItems/' ?>",
                    type: "GET",
                    dataType: "json",
                    data: { term: request.term, request: 1 },
                    success: function(data) { response(data); }
                });
            },
            select: function(event, ui) {
                $input.val(ui.item.code);
                
                $.ajax({
                    url: "<?= $adminLink . 'getItemDetails/' ?>",
                    type: "GET",
                    data: { searchTerm: ui.item.code, request: 2 },
                    dataType: "json",
                    success: function(response) {
                        if (response.length > 0) {
                            $row.find('.itemid').val(response[0].itemid);
                            $row.find('.itemdescription').val(response[0].itemdescription);
                            $row.find('.itemunitofmeasure').val(response[0].itemunitofmeasure);
                            $row.find('.itemunitprice').val(response[0].weightedaveragecost || 0.00);
                            updateRowTotal($row);
                        }
                    }
                });
                return false;
            }
        }).autocomplete("search", $input.val());
    });
    
    // ========== EVENT HANDLERS ==========
    $(document).on('keyup change', '.receivedquantity, .itemunitprice', function() {
        updateRowTotal($(this).closest('.tr_input'));
    });
    
    // Initialize totals and sortable
    updateTotals();
    
    setTimeout(function() {
        initSortable();
    }, 100);
});

// ========== FLATPICKER DATE ==========
<?php

$today = date('Y-m-d', strtotime("today"));
$startDate = date('Y-m-d', strtotime("-5 years"));
$endDate = date('Y-m-d', strtotime("today"));
$endDateForDueDate = date('Y-m-d', strtotime("+180 days"));

?>

flatpickr("#receipt_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $startDate ?>",
    maxDate: "<?= $endDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

flatpickr("#delivery_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $startDate ?>",
    maxDate: "<?= $endDateForDueDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

// ========== HTMX EVENT HANDLERS ==========
document.addEventListener("htmx:beforeRequest", function(event) {
    if (event.target.tagName === "FORM") {
        event.target.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
    }
});

document.addEventListener("htmx:afterRequest", function(event) {
    if (event.target.tagName === "FORM") {
        event.target.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        
        if (typeof updateTotals === 'function') {
            updateTotals();
        }
        
        // Reinitialize Sortable after HTMX updates (important for new rows)
        setTimeout(function() {
            if (typeof initSortable === 'function') {
                initSortable();
            }
        }, 100);
    }
});

document.addEventListener("htmx:responseError", function(event) {
    if (event.target.tagName === "FORM") {
        event.target.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
    }
    alert("Error: " + (event.detail.xhr.statusText || "Something went wrong"));
});

</script>

<?php $this->endSection() ?>