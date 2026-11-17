<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php
use Bonfire\Users\Models\UserModel;
use App\Modules\Clients\Models\ClientModel;
$userModel = new UserModel();
$logInUserId = auth()->id();

$clientModel = new ClientModel();

$user = $userModel->find($logInUserId);

$groups = setting('AuthGroups.groups');
asort($groups);

if (!is_null($client->id)) {
    $client = $clientModel->withDeleted()->find($client->id);

    $userId = $client->user_id;
} else {
    $userId = auth()->id();
}

$LoginId = auth()->id();
?> 

<x-page-head>
<a href="<?= site_url(ADMIN_AREA . '/customers') ?>"
class="back">&larr;
<?= lang('Clients.clientTitle') ?></a>
<h2><?= ! is_null($client->id) ? lang('Clients.editClient') : lang('Clients.newClient') ?>
</h2>
</x-page-head>
<?php if (isset($client) && $client->deleted_at !== null) : ?>
<div class="alert danger">
<?= lang('Clients.clientWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($client->deleted_at)->humanize() ?>.
<a
href="<?= url_to('recycler-restore', 'salesrep', $client->id) ?>"><?= lang('Clients.restoreClient')?></a>
</div>
<?php endif; ?>


<div id="hx_response"></div>

<?php
if (!$user->inGroup('admin', 'superadmin') && ($LoginId != $userId))
if (!$user->inGroup('admin', 'superadmin') && ($LoginId != $userId)) {
  header("Location: $adminLink");
  die();
 
}

?>

<x-admin-box>

<form method="post" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" hx-disabled-elt="find input[type='submit']">

<?= csrf_field() ?>
<?php if (! is_null($client->id)) : ?>
<input type="hidden" name="id" value="<?= $client->id ?>">
<?php endif; ?>

<input type="hidden" id="user_id" name="user_id" value="<?= old('user_id', $client->user_id ?? auth()->id()) ?>">


<div class="mb-3 row">
<div class="col-md-11"> 
<div class="mb-3 row d-none">
<label for="code" class="col-sm-2 form-label">Code</label>
<div class="col-sm-10">

<input type="text" hx-target="#code_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/code' ?>" onblur="this.value=this.value.toUpperCase()" 
id="code" name="code" class="form-control" autocomplete="off"
value="<?= old('code', $client->code ?? '') ?>">
<div id="code_error" class="text-danger">
<?php if (has_error('code')) {
echo error('code');
} ?>
</div>

</div>
</div>
<div class="mb-3 row">
<label for="title" class="col-sm-3 form-label"><?= lang('Clients.labelClientNameOrPerson') ?></label>
<div class="col-sm-9">
<input type="text" hx-target="#title_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/title' ?>"
id="title" name="title" class="form-control" autocomplete="off"
value="<?= old('title', $client->title ?? '') ?>">
<div id="title_error" class="text-danger">
<?php if (has_error('title')) {
echo error('title');
} ?>
</div>
</div>
</div>




</div>
<div class="col-md-12">
<div class="checkbox mb-3 d-none">
<label class="be-checkbox custom-control custom-checkbox">
<table class="phpmakerlist"><tbody><tr><td><input class="control-input" type="checkbox" name="x_IsInactive[]" value="1"> <span class="control-label">Inactive</span></td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr></tbody></table>
</label>
</div>
</div>
</div>
</x-admin-box>

<x-admin-box>
	


<fieldset class="first">

<div class="row mt-3 mx-2">


<div class="col-12 col-sm-6">

<h5>General</h5>
<div class="form-floating mb-3">
<input type="number" name="tel" class="form-control" minlength="10" maxlength="10" placeholder="" autocomplete="off" 
hx-target="#tin_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/tin' ?>" value="<?= old('tin', $client->tin ?? '') ?>">
<label for="tin"><?= lang('Clients.labelClientTIN') ?></label>
<div id="tin_error" class="text-danger">
<?php if (has_error('tin')) {
echo error('tin');
} ?>
</div>
</div>

<div class="form-floating mb-3" style="display: none;">
  <select class="form-select" id="gender" name="gender" >
    <option value="">Select</option>
    <option value="male">Male</option>
    <option value="female">Female</option>
    </select>
  <label for="gender">Gender</label>
</div>




<div class="form-floating mb-3">


<select name="region_id" id="region_id" class="form-control">
    <option value="">Choose...</option>
            <?php foreach ($regions as $region) : ?>
                <option value="<?= $region->id ?>" <?php if (isset($client) && $client->region_id == $region->id) : ?>
                            selected <?php endif ?>>
                            <?= $region->title ?>
                        </option>
            <?php endforeach; ?>
        </select>



<label for="region_id">Region</label>
</div>


<div class="form-floating mb-3">
<input type="text" class="form-control" id="city" name="city" placeholder="" value="<?= old('city', $client->city ?? '') ?>">
<label for="city">City</label>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="place" name="place" placeholder="" value="<?= old('place', $client->place ?? '') ?>">
<label for="place">Place</label>
</div>


<div class="form-floating mb-3">
<input type="text" class="form-control" id="address" name="address" placeholder="" value="<?= old('address', $client->address ?? '') ?>">
<label for="address">Address</label>
</div>

<div class="form-floating">
  <textarea class="form-control" placeholder="" id="notes" name="notes" style="height: 100px"><?= old('notes', $client->notes ?? '') ?></textarea>
  <label for="notes">Remarks</label>
</div>


</div>
<div class="col-xs-12 col-sm-6">
<h5>Contact information</h5>

<div class="form-floating mb-3">
<input type="text" id="position" name="position" class="form-control" placeholder="" autocomplete="off"
value="<?= old('position', $client->position ?? '') ?>">
<label for="position"><?= lang('Clients.labelClientPosition') ?></label>
<div id="position_error" class="text-danger">
<?php if (has_error('position')) {
echo error('position');
} ?>
</div>
</div>

<div class="form-floating mb-3">
<input type="text" id="contact_person" name="contact_person" class="form-control" placeholder="" autocomplete="off" 
value="<?= old('contact_person', $client->contact_person ?? '') ?>">
<label for="contact_person"><?= lang('Clients.labelClientContactPerson') ?></label>
</div>




<div class="form-floating mb-3">
<input type="text" id="phone" name="phone" class="form-control" placeholder="" autocomplete="off"
hx-target="#cell_phone_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/phone' ?>"
value="<?= old('phone', $client->phone ?? '') ?>">
<label for="phone"><?= lang('Clients.labelClientCellPhone') ?></label>
<div id="cell_phone_error" class="text-danger">
<?php if (has_error('phone')) {
echo error('phone');
} ?>
</div>
</div>

<div class="form-floating mb-3">
<input type="email" id="primary_email" name="primary_email" class="form-control" placeholder="" autocomplete="off"
hx-target="#email_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/primary_email' ?>"
value="<?= old('primary_email', $client->primary_email ?? '') ?>">
<label for="primary_email"><?= lang('Clients.primaryEmail') ?></label>
<div id="email_error" class="text-danger">
<?php if (has_error('primary_email')) {
echo error('primary_email');
} ?>
</div>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="web" name="web" placeholder="" value="<?= old('web', $client->web ?? '') ?>">
<label for="web"><?= lang('Clients.labelClientWeb') ?></label>

</div>


</div>
</div>  
        
</fieldset>
<x-button-container>
<x-button><?= lang('Clients.saveClient') ?></x-button>
</x-button-container>
</form>
</x-admin-box>
<br/>
<?php $this->endSection() ?>