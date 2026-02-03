<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('Loans.loanPolicies') ?></h2>
        </div>
        <?php if (auth()->user()->can('loans.create')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'create' ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill">
                    <?= lang('Loans.newLoanPolicy') ?>
                </a>
            </div>
        <?php endif ?>
    </div>
</x-page-head>

<x-admin-box>
    <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle">
            <thead>
                <tr>
                    <th class="px-4 py-3"><?= lang('Loans.loanType') ?></th>
                    <th class="px-4 py-3"><?= lang('Loans.minServiceMonthsLabel') ?></th>
                    <th class="px-4 py-3"><?= lang('Loans.maxRepaymentMonthsLabel') ?></th>
                    <th class="px-4 py-3"><?= lang('Loans.requiresGuarantorLabel') ?></th>
                    <th class="px-4 py-3 text-end"><?= lang('Loans.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($policies)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4"><?= lang('Loans.noLoanPoliciesFound') ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($policies as $policy): ?>
                        <tr>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= esc($policy['loan_type']) ?></div>
                                <?php if (! empty($policy['description'])): ?>
                                    <div class="small text-muted"><?= esc($policy['description']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2">
                                <?= esc($policy['min_service_months'] ?? 0) ?>
                            </td>
                            <td class="px-4 py-2">
                                <?= esc($policy['max_repayment_months'] ?? 'N/A') ?>
                            </td>
                            <td class="px-4 py-2">
                                <?php if (! empty($policy['requires_guarantor'])): ?>
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill"><?= lang('Loans.yes') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill"><?= lang('Loans.no') ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end px-4 py-2">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <?php if (auth()->user()->can('loans.edit')): ?>
                                            <li>
                                                <a class="dropdown-item" href="<?= $adminLink . 'edit/' . $policy['id'] ?>">
                                                    <?= lang('Loans.edit') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('loans.delete')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="<?= $adminLink . 'delete/' . $policy['id'] ?>" onclick="return confirm('<?= lang('Loans.deletePolicyConfirm') ?>')">
                                                    <?= lang('Loans.delete') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</x-admin-box>

<?php $this->endSection() ?>
