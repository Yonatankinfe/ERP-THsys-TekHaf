<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('ProvidentFundPlans.providentFundPlanTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('payroll.create')): ?>
            <div class="col-auto">
                <button
                    type="button"
                    class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"
                    hx-get="<?= $adminLink . 'create' ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                >
                    <?= lang('ProvidentFundPlans.newProvidentFundPlan') ?>
                </button>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>

<x-admin-box>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th><?= lang('ProvidentFundPlans.planCode') ?></th>
                    <th><?= lang('ProvidentFundPlans.planName') ?></th>
                    <th><?= lang('ProvidentFundPlans.employeeShare') ?></th>
                    <th><?= lang('ProvidentFundPlans.employerShare') ?></th>
                    <th><?= lang('ProvidentFundPlans.totalContribution') ?></th>
                    <th><?= lang('ProvidentFundPlans.status') ?></th>
                    <th><?= lang('ProvidentFundPlans.createdAt') ?></th>
                    <th><?= lang('ProvidentFundPlans.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($providentFundPlans)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted"><?= lang('ProvidentFundPlans.noProvidentFundPlansFound') ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach($providentFundPlans as $plan): ?>
                        <tr>
                            <td><strong><?= esc($plan->plan_code) ?></strong></td>
                            <td><?= esc($plan->plan_name) ?></td>
                            <td>
                                <span class="badge bg-info"><?= number_format($plan->employee_share_percent, 2) ?>%</span>
                            </td>
                            <td>
                                <span class="badge bg-success"><?= number_format($plan->employer_share_percent, 2) ?>%</span>
                            </td>
                            <td>
                                <span class="badge bg-primary"><?= number_format($plan->getTotalContributionPercent(), 2) ?>%</span>
                            </td>
                            <td>
                                <?php if ($plan->status === 'Active'): ?>
                                    <span class="badge bg-success"><?= lang('ProvidentFundPlans.active') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><?= lang('ProvidentFundPlans.inactive') ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= $plan->created_at ? $plan->created_at->humanize() : 'N/A' ?></td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a
                                                class="dropdown-item"
                                                href="#"
                                                hx-get="<?= $adminLink . 'show/' . $plan->hash_id ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                            >
                                                <?= lang('ProvidentFundPlans.view') ?>
                                            </a>
                                        </li>
                                        <?php if (auth()->user()->can('payroll.edit')): ?>
                                                                                        <li><hr class="dropdown-divider"></li>

                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'edit/' . $plan->hash_id ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    <?= lang('ProvidentFundPlans.edit') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('payroll.delete')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a
                                                    class="dropdown-item text-danger"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'delete-modal/' . $plan->hash_id ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    <?= lang('ProvidentFundPlans.delete') ?>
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
