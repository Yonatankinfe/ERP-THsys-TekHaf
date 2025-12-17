<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('Loans.loanTransactions') ?></h2>
            <p class="text-muted mb-0"><?= lang('Loans.paymentHistory') ?> <?= esc($employee->first_name . ' ' . $employee->last_name) ?></p>
        </div>
        <div class="col-auto">
            <a href="<?= $adminLink ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> <?= lang('Loans.backToLoans') ?>
            </a>
        </div>
    </div>
</x-page-head>

<!-- Loan Summary Card -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <h6 class="text-muted mb-1"><?= lang('Loans.loanType') ?></h6>
                        <p class="mb-0 fw-bold"><?= esc($loan['loan_type']) ?></p>
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted mb-1"><?= lang('Loans.principalAmount') ?></h6>
                        <p class="mb-0 fw-bold text-success">$<?= number_format($loan['principal_amount'], 2) ?></p>
                    </div>
                    <div class="col-md-2">
                        <h6 class="text-muted mb-1"><?= lang('Loans.monthlyPayment') ?></h6>
                        <p class="mb-0 fw-bold">$<?= number_format($loan['monthly_payment'], 2) ?></p>
                    </div>
                    <div class="col-md-2">
                        <h6 class="text-muted mb-1"><?= lang('Loans.installments') ?></h6>
                        <p class="mb-0 fw-bold"><?= $loan['paid_installments'] ?? 0 ?> / <?= $loan['total_installments'] ?></p>
                    </div>
                    <div class="col-md-2">
                        <h6 class="text-muted mb-1"><?= lang('Loans.status') ?></h6>
                        <?php
                        $statusBadgeClass = match ($loan['status']) {
                            'Active' => 'bg-success',
                            'Paid' => 'bg-info',
                            'Defaulted' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                        ?>
                        <span class="badge <?= $statusBadgeClass ?> rounded-pill"><?= $loan['status'] ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transactions Table -->
<x-admin-box>
    <div class="px-4 py-3 border-bottom">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i><?= lang('Loans.paymentTransactions') ?> (<?= count($transactions) ?>)
        </h5>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="transactionsTable">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.installmentNumber') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.transactionDate') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.payrollPeriod') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.paymentAmount') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.principalPaid') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.interestPaid') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.remainingBalance') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.type') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                            <?= lang('Loans.noTransactionsFound') ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill">
                                    #<?= $transaction['installment_number'] ?>
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <?= date('M d, Y', strtotime($transaction['transaction_date'])) ?>
                            </td>
                            <td class="px-4 py-3">
                                <small class="text-muted"><?= esc($transaction['period_name']) ?></small>
                            </td>
                            <td class="px-4 py-3">
                                <strong class="text-success">$<?= number_format($transaction['payment_amount'], 2) ?></strong>
                            </td>
                            <td class="px-4 py-3">
                                $<?= number_format($transaction['principal_paid'], 2) ?>
                            </td>
                            <td class="px-4 py-3">
                                $<?= number_format($transaction['interest_paid'], 2) ?>
                            </td>
                            <td class="px-4 py-3">
                                <strong>$<?= number_format($transaction['remaining_balance'], 2) ?></strong>
                            </td>
                            <td class="px-4 py-3">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">
                                    <?= esc($transaction['transaction_type']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($transactions)): ?>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="3" class="px-4 py-3 text-end"><?= lang('Loans.totals') ?></th>
                        <th class="px-4 py-3">
                            <strong class="text-success">$<?= number_format(array_sum(array_column($transactions, 'payment_amount')), 2) ?></strong>
                        </th>
                        <th class="px-4 py-3">
                            $<?= number_format(array_sum(array_column($transactions, 'principal_paid')), 2) ?>
                        </th>
                        <th class="px-4 py-3">
                            $<?= number_format(array_sum(array_column($transactions, 'interest_paid')), 2) ?>
                        </th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>
</x-admin-box>

<!-- DataTable CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- DataTable JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        <?php if (!empty($transactions)): ?>
        $('#transactionsTable').DataTable({
            pageLength: 25,
            order: [[0, 'desc']], // Sort by installment number descending
            columnDefs: [{
                orderable: false,
                targets: [7] // Disable sorting on type column
            }],
            language: {
                search: "<?= lang('Loans.searchTransactions') ?>",
                lengthMenu: "<?= lang('Loans.showTransactionsPerPage') ?>",
                info: "<?= lang('Loans.showingTransactions') ?>",
            }
        });
        <?php endif; ?>
    });
</script>

<?php $this->endSection() ?>