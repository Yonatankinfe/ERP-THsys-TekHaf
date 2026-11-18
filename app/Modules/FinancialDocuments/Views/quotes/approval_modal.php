<?php
$isDraft = $voucher->approval_status === 'draft';
?>
<div id="modal-backdrop" class="modal-backdrop fade"></div>
<div id="modal" class="modal fade d-block erp-modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="erp-modal-title">

    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content">

            <div class="erp-modal__head border-bottom-0">
                <span class="erp-modal__icon erp-modal__icon--<?= $isDraft ? 'primary' : 'success' ?>" aria-hidden="true">
                    <i class="fas <?= $isDraft ? 'fa-paper-plane' : 'fa-check-double' ?>"></i>
                </span>
                <div class="erp-modal__head-text">
                    <h5 class="erp-modal__title" id="erp-modal-title">
                        <?= $isDraft ? lang('FinancialDocuments.labelSubmitForApproval') : lang('FinancialDocuments.labelApprove') ?>
                    </h5>
                    <p class="erp-modal__subtitle">
                        #<?= esc($voucher->reference_number) ?><?= ! empty($voucher->client_with_bank) ? ' · ' . esc($voucher->client_with_bank) : '' ?>
                    </p>
                </div>
                <button type="button" class="btn-close erp-modal__close" aria-label="Close" onclick="closeModal()"></button>
            </div>

            <!-- The loaded content is one form element holding the scrolling body AND the pinned footer. -->
            <div id="approval-content" class="ap-host"
                 hx-get="<?= url_to('quote-approval-content', $voucherId) ?>"
                 hx-trigger="load"
                 hx-target="this"
                 hx-swap="innerHTML"
                 hx-indicator="#approval-indicator">

                <div id="approval-indicator" class="htmx-indicator">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden"><?= lang('FinancialDocuments.loading') ?></span>
                        </div>
                        <p class="mt-2"><?= lang('FinancialDocuments.loadingDetails') ?></p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?= view('App\Modules\FinancialDocuments\Views\quotes\_workflow_modal_styles') ?>
<?= view('App\Modules\FinancialDocuments\Views\quotes\_workflow_modal_script') ?>