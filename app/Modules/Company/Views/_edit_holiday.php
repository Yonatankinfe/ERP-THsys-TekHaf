<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>

<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color: #f8f9fa;">

            <div class="modal-header border-0 px-4 pt-4 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.5rem;">
                       <i data-lucide="calendar"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><?= lang('Company.edit_holiday') ?></h5>
                        <small class="text-muted"><?= lang('Company.edit_holiday_subtitle') ?></small>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" 
                        onclick="closeModal()" aria-label="<?= lang('Branches.close') ?>"></button>
            </div>

            <!-- HTMX Response Area -->
            <div id="modal-response"></div>

            <form id="editHolidayForm"
                  hx-post="<?= site_url(ADMIN_AREA . '/settings/company/holidays-update/' . $holiday->hash_id) ?>"
                  hx-target="#modal-response"
                  hx-swap="innerHTML"
                  hx-disabled-elt="#updateBtn"
                  hx-indicator="#loading-spinner">

                <?= csrf_field() ?>
                
                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" id="holiday_name" name="holiday_name" class="form-control rounded-4 shadow-none" 
                                               placeholder="Holiday Name" value="<?= esc($holiday->name) ?>" required>
                                        <label class="text-muted"><?= lang('Company.holiday_name') ?></label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" id="holiday_date" name="holiday_date" class="form-control rounded-4 shadow-none" 
                                               placeholder="YYYY-MM-DD" value="<?= date('Y-m-d', strtotime($holiday->date)) ?>" required>
                                        <label class="text-muted"><?= lang('Company.holiday_date') ?></label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <select id="holiday_type" name="holiday_type" class="form-select rounded-4 shadow-none" required>
                                            <option value="religion" <?= $holiday->type == 'religion' ? 'selected' : '' ?>><?= lang('Company.holiday_type_religion') ?></option>
                                            <option value="national" <?= $holiday->type == 'national' ? 'selected' : '' ?>><?= lang('Company.holiday_type_national') ?></option>
                                            <option value="cultural" <?= $holiday->type == 'cultural' ? 'selected' : '' ?>><?= lang('Company.holiday_type_cultural') ?></option>
                                            <option value="public" <?= $holiday->type == 'public' ? 'selected' : '' ?>><?= lang('Company.holiday_type_public') ?></option>
                                            <option value="other" <?= $holiday->type == 'other' ? 'selected' : '' ?>><?= lang('Company.holiday_type_other') ?></option>
                                        </select>
                                        <label class="text-muted"><?= lang('Company.holiday_type') ?></label>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <textarea id="holiday_description" class="form-control rounded-4 shadow-none" name="holiday_description" 
                                                  style="height: 80px" placeholder="Description"><?= esc($holiday->description ?? '') ?></textarea>
                                        <label class="text-muted"><?= lang('Company.holiday_description_optional') ?></label>
                                    </div>
                                </div>
                            </div>

                            <div id="form_error" class="alert alert-danger rounded-4 small mt-3 py-2 px-3 d-none border-0"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="updateBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span id="loading-spinner" class="spinner-border spinner-border-sm me-2" style="display:none;"></span>
                        <?= lang('Company.update') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary" onclick="closeModal()">
                        <?= lang('Company.cancel') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();

    // Initialize Flatpickr
    flatpickr("#holiday_date", {
        dateFormat: "Y-m-d",
        allowInput: true,
        altInput: true,
        altFormat: "F j, Y",
        defaultDate: "<?= date('Y-m-d', strtotime($holiday->date)) ?>"
    });

    // HTMX Loading Spinner
    document.addEventListener("htmx:beforeRequest", function () {
        document.getElementById('loading-spinner').style.display = 'inline-block';
    });

    document.addEventListener("htmx:afterRequest", function () {
        document.getElementById('loading-spinner').style.display = 'none';
    });
</script>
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
            
                if (typeof closeModal === 'function') {
                    closeModal();
                    }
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