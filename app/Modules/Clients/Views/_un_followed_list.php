<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>

<div class="row">
<div class="col-12">
<div class="table-responsive">
<table id="unFollowedListDatatable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</div>


<script>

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

// Unfollowed

new DataTable('#unFollowedListDatatable', {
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

});

</script>



