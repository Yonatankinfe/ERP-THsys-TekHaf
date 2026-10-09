<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>

<div id="modal" class="modal fade" style="display:block;">
<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content">

<div id="indicator" class="htmx-indicator text-center">
<span class="badge badge-warning"><?= lang('FinancialDocuments.processing') ?></span>
</div>

<div class="modal-header border-0">

<h5 class="modal-title"><?= lang('RawMaterials.labelApprovalForm') ?> - <?= lang('RawMaterials.labelRMRVNumber') ?>: <?= $voucher->reference_number ?></h5>

<button type='button' class='position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill' data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
</div>

<div class="modal-body">

<div id="hx_response"></div>
<form id="issueingVoucherForm" 
name="issueingVoucherForm" 
method="post" 
autocomplete="off" 
hx-post="<?= $adminLink . 'executeApproval' ?>" 
hx-target="#hx_response" 
hx-swap="innerHTML"
enctype="multipart/form-data"
hx-encoding="multipart/form-data">

<div class="row justify-content-center">

<div class="col-lg-12">

<?= csrf_field() ?>

<?php if (! is_null($voucher->id)) : ?>
<input type="hidden" id="id" name="id" value="<?= $voucher->id ?>">
<?php endif; ?>

<?php if (! is_null($voucher->id)) : ?>
<input type="hidden" id="hash_id" name="hash_id" value="<?= $voucher->hash_id ?>">
<?php endif; ?>            

            
<!-- Voucher Details Section -->
<x-admin-box>                        

<h5 class="d-flex justify-content-between align-items-center mb-3"> <?= lang('RawMaterials.voucherDetails') ?>  <span class="status-badge status-draft"> <?= standardize_name(esc($voucher->status)) ?></span> </h5>

<div class="row">
<div class="col-md-6">

<div class="mb-2 row">
<label for="client_name" class="col-md-4 form-label"><?= lang('RawMaterials.labelSupplierName') ?></label>
<div class="col-md-8">

<input type="text" class="form-control" id="supplier_name" name="supplier_name" value="<?= !is_null($voucher->supplier_id) ? mb_strtoupper($supplier->name) : '' ?>" autocomplete="off" readonly>     
<input type="hidden" id="client_id" name="client_id" value="<?= old('client_id', $voucher->client_id ?? '') ?>">         
</div>
</div>

<div class="mb-2 row">
<label for="supplier_phone" class="col-md-4 form-label"><?= lang('RawMaterials.labelTin') ?></label>
<div class="col-md-8">
 <input type="text" class="form-control" id="supplier_tin" name="supplier_tin" value="<?= !is_null($voucher->supplier_id) ? $supplier->tin : '' ?>" readonly>
</div>
</div>

<div class="mb-3 row">
<label for="client_phone" class="col-md-4 form-label"><?= lang('RawMaterials.labelMobilePhone') ?></label>
<div class="col-md-8">
<input type="text" class="form-control" id="supplier_phone" name="supplier_phone" value="<?= !is_null($voucher->supplier_id) ? $supplier->phone : '' ?>" readonly>
</div>
</div>

</div>


<div class="col-md-3">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="document_date" name="document_date" placeholder="<?= lang('RawMaterials.labelDocumentDate') ?>" value="<?= old('document_date', $voucher->document_date ?? $today) ?>" readonly>

<label for="issue_date"><?= lang('RawMaterials.labelDate') ?></label>
</div>
</div>   

<div class="col-md-3">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="<?= lang('RawMaterials.labelRMRVNumber') ?>" value="<?= old('reference_number', $voucher->reference_number ?? $referenceNumber) ?>" readonly="readonly">
<label for="reference_number"><?= lang('RawMaterials.labelRMRVNumber') ?></label>
</div>

</div> 
</div>

</x-admin-box>


<div class="row mt-3 mb-4">
<!-- Plate number -->
<div class="col-md-4">
<div class="form-group">
<label for="truck_license_plate" class="form-label"><?= lang('RawMaterials.labelPlateNumber') ?></label>
<input type="text" class="form-control" id="truck_license_plate" name="truck_license_plate" placeholder="<?= lang('RawMaterials.labelPlateNumber') ?>" value="<?= old('truck_license_plate', $voucher->truck_license_plate ?? '') ?>" readonly>
</div>
</div>

<!-- Driver name -->
<div class="col-md-4">
<div class="form-group">
<label for="driver_name" class="form-label"><?= lang('RawMaterials.labelDriverName') ?></label>
<input type="text" class="form-control" id="driver_name" name="driver_name" placeholder="<?= lang('RawMaterials.labelDriverName') ?>" value="<?= old('driver_name', $voucher->driver_name ?? '') ?>" readonly>
</div>
</div>


<div class="col-md-4">
<div class="form-group">
<label for="notes" class="form-label"><?= lang('RawMaterials.labelQCNotes') ?></label>
<input type="text" class="form-control" id="notes" name="notes" placeholder="<?= lang('RawMaterials.labelQCNotes') ?>" value="<?= old('driver_name', $voucher->notes ?? '') ?>" readonly>
</div>
</div>
</div>

<!-- FDIV Table -->
<x-admin-box>
<h5 class="mb-3"><?= lang('RawMaterials.labelRawMaterialQualityInspection') ?></h5>
<div class="table-responsive">
    <?= view('App\Modules\RawMaterials\Views\raw_material_receiving_vouchers\_items_list', ['items' => $items, 'voucher' => $voucher, 'grandTotalQuantity' => $grandTotalQuantity]) ?>
</div>    
</x-admin-box>

</div>
</div>

<div class="modal-footer border-top-0">
<input type="submit" class="btn btn-primary px-4 rounded-pill" id="approveNow" name="approveNow" value="<?= lang('RawMaterials.approveNow') ?>">
<button type="button" class="btn btn-light px-4 rounded-pill" onclick="closeModal()"><?= lang('RawMaterials.cancel') ?></button>
</div>
</form>

</div>
</div>
</div>
</div>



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