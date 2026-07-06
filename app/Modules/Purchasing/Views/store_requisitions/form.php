<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php
// Set the isEditable flag based on whether the $siv variable is set and the status is 'draft'
$isEditable = !isset($requisition) || (isset($requisition) && $requisition->approval_status === 'draft');
?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>"
class="back">&larr;
<?= lang('Purchasing.storeRequisitionsTitle') ?></a>

<h2><?= ! is_null($requisition->id) ? lang('Purchasing.editStoreRequisitionPage') : lang('Purchasing.newStoreRequisitionPage') ?></h2>

</div>

<div class="col-auto">

<?php if (isset($requisition->id)): ?>
<?= renderStepper($requisition->approval_status, 'store_requisitions') ?>

<?php else: ?>
<?= renderStepper('draft', 'store_requisitions') ?>  
<?php endif ?>

</div>

<?php if (isset($requisition->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('storerequisition-show', $requisition->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('Purchasing.show') ?></a>
</div>
<?php endif ?>

</div>
</x-page-head>

<div id="hx_response"></div>
<form id="myForm" method="POST" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" class="needs-validation" novalidate>

<?= csrf_field() ?>

<?php if (! is_null($requisition->id)) : ?>
    <input type="hidden" name="id" id="id" value="<?= $requisition->id ?>">
<?php endif; ?>

<?php if (! is_null($requisition->hash_id)) : ?>
    <input type="hidden" name="hash_id" id="hash_id" value="<?= $requisition->hash_id ?>">
<?php endif; ?>


<?php if (! is_null($requisition->requested_by_user_id)) : ?>
    <input type="hidden" name="requested_by_user_id" id="requested_by_user_id" value="<?= $requisition->requested_by_user_id ?>">
<?php endif; ?>

<?php if (! is_null($requisition->department_id)) : ?>
    <input type="hidden" name="department_id" id="department_id" value="<?= $requisition->department_id ?>">
<?php endif; ?>

<x-admin-box>

<div class="row">               
<div class="col-sm-5">

<div class="mb-3">
<label for="requested_by_name" class="form-label"><?= lang('Purchasing.labelRequestedBy') ?></label>
<input type="text" class="form-control" id="requested_by_name" name="requested_by_name" placeholder="Requested by" value="<?= $requestor->first_name ?> <?= $requestor->last_name ?>" readonly>
</div>

<div class="mb-3">
<label for="department_name" class="form-label"><?= lang('Purchasing.labelRequestingDepartment') ?></label>
<input type="text" class="form-control" id="department_name" name="department_name" placeholder="Department name" value="<?= $departmentName ?>" readonly>

<?php if (! is_null($departmentId)): ?>
    <input type="hidden" class="form-control" name="department_id" id="department_id" value="<?= old('department_id', $requisition->department_id ?? $departmentId) ?>" placeholder="Department ID" readonly>
<?php endif; ?>

</div>

</div>

<div class="col-sm-4">
<div class="mb-3">
<label for="request_date" class="form-label"><?= lang('Purchasing.labelDate') ?></label>
<input type="text" class="form-control flatpickr-input" id="request_date" name="request_date" placeholder="<?= lang('Purchasing.labelRequestDate') ?>" value="<?= old('request_date', $requisition->request_date ?? $today) ?>" readonly>
</div>
</div>   

<div class="col-sm-3">
<div class="mb-3">
<label for="reference_number" class="form-label"><?= lang('Purchasing.labelSRNumber') ?></label>
<input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="<?= lang('Purchasing.labelRequisitionNumber') ?>" value="<?= old('reference_number', $requisition->reference_number ?? $requisitionNumber) ?>" readonly>
</div> 

</div> 
</div>
</x-admin-box>


    <!-- ========== SECTION 5: NOTES ========== -->
    <div class="row">
        <div class="col-md-12">
            <div class="mb-3">
                <label for="notes" class="form-label"><?= lang('Purchasing.labelNotes') ?></label>
                <textarea class="form-control" id="notes" name="notes" rows="2"><?= esc($requisition->notes ?? '') ?></textarea>
            </div>
        </div>
    </div>


<x-admin-box>

<div id="requisition-items">

<div class="row pb-2 mb-2">
<div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.labelCode') ?></label></div>
<div class="col-md-3"><label class="form-label text-uppercase"><?= lang('Purchasing.labelDescription') ?></label></div>
<div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.plateNumber') ?></label></div>
<div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.labelUnitOfMeasurementShort2') ?></label></div>            
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelQuantity') ?></label></div>
</div>

        <?php if (!empty($items)): ?>

        <?php $nextIndex = count($items) + 1; ?>
        <input type="hidden" name="next_item_index" id="next_item_index" value="<?= $nextIndex ?>">  

        <?php foreach ($items as $index => $item): ?>
            
            <span id="row<?= $index + 1 ?>">

            <div class="row tr_input">

            <div class="col-md-2 mb-2">
            <input type="hidden" class="itemid" name="itemid[<?= esc($index) ?>]" id="itemid_<?= $index + 1 ?>" value="<?= esc($item->item_id ?? '') ?>" placeholder="Item ID" readonly>
            <input type="text" class="form-control itemcode" name="itemcode[<?= esc($index) ?>]" id="itemcode_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.searchCode') ?>" value="<?= esc($item->code ?? '') ?>">
            </div>                

            <div class="col-md-3 mb-2">                    
            <input type="text" class="form-control itemdescription" name="itemdescription[<?= esc($index) ?>]" id="itemdescription_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelItemDescription') ?>" value="<?= esc($item->description ?? '') ?>" onblur="this.value=this.value.toUpperCase()" required>               
            </div>

            <div class="col-md-2 mb-2">
                
                <select name="vehicleid[<?= esc($index) ?>]" id="vehicleid_<?= $index + 1 ?>" class="form-control vehicle-select">
                    <option value="0">Select...</option>
                    <?php foreach ($vehicles as $vehicle) : ?>
                        <option value="<?= $vehicle->id ?>" <?php if (isset($item) && $item->vehicle_id == $vehicle->id) : ?>
                            selected <?php endif ?>>
                            <?= $vehicle->plate_number ?>
                        </option>
                    <?php endforeach; ?>
                </select>

            </div>

            <div class="col-md-2 mb-2">            
   
            <select class="form-control itemunitofmeasure" name="itemunitofmeasure[<?= esc($index) ?>]" id="itemunitofmeasure_<?= $index + 1 ?>">
                <?php $current_uom = esc($item->unit_of_measure); ?>

                <option value="PCS" <?= ($current_uom == 'PCS') ? 'selected' : '' ?>>PCS (Pieces)</option>
                <option value="UNIT" <?= ($current_uom == 'UNIT') ? 'selected' : '' ?>>UNIT</option>
                <option value="SET" <?= ($current_uom == 'SET') ? 'selected' : '' ?>>SET</option>
                <option value="PAIR" <?= ($current_uom == 'PAIR') ? 'selected' : '' ?>>PAIR</option>
                <option value="KIT" <?= ($current_uom == 'KIT') ? 'selected' : '' ?>>KIT</option>
                <option value="LTR" <?= ($current_uom == 'LTR') ? 'selected' : '' ?>>LTR (Liter)</option>
                <option value="CAN" <?= ($current_uom == 'CAN') ? 'selected' : '' ?>>CAN</option>
                <option value="DRUM" <?= ($current_uom == 'DRUM') ? 'selected' : '' ?>>DRUM</option>
                <option value="BOTTLE" <?= ($current_uom == 'BOTTLE') ? 'selected' : '' ?>>BOTTLE</option>
                <option value="PKT" <?= ($current_uom == 'PKT') ? 'selected' : '' ?>>PKT (Packet)</option>
                <option value="BOX" <?= ($current_uom == 'BOX') ? 'selected' : '' ?>>BOX</option>
                <option value="BAG" <?= ($current_uom == 'BAG') ? 'selected' : '' ?>>BAG</option>
                <option value="REEM" <?= ($current_uom == 'REEM') ? 'selected' : '' ?>>REEM</option>
                <option value="KG" <?= ($current_uom == 'KG') ? 'selected' : '' ?>>KG (Kilogram)</option>
                <option value="METER" <?= ($current_uom == 'METER') ? 'selected' : '' ?>>METER</option>
                <option value="ROLL" <?= ($current_uom == 'ROLL') ? 'selected' : '' ?>>ROLL</option>
                <option value="FT" <?= ($current_uom == 'FT') ? 'selected' : '' ?>>FEET</option>
                <option value="HOUR" <?= ($current_uom == 'HOUR') ? 'selected' : '' ?>>HOUR</option>
            </select>
            </div>

            <div class="col-md-1 mb-2">
            <input type="number" class="form-control itemquantity" name="itemquantity[<?= esc($index) ?>]" id="itemquantity_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelQuantity') ?>" value="<?= esc(intval($item->quantity) ?? '1') ?>" min="1" required>
            </div>

            <div class="col-md-1 mb-2">
            <span name="remove" id="<?= $index + 1 ?>" class="text-danger remove" onclick="this.closest('.row').remove();"><span class="fas fa-trash-alt"></span></span>
            </div>

            </div>
            </span>

        <?php endforeach; ?>
        <?php else: ?>

        <!-- Default row if no items are available -->
        <div class="row tr_input">

            <div class="col-md-2 mb-2">
                <input type="hidden" placeholder="Id" class="form-control itemid" name="itemid[]" id="itemid_1" readonly>
                <input type="text" class="form-control itemcode" name="itemcode[]" id="itemcode_1" placeholder="<?= lang('Purchasing.searchCode') ?>">
            </div>            

            <div class="col-md-3 mb-2">                
                <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_1" placeholder="<?= lang('Purchasing.labelDescription') ?>" required>                
            </div>

            <div class="col-md-2 mb-2">                
                <select name="vehicleid[]" class="form-control vehicleid vehicle-select" style="width: 100%;">
                    <option value="">Select...</option>
                    <?php foreach ($vehicles as $vehicle): ?>
                    <option value="<?= $vehicle->id ?>">
                         <?= $vehicle->plate_number ?>
                    </option>
                <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 mb-2">

            <select class="form-control itemunitofmeasure" name="itemunitofmeasure[]" id="itemunitofmeasure_1">
                <option value="PCS">PCS (Pieces)</option>
                <option value="UNIT">UNIT</option>
                <option value="SET">SET</option>
                <option value="PKT">PKT (Packet)</option>
                <option value="BOX">BOX</option>
                <option value="BAG">BAG</option>                
                <option value="LTR">LTR (Liter)</option>
                <option value="CAN">CAN</option>
                <option value="DRUM">DRUM</option>
                <option value="BOTTLE">BOTTLE</option>                
                <option value="KG">KG (Kilogram)</option>
                <option value="METER">METER</option>
                <option value="ROLL">ROLL</option>
                <option value="PAIR">PAIR</option>                
                <option value="REEM">REEM</option>
                <option value="HOUR">HOUR</option>
            </select>

            </div>

            <div class="col-md-1 mb-2">
                <input type="number" class="form-control itemquantity" name="itemquantity[]" id="itemquantity_1" placeholder="<?= lang('Purchasing.labelQuantity') ?>" value="1" min="1" required>
            </div>

            <div class="col-md-1 mb-2"> </div>
        </div>

    <input type="hidden" name="next_item_index" id="next_item_index" value="2">
    <?php endif; ?>

</div>

    <div class="mt-3 text-center">
    <button
    type="button"
    class="d-inline-flex align-items-center btn btn-light text-decoration-none px-4 rounded-pill"
    hx-post="<?= $adminLink . 'add-item-row' ?>"
    hx-target="#requisition-items"
    hx-boost="true"
    hx-swap="beforeend"
    hx-include="#next_item_index"
    >
    <span class="fas fa-plus me-2"></span><?= lang('Purchasing.labelAddItem') ?>
    </button>
    </div>
 
<x-button-container>
    <x-button><?= lang('Purchasing.save') ?></x-button>
        <a href="<?= $backLink ?>" class="btn btn-light btn-lg text-decoration-none px-4 rounded-pill me-3"><?= lang('Purchasing.cancel') ?></a>
</x-button-container>

</x-admin-box>    

</form>        

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<?= asset_link('admin/jqueryui/jquery-ui.min.css', 'css') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.js', 'js') ?>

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


<script>

$(document).ready(function () {
    // 1. Initialize Autocomplete on focus/keydown for dynamic rows
    $(document).on("keydown", ".itemcode", function () {
        var id = this.id;
        var splitid = id.split("_");
        var index = splitid[1];

        $(this).autocomplete({
            source: function (request, response) {
                $.ajax({
                    url: "<?= $adminLink . 'searchItems/' ?>",
                    type: "GET",
                    dataType: "json",
                    data: { term: request.term, request: 1 },
                    success: function (data) {
                        response(data);
                    },
                });
            },
            select: function (event, ui) {
                // When a valid item is picked from the list
                $("#itemcode_" + index).val(ui.item.code);
                
                // Fetch full details via AJAX
                $.ajax({
                    url: "<?= $adminLink . 'getItemDetails/' ?>",
                    type: "GET",
                    data: { searchTerm: ui.item.code, request: 2 },
                    dataType: "json",
                    success: function (res) {
                        if (res.length > 0) {
                            $("#itemid_" + index).val(res[0].itemid);
                            $("#itemcode_" + index).val(res[0].itemcode);
                            $("#itemdescription_" + index).val(res[0].itemdescription);
                            $("#itemunitofmeasure_" + index).val(res[0].itemunitofmeasure);
                        }
                    },
                });
                return false;
            },
            change: function (event, ui) {
                /**
                 * LOGIC: If ui.item is null, the user typed a code that 
                 * wasn't selected from the autocomplete list.
                 */
                if (!ui.item) {
                    // Clear the hidden ID so the Controller knows it's NULL
                    $("#itemid_" + index).val(""); 
                    
                    // Optional: Clear UOM if it must come from the master table
                    $("#itemunitofmeasure_" + index).val("PCS");
                    
                    // Leave itemdescription as is so they can type "Free Text"
                    console.log("No match found - itemid set to NULL for row " + index);
                }
            }
        });
    });
});
</script>

<script>

<?php
$today = date('Y-m-d', strtotime("today"));
$startDate = date('Y-m-d', strtotime("-5 years"));
$endDate = date('Y-m-d', strtotime("today"));
$endDateForDueDate = date('Y-m-d', strtotime("+60 days"));
?>

flatpickr("#rrequest_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $today ?>",
    maxDate: "<?= $endDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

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

<?php $this->endSection() ?>