<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/proformas') ?>"
class="back">&larr;
<?= lang('FinancialDocuments.quoteTitle') ?></a>
<h2><?= ! is_null($financialDocument->id) ? lang('FinancialDocuments.editQuote') : lang('FinancialDocuments.newQuote') ?>
</h2>
</div>
<?php if (is_null($financialDocument->id)) : ?>
<div class="col-auto">

<a href="<?= url_to('quote-new') ?>" class="btn btn-outline-secondary">New</a>
</div>
<?php endif ?>
</div>
</x-page-head>




<div id="hx_response"></div>


<form id="myForm" method="post" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML">
<input type="hidden"  id="client_id" name="client_id" value="">



<x-admin-box>

    <!-- Billing and Quote Information -->
    <div class="row mb-3">
        <div class="col-md-6">

                            
                <div class="mb-3 row">
                    <label for="company_name" class="col-md-4 form-label"><?= lang('Clients.labelClientNameOrPerson') ?></label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="company_name" name="company_name" placeholder="<?= lang('Clients.labelClientNameOrPerson') ?>">
                   

                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="tin" class="col-md-4 form-label"><?= lang('Clients.labelClientTIN') ?></label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="tin" name="tin" placeholder="<?= lang('Clients.labelClientTIN') ?>">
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
        <input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="<?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?>" value="<?= $reference_number ?>" readonly>
        <label for="reference_number"><?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?></label>
        </div>


        </div>

    </div>

    </x-admin-box>


    <x-admin-box>
        <!-- Quote Items -->


<div id="invoice-items">
    <div class="row  pb-2 mb-2">
         
        <div class="col-md-5"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemDescription')) ?></label></div>
       
        <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemUnitPrice')) ?></label></div>
         <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemQuantity')) ?></label></div>
        <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemLineTotal')) ?></label></div>
        
    </div>

    <!-- Initial Row -->
    <div class="row tr_input">
          
        <div class="col-md-5 mb-3">
            <input type="hidden" class="itemid" name="itemid[]"  id='itemid_1'>
            <input type="text" class="form-control itemdescription" name="itemdescription[]" id='itemdescription_1' placeholder="Description" re3quired>
            
        </div>
       
        <div class="col-md-2 mb-3">
            <input type="text" class="form-control itemprice changesNo" name="itemprice[]" id='itemprice_1' placeholder="Unit price" re3quired>
        </div>

         <div class="col-md-2 mb-3">
            <input type="text" class="form-control itemquantity changesNo" name="itemquantity[]" id='itemquantity_1' placeholder="Quantity" value="1" min="1" re3quired>
        </div>
        <div class="col-md-2 mb-3">
            <input type="text" class="form-control amount" name="line_total[]" id='amount_1' placeholder="Line total" readonly>
        </div>
        <div class="col-md-1 mb-3">
            
             

        </div>
    </div>
</div>

<span id="span_item_details"></span>

<!-- Add New Item Button -->
<div class="mt-3 text-center">
    <button   name="addmore" id='addmore' class="btn btn-light" type="button"><span class="fas fa-plus me-2"></span>Add item</button>
    

</div>



<!-- Subtotal and Grand Total -->
<div class="row mt-3 mb-3">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span>SUB TOTAL</span></div>
    <div class="col-md-2">
    <input type="text" id="sub_total_amount" name="sub_total_amount" class="form-control" placeholder="SUB TOTAL" readonly>
    </div>
</div>
<div class="row mb-3"> 
    <div class="col-md-7"></div>
    <div class="col-md-2"><span>VAT - 15%</span></div>
    <div class="col-md-2">
    <input type="text" class="form-control" name="tax_amount" id="tax_amount" placeholder="VAT - 15%" readonly></div>
    <div class="col-md-4"></div>
    </div>

<div class="row mt-2">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span>GRAND TOTAL</span></div>
    <div class="col-md-2">
    <input type="text" id="grand_total_amount" name="grand_total_amount" class="form-control" placeholder="GRAND TOTAL" readonly>
    </div>
</div>

    </x-admin-box>





    <x-admin-box>


 <div class="row">
      <div class="col-sm-8">

                  <div class="row mb-3">
                    <label for="offer_validity" class="col-md-4 form-label">III. OFFER VALIDITY</label>
                    <div class="col-md-8">
                        <select class="form-select" aria-label="Payment method" id="offer_validity" name="offer_validity" r3equired>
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
                    <select class="form-select" id="delivery_time" name="delivery_time" r3equired>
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








<x-button-container>
<button type="submit" id="saveProformaBtn" class="btn btn-primary btn-lg">Save proforma</button>
</x-button-container>

</x-admin-box>


</form>



<?php $this->endSection() ?>


<?php $this->section('scripts') ?>

<?= asset_link('admin/jqueryui/jquery-ui.min.css', 'css') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.js', 'js') ?>
 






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
              //var itemquantity = response[0]["itemquantity"];
              var itemquantity = 1;
              var amount = itemprice * itemquantity;
              document.getElementById("itemid_" + index).value = itemid;
              document.getElementById("itemdescription_" + index).value =
                itemdescription;
              document.getElementById("itemprice_" + index).value = itemprice;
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
      "'><div class='row tr_input mb-3'><div class='form-group col-md-5'><input type='hidden' placeholder='ITEM ID' class='form-control itemid' name='itemid[]'  id='itemid_" +
      index +
      "' ><input re3quired type='text' placeholder='Description' class='form-control itemdescription' name='itemdescription[]' id='itemdescription_" +
      index +
      "' ></div><div class='form-group col-md-2'><input re3quired type='text' min='0' placeholder='Unit price' class='form-control itemprice changesNo' name='itemprice[]' id='itemprice_" +
      index +
      "' ></div><div class='form-group col-md-2'><input re3quired type='text' placeholder='Quantity' value='1' class='form-control itemquantity changesNo' name='itemquantity[]' id='itemquantity_" +
      index +
      "' ></div><div class='form-group col-md-2'><input  type='text' placeholder='Line total' class='form-control amount' name='line_total[]' readonly id='amount_" +
      index +
      "' ></div>";
    html +=
      "   <div class='form-group col-md-1'><span name='remove' id=" +
      index +
      " class='text-danger remove'><span class='fas fa-trash-alt'></span></span></div></div>";
    $("#span_item_details").append(html);
  });
  $(document).on("click", ".remove", function () {
    var row_no = $(this).attr("id");
    $("#row" + row_no).remove();
    calculateTotal();
  });
  //price change
  $(document).on("change keyup blur", ".changesNo", function () {
    id_arr = $(this).attr("id");
    id = id_arr.split("_");
    quantity = $("#itemquantity_" + id[1]).val();
    price = $("#itemprice_" + id[1]).val();
    if (quantity != "" && price != "")
      $("#amount_" + id[1]).val(
        (parseFloat(price) * parseFloat(quantity)).toFixed(2),
      );
    calculateTotal();
  });

  function calculateTotal() {
    x_total_amount = 0;
    amount = 0;
    $(".amount").each(function () {
      if ($(this).val() != "") x_total_amount += parseFloat($(this).val());
    });
    $("#sub_total_amount").val(x_total_amount.toFixed(2));
    SubTotal_Amount = $("#x_total_amount").val();
    if (SubTotal_Amount != "" && typeof SubTotal_Amount != "undefined") {
      vat_amount = SubTotal_Amount * (15 / 100);
      $("#tax_amount").val(vat_amount.toFixed(2));
      total = x_total_amount + vat_amount;
    } else {
      $("#tax_amount").val(0);
      total = x_total_amount;
    }
    $("#grand_total_amount").val(total.toFixed(2));
    //calculateAmountDue();
  }
});



</script>


<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, button").forEach(el => el.disabled = true);
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, button").forEach(el => el.disabled = false);
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>


<script>
    function formHandler() {
        return {
            formData: {
                company_name: '',
                email: '',
                message: ''
            },
            clearForm() {
                this.formData = {
                    company_name: '',
                    email: '',
                    message: ''
                };
            }
        };
    }
</script>


<?php $this->endSection() ?>