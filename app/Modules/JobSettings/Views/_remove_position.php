<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">

    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger"><?= lang('JobSettings.deletePosition') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <div id="hx_response"></div>

            <form action="<?= $positionsLink . 'remove/' . esc($position->hash_id) ?>" method="post"
                hx-post="<?= $positionsLink . 'remove/' . esc($position->hash_id) ?>"
                hx-target="#hx_response"
                hx-swap="innerHTML"
                hx-boost="false"
                autocomplete="off"
                data-disable-buttons="true">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p class="mb-3">Delete position <strong><?= esc($position->title) ?></strong>? This action cannot be undone.</p>
                    <div class="border rounded-3 p-3">
                        <div class="small text-muted text-uppercase mb-1"><?= lang('JobSettings.grade') ?></div>
                        <div><?= esc($position->grade_code ?? '—') ?> <?= esc($position->grade_name ?? '') ?></div>
                    </div>
                </div>
                <div class="modal-footer border-0">

                    <button type="submit" class="btn btn-danger px-4 rounded-pill"><?= lang('JobSettings.deletePosition') ?></button>
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal"
                        onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                        Cancel
                    </button>                    
                </div>
            </form>
        </div>
    </div>
</div>
