<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/payroll/loans') ?>" class="back d-flex align-items-center text-decoration-none text-muted mb-3">
                <i class="fas fa-arrow-left me-2"></i> Back to<?= lang('Loans.title') ?>
            </a>
            <div class="d-flex align-items-center">
                <h2 class="mb-0"><?= esc($loan->first_name . ' ' . $loan->last_name) ?> - <?= esc($loan->loan_type) ?></h2>
                <span class="ms-3 badge bg-<?= $loan->status === 'Active' ? 'success' : ($loan->status === 'Paid' ? 'info' : 'danger') ?>">
                    <?= esc($loan->status) ?>
                </span>
            </div>
        </div>
        <?php if (auth()->user()->can('payroll.edit')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'edit/' . $loan->hash_id ?>" 
                   class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> <?= lang('Loans.editLoan') ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</x-page-head>

<x-admin-box>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5 fw-bold"><?= lang('Employees.employee') ?></dt>
                                <dd class="col-sm-7"><strong><?= esc($loan->first_name . ' ' . $loan->last_name) ?></strong></dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Loans.loanType') ?></dt>
                                <dd class="col-sm-7"><?= esc($loan->loan_type) ?></dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Loans.principalAmount') ?></dt>
                                <dd class="col-sm-7"><strong>$<?= number_format($loan->principal_amount, 2) ?></strong></dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Loans.interestRate') ?></dt>
                                <dd class="col-sm-7"><?= $loan->interest_rate ?>%</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5 fw-bold"><?= lang('Loans.monthlyPayment') ?></dt>
                                <dd class="col-sm-7"><strong>$<?= number_format($loan->monthly_payment, 2) ?></strong></dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Loans.totalInstallments') ?></dt>
                                <dd class="col-sm-7"><?= $loan->total_installments ?> <?= lang('Loans.months') ?></dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Loans.startDate') ?></dt>
                                <dd class="col-sm-7"><?= date('M d, Y', strtotime($loan->start_date)) ?></dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Loans.status') ?></dt>
                                <dd class="col-sm-7">
                                    <span class="badge bg-<?= $loan->status === 'Active' ? 'success' : ($loan->status === 'Paid' ? 'info' : 'danger') ?>">
                                        <?= esc($loan->status) ?>
                                    </span>
                                </dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Loans.createdAt') ?></dt>
                                <dd class="col-sm-7"><?= isset($loan->created_at) ? date('M d, Y', strtotime($loan->created_at)) : lang('Loans.notAvailable') ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<?php if ($loan->status === 'Active'): ?>
    <x-admin-box>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><?= lang('Loans.financialSummary') ?></h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-dollar-sign fa-3x text-primary mb-2"></i>
                            <h6 class="mb-0"><?= lang('Loans.principalAmount') ?></h6>
                            <p class="text-muted mb-0"><strong>$<?= number_format($loan->principal_amount, 2) ?></strong></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-calendar-alt fa-3x text-success mb-2"></i>
                            <h6 class="mb-0"><?= lang('Loans.monthlyPayment') ?></h6>
                            <p class="text-muted mb-0"><strong>$<?= number_format($loan->monthly_payment, 2) ?></strong></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-calculator fa-3x text-info mb-2"></i>
                            <h6 class="mb-0"><?= lang('Loans.totalAmount') ?></h6>
                            <?php 
                            $totalInterest = ($loan->principal_amount * $loan->interest_rate / 100);
                            $totalAmount = $loan->principal_amount + $totalInterest;
                            ?>
                            <p class="text-muted mb-0"><strong>$<?= number_format($totalAmount, 2) ?></strong></p>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="text-center p-3 bg-warning bg-opacity-10 rounded">
                            <i class="fas fa-percent fa-2x text-warning mb-2"></i>
                            <h6 class="mb-0"><?= lang('Loans.interestRate') ?></h6>
                            <p class="text-muted mb-0"><?= $loan->interest_rate ?>% <?= lang('Loans.annual') ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-center p-3 bg-secondary bg-opacity-10 rounded">
                            <i class="fas fa-clock fa-2x text-secondary mb-2"></i>
                            <h6 class="mb-0"><?= lang('Loans.loanDuration') ?></h6>
                            <p class="text-muted mb-0"><?= $loan->total_installments ?> <?= lang('Loans.months') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>
<?php endif; ?>

<?php $this->endSection() ?>