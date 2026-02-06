<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/hr/transfers') ?>" class="back">&larr; <?= lang('Hr.requestTitle') ?></a>
            <h2><?= lang('Hr.request') ?></h2>
        </div>
    </div>    
</x-page-head>
<!-- Stats Cards -->
<div class="row">
    <div class="col-md-4 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-warning-subtle text-warning rounded-circle me-4">
                    <i data-lucide="clock"></i>
                </div>
                <div>
                    <h6 class="fs-2 text-dark mb-0"><?= $hrPendingThisMonth ?></h6>
                    <h5 class="text-muted mb-1"><?= lang('Hr.hrPendingThisMonth') ?></h5>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-success-subtle text-success rounded-circle me-4">
                    <i data-lucide="check-circle"></i>
                </div>
                <div>
                    <h6 class="fs-2 text-dark mb-0"><?= $hrApprovedThisMonth ?></h6>
                    <h5 class="text-muted mb-1"><?= lang('Hr.approvedThisMonth') ?></h5>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-danger-subtle text-danger rounded-circle me-4">
                    <i data-lucide="x-circle"></i>
                </div>
                <div>
                    <h6 class="fs-2 text-dark mb-0"><?= $hrRejectedThisMonth ?></h6>
                    <h5 class="text-muted mb-1"><?= lang('Hr.rejectedThisMonth') ?></h5>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
    <ul class="nav nav-underline mb-4 p-2" id="hrTransferTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-dark fw-semibold" id="all-hr-tab" data-bs-toggle="tab" 
                data-bs-target="#all-hr-pane" type="button" role="tab" aria-controls="all-hr-pane" aria-selected="true">
                <i data-lucide="layers" class="me-1 text-secondary" style="width:16px;"></i> <?= lang('Hr.allRequests') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="pending-hr-tab" data-bs-toggle="tab" 
                data-bs-target="#pending-hr-pane" type="button" role="tab" aria-controls="pending-hr-pane" aria-selected="false">
                <i data-lucide="clock" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.pending') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="approved-hr-tab" data-bs-toggle="tab" 
                data-bs-target="#approved-hr-pane" type="button" role="tab" aria-controls="approved-hr-pane" aria-selected="false">
                <i data-lucide="check-circle" class="me-1 text-success" style="width:16px;"></i> <?= lang('Hr.approved') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="employee-rejected-tab" data-bs-toggle="tab" 
                data-bs-target="#employee-rejected-pane" type="button" role="tab" aria-controls="employee-rejected-pane" aria-selected="false">
                <i data-lucide="x-circle" class="me-1 text-danger" style="width:16px;"></i> <?= lang('Hr.rejected') ?>
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="hrTransferTabsContent">

        <!-- All Requests Tab -->
        <div class="tab-pane fade show active" id="all-hr-pane" role="tabpanel" aria-labelledby="all-hr-tab" tabindex="0">
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="all-hr-search-filter" class="form-control border-start-0" placeholder="Search requests...">
                                <button id="all-hr-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="all-hr-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="all-hr-branch-filter" class="form-label"><?= lang('Hr.branchFrom') ?></label>
                                        <select id="all-hr-branch-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="all-hr-branch-filter-to" class="form-label"><?= lang('Hr.branchTo') ?></label>
                                        <select id="all-hr-branch-filter-to" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="all-hr-status-filter" class="form-label"><?= lang('Hr.status') ?></label>
                                        <select id="all-hr-status-filter" class="form-select">
                                            <option value=""><?= lang('Hr.anyStatus') ?></option>
                                            <option value="HR Pending">HR Pending</option>
                                            <option value="Pending">Pending</option>
                                            <option value="Rejected">Rejected</option>
                                            <option value="HR Approved">HR Approved</option>
                                            <option value="HR Rejected">HR Rejected</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="all-hr-clear-filters-button" class="btn btn-light"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="all-hr-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.employee') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.branchFrom') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.branchTo') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.requestedDate') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allTransfers as $transfer) : ?>
                            <?php
                            $fullName = $transfer->employee_full_name;
                            $initials = !empty($transfer->employee_name->first_name) ? strtoupper(substr($transfer->employee_name->first_name, 0, 1) . substr($transfer->employee_name->last_name, 0, 1)) : 'N/A';
                            $fromBranchName = $transfer->from_branch_name;
                            $toBranchName = $transfer->to_branch_name;
                            $statusClass = match($transfer->status) {
                                'hr_pending' => 'bg-warning-subtle text-warning-emphasis',
                                'pending' => 'bg-warning-subtle text-warning-emphasis',
                                'approved' => 'bg-success-subtle text-success-emphasis',
                                'hr_rejected' => 'bg-danger-subtle text-danger-emphasis',
                            };
                            $statusText = $transfer->status_display;
                            $requestDate = (!empty($transfer->created_at)) ? date('M j, Y', strtotime($transfer->created_at)) : 'N/A';
                            ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold bg-light text-secondary me-3" style="width: 48px; height: 48px; font-size: 1.1rem;"><?= $initials ?></div>
                                        <div>
                                            <div class="fw-medium">
                                                <a class="text-dark text-decoration-none"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'showForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= esc($fullName) ?>
                                                </a>
                                            </div>
                                            <div class="small text-muted">
                                                +251 <?= esc($transfer->employee->cell_phone) ?><br>
                                                <?= esc($transfer->employee->email) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span style="display: none;" class="search-data">
                                        <?= esc($fullName) ?> <?= esc($transfer->employee->employee_code) ?> <?= esc($transfer->employee->job_title) ?> <?= esc($fromBranchName) ?> <?= esc($toBranchName) ?> <?= esc($statusText) ?> <?= esc($transfer->reason ?? '') ?>
                                    </span>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="fw-medium"><?= esc($fromBranchName) ?></div>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="fw-medium"><?= esc($toBranchName) ?></div>
                                </td>
                                <td class="px-4 py-2">
                                    <span class="badge <?= $statusClass ?> rounded-pill"><?= esc($statusText) ?></span>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="fw-medium"><?= esc($requestDate) ?></div>
                                </td>
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="actionsDropdown<?= $transfer->id ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                       <ul class="dropdown-menu" aria-labelledby="actionsDropdown<?= $transfer->id ?>">
                                            <li>
                                                <a class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'showForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fas fa-eye me-2" class="me-2 text-warning"></i>
                                                    <?= lang('Hr.view') ?>
                                                </a>
                                            </li>
                                            <?php if ($transfer->status === 'hr_pending'): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'backToDraftSupervisorForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i data-lucide="undo" class="me-2 text-warning"></i>
                                                    <?= lang('Hr.backToDraft') ?>
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'approveForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i data-lucide="check-circle" class="me-2 text-success"></i>
                                                    <?= lang('Hr.approve') ?>
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'rejectForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i data-lucide="x-circle" class="me-2 text-danger"></i>
                                                    <?= lang('Hr.reject') ?>
                                                </a>
                                            </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pending Tab -->
        <div class="tab-pane fade" id="pending-hr-pane" role="tabpanel" aria-labelledby="pending-hr-tab" tabindex="0">
            <?php $pendingList = array_filter($allTransfers, fn($t) => $t->status === 'hr_pending'); ?>
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="pending-hr-search-filter" class="form-control border-start-0" placeholder="Search pending requests...">
                                <button id="pending-hr-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="pending-hr-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="pending-hr-branch-filter" class="form-label"><?= lang('Hr.branchFrom') ?></label>
                                        <select id="pending-hr-branch-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                             <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pending-hr-branch-filter-to" class="form-label"><?= lang('Hr.branchTo') ?></label>
                                        <select id="pending-hr-branch-filter-to" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="pending-hr-clear-filters-button" class="btn btn-light">Clear Filters</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="pending-hr-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.employee') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.branchFrom') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.branchTo') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.requestedDate') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingList as $transfer) : ?>
                            <?php
                            $fullName = $transfer->employee_full_name;
                            $initials = !empty($transfer->employee_name->first_name) ? strtoupper(substr($transfer->employee_name->first_name, 0, 1) . substr($transfer->employee_name->last_name, 0, 1)) : 'N/A';
                            $fromBranchName = $transfer->from_branch_name;
                            $toBranchName = $transfer->to_branch_name;
                            $requestDate = (!empty($transfer->created_at)) ? date('M j, Y', strtotime($transfer->created_at)) : 'N/A';
                            ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold bg-light text-secondary me-3" style="width: 48px; height: 48px; font-size: 1.1rem;"><?= $initials ?></div>
                                        <div>
                                            <div class="fw-medium">
                                                <a class="text-dark text-decoration-none"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'showForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= esc($fullName) ?>
                                                </a>
                                            </div>
                                            <div class="small text-muted">
                                                +251 <?= esc($transfer->employee->cell_phone) ?><br>
                                                <?= esc($transfer->employee->email) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span style="display: none;" class="search-data">
                                        <?= esc($fullName) ?> <?= esc($transfer->employee->employee_code) ?> <?= esc($transfer->employee->job_title) ?> <?= esc($fromBranchName) ?> <?= esc($toBranchName) ?> HR Pending <?= esc($transfer->reason ?? '') ?>
                                    </span>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="fw-medium"><?= esc($fromBranchName) ?></div>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="fw-medium"><?= esc($toBranchName) ?></div>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="fw-medium"><?= esc($requestDate) ?></div>
                                </td>
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="actionsDropdown<?= $transfer->id ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="actionsDropdown<?= $transfer->id ?>">
                                            <li>
                                                 <a class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'showForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fas fa-eye me-2" class="me-2 text-warning"></i>
                                                    <?= lang('Hr.view') ?>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'backToDraftSupervisorForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i data-lucide="undo" class="me-2 text-warning"></i>
                                                    <?= lang('Hr.backToDraft') ?>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'approveForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i data-lucide="check-circle" class="me-2 text-success"></i>
                                                    <?= lang('Hr.approve') ?>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'rejectForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i data-lucide="x-circle" class="me-2 text-danger"></i>
                                                    <?= lang('Hr.reject') ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Approved Tab -->
        <div class="tab-pane fade" id="approved-hr-pane" role="tabpanel" aria-labelledby="approved-hr-tab" tabindex="0">
            <?php $approvedList = array_filter($allTransfers, fn($t) => $t->status === 'approved'); ?>
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="approved-hr-search-filter" class="form-control border-start-0" placeholder="Search approved requests...">
                                <button id="approved-hr-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="approved-hr-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6 text-dark">
                                        <label for="approved-hr-branch-filter" class="form-label"><?= lang('Hr.branchFrom') ?></label>
                                        <select id="approved-hr-branch-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6 text-dark">
                                        <label for="approved-hr-branch-filter-to" class="form-label"><?= lang('Hr.branchTo') ?></label>
                                        <select id="approved-hr-branch-filter-to" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="approved-hr-clear-filters-button" class="btn btn-light">Clear Filters</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="approved-hr-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.employee') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.branchFrom') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.branchTo') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.requestedDate') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($approvedList as $transfer) : ?>
                            <?php
                            $fullName = $transfer->employee_full_name;
                            $initials = !empty($transfer->employee_name->first_name) ? strtoupper(substr($transfer->employee_name->first_name, 0, 1) . substr($transfer->employee_name->last_name, 0, 1)) : 'N/A';
                            $fromBranchName = $transfer->from_branch_name;
                            $toBranchName = $transfer->to_branch_name;
                            $requestDate = (!empty($transfer->created_at)) ? date('M j, Y', strtotime($transfer->created_at)) : 'N/A';
                            ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold bg-light text-secondary me-3" style="width: 48px; height: 48px; font-size: 1.1rem;"><?= $initials ?></div>
                                        <div>
                                            <div class="fw-medium">
                                                <a class="text-dark text-decoration-none"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'showForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= esc($fullName) ?>
                                                </a>
                                                
                                            </div>
                                            <div class="small text-muted">
                                                +251 <?= esc($transfer->employee->cell_phone) ?><br>
                                                <?= esc($transfer->employee->email) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span style="display: none;" class="search-data">
                                        <?= esc($fullName) ?> <?= esc($transfer->employee->employee_code) ?> <?= esc($transfer->employee->job_title) ?> <?= esc($fromBranchName) ?> <?= esc($toBranchName) ?> HR Approved <?= esc($transfer->reason ?? '') ?>
                                    </span>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="fw-medium"><?= esc($fromBranchName) ?></div>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="fw-medium"><?= esc($toBranchName) ?></div>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="fw-medium"><?= esc($requestDate) ?></div>
                                </td>
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="actionsDropdown<?= $transfer->id ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="actionsDropdown<?= $transfer->id ?>">
                                            <li>
                                                 <a class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'showForm/' . esc($transfer->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fas fa-eye me-2" class="me-2 text-warning"></i>
                                                    <?= lang('Hr.view') ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="employee-rejected-pane" role="tabpanel" aria-labelledby="employee-rejected-tab" tabindex="0">
    <div class="col-md-16 pt-3 pb-3">
        <div class="position-relative">
            <div class="d-flex justify-content-end">
                <div class="position-relative w-100 w-sm-50 w-lg-40">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="employee-rejected-search-filter" class="form-control border-start-0" placeholder="Search employee rejected requests...">
                        <button id="employee-rejected-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div id="employee-rejected-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                <div class="card shadow-lg">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="employee-rejected-branch-filter" class="form-label"><?= lang('Hr.branchFrom') ?></label>
                                <select id="employee-rejected-branch-filter" class="form-select">
                                    <option value=""><?= lang('Hr.allBranches') ?></option>
                                    <?php foreach ($allBranchesFilter as $branchName) : ?>
                                        <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="employee-rejected-branch-filter-to" class="form-label"><?= lang('Hr.branchTo') ?></label>
                                <select id="employee-rejected-branch-filter-to" class="form-select">
                                    <option value=""><?= lang('Hr.allBranches') ?></option>
                                    <?php foreach ($allBranchesFilter as $branchName) : ?>
                                        <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-4">
                            <button id="employee-rejected-clear-filters-button" class="btn btn-light"><?= lang('Hr.clear') ?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle" id="employee-rejected-table">
            <thead>
                <tr>
                    <th class="px-4 py-3"><?= lang('Hr.employee') ?></th>
                    <th class="px-4 py-3"><?= lang('Hr.branchFrom') ?></th>
                    <th class="px-4 py-3"><?= lang('Hr.branchTo') ?></th>
                    <th class="px-4 py-3"><?= lang('Hr.requestedDate') ?></th>
                    <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employeeRejectedList as $transfer) : ?>
                    <?php
                    $fullName = $transfer->employee_full_name;
                    $initials = !empty($transfer->employee_name->first_name) ? strtoupper(substr($transfer->employee_name->first_name, 0, 1) . substr($transfer->employee_name->last_name, 0, 1)) : 'N/A';
                    $fromBranchName = $transfer->from_branch_name;
                    $toBranchName = $transfer->to_branch_name;
                    $requestDate = (!empty($transfer->created_at)) ? date('M j, Y', strtotime($transfer->created_at)) : 'N/A';
                    ?>
                    <tr>
                        <td class="px-4 py-2">
                            <div class="d-flex align-items-center">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold bg-light text-secondary me-3" style="width: 48px; height: 48px; font-size: 1.1rem;"><?= $initials ?></div>
                                <div>
                                    <div class="fw-medium">
                                        <a class="text-dark text-decoration-none"
                                            href="#"
                                            hx-get="<?= $adminLink . 'showForm/' . esc($transfer->hash_id) ?>"
                                            hx-target="#modals-container"
                                            hx-trigger="click"
                                            hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                            <?= esc($fullName) ?>
                                        </a>
                                    </div>
                                    <div class="small text-muted">
                                        +251 <?= esc($transfer->employee->cell_phone) ?><br>
                                        <?= esc($transfer->employee->email) ?>
                                    </div>
                                </div>
                            </div>
                            <span style="display: none;" class="search-data">
                                <?= esc($fullName) ?> <?= esc($transfer->employee->employee_code) ?> <?= esc($transfer->employee->job_title) ?> <?= esc($fromBranchName) ?> <?= esc($toBranchName) ?> Employee Rejected <?= esc($transfer->reason ?? '') ?>
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <div class="fw-medium"><?= esc($fromBranchName) ?></div>
                        </td>
                        <td class="px-4 py-2">
                            <div class="fw-medium"><?= esc($toBranchName) ?></div>
                        </td>
                        <td class="px-4 py-2">
                            <div class="fw-medium"><?= esc($requestDate) ?></div>
                        </td>
                        <td class="text-end px-4 py-2">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="actionsDropdown<?= $transfer->id ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="actionsDropdown<?= $transfer->id ?>">
                                    <li>
                                        <a class="dropdown-item"
                                            href="#"
                                            hx-get="<?= $adminLink . 'showForm/' . esc($transfer->hash_id) ?>"
                                            hx-target="#modals-container"
                                            hx-trigger="click"
                                            hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                            <i class="fas fa-eye me-2" class="me-2 text-warning"></i>
                                            <?= lang('Hr.view') ?>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
    </div>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    // Activate Lucide Icons
    lucide.createIcons();

    $(document).ready(function() {
        // --- DataTable Initialization for All HR Table ---
        const allHrTable = $('#all-hr-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [
                {
                    "orderable": false,
                    "targets": 5 // Actions column
                },
                {
                    "data": null,
                    "render": function(data, type, row, meta) {
                        if (type === 'search') {
                            return $(row[0]).find('.search-data').text();
                        }
                        return data;
                    }
                }
            ]
        });

        // --- DataTable Initialization for Pending HR Table ---
        const pendingHrTable = $('#pending-hr-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [
                {
                    "orderable": false,
                    "targets": 4 // Actions column
                },
                {
                    "data": null,
                    "render": function(data, type, row, meta) {
                        if (type === 'search') {
                            return $(row[0]).find('.search-data').text();
                        }
                        return data;
                    }
                }
            ]
        });

        // --- DataTable Initialization for Approved HR Table ---
        const approvedHrTable = $('#approved-hr-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [
                {
                    "orderable": false,
                    "targets": 4 // Actions column
                },
                {
                    "data": null,
                    "render": function(data, type, row, meta) {
                        if (type === 'search') {
                            return $(row[0]).find('.search-data').text();
                        }
                        return data;
                    }
                }
            ]
        });

        const employeeRejectedTable = $('#employee-rejected-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [
                {
                    "orderable": false,
                    "targets": 4 // Actions column
                },
                {
                    "data": null,
                    "render": function(data, type, row, meta) {
                        if (type === 'search') {
                            return $(row[0]).find('.search-data').text();
                        }
                        return data;
                    }
                }
            ]
        });

        // --- Get references to DOM elements ---
        const allHrFilterToggleButton = $('#all-hr-filter-toggle-button');
        const allHrFilterPanel = $('#all-hr-filter-panel');
        const allHrClearButton = $('#all-hr-clear-filters-button');
        const pendingHrFilterToggleButton = $('#pending-hr-filter-toggle-button');
        const pendingHrFilterPanel = $('#pending-hr-filter-panel');
        const pendingHrClearButton = $('#pending-hr-clear-filters-button');
        const approvedHrFilterToggleButton = $('#approved-hr-filter-toggle-button');
        const approvedHrFilterPanel = $('#approved-hr-filter-panel');
        const approvedHrClearButton = $('#approved-hr-clear-filters-button');
        const employeeRejectedFilterToggleButton = $('#employee-rejected-filter-toggle-button');
        const employeeRejectedFilterPanel = $('#employee-rejected-filter-panel');
        const employeeRejectedClearButton = $('#employee-rejected-clear-filters-button');

        // --- Real-time search for All HR ---
        $('#all-hr-search-filter').on('keyup', function() {
            allHrTable.search(this.value).draw();
        });

        // --- Real-time search for Pending HR ---
        $('#pending-hr-search-filter').on('keyup', function() {
            pendingHrTable.search(this.value).draw();
        });

        // --- Real-time search for Approved HR ---
        $('#approved-hr-search-filter').on('keyup', function() {
            approvedHrTable.search(this.value).draw();
        });

       $('#employee-rejected-search-filter').on('keyup', function() {
            employeeRejectedTable.search(this.value).draw();
        });

        // --- Custom Filter Logic for All HR ---
        $('#all-hr-branch-filter').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            allHrTable.columns(1).search(branchValue, true, false).draw();
        });

         // --- Custom Filter Logic for All HR ---
        $('#all-hr-branch-filter-to').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            allHrTable.columns(2).search(branchValue, true, false).draw();
        });

        $('#all-hr-status-filter').on('change', function() {
            const statusValue = this.value ? `^${this.value}$` : '';
            allHrTable.column(3).search(statusValue, true, false).draw();
        });

        // --- Custom Filter Logic for Pending HR ---
        $('#pending-hr-branch-filter').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            pendingHrTable.columns(1).search(branchValue, true, false).draw();
        });

          $('#pending-hr-branch-filter-to').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            pendingHrTable.columns(2).search(branchValue, true, false).draw();
        });


        // --- Custom Filter Logic for Approved HR ---
        $('#approved-hr-branch-filter').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            approvedHrTable.columns(1).search(branchValue, true, false).draw();
        });

         $('#approved-hr-branch-filter-to').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            approvedHrTable.columns(2).search(branchValue, true, false).draw();
        });

        // --- Custom Filter Logic for Rejected HR ---
        $('#employee-rejected-branch-filter').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            employeeRejectedTable.columns(1).search(branchValue, true, false).draw();
        });

        $('#employee-rejected-branch-filter-to').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            employeeRejectedTable.columns(2).search(branchValue, true, false).draw();
        });

        // --- Function to toggle filter panels ---
        const toggleFilterPanel = (panel) => {
            panel.toggleClass('d-none');
        };

        // --- Event Listeners for Filter Panels ---
        allHrFilterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel(allHrFilterPanel);
        });

        pendingHrFilterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel(pendingHrFilterPanel);
        });

        approvedHrFilterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel(approvedHrFilterPanel);
        });

       employeeRejectedFilterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel(employeeRejectedFilterPanel);
        });

        // --- Clear all filters for All HR ---
        allHrClearButton.on('click', function() {
            $('#all-hr-search-filter').val('');
            $('#all-hr-branch-filter').val('');
            $('#all-hr-branch-filter-to').val('');
            $('#all-hr-status-filter').val('');
            allHrTable.search('').columns().search('').draw();
            toggleFilterPanel(allHrFilterPanel);
        });

        // --- Clear all filters for Pending HR ---
        pendingHrClearButton.on('click', function() {
            $('#pending-hr-search-filter').val('');
            $('#pending-hr-branch-filter').val('');
            $('#pending-hr-branch-filter-to').val('');
            pendingHrTable.search('').columns().search('').draw();
            toggleFilterPanel(pendingHrFilterPanel);
        });

        // --- Clear all filters for Approved HR ---
        approvedHrClearButton.on('click', function() {
            $('#approved-hr-search-filter').val('');
            $('#approved-hr-branch-filter').val('');
            $('#approved-hr-branch-filter-to').val('');
            approvedHrTable.search('').columns().search('').draw();
            toggleFilterPanel(approvedHrFilterPanel);
        });

        // --- Clear all filters for Rejected HR ---
       employeeRejectedClearButton.on('click', function() {
            $('#employee-rejected-search-filter').val('');
            $('#employee-rejected-branch-filter').val('');
            $('#employee-rejected-branch-filter-to').val('');
            employeeRejectedTable.search('').columns().search('').draw();
            toggleFilterPanel(employeeRejectedFilterPanel);
        });

        // --- Close filter panels when clicking outside ---
        $(window).on('click', function(event) {
            // All HR
            const isClickInsideAllHrPanel = allHrFilterPanel.is(event.target) || allHrFilterPanel.has(event.target).length > 0;
            const isClickOnAllHrToggleButton = allHrFilterToggleButton.is(event.target) || allHrFilterToggleButton.has(event.target).length > 0;
            if (!allHrFilterPanel.hasClass('d-none') && !isClickInsideAllHrPanel && !isClickOnAllHrToggleButton) {
                toggleFilterPanel(allHrFilterPanel);
            }

            // Pending HR
            const isClickInsidePendingHrPanel = pendingHrFilterPanel.is(event.target) || pendingHrFilterPanel.has(event.target).length > 0;
            const isClickOnPendingHrToggleButton = pendingHrFilterToggleButton.is(event.target) || pendingHrFilterToggleButton.has(event.target).length > 0;
            if (!pendingHrFilterPanel.hasClass('d-none') && !isClickInsidePendingHrPanel && !isClickOnPendingHrToggleButton) {
                toggleFilterPanel(pendingHrFilterPanel);
            }

            // Approved HR
            const isClickInsideApprovedHrPanel = approvedHrFilterPanel.is(event.target) || approvedHrFilterPanel.has(event.target).length > 0;
            const isClickOnApprovedHrToggleButton = approvedHrFilterToggleButton.is(event.target) || approvedHrFilterToggleButton.has(event.target).length > 0;
            if (!approvedHrFilterPanel.hasClass('d-none') && !isClickInsideApprovedHrPanel && !isClickOnApprovedHrToggleButton) {
                toggleFilterPanel(approvedHrFilterPanel);
            }

           // Employee Rejected
            const isClickInsideEmployeeRejectedPanel = employeeRejectedFilterPanel.is(event.target) || employeeRejectedFilterPanel.has(event.target).length > 0;
            const isClickOnEmployeeRejectedToggleButton = employeeRejectedFilterToggleButton.is(event.target) || employeeRejectedFilterToggleButton.has(event.target).length > 0;
            if (!employeeRejectedFilterPanel.hasClass('d-none') && !isClickInsideEmployeeRejectedPanel && !isClickOnEmployeeRejectedToggleButton) {
                toggleFilterPanel(employeeRejectedFilterPanel);
            }
        });
    });
</script>
<?php $this->endSection() ?>

