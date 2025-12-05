<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php
// Set the isEditable flag based on whether the $siv variable is set and the status is 'draft'
$isEditable = !isset($siv) || (isset($siv) && $siv->status === 'draft');
?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/purchasing/store-issues') ?>"
class="back">&larr;
<?= lang('Purchasing.storeIssueVouchersTitle') ?></a>

<h2>
<?= isset($siv->id) ? lang('Purchasing.editStoreIssueVoucherPage') : lang('Purchasing.newStoreIssueVoucherPage') ?>
</h2>
</div>

<?php if (isset($siv->id)) : ?>

<?php else: ?>
<div class="col-auto">    
<a href="<?= url_to('store-issue-voucher-new') ?>" class="d-inline-flex align-items-center btn btn-secondary text-decoration-none px-3 rounded-pill"><?= lang('Purchasing.new') ?></a>    
</div>
<?php endif; ?>

<?php if (isset($siv->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('store-issue-voucher-show', $siv->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('Purchasing.show') ?></a>
</div>
<?php endif ?>


</div>
</x-page-head>




<div id="hx_response"></div>
<form id="myForm" method="POST" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" class="needs-validation" novalidate>

<?= csrf_field() ?>

<?php if (isset($siv->id)) : ?>
    <input type="hidden" name="id" id="id" value="<?= $siv->id ?>">
<?php endif; ?>

<?php if (isset($siv->hash_id)) : ?>
    <input type="hidden" name="hash_id" id="hash_id" value="<?= $siv->hash_id ?>">
<?php endif; ?>

<?php if (isset($siv->issued_by)) : ?>
    <input type="hidden" name="issued_by" id="issued_by" value="<?= $siv->issued_by ?>">
<?php endif; ?>



<x-admin-box>

    <div class="row">

        <div class="col-md-5">
        <div class="mb-3">
        <label for="issued_by_name" class="form-label"><?= lang('Purchasing.labelIssuedBy') ?></label>
        <input type="text" class="form-control" id="issued_by_name" name="issued_by_name" placeholder="<?= lang('Purchasing.labelIssuedBy') ?>" value="<?= $requestor->first_name ?> <?= $requestor->last_name ?>" readonly <?= $isEditable ? '' : 'disabled' ?>>
        </div>


        <div class="mb-3">
            <label for="department_id" class="form-label"><?= lang('Purchasing.labelIssuedTo') ?></label>
            <select class="form-control" id="department_id" name="department_id" required <?= $isEditable ? '' : 'disabled' ?>>
            <option value=""><?= lang('Purchasing.labelSelectDepartment') ?></option>
            <?php foreach ($departments as $dept): ?>
            <option value="<?= $dept->id ?>" <?= isset($siv->department_id) && $siv->department_id == $dept->id ? 'selected' : '' ?>>
                <?= $dept->title ?>
            </option>
            <?php endforeach; ?>
            </select>
        </div>


        </div>

        <div class="col-md-4">
            <div class="mb-3">
            <label for="issue_date" class="form-label"><?= lang('Purchasing.labelIssueDate') ?></label>
            <input type="text" name="issue_date" id="issue_date" class="form-control" value="<?= esc($siv->issue_date ?? date('Y-m-d')) ?>" required <?= $isEditable ? '' : 'disabled' ?>>
            </div>

            <div class="mb-3">
            <label for="work_order_id" class="form-label"><?= lang('Purchasing.workOrderId') ?></label>
            <input type="number" name="work_order_id" id="work_order_id" class="form-control" value="<?= esc($siv->work_order_id ?? '') ?>" placeholder="" required <?= $isEditable ? '' : 'disabled' ?>>
            <small class="form-text text-muted">Enter the ID of the Work Order or Production Order that requires these materials.</small>
            </div>                        
        </div>

        <div class="col-md-3">
            <div class="mb-3">
            <label for="reference_number" class="form-label"><?= lang('Purchasing.labelSIVNumber') ?></label>
            <input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="<?= lang('Purchasing.labelSIVNumber') ?>" value="<?= old('reference_number', $siv->reference_number ?? $requisitionNumber) ?>" readonly <?= $isEditable ? '' : 'disabled' ?>>
            </div>
        </div>
        
    </div>
</x-admin-box>

<div class="row mt-3 mb-3 d-none">

<div class="col-sm-5">
<div class="form-group">
<label for="item_type" class="form-label"><?= lang('Purchasing.labelItemCategory') ?></label>

<select class="form-select" id="item_type" name="item_type" required>
    <option value="raw_material" <?= isset($siv->item_type) && $siv->item_type == 'raw_material' ? 'selected' : '' ?>>Raw Material</option>
    <option value="finished_goods" <?= isset($siv->item_type) && $siv->item_type == 'finished_goods' ? 'selected' : '' ?>>Finished Goods</option>
    <option value="consumable" <?= isset($siv->item_type) && $siv->item_type == 'consumable' ? 'selected' : '' ?>>Consumable</option>
    <option value="equipment" <?= isset($siv->item_type) && $siv->item_type == 'equipment' ? 'selected' : '' ?>>Equipment</option>
</select>

</div>
</div>

</div>

<x-admin-box>

<div class="row pb-2 mb-2">
<div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.labelMaterialCode') ?></label></div>        
<div class="col-md-4"><label class="form-label text-uppercase"><?= lang('Purchasing.labelMaterialDescription') ?></label></div>       
<div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.labelMaterialUM') ?></label></div>            
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelMaterialQty') ?></label></div>
<div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.labelWarehouseLocation') ?></label></div>
</div>


<div id="siv-items-container">
<!-- Dynamic item rows will be added here via HTMX -->

        <?php if (!empty($items)): ?>

        <?php $nextIndex = count($items) + 1; ?>
        <input type="hidden" name="next_item_index" id="next_item_index" value="<?= $nextIndex ?>">    

        <?php foreach ($items as $index => $item): ?>
            
            <span id="row<?= $index + 1 ?>">
            <div class="row tr_input">                
                <div class="col-md-2 mb-2">
                    <input type="hidden" class="itemid" name="itemid[]" id="itemid_<?= $index + 1 ?>" value="<?= esc($item->item_id ?? '') ?>" placeholder="Item ID" readonly>
                    <input type="text" class="form-control itemcode" name="itemcode[]" id="itemcode_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialCode') ?>" value="<?= esc($item->item_code ?? '') ?>" required>
                </div>
                <div class="col-md-4 mb-2">                    
                    <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialDescription') ?>" value="<?= esc($item->item_description ?? '') ?>" required>               
                </div>
                <div class="col-md-2 mb-2">
                    <input type="text" class="form-control itemunitofmeasure" name="itemunitofmeasure[]" id="itemunitofmeasure_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialUM') ?>" value="<?= esc($item->unit_of_measure ?? '') ?>">
                </div>
                <div class="col-md-1 mb-2">
                    <input type="text" class="form-control itemquantity" name="itemquantity[]" id="itemquantity_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialQty') ?>" value="<?= esc($item->quantity_issued) ?? '1' ?>" min="1" required>
                </div>

                <div class="col-md-2 mb-2">
                    
                <select class="form-control warehouselocation" name="warehouselocation[]" id="warehouselocation_<?= $index + 1 ?>">
                    <option value="0">Select location</option>


                    <?php if (!empty($locations)): ?>
                        <?php foreach ($locations as $location) : ?>
                        <option value="<?= $location->id ?>" <?= old('warehouse_location_id', $item->warehouse_location_id ?? '') == $location->id ? 'selected' : '' ?>>
                                    <?= esc($location->name) ?>
                                </option>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </select>                    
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
        <input type="hidden" class="form-control itemid" name="itemid[]" id="itemid_1">
        <input type="text" class="form-control itemcode" name="itemcode[]" id="itemcode_1" placeholder="<?= lang('Purchasing.labelMaterialCode') ?>" required>
        </div>
        <div class="col-md-4 mb-2">                    
        <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_1" placeholder="<?= lang('Purchasing.labelMaterialDescription') ?>" required>
        </div>
        <div class="col-md-2 mb-2">                    
        <input type="text" class="form-control itemunitofmeasure" name="itemunitofmeasure[]" id="itemunitofmeasure_1" placeholder="<?= lang('Purchasing.labelMaterialUM') ?>">
        </div>
        <div class="col-md-1 mb-2">
        <input type="text" class="form-control itemquantity" name="itemquantity[]" id="itemquantity_1" placeholder="<?= lang('Purchasing.labelMaterialQty') ?>" value="1" min="1" required>
        </div>   

        <div class="col-md-2 mb-2">
       
            <select class="form-control warehouselocation" name="warehouselocation[]" id="warehouselocation_1">
                <option value="0">Select location</option>
                <?php if (!empty($locations)): ?>
                    <?php foreach ($locations as $location): ?>
                        <?php
                            // Check if this location should be pre-selected (for existing vouchers)
                            $selected = (isset($item->warehouse_location_id) && $item->warehouse_location_id == $location->id) ? 'selected' : '';
                        ?>
                        <option value="<?= esc($location->id) ?>" <?= $selected ?>>
                            <?= esc($location->name) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>  

        </div> 


        <div class="col-md-1 mb-2"> </div>
        </div>
        <input type="hidden" name="next_item_index" id="next_item_index" value="2">

    <?php endif; ?>
</div>


<?php if ($isEditable): ?>
<div class="mt-3 text-center">
<button
type="button"
class="d-inline-flex align-items-center btn btn-light text-decoration-none px-4 rounded-pill"
hx-post="<?= $adminLink . 'add-item-row' ?>"
hx-target="#siv-items-container"
hx-boost="true"
hx-swap="beforeend"
hx-include="#next_item_index"
>
<span class="fas fa-plus me-2"></span><?= lang('Purchasing.labelAddItem') ?>
</button>
</div>
 <?php endif; ?>

<x-button-container>

<?php if ($isEditable): ?>
<x-button><?= lang('Purchasing.saveSIV') ?></x-button>
<a href="<?= site_url(ADMIN_AREA . '/purchasing/store-issues') ?>" class="btn btn-light btn-lg text-decoration-none px-4 rounded-pill"><?= lang('Purchasing.cancel') ?></a>
<?php else: ?>
<a href="<?= site_url(ADMIN_AREA . '/purchasing/store-issues') ?>" class="btn btn-light btn-lg text-decoration-none px-4 rounded-pill"><?= lang('Purchasing.cancel') ?></a>
<?php endif; ?>

</x-button-container>

</x-admin-box>


</form>


<?= $this->endSection() ?>



<?php $this->section('scripts') ?>

<?= asset_link('admin/jqueryui/jquery-ui.min.css', 'css') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.js', 'js') ?>


<script>

    $(document).ready(function () {
    $(document).on("keydown", ".itemcode", function () {   

    var id = this.id;
    var splitid = id.split("_");
    var index = splitid[1];
    $("#" + id).autocomplete({
      source: function (request, response) {
        $.ajax({
          url: "<?= $adminLink . 'searchItems/' ?>",
          type: "GET",
          dataType: "json",
          data: {
            term: request.term,
            request: 1,
          },
          success: function (data) {
            response(data);
          },
        });
      },

      select: function (event, ui) {
        $(this).val(ui.item.label); // display the selected text
        var searchTerm = ui.item.code; // selected id to input
        // AJAX
        $.ajax({
          url: "<?= $adminLink . 'getItemDetails/' ?>",
          type: "GET",
          data: { searchTerm: searchTerm, request: 2 },
          dataType: "json",
          success: function (response) {
            var len = response.length;
            if (len > 0) {
            var id = response[0]["id"];
            var itemid = response[0]["itemid"];
            var itemcode = response[0]["itemcode"];
            var itemdescription = response[0]["itemdescription"];
            var itemunitofmeasure = response[0]["itemunitofmeasure"];

            document.getElementById("itemid_" + index).value = itemid;
            document.getElementById("itemcode_" + index).value = itemcode;
            document.getElementById("itemdescription_" + index).value = itemdescription;             
            document.getElementById("itemunitofmeasure_" + index).value = itemunitofmeasure;
           
            
            }
          },
        });
        return false;
      },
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

flatpickr("#issue_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $startDate ?>",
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