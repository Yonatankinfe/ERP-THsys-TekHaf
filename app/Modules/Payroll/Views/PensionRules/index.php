<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('PensionRules.pensionRuleTitle') ?></h2>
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
                    <?= lang('PensionRules.newPensionRule') ?>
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
                    <th><?= lang('PensionRules.ruleCode') ?></th>
                    <th><?= lang('PensionRules.ruleName') ?></th>
                    <th><?= lang('PensionRules.employeeContributionRate') ?></th>
                    <th><?= lang('PensionRules.employerContributionRate') ?></th>
                    <th><?= lang('PensionRules.totalContributionRate') ?></th>
                    <th><?= lang('PensionRules.status') ?></th>
                    <th><?= lang('PensionRules.createdAt') ?></th>
                    <th><?= lang('PensionRules.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pensionRules)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted"><?= lang('PensionRules.noPensionRulesFound') ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach($pensionRules as $pensionRule): ?>
                        <tr>
                            <td><strong><?= esc($pensionRule->rule_code) ?></strong></td>
                            <td><?= esc($pensionRule->rule_name) ?></td>
                            <td><?= $pensionRule->getFormattedEmployeeRate() ?></td>
                            <td><?= $pensionRule->getFormattedEmployerRate() ?></td>
                            <td><strong><?= $pensionRule->getFormattedTotalRate() ?></strong></td>
                            <td>
                                <?php if ($pensionRule->status === 'Active'): ?>
                                    <span class="badge bg-success"><?= lang('PensionRules.active') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= lang('PensionRules.inactive') ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= $pensionRule->created_at ? $pensionRule->created_at->humanize() : 'N/A' ?></td>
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
                                                hx-get="<?= $adminLink . 'show/' . $pensionRule->hash_id ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                            >
                                                <?= lang('PensionRules.view') ?>
                                            </a>
                                        </li>
                                        <?php if (auth()->user()->can('payroll.edit')): ?>
                                                                                        <li><hr class="dropdown-divider"></li>

                                            <li><a class="dropdown-item" 
                                                href="#"
                                                hx-get="<?= $adminLink . 'edit/' . $pensionRule->hash_id ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                ><?= lang('PensionRules.edit') ?></a></li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('payroll.delete')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" 
                                                   href="#"
                                                   hx-get="<?= $adminLink . 'delete-modal/' . $pensionRule->hash_id ?>"
                                                   hx-target="#modals-container"
                                                   hx-trigger="click"
                                                   hx-swap="innerHTML"
                                                   _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    <?= lang('PensionRules.delete') ?>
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
