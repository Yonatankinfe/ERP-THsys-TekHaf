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

<div class="table-responsive">
<table data-order='[[ 0, "asc" ]]' id="customersDatatable" class="table table-sm table-hover small" width="100%" style="width:100%">

<thead>
<tr>
<th><?= lang('Clients.labelClientNameOrPerson') ?></th>
<th><?= lang('Clients.tin') ?></th>
<th><?= lang('Clients.labelClientPosition') ?></th>
<th><?= lang('Clients.labelClientPlace') ?></th>
<th><?= lang('Clients.labelClientContactPerson') ?></th>
<th><?= lang('Clients.phone') ?></th>
<th><?= lang('Clients.primaryEmail') ?></th>
<th><?= lang('Clients.labelClientSalesAgent') ?></th>
<th><?= lang('Clients.labelAction') ?></th>
</tr>
</thead>

<tbody>
<?php if (isset($client) && count($client)) : ?>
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

?>



<tr>                    
<?= view('App\Modules\Clients\Views\_row_info', ['c' => $c, 'fullNameSalesRep' => $fullNameSalesRep]) ?>
</tr>
<?php endforeach ?>
<?php endif ?>
</tbody>
</table>

<table id="example" class="table table-sm table-hover small" width="100%" style="width:100%"></table>

</div>