<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
    <div id="modal-response"></div>
     <form 
        hx-post="<?= $adminLink . 'RemoveEmployeeWorkExperience/' .esc($workExperience->hash_id) ?>"
        hx-target="#modal-response"
        hx-swap="innerHTML"
        hx-disabled-elt="#deleteBtn"
        hx-indicator="#loading-spinner">

          <div class="modal-content">
            <div class="modal-header border-0">
              <h5 class="modal-title" id="rejectModalLabel"><?= lang('Hr.delete') ?></h5>
                <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body border-0">
                 Are you sure you want to remove this work experience?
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