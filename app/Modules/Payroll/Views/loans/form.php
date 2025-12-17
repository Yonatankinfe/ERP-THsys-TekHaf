<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/payroll/loans') ?>" class="back">&larr; <?= lang('Loans.backToLoans') ?></a>
    <h2><?= ! is_null($loan->id ?? null) ? lang('Loans.editLoan') : lang('Loans.newLoan') ?></h2>
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($loan->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $loan->id ?>">
        <input type="hidden" name="hash_id" value="<?= $loan->hash_id ?>">
    <?php endif; ?>

    <x-admin-box>
        <div class="px-4 py-3">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="employee_id" class="form-label fw-semibold"><?= lang('Loans.employee') ?> <span class="text-danger">*</span></label>
                        <select class="form-select employee-search" id="employee_id" name="employee_id" required>
                            <option value=""><?= lang('Loans.select') ?> <?= lang('Loans.employee') ?></option>
                            <?php foreach ($employees as $employee): ?>
                                <option value="<?= $employee->id ?>"
                                    <?= old('employee_id', $loan->employee_id ?? '') == $employee->id ? 'selected' : '' ?>
                                    data-employee-id="<?= esc($employee->employee_id ?? '') ?>"
                                    data-department="<?= esc($employee->department ?? '') ?>"
                                    data-position="<?= esc($employee->position ?? '') ?>">
                                    <?= esc($employee->first_name . ' ' . $employee->last_name) ?>
                                    <?= !empty($employee->employee_id) ? ' (' . esc($employee->employee_id) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (has_error('employee_id')) : ?>
                            <div class="text-danger small mt-1"><?= error('employee_id') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-6">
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
                            <input type="number" class="form-control border-end-0" id="interest_rate" name="interest_rate"
                                value="<?= old('interest_rate', $loan->interest_rate ?? '0') ?>"
                                step="0.01" min="0" max="100">
                            <span class="input-group-text bg-light border-start-0">%</span>
                        </div>
                        <div class="form-text text-muted small"><?= lang('Loans.annual') ?> <?= lang('Loans.interestRate') ?> (0-100)</div>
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
                        <div class="form-text text-muted small"><?= lang('Loans.numberOf') ?> <?= lang('Loans.monthly') ?> <?= lang('Loans.payments') ?></div>
                        <?php if (has_error('total_installments')) : ?>
                            <div class="text-danger small mt-1"><?= error('total_installments') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="start_date" class="form-label fw-semibold"><?= lang('Loans.startDate') ?> <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="start_date" name="start_date"
                            value="<?= old('start_date', $loan->start_date ?? date('Y-m-d')) ?>" required>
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
        </div>
    </x-admin-box>

    <!-- Form Actions -->
    <x-admin-box>
        <div class="d-flex justify-content-between align-items-center px-4 py-3">
            <div>
                <a href="<?= site_url(ADMIN_AREA . '/payroll/loans') ?>" class="btn btn-outline-secondary">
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
    document.addEventListener('DOMContentLoaded', function() {
        $('.employee-search').select2({
            placeholder: '<?= lang('Loans.searchEmployee') ?>',
            allowClear: true,
            minimumInputLength: 0,
            width: '100%',
            templateResult: formatEmployee,
            templateSelection: formatEmployeeSelection
        });

        function formatEmployee(employee) {
            if (!employee.id) return employee.text;

            var $option = $(employee.element);
            var employeeId = $option.data('employee-id');
            var department = $option.data('department');
            var position = $option.data('position');

            var details = [];
            if (employeeId) details.push('ID: ' + employeeId);
            if (department) details.push(department);
            if (position) details.push(position);

            var $container = $(
                '<div class="employee-option p-2">' +
                '<div class="text-dark">' + employee.text + '</div>' +
                (details.length > 0 ?
                    '<div class="text-muted small">' + details.join(' ') + '</div>' :
                    ''
                ) +
                '</div>'
            );
            return $container;
        }

        function formatEmployeeSelection(employee) {
            return employee.text;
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
        const interestInput = document.getElementById('interest_rate');
        const installmentsInput = document.getElementById('total_installments');

        if (principalInput) principalInput.addEventListener('input', calculatePayment);
        if (interestInput) interestInput.addEventListener('input', calculatePayment);
        if (installmentsInput) installmentsInput.addEventListener('input', calculatePayment);

        calculatePayment();
    });
</script>

<?php $this->endSection() ?>