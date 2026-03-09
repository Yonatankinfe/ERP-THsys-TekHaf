<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
    <form action="<?= $adminLink . 'editWorkExperanceEmployee/' . esc($workExperience->hash_id) ?>" method="post">

      <div class="modal-content">
        <div class="modal-header border-0">
            <h5 class="modal-title" id="rejectModalLabel"><?= lang('Hr.edit') ?></h5>
                <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
        </div>

        <div class="modal-body">
            <div id="work-experience-container">
              <!-- Default work experience entry -->
              <div class="mb-3">
                  <label for="role" class=""><?= lang('Hr.role') ?></label>
                  <input type="text" class="form-control" id="role" name="role" value="<?= old('role', $workExperience->job_title ?? '') ?>" required>
              </div>

              <div class="mb-3">
                  <label for="institution" class=""><?= lang('Hr.institution') ?></label>
                  <input type="text" class="form-control" id="institution" name="institution" value="<?= old('institution', $workExperience->company ?? '') ?>" required>
              </div>

              <div class="mb-3">
                  <label for="start_date" class=""><?= lang('Hr.startDate') ?></label>
                  <input type="date" class="form-control" id="start_date" name="start_date" value="<?= old('start_date', $workExperience->start_date ?? '') ?>" required>
              </div>

              <div class="mb-3">
                  <label for="end_date" class=""><?= lang('Hr.endDate') ?></label>
                  <input type="date" class="form-control" id="end_date" name="end_date" value="<?= old('end_date', $workExperience->end_date ?? '') ?>" required>
              </div>
            </div>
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