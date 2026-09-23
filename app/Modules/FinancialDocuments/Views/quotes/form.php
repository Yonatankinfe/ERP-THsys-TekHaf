<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php
$isEditable = !isset($financialDocument) || (isset($financialDocument) && $financialDocument->approval_status !== 'approved');
?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>"
class="back">&larr;
<?= lang('FinancialDocuments.quoteTitle') ?></a>
<h2><?= ! is_null($financialDocument->id) ? lang('FinancialDocuments.editQuote') : lang('FinancialDocuments.newQuote') ?></h2>
</div>

<div class="col-auto">
<?php if (isset($financialDocument->id)): ?>
<?= renderStepper($financialDocument->approval_status, 'proformas') ?>

<?php else: ?>
<?= renderStepper('draft', 'proformas') ?>  
<?php endif ?>
</div>

<?php if (is_null($financialDocument->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('quote-new') ?>" class="btn btn-secondary text-decoration-none px-3 rounded-pill"><?= lang('FinancialDocuments.new') ?></a>
</div>
<?php endif ?>

<?php if (! is_null($financialDocument->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('quote-show', $financialDocument->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('FinancialDocuments.show') ?></a>
</div>
<?php endif ?>
</div>
</x-page-head>

<div id="hx_response"></div>

<form id="quote-form" 
    method="post" 
    autocomplete="off" 
    hx-post="<?= $adminLink . 'save' ?>" 
    hx-target="#hx_response" 
    hx-swap="innerHTML"
    hx-indicator="#quote-submit-indicator">

<?= csrf_field() ?>

<?php if (!$isEditable): ?>
    <div class="alert alert-warning border-left-warning shadow-sm" role="alert">
        <div class="d-flex align-items-start">
            <!-- Large icon for immediate visual impact -->
            <i class="fas fa-lock mr-3 mt-1 fa-2x text-warning me-3"></i>
            <div>
                <h4 class="alert-heading font-weight-bold">
                    <?= lang('FinancialDocuments.restrictedAccessTitle') ?>
                </h4>
                <p class="mb-2">
                    <?= lang('FinancialDocuments.restrictedAccessBodyProforma', ['status' => strtoupper($financialDocument->approval_status)]) ?>
                    <strong><?= strtoupper($financialDocument->approval_status) ?></strong>.
                </p>
                <p>
                    <?= lang('FinancialDocuments.restrictedAccessBody2') ?>
                </p>
                <hr>
                <p class="mb-0 small">
                    <strong><?= lang('FinancialDocuments.note') ?>:</strong> 
                    <?= lang('FinancialDocuments.restrictedAccessNote') ?>
                </p>
            </div>
        </div>
    </div>
<?php endif; ?>


<?php if (! is_null($financialDocument->id)) : ?>
    <input type="hidden" name="id" value="<?= $financialDocument->id ?>">
<?php endif; ?>

<?php if (! is_null($financialDocument->hash_id)) : ?>
    <input type="hidden" name="hash_id" id="hash_id" value="<?= $financialDocument->hash_id ?>">
<?php endif; ?>

<?php if (! is_null($financialDocument->user_id)) : ?>
    <input type="hidden" name="user_id" value="<?= $financialDocument->user_id ?>">
<?php endif; ?>

<input type="hidden" id="approval_status" name="approval_status" value="<?= old('approval_status', $financialDocument->approval_status ?? 'draft') ?>">

<div class="card bg-white p-2 p-sm-2 mb-4 border rounded-3 shadow-sm">
  <div class="card-body"> 

    <div class="row">
        <div class="col-md-6">
                            
                <div class="mb-2 row">
                    <label for="company_name" class="col-md-4 form-label"><?= lang('Clients.labelClientNameOrPerson') ?></label>
                    <div class="col-md-8">
                        <input type="hidden" class="form-control" id="client_id" name="client_id" value="<?= old('client_id', $financialDocument->client_id ?? '') ?>">
                   
                    <input type="text" class="form-control" id="company_name" name="company_name" value="<?= !is_null($financialDocument->client_id) ? mb_strtoupper($client->title) : '' ?>" placeholder="<?= lang('FinancialDocuments.placeholderSearchCompany') ?>" required>              
                        </div>
                </div>
                <div class="mb-2 row">
                    <label for="tin" class="col-md-4 form-label"><?= lang('Clients.labelClientTIN') ?></label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="tin" name="tin" value="<?= !is_null($financialDocument->client_id) ? $client->tin : '' ?>" readonly>
                    </div>
                </div>
                
                <div class="mb-2 row">
                    <label for="phone" class="col-md-4 form-label"><?= lang('Clients.labelClientCellPhone') ?></label>
                    <div class="col-md-8">
                    <input type="tel" class="form-control" id="phone" name="phone" value="<?= !is_null($financialDocument->client_id) ? $client->phone : '' ?>" readonly>
                    </div>
                </div>

            <div class="mb-2 row">
            <label for="bank_id" class="col-md-4 form-label"><?= lang('FinancialDocuments.labelBank') ?></label>
            <div class="col-md-8">
            <select name="bank_id" id="bank_id" class="form-control" autocomplete="off">
            <option value="">-- <?= lang('FinancialDocuments.none') ?> --</option>
            <?php foreach ($banks as $bank): ?>
            <option value="<?= esc($bank->id) ?>" 
            <?= isset($financialDocument->bank_id) && $financialDocument->bank_id == $bank->id ? 'selected' : '' ?>>
            <?= mb_strtoupper(esc($bank->name)) ?>
            </option>
            <?php endforeach; ?>
            </select>
            </div>
            </div>
            
        </div>

        <div class="col-md-3">

        <div class="form-floating mb-3">
        <input type="text" class="form-control" id="issue_date" name="issue_date" placeholder="<?= lang('FinancialDocuments.labelQuoteDate') ?>" value="<?= old('issue_date', $financialDocument->issue_date ?? '') ?>" readonly>
        <label for="issue_date"><?= lang('FinancialDocuments.labelQuoteDate') ?></label>
        </div>

         <div class="form-floating mb-3">
        <input type="text" class="form-control" id="valid_until" name="valid_until" placeholder="<?= lang('FinancialDocuments.labelQuoteValidUntil') ?>" value="<?= old('valid_until', $financialDocument->valid_until ?? '') ?>" readonly>
        <label for="valid_until"><?= lang('FinancialDocuments.labelQuoteValidUntil') ?></label>
        </div>                 

        </div>

        <div class="col-md-3">

        <div class="form-floating mb-3">
        <input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="<?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?>" value="<?= old('reference_number', $financialDocument->reference_number ?? $reference_number) ?>" readonly>
        <label for="reference_number"><?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?></label>
        </div>

        </div>
    </div>
    
</div>
</div>

<div class="row mb-3">
<div class="col-md-5">
<label for="price_condition" class="form-label"><?= lang('FinancialDocuments.priceCondition') ?></label>
<input type="text" name="price_condition" id="price_condition" class="form-control" value="<?= old('price_condition', $financialDocument->price_condition ?? 'DELIVERY DUTY UNPAID (DDU) PRICE OF TRACTOR AT TEKHAF ADDIS ABABA KALTIY WAREHOUSE') ?>">
</div>

<div class="col-md-3">
<label for="manufacturer" class="form-label"><?= lang('FinancialDocuments.manufacturer') ?></label>
 <input type="text" name="manufacturer" id="manufacturer" class="form-control" value="<?= old('manufacturer', $financialDocument->manufacturer ?? 'ITL') ?>">
</div>

<div class="col-md-2">
<label for="country_of_origin" class="form-label"><?= lang('FinancialDocuments.countryOfOrigin') ?></label>
 <input type="text" name="country_of_origin" id="country_of_origin" class="form-control" value="<?= old('country_of_origin', $financialDocument->country_of_origin ?? 'INDIA') ?>">
</div>

<div class="col-md-2">
<label for="year_of_manufacture" class="form-label"><?= lang('FinancialDocuments.yearOfManufacture') ?></label>
 <input type="number" max="<?= date('Y') ?>" min="2000" name="year_of_manufacture" id="year_of_manufacture" class="form-control" value="<?= old('year_of_manufacture', $financialDocument->year_of_manufacture ?? '2025') ?>" oninput="limitLength(this)">

</div>
</div>

<x-admin-box>

<!-- Quote Items -->
<div id="invoice-items">

    <div class="row pb-2 mb-2">
        <div class="col-md-1"><label class="form-label">&nbsp;</label></div> <!-- Drag handle column -->
        <div class="col-md-4"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemDescription')) ?></label></div>       
        <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemUnitPrice')) ?></label></div>
        <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemQuantity')) ?></label></div>
        <div class="col-md-2"><label class="form-label"><?= mb_strtoupper(lang('FinancialDocuments.labelItemLineTotal')) ?></label></div>
        <div class="col-md-1"><label class="form-label">&nbsp;</label></div> <!-- Delete column -->
    </div>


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
                
                <div class="col-md-4 mb-2"> <!-- Changed from col-md-5 to col-md-4 -->
                    <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_<?= $index + 1 ?>" placeholder="<?= lang('FinancialDocuments.placeholderSearchDescription') ?>" value="<?= esc($item['item_description'] ?? '') ?>" required>
                    <input type="hidden" class="itemid" name="itemid[]" id="itemid_<?= $index + 1 ?>" value="<?= esc($item['item_id'] ?? '') ?>" placeholder="Item ID" readonly>
                </div>
                <div class="col-md-2 mb-2">
                    <input type="text" class="form-control itemprice changesNo" name="itemprice[]" id="itemprice_<?= $index + 1 ?>" placeholder="<?= lang('FinancialDocuments.labelItemUnitPrice') ?>" value="<?= esc($item['unit_price'] ?? '0.00') ?>" required>
                </div>
                <div class="col-md-2 mb-2">
                    <input type="text" class="form-control itemquantity changesNo" name="itemquantity[]" id="itemquantity_<?= $index + 1 ?>" placeholder="<?= lang('FinancialDocuments.labelItemQuantity') ?>" value="<?= esc(intval($item['quantity']) ?? '1.00') ?>" min="1" required>
                </div>
                <div class="col-md-2 mb-2">
                    <input type="text" class="form-control amount" name="line_total[]" id="amount_<?= $index + 1 ?>" placeholder="<?= lang('FinancialDocuments.labelItemLineTotal') ?>" value="<?= esc($item['line_amount'] ?? '0.00') ?>" readonly>
                    <input readonly type="hidden" class="form-control linetaxamount" name="line_tax_amount[]" id="line_tax_amount_<?= $index + 1 ?>" placeholder="Line tax amount" value="<?= esc($item['line_tax_amount'] ?? '') ?>" readonly>
                    <input readonly type="hidden" class="form-control itemdefaulttaxrateid" name="itemdefaulttaxrateid[]" id="itemdefaulttaxrateid_<?= $index + 1 ?>" placeholder="Tax rate id" value="<?= esc($item['tax_rate_id'] ?? '') ?>" readonly>
                    <input readonly type="hidden" class="form-control itemdefaulttaxrateamount" name="itemdefaulttaxrateamount[]" id="itemdefaulttaxrateamount_<?= $index + 1 ?>" value="<?= esc($item['tax_rate'] ?? '0.15') ?>" placeholder="Tax rate amount" readonly>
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

            <div class="col-md-4 mb-2">                
                <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_1" placeholder="<?= lang('FinancialDocuments.placeholderSearchDescription') ?>" required>
                <input type="hidden" class="form-control" class="itemid" name="itemid[]" id="itemid_1" placeholder="Item ID" readonly>
            </div>
            <div class="col-md-2 mb-2">
                <input type="text" class="form-control itemprice changesNo" name="itemprice[]" id="itemprice_1" placeholder="<?= lang('FinancialDocuments.labelItemUnitPrice') ?>" required>
            </div>
            <div class="col-md-2 mb-2">
                <input type="text" class="form-control itemquantity changesNo" name="itemquantity[]" id="itemquantity_1" placeholder="<?= lang('FinancialDocuments.labelItemQuantity') ?>" value="1" required>
            </div>
            <div class="col-md-2 mb-2">
            <input type="text" class="form-control amount" name="line_total[]" id="amount_1" placeholder="<?= lang('FinancialDocuments.labelItemLineTotal') ?>" readonly>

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
<?php if ($isEditable): ?>
<!-- Add New Item Button -->
<div class="mt-3 text-center">
    <button name="addmore" id='addmore' class="btn btn-light px-4 rounded-pill" type="button"><span class="fas fa-plus me-2"></span><?= lang('FinancialDocuments.labelAddItem') ?></button>
</div>

<?php else: ?> 
<div class="mt-4 text-center">
    <button type="button" class="btn btn-secondary rounded-pill px-4" disabled>
        <span class="fas fa-plus me-2"></span><?= lang('FinancialDocuments.labelAddItem') ?> <?= lang('FinancialDocuments.labelLocked') ?>
    </button>
</div>    
<?php endif; ?>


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
    <input type="text" class="form-control" name="tax_amount" id="tax_amount" value="<?= old('tax_amount', $financialDocument->tax_amount ?? '0.00') ?>" placeholder="<?= mb_strtoupper(lang('FinancialDocuments.labelInvoiceVATPercent')) ?>" readonly></div>
    <div class="col-md-4"></div>
    </div>

<div class="row mt-2">
    <div class="col-md-7"></div>
    <div class="col-md-2"><span><?= mb_strtoupper(lang('FinancialDocuments.labelInvoiceGrandTotal')) ?></span></div>
    <div class="col-md-2">
    <input type="text" id="grand_total_amount" name="grand_total_amount" value="<?= old('grand_total_amount', $financialDocument->grand_total_amount ?? '0.00') ?>" class="form-control" placeholder="<?= mb_strtoupper(lang('FinancialDocuments.labelInvoiceGrandTotal')) ?>" readonly>
    </div>
</div>

    </x-admin-box>

    <x-admin-box>

 <div class="row">
      <div class="col-sm-8">

                  <div class="row mb-3">
                    <label for="offer_validity" class="col-md-4 form-label">III. <?= lang('FinancialDocuments.labelOfferValidity') ?></label>
                    <div class="col-md-8">
                        <select class="form-select" aria-label="Offer validity" id="offer_validity" name="offer_validity" required>
                    <option value=""><?= lang('FinancialDocuments.labelSelectOfferValidity') ?></option>
                    
                    <?php foreach ($offerValidityOptions as $value => $label): ?>
                    <option value="<?= esc($value) ?>" <?= old('offer_validity', $financialDocument->offer_validity ?? '') == $value ? 'selected' : '' ?>>
                    <?= esc($label) ?>
                    </option>
                    <?php endforeach; ?>
                    
                        </select>

                    </div>
                </div>
        <div class="row mb-3">
            <label for="delivery_time" class="col-md-4 form-label">IV. <?= lang('FinancialDocuments.labelDeliveryTimeLong') ?></label>
            <div class="col-md-8">
            <select class="form-select" id="delivery_time" name="delivery_time" required>
            <option value=""><?= lang('FinancialDocuments.labelSelectDeliveryTime') ?></option>

                    <?php foreach ($deliveryTimeOptions as $value => $label): ?>
                    <option value="<?= esc($value) ?>" <?= old('delivery_time', $financialDocument->delivery_time ?? '') == $value ? 'selected' : '' ?>>
                    <?= esc($label) ?>
                    </option>
                    <?php endforeach; ?>
            
            </select>
            </div>
                </div>

        <div class="row mb-3">
            <label for="payment_method" class="col-md-4 form-label">V. <?= lang('FinancialDocuments.labelPaymentMethod') ?></label>
            <div class="col-md-8">
                <select class="form-select" aria-label="Payment method" id="payment_method" name="payment_method" required>
                    <option value=""><?= lang('FinancialDocuments.labelSelectPaymentMethod') ?></option>
                   
                    <?php foreach ($paymentMethodOptions as $value => $label): ?>
                    <option value="<?= esc($value) ?>" <?= old('payment_method', $financialDocument->payment_method ?? '') == $value ? 'selected' : '' ?>>
                    <?= esc($label) ?>
                    </option>
                    <?php endforeach; ?>


                </select>
            </div>
        </div>

        <div class="row mb-3">
            <label for="payment_terms" class="col-md-4 form-label">VI. <?= lang('FinancialDocuments.labelPaymentTerms') ?></label>
            <div class="col-md-8">
                <textarea class="form-control" id="payment_terms" name="payment_terms" rows="3" placeholder="<?= lang('FinancialDocuments.addPaymentTerms') ?>" required><?= old('payment_terms', $financialDocument->payment_terms ?? 'Price is calculated on todays exchange rate. Final price will be based on the exchange rate on the date of contract sign in') ?></textarea>
            </div>
        </div>

        <div class="row mb-3">
            <label for="warranty_period" class="col-md-4 form-label">VII. <?= lang('FinancialDocuments.labelWarrantyPeriod') ?></label>
            <div class="col-md-8">
                <select class="form-select" id="warranty_period" name="warranty_period" required>
                    <option value=""><?= lang('FinancialDocuments.labelSelectWarrantyPeriod') ?></option>
                    <option value="none" <?= old('warranty_period', $financialDocument->warranty_period ?? '') == 'none' ? 'selected' : '' ?>>No warranty</option>
                    <option value="3_months" <?= old('warranty_period', $financialDocument->warranty_period ?? '') == '3_months' ? 'selected' : '' ?>>3 months</option>
                    <option value="6_months" <?= old('warranty_period', $financialDocument->warranty_period ?? '') == '6_months' ? 'selected' : '' ?>>6 months</option>
                    <option value="1_year" <?= old('warranty_period', $financialDocument->warranty_period ?? '') == '1_year' ? 'selected' : '' ?>>1 year</option>
                    <option value="2_years_or_2000_hr" <?= old('warranty_period', $financialDocument->warranty_period ?? '') == '2_years_or_2000_hr' ? 'selected' : '' ?>>2 years or 2000Hr (which comes first)</option>
                    <option value="2_years_or_2000_hr_and_6_months_for_implements" <?= old('warranty_period', $financialDocument->warranty_period ?? '') == '2_years_or_2000_hr_and_6_months_for_implements' ? 'selected' : '' ?>>2 years or 2000Hr (which comes first) for tractors and 6 months for implements</option>
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <label for="after_sales_service_text" class="col-md-4 form-label">VIII. <?= lang('FinancialDocuments.labelAfterSalesService') ?></label>
            <div class="col-md-8">
                <textarea class="form-control" id="after_sales_service_text" name="after_sales_service_text" placeholder="<?= lang('FinancialDocuments.addAfterSalesService') ?>"><?= old('after_sales_service_text', $financialDocument->after_sales_service_text ?? '') ?></textarea>
            </div>
        </div>

        <div class="row mb-3">
            <label for="training_text" class="col-md-4 form-label">IX. <?= lang('FinancialDocuments.labelTraining') ?></label>
            <div class="col-md-8">
                <textarea class="form-control" id="training_text" name="training_text" placeholder="<?= lang('FinancialDocuments.addTraining') ?>"><?= old('training_text', $financialDocument->training_text ?? '') ?></textarea>
            </div>
        </div>                

    </div>
</div>

</x-admin-box>

<!-- Stick box -->
<x-admin-stick-box>

<?php if ($isEditable): ?>    
    <button type="submit" class="btn btn-primary btn-lg px-4 rounded-pill" id="quote-submit">
        <span id="quote-submit-indicator" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none" role="status"></span>
        <?= lang('FinancialDocuments.save') ?>
    </button>    
<?php else: ?>

    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-4 me-2">
        <i class="fas fa-lock"></i> <?= lang('FinancialDocuments.save') ?> <?= lang('FinancialDocuments.labelLocked') ?></button>
<?php endif; ?>

<a href="<?= $backLink ?>" class="btn btn-outline-secondary btn-lg text-decoration-none px-4 rounded-pill"><?= lang('FinancialDocuments.cancel') ?></a>

</x-admin-stick-box>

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
          term: request.term, // Send the search term
        },
        success: function (data) {
          response(
            $.map(data, function (item) {
              return {
                label: item.title, // Display name
                value: item.value, // Input value
                id: item.id, // Client ID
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
      $("#company_name").val(ui.item.value); // Set selected value
      $("#client_id").val(ui.item.id); // Set hidden client ID
      $("#tin").val(ui.item.tin);
      $("#phone").val(ui.item.phone);
    },
   
  });
});
</script>


<script>
$(document).ready(function () {
  // Variable to store Sortable instance
  let sortableInstance = null;

  // Item autocomplete functionality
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
        $(this).val(ui.item.label);
        var userid = ui.item.code;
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
              var itemquantity = response[0]["itemquantity"];
              var itemlinetotal = response[0]["line_total"];
              var itemdefaulttaxrateid = response[0]["itemdefaulttaxrateid"];
              var itemdefaulttaxrateamount = response[0]["itemdefaulttaxrateamount"];
              
              var amount = itemprice * itemquantity;
              document.getElementById("itemid_" + index).value = itemid;
              document.getElementById("itemdescription_" + index).value = itemdescription;
              document.getElementById("itemprice_" + index).value = itemprice;
              document.getElementById("itemdefaulttaxrateid_" + index).value = itemdefaulttaxrateid;
              document.getElementById("itemdefaulttaxrateamount_" + index).value = itemdefaulttaxrateamount;
              document.getElementById("itemquantity_" + index).value = itemquantity;
              document.getElementById("amount_" + index).value = amount;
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
        "<div class='form-group col-md-4 mb-2'>" +
        "<input required type='text' placeholder='<?= lang('FinancialDocuments.placeholderSearchDescription') ?>' class='form-control itemdescription' name='itemdescription[]' id='itemdescription_" + index + "'>" +
        "<input type='hidden' class='form-control itemid' name='itemid[]' id='itemid_" + index + "' placeholder='Item ID' readonly>" +
        "</div>" +
        "<div class='form-group col-md-2 mb-2'>" +
        "<input required type='text' min='0' placeholder='<?= lang('FinancialDocuments.labelItemUnitPrice') ?>' class='form-control itemprice changesNo' name='itemprice[]' id='itemprice_" + index + "'>" +
        "</div>" +
        "<div class='form-group col-md-2 mb-2'>" +
        "<input required type='text' placeholder='<?= lang('FinancialDocuments.labelItemQuantity') ?>' value='1' class='form-control itemquantity changesNo' name='itemquantity[]' id='itemquantity_" + index + "'>" +
        "</div>" +
        "<div class='form-group col-md-2 mb-2'>" +
        "<input type='text' placeholder='<?= lang('FinancialDocuments.labelItemLineTotal') ?>' class='form-control amount' name='line_total[]' readonly id='amount_" + index + "'>" +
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



<style>
/* CSS for drag and drop functionality */
.sortable-ghost {
  opacity: 0.4;
  background: #f8f9fa;
}

.sortable-chosen {
  background: #e3f2fd;
}

.sortable-drag {
  opacity: 0.8;
}

.cursor-move {
  cursor: move;
  cursor: grab;
  user-select: none;
}

.cursor-move:active {
  cursor: grabbing;
}

/* Ensure smooth transitions */
.tr_input {
  transition: all 0.2s ease;
}

/* Make the sortable container work seamlessly */
#sortable-container {
  display: contents;
}
</style>


<script>
    $(document).ready(function () {
        // Check if the issue_date input is empty
        const issueDateInput = $('#issue_date');
        if (!issueDateInput.val()) {
            // Set today's date as the default value in YYYY-MM-DD format
            const today = new Date();
            const formattedDate = today.toISOString().split('T')[0]; // Format as YYYY-MM-DD
            issueDateInput.val(formattedDate);
        }
    });
</script>



<script>
    $(document).ready(function () {
        $('#offer_validity').change(function () {
            const issueDate = $('#issue_date').val(); // Get the issue date
            const validityDays = parseInt($(this).val()); // Get the selected validity days

            if (issueDate && validityDays) {
                // Calculate valid until date
                const issueDateObj = new Date(issueDate);
                issueDateObj.setDate(issueDateObj.getDate() + validityDays);

                const validUntil = issueDateObj.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                $('#valid_until').val(validUntil); // Set the valid until date
            } else {
                $('#valid_until').val(''); // Clear the valid until field if inputs are invalid
            }
        });
    });
</script>

<script>
        var bankIdSelect = document.getElementById('bank_id');
    new TomSelect(bankIdSelect,{
        allowEmptyOption: true,
        create: false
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
// Handle form submission button state
document.getElementById('quote-form')?.addEventListener('htmx:configRequest', function(evt) {
    
    // Show loading state on button
    const submitBtn = document.getElementById('quote-submit');
    const indicator = document.getElementById('quote-submit-indicator');
    if (submitBtn && indicator) {
        submitBtn.disabled = true;
        indicator.classList.remove('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'none';
    }
});

// Reset button state after request
document.getElementById('quote-form')?.addEventListener('htmx:afterRequest', function(evt) {
    const submitBtn = document.getElementById('quote-submit');
    const indicator = document.getElementById('quote-submit-indicator');
    if (submitBtn && indicator) {
        submitBtn.disabled = false;
        indicator.classList.add('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'inline-block';
    }
    
    // Check if response is JSON
    const contentType = evt.detail.xhr.getResponseHeader('Content-Type');
    if (contentType && contentType.includes('application/json')) {
        try {
            const response = JSON.parse(evt.detail.xhr.response);
            if (response.success) {
                // Close modal and reload after delay
                setTimeout(closeModal, 1500);
                setTimeout(() => window.location.reload(), 2000);
            }
        } catch(e) {
            // Not JSON, keep HTML response
        }
    }
});
</script>


<?php $this->endSection() ?>