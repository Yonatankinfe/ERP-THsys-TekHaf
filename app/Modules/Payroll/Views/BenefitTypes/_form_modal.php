<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog  modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?= ! is_null($benefitType->id ?? null) ? lang('BenefitTypes.editBenefitType') : lang('BenefitTypes.newBenefitType') ?>
                </h5>
                <button
                    type="button"
                    class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('Company.close') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off" onsubmit="var b=this.querySelector('#submit-btn'); if(b){b.disabled=true;b.innerHTML='<span class=&quot;spinner-border spinner-border-sm me-2&quot;></span><?= esc(lang('BenefitTypes.loading')) ?>';} var f=this; setTimeout(function(){f.submit();},50); return false;">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <?php if (! is_null($benefitType->id ?? null)) : ?>
                        <input type="hidden" name="id" value="<?= $benefitType->id ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="name" class="form-label"><?= lang('BenefitTypes.name') ?> <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="name"
                                    name="name"
                                    value="<?= old('name', $benefitType->name ?? '') ?>"
                                    placeholder="e.g., Transport, House, Telephone, Gym"
                                    required
                                >
                                <div class="form-text">Examples: Transport, House, Telephone, Gym, Vehicle, etc.</div>
                                <?php if (has_error('name')) : ?>
                                    <div class="text-danger small"><?= error('name') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label d-block"><?= lang('BenefitTypes.benefits') ?> <span class="text-danger">*</span></label>
                                <div class="row row-cols-1 row-cols-md-2 g-2">
                                    <?php foreach (($benefits ?? []) as $benefit) : ?>
                                        <div class="col">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="benefit_ids[]" value="<?= esc($benefit->id) ?>" id="benefit_<?= esc($benefit->id) ?>" <?= in_array($benefit->id, $selectedBenefits ?? []) ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="benefit_<?= esc($benefit->id) ?>">
                                                    <?= esc($benefit->name ?? '') ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if (has_error('benefit_ids')) : ?>
                                    <div class="text-danger small"><?= error('benefit_ids') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="calculation_method" class="form-label"><?= lang('BenefitTypes.calculationMethod') ?> <span class="text-danger">*</span></label>
                                <?php $selectedCalculationMethod = (string) old('calculation_method', ! is_null($benefitType->id ?? null) ? ($benefitType->calculation_method ?? '') : ''); ?>
                                <select
                                    class="form-select"
                                    id="calculation_method"
                                    name="calculation_method"
                                    required
                                    onchange="toggleCalculationFields()"
                                >
                                    <option value="" <?= $selectedCalculationMethod === '' ? 'selected' : '' ?>><?= lang('BenefitTypes.selectCalculationMethod') ?></option>
                                    <option value="Fixed" <?= $selectedCalculationMethod === 'Fixed' ? 'selected' : '' ?>>
                                        <?= lang('BenefitTypes.fixedAmount') ?>
                                    </option>
                                    <option value="Percentage" <?= $selectedCalculationMethod === 'Percentage' ? 'selected' : '' ?>>
                                        <?= lang('BenefitTypes.percentageBased') ?>
                                    </option>
                                    <option value="Formula" <?= $selectedCalculationMethod === 'Formula' ? 'selected' : '' ?>>
                                        <?= lang('BenefitTypes.formulaBased') ?>
                                    </option>
                                </select>
                                <?php if (has_error('calculation_method')) : ?>
                                    <div class="text-danger small"><?= error('calculation_method') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="is_taxable" class="form-label"><?= lang('BenefitTypes.isTaxable') ?></label>
                                <select class="form-select" id="is_taxable" name="is_taxable">
                                    <option value="1" <?= old('is_taxable', $benefitType->is_taxable ?? 1) == 1 ? 'selected' : '' ?>>
                                        <?= lang('BenefitTypes.yesTaxable') ?>
                                    </option>
                                    <option value="0" <?= old('is_taxable', $benefitType->is_taxable ?? 1) == 0 ? 'selected' : '' ?>>
                                        <?= lang('BenefitTypes.noNonTaxable') ?>
                                    </option>
                                </select>
                                <div class="form-text"><?= lang('BenefitTypes.taxableHelp') ?></div>
                                <?php if (has_error('is_taxable')) : ?>
                                    <div class="text-danger small"><?= error('is_taxable') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div id="percentage-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="percentage_rate" class="form-label"><?= lang('BenefitTypes.percentageRate') ?> (%)</label>
                                    <div class="input-group">
                                        <input
                                            type="number"
                                            class="form-control"
                                            id="percentage_rate"
                                            name="percentage_rate"
                                            value="<?= old('percentage_rate', $benefitType->percentage_rate ?? '') ?>"
                                            placeholder="e.g., 10.50"
                                            step="0.01"
                                            min="0"
                                            max="100"
                                        >
                                        <span class="input-group-text">%</span>
                                    </div>
                                    <div class="form-text"><?= lang('BenefitTypes.percentageRateHelp') ?></div>
                                    <?php if (has_error('percentage_rate')) : ?>
                                        <div class="text-danger small"><?= error('percentage_rate') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="percentage_base" class="form-label"><?= lang('BenefitTypes.percentageBase') ?></label>
                                    <select class="form-select" id="percentage_base" name="percentage_base">
                                        <option value=""><?= lang('BenefitTypes.selectBase') ?></option>
                                        <option value="basic_salary" <?= old('percentage_base', $benefitType->percentage_base ?? '') === 'basic_salary' ? 'selected' : '' ?>>
                                            <?= lang('BenefitTypes.basicSalary') ?>
                                        </option>
                                        <option value="gross_pay" <?= old('percentage_base', $benefitType->percentage_base ?? '') === 'gross_pay' ? 'selected' : '' ?>>
                                            <?= lang('BenefitTypes.grossPay') ?>
                                        </option>
                                        <option value="net_pay" <?= old('percentage_base', $benefitType->percentage_base ?? '') === 'net_pay' ? 'selected' : '' ?>>
                                            <?= lang('BenefitTypes.netPay') ?>
                                        </option>
                                    </select>
                                    <div class="form-text"><?= lang('BenefitTypes.percentageBaseHelp') ?></div>
                                    <?php if (has_error('percentage_base')) : ?>
                                        <div class="text-danger small"><?= error('percentage_base') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="fixed-amount-field" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="default_amount" class="form-label"><?= lang('BenefitTypes.defaultAmount') ?></label>
                                    <div class="input-group">
                                        <input
                                            type="number"
                                            class="form-control"
                                            id="default_amount"
                                            name="default_amount"
                                            value="<?= old('default_amount', $benefitType->default_amount ?? '') ?>"
                                            placeholder="e.g., 1500.00"
                                            step="0.01"
                                            min="0"
                                        >
                                        <span class="input-group-text">ETB</span>
                                    </div>
                                    <div class="form-text"><?= lang('BenefitTypes.defaultAmountHelp') ?></div>
                                    <?php if (has_error('default_amount')) : ?>
                                        <div class="text-danger small"><?= error('default_amount') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label"><?= lang('BenefitTypes.status') ?> <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Active" <?= old('status', $benefitType->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
                                        <?= lang('BenefitTypes.active') ?>
                                    </option>
                                    <option value="Inactive" <?= old('status', $benefitType->status ?? '') === 'Inactive' ? 'selected' : '' ?>>
                                        <?= lang('BenefitTypes.inactive') ?>
                                    </option>
                                </select>
                                <?php if (has_error('status')) : ?>
                                    <div class="text-danger small"><?= error('status') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                             <button id="submit-btn" type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('BenefitTypes.saveBenefitType') ?>
                    </button>
                    <button
                        type="button"
                        class="btn btn-light rounded-pill"
                        data-bs-dismiss="modal"
                        onclick="closeModal()"
                    >
                        <?= lang('BenefitTypes.cancel') ?>
                    </button>
           
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleCalculationFields() {
    const methodEl = document.getElementById('calculation_method');
    const percentageFields = document.getElementById('percentage-fields');
    const fixedAmountField = document.getElementById('fixed-amount-field');

    if (!methodEl || !percentageFields || !fixedAmountField) {
        return;
    }

    const method = methodEl.value;

    percentageFields.style.display = 'none';
    fixedAmountField.style.display = 'none';

    if (method === 'Percentage') {
        percentageFields.style.display = 'block';
    } else if (method === 'Fixed') {
        fixedAmountField.style.display = 'block';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    toggleCalculationFields();
});

document.addEventListener('htmx:load', function() {
    toggleCalculationFields();
});

toggleCalculationFields();
</script>
