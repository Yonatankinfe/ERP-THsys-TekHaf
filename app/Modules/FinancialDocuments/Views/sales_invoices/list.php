<?php 
$this->extend('master'); 

use Bonfire\Users\Models\UserModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\Clients\Models\ClientModel;
$userModel = new UserModel();
$financialDocumentModel = new FinancialDocumentModel();
$clientModel = new ClientModel();
?>

<?php $this->section('main'); ?>

<x-page-head>
<div class="row">
<div class="col">
<h2><?= lang('FinancialDocuments.salesInvoiceTitle') ?></h2>
</div>
<?php if (auth()->user()->can('salesinvoices.create')): ?>
<div class="col-auto">
<div class="d-flex align-items-center gap-2">
    <a href="<?= url_to('salesinvoice-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill">
        <i class="fas fa-plus me-2"></i><?= lang('FinancialDocuments.newSalesInvoice') ?>
    </a>

</div>
</div>

<?php endif; ?>
</div>
</x-page-head>

<div class="row">
<div class="col-12 col-md-6 col-xl d-none d-lg-block mb-3">
<div class="card">
<div class="card-body">
<h6 class="card-title"><?= lang('FinancialDocuments.sales') ?>  <br><span class="card-subtitle font-weight-light text-sm"><?= lang('FinancialDocuments.labelToday') ?></span>  
<br>
<span class="h2"><?= short_number($todaySum) ?></span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-md-6 col-xl d9-none d9-lg-block mb-3">
<div class="card  ">
<div class="card-body">
<h6 class="card-title"><?= lang('FinancialDocuments.sales') ?>  
<br><span class="card-subtitle font-weight-light text-sm"><?= lang('FinancialDocuments.labelPast7Days') ?></span>  
<br>
<span class="h2"><?= short_number($past7DaysSum) ?></span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-md-6 col-xl d9-none d9-lg-block mb-3">
<div class="card">
<div class="card-body">
<h6 class="card-title mb-1"><?= lang('FinancialDocuments.sales') ?> 
<br>
<span class="font-weight-light text-sm"><?= lang('FinancialDocuments.labelPast30Days') ?></span>
<br>
<span class="h2"><?= short_number($past30DaysSum) ?></span>
</h6>
</div>
</div>
</div>
</div>

<x-admin-box>
<div class="row">
<div class="table-responsive">
<table data-order='[[ 4, "desc" ]]' id="salesInvoicesDatatable" class="table table-hover align-middle" width="100%" style="width:100%;"></table>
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

$salesType = esc($financialDocumentModel->getSalesTypeLabel($si->type));
$salesType = standardize_name($salesType);

$client = $clientModel->find($si->client_id);
$clientName = esc(mb_strtoupper($client->title));
$clientTIN = esc($client->tin);

$clientTINOption1 = "<div class='text-secondary'>$clientTIN</div>";

// Show link
$showLink = "<li><a class='dropdown-item' href='" . url_to('salesinvoice-show', $hashId) . "'>Show</a></li>";

$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('salesinvoice-edit', $hashId) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';

$titleLink = $clientName;
$titleLink =
    "<a href='" . url_to('salesinvoice-show', $hashId) . "'>" . shorten_title($clientName) . '</a>';
?>
<?php 
echo 
' 
[ 
"' . $titleLink . $clientTINOption1 . '", 
"' . esc($si->reference_number) . '",
"' . esc($si->fs_number) . '",
"' . $salesType . '", 
"' . esc($si->issue_date) . '",
"' . number_format(esc($si->grand_total_amount), 2) . '",
"' . $buttons . '" ],
'; 

?>
<?php endforeach; ?>
<?php endif; ?>
];
$(document).ready(function() {
new DataTable('#salesInvoicesDatatable', {

columns: [
{ title: '<?= lang('FinancialDocuments.labelCustomerName') ?>' },
{ title: '<?= lang('FinancialDocuments.labelSalesInvoiceReferenceNumber') ?>' },
{ title: '<?= lang('FinancialDocuments.labelFSNumber') ?>' },
{ title: '<?= lang('FinancialDocuments.labelSalesType') ?>' },
{ title: '<?= lang('FinancialDocuments.labelDate') ?>' },
{ title: '<?= lang('FinancialDocuments.labelSalesInvoiceTotal') ?>' },

{ title: '<?= lang('FinancialDocuments.labelAction') ?>' }
],
pageLength: 25,
layout: {
topEnd: ['pageLength', 'buttons'],
topStart: {
search: {
placeholder: '<?= lang('FinancialDocuments.labelSearch') ?>'
}
},
},
buttons: [
    {
        extend: 'excelHtml5',
        text: '<i class="fa fa-file-excel"></i> Export to Excel',
        title: 'Sales invoices list',
        className: 'btn btn-success btn-sm me-1',
        exportOptions: { columns: ':visible' }
    }

],
autoWidth: false,
data: dataSet
});
} );
</script>
<?php $this->endSection(); ?>