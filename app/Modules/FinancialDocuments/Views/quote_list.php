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
<a href="<?= url_to('quote-new') ?>" class="btn btn-primary"><?= lang(
    'FinancialDocuments.newQuote',
) ?></a>
</div>
<?php endif; ?>
</div>
</x-page-head>
<x-admin-box>
<div class="row">
<div class="table-responsive">
<table data-order='[[ 1, "desc" ]]' id="financialDocumentsDatatable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</x-admin-box>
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
if (auth()->user()->can('quotes.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

$id = $f->id; // Original ID
$hashId = $f->hash_id; // Hash ID


// Approval status
$approvalStatus = getApprovalBadge($f->approval_status);


$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style=''><a class='dropdown-item' href='" . url_to('quote-show', $hashId) . "'>Show</a></li><li><hr class='dropdown-divider'></li><li style='$displayEdit'><a class='dropdown-item' href='" . url_to('quote-edit', $hashId) . "'>" . lang('Bonfire.edit') . '</a></li></ul></div>';

$clientPhoneOption2 = "<div class='text-secondary' style='font-size: 15px;'>$clientPhone</div>";


$link =
    "<a href='" . url_to('quote-show', $hashId) . "'>" . shorten_title($clientName) . '</a>';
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
 