<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-sm">
        <form id="generateBranchForm" 
              action="<?= $adminLink ?>generate-payroll/<?= $period->hash_id ?>" 
              method="GET"
              onsubmit="showGenerateBranchLoader()">
            <div class="modal-header border-0 pb-0 px-4 pt-4 align-items-start">
                <div>
                    <h5 class="modal-title d-flex align-items-center" id="generateBranchModalLabel">
                        <span class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                            <i data-lucide="plus-circle" class="text-primary" style="width: 18px; height: 18px;"></i>
                        </span>
                        <span><?= lang('PayrollPeriods.generatePayrollForBranchTitle') ?></span>
                    </h5>
                    <p class="text-muted small mb-0 mt-1">
                        <?= lang('PayrollPeriods.generatePayrollForBranchDescription') ?>
                        <strong><?= esc($period->getFormattedPeriodName()) ?></strong>.
                    </p>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body px-4 py-3">
                <div class="mb-3">
                    <label for="branch_id" class="form-label"><?= lang('PayrollPeriods.selectBranch') ?> <span class="text-danger">*</span></label>
                    <select class="form-select" id="branch_id" name="branch_id" required>
                        <option value=""><?= lang('PayrollPeriods.selectBranchPlaceholder') ?></option>
                        <?php if (isset($branches) && !empty($branches)): ?>
                            <?php foreach ($branches as $branch): ?>
                                <option value="<?= $branch->id ?>"><?= esc($branch->branch_name) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="form-text"><?= lang('PayrollPeriods.selectBranchHelp') ?></div>
                </div>
                <div class="bg-warning bg-opacity-10 rounded-3 p-3 d-flex align-items-start">
                    <i data-lucide="alert-triangle" class="text-warning me-2 mt-1" style="width: 16px; height: 16px; flex-shrink: 0;"></i>
                    <div class="small text-muted">
                        <strong><?= lang('PayrollPeriods.note') ?>:</strong> <?= lang('PayrollPeriods.generatePayrollForBranchNoteLine1') ?>
                        <?= lang('PayrollPeriods.generatePayrollForBranchNoteLine2') ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4 bg-light">
                <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">
                    <i data-lucide="x" class="me-1" style="width: 16px; height: 16px;"></i>
                    <?= lang('PayrollPeriods.cancel') ?>
                </button>
                <button type="submit" class="btn btn-primary rounded-pill">
                    <i data-lucide="check" class="me-1" style="width: 16px; height: 16px;"></i>
                    <?= lang('PayrollPeriods.save') ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        var form = document.getElementById('generateBranchForm');
        if (!form) {
            return;
        }

        form.addEventListener('submit', function () {
            try {
                var body = form.querySelector('.modal-body');
                if (body) {
                    body.style.pointerEvents = 'none';
                    body.style.opacity = '0.7';
                }

                form.querySelectorAll('input, select, textarea').forEach(function (el) {
                    try {
                        el.blur();
                    } catch (e) {
                        // ignore
                    }
                });

                var submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                }

                form.querySelectorAll('button').forEach(function (btn) {
                    btn.disabled = true;
                });
            } catch (e) {
                // ignore
            }
        });
    })();
</script>