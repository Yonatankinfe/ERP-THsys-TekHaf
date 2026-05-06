<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
    <div id="modal-response"></div>
     <form 
        hx-post="<?= $adminLink . 'holidays-remove/' .esc($holiday->hash_id) ?>"
        hx-target="#modal-response"
        hx-swap="innerHTML"
        hx-disabled-elt="#deleteBtn"
        hx-indicator="#loading-spinner">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title" id="rejectModalLabel"><?= lang('Hr.delete') ?></h5>
            <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to remove this holiday ?
        </div>
        <div class="modal-footer border-0">
          <button type="submit" id="deleteBtn" class="btn btn-danger rounded-pill">
              <span id="loading-spinner" class="spinner-border spinner-border-sm me-2" style="display:none;"></span>
              <?= lang('Hr.delete') ?>
          </button>
          <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">
              <?= lang('Branches.cancel') ?>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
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