<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= $adminLink ?>" class="back d-flex align-items-center text-decoration-none text-muted mb-3">
                <i class="fas fa-arrow-left me-2"></i> Back to<?= lang('Loans.title') ?>
            </a>
            <div class="d-flex align-items-center">
                <h2 class="mb-0"><?= esc($loan->first_name . ' ' . $loan->last_name) ?> - <?= esc($loan->loan_type) ?></h2>
                <span class="ms-3 badge bg-<?= $loan->status === 'Active' ? 'success' : ($loan->status === 'Paid' ? 'info' : 'danger') ?>">
                    <?= esc($loan->status) ?>
                </span>
            </div>
        </div>
        <div class="col-auto">
            <?php
                $requestStatus = $loan->request_status ?? 'draft';

                $levels = [];
                if (isset($approvalHistory) && ! empty($approvalHistory)) {
                    foreach ($approvalHistory as $approval) {
                        $level = $approval['approval_level'] ?? null;
                        if ($level && ! in_array($level, $levels, true)) {
                            $levels[] = $level;
                        }
                    }
                }

                $currentLevel = null;

                if (! empty($approvalHistory)) {
                    foreach ($approvalHistory as $approval) {
                        if (($approval['status'] ?? '') === 'pending') {
                            $currentLevel = $approval['approval_level'] ?? null;
                            break;
                        }
                    }

                    if (! $currentLevel && $requestStatus === 'approved') {
                        foreach ($approvalHistory as $approval) {
                            if (($approval['status'] ?? '') === 'approved') {
                                $currentLevel = $approval['approval_level'] ?? null;
                            }
                        }
                    }

                    if (! $currentLevel && $requestStatus === 'rejected') {
                        foreach ($approvalHistory as $approval) {
                            if (($approval['status'] ?? '') === 'rejected') {
                                $currentLevel = $approval['approval_level'] ?? null;
                                break;
                            }
                        }
                    }
                }
            ?>

            <?php if (! empty($levels)): ?>
                <ul class="odoo-stepper">
                    <?php
                        $isDraftActive = ($requestStatus === 'draft');
                    ?>
                    <li class="step <?= $isDraftActive ? 'active' : '' ?>"><?= lang('Loans.draft') ?></li>

                    <?php foreach ($levels as $level): ?>
                        <?php
                            $isActive = (
                                ($requestStatus === 'pending' || $requestStatus === 'rejected')
                                && $currentLevel
                                && $currentLevel === $level
                            );
                        ?>
                        <li class="step <?= $isActive ? 'active' : '' ?>">
                            <?= esc(\App\Modules\Loans\Services\LoanApprovalService::getApprovalLevelLabel($level)) ?>
                        </li>
                    <?php endforeach; ?>

                    <?php $isApprovedActive = ($requestStatus === 'approved'); ?>
                    <li class="step <?= $isApprovedActive ? 'active' : '' ?>"><?= lang('Loans.approved') ?></li>
                </ul>
            <?php else: ?>
                <ul class="odoo-stepper">
                    <li class="step <?= ($requestStatus === 'draft') ? 'active' : '' ?>"><?= lang('Loans.draft') ?></li>
                    <li class="step <?= ($requestStatus === 'pending') ? 'active' : '' ?>"><?= lang('Loans.pending') ?></li>
                    <li class="step <?= ($requestStatus === 'approved') ? 'active' : '' ?>"><?= lang('Loans.approved') ?></li>
                    <li class="step <?= ($requestStatus === 'rejected') ? 'active' : '' ?>"><?= lang('Loans.rejected') ?></li>
                </ul>
            <?php endif; ?>
        </div>
        <?php if (auth()->user()->can('loans.edit')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'edit/' . $loan->hash_id ?>" 
                   class="btn btn-primary rounded-pill">
                   <?= lang('Loans.editLoan') ?>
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

<?php
    if (isset($approvalHistory) && ! empty($approvalHistory)) :
?>
    <x-admin-box>
        <?php
                                                                    $loanData = (array) $loan;
            echo view('App\\Modules\\Loans\\Views\\loans\\_approval_status', [
                'loan'              => $loanData,
                'approvalHistory'   => $approvalHistory,
                'canApprove'        => $canApprove ?? false,
                'userApprovalLevel' => $userApprovalLevel ?? null,
            ]);
        ?>
    </x-admin-box>
<?php endif; ?>


<?php $this->endSection() ?>
