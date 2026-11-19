<?php
/**
 * New customer status follow-up modal (redesigned).
 *
 * Same .erp-modal chrome as the rest of the ERP (see erp.css).
 * Field names, hx-* wiring and hidden inputs are unchanged; only the
 * presentation is new.
 *
 * @var \App\Modules\Clients\Entities\Client $client
 * @var array $predefinedFeedbacks
 * @var string $adminLink
 */

$formId   = 'customer-status-followup-form';
$submitId = 'btnSave';
$indId    = 'customer-status-followup-submit-indicator';
$ind      = '#' . $indId;
?>
<div id="modal-backdrop" class="modal-backdrop fade"></div>
<div id="modal" class="modal fade d-block erp-modal_999" tabindex="-1" role="dialog"
     aria-modal="true" aria-labelledby="erp-modal-title">

    
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

           <div id="indicator" class="htmx-indicator text-center d-none">
                <span class="badge badge-warning"><?= lang('Clients.labelProcessing') ?></span>
            </div>

            <div id="hx_response"></div>

             <div class="erp-modal__head border-bottom-0">
                <span class="erp-modal__icon erp-modal__icon--primary" aria-hidden="true">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="erp-modal__head-text">
                    <h5 class="erp-modal__title" id="erp-modal-title"><?= lang('Clients.newCustomerStatusFollowUp') ?></h5>
                    <p class="erp-modal__subtitle"><?= esc(standardize_name($client->title)) ?></p>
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
                  hx-post="<?= $adminLink . 'saveStatusFollowUp' ?>"
                  hx-target="#hx_response"
                  hx-swap="innerHTML"
                  hx-indicator="<?= $ind ?>"
                  hx-disabled-elt="find input[type='submit']">
                <?= csrf_field() ?>

                <input type="hidden" id="entity_type" name="entity_type" value="client">
                <?php if (! is_null($client->id)) : ?>
                    <input type="hidden" id="entity_id" name="entity_id" value="<?= $client->id ?>">
                <?php endif; ?>
                <input type="hidden" readonly id="user_id" name="user_id"
                       value="<?= old('user_id', $client->user_id ?? auth()->id()) ?>">
                <input type="hidden" id="follow_up_date" name="follow_up_date"
                       value="<?= date('Y-m-d') ?>">

                 <div class="erp-modal__body modal-body">
                    <div class="erp-field<?= has_error('feedback_id') ? ' erp-field--error' : '' ?>">
                        <label for="feedback_id" class="erp-field__label">
                            <?= lang('Clients.predefinedFeedback') ?> <span class="erp-req" aria-hidden="true">*</span>
                        </label>
                        <div class="erp-field__control">
                            <select class="form-select" id="feedback_id" name="feedback_id" required style="width: 100%;">
                                <option value=""><?= lang('Clients.choosePredefinedFeedback') ?></option>
                                <?php foreach ($predefinedFeedbacks as $feedback) : ?>
                                    <option value="<?= $feedback->id ?>">
                                        <?= esc($feedback->feedback_text) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div id="feedback_id_error" class="erp-field__error">
                            <?php if (has_error('feedback_id')) { echo esc(error('feedback_id')); } ?>
                        </div>
                    </div>

                    <div class="row gy-3">
                        <div class="col-md-6">
                            <div class="erp-field<?= has_error('status') ? ' erp-field--error' : '' ?>">
                                <label for="status" class="erp-field__label">
                                    <?= lang('Clients.status') ?> <span class="erp-req" aria-hidden="true">*</span>
                                </label>
                                <div class="erp-field__control">
                                    <select class="form-select" id="status" name="status" required>
                                        <option value=""><?= lang('Clients.selectStatus') ?></option>
                                        <option value="in_progress" selected><?= lang('Clients.statusInProgress') ?></option>
                                        <option value="completed"><?= lang('Clients.statusCompleted') ?></option>
                                        <option value="on_hold"><?= lang('Clients.statusOnHold') ?></option>
                                        <option value="failed"><?= lang('Clients.statusFailed') ?></option>
                                    </select>
                                </div>
                                <div id="status_error" class="erp-field__error">
                                    <?php if (has_error('status')) { echo esc(error('status')); } ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="erp-field<?= has_error('priority') ? ' erp-field--error' : '' ?>">
                                <label for="priority" class="erp-field__label">
                                    <?= lang('Clients.priority') ?> <span class="erp-req" aria-hidden="true">*</span>
                                </label>
                                <div class="erp-field__control">
                                    <select class="form-select" id="priority" name="priority" required>
                                        <option value=""><?= lang('Clients.selectPriority') ?></option>
                                        <option value="low"><?= lang('Clients.priorityLow') ?></option>
                                        <option value="medium"><?= lang('Clients.priorityMedium') ?></option>
                                        <option value="high"><?= lang('Clients.priorityHigh') ?></option>
                                    </select>
                                </div>
                                <div id="priority_error" class="erp-field__error">
                                    <?php if (has_error('priority')) { echo esc(error('priority')); } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="erp-field<?= has_error('next_follow_up_date') ? ' erp-field--error' : '' ?>">
                        <label for="next_follow_up_date" class="erp-field__label">
                            <?= lang('Clients.nextFollowUpDate') ?> <span class="erp-req" aria-hidden="true">*</span>
                        </label>
                        <div class="erp-field__control">
                            <input type="text" class="form-control" id="next_follow_up_date"
                                   name="next_follow_up_date" placeholder="Next follow-up date" readonly required>
                        </div>
                        <div id="next_follow_up_date_error" class="erp-field__error">
                            <?php if (has_error('next_follow_up_date')) {
                                echo esc(error('next_follow_up_date'));
                            } ?>
                        </div>
                    </div>

                    <div class="erp-field">
                        <label for="notes" class="erp-field__label"><?= lang('Clients.labelRemarks') ?></label>
                        <div class="erp-field__control">
                            <textarea class="form-control" id="notes" name="notes" rows="2"
                                      placeholder="<?= lang('Clients.followUpRemarks') ?>"></textarea>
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
/* Modal dialog height management */
#modal .modal-dialog {
    height: calc(100% - var(--bs-modal-margin) * 2);
}

/* Bootstrap modal content */
#modal .modal-content {
    display: flex;
    flex-direction: column;
    max-height: 100%;
    overflow: hidden;
}

/* Form wrapper fills remaining available height */
#modal .customer_item_interest_form {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    min-height: 0;
    overflow: hidden;
}

/* Form fills wrapper */
#modal .customer_item_interest_form form {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    min-height: 0;
    overflow: hidden;
}

/* Actual scrolling area */
#modal .erp-modal__body.modal-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    overscroll-behavior: contain;
}

/* Keep header and footer fixed */
#modal .erp-modal__head,
#modal .erp-modal__foot {
    flex: 0 0 auto;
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
    const feedbackSelect = document.getElementById('feedback_id');

    new TomSelect("#feedback_id",{
        create: false,
        sortField: {
            field: "text",
            direction: "asc"
        },
        placeholder: "<?= lang('Clients.choosePredefinedFeedback') ?>",
    });

    // Flatpickr initialization
    <?php
    $nextFollowUpDate = date('Y-m-d', strtotime("+30 days"));
    $today = date('Y-m-d', strtotime("today"));
    ?>

    flatpickr("#next_follow_up_date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        minDate: "<?= $today ?>",
        maxDate: "<?= $nextFollowUpDate ?>",
        disableMobile: "true",
        locale: {
            firstDayOfWeek: 1
        }
    });

    // Field validation on submit
    var form = document.getElementById('<?= $formId ?>');
    if (form) {
        form.addEventListener('submit', function (event) {
            var tomSelectInput = document.getElementById('feedback_id');
            if (tomSelectInput && !tomSelectInput.value) {
                tomSelectInput.classList.add('is-invalid');
                event.preventDefault();
                event.stopPropagation();
            }
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
        }, false);
    }

    // Button loading state
    document.getElementById('<?= $formId ?>')?.addEventListener('htmx:configRequest', function (evt) {
        var submitBtn = document.getElementById('<?= $submitId ?>');
        var indicator = document.getElementById('<?= $indId ?>');
        if (submitBtn && indicator) {
            submitBtn.disabled = true;
            indicator.classList.remove('d-none');
            var icon = submitBtn.querySelector('i');
            if (icon) { icon.style.display = 'none'; }
        }
    });

    document.getElementById('<?= $formId ?>')?.addEventListener('htmx:afterRequest', function (evt) {
        var submitBtn = document.getElementById('<?= $submitId ?>');
        var indicator = document.getElementById('<?= $indId ?>');
        if (submitBtn && indicator) {
            submitBtn.disabled = false;
            indicator.classList.add('d-none');
            var icon = submitBtn.querySelector('i');
            if (icon) { icon.style.display = 'inline-block'; }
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
