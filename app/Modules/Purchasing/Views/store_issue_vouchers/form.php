<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php
//Set the isEditable flag based on whether the $voucher variable is set and the status is 'draft'
$isEditable = !isset($voucher) || (isset($voucher) && $voucher->status === 'draft');
?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>"
class="back">&larr;
<?= lang('Purchasing.storeIssueVouchersTitle') ?></a>

<h2>
<?= isset($voucher->id) ? lang('Purchasing.editStoreIssueVoucherPage') : lang('Purchasing.newStoreIssueVoucherPage') ?>
</h2>
</div>

<?php if (isset($voucher->id)) : ?>
<div class="col-auto">
<?php if (! is_null($voucher->id)) : ?>
<a href="<?= url_to('store-issue-voucher-show', $voucher->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 me-1 rounded-pill"><?= lang('Purchasing.show') ?></a>
<?php endif ?>
</div>

<?php else: ?>

<div class="col-auto">
<?php if (isset($voucher->id)): ?>
<?= renderStepper($voucher->status, 'store_issues') ?>

<a href="<?= url_to('store-issue-voucher-show', $voucher->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('Purchasing.show') ?></a>

<?php else: ?>
<?= renderStepper('draft', 'store_issues') ?>  
<?php endif ?>
</div>

<?php endif; ?>
</div>
</x-page-head>

<div id="hx_response"></div>
<form id="myForm" method="POST" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" class="needs-validation">

<?= csrf_field() ?>

<?php if (isset($voucher->id)) : ?>
    <input type="hidden" name="id" id="id" value="<?= $voucher->id ?>">
<?php endif; ?>

<?php if (isset($voucher->hash_id)) : ?>
    <input type="hidden" name="hash_id" id="hash_id" value="<?= $voucher->hash_id ?>">
<?php endif; ?>

<?php if (isset($voucher->issued_by)) : ?>
    <input type="hidden" name="issued_by" id="issued_by" value="<?= $voucher->issued_by ?>">
<?php endif; ?>


<?php 
    // Determine if this is a NEW record or an EXISTING one
    $isNew = !isset($voucher) || empty($voucher->id);
    
    // The form is editable if it's NEW OR if the status is DRAFT
    $isEditable = $isNew || (in_array($voucher->status, ['draft','pending']));
?>


<?php if (!$isEditable): ?>
    <div class="alert alert-warning border-left-warning shadow-sm" role="alert">
        <div class="d-flex align-items-start">
            <!-- Large icon for immediate visual impact -->
            <i class="fas fa-lock mr-3 mt-1 fa-2x text-warning me-3"></i>
            <div>
                <h4 class="alert-heading font-weight-bold">Restricted Access: Record Finalized</h4>
                <p class="mb-2">
                    This <strong>Store Issue Voucher</strong> has been processed and is currently in 
                    <strong><?= strtoupper($voucher->status) ?></strong> status.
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

    <!-- ========== SECTION 1: BASIC INFORMATION ========== --> 
    <div class="row">
        <div class="col-md-6">
                <div class="mb-3 row">
                <label for="transaction_type" class="col-md-4 form-label required"><?= lang('Purchasing.labelIssueType') ?></label>
                <div class="col-md-8">
                <select class="form-control" id="transaction_type" name="transaction_type" required>
                    <option value="internal" <?= isset($voucher->transaction_type) && $voucher->transaction_type === 'internal' ? 'selected' : '' ?>>
                        Internal (Production/Work Order)
                    </option>
                    <option value="external" <?= isset($voucher->transaction_type) && $voucher->transaction_type === 'external' ? 'selected' : '' ?>>
                        External (Customer Sales)
                    </option>
                    <option style="display: none;" value="sample" <?= isset($voucher->transaction_type) && $voucher->transaction_type === 'sample' ? 'selected' : '' ?>>
                        Sample/Demo
                    </option>
                    <option style="display: none;" value="damaged" <?= isset($voucher->transaction_type) && $voucher->transaction_type === 'damaged' ? 'selected' : '' ?>>
                        Damaged/Return to Vendor
                    </option>
                </select>                    
                </div>

            </div>

        <div class="col-md-12" id="department_section">
            <div class="mb-3 row">
                <label for="department_id" class="col-md-4 form-label required"><?= lang('Purchasing.labelIssuedTo') ?> (Department)</label>
                <div class="col-md-8">
                <select class="form-control" id="department_id" name="department_id">
                    <option value=""><?= lang('Purchasing.labelSelectDepartment') ?></option>
                    <?php foreach ($departments as $dept): ?>
                    <option value="<?= $dept->id ?>" <?= isset($voucher->department_id) && $voucher->department_id == $dept->id ? 'selected' : '' ?>>
                        <?= $dept->title ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            </div>
        </div>

        <div class="col-md-12" id="customer_section" style="display: none;">
        <div class="mb-3 row">
            <label for="customer_name" class="col-md-4 form-label required"><?= lang('Purchasing.labelCustomerName') ?></label>
            <div class="col-md-8">           
            <input type="text" class="form-control" id="customer_name" name="customer_name" value="<?= !is_null($voucher->customer_name) ? mb_strtoupper($voucher->customer_name) : '' ?>" required autocomplete="off" placeholder="<?= lang('Purchasing.placeholderSearchCompany') ?>">     
            <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="<?= old('customer_id', $voucher->customer_id ?? '') ?>" readonly>     
            </div>
        </div>
        <div class="mb-2 row">
            <label for="customer_tin" class="col-md-4 form-label"><?= lang('Purchasing.labelTin') ?></label>
            <div class="col-md-8">
            <input type="text" class="form-control" id="customer_tin" name="customer_tin" value="<?= !is_null($voucher->customer_tin) ? $voucher->customer_tin : '' ?>" readonly>
            </div>
        </div>
        
        <div class="mb-3 row">
            <label for="customer_phone" class="col-md-4 form-label"><?= lang('Purchasing.labelMobilePhone') ?></label>
            <div class="col-md-8">
            <input type="text" class="form-control" id="customer_phone" name="customer_phone" value="<?= !is_null($voucher->customer_mobile_phone) ? $voucher->customer_mobile_phone : '' ?>" readonly>
            </div>
        </div>
        </div>

        <div class="col-md-12 d-none">
            <div class="mb-3">
                <label for="issue_reason" class="form-label"><?= lang('Purchasing.labelIssueReason') ?></label>
                <select class="form-control" id="issue_reason" name="issue_reason">
                    <option value="production" <?= isset($voucher->issue_reason) && $voucher->issue_reason === 'production' ? 'selected' : '' ?>>Production</option>
                    <option value="repair" <?= isset($voucher->issue_reason) && $voucher->issue_reason === 'repair' ? 'selected' : '' ?>>Repair/Maintenance</option>
                    <option value="sales" <?= isset($voucher->issue_reason) && $voucher->issue_reason === 'sales' ? 'selected' : '' ?>>Sales Order</option>
                    <option value="sample" <?= isset($voucher->issue_reason) && $voucher->issue_reason === 'sample' ? 'selected' : '' ?>>Sample/Demo</option>
                    <option value="internal_transfer" <?= isset($voucher->issue_reason) && $voucher->issue_reason === 'internal_transfer' ? 'selected' : '' ?>>Internal Transfer</option>
                    <option value="damaged" <?= isset($voucher->issue_reason) && $voucher->issue_reason === 'damaged' ? 'selected' : '' ?>>Damaged/Scrap</option>
                </select>
            </div>
        </div>
        </div>

        <div class="col-md-3">

        <div class="form-floating mb-3">
        <input type="text" class="form-control" id="issue_date" name="issue_date" placeholder="<?= lang('Purchasing.labelIssueDate') ?>" value="<?= old('issue_date', $voucher->issue_date ?? date('Y-m-d')) ?>" required>
        <label class="required" for="receipt_date"><?= lang('Purchasing.labelIssueDate') ?></label>
        </div>

        <div class="form-floating mb-3">
            <?php if (isset($voucher->id)) : ?>
             <input type="text" class="form-control" id="issued_by_name" name="issued_by_name" 
                    placeholder="<?= lang('Purchasing.labelIssuedBy') ?>" 
                    value="<?= $voucher->issuer_first_name ?> <?= $voucher->issuer_last_name ?>" 
                    readonly>
                <?php elseif ($currentUser): ?>
             <input type="text" class="form-control" id="issued_by_name" name="issued_by_name" 
                    placeholder="<?= lang('Purchasing.labelIssuedBy') ?>" 
                    value="<?= $currentUser->first_name ?> <?= $currentUser->last_name ?>" 
                    readonly>                
                <?php endif; ?>                    
            <label for="issued_by_name"><?= lang('Purchasing.labelIssuedBy') ?></label>
        </div>
        </div>

        <div class="col-md-3">

            <div class="form-floating mb-3">
            <input type="text" class="form-control" id="reference_number" name="reference_number" 
                    placeholder="<?= lang('Purchasing.labelSIVNumber') ?>" 
                    value="<?= old('reference_number', $voucher->reference_number ?? $requisitionNumber) ?>" 
                    readonly>
            <label for="reference_number"><?= lang('Purchasing.labelSIVNumber') ?></label>
            </div>

            <div class="form-floating mb-3">
            <input type="text" class="form-control" id="sales_invoice_number" name="sales_invoice_number" 
                    placeholder="<?= lang('Purchasing.labelSalesInvoiceNumber') ?>" 
                    value="<?= old('sales_invoice_number', $voucher->sales_invoice_number ?? '') ?>">
            <label for="reference_number"><?= lang('Purchasing.labelSalesInvoiceNumber') ?></label>
            </div>



    <!-- Status (Hidden for new, shown for edit) -->
    <?php if (!is_null($voucher)): ?>
    <div class="form-floating mb-3">
        <select class="form-select" id="status" name="status" disabled>
            <option value="draft" <?= ($voucher->status ?? 'draft') === 'draft' ? 'selected' : '' ?>>
                <?= lang('Purchasing.statusDraft') ?>
            </option>
            <option value="pending" <?= ($voucher->status ?? '') === 'pending' ? 'selected' : '' ?>>
                <?= lang('Purchasing.statusPending') ?>
            </option>
            <option value="approved" <?= ($voucher->status ?? '') === 'approved' ? 'selected' : '' ?>>
                <?= lang('Purchasing.statusApproved') ?>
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

 <!-- ========== SECTION 3: WORK ORDER & PROJECT (FOR INTERNAL) ========== -->
    <div class="row mb-3" id="internal_fields">

    <div class="col-md-3">
    <div class="form-group d-none">
        <label for="po_selector" class="form-label"><?= lang('Purchasing.labelSelectStoreRequisition') ?></label>
        <select id="po_selector" name="purchase_order_id" class="form-control" 
            hx-post="<?= $adminLink . 'get-po-items' ?>"
            hx-target="#po-items-container"
            hx-swap="innerHTML"
            hx-trigger="change">
            <option value="">-- Select a SR --</option>
         
            
        </select>

    </div>
    </div>

        <div class="col-md-3" style="display: none;">
            <div class="mb-0">
                <label for="work_order_id" class="form-label"><?= lang('Purchasing.workOrderId') ?></label>
                <input type="number" name="work_order_id" id="work_order_id" class="form-control" 
                    value="<?= esc($voucher->work_order_id ?? '') ?>" 
                    placeholder="WO-XXXX">
                <small class="form-text text-muted">Work Order or Production Order ID</small>
            </div>
        </div>

        <div class="col-md-3" style="display: none;">
            <div class="mb-0">
                <label for="project_id" class="form-label"><?= lang('Purchasing.labelProject') ?></label>
                <select class="form-control" id="project_id" name="project_id">
                    <option value=""><?= lang('Purchasing.labelSelectProject') ?></option>
                    <?php foreach ($projects ?? [] as $project): ?>
                    <option value="<?= $project->id ?>" <?= isset($voucher->project_id) && $voucher->project_id == $project->id ? 'selected' : '' ?>>
                        <?= esc($project->name) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="col-md-3" style="display: none;">
            <div class="mb-0">
                <label for="cost_center_id" class="form-label"><?= lang('Purchasing.labelCostCenter') ?></label>
                <select class="form-control" id="cost_center_id" name="cost_center_id">
                    <option value=""><?= lang('Purchasing.labelSelectCostCenter') ?></option>
                    <?php foreach ($costCenters ?? [] as $cc): ?>
                    <option value="<?= $cc->id ?>" <?= isset($voucher->cost_center_id) && $voucher->cost_center_id == $cc->id ? 'selected' : '' ?>>
                        <?= esc($cc->name) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <!-- ========== SECTION 4: SHIPPING DETAILS (FOR EXTERNAL) ========== -->
    <div id="shipping_fields" style="display: none;">

        <div class="row mb-3 d-none">
            <div class="col-md-3">
                <div class="mb-0">
                    <label for="sales_invoice_id" class="form-label">Sales invoice #</label>
                    <input type="text" class="form-control" id="sales_invoice_id" name="sales_invoice_id" 
                        value="<?= esc($voucher->sales_invoice_id ?? '') ?>">
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-0">
                    <label for="delivery_note_number" class="form-label">Delivery note #</label>
                    <input type="text" class="form-control" id="delivery_note_number" name="delivery_note_number" 
                        value="<?= esc($voucher->delivery_note_number ?? '') ?>">
                </div>
            </div>
        </div>        
        <div class="row">
            <div class="col-md-12">
                <h6 class="border-bottom pb-2 mb-2">Shipping & Delivery Information</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-0">
                    <label for="shipping_address" class="form-label">Shipping address</label>
                    <textarea class="form-control" id="shipping_address" name="shipping_address" 
                        rows="2"><?= esc($voucher->shipping_address ?? '') ?></textarea>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-0">
                    <label for="shipping_method" class="form-label">Shipping method</label>
                    <select class="form-control" id="shipping_method" name="shipping_method">
                        <option value="">Select Method</option>
                        <option value="pickup" <?= isset($voucher->shipping_method) && $voucher->shipping_method === 'pickup' ? 'selected' : '' ?>>Customer Pickup</option>
                        <option value="delivery" <?= isset($voucher->shipping_method) && $voucher->shipping_method === 'delivery' ? 'selected' : '' ?>>Company Delivery</option>
                        <option value="courier" <?= isset($voucher->shipping_method) && $voucher->shipping_method === 'courier' ? 'selected' : '' ?>>Third-party Courier</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-0">
                    <label for="tracking_number" class="form-label">Tracking number</label>
                    <input type="text" class="form-control" id="tracking_number" name="tracking_number" 
                        value="<?= esc($voucher->tracking_number ?? '') ?>">
                </div>
            </div>
        </div>

    </div>

    <!-- ========== SECTION 5: NOTES ========== -->
    <div class="row">
        <div class="col-md-12">
            <div class="mb-3">
                <label for="notes" class="form-label"><?= lang('Purchasing.labelNotes') ?></label>
                <textarea class="form-control" id="notes" name="notes" rows="2"><?= esc($voucher->notes ?? '') ?></textarea>
            </div>
        </div>
    </div>    


<!-- ========== SECTION 6: ITEMS TABLE ========== -->
<x-admin-box>
    <!-- Header Row - Updated to match flexbox layout -->
    <div class="d-flex flex-wrap align-items-center gap-2 pb-2 mb-2 border-bottom">
        <div style="min-width: 40px; flex: 0 0 40px;">
            <label class="form-label fw-bold text-uppercase mb-0"></label>
        </div>
        <div style="min-width: 150px; flex: 2;">
            <label class="form-label fw-bold text-uppercase mb-0"><?= lang('Purchasing.labelCode') ?></label>
        </div>        
        <div style="min-width: 150px; flex: 2;">
            <label class="form-label fw-bold text-uppercase mb-0"><?= lang('Purchasing.labelDescription') ?></label>
        </div>
        <div style="min-width: 80px; flex: 1;">
            <label class="form-label text-uppercase mb-0"><?= lang('Purchasing.labelPlateNumber') ?></label>
        </div>
        <div style="min-width: 80px; flex: 1;">
            <label class="form-label fw-bold text-uppercase mb-0"><?= lang('Purchasing.labelUnitOfMeasurementShort2') ?></label>
        </div>           
        <div style="min-width: 80px; flex: 1;">
            <label class="form-label fw-bold text-uppercase mb-0"><?= lang('Purchasing.labelQuantity') ?></label>
        </div>
        <div style="min-width: 100px; flex: 1;">
            <label class="form-label fw-bold text-uppercase mb-0">Unit Cost</label>
        </div>
        <div style="min-width: 100px; flex: 1;">
            <label class="form-label fw-bold text-uppercase mb-0"><?= lang('Purchasing.labelLineTotal') ?></label>
        </div>
        <div style="min-width: 80px; flex: 1;">
            <label class="form-label fw-bold text-uppercase mb-0"><?= lang('Purchasing.labelWarehouse') ?></label>
        </div>
        <div style="min-width: 40px; flex: 0 0 40px;">
            <label class="form-label fw-bold text-uppercase mb-0"></label>
        </div>
    </div>

    <div id="voucher_items">

        <?php if (!empty($items)): ?>
            <?php $nextIndex = count($items) + 1; ?>
            <input type="hidden" name="next_item_index" id="next_item_index" value="<?= $nextIndex ?>">

            <?php foreach ($items as $index => $item): ?>
                <span id="row<?= $index + 1 ?>">
                <div class="d-flex flex-wrap align-items-center gap-2 tr_input mb-2" data-row-id="<?= $index + 1 ?>">
                    
                    <!-- Drag handle -->
                    <div style="min-width: 40px; flex: 0 0 40px;">
                        <span class="cursor-move text-muted d-inline-block text-center" style="cursor: grab;">
                            <span class="fas fa-grip-vertical fa-lg"></span>
                        </span>
                    </div>
                    
                    <!-- Code -->
                    <div style="min-width: 150px; flex: 2;">
                        <input type="hidden" class="itemid" name="itemid[<?= $index + 1 ?>]" id="itemid_<?= $index + 1 ?>" value="<?= esc($item->item_id ?? '') ?>" placeholder="Item ID" readonly>
                        <input type="text" class="form-control form-control--sm itemcode" name="itemcode[<?= $index + 1 ?>]" id="itemcode_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.searchCode') ?>" 
                            value="<?= esc($item->item_code ?? '') ?>" required>
                    </div>
                    
                    <!-- Description -->
                    <div style="min-width: 150px; flex: 2;">                    
                        <input type="text" class="form-control form-control--sm itemdescription" name="itemdescription[<?= $index + 1 ?>]" id="itemdescription_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialDescription') ?>" 
                            value="<?= esc($item->item_description ?? '') ?>" required>               
                    </div>

                    <!-- Plate Number -->
                    <div style="min-width: 80px; flex: 1;">
                        <select class="form-control form-control--sm vehicleid vehicle-select" name="vehicleid[<?= $index + 1 ?>]" id="vehicleid_<?= $index + 1 ?>">
                            <option value="">Select...</option>
                            <?php foreach ($vehicles as $vehicle) : ?>
                                <option value="<?= $vehicle->id ?>" <?php if (isset($item) && $item->vehicle_id == $vehicle->id) : ?>
                                    selected <?php endif ?>>
                                    <?= $vehicle->plate_number ?>
                                </option>
                            <?php endforeach; ?>
                        </select>                
                    </div>

                    <!-- UOM -->
                    <div style="min-width: 80px; flex: 1;">                                        
                        <?= getUomSelectOptions($item->unit_of_measure, $index + 1, [], true) ?>
                    </div>
                    
                    <!-- Quantity -->
                    <div style="min-width: 80px; flex: 1;">
                        <input type="number" step="0.01" class="form-control form-control--sm itemquantity" name="itemquantity[<?= $index + 1 ?>]" id="itemquantity_<?= $index + 1 ?>" 
                            placeholder="Qty" value="<?= esc($item->quantity_issued ?? '1') ?>" min="0.01" required>
                    </div>
                    
                    <!-- Unit Cost -->
                    <div style="min-width: 100px; flex: 1;">
                        <input type="number" step="0.01" class="form-control form-control--sm unitcost" name="unitcost[<?= $index + 1 ?>]" id="unitcost_<?= $index + 1 ?>" placeholder="Unit Cost" value="<?= esc($item->unit_cost ?? '0') ?>" min="0">
                    </div>
                    
                    <!-- Total -->
                    <div style="min-width: 100px; flex: 1;">
                        <input type="number" step="0.01" class="form-control form-control--sm totalcost" name="totalcost[<?= $index + 1 ?>]" id="totalcost_<?= $index + 1 ?>" placeholder="Total" value="<?= esc($item->total_cost ?? '0') ?>" readonly>
                    </div>
                    
                    <!-- Warehouse -->
                    <div style="min-width: 80px; flex: 1;">                    
                        <select class="form-control form-control--sm warehouselocation" name="warehouselocation[<?= $index + 1 ?>]" id="warehouselocation_[<?= $index + 1 ?>]" required>
                            <option value="">Warehouse</option>
                            <?php foreach ($locations as $location): ?>
                                <option value="<?= $location->id ?>" 
                                    <?= (isset($item->warehouse_location_id) && $item->warehouse_location_id == $location->id) ? 'selected' : '' ?>>
                                    <?= esc($location->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>                    
                    </div>
                    
                    <!-- Delete button -->
                    <?php if ($isEditable): ?>
                    <div style="min-width: 30px; flex: 0 0 40px;">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-row" onclick="this.closest('.tr_input').remove(); updateTotals();">
                            <span class="fas fa-trash-alt"></span>
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
                </span>
            <?php endforeach; ?>

        <?php else: ?>
            <?php $rowIndex = 1; ?>
            <span id="row<?= $rowIndex ?>">
            <div class="d-flex flex-wrap align-items-center gap-2 tr_input mb-2" data-row-id="<?= $rowIndex ?>">
                
                <!-- Drag handle -->
                <div style="min-width: 40px; flex: 0 0 40px;">
                    <span class="cursor-move text-muted d-inline-block text-center" style="cursor: grab;">
                        <span class="fas fa-grip-vertical fa-lg"></span>
                    </span>
                </div>
                
                <!-- Code -->
                <div style="min-width: 150px; flex: 2;">
                    <input type="hidden" class="itemid" name="itemid[]">
                    <input type="text" class="form-control form-control--sm itemcode" name="itemcode[]" 
                        placeholder="<?= lang('Purchasing.searchCode') ?>" required>
                </div>
                
                <!-- Description -->
                <div style="min-width: 150px; flex: 2;">                   
                    <input type="text" class="form-control form-control--sm itemdescription" name="itemdescription[]" 
                        placeholder="<?= lang('Purchasing.labelMaterialDescription') ?>" required>
                </div>

                <!-- Plate Number -->
                <div style="min-width: 80px; flex: 1;">
                    <select class="form-control form-control--sm vehicleid vehicle-select" name="vehicleid[]" style="width: 100%;">
                        <option value="">Select...</option>
                        <?php foreach ($vehicles as $vehicle): ?>
                        <option value="<?= $vehicle->id ?>">
                             <?= $vehicle->plate_number ?>
                        </option>
                    <?php endforeach; ?>
                    </select>                
                </div>
                
                <!-- UOM -->
                <div style="min-width: 80px; flex: 1;">               
                    <?= getUomSelectOptions(null, $rowIndex) ?>
                </div>
                
                <!-- Quantity -->
                <div style="min-width: 80px; flex: 1;">
                    <input type="number" step="0.01" class="form-control form-control--sm itemquantity" name="itemquantity[]" 
                        placeholder="Qty" value="1" min="0.01" required>
                </div>
                
                <!-- Unit Cost -->
                <div style="min-width: 100px; flex: 1;">
                    <input type="number" step="0.01" class="form-control form-control--sm unitcost" 
                        name="unitcost[]" placeholder="Unit Cost (ETB)" value="0" min="0">
                </div>
                
                <!-- Total -->
                <div style="min-width: 100px; flex: 1;">
                    <input type="number" step="0.01" class="form-control form-control--sm totalcost" 
                        name="totalcost[]" placeholder="Total (ETB)" value="0" readonly>
                </div>
                
                <!-- Warehouse -->
                <div style="min-width: 80px; flex: 1;">
                    <select class="form-control form-control--sm warehouselocation" name="warehouselocation[]" required>
                        <option value=""><?= lang('Purchasing.labelWarehouse') ?></option>
                        <?php foreach ($locations as $location): ?>
                            <option value="<?= esc($location->id) ?>"><?= esc($location->name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Delete button -->
                <?php if ($isEditable): ?>
                <div style="min-width: 40px; flex: 0 0 40px;">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-row d-none" onclick="removeRow(this)"><span class="fas fa-trash-alt"></span></button>               
                </div>
                <?php else: ?>
                <div style="min-width: 40px; flex: 0 0 40px;"></div>
                <?php endif; ?>
            </div>
            </span>
            <input type="hidden" name="next_item_index" id="next_item_index" value="2">
        <?php endif; ?>
    </div>

    <?php if ($isEditable): ?>
    <div class="mt-4 text-center">
        <button type="button" class="btn btn-light rounded-pill px-4"
            hx-post="<?= $adminLink . 'add-item-row' ?>"
            hx-target="#voucher_items"
            hx-swap="beforeend"
            hx-include="#next_item_index">
            <span class="fas fa-plus me-2"></span><?= lang('Purchasing.labelAddItem') ?>
        </button>
    </div>
    <?php else: ?> 
    <div class="mt-4 text-center">
        <button type="button" class="btn btn-secondary rounded-pill px-4" disabled>
            <span class="fas fa-plus me-2"></span><?= lang('Purchasing.labelAddItem') ?> <?= lang('Purchasing.labelLocked') ?>
        </button>
    </div>    
    <?php endif; ?>
    
    <!-- ========== SECTION 7: SUMMARY TOTALS ========== -->
    <div class="row mt-4 pt-2 border-top">
        <div class="col-md-8"></div>
        <div class="col-md-4">
            <table class="table table-sm">
                <tr>
                    <th>Total Quantity:</th>
                    <td id="total_quantity_display">0</td>
                </tr>
                <tr>
                    <th>Subtotal (ETB):</th>
                    <td id="grand_total_display">0.00</td>
                </tr>
                <tr class="d-none">
                    <th>VAT (15%):</th>
                    <td id="vat_display">0.00</td>
                </tr>
                <tr class="fw-bold">
                    <th>Total (ETB):</th>
                    <td id="final_total_display">0.00</td>
                </tr>
            </table>
        </div>
    </div>
    <input type="hidden" name="grand_total" id="grand_total" value="0">
    <input type="hidden" name="total_quantity" id="total_quantity" value="0">

</x-admin-box>


<!-- Stick box -->
<x-admin-stick-box>
           <?php if ($isEditable): ?>
            <x-button><?= lang('Purchasing.save') ?></x-button>
            <a href="<?= $backLink ?>" class="btn btn-outline-secondary btn-lg text-decoration-none rounded-pill px-4"><?= lang('Purchasing.cancel') ?></a>
        <?php else: ?>
        <button type="button" class="btn btn-secondary btn-lg px-4 rounded-pill me-2" disabled title="Editing is disabled for finalized records">
            <i class="fas fa-lock"></i> <?= lang('Inventory.save') ?> <?= lang('Purchasing.labelLocked') ?>
        </button>
            <a href="<?= $backLink ?>" class="btn btn-outline-secondary btn-lg text-decoration-none rounded-pill px-4"><?= lang('Purchasing.cancel') ?></a>
        <?php endif; ?>  
</x-admin-stick-box>


</form>

<?= $this->endSection() ?>


<?php $this->section('scripts') ?>

<?= asset_link('admin/jqueryui/jquery-ui.min.css', 'css') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.js', 'js') ?>

<!-- IMPORTANT: Add SortableJS library -->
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
    var qty = parseFloat($row.find('.itemquantity').val()) || 0;
    var unitCost = parseFloat($row.find('.unitcost').val()) || 0;
    var total = qty * unitCost;
    $row.find('.totalcost').val(total.toFixed(2));
    if (typeof updateTotals === 'function') {
        updateTotals();
    }
};

// Update grand totals
window.updateTotals = function() {
    var totalQty = 0;
    var grandTotal = 0;
    
    $('.tr_input').each(function() {
        var qty = parseFloat($(this).find('.itemquantity').val()) || 0;
        var total = parseFloat($(this).find('.totalcost').val()) || 0;
        totalQty += qty;
        grandTotal += total;
    });
    
    var vat = grandTotal * 0;
    var finalTotal = grandTotal + vat;
    
    $('#total_quantity_display').text(totalQty.toFixed(2));
    $('#grand_total_display').text(grandTotal.toFixed(2));
    $('#vat_display').text(vat.toFixed(2));
    $('#final_total_display').text(finalTotal.toFixed(2));
    
    $('#total_quantity').val(totalQty.toFixed(2));
    $('#grand_total').val(finalTotal.toFixed(2));
};

$(document).ready(function() {
    
    // ========== TOGGLE INTERNAL/EXTERNAL FIELDS ==========
    function toggleIssueFields() {
        var issueType = $('#transaction_type').val();
        
        if (issueType === 'external' || issueType === 'sample') {
            $('#customer_section').show();
            $('#shipping_fields').show();
            $('#department_section').hide();
            $('#internal_fields').hide();
            $('#department_id').prop('required', false);
            $('#customer_id').prop('required', true);
            $('#customer_name').prop('required', true);
        } else {
            $('#customer_section').hide();
            $('#shipping_fields').hide();
            $('#department_section').show();
            $('#internal_fields').show();
            $('#department_id').prop('required', true);
            $('#customer_id').prop('required', false);
            $('#customer_name').prop('required', false);
        }
    }
    
    $('#transaction_type').change(toggleIssueFields);
    toggleIssueFields();

    // ========== AUTOCOMPLETE FOR CUSTOMER NAME ==========
    $("#customer_name").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "<?= $adminLink . 'searchCustomer/' ?>",
                type: "GET",
                dataType: "json",
                data: { term: request.term },
                success: function(data) {
                    response($.map(data, function(item) {
                        return {
                            label: item.title,
                            value: item.value,
                            id: item.id,
                            tin: item.tin,
                            phone: item.phone,
                        };
                    }));
                },
            });
        },
        minLength: 2,
        select: function(event, ui) {
            $("#customer_name").val(ui.item.value);
            $("#customer_id").val(ui.item.id);
            $("#customer_tin").val(ui.item.tin);
            $("#customer_phone").val(ui.item.phone);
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
                            $row.find('.unitcost').val(response[0].weightedaveragecost || 0.00);
                            updateRowTotal($row);
                        }
                    }
                });
                return false;
            }
        }).autocomplete("search", $input.val());
    });
    
    // ========== EVENT HANDLERS ==========
    $(document).on('keyup change', '.itemquantity, .unitcost', function() {
        updateRowTotal($(this).closest('.tr_input'));
    });
    
    // Initialize totals and sortable
    updateTotals();
    
    setTimeout(function() {
        initSortable();
    }, 100);
});

// ========== FLATPICKER DATE ==========
flatpickr("#issue_date", {
    enableTime: false,
    dateFormat: "Y-m-d",
    minDate: "<?= date('Y-m-d', strtotime("-5 years")) ?>",
    maxDate: "<?= date('Y-m-d') ?>",
    disableMobile: "true",
    locale: { firstDayOfWeek: 1 }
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

<script>

function initTomSelect(el) {
    if (!el || el.tagName !== 'SELECT') return;
    if (el.tomselect) return;

    try {
        const ts = new TomSelect(el, {
            allowEmptyOption: true,
            create: false,
            placeholder: "Select a vehicle...",
            hideSelected: false,
            maxOptions: null,
            // Optional: Keep this if you want to log when user opens it manually
            onDropdownOpen: function(dropdown) {
                console.log('Dropdown opened, items count:', dropdown.children.length);
            }
        });
        
        // REMOVE or COMMENT OUT this entire block:
        // setTimeout(() => {
        //     console.log('Trying to open dropdown...');
        //     ts.open();
        // }, 1000);
        
    } catch (e) {
        console.warn("TomSelect failed:", e);
    }
}

// HTMX Listener
document.body.addEventListener('htmx:afterProcessNode', function(evt) {
    const newSelects = evt.detail.elt.querySelectorAll('.vehicle-select');
    newSelects.forEach(el => {
        requestAnimationFrame(() => initTomSelect(el));
    });
});

// Initialize existing selects on page load (add this if not already present)
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.vehicle-select').forEach(initTomSelect);
});

</script>

<style>
/* CSS for drag and drop functionality */
.sortable-ghost {
    opacity: 0.4;
    background: #f8f9fa;
}

.sortable-chosen {
    background: #e3f2fd;
}

.sortable-drag {
    opacity: 0.8;
}

.cursor-move {
    cursor: grab;
    user-select: none;
    display: inline-block;
    padding: 8px 0;
}

.cursor-move:active {
    cursor: grabbing;
}

/* Ensure smooth transitions */
.tr_input {
    transition: all 0.2s ease;
}

/* Make span elements display as block for SortableJS */
#voucher_items > span[id^="row"] {
    display: block;
    margin-bottom: 10px;
}

/* Center the drag handle vertically */
.tr_input .col-md-1:first-child {
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Style the drag handle icon */
.cursor-move .fas {
    color: #6c757d;
    font-size: 1.2rem;
}

.cursor-move:hover .fas {
    color: #0d6efd;
}

</style>

<?php $this->endSection() ?>