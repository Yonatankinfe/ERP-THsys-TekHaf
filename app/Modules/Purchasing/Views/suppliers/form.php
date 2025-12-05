<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();

$userId = auth()->id();
$user = $userModel->find($userId);

$this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/purchasing/suppliers') ?>"
class="back">&larr;
<?= lang('Purchasing.suppliersTitle') ?></a>
<h2><?= ! is_null($supplier->id) ? lang('Purchasing.editSupplierPage') : lang('Purchasing.newSupplierPage') ?>
</h2>
</div>
<?php if (is_null($supplier->id)) : ?>
<div class="col-auto">

<a href="<?= url_to('supplier-new') ?>" class="d-inline-flex align-items-center btn btn-secondary text-decoration-none px-3 rounded-pill">New</a>
</div>
<?php endif ?>


<?php if (isset($supplier->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('supplier-show', $supplier->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('Purchasing.show') ?></a>
</div>
<?php endif ?>

</div>
</x-page-head>


<div id="hx_response"></div>    

<form id="myForm" method="post" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML">


<x-admin-box>


<?= csrf_field() ?>
<?php if (! is_null($supplier->id)) : ?>
<input type="hidden" name="id" value="<?= $supplier->id ?>">
<?php endif; ?>

<?php if (! is_null($supplier->hash_id)) : ?>
<input type="hidden" name="hash_id" value="<?= $supplier->hash_id ?>">
<?php endif; ?>



<input type="hidden" id="user_id" name="user_id" value="<?= old('user_id', $supplier->user_id ?? auth()->id()) ?>">

<div class="mb-3 row">
             
<div class="col-md-12"> 

<div class="mb-3 row">
<label for="name" class="col-sm-2 form-label"><?= lang('Purchasing.labelSupplierName') ?></label>
<div class="col-sm-10">

<input type="text" onblur="this.value=this.value.toUpperCase()" hx-target="#title_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/name' ?>"
id="name" name="name" class="form-control" autocomplete="off"
value="<?= old('name', trim($supplier->name) ?? '') ?>">


<div id="title_error" class="text-danger">
<?php if (has_error('name')) {
echo error('name');
} ?>
</div>
</div>
</div>


<div class="row">
  <label for="tin" class="col-sm-2 form-label"><?= lang('Purchasing.labelTin') ?></label>
  <div class="col-sm-10">
    <input type="tel" name="tin" id="tin" class="form-control" minlength="10" maxlength="10" placeholder="" autocomplete="off" 
hx-target="#tin_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/tin' ?>" value="<?= old('tin', $supplier->tin ?? '') ?>">
<div id="tin_error" class="text-danger">
<?php if (has_error('tin')) {
echo error('tin');
} ?>
</div>
  </div>
</div>



</div>

</div>
</x-admin-box>

<x-admin-box>
	
<fieldset class="first">

<div class="row mt-3">

<div class="col-12 col-md-6">

<h5><?= lang('Purchasing.labelGeneral') ?></h5>

<div class="form-floating mb-3">

<select name="region_id" id="region_id" class="form-control">
    <option value=""><?= lang('Purchasing.labelChoose') ?></option>
            <?php foreach ($regions as $region) : ?>
                <option value="<?= $region->id ?>" <?php if (isset($supplier) && $supplier->region_id == $region->id) : ?>
                            selected <?php endif ?>>
                            <?= mb_strtoupper(mb_strtolower($region->title)) ?>
                        </option>
            <?php endforeach; ?>
</select>

<label for="region_id"><?= lang('Purchasing.labelRegion') ?></label>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="city" name="city" placeholder="" value="<?= old('city', trim($supplier->city) ?? '') ?>">
<label for="city"><?= lang('Purchasing.labelCity') ?></label>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="place" name="place" placeholder="" value="<?= old('place', trim($supplier->place) ?? '') ?>">
<label for="place"><?= lang('Purchasing.labelPlace') ?></label>
</div>

<div class="row">
<div class="col-md-5">
<!-- Zone -->
<div class="form-floating mb-3">
<input type="text" class="form-control" id="zone" name="zone" placeholder="" value="<?= old('zone', trim($supplier->zone) ?? '') ?>">
<label for="zone"><?= lang('Purchasing.labelZone') ?></label>
</div>
</div>

<div class="col-md-4">
<!-- Wereda  -->
<div class="form-floating mb-3">
<input type="text" class="form-control" id="wereda" name="wereda" placeholder="" value="<?= old('wereda', trim($supplier->wereda) ?? '') ?>">
<label for="wereda"><?= lang('Purchasing.labelWereda') ?></label>
</div>
</div>

<div class="col-md-3">

<!-- Kebele -->
<div class="form-floating mb-3">
<input type="text" class="form-control" id="kebele" name="kebele" placeholder="" value="<?= old('kebele', trim($supplier->kebele) ?? '') ?>">
<label for="kebele"><?= lang('Purchasing.labelKebele') ?></label>
</div>
</div>

</div>



<div class="form-floating mb-3">
  <textarea class="form-control" placeholder="" id="notes" name="notes" style="height: 100px"><?= old('notes', trim($supplier->notes) ?? '') ?></textarea>
  <label for="notes"><?= lang('Purchasing.labelNotes') ?></label>
</div>


</div>
<div class="col-12 col-md-6">
<h5><?= lang('Purchasing.labelContactInformation') ?></h5>

<div class="form-floating mb-3">
<input type="text" id="contact_person" name="contact_person" class="form-control" placeholder="<?= lang('Purchasing.labelContactPerson') ?>" autocomplete="off" 
value="<?= old('contact_person', standardize_name($supplier->contact_person) ?? '') ?>">
<label for="contact_person"><?= lang('Purchasing.labelContactPerson') ?></label>
</div>


<div class="form-floating mb-3">

<input type="tel" id="phone" name="phone" class="form-control" placeholder="+251 00 000 0000" autocomplete="off"
hx-target="#cell_phone_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/phone' ?>"
value="<?= old('phone', trim($supplier->phone) ?? '') ?>">

<label for="phone"><?= lang('Purchasing.labelPhone') ?></label>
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
value="<?= old('primary_email', $supplier->primary_email ?? '') ?>">
<label for="primary_email"><?= lang('Purchasing.labelEmailAddress') ?></label>
<div id="email_error" class="text-danger">
<?php if (has_error('primary_email')) {
echo error('primary_email');
} ?>
</div>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="web" name="web" placeholder="" value="<?= old('web', trim($supplier->web) ?? '') ?>">
<label for="web"><?= lang('Purchasing.labelWeb') ?></label>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="address" name="address" placeholder="" value="<?= old('address', trim($supplier->address) ?? '') ?>">
<label for="address"><?= lang('Purchasing.labelAddress') ?></label>
</div>

</div>
</div>  
        
</fieldset>

<x-button-container>
<button type="submit" id="saveProformaBtn" class="d-inline-flex align-items-center btn btn-primary btn-lg text-decoration-none px-4 rounded-pill"><?= lang('Purchasing.saveSupplier') ?></button>
</x-button-container>

</x-admin-box>

</form>


<?php $this->endSection() ?>


<?php $this->section('scripts') ?>

<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>


<?php $this->endSection() ?>