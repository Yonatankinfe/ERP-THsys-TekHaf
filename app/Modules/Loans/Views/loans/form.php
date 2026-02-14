<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= $adminLink ?>" class="back">&larr; <?= lang('Loans.backToLoans') ?></a>
    <h2><?= ! is_null($loan->id ?? null) ? lang('Loans.editLoan') : lang('Loans.newLoan') ?></h2>
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?php if (! is_null($loan->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $loan->id ?>">
        <input type="hidden" name="hash_id" value="<?= $loan->hash_id ?>">
    <?php endif; ?>
    
    <input type="hidden" name="employee_id" value="<?= $loan->employee_id ?>">

    <x-admin-box>
        <div class="px-4 py-3">
          

            <div class="row">

                <div class="col-md-12">
                    <div class="mb-4">
                        <label for="loan_type" class="form-label fw-semibold"><?= lang('Loans.loanType') ?> <span class="text-danger">*</span></label>
                        <select class="form-select" id="loan_type" name="loan_type" required>
                            <option value=""><?= lang('Loans.select') ?> <?= lang('Loans.loanType') ?></option>
                            <?php foreach ($loanTypes as $key => $type): ?>
                                <option value="<?= $key ?>" <?= old('loan_type', $loan->loan_type ?? '') === $key ? 'selected' : '' ?>>
                                    <?= esc($type) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (has_error('loan_type')) : ?>
                            <div class="text-danger small mt-1"><?= error('loan_type') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div id="policy-highlights" class="alert alert-light border mb-4" style="display: none;">
                <h6 class="mb-3"><i class="fas fa-info-circle me-2"></i><?= lang('Loans.policyHighlights') ?? 'Loan Policy Highlights' ?></h6>
                <div class="row" id="policy-details">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="principal_amount" class="form-label fw-semibold"><?= lang('Loans.principalAmount') ?> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">$</span>
                            <input type="number" class="form-control border-start-0" id="principal_amount" name="principal_amount"
                                value="<?= old('principal_amount', $loan->principal_amount ?? '') ?>"
                                step="0.01" min="0" required>
                        </div>
                        <?php if (has_error('principal_amount')) : ?>
                            <div class="text-danger small mt-1"><?= error('principal_amount') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="interest_rate" class="form-label fw-semibold"><?= lang('Loans.interestRate') ?></label>
                        <div class="input-group">
                            <input type="number" class="form-control border-end-0 bg-light" id="interest_rate" name="interest_rate"
                                value="<?= old('interest_rate', $loan->interest_rate ?? '0') ?>"
                                step="0.01" min="0" max="100" readonly>
                            <span class="input-group-text bg-light border-start-0">%</span>
                        </div>
                        <div class="form-text text-muted small"><?= lang('Loans.setByPolicy') ?></div>
                        <?php if (has_error('interest_rate')) : ?>
                            <div class="text-danger small mt-1"><?= error('interest_rate') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="total_installments" class="form-label fw-semibold"><?= lang('Loans.totalInstallments') ?> <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="total_installments" name="total_installments"
                            value="<?= old('total_installments', $loan->total_installments ?? '') ?>"
                            min="1" required>
                        <div class="form-text text-muted small"><?= lang('Loans.setByPolicy') ?></div>
                        <?php if (has_error('total_installments')) : ?>
                            <div class="text-danger small mt-1"><?= error('total_installments') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="start_date" class="form-label fw-semibold"><?= lang('Loans.startDate') ?> <span class="text-danger">*</span></label>
                        <input type="text" class="form-control flatpickr-input" id="start_date" name="start_date"
                            value="<?= old('start_date', $loan->start_date ?? date('Y-m-d')) ?>" required readonly="readonly">
                        <?php if (has_error('start_date')) : ?>
                            <div class="text-danger small mt-1"><?= error('start_date') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="monthly_payment" class="form-label fw-semibold"><?= lang('Loans.monthlyPayment') ?> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">$</span>
                            <input type="number" class="form-control border-start-0 bg-light" id="monthly_payment" name="monthly_payment"
                                value="<?= old('monthly_payment', $loan->monthly_payment ?? '') ?>"
                                step="0.01" min="0" required readonly>
                        </div>
                        <div class="form-text text-muted small"><?= lang('Loans.autoCalculated') ?></div>
                        <?php if (has_error('monthly_payment')) : ?>
                            <div class="text-danger small mt-1"><?= error('monthly_payment') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <?php if (isset($loanStatuses)): ?>
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold"><?= lang('Loans.status') ?> <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <?php foreach ($loanStatuses as $key => $status): ?>
                                    <option value="<?= $key ?>" <?= old('status', $loan->status ?? 'Active') === $key ? 'selected' : '' ?>>
                                        <?= esc($status) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (has_error('status')) : ?>
                                <div class="text-danger small mt-1"><?= error('status') ?></div>
                            <?php endif ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php $guarantors = $guarantors ?? []; ?>

            <div class="row">
                <div class="col-12">
                    <div class="card mb-4" id="guarantor-card">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <i class="fas fa-user-shield me-2"></i><?= lang('Loans.guarantorInformation') ?>
                                <small class="text-muted d-block" id="guarantor-requirements-text"></small>
                            </h6>

                            <div id="guarantors-container">
                                <?php if (!empty($guarantors)): ?>
                                    <?php foreach ($guarantors as $g): ?>
                                        <div class="guarantor-item mb-3 p-3 border rounded">
                                            <div class="row">
                                                <div class="col-md-6 mb-2">
                                                    <label class="form-label"><?= lang('Loans.guarantorFullName') ?></label>
                                                    <input type="text" class="form-control" name="guarantor_name[]" value="<?= esc($g['guarantor_name']) ?>">
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label class="form-label"><?= lang('Loans.guarantorRelationship') ?></label>
                                                    <input type="text" class="form-control" name="guarantor_relationship[]" value="<?= esc($g['relationship']) ?>">
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label class="form-label"><?= lang('Loans.guarantorPhoneNumber') ?></label>
                                                    <input type="tel" class="form-control" name="guarantor_phone[]" value="<?= esc($g['phone_number']) ?>">
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label class="form-label"><?= lang('Loans.guarantorEmail') ?></label>
                                                    <input type="email" class="form-control" name="guarantor_email[]" value="<?= esc($g['email']) ?>">
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <label class="form-label"><?= lang('Loans.guarantorAddress') ?></label>
                                                    <textarea class="form-control" name="guarantor_address[]" rows="2"><?= esc($g['address']) ?></textarea>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label class="form-label"><?= lang('Loans.guarantorIdNumber') ?></label>
                                                    <input type="text" class="form-control" name="guarantor_id_number[]" value="<?= esc($g['id_number']) ?>">
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label class="form-label"><?= lang('Loans.guarantorEmployer') ?></label>
                                                    <input type="text" class="form-control" name="guarantor_employer[]" value="<?= esc($g['employer']) ?>">
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="guarantor-item mb-3 p-3 border rounded">
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label"><?= lang('Loans.guarantorFullName') ?></label>
                                                <input type="text" class="form-control" name="guarantor_name[]">
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label"><?= lang('Loans.guarantorRelationship') ?></label>
                                                <input type="text" class="form-control" name="guarantor_relationship[]" placeholder="<?= lang('Loans.guarantorRelationshipPlaceholder') ?>">
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label"><?= lang('Loans.guarantorPhoneNumber') ?></label>
                                                <input type="tel" class="form-control" name="guarantor_phone[]">
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label"><?= lang('Loans.guarantorEmail') ?></label>
                                                <input type="email" class="form-control" name="guarantor_email[]">
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label class="form-label"><?= lang('Loans.guarantorAddress') ?></label>
                                                <textarea class="form-control" name="guarantor_address[]" rows="2"></textarea>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label"><?= lang('Loans.guarantorIdNumber') ?></label>
                                                <input type="text" class="form-control" name="guarantor_id_number[]">
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label"><?= lang('Loans.guarantorEmployer') ?></label>
                                                <input type="text" class="form-control" name="guarantor_employer[]">
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <button type="button" class="btn btn-sm btn-outline-primary" id="add-guarantor">
                                <i class="fas fa-plus me-1"></i><?= lang('Loans.addAnotherGuarantor') ?>
                            </button>
                            <small class="form-text text-muted d-block mt-2">
                                <?= lang('Loans.guarantorRequirementsNote') ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="mb-4">
                        <label for="supporting_documents" class="form-label fw-semibold">
                            <i class="fas fa-paperclip me-2"></i><?= lang('Loans.supportingDocuments') ?>
                        </label>
                        <input type="file" class="form-control" id="supporting_documents" name="supporting_documents[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <small class="form-text text-muted">
                            <?= lang('Loans.supportingDocumentsHelp') ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>

    <!-- Form Actions -->
    <x-admin-box>
        <div class="d-flex justify-content-between align-items-center px-4 py-3">
            <div>
                <a href="<?= $adminLink ?>" class="btn btn-outline-secondary">
                    <?= lang('Loans.cancel') ?>
                </a>
            </div>
            <div>
                <button type="submit" class="btn btn-primary px-4">
                    <?= lang('Loans.saveLoan') ?>
                </button>
            </div>
        </div>
    </x-admin-box>
</form>

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        height: 42px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px;
    }

    .employee-option {
        border-bottom: 1px solid var(--bs-border-color);
    }

    .employee-option:last-child {
        border-bottom: none;
    }

    .employee-details span:not(:last-child)::after {
        content: "•";
        margin: 0 6px;
        color: var(--bs-secondary-color);
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
    const loanPolicies = <?= json_encode($loanPolicies ?? []) ?>;
    const currentEmployee = <?= json_encode($currentEmployee ?? []) ?>;

    document.addEventListener('DOMContentLoaded', function() {
        const loanTypeSelect = document.getElementById('loan_type');
        const totalInstallmentsInput = document.getElementById('total_installments');
        const startDateInput = document.getElementById('start_date');

        function initLoanDatePickers() {
            if (typeof flatpickr === 'undefined') {
                return;
            }

            if (startDateInput && !startDateInput._flatpickr) {
                flatpickr(startDateInput, {
                    enableTime: false,
                    dateFormat: 'Y-m-d',
                    disableMobile: true,
                });
            }
        }

        initLoanDatePickers();
        window.setTimeout(initLoanDatePickers, 0);

        if (totalInstallmentsInput) {
            totalInstallmentsInput.addEventListener('input', function () {
                this.dataset.userEdited = '1';
                calculatePayment();
            });
        }

        if (loanTypeSelect) {
            loanTypeSelect.addEventListener('change', function() {
                showPolicyHighlights(this.value);
                applyPolicyTerms(this.value);
            });
            
            if (loanTypeSelect.value) {
                showPolicyHighlights(loanTypeSelect.value);
                applyPolicyTerms(loanTypeSelect.value);
            }
        }

        function applyPolicyTerms(loanType) {
            if (!loanType || !loanPolicies[loanType]) {
                toggleGuarantorSection(null);
                return;
            }
            
            const policy = loanPolicies[loanType];
            
            const interestRate = parseFloat(policy.interest_rate || 0);
            document.getElementById('interest_rate').value = interestRate.toFixed(2);
            
            const installments = parseInt(policy.max_repayment_months || 12);
            const totalInstallments = document.getElementById('total_installments');
            if (totalInstallments) {
                const isEmpty = String(totalInstallments.value || '').trim() === '';
                const userEdited = totalInstallments.dataset.userEdited === '1';
                if (isEmpty || !userEdited) {
                    totalInstallments.value = installments;
                    totalInstallments.dataset.userEdited = '0';
                }
            }

            toggleGuarantorSection(policy);
            
            calculatePayment();
        }

        function toggleGuarantorSection(policy) {
            const guarantorCard = document.getElementById('guarantor-card');
            const guarantorReqText = document.getElementById('guarantor-requirements-text');
            if (!guarantorCard) {
                return;
            }

            const requires = policy && String(policy.requires_guarantor) === '1';
            guarantorCard.style.display = requires ? 'block' : 'none';

            if (guarantorReqText) {
                if (!requires) {
                    guarantorReqText.textContent = '';
                } else {
                    const minG = policy && policy.min_guarantors ? parseInt(policy.min_guarantors) : 0;
                    const maxG = policy && policy.max_guarantors ? parseInt(policy.max_guarantors) : 0;
                    if (minG || maxG) {
                        guarantorReqText.textContent = 'Required: ' + (minG || 0) + ' - ' + (maxG || 'Unlimited');
                    } else {
                        guarantorReqText.textContent = 'Required';
                    }
                }
            }
        }

        function showPolicyHighlights(loanType) {
            const highlightsDiv = document.getElementById('policy-highlights');
            const detailsDiv = document.getElementById('policy-details');
            
            if (!loanType || !loanPolicies[loanType]) {
                highlightsDiv.style.display = 'none';
                return;
            }
            
            const policy = loanPolicies[loanType];
            let html = '';
            
            if (policy.description) {
                html += '<div class="col-12 mb-3"><p class="mb-0"><strong><?= lang("Loans.description") ?? "Description" ?>:</strong> ' + policy.description + '</p></div>';
            }
            
            if (policy.interest_rate !== undefined && policy.interest_rate !== null) {
                html += '<div class="col-md-6 mb-2"><i class="fas fa-percentage text-success me-2"></i><strong><?= lang("Loans.interestRate") ?? "Interest Rate" ?>:</strong> ' + parseFloat(policy.interest_rate).toFixed(2) + '% per annum</div>';
            }
            
            if (policy.min_service_months) {
                html += '<div class="col-md-6 mb-2"><i class="fas fa-calendar-check text-primary me-2"></i><strong><?= lang("Loans.minServiceMonths") ?? "Min Service" ?>:</strong> ' + policy.min_service_months + ' months</div>';
            }
            
            if (policy.min_principal_amount || policy.max_principal_amount) {
                let range = '';
                if (policy.min_principal_amount && policy.max_principal_amount) {
                    range = '$' + parseFloat(policy.min_principal_amount).toLocaleString() + ' - $' + parseFloat(policy.max_principal_amount).toLocaleString();
                } else if (policy.min_principal_amount) {
                    range = 'Min: $' + parseFloat(policy.min_principal_amount).toLocaleString();
                } else {
                    range = 'Max: $' + parseFloat(policy.max_principal_amount).toLocaleString();
                }
                html += '<div class="col-md-6 mb-2"><i class="fas fa-dollar-sign text-success me-2"></i><strong><?= lang("Loans.principalRange") ?? "Loan Amount" ?>:</strong> ' + range + '</div>';
            }
            
            if (policy.max_principal_salary_multiplier) {
                html += '<div class="col-md-6 mb-2"><i class="fas fa-calculator text-info me-2"></i><strong><?= lang("Loans.maxSalaryMultiplier") ?? "Max Salary Multiple" ?>:</strong> ' + policy.max_principal_salary_multiplier + 'x of basic salary</div>';
            }
            
            if (policy.max_repayment_months) {
                html += '<div class="col-md-6 mb-2"><i class="fas fa-clock text-warning me-2"></i><strong><?= lang("Loans.maxRepaymentPeriod") ?? "Max Repayment" ?>:</strong> ' + policy.max_repayment_months + ' months</div>';
            }
            
            // Max monthly deduction
            if (policy.max_monthly_deduction_percent_of_salary) {
                html += '<div class="col-md-6 mb-2"><i class="fas fa-percent text-danger me-2"></i><strong><?= lang("Loans.maxMonthlyDeduction") ?? "Max Monthly Deduction" ?>:</strong> ' + policy.max_monthly_deduction_percent_of_salary + '% of salary</div>';
            }
            
            // Max active loans
            if (policy.max_active_loans) {
                html += '<div class="col-md-6 mb-2"><i class="fas fa-list text-secondary me-2"></i><strong><?= lang("Loans.maxActiveLoans") ?? "Max Active Loans" ?>:</strong> ' + policy.max_active_loans + '</div>';
            }
            
            // Guarantor requirements
            if (policy.requires_guarantor == 1) {
                let guarantorText = '<?= lang("Loans.guarantorRequired") ?? "Guarantor Required" ?>';
                if (policy.min_guarantors || policy.max_guarantors) {
                    guarantorText += ' (' + (policy.min_guarantors || 0) + '-' + (policy.max_guarantors || 'unlimited') + ')';
                }
                html += '<div class="col-md-6 mb-2"><i class="fas fa-user-shield text-primary me-2"></i><strong>' + guarantorText + '</strong></div>';
            }
            
            detailsDiv.innerHTML = html;
            highlightsDiv.style.display = 'block';
        }

        function calculatePayment() {
            const principal = parseFloat(document.getElementById('principal_amount').value) || 0;
            const interestRate = parseFloat(document.getElementById('interest_rate').value) || 0;
            const installments = parseInt(document.getElementById('total_installments').value) || 0;

            if (principal <= 0 || installments <= 0) {
                document.getElementById('monthly_payment').value = '';
                return;
            }

            const monthlyInterestRate = (interestRate / 100) / 12;

            if (monthlyInterestRate > 0) {
                const monthlyPayment = principal * (monthlyInterestRate * Math.pow(1 + monthlyInterestRate, installments)) /
                    (Math.pow(1 + monthlyInterestRate, installments) - 1);
                document.getElementById('monthly_payment').value = monthlyPayment.toFixed(2);
            } else {
                const monthlyPayment = principal / installments;
                document.getElementById('monthly_payment').value = monthlyPayment.toFixed(2);
            }
        }

        const principalInput = document.getElementById('principal_amount');
        const interestRateInput = document.getElementById('interest_rate');

        if (principalInput) principalInput.addEventListener('input', calculatePayment);
        if (interestRateInput) interestRateInput.addEventListener('input', calculatePayment);

        // Initial calculation if editing existing loan
        calculatePayment();

        // Guarantor dynamic rows
        const guarantorsContainer = document.getElementById('guarantors-container');
        const addGuarantorBtn    = document.getElementById('add-guarantor');
        const guarantorCard      = document.getElementById('guarantor-card');
        const guarantorReqText   = document.getElementById('guarantor-requirements-text');

        let guarantorCount = guarantorsContainer
            ? guarantorsContainer.querySelectorAll('.guarantor-item').length
            : 0;

        if (addGuarantorBtn && guarantorsContainer) {
            addGuarantorBtn.addEventListener('click', function (e) {
                e.preventDefault();

                const newGuarantor = document.createElement('div');
                newGuarantor.className = 'guarantor-item mb-3 p-3 border rounded';
                newGuarantor.innerHTML = `
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label"><?= lang('Loans.guarantorFullName') ?></label>
                            <input type="text" class="form-control" name="guarantor_name[]">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label"><?= lang('Loans.guarantorRelationship') ?></label>
                            <input type="text" class="form-control" name="guarantor_relationship[]" placeholder="<?= lang('Loans.guarantorRelationshipPlaceholder') ?>">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label"><?= lang('Loans.guarantorPhoneNumber') ?></label>
                            <input type="tel" class="form-control" name="guarantor_phone[]">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label"><?= lang('Loans.guarantorEmail') ?></label>
                            <input type="email" class="form-control" name="guarantor_email[]">
                        </div>
                        <div class="col-12 mb-2">
                            <label class="form-label"><?= lang('Loans.guarantorAddress') ?></label>
                            <textarea class="form-control" name="guarantor_address[]" rows="2"></textarea>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label"><?= lang('Loans.guarantorIdNumber') ?></label>
                            <input type="text" class="form-control" name="guarantor_id_number[]">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label"><?= lang('Loans.guarantorEmployer') ?></label>
                            <input type="text" class="form-control" name="guarantor_employer[]">
                        </div>
                    </div>
                `;

                guarantorsContainer.appendChild(newGuarantor);
                guarantorCount++;
            });
        }

        // Optionally show/hide guarantor card based on current policy
        function updateGuarantorVisibility(loanType) {
            if (!guarantorCard || !loanType || !loanPolicies[loanType]) {
                return;
            }

            const policy = loanPolicies[loanType];

            if (policy.requires_guarantor == 1) {
                guarantorCard.style.display = '';

                const minG = policy.min_guarantors || 1;
                const maxG = policy.max_guarantors;
                let text   = 'This loan type requires at least ' + minG + ' guarantor' + (minG > 1 ? 's' : '') + '.';
                if (maxG) {
                    text += ' Maximum allowed: ' + maxG + '.';
                }
                if (guarantorReqText) {
                    guarantorReqText.textContent = text;
                }
            } else {
                guarantorCard.style.display = 'none';
                if (guarantorReqText) {
                    guarantorReqText.textContent = '';
                }
            }
        }

        if (loanTypeSelect) {
            updateGuarantorVisibility(loanTypeSelect.value);
        }
    });
</script>

<?php $this->endSection() ?>
