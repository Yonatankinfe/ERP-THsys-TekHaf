<div class="modal fade show" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger"><?= lang('JobSettings.deletePosition') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <form action="<?= $positionsLink . 'remove/' . esc($position->hash_id) ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p class="mb-3">Delete position <strong><?= esc($position->title) ?></strong>? This action cannot be undone.</p>
                    <div class="border rounded-3 p-3">
                        <div class="small text-muted text-uppercase mb-1"><?= lang('JobSettings.grade') ?></div>
                        <div><?= esc($position->grade_code ?? '—') ?> <?= esc($position->grade_name ?? '') ?></div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal"
                        onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill"><?= lang('JobSettings.deletePosition') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show" id="modal-backdrop"></div>