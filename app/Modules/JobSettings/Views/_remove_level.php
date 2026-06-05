<div class="modal fade show" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger"><?= lang('JobSettings.deleteLevel') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <form action="<?= $levelsLink . 'remove/' . esc($level->hash_id) ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p>
                        Remove Level <?= esc($level->level_number) ?>
                        from grade <strong><?= esc($grade->code ?? $level->grade_id) ?></strong>?
                    </p>
                    <p class="small text-muted mb-0">This level must not be linked to a position.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal"
                        onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill"><?= lang('JobSettings.deleteLevel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show" id="modal-backdrop"></div>

