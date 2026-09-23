<?php $this->extend('master') ?>
<?php
use Bonfire\Users\Models\UserModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
$userModel = new UserModel();
$financialDocumentModel = new FinancialDocumentModel();
?>
<?php $this->section('main') ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/customers') ?>"
class="back">&larr;
<?= lang('Clients.clientTitle') ?></a>

</div>
<?php if (auth()->user()->can('clients.edit')): ?>
<div class="col-auto">

<a class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-4 rounded-pill mb-1 me-1"
hx-get="<?= url_to('customer-new-status-followup' , $client->hash_id); ?>"
hx-boost="true"
hx-target="#modals-container"
hx-trigger="click"
hx-swap="innerHTML"
_="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
<?= lang('StatusTracker.newStatus') ?>
</a>

<a class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-4 rounded-pill mb-1 me-1"
hx-get="<?= url_to('customer-new-interest' , $client->hash_id); ?>"
hx-boost="true"
hx-target="#modals-container"
hx-trigger="click"
hx-swap="innerHTML"
_="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
<?= lang('Clients.newClientInterest') ?>
</a>

<a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-4 rounded-pill mb-1" href="<?= url_to('customer-edit', $client->hash_id) ?>"><?= lang('Clients.edit') ?></a>
</div>
<?php endif ?>
</div>
</x-page-head>



<span style="font-size: 1.75rem;"><?= mb_strtoupper($client->title) ?></span>
<div class="row">
<div class="col-12 col-sm-12 col-md-8 mb-3">
<div class="card border rounded-3 shadow-sm h-100">
<div class="card-body" style="min-height: 200px;">
<div class="row">
<div class="col-md-7">
<h5><?= lang('Clients.labelClientDetails') ?></h5>

<div class="mb-1">
<?php if (!empty($client->tin)): ?>
<?= lang('Clients.labelClientTIN') ?>: <?= $client->tin ?>
<?php endif ?>
</div>
<div class="mb-1">
<?php if (!empty($client->place)): ?>
<?= lang('Clients.labelClientPlace') ?>: <?= standardize_name($client->place) ?>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($client->city)): ?>
<?= lang('Clients.labelClientCity') ?>: <?= standardize_name($client->city) ?>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($client->zone)): ?>
<?= lang('Clients.labelClientZone') ?>: <?= standardize_name($client->zone) ?>
<?php endif ?>

<?php if (!empty($client->wereda)): ?>
<?= lang('Clients.labelClientWereda') ?>: <?= standardize_name($client->wereda) ?>
<?php endif ?>

<?php if (!empty($client->kebele)): ?>
<?= lang('Clients.labelClientKebele') ?>: <?= standardize_name($client->kebele) ?>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($client->address)): ?>
<?= lang('Clients.labelClientAddress') ?>: <?= $client->address ?>
<?php endif ?>
</div>

<div class="mb-1">
<?php if ($client->region_id > 0): ?>
<?= lang('Clients.labelClientRegion') ?>: <?= standardize_name($regionTitle) ?>
<?php endif ?>
</div>

<p class="mb-0 mt-3"><strong><?= lang('Clients.labelHistory') ?></strong></p>
<div class="text-secondary"><?= lang('Clients.labelAddedBy') ?> <?= standardize_name($agent->first_name) ?> <?= standardize_name($agent->last_name) ?></div>
<div class="text-secondary"><?= lang('Clients.labelAddedToClients') ?>: 
<?=  date('H:i - d-M-y', strtotime($client->created_at)) ?> 
(<?= $client->created_at !== null ? $client->created_at->humanize() : '' ?>)
</div> 

<div class="text-secondary"><?= lang('Clients.labelLastEdited') ?>: 
<?=  date('H:i - d-M-y', strtotime($client->updated_at)) ?> 
(<?= $client->updated_at !== null ? $client->updated_at->humanize() : '' ?>)
</div> 


</div>
<div class="col-md-5">
<h5><?= lang('Clients.labelContactDetails') ?></h5>

<div class="mb-1">
<?php if (!empty($client->contact_person)): ?>
<b><?= esc(standardize_name($client->contact_person)) ?></b>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($client->position)): ?>
<i class="fas fa-id-badge me-2"></i><?= esc(standardize_name($client->position)) ?>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($client->phone)): ?>
<i class="fas fa-phone me-2"></i><a class="text-secondary" href="tel: <?= $client->phone ?>"><?= $client->phone ?></a>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($client->phone2)): ?>
<i class="fas fa-phone me-2"></i><a class="text-secondary" href="tel: <?= $client->phone2 ?>"><?= $client->phone2 ?></a>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($client->phone3)): ?>
<i class="fas fa-phone me-2"></i><a class="text-secondary" href="tel: <?= $client->phone3 ?>"><?= $client->phone3 ?></a>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($client->primary_email)): ?>
<i class="fas fa-envelope me-2"></i><a class="text-secondary" href="mailto: <?= $client->primary_email ?>"><?= $client->primary_email ?></a>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($client->web)): ?>
<i class="fas fa-globe me-2"></i><a href="http://<?= $client->web ?>" target="_new"><?= $client->web ?></a>
<br> 
<?php endif ?>
</div>


</div>
</div>
</div>
</div>
</div>
<div class="col-12 col-sm-12 col-md-4 mb-3">
<div class="card border rounded-3 shadow-sm h-100">
<div class="card-body">
<h3 class="card-title">Transactions</h3>
<div class="container">
<li>Proformas amount to date: ETB <?= number_format($proformasTotalAmountToDate, 2) ?></li>
<li>Sales amount to date: ETB <?= number_format($salesTotalAmountToDate, 2) ?></li>
</div>
</div>
</div>
</div>
</div>

<div class="card border rounded-3 shadow-sm mt-4 mb-5">
<div class="card-body p-0">
<div class="embed-responsive embed-responsive-4by3" style="max-height: 450px; min-height: 450px;">
<iframe loading="lazy" class="embed-responsive-item" src="https://maps.google.it/maps?q=<?= urlencode(trim($client->place)) ?? "Kirkos" ?>&output=embed&z=14" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
</div>
</div>

<ul class="nav nav-tabs nav-fill" data-bs-toggle="tabs" style="margin-bottom: -2px;">
<li class="nav-item">
<a href="#tabs-status" class="nav-link active" data-bs-toggle="tab">
<?= lang('Clients.labelClientStatus') ?>
</a>
</li>

<li class="nav-item">
<a href="#tabs-item-interest" class="nav-link" data-bs-toggle="tab">
<?= lang('Clients.labelInterest') ?>
</a>
</li>

<li class="nav-item">
<a href="#tabs-proforma" class="nav-link" data-bs-toggle="tab">
<?= lang('Clients.labelProformas') ?>
</a>
</li>

<li class="nav-item">
<a href="#tabs-sales" class="nav-link" data-bs-toggle="tab">
<?= lang('Clients.labelSales') ?>
</a>
</li>

</ul>

<x-admin-box>

<div class="tab-content">
<div class="tab-pane active show" id="tabs-status">
<div class="row">
<div class="col-12">
<div class="table-responsive">

<table data-order='[[ 6, "desc" ]]' id="followUpTable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</div>
</div>

<div class="tab-pane" id="tabs-item-interest">

<div class="row">
<div class="col-12">
<div class="table-responsive">          
<table data-order='[[ 7, "desc" ]]' id="itemsInterestTable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</div>

</div>


<div class="tab-pane" id="tabs-proforma">

<div class="row">
<div class="col-12">
<div class="table-responsive">			
<table data-order='[[ 1, "desc" ]]' id="proformaTable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</div>

</div>

<div class="tab-pane" id="tabs-sales">

<div class="row">
<div class="col-12">
<div class="table-responsive">			
<table data-order='[[ 3, "desc" ]]' id="salesTable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</div>

</div>

</div>

</x-admin-box>

<div id="modals-container"></div>
<br/>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>

var dataSet = [ ];

var dataSetStatusFollowUp = [ 

<?php if (isset($statuses) && count($statuses)) : ?>
<?php foreach ($statuses as $status) : ?>

<?php
$userFullName = esc($status->user_first_name) . ' ' . esc($status->user_last_name);
$userFullName = standardize_name($userFullName);

$feedbackText = esc($status->feedback_text);


$notes = esc($status->notes);
$notes = str_replace(["'", '"', '.', "\r", "\n"], '', $notes);

$feedbackAndNotes = $feedbackText . "<br><small class='text-body-secondary'>$notes</small>";


$buttons = "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'></ul></div>";


echo  ' [ "'.esc($status->follow_up_date).'", 
"' . $feedbackAndNotes . '",
"' . standardize_name(esc($status->priority)) . '",
"' . getStatusTypeName(esc($status->status)) . '",
"' . esc($status->next_follow_up_date) . '",
"' . $userFullName . '",

"' . $status->created_at . '", 
"' . $buttons . '" ],';

?>

<?php endforeach ?>
<?php endif ?>

];

var dataSetItemInterests = [ 
<?php if (isset($interests) && count($interests)) : ?>
<?php foreach ($interests as $interest) : ?>

<?php
$userFullName = esc($interest['user_first_name']) . ' ' . esc($interest['user_last_name']);
$userFullName = standardize_name($userFullName);
$interestLevelName = getInterestLevelName(esc($interest['interest_level']));
$interestNotes = str_replace(["'", '"', '.', "\r", "\n"], '', esc($interest['notes']));

$buttons = "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'></ul></div>";


echo  ' [ "'.esc($interest['item_code']).'", 
"' . esc(standardize_name($interest['item_title'])) . '",
"' . esc($interest['quantity']) . '",
"' . $interestLevelName . '",
"' . $userFullName . '",
"' . $interestNotes . '", 
"' . date('H:i - d-M-y', strtotime($interest['created_at'])) . '", 
"' . $buttons . '" ],';

?>

<?php endforeach ?>
<?php endif ?>
];



var dataSetProformas = [
<?php if (isset($quotes) && count($quotes)) : ?>
<?php foreach ($quotes as $quote) : ?>

<?php
$quoteApprovalStatus = getApprovalBadge(esc($quote->approval_status));
$quoteHashId = $quote->hash_id; // Hash ID

// Show link
$quoteShowLink = "<li><a class='dropdown-item' href='".url_to('quote-show', $quoteHashId)."'>Show</a></li>";


// Print link
if (auth()->user()->can('quotes.edit') && $quote->approval_status === 'approved') {

$quotePrintLink = "<li><hr class='dropdown-divider'></li><li><a target='_new' class='dropdown-item' href='".url_to('quote-print', $quoteHashId)."'>Print</a></li>";
} else {

$quotePrintLink = NULL;
}


$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" . $quoteShowLink . $quotePrintLink . "</ul></div>";


echo  
' 
[ 
"'.esc($quote->reference_number).'", 
"'.esc($quote->issue_date).'", 
"'.number_format(esc($quote->grand_total_amount), 2).'", 
"'.esc($quote->valid_until).'", 
"'.$quoteApprovalStatus.'", 
"' . $buttons . '" ],';

?>

<?php endforeach ?>
<?php endif ?>
];


var dataSetSales = [
<?php if (isset($sales) && count($sales)) : ?>
<?php foreach ($sales as $sales_item) : ?>

<?php
$salesApprovalStatus = getApprovalBadge(esc($sales_item->approval_status));
$salesHashId = $sales_item->hash_id;

$salesType = esc($financialDocumentModel->getSalesTypeLabel($sales_item->type));
$salesType = standardize_name($salesType);

// Show link
$salesShowLink = "<li><a class='dropdown-item' href='".url_to('salesinvoice-show', $salesHashId)."'>Show</a></li>";


// Print link
$salesPrintLink = "<li><hr class='dropdown-divider'></li><li><a target='_new' class='dropdown-item' href='".url_to('salesinvoice-print', $salesHashId)."'>Print</a></li>";

$salesButtons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" . $salesShowLink . $salesPrintLink . "</ul></div>";


echo  
' 
[ 
"' . esc($sales_item->reference_number) . '", 
"' . esc($sales_item->fs_number) . '", 
"' . $salesType . '", 
"' . esc($sales_item->issue_date) . '",
"' . number_format(esc($sales_item->grand_total_amount), 2) . '",
"' . $salesButtons . '" ],';

?>

<?php endforeach ?>
<?php endif ?>
];





new DataTable('#followUpTable', {
    columns: [
        { title: '<?= lang('Clients.labelDate') ?>' },
        { title: '<?= lang('Clients.labelFeedBackAndRemarks') ?>' },
        { title: '<?= lang('Clients.labelPriority') ?>' },
        { title: '<?= lang('Clients.labelStatus') ?>' },
        { title: '<?= lang('Clients.labelClientNextFollowUpDate') ?>' },
        { title: '<?= lang('Clients.labelAgent') ?>' },        
        { title: '<?= lang('Clients.labelCreated') ?>' }
        
    ],
    data: dataSetStatusFollowUp,
     layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: '<?= lang('Clients.labelSearch') ?>'
            }
        },

    }
});


new DataTable('#itemsInterestTable', {
    columns: [
        { title: '<?= lang('Clients.labelCode') ?>' },
        { title: '<?= lang('Clients.labelTitle') ?>' },
        { title: '<?= lang('Clients.labelQuantity') ?>' },
        { title: '<?= lang('Clients.labelInterestLevel') ?>' },
        { title: '<?= lang('Clients.labelAgent') ?>' },
        { title: '<?= lang('Clients.labelRemarks') ?>' },
        { title: '<?= lang('Clients.labelCreated') ?>' },
        { title: '<?= lang('Clients.labelAction') ?>' }
        
        
    ],
    data: dataSetItemInterests,
     layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: '<?= lang('Clients.labelSearch') ?>'
            }
        },

    }
});


new DataTable('#proformaTable', {
    columns: [
        { title: '<?= lang('Clients.labelQuoteReferenceNumber') ?>' },
        { title: '<?= lang('Clients.labelDate') ?>' },
        { title: '<?= lang('Clients.labelAmount') ?>' },
        { title: '<?= lang('Clients.labelValidUntil') ?>' },
        { title: '<?= lang('Clients.labelStatus') ?>' },
        { title: '<?= lang('Clients.labelAction') ?>' }
        
    ],
    data: dataSetProformas,
     layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: '<?= lang('Clients.labelSearch') ?>'
            }
        },

    }
});


new DataTable('#salesTable', {
    columns: [
        { title: '<?= lang('FinancialDocuments.labelSalesInvoiceReferenceNumberPlaceholder') ?>' },
        { title: '<?= lang('FinancialDocuments.labelFSNumber') ?>' },
        { title: '<?= lang('FinancialDocuments.labelSalesType') ?>' },
        { title: '<?= lang('FinancialDocuments.labelDate') ?>' },
        { title: '<?= lang('FinancialDocuments.labelSalesInvoiceTotal') ?>' },
        { title: '<?= lang('Clients.labelAction') ?>' }
        
    ],
    data: dataSetSales,
     layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: '<?= lang('Clients.labelSearch') ?>'
            }
        },

    }
});

</script>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; 
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; 
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
    });

    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>

<?php $this->endSection() ?>