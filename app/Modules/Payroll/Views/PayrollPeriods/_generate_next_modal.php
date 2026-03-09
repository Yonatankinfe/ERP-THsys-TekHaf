<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-sm">
        <div class="modal-header border-0 pb-0">
            <h5 class="modal-title" id="generateNextPeriodModalLabel">
                <i data-lucide="plus-circle" class="me-2" style="width: 20px; height: 20px;"></i>
                <?= lang('PayrollPeriods.generateNext') ?>
            </h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
        </div>
        <form id="generateNextPeriodForm" 
              action="<?= $adminLink ?>generate-next" 
              method="POST"
              onsubmit="showLoadingOverlay()">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="mb-4 text-center">
                   
                    <p class="mb-0 small text-muted">This will automatically create the next payroll period and generate payroll sheets for employees.</p>
                </div>
                
                <div class="mb-3">
                    <label for="modal_branch_id" class="form-label"><?= lang('PayrollPeriods.generatePayrollFor') ?></label>
                    <select class="form-select" id="modal_branch_id" name="branch_id">
                        <option value=""><?= lang('PayrollPeriods.allBranches') ?></option>
                        <?php if (isset($branches) && !empty($branches)): ?>
                            <?php foreach ($branches as $branch): ?>
                                <option value="<?= $branch->id ?>"><?= esc($branch->branch_name) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="form-text"><?= lang('PayrollPeriods.branchSelectionHelp') ?></div>
                </div>
                
                <div class="border rounded-3 p-3 d-flex align-items-start mb-0 bg-light">
                    <i data-lucide="alert-triangle" class="me-2 mt-1 text-warning" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
                    <div>
                        <p class="mb-0 small text-muted">This action will create a new payroll period. Please confirm to proceed.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 ">
                <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">
                    <?= lang('PayrollPeriods.cancel') ?>
                </button>
                <button type="submit" class="btn btn-primary rounded-pill">
                    Generate
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        var form = document.getElementById('generateNextPeriodForm');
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