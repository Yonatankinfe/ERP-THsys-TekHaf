<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/payroll/income-tax-rules') ?>" class="back">&larr; <?= lang('IncomeTaxRules.backToIncomeTaxRules') ?></a>
    <h2><?= ! is_null($incomeTaxRule->id ?? null) ? lang('IncomeTaxRules.editIncomeTaxRule') : lang('IncomeTaxRules.newIncomeTaxRule') ?></h2> 
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($incomeTaxRule->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $incomeTaxRule->id ?>">
        <input type="hidden" name="hash_id" value="<?= $incomeTaxRule->hash_id ?>">
    <?php endif; ?>
    
    <x-admin-box>
        <div class="px-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="min_amount" class="form-label"><?= lang('IncomeTaxRules.minAmount') ?> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="min_amount" name="min_amount" 
                                   value="<?= old('min_amount', $incomeTaxRule->min_amount ?? '') ?>" 
                                   placeholder="<?= lang('IncomeTaxRules.enterMinAmount') ?>" step="0.01" min="0" required>
                            <span class="input-group-text"><?= lang('IncomeTaxRules.currency') ?></span>
                        </div>
                        <?php if (has_error('min_amount')) : ?>
                            <div class="text-danger small"><?= error('min_amount') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="max_amount" class="form-label"><?= lang('IncomeTaxRules.maxAmount') ?></label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="max_amount" name="max_amount" 
                                   value="<?= old('max_amount', $incomeTaxRule->max_amount ?? '') ?>" 
                                   placeholder="<?= lang('IncomeTaxRules.enterMaxAmount') ?>" step="0.01" min="0">
                            <span class="input-group-text"><?= lang('IncomeTaxRules.currency') ?></span>
                        </div>
                        <small class="form-text text-muted"><?= lang('IncomeTaxRules.enterMaxAmount') ?></small>
                        <?php if (has_error('max_amount')) : ?>
                            <div class="text-danger small"><?= error('max_amount') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tax_rate" class="form-label"><?= lang('IncomeTaxRules.taxRate') ?> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="tax_rate" name="tax_rate" 
                                   value="<?= old('tax_rate', $incomeTaxRule->tax_rate ?? '') ?>" 
                                   placeholder="<?= lang('IncomeTaxRules.enterTaxRate') ?>" step="0.01" min="0" max="100" required>
                            <span class="input-group-text"><?= lang('IncomeTaxRules.percentage') ?></span>
                        </div>
                        <?php if (has_error('tax_rate')) : ?>
                            <div class="text-danger small"><?= error('tax_rate') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="fixed_deduction" class="form-label"><?= lang('IncomeTaxRules.fixedDeduction') ?> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="fixed_deduction" name="fixed_deduction" 
                                   value="<?= old('fixed_deduction', $incomeTaxRule->fixed_deduction ?? '') ?>" 
                                   placeholder="<?= lang('IncomeTaxRules.enterFixedDeduction') ?>" step="0.01" min="0" required>
                            <span class="input-group-text"><?= lang('IncomeTaxRules.currency') ?></span>
                        </div>
                        <?php if (has_error('fixed_deduction')) : ?>
                            <div class="text-danger small"><?= error('fixed_deduction') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="effective_date" class="form-label"><?= lang('IncomeTaxRules.effectiveDate') ?> <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="effective_date" name="effective_date" 
                               value="<?= old('effective_date', isset($incomeTaxRule->effective_date) ? $incomeTaxRule->effective_date->format('Y-m-d') : '') ?>" required>
                        <?php if (has_error('effective_date')) : ?>
                            <div class="text-danger small"><?= error('effective_date') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label"><?= lang('IncomeTaxRules.status') ?> <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Active" <?= old('status', $incomeTaxRule->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
                                <?= lang('IncomeTaxRules.active') ?>
                            </option>
                            <option value="Inactive" <?= old('status', $incomeTaxRule->status ?? '') === 'Inactive' ? 'selected' : '' ?>>
                                <?= lang('IncomeTaxRules.inactive') ?>
                            </option>
                            <option value="Draft" <?= old('status', $incomeTaxRule->status ?? '') === 'Draft' ? 'selected' : '' ?>>
                                <?= lang('IncomeTaxRules.draft') ?>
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
                <a href="<?= site_url(ADMIN_AREA . '/payroll/income-tax-rules') ?>" class="btn btn-secondary">
                    <?= lang('IncomeTaxRules.cancel') ?>
                </a>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">
                    <?= lang('IncomeTaxRules.saveIncomeTaxRule') ?>
                </button>
            </div>
        </div>
    </x-admin-box>
</form>

<script>
// Update preview when form fields change
document.addEventListener('DOMContentLoaded', function() {
    const fields = ['min_amount', 'max_amount', 'tax_rate', 'fixed_deduction', 'status'];
    fields.forEach(field => {
        document.getElementById(field).addEventListener('input', updatePreview);
        document.getElementById(field).addEventListener('change', updatePreview);
    });
    
    updatePreview(); // Initial preview
});

function updatePreview() {
    const minAmount = parseFloat(document.getElementById('min_amount').value) || 0;
    const maxAmount = parseFloat(document.getElementById('max_amount').value) || null;
    const taxRate = parseFloat(document.getElementById('tax_rate').value) || 0;
    const fixedDeduction = parseFloat(document.getElementById('fixed_deduction').value) || 0;
    const status = document.getElementById('status').value || 'Active';
    
    // Update range
    let range = minAmount.toLocaleString('en-US', {minimumFractionDigits: 2}) + ' ETB';
    if (maxAmount) {
        range += ' - ' + maxAmount.toLocaleString('en-US', {minimumFractionDigits: 2}) + ' ETB';
    } else {
        range += '+';
    }
    document.getElementById('preview_range').textContent = range;
    
    // Update rate
    document.getElementById('preview_rate').textContent = taxRate.toFixed(2) + '%';
    
    // Update deduction
    document.getElementById('preview_deduction').textContent = fixedDeduction.toLocaleString('en-US', {minimumFractionDigits: 2}) + ' ETB';
    
    // Update status
    const statusBadge = document.getElementById('preview_status');
    statusBadge.textContent = status;
    statusBadge.className = 'badge ' + getStatusBadgeClass(status);
}

function getStatusBadgeClass(status) {
    switch(status) {
        case 'Active': return 'bg-success';
        case 'Inactive': return 'bg-secondary';
        case 'Draft': return 'bg-warning';
        default: return 'bg-secondary';
    }
}

function previewTax() {
    const testIncome = parseFloat(document.getElementById('test_income').value);
    const minAmount = parseFloat(document.getElementById('min_amount').value) || 0;
    const maxAmount = parseFloat(document.getElementById('max_amount').value) || null;
    const taxRate = parseFloat(document.getElementById('tax_rate').value) || 0;
    const fixedDeduction = parseFloat(document.getElementById('fixed_deduction').value) || 0;
    
    if (!testIncome || testIncome <= 0) {
        document.getElementById('preview_result').innerHTML = '<small class="text-muted">Enter an income amount to preview tax calculation</small>';
        return;
    }
    
    let tax = 0;
    let applicable = false;
    
    // Check if income falls within this bracket
    if (testIncome >= minAmount && (maxAmount === null || testIncome <= maxAmount)) {
        applicable = true;
        const taxableAmount = testIncome - minAmount;
        tax = Math.max(0, (taxableAmount * taxRate / 100) - fixedDeduction);
    }
    
    const resultHtml = applicable 
        ? `<div class="alert alert-success alert-sm p-2">
             <small><strong>Tax:</strong> ${tax.toLocaleString('en-US', {minimumFractionDigits: 2})} ETB<br>
             <strong>Net:</strong> ${(testIncome - tax).toLocaleString('en-US', {minimumFractionDigits: 2})} ETB</small>
           </div>`
        : `<div class="alert alert-warning alert-sm p-2">
             <small>Income does not fall within this bracket</small>
           </div>`;
    
    document.getElementById('preview_result').innerHTML = resultHtml;
}
</script>

<?php $this->endSection() ?>
