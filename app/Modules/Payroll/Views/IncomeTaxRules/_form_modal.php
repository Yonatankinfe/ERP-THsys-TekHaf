<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?= ! is_null($incomeTaxRule->id ?? null)
                        ? lang('IncomeTaxRules.editIncomeTaxRule')
                        : lang('IncomeTaxRules.newIncomeTaxRule') ?>
                </h5>
                <button
                    type="button"
                    class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('IncomeTaxRules.cancel') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <?php if (! is_null($incomeTaxRule->id ?? null)) : ?>
                        <input type="hidden" name="id" value="<?= $incomeTaxRule->id ?>">
                        <input type="hidden" name="hash_id" value="<?= $incomeTaxRule->hash_id ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="min_amount" class="form-label">
                                    <?= lang('IncomeTaxRules.minAmount') ?> <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="min_amount"
                                        name="min_amount"
                                        value="<?= old('min_amount', $incomeTaxRule->min_amount ?? '') ?>"
                                        placeholder="<?= lang('IncomeTaxRules.enterMinAmount') ?>"
                                        step="0.01"
                                        min="0"
                                        required
                                    >
                                    <span class="input-group-text"><?= lang('IncomeTaxRules.currency') ?></span>
                                </div>
                                <?php if (has_error('min_amount')) : ?>
                                    <div class="text-danger small"><?= error('min_amount') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="max_amount" class="form-label">
                                    <?= lang('IncomeTaxRules.maxAmount') ?>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="max_amount"
                                        name="max_amount"
                                        value="<?= old('max_amount', $incomeTaxRule->max_amount ?? '') ?>"
                                        placeholder="<?= lang('IncomeTaxRules.enterMaxAmount') ?>"
                                        step="0.01"
                                        min="0"
                                    >
                                    <span class="input-group-text"><?= lang('IncomeTaxRules.currency') ?></span>
                                </div>
                                <small class="form-text text-muted">
                                    <?= lang('IncomeTaxRules.enterMaxAmount') ?>
                                </small>
                                <?php if (has_error('max_amount')) : ?>
                                    <div class="text-danger small"><?= error('max_amount') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tax_rate" class="form-label">
                                    <?= lang('IncomeTaxRules.taxRate') ?> <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="tax_rate"
                                        name="tax_rate"
                                        value="<?= old('tax_rate', $incomeTaxRule->tax_rate ?? '') ?>"
                                        placeholder="<?= lang('IncomeTaxRules.enterTaxRate') ?>"
                                        step="0.01"
                                        min="0"
                                        max="100"
                                        required
                                    >
                                    <span class="input-group-text"><?= lang('IncomeTaxRules.percentage') ?></span>
                                </div>
                                <?php if (has_error('tax_rate')) : ?>
                                    <div class="text-danger small"><?= error('tax_rate') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fixed_deduction" class="form-label">
                                    <?= lang('IncomeTaxRules.fixedDeduction') ?> <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="fixed_deduction"
                                        name="fixed_deduction"
                                        value="<?= old('fixed_deduction', $incomeTaxRule->fixed_deduction ?? '') ?>"
                                        placeholder="<?= lang('IncomeTaxRules.enterFixedDeduction') ?>"
                                        step="0.01"
                                        min="0"
                                        required
                                    >
                                    <span class="input-group-text"><?= lang('IncomeTaxRules.currency') ?></span>
                                </div>
                                <?php if (has_error('fixed_deduction')) : ?>
                                    <div class="text-danger small"><?= error('fixed_deduction') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="effective_date" class="form-label">
                                    <?= lang('IncomeTaxRules.effectiveDate') ?> <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="date"
                                    class="form-control"
                                    id="effective_date"
                                    name="effective_date"
                                    value="<?= old('effective_date', isset($incomeTaxRule->effective_date) ? $incomeTaxRule->effective_date->format('Y-m-d') : '') ?>"
                                    required
                                >
                                <?php if (has_error('effective_date')) : ?>
                                    <div class="text-danger small"><?= error('effective_date') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">
                                    <?= lang('IncomeTaxRules.status') ?> <span class="text-danger">*</span>
                                </label>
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
                                <?php endif; ?>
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
                        <?= lang('IncomeTaxRules.cancel') ?>
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('IncomeTaxRules.saveIncomeTaxRule') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
