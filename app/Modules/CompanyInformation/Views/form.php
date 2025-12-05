<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <x-page-head>
        <x-module-title> </x-module-title>
        <h2><?= lang('CompanyInformation.maintainCompanyInformation')?></h2>
    </x-page-head>

            <div id="hx_response"></div>

            <form method="post" autocomplete="off" 
            hx-post="<?= $adminLink . 'save' ?>" 
            hx-target="#hx_response" 
            hx-swap="innerHTML"
            enctype="multipart/form-data"
            hx-encoding="multipart/form-data">

            <?= csrf_field() ?>

            <x-admin-box>
                
                <fieldset class="first">
                    <fieldset class="first">
                    <div class="row">
                        <div id="avatar-place" class="col-12 col-sm-3 d-flex align-items-top pt-3">
                            <!-- Avatar preview and edit links -->
                            <?= $this->include('\Bonfire\Users\Views\_avatar') ?>
                        </div>
                        
                        <div class="col">
                            <div class="row py-2">
                                <!-- company name -->
                                <div class="form-group py-2">
                                    <label for="company_name" class="form-label required"><?= lang('CompanyInformation.companyName') ?></label>
                                    <input type="text" id="company_name" name="company_name" class="form-control"  value="<?= old('company_name', $company->company_name ?? '') ?>">
                                </div>


                            <div class="col-sm-6"> 
                                <label for="tin" class="form-label required"><?= lang('CompanyInformation.tin') ?></label>
                                <input type="tel" minlength="10" maxlength="10" class="form-control" id="tin" name="tin" value="<?= old('tin', $company->tin ?? '') ?>">
                            </div>  
                            
                            <div class="col-sm-6"> 
                            <label for="vat" class="form-label"><?= lang('CompanyInformation.vat') ?></label>
                                <input type="tel" minlength="10" maxlength="15" class="form-control" id="vat" name="vat" value="<?= old('vat', $company->vat ?? '') ?>">
                            </div>                              

                            </div> 
                        </div>
                    </div>
                </fieldset>
            </x-admin-box>
            
            <x-admin-box>
                <div class="px-4 py-3">
                    <div class="row g-4 mb-4">
                        <!-- company trade name  -->
                        <div class="col-md-5">
                            <label for="company_trade_name" class="form-label required"><?= lang('CompanyInformation.companyTradeName') ?></label>
                                <div class="input-group">
                                    <input type="text" id="company_trade_name" name="company_trade_name" class="form-control"  value="<?= old('company_trade_name', $company->company_trade_name ?? '') ?>">
                                </div>
                        </div>
                        <!-- General Manager -->
                        <div class="col-md-5">
                            <label for="general_manager_name" class="form-label required"><?= lang('CompanyInformation.generalManagerName') ?></label>
                            <input type="text" class="form-control" id="general_manager_name" name="general_manager_name" value="<?= old('general_manager_name', $company->general_manager_name ?? '') ?>">
                        </div>
                    </div>



                    <div class="row g-4 mb-4">
                        <!-- Field of Business -->
                        <div class="col-md-5">
                            <label for="field_of_business" class="form-label required"><?= lang('CompanyInformation.fieldOfBusiness') ?></label>
                            <input type="text" id="field_of_business" name="field_of_business" class="form-control"  value="<?= old('field_of_business', $company->field_of_business ?? '') ?>">
                        </div>

                                <!-- telephone number -->
                                <div class="col-md-5">
                                    <label for="phone_primary" class="form-label required"><?= lang('CompanyInformation.phonePrimary') ?></label>
                                    <input type="tel" class="form-control" id="phone_primary" name="phone_primary" placeholder="+251 00 000 0000" value="<?= old('phone_primary', $company->phone_primary ?? '') ?>">
                                    
                                </div>                        
                    </div>


                    <div class="row g-4 mb-4">
                        <!-- Phone marketing -->
                        <div class="col-md-5">
                            <label for="phone_marketing" class="form-label"><?= lang('CompanyInformation.phoneMarketing') ?></label>
                            <input type="text" id="phone_marketing" name="phone_marketing" class="form-control" value="<?= old('phone_marketing', $company->phone_marketing ?? '') ?>">
                        </div>

                                <!-- Phone work -->
                                <div class="col-md-5">
                                    <label for="telephone_number" class="form-label"><?= lang('CompanyInformation.phoneWork') ?></label>
                                    <input type="text" class="form-control" id="telephone_number" name="telephone_number" value="<?= old('telephoneNumber', $company->telephone_number ?? '') ?>">
                                    
                                </div>                        
                    </div>




                        <!-- Contact Information -->
                            
                            <div class="row mb-4">

                                <!-- Email -->
                                <div class="col-md-5">
                                    <label for="email" class="form-label"><?= lang('CompanyInformation.email') ?></label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= old('email', $company->email ?? '') ?>">
                                </div>

                                <!-- Website -->
                                <div class="col-md-5">
                                    <label for="website" class="form-label"><?= lang('CompanyInformation.website') ?></label>
                                    <input type="text" class="form-control" id="website" name="website" value="<?= old('website', $company->website ?? '') ?>">
                                </div>

                            </div>

                        <!-- Company Identification -->                            
                            <div class="row g-4 mb-4">

                                <!-- Postal Address -->
                                <div class="col-md-5">
                                    <label for="postal_code" class="form-label"><?= lang('CompanyInformation.postalAddress') ?></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><?= lang('CompanyInformation.poBox') ?></span>
                                        <input type="text" class="form-control" id="postal_code" name="postal_code" value="<?= old('postal_code', $company->postal_code ?? '') ?>">
                                    </div>
                                </div>                                


                                <!-- fax -->
                                <div class="col-md-5">
                                    <label for="fax" class="form-label"><?= lang('CompanyInformation.fax') ?></label>
                                    <input type="text" class="form-control" id="fax" name="fax" value="<?= old('fax', $company->fax ?? '') ?>">
                                </div>                                



                            </div>

                        <!-- Location -->
                            
                            <div class="row g-4 mb-4">
                                <!-- Address -->
                                <div class="col-md-5">
                                    <label for="address" class="form-label"><?= lang('CompanyInformation.address') ?></label>
                                    <input type="text" class="form-control" id="address" name="address" value="<?= old('address', $company->address ?? '') ?>">
                                </div>

                                                                <!-- House Number -->
                                <div class="col-md-5">
                                    <label for="house_number" class="form-label"><?= lang('CompanyInformation.houseNumber') ?></label>
                                    <input type="text" class="form-control" id="house_number" name="house_number" value="<?= old('house_number', $company->house_number ?? '') ?>">
                                </div>


                            </div>

                            <div class="row g-4 mb-4">

                                <!-- Country -->
                                <div class="col-md-5">
                                    <label for="country" class="form-label"><?= lang('CompanyInformation.country') ?></label>
                                    <input type="text" class="form-control" id="country" name="country" value="<?= old('country', $company->country ?? '') ?>">
                                </div>                                
                                <!-- Region -->
                                <div class="col-md-5">
                                    <label for="region" class="form-label"><?= lang('CompanyInformation.region') ?></label>
                                    <input type="text" class="form-control" id="region" name="region" value="<?= old('region', $company->region ?? '') ?>">
                                </div>                                
                                <!-- City -->
                                <div class="col-md-5">
                                    <label for="city" class="form-label"><?= lang('CompanyInformation.city') ?></label>
                                    <input type="text" class="form-control" id="city" name="city" value="<?= old('city', $company->city ?? '') ?>">
                                </div>

                            </div>

                            <div class="row g-4 mb-4">

                            </div>
                        </div>
                      
            <x-button-container>
                <x-button>Save</x-button>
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



$(document).ready(function () {
    const input = document.querySelector('#phone_primary');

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

<?php $this->endSection() ?>
