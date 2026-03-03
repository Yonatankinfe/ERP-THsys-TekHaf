<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="mb-1"><?= lang('Hr.exitProfileTitle') ?></h2>
            <div class="text-muted">
                <i class="bi bi-person-circle me-1"></i><?= lang('Hr.name') ?>: <?= esc($employeeName) ?>
            </div>

            <?php if (! empty($questionnaire)): ?>
                <div class="small mt-1">
                    <?= lang('Hr.exitProfileQuestionnaireAnswered') ?>
                    <?php if (! empty($questionnaireAnsweredByName)): ?>
                        by <span class="fw-semibold"><?= esc($questionnaireAnsweredByName) ?></span>
                    <?php endif; ?>
                    <?php if (! empty($questionnaire['answered_at'] ?? null)): ?>
                        on <?= esc($questionnaire['answered_at']) ?>
                    <?php endif; ?>
                </div>

                <?php if (! empty($questionnaireConductedByName) || ! empty($questionnaire['conducted_at'] ?? null)): ?>
                    <div class="small mt-1">
                        <?= lang('Hr.exitProfileInterviewConducted') ?>
                        <?php if (! empty($questionnaireConductedByName)): ?>
                            by <span class="fw-semibold"><?= esc($questionnaireConductedByName) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($questionnaire['conducted_at'] ?? null)): ?>
                            on <?= esc($questionnaire['conducted_at']) ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="small mt-1 text-muted">
                    <?= lang('Hr.exitProfileQuestionnaireNotCompleted') ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-auto">
            <a
                class="btn btn-outline-primary me-2 rounded-pill"
                hx-get="<?= $adminLink . 'exit-questionnaire/' . ($exit['hash_id'] ?? $exit['id']) ?>"
                hx-target="#modals-container"
                hx-trigger="click"
                hx-swap="innerHTML">
                <i class="bi bi-ui-checks-grid me-1"></i><?= lang('Hr.exitProfileExitQuestionnaireButton') ?>
            </a>
            <a href="<?= $adminLink . 'clearance/' . ($exit['hash_id'] ?? $exit['id']) ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i><?= lang('Hr.backToClearance') ?>
            </a>
        </div>
    </div>
</x-page-head>

<div class="row g-4">
    <div class="col-lg-4">
        <!-- Employee Information -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light py-3 border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-person-badge text-primary me-2"></i>
                    <?= lang('Hr.exitProfileEmployeeInfo') ?>
                </h5>
            </div>
            <div class="card-body pt-3">
                <div class="vstack gap-2">
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted"><?= lang('Hr.name') ?></span>
                        <span class="fw-medium"><?= esc($employeeName) ?></span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted"><?= lang('Employees.employeeCode') ?? 'Employee Code' ?></span>
                        <span class="fw-medium text-dark"><?= esc($employee->employee_code ?? '') ?></span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted"><?= lang('Employees.department') ?? 'Department' ?></span>
                        <span class="fw-medium"><?= esc($employee->department_name ?? '') ?></span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted"><?= lang('Employees.hireDate') ?? 'Hire Date' ?></span>
                        <span><?= esc($employee->hire_date ?? '') ?></span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted"><?= lang('Hr.exitProfileEmploymentStatus') ?></span>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary"><?= esc($employee->employment_status ?? '') ?></span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted"><?= lang('Hr.exitType') ?></span>
                        <span class="badge bg-info bg-opacity-10 text-info"><?= esc($exit['exit_type']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted"><?= lang('Hr.lastWorkingDate') ?></span>
                        <span class="fw-medium text-danger"><?= esc($exit['last_working_date'] ?? '') ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guarantor Document & Details -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light py-3 border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-file-earmark-text text-primary me-2"></i>
                    <?= lang('Hr.exitProfileGuarantor') ?>
                </h5>
            </div>
            <div class="card-body">
                <?php if ($personalGuarantorDocument): ?>
                    <?php
                        $storedPath     = $personalGuarantorDocument->path ?? '';
                        $normalizedPath = str_replace('\\', '/', $storedPath);
                        if (strpos($normalizedPath, 'public/') === 0) {
                            $normalizedPath = substr($normalizedPath, strlen('public/'));
                        }
                    ?>
                    <div class="text-center py-2">
                        <i class="bi bi-file-earmark-pdf display-5 text-primary mb-3"></i>
                        <p class="mb-3"><?= lang('Hr.exitProfileGuarantorDocAttached') ?></p>
                        <?php if (!empty($normalizedPath)): ?>
                            <a href="<?= base_url($normalizedPath) ?>" target="_blank" class="btn btn-outline-primary">
                                <i class="bi bi-eye me-1"></i><?= lang('Hr.viewDocument') ?? 'View Document' ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-file-earmark-x text-muted display-6 mb-3"></i>
                        <p class="text-muted mb-0"><?= lang('Hr.exitProfileNoGuarantorDoc') ?></p>
                    </div>
                <?php endif; ?>

                <?php
                    $hasGuarantorDetails = ! empty($employee->guarantor_name)
                        || ! empty($employee->guarantor_company)
                        || ! empty($employee->guarantor_phone)
                        || ! empty($employee->guarantor_email);
                ?>

                <?php if ($hasGuarantorDetails): ?>
                    <hr class="my-3">
                    <h6 class="fw-semibold mb-2"><?= lang('Hr.exitProfileGuarantorDetails') ?></h6>
                    <ul class="list-unstyled small text-muted mb-0">
                        <?php if (! empty($employee->guarantor_name)): ?>
                            <li><span class="fw-semibold"><?= lang('Hr.exitProfileGuarantorName') ?></span> <?= esc($employee->guarantor_name) ?></li>
                        <?php endif; ?>
                        <?php if (! empty($employee->guarantor_company)): ?>
                            <li><span class="fw-semibold"><?= lang('Hr.exitProfileGuarantorCompany') ?></span> <?= esc($employee->guarantor_company) ?></li>
                        <?php endif; ?>
                        <?php if (! empty($employee->guarantor_phone)): ?>
                            <li><span class="fw-semibold"><?= lang('Hr.exitProfileGuarantorPhone') ?></span> <?= esc($employee->guarantor_phone) ?></li>
                        <?php endif; ?>
                        <?php if (! empty($employee->guarantor_email)): ?>
                            <li><span class="fw-semibold"><?= lang('Hr.exitProfileGuarantorEmail') ?></span> <?= esc($employee->guarantor_email) ?></li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Middle Column: Financial & Asset Information -->
    <div class="col-lg-4">
        <!-- Payroll Summary -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light py-3 border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-wallet2 text-purple me-2"></i>
                    <?= lang('Hr.exitProfilePayroll') ?>
                </h5>
            </div>
            <div class="card-body pt-3">
                <?php if ($payrollSummary): ?>
                    <div class="vstack gap-2">
                        <div class="d-flex justify-content-between border-bottom pb-2">
                            <span class="text-muted"><?= lang('Hr.exitProfileBasicSalary') ?></span>
                            <span class="fw-medium"><?= esc($payrollSummary['basic_salary'] ?? 0) ?></span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-2">
                            <span class="text-muted"><?= lang('Hr.exitProfileGrossPay') ?></span>
                            <span class="fw-medium text-success"><?= esc($payrollSummary['gross_pay'] ?? 0) ?></span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-2">
                            <span class="text-muted"><?= lang('Hr.exitProfileTotalDeductions') ?></span>
                            <span class="fw-medium text-danger"><?= esc($payrollSummary['total_deductions'] ?? 0) ?></span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-2">
                            <span class="text-muted"><?= lang('Hr.exitProfileNetPayLabel') ?></span>
                            <span class="fw-bold text-dark"><?= esc($payrollSummary['net_pay'] ?? 0) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted"><?= lang('Hr.status') ?></span>
                            <span class="badge bg-<?= ($payrollSummary['status'] ?? '') === 'Paid' ? 'success' : 'secondary' ?> bg-opacity-10 text-<?= ($payrollSummary['status'] ?? '') === 'Paid' ? 'success' : 'secondary' ?>">
                                <?= esc($payrollSummary['status'] ?? '') ?>
                            </span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-wallet text-muted display-6 mb-3"></i>
                        <p class="text-muted mb-0"><?= lang('Hr.exitProfileNoPayrollSheet') ?></p>
                    </div>
                <?php endif; ?>

                <?php if (! empty($paidPayrolls ?? [])): ?>
                    <hr class="my-3">
                    <h6 class="text-muted mb-2"><?= lang('Hr.exitProfilePaidPayrollsHeading') ?></h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0"><?= lang('Hr.exitProfilePayrollPeriod') ?></th>
                                    <th class="border-0"><?= lang('Hr.exitProfilePayrollDates') ?></th>
                                    <th class="border-0 text-end"><?= lang('Hr.exitProfilePayrollNetPay') ?></th>
                                    <th class="border-0 text-end"><?= lang('Hr.exitProfilePayrollGross') ?></th>
                                    <th class="border-0 text-end"><?= lang('Hr.exitProfilePayrollDeductions') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($paidPayrolls as $sheet): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                <?= esc($sheet['period_name'] ?? '') ?>
                                            </div>
                                        </td>
                                        <td class="small">
                                            <?= esc($sheet['start_date'] ?? '') ?>
                                            &ndash;
                                            <?= esc($sheet['end_date'] ?? '') ?>
                                        </td>
                                        <td class="text-end fw-semibold text-dark">
                                            <?= esc($sheet['net_pay'] ?? 0) ?>
                                        </td>
                                        <td class="text-end text-success">
                                            <?= esc($sheet['gross_pay'] ?? 0) ?>
                                        </td>
                                        <td class="text-end text-danger">
                                            <?= esc($sheet['total_deductions'] ?? 0) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Active Loans -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light py-3 border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-cash-coin text-warning me-2"></i>
                    <?= lang('Hr.exitProfileLoans') ?>
                </h5>
            </div>
            <div class="card-body pt-3">
                <?php if (!empty($activeLoans)): ?>
                    <div class="vstack gap-3">
                        <?php foreach ($activeLoans as $loan): ?>
                            <div class="d-flex align-items-start border-start border-3 border-warning ps-3">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold mb-1"><?= esc($loan['loan_type'] ?? '') ?></div>
                                    <div class="small text-muted d-flex gap-3">
                                        <span><i class="bi bi-currency-dollar me-1"></i>Principal: <?= esc($loan['principal_amount'] ?? 0) ?></span>
                                        <span><i class="bi bi-calendar-month me-1"></i>Monthly: <?= esc($loan['monthly_payment'] ?? 0) ?></span>
                                    </div>
                                </div>
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">
                                    <?= esc($loan['status'] ?? '') ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle text-muted display-6 mb-3"></i>
                        <p class="text-muted mb-0"><?= lang('Hr.exitProfileNoActiveLoans') ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Vehicle Assignments -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light py-3 border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-truck text-info me-2"></i>
                    <?= lang('Hr.exitProfileVehicles') ?>
                </h5>
            </div>
            <div class="card-body pt-3">
                <?php if (!empty($activeVehicleAssignments)): ?>
                    <div class="vstack gap-3">
                        <?php foreach ($activeVehicleAssignments as $assignment): ?>
                            <div class="border rounded p-3 bg-light bg-opacity-10">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="fw-semibold">
                                        <i class="bi bi-car-front me-2"></i>
                                        <?= esc($assignment['vehicle_type'] ?? '') ?>
                                    </div>
                                    <span class="badge bg-info bg-opacity-10 text-info">
                                        <?= esc($assignment['plate_number'] ?? '') ?>
                                    </span>
                                </div>
                                <div class="small text-muted">
                                    <div><i class="bi bi-calendar me-1"></i>Assigned: <?= esc($assignment['assigned_date'] ?? '') ?></div>
                                    <?php if (!empty($assignment['purpose'])): ?>
                                        <div class="mt-1"><i class="bi bi-info-circle me-1"></i><?= esc($assignment['purpose']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-truck text-muted display-6 mb-3"></i>
                        <p class="text-muted mb-0"><?= lang('Hr.exitProfileNoActiveVehicles') ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Right Column: Leave Information -->
    <div class="col-lg-4">
        <!-- Leave Balance -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light py-3 border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-calendar-check text-success me-2"></i>
                    <?= lang('Hr.exitProfileLeaveInfo') ?>
                </h5>
            </div>
            <div class="card-body pt-3">
                <?php if ($latestLeaveBalance): ?>
                    <div class="text-center mb-3">
                        <div class="display-6 fw-bold text-success mb-1">
                            <?= esc($latestLeaveBalance->current_balance ?? 0) ?>
                        </div>
                        <div class="text-muted small"><?= lang('Hr.exitProfileDaysAvailable') ?></div>
                    </div>
                    <div class="text-center small text-muted mb-3">
                        <i class="bi bi-clock-history me-1"></i>
                        <?= lang('Hr.exitProfileUpdatedLabel') ?> <?= esc($latestLeaveBalance->created_at ?? '') ?>
                    </div>
                    <div class="progress mb-3" style="height: 8px;">
                        <?php
                            $balance = $latestLeaveBalance->current_balance ?? 0;
                            $percentage = min(100, ($balance / 30) * 100); // Assuming 30 days max
                        ?>
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $percentage ?>%" 
                             aria-valuenow="<?= $balance ?>" aria-valuemin="0" aria-valuemax="30"></div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x text-muted display-6 mb-3"></i>
                        <p class="text-muted mb-0"><?= lang('Hr.exitProfileNoLeaveBalance') ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Leaves History -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light py-3 border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history text-info me-2"></i>
                    <?= lang('Hr.exitProfileRecentLeaves') ?>
                </h5>
            </div>
            <div class="card-body pt-3">
                <?php if (!empty($employeeLeaves)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0"><?= lang('Hr.exitProfileLeaveType') ?></th>
                                    <th class="border-0"><?= lang('Hr.exitProfileLeaveStart') ?></th>
                                    <th class="border-0"><?= lang('Hr.exitProfileLeaveEnd') ?></th>
                                    <th class="border-0"><?= lang('Hr.exitProfileLeaveStatus') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($employeeLeaves, 0, 6) as $leave): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <?= esc($leave->leave_type_id ?? '') ?>
                                            </span>
                                        </td>
                                        <td class="small"><?= esc($leave->start_date ?? '') ?></td>
                                        <td class="small"><?= esc($leave->end_date ?? '') ?></td>
                                        <td>
                                            <span class="badge bg-<?= ($leave->status ?? '') === 'Approved' ? 'success' : (($leave->status ?? '') === 'Pending' ? 'warning' : 'secondary') ?> bg-opacity-10 text-<?= ($leave->status ?? '') === 'Approved' ? 'success' : (($leave->status ?? '') === 'Pending' ? 'warning' : 'secondary') ?>">
                                                <?= esc($leave->status ?? '') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if (count($employeeLeaves) > 6): ?>
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <?= lang('Hr.exitProfileShowingSixOf') ?> <?= count($employeeLeaves) ?> <?= lang('Hr.exitProfileRecordsWord') ?>
                            </small>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-minus text-muted display-6 mb-3"></i>
                        <p class="text-muted mb-0"><?= lang('Hr.exitProfileNoLeaveRecords') ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection() ?>