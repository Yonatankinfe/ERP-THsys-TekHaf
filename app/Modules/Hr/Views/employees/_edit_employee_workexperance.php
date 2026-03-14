<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">

    <div id="modal-response"></div>

      <form 
        hx-post="<?= $adminLink .'editWorkExperanceEmployee' .'/'. esc($workExperience->hash_id) ?>"
        hx-target="#modal-response"
        hx-swap="innerHTML"
        hx-disabled-elt="#submitBtn"
        hx-indicator="#loading-spinner">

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