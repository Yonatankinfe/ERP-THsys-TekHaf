<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();

$userId = auth()->id();
$user = $userModel->find($userId);

$backLink = site_url(ADMIN_AREA . '/customers');

$this->extend('master') ?>
<?php $this->section('main') ?>

<!-- ======================= PAGE HEADER ======================= -->
<div class="erp-page-head mt-2">
    <div class="erp-page-head__main">
        <a href="<?= $backLink ?>" class="erp-link-btn d-inline-flex align-items-center gap-2 mb-2">
            <span class="fas fa-arrow-left small"></span><?= lang('Clients.clientTitle') ?>
        </a>
        <h2 class="erp-page-head__title d-flex flex-wrap align-items-center gap-2 mb-0">
            <?= ! is_null($client->id) ? lang('Clients.editClient') : lang('Clients.newClient') ?>
        </h2>
        <?php if (! is_null($client->id)): ?>
            <small class="erp-page-head__sub">
                Updating record <strong><?= esc($client->title ?? '') ?></strong>
            </small>
        <?php endif; ?>
    </div>
    <div class="erp-page-head__actions">
        <?php if (! is_null($client->id)): ?>
            <a href="<?= url_to('customer-show', $client->hash_id) ?>" class="erp-btn erp-btn--ghost">
                <span class="fas fa-eye"></span><?= lang('Clients.show') ?>
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- ======================= DELETED ALERT ======================= -->
<?php if (isset($client) && $client->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Clients.clientWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($client->deleted_at)->humanize() ?>.
    <a href="<?= url_to('recycler-restore', 'salesrep', $client->id) ?>"><?= lang('Clients.restoreClient')?></a>
</div>
<?php endif; ?>

<!-- ======================= RESPONSE CONTAINER ======================= -->
<div id="hx_response"></div>

<form id="client-form" 
      method="post" 
      autocomplete="off" 
      hx-post="<?= $adminLink . 'save' ?>" 
      hx-target="#hx_response" 
      hx-swap="innerHTML"
      hx-indicator="#client-submit-indicator">

    <?= csrf_field() ?>

    <?php if (! is_null($client->id)) : ?>
        <input type="hidden" name="id" value="<?= $client->id ?>">
    <?php endif; ?>

    <?php if (! is_null($client->hash_id)) : ?>
        <input type="hidden" name="hash_id" value="<?= $client->hash_id ?>">
    <?php endif; ?>

    <input type="hidden" id="user_id" name="user_id" value="<?= old('user_id', $client->user_id ?? auth()->id()) ?>">
    <input type="hidden" id="customer_status" name="customer_status" value="<?= old('customer_status', $client->customer_status ?? 'lead') ?>">

    <!-- ======================= FORM FIELDS ======================= -->
    <div class="row g-4">
        <!-- ---- Zone 1: Core Identity & Location (left column, 8/12) ---- -->
        <div class="col-md-8">

            <!-- General information -->
            <div class="erp-card">
                <div class="card-body-custom">
                    <h3 class="pr-group-title"><i class="fas fa-building"></i><?= lang('Clients.labelClientDetails') ?? 'Client Details' ?></h3>
                    <p class="erp-field__hint mb-2"><?= lang('Clients.subGeneralInformation') ?? "The customer's registered identity and tax details." ?></p>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="erp-field<?= has_error('title') ? ' erp-field--error' : '' ?>">
                                <label for="title" class="erp-field__label"><?= lang('Clients.labelClientNameOrPerson') ?> <span class="erp-req">*</span></label>
                                <div class="erp-field__control">
                                    <input type="text"
                                        onblur="this.value=this.value.toUpperCase()"
                                        hx-target="#title_error" hx-trigger="keyup changed delay:500ms"
                                        hx-post="<?= $adminLink . 'validateField/title' ?>"
                                        id="title" name="title" class="form-control" autocomplete="off"
                                        placeholder="<?= lang('Clients.placeholderClientName') ?? 'Enter client name or person' ?>"
                                        value="<?= old('title', mb_strtoupper(trim($client->title)) ?? '') ?>" <?= !$isSuperAdmin && ! is_null($client->id) ? 'readonly' : '' ?> required>
                                    <div id="title_error" class="erp-field__error">
                                        <?php if (has_error('title')) { echo error('title'); } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="erp-field<?= has_error('tin') ? ' erp-field--error' : '' ?>">
                                <label for="tin" class="erp-field__label"><?= lang('Clients.labelClientTIN') ?></label>
                                <div class="erp-field__control">
                                    <input type="tel" name="tin" id="tin" class="form-control" minlength="10" maxlength="10"
                                        placeholder="<?= lang('Clients.placeholderClientTIN') ?? 'Enter TIN' ?>" autocomplete="off"
                                        hx-target="#tin_error" hx-trigger="keyup changed delay:500ms"
                                        hx-post="<?= $adminLink . 'validateField/tin' ?>"
                                        value="<?= old('tin', $client->tin ?? '') ?>">
                                    <div id="tin_error" class="erp-field__error">
                                        <?php if (has_error('tin')) { echo error('tin'); } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Location Details -->
            <div class="erp-card">
                <div class="card-body-custom">
                    <h3 class="pr-group-title"><i class="fas fa-map-location-dot"></i><?= lang('Clients.labelClientDetails') ?? 'Client Details' ?> / Location</h3>
                    <p class="erp-field__hint mb-2"><?= lang('Clients.subLocationDetails') ?? 'Geographic breakdown for billing, routing and follow-ups.' ?></p>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <div class="erp-field">
                                <label for="region_id" class="erp-field__label"><?= lang('Clients.labelClientRegion') ?> <span class="erp-req">*</span></label>
                                <div class="erp-field__control">
                                    <select name="region_id" id="region_id" class="form-select" required>
                                        <option value=""><?= lang('Clients.labelClientRegions') ?? 'Choose region...' ?></option>
                                        <?php foreach ($regions as $region) : ?>
                                            <option value="<?= $region->id ?>" <?php if (isset($client) && $client->region_id == $region->id) : ?> selected <?php endif ?>>
                                                <?= mb_strtoupper(mb_strtolower(esc($region->title))) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="erp-field">
                                <label for="city" class="erp-field__label"><?= lang('Clients.labelClientCity') ?></label>
                                <div class="erp-field__control">
                                    <input type="text" class="form-control" id="city" name="city" placeholder="<?= lang('Clients.placeholderClientCity') ?? 'Enter city' ?>" value="<?= old('city', trim($client->city) ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="erp-field<?= has_error('place') ? ' erp-field--error' : '' ?>">
                                <label for="place" class="erp-field__label"><?= lang('Clients.labelClientPlace') ?> <span class="erp-req">*</span></label>
                                <div class="erp-field__control">
                                    <input type="text" class="form-control" id="place" name="place" placeholder="<?= lang('Clients.placeholderClientPlace') ?? 'Enter place' ?>" value="<?= old('place', trim($client->place) ?? '') ?>" required>
                                    <div id="place_error" class="erp-field__error">
                                        <?php if (has_error('place')) { echo error('place'); } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="erp-field">
                                <label for="zone" class="erp-field__label"><?= lang('Clients.labelClientZone') ?></label>
                                <div class="erp-field__control">
                                    <input type="text" class="form-control" id="zone" name="zone" placeholder="<?= lang('Clients.placeholderClientZone') ?? 'Enter zone' ?>" value="<?= old('zone', trim($client->zone) ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="erp-field">
                                <label for="wereda" class="erp-field__label"><?= lang('Clients.labelClientWereda') ?></label>
                                <div class="erp-field__control">
                                    <input type="text" class="form-control" id="wereda" name="wereda" placeholder="<?= lang('Clients.placeholderClientWereda') ?? 'Enter wereda' ?>" value="<?= old('wereda', trim($client->wereda) ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="erp-field">
                                <label for="kebele" class="erp-field__label"><?= lang('Clients.labelClientKebele') ?></label>
                                <div class="erp-field__control">
                                    <input type="text" class="form-control" id="kebele" name="kebele" placeholder="<?= lang('Clients.placeholderClientKebele') ?? 'Enter kebele' ?>" value="<?= old('kebele', trim($client->kebele) ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="erp-field">
                                <label for="address" class="erp-field__label"><?= lang('Clients.labelClientAddress') ?></label>
                                <div class="erp-field__control">
                                    <input type="text" class="form-control" id="address" name="address" placeholder="<?= lang('Clients.placeholderClientAddress') ?? 'Enter address' ?>" value="<?= old('address', trim($client->address) ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-md-4">
            <!-- ---- Zone 2: Contact, Web & Notes (right column, 4/12) ---- -->

            <!-- Primary contact -->
            <div class="erp-card">
                <div class="card-body-custom">
                    <h3 class="pr-group-title"><i class="fas fa-address-card"></i><?= lang('Clients.labelContactDetails') ?? 'Contact Details' ?></h3>
                    <p class="erp-field__hint mb-2"><?= lang('Clients.subContactDetails') ?? 'Who to reach for orders, invoices, and follow-ups.' ?></p>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="erp-field">
                                <label for="contact_person" class="erp-field__label"><?= lang('Clients.labelClientContactPerson') ?></label>
                                <div class="erp-field__control">
                                    <input type="text" id="contact_person" name="contact_person" class="form-control"
                                        placeholder="<?= lang('Clients.placeholderClientContactPerson') ?? 'Enter contact person' ?>" autocomplete="off"
                                        value="<?= old('contact_person', trim($client->contact_person) ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="erp-field">
                                <label for="position" class="erp-field__label"><?= lang('Clients.labelClientPosition') ?></label>
                                <div class="erp-field__control">
                                    <input type="text" class="form-control" id="position" name="position" autocomplete="off" value="<?= old('position', esc($client->position) ?? '') ?>">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="erp-field<?= has_error('phone') ? ' erp-field--error' : '' ?>">
                                <label for="phone" class="erp-field__label"><?= lang('Clients.labelClientCellPhone') ?> <span class="erp-req">*</span></label>
                                <div class="erp-field__control">
                                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="<?= lang('Clients.placeholderClientPhone') ?? 'Enter phone number' ?>" autocomplete="off"
                                        hx-target="#cell_phone_error" hx-trigger="keyup changed delay:500ms"
                                        hx-post="<?= $adminLink . 'validateField/phone' ?>"
                                        value="<?= old('phone', trim($client->phone) ?? '') ?>" <?= !$isSuperAdmin && ! is_null($client->id) ? 'readonly' : '' ?> required>
                                    <div id="cell_phone_error" class="erp-field__error">
                                        <?php if (has_error('phone')) { echo error('phone'); } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="erp-field<?= has_error('phone2') ? ' erp-field--error' : '' ?>">
                                <label for="phone2" class="erp-field__label"><?= lang('Clients.labelClientCellPhone2') ?></label>
                                <div class="erp-field__control">
                                    <input type="tel" id="phone2" name="phone2" class="form-control" placeholder="<?= lang('Clients.placeholderClientPhoneSecondary') ?? 'Enter secondary phone' ?>" autocomplete="off"
                                        hx-target="#cell_phone2_error" hx-trigger="keyup changed delay:500ms"
                                        hx-post="<?= $adminLink . 'validateField/phone2' ?>"
                                        value="<?= old('phone2', trim($client->phone2) ?? '') ?>">
                                    <div id="cell_phone2_error" class="erp-field__error">
                                        <?php if (has_error('phone2')) { echo error('phone2'); } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="erp-field<?= has_error('phone3') ? ' erp-field--error' : '' ?>">
                                <label for="phone3" class="erp-field__label"><?= lang('Clients.labelClientCellPhone3') ?></label>
                                <div class="erp-field__control">
                                    <input type="tel" id="phone3" name="phone3" class="form-control" placeholder="<?= lang('Clients.placeholderClientPhoneSecondary') ?? 'Enter tertiary phone' ?>" autocomplete="off"
                                        hx-target="#cell_phone3_error" hx-trigger="keyup changed delay:500ms"
                                        hx-post="<?= $adminLink . 'validateField/phone3' ?>"
                                        value="<?= old('phone3', trim($client->phone3) ?? '') ?>">
                                    <div id="cell_phone3_error" class="erp-field__error">
                                        <?php if (has_error('phone3')) { echo error('phone3'); } ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="erp-field<?= has_error('primary_email') ? ' erp-field--error' : '' ?>">
                                <label for="primary_email" class="erp-field__label"><?= lang('Clients.primaryEmail') ?></label>
                                <div class="erp-field__control">
                                    <input type="email" id="primary_email" name="primary_email" class="form-control" placeholder="<?= lang('Clients.placeholderClientEmail') ?? 'Enter email' ?>" autocomplete="off"
                                        hx-target="#email_error" hx-trigger="keyup changed delay:500ms"
                                        hx-post="<?= $adminLink . 'validateField/primary_email' ?>"
                                        value="<?= old('primary_email', $client->primary_email ?? '') ?>">
                                    <div id="email_error" class="erp-field__error">
                                        <?php if (has_error('primary_email')) { echo error('primary_email'); } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Web & Notes -->
            <div class="erp-card">
                <div class="card-body-custom">
                    <h3 class="pr-group-title"><i class="fas fa-globe"></i><?= lang('Clients.labelClientWeb') ?> & Notes</h3>
                    <p class="erp-field__hint mb-2"><?= lang('Clients.subWebNotes') ?? 'Website and free-form remarks about this customer.' ?></p>

                    <div class="row g-3">
                        <div class="col-12">
                            <div class="erp-field">
                                <label for="web" class="erp-field__label"><?= lang('Clients.labelClientWeb') ?></label>
                                <div class="erp-field__control">
                                    <input type="text" class="form-control" id="web" name="web" placeholder="<?= lang('Clients.placeholderClientWeb') ?? 'Enter website' ?>" value="<?= old('web', trim($client->web) ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="erp-field">
                                <label for="notes" class="erp-field__label"><?= lang('Clients.clientNotes') ?></label>
                                <div class="erp-field__control">
                                    <textarea class="form-control" placeholder="<?= lang('Clients.placeholderClientNotes') ?? 'Enter notes' ?>" id="notes" name="notes" rows="4"><?= old('notes', trim($client->notes) ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- ======================= ACTIONS ======================= -->
    <x-admin-stick-box>
        <button type="submit" id="saveCustomerBtn" class="erp-btn erp-btn--primary">
            <span class="fas fa-save me-1 d-none" aria-hidden="true"></span><?= lang('Clients.save') ?>
        </button>
        <a href="<?= $backLink ?>" class="erp-btn erp-btn--ghost me-3"><?= lang('Clients.cancel') ?></a>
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
