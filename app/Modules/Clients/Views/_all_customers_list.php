<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>

<div class="row">
<div class="col-12">
<div class="table-responsive">
<table id="allCustomersDatatable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</div>
</div>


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

});

</script>



