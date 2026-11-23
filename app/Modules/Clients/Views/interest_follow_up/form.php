<?php
/**
 * New customer item interest modal (redesigned).
 *
 * Same .erp-modal chrome as the rest of the ERP (see erp.css).
 * Field names, hx-* wiring and hidden inputs are unchanged; only the
 * presentation is new.
 *
 * @var \App\Modules\Clients\Entities\Client $client
 * @var array $items
 * @var array $interestLevels
 * @var string $adminLink
 */

$formId   = 'customer-interest-form';
$submitId = 'btnSave';
$indId    = 'customer-interest-submit-indicator';
$ind      = '#' . $indId;
?>
<div id="modal-backdrop" class="modal-backdrop fade"></div>
<div id="modal" class="modal fade d-block" tabindex="-1" role="dialog"
     aria-modal="true" aria-labelledby="erp-modal-title">

    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="erp-modal__head border-bottom-0">
                <span class="erp-modal__icon erp-modal__icon--primary" aria-hidden="true">
                    <i class="fas fa-comments"></i>
                </span>
                <div class="erp-modal__head-text">
                    <h5 class="erp-modal__title" id="erp-modal-title">New Customer Item Interest</h5>
                    <p class="erp-modal__subtitle">
                        <?= esc(standardize_name($client->title)) ?>
                    </p>
                </div>
                <button type="button" class="btn-close erp-modal__close" aria-label="Close"
                        onclick="closeModal()"></button>
            </div>

            <div class="customer_item_interest_form" id="customer_item_interest_form">
            <form id="<?= $formId ?>"
                  name="frmSaveInterest"
                  hx-boost="false"
                  method="post"
                  autocomplete="off"
                  hx-include="closest .customer_item_interest_form"
                  hx-post="<?= $adminLink . 'saveInterest' ?>"
                  hx-target="#hx_response"
                  hx-swap="innerHTML"
                  hx-indicator="<?= $ind ?>"
                  hx-disabled-elt="find input[type='submit']">
                <?= csrf_field() ?>
                <div id="hx_response"></div>

                <?php if (! is_null($client->id)) : ?>
                    <input type="hidden" id="client_id" name="client_id" value="<?= $client->id ?>">
                <?php endif; ?>
                <input type="hidden" readonly id="user_id" name="user_id"
                       value="<?= old('user_id', $client->user_id ?? auth()->id()) ?>">

                <div class="erp-modal__body modal-body">
                    <div class="erp-field<?= has_error('item_id') ? ' erp-field--error' : '' ?>">
                        <label for="item_id" class="erp-field__label">
                            <?= lang('Clients.labelItemCode') ?> <span class="erp-req" aria-hidden="true">*</span>
                        </label>
                        <div class="erp-field__control">
                            <select class="form-select" id="item_id" name="item_id"
                                    required style="width: 100%;">
                                <option value=""><?= lang('Clients.chooseItemCode') ?></option>
                                <?php foreach ($items as $item) : ?>
                                    <option value="<?= $item->id ?>">
                                        <?= esc($item->code) ?> -
                                        <?= esc(standardize_name($item->title)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div id="item_id_error" class="erp-field__error">
                            <?php if (has_error('item_id')) { echo esc(error('item_id')); } ?>
                        </div>
                    </div>

                    <div class="row gy-3">
                        <div class="col-md-6">
                            <div class="erp-field<?= has_error('quantity') ? ' erp-field--error' : '' ?>">
                                <label for="quantity" class="erp-field__label">
                                    <?= lang('Clients.labelQuantity') ?> <span class="erp-req" aria-hidden="true">*</span>
                                </label>
                                <div class="erp-field__control">
                                    <select class="form-select" id="quantity" name="quantity" required>
                                        <option value=""><?= lang('Clients.selectQuantity') ?></option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                        <option value="9">9</option>
                                        <option value="10">10</option>
                                    </select>
                                </div>
                                <div id="quantity_error" class="erp-field__error">
                                    <?php if (has_error('quantity')) { echo esc(error('quantity')); } ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="erp-field<?= has_error('interest_level') ? ' erp-field--error' : '' ?>">
                                <label for="interest_level" class="erp-field__label">
                                    <?= lang('Clients.labelInterestLevel') ?> <span class="erp-req" aria-hidden="true">*</span>
                                </label>
                                <div class="erp-field__control">
                                    <select class="form-select" id="interest_level"
                                            name="interest_level" required>
                                        <option value="" selected disabled><?= lang('Clients.selectInterestLevel') ?></option>
                                        <?php foreach ($interestLevels as $code => $name): ?>
                                            <option value="<?= esc($code) ?>">
                                                <?= esc($name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div id="interest_level_error" class="erp-field__error">
                                    <?php if (has_error('interest_level')) {
                                        echo esc(error('interest_level'));
                                    } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="erp-field<?= has_error('notes') ? ' erp-field--error' : '' ?>">
                        <label for="notes" class="erp-field__label"><?= lang('Clients.labelRemarks') ?></label>
                        <div class="erp-field__control">
                            <textarea class="form-control" id="notes" name="notes" rows="2"
                                      placeholder="<?= lang('Clients.labelRemarks') ?>"></textarea>
                        </div>
                        <div id="notes_error" class="erp-field__error">
                            <?php if (has_error('notes')) { echo esc(error('notes')); } ?>
                        </div>
                    </div>
                </div>

                <div class="erp-modal__foot">
                    <button type="submit" class="erp-modal__btn erp-modal__btn--primary"
                            id="<?= $submitId ?>">
                        <span id="<?= $indId ?>" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none"
                              role="status"></span>
                        <?= lang('Clients.save') ?>
                    </button>
                    <button type="button" class="erp-modal__btn erp-modal__btn--ghost"
                            onclick="closeModal()"><?= lang('Clients.close') ?></button>
                </div>
            </form>
            </div>

        </div>
    </div>
</div>

<style>
#modal .modal-body {
    max-height: 70vh;
    overflow-y: auto;
}
</style>

<script>
(function () {
    var modal    = document.getElementById('modal');
    var backdrop = document.getElementById('modal-backdrop');

    function openModal() {
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                modal.classList.add('show');
                if (backdrop) { backdrop.classList.add('show'); }
                var af = modal.querySelector('[autofocus]');
                if (af) { af.focus(); }
            });
        });
    }

    function closeModal() {
        modal.classList.remove('show');
        if (backdrop) { backdrop.classList.remove('show'); }
        setTimeout(function () {
            modal.remove();
            if (backdrop) { backdrop.remove(); }
        }, 300);
    }

    function onKeydown(e) { if (e.key === 'Escape') { closeModal(); } }

    window.closeModal = closeModal;
    document.addEventListener('keydown', onKeydown);
    openModal();
})();
</script>

<script>
// Wait a tiny bit for DOM to settle after HTMX swap
setTimeout(function() {
    // TomSelect initialization
    const itemSelect = document.getElementById('item_id');
    if (itemSelect && !itemSelect.tomselect) {
        new TomSelect("#item_id",{
            create: false,
            maxOptions: 500,
            sortField: {
                field: "text",
                direction: "asc"
            },
            placeholder: "<?= lang('Clients.chooseItemCode') ?>",
        });
    }

    // Button loading state
    document.getElementById('<?= $formId ?>')?.addEventListener('htmx:configRequest', function (evt) {
        var submitBtn = document.getElementById('<?= $submitId ?>');
        var indicator = document.getElementById('<?= $indId ?>');
        if (submitBtn && indicator) {
            submitBtn.disabled = true;
            indicator.classList.remove('d-none');
        }
    });

    document.getElementById('<?= $formId ?>')?.addEventListener('htmx:afterRequest', function (evt) {
        var submitBtn = document.getElementById('<?= $submitId ?>');
        var indicator = document.getElementById('<?= $indId ?>');
        if (submitBtn && indicator) {
            submitBtn.disabled = false;
            indicator.classList.add('d-none');
        }

        var contentType = evt.detail.xhr.getResponseHeader('Content-Type');
        if (contentType && contentType.includes('application/json')) {
            try {
                var response = JSON.parse(evt.detail.xhr.response);
                if (response.success) {
                    setTimeout(closeModal, 1500);
                    setTimeout(function () { window.location.reload(); }, 2000);
                }
            } catch (e) { /* Not JSON, keep HTML response */ }
        }
    });
}, 50);
</script>
