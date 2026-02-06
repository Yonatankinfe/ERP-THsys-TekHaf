<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header bg-warning bg-opacity-10 border-0">
            <h5 class="modal-title" id="changeStatusModalLabel">
                <i data-lucide="alert-triangle" class="me-2" style="width: 20px; height: 20px;"></i>
                <?= lang('PayrollPeriods.changeTo') ?> <?= esc($newStatus) ?>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <form action="<?= $adminLink ?>change-status/<?= esc($period->hash_id) ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="status" value="<?= esc($newStatus) ?>">

            <div class="modal-body">
                <p>
                    <?= str_replace(':status', esc($newStatus), lang('PayrollPeriods.confirmStatusChange')) ?>
                </p>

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
                        <?= esc($period->status) ?> → <span class="text-primary"><?= esc($newStatus) ?></span>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i data-lucide="x" class="me-1" style="width: 16px; height: 16px;"></i>
                    <?= lang('PayrollPeriods.cancel') ?>
                </button>
                <button type="submit" class="btn btn-warning">
                    <i data-lucide="check" class="me-1" style="width: 16px; height: 16px;"></i>
                    <?= lang('PayrollPeriods.changeTo') ?> <?= esc($newStatus) ?>
                </button>
            </div>
        </form>
    </div>
</div>
