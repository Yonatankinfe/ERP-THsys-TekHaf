<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2>Pension Rules</h2>
        </div>
        <?php if (auth()->user()->can('payroll.create')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'create' ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill">New Pension Rule</a>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>

<x-admin-box>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Rule Code</th>
                    <th>Rule Name</th>
                    <th>Employee Rate</th>
                    <th>Employer Rate</th>
                    <th>Total Rate</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pensionRules)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">No pension rules found</td>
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
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $pensionRule->created_at ? $pensionRule->created_at->humanize() : 'N/A' ?></td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="<?= $adminLink . 'show/' . $pensionRule->hash_id ?>">View</a></li>
                                        <?php if (auth()->user()->can('payroll.edit')): ?>
                                            <li><a class="dropdown-item" href="<?= $adminLink . 'edit/' . $pensionRule->hash_id ?>">Edit</a></li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('payroll.delete')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="<?= $adminLink . 'delete/' . $pensionRule->hash_id ?>" 
                                                   onclick="return confirm('Are you sure you want to delete this pension rule?')">Delete</a>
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
