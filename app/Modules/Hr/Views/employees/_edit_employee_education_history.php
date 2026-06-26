<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="editEducationModalLabel"><?= lang('Hr.edit') ?></h5>
                <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            <div id="modal-response"></div>
            <form 
                hx-post="<?= $adminLink .'editEducationForApplicant' .'/'. esc($educationHistory->hash_id) ?>"
                hx-target="#modal-response"
                hx-swap="innerHTML"
                hx-disabled-elt="#submitBtn"
                hx-indicator="#loading-spinner">
                
                <div class="modal-body">
                    <style>
                        .required-star {
                            color: #dc3545;
                            margin-left: 3px;
                        }
                        /* Tom Select sizing to match Bootstrap form-select */
                        .ts-wrapper.form-select {
                            padding: 0;
                        }
                    </style>

                    <div class="mb-3">
                        <label for="degree_name" class="form-label"><?= lang('Hr.qualification') ?> <span class="required-star">*</span></label>
                        <select class="form-select degree-select" name="degree_name" id="degree_name" required>
                            <option value="" <?= empty($educationHistory->degree_name) ? 'selected' : '' ?>><?= lang('Hr.selectDegree') ?></option>
                            <option value="certificate" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'certificate' ? 'selected' : '' ?>><?= lang('Hr.certificate') ?></option>
                            <option value="diploma" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'diploma' ? 'selected' : '' ?>><?= lang('Hr.diploma') ?></option>
                            <option value="advanced_diploma" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'advanced_diploma' ? 'selected' : '' ?>><?= lang('Hr.advancedDiploma') ?></option>
                            <option value="bachelor's_degree" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == "bachelor's_degree" ? 'selected' : '' ?>><?= lang('Hr.bachelorsDegree') ?></option>
                            <option value="master's_Degree" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == "master's_Degree" ? 'selected' : '' ?>><?= lang('Hr.mastersDegree') ?></option>
                            <option value="doctorate/phD" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'doctorate/phD' ? 'selected' : '' ?>><?= lang('Hr.doctoratePhD') ?></option>
                            <option value="professional_certification" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'professional_certification' ? 'selected' : '' ?>><?= lang('Hr.professionalCertification') ?></option>
                            <option value="TVET_level_I" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'TVET_level_I' ? 'selected' : '' ?>><?= lang('Hr.TVETLevelI') ?></option>
                            <option value="TVET_level_II" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'TVET_level_II' ? 'selected' : '' ?>><?= lang('Hr.TVETLevelII') ?></option>
                            <option value="TVET_level_III" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'TVET_level_III' ? 'selected' : '' ?>><?= lang('Hr.TVETLevelIII') ?></option>
                            <option value="TVET_level_IV" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'TVET_level_IV' ? 'selected' : '' ?>><?= lang('Hr.TVETLevelIV') ?></option>
                            <option value="TVET_level_V" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'TVET_level_V' ? 'selected' : '' ?>><?= lang('Hr.TVETLevelV') ?></option>
                            <option value="grade_12" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'grade_12' ? 'selected' : '' ?>><?= lang('Hr.grade12') ?></option>
                            <option value="grade_11" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'grade_11' ? 'selected' : '' ?>><?= lang('Hr.grade11') ?></option>
                            <option value="grade_10" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'grade_10' ? 'selected' : '' ?>><?= lang('Hr.grade10') ?></option>
                            <option value="grade_9" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'grade_9' ? 'selected' : '' ?>><?= lang('Hr.grade9') ?></option>
                            <option value="grade_8" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'grade_8' ? 'selected' : '' ?>><?= lang('Hr.grade8') ?></option>
                            <option value="grade_7" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'grade_7' ? 'selected' : '' ?>><?= lang('Hr.grade7') ?></option>
                            <option value="grade_6" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'grade_6' ? 'selected' : '' ?>><?= lang('Hr.grade6') ?></option>
                            <option value="grade_5" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'grade_5' ? 'selected' : '' ?>><?= lang('Hr.grade5') ?></option>
                            <option value="grade_4" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'grade_4' ? 'selected' : '' ?>><?= lang('Hr.grade4') ?></option>
                            <option value="grade_3" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'grade_3' ? 'selected' : '' ?>><?= lang('Hr.grade3') ?></option>
                            <option value="grade_2" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'grade_2' ? 'selected' : '' ?>><?= lang('Hr.grade2') ?></option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="field_of_study" class="form-label"><?= lang('Hr.fieldOfstudy') ?></label>
                        <input type="text" class="form-control" name="field_of_study" id="field_of_study" value="<?= old('field_of_study', $educationHistory->field_of_study ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="institution" class="form-label"><?= lang('Hr.institution') ?> <span class="required-star">*</span></label>
                        <input type="text" class="form-control" name="institution" id="institution" value="<?= old('institution', $educationHistory->institution ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="start_date" class="form-label"><?= lang('Hr.startDate') ?> <span class="required-star">*</span></label>
                        <input type="text" class="form-control start-date" name="start_date" id="start_date" value="<?= old('start_date', $educationHistory->start_date ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="end_date" class="form-label"><?= lang('Hr.endDate') ?> <span class="required-star">*</span></label>
                        <input type="text" class="form-control end-date" name="end_date" id="end_date" value="<?= old('end_date', $educationHistory->end_date ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="cgpa" class="form-label"><?= lang('Hr.cgpa') ?></label>
                        <input type="text" class="form-control" name="cgpa" id="cgpa" value="<?= old('cgpa', ($educationHistory->cgpa == '0.00' || $educationHistory->cgpa == 0) ? '' : $educationHistory->cgpa ?? '') ?>">
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" id="submitBtn" class="btn btn-primary rounded-pill"><?= lang('Hr.save') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Initialize Tom Select for the degree dropdown
    document.querySelectorAll('.degree-select').forEach(function(selectEl) {
        if (selectEl && !selectEl.tomselect) {
            new TomSelect(selectEl, {
                create: false,
                allowEmptyOption: true
            });
        }
    });

    // Initialize Flatpickr for date inputs
    flatpickr('.start-date', {
        enableTime: false,
        dateFormat: "Y-m-d",
        disableMobile: "true",
        locale: { firstDayOfWeek: 1 }
    });
    
    flatpickr('.end-date', {
        enableTime: false,
        dateFormat: "Y-m-d",
        disableMobile: "true",
        locale: { firstDayOfWeek: 1 }
    });
</script>

<script>
    // Add event listener for `htmx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    // Add event listener for `htmx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
            if (typeof closeModal === 'function') {
                closeModal();
            }
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>