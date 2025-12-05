<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/purchasing/purchase-requisitions') ?>"
class="back">&larr;
<?= lang('Purchasing.purchaseRequisitionsTitle') ?></a>

<h2><?= ! is_null($requisition->id) ? lang('Purchasing.editPurchaseRequisitionPage') : lang('Purchasing.newPurchaseRequisitionPage') ?></h2>

</div>

<?php if (is_null($requisition->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('purchaserequisition-new') ?>" class="d-inline-flex align-items-center btn btn-secondary text-decoration-none px-3 rounded-pill"><?= lang('Purchasing.new') ?></a>
</div>
<?php endif; ?>


<?php if (isset($requisition->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('purchaserequisition-show', $requisition->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('Purchasing.show') ?></a>
</div>
<?php endif ?>

</div>
</x-page-head>



<div id="hx_response"></div>
<form id="myForm" method="POST" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML">

<?= csrf_field() ?>


<?php if (! is_null($requisition->id)) : ?>
    <input type="hidden" name="id" value="<?= $requisition->id ?>">
<?php endif; ?>


<?php if (! is_null($requisition->hash_id)) : ?>
    <input type="hidden" name="hash_id" id="hash_id" value="<?= $requisition->hash_id ?>">
<?php endif; ?>


<?php if (! is_null($requisition->requested_by)) : ?>
    <input type="hidden" name="requested_by" value="<?= $requisition->requested_by ?>">
<?php endif; ?>


<x-admin-box>

<div class="row">               
<div class="col-sm-5">

<div class="mb-3">
<label for="requested_by_name" class="form-label">Requested by</label>
<input type="text" class="form-control" id="requested_by_name" name="requested_by_name" placeholder="Requested by" value="<?= $requestor->first_name ?> <?= $requestor->last_name ?>" readonly>
</div>

<div class="mb-3">
<label for="department_id" class="form-label"><?= lang('Purchasing.labelRequestingDepartment') ?></label>
<select class="form-select" id="department_id" name="department_id" required>
<option value=""><?= lang('Purchasing.labelSelectDepartment') ?></option>
<?php foreach ($departments as $dept): ?>
<option value="<?= $dept->id ?>" <?= isset($requisition->department_id) && $requisition->department_id == $dept->id ? 'selected' : '' ?>>
    <?= $dept->title ?>
</option>
<?php endforeach; ?>
</select>
</div>


</div>


<div class="col-sm-4">
<div class="mb-3">
<label for="request_date" class="form-label"><?= lang('Purchasing.labelDate') ?></label>
<input type="text" class="form-control flatpickr-input" id="request_date" name="request_date" placeholder="<?= lang('Purchasing.labelRequestDate') ?>" value="<?= old('request_date', $requisition->request_date ?? $today) ?>" readonly="readonly">
</div>
</div>   

<div class="col-sm-3">
<div class="mb-3">
<label for="reference_number" class="form-label"><?= lang('Purchasing.labelPRNumber') ?></label>
<input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="<?= lang('Purchasing.labelRequisitionNumber') ?>" value="<?= old('reference_number', $requisition->reference_number ?? $requisitionNumber) ?>" readonly>
</div> 
</div> 

</div>

</x-admin-box>

<div class="row mt-3 mb-3">

<div class="col-sm-5">
<div class="form-group">
<label for="item_type" class="form-label"><?= lang('Purchasing.labelItemCategory') ?></label>

<select class="form-select" id="item_type" name="item_type" required>
    <option value="raw_material" <?= isset($requisition->item_type) && $requisition->item_type == 'raw_material' ? 'selected' : '' ?>>Raw Material</option>
    <option value="finished_goods" <?= isset($requisition->item_type) && $requisition->item_type == 'finished_goods' ? 'selected' : '' ?>>Finished Goods</option>
    <option value="consumable" <?= isset($requisition->item_type) && $requisition->item_type == 'consumable' ? 'selected' : '' ?>>Consumable</option>
    <option value="equipment" <?= isset($requisition->item_type) && $requisition->item_type == 'equipment' ? 'selected' : '' ?>>Equipment</option>
</select>

</div>
</div>



<div class="col-sm-4">
<div class="form-group">
<label for="priority" class="form-label"><?= lang('Purchasing.labelPriority') ?></label>
<select class="form-select" id="priority" name="priority" required>
    <option value="low" <?= isset($requisition->priority) && $requisition->priority == 'low' ? 'selected' : '' ?>>Low</option>
    <option value="medium" <?= isset($requisition->priority) && $requisition->priority == 'medium' ? 'selected' : '' ?>>Medium</option>
    <option value="high" <?= isset($requisition->priority) && $requisition->priority == 'high' ? 'selected' : '' ?>>High</option>
    <option value="urgent" <?= isset($requisition->priority) && $requisition->priority == 'urgent' ? 'selected' : '' ?>>Urgent</option>
</select>
</div>
</div>


<div class="col-sm-3">
<div class="form-group">
<label for="purpose" class="form-label"><?= lang('Purchasing.labelPurpose') ?></label>
<input type="text" class="form-control" id="purpose" name="purpose" placeholder="<?= lang('Purchasing.labelPurpose') ?>" value="<?= old('purpose', $requisition->purpose ?? '') ?>">
</div>
</div>

</div>


<x-admin-box>

<div id="requisition-items">

<div class="row pb-2 mb-2">
<div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.labelMaterialCode') ?></label></div>        
<div class="col-md-4"><label class="form-label text-uppercase"><?= lang('Purchasing.labelMaterialDescription') ?></label></div>       
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelMaterialUM') ?></label></div>            
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelMaterialQty') ?></label></div>           
<div class="col-md-3"><label class="form-label text-uppercase"><?= lang('Purchasing.labelRemark') ?></label></div>
</div>



        <?php if (!empty($items)): ?>
        <?php foreach ($items as $index => $item): ?>
            
            <span id="row<?= $index + 1 ?>">

            <div class="row tr_input">
                
            <div class="col-md-2 mb-2">
                <input type="hidden" class="itemid" name="itemid[]" id="itemid_<?= $index + 1 ?>" value="<?= esc($item->raw_material_id ?? '') ?>" placeholder="Item ID" readonly>
                <input type="text" class="form-control itemcode" name="itemcode[]" id="itemcode_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialCode') ?>" value="<?= esc($item->code ?? '') ?>" required>
            </div>

                <div class="col-md-4 mb-2">                    
                <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialDescription') ?>" value="<?= esc($item->description ?? '') ?>" required>               
                </div>
                <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemunitofmeasure" name="itemunitofmeasure[]" id="itemunitofmeasure_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialUM') ?>" value="<?= esc($item->unit_of_measure ?? '') ?>">
                </div>
                <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemquantity" name="itemquantity[]" id="itemquantity_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialQty') ?>" value="<?= esc(intval($item->quantity) ?? '1') ?>" min="1" required>
                </div>
                <div class="col-md-3 mb-2">
                <input type="text" class="form-control itemremark" name="itemremark[]" id="itemremark_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelRemark') ?>" value="<?= esc($item->notes ?? '') ?>">                             
                </div>
                <div class="col-md-1 mb-2">
                <span name="remove" id="<?= $index + 1 ?>" class="text-danger remove"><span class="fas fa-trash-alt"></span></span>
                </div>
                </div>

            </span>

        <?php endforeach; ?>
        <?php else: ?>

        <!-- Default row if no items are available -->
        <div class="row tr_input">
            <div class="col-md-2 mb-2">
                <input type="hidden" class="itemid" name="itemid[]" id="itemid_1">
                <input type="text" class="form-control itemcode" name="itemcode[]" id="itemcode_1" placeholder="<?= lang('Purchasing.labelMaterialCode') ?>" required>

            </div>
            <div class="col-md-4 mb-2">                    
                <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_1" placeholder="<?= lang('Purchasing.labelMaterialDescription') ?>" required>
            </div>

            <div class="col-md-1 mb-2">                    
                <input type="text" class="form-control itemunitofmeasure" name="itemunitofmeasure[]" id="itemunitofmeasure_1" placeholder="<?= lang('Purchasing.labelMaterialUM') ?>">
            </div>


            <div class="col-md-1 mb-2">
                <input type="number" class="form-control itemquantity" name="itemquantity[]" id="itemquantity_1" placeholder="<?= lang('Purchasing.labelMaterialQty') ?>" value="1" min="1" required>
            </div>          

            <div class="col-md-3 mb-2">
                <input type="text" class="form-control itemremark" name="itemremark[]" id="itemremark_1" placeholder="<?= lang('Purchasing.labelRemark') ?>">
            </div>
            <div class="col-md-1 mb-2"> </div>
        </div>

    <?php endif; ?>

</div>

<span id="span_item_details"></span>


    <!-- Add New Item Button -->
    <div class="mt-3 text-center">
        <button name="addmore" id='addmore' type="button" class="d-inline-flex align-items-center btn btn-light text-decoration-none px-4 rounded-pill"><span class="fas fa-plus me-2"></span><?= lang('Purchasing.labelAddItem') ?></button>  

    </div>  


<x-button-container>

    <x-button><?= lang('Purchasing.saveRequisition') ?></x-button>

        <a href="<?= site_url(ADMIN_AREA . '/purchasing/purchase-requisitions') ?>" class="btn btn-light btn-lg text-decoration-none px-4 rounded-pill me-3"><?= lang('Purchasing.cancel') ?></a>
</x-button-container>

</x-admin-box>    

</form>        



<?php $this->endSection() ?>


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


  // Add more
  $("#addmore").click(function () {
    // Get last id
    var lastname_id = $(".tr_input input[type=text]:nth-child(1)")
      .last()
      .attr("id");
    var split_id = lastname_id.split("_");
    // New index
    var index = Number(split_id[1]) + 1;
    // Create row with input elements
    var html = "";
    var html =
      "<span id='row" +
      index +
      "'><div class='row tr_input'><div class='form-group col-md-2 mb-2'><input type='hidden' placeholder='ITEM ID' class='form-control itemid' name='itemid[]'  id='itemid_" +
      index +
      "'><input required type='text' placeholder='<?= lang('Purchasing.labelMaterialCode') ?>' class='form-control itemcode mb-1' name='itemcode[]' id='itemcode_" +
      index +
      "'></div><div class='form-group col-md-4 mb-2'><input required type='text' placeholder='<?= lang('Purchasing.labelMaterialDescription') ?>' class='form-control itemdescription mb-1' name='itemdescription[]' id='itemdescription_" +      
      index +
      "' ></div><div class='form-group col-md-1 mb-2'><input required type='text' placeholder='<?= lang('Purchasing.labelMaterialUM') ?>' value='' class='form-control itemunitofmeasure mb-1' name='itemunitofmeasure[]' id='itemunitofmeasure_" +
      index +
      "'></div><div class='form-group col-md-1 mb-2'><input required type='number' placeholder='<?= lang('Purchasing.labelMaterialQty') ?>' value='1' class='form-control itemquantity mb-1' name='itemquantity[]' id='itemquantity_" +
      index +
      "'></div><div class='form-group col-md-3 mb-2'><input type='text' placeholder='<?= lang('Purchasing.labelRemark') ?>' value='' class='form-control itemremark mb-1' name='itemremark[]' id='itemremark_" +
      index +
      "'></div>";
    html +=
      " <div class='form-group col-md-1 mb-2'><span name='remove' id=" +
      index +
      " class='text-danger remove'><span class='fas fa-trash-alt'></span></span></div></div>";
    $("#span_item_details").append(html);
  });


$(document).on("click", ".remove", function () {
  var row_no = $(this).attr("id");
  $("#row" + row_no).remove();
  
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

flatpickr("#request_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $startDate ?>",
    maxDate: "<?= $endDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

flatpickr("#required_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $startDate ?>",
    maxDate: "<?= $endDateForDueDate ?>",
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