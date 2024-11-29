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
         
        <div class="col-md-6"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemDescription')) ?></label></div>
       
        <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemUnitPrice')) ?></label></div>
         <div class="col-md-1"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemQuantity')) ?></label></div>
        <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemLineTotal')) ?></label></div>
        
    </div>

    <!-- Initial Row -->
    <div class="row item-row">
          
        <div class="col-md-6 mb-3">
            <input type="hidden" class="item-id" name="items[0][item_id]">
            <input type="text" class="form-control item-name" name="items[0][item_description]" placeholder="Description">
            
        </div>
       
        <div class="col-md-2 mb-3">
            <input type="text" class="form-control unit-price" name="items[0][item_unit_price]" placeholder="Unit price">
        </div>

         <div class="col-md-1 mb-3">
            <input type="text" class="form-control quantity" name="items[0][item_quantity]" placeholder="Quantity" value="1" min="1">
        </div>
        <div class="col-md-2 mb-3">
            <input type="text" class="form-control line-total" name="items[0][item_line_amount]" placeholder="Line total" readonly>
        </div>
        <div class="col-md-1 mb-3">
            
             <span class="text-danger remove-row"><span class="fas fa-trash-alt"></span></span>

        </div>
    </div>
</div>

<!-- Add New Item Button -->
<div class="mt-3 text-center">
    <button id="addItem" class="btn btn-light" type="button"><span class="fas fa-plus me-2"></span>Add item</button>
    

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
<x-button>Save proforma</x-button>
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

        let itemIndex = 1;

        function updateTotals() {
            let subtotal = 0;

            $(".item-row").each(function () {
                const quantity = parseFloat($(this).find(".quantity").val()) || 0;
                const unitPrice = parseFloat($(this).find(".unit-price").val()) || 0;
                const lineTotal = quantity * unitPrice;
                $(this).find(".line-total").val(lineTotal.toFixed(2));
                subtotal += lineTotal;
            });

            $("#sub_total_amount").val(subtotal.toFixed(2));
            $("#grand_total_amount").val(subtotal.toFixed(2)); // Add discounts/taxes here if needed
        }

        // Initialize Autocomplete
        function initAutocomplete(row) {

            // Autocomplete for product input
            // Item description
            row.find(".item-name").autocomplete({
                source: function (request, response) {
                    $.ajax({
                        url: "<?= $adminLink . 'itemAutocomplete/' ?>",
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
        $("#addItem").click(function () {
            const newRow = $(".item-row:first").clone();
            newRow.find("input").val(""); // Clear inputs

            const row = `
      <div class="row item-row">
        

<div class="col-md-6 mb-3">
<input type="hidden" class="item-id" name="items[${itemIndex}][item_id]">
<input type="text" class="form-control item-name" name="items[${itemIndex}][item_description]" placeholder="Description" required>
</div>
<div class="col-md-2 mb-3">
<input type="text" class="form-control unit-price" name="items[${itemIndex}][item_unit_price]" placeholder="Unit price" required>
</div>
<div class="col-md-1 mb-3">
<input type="text" class="form-control quantity" name="items[${itemIndex}][item_quantity]" placeholder="Quantity" value="1" min="1" required>
</div>
<div class="col-md-2 mb-3">
<input type="text" class="form-control line-total" name="items[${itemIndex}][item_line_amount]" placeholder="Line total" readonly>
</div>
<div class="col-md-1 mb-3">
<span class="text-danger remove-row"><span class="fas fa-trash-alt"></span></span>
</div>



      </div>`;


            $("#invoice-items").append(row);

            initAutocomplete(newRow);
           
            itemIndex++;

            
        });

        // Remove Row
        $(document).on("click", ".remove-row", function () {
            $(this).closest(".item-row").remove();
            updateTotals();
        });

        // Unit cost Change
        $(document).on("input", ".unit-price", function () {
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