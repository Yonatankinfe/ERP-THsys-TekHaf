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
<a href="<?= site_url(ADMIN_AREA . '/customers') ?>"
class="back">&larr;
<?= lang('Clients.clientTitle') ?></a>
<h2><?= ! is_null($client->id) ? lang('Clients.editClient') : lang('Clients.newClient') ?>
</h2>
</div>
<?php if (is_null($client->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('customer-new') ?>" class="btn btn-secondary text-decoration-none px-3 rounded-pill"><?= lang('Clients.btnNew') ?></a>
</div>
<?php endif ?>

<!-- Show -->   
<?php if (isset($client->id)): ?>
<div class="col-auto">
<a href="<?= url_to('customer-show', $client->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('Clients.show') ?></a>
</div>
<?php endif ?>
</div>
</x-page-head>

<?php if (isset($client) && $client->deleted_at !== null) : ?>
<div class="alert danger">
<?= lang('Clients.clientWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($client->deleted_at)->humanize() ?>.
<a
href="<?= url_to('recycler-restore', 'salesrep', $client->id) ?>"><?= lang('Clients.restoreClient')?></a>
</div>
<?php endif; ?>

<div id="hx_response"></div>    

<form id="client-form" 
method="post" 
autocomplete="off" 
hx-post="<?= $adminLink . 'save' ?>" 
hx-target="#hx_response" 
hx-swap="innerHTML"
hx-indicator="#client-submit-indicator">

<x-admin-box>

<?= csrf_field() ?>

<?php if (! is_null($client->id)) : ?>
<input type="hidden" id="id" name="id" value="<?= $client->id ?>">
<?php endif; ?>

<?php if (! is_null($client->hash_id)) : ?>
<input type="hidden" name="hash_id" id="hash_id" value="<?= $client->hash_id ?>">
<?php endif; ?>

<input type="hidden" id="user_id" name="user_id" value="<?= old('user_id', $client->user_id ?? auth()->id()) ?>">
<input type="hidden" id="customer_status" name="customer_status" value="<?= old('customer_status', $client->customer_status ?? 'lead') ?>">

<div class="row">
             
<div class="col-md-12"> 
<div class="mb-3 row d-none">
<label for="code" class="col-sm-3 form-label"><?= lang('Clients.labelCode') ?></label>
<div class="col-sm-9">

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
<label for="title" class="col-sm-3 form-label required"><?= lang('Clients.labelClientNameOrPerson') ?></label>
<div class="col-sm-9">

<input type="text" onblur="this.value=this.value.toUpperCase()" hx-target="#title_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/title' ?>"
id="title" name="title" class="form-control" autocomplete="off"
value="<?= old('title', mb_strtoupper(trim($client->title)) ?? '') ?>" <?= !$isSuperAdmin && ! is_null($client->id) ? 'readonly' : '' ?>>

<div id="title_error" class="text-danger">
<?php if (has_error('title')) {
echo error('title');
} ?>
</div>
</div>
</div>
</div>

</div>

</x-admin-box>

<x-admin-box>
<fieldset class="first">
<div class="row">
<div class="col-12 col-sm-6">
<h5><?= lang('Clients.generalSection') ?></h5>

<div class="form-floating mb-3">
<input type="tel" name="tin" id="tin" class="form-control" minlength="10" maxlength="10" placeholder="" autocomplete="off" 
hx-target="#tin_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/tin' ?>" value="<?= old('tin', $client->tin ?? '') ?>">
<label for="tin"><?= lang('Clients.labelClientTIN') ?></label>
<div id="tin_error" class="text-danger">
<?php if (has_error('tin')) {
echo error('tin');
} ?>
</div>
</div>

<div class="form-floating  ts-floating mb-3">
<select name="region_id" id="region_id" class="form-control">
    <option value=""><?= lang('Clients.labelRegionPlaceholder') ?></option>
            <?php foreach ($regions as $region) : ?>
                <option value="<?= $region->id ?>" <?php if (isset($client) && $client->region_id == $region->id) : ?>
                            selected <?php endif ?>>
                            <?= mb_strtoupper(mb_strtolower($region->title)) ?>
                        </option>
            <?php endforeach; ?>
</select>

<label for="region_id"><?= lang('Clients.labelClientRegion') ?></label>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="city" name="city" placeholder="" value="<?= old('city', trim($client->city) ?? '') ?>">
<label for="city"><?= lang('Clients.labelClientCity') ?></label>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="place" name="place" placeholder="" value="<?= old('place', trim($client->place) ?? '') ?>">
<label for="place" class="required"><?= lang('Clients.labelClientPlace') ?></label>
</div>

<div class="row">
<div class="col-md-5">
<!-- Zone -->
<div class="form-floating mb-3">
<input type="text" class="form-control" id="zone" name="zone" placeholder="" value="<?= old('zone', trim($client->zone) ?? '') ?>">
<label for="zone"><?= lang('Clients.labelClientZone') ?></label>
</div>
</div>

<div class="col-md-4">
<!-- Wereda  -->
<div class="form-floating mb-3">
<input type="text" class="form-control" id="wereda" name="wereda" placeholder="" value="<?= old('wereda', trim($client->wereda) ?? '') ?>">
<label for="wereda"><?= lang('Clients.labelClientWereda') ?></label>
</div>
</div>

<div class="col-md-3">

<!-- Kebele -->
<div class="form-floating mb-3">
<input type="text" class="form-control" id="kebele" name="kebele" placeholder="" value="<?= old('kebele', trim($client->kebele) ?? '') ?>">
<label for="kebele"><?= lang('Clients.labelClientKebele') ?></label>
</div>
</div>

</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="address" name="address" placeholder="" value="<?= old('address', trim($client->address) ?? '') ?>">
<label for="address"><?= lang('Clients.labelClientAddress') ?></label>
</div>

<div class="form-floating">
  <textarea class="form-control" id="notes" name="notes" style="height: 80px"><?= old('notes', trim($client->notes) ?? '') ?></textarea>
  <label for="notes"><?= lang('Clients.labelRemarks') ?></label>
</div>


</div>
<div class="col-xs-12 col-sm-6">
<h5><?= lang('Clients.contactInformationSection') ?></h5>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="position" name="position" placeholder="<?= lang('Clients.labelClientPosition') ?>" autocomplete="off" value="<?= old('position', esc($client->position) ?? '') ?>">
<label for="position"><?= lang('Clients.labelClientPosition') ?></label>
</div>

<div class="form-floating mb-3">
<input type="text" id="contact_person" name="contact_person" class="form-control" placeholder="<?= lang('Clients.labelClientContactPerson') ?>" autocomplete="off" 
value="<?= old('contact_person', trim($client->contact_person) ?? '') ?>">
<label for="contact_person"><?= lang('Clients.labelClientContactPerson') ?></label>
</div>


<div class="form-floating mb-3">

<input type="tel" id="phone" name="phone" class="form-control" placeholder="<?= lang('Clients.labelPhonePlaceholder') ?>" autocomplete="off"
hx-target="#cell_phone_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/phone' ?>"
value="<?= old('phone', trim($client->phone) ?? '') ?>" <?= !$isSuperAdmin && ! is_null($client->id) ? 'readonly' : '' ?>>

<label for="phone" class="required"><?= lang('Clients.labelClientCellPhone') ?></label>
<div id="cell_phone_error" class="text-danger">
<?php if (has_error('phone')) {
echo error('phone');
} ?>
</div>
</div>

<div class="form-floating mb-3">
<input type="tel" id="phone2" name="phone2" class="form-control" placeholder="<?= lang('Clients.labelPhonePlaceholder') ?>" autocomplete="off"
hx-target="#cell_phone2_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/phone2' ?>"
value="<?= old('phone2', trim($client->phone2) ?? '') ?>">

<label for="phone2"><?= lang('Clients.labelClientCellPhone2') ?></label>
<div id="cell_phone2_error" class="text-danger">
<?php if (has_error('phone2')) {
echo error('phone2');
} ?>
</div>
</div>

<div class="form-floating mb-3">
<input type="tel" id="phone3" name="phone3" class="form-control" placeholder="<?= lang('Clients.labelPhonePlaceholder') ?>" autocomplete="off"
hx-target="#cell_phone3_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/phone3' ?>"
value="<?= old('phone3', trim($client->phone3) ?? '') ?>">

<label for="phone3"><?= lang('Clients.labelClientCellPhone3') ?></label>
<div id="cell_phone3_error" class="text-danger">
<?php if (has_error('phone3')) {
echo error('phone3');
} ?>
</div>
</div>

<div class="form-floating mb-3">
<input type="email" id="primary_email" name="primary_email" class="form-control" placeholder="" autocomplete="off"
hx-target="#email_error" hx-trigger="keyup changed delay:500ms" 
hx-post="<?= $adminLink . 'validateField/primary_email' ?>"
value="<?= old('primary_email', $client->primary_email ?? '') ?>">
<label for="primary_email"><?= lang('Clients.labelClientPrimaryEmail') ?></label>
<div id="email_error" class="text-danger">
<?php if (has_error('primary_email')) {
echo error('primary_email');
} ?>
</div>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="web" name="web" placeholder="" value="<?= old('web', trim($client->web) ?? '') ?>">
<label for="web"><?= lang('Clients.labelClientWeb') ?></label>

</div>

</div>
</div>  
</fieldset>
        
</x-admin-box>


<!-- Stick box -->
<x-admin-stick-box>
    <button type="submit" class="btn btn-primary btn-lg px-4 rounded-pill" id="client-submit">
        <span id="client-submit-indicator" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none" role="status"></span>
        <?= lang('Clients.save') ?>
    </button>

    <a href="<?= site_url(ADMIN_AREA . '/customers') ?>" class="btn btn-outline-secondary btn-lg text-decoration-none px-4 rounded-pill"><?= lang('Clients.cancel') ?></a>    
</x-admin-stick-box>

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

<script>
document.querySelectorAll('.ts-floating select').forEach((el) => {
    new TomSelect(el, {
        controlClass: 'ts-control form-control',
        controlInput: null,
        copyClassesToDropdown: false,
        allowEmptyOption: true
    });
});

</script>



<script>
// Handle form submission button state
document.getElementById('client-form')?.addEventListener('htmx:configRequest', function(evt) {
    
    // Show loading state on button
    const form = event.target; // The form being submitted
    if (form.tagName === "FORM") {
    const submitBtn = document.getElementById('client-submit');
    const indicator = document.getElementById('client-submit-indicator');
    if (submitBtn && indicator) {
        submitBtn.disabled = true;
        indicator.classList.remove('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'none';
    }        

    }


});

// Reset button state after request
document.getElementById('client-form')?.addEventListener('htmx:afterRequest', function(evt) {
    const submitBtn = document.getElementById('client-submit');
    const indicator = document.getElementById('client-submit-indicator');
    if (submitBtn && indicator) {
        submitBtn.disabled = false;
        indicator.classList.add('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'inline-block';
    }
    
    // Check if response is JSON
    const contentType = evt.detail.xhr.getResponseHeader('Content-Type');
    if (contentType && contentType.includes('application/json')) {
        try {
            const response = JSON.parse(evt.detail.xhr.response);
            if (response.success) {
                // Close modal and reload after delay
                setTimeout(closeModal, 1500);
                setTimeout(() => window.location.reload(), 2000);
            }
        } catch(e) {
            // Not JSON, keep HTML response
        }
    }
});
</script>


<?php $this->endSection() ?>