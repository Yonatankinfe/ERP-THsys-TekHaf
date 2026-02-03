<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?= ! is_null($deductionType->id ?? null)
                        ? lang('DeductionTypes.editDeductionType')
                        : lang('DeductionTypes.newDeductionType') ?>
                </h5>
                <button
                    type="button"
                    class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('DeductionTypes.cancel') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <?php if (! is_null($deductionType->id ?? null)) : ?>
                        <input type="hidden" name="id" value="<?= $deductionType->id ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <?= lang('DeductionTypes.name') ?> <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="name"
                                    name="name"
                                    value="<?= old('name', $deductionType->name ?? '') ?>"
                                    placeholder="e.g., Cost Sharing, Life Insurance"
                                    required
                                >
                                <div class="form-text">
                                    <?= lang('DeductionTypes.description') ?? 'Examples: Cost Sharing, Life Insurance, etc.' ?>
                                </div>
                                <?php if (has_error('name')) : ?>
                                    <div class="text-danger small"><?= error('name') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="calculation_method" class="form-label">
                                    <?= lang('DeductionTypes.calculationMethod') ?> <span class="text-danger">*</span>
                                </label>
                                <select
                                    class="form-select"
                                    id="calculation_method"
                                    name="calculation_method"
                                    required
                                    onchange="toggleDeductionCalculationFields()"
                                >
                                    <option value="">Select Calculation Method</option>
                                    <option value="Fixed" <?= old('calculation_method', $deductionType->calculation_method ?? '') === 'Fixed' ? 'selected' : '' ?>>
                                        <?= lang('DeductionTypes.fixed') ?>
                                    </option>
                                    <option value="Percentage" <?= old('calculation_method', $deductionType->calculation_method ?? '') === 'Percentage' ? 'selected' : '' ?>>
                                        <?= lang('DeductionTypes.percentage') ?>
                                    </option>
                                    <option value="Formula" <?= old('calculation_method', $deductionType->calculation_method ?? '') === 'Formula' ? 'selected' : '' ?>>
                                        Formula
                                    </option>
                                </select>
                                <?php if (has_error('calculation_method')) : ?>
                                    <div class="text-danger small"><?= error('calculation_method') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">
                                    <?= lang('DeductionTypes.status') ?> <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Active" <?= old('status', $deductionType->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
                                        <?= lang('DeductionTypes.active') ?>
                                    </option>
                                    <option value="Inactive" <?= old('status', $deductionType->status ?? '') === 'Inactive' ? 'selected' : '' ?>>
                                        <?= lang('DeductionTypes.inactive') ?>
                                    </option>
                                </select>
                                <?php if (has_error('status')) : ?>
                                    <div class="text-danger small"><?= error('status') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div id="deduction-percentage-field" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="rate" class="form-label">
                                        <?= lang('DeductionTypes.rate') ?> (%)
                                    </label>
                                    <div class="input-group">
                                        <input
                                            type="number"
                                            class="form-control"
                                            id="rate"
                                            name="rate"
                                            value="<?= old('rate', $deductionType->rate ?? '') ?>"
                                            placeholder="e.g., 7.00"
                                            step="0.01"
                                            min="0"
                                            max="100"
                                        >
                                        <span class="input-group-text">%</span>
                                    </div>
                                    <div class="form-text">Enter percentage rate (0-100)</div>
                                    <?php if (has_error('rate')) : ?>
                                        <div class="text-danger small"><?= error('rate') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="deduction-fixed-amount-field" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fixed_amount" class="form-label">
                                        <?= lang('DeductionTypes.fixedAmount') ?>
                                    </label>
                                    <div class="input-group">
                                        <input
                                            type="number"
                                            class="form-control"
                                            id="fixed_amount"
                                            name="fixed_amount"
                                            value="<?= old('fixed_amount', $deductionType->fixed_amount ?? '') ?>"
                                            placeholder="e.g., 500.00"
                                            step="0.01"
                                            min="0"
                                        >
                                        <span class="input-group-text">ETB</span>
                                    </div>
                                    <div class="form-text">Fixed amount for this deduction type</div>
                                    <?php if (has_error('fixed_amount')) : ?>
                                        <div class="text-danger small"><?= error('fixed_amount') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button
                        type="button"
                        class="btn btn-light rounded-pill"
                        data-bs-dismiss="modal"
                        onclick="closeModal()"
                    >
                        <?= lang('DeductionTypes.cancel') ?>
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('DeductionTypes.saveDeductionType') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleDeductionCalculationFields() {
    const method = document.getElementById('calculation_method').value;
    const percentageField = document.getElementById('deduction-percentage-field');
    const fixedAmountField = document.getElementById('deduction-fixed-amount-field');
    const rateInput = document.getElementById('rate');
    const fixedAmountInput = document.getElementById('fixed_amount');

    percentageField.style.display = 'none';
    fixedAmountField.style.display = 'none';

    if (method === 'Percentage') {
        percentageField.style.display = 'block';
        fixedAmountInput && (fixedAmountInput.value = '');
    } else if (method === 'Fixed') {
        fixedAmountField.style.display = 'block';
        rateInput && (rateInput.value = '');
    } else if (method === 'Formula') {
        if (rateInput) rateInput.value = '';
        if (fixedAmountInput) fixedAmountInput.value = '';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    toggleDeductionCalculationFields();
});
</script>
