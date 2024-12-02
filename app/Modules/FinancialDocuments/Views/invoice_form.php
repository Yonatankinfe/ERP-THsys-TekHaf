<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<a href="<?= site_url(ADMIN_AREA . '/invoices') ?>"
class="back">&larr;
<?= lang('FinancialDocuments.invoiceTitle') ?></a>
<h2><?= ! is_null($financialDocument->id) ? lang('FinancialDocuments.editInvoice') : lang('FinancialDocuments.newInvoice') ?>
</h2>
</x-page-head>
<?php if (isset($financialDocument) && $financialDocument->deleted_at !== null) : ?>
<div class="alert danger">
<?= lang('FinancialDocuments.itemWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($financialDocument->deleted_at)->humanize() ?>.
<a
href="<?= url_to('recycler-restore', 'invoices', $financialDocument->id) ?>"><?= lang('FinancialDocuments.restoreInvoice')?></a>
</div>
<?php endif; ?>


<div id="hx_response"></div>



<x-admin-box>

    <!-- Billing and Invoice Information -->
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
                    <input type="text" class="form-control" id="issue_date" name="issue_date" placeholder="<?= lang('FinancialDocuments.labelInvoiceDate') ?>" readonly>
                    <label for="issue_date"><?= lang('FinancialDocuments.labelInvoiceDate') ?></label>
                    </div>


                     <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="due_date" name="due_date" placeholder="<?= lang('FinancialDocuments.labelInvoiceDueDate') ?>" readonly>
                    <label for="due_date"><?= lang('FinancialDocuments.labelInvoiceDueDate') ?></label>
                    </div>

                    <div class="form-floating d-none">
                    <input type="text" class="form-control" id="sales_agent_id" name="sales_agent_id" placeholder="<?= lang('FinancialDocuments.labelSalesAgent') ?>" readonly>
                    <label for="sales_agent_id"><?= lang('FinancialDocuments.labelSalesAgent') ?></label>
                    </div>

                 


                 

        </div>

        <div class="col-md-3">
            
            
            

                    <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="reference_number" placeholder="<?= lang('FinancialDocuments.labelInvoiceReferenceNumberPlaceholder') ?>">
                    <label for="reference_number"><?= lang('FinancialDocuments.labelInvoiceReferenceNumberPlaceholder') ?></label>
                    </div>



                    <div class="form-floating">
                    <input type="text" class="form-control" id="memo" name="memo" placeholder="<?= lang('FinancialDocuments.labelMemo') ?>">
                    <label for="memo"><?= lang('FinancialDocuments.labelMemo') ?></label>
                    </div>
               
               


                 
            
        </div>
    </div>

    </x-admin-box>


<x-admin-box>
    <!-- Invoice Items -->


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
<div class='row tr_input mb-3'>
<div class="form-group col-md-2 mb-3">
<input type='text' required class='form-control itemcode changesNo' id='itemcode_1' name="itemcode_1" placeholder='Item code'>  
</div>
<div class="form-group col-md-4 mb-3">
<input type='hidden' name="itemid[]" placeholder="ITEM ID" class='form-control itemid' id='itemid_1'>
<input type='text' required name="itemdescription[]"  placeholder="Description" class='form-control itemdescription' id='itemdescription_1'>
</div>
<div class="form-group col-md-2 mb-3">
<input required type="text"  placeholder="Unit price" class='form-control itemprice changesNo' name="itemprice[]" id='itemprice_1' autocomplete="off">
</div>
<div class="form-group col-md-1 mb-3">
<input  type="text" required min="0" max="1000000000" onkeyup="if(this.value>1000000000){this.value='1000000000';}else if(this.value<0){this.value='0';}" step="0.01" pattern="^\d+(?:\.\d{1,2})?$" value="1" placeholder="Quantity" class='form-control itemquantity changesNo' name="itemquantity[]" id='itemquantity_1' autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;">
</div>
<div class="form-group col-md-2 mb-3">
<input readonly="true" type='text' placeholder="Line total" class='form-control amount' name="line_total[]" id='amount_1' autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;">
</div>
<div class="form-group col-md-1"><button type="button"  name="addmore" id='addmore'  class="btn btn-outline-secondary btn-sm"><span class="fa fa-plus"></span></button></div>
</div>
<span id="span_item_details"></span>
<div class="row mb-3"> 
<div class="col-md-7"> </div>
<div class="col-md-2"><span class="float-right9">Sub total</span></div>
<div class="col-md-2"><input readonly="true" type="text" class="form-control" name="x_total_amount" id="x_total_amount" value="0.00" placeholder="SUB TOTAL"></div>
<div class="col-md-4"></div>
</div>
<div class="row mb-3"> 
<div class="col-md-7"></div>
<div class="col-md-2"><span class="float-right9">VAT - 15%</span></div>
<div class="col-md-2"><input readonly="true" type="text" class="form-control" name="x_vat_amount" id="x_vat_amount" value="0.00" placeholder="VAT - 15%"></div>
<div class="col-md-4"></div>
</div>
<div class="row"> 
<div class="col-md-7"></div>
<div class="col-md-2"><span class="float-right9">Grand total</span></div>
<div class="col-md-2"><input readonly="true" class="form-control" name="x_grand_total_amount" id="x_grand_total_amount"  value="0.00" placeholder="GRAND TOTAL" ></div>
<div class="col-md-4"></div>
</div>







    <div class="table-responsive d-none">
        <table class="table table-borderless">
            <thead class="bg-transparent">
                <tr>
                    <th><?= lang('FinancialDocuments.labelItemCode') ?></th>
                    <th><?= lang('FinancialDocuments.labelItemDescription') ?></th>
                    <th><?= lang('FinancialDocuments.labelItemUnitPrice') ?></th>
                    <th><?= lang('FinancialDocuments.labelItemQuantity') ?></th>
                    <th><?= lang('FinancialDocuments.labelItemLineTotal') ?></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" class="form-control" placeholder="<?= lang('FinancialDocuments.labelItemCode') ?>"></td>
                    <td><input type="text" class="form-control" placeholder="<?= lang('FinancialDocuments.labelItemDescription') ?>"></td>
                    <td><input type="text" class="form-control" placeholder="<?= lang('FinancialDocuments.labelItemUnitPrice') ?>"></td>
                    <td><input type="text" class="form-control" placeholder="<?= lang('FinancialDocuments.labelItemQuantity') ?>"></td>                    
                    <td><input type="text" class="form-control" placeholder="<?= lang('FinancialDocuments.labelItemLineTotal') ?>" readonly></td>
                </tr>
                <!-- Repeatable row for additional items -->
                <tr>
                    <td colspan="4" class="text-end"><?= lang('FinancialDocuments.labelInvoiceSubTotal') ?></td>
                    <td><input type="text" class="form-control" placeholder="<?= lang('FinancialDocuments.labelInvoiceSubTotal') ?>" value="0.00" readonly></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end"><?= lang('FinancialDocuments.labelInvoiceVATPercent') ?></td>
                    <td><input type="text" class="form-control" placeholder="<?= lang('FinancialDocuments.labelInvoiceVATAmount') ?>" value="0.00" readonly></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end"><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?></td>
                    <td><input type="text" class="form-control" placeholder="<?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?>" value="0.00" readonly></td>
                </tr>
            </tbody>
        </table>
    </div>

<x-button-container>
<x-button>Save invoice</x-button>
</x-button-container>

</x-admin-box>

<?php $this->endSection() ?>


<?php $this->section('scripts') ?>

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

flatpickr("#due_date", {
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

<?php $this->endSection() ?>