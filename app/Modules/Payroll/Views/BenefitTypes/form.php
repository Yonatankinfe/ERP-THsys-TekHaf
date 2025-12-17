<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/payroll/benefit-types') ?>" class="back">&larr; Back to Benefit Types</a>
    <h2><?= ! is_null($benefitType->id ?? null) ? 'Edit Benefit Type' : 'New Benefit Type' ?></h2> 
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($benefitType->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $benefitType->id ?>">
    <?php endif; ?>
    
    <x-admin-box>
        <div class="px-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Benefit Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?= old('name', $benefitType->name ?? '') ?>" 
                               placeholder="e.g., Transport, House, Telephone, Gym" required>
                        <div class="form-text">Examples: Transport, House, Telephone, Gym, Vehicle, etc.</div>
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
                            <option value="Fixed" <?= old('calculation_method', $benefitType->calculation_method ?? '') === 'Fixed' ? 'selected' : '' ?>>
                                Fixed Amount
                            </option>
                            <option value="Percentage" <?= old('calculation_method', $benefitType->calculation_method ?? '') === 'Percentage' ? 'selected' : '' ?>>
                                Percentage Based
                            </option>
                            <option value="Formula" <?= old('calculation_method', $benefitType->calculation_method ?? '') === 'Formula' ? 'selected' : '' ?>>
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
                        <label for="is_taxable" class="form-label">Is Taxable</label>
                        <select class="form-select" id="is_taxable" name="is_taxable">
                            <option value="1" <?= old('is_taxable', $benefitType->is_taxable ?? 1) == 1 ? 'selected' : '' ?>>
                                Yes (Taxable)
                            </option>
                            <option value="0" <?= old('is_taxable', $benefitType->is_taxable ?? 1) == 0 ? 'selected' : '' ?>>
                                No (Non-Taxable)
                            </option>
                        </select>
                        <div class="form-text">Determines if this benefit is subject to income tax</div>
                        <?php if (has_error('is_taxable')) : ?>
                            <div class="text-danger small"><?= error('is_taxable') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Active" <?= old('status', $benefitType->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
                                Active
                            </option>
                            <option value="Inactive" <?= old('status', $benefitType->status ?? '') === 'Inactive' ? 'selected' : '' ?>>
                                Inactive
                            </option>
                        </select>
                        <?php if (has_error('status')) : ?>
                            <div class="text-danger small"><?= error('status') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <!-- Percentage Fields (shown when Percentage is selected) -->
            <div id="percentage-fields" style="display: none;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="percentage_rate" class="form-label">Percentage Rate (%)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="percentage_rate" name="percentage_rate" 
                                       value="<?= old('percentage_rate', $benefitType->percentage_rate ?? '') ?>" 
                                       placeholder="e.g., 10.50" step="0.01" min="0" max="100">
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="form-text">Enter percentage rate (0-100)</div>
                            <?php if (has_error('percentage_rate')) : ?>
                                <div class="text-danger small"><?= error('percentage_rate') ?></div>
                            <?php endif ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="percentage_base" class="form-label">Percentage Base</label>
                            <select class="form-select" id="percentage_base" name="percentage_base">
                                <option value="">Select Base</option>
                                <option value="basic_salary" <?= old('percentage_base', $benefitType->percentage_base ?? '') === 'basic_salary' ? 'selected' : '' ?>>
                                    Basic Salary
                                </option>
                                <option value="gross_pay" <?= old('percentage_base', $benefitType->percentage_base ?? '') === 'gross_pay' ? 'selected' : '' ?>>
                                    Gross Pay
                                </option>
                                <option value="net_pay" <?= old('percentage_base', $benefitType->percentage_base ?? '') === 'net_pay' ? 'selected' : '' ?>>
                                    Net Pay
                                </option>
                            </select>
                            <div class="form-text">What to apply the percentage to</div>
                            <?php if (has_error('percentage_base')) : ?>
                                <div class="text-danger small"><?= error('percentage_base') ?></div>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fixed Amount Field (shown when Fixed is selected) -->
            <div id="fixed-amount-field" style="display: none;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="default_amount" class="form-label">Default Amount</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="default_amount" name="default_amount" 
                                       value="<?= old('default_amount', $benefitType->default_amount ?? '') ?>" 
                                       placeholder="e.g., 1500.00" step="0.01" min="0">
                                <span class="input-group-text">ETB</span>
                            </div>
                            <div class="form-text">Fixed amount for this benefit type</div>
                            <?php if (has_error('default_amount')) : ?>
                                <div class="text-danger small"><?= error('default_amount') ?></div>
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
                <a href="<?= site_url(ADMIN_AREA . '/payroll/benefit-types') ?>" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">
                    Save Benefit Type
                </button>
            </div>
        </div>
    </x-admin-box>
</form>

<script>
function toggleCalculationFields() {
    const method = document.getElementById('calculation_method').value;
    const percentageFields = document.getElementById('percentage-fields');
    const fixedAmountField = document.getElementById('fixed-amount-field');
    
    // Hide all fields first
    percentageFields.style.display = 'none';
    fixedAmountField.style.display = 'none';
    
    // Show relevant fields based on selection
    if (method === 'Percentage') {
        percentageFields.style.display = 'block';
    } else if (method === 'Fixed') {
        fixedAmountField.style.display = 'block';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleCalculationFields();
});
</script>

<?php $this->endSection() ?>
