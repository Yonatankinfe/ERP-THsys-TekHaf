<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block tire-policy-delete-modal" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="deleteTireBrandCategoryTitle" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0">
                <h2 class="modal-title h5 fw-bold" id="deleteTireBrandCategoryTitle"><?= lang('Tire.removeBrandCategory') ?></h2>
                <button type="button" class="btn-close" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <div id="modal-response"></div>
            <form class="tire-settings-submit-form" hx-post="<?= url_to('tire-brand-category-remove', esc($category->hash_id)) ?>" hx-target="#modal-response" hx-swap="innerHTML">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p class="mb-2"><?= lang('Tire.removeBrandCategoryConfirmation') ?></p>
                    <div class="fw-semibold"><?= esc($category->category_name) ?> <span class="small text-muted">(#<?= esc(str_pad((string) $category->id, 6, '0', STR_PAD_LEFT)) ?>)</span></div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-danger rounded-pill"><span class="spinner-border spinner-border-sm me-2 d-none tire-settings-submit-spinner" role="status" aria-hidden="true"></span><?= lang('Tire.removeBrandCategory') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()"><?= lang('Tire.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
