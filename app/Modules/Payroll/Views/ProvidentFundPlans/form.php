<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/payroll/provident-fund-plans') ?>" class="back">&larr; Back to Provident Fund Plans</a>
    <h2><?= ! is_null($providentFundPlan->id ?? null) ? 'Edit Provident Fund Plan' : 'New Provident Fund Plan' ?></h2> 
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($providentFundPlan->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $providentFundPlan->id ?>">
    <?php endif; ?>
    
    <x-admin-box>
        <div class="px-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="plan_name" class="form-label">Plan Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="plan_name" name="plan_name" 
                               value="<?= old('plan_name', $providentFundPlan->plan_name ?? '') ?>" 
                               placeholder="e.g., Standard Provident Fund Plan" required>
                        <div class="form-text">Descriptive name for the provident fund plan</div>
                        <?php if (has_error('plan_name')) : ?>
                            <div class="text-danger small"><?= error('plan_name') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Generated Plan Code</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="generated_plan_code" readonly 
                                   placeholder="Will be generated automatically" style="background-color: #f8f9fa;">
                            <span class="input-group-text"><i class="fas fa-magic"></i></span>
                        </div>
                        <div class="form-text">Auto-generated as PF + total contribution percentage</div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="employee_share_percent" class="form-label">Employee Share Percentage <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="employee_share_percent" name="employee_share_percent" 
                                   value="<?= old('employee_share_percent', $providentFundPlan->employee_share_percent ?? '') ?>" 
                                   placeholder="e.g., 7.00" step="0.01" min="0" max="100" required>
                            <span class="input-group-text">%</span>
                        </div>
                        <div class="form-text">Employee contribution percentage (0-100)</div>
                        <?php if (has_error('employee_share_percent')) : ?>
                            <div class="text-danger small"><?= error('employee_share_percent') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="employer_share_percent" class="form-label">Employer Share Percentage <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="employer_share_percent" name="employer_share_percent" 
                                   value="<?= old('employer_share_percent', $providentFundPlan->employer_share_percent ?? '') ?>" 
                                   placeholder="e.g., 11.00" step="0.01" min="0" max="100" required>
                            <span class="input-group-text">%</span>
                        </div>
                        <div class="form-text">Employer contribution percentage (0-100)</div>
                        <?php if (has_error('employer_share_percent')) : ?>
                            <div class="text-danger small"><?= error('employer_share_percent') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Active" <?= old('status', $providentFundPlan->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
                                Active
                            </option>
                            <option value="Inactive" <?= old('status', $providentFundPlan->status ?? '') === 'Inactive' ? 'selected' : '' ?>>
                                Inactive
                            </option>
                        </select>
                        <?php if (has_error('status')) : ?>
                            <div class="text-danger small"><?= error('status') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>

    <!-- Form Actions -->
    <x-admin-box>
        <div class="d-flex justify-content-between">
            <div>
                <a href="<?= site_url(ADMIN_AREA . '/payroll/provident-fund-plans') ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">
                    Save Provident Fund Plan
                </button>
            </div>
        </div>
    </x-admin-box>
</form>

<script>
function updateGeneratedPlanCode() {
    const employeePercent = parseFloat(document.getElementById('employee_share_percent').value) || 0;
    const employerPercent = parseFloat(document.getElementById('employer_share_percent').value) || 0;
    const totalPercent = employeePercent + employerPercent;
    
    document.getElementById('generated_plan_code').value = 'PF' + Math.round(totalPercent);
}

document.addEventListener('DOMContentLoaded', function() {
    const employeeInput = document.getElementById('employee_share_percent');
    const employerInput = document.getElementById('employer_share_percent');
    
    employeeInput.addEventListener('input', updateGeneratedPlanCode);
    employerInput.addEventListener('input', updateGeneratedPlanCode);
    
    updateGeneratedPlanCode();
});
</script>

<?php $this->endSection() ?>
