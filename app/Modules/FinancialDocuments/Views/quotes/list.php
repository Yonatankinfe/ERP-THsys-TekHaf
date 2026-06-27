<?php 
$this->extend('master'); 

use Bonfire\Users\Models\UserModel;
use App\Modules\Clients\Models\ClientModel;
$userModel = new UserModel();
$clientModel = new ClientModel();
?>
<?php $this->section('main'); ?>

<x-page-head>
<div class="row">
<div class="col">
<h2><?= lang('FinancialDocuments.quoteName') ?></h2>
</div>
<?php if (auth()->user()->can('quotes.create')): ?>
<div class="col-auto">
<div class="d-flex align-items-center gap-2">
    <a href="<?= url_to('quote-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill">
        <i class="fas fa-plus me-2"></i><?= lang('FinancialDocuments.newQuote') ?>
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
<h6 class="card-title"><?= lang('FinancialDocuments.quoteName') ?>  <br><span class="card-subtitle font-weight-light text-sm"><?= lang('FinancialDocuments.labelToday') ?></span>  
<br>
<span class="h2"><?= short_number($todaySum) ?></span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-md-6 col-xl d9-none d9-lg-block mb-3">
<div class="card  ">
<div class="card-body">
<h6 class="card-title"><?= lang('FinancialDocuments.quoteName') ?>  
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
<h6 class="card-title mb-1"><?= lang('FinancialDocuments.quoteName') ?> 
<br>
<span class="font-weight-light text-sm"><?= lang('FinancialDocuments.labelPast30Days') ?></span>
<br>
<span class="h2"><?= short_number($past30DaysSum) ?></span>
</h6>
</div>
</div>
</div>
</div>

<div class="row mb-3">

<div class="col-md-2">
<label for="distinctCreatorsFilter" class="form-label"><?= lang('FinancialDocuments.labelCreatedBy') ?></label>    
<select id="distinctCreatorsFilter" class="form-select">
<option value="">All</option>
<?php if (isset($creators_list) && count($creators_list)): ?>

<?php foreach ($creators_list as $creators_item): ?>  

<?php
$creatorFullname = esc($creators_item['first_name'] . ' ' . $creators_item['last_name']);
$creatorFullname = standardize_name($creatorFullname);
?>

<option value="<?= $creatorFullname ?>"><?= $creatorFullname ?></option>    
<?php endforeach; ?>
<?php endif; ?>    
   
</select>
</div>

<div class="col-md-2">
<label for="statusFilter" class="form-label"><?= lang('FinancialDocuments.labelStatus') ?></label>

<select id="statusFilter" class="form-select">
    <option value="">All</option>
    <option value="Pending">Pending</option>
    <option value="Approved">Approved</option>
</select>

</div>

<div class="col-md-6">
</div>
</div>

<x-admin-box>

<div class="table-responsive">
<table data-order='[[ 2, "desc" ]]' id="financialDocumentsDatatable" class="table table-hover align-middle" width="100%" style="width:100%;"></table>
</div>

</x-admin-box>

<div id="modals-container"></div>

<?php $this->endSection(); ?>

<?php $this->section('scripts'); ?>

<script>
var dataSet = [
<?php if (isset($financialDocuments) && count($financialDocuments)): ?>

<?php foreach ($financialDocuments as $f): ?>
<?php
$referenceNumber = $f->reference_number;
$issueDate = $f->issue_date;
$validUntil = $f->valid_until;
$grandTotalAmount = $f->grand_total_amount;
$grandTotalAmount = $f->grand_total_amount;
$createdById = $f->user_id;

$clientWithBank = mb_strtoupper($f->client_with_bank);

if ($grandTotalAmount > 0) {
    $grandTotalAmount = formatDecimal($grandTotalAmount);
}

$client = $clientModel->find($f->client_id);
$user = $userModel->find($createdById);


if ($createdById > 0) {
    $clientName = mb_strtoupper($client->title);
    $clientPhone = $client->phone;
    $createdByFullName = $user->first_name . ' ' . $user->last_name;
    $createdByFullName = standardize_name($createdByFullName);
    
} else {
    $clientName = 'Unassigned';
    $clientPhone = 'Unassigned';
    $createdByFullName = 'Undefined';
}


// Check if can view
if (auth()->user()->can('quotes.view')) {
    $displayShow = '';
} else {
    $displayShow = 'display:none;';
}


// Check if can edit
if (auth()->user()->can('quotes.edit') && $f->approval_status === 'draft') {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

$id = $f->id; // Original ID
$hashId = $f->hash_id; // Hash ID


// Approval status
$approvalStatus = getApprovalBadge(esc($f->approval_status));


// Show link
$showLink = "<li><a class='dropdown-item' href='".url_to('quote-show', $hashId)."'>Show</a></li>";

// Edit link
if (auth()->user()->can('quotes.edit') && $f->approval_status === 'draft') {

$editLink = "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='".url_to('quote-edit', $hashId)."'>". lang('Bonfire.edit') ."</a></li>";
} else {
    $editLink = NULL;
}

// Print link
if (auth()->user()->can('quotes.edit') && $f->approval_status === 'approved') {

$printLink = "<li><hr class='dropdown-divider'></li><li><a target='_new' class='dropdown-item' href='".url_to('quote-print', $hashId)."'>Print</a></li>";
} else {

$printLink = NULL;
}

$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" . $showLink . $editLink . $printLink."</ul></div>";

$clientPhoneOption2 = "<div class='text-secondary' style='font-size: 15px;'>$clientPhone</div>";


$link =
    "<a href='" . url_to('quote-show', $hashId) . "'>" . esc(shorten_title($clientWithBank)) . '</a>';
?>
<?php
echo 
' 
[ 
"' . $link . $clientPhoneOption2 . '", 

"' . $referenceNumber . '",
"' . $issueDate . '",
"' . $grandTotalAmount . '",
"' . $validUntil . '", 
"' . $createdByFullName . '", 
"' . $approvalStatus . '", 
"' . $buttons . '"],
'; 
?> 
<?php endforeach; ?>
<?php endif; ?>
];
$(document).ready(function() {
new DataTable('#financialDocumentsDatatable', {
columns: [
{ title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
{ title: '<?= lang('FinancialDocuments.labelQuoteReferenceNumber') ?>' },
{ title: '<?= lang('FinancialDocuments.labelDate') ?>' },
{ title: '<?= lang('FinancialDocuments.labelAmount') ?>' },
{ title: '<?= lang('FinancialDocuments.labelValidUntil') ?>' },
{ title: '<?= lang('FinancialDocuments.labelCreatedBy') ?>' },
{ title: '<?= lang('FinancialDocuments.labelStatus') ?>' },
{ title: '<?= lang('FinancialDocuments.labelAction') ?>' }
],
pageLength: 25,
layout: {
topEnd: ['pageLength', 'buttons'],
topStart: {
search: {
placeholder: 'Search'
}
},
},

buttons: [
    {
        extend: 'excelHtml5',
        text: '<i class="fa fa-file-excel"></i> Export to Excel',
        title: 'Proformas list',
        className: 'btn btn-success btn-sm me-1',
        exportOptions: { columns: ':visible' }
    }

],

autoWidth: false,
data: dataSet
});

var thtable = $('#financialDocumentsDatatable').DataTable();

$('#statusFilter, #distinctCreatorsFilter').on('change', function () {
        thtable.column(5).search($('#distinctCreatorsFilter').val());
        thtable.column(6).search($('#statusFilter').val());
        thtable.draw();
    });

});
</script>

<?php $this->endSection(); ?>