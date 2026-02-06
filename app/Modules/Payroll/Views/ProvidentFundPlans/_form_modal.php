<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?= ! is_null($providentFundPlan->id ?? null)
                        ? lang('ProvidentFundPlans.editProvidentFundPlan')
                        : lang('ProvidentFundPlans.newProvidentFundPlan') ?>
                </h5>
                <button
                    type="button"
                    class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('ProvidentFundPlans.cancel') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <?php if (! is_null($providentFundPlan->id ?? null)) : ?>
                        <input type="hidden" name="id" value="<?= $providentFundPlan->id ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="plan_name" class="form-label">
                                    <?= lang('ProvidentFundPlans.planName') ?> <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="plan_name"
                                    name="plan_name"
                                    value="<?= old('plan_name', $providentFundPlan->plan_name ?? '') ?>"
                                    placeholder="e.g., Standard Provident Fund Plan"
                                    required
                                >
                                <div class="form-text">Descriptive name for the provident fund plan</div>
                                <?php if (has_error('plan_name')) : ?>
                                    <div class="text-danger small"><?= error('plan_name') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    <?= lang('ProvidentFundPlans.planCode') ?>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="generated_plan_code"
                                        readonly
                                        placeholder="Will be generated automatically"
                                        style="background-color: #f8f9fa;"
                                    >
                                    <span class="input-group-text"><i class="fas fa-magic"></i></span>
                                </div>
                                <div class="form-text">Auto-generated as PF + total contribution percentage</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="employee_share_percent" class="form-label">
                                    <?= lang('ProvidentFundPlans.employeeSharePercent') ?> <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="employee_share_percent"
                                        name="employee_share_percent"
                                        value="<?= old('employee_share_percent', $providentFundPlan->employee_share_percent ?? '') ?>"
                                        placeholder="e.g., 7.00"
                                        step="0.01"
                                        min="0"
                                        max="100"
                                        required
                                    >
                                    <span class="input-group-text">%</span>
                                </div>
                                <div class="form-text">Employee contribution percentage (0-100)</div>
                                <?php if (has_error('employee_share_percent')) : ?>
                                    <div class="text-danger small"><?= error('employee_share_percent') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="employer_share_percent" class="form-label">
                                    <?= lang('ProvidentFundPlans.employerSharePercent') ?> <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="employer_share_percent"
                                        name="employer_share_percent"
                                        value="<?= old('employer_share_percent', $providentFundPlan->employer_share_percent ?? '') ?>"
                                        placeholder="e.g., 11.00"
                                        step="0.01"
                                        min="0"
                                        max="100"
                                        required
                                    >
                                    <span class="input-group-text">%</span>
                                </div>
                                <div class="form-text">Employer contribution percentage (0-100)</div>
                                <?php if (has_error('employer_share_percent')) : ?>
                                    <div class="text-danger small"><?= error('employer_share_percent') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">
                                    <?= lang('ProvidentFundPlans.status') ?> <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Active" <?= old('status', $providentFundPlan->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
                                        <?= lang('ProvidentFundPlans.active') ?>
                                    </option>
                                    <option value="Inactive" <?= old('status', $providentFundPlan->status ?? '') === 'Inactive' ? 'selected' : '' ?>>
                                        <?= lang('ProvidentFundPlans.inactive') ?>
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
                        <?= lang('ProvidentFundPlans.cancel') ?>
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('ProvidentFundPlans.saveProvidentFundPlan') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateGeneratedPlanCode() {
    const employeePercent = parseFloat(document.getElementById('employee_share_percent').value) || 0;
    const employerPercent = parseFloat(document.getElementById('employer_share_percent').value) || 0;
    const totalPercent = employeePercent + employerPercent;

    const codeInput = document.getElementById('generated_plan_code');
    if (codeInput) {
        codeInput.value = 'PF' + Math.round(totalPercent);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const employeeInput = document.getElementById('employee_share_percent');
    const employerInput = document.getElementById('employer_share_percent');

    if (employeeInput) employeeInput.addEventListener('input', updateGeneratedPlanCode);
    if (employerInput) employerInput.addEventListener('input', updateGeneratedPlanCode);

    updateGeneratedPlanCode();
});
</script>
