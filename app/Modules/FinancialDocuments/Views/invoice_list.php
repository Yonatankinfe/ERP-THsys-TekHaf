<?php $this->extend('master'); ?>
<?php $this->section('main'); ?>
<?php
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>
<x-page-head>
<div class="row">
<div class="col">
<h2><?= lang('FinancialDocuments.invoiceName') ?></h2>
</div>
<?php if (auth()->user()->can('invoices.create')): ?>
<div class="col-auto">
<a href="<?= url_to('invoice-new') ?>" class="btn btn-primary text-decoration-none"><?= lang(
    'FinancialDocuments.newInvoice',
) ?></a>
</div>
<?php endif; ?>
</div>
</x-page-head>
<x-admin-box>
<div class="row">
<div class="table-responsive">
<table id="invoicesDatatable" class="table table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</x-admin-box>
<?php $this->endSection(); ?>
<?php $this->section('scripts'); ?>
<script>
var dataSet = [
<?php if (isset($invoice) && count($invoice)): ?>
<?php $invoiceResults = []; ?>
<?php foreach ($invoice as $c): ?>
<?php
$user = $userModel->find($c->user_id);
if ($c->user_id > 0) {
    $salesRepFirstName = $user->first_name;
    $salesRepLastName = $user->last_name;
    $fullNameSalesRep = $salesRepFirstName . ' ' . $salesRepLastName;
    $fullNameSalesRep = standardize_name($fullNameSalesRep);
} else {
    $fullNameSalesRep = 'Unassigned';
}
if (auth()->user()->can('invoices.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}
$id = $c->id; // Original ID
$hashId = $c->hash_id; // Original ID
$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('invoice-edit', $hashId) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';
$title = esc(standardize_name($c->title));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('invoice-show', $hashId) . "'>" . $title . '</a>';
?>
<?php echo ' [ "' .
    $titleLink .
    '", 
"' .
    $c->tin .
    ' ",
"' .
    standardize_name(esc($c->contact_person)) .
    '",
"' .
    $fullNameSalesRep .
    ' ",
"' .
    date('H:i - d-M-y', strtotime($c->created_at)) .
    ' ", 
"' .
    $buttons .
    '" ],'; ?>
<?php endforeach; ?>
<?php endif; ?>
];
$(document).ready(function() {
new DataTable('#invoicesDatatable', {
columns: [
{ title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
{ title: '<?= lang('FinancialDocuments.labelInvoiceReferenceNumber') ?>' },
{ title: '<?= lang('FinancialDocuments.labelDate') ?>' },
{ title: '<?= lang('FinancialDocuments.labelInvoiceTotal') ?>' },
{ title: '<?= lang('FinancialDocuments.labelInvoiceNetDue') ?>' },
{ title: '<?= lang('FinancialDocuments.labelAction') ?>' }
],
layout: {
topEnd: 'pageLength',
topStart: {
search: {
placeholder: 'Search here...'
}
},
},
autoWidth: false,
data: dataSet
});
} );
</script>
<?php $this->endSection(); ?>
 