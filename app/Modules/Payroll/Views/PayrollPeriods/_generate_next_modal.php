<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header bg-success bg-opacity-10 border-0">
            <h5 class="modal-title" id="generateNextPeriodModalLabel">
                <i data-lucide="plus-circle" class="me-2" style="width: 20px; height: 20px;"></i>
                <?= lang('PayrollPeriods.generateNext') ?>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="generateNextPeriodForm" 
              action="<?= $adminLink ?>generate-next" 
              method="POST"
              onsubmit="showLoadingOverlay()">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="alert alert-info border-0 d-flex align-items-start mb-4">
                    <i data-lucide="info" class="me-2 mt-1" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
                    <div>
                        <strong>Generate Next Period</strong><br>
                        <small>This will automatically create the next payroll period and generate payroll sheets for employees.</small>
                    </div>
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
                
                <div class="alert alert-warning border-0 d-flex align-items-start mb-0">
                    <i data-lucide="alert-triangle" class="me-2 mt-1" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
                    <div>
                        <small>This action will create a new payroll period. Please confirm to proceed.</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i data-lucide="x" class="me-1" style="width: 16px; height: 16px;"></i>
                    <?= lang('PayrollPeriods.cancel') ?>
                </button>
                <button type="submit" class="btn btn-success">
                    <i data-lucide="check" class="me-1" style="width: 16px; height: 16px;"></i>
                    Confirm & Generate
                </button>
            </div>
        </form>
    </div>
</div>