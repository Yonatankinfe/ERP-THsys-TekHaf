<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/payroll/pension-rules') ?>" class="back">&larr; Back to Pension Rules</a>
    <h2><?= ! is_null($pensionRule->id ?? null) ? 'Edit Pension Rule' : 'New Pension Rule' ?></h2> 
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($pensionRule->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $pensionRule->id ?>">
    <?php endif; ?>
    
    <x-admin-box>
        <div class="px-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="rule_name" class="form-label">Rule Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="rule_name" name="rule_name" 
                               value="<?= old('rule_name', $pensionRule->rule_name ?? '') ?>" 
                               placeholder="e.g., Standard Pension Rule" required>
                        <div class="form-text">Descriptive name for the pension rule</div>
                        <?php if (has_error('rule_name')) : ?>
                            <div class="text-danger small"><?= error('rule_name') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Generated Rule Code</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="generated_rule_code" readonly 
                                   placeholder="Will be generated automatically" style="background-color: #f8f9fa;">
                            <span class="input-group-text"><i class="fas fa-magic"></i></span>
                        </div>
                        <div class="form-text">Auto-generated as PR + total contribution percentage</div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="employee_contribution_rate" class="form-label">Employee Contribution Rate <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="employee_contribution_rate" name="employee_contribution_rate" 
                                   value="<?= old('employee_contribution_rate', $pensionRule->employee_contribution_rate ?? '') ?>" 
                                   placeholder="e.g., 7.00" step="0.01" min="0" max="100" required>
                            <span class="input-group-text">%</span>
                        </div>
                        <div class="form-text">Employee contribution percentage (0-100)</div>
                        <?php if (has_error('employee_contribution_rate')) : ?>
                            <div class="text-danger small"><?= error('employee_contribution_rate') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="employer_contribution_rate" class="form-label">Employer Contribution Rate <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="employer_contribution_rate" name="employer_contribution_rate" 
                                   value="<?= old('employer_contribution_rate', $pensionRule->employer_contribution_rate ?? '') ?>" 
                                   placeholder="e.g., 11.00" step="0.01" min="0" max="100" required>
                            <span class="input-group-text">%</span>
                        </div>
                        <div class="form-text">Employer contribution percentage (0-100)</div>
                        <?php if (has_error('employer_contribution_rate')) : ?>
                            <div class="text-danger small"><?= error('employer_contribution_rate') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Active" <?= old('status', $pensionRule->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
                                Active
                            </option>
                            <option value="Inactive" <?= old('status', $pensionRule->status ?? '') === 'Inactive' ? 'selected' : '' ?>>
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
                <a href="<?= site_url(ADMIN_AREA . '/payroll/pension-rules') ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">
                    Save Pension Rule
                </button>
            </div>
        </div>
    </x-admin-box>
</form>

<script>
function updateGeneratedRuleCode() {
    const employeeRate = parseFloat(document.getElementById('employee_contribution_rate').value) || 0;
    const employerRate = parseFloat(document.getElementById('employer_contribution_rate').value) || 0;
    const totalRate = employeeRate + employerRate;
    
    document.getElementById('generated_rule_code').value = 'PR' + Math.round(totalRate);
}

document.addEventListener('DOMContentLoaded', function() {
    const employeeInput = document.getElementById('employee_contribution_rate');
    const employerInput = document.getElementById('employer_contribution_rate');
    
    employeeInput.addEventListener('input', updateGeneratedRuleCode);
    employerInput.addEventListener('input', updateGeneratedRuleCode);
    
    updateGeneratedRuleCode();
});
</script>

<?php $this->endSection() ?>