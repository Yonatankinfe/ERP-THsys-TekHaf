Please see the code below and I'm getting error like itemquantity_NaN when I click Add item button. I can't trace and please help me.
<?php
use App\Modules\Purchasing\Models\PurchaseRequisitionModel;
$prModel = new PurchaseRequisitionModel();
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>


<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/purchasing/purchase-orders') ?>"
class="back">&larr;
<?= lang('Purchasing.purchaseOrdersTitle') ?></a>

<h2><?= ! is_null($order->id) ? lang('Purchasing.editPurchaseOrderPage') : lang('Purchasing.newPurchaseOrderPage') ?></h2>

</div>

<?php if (is_null($order->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('purchaseorder-new') ?>" class="d-inline-flex align-items-center btn btn-secondary text-decoration-none px-3 rounded-pill"><?= lang('Purchasing.new') ?></a>
</div>
<?php endif; ?>

<?php if (isset($order->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('purchaseorder-show', $order->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('Purchasing.show') ?></a>
</div>
<?php endif ?>

</div>
</x-page-head>

<div id="hx_response"></div>

<form id="myForm" method="POST" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" novalidate>

<?= csrf_field() ?>

<?php if (! is_null($order->id)) : ?>
    <input type="hidden" name="id" value="<?= $order->id ?>">
<?php endif; ?>


<?php if (! is_null($order->hash_id)) : ?>
    <input type="hidden" name="hash_id" id="hash_id" value="<?= $order->hash_id ?>">
<?php endif; ?>

<x-admin-box>

<div class="row">               
<div class="col-md-6">
                        
    <div class="mb-2 row">
        <label for="supplier_name" class="col-md-4 form-label"><?= lang('Purchasing.labelSupplier') ?></label>
        <div class="col-md-8">
       
        <input type="text" class="form-control" id="supplier_name" name="supplier_name" value="<?= !is_null($order->supplier_id) ? mb_strtoupper($supplier->name) : '' ?>" required autocomplete="off">     
        <input type="hidden"  id="supplier_id" name="supplier_id" value="<?= old('supplier_id', $order->supplier_id ?? '') ?>">         
        </div>
    </div>

    <div class="mb-2 row">
        <label for="supplier_tin" class="col-md-4 form-label"><?= lang('Purchasing.labelTin') ?></label>
        <div class="col-md-8">
        <input type="text" class="form-control" id="supplier_tin" name="supplier_tin" value="<?= !is_null($order->supplier_id) ? $supplier->tin : '' ?>">
        </div>
    </div>
    
    <div class="mb-3 row">
        <label for="supplier_phone" class="col-md-4 form-label"><?= lang('Purchasing.labelMobilePhone') ?></label>
        <div class="col-md-8">
        <input type="tel" class="form-control" id="supplier_phone" name="supplier_phone" value="<?= !is_null($order->supplier_id) ? $supplier->phone : '' ?>">
        <a class="btn btn-sm text-danger text-decoration-none mt-1" 
    hx-get="<?= url_to('new-supplier', $order->hash_id) ?>" 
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
<input type="text" class="form-control" id="order_date" name="order_date" placeholder="<?= lang('Purchasing.labelDate') ?>" value="<?= old('order_date', $order->order_date ?? $today) ?>" readonly>
<label for="order_date"><?= lang('Purchasing.labelDate') ?></label>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="expected_delivery_date" name="expected_delivery_date" placeholder="<?= lang('Purchasing.labelDeliveryDate') ?>" value="<?= old('expected_delivery_date', $order->expected_delivery_date ?? '') ?>" readonly>
<label for="expected_delivery_date"><?= lang('Purchasing.labelDeliveryDate') ?></label>
</div> 

</div>   

<div class="col-md-3">

<div class="form-floating mb-3">
<input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="<?= lang('Purchasing.labelOrderNumber') ?>" value="<?= old('reference_number', $order->reference_number ?? $referenceNumber) ?>" readonly>
<label for="reference_number"><?= lang('Purchasing.labelOrderNumber') ?></label>
</div>


<div class="mb-3">
<label for="purchase_requisition_id" class="form-text-label"><?= lang('Purchasing.labelPurchaseRequisitionNumberShort') ?></label>

<input type="text" class="form-control" id="pr_number" name="pr_number" placeholder="<?= lang('Purchasing.labelPurchaseRequisitionNumber') ?>" value="<?= esc($prModel->getReferenceNumberById($order->purchase_requisition_id)) ?>" readonly>

<select class="form-select d-none" id="purchase_requisition_id" name="purchase_requisition_id">

<?php foreach ($requisitions as $id => $reference_number): ?>
<option value="<?= esc($id) ?>" <?= isset($order->purchase_requisition_id) && $order->purchase_requisition_id == esc($id) ? 'selected' : '' ?>>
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
    <option value="raw_material" <?= isset($order->item_type) && $order->item_type == 'raw_material' ? 'selected' : '' ?>>Raw Material</option>
    <option value="finished_good" <?= isset($order->item_type) && $order->item_type == 'finished_good' ? 'selected' : '' ?>>Finished Goods</option>
    <option value="consumable" <?= isset($order->item_type) && $order->item_type == 'consumable' ? 'selected' : '' ?>>Consumable</option>
    <option value="equipment" <?= isset($order->item_type) && $order->item_type == 'equipment' ? 'selected' : '' ?>>Equipment</option>
    <option value="service" <?= isset($order->item_type) && $order->item_type == 'service' ? 'selected' : '' ?>>Service</option>
</select>

</div>
</div>

<div class="col-sm-3">

<div class="form-group">
<label for="terms" class="form-label"><?= lang('Purchasing.labelTerms') ?></label>
<input type="text" class="form-control" id="terms" name="terms" placeholder="<?= lang('Purchasing.labelTerms') ?>" value="<?= old('terms', $order->terms ?? '') ?>">
</div>

</div>


<!-- Add this after the item type and terms fields -->
<div class="col-sm-6">
    <?php if (isset($order->approval_status) && $order->approval_status !== 'draft'): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <?= lang('Purchasing.itemsLockedMessage') ?> 
            <strong><?= mb_strtoupper($order->approval_status) ?></strong>
        </div>
    <?php endif; ?>
</div>

</div>

<x-admin-box>
<div id="purchase-order-items">
<div class="row pb-2 mb-2">
<div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.labelCode') ?></label></div>
<div class="col-md-4"><label class="form-label text-uppercase"><?= lang('Purchasing.labelDescription') ?></label></div>
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelMaterialUM') ?></label></div>
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelQuantity') ?></label></div>
<div class="col-md-1"><label class="form-label text-uppercase"><?= lang('Purchasing.labelUnitPrice') ?></label></div>
<div class="col-md-2"><label class="form-label text-uppercase"><?= lang('Purchasing.labelLineTotal') ?></label></div>
</div>

        <?php 
            $isEditable = !isset($order->approval_status) || $order->approval_status === 'draft';
            $readonlyAttr = $isEditable ? '' : 'readonly';
            $disabledAttr = $isEditable ? '' : 'disabled';
        ?>    

        <?php if (!empty($items)): ?>
        <?php foreach ($items as $index => $item): ?>
            
            <span id="row<?= $index + 1 ?>">

            <div class="row tr_input">

                
            <div class="col-md-2 mb-2">
                <input type="hidden" class="itemid" name="itemid[]" id="itemid_<?= $index + 1 ?>" value="<?= esc($item->item_id ?? '') ?>" placeholder="Item ID" readonly>
                <input type="text" class="form-control itemcode" name="itemcode[]" id="itemcode_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelCode') ?>" value="<?= esc($item->item_code ?? '') ?>" <?= $readonlyAttr ?> required>

                <?php if (isset($item->pr_item_id)): ?>
                <input type="hidden" class="form-control pritemid" name="pritemid[]" id="pritemid<?= $index + 1 ?>" placeholder="PR item id" value="<?= esc($item->pr_item_id ?? '0') ?>">
                <?php else: ?>
                <input type="hidden" class="form-control pritemid" name="pritemid[]" id="pritemid<?= $index + 1 ?>" placeholder="PR item id" value="0">
                <?php endif ?>

            </div>

                <div class="col-md-4 mb-2">                    
                <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialDescription') ?>" value="<?= esc($item->item_description ?? '') ?>" <?= $readonlyAttr ?> required>
                    
                    <!-- Add after item description field -->
                    <div class="col-md-12 mb-2">
                        <?php if (isset($item->pr_item_id)): ?>
                            <small class="text-muted">
                                <i class="fas fa-link"></i> 
                                <?= lang('Purchasing.linkedToPR') ?>: 
                                <?= esc($item->pr_item_id ?? 'N/A') ?>
                                
                            </small>
                        <?php endif; ?>
                    </div>                               
                </div>
                <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemunitofmeasure" name="itemunitofmeasure[]" id="itemunitofmeasure_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialUM') ?>" value="<?= esc($item->unit_of_measure ?? '') ?>" <?= $readonlyAttr ?>>
                </div>
                <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemquantity changesNo" name="itemquantity[]" id="itemquantity_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelQuantity') ?>" value="<?= esc(intval($item->ordered_qty) ?? '1') ?>" min="1" <?= $readonlyAttr ?> required>
                </div>

                <div class="col-md-1 mb-2">
                <input type="text" class="form-control itemunitprice changesNo" name="itemunitprice[]" id="itemunitprice_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelUnitPrice') ?>" value="<?= esc($item->unit_price) ?? '1.00' ?>" min="1" <?= $readonlyAttr ?> required>
                </div>  

                <div class="col-md-2 mb-2">
                <input readonly type="text" class="form-control itemtaxrate" name="itemtaxrate[]" id="itemtaxrate<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.taxRate') ?>" value="<?= esc($item->tax_rate ?? '0.15') ?>" readonly>

                <input readonly type="text" class="form-control itemlinetaxamount" name="itemlinetaxamount[]" id="itemlinetaxamount<?= $index + 1 ?>" placeholder="Line tax amount" value="<?= esc($item->line_tax_amount ?? '') ?>" readonly>

                <input type="text" class="form-control itemlinetotal" name="itemlinetotal[]" id="itemlinetotal_<?= $index + 1 ?>" placeholder="<?= lang('Purchasing.labelLineTotal') ?>" value="<?= esc($item->line_total_amount) ?? '0.00' ?>" readonly>                             
                </div>


                <div class="col-md-1 mb-2">
                    <?php if ($isEditable): ?>
                        <span name="remove" id="<?= $index + 1 ?>" class="text-danger remove">
                            <span class="fas fa-trash-alt"></span>
                        </span>
                    <?php else: ?>
                        <span class="text-muted"><i class="fas fa-lock"></i></span>
                    <?php endif; ?>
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
                <input type="text" class="form-control itemquantity changesNo" name="itemquantity[]" id="itemquantity_1" placeholder="<?= lang('Purchasing.labelQuantity') ?>" value="1" min="1" required>
            </div>     

            <div class="col-md-1 mb-2">
             <input type="text" class="form-control itemunitprice changesNo" name="itemunitprice[]" id="itemunitprice_1" placeholder="<?= lang('Purchasing.labelUnitPrice') ?>" value="1.00" required>
            </div>        

            <div class="col-md-2 mb-2">
            <input type="hidden" class="form-control itemtaxrate" name="itemtaxrate[]" id="itemtaxrate_1" value="0.15" placeholder="<?= lang('Purchasing.taxRate') ?>" readonly>
            <input type="text" class="form-control itemlinetaxamount" name="itemlinetaxamount[]" id="itemlinetaxamount_1" placeholder="<?= lang('Purchasing.lineTaxAmount') ?>" readonly>
            <input type="text" class="form-control itemlinetotal" name="itemlinetotal[]" id="itemlinetotal_1" placeholder="<?= lang('Purchasing.lineTotal') ?>" readonly>
            </div>
            <div class="col-md-1 mb-2"> </div>
        </div>

    <?php endif; ?>            

</div>

<span id="order_item_details"></span>


    <!-- Add new item button -->
    <?php if ($isEditable): ?>
    <div class="mt-3 text-center">
        <button name="addmore" id='addmore' type="button" 
                class="d-inline-flex align-items-center btn btn-light text-decoration-none px-4 rounded-pill">
            <span class="fas fa-plus me-2"></span>
            <?= lang('Purchasing.labelAddItem') ?>
        </button>
    </div>
    <?php else: ?>
    <div class="mt-3 text-center text-muted">
        <i class="fas fa-lock me-2"></i>
        <?= lang('Purchasing.itemsLocked') ?>
    </div>
    <?php endif; ?>    




<!-- Subtotal and Grand total -->
<div class="row mt-3 mb-3 d-nnone">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('Purchasing.subTotal')) ?></span></div>
    <div class="col-md-2">
    <input type="text" id="sub_total_amount" name="sub_total_amount" value="<?= old('sub_total_amount', $order->sub_total_amount ?? '0.00') ?>" class="form-control" placeholder="<?= mb_strtoupper(lang('Purchasing.labelInvoiceSubTotal')) ?>" readonly>
    </div>
</div>
<div class="row mb-3 d-nnone"> 
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('Purchasing.vatPercent')) ?></span></div>
    <div class="col-md-2">
    <input type="text" class="form-control" name="tax_amount" id="tax_amount" value="<?= old('tax_amount', $order->tax_amount ?? '0.00') ?>" placeholder="<?= mb_strtoupper(lang('Purchasing.labelInvoiceVATPercent')) ?>" readonly></div>
    <div class="col-md-4"></div>
    </div>

<div class="row mt-2">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('Purchasing.grandTotal')) ?></span></div>
    <div class="col-md-2">
    <input type="text" id="grand_total_amount" name="grand_total_amount" value="<?= old('grand_total_amount', $order->grand_total_amount ?? '0.00') ?>" class="form-control" placeholder="<?= mb_strtoupper(lang('Purchasing.labelPurchaseOrderTotal')) ?>" readonly>
    </div>
</div>  



<x-button-container>

    <x-button><?= lang('Purchasing.save') ?></x-button>

    <a href="<?= site_url(ADMIN_AREA . '/purchasing/purchase-orders') ?>" class="btn btn-light btn-lg text-decoration-none px-4 rounded-pill me-3"><?= lang('Purchasing.cancel') ?></a>
    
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



<script>

    $(document).ready(function () {


    const isDraft = <?= json_encode($isEditable) ?>;
    
    if (!isDraft) {
        // Disable autocomplete for non-draft orders
        $(".itemcode").each(function() {
            $(this).autocomplete("disable");
        });
        
        // Disable all item-related inputs
        $(".itemcode, .itemdescription, .itemunitofmeasure, .itemquantity, .itemunitprice").prop('readonly', true);
        
        // Hide remove buttons
        $(".remove").hide();
        
        // Disable add more button
        $("#addmore").prop('disabled', true).hide();
        
        // Disable calculation changes
        $(".changesNo").off('change keyup blur');
    }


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
            var itemtaxrate = response[0]["itemtaxrate"];
           
            var itemprice = 1;
            var itemquantity = 1;
            var itemlinetaxamount = itemprice * itemquantity * itemtaxrate;
            var itemlinetotal = itemprice * itemquantity;

            document.getElementById("itemid_" + index).value = itemid;
            document.getElementById("itemcode_" + index).value = itemcode;
            document.getElementById("itemdescription_" + index).value = itemdescription;             
            document.getElementById("itemunitofmeasure_" + index).value = itemunitofmeasure;
            document.getElementById("itemtaxrate_" + index).value = itemtaxrate;
            document.getElementById("itemlinetaxamount_" + index).value = itemlinetaxamount;
            calculateTotal();
            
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
      "<span id='row" + index + "'><div class='row tr_input'><div class='form-group col-md-2 mb-2'><input type='hidden' placeholder='ITEM ID' class='form-control itemid' name='itemid[]'  id='itemid_" +
      index +
      "'><input required type='text' placeholder='<?= lang('Purchasing.labelMaterialCode') ?>' class='form-control itemcode' name='itemcode[]' id='itemcode_" +
      index +
      "'></div><div class='form-group col-md-4 mb-2'><input required type='text' placeholder='<?= lang('Purchasing.labelMaterialDescription') ?>' class='form-control itemdescription' name='itemdescription[]' id='itemdescription_" +      
      index +
      "' ></div><div class='form-group col-md-1 mb-2'><input required type='text' placeholder='<?= lang('Purchasing.labelUnitOfMeasurementShort') ?>' value='' class='form-control itemunitofmeasure' name='itemunitofmeasure[]' id='itemunitofmeasure_" +
      index +
      "'></div><div class='form-group col-md-1 mb-2'><input required type='text' placeholder='<?= lang('Purchasing.labelQuantity') ?>' value='1' class='form-control itemquantity changesNo' name='itemquantity[]' id='itemquantity_" +
      index +
      "'></div><div class='form-group col-md-1 mb-2'><input required type='text' placeholder='<?= lang('Purchasing.labelUnitPrice') ?>' value='1.00' class='form-control itemunitprice changesNo' name='itemunitprice[]' id='itemunitprice_" +
      index +
      "'></div><div class='form-group col-md-2 mb-2'><input type='text' placeholder='Tax rate' value='0.15' class='form-control itemtaxrate' name='itemtaxrate[]' id='itemtaxrate_" + index + "'><input type='text' value='0.00' class='form-control itemlinetaxamount' name='itemlinetaxamount[]' id='itemlinetaxamount_" + index + "' placeholder='Line tax amount'><input type='text' placeholder='<?= lang('Purchasing.labelLineTotal') ?>' value='' class='form-control itemlinetotal' name='itemlinetotal[]' id='itemlinetotal_" +
      index +
      "'></div>";
    html +=
      " <div class='form-group col-md-1 mb-2'><span name='remove' id=" +
      index +
      " class='text-danger remove'><span class='fas fa-trash-alt'></span></span></div></div>";
    $("#order_item_details").append(html);
  });


$(document).on("click", ".remove", function () {
  var row_no = $(this).attr("id");
  $("#row" + row_no).remove();
    calculateTotal();
  
});


    //price change
    $(document).on("change keyup blur", ".changesNo", ".select2", function () {
      id_arr = $(this).attr("id");
      id = id_arr.split("_");

      var quantity = $("#itemquantity_" + id[1]).val();
      var price = $("#itemunitprice_" + id[1]).val();
      var taxrateamount = $("#itemtaxrate_" + id[1]).val();      

      if (quantity != "" && price != "")
        $("#itemlinetotal_" + id[1]).val(
          (
            parseFloat(price) *
            parseFloat(quantity)
            
          ).toFixed(2),
        );



    calculateTotal();

    });

// Calculate total
function calculateTotal() {
  let x_total_amount = 0, 
      x_total_tax_amount = 0, 
      grand_total = 0;

  // Calculate total amount (subtotal)
  $(".itemlinetotal").each(function () {
    let amount = parseFloat($(this).val());
    if (!isNaN(amount)) x_total_amount += amount;
  });

  // Calculate total tax amount
  $(".itemlinetaxamount").each(function () {
    let taxAmount = parseFloat($(this).val());
    if (!isNaN(taxAmount)) x_total_tax_amount += taxAmount;
  });

  // Update the sub_total_amount field
  $("#sub_total_amount").val(x_total_amount.toFixed(2));

  // Update the tax_total_amount field
  $("#tax_amount").val(x_total_tax_amount.toFixed(2));

  // Calculate grand total (subtotal + tax)
  grand_total = x_total_amount + x_total_tax_amount;

  // Update the grand_total_amount field
  $("#grand_total_amount").val(grand_total.toFixed(2));
}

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