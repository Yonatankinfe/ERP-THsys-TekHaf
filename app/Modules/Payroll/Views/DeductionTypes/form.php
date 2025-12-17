<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/payroll/deduction-types') ?>" class="back">&larr; Back to Deduction Types</a>
    <h2><?= ! is_null($deductionType->id ?? null) ? 'Edit Deduction Type' : 'New Deduction Type' ?></h2> 
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($deductionType->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $deductionType->id ?>">
    <?php endif; ?>
    
    <x-admin-box>
        <div class="px-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Deduction Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?= old('name', $deductionType->name ?? '') ?>" 
                               placeholder="e.g., Cost Sharing, Lifr Insurance" required>
                        <div class="form-text">Examples:  Cost Sharing, Life Insurance, etc.</div>
                        <?php if (has_error('name')) : ?>
                            <div class="text-danger small"><?= error('name') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="calculation_method" class="form-label">Calculation Method <span class="text-danger">*</span></label>
                        <select class="form-select" id="calculation_method" name="calculation_method" required onchange="toggleCalculationFields()">
                            <option value="">Select Calculation Method</option>
                            <option value="Fixed" <?= old('calculation_method', $deductionType->calculation_method ?? '') === 'Fixed' ? 'selected' : '' ?>>
                                Fixed Amount
                            </option>
                            <option value="Percentage" <?= old('calculation_method', $deductionType->calculation_method ?? '') === 'Percentage' ? 'selected' : '' ?>>
                                Percentage Based
                            </option>
                            <option value="Formula" <?= old('calculation_method', $deductionType->calculation_method ?? '') === 'Formula' ? 'selected' : '' ?>>
                                Formula Based
                            </option>
                        </select>
                        <?php if (has_error('calculation_method')) : ?>
                            <div class="text-danger small"><?= error('calculation_method') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Active" <?= old('status', $deductionType->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
                                Active
                            </option>
                            <option value="Inactive" <?= old('status', $deductionType->status ?? '') === 'Inactive' ? 'selected' : '' ?>>
                                Inactive
                            </option>
                        </select>
                        <?php if (has_error('status')) : ?>
                            <div class="text-danger small"><?= error('status') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div id="percentage-field" style="display: none;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="rate" class="form-label">Percentage Rate (%)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="rate" name="rate" 
                                       value="<?= old('rate', $deductionType->rate ?? '') ?>" 
                                       placeholder="e.g., 7.00" step="0.01" min="0" max="100">
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="form-text">Enter percentage rate (0-100)</div>
                            <?php if (has_error('rate')) : ?>
                                <div class="text-danger small"><?= error('rate') ?></div>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>

            <div id="fixed-amount-field" style="display: none;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="fixed_amount" class="form-label">Fixed Amount</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="fixed_amount" name="fixed_amount" 
                                       value="<?= old('fixed_amount', $deductionType->fixed_amount ?? '') ?>" 
                                       placeholder="e.g., 500.00" step="0.01" min="0">
                                <span class="input-group-text">ETB</span>
                            </div>
                            <div class="form-text">Fixed amount for this deduction type</div>
                            <?php if (has_error('fixed_amount')) : ?>
                                <div class="text-danger small"><?= error('fixed_amount') ?></div>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>

    <!-- Form Actions -->
    <x-admin-box>
        <div class="d-flex justify-content-between">
            <div>
                <a href="<?= site_url(ADMIN_AREA . '/payroll/deduction-types') ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">
                    Save Deduction Type
                </button>
            </div>
        </div>
    </x-admin-box>
</form>

<script>
function toggleCalculationFields() {
    const method = document.getElementById('calculation_method').value;
    const percentageField = document.getElementById('percentage-field');
    const fixedAmountField = document.getElementById('fixed-amount-field');
    const rateInput = document.getElementById('rate');
    const fixedAmountInput = document.getElementById('fixed_amount');
    
    percentageField.style.display = 'none';
    fixedAmountField.style.display = 'none';
    
    if (method === 'Percentage') {
        percentageField.style.display = 'block';
        fixedAmountInput.value = '';
    } else if (method === 'Fixed') {
        fixedAmountField.style.display = 'block';
        rateInput.value = '';
    } else if (method === 'Formula') {
        rateInput.value = '';
        fixedAmountInput.value = '';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    toggleCalculationFields();
});
</script>

<?php $this->endSection() ?>
