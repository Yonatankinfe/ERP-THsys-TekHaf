<div class="modal fade show" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger"><?= lang('JobSettings.deleteGrade') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <form action="<?= $gradesLink . 'remove/' . esc($grade->hash_id) ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p class="mb-3">Are you sure you want to remove the grade <strong><?= esc($grade->name) ?></strong> (<?= esc($grade->code) ?>)?</p>
                    <p class="small text-muted mb-0">Any linked positions must be reassigned before deleting.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal"
                        onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill"><?= lang('JobSettings.deleteGrade') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show" id="modal-backdrop"></div>

