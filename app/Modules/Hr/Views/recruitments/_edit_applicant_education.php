<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
    <form action="<?= $adminLink . 'editEducationForApplicant/' . esc($educationHistory['hash_id']) ?>" method="post">   
        <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title" id="editEducationModalLabel"><?= lang('Hr.edit') ?> education</h5>
          <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
        </div>
        <div class="modal-body">
        
          <div class="mb-3">
            <label for="degree_name" class=""><?= lang('Hr.degree') ?></label>
            <select class="form-select" name="degree_name" id="degree_name" required>
                <option value="" <?= !isset($educationHistory['degree_name']) ? 'selected' : '' ?>>Select Degree</option>
                <option value="certificate" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == 'certificate' ? 'selected' : '' ?>>Certificate</option>
                <option value="diploma" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == 'diploma' ? 'selected' : '' ?>>Diploma</option>
                <option value="advanced_diploma" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == 'advanced_diploma' ? 'selected' : '' ?>>Advanced Diploma</option>
                <option value="bachelor's_degree" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == "bachelor's_degree" ? 'selected' : '' ?>>Bachelor's Degree</option>
                <option value="master's_Degree" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == "master's_Degree" ? 'selected' : '' ?>>Master's Degree</option>
                <option value="doctorate/phD" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == 'doctorate/phD' ? 'selected' : '' ?>>Doctorate / PhD</option>
                <option value="professional_certification" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == 'professional_certification' ? 'selected' : '' ?>>Professional Certification</option>
                <option value="TVET_level_I" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == 'TVET_level_I' ? 'selected' : '' ?>>TVET Level I</option>
                <option value="TVET_level_II" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == 'TVET_level_II' ? 'selected' : '' ?>>TVET Level II</option>
                <option value="TVET_level_III" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == 'TVET_level_III' ? 'selected' : '' ?>>TVET Level III</option>
                <option value="TVET_level_IV" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == 'TVET_level_IV' ? 'selected' : '' ?>>TVET Level IV</option>
                <option value="TVET_level_V" <?= isset($educationHistory['degree_name']) && $educationHistory['degree_name'] == 'TVET_level_V' ? 'selected' : '' ?>>TVET Level V</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="field_of_study" class=""><?= lang('Hr.fieldOfstudy') ?></label>
            <input type="text" class="form-control" name="field_of_study" id="field_of_study" value="<?= old('field_of_study', $educationHistory['field_of_study'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="institution" class=""><?= lang('Hr.institution') ?></label>
            <input type="text" class="form-control" name="institution" id="institution" value="<?= old('institution', $educationHistory['institution'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="start_date" class=""><?= lang('Hr.startDate') ?></label>
            <input type="text" class="form-control" name="start_date" id="start_date" value="<?= old('start_date', $educationHistory['start_date'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="end_date" class=""><?= lang('Hr.endDate') ?></label>
            <input type="text" class="form-control" name="end_date" id="end_date" value="<?= old('end_date', $educationHistory['end_date'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="cgpa" class=""><?= lang('Hr.cgpa') ?></label>
            <input type="text" class="form-control" name="cgpa" id="cgpa" value="<?= old('cgpa', $educationHistory['cgpa'] ?? '') ?>">
        </div>
          
        <div class="modal-footer border-0">
          <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Hr.save') ?></button>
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