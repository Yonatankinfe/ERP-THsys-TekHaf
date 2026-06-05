<?php $errors = $errors ?? []; ?>

<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i data-lucide="file-text" class="text-primary" style="width:18px;"></i>
                    <span><?= lang('Hr.payslipGenerateTitle') ?></span>
                </h5>
                <button type="button" class="btn-close" aria-label="<?= lang('Hr.close') ?>" onclick="closeModal()"></button>
            </div>
            <form
                action="<?= $adminLink . 'generatePayslip/' . esc($employee->hash_id) ?>"
                method="post"
            >
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p class="text-muted small mb-3">
                        <?= lang('Hr.payslipGenerateDescription') ?>
                    </p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label"><?= lang('Hr.payslipFromDate') ?> <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="start_date"
                                id="payslip_start_date"
                                class="form-control flatpickr-input <?= isset($errors['start_date']) ? 'is-invalid' : '' ?>"
                                value="<?= esc($defaultStartDate ?? date('Y-m-01')) ?>"
                                readonly="readonly"
                            >
                            <?php if (isset($errors['start_date'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['start_date']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= lang('Hr.payslipToDate') ?> <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="end_date"
                                id="payslip_end_date"
                                class="form-control flatpickr-input <?= isset($errors['end_date']) ? 'is-invalid' : '' ?>"
                                value="<?= esc($defaultEndDate ?? date('Y-m-d')) ?>"
                                readonly="readonly"
                            >
                            <?php if (isset($errors['end_date'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['end_date']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="alert alert-info d-flex align-items-start gap-2 mt-3 small mb-0">
                        <i data-lucide="info" style="width:16px;"></i>
                        <div>
                            <?= lang('Hr.payslipInfoPrint') ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">
                        <?= lang('Hr.close') ?>
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill d-flex align-items-center gap-2">
                        <i data-lucide="printer" style="width:16px;"></i>
                        <span><?= lang('Hr.payslipButtonGenerate') ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        function initPayslipFlatpickr() {
            if (typeof flatpickr === 'undefined') {
                return;
            }

            var startEl = document.getElementById('payslip_start_date');
            if (startEl && !startEl._flatpickr) {
                flatpickr(startEl, {
                    enableTime: false,
                    dateFormat: 'Y-m-d',
                    disableMobile: true,
                    locale: {
                        firstDayOfWeek: 1
                    }
                });
            }

            var endEl = document.getElementById('payslip_end_date');
            if (endEl && !endEl._flatpickr) {
                flatpickr(endEl, {
                    enableTime: false,
                    dateFormat: 'Y-m-d',
                    disableMobile: true,
                    locale: {
                        firstDayOfWeek: 1
                    }
                });
            }
        }

        initPayslipFlatpickr();
        window.setTimeout(initPayslipFlatpickr, 0);

        if (window.htmx) {
            document.body.addEventListener('htmx:afterSwap', initPayslipFlatpickr);
            document.body.addEventListener('htmx:afterSettle', initPayslipFlatpickr);
        }
    })();
</script>
