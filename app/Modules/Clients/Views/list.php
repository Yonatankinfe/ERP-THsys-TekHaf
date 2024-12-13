<?php 
use App\Modules\StatusTracker\Models\StatusTrackerModel;
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
$statusTrackerModel = new StatusTrackerModel();

//use Bonfire\Auth\Actions\EmailActivator;

$this->extend('master'); ?>

<?php $this->section('main'); ?>

    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Clients.clientTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('clients.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to(
                        'customer-new',
                    ) ?>" class="btn btn-primary text-decoration-none"><?= lang(
    'Clients.newClient',
) ?></a>
                </div>
            <?php endif; ?>
        </div>
    </x-page-head>


<ul class="nav nav-tabs nav-fill" data-bs-toggle="tabs" style="margin-bottom: -2px;">

<li class="nav-item">
<a href="#tabs-all-customers" class="nav-link active" data-bs-toggle="tab">
All
</a>
</li>


<li class="nav-item">
<a href="#tabs-customers-followedup" class="nav-link" data-bs-toggle="tab">
Followed up
</a>
</li>

<li class="nav-item">
<a href="#tabs-customers-not-followedup" class="nav-link" data-bs-toggle="tab">
Not followed up
</a>
</li>

</ul>

<x-admin-box>  

<div class="tab-content">

<div class="tab-pane active show" id="tabs-all-customers">

<div class="row">
<div class="col-12">

<div class="table-responsive">
<table id="allCustomersDatatable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>


</div>
</div>

</div>


<div class="tab-pane" id="tabs-customers-followedup">

<div class="row">
<div class="col-12">
<div class="table-responsive">    
<table data-order='[[ 4, "desc" ]]' id="customersFollowedUpDatatable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</div>

</div>


<div class="tab-pane" id="tabs-customers-not-followedup">
<div class="row">
<div class="col-12">
<?php // print_r($customersNotFollowedUp); ?>

<div class="table-responsive">
<table id="customersNotFollowedUpDatatable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</div>
</div>

</div>




</x-admin-box>

<?php $this->endSection(); ?>

<?php $this->section('scripts'); ?>

<script>

var dataSet = [
<?php if (isset($client) && count($client)): ?>
<?php $clientResults = []; ?>

<?php foreach ($client as $c): ?>

<?php
$user = $userModel->find($c->user_id);


$loggedInUserId = auth()->id();


$salesRepId = $c->user_id;

$fullNameSalesRep = ($loggedInUserId === $c->user_id) ? 'Me' : 'Unassigned';


$fullNameSalesRep = 'Unassigned';

 if ($salesRepId) {
            if ($salesRepId == $loggedInUserId) {
                $fullNameSalesRep = 'Me';
            } else {
                
                $salesRep = $userModel->find($c->user_id);

                if ($salesRep) {
                    $fullNameSalesRep = $user->first_name . ' ' . $user->last_name;
                    $fullNameSalesRep = standardize_name($fullNameSalesRep);
                }
            }
        }

/*

if ($c->user_id > 0) {
    $salesRepFirstName = $user->first_name;
    $salesRepLastName = $user->last_name;
    $fullNameSalesRep = $salesRepFirstName . ' ' . $salesRepLastName;
    $fullNameSalesRep = standardize_name($fullNameSalesRep);
} else {
    $fullNameSalesRep = 'Unassigned';
}

*/

if (auth()->user()->can('clients.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

$id = $c->id; // Original ID
$hashId = $c->hash_id; // Original ID
$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('customer-edit', $hashId) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';
$title = esc(mb_strtoupper(shorten_title($c->title)));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('customer-show', $hashId) . "'>" . $title . '</a>';
?>

<?php echo ' [ "' .
    $titleLink .
    '", 
"' .
    $c->tin .
    '",
"' .
    standardize_name(esc($c->contact_person)) .
    '",
"' .
    $c->phone .
    '",
"' .
    $fullNameSalesRep .
    '",
"' .
    date('H:i - d-M-y', strtotime($c->created_at)) .
    '", 
"' .
    $buttons .
    '" ],'; ?>

<?php endforeach; ?>
<?php endif; ?>

];


// Customers followed-up
var dataSetCustomersFollowedUp = [
<?php if (isset($customersFollowedUp) && count($customersFollowedUp)): ?>
<?php $clientResults = []; ?>

<?php foreach ($customersFollowedUp as $followed): ?>

<?php
$user = $userModel->find($followed->user_id);

$loggedInUserId = auth()->id();

$salesRepId = $followed->user_id;

$fullNameSalesRep = ($loggedInUserId === $followed->user_id) ? 'Me' : 'Unassigned';


$fullNameSalesRep = 'Unassigned';

 if ($salesRepId) {
            if ($salesRepId == $loggedInUserId) {
                $fullNameSalesRep = 'Me';
            } else {
                
                $salesRep = $userModel->find($followed->user_id);

                if ($salesRep) {
                    $fullNameSalesRep = $user->first_name . ' ' . $user->last_name;
                    $fullNameSalesRep = standardize_name($fullNameSalesRep);
                }
            }
        }


if (auth()->user()->can('clients.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

$id = $followed->id; // Original ID
$hashId = $followed->hash_id; // Original ID
$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('customer-edit', $hashId) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';
$title = esc(mb_strtoupper(shorten_title($followed->title)));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('customer-show', $hashId) . "'>" . $title . '</a>';


$createdAt = $statusTrackerModel->getLatestCreatedAt('client', $id);

$nextFollowUpDate = $statusTrackerModel->getLatestNextFollowUpDate('client', $id, $createdAt);


$status = getFollowUpStatus($nextFollowUpDate);

?>


<?php
echo 
' 
[ 
"' . $titleLink . '", 
"' . $followed->phone . '",
"' . $nextFollowUpDate . '", 
"' . $fullNameSalesRep . '",
"' . $createdAt . '", 
"' . $status . '",
"' . $buttons . '"],
'; 
?> 




<?php endforeach; ?>
<?php endif; ?>

];


// Customers not followed-up
var dataSetCustomersNotFollowedUp = [
<?php if (isset($customersNotFollowedUp) && count($customersNotFollowedUp)): ?>


<?php foreach ($customersNotFollowedUp as $notFollowed): ?>

<?php
$user = $userModel->find($notFollowed['user_id']);

$loggedInUserId = auth()->id();

$salesRepId = $notFollowed['user_id'];

$fullNameSalesRep = ($loggedInUserId === $notFollowed['user_id']) ? 'Me' : 'Unassigned';


$fullNameSalesRep = 'Unassigned';

 if ($salesRepId) {
            if ($salesRepId == $loggedInUserId) {
                $fullNameSalesRep = 'Me';
            } else {
                
                $salesRep = $userModel->find($notFollowed['user_id']);

                if ($salesRep) {
                    $fullNameSalesRep = $user->first_name . ' ' . $user->last_name;
                    $fullNameSalesRep = standardize_name($fullNameSalesRep);
                }
            }
        }



if (auth()->user()->can('clients.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

$id = $notFollowed['id']; // Original ID
$hashId = $notFollowed['hash_id']; // Original ID
$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('customer-edit', $hashId) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';
$title = esc(mb_strtoupper(shorten_title($notFollowed['title'])));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('customer-show', $hashId) . "'>" . $title . '</a>';
?>

<?php
echo 
' 
[ 
"' . $titleLink . '", 
"' . $notFollowed['tin'] . '",
"' . standardize_name(esc($notFollowed['contact_person'])) . '", 
"' . $notFollowed['phone'] . '", 
"' . $fullNameSalesRep . '",
"' . $buttons . '"],
'; 
?> 

<?php endforeach; ?>
<?php endif; ?>

];


$(document).ready(function() {

new DataTable('#allCustomersDatatable', {
    columns: [
        { title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
        { title: '<?= lang('Clients.labelClientTIN') ?>' },
        { title: '<?= lang('Clients.labelClientContactPerson') ?>' },
        { title: '<?= lang('Clients.phone') ?>' },
        { title: '<?= lang('Clients.labelClientSalesAgent') ?>' },
        { title: '<?= lang('Clients.headingCreated') ?>' },
        { title: 'Action' }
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


// Customers followed up
new DataTable('#customersFollowedUpDatatable', {
    columns: [
        { title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
        { title: '<?= lang('Clients.phone') ?>' },
             
        { title: '<?= lang('Clients.labelClientNextFollowUpDate') ?>' },
        { title: '<?= lang('Clients.labelClientSalesAgent') ?>' },   
        { title: '<?= lang('Clients.headingCreated') ?>' },
        { title: '<?= lang('Clients.labelClientStatus') ?>' },
        { title: 'Action' }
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
    data: dataSetCustomersFollowedUp
});


// 

new DataTable('#customersNotFollowedUpDatatable', {
    columns: [
        { title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
        { title: '<?= lang('Clients.labelClientTIN') ?>' },
        { title: '<?= lang('Clients.labelClientContactPerson') ?>' },
        { title: '<?= lang('Clients.phone') ?>' },
        { title: '<?= lang('Clients.labelClientSalesAgent') ?>' },
        { title: 'Action' }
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
    data: dataSetCustomersNotFollowedUp
});

} );

</script>


<?php $this->endSection(); ?>
 