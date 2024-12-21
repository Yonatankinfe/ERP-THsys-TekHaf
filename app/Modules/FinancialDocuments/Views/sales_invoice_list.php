<?php $this->extend('master'); ?>
<?php $this->section('main'); ?>
<?php
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>
<x-page-head>
<div class="row">
<div class="col">
<h2><?= lang('FinancialDocuments.salesInvoiceTitle') ?></h2>
</div>
<?php if (auth()->user()->can('salesinvoices.create')): ?>
<div class="col-auto">
<a href="<?= url_to('salesinvoice-new') ?>" class="btn btn-primary text-decoration-none"><?= lang(
    'FinancialDocuments.newSalesInvoice',
) ?></a>
</div>
<?php endif; ?>
</div>
</x-page-head>
<x-admin-box>
<div class="row">
<div class="table-responsive">
<table id="salesInvoicesDatatable" class="table table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</x-admin-box>
<?php $this->endSection(); ?>
<?php $this->section('scripts'); ?>
<script>
var dataSet = [
<?php if (isset($salesInvoice) && count($salesInvoice)): ?>
<?php $invoiceResults = []; ?>
<?php foreach ($salesInvoice as $si): ?>
<?php
$user = $userModel->find($si->user_id);
if ($si->user_id > 0) {
    $salesRepFirstName = $user->first_name;
    $salesRepLastName = $user->last_name;
    $fullNameSalesRep = $salesRepFirstName . ' ' . $salesRepLastName;
    $fullNameSalesRep = standardize_name($fullNameSalesRep);
} else {
    $fullNameSalesRep = 'Unassigned';
}
if (auth()->user()->can('salesinvoices.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}
$id = $si->id; // Original ID
$hashId = $si->hash_id; // Original ID
$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('salesinvoice-edit', $hashId) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';
$title = esc(standardize_name($si->reference_number));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('salesinvoice-show', $hashId) . "'>" . $title . '</a>';
?>
<?php echo ' [ "' .
    $titleLink .
    '", 
"' .
    $si->reference_number .
    ' ",
"' .
    standardize_name(esc($si->reference_number)) .
    '",
"' .
    $fullNameSalesRep .
    ' ",
"' .
    date('H:i - d-M-y', strtotime($si->created_at)) .
    ' ", 
"' .
    $buttons .
    '" ],'; ?>
<?php endforeach; ?>
<?php endif; ?>
];
$(document).ready(function() {
new DataTable('#salesInvoicesDatatable', {
columns: [
{ title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
{ title: '<?= lang('FinancialDocuments.labelSalesInvoiceReferenceNumber') ?>' },
{ title: '<?= lang('FinancialDocuments.labelDate') ?>' },
{ title: '<?= lang('FinancialDocuments.labelSalesInvoiceTotal') ?>' },
{ title: '<?= lang('FinancialDocuments.labelSalesInvoiceNetDue') ?>' },
{ title: '<?= lang('FinancialDocuments.labelAction') ?>' }
],
layout: {
topEnd: 'pageLength',
topStart: {
search: {
placeholder: 'Search'
}
},
},
autoWidth: false,
data: dataSet
});
} );
</script>
<?php $this->endSection(); ?>
 