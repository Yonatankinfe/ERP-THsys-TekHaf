<?php
use App\Modules\Purchasing\Models\PurchaseRequisitionModel;
$prModel = new PurchaseRequisitionModel();
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>"
class="back">&larr;
<?= lang('Purchasing.purchaseOrdersTitle') ?></a>
<h2><?= ! is_null($record->id) ? lang('Purchasing.editPurchaseOrderPage') : lang('Purchasing.newPurchaseOrderPage') ?></h2>
</div>

<div class="col-auto">
<?php if (isset($record->id)): ?>
<?= renderStepper($record->approval_status, 'purchase_orders') ?>

<?php else: ?>
<?= renderStepper('draft', 'purchase_orders') ?>  
<?php endif ?>

</div>

<?php if (isset($record->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('purchaseorder-show', $record->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('Purchasing.show') ?></a>
</div>
<?php endif ?>

</div>
</x-page-head>


<div class="row">
    <div class="col-md-12">
        <?php if (isset($record->approval_status) && $record->approval_status === 'approved'): ?>
            <div class="alert alert-info">
                <div class="d-flex align-items-center">
                    <i class="fas fa-shield me-3 fs-4"></i>
                    <div>
                        <h5 class="mb-1"><?= lang('Purchasing.approvedTitlePo') ?></h5>
                        <p class="mb-0 small"><?= lang('Purchasing.approvedInstructions') ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>    
</div>


<div id="hx_response"></div>

<form id="myForm" method="POST" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" novalidate>

<?= csrf_field() ?>

<?php if (! is_null($record->id)) : ?>
    <input type="hidden" name="id" value="<?= $record->id ?>">
<?php endif; ?>


<?php if (! is_null($record->hash_id)) : ?>
    <input type="hidden" name="hash_id" id="hash_id" value="<?= $record->hash_id ?>">
<?php endif; ?>

<x-admin-box>

<div class="row">               
<div class="col-md-6">
                        
    <div class="mb-2 row">
        <label for="supplier_name" class="col-md-4 form-label"><?= lang('Purchasing.labelSupplier') ?></label>
        <div class="col-md-8">
       
        <input type="text" class="form-control" id="supplier_name" name="supplier_name" value="<?= !is_null($record->supplier_id) ? mb_strtoupper($supplier->name) : '' ?>" required autocomplete="off" placeholder="<?= lang('Purchasing.placeholderSearchCompany') ?>">     
        <input type="hidden"  id="supplier_id" name="supplier_id" value="<?= old('supplier_id', $record->supplier_id ?? '') ?>">         
        </div>
    </div>

    <div class="mb-2 row">
        <label for="supplier_tin" class="col-md-4 form-label"><?= lang('Purchasing.labelTin') ?></label>
        <div class="col-md-8">
        <input type="text" class="form-control" id="supplier_tin" name="supplier_tin" value="<?= !is_null($record->supplier_id) ? $supplier->tin : '' ?>">
        </div>
    </div>
    
    <div class="mb-3 row">
        <label for="supplier_phone" class="col-md-4 form-label"><?= lang('Purchasing.labelMobilePhone') ?></label>
        <div class="col-md-8">
        <input type="tel" class="form-control" id="supplier_phone" name="supplier_phone" value="<?= !is_null($record->supplier_id) ? $supplier->phone : '' ?>">
        <a class="btn btn-sm text-danger text-decoration-none mt-1" 
    hx-get="<?= url_to('new-supplier', $record->hash_id) ?>" 
    hx-target='#modals-container' 
    hx-trigger="click" 
    hx-swap='innerHTML' 
    _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'
     style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;"><b class="text-uppercase"><?= lang('Purchasing.labelCreateNewSupplier') ?></b></a>


        </div>
    </div>

</div>


<div class="col-md-3">

<div class="form-floating mb-3">
<input type="text" class="form-control" id="order_date" name="order_date" placeholder="<?= lang('Purchasing.labelDate') ?>" value="<?= old('order_date', $record->order_date ?? $today) ?>" readonly>
<label for="order_date"><?= lang('Purchasing.labelDate') ?></label>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="expected_delivery_date" name="expected_delivery_date" placeholder="<?= lang('Purchasing.labelDeliveryDate') ?>" value="<?= old('expected_delivery_date', $record->expected_delivery_date ?? '') ?>" readonly>
<label for="expected_delivery_date"><?= lang('Purchasing.labelDeliveryDate') ?></label>
</div> 

</div>   

<div class="col-md-3">

<div class="form-floating mb-3">
<input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="<?= lang('Purchasing.labelOrderNumber') ?>" value="<?= old('reference_number', $record->reference_number ?? $referenceNumber) ?>" readonly>
<label for="reference_number"><?= lang('Purchasing.labelOrderNumber') ?></label>
</div>


<div class="mb-3">
<label for="purchase_requisition_id" class="form-text-label"><?= lang('Purchasing.labelPurchaseRequisitionNumberShort') ?></label>

<input type="text" class="form-control" id="pr_number" name="pr_number" placeholder="<?= lang('Purchasing.labelPurchaseRequisitionNumber') ?>" value="<?= esc($prModel->getReferenceNumberById($record->purchase_requisition_id)) ?>" readonly>

<select class="form-select d-none" id="purchase_requisition_id" name="purchase_requisition_id">

<?php foreach ($requisitions as $id => $reference_number): ?>
<option value="<?= esc($id) ?>" <?= isset($record->purchase_requisition_id) && $record->purchase_requisition_id == esc($id) ? 'selected' : '' ?>>
    <?= esc($reference_number) ?>
</option>
<?php endforeach; ?>

</select>
</div>

<div class="mb-3 d-none">
<label for="requested_by_name" class="form-text-label"><?= lang('Purchasing.labelPostedBy') ?></label>
<input type="text" class="form-control" id="requested_by_name" name="requested_by_name" placeholder="labelPostedBy by" value="<?= $requestor->first_name ?> <?= $requestor->last_name ?>" readonly>
</div>

</div> 
</div>

</x-admin-box>

<div class="row mt-3 mb-3">

<div class="col-sm-3">
<div class="form-group">
<label for="item_type" class="form-label"><?= lang('Purchasing.labelItemCategory') ?></label>

<select class="form-select" id="item_type" name="item_type" required>
  <option value="consumable" <?= isset($record->item_type) && $record->item_type == 'consumable' ? 'selected' : '' ?>>Consumable</option>
    <option value="raw_material" <?= isset($record->item_type) && $record->item_type == 'raw_material' ? 'selected' : '' ?>>Raw Material</option>
    <option value="finished_good" <?= isset($record->item_type) && $record->item_type == 'finished_good' ? 'selected' : '' ?>>Finished Goods</option>    
    <option value="equipment" <?= isset($record->item_type) && $record->item_type == 'equipment' ? 'selected' : '' ?>>Equipment</option>
    <option value="service" <?= isset($record->item_type) && $record->item_type == 'service' ? 'selected' : '' ?>>Service</option>
</select>

</div>
</div>

<div class="col-sm-3">

<div class="form-group">
<label for="terms" class="form-label"><?= lang('Purchasing.labelTerms') ?></label>
<input type="text" class="form-control" id="terms" name="terms" placeholder="<?= lang('Purchasing.labelTerms') ?>" value="<?= old('terms', $record->terms ?? '') ?>">
</div>

</div>




</div>

<x-admin-box>


<!-- Quote Items -->
<div id="invoice-items">

    <div class="row pb-2 mb-2">
        <div class="col-md-1"><label class="form-label">&nbsp;</label></div> <!-- Drag handle column -->
        <div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.labelCode') ?></label></div>
        <div class="col-md-3"><label class="form-label text-uppercase"><?= lang('Purchasing.labelDescription') ?></label></div>
        <div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelUnitOfMeasurementShort2') ?></label></div>
        <div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelQuantity') ?></label></div>
        <div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelUnitPrice') ?></label></div>
        <div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.labelLineTotal') ?></label></div>
        <div class="col-md-1"><label class="form-label">&nbsp;</label></div> <!-- Delete column -->
    </div>

        <?php 
            $isEditable = !isset($record->approval_status) || $record->approval_status === 'draft';
            $readonlyAttr = $isEditable ? '' : 'readonly';
            $disabledAttr = $isEditable ? '' : 'disabled';
        ?>  

        <?php if (!empty($items)): ?>
        <?php foreach ($items as $index => $item): ?>

            <span id="row<?= $index + 1 ?>">
           <!-- In your item rows (both in the PHP loop and JavaScript-added rows) -->
            <div class="row tr_input">
                <!-- Add drag handle column -->
                <div class="col-md-1 mb-2 d-flex align-items-center justify-content-center">
                    <span class="cursor-move text-muted">
                        <span class="fas fa-grip-vertical"></span>
                    </span>
                </div>


            <div class="col-md-2 mb-2">
                <input type="hidden" class="itemid" name="itemid[]" id="itemid_<?= $index + 1 ?>" value="<?= esc($item->item_id ?? '') ?>" placeholder="Item ID" readonly>
                <input type="text" class="form-control itemcode" name="itemcode[]" id="itemcode_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.searchCode') ?>" value="<?= esc($item->item_code ?? '') ?>" <?= $readonlyAttr ?> required>

                <?php if (isset($item->pr_item_id)): ?>
                <input type="hidden" class="form-control pritemid" name="pritemid[]" id="pritemid<?= $index + 1 ?>" placeholder="PR item id" value="<?= esc($item->pr_item_id ?? '0') ?>">
                <?php else: ?>
                <input type="hidden" class="form-control pritemid" name="pritemid[]" id="pritemid<?= $index + 1 ?>" placeholder="PR item id" value="0">
                <?php endif ?>

            </div>

                
                <div class="col-md-3 mb-2"> <!-- Changed from col-md-5 to col-md-4 -->
                    <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelDescription') ?>" value="<?= mb_strtoupper(esc($item->item_description ?? '')) ?>" required>                  
                </div>

                <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemunitofmeasure" name="itemunitofmeasure[]" id="itemunitofmeasure_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelUnitOfMeasurementShort2') ?>" value="<?= mb_strtoupper(esc($item->unit_of_measure ?? 'PCS')) ?>" <?= $readonlyAttr ?>>
                </div>

                <div class="col-md-1 mb-2">
                    <input type="text" class="form-control itemquantity changesNo" name="itemquantity[]" id="itemquantity_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelQuantity') ?>" value="<?= esc(intval($item->ordered_qty) ?? '1.00') ?>" min="1" required>
                </div>

                <div class="col-md-1 mb-2">
                    <input type="text" class="form-control itemprice changesNo" name="itemprice[]" id="itemprice_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelUnitPrice') ?>" value="<?= esc($item->unit_price ?? '0.00') ?>" required>
                </div>


                <div class="col-md-2 mb-2">
                    <input readonly type="hidden" class="form-control itemtaxrate" name="itemtaxrate[]" id="itemtaxrate_<?= $index + 1 ?>" placeholder="Tax rate id" value="<?= esc($item->tax_rate ?? '0.15') ?>" readonly>
                    
                    <input readonly type="hidden" class="form-control linetaxamount" name="line_tax_amount[]" id="line_tax_amount_<?= $index + 1 ?>" placeholder="Line tax amount" value="<?= esc($item->line_tax_amount ?? '') ?>" readonly>
                    
                    <input readonly type="hidden" class="form-control itemdefaulttaxrateamount" name="itemdefaulttaxrateamount[]" id="itemdefaulttaxrateamount_<?= $index + 1 ?>" value="<?= esc($item->tax_rate ?? '0.15') ?>" placeholder="Tax rate amount" readonly>

                    <input type="text" class="form-control amount" name="line_total[]" id="amount_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelLineTotal') ?>" value="<?= esc($item->line_total_amount ?? '0.00') ?>" readonly>
                </div>
                <div class="col-md-1 mb-2 d-flex align-items-center justify-content-center">
                    <span name="remove" id="<?= $index + 1 ?>" class="text-danger remove">
                        <span class="fas fa-trash-alt"></span>
                    </span>
                </div>
            </div>
            </span>
        <?php endforeach; ?>
        <?php else: ?>
        <!-- Default row if no items are available -->
        <?php $index = 1; ?>
         <span id="row<?= $index + 1 ?>">

        <div class="row tr_input">

                <div class="col-md-1 mb-2 d-flex align-items-center justify-content-center">
                    <span class="cursor-move text-muted">
                        <span class="fas fa-grip-vertical"></span>
                    </span>
                </div>  
            <div class="col-md-2 mb-2">
                <input type="hidden" class="itemid" name="itemid[]" id="itemid_1" placeholder="Item ID" readonly>
                <input type="hidden" class="pritemid" name="pritemid[]" id="pritemid_1" placeholder="PR item id" value="0">
                <input type="text" class="form-control itemcode" name="itemcode[]" id="itemcode_1" placeholder="<?= lang('Purchasing.searchCode') ?>">
            </div>

            <div class="col-md-3 mb-2">                
                <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_1" placeholder="<?= lang('Purchasing.labelDescription') ?>" required>                
            </div>

            <div class="col-md-1 mb-2">
            <input type="text" class="form-control itemunitofmeasure" name="itemunitofmeasure[]" id="itemunitofmeasure_1" placeholder="<?= lang('Purchasing.labelUnitOfMeasurementShort2') ?>" value="PCS">
            </div>

            <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemquantity changesNo" name="itemquantity[]" id="itemquantity_1" placeholder="<?= lang('Purchasing.labelItemQuantity') ?>" value="1.00" required>
            </div>

            <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemprice changesNo" name="itemprice[]" id="itemprice_1" placeholder="<?= lang('Purchasing.labelUnitPrice') ?>" value="1.00" required>
            </div>


            <div class="col-md-2 mb-2">
            <input type="text" class="form-control amount" name="line_total[]" id="amount_1" placeholder="<?= lang('Purchasing.labelLineTotal') ?>" readonly>

            <input type="hidden" value="0.00" class="form-control linetaxamount" name="line_tax_amount[]" id="line_tax_amount_1" placeholder="Line tax amount" readonly>

            <input type="hidden" class="form-control itemdefaulttaxrateid" name="itemdefaulttaxrateid[]" id="itemdefaulttaxrateid_1" placeholder="Tax rate id" readonly>

            <input type="hidden" class="form-control itemdefaulttaxrateamount" name="itemdefaulttaxrateamount[]" id="itemdefaulttaxrateamount_1" value="0.15" placeholder="Tax rate amount" readonly>

            </div>
            <div class="col-md-1 mb-2">
                <!-- Add buttons or icons for row actions -->
            </div>
        </div>
        </span>
    <?php endif; ?>

<span id="span_item_details"></span>

</div>

    <!-- Add new item button -->
    <div class="mt-3 text-center">
        <button name="addmore" id='addmore' type="button" 
                class="d-inline-flex align-items-center btn btn-light text-decoration-none px-4 rounded-pill">
            <span class="fas fa-plus me-2"></span>
            <?= lang('Purchasing.labelAddItem') ?>
        </button>
    </div>

<!-- Subtotal and Grand total -->
<div class="row mt-3 mb-3 d-nnone">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('Purchasing.subTotal')) ?></span></div>
    <div class="col-md-2">
    <input type="text" id="sub_total_amount" name="sub_total_amount" value="<?= old('sub_total_amount', $record->sub_total_amount ?? '0.00') ?>" class="form-control" placeholder="<?= mb_strtoupper(lang('Purchasing.labelInvoiceSubTotal')) ?>" readonly>
    </div>
</div>
<div class="row mb-3 d-nnone"> 
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('Purchasing.vatPercent')) ?></span></div>
    <div class="col-md-2">
    <input type="text" class="form-control" name="tax_amount" id="tax_amount" value="<?= old('tax_amount', $record->tax_amount ?? '0.001') ?>" placeholder="<?= mb_strtoupper(lang('Purchasing.labelInvoiceVATPercent')) ?>" readonly></div>
    <div class="col-md-4"></div>
    </div>

<div class="row mt-2">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('Purchasing.grandTotal')) ?></span></div>
    <div class="col-md-2">
    <input type="text" id="grand_total_amount" name="grand_total_amount" value="<?= old('grand_total_amount', $record->grand_total_amount ?? '0.00') ?>" class="form-control" placeholder="<?= mb_strtoupper(lang('Purchasing.labelPurchaseOrderTotal')) ?>" readonly>
    </div>
</div>  

<x-button-container>
    <?php if (isset($record->approval_status) && $record->approval_status === 'approved'): ?>
        <!-- Disabled button for approved status -->
        <button type="button" class="btn btn-primary btn-lg px-4 rounded-pill me-3" disabled>
            <i class="fas fa-lock me-2"></i><?= lang('Purchasing.save') ?>
        </button>
    <?php else: ?>
        <!-- Regular button for other statuses -->
        <x-button><?= lang('Purchasing.save') ?></x-button>
    <?php endif; ?>
    
    <a href="<?= $backLink ?>" class="btn btn-light btn-lg text-decoration-none px-4 rounded-pill me-3">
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

<script>
$(document).ready(function () {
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
});
</script>


<!--  -->

<script>
$(document).ready(function () {
  // Variable to store Sortable instance
  let sortableInstance = null;

  // Item autocomplete functionality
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
        $(this).val(ui.item.label);
        var searchTerm = ui.item.code; // selected id to input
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
              //var itemprice = response[0]["itemprice"];
              //var itemquantity = response[0]["itemquantity"];
              //var itemlinetotal = response[0]["line_total"];
              var itemdefaulttaxrateid = response[0]["itemdefaulttaxrateid"];
              var itemdefaulttaxrateamount = response[0]["itemdefaulttaxrateamount"];
              
              //var amount = itemprice * itemquantity;
              document.getElementById("itemid_" + index).value = itemid;
              document.getElementById("itemcode_" + index).value = itemcode;
              document.getElementById("itemdescription_" + index).value = itemdescription;
              //document.getElementById("itemprice_" + index).value = itemprice;
              document.getElementById("itemdefaulttaxrateid_" + index).value = itemdefaulttaxrateid;
              document.getElementById("itemdefaulttaxrateamount_" + index).value = itemdefaulttaxrateamount;
              //document.getElementById("itemquantity_" + index).value = itemquantity;
              //document.getElementById("amount_" + index).value = amount;
              calculateTotal();
            }
          },
        });
        return false;
      },
    });
  });

  // Function to initialize Sortable
  function initSortable() {
    // Find the parent container that holds all rows
    const invoiceItemsContainer = document.getElementById('invoice-items');
    
    if (!invoiceItemsContainer) {
      console.error('invoice-items container not found');
      return;
    }

    // Destroy existing Sortable instance if it exists
    if (sortableInstance) {
      sortableInstance.destroy();
      sortableInstance = null;
    }

    // Get all row spans (both existing and new)
    const allRows = invoiceItemsContainer.querySelectorAll('span[id^="row"]');
    
    if (allRows.length === 0) {
      console.log('No sortable rows found yet');
      return;
    }

    // Create a temporary container for all sortable items
    const sortableContainer = document.createElement('div');
    sortableContainer.id = 'sortable-container';
    sortableContainer.style.cssText = 'display: contents;'; // Makes it transparent in layout
    
    // Move all row spans into this container
    allRows.forEach(row => {
      sortableContainer.appendChild(row);
    });
    
    // Insert the container after the header row
    const headerRow = invoiceItemsContainer.querySelector('.row.pb-2.mb-2');
    if (headerRow && headerRow.nextSibling) {
      invoiceItemsContainer.insertBefore(sortableContainer, headerRow.nextSibling);
    } else if (headerRow) {
      headerRow.parentNode.appendChild(sortableContainer);
    }

    // Initialize Sortable on the new container
    sortableInstance = new Sortable(sortableContainer, {
      handle: '.cursor-move',
      animation: 150,
      ghostClass: 'sortable-ghost',
      chosenClass: 'sortable-chosen',
      dragClass: 'sortable-drag',
      onEnd: function(evt) {
        console.log('Item moved from index', evt.oldIndex, 'to index', evt.newIndex);
        
        // Recalculate totals after reordering
        if (typeof calculateTotal === 'function') {
          calculateTotal();
        }
      }
    });
    
    console.log('Sortable initialized successfully with', allRows.length, 'rows');
  }

  // Add more button functionality
  $("#addmore").click(function () {
    // Get last id - look for all itemdescription inputs
    var allInputs = $(".itemdescription");
    var lastname_id = allInputs.last().attr("id");
    
    var index = 1; // default
    if (lastname_id) {
      var split_id = lastname_id.split("_");
      index = Number(split_id[1]) + 1;
    }

    // Create row with input elements
    var html = "<span id='row" + index + "'><div class='row tr_input'>" +
        "<div class='col-md-1 mb-2 d-flex align-items-center justify-content-center'>" +
        "<span class='cursor-move text-muted'><span class='fas fa-grip-vertical'></span></span>" +
        "</div>" +
        "<div class='form-group col-md-2 mb-2'><input required type='text' placeholder='<?= lang('Purchasing.searchCode') ?>' class='form-control itemcode' name='itemcode[]' id='itemcode_" +
      index +
      "'></div><div class='form-group col-md-3 mb-2'>" +
        "<input required type='text' placeholder='<?= lang('Purchasing.labelDescription') ?>' class='form-control itemdescription' name='itemdescription[]' id='itemdescription_" + index + "'>" +
        "<input type='hidden' class='itemid' name='itemid[]' id='itemid_" + index + "' placeholder='Item ID' readonly><input type='hidden' class='pritemid' name='pritemid[]' id='pritemid_" + index + "' placeholder='PR item id' value='0'>" +
        "</div><div class='form-group col-md-1 mb-2'><input required type='text' placeholder='<?= lang('Purchasing.labelUnitOfMeasurementShort2') ?>' value='PCS' class='form-control itemunitofmeasure' name='itemunitofmeasure[]' id='itemunitofmeasure_" +
      index +
      "'></div><div class='form-group col-md-1 mb-2'>" +
        "<input required type='text' placeholder='<?= lang('Purchasing.labelQuantity') ?>' value='1.00' class='form-control itemquantity changesNo' name='itemquantity[]' id='itemquantity_" + index + "'>" +
        "</div>" +
        "<div class='form-group col-md-1 mb-2'>" +
        "<input required type='text' min='0' placeholder='<?= lang('Purchasing.labelUnitPrice') ?>' class='form-control itemprice changesNo' name='itemprice[]' id='itemprice_" + index + "' value='1.00'>" +
        "</div>" +
        "<div class='form-group col-md-2 mb-2'>" +
        "<input type='text' placeholder='<?= lang('Purchasing.labelLineTotal') ?>' class='form-control amount' name='line_total[]' readonly id='amount_" + index + "'>" +
        "<input readonly type='hidden' value='0.00' class='form-control linetaxamount' name='line_tax_amount[]' id='line_tax_amount_" + index + "' placeholder='Line tax amount'>" +
        "<input type='hidden' placeholder='Tax rate id' class='form-control itemdefaulttaxrateid' name='itemdefaulttaxrateid[]' id='itemdefaulttaxrateid_" + index + "' readonly>" +
        "<input readonly type='hidden' placeholder='Tax rate amount' value='0.15' class='form-control itemdefaulttaxrateamount' name='itemdefaulttaxrateamount[]' id='itemdefaulttaxrateamount_" + index + "'>" +
        "</div>" +
        "<div class='form-group col-md-1 mb-2 d-flex align-items-center justify-content-center'>" +
        "<span name='remove' id=" + index + " class='text-danger remove'><span class='fas fa-trash-alt'></span></span>" +
        "</div>" +
        "</div></span>";
    
    $("#span_item_details").append(html);
    
    // Reinitialize Sortable after adding new row
    setTimeout(function() {
      initSortable();
    }, 50);
  });

  // Remove row functionality
  $(document).on("click", ".remove", function () {
    var row_no = $(this).attr("id");
    $("#row" + row_no).remove();
    calculateTotal();
    
    // Reinitialize Sortable after removing row
    setTimeout(function() {
      initSortable();
    }, 50);
  });

  // Calculate on change
  $(document).on("change keyup blur", ".changesNo", function () {
    id_arr = $(this).attr("id");
    id = id_arr.split("_");
    quantity = $("#itemquantity_" + id[1]).val();
    price = $("#itemprice_" + id[1]).val();
    tax_rate_amount = $("#itemdefaulttaxrateamount_" + id[1]).val();

    if (quantity != "" && price != "" && tax_rate_amount != "")
      $("#amount_" + id[1]).val(
        (parseFloat(price) * parseFloat(quantity)).toFixed(2),
      );

    $("#line_tax_amount_" + id[1]).val(
      (
        parseFloat(price) *
        parseFloat(quantity) *
        parseFloat(tax_rate_amount)
      ).toFixed(2),
    );

    calculateTotal();
  });

  // Calculate total function
  window.calculateTotal = function() {
    let x_total_amount = 0,
        x_total_tax_amount = 0,
        grand_total = 0;

    $(".amount").each(function () {
      let amount = parseFloat($(this).val());
      if (!isNaN(amount)) x_total_amount += amount;
    });

    $(".linetaxamount").each(function () {
      let taxAmount = parseFloat($(this).val());
      if (!isNaN(taxAmount)) x_total_tax_amount += taxAmount;
    });

    $("#sub_total_amount").val(x_total_amount.toFixed(2));
    $("#tax_amount").val(x_total_tax_amount.toFixed(2));
    grand_total = x_total_amount + x_total_tax_amount;
    $("#grand_total_amount").val(grand_total.toFixed(2));
  };

  // Initialize on page load
  setTimeout(function() {
    initSortable();
  }, 200);
});
</script>




<script>

<?php

$today = date('Y-m-d', strtotime("today"));
$startDate = date('Y-m-d', strtotime("-5 years"));
$endDate = date('Y-m-d', strtotime("today"));
$endDateForDueDate = date('Y-m-d', strtotime("+180 days"));

?>

flatpickr("#order_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $startDate ?>",
    maxDate: "<?= $endDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

flatpickr("#expected_delivery_date", {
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