<div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-header bg-primary bg-opacity-10 border-0">
            <h5 class="modal-title" id="generateBranchModalLabel">
                <i data-lucide="plus-circle" class="me-2" style="width: 20px; height: 20px;"></i>
                Generate Payroll for Branch
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="generateBranchForm" 
              action="<?= $adminLink ?>generate-payroll/<?= $period->hash_id ?>" 
              method="GET"
              onsubmit="showGenerateBranchLoader()">
            <div class="modal-body">
                <div class="alert alert-info border-0 d-flex align-items-start mb-4">
                    <i data-lucide="info" class="me-2 mt-1" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
                    <div>
                        <strong>Generate Payroll for Additional Branch</strong><br>
                        <small>Generate payroll sheets for employees in a specific branch for the period: <strong><?= esc($period->getFormattedPeriodName()) ?></strong></small>
                    </div>
                </div>
                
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
                
                <div class="alert alert-warning border-0 d-flex align-items-start mb-0">
                    <i data-lucide="alert-triangle" class="me-2 mt-1" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
                    <div>
                        <small><strong>Note:</strong> This will generate payroll sheets for employees in the selected branch. If payroll already exists for an employee, it will be skipped.</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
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