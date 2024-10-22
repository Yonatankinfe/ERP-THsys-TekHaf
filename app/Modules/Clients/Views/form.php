<?php $this->extend('master') ?>
<?php $this->section('main') ?>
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
<x-admin-box>
<div class="mb-3 row">
<div class="col-md-10"> 
<div class="mb-3 row">
<label for="staticEmail" class="col-sm-2 form-label">Code</label>
<div class="col-sm-10">

<input type="text" hx-target="#code_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/code' ?>"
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
<label for="inputPassword" class="col-sm-2 form-label"><?= lang('Clients.labelClientName') ?></label>
<div class="col-sm-10">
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
<div class="col-md-2">
<div class="checkbox mb-3">
<label class="be-checkbox custom-control custom-checkbox">
<table class="phpmakerlist"><tbody><tr><td><input class="control-input" type="checkbox" name="x_IsInactive[]" value="1"> <span class="control-label">Inactive</span></td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr></tbody></table>
</label>
</div>
</div>
</div>
</x-admin-box>
<x-admin-box>
<form action="<?= $adminLink . 'save' ?>" method="post" class="row g-3 mb-9">
<?= csrf_field() ?>
<?php if (! is_null($client->id)) : ?>
<input type="hidden" name="id" value="<?= $client->id ?>">
<?php endif; ?>
<fieldset class="first">
<div class="row">
<!-- First name -->
<div class="form-group col-12 col-sm-6">
    <label for="tin" class="col-sm-2"><?= lang('Clients.labelClientTIN') ?></label>
     <input type="text" name="tin" class="form-control" autocomplete="off" 
hx-target="#tin_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/tin' ?>" value="<?= old('tin', $client->tin ?? '') ?>">
<div id="tin_error" class="text-danger">
<?php if (has_error('tin')) {
echo error('tin');
} ?>
</div>
</div>


<div class="form-group col-12 col-sm-6">
    <label for="vat" class="col-sm-2"><?= lang('Clients.labelClientVAT') ?></label>
     <input type="text" name="vat" class="form-control" autocomplete="off" 
hx-target="#vat_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/vat' ?>" value="<?= old('vat', $client->vat ?? '') ?>">
<div id="vat_error" class="text-danger">
<?php if (has_error('vat')) {
echo error('vat');
} ?>
</div>
</div>



<div class="row mt-5">
<div class="col-12 col-sm-6">
<h5>Address</h5>
<div class="form-group  mb-3">
<label for="client_address_1">Street Address</label>
<input type="text" name="client_address_1" id="client_address_1" class="form-control" value="">
</div>
<div class="form-group mb-3">
<label for="client_city">Region</label>
<div class="controls">
<input type="text" name="client_city" id="client_city" class="form-control" value="">
</div>
</div>
<div class="form-group mb-3">
<label for="client_state">City</label>
<div class="controls">
<input type="text" name="client_state" id="client_state" class="form-control" value="">
</div>
</div>
</div>
<div class="col-xs-12 col-sm-6">
<h5>Contact information</h5>
<div class="form-group mb-3">
<label for="client_phone"><?= lang('Clients.workPhone') ?></label>
<input type="text" id="work_phone" name="work_phone" class="form-control" autocomplete="off"
hx-target="#phone_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/phone' ?>"
value="<?= old('work_phone', $client->work_phone ?? '') ?>">
<div id="phone_error" class="text-danger">
<?php if (has_error('work_phone')) {
echo error('work_phone');
} ?>
</div>
</div>    
<div class="form-group mb-3">
<label for="primary_email"><?= lang('Clients.primaryEmail') ?></label>
<input type="text" id="primary_email" name="primary_email" class="form-control" autocomplete="off"  
hx-target="#email_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/primary_email' ?>" value="<?= old('primary_email', $client->primary_email ?? '') ?>">
<div id="email_error" class="text-danger">
<?php if (has_error('primary_email')) {
echo error('primary_email');
} ?>
</div>
</div>
<div class="form-group mb-3">
<label for="client_web">Web address</label>
<div class="controls">
<input type="text" name="client_web" id="client_web" class="form-control" value="">
</div>
</div>
<!-- Custom fields -->
</div>
</div>  
</div>             
</fieldset>
<x-button-container>
<x-button><?= lang('Clients.saveClient') ?></x-button>
</x-button-container>
</form>
</x-admin-box>
<?php $this->endSection() ?>