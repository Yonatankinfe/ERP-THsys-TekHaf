<?php 
use App\Modules\StatusTracker\Models\StatusTrackerModel;
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
$statusTrackerModel = new StatusTrackerModel();

?>

<div class="row">
<div class="col-12">
<div class="table-responsive">
<table id="customersFollowedUpDatatable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</div>


<script>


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



$(document).ready(function() {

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



});

</script>



