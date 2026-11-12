<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div id="modal-response"></div>
        <form 
            hx-post="<?= $adminLink . 'approve/' . esc($leave->hash_id) ?>"
            hx-target="#modal-response"
            hx-swap="innerHTML"
            hx-disabled-elt="#approveBtn"
            hx-indicator="#loading-spinner">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="approveModalLabel"><?= lang('Hr.approve') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to approve this leave request?</p>
                    <input type="hidden" name="return_to" value="<?= esc($returnTo ?? '') ?>">
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" id="approveBtn" class="btn btn-primary rounded-pill">
                        <span id="loading-spinner" class="spinner-border spinner-border-sm me-2" style="display:none;"></span>
                        <?= lang('Hr.approve') ?>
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