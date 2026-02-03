<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= $adminLink ?>" class="back">&larr; <?= lang('Loans.backToLoanPolicies') ?></a>
    <h2>
        <?= ! is_null($policy->id ?? null)
            ? lang('Loans.editLoanPolicy')
            : lang('Loans.newLoanPolicy') ?>
    </h2>
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($policy->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= esc($policy->id) ?>">
    <?php endif; ?>

    <x-admin-box>
        <div class="px-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="loan_type" class="form-label">
                            <?= lang('Loans.loanType') ?> <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="loan_type" name="loan_type"
                               value="<?= old('loan_type', $policy->loan_type ?? '') ?>" required>
                        <?php if (has_error('loan_type')) : ?>
                            <div class="text-danger small"><?= error('loan_type') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <?= lang('Loans.description') ?>
                        </label>
                        <input type="text" class="form-control" id="description" name="description"
                               value="<?= old('description', $policy->description ?? '') ?>">
                        <?php if (has_error('description')) : ?>
                            <div class="text-danger small"><?= error('description') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="interest_rate" class="form-label">
                            <?= lang('Loans.interestRate') ?> (%) <span class="text-danger">*</span>
                        </label>
                        <input type="number" min="0" max="100" step="0.01" class="form-control" id="interest_rate" name="interest_rate"
                               value="<?= old('interest_rate', $policy->interest_rate ?? '0.00') ?>" required>
                        <div class="form-text text-muted small">
                            <?= lang('Loans.interestRateHelp') ?>
                        </div>
                        <?php if (has_error('interest_rate')) : ?>
                            <div class="text-danger small"><?= error('interest_rate') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="min_service_months" class="form-label">
                            <?= lang('Loans.minServiceMonthsLabel') ?>
                        </label>
                        <input type="number" min="0" class="form-control" id="min_service_months" name="min_service_months"
                               value="<?= old('min_service_months', $policy->min_service_months ?? 0) ?>">
                        <?php if (has_error('min_service_months')) : ?>
                            <div class="text-danger small"><?= error('min_service_months') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="max_repayment_months" class="form-label">
                            <?= lang('Loans.maxRepaymentMonthsLabel') ?> <span class="text-danger">*</span>
                        </label>
                        <input type="number" min="1" class="form-control" id="max_repayment_months" name="max_repayment_months"
                               value="<?= old('max_repayment_months', $policy->max_repayment_months ?? '') ?>" required>
                        <div class="form-text text-muted small">
                            <?= lang('Loans.maxRepaymentMonthsHelp') ?>
                        </div>
                        <?php if (has_error('max_repayment_months')) : ?>
                            <div class="text-danger small"><?= error('max_repayment_months') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="max_active_loans" class="form-label">
                            <?= lang('Loans.maxActiveLoansLabel') ?>
                        </label>
                        <input type="number" min="0" class="form-control" id="max_active_loans" name="max_active_loans"
                               value="<?= old('max_active_loans', $policy->max_active_loans ?? '') ?>">
                        <?php if (has_error('max_active_loans')) : ?>
                            <div class="text-danger small"><?= error('max_active_loans') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="max_principal_salary_multiplier" class="form-label">
                            <?= lang('Loans.maxPrincipalSalaryMultiplierLabel') ?>
                        </label>
                        <input type="number" min="0" step="0.01" class="form-control" id="max_principal_salary_multiplier" name="max_principal_salary_multiplier"
                               value="<?= old('max_principal_salary_multiplier', $policy->max_principal_salary_multiplier ?? '') ?>">
                        <?php if (has_error('max_principal_salary_multiplier')) : ?>
                            <div class="text-danger small"><?= error('max_principal_salary_multiplier') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="min_principal_amount" class="form-label">
                            <?= lang('Loans.minPrincipalAmountLabel') ?>
                        </label>
                        <input type="number" min="0" step="0.01" class="form-control" id="min_principal_amount" name="min_principal_amount"
                               value="<?= old('min_principal_amount', $policy->min_principal_amount ?? '') ?>">
                        <?php if (has_error('min_principal_amount')) : ?>
                            <div class="text-danger small"><?= error('min_principal_amount') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="max_principal_amount" class="form-label">
                            <?= lang('Loans.maxPrincipalAmountLabel') ?>
                        </label>
                        <input type="number" min="0" step="0.01" class="form-control" id="max_principal_amount" name="max_principal_amount"
                               value="<?= old('max_principal_amount', $policy->max_principal_amount ?? '') ?>">
                        <?php if (has_error('max_principal_amount')) : ?>
                            <div class="text-danger small"><?= error('max_principal_amount') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="max_monthly_deduction_percent_of_salary" class="form-label">
                            <?= lang('Loans.maxMonthlyDeductionPercentLabel') ?>
                        </label>
                        <input type="number" min="0" max="100" step="0.01" class="form-control" id="max_monthly_deduction_percent_of_salary" name="max_monthly_deduction_percent_of_salary"
                               value="<?= old('max_monthly_deduction_percent_of_salary', $policy->max_monthly_deduction_percent_of_salary ?? '') ?>">
                        <?php if (has_error('max_monthly_deduction_percent_of_salary')) : ?>
                            <div class="text-danger small"><?= error('max_monthly_deduction_percent_of_salary') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3 form-check mt-4">
                        <input type="checkbox" class="form-check-input" id="allow_renewal" name="allow_renewal" value="1"
                               <?= old('allow_renewal', $policy->allow_renewal ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="allow_renewal">
                            <?= lang('Loans.allowRenewalLabel') ?>
                        </label>
                        <?php if (has_error('allow_renewal')) : ?>
                            <div class="text-danger small"><?= error('allow_renewal') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="min_paid_percent_for_renewal" class="form-label">
                            <?= lang('Loans.minPaidPercentForRenewalLabel') ?>
                        </label>
                        <input type="number" min="0" max="100" step="0.01" class="form-control" id="min_paid_percent_for_renewal" name="min_paid_percent_for_renewal"
                               value="<?= old('min_paid_percent_for_renewal', $policy->min_paid_percent_for_renewal ?? '') ?>">
                        <?php if (has_error('min_paid_percent_for_renewal')) : ?>
                            <div class="text-danger small"><?= error('min_paid_percent_for_renewal') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3 form-check mt-4">
                        <input type="checkbox" class="form-check-input" id="requires_guarantor" name="requires_guarantor" value="1"
                               <?= old('requires_guarantor', $policy->requires_guarantor ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="requires_guarantor">
                            <?= lang('Loans.requiresGuarantorLabel') ?>
                        </label>
                        <?php if (has_error('requires_guarantor')) : ?>
                            <div class="text-danger small"><?= error('requires_guarantor') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="min_guarantors" class="form-label">
                            <?= lang('Loans.minGuarantorsLabel') ?>
                        </label>
                        <input type="number" min="0" class="form-control" id="min_guarantors" name="min_guarantors"
                               value="<?= old('min_guarantors', $policy->min_guarantors ?? 0) ?>">
                        <?php if (has_error('min_guarantors')) : ?>
                            <div class="text-danger small"><?= error('min_guarantors') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="max_guarantors" class="form-label">
                            <?= lang('Loans.maxGuarantorsLabel') ?>
                        </label>
                        <input type="number" min="0" class="form-control" id="max_guarantors" name="max_guarantors"
                               value="<?= old('max_guarantors', $policy->max_guarantors ?? '') ?>">
                        <?php if (has_error('max_guarantors')) : ?>
                            <div class="text-danger small"><?= error('max_guarantors') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>

    <x-admin-box>
        <div class="p-3">
            <h5 class="mb-3">
                <i class="fas fa-tasks me-2"></i><?= lang('Loans.approvalChainConfiguration') ?>
            </h5>
            <p class="text-muted small mb-4">
                <?= lang('Loans.approvalChainDescription') ?>
            </p>

            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title mb-3"><?= lang('Loans.requiredApprovals') ?></h6>

                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="requires_supervisor_approval" name="requires_supervisor_approval" value="1"
                                       <?= old('requires_supervisor_approval', $policy->requires_supervisor_approval ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="requires_supervisor_approval">
                                    <strong><?= lang('Loans.supervisorApprovalLabel') ?></strong>
                                    <small class="d-block text-muted"><?= lang('Loans.supervisorApprovalHelp') ?></small>
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="requires_dept_head_approval" name="requires_dept_head_approval" value="1"
                                       <?= old('requires_dept_head_approval', $policy->requires_dept_head_approval ?? 0) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="requires_dept_head_approval">
                                    <strong><?= lang('Loans.deptHeadApprovalLabel') ?></strong>
                                    <small class="d-block text-muted"><?= lang('Loans.deptHeadApprovalHelp') ?></small>
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="requires_hr_approval" name="requires_hr_approval" value="1"
                                       <?= old('requires_hr_approval', $policy->requires_hr_approval ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="requires_hr_approval">
                                    <strong><?= lang('Loans.hrApprovalLabel') ?></strong>
                                    <small class="d-block text-muted"><?= lang('Loans.hrApprovalHelp') ?></small>
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="requires_finance_approval" name="requires_finance_approval" value="1"
                                       <?= old('requires_finance_approval', $policy->requires_finance_approval ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="requires_finance_approval">
                                    <strong><?= lang('Loans.financeApprovalLabel') ?></strong>
                                    <small class="d-block text-muted"><?= lang('Loans.financeApprovalHelp') ?></small>
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="requires_management_approval" name="requires_management_approval" value="1"
                                       <?= old('requires_management_approval', $policy->requires_management_approval ?? 0) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="requires_management_approval">
                                    <strong><?= lang('Loans.managementApprovalLabel') ?></strong>
                                    <small class="d-block text-muted"><?= lang('Loans.managementApprovalHelp') ?></small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title mb-3"><?= lang('Loans.amountThresholds') ?></h6>
                            <p class="text-muted small"><?= lang('Loans.amountThresholdsDescription') ?></p>

                            <div class="mb-3">
                                <label for="amount_threshold_for_dept_head" class="form-label">
                                    <?= lang('Loans.deptHeadThresholdLabel') ?>
                                    <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" title="<?= lang('Loans.deptHeadThresholdTooltip') ?>"></i>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" min="0" step="0.01" class="form-control" id="amount_threshold_for_dept_head" name="amount_threshold_for_dept_head"
                                           value="<?= old('amount_threshold_for_dept_head', $policy->amount_threshold_for_dept_head ?? '') ?>"
                                           placeholder="<?= lang('Loans.amountThresholdPlaceholderExample') ?>">
                                </div>
                                <small class="text-muted"><?= lang('Loans.amountThresholdLeaveEmptyHint') ?></small>
                                <?php if (has_error('amount_threshold_for_dept_head')) : ?>
                                    <div class="text-danger small"><?= error('amount_threshold_for_dept_head') ?></div>
                                <?php endif ?>
                            </div>

                            <div class="mb-3">
                                <label for="amount_threshold_for_management" class="form-label">
                                    <?= lang('Loans.managementThresholdLabel') ?>
                                    <i class="fas fa-info-circle text-muted" data-bs-toggle="tooltip" title="<?= lang('Loans.managementThresholdTooltip') ?>"></i>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" min="0" step="0.01" class="form-control" id="amount_threshold_for_management" name="amount_threshold_for_management"
                                           value="<?= old('amount_threshold_for_management', $policy->amount_threshold_for_management ?? '') ?>"
                                           placeholder="<?= lang('Loans.amountThresholdPlaceholderExample') ?>">
                                </div>
                                <small class="text-muted"><?= lang('Loans.amountThresholdLeaveEmptyHint') ?></small>
                                <?php if (has_error('amount_threshold_for_management')) : ?>
                                    <div class="text-danger small"><?= error('amount_threshold_for_management') ?></div>
                                <?php endif ?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>

    <x-admin-box>
        <div class="d-flex justify-content-between">
            <div>
                <a href="<?= $adminLink ?>" class="btn btn-secondary"><?= lang('Loans.cancel') ?></a>
            </div>
            <div>
                <button type="submit" class="btn btn-primary"><?= lang('Loans.savePolicy') ?></button>
            </div>
        </div>
    </x-admin-box>
</form>

<?php $this->endSection() ?>
