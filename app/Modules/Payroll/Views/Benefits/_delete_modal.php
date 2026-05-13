<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?= lang('Benefits.delete') ?> <?= esc($benefit->name ?? '') ?>?
                </h5>
                <button
                    type="button"
                    class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('Benefits.close') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">
                    <?= lang('Benefits.confirmDelete') ?>
                </p>
                <ul class="list-unstyled small text-muted mb-0">
                    <li><strong><?= lang('Benefits.name') ?>:</strong> <?= esc($benefit->name ?? '') ?></li>
                    <li><strong><?= lang('Benefits.status') ?>:</strong> <?= esc($benefit->status ?? '') ?></li>
                </ul>
            </div>
            <div class="modal-footer border-0">
                <button
                    type="button"
                    class="btn btn-light rounded-pill"
                    data-bs-dismiss="modal"
                    onclick="closeModal()"
                >
                    <?= lang('Benefits.cancel') ?>
                </button>
                <form
                    action="<?= $adminLink . 'delete/' . ($benefit->hash_id ?? '') ?>"
                    method="post"
                    class="d-inline"
                    onsubmit="var b=this.querySelector('#submit-btn'); if(b){b.disabled=true;b.innerHTML='<span class=&quot;spinner-border spinner-border-sm me-2&quot;></span><?= esc(lang('Benefits.loading')) ?>';} var f=this; setTimeout(function(){f.submit();},50); return false;"
                >
                    <?= csrf_field() ?>
                    <button id="submit-btn" type="submit" class="btn btn-danger rounded-pill">
                        <?= lang('Benefits.delete') ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
