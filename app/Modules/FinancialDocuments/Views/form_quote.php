<?php $this->extend('master') ?>
<?php $this->section('main') ?>



<x-page-head>
<a href="<?= site_url(ADMIN_AREA . '/proformas') ?>"
class="back">&larr;
<?= lang('FinancialDocuments.quoteTitle') ?></a>
<h2><?= ! is_null($financialDocument->id) ? lang('FinancialDocuments.editQuote') : lang('FinancialDocuments.newQuote') ?>
</h2>
</x-page-head>
<?php if (isset($financialDocument) && $financialDocument->deleted_at !== null) : ?>
<div class="alert danger">
<?= lang('FinancialDocuments.itemWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($financialDocument->deleted_at)->humanize() ?>.
<a
href="<?= url_to('recycler-restore', 'proformas', $financialDocument->id) ?>"><?= lang('FinancialDocuments.restoreQuote')?></a>
</div>
<?php endif; ?>


<div id="hx_response"></div>

<form method="post" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" hx-disabled-elt="find input[type='submit']">

<x-admin-box>

    <!-- Billing and Quote Information -->
    <div class="row mb-3">
        <div class="col-md-6">

                            
                <div class="mb-3 row">
                    <label for="company_name" class="col-md-4 form-label"><?= lang('Clients.labelClientNameOrPerson') ?></label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="company_name" name="company_name" placeholder="<?= lang('Clients.labelClientNameOrPerson') ?>">
                    <input type="hidden"  id="client_id" name="client_id" class="form-control" value="" autocomplete="off">

                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="tin" class="col-md-4 form-label"><?= lang('Clients.labelClientTIN') ?></label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="tin" placeholder="<?= lang('Clients.labelClientTIN') ?>">
                    </div>
                </div>
                
                <div class="mb-3 row">
                    <label for="phone" class="col-md-4 form-label"><?= lang('Clients.labelClientCellPhone') ?></label>
                    <div class="col-md-8">
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="<?= lang('Clients.labelClientCellPhone') ?>">
                    </div>
                </div>
            
        </div>

        <div class="col-md-3">              



        <div class="form-floating mb-3">
        <input type="text" class="form-control" id="issue_date" name="issue_date" placeholder="<?= lang('FinancialDocuments.labelQuoteDate') ?>" readonly>
        <label for="issue_date"><?= lang('FinancialDocuments.labelQuoteDate') ?></label>
        </div>


         <div class="form-floating mb-3">
        <input type="text" class="form-control" id="valid_until" name="valid_until" placeholder="<?= lang('FinancialDocuments.labelQuoteValidUntil') ?>" readonly>
        <label for="valid_until"><?= lang('FinancialDocuments.labelQuoteValidUntil') ?></label>
        </div>

        <div class="form-floating d-none">
        <input type="text" class="form-control" id="sales_agent_id" name="sales_agent_id" placeholder="<?= lang('FinancialDocuments.labelSalesAgent') ?>" readonly>
        <label for="sales_agent_id"><?= lang('FinancialDocuments.labelSalesAgent') ?></label>
        </div>              


                 

        </div>

        <div class="col-md-3">

        <div class="form-floating mb-3">
        <input type="text" class="form-control" id="reference_number" placeholder="<?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?>">
        <label for="reference_number"><?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?></label>
        </div>


        </div>

    </div>

    </x-admin-box>


    <x-admin-box>
        <!-- Quote Items -->


    <div class="row">      
    <div class="form-group col-md-2 mb-2">
    <label class="form-label"><?= lang('FinancialDocuments.labelItemCode') ?></label>
    </div>
    <div class="form-group col-md-4 mb-2">
    <label class="form-label"><?= lang('FinancialDocuments.labelItemDescription') ?></label>
    </div>
    <div class="form-group col-md-2 mb-2">
    <label class="form-label"><?= lang('FinancialDocuments.labelItemUnitPrice') ?></label>
    </div>
    <div class="form-group col-md-1 mb-2">
    <label class="form-label"><?= lang('FinancialDocuments.labelItemQuantity') ?></label>
    </div>
    <div class="form-group col-md-2 mb-2">
    <label class="form-label"><?= lang('FinancialDocuments.labelItemLineTotal') ?></label>
    </div>
    </div>
    <div class='row tr_input'>
    <div class="form-group col-md-2 mb-3">
    <input type='text' required class='form-control itemcode changesNumber' id='item_code_1' name="itemcode_1" placeholder='Item code'>  
    </div>
    <div class="form-group col-md-4 mb-3">
    <input type='hidden' name="itemid[]" placeholder="Item id" class='form-control itemid'>
    <input type='text' name="itemdescription[]"  placeholder="Description" class='form-control itemdescription' id='itemdescription_1' required>
    </div>
    <div class="form-group col-md-2 mb-3">
    <input type="text" placeholder="Unit price" class='form-control itemunitprice changesNumber' name="itemunitprice[]" id='itemunitprice_1' autocomplete="off" required>
    </div>
    <div class="form-group col-md-1 mb-3">
    <input type="text" value="1" placeholder="Quantity" class='form-control itemquantity changesNumber' name="itemquantity[]" id='itemquantity_1' autocomplete="off" required>
    </div>
    <div class="form-group col-md-2 mb-3">
    <input readonly="true" type='text' placeholder="Line total" class='form-control itemlinetotal' name="itemlinetotal[]" id='itemlinetotal_1' autocomplete="off">
    </div>
    <div class="form-group col-md-1"><button type="button"  name="add_more" id='add_more' class="btn btn-outline-secondary btn-sm"><span class="fas fa-plus"></span></button></div>
    </div>
    <!-- add_more -->
    <span id="span_financial_document_items"></span>
    <div class="row mb-3"> 
    <div class="col-md-7"> </div>
    <div class="col-md-2"><span>Sub total</span></div>
    <div class="col-md-2"><input readonly="true" type="text" class="form-control" name="sub_total_amount" id="sub_total_amount" value="0.00" placeholder="SUB TOTAL"></div>
    <div class="col-md-4"></div>
    </div>
    <div class="row mb-3"> 
    <div class="col-md-7"></div>
    <div class="col-md-2"><span>VAT - 15%</span></div>
    <div class="col-md-2"><input readonly="true" type="text" class="form-control" name="tax_amount" id="tax_amount" value="0.00" placeholder="VAT - 15%"></div>
    <div class="col-md-4"></div>
    </div>
    <div class="row"> 
    <div class="col-md-7"></div>
    <div class="col-md-2"><span>Grand total</span></div>
    <div class="col-md-2"><input readonly="true" class="form-control" name="grand_total_amount" id="grand_total_amount"  value="0.00" placeholder="GRAND TOTAL" ></div>
    <div class="col-md-4"></div>
    </div>

    </x-admin-box>


    <x-admin-box>


 <div class="row">
      <div class="col-sm-8">



                  <div class="row mb-3">
                    <label for="offer_validity" class="col-md-4 form-label">III. OFFER VALIDITY</label>
                    <div class="col-md-8">
                        <select class="form-select" aria-label="Payment method" id="offer_validity" name="offer_validity" required>
                    <option value="">Select offer validity</option>
                    <option value="7">7 days</option>
                    <option value="15">15 days</option>
                    <option value="30">30 days</option>
                    <option value="60">60 days</option>
                    <option value="from_stock">From stock</option>
                        </select>

                    </div>
                </div>
                <div class="row mb-3">
                    <label for="delivery_time" class="col-md-4 form-label">IV. DELIVERY TIME</label>
                    <div class="col-md-8">
                    <select class="form-select" id="delivery_time" name="delivery_time" required>
                    <option value="">Select delivery time</option>
                    <option value="1-2 days">1-2 days</option>
                    <option value="2-3 days">2-3 days</option>
                    <option value="3-5 days">3-5 days</option>
                    <option value="5-7 days">5-7 days</option>
                    <option value="7-10 days">7-10 days</option>
                    <option value="10-14 days">10-14 days</option>
                    <option value="2-4 weeks">2-4 weeks</option>
                    
                    </select>
                    </div>
                </div>

                  <div class="row mb-3">
                    <label for="payment_method" class="col-md-4 form-label">V. PAYMENT METHOD</label>
                    <div class="col-md-8">
                        <select class="form-select" aria-label="Payment method" id="payment_method" name="payment_method">
                        <option value="bank_transfer">Bank transfer</option>
                        <option value="cash">Cash</option>
                        <option value="check">Check</option>
                        <option value="online_payment">Online payment</option>
                        <option value="other">Other</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="warranty_period" class="col-md-4 form-label">VI. WARRANTY PERIOD</label>
                    <div class="col-md-8">
                    <select class="form-select" id="warranty_period" name="warranty_period">
                    <option value="">Select warranty period</option>
                    <option value="none">No warranty</option>
                    <option value="3_months">3 months</option>
                    <option value="6_months">6 months</option>
                    <option value="1_year">1 year</option>
                    <option value="2_years_or_2000_hr">2 years or 2000Hr (which comes first)</option>
                    
                    </select>
                    </div>
                </div>


                 <div class="row mb-3">
                    <label for="after_sales_service_text" class="col-md-4 form-label">VII. AFTER SALES SERVICE</label>
                    <div class="col-md-8">
                    <textarea class="form-control" id="after_sales_service_text" name="after_sales_service_text" rows="2"></textarea>
                    </div>
                </div>


                 <div class="row mb-3">
                    <label for="training_text" class="col-md-4 form-label">VIII. TRAINING</label>
                    <div class="col-md-8">
                      <textarea class="form-control" id="training_text" name="training_text" rows="2"></textarea>
                    </div>
                </div>

</div>
</div>




<div id="invoice-items">
    <div class="row border-bottom pb-2 mb-2">
        <div class="col-md-4"><strong>Item Name</strong></div>
        <div class="col-md-2"><strong>Quantity</strong></div>
        <div class="col-md-2"><strong>Unit Price</strong></div>
        <div class="col-md-2"><strong>Line Total</strong></div>
        <div class="col-md-2"><strong>Action</strong></div>
    </div>

    <!-- Initial Row -->
    <div class="row item-row">
        <div class="col-md-4">
            <input type="text" class="form-control item-name" placeholder="Search Item">
            <input type="hidden" class="item-id">
        </div>
        <div class="col-md-2">
            <input type="number" class="form-control quantity" value="1" min="1">
        </div>
        <div class="col-md-2">
            <input type="text" class="form-control unit-price" readonly>
        </div>
        <div class="col-md-2">
            <input type="text" class="form-control line-total" readonly>
        </div>
        <div class="col-md-2">
            <button class="btn btn-danger btn-sm remove-row">Remove</button>
        </div>
    </div>
</div>

<!-- Add New Item Button -->
<div class="mt-3">
    <button id="add-row" class="btn btn-primary btn-sm">Add Item</button>
</div>

<!-- Subtotal and Grand Total -->
<div class="row mt-3">
    <div class="col-md-6"></div>
    <div class="col-md-3"><strong>Subtotal:</strong></div>
    <div class="col-md-3">
        <input type="text" id="subtotal" class="form-control" readonly>
    </div>
</div>
<div class="row mt-2">
    <div class="col-md-6"></div>
    <div class="col-md-3"><strong>Grand Total:</strong></div>
    <div class="col-md-3">
        <input type="text" id="grand-total" class="form-control" readonly>
    </div>
</div>





<x-button-container>
<x-button>Save invoice</x-button>
</x-button-container>

</x-admin-box>


</form>


<?php $this->endSection() ?>


<?php $this->section('scripts') ?>

<?= asset_link('admin/jqueryui/jquery-ui.min.css', 'css') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.js', 'js') ?>
 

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
        $("#itemcodeold").autocomplete({
            source: function (request, response) {
                $.ajax({
                    url: "<?= $adminLink . 'itemAutocomplete' ?>",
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
  $(document).on("keydown", ".itemcodeold", function () {
    var id = this.id;
    var splitid = id.split("_");
    var index = splitid[1];
    $("#" + id).autocomplete({
      source: function (request, response) {
        $.ajax({
          url: "<?= $adminLink . 'itemAutocomplete' ?>",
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
          url: "<?= $adminLink . 'itemAutocompleteTwo' ?>",
          type: "GET",
          data: { userid: userid, request: 2 },
          dataType: "json",
          success: function (response) {
            var len = response.length;
            if (len > 0) {
              var id = response[0]["id"];
              var itemid = response[0]["itemid"];
              var itemdescription = response[0]["itemdescription"];
              var itemunitprice = response[0]["itemunitprice"];
              var itemquantity = response[0]["itemquantity"];
              var amount = itemunitprice * itemquantity;
              document.getElementById("itemid_" + index).value = itemid;
              document.getElementById("itemdescription_" + index).value =
                itemdescription;
              document.getElementById("itemunitprice_" + index).value =
                itemunitprice;
              document.getElementById("itemquantity_" + index).value =
                itemquantity;
              document.getElementById("itemlinetotal_" + index).value = amount;
              calculateTotal();
            }
          },
        });
        return false;
      },
    });
  });
  // Add more
  $("#add_more").click(function () {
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
      "'><div class='row tr_input mb-3'><div class='form-group col-md-2'><input required placeholder='Item code' type='text' class='form-control itemcode changesNumber' id='itemcode_" +
      index +
      "'></div><div class='form-group col-md-4'><input type='hidden' placeholder='ITEM ID' class='form-control itemid' name='itemid[]'  id='itemid_" +
      index +
      "' ><input required type='text' placeholder='Description' class='form-control itemdescription' name='itemdescription[]' id='itemdescription_" +
      index +
      "' ></div><div class='form-group col-md-2'><input required type='text' placeholder='Unit price' class='form-control itemunitprice changesNumber' name='itemunitprice[]' id='itemunitprice_" +
      index +
      "' ></div><div class='form-group col-md-1'><input required type='text' placeholder='Quantity' value='1' class='form-control itemquantity changesNumber' name='itemquantity[]' id='itemquantity_" +
      index +
      "' ></div><div class='form-group col-md-2'><input type='text' placeholder='Line total' class='form-control itemlinetotal' name='itemlinetotal[]' readonly id='itemlinetotal_" +
      index +
      "' ></div>";
    html +=
      " <div class='form-group col-md-1'><button type='button' name='remove' id=" +
      index +
      " class='btn btn-outline-danger btn-sm remove'><span class='fa fa-minus'></span></button></div></div>";

    $("#span_financial_document_items").append(html);
  });
  $(document).on("click", ".remove", function () {
    var row_no = $(this).attr("id");
    $("#row" + row_no).remove();
    calculateTotal();
  });
  //price change
  $(document).on("change keyup blur", ".changesNumber", function () {
    id_arr = $(this).attr("id");
    id = id_arr.split("_");
    quantity = $("#itemquantity_" + id[1]).val();
    price = $("#itemunitprice_" + id[1]).val();
    if (quantity != "" && price != "")
      $("#itemlinetotal_" + id[1]).val(
        (parseFloat(price) * parseFloat(quantity)).toFixed(2),
      );
    calculateTotal();
  });

  function calculateTotal() {
    sub_total_amount = 0;
    amount = 0;
    $(".itemlinetotal").each(function () {
      if ($(this).val() != "") sub_total_amount += parseFloat($(this).val());
    });
    $("#sub_total_amount").val(sub_total_amount.toFixed(2));
    SubTotal_Amount = $("#sub_total_amount").val();
    if (SubTotal_Amount != "" && typeof SubTotal_Amount != "undefined") {
      //vat_amount = SubTotal_Amount * ( 15 /100 );
      vat_amount = SubTotal_Amount * 0;

      $("#tax_amount").val(vat_amount.toFixed(2));
      total = sub_total_amount + vat_amount;
    } else {
      $("#tax_amount").val(0);
      total = sub_total_amount;
    }
    $("#grand_total_amount").val(total.toFixed(2));
    //calculateAmountDue();
  }
  //It restrict the non-numbers
  var specialKeys = new Array();
  specialKeys.push(8, 46); //Backspace
  function IsNumeric(e) {
    var keyCode = e.which ? e.which : e.keyCode;
    console.log(keyCode);
    var ret =
      (keyCode >= 48 && keyCode <= 57) || specialKeys.indexOf(keyCode) != -1;
    return ret;
  }
});

</script>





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
        function updateTotals() {
            let subtotal = 0;

            $(".item-row").each(function () {
                const quantity = parseFloat($(this).find(".quantity").val()) || 0;
                const unitPrice = parseFloat($(this).find(".unit-price").val()) || 0;
                const lineTotal = quantity * unitPrice;
                $(this).find(".line-total").val(lineTotal.toFixed(2));
                subtotal += lineTotal;
            });

            $("#subtotal").val(subtotal.toFixed(2));
            $("#grand-total").val(subtotal.toFixed(2)); // Add discounts/taxes here if needed
        }

        // Initialize Autocomplete
        function initAutocomplete(row) {
            row.find(".item-name").autocomplete({
                source: function (request, response) {
                    $.ajax({
                        url: "<?= $adminLink . 'itemAutocomplete' ?>",
                        type: "GET",
                        dataType: "json",
                        data: { term: request.term },
                        success: function (data) {
                            response($.map(data, function (item) {
                                return {
                                    label: item.value,
                                    value: item.value,
                                    id: item.id,
                                    unit_price: item.unit_price
                                };
                            }));
                        }
                    });
                },
                select: function (event, ui) {
                    row.find(".item-id").val(ui.item.id);
                    row.find(".unit-price").val(ui.item.unit_price);
                    row.find(".quantity").val(1); // Default quantity
                    row.find(".line-total").val(ui.item.unit_price);
                    updateTotals();
                },
                minLength: 2
            });
        }

        // Add Row
        $("#add-row").click(function () {
            const newRow = $(".item-row:first").clone();
            newRow.find("input").val(""); // Clear inputs
            $("#invoice-items").append(newRow);
            initAutocomplete(newRow);
        });

        // Remove Row
        $(document).on("click", ".remove-row", function () {
            $(this).closest(".item-row").remove();
            updateTotals();
        });

        // Quantity Change
        $(document).on("input", ".quantity", function () {
            updateTotals();
        });

        // Initialize autocomplete for the first row
        initAutocomplete($(".item-row:first"));
    });
</script>

<?php $this->endSection() ?>