<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?= ! is_null($pensionRule->id ?? null)
                        ? lang('PensionRules.editPensionRule')
                        : lang('PensionRules.newPensionRule') ?>
                </h5>
                <button
                    type="button"
                    class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('PensionRules.cancel') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <?php if (! is_null($pensionRule->id ?? null)) : ?>
                        <input type="hidden" name="id" value="<?= $pensionRule->id ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="rule_name" class="form-label">
                                    <?= lang('PensionRules.ruleName') ?> <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="rule_name"
                                    name="rule_name"
                                    value="<?= old('rule_name', $pensionRule->rule_name ?? '') ?>"
                                    placeholder="e.g., Standard Pension Rule"
                                    required
                                >
                                <div class="form-text">Descriptive name for the pension rule</div>
                                <?php if (has_error('rule_name')) : ?>
                                    <div class="text-danger small"><?= error('rule_name') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <?= lang('PensionRules.ruleCode') ?>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="generated_rule_code"
                                        readonly
                                        placeholder="Will be generated automatically"
                                        style="background-color: #f8f9fa;"
                                    >
                                    <span class="input-group-text"><i class="fas fa-magic"></i></span>
                                </div>
                                <div class="form-text">Auto-generated as PR + total contribution percentage</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="employee_contribution_rate" class="form-label">
                                    <?= lang('PensionRules.employeeContributionRate') ?> <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="employee_contribution_rate"
                                        name="employee_contribution_rate"
                                        value="<?= old('employee_contribution_rate', $pensionRule->employee_contribution_rate ?? '') ?>"
                                        placeholder="e.g., 7.00"
                                        step="0.01"
                                        min="0"
                                        max="100"
                                        required
                                    >
                                    <span class="input-group-text">%</span>
                                </div>
                                <div class="form-text">Employee contribution percentage (0-100)</div>
                                <?php if (has_error('employee_contribution_rate')) : ?>
                                    <div class="text-danger small"><?= error('employee_contribution_rate') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="employer_contribution_rate" class="form-label">
                                    <?= lang('PensionRules.employerContributionRate') ?> <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="employer_contribution_rate"
                                        name="employer_contribution_rate"
                                        value="<?= old('employer_contribution_rate', $pensionRule->employer_contribution_rate ?? '') ?>"
                                        placeholder="e.g., 11.00"
                                        step="0.01"
                                        min="0"
                                        max="100"
                                        required
                                    >
                                    <span class="input-group-text">%</span>
                                </div>
                                <div class="form-text">Employer contribution percentage (0-100)</div>
                                <?php if (has_error('employer_contribution_rate')) : ?>
                                    <div class="text-danger small"><?= error('employer_contribution_rate') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">
                                    <?= lang('PensionRules.status') ?> <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Active" <?= old('status', $pensionRule->status ?? 'Active') === 'Active' ? 'selected' : '' ?>
                                    >
                                        <?= lang('PensionRules.active') ?>
                                    </option>
                                    <option value="Inactive" <?= old('status', $pensionRule->status ?? '') === 'Inactive' ? 'selected' : '' ?>
                                    >
                                        <?= lang('PensionRules.inactive') ?>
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
                        <?= lang('PensionRules.cancel') ?>
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('PensionRules.savePensionRule') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateGeneratedRuleCode() {
    const employeeRate = parseFloat(document.getElementById('employee_contribution_rate').value) || 0;
    const employerRate = parseFloat(document.getElementById('employer_contribution_rate').value) || 0;
    const totalRate = employeeRate + employerRate;

    const codeInput = document.getElementById('generated_rule_code');
    if (codeInput) {
        codeInput.value = 'PR' + Math.round(totalRate);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const employeeInput = document.getElementById('employee_contribution_rate');
    const employerInput = document.getElementById('employer_contribution_rate');

    if (employeeInput) employeeInput.addEventListener('input', updateGeneratedRuleCode);
    if (employerInput) employerInput.addEventListener('input', updateGeneratedRuleCode);

    updateGeneratedRuleCode();
});
</script>
