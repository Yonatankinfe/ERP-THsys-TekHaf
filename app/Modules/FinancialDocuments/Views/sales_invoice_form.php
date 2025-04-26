<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<?php $this->endSection() ?>


<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/sales-invoices') ?>"
class="back">&larr;
<?= lang('FinancialDocuments.salesInvoiceTitle') ?></a>
<h2><?= ! is_null($financialDocument->id) ? lang('FinancialDocuments.editSalesInvoice') : lang('FinancialDocuments.newSalesInvoice') ?>
</h2>
</div>
<?php if (is_null($financialDocument->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('salesinvoice-new') ?>" class="btn btn-secondary text-decoration-none px-3 rounded-pill">New</a>
</div>
<?php endif ?>
</div>
</x-page-head>



<div id="hx_response"></div>

<form id="myForm" method="post" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" novalidate>

<?= csrf_field() ?>


    <?php if (! is_null($financialDocument->id)) : ?>
        <input type="hidden" name="id" value="<?= $financialDocument->id ?>">
    <?php endif; ?>


    <?php if (! is_null($financialDocument->hash_id)) : ?>
        <input type="hidden" name="hash_id" value="<?= $financialDocument->hash_id ?>">
    <?php endif; ?>




<input type="hidden"  id="client_id" name="client_id" value="<?= old('client_id', $financialDocument->client_id ?? '') ?>">



<x-admin-box>

    <!-- Billing and Sales Invoice Information -->
    <div class="row mb-3">
        <div class="col-md-6">

                            
                <div class="mb-3 row">
                    <label for="company_name" class="col-md-4 form-label"><?= lang('FinancialDocuments.labelCustomerName') ?></label>
                    <div class="col-md-8">
                       <input type="text" class="form-control" id="company_name" name="company_name" value="<?= !is_null($financialDocument->client_id) ? mb_strtoupper($client->title) : '' ?>" required>  
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="tin" class="col-md-4 form-label"><?= lang('Clients.labelClientTIN') ?></label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="tin" name="tin" value="<?= !is_null($financialDocument->client_id) ? $client->tin : '' ?>">
                    </div>
                </div>
                
                <div class="mb-3 row">
                    <label for="phone" class="col-md-4 form-label"><?= lang('Clients.phone') ?></label>
                    <div class="col-md-8">
                     <input type="tel" class="form-control" id="phone" name="phone" value="<?= !is_null($financialDocument->client_id) ? $client->phone : '' ?>">
                    </div>
                </div>
            
        </div>

        <div class="col-md-3">            



                    <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="issue_date" name="issue_date" placeholder="<?= lang('FinancialDocuments.labelInvoiceDate') ?>" value="<?= old('issue_date', $financialDocument->issue_date ?? '') ?>" readonly>
                    <label for="issue_date"><?= lang('FinancialDocuments.labelSalesInvoiceDate') ?></label>
                    </div>


                    

                    <div class="form-floating d-none">
                    <input type="text" class="form-control" id="sales_agent_id" name="sales_agent_id" placeholder="<?= lang('FinancialDocuments.labelSalesAgent') ?>" readonly>
                    <label for="sales_agent_id"><?= lang('FinancialDocuments.labelSalesAgent') ?></label>
                    </div>


                    

                    <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="fs_number" name="fs_number" placeholder="<?= lang('FinancialDocuments.labelFSNumber') ?>" value="<?= old('fs_number', $financialDocument->fs_number ?? '') ?>" maxlength="10" minlength="10">
                    <label for="fs_number"><?= lang('FinancialDocuments.labelFSNumber') ?></label>
                
                    </div>
               
        </div>

        <div class="col-md-3">
            
            
            

                    <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="<?= lang('FinancialDocuments.labelInvoiceReferenceNumberPlaceholder') ?>" value="<?= old('reference_number', $financialDocument->reference_number ?? $reference_number) ?>" readonly>
                    <label for="reference_number"><?= lang('FinancialDocuments.labelSalesInvoiceReferenceNumberPlaceholder') ?></label>
                    </div>

                    <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="memos" name="memos" placeholder="<?= lang('FinancialDocuments.labelMemo') ?>" value="<?= old('memos', $financialDocument->memos ?? '') ?>">
                    <label for="memos"><?= lang('FinancialDocuments.labelMemo') ?></label>
                    </div>

                    


     
                    <div class="form-floating mb-3">
                    <select class="form-select" id="type" name="type" aria-label="Floating label select example">
                    
                     <?php foreach ($salesTypeOptions as $value => $label): ?>
                    <option value="<?= esc($value) ?>" <?= old('type', $financialDocument->type ?? '') == $value ? 'selected' : '' ?>>
                    <?= esc(mb_strtoupper($label)) ?>
                    </option>
                    <?php endforeach; ?>
                    </select>
                    <label for="type">Sales type</label>
                    </div>

</div>
</div>

</x-admin-box>



<ul class="nav nav-tabs nav-fill" data-bs-toggle="tabs" style="margin-bottom: -2px;">
<li class="nav-item">
<a href="#tabs-general" class="nav-link text-decoration-none active" data-bs-toggle="tab">
General
</a>
</li>


<li class="nav-item">
<a href="#tabs-notes" class="nav-link text-decoration-none" data-bs-toggle="tab">
Notes
</a>
</li>
</ul>


 <x-admin-box>

<div class="tab-content">
<div class="tab-pane active show" id="tabs-general">


<!-- Sales Items -->
<div id="invoice-items">
    <div class="row  pb-2 mb-2 mt-5">
         
        <div class="col-md-3"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemDescription')) ?></label></div>
         <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemQuantity')) ?></label></div>
         <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemUnitPrice2')) ?></label></div>
        <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemLineTotal')) ?></label></div>
        <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelTractor')) ?></label></div>
        
    </div>



<?php if (!empty($items)): ?>
        <?php foreach ($items as $index => $item): ?>
            <span id="row<?= $index + 1 ?>">
            <div class="row tr_input">
                <div class="col-md-3 mb-3">
                    <input type="hidden" class="itemid" name="itemid[]" id="itemid_<?= $index + 1 ?>" value="<?= esc($item['item_id'] ?? '') ?>">
                    <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_<?= $index + 1 ?>" placeholder="<?= lang('FinancialDocuments.labelItemDescription') ?>" value="<?= esc($item['item_description'] ?? '') ?>" required>
                </div>
               
                <div class="col-md-2 mb-3">
                    <input type="text" class="form-control itemquantity changesNo" name="itemquantity[]" id="itemquantity_<?= $index + 1 ?>" placeholder="<?= lang('FinancialDocuments.labelItemQuantity') ?>" value="<?= esc(intval($item['quantity']) ?? '1') ?>" min="1" required>
                </div>

                 <div class="col-md-2 mb-3">
                    <input type="text" class="form-control itemprice changesNo" name="itemprice[]" id="itemprice_<?= $index + 1 ?>" placeholder="<?= lang('FinancialDocuments.labelItemUnitPrice') ?>" value="<?= esc($item['unit_price'] ?? '') ?>" required>
                </div>
                <div class="col-md-2 mb-3">
                    <input type="text" class="form-control amount" name="line_total[]" id="amount_<?= $index + 1 ?>" placeholder="<?= lang('FinancialDocuments.labelItemLineTotal') ?>" value="<?= esc($item['line_amount'] ?? '') ?>" readonly>


                <input readonly type="hidden" class="form-control linetaxamount" name="line_tax_amount[]" id="line_tax_amount_<?= $index + 1 ?>" placeholder="Line tax amount" value="<?= esc($item['line_tax_amount'] ?? '') ?>" readonly>

                <input readonly type="hidden" class="form-control itemdefaulttaxrateid" name="itemdefaulttaxrateid[]" id="itemdefaulttaxrateid_<?= $index + 1 ?>" placeholder="Tax rate id" value="<?= esc($item['tax_rate_id'] ?? '') ?>" readonly>

                <input readonly type="hidden" class="form-control itemdefaulttaxrateamount" name="itemdefaulttaxrateamount[]" id="itemdefaulttaxrateamount_<?= $index + 1 ?>" value="<?= esc($item['tax_rate'] ?? '0.15') ?>" placeholder="Tax rate amount" value="" readonly>

                </div>
                <div class="col-md-2 mb-3">
                      

                <select name="vehicleidentificationid[]" id="vehicleidentificationid_<?= $index + 1 ?>" class="form-control select2" style="width: 100%;">
                <option value="0">Choose...</option>
                <?php foreach ($vehicles as $vehicle) : ?>
                <option value="<?= $vehicle->id ?>" <?= old('vehicle_identification_id', $item['vehicle_identification_id'] ?? '') == $vehicle->id ? 'selected' : '' ?>>
                            <?= $vehicle->chassis_number ?> - <?= $vehicle->engine_number ?> - <?= standardize_name($vehicle->status) ?>
                        </option>
                <?php endforeach; ?>
                </select>

                </div>
                <div class="col-md-1 mb-3">
                    <!-- Add buttons or icons for row actions, like delete -->
                    <span name="remove" id="<?= $index + 1 ?>" class="text-danger remove"><span class="fas fa-trash-alt"></span></span>
                </div>
            </div>
            </span>
        <?php endforeach; ?>
    <?php else: ?>
        <!-- Default row if no items are available -->
        <div class="row tr_input">
            <div class="col-md-3 mb-3">
                <input type="hidden" class="itemid" name="itemid[]" id="itemid_1">
                <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_1" placeholder="<?= lang('FinancialDocuments.labelItemDescription') ?>" required>
            </div>
           
            <div class="col-md-2 mb-3">
                <input type="text" class="form-control itemquantity changesNo" name="itemquantity[]" id="itemquantity_1" placeholder="<?= lang('FinancialDocuments.labelItemQuantity') ?>" value="1" min="1" required>
            </div>

             <div class="col-md-2 mb-3">
                <input type="text" class="form-control itemprice changesNo" name="itemprice[]" id="itemprice_1" placeholder="<?= lang('FinancialDocuments.labelItemUnitPrice') ?>" required>
            </div>
            <div class="col-md-2 mb-3">
                <!-- line_total exclude tax -->
                <input type="text" class="form-control amount" name="line_total[]" id="amount_1" placeholder="<?= lang('FinancialDocuments.labelItemLineTotal') ?>" readonly>

                 <input readonly type="hidden" class="form-control linetaxamount" name="line_tax_amount[]" id="line_tax_amount_1" placeholder="Line tax amount" readonly>

                <input readonly type="hidden" class="form-control itemdefaulttaxrateid" name="itemdefaulttaxrateid[]" id="itemdefaulttaxrateid_1" placeholder="Tax rate id" readonly>

                <input readonly type="hidden" class="form-control itemdefaulttaxrateamount" name="itemdefaulttaxrateamount[]" id="itemdefaulttaxrateamount_1" value="0.15" placeholder="Tax rate amount" readonly>
            </div>
            <div class="col-md-2 mb-3">
                
                <select name="vehicleidentificationid[]" id="vehicleidentificationid_1" class="form-control select2" style="width: 100%;">
                    <option value="0">Choose...</option>
                    <?php foreach ($vehicles as $vehicle) : ?>
                    <option value="<?= $vehicle->id ?>">
                         <?= $vehicle->chassis_number ?> - <?= $vehicle->engine_number ?> - <?= standardize_name($vehicle->status) ?>
                    </option>
                <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-1 mb-3">
        

            </div>
        </div>
    <?php endif; ?>


</div>

<span id="add_more_item"></span>

<!-- Add New Item Button -->
<div class="mt-3 text-center">
    <button name="addmore" id='addmore' class="btn btn-light px-3 rounded-pill" type="button"><span class="fas fa-plus me-2"></span><?= lang('FinancialDocuments.labelAddItem') ?></button>  

</div>

<!-- Subtotal and Grand Total -->
<div class="row mt-3 mb-3">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('FinancialDocuments.labelInvoiceSubTotal')) ?></span></div>
    <div class="col-md-2">
    <input type="text" id="sub_total_amount" name="sub_total_amount" value="<?= old('sub_total_amount', $financialDocument->sub_total_amount ?? '0.00') ?>" class="form-control" placeholder="<?= mb_strtoupper(lang('FinancialDocuments.labelInvoiceSubTotal')) ?>" readonly>
    </div>
</div>
<div class="row mb-3"> 
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('FinancialDocuments.labelInvoiceVATPercent')) ?></span></div>
    <div class="col-md-2">
    <input type="text" class="form-control" name="tax_amount" id="tax_amount" value="<?= old('tax_amount', $financialDocument->tax_amount ?? '0.00') ?>" placeholder="<?= mb_strtoupper(lang('FinancialDocuments.labelInvoiceVATPercent')) ?>"></div>
    <div class="col-md-4"></div>
    </div>

<div class="row mt-2">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('FinancialDocuments.labelInvoiceGrandTotal')) ?></span></div>
    <div class="col-md-2">
    <input type="text" id="grand_total_amount" name="grand_total_amount" value="<?= old('grand_total_amount', $financialDocument->grand_total_amount ?? '0.00') ?>" class="form-control" placeholder="<?= mb_strtoupper(lang('FinancialDocuments.labelInvoiceGrandTotal')) ?>" readonly>
    </div>
</div>    

</div>

<div class="tab-pane" id="tabs-notes">
    <div class="row">
<div class="form-group col-12 col-lg-12">
<label for="notes"
class="form-label"><?= lang('FinancialDocuments.notes') ?></label>
<textarea id="notes" name="notes" class="form-control" rows="8" autocomplete="notes"><?= old('notes', $financialDocument->notes ?? '') ?></textarea>
</div>
</div>
</div>    

</div>


<x-button-container>
<button type="submit" id="saveSalesInvoiceBtn" class="btn btn-primary btn-lg px-4 rounded-pill"><?= lang('FinancialDocuments.save') ?></button>
</x-button-container>

</x-admin-box>

</form>
<?php $this->endSection() ?>


<?php $this->section('scripts') ?>

<?= asset_link('admin/jqueryui/jquery-ui.min.css', 'css') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.js', 'js') ?>
 
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

<?php
//$nextFollowUpDate = date('Y-m-d', strtotime("+30 days"));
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

flatpickr("#valid_until", {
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
    $(document).ready(function () {
        $("#company_name").autocomplete({
            source: function (request, response) {
                $.ajax({
                    url: "<?= $adminLink . 'clientAutocomplete/' ?>",
                    type: "GET",
                    dataType: "json",
                    data: {
                        term: request.term // Send the search term
                    },
                    success: function (data) {
                        response($.map(data, function (item) {
                            return {
                                label: item.value, // Display name
                                value: item.value, // Input value
                                id: item.id,       // Client ID
                                tin: item.tin, 
                                phone: item.phone 
                            };
                        }));
                    }
                });
            },
            minLength: 2, // Minimum characters to start search
            select: function (event, ui) {
                $("#client_name").val(ui.item.value); // Set selected value
                $("#client_id").val(ui.item.id);     // Set hidden client ID
                $("#tin").val(ui.item.tin);
                $("#phone").val(ui.item.phone);
            }
        });
    });
</script>




<script>

    $(document).ready(function () {
  $(document).on("keydown", ".itemdescription", function () {
    var id = this.id;
    var splitid = id.split("_");
    var index = splitid[1];
    $("#" + id).autocomplete({
      source: function (request, response) {
        $.ajax({
          url: "<?= $adminLink . 'itemAutocomplete/' ?>",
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
        var userid = ui.item.value; // selected id to input
        // AJAX
        $.ajax({
          url: "<?= $adminLink . 'itemAutocompleteTwo/' ?>",
          type: "GET",
          data: { userid: userid, request: 2 },
          dataType: "json",
          success: function (response) {
            var len = response.length;
            if (len > 0) {
              var id = response[0]["id"];
              var itemid = response[0]["itemid"];
              var itemdescription = response[0]["itemdescription"];
              var itemprice = response[0]["itemprice"];
              var itemdefaulttaxrateid = response[0]["itemdefaulttaxrateid"];
              var itemdefaulttaxrateamount = response[0]["itemdefaulttaxrateamount"];

              //var itemquantity = response[0]["itemquantity"];
              var itemquantity = 1;
              var amount = itemprice * itemquantity;
              document.getElementById("itemid_" + index).value = itemid;
              document.getElementById("itemdescription_" + index).value =
                itemdescription;
                
              document.getElementById("itemprice_" + index).value = itemprice;

              document.getElementById("itemdefaulttaxrateid_" + index).value = itemdefaulttaxrateid;

              document.getElementById("itemdefaulttaxrateamount_" + index).value = itemdefaulttaxrateamount;

              document.getElementById("itemquantity_" + index).value =
                itemquantity;
              document.getElementById("amount_" + index).value = amount;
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
      "<span id='row" +
      index +
      "'><div class='row tr_input mb-3'><div class='form-group col-md-3'><input type='hidden' placeholder='ITEM ID' class='form-control itemid' name='itemid[]' id='itemid_" +
      index +
      "' ><input required type='text' placeholder='<?= lang('FinancialDocuments.labelItemDescription') ?>' class='form-control itemdescription' name='itemdescription[]' id='itemdescription_" +     
      index +
      "' ></div><div class='form-group col-md-2'><input required type='text' placeholder='<?= lang('FinancialDocuments.labelItemQuantity') ?>' value='1' class='form-control itemquantity changesNo' name='itemquantity[]' id='itemquantity_" +
       index +
      "' ></div><div class='form-group col-md-2'><input required type='text' min='0' placeholder='<?= lang('FinancialDocuments.labelItemUnitPrice') ?>' class='form-control itemprice changesNo' name='itemprice[]' id='itemprice_" +
      index +
      "' ></div><div class='form-group col-md-2'><input type='text' placeholder='<?= lang('FinancialDocuments.labelItemLineTotal') ?>' class='form-control amount' name='line_total[]' readonly id='amount_" +
       index +
      "' > <input readonly type='hidden' class='form-control linetaxamount' name='line_tax_amount[]' id='line_tax_amount_" +
       index +
      "' placeholder='Line tax amount'><input type='hidden' placeholder='Tax rate id' class='form-control itemdefaulttaxrateid' name='itemdefaulttaxrateid[]' id='itemdefaulttaxrateid_" + index + "' readonly><input readonly type='hidden' placeholder='Tax rate amount' value='0.15' class='form-control itemdefaulttaxrateamount' name='itemdefaulttaxrateamount[]' id='itemdefaulttaxrateamount_" + index + "'></div><div class='form-group col-md-2'><select name='vehicleidentificationid[]' id='vehicleidentificationid_" +
       index +
      "' class='form-control select2' style='width: 100%;'><option value='0'>Choose...</option><?php foreach ($vehicles as $vehicle) : ?><option value='<?= $vehicle->id ?>'> <?= $vehicle->chassis_number ?> - <?= $vehicle->engine_number ?> - <?= standardize_name($vehicle->status) ?></option><?php endforeach; ?></select></div>";
    html +=
      "   <div class='form-group col-md-1'><span name='remove' id=" +
      index +
      " class='text-danger remove'><span class='fas fa-trash-alt'></span></span></div></div>";
    $("#add_more_item").append(html);

    $('.select2').select2(); // Trigger Select2 initialization

  });


  // Remove button
  $(document).on("click", ".remove", function () {
    var row_no = $(this).attr("id");
    $("#row" + row_no).remove();
    calculateTotal();
  });



//price change
$(document).on("change keyup blur", ".changesNo", ".select2", function () {
  id_arr = $(this).attr("id");
  id = id_arr.split("_");
  quantity = $("#itemquantity_" + id[1]).val();
  price = $("#itemprice_" + id[1]).val();
  tax_rate_amount = $("#itemdefaulttaxrateamount_" + id[1]).val();

  if (quantity != "" && price != "" && tax_rate_amount != "")
    $("#amount_" + id[1]).val(
      (
        parseFloat(price) *
        parseFloat(quantity)
        
      ).toFixed(2),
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

// Calculate total
function calculateTotal() {
  let x_total_amount = 0, 
      x_total_tax_amount = 0, 
      grand_total = 0;

  // Calculate total amount (subtotal)
  $(".amount").each(function () {
    let amount = parseFloat($(this).val());
    if (!isNaN(amount)) x_total_amount += amount;
  });

  // Calculate total tax amount
  $(".linetaxamount").each(function () {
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


<script>
    
$(document).ready(function() {
    
    $('.select2').select2();
});
</script>

<?php $this->endSection() ?>