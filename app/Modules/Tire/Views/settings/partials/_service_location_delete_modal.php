<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true"
    aria-labelledby="tireServiceLocationDeleteTitle" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0 tire-policy-form-modal__content tire-service-location-modal-content">
            <div class="modal-header border-0 px-4 pt-4 pb-2">
                <div>
                    <h2 class="modal-title h5 fw-bold mb-1" id="tireServiceLocationDeleteTitle"><?= lang('Tire.removeServiceLocation') ?></h2>
                    <p class="text-muted small mb-0"><?= esc($serviceLocation->branch_name) ?> · <?= esc($serviceLocation->location) ?></p>
                </div>
                <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body px-4 pt-2">
                <p class="mb-0"><?= lang('Tire.removeServiceLocationConfirmation') ?></p>
            </div>
            <form class="tire-settings-submit-form" hx-post="<?= url_to('tire-service-location-remove', esc($serviceLocation->hash_id)) ?>"
                hx-target="#modal-response" hx-swap="innerHTML">
                <div id="modal-response"></div>
                <?= csrf_field() ?>
                <div class="modal-footer border-0 px-4 pb-4 pt-3">
                    <button type="submit" class="btn btn-danger rounded-pill px-4 py-2">
                        <span class="spinner-border spinner-border-sm me-2 d-none tire-settings-submit-spinner" role="status" aria-hidden="true"></span>
                        <i class="fas fa-trash me-2 tire-settings-save-icon" aria-hidden="true"></i><?= lang('Tire.removeServiceLocation') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Tire.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
