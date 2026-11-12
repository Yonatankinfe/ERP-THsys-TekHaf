<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
    <div id="modal-response"></div>
    <form 
        hx-post="<?= $adminLink . 'backtodraft/' . esc($leave->hash_id) ?>"
        hx-target="#modal-response"
        hx-swap="innerHTML"
        hx-disabled-elt="#backToDraftBtn"
        hx-indicator="#loading-spinner">
        <div class="modal-content">
            <div class="modal-header border-0">
              <h5 class="modal-title" id="backToDraftModalLabel"><?= lang('Hr.backToDraft') ?></h5>
              <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label for="comment_back-to-draft" class="form-label"><?= lang('Hr.comment') ?></label>
                <textarea class="form-control" id="comment_back-to-draft" name="comment_back-to-draft"></textarea>
              </div>
              <input type="hidden" name="return_to" value="<?= esc($returnTo ?? '') ?>">
            </div>
            <div class="modal-footer border-0">
              <button type="submit" id="backToDraftBtn" class="btn btn-primary rounded-pill">
                <span id="loading-spinner" class="spinner-border spinner-border-sm me-2" style="display:none;"></span>
                <?= lang('Hr.backToDraft') ?>
              </button>
              <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">
                <?= lang('Hr.cancel') ?>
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