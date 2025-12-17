<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/payroll/medical-excess') ?>" class="back">&larr; Back to Medical Excess</a>
    <h2><?= ! is_null($medicalExcess->id ?? null) ? 'Edit Medical Excess' : 'New Medical Excess' ?></h2>
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($medicalExcess->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $medicalExcess->id ?>">
        <input type="hidden" name="hash_id" value="<?= $medicalExcess->hash_id ?>">
    <?php endif; ?>

    <x-admin-box>
        <div class="px-4 py-3">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="employee_id" class="form-label fw-semibold">Employee <span class="text-danger">*</span></label>
                        <select class="form-select employee-search" id="employee_id" name="employee_id" required>
                            <option value="">Select Employee</option>
                            <?php foreach ($employees as $employee): ?>
                                <option value="<?= $employee->id ?>"
                                    <?= old('employee_id', $medicalExcess->employee_id ?? '') == $employee->id ? 'selected' : '' ?>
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
                        <label for="opening_balance" class="form-label fw-semibold">Opening Balance <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">$</span>
                            <input type="number" class="form-control border-start-0" id="opening_balance" name="opening_balance"
                                value="<?= old('opening_balance', $medicalExcess->opening_balance ?? '') ?>"
                                step="0.01" min="0" required>
                        </div>
                        <div class="form-text text-muted small">Initial medical excess balance allocated to employee</div>
                        <?php if (has_error('opening_balance')) : ?>
                            <div class="text-danger small mt-1"><?= error('opening_balance') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="current_balance" class="form-label fw-semibold">Current Balance <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">$</span>
                            <input type="number" class="form-control border-start-0" id="current_balance" name="current_balance"
                                value="<?= old('current_balance', $medicalExcess->current_balance ?? '') ?>"
                                step="0.01" min="0" required>
                        </div>
                        <div class="form-text text-muted small">Current available balance after deductions</div>
                        <?php if (has_error('current_balance')) : ?>
                            <div class="text-danger small mt-1"><?= error('current_balance') ?></div>
                        <?php endif ?>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-4">
                        <label for="last_deduction_date" class="form-label fw-semibold">Last Deduction Date</label>
                        <input type="date" class="form-control" id="last_deduction_date" name="last_deduction_date"
                            value="<?= old('last_deduction_date', $medicalExcess->last_deduction_date ?? '') ?>">
                        <div class="form-text text-muted small">Date of most recent medical expense deduction</div>
                        <?php if (has_error('last_deduction_date')) : ?>
                            <div class="text-danger small mt-1"><?= error('last_deduction_date') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <!-- Balance Calculator -->
            <div class="row">
                <div class="col-12">
                    <div class="card bg-light border-0">
                        <div class="card-header bg-transparent border-0 pb-0">
                            <h6 class="card-title mb-0">
                                <i class="fas fa-calculator me-2 text-primary"></i>Balance Calculator
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="deduction_amount" class="form-label fw-semibold">Deduction Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white">$</span>
                                        <input type="number" class="form-control" id="deduction_amount"
                                            step="0.01" min="0" placeholder="0.00">
                                    </div>
                                    <div class="form-text text-muted small">Enter amount to deduct from current balance</div>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="button" class="btn btn-outline-primary" onclick="calculateNewBalance()">
                                        <i class="fas fa-calculator me-1"></i>Calculate
                                    </button>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">New Balance</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">$</span>
                                        <input type="text" class="form-control bg-light" id="calculated_balance"
                                            readonly placeholder="0.00">
                                    </div>
                                    <div class="form-text text-muted small">Calculated balance after deduction</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>

    <!-- Form Actions -->
    <x-admin-box>
        <div class="d-flex justify-content-between align-items-center px-4 py-3">
            <div>
                <a href="<?= site_url(ADMIN_AREA . '/payroll/medical-excess') ?>" class="btn btn-outline-secondary">
                    Cancel
                </a>
            </div>
            <div>
                <button type="submit" class="btn btn-primary px-4">
                    Save Medical Excess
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
            placeholder: 'Search Employee',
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

        // Auto-set current balance when opening balance changes (for new records)
        const openingBalanceInput = document.getElementById('opening_balance');
        const currentBalanceInput = document.getElementById('current_balance');
        const isNewRecord = <?= is_null($medicalExcess->id ?? null) ? 'true' : 'false' ?>;

        if (isNewRecord && openingBalanceInput) {
            openingBalanceInput.addEventListener('input', function() {
                if (!currentBalanceInput.value || currentBalanceInput.value === '0') {
                    currentBalanceInput.value = this.value;
                }
            });
        }

        // Balance calculator
        window.calculateNewBalance = function() {
            const currentBalance = parseFloat(document.getElementById('current_balance').value) || 0;
            const deductionAmount = parseFloat(document.getElementById('deduction_amount').value) || 0;

            if (deductionAmount <= 0) {
                alert('Please enter a valid deduction amount');
                return;
            }

            const newBalance = Math.max(0, currentBalance - deductionAmount);
            document.getElementById('calculated_balance').value = newBalance.toFixed(2);

            // Show confirmation to update current balance
            if (confirm(`Update current balance from $${currentBalance.toFixed(2)} to $${newBalance.toFixed(2)}?`)) {
                document.getElementById('current_balance').value = newBalance.toFixed(2);
                if (deductionAmount > 0) {
                    document.getElementById('last_deduction_date').value = new Date().toISOString().split('T')[0];
                }
            }
        };
    });
</script>

<?php $this->endSection() ?>