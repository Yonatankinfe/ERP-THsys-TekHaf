<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div class="modal fade show" id="modal" style="display:block;">
    <div class="modal-dialog">
        <!-- This is where HTMX will put the success/error alert -->
        <div id="modal-response"></div>

        <form 
            hx-post="<?= $adminLink . 'RemoveEmployeeEducationHistory/' . esc($educationHistory->hash_id) ?>"
            hx-target="#modal-response"
            hx-swap="innerHTML"
            hx-disabled-elt="#deleteBtn"
            hx-indicator="#loading-spinner">

            <?= csrf_field() ?>   <!-- ← Fixes 403 errors in CodeIgniter -->

            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Hr.delete') ?></h5>
                    <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" 
                            onclick="closeModal()"></button>
                </div>

                <div class="modal-body">
                    Are you sure you want to remove this education history?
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