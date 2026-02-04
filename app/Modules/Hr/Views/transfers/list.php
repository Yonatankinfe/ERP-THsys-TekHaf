```php
<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('Hr.transferTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('transfers.create')): ?>
            <div class="col-auto">
                <a href="<?= url_to('transfer-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"><?= lang('Hr.new') ?></a>
                <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo') || auth()->user()->inGroup('hr_manager')): ?>
                    <a href="<?= $adminLink . 'requestes' ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"><?= lang('Hr.requestes') ?></a>
                <?php endif; ?>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>

<!-- Stats Cards -->
<div class="row">
    <div class="col-md-4 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-primary-subtle text-primary rounded-circle me-4">
                    <i data-lucide="file-text"></i>
                </div>
                <div>
                    <h6 class="fs-2 text-dark mb-0"><?= $totalTransfers ?></h6>
                    <h5 class="text-muted mb-1"><?= lang('Hr.totalTransfers') ?></h5>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-warning-subtle text-warning rounded-circle me-4">
                    <i data-lucide="clock"></i>
                </div>
                <div>
                    <h6 class="fs-2 text-dark mb-0"><?= $pendingTransfers ?></h6>
                    <h5 class="text-muted mb-1"><?= lang('Hr.pendingRequests') ?></h5>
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
                    <h6 class="fs-2 text-dark mb-0"><?= $rejectedTransfers ?></h6>
                    <h5 class="text-muted mb-1"><?= lang('Hr.rejectedRequests') ?></h5>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
    <ul class="nav nav-underline mb-4 p-2" id="transferTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-dark fw-semibold" id="all-transfers-tab" data-bs-toggle="tab" 
                data-bs-target="#all-transfers-pane" type="button" role="tab" aria-controls="all-transfers-pane" aria-selected="true">
                <i data-lucide="layers" class="me-1 text-secondary" style="width:16px;"></i> <?= lang('Hr.allTransfers') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="pending-tab" data-bs-toggle="tab" 
                data-bs-target="#pending-pane" type="button" role="tab" aria-controls="pending-pane" aria-selected="false">
                <i data-lucide="clock" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.pending') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="rejected-tab" data-bs-toggle="tab" 
                data-bs-target="#rejected-pane" type="button" role="tab" aria-controls="rejected-pane" aria-selected="false">
                <i data-lucide="x-circle" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.rejected') ?>
            </button>
        </li>
       <?php if ($employee->supervisor === 'Yes'): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-primary fw-semibold" id="staff-tab" 
                        data-bs-toggle="tab" 
                        data-bs-target="#staff-pane" 
                        type="button" role="tab" 
                        aria-controls="staff-pane" 
                        aria-selected="false">
                    <i data-lucide="users" class="me-1 text-primary" style="width:18px;"></i> 
                    <?= lang('Hr.staffRequests') ?>
                </button>
            </li>
        <?php endif; ?>

    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="transferTabsContent">

        <!-- All Transfers Tab -->
        <div class="tab-pane fade show active" id="all-transfers-pane" role="tabpanel" aria-labelledby="all-transfers-tab" tabindex="0">
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="all-search-filter" class="form-control border-start-0" placeholder="Search transfers...">
                                <button id="all-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="all-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="all-branch-filter" class="form-label"><?= lang('Hr.branchFrom') ?></label>
                                        <select id="all-branch-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="all-branch-filter-to" class="form-label"><?= lang('Hr.branchTo') ?></label>
                                        <select id="all-branch-filter-to" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="all-status-filter" class="form-label"><?= lang('Hr.status') ?></label>
                                        <select id="all-status-filter" class="form-select">
                                            <option value="">Any status</option>
                                            <option value="pending"><?= lang('Hr.pending') ?></option>
                                            <option value="approved"><?= lang('Hr.approved') ?></option>
                                            <option value="rejected"><?= lang('Hr.rejected') ?></option>
                                            <option value="draft"><?= lang('Hr.draft') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="all-clear-filters-button" class="btn btn-light"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="all-transfers-table">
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
                        <?php foreach ($transfers as $transfer) : ?>
                            <?php
                            // Employee details - use current employee since these are personal transfers
                            $fullName = $employeeFullName;
                            $initials = !empty($employeeName->first_name) ? strtoupper(substr($employeeName->first_name, 0, 1) . substr($employeeName->last_name, 0, 1)) : 'N/A';

                            // Branches
                            $fromBranchName = $transfer->from_branch_name;
                            $toBranchName = $transfer->to_branch_name;

                            // Status badge
                            $statusClass = match($transfer->status) {
                                'pending' => 'bg-warning-subtle text-warning-emphasis',
                                'hr_pending' => 'bg-warning-subtle text-warning-emphasis',
                                'approved' => 'bg-success-subtle text-success-emphasis',
                                'rejected' => 'bg-danger-subtle text-danger-emphasis',
                                'hr_rejected' => 'bg-danger-subtle text-danger-emphasis',
                                'draft' => 'bg-secondary-subtle text-secondary-emphasis',
                                default => 'bg-secondary-subtle text-secondary-emphasis'
                            };
                            $statusText = ucfirst(str_replace('_', ' ', $transfer->status));

                            // Date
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
                                                +251 <?= esc($employee->cell_phone ?? '') ?><br>
                                                <?= esc($employee->email ?? '') ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span style="display: none;" class="search-data">
                                        <?= esc($fullName) ?> <?= esc($employee->employee_code ?? '') ?> <?= esc($employee->job_title ?? '') ?> <?= esc($fromBranchName) ?> <?= esc($toBranchName) ?> <?= esc(ucfirst($transfer->status)) ?> <?= esc($transfer->reason ?? '') ?>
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
                                            
                                            <?php if ($transfer->status === 'draft' && auth()->user()->can('transfers.edit')): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="<?= $adminLink . 'edit/' . esc($transfer->hash_id) ?>">
                                                        <i class="fas fa-pencil-alt me-2"></i> Edit
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="#"
                                                        hx-get="<?= $adminLink . 'requestSupervisorForm/' . esc($transfer->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-paper-plane me-2"></i>
                                                        <?= lang('Hr.submitRequest') ?>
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
        <div class="tab-pane fade" id="pending-pane" role="tabpanel" aria-labelledby="pending-tab" tabindex="0">
            <?php 
            $pendingTransfersList = array_filter($transfers, fn($t) => $t->status === 'hr_pending' || $t->status === 'pending');
            ?>
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="pending-search-filter" class="form-control border-start-0" placeholder="Search pending transfers...">
                                <button id="pending-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="pending-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="pending-branch-filter" class="form-label"><?= lang('Hr.branchFrom') ?></label>
                                        <select id="pending-branch-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pending-branch-filter-to" class="form-label"><?= lang('Hr.branchTo') ?></label>
                                        <select id="pending-branch-filter-to" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="pending-clear-filters-button" class="btn btn-light"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="pending-table">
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
                        <?php foreach ($pendingTransfersList as $transfer) : ?>
                            <?php
                            $fullName = $employeeFullName;
                            $initials = !empty($employeeName->first_name) ? strtoupper(substr($employeeName->first_name, 0, 1) . substr($employeeName->last_name, 0, 1)) : 'N/A';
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
                                                +251 <?= esc($employee->cell_phone ?? '') ?><br>
                                                <?= esc($employee->email ?? '') ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span style="display: none;" class="search-data">
                                        <?= esc($fullName) ?> <?= esc($employee->employee_code ?? '') ?> <?= esc($employee->job_title ?? '') ?> <?= esc($fromBranchName) ?> <?= esc($toBranchName) ?> <?= lang('Hr.pending') ?> <?= esc($transfer->reason ?? '') ?>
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
                                            <?php if ($transfer->status === 'draft' && auth()->user()->can('transfers.edit')): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="<?= $adminLink . 'edit/' . esc($transfer->hash_id) ?>">
                                                        <i class="fas fa-pencil-alt me-2"></i> <?= lang('Hr.edit') ?>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="#"
                                                        hx-get="<?= $adminLink . 'requestSupervisorForm/' . esc($transfer->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-paper-plane me-2"></i>
                                                        <?= lang('Hr.submitRequest') ?>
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

        <!-- Rejected Tab -->
        <div class="tab-pane fade" id="rejected-pane" role="tabpanel" aria-labelledby="rejected-tab" tabindex="0">
            <?php 
            $rejectedTransfersList = array_filter($transfers, fn($t) => $t->status === 'rejected' || $t->status === 'hr_rejected');
            ?>
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="rejected-search-filter" class="form-control border-start-0" placeholder="Search rejected transfers...">
                                <button id="rejected-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="rejected-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="rejected-branch-filter" class="form-label"><?= lang('Hr.branchFrom') ?></label>
                                        <select id="rejected-branch-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="rejected-branch-filter-to" class="form-label"><?= lang('Hr.branchTo') ?></label>
                                        <select id="rejected-branch-filter-to" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="rejected-clear-filters-button" class="btn btn-light">Clear Filters</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="rejected-table">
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
                        <?php foreach ($rejectedTransfersList as $transfer) : ?>
                            <?php
                            $fullName = $employeeName->first_name . ' ' . $employeeName->last_name;
                            $initials = !empty($employeeName->first_name) ? strtoupper(substr($employeeName->first_name, 0, 1) . substr($employeeName->last_name, 0, 1)) : 'N/A';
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
                                                +251 <?= esc($employee->cell_phone ?? '') ?><br>
                                                <?= esc($employee->email ?? '') ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span style="display: none;" class="search-data">
                                        <?= esc($fullName) ?> <?= esc($employee->employee_code ?? '') ?> <?= esc($employee->job_title ?? '') ?> <?= esc($fromBranchName) ?> <?= esc($toBranchName) ?> <?= lang('Hr.reject') ?>
                                         <?= esc($transfer->reason ?? '') ?>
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
                                            <?php if ($transfer->status === 'draft'): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="<?= $adminLink . 'edit/' . esc($transfer->hash_id) ?>">
                                                        <i class="fas fa-pencil-alt me-2"></i> <?= lang('Hr.edit') ?>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                      <a class="dropdown-item"
                                                        hx-get="<?= $adminLink . 'requestSupervisorForm/' . esc($transfer->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-paper-plane me-2"></i>
                                                        <?= lang('Hr.submitRequest') ?>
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
        <!-- Staff Requests Tab -->
        <?php if ($employee->supervisor === 'Yes'): ?>
        <div class="tab-pane fade" id="staff-pane" role="tabpanel" aria-labelledby="staff-tab" tabindex="0">
            <?php 
            $staffTransfersList = $staffTransfers;

            ?>
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="staff-search-filter" class="form-control border-start-0" placeholder="Search staff requests...">
                                <button id="staff-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="staff-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="staff-branch-filter" class="form-label"><?= lang('Hr.branchFrom') ?></label>
                                        <select id="staff-branch-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="staff-branch-filter-to" class="form-label"><?= lang('Hr.branchTo') ?></label>
                                        <select id="staff-branch-filter-to" class="form-select">
                                            <option value=""><?= lang('Hr.allBranches') ?></option>
                                            <?php foreach ($allBranchesFilter as $branchName) : ?>
                                                <option value="<?= esc($branchName->branch_name) ?>"><?= esc($branchName->branch_name) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="staff-clear-filters-button" class="btn btn-light"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="staff-table">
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
                        <?php foreach ($staffTransfers as $transfer) : ?>
                            <?php
                            $fullName = $transfer->employee_full_name ?? 'N/A';
                            $initials = !empty($transfer->employee_name) ? strtoupper(substr($transfer->employee_name->first_name, 0, 1) . substr($transfer->employee_name->last_name, 0, 1)) : 'N/A';
                            $fromBranchName = $transfer->from_branch_name ?? 'N/A';
                            $toBranchName = $transfer->to_branch_name ?? 'N/A';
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
                                                +251 <?= esc($transfer->employee->cell_phone ?? '') ?><br>
                                                <?= esc($transfer->employee->email ?? '') ?>
                                            </div>
                                        </div>
                                    </div>
                                    <span style="display: none;" class="search-data">
                                        <?= esc($fullName) ?> <?= esc($transfer->employee->employee_code ?? '') ?> <?= esc($transfer->employee->job_title ?? '') ?> <?= esc($fromBranchName) ?> <?= esc($toBranchName) ?> Pending <?= esc($transfer->reason ?? '') ?>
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
                                            <?php if($transfer->status !== 'hr_pending'): ?>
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
                                                        hx-get="<?= $adminLink . 'approveSupervisorForm/' . esc($transfer->hash_id) ?>"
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
                                                        hx-get="<?= $adminLink . 'rejectSupervisorForm/' . esc($transfer->hash_id) ?>"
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
        <?php endif; ?>
    </div>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    // Activate Lucide Icons
    lucide.createIcons();

    $(document).ready(function() {
        // --- DataTable Initialization for All Transfers ---
        const allTable = $('#all-transfers-table').DataTable({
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
                            // Use the hidden span for searching
                            return $(row[0]).find('.search-data').text();
                        }
                        return data;
                    }
                }
            ]
        });

        // --- DataTable Initialization for Pending Table ---
        const pendingTable = $('#pending-table').DataTable({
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

        // --- DataTable Initialization for Rejected Table ---
        const rejectedTable = $('#rejected-table').DataTable({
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

        // --- DataTable Initialization for Staff Table ---
        const staffTable = $('#staff-table').DataTable({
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
        const allFilterToggleButton = $('#all-filter-toggle-button');
        const allFilterPanel = $('#all-filter-panel');
        const allClearButton = $('#all-clear-filters-button');
        const pendingFilterToggleButton = $('#pending-filter-toggle-button');
        const pendingFilterPanel = $('#pending-filter-panel');
        const pendingClearButton = $('#pending-clear-filters-button');
        const rejectedFilterToggleButton = $('#rejected-filter-toggle-button');
        const rejectedFilterPanel = $('#rejected-filter-panel');
        const rejectedClearButton = $('#rejected-clear-filters-button');
        const staffFilterToggleButton = $('#staff-filter-toggle-button');
        const staffFilterPanel = $('#staff-filter-panel');
        const staffClearButton = $('#staff-clear-filters-button');

        // --- Real-time search for All Transfers ---
        $('#all-search-filter').on('keyup', function() {
            allTable.search(this.value).draw();
        });

        // --- Real-time search for Pending ---
        $('#pending-search-filter').on('keyup', function() {
            pendingTable.search(this.value).draw();
        });

        // --- Real-time search for Rejected ---
        $('#rejected-search-filter').on('keyup', function() {
            rejectedTable.search(this.value).draw();
        });

        // --- Real-time search for Staff ---
        $('#staff-search-filter').on('keyup', function() {
            staffTable.search(this.value).draw();
        });

        // --- Custom Filter Logic for All Transfers ---
        $('#all-branch-filter').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : ''; // Exact match
            allTable.columns(1).search(branchValue, true, false).draw(); // Search both From and To Branch
        });

         $('#all-branch-filter-to').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : ''; // Exact match
            allTable.columns(2).search(branchValue, true, false).draw(); // Search both From and To Branch
        });

        $('#all-status-filter').on('change', function() {
            const statusValue = this.value ? `^${this.value}$` : '';
            allTable.column(3).search(statusValue, true, false).draw();
        });

        // --- Custom Filter Logic for Pending ---
        $('#pending-branch-filter').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            pendingTable.columns(1).search(branchValue, true, false).draw();
        });

        $('#pending-branch-filter-to').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            pendingTable.columns(2).search(branchValue, true, false).draw();
        });

        // --- Custom Filter Logic for Rejected ---
        $('#rejected-branch-filter').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            rejectedTable.columns(1).search(branchValue, true, false).draw();
        });

        $('#rejected-branch-filter-to').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            rejectedTable.columns(2).search(branchValue, true, false).draw();
        });

        // --- Custom Filter Logic for Staff ---
        $('#staff-branch-filter').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            staffTable.columns(1).search(branchValue, true, false).draw();
        });

        $('#staff-branch-filter-to').on('change', function() {
            const branchValue = this.value ? `^${this.value}$` : '';
            staffTable.columns(2).search(branchValue, true, false).draw();
        });

        // --- Function to toggle filter panels ---
        const toggleFilterPanel = (panel) => {
            panel.toggleClass('d-none');
        };

        // --- Event Listeners for Filter Panels ---
        allFilterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel(allFilterPanel);
        });

        pendingFilterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel(pendingFilterPanel);
        });

        rejectedFilterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel(rejectedFilterPanel);
        });

        staffFilterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel(staffFilterPanel);
        });

        // --- Clear all filters for All Transfers ---
        allClearButton.on('click', function() {
            $('#all-search-filter').val('');
            $('#all-branch-filter').val('');
            $('#all-branch-filter-to').val('');
            $('#all-status-filter').val('');
            allTable.search('').columns().search('').draw();
            toggleFilterPanel(allFilterPanel);
        });

        // --- Clear all filters for Pending ---
        pendingClearButton.on('click', function() {
            $('#pending-search-filter').val('');
            $('#pending-branch-filter').val('');
            $('#pending-branch-filter-to').val('');
            pendingTable.search('').columns().search('').draw();
            toggleFilterPanel(pendingFilterPanel);
        });

        // --- Clear all filters for Rejected ---
        rejectedClearButton.on('click', function() {
            $('#rejected-search-filter').val('');
            $('#rejected-branch-filter').val('');
            $('#rejected-branch-filter-to').val('');
            rejectedTable.search('').columns().search('').draw();
            toggleFilterPanel(rejectedFilterPanel);
        });

        // --- Clear all filters for Staff ---
        staffClearButton.on('click', function() {
            $('#staff-search-filter').val('');
            $('#staff-branch-filter').val('');
            $('#staff-branch-filter-to').val('');
            staffTable.search('').columns().search('').draw();
            toggleFilterPanel(staffFilterPanel);
        });

        // --- Close filter panels when clicking outside ---
        $(window).on('click', function(event) {
            const isClickInsideAllPanel = allFilterPanel.is(event.target) || allFilterPanel.has(event.target).length > 0;
            const isClickOnAllToggleButton = allFilterToggleButton.is(event.target) || allFilterToggleButton.has(event.target).length > 0;
            if (!allFilterPanel.hasClass('d-none') && !isClickInsideAllPanel && !isClickOnAllToggleButton) {
                toggleFilterPanel(allFilterPanel);
            }

            const isClickInsidePendingPanel = pendingFilterPanel.is(event.target) || pendingFilterPanel.has(event.target).length > 0;
            const isClickOnPendingToggleButton = pendingFilterToggleButton.is(event.target) || pendingFilterToggleButton.has(event.target).length > 0;
            if (!pendingFilterPanel.hasClass('d-none') && !isClickInsidePendingPanel && !isClickOnPendingToggleButton) {
                toggleFilterPanel(pendingFilterPanel);
            }

            const isClickInsideRejectedPanel = rejectedFilterPanel.is(event.target) || rejectedFilterPanel.has(event.target).length > 0;
            const isClickOnRejectedToggleButton = rejectedFilterToggleButton.is(event.target) || rejectedFilterToggleButton.has(event.target).length > 0;
            if (!rejectedFilterPanel.hasClass('d-none') && !isClickInsideRejectedPanel && !isClickOnRejectedToggleButton) {
                toggleFilterPanel(rejectedFilterPanel);
            }

            const isClickInsideStaffPanel = staffFilterPanel.is(event.target) || staffFilterPanel.has(event.target).length > 0;
            const isClickOnStaffToggleButton = staffFilterToggleButton.is(event.target) || staffFilterToggleButton.has(event.target).length > 0;
            if (!staffFilterPanel.hasClass('d-none') && !isClickInsideStaffPanel && !isClickOnStaffToggleButton) {
                toggleFilterPanel(staffFilterPanel);
            }
        });
    });
</script>
<?php $this->endSection() ?>
