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
                        <span>Generate Payroll for Branch</span>
                    </h5>
                    <p class="text-muted small mb-0 mt-1">
                        Generate payroll sheets for employees in a specific branch for the period
                        <strong><?= esc($period->getFormattedPeriodName()) ?></strong>.
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 py-3">
                <div class="mb-3">
                    <label for="branch_id" class="form-label">Select Branch <span class="text-danger">*</span></label>
                    <select class="form-select" id="branch_id" name="branch_id" required>
                        <option value="">-- Select a branch --</option>
                        <?php if (isset($branches) && !empty($branches)): ?>
                            <?php foreach ($branches as $branch): ?>
                                <option value="<?= $branch->id ?>"><?= esc($branch->branch_name) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="form-text">Select the branch for which you want to generate payroll sheets.</div>
                </div>
                <div class="bg-warning bg-opacity-10 rounded-3 p-3 d-flex align-items-start">
                    <i data-lucide="alert-triangle" class="text-warning me-2 mt-1" style="width: 16px; height: 16px; flex-shrink: 0;"></i>
                    <div class="small text-muted">
                        <strong>Note:</strong> This will generate payroll sheets for employees in the selected branch.
                        If payroll already exists for an employee, it will be skipped.
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4 bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i data-lucide="x" class="me-1" style="width: 16px; height: 16px;"></i>
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="check" class="me-1" style="width: 16px; height: 16px;"></i>
                    Generate Payroll
                </button>
            </div>
        </form>
    </div>
</div>