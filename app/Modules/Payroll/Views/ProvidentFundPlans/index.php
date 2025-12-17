<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2>Provident Fund Plans</h2>
        </div>
        <?php if (auth()->user()->can('payroll.create')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'create' ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill">New Provident Fund Plan</a>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>

<x-admin-box>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Plan Code</th>
                    <th>Plan Name</th>
                    <th>Employee Share</th>
                    <th>Employer Share</th>
                    <th>Total Contribution</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($providentFundPlans)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">No provident fund plans found</td>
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
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $plan->created_at ? $plan->created_at->humanize() : 'N/A' ?></td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="<?= $adminLink . 'show/' . $plan->hash_id ?>">View</a></li>
                                        <?php if (auth()->user()->can('payroll.edit')): ?>
                                            <li><a class="dropdown-item" href="<?= $adminLink . 'edit/' . $plan->hash_id ?>">Edit</a></li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('payroll.delete')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="<?= $adminLink . 'delete/' . $plan->hash_id ?>" 
                                                   onclick="return confirm('Are you sure you want to delete this provident fund plan?')">Delete</a>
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
