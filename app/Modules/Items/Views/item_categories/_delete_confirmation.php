<div id="modal-backdrop" class="modal-backdrop fade show"></div>
<div class="modal fade show" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= $adminLink . $category->id . '/delete' ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-content ">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Items.deleteCategory') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="Close" onclick="closeModal()"></button>
                </div>
               
                <div class="modal-body">
                    <?= lang('Items.deleteCategoryConfirm', [esc($category->name)]) ?>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-danger rounded-pill"><?= lang('Items.deleteCategory') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()"><?= lang('Items.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>
