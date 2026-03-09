<div class="modal-dialog modal-dialog-centered modal-lg">
    <form
        hx-post="<?= $adminLink ?>delete-period/<?= esc($period->hash_id) ?>"
        hx-swap="none"
    >
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">

        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('PayrollPeriods.delete') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>"></button>
            </div>

            <div class="modal-body">
                <div class="alert alert-danger">
                    <i data-lucide="alert-triangle" class="me-2" style="width: 18px; height: 18px;"></i>
                    <strong><?= lang('Payroll.warning') ?>:</strong> This will permanently delete the payroll period and all payroll sheets under it.
                </div>

                <div class="row g-3">
                    <div class="col-md-12">
                        <div class="border rounded p-3 bg-light">
                            <div class="mb-2">
                                <strong><?= lang('PayrollPeriods.periodName') ?>:</strong>
                                <?= esc($period->getFormattedPeriodName()) ?>
                            </div>
                            <div class="mb-2">
                                <strong><?= lang('PayrollPeriods.dateRange') ?>:</strong>
                                <?= esc($period->getDateRange()) ?>
                            </div>
                            <div class="mb-0">
                                <strong><?= lang('PayrollPeriods.status') ?>:</strong>
                                <?= esc($period->status) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0">
                <button type="submit" class="btn btn-primary rounded-pill"><?= lang('PayrollPeriods.delete') ?></button>
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal"><?= lang('Branches.cancel') ?></button>
            </div>
        </div>
    </form>
</div>

<script>
    if (window.lucide && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
    }
</script>
