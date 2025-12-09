<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
    <form action="<?= $adminLink . 'editEducationForApplicant/' . esc($educationHistory->hash_id) ?>" method="post">   
        <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editEducationModalLabel"><?= lang('Jobs.edit') ?> Education</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
        </div>
        <div class="modal-body">
        
          <div class="mb-3">
            <label for="degree_name" class=""><?= lang('Jobs.degree') ?></label>
            <select class="form-select" name="degree_name" id="degree_name" required>
                <option value="" <?= !isset($educationHistory->degree_name) ? 'selected' : '' ?>><?= lang('Employees.selectDegree') ?></option>
                <option value="certificate" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'certificate' ? 'selected' : '' ?>><?= lang('Employees.certificate') ?></option>
                <option value="diploma" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'diploma' ? 'selected' : '' ?>><?= lang('Employees.diploma') ?></option>
                <option value="advanced_diploma" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'advanced_diploma' ? 'selected' : '' ?>><?= lang('Employees.advancedDiploma') ?></option>
                <option value="bachelor's_degree" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == "bachelor's_degree" ? 'selected' : '' ?>><?= lang('Employees.bachelorsDegree') ?></option>
                <option value="master's_Degree" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == "master's_Degree" ? 'selected' : '' ?>><?= lang('Employees.mastersDegree') ?></option>
                <option value="doctorate/phD" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'doctorate/phD' ? 'selected' : '' ?>><?= lang('Employees.doctoratePhD') ?></option>
                <option value="professional_certification" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'professional_certification' ? 'selected' : '' ?>><?= lang('Employees.professionalCertification') ?></option>
                <option value="TVET_level_I" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'TVET_level_I' ? 'selected' : '' ?>><?= lang('Employees.TVETLevelI') ?></option>
                <option value="TVET_level_II" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'TVET_level_II' ? 'selected' : '' ?>><?= lang('Employees.TVETLevelII') ?></option>
                <option value="TVET_level_III" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'TVET_level_III' ? 'selected' : '' ?>><?= lang('Employees.TVETLevelIII') ?></option>
                <option value="TVET_level_IV" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'TVET_level_IV' ? 'selected' : '' ?>><?= lang('Employees.TVETLevelIV') ?></option>
                <option value="TVET_level_V" <?= isset($educationHistory->degree_name) && $educationHistory->degree_name == 'TVET_level_V' ? 'selected' : '' ?>><?= lang('Employees.TVETLevelV') ?></option>
            </select>
        </div>
        <div class="mb-3">
            <label for="field_of_study" class=""><?= lang('Jobs.fieldOfstudy') ?></label>
            <input type="text" class="form-control" name="field_of_study" id="field_of_study" value="<?= old('field_of_study', $educationHistory->field_of_study ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="institution" class=""><?= lang('Jobs.institution') ?></label>
            <input type="text" class="form-control" name="institution" id="institution" value="<?= old('institution', $educationHistory->institution ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="start_date" class=""><?= lang('Jobs.startDate') ?></label>
            <input type="text" class="form-control" name="start_date" id="start_date" value="<?= old('start_date', $educationHistory->start_date ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="end_date" class=""><?= lang('Jobs.endDate') ?></label>
            <input type="text" class="form-control" name="end_date" id="end_date" value="<?= old('end_date', $educationHistory->end_date ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="cgpa" class=""><?= lang('Jobs.cgpa') ?></label>
            <input type="text" class="form-control" name="cgpa" id="cgpa" value="<?= old('cgpa', $educationHistory->cgpa ?? '') ?>">
        </div>
          
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Jobs.save') ?></button>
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