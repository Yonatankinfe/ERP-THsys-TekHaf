<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div class="modal fade show" id="modal" style="display:block;" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h4 class="modal-title fw-bold text-dark fs-4" id="approveModalLabel"><?= lang('Hr.updateBalance') ?></h4>
                <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" 
                        data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>

            <div class="modal-body px-4 pt-4 pb-2">
                <div id="modal-response"></div>

                <form 
                    hx-post="<?= $adminLink . 'updateLeaveBalance/' . esc($getEmployeeIdByLeaveBalance->hash_id) ?>"
                    hx-target="#modal-response"
                    hx-swap="innerHTML"
                    hx-disabled-elt="#submitBtn"
                    hx-indicator="#loading-spinner"
                    class="modal-content shadow-lg border-0 rounded-4"> 

                    <?= csrf_field() ?>

                    <div class="mb-4 p-3 bg-light rounded-3 border border-light-subtle">
                        <label class="form-label text-muted small fw-bold mb-1 text-uppercase letter-spacing-1"><?= lang('Hr.employeeName') ?></label>
                        <div class="fs-5 text-dark fw-semibold"><?= esc($employeeName) ?></div>
                        <input type="hidden" name="employeeName" value="<?= esc($employeeName) ?>">
                    </div>

                    <div class="mb-4">
                        <label for="currentBalance" class="form-label fw-semibold text-dark"><?= lang('Hr.currentBalance') ?></label>
                        <div class="input-group input-group-lg shadow-sm rounded-3">
                            <input type="number" class="form-control focus-ring" id="currentBalance" name="currentBalance" value="<?= esc($employeeCurrentBalance) ?>" required>
                            <span class="input-group-text bg-white text-muted border-start-0"><?= lang('Hr.days') ?></span> 
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="updateNote" class="form-label fw-semibold text-dark"><?= lang('Hr.note') ?> <span class="text-muted fw-normal small">(Optional)</span></label>
                        <textarea class="form-control focus-ring shadow-sm rounded-3" id="updateNote" name="updateNote" rows="3"><?= esc($employeeNote) ?></textarea>
                    </div>

                    <div class="modal-footer border-0">
                        <button type="submit" id="submitBtn" class="btn btn-primary rounded-pill">
                            <span id="loading-spinner" class="htmx-indicator spinner-border spinner-border-sm ms-2" role="status"></span>
                            <?= lang('Hr.update') ?>
                        </button>
                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// ================== Disable fields during request ==================
document.addEventListener("htmx:beforeRequest", function (event) {
    const form = event.target;
    if (form && form.tagName === "FORM") {
        form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
    }
});

// ================== Re-enable fields after request ==================
document.addEventListener("htmx:afterRequest", function (event) {
    const form = event.target;
    if (form && form.tagName === "FORM") {
        form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
    }
});

// ================== Clear old messages before each request ==================
document.addEventListener("htmx:beforeRequest", function () {
    const responseDiv = document.getElementById("modal-response");
    if (responseDiv) responseDiv.innerHTML = '';
});
</script>