<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<a href="<?= site_url(ADMIN_AREA . '/invoices') ?>"
class="back">&larr;
<?= lang('FinancialDocuments.invoiceTitle') ?></a>
<h2><?= ! is_null($invoice->id) ? lang('FinancialDocuments.editInvoice') : lang('FinancialDocuments.newInvoice') ?>
</h2>
</x-page-head>
<?php if (isset($invoice) && $invoice->deleted_at !== null) : ?>
<div class="alert danger">
<?= lang('FinancialDocuments.itemWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($invoice->deleted_at)->humanize() ?>.
<a
href="<?= url_to('recycler-restore', 'invoices', $invoice->id) ?>"><?= lang('FinancialDocuments.restoreInvoice')?></a>
</div>
<?php endif; ?>


<div id="hx_response"></div>



<x-admin-box>

    <!-- Billing and Invoice Information -->
    <div class="row mb-3">
        <div class="col-md-5">
            
                <div class="mb-3 row">
                    <label for="company_name" class="col-md-4 form-label">Company</label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="company_name" name="company_name" placeholder="Company name / person">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label for="tin" class="col-md-4 form-label">TIN</label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="tin" placeholder="TIN">
                    </div>
                </div>
                
                <div class="mb-3 row">
                    <label for="phone" class="col-md-4 form-label">Phone</label>
                    <div class="col-md-8">
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone">
                    </div>
                </div>
            
        </div>

        <div class="col-md-3"> 
             <div class="mb-3 row">
                    <label for="issue_date" class="col-md-4 form-label">Date</label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="issue_date" name="issue_date" placeholder="Date" readonly>
                    </div>
                </div>

                 <div class="mb-3 row">
                    <label for="due_date" class="col-md-4 form-label">Due date</label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="due_date" placeholder="Due date">
                    </div>
                </div>


                  <div class="mb-3 row d-none">
                    <label for="sales_agent_id" class="col-md-4 form-label">Sales agent</label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="sales_agent_id" placeholder="Sales agent" disabled>
                    </div>
                </div>

        </div>

        <div class="col-md-4">
            
            
                <div class="mb-3 row">
                    <label for="proforma_number" class="col-md-4 form-label"><?= lang('FinancialDocuments.labelInvoiceReferenceNumber') ?></label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="proforma_number" placeholder="<?= lang('FinancialDocuments.labelInvoiceReferenceNumber') ?>">
                    </div>
                </div>
               
               


                 <div class="mb-3 row">
                    <label for="memo" class="col-md-4 form-label">Memo</label>
                    <div class="col-md-8">
                    <input type="text" class="form-control" id="memo" placeholder="Memo">
                    </div>
                </div>
            
        </div>
    </div>

    </x-admin-box>


<x-admin-box>
    <!-- Invoice Items -->
    <div class="table-responsive">
        <table class="table table-borderless">
            <thead class="bg-transparent">
                <tr>
                    <th>Item</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" class="form-control" placeholder="Item Name"></td>
                    <td><input type="text" class="form-control" placeholder="Description"></td>
                    <td><input type="number" class="form-control" placeholder="Quantity"></td>
                    <td><input type="number" class="form-control" placeholder="Unit Price"></td>
                    <td><input type="text" class="form-control" placeholder="Total" readonly></td>
                </tr>
                <!-- Repeatable row for additional items -->
                <tr>
                    <td colspan="4" class="text-end">Subtotal</td>
                    <td><input type="text" class="form-control" placeholder="Subtotal" readonly></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end">Tax</td>
                    <td><input type="text" class="form-control" placeholder="Tax Amount" readonly></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end">Total</td>
                    <td><input type="text" class="form-control" placeholder="Total Amount" readonly></td>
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
$nextFollowUpDate = date('Y-m-d', strtotime("+30 days"));
$today = date('Y-m-d', strtotime("today"));

?>

flatpickr("#issue_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $today ?>",
    maxDate: "<?= $today ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

</script>

<?php $this->endSection() ?>