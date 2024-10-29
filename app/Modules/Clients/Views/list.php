<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<?php
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
//$salesRepId = auth()->id();

//$user = $userModel->find($salesRepId);

//$user = $users->find($userId);
//$clients = $clientModel->where('user_id', $salesRepId)->findAll();
//$salesRepFirstName = esc($user->first_name);
//$salesRepLastName = esc($user->last_name);
?>

<style type="text/css">
table tr button {
opacity: 0;
float: right
}
table tr:hover button {
opacity: 1
}
.mydivhover {
opacity: 0;
}
.mydivhover:hover {
opacity: 1;
}
.card card-header {
opacity: 0;
}
.card card-header:hover {
opacity: 1
}
</style>



<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css">
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Clients.clientTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('clients.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('customer-new') ?>" class="btn btn-primary"><?= lang('Clients.newClient') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

    <x-admin-box>
        
           

            <div class="row">
                <!-- List items -->
                <div class="col-12" >
                    <form action="<?= site_url(ADMIN_AREA . '/customers/delete-batch') ?>" method="post">
                        <?= csrf_field() ?>
                        <!-- include table here -->
                       
                    </form>
                </div>

              <table id="example" class="table table-hover" width="100%" style="width:100%;"></table>

            </div>
        

    </x-admin-box>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>
    $(document).ready(function() {

    $('#customersDatatable').DataTable({
        layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: 'Search here...'
            }
        },

    }
    
    });

} );
</script>


<script>



var dataSet = [
<?php if (isset($client) && count($client)) : ?>
<?php $clientResults = []; ?>

<?php foreach ($client as $c) : ?>

<?php
$user = $userModel->find($c->user_id);


if ($c->user_id > 0) {
    $salesRepFirstName = $user->first_name;
    $salesRepLastName = $user->last_name;
    $fullNameSalesRep = $salesRepFirstName . ' ' . $salesRepLastName;
} else {
    $fullNameSalesRep = 'Unassigned';
}

if (auth()->user()->can('clients.edit')) {
    $displayEdit = "";
} else {
    $displayEdit = "display:none;";
}


$buttons = "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='".url_to('customer-edit', $c->id) . "'>".lang('Bonfire.edit')."</a></li></ul></div>";

$titleLink = esc($c->title);
$titleLink = "<a href='".url_to('customer-edit', $c->id)."'>".esc($c->title)."</a>";

?>

<?php
echo  ' [ "'.$titleLink.'", 
"' . esc($c->contact_person) . '", 
"' . $c->phone . ' ", 
"' . $fullNameSalesRep . ' ", 
"' . $buttons . '" ],';

?>

<?php endforeach ?>
<?php endif ?>

];



$(document).ready(function() {


new DataTable('#example', {
    columns: [
        { title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
        { title: '<?= lang('Clients.labelClientContactPerson') ?>' },
        { title: '<?= lang('Clients.phone') ?>' },
        { title: '<?= lang('Clients.labelClientSalesAgent') ?>' },
        { title: '' }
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

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script> 
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script> 
<?php $this->endSection() ?>
