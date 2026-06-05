<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
      <div id="modal-response"></div>

      <form 
        hx-post="<?= $adminLink .'editEducationForApplicant' .'/'. esc($educationHistory->hash_id) ?>"
        hx-target="#modal-response"
        hx-swap="innerHTML"
        hx-disabled-elt="#submitBtn"
        hx-indicator="#loading-spinner">

          <div class="modal-body">
            <div class="modal-content">
              <div class="modal-header border-0">
                <h5 class="modal-title" id="editEducationModalLabel"><?= lang('Hr.edit') ?></h5>
                      <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
              </div>
            <div class="modal-body">
        
          <div class="mb-3">
            <label for="degree_name" class=""><?= lang('Hr.degree') ?></label>
            <select class="form-select" name="degree_name" id="degree_name" required>
                <option value="" <?= !isset($educationHistory->degree_name) ? 'selected' : '' ?>><?= lang('Hr.selectDegree') ?></option>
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
            </select>
        </div>
        <div class="mb-3">
            <label for="field_of_study" class=""><?= lang('Hr.fieldOfstudy') ?></label>
            <input type="text" class="form-control" name="field_of_study" id="field_of_study" value="<?= old('field_of_study', $educationHistory->field_of_study ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="institution" class=""><?= lang('Hr.institution') ?></label>
            <input type="text" class="form-control" name="institution" id="institution" value="<?= old('institution', $educationHistory->institution ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="start_date" class=""><?= lang('Hr.startDate') ?></label>
            <input type="text" class="form-control" name="start_date" id="start_date" value="<?= old('start_date', $educationHistory->start_date ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="end_date" class=""><?= lang('Hr.endDate') ?></label>
            <input type="text" class="form-control" name="end_date" id="end_date" value="<?= old('end_date', $educationHistory->end_date ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="cgpa" class=""><?= lang('Hr.cgpa') ?></label>
            <input type="text" class="form-control" name="cgpa" id="cgpa" value="<?= old('cgpa', $educationHistory->cgpa ?? '') ?>">
        </div>
          
        <div class="modal-footer border-0">
          <button type="submit" id="submitBtn" class="btn btn-primary rounded-pill"><?= lang('Hr.save') ?></button>
          <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>


flatpickr("#start_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD

    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

flatpickr("#end_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD

    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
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