<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>

<div id="modal" class="modal fade" style="display:block;">
<div class="modal-dialog modal-xl modal-dialog-centered">
<div class="modal-content">

<div id="indicator" class="htmx-indicator text-center">
<span class="badge badge-warning"><?= lang('Purchasing.processing') ?></span>
</div>

<div class="maintain_supplier_form" id="maintain_supplier_form">

<form id="myForm" method="post" autocomplete="off" hx-include="closest .maintain_supplier_form" hx-post="<?= $adminLink . 'saveSupplier' ?>" hx-target="#response-container" hx-swap="innerHTML">

<?= csrf_field() ?>

<div class="modal-header px-5 position-relative modal-shape-header bg-shape border-0">
<div class="position-relative z-1">
<h4 class="mb-0" id="authentication-modal-label"><?= lang('Purchasing.labelNewSupplier') ?></h4>

</div>
<div><button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button></div>
</div>

<div class="modal-body py-4 px-5">

<div id="response-container"></div>

<!-- Tabs Navigation -->
<ul class="nav nav-tabs nav-fill" id="supplierTabs" role="tablist">
<li class="nav-item" role="presentation">
<button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">
<?= lang('Purchasing.labelGeneral') ?>
</button>
</li>

<li class="nav-item" role="presentation">
<button class="nav-link" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notes" type="button" role="tab" aria-controls="notes" aria-selected="false">
<?= lang('Purchasing.labelNotes') ?>
</button>
</li>
</ul>

<div class="tab-content" id="supplierTabsContent">

<div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">

<div class="row mt-3">

<div class="mb-4 mt-2"><label class="form-label" for="name"><?= lang('Purchasing.labelSupplier') ?></label>

<input class="form-control" 
       type="text" 
       autocomplete="off" 
       id="name" 
       name="name" 
       value=""
       hx-target="#supplier_name_mdl_error" 
       hx-trigger="keyup changed delay:500ms" 
       hx-post="<?= $adminLink . 'validateSupplierField/name' ?>">


<div id="supplier_name_mdl_error" class="text-danger"></div>
</div>


<div class="col-12 col-sm-6">

<div class="form-floating mb-3">
<input type="tel" 
name="tin" 
id="tin" 
class="form-control" 
minlength="10" 
maxlength="10" 
placeholder="" 
autocomplete="off" 
value=""
hx-target="#supplier_tin_mdl_error"
hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateSupplierField/tin' ?>">

<label for="tin"><?= lang('Purchasing.labelTin') ?></label>
<div id="supplier_tin_mdl_error" class="text-danger"></div>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="city" name="city" placeholder="" value="">
<label for="city"><?= lang('Purchasing.labelCity') ?></label>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="place" name="place" placeholder="" value="">
<label for="place"><?= lang('Purchasing.labelPlace') ?></label>
</div>

<div class="form-floating mb-3">
<input type="text" class="form-control" id="address" name="address" placeholder="" value="">
<label for="address"><?= lang('Purchasing.labelAddress') ?></label>
</div>

</div>
<div class="col-xs-12 col-sm-6">

<div class="form-floating mb-3 d-none">
<input type="text" class="form-control" id="position" name="position" placeholder="" autocomplete="off" value="">
<label for="position"><?= lang('Purchasing.labelPosition') ?></label>
</div>

<div class="form-floating mb-3">
<input type="text" id="contact_person" name="contact_person" class="form-control" placeholder="" autocomplete="off" 
value="">
<label for="contact_person"><?= lang('Purchasing.labelContactPerson') ?></label>
</div>

<div class="form-floating mb-3">
<input type="tel" 
id="phone" 
name="phone" 
class="form-control" 
placeholder="+251 00 000 0000" 
autocomplete="off" 
value=""
hx-target="#phone_mdl_error"
hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateSupplierField/phone' ?>"
hx-include="[name='phone']">

<label for="phone"><?= lang('Purchasing.labelPhone') ?></label>
<div id="phone_mdl_error" class="text-danger"></div>
</div>


<div class="form-floating mb-3">
<input type="tel" id="phone_secondary" name="phone_secondary" class="form-control" placeholder="" autocomplete="off" value="">
<label for="phone_secondary"><?= lang('Purchasing.labelPhoneSecondary') ?></label>
</div>

<div class="form-floating mb-3">
<input type="email" 
id="primary_email" 
name="primary_email" 
class="form-control" 
placeholder="supplier@example.com" 
autocomplete="off" 
value=""
hx-target="#supplier_primary_email_mdl_error"
hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateSupplierField/primary_email' ?>"
hx-include="[name='primary_email']">

<label for="primary_email"><?= lang('Purchasing.labelEmailAddress') ?></label>

<div id="supplier_primary_email_mdl_error" class="text-danger"></div>
</div>

</div>
</div>  

</div>

<!-- Notes Tab -->
<div class="tab-pane fade" id="notes" role="tabpanel" aria-labelledby="notes-tab">
<div class="form-section">

<div class="row mb-3 mt-4">
<div class="col-md-12">
<label for="notes" class="form-label"><?= lang('Purchasing.labelNotes') ?></label>
<textarea class="form-control" id="notes" name="notes" rows="8" placeholder="Enter any additional notes about this supplier..."></textarea>
</div>
</div>
</div>
</div>
</div>

</div>

<div class="modal-footer border-top-0">
<input type="submit" class="btn btn-primary px-4 rounded-pill" id="btnSaveSupplier" name="btnSaveSupplier" value="<?= lang('Purchasing.labelSaveSupplier') ?>">
<button type="button" class="btn btn-light px-4 rounded-pill d-none" id="btnClearForm" onclick="clearForm()"><?= lang('Purchasing.labelClear') ?></button>
<button type="button" class="btn btn-light px-4 rounded-pill" onclick="closeModal()"><?= lang('Purchasing.cancel') ?></button>
</div>

</form>
</div>

</div>
</div>
</div>

<script>
// Function to clear the form
function clearForm() {
    document.getElementById('myForm').reset();
    
    // Reset any custom values that might not be cleared by reset()
    document.getElementById('id').value = '';
    document.getElementById('name').value = '';
    document.getElementById('tin').value = '';
    document.getElementById('city').value = '';
    document.getElementById('place').value = '';
    document.getElementById('address').value = '';
    document.getElementById('contact_person').value = '';
    document.getElementById('phone').value = '';
    document.getElementById('phone_secondary').value = '';
    document.getElementById('primary_email').value = '';
    document.getElementById('notes').value = '';
    
    // Focus on the first input field
    document.getElementById('name').focus();
    
    // Show a brief confirmation message
    /* 
    const responseContainer = document.getElementById('response-container');
    responseContainer.innerHTML = '<div class="alert alert-info alert-dismissible fade show" role="alert">' +
        '<?= lang('Purchasing.formCleared') ?>' +
        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
        '</div>';
        */
}


</script>




<script>
  $(document).ready(function () {
    const input = document.querySelector('#phone');

    // Load `libphonenumber-js`
    const { parsePhoneNumberFromString, getCountryCallingCode } = libphonenumber;

    // Function to format and validate phone number
    function formatPhoneNumber(phone) {
        const phoneNumber = parsePhoneNumberFromString(phone, "ET"); // Default to "US" or your desired country code
        if (phoneNumber) {
            return phoneNumber.formatInternational();
        }
        return phone;
    }

    // Event listener for input to format and validate phone number
    $(input).on('input', function () {
        let phone = $(this).val();
        
        // Format and limit maximum number of digits based on country code
        const phoneNumber = parsePhoneNumberFromString(phone, "ET"); // Adjust country as needed
        if (phoneNumber) {
            const countryCode = phoneNumber.country;
            const maxLength = getCountryCallingCode(countryCode).length + 13; // Adjust length accordingly
            
            // Limit length
            if (phone.length > maxLength) {
                phone = phone.substring(0, maxLength);
            }
            
            // Format the number
            $(this).val(formatPhoneNumber(phone));
        }
    });
});

</script>